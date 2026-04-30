<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_margin_barang_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }
	
    function get_margin_barang() {
		
		$qry = $this->db->query("
			SELECT SMARB_KODE
			,TO_CHAR(SMARB_TGL_AWAL, 'DD/MM/YYYY') AS SMARB_TGL_AWAL
			,TO_CHAR(SMARB_TGL_AKHIR, 'DD/MM/YYYY') AS SMARB_TGL_AKHIR
			,SMARB_RANGE_AWAL
			,SMARB_RANGE_AKHIR
			,SMARB_PERSEN_MARGIN
			,SMARB_ISAKTIF
			,SMARB_LASTUPDATE
			,SMARB_USERUPDATE
		FROM SET_MARGIN_BARANG SMB");
        return $qry;
    }

     function insert($data) {
		try {
			$sql = "INSERT INTO SET_MARGIN_BARANG (
					SMARB_KODE
					,SMARB_TGL_AWAL
					,SMARB_TGL_AKHIR
					,SMARB_RANGE_AWAL
					,SMARB_RANGE_AKHIR
					,SMARB_PERSEN_MARGIN
					,SMARB_ISAKTIF
					,SMARB_LASTUPDATE
					,SMARB_USERUPDATE
					)
				VALUES (
					?
					,to_date(?, 'dd/mm/yyyy')
					,to_date(?, 'dd/mm/yyyy')
					,?
					,?
					,?
					,?
					,SYSDATE
					,?
					)";
			$qry = $this->db->query($sql, $data);
			
			if (!$qry) {
			  throw new Exception('error in query');
			  return false;
			}        
		return $qry;
		} catch (Exception $e) {
			return;
		}
    }

    function update($data,$id){

    	try {
			$sql ="UPDATE SET_MARGIN_BARANG
			SET 
				SMARB_TGL_AWAL = to_date(?, 'dd/mm/yyyy'),
				SMARB_TGL_AKHIR = to_date(?, 'dd/mm/yyyy'),
				SMARB_RANGE_AWAL = ?,
				SMARB_RANGE_AKHIR = ?,
				SMARB_PERSEN_MARGIN =?,
				SMARB_ISAKTIF = ?,
				SMARB_LASTUPDATE = SYSDATE,
				SMARB_USERUPDATE = ? 
				WHERE SMARB_KODE=$id";
			$qry = $this->db->query($sql, $data);
			
			if (!$qry) {
			  throw new Exception('error in query');
			  return false;
			}        
		return $qry;
		} catch (Exception $e) {
			return;
		}

    	
    }

    function delete($id){
    	try {
			$sql ="DELETE SET_MARGIN_BARANG
				WHERE SMARB_KODE=$id";
			$qry = $this->db->query($sql, $data);
			
			if (!$qry) {
			  throw new Exception('error in query');
			  return false;
			}        
		return $qry;
		} catch (Exception $e) {
			return;
		}
    }

	function check_margin_barang($price=0, $jenis_barang=''){
		if($price){
			$this->db->select('SMARB_KODE', FALSE);
			$this->db->select('SMARB_TGL_AWAL', FALSE);
			$this->db->select('SMARB_TGL_AKHIR', FALSE);
			$this->db->select('SMARB_RANGE_AWAL', FALSE);
			$this->db->select('SMARB_RANGE_AKHIR', FALSE);
			$this->db->select('SMARB_PERSEN_MARGIN', FALSE);
			$this->db->select('SMARB_ISAKTIF', FALSE);
			$this->db->select('2 AS URUTAN', FALSE);
			$this->db->select("'MARGIN' AS JENIS_MARGIN", FALSE);
			$this->db->from('SET_MARGIN_BARANG');
			$this->db->where("SMARB_RANGE_AWAL <= TO_NUMBER('$price', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = '',.''')", null, FALSE);
			$this->db->where("(SMARB_RANGE_AKHIR >= TO_NUMBER('$price', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = '',.''') OR SMARB_RANGE_AKHIR = 0)", null, FALSE);
			$sql_margin = $this->db->get_compiled_select();
			$this->db->_reset_select();

			if (!empty($jenis_barang)) {
				$this->db->select('SMJB_KODE', FALSE);
				$this->db->select('SMJB_TGL_AWAL', FALSE);
				$this->db->select('SMJB_TGL_AKHIR', FALSE);
				$this->db->select('SMJB_RANGE_AWAL', FALSE);
				$this->db->select('SMJB_RANGE_AKHIR', FALSE);
				$this->db->select('SMJB_PERSEN_MARGIN', FALSE);
				$this->db->select('SMJB_ISAKTIF', FALSE);
				$this->db->select('1 AS URUTAN', FALSE);
				$this->db->select("'MARGIN_JENIS_BARANG' AS JENIS_MARGIN", FALSE);
				$this->db->from('SET_MARGIN_JENIS_BARANG');
				$this->db->where('REF_JNS_BM_RJBRGM_KODE', $jenis_barang, TRUE);
				$this->db->where('SMJB_ISAKTIF', '1', TRUE);
				$this->db->where('SYSDATE >= SMJB_TGL_AWAL AND SYSDATE < SMJB_TGL_AKHIR+1', null, FALSE);
				$this->db->where("SMJB_RANGE_AWAL <= TO_NUMBER('$price', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = '',.''')", null, FALSE);
				$this->db->where("(SMJB_RANGE_AKHIR >= TO_NUMBER('$price', 'fm999999999999D99', ' NLS_NUMERIC_CHARACTERS = '',.''') OR SMJB_RANGE_AKHIR = 0)", null, FALSE);
				$sql_margin_jenis = $this->db->get_compiled_select();
				$this->db->_reset_select();
				$result_margin = $this->db->query("$sql_margin UNION ALL $sql_margin_jenis ORDER BY URUTAN ASC");
			} else {
				$result_margin = $this->db->query($sql_margin);
			}
			return $result_margin->result_array();
		}
	}


    function load_data_margin_tambahan($SMT_RJM_KODE){
    	$sql ="SELECT * FROM SET_MARGIN_TAMBAHAN where SMT_RJM_KODE=$SMT_RJM_KODE ORDER BY SMT_ID ASC";
    	$res = $this->db->query($sql)->result_array();
    	return $res;

    }


     function insert_update($select_jenis_margin, $data) {
        $this->db->trans_begin();
        $user_id = $this->session->userdata('userid') ;
        
        foreach ($data as $key => $value) {
        	$ispersen = isset($value['SMT_ISPERSEN'])?$value['SMT_ISPERSEN']:0;
            if($value['SMT_ID']==''){
                $sql ="
                INSERT INTO SET_MARGIN_TAMBAHAN (
					SMT_ID
					,SMT_RJM_KODE
					,SMT_TGL_AWAL
					,SMT_TGL_AKHIR
					,SMT_ISPERSEN
					,SMT_BESAR_MARGIN
					,SMT_ISAKTIF
					,SMT_LASTUPDATE
					,SMT_USERUPDATE
					)
				VALUES (
					SC_SET_MARGIN_TAMBAHAN.NEXTVAL
					,?
					,to_date(?, 'dd/mm/yyyy')
                    ,to_date(?, 'dd/mm/yyyy')
					,?
					,?
					,?
					,SYSDATE
					,?
					)";
                $qry = $this->db->query($sql, array($select_jenis_margin,$value['SMT_TGL_AWAL'],$value['SMT_TGL_AKHIR'],$ispersen,$value['SMT_BESAR_MARGIN'],1,$user_id));
            }else{
            	$sql="UPDATE  SET_MARGIN_TAMBAHAN
				SET 
					SMT_RJM_KODE = ?
					,SMT_TGL_AWAL = to_date(?, 'dd/mm/yyyy')
					,SMT_TGL_AKHIR = to_date(?, 'dd/mm/yyyy')
					,SMT_ISPERSEN = ?
					,SMT_BESAR_MARGIN = ?
					,SMT_ISAKTIF = 1
					,SMT_LASTUPDATE = SYSDATE
					,SMT_USERUPDATE = ?
					 WHERE SMT_ID = ?";
					$qry = $this->db->query($sql, array($select_jenis_margin,$value['SMT_TGL_AWAL'],$value['SMT_TGL_AKHIR'],$ispersen,$value['SMT_BESAR_MARGIN'],$user_id,$value['SMT_ID']));
            }
        }
        

        if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return 1;
        } else {
            $this->db->trans_rollback();
            return 0;
        }

		
    }

    public function delete_margin_tambahan($kode_delete){
        $sql ="DELETE  SET_MARGIN_TAMBAHAN m where m.SMT_ID =?";
        $r  = $this->db->query($sql,array($kode_delete));
        return $r;
    }
	

	public function load_seting_margin_cara_bayar(){
		$sql ="SELECT n.*
				,(n.REF_CARA_BAYAR_RCB_KODE || '-' || n.REF_JENIS_MARGIN_RJM_KODE) kode
				,m.RCB_NAMA
				,o.RJM_NAMA
			FROM MAP_STANDAR_JENIS_MARGIN n
			INNER JOIN REF_CARA_BAYAR m ON m.RCB_KODE = n.REF_CARA_BAYAR_RCB_KODE
			INNER JOIN REF_JENIS_MARGIN o ON o.RJM_KODE = n.REF_JENIS_MARGIN_RJM_KODE";
		return $this->db->query($sql)->result_array();
	}

	public function get_cara_bayar_id_by_name($name){
		$sql = "SELECT * FROM REF_CARA_BAYAR n WHERE n.RCB_NAMA='$name'";
		$r = $this->db->query($sql);
		return $r->row();

	}

	public function get_jenis_margin_by_name($name){
		$sql = "SELECT * FROM REF_JENIS_MARGIN n WHERE n.RJM_NAMA='$name'";
		$r = $this->db->query($sql);
		return $r->row();
	}

	public function insert_standar_margin($data){
		$this->db->trans_begin();
		$sql ="INSERT INTO MAP_STANDAR_JENIS_MARGIN (
				REF_CARA_BAYAR_RCB_KODE
				,REF_JENIS_MARGIN_RJM_KODE
				,MSJM_ISAKTIF
				,MSJM_LASTUPDATE
				,MSJM_USERUPDATE
				)
			VALUES (
				?
				,?
				,1
				,SYSDATE
				,?
				)";
		$this->db->query($sql,$data);

		if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return 1;
        } else {
            $this->db->trans_rollback();
            return 2;
        }

	}

	public function update_standar_margin($data){
		$this->db->trans_begin();
		$sql ="UPDATE MAP_STANDAR_JENIS_MARGIN
		SET REF_CARA_BAYAR_RCB_KODE = ?,
			REF_JENIS_MARGIN_RJM_KODE = ?,
			MSJM_ISAKTIF = 1,
			MSJM_LASTUPDATE = SYSDATE,
			MSJM_USERUPDATE = ? WHERE REF_CARA_BAYAR_RCB_KODE =? AND REF_JENIS_MARGIN_RJM_KODE=? ";
		$this->db->query($sql,$data);
		if ($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return 1;
        } else {
            $this->db->trans_rollback();
            return 2;
        }


	}

	public function get_margin_barang_per_jenis_barang($value='')
	{
			
		$qry = $this->db->query("
			SELECT 
	        SMJB.SMJB_KODE
	        ,REF_JENIS_BARANG_MEDIS.RJBRGM_KODE
	        ,REF_JENIS_BARANG_MEDIS.RJBRGM_NAMA
	        ,TO_CHAR(SMJB.SMJB_TGL_AWAL, 'DD/MM/YYYY') AS SMJB_TGL_AWAL
	        ,TO_CHAR(SMJB.SMJB_TGL_AKHIR, 'DD/MM/YYYY') AS SMJB_TGL_AKHIR
	        ,SMJB_RANGE_AWAL
	        ,SMJB.SMJB_RANGE_AKHIR
	        ,SMJB.SMJB_PERSEN_MARGIN
	        ,SMJB.SMJB_ISAKTIF
	        ,SMJB.SMJB_LASTUPDATE
	        ,SMJB.SMJB_USERUPDATE
		FROM SET_MARGIN_JENIS_BARANG SMJB JOIN REF_JENIS_BARANG_MEDIS ON REF_JENIS_BARANG_MEDIS.RJBRGM_KODE = SMJB.REF_JNS_BM_RJBRGM_KODE");
        return $qry;
	}
}