<?php

/**
 * @author Esa Dwi Suryanta
 * @since 14/10/2016
 */
class Trans_hasil_skrinning_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}
	public function loadAlatUPTD($type) {
		$where ='';
		if (!empty($type)){
			 $types = is_array($type) ? $type : explode(',', $type);
		    // quote each value for SQL safety
		    $quotedTypes = array_map(function($v) {
		        return "'" . trim($v) . "'";
		    }, $types);
		    // join them for the IN clause
		    $where .= " AND rau_tipe IN (" . implode(',', $quotedTypes) . ")";
		}
		$query = $this->db->query("
            SELECT 
        rau_kode AS kode, 
        rau_nama AS nama 
    FROM ref_alat_uptd rau  
    WHERE rau_isaktif = '1' 
    " . $where . " 
    ORDER BY rau_nama ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadrefskrinning($param = array())
{
    $clause = array();
    $where = "";

    // optional filters (add here if needed later)
    if (count($clause) > 0) {
        $where .= " WHERE " . implode(" AND ", $clause);
    }

    $query = $this->db->query("
        SELECT 
            rstd.rstd_kode AS kode,
            rstd.rstd_nama AS nama,
            rstd.rstd_tipe AS tipe_metode,
            COALESCE(rstd.rstd_isaktif, '0') AS is_aktif,
            TO_CHAR(rstd.rstd_lastupdate, 'DD-MM-YYYY HH24:MI:SS') AS tgl_update,
            rstd.rstd_userupdate AS user_update
        FROM ref_skrining_tes_darah rstd
        $where
        ORDER BY CAST(rstd.rstd_urut AS INTEGER) ASC
    ");

    if ($query->num_rows() > 0) {
        return $query;
    } else {
        return FALSE;
    }
}


	public function loadDataPendonor($param = array()) {
		$where = "";
		$whereHasil = "";

		if (isset($param['is_skrinning']) && !empty($param['is_skrinning'])) {
			if (isset($param['tglAwalSkrinning']) && isset($param['tglAkhirSkrinning'])) {
				$whereHasil .= " where tsld_tanggal is not null";
				$whereHasil .= " and (tsld_tanggal::date between date '" . date_reverse($param['tglAwalSkrinning']) . "' and date '" . date_reverse($param['tglAkhirSkrinning']) . "') ";
			}
		} else {
			$where .= "and not exists (
					select 1
					from trans_skrining_labu_darah tsld
					where tsld.tsld_kode_labu = tpld.tpld_kode_labu
				) ";
		}
		if (!empty($param['tglAwalDonor']) && !empty($param['tglAkhirDonor'])) {
			$where .= " and (tmcp.tmcp_tgl_med_check::date between date '" . date_reverse($param['tglAwalDonor']) . "' and date '" . date_reverse($param['tglAkhirDonor']) . "') ";
		}
		if (!empty($param['noKantong'])) {
			$where .= " and tpld.tpld_kode_labu = '" . $param['noKantong'] . "' ";
		}

		if (!empty($param['noFisikKantong'])) {
			$where .= " and lower(tpld.tpld_kode_fisik) ilike '" . $param['noFisikKantong'] . "' ";
		}

		if (!empty($param['noKartu'])) {
			$where .= " and tmcp.mst_pend_drh_mpd_no_kartu = '" . $param['noKartu'] . "' ";
		}

		if (!empty($param['namaDonor'])) {
			$where .= " AND mpd.mpd_nama_pendonor ILIKE '%" . $param['namaDonor'] . "%' ";
		}

		if (!empty($param['alamatDonor'])) {
			$where .= " AND mpd.mpd_alamat ILIKE '%" . $param['alamatDonor'] . "%' ";
		}

		// $clause[] = " TPLD.REF_JENIS_DARAH_RJDRH_KODE = '0' ";

		$query = $this->db->query("
			SELECT *
			FROM (
				SELECT tpld.tpld_id as kode_transaksi
					,tpld.mst_barang_mb_kode as kode_barang
					,mb.mb_nama as nama_barang
					,tpld.tpld_kode_labu as kode_labu
					,tpld.tpld_kode_fisik as kode_fisik
					,tmcp.mst_pend_drh_mpd_no_kartu as no_kartu
					,tpld.ref_jenis_darah_rjdrh_kode as kode_jenis_darah
					,rjd.rjdrh_nama as nama_jenis_darah
					,tpld.tpld_status_penerimaan as status_penerimaan
					,tpld.tpld_status_labu as status_labu
					,to_char(tmcp.tmcp_tgl_registrasi, 'dd-mm-yyyy hh24:mi:ss') as tgl_registrasi
					,to_char(tmcp.tmcp_tgl_med_check, 'dd-mm-yyyy hh24:mi:ss') as tgl_med_check
					,to_char(tpld.tpld_tgl_penerimaan, 'dd-mm-yyyy hh24:mi:ss') as tgl_penerimaan
					,to_char(tpld.tpld_tgl_mutasi_terakhir, 'dd-mm-yyyy hh24:mi:ss') as tgl_mutasi_akhir
					,tpld.mst_ruang_rs_msrrs_kode as kode_ruang_rs
					,mrr.msrrs_nama as nama_ruang_rs
					,to_char(tpld.tpld_tgl_ed_labu, 'dd-mm-yyyy hh24:mi:ss') as tgl_ed_labu
					,tpld.tpld_norak as norak
					,tpld.ref_volume_labu_drh_rvlb_kd as kode_volume
					,rvld.rvlb_nama as nama_volume
					,mpd.mpd_nama_pendonor as nama_pendonor
					,case
						when upper(mpd.mpd_gender) = 'L' then 'Laki-Laki'
						when upper(mpd.mpd_gender) = 'P' then 'Perempuan'
						else 'Belum Diketahui'
					end as jenis_kelamin
					,coalesce(tmcp.tmcp_bb, '0') as berat_badan
					,coalesce(tmcp.tmcp_tb, '0') as tinggi_badan
					,to_char(mpd.mpd_tgl_lhr, 'dd-mm-yyyy') as tgl_lahir
					,(
						extract(year from age(current_date, mpd.mpd_tgl_lhr))::int || ' th ' ||
						extract(month from age(current_date, mpd.mpd_tgl_lhr))::int || ' bl ' ||
						extract(day from age(current_date, mpd.mpd_tgl_lhr))::int || ' hari'
					) as umur

					,initcap(mpd.mpd_alamat) as alamat

					,initcap(mpd.mpd_alamat)
					|| case when mpd.mpd_rt is not null and mpd.mpd_rt <> '' then ' rt.' || mpd.mpd_rt else '' end
					|| case when mpd.mpd_rw is not null and mpd.mpd_rw <> '' then ' rw.' || mpd.mpd_rw else '' end
					|| case when mpd.ref_kelurahan_rkl_kode is not null then ' ' || rkl.rkl_nama else '' end
					|| case when mpd.ref_kecamatan_rkc_kode is not null then ' ' || rkc.rkc_nama else '' end
					|| case when mpd.ref_kotakab_rko_kode is not null then ' ' || rko.rko_nama else '' end
					|| case when mpd.ref_propinsi_rpr_kode is not null then ' ' || rpr.rpr_nama else '' end
					as alamat_lengkap
					,mpd.mpd_rt as rt
					,mpd.mpd_rw as rw
					,tmcp.tmcp_status_apheresis as is_apheresis

					,mpd.ref_goldar_rgd_kode as kode_goldar
					,rgd.rgd_nama as nama_goldar
					,mpd.mpd_notelp as no_telp
					,mpd.mpd_is_cekal_permanen as status_cekal_permanen
					,mpd.mpd_alasan_cekal_permanen as alasan_cekal_permanen
					,(
						select to_char(max(tsld_tanggal), 'dd-mm-yyyy')
						from trans_skrining_labu_darah
						where tsld_kode_labu = tpld.tpld_kode_labu
					) as tgl_terakhir_skrining
					,(
						select count(*)
						from trans_skrining_labu_darah
						where tsld_kode_labu = tpld.tpld_kode_labu
						and tsld_hasil = '1'
					) as is_cekal
				from trans_penerimaan_labu_darah tpld
				inner join trans_med_check_pendonor tmcp
					on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
				and coalesce(tmcp.tmcp_isbatal, '0') = '0'
				and coalesce(tmcp.tmcp_status_diterima_labu, '0') = '1'
				inner join mst_pendonor_darah mpd
					on mpd.mpd_no_kartu = tmcp.mst_pend_drh_mpd_no_kartu
				left join mst_barang mb on mb.mb_kode = tpld.mst_barang_mb_kode
				left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
				left join mst_ruang_rs mrr on mrr.msrrs_kode = tpld.mst_ruang_rs_msrrs_kode
				left join ref_volume_labu_darah rvld on rvld.rvlb_kode = tpld.ref_volume_labu_drh_rvlb_kd
				left join ref_kelurahan rkl on rkl.rkl_kode = mpd.ref_kelurahan_rkl_kode
				left join ref_kecamatan rkc on rkc.rkc_kode = mpd.ref_kecamatan_rkc_kode
				left join ref_kotakab rko on rko.rko_kode = mpd.ref_kotakab_rko_kode
				left join ref_propinsi rpr on rpr.rpr_kode = mpd.ref_propinsi_rpr_kode
				left join ref_goldar rgd on rgd.rgd_kode = mpd.ref_goldar_rgd_kode
				where 
				coalesce(tpld.tpld_is_batal, '0') = '0'
				and tpld.tpld_kode_labu_asal is null " . $where . "
				order by tpld.tpld_id desc
				) " . $whereHasil . ""
			);

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function saveData($data = array(), $dataSkrinning = array()) {

		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'isKirimWa' => TRUE,
			'noBarcode' => $data['inputNoKantong']
		);
		if ($this->cekSudahPernahSkrinning($data['inputNoKantong'])) {
			$response['isKirimWa'] = FALSE;
		}

		//pr($data);

		$isFoundReactiveRow = false;
		foreach($data['radReaktifSkrinning'] as $isReactive){
			if( $isReactive == 1 ){
				$isFoundReactiveRow = TRUE;
				break;
			}
		}

		$this->db->trans_begin();

		# n_n
		# 05/03/2025
		# Validasi jika ada yg reaktif tapi status cekal tidak terchecklis 

		// if( $isFoundReactiveRow == TRUE && empty($data['radStatusCekal']) ){
		// 	$response['sukses'] = FALSE;
		// 	$response['msg'] = 'Data gagal disimpan/diubah. Terdapat hasil skrining <b style="color:red;">reaktif</b>. <br>Silahkan checklist status cekal';
		// 	$response['isKirimWa'] = FALSE;
		// 	return $response;
		// }


		log_message('debug', 'saveData START - inputKodeRefSkrinning: ' . json_encode($data['inputKodeRefSkrinning']));
		log_message('debug', 'saveData - dataSkrinning filter: ' . json_encode($dataSkrinning));

		foreach ($data['inputKodeRefSkrinning'] as $value) {
			log_message('debug', 'saveData LOOP - checking kode: ' . $value);
			if (in_array($value, $dataSkrinning) ){
				log_message('debug', 'saveData - kode ' . $value . ' is IN dataSkrinning');
				$reaktif = isset($data['radReaktifSkrinning'][$value]) ? $data['radReaktifSkrinning'][$value] : '';

				// Skip jika reaktif belum diisi (kosong atau bukan 0/1)
				if ($reaktif === '' || !is_numeric($reaktif)) {
					log_message('debug', 'saveData - SKIP kode ' . $value . ' (reaktif not set or invalid: "' . $reaktif . '")');
					continue;
				}

				if ($reaktif != '0') {
					$response['isKirimWa'] = FALSE;
				}
				$noreagen = !empty($data['inputNoLotReagen'][$value]) ? $data['inputNoLotReagen'][$value] : NULL;
				$expdatereagen = !empty($data['inputExpDateReagen'][$value]) ? $data['inputExpDateReagen'][$value] : NULL;
				$nilai = !empty($data['inputNilaiSkrinning'][$value]) ? $data['inputNilaiSkrinning'][$value] : NULL;
				$alat =  !empty($data['alatUPTD']) ? $data['alatUPTD'] : NULL;
				$diPeriksaOleh =  !empty($data['selectDiperiksaOleh']) ? $data['selectDiperiksaOleh'] : NULL;
				$diCekOleh =  !empty($data['selectDiCekOleh']) ? $data['selectDiCekOleh'] : NULL;
				$nilai1 = !empty($data['inputNilaiSkrinning1'][$value]) ? $data['inputNilaiSkrinning1'][$value] : NULL;
				$nilai2 = !empty($data['inputNilaiSkrinning2'][$value]) ? $data['inputNilaiSkrinning2'][$value] : NULL;
				$nilai3 = !empty($data['inputNilaiSkrinning3'][$value]) ? $data['inputNilaiSkrinning3'][$value] : NULL;
				$nilai4 = !empty($data['inputNilaiSkrinning4'][$value]) ? $data['inputNilaiSkrinning4'][$value] : NULL;

				log_message('debug', 'saveData - kode ' . $value . ' reaktif: ' . $reaktif . ', nilai: ' . $nilai);

				$this->db->set('ref_skrin_tes_drh_rstd_kode', $value);
				$this->db->set('tsld_kode_labu', $data['inputNoKantong']);
				$this->db->set("tsld_tanggal", "to_date('" . $data['inputTglSkrinning'] . ' ' . $data['inputJamSkrinning'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set('tsld_insertdate', 'CURRENT_TIMESTAMP', FALSE);
				$this->db->set('tsld_userinsert', $this->session->userdata('userid'));
				$this->db->set('tsld_lastupdate', 'CURRENT_TIMESTAMP',FALSE);
				$this->db->set('tsld_userupdate', $this->session->userdata('userid'));
				$this->db->set('tsld_hasil', $reaktif);
				$this->db->set('tsld_nilai', $nilai);
				$this->db->set('tsld_nilai1', $nilai1);
				$this->db->set('tsld_nilai2', $nilai2);
				$this->db->set('tsld_nilai3', $nilai3);
				$this->db->set('tsld_nilai4', $nilai4);
				$this->db->set('tsld_no_lot_reagent', $noreagen);
				if ($expdatereagen) {
					$this->db->set('tsld_ed_reagent', "to_date('" .$expdatereagen. "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				} else {
					$this->db->set('tsld_ed_reagent', NULL);
				}
				$this->db->set('ref_alat_uptd_rau_kode', $alat);
				$this->db->set('mst_pegawai_mpg_kode_periksa', $diPeriksaOleh);
				$this->db->set('mst_pegawai_mpg_kode_cek', $diCekOleh);

				if( isset($data['radStatusCekal']) && $data['radStatusCekal'] == 'on' )
				{
					$this->db->set('tsld_is_cekal', '1');
					$this->db->set('tsld_alasan_cekal', isset($data['txtAlasanCekal']) ? $data['txtAlasanCekal'] : NULL);
					$this->db->set('ref_als_cekal_dnr_drh_racdd_kd', isset($data['slctAlasanCekal']) && $data['slctAlasanCekal'] != '' ? $data['slctAlasanCekal'] : NULL);
					$this->db->set('tsld_is_cekal_permanen', isset($data['hiddenIsCekalPermanen']) && $data['hiddenIsCekalPermanen'] != '' ? $data['hiddenIsCekalPermanen'] : '0');
					$this->db->set('tsld_jml_hari_cekal', isset($data['hiddenLamaCekal']) && $data['hiddenLamaCekal'] != '' ? $data['hiddenLamaCekal'] : NULL);
				}
				else
				{
					$this->db->set('tsld_is_cekal', '0');
					$this->db->set('tsld_alasan_cekal', NULL);
					$this->db->set('ref_als_cekal_dnr_drh_racdd_kd', NULL);
					$this->db->set('tsld_is_cekal_permanen', '0');
					$this->db->set('tsld_jml_hari_cekal', NULL);
				}

				// if (isset($data['radStatusCekal']) && $reaktif == '1') {
				// 	$this->db->set('tsld_is_cekal', '1');
				// 	$this->db->set('tsld_alasan_cekal', $data['txtAlasanCekal']);
				// 	$this->db->set('ref_als_cekal_dnr_drh_racdd_kd',$data['slctAlasanCekal']);
				// 	//$this->db->set('tsld_is_cekal_permanen','0');
				// 	$this->db->set('tsld_jml_hari_cekal',$data['hiddenLamaCekal']);
				// } else {
				// 	$this->db->set('tsld_is_cekal', '0');
				// 	$this->db->set('tsld_alasan_cekal', NULL);
				// 	//$this->db->set('tsld_is_cekal_permanen','0');
				// 	$this->db->set('tsld_jml_hari_cekal', NULL);
				// }
				if (!empty($data['inputKodeTransHasilKrinning'][$value])) {
					$query = $this->db->query("
						SELECT tsld.tsld_hasil,
							tsld.tsld_nilai,
							(
								SELECT COUNT(*) + 1
								FROM trans_skrining_labu_darah
								WHERE ref_skrin_tes_drh_rstd_kode = tsld.ref_skrin_tes_drh_rstd_kode
									AND tsld_kode_labu = tsld.tsld_kode_labu
								) AS next_no_urut
						FROM trans_skrining_labu_darah tsld
						WHERE tsld.tsld_id = '" . $data['inputKodeTransHasilKrinning'][$value] . "'
					")->row();
					if ($data['slctStatusSkrining'] == '2' && ($reaktif != $query->tsld_hasil || $nilai != $query->tsld_nilai)) {
						if (isset($data['radReaktifSkrinning'][$value])) {
							$this->db->set('tsld_id', $this->pg_get_sequence('sc_trans_skrining_labu_darah'));
							$this->db->set('tsld_urutan', $query->next_no_urut);
							$this->db->insert('trans_skrining_labu_darah');
						}
					} else {
						$this->db->where('tsld_id', $data['inputKodeTransHasilKrinning'][$value]);
						$this->db->update('trans_skrining_labu_darah');
						$response['isKirimWa'] = FALSE;
					}
				} else {
					log_message('debug', 'saveData - NEW INSERT for kode ' . $value . ', reaktif: ' . $reaktif);
					if ($reaktif !== '' && is_numeric($reaktif) && $reaktif < 2){
						$seq = $this->pg_get_sequence('sc_trans_skrining_labu_darah');
						log_message('debug', 'saveData - INSERT with sequence: ' . $seq);
						$this->db->set('tsld_id', $seq);
						$this->db->set('tsld_urutan', '1');
						$this->db->insert('trans_skrining_labu_darah');
						$affected = $this->db->affected_rows();
						log_message('debug', 'saveData - INSERT affected rows: ' . $affected);
					} else {
						log_message('debug', 'saveData - SKIP INSERT for kode ' . $value . ' (reaktif validation failed)');
					}

				}

			}
		}

		# n_n
		# 28/11/2024
		# Simpan ke data pendonor jika jenis pencekalan adalah pencekalan permanen
		$this->db->reset_query();
		if( isset($data['hiddenIsCekalPermanen']) && $data['hiddenIsCekalPermanen'] == 1 ){
			$isCekalPermanen = 1;
			$alasanCekalPermanen = isset($data['txtAlasanCekal']) ? $data['txtAlasanCekal'] : NULL;
		}else{
			$isCekalPermanen = 0;
			$alasanCekalPermanen = NULL;
		}

		$this->db->where("mpd_no_kartu", $data['hiddenNoKartuPendonor']);
		$this->db->set("mpd_is_cekal_permanen", $isCekalPermanen);
		$this->db->set("mpd_alasan_cekal_permanen", $alasanCekalPermanen);
		$this->db->update("mst_pendonor_darah");

		# n_n

		$trans_status = $this->db->trans_status();
		log_message('debug', 'saveData - trans_status before commit: ' . ($trans_status ? 'TRUE' : 'FALSE'));

		if ($trans_status === TRUE) {
			$this->db->trans_commit();
			log_message('debug', 'saveData - transaction COMMITTED');
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			log_message('debug', 'saveData - transaction ROLLED BACK');
			$response['msg'] = 'Data gagal disimpan/diubah';
			$response['isKirimWa'] = FALSE;
		}
		return $response;
	}

	public function loadListHasilSkrinning($param = array()) {
		$clause = array();
		$where = "";
		$clause_donor = array();
		$where_donor = "";

		if (!empty($param['tglAwalSkrinning']) && !empty($param['tglAkhirSkrinning'])) {
			$clause[] .= " (tsld.tsld_tanggal::date between date '" . date_reverse($param['tglAwalSkrinning']) . "' and date '" . date_reverse($param['tglAkhirSkrinning']) . "') ";
		}
		if (!empty($param['noKantong'])) {
			$clause[] = " tsld.tsld_kode_labu = '" . $param['noKantong'] . "' ";
		}
		if (count($clause) > 0) {
			$where .= " where " . implode(" AND ", $clause);
		}

		if (!empty($param['noKartu'])) {
			$clause_donor[] = " tmcp.mst_pend_drh_mpd_no_kartu = '" . $param['noKartu'] . "' ";
		}
		if (!empty($param['namaDonor'])) {
			$clause_donor[] = " lower(mpd.mpd_nama_pendonor) ilike '%" . $param['namaDonor'] . "%' ";
		}
		if (!empty($param['alamatDonor'])) {
			
			$clause_donor[] = " lower(mpd.mpd_alamat) ilike '%" . $param['alamatDonor'] . "%' ";
		}
		if (count($clause_donor) > 0) {
			$where_donor .= " where " . implode(" and ", $clause_donor);
		}

		$query = $this->db->query("
			SELECT TBL_TSLD.TSLD_KODE_LABU AS \"KODE_LABU\"
				,TBL_TSLD.TSLD_KODE_LABU AS \"kode_labu\"
				,UPPER(MPD.MPD_NAMA_PENDONOR) AS \"NAMA_PENDONOR\"
				,UPPER(MPD.MPD_NAMA_PENDONOR) AS \"nama_pendonor\"
				,to_char(MPD.MPD_TGL_LHR, 'DD-MM-YYYY') AS \"TGL_LAHIR\"
				,to_char(MPD.MPD_TGL_LHR, 'DD-MM-YYYY') AS \"tgl_lahir\"
				,to_char(TPLD.TPLD_TGL_PENERIMAAN, 'DD-MM-YYYY HH24:MI:SS') AS \"TGL_PENERIMAAN\"
				,to_char(TPLD.TPLD_TGL_PENERIMAAN, 'DD-MM-YYYY HH24:MI:SS') AS \"tgl_penerimaan\"
				,split_part(TBL_TSLD.TSLD_TANGGAL, ',', 1) AS \"TGL_SKRINNING\"
				,split_part(TBL_TSLD.TSLD_TANGGAL, ',', 1) AS \"tgl_skrinning\"
				,TBL_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE AS \"KODE_REF_SKRINNING\"
				,TBL_TSLD.SKRIN_METODE AS \"SKRIN_METODE\"
				,TBL_TSLD.TSLD_HASIL AS \"HASIL\"
				,TBL_TSLD.TSLD_SKRIN_KODE AS \"SKRIN_KODE\"
				,TBL_TSLD.TSLD_STATUS_HASIL AS \"STATUS_HASIL\"
				,TBL_TSLD.TSLD_NILAI AS \"NILAI\"
				,CASE
					WHEN TBL_TSLD.TSLD_HASIL LIKE '%1%'
						THEN 1
					ELSE 0
					END AS \"IS_REAKTIF\"
				,TBL_TSLD.TSLD_URUTAN AS \"NO_URUT\"
				,CASE
					WHEN split_part(TBL_TSLD.TSLD_URUTAN, ',', 1) <> '1'
						THEN 1
					ELSE 0
					END AS \"IS_ULANG\"
				,CASE
					WHEN TBL_TSLD.TSLD_HASIL LIKE '%1%'
						THEN 'rowReaktif'
					ELSE ''
					END \"DT_RowClass\"
				,TBL_TSLD.TSLD_NILAI1 AS NILAI1
				,TBL_TSLD.TSLD_NILAI2 AS NILAI2
				,TBL_TSLD.TSLD_NILAI3 AS NILAI3
				,TBL_TSLD.TSLD_NILAI4 AS NILAI4
			FROM (
				SELECT TBL_MAX_TSLD.TSLD_KODE_LABU
					,string_agg(to_char(TSLD.TSLD_TANGGAL, 'DD-MM-YYYY HH24:MI:SS'), ',' ORDER BY TSLD.TSLD_URUTAN DESC) AS TSLD_TANGGAL_BACKUP
					,string_agg(to_char(TSLD.TSLD_TANGGAL, 'DD-MM-YYYY HH24:MI:SS'), ',' ORDER BY
							CASE WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE IN ('01', '02', '03', '04') THEN 1
								WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '05' THEN 2
								WHEN TSLD.REF_SKRIN_TES_DRH_RSTD_KODE IN ('06', '07', '08') THEN 3
								END ASC,
							TSLD.TSLD_TANGGAL DESC
						) AS TSLD_TANGGAL
					,string_agg(TSLD.REF_SKRIN_TES_DRH_RSTD_KODE, ',' ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC) AS REF_SKRIN_TES_DRH_RSTD_KODE
					,string_agg(RSTD.RSTD_TIPE::text, ',' ORDER BY RSTD.RSTD_TIPE ASC) AS SKRIN_METODE
					,string_agg(TSLD.TSLD_HASIL::text, ',' ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC) AS TSLD_HASIL
					,string_agg(TSLD.REF_SKRIN_TES_DRH_RSTD_KODE, ',' ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC) AS TSLD_SKRIN_KODE
					,string_agg((
							CASE
								WHEN COALESCE(TSLD.TSLD_HASIL::text, '0') = '0'
									THEN 'Tidak reaktif'
								WHEN COALESCE(TSLD.TSLD_HASIL::text, '0') = '9'
									THEN '-'
								ELSE 'Reaktif'
								END
							), ',' ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC) AS TSLD_STATUS_HASIL
					,string_agg(COALESCE(TSLD.TSLD_NILAI::text, '0'), ',' ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC) AS TSLD_NILAI
					,string_agg(COALESCE(TSLD.TSLD_NILAI1::text, '0'), ',' ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC) AS TSLD_NILAI1
					,string_agg(COALESCE(TSLD.TSLD_NILAI2::text, '0'), ',' ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC) AS TSLD_NILAI2
					,string_agg(COALESCE(TSLD.TSLD_NILAI3::text, '0'), ',' ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC) AS TSLD_NILAI3
					,string_agg(COALESCE(TSLD.TSLD_NILAI4::text, '0'), ',' ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC) AS TSLD_NILAI4
					,string_agg(TSLD.TSLD_URUTAN::text, ',' ORDER BY TSLD.TSLD_URUTAN DESC) AS TSLD_URUTAN
				FROM (
					SELECT TSLD.TSLD_KODE_LABU
						,TSLD.REF_SKRIN_TES_DRH_RSTD_KODE
						,MAX(TSLD.TSLD_ID) AS TSLD_ID
					FROM TRANS_SKRINING_LABU_DARAH TSLD " . $where . "
					GROUP BY TSLD.TSLD_KODE_LABU
						,TSLD.REF_SKRIN_TES_DRH_RSTD_KODE
					) TBL_MAX_TSLD
				INNER JOIN TRANS_SKRINING_LABU_DARAH TSLD ON TSLD.TSLD_ID = TBL_MAX_TSLD.TSLD_ID
				LEFT JOIN REF_SKRINING_TES_DARAH RSTD ON RSTD.RSTD_KODE = TSLD.REF_SKRIN_TES_DRH_RSTD_KODE
				GROUP BY TBL_MAX_TSLD.TSLD_KODE_LABU
				) TBL_TSLD
			INNER JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON TPLD.TPLD_KODE_LABU = TBL_TSLD.TSLD_KODE_LABU
			INNER JOIN TRANS_MED_CHECK_PENDONOR TMCP ON TMCP.TMCP_ID = TPLD.TRANS_MED_CHECKUP_TMCP_ID
				AND COALESCE(TMCP.TMCP_ISBATAL, '0') = '0'
			INNER JOIN MST_PENDONOR_DARAH MPD ON MPD.MPD_NO_KARTU = TMCP.MST_PEND_DRH_MPD_NO_KARTU " . $where_donor . "
			ORDER BY to_date(split_part(TBL_TSLD.TSLD_TANGGAL, ',', 1), 'DD-MM-YYYY HH24:MI:SS') DESC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadHasilSkrinningItem($param = array()) {
		$where = "";
		if (!empty($param['KODE_LABU'])) {
			$where = " AND tsld.tsld_kode_labu = '" . $param['KODE_LABU'] . "' ";
		}
		if (!empty($param['KODE_FISIK'])) {
			$where = " AND tpld.tpld_kode_fisik = '" . $param['KODE_FISIK'] . "' ";
		}
		
		if ($where === ""){return FALSE;}
		$query = $this->db->query("
			SELECT *
			FROM (
				SELECT TSLD.TSLD_ID AS KODE_TRANSAKSI
					,TSLD.REF_SKRIN_TES_DRH_RSTD_KODE AS KODE_REF_SKRINNING
					,RSTD.RSTD_NAMA AS NAMA_REF_SKRINNING
					,RSTD.RSTD_TIPE AS TIPE_METODE
					,TSLD.TSLD_KODE_LABU AS KODE_LABU
					,to_char(TSLD.TSLD_TANGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_SKRINNING
					,(
						SELECT to_char(SUB_TSLD.TSLD_TANGGAL, 'DD-MM-YYYY HH24:MI:SS')
						FROM TRANS_SKRINING_LABU_DARAH SUB_TSLD
						WHERE SUB_TSLD.TSLD_KODE_LABU = TSLD.TSLD_KODE_LABU
							AND SUB_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE IN ('01', '02', '03', '04')
						ORDER BY
							CASE WHEN SUB_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE IN ('01', '02', '03', '04') THEN 1
								WHEN SUB_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '05' THEN 2
								WHEN SUB_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE IN ('06', '07', '08') THEN 3
							END ASC,
							SUB_TSLD.TSLD_TANGGAL DESC
						LIMIT 1
					) TGL_SKRINING_CHLIA
					,(
						SELECT to_char(SUB_TSLD.TSLD_TANGGAL, 'DD-MM-YYYY HH24:MI:SS')
						FROM TRANS_SKRINING_LABU_DARAH SUB_TSLD
						WHERE SUB_TSLD.TSLD_KODE_LABU = TSLD.TSLD_KODE_LABU
							AND SUB_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE IN ('05', '06', '07', '08')
						ORDER BY
							CASE WHEN SUB_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE IN ('01', '02', '03', '04') THEN 1
								WHEN SUB_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE = '05' THEN 2
								WHEN SUB_TSLD.REF_SKRIN_TES_DRH_RSTD_KODE IN ('06', '07', '08') THEN 3
							END ASC,
							SUB_TSLD.TSLD_TANGGAL DESC
						LIMIT 1
					) TGL_SKRINING_NAT
					,COALESCE(TSLD.TSLD_HASIL, '0') AS HASIL
					,TSLD.TSLD_NILAI AS NILAI
					,COALESCE(TSLD.TSLD_IS_CEKAL, '0') AS IS_CEKAL
					,TSLD.TSLD_ALASAN_CEKAL AS ALASAN_CEKAL
					,TSLD.TSLD_URUTAN AS NO_URUT
					,CASE
						WHEN (
								ROW_NUMBER() OVER (
									PARTITION BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ORDER BY TSLD.TSLD_URUTAN DESC
									)
								) = 1
							THEN 1
						ELSE 0
						END IS_AKTIF_SKRINING
					,TSLD.TSLD_NILAI1 AS NILAI1
					,TSLD.TSLD_NILAI2 AS NILAI2
					,TSLD.TSLD_NILAI3 AS NILAI3
					,TSLD.TSLD_NILAI4 AS NILAI4
					,TSLD.TSLD_NO_LOT_REAGENT AS NO_LOT_REAGENT
					,TSLD.REF_ALAT_UPTD_RAU_KODE AS RAU_KODE
					,RAU.RAU_NAMA AS RAU_NAMA
					,to_char(TSLD.TSLD_ED_REAGENT, 'DD-MM-YYYY HH24:MI:SS') AS ED_REAGENT
					,TSLD.MST_PEGAWAI_MPG_KODE_PERIKSA AS KODE_PEGAWAI_PERIKSA
					,TSLD.MST_PEGAWAI_MPG_KODE_CEK AS KODE_PEGAWAI_CEK
					,(SELECT COUNT(*) FROM TRANS_SKRINING_LABU_DARAH WHERE TSLD_KODE_LABU = TPLD.TPLD_KODE_LABU AND TSLD_HASIL = '1') AS STATUS_CEKAL
				FROM TRANS_SKRINING_LABU_DARAH TSLD
				INNER JOIN REF_SKRINING_TES_DARAH RSTD ON RSTD.RSTD_KODE = TSLD.REF_SKRIN_TES_DRH_RSTD_KODE
				INNER JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON TPLD.TPLD_KODE_LABU = TSLD.TSLD_KODE_LABU
				INNER JOIN TRANS_MED_CHECK_PENDONOR TMCP ON TMCP.TMCP_ID = TPLD.TRANS_MED_CHECKUP_TMCP_ID
				INNER JOIN MST_PENDONOR_DARAH MPD ON MPD.MPD_NO_KARTU = TMCP.MST_PEND_DRH_MPD_NO_KARTU
				LEFT JOIN REF_ALAT_UPTD RAU ON RAU.RAU_KODE = TSLD.REF_ALAT_UPTD_RAU_KODE
					AND COALESCE(TMCP.TMCP_ISBATAL, '0') = '0'
				WHERE 1=1 AND TPLD.TPLD_IS_BATAL = '0' " . $where . "
				ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC
					,TSLD.TSLD_URUTAN ASC
				)
			WHERE is_aktif_skrining = '1'
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadHistHasilSkrinningItem($param = array()) {
		$where = "";

		$query = $this->db->query("
			SELECT TSLD.TSLD_ID AS KODE_TRANSAKSI
				,TSLD.REF_SKRIN_TES_DRH_RSTD_KODE AS KODE_REF_SKRINING
				,RSTD.RSTD_NAMA AS NAMA_REF_SKRINING
				,TSLD.TSLD_KODE_LABU AS KODE_LABU
				,TO_CHAR(TSLD.TSLD_TANGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_SKRINING
				,TSLD.TSLD_HASIL AS HASIL
				,COALESCE(TSLD.TSLD_USERUPDATE, TSLD.TSLD_USERINSERT) AS USER_ID
				,TO_CHAR(COALESCE(TSLD.TSLD_LASTUPDATE, TSLD.TSLD_INSERTDATE), 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE
				,TSLD.TSLD_NILAI AS NILAI
				,CASE WHEN COALESCE(TSLD.TSLD_HASIL, '0') = '1'
						THEN 'Reaktif'
					WHEN COALESCE(TSLD.TSLD_HASIL, '0') = '9'
						THEN '-'
					ELSE 'Tidak Reaktif'
					END NAMA_HASIL
				,TSLD.TSLD_IS_CEKAL AS IS_CEKAL
				,TSLD.TSLD_ALASAN_CEKAL AS ALASAN_CEKAL
				,TSLD.TSLD_URUTAN AS NO_URUTAN
				,CASE 
					WHEN (
							ROW_NUMBER() OVER (
								PARTITION BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ORDER BY TSLD.TSLD_URUTAN DESC
								)
							) = 1
						THEN 1
					ELSE 0
					END IS_AKTIF_SKRINING
				,CASE 
					WHEN (
							ROW_NUMBER() OVER (
								PARTITION BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ORDER BY TSLD.TSLD_URUTAN DESC
								)
							) = 1
						THEN 'is-aktif-hist'
					ELSE 'is-non-aktif-hist'
					END \"DT_RowClass\"	
				,REPLACE(LPAD('- ', (TSLD.TSLD_URUTAN * 3), '#'), '#', '&nbsp;') || RSTD.RSTD_NAMA AS NAMA_AKTIF_REF_SKRINING
				,TSLD.TSLD_NILAI1 AS NILAI1
				,TSLD.TSLD_NILAI2 AS NILAI2
				,TSLD.TSLD_NILAI3 AS NILAI3
				,TSLD.TSLD_NILAI4 AS NILAI4
			FROM TRANS_SKRINING_LABU_DARAH TSLD
			INNER JOIN REF_SKRINING_TES_DARAH RSTD ON RSTD.RSTD_KODE = TSLD.REF_SKRIN_TES_DRH_RSTD_KODE
			WHERE TSLD.TSLD_KODE_LABU = '" . $param['kode_labu'] . "'
			" . $where . "	
			ORDER BY TSLD.REF_SKRIN_TES_DRH_RSTD_KODE ASC
				,TSLD.TSLD_URUTAN ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadTesDarahbyMetode($tipe){
		$query = $this->db->query("
			SELECT rstd.rstd_kode AS \"RSTD_KODE\" FROM ref_skrining_tes_darah rstd WHERE rstd.rstd_tipe = '".$tipe."'
        ");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return FALSE;
		}
	}

	public function loadNoHpPendonor($noBarcode) {
		$query = $this->db->query("
			SELECT
				MPD.MPD_NO_KARTU \"noKartu\",
				INITCAP(MPD.MPD_NAMA_PENDONOR) \"namaPendonor\",
				MPD.MPD_NOTELP \"noHp\",
				TMCP.TMCP_ID \"tmcpId\",
				to_char(TMCP.TMCP_TGL_MED_CHECK, 'DD-MM-YYYY') \"tanggalPemeriksaan\",
				TPLD.TPLD_ID \"tpldId\",
				TPLD.TPLD_KODE_LABU \"noBarcode\",
				CASE WHEN to_char(TPLD.TPLD_TGL_PENERIMAAN, 'DD-MM-YYYY') = to_char(CURRENT_TIMESTAMP, 'DD-MM-YYYY') THEN '1' ELSE '0' END AS \"isAftapHariIni\",
				to_char(TPLD.TPLD_TGL_PENERIMAAN, 'DD-MM-YYYY') \"tanggalAftap\",
				to_char(TPLD.TPLD_TGL_PENERIMAAN + INTERVAL '".INTERVAL_HARI_DONOR."' DAY, 'DD-MM-YYYY') \"tanggalBolehDonor\",
				CASE WHEN TMCP.TMCP_DONASI_KE IS NULL OR TMCP.TMCP_DONASI_KE = 0 THEN 1 ELSE TMCP.TMCP_DONASI_KE END AS \"donasiKeForWaBlast\"
			FROM MST_PENDONOR_DARAH MPD
			LEFT JOIN TRANS_MED_CHECK_PENDONOR TMCP ON TMCP.MST_PEND_DRH_MPD_NO_KARTU = MPD.MPD_NO_KARTU AND COALESCE(TMCP.TMCP_ISBATAL, '0') = '0'
			LEFT JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON TPLD.TRANS_MED_CHECKUP_TMCP_ID = TMCP.TMCP_ID AND COALESCE(TPLD.TPLD_IS_BATAL, '0') = '0'
			WHERE TPLD.TPLD_KODE_LABU = '$noBarcode'
			");
		return $query;
	}

	public function cekSudahPernahSkrinning($noBarcode) {
		$query = $this->db->query("
			SELECT
				TSLD.TSLD_ID \"id\",
				TSLD.TSLD_KODE_LABU,
				to_char(TSLD.TSLD_TANGGAL,'DD-MM-YYYY') \"tanggalSkrinning\",
				TSLD.REF_SKRIN_TES_DRH_RSTD_KODE \"jenisTes\",
				TSLD.TSLD_HASIL \"hasil\"
			FROM TRANS_SKRINING_LABU_DARAH TSLD
			WHERE TSLD.TSLD_KODE_LABU = '$noBarcode'
			");
		$result = $query->result_array();
		if($result) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function cekTerimaSampelImltd($params = array()) {
		$response = array(
			'data' => array(),
			'valid' => FALSE,
			'msg' => "Data tidak ditemukan."
		);

		$noKantong = !empty($params['noKantong'])? $params['noKantong']: '';
		// cek status penerimaan sampel darah di IMLTD
		$this->db->select("tpld.tpld_kode_labu");
		$this->db->select("dtks.dtksu_id");
		$this->db->select("dtks.dtksu_status_penerimaan as status_penerimaan");
		$this->db->select("coalesce(tpld.tpld_status_apheresis, '0') as status_apheresis", FALSE);
		$this->db->join("det_tr_kirim_sample_uptd dtks", "tpld.tpld_kode_labu = dtks.dtksu_kode_sample", "LEFT");
		$this->db->where("tpld.tpld_kode_labu", $noKantong);
		$this->db->where("coalesce(dtks.dtksu_isbatal, '0') =  '0'");
		$this->db->order_by("dtks.dtksu_id", "DESC");
		$getStatusTerimaSampel = $this->db->get("trans_penerimaan_labu_darah tpld");
		// $result = $getStatusTerimaSampel->result_array();
		// $last_query = $this->db->last_query();
		// echo '<pre>';var_dump($last_query);echo '</pre>';die();
		if($getStatusTerimaSampel->num_rows() > 0) {
			$rowStatusTerimaSampel = $getStatusTerimaSampel->row();

			// apheresis tidak perlu membaca status terima untuk dilakukan transaksi skrinning
			if($rowStatusTerimaSampel->status_apheresis == '1') {
				$response['valid'] = TRUE;
				$response['msg'] = '';
			} else {
				if(!empty($rowStatusTerimaSampel->dtksu_id)) {
					// DTKSU_STATUS_PENERIMAAN IS '"1"= belum terima,"2"=sudah terima';
					if($rowStatusTerimaSampel->status_penerimaan != '2') { 
						$response['msg'] = "Status sampel darah belum diterima di transaksi penerimaan sampel IMLTD.<br>Skrining darah tidak dapat dilanjutkan.";
					} else {
						$response['valid'] = TRUE;
						$response['msg'] = '';
					}
				} else {
					$response['msg'] = "Sampel darah belum tercatat di transaksi penerimaan sampel IMLTD.<br>Skrining darah tidak dapat dilanjutkan.";
				}
			}
		} else {
			$response['msg'] = 'Data tidak ditemukan';
		}

		return $response;
	}

	public function getDataAlasanCekal( $isCekalPermanen = 0 ){
		$query = $this->db->query("SELECT
			racdd_kode AS \"RACDD_KODE\",
			racdd_nama AS \"RACDD_NAMA\",
			racdd_is_cekal_permanen AS \"RACDD_IS_CEKAL_PERMANEN\",
			racdd_lama_cekal AS \"RACDD_LAMA_CEKAL\"
		FROM ref_alasan_cekal_donor_darah
		WHERE racdd_isaktif = '1' AND racdd_is_cekal_permanen = '{$isCekalPermanen}' ORDER BY racdd_nama ASC");
		return $query;
	}

	public function getDataStatusPencekalan( $noLabu )
	{
		$query = $this->db->query("SELECT
			COALESCE(tsld.tsld_is_cekal,'0') AS \"STATUS_CEKAL\",
			racdd.racdd_nama AS \"ALASAN_CEKAL\",
			racdd.racdd_lama_cekal AS \"LAMA_CEKAL\",
			COALESCE(racdd.racdd_is_cekal_permanen,'0') AS \"IS_CEKAL_PERMANEN\",
			tsld.ref_als_cekal_dnr_drh_racdd_kd AS \"KODE_CEKAL\",
			TO_CHAR(tsld.tsld_tanggal,'DD-MM-YYYY') AS \"TANGGAL_SKRINING\"
		FROM trans_skrining_labu_darah tsld
		INNER JOIN ref_alasan_cekal_donor_darah racdd ON racdd.racdd_kode = tsld.ref_als_cekal_dnr_drh_racdd_kd
		WHERE tsld.tsld_kode_labu = '{$noLabu}' ORDER BY (CASE WHEN racdd.racdd_is_cekal_permanen = '1' THEN 2 ELSE 1 END) DESC");
		return $query;
	}

}
