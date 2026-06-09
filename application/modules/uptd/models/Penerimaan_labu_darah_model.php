<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Penerimaan_labu_darah_model extends MY_Model {
	public function __construct(){
		parent::__construct();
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
	public function getDataKantongDarah( $params = array() )
	{
		extract($params);
		$where = "";
		if( !empty($idTransaksiPengiriman) ){
			$where .= " and dtkldu.tr_krm_labu_drh_uptd_tkldu_id = {$idTransaksiPengiriman}";
		}

		if( !empty($idTransaksiPenerimaan) ){
			$where .= " and dtkldu.tr_trm_labu_drh_uptd_ttldu_id = {$idTransaksiPenerimaan}";
		}

		if( !empty($statusPenerimaan) ){
			$where .= " and coalesce(dtkldu.dtkldu_status_penerimaan::text,'1') = '{$statusPenerimaan}'";
		}

		if( !empty($keyword) ){
			
			if( empty($idTransaksiPenerimaan) ){
				$whereIsTerima = " and dtkldu.tr_trm_labu_drh_uptd_ttldu_id is null";
			}else{
				$whereIsTerima = " and dtkldu.tr_trm_labu_drh_uptd_ttldu_id is not null";
			}
			$where .= " and (dtkldu.dtkldu_kode_labu like '%{$keyword}%' or dtkldu.dtkldu_kode_fisik like '%{$keyword}%')";
		}

		$query = $this->db->query("select
		 	dtkldu.dtkldu_id as id_transaksi,
		 	tkldu.tkldu_id as id_pengiriman,
		 	tkldu.tkldu_no_dokumen_kirim as no_reg_pengiriman,
		 	to_char(tkldu.tkldu_tgl_dokumen_kirim,'dd-mm-yyyy hh24:mi') as tgl_pengiriman,
		 	trim(COALESCE(mpg.mpg_gelar_depan,'')||' '||trim(initcap(mpg.mpg_nama))||' '||COALESCE(mpg.mpg_gelar_belakang,'')) as nama_pegawai_pengirim,
		 	dtkldu.dtkldu_kode_fisik as no_kantong,
		 	dtkldu.dtkldu_kode_labu as no_barcode,
		 	CASE
		 		when dtkldu.dtkldu_kondisi_kemasan = '1' then 'Baik'
		 		when dtkldu.dtkldu_kondisi_kemasan = '2' then 'Rusak'
		 		ELSE ''
		 	END kondisi_kemasan_kirim,
		 	CASE
		 		when dtkldu.dtkldu_kondisi_kemasan_terima = '1' then 'Baik'
		 		when dtkldu.dtkldu_kondisi_kemasan_terima = '2' then 'Rusak'
		 		ELSE ''
		 	END kondisi_kemasan_terima,
		 	CASE
		 		when dtkldu.dtkldu_rhesus = '1' then 'Positif'
		 		when dtkldu.dtkldu_rhesus = '2' then 'Negatif'
		 		ELSE ''
		 	END rhesus,
		 	CASE
		 		when coalesce(dtkldu.dtkldu_status_penerimaan::text,'1') = '1' then 'Belum diterima'
		 		when coalesce(dtkldu.dtkldu_status_penerimaan::text,'2') = '2' then 'Sudah diterima'
		 		ELSE ''
		 	END text_status_penerimaan,
		 	CASE
		 		when coalesce(dtkldu.dtkldu_status_penerimaan::text,'1') = '1' then '0'
		 		when coalesce(dtkldu.dtkldu_status_penerimaan::text,'2') = '2' then '1'
		 		ELSE '0'
		 	END status_penerimaan,
		 	rjd.rjdrh_nama as jenis_komponen,
		 	rjku.rjku_nama as jenis_kantong,
		 	rgd.rgd_nama as golongan_darah,
		 	-- nvl2(rvld.rvlb_nama,to_char(tpld.tpld_volume_lain)||' ml',rvld2.rvlb_nama) as volume_darah,
		 	coalesce( rvld.rvlb_nama, tpld.tpld_volume_lain::text || ' ml', rvld2.rvlb_nama ) as volume_darah,
		 	ttldu.ttldu_no_dokumen_terima as no_reg_penerimaan,
		 	to_char(ttldu.ttldu_tgl_dokumen_terima,'dd-mm-yyyy hh24:mi') as tgl_penerimaan,
		 	ttldu.mst_pegawai_mpg_kode_terima as kode_pegawai_penerima,
		 	trim(concat(mpgt.mpg_gelar_depan,' ',trim(initcap(mpgt.mpg_nama)),' ',mpgt.mpg_gelar_belakang)) as nama_pegawai_penerima,
		 	dtkldu.dtkldu_suhu_kemasan_terima::int as suhu_kemasan_terima,
		 	dtkldu.tr_trm_labu_drh_uptd_ttldu_id as id_penerimaan
		from det_tr_kirim_labu_darah_uptd dtkldu
		left join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
		left join trans_terima_labu_darah_uptd ttldu on ttldu.ttldu_id = dtkldu.tr_trm_labu_drh_uptd_ttldu_id
			and coalesce(ttldu.ttldu_isbatal::text,'0') = '0'
			and ttldu.ttldu_jenis_terima = '1'
		left join mst_pegawai mpg on mpg.mpg_kode = tkldu.mst_pegawai_mpg_kode_kirim
		left join ref_lokasi_proses_uptd rlkpu on rlkpu.rlpu_kode = dtkldu.ref_lok_proses_uptd_rlpu_kode
		left join ref_jenis_darah rjd on rjd.rjdrh_kode = dtkldu.ref_jenis_darah_rjdrh_kode
		left join ref_jenis_kantong_uptd rjku on rjku.rjku_kode = dtkldu.ref_jns_kant_uptd_rjku_kode
		left join ref_goldar rgd on rgd.rgd_kode = dtkldu.ref_goldar_rgd_kode
		left join ref_volume_labu_darah rvld on rvld.rvlb_kode = dtkldu.ref_volume_labu_drh_rvlb_kd
		left join mst_pegawai mpgt on mpgt.mpg_kode = ttldu.mst_pegawai_mpg_kode_terima
		left join trans_penerimaan_labu_darah tpld on tpld.tpld_kode_labu = dtkldu.dtkldu_kode_labu
		left join ref_volume_labu_darah rvld2 on rvld2.rvlb_kode = tpld.ref_volume_labu_drh_rvlb_kd
		where coalesce(dtkldu.dtkldu_isbatal::text,'0') = '0'
		{$where}
		order by tkldu.tkldu_id asc");
		return $query;
	}

	public function savePenerimaanKantongDarah( $postdata = array() )
	{	

		$listLabuDiterima = array();
		if( !empty($postdata['data_kantong']) ){
			foreach($postdata['data_kantong'] as $kantong){
				if( $kantong['status_penerimaan'] == 1 ){
					$listLabuDiterima[] = $kantong;
				}
			}
		}

		if( count($listLabuDiterima) == 0 ){
			$response = array(
				"status" => 0,
				"message" => "Silahkan checklist data kantong yang akan diterima"
			);
			return $response;
		}

		$this->db->trans_begin();
		$this->db->set('ttldu_jenis_terima', "1"); 
		if( !empty($postdata['formdata']['inputKodePetugasPenerimaan'])){
			$this->db->set('mst_pegawai_mpg_kode_terima', $postdata['formdata']['inputKodePetugasPenerimaan']); 
		}
		$this->db->set('ttldu_lastupdate', "NOW()", FALSE); 
		$this->db->set('ttldu_userupdate', $this->session->userdata("userid")); 

		if( !empty($postdata['formdata']['inputIdTransaksiPenerimaan']) )
		{
			$TTLDU_NO_DOKUMEN_TERIMA = $postdata['formdata']['inputNoRegPenerimaan'];
			$TTLDU_ID = $postdata['formdata']['inputIdTransaksiPenerimaan'];
			$this->db->where('ttldu_id', $TTLDU_ID);
			$saveData = $this->db->update('trans_terima_labu_darah_uptd');
		}
		else
		{
			$TTLDU_ID = $this->ora_get_sequence("sc_trans_terima_labu_darah");
			$TTLDU_NO_DOKUMEN_TERIMA = $this->generateKodePenerimaanLabuDarah();

			$this->db->set('ttldu_isbatal', 0); 
			$this->db->set('ttldu_tgl_dokumen_terima', "NOW()", FALSE); 
			$this->db->set('ttldu_no_dokumen_terima', $TTLDU_NO_DOKUMEN_TERIMA); 
			$this->db->set('ttldu_insertdate', "NOW()", FALSE); 
			$this->db->set('ttldu_userinsert', $this->session->userdata("userid")); 
			$this->db->set('ttldu_id', $TTLDU_ID);
			$saveData = $this->db->insert('trans_terima_labu_darah_uptd');
		}

		if( $saveData )
		{
			$listKondisiKantong = array("baik" => 1, "rusak" => 2);
			foreach($listLabuDiterima as $kantongDiterima)
			{
				$kondisiKantong = $listKondisiKantong[strtolower($kantongDiterima['kondisi_kemasan_terima'])];
				$kodeStatusTerima = ($kantongDiterima['status_penerimaan'] == 1) ? 2:1;
				
				// Convert empty string to NULL for numeric field
				$suhuKemasanTerima = (!empty($kantongDiterima['suhu_kemasan_terima']) && $kantongDiterima['suhu_kemasan_terima'] !== '') 
					? $kantongDiterima['suhu_kemasan_terima'] 
					: NULL;

				$this->db->set('tr_trm_labu_drh_uptd_ttldu_id', $TTLDU_ID); 
				$this->db->set('dtkldu_kondisi_kemasan_terima', $kondisiKantong); 
				$this->db->set('dtkldu_suhu_kemasan_terima', $suhuKemasanTerima); 
				$this->db->set('mst_pegawai_mpg_kode_terima', $postdata['formdata']['inputKodePetugasPenerimaan']); 
				$this->db->set('dtkldu_tgl_terima', 'NOW()', FALSE); 
				$this->db->set('dtkldu_status_penerimaan', $kodeStatusTerima); 
				$this->db->set('dtkldu_lastupdate', 'NOW()', FALSE); 
				$this->db->set('dtkldu_userupdate', $this->session->userdata("userid")); 
				$this->db->where('dtkldu_id', $kantongDiterima['id_transaksi']); 
				$this->db->update('det_tr_kirim_labu_darah_uptd');
			}
		}

		if( $this->db->trans_status() === TRUE )
		{
			$this->db->trans_commit();
			$response = array(
				"status" => 1,
				"message" => "Berhasil simpan data",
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
				"message" => "Gagal menyimpan data. Silahkan ulangi kembali"
			);
		}
		return $response;
	}

	public function generateKodePenerimaanLabuDarah( $prefix = '06' ){
		$query = $this->db->query("
		    select 
		        to_char(now(), 'yyyymmdd') || lpad((count(*) + 1)::text, 4, '0') as kode_reg_penerimaan
		    from trans_terima_labu_darah_uptd
		    where ttldu_tgl_dokumen_terima::date = now()::date
		");
		$row = $query->row();
		return $prefix . $row->kode_reg_penerimaan;

	}

	public function searchDataPenerimaanKantongDarah( $params )
	{
		$where = "";

		extract($params);

		if( !empty($inputCariNoBarcodePenerimaan) ) {
			$clause[] = "dtkl.dtkldu_kode_labu = '" .$inputCariNoBarcodePenerimaan. "'";
		} else {
			if( !empty($inputCariTglAwalPenerimaan) && !empty($inputCariTglAkhirPenerimaan) ){
				$tglAwal  = $this->dateReverse($inputCariTglAwalPenerimaan);
				$tglAkhir = $this->dateReverse($inputCariTglAkhirPenerimaan);
				$clause[] = "to_char(ttldu.ttldu_tgl_dokumen_terima,'yyyy-mm-dd') BETWEEN '{$tglAwal}' AND '{$tglAkhir}'";
			}

			if( !empty($inputCariKodePegawaiPengirim) ){
				$clause[] = "ttldu.mst_pegawai_mpg_kode_terima = '" .$inputCariKodePegawaiPengirim. "'";
			}

			if( !empty($inputCariNoRegistrasiPenerimaan) ){
				$clause[] = "ttldu.ttldu_no_dokumen_terima = '" .$inputCariNoRegistrasiPenerimaan. "'";
			}
		}

		if( isset($clause) ){
			$where = " AND " . implode(" AND ", $clause);
		}

		$query = $this->db->query("select
			ttldu.ttldu_id as id_penerimaan,
			ttldu.ttldu_no_dokumen_terima as no_reg_penerimaan,
			to_char(ttldu.ttldu_tgl_dokumen_terima,'dd-mm-yyyy hh24:mi') as tgl_penerimaan_kantong,
			trim( concat(mpg.mpg_gelar_depan,' ',trim(initcap(mpg.mpg_nama)),' ',mpg.mpg_gelar_belakang) ) as nama_pegawai_penerima,
			(select count(*) from det_tr_kirim_labu_darah_uptd where tr_trm_labu_drh_uptd_ttldu_id = ttldu.ttldu_id) as jml_kantong_diterima
		from trans_terima_labu_darah_uptd ttldu 
		inner join mst_pegawai mpg on mpg.mpg_kode = ttldu.mst_pegawai_mpg_kode_terima
		left join det_tr_kirim_labu_darah_uptd dtkl on ttldu.ttldu_id = tr_trm_labu_drh_uptd_ttldu_id
		where coalesce(ttldu.ttldu_isbatal::text,'0') = '0' 
			and ttldu.ttldu_jenis_terima = '1'
			{$where}
		group by
			ttldu.ttldu_id
			,ttldu.ttldu_no_dokumen_terima
			,ttldu.ttldu_tgl_dokumen_terima
			,mpg.mpg_gelar_depan
			,mpg.mpg_nama
			,mpg.mpg_gelar_belakang
		order by ttldu.ttldu_tgl_dokumen_terima asc");
		return $query;
	}

	public function saveBatalTransaksiPenerimaanLabu( $idTransaksi, $alasanBatal = "" )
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
			$this->db->set('dtkldu_kondisi_kemasan_terima', NULL);
			$this->db->set('dtkldu_suhu_kemasan_terima', NULL);
			$this->db->set('dtkldu_status_penerimaan', 1); 
			$this->db->set('mst_pegawai_mpg_kode_terima', ''); 
			$this->db->set('dtkldu_tgl_terima', 'NULL', false); 
			$this->db->set('dtkldu_lastupdate', 'CURRENT_TIMESTAMP', FALSE); 
			$this->db->set('dtkldu_userupdate', $this->session->userdata("userid")); 
			$this->db->set('tr_trm_labu_drh_uptd_ttldu_id', null);  
			$this->db->where('tr_trm_labu_drh_uptd_ttldu_id', $idTransaksi); 
			$this->db->update('det_tr_kirim_labu_darah_uptd');
		}

		if( $this->db->trans_status() === TRUE )
		{
			$this->db->trans_commit();
			$response = array("status" => 1, "message" => "Data penerimaan kantong berhasil dibatalkan");
		}
		else
		{
			$this->db->trans_rollback();
			$response = array("status" => 0, "message" => "Gagal membatalkan transaksi");
		}

		return $response;
	}

	public function saveBatalLabuDarah($idTransaksi, $idPenerimaan)
	{
		$dbQuery = $this->db->query("SELECT * FROM det_tr_kirim_labu_darah_uptd WHERE tr_trm_labu_drh_uptd_ttldu_id = {$idPenerimaan}");

		$this->db->trans_begin();
		$this->db->set('dtkldu_suhu_kemasan_terima',NULL);
		$this->db->set('dtkldu_kondisi_kemasan_terima',NULL);
		$this->db->set('dtkldu_status_penerimaan', '1'); // '1' = Belum diterima (batal penerimaan) 
		$this->db->set('mst_pegawai_mpg_kode_terima', NULL); 
		$this->db->set('dtkldu_tgl_terima', NULL); // Reset tanggal terima to NULL 
		$this->db->set('dtkldu_lastupdate', 'CURRENT_TIMESTAMP', FALSE); 
		$this->db->set('dtkldu_userupdate', $this->session->userdata("userid")); 
		$this->db->set('tr_trm_labu_drh_uptd_ttldu_id', NULL);  
		$this->db->where('dtkldu_id', $idTransaksi); 
		$update = $this->db->update('det_tr_kirim_labu_darah_uptd');

		if($update)
		{
			if( $dbQuery->num_rows() == 1 )
			{
				$this->db->set('ttldu_isbatal','1');
				$this->db->set('ttldu_ket_batal','Batal kantong darah');
				$this->db->set('ttldu_bataldate','CURRENT_TIMESTAMP', FALSE);
				$this->db->set('ttldu_userbatal', $this->session->userdata('userid'));
				$this->db->where('ttldu_id', $idPenerimaan);
				$this->db->update('trans_terima_labu_darah_uptd');
			}
		}


		if($update && $this->db->trans_status() === TRUE)
		{
			$this->db->trans_commit();
			$response = array("status" => 1,"message" => "Data kantong berhasil dibatalkan");
		}else{
			$this->db->trans_rollback();
			$response = array("status" => 0,"message" => "Gagal membatalkan data kantong darah");
		}
		return $response;
	}

}