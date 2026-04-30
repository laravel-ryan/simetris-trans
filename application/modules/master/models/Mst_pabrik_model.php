<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*  ardhitya*/
class mst_pabrik_model extends MY_Model {
    public function __construct() {
        parent::__construct();
   	}

   	 function get_pabrik_data() {

   	 	/*	
   	 		Fields information for MST_PABRIK 
			$fields = array(
			   'MPBRK_KODE' => VARCHAR2_5,
			   'MPBRK_NAMA' => VARCHAR2_60,
			   'MPBRK_ALAMAT' => VARCHAR2_60,
			   'MPBRK_ALAMAT_SURAT' => VARCHAR2_60,
			   'MPBRK_KODEPOS' => VARCHAR2_60,
			   'MPBRK_NOTELP' => VARCHAR2_20,
			   'MPBRK_FAX' => VARCHAR2_15,
			   'MPBRK_NONPWP' => VARCHAR2_30,
			   'MPBRK_CP' => VARCHAR2_15,
			   'MPBRK_ISAKTIF' => CHAR_10,
			   'MPBRK_LASTUPDATE' => DATE_7,
			   'MPBRK_USERUPDATE' => NUMBER_22,
			   'REF_KOTAKAB_RKO_KODE' => VARCHAR2_5,
			   'REF_PROPINSI_RPR_KODE' => VARCHAR2_5
			);
   	 	*/


		$this->db->select('MPBRK_KODE, MPBRK_NAMA, MPBRK_ISAKTIF');
		$this->db->order_by('MPBRK_KODE','asc');
		$this->db->where('MPBRK_ISAKTIF', '1'); 
		$qry = $this->db->get('MST_PABRIK');
        return $qry;
    }

     function get_all_pabrik_data($args=array()) {
     	$this->db->select('*');
     	$this->db->from('MST_PABRIK');
     	$this->db->join('REF_PROPINSI', 'REF_PROPINSI.RPR_KODE = MST_PABRIK.REF_PROPINSI_RPR_KODE ', 'left');
     	$this->db->join('REF_KOTAKAB', 'REF_KOTAKAB.RKO_KODE = MST_PABRIK.REF_KOTAKAB_RKO_KODE', 'left');
     	$this->db->order_by('MST_PABRIK.MPBRK_NAMA', 'ASC');
     	if(!empty($args['filter'])){
     		$this->db->like('LOWER(MPBRK_NAMA)', strtolower($args['filter']), 'BOTH');
     	}
     	$qry = $this->db->get();

		// $qry = $this->db->query('
		// 	SELECT * FROM MST_PABRIK LEFT JOIN REF_PROPINSI ON REF_PROPINSI.RPR_KODE = MST_PABRIK.REF_PROPINSI_RPR_KODE 
		// 	LEFT JOIN REF_KOTAKAB ON REF_KOTAKAB.RKO_KODE = MST_PABRIK.REF_KOTAKAB_RKO_KODE ORDER BY MST_PABRIK.MPBRK_NAMA ASC');
        return $qry;
    }

    function get_data_pabrik_where($args = array()){
    	$this->db->select('MPBRK_KODE, MPBRK_NAMA, MPBRK_ISAKTIF');
		$this->db->order_by('MPBRK_KODE','asc');
		$this->db->where($args);
		$this->db->where('MPBRK_ISAKTIF', '1'); 
		$qry = $this->db->get('MST_PABRIK');
		return $qry;
    }


