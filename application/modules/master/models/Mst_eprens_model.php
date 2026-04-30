<?php 
/*
* History     :  
* - 2023-04-20 Class Added. (Ibnu Hermawan)
*/

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mst_eprens_model extends MY_Model {

	public function __construct() {
    	parent::__construct();
    }

 
    public function addQuote($params){
        $response = array(
            'status' => TRUE,
            'result' => '',
            'data' => NULL,
            'log' => '',
            'msg' => ''
        );
 
        // Generate KODE QUOTE
        $params['KODE_QUOTE'] = '001';
        $this->db->select("NVL(MAX(TO_NUMBER(MEPS_KODE)),0) AS KODE_QUOTE");
        $qry = $this->db->get("MST_EPRENS_PESAN_SISTEM")->row();
        if(!empty($qry->KODE_QUOTE)){
            $nextCounter = $qry->KODE_QUOTE+1;
            $pad = '';
            $countPad = 3 - strlen($nextCounter);
            for ($i = 0; $i < $countPad; $i++) {
                $pad .= '0';
            }
            $params['KODE_QUOTE'] = $pad.$nextCounter;
        } 
        
 
        $this->db->where('MEPS_KODE', $params['KODE_QUOTE'], TRUE);
        $queryCheck = $this->db->get("MST_EPRENS_PESAN_SISTEM");
        if($queryCheck->num_rows() > 0){
            $response['status'] = FALSE;
            $response['msg'] = "Kode Supplier : ".$params['KODE_QUOTE']." sudah ada. <br> Silakan pilih Kode Supplier yang lain.";
            return $response;
        }

        try {

            $this->db->trans_begin();

            if (!empty($params['KODE_AGAMA'])) {
                $this->db->set('REF_AGAMA_RAG_KODE', $params['KODE_AGAMA'], TRUE);
            }
            $this->db->set('MEPS_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('MEPS_USERUPDATE', $this->session->userdata('userid'), FALSE);
            $this->db->set('MEPS_ISAKTIF', $params['IS_AKTIF'], TRUE);
            $this->db->set('MEPS_ISI_PESAN', $params['ISI_QUOTE'], TRUE);
            $this->db->set('MEPS_KODE', $params['KODE_QUOTE'], TRUE);
            $this->db->set('REF_AGAMA_RAG_KODE',  $params['KODE_AGAMA']);
            $this->db->insert('MST_EPRENS_PESAN_SISTEM');  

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

    public function updateQuote($params){
        $response = array(
            'status' => TRUE,
            'result' => '',
            'data' => NULL,
            'log' => '',
            'msg' => ''
        );

        if (!empty($params['KODE_QUOTE'])) {
            $this->db->where("MEPS_KODE", $params['KODE_QUOTE'], TRUE);
            $queryCheck = $this->db->get("MST_EPRENS_PESAN_SISTEM");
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

            if (!empty($params['KODE_AGAMA'])) {
                $this->db->set('REF_AGAMA_RAG_KODE', $params['KODE_AGAMA'], TRUE);
            }
            $this->db->set('MEPS_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->set('MEPS_USERUPDATE', $this->session->userdata('userid'), FALSE);
            $this->db->set('MEPS_ISAKTIF', $params['IS_AKTIF'], TRUE);
            $this->db->set('MEPS_ISI_PESAN', $params['ISI_QUOTE'], TRUE);
            $this->db->set('REF_AGAMA_RAG_KODE',  $params['KODE_AGAMA']);
            $this->db->where('MEPS_KODE', $params['KODE_QUOTE'], TRUE);
            $this->db->update('MST_EPRENS_PESAN_SISTEM'); 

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
  
    public function getQuote($params){
        
        $response = array(
            'status' => TRUE,
            'data' => array(),
            'msg' => 'Data tidak ditemukan'
        ); 

        $this->db->select("MEPS.MEPS_KODE AS KODE_QUOTE");
        $this->db->select("MEPS.MEPS_ISI_PESAN AS ISI_QUOTE");
        $this->db->select("MEPS.MEPS_ISAKTIF AS IS_AKTIF");
        $this->db->select("TO_CHAR(MEPS.MEPS_LASTUPDATE,'DD-MM-YYYY') AS LASTUPDATE");
        $this->db->select("MEPS.MEPS_USERUPDATE AS USERUPDATE");
        $this->db->select("MU.MU_NAMALENGKAP AS NAMA_USERUPDATE");
        $this->db->select("MEPS.REF_AGAMA_RAG_KODE AS KODE_AGAMA");
        $this->db->select("RAG.RAG_NAMA AS NAMA_AGAMA");
        if (!empty($params['KODE_QUOTE'])){
            $this->db->where("MEPS_KODE",$params['KODE_QUOTE']);
        }
        if (!empty($params['ISI_QUOTE'])){
            $this->db->where_like("LOWER(MEPS_ISI_PESAN)", strtolower($params['ISI_QUOTE']));
        }
        $this->db->from("MST_EPRENS_PESAN_SISTEM MEPS");
        $this->db->join("REF_AGAMA RAG", 'RAG.RAG_KODE = MEPS.REF_AGAMA_RAG_KODE', 'left');
        $this->db->join("MST_USER MU", 'MU.MU_USERID = MEPS.MEPS_USERUPDATE', 'left');
        $this->db->order_by("MEPS.MEPS_KODE", 'desc');
        $data = $this->db->get(); 
        if ($data->num_rows() > 0) {
            $response['data'] = $data->result_array();
            $response['msg'] = 'Data ditemukan';
        }  

        return $response;
    }
 
    public function getAgama($params){
        $where ="";

        if (!empty($params['kodeAgama'])){
            $where .= " AND RAG.RAG_KODE = '" . trim($params['kodeAgama']) . "'";
        } 

        $sql = "
            SELECT 
                RAG.RAG_KODE AS KODE_AGAMA, 
                RAG.RAG_NAMA AS NAMA_AGAMA, 
                RAG.RAG_ISAKTIF AS IS_AKTIF
            FROM REF_AGAMA RAG 
            WHERE
                RAG.RAG_KODE IS NOT NULL  
                $where
            ORDER BY 
                RAG.RAG_NOURUT ASC";

        $query = $this->db->query($sql); 
        if ($query->num_rows() > 0) {
            return $query->result_array();
        }

        return array();
    }

    

}
?>