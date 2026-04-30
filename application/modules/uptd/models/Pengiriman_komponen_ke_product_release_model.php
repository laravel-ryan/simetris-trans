<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * @author M Umar Al Hafidz
 * @since 20/05/2021
 */
class Pengiriman_komponen_ke_product_release_model extends MY_Model {
	public function __construct(){
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}
	function dateReverse($date, $separator = '-') {
        // Convert DD-MM-YYYY to YYYY-MM-DD
        if (empty($date)) {
            return null;
        }
        
        $parts = explode($separator, $date);
        if (count($parts) == 3) {
            return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
        }
        
        return $date;
    }
	public function generateKodeRegistrasiPengiriman( $prefix = "12" )
	{
		// 12= kode REF_LOKASI_PROSES_UPTD
		$query = $this->db->query("
		    SELECT 
		        TO_CHAR(CURRENT_TIMESTAMP, 'YYYYMMDD') || LPAD((COUNT(*) + 1)::TEXT, 4, '0') AS kode_reg_pengiriman
		    FROM trans_kirim_labu_darah_uptd
		    WHERE TO_CHAR(tkldu_tgl_dokumen_kirim, 'YYYY-MM-DD') = TO_CHAR(CURRENT_TIMESTAMP, 'YYYY-MM-DD')
		      AND tkldu_no_dokumen_kirim LIKE '12%'
		");
		$row = $query->row();
		return $prefix.$row->kode_reg_pengiriman;
	}
	public function getKetReject(){
		$query = $this->db->query("
			select ra.rals_kode as kode
				, ra.rals_nama as nama
			from ref_alasan ra 
			where ra.rals_rjtrans_kode = '" . JENIS_TRANSAKSI_PENGOLAHAN_KE_PR . "'
		");
		
		return $query;
	}
	public function getPengirimanKomponenDarah($param = array()){
		$where = "";
		if (!empty($param['noRegisterKirim'])) {
		    $where .= " AND tkldu.tkldu_no_dokumen_kirim = " . $this->db->escape($param['noRegisterKirim']);
		}

		if (!empty($param['tglAwal']) && !empty($param['tglAkhir'])) {
		    // PostgreSQL prefers DATE instead of TO_CHAR() for range filters
		    $tglAwal  = $this->dateReverse($param['tglAwal']);
		    $tglAkhir = $this->dateReverse($param['tglAkhir']);
		    $where .= " AND (tkldu.tkldu_tgl_dokumen_kirim::date BETWEEN " . $this->db->escape($tglAwal) . " AND " . $this->db->escape($tglAkhir) . ")";
		}

		if (!empty($param['noBarcodeKirim'])) {
		    $where .= " AND dtkldu.dtkldu_kode_labu = " . $this->db->escape($param['noBarcodeKirim']);
		}

		if ($where === ""){return FALSE;}


		$query = $this->db->query("
		    SELECT 
		        tkldu.tkldu_id AS id,
		        tkldu.tkldu_no_dokumen_kirim AS no_dokumen_kirim,
		        TO_CHAR(tkldu.tkldu_tgl_dokumen_kirim, 'DD-MM-YYYY HH24:MI:SS') AS tgl_dokumen_kirim,
		        tkldu.mst_pegawai_mpg_kode_kirim,
		        tkldu.mst_pegawai_mpg_kode_cek,
		        (
		            SELECT COUNT(*) 
		            FROM det_tr_kirim_labu_darah_uptd dtkldu 
		            WHERE dtkldu.tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id 
		              AND tkldu.tkldu_isbatal = '0'
		              AND dtkldu.ref_lok_proses_uptd_rlpu_kode = '12'
		              AND dtkldu.dtkldu_isbatal = '0'
		              AND dtkldu.dtkldu_kode_labu IS NOT NULL
		        ) AS jml_item,
		        CONCAT(
		            COALESCE(TRIM(mp1.mpg_gelar_depan) || ' ', ''),
		            TRIM(mp1.mpg_nama),
		            COALESCE(', ' || NULLIF(TRIM(mp1.mpg_gelar_belakang), ''), '')
		        ) AS pegawai_kirim,
		        CONCAT(
		            COALESCE(TRIM(mp2.mpg_gelar_depan) || ' ', ''),
		            TRIM(mp2.mpg_nama),
		            COALESCE(', ' || NULLIF(TRIM(mp2.mpg_gelar_belakang), ''), '')
		        ) AS pegawai_cek
		    FROM trans_kirim_labu_darah_uptd tkldu
		    LEFT JOIN det_tr_kirim_labu_darah_uptd dtkldu 
		        ON dtkldu.tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id
		    LEFT JOIN mst_pegawai mp1 
		        ON mp1.mpg_kode = tkldu.mst_pegawai_mpg_kode_kirim
		    LEFT JOIN mst_pegawai mp2 
		        ON mp2.mpg_kode = tkldu.mst_pegawai_mpg_kode_cek
		    WHERE tkldu.tkldu_is_kirim_labu = '1'
		      AND tkldu.tkldu_no_dokumen_kirim LIKE '12%'
		      $where
		    GROUP BY
		        tkldu.tkldu_id,
		        tkldu.tkldu_no_dokumen_kirim,
		        tkldu.tkldu_tgl_dokumen_kirim,
		        tkldu.mst_pegawai_mpg_kode_kirim,
		        tkldu.mst_pegawai_mpg_kode_cek,
		        tkldu.tkldu_isbatal,
		        mp1.mpg_gelar_depan,
		        mp1.mpg_nama,
		        mp1.mpg_gelar_belakang,
		        mp2.mpg_gelar_depan,
		        mp2.mpg_nama,
		        mp2.mpg_gelar_belakang
		    ORDER BY tkldu.tkldu_no_dokumen_kirim ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}
	public function getPengirimanKomponenDarahDetail($param = array()){
		$where = "";
		if (!empty($param['id'])){
			$where .=" and dtkldu.tr_krm_labu_drh_uptd_tkldu_id  = '" . $param['id'] . "'";
		}
		if (!empty($param['kode_labu'])){
			$where .=" and dtkldu.dtkldu_kode_labu  = '" . $param['kode_labu'] . "'  ";
		}
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT DISTINCT 
		        dtkldu.dtkldu_id,
		        dtkldu.dtkldu_isreject,
		        dtkldu.dtkldu_isperiksa,
		        dtkldu.dtkldu_ket_reject,
		        dtkldu.ref_alasan_rals_kode,
		        dtkldu.dtkldu_kode_labu,
		        dtkldu.ref_alasan_rals_kode_release,
		        tpld.tpld_is_for_fractionation,
		        dtkldu.dtkldu_insertdate,
		        dtkldu.dtkldu_volume_verif,
		        dtkldu.dtkldu_is_periksa_fisik,
		        dtkldu.dtkldu_jenis_release,
		        dtkldu.dtkldu_ket_release,
		        dtkldu.dtkldu_user_release,
		        dtkldu.dtkldu_user_cek,
		        dtkldu.dtkldu_user_mutu,
		        dtkldu.dtkldu_user_dokter,
		        dtkldu.mst_pegawai_mpg_kode_dkt,
		        dtkldu.dtkldu_isverif,
		        tpld.tpld_kode_fisik,
		        tpld2.tpld_durasi_aftap,
		        TO_CHAR(tpld.tpld_tgl_status_release, 'DD-MM-YYYY HH24:MI') AS tgl_release,
		        CASE 
		            WHEN tpld.tpld_kode_labu_asal IS NOT NULL THEN
		                CASE 
		                    WHEN tpld2.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN 
		                        TO_CHAR(tpld2.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI')
		                    WHEN tpld2.tpld_tgl_aftaf_drh_luar_rs IS NULL THEN 
		                        TO_CHAR(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI')
		                    ELSE ''
		                END
		            WHEN tpld.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN 
		                TO_CHAR(tpld.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI')
		            ELSE TO_CHAR(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI')
		        END AS tgl_penerimaan,
		        TO_CHAR(tpld.tpld_tgl_olah, 'DD-MM-YYYY HH24:MI') AS tgl_olah_darah,
		        rjd.rjdrh_nama,
		        tpld.ref_jenis_darah_rjdrh_kode,
		        CASE 
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NULL THEN rgd.rgd_kode
		            WHEN tpld.tpld_status_penerimaan = '2' AND tpld.tpld_kode_labu_asal IS NULL THEN rgd_inner.rgd_kode
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NOT NULL THEN 
		                CASE 
		                    WHEN tpld2.tpld_status_penerimaan = '2' THEN rgd_inner2.rgd_kode 
		                    ELSE rgd2.rgd_kode 
		                END
		            ELSE NULL
		        END AS goldar_kode,
		        CASE 
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NULL THEN tmcp.tmcp_rhesus
		            WHEN tpld.tpld_status_penerimaan = '2' AND tpld.tpld_kode_labu_asal IS NULL THEN tpld.tpld_rhesus
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NOT NULL THEN 
		                CASE 
		                    WHEN tpld2.tpld_status_penerimaan = '2' THEN tpld2.tpld_rhesus
		                    ELSE tmcp2.tmcp_rhesus 
		                END
		            ELSE NULL
		        END AS rhesus_kode,
		        CASE 
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NULL THEN 
		                CASE 
		                    WHEN tmcp.tmcp_rhesus = '1' THEN rgd.rgd_nama || '(+)'  
		                    WHEN tmcp.tmcp_rhesus = '2' THEN rgd.rgd_nama || '(-)' 
		                    ELSE rgd.rgd_nama 
		                END
		            WHEN tpld.tpld_status_penerimaan = '2' AND tpld.tpld_kode_labu_asal IS NULL THEN 
		                CASE 
		                    WHEN tpld.tpld_rhesus = '1' THEN rgd_inner.rgd_nama || '(+)'  
		                    WHEN tpld.tpld_rhesus = '2' THEN rgd_inner.rgd_nama || '(-)' 
		                    ELSE rgd_inner.rgd_nama 
		                END
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NOT NULL THEN 
		                CASE 
		                    WHEN tpld2.tpld_status_penerimaan = '2' THEN
		                        CASE 
		                            WHEN tpld2.tpld_rhesus = '1' THEN rgd_inner2.rgd_nama || '(+)'  
		                            WHEN tpld2.tpld_rhesus = '2' THEN rgd_inner2.rgd_nama || '(-)' 
		                            ELSE rgd_inner2.rgd_nama 
		                        END
		                    ELSE
		                        CASE 
		                            WHEN tmcp2.tmcp_rhesus = '1' THEN rgd2.rgd_nama || '(+)'  
		                            WHEN tmcp2.tmcp_rhesus = '2' THEN rgd2.rgd_nama || '(-)' 
		                            ELSE rgd2.rgd_nama 
		                        END
		                END
		            ELSE '-'
		        END AS goldar_rhesus,
		        CASE 
		            WHEN dtkldu.dtkldu_isreject = '0' THEN 'Kirim'
		            WHEN dtkldu.dtkldu_isreject = '1' THEN 'Reject'
		            ELSE '-'
		        END AS text_is_reject,
		        CASE 
		            WHEN dtkldu.dtkldu_isperiksa = '1' THEN 'Sudah Diperiksa'
		            ELSE 'Belum Diperiksa'
		        END AS text_is_periksa
		    FROM det_tr_kirim_labu_darah_uptd dtkldu
		    LEFT JOIN trans_penerimaan_labu_darah tpld ON tpld.tpld_kode_labu = dtkldu.dtkldu_kode_labu
		    LEFT JOIN trans_penerimaan_labu_darah tpld2 ON tpld2.tpld_kode_labu = tpld.tpld_kode_labu_asal 
		    LEFT JOIN trans_med_check_pendonor tmcp ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
		        AND COALESCE(tmcp.tmcp_isbatal, '0') = '0'
		        AND COALESCE(tmcp.tmcp_status_diterima_labu, '0') = '1'
		    LEFT JOIN ref_jenis_darah rjd ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
		    LEFT JOIN ref_goldar rgd ON rgd.rgd_kode = tmcp.ref_goldar_rgd_kode
		    LEFT JOIN ref_goldar rgd_inner ON rgd_inner.rgd_kode = tpld.ref_goldar_rgd_kode
		    LEFT JOIN trans_med_check_pendonor tmcp2 ON tmcp2.tmcp_id = tpld2.trans_med_checkup_tmcp_id
		        AND COALESCE(tmcp2.tmcp_isbatal, '0') = '0'
		        AND COALESCE(tmcp2.tmcp_status_diterima_labu, '0') = '1'
		    LEFT JOIN mst_pendonor_darah mpd2 ON mpd2.mpd_no_kartu = tmcp2.mst_pend_drh_mpd_no_kartu
		    LEFT JOIN ref_goldar rgd2 ON rgd2.rgd_kode = mpd2.ref_goldar_rgd_kode
		    LEFT JOIN ref_goldar rgd_inner2 ON rgd_inner2.rgd_kode = tpld2.ref_goldar_rgd_kode
		    LEFT JOIN ref_alasan ra ON ra.rals_kode = dtkldu.ref_alasan_rals_kode
		    WHERE dtkldu_isbatal = '0' 
		      AND dtkldu.ref_lok_proses_uptd_rlpu_kode = '12'
		      $where
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}
	public function getPartialPenerimaanLabuDarah($param = array()){
		$where = "";
		if (!empty($param['kode_labu'])){
			$where .=" and tpld.tpld_kode_labu  = '" . $param['kode_labu'] . "' ";
		}
		if (!empty($param['KODE_LABU'])){
			$where .=" and tpld.tpld_kode_labu  = '" . $param['KODE_LABU'] . "' ";
		}
		if (!empty($param['kode_fisik'])){
			$where .=" and tpld.tpld_kode_fisik  = '" . $param['kode_fisik'] . "' ";
		}
		if (!empty($param['KODE_FISIK'])){
			$where .=" and tpld.tpld_kode_fisik  = '" . $param['KODE_FISIK'] . "' ";
		}
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT 
		        tpld.tpld_id,
		        tpld.tpld_kode_labu,
		        tpld.tpld_kode_fisik,
		        dtkldu.dtkldu_id,
		        dtkldu.dtkldu_status_penerimaan,

		        CASE 
		            WHEN dtkldu.ref_lok_proses_uptd_rlpu_kode = '12' 
		                AND dtkldu.dtkldu_isreject = '0' 
		                AND dtkldu.dtkldu_isperiksa = '1' 
		                AND dtkldu.dtkldu_isbatal = '0'
		                THEN 'SUDAH DIKIRIM'
		            WHEN dtkldu.ref_lok_proses_uptd_rlpu_kode = '12'  
		                AND dtkldu.dtkldu_isbatal = '0'
		                THEN 'SUDAH TERCATAT'
		            ELSE 'BELUM RELEASE' 
		        END AS status_product_release,

		        tpld.tpld_status_penerimaan AS status_penerimaan,
		        tpld2.tpld_durasi_aftap,

		        CASE 
		            WHEN tpld.tpld_kode_labu_asal IS NOT NULL THEN
		                CASE 
		                    WHEN tpld2.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN 
		                        TO_CHAR(tpld2.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI')
		                    WHEN tpld2.tpld_tgl_aftaf_drh_luar_rs IS NULL THEN 
		                        TO_CHAR(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI')
		                    ELSE ''
		                END
		            WHEN tpld.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN
		                TO_CHAR(tpld.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI')
		            ELSE 
		                TO_CHAR(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI')
		        END AS tgl_penerimaan,

		        TO_CHAR(COALESCE(tpld.tpld_tgl_olah, tpld.tpld_tgl_penerimaan), 'DD-MM-YYYY HH24:MI') AS tgl_olah_darah,
		        tpld.ref_jenis_darah_rjdrh_kode,

		        CASE 
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NULL THEN rgd.rgd_kode
		            WHEN tpld.tpld_status_penerimaan = '2' AND tpld.tpld_kode_labu_asal IS NULL THEN rgd_inner.rgd_kode
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NOT NULL THEN 
		                CASE 
		                    WHEN tpld2.tpld_status_penerimaan = '2' THEN rgd_inner2.rgd_kode
		                    ELSE rgd2.rgd_kode 
		                END
		            ELSE NULL
		        END AS goldar_kode,

		        CASE 
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NULL THEN tmcp.tmcp_rhesus
		            WHEN tpld.tpld_status_penerimaan = '2' AND tpld.tpld_kode_labu_asal IS NULL THEN tpld.tpld_rhesus
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NOT NULL THEN 
		                CASE 
		                    WHEN tpld2.tpld_status_penerimaan = '2' THEN tpld2.tpld_rhesus
		                    ELSE tmcp2.tmcp_rhesus 
		                END
		            ELSE NULL
		        END AS rhesus_kode,

		        rjd.rjdrh_nama,

		        CASE 
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NULL THEN 
		                CASE 
		                    WHEN tmcp.tmcp_rhesus = '1' THEN rgd.rgd_nama || '(+)'  
		                    WHEN tmcp.tmcp_rhesus = '2' THEN rgd.rgd_nama || '(-)'  
		                    ELSE rgd.rgd_nama 
		                END
		            WHEN tpld.tpld_status_penerimaan = '2' AND tpld.tpld_kode_labu_asal IS NULL THEN 
		                CASE 
		                    WHEN tpld.tpld_rhesus = '1' THEN rgd_inner.rgd_nama || '(+)'  
		                    WHEN tpld.tpld_rhesus = '2' THEN rgd_inner.rgd_nama || '(-)'  
		                    ELSE rgd_inner.rgd_nama 
		                END
		            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NOT NULL THEN 
		                CASE 
		                    WHEN tpld2.tpld_status_penerimaan = '2' THEN
		                        CASE 
		                            WHEN tpld2.tpld_rhesus = '1' THEN rgd_inner2.rgd_nama || '(+)'  
		                            WHEN tpld2.tpld_rhesus = '2' THEN rgd_inner2.rgd_nama || '(-)'  
		                            ELSE rgd_inner2.rgd_nama 
		                        END	
		                    ELSE
		                        CASE 
		                            WHEN tmcp2.tmcp_rhesus = '1' THEN rgd2.rgd_nama || '(+)'  
		                            WHEN tmcp2.tmcp_rhesus = '2' THEN rgd2.rgd_nama || '(-)'  
		                            ELSE rgd2.rgd_nama 
		                        END
		                END
		            ELSE '-' 
		        END AS goldar_rhesus

		    FROM trans_penerimaan_labu_darah tpld
		    LEFT JOIN det_tr_kirim_labu_darah_uptd dtkldu 
		        ON dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
		    LEFT JOIN trans_penerimaan_labu_darah tpld2 
		        ON tpld2.tpld_kode_labu = tpld.tpld_kode_labu_asal
		    LEFT JOIN trans_med_check_pendonor tmcp 
		        ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
		        AND COALESCE(tmcp.tmcp_isbatal, '0') = '0'
		        AND COALESCE(tmcp.tmcp_status_diterima_labu, '0') = '1'
		    LEFT JOIN ref_jenis_darah rjd 
		        ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
		    LEFT JOIN ref_goldar rgd 
		        ON rgd.rgd_kode = tmcp.ref_goldar_rgd_kode
		    LEFT JOIN ref_goldar rgd_inner 
		        ON rgd_inner.rgd_kode = tpld.ref_goldar_rgd_kode
		    LEFT JOIN trans_med_check_pendonor tmcp2 
		        ON tmcp2.tmcp_id = tpld2.trans_med_checkup_tmcp_id
		        AND COALESCE(tmcp2.tmcp_isbatal, '0') = '0'
		        AND COALESCE(tmcp2.tmcp_status_diterima_labu, '0') = '1'
		    LEFT JOIN mst_pendonor_darah mpd2 
		        ON mpd2.mpd_no_kartu = tmcp2.mst_pend_drh_mpd_no_kartu
		    LEFT JOIN ref_goldar rgd2 
		        ON rgd2.rgd_kode = mpd2.ref_goldar_rgd_kode
		    LEFT JOIN ref_goldar rgd_inner2 
		        ON rgd_inner2.rgd_kode = tpld2.ref_goldar_rgd_kode

		    WHERE tpld.tpld_is_batal = '0'
		    $where
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function saveKirimKomponenKeProdukRilis( $postdata )
	{
		$response = array(
			'success' => FALSE,
			'msg' => '',
			'id' => ''
		);

		if( !empty($postdata) )
		{

			$noRegisterPemeriksaan = !empty($postdata['inputNoRegister']) ? $postdata['inputNoRegister'] : '';
			$diKirimOleh =  !empty($postdata['inputKodePetugasPengiriman']) ? $postdata['inputKodePetugasPengiriman'] : '';
			$diCekOleh =  !empty($postdata['inputKodePetugasPengecek']) ? $postdata['inputKodePetugasPengecek'] : '';
			$dateTimePemeriksaan = !empty($postdata['inputDatetimePeriksa']) ? $postdata['inputDatetimePeriksa'] : '';
			$this->db->trans_begin();
			// save data ke trans kirim 

	 		$this->db->set('tkldu_is_kirim_labu', 1); 
			$this->db->set('tkldu_is_kirim_sample', 0); 

			$this->db->set('mst_pegawai_mpg_kode_kirim', $diKirimOleh); 
			$this->db->set('mst_pegawai_mpg_kode_cek', $diCekOleh); 
			$this->db->set('tkldu_isbatal', '0');
			$this->db->set('tkldu_isfinal', '0'); // Added to fix NOT NULL constraint
			$this->db->set('tkldu_lastupdate', 'CURRENT_TIMESTAMP', FALSE); 
			$this->db->set('tkldu_userupdate', $this->session->userdata('userid'));

			if (empty($postdata['inputIdTransaksi'])) {

			    // Get next sequence value from PostgreSQL
			    $TKLDU_ID = $this->db->query("SELECT nextval('sc_kirim_labu_darah') AS id")->row()->id;

			    // Generate custom code (assuming you have adapted this function)
			    $kode_pengiriman = $this->generateKodeRegistrasiPengiriman();

			    $this->db->set('tkldu_tgl_dokumen_kirim', 'CURRENT_TIMESTAMP', FALSE); 
			    $this->db->set('tkldu_no_dokumen_kirim', $kode_pengiriman); 
			    $this->db->set('tkldu_insertdate', 'CURRENT_TIMESTAMP', FALSE); 
			    $this->db->set('tkldu_userinsert', $this->session->userdata('userid')); 
			    $this->db->set('tkldu_id', $TKLDU_ID); 

			    $save_pengiriman = $this->db->insert('trans_kirim_labu_darah_uptd');

			} else {

			    $TKLDU_ID = $postdata['inputIdTransaksi'];
			    $this->db->where('tkldu_isbatal', '0');
			    $this->db->where('tkldu_id', $TKLDU_ID); 
			    $save_pengiriman = $this->db->update('trans_kirim_labu_darah_uptd');
			}


			if( !empty($postdata['indexItem']) )
			{
				foreach($postdata['indexItem'] as $value)
				{
					$noBarcode = !empty($postdata['noBarcode'][$value]) ? $postdata['noBarcode'][$value] : '';
					$kodekantong = !empty($postdata['noKantong'][$value]) ? $postdata['noKantong'][$value] : '';
					$statusReject = $postdata['statusReject'][$value]; // 0= Kirim, 1=reject
					$kodeKetReject = $postdata['ketReject'][$value];
					$periksaFisik = !empty($postdata['periksaFisik'][$value]) ? (($postdata['periksaFisik'][$value] === 'on')? '1' : '0') : '0';
					$isBatal = !empty($postdata['isBatal'][$value]) ? $postdata['isBatal'][$value] : ''; 
					$kodegoldar = !empty($postdata['kodegoldar'][$value]) ? $postdata['kodegoldar'][$value] : '';
					$koderhesus = !empty($postdata['koderhesus'][$value]) ? $postdata['koderhesus'][$value] : '';
					$kodekompDarah = !empty($postdata['kodekompDarah'][$value]) ? (string)$postdata['kodekompDarah'][$value] : '';
					// Get name of reason (REF_ALASAN)
					$ketReject = $this->db->query("
					    SELECT rals_nama AS nama 
					    FROM ref_alasan 
					    WHERE rals_kode = '" . $kodeKetReject . "'
					")->row()->nama;

					// Handle cancel status
					if ($isBatal === '1') {
					    $this->db->set('dtkldu_isbatal', 1);
					    $this->db->set('dtkldu_bataldate', 'CURRENT_TIMESTAMP', FALSE);
					    $this->db->set('dtkldu_userbatal', $this->session->userdata('userid'));
					} else {
					    $this->db->set('dtkldu_isbatal', '0');
					    $this->db->set('dtkldu_bataldate', NULL);
					    $this->db->set('dtkldu_userbatal', NULL);
					}

					$kode_lokasi_kirim_labu = "12";

					$this->db->set('tr_krm_labu_drh_uptd_tkldu_id', $TKLDU_ID);
					$this->db->set('ref_goldar_rgd_kode', $kodegoldar);
					$this->db->set('dtkldu_rhesus', $koderhesus);
					$this->db->set('ref_jenis_darah_rjdrh_kode', $kodekompDarah);
					$this->db->set('dtkldu_kode_labu', $noBarcode);
					$this->db->set('dtkldu_kode_fisik', $kodekantong);
					$this->db->set('dtkldu_isperiksa', $periksaFisik);
					$this->db->set('dtkldu_isreject', $statusReject);
					$this->db->set('dtkldu_ket_reject', $ketReject);
					$this->db->set('ref_alasan_rals_kode', $kodeKetReject);
					$this->db->set('ref_lok_proses_uptd_rlpu_kode', $kode_lokasi_kirim_labu);
					$this->db->set('dtkldu_lastupdate', 'CURRENT_TIMESTAMP', FALSE);
					$this->db->set('dtkldu_userupdate', $this->session->userdata('userid'));

					// INSERT or UPDATE logic
					if (empty($postdata['noKodeTransaksi'][$value])) {

					    // Validate status
					    if (
					        strtoupper($kodekantong) !== 'TIDAK VALID' &&
					        strtoupper($kodekantong) !== 'SUDAH DIKIRIM' &&
					        strtoupper($kodekantong) !== 'SUDAH TERCATAT' &&
					        strtoupper($kodekantong) !== 'SUDAH DIINPUT' &&
					        !empty($noBarcode)
					    ) {
					        // Get next sequence value in PostgreSQL
					        $DTKLDU_ID = $this->db->query("SELECT nextval('sc_det_kirim_labu_darah') AS id")->row()->id;

					        $this->db->set('dtkldu_status_penerimaan', 2);
					        $this->db->set('dtkldu_isbatal', 0); // Added to fix NOT NULL constraint
					        $this->db->set('dtkldu_insertdate', 'CURRENT_TIMESTAMP', FALSE);
					        $this->db->set('dtkldu_userinsert', $this->session->userdata('userid'));
					        $this->db->set('dtkldu_id', $DTKLDU_ID);

					        $this->db->insert('det_tr_kirim_labu_darah_uptd');
					    }

					} else {

					    $DTKLDU_ID = $postdata['noKodeTransaksi'][$value];

					    if ($isBatal === '1' && $periksaFisik == '0' &&(string)$statusReject !== '0' &&(string)$statusReject !== '1') {
					        $this->db->delete('det_tr_kirim_labu_darah_uptd', ['dtkldu_id' => $DTKLDU_ID]);
					    } else {
					        $this->db->where('dtkldu_id', $DTKLDU_ID);
					        $this->db->update('det_tr_kirim_labu_darah_uptd');
					    }
					}

				}
			}

			if( $save_pengiriman && $this->db->trans_status() === TRUE )
			{
				$this->db->trans_commit();
				$response = array(
					'success' => TRUE,
					"status" => 1,
					"msg" => "Berhasil simpan data",
					"id" => $TKLDU_ID
				);
			}
			else
			{
				$this->db->trans_rollback();
				$response = array(
					'success' => FALSE,
					"status" => 0,
					"msg" => "Gagal simpan data. Silahkan ulangi kembali",
					"id" => NULL
				);
			}
		}
		else
		{
			$response = array(
				'success' => FALSE,
				"status" => 0,
				"msg" => "Gagal simpan data. Invalid post data",
				"id" => NULL
			);
		}

		return $response;
	}
}