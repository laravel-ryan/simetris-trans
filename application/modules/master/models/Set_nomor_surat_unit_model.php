<?php
/**
 * Model Set Nomor Surat Unit
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 14-01-2021  Devita S         Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class set_nomor_surat_unit_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

	function get_nomorsuratunit() {
		$qry = $this->db->query("
				            SELECT SNSU.SNSU_ID
								,SNSU.SNSU_IS_PELAYANAN_PASIEN
								,SNSU.MST_UNIT_INSTALASI_MINS_KODE
								,MINS.MINS_NAMA
								,SNSU.MST_UNIT_MSU_KODE
								,MSU.MSU_NAMA
								,SNSU.MST_MODUL_MM_ID
								,MM.MM_NAMA
								,SNSU.SNSU_TGL_AWAL
								,SNSU.SNSU_TGL_AKHIR
								,SNSU.SNSU_ISAKTIF
								,SNSU.SNSU_LASTUPDATE
								,SNSU.SNSU_USERUPDATE
								,SNSU.MST_KAT_NMR_SURAT_MKNS_KODE
								,MKNS.MKNS_NAMA
								,SNSU.SNSU_LABEL
								,SNSU.SNSU_RESETNO
								,SNSU.SNSU_IS_VIA_EMR
								,SNSU.REF_TRANS_EMR_RTE_KODE
								,RTE.RTE_NAMA
								,SNSU.SNSU_ID_PARENT
							FROM SET_NOMOR_SURAT_UNIT SNSU
							LEFT JOIN MST_UNIT_INSTALASI MINS ON SNSU.MST_UNIT_INSTALASI_MINS_KODE = MINS.MINS_KODE
							LEFT JOIN MST_UNIT MSU ON SNSU.MST_UNIT_MSU_KODE = MSU.MSU_KODE
							LEFT JOIN MST_MODUL MM ON SNSU.MST_MODUL_MM_ID = MM.MM_MODULID
							LEFT JOIN MST_KATEGORI_NOMOR_SURAT MKNS ON SNSU.MST_KAT_NMR_SURAT_MKNS_KODE = MKNS.MKNS_KODE
							LEFT JOIN REF_TRANSAKSI_EMR RTE ON RTE.RTE_KODE = SNSU.REF_TRANS_EMR_RTE_KODE
							 ");
        return $qry;
    }

	function get_max_id() {
		$this->db->select ('MAX(SNSU_ID) AS ID');
		$this->db->from('SET_NOMOR_SURAT_UNIT');
		$qry = $this->db->get();
        return $qry;
    }
	
	function get_nomorsuratunit_by_id($id) {
		$qry = $this->db->query("
				            SELECT SNSU.SNSU_ID
								,SNSU.SNSU_IS_PELAYANAN_PASIEN
								,SNSU.MST_UNIT_INSTALASI_MINS_KODE
								,MINS.MINS_NAMA
								,SNSU.MST_UNIT_MSU_KODE
								,MSU.MSU_NAMA
								,SNSU.MST_MODUL_MM_ID
								,MM.MM_NAMA
								,SNSU.SNSU_TGL_AWAL
								,SNSU.SNSU_TGL_AKHIR
								,SNSU.SNSU_ISAKTIF
								,SNSU.SNSU_LASTUPDATE
								,SNSU.SNSU_USERUPDATE
								,SNSU.MST_KAT_NMR_SURAT_MKNS_KODE
								,MKNS.MKNS_NAMA
								,SNSU.SNSU_LABEL
								,SNSU.SNSU_RESETNO
								,SNSU.SNSU_IS_VIA_EMR
								,SNSU.REF_TRANS_EMR_RTE_KODE
								,RTE.RTE_NAMA
								,SNSU.SNSU_ID_PARENT
							FROM SET_NOMOR_SURAT_UNIT SNSU
							LEFT JOIN MST_UNIT_INSTALASI MINS ON SNSU.MST_UNIT_INSTALASI_MINS_KODE = MINS.MINS_KODE
							LEFT JOIN MST_UNIT MSU ON SNSU.MST_UNIT_MSU_KODE = MSU.MSU_KODE
							LEFT JOIN MST_MODUL MM ON SNSU.MST_MODUL_MM_ID = MM.MM_MODULID
							LEFT JOIN MST_KATEGORI_NOMOR_SURAT MKNS ON SNSU.MST_KAT_NMR_SURAT_MKNS_KODE = MKNS.MKNS_KODE
							LEFT JOIN REF_TRANSAKSI_EMR RTE ON RTE.RTE_KODE = SNSU.REF_TRANS_EMR_RTE_KODE
							WHERE SNSU.SNSU_ID = $id ");
        return $qry;
    }

	public function getAllUnitInstalasi(){
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->from('MST_UNIT_INSTALASI');
		$this->db->order_by("MINS_KODE", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}

	public function getAllSatuanKerja(){
		$this->db->select('MSU_KODE, MSU_NAMA');
		$this->db->from('MST_UNIT');
		$this->db->order_by("MSU_KODE", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}

	public function getAllModul(){
		$this->db->select('MM_MODULID, MM_NAMA');
		$this->db->from('MST_MODUL');
		$this->db->order_by("MM_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}

	public function getAllKategoriSurat(){
		$this->db->select('MKNS_KODE, MKNS_NAMA');
		$this->db->from('MST_KATEGORI_NOMOR_SURAT');
		$this->db->order_by("MKNS_KODE", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}

	public function getRefTransaksiEMR(){
		$this->db->select('RTE_KODE, RTE_NAMA');
		$this->db->from('REF_TRANSAKSI_EMR');
		$this->db->order_by("to_number(RTE_KODE)", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}
	
    function insert($data) {

		try {
			$this->db->set('SNSU_TGL_AWAL', "TO_DATE('".$data['SNSU_TGL_AWAL']."','DD-MM-YYYY')", FALSE);
			unset($data['SNSU_TGL_AWAL']);
			$this->db->set('SNSU_TGL_AKHIR', "TO_DATE('".$data['SNSU_TGL_AKHIR']."','DD-MM-YYYY')", FALSE);
			unset($data['SNSU_TGL_AKHIR']);
			$this->db->set('SNSU_LASTUPDATE', 'SYSDATE', FALSE);
			$qry = $this->db->insert('SET_NOMOR_SURAT_UNIT', $data);
			if (!$qry) {
			  throw new Exception('error in query');
			  return false;
			}        
		return $qry;
		} catch (Exception $e) {
			return;
		}
    }
    
    function update($data, $id) {
		try {
			$this->db->set('SNSU_TGL_AWAL', "TO_DATE('".$data['SNSU_TGL_AWAL']."','DD-MM-YYYY')", FALSE);
			unset($data['SNSU_TGL_AWAL']);
			$this->db->set('SNSU_TGL_AKHIR', "TO_DATE('".$data['SNSU_TGL_AKHIR']."','DD-MM-YYYY')", FALSE);
			unset($data['SNSU_TGL_AKHIR']);
			$this->db->set('SNSU_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->where('SNSU_ID', $id);
			$qry = $this->db->update('SET_NOMOR_SURAT_UNIT', $data);
			if (!$qry) {
			  throw new Exception('error in query');
			  return false;
			}        
		return $qry;
		} catch (Exception $e) {
			return;
		}

    }
    
    function delete($id) {
        $this->db->delete('SET_NOMOR_SURAT_UNIT', array('SNSU_ID' => $id)); 
		return "1";
    }



    var $table = 'SET_NOMOR_SURAT_UNIT';

	function dbsFunctionDataTabelNomorSUrat(){
	
		$where = ""; 

		if ((!empty($GLOBALS['UnitInstalasiSrc'])) && (!is_null($GLOBALS['UnitInstalasiSrc'])) && ($GLOBALS['UnitInstalasiSrc']!=='')){
			$where .= "AND SNSU.MST_UNIT_INSTALASI_MINS_KODE = '".$GLOBALS['UnitInstalasiSrc']."'";
		}
		if ((!empty($GLOBALS['SatuanKerjaSrc'])) && (!is_null($GLOBALS['SatuanKerjaSrc'])) && ($GLOBALS['SatuanKerjaSrc']!=='')) {
			$where .= "AND SNSU.MST_UNIT_MSU_KODE =  '".$GLOBALS['SatuanKerjaSrc']."'";
		}
		if ((!empty($GLOBALS['KategoriSuratSrc']))&& (!is_null($GLOBALS['KategoriSuratSrc']))  && ($GLOBALS['KategoriSuratSrc']!=='')){
			$where .= "AND SNSU.MST_KAT_NMR_SURAT_MKNS_KODE =  '".$GLOBALS['KategoriSuratSrc']."'";
		}
		if ((!empty($GLOBALS['RteKodeSrc'])) && (!is_null($GLOBALS['RteKodeSrc'])) && ($GLOBALS['RteKodeSrc']!=='')){
			$where .= "AND SNSU.REF_TRANS_EMR_RTE_KODE =  '".$GLOBALS['RteKodeSrc']."'";
		}
		if  ($GLOBALS['StatusAktifSrc']!==null) {
			$where .= "AND SNSU.SNSU_ISAKTIF = '".$GLOBALS['StatusAktifSrc']."'";
		}

		$query = $this->db->query("
				            SELECT SNSU.SNSU_ID
								,SNSU.SNSU_IS_PELAYANAN_PASIEN
								,SNSU.MST_UNIT_INSTALASI_MINS_KODE
								,MINS.MINS_NAMA
								,SNSU.MST_UNIT_MSU_KODE
								,MSU.MSU_NAMA
								,SNSU.MST_MODUL_MM_ID
								,MM.MM_NAMA
								,SNSU.SNSU_TGL_AWAL
								,SNSU.SNSU_TGL_AKHIR
								,SNSU.SNSU_ISAKTIF
								,SNSU.SNSU_LASTUPDATE
								,SNSU.SNSU_USERUPDATE
								,SNSU.MST_KAT_NMR_SURAT_MKNS_KODE
								,MKNS.MKNS_NAMA
								,SNSU.SNSU_LABEL
								,SNSU.SNSU_RESETNO
								,SNSU.SNSU_IS_VIA_EMR
								,SNSU.REF_TRANS_EMR_RTE_KODE
								,RTE.RTE_NAMA
								,SNSU.SNSU_ID_PARENT
							FROM SET_NOMOR_SURAT_UNIT SNSU
							LEFT JOIN MST_UNIT_INSTALASI MINS ON SNSU.MST_UNIT_INSTALASI_MINS_KODE = MINS.MINS_KODE
							LEFT JOIN MST_UNIT MSU ON SNSU.MST_UNIT_MSU_KODE = MSU.MSU_KODE
							LEFT JOIN MST_MODUL MM ON SNSU.MST_MODUL_MM_ID = MM.MM_MODULID
							LEFT JOIN MST_KATEGORI_NOMOR_SURAT MKNS ON SNSU.MST_KAT_NMR_SURAT_MKNS_KODE = MKNS.MKNS_KODE
							LEFT JOIN REF_TRANSAKSI_EMR RTE ON RTE.RTE_KODE = SNSU.REF_TRANS_EMR_RTE_KODE
							WHERE 1=1
							$where
        ");

		return $query;
	}


	function get_datatables($input)
	{
		$GLOBALS['UnitInstalasiSrc']=$input['cekUnitInstalasi'];
		$GLOBALS['SatuanKerjaSrc'] =$input['cekSatuanKerja'];
		$GLOBALS['KategoriSuratSrc'] =$input['cekKategoriSurat'];
		$GLOBALS['RteKodeSrc'] =$input['cekRteKode'];
		if ($input['cekStatusAktif'] == null ){
			$GLOBALS['StatusAktifSrc'] =null;	
		}else{
			$GLOBALS['StatusAktifSrc'] =$input['cekStatusAktif'];
		}
		
		$query = $this->dbsFunctionDataTabelNomorSUrat();

		return $query;
	}



	public function count_all()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
    }

    function count_filtered()
	{
		$qry = $this->dbsFunctionDataTabelNomorSUrat();
		return $qry->num_rows();
	}
	
}