    function simpan_data($data){
    	$this->db->trans_begin();
    	$data_input = array(
			'MPBRK_KODE' => isset($data['kode_pabrik'])?$data['kode_pabrik']:'',
			'MPBRK_NAMA' => isset($data['nama_supplier'])?$data['nama_supplier']:'',
			'MPBRK_ALAMAT' => isset($data['alamat'])?$data['alamat']:'',
			'MPBRK_ALAMAT_SURAT' => isset($data['alamat_surat'])?$data['alamat_surat']:'',
			'MPBRK_KODEPOS' => isset($data['kode_pos'])?$data['kode_pos']:'',
			'MPBRK_NOTELP' => isset($data['no_telp'])?$data['no_telp']:'',
			'MPBRK_FAX' => isset($data['fax'])?$data['fax']:'',
			'MPBRK_NONPWP' => isset($data['no_npwp'])?$data['no_npwp']:'',
			'MPBRK_CP' => isset($data['kontak_person'])?$data['kontak_person']:'',
			'MPBRK_ISAKTIF' =>!empty($data['isaktif'])?$data['isaktif']:0,
			'MPBRK_LASTUPDATE' => $this->session->userdata('userid'),
			'REF_KOTAKAB_RKO_KODE' => isset($data['kabupaten'])?$data['kabupaten']:'',
			'REF_PROPINSI_RPR_KODE' => isset($data['propinsi'])?$data['propinsi']:'',
			'MPBRK_MA_ID'=>1
    		);

    	$sql_insert_data ="
    	INSERT INTO MST_PABRIK (
			MPBRK_KODE
			,MPBRK_NAMA
			,MPBRK_ALAMAT
			,MPBRK_ALAMAT_SURAT
			,MPBRK_KODEPOS
			,MPBRK_NOTELP
			,MPBRK_FAX
			,MPBRK_NONPWP
			,MPBRK_CP
			,MPBRK_ISAKTIF
			,MPBRK_LASTUPDATE
			,MPBRK_USERUPDATE
			,REF_KOTAKAB_RKO_KODE
			,REF_PROPINSI_RPR_KODE
			,MPBRK_MA_ID
		)VALUES (
			?
			,?
			,?
			,?
			,?
			,?
			,?
			,?
			,?
			,?
			,SYSDATE
			,?
			,?
			,?
			,?
			)
    	";
    	$this->db->query($sql_insert_data,$data_input);
    	if($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return 1;
        } else {
            $this->db->trans_rollback();
            return 0;
        }
    }

     function update_data($data){
    	$this->db->trans_begin();
    	$data_input = array(
			'MPBRK_NAMA' => isset($data['nama_supplier'])?$data['nama_supplier']:'',
			'MPBRK_ALAMAT' => isset($data['alamat'])?$data['alamat']:'',
			'MPBRK_ALAMAT_SURAT' => isset($data['alamat_surat'])?$data['alamat_surat']:'',
			'MPBRK_KODEPOS' => isset($data['kode_pos'])?$data['kode_pos']:'',
			'MPBRK_NOTELP' => isset($data['no_telp'])?$data['no_telp']:'',
			'MPBRK_FAX' => isset($data['fax'])?$data['fax']:'',
			'MPBRK_NONPWP' => isset($data['no_npwp'])?$data['no_npwp']:'',
			'MPBRK_CP' => isset($data['kontak_person'])?$data['kontak_person']:'',
			'MPBRK_ISAKTIF' =>!empty($data['isaktif'])?$data['isaktif']:0,
			'MPBRK_LASTUPDATE' => $this->session->userdata('userid'),
			'REF_KOTAKAB_RKO_KODE' => isset($data['kabupaten'])?$data['kabupaten']:'',
			'REF_PROPINSI_RPR_KODE' => isset($data['propinsi'])?$data['propinsi']:'',
			'MPBRK_MA_ID'=>1,
			'MPBRK_KODE' => isset($data['kode_pabrik'])?$data['kode_pabrik']:'',
    		);

    	$sql_insert_data ="
    	UPDATE MST_PABRIK
		SET 
			  MPBRK_NAMA = ?
			, MPBRK_ALAMAT = ?
			, MPBRK_ALAMAT_SURAT = ?
			, MPBRK_KODEPOS = ?
			, MPBRK_NOTELP = ?
			, MPBRK_FAX = ?
			, MPBRK_NONPWP = ?
			, MPBRK_CP = ?
			, MPBRK_ISAKTIF = ?
			, MPBRK_LASTUPDATE = SYSDATE
			, MPBRK_USERUPDATE = ?
			, REF_KOTAKAB_RKO_KODE = ?
			, REF_PROPINSI_RPR_KODE = ?
			, MPBRK_MA_ID = ?
		WHERE MPBRK_KODE = ?
    	";
    	$this->db->query($sql_insert_data,$data_input);
    	if($this->db->trans_status() === TRUE) {
            $this->db->trans_commit();
            return 1;
        } else {
            $this->db->trans_rollback();
            return 0;
        }
    }
	

 }