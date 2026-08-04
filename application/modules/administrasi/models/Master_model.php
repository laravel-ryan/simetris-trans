<?php

class Master_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    //grup//
    public function save_group($input){
        
        $data = array(
                'mg_namegroup' => !empty($input['groupname']) ? str_replace("'", "''", $input['groupname']) : '',
                'mg_ketgroup' => !empty($input['groupdescription']) ? $input['groupdescription'] : '',
                'mg_userupdate' => $this->session->userdata('userid'),
                'mst_instalasi_mins_kode' => !empty($input['unit_instalasi']) ? implode('#', $input['unit_instalasi']) : null,
                'mg_is_instalasi_ply' => !empty($input['is_pelayanan']) ? '1' : '0',
                'mst_application_ma_id' => !empty($input['application']) ? $input['application'] : null,
                'mst_unit_msu_kode' => !empty($input['list_satker']) ? implode('#', $input['list_satker']) : null,
                'mst_instalasi_mins_kode_def' => !empty($input['instalasi_default']) ? $input['instalasi_default'] : null, 
                'mst_unit_msu_kode_def' => !empty($input['satker_default']) ? $input['satker_default'] : null,
                'mg_is_allow_register' => !empty($input['is_allow_register']) ? '1' : '0'
            );
        $this->db->set('mg_lastupdate', 'current_timestamp', false);
        if ($input['formaction'] == 'add') {

            $groupIds = $this->ora_get_sequence('sec_group');
            $this->db->set('mg_id', $groupIds);
            $insert = $this->db->insert('mst_group', $data);    
            if ($insert) {
                $ret['status'] = 1;
                $ret['message'] = 'data group berhasil disimpan';
            } else {
                $ret['status'] = 0;
                $ret['message'] = 'data group gagal disimpan';
            }
        } else if ($input['formaction'] == 'edit') {
            if (!empty($input['idGroup'])) {
                $this->db->where('mg_id', $input['idGroup']);
                $update = $this->db->update('mst_group', $data);
                if ($update) {
                    $ret['status'] = 1;
                    $ret['message'] = 'data group berhasil diubah';
                } else {
                    $ret['status'] = 0;
                    $ret['message'] = 'data group gagal diubah';
                }
            } else {
                $ret['status'] = 0;
                $ret['message'] = 'id group yang akan diubah tidak dikenali';
            }
        } else {
            $ret['status'] = 0;
            $ret['message'] = 'aksi tombol tidak teridentifikasi';
        }
        return $ret;
    }

    public function search_group($name='') {
        $qry = $this->ora_call_procedure_cursor('view_group', array(":p_tipe" => "byname", ":p_param" => "%".$name."%", ":p_cursor" => ""));
        return $qry;
    }

    public function get_group($groupid=''){
       if (!empty($groupid)) {
            $this->db->where('mg_id', $groupid);
        }
        $this->db->select('*');
        $this->db->from('mst_group');
        $this->db->join('mst_application', 'mst_application.ma_id = mst_group.mst_application_ma_id', 'left');

        $sql = $this->db->get()->result();
        return $sql;
    }

    public function get_group_priveleges($groupid=''){
        // $qry = $this->ora_call_procedure("view_modul_bygroup", array(":p_group_id" => $groupid, ":retval" => ""));
        // return $qry;
        $this->db->select('ma.ma_id', false);
        $this->db->select('mp.mst_modul_mm_id', false);
        $this->db->select('mp.mp_nama', false);

        $this->db->from('mst_modul mm');
        $this->db->join('mst_privileges mp', 'mp.mst_modul_mm_id = mm.mm_modulid', 'left');
        $this->db->join('trans_action ta', 'ta.mst_privileges_mp_id = mp.mp_id', 'left');
        $this->db->join('mst_group mg', 'mg.mg_id = ta.mst_group_mg_id', 'left');
        $this->db->join('mst_application ma', 'ma.ma_id = mm.mm_ma_id', 'left');

        $this->db->where('mm.mm_isaktif', '1');

        //nn
        //02/06/2022
        //handle jika groupid adalah array
        if( is_array($groupid) ){
            $this->db->where_in('mg.mg_id', $groupid);
        }else{
            $this->db->where('mg.mg_id', $groupid, true);
        }
        if(IS_SIMETRISS_ONLINE){
             $this->db->where('mm.mm_isallow_online', '1');
        }
        //$this->db->like('mp_nama', 'v ', 'after');
        $query = $this->db->get();
        $res = '';

        if ($query->num_rows()) {
            $data = $query->result();
            foreach ($data as $key => $value) {
                $res .= $value->ma_id.'_'.$value->mst_modul_mm_id.'_'.substr($value->mp_nama, 0, 1).'#';
            }
        }
        return $res;
    }    

    public function list_group(){
        $this->db->order_by('mg_namegroup', 'asc');
        $sql = $this->db->get('mst_group')->result();
        return $sql;   
    }

    public function proc_group($params){
        $query = $this->ora_call_procedure('sp_group', $params);
        if ($query) {
            return true;
        }else{
            return false;
        }
    }

    //user//
    public function proc_user($params){
        $query = $this->ora_call_procedure('sp_user', $params);
        if ($query) {
            return true;
        }else{
            return false;
        }
    }

    public function save_user($params,$action,$id=''){

        $this->db->trans_begin();

        $group_ids = !empty($params['mst_group_mg_id']) ? explode(',', $params['mst_group_mg_id']) : '';

        $params['mst_group_mg_id'] = !empty($group_ids[0]) ? $group_ids[0] : '';

        $ret = 0;
        switch ($action) {
            case 'input':
                $mu_user_id = $this->ora_get_sequence('sec_user');

                $this->db->set('mu_lastupdate', 'current_timestamp', false);
                $this->db->set('mu_userid', $mu_user_id);
                $this->db->set('mu_is_allow_akses_luar','0');

                if (!empty($params['mu_new_password'])) {
                    $this->db->set('mu_new_password', $params['mu_new_password']);
                    $this->db->set('mu_lastupdate_password', 'current_timestamp', false);
                }
                $this->db->insert('mst_user', $params);

                break;
                
            case 'edit':
                $mu_user_id = $id;

                $this->db->set('mu_username', $params['mu_username']);
                $this->db->set('mu_namalengkap', $params['mu_namalengkap']);
                $this->db->set('mu_isaktif', $params['mu_isaktif']);
                $this->db->set('mu_islogin', $params['mu_islogin']);
                $this->db->set('mu_userupdate', $params['mu_userupdate']);
                $this->db->set('mst_unit_msu_kode', $params['mst_unit_msu_kode']);
                $this->db->set('mst_peg_mpg_kode', $params['mst_peg_mpg_kode']);
                $this->db->set('mst_peg_res_mpres_kode', $params['mst_peg_res_mpres_kode']);
                $this->db->set('mu_is_resident', $params['mu_is_resident']);
                $this->db->set('mu_email', $params['mu_email']);
                $this->db->set('mu_lastupdate', 'current_timestamp', false);
                $this->db->set('mst_group_mg_id', $params['mst_group_mg_id']);


                if (!empty($params['mu_password'])) {
                    $this->db->set('mu_password', $params['mu_password']);
                }
                if (!empty($params['mu_new_password'])) {
                    $this->db->set('mu_new_password', $params['mu_new_password']);
                    $this->db->set('mu_lastupdate_password', 'current_timestamp', false);
                }
                $this->db->where('mu_userid', $mu_user_id);
                $this->db->update('mst_user');

                $this->db->delete('mst_group_user', array('mst_user_mu_id'=>$mu_user_id));
                break;
        }

        $no = 0;
        foreach ($group_ids as $key => $value) {
            $this->db->set('mst_grup_mg_id', $value);
            $this->db->set('mst_user_mu_id', $mu_user_id);
            $this->db->set('mgu_isaktif', 1);
            $this->db->set('mgu_lastupdate', 'current_timestamp', false);
            $this->db->set('mgu_userupdate', $params['mu_userupdate']);
            if ($no == 0) {
                $this->db->set('mgu_is_default', 1);
            } else {
                $this->db->set('mgu_is_default', 0);
            }                    
            $no++;
            $this->db->insert('mst_group_user');
        }

        if ($this->db->trans_status() === false)
        {
            $this->db->trans_rollback();
        }
        else
        {
            $this->db->trans_commit();
            $ret = 1;
        }
        return $ret;
    }

    public function get_users($offset = 0, $per_page = 10 ,$search = ""){
        $this->db->select('*');
        $this->db->from('mst_user');

        if( !empty($search) ){
            $this->db->like('mu_username', $search,'both');
            $this->db->or_like('mu_namalengkap', $search,'both');
            $this->db->or_like('mg_namegroup', $search,'both');
        }

        $this->db->join('mst_group', 'mst_group.mg_id = mst_user.mst_group_mg_id', 'left');
        $this->db->order_by('mu_username', 'asc');

        $this->db->limit($per_page, $offset);

        $sql = $this->db->get()->result();
        return $sql;
    }

    public function get_count_users($search = ""){
        $this->db->select('*');
        $this->db->from('mst_user');

        if( !empty($search) ){
            $this->db->like('mu_username', $search,'both');
            $this->db->or_like('mu_namalengkap', $search,'both');
            $this->db->or_like('mg_namegroup', $search,'both');
        }

        $this->db->join('mst_group', 'mst_group.mg_id = mst_user.mst_group_mg_id', 'left');
        $this->db->order_by('mu_username', 'asc');

        $sql = $this->db->get()->num_rows();
        return $sql;
    }

    public function check_user($username){
        $this->db->select('mu_username');
        $this->db->from('mst_user');
        $this->db->where('mu_username', $username);
        $sql = $this->db->get()->result();
        return $sql;
    }

    //taufik was here
    //error db ora-01722: invalid number
    public function get_user($id){
       $this->db->select("mu_username,
            mu_namalengkap,
            mst_group_mg_id,
            case when mst_user.mu_new_password is not null then 1 else 0 end as is_new_encrypt,
            mst_user.mst_unit_msu_kode,
            mu_email,
            mu_userid,
            mst_peg_mpg_kode,
            mst_group.mst_unit_msu_kode as mst_unit_msu_kode,
            mu_isaktif,
            extract(day from (current_date - coalesce(hupu.hupu_tanggal_ubah, current_date + interval '1 day'))) as total_days,
            mst_group.mg_namegroup,
            mst_user.mst_unit_msu_kode as mst_unit_user,
            mst_user.mu_is_resident,
            mst_user.mst_peg_res_mpres_kode,
            (
                select concat_ws(' ',
                    mpg_gelar_depan,
                    upper(mpg_nama),
                    mpg_gelar_belakang
                )
                from mst_pegawai
                where mpg_kode = mst_peg_mpg_kode
            ) as nama_pegawai,
            null as nama_residen,
            (
                case when mst_pegawai.mst_smf_msmf_kode is not null and mst_pegawai.mpg_tipe_pegawai = '3' then '1' else '0' end
            ) as is_smf,
            mst_pegawai.mst_smf_msmf_kode as kode_smf
        ", false);

        $this->db->from('mst_user');
        $this->db->join('hist_ubah_password_user hupu', 'mst_user.mu_userid = hupu.mst_user_mu_userid', 'left');
        $this->db->join('mst_group', 'mst_user.mst_group_mg_id = mst_group.mg_id', 'left');
        $this->db->join('mst_pegawai', "mst_pegawai.mpg_kode = mst_user.mst_peg_mpg_kode and mst_pegawai.mpg_isaktif = '1'", 'left');
        $this->db->where('mu_userid', $id);

        $res = $this->db->get()->row();

        if (!empty($res)) {
            $this->db->select('mgu.mst_grup_mg_id');
            $this->db->select('mg.mg_namegroup');
            $this->db->where('mgu_isaktif', '1');
            $this->db->where('mst_user_mu_id', $id);
            $this->db->order_by('mgu_is_default', 'desc');
            $this->db->join('mst_group mg', 'mg.mg_id = mgu.mst_grup_mg_id', 'left');
            $multi = $this->db->get('mst_group_user mgu')->result();


            if (!empty($multi)) {
                $listgroup = array();
                foreach ($multi as $mkey => $mval) {
                    $listgroup[] = array('id' => $mval->mst_grup_mg_id,'text' => $mval->mg_namegroup);
                }
            } else {
                $listgroup[] = array('id' => $res->mst_group_mg_id,'text' => $res->mg_namegroup);
            }

            $res->group_list = $listgroup;
        }

        return $res;
    }

    public function is_dokter($mpg_kode)
    {
        $this->db->select('tk.tktk_id');
        $this->db->from('trans_ketenagakerjaan tk');
        $this->db->join('ref_jenis_ketenagakerjaan rjk', 'rjk.rjktk_kode = tk.ref_jns_tngkrj_rjktk_kode', 'inner');
        $this->db->where('tk.mst_peg_mpg_kode', $mpg_kode);
        $this->db->where('tk.tktk_isaktif', '1');
        $this->db->where('rjk.rjktk_tipe', RJKTK_TIPE_DOKTER, true);
        $this->db->order_by('tk.tktk_tgl_akhir', 'desc');

        $row = $this->db->get()->row();
        return !empty($row);
    }


    public function get_diff_last_password_change($userid=''){
        $this->db->select("extract(day from (current_date - coalesce(hupu.hupu_tanggal_ubah, current_date + interval '1 day'))) as total_days", false);
        $this->db->where('hupu.mst_user_mu_userid', $userid);
        $this->db->order_by('hupu.hupu_id', 'desc');
        $res = $this->db->get('hist_ubah_password_user hupu')->row();

        $ret = !empty($res->total_days) ? $res->total_days : '-1';
        return $ret;
    }

    //unit//
    public function list_unit(){
        $sql = $this->db->get('mst_unit')->result();
        return $sql;   
    }

    //application//
    public function list_application(){
        $this->db->where('ma_isaktif', '1');
        $this->db->order_by('ma_nama', 'asc');
        $sql = $this->db->get('mst_application')->result();

        return $sql;   
    }

    public function get_nav_color($id){
        $this->db->select('ma_kode_warna');
        $this->db->from('mst_application');
        $this->db->where('ma_id', $id);

        $sql = $this->db->get()->row();
        if (!empty($sql)) {
            return $sql->ma_kode_warna;   
        }
    }

    public function get_all_satker($id = '', $is_mst_user = false)
    {
        if (!empty($id)) {
            if ($is_mst_user) {
                $sql = "
                    select 
                        mu.msu_kode as id,
                        mu.msu_kode as value,
                        'list_satker[]' as name,
                        mu.msu_nama as label,
                        mu.msu_parent as parent,
                        case when t.mst_unit_msu_kode is not null then 1 else 0 end as checked
                    from mst_unit mu
                    left join (
                        select trim(x) as mst_unit_msu_kode
                        from mst_user,
                        unnest(string_to_array(mst_unit_msu_kode, '#')) as x
                        where mu_userid = {$id}
                    ) t on t.mst_unit_msu_kode = mu.msu_kode
                    where mu.msu_isaktif = '1'
                    order by cast(mu.msu_kode as integer) asc
                ";
            } else {
                $sql = "
                    select 
                        mu.msu_kode as id,
                        mu.msu_kode as value,
                        'list_satker[]' as name,
                        mu.msu_nama as label,
                        mu.msu_parent as parent,
                        case when t.mst_unit_msu_kode is not null then 1 else 0 end as checked
                    from mst_unit mu
                    left join (
                        select trim(x) as mst_unit_msu_kode
                        from mst_group,
                        unnest(string_to_array(mst_unit_msu_kode, '#')) as x
                        where mg_id = {$id}
                    ) t on t.mst_unit_msu_kode = mu.msu_kode
                    where mu.msu_isaktif = '1'
                    order by cast(mu.msu_kode as integer) asc
                ";
            }
        } else {
            $sql = "
                select 
                    mu.msu_kode as id,
                    mu.msu_kode as value,
                    'list_satker[]' as name,
                    mu.msu_nama as label,
                    mu.msu_parent as parent
                from mst_unit mu
                where mu.msu_isaktif = '1'
                order by cast(mu.msu_kode as integer) asc
            ";
        }

        return $this->db->query($sql)->result_array();
    }


    public function get_all_unit($groupid = '')
    {
        if (!empty($groupid)) {
            $sql = "
                select 
                    mui.mins_kode as \"id\",
                    mui.mins_kode as \"value\", 
                    'unit_instalasi[]' as \"name\",
                    mui.mins_nama as \"label\",
                    mui.mins_parent as \"parent\",
                    case when t.mst_instalasi_mins_kode is not null then 1 else 0 end as \"checked\"
                from mst_unit_instalasi mui
                left join (
                    select trim(unnest(string_to_array(replace(mst_instalasi_mins_kode, '#', ','), ','))) as mst_instalasi_mins_kode
                    from mst_group
                    where mg_id = ?
                ) t on t.mst_instalasi_mins_kode = mui.mins_kode
                order by 
                    cast(mui.mins_kode as numeric) asc
            ";

            $data = $this->db->query($sql, [$groupid])->result_array();
        } else {
            $this->db->select('mins_kode as "id", mins_kode as "value", \'unit_instalasi[]\' as "name", mins_nama as "label", mins_parent as "parent"', false);
            $this->db->from('mst_unit_instalasi');
            $this->db->order_by('mins_kode', 'asc');
            $data = $this->db->get()->result_array();
        }

        return $data;
    }


    public function get_all_module($appid, $id_group = '')
    {
        if (!empty($id_group)) {
            $sql = "
                select 
                    mm.mm_modulid as id,
                    mm.mm_parent as parent,
                    mm.mm_label as label,
                    concat(
                        string_agg(
                            case 
                                when ta.mst_group_mg_id is not null then upper(substring(mp.mp_nama from 1 for 1))
                                else null
                            end,
                            '|'
                            order by mm.mm_modulid, mm.mm_label
                        ),
                        '|'
                    ) as hak
                from mst_modul mm
                inner join mst_privileges mp 
                    on mp.mst_modul_mm_id = mm.mm_modulid
                    and mm.mm_ma_id = ?
                    and mm.mm_isaktif = '1'
                left join trans_action ta 
                    on mp.mp_id = ta.mst_privileges_mp_id
                    and (ta.mst_group_mg_id = ? or ta.mst_group_mg_id is null)
                group by mm.mm_modulid, mm.mm_parent, mm.mm_label
            ";
            $data = $this->db->query($sql, [$appid, $id_group])->result_array();
        } else {
            $sql = "
                select 
                    mm.mm_modulid as id,
                    mm.mm_parent as parent,
                    mm.mm_label as label,
                    concat(
                        string_agg(
                            upper(substring(mp.mp_nama from 1 for 1)),
                            '|'
                            order by mm.mm_modulid, mm.mm_label
                        ),
                        '|'
                    ) as hak
                from mst_modul mm
                inner join mst_privileges mp 
                    on mp.mst_modul_mm_id = mm.mm_modulid
                    and mm.mm_ma_id = ?
                    and mm.mm_isaktif = '1'
                left join trans_action ta 
                    on mp.mp_id = ta.mst_privileges_mp_id
                group by mm.mm_modulid, mm.mm_parent, mm.mm_label
            ";
            $data = $this->db->query($sql, [$appid])->result_array();
        }

        return $data;
    }


    //break, omrr
    public function update_privileges_group($data=array()){
        $res = array();
        $new_insert = array();

        if (empty($data['groupid']) || empty($data['appid'])) {
            return array(
                'status' => 0,
                'message' => 'data privileges tidak dikenali'
            );
        }

        $groupId = (int) $data['groupid'];
        $appId = (int) $data['appid'];
        if ($groupId <= 0 || $appId <= 0) {
            return array(
                'status' => 0,
                'message' => 'group id atau aplikasi tidak valid'
            );
        }

        $privileges = !empty($data['privilege']) && is_array($data['privilege'])
            ? $data['privilege']
            : array();

        $this->db->trans_begin();

        $this->db->select('count(*) as exist');
        $this->db->where('mst_group_mg_id', $groupId);
        $this->db->where('mst_application_ma_id', $appId);
        $tp_exist = $this->db->get('trans_privileges')->row();

        if (empty($tp_exist) || (int) $tp_exist->exist === 0) {
            $this->db->insert('trans_privileges', array(
                'mst_group_mg_id' => $groupId,
                'mst_application_ma_id' => $appId
            ));
        }

        // Validasi seluruh master privilege sebelum data lama dihapus.
        foreach ($privileges as $pval) {
            $val = explode('_', $pval, 2);
            if (count($val) !== 2 || !ctype_digit((string) $val[0])) {
                $this->db->trans_rollback();
                return array(
                    'status' => 0,
                    'message' => 'format privilege tidak valid'
                );
            }

            $this->db->select('mp_id');
            $this->db->where('mst_modul_mm_id', (int) $val[0]);
            $this->db->where(
                "upper(substr(trim(mp_nama), 1, 1)) = " . $this->db->escape(strtoupper($val[1])),
                NULL,
                FALSE
            );
            $id_mp = $this->db->get('mst_privileges')->row();

            if (empty($id_mp) || empty($id_mp->mp_id)) {
                $this->db->trans_rollback();
                return array(
                    'status' => 0,
                    'message' => 'master privileges belum lengkap, hubungi administrator untuk melengkapi terlebih dahulu'
                );
            }

            $new_insert[$id_mp->mp_id] = array(
                'mst_group_mg_id' => $groupId,
                'mst_privileges_mp_id' => $id_mp->mp_id
            );
        }

        $deleteSql = "
            delete from trans_action
            where mst_group_mg_id = ?
              and mst_privileges_mp_id in (
                    select mp.mp_id
                    from mst_privileges mp
                    inner join mst_modul mm on mm.mm_modulid = mp.mst_modul_mm_id
                    where mm.mm_ma_id = ?
              )
        ";
        $this->db->query($deleteSql, array($groupId, $appId));

        $new_insert = array_values($new_insert);
        if (!empty($new_insert)) {
            $this->db->insert_batch('trans_action', $new_insert);
        }

        // Verifikasi berdasarkan pasangan modul + aksi. Pemeriksaan jumlah saja
        // dapat lolos ketika jumlah sama tetapi privilege yang tersimpan berbeda.
        $this->db->select("distinct (mm.mm_modulid::text || '_' || upper(substr(trim(mp.mp_nama), 1, 1))) as privilege_key", FALSE);
        $this->db->from('trans_action ta');
        $this->db->join('mst_privileges mp', 'mp.mp_id = ta.mst_privileges_mp_id', 'inner');
        $this->db->join('mst_modul mm', 'mm.mm_modulid = mp.mst_modul_mm_id', 'inner');
        $this->db->where('ta.mst_group_mg_id', $groupId);
        $this->db->where('mm.mm_ma_id', $appId);
        $savedRows = $this->db->get()->result_array();
        $savedPrivileges = array();
        foreach ($savedRows as $savedRow) {
            $savedPrivileges[] = strtoupper($savedRow['privilege_key']);
        }

        $expectedPrivileges = array_values(array_unique(array_map('strtoupper', $privileges)));
        sort($savedPrivileges);
        sort($expectedPrivileges);
        $savedCount = count($savedPrivileges);

        if ($this->db->trans_status() === TRUE && $savedPrivileges === $expectedPrivileges) {
            $this->db->trans_commit();
            $res['status'] = 1;
            $res['message'] = 'data privileges berhasil diupdate (' . $savedCount . ' hak akses tersimpan)';
            $res['groupid'] = $groupId;
            $res['appid'] = $appId;
            $res['saved_count'] = $savedCount;
        } else {
            $this->db->trans_rollback();
            $res['status'] = 0;
            $res['message'] = 'hasil penyimpanan privileges tidak sesuai, data dirollback oleh sistem';
        }

        return $res;
    }

    public function list_modul($id_app){
        $exclude = get_status_setting_general('exclude_modul');
        $parent = explode('|', $exclude);
        $this->db->where('mm_ma_id',$id_app);
        $this->db->where_not_in('mm_parent', $parent);
        $sql = $this->db->get('mst_modul')->result();
        return $sql;   
    }

    public function list_sub_modul($id_modul){
        $this->db->where('mm_parent',$id_modul);
        $sql = $this->db->get('mst_modul')->result();
        return $sql;   
    }

    public function get_unit_default($ipaddress){
      $qry = "select 
                a.mst_unit_inst_mins_kode,
                b.mins_level
            from mst_comp_instalasi a
            join mst_unit_instalasi b 
                on a.mst_unit_inst_mins_kode = b.mins_kode
            where a.mcif_ip = '" . $ipaddress . "'
        ";


        $sql = $this->db->query($qry)->result();
        return $sql;   
    }

    /* mst_comp_instalasi */

    function get_mst_comp_instalasi_gdg() {    
        $qry = $this->db->query("
        select * from mst_comp_instalasi m join set_gudang_barang_medis n on m.mst_unit_inst_mins_kode = n.mst_unit_instalasi_mins_kode  order by m.mcif_kode asc");
        return $qry;
    }

    function get_mst_comp_instalasi_all() {    
        $qry = $this->db->query("
        select m.mcif_kode,m.mcif_ip,
        m.mst_unit_inst_mins_kode,m.mcif_isaktif,
        m.mcif_ma_id, a.ma_nama, u.mins_nama from mst_comp_instalasi m 
        join mst_unit_instalasi u on u.mins_kode = m.mst_unit_inst_mins_kode 
        join mst_application a on a.ma_id = m.mcif_ma_id
        order by m.mcif_kode asc");
        return $qry;
    }

    function insert_com($data) {
        try {
            $sql = "insert into mst_comp_instalasi (
                    mcif_kode
                    ,mcif_ip
                    ,mst_unit_inst_mins_kode
                    ,mcif_isaktif
                    ,mcif_ma_id
                    ,mcif_lastupdate
                    ,mcif_userupdate
                    )
                values (
                    sc_mst_comp_instalasi.nextval
                    ,?
                    ,?
                    ,?
                    ,?
                    ,current_timestamp
                    ,?
                    )";
            $qry = $this->db->query($sql, $data);
            
            if (!$qry) {
              throw new exception('error in query');
              return false;
            }        
        return $qry;
        } catch (exception $e) {
            return;
        }
    }

    function update_com($data,$id){

        try {
            $sql ="update mst_comp_instalasi
            set 
                mcif_ip = ?,
                mst_unit_inst_mins_kode=?,
                mcif_isaktif = ?,
                mcif_ma_id = ?, 
                mcif_lastupdate = current_timestamp,
                mcif_userupdate = ?
                where mcif_kode=$id";
            $qry = $this->db->query($sql, $data);
            
            if (!$qry) {
              throw new exception('error in query');
              return false;
            }        
        return $qry;
        } catch (exception $e) {
            return;
        }

        
    }

    function delete_com($id){
        try {
            $sql ="delete mst_comp_instalasi
                where mcif_kode=$id";
            $qry = $this->db->query($sql, $data);
            
            if (!$qry) {
              throw new exception('error in query');
              return false;
            }        
        return $qry;
        } catch (exception $e) {
            return;
        }
    }

    /* end mst_comp_instalasi */

    public function get_master_setting_general(){
        $sql = $this->db->get('mst_setting_general')->result();
        return $sql;   
    }

    function get_aplikasi() {
        $qry = $this->db->get('mst_application');
        return $qry;
    }

    //pegawai//
    public function list_pegawai(){
        $this->db->select('mpg_kode,mpg_gelar_depan,mpg_gelar_belakang,mpg_nama,mpg_nip');
        $this->db->from('mst_pegawai');
        $this->db->order_by('mpg_nama','asc');
        $this->db->where_in('mpg_tipe_pegawai in (1,2)',null,false);
        $result = $this->db->get()->result();
        return $result;
    }

    public function get_list_pegawai($type, $key)
    {
        if ($type === 'pegawai') {
            $this->db->select('mp.mpg_kode as id', false);
            $this->db->select("
                trim(concat_ws(' ',
                    mp.mpg_gelar_depan,
                    upper(mp.mpg_nama),
                    mp.mpg_gelar_belakang
                )) || ' - ' || mp.mpg_nip || ' - ' || coalesce(mu.msu_nama, '') as text
            ", false);

            $this->db->from('mst_pegawai mp');
            $this->db->join('trans_unit_pegawai tup', 'tup.mst_pegawai_mpg_kode = mp.mpg_kode', 'left');
            $this->db->join('mst_unit mu', 'tup.mst_unit_msu_kode = mu.msu_kode', 'left');

            // gunakan group_start agar or_like tidak salah logika
            $this->db->group_start();
            $this->db->like('lower(mp.mpg_nama)', strtolower($key), 'both');
            $this->db->or_like('mp.mpg_nip', $key, 'after');
            $this->db->group_end();

        } elseif ($type === 'residen') {
            $this->db->select('mpres_kode as id', false);
            $this->db->select('upper(mpres_nama) as text', false);
            $this->db->from('mst_peg_resident');
            $this->db->like('lower(mpres_nama)', strtolower($key), 'both');
        }

        return $this->db->get()->result_array();
    }


    public function get_pegawai($type, $key)
    {
        if ($type === 'pegawai') {
            $this->db->select('mpg_kode as id', false);
            $this->db->select("trim(concat_ws(' ', mpg_gelar_depan, upper(mpg_nama), mpg_gelar_belakang)) as text", false);
            $this->db->from('mst_pegawai');
            $this->db->where('mpg_kode', $key);

        } elseif ($type === 'residen') {
            $this->db->select('mpres_kode as id', false);
            $this->db->select('upper(mpres_nama) as text', false);
            $this->db->from('mst_peg_resident');
            $this->db->where('mpres_kode', $key);
        }

        return $this->db->get()->row_array();
    }


    public function get_all_group_id_by_user_id($user_id)
    {
        // ambil semua group aktif berdasarkan user_id
        $this->db->select([
            'mgu.mst_grup_mg_id',
            'mgu.mst_user_mu_id',
            'mgu.mgu_is_default',
            'mg.mst_instalasi_mins_kode'
        ]);
        $this->db->from('mst_group_user mgu');
        $this->db->join('mst_group mg', 'mg.mg_id = mgu.mst_grup_mg_id', 'inner');
        $this->db->where('mgu.mgu_isaktif', '1');
        $this->db->where('mgu.mst_user_mu_id', $user_id);

        $query = $this->db->get();
        return $query->result_array();
    }


    public function get_hari_libur_nasional($params=array()) {
        $this->db->select("to_char(mhln_tanggal,'yyyy-mm-dd') as tanggal", false);
        $this->db->select('ref_jenis_hari_libur.rjhl_kode as kode_jenis_libur', false);
        $this->db->select('ref_jenis_hari_libur.rjhl_nama as jenis_libur', false);
        $this->db->select('mhln_nama_libur as keterangan', false);

        $this->db->join('ref_jenis_hari_libur', 'ref_jenis_hari_libur.rjhl_kode = mst_hari_libur_nasional.ref_jns_libur_rjhl_kode', 'left');

        $this->db->where("mhln_isaktif", '1', true);
        if (!empty($params['from'])) {
            if ($params['from'] == 'kalender') {
                $curyear = date('y');
                $this->db->where("mhln_tanggal >= to_date('01-01-$curyear','dd-mm-yyyy')", null, false);
            }
        }
        $this->db->order_by('mhln_tanggal', 'asc');
        $qry = $this->db->get('mst_hari_libur_nasional')->result();
        return $qry;
    }
}