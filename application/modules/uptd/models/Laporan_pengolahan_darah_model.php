<?php
class Laporan_pengolahan_darah_model extends MY_Model
{

	public function __construct()
	{
		parent::__construct();
	}
	public function loadData($param = array())
	{
		$where = '';
		if ($param['inputTglAwalPengolahan'] != '' and $param['inputTglAkhirPengolahan'] != '') {
			$where .= " AND tpld.tpld_tgl_olah BETWEEN to_timestamp('" . $param['inputTglAwalPengolahan'] . "', 'DD-MM-YYYY HH24:MI') AND to_timestamp('" . $param['inputTglAkhirPengolahan'] . "', 'DD-MM-YYYY HH24:MI')";
		}
		if ($param['inputNoBarcode']) {
			$where .= " AND tpld.tpld_kode_labu = '" . $param['inputNoBarcode'] . "'";
		}
		if ($param['inputNoKantong']) {
			$where .= " AND tpld.tpld_kode_fisik = '" . $param['inputNoKantong'] . "'";
		}
		$query = $this->db->query("
			SELECT DISTINCT
				tpld.tpld_kode_labu AS BARCODE,
				tpld.tpld_tgl_penerimaan AS TGL_AFTAP,
				tpld.tpld_tgl_olah AS TGL_PENGOLAHAN,
				tpld.tpld_kode_fisik AS NOMOR_KANTONG,
				rg.rgd_nama AS GOLONGAN,
				rjd.rjdrh_nama AS TIPE,
				tpld.tpld_tgl_olah AS TGL_OLAH,
				tpld.tpld_tgl_penerimaan AS TGL_AFTAP,
				CASE WHEN tmcp.tmcp_rhesus = '1' THEN '(+)' ELSE '(-)' END AS RH,
				CASE WHEN rg.rgd_kode = '1' THEN 'v' ELSE '-' END AS GOL_A,
				CASE WHEN rg.rgd_kode = '2' THEN 'v' ELSE '-' END AS GOL_B,
				CASE WHEN rg.rgd_kode = '3' THEN 'v' ELSE '-' END AS GOL_AB,
				CASE WHEN rg.rgd_kode = '4' THEN 'v' ELSE '-' END AS GOL_O,
				CASE WHEN rg.rgd_kode = '5' THEN 'v' ELSE '-' END AS TIDAK_TAHU,
				CASE WHEN rjd.rjdrh_kode = '1' THEN 'v' ELSE '-' END AS PRC,
				CASE WHEN rjd.rjdrh_kode = '2' THEN 'v' ELSE '-' END AS TC,
				CASE WHEN rjd.rjdrh_kode = '3' THEN 'v' ELSE '-' END AS FFP,
				CASE WHEN rjd.rjdrh_kode = '4' THEN 'v' ELSE '-' END AS AHF,
				CASE WHEN rjd.rjdrh_kode = '6' THEN 'v' ELSE '-' END AS TA,
				CASE WHEN rjd.rjdrh_kode = '7' THEN 'v' ELSE '-' END AS FP
			FROM hist_trans_mutasi_labu_darah html
			INNER JOIN trans_penerimaan_labu_darah tpld ON tpld.tpld_kode_labu = html.htmld_kode_labu
			INNER JOIN ref_jenis_darah rjd ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
			INNER JOIN trans_med_check_pendonor tmcp ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
			INNER JOIN ref_goldar rg ON rg.rgd_kode = tmcp.ref_goldar_rgd_kode
			WHERE html.htmld_status_lokasi_labu = '2' 
			  AND tpld.ref_jenis_darah_rjdrh_kode != '0' " . $where);
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}
}
