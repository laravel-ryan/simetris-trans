<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Mst_kelompok_donor_darah_model extends MY_Model {

	public function __construct() {
    	parent::__construct();
    }

 
    public function add_kelompok($params){
        $response = array(
            'status' => TRUE,
            'result' => '',
            'data' => NULL,
            'log' => '',
            'msg' => ''
        );
 
        // Generate KODE using PostgreSQL compatible functions
        $params['NO_KELOMPOK'] = 1;
        $this->db->select("COALESCE(MAX(mkdd_kode::int),0) AS no_kelompok", FALSE);
        $this->db->where("mkdd_kode ~ '^[0-9]+$'", NULL, FALSE);
        $qry = $this->db->get("mst_kelompok_donor_darah")->row();
        if($qry && isset($qry->no_kelompok)){
            $nextCounter = intval($qry->no_kelompok) + 1;
            $params['NO_KELOMPOK'] = $nextCounter;
        } 
        
 
        $this->db->where('mkdd_kode', strval($params['NO_KELOMPOK']), TRUE);
        $queryCheck = $this->db->get("mst_kelompok_donor_darah");
        if($queryCheck->num_rows() > 0){
            $response['status'] = FALSE;
            $response['msg'] = "No Kelompok : ".$params['NO_KELOMPOK']." sudah ada.";
            return $response;
        }

        try {

            $this->db->trans_begin();

            $this->db->set('mkdd_lastupdate', 'NOW()', FALSE);
            $this->db->set('mkdd_userupdate', $this->session->userdata('userid'), FALSE);
            $this->db->set('mkdd_isaktif', $params['IS_AKTIF'], TRUE);
            $this->db->set('mkdd_jenis_kdd', $params['JENIS_KDD'], TRUE);
            $this->db->set('mkdd_nama', $params['NAMA'], TRUE);
            $this->db->set('mkdd_alamat', $params['ALAMAT'], TRUE);
            $this->db->set('mkdd_notelp', $params['NO_TELP'], TRUE);
            $this->db->set('ref_propinsi_rpr_kode', $params['PROVINSI'], TRUE);
            $this->db->set('ref_kotakab_rko_kode', $params['KOTA'], TRUE);
            $this->db->set('mkdd_cp', $params['CP'], TRUE);
            $this->db->set('mkdd_is_internal_rs', $params['IS_INTERNAL_RS'], TRUE);
            $this->db->set('mkdd_kode', strval($params['NO_KELOMPOK']), TRUE);
            $this->db->insert('mst_kelompok_donor_darah');  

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

    public function update_kelompok($params){
        $response = array(
            'status' => TRUE,
            'result' => '',
            'data' => NULL,
            'log' => '',
            'msg' => ''
        );

        if (!empty($params['NO_KELOMPOK'])) {
            $this->db->where("mkdd_kode", strval($params['NO_KELOMPOK']), TRUE);
            $queryCheck = $this->db->get("mst_kelompok_donor_darah");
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

            $this->db->set('mkdd_lastupdate', 'NOW()', FALSE);
            $this->db->set('mkdd_userupdate', $this->session->userdata('userid'), FALSE);
            $this->db->set('mkdd_isaktif', $params['IS_AKTIF'], TRUE);
            $this->db->set('mkdd_jenis_kdd', $params['JENIS_KDD'], TRUE);
            $this->db->set('mkdd_nama', $params['NAMA'], TRUE);
            $this->db->set('mkdd_alamat', $params['ALAMAT'], TRUE);
            $this->db->set('mkdd_notelp', $params['NO_TELP'], TRUE);
            $this->db->set('ref_propinsi_rpr_kode', $params['PROVINSI'], TRUE);
            $this->db->set('ref_kotakab_rko_kode', $params['KOTA'], TRUE);
            $this->db->set('mkdd_cp', $params['CP'], TRUE);
            $this->db->set('mkdd_is_internal_rs', $params['IS_INTERNAL_RS'], TRUE);

            $this->db->where('mkdd_kode', strval($params['NO_KELOMPOK']), TRUE);
            $this->db->update('mst_kelompok_donor_darah'); 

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
  
    public function get_kelompok($params){
        
        $response = array(
            'status' => TRUE,
            'data' => array(),
            'msg' => 'Data tidak ditemukan'
        ); 

        $this->db->select("mkdd.mkdd_kode AS NO_KELOMPOK");
		$this->db->select("mkdd.mkdd_jenis_kdd AS JENIS_KDD");
		$this->db->select("mkdd.mkdd_nama AS NAMA");
		$this->db->select("mkdd.mkdd_alamat AS ALAMAT");
		$this->db->select("mkdd.mkdd_notelp AS NO_TELP");
		$this->db->select("mkdd.mkdd_cp AS CP");
		$this->db->select("rp.rpr_nama AS PROPINSI");
		$this->db->select("rk.rko_nama AS KOTAKAB");
		$this->db->select("mkdd.mkdd_isaktif AS IS_AKTIF");
		$this->db->select("mkdd.mkdd_is_internal_rs AS IS_INTERNAL_RS");
        $this->db->select("mkdd.ref_propinsi_rpr_kode AS PROPINSI_KODE");
        $this->db->select("mkdd.ref_kotakab_rko_kode AS KOTAKAB_KODE");

        if (!empty($params['NO_KELOMPOK'])){
            $this->db->where("mkdd_kode", strval($params['NO_KELOMPOK']));
        }
        if (!empty($params['MKDD_NAMA'])){
            $this->db->where_like("LOWER(mkdd_nama)", strtolower($params['MKDD_NAMA']));
        }
        $this->db->from("mst_kelompok_donor_darah mkdd");
        $this->db->join("mst_user mu", 'mu.mu_userid = mkdd.mkdd_userupdate', 'left');
        $this->db->join("ref_propinsi rp", 'rp.rpr_kode = mkdd.ref_propinsi_rpr_kode', 'left');
        $this->db->join("ref_kotakab rk", 'rk.rko_kode = mkdd.ref_kotakab_rko_kode', 'left');
        $this->db->order_by("mkdd.mkdd_kode", 'desc');
        $data = $this->db->get(); 
        if ($data->num_rows() > 0) {
            $response['data'] = $data->result_array();
            $response['msg'] = 'Data ditemukan';
        }  

        return $response;
    }  

}
?>
