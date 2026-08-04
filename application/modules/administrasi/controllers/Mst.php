<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('administrasi/master_model');
        $this->menu['top_menu'] = true;
    }

    public function index() {
        $this->menu['hide_ads'] = true;
        $data['page'] = 'home';
        $this->render('main/main', $data, $this->menu);
    }


    /*
    php7
    nanank - 22/04/2020
    mengganti default value variable data yg semula $data = '' menjadi $data = array() (beda tipe data);
     */
    public function mst_group() {
        //$data = '';
        $data = array();
        $data['list_group'] = $this->master_model->get_group();
        $data['list_apps'] = $this->master_model->list_application();

        $this->render('administrasi/master_group', $data, $this->menu, false);
    }

    public function save_group() {
        $inputs = $this->input->post();
        if (!empty($inputs['formaction'])) {
            $ret = $this->master_model->save_group($inputs);
        } else {
            $ret['message'] = 'aksi tidak teridentifikasi';
        }
        echo json_encode($ret);
    }

    public function getgroup() {
        if (!empty($_POST['id'])) {
            $data = $this->master_model->get_group($_POST['id']);
            $priveleges = $this->master_model->get_group_priveleges($_POST['id']);
            $priveleges = explode("#", $priveleges);
            $unit_instalasi = explode("#", $data[0]->mst_instalasi_mins_kode);
            $unit_satker = explode("#", $data[0]->mst_unit_msu_kode);
            $data = array(
                'data' => $data[0],
                'priveleges' => $priveleges,
                'unit_instalasi' => $unit_instalasi,
                'unit_satker' => $unit_satker
            );
            echo json_encode($data);
        }
    }

     /*
    php7
    nanank - 22/04/2020
    mengganti default value variable data yg semula $data = '' menjadi $data = array() (beda tipe data);
     */
    public function mst_user() {

        $data = array();
        $this->menu['active'] = 2;
        if (!empty($_POST['formaction'])) {
            if (empty($_POST['aktif'])) {
                $is_aktif = 0;
            } else {
                $is_aktif = 1;
                unset($_POST['aktif']);
            }

            $kode_unit = !empty($_POST['list_satker']) ? implode('#', $_POST['list_satker']) : '';
            
            $is_residen = '0';
            if (!empty($_POST['status_pegawai'])) {
                $is_residen = ($_POST['status_pegawai'] == 'residen') ? '1' : '0';
            }

            $username = strtolower(str_replace(array("'", '"'), '',$_POST['username']));
            $params = array(
                'mu_username' => $username,
                'mu_namalengkap' => $_POST['namalengkap'],
                'mst_group_mg_id' => $_POST['group'],
                'mu_isaktif' => $is_aktif,
                'mu_islogin' => '1',
                'mu_userupdate' => $this->session->userdata('userid'),
                'mst_unit_msu_kode' => $kode_unit,
                'mu_email' => $_POST['email']
            );


                //$params['mst_peg_mpg_kode'] = !empty($_POST['pegawai']) ? $_POST['pegawai'] : '';
                $params['mst_peg_res_mpres_kode'] = null;
                $params['mu_is_resident'] = '0';

            
            if (!empty($_POST['password'])) {
                $params['mu_password'] = $this->encryption->sha1($_POST['password']);
                $params['mu_new_password'] = password_hash($this->security->xss_clean($this->input->post('password')), PASSWORD_BCRYPT, array('cost' => 13));
            }

            switch ($_POST['formaction']) {
                case 'add':
                    //cek jika username sudah ada di database
                    $check = $this->master_model->check_user($username);
                    if (!empty($check)) {
                        $data['message'] = array(0, 'username ' . $username . ' sudah terpakai');
                    } else {
                        $insert = $this->master_model->save_user($params,'input');
                        if ($insert) {
                            $data['message'] = array(1, 'data berhasil disimpan');
                        } else {
                            $data['message'] = array(0, 'data belum tersimpan');
                        }
                    }
                    break;
                case 'edit':
                    $edit = $this->master_model->save_user($params,'edit',$_POST['id']);
                    if ($edit) {
                        $data['message'] = array(1, 'data berhasil diubah');
                    } else {
                        $data['message'] = array(0, 'data belum terubah');
                    }
                    break;
            }
        }
        $satker = $this->master_model->get_all_satker();
        $data['list_satker_json'] = json_encode($satker);
        // $data['list_user'] = array();
        // $data['list_user'] = $this->master_model->get_users();
        $this->render('administrasi/master_user', $data, $this->menu);
    }

    public function listuser() {
        $per_page = isset($_GET['limit']) ? $_GET['limit'] : 10;
        $offset = isset($_GET['offset']) ? $_GET['offset'] : 0;
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        $result = $this->master_model->get_users($offset, $per_page, $search);

        $data = array();
        foreach($result as $i=>$row){
            $row->no = ($i+1);
            $data[] = $row;
        }


        
        $jsonData["total"] = $this->master_model->get_count_users($search);
        $jsonData["totalNotFiltered"] = $this->master_model->get_count_users();
        $jsonData["rows"] = $data;

        echo json_encode($jsonData);
    }

    public function getuser() {
        if (!empty($_POST['id'])) {
            $data = $this->master_model->get_user($_POST['id']);
            echo json_encode($data);
        }
    }

    function del_user() {
        if (!empty($_POST['id'])) {
            $params = array(
                ':p_tipe' => 'delete',
                ':p_user_id' => $_POST['id'],
                ':pusername' => '',
                ':ppassword' => '',
                ':pnama_lengkap' => '',
                ':pgroup_id' => '',
                ':pis_aktif' => '',
                ':pis_login' => '',
                ':puser_update' => '',
                ':punit_kode' => '',
                ':pemail' => '',
                ':ppegawai' => '',
                ':pisresiden' => '',
                ':retval' => ''
            );

            $delete = $this->master_model->proc_user($params);
            if ($delete) {
                $this->session->set_flashdata('success', 'data user berhasil dihapus');
            } else {
                $this->session->set_flashdata('error', 'data user belum dihapus');
            }
        } else {
            $this->session->set_flashdata('error', 'data user belum dihapus');
            redirect('administrasi/mst/mst_user');
        }
    }

    function del_group() {
        if (!empty($_POST['id'])) {
            $params = array(
                ':p_tipe' => 'delete',
                ':p_kode' => $_POST['id'],
                ':p_nama' => '',
                ':p_ket' => '',
                ':p_kode_instalasi' => '',
                ':p_is_pelayanan' => '',
                ':p_kode_application' => '',
                ':p_user_update' => '',
                ':retval' => ''
            );

            $delete = $this->master_model->proc_group($params);
            if ($delete) {
                $this->session->set_flashdata('success', 'data grup berhasil dihapus');
            } else {
                $this->session->set_flashdata('error', 'data grup belum dihapus');
            }
        } else {
            return false;
        }
    }

    public function set_ip() {

        $model = array('administrasi/master_model', 'administrasi/instalasi_model');
        $this->load->model($model);
        $action = isset($_POST['hidden_action']) ? $_POST['hidden_action'] : '';
        if ($action == "tambah") {
            $aktif = isset($_POST['isaktif']) ? $_POST['isaktif'] : 0;
            $fields = array(
                $_POST['ip_address'],
                $_POST['mst_unit_inst_mins_kode'],
                $aktif,
                '1',
                $this->session->userdata('userid')
            );

            $insert = $this->master_model->insert_com($fields);
            $this->log_activity('tambah setting ip gudang', serialize($fields), $this->session->userdata('userid'), 'setting komputer', 'system', $_SERVER['remote_addr'], '1');
        } else if ($action == "edit") {
            $aktif = isset($_POST['isaktif']) ? $_POST['isaktif'] : 0;
            $fields = array(
                $_POST['ip_address'],
                $_POST['mst_unit_inst_mins_kode'],
                $aktif,
                '1',
                $this->session->userdata('userid')
            );

            $id = $_POST['kode'];
            $update = $this->master_model->update_com($fields, $id);
            $this->log_activity('update setting ip gudang', $id, $this->session->userdata('userid'), 'setting komputer', 'system', $_SERVER['remote_addr'], '1');
        } else if (($action == "hapus")) {

            $id = $_POST['id'];
            $update = $this->master_model->delete_com($id);
            $this->log_activity('hapus setting ip gudang', $id, $this->session->userdata('userid'), 'setting komputer', 'system', $_SERVER['remote_addr'], '1');
        }

        $data['unit_instalasi'] = $this->instalasi_model->get_all_unit_instalasi_with_gudang_info();
        $data['mst_comp_instalasi'] = $this->master_model->get_mst_comp_instalasi_gdg()->result_array();

        $data['user_id'] = $this->session->userdata('userid');
        $data['fullname'] = $this->session->userdata('fullname');
        $this->render('administrasi/set_ip', $data, $this->menu, false);
    }

    public function set_ip_umum() {

        $model = array('administrasi/master_model', 'administrasi/instalasi_model');
        $this->load->model($model);
        $action = isset($_POST['hidden_action']) ? $_POST['hidden_action'] : '';
        if ($action == "tambah") {
            $aktif = isset($_POST['isaktif']) ? $_POST['isaktif'] : 0;
            $fields = array(
                $_POST['ip_address'],
                $_POST['mst_unit_inst_mins_kode'],
                $aktif,
                $_POST['group_app'],
                $this->session->userdata('userid')
            );

            $insert = $this->master_model->insert_com($fields);
            $this->log_activity('tambah setting ip umum', serialize($fields), $this->session->userdata('userid'), 'setting komputer', 'system', $_SERVER['remote_addr'], '1');
        } else if ($action == "edit") {
            $aktif = isset($_POST['isaktif']) ? $_POST['isaktif'] : 0;
            $fields = array(
                $_POST['ip_address'],
                $_POST['mst_unit_inst_mins_kode'],
                $aktif,
                $_POST['group_app'],
                $this->session->userdata('userid')
            );

            $id = $_POST['kode'];
            $update = $this->master_model->update_com($fields, $id);
            $this->log_activity('update setting ip umum', $id, $this->session->userdata('userid'), 'setting komputer', 'system', $_SERVER['remote_addr'], '1');
        } else if (($action == "hapus")) {

            $id = $_POST['id'];
            $update = $this->master_model->delete_com($id);
            $this->log_activity('hapus setting ip umum', $id, $this->session->userdata('userid'), 'setting komputer', 'system', $_SERVER['remote_addr'], '1');
        }

        $data['unit_instalasi'] = $this->instalasi_model->get_all_level3();
        $data['kode_app'] = $this->master_model->get_aplikasi();
        $data['mst_comp_instalasi'] = $this->master_model->get_mst_comp_instalasi_all()->result_array();
        $data['user_id'] = $this->session->userdata('userid');
        $data['fullname'] = $this->session->userdata('fullname');
        $this->render('administrasi/set_ip_umum', $data, $this->menu, false);
    }

    function master_setting_general() {
        $data['list_setting'] = $this->master_model->get_master_setting_general();
        $this->render('administrasi/master_setting_general', $data, $this->menu, false);
    }

    function get_unit_tree_by_privilege() {
        $group_privilege = $_POST['group_privilege'];
        show_multi_select_unit_by_privilege($group_privilege);
    }
    
    function listgroup() {
        if (!empty($_GET['q'])) {
            $key = $_GET['q'];

            $query = $this->db->query("select mg_id, mg_namegroup from mst_group where lower(mg_namegroup) like lower('%" . $key . "%')");

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $data[] = array(
                        "id" => $row->mg_id,
                        "text" => $row->mg_namegroup);
                }
            } else {
                $data[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
            }
            echo json_encode($data);
        }
    }

    function listpegawai() {
        $key = $_GET['q']; 
        $kode_pegawai = $_GET['kode_pegawai']; 
        $profesi = $_GET['profesi']; 
        $is_user = $_GET['is_user']; 
        $jenis_ketenaga_kerjaan = $_GET['jenis_ketenaga_kerjaan']; 
        $jenis_ketenaga_kerjaan_list = $_GET['jenis_ketenaga_kerjaan_list']; 

        if (!empty($key) || !empty($kode_pegawai) || !empty($profesi)) { 
            $additional_filter = "";  

            if (!empty($kode_pegawai)) 
                $additional_filter = " lower(mpg.mpg_kode) = lower('$kode_pegawai') and ";
            
            if (!empty($profesi))  
                $additional_filter .= " lower(rkkp.rkppa_nama) = lower('$profesi') and ";

            if (!empty($is_user))  
                $additional_filter .= " (case when mu.mu_userid is null then 0 else 1 end) = lower('$is_user') and ";
    
            if (!empty($jenis_ketenaga_kerjaan))  
                $additional_filter .= " rjkt.rjktk_kode = '$jenis_ketenaga_kerjaan' and ";
            
            if (!empty($jenis_ketenaga_kerjaan_list))  
                $additional_filter .= " rjkt.rjktk_kode in ($jenis_ketenaga_kerjaan_list) and ";
            
             
            $query = $this->db->query("
		        select * from ( 
                    select distinct
                        mpg_kode,
                        mpg_gelar_depan,
                        mpg_gelar_belakang,
                        mpg_nama,mpg_nip,
                        ltrim(mpg_gelar_depan||' '||mpg_nama||' '||mpg_gelar_belakang) as mpg_nama_full
                     from 
                        mst_pegawai mpg
                        left join trans_ketenagakerjaan tktk on mpg.mpg_kode = tktk.mst_peg_mpg_kode
                        left join ref_jenis_ketenagakerjaan rjkt on tktk.ref_jns_tngkrj_rjktk_kode = rjkt.rjktk_kode 
                        left join ref_kelompok_ppa rkkp on rjkt.ref_kel_ppa_rkppa_kode = rkkp.rkppa_kode
                        left join mst_user mu on mu.mst_peg_mpg_kode = mpg.mpg_kode
                     where $additional_filter
                        (
                            lower(mpg_kode) like lower('%" . $key . "%') or lower(mpg_nama) like lower('%" . $key . "%')
                            or lower(ltrim(mpg_gelar_depan||' '||mpg_nama||' '||mpg_gelar_belakang)) like lower('%" . $key . "%')
                            and mpg_isaktif = '1'
                        )
                     order by mpg_nama asc
                 ) where rownum <= 10
            ");

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $data[] = array(
                        "id" => $row->mpg_kode,
                        "namapegawai" => $row->mpg_nama,
                        "namapegawaifull" => $row->mpg_nama_full,
                        "text" => $row->mpg_nip . ' - ' . $row->mpg_nama);
                }
            } else {
                $data[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
            }

            echo json_encode($data);
        }
    }

    public function get_list_pegawai(){
        if (!empty($_POST['status'])) {
            $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
            $data = $this->master_model->get_list_pegawai($_POST['status'],$key);
            echo json_encode($data);
        }
    }

    public function get_pegawai(){
        if (!empty($_POST['status'])) {
            $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
            $data = $this->master_model->get_pegawai($_POST['status'],$key);
            echo json_encode($data);
        }
    }

    public function load_form_privileges() {
        $appId = $this->input->post('appid');
        $idGroup = $this->input->post('idGroup');

        // Kompatibilitas untuk pemanggil lama. View mst_group menggunakan
        // idGroup; sebelumnya controller hanya membaca id_group sehingga
        // hak akses seluruh master selalu ditampilkan saat tree dimuat ulang.
        if ($idGroup === NULL || $idGroup === FALSE || $idGroup === '') {
            $idGroup = $this->input->post('id_group');
        }

        if (!empty($appId) && ctype_digit((string) $appId)) {
            if ($idGroup !== NULL && $idGroup !== FALSE && $idGroup !== '' && !ctype_digit((string) $idGroup)) {
                $res['status'] = 0;
                $res['message'] = 'group id tidak valid';
                echo json_encode($res);
                return;
            }

            $res['status'] = 1;
            $res['list_module'] = $this->master_model->get_all_module($appId, $idGroup);
        } else {
            $res['status'] = 0;
            $res['message'] = 'aplikasi tidak valid';
        }
        echo json_encode($res);
    }

    public function load_dropdown_tree() {
        $groupid = !empty($_POST['group_id']) ? $_POST['group_id'] : '';
        $satker = $this->master_model->get_all_satker($groupid);
        $unit = $this->master_model->get_all_unit($groupid);
        $res['list_unit_json'] = json_encode($unit);
        $res['list_satker_json'] = json_encode($satker);
        echo json_encode($res);
    }

    public function load_dropdown_tree_user() {
        $userid = !empty($_POST['user_id']) ? $_POST['user_id'] : '';
        $satker = $this->master_model->get_all_satker($userid,true);
        $res['list_satker_json'] = json_encode($satker);
        echo json_encode($res);
    }

    public function save_privileges() {
        $input = $this->input->post();
        $groupIdValid = isset($input['idGroup'])
            && ctype_digit((string) $input['idGroup'])
            && (int) $input['idGroup'] > 0;
        $appIdValid = isset($input['appid'])
            && ctype_digit((string) $input['appid'])
            && (int) $input['appid'] > 0;

        if ($groupIdValid && $appIdValid) {
            $privileges = array_keys($input, "on");
            $priv = array();
            foreach ($privileges as $key => $value) {
                if (preg_match('/^[0-9]+_[VAEDPON]$/i', $value)) {
                    $priv[] = strtoupper($value);
                }
            }

            // Array kosong berarti seluruh hak akses pada aplikasi ini dihapus.
            $data['privilege'] = $priv;
            $data['appid'] = $input['appid'];
            $data['groupid'] = $input['idGroup'];
            $res = $this->master_model->update_privileges_group($data);

            if ((int) $res['status'] === 1) {
                // Menu dan privilege disimpan di session. Kosongkan cache agar
                // request berikutnya membangun ulang dari trans_action terbaru.
                $this->session->unset_userdata('a_list');
                $this->session->unset_userdata('ul_first');
                $this->session->unset_userdata('modulappmenu');
                $this->session->unset_userdata('string_menu_html');
                $this->session->unset_userdata('privileges');
            }

            $res['received_count'] = count($priv);
            $res['client_revision'] = isset($input['client_revision'])
                ? $input['client_revision']
                : 'legacy-or-cached-client';
            if ((int) $res['status'] === 1) {
                $res['message'] .= ' | request diterima: ' . count($priv)
                    . ' (' . $res['client_revision'] . ')';
            }
        } else {
            $res['status'] = 0;
            $res['message'] = 'group id atau aplikasi tidak valid';
        }

        echo json_encode($res);
    }

    public function batch_nip_dokter() {

        $this->db->select('mpg_nip as mu_username', false);
        $this->db->select('mpg_handkey as mu_password', false);
        $this->db->select("trim(mpg_gelar_depan||' '||mpg_nama||' '||mpg_gelar_belakang) as mu_namalengkap", false);
        $this->db->select('394 as mst_group_mg_id', false);
        $this->db->select('1 as mu_isaktif', false);
        $this->db->select('1 as mu_islogin', false);
        $this->db->select('sysdate as mu_lastupdate', false);
        $this->db->select('743 as mu_userupdate', false);
        $this->db->select('null as mst_unit_msu_kode', false);
        $this->db->select('null as mu_email,', false);
        $this->db->select('mpg_kode as mst_peg_mpg_kode', false);
        $this->db->select('null as mst_peg_res_mpres_kode', false);
        $this->db->select('0 as mu_is_resident', false);
        $this->db->where('mpg_tipe_pegawai', '1');
        $this->db->where('mpg_handkey is not null', null);
        $this->db->where('mpg_nip is not null', null);
        $this->db->where('mst_smf_msmf_kode is not null', null);
        $this->db->order_by('mpg_nip', 'asc');
        $res = $this->db->get('mst_pegawai')->result();

        foreach ($res as $key => $val) {
            $sql = "insert into mst_user(
                        mu_userid,
                        mu_username,
                        mu_password,
                        mu_namalengkap, 
                        mst_group_mg_id, 
                        mu_isaktif, 
                        mu_islogin, 
                        mu_lastupdate, 
                        mu_userupdate,
                        mst_unit_msu_kode,
                        mu_email,
                        mst_peg_mpg_kode,
                        mst_peg_res_mpres_kode, 
                        mu_is_resident) 
                    values(
                        sec_user.nextval,
                        '$val->mu_username',
                        '".$this->encrypt->sha1($val->mu_password)."',
                        '".$val->mu_password."',
                        '".str_replace("'", "''", $val->mu_namalengkap)."', 
                        '$val->mst_group_mg_id', 
                        '$val->mu_isaktif', 
                        '$val->mu_islogin', 
                        '$val->mu_lastupdate', 
                        '$val->mu_userupdate',
                        '$val->mst_unit_msu_kode',
                        '$val->mu_email',
                        '$val->mst_peg_mpg_kode',
                        '$val->mst_peg_res_mpres_kode', 
                        '$val->mu_is_resident'
                    );";
            echo $sql.'<br>';
        }
    }
}

/*
 * app/controllers/master.php
 */