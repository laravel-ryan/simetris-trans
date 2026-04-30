<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');
/*  ardhitya*/
class mst_supplier_model extends MY_Model {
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

		function get_all_supplier_data() {
			$this->db->order_by('MSUPP_NAMA', 'ASC');
			$qry = $this->db->get('MST_SUPPLIER');
			return $qry;
		}


		public function simpanSupplier($data) {

			$data_insert = array(
				$data['nama_supplier'],
				$data['alamat_suplier'],
				$data['kode_pos_supplier'],
				$data['no_telp_suplier'],
				$data['fax_supplier'],
				$data['kontak_person_supplier'],
				$data['email_supplier'],
				$data['cara_bayar'],
				$data['termin_supplier']?$data['termin_supplier']:'30',
				$data['status_aktif'],
				$this->session->userdata('userid')
			);

			$this->db->trans_begin();
			$id_supplier_temp = 0;

			$_sql="
			INSERT INTO MST_SUPPLIER (
			 MSUPP_KODE
			,MSUPP_NAMA
			,MSUPP_ALAMAT
			,MSUPP_KODEPOS
			,MSUPP_NOTELP
			,MSUPP_FAX
			,MSUPP_CP
			,MSUPP_EMAIL
			,MSUPP_DEFAULT_BAYAR
			,MSUPP_DEFAULT_TERMIN
			,MSUPP_ISAKTIF
			,MSUPP_LASTUPDATE
			,MSUPP_USERUPDATE
			,MSUPP_MA_ID
			)
			VALUES (
			lpad(SC_MST_PBF.NEXTVAL,5,0) 
			,?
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
			,1
		)";

		
		$this->db->query($_sql,$data_insert);
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return 1;
		} else {
			$this->db->trans_rollback();
			return 2;
		}
		
	}

	function update_data($data){
		$this->db->trans_begin();
		$data_update = array(
				$data['nama_supplier'],
				$data['alamat_suplier'],
				$data['kode_pos_supplier'],
				$data['no_telp_suplier'],
				$data['fax_supplier'],
				$data['kontak_person_supplier'],
				$data['email_supplier'],
				$data['cara_bayar'],
				$data['termin_supplier']?$data['termin_supplier']:'30',
				$data['status_aktif'],
				$this->session->userdata('userid'),
				$data['kode_supplier']

			);

		$_sql ="
		UPDATE MST_SUPPLIER
		SET 
		  MSUPP_NAMA = ?
		, MSUPP_ALAMAT = ?
		, MSUPP_KODEPOS = ?
		, MSUPP_NOTELP = ?
		, MSUPP_FAX = ?
		, MSUPP_CP = ?
		, MSUPP_EMAIL = ?
		, MSUPP_DEFAULT_BAYAR = ?
		, MSUPP_DEFAULT_TERMIN = ?
		, MSUPP_ISAKTIF = ?
		, MSUPP_LASTUPDATE = SYSDATE
		, MSUPP_USERUPDATE = ?
		WHERE MSUPP_KODE = ?
		";
		$this->db->query($_sql,$data_update);
		if($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return 1;
		} else {
			$this->db->trans_rollback();
			return 0;
		}
	}
	

}