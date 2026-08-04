<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Penerimaan_sample_darah_model extends MY_Model {
	public function __construct(){
		parent::__construct();
	}


	public function getDataPengirimanSampleDarah( $params = array() )
	{	
		extract($params);

		$where = "";
		if( !empty($idTransaksiPengiriman) ){
			$where .= "AND DTKSU.tr_krm_labu_drh_uptd_tkldu_id = {$idTransaksiPengiriman}";
		}

		if( !empty($idTransaksiPenerimaan) ){
			$where .= " AND TTLDU.ttldu_id = {$idTransaksiPenerimaan}";
		}

		if( !empty($statusPenerimaan) ){
			$where .= " AND DTKSU.dtksu_status_penerimaan = '{$statusPenerimaan}'";
		}
		if( !empty($keyword) ){
			$where .= " AND (DTKSU.dtksu_kode_sample LIKE '%{$keyword}%' OR TPLD.tpld_kode_fisik LIKE '%{$keyword}%')";
		}

		$sql = <<<QUERY
SELECT
	DTKSU.dtksu_id AS "ID_TRANSAKSI",
	DTKSU.tr_krm_labu_drh_uptd_tkldu_id AS "ID_PENGIRIMAN",
	TRIM(COALESCE(MPG.mpg_gelar_depan,'')||' '||TRIM(INITCAP(MPG.mpg_nama))||' '||COALESCE(MPG.mpg_gelar_belakang,'')) AS "NAMA_PEGAWAI_PENGIRIM",
	TPLD.tpld_kode_fisik AS "NO_KANTONG",
	DTKSU.dtksu_kode_sample AS "NO_BARCODE",
	CASE
		WHEN DTKSU.dtksu_sample_edta = '1' THEN 'Ada'
		ELSE 'Tidak Ada'
	END "SAMPLE_EDTA",
	CASE
		WHEN DTKSU.dtksu_volume_sample = '1' THEN 'Penuh'
		WHEN DTKSU.dtksu_volume_sample = '2' THEN 'Kurang'
		WHEN DTKSU.dtksu_volume_sample = '3' THEN 'Kosong'
		ELSE ''
	END "VOLUME_SAMPLE",
	RLKPU.rlpu_nama AS "LOKASI_KIRIM",
	DTKSU.dtksu_jumlah_sample AS "JUMLAH_SAMPLE",
	TKLDU.tkldu_no_dokumen_kirim AS "NO_REG_PENGIRIMAN",
	to_char(TKLDU.tkldu_tgl_dokumen_kirim,'DD-MM-YYYY HH24:MI') AS "TGL_PENGIRIMAN",
	(SELECT
		RGD.rgd_nama
	FROM trans_penerimaan_labu_darah TPLD
	LEFT JOIN trans_med_check_pendonor TMCP ON TMCP.tmcp_id = TPLD.trans_med_checkup_tmcp_id
	LEFT JOIN ref_goldar RGD ON RGD.rgd_kode = TMCP.ref_goldar_rgd_kode
	WHERE TPLD.tpld_kode_labu = DTKSU.dtksu_kode_sample
	) AS "GOLONGAN_DARAH",
	CASE
		WHEN DTKSU.dtksu_status_penerimaan = '1' THEN 0 
		ELSE 1
	END "IS_DTERIMA",
	DTKSU.mst_pegawai_mpg_kode_terima AS "KODE_PEGAWAI_PENERIMA",
	to_char(DTKSU.dtksu_tgl_terima,'DD-MM-YYYY HH24:MI') AS "TGL_TERIMA",
	CASE
		WHEN DTKSU.dtksu_kondisi_sample_terima = '1' THEN 'Baik'
		WHEN DTKSU.dtksu_kondisi_sample_terima = '2' THEN 'Lipemik'
		WHEN DTKSU.dtksu_kondisi_sample_terima = '3' THEN 'Lisis'
		WHEN DTKSU.dtksu_kondisi_sample_terima = '4' THEN 'Tidak ada'
		ELSE ''
	END "KONDISI_SAMPLE",
	CASE
		WHEN DTKSU.dtksu_ket_sample_terima = '1' THEN 'EDTA'
		WHEN DTKSU.dtksu_ket_sample_terima = '2' THEN 'Selang Kantong'
		ELSE ''
	END "KESIMPULAN",
	CASE
		WHEN DTKSU.dtksu_status_penerimaan = '2' THEN 'Sudah diterima'
		WHEN DTKSU.dtksu_status_penerimaan = '1' THEN 'Belum diterima'
		ELSE ''
	END "TEXT_STATUS_TERIMA",
	CASE
		WHEN DTKSU.dtksu_status_penerimaan = '1' THEN 0 
		ELSE 1
	END "STATUS_TERIMA",
	TTLDU.ttldu_no_dokumen_terima AS "NO_DOKUMEN_TERIMA",
	to_char(TTLDU.ttldu_tgl_dokumen_terima,'DD-MM-YYYY HH24:MI') AS "TGL_DOKUMEN_TERIMA",
	TRIM(COALESCE(MPGT.mpg_gelar_depan,'')||' '||TRIM(INITCAP(MPGT.mpg_nama))||' '||COALESCE(MPGT.mpg_gelar_belakang,'')) AS "NAMA_PEGAWAI_PENERIMA",
	TTLDU.ttldu_id AS "ID_PENERIMAAN"
FROM det_tr_kirim_sample_uptd DTKSU
LEFT JOIN trans_kirim_labu_darah_uptd TKLDU ON TKLDU.tkldu_id = DTKSU.tr_krm_labu_drh_uptd_tkldu_id
LEFT JOIN trans_terima_labu_darah_uptd TTLDU ON TTLDU.ttldu_id = DTKSU.tr_trm_labu_drh_uptd_ttldu_id
	AND COALESCE(TTLDU.ttldu_isbatal::text,'0') = '0'
	AND TTLDU.ttldu_jenis_terima = '2'
LEFT JOIN mst_pegawai MPG ON MPG.mpg_kode = TKLDU.mst_pegawai_mpg_kode_kirim
LEFT JOIN ref_lokasi_proses_uptd RLKPU ON RLKPU.rlpu_kode = DTKSU.ref_lok_proses_uptd_rlpu_kode
LEFT JOIN mst_pegawai MPGT ON MPGT.mpg_kode = TTLDU.mst_pegawai_mpg_kode_terima AND TTLDU.ttldu_jenis_terima = '2'
LEFT JOIN trans_penerimaan_labu_darah TPLD ON TPLD.tpld_kode_labu = DTKSU.dtksu_kode_sample
WHERE COALESCE(DTKSU.dtksu_isbatal::text,'0') = '0' 
	{$where}
ORDER BY DTKSU.dtksu_id
QUERY;

$query = $this->db->query($sql);
		return $query;
	}

	public function generateKodePenerimaanSampleDarah( $prefix = '05' ){
		$query = $this->db->query("SELECT
			to_char(CURRENT_DATE,'YYYYMMDD')||LPAD((COUNT(*)+1)::text,4,'0') AS kode_reg_penerimaan
		FROM trans_terima_labu_darah_uptd  WHERE to_char(TTLDU_TGL_DOKUMEN_TERIMA,'YYYY-MM-DD') = to_char(CURRENT_DATE,'YYYY-MM-DD')");
		$row = $query->row();
		return $prefix.$row->kode_reg_penerimaan;
	}

	public function savePenerimaanSampleDarah( $post )
	{
		$this->db->trans_begin();

		$countSampleDiterima = 0;
		if( !empty($post['data_sample']) )
		{
			foreach($post['data_sample'] as $dataSample)
			{
				if( !empty($dataSample['STATUS_TERIMA']) ){
					$countSampleDiterima++;
				}
			}
		}

		if( $countSampleDiterima == 0 ){
			$response = array("status" => 0, "message" => "Silahkan pilih data sample yang akan diterima");
			return $response;
		}

		
		$this->db->set('ttldu_jenis_terima', "2");
		$this->db->set('mst_pegawai_mpg_kode_terima', $post['formdata']['inputKodePetugasPenerimaan']);
		$this->db->set('ttldu_lastupdate', "CURRENT_TIMESTAMP", FALSE);
		$this->db->set('ttldu_userupdate', $this->session->userdata("userid")); 

		if( !empty($post['formdata']['inputIdTransaksiPenerimaan']) )
		{
			$TTLDU_NO_DOKUMEN_TERIMA = $post['formdata']['inputNoRegPenerimaan'];
			$TTLDU_ID = $post['formdata']['inputIdTransaksiPenerimaan'];
			$this->db->where('ttldu_id', $TTLDU_ID);
			$do = $this->db->update('trans_terima_labu_darah_uptd');
		}
		else
		{
			$TTLDU_ID = $this->pg_get_sequence("sc_trans_terima_labu_darah");
			$TTLDU_NO_DOKUMEN_TERIMA = $this->generateKodePenerimaanSampleDarah();

			$this->db->set('ttldu_isbatal', 0); 
			$this->db->set('ttldu_tgl_dokumen_terima', "CURRENT_TIMESTAMP", FALSE); 
			$this->db->set('ttldu_no_dokumen_terima', $TTLDU_NO_DOKUMEN_TERIMA); 
			$this->db->set('ttldu_insertdate', "CURRENT_TIMESTAMP", FALSE); 
			$this->db->set('ttldu_userinsert', $this->session->userdata("userid")); 
			$this->db->set('ttldu_id', $TTLDU_ID);
			$do = $this->db->insert('trans_terima_labu_darah_uptd');
		}

		if( $do )
		{
			if( !empty($post['data_sample']) )
			{
				$listKondisiSample = array("baik" => 1,"lipemik" => 2,"lisis" => 3,"tidak ada" => 4);
				$listKesimpulanSample = array("edta" => 1,"selang kantong" => 2);
				$listStatusTerima = array("sudah diterima" => 1, "belum diterima" => 2);

				foreach($post['data_sample'] as $i => $sample)
				{
					if( !empty($sample['STATUS_TERIMA']) )
					{
						//list($kodeKondisiSample, $namaKondisiSample) = explode(" ~ ",$sample['KONDISI_SAMPLE']);
						//list($kodeKesimpulanSample, $namaKesimpulanSample) = explode(" ~ ",$sample['KESIMPULAN']);
						//list($kodeStatusTerima, $namaStatusTerima) = explode(" ~ ",$sample['STATUS_TERIMA']);
						$kodeKondisiSample = $listKondisiSample[strtolower($sample['KONDISI_SAMPLE'])];
						$kodeKesimpulanSample = $listKesimpulanSample[strtolower($sample['KESIMPULAN'])];
						//$kodeStatusTerima = $listStatusTerima[strtolower($sample['STATUS_TERIMA'])];
						$kodeStatusTerima = ($sample['STATUS_TERIMA'] == 1) ? 2:1;

						$this->db->set('dtksu_status_penerimaan', $kodeStatusTerima); 
						$this->db->set('mst_pegawai_mpg_kode_terima', $post['formdata']['inputKodePetugasPenerimaan']); 
						$this->db->set('dtksu_tgl_terima', "CURRENT_TIMESTAMP", FALSE); 
						$this->db->set('dtksu_lastupdate', "CURRENT_TIMESTAMP", FALSE); 
						$this->db->set('dtksu_userupdate', $this->session->userdata("userid")); 
						$this->db->set('tr_trm_labu_drh_uptd_ttldu_id', $TTLDU_ID); 
						$this->db->set('dtksu_kondisi_sample_terima', $kodeKondisiSample); 
						$this->db->set('dtksu_ket_sample_terima', $kodeKesimpulanSample); 
						
						$this->db->where('dtksu_id', $sample['ID_TRANSAKSI']); 
						$this->db->update('det_tr_kirim_sample_uptd');
					}
				}
			}
		}

		if($do && $this->db->trans_status() == true)
		{
			$this->db->trans_commit();
			$response = array(
				"status" => 1,
				"message" => "Data berhasil disimpan",
				"data" => array(
					"id_transaksi_penerimaan" => $TTLDU_ID,
					"kode_reg_penerimaan" => $TTLDU_NO_DOKUMEN_TERIMA
				)
			);
		}
		else
		{
			$this->db->trans_rollback();
			$response = array(
				"status" => 0,
				"message" => "Gagal menyimpan data. Silahkan ulangi"
			);
		}

		return $response;
	}

	public function saveBatalPenerimaanSample( $idTransaksi, $alasanBatal = "" )
	{
		$this->db->trans_begin();
		$this->db->set("ttldu_isbatal",1);
		$this->db->set("ttldu_ket_batal",$alasanBatal);
		$this->db->set("ttldu_bataldate","CURRENT_TIMESTAMP", FALSE);
		$this->db->set("ttldu_userbatal",$this->session->userdata("userid"));
		$this->db->set("ttldu_lastupdate","CURRENT_TIMESTAMP", FALSE);
		$this->db->set("ttldu_userupdate",$this->session->userdata("userid"));
		$this->db->where("ttldu_id", $idTransaksi);
		$update = $this->db->update("trans_terima_labu_darah_uptd");

		if( $update )
		{
			$this->db->set("dtksu_kondisi_sample_terima","");
			$this->db->set("dtksu_ket_sample_terima","");
			$this->db->set("dtksu_status_penerimaan",1);
			$this->db->set("mst_pegawai_mpg_kode_terima","");
			$this->db->set("dtksu_tgl_terima","");
			$this->db->set("tr_trm_labu_drh_uptd_ttldu_id", "");
			$this->db->where("tr_trm_labu_drh_uptd_ttldu_id", $idTransaksi);
			$this->db->update("det_tr_kirim_sample_uptd");
		}

		if( $this->db->trans_status() === TRUE )
		{
			$this->db->trans_commit();
			$response = array("status" => 1, "message" => "Data penerimaan sample berhasil dibatalkan");
		}
		else
		{
			$this->db->trans_rollback();
			$response = array("status" => 0, "message" => "Gagal membatalkan transaksi");
		}

		return $response;
	}

	public function searchDataPenerimaanSampleDarah( $params )
	{
		$where = "";

		extract($params);
		if( !empty($inputCariNoBarcodePenerimaan) ){
			$clause[] = "DTKS.dtksu_kode_sample = '" .$inputCariNoBarcodePenerimaan. "'";
		} else {

			if( !empty($inputCariTglAwalPenerimaan) && !empty($inputCariTglAkhirPenerimaan) ){
				$tglAwal  = date_reverse($inputCariTglAwalPenerimaan);
				$tglAkhir = date_reverse($inputCariTglAkhirPenerimaan);
				$clause[] = "to_char(TTLDU.ttldu_tgl_dokumen_terima,'YYYY-MM-DD') BETWEEN '{$tglAwal}' AND '{$tglAkhir}'";
			}

			if( !empty($inputCariKodePegawaiPengirim) ){
				$clause[] = "TTLDU.mst_pegawai_mpg_kode_terima = '" .$inputCariKodePegawaiPengirim. "'";
			}

			if( !empty($inputCariNoRegistrasiPenerimaan) ){
				$clause[] = "TTLDU.ttldu_no_dokumen_terima = '" .$inputCariNoRegistrasiPenerimaan. "'";
			}
		}

		if( isset($clause) ){
			$where = " AND " . implode(" AND ", $clause);
		}

		$query = $this->db->query("SELECT
			TTLDU.ttldu_id AS \"ID_PENERIMAAN\",
			MAX(DTKS.tr_krm_labu_drh_uptd_tkldu_id) AS \"ID_PENGIRIMAN\",
			TTLDU.ttldu_no_dokumen_terima AS \"NO_REG_PENERIMAAN\",
			to_char(TTLDU.ttldu_tgl_dokumen_terima,'DD-MM-YYYY HH24:MI') AS \"TGL_PENERIMAAN_SAMPLE\",
			TRIM(COALESCE(MPG.mpg_gelar_depan,'')||' '||TRIM(INITCAP(MPG.mpg_nama))||' '||COALESCE(MPG.mpg_gelar_belakang,'')) AS \"NAMA_PEGAWAI_PENERIMA\",
			(SELECT COUNT(*) FROM det_tr_kirim_sample_uptd WHERE tr_trm_labu_drh_uptd_ttldu_id = TTLDU.ttldu_id) AS \"JML_SAMPLE_DITERIMA\"
		FROM trans_terima_labu_darah_uptd TTLDU
		INNER JOIN mst_pegawai MPG ON MPG.mpg_kode = TTLDU.mst_pegawai_mpg_kode_terima
		LEFT JOIN det_tr_kirim_sample_uptd DTKS ON DTKS.tr_trm_labu_drh_uptd_ttldu_id = TTLDU.ttldu_id
		WHERE COALESCE(TTLDU.ttldu_isbatal::text,'0') = '0'
		AND TTLDU.ttldu_jenis_terima = '2'
		{$where}
		GROUP BY TTLDU.ttldu_id
			,TTLDU.ttldu_no_dokumen_terima
			,TTLDU.ttldu_tgl_dokumen_terima
			,MPG.mpg_gelar_depan
			,MPG.mpg_nama
			,MPG.mpg_gelar_belakang
		HAVING (SELECT COUNT(*) FROM det_tr_kirim_sample_uptd WHERE tr_trm_labu_drh_uptd_ttldu_id = TTLDU.ttldu_id) > 0
		ORDER BY TTLDU.ttldu_tgl_dokumen_terima ASC");
		return $query;
	}

	public function getDataPenerimaanSampleDarah($idTransaksiPenerimaan)
	{	
		$query = $this->db->query("SELECT
			DTKSU.dtksu_id AS ID_TRANSAKSI,
			DTKSU.tr_krm_labu_drh_uptd_tkldu_id AS ID_PENGIRIMAN,
			TRIM(COALESCE(MPG.mpg_gelar_depan,'')||' '||TRIM(INITCAP(MPG.mpg_nama))||' '||COALESCE(MPG.mpg_gelar_belakang,'')) AS NAMA_PEGAWAI_PENGIRIM,
			(SELECT tpld_kode_fisik FROM trans_penerimaan_labu_darah WHERE tpld_kode_labu = DTKSU.dtksu_kode_sample) AS NO_KANTONG,
			DTKSU.dtksu_kode_sample AS NO_BARCODE,
			CASE
				WHEN DTKSU.dtksu_sample_edta = '1' THEN 'Ada'
				ELSE 'Tidak Ada'
			END SAMPLE_EDTA,
			CASE
				WHEN DTKSU.dtksu_volume_sample = '1' THEN 'Penuh'
				WHEN DTKSU.dtksu_volume_sample = '2' THEN 'Kurang'
				WHEN DTKSU.dtksu_volume_sample = '3' THEN 'Kosong'
				ELSE ''
			END VOLUME_SAMPLE,
			RLKPU.rlpu_nama AS LOKASI_KIRIM,
			DTKSU.dtksu_jumlah_sample AS JUMLAH_SAMPLE,
			TKLDU.tkldu_no_dokumen_kirim AS NO_REG_PENGIRIMAN,
			to_char(TKLDU.tkldu_tgl_dokumen_kirim,'DD-MM-YYYY HH24:MI') AS TGL_PENGIRIMAN,
			(SELECT
				RGD.rgd_nama
			FROM trans_penerimaan_labu_darah TPLD
			LEFT JOIN trans_med_check_pendonor TMCP ON TMCP.tmcp_id = TPLD.trans_med_checkup_tmcp_id
			LEFT JOIN ref_goldar RGD ON RGD.rgd_kode = TMCP.ref_goldar_rgd_kode
			WHERE TPLD.tpld_kode_labu = DTKSU.dtksu_kode_sample
			) AS GOLONGAN_DARAH,
			CASE
				WHEN DTKSU.dtksu_status_penerimaan = '1' THEN 0 
				ELSE 1
			END IS_DTERIMA,
			DTKSU.mst_pegawai_mpg_kode_terima AS KODE_PEGAWAI_PENERIMA,
			to_char(DTKSU.dtksu_tgl_terima,'DD-MM-YYYY HH24:MI') AS TGL_TERIMA,
			CASE
				WHEN DTKSU.dtksu_kondisi_sample_terima = '1' THEN 'Baik'
				WHEN DTKSU.dtksu_kondisi_sample_terima = '2' THEN 'Lipemik'
				WHEN DTKSU.dtksu_kondisi_sample_terima = '3' THEN 'Lisis'
				WHEN DTKSU.dtksu_kondisi_sample_terima = '4' THEN 'Tidak ada'
				ELSE ''
			END KONDISI_SAMPLE,
			CASE
				WHEN DTKSU.dtksu_ket_sample_terima = '1' THEN 'EDTA'
				WHEN DTKSU.dtksu_ket_sample_terima = '2' THEN 'Selang Kantong'
				ELSE ''
			END KESIMPULAN,
			CASE
				WHEN DTKSU.dtksu_status_penerimaan = '1' THEN 'Sudah diterima'
				WHEN DTKSU.dtksu_status_penerimaan = '2' THEN 'Belum diterima'
				ELSE ''
			END TEXT_STATUS_TERIMA,
			CASE
				WHEN DTKSU.dtksu_status_penerimaan = '1' THEN 0 
				ELSE 1
			END STATUS_TERIMA,
			TTLDU.ttldu_no_dokumen_terima AS NO_DOKUMEN_TERIMA,
			to_char(TTLDU.ttldu_tgl_dokumen_terima,'DD-MM-YYYY HH24:MI') AS TGL_DOKUMEN_TERIMA,
			TTLDU.ttldu_id AS ID_PENERIMAAN
		FROM det_tr_kirim_sample_uptd DTKSU
		LEFT JOIN trans_kirim_labu_darah_uptd TKLDU ON TKLDU.tkldu_id = DTKSU.tr_krm_labu_drh_uptd_tkldu_id
		LEFT JOIN trans_terima_labu_darah_uptd TTLDU ON TTLDU.ttldu_id = DTKSU.tr_trm_labu_drh_uptd_ttldu_id
			AND COALESCE(TTLDU.ttldu_isbatal::text,'0') = '0'
			AND TTLDU.ttldu_jenis_terima = '2'
		LEFT JOIN mst_pegawai MPG ON MPG.mpg_kode = TKLDU.mst_pegawai_mpg_kode_kirim
		LEFT JOIN ref_lokasi_proses_uptd RLKPU ON RLKPU.rlpu_kode = DTKSU.ref_lok_proses_uptd_rlpu_kode
		WHERE COALESCE(DTKSU.dtksu_isbatal::text,'0') = '0' 
			AND DTKSU.dtksu_status_penerimaan = '2' 
			AND TTLDU.ttldu_id = {$idTransaksiPenerimaan}");
		return $query;
	}

	public function saveBatalSampleDarah($idTransaksi, $idPenerimaan)
	{
		$dbQuery = $this->db->query("SELECT * FROM det_tr_kirim_sample_uptd WHERE tr_trm_labu_drh_uptd_ttldu_id = {$idPenerimaan}");

		$this->db->trans_begin();
		$this->db->set('dtksu_status_penerimaan','1');
		$this->db->set('mst_pegawai_mpg_kode_terima','');
		$this->db->set('dtksu_tgl_terima','');
		$this->db->set('tr_trm_labu_drh_uptd_ttldu_id','');
		$this->db->set('dtksu_lastupdate','CURRENT_TIMESTAMP', FALSE);
		$this->db->set('dtksu_userupdate',$this->session->userdata('userid'));
		$this->db->where('dtksu_id', $idTransaksi);
		$update = $this->db->update('det_tr_kirim_sample_uptd');

		if($update)
		{
			if( $dbQuery->num_rows() == 1 )
			{
				$this->db->set('ttldu_isbatal','1');
				$this->db->set('ttldu_ket_batal','Batal sample darah');
				$this->db->set('ttldu_bataldate','CURRENT_TIMESTAMP', FALSE);
				$this->db->set('ttldu_userbatal', $this->session->userdata('userid'));
				$this->db->where('ttldu_id', $idPenerimaan);
				$this->db->update('trans_terima_labu_darah_uptd');
			}
		}


		if($update && $this->db->trans_status() === TRUE)
		{
			$this->db->trans_commit();
			$response = array("status" => 1,"message" => "Data sample berhasil dibatalkan");
		}else{
			$this->db->trans_rollback();
			$response = array("status" => 0,"message" => "Gagal membatalkan data sample darah");
		}
		return $response;
	}
}