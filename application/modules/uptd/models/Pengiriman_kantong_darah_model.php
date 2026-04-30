<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pengiriman_kantong_darah_model extends MY_Model {
	public function __construct(){
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}

	public function get_detailkantong_darah( $params = array() ){
		$barcode = $params['barcode'];

		if( empty($barcode) ){
			return array(
				"status" => 0,
				"data" => null,
				"message" => "silahkan masukkan kode barcode"
			);
		}

		$query = $this->db->query("select
			tpld.tpld_kode_labu as kode_barcode,
			tpld.tpld_kode_fisik as no_kantong,
			rjd.rjdrh_nama as jenis_darah,
			tpld.ref_jenis_darah_rjdrh_kode as kode_jenis_darah,
			rgd.rgd_nama as golongan_darah,
			tmcp.ref_goldar_rgd_kode as kode_golongan_darah,
			coalesce(rvld.rvlb_nama::text,tpld.tpld_volume_lain::text) as volume_darah,
			tpld.ref_volume_labu_drh_rvlb_kd as kode_volume_darah,
			rjku.rjku_nama as jenis_kantong,
			tpld.ref_jns_kant_uptd_rjku_kode as kode_jenis_kantong,
			tpld.mst_barang_mb_kode as kode_barang,
			tpld.tpld_rhesus as rhesus,
			tmcp.ref_goldar_rgd_kode,
			tmcp.tmcp_status_diterima_labu as status_diterima
		from trans_penerimaan_labu_darah tpld
		left join ref_jenis_darah rjd on rjd.rjdrh_kode = tpld.ref_jenis_darah_rjdrh_kode
		left join ref_jenis_kantong_uptd rjku on rjku.rjku_kode = tpld.ref_jns_kant_uptd_rjku_kode
		left join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.dtkldu_kode_labu = tpld.tpld_kode_labu
			and coalesce(dtkldu.dtkldu_isbatal::text,'0') = '0'
		left join trans_med_check_pendonor tmcp on tmcp.tmcp_id = tpld.trans_med_checkup_tmcp_id
		left join ref_goldar rgd on rgd.rgd_kode = tmcp.ref_goldar_rgd_kode
		left join ref_volume_labu_darah rvld on rvld.rvlb_kode = tmcp.ref_volume_labu_drh_rvlb_kd
		where tpld.tpld_kode_labu = '{$barcode}'
		and coalesce(tpld.tpld_is_batal::text,'0') = '0'
		and tpld.tpld_status_labu in ('1','4')
		and dtkldu.tr_krm_labu_drh_uptd_tkldu_id is null");

		if( $query->num_rows() > 0 ){
			$rowdata = $query->row();
			$response = array(
				"status" 	=> 1,
				"message" 	=> "data ditemukan",
				"data" 		=> $rowdata
			);
		}
		else
		{
			$response = array(
				"status" 	=> 0,
				"message" 	=> "data kantong darah tidak ditemukan atau kantong darah sudah pernah dikirim",
				"data" 		=> array()
			);
		}
		return $response;
	}

	public function get_pegawai_pengirim( $params = array() )
	{
		$query = $this->db->query("SELECT
		    mpg_kode AS kode_pegawai,
		    TRIM(
		        COALESCE(mpg_gelar_depan, '') || ' ' ||
		        TRIM(INITCAP(mpg_nama)) || ' ' ||
		        COALESCE(mpg_gelar_belakang, '')
		    ) AS nama_pegawai
		FROM mst_pegawai
		WHERE mpg_isaktif = '1'
		  AND mst_smf_msmf_kode IS NULL
		ORDER BY TRIM(INITCAP(mpg_nama)) ASC
		");
		return $query;
	}

	public function get_lokasi_pengiriman()
	{
		$query = $this->db->query("
		    SELECT 
		        rlpu_kode AS kode_lokasi,
		        rlpu_nama AS nama_lokasi
		    FROM ref_lokasi_proses_uptd
		    WHERE COALESCE(rlpu_isaktif, '0') = '1'
		    ORDER BY rlpu_nama ASC
		");
		return $query;

	}

	public function save_pengiriman_kantong_darah( $postdata )
	{

		if( !empty($postdata) )
		{
			$this->db->trans_begin();
			$this->db->set('tkldu_is_kirim_labu', $postdata['formdata']['inputIsKirimLabu']); 
			$this->db->set('tkldu_is_kirim_sample', $postdata['formdata']['inputIsKirimLabu']); 
			$this->db->set('mst_pegawai_mpg_kode_kirim', $postdata['formdata']['inputKodePetugasPengiriman']); 
			$this->db->set('tkldu_lastupdate', 'current_timestamp', false); 
			$this->db->set('tkldu_userupdate', $this->session->userdata('userid'));
			$this->db->set('tkldu_isbatal',0);
			

			if( !empty($postdata['formdata']['inputIsFinalTransaksi']) && $postdata['formdata']['inputIsFinalTransaksi'] == 1 ){
				$this->db->set('tkldu_isfinal', 1);
			}else{
				$this->db->set('tkldu_isfinal', 0);
			}
			
			if( empty($postdata['formdata']['inputIdTransaksi']) )
			{
				$tkldu_id = $this->ora_get_sequence("sc_kirim_labu_darah");
				$kode_pengiriman = $this->generate_kode_registrasi_pengiriman();

				$this->db->set('tkldu_tgl_dokumen_kirim', "current_timestamp", false); 
				$this->db->set('tkldu_no_dokumen_kirim', $kode_pengiriman); 
				$this->db->set('tkldu_insertdate', 'current_timestamp', false); 
				$this->db->set('tkldu_userinsert', $this->session->userdata('userid')); 
				
				$this->db->set('tkldu_id', $tkldu_id); 
				$save_pengiriman = $this->db->insert('trans_kirim_labu_darah_uptd');
			}
			else
			{
				$tkldu_id =  $postdata['formdata']['inputIdTransaksi'];
				$this->db->where('tkldu_id', $tkldu_id); 
				$save_pengiriman = $this->db->update('trans_kirim_labu_darah_uptd');
			}

			if( !empty($postdata['data_kantong']) )
			{
				foreach($postdata['data_kantong'] as $kantong)
				{
					if( empty($kantong['no_barcode']) ){
						continue;
					}

					$list_kondisi_kemasan = array(
						"baik" => 1,
						"rusak" => 2
					);

					$kondisi_kemasan = $list_kondisi_kemasan[strtolower(trim($kantong['kondisi_kantong']))];

					$kode_lokasi_kirim_labu = "06";
					// if( !empty($kantong['lokasi_kirim']) ){
					// 	list($kode_lokasi_kirim_labu,$nama_lokasi_kirim) = explode(" ~ ", $kantong['lokasi_kirim']);
					// }

					$this->db->set('tr_krm_labu_drh_uptd_tkldu_id', $tkldu_id);
					$this->db->set('mst_barang_mb_kode', $kantong['kode_barang']);
					$this->db->set('dtkldu_kode_labu', $kantong['no_barcode']);
					$this->db->set('dtkldu_kode_fisik', $kantong['no_kantong']);
					$this->db->set('ref_goldar_rgd_kode', $kantong['kode_golongan_darah']);
					$this->db->set('dtkldu_rhesus', $kantong['rhesus']);
					$this->db->set('ref_jenis_darah_rjdrh_kode', $kantong['kode_jenis_darah']);
					$this->db->set('ref_volume_labu_drh_rvlb_kd', !empty($kantong['kode_volume_darah']) ? $kantong['kode_volume_darah'] : NULL);
					$this->db->set('ref_jns_kant_uptd_rjku_kode', $kantong['kode_jenis_kantong']);
					$this->db->set('dtkldu_kondisi_kemasan', $kondisi_kemasan);
					$this->db->set('dtkldu_suhu_kemasan', !empty($kantong['suhu_kantong']) ? $kantong['suhu_kantong'] : NULL); 
					$this->db->set('ref_lok_proses_uptd_rlpu_kode', $kode_lokasi_kirim_labu); 
					$this->db->set('dtkldu_lastupdate', 'current_timestamp', false); 
					$this->db->set('dtkldu_userupdate', $this->session->userdata("userid")); 
					$this->db->set('dtkldu_isbatal',0);

					if( empty($kantong['id_transaksi']) )
					{
						$dtkldu_id = $this->ora_get_sequence("sc_det_kirim_labu_darah");
						$this->db->set('dtkldu_status_penerimaan',1);
						$this->db->set('dtkldu_insertdate', 'current_timestamp', false); 
						$this->db->set('dtkldu_userinsert', $this->session->userdata("userid")); 
						$this->db->set('dtkldu_id', $dtkldu_id);
						$this->db->insert('det_tr_kirim_labu_darah_uptd');
					}
					else
					{
						$dtkldu_id = $kantong['id_transaksi'];
						$this->db->where('dtkldu_id', $dtkldu_id);
						$this->db->update('det_tr_kirim_labu_darah_uptd');
					}
				}
			}

			if( !empty($postdata['data_sample']) )
			{
				foreach($postdata['data_sample'] as $sample)
				{
					if( empty($sample['no_barcode']) ){
						continue;
					}

					$list_sample_edta = array(
						"ada" => 1,
						"tidak ada" => 2
					);

					$list_volume_sample = array(
						"penuh" => 1,
						"kurang" => 2,
						"kosong" => 3
					);

					$sample_edta = $list_sample_edta[strtolower(trim($sample['sample_edta']))];
					$volume_sample =  $list_volume_sample[strtolower(trim($sample['volume_sample']))];

					$kode_lokasi_kirim_sample = "05";
					// if( !empty($sample['lokasi_kirim']) ){
					// 	list($kode_lokasi_kirim_sample,$nama_lokasi_kirim) = explode(" ~ ", $sample['lokasi_kirim']);
					// }

					$this->db->set('tr_krm_labu_drh_uptd_tkldu_id', $tkldu_id);
					$this->db->set('dtksu_kode_sample', $sample['no_barcode']);
					$this->db->set('dtksu_sample_edta', $sample_edta);
					$this->db->set('dtksu_volume_sample', $volume_sample);
					$this->db->set('dtksu_jumlah_sample', !empty($sample['jml_tabung_sample']) ? $sample['jml_tabung_sample'] : NULL); 
					$this->db->set('ref_lok_proses_uptd_rlpu_kode', $kode_lokasi_kirim_sample); 
					$this->db->set('dtksu_status_penerimaan', '1'); 
					$this->db->set('dtksu_lastupdate','current_timestamp', false); 
					$this->db->set('dtksu_userupdate', $this->session->userdata('userid')); 
					$this->db->set('dtksu_lokasi_kirim','1');
					$this->db->set('dtksu_isbatal',0);

					if( empty($sample['id_transaksi']) )
					{
						$dtksu_id = $this->ora_get_sequence("sc_det_kirim_sample");
						$this->db->set('dtksu_insertdate', 'current_timestamp', false); 
						$this->db->set('dtksu_userinsert', $this->session->userdata('userid')); 
						$this->db->set('dtksu_id', $dtksu_id);
						$this->db->insert('det_tr_kirim_sample_uptd');
					}
					else
					{
						$dtksu_id = $sample['id_transaksi'];
						$this->db->where('dtksu_id', $dtksu_id);
						$this->db->update('det_tr_kirim_sample_uptd');
					}
				}
			}

			if( $save_pengiriman && $this->db->trans_status() === true )
			{
				$this->db->trans_commit();
				$response = array(
					"status" => 1,
					"message" => "berhasil simpan data",
					"id_transaksi" => $tkldu_id
				);
			}
			else
			{
				$this->db->trans_rollback();
				$response = array(
					"status" => 0,
					"message" => "gagal simpan data. silahkan ulangi kembali",
					"id_transaksi" => null
				);
			}
		}
		else
		{
			$response = array(
					"status" => 0,
					"message" => "gagal simpan data. invalid postdata",
					"id_transaksi" => null
				);
		}

		return $response;
	}

	public function generate_kode_registrasi_pengiriman( $prefix = "06" )
	{
		$query = $this->db->query("select 
			to_char(current_timestamp,'yyyymmdd')||lpad((count(*)+1)::text,4,'0') as kode_reg_pengiriman 
		from trans_kirim_labu_darah_uptd  where to_char(tkldu_tgl_dokumen_kirim,'yyyy-mm-dd') = to_char(current_timestamp,'yyyy-mm-dd')");
		$row = $query->row();
		return $prefix.$row->kode_reg_pengiriman;
	}

	public function search_data_transaksi_pengiriman( $params = array() )
	{
		$where = $where_outer = "";
		extract($params);


		if( !empty($params['inputCariNoBarcodePengiriman']) ){
			$clause[] = "dtkl.dtkldu_kode_labu = '{$inputCariNoBarcodePengiriman}'";
		} else {
			if( !empty($params['inputCariTglAwalPengiriman']) && !empty($params['inputCariTglAkhirPengiriman']) ){
				$tgl_awal  = date_reverse($inputCariTglAwalPengiriman);
				$tgl_akhir = date_reverse($inputCariTglAkhirPengiriman);
				$clause[] = "to_char(tkldu.tkldu_tgl_dokumen_kirim,'yyyy-mm-dd') between '{$tgl_awal}' and '{$tgl_akhir}'";
			}

			if( !empty($params['inputCariKodePegawaiPengirim']) && $params['inputCariKodePegawaiPengirim'] != "..." ){
				$clause[] = "tkldu.mst_pegawai_mpg_kode_kirim = '{$inputCariKodePegawaiPengirim}'";
			}

			if( !empty($params['inputCariNoRegistrasiPengiriman']) ){
				$clause[] = "tkldu.tkldu_no_dokumen_kirim = '{$inputCariNoRegistrasiPengiriman}'";
			}

			if( !empty($params['inputIdTransaksi']) ){
				$clause[] = "tkldu.tkldu_id = '{$inputIdTransaksi}'";
			}
		}


		if( isset($params['isFinal']) ){
			$clause[] = "tkldu.tkldu_isfinal = '" .$params['isFinal']. "'";
		}

		if( isset($clause) ){
			$where = " and " . implode(" and ", $clause);
		}

		if( isset($outer_clause) ){
			$where_outer = " and " . implode(" and ", $outer_clause);
		}

		$where_is_terima = "";
		if( !empty($params["isTerima"]) ){
			$clause_is_terima[] = "tbl.\"COUNT_LABU_DITERIMA\" < tbl.\"JML_LABU\"";
		}

		if( !empty($params["isTerimaSample"]) ){
			$clause_is_terima[] = "tbl.\"COUNT_SAMPLE_DITERIMA\" < tbl.\"COUNT_SAMPLE\"";
		}

		if( isset($clause_is_terima) ){
			$where_is_terima = " where " . implode(" and ", $clause_is_terima);
		}

		$query = $this->db->query("select tbl.* from(select
			tkldu.tkldu_id AS \"TKLDU_ID\",
			tkldu.tkldu_no_dokumen_kirim AS \"NO_DOKUMEN\",
			to_char(tkldu.tkldu_tgl_dokumen_kirim,'dd-mm-yyyy hh24:mi') AS \"TGL_KIRIM\",
			tkldu.tkldu_is_kirim_labu AS \"IS_KIRIM_LABU\",
			tkldu.tkldu_is_kirim_sample AS \"IS_KIRIM_SAMPLE\",
			tkldu.mst_pegawai_mpg_kode_kirim AS \"KODE_PEGAWAI\",
			TRIM(COALESCE(mpg.mpg_gelar_depan,'')||' '||TRIM(INITCAP(mpg.mpg_nama))||' '||COALESCE(mpg.mpg_gelar_belakang,'')) AS \"NAMA_PEGAWAI\",
			coalesce(tkldu.tkldu_isfinal::text,'0') AS \"IS_FINAL\",
			(select count(*) from det_tr_kirim_labu_darah_uptd where tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id and coalesce(dtkldu_isbatal::text,'0') = '0') AS \"JML_LABU\",
			(select sum(dtksu_jumlah_sample) from det_tr_kirim_sample_uptd where tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id and coalesce(dtksu_isbatal::text,'0') = '0')::integer AS \"JML_SAMPLE\",
			(select count(*) from det_tr_kirim_sample_uptd where tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id and coalesce(dtksu_isbatal::text,'0') = '0')::integer AS \"COUNT_SAMPLE\",
			(select count(*) from det_tr_kirim_sample_uptd where tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id and coalesce(dtksu_isbatal::text,'0') = '0' and dtksu_status_penerimaan = '2')::integer AS \"COUNT_SAMPLE_DITERIMA\",
			(select count(*) from det_tr_kirim_labu_darah_uptd where tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id and coalesce(dtkldu_isbatal::text,'0') = '0' and dtkldu_status_penerimaan = '2')::integer AS \"COUNT_LABU_DITERIMA\"
		from trans_kirim_labu_darah_uptd tkldu
		inner join mst_pegawai mpg on mpg.mpg_kode = tkldu.mst_pegawai_mpg_kode_kirim
		left join det_tr_kirim_labu_darah_uptd dtkl on dtkl.tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id 
			and coalesce(dtkl.dtkldu_isbatal::text,'0') = '0'
		left join det_tr_kirim_sample_uptd dtks on dtks.tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id 
			and coalesce(dtks.dtksu_isbatal::text,'0') = '0' 
			and dtks.dtksu_kode_sample = dtkl.dtkldu_kode_labu
		where coalesce(tkldu.tkldu_isbatal::text,'0') = '0' and tkldu.tkldu_no_dokumen_kirim not like '12%'
		{$where}
		group by 
			tkldu.tkldu_id,
			tkldu.tkldu_no_dokumen_kirim,
			tkldu.tkldu_tgl_dokumen_kirim,
			tkldu.tkldu_is_kirim_labu,
			tkldu.tkldu_is_kirim_sample,
			tkldu.mst_pegawai_mpg_kode_kirim,
			mpg.mpg_gelar_depan,
			mpg.mpg_nama,
			mpg.mpg_gelar_belakang,
			tkldu.tkldu_isfinal
		order by tkldu.tkldu_tgl_dokumen_kirim asc) tbl
		{$where_is_terima}");
		return $query;
	}

	public function get_data_labu_darah_terkirim( $id_transaksi )
	{
		$query = $this->db->query("select
			dtkldu.dtkldu_id as id_transaksi,
			dtkldu.tr_krm_labu_drh_uptd_tkldu_id as id_pengiriman,
			dtkldu.mst_barang_mb_kode as kode_barang,
			dtkldu.dtkldu_kode_labu as no_barcode,
			dtkldu.dtkldu_kode_fisik as no_kantong,
			dtkldu.ref_goldar_rgd_kode as kode_golongan_darah,
			dtkldu.dtkldu_rhesus as rhesus,
			dtkldu.ref_jenis_darah_rjdrh_kode as kode_jenis_darah,
			dtkldu.ref_volume_labu_drh_rvlb_kd as kode_volume_darah,
			dtkldu.ref_jns_kant_uptd_rjku_kode as kode_jenis_kantong,
			dtkldu.ref_lok_proses_uptd_rlpu_kode as kode_lokasi_kirim,
			case
				when dtkldu.dtkldu_kondisi_kemasan = '1' then 'baik'
				else 'rusak'
			end kondisi_kantong,
			dtkldu.dtkldu_suhu_kemasan as suhu_kantong,
			concat(dtkldu.ref_lok_proses_uptd_rlpu_kode,' ~ ',rlkpu.rlpu_nama) as lokasi_kirim,
			rgd.rgd_nama as golongan_darah,
			rjd.rjdrh_nama as jenis_darah,
			coalesce(rvld.rvlb_nama,tpld.tpld_volume_lain||' ml') as volume_darah,
			rjku.rjku_nama as jenis_kantong,
			coalesce(tkldu.tkldu_isfinal,'0') as is_final
		from det_tr_kirim_labu_darah_uptd dtkldu
		left join mst_pegawai mpg on mpg.mpg_kode = dtkldu.mst_pegawai_mpg_kode_terima
		left join ref_goldar rgd on rgd.rgd_kode = dtkldu.ref_goldar_rgd_kode
		left join ref_jenis_darah rjd on rjd.rjdrh_kode = dtkldu.ref_jenis_darah_rjdrh_kode
		left join ref_volume_labu_darah rvld on rvld.rvlb_kode = dtkldu.ref_volume_labu_drh_rvlb_kd
		left join ref_jenis_kantong_uptd rjku on rjku.rjku_kode = dtkldu.ref_jns_kant_uptd_rjku_kode
		left join ref_lokasi_proses_uptd rlkpu on rlkpu.rlpu_kode = dtkldu.ref_lok_proses_uptd_rlpu_kode
		left join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtkldu.tr_krm_labu_drh_uptd_tkldu_id
		left join trans_penerimaan_labu_darah tpld on tpld.tpld_kode_labu = dtkldu.dtkldu_kode_labu
		where dtkldu.tr_krm_labu_drh_uptd_tkldu_id = {$id_transaksi} and coalesce(dtkldu.dtkldu_isbatal,'0') = '0'
		order by dtkldu.dtkldu_insertdate asc");
		return $query;
	}

	public function get_data_sample_darah_terkirim( $id_transaksi )
	{
		$query = $this->db->query("select
			dtksu.dtksu_id as id_transaksi,
			dtksu.tr_krm_labu_drh_uptd_tkldu_id as id_pengiriman,
			(select tpld_kode_fisik from trans_penerimaan_labu_darah where tpld_kode_labu = dtksu.dtksu_kode_sample) as no_kantong,
			dtksu.dtksu_kode_sample as no_barcode,
			case
				when dtksu.dtksu_sample_edta = '1' then 'ada'
				else 'tidak ada'
			end sample_edta,
			case
				when dtksu.dtksu_volume_sample  = '1' then 'penuh'
				when dtksu.dtksu_volume_sample  = '2' then 'kurang'
				when dtksu.dtksu_volume_sample  = '3' then 'kosong'
				else ''
			end volume_sample,
			concat(dtksu.ref_lok_proses_uptd_rlpu_kode,' ~ ',rlkpu.rlpu_nama) as lokasi_kirim,
			dtksu.dtksu_jumlah_sample::integer as jml_tabung_sample,
			coalesce(tkldu.tkldu_isfinal,'0') as is_final
		from det_tr_kirim_sample_uptd dtksu
		left join ref_lokasi_proses_uptd rlkpu on rlkpu.rlpu_kode = dtksu.ref_lok_proses_uptd_rlpu_kode
		left join trans_kirim_labu_darah_uptd tkldu on tkldu.tkldu_id = dtksu.tr_krm_labu_drh_uptd_tkldu_id
		where dtksu.tr_krm_labu_drh_uptd_tkldu_id = {$id_transaksi} and coalesce(dtksu.dtksu_isbatal,'0') = '0'");
		return $query;
	}

	public function save_batal_transaksi_pengiriman( $id_transaksi, $reason )
	{
		$this->db->trans_begin();
		$this->db->set('tkldu_isbatal', 1); 
		$this->db->set('tkldu_ket_batal', $reason); 
		$this->db->set('tkldu_bataldate', "current_timestamp", false);
		$this->db->set('tkldu_userbatal', $this->session->userdata("userid"));
		$this->db->set('tkldu_lastupdate', "current_timestamp", false);
		$this->db->set('tkldu_userupdate', $this->session->userdata("userid"));
		$this->db->where('tkldu_id', $id_transaksi);
		$this->db->update('trans_kirim_labu_darah_uptd');

		if($this->db->affected_rows() )
		{
			$params_batal = array("id_transaksi_pengiriman" => $id_transaksi, "alasan_batal" => $reason);
			$this->save_batal_labu_darah($params_batal);
			$this->save_batal_sample_darah($params_batal);
		}

		if($this->db->trans_status() === true){
			$this->db->trans_commit();
			$response = array(
				"status" => 1,
				"message" => "transaksi berhasil dibatalkan"
			);
		}else{
			$this->db->trans_rollback();
			$response = array(
				"status" => 0,
				"message" => "gagal membatalkan transaksi. silahkan ulangi kembali."
			);
		}

		return $response;
	}

	public function save_batal_labu_darah( $params = array() )
	{
		$this->db->set("dtkldu_isbatal",1);
		$this->db->set("dtkldu_ket_batal",$params['alasan_batal']);
		$this->db->set("dtkldu_bataldate","current_timestamp", false);
		$this->db->set("dtkldu_userbatal",$this->session->userdata("userid"));
		$this->db->set('dtkldu_lastupdate', "current_timestamp", false);
		$this->db->set('dtkldu_userupdate', $this->session->userdata("userid"));

		if( !empty($params['id_detail_labu']) ){
			$this->db->where("dtkldu_id", $params['id_detail_labu']);
			return $this->db->update("det_tr_kirim_labu_darah_uptd");
		}

		if( !empty($params['id_transaksi_pengiriman']) ){
			$this->db->where("tr_krm_labu_drh_uptd_tkldu_id", $params['id_transaksi_pengiriman']);
			return $this->db->update("det_tr_kirim_labu_darah_uptd");
		}
	}

	public function save_batal_sample_darah( $params = array() )
	{
		$this->db->set('dtksu_isbatal', 1);
		$this->db->set('dtksu_ket_batal', $params['alasan_batal']);
		$this->db->set('dtksu_bataldate', "current_timestamp", false);
		$this->db->set('dtksu_userbatal', $this->session->userdata("userid"));
		$this->db->set('dtksu_lastupdate', "current_timestamp", false);
		$this->db->set('dtksu_userupdate', $this->session->userdata("userid"));

		if( !empty($params['id_detail_sample']) ){
			$this->db->where("dtksu_id", $params['id_detail_sample']);
			return $this->db->update("det_tr_kirim_sample_uptd");
		}

		if( !empty($params['id_transaksi_pengiriman']) ){
			$this->db->where("tr_krm_labu_drh_uptd_tkldu_id", $params['id_transaksi_pengiriman']);
			return $this->db->update("det_tr_kirim_sample_uptd");
		}
	}

	public function load_data_laporan_pengiriman_darah( $params = array() )
	{
		$where = "";
		if( !empty($params['input_tgl_awal_pengiriman_darah']) && !empty($params['input_tgl_akhir_pengiriman_darah']) ){
			$tgl_awal = $params['input_tgl_awal_pengiriman_darah'];
			$tgl_akhir = $params['input_tgl_akhir_pengiriman_darah'];
			$clause[]  = "tkldu.tkldu_tgl_dokumen_kirim between to_timestamp('{$tgl_awal}', 'DD-MM-YYYY HH24:MI') and to_timestamp('{$tgl_akhir}', 'DD-MM-YYYY HH24:MI')";
		}

		if( !empty($params['input_lokasi_pengiriman']) ){
			$clause[]  = "dtkldu.ref_lok_proses_uptd_rlpu_kode = '" .$params['input_lokasi_pengiriman']. "'";
		}

		if( !empty($params['input_barcode_pengiriman']) ){
			$clause[]  = "dtkldu.dtkldu_kode_labu = '" . trim($params['input_barcode_pengiriman']). "'";
		}

		if( isset($clause) ){
			$where = " where " . implode(" and ", $clause);
		}

		$query = $this->db->query("select
			tkldu.tkldu_no_dokumen_kirim as no_reg_pengiriman,
			to_char(tkldu.tkldu_tgl_dokumen_kirim,'dd/mm/yyyy') as tgl_pengiriman,
			to_char(tkldu.tkldu_tgl_dokumen_kirim,'hh24:mi') as jam_pengiriman,
			dtkldu.dtkldu_kode_labu as no_barcode,
			dtkldu.dtkldu_kode_fisik as no_kantong,
			rjd.rjdrh_nama as jenis_darah,
			rjku.rjku_nama as jenis_kantong_darah,
			rvld.rvlb_nama as volume_kantong,
			rgd.rgd_nama as golongan_darah,
			case
				when dtkldu.dtkldu_kondisi_kemasan = '1' then 'baik'
				when dtkldu.dtkldu_kondisi_kemasan = '2' then 'rusak'
				else ''
			end kondisi_kantong,
			dtkldu.dtkldu_suhu_kemasan as suhu_kantong,
			case
				when dtksu.dtksu_sample_edta = '1' then 'ada'
				when dtksu.dtksu_sample_edta = '2' then 'tidak ada'
			else ''
			end sample_edta,
			case
				when dtksu.dtksu_volume_sample = '1' then 'penuh'
				when dtksu.dtksu_volume_sample = '2' then 'kurang'
				when dtksu.dtksu_volume_sample = '3' then 'kosong'
			end volume_sample,
			coalesce(dtksu.dtksu_jumlah_sample,0) as jml_sample,
			dtkldu.ref_lok_proses_uptd_rlpu_kode
		from trans_kirim_labu_darah_uptd tkldu
		left join det_tr_kirim_labu_darah_uptd dtkldu on dtkldu.tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id
		left join det_tr_kirim_sample_uptd dtksu on dtksu.tr_krm_labu_drh_uptd_tkldu_id = tkldu.tkldu_id and dtksu.dtksu_kode_sample = dtkldu.dtkldu_kode_labu
		left join ref_jenis_darah rjd on rjd.rjdrh_kode = dtkldu.ref_jenis_darah_rjdrh_kode
		left join ref_jenis_kantong_uptd rjku on rjku.rjku_kode = dtkldu.ref_jns_kant_uptd_rjku_kode
		left join ref_volume_labu_darah rvld on rvld.rvlb_kode = dtkldu.ref_volume_labu_drh_rvlb_kd
		left join ref_goldar rgd on rgd.rgd_kode = dtkldu.ref_goldar_rgd_kode
		{$where}
		order by to_char(tkldu.tkldu_tgl_dokumen_kirim,'yyyy-mm-dd hh24:mi')");
		return $query;
	}
}

