<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mst_kegiatan_donor_darah_model extends MY_Model {

	public function __construct() {
    	parent::__construct();
    }

 
    public function add_kegiatan($params){
        $response = array(
            'status' => TRUE,
            'result' => '',
            'data' => NULL,
            'log' => '',
            'msg' => ''
        );
 
        // Generate KODE using PostgreSQL-compatible functions
        $params['NO_KEGIATAN'] = 1;
        $this->db->select("COALESCE(MAX(taum_id::int),0) AS no_kegiatan", FALSE);
        $qry = $this->db->get("trans_agenda_uptd_mobile")->row();
        if($qry && isset($qry->no_kegiatan)){
            $nextCounter = intval($qry->no_kegiatan) + 1;
            $params['NO_KEGIATAN'] = $nextCounter;
        } 
        
 
        $this->db->where('taum_id', strval($params['NO_KEGIATAN']), TRUE);
        $queryCheck = $this->db->get("trans_agenda_uptd_mobile");
        if($queryCheck->num_rows() > 0){
            $response['status'] = FALSE;
            $response['msg'] = "No Kegiatan : ".$params['NO_KEGIATAN']." sudah ada. <br> Silakan pilih Kode Supplier yang lain.";
            return $response;
        }

        try {

            $this->db->trans_begin();

            $this->db->set('taum_insertdate', 'NOW()', FALSE);
            $this->db->set('taum_userinsert', $this->session->userdata('userid'), FALSE);
            $this->db->set('taum_lastupdate', 'NOW()', FALSE);
            $this->db->set('taum_userupdate', $this->session->userdata('userid'), FALSE);
            $this->db->set('taum_jenis_agenda', $params['JENIS_AGENDA'], TRUE);
            $this->db->set('mst_kel_donor_drh_mkdd_kd', $params['KELOMPOK_DONOR_DARAH'], TRUE);
            $this->db->set('taum_tgl_rencana_awal', "to_timestamp('" . $params['TGL_MULAI'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
            $this->db->set('taum_tgl_rencana_akhir', "to_timestamp('" . $params['TGL_SELESAI'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
            $this->db->set('taum_lokasi', $params['LOKASI'], TRUE);
            $this->db->set('taum_nama_agenda', $params['NAMA_KEGIATAN'], TRUE);
            $this->db->set('taum_is_batal', $params['IS_BATAL'], TRUE);
            $this->db->set('mst_pegawai_mpg_kode_pic', $params['PIC'], TRUE);
            $this->db->set('taum_id', strval($params['NO_KEGIATAN']), TRUE);
            $this->db->insert('trans_agenda_uptd_mobile');  

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                $response['msg'] = 'Proses Berhasil.';
            } else {
                $this->db->trans_rollback();
                $response['status'] = FALSE;
                $response['msg'] = 'Proses Gagal !.';
                // $response['log'] = $this->db->_error_message();
            }

        } catch (Exception $e) {
            $this->db->trans_rollback();
            $response['status'] = FALSE;
            $response['msg'] = 'Proses Gagal !';
            // $response['log'] = $e->getMessage();
        }   

        return $response;
    } 

    public function update_kegiatan($params){
        $response = array(
            'status' => TRUE,
            'result' => '',
            'data' => NULL,
            'log' => '',
            'msg' => ''
        );

        if (!empty($params['NO_KEGIATAN'])) {
            $this->db->where("taum_id", strval($params['NO_KEGIATAN']), TRUE);
            $queryCheck = $this->db->get("trans_agenda_uptd_mobile");
            if($queryCheck->num_rows() < 1){
                $response['status'] = FALSE;
                $response['msg'] = "Data Quote tidak ditemukan. <br> Mohon refresh dan pilih kembali data yang akan diubah.";
                return $response;
            }
        }else{
            $response['status'] = FALSE;
            $response['msg'] = "Data tidak ditemukan. <br> Mohon refresh dan pilih kembali data yang akan diubah.";
            return $response;
        }


        try {

            $this->db->trans_begin();

            $this->db->set('taum_lastupdate', 'NOW()', FALSE);
            $this->db->set('taum_userupdate', $this->session->userdata('userid'), FALSE);

            $this->db->set('taum_jenis_agenda', $params['JENIS_AGENDA'], TRUE);
            $this->db->set('mst_kel_donor_drh_mkdd_kd', $params['KELOMPOK_DONOR_DARAH'], TRUE);
            $this->db->set('taum_tgl_rencana_awal', "to_timestamp('" . $params['TGL_MULAI'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
            $this->db->set('taum_tgl_rencana_akhir', "to_timestamp('" . $params['TGL_SELESAI'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
            $this->db->set('taum_lokasi', $params['LOKASI'], TRUE);
            $this->db->set('taum_nama_agenda', $params['NAMA_KEGIATAN'], TRUE);
            $this->db->set('taum_is_batal', $params['IS_BATAL'], TRUE);
            $this->db->set('mst_pegawai_mpg_kode_pic', $params['PIC'], TRUE);
            
            $this->db->where('taum_id', strval($params['NO_KEGIATAN']), TRUE);
            $this->db->update('trans_agenda_uptd_mobile'); 

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                $response['msg'] = 'Proses Update Berhasil.';
                
            } else {
                $this->db->trans_rollback();
                $response['status'] = FALSE;
                $response['msg'] = 'Proses Update Gagal !.';

                // $response['log'] = $this->db->_error_message();
            }

        } catch (Exception $e) {
            $this->db->trans_rollback();
            $response['status'] = FALSE;
            $response['msg'] = 'Proses Update Gagal !';
            // $response['log'] = $e->getMessage();
        }

        return $response;
    }
  
    public function get_kegiatan($params){
        
        $response = array(
            'status' => TRUE,
            'data' => array(),
            'msg' => 'Data tidak ditemukan'
        ); 

        $this->db->select("(taum.taum_id)::bigint AS \"NO_KEGIATAN\"", FALSE);
        $this->db->select("taum.taum_jenis_agenda AS \"JENIS_AGENDA\"");
        $this->db->select("taum.mst_kel_donor_drh_mkdd_kd AS \"KELOMPOK_DONOR_DARAH\"");
        $this->db->select("mkdd.mkdd_nama AS \"KELOMPOK_DONOR_DARAH_NAMA\"");
        $this->db->select("to_char(taum.taum_tgl_rencana_akhir,'DD-MM-YYYY HH24:MI') AS \"TGL_SELESAI\"");
        $this->db->select("to_char(taum.taum_tgl_rencana_awal,'DD-MM-YYYY HH24:MI') AS \"TGL_MULAI\"");
        $this->db->select("taum.taum_lokasi AS \"LOKASI\"");
        $this->db->select("taum.taum_nama_agenda AS \"NAMA_KEGIATAN\"");
        $this->db->select("taum.taum_is_batal AS \"IS_BATAL\"");
        $this->db->select("mpeg.mpg_nama AS \"PIC\"");
        $this->db->select("mpeg.mpg_kode AS \"PIC_ID\"");
        $this->db->select("to_char(taum.taum_lastupdate,'DD-MM-YYYY') AS \"LASTUPDATE\"");
        $this->db->select("mu.mu_namalengkap AS \"NAMA_USERUPDATE\"");
        $this->db->select("taum.taum_userupdate AS \"KODE_USERUPDATE\"");

        if (!empty($params['NO_KEGIATAN'])){
            $this->db->where("taum_id", strval($params['NO_KEGIATAN']));
        }
        
        if (!empty($params['NAMA_KEGIATAN'])){
            $this->db->where_like("LOWER(taum_nama_agenda)", strtolower($params['NAMA_KEGIATAN']));
        }

        if (!empty($params['LOKASI'])){
            $this->db->where_like("LOWER(taum_lokasi)", strtolower($params['LOKASI']));
        }
        $this->db->from("trans_agenda_uptd_mobile taum");
        $this->db->join("mst_user mu", 'mu.mu_userid = taum.taum_userinsert', 'left');
        $this->db->join("mst_pegawai mpeg", 'mpeg.mpg_kode = taum.mst_pegawai_mpg_kode_pic', 'left');
        $this->db->join("mst_kelompok_donor_darah mkdd", 'mkdd.mkdd_kode = taum.mst_kel_donor_drh_mkdd_kd', 'left');
        $this->db->order_by("taum.taum_id", 'desc');
        $data = $this->db->get(); 
        if ($data->num_rows() > 0) {
            $response['data'] = $data->result_array();
            $response['msg'] = 'Data ditemukan';
        }  

        return $response;
    }

    public function get_data_pegawai($statusKepegawaian = NULL) {
        $where = "WHERE mpg_kode IS NOT NULL";
        
        if(!empty($statusKepegawaian)) {
            $where .= " AND ref_status_peg_rspg_kode = '$statusKepegawaian'";
        }
        
        $query = $this->db->query("
            SELECT 
                mp.mpg_kode,
                mp.mpg_nama
            FROM 
                mst_pegawai mp
            $where
            ORDER BY mpg_nama ASC
            ");
        
        return $query->result_array();
    }

}
?>
