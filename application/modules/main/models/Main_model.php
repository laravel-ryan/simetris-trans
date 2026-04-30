<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Main_model extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    function login($username, $password)
    {
        // bersihkan input dari xss / sql injection
        $username = $this->security->xss_clean($username);
        $password = $this->security->xss_clean($password);

        // hash password (jika sebelumnya disimpan dalam bentuk sha1)
        // $password = $this->encrypt->sha1($password);

        // hitung jumlah akun aktif yang cocok
        $this->db->select('count(*) as jml_akun');
        $this->db->from('mst_user');
        $this->db->where('mu_username', $username);
        $this->db->where('mu_password', $password);
        $this->db->where('mu_isaktif', '1');
        $count = $this->db->get()->row()->jml_akun;

        // jika ditemukan 1 akun valid
        if ($count == 1) {
            $this->db->select("
                mu_userid as userid,
                mu_username as username,
                mst_group_mg_id as usergroup,
                replace(mu_namalengkap, ',', '#') as namalengkap,
                mu_is_resident as isresiden,
                mp.mpg_noktp as nik,
                mp.mpg_nama as nama,
                mp.mpg_isaktif as statuspegawai
            ", false);
            $this->db->from('mst_user u');
            $this->db->join('mst_pegawai mp', 'mp.mpg_kode = u.mst_peg_mpg_kode', 'left');
            $this->db->where('u.mu_username', $username);
            $this->db->where('u.mu_isaktif', '1');
            $row = $this->db->get()->row();

            if ($row) {
                // susun hasil seperti di procedure oracle
                $retval = implode(',', [
                    'true',
                    $row->userid,
                    $row->username,
                    $row->usergroup,
                    $row->namalengkap,
                    $row->isresiden,
                    $row->nik,
                    $row->nama,
                    $row->statuspegawai
                ]);
                return $retval;
            }
        }

        // jika login gagal
        $retval = 'false,' . $username . ',' . $password;
        return $retval;
    }

    /**
     * Login via SSO - cari user berdasarkan email
     * Return format sama dengan login() agar set_privilege() bisa dipakai
     */
    function login_by_email($email)
    {
        $email = $this->security->xss_clean($email);
        $email = trim(strtolower($email));

        $this->db->select('count(*) as jml_akun');
        $this->db->from('mst_user');
        $this->db->where('LOWER(mu_email)', $email);
        $this->db->where('mu_isaktif', '1');
        $count = $this->db->get()->row()->jml_akun;

        if ($count == 1) {
            $this->db->select("
                mu_userid as userid,
                mu_username as username,
                mst_group_mg_id as usergroup,
                replace(mu_namalengkap, ',', '#') as namalengkap,
                mu_is_resident as isresiden,
                mp.mpg_noktp as nik,
                mp.mpg_nama as nama,
                mp.mpg_isaktif as statuspegawai
            ", false);
            $this->db->from('mst_user u');
            $this->db->join('mst_pegawai mp', 'mp.mpg_kode = u.mst_peg_mpg_kode', 'left');
            $this->db->where('LOWER(u.mu_email)', $email);
            $this->db->where('u.mu_isaktif', '1');
            $row = $this->db->get()->row();

            if ($row) {
                $retval = implode(',', [
                    'true',
                    $row->userid,
                    $row->username,
                    $row->usergroup,
                    $row->namalengkap,
                    $row->isresiden,
                    $row->nik,
                    $row->nama,
                    $row->statuspegawai
                ]);
                return $retval;
            }
        }

        return 'false,' . $email . ',sso';
    }

    /**
     * Insert user baru ke mst_pegawai (jika belum ada) dan mst_user
     * setelah ditemukan di External API (auto-provisioning SSO).
     *
     * @param  array $user_data  Data dari get_user_from_external_api():
     *   - username        string  preferred_username Keycloak (wajib)
     *   - email           string  (wajib)
     *   - nama_lengkap    string
     *   - pwd0            string  hash password dari external API
     *   - employee_ext_id string  kode pegawai ? mpg_kode
     *   - is_aktif        string  '1'|'0'
     *   - group_id        int     mst_group_mg_id (opsional)
     *
     * @return int|false  mu_userid yang baru di-insert, atau FALSE jika gagal
     */
    function insert_sso_user($user_data)
    {
        $username        = $this->security->xss_clean($user_data['username'] ?? '');
        $email           = trim(strtolower($this->security->xss_clean($user_data['email'] ?? '')));
        $nama_lengkap    = substr($this->security->xss_clean($user_data['nama_lengkap'] ?? $username), 0, 100);
        $employee_ext_id = $this->security->xss_clean($user_data['employee_ext_id'] ?? ''); // ? mpg_nip
        $employee_id     = $this->security->xss_clean((string) ($user_data['employee_id'] ?? ''));   // ? mpg_kode
        $group_id        = (int) ($user_data['group_id'] ?? 1);
        $is_aktif        = ($user_data['is_aktif'] ?? '1') === '0' ? '0' : '1';

        if (empty($username) || empty($email)) {
            log_message('error', 'insert_sso_user: username / email kosong.');
            return FALSE;
        }

        // -- Cek duplikat username ------------------------------------------
        $existing = $this->db->select('mu_userid')
                              ->from('mst_user')
                              ->where('mu_username', $username)
                              ->get()->row();
        if ($existing) {
            log_message('info', 'insert_sso_user: username ' . $username . ' sudah ada, return existing id.');
            return $existing->mu_userid;
        }

        // -- Insert / link mst_pegawai --------------------------------------
        // mpg_kode = employee_id (angka pendek, mis. "14698")
        // mpg_nip  = employee_ext_id (kode pegawai panjang, mis. "NPS146602")
        $mpg_kode = NULL;
        if (!empty($employee_id)) {
            // Cek apakah pegawai sudah ada berdasarkan mpg_kode = employee_id
            $pegawai = $this->db->select('mpg_kode')
                                 ->from('mst_pegawai')
                                 ->where('mpg_kode', $employee_id)
                                 ->get()->row();
            if ($pegawai) {
                $mpg_kode = $pegawai->mpg_kode;
                log_message('info', 'insert_sso_user: pegawai sudah ada, mpg_kode=' . $mpg_kode);
            } else {
                // Ambil semua kolom NOT NULL tanpa default di mst_pegawai
                $pgw_not_null = $this->db->query("
                    SELECT column_name
                    FROM information_schema.columns
                    WHERE table_schema = 'public'
                      AND table_name   = 'mst_pegawai'
                      AND is_nullable  = 'NO'
                      AND column_default IS NULL
                    ORDER BY ordinal_position
                ")->result_array();

                $insert_pgw = array();
                foreach ($pgw_not_null as $col) {
                    $insert_pgw[$col['column_name']] = '0';
                }

                // Override dengan data nyata
                $insert_pgw['mpg_kode']         = $employee_id;       // employee_id ? mpg_kode
                $insert_pgw['mpg_nip']          = $employee_ext_id;   // employee_ext_id ? mpg_nip
                $insert_pgw['mpg_nama']         = $nama_lengkap;
                $insert_pgw['mpg_isaktif']      = $is_aktif;
                $insert_pgw['mpg_tipe_pegawai'] = '0';

                try {
                    $this->db->insert('mst_pegawai', $insert_pgw);
                    if ($this->db->affected_rows() > 0) {
                        $mpg_kode = $employee_id;
                        log_message('info', 'insert_sso_user: mst_pegawai baru, mpg_kode=' . $mpg_kode . ', mpg_nip=' . $employee_ext_id);
                    } else {
                        log_message('error', 'insert_sso_user: gagal insert mst_pegawai | query: ' . $this->db->last_query());
                    }
                } catch (Exception $e) {
                    log_message('error', 'insert_sso_user: mst_pegawai exception (diabaikan): ' . $e->getMessage());
                }
            }
        }

        // Gunakan password yang diberikan (sha1) atau acak jika tidak ada
        $password = !empty($user_data['mu_password']) ? $user_data['mu_password'] : sha1(uniqid(mt_rand(), TRUE));

        // -- mu_userid bukan SERIAL, harus diisi manual ---------------------
        $row_max = $this->db->query('SELECT COALESCE(MAX(mu_userid), 0) + 1 AS next_id FROM mst_user')->row();
        $next_id = $row_max ? (int) $row_max->next_id : 1;

        // -- Ambil semua kolom NOT NULL tanpa default agar tidak ada yang terlewat --
        $not_null_cols = $this->db->query("
            SELECT column_name
            FROM information_schema.columns
            WHERE table_schema = 'public'
              AND table_name   = 'mst_user'
              AND is_nullable  = 'NO'
              AND column_default IS NULL
            ORDER BY ordinal_position
        ")->result_array();

        // Nilai default '0' / '' untuk semua kolom NOT NULL yang tidak kita isi
        $insert_user = array();
        foreach ($not_null_cols as $col) {
            $insert_user[$col['column_name']] = '0';
        }

        // Override dengan nilai yang kita tentukan
        $insert_user['mu_userid']        = $next_id;
        $insert_user['mu_username']      = $username;
        $insert_user['mu_password']      = $password;
        $insert_user['mu_new_password']  = $password; // agar is_new_encrypt=1, skip migrasi bcrypt
        $insert_user['mu_email']         = $email;
        $insert_user['mu_namalengkap']   = $nama_lengkap;
        $insert_user['mu_isaktif']       = $is_aktif;
        $insert_user['mu_is_resident']   = '0';
        $insert_user['mst_group_mg_id']  = $group_id;

        if (!empty($mpg_kode)) {
            $insert_user['mst_peg_mpg_kode'] = $mpg_kode;
        }

        try {
            $this->db->insert('mst_user', $insert_user);
        } catch (Exception $e) {
            log_message('error', 'insert_sso_user: insert mst_user exception: ' . $e->getMessage() . ' | data: ' . json_encode($insert_user));
            return FALSE;
        }

        if ($this->db->affected_rows() < 1) {
            log_message('error', 'insert_sso_user: gagal insert mst_user, email=' . $email . ' | last query: ' . $this->db->last_query());
            return FALSE;
        }

        $new_id = $next_id;

        log_message('info', 'insert_sso_user: selesai, mu_userid=' . $new_id . ', mpg_kode=' . $mpg_kode);
        return $new_id;
    }

    function cek_is_prb($norm='') {
        $qry = $this->ora_call_procedure("cek_sep_prb", array(":p_no_mr" => $norm, ":retval" => ""));
        return $qry;
    }  

    function check_access_online($user_id)
    {
        $this->db->select('*');
        $this->db->from('trans_reg_allow_akses_luar');
        $this->db->where('mst_user_mu_id', $user_id);
        $this->db->where("traal_is_allow = '1'");
        $this->db->where("traal_is_blokir = '0'");
        $this->db->where("(current_timestamp between traal_tgl_awal and traal_tgl_akhir)", null, false);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return null;
        }
    }


    function cek_setting_masa_berlaku_rujukan($param='') {
        $instalasi = !empty($param['instalasi']) ? $param['instalasi'] : '';
        $cara_bayar = !empty($param['cara_bayar']) ? $param['cara_bayar'] : '';
        $this->db->select('smbrp_masa_berlaku');
        $this->db->where('mst_unit_instalasi_mins_kode', $instalasi);
        $this->db->where('ref_cara_bayar_rcb_kode', $cara_bayar);
        $this->db->where('smbrp_is_aktif', 1);
        $this->db->where('sysdate between smbrp_tgl_awal and smbrp_tgl_akhir', null, false);
        $res = $this->db->get('set_masa_berlaku_rujukan_poli')->row();
        $ret = !empty($res->smbrp_masa_berlaku) ? $res->smbrp_masa_berlaku : '';
        return $ret;
    }

    function hirarki_cek_setting_masa_berlaku_rujukan($param='') {
        $instalasi = !empty($param['instalasi']) ? $param['instalasi'] : '';
        $cara_bayar = !empty($param['cara_bayar']) ? $param['cara_bayar'] : '';

        $data = array(
            array($cara_bayar, substr($cara_bayar, 0, 5), substr($cara_bayar, 0, 2)),
            array($instalasi, substr($instalasi, 0, 4), substr($instalasi, 0, 2)),
        );

        $combos = $this->generate_combinations($data);

        $res = 0;
        $count = count($combos);
        for ($i=0; $i < $count; $i++) {
            $cek = $this->cek_setting_masa_berlaku_rujukan(array('instalasi'=>$combos[$i][1],'cara_bayar'=>$combos[$i][0]));
            if (!empty($cek)) {
                $res = $cek;
                break;
            }
        }
        return $res;
    }

    function generate_combinations(array $data, array &$all = array(), array $group = array(), $value = null, $i = 0)
    {
        $keys = array_keys($data);
        if (isset($value) === true) {
            array_push($group, $value);
        }

        if ($i >= count($data)) {
            array_push($all, $group);
        } else {
            $current_key     = $keys[$i];
            $current_element = $data[$current_key];
            foreach ($current_element as $val) {
                $this->generate_combinations($data, $all, $group, $val, $i + 1);
            }
        }

        return $all;
    }

   function relogin($user_id, $password)
    {
        $this->db->select('mu_username');
        $this->db->from('mst_user');
        $this->db->where('mu_userid', (int)$user_id);
        $res = $this->db->get();
        if ($res->num_rows() === 1) {
            $username = $res->row()->mu_username;
            $username = $this->security->xss_clean($username);
            $password = $this->security->xss_clean($password);
            $password = $this->encrypt->sha1($password);
            $string = $this->login($username, $password);
            $data = explode(',', $string);
            return ($data[0] === 'true');
        }

        return false;
    }


    function update_last_login($user_id = '')
    {
        if (!empty($user_id)) {
            $this->db->set('mu_lastlogin', 'current_timestamp', false);
            $this->db->set('mu_ip_login', $_SERVER['REMOTE_ADDR']);
            $this->db->where('mu_userid', (int)$user_id);
            $this->db->update('mst_user');
        }
    }

    function update_logout($user_id = '')
    {
        if (!empty($user_id)) {
            $this->db->set('mu_islogin', 0);
            $this->db->where('mu_userid', (int)$user_id);
            $this->db->update('mst_user');
        }
    }


    function get_others_session($data=array(),$exclude_ip_address = null){
        $db_s = $this->load->database('sessions', true);
        
        $username = $data[2];
        $db_s->or_where('uname', $username);
        $db_s->where('ip_address!=', $exclude_ip_address); 
        $data  = $db_s->get(config_item('sess_save_path'));
        //echo "<pre>";print_r($db_s->last_query());die;
        return $data->result_array();
        
    }

    function delete_others_session($data=array(),$exclude_ip_address = null){
        $db_s = $this->load->database('sessions', true);
        
        $username = $data[2];
        $db_s->or_where('uname', $username);
        $db_s->where('ip_address!=', $exclude_ip_address); 
               
        if (!$db_s->delete(config_item('sess_save_path'))){
            return $this->_fail();
        }else{
            return 1;
        }
    }

    function update_last_activity_time($userid='') {
        if (!empty($userid)) {
            $this->db->set('mu_lastactivity', 'sysdate', false);
            $this->db->where('mu_userid', $userid);
            $this->db->update('mst_user');
        }
    }

    function view_modul_bygroup($groupid) {
        $qry = $this->ora_call_procedure("view_modul_bygroup", array(":p_group_id" => $groupid, ":retval" => ""));
        return $qry;
    }

    function cek_printer($params) {
        $qry = $this->ora_call_procedure("view_printer", $params);
        return $qry;
    }

    function get_priviledge($mm_id, $btn) {
        $priv_arr = $this->session->userdata('privileges');

        $menu_arr = explode('#', $priv_arr);
        $has_priv = false;
        for ($i = 0; $i < size_of($menu_arr) - 1; $i++) {
            $act_arr = explode('_', $menu_arr[$i]);
            if ($act_arr[1] == $mm_id && strtolower($act_arr[2]) == strtolower($btn)) {
                $has_priv = true;
                break;
            }
        }
        if ($has_priv) {
            return '';
        } else {
            return 'disabled';
        }
    }

    function get_news() {
        /*
         * query disabled by ard. optimasi
        $sql = $this->db->query('select count(*) as totalberita from trans_berita_rs where tbrs_isaktif = 1')->row();
        */
        //if ($sql->totalberita > 0) {
            $this->db->select("tbrs_id,tbrs_judul_berita,tbrs_ringkasan,tbrs_isi_berita,tbrs_mu_id,to_char(tbrs_lastupdate, 'mm-dd-yyyy') as tanggalupdate,to_char(tbrs_lastupdate, 'dd mon yyyy') as tanggal,tbrs_link,tbrs_image_header", false);
            $this->db->where('tbrs_isaktif', '1');
            $this->db->where('tbrs_status_tampil', '1');
            $this->db->order_by('tbrs_id', 'desc');
            $news = $this->db->get('trans_berita_rs')->result();

            return $news;
        //}
    }

    function get_floating_news($filter = [])
    {
        //$this->db->_protect_identifiers = false;

        $this->db->select('tbr.*', false);
        $this->db->select('rkbr.rkbrs_kode', false);
        $this->db->select('rkbr.rkbrs_nama', false);
        $this->db->select('rkbr_parent.rkbrs_kode as rkbrs_kode_parent', false);
        $this->db->select('rkbr_parent.rkbrs_nama as rkbrs_nama_parent', false);

        $this->db->join('ref_kategori_berita_rs rkbr', 'rkbr.rkbrs_kode = tbr.ref_kat_berita_rs_rkbrs_kode', 'left');
        $this->db->join('ref_kategori_berita_rs rkbr_parent', 'rkbr_parent.rkbrs_kode = rkbr.rkbrs_parent', 'left');

        $this->db->where("tbr.tbrs_status_tampil = '2'", null, false);
        $this->db->where("tbr.tbrs_isaktif = '1'", null, false);
        $this->db->where("coalesce(rkbr.rkbrs_isaktif, '1') = '1' ", null, false);
        $this->db->where("coalesce(rkbr_parent.rkbrs_isaktif, '1') = '1'", null, false);

        $this->db->order_by("coalesce(rkbr.rkbrs_parent, '99')", 'asc', false);
        $this->db->order_by("coalesce(tbr.ref_kat_berita_rs_rkbrs_kode, '99')", 'asc', false);
        $this->db->order_by('rkbr_parent.rkbrs_nourut', 'desc');
        $this->db->order_by('rkbr.rkbrs_nourut', 'desc');
        $this->db->order_by('tbr.tbrs_id', 'desc');

        if (!empty($filter['keyword'])) {
            $q = strtolower($filter['keyword']);
            $this->db->where("lower(tbr.tbrs_judul_berita) like '%{$q}%'", null, false);
        }

        if (!empty($filter['kode_parent'])) {
            $this->db->where('rkbr_parent.rkbrs_kode', $filter['kode_parent']);
        }

        $res = $this->db->get('trans_berita_rs tbr')->result();
        return $res;
    }


    function get_default_identifier($filter = array()) {
         //$this->db->_protect_identifiers = false;
    }
    
    function get_floating_news_tree($filter = array()) {
        $data = $this->get_floating_news($filter);
        $res = array();
        if ($data) {
            foreach ($data as $row) {
                if (!empty($row->rkbrs_kode_parent)) {
                    $res[$row->rkbrs_nama_parent][$row->rkbrs_nama][$row->tbrs_judul_berita] = array(
                        'id' => $row->tbrs_id,
                        'title' => $row->tbrs_ringkasan,
                        'url' => base_url($row->tbrs_link),
                        'tipe' => substr($row->tbrs_link, strrpos($row->tbrs_link, '.')+1),
                    );
                } else if (!empty($row->rkbrs_kode)) {
                    $res[$row->rkbrs_nama][$row->tbrs_judul_berita] = array(
                        'id' => $row->tbrs_id,
                        'title' => $row->tbrs_ringkasan,
                        'url' => base_url($row->tbrs_link),
                        'tipe' => substr($row->tbrs_link, strrpos($row->tbrs_link, '.')+1),
                    );
                } else {
                    $res[$row->tbrs_judul_berita] = array(
                        'id' => $row->tbrs_id,
                        'title' => $row->tbrs_ringkasan,
                        'url' => base_url($row->tbrs_link),
                        'tipe' => substr($row->tbrs_link, strrpos($row->tbrs_link, '.')+1),
                    );
                }
            }
        }
        return $res;
    }

    function log_news_download_by_user($tbrs_id)
    {
        $this->db->set('tubrs_id', "nextval('sc_trans_user_berita_rs_seq')", false); 
        $this->db->set('trans_berita_rs_tbrs_id', $tbrs_id);
        $this->db->set('tubrs_jenis_transaksi', 2);
        $this->db->set('tubrs_lastupdate', 'now()', false); 
        $this->db->set('tubrs_userupdate', $this->session->userdata('userid'));
        $res = $this->db->insert('trans_user_berita_rs');
        return $res;
    }


    function get_user_by_username($username)
    {
        $this->db->where('mu_username', $username);
        $query = $this->db->get('mst_user');
        return $query->row();
    }

    /* mengembalikan data user berdasarkan id user */
    function get_user($id)
    {
        $this->db->where('mu_userid', (int)$id);
        $query = $this->db->get('mst_user');
        return $query->row();
    }


    function check_status_bridging($instalasi = '') {
        $this->db->select('mins_status_bridging');
        $this->db->where('mins_kode', $instalasi);
        $result = $this->db->get('mst_unit_instalasi')->row();

        $ret = !empty($result->mins_status_bridging) ? $result->mins_status_bridging : '0';
        return $ret;
    }

    function map_pelayanan_askes($pelayanan = '') {
        $this->db->select('mtrsas_tkply_askes');
        $this->db->where('mst_instalasi_mins_kode', $pelayanan);
        $result = $this->db->get('map_tkply_rs_askes')->row();

        $ret = !empty($result->mtrsas_tkply_askes) ? $result->mtrsas_tkply_askes : '0';
        return $ret;
    }

    function map_kelas_askes($kelas = '') {
        $this->db->select('mkrsas_kdklsrwt_askes');
        $this->db->where('ref_kelas_rkls_kode', $kelas);
        $result = $this->db->get('map_kelas_rawat_rs_askes')->row();

        $ret = !empty($result->mkrsas_kdklsrwt_askes) ? $result->mkrsas_kdklsrwt_askes : '0';
        return $ret;
    }
	
	// untuk dikirim sebagai parameter ketika create sep
    function map_kelas_vclaim($kelas = '') {
        // $this->db->select('mkrsas_kdklsrwt_vclaim');
        $this->db->select('mkrsas_kdklsrwt_askes');
        $this->db->where('ref_kelas_rkls_kode', $kelas);
        $result = $this->db->get('map_kelas_rawat_rs_askes')->row();

        $ret = !empty($result->mkrsas_kdklsrwt_askes) ? $result->mkrsas_kdklsrwt_askes : '0';
        return $ret;
    }

    function map_instalasi_askes($instalasi, $kode_dokter='') {
        // $this->db->select('mprsas_poli_askes');
        // $this->db->where('mst_instalasi_mins_kode', $instalasi);
        // $this->db->where('mprsas_isaktif', 1);
        // $result = $this->db->get('map_poli_rs_askes')->row();

        // $ret = '';
        // if (!empty($result->mprsas_poli_askes)) {
        //     $ret = $result->mprsas_poli_askes;
        // } else {
        //     $sql = "select msrsb.msrsb_poli_bpjs
        //             from map_smf_rs_bpjs msrsb
        //             inner join mst_smf msmf on msmf.msmf_kode = msrsb.mst_smf_msmf_kode
        //             where msrsb.mst_smf_msmf_kode = (select mpg.mst_smf_msmf_kode from mst_pegawai mpg where mpg.mpg_kode = '$kode_dokter' and mpg.mpg_isaktif = 1)";
        //     $res = $this->db->query($sql)->row();
        //     $ret = !empty($res->msrsb_poli_bpjs) ? $res->msrsb_poli_bpjs : $ret;
        // }

        $sql = "select
                    mdb.mdbpjs_spesialisasi_bpjs
                from map_dokter_bpjs mdb
                where mdb.mst_pegawai_mpg_kode = '$kode_dokter'
                and mdb.ref_jenis_pelayanan_rjply_kode = '". substr($instalasi, 0, 2) ."'";
        $res = $this->db->query($sql)->row();
        $ret = !empty($res->mdbpjs_spesialisasi_bpjs) ? $res->mdbpjs_spesialisasi_bpjs : '';

        if (empty($ret)) {
            $this->db->select('mprsas_poli_askes');
            $this->db->where('mst_instalasi_mins_kode', $instalasi);
            $this->db->where('mprsas_isaktif', 1);
            $result = $this->db->get('map_poli_rs_askes')->row();
            $ret = !empty($result->mprsas_poli_askes) ? $result->mprsas_poli_askes : '';
        }

        return $ret;
    }

    function get_default_dpjpbpjs($param=array()) {
        $ret = array();
        if (!empty($param['instalasi'])) {
            if (empty($param['tgl'])) {
                $tgl = date('d-m-y');
            }
            $instalasi = $param['instalasi'];
            $jenispelayanan = substr($instalasi, 0, 2);
            $nourut = !empty($param['urutan']) ? $param['urutan'] : 1;

            $sql = "select * from 
                        (
                        select pegawai.*, mdb.mdbpjs_kode_bpjs, rownum as urut from
                            (
                                select
                                    (case when b.nama is null then a.nama else b.nama end) as nama_dokter,
                                    (case when b.mst_peg_mpg_kode is null then a.mst_peg_mpg_kode else b.mst_peg_mpg_kode end) as mpg_kode,
                                    (case when a.jam_awal is null then b.jam_awal else a.jam_awal end) as jam_awal,
                                    (case when a.jam_akhir is null then b.jam_akhir else a.jam_akhir end) as jam_akhir,
                                    (case when a.kuota is null then b.kuota else a.kuota end) as kuota,
                                    (case when a.kuota is null then b.kuota else a.kuota end) as kuota_online,
                                    (select count(*) from trans_reservasi where mst_unit_instalasi_mins_kode = '$instalasi' and to_char(trsv_tgl_rencana, 'dd-mm-yyyy') = '$tgl' and nvl(trsv_isbatal,0) = 0 and mst_pegawai_mpg_kode = (case when b.mst_peg_mpg_kode is null then a.mst_peg_mpg_kode else b.mst_peg_mpg_kode end)) as terdaftar
                                from (
                                    select
                                        (mpg_gelar_depan || ' ' || mpg_nama || ' ' || mpg_gelar_belakang) as nama,
                                        tpd.mst_peg_mpg_kode,
                                        to_char(tpd.tpdkr_jam_awal,'hh24:mi') as jam_awal,
                                        to_char(tpd.tpdkr_jam_akhir,'hh24:mi') as jam_akhir,
                                        tpd.tpdkr_kuota as kuota,
                                        tpd.tpdkr_kuota_online as kuota_online
                                    from trans_praktek_dokter  tpd
                                    join mst_pegawai mp on mp.mpg_kode = tpd.mst_peg_mpg_kode and mp.mpg_isaktif = 1
                                    where tpdkr_tgl = to_date('$tgl', 'dd-mm-yyyy')
                                    and tpd.mst_instalasi_mins_kode = '$instalasi'
                                ) a
                                right join
                                (
                                    select
                                        (mpg_gelar_depan || ' ' || mpg_nama || ' ' || mpg_gelar_belakang) as nama, 
                                        mpd.mst_peg_mpg_kode,
                                        to_char(mpd.mpdkr_jam_awal,'hh24:mi') as jam_awal,
                                        to_char(mpd.mpdkr_jam_akhir,'hh24:mi') as jam_akhir, 
                                        mpd.mpdkr_kuota as kuota,
                                        mpd.mpdkr_kuota_online as kuota_online
                                    from mst_praktek_dokter mpd
                                    join ref_hari rh on rh.rhari_nama = upper(mpd.mpdkr_hari)
                                    join mst_pegawai mp on mp.mpg_kode = mpd.mst_peg_mpg_kode and mp.mpg_isaktif = 1
                                    where mpd.mpdkr_isaktif = 1
                                    and to_char(to_date('$tgl', 'dd-mm-yyyy'), 'd') = rh.rhari_kode_db
                                    and mpd.mst_instalasi_mins_kode = '$instalasi'
                                ) b
                                on a.mst_peg_mpg_kode = b.mst_peg_mpg_kode
                                union
                                select
                                    (mpg_gelar_depan || ' ' || mpg_nama || ' ' || mpg_gelar_belakang) as nama,
                                    tpd.mst_peg_mpg_kode,
                                    to_char(tpd.tpdkr_jam_awal,'hh24:mi') as jam_awal,
                                    to_char(tpd.tpdkr_jam_akhir,'hh24:mi') as jam_akhir, 
                                    tpd.tpdkr_kuota as kuota,
                                    tpd.tpdkr_kuota_online as kuota_online,
                                    (select count(*) from trans_reservasi where mst_unit_instalasi_mins_kode = '$instalasi' and mst_pegawai_mpg_kode = mp.mpg_kode and nvl(trsv_isbatal,0) = 0 and to_char(trsv_tgl_rencana, 'dd-mm-yyyy') = '$tgl') as terdaftar
                                from trans_praktek_dokter  tpd
                                join mst_pegawai mp on mp.mpg_kode = tpd.mst_peg_mpg_kode and mp.mpg_isaktif = 1
                                where tpdkr_tgl = to_date('$tgl', 'dd-mm-yyyy')
                                and tpd.mst_instalasi_mins_kode = '$instalasi'
                                minus
                                select
                                    (mpg_gelar_depan || ' ' || mpg_nama || ' ' || mpg_gelar_belakang) as nama,
                                    tpd.mst_peg_mpg_kode,
                                    to_char(tpd.tpdkr_jam_awal,'hh24:mi') as jam_awal,
                                    to_char(tpd.tpdkr_jam_akhir,'hh24:mi') as jam_akhir,
                                    tpd.tpdkr_kuota as kuota,
                                    tpd.tpdkr_kuota_online as kuota_online,
                                    (select count(*) from trans_reservasi where mst_unit_instalasi_mins_kode = '$instalasi' and mst_pegawai_mpg_kode = mp.mpg_kode and nvl(trsv_isbatal,0) = 0 and to_char(trsv_tgl_rencana, 'dd-mm-yyyy') = '$tgl') as terdaftar
                                from trans_praktek_dokter  tpd
                                join mst_pegawai mp on mp.mpg_kode = tpd.mst_peg_mpg_kode and mp.mpg_isaktif = 1
                                where tpdkr_tgl = to_date('$tgl', 'dd-mm-yyyy')
                                and tpd.ref_stat_dok_rsd_kode = 2
                                and tpd.mst_instalasi_mins_kode = '$instalasi'
                            ) pegawai
                            inner join trans_sip_dokter tsd on tsd.mst_pegawai_mpg_kode = pegawai.mpg_kode and tsd.tsd_is_aktif = 1 and to_date('$tgl', 'dd-mm-yyyy') between tsd.tsd_tgl_awal and tsd.tsd_tgl_akhir
                            inner join map_dokter_bpjs mdb on mdb.mst_pegawai_mpg_kode = pegawai.mpg_kode and mdb.ref_jenis_pelayanan_rjply_kode = '$jenispelayanan'
                        )
                    where urut = $nourut";
            $res = $this->db->query($sql)->row();
            $ret['kode_dokter_bpjs'] = !empty($res->mdbpjs_kode_bpjs) ? $res->mdbpjs_kode_bpjs : '';
            $ret['kode_dokter_simrs'] = !empty($res->mpg_kode) ? $res->mpg_kode : '';
        }
        return $ret;
    }

    /*mul*/
    function map_dpjpbpjs($kode_dokter='') {
        $sql = "select mdbpjs_kode_bpjs from map_dokter_bpjs where mst_pegawai_mpg_kode = '".$kode_dokter."' and mdbpjs_isaktif = 1";
        $res = $this->db->query($sql)->row();
        $ret = !empty($res->mdbpjs_kode_bpjs) ? $res->mdbpjs_kode_bpjs : '';
        return $ret;
    }

    function map_instalasi_inhealth($instalasi, $mpg_kode) {
        $this->db->select('mprsas_poli_inhealth');
        $this->db->where('mst_instalasi_mins_kode', $instalasi);
        $this->db->where('mprsas_isaktif', '1');

        $result = $this->db->get('map_poli_rs_askes')->row();

        if(!empty($result->mprsas_poli_inhealth)){
           $ret = $result->mprsas_poli_inhealth;
        }
        else{
           $ret =  $this->map_instalasi_inhealth_by_mpg_kode($mpg_kode);
        }
        return $ret;
    }

    function map_instalasi_inhealth_by_mpg_kode($mpg_kode)
    {
            $this->db->select('ms.msrsb_kode_inhealth');
            $this->db->from('mst_pegawai mp');
            $this->db->join('map_smf_rs_bpjs ms', 'mp.mst_smf_msmf_kode = ms.mst_smf_msmf_kode');
            $this->db->where('mp.mpg_kode', $mpg_kode);
            $result = $this->db->get()->row();
            if(!empty($result)){
                return $result->msrsb_kode_inhealth;
            }
            else{
                return null;
            }
    }
    /*eol mul*/
    function map_smf_askes($smf) {

        $this->db->select('msrsb_poli_bpjs');
        $this->db->where('mst_smf_msmf_kode', $smf);
        $result = $this->db->get('map_smf_rs_bpjs')->row();

        $ret = !empty($result->msrsb_poli_bpjs) ? $result->msrsb_poli_bpjs : 'lai';
        return $ret;
    }

    function get_skdp_kunjungan_sebelumnya($param) {
        $sql = "select tskdp.tskdp_no_surat from trans_kunj_pasien tkp
                left join trans_skdp tskdp on tskdp.trans_kunj_pas_tkpas_id = tkp.tkpas_id
                left join trans_cara_bayar tcb on tcb.trans_kunj_pasien_tkpas_id = tkp.tkpas_id and tcb.tcbyr_jns_bayar = '04.06'
                left join trans_registrasi_keluar trk on trk.trans_kunj_pasien_tkpas_id = tkp.tkpas_id
                where tkp.tkpas_isbatal = 0
                and tkp.ref_jenis_pelayanan_rjply_kode in ('01','02')
                and tkp.tkpas_nosurat = '".$param['no_rujukan']."'
                order by tkp.tkpas_id desc";
        $res = $this->db->query($sql)->row();
        $ret = !empty($res->tskdp_no_surat) ? $res->tskdp_no_surat : '';
        return $ret;
    }

    function get_url_bridging($nama_service = '') {
        $group_server = get_status_setting_general('server_aktif');

        $this->db->select('swsserv_alamat_server');
        $this->db->where('swsserv_grup_ip', $group_server);
        $this->db->where('swsserv_nama_ws', $nama_service);
        $result = $this->db->get('set_web_service_server')->row();

        $ret = !empty($result->swsserv_alamat_server) ? $result->swsserv_alamat_server : '';
        return $ret;
    }

    function get_data_sep($noreg = '') {
        $sql = "select 
                    tcb.tcbyr_nomr,
                    (case when tcb.tcbyr_namapst is not null then tcb.tcbyr_namapst else mp.mpas_nama end) as nama,
                    (case when tcb.tcbyr_tgl_lahir_pst is not null then to_char(tcb.tcbyr_tgl_lahir_pst,'dd-mm-yyyy') else to_char(mp.mpas_tgl_lhr,'dd-mm-yyyy') end) as tgl_lahir,
                    (case when tcb.tcbyr_genderpst is not null then tcb.tcbyr_genderpst else mp.mpas_gender end) as tcbyr_genderpst,
                    tcb.ref_cr_byr_rcb_kode,
                    tcb.ref_gol_peserta_rgp_kode,
                    tcb.tcbyr_nama_jns_peserta,
                    tcb.tcbyr_nama_ppk_i,
                    tcb.tcbyr_kode_ppk_i,
					(select mppkrs_nama from mst_ppkrs where mppkrs_kode = tkp.mst_ppkrs_mppkrs_kode) as nama_ppk_perujuk,
                    (select ref_jenis_ppk_rjppk_kode from mst_ppkrs where mppkrs_kode = tkp.mst_ppkrs_mppkrs_kode) as jenis_ppk_perujuk,
                    to_char(tcb.tcbyr_tgl_awal,'dd-mm-yyyy') as tcbyr_tgl_awal,
                    to_char(tcb.tcbyr_tgl_jaminan,'dd-mm-yyyy') as tcbyr_tgl_jaminan,
                    tcb.tcbyr_nosjp,
                    tcb.tcbyr_nopst,
                    tcb.tcbyr_is_bridging,
                    tcb.tcbyr_catatan as catatan,
                    mui.mins_nama,
                    mui.mins_kode,
                    tcb.ref_kelas_rkls_kode,
                    tkp.ref_jenis_pelayanan_rjply_kode,
                    tkp.tkpas_nosurat,
                    tkp.tkpas_nosurat_internal,
                    (select micd10_penyakit from mst_icd10code where micd10_kode = tkp.tkpas_micd10_kode_perujuk) as penyakit,
                    tkp.tkpas_micd10_kode_perujuk as kode_diagnosa,
                    mpra.mprsas_poli_askes,
                    to_char(tkp.tkpas_tgl_rujuk,'yyyy-mm-dd') as tgl_rujuk_ymd,
                    mp.mpas_notelp,
                    tkp.mst_pegawai_mpg_kode,
                    tkp.tkpas_noreg as noreg,
                    tkp.tkpas_id as id_kunjungan,
                    tkp.tkpas_no_urut_dokter as no_urut_dokter,
                    (select trim(mpg.mpg_gelar_depan||' '||mpg.mpg_nama||' '||mpg.mpg_gelar_belakang) from mst_pegawai mpg where mpg_kode = tkp.mst_pegawai_mpg_kode) as nama_dokter,
                    (select nvl(max(tcdok_cetak_ke),0) from trans_cetak_dok where tcdok_rcdok_kode = 'sep' and tcdok_noreg = '" . $noreg . "') as cetakan_ke
                from trans_cara_bayar tcb
                join trans_kunj_pasien tkp on tkp.tkpas_id = tcb.trans_kunj_pasien_tkpas_id and tkp.tkpas_isbatal = 0
                join mst_unit_instalasi mui on mui.mins_kode = tkp.mst_unit_instalasi_mins_kode
                join mst_pasien mp on mp.mpas_norm = tkp.tkpas_nomr
                left join map_poli_rs_askes mpra on tkp.mst_unit_instalasi_mins_kode = mpra.mst_instalasi_mins_kode and mpra.mprsas_isaktif = 1
                where tcb.tcbyr_noreg = '" . $noreg . "'
                and tcb.tcbyr_jns_bayar = '04.06'";
        $res = $this->db->query($sql)->row();
        return $res;
    }

    function get_data_sep_alias($param = '') {
        $res = array();
        $where = '';
        if (!empty($param['noreg'])) {
            $where .= " and tcb.tcbyr_noreg = '" . $param['noreg'] . "'";
        }
        if (!empty($param['norm'])) {
            $where .= " and tcb.tcbyr_nomr = lpad('" . $param['norm'] . "',8,0)";
        }
        if (!empty($param['jenis_pelayanan'])) {
            $where .= " and tkp.ref_jenis_pelayanan_rjply_kode = '".$param['jenis_pelayanan']."'";
        }
        if (!empty($param['noreg']) || !empty($param['norm'])) {
            $sql = "select 
                    tcb.tcbyr_nomr as norm,
                    (case when tcb.tcbyr_namapst is not null then tcb.tcbyr_namapst else mp.mpas_nama end) as nama,
                    (case when tcb.tcbyr_tgl_lahir_pst is not null then to_char(tcb.tcbyr_tgl_lahir_pst,'dd-mm-yyyy') else to_char(mp.mpas_tgl_lhr,'dd-mm-yyyy') end) as tgl_lahir,
                    (case when tcb.tcbyr_genderpst is not null then tcb.tcbyr_genderpst else mp.mpas_gender end) as gender,
                    tcb.ref_cr_byr_rcb_kode as kode_cara_bayar,
                    tcb.ref_gol_peserta_rgp_kode as kode_gol_pst,
                    tcb.tcbyr_nama_jns_peserta as jenis_peserta,
                    tcb.tcbyr_nama_ppk_i as nama_ppk_1,
                    tcb.tcbyr_kode_ppk_i as kode_ppk_1,
                    (select mppkrs_nama from mst_ppkrs where mppkrs_kode = tkp.mst_ppkrs_mppkrs_kode) as nama_ppk_perujuk,
                    (select ref_jenis_ppk_rjppk_kode from mst_ppkrs where mppkrs_kode = tkp.mst_ppkrs_mppkrs_kode) as jenis_ppk_perujuk,
                    to_char(tcb.tcbyr_tgl_awal,'dd-mm-yyyy') as tgl_awal,
                    to_char(tcb.tcbyr_tgl_jaminan,'dd-mm-yyyy') as tgl_jaminan,
                    tcb.tcbyr_nosjp as no_sep,
                    tcb.tcbyr_nopst as no_peserta,
                    tcb.tcbyr_is_bridging as is_bridging,
                    tcb.tcbyr_catatan as catatan,
                    mui.mins_nama as nama_instalasi,
                    mui.mins_kode as kode_instalasi,
                    tcb.ref_kelas_rkls_kode as kelas,
                    tkp.ref_jenis_pelayanan_rjply_kode as jenis_pelayanan,
                    tkp.tkpas_nosurat as no_surat_rujukan,
                    tkp.tkpas_nosurat_internal as no_surat_rujukan_internal,
                    (select micd10_penyakit from mst_icd10code where micd10_kode = tkp.tkpas_micd10_kode_perujuk) as penyakit,
                    tkp.tkpas_micd10_kode_perujuk as kode_diagnosa,
                    mpra.mprsas_poli_askes as poli_askes,
                    to_char(tkp.tkpas_tgl_rujuk,'yyyy-mm-dd') as tgl_rujuk_ymd,
                    mp.mpas_notelp as no_telp,
                    tkp.mst_pegawai_mpg_kode as kode_dokter,
                    tkp.tkpas_noreg as noreg,
                    tkp.tkpas_id as id_kunjungan,
                    tkp.tkpas_no_urut_dokter as no_urut_dokter,
                    (select trim(mpg.mpg_gelar_depan||' '||mpg.mpg_nama||' '||mpg.mpg_gelar_belakang) from mst_pegawai mpg where mpg_kode = tkp.mst_pegawai_mpg_kode) as nama_dokter,
                    (select nvl(max(tcdok_cetak_ke),0) from trans_cetak_dok where tcdok_rcdok_kode = 'sep' and tcdok_noreg = tcb.tcbyr_noreg) as cetakan_ke
                from trans_cara_bayar tcb
                join trans_kunj_pasien tkp on tkp.tkpas_id = tcb.trans_kunj_pasien_tkpas_id and tkp.tkpas_isbatal = 0
                join mst_unit_instalasi mui on mui.mins_kode = tkp.mst_unit_instalasi_mins_kode
                join mst_pasien mp on mp.mpas_norm = tkp.tkpas_nomr
                left join map_poli_rs_askes mpra on tkp.mst_unit_instalasi_mins_kode = mpra.mst_instalasi_mins_kode and mpra.mprsas_isaktif = 1
                where tcb.tcbyr_jns_bayar = '04.06'
                $where
                and trim(tkp.tkpas_tgl_reg) = trim(sysdate)
                order by tkp.tkpas_id asc";
            $res = $this->db->query($sql)->row();
        }
        return $res;
    }

    public function update_sep_kunjungan_bpjs($params='')
    {
        $this->db->trans_begin;
        $sql = "insert into hist_trans_cara_bayar_pas
                (
                    htcbyrp_id,
                    htcbyrp_tgl_awal,
                    htcbyrp_tgl_akhir,
                    htcbyrp_no_urut,
                    htcbyrp_noreg,
                    htcbyrp_nomr,
                    htcbyrp_jns_bayar,
                    htcbyrp_nosjp,
                    htcbyrp_nopst,
                    htcbyrp_maks_jam,
                    htcbyrp_lastupdate,
                    htcbyrp_userupdate,
                    trans_kunj_pasien_tkpas_id,
                    ref_cr_byr_rcb_kode,
                    mst_peg_mpg_kode,
                    ref_hub_peserta_rhpst_kode,
                    ref_gol_peserta_rgp_kode,
                    ref_kelas_rkls_kode,
                    ref_jns_peg_rjpg_kode,
                    ref_jns_jab_fung_rjjabf_kode,
                    ref_jns_jab_str_rjjabs_kode,
                    ref_gol_peg_rgpg_kode,
                    htcbyrp_mpiks_kode,
                    htcbyrp_nama_peg,
                    htcbyrp_genderpst,
                    htcbyrp_namapst,
                    htcbyrp_tgl_lahir_pst,
                    htcbyrp_catatan,
                    htcbyrp_tgl_jaminan,
                    htcbyrp_nama_jns_peserta,
                    htcbyrp_kode_ppk_i,
                    htcbyrp_nama_ppk_i,
                    htcbyrp_is_bridging,
                    htcbyrp_tgl_jaminan_lama,
                    htcbyrp_no_jaminan_lama
                ) 
                select
                    sc_hist_trans_cara_bayar_pas.nextval as htcbyrp_id,
                    tcbyr_tgl_awal as htcbyrp_tgl_awal,
                    tcbyr_tgl_akhir as htcbyrp_tgl_akhir,
                    tcbyr_no_urut as htcbyrp_no_urut,
                    tcbyr_noreg as htcbyrp_noreg,
                    tcbyr_nomr as htcbyrp_nomr,
                    tcbyr_jns_bayar as htcbyrp_jns_bayar,
                    tcbyr_nosjp as htcbyrp_nosjp,
                    tcbyr_nopst as htcbyrp_nopst,
                    tcbyr_maks_jam as htcbyrp_maks_jam,
                    tcbyr_lastupdate as htcbyrp_lastupdate,
                    tcbyr_userupdate as htcbyrp_userupdate,
                    trans_kunj_pasien_tkpas_id as trans_kunj_pasien_tkpas_id,
                    ref_cr_byr_rcb_kode as ref_cr_byr_rcb_kode,
                    mst_peg_mpg_kode as mst_peg_mpg_kode,
                    ref_hub_peserta_rhpst_kode as ref_hub_peserta_rhpst_kode,
                    ref_gol_peserta_rgp_kode as ref_gol_peserta_rgp_kode,
                    ref_kelas_rkls_kode as ref_kelas_rkls_kode,
                    ref_jns_peg_rjpg_kode as ref_jns_peg_rjpg_kode,
                    ref_jns_jab_fung_rjjabf_kode as ref_jns_jab_fung_rjjabf_kode,
                    ref_jns_jab_str_rjjabs_kode as ref_jns_jab_str_rjjabs_kode,
                    ref_gol_peg_rgpg_kode as ref_gol_peg_rgpg_kode,
                    tcbyr_mpiks_kode as htcbyrp_mpiks_kode,
                    tcbyr_nama_peg as htcbyrp_nama_peg,
                    tcbyr_genderpst as htcbyrp_genderpst,
                    tcbyr_namapst as htcbyrp_namapst,
                    tcbyr_tgl_lahir_pst as htcbyrp_tgl_lahir_pst,
                    tcbyr_catatan || ' # update cek sep terbit pelayanan' as htcbyrp_catatan,
                    tcbyr_tgl_jaminan as htcbyrp_tgl_jaminan,
                    tcbyr_nama_jns_peserta as htcbyrp_nama_jns_peserta,
                    tcbyr_kode_ppk_i as htcbyrp_kode_ppk_i,
                    tcbyr_nama_ppk_i as htcbyrp_nama_ppk_i,
                    tcbyr_is_bridging as htcbyrp_is_bridging,
                    tcbyr_tgl_jaminan_lama as htcbyrp_tgl_jaminan_lama,
                    tcbyr_no_jaminan_lama as htcbyrp_no_jaminan_lama
                from trans_cara_bayar where tcbyr_id = '".$params['id_cara_bayar']."'";
        $this->db->query($sql);

        $sql2 = "update trans_cara_bayar
                set tcbyr_nosjp = '".$params['no_sep']."'
                where tcbyr_id = '".$params['id_cara_bayar']."'";
        $this->db->query($sql2);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return 0;
        } else {
            $this->db->trans_commit();
            return 1;
        }
    }

    /*mul*/
    function get_data_sep_inhealth($noreg = '') {
        $sql = "select 
                    tcb.tcbyr_nomr,
                    tcb.tcbyr_namapst as nama,
                    to_char(tcb.tcbyr_tgl_lahir_pst,'dd-mm-yyyy') as tgl_lahir,
                    to_char(tcb.tcbyr_tgl_lahir_pst,'dd mon yyyy', 'nls_date_language = indonesian') as tgl_lahir_dmony,
                    tcb.tcbyr_genderpst,
                    tcb.ref_cr_byr_rcb_kode,
                    tcb.ref_gol_peserta_rgp_kode,
                    tcb.tcbyr_nama_jns_peserta,
                    tcb.tcbyr_nama_ppk_i,
                    tcb.tcbyr_kode_ppk_i,
                    (select mppkrs_nama from mst_ppkrs where mppkrs_kode = tkp.mst_ppkrs_mppkrs_kode) as nama_ppk_perujuk,
                    (select ref_jenis_ppk_rjppk_kode from mst_ppkrs where mppkrs_kode = tkp.mst_ppkrs_mppkrs_kode) as jenis_ppk_perujuk,
                    to_char(tcb.tcbyr_tgl_awal,'dd-mm-yyyy') as tcbyr_tgl_awal,
                    to_char(tcb.tcbyr_tgl_jaminan,'dd-mm-yyyy') as tcbyr_tgl_jaminan,
                    to_char(tcb.tcbyr_tgl_jaminan,'dd mon yyyy', 'nls_date_language = indonesian') as tcbyr_tgl_jaminan_dmony,
                    tcb.tcbyr_nosjp,
                    tcb.tcbyr_nopst,
                    tcb.tcbyr_is_bridging,
                    tcb.tcbyr_catatan as catatan,
                    mui.mins_nama,
                    mui.mins_kode,
                    tcb.ref_kelas_rkls_kode,
                    tkp.ref_jenis_pelayanan_rjply_kode,
                    tkp.tkpas_nosurat,
                    (select micd10_penyakit from mst_icd10code where micd10_kode = tkp.tkpas_micd10_kode_perujuk) as penyakit,
                    tkp.tkpas_micd10_kode_perujuk as kode_diagnosa,
                    mpra.mprsas_poli_askes,
                    to_char(tkp.tkpas_tgl_rujuk,'yyyy-mm-dd') as tgl_rujuk_ymd,
                    to_char(tkp.tkpas_tgl_rujuk,'dd mon yyyy') as tgl_rujuk_dmony,
                    mp.mpas_notelp,
                    tkp.mst_pegawai_mpg_kode,
                    tkp.mst_unit_instalasi_mins_kode
                from trans_cara_bayar tcb
                join trans_kunj_pasien tkp on tkp.tkpas_id = tcb.trans_kunj_pasien_tkpas_id and tkp.tkpas_isbatal = 0
                join mst_unit_instalasi mui on mui.mins_kode = tkp.mst_unit_instalasi_mins_kode
                join mst_pasien mp on mp.mpas_norm = tkp.tkpas_nomr
                left join map_poli_rs_askes mpra on tkp.mst_unit_instalasi_mins_kode = mpra.mst_instalasi_mins_kode and mpra.mprsas_isaktif = 1
                where tcb.tcbyr_noreg = '" . $noreg . "'
                and tcb.tcbyr_jns_bayar = '".__kode_cara_bayar_inhealth_cob."'";
                //var_dump($sql); die();
        $res = $this->db->query($sql)->row();
        return $res;
    }
    public function get_where($select, $where, $table)
    {
        $this->db->select($select);
        $this->db->where($where);
        $query = $this->db->get($table);
        return $query->result_array();
    }
    public function get_info_sjp($where)
    {

        $sql = "select tcb.tcbyr_nosjp as tcbyr_nosjp from trans_cara_bayar tcb inner join trans_kunj_pasien tkpas on tkpas.tkpas_id = tcb.trans_kunj_pasien_tkpas_id
                where trunc(tcb.tcbyr_tgl_awal) = to_date('".$where['tglpelayanan']."', 'dd-mm-yyyy') and tcb.tcbyr_nomr = '".$where['nomr']."' and tcb.tcbyr_nopst = '".$where['nokainhealth']."'
                and tkpas.tkpas_isbatal = '0'";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    /*eol mul*/

    function get_diagnosa_askes($noreg = '') {
        $this->db->select('mst_icd10cd_micd10_kd');
        $this->db->where('dtdakhir_noreg', $noreg);
        $this->db->where('ref_jns_dgns_rjdg_kd', '02');
        $result = $this->db->get('trans_mr_diagnosa')->row();

        if (!empty($result->mst_icd10cd_micd10_kd)) {
            $ret = $result->mst_icd10cd_micd10_kd;
        } else {
            $this->db->select('mst_icd10cd_micd10_kd');
            $this->db->where('dtdakhir_noreg', $noreg);
            $this->db->where('ref_jns_dgns_rjdg_kd', '01');
            $result = $this->db->get('trans_mr_diagnosa')->row();

            $ret = !empty($result->mst_icd10cd_micd10_kd) ? $result->mst_icd10cd_micd10_kd : '';
        }
        return $ret;
    }

    function get_diagnosa_askes_by_reservasi($kode_reservasi='') {
        $this->db->select('mst_icd10code_micd10_kode');
        $this->db->select('trsv_ket_diagnosa');
        $this->db->where('trsv_id', $kode_reservasi);
        $res = $this->db->get('trans_reservasi')->row();
        return $res;
    }

    function get_kode_reservasi_by_noreg_irna($noreg='') {
        $this->db->select('trsv_id');
        $this->db->where('trsv_noreg_registrasi', $noreg);
        $this->db->where('nvl(trsv_isbatal,0)', 0);
        $res = $this->db->get('trans_reservasi')->row();
        return $res;
    }

    function get_penyebab_sakit($noreg = '') {
        $this->db->select('ref_penyebab_sakit_rps_kode');
        $this->db->where('tkpas_noreg', $noreg);
        $res = $this->db->get('trans_kunj_pasien')->row();
        $ret = !empty($res->ref_penyebab_sakit_rps_kode) ? $res->ref_penyebab_sakit_rps_kode : 0;
        return $ret;
    }

    function get_nextval_tis() {
        $qry_tip_id = $this->db->query("
		    select sc_trans_isian_survey.nextval nextval from dual
		    ");
        return $qry_tip_id->row()->nextval;
    }

    function insert_survey($form_data) {
        if (count($form_data) > 0) {
            $this->db->trans_begin();
            $insert_cmd = '';

            foreach ($form_data as $index => $row) {
                if (!empty($row)) {
                    $x_key = explode('_', $index);
                    $kode_tab_utama = $x_key[1];
                    $kode_kategori = $x_key[2];
                    $kode_isian = $x_key[3];
                    $user = $this->session->userdata('userid');
                    $username = $this->session->userdata('username');

                    if (is_array($row)) {
                        $insert_cmd .= 'all ';
                        foreach ($row as $i_tbl => $v_tbl) {

                            $insert_cmd .= "
							into trans_isian_survey (
								tis_id,
								tis_user_input,
								tis_tgl_input,
								mst_unit_inst_mins_kode,
								tis_nama,
								tis_alamat,
								mst_tab_utm_mtu_kode,
								mst_kat_emr_mkemr_kode,
								mst_isian_mis_kode,
								tis_urutan_isian,
								tis_value,
								tis_lastupdate,
								tis_userupdate
							) 
							values (
								" . $this->get_nextval_tis() . ",
								'$user',
								sysdate,
								null,
								'" . $username . "',
								null,
								'$kode_tab_utama',
								'$kode_kategori',
								'$kode_isian',
								'$i_tbl' /******urutan isian******/
								'$v_tbl',
								sysdate,
								'$user'
							)
							";
                        }

                        $insert_cmd .= "select * from dual";
                    } else {
                        $insert_cmd .= "
			           		into trans_isian_survey (
								tis_id,
								tis_user_input,
								tis_tgl_input,
								mst_unit_inst_mins_kode,
								tis_nama,
								tis_alamat,
								mst_tab_utm_mtu_kode,
								mst_kat_emr_mkemr_kode,
								mst_isian_mis_kode,
								tis_value,
								tis_lastupdate,
								tis_userupdate
							) 
							values (
								" . $this->get_nextval_tis() . ",
								'$user',
								sysdate,
								null,
								'" . $username . "',
								null,
								'$kode_tab_utama',
								'$kode_kategori',
								'$kode_isian',
								'$row',
								sysdate,
								'$user'
							)";
                    }
                }
            }
            // echo $insert_cmd;die;
            $this->db->query("
			delete from trans_isian_survey
			where 
				tis_user_input = '$user'
				and mst_tab_utm_mtu_kode = '$kode_tab_utama'
			");

            $this->db->query("
	     	insert
	     	$insert_cmd
	     	");

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                return false;
            } else {
                $this->db->trans_commit();
                return true;
            }
        } else {
            return false;
        }
    }

    public function get_data_rs() {
       if (defined('mrs_id')) {
            $this->db->where('mrs_id', mrs_id);
        } else {
            $this->db->where('mrs_id', 1);
        }
        $ret = $this->db->get('mst_rs')->row();

        return $ret;
    }

    /**
     * @author esa dwi suryanta <dsuryanta.blogspot.com>
     * @global application_helper
     * @internal get data user previleges
     * @since 11/10/2014
     * @return type
     */
    public function privilages($param) {
        $response = array(
            'view' => false,
            'add' => false,
            'edit' => false,
            'delete' => false,
            'cetak' => false,
            'validasi' => false,
            'batal_validasi' => false
        );
        if (!empty($param['modul_id'])) {

            //variable privileges
            $privileges_view = strtolower($param['modul_id'] . '_v');
            $privileges_add = strtolower($param['modul_id'] . '_a');
            $privileges_edit = strtolower($param['modul_id'] . '_e');
            $privileges_delete = strtolower($param['modul_id'] . '_d');
            $privileges_cetak = strtolower($param['modul_id'] . '_p');
            $privileges_validasi = strtolower($param['modul_id'] . '_o');
            $privileges_batal_validasi = strtolower($param['modul_id'] . '_n');

            //session privileges
            $session_privileges = $this->session->userdata('privileges');
            $privileges = explode('#', $session_privileges);
            foreach ($privileges as $key => $value) {
                $explode_privileges = explode('_', $privileges[$key]);
                if (!empty($explode_privileges[1]) && !empty($explode_privileges[2])) {
                    //session view
                    if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_view) {
                        $response['view'] = true;
                    }
                    //session add
                    if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_add) {
                        $response['add'] = true;
                    }
                    //session edit
                    if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_edit) {
                        $response['edit'] = true;
                    }
                    //session delete
                    if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_delete) {
                        $response['delete'] = true;
                    }
                    //session cetak
                    if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_cetak) {
                        $response['cetak'] = true;
                    }
                    //session validasi
                    if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_validasi) {
                        $response['validasi'] = true;
                    }
                    //session batal validasi
                    if (strtolower($explode_privileges[1] . '_' . $explode_privileges[2]) == $privileges_batal_validasi) {
                        $response['batal_validasi'] = true;
                    }

                    //complete true (break)
                    if (!in_array(false, $response) === true) {
                        break;
                    }
                }
            }
        }
        return $response;
    }

    public function get_data_peserta_bpjs_lokal($nomor = '') {
        $this->db->select('tcb.tcbyr_nopst');
        $this->db->select('tcb.tcbyr_nopst');
        $this->db->select('tcb.tcbyr_namapst');
        $this->db->select('tcb.tcbyr_genderpst');
        $this->db->select('tcb.tcbyr_kode_ppk_i');
        $this->db->select('tcb.tcbyr_nama_ppk_i');
        $this->db->select('tcb.tcbyr_nama_jns_peserta');
        $this->db->select("to_char(tcb.tcbyr_tgl_lahir_pst,'yyyy-mm-dd') as tgl_lahir_pst", false);
        $this->db->select('mp.mpas_norm');
        $this->db->select('mp.mpas_notelp');
        $this->db->select('mp.mpas_noident');
        $this->db->join('trans_kunj_pasien tkp', 'tkp.tkpas_id = tcb.trans_kunj_pasien_tkpas_id and tkp.tkpas_isbatal = 0', 'inner');
        $this->db->join('mst_pasien mp', 'mp.mpas_norm = tkp.tkpas_nomr', 'inner');
        $this->db->where("(tcb.tcbyr_nopst = '".$nomor."' or mp.mpas_noident = '".$nomor."')");
        $this->db->where('tcb.tcbyr_is_bridging', '1');
        $this->db->order_by('tcb.tcbyr_id', 'desc');
        $res = $this->db->get('trans_cara_bayar tcb')->row();
        return $res;
    }
	
	function jenis_ppkrs_vclaim($ppkrs_kode) {
		$this->db->select("case when ref_jenis_ppk_rjppk_kode != '1' then '1' else '2' end jenis_ppkrs", false);
		$this->db->where('mppkrs_kode', $ppkrs_kode);
		$this->db->where('mppkrs_isaktif', 1);
		$res = $this->db->get('mst_ppkrs');
		if($res->num_rows() > 0){
			return $res->row()->jenis_ppkrs;
		}else{
			return '2';
		}
	}

    function get_modul($filter = array()) {
        $this->db->_protect_identifiers = false;
        $this->db->select('mm.mm_modulid', false);
        $this->db->select('mm.mm_label', false);
        $this->db->select('mm.mm_action', false);
        $this->db->where('mm.mm_isaktif', '1', true);

        $this->db->join('mst_privileges mp', 'mp.mst_modul_mm_id = mm.mm_modulid', 'inner');
        $this->db->join('trans_action ta', 'ta.mst_privileges_mp_id = mp.mp_id', 'inner');
        $this->db->join('mst_group mg', 'mg.mg_id = ta.mst_group_mg_id', 'inner');
        $this->db->join('mst_application ma', 'ma.ma_id = mm.mm_ma_id', 'inner');
        $group_list = $this->session->userdata('usergrouplist');
        if ($grouplist) {
            $this->db->where_in('mg.mg_id', $grouplist, true);
        } else {
            $this->db->where('mg.mg_id', $this->session->userdata('usergroupid'), true);
        }
        
        if (!empty($filter['search'])) {
            $this->db->where("mm.mm_label like '%" . strtoupper($filter['search']) . "%'", null, true);
            $this->db->order_by("instr(mm.mm_label,'" . strtoupper($filter['search']) . "')", 'asc');
        }
        $this->db->where('mm.mm_action is not null', null, false);
        $this->db->order_by('mm.mm_label', 'asc');
        $this->db->group_by('mm.mm_modulid,mm.mm_label,mm.mm_action');
        $query = $this->db->get('mst_modul mm');

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return null;
        }
    }

    function cek_is_modul_laporan($uri="") {
        $sql = "select 
                case when trim(mparent.mm_nama) = 'laporan' then 1 else 0 end as is_laporan
                from mst_modul m
                left join mst_modul mparent on mparent.mm_modulid = m.mm_parent
                where m.mm_action = '/$uri'";
        $res = $this->db->query($sql)->row();
        return $res;
    }

    public function get_global_notification($params) {
        $reg_limit = 30; // 30 hari terakhir
        $result = array();
        $start_time = microtime(true);


        if (!empty($params['include']) && in_array('berkas_emr', $params['include'])) {
            $this->db->select("'kelengkapan_berkas_emr' as jenis_notif", false);
            $this->db->select('tkp.tkpas_noreg as no_reg', false);
            $this->db->select('tkp.tkpas_nomr as no_rm', false);
            $this->db->select("to_char(tkp.tkpas_tgl_reg, 'dd-mm-yyyy hh24:mi:ss') as tgl_reg", false);
            $this->db->select("to_char(tkp.tkpas_tgl_reg, 'yyyy/mm/dd hh24:mi:ss') as tgl_reg_sql", false);
            $this->db->select('mp.mpas_nama as nama_pasien', false);
            $this->db->select("nvl(tvbi.tvbina_keterangan_emr,'') as keterangan", false);

            $this->db->from('trans_kunj_pasien tkp');

            $this->db->join('trans_mr_pj_dokter_ply tmpdp', 'tmpdp.trans_kunj_tkpas_id = tkp.tkpas_id', 'left');
            $this->db->join('trans_verif_berkas_inacbg tvbi', 'tvbi.trans_kunj_pas_tkpas_id = tkp.tkpas_id', 'left');
            $this->db->join('trans_registrasi_keluar trk', 'trk.trans_kunj_pasien_tkpas_id = tkp.tkpas_id', 'left');
            $this->db->join('mst_pasien mp', 'mp.mpas_norm = tkp.tkpas_nomr', 'left');

            if (!empty($params['last_date'])) {
                $last_date = date('y/m/d', strtotime($params['last_date'])); // tanggal reg terakhir notif sebelumnya yyyy/mm/dd
                $this->db->where("tkp.tkpas_tgl_reg > trunc(to_date('$last_date', 'yyyy/mm/dd'))", null, false);
                if (!empty($params['limit_days'])) {
                    $top_reg_limit = $params['limit_days'];
                    $this->db->where("tkp.tkpas_tgl_reg < (trunc(to_date('$last_date', 'yyyy/mm/dd')) + $top_reg_limit)", null, false);
                }
            } else {
                $this->db->where("tkp.tkpas_tgl_reg >= trunc(sysdate) - $reg_limit", null, false);
                if (!empty($params['limit_days'])) {
                    $top_reg_limit = $reg_limit - $params['limit_days'];
                    $this->db->where("tkp.tkpas_tgl_reg < trunc(sysdate) - $top_reg_limit", null, false);
                }
            }
            $this->db->where('tkp.tkpas_isbatal', '0', false);
            $this->db->where('trk.tregkel_id is null', null, false);
            $this->db->where("tvbi.tvbina_is_lengkap_emr", '0', true);
            $this->db->where('tmpdp.mst_peg_mpg_kode', $params['kode_pegawai'], true);

            $this->db->order_by('tkp.tkpas_tgl_reg', 'asc');

            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $data = $query->result();
                foreach ($data as $row) {
                    $result[$row->tgl_reg_sql.'|berkas_emr'] = array(
                        'no_reg' => $row->no_reg,
                        'no_rm' => $row->no_rm,
                        'tgl_reg' => $row->tgl_reg,
                        'nama_pasien' => $row->nama_pasien,
                        'keterangan' => $row->keterangan,
                    );
                }
            }
        }

        if (!empty($params['include']) && in_array('pulang_h-1', $params['include'])) {
            $this->db->select("'rencana_pulang_h-1' as jenis_notif", false);
            $this->db->select('tkp.tkpas_noreg as no_reg', false);
            $this->db->select('tkp.tkpas_nomr as no_rm', false);
            $this->db->select("to_char(tkp.tkpas_tgl_reg, 'dd-mm-yyyy hh24:mi:ss') as tgl_reg", false);
            $this->db->select("to_char(tkp.tkpas_tgl_reg, 'yyyy/mm/dd hh24:mi:ss') as tgl_reg_sql", false);
            $this->db->select('mp.mpas_nama as nama_pasien', false);

            $this->db->from('trans_kunj_pasien tkp');

            $this->db->join('trans_mr_pj_dokter_ply tmpdp', 'tmpdp.trans_kunj_tkpas_id = tkp.tkpas_id', 'left');
            $this->db->join('trans_registrasi_keluar trk', 'trk.trans_kunj_pasien_tkpas_id = tkp.tkpas_id', 'left');
            $this->db->join('trans_rencana_pulang trp', "trp.trans_kunj_pasien_tkpas_id = tkp.tkpas_id and trp.trpul_is_batal = '0'", 'left');
            $this->db->join('mst_pasien mp', 'mp.mpas_norm = tkp.tkpas_nomr', 'left');

            if (!empty($params['last_date'])) {
                $last_date = date('y/m/d', strtotime($params['last_date'])); // tanggal reg terakhir notif sebelumnya yyyy/mm/dd
                $this->db->where("tkp.tkpas_tgl_reg > trunc(to_date('$last_date', 'yyyy/mm/dd'))", null, false);
                if (!empty($params['limit_days'])) {
                    $top_reg_limit = $params['limit_days'];
                    $this->db->where("tkp.tkpas_tgl_reg < (trunc(to_date('$last_date', 'yyyy/mm/dd')) + $top_reg_limit)", null, false);
                }
            } else {
                $this->db->where("tkp.tkpas_tgl_reg >= trunc(sysdate) - $reg_limit", null, false);
                if (!empty($params['limit_days'])) {
                    $top_reg_limit = $reg_limit - $params['limit_days'];
                    $this->db->where("tkp.tkpas_tgl_reg < trunc(sysdate) - $top_reg_limit", null, false);
                }
            }
            $this->db->where('tkp.tkpas_isbatal', '0', false);
            $this->db->where('trk.tregkel_id is null', null, false);
            $this->db->where("trpul_tgl_rencana_pulang < trunc(sysdate)+2 and trpul_tgl_rencana_pulang >= trunc(sysdate)+1", null, false);
            $this->db->where('tmpdp.mst_peg_mpg_kode', $params['kode_pegawai'], true);

            $this->db->order_by('tkp.tkpas_tgl_reg', 'asc');

            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $data = $query->result();
                foreach ($data as $row) {
                    $result[$row->tgl_reg_sql.'|pulang_h-1'] = array(
                        'no_reg' => $row->no_reg,
                        'no_rm' => $row->no_rm,
                        'tgl_reg' => $row->tgl_reg,
                        'nama_pasien' => $row->nama_pasien,
                    );
                }
            }
        }

        if (!empty($params['include']) && in_array('esign_ulang', $params['include'])) {

            $this->load->model('sign/trans_sign_model');
            $this->db->select("to_char(tkp.tkpas_tgl_reg, 'yyyy/mm/dd hh24:mi:ss') as tgl_reg_sql", false);
            $esign = $this->trans_sign_model->data_request_re_esign_by_params(array('status_request'=> 2, 'kode_pegawai' => $params['kode_pegawai']));
            if ($esign) {
                foreach ($esign as $row) {
                    $result[$row['tgl_reg_sql'].'|esign_ulang'] = array(
                        'no_reg' => $row['no_reg'],
                        'no_rm' => $row['no_rm'],
                        'tgl_reg' => $row['tgl_reg'],
                        'nama_pasien' => $row['nama_pasien'],
                    );
                }
            }
        }

        if (!empty($params['include']) && in_array('siap_esign', $params['include'])) {
            $this->db->select("'siap_esign' as jenis_notif", false);
            $this->db->select('tkp.tkpas_noreg as no_reg', false);
            $this->db->select('tkp.tkpas_nomr as no_rm', false);
            $this->db->select("to_char(tkp.tkpas_tgl_reg, 'dd-mm-yyyy hh24:mi:ss') as tgl_reg", false);
            $this->db->select("to_char(tkp.tkpas_tgl_reg, 'yyyy/mm/dd hh24:mi:ss') as tgl_reg_sql", false);
            $this->db->select('mp.mpas_nama as nama_pasien', false);

            $this->db->from('trans_kunj_pasien tkp');

            $this->db->join('trans_mr_pj_dokter_ply tmpdp', 'tmpdp.trans_kunj_tkpas_id = tkp.tkpas_id', 'left');
            $this->db->join('trans_registrasi_keluar trk', 'trk.trans_kunj_pasien_tkpas_id = tkp.tkpas_id', 'left');
            $this->db->join('trans_verif_berkas_inacbg tvbi', 'tvbi.trans_kunj_pas_tkpas_id = tkp.tkpas_id', 'left');
            $this->db->join('trans_dokumen_digital tdd', "tdd.tdd_id_data = tkp.tkpas_noreg and ref_kat_dok_digital_rkdd_kode = '".rkdd_kode_resume_medis."'", 'left');
            $this->db->join('mst_pasien mp', 'mp.mpas_norm = tkp.tkpas_nomr', 'left');

            if (!empty($params['last_date'])) {
                $last_date = date('y/m/d', strtotime($params['last_date'])); // tanggal reg terakhir notif sebelumnya yyyy/mm/dd
                $this->db->where("tkp.tkpas_tgl_reg > trunc(to_date('$last_date', 'yyyy/mm/dd'))", null, false);
                if (!empty($params['limit_days'])) {
                    $top_reg_limit = $params['limit_days'];
                    $this->db->where("tkp.tkpas_tgl_reg < (trunc(to_date('$last_date', 'yyyy/mm/dd')) + $top_reg_limit)", null, false);
                }
            } else {
                $this->db->where("tkp.tkpas_tgl_reg >= trunc(sysdate) - $reg_limit", null, false);
                if (!empty($params['limit_days'])) {
                    $top_reg_limit = $reg_limit - $params['limit_days'];
                    $this->db->where("tkp.tkpas_tgl_reg < trunc(sysdate) - $top_reg_limit", null, false);
                }
            }
            $this->db->where('tkp.tkpas_isbatal', '0', false);
            $this->db->where('trk.tregkel_id is null', null, false);
            $this->db->group_start();
            $this->db->where("tvbi.tvbina_is_siap_esign", '1', true);
            $this->db->or_where("tdd_id is not null", null, false);
            $this->db->group_end();
            $this->db->where('tmpdp.mst_peg_mpg_kode', $params['kode_pegawai'], true);

            $this->db->order_by('tkp.tkpas_tgl_reg', 'asc');

            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $data = $query->result();
                foreach ($data as $row) {
                    $result[$row->tgl_reg_sql.'|siap_esign'] = array(
                        'no_reg' => $row->no_reg,
                        'no_rm' => $row->no_rm,
                        'tgl_reg' => $row->tgl_reg,
                        'nama_pasien' => $row->nama_pasien,
                    );
                }
            }
        }

        $end_time = microtime(true);
        // $this->load->model('sys/sys_model');
        // $this->sys_model->save_to_sys_log(array(
        //     'aksi' => 'log global notif',
        //     'data' => array(
        //         'processing_time' => round($end_time - $start_time,2).'s',
        //         'url' => uri_string(),
        //         'referrer' => $_server['http_referer'],
        //     ),
        //     'user' => $this->session->userdata('username'),
        //     'modul' => 'main',
        //     'aplikasi' => 'global from footer',
        //     'ipaddress' => $_server['remote_addr'],
        //     'issukses' => 1,
        // ));

        return $result;
    }

}

/*
 * file : main_model.php
 * location: /app/models/
 * 
 */