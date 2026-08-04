<?php

/**
 * Controller for Transaksi Distribusi Labu Darah
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 17-01-2017  Tri Adi          Initial
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_permintaan extends MY_Controller {


	/**
		* @property trans_permintaan_model $trans_permintaan_model
	*/
	
	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
		$model = array('uptd/trans_permintaan_model', 'uptd/trans_distribusi_model', 'pelayanan/global_pelayanan_model', 'pelayanan/pelayanan_irna_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
		$data['jenisIndikasiTransfusi'] = $this->trans_permintaan_model->getRefJenisIndikasiTransfusi()->result();
		$data['jenisDarah'] = $this->global_pelayanan_model->load_jenis_darah_by_keyword()->result();
        $data['poliklinik'] = $this->trans_permintaan_model->getPoliklinikAktif();
        $data['jenisKunjungan'] = $this->trans_permintaan_model->getJenisKunjunganKemo();
		$this->render('uptd/view_trans_permintaan', $data, $this->menu, FALSE);
	}

	/** Cari data pasien calon WO labu darah */
	function cariDataPasien() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Silakan masukkan kriteria pencarian."
		);

		$post = $this->input->post();


		if (!empty($post['inputCariPelayanan']) || !empty($post['inputCariNama']) || !empty($post['inputCariNoReg']) || !empty($post['inputCariNoRm']) || !empty($post['inputCariTglRegAwal']) || !empty($post['inputCariTglRegAkhir'])) {

			$this->load->library('Rest');

			$url= URL_CARI_DATA_PASIEN;
			Requests::register_autoloader();
			$headers = array(
				'Accept' => 'application/json',
				'httpUser' => '',
				'httpPass' => ''
			);

			if( !empty($post['inputCariNoRm'])){
				$post['inputCariNoRm'] = str_replace(array('.','-'), '', $post['inputCariNoRm']);
			}

			$request = Requests::post($url,$headers,$post);
			
			if($request->success == 1)
			{
				$result = json_decode($request->body,1);

				$dataPasien = [];
				if($result['status'] == 1){
					foreach($result['data'] as $row) {
						$dataPasien[] = array(
							'noreg' => $row['NOREG'],
							'id_kunj' => $row['ID_KUNJ'],
							'tgl_reg' => $row['TGL_REG'],
							'tgl_jam_reg' => $row['TGL_JAM_REG'],
							'norm' => $row['NORM'],
							'nama' => $row['NAMA'],
							'inst' => $row['INST'],
							'ruang_kode' => $row['RUANG_KODE'],
							'ruang' => $row['RUANG'],
							'kamar' => $row['KAMAR'],
							'kelas' => $row['KELAS'],
							'tgl_lahir' => $row['TGL_LAHIR'],
							'umur' => $row['UMUR'],
							'alamat' => $row['ALAMAT'],
							'id_wo' => $row['ID_WO'],
							'no_wo' => $row['NO_WO'],
							'tgl_wo' => $row['TGL_WO'],
							'jam_wo' => $row['JAM_WO'],
							'goldar' => $row['GOLDAR'],
							'rhesus' => $row['RHESUS'],
							'rhesus_nama' => $row['RHESUS_NAMA'],
							'komp_darah' => $row['KOMP_DARAH'],
							'jml_req' => $row['JML_REQ'],
							'jml_dist' => $row['JML_DIST'],
							'dokter' => $row['DOKTER'],
							'pengambil' => $row['PENGAMBIL'],
							'tgl_dist' => $row['TGL_DIST'],
							'jam_dist' => $row['JAM_DIST'],
							'id_tr_ruang_rawat' => $row['ID_TR_RUANG_RAWAT'],
							'kode_cara_bayar' => $row['KODE_CARA_BAYAR'],
							'cara_bayar' => $row['CARA_BAYAR'],
							'dokter_dpjp' => $row['NAMA_DOKTER_DPJP'],
							'alamat_lengkap' => $row['ALAMAT_LENGKAP'],
							'ruang_terakhir' => $row['RUANG_TERAKHIR'],
							'kode_pegawai_dpjp' => $row['KODE_PEGAWAI_DPJP']
						);
					}
				}

				$response['data'] = $dataPasien;
				$response['status'] = TRUE;
				$response['msg'] = '';
			}
			else
			{
				$response['data'] = [];
				$response['status'] = FALSE;
				$response['msg'] = 'Terjadi masalah saat ambil data Pasien. Silahkan cek kembali';	
			}

		} else {
			$response['msg'] = 'Silakan masukkan kriteria pencarian.';
		}

		echo json_encode($response);
	}

	/** Cari data transaksi WO labu darah */
	function cariDataTransWo() {
		$response = array(
			'from' => 'trans_permintaan',
			'status' => FALSE,
			'data' => array(),
			'msg' => "Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian."
		);

		$post = $this->input->post();

		if (!empty($post['idKunj'])) {

			$data = $this->trans_permintaan_model->getDataWOLabuDarah(array('kode_kunjungan' => $post['idKunj']));

			if ($data->num_rows() > 0) {
				$resp = array();
				foreach ($data->result() as $row) {
					$resp[] = array(
						// 'from' => 'trans_permintaan',
						'idLabuDarah' => !empty($row->tlabudrh_id) ? ($row->tlabudrh_id) : '',
						'tanggalReg' => !empty($row->tgl_req) ? ($row->tgl_req) : '',
						'tanggalPakai' => !empty($row->tgl_pakai) ? ($row->tgl_pakai) : '',
						'rhesus' => !empty($row->tlabudrh_rhesus) ? ($row->tlabudrh_rhesus) : '',
						'kodeGoldar' => !empty($row->ref_goldar_rgd_kode) ? ($row->ref_goldar_rgd_kode) : '',
						'rhesusKonf' => !empty($row->tlabudrh_rhesus_konf) ? ($row->tlabudrh_rhesus_konf) : '',
						'kodeGoldarKonf' => !empty($row->ref_goldar_rgd_kode_konf) ? ($row->ref_goldar_rgd_kode_konf) : '',
						'kodeJenisDarah' => $row->kode_jenis_darah,
						'namaJenisDarah' => !empty($row->nama_jenis_darah) ? $row->nama_jenis_darah : '',
						'kodeRuang' => !empty($row->kode_ruang) ? $row->kode_ruang : '',
						'namaRuang' => !empty($row->nama_ruang) ? ($row->nama_ruang) : '',
						'kodePegawai' => !empty($row->mst_pegawai_mpg_kode) ? $row->mst_pegawai_mpg_kode : '',
						'namaPegawai' => !empty($row->nama_pegawai) ? $row->nama_pegawai : '',
						'isResiden' => $row->is_residen,
						'kodePegawaiResiden' => !empty($row->mst_peg_res_mpres_kode) ? $row->mst_peg_res_mpres_kode : '',
						'namaPegawaiResiden' => !empty($row->nama_residen) ? $row->nama_residen: '',
						'namaResidenManual' => $row->nama_residen_manual,						
						'jumlahLabu' => !empty($row->jumlah_labu) ? $row->jumlah_labu : '',
						'jumlahPermintaan' => !empty($row->tlabudrh_jumlah_permintaan) ? $row->tlabudrh_jumlah_permintaan : '',
						'jumlahTerpenuhi' => 'nill',
						'jumlahDistribusi' => 'nill',
						'keteranganReaktif' => !empty($row->tlabudrh_keterangan) ? $row->tlabudrh_keterangan : '',
						'keteranganDiagnosa' => !empty($row->tlabudrh_ket_diag) ? $row->tlabudrh_ket_diag : '',
						'statusVerif' => !empty($row->status_verif) ? $row->status_verif : '',
						'kodeStatusVerif' => $row->kode_status_verif,
						'noLabuDarah' => !empty($row->tlabudrh_no) ? $row->tlabudrh_no : '',
						'noWoLabu' => !empty($row->no_wo_labu) ? $row->no_wo_labu : '',
						'statusBatal' => $row->tlabudrh_isbatal,
						'alasanBatal' => !empty($row->ref_alasan_rals_kode) ? $row->ref_alasan_rals_kode : '',
						'alasanBatalText' => !empty($row->rals_nama) ? $row->rals_nama : '',
						'keteranganBatal' => !empty($row->tlabudrh_ket_batal) ? $row->tlabudrh_ket_batal : '',
						'tanggalBatal' => !empty($row->tlabudrh_bataldate) ? $row->tlabudrh_bataldate : '',
						'userBatal' => !empty($row->tlabudrh_userbatal) ? $row->tlabudrh_userbatal : '',
						'keteranganPermintaan' => $row->tlabudrh_keterangan,
						'keteranganUptd' => $row->tlabudrh_keterangan_uptd,
						'isWash' => $row->tlabudrh_is_wash,
						'kodeWash' => !empty($row->rjdrh_kode_wash) ? $row->rjdrh_kode_wash : '',
						'kodeIndikasiTransfusi' => !empty($row->ref_jns_indik_transf_rjit_kode) ? ($row->ref_jns_indik_transf_rjit_kode) : '',
						'namaIndikasiTransfusi' => !empty($row->rjit_nama) ? ($row->rjit_nama) : '',
						'satuan' => !empty($row->tlabudrh_jns_satuan_kantong) ? ($row->tlabudrh_jns_satuan_kantong) : '',
						'volume' => !empty($row->tlabudrh_volume_kantong) ? ($row->tlabudrh_volume_kantong) : '',
						'isCito' => !empty($row->tlabudrh_is_cito) ? ($row->tlabudrh_is_cito) : '',
						'jenisPemeriksaan' => !empty($row->tlabudrh_jenis_pemeriksaan_drh) ? ($row->tlabudrh_jenis_pemeriksaan_drh) : '',
						'jumlahDonorPengganti' => !empty($row->jml_donor_pengganti) ? $row->jml_donor_pengganti : '',
						'strKodeBayar' => !empty($row->str_kode_bayar) ? $row->str_kode_bayar : '',
						'noreg' => !empty($row->tlabudrh_noreg) ? $row->tlabudrh_noreg : '',
					);
				}

				$response['data'] = $resp;
				$response['status'] = TRUE;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
			}
		} else {
			$response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
		}

		echo json_encode($response);
	}

	public function loadInfoJmlKomponenDarahTerdistribusi() {
		$response = array(
			'data' => array(),
			'msg' => 'parameter tidak valid'
			);
		$noWo = $this->input->post('noWo');
		$idWoJenisDarah = $this->input->post('idWoJenisDarah');
		if ($noWo) {
			$data = $this->trans_distribusi_model->loadDataKomponenDarahTerdistribusi($noWo, $idWoJenisDarah)->row_array();
			$response['data'] = $data;
			$response['msg'] = '';			
		}
		echo json_encode($response);
	}

	/*
	 * By.RWB
	 */
	function cariDataTransWo2() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => "Silakan masukkan kriteria pencarian."
		);

		$post = $this->input->post();

		//if (!empty($post['inputCariTglReqAwal']) || !empty($post['inputCariTglReqAkhir']) || !empty($post['inputCariNoRmWo'])) {
		if (!empty($post['cbCariTglReq']) && !empty($post['inputCariTglReqAwal']) && !empty($post['inputCariTglReqAkhir']) 
		|| !empty($post['cbCariNoRmWo']) && !empty($post['inputCariNoRmWo']) 
		|| !empty($post['cbCariNoRegistrasi']) && !empty($post['inputCariNoRegistrasi']) 
		|| !empty($post['cbCariJenisIndikasiTransfusi']) && !empty($post['selectJenisIndikasiTransfusi']) 
		|| !empty($post['cbCariTglRencanaTransfusi']) && !empty($post['inputCariTglRencanaTransfusiAwal']) && !empty($post['inputCariTglRencanaTransfusiAkhir']) 
		|| !empty($post['cbCariNoSpkd']) && !empty($post['inputCariNoSpkd']) 
		|| !empty($post['cbCariNoSampel']) && !empty($post['inputCariNoSampel'])
		|| !empty($post['cbCariTglRegWo']) && !empty($post['inputCariTglRegAwalWo']) && !empty($post['inputCariTglRegAkhirWo'])
		) {
			$this->load->model('pelayanan/pelayanan_irna_model');
			$data = $this->trans_permintaan_model->getDataWOLabuDarah2($post);

			if ($data->num_rows() > 0) {
				$resp = array();
				$noWoLabuTemp = "";
				$noSampelTemp = "";
				foreach ($data->result() as $row) {
					$jenisDarah = $row->nama_jenis_darah;
					if($row->kode_jenis_darah == 1){
						$jenisDarah = $row->tlabudrh_is_wash == 1 ? "(WRC) Washed Red Cell" : $row->nama_jenis_darah;
					}

					$dataSampelWoLabuDarahs = $this->trans_permintaan_model->getDataSampleWOLabuDarah($row->tlabudrh_id)->result();
					
					/* set no_sampel */
					$noSampel = $noWoLabuTemp == $row->no_wo_labu ? $noSampelTemp : "";
					foreach($dataSampelWoLabuDarahs as $dataSampelWoLabuDarah){
						$noSampel .= empty($noSampel) ? "" : " | ";
						$noSampel .= $dataSampelWoLabuDarah->tspld_no_sample;
					}
					$noSampelTemp = $noSampel;
					$noWoLabuTemp = $row->no_wo_labu;

					$resp[] = array(
							"id_wo" => $row->tlabudrh_id,
							"no_wo" => $row->tlabudrh_no,
							"tgl_req" => $row->tgl_req,
							"nama_ruang" => $row->nama_ruang,
							"kode_ruang" => $row->kode_ruang,
							"nama_dokter" => (!empty($row->nama_pegawai) ? $row->nama_pegawai : (!empty($row->nama_residen) ? $row->nama_residen : $row->nama_residen_manual)),
							"no_wo_labu" => $row->no_wo_labu,
							"jenis_darah" => $jenisDarah,
							"gol_darah_kode" => $row->ref_goldar_rgd_kode,
							"gol_darah" => $row->rgd_nama,
							"rhesus_kode" => $row->tlabudrh_rhesus,
							"rhesus" => $row->rhesus_nama,
							"gol_darah_rhesus" => $row->rgd_nama." ".$row->rhesus_nama,
							"gol_darah_kode_konf" => $row->ref_goldar_rgd_kode_konf,
							"gol_darah_konf" => $row->rgd_nama_konf,
							"rhesus_kode_konf" => $row->tlabudrh_rhesus_konf,
							"rhesus_konf" => $row->rhesus_nama_konf,
							"gol_darah_rhesus_konf" => $row->rgd_nama_konf." ".$row->rhesus_nama_konf,
							"gol_darah_kode_mpas" => $row->ref_goldar_rgd_kode,
							"gol_darah_mpas" => $row->rgd_nama_mpas,
							"rhesus_kode_mpas" => $row->mpas_rhesus,
							"rhesus_mpas" => $row->rhesus_nama_mpas,
							"jumlah_permintaan" => $row->tlabudrh_jumlah_permintaan,
							"no_sampel" => $noSampel,
							"id_kunj" =>$row->trans_kunj_pasien_tkpas_id,
							"no_registrasi" =>$row->tkpas_noreg,
							"tanggal_registrasi" =>$row->tgl_reg,
							"tanggaljam_registrasi" =>$row->tgl_jam_reg,
							"no_rm" =>$row->tlabudrh_nomr,
							"nama_pasien" =>$row->mpas_nama,
							"tanggal_lahir" =>$row->tgl_lahir,
							"umur" =>$row->umur,
							"alamat" =>$row->mpas_alamat,
							"tanggal_pakai" =>$row->tgl_pakai,
							"jam_pakai" =>$row->jam_pakai,
							"jenis_indikasi_transfusi" => $row->jenis_indikasi_transfusi,
							"kode_dokter" => $row->mst_pegawai_mpg_kode,
							"cara_bayar" => $row->cara_bayar,
							"no_telp" => $row->no_telp
						);
				}

				$response['data'] = $resp;
				$response['status'] = TRUE;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
			}
		} else {
			$response['msg'] = 'Silakan masukkan kriteria pencarian.';
		}

		echo json_encode($response);
	}

	function cetak_spkd($idLabuDarah = "") {
		if ($idLabuDarah) {
			$this->load->library('pdf');
			$this->load->model('pelayanan/pelayanan_irna_model');
			$dataWoLabuDarah = $this->trans_permintaan_model->getDataWoLabuDarahCetakSpkd($idLabuDarah);
			if($dataWoLabuDarah->num_rows() > 0) {
				$detailWo = $dataWoLabuDarah->row();
				$detailLabu = array();
				foreach($dataWoLabuDarah->result() as $i=>$rowLabu) {
					$rowLabu->NO = ($i + 1);
					$detailLabu[] = $rowLabu;
				}
				$rs = $this->trans_permintaan_model->loadMstRs();
				$response = array(
					'detailWo' => $detailWo,
					'detailLabu' => $detailLabu,
					'rs' => $rs->row()
				);
				$this->load->view('uptd/view_pdf_cetak_spkd', $response);
			} else {
				echo 'Permintaan tidak ditemukan.';
			}
		} else {
			echo 'Parameter tidak valid. No. SPKD tidak boleh kosong.';
		}
	}

	public function refJenisIndikasiTransfusi() {
		$data = $this->trans_permintaan_model->getRefJenisIndikasiTransfusi()->result_array();
		return $data;
	}

	function loadDataPasien2() {
		$noRm = $this->input->post('noRm');
		$data = array();
		if($noRm) {
			$data = $this->trans_permintaan_model->getDataPasien2($noRm)->row_array();
		}
		echo json_encode($data);
	}

	public function load_master_dokter()
	{
		if( $this->input->get('keyword_nama_pegawai') ){
			$keyword = $this->input->get('keyword_nama_pegawai');
			$data = $this->trans_permintaan_model->getDataDokterByKeyword($keyword);

			$dataDokter = [];
			if($data){
				foreach($data as $row){
					$dataDokter[] = array(
						"id" => $row->kode_pegawai,
						"text" => $row->nama_pegawai
					);
				}
			}

			echo json_encode($dataDokter);
		}else{
			echo json_encode(array());
		}
	}

	public function save_wo_labu_darah() {
		$data = $_POST;
		$res = $this->trans_permintaan_model->saveWoLabuDarah($data);
		echo json_encode($res);
	}

	public function save_data_pasien(){
		$postdata = $this->input->post();
		$saveDataPasien = $this->trans_permintaan_model->saveDataPasien($postdata);
		echo json_encode($saveDataPasien);
		exit;
	}

	public function load_list_distribusi_wo_labu_darah() {
		$response = array(
			'data' => array()
		);
		$post = $this->input->post();

		if (!empty($post['no_wo_labu_darah'])) {
			$data = $this->trans_permintaan_model->dbGetDataDistribusiWOLabuDarah($post);
			if ($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
			}
		}
		echo json_encode($response);
	}

	public function load_list_sample_wo_labu_darah() {
		$response = array(
			'dataSampleWOLabuDarah' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_labu_darah'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->trans_permintaan_model->getDataSampleWOLabuDarah($post['kode_labu_darah']);
			if($db){
				foreach ($db->result() as $row) {
					$response['dataSampleWOLabuDarah'][] = array(
						'idLabuDarah' => !empty($row->trans_labu_drh_tlabudrh_id) ? ($row->trans_labu_drh_tlabudrh_id) : '',
						'idSample' => !empty($row->tspld_id) ? $row->tspld_id : '',
						'noSample' => !empty($row->tspld_no_sample) ? $row->tspld_no_sample : '',
						'tglAmbil' => !empty($row->tgl_ambil) ? $row->tgl_ambil : '',
						'statusVerif' => !empty($row->status_verif) ? $row->status_verif : '',
					);
				}
			}else{
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}
	
	public function save_sample_wo_labu_darah() {
		$res = $this->trans_permintaan_model->saveSampleWoLabuDarah($_POST);
		echo json_encode($res);
	}

	 function getJmlRencanaAmbil($tlabudrh_id){
    	$result = $this->trans_permintaan_model->getJmlRencanaAmbil($tlabudrh_id);
    	$response['history'] = $result;
    	if ($result['TAWLD_JML_RENCANA_AMBIL']) {
    		$response['jumlah'] = $result['TAWLD_JML_RENCANA_AMBIL'];
    	} else {
    		$response['jumlah'] = 0;
    	}
    	header('Content-Type: application/json');
        echo json_encode($response);
    }

	public function cetak_label_sample_darah_single($idLabuDarah = "", $noSampel = "") {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$ip = $_SERVER['REMOTE_ADDR'];
		$kodeCetak = 'CETAK_SAMPEL_PERMINTAAN_DARAH';
		$printer = $this->get_kode_printer_by_kode_cetak_dok($ip, $kodeCetak, true);
		if ($printer) {
			if (empty($idLabuDarah)) {
				$idLabuDarah = !empty($_POST['kode_labu_darah']) ? $_POST['kode_labu_darah'] : '';
			}
			if (empty($noSampel)) {
				$noSampel = !empty($_POST['no_sampel']) ? $_POST['no_sampel'] : '';
			}
			if (!empty($idLabuDarah) AND !empty($noSampel)) {
				$labuDarah = $this->pelayanan_irna_model->getDataCetakRequestKomponenDarah($idLabuDarah);
				$sampleWoLabuDarahs = $this->pelayanan_irna_model->getDataSampleWOLabuDarah2($idLabuDarah,$noSampel)->result();
				if (!empty($sampleWoLabuDarahs)) {
					foreach ($sampleWoLabuDarahs as $sampleWoLabuDarah) {
						$content = '';
						$content .= 'SIZE 52 mm,25 mm' . "\n"; //ukuran kertas
						$content .= 'DIRECTION 1' . "\n";

						$content .= 'CLS' . "\n";
						$content .= 'TEXT 20,28,"0",0,10,10,"SOD:' . strval($sampleWoLabuDarah->TSPLD_NO_SAMPLE) . '"' . "\n";
						$content .= 'TEXT 275,28,"0",0,10,10,"UPTD"' . "\n";
						$content .= 'BARCODE 20,56,"128",70,0,0,2,2,"' . strval($sampleWoLabuDarah->TSPLD_NO_SAMPLE) . '"' . "\n";
						$content .= 'TEXT 275,56,"0",0,22,22,"' . strval($labuDarah->GOLDAR_RHESUS) . '"' . "\n";
						$content .= 'TEXT 325,56,"0",0,30,30,""' . "\n";
						$content .= 'TEXT 20,130,"0",0,8,8,"RM:' . strval($labuDarah->TKPAS_NOMR) . '"' . "\n";
						$content .= 'TEXT 210,130,"0",0,8,8,"' . substr(strval($labuDarah->TGL_REQ), 0, 18) . '"' . "\n";
						$content .= 'TEXT 20,152,"0",0,10,10,"' . strval($labuDarah->MPAS_NAMA) . '"' . "\n";
						$content .= 'TEXT 20,181,"0",0,8,8,"Lahir:' . strval($labuDarah->TGL_LAHIR) . '"' . "\n";

						$content .= 'PRINT 1,1' . "\n";

						$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $content);
						if ($ret) {
							$response['status'] = TRUE;
							$response['msg'] = "Label berhasil dicetak";
						} else {
							$response['msg'] = "Terjadi kesalahan saat mengirim perintah cetak ke printer.";
						}
					}
				} else {
					$response['msg'] = "Sample darah tidak ditemukan.";
				}
			} else {
				$response['msg'] = 'Parameter tidak valid.';
			}
		} else {
			$response['msg'] = "Komputer yang digunakan (IP: $ip) belum terdaftar untuk melakukan cetak label.";
		}

		echo json_encode($response);
	}
}

/*
 * End of file trans_permintaan.php
 * Location: /application/modules/uptd/controllers
 */