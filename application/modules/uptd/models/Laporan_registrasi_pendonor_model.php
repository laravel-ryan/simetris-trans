<?php
class Laporan_registrasi_pendonor_model extends MY_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}


	function cari_laporan_model($inputs)
	{
		$where = "";
		if (!empty($inputs['tanggalRegistrasi1']) && !empty($inputs['tanggalRegistrasi2'])) {
			$tglAwal  = $inputs['tanggalRegistrasi1'];
			$tglAkhir = $inputs['tanggalRegistrasi2'];
			$where .= " AND tmcp.tmcp_tgl_registrasi BETWEEN to_timestamp('{$tglAwal}','DD-MM-YYYY HH24:MI') AND to_timestamp('{$tglAkhir}','DD-MM-YYYY HH24:MI')";
		}
		if (!empty($inputs['golonganDarah'])) {
			$where .= " AND tmcp.ref_goldar_rgd_kode = " . (int)$inputs['golonganDarah'];
		}
		if (!empty($inputs['usia'])) {
			// contoh input: "18 AND 24" → langsung dipakai di BETWEEN, sama seperti kode awal
			$where .= " AND EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) BETWEEN " . $inputs['usia'];
		}
		if (!empty($inputs['status'])) {
			$where .= " AND tmcp.tmcp_status_diterima " . $inputs['status'];
		}

		$query = $this->db->query("
			SELECT
			    mpd.mpd_no_kartu AS \"MPD_NO_KARTU\",
			    to_char(tmcp.tmcp_tgl_registrasi, 'DD-MM-YYYY') AS \"TGL_REG\",
			    initcap(mpd.mpd_nama_pendonor) AS \"MPD_NAMA_PENDONOR\",
			    upper(mpd.mpd_gender) AS \"MPD_GENDER\",
			    rg.rgd_nama  ||
			    	CASE WHEN tmcp.tmcp_rhesus = '1' THEN '+'
			    	WHEN tmcp.tmcp_rhesus = '2' THEN '-'
			    	ELSE ''
			    	END AS \"GOLDAR\",
			    to_char(mpd.mpd_tgl_lhr, 'DD-MM-YYYY') AS \"TGL_LAHIR\",
			    (
			        EXTRACT(YEAR FROM age(current_date, mpd.mpd_tgl_lhr)) || ' th'
			        || ' ' || EXTRACT(MONTH FROM age(current_date, mpd.mpd_tgl_lhr)) || ' bl'
			        || ' ' || EXTRACT(DAY FROM age(current_date, mpd.mpd_tgl_lhr)) || ' hr'
			    ) AS \"USIA\",
			    initcap(mpd.mpd_alamat) AS \"ALAMAT\",
			    mpd.mpd_notelp AS \"MPD_NOTELP\",
			    tmcp.tmcp_hb AS \"HB\",
			    CASE WHEN tmcp.tmcp_status_diterima_labu = '1' THEN 'Diterima' ELSE '' END AS \"STATUS_KANTONG\",
			    tmcp.tmcp_alasan_labu AS \"KET_STATUS_KANTONG\",
			    tmcp.tmcp_bb AS \"BB\",
			    CASE WHEN tmcp.tmcp_jenis_donor = '1' THEN 'sukarela'
			    	WHEN tmcp.tmcp_jenis_donor = '2' THEN 'pengganti'
			    	ELSE '' END AS \"STATUS_DONOR\",
			    CASE WHEN tmcp.tmcp_status_diterima IS NOT NULL THEN
			    	(CASE WHEN tmcp.tmcp_status_diterima = '1' THEN 'Diterima' ELSE 'Ditolak' END)
			        ELSE 'Belum Diproses' END AS \"STATUS_TERIMA\",
			    tmcp.tmcp_alasan AS \"KET_STATUS_TERIMA\"
			FROM mst_pendonor_darah mpd
			LEFT JOIN (
			        SELECT  ROW_NUMBER()
			                OVER (PARTITION BY mst_pend_drh_mpd_no_kartu ORDER BY sub_tmcp.tmcp_id DESC) AS rn
			                , sub_tmcp.*
			        FROM trans_med_check_pendonor sub_tmcp
			        WHERE COALESCE(sub_tmcp.tmcp_isbatal, '0') = '0'
			) tmcp ON tmcp.mst_pend_drh_mpd_no_kartu = mpd.mpd_no_kartu
			LEFT JOIN ref_goldar rg ON rg.rgd_kode = tmcp.ref_goldar_rgd_kode
			WHERE mpd.mpd_no_kartu IS NOT NULL
			{$where}");
		return $query;
	}


	function cari_laporan_online_model($inputs)
	{
		$where = "";
		if (!empty($inputs['tanggalRegistrasi1Online']) && !empty($inputs['tanggalRegistrasi2Online'])) {
			$tglAwal  = $inputs['tanggalRegistrasi1Online'];
			$tglAkhir = $inputs['tanggalRegistrasi2Online'];
			$where .= " AND trdd.trdd_tanggal_rencana BETWEEN to_timestamp('{$tglAwal}','DD-MM-YYYY HH24:MI') AND to_timestamp('{$tglAkhir}','DD-MM-YYYY HH24:MI')";
		}
		$statusDonorData = $inputs['status'];
		if ($statusDonorData == '1') { // BELUM DIAMBIL
			$where .= " AND tmcp.trans_req_donor_darah_trdd_id IS NULL ";
		} elseif ($statusDonorData == '2') { //SUDAH DIAMBIL
			$where .= " AND tmcp.trans_req_donor_darah_trdd_id IS NOT NULL ";
		}

		if (isset($inputs['cariKegiatanDonor'])) {
			$idKegiatan = $inputs['cariKegiatanDonor'];
			if ($idKegiatan) {
				$where .= " AND trdd.trans_agenda_uptd_taum_id = '{$idKegiatan}' ";
			}
		}

		$query = $this->db->query("
			SELECT 
				to_char(trdd.trdd_tanggal_rencana, 'DD-MM-YYYY') AS \"TGL_RENCANA\",
				trdd.trdd_no_ident AS \"TRDD_NO_IDENT\",
				initcap(trdd.trdd_nama) AS \"TRDD_NAMA\",
			    upper(trdd.trdd_gender) AS \"TRDD_GENDER\",
			    rg.rgd_nama AS \"GOLDAR\",
			    to_char(trdd.trdd_tanggal_lahir, 'DD-MM-YYYY') AS \"TGL_LAHIR\",
			    (
			        EXTRACT(YEAR FROM age(current_date, trdd.trdd_tanggal_lahir)) || ' th'
			        || ' ' || EXTRACT(MONTH FROM age(current_date, trdd.trdd_tanggal_lahir)) || ' bl'
			        || ' ' || EXTRACT(DAY FROM age(current_date, trdd.trdd_tanggal_lahir)) || ' hr'
			    ) AS \"USIA\",
			    initcap(trdd.trdd_nama_alamat) AS \"ALAMAT\",
			    trdd.trdd_telp AS \"TRDD_TELP\",
			    trdd.trdd_donor_ke AS \"TRDD_DONOR_KE\",
			    to_char(trdd.trdd_tgl_donor_terakhir, 'DD-MM-YYYY') AS \"TGL_DONOR_TERAKHIR\",
				taum.taum_nama_agenda AS \"NAMA_KEGIATAN\",
     			mkdd.mkdd_alamat AS \"LOKASI\",
				to_char(trdd.trdd_tgl_request, 'DD-MM-YYYY') AS \"TGL_REQUEST\"
			FROM trans_request_donor_darah trdd
			LEFT JOIN ref_goldar rg ON rg.rgd_kode = trdd.ref_goldar_rgd_kode
			LEFT JOIN trans_med_check_pendonor tmcp ON tmcp.trans_req_donor_darah_trdd_id = trdd.trdd_id
			LEFT JOIN trans_agenda_uptd_mobile taum ON taum.taum_id = trdd.trans_agenda_uptd_taum_id
			LEFT JOIN mst_kelompok_donor_darah mkdd ON taum.mst_kel_donor_drh_mkdd_kd = mkdd.mkdd_kode
			WHERE trdd.trdd_no_ident IS NOT NULL  
			{$where}");
		return $query;
	}
}
