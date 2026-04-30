<?php
class Laporan_jumlah_komponen_yang_diolah_model extends MY_Model
{

	public function __construct()
	{
		parent::__construct();
	}


	function cari_laporan_d1_model($inputs)
	{
		$tanggalRegistrasi1 = !empty($inputs['tanggalRegistrasi1']) ? $inputs['tanggalRegistrasi1'] : '';
		$tanggalRegistrasi2 = !empty($inputs['tanggalRegistrasi2']) ? $inputs['tanggalRegistrasi2'] : '';

		$query = $this->db->query("
			SELECT
				rgd_nama,
				SUM(wb)  AS wb,
				SUM(prc) AS prc,
				SUM(tc)  AS tc,
				SUM(ffp) AS ffp,
				SUM(ahf) AS ahf,
				SUM(wrc) AS wrc,
				SUM(ta)  AS ta,
				SUM(fp)  AS fp
			FROM (
				SELECT DISTINCT
					html.htmld_id,
					rg.rgd_nama,
					CASE WHEN rjd.rjdrh_kode = '1' THEN 1 ELSE 0 END AS prc,
					CASE WHEN rjd.rjdrh_kode = '2' THEN 1 ELSE 0 END AS tc,
					CASE WHEN rjd.rjdrh_kode = '3' THEN 1 ELSE 0 END AS ffp,
					CASE WHEN rjd.rjdrh_kode = '4' THEN 1 ELSE 0 END AS ahf,
					CASE WHEN rjd.rjdrh_kode = '5' THEN 1 ELSE 0 END AS wrc,
					CASE WHEN rjd.rjdrh_kode = '6' THEN 1 ELSE 0 END AS ta,
					CASE WHEN rjd.rjdrh_kode = '7' THEN 1 ELSE 0 END AS fp,
					CASE WHEN rjd.rjdrh_kode = '0' THEN 1 ELSE 0 END AS wb,
					rjd.rjdrh_nama
				FROM hist_trans_mutasi_labu_darah html
				INNER JOIN trans_penerimaan_labu_darah tpld
					ON tpld.tpld_kode_labu = html.htmld_kode_labu
				INNER JOIN ref_jenis_darah rjd
					ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
				INNER JOIN trans_med_check_pendonor tmcp
					ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
				INNER JOIN ref_goldar rg
					ON rg.rgd_kode = tmcp.ref_goldar_rgd_kode
				WHERE html.htmld_tgl_mutasi BETWEEN
					to_timestamp('" . $tanggalRegistrasi1 . "', 'DD-MM-YYYY HH24:MI')
					AND to_timestamp('" . $tanggalRegistrasi2 . "', 'DD-MM-YYYY HH24:MI')
					AND html.htmld_status_lokasi_labu = '2'
			) AS t
			GROUP BY rgd_nama
			ORDER BY rgd_nama
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}
}
