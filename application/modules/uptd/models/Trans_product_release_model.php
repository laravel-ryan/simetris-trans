<?php

/**
 * @author M Umar Al Hafidz
 * @since 23/03/2021
 */
class Trans_product_release_model extends MY_Model {
	public function __construct(){
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}

	public function getKetRelease(){
		$query = $this->db->query("
			 SELECT 
		        ra.rals_kode AS kode,
		        ra.rals_nama AS nama
		    FROM ref_alasan ra
		    WHERE ra.rals_rjtrans_kode = '" . JENIS_TRANSAKSI_PRODUCT_RELEASE . "'
		");
		
		return $query;
	}
	public function loadDataPendonor($param = array()) {
		$where = "";
		if (!empty($param['KODE_LABU'])) {
			$where .= " AND tpld.tpld_kode_labu = '" . $param['KODE_LABU'] . "' ";
		}

		if (!empty($param['KODE_FISIK'])) {
			$where .= " AND LOWER(tpld.tpld_kode_fisik) = LOWER('" . $param['KODE_FISIK'] . "') ";
		}
	
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
			    SELECT 
			        tpld.tpld_id AS kode_transaksi,
			        tpld.tpld_kode_labu AS kode_labu,
			        tpld.tpld_kode_fisik AS kode_fisik,
			        tmcp.mst_pend_drh_mpd_no_kartu AS no_kartu,
			        tpld.ref_jenis_darah_rjdrh_kode AS kode_jenis_darah,
			        tpld.tpld_status_penerimaan AS status_penerimaan,
			        tpld.tpld_status_labu AS status_labu,
			        tpld.tpld_durasi_aftap AS durasi_aftap,
			        tpld.ref_volume_labu_drh_rvlb_kd AS kode_volume,
			        rvld.rvlb_nama AS nama_volume,
			        tpld.tpld_volume_lain AS volume_lain,
			        tpld.ref_volume_labu_drh_rvlb_kd AS volume_labu_darah,
			        mpd.mpd_nama_pendonor AS nama_pendonor,
			        mpd.mpd_catatan AS catatan_pendonor,
			        tmcp.tmcp_donasi_ke AS donasi_ke,
			        mpd.mpd_status_wni AS status_wni,
			        CASE WHEN tpld.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL 
			            THEN 'di luar rs' 
			            ELSE 'di dalam rs' 
			        END AS lokasi_donor,

			        CASE 
			            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NOT NULL THEN 
			                CASE WHEN tpld2.tr_pnrm_drh_lrs_tpdlrs_id IS NOT NULL 
			                    THEN tpdlrs2.tpdlrs_nama_instansi
			                    ELSE mkdd2.mkdd_nama 
			                END 
			            WHEN tpld.tpld_status_penerimaan = '2' THEN 
			                tpdlrs.tpdlrs_nama_instansi
			            ELSE 
			                mkdd.mkdd_nama 
			        END AS lokasi_donor_darah,

			        CASE 
			            WHEN upper(mpd.mpd_gender) = 'l' THEN 'laki-laki'
			            WHEN upper(mpd.mpd_gender) = 'p' THEN 'perempuan'
			            ELSE 'belum diketahui'
			        END AS jenis_kelamin,

			        COALESCE(tmcp.tmcp_bb, '0') AS berat_badan,
			        COALESCE(tmcp.tmcp_tb, '0') AS tinggi_badan,
			        tmcp.tmcp_hb AS hb,
			        tmcp.tmcp_tekanan_darah_atas AS sistole,
			        tmcp.tmcp_tekanan_darah_bawah AS diastole,

			        CASE 
			            WHEN upper(tmcp.tmcp_is_luar_rs) = '0' THEN 'internal rumah sakit'
			            WHEN upper(tmcp.tmcp_is_luar_rs) = '1' THEN 'eksternal'
			            ELSE 'belum diketahui'
			        END AS is_luar_rs,

			        CASE 
			            WHEN upper(tmcp.tmcp_jenis_donor) = '1' THEN 'sukarela'
			            WHEN upper(tmcp.tmcp_jenis_donor) = '2' THEN 'pengganti'
			            ELSE 'belum diketahui'
			        END AS jenis_donor,

			        upper(tmcp.tmcp_norm) AS norm,
			        upper(tmcp.tmcp_nama_pasien) AS nama_pasien,
			        upper(tmcp.tmcp_nama_rs) AS nama_rs,
			        to_char(mpd.mpd_tgl_lhr, 'DD-MM-YYYY') AS tgl_lahir,

			        CASE 
			            WHEN extract(year from age(current_date, mpd.mpd_tgl_lhr)) <> 0 THEN
			                extract(year from age(current_date, mpd.mpd_tgl_lhr)) || ' th ' ||
			                extract(month from age(current_date, mpd.mpd_tgl_lhr)) || ' bl ' ||
			                extract(day from age(current_date, mpd.mpd_tgl_lhr)) || ' hari'
			            WHEN extract(month from age(current_date, mpd.mpd_tgl_lhr)) <> 0 THEN
			                extract(month from age(current_date, mpd.mpd_tgl_lhr)) || ' bl ' ||
			                extract(day from age(current_date, mpd.mpd_tgl_lhr)) || ' hari'
			            ELSE 
			                extract(day from age(current_date, mpd.mpd_tgl_lhr)) || ' hari'
			        END AS umur,

			        tmcp.tmcp_status_apheresis AS is_apheresis,

			        CASE 
			            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NULL THEN 
			                CASE WHEN tmcp.tmcp_rhesus='1' THEN rgd.rgd_nama||'(+)'  
			                     WHEN tmcp.tmcp_rhesus='2' THEN rgd.rgd_nama||'(-)' 
			                     ELSE rgd.rgd_nama END
			            WHEN tpld.tpld_status_penerimaan = '2' AND tpld.tpld_kode_labu_asal IS NULL THEN 
			                CASE WHEN tpld.tpld_rhesus='1' THEN rgd_inner.rgd_nama||'(+)'  
			                     WHEN tpld.tpld_rhesus='2' THEN rgd_inner.rgd_nama||'(-)' 
			                     ELSE rgd_inner.rgd_nama END
			            WHEN tpld.tpld_status_penerimaan = '1' AND tpld.tpld_kode_labu_asal IS NOT NULL THEN 
			                CASE WHEN tpld2.tpld_status_penerimaan = '2' THEN
			                    CASE WHEN tpld2.tpld_rhesus='1' THEN rgd_inner2.rgd_nama||'(+)'  
			                         WHEN tpld2.tpld_rhesus='2' THEN rgd_inner2.rgd_nama||'(-)' 
			                         ELSE rgd_inner2.rgd_nama END	
			                ELSE
			                    CASE WHEN tmcp2.tmcp_rhesus='1' THEN rgd2.rgd_nama||'(+)'  
			                         WHEN tmcp2.tmcp_rhesus='2' THEN rgd2.rgd_nama||'(-)' 
			                         ELSE rgd2.rgd_nama END
			                END
			            ELSE '-'
			        END AS golongan_darah,

			        mpd.mpd_notelp AS no_telp,
			        rjku.rjku_nama AS jenis_kantong,
			        mkld.mkld_nama_barang AS merk_kantong,
			        dmkld.dmkld_no_lot AS no_lot_kantong,
			        to_char(dmkld.dmkld_tgl_ed, 'DD-MM-YYYY') AS tgl_ed_kantong,
			        rald.rald_nama AS nama_antikoagulan,
			        mkld.mkld_berat_komp_sel_drh_merah AS berat_kantong_drh_merah,
			        mkld.mkld_berat_komp_trombosit AS berat_kantong_trombosit,
			        mkld.mkld_berat_komp_plasma AS berat_kantong_plasma

			    FROM trans_penerimaan_labu_darah tpld
				LEFT JOIN trans_penerimaan_labu_darah tpld_utama ON tpld_utama.tpld_kode_labu = tpld.tpld_kode_labu_asal
			    -- LEFT JOIN det_mst_kantong_labu_darah dmkld ON dmkld.dmkld_kode = tpld.det_mst_kant_labu_drh_dmkld_kd
				LEFT JOIN det_mst_kantong_labu_darah dmkld ON dmkld.dmkld_kode = coalesce(tpld_utama.det_mst_kant_labu_drh_dmkld_kd,tpld.det_mst_kant_labu_drh_dmkld_kd)
			    LEFT JOIN mst_kantong_labu_darah mkld ON mkld.mkld_kode = dmkld.mst_kant_labu_darah_mkld_kd
			    LEFT JOIN ref_antikogulan_labu_darah rald ON rald.rald_kode = mkld.ref_antikog_labu_darah_rald_kd
			    LEFT JOIN trans_penerimaan_darah_luar_rs tpdlrs ON tpdlrs.tpdlrs_id = tpld.tr_pnrm_drh_lrs_tpdlrs_id
			    LEFT JOIN trans_med_check_pendonor tmcp ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
			        AND COALESCE(tmcp.tmcp_isbatal, '0') = '0'
			        AND COALESCE(tmcp.tmcp_status_diterima_labu, '0') = '1'
			    LEFT JOIN mst_kelompok_donor_darah mkdd ON mkdd.mkdd_kode = tmcp.mst_kel_donor_drh_mkdd_kd
			    LEFT JOIN mst_pendonor_darah mpd ON mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
			    LEFT JOIN ref_volume_labu_darah rvld ON rvld.rvlb_kode = tpld.ref_volume_labu_drh_rvlb_kd
			    LEFT JOIN ref_goldar rgd ON rgd.rgd_kode = mpd.ref_goldar_rgd_kode
			    LEFT JOIN ref_goldar rgd_inner ON rgd_inner.rgd_kode = tpld.ref_goldar_rgd_kode
			    LEFT JOIN ref_jenis_kantong_uptd rjku ON rjku.rjku_kode = tpld.ref_jns_kant_uptd_rjku_kode

			    LEFT JOIN trans_penerimaan_labu_darah tpld2 ON tpld2.tpld_kode_labu = tpld.tpld_kode_labu_asal 
			    LEFT JOIN trans_penerimaan_darah_luar_rs tpdlrs2 ON tpdlrs2.tpdlrs_id = tpld2.tr_pnrm_drh_lrs_tpdlrs_id 
			    LEFT JOIN trans_med_check_pendonor tmcp2 ON tmcp2.tmcp_id = tpld2.trans_med_checkup_tmcp_id
			        AND COALESCE(tmcp2.tmcp_isbatal, '0') = '0'
			        AND COALESCE(tmcp2.tmcp_status_diterima_labu, '0') = '1'
			    LEFT JOIN mst_kelompok_donor_darah mkdd2 ON mkdd2.mkdd_kode = tmcp2.mst_kel_donor_drh_mkdd_kd
			    LEFT JOIN mst_pendonor_darah mpd2 ON mpd2.mpd_no_kartu = tmcp2.mst_pend_drh_mpd_no_kartu
			    LEFT JOIN ref_goldar rgd2 ON rgd2.rgd_kode = mpd2.ref_goldar_rgd_kode
			    LEFT JOIN ref_goldar rgd_inner2 ON rgd_inner2.rgd_kode = tpld2.ref_goldar_rgd_kode

			    WHERE COALESCE(tpld.tpld_is_batal, '0') = '0'
			        -- AND tpld.tpld_kode_labu_asal IS NULL
			        $where
			    ORDER BY tpld.tpld_id DESC
			");

		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}
	public function getKesSampleSkrinning($param = array()){
		$where = "";
		if (!empty($param['KODE_LABU'])){
			$where .=" AND  dtksu.dtksu_kode_sample  = '" . $param['KODE_LABU'] . "'  ";
		}
		if (!empty($param['KODE_FISIK'])){
			$where .=" AND tpld.tpld_kode_fisik  = '" . $param['KODE_FISIK'] . "'  ";
		}
		
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT 
		        dtksu.dtksu_kode_sample, 
		        tpld.tpld_kode_fisik,
		        CASE
		            WHEN dtksu.dtksu_ket_sample_terima = '1' THEN 'edta'
		            WHEN dtksu.dtksu_ket_sample_terima = '2' THEN 'selang kantong'
		            ELSE ''
		        END AS kesimpulan
		    FROM det_tr_kirim_sample_uptd dtksu
		    LEFT JOIN trans_kirim_labu_darah_uptd tkldu 
		        ON tkldu.tkldu_id = dtksu.tr_krm_labu_drh_uptd_tkldu_id
		    LEFT JOIN trans_terima_labu_darah_uptd ttldu 
		        ON ttldu.ttldu_id = dtksu.tr_trm_labu_drh_uptd_ttldu_id
		        AND COALESCE(ttldu.ttldu_isbatal, '0') = '0'
		        AND ttldu.ttldu_jenis_terima = '2'
		    LEFT JOIN trans_penerimaan_labu_darah tpld 
		        ON tpld.tpld_kode_labu = dtksu.dtksu_kode_sample
		    WHERE dtksu.dtksu_isbatal = '0'
		        AND dtksu.dtksu_ket_sample_terima IS NOT NULL
		        $where
		");

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return FALSE;
		}
	}
	public function getDetailCetakLabelDarah($param = array()){
		$where = "";
		if (!empty($param['KODE_LABU'])){
			$where .=" WHERE tpld.tpld_kode_labu = '" . $param['KODE_LABU'] . "'  ";
		}
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT 
		        tpld.tpld_kode_labu AS kode_labu,
		        tpld.tpld_kode_fisik AS kode_fisik,
		        rjd.rjdrh_nama AS jenis_darah_nama,
		        tpld.tpld_status_penerimaan AS status_penerimaan,
		        CASE 
		            WHEN tpld.tpld_kode_labu_asal IS NOT NULL THEN
		                CASE 
		                    WHEN tpld2.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN 
		                        to_char(tpld2.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI:SS')
		                    WHEN tpld2.tpld_tgl_aftaf_drh_luar_rs IS NULL THEN 
		                        to_char(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI:SS')
		                    ELSE ''
		                END
		            WHEN tpld.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN 
		                to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI:SS')
		            ELSE 
		                to_char(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI:SS')
		        END AS tgl_penerimaan,

		        to_char(tpld.tpld_tgl_olah, 'DD-MM-YYYY HH24:MI:SS') AS tgl_olah_darah,

		        CASE 
		            WHEN tpld.tpld_kode_labu_asal IS NOT NULL THEN 
		                to_char(
		                    CASE
		                        WHEN rjd.rjdrh_kriteria_tgl_ed = '1' AND tpld2.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN
		                            CASE
		                                WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld2.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed * interval '1 hour')
		                                WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld2.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed * interval '1 day')
		                                WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld2.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed * interval '1 month')
		                            END
		                        WHEN rjd.rjdrh_kriteria_tgl_ed = '1' AND tpld2.tpld_tgl_aftaf_drh_luar_rs IS NULL THEN
		                            CASE
		                                WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed * interval '1 hour')
		                                WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed * interval '1 day')
		                                WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed * interval '1 month')
		                            END
		                        WHEN rjd.rjdrh_kriteria_tgl_ed = '2' THEN
		                            CASE
		                                WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed * interval '1 hour')
		                                WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed * interval '1 day')
		                                WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed * interval '1 month')
		                            END
		                    END, 
		                'DD-MM-YYYY HH24:MI:SS')
		            ELSE 
		                to_char(
		                    CASE
		                        WHEN rjd.rjdrh_kriteria_tgl_ed = '1' AND tpld.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN
		                            CASE
		                                WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed * interval '1 hour')
		                                WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed * interval '1 day')
		                                WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld.tpld_tgl_aftaf_drh_luar_rs + (rjd.rjdrh_masa_ed * interval '1 month')
		                            END
		                        WHEN rjd.rjdrh_kriteria_tgl_ed = '1' AND tpld.tpld_tgl_aftaf_drh_luar_rs IS NULL THEN
		                            CASE
		                                WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed * interval '1 hour')
		                                WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed * interval '1 day')
		                                WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld.tpld_tgl_penerimaan + (rjd.rjdrh_masa_ed * interval '1 month')
		                            END
		                        WHEN rjd.rjdrh_kriteria_tgl_ed = '2' THEN
		                            CASE
		                                WHEN rjd.rjdrh_jenis_waktu = '1' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed * interval '1 hour')
		                                WHEN rjd.rjdrh_jenis_waktu = '2' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed * interval '1 day')
		                                WHEN rjd.rjdrh_jenis_waktu = '3' THEN tpld.tpld_tgl_olah + (rjd.rjdrh_masa_ed * interval '1 month')
		                            END
		                    END,
		                'DD-MM-YYYY HH24:MI:SS')
		        END AS tgl_kadaluarsa,

		        to_char(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI:SS') AS tgl_penerimaan_old,
		        to_char(tpld.tpld_tgl_olah, 'DD-MM-YYYY HH24:MI:SS') AS tgl_olah_darah_old,
		        dtkldu.dtkldu_volume_verif AS vol_release,

		        CASE 
		            WHEN dtkldu.dtkldu_jenis_release = '1' THEN 'released'
		            WHEN dtkldu.dtkldu_jenis_release = '2' THEN 'hold'
		            WHEN dtkldu.dtkldu_jenis_release = '3' THEN 'rejected'
		            ELSE '-'
		        END AS jenis_release,

		        CASE WHEN tpld.tpld_is_for_fractionation = '1' THEN 'for fractionation' ELSE '' END AS fractionation,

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
		        rjd.rjdrh_label_suhu AS suhu_simpan

		    FROM trans_penerimaan_labu_darah tpld
		    LEFT JOIN trans_penerimaan_labu_darah tpld2 ON tpld2.tpld_kode_labu = tpld.tpld_kode_labu_asal
		    LEFT JOIN det_tr_kirim_labu_darah_uptd dtkldu 
		        ON dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu 
		        AND dtkldu_isbatal = '0' 
		        AND dtkldu.dtkldu_isreject = '0' 
		        AND dtkldu.dtkldu_isperiksa = '1' 
		        AND dtkldu.ref_lok_proses_uptd_rlpu_kode = '12'
		    LEFT JOIN ref_jenis_darah rjd ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
		    LEFT JOIN trans_med_check_pendonor tmcp ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
		        AND coalesce(tmcp.tmcp_isbatal, '0') = '0'
		        AND coalesce(tmcp.tmcp_status_diterima_labu, '0') = '1'
		    LEFT JOIN mst_pendonor_darah mpd ON mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
		    LEFT JOIN ref_goldar rgd ON rgd.rgd_kode = mpd.ref_goldar_rgd_kode
		    LEFT JOIN ref_goldar rgd_inner ON rgd_inner.rgd_kode = tpld.ref_goldar_rgd_kode
		    LEFT JOIN trans_med_check_pendonor tmcp2 ON tmcp2.tmcp_id = tpld2.trans_med_checkup_tmcp_id
		        AND coalesce(tmcp2.tmcp_isbatal, '0') = '0'
		        AND coalesce(tmcp2.tmcp_status_diterima_labu, '0') = '1'
		    LEFT JOIN mst_pendonor_darah mpd2 ON mpd2.mpd_no_kartu = tmcp2.mst_pend_drh_mpd_no_kartu
		    LEFT JOIN ref_goldar rgd2 ON rgd2.rgd_kode = mpd2.ref_goldar_rgd_kode
		    LEFT JOIN ref_goldar rgd_inner2 ON rgd_inner2.rgd_kode = tpld2.ref_goldar_rgd_kode
		    $where
		");

		if ($query->num_rows() > 0) {
			return $query->row_array();
		} else {
			return FALSE;
		}
	}
	public function getDetKirimLabuDarah($param = array()){
		$where = "";
		if (!empty($param['barcodeKantongDarah'])){
			$where .=" AND dtkldu.dtkldu_kode_labu  = '" . $param['barcodeKantongDarah'] . "'  ";
		}
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT DISTINCT
		        dtkldu.dtkldu_id,
		        dtkldu.dtkldu_kode_labu,
		        dtkldu.dtkldu_volume_verif,
		        dtkldu.dtkldu_jenis_release,
		        CASE
		            WHEN dtkldu.dtkldu_jenis_release = '1' THEN 'released'
		            WHEN dtkldu.dtkldu_jenis_release = '2' THEN 'hold'
		            WHEN dtkldu.dtkldu_jenis_release = '3' THEN 'rejected'
		            ELSE '-'
		        END AS jenis_release
		    FROM det_tr_kirim_labu_darah_uptd dtkldu
		    WHERE 
		        dtkldu.dtkldu_isbatal = '0'
		        AND dtkldu.dtkldu_isreject = '0'
		        AND dtkldu.dtkldu_isperiksa = '1'
		        AND dtkldu.ref_lok_proses_uptd_rlpu_kode = '12'
		        {$where}
		");

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return FALSE;
		}
	}
	public function getPengirimanKomponenDarahDetail($param = array()){
		$where = "";
		if (!empty($param['KODE_LABU'])){
			$where .=" AND dtkldu.dtkldu_kode_labu  = '" . $param['KODE_LABU'] . "'  ";
		}
		if (!empty($param['KODE_FISIK'])){
			$where .=" AND dtkldu.dtkldu_kode_fisik  = '" . $param['KODE_FISIK'] . "'  ";
		}
		if (!empty($param['KUMPULAN_KODE_LABU'])){
			$where .=" AND dtkldu.dtkldu_kode_labu  IN (" . $param['KUMPULAN_KODE_LABU'] . ")  ";
		}
		if (!empty($param['inputTglAwal']) && !empty($param['inputTglAkhir'])) {
			$where .= " AND (tpld.tpld_tgl_status_release::date  BETWEEN '" . dateReverse($param['inputTglAwal']) . "'::date  AND '" . dateReverse($param['inputTglAkhir']) . "'::date)";

		}
		if (!empty($param['status'])){
			if ($param['status'] !== '0'){
				$where .=" AND dtkldu.dtkldu_jenis_release  = '" . $param['status'] . "'";
			}
			
		}
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT DISTINCT
		        dtkldu.dtkldu_id,
		        dtkldu.dtkldu_isreject,
		        dtkldu.dtkldu_isperiksa,
		        dtkldu.dtkldu_ket_reject,
		        dtkldu.dtkldu_kode_labu,
		        dtkldu.dtkldu_insertdate,
		        dtkldu.dtkldu_volume_verif,
		        dtkldu.dtkldu_is_periksa_fisik,
		        dtkldu.dtkldu_jenis_release,
		        CASE
		            WHEN dtkldu.dtkldu_jenis_release = '1' THEN 'Released'
		            WHEN dtkldu.dtkldu_jenis_release = '2' THEN 'Hold'
		            WHEN dtkldu.dtkldu_jenis_release = '3' THEN 'Rejected'
		            ELSE 'Belum Ditentukan'
		        END AS jenis_release,
		        dtkldu.dtkldu_ket_release,
		        dtkldu.ref_alasan_rals_kode_release,
		        dtkldu.dtkldu_user_release,
		        dtkldu.dtkldu_user_cek,
		        dtkldu.dtkldu_user_mutu,
		        dtkldu.dtkldu_user_dokter,
		        dtkldu.mst_pegawai_mpg_kode_dkt,
		        dtkldu.dtkldu_isverif,
		        tpld.tpld_kode_fisik,
		        tpld.tpld_is_for_fractionation AS is_for_fractionation,
		        tpld2.tpld_durasi_aftap,
		        CASE 
		            WHEN tpld.tpld_kode_labu_asal IS NOT NULL THEN
		                CASE 
		                    WHEN tpld3.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN
		                        to_char(tpld3.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI')
		                    WHEN tpld3.tpld_tgl_aftaf_drh_luar_rs IS NULL THEN
		                        to_char(tpld3.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI')
		                    ELSE ''
		                END
		            WHEN tpld.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN
		                to_char(tpld.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI')
		            ELSE 
		                to_char(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI')
		        END AS tgl_penerimaan,
		        to_char(tpld.tpld_tgl_olah, 'DD-MM-YYYY HH24:MI') AS tgl_olah_darah,
		        to_char(tpld.tpld_tgl_status_release, 'DD-MM-YYYY HH24:MI') AS tgl_release,
		        to_char(tpld.tpld_tgl_status_release, 'DD-MM-YYYY') AS tgl_status_release,
		        to_char(tpld.tpld_tgl_status_release, 'HH24:MI') AS jam_status_release,
		        rjd.rjdrh_nama,
		        rjd.rjdrh_berat_jenis AS berat_jenis_darah,
		        rjd.rjdrh_jenis AS jenis_komp_berat_kantong,
		        CASE 
		            WHEN rjd.rjdrh_jenis = '1' THEN mkld.mkld_berat_komp_sel_drh_merah
		            WHEN rjd.rjdrh_jenis = '2' THEN mkld.mkld_berat_komp_trombosit
		            WHEN rjd.rjdrh_jenis = '3' THEN mkld.mkld_berat_komp_plasma
		            ELSE NULL 
		        END AS berat_kantong,
		        tpld.ref_jenis_darah_rjdrh_kode AS kode_jenis_darah,
		        tpld.det_mst_kant_labu_drh_dmkld_kd AS kode_kantong_labu_drh,
		        rvld.rvlb_nama,
		        rg.rgd_nama || 
		            CASE WHEN tmcp.tmcp_rhesus = '1' THEN '(+)' ELSE '(-)' END AS goldar_rhesus,
		        CASE
		            WHEN dtkldu.dtkldu_isreject = '0' THEN 'Kirim'
		            WHEN dtkldu.dtkldu_isreject = '1' THEN 'Reject'
		            ELSE '-'
		        END AS text_is_reject,
		        CASE
		            WHEN dtkldu.dtkldu_isperiksa = '1' THEN 'Sudah Diperiksa'
		            ELSE 'Belum Diperiksa'
		        END AS text_is_periksa,
		        trim(concat_ws(' ',
		            mp1.mpg_gelar_depan,
		            mp1.mpg_nama,
		            mp1.mpg_gelar_belakang
		        )) AS pegawai_release,
		        trim(concat_ws(' ',
		            mp2.mpg_gelar_depan,
		            mp2.mpg_nama,
		            mp2.mpg_gelar_belakang
		        )) AS pegawai_cek,
		        trim(concat_ws(' ',
		            mp3.mpg_gelar_depan,
		            mp3.mpg_nama,
		            mp3.mpg_gelar_belakang
		        )) AS pegawai_dokter_pj
		    FROM det_tr_kirim_labu_darah_uptd dtkldu
		    LEFT JOIN trans_penerimaan_labu_darah tpld ON tpld.tpld_kode_labu = dtkldu.dtkldu_kode_labu
		    LEFT JOIN det_mst_kantong_labu_darah dmkld ON dmkld.dmkld_kode = tpld.det_mst_kant_labu_drh_dmkld_kd
		    LEFT JOIN mst_kantong_labu_darah mkld ON mkld.mkld_kode = dmkld.mst_kant_labu_darah_mkld_kd AND mkld.mkld_is_aktif = '1'
		    LEFT JOIN (
		        SELECT tpl.tpld_kode_fisik, tpl.tpld_durasi_aftap
		        FROM (
		            SELECT tpld.tpld_kode_fisik, tpld.tpld_durasi_aftap,
		                   ROW_NUMBER() OVER (PARTITION BY tpld.tpld_kode_fisik ORDER BY tpld.tpld_durasi_aftap DESC) AS rn
		            FROM trans_penerimaan_labu_darah tpld
		            WHERE tpld.tpld_durasi_aftap IS NOT NULL
		        ) AS tpl
		        WHERE tpl.rn = 1
		    ) tpld2 ON tpld.tpld_kode_fisik = tpld2.tpld_kode_fisik
		    LEFT JOIN trans_penerimaan_labu_darah tpld3 ON tpld3.tpld_kode_labu = tpld.tpld_kode_labu_asal
		    LEFT JOIN ref_volume_labu_darah rvld ON rvld.rvlb_kode = dtkldu.ref_volume_labu_drh_rvlb_kd
		    LEFT JOIN trans_med_check_pendonor tmcp ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
		        AND COALESCE(tmcp.tmcp_isbatal, '0') = '0'
		        AND COALESCE(tmcp.tmcp_status_diterima_labu, '0') = '1'
		    LEFT JOIN ref_jenis_darah rjd ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
		    LEFT JOIN ref_goldar rg ON rg.rgd_kode = tmcp.ref_goldar_rgd_kode
		    LEFT JOIN mst_pegawai mp1 ON mp1.mpg_kode = CAST(dtkldu.dtkldu_user_release AS TEXT)
		    LEFT JOIN mst_pegawai mp2 ON mp2.mpg_kode = CAST(dtkldu.dtkldu_user_cek AS TEXT)
		    LEFT JOIN mst_pegawai mp3 ON mp3.mpg_kode = CAST(dtkldu.dtkldu_user_dokter AS TEXT)
		    LEFT JOIN ref_alasan ra ON ra.rals_kode = dtkldu.ref_alasan_rals_kode_release
		    WHERE 
		        dtkldu.dtkldu_isbatal = '0'
		        AND dtkldu.dtkldu_isreject = '0'
		        AND dtkldu.dtkldu_isperiksa = '1'
		        AND dtkldu.ref_lok_proses_uptd_rlpu_kode = '12'
		        {$where}
		");

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return FALSE;
		}
	}
	//SAVE DATA (Update)
	public function saveData($data = array()) {
		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'id' => ''
		);
		$this->db->trans_begin();
		foreach ($data['indexItem'] as $value) {
			$id = $data['idTransaksi'][$value];
			if (!empty($id)){
				$periksaFisik = !empty($data['periksaFisik'][$value]) ? (($data['periksaFisik'][$value] === 'on')? '1' : '0') : '0';
				$forFractionation = !empty($data['forFractionation'][$value]) ? (($data['forFractionation'][$value] === 'on')? '1' : '0') : '0';
				$noBarcode = !empty($data['noBarcode'][$value]) ? $data['noBarcode'][$value] : '';
				$noKantong = !empty($data['noKantong'][$value]) ? $data['noKantong'][$value] : '';
				$vol = !empty($data['vol'][$value]) ? $data['vol'][$value] : NULL;
				$kodeKet = $data['slctket'][$value];
				$statusRelease = !empty($data['status'][$value]) ? $data['status'][$value] : '';
				$petugasRelease = !empty($data['petugasRelease']) ? $data['petugasRelease'] : NULL;
				$petugasPengecek = !empty($data['petugasPengecek']) ? $data['petugasPengecek'] : NULL;
				$petugasMutu = !empty($data['petugasMutu']) ? $data['petugasMutu'] : NULL;
				$dokterPJ = !empty($data['DokterPJ']) ? $data['DokterPJ'] : NULL;
				$isVerif = $data['verif'];
				$queryKet = $this->db->query("SELECT ra.rals_nama as nama FROM ref_alasan ra WHERE ra.rals_kode = '" . $kodeKet . "'");
				$ket = ($queryKet->num_rows() > 0) ? $queryKet->row()->nama : '';
				$this->db->set('dtkldu_volume_verif', $vol);
				$this->db->set('dtkldu_is_periksa_fisik', $periksaFisik);
				$this->db->set('dtkldu_jenis_release', $statusRelease);
				$this->db->set('ref_alasan_rals_kode_release', $kodeKet);
				$this->db->set('dtkldu_ket_release', $ket);
				$this->db->set('dtkldu_user_release', $petugasRelease);
				$this->db->set('dtkldu_user_cek', $petugasPengecek);
				$this->db->set('dtkldu_user_mutu', $petugasMutu);
				$this->db->set('dtkldu_user_dokter', $dokterPJ);
				$this->db->set('dtkldu_isverif', $isVerif);
				if(!empty($statusRelease)){
					$this->db->set('dtkldu_lastupdate', 'NOW()',FALSE);
					$this->db->set('dtkldu_userupdate', $this->session->userdata('userid'));
				}	
				$this->db->where('dtkldu_id', $id);
				$saveData = $this->db->update('det_tr_kirim_labu_darah_uptd');	
				if($saveData){
					//1 Release, 2 Hold, 3 reject
					// convert to 1=diterima, 2=reject, 3=hold, 4=release
					$kodeStatusRelease = '';
					if ($statusRelease=== '1'){
						$kodeStatusRelease = '4';
					}else if($statusRelease=== '2'){
						$kodeStatusRelease = '3'; 
					}else if($statusRelease=== '3'){
						$kodeStatusRelease = '2'; 
					}else {
						$kodeStatusRelease = '1';
					}	

					if ($kodeStatusRelease === '1'){
						$this->db->set('tpld_tgl_status_release', null);
					}else{
						$this->db->set('tpld_tgl_status_release', 'NOW()',FALSE);
					}			
					$this->db->set('tpld_is_for_fractionation', $forFractionation);

					$this->db->set('tpld_status_release', $kodeStatusRelease);
					$this->db->where('tpld_kode_labu', $noBarcode);
					$this->db->update('trans_penerimaan_labu_darah');
				}
			}	
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['sukses'] = FALSE;
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;
	}

	// laporan product release, edit parameter tanggal & compare tanggal tidak pakai to_char
	public function getLaporanPengiriman($param = array()){
		$where = "";
		if (!empty($param['KODE_LABU'])){
			$where .=" AND dtkldu.dtkldu_kode_labu  = '" . $param['KODE_LABU'] . "'  ";
		}
		if (!empty($param['KODE_FISIK'])){
			$where .=" AND dtkldu.dtkldu_kode_fisik  = '" . $param['KODE_FISIK'] . "'  ";
		}
		if (!empty($param['KUMPULAN_KODE_LABU'])){
			$where .=" AND dtkldu.dtkldu_kode_labu  IN (" . $param['KUMPULAN_KODE_LABU'] . ")  ";
		}
		if (!empty($param['inputTglAwal']) && !empty($param['inputTglAkhir'])) {
			// $where .= "  AND (TO_CHAR(TPLD.TPLD_TGL_STATUS_RELEASE, 'YYYY-MM-DD') BETWEEN '" . dateReverse($param['inputTglAwal']) . "' AND '" . dateReverse($param['inputTglAkhir']) . "') ";
			$where .= "AND tpld.tpld_tgl_status_release BETWEEN to_timestamp('" . $param['inputTglAwal'] . "', 'DD-MM-YYYY HH24:MI') AND to_timestamp('" . $param['inputTglAkhir'] . "', 'DD-MM-YYYY HH24:MI')";

		}
		if (!empty($param['status'])){
			if ($param['status'] !== '0'){
				$where .=" AND dtkldu.dtkldu_jenis_release  = '" . $param['status'] . "'";
			}
			
		}
		if (!empty($param['jenisKomponen'])){
			$where .=" AND tpld.ref_jenis_darah_rjdrh_kode  = '" . $param['jenisKomponen'] . "'";
			
		}
		if (!empty($param['isfractionation'])){
			if($param['isfractionation'] === '1'){
				$where .=" AND tpld.tpld_is_for_fractionation  = '" . $param['isfractionation'] . "'";
			}else{
				$where .=" AND tpld.tpld_is_for_fractionation  = '0'";
			}
			
			
		}
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT DISTINCT
		        dtkldu.dtkldu_id,
		        dtkldu.dtkldu_isreject,
		        dtkldu.dtkldu_isperiksa,
		        dtkldu.dtkldu_ket_reject,
		        dtkldu.dtkldu_kode_labu,
		        dtkldu.dtkldu_insertdate,
		        dtkldu.dtkldu_volume_verif,
		        dtkldu.dtkldu_is_periksa_fisik,
		        dtkldu.dtkldu_jenis_release,
		        CASE
		            WHEN dtkldu.dtkldu_jenis_release = '1' THEN 'Released'
		            WHEN dtkldu.dtkldu_jenis_release = '2' THEN 'Hold'
		            WHEN dtkldu.dtkldu_jenis_release = '3' THEN 'Rejected'
		            ELSE 'Belum Ditentukan'
		        END AS jenis_release,
		        dtkldu.dtkldu_ket_release,
		        dtkldu.dtkldu_user_release,
		        dtkldu.dtkldu_user_cek,
		        dtkldu.dtkldu_user_mutu,
		        dtkldu.dtkldu_user_dokter,
		        dtkldu.mst_pegawai_mpg_kode_dkt,
		        dtkldu.dtkldu_isverif,
		        tpld.tpld_kode_fisik,
		        tpld2.tpld_durasi_aftap,
		        CASE
		            WHEN tpld.tpld_kode_labu_asal IS NOT NULL THEN
		                CASE
		                    WHEN tpld3.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN
		                        TO_CHAR(tpld3.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI')
		                    WHEN tpld3.tpld_tgl_aftaf_drh_luar_rs IS NULL THEN
		                        TO_CHAR(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI')
		                    ELSE ''
		                END
		            WHEN tpld.tpld_tgl_aftaf_drh_luar_rs IS NOT NULL THEN
		                TO_CHAR(tpld.tpld_tgl_aftaf_drh_luar_rs, 'DD-MM-YYYY HH24:MI')
		            ELSE
		                TO_CHAR(tpld.tpld_tgl_penerimaan, 'DD-MM-YYYY HH24:MI')
		        END AS tgl_penerimaan,
		        TO_CHAR(tpld.tpld_tgl_olah, 'DD-MM-YYYY HH24:MI') AS tgl_olah_darah,
		        TO_CHAR(tpld.tpld_tgl_status_release, 'DD-MM-YYYY HH24:MI') AS tgl_release,
		        TO_CHAR(tpld.tpld_tgl_status_release, 'DD-MM-YYYY') AS tgl_status_release,
		        TO_CHAR(tpld.tpld_tgl_status_release, 'HH24:MI') AS jam_status_release,
		        rjd.rjdrh_nama,
		        rvld.rvlb_nama,
		        rg.rgd_nama ||
		            CASE
		                WHEN tmcp.tmcp_rhesus = '1' THEN '(+)' ELSE '(-)'
		            END AS goldar_rhesus,
		        CASE
		            WHEN dtkldu.dtkldu_isreject = '0' THEN 'Kirim'
		            WHEN dtkldu.dtkldu_isreject = '1' THEN 'Reject'
		            ELSE '-'
		        END AS text_is_reject,
		        CASE
		            WHEN dtkldu.dtkldu_isperiksa = '1' THEN 'Sudah Diperiksa'
		            ELSE 'Belum Diperiksa'
		        END AS text_is_periksa,
		        RTRIM(LTRIM(COALESCE(mp1.mpg_gelar_depan || ' ', '') || TRIM(mp1.mpg_nama) || ', ' || COALESCE(mp1.mpg_gelar_belakang, ''), ' ,')) AS pegawai_release,
		        RTRIM(LTRIM(COALESCE(mp2.mpg_gelar_depan || ' ', '') || TRIM(mp2.mpg_nama) || ', ' || COALESCE(mp2.mpg_gelar_belakang, ''), ' ,')) AS pegawai_cek,
		        RTRIM(LTRIM(COALESCE(mp3.mpg_gelar_depan || ' ', '') || TRIM(mp3.mpg_nama) || ', ' || COALESCE(mp3.mpg_gelar_belakang, ''), ' ,')) AS pegawai_dokter_pj

		    FROM det_tr_kirim_labu_darah_uptd dtkldu
		    LEFT JOIN trans_penerimaan_labu_darah tpld ON tpld.tpld_kode_labu = dtkldu.dtkldu_kode_labu
		    LEFT JOIN trans_penerimaan_labu_darah tpld2 ON tpld.tpld_kode_fisik = tpld2.tpld_kode_fisik AND tpld2.tpld_durasi_aftap IS NOT NULL
		    LEFT JOIN trans_penerimaan_labu_darah tpld3 ON tpld3.tpld_kode_labu = tpld.tpld_kode_labu_asal
		    LEFT JOIN ref_volume_labu_darah rvld ON rvld.rvlb_kode = dtkldu.ref_volume_labu_drh_rvlb_kd
		    LEFT JOIN trans_med_check_pendonor tmcp ON tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
		        AND COALESCE(tmcp.tmcp_isbatal, '0') = '0'
		        AND COALESCE(tmcp.tmcp_status_diterima_labu, '0') = '1'
		    LEFT JOIN ref_jenis_darah rjd ON rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
		    LEFT JOIN ref_goldar rg ON rg.rgd_kode = tmcp.ref_goldar_rgd_kode
		    LEFT JOIN mst_pegawai mp1 ON mp1.mpg_kode = dtkldu.dtkldu_user_release::text
		    LEFT JOIN mst_pegawai mp2 ON mp2.mpg_kode = dtkldu.dtkldu_user_cek::text
		    LEFT JOIN mst_pegawai mp3 ON mp3.mpg_kode = dtkldu.dtkldu_user_dokter::text

		    WHERE dtkldu_isbatal = '0'
		        AND dtkldu.dtkldu_isreject = '0'
		        AND dtkldu.dtkldu_isperiksa = '1'
		        AND dtkldu.ref_lok_proses_uptd_rlpu_kode = '12'
		        $where
		");

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return FALSE;
		}
	}
	public function checkKodeLabuIndukDarahDariKodeFisik($param){
		$where = "";
		
		if (!empty($param['KODE_FISIK'])) {
			$where .= " AND LOWER(tpld.tpld_kode_fisik) = LOWER('" . $param['KODE_FISIK'] . "') ";
		}
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT 
		        tpld.tpld_id AS kode_transaksi,
		        tpld.tpld_kode_labu AS kode_labu,
		        tpld.tpld_kode_fisik AS kode_fisik,
		        tpld.tpld_kode_labu_asal AS kode_labu_asal,
		        tpld2.tpld_kode_fisik AS kode_fisik_asal
		    FROM trans_penerimaan_labu_darah tpld
		    LEFT JOIN trans_penerimaan_labu_darah tpld2 
		        ON tpld2.tpld_kode_labu = tpld.tpld_kode_labu_asal
		    WHERE COALESCE(tpld.tpld_is_batal, '0') = '0'
		      AND tpld.tpld_kode_labu_asal IS NULL 
		      " . $where . "
		    ORDER BY tpld.tpld_id DESC
		");


		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return FALSE;
		}

	}
	public function checkKodeIndukLabuDarah($param){
		$where = "";
		if (!empty($param['KODE_LABU'])) {
			$where .= " AND  tpld.tpld_kode_labu = '" . $param['KODE_LABU'] . "' ";
		}
		if (!empty($param['KODE_FISIK'])) {
			$where .= " AND LOWER(tpld.tpld_kode_fisik) = LOWER('" . $param['KODE_FISIK'] . "') ";
		}
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT 
		        tpld.tpld_id AS kode_transaksi,
		        tpld.tpld_kode_labu AS kode_labu,
		        tpld.tpld_kode_fisik AS kode_fisik,
		        tpld.tpld_kode_labu_asal AS kode_labu_asal,
		        tpld2.tpld_kode_fisik AS kode_fisik_asal
		    FROM trans_penerimaan_labu_darah tpld
		    LEFT JOIN trans_penerimaan_labu_darah tpld2 
		        ON tpld2.tpld_kode_labu = tpld.tpld_kode_labu_asal 
		    WHERE COALESCE(tpld.tpld_is_batal, '0') = '0'
		      AND tpld.tpld_kode_labu_asal IS NOT NULL 
		      " . $where . "
		    ORDER BY tpld.tpld_id DESC
		");

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return FALSE;
		}

	}
	public function checkKodeAnakanLabuDarah($param){
		$where = "";
		if (!empty($param['KODE_LABU'])) {
			$where .= " AND tpld.tpld_kode_labu_asal = '" . $param['KODE_LABU'] . "' ";
		}
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
		    SELECT 
		        tpld.tpld_id AS kode_transaksi,
		        tpld.tpld_kode_labu AS kode_labu,
		        tpld.tpld_kode_fisik AS kode_fisik,
		        tpld.tpld_kode_labu_asal AS kode_labu_asal,
		        tpld2.tpld_kode_fisik AS kode_fisik_asal
		    FROM trans_penerimaan_labu_darah tpld
		    LEFT JOIN trans_penerimaan_labu_darah tpld2 
		        ON tpld2.tpld_kode_labu = tpld.tpld_kode_labu_asal 
		    WHERE COALESCE(tpld.tpld_is_batal, '0') = '0'
		      AND tpld.tpld_kode_labu_asal IS NOT NULL
		      " . $where . "
		    ORDER BY tpld.tpld_id DESC
		");


		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return FALSE;
		}

	}

}
