<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Cetak_ulang_barcode_komponen_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}
	public function loadData($param = array())
	{
		$where='WHERE 1 = 1';
		/*if($param['inputTglAwalPengolahan'] != '' AND $param['inputTglAkhirPengolahan'] != ''){
			$where .= " AND TPLD_TGL_MUTASI_TERAKHIR BETWEEN TO_DATE('".$param['inputTglAwalPengolahan']."', 'DD-MM-YYYY') AND TO_DATE('".$param['inputTglAkhirPengolahan']."', 'DD-MM-YYYY')";
		}*/
		if($param['inputNoBarcode']){
			$where .= " and tpld_kode_labu = '".$param['inputNoBarcode']."'";
		}
		if($param['inputNoKantong']){
			$where .= " and tpld_kode_fisik = '".$param['inputNoKantong']."'";
		}
		$query = $this->db->query('
			select tpld_kode_labu, tpld_kode_fisik, tpld_tgl_mutasi_terakhir, 
				concat(rgd.rgd_nama, (case
									when nvl(tmcp.tmcp_rhesus, tpld.tpld_rhesus) = \'1\' then
										\'(+)\'
									else
										\'(-)\'
								end)) as "golonganDarahRhesusNama", 
				rjd.rjdrh_nama, 
				to_char((case when tpld_status_penerimaan = \'1\' then tpld_tgl_penerimaan else tpld_tgl_aftaf_drh_luar_rs end), \'dd-mm-yyyy hh24:mi:ss\') as tpld_tgl_penerimaan, 
				tmcp.tmcp_rhesus
			from trans_penerimaan_labu_darah tpld 
			left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
			left join ref_goldar rgd on rgd.rgd_kode = nvl(tmcp.ref_goldar_rgd_kode, tpld.ref_goldar_rgd_kode)
			left join ref_jenis_darah rjd on tpld.ref_jenis_darah_rjdrh_kode = rjd.rjdrh_kode '.$where);
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}
	public function dbGetDataKantongDarah($param = '')
	{
		$query = $this->db->query("SELECT 
			TPLD_KODE_LABU
			,TPLD_KODE_FISIK
			,TPLD_TGL_MUTASI_TERAKHIR
			,RGD.RGD_NAMA
			,NVL(TMCP.TMCP_RHESUS, TPLD.TPLD_RHESUS) RHESUS
			,RJD.RJDRH_NAMA
			,RJD.RJDRH_SINGKATAN
			,TO_CHAR((CASE WHEN TPLD_STATUS_PENERIMAAN = '1' THEN TPLD_TGL_PENERIMAAN ELSE TPLD_TGL_AFTAF_DRH_LUAR_RS END), 'DD-MM-YYYY HH24:MI:SS') AS TPLD_TGL_PENERIMAAN
		FROM TRANS_PENERIMAAN_LABU_DARAH TPLD 
		LEFT JOIN TRANS_MED_CHECK_PENDONOR TMCP ON TMCP.TMCP_ID = TPLD.TRANS_MED_CHECKUP_TMCP_ID
		LEFT JOIN REF_GOLDAR RGD ON RGD.RGD_KODE = NVL(TMCP.REF_GOLDAR_RGD_KODE, TPLD.REF_GOLDAR_RGD_KODE)
		LEFT JOIN REF_JENIS_DARAH RJD ON TPLD.REF_JENIS_DARAH_RJDRH_KODE = RJD.RJDRH_KODE 
		WHERE TPLD_KODE_LABU = '{$param}'");
		return $query;
	}
}
?>