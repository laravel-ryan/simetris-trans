<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Global_pelayanan extends MY_Controller {

	private $globalIRJ = "";
	private $globalIRD = "";
	private $globalIRNA = "";
	private $globalKodeRefJenisDiagnosaKematian = "";
	private $global_kode_pelunasan = '';
	private $global_penunjang = '';
	private $global_kode_dokter = '';
	private $global_kode_bidan = '';
	private $global_user_id = '';
	private $global_kode_mapping = array();

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('application_helper', 'all_registrasi_helper'));
		$this->load->helper('pelayanan_irj_helper');
		$model = array('menu_model', 'pelayanan/global_pelayanan_model'/*, 'emr/input_diagnosa_jmn_model'*/);
		$this->load->model($model);
		$this->load->library('form_validation');
		$this->load->library('Pdf');
		$this->globalIRJ = JNS_PLY_JALAN;
		$this->globalIRD = JNS_PLY_DARURAT;
		$this->globalIRNA = JNS_PLY_INAP;
		$this->globalKodeRefJenisDiagnosaKematian = '35';
		$this->global_kode_pelunasan = '10';
		$this->global_penunjang = '04';
		$this->global_kode_dokter = '01';
		$this->global_kode_bidan = 'B1';
		$this->global_user_id = $this->session->userdata('userid');
		$this->global_kode_mapping = array(
			'irna' => JNS_PLY_INAP,
			'ird' => JNS_PLY_DARURAT,
			'irj' => JNS_PLY_JALAN,
			'kode_tipe_produk_operasi' => array('1', '2', '4', '7', '9', '10', '11', '12')
		);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$this->menu['active'] = 3;
	}

	public function global_user_id() {
		$param = array(
			'user_id' => $this->global_user_id
		);
		$data = array(
			'user_id' => NULL,
			'kode_pegawai' => NULL,
			'nip' => NULL,
			'nama_pegawai' => NULL,
			'alamat' => NULL,
			'kode_unit' => NULL,
			'nama_unit' => NULL,
			'kode_tenaga_kerja' => NULL,
		);
		$data_result = $this->global_pelayanan_model->global_user_id($param);
		if ($data_result) {
			$data['user_id'] = $data_result->MU_USERID;
			$data['user_name'] = $data_result->MU_USERNAME;
			$data['kode_pegawai'] = $data_result->MPG_KODE;
			$data['nip'] = $data_result->MPG_NIP;
			$data['nama_pegawai'] = $data_result->MPG_NAMA;
			$data['alamat'] = $data_result->MPG_ALAMAT;
			$data['kode_unit'] = $data_result->MST_UNIT_MSU_KODE;
			$data['nama_unit'] = $data_result->MSU_NAMA;
			$data['kode_tenaga_kerja'] = $data_result->REF_JNS_TNGKRJ_RJKTK_KODE;
		}
		return $data;
	}

	function loadPemeriksaanAwal() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['idKunjungan'])) {
			$response['valid'] = true;
			$data_result = $this->global_pelayanan_model->loadPemeriksaanAwal($_POST['idKunjungan']);
			if ($data_result) {
				$response['data'] = array(
					'idAwal' => !empty($data_result->TPAWAL_ID) ? ( $data_result->TPAWAL_ID) : '',
					'noRegPw' => !empty($data_result->TPAWAL_NOREG) ? ( $data_result->TPAWAL_NOREG) : '',
					'dokterPw' => !empty($data_result->MST_PEGAWAI_MPG_KODE) ? ( $data_result->MST_PEGAWAI_MPG_KODE) : '',
					'namaDokterPw' => !empty($data_result->MPG_NAMA) ? ( $data_result->MPG_NAMA) : '',
					'bbPw' => !empty($data_result->TPAWAL_BB) ? ( $data_result->TPAWAL_BB) : '',
					'tbPw' => !empty($data_result->TPAWAL_TB) ? ( $data_result->TPAWAL_TB) : '',
					'imtPw' => !empty($data_result->TPAWAL_IMT) ? ( $data_result->TPAWAL_IMT) : '',
					'tekananDarahPw' => !empty($data_result->TPAWAL_TD) ? ( $data_result->TPAWAL_TD) : '',
					'suhuPw' => !empty($data_result->TPAWAL_SUHU) ? ( $data_result->TPAWAL_SUHU) : '',
					'nadiPw' => !empty($data_result->TPAWAL_NADI) ? ( $data_result->TPAWAL_NADI) : '',
					'nafasPw' => !empty($data_result->TPAWAL_RESPIRASI) ? ( $data_result->TPAWAL_RESPIRASI) : '',
					'penyebabSakitPw' => !empty($data_result->REF_PENYEBAB_SAKIT_RPS_KODE) ? ( $data_result->REF_PENYEBAB_SAKIT_RPS_KODE) : '',
					'tingkatGawatPw' => !empty($data_result->REF_TINGKAT_GAWAT_RTGWT_KODE) ? ( $data_result->REF_TINGKAT_GAWAT_RTGWT_KODE) : '',
					'kondisiUmumPw' => !empty($data_result->TPAWAL_KONDISI_UMUM) ? ( $data_result->TPAWAL_KONDISI_UMUM) : '',
					'kesadaranPw' => !empty($data_result->TPAWAL_KESADARAN) ? ( $data_result->TPAWAL_KESADARAN) : '',
					'catatanKhususPw' => !empty($data_result->TPAWAL_CT) ? ( $data_result->TPAWAL_CT) : '',
					'kepalaPw' => !empty($data_result->TPAWAL_KEPALA) ? ( $data_result->TPAWAL_KEPALA) : '',
					'leherPw' => !empty($data_result->TPAWAL_LEHER) ? ( $data_result->TPAWAL_LEHER) : '',
					'thoraxPw' => !empty($data_result->TPAWAL_THORAX) ? ( $data_result->TPAWAL_THORAX) : '',
					'abdomenPw' => !empty($data_result->TPAWAL_ABDOMEN) ? ( $data_result->TPAWAL_ABDOMEN) : '',
					'ekstrimitasPw' => !empty($data_result->TPAWAL_EXTREMITAS) ? ( $data_result->TPAWAL_EXTREMITAS) : '',
					'statusLocalisPw' => !empty($data_result->TPAWAL_STATUS_LOCALIS) ? ( $data_result->TPAWAL_STATUS_LOCALIS) : '',
					'alergiPw' => !empty($data_result->TPAWAL_ALERGI) ? ( $data_result->TPAWAL_ALERGI) : '',
					'alergiObat' => !empty($data_result->TPAWAL_ALERGI_OBAT) ? ( $data_result->TPAWAL_ALERGI_OBAT) : '',
					'jenisdiagnosaPw' => !empty($data_result->REF_JENIS_DIAGNOSA_RJDIAG_KODE) ? ( $data_result->REF_JENIS_DIAGNOSA_RJDIAG_KODE) : '',
					'jenisKasusPw' => $data_result->REF_JENIS_KASUS_RJKS_KODE,
					'icdPw' => !empty($data_result->MST_ICD10CODE_MICD10_KODE) ? ( $data_result->MST_ICD10CODE_MICD10_KODE) : '',
					'namaDiagnosa' => !empty($data_result->MICD10_PENYAKIT) ? ( $data_result->MICD10_PENYAKIT) : '',
					'ketDiagnosa' => !empty($data_result->TPAWAL_KET_DIAG) ? ($data_result->TPAWAL_KET_DIAG) : '',
					'anamnesa' => !empty($data_result->TPAWAL_ANAMNESA) ? ($data_result->TPAWAL_ANAMNESA) : '',
					'kodeSmf' => !empty($data_result->MST_SMF_MSMF_KODE) ? ($data_result->MST_SMF_MSMF_KODE) : '',
					//part diagnosa
					'kode_trans_diagnosa' => !empty($data_result->KODE_TRANS_DIAGNOSA) ? ($data_result->KODE_TRANS_DIAGNOSA) : '',
					'tanggal_diagnosa' => !empty($data_result->TANGGAL_DIAGNOSA) ? ($data_result->TANGGAL_DIAGNOSA) : '',
					'jam_diagnosa' => !empty($data_result->JAM_DIAGNOSA) ? ($data_result->JAM_DIAGNOSA) : '',
					'kode_jenis_diagnosa' => !empty($data_result->KODE_JENIS_DIAGNOSA) ? ($data_result->KODE_JENIS_DIAGNOSA) : '',
					'nama_jenis_diagnosa' => !empty($data_result->NAMA_JENIS_DIAGNOSA) ? ($data_result->NAMA_JENIS_DIAGNOSA) : '',
					'kode_jenis_kasus' => $data_result->KODE_JENIS_KASUS,
					'kode_diagnosa_icd10' => !empty($data_result->KODE_DIAGNOSA_ICD10) ? ($data_result->KODE_DIAGNOSA_ICD10) : '',
					'nama_diagnosa_icd10' => !empty($data_result->NAMA_DIAGNOSA_ICD10) ? ($data_result->NAMA_DIAGNOSA_ICD10) : '',
					'ket_diagnosa_icd10' => !empty($data_result->KET_DIAGNOSA_ICD10) ? ($data_result->KET_DIAGNOSA_ICD10) : '',
				);
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		}
		echo json_encode($response);
	}

	function loadTabMelahirkan() {
		$response = array(
			'valid' => false,
			'dataMelahirkanIRD' => array(),
			'dataBayiIRD' => array(),
			'dataKehamilanIRD' => array(),
		);
		if (!empty($_POST['idKunjungan'])) {
			$response['valid'] = true;
			$data_result_melahirkan = $this->global_pelayanan_model->loadDataMelahirkan($_POST['idKunjungan']);
			if ($data_result_melahirkan) {
				$response['dataMelahirkanIRD'] = array(
					'idKunjungan' => !empty($data_result_melahirkan->TKPAS_ID) ? ($data_result_melahirkan->TKPAS_ID) : '',
					'namaIbu' => !empty($data_result_melahirkan->MPAS_NAMA_IBU) ? ($data_result_melahirkan->MPAS_NAMA_IBU) : '',
					'namaAyah' => !empty($data_result_melahirkan->MPAS_NAMA_AYAH) ? ($data_result_melahirkan->MPAS_NAMA_AYAH) : '',
					'idKondisiKelahiran' => !empty($data_result_melahirkan->TKLAHIR_ID) ? ($data_result_melahirkan->TKLAHIR_ID) : '',
					'tanggalMelahirkan' => !empty($data_result_melahirkan->TGL_LAHIR) ? ($data_result_melahirkan->TGL_LAHIR) : '',
					'jamMelahirkan' => !empty($data_result_melahirkan->JAM_LAHIR) ? ($data_result_melahirkan->JAM_LAHIR) : '',
					'tempatMelahirkan' => $data_result_melahirkan->TKLAHIR_IS_RS,
					'penolongPeserta' => $data_result_melahirkan->TKLAHIR_IS_DOKTER,
					'masaGestasi' => !empty($data_result_melahirkan->TKLAHIR_MGTS) ? ($data_result_melahirkan->TKLAHIR_MGTS) : '',
					'onsetKontraksi' => !empty($data_result_melahirkan->REF_ONSET_KONSTRAKSI_ROK_KODE) ? ($data_result_melahirkan->REF_ONSET_KONSTRAKSI_ROK_KODE) : '',
					'caraMelahirkan' => !empty($data_result_melahirkan->RF_CR_MLHRKN_RCMLHR_KD) ? ($data_result_melahirkan->RF_CR_MLHRKN_RCMLHR_KD) : '',
					'komplikasiMelahirkan' => !empty($data_result_melahirkan->RF_KMP_MLHRKN_RKMLHR_KD) ? ($data_result_melahirkan->RF_KMP_MLHRKN_RKMLHR_KD) : '',
					'statusTransfusi' => $data_result_melahirkan->TKLAHIR_IS_TRANSFUSI,
					'cc' => !empty($data_result_melahirkan->TKLAHIR_CC_TRANSFUSI) ? ($data_result_melahirkan->TKLAHIR_CC_TRANSFUSI) : '',
					'kodePegawai' => !empty($data_result_melahirkan->MST_PEGAWAI_MPG_KODE) ? ($data_result_melahirkan->MST_PEGAWAI_MPG_KODE) : ''
				);
			}
			$data_result_kehamilan = $this->global_pelayanan_model->loadDataKehamilan($_POST['idKunjungan']);
			if ($data_result_kehamilan) {
				$response['dataKehamilanIRD'] = array(
					'idKehamilan' => !empty($data_result_kehamilan->THML_ID) ? ($data_result_kehamilan->THML_ID) : '',
					'kehamilanKe' => !empty($data_result_kehamilan->THML_HAMIL_KE) ? ($data_result_kehamilan->THML_HAMIL_KE) : '',
					'melahirkanKe' => !empty($data_result_kehamilan->THML_LAHIR_KE) ? ($data_result_kehamilan->THML_LAHIR_KE) : '',
					'pemeriksaanAntenatal' => !empty($data_result_kehamilan->THML_ANTENATAL) ? ($data_result_kehamilan->THML_ANTENATAL) : '',
					'tanggalHamil' => !empty($data_result_kehamilan->TGL_HAMIL) ? ($data_result_kehamilan->TGL_HAMIL) : '',
					'jamHamil' => !empty($data_result_kehamilan->JAM_HAMIL) ? ($data_result_kehamilan->JAM_HAMIL) : '',
					'aborsi' => !empty($data_result_kehamilan->THML_ABORSI) ? ($data_result_kehamilan->THML_ABORSI) : '',
					'alasanAborsi' => !empty($data_result_kehamilan->THML_ALASAN_ABORSI) ? ($data_result_kehamilan->THML_ALASAN_ABORSI) : '',
					'jumlahLahirHidup' => !empty($data_result_kehamilan->THML_JML_LAHIR_HIDUP) ? ($data_result_kehamilan->THML_JML_LAHIR_HIDUP) : '',
					'idStatusBayi' => !empty($data_result_kehamilan->TBAYI_ID) ? ($data_result_kehamilan->TBAYI_ID) : '',
					'isGemeli' => $data_result_kehamilan->TBAYI_IS_GEMELI,
					'jumlahBayi' => !empty($data_result_kehamilan->TBAYI_JML_BAYI) ? ($data_result_kehamilan->TBAYI_JML_BAYI) : '',
					'keadaanLahir' => !empty($data_result_kehamilan->TRANS_KEAD_LAHIR_RKL_KODE) ? ($data_result_kehamilan->TRANS_KEAD_LAHIR_RKL_KODE) : '',
					'jenisKelamin' => !empty($data_result_kehamilan->JENIS_KELAMIN) ? ($data_result_kehamilan->JENIS_KELAMIN) : ''
				);
			}
			$data_result_bayi = $this->global_pelayanan_model->loadDataListPasienBayi($_POST['idKunjungan']);
			if ($data_result_bayi) {
				foreach ($data_result_bayi->result() as $row) {
					if (!empty($row->MPAS_NORM)) {
						$response['dataBayiIRD'][] = array(
							'namaPasien' => $row->MPAS_NAMA,
							'normPasien' => $row->MPAS_NORM,
							'jenisKelamin' => $row->MPAS_GENDER,
							'statusBatal' => $row->TKPAS_ISBATAL,
							'kodeKunjunganBayi' => $row->KODE_KUNJUNGAN_BAYI,
							'noregBayi' => $row->NOREG_BAYI,
						);
					}
				}
			}
		}
		echo json_encode($response);
	}

	function loadDataKelahiran() {
		$response = array(
			'valid' => false,
			'data' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$response['valid'] = true;
			$dataML = $this->global_pelayanan_model->loadDataKelahiran($_POST['idKunjungan']);
			if ($dataML != FALSE) {
				$data = array(
					'idKelahiran' => !empty($dataML->TMRBL_ID) ? ($dataML->TMRBL_ID) : '',
					'idKunjungan' => !empty($dataML->TRANS_KUNJ_PASIEN_TKPAS_ID) ? ($dataML->TRANS_KUNJ_PASIEN_TKPAS_ID) : '',
					'normIbu' => !empty($dataML->TBAYI_NOMR_IBU) ? ($dataML->TBAYI_NOMR_IBU) : '',
					'namaIbu' => !empty($dataML->TKLAHIR_NAMA_IBU) ? ($dataML->TKLAHIR_NAMA_IBU) : '',
					'namaAyah' => !empty($dataML->TKLAHIR_NAMA_AYAH) ? ($dataML->TKLAHIR_NAMA_AYAH) : '',
					'masaGestasi' => !empty($dataML->TKLAHIR_MGTS) ? ($dataML->TKLAHIR_MGTS) : '',
					'anakKe' => !empty($dataML->TMRBL_ANAK_KE) ? ($dataML->TMRBL_ANAK_KE) : '',
					'beratBadan' => !empty($dataML->TMRBL_BB_LAHIR) ? ($dataML->TMRBL_BB_LAHIR) : '',
					'panjang' => !empty($dataML->TMRBL_PJ_LAHIR) ? ($dataML->TMRBL_PJ_LAHIR) : '',
					'lingkarKepala' => !empty($dataML->TMRBL_LK_LAHIR) ? ($dataML->TMRBL_LK_LAHIR) : '',
					'keadaanBayi' => !empty($dataML->TMRBL_KEADAAN_BAYI) ? ($dataML->TMRBL_KEADAAN_BAYI) : '',
					'caraMelahirkan' => !empty($dataML->RF_CR_MLHRKN_RCMLHR_KD) ? ($dataML->RF_CR_MLHRKN_RCMLHR_KD) : '',
					'diagnosaKelahiran' => !empty($dataML->TMRBL_DIAGNOSA_BAYI) ? ($dataML->TMRBL_DIAGNOSA_BAYI) : '',
					'isRs' => !empty($dataML->TKLAHIR_IS_RS) ? ($dataML->TKLAHIR_IS_RS) : '',
					'isDokter' => !empty($dataML->TKLAHIR_IS_DOKTER) ? ($dataML->TKLAHIR_IS_DOKTER) : '',
					'kodePegawai' => !empty($dataML->MST_PEGAWAI_MPG_KODE) ? ($dataML->MST_PEGAWAI_MPG_KODE) : '',
					'noSurat' => !empty($dataML->TMRBL_NO_SURAT) ? ($dataML->TMRBL_NO_SURAT) : '',
					'statusInfeksi' => !empty($dataML->TMRBL_STATUS_INFEKSI) ? ($dataML->TMRBL_STATUS_INFEKSI) : '',
					'penyebabInfeksi' => !empty($dataML->REF_PNYBAB_INFKS_RPI_KD) ? ($dataML->REF_PNYBAB_INFKS_RPI_KD) : '',
					'statusKetunaan' => !empty($dataML->TMRBL_STATUS_TUNA) ? ($dataML->TMRBL_STATUS_TUNA) : '',
					'jenisKetunaan' => !empty($dataML->REF_JNS_KTUNA_RJTUNA_KD) ? ($dataML->REF_JNS_KTUNA_RJTUNA_KD) : '',
					'sebabKetunaan' => !empty($dataML->REF_SEBAB_KTUNA_RSKTUNA_KD) ? ($dataML->REF_SEBAB_KTUNA_RSKTUNA_KD) : '',
					'kematianPerinatal' => !empty($dataML->REF_KMTAN_PRINTL_RKPERI_KD) ? ($dataML->REF_KMTAN_PRINTL_RKPERI_KD) : '',
					'sebabMeninggal' => !empty($dataML->REF_SEBAB_MNGL_RSM_KODE) ? ($dataML->REF_SEBAB_MNGL_RSM_KODE) : '',
					'namaKematianPerinatal' => !empty($dataML->RKPERI_NAMA) ? ($dataML->RKPERI_NAMA) : '',
					'namaSebabMeninggal' => !empty($dataML->RSM_NAMA) ? ($dataML->RSM_NAMA) : '',
					'namaCaraBantuLahir' => !empty($dataML->RCMLAHIR_NAMA) ? ($dataML->RCMLAHIR_NAMA) : '',
					'namaPenolongPelaksana' => !empty($dataML->MPG_NAMA) ? ($dataML->MPG_NAMA) : '',
					'gelarDepan' => !empty($dataML->MPG_GELAR_DEPAN) ? ($dataML->MPG_GELAR_DEPAN) : '',
					'gelarBelakang' => !empty($dataML->MPG_GELAR_BELAKANG) ? ($dataML->MPG_GELAR_BELAKANG) : '',
					'namaPenyebabInfeksi' => !empty($dataML->RPI_NAMA) ? ($dataML->RPI_NAMA) : '',
					'namaPenyebabKetunaan' => !empty($dataML->RSKTUNA_NAMA) ? ($dataML->RSKTUNA_NAMA) : '',
					'namaJenisKetunaan' => !empty($dataML->RJTUNA_NAMA) ? ($dataML->RJTUNA_NAMA) : ''
				);
				$response['data'] = $data;
			}
		}
		echo json_encode($response);
	}

	function loadProdukComplete() {
		if (!empty($_GET['q'])) {
			$data = $this->global_pelayanan_model->loadProdukComplete($_GET['q']);
			if ($data != FALSE) {
				foreach ($data->result() as $row) {
					$dataProduk[] = array("id" => $row->MPRO_KODE,
						"namaProduk" => $row->MPRO_NAMA,
						"text" => $row->MPRO_KODE . ' - ' . $row->MPRO_NAMA);
				}
			} else {
				$dataProduk[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
			}
			echo json_encode($dataProduk);
		}
	}

	public function loadRiwayatPasienComplete() {
		$response = array(
			'valid' => false,
			'dataPA' => NULL,
			'dataIcd10' => NULL,
			'dataIcd9Cm' => NULL,
			'dataML' => NULL,
			'dataKL' => NULL,
			'dataLB' => NULL,
			'dataInos' => NULL,
			'dataCheckout' => NULL,
			'dataDiagnosaMeninggalCheckout' => NULL,
			'dataDokterPj' => NULL,
			'dataHistoryDokterPj' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$response['valid'] = true;
			$param = array(
				'idKunjungan' => $_POST['idKunjungan']
			);
			$dataPA = array();
			$dataIcd10 = array();
			$dataIcd9Cm = array();
			$dataInos = array();
			$dataCheckout = array();
			$dataDiagnosaMeninggalCheckout = array();
			$dataDokterPj = array();
			$dataHistoryDokterPj = array();
			$dataPemeriksaanAwal = $this->global_pelayanan_model->loadDataPemeriksaanAwal($param);
			if ($dataPemeriksaanAwal != FALSE) {
				$dataPA = array(
					'idAwal' => !empty($dataPemeriksaanAwal->TPAWAL_ID) ? ( $dataPemeriksaanAwal->TPAWAL_ID) : '',
					'noRegPw' => !empty($dataPemeriksaanAwal->TPAWAL_NOREG) ? ( $dataPemeriksaanAwal->TPAWAL_NOREG) : '',
					'dokterPw' => !empty($dataPemeriksaanAwal->MST_PEGAWAI_MPG_KODE) ? ( $dataPemeriksaanAwal->MST_PEGAWAI_MPG_KODE) : '',
					'namaDokter' => !empty($dataPemeriksaanAwal->MPG_NAMA) ? ( $dataPemeriksaanAwal->MPG_NAMA) : '',
					'bbPw' => !empty($dataPemeriksaanAwal->TPAWAL_BB) ? ( $dataPemeriksaanAwal->TPAWAL_BB) : '',
					'tbPw' => !empty($dataPemeriksaanAwal->TPAWAL_TB) ? ( $dataPemeriksaanAwal->TPAWAL_TB) : '',
					'imtPw' => !empty($dataPemeriksaanAwal->TPAWAL_IMT) ? ( $dataPemeriksaanAwal->TPAWAL_IMT) : '',
					'tekananDarahPw' => !empty($dataPemeriksaanAwal->TPAWAL_TD) ? ( $dataPemeriksaanAwal->TPAWAL_TD) : '',
					'suhuPw' => !empty($dataPemeriksaanAwal->TPAWAL_SUHU) ? ( $dataPemeriksaanAwal->TPAWAL_SUHU) : '',
					'nadiPw' => !empty($dataPemeriksaanAwal->TPAWAL_NADI) ? ( $dataPemeriksaanAwal->TPAWAL_NADI) : '',
					'nafasPw' => !empty($dataPemeriksaanAwal->TPAWAL_RESPIRASI) ? ( $dataPemeriksaanAwal->TPAWAL_RESPIRASI) : '',
					'penyebabSakitPw' => !empty($dataPemeriksaanAwal->REF_PENYEBAB_SAKIT_RPS_KODE) ? ( $dataPemeriksaanAwal->REF_PENYEBAB_SAKIT_RPS_KODE) : '',
					'tingkatGawatPw' => !empty($dataPemeriksaanAwal->REF_TINGKAT_GAWAT_RTGWT_KODE) ? ( $dataPemeriksaanAwal->REF_TINGKAT_GAWAT_RTGWT_KODE) : '',
					'kondisiUmumPw' => !empty($dataPemeriksaanAwal->TPAWAL_KONDISI_UMUM) ? ( $dataPemeriksaanAwal->TPAWAL_KONDISI_UMUM) : '',
					'kesadaranPw' => !empty($dataPemeriksaanAwal->TPAWAL_KESADARAN) ? ( $dataPemeriksaanAwal->TPAWAL_KESADARAN) : '',
					'catatanKhususPw' => !empty($dataPemeriksaanAwal->TPAWAL_CT) ? ( $dataPemeriksaanAwal->TPAWAL_CT) : '',
					'kepalaPw' => !empty($dataPemeriksaanAwal->TPAWAL_KEPALA) ? ( $dataPemeriksaanAwal->TPAWAL_KEPALA) : '',
					'leherPw' => !empty($dataPemeriksaanAwal->TPAWAL_LEHER) ? ( $dataPemeriksaanAwal->TPAWAL_LEHER) : '',
					'thoraxPw' => !empty($dataPemeriksaanAwal->TPAWAL_THORAX) ? ( $dataPemeriksaanAwal->TPAWAL_THORAX) : '',
					'abdomenPw' => !empty($dataPemeriksaanAwal->TPAWAL_ABDOMEN) ? ( $dataPemeriksaanAwal->TPAWAL_ABDOMEN) : '',
					'ekstrimitasPw' => !empty($dataPemeriksaanAwal->TPAWAL_EXTREMITAS) ? ( $dataPemeriksaanAwal->TPAWAL_EXTREMITAS) : '',
					'statusLocalisPw' => !empty($dataPemeriksaanAwal->TPAWAL_STATUS_LOCALIS) ? ( $dataPemeriksaanAwal->TPAWAL_STATUS_LOCALIS) : '',
					'alergiPw' => !empty($dataPemeriksaanAwal->TPAWAL_ALERGI) ? ( $dataPemeriksaanAwal->TPAWAL_ALERGI) : '',
					'alergiObat' => !empty($dataPemeriksaanAwal->TPAWAL_ALERGI_OBAT) ? ( $dataPemeriksaanAwal->TPAWAL_ALERGI_OBAT) : '',
					'jenisdiagnosaPw' => !empty($dataPemeriksaanAwal->REF_JENIS_DIAGNOSA_RJDIAG_KODE) ? ( $dataPemeriksaanAwal->REF_JENIS_DIAGNOSA_RJDIAG_KODE) : '',
					'jenisKasusPw' => !empty($dataPemeriksaanAwal->REF_JENIS_KASUS_RJKS_KODE) ? ( $dataPemeriksaanAwal->REF_JENIS_KASUS_RJKS_KODE) : '',
					'icdPw' => !empty($dataPemeriksaanAwal->MST_ICD10CODE_MICD10_KODE) ? ( $dataPemeriksaanAwal->MST_ICD10CODE_MICD10_KODE) : '',
					'namaDiagnosa' => !empty($dataPemeriksaanAwal->MICD10_PENYAKIT) ? ( $dataPemeriksaanAwal->MICD10_PENYAKIT) : '',
					'ketDiagnosa' => !empty($dataPemeriksaanAwal->TPAWAL_KET_DIAG) ? ($dataPemeriksaanAwal->TPAWAL_KET_DIAG) : '',
					'anamnesa' => !empty($dataPemeriksaanAwal->TPAWAL_ANAMNESA) ? ($dataPemeriksaanAwal->TPAWAL_ANAMNESA) : '',
					'namaSmf' => !empty($dataPemeriksaanAwal->MSMF_NAMA) ? ($dataPemeriksaanAwal->MSMF_NAMA) : ''
				);
				$response['dataPA'] = $dataPA;
			}

			$dataDiagnosaIcd10 = $this->global_pelayanan_model->loadDiagnosaIcd10($_POST['idKunjungan']);
			if ($dataDiagnosaIcd10 != FALSE) {
				foreach ($dataDiagnosaIcd10->result() as $row) {
					$dataIcd10[] = array(
						'jenisDiagnosa' => !empty($row->RJDIAG_NAMA) ? ( $row->RJDIAG_NAMA) : '',
						'jenisKasus' => !empty($row->RJKS_NAMA) ? ( $row->RJKS_NAMA) : '',
						'kodeDiagnosa' => !empty($row->MST_ICD10CD_MICD10_KD) ? ( $row->MST_ICD10CD_MICD10_KD) : '',
						'namaDiagnosa' => !empty($row->MICD10_PENYAKIT) ? ( $row->MICD10_PENYAKIT) : '',
						'keteranganDiagnosa' => !empty($row->DTDAKHIR_KET_DIAG) ? ( $row->DTDAKHIR_KET_DIAG) : '',
						'userId' => !empty($row->DTDAKHIR_USERUPDATE) ? ( $row->DTDAKHIR_USERUPDATE) : ''
					);
				}
				$response['dataIcd10'] = $dataIcd10;
			}

			$dataProsedureIcd9Cm = $this->global_pelayanan_model->loadProsedurIcd9Cm($_POST['idKunjungan']);
			if ($dataProsedureIcd9Cm != FALSE) {
				foreach ($dataProsedureIcd9Cm->result() as $row) {
					$dataIcd9Cm[] = array(
						'jenisTindakan' => !empty($row->RJTIND_NAMA) ? ( $row->RJTIND_NAMA) : '',
						'tanggalTindakan' => !empty($row->TMRCTIND_TGL) ? ( $row->TMRCTIND_TGL) : '',
						'namaTindakan' => !empty($row->MPRO_NAMA) ? ( $row->MPRO_NAMA) : '',
						'indexIcd9Cm' => !empty($row->MST_ICD9CM_MICD9CM_KODE) ? ( $row->MST_ICD9CM_MICD9CM_KODE) : '',
						'namaIcd9Cm' => !empty($row->ICD9CM_KETERANGAN) ? ( $row->ICD9CM_KETERANGAN) : '',
						'userId' => !empty($row->TMRCTIND_USERUPDATE) ? ( $row->TMRCTIND_USERUPDATE) : '',
					);
				}
				$response['dataIcd9Cm'] = $dataIcd9Cm;
			}

			$dataInfeksiNosokomial = $this->global_pelayanan_model->loadDataInos($_POST['idKunjungan']);
			if ($dataInfeksiNosokomial != FALSE) {
				foreach ($dataInfeksiNosokomial->result() as $row) {
					$dataInos[] = array(
						'isInfeksi' => !empty($row->TINOS_IS_INFEKSI) ? ($row->TINOS_IS_INFEKSI) : '',
						'statusInfeksi' => !empty($row->STATUS_INFEKSI) ? ($row->STATUS_INFEKSI) : '',
						'kodeAlasanInos' => !empty($row->REF_ALASAN_RALS_KODE) ? ($row->REF_ALASAN_RALS_KODE) : '',
						'tanggalInos' => !empty($row->TGL_JAM) ? ($row->TGL_JAM) : '',
						'namaRuangInos' => !empty($row->RUANG_INOS) ? ($row->RUANG_INOS) : '',
						'statusBatalInos' => !empty($row->TINOS_STATUS_BATAL) ? ($row->TINOS_STATUS_BATAL) : '',
						'statusBatal' => !empty($row->STATUS_BATAL) ? ($row->STATUS_BATAL) : '',
						'namaAlasanInos' => !empty($row->RALS_NAMA) ? ($row->RALS_NAMA) : '',
						'ketBatalInos' => !empty($row->TINOS_KET_BATAL) ? ($row->TINOS_KET_BATAL) : '',
						'idInos' => !empty($row->TINOS_ID) ? ($row->TINOS_ID) : '',
						'jenisInfeksiInos' => !empty($row->RJINFEK_NAMA) ? ($row->RJINFEK_NAMA) : '',
						'statusPasienInos' => !empty($row->RSPI_NAMA) ? ($row->RSPI_NAMA) : '',
						'penyebabInfeksiInos' => !empty($row->RPI_NAMA) ? ($row->RPI_NAMA) : '',
						'userId' => !empty($row->TINOS_USERUPDATE) ? ($row->TINOS_USERUPDATE) : ''
					);
				}
				$response['dataInos'] = $dataInos;
			}

			$dataDokterPenanggungJawab = $this->global_pelayanan_model->loadDokterPenanggungJawab($param);
			if ($dataDokterPenanggungJawab != FALSE) {
				$dataDokterPj = array(
					'idDokterPJ' => !empty($dataDokterPenanggungJawab->TMRPJPLY_ID) ? ($dataDokterPenanggungJawab->TMRPJPLY_ID) : '',
					'kodeDokter' => !empty($dataDokterPenanggungJawab->MST_PEG_MPG_KODE) ? ($dataDokterPenanggungJawab->MST_PEG_MPG_KODE) : '',
					'namaDokter' => !empty($dataDokterPenanggungJawab->MPG_NAMA) ? ($dataDokterPenanggungJawab->MPG_NAMA) : '',
					'namaDokterResident' => !empty($dataDokterPenanggungJawab->TMRPJPLY_NAMA) ? ($dataDokterPenanggungJawab->TMRPJPLY_NAMA) : '',
					'idKunjungan' => !empty($dataDokterPenanggungJawab->TKPAS_ID) ? ($dataDokterPenanggungJawab->TKPAS_ID) : '',
					'noreg' => !empty($dataDokterPenanggungJawab->TKPAS_NOREG) ? ($dataDokterPenanggungJawab->TKPAS_NOREG) : '',
					'norm' => !empty($dataDokterPenanggungJawab->TKPAS_NOMR) ? ($dataDokterPenanggungJawab->TKPAS_NOMR) : ''
				);
				$response['dataDokterPj'] = $dataDokterPj;
			}

			$dataHistoryDokterPenanggungJawab = $this->global_pelayanan_model->loadHistoryDokterPenanggungJawab($param);
			if ($dataHistoryDokterPenanggungJawab != FALSE) {
				foreach ($dataHistoryDokterPenanggungJawab->result() as $row) {
					$dataHistoryDokterPj[] = array(
						'idUbahDokterPJ' => !empty($row->TUPJPLY_ID) ? ($row->TUPJPLY_ID) : '',
						'tanggalUbah' => !empty($row->TUPJPLY_TANGGAL) ? ($row->TUPJPLY_TANGGAL) : '',
						'idDokterPJ' => !empty($row->TR_MR_PJ_TMRPJPLY_ID_AWAL) ? ($row->TR_MR_PJ_TMRPJPLY_ID_AWAL) : '',
						'kodeDokter' => !empty($row->MST_PEGAWAI_MPG_KODE_AWAL) ? ($row->MST_PEGAWAI_MPG_KODE_AWAL) : '',
						'namaDokter' => !empty($row->MPG_NAMA) ? ($row->MPG_NAMA) : '',
						'alasanUbah' => !empty($row->RALS_NAMA) ? ($row->RALS_NAMA) : '',
						'keteranganUbah' => !empty($row->TUPJPLY_KET_UBAH) ? ($row->TUPJPLY_KET_UBAH) : '',
					);
				}
				$response['dataHistoryDokterPj'] = $dataHistoryDokterPj;
			}

			$db_keluar = $this->global_pelayanan_model->loadRegistrasiKeluar($_POST['idKunjungan']);
			if ($db_keluar) {
				$db_keluar = $db_keluar->row();
				$response['dataCheckout'] = array(
					'idKondisiAkhir' => !empty($db_keluar->KODE_TRANSAKSI) ? ($db_keluar->KODE_TRANSAKSI) : '',
					'tglKeluar' => !empty($db_keluar->TGL_KELUAR) ? ($db_keluar->TGL_KELUAR) : '',
					'jamKeluar' => !empty($db_keluar->JAM_KELUAR) ? ($db_keluar->JAM_KELUAR) : '',
					'namaKondisiAkhir' => !empty($db_keluar->KODE_CARA_KELUAR) ? ($db_keluar->KODE_CARA_KELUAR) : '',
					'statusKondisiAkhir' => !empty($db_keluar->KODE_KEADAAN_KELUAR) ? ($db_keluar->KODE_KEADAAN_KELUAR) : '',
					'isMeninggal' => !empty($db_keluar->IS_MENINGGAL) ? ($db_keluar->IS_MENINGGAL) : '',
					'tglMeninggal' => !empty($db_keluar->TGL_MENINGGAL) ? ($db_keluar->TGL_MENINGGAL) : '',
					'jamMeningggal' => !empty($db_keluar->JAM_MENINGGAL) ? ($db_keluar->JAM_MENINGGAL) : '',
					'kodeSebabMeninggal' => !empty($db_keluar->KODE_SEBAB_MENINGGAL) ? ($db_keluar->KODE_SEBAB_MENINGGAL) : '',
					'jenisDiagnosa' => !empty($db_keluar->KODE_JENIS_DIAGNOSA) ? ($db_keluar->KODE_JENIS_DIAGNOSA) : '',
					'namaDiagnosa' => !empty($db_keluar->NAMA_DIAGNOSA) ? ($db_keluar->NAMA_DIAGNOSA) : '',
					'icdDiagnosa' => !empty($db_keluar->KODE_ICD10) ? ($db_keluar->KODE_ICD10) : '',
					'namaICD' => !empty($db_keluar->NAMA_ICD10) ? ($db_keluar->NAMA_ICD10) : '',
					'ketDiag' => !empty($db_keluar->KETERANGAN_DIAGNOSA) ? ($db_keluar->KETERANGAN_DIAGNOSA) : '',
				);
			}

			$dataDiagnosaMeninggalCheckoutRegistasi = $this->global_pelayanan_model->loadDiagnosaMeninggalRegistrasiKeluar($_POST['idKunjungan']);
			if ($dataDiagnosaMeninggalCheckoutRegistasi != FALSE) {
				foreach ($dataDiagnosaMeninggalCheckoutRegistasi->result() as $row)
					$dataDiagnosaMeninggalCheckout[] = array(
						'kodeJenisDiagnosa' => !empty($row->REF_JNS_DGNS_RJDG_KD) ? ($row->REF_JNS_DGNS_RJDG_KD) : '',
						'namaJenisDiagnosa' => !empty($row->RJDIAG_NAMA) ? ($row->RJDIAG_NAMA) : '',
						'kodeDiagnosa' => !empty($row->MST_ICD10CD_MICD10_KD) ? ($row->MST_ICD10CD_MICD10_KD) : '',
						'namaDiagnosa' => !empty($row->MICD10_PENYAKIT) ? ($row->MICD10_PENYAKIT) : '',
						'keteranganDiagnosa' => !empty($row->TDIAGM_KET_DIAG) ? ($row->TDIAGM_KET_DIAG) : '',
						'userId' => !empty($row->TDIAGM_USERUPDATE) ? ($row->TDIAGM_USERUPDATE) : ''
					);
				$response['dataDiagnosaMeninggalCheckout'] = $dataDiagnosaMeninggalCheckout;
			}

			$dataKelahiran = $this->global_pelayanan_model->loadDataKelahiran($_POST['idKunjungan']);
			if ($dataKelahiran != FALSE) {
				$dataKL = array(
					'idKelahiran' => !empty($dataKelahiran->TMRBL_ID) ? ($dataKelahiran->TMRBL_ID) : '',
					'idKunjungan' => !empty($dataKelahiran->TRANS_KUNJ_PASIEN_TKPAS_ID) ? ($dataKelahiran->TRANS_KUNJ_PASIEN_TKPAS_ID) : '',
					'normIbu' => !empty($dataKelahiran->TBAYI_NOMR_IBU) ? ($dataKelahiran->TBAYI_NOMR_IBU) : '',
					'namaIbu' => !empty($dataKelahiran->TKLAHIR_NAMA_IBU) ? ($dataKelahiran->TKLAHIR_NAMA_IBU) : '',
					'namaAyah' => !empty($dataKelahiran->TKLAHIR_NAMA_AYAH) ? ($dataKelahiran->TKLAHIR_NAMA_AYAH) : '',
					'masaGestasi' => !empty($dataKelahiran->TKLAHIR_MGTS) ? ($dataKelahiran->TKLAHIR_MGTS) : '',
					'anakKe' => !empty($dataKelahiran->TMRBL_ANAK_KE) ? ($dataKelahiran->TMRBL_ANAK_KE) : '',
					'beratBadan' => !empty($dataKelahiran->TMRBL_BB_LAHIR) ? ($dataKelahiran->TMRBL_BB_LAHIR) : '',
					'panjang' => !empty($dataKelahiran->TMRBL_PJ_LAHIR) ? ($dataKelahiran->TMRBL_PJ_LAHIR) : '',
					'lingkarKepala' => !empty($dataKelahiran->TMRBL_LK_LAHIR) ? ($dataKelahiran->TMRBL_LK_LAHIR) : '',
					'keadaanBayi' => !empty($dataKelahiran->TMRBL_KEADAAN_BAYI) ? ($dataKelahiran->TMRBL_KEADAAN_BAYI) : '',
					'caraMelahirkan' => !empty($dataKelahiran->RF_CR_MLHRKN_RCMLHR_KD) ? ($dataKelahiran->RF_CR_MLHRKN_RCMLHR_KD) : '',
					'diagnosaKelahiran' => !empty($dataKelahiran->TMRBL_DIAGNOSA_BAYI) ? ($dataKelahiran->TMRBL_DIAGNOSA_BAYI) : '',
					'isRs' => !empty($dataKelahiran->TKLAHIR_IS_RS) ? ($dataKelahiran->TKLAHIR_IS_RS) : '',
					'isDokter' => !empty($dataKelahiran->TKLAHIR_IS_DOKTER) ? ($dataKelahiran->TKLAHIR_IS_DOKTER) : '',
					'kodePegawai' => !empty($dataKelahiran->MST_PEGAWAI_MPG_KODE) ? ($dataKelahiran->MST_PEGAWAI_MPG_KODE) : '',
					'noSurat' => !empty($dataKelahiran->TMRBL_NO_SURAT) ? ($dataKelahiran->TMRBL_NO_SURAT) : '',
					'statusInfeksi' => !empty($dataKelahiran->TMRBL_STATUS_INFEKSI) ? ($dataKelahiran->TMRBL_STATUS_INFEKSI) : '',
					'penyebabInfeksi' => !empty($dataKelahiran->REF_PNYBAB_INFKS_RPI_KD) ? ($dataKelahiran->REF_PNYBAB_INFKS_RPI_KD) : '',
					'statusKetunaan' => !empty($dataKelahiran->TMRBL_STATUS_TUNA) ? ($dataKelahiran->TMRBL_STATUS_TUNA) : '',
					'jenisKetunaan' => !empty($dataKelahiran->REF_JNS_KTUNA_RJTUNA_KD) ? ($dataKelahiran->REF_JNS_KTUNA_RJTUNA_KD) : '',
					'sebabKetunaan' => !empty($dataKelahiran->REF_SEBAB_KTUNA_RSKTUNA_KD) ? ($dataKelahiran->REF_SEBAB_KTUNA_RSKTUNA_KD) : '',
					'kematianPerinatal' => !empty($dataKelahiran->REF_KMTAN_PRINTL_RKPERI_KD) ? ($dataKelahiran->REF_KMTAN_PRINTL_RKPERI_KD) : '',
					'sebabMeninggal' => !empty($dataKelahiran->REF_SEBAB_MNGL_RSM_KODE) ? ($dataKelahiran->REF_SEBAB_MNGL_RSM_KODE) : '',
					'namaKematianPerinatal' => !empty($dataKelahiran->RKPERI_NAMA) ? ($dataKelahiran->RKPERI_NAMA) : '',
					'namaSebabMeninggal' => !empty($dataKelahiran->RSM_NAMA) ? ($dataKelahiran->RSM_NAMA) : '',
					'namaCaraBantuLahir' => !empty($dataKelahiran->RCMLAHIR_NAMA) ? ($dataKelahiran->RCMLAHIR_NAMA) : '',
					'namaPenolongPelaksana' => !empty($dataKelahiran->MPG_NAMA) ? ($dataKelahiran->MPG_NAMA) : '',
					'gelarDepan' => !empty($dataKelahiran->MPG_GELAR_DEPAN) ? ($dataKelahiran->MPG_GELAR_DEPAN) : '',
					'gelarBelakang' => !empty($dataKelahiran->MPG_GELAR_BELAKANG) ? ($dataKelahiran->MPG_GELAR_BELAKANG) : '',
					'namaPenyebabInfeksi' => !empty($dataKelahiran->RPI_NAMA) ? ($dataKelahiran->RPI_NAMA) : '',
					'namaPenyebabKetunaan' => !empty($dataKelahiran->RSKTUNA_NAMA) ? ($dataKelahiran->RSKTUNA_NAMA) : '',
					'namaJenisKetunaan' => !empty($dataKelahiran->RJTUNA_NAMA) ? ($dataKelahiran->RJTUNA_NAMA) : ''
				);
				$response['dataKL'] = $dataKL;
			}

			$dataMelahirkan = $this->global_pelayanan_model->loadDataMelahirkanRiwayat($_POST['idKunjungan']);
			if ($dataMelahirkan != FALSE) {
				$dataML = array(
					'tanggalMelahirkan' => !empty($dataMelahirkan->TGL_LAHIR) ? ($dataMelahirkan->TGL_LAHIR) : '',
					'jamMelahirkan' => !empty($dataMelahirkan->JAM_LAHIR) ? ($dataMelahirkan->JAM_LAHIR) : '',
					'tempatMelahirkan' => !empty($dataMelahirkan->TKLAHIR_IS_RS) ? ($dataMelahirkan->TKLAHIR_IS_RS) : '',
					'penolongPeserta' => !empty($dataMelahirkan->TKLAHIR_IS_DOKTER) ? ($dataMelahirkan->TKLAHIR_IS_DOKTER) : '',
					'penolongPersalinan' => !empty($dataMelahirkan->MPG_NAMA) ? ($dataMelahirkan->MPG_NAMA) : '',
					'gelarDepan' => !empty($dataMelahirkan->MPG_GELAR_DEPAN) ? ($dataMelahirkan->MPG_GELAR_DEPAN) : '',
					'gelarBelakang' => !empty($dataMelahirkan->MPG_GELAR_BELAKANG) ? ($dataMelahirkan->MPG_GELAR_BELAKANG) : '',
					'masaGestasi' => !empty($dataMelahirkan->TKLAHIR_MGTS) ? ($dataMelahirkan->TKLAHIR_MGTS) : '',
					'caraMelahirkan' => !empty($dataMelahirkan->RCMLAHIR_NAMA) ? ($dataMelahirkan->RCMLAHIR_NAMA) : '',
					'komplikasiMelahirkan' => !empty($dataMelahirkan->RKMLAHIR_NAMA) ? ($dataMelahirkan->RKMLAHIR_NAMA) : '',
					'statusTransfusi' => !empty($dataMelahirkan->TKLAHIR_IS_TRANSFUSI) ? ($dataMelahirkan->TKLAHIR_IS_TRANSFUSI) : '',
					'cc' => !empty($dataMelahirkan->TKLAHIR_CC_TRANSFUSI) ? ($dataMelahirkan->TKLAHIR_CC_TRANSFUSI) : '',
					'kehamilanKe' => !empty($dataMelahirkan->THML_HAMIL_KE) ? ($dataMelahirkan->THML_HAMIL_KE) : '',
					'melahirkanKe' => !empty($dataMelahirkan->THML_LAHIR_KE) ? ($dataMelahirkan->THML_LAHIR_KE) : '',
					'pemeriksaanAntenatal' => !empty($dataMelahirkan->THML_ANTENATAL) ? ($dataMelahirkan->THML_ANTENATAL) : '',
					'tanggalMelahirkanSebelum' => !empty($dataMelahirkan->TGL_HAMIL) ? ($dataMelahirkan->TGL_HAMIL) : '',
					'jamMelahirkanSebelum' => !empty($dataMelahirkan->JAM_HAMIL) ? ($dataMelahirkan->JAM_HAMIL) : '',
					'isGemeli' => !empty($dataMelahirkan->TBAYI_IS_GEMELI) ? ($dataMelahirkan->TBAYI_IS_GEMELI) : '',
					'jumlahBayi' => !empty($dataMelahirkan->TBAYI_JML_BAYI) ? ($dataMelahirkan->TBAYI_JML_BAYI) : '',
					'keadaanLahir' => !empty($dataMelahirkan->RKL_NAMA) ? ($dataMelahirkan->RKL_NAMA) : '',
					'aborsi' => !empty($dataMelahirkan->THML_ABORSI) ? ($dataMelahirkan->THML_ABORSI) : '',
					'alasanAborsi' => !empty($dataMelahirkan->THML_ALASAN_ABORSI) ? ($dataMelahirkan->THML_ALASAN_ABORSI) : '',
					'jumlahHidup' => !empty($dataMelahirkan->THML_JML_LAHIR_HIDUP) ? ($dataMelahirkan->THML_JML_LAHIR_HIDUP) : ''
				);
				$response['dataML'] = $dataML;
			}

			$dataListBayi = $this->global_pelayanan_model->loadDataListPasienBayi($_POST['idKunjungan']);
			if ($dataListBayi != FALSE) {
				foreach ($dataListBayi->result() as $row) {
					$dataLB[] = array(
						'namaPasien' => !empty($row->MPAS_NAMA) ? ($row->MPAS_NAMA) : '',
						'normPasien' => !empty($row->MPAS_NORM) ? ($row->MPAS_NORM) : '',
						'jenisKelamin' => !empty($row->MPAS_GENDER) ? ($row->MPAS_GENDER) : '',
						'isBatal' => !empty($row->TKPAS_ISBATAL) ? ($row->TKPAS_ISBATAL) : '0',
					);
				}
				$response['dataLB'] = $dataLB;
			}
		}
		echo json_encode($response);
	}

	public function loadDataCetakanTindakanMedis() {
		$response = array(
			'valid' => false,
			'infoRs' => NULL,
			'infoPribadi' => NULL,
			'infoTindakan' => NULL,
			'hargaTerbilang' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$response['valid'] = true;
			$cari = array(
				'idKunjungan' => !empty($_POST['idKunjungan']) ? ($_POST['idKunjungan']) : '',
				'kodeRuang' => isset($_POST['kodeRuang']) ? ($_POST['kodeRuang']) : '',
			);
			//part info rs
			$dataInfoRs = $this->global_pelayanan_model->infoRs();
			if ($dataInfoRs != FALSE) {
				$infoRs = array(
					'namaRs' => !empty($dataInfoRs->MRS_NAMA) ? ( $dataInfoRs->MRS_NAMA) : '',
					'alamatRs' => !empty($dataInfoRs->MRS_ALAMAT) ? ( $dataInfoRs->MRS_ALAMAT) : '',
					'telpRs' => !empty($dataInfoRs->MRS_TELP1) ? ( $dataInfoRs->MRS_TELP1) : '',
					'faksRs' => !empty($dataInfoRs->MRS_FAX1) ? ( $dataInfoRs->MRS_FAX1) : '',
					'kotaRs' => $dataInfoRs->MRS_KOTA . ',' . dateIndonesiaLable(date("d-m-Y")),
					'namaUser' => $this->session->userdata('fullname')
				);
				$response['infoRs'] = $infoRs;
			}
			//part info pribadi cetakan
			$dataInfoPersonal = $this->global_pelayanan_model->loadDataPersonalCetakanTindakanMedis($cari);
			if ($dataInfoPersonal != FALSE) {
				if (!empty($_POST['kodeRuang'])) {
					$poliklinikRuang = $dataInfoPersonal->POLIKLINIK_RUANG;
					$namaKelas = $dataInfoPersonal->NAMA_KELAS;
				} else {
					if ($dataInfoPersonal->REF_JENIS_PELAYANAN_RJPLY_KODE == '04') {
						$poliklinikRuang = $dataInfoPersonal->POLIKLINIK_RUANG_ASAL;
						$namaKelas = $dataInfoPersonal->NAMA_KELAS_ASAL;
					} else {
						if ($dataInfoPersonal->REF_JENIS_PELAYANAN_RJPLY_KODE == '02') {
							$poliklinikRuang = 'Semua Ruang';
							$namaKelas = 'Semua Kelas';
						} else {
							$poliklinikRuang = $dataInfoPersonal->POLIKLINIK_RUANG;
							$namaKelas = $dataInfoPersonal->NAMA_KELAS;
						}
					}
				}
				$infoPersonal = array(
					'norm' => !empty($dataInfoPersonal->TKPAS_NOMR) ? ( $dataInfoPersonal->TKPAS_NOMR) : '',
					'nama' => !empty($dataInfoPersonal->MPAS_NAMA) ? ( $dataInfoPersonal->MPAS_NAMA) : '',
					'tanggalLahir' => !empty($dataInfoPersonal->MPAS_TGL_LHR) ? ( $dataInfoPersonal->MPAS_TGL_LHR) : '',
					'poliklinikRuang' => $poliklinikRuang,
					'namaKelas' => $namaKelas,
					'noreg' => !empty($dataInfoPersonal->TKPAS_NOREG) ? ( $dataInfoPersonal->TKPAS_NOREG) : '',
					'tanggalRegistrasi' => !empty($dataInfoPersonal->TKPAS_TGL_REG) ? ( $dataInfoPersonal->TKPAS_TGL_REG) : '',
					'umur' => !empty($dataInfoPersonal->UMUR) ? ( $dataInfoPersonal->UMUR) : '',
					'caraBayar' => !empty($dataInfoPersonal->RCB_NAMA) ? ( $dataInfoPersonal->RCB_NAMA) : '',
					'alamat' => !empty($dataInfoPersonal->MPAS_ALAMAT) ? ( $dataInfoPersonal->MPAS_ALAMAT) : ''
				);
				$response['infoPribadi'] = $infoPersonal;
			}
			//part tindakan medis cetakan
			$dataTindakan = $this->global_pelayanan_model->loadDataCetakanTindakanMedis($cari);
			$totalHarga = 0;
			$count = 0;
			$no = '';
			$kodeProduk = NULL;
			if ($dataTindakan != FALSE) {
				foreach ($dataTindakan->result() as $row) {
					if ($kodeProduk != $row->MST_PRODUK_MPRO_KODE) {
						$count++;
						$no = $count;
						$namaProduk = $row->MPRO_NAMA;
						$harga = !empty($row->TPPAS_HARGA) ? ($row->TPPAS_HARGA) : '';
						$totalHarga += $row->TPPAS_HARGA;
					} else {
						$no = NULL;
						$namaProduk = NULL;
						$harga = NULL;
					}

					$infoTindakan[] = array(
						'no' => $no,
						'kodePegawai' => !empty($row->MST_PEG_MPG_KODE) ? ($row->MST_PEG_MPG_KODE) : '',
						'kodeProduk' => !empty($row->MST_PRODUK_MPRO_KODE) ? ($row->MST_PRODUK_MPRO_KODE) : '',
						'namaProduk' => $namaProduk,
						'namaPelaksana' => !empty($row->MPG_NAMA) ? ($row->MPG_NAMA) : '',
						'qty' => !empty($row->TPPAS_QTY) ? ($row->TPPAS_QTY) : '',
						'harga' => $harga
					);
					$kodeProduk = $row->MST_PRODUK_MPRO_KODE;
				}
				$infoTindakan[] = array(
					'no' => '',
					'kodePegawai' => '',
					'kodeProduk' => '',
					'namaProduk' => '',
					'namaPelaksana' => 'TOTAL TINDAKAN',
					'qty' => '',
					'harga' => $totalHarga,
				);
				$infoTindakan[] = array(
					'no' => '',
					'kodePegawai' => '',
					'kodeProduk' => '',
					'namaProduk' => '',
					'namaPelaksana' => 'TOTAL BIAYA PERAWATAN',
					'qty' => '',
					'harga' => $totalHarga,
				);
				$response['infoTindakan'] = $infoTindakan;
			}
			$response['hargaTerbilang'] = ucwords(terbilang($totalHarga));
		}
		echo json_encode($response);
	}

	public function loadRuangTindakanMedis() {
		$response = array(
			'valid' => FALSE,
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		if (!empty($post['idKunjungan'])) {
			$response['valid'] = TRUE;
			$data = $this->global_pelayanan_model->loadRuangTindakanMedis($post['idKunjungan']);
			if ($data) {
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function loadPrintBuktiTindakanMedis() {
		$response = array(
			'valid' => false,
			'sukses' => false
		);
		if ((!empty($_POST['idKunjungan'])) && (!empty($_POST['noreg']))) {
			$response['valid'] = true;
			$splitnama = array();
			$total = 0;
			$cari = array(
				'idKunjungan' => !empty($_POST['idKunjungan']) ? ($_POST['idKunjungan']) : '',
				'noreg' => isset($_POST['noreg']) ? ($_POST['noreg']) : '',
				'kodeRuang' => isset($_POST['kodeRuang']) ? ($_POST['kodeRuang']) : '',
			);

			$dataInfoRs = $this->global_pelayanan_model->infoRs();
			$data = '';
			$today = date("d-m-Y");
			$data .= chr(27) . chr(108) . chr(1);
			$data .= $this->_formatPrinter['cpi15'];
			$data .= $this->_formatPrinter['bold'];
			//part header
			$data .= $dataInfoRs->MRS_NAMA . "\n";
			$data .= $dataInfoRs->MRS_ALAMAT . "\n";
			$data .= "Telp. " . $dataInfoRs->MRS_TELP1 . "\n";
			$data .= "Faks. " . $dataInfoRs->MRS_FAX1 . "\n";
			//part info part header 2
			$tanggalCetak = 'Tanggal Cetak,' . dateIndonesiaLable($today);
			$data .= str_pad($tanggalCetak, 90, ' ', STR_PAD_LEFT) . "\n";
			$data .= $this->_formatPrinter['underline'];
			$data .= str_pad("BUKTI PELAYANAN TINDAKAN MEDIS ", 90, ' ', STR_PAD_BOTH) . "\n\n";
			$data .= $this->_formatPrinter['nounderline'];
			//part info pribadi cetakan
			$dataInfoPersonal = $this->global_pelayanan_model->loadDataPersonalCetakanTindakanMedis($cari);
			if (!empty($_POST['kodeRuang'])) {
				$poliklinikRuang = $dataInfoPersonal->POLIKLINIK_RUANG;
				$namaKelas = $dataInfoPersonal->NAMA_KELAS;
			} else {
				if ($dataInfoPersonal->REF_JENIS_PELAYANAN_RJPLY_KODE == '04') {
					$poliklinikRuang = $dataInfoPersonal->POLIKLINIK_RUANG_ASAL;
					$namaKelas = $dataInfoPersonal->NAMA_KELAS_ASAL;
				} else {
					if ($dataInfoPersonal->REF_JENIS_PELAYANAN_RJPLY_KODE == '02') {
						$poliklinikRuang = 'Semua Ruang';
						$namaKelas = 'Semua Kelas';
					} else {
						$poliklinikRuang = $dataInfoPersonal->POLIKLINIK_RUANG;
						$namaKelas = $dataInfoPersonal->NAMA_KELAS;
					}
				}
			}

			//$umur = $dataInfoPersonal->UMUR;

			$data .= str_pad("No. RM", 20, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($dataInfoPersonal->TKPAS_NOMR, 30, " ") . ' ';
			$data .= str_pad("No. Registrasi", 15, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($dataInfoPersonal->TKPAS_NOREG, 30, " ") . ' ';
			$data .= "\n";

			$data .= str_pad("Nama", 20, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($dataInfoPersonal->MPAS_NAMA, 30, " ") . ' ';
			$data .= str_pad("Tgl. Registrasi", 15, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($dataInfoPersonal->TKPAS_TGL_REG, 30, " ") . ' ';
			$data .= "\n";

			$data .= str_pad("Tgl Lahir", 20, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($dataInfoPersonal->MPAS_TGL_LHR, 30, " ") . ' ';
			$data .= str_pad("Cara Bayar", 15, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($dataInfoPersonal->RCB_NAMA, 30, " ") . ' ';
			$data .= "\n";

			//$data .= str_pad("Umur", 20, ' ', STR_PAD_RIGHT) . "";
			//$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			//$data .= str_pad($umur, 3, " ", STR_PAD_RIGHT) . ' ';
			//$data .= str_pad("Tahun", 27, ' ', STR_PAD_RIGHT) . "";
			//$data .= str_pad("Kelas", 15, ' ', STR_PAD_RIGHT) . "";
			//$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			//$data .= str_pad($namaKelas, 30, " ") . ' ';
			//$data .= "\n";

			$data .= str_pad("Poliklinik/Ruangan", 20, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($poliklinikRuang, 30, " ") . ' ';
			$data .= str_pad("Kelas", 15, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($namaKelas, 30, " ") . ' ';
			$data .= "\n";

			$data .= str_pad("Alamat", 20, ' ', STR_PAD_RIGHT) . "";
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$addr = !empty($dataInfoPersonal->MPAS_ALAMAT) ? $dataInfoPersonal->MPAS_ALAMAT : '-';
			if (strlen($addr) <= 30) {
				$alamat[0] = $addr;
				$alamat[1] = '';
			} else {
				$alamat[0] = substr($addr, 0, 30 - 1);
				$idx = strrpos($alamat[0], ' ');
				$alamat[0] = substr($addr, 0, $idx);
				$alamat[1] = substr($addr, $idx + 1);
			}
			$data .= str_pad($alamat[0], 30, ' ', STR_PAD_RIGHT) . "";
			if (!empty($alamat[1])) {
				$data .= "\n";
				$data .= str_pad("", 17, ' ', STR_PAD_RIGHT) . "";
				$data .= str_pad($alamat[1], 27, ' ', STR_PAD_LEFT) . "";
				$data .= "\n";
			}
			$data .= "\n\n";

			//part head table tindakan medis
			$data .= $this->_formatPrinter['left'];
			$data .= $this->_formatPrinter['underline'];
			$header = str_pad('No', 5, ' ', STR_PAD_BOTH);
			$header .= str_pad('Uraian', 30, ' ', STR_PAD_RIGHT);
			$header .= str_pad('Qty', 5, ' ', STR_PAD_BOTH);
			$header .= str_pad('Pelaksana', 40, ' ', STR_PAD_RIGHT);
			$header .= str_pad('Tarif', 10, ' ', STR_PAD_BOTH);
			$data .=str_pad($header, 90, " ", STR_PAD_RIGHT);
			$data .= "\n";
			$data .= $this->_formatPrinter['nounderline'];
			$data .= "\n";

			//part body input tindakan medis
			$TOTAL_LINE_TOTAL = 0;
			$no = 1;
			$kodeProduk = NULL;
			$dataTindakan = $this->global_pelayanan_model->loadDataCetakanTindakanMedis($cari);
			if ($dataTindakan != false) {
				foreach ($dataTindakan->result() as $row) {
					if ($kodeProduk != $row->MST_PRODUK_MPRO_KODE) {
						$namaProduk = $row->MPRO_NAMA;
						$harga = number_format($row->TPPAS_HARGA);
						$TOTAL_LINE_TOTAL += $row->TPPAS_HARGA;
					} else {
						$namaProduk = NULL;
						$harga = NULL;
					}
					$splitProduk = str_split($namaProduk, 30);
					$splitNama = explode('|', $row->MPG_NAMA);
					if (strlen($namaProduk) > count(explode('|', $row->MPG_NAMA))) {
						for ($i = 0; $i < count(str_split($row->MPRO_NAMA, 30)); $i++) {
							if ($i == 0) {
								$data .= str_pad($no, 5, " ", STR_PAD_BOTH);
								$data .= str_pad($splitProduk[$i], 30, " ", STR_PAD_RIGHT);
								$data .= str_pad($row->TPPAS_QTY, 5, " ", STR_PAD_BOTH);
								$data .= str_pad($splitNama[$i], 40, " ", STR_PAD_RIGHT);
								$data .= str_pad($harga, 10, " ", STR_PAD_LEFT) . "\n";
							} else {
								$data .= str_pad("", 5, " ", STR_PAD_BOTH);
								if (!empty($splitProduk[$i])) {
									$data .= str_pad($splitProduk[$i], 30, " ", STR_PAD_RIGHT);
								} else {
									$data .= str_pad("", 30, " ", STR_PAD_RIGHT);
								}
								$data .= str_pad("", 5, " ", STR_PAD_BOTH);
								if (!empty($splitNama[$i])) {
									$data .= str_pad($splitNama[$i], 40, " ", STR_PAD_RIGHT);
								} else {
									$data .= str_pad("", 30, " ", STR_PAD_RIGHT);
								}
								$data .= str_pad("", 10, " ", STR_PAD_LEFT) . "\n";
							}
						}
					} else {
						for ($i = 0; $i < count(explode('|', $row->MPG_NAMA)); $i++) {
							if ($i == 0) {
								$data .= str_pad($no, 5, " ", STR_PAD_BOTH);
								$data .= str_pad($splitProduk[$i], 30, " ", STR_PAD_RIGHT);
								$data .= str_pad($row->TPPAS_QTY, 5, " ", STR_PAD_BOTH);
								$data .= str_pad($splitNama[$i], 40, " ", STR_PAD_RIGHT);
								$data .= str_pad($harga, 10, " ", STR_PAD_LEFT) . "\n";
							} else {
								$data .= str_pad("", 5, " ", STR_PAD_BOTH);
								if (!empty($splitProduk[$i])) {
									$data .= str_pad($splitProduk[$i], 30, " ", STR_PAD_RIGHT);
								} else {
									$data .= str_pad("", 30, " ", STR_PAD_RIGHT);
								}
								$data .= str_pad("", 5, " ", STR_PAD_BOTH);
								if (!empty($splitNama[$i])) {
									$data .= str_pad($splitNama[$i], 40, " ", STR_PAD_RIGHT);
								} else {
									$data .= str_pad("", 30, " ", STR_PAD_RIGHT);
								}
								$data .= str_pad("", 10, " ", STR_PAD_LEFT) . "\n";
							}
						}
					}
					$kodeProduk = $row->MST_PRODUK_MPRO_KODE;
					$no++;
				}
				$total = ucwords(terbilang($TOTAL_LINE_TOTAL)) . ' Rupiah';
			}

			//part footer
			$data .= $this->_formatPrinter['underline'];
			$data .= str_pad(' ', 90, " ");
			$data .= $this->_formatPrinter['nounderline'];
			$data .="\n\n";
			$data .= str_pad('', 55, " ", STR_PAD_LEFT);
			$data .= str_pad('Total Tindakan', 25, " ", STR_PAD_RIGHT);
			$data .= str_pad(number_format($TOTAL_LINE_TOTAL), 10, " ", STR_PAD_LEFT) . ' ';
			$data .="\n";
			$data .= str_pad('', 55, " ", STR_PAD_LEFT);
			$data .= str_pad('Total Biaya Perawatan', 25, " ", STR_PAD_RIGHT);
			$data .= str_pad(number_format($TOTAL_LINE_TOTAL), 10, " ", STR_PAD_LEFT) . ' ';
			$data .="\n\n";

			//part terbilang
			$data .= str_pad('Terbilang :', 11, " ", STR_PAD_RIGHT);
			if (strlen($total) <= 50) {
				$terbilang[0] = $total;
				$terbilang[1] = '';
			} else {
				$terbilang[0] = substr($total, 0, 50 - 1);
				$idx = strrpos($terbilang[0], ' ');
				$terbilang[0] = substr($total, 0, $idx);
				$terbilang[1] = substr($total, $idx + 1);
			}
			if ($terbilang[1] === '') {
				$data .= str_pad("", 11, " ", STR_PAD_RIGHT);
				$data .= str_pad($terbilang[0], 50, " ", STR_PAD_RIGHT);
				$data .="\n\n\n";
			} else {
				$data .= str_pad($terbilang[0], 50, " ", STR_PAD_RIGHT);
				$data .= "\n";
				$data .= str_pad("", 11, " ", STR_PAD_RIGHT);
				$data .= str_pad($terbilang[1], 50, " ", STR_PAD_RIGHT);
				$data .="\n\n\n";
			}

			$data .= str_pad('', 45, " ", STR_PAD_LEFT);
			$data .= str_pad($dataInfoRs->MRS_KOTA . ", " . dateIndonesiaLable($today), 40, ' ', STR_PAD_BOTH) . ' ';
			$data.="\n\n\n\n\n";

			$data.= str_pad('', 45, " ", STR_PAD_LEFT);
			$data.= str_pad("( " . $this->session->userdata('fullname') . " )", 40, ' ', STR_PAD_BOTH) . ' ';
			$data.="\n";
			$ip = $_SERVER['REMOTE_ADDR'];
			$printer = $this->getKodePrinterByKodeCetakDok($ip, 'CETAK_TIND_MED', true); //Printer Kwitansi Pembayaran
			if ($printer == '0') {
				$response['sukses'] = false;
			} else {
				$ret = $this->sendToPrinterEpsonLX($printer['ip_printer'], $printer['nama_printer'], $data);
				$response['sukses'] = true;
			}
		}
		echo json_encode($response);
	}

	function fungsiCheckValidationServer($param) {
		$data = array(
			'settingStatusBayar' => NULL,
			'kodeStatusBayar' => NULL,
			'namaStatusBayar' => NULL,
			'tanggalBayar' => NULL,
			'tanggalRegistrasi' => NULL,
			'kodePelayananUtama' => NULL,
			'validasi_tanggal_bayar' => NULL
		);
		$dataResult = $this->global_pelayanan_model->fungsiCheckValidationServer($param);
		if ($dataResult != FALSE) {
			$data['settingStatusBayar'] = $dataResult->MINS_STATUS_BYR;
			$data['kodeStatusBayar'] = $dataResult->REF_STATUS_KUNJ_KODE_BYR;
			$data['namaStatusBayar'] = $dataResult->RSKPAS_NAMA;
			$data['tanggalBayar'] = $dataResult->TPBYR_TGL_BAYAR;
			$data['tanggalRegistrasi'] = $dataResult->TKPAS_TGL_REG;
			$data['kodePelayananUtama'] = $dataResult->REF_JENIS_PELAYANAN_RJPLY_KODE;
			$data['validasi_tanggal_bayar'] = $dataResult->VALIDASI_TPBYR_TGL_BAYAR;
		}
		return $data;
	}

	public function loadPrintLaserBuktiTindakanMedis() {
		$response = array(
			'valid' => false,
			'sukses' => false
		);

		if ((!empty($_GET['idKunjungan'])) && (!empty($_GET['noreg']))) {
			$response['valid'] = true;
			$totalHarga = 0;
			$count = 0;
			$no = '';
			$kodeProduk = NULL;
			$cari = array(
				'idKunjungan' => !empty($_GET['idKunjungan']) ? ($_GET['idKunjungan']) : '',
				'kodeRuang' => isset($_GET['kodeRuang']) ? ($_GET['kodeRuang']) : '',
			);
			$header = '';
			$dataTindakan = array();
			$dataInfoRs = $this->global_pelayanan_model->infoRs();
			if ($dataInfoRs != FALSE) {
				$header .= $dataInfoRs->MRS_NAMA . "\n";
				$header .= $dataInfoRs->MRS_ALAMAT . "\n";
				$header .= "Telp. " . $dataInfoRs->MRS_TELP1 . "\n";
				$header .= "Faks. " . $dataInfoRs->MRS_FAX1;
			} else {
				$header .= RS_NAMA_CAPS . "\n";
				$header .= RS_ALAMAT . "\n";
				$header .= "Telp. " . RS_TELP . "\n";
				$header .= "Fax. " . RS_FAX;
			}

			$data['header'] = $header;
			$data['title'] = 'BUKTI PELAYANAN TINDAKAN MEDIS';
			$data['tanggalCetak'] = date("d/m/Y H:i:s");
			$data['infoTanggalCetak'] = RS_KOTA.", " . dateIndonesiaLable(date("d-m-Y"));

			$dataInfoPersonal = $this->global_pelayanan_model->loadDataPersonalCetakanTindakanMedis($cari);
			if ($dataInfoPersonal != FALSE) {
				if (!empty($_GET['kodeRuang'])) {
					$poliklinikRuang = $dataInfoPersonal->POLIKLINIK_RUANG;
					$namaKelas = $dataInfoPersonal->NAMA_KELAS;
				} else {
					if ($dataInfoPersonal->REF_JENIS_PELAYANAN_RJPLY_KODE == $this->global_penunjang) {
						$poliklinikRuang = $dataInfoPersonal->POLIKLINIK_RUANG_ASAL;
						$namaKelas = $dataInfoPersonal->NAMA_KELAS_ASAL;
					} else {
						if ($dataInfoPersonal->REF_JENIS_PELAYANAN_RJPLY_KODE == $this->globalIRNA) {
							$poliklinikRuang = 'Semua Ruang';
							$namaKelas = 'Semua Kelas';
						} else {
							$poliklinikRuang = $dataInfoPersonal->POLIKLINIK_RUANG;
							$namaKelas = $dataInfoPersonal->NAMA_KELAS;
						}
					}
				}
				$infoPersonal = array(
					'norm' => !empty($dataInfoPersonal->TKPAS_NOMR) ? ( $dataInfoPersonal->TKPAS_NOMR) : '',
					'nama' => !empty($dataInfoPersonal->MPAS_NAMA) ? ( $dataInfoPersonal->MPAS_NAMA) : '',
					'tanggalLahir' => !empty($dataInfoPersonal->MPAS_TGL_LHR) ? ( $dataInfoPersonal->MPAS_TGL_LHR) : '',
					'poliklinikRuang' => $poliklinikRuang,
					'namaKelas' => $namaKelas,
					'noreg' => !empty($dataInfoPersonal->TKPAS_NOREG) ? ( $dataInfoPersonal->TKPAS_NOREG) : '',
					'tanggalRegistrasi' => !empty($dataInfoPersonal->TKPAS_TGL_REG) ? ( $dataInfoPersonal->TKPAS_TGL_REG) : '',
					'umur' => !empty($dataInfoPersonal->UMUR) ? ( $dataInfoPersonal->UMUR) : '',
					'caraBayar' => !empty($dataInfoPersonal->RCB_NAMA) ? ( $dataInfoPersonal->RCB_NAMA) : '',
					'alamat' => !empty($dataInfoPersonal->MPAS_ALAMAT) ? ( $dataInfoPersonal->MPAS_ALAMAT) : ''
				);
				$data['personal'] = $infoPersonal;
			}

			$dataTindakanMedis = $this->global_pelayanan_model->loadDataCetakanTindakanMedis($cari);
			if ($dataTindakanMedis != FALSE) {
				foreach ($dataTindakanMedis->result() as $row) {
					if ($kodeProduk != $row->MST_PRODUK_MPRO_KODE) {
						$count++;
						$no = $count;
						$namaProduk = str_replace("<", "&lt;", $row->MPRO_NAMA);
						if (!empty($row->TPPAS_HARGA)) {
							$harga = number_format($row->TPPAS_HARGA);
						} else {
							$harga = $row->TPPAS_HARGA;
						}
						$totalHarga += $row->TPPAS_HARGA;
					} else {
						$no = NULL;
						$namaProduk = NULL;
						$harga = NULL;
					}
					$dataTindakan[] = array(
						'no' => $no,
						'kodePegawai' => !empty($row->MST_PEG_MPG_KODE) ? ($row->MST_PEG_MPG_KODE) : '',
						'kodeProduk' => !empty($row->MST_PRODUK_MPRO_KODE) ? ($row->MST_PRODUK_MPRO_KODE) : '',
						'namaProduk' => $namaProduk,
						'namaPelaksana' => !empty($row->MPG_NAMA) ? ($row->MPG_NAMA) : '',
						'qty' => !empty($row->TPPAS_QTY) ? ($row->TPPAS_QTY) : '',
						'harga' => $harga,
						'parent' => '1'
					);
					$kodeProduk = $row->MST_PRODUK_MPRO_KODE;
				}
				$dataTindakan[] = array(
					'no' => '',
					'kodePegawai' => '',
					'kodeProduk' => '',
					'namaProduk' => '',
					'namaPelaksana' => 'TOTAL TINDAKAN',
					'qty' => '',
					'harga' => $totalHarga,
					'parent' => '0'
				);
				$dataTindakan[] = array(
					'no' => '',
					'kodePegawai' => '',
					'kodeProduk' => '',
					'namaProduk' => '',
					'namaPelaksana' => 'TOTAL BIAYA PERAWATAN',
					'qty' => '',
					'harga' => $totalHarga,
					'parent' => '0'
				);
			}

			$data['dataTindakan'] = $dataTindakan;
			$data['totalHarga'] = $totalHarga;
			$data['totalHargaTerbilang'] = 'Terbilang : ' . ucwords(terbilang($totalHarga));
			$this->load->view('pelayanan/view_print_laser_tindakan_medis', $data);
		}
	}

	public function load_global_input_tindakan() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'data_bulan' => array(),
			'tgl_bayar' => null,
			'total' => 0,
			'total_tarif' => 0,
			'msg' => ''
		);
		if ($_POST['id_kunjungan']) {
			$response['valid'] = true;
			$param = array(
				'id_kunjungan' => !empty($_POST['id_kunjungan']) ? ($_POST['id_kunjungan']) : NULL,
				'kode_bulan' => isset($_POST['kode_bulan']) ? ($_POST['kode_bulan']) : NULL
			);
			$data_result_bayar = $this->global_pelayanan_model->load_global_last_bayar($param);
			if ($data_result_bayar) {
				$response['tgl_bayar'] = $data_result_bayar->TPBYR_TGL_BAYAR;
			}
			$data_result = $this->global_pelayanan_model->load_global_input_tindakan($param);
			if ($data_result['data']) {
				$response['data'] = $data_result['data'];
				if ($data_result['data_total']) {
					$response['total_tarif'] = $data_result['data_total']->TPPAS_HARGA;
				}
				if ($data_result['data_group_bulan']) {
					$response['data_bulan'] = $data_result['data_group_bulan'];
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function loadExistTindakanAndMappingPelaksana() {
		$response = array(
			'validExist' => false,
			'validMapping' => false,
			'exsist' => false,
			'kodeMappingPosisi' => NULL
		);
		if (!empty($_POST['kodeProduk'])) {
			$response['validMapping'] = true;
			$dataMapping = $this->global_pelayanan_model->loadMappingPosisiPelaksana($_POST['kodeProduk']);
			if ($dataMapping != FALSE) {
				$response['kodeMappingPosisi'] = !empty($dataMapping->REF_FRM_TND_RFTIND_KD) ? ($dataMapping->REF_FRM_TND_RFTIND_KD) : '';
			}
		}
		if (!empty($_POST['kodeProduk']) && !empty($_POST['tanggalTindakan']) && !empty($_POST['idKunjungan'])) {
			$response['validExist'] = true;
			$dataExist = $this->global_pelayanan_model->loadExistTindakan($_POST['idKunjungan'], $_POST['kodeProduk'], $_POST['tanggalTindakan']);
			if ($dataExist == TRUE) {
				$response['exsist'] = true;
			}
		}
		echo json_encode($response);
	}

	public function loadPosisiPelaksanaByMapping() {
		$response = array(
			'valid' => false,
			'data' => NULL
		);
		if (isset($_POST['kodeMappingPosisi'])) {
			$response['valid'] = true;
			$cari = array(
				'kodeMappingPosisi' => isset($_POST['kodeMappingPosisi']) ? ($_POST['kodeMappingPosisi']) : NULL,
				'kodePosisi' => isset($_POST['kodePosisi']) ? ($_POST['kodePosisi']) : NULL
			);
			$data = array();
			$dataPosisi = $this->global_pelayanan_model->loadPosisiPelaksanaByMapping($cari);
			if ($dataPosisi != FALSE) {
				foreach ($dataPosisi->result() as $row) {
					$data[] = array(
						'kodePosisi' => !empty($row->RFTIND_KODE) ? ($row->RFTIND_KODE) : '',
						'namaPosisi' => !empty($row->RFTIND_NAMA) ? ($row->RFTIND_NAMA) : ''
					);
				}
				$response['data'] = $data;
			}
		}
		echo json_encode($response);
	}

	public function loadPelaksanaTindakan() {
		$response = array(
			'valid' => false,
			'data' => NULL
		);
		if (!empty($_POST['kodePosisi'])) {
			$response['valid'] = true;
			$param = array(
				'kodeMappingPosisi' => isset($_POST['kodeMappingPosisi']) ? ($_POST['kodeMappingPosisi']) : NULL,
				'kodePosisi' => !empty($_POST['kodePosisi']) ? ($_POST['kodePosisi']) : NULL,
				'kodePoliklinik' => isset($_POST['kodePoliklinik']) ? ($_POST['kodePoliklinik']) : NULL,
				'globalKodePelayanan' => array(
					'irna' => $this->globalIRNA,
					'ird' => $this->globalIRD,
					'irj' => $this->globalIRJ
				),
				'map_posisi' => array(
					'is_dokter' => NULL,
					'is_residen' => NULL
				),
			);
			$data_result_map_posisi = $this->global_pelayanan_model->loadPosisiPelaksanaByMapping($param);
			if ($data_result_map_posisi) {
				foreach ($data_result_map_posisi->result() as $row) {
					$param['map_posisi']['is_dokter'] = $row->RFTIND_IS_DOKTER;
					$param['map_posisi']['is_residen'] = $row->RFTIND_IS_RESIDEN;
				}
			}
			$dataPosisi = $this->global_pelayanan_model->loadPelaksanaTindakan($param);
			if ($dataPosisi != FALSE) {
				$data = array();
				foreach ($dataPosisi->result() as $row) {
					$data[] = array(
						'kodeDokter' => !empty($row->MPG_KODE) ? ($row->MPG_KODE) : '',
						'namaDokter' => !empty($row->MPG_NAMA) ? ($row->MPG_NAMA) : ''
					);
				}
				$response['data'] = $data;
			}
		}
		echo json_encode($response);
	}

	public function loadCheckHariLiburNasional() {
		$response = array(
			'valid' => false,
			'exsistHariLibur' => false
		);
		if (!empty($_POST['serverDate']) && !empty($_POST['paramDate'])) {
			$response['valid'] = true;
			$data = $this->global_pelayanan_model->loadCheckHariLiburNasional($_POST['paramDate']);
			if ($data == TRUE) {
				$response['exsistHariLibur'] = true;
			}
		}
		echo json_encode($response);
	}

	public function loadCheckWeekendDay() {
		$response = array(
			'valid' => true,
			'kodeHari' => NULL
		);
		if (!empty($_POST['paramDate'])) {
			$response['valid'] = true;
			$data = $this->global_pelayanan_model->loadCheckWeekendDay($_POST['paramDate']);
			if ($data != FALSE) {
				$response['kodeHari'] = $data->KODE_HARI;
			}
		}
		echo json_encode($response);
	}

	public function load_ruang_with_session() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_unit'])) {
			$response['valid'] = true;
			$param = array(
				'kode_unit' => !empty($_POST['kode_unit']) ? ($_POST['kode_unit']) : NULL,
				'is_aktif' => FALSE
			);
			$data_result = $this->global_pelayanan_model->load_ruang_with_session($param);
			if ($data_result) {
				if (count($data_result) > 1) {
					$add_array = array('KODE_RUANG' => '', 'NAMA_RUANG' => '...');
					array_unshift($data_result, $add_array);
				}
				$response['data'] = $data_result;
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function loadPoliklinikWithSession() {
		$response = array(
			'valid' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$post['is_aktif'] = isset($post['is_aktif']) ? $post['is_aktif'] : '0';
		if (empty($post['parent'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$response['valid'] = TRUE;
			$data = $this->global_pelayanan_model->loadPoliklinikWithSession($post);
			if ($data) {
				foreach ($data->result() as $value) {
					$response['data'][] = array(
						'kodePoliklinik' => $value->MINS_KODE,
						'namaPoliklinik' => $value->MINS_NAMA,
						'kodeRuang' => !empty($value->MSR_KODE) ? $value->MSR_KODE : '',
						'namaRuang' => !empty($value->MSR_NAMA) ? $value->MSR_NAMA : ''
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function loadPoliklinik() {
		$response = array(
			'valid' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$post['is_aktif'] = isset($post['is_aktif']) ? $post['is_aktif'] : '0';
		if (empty($post['parent'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$response['valid'] = TRUE;
			$data = $this->global_pelayanan_model->loadPoliklinik($post);
			if ($data) {
				foreach ($data->result() as $value) {
					$response['data'][] = array(
						'kodePoliklinik' => $value->MINS_KODE,
						'namaPoliklinik' => $value->MINS_NAMA,
						'kodeRuang' => !empty($value->MSR_KODE) ? $value->MSR_KODE : '',
						'namaRuang' => !empty($value->MSR_NAMA) ? $value->MSR_NAMA : ''
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function get_session_group_gll_mst_unit(){
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$db = $this->global_pelayanan_model->getSessionGroupAllMstUnit($post);
		if($db){
			$response['data'] = $db->result_array();
		}else{
			$response['msg'] = 'Data tidak ditemukan.';
		}
		echo json_encode($response);
	}

	public function checkLastTanggalTindakanAndTanggalCheckout() {
		$response = array(
			'valid' => false,
			'lastDateTindakan' => NULL,
			'lastCheckout' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$response['valid'] = true;
			$cari = array(
				'idKunjungan' => !empty($_POST['idKunjungan']) ? ($_POST['idKunjungan']) : ''
			);
			$checkLastTindakan = $this->global_pelayanan_model->checkLastTanggalTindakan($cari);
			if ($checkLastTindakan != FALSE) {
				$response['lastDateTindakan'] = $checkLastTindakan->TPPAS_TGL_PLY;
			}
			$checkCheckoutDate = $this->global_pelayanan_model->checkCheckoutDate($cari);
			if ($checkCheckoutDate != FALSE) {
				$response['lastCheckout'] = $checkCheckoutDate->TREGKEL_TGLJAM_KELUAR;
			}
		}
		echo json_encode($response);
	}

	public function checkValidatonCheckoutDate($idKunjungan) {
		$response = array(
			'valid' => false,
			'checkoutDate' => null
		);
		if (!empty($idKunjungan)) {
			$response['valid'] = true;
			$cari = array(
				'idKunjungan' => $idKunjungan
			);
			$dataResult = $this->global_pelayanan_model->checkCheckoutDate($cari);
			if ($dataResult !== FALSE) {
				$response['checkoutDate'] = $dataResult->TREGKEL_TGLJAM_KELUAR;
			}
		}
		return $response;
	}

	public function backDateTanggalTindakan() {
		$response = array(
			'valid' => false,
			'error' => NULL,
			'data' => NULL
		);
		if (!empty($_POST['idKunjungan']) && !empty($_POST['tanggalTindakan'])) {
			$response['valid'] = true;
			$cari = array(
				'idKunjungan' => $_POST['idKunjungan'],
				'tanggalTindakan' => $_POST['tanggalTindakan']
			);
			$dataResult = $this->global_pelayanan_model->backDateTanggalTindakan($cari);
			if ($dataResult != FALSE) {
				$data = array();
				if (count($dataResult) == 1) {
					foreach ($dataResult->result() as $row) {
						$data[] = array(
							'idTransRuang' => !empty($row->TRRWT_ID) ? ($row->TRRWT_ID) : '',
							'kodeRuang' => !empty($row->MST_RUANG_MSR_KODE) ? ($row->MST_RUANG_MSR_KODE) : '',
							'namaRuang' => !empty($row->MSR_NAMA) ? ($row->MSR_NAMA) : '',
							'kodeKelas' => !empty($row->KODE_KELAS) ? ($row->KODE_KELAS) : '',
							'kodePoliRuang' => !empty($row->MST_UNIT_INSTALASI_MINS_KODE) ? ($row->MST_UNIT_INSTALASI_MINS_KODE) : '',
						);
					}
					$response['data'] = $data;
				} else {
					$response['error'] = true;
				}
			}
		}
		echo json_encode($response);
	}

	public function loadCheckListAllowRawatGabung() {
		$response = array(
			'valid' => false,
			'data' => array()
		);
		$post = $this->input->post();
		if (!empty($post['idKunjungan'])) {
			$response['valid'] = true;
			$data = $this->global_pelayanan_model->loadCheckListAllowRawatGabung($post);
			if ($data !== FALSE) {
				$response['data'] = array(
					'idTransRuang' => !empty($data->TRRWT_ID) ? ($data->TRRWT_ID) : '',
					'idKunjungan' => !empty($data->TRANS_KUNJ_PASIEN_TKPAS_ID) ? ($data->TRANS_KUNJ_PASIEN_TKPAS_ID) : '',
					'normGabung' => !empty($data->TRRWT_NOMR_GABUNG) ? ($data->TRRWT_NOMR_GABUNG) : '',
					'allowStatusGabung' => !empty($data->MSR_STAT_RWTGAB) ? ($data->MSR_STAT_RWTGAB) : '0',
					'kodeInstalasi' => !empty($data->MST_UNIT_INSTALASI_MINS_KODE) ? ($data->MST_UNIT_INSTALASI_MINS_KODE) : '',
					'kodeRuang' => !empty($data->MST_RUANG_MSR_KODE) ? ($data->MST_RUANG_MSR_KODE) : '',
					'namaRuang' => !empty($data->MSR_NAMA) ? ($data->MSR_NAMA) : '',
					'kodeKamar' => !empty($data->MST_KMR_RWT_MKRWT_KODE) ? ($data->MST_KMR_RWT_MKRWT_KODE) : '',
					'kodeBed' => !empty($data->MST_BED_RWT_MBRWT_KODE) ? ($data->MST_BED_RWT_MBRWT_KODE) : '',
					'isTitip' => !empty($data->TRRWT_ISTITIP) ? ($data->TRRWT_ISTITIP) : '0',
					'kodeKelasTitip' => !empty($data->REF_KLS_RLKS_KODE_TITIP) ? ($data->REF_KLS_RLKS_KODE_TITIP) : '',
					'kodeKelas' => !empty($data->REF_KELAS_RKLS_KODE) ? ($data->REF_KELAS_RKLS_KODE) : '',
					'kodeSmf' => !empty($data->MST_SMF_MSMF_KODE) ? ($data->MST_SMF_MSMF_KODE) : '',
					'kodeDokter' => !empty($data->MST_PEGAWAI_MPG_KODE) ? ($data->MST_PEGAWAI_MPG_KODE) : '',
					'noreg' => !empty($data->TKPAS_NOREG) ? ($data->TKPAS_NOREG) : '',
				);
			}
		}
		echo json_encode($response);
	}

	public function loadBedRawatWithCondition() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['kodeKamar'])) {
			$response['valid'] = true;
			$data = $this->global_pelayanan_model->loadBedRawatWithCondition($post);
			if ($data) {
				$response['data'] = $data->result_array();
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan melengkapi kamar terlebih dahulu.';
		}
		echo json_encode($response);
	}

	public function loadDataObatRacikan() {
		$response = array(
			'valid' => true,
			'data' => NULL,
			'totalHarga' => 0
		);
		if (!empty($_POST['idObatAlkes'])) {
			$response['valid'] = true;
			$data = array();
			$totalHarga = 0;
			$cari = array(
				'idObatAlkes' => !empty($_POST['idObatAlkes']) ? ($_POST['idObatAlkes']) : ''
			);
			$dataResult = $this->global_pelayanan_model->loadDataObatRacikan($cari);
			if ($dataResult != FALSE) {
				foreach ($dataResult->result() as $row) {
					$data[] = array(
						'idObatAlkes' => !empty($row->TRANS_OBAT_ALKES_TOBTAL_ID) ? ($row->TRANS_OBAT_ALKES_TOBTAL_ID) : '',
						'namaObat' => !empty($row->TOBTAL_NAMA_OBAT) ? ($row->TOBTAL_NAMA_OBAT) : '',
						'idRacikan' => !empty($row->TRACIK_ID) ? ($row->TRACIK_ID) : '',
						'idMasterBarang' => !empty($row->MST_BRNG_MEDIS_MBMDS_KODE) ? ($row->MST_BRNG_MEDIS_MBMDS_KODE) : '',
						'namaDagang' => !empty($row->MBMDS_NAMA_DAGANG) ? ($row->MBMDS_NAMA_DAGANG) : '',
						'namaObatNonMaster' => !empty($row->TRACIK_OBAT_NON_MASTER) ? ($row->TRACIK_OBAT_NON_MASTER) : '',
						'qty' => !empty($row->TRACIK_QTY) ? ($row->TRACIK_QTY) : '',
						'keterangan' => !empty($row->TRACIK_KET) ? ($row->TRACIK_KET) : '',
						'satuan' => !empty($row->TRACIK_SATUAN) ? ($row->TRACIK_SATUAN) : '',
						'kodeStatusBarang' => !empty($row->REF_STN_BRG_RSBRG_KODE) ? ($row->REF_STN_BRG_RSBRG_KODE) : '',
						'kodePabrik' => !empty($row->MST_PABRIK_MPBRK_KODE) ? ($row->MST_PABRIK_MPBRK_KODE) : '',
						'namaSatuanBarang' => !empty($row->RSBRG_NAMA) ? ($row->RSBRG_NAMA) : '',
						'hargaJual' => !empty($row->MTRFBM_HARGA_JUAL) ? ($row->MTRFBM_HARGA_JUAL) : '',
						'hargaDasar' => !empty($row->MTRFBM_HDASAR) ? ($row->MTRFBM_HDASAR) : '',
						'subHarga' => !empty($row->SUB_HARGA) ? ($row->SUB_HARGA) : ''
					);
					$totalHarga += floatval($row->SUB_HARGA);
				}
				$response['data'] = $data;
				$response['totalHarga'] = $totalHarga;
			}
		}
		echo json_encode($response);
	}

	public function loadGroupTindakanWithMonth($param) {
		$response = array(
			'data' => NULL
		);
		$dataResult = $this->global_pelayanan_model->loadGroupTindakanWithMonth($param);
		if ($dataResult != FALSE) {
			foreach ($dataResult->result() as $row) {
				$data[] = array(
					'kodeBulan' => !empty($row->KODE_BULAN) ? ($row->KODE_BULAN) : '',
					'namaBulan' => !empty($row->NAMA_BULAN) ? ($row->NAMA_BULAN) : ''
				);
			}
			$response['data'] = $data;
		}
		return $response;
	}

	public function loadKepalaRuangan() {
		$response = array(
			'valid' => false,
			'data' => NULL,
			'dataKepala' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$response['valid'] = true;
			$param = array(
				'idKunjungan' => !empty($_POST['idKunjungan']) ? ($_POST['idKunjungan']) : '',
				'kodeRuang' => isset($_POST['kodeRuang']) ? ($_POST['kodeRuang']) : ''
			);
			$dataResult = $this->global_pelayanan_model->loadMaxKunjunganWithConfiguration($param);
			if ($dataResult != FALSE) {
				$data = array(
					'idKunjungan' => !empty($dataResult->TKPAS_ID) ? ($dataResult->TKPAS_ID) : '',
					'noreg' => !empty($dataResult->TKPAS_NOREG) ? ($dataResult->TKPAS_NOREG) : '',
					'norm' => !empty($dataResult->TKPAS_NOMR) ? ($dataResult->TKPAS_NOMR) : '',
					'idTransRuang' => !empty($dataResult->TRRWT_ID) ? ($dataResult->TRRWT_ID) : '',
					'kodeRuang' => !empty($dataResult->MST_RUANG_MSR_KODE) ? ($dataResult->MST_RUANG_MSR_KODE) : '',
				);
				$param['kodeRuang'] = $dataResult->MST_RUANG_MSR_KODE;
				$response['data'] = $data;
				$dataResultKepala = $this->global_pelayanan_model->loadKepalaRuangWithConfiguration($param);
				if ($dataResultKepala != FALSE) {
					foreach ($dataResultKepala->result() as $row) {
						$dataKepala[] = array(
							'kodePegawai' => !empty($row->MPG_KODE) ? ($row->MPG_KODE) : '',
							'namaPegawai' => !empty($row->MPG_NAMA) ? ($row->MPG_NAMA) : ''
						);
					}
					$response['dataKepala'] = $dataKepala;
				}
			}
		}
		echo json_encode($response);
	}

	public function loadSettingEstimasiWaktuTindakan() {
		$response = array(
			'valid' => false,
			'data' => array(
				'kode_estimasi' => '',
				'nama_estimasi' => '',
				'ket_estimasi' => '',
				'waktu_estimasi' => '',
			),
			'msg' => ''
		);
		if (!empty($_POST['kode_produk'])) {
			$response['valid'] = true;
			$param = array(
				'kode_produk' => $_POST['kode_produk']
			);
			$data_result = $this->global_pelayanan_model->loadSettingEstimasiWaktuTindakan($param);
			if ($data_result) {
				$response['data']['kode_estimasi'] = !empty($data_result->MOTOPR_KODE) ? ($data_result->MOTOPR_KODE) : '';
				$response['data']['nama_estimasi'] = !empty($data_result->MOTOPR_NAMA) ? ($data_result->MOTOPR_NAMA) : '';
				$response['data']['ket_estimasi'] = !empty($data_result->MOTOPR_KETERANGAN) ? ($data_result->MOTOPR_KETERANGAN) : '';
				$response['data']['waktu_estimasi'] = !empty($data_result->MOTOPR_ESTIMASI_WAKTU) ? ($data_result->MOTOPR_ESTIMASI_WAKTU) : '';
			} else {
				$response['msg'] = 'Data standar durasi belum di setting';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan mengisikan tindakan terlebih dahulu';
		}
		echo json_encode($response);
	}

	public function loadMstPpkrsWithConfiguration() {
		if (!empty($_GET['param'])) {
			$param = array(
				'kodeNamaPpkrs' => $_GET['param']
			);
			$dataResult = $this->global_pelayanan_model->loadMstPpkrsWithConfiguration($param);
			if ($dataResult != FALSE) {
				foreach ($dataResult->result() as $row) {
					$data[] = array(
						'id' => $row->MPPKRS_KODE,
						'nama' => $row->MPPKRS_NAMA,
						'text' => $row->MPPKRS_NAMA
					);
				}
			} else {
				$data[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
			}
		} else {
			$data[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
		}
		echo json_encode($data);
	}

	public function saveKondisiAkhir() {
		$response = array(
			'sukses' => FALSE,
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['norm']) && empty($post['noreg']) && empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else if (!empty($post['is_meninggal']) &&
				(empty($post['input_tgl_meninggal_ka']) || empty($post['input_jam_meninggal_ka']) ||
				empty($post['slct_kode_sebab_meninggal_ka']) ||  empty($post['txt_ket_diag_meninggal_ka']))) {
			$response['msg'] = 'Data tidak valid, silahkan melengkapi data meninggal.';
		} else {
			$save = $this->global_pelayanan_model->saveKondisiAkhir($post);
			if ($save) {
				$response['sukses'] = $save['sukses'];
				$response['msg'] = $save['msg'];
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}

		echo json_encode($response);
	}

	public function hapus_data_kondisi_akhir() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		if (!empty($_POST['noreg'])) {
			$response['valid'] = true;
			$param = array(
				'noreg' => $_POST['noreg']
			);
			$data_result = $this->global_pelayanan_model->hapus_data_kondisi_akhir($param);
			if ($data_result) {
				$response['sukses'] = $data_result['sukses'];
				$response['msg'] = $data_result['msg'];
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function loadRegistrasiKeluar() {
		$response = array(
			'data' => array(),
			'rujukan' => array(),
			'rsm_medis' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db_keluar = $this->global_pelayanan_model->loadRegistrasiKeluar($post['kode_kunjungan']);
			if ($db_keluar) {
				foreach ($db_keluar->result() as $value) {
					$value->KODE_SEBAB_MENINGGAL = !empty($value->KODE_SEBAB_MENINGGAL) ? $value->KODE_SEBAB_MENINGGAL : '';
					$value->NAMA_SEBAB_MENINGGAL = !empty($value->NAMA_SEBAB_MENINGGAL) ? $value->NAMA_SEBAB_MENINGGAL : '';
					$value->KODE_PPKRS = !empty($value->KODE_PPKRS) ? $value->KODE_PPKRS : '';
					$value->NAMA_PPKRS = !empty($value->NAMA_PPKRS) ? $value->NAMA_PPKRS : '';
					$value->KODE_UNIT_INSTALASI = !empty($value->KODE_UNIT_INSTALASI) ? $value->KODE_UNIT_INSTALASI : '';
					$value->NAMA_UNIT_INSTALASI = !empty($value->NAMA_UNIT_INSTALASI) ? $value->NAMA_UNIT_INSTALASI : '';
					$value->KODE_ICD10 = !empty($value->KODE_ICD10) ? $value->KODE_ICD10 : '';
					$value->NAMA_ICD10 = !empty($value->NAMA_ICD10) ? $value->NAMA_ICD10 : '';
					$response['data'][] = $value;
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
			$db_rujukan = $this->global_pelayanan_model->loadRujukanAntarPoli($post);
			if ($db_rujukan) {
				$response['rujukan'] = $db_rujukan->result_array();
			}
			$db_rsm_medis = $this->global_pelayanan_model->getKeadaanKeluarRsmMedis($post);
			if($db_rsm_medis){
				$response['rsm_medis'] = $db_rsm_medis->result_array();
			}
		}

		echo json_encode($response);
	}

	public function loadKamarRawatOperasi() {
		$response = array(
			'valid' => false,
			'data' => NULL
		);
		if (!empty($_POST['kodeRuang'])) {
			$response['valid'] = true;
			$data = array();
			$param = array(
				'kodeRuang' => isset($_POST['kodeRuang']) ? ($_POST['kodeRuang']) : ''
			);
			$dataResult = $this->global_pelayanan_model->loadKamarRawatOperasi($param);
			if ($dataResult != FALSE) {
				foreach ($dataResult->result() as $row) {
					$data[] = array(
						'kodeKamar' => !empty($row->MKRWT_KODE) ? ($row->MKRWT_KODE) : '',
						'namaKamar' => !empty($row->MKRWT_NAMA) ? ($row->MKRWT_NAMA) : ''
					);
				}
			}
			$response['data'] = $data;
		}
		echo json_encode($response);
	}

	public function loadJadwalPakaiRuangOperasi() {
		$response = array(
			'valid' => false,
			'error' => NULL,
			'data' => array()
		);
		if (!empty($_POST['kodeKamar']) && !empty($_POST['tanggal'])) {
			$response['valid'] = true;
			$param = array(
				'kodeKamar' => !empty($_POST['kodeKamar']) ? ($_POST['kodeKamar']) : '',
				'tanggal' => !empty($_POST['tanggal']) ? ($_POST['tanggal']) : ''
			);
			$dataResult = $this->global_pelayanan_model->loadJadwalPakaiRuangOperasi($param);
			if ($dataResult != FALSE) {
				if (count($dataResult->result()) > 1) {
					$response['error'] = 'Terdapat kesalahan pada setting jadwal kamar operasi. Silahkan menghubungi Administrator';
				} else {
					foreach ($dataResult->result() as $row) {
						$data[] = array(
							'jamMulai' => !empty($row->MJKOPR_JAM_MULAI) ? ($row->MJKOPR_JAM_MULAI) : '',
							'jamAkhir' => !empty($row->MJKOPR_JAM_AKHIR) ? ($row->MJKOPR_JAM_AKHIR) : '',
							'isToleransi' => !empty($row->MJKOPR_IS_TOLERANSI) ? ($row->MJKOPR_IS_TOLERANSI) : '0'
						);
					}
					$response['data'] = $data;
				}
			}
		}
		echo json_encode($response);
	}

	public function saveDokterPenanggungJawab() {
		$response = array(
			'valid' => false,
			'msg' => NULL,
			'sukses' => false,
			'retval' => array('idKunjungan' => NULL)
		);
		if (!empty($_POST['idKunjunganDokterPJ'])) {
			$param = array(
				'idKunjungan' => $_POST['idKunjunganDokterPJ'],
				'kodeTransaksi' => NULL,
				'kodeDokterAsal' => NULL,
				'namaDokterAsal' => NULL
			);
			$resultDokter = $this->global_pelayanan_model->loadDokterPenanggungJawab($param);
			if ($resultDokter != FALSE) {
				$response['valid'] = true;
				// if (!isset($_POST['isInputIrm']) && $resultDokter->TMRPJPLY_IS_INPUT_IRM == '1') {
				// 	$response['msg'] = 'Data tidak dapat dirubah, sudah terverifikasi rekam medik';
				// } else {
					$response['retval']['idKunjungan'] = $resultDokter->TKPAS_ID;
					$param['kodeTransaksi'] = $resultDokter->TMRPJPLY_ID;
					$param['kodeDokterAsal'] = $resultDokter->MST_PEG_MPG_KODE;
					$param['namaDokterAsal'] = $resultDokter->TMRPJPLY_NAMA;
					$data = array(
						//'TMRPJPLY_ID' => $param['kodeTransaksi'],
						'MST_PEG_MPG_KODE' => isset($_POST['masterDokterPJ']) ? ($_POST['masterDokterPJ']) : '',
						'REF_JNS_PJ_DKT_RJPJD_KODE' => NULL,
						//'TMRPJPLY_LASTUPDATE' => 'NOW()',
						'TMRPJPLY_USERUPDATE' => $this->session->userdata('userid'),
						'MST_PEG_RES_MPRES_KODE' => NULL,
						'TMRPJPLY_NAMA' => isset($_POST['namaDokterPJ']) ? ($_POST['namaDokterPJ']) : '',
						'TRANS_KUNJ_TKPAS_ID' => $resultDokter->TKPAS_ID,
						'TMRPJPLY_NOREG' => $resultDokter->TKPAS_NOREG,
						'TMRPJPLY_NOMR' => $resultDokter->TKPAS_NOMR,
						'TMRPJPLY_IS_INPUT_IRM' => isset($_POST['isInputIrm']) ? ($_POST['isInputIrm']) : '0'
					);
					$dataDetail = array(
						//'TUPJPLY_ID' => NULL,
						//'TUPJPLY_TANGGAL' => 'NOW()',
						'TR_MR_PJ_TMRPJPLY_ID_AWAL' => $param['kodeTransaksi'],
						'MST_PEGAWAI_MPG_KODE_AWAL' => $param['kodeDokterAsal'],
						'REF_ALASAN_RALS_KODE' => isset($_POST['alasanUbahPJ']) ? ($_POST['alasanUbahPJ']) : '',
						'TUPJPLY_KET_UBAH' => isset($_POST['keteranganUbahPJ']) ? ($_POST['keteranganUbahPJ']) : '',
						//'TUPJPLY_LASTUPDATE' => 'NOW()',
						'TUPJPLY_USERUPDATE' => $this->session->userdata('userid'),
						'REF_JNS_PJ_DKT_RJPJD_KODE' => NULL,
						'MST_PEG_RES_MPRES_KODE' => NULL,
						'TUPJPLY_NAMA' => $param['namaDokterAsal']
					);
					if ($this->global_pelayanan_model->saveDokterPenanggungJawab($param['kodeTransaksi'], $data, $dataDetail) == TRUE) {
						$response['sukses'] = true;
						$response['msg'] = 'Data berhasil disimpan/diubah';
					} else {
						$response['msg'] = 'Data gagal disimpan/diubah';
					}
				// }
			} else {
				$response['msg'] = 'Data tidak valid';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function loadAllDokterPenanggungJawab() {
		$response = array(
			'valid' => false,
			'msg' => NULL,
			'data' => NULL,
			'dataDetail' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$response['valid'] = true;
			$param = array(
				'idKunjungan' => $_POST['idKunjungan']
			);
			$dataResult = $this->global_pelayanan_model->loadDokterPenanggungJawab($param);
			$dataDetailResult = $this->global_pelayanan_model->loadHistoryDokterPenanggungJawab($param);
			if ($dataResult != FALSE) {
				$data = array(
					'idDokterPJ' => !empty($dataResult->TMRPJPLY_ID) ? ($dataResult->TMRPJPLY_ID) : '',
					'kodeDokter' => !empty($dataResult->MST_PEG_MPG_KODE) ? ($dataResult->MST_PEG_MPG_KODE) : '',
					'namaDokter' => !empty($dataResult->MPG_NAMA) ? ($dataResult->MPG_NAMA) : '',
					'namaDokterResident' => !empty($dataResult->TMRPJPLY_NAMA) ? ($dataResult->TMRPJPLY_NAMA) : '',
					'idKunjungan' => !empty($dataResult->TKPAS_ID) ? ($dataResult->TKPAS_ID) : '',
					'noreg' => !empty($dataResult->TMRPJPLY_NOREG) ? ($dataResult->TMRPJPLY_NOREG) : '',
					'norm' => !empty($dataResult->TMRPJPLY_NOMR) ? ($dataResult->TMRPJPLY_NOMR) : ''
				);
				$response['data'] = $data;
			}
			if ($dataDetailResult != FALSE) {
				foreach ($dataDetailResult->result() as $row) {
					$dataDetail[] = array(
						'idUbahDokterPJ' => !empty($row->TUPJPLY_ID) ? ($row->TUPJPLY_ID) : '',
						'tanggalUbah' => !empty($row->TUPJPLY_TANGGAL) ? ($row->TUPJPLY_TANGGAL) : '',
						'idDokterPJ' => !empty($row->TR_MR_PJ_TMRPJPLY_ID_AWAL) ? ($row->TR_MR_PJ_TMRPJPLY_ID_AWAL) : '',
						'kodeDokter' => !empty($row->MST_PEGAWAI_MPG_KODE_AWAL) ? ($row->MST_PEGAWAI_MPG_KODE_AWAL) : '',
						'namaDokter' => !empty($row->MPG_NAMA) ? ($row->MPG_NAMA) : '',
						'alasanUbah' => !empty($row->RALS_NAMA) ? ($row->RALS_NAMA) : '',
						'keteranganUbah' => !empty($row->TUPJPLY_KET_UBAH) ? ($row->TUPJPLY_KET_UBAH) : '',
					);
				}
				$response['dataDetail'] = $dataDetail;
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function save_pemeriksaan_awal() {
		$response = array(
			'sukses' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_kunjungan'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else if(substr($post['noRegPemeriksaanAwal'], 0,2) == JNS_PLY_DARURAT && !empty($post['tingkatGawat']) && empty($post['text_ket_diagnosa_pa'])){
			$response['msg'] = 'Silahkan melengkapi keterangan diagnosa ketika mengisikan tingkat kegawatan.';
		}else{
			$db = $this->global_pelayanan_model->save_pemeriksaan_awal($post);
			if($db){
				$response['sukses'] = $db['sukses'];
				$response['msg'] = $db['msg'];
			}else{
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function load_all_setting_produk() {
		$response = array(
			'valid' => false,
			'data' => array(
				'is_exsits' => false,
				'is_required' => false,
				'is_manual' => false,
				'nama_klasifikasi' => NULL,
				'kode_mapping_posisi' => NULL,
				'logbook' => array(
					'kode' => NULL,
					'nama' => NULL)),
			'msg' => ''
		);
		if (!empty($_POST['kode_produk']) && !empty($_POST['id_kunjungan']) && !empty($_POST['tanggal_tindakan'])) {
			$response['valid'] = true;
			$param = array(
				'kode_produk' => $_POST['kode_produk'],
				'id_kunjungan' => $_POST['id_kunjungan'],
				'tanggal_tindakan' => $_POST['tanggal_tindakan']
			);
			$data_result = $this->global_pelayanan_model->load_all_setting_produk($param);
			if ($data_result['query_exist_tindakan'] == TRUE) {
				$response['data']['is_exsits'] = true;
				$response['msg'] = 'Sudah ada tindakan medis dengan tanggal dan jam yang sama';
			}
			if ($data_result['query_map_produk']) {
				if ($data_result['query_map_produk']->IS_REQUIRED) {
					$response['data']['is_required'] = true;
				}
				if ($data_result['query_map_produk']->MPRO_INPUT_MANUAL == '1') {
					$response['data']['is_manual'] = true;
				}
				$response['data']['nama_klasifikasi'] = !empty($data_result['query_map_produk']->RKTIND_NAMA) ? ($data_result['query_map_produk']->RKTIND_NAMA) : '';
				$response['data']['kode_mapping_posisi'] = !empty($data_result['query_map_produk']->REF_FRM_TND_RFTIND_KD) ? ($data_result['query_map_produk']->REF_FRM_TND_RFTIND_KD) : '';
				$response['data']['logbook'] = array(
					'kode' => !empty($data_result['query_map_produk']->MKL_KODE) ? ($data_result['query_map_produk']->MKL_KODE) : '',
					'nama' => !empty($data_result['query_map_produk']->MKL_NAMA) ? ($data_result['query_map_produk']->MKL_NAMA) : ''
				);
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_global_penolong_persalinan() {
		$response = array(
			'valid' => false,
			'data' => array()
		);
		if (isset($_POST['kode_posisi'])) {
			$response['valid'] = true;
			$kode_posisi = $this->global_kode_dokter;
			if ($_POST['kode_posisi'] !== '1') {
				$kode_posisi = $this->global_kode_bidan;
			}
			$param = array(
				'kode_posisi' => $kode_posisi
			);
			$data_result = $this->global_pelayanan_model->load_global_penolong_persalinan($param);
			if ($data_result) {
				foreach ($data_result->result() as $row) {
					$data[] = array(
						'kode_pegawai' => $row->MPG_KODE,
						'nama_pegawai' => str_replace("'", "", $row->MPG_NAMA)
					);
				}
				$response['data'] = $data;
			}
		}
		echo json_encode($response);
	}

	public function save_global_tab_melahirkan() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		$post = $_POST;
		if (!empty($post['input_id_kunjungan_melahirkan'])) {
			$response['valid'] = true;
			$param = array(
				'id_kunjungan' => $post['input_id_kunjungan_melahirkan'],
				'data' => array(
					'id_kunjungan' => NULL,
					'noreg' => NULL,
					'norm' => NULL,
					'nama_ibu' => NULL,
					'nama_ayah' => NULL,
					'TKLAHIR_ID' => NULL,
					'TKLAHIR_TGL' => NULL,
					'THML_ID' => NULL,
					'THML_TGL_LAHIR_SEBELUM' => NULL,
					'TBAYI_ID' => NULL
				)
			);
			$data_result_check_ml = $this->global_pelayanan_model->load_check_status_melahirkan($param);
			if ($data_result_check_ml) {
				if ($data_result_check_ml->MPAS_GENDER != 1) {
					$response['msg'] = 'Jenis kelamin pasien laki-laki';
				} else if ($data_result_check_ml->AGE < 10) {
					$response['msg'] = 'Umur pasien dibawah 10 tahun';
				} else {
					$param['data']['id_kunjungan'] = $data_result_check_ml->TKPAS_ID;
					$param['data']['noreg'] = $data_result_check_ml->TKPAS_NOREG;
					$param['data']['norm'] = $data_result_check_ml->TKPAS_NOMR;
					$param['data']['nama_ibu'] = str_replace("'", "''", $data_result_check_ml->MPAS_NAMA);
					$param['data']['nama_ayah'] = str_replace("'", "''", $data_result_check_ml->MPAS_NAMA_SUTRI);
					$param['data']['TKLAHIR_ID'] = $data_result_check_ml->TKLAHIR_ID;
					$param['data']['TKLAHIR_TGL'] = $post['input_tanggal_melahirkan'] . ' ' . $post['input_jam_melahirkan'];
					$param['data']['THML_ID'] = $data_result_check_ml->THML_ID;
					$param['data']['TBAYI_ID'] = $data_result_check_ml->TBAYI_ID;
					if ($post['input_jumlah_melahirkan'] > 1 && isset($post['input_tanggal_sebelum_melahirkan']) && isset($post['input_jam_sebelum_melahirkan'])) {
						$param['data']['THML_TGL_LAHIR_SEBELUM'] = $post['input_tanggal_sebelum_melahirkan'] . ' ' . $post['input_jam_sebelum_melahirkan'];
					}
					$data_kunjungan = array(
						'TKPAS_ISMELAHIRKAN' => '1'
					);
					$data_kelahiran = array(
						//'TKLAHIR_ID' => $param['data']['TKLAHIR_ID'],
						'TKLAHIR_NOREG' => $param['data']['noreg'],
						'TKLAHIR_NOMR' => $param['data']['norm'],
						'TKLAHIR_NOMR_IBU' => $param['data']['norm'],
						'TKLAHIR_NAMA_IBU' => $param['data']['nama_ibu'],
						'TKLAHIR_NAMA_AYAH' => $param['data']['nama_ayah'],
						//'TKLAHIR_TGL' => $post['input_tanggal_melahirkan'] . ' ' . $post['input_jam_melahirkan'],
						'TKLAHIR_IS_RS' => $post['rad_tempat_melahirkan'],
						'TKLAHIR_MGTS' => $post['input_gestasi_melahirkan'],
						'TKLAHIR_IS_TRANSFUSI' => $post['rad_transfusi_melahirkan'],
						'TKLAHIR_CC_TRANSFUSI' => isset($post['input_cc_melahirkan']) ? ($post['input_cc_melahirkan']) : NULL,
						//'TKLAHIR_LASTUPDATE' => 'NOW()',
						'TKLAHIR_USERUPDATE' => $this->session->userdata('userid'),
						'TRNS_KNJ_PSIEN_TKPS_ID' => $param['data']['id_kunjungan'],
						'RF_KMP_MLHRKN_RKMLHR_KD' => isset($post['select_komplikasi_melahirkan']) ? ($post['select_komplikasi_melahirkan']) : NULL,
						'REF_ONSET_KONSTRAKSI_ROK_KODE' => isset($post['rad_onset_kontraksi']) ? ($post['rad_onset_kontraksi']) : NULL,
						'RF_CR_MLHRKN_RCMLHR_KD' => $post['select_cara_melahirkan'],
						'MST_PEGAWAI_MPG_KODE' => isset($post['select_penolong_melahirkan']) ? ($post['select_penolong_melahirkan']) : NULL,
						'TKLAHIR_IS_DOKTER' => $post['rad_penolong_melahirkan'],
						'TR_OPCLOSE_SHIFT_TTOCKRS_ID' => NULL
					);
					$data_kehamilan = array(
						//'THML_ID' => $param['data']['THML_ID'],
						'THML_NOREG' => $param['data']['noreg'],
						'THML_NOMR' => $param['data']['norm'],
						'THML_HAMIL_KE' => $post['input_jumlah_kehamilan'],
						'THML_LAHIR_KE' => $post['input_jumlah_melahirkan'],
						'THML_ANTENATAL' => $post['input_antenatal_melahirkan'],
						//'THML_TGL_LAHIR_SEBELUM' => $post['input_tanggal_sebelum_melahirkan'] . ' ' . $post['input_jam_sebelum_melahirkan'],
						'THML_ABORSI' => $post['input_aborsi_melahirkan'],
						'THML_ALASAN_ABORSI' => isset($post['text_alasan_aborsi_melahirkan']) ? ($post['text_alasan_aborsi_melahirkan']) : NULL,
						'THML_JML_LAHIR_HIDUP' => $post['input_jumlah_hidup_melahirkan'],
						//'THML_LASTUPDATE' => 'NOW()',
						'THML_USERUPDATE' => $this->session->userdata('userid'),
						'TRANS_KUNJ_PASIEN_TKPAS_ID' => $param['data']['id_kunjungan'],
						'TR_OPCLOSE_SHIFT_TTOCKRS_ID' => NULL
					);
					$data_bayi = array(
						//'TBAYI_ID' => $param['data']['TBAYI_ID'],
						'TBAYI_NOREG_IBU' => $param['data']['noreg'],
						'TBAYI_NOMR_IBU' => $param['data']['norm'],
						'TBAYI_IS_GEMELI' => $post['rad_gemeli_melahirkan'],
						'TBAYI_JML_BAYI' => $post['input_jumlah_bayi_melahirkan'],
						//'TBAYI_LASTUPDATE' => 'NOW()',
						'TBAYI_USERUPDATE' => $this->session->userdata('userid'),
						'TRANS_KUNJ_PASIEN_TKPAS_ID' => $param['data']['id_kunjungan'],
						'TR_OPCLOSE_SHIFT_TTOCKRS_ID' => NULL,
						'TRANS_KEAD_LAHIR_RKL_KODE' => $post['select_keadaan_melahirkan']
					);
					$save_data = $this->global_pelayanan_model->save_global_tab_melahirkan($param, $data_kunjungan, $data_kelahiran, $data_kehamilan, $data_bayi);
					if ($save_data['sukses'] === TRUE) {
						$response['sukses'] = true;
					}
					$response['msg'] = $save_data['msg'];
				}
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_check_status_melahirkan() {
		$response = array(
			'valid' => false,
			'data' => array('id_kunjungan' => NULL),
			'msg' => ''
		);
		if (!empty($_POST['id_kunjungan'])) {
			$response['valid'] = true;
			$param = array(
				'id_kunjungan' => $_POST['id_kunjungan']
			);
			$data_result = $this->global_pelayanan_model->load_check_status_melahirkan($param);
			if ($data_result) {
				$response['data']['id_kunjungan'] = $data_result->TKPAS_ID;
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_global_tab_kelahiran() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['id_kunjungan'])) {
			$response['valid'] = true;
			$param = array(
				'id_kunjungan' => $_POST['id_kunjungan']
			);
			$data_result = $this->global_pelayanan_model->load_global_tab_kelahiran($param);
			if ($data_result) {
				$response['data'] = array(
					'id_kunjugan' => !empty($data_result->TKPAS_ID) ? ($data_result->TKPAS_ID) : '',
					'norm_ibu' => !empty($data_result->MPAS_NORM_IBU) ? ($data_result->MPAS_NORM_IBU) : '',
					'nama_ibu' => !empty($data_result->MPAS_NAMA_IBU) ? ($data_result->MPAS_NAMA_IBU) : '',
					'nama_ayah' => !empty($data_result->MPAS_NAMA_AYAH) ? ($data_result->MPAS_NAMA_AYAH) : '',
					'masa_gestasi' => !empty($data_result->TKLAHIR_MGTS) ? ($data_result->TKLAHIR_MGTS) : '',
					'is_rs' => $data_result->TKLAHIR_IS_RS,
					'is_dokter' => $data_result->TKLAHIR_IS_DOKTER,
					'kode_dokter' => !empty($data_result->MST_PEGAWAI_MPG_KODE) ? ($data_result->MST_PEGAWAI_MPG_KODE) : '',
					'nama_dokter' => !empty($data_result->MPG_NAMA) ? ($data_result->MPG_NAMA) : '',
					'kode_cara_melahirkan' => !empty($data_result->RF_CR_MLHRKN_RCMLHR_KD) ? ($data_result->RF_CR_MLHRKN_RCMLHR_KD) : '',
					'id_bayi_lahir' => !empty($data_result->TMRBL_ID) ? ($data_result->TMRBL_ID) : '',
					'norm_bayi' => !empty($data_result->TMRBL_NOMR_BAYI) ? ($data_result->TMRBL_NOMR_BAYI) : '',
					'noreg_bayi' => !empty($data_result->TMRBL_NOREG_BAYI) ? ($data_result->TMRBL_NOREG_BAYI) : '',
					'keadaan_bayi' => $data_result->TMRBL_KEADAAN_BAYI,
					'gender' => !empty($data_result->TMRBL_GENDER) ? ($data_result->TMRBL_GENDER) : '',
					'apgar' => !empty($data_result->TMRBL_APGAR) ? ($data_result->TMRBL_APGAR) : '',
					'bb' => !empty($data_result->TMRBL_BB_LAHIR) ? ($data_result->TMRBL_BB_LAHIR) : '',
					'pj' => !empty($data_result->TMRBL_PJ_LAHIR) ? ($data_result->TMRBL_PJ_LAHIR) : '',
					'lk' => !empty($data_result->TMRBL_LK_LAHIR) ? ($data_result->TMRBL_LK_LAHIR) : '',
					'anak_ke' => !empty($data_result->TMRBL_ANAK_KE) ? ($data_result->TMRBL_ANAK_KE) : '',
					'is_infeksi' => $data_result->TMRBL_STATUS_INFEKSI,
					'is_tuna' => $data_result->TMRBL_STATUS_TUNA,
					'id_kunjungan_bayi' => !empty($data_result->TRANS_KUNJ_PASIEN_TKPAS_ID) ? ($data_result->TRANS_KUNJ_PASIEN_TKPAS_ID) : '',
					'id_bayi' => !empty($data_result->TRANS_MR_BAYI_TBAYI_ID) ? ($data_result->TRANS_MR_BAYI_TBAYI_ID) : '',
					'diagnosa' => !empty($data_result->TMRBL_DIAGNOSA_BAYI) ? ($data_result->TMRBL_DIAGNOSA_BAYI) : '',
					'kode_sebab_infeksi' => !empty($data_result->REF_PNYBAB_INFKS_RPI_KD) ? ($data_result->REF_PNYBAB_INFKS_RPI_KD) : '',
					'kode_sebab_tuna' => !empty($data_result->REF_SEBAB_KTUNA_RSKTUNA_KD) ? ($data_result->REF_SEBAB_KTUNA_RSKTUNA_KD) : '',
					'kode_jenis_tuna' => !empty($data_result->REF_JNS_KTUNA_RJTUNA_KD) ? ($data_result->REF_JNS_KTUNA_RJTUNA_KD) : '',
					'kode_sebab_meninggal' => !empty($data_result->REF_SEBAB_MNGL_RSM_KODE) ? ($data_result->REF_SEBAB_MNGL_RSM_KODE) : '',
					'kode_kematian_perinatal' => !empty($data_result->REF_KMTAN_PRINTL_RKPERI_KD) ? ($data_result->REF_KMTAN_PRINTL_RKPERI_KD) : '',
					'no_surat' => !empty($data_result->TMRBL_NO_SURAT) ? ($data_result->TMRBL_NO_SURAT) : '',
					'posisi_bayi' => !empty($data_result->REF_LETAK_POS_BAYI_RLPB_KODE) ? ($data_result->REF_LETAK_POS_BAYI_RLPB_KODE) : '',
					'id_kelahiran' => !empty($data_result->TKLAHIR_ID) ? ($data_result->TKLAHIR_ID) : ''
				);
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function save_global_tab_kelahirkan() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		$post = $_POST;
		if (!empty($post['input_noreg_kelahiran']) && !empty($post['input_id_kunjungan_bayi_kelahiran']) && !empty($post['input_norm_kelahiran']) && !empty($post['input_gender_kelahiran'])) {
			$response['valid'] = true;
			$param = array(
				'TMRBL_ID' => !empty($post['input_id_kelahiran']) ? ($post['input_id_kelahiran']) : NULL
			);
			$data = array(
				//'TMRBL_ID' => $post['input_id_kelahiran'],
				'TMRBL_NOMR_BAYI' => $post['input_norm_kelahiran'],
				'TMRBL_NOREG_BAYI' => $post['input_noreg_kelahiran'],
				'TMRBL_KEADAAN_BAYI' => $post['rad_keadaan_kelahiran'],
				'TMRBL_GENDER' => $post['input_gender_kelahiran'],
				'TMRBL_APGAR' => NULL,
				'TMRBL_BB_LAHIR' => !empty($post['input_bb_kelahiran']) ? ($post['input_bb_kelahiran']) : NULL,
				'TMRBL_PJ_LAHIR' => !empty($post['input_pj_kelahiran']) ? ($post['input_pj_kelahiran']) : NULL,
				'TMRBL_LK_LAHIR' => !empty($post['input_lingkar_kepala_kelahiran']) ? ($post['input_lingkar_kepala_kelahiran']) : NULL,
				'TMRBL_ANAK_KE' => !empty($post['input_anak_ke_kelahiran']) ? ($post['input_anak_ke_kelahiran']) : NULL,
				'TMRBL_STATUS_INFEKSI' => $post['rad_infeksi_kelahiran'],
				'TMRBL_STATUS_TUNA' => $post['rad_ketunaan_kelahiran'],
				//'TMRBL_LASTUPDATE' => 'NOW()',
				'TMRBL_USERUPDATE' => $this->session->userdata('userid'),
				'TRANS_KUNJ_PASIEN_TKPAS_ID' => $post['input_id_kunjungan_bayi_kelahiran'],
				'TRANS_MR_BAYI_TBAYI_ID' => !empty($post['input_id_bayi_kelahiran']) ? ($post['input_id_bayi_kelahiran']) : NULL,
				'TMRBL_DIAGNOSA_BAYI' => !empty($post['txt_diagnosa_kelahiran']) ? ($post['txt_diagnosa_kelahiran']) : NULL,
				'REF_PNYBAB_INFKS_RPI_KD' => isset($post['slct_sebab_infeksi_kelahiran']) ? ($post['slct_sebab_infeksi_kelahiran']) : NULL,
				'REF_SEBAB_KTUNA_RSKTUNA_KD' => isset($post['slct_sebab_tuna_kelahiran']) ? ($post['slct_sebab_tuna_kelahiran']) : NULL,
				'REF_JNS_KTUNA_RJTUNA_KD' => isset($post['slct_jenis_tuna_kelahiran']) ? ($post['slct_jenis_tuna_kelahiran']) : NULL,
				'REF_SEBAB_MNGL_RSM_KODE' => isset($post['slct_sebab_meninggal_kelahiran']) ? ($post['slct_sebab_meninggal_kelahiran']) : NULL,
				'REF_KMTAN_PRINTL_RKPERI_KD' => isset($post['slct_kematian_perinatal_kelahiran']) ? ($post['slct_kematian_perinatal_kelahiran']) : NULL,
				'TR_OPCLOSE_SHIFT_TTOCKRS_ID' => NULL,
				'TMRBL_NO_SURAT' => isset($post['input_no_surat_kelahiran']) ? ($post['input_no_surat_kelahiran']) : NULL,
				'REF_LETAK_POS_BAYI_RLPB_KODE' => isset($post['rad_letak_posisi_bayi']) ? ($post['rad_letak_posisi_bayi']) : NULL,
				'TRANS_MR_KELAHIRAN_TKLAHIR_ID' => !empty($post['input_id_mr_kelahiran']) ? ($post['input_id_mr_kelahiran']) : NULL,
			);
			$save_data = $this->global_pelayanan_model->save_global_tab_kelahirkan($param, $data);
			if ($save_data == TRUE) {
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil disimpan/diubah';
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_global_append_bayi() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['id_kunjungan'])) {
			$response['valid'] = true;
			$data_result = $this->global_pelayanan_model->loadDataListPasienBayi($_POST['id_kunjungan']);
			if ($data_result) {
				foreach ($data_result->result() as $row) {
					$data[] = array(
						'namaPasien' => !empty($row->MPAS_NAMA) ? ($row->MPAS_NAMA) : '',
						'normPasien' => !empty($row->MPAS_NORM) ? ($row->MPAS_NORM) : '',
						'jenisKelamin' => !empty($row->MPAS_GENDER) ? ($row->MPAS_GENDER) : '',
						'statusBatal' => !empty($row->TKPAS_ISBATAL) ? ($row->TKPAS_ISBATAL) : '0'
					);
				}
				$response['data'] = $data;
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_data_ambil_bayi_ibu() {
		$respone = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['norm'])) {
			$respone['valid'] = true;
			$param = array(
				'norm' => $_POST['norm']
			);
			$data_result = $this->global_pelayanan_model->load_data_ambil_bayi_ibu($param);
			if ($data_result) {
				$respone['data'] = $data_result->result_array();
			} else {
				$respone['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$respone['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($respone);
	}

	public function save_ambil_bayi() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan']) && !empty($_POST['kode_kunjungan_ibu'])) {
			$param = array(
				'kode_kunjungan' => $_POST['kode_kunjungan']
			);
			$data_kunjungan_ibu = $this->global_pelayanan_model->load_check_status_melahirkan(array('id_kunjungan' => $_POST['kode_kunjungan_ibu']));
			if ($data_kunjungan_ibu) {
				if (!empty($data_kunjungan_ibu->TBAYI_ID)) {
					$response['valid'] = true;
					$data_result = $this->global_pelayanan_model->load_data_ambil_bayi_ibu($param);
					if ($data_result) {
						$data = $data_result->row();
						$data->TBAYI_ID = $data_kunjungan_ibu->TBAYI_ID;
						$data_result_save = $this->global_pelayanan_model->save_ambil_bayi($data);
						if ($data_result_save) {
							$response['sukses'] = true;
							$response['msg'] = 'Data berhasil disimpan';
						} else {
							$response['msg'] = 'Data gagal disimpan';
						}
					} else {
						$response['msg'] = 'Data tidak valid, kunjungan bayi tidak ditemukan';
					}
				} else {
					$response['msg'] = 'Data tidak valid, silahkan mengisikan data melahirkan terlebih dahulu';
				}
			} else {
				$response['msg'] = 'Data tidak valid, kunjungan ibu tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function minBackdateTglMelahirkan() {
		$response = array(
			'valid' => false,
			'tgl_backdate' => '',
			'msg' => ''
		);
		if (!empty($_POST['tanggal'])) {
			$response['valid'] = true;
			$day = '-' . getStatusSettingGeneral('umur_bayi') . ' days';
			$response['tgl_backdate'] = date('d-m-Y', strtotime($day, strtotime(dateReverse($_POST['tanggal'])))) . ' ' . '00:00:00';
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_general_data_kunjungan_pasien() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => '',
			'global_kode_pelayanan' => $this->global_kode_mapping
		);
		if (!empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => $_POST['kode_kunjungan'],
				'kode_unit_pacu' => getKonstantaString('kode_poliklinik_pacu')
			);
			$data_result = $this->global_pelayanan_model->load_general_data_kunjungan_pasien($param);
			if ($data_result) {
				foreach ($data_result->result() as $row) {
					$response['data'][] = array(
						//part data kunjungan
						'KODE_KUNJUNGAN' => !empty($row->KODE_KUNJUNGAN) ? ($row->KODE_KUNJUNGAN) : '',
						'KODE_KUNJUNGAN_UTAMA' => !empty($row->KODE_KUNJUNGAN_UTAMA) ? ($row->KODE_KUNJUNGAN_UTAMA) : '',
						'TANGGAL_REGISTRASI' => !empty($row->TANGGAL_REGISTRASI) ? ($row->TANGGAL_REGISTRASI) : '',
						'TANGGAL_REGISTRASI_UTAMA' => !empty($row->TANGGAL_REGISTRASI_UTAMA) ? ($row->TANGGAL_REGISTRASI_UTAMA) : '',
						'NOREG' => !empty($row->NOREG) ? ($row->NOREG) : '',
						'NOREG_UTAMA' => !empty($row->NOREG_UTAMA) ? ($row->NOREG_UTAMA) : '',
						'NORM' => !empty($row->NORM) ? ($row->NORM) : '',
						'KODE_DOKTER_KUNJUNGAN' => !empty($row->KODE_DOKTER_KUNJUNGAN) ? ($row->KODE_DOKTER_KUNJUNGAN) : '',
						'KODE_DOKTER_KUNJUNGAN_UTAMA' => !empty($row->KODE_DOKTER_KUNJUNGAN_UTAMA) ? ($row->KODE_DOKTER_KUNJUNGAN_UTAMA) : '',
						'IS_MELAHIRKAN' => $row->IS_MELAHIRKAN,
						'IS_MELAHIRKAN_UTAMA' => $row->IS_MELAHIRKAN_UTAMA,
						'KODE_SMF' => !empty($row->KODE_SMF) ? ($row->KODE_SMF) : '',
						'KODE_SMF_UTAMA' => !empty($row->KODE_SMF_UTAMA) ? ($row->KODE_SMF_UTAMA) : '',
						'NAMA_SMF' => !empty($row->NAMA_SMF) ? ($row->NAMA_SMF) : '',
						'NAMA_SMF_UTAMA' => !empty($row->NAMA_SMF_UTAMA) ? ($row->NAMA_SMF_UTAMA) : '',
						'IS_PELAYANAN_IRJ' => $row->IS_PELAYANAN_IRJ,
						//part data pasien
						'NAMA_PASIEN' => !empty($row->NAMA_PASIEN) ? ($row->NAMA_PASIEN) : '',
						'NAMA_SUTRI' => !empty($row->NAMA_SUTRI) ? ($row->NAMA_SUTRI) : '',
						'UMUR_PERKIRAAN' => !empty($row->UMUR_PERKIRAAN) ? ($row->UMUR_PERKIRAAN) : '',
						'UMUR_BULAN' => !empty($row->UMUR_BULAN) ? ($row->UMUR_BULAN) : '',
						'UMUR_DETAIL' => !empty($row->UMUR_DETAIL) ? ($row->UMUR_DETAIL) : '',
						'GENDER' => !empty($row->GENDER) ? ($row->GENDER) : '',
						'JENIS_KELAMIN' => !empty($row->JENIS_KELAMIN) ? ($row->JENIS_KELAMIN) : '',
						'NO_TELP' => !empty($row->NO_TELP) ? ($row->NO_TELP) : '',
						'KODE_STATUS_WNI' => $row->KODE_STATUS_WNI,
						'ALAMAT' => !empty($row->ALAMAT) ? ($row->ALAMAT) : '',
						'RT' => !empty($row->RT) ? ($row->RT) : '',
						'RW' => !empty($row->RW) ? ($row->RW) : '',
						'KODE_POS' => !empty($row->KODE_POS) ? ($row->KODE_POS) : '',
						'NAMA_IBU' => !empty($row->NAMA_IBU) ? ($row->NAMA_IBU) : '',
						'NAMA_AYAH' => !empty($row->NAMA_AYAH) ? ($row->NAMA_AYAH) : '',
						'TANGGAL_LAHIR' => !empty($row->TANGGAL_LAHIR) ? ($row->TANGGAL_LAHIR) : '',
						'KODE_GOLDAR' => !empty($row->KODE_GOLDAR) ? ($row->KODE_GOLDAR) : '',
						'NAMA_GOLDAR' => !empty($row->NAMA_GOLDAR) ? ($row->NAMA_GOLDAR) : '',
						//part data cara bayar
						'KODE_CARA_BAYAR' => !empty($row->KODE_CARA_BAYAR) ? ($row->KODE_CARA_BAYAR) : '',
						'NAMA_CARA_BAYAR' => !empty($row->NAMA_CARA_BAYAR) ? ($row->NAMA_CARA_BAYAR) : '',
						//part data catatan khusus
						'KODE_CATATAN_KHUSUS' => !empty($row->KODE_CATATAN_KHUSUS) ? ($row->KODE_CATATAN_KHUSUS) : '',
						'ALERGI' => !empty($row->ALERGI) ? ($row->ALERGI) : '',
						'ALERGI_OBAT' => !empty($row->ALERGI_OBAT) ? ($row->ALERGI_OBAT) : '',
						'CATATAN_KHUSUS' => !empty($row->CATATAN_KHUSUS) ? ($row->CATATAN_KHUSUS) : '',
						//part data ruang rawat
						'KODE_RUANG_RAWAT' => !empty($row->KODE_RUANG_RAWAT) ? ($row->KODE_RUANG_RAWAT) : '',
						'KODE_RUANG' => !empty($row->KODE_RUANG) ? ($row->KODE_RUANG) : '',
						'NAMA_RUANG' => !empty($row->NAMA_RUANG) ? ($row->NAMA_RUANG) : '',
						'KODE_KAMAR' => !empty($row->KODE_KAMAR) ? ($row->KODE_KAMAR) : '',
						'NAMA_KAMAR' => !empty($row->NAMA_KAMAR) ? ($row->NAMA_KAMAR) : '',
						'KODE_BED' => !empty($row->KODE_BED) ? ($row->KODE_BED) : '',
						'NO_BED' => !empty($row->NO_BED) ? ($row->NO_BED) : '',
						'IS_TITIP' => $row->IS_TITIP,
						'KODE_KELAS' => !empty($row->KODE_KELAS) ? ($row->KODE_KELAS) : '',
						'NAMA_KELAS' => !empty($row->NAMA_KELAS) ? ($row->NAMA_KELAS) : '',
						'KODE_KELAS_TITIP' => !empty($row->KODE_KELAS_TITIP) ? ($row->KODE_KELAS_TITIP) : '',
						'NAMA_KELAS_TITIP' => !empty($row->NAMA_KELAS_TITIP) ? ($row->NAMA_KELAS_TITIP) : '',
						//part data map
						'KODE_MAP_KELAS' => !empty($row->KODE_MAP_KELAS) ? ($row->KODE_MAP_KELAS) : '',
						'NAMA_MAP_KELAS' => !empty($row->NAMA_MAP_KELAS) ? ($row->NAMA_MAP_KELAS) : '',
						'KODE_MAP_UNIT_INSTALASI' => !empty($row->KODE_MAP_UNIT_INSTALASI) ? ($row->KODE_MAP_UNIT_INSTALASI) : '',
						'NAMA_MAP_UNIT_INSTALASI' => !empty($row->NAMA_MAP_UNIT_INSTALASI) ? ($row->NAMA_MAP_UNIT_INSTALASI) : '',
						'KODE_MAP_STATUS_BAYAR' => !empty($row->KODE_MAP_STATUS_BAYAR) ? ($row->KODE_MAP_STATUS_BAYAR) : '',
						'KODE_MAP_BACKDATE_PLY' => $row->KODE_MAP_BACKDATE_PLY,
						'KODE_MAP_STATUS_BAYAR' => $row->KODE_MAP_STATUS_BAYAR,
						'KODE_MAP_TANGGAL_BAYAR' => !empty($row->KODE_MAP_TANGGAL_BAYAR) ? ($row->KODE_MAP_TANGGAL_BAYAR) : '',
						'KODE_MAP_KUNJ_BAYAR' => !empty($row->KODE_MAP_KUNJ_BAYAR) ? ($row->KODE_MAP_KUNJ_BAYAR) : '',
						'KODE_STATUS_STOP_HR' => !empty($row->KODE_STATUS_STOP_HR) ? ($row->KODE_STATUS_STOP_HR) : '',
						'TANGGAL_STOP_RAWAT' => !empty($row->TANGGAL_STOP_RAWAT) ? ($row->TANGGAL_STOP_RAWAT) : '',
						'TANGGAL_REG_KELUAR' => !empty($row->TANGGAL_REG_KELUAR) ? ($row->TANGGAL_REG_KELUAR) : '',
						//part operasi
						'KODE_WO_OPERASI' => !empty($row->KODE_WO_OPERASI) ? ($row->KODE_WO_OPERASI) : '',
						'KODE_RUANG_OPERASI' => !empty($row->KODE_RUANG_OPERASI) ? ($row->KODE_RUANG_OPERASI) : '',
						'NAMA_RUANG_OPERASI' => !empty($row->NAMA_RUANG_OPERASI) ? ($row->NAMA_RUANG_OPERASI) : '',
						'KODE_KAMAR_OPERASI' => !empty($row->KODE_KAMAR_OPERASI) ? ($row->KODE_KAMAR_OPERASI) : '',
						'NAMA_KAMAR_OPERASI' => !empty($row->NAMA_KAMAR_OPERASI) ? ($row->NAMA_KAMAR_OPERASI) : '',
						'KODE_UNIT_INSTALASI_OPERASI' => !empty($row->KODE_UNIT_INSTALASI_OPERASI) ? ($row->KODE_UNIT_INSTALASI_OPERASI) : '',
						'NAMA_UNIT_INSTALASI_OPERASI' => !empty($row->NAMA_UNIT_INSTALASI_OPERASI) ? ($row->NAMA_UNIT_INSTALASI_OPERASI) : '',
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, data kunjungan tidak ditemukan';
		}
		echo json_encode($response);
	}

	public function load_general_data_kunjungan_operasi() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan']) || !empty($_POST['kode_wo'])) {
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => isset($_POST['kode_kunjungan']) ? ($_POST['kode_kunjungan']) : NULL,
				'kode_wo' => isset($_POST['kode_wo']) ? ($_POST['kode_wo']) : NULL,
				'kode_instalasi' => NULL
			);
			$data_result = $this->global_pelayanan_model->load_general_data_kunjungan_operasi($param);
			if ($data_result) {
				$response['data'] = $data_result->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_general_data_rujukan_asal() {
		$response = array(
			'valid' => false,
			'data_kunjungan' => array(),
			'data_diagnosa' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => $_POST['kode_kunjungan']
			);
			$data_result_kunjungan = $this->global_pelayanan_model->load_general_data_rujukan_asal($param);
			if ($data_result_kunjungan) {
				$response['data_kunjungan'] = $data_result_kunjungan->result_array();
				$data_result_diagnosa = $this->global_pelayanan_model->load_general_data_diagnosa_icd10($param);
				if ($data_result_diagnosa) {
					$response['data_diagnosa'] = $data_result_diagnosa->result_array();
				}
			} else {
				$response['msg'] = 'Data kunjungan tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_select2_data_master_produk_operasi() {
		$data = array();
		if (!empty($_GET['nama_produk'])) {
			$param = array(
				'kode_produk' => $_GET['nama_produk'],
				'nama_produk' => $_GET['nama_produk']
			);
			$data_result = $this->global_pelayanan_model->load_data_master_produk_operasi($param);
			if ($data_result) {
				foreach ($data_result->result() as $row) {
					$data[] = array(
						'id' => $row->KODE_PRODUK,
						'text' => $row->NAMA_PRODUK
					);
				}
			} else {
				$data[] = array(
					'id' => '',
					'text' => ''
				);
			}
		}
		echo json_encode($data);
	}

	public function load_data_estimasi_waktu_produk() {
		$response = array(
			'valid' => false,
			'data' => array(
				'kode_estimasi_waktu' => '',
				'nama_estimasi_waktu' => '',
				'ket_estimasi_waktu' => '',
				'estimasi_waktu' => ''
			),
			'msg' => ''
		);
		if (!empty($_POST['kode_produk'])) {
			$response['valid'] = true;
			$param = array(
				'kode_produk' => $_POST['kode_produk']
			);
			$data_result = $this->global_pelayanan_model->load_data_master_produk_operasi($param);
			if ($data_result) {
				$data = $data_result->row();
				$response['data']['kode_estimasi_waktu'] = !empty($data->KODE_ESTIMASI_WAKTU) ? ($data->KODE_ESTIMASI_WAKTU) : '';
				$response['data']['nama_estimasi_waktu'] = !empty($data->NAMA_ESTIMASI_WAKTU) ? ($data->NAMA_ESTIMASI_WAKTU) : '';
				$response['data']['ket_estimasi_waktu'] = !empty($data->KETERANGAN_ESTIMASI_WAKTU) ? ($data->KETERANGAN_ESTIMASI_WAKTU) : '';
				$response['data']['estimasi_waktu'] = !empty($data->ESTIMASI_WAKTU) ? ($data->ESTIMASI_WAKTU) : '';
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_list_data_riwayat_pasien() {
		$response = array(
			'data' => array(),
			'nama_pasien' => '',
			'norm_pasien' => '',
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['norm'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->global_pelayanan_model->load_list_data_riwayat_pasien($post);
			if ($db) {
				$response['data'] = $db->result_array();
				$response['nama_pasien'] = $response['data'][0]['NAMA_PASIEN'];
				$response['norm_pasien'] = $response['data'][0]['NORM'];
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}

		echo json_encode($response);
	}

	public function load_data_riwayat_pasien() {
		$response = array(
			'valid' => false,
			'data' => array(
				'pa' => array(),
				'icd10' => array(),
				'icd9cm' => array(),
				'ml' => array(),
				'kml' => array(),
				'kl' => array(),
				'list_bayi' => array(),
				'inos' => array(),
				'reg_keluar' => array(),
				'diag_meninggal' => array(),
				'dpjp' => array(),
				'dpjp_hist' => array(),
			),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db_awal = $this->global_pelayanan_model->load_pemeriksaan_awal_riwayat_pasien($post);
			if ($db_awal) {
				foreach ($db_awal->result() as $row => $value) {
					$response['data']['pa'][] = array(
						'kode_trans_pa' => $value->KODE_TRANS_PEMERIKSAAN_AWAL,
						'nama_smf' => $value->NAMA_SMF,
						'kode_dokter' => $value->KODE_DOKTER,
						'nama_dokter' => $value->NAMA_DOKTER,
						'berat_badan' => $value->BERAT_BADAN,
						'tinggi_badan' => $value->TINGGI_BADAN,
						'imt' => $value->IMT,
						'tekanan_darah' => $value->TEKANAN_DARAH,
						'suhu' => $value->SUHU,
						'nadi' => $value->NADI,
						'respirasi' => $value->RESPIRASI,
						'kode_tingkat_gawat' => $value->KODE_TINGKAT_GAWAT,
						'nama_tingkat_gawat' => $value->NAMA_TINGKAT_GAWAT,
						'rgb_tingkat_gawat' => $value->RGB_TINGKAT_GAWAT,
						'rgb_font' => $value->RGB_FONT,
						'nama_sebab_sakit' => $value->NAMA_SEBAB_SAKIT,
						'kondisi_umum' => $value->KONDISI_UMUM,
						'kesadaran' => $value->KESADARAN,
						'kepala' => $value->KEPALA,
						'leher' => $value->LEHER,
						'thorax' => $value->THORAX,
						'abdomen' => $value->ABDOMEN,
						'extrimitas' => $value->EXTRIMITAS,
						'status_localis' => $value->STATUS_LOCALIS,
						'anamnesa' => $value->ANAMNESA
					);
				}
			}

			$db_melahirkan = $this->global_pelayanan_model->loadDataMelahirkan($post['kode_kunjungan']);
			if ($db_melahirkan) {
				$response['data']['ml'] = array(
					'kode_trans_kelahiran' => !empty($db_melahirkan->TKLAHIR_ID) ? ($db_melahirkan->TKLAHIR_ID) : '',
					'tanggal' => !empty($db_melahirkan->TGL_LAHIR) ? ($db_melahirkan->TGL_LAHIR) : '',
					'jam' => !empty($db_melahirkan->JAM_LAHIR) ? ($db_melahirkan->JAM_LAHIR) : '',
					'is_tempat' => $db_melahirkan->TKLAHIR_IS_RS,
					'is_penolong' => $db_melahirkan->TKLAHIR_IS_DOKTER,
					'nama_penolong' => !empty($db_melahirkan->MPG_NAMA) ? ($db_melahirkan->MPG_NAMA) : '',
					'masa_gestasi' => !empty($db_melahirkan->TKLAHIR_MGTS) ? ($db_melahirkan->TKLAHIR_MGTS) : '',
					'cara_melahirkan' => !empty($db_melahirkan->RCMLAHIR_NAMA) ? ($db_melahirkan->RCMLAHIR_NAMA) : '',
					'komplikasi' => !empty($db_melahirkan->RKMLAHIR_NAMA) ? ($db_melahirkan->RKMLAHIR_NAMA) : '',
					'is_transfusi' => $db_melahirkan->TKLAHIR_IS_TRANSFUSI,
					'cc' => !empty($db_melahirkan->TKLAHIR_CC_TRANSFUSI) ? ($db_melahirkan->TKLAHIR_CC_TRANSFUSI) : ''
				);
			}

			$db_kehamilan = $this->global_pelayanan_model->loadDataKehamilan($post['kode_kunjungan']);
			if ($db_kehamilan) {
				$response['data']['kml'] = array(
					'kode_trans_kehamilan' => !empty($db_kehamilan->THML_ID) ? ($db_kehamilan->THML_ID) : '',
					'hamil_ke' => !empty($db_kehamilan->THML_HAMIL_KE) ? ($db_kehamilan->THML_HAMIL_KE) : '',
					'melahirkan_ke' => !empty($db_kehamilan->THML_LAHIR_KE) ? ($db_kehamilan->THML_LAHIR_KE) : '',
					'antenatal' => !empty($db_kehamilan->THML_ANTENATAL) ? ($db_kehamilan->THML_ANTENATAL) : '',
					'tanggal_sebelum' => !empty($db_kehamilan->TGL_HAMIL) ? ($db_kehamilan->TGL_HAMIL) : '',
					'jam_sebelum' => !empty($db_kehamilan->JAM_HAMIL) ? ($db_kehamilan->JAM_HAMIL) : '',
					'is_jumlah_bayi' => $db_kehamilan->TBAYI_IS_GEMELI,
					'jumlah_bayi' => !empty($db_kehamilan->TBAYI_JML_BAYI) ? ($db_kehamilan->TBAYI_JML_BAYI) : '',
					'keadaan_lahir' => !empty($db_kehamilan->RKL_NAMA) ? ($db_kehamilan->RKL_NAMA) : '',
					'jumlah_aborsi' => !empty($db_kehamilan->THML_ABORSI) ? ($db_kehamilan->THML_ABORSI) : '',
					'alasan_aborsi' => !empty($db_kehamilan->THML_ALASAN_ABORSI) ? ($db_kehamilan->THML_ALASAN_ABORSI) : '',
					'jumlah_hidup' => !empty($db_kehamilan->THML_JML_LAHIR_HIDUP) ? ($db_kehamilan->THML_JML_LAHIR_HIDUP) : '',
					'jumlah_mati' => '',
				);
			}

			$db_kelahiran = $this->global_pelayanan_model->load_global_tab_kelahiran($post);
			if ($db_kelahiran) {
				$response['data']['kl'] = array(
					'kode_trans_status_bayi' => !empty($db_kelahiran->TMRBL_ID) ? ($db_kelahiran->TMRBL_ID) : '',
					'norm_ibu' => !empty($db_kelahiran->MPAS_NORM_IBU) ? ($db_kelahiran->MPAS_NORM_IBU) : '',
					'nama_ibu' => !empty($db_kelahiran->MPAS_NAMA_IBU) ? ($db_kelahiran->MPAS_NAMA_IBU) : '',
					'nama_ayah' => !empty($db_kelahiran->MPAS_NAMA_AYAH) ? ($db_kelahiran->MPAS_NAMA_AYAH) : '',
					'masa_gestasi' => !empty($db_kelahiran->TKLAHIR_MGTS) ? ($db_kelahiran->TKLAHIR_MGTS) : '',
					'no_anak' => !empty($db_kelahiran->TMRBL_ANAK_KE) ? ($db_kelahiran->TMRBL_ANAK_KE) : '',
					'berat_badan' => !empty($db_kelahiran->TMRBL_BB_LAHIR) ? ($db_kelahiran->TMRBL_BB_LAHIR) : '',
					'panjang_badan' => !empty($db_kelahiran->TMRBL_PJ_LAHIR) ? ($db_kelahiran->TMRBL_PJ_LAHIR) : '',
					'lingkar_kepala' => !empty($db_kelahiran->TMRBL_LK_LAHIR) ? ($db_kelahiran->TMRBL_LK_LAHIR) : '',
					'keadaan_lahir' => $db_kelahiran->TMRBL_KEADAAN_BAYI,
					'kematian_perinatal' => !empty($db_kelahiran->RKP_NAMA) ? ($db_kelahiran->RKP_NAMA) : '',
					'sebab_meninggal' => !empty($db_kelahiran->RSM_NAMA) ? ($db_kelahiran->RSM_NAMA) : '',
					'cara_bantu_lahir' => !empty($db_kelahiran->RCMLAHIR_NAMA) ? ($db_kelahiran->RCMLAHIR_NAMA) : '',
					'diagnosa_lahir' => !empty($db_kelahiran->TMRBL_DIAGNOSA_BAYI) ? ($db_kelahiran->TMRBL_DIAGNOSA_BAYI) : '',
					'tempat_lahir' => $db_kelahiran->TKLAHIR_IS_RS,
					'penolong_persalinan' => $db_kelahiran->TKLAHIR_IS_DOKTER,
					'nama_penolong' => !empty($db_kelahiran->MPG_NAMA) ? ($db_kelahiran->MPG_NAMA) : '',
					'no_surat' => !empty($db_kelahiran->TMRBL_NO_SURAT) ? ($db_kelahiran->TMRBL_NO_SURAT) : '',
					'is_infeksi' => $db_kelahiran->TMRBL_STATUS_INFEKSI,
					'sebab_infeksi' => !empty($db_kelahiran->RPI_NAMA) ? ($db_kelahiran->RPI_NAMA) : '',
					'is_ketunaan' => $db_kelahiran->TMRBL_STATUS_TUNA,
					'sebab_tuna' => !empty($db_kelahiran->RSKTUNA_NAMA) ? ($db_kelahiran->RSKTUNA_NAMA) : '',
					'jenis_tuna' => !empty($db_kelahiran->RJTUNA_NAMA) ? ($db_kelahiran->RJTUNA_NAMA) : '',
				);
			}

			$db_icd10 = $this->global_pelayanan_model->load_data_diagnosa_icd10($post);
			if ($db_icd10) {
				$response['data']['icd10'] = $db_icd10->result_array();
			}
			$db_icd9 = $this->global_pelayanan_model->load_data_coding_icd9_riwayat_pasien($post);
			if ($db_icd9) {
				$response['data']['icd9cm'] = $db_icd9->result_array();
			}
			$db_bayi = $this->global_pelayanan_model->loadDataListPasienBayi($post['kode_kunjungan']);
			if ($db_bayi) {
				$response['data']['list_bayi'] = $db_bayi->result_array();
			}
			$db_inos = $this->global_pelayanan_model->load_data_inos_riwayat_pasien($post);
			if ($db_inos) {
				$response['data']['inos'] = $db_inos->result_array();
			}
			$db_keluar = $this->global_pelayanan_model->load_reg_keluar_riwayat_pasien($post);
			if ($db_keluar) {
				$response['data']['reg_keluar'] = $db_keluar->result_array();
			}
			$db_diag_meninggal = $this->global_pelayanan_model->load_diagnosa_meninggal_riwayat_pasien($post);
			if ($db_diag_meninggal) {
				$response['data']['diag_meninggal'] = $db_diag_meninggal->result_array();
			}
			$db_dpjp = $this->global_pelayanan_model->load_dpjp($post);
			if ($db_dpjp) {
				$response['data']['dpjp'] = $db_dpjp->result_array();
			}
			$db_rwt_dpjp = $this->global_pelayanan_model->load_dpjp_history($post);
			if ($db_rwt_dpjp) {
				$response['data']['dpjp_hist'] = $db_rwt_dpjp->result_array();
			}
		}

		echo json_encode($response);
	}

	public function load_history_diagnosa_icd10_riwayat_pasien() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['kode_diagnosa'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->global_pelayanan_model->load_history_diagnosa_icd10($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}

		echo json_encode($response);
	}

	public function load_data_hist_icd9cm_riwayat_pasien() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['kode_coding'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->global_pelayanan_model->load_data_histori_coding_icd9($post);
			if ($db) {
				$response['data'] = $db;
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}

		echo json_encode($response);
	}

	public function simpan_no_telp() {
		$response = array(
			'sukses' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['norm'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else if (empty($post['no_telp'])) {
			$response['msg'] = 'Data tidak valid, silahkan melengkapi no.telp.';
		} else {
			$db = $this->global_pelayanan_model->simpan_no_telp($post);
			if ($db) {
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil disimpan/diubah';
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		}
		echo json_encode($response);
	}

	public function load_master_diagnosa_icd9() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);

		$start = 0;
		$start = intval($_GET['page']);
		$tgl_reg = isset($_GET['tgl_reg']) ? $_GET['tgl_reg'] : '';
		$kode_produk = isset($_GET['kode_produk']) ? $_GET['kode_produk'] : '';

		if ($_GET['page'] !== '1') {
			$start = intval($_GET['page']) * intval($_GET['jml']);
		}
		$data_result = $this->global_pelayanan_model->load_master_diagnosa_icd9(array(
			'kode_diagnosa' => str_replace('.', '', $_GET['kode_diagnosa']),
			'tgl_reg' => $tgl_reg,
			'kode_produk' => $kode_produk
		));
		if ($data_result) {
			$data = $data_result->result_array();
			$response['total_count'] = count($data);

			$icd9 = array_slice($data, ($start - 1), $_GET['jml']);
			foreach ($icd9 as $value) {
				$response['items'][] = array(
					"id" => $value['KODE'],
					"keterangan" => $value['KETERANGAN'],
					"text" => $value['KODE'] . ' ' . $value['KETERANGAN']
				);
			}
		} else {
			$response['items'] = array('id' => '', 'text' => 'tidak ada data yang cocok');
		}
		echo json_encode($response);
	}

	public function load_data_tindakan_icd9() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'data_transfer' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => !empty($_POST['kode_kunjungan']) ? ($_POST['kode_kunjungan']) : NULL
			);

			//part data tindakan
			$data_result = $this->global_pelayanan_model->load_data_tindakan_icd9($param);
			if ($data_result) {
				$response['data'] = $data_result->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}

			//part data tindakan transfer
			$data_result_transfer = $this->global_pelayanan_model->load_data_tindakan_icd9_transfer($param);
			if ($data_result_transfer) {
				$response['data_transfer'] = $data_result_transfer->result_array();
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_data_coding_icd9() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'verifikasi_inacbg' => false,
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;
			$data = array();
			$param = array(
				'kode_kunjungan' => !empty($_POST['kode_kunjungan']) ? ($_POST['kode_kunjungan']) : NULL
			);

			//part verifikasi inacbg
			$data_result_verifikasi_inacbg = $this->global_pelayanan_model->load_data_verifikasi_inacbg($param);
			if ($data_result_verifikasi_inacbg) {
				$response['verifikasi_inacbg'] = true;
			}

			//part diagnosa icd9
			$data_result = $this->global_pelayanan_model->load_data_coding_icd9($param);
			if ($data_result) {
				foreach ($data_result->result() as $row) {
					$exlpode_tanggal_coding = explode(' ', $row->TANGGAL_CODING);
					$data[] = array(
						//part coding diagnosa icd9
						'KODE_CODING' => !empty($row->KODE_CODING) ? ($row->KODE_CODING) : '',
						'KODE_PRODUK' => !empty($row->KODE_PRODUK) ? ($row->KODE_PRODUK) : '',
						'INSERT_DATE' => !empty($row->INSERT_DATE) ? ($row->INSERT_DATE) : '',
						'USER_INSERT' => !empty($row->USER_INSERT) ? ($row->USER_INSERT) : '',
						'LAST_UPDATE' => !empty($row->LAST_UPDATE) ? ($row->LAST_UPDATE) : '',
						'USER_UPDATE' => !empty($row->USER_UPDATE) ? ($row->USER_UPDATE) : '',
						'KODE_JENIS_TINDAKAN' => !empty($row->KODE_JENIS_TINDAKAN) ? ($row->KODE_JENIS_TINDAKAN) : '',
						'KODE_ICD9' => !empty($row->KODE_ICD9) ? ($row->KODE_ICD9) : '',
						'KETERANGAN_ICD9' => !empty($row->KETERANGAN_ICD9) ? ($row->KETERANGAN_ICD9) : '',
						'KODE_PELAYANAN' => !empty($row->KODE_PELAYANAN) ? ($row->KODE_PELAYANAN) : '',
						'NOREG' => !empty($row->NOREG) ? ($row->NOREG) : '',
						'NORM' => !empty($row->NORM) ? ($row->NORM) : '',
						'KODE_KUNJUNGAN' => !empty($row->KODE_KUNJUNGAN) ? ($row->KODE_KUNJUNGAN) : '',
						'KODE_CLOSE_SHIFT' => !empty($row->KODE_CLOSE_SHIFT) ? ($row->KODE_CLOSE_SHIFT) : '',
						'TANGGAL_CODING' => !empty($exlpode_tanggal_coding[0]) ? $exlpode_tanggal_coding[0] : '',
						'JAM_CODING' => !empty($exlpode_tanggal_coding[1]) ? $exlpode_tanggal_coding[1] : '',
						'NAMA_PRODUK' => !empty($row->NAMA_PRODUK) ? ($row->NAMA_PRODUK) : '',
						'IS_KLAIM' => $row->IS_KLAIM,
						'IS_IRM' => $row->IS_IRM,
						'STATUS_UBAH' => '0',
						//part histori coding diagnosa icd9
						'HISTORI_KODE_CODING' => !empty($row->HISTORI_KODE_CODING) ? ($row->HISTORI_KODE_CODING) : '',
						'HISTORI_KODE_PELAYANAN' => !empty($row->HISTORI_KODE_PELAYANAN) ? ($row->HISTORI_KODE_PELAYANAN) : '',
						'HISTORI_KODE_STATUS_UBAH' => !empty($row->HISTORI_KODE_STATUS_UBAH) ? ($row->HISTORI_KODE_STATUS_UBAH) : '',
						'HISTORI_KODE_ALASAN_BATAL' => !empty($row->HISTORI_KODE_ALASAN_BATAL) ? ($row->HISTORI_KODE_ALASAN_BATAL) : '',
						'HISTORI_KETERANGAN_UBAH' => !empty($row->HISTORI_KETERANGAN_UBAH) ? ($row->HISTORI_KETERANGAN_UBAH) : '',
						'HISTORI_KETERANGAN_BATAL' => !empty($row->HISTORI_KETERANGAN_BATAL) ? ($row->HISTORI_KETERANGAN_BATAL) : '',
						'HISTTORI_LAST_UPDATE' => !empty($row->HISTTORI_LAST_UPDATE) ? ($row->HISTTORI_LAST_UPDATE) : '',
						'HISTORI_USER_UPDATE' => !empty($row->HISTORI_USER_UPDATE) ? ($row->HISTORI_USER_UPDATE) : '',
						'HISTORI_KODE_JENIS_TINDAKAN' => !empty($row->HISTORI_KODE_JENIS_TINDAKAN) ? ($row->HISTORI_KODE_JENIS_TINDAKAN) : '',
						'HISTORI_KODE_ICD9' => !empty($row->HISTORI_KODE_ICD9) ? ($row->HISTORI_KODE_ICD9) : '',
						'HISTORI_KODE_PRODUK' => !empty($row->HISTORI_KODE_PRODUK) ? ($row->HISTORI_KODE_PRODUK) : '',
						'HISTORI_NAMA_PRODUK' => !empty($row->HISTORI_NAMA_PRODUK) ? ($row->HISTORI_NAMA_PRODUK) : '',
						'HISTORI_TANGGAL_SISTEM' => !empty($row->HISTORI_TANGGAL_SISTEM) ? ($row->HISTORI_TANGGAL_SISTEM) : '',
						'HISTORI_USER_SISTEM' => !empty($row->HISTORI_USER_SISTEM) ? ($row->HISTORI_USER_SISTEM) : '',
						'HISTORI_TANGGAL_CODING' => !empty($row->HISTORI_TANGGAL_CODING) ? ($row->HISTORI_TANGGAL_CODING) : '',
						'DESKRIPSI' => !empty($row->DESKRIPSI) ? ($row->DESKRIPSI) : ''
					);
				}
				$response['data'] = $data;
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function save_coding_diagnosa_icd9() {
		$response = array(
			'valid' => false,
			'is_klaim' => false,
			'verifikasi_inacbg' => false,
			'sukses' => false,
			'msg' => '',
			'report' => array()
		);

		if (!empty($_POST['input_general_norm']) && !empty($_POST['input_general_kode_kunjungan']) &&
				!empty($_POST['input_general_noreg']) && !empty($_POST['input_general_kode_kelas']) &&
				!empty($_POST['input_general_kode_poli'])) {

			$data_verif_inacbg = $this->global_pelayanan_model->load_data_verifikasi_inacbg(array('kode_kunjungan' => $_POST['input_general_kode_kunjungan']));
			if ($data_verif_inacbg) {
				$response['verifikasi_inacbg'] = true;
				$response['msg'] = 'Data tidak dapat dirubah, sudah diverifikasi INACBG';
			} else {
				$i = 0;
				$data_coding = array();
				$response['valid'] = true;
				while ($i < count($_POST['input_kode_trans_icd9']) && $response['valid'] === true) {
					$id = $_POST['input_kode_row_icd9'][$i];

					if ($_POST['input_kode_is_klaim_icd9'][$id] != '1' && !empty($_POST['input_kode_status_ubah_icd9'][$id])) {
						if (empty($_POST['input_tanggal_icd9'][$id]) || empty($_POST['input_jam_icd9'][$id]) || empty($_POST['slct_kode_jenis_tindakan_icd9'][$id])) {
							$response['msg'] = 'Data tidak valid, silahkan melengkapi Waktu & Jenis Tindakan.';
							$response['valid'] = false;
							break;
						} else if (empty($_POST['input_nama_produk_icd9'][$id]) && empty($_POST['input_kode_icd9'][$id]) && empty($_POST['input_kode_icd9'][$id])) {
							$response['msg'] = 'Data tidak valid, silahkan melengkapi Nama Tindakan / Indeks ICD9CM / Deskripsi Dokter.';
							$response['valid'] = false;
							break;
						} else {
							if (!empty($_POST['input_kode_trans_icd9'][$id])) {
								$data_icd9 = $this->global_pelayanan_model->load_data_coding_icd9(array('kode_coding' => $_POST['input_kode_trans_icd9'][$id]))->row();
								if ($data_icd9->IS_KLAIM == '1') {
									$response['is_klaim'] = true;
								}
							}
							if ($response['is_klaim'] === false) {
								$data_coding[$i] = array(
									'TMRCTIND_ID' => !empty($_POST['input_kode_trans_icd9'][$id]) ? ($_POST['input_kode_trans_icd9'][$id]) : '',
									'MST_PRODUK_MPRO_KODE' => !empty($_POST['input_kode_produk_icd9'][$id]) ? ($_POST['input_kode_produk_icd9'][$id]) : '',
									'TMRCTIND_LASTUPDATE' => 'NOW()',
									'TMRCTIND_USERUPDATE' => $this->global_user_id,
									'REF_JNS_TIND_RJTIND_KODE' => !empty($_POST['slct_kode_jenis_tindakan_icd9'][$id]) ? ($_POST['slct_kode_jenis_tindakan_icd9'][$id]) : '',
									'MST_ICD9CM_MICD9CM_KODE' => !empty($_POST['input_kode_icd9'][$id]) ? ($_POST['input_kode_icd9'][$id]) : '',
									'TRANS_PLY_PAS_TPPAS_ID' => !empty($_POST['input_kode_tindakan_icd9'][$id]) ? ($_POST['input_kode_tindakan_icd9'][$id]) : '',
									'TMRCTIND_NOREG' => !empty($_POST['input_general_noreg']) ? ($_POST['input_general_noreg']) : '',
									'TMRCTIND_NOMR' => !empty($_POST['input_general_norm']) ? ($_POST['input_general_norm']) : '',
									'TRANS_KUNJ_TKPAS_ID' => !empty($_POST['input_general_kode_kunjungan']) ? ($_POST['input_general_kode_kunjungan']) : '',
									'TR_OPCLOSE_SHIFT_TTOCKRS_ID' => NULL,
									'TMRCTIND_TGL' => $_POST['input_tanggal_icd9'][$id] . ' ' . $_POST['input_jam_icd9'][$id],
									'TMRCTIND_TIND_TAMB' => !empty($_POST['input_nama_produk_icd9'][$id]) ? ($_POST['input_nama_produk_icd9'][$id]) : '',
									'TMRCTIND_ISKLAIM' => !empty($_POST['input_kode_is_klaim_icd9'][$id]) ? ($_POST['input_kode_is_klaim_icd9'][$id]) : '0',
									'TMRCTIND_IS_INPUT_IRM' => '0',
									'HISTORI_CODING' => array()
								);

								if (!empty($_POST['input_kode_trans_icd9'][$id])) {
									if (isset($_POST['cbx_status_batal_icd9'][$id])) {
										if (!empty($_POST['slct_kode_alasan_batal_icd9'][$id])) {
											if (!empty($_POST['slct_kode_alasan_batal_icd9'][$id])) {
												$keterangan = $_POST['input_keterangan_batal_icd9'][$id];
												$kode_status_ubah = '2';
											} else {
												$response['msg'] = 'Data tidak valid (keterangan batal kosong)';
												$response['valid'] = false;
												array_push($response['report'], 'Keterangan batal kosong baris ke- ' . $i);
												break;
											}
										} else {
											$response['msg'] = 'Data tidak valid (alasan batal kosong)';
											$response['valid'] = false;
											array_push($response['report'], 'Alasan batal kosong baris ke- ' . $i);
											break;
										}
									} else {
										if (!empty($_POST['input_ket_ubah_icd9'][$id])) {
											$keterangan = $_POST['input_ket_ubah_icd9'][$id];
											$kode_status_ubah = '1';
										} else {
											$response['msg'] = 'Data tidak valid (keterangan ubah kosong)';
											$response['valid'] = false;
											array_push($response['report'], 'Keterangan ubah kosong baris ke- ' . $i);
											break;
										}
									}
									$data_coding[$i]['HISTORI_CODING'] = array(
										'TR_MR_COD_TIND_TMRCTIND_ID' => $data_icd9->KODE_CODING,
										'TUCTIND_STATUS_UBAH' => $kode_status_ubah,
										'REF_ALASAN_RALS_KODE' => !empty($_POST['slct_kode_alasan_batal_icd9'][$id]) ? ($_POST['slct_kode_alasan_batal_icd9'][$id]) : '',
										'TUCTIND_KETERANGAN' => $keterangan,
										'TUCTIND_LASTUPDATE' => $data_icd9->LAST_UPDATE,
										'TUCTIND_USERUPDATE' => $data_icd9->USER_UPDATE,
										'REF_JNS_TIND_RJTIND_KODE' => $data_icd9->KODE_JENIS_TINDAKAN,
										'MST_ICD9CM_MICD9CM_KODE' => $data_icd9->KODE_ICD9,
										'MST_PRODUK_MPRO_KODE' => $data_icd9->KODE_PRODUK,
										'TUCTIND_TIND_TAMB' => $data_icd9->NAMA_PRODUK,
										'TUCTIND_SYSDATE' => 'NOW()',
										'TUCTIND_USERSYS' => $this->global_user_id,
										'TUCTIND_TGL_TIND' => $data_icd9->TANGGAL_CODING
									);
								}
							}
						}
					}
					$i++;
				}
			}

			if ($response['valid']) {
				$data_result = $this->global_pelayanan_model->save_coding_diagnosa_icd9(array_values($data_coding));
				if ($data_result) {
					$response['msg'] = $data_result['msg'];
					$response['sukses'] = $data_result['sukses'];
					$response['report'] = $data_result['report'];
				} else {
					$response['msg'] = 'Kesalahan belum teridentifikasi, silahkan refresh halaman';
				}
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_data_histori_coding_icd9() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_coding'])) {
			$response['valid'] = true;
			$param = array(
				'kode_coding' => !empty($_POST['kode_coding']) ? ($_POST['kode_coding']) : NULL
			);
			$data_result = $this->global_pelayanan_model->load_data_histori_coding_icd9($param);
			if ($data_result) {
				$response['data'] = $data_result;
			} else {
				$response['msg'] = 'Data history perubahan belum ada';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_master_dokter_unit_instalasi() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'data_supervisi' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_unit_instalasi']) || !empty($_POST['tanggal_registrasi'])) {
			$response['valid'] = true;
			$param = array(
				'kode_unit_instalasi' => !empty($_POST['kode_unit_instalasi']) ? ($_POST['kode_unit_instalasi']) : '',
				'tanggal_registrasi' => !empty($_POST['tanggal_registrasi']) ? ($_POST['tanggal_registrasi']) : '',
				'kode_kunjungan' => !empty($_POST['kode_kunjungan']) ? ($_POST['kode_kunjungan']) : ''
			);
			$data_result = $this->global_pelayanan_model->load_general_mapping_pelaksana_dokter($param);
			if ($data_result) {
				foreach ($data_result->result() as $value) {
					$response['data'][] = $value;
					if ($value->TIPE_PEGAWAI != '3') {
						$response['data_supervisi'][] = $value;
					}
				}
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_dpjp() {
		$response = array(
			'valid' => false,
			'dpjp' => array(),
			'dpjp_dokter' => array(),
			'raber' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan']) || !empty($_POST['kode_transaksi'])) {
			$response['valid'] = true;
			$dpjp = $this->global_pelayanan_model->load_dpjp($this->input->post());
			if ($dpjp) {
				$response['dpjp'] = $dpjp->result_array();
				foreach ($dpjp->result() as $row => $value) {
					$dpjp_dokter = $this->global_pelayanan_model->loadDataDokterSupervisi(array('kode_pegawai' => $value->KODE_DOKTER));
					if ($dpjp_dokter) {
						$response['dpjp_dokter'] = $dpjp_dokter->result_array();
					}
				}
			}
			$raber = $this->global_pelayanan_model->load_dpjp_raber($this->input->post());
			if ($raber) {
				$response['raber'] = $raber->result_array();
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function save_dpjp() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'is_verif_rm' => false,
			'msg' => ''
		);
		if (!empty($_POST['dpjp']['kode_kunjungan'])) {
			$response['valid'] = true;
			$data_result = $this->global_pelayanan_model->save_dpjp($this->input->post());
			if ($data_result) {
				$response['sukses'] = $data_result['sukses'];
				$response['msg'] = $data_result['msg'];
				$response['is_input_rm'] = $data_result['is_input_rm'];
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function save_dpjp_default() {
		$response = array(
			'valid' => FALSE,
			'sukses' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$response['valid'] = TRUE;
			$save = $this->global_pelayanan_model->saveDpjpDefault($post);
			if ($save) {
				$response['sukses'] = $save['sukses'];
				$response['msg'] = $save['msg'];
			} else {
				$response['msg'] = 'Data gagal disimpan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function load_item_dpjp() {
		$response = array(
			'valid' => true,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_transaksi'])) {
			$response['valid'] = true;
			$data = $this->global_pelayanan_model->load_dpjp($this->input->post());
			if ($data) {
				$response['data'] = $data->result_array();
				foreach ($data->result() as $row => $value) {
					$response['data'][$row]['DATA_DOKTER'] = array();
					if ($value->KODE_DOKTER) {
						$supervisi = $this->global_pelayanan_model->loadDataDokterSupervisi(array('kode_pegawai' => $value->KODE_DOKTER));
						if ($supervisi) {
							$response['data'][$row]['DATA_DOKTER'] = $supervisi->result_array();
						}
					}
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_item_raber_dpjp() {
		$response = array(
			'valid' => true,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_transaksi'])) {
			$response['valid'] = true;
			$data = $this->global_pelayanan_model->load_dpjp_raber($this->input->post());
			if ($data) {
				$response['data'] = $data->result_array();
				foreach ($data->result() as $row => $value) {
					$response['data'][$row]['DATA_DOKTER'] = array();
					if ($value->KODE_PEGAWAI) {
						$response['data'][$row]['DATA_DOKTER'] = $this->global_pelayanan_model->loadDataDokterSupervisi(array('kode_pegawai' => $value->KODE_PEGAWAI))->result_array();
					}
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function batal_raber_dpjp() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		if (!empty($_POST['kode_transaksi'])) {
			$response['valid'] = true;
			$data = $this->global_pelayanan_model->batalRaberDpjp($this->input->post());
			if ($data) {
				$response['sukses'] = TRUE;
				$response['msg'] = 'Data berhasil disimpan/diubah';
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_dpjp_history() {
		$response = array(
			'valid' => false,
			'data_rwt_ubah' => array(),
			'data_rwt_ganti' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_transaksi'])) {
			$response['valid'] = true;
			$param = $_POST;

			$param['is_pengganti'] = '0';
			$data_result_ubah = $this->global_pelayanan_model->load_dpjp_history($param);
			if ($data_result_ubah) {
				$response['data_rwt_ubah'] = $data_result_ubah->result_array();
			}

			$param['is_pengganti'] = '1';
			$data_result_pengganti = $this->global_pelayanan_model->load_dpjp_history($param);
			if ($data_result_pengganti) {
				$response['data_rwt_ganti'] = $data_result_pengganti->result_array();
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_data_dokter_supervisi() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);
		$post = $this->input->get();
		$post['jml'] = isset($post['jml']) ? $post['jml'] : 30;
		$post['page'] = isset($post['page']) ? $post['page'] : 1;
		$post['is_presensi'] = isset($post['is_presensi']) ? $post['is_presensi'] : '1';

		$tgl_berlaku = !empty($post['tanggal_tindakan']) ? $post['tanggal_tindakan'] : (!empty($post['tanggal_registrasi']) ? $post['tanggal_registrasi'] : date('d-m-Y H:i:s'));
                $arrCek = $this->global_pelayanan_model->cekMapCaraBayar($tgl_berlaku, $post['kode_kunjungan'], $post['kode_unit_instalasi']);
                $arrPeg = $arrCek['arrPeg'];
                $caraBayar = $arrCek['caraBayar'];
                $arrCaraBayar = $arrCek['arrCaraBayar'];
                
		$start = 0;
		$is_presensi = IS_PRESENSI_DOKTER;
		if ($post['page'] != '1') {
			$start = (intval($post['page']) * intval($post['jml']))/ intval($post['page']);
		}
		$db = $this->global_pelayanan_model->loadDataDokterSupervisi($post);
		if ($db) {
			$response['total_count'] = $db->num_rows;
			$db = array_slice($db->result(), ($start), $post['jml']);
			foreach ($db as $value) {
				if ($is_presensi === FALSE || $post['is_presensi'] != '1') {
					$value->COLOR = '#000000';
					$value->IS_ABSEN = '1';
				}
                                if ($value->IS_ABSEN == '1') { //cek map cara bayar
                                    $value->CEK_CARA_BYR = 0;
                                    if (array_key_exists($value->KODE_PEGAWAI, $arrPeg)) { //ada di map daftar dokter cara bayar
                                        if (array_key_exists($value->KODE_PEGAWAI, $arrCaraBayar)) { //cara bayar boleh
                                            $value->COLOR = '#000000';
                                            $value->CEK_CARA_BYR = 1;
                                        } else {
                                            $value->COLOR = '#A0A0FF';
                                            $value->MSG = 'Dokter tidak diperbolehkan melayani pasien ' . $caraBayar . '.';
                                        }
                                    } else {
                                        $value->MSG = '';
                                        $value->COLOR = '#000000';
                                        $value->CEK_CARA_BYR = 1;
                                    }
                                } else {
                                    $value->COLOR = '#FF0000';
                                    $value->MSG = 'Dokter belum melakukan presensi.';
                                }
                                
				$response['items'][] = array(
					"id" => $value->KODE_PEGAWAI,
					"text" => $value->NAMA_PEGAWAI_LENGKAP,
					"nama_pegawai" => $value->NAMA_PEGAWAI,
					"is_sip" => $value->IS_SIP,
					"is_aktif_sip" => $value->IS_AKTIF_SIP,
					"kode_unit_dokter" => !empty($value->KODE_UNIT_DOKTER) ? $value->KODE_UNIT_DOKTER : '',
					"is_absen" => intval($value->IS_ABSEN),
					"color" => $value->COLOR,
					"msg" => !empty($value->MSG) ? $value->MSG : '',
					"cek_carabyr" => $value->CEK_CARA_BYR,
					"kode_smf" => $value->KODE_SMF
				);
			}
		}
		echo json_encode($response);
	}

	public function load_item_dokter_supervisi() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_pegawai'])) {
			$response['valid'] = true;
			$data_result = $this->global_pelayanan_model->loadDataDokterSupervisi($this->input->post());
			if ($data_result) {
				$response['data'] = $data_result->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_mst_produk() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);
		$start = 0;
		$start = intval($_GET['page']);
		if ($_GET['page'] !== '1') {
			$start = intval($_GET['page']) * intval($_GET['jml']);
		}

		if ($_GET['is_all'] === 'true') {
			$_GET['is_all'] = '1';
		} else {
			$_GET['is_all'] = '0';
		}

		$data_result = $this->global_pelayanan_model->load_general_produk_tindakan_pelayanan($this->input->get());
		if ($data_result) {
			$response['total_count'] = count($data_result);
			$produk = array_slice($data_result, ($start - 1), $_GET['jml']);
			foreach ($produk as $value) {

				# n_n
				# 10/01/2025
				# Add format list data tindakan produk 
				if(FORMAT_DROPDOWN_LIST_NAMA_PRODUK == 'nama'){
					$namaProduk = $value['NAMA_PRODUK'];
				}else if(FORMAT_DROPDOWN_LIST_NAMA_PRODUK == 'nama_kode'){
					$namaProduk = $value['NAMA_PRODUK']." ~ ".$value['KODE_PRODUK'];
				}else if(FORMAT_DROPDOWN_LIST_NAMA_PRODUK == 'kode_nama'){
					$namaProduk = $value['KODE_PRODUK']." | ".$value['NAMA_PRODUK'];
				}else{
					$namaProduk = $value['NAMA_PRODUK'];
				}
				# n_n

				$response['items'][] = array(
					"id" => $value['KODE_PRODUK'],
					"text" => $namaProduk,
					"kode_idi_default" => !empty($value['KODE_IDI_DEFAULT']) ? $value['KODE_IDI_DEFAULT'] : '',
					"nama_idi_default" => !empty($value['NAMA_IDI_DEFAULT']) ? $value['NAMA_IDI_DEFAULT'] : ''
				);
			}
		} else {
			$response['items'] = array('id' => '', 'text' => 'tidak ada data yang cocok');
		}
		echo json_encode($response);
	}

	public function load_item_mst_produk() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);

		if ($_POST['is_all'] === 'true') {
			$_POST['is_all'] = '1';
		} else {
			$_POST['is_all'] = '0';
		}

		if (!empty($_POST['kode_icd9'])) {
			$data_result = $this->global_pelayanan_model->load_general_produk_tindakan_pelayanan($this->input->post());
			if ($data_result) {
				$response['data'] = $data_result;
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, kode icd9 belum diinputkan';
		}
		echo json_encode($response);
	}

	public function load_general_produk_tindakan_pelayanan() {
		$response = array(
			'valid' => false,
			'data' => '<option value="">...</option>',
			'msg' => '',
			'kode_produk' => ''
		);
		if (!empty($_POST['kode_unit_instalasi'])) {
			$response['valid'] = true;
			$param = array(
				'kode_unit_instalasi' => !empty($_POST['kode_unit_instalasi']) ? ($_POST['kode_unit_instalasi']) : '',
				'kode_icd9' => !empty($_POST['kode_icd9']) ? ($_POST['kode_icd9']) : '',
				'tanggal_tindakan' => !empty($_POST['tanggal_tindakan']) ? ($_POST['tanggal_tindakan']) : '',
				'is_all' => !empty($_POST['is_all']) ? ($_POST['is_all']) : '0'
			);
			$data_result = $this->global_pelayanan_model->load_general_produk_tindakan_pelayanan($param);
			if ($data_result) {
				$count_data_result = count($data_result);
				foreach ($data_result as $row) {
					if ($count_data_result === 1) {
						$response['kode_produk'] = $row['KODE_PRODUK'];
					}
					$response['data'] .= '<option value="' . $row['KODE_PRODUK'] . '">' . $row['NAMA_PRODUK'] . '</option>';
				}
			} else {
				$response['msg'] = 'Data produk tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_general_mapping_by_produk() {
		$response = array(
			'valid' => false,
			'icd9' => array(),
			'produk' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_produk'])) {
			$data_ply = $this->global_pelayanan_model->load_general_exsist_general(array('kode_kunjungan' => $_POST['kode_kunjungan'], 'kode_produk' => $_POST['kode_produk'], 'tanggal_tindakan' => $_POST['tanggal_tindakan']));
			if ($data_ply === FALSE) {
				$response['valid'] = true;
				$data_icd9 = $this->global_pelayanan_model->load_data_map_produk_icd9(array('kode_produk' => $_POST['kode_produk']));
				if ($data_icd9) {
					$response['icd9'] = $data_icd9->result_array();
				}
				$data_produk = $this->global_pelayanan_model->load_general_mapping_by_produk(array('kode_produk' => $_POST['kode_produk']));
				if ($data_produk) {
					$response['produk'] = $data_produk;
				}
			} else {
				$response['msg'] = 'Sudah ada tindakan medis dengan tanggal dan jam yang sama';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_ref_formasi() {
		$response = array(
			'valid' => false,
			'divisi' => array(),
			'jns_spv' => array(),
			'produk' => array(),
			'formasi' => array(),
			'residen' => array(),
			'msg' => ''
		);

		if (!empty($_POST['kode_produk']) AND !empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;

			$data_divisi = $this->global_pelayanan_model->loadTransDivisiPasien(array('kode_kunjungan' => $_POST['kode_kunjungan']));
			if ($data_divisi) {
				$response['divisi'] = $data_divisi->result_array();
			}

			$data_jns_spv = $this->global_pelayanan_model->loadRefJenisSupervisi(array('kode_produk' => $_POST['kode_produk'], 'kode_unit_instalasi' => $_POST['kode_unit_instalasi']));
			if ($data_jns_spv) {
				$response['jns_spv'] = $data_jns_spv->result_array();
			}

			if(!empty($_POST['kode_produk'])) {
				// tindakan dari mst_produk
				$data_produk = $this->global_pelayanan_model->load_general_mapping_by_produk(array('kode_produk' => $_POST['kode_produk']));
				if ($data_produk) {
					$response['produk'] = $data_produk;
					$kode_formasi = !empty($data_produk->KODE_MAP_FORMASI) ? $data_produk->KODE_MAP_FORMASI : '';
					$data_formasi = $this->global_pelayanan_model->load_general_mapping_formasi(array('kode_formasi' => $kode_formasi, 'is_pelayanan' => '1'));
					if ($data_formasi) {
						$response['formasi'] = $data_formasi->result_array();
					}
				}
			} else {
				// tindakan manual (free text) tidak memilih dari mst_produk
				$data_formasi = $this->global_pelayanan_model->load_general_mapping_formasi(array('is_pelayanan' => '1'));
				if ($data_formasi) {
					$response['formasi'] = $data_formasi->result_array();
				}
			}

			if (!empty($_POST['kode_dokter_residen'])) {
				$data_residen = $this->global_pelayanan_model->loadMstPegResiden(array('kode_pegawai' => $_POST['kode_dokter_residen']));
				if ($data_residen) {
					$response['residen'] = $data_residen->result_array();
				}
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_general_mapping_pelaksana_tindakan() {
		$response = array(
			'data_dokter' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$is_presensi = IS_PRESENSI_DOKTER;
		if (empty($post['kode_formasi'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->global_pelayanan_model->load_general_mapping_pelaksana_dokter($post);
			if ($db) {
				foreach ($db->result() as $value) {
					if ($is_presensi === FALSE && $value->CEK_CARA_BYR === 1) { //tidak cek absen
						$value->COLOR = '#000000';
						$value->IS_ABSEN = '1';
					}
					$response['data_dokter'][] = $value;
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function load_general_back_date_pelayanan() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan']) && !empty($_POST['tanggal_tindakan'])) {
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => !empty($_POST['kode_kunjungan']) ? ($_POST['kode_kunjungan']) : NULL,
				'tanggal_tindakan' => !empty($_POST['tanggal_tindakan']) ? ($_POST['tanggal_tindakan']) : NULL
			);
			$data_result = $this->global_pelayanan_model->load_general_back_date_pelayanan($param);
			if ($data_result) {
				$response['data'] = $data_result;
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_input_tindakan() {
		$response = array(
			'valid' => false,
			'data_divisi' => array(),
			'data_kunjungan' => array(),
			'data_bulan' => array(),
			'kode_bulan' => '',
			'kode_tahun' => '',
			'total_tarif' => 0,
			'tarif' => 0,
			'page' => array(
				'no' => '1',
				'jumlah' => '1'
			),
			'data' => array(),
			'data_tindakan' => '',
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;

			$data_divisi = $this->global_pelayanan_model->loadTransDivisiPasien(array('kode_kunjungan' => $_POST['kode_kunjungan']));
			if ($data_divisi) {
				$response['data_divisi'] = $data_divisi->result_array();
			}

			$data_result_kunjungan = $this->global_pelayanan_model->load_general_data_kunjungan_utama(array('kode_kunjungan' => $_POST['kode_kunjungan']));
			if ($data_result_kunjungan) {
				$data_result_kunjungan->KODE_MAP_TANGGAL_BAYAR = !empty($data_result_kunjungan->KODE_MAP_TANGGAL_BAYAR) ? ($data_result_kunjungan->KODE_MAP_TANGGAL_BAYAR) : '';
				$data_result_kunjungan->TANGGAL_REG_KELUAR = !empty($data_result_kunjungan->TANGGAL_REG_KELUAR) ? ($data_result_kunjungan->TANGGAL_REG_KELUAR) : '';
				$response['data_kunjungan'] = $data_result_kunjungan;
			}

			$data_result_bulan = $this->global_pelayanan_model->list_month_between(array('tgl_reg' => $_POST['tgl_reg'], 'kode_kunjungan' => $_POST['kode_kunjungan']));
			if ($data_result_bulan) {
				$response['data_bulan'] = $data_result_bulan->result_array();
				$last_month = end($response['data_bulan']);
				$response['kode_bulan'] = !empty($_POST['kode_bulan']) ? $_POST['kode_bulan'] : $last_month['KODE_BULAN'];
				$response['kode_tahun'] = !empty($_POST['kode_tahun']) ? $_POST['kode_tahun'] : $last_month['TAHUN'];
			}

			$data_result_total_tarif = $this->global_pelayanan_model->load_general_sum_tindakan(array('kode_kunjungan' => $_POST['kode_kunjungan']));
			if ($data_result_total_tarif) {
				$response['total_tarif'] = $data_result_total_tarif->TPPAS_HARGA;
			}

			$data_result_tarif = $this->global_pelayanan_model->load_general_sum_tindakan(array('kode_kunjungan' => $_POST['kode_kunjungan'], 'kode_bulan' => $response['kode_bulan'], 'kode_tahun' => $response['kode_tahun']));
			$jml_page = 1;
			if ($data_result_tarif) {
				$response['tarif'] = $data_result_tarif->TPPAS_HARGA;
				$mod_jumlah_page = $data_result_tarif->JUMLAH / $_POST['jumlah_per_page'];
				$jml_page = !empty($mod_jumlah_page) ? (intval($data_result_tarif->JUMLAH / $_POST['jumlah_per_page']) + 1) : (intval($data_result_tarif->JUMLAH / $_POST['jumlah_per_page']));
			}
			$response['page']['jumlah'] = $jml_page;
			$response['page']['no'] = !empty($_POST['no_page']) ? $_POST['no_page'] : $jml_page;

			$data_result = $this->global_pelayanan_model->load_general_input_tindakan(array(
				'kode_kunjungan' => $_POST['kode_kunjungan'],
				'kode_bulan' => $response['kode_bulan'],
				'kode_tahun' => $response['kode_tahun'],
				'no_page' => $response['page']['no'],
				'jml_per_page' => $_POST['jumlah_per_page'],
			));
			if ($data_result) {
				foreach ($data_result as $key => $value) {
					$data_result[$key]['DATA_POSISI'] = array();
					$data_result[$key]['DATA_PELAKSANA_JASA'] = array();
					$data_result[$key]['DATA_PELAKSANA_NON_JASA'] = array();
					$data_result[$key]['DATA_LOGBOOK_JASA'] = array();
					$data_result[$key]['DATA_LOGBOOK_NON_JASA'] = array();
					if ($value['IS_MANUAL'] == '0') {
						$data_result_pelaksana_jasa = $this->global_pelayanan_model->load_general_pelaksana_jasa(array('kode_pelayanan' => $value['KODE_PELAYANAN']));
						$data_result[$key]['DATA_PELAKSANA_JASA'] = $data_result_pelaksana_jasa;
					}
				}
				$response['data'] = $data_result;
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_general_input_tindakan() {
		$response = array(
			'valid' => false,
			'data_divisi' => array(),
			'data_kunjungan' => array(),
			'data_bulan' => array(),
			'kode_bulan' => '',
			'kode_tahun' => '',
			'total_tarif' => 0,
			'tarif' => 0,
			'page' => array(
				'no' => '1',
				'jumlah' => '1'
			),
			'data' => array(),
			'data_tindakan' => '',
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;

			$data_divisi = $this->global_pelayanan_model->loadTransDivisiPasien(array('kode_kunjungan' => $_POST['kode_kunjungan']));
			if ($data_divisi) {
				$response['data_divisi'] = $data_divisi->result_array();
			}

			$data_result_kunjungan = $this->global_pelayanan_model->load_general_data_kunjungan_utama(array('kode_kunjungan' => $_POST['kode_kunjungan']));
			if ($data_result_kunjungan) {
				$data_result_kunjungan->KODE_MAP_TANGGAL_BAYAR = !empty($data_result_kunjungan->KODE_MAP_TANGGAL_BAYAR) ? ($data_result_kunjungan->KODE_MAP_TANGGAL_BAYAR) : '';
				$data_result_kunjungan->TANGGAL_REG_KELUAR = !empty($data_result_kunjungan->TANGGAL_REG_KELUAR) ? ($data_result_kunjungan->TANGGAL_REG_KELUAR) : '';
				$response['data_kunjungan'] = $data_result_kunjungan;
			}

			$data_result_bulan = $this->global_pelayanan_model->list_month_between(array('tgl_reg' => $_POST['tgl_reg'], 'kode_kunjungan' => $_POST['kode_kunjungan']));
			if ($data_result_bulan) {
				$response['data_bulan'] = $data_result_bulan->result_array();
				$last_month = end($response['data_bulan']);
				$response['kode_bulan'] = !empty($_POST['kode_bulan']) ? $_POST['kode_bulan'] : $last_month['KODE_BULAN'];
				$response['kode_tahun'] = !empty($_POST['kode_tahun']) ? $_POST['kode_tahun'] : $last_month['TAHUN'];
			}

			$data_result_total_tarif = $this->global_pelayanan_model->load_general_sum_tindakan(array('kode_kunjungan' => $_POST['kode_kunjungan']));
			if ($data_result_total_tarif) {
				$response['total_tarif'] = $data_result_total_tarif->TPPAS_HARGA;
			}

			$data_result_tarif = $this->global_pelayanan_model->load_general_sum_tindakan(array('kode_kunjungan' => $_POST['kode_kunjungan'], 'kode_bulan' => $response['kode_bulan'], 'kode_tahun' => $response['kode_tahun']));
			$jml_page = 1;
			if ($data_result_tarif) {
				$response['tarif'] = $data_result_tarif->TPPAS_HARGA;
				$mod_jumlah_page = $data_result_tarif->JUMLAH / $_POST['jumlah_per_page'];
				$jml_page = !empty($mod_jumlah_page) ? (intval($data_result_tarif->JUMLAH / $_POST['jumlah_per_page']) + 1) : (intval($data_result_tarif->JUMLAH / $_POST['jumlah_per_page']));
			}
			$response['page']['jumlah'] = $jml_page;
			$response['page']['no'] = !empty($_POST['no_page']) ? $_POST['no_page'] : $jml_page;

			$data_result = $this->global_pelayanan_model->load_general_input_tindakan(array(
				'kode_kunjungan' => $_POST['kode_kunjungan'],
				'kode_bulan' => $response['kode_bulan'],
				'kode_tahun' => $response['kode_tahun'],
				'no_page' => $response['page']['no'],
				'jml_per_page' => $_POST['jumlah_per_page'],
			));
			if ($data_result) {
				foreach ($data_result as $key => $value) {
					$data_result[$key]['DATA_POSISI'] = array();
					$data_result[$key]['DATA_PELAKSANA_JASA'] = array();
					$data_result[$key]['DATA_PELAKSANA_NON_JASA'] = array();
					$data_result[$key]['DATA_LOGBOOK_JASA'] = array();
					$data_result[$key]['DATA_LOGBOOK_NON_JASA'] = array();
					if ($value['IS_MANUAL'] == '0') {
						$data_result_pelaksana_jasa = $this->global_pelayanan_model->load_general_pelaksana_jasa(array('kode_pelayanan' => $value['KODE_PELAYANAN']));
						$data_result[$key]['DATA_PELAKSANA_JASA'] = $data_result_pelaksana_jasa;
					}
				}
				$response['data'] = $data_result;
				$response['data_tindakan'] = $this->load->view('view_tab_general_render', $response, TRUE);
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_general_exsist_general() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'is_exsist' => false,
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan']) && !empty($_POST['kode_produk']) && !empty($_POST['tanggal_tindakan'])) {
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => $_POST['kode_kunjungan'],
				'kode_produk' => $_POST['kode_produk'],
				'tanggal_tindakan' => $_POST['tanggal_tindakan']
			);
			$data_result = $this->global_pelayanan_model->load_general_exsist_general($param);
			if ($data_result) {
				$response['data'] = $data_result->result_array();
				$response['msg'] = 'Sudah ada tindakan medis dengan tanggal dan jam yang sama';
				$response['is_exsist'] = true;
			}
		} else {
			//$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function save_general_tindakan() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => array(),
			'report' => array(),
			'msg_logbook' => array()
		);

		$kode_kelas = $_POST['input_general_kode_kelas'];
		$tanggal_server = date('d-m-Y');
		$kode_kunjungan = $_POST['input_general_kode_kunjungan'];
		$kode_trans_ruang = $_POST['input_general_kode_ruang_rawat'];
		$kode_status_backdate = intval($_POST['input_general_kode_map_backdate']);

		if (!empty($kode_kunjungan) && !empty($kode_kelas)) {
			$kunjungan = $this->global_pelayanan_model->load_general_data_kunjungan_utama(array('kode_kunjungan' => $kode_kunjungan));

			if ($kunjungan) {
				$response['valid'] = TRUE;
				if ($kunjungan->KODE_PELAYANAN == JNS_PLY_INAP && empty($kunjungan->IS_DPJP)) {
					$response['valid'] = FALSE;
					array_push($response['msg'], 'Data tidak valid, silahkan melengkapi dokter DPJP terlebih dahulu.');
				}
				if ($response['valid']) {
					$param = array(
						'data_kunjungan' => array(
							'kode_kunjungan' => $kode_kunjungan,
							'noreg' => $_POST['input_general_noreg'],
						),
						'data_tindakan' => array(),
						'data_logbook' => array(),
						'hapus_jasa' => !empty($_POST['hapus_jasa']) ? $_POST['hapus_jasa'] : array(),
						'hapus_non_jasa' => !empty($_POST['hapus_non_jasa']) ? $_POST['hapus_non_jasa'] : array()
					);

					$count_data = count($_POST['input_kode_trans_pelayanan_general_tindakan']);
					for ($i = 0; $i < $count_data; $i++) {
						$id = $_POST['input_kode_row_general_tindakan'][$i];
						$kode_status_ubah = $_POST['input_kode_status_ubah_general_tindakan'][$id];
						$is_edit_supervisi = '0';

						if (!empty($kode_status_ubah)) {
							$tarif = $_POST['input_tarif_general_tindakan'][$id];
							$is_cito = isset($_POST['cbx_cito_general_tindakan'][$id]) ? '1' : '0';
							$kode_unit = $_POST['input_kode_tempat_tindakan_general_tindakan'][$id];
							$tgl_tindakan = $_POST['input_tanggal_general_tindakan'][$id];
							$jam_tindakan = $_POST['input_jam_general_tindakan'][$id] . date(':s');
							$is_autocharge = $_POST['input_kode_auto_charge_tindakan'][$id];
							$status_visite = '';
							$kode_trans_pelayanan = $_POST['input_kode_trans_pelayanan_general_tindakan'][$i];

							$tgl_reg = DateTime::createFromFormat('d-m-Y', $kunjungan->TANGGAL_REGISTRASI);
							$tgl_min = DateTime::createFromFormat('d-m-Y H:i:s', $_POST['input_tanggal_min_backdate_general_tindakan'][$id]);
							$tgl_max = DateTime::createFromFormat('d-m-Y H:i:s', $_POST['input_tanggal_max_backdate_general_tindakan'][$id]);
							$tgl_bayar = !empty($kunjungan->KODE_MAP_TANGGAL_BAYAR) ? DateTime::createFromFormat('d-m-Y H:i:s', $kunjungan->KODE_MAP_TANGGAL_BAYAR) : '';
							$tgl_tindakan_lkp = DateTime::createFromFormat('d-m-Y H:i:s', $tgl_tindakan . ' ' . $jam_tindakan);

							if (empty($tarif)) {
								$response['valid'] = FALSE;
								array_push($response['msg'], 'Data tidak valid, silahkan melengkapi tarif');
							} else if (empty($kode_unit)) {
								$response['valid'] = FALSE;
								array_push($response['msg'], 'Data tidak valid, silahkan melengkapi unit');
							} else if (empty($kode_trans_ruang) && $kunjungan->KODE_PELAYANAN_UTAMA == JNS_PLY_INAP) {
								$response['valid'] = FALSE;
								array_push($response['msg'], 'Data tidak valid, ruang rawat kosong');
							} else if ($kunjungan->KODE_PELAYANAN == JNS_PLY_JALAN && $tgl_tindakan_lkp->format('Ymd') != $tgl_reg->format('Ymd')) {
								$response['valid'] = FALSE;
								array_push($response['msg'], 'Data tidak valid, tanggal tindakan harus sesuai tanggal resgistrasi');
							} else if (empty($kode_trans_pelayanan) && $kunjungan->KODE_MAP_STATUS_KUNJ_BAYAR == '1' && $tgl_tindakan_lkp->format('YmdHi') <= $tgl_bayar->format('YmdHi')) {
								$response['valid'] = FALSE;
								array_push($response['msg'], 'Data tidak valid, tanggal tindakan harus lebih besar dari tanggal bayar :' . $kunjungan->KODE_MAP_TANGGAL_BAYAR);
							} else if (empty($kode_trans_pelayanan) && empty($kunjungan->IS_REG_MODIF) && !empty($kunjungan->KODE_STATUS_STOP_HR)) {
								$response['valid'] = FALSE;
								array_push($response['msg'], 'Pasien sudah dilakukan stop hari rawat (Hanya dapat merubah dokter supervisi)');
							} else if (empty($kode_trans_pelayanan) && empty($kunjungan->IS_REG_MODIF) && !empty($kunjungan->IS_VERIF_INACBG) && $kunjungan->KODE_PELAYANAN_UTAMA == JNS_PLY_JALAN) {
								$response['valid'] = FALSE;
								array_push($response['msg'], 'Pasien sudah dilakukan verifikasi INACBG (Hanya dapat merubah dokter supervisi)');
							} else if (empty($kode_trans_pelayanan) && empty($kunjungan->IS_REG_MODIF) && $kunjungan->KODE_MAP_STATUS_KUNJ_BAYAR == '1' && $kunjungan->KODE_MAP_STATUS_BAYAR == '1') {
								$response['valid'] = FALSE;
								array_push($response['msg'], 'Pasien sudah melakukan ' . $kunjungan->NAMA_MAP_STATUS_KUNJ_BAYAR . ' pada tanggal : ' . $kunjungan->KODE_MAP_TANGGAL_BAYAR . ' (Hanya dapat merubah dokter supervisi)');
							} else if (!empty($kode_trans_pelayanan) && $kunjungan->KODE_MAP_STATUS_KUNJ_BAYAR == '1' && $is_autocharge != '1' && $tgl_tindakan_lkp->format('YmdHi') <= $tgl_bayar->format('YmdHi')) {
								$is_edit_supervisi = '1';
								array_push($response['msg'], 'Pasien sudah melakukan ' . $kunjungan->NAMA_MAP_STATUS_KUNJ_BAYAR . ' pada tanggal : ' . $kunjungan->KODE_MAP_TANGGAL_BAYAR . ' (Hanya dapat merubah dokter supervisi)');
							}

							if ($response['valid']) {
//								$data_visite = $this->global_pelayanan_model->setJamPelayanan(array(
//									'kode_kunjungan' => $_POST['input_general_kode_kunjungan'],
//									'tgl_tindakan' => $tgl_tindakan . ' ' . $jam_tindakan,
//									'kode_produk' => $_POST['slct_kode_produk_general_tindakan'][$id],
//									'is_cito' => $is_cito
//								));
//								if ($data_visite) {
//									$visite = $data_visite->row();
//									$status_visite = $visite->KODE_JENIS_KOMPONEN;
//								}
								$param['data_tindakan'][$id] = array(
									'DATA_PELAYANAN' => array(
										'TPPAS_ID' => $_POST['input_kode_trans_pelayanan_general_tindakan'][$i],
										'TRANS_KUNJ_PASIEN_TKPAS_ID' => $_POST['input_general_kode_kunjungan'],
										'TPPAS_NOREG' => $_POST['input_general_noreg'],
										'TPPAS_NOMR' => $_POST['input_general_norm'],
										'MST_PRODUK_MPRO_KODE' => $_POST['slct_kode_produk_general_tindakan'][$id],
										'TPPAS_QTY' => '1',
										'TPPAS_TGL_PLY' => $tgl_tindakan . ' ' . $jam_tindakan,
										'TPPAS_IS_CITO' => $is_cito,
										'TPPAS_HARGA' => str_replace(',', '', $_POST['input_tarif_general_tindakan'][$id]),
										'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['input_kode_tempat_tindakan_general_tindakan'][$id],
										'TRANS_RUANG_RAWAT_TRRWT_ID' => $_POST['input_kode_ruang_rawat_general_tindakan'][$id],
										'TPPAS_STATUS_BATAL' => !empty($_POST['slct_kode_status_batal_general_tindakan'][$id]) ? ($_POST['slct_kode_status_batal_general_tindakan'][$id]) : '0',
										'REF_ALASAN_RALS_KODE' => isset($_POST['slct_kode_alasan_batal_general_tindakan'][$id]) ? ($_POST['slct_kode_alasan_batal_general_tindakan'][$id]) : '',
										'TPPAS_KET_BATAL' => isset($_POST['input_keterangan_batal_general_tindakan'][$id]) ? ($_POST['input_keterangan_batal_general_tindakan'][$id]) : '',
										'TPPAS_LASTUPDATE' => 'NOW()',
										'TPPAS_USERUPDATE' => $this->session->userdata('userid'),
										'TPPAS_INSERTDATE' => 'NOW()',
										'TPPAS_USERINSERT' => $this->session->userdata('userid'),
										'TPPAS_BATALDATE' => 'NOW()',
										'TPPAS_USERBATAL' => $this->session->userdata('userid'),
										'TPPAS_IS_AUTOCHARGE' => '0',
										'TPPAS_KETERANGAN' => $_POST['input_keterangan_kso_general_tindakan'][$id],
										'MPRO_INPUT_MANUAL' => !empty($_POST['input_manual_general_tindakan'][$id]) ? ($_POST['input_manual_general_tindakan'][$id]) : '0',
										'MST_ICD9CM_MICD9CM_KODE' => isset($_POST['input_kode_diagnosa_ic9cm_general_tindakan'][$id]) ? ($_POST['input_kode_diagnosa_ic9cm_general_tindakan'][$id]) : '',
										'MST_ICD9CM_MICD9CM_KODE' => isset($_POST['input_kode_diagnosa_ic9cm_general_tindakan'][$id]) ? ($_POST['input_kode_diagnosa_ic9cm_general_tindakan'][$id]) : '',
										'MST_TIND_IDI_MTIDI_KODE' => isset($_POST['input_kode_idi'][$id]) ? ($_POST['input_kode_idi'][$id]) : '',
										'IS_EDIT_SUPERVISI' => $is_edit_supervisi,
										'IS_AUTO_CHARGE' => $is_autocharge,
										'TPPAS_STATUS_PELAYANAN' => $status_visite,
									),
									'DATA_UBAH_JAMINAN' => array(
										'THUTJ_ID' => $_POST['input_kode_trans_obat_general_tindakan'][$id],
										'TRANS_PLYPAS_TPPAS_ID' => $_POST['input_kode_trans_pelayanan_general_tindakan'][$i],
										'THUTJ_TGL' => $tgl_tindakan . ' ' . $jam_tindakan,
										'REF_ALASAN_RALS_KODE' => isset($_POST['slct_kode_alasan_batal_general_tindakan'][$id]) ? ($_POST['slct_kode_alasan_batal_general_tindakan'][$id]) : '',
										'THUTJ_NAMA_PIC' => $this->session->userdata('userid'),
										'THUTJ_ISAKTIF' => '1',
										'THUTJ_LASTUPDATE' => 'NOW()',
										'THUTJ_USERUPDATE' => $this->session->userdata('userid'),
										'THUTJ_KET_BATAL' => isset($_POST['input_keterangan_batal_general_tindakan'][$id]) ? ($_POST['input_keterangan_batal_general_tindakan'][$id]) : '',
									),
									'DATA_DETAIL_UBAH_JAMINAN' => array(
										'TR_HIST_UB_TG_JMN_THUTJ_ID' => $_POST['input_kode_trans_obat_general_tindakan'][$id],
										'TRANS_PLYNN_PASIEN_TPPAS_ID' => $_POST['input_kode_trans_pelayanan_general_tindakan'][$i],
										'DTHUTJ_NOREG' => $_POST['input_general_noreg'],
										'DTHUTJ_NOMR' => $_POST['input_general_norm'],
										'TRANS_CR_BYR_TCBYR_ID' => $kunjungan->KODE_TRANS_CARA_BAYAR_UTAMA,
										'MST_PROD_MPRO_KODE' => $_POST['slct_kode_produk_general_tindakan'][$id],
										'DTHUTJ_TGH_JSRS' => str_replace(',', '', $_POST['input_tarif_obat_js_rs_general_tindakan'][$id]),
										'DTHUTJ_TGH_JSBHP' => str_replace(',', '', $_POST['input_tarif_obat_js_bhp_general_tindakan'][$id]),
										'DTHUTJ_TGH_JSALAT' => str_replace(',', '', $_POST['input_tarif_obat_js_alat_general_tindakan'][$id]),
										'DTHUTJ_TGH_JPOPERATOR' => str_replace(',', '', $_POST['input_tarif_obat_jp_op_general_tindakan'][$id]),
										'DTHUTJ_TGH_JPANESTHESI' => str_replace(',', '', $_POST['input_tarif_obat_jp_anestesi_general_tindakan'][$id]),
										'DTHUTJ_TGH_JPPARAMEDIK' => str_replace(',', '', $_POST['input_tarif_obat_jp_paramedis_general_tindakan'][$id]),
										'DTHUTJ_LASTUPDATE' => 'NOW()',
										'DTHUTJ_USERUPDATE' => $this->session->userdata('userid'),
										'DTHUTJ_IS_INPUT_UBAH_JMN' => '1',
										'DTHUTJ_URUTAN' => '1',
										'DTHUTJ_ITEM_NUM' => '1',
									),
									'DATA_PELAKSANA_JASA' => array(
									),
									'DATA_PELAKSANA_RESIDEN' => array(
									)
								);

								$count_data_pelaksana = count($_POST['input_kode_trans_pelaksana_jasa_general_tindakan'][$id]);

								$no_urut_dokter = 1;
								for ($j = 0; $j < $count_data_pelaksana; $j++) {
									$is_required = $_POST['input_required_pelaksana'][$id];
									$kode_trans_ply = $_POST['input_kode_trans_pelaksana_jasa_general_tindakan'][$id][$j];
									$kode_dokter_ply = $_POST['input_kode_dokter_general_tindakan'][$id][$j];
									$nama_dokter = !empty($_POST['input_info_dokter_general_tindakan'][$id][$j]) ? explode('/', $_POST['input_info_dokter_general_tindakan'][$id][$j]) : array();

									if (!empty($is_required)) {
										if (empty($kode_dokter_ply)) {
											$response['valid'] = false;
											array_push($response['msg'], 'Data tidak valid, silahkan melengkapi pelaksana');
										} else if (empty($kode_trans_ply) && empty($kunjungan->IS_REG_MODIF) && empty($is_autocharge)) {
											if (!empty($kunjungan->KODE_STATUS_STOP_HR)) {
												$response['valid'] = false;
												array_push($response['msg'], 'Pasien sudah dilakukan stop hari rawat (Hanya dapat merubah dokter supervisi)');
											} else if ($kunjungan->KODE_PELAYANAN_UTAMA == JNS_PLY_JALAN && !empty($kunjungan->IS_VERIF_INACBG)) {
												$response['valid'] = false;
												array_push($response['msg'], 'Pasien sudah dilakukan verifikasi INACBG (Hanya dapat merubah dokter supervisi)');
											} else if ($kunjungan->KODE_MAP_STATUS_KUNJ_BAYAR == '1' && $tgl_tindakan_lkp->format('YmdHi') <= $tgl_bayar->format('YmdHi')) {
												$response['valid'] = false;
												array_push($response['msg'], 'Data tidak valid, tanggal tindakan harus lebih besar dari tanggal bayar :' . $kunjungan->KODE_MAP_TANGGAL_BAYAR);
											} else if ($kunjungan->KODE_MAP_STATUS_KUNJ_BAYAR == '1' && $kunjungan->KODE_MAP_STATUS_BAYAR == '1') {
												$response['valid'] = false;
												array_push($response['msg'], 'Pasien sudah melakukan ' . $kunjungan->NAMA_MAP_STATUS_KUNJ_BAYAR . ' pada tanggal : ' . $kunjungan->KODE_MAP_TANGGAL_BAYAR . ' (Hanya dapat merubah dokter supervisi)');
											}
										}

										if ($response['valid']) {
											$nama_dokter_pelaksana = !empty($nama_dokter[1])?$nama_dokter[1]:'';
											$param['data_tindakan'][$id]['DATA_PELAKSANA_JASA'][] = array(
												'TPPLY_ID' => $_POST['input_kode_trans_pelaksana_jasa_general_tindakan'][$id][$j],
												'TPPLY_ISPERSEN' => !empty($_POST['input_persen_general_tindakan'][$id][$j]) ? '1' : '0',
												'TPPLY_DISKON' => str_replace(',', '', $_POST['input_diskon_general_tindakan'][$id][$j]),
												'TPPLY_LASTUPDATE' => 'NOW()',
												'TPPLY_USERUPDATE' => $this->session->userdata('userid'),
												'REF_FRM_TND_RFTIND_KD' => $_POST['input_kode_posisi_general_tindakan'][$id][$j],
												'TRN_PLYNN_PSN_TPPAS_ID' => $_POST['input_kode_trans_pelayanan_general_tindakan'][$i],
												'MST_PEG_MPG_KODE' => $_POST['input_kode_dokter_general_tindakan'][$id][$j],
												'MST_PEG_RES_MPRES_KODE' => $_POST['input_kode_dokter_residen_general_tindakan'][$id][$j],
												//'TPPLY_NAMA' => $_POST['input_nama_dokter_residen_general_tindakan'][$id][$j],
												'TPPLY_NAMA' => $nama_dokter_pelaksana,
												'MST_PEG_MPG_KODE_SUPERVISI' => $_POST['input_kode_dokter_supervisi_general_tindakan'][$id][$j],
												'TPPLY_TGL_SUPERVISI' => 'NOW()',
												'TPPLY_USER_SUPERVISI' => $this->session->userdata('userid'),
												'TPPLY_STATUS_SUPERVISI' => !empty($_POST['input_kode_dokter_supervisi_general_tindakan'][$id][$j]) ? '1' : '0',
												'TPPLY_STATUS_VERIF_BERKAS' => !empty($_POST['input_kode_jenis_supervisi_general_tindakan'][$id][$j]) ? '1' : '0',
												'REF_JNS_SUPERVISI_RJSV_KODE' => $_POST['input_kode_jenis_supervisi_general_tindakan'][$id][$j],
												'MST_DIV_PLY_MDPLY_KODE' => $_POST['input_kode_divisi_general_tindakan'][$id][$j],
												'TRANS_DIV_PASIEN_TDP_ID' => '',
												/* tambahan table transaksi residen */
												'TPPRES_ID' => $_POST['input_kode_trans_residen_general_tindakan'][$id][$j],
												'TPPLY_URUTAN_PELAKSANA' => $no_urut_dokter
											);
											$param['data_logbook'][] = array(
												'TLB_ID' => NULL,
												'TLB_TANGGAL' => $tgl_tindakan . ' ' . $jam_tindakan,
												'MST_PEGAWAI_MPG_KODE' => $_POST['input_kode_dokter_general_tindakan'][$id][$j],
												'MST_PEG_RES_MPRES_KODE' => NULL,
												'TLB_NAMA_PEGAWAI' => isset($nama_dokter[1]) ? ($nama_dokter[1]) : NULL,
												'MST_UNIT_INST_MINS_KODE' => $_POST['input_kode_tempat_tindakan_general_tindakan'][$id],
												'MST_UNIT_MSU_KODE' => NULL,
												'MST_RUANG_MSR_KODE' => $_POST['input_kode_tempat_tindakan_general_tindakan'][$id],
												'MST_KMR_RWT_MKRWT_KODE' => $_POST['input_kode_kamar_general_tindakan'][$id],
												'TRANS_KUNJ_PAS_TKPAS_ID' => $_POST['input_general_kode_kunjungan'],
												'MST_KEG_LOGB_MKL_KODE' => $_POST['input_kode_kegiatan_general_tindakan'][$id],
												'TLB_NAMA_KEGIATAN' => $_POST['input_nama_kegiatan_general_tindakan'][$id],
												'TLB_KETERANGAN_KEGIATAN' => $_POST['input_keterangan_kegiatan_general_tindakan'][$id],
												'TLB_IS_VERIF' => '0',
												'MST_PEG_MPG_KODE_VERIF' => NULL,
												'TLB_TANGGAL_VERIF' => NULL,
												'TLB_LASTUPDATE' => 'NOW()',
												'TLB_USERUPDATE' => $this->session->userdata('userid'),
												'TLB_TANGGAL_AKHIR' => NULL,
												'TLB_QTY' => '1',
												'REF_LVL_KESLTN_RLK_KODE' => NULL,
												'REF_LVL_PRIORITAS_RLP_KODE' => NULL,
												'TLB_ID_SOURCE' => NULL,
												'TLB_OUTPUT' => NULL,
												'TLB_SOURCE_DATA' => '1',
												'TPPLY_ID' => $_POST['input_kode_trans_pelaksana_jasa_general_tindakan'][$id][$j],
												'TPPAS_STATUS_BATAL' => !empty($_POST['slct_kode_status_batal_general_tindakan'][$id]) ? ($_POST['slct_kode_status_batal_general_tindakan'][$id]) : '0'
												
											);
										}
									}

									$no_urut_dokter++;
								}
							}
						}
					}
				}
				if ($response['valid']) {
					$save_data = $this->global_pelayanan_model->save_general_tindakan($param);
					if ($save_data) {
						array_splice($response['msg'], 0, 0, $save_data['msg']);
						$response['sukses'] = $save_data['sukses'];
						$response['report'] = $save_data['report'];
					} else {
						array_splice($response['msg'], 0, 0, 'Data gagal disimpan/diubah');
					}
				}
			} else {
				array_push($response['msg'], 'Data tidak valid, data kunjungan tidak ditemukan');
			}
		} else {
			array_push($response['msg'], 'Data tidak valid, data kunjungan tidak ditemukan');
		}
		echo json_encode($response);
	}

	public function load_general_data_divisi() {
		$response = array(
			'valid' => false,
			'data_divisi' => array(),
			'data_hist_divisi' => array(),
			'msg' => '',
		);
		if (!empty($_POST['kode_instalasi'])) {
			$response['valid'] = true;
			$param = array(
				'kode_instalasi' => $_POST['kode_instalasi'],
				'kode_hist_sub_instalasi' => $_POST['kode_hist_sub_instalasi'],
				'kode_sub_instalasi' => array()
			);

			//part master divisi
			$data_result_divisi = $this->global_pelayanan_model->load_general_master_divisi($param);
			if ($data_result_divisi) {
				$response['data_divisi'] = $data_result_divisi;
			} else {
				$response['msg'] = 'Data master divisi tidak ditemukan';
			}

			//part data history divisi by kode hist divisi
			if ($param['kode_hist_sub_instalasi']) {
				$data_result_hist_divisi_by_kode_hist = $this->global_pelayanan_model->load_general_data_hist_divisi($param);
				if ($data_result_hist_divisi_by_kode_hist) {
					$response['data_hist_divisi'] = $data_result_hist_divisi_by_kode_hist;
				} else {
					$response['msg'] = 'Data histori divisi tidak ditemukan';
				}
			} else {
				$response['msg'] = 'Data histori divisi tidak ditemukan';
			}

			//part data history divisi by kode sub inatalasi
			if ($_POST['kode_sub_instalasi']) {
				$kode_sub_instalasi = array();
				$array_kode_sub_instalasi = explode(',', $_POST['kode_sub_instalasi']);
				$array_kode_hist_sub_instalasi = explode(',', $param['kode_hist_sub_instalasi']);
				for ($i = 0; $i < count($array_kode_sub_instalasi); $i++) {
					if (isset($array_kode_hist_sub_instalasi[$i]) && !empty($array_kode_hist_sub_instalasi[$i])) {
						
					} else {
						array_push($param['kode_sub_instalasi'], $array_kode_sub_instalasi[$i]);
					}
				}
				if (!empty($param['kode_sub_instalasi'])) {
					$data_result_hist_divisi_by_kode_sub = $this->global_pelayanan_model->load_general_master_divisi($param);
					if ($data_result_hist_divisi_by_kode_sub) {
						foreach ($data_result_hist_divisi_by_kode_sub as $key => $val) {
							array_push($response['data_hist_divisi'], $data_result_hist_divisi_by_kode_sub[$key]);
						}
					} else {
						$response['msg'] = 'Data kode sub divisi tidak ditemukan';
					}
				}
			} else {
				$response['msg'] = 'Data kode sub divisi belum ada';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function delete_general_pelaksana() {
		$response = array(
			'valid' => false,
			'sukses' => true,
			'msg' => '',
			'report' => array()
		);
		if (!empty($_POST['kode_jasa']) || !empty($_POST['kode_non_jasa'])) {
			$response['valid'] = true;
			$param = array(
				'kode_jasa' => !empty($_POST['kode_jasa']) ? ($_POST['kode_jasa']) : NULL,
				'kode_non_jasa' => !empty($_POST['kode_non_jasa']) ? ($_POST['kode_non_jasa']) : NULL
			);
			$data_result = $this->global_pelayanan_model->delete_general_pelaksana($param);
			$response['sukses'] = $data_result['sukses'];
			$response['msg'] = $data_result['msg'];
			$response['report'] = $data_result['report'];
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_data_tindakan_medis() {
		$response = array(
			'valid' => false,
			'data' => array(
				'rs' => array(),
				'pasien' => array(),
				'tindakan' => array(),
				'harga_terbilang' => '',
				'nama_user' => $this->session->userdata('fullname'),
				'tanggal_cetak' => dateIndonesiaLable(date("d-m-Y"))
			),
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => !empty($_POST['kode_kunjungan']) ? ($_POST['kode_kunjungan']) : NULL,
				'kode_ruang' => isset($_POST['kode_ruang']) ? ($_POST['kode_ruang']) : NULL,
				'kode_unit_pacu' => getKonstantaString('kode_poliklinik_pacu')
			);

			//part data rumah sakit
			$data_result_rs = $this->global_pelayanan_model->load_data_rs($param);
			if ($data_result_rs) {
				$response['data']['rs'] = $data_result_rs->row();
			}

			//part data pasien
			$data_result_pasien = $this->global_pelayanan_model->load_general_data_kunjungan_pasien($param);
			if ($data_result_pasien) {
				$response['data']['pasien'] = $data_result_pasien->row();
			}

			//part data tindakan
			$data_result_tindakan = $this->global_pelayanan_model->load_data_tindakan_medis($param);
			if ($data_result_tindakan) {
				$no = 0;
				$kode_produk = '';
				$total_harga = 0;
				foreach ($data_result_tindakan->result() as $key => $row) {
					if ($kode_produk != $row->MST_PRODUK_MPRO_KODE) {
						$no = $key + 1;
						$nama_produk = $row->MPRO_NAMA;
						$harga = !empty($row->TPPAS_HARGA) ? ($row->TPPAS_HARGA) : '';
						$total_harga += $row->TPPAS_HARGA;
					} else {
						$no = '';
						$nama_produk = '';
						$harga = '';
					}
					$response['data']['tindakan'][] = array(
						'no' => $no,
						'kode_produk' => !empty($row->MST_PRODUK_MPRO_KODE) ? ($row->MST_PRODUK_MPRO_KODE) : '',
						'nama_produk' => $nama_produk,
						'kode_dokter' => !empty($row->MST_PEG_MPG_KODE) ? ($row->MST_PEG_MPG_KODE) : '',
						'nama_dokter' => !empty($row->MPG_NAMA) ? ($row->MPG_NAMA) : '',
						'qty' => !empty($row->TPPAS_QTY) ? ($row->TPPAS_QTY) : '',
						'harga' => $harga
					);
					$kode_produk = $row->MST_PRODUK_MPRO_KODE;
				}
				$response['data']['tindakan'][] = array(
					'no' => '',
					'kode_produk' => '',
					'nama_produk' => 'TOTAL TINDAKAN',
					'kode_dokter' => '',
					'nama_dokter' => '',
					'qty' => '',
					'harga' => $total_harga
				);
				$response['data']['tindakan'][] = array(
					'no' => '',
					'kode_produk' => '',
					'nama_produk' => 'TOTAL BIAYA PERAWATAN',
					'kode_dokter' => '',
					'nama_dokter' => '',
					'qty' => '',
					'harga' => $total_harga
				);
				$response['data']['harga_terbilang'] = ucwords(terbilang($total_harga));
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	/**
     * <p>TOTAL DATA TAGIHAN & PEMBAYARAN PASIEN BY ID KUNJUNGAN UTAMA</p>
     * ambil dari kasir.php
     */
    public function totalTagihanBayar($idKunj = '', $isBakuTempel = 0, $is_json=true)
    {
    	$isBakuTempel = 0;
        $idKunj = !empty($_POST['idKunj']) ? $_POST['idKunj'] : $idKunj;
        $this->load->model('kasir/kasir_model');
       	$this->load->helper('kasir_helper');
        //cek setting pembayaran
        $setting = getSettingBayar();

        //resume total pembayaran
        $sudahBayar = 0;
        $bayarUangMuka = 0;
        $bayarLunas = 0;
        $isLunas = '0';
        $cntLunas = 0;
        $cntRetur = 0;

        $cnt = 0;
        $isTghTampil = '1';
        if ($setting == '1' || $isBakuTempel == 1) {
            $bayar = $this->kasir_model->getTotalDataPembayaran($idKunj, true);
        } else {
            $bayar = $this->kasir_model->getTotalDataPembayaran($idKunj, false);
        }

        foreach ($bayar->result() as $row) {
            $cnt++;
            $nominal = !empty($row->SUDAH_BAYAR) ? $row->SUDAH_BAYAR : 0;
            if ($row->TPBYR_JENIS_PEMBAYARAN == JENIS_BAYAR_RETUR) { //retur
                $sudahBayar -= $nominal;
                $cntRetur++;
            } else {
                $sudahBayar += $nominal;
                if ($row->TPBYR_JENIS_PEMBAYARAN == JENIS_BAYAR_UANG_MUKA) { //uang muka
                    $bayarUangMuka += $nominal;
                } else { //pelunasan
                    $bayarLunas += $nominal;
                    if ($row->TPBYR_JENIS_PEMBAYARAN == JENIS_BAYAR_LUNAS) { //pelunasan
                        $isLunas = '1';
                        $cntLunas++;
                    }
                }
            }
        }

        //resume tagihan, subsidi, jaminan
        $totJmnAll = 0;
        $selJmnAll = 0;
        $totTghAll = 0;
        $totSubJmnAll = 0;
        $totSubFasAll = 0;
        $totDiskAll = 0;
        $totKrgnAll = 0;
        $totPiutAll = 0;
        $totCostAll = 0;
        $totQty = 0;
        $totHarusByr = 0;
        $harusBayar = 0;
        $totTghAkhir = 0;
        $tghTakJamin = 0;
        $totTghPaket = 0;
        $totJmnPaket = 0;
        $kodeGroup = '';
        $stat = '';
        $klsTag = '';
        $klsJmn = '';
        $tgktKlsTag = '';
        $tgktKlsJmn = '';
        $statKelas = '(Sesuai Hak)';

        //ambil noreg berdasar idKunj
        $noreg = $this->kasir_model->getNoregByIdKunj($idKunj);

        //ambil total tagihan
        $totalTgh = $this->kasir_model->getTableTotalTagihan($noreg);
        foreach ($totalTgh->result() as $row) {
            $totTghAll = !empty($row->TTOTTGH_NOMINAL_TAG) ? $row->TTOTTGH_NOMINAL_TAG : 0;
            $totJmnAll = !empty($row->TTOTTGH_NOMINAL_JMN) ? $row->TTOTTGH_NOMINAL_JMN : 0;
            $totSubJmnAll = !empty($row->TTOTTGH_NOMINAL_SJMN) ? $row->TTOTTGH_NOMINAL_SJMN : 0;
            $totSubFasAll = !empty($row->TTOTTGH_NOMINAL_SFAS) ? $row->TTOTTGH_NOMINAL_SFAS : 0;
            $totDiskAll = !empty($row->TTOTTGH_NOMINAL_DISK) ? $row->TTOTTGH_NOMINAL_DISK : 0;
            $totKrgnAll = !empty($row->TTOTTGH_NOMINAL_KRGN) ? $row->TTOTTGH_NOMINAL_KRGN : 0;
            $totPiutAll = !empty($row->TTOTTGH_NOMINAL_PIUT) ? $row->TTOTTGH_NOMINAL_PIUT : 0;
            $totCostAll = !empty($row->TTOTTGH_NOMINAL_CS) ? $row->TTOTTGH_NOMINAL_CS : 0;

            $tghTakJamin = !empty($row->TTOTTGH_TAG_TDK_DIJAMIN) ? $row->TTOTTGH_TAG_TDK_DIJAMIN : 0;
            $harusBayar = !empty($row->TTOTTGH_TAG_SELISIH) ? $row->TTOTTGH_TAG_SELISIH : 0;
            $totHarusByr = !empty($row->TTOTTGH_TOTAL_TAG_HARUS_BYR) ? $row->TTOTTGH_TOTAL_TAG_HARUS_BYR : 0;
            $totTghAkhir = !empty($row->TTOTTGH_TOTAL_TAGIHAN) ? $row->TTOTTGH_TOTAL_TAGIHAN : 0;
            $totTghPaket = !empty($row->TTOTTGH_TAG_PAKET) ? $row->TTOTTGH_TAG_PAKET : 0;
            $totJmnPaket = !empty($row->TTOTTGH_JMN_PAKET) ? $row->TTOTTGH_JMN_PAKET : 0;

            $kodeGroup = !empty($row->THGINA_KODE_GROUPER) ? $row->THGINA_KODE_GROUPER : '';
            $stat = !empty($row->STATUS) ? $row->STATUS : '';
            $statKelas = !empty($row->NAMA_STATUS) ? $row->NAMA_STATUS : '';
            $klsTag = !empty($row->KLS_TAG) ? $row->KLS_TAG : '';
            $klsJmn = !empty($row->KLS_JMN) ? $row->KLS_JMN : '';
            $tgktKlsTag = !empty($row->TINGKAT_KLS_TAG) ? $row->TINGKAT_KLS_TAG : '';
            $tgktKlsJmn = !empty($row->TINGKAT_KLS_JMN) ? $row->TINGKAT_KLS_JMN : '';
        }
        if ($totJmnPaket != 0) { //cek kelas paket jika ada jaminan paket
            $kelasPaket = $this->kasir_model->cekKelasPaket($noreg);
            foreach ($kelasPaket->result() as $row) {
                $klsTag = !empty($row->KLS_TAG) ? $row->KLS_TAG : '';
                $klsJmn = !empty($row->KLS_JMN) ? $row->KLS_JMN : '';
            }
        }

        $sisaTgh = $harusBayar - $sudahBayar;
        if (abs($sisaTgh - round($sisaTgh)) == 0.5) { //sisa tagihan 0,5 sudah ikut dibulatkan saat pembayaran
            $sisaTgh += abs($sisaTgh - round($sisaTgh));
        }
        if ($cntRetur > 0) {
            $isLunas = '1';
        } else if (round($sisaTgh) > 0) {
            $isLunas = '0';
        } else {
            $maxNoBayar = $this->kasir_model->getMaxNoBayar($idKunj);
            $noBayar = '';
            foreach ($maxNoBayar->result() as $dataByr) {
                $noBayar = $dataByr->LAST_NO;
            }
            if (!empty($noBayar)) {
                if ($setting == '1' || $isBakuTempel == 1) {
                    $cnt = $this->kasir_model->getTghBlmLunas($idKunj, true);
                } else {
                    $cnt = $this->kasir_model->getTghBlmLunas($idKunj, false);
                }
                if ($cnt > 0) {
                    $isLunas = '0';
                } else {
                    $isLunas = '1';
                }
            }
        }
        if (abs($sisaTgh) > 0 && abs($sisaTgh) < 0.5) { //mencegah sisa tgh -0
            $sisaTgh = 0;
        }

        $re_data = array(
            'totTgh' => ($totTghAll == 0) ? '0' : number_format($totTghAll, 0, '', '.'),
            'totJmn' => ($totJmnAll == 0) ? '0' : number_format($totJmnAll, 0, '', '.'),
            'totJmnCetak' => ($totJmnAll - $selJmnAll == 0) ? '0' : number_format(($totJmnAll - $selJmnAll), 0, '', '.'),
            'selJmn' => ($selJmnAll == 0) ? '0' : number_format($selJmnAll, 0, '', '.'),
            'totSubJmn' => ($totSubJmnAll == 0) ? '0' : number_format($totSubJmnAll, 0, '', '.'),
            'totSubFas' => ($totSubFasAll == 0) ? '0' : number_format($totSubFasAll, 0, '', '.'),
            'totDisk' => ($totDiskAll == 0) ? '0' : number_format($totDiskAll, 0, '', '.'),
            'totKrgn' => ($totKrgnAll == 0) ? '0' : number_format($totKrgnAll, 0, '', '.'),
            'totPiut' => ($totPiutAll == 0) ? '0' : number_format($totPiutAll, 0, '', '.'),
            'totCost' => ($totCostAll == 0) ? '0' : number_format($totCostAll, 0, '', '.'),
            'totTghAkhir' => ($totTghAkhir == 0) ? '0' : number_format($totTghAkhir, 0, '', '.'),
            'totHarusBayar' => ($totHarusByr == 0) ? '0' : number_format($totHarusByr, 0, '', '.'),
            'harusBayar' => ($harusBayar == 0) ? '0' : number_format($harusBayar, 0, '', '.'),
            'sudahBayar' => ($sudahBayar == 0) ? '0' : number_format($sudahBayar, 0, '', '.'),
            'bayarUangMuka' => ($bayarUangMuka == 0) ? '0' : number_format($bayarUangMuka, 0, '', '.'),
            'bayarLunas' => ($bayarLunas == 0) ? '0' : number_format($bayarLunas, 0, '', '.'),
            'sisaTgh' => ($sisaTgh == 0) ? '0' : number_format($sisaTgh, 0, '', '.'),
            'tghTakJamin' => ($tghTakJamin == 0) ? '0' : number_format($tghTakJamin, 0, '', '.'),
            'cntLunas' => $cntLunas,
            'totQty' => $totQty,
            'isTghTampil' => $isTghTampil,
            'isLunas' => $isLunas,
            'tghAll' => $totTghAll,
            'kodeGroup' => $kodeGroup,
            'kelasTghTot' => $klsTag,
            'kelasJmnTot' => $klsJmn,
            'tingkatKlsTghTot' => $tgktKlsTag,
            'tingkatKlsJmnTot' => $tgktKlsJmn,
            'statKelasTot' => '(' . $statKelas . ')',
            'kodeStatKelasTot' => $stat,
            'tghPaket' => ($totTghPaket == 0) ? '0' : number_format($totTghPaket, 0, '', '.'),
            'jmnPaket' => ($totJmnPaket == 0) ? '0' : number_format($totJmnPaket, 0, '', '.'),
            'noByr' => !empty($noBayar) ? $noBayar : ''
        );

        if ($is_json) {
        	echo json_encode($re_data);
        } else {
        	return $re_data;
        }
    }

    /**
     * <p>CETAK BUKTI SISA TAGIHAN</p>
     * copy fungsi cetakSisaTagihan() dari kasir.php
     * untuk cetak kwitansi belum lunas di printer dot matrix
     */
    public function cetak_bukti_pembayaran_irj_belum_lunas()
    {
        $this->load->helper(array('pelayanan_irj_helper','kasir_helper'));
        $this->load->model('kasir/kasir_model');
        $today = '';
        $alamat = array();
        $idKunj = $_POST['idKunj'];
        $noReg = $_POST['noReg'];
        $noRm = $_POST['noRm'];
        $jns = $_POST['jns'];
        $idCetak = $_POST['idCetak'];
        $idCaraByr = $_POST['idCaraByr'];

        $data_kunj = $this->global_pelayanan_model->get_data_kunjungan($idKunj);
        $noUrutDokter = !empty($data_kunj['NO_URUT_DOKTER']) ? $data_kunj['NO_URUT_DOKTER'] : '';
        $pengg = empty($data_kunj['IS_DILUAR_KUOTA']) ? '' : 'Pengganti ';
        $nama_dokter = !empty($data_kunj['NAMA_DOKTER']) ? $data_kunj['NAMA_DOKTER'] : '';

        $ply = substr($noReg, 0, 2);
        $isPenunjang = false;
        $namaPly = $this->kasir_model->getAllJenisPly($ply);
        if ($ply === JNS_PLY_PENUNJANG) {
            $isPenunjang = true;
        }

        //cek setting pembayaran
        $setting = getSettingBayar();
        $isBakuTempel = 0;
        $isGabung = true;
        if ($setting == '1' || $ply == JNS_PLY_INAP || $ply == JNS_PLY_DARURAT) {
            $isBakuTempel = 1;
            $isGabung = true;
        } else {
            $isGabung = false;
        }
        $tagihan = $this->kasir_model->getDetailDataTagihanResume($idKunj, $isGabung);
        $tagihanObat = $this->kasir_model->getDetailDataTagihanObatResume($idKunj, $isGabung);
        $tagihanAkom = $this->kasir_model->getDetailDataTagihanAkomResume($idKunj, $isGabung);
        $kategori = $this->kasir_model->getAllKategoriPelayanan();

        //data tagihan & pembayaran dipindah ke sini untuk mendapatkan nomer kwitansi di header cetakan
        $dataBayar = $this->totalTagihanBayar($idKunj, $isBakuTempel, false);
        $statKls = $dataBayar['statKelasTot'];
        $klsTag = $dataBayar['kelasTghTot'];
        $klsJmn = $dataBayar['kelasJmnTot'];
        $tingkatKlsTag = $dataBayar['tingkatKlsTghTot'];
        $totJmnAll = $dataBayar['totJmnCetak'];
        $totSubJmnAll = $dataBayar['totSubJmn'];
        $totSubFasAll = $dataBayar['totSubFas'];
        $totDiskAll = $dataBayar['totDisk'];
        $totKrgnAll = $dataBayar['totKrgn'];
        $totPiutAll = $dataBayar['totPiut'];
        $totBayarAll = $dataBayar['totHarusBayar'];
        $totTghAkhir = $dataBayar['totTghAkhir'];
        $tghTakDijamin = $dataBayar['tghTakJamin'];
        $harusBayar = $dataBayar['harusBayar'];
        $bayarUangMuka = $dataBayar['bayarUangMuka'];
        $bayarLunas = $dataBayar['bayarLunas'];
        $sisaTgh = $dataBayar['sisaTgh'];
        $tghPaket = $dataBayar['tghPaket'];
        $jmnPaket = $dataBayar['jmnPaket'];

        $Data = '';
        $Data .= Chr(27) . Chr(67) . Chr(66); //66 line per page
        $Data .= Chr(27) . Chr(50);
        $Data .= $this->_formatPrinter['cpi15'];
        $Data .= $this->_formatPrinter['bold'];

        //print header & data pasien
        $lebarKertas = 95;
        $lebarMargin = 3;
        $margin = str_pad('', $lebarMargin, ' ', STR_PAD_RIGHT);
        $kiri = 53;
        $kanan = 37;
        $label = 15;
        $isiLabelKiri = 38;
        $isiLabelKanan = 22;
        $rincian = 35;
        $vol = 4;
        $angka = 14;
        $ket = 23;
        $lebarRincian = 33;
        $lebarPelaksana = 39;
        $headKosong = 2;
        $geserBawah = "\n\n";


        if ($jns == 'sisa') {
            $Data .= $geserBawah;
            $Data .= str_pad("SISA TAGIHAN PASIEN", $lebarKertas, ' ', STR_PAD_BOTH) . "\n";
        } else if ($jns == 'res') {
            $geserBawah = "\n\n\n\n\n\n\n";
            $Data .= $geserBawah;
	        if (!empty($noUrutDokter)) {
	            $Data .= $this->_formatPrinter['bold'] . str_pad($nama_dokter . (!(empty($pengg)) ? '/' . $pengg : ' ') . $noUrutDokter . ' ', $lebarKertas, ' ', STR_PAD_LEFT) . $this->_formatPrinter['nobold'] . "\n";
	        }
            $Data .= str_pad("POLI " . $data_kunj['NAMA_UNIT_INSTALASI'], $lebarKertas, ' ', STR_PAD_BOTH) . "\n";
            $Data .= str_pad($data_kunj['NAMA_SUB_UNIT_INSTALASI'], $lebarKertas, ' ', STR_PAD_BOTH) . "\n";
            $Data .= str_pad("RESUME BIAYA PASIEN", $lebarKertas, ' ', STR_PAD_BOTH) . "\n";
            $headKosong = 8;
        }
        // $Data .= str_pad(strtoupper($namaPly), $lebarKertas, ' ', STR_PAD_BOTH) . "\n\n";

        $kelasByr = '';
        $namaStat = '(Sesuai Hak)';
        $totJmnLain = 0;
        $dataTotal = $this->kasir_model->getTotalPerCaraBayar(formatRealNumber($noReg), $idCaraByr);
        foreach ($dataTotal->result() as $row) {
            $statKls = '(' . $row->STATUS . ')';
            $kelasTghPaket = !empty($row->KLS_TAG_PAKET) ? '(' . $row->KLS_TAG_PAKET . ')' : '';
            $kelasJmnPaket = !empty($row->KLS_JMN_PAKET) ? '(' . $row->KLS_JMN_PAKET . ')' : '';
            $jmnPaket = number_format($row->JMN_PAKET_TOT, 0, '', '.');
            $totJmnAll = number_format($row->TTOTTGH_NOMINAL_JMN, 0, '', '.');
            $totJmnLain = number_format($row->NOMINAL_JMN_LAIN, 0, '', '.');
        }

        $dataDetPas = $this->kasir_model->getDataPasResume(formatRealNumber($noReg), $idCaraByr);
        foreach ($dataDetPas->result() as $dataPas) {
            $noPes = !(empty($dataPas->NO_PES)) ? $dataPas->NO_PES : '-';
            $noSjp = !(empty($dataPas->NO_SJP)) ? $dataPas->NO_SJP : '-';
            $gol = !empty($dataPas->GOL) ? $dataPas->GOL : '-';
            $klsJmn = $dataPas->KELAS;

            if ($gol != '-') {
                $gol .= '/' . $klsJmn; //ambil dari total tgh
            }
            $kelasByr = $klsJmn; //ambil dari total tgh

            $ruangRawat = !empty($dataPas->MSR_NAMA) ? $dataPas->MSR_NAMA : '';
            if ($ruangRawat != '') {
                $maxKelas = $this->kasir_model->getMaxKelas(formatRealNumber($noReg));
                foreach ($maxKelas->result() as $kls) {
                    $klsRawat = !empty($kls->KELAS_PARENT) ? $kls->KELAS_PARENT : (!empty($kls->RKLS_NAMA) ? $kls->RKLS_NAMA : '');
                    $tgktKls = !empty($kls->RKLS_TINGKAT) ? $kls->RKLS_TINGKAT : '';
                }
            } else {
                $klsRawat = !empty($dataPas->KELAS_DAFTAR) ? $dataPas->KELAS_DAFTAR : '-';
                $tgktKls = !empty($dataPas->TINGKAT_KELAS_DAFTAR) ? $dataPas->TINGKAT_KELAS_DAFTAR : 1;
            }
            if ($klsTag != '') { //ambil dari total tgh
                $klsRawat = $klsTag;
                $tgktKls = $tingkatKlsTag;
            }

            //perbandingan tingkat kelas di total tgh
            if ($statKls != '') {//ambil dari total tgh
                $namaStat = $statKls;
            }
            if ($gol == '-') { //pasien umum
                $namaStat = '';
            }

            if (strlen($gol) > $isiLabelKanan) {
                $gol = str_replace('Kelas', 'Kls', $gol);
                $gol = str_replace('Golongan', 'Gol', $gol);
            }
            $addr = !empty($dataPas->MPAS_ALAMAT) ? str_replace(' TIDAK TAHU', '', $dataPas->MPAS_ALAMAT) : '-';
            $addr = wordwrap($addr, $isiLabelKiri - 1, '#');
            $alamat = explode('#', $addr);

            $today = dateIndonesiaLable($dataPas->TGL_SKRG);

            if ($dataPas->SIPEN_INPUT_SAMPLE == '1') {
                $sampleIdArr = explode('|', !empty($dataPas->SAMPLE_ID) ? $dataPas->SAMPLE_ID : '');
                $sampleId = !empty($sampleIdArr[0]) ? $sampleIdArr[0] : '-';
                $sampleRsArr = explode('|', !empty($dataPas->SAMPLE_RS) ? $dataPas->SAMPLE_RS : '');
                $sampleRs = !empty($sampleRsArr[0]) ? $sampleRsArr[0] : '-';
            } else {
                $sampleId = '-';
                $sampleRs = '-';
            }

            $Data .= $this->_formatPrinter['nobold'];
            $Data .= $this->_formatPrinter['left'];
            $Data .= $margin . str_pad('No. Registrasi', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $noReg, $isiLabelKiri, ' ', STR_PAD_RIGHT)
                . '  ' . str_pad('Cara Bayar', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $dataPas->CARA_BAYAR, $isiLabelKanan, ' ', STR_PAD_RIGHT) . "\n";
            $Data .= $margin . str_pad('No. RM', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $noRm, $isiLabelKiri, ' ', STR_PAD_RIGHT)
                . '  ' . str_pad('No. Peserta', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $noPes, $isiLabelKanan, ' ', STR_PAD_RIGHT) . "\n";
            $Data .= $margin . str_pad('Nama Pasien', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $dataPas->MPAS_NAMA, $isiLabelKiri, ' ', STR_PAD_RIGHT)
                . '  ' . str_pad('No. Surat Jmn', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $noSjp, $isiLabelKanan, ' ', STR_PAD_RIGHT) . "\n";
            if ($isPenunjang) {
                $Data .= $margin . str_pad('Sample ID/No.RS', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $sampleId . '/' . $sampleRs, $isiLabelKiri, ' ', STR_PAD_RIGHT)
                    . '  ' . str_pad('No. Kwitansi', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $dataBayar['noByr'], $isiLabelKanan, ' ', STR_PAD_RIGHT) . "\n";
            }
            $Data .= $margin . str_pad('Tgl Registrasi', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $dataPas->TGL_REG, $isiLabelKiri, ' ', STR_PAD_RIGHT)
                . '  ' . str_pad('Gol/Kelas Jmn', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $gol, $isiLabelKanan, ' ', STR_PAD_RIGHT) . "\n";
            if ($ply === JNS_PLY_INAP) {
                $Data .= $margin . str_pad('Tgl Akhir', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $dataPas->TGL_KELUAR, $isiLabelKiri, ' ', STR_PAD_RIGHT)
                    . '  ' . str_pad('Kelas Rawat', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $klsRawat . ' ' . $namaStat, $isiLabelKanan, ' ', STR_PAD_RIGHT) . "\n";
                $Data .= $margin . str_pad('Alamat', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $alamat[0], $isiLabelKiri, ' ', STR_PAD_RIGHT) . "\n";
            } else {
                $Data .= $margin . str_pad('Alamat', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $alamat[0], $isiLabelKiri, ' ', STR_PAD_RIGHT)
                    . '  ' . str_pad('Kelas Rawat', $label, ' ', STR_PAD_RIGHT) . str_pad(': ' . $klsRawat . ' ' . $namaStat, $isiLabelKanan, ' ', STR_PAD_RIGHT) . "\n";
            }
            if (!empty($alamat[1])) {
                $Data .= $margin . str_pad('', $label + 2, ' ', STR_PAD_RIGHT) . str_pad($alamat[1], $lebarKertas - $label - 2, ' ', STR_PAD_RIGHT) . "\n";
            }
        }

        //print data tagihan & keterangan
        $Data .= $margin . str_pad('-', $kiri, '-', STR_PAD_BOTH) . '  ' . str_pad('-', $kanan, '-', STR_PAD_BOTH) . "\n";
        $Data .= $this->_formatPrinter['bold'];
        $Data .= $margin . str_pad('Rincian', $rincian, ' ', STR_PAD_BOTH)
            . str_pad('Vol', $vol, ' ', STR_PAD_RIGHT)
            . str_pad('Tot Tagihan', $angka, ' ', STR_PAD_BOTH)
            . '  '
            . str_pad('Keterangan', $kanan, ' ', STR_PAD_BOTH) . "\n";
        $Data .= $this->_formatPrinter['nobold'];
        $Data .= $margin . str_pad('-', $kiri, '-', STR_PAD_BOTH) . '  ' . str_pad('-', $kanan, '-', STR_PAD_BOTH) . "\n";

        //data tagihan & pembayaran

        if (formatRealNumber($sisaTgh) < 0) {
            $sisaTgh = '0';
        }

        //rincian tagihan
        $arrPly = $this->mapResumeData($kategori, $tagihan, $tagihanObat, $tagihanAkom);
        $html = array();
        $kateg = '';
        $totTgh = 0;
        $totJml = 0;
        $namaDaftar = '';
        $jmlDaftar = 0;
        $tghDaftar = 0;
        $bulatTgh = 0;
        $bulatTghNum = 0;
        $idPly = '';
        $lineTambahan = '';

        if (!empty($arrPly)) {
            for ($i = 0; $i < sizeof($arrPly); $i++) {
                if (strlen($arrPly[$i]['nama']) > $lebarRincian) {//potong nama tindakan
                    $arrPly[$i]['nama'] = substr($arrPly[$i]['nama'], 0, $rincian - 1);
                }

                if ($kateg == '' || $arrPly[$i]['kategori'] != $kateg) { //awal kode ply baru
                    if ($bulatTghNum != 0 && $arrPly[$i]['kategori'] != '3') {
                        $html[] = str_pad('  Pembulatan', $rincian + $vol, ' ', STR_PAD_RIGHT)
                            . str_pad($bulatTgh, $angka, ' ', STR_PAD_LEFT);
                        $totTgh += $bulatTghNum;
                        $bulatTghNum = 0;
                        $lineTambahan = '';
                    }
                    if ($arrPly[$i]['kategori'] != '9' && $arrPly[$i]['kategori'] != '11') { //group kategori, untuk kartu,administrasi ikut pendaftaran
                        $html[] = str_pad($arrPly[$i]['namaKategori'], $kiri, ' ', STR_PAD_RIGHT);
                    }
                    if ($arrPly[$i]['kategori'] == '3') { //obat
                        $html[] = str_pad(' ' . $arrPly[$i]['faktur'], $kiri, ' ', STR_PAD_RIGHT);
                        $html[] = str_pad('  ' . $arrPly[$i]['nama'], $rincian, ' ', STR_PAD_RIGHT)
                            . str_pad(number_format($arrPly[$i]['jml'], 2, ',', '.'), $vol, ' ', STR_PAD_LEFT)
                            . str_pad($arrPly[$i]['totTgh'], $angka, ' ', STR_PAD_LEFT);
                        $faktur = $arrPly[$i]['faktur'];
                        $bulatTgh = $arrPly[$i]['bulatTgh'];
                        $bulatTghNum = $arrPly[$i]['bulatTghNum'];
                    } else {
                        if ($arrPly[$i]['kategori'] == '4' || $arrPly[$i]['kategori'] == '5') { //labu,gas
                            $html[] = str_pad(' ' . $arrPly[$i]['nama'], $rincian, ' ', STR_PAD_RIGHT)
                                . str_pad($arrPly[$i]['jml'], $vol, ' ', STR_PAD_LEFT)
                                . str_pad(number_format($arrPly[$i]['totTghNum'], 0, '', '.'), $angka, ' ', STR_PAD_LEFT);
                        } else if ($arrPly[$i]['kategori'] == '9') { //kartu, pendaftaran, administrasi digabung
                            $namaDaftar = $arrPly[$i]['nama'];
                            $jmlDaftar += $arrPly[$i]['jml'];
                            $tghDaftar += $arrPly[$i]['totTghNum'];
                        } else if ($arrPly[$i]['kategori'] == '10') {
                            $namaDaftar = $arrPly[$i]['nama'];
                            $jmlDaftar += $arrPly[$i]['jml'];
                            $tghDaftar += $arrPly[$i]['totTghNum'];
                        } else if ($arrPly[$i]['kategori'] == '11') {
                            $namaDaftar = !empty($namaDaftar) ? $namaDaftar : $arrPly[$i]['nama'];
                            $jmlDaftar += $arrPly[$i]['jml'];
                            $tghDaftar += $arrPly[$i]['totTghNum'];
                        } else {
                            $html[] = str_pad(' ' . $arrPly[$i]['nama'], $rincian, ' ', STR_PAD_RIGHT)
                                . str_pad($arrPly[$i]['jml'], $vol, ' ', STR_PAD_LEFT)
                                . str_pad($arrPly[$i]['totTgh'], $angka, ' ', STR_PAD_LEFT);
                            if ($arrPly[$i]['kategori'] == '1' && !$isPenunjang) { //tindakan
                                $arrPelaksana = explode('|', $arrPly[$i]['namaPelaksana']);
                                for ($j = 0; $j < sizeOf($arrPelaksana); $j++) {
                                    if ($arrPelaksana[$j] != '') {
                                        if (strlen($arrPelaksana[$j]) > $lebarPelaksana) {//potong nama pelaksana
                                            $arrPelaksana[$j] = substr($arrPelaksana[$j], 0, $lebarPelaksana - 1);
                                        }
                                        if ($j == 0) {
                                            $html[] = str_pad('  Pelaksana :' . $arrPelaksana[$j], $kiri, ' ', STR_PAD_RIGHT);
                                        } else {
                                            $html[] = str_pad(str_pad('', 13, ' ', STR_PAD_BOTH) . $arrPelaksana[$j], $kiri, ' ', STR_PAD_RIGHT);
                                        }
                                    }
                                }
                            }
                        }
                        $lineTambahan = !empty($namaDaftar) ? 'nama' : '';
                    }
                } else if ($kateg != '' && $arrPly[$i]['kategori'] == $kateg) { //masih kode ply yg sama
                    if ($arrPly[$i]['kategori'] == '3') { //obat
                        if ($faktur != $arrPly[$i]['faktur']) {
                            if ($bulatTghNum != 0) {
                                $html[] = str_pad('  Pembulatan', $rincian + $vol, ' ', STR_PAD_RIGHT)
                                    . str_pad($bulatTgh, $angka, ' ', STR_PAD_LEFT);
                                $totTgh += $bulatTghNum;
                                $bulatTghNum = 0;
                            }
                            $html[] = str_pad(' ' . $arrPly[$i]['faktur'], $kiri, ' ', STR_PAD_RIGHT);
                        }
                        $html[] = str_pad('  ' . $arrPly[$i]['nama'], $rincian, ' ', STR_PAD_RIGHT)
                            . str_pad(number_format($arrPly[$i]['jml'], 2, ',', '.'), $vol, ' ', STR_PAD_LEFT)
                            . str_pad($arrPly[$i]['totTgh'], $angka, ' ', STR_PAD_LEFT);
                        $faktur = $arrPly[$i]['faktur'];
                        $bulatTgh = $arrPly[$i]['bulatTgh'];
                        $bulatTghNum = $arrPly[$i]['bulatTghNum'];
                        $lineTambahan = 'bulat';
                    } else {
                        if ($idPly !== $arrPly[$i]['idPly']) {
                            $html[] = str_pad(' ' . $arrPly[$i]['nama'], $rincian, ' ', STR_PAD_RIGHT)
                                . str_pad($arrPly[$i]['jml'], $vol, ' ', STR_PAD_LEFT)
                                . str_pad(number_format($arrPly[$i]['totTghNum'], 0, '', '.'), $angka, ' ', STR_PAD_LEFT);
                            if ($arrPly[$i]['kategori'] == '1' && !$isPenunjang) { //tindakan
                                $arrPelaksana = explode('|', $arrPly[$i]['namaPelaksana']);
                                for ($j = 0; $j < sizeOf($arrPelaksana); $j++) {
                                    if ($arrPelaksana[$j] != '') {
                                        if (strlen($arrPelaksana[$j]) > $lebarPelaksana) {//potong nama pelaksana
                                            $arrPelaksana[$j] = substr($arrPelaksana[$j], 0, $lebarPelaksana - 1);
                                        }
                                        if ($j == 0) {
                                            $html[] = str_pad('  Pelaksana :' . $arrPelaksana[$j], $kiri, ' ', STR_PAD_RIGHT);
                                        } else {
                                            $html[] = str_pad(str_pad('', 13, ' ', STR_PAD_BOTH) . $arrPelaksana[$j], $kiri, ' ', STR_PAD_RIGHT);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                $kateg = $arrPly[$i]['kategori'];
                if ($arrPly[$i]['kategori'] == '4' || $arrPly[$i]['kategori'] == '5') { //labu,gas
                    $totTgh += $arrPly[$i]['totTghNum'];
                } else {
                    $totTgh += $arrPly[$i]['totTghNum'];
                }

                if ($idPly !== $arrPly[$i]['idPly']) {
                    $totJml += $arrPly[$i]['jml'];
                }
                $idPly = $arrPly[$i]['idPly'];
                if (!empty($lineTambahan) && ($i == sizeOf($arrPly) - 1)) {
                    if ($lineTambahan == 'nama') {
                        $html[] = str_pad(' ' . $namaDaftar, $rincian, ' ', STR_PAD_RIGHT)
                            . str_pad($jmlDaftar, $vol, ' ', STR_PAD_LEFT)
                            . str_pad(number_format($tghDaftar, 0, '', '.'), $angka, ' ', STR_PAD_LEFT);
                    } else if ($lineTambahan == 'bulat') {
                        $html[] = str_pad('  Pembulatan', $rincian + $vol, ' ', STR_PAD_RIGHT)
                            . str_pad($bulatTgh, $angka, ' ', STR_PAD_LEFT);
                        $totTgh += $bulatTghNum;
                    }
                }
            }
        }
        $html[] = str_pad('-', $kiri, '-', STR_PAD_BOTH);
        $html[] = $this->_formatPrinter['bold'] . str_pad('Total', $rincian, ' ', STR_PAD_BOTH)
            . str_pad(str_replace('.', ',', $totJml . ""), $vol, ' ', STR_PAD_LEFT)
            . str_pad(number_format($totTgh, 0, '', '.'), $angka, ' ', STR_PAD_LEFT)
            . $this->_formatPrinter['nobold'];
        $html[] = str_pad('-', $kiri, '-', STR_PAD_BOTH);
        $html[] = str_pad(' ', $kiri, ' ', STR_PAD_BOTH);
        
        if (!empty($noUrutDokter)) {
            $html[] = str_pad('No. Antrian Dokter ' . $pengg . ': ' . $noUrutDokter, $kiri, ' ', STR_PAD_RIGHT);
        }

        $html[] = str_pad(' ', $kiri, ' ', STR_PAD_BOTH);
        $html[] = str_pad('Checklist Pelayanan Pasien', $kiri, ' ', STR_PAD_RIGHT);
        $html[] = str_pad('-', $kiri, '-', STR_PAD_BOTH);
        $html[] = str_pad('| No. | Pelayanan              | Paraf', $kiri-1, ' ', STR_PAD_RIGHT) . "|";
        $html[] = str_pad('-', $kiri, '-', STR_PAD_BOTH);
        $html[] = str_pad('|  1  | Laboratorium           |', $kiri-1, ' ', STR_PAD_RIGHT) . "|";
        $html[] = str_pad('|  2  | Radiologi              |', $kiri-1, ' ', STR_PAD_RIGHT) . "|";
        $html[] = str_pad('|  3  | Farmasi                |', $kiri-1, ' ', STR_PAD_RIGHT) . "|";
        $html[] = str_pad('|  4  |                        |', $kiri-1, ' ', STR_PAD_RIGHT) . "|";
        $html[] = str_pad('|  5  |                        |', $kiri-1, ' ', STR_PAD_RIGHT) . "|";
        $html[] = str_pad('-', $kiri, '-', STR_PAD_BOTH);

        if ($gol == '-') { //pasien umum
            $kelasTghPaket = '';
            $kelasJmnPaket = '';
        }
        $htmlStatis[] = str_pad('Total Tagihan', $ket, ' ', STR_PAD_RIGHT) . str_pad($totTghAkhir, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = str_pad('Dijamin', $ket, ' ', STR_PAD_RIGHT) . str_pad($totJmnAll, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = str_pad('Subsidi Jaminan', $ket, ' ', STR_PAD_RIGHT) . str_pad($totSubJmnAll, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = str_pad('Fasilitas', $ket, ' ', STR_PAD_RIGHT) . str_pad($totSubFasAll, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = str_pad('Diskon', $ket, ' ', STR_PAD_RIGHT) . str_pad($totDiskAll, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = str_pad('Keringanan', $ket, ' ', STR_PAD_RIGHT) . str_pad($totKrgnAll, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = str_pad('Piutang', $ket, ' ', STR_PAD_RIGHT) . str_pad($totPiutAll, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = str_pad('Cost Sharing', $ket, ' ', STR_PAD_RIGHT) . str_pad('0', $angka, ' ', STR_PAD_LEFT) . "\n";

        // $htmlStatis[] = str_pad('Pelayanan Tidak Dijamin', $ket, ' ', STR_PAD_RIGHT) . str_pad($tghTakDijamin, $angka, ' ', STR_PAD_LEFT) . "\n";
        if ($idCaraByr != '') { //pilih cara bayar
            $htmlStatis[] = str_pad('Dijamin oleh pihak lain', $ket, ' ', STR_PAD_RIGHT) . str_pad($totJmnLain, $angka, ' ', STR_PAD_LEFT) . "\n";
        }
        $htmlStatis[] = str_pad('-', $kanan, '-', STR_PAD_BOTH) . "\n";
        // $htmlStatis[] = $this->_formatPrinter['bold'] . str_pad('Data Pembayaran', $kanan, ' ', STR_PAD_BOTH) . $this->_formatPrinter['nobold'] . "\n";
        // $htmlStatis[] = str_pad('-', $kanan, '-', STR_PAD_BOTH) . "\n";
        
        $htmlStatis[] = str_pad('Tagihan Paket' . $kelasTghPaket, $ket, ' ', STR_PAD_RIGHT) . str_pad($tghPaket, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = str_pad('Jaminan Paket' . $kelasJmnPaket, $ket, ' ', STR_PAD_RIGHT) . str_pad($jmnPaket, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = $this->_formatPrinter['bold']
            . str_pad('Total Harus Bayar', $ket, ' ', STR_PAD_RIGHT) . str_pad($totBayarAll, $angka, ' ', STR_PAD_LEFT)
            . $this->_formatPrinter['nobold'] . "\n";
        // $htmlStatis[] = $this->_formatPrinter['bold']
        //     . str_pad('Harus Bayar', $ket, ' ', STR_PAD_RIGHT) . str_pad($harusBayar, $angka, ' ', STR_PAD_LEFT)
        //     . $this->_formatPrinter['nobold'] . "\n";
        // $htmlStatis[] = str_pad('Pembayaran Uang Muka', $ket, ' ', STR_PAD_RIGHT) . str_pad($bayarUangMuka, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = str_pad('Pembayaran Pelunasan', $ket, ' ', STR_PAD_RIGHT) . str_pad($bayarLunas, $angka, ' ', STR_PAD_LEFT) . "\n";
        $htmlStatis[] = str_pad('Terbilang :', $ket, ' ', STR_PAD_RIGHT) . "\n";
        $htmlStatis[] = str_pad(wordwrap(ucwords(terbilang(formatNo($totBayarAll))),37,"\n"), $ket, ' ', STR_PAD_RIGHT) . "\n";
        // $htmlStatis[] = str_pad('Sisa Pembayaran', $ket, ' ', STR_PAD_RIGHT) . str_pad($sisaTgh, $angka, ' ', STR_PAD_LEFT) . "\n";

        $rowStatis = sizeof($htmlStatis);

        //jika data tagihan < row statis
        if (sizeof($html) < $rowStatis) {
            for ($i = sizeof($html) - 1; $i < $rowStatis; $i++) {
                $html[] = str_pad('', $kiri, ' ', STR_PAD_RIGHT);
            }
        }

        //gabungkan data tagihan dan row statis
        for ($i = 0; $i < $rowStatis; $i++) {
            $Data .= $margin . $html[$i] . '  ' . $htmlStatis[$i];
        }

        $header = '';
        $header .= $margin . str_pad('-', $kiri, '-', STR_PAD_BOTH) . "\n";
        $header .= $this->_formatPrinter['bold'];
        $header .= $margin . str_pad('Rincian', $rincian, ' ', STR_PAD_BOTH)
            . str_pad('Vol', $vol, ' ', STR_PAD_RIGHT)
            . str_pad('Tot Tagihan', $angka, ' ', STR_PAD_BOTH) . "\n";
        $header .= $this->_formatPrinter['nobold'];
        $header .= $margin . str_pad('-', $kiri, '-', STR_PAD_BOTH) . "\n";

        //print footer
        $dataRS = getDataRS();
        $footer = $margin;
        $footer .= $this->_formatPrinter['bold'];
        $footer .= $this->_formatPrinter['underline'];
        $footer .= 'Catatan:' . "\n";
        $footer .= $this->_formatPrinter['nobold'];
        $footer .= $this->_formatPrinter['nounderline'];
        $footer .= $margin . str_pad('Apabila ada lembar tagihan yang belum tertagihkan', $kiri, ' ', STR_PAD_RIGHT) . '  ' . str_pad($dataRS['kota'] . ', ' . $today, $kanan, ' ', STR_PAD_BOTH) . "\n";
        $footer .= $margin . str_pad('dalam perincian ini, akan ditagihkan kemudian.', $kiri, ' ', STR_PAD_RIGHT) . '  ' . str_pad('Petugas', $kanan, ' ', STR_PAD_BOTH) . "\n";
        $footer .= "\n\n\n";
        $footer .= $margin . str_pad('', $kiri, ' ', STR_PAD_RIGHT) . '  ' . str_pad($this->session->userdata('fullname'), $kanan, ' ', STR_PAD_BOTH) . "\n\n";

        if (sizeof($html) >= $rowStatis) {
            //pergantian halaman
            $line = 65;
            $panjangJudul = 11;
            $panjangHeader = 3;
            $panjangFooter = 10;
            $len = sizeof($html) - $rowStatis;
            $maxData1Hal = $line - $panjangJudul - $panjangHeader - $headKosong - $panjangFooter - $rowStatis;
            if ($len > $maxData1Hal) { //cetak > 1 halaman
                if ($len > $maxData1Hal + $panjangFooter) { //cetak > 2 halaman
                    $cnt = $panjangJudul + $panjangHeader + $headKosong + $rowStatis;
                    for ($i = $rowStatis; $i < sizeof($html); $i++) {
                        $Data .= $margin . $html[$i] . '  ' . str_pad('', $kanan, ' ', STR_PAD_RIGHT) . "\n";
                        $cnt++;
                        if ($cnt >= $line - 2) {
                            $cnt = 0;
                            $Data .= $this->_formatPrinter['formfeed'];
                            $Data .= $geserBawah;
                            $cnt += $headKosong;
                            $Data .= $header;
                            $cnt += $panjangHeader;
                        } else if ($i == sizeof($html) - 1) {
                            if ($cnt > $line - $panjangFooter - 2) {
                                $cnt = 0;
                                $Data .= $this->_formatPrinter['formfeed'];
                                $Data .= $geserBawah;
                                $cnt += $headKosong;
                            }
                            $Data .= $footer;
                        }
                    }
                } else {  //cukup 2 halaman
                    for ($i = $rowStatis; $i < sizeof($html); $i++) {
                        $Data .= $margin . $html[$i] . '  ' . str_pad('', $kanan, ' ', STR_PAD_RIGHT) . "\n";
                    }
                    if ($len <= $maxData1Hal + 2) { //masih bisa dipaksakan 1 halaman
                        $Data .= $footer;
                    } else {
                        $Data .= "\n";
                        $Data .= $this->_formatPrinter['formfeed'];
                        $Data .= $footer;
                    }
                }
            } else { //cetak 1 halaman
                for ($i = $rowStatis; $i < sizeof($html); $i++) {
                    $Data .= $margin . $html[$i] . '  ' . str_pad('', $kanan, ' ', STR_PAD_RIGHT) . "\n";
                }
                $Data .= $footer;
            }
        }

        //print
        $ret = $this->printDotMatrix($noRm, $noReg, $idKunj, $idCetak, $Data);
        echo $ret;
    }

    /**
     * <p>CETAK DOT MATRIX</p>
     */
    public function printDotMatrix($noRm, $noReg, $idKunj, $idCetak, $Data)
    {
        if (ENVIRONMENT == 'development') {
            echo $Data;
            die();
        }
        $ip = $_SERVER['REMOTE_ADDR'];
        $printer = $this->getKodePrinterByKodeCetakDok($ip, '1', true); //Printer Kwitansi Pembayaran
        if ($printer == '0') {
            return '0';
        } else {
            $ret = $this->sendToPrinterEpsonLX($printer['ip_printer'], $printer['nama_printer'], $Data);
            if ($ret == '1') {
                $cetak = $this->cetakDokumen($noRm, $noReg, $idKunj, $idCetak);
            } else {
                $ret = '0';
            }

            return $ret;
        }
    }
    //cetak dotmatrix [e]

    /**
     * <p>CATAT DOKUMEN YANG DICETAK</p>
     */
    function cetakDokumen($noRM, $noReg, $idKunj, $isi)
    {
        $this->load->model('kasir/kasir_model');
        $userid = $this->session->userdata('userid');
        $data = array(
            ":pTipe" => "input",
            ":pNoRm" => formatRealNumber($noRM),
            ":pIdKunj" => $idKunj,
            ":pNoReg" => formatRealNumber($noReg),
            ":pIsi" => $isi,
            ":pIpAddr" => $_SERVER['REMOTE_ADDR'],
            ":pRefPrinter" => $this->getKodePrinterByKodeCetakDok($_SERVER['REMOTE_ADDR'], '1'), //Printer Kwitansi Pembayaran
            ":pUserId" => $userid,
            ':retval' => ''
        );

        $cetak = $this->kasir_model->cetakDok($data);
        return $cetak;
    }

    /**
     * <p>FUNGSI FORMAT TAMPILAN RESUME TAGIHAN</p>
     */
    public function mapResumeData($kategori, $tagihan, $tagihanObat, $tagihanAkom)
    {
        $arrPly = array();
        foreach ($kategori->result() as $plyn) {
            $noFaktur = '';
            $totTgh = 0;
            $totJml = 0;
            $nama = '';
            $namaKategori = '';
            if ($plyn->RKPL_KODE === '3') {
                foreach ($tagihanObat->result() as $row) {
                    $noFaktur = !empty($row->NO_FAKTUR) ? $row->NO_FAKTUR : '';
                    $kategori = !empty($plyn->RKPL_KODE) ? $plyn->RKPL_KODE : '';
                    $namaKategori = !empty($plyn->RKPL_NAMA) ? $plyn->RKPL_NAMA : '';
                    $nama = !empty($row->NAMA_OBAT) ? $row->NAMA_OBAT : '';
                    $totTgh = ($row->TOTAL_TGH * $row->TTGHO_JML_OBAT) + $row->TTGHO_TGH_TUSLAG_OBAT;
                    $totJml = $row->TTGHO_JML_OBAT;
                    $bulatTgh = $row->TPTOBT_TGH_FAKTUR;
                    $idPly = $row->TTGHO_ID;

                    $arrPly[] = array(
                        'totTgh' => number_format($totTgh, 2, ',', '.'),
                        'totTghNum' => $totTgh,
                        'bulatTgh' => number_format($bulatTgh, 2, ',', '.'),
                        'bulatTghNum' => $bulatTgh,
                        'kategori' => $kategori,
                        'namaKategori' => $namaKategori,
                        'nama' => $nama,
                        'faktur' => $noFaktur,
                        'idPly' => $idPly,
                        'jml' => $totJml
                    );
                }
            } else if ($plyn->RKPL_KODE === '2') {
                foreach ($tagihanAkom->result() as $row) {
                    $arrPly[] = array(
                        'totTgh' => !empty($row->TOTAL_TGH) ? number_format($row->TOTAL_TGH, 0, '', '.') : '0',
                        'totTghNum' => !empty($row->TOTAL_TGH) ? $row->TOTAL_TGH : '0',
                        'kategori' => !empty($plyn->RKPL_KODE) ? $plyn->RKPL_KODE : '',
                        'namaKategori' => !empty($plyn->RKPL_NAMA) ? $plyn->RKPL_NAMA : '',
                        'nama' => !empty($row->RUANG_RAWAT) ? $row->RUANG_RAWAT : '',
                        'namaKelas' => !empty($row->KELAS_RAWAT) ? $row->KELAS_RAWAT : '',
                        'kelas' => !empty($row->REF_KELAS_RKLS_KODE) ? $row->REF_KELAS_RKLS_KODE : '',
                        'namaRuang' => !empty($row->RUANG_RAWAT) ? $row->RUANG_RAWAT : '',
                        'tglMasuk' => !empty($row->TGL_AWAL) ? $row->TGL_AWAL : '',
                        'tglKeluar' => !empty($row->TGL_AKHIR) ? $row->TGL_AKHIR : '',
                        'idPly' => !empty($row->TTGHA_ID) ? $row->TTGHA_ID : '0',
                        'jml' => 1
                    );
                }
            } else {
                $idPly = '';
                foreach ($tagihan->result() as $row) {
                    if ($plyn->RKPL_KODE === $row->REF_KATEGORI_PLY_RKPL_KODE && $idPly != $row->TPPAS_ID) {
                        $nama = !empty($row->NAMA) ? $row->NAMA : '';
                        $produk = !empty($row->PRODUK) ? $row->PRODUK : '';
                        $arrPly[] = array(
                            'totTgh' => !empty($row->TOTAL_TGH) ? number_format($row->TOTAL_TGH, 0, '', '.') : '0',
                            'totTghNum' => !empty($row->TOTAL_TGH) ? $row->TOTAL_TGH : '0',
                            'kategori' => !empty($row->REF_KATEGORI_PLY_RKPL_KODE) ? $row->REF_KATEGORI_PLY_RKPL_KODE : '',
                            'namaKategori' => !empty($row->KATEGORI) ? $row->KATEGORI : '',
                            'nama' => $produk,
                            'namaPelaksana' => $nama,
                            'formasi' => !empty($row->REF_FRM_TND_RFTIND_KD) ? $row->REF_FRM_TND_RFTIND_KD : '',
                            'idPly' => !empty($row->TPPAS_ID) ? $row->TPPAS_ID : '',
                            'jml' => !empty($row->TPPAS_QTY) ? $row->TPPAS_QTY : ''
                        );
                        $idPly = $row->TPPAS_ID;
                    }
                }
            }
        }

        return $arrPly;
    }

	public function load_bukti_pembayaran() {
		$response = array(
			'valid' => false,
			'data_rs' => array(),
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan']) || !empty($_POST['no_bayar'])) {
			if (!empty($_POST['kode_kunjungan'])) {
				$response['data_kunj'] = $this->global_pelayanan_model->get_data_kunjungan($_POST['kode_kunjungan']);
			}
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => !empty($_POST['kode_kunjungan']) ? ($_POST['kode_kunjungan']) : '',
				'no_bayar' => !empty($_POST['no_bayar']) ? ($_POST['no_bayar']) : ''
			);
			$data_result = $this->global_pelayanan_model->load_bukti_pembayaran($param);
			if ($data_result) {
				$response['data'] = $data_result->result_array();
				$data_result_rs = $this->global_pelayanan_model->load_data_rs();
				if ($data_result_rs) {
					$response['data_rs'] = $data_result_rs->result_array();
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_general_catatan_cathlab() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_wo'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->global_pelayanan_model->load_general_catatan_cathlab($post['kode_wo']);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function load_data_general_gas_medis() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->global_pelayanan_model->load_data_general_gas_medis($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function save_general_gas_medis() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		if (!empty($_POST['input_general_norm'])) {
			if (!empty($_POST['input_general_kode_kunjungan'])) {
				if (!empty($_POST['input_general_noreg'])) {
					$param = array(
						'kode_kunjungan' => $_POST['input_general_kode_kunjungan'],
						'tanggal_server' => date('d-m-Y')
					);
					$data_result = $this->global_pelayanan_model->load_general_data_kunjungan_utama($param);
					if ($data_result) {
						if ((intval($data_result->KODE_MAP_STATUS_BAYAR) === 1 && intval($data_result->KODE_MAP_STATUS_KUNJ_BAYAR) !== 1) ||
								(intval($data_result->KODE_MAP_STATUS_BAYAR) === 2 && $param['tanggal_server'] == $data_result->TANGGAL_REGISTRASI)) {
							if (intval($data_result->KODE_STATUS_STOP_HR) !== 1) {
								$response['valid'] = true;
								$i = 0;
								$data = array();
								while ($i < count($_POST['input_kode_trans_gas_medis']) && $response['valid'] == true) {
									$id = $_POST['input_kode_row_gas_medis'][$i];
									if (!empty($_POST['input_kode_status_ubah_gas_medis'][$id])) {
										if (!empty($_POST['slct_kode_produk_gas_medis'][$id])) {
											if (!empty($_POST['input_total_gas_medis'][$id])) {
												if (!empty($_POST['input_tanggal_gas_medis'][$id]) && !empty($_POST['input_jam_gas_medis'][$id])) {
													$harga = str_replace(',', '', $_POST['input_tarif_gas_medis'][$id]);
													if (!empty($harga)) {
														if (!empty($_POST['input_kode_unit_gas_medis'][$id])) {

															//part validasi transaksi ruang rawat
															if ($this->global_kode_mapping ['irna'] == $data_result->KODE_PELAYANAN_UTAMA) {
																if (empty($_POST['input_kode_trans_ruang_gas_medis'][$id])) {
																	$response['valid'] = false;
																	$response['msg'] = 'Data tidak valid, ruang rawat kosong';
																}
															}

															//part set array
															if ($response['valid'] == true) {
																$data[] = array(
																	'TPPAS_ID' => !empty($_POST['input_kode_trans_gas_medis'][$i]) ? ($_POST['input_kode_trans_gas_medis'][$i]) : NULL,
																	'TRANS_KUNJ_PASIEN_TKPAS_ID' => $_POST['input_general_kode_kunjungan'],
																	'TPPAS_NOREG' => $_POST['input_general_noreg'],
																	'TPPAS_NOMR' => $_POST['input_general_norm'],
																	'MST_PRODUK_MPRO_KODE' => $_POST['slct_kode_produk_gas_medis'][$id],
																	'TPPAS_QTY' => $_POST['input_total_gas_medis'][$id],
																	'TPPAS_TGL_PLY' => $_POST['input_tanggal_gas_medis'][$id] . ' ' . $_POST['input_jam_gas_medis'][$id],
																	'TPPAS_IS_CITO' => '0',
																	'TPPAS_HARGA' => $harga,
																	//MST_PAKET_TARIF_MPT_KODE' => NULL,
																	'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['input_kode_unit_gas_medis'][$id],
																	'TRANS_RUANG_RAWAT_TRRWT_ID' => !empty($_POST['input_kode_trans_ruang_gas_medis'][$id]) ? ($_POST['input_kode_trans_ruang_gas_medis'][$id]) : NULL,
																	'TPPAS_STATUS_BATAL' => !empty($_POST['slct_status_batal_gas_medis'][$id]) ? ($_POST['slct_status_batal_gas_medis'][$id]) : '0',
																	'REF_ALASAN_RALS_KODE' => isset($_POST['slct_alasan_batal_gas_medis'][$id]) ? ($_POST['slct_alasan_batal_gas_medis'][$id]) : NULL,
																	'TPPAS_KET_BATAL' => isset($_POST['input_keterangan_batal_gas_medis'][$id]) ? ($_POST['input_keterangan_batal_gas_medis'][$id]) : NULL,
																	'TPPAS_LASTUPDATE' => 'NOW()',
																	'TPPAS_USERUPDATE' => $this->global_user_id,
																	'TPPAS_INSERTDATE' => 'NOW()',
																	'TPPAS_USERINSERT' => $this->global_user_id,
																	'TPPAS_BATALDATE' => 'NOW()',
																	'TPPAS_USERBATAL' => $this->global_user_id,
																	//'TR_OPCLOSE_SHIFT_TTOCKRS_ID' => NULL,
																	'TPPAS_IS_AUTOCHARGE' => '0',
																	'TPPAS_KETERANGAN' => NULL
																);
															}
														} else {
															$response['valid'] = false;
															$response['msg'] = 'Data tidak valid, instalasi kosong';
														}
													} else {
														$response['valid'] = false;
														$response['msg'] = 'Data tidak valid, harga kosong';
													}
												} else {
													$response['valid'] = false;
													$response['msg'] = 'Data tidak valid, tanggal kosong';
												}
											} else {
												$response['valid'] = false;
												$response['msg'] = 'Data tidak valid, total kosong';
											}
										} else {
											$response['valid'] = false;
											$response['msg'] = 'Data tidak valid, produk kosong';
										}
									}
									$i++;
								}
								if ($response['valid'] === true) {
									$save = $this->global_pelayanan_model->save_general_gas_medis($data);
									if ($save) {
										$response['sukses'] = $save['sukses'];
										$response['msg'] = $save['msg'];
									}
								}
							} else {
								$response['msg'] = 'Data tidak dapat disimpan/diubah, pasien sudah melakukan stop hari rawat';
							}
						} else {
							$response['msg'] = 'Data tidak dapat disimpan/diubah, pasien sudah melakukan ' . $data_result->NAMA_MAP_STATUS_KUNJ_BAYAR;
						}
					} else {
						$response['msg'] = 'Data tidak valid, kunjungan tidak ditemukan';
					}
				} else {
					$response['msg'] = 'Data tidak valid, no. registrasi kosong';
				}
			} else {
				$response['msg'] = 'Data tidak valid, kunjungan kosong';
			}
		} else {
			$response['msg'] = 'Data tidak valid, no. rm kosong';
		}
		echo json_encode($response);
	}

	function save_general_catatan_cathlab(){
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		if(empty($_POST['input_general_norm'])){
			$response['msg'] = 'Data tidak valid, no. registrasi kosong';
			echo json_encode($response);
			return FALSE;
		}
		if(empty($_POST['kode_wo'])){
			$response['msg'] = 'Data tidak valid, kode Wo kosong';
			echo json_encode($resposnse);
			return FALSE;
		}
		if(empty($_POST['input_general_kode_kunjungan'])){
			$response['msg'] = 'Data tidak valid, kunjungan kosong';
			echo json_encode($response);
			return FALSE;
		}
		if(empty($_POST['input_general_noreg'])){
			$response['msg'] = 'Data tidak valid, no. rm kosong';
			echo json_encode($response);
			return FALSE;
		}
		$param = array(
			'kode_kunjungan' => $_POST['input_general_kode_kunjungan'],
			'tanggal_server' => date('d-m-Y')
		);
		$data_result = $this->global_pelayanan_model->load_general_data_kunjungan_utama($param);
		if ($data_result) {
			if ((intval($data_result->KODE_MAP_STATUS_BAYAR) === 1 && intval($data_result->KODE_MAP_STATUS_KUNJ_BAYAR) !== 1) || (intval($data_result->KODE_MAP_STATUS_BAYAR) === 2 && $param['tanggal_server'] == $data_result->TANGGAL_REGISTRASI)) {
				if (intval($data_result->KODE_STATUS_STOP_HR) !== 1) {
					$data_simpan = array();
					if(!empty($_POST['media_kontras_catatan_cathlab'])){
						foreach ($_POST['media_kontras_catatan_cathlab'] as $key => $value) {
							$media_kontras_catatan_cathlab = $value;
							$nilai_catatan_cathlab = $_POST['nilai_catatan_cathlab'][$key];
							if(empty($media_kontras_catatan_cathlab)){
								$response['msg'] = 'Kolom Media Kontras ada yg kosong. Mohon dilengkapi.';
								echo json_encode($response);
								return FALSE;
							}
							if(empty($nilai_catatan_cathlab) && $nilai_catatan_cathlab != 0){
								$response['msg'] = 'Kolom nilai ada yg kosong. Mohon dilengkapi.';
								echo json_encode($response);
								return FALSE;
							}
							$data_simpan[$key]['media_kontras_catatan_cathlab'] = $media_kontras_catatan_cathlab;
							$data_simpan[$key]['nilai_catatan_cathlab'] = $_POST['nilai_catatan_cathlab'][$key];
							$data_simpan[$key]['kode_wo'] = $_POST['kode_wo'];
							$data_simpan[$key]['userid'] = $this->global_user_id;
						}
					}
					else{
						$response['msg'] = 'Data simpan masih kosong. Mohon dilengkapi.';
						echo json_encode($response);
						return FALSE;
					}
					$aksi = 'tambah';
					if(!empty($_POST['aksi'])){
						$aksi = $_POST['aksi'];
					}
					$save = $this->global_pelayanan_model->save_general_catatan_cathlab($data_simpan, $aksi);
					if ($save) {
						$response['valid'] = TRUE;
						$response['sukses'] = $save;
						$response['msg'] = 'Berhasil simpan.';
						echo json_encode($response);
						return FALSE;
					}else{
						$response['msg'] = 'Terjadi kesalahan saat proses simpan';						 
						echo json_encode($response);
						return FALSE;
					}
				} else {
					$response['msg'] = 'Data tidak dapat disimpan/diubah, pasien sudah melakukan stop hari rawat';
					echo json_encode($response);
					return FALSE;
				}
			}
			else {
				$response['msg'] = 'Data tidak dapat disimpan/diubah, pasien sudah melakukan ' . $data_result->NAMA_MAP_STATUS_KUNJ_BAYAR;
				echo json_encode($response);
				return FALSE;
			}
			
		}else{
			$response['msg'] = 'Data tidak valid, kunjungan tidak ditemukan';
			echo json_encode($response);
			return FALSE;
		}
	}

	public function getUrlGrouperIncbgServerTest() {
		$data = array(
			'url' => NULL,
			'message' => NULL,
			'report' => '',
			'data' => array('norm' => NULL, 'kode_kunjungan' => NULL, 'noreg' => NULL, 'no_peserta' => NULL)
		);
		$strReport = '';
		if (!empty($_POST['noreg'])) {
			$param = array(
				'noreg' => $_POST['noreg']
			);
			$dataPenjaminan = $this->global_pelayanan_model->loadNoPesertaPenjaminan($param);
			if ($dataPenjaminan != FALSE) {
				$data['data'] = array(
					'norm' => $dataPenjaminan->TCBYR_NOMR,
					'kode_kunjungan' => $dataPenjaminan->TRANS_KUNJ_PASIEN_TKPAS_ID,
					'noreg' => $dataPenjaminan->TCBYR_NOREG,
					'no_peserta' => $dataPenjaminan->TCBYR_NOPST
				);
			}
			/* Ambil WS */
			$WS = $this->input_diagnosa_jmn_model->getWS('testInacbgPly');
			if ($WS != NULL) {
				$noReg = $_POST['noreg'];
				$dataKunjPasien = $this->input_diagnosa_jmn_model->dataKunjunganPasienGrouper($noReg);
				if ($dataKunjPasien != NULL) {
					$dataDiagPasien = $this->global_pelayanan_model->dataDiagnosaPasienInacbg($param); //ganti
					if ($dataDiagPasien != FALSE) {
						$diag = '';
						/* Ambil Diagnosa Pasien */
						for ($y = 1; $y <= 30; $y++) {
							$diag .= '&diag' . $y . '=' . (!empty($dataDiagPasien[$y - 1]['KODE_ICD10_INACBG']) ? $dataDiagPasien[$y - 1]['KODE_ICD10_INACBG'] : '');
						}
						/* Ambil Tindakan Pasien */
						$dataTindPasien = $this->global_pelayanan_model->dataTindakanPasienInacbg($param); //ganti
						$proc = '';
						for ($z = 1; $z <= 30; $z++) {
							$proc .= '&proc' . $z . '=' . (!empty($dataTindPasien[$z - 1]['KODE_ICD9_INACBG']) ? $dataTindPasien[$z - 1]['KODE_ICD9_INACBG'] : '');
						}

						$procedure = '';
						$drugs = '';
						$investigasi = '';
						$prosthesisi = '';
						$dataCMG = $this->input_diagnosa_jmn_model->dataCMGByNoreg($noReg);
						if ($dataCMG != NULL) {
							if (!empty($dataCMG->KODE_PROCE)) {
								$procedure = $dataCMG->KODE_PROCE;
							}
							if (!empty($dataCMG->KODE_DRUGS)) {
								$drugs = $dataCMG->KODE_DRUGS;
							}
							if (!empty($dataCMG->KODE_INVESTIGASI)) {
								$investigasi = $dataCMG->KODE_INVESTIGASI;
							}
							if (!empty($dataCMG->KODE_PROSTESIS)) {
								$prosthesisi = $dataCMG->KODE_PROSTESIS;
							}
						}

						$user = '';
						if ($WS['SWSSERV_USERNAME'] != NULL) {
							$user = $WS['SWSSERV_USERNAME'];
						}
						$pass = '';
						if ($WS['SWSSERV_PASSWORD'] != NULL) {
							$pass = $WS['SWSSERV_PASSWORD'];
						}
						$noRm = '';
						if ($dataKunjPasien['NORM'] != NULL) {
							$noRm = $dataKunjPasien['NORM'];
						}
						$namaPasien = '';
						if ($dataKunjPasien['NAMA_PASIEN'] != NULL) {
							$namaPasien = $dataKunjPasien['NAMA_PASIEN'];
						}
						$jenisKelamin = '';
						if ($dataKunjPasien['JENIS_KELAMIN'] != NULL) {
							$jenisKelamin = $dataKunjPasien['JENIS_KELAMIN'];
						}
						$tanggalLahir = '';
						if ($dataKunjPasien['TGL_LAHIR'] != NULL) {
							$tanggalLahir = $dataKunjPasien['TGL_LAHIR'];
						}
						$jenisBayar = '';
						if ($dataKunjPasien['CARA_BAYAR_INACBG'] != NULL) {
							$jenisBayar = $dataKunjPasien['CARA_BAYAR_INACBG'];
						}
						$noPeserta = '';
						if ($dataKunjPasien['NO_PESERTA'] != NULL) {
							$noPeserta = $dataKunjPasien['NO_PESERTA'];
						}
						$noSep = '';
						if ($dataKunjPasien['NO_PENJAMINAN'] != NULL) {
							$noSep = $dataKunjPasien['NO_PENJAMINAN'];
						}
						$jenisPerawatan = '';
						if ($dataKunjPasien['JENIS_PERAWATAN'] != NULL) {
							$jenisPerawatan = $dataKunjPasien['JENIS_PERAWATAN'];
						}
						$kelasPerawatan = '';
						if ($jenisPerawatan == '2') {//jika jenis perawatan irj = 2
							$kelasPerawatan = '3';
							$strReport .= '#kelas perawatan 3 irj';
						} else {
							if ($dataKunjPasien['KELAS_INACBG'] != NULL) {
								$kelasPerawatan = $dataKunjPasien['KELAS_INACBG'];
							}
							$strReport .= '#kelas perawatan ' . $kelasPerawatan;
							//cek naik turun kelas
							$naikTurunKelas = $this->input_diagnosa_jmn_model->getNaikTurunKelasKirimInacbg($noReg);
							if ($naikTurunKelas != NULL) {
								$kelasPerawatan = $naikTurunKelas;
								$strReport .= '#naik turun kelas ' . $naikTurunKelas;
							} else {
								$strReport .= '#naik turun kelas null';
							}
						}
						$tglMasuk = dateReverse(tglsekarang());
						if ($dataKunjPasien['TGL_REG'] != NULL) {
							$tglMasuk = $dataKunjPasien['TGL_REG'];
						}
						$tglKeluar = dateReverse(tglsekarang());
						if ($dataKunjPasien['TGL_REG_KELUAR'] != NULL) {
							$tglKeluar = $dataKunjPasien['TGL_REG_KELUAR'];
						}
						$caraKeluar = '5';
						if ($dataKunjPasien['KODE_CARA_KELUAR_INACBG'] != NULL) {
							$caraKeluar = $dataKunjPasien['KODE_CARA_KELUAR_INACBG'];
						}
						if ($jenisPerawatan == '2') {//jika jenis perawatan irj = 2
							if ($this->input_diagnosa_jmn_model->isDiRujukKeIrna($noReg) == TRUE) {
								$caraKeluar = '2';
								$strReport .= '#irj dirujuk irna - cara keluar transfer(2)';
							} else {
								$caraKeluar = '1';
								$strReport .= '#irj - cara keluar home(1)';
							}
						}
						$dokterPJ = '';
						if ($dataKunjPasien['DOKTER_PJ'] != NULL) {
							$dokterPJ = $dataKunjPasien['DOKTER_PJ'];
						}
						$beratLahir = '0';
						if ($dataKunjPasien['BERAT_LAHIR'] != NULL) {
							$beratLahir = $dataKunjPasien['BERAT_LAHIR'];
						}
						$rujukan = '';
						if ($dataKunjPasien['SURAT_RUJUKAN'] != NULL) {
							$rujukan = $dataKunjPasien['SURAT_RUJUKAN'];
						}
						$tarif = $dataKunjPasien['TARIF_RS'];
						if (!empty($jenisBayar)) {
							if (!empty($dokterPJ)) {
								$data_kirim = "user_nm=" . $user . "&user_pw=" . $pass
										. "&norm=" . $noRm . "&nm_pasien=" . $namaPasien . "&jns_kelamin=" . $jenisKelamin
										. "&tgl_lahir=" . $tanggalLahir . "&jns_pbyrn=" . $jenisBayar . "&no_peserta=" . $noSep
										. "&no_sep=" . $noPeserta . "&jns_perawatan=" . $jenisPerawatan . "&kls_perawatan=" . $kelasPerawatan
										. "&tgl_masuk=" . $tglMasuk . "&tgl_keluar=" . $tglKeluar . "&cara_keluar=" . $caraKeluar
										. "&dpjp=" . $dokterPJ . "&berat_lahir=" . $beratLahir . "&tarif_rs=" . $tarif
										. "&srt_rujukan=" . $rujukan . "&bhp=" . "" . "&severity=" . "0" . "&adl=" . "0" . "&spec_proc=" . $procedure . "&spec_dr=" . $drugs
										. "&spec_inv=" . $investigasi . "&spec_prosth=" . $prosthesisi . $diag . $proc;

								$data['url'] = $WS['SWSSERV_ALAMAT_SERVER'] . $data_kirim;
							} else {
								$data['message'] = 'Dokter Penanggung jawab belum di inputkan';
							}
						} else {
							$data['message'] = 'Pasien tidak menggunakan cara bayar inacbg';
						}
					} else {
						$data['message'] = 'Harus menginputkan data diagnosa terlebih dahulu';
					}
				} else {
					$data['message'] = 'Data Pasien dengan No Registrasi ' . $noReg . ' tidak ditemukan';
				}
			} else {
				$data['message'] = 'Setting servis tidak ditemukan';
			}
		} else {
			$data['message'] = 'No Registrasi kosong';
		}
		$data['report'] = $strReport;
		echo json_encode($data);
	}

	public function load_data_tarif_inacbg() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => '',
		);
		if (!empty($_POST['kode_kunjungan']) && !empty($_POST['noreg']) && !empty($_POST['kode_grouper'])) {
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => $_POST['kode_kunjungan'],
				'noreg' => $_POST['noreg'],
				'kode_grouper' => $_POST['kode_grouper']
			);
			$data_result_inacbg = $this->global_pelayanan_model->load_tarif_inacbg($param);
			if ($data_result_inacbg) {
				$response['data'] = $data_result_inacbg;
				$data_result_kelas_tagihan = $this->global_pelayanan_model->load_hitung_kelas_tagihan_inacbg($param);
				if ($data_result_kelas_tagihan) {
					if ($data_result_kelas_tagihan['kode_tingkat_kelas_tagihan'] > $data_result_inacbg['kode_tingkat_kelas_hak']) {
						$response['data']['ket_status_kelas'] = 'Pasien Naik Kelas';
					} else if ($data_result_kelas_tagihan['kode_tingkat_kelas_tagihan'] < $data_result_inacbg['kode_tingkat_kelas_hak']) {
						$response['data']['ket_status_kelas'] = 'Pasien Turun Kelas';
					} else if ($data_result_kelas_tagihan['kode_tingkat_kelas_tagihan'] == $data_result_inacbg['kode_tingkat_kelas_hak']) {
						$response['data']['ket_status_kelas'] = 'Pasien Sesuai Hak';
					}
				}
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function simpan_data_perkiraan_inacbg() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => '',
		);

		if (!empty($_POST['kode_kunjungan']) && !empty($_POST['noreg']) && !empty($_POST['norm']) &&
				!empty($_POST['no_peserta']) && !empty($_POST['kode_grouper'])) {
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => $_POST['kode_kunjungan'],
				'noreg' => $_POST['noreg'],
				'norm' => $_POST['norm'],
				'no_peserta' => $_POST['no_peserta'],
				'kode_grouper' => $_POST['kode_grouper'],
				'tarif' => $_POST['tarif'],
				'kode_user_id' => $this->session->userdata('userid')
			);
			$data_result = $this->global_pelayanan_model->simpan_data_perkiraan_inacbg($param);
			if ($data_result) {
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil disimpan/diubah';
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function load_history_diagnosa_icd10() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['kode_diagnosa'])) {
			$response['msg'] = 'Data tidak ditemukan, silahkan refresh halaman.';
		} else {
			$db = $this->global_pelayanan_model->load_history_diagnosa_icd10($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function load_data_diagnosa_icd10() {
		$response = array(
			'data' => array(),
			'verif_inacbg' => FALSE,
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak ditemukan, silahkan refresh halaman.';
		} else {
			$db_diagnosa = $this->global_pelayanan_model->load_data_diagnosa_icd10($post);
			if ($db_diagnosa) {
				$response['data'] = $db_diagnosa->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
			$db_inacbg = $this->global_pelayanan_model->load_data_verifikasi_inacbg($post);
			if ($db_inacbg) {
				$response['verif_inacbg'] = TRUE;
			}
		}

		echo json_encode($response);
	}

	public function save_coding_diagnosa_icd10() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => '',
			'error' => ''
		);
		if (!empty($_POST['input_general_kode_kunjungan']) && !empty($_POST['input_general_noreg']) && !empty($_POST['input_general_norm'])) {

			$data_verif_inacbg = $this->global_pelayanan_model->load_data_verifikasi_inacbg(array('kode_kunjungan' => $_POST['input_general_kode_kunjungan']));
			if ($data_verif_inacbg) {
				$response['msg'] = 'Data diagnosa tidak dapat disimpan/diubah, sudah dilakukan verifikasi INACBG';
			} else {
				$response['valid'] = true;
				$data = array();
				$i = 0;
				if (isset($_POST['input_transaksi_diagnosa_icd10'])) {
					while ($i < count($_POST['input_transaksi_diagnosa_icd10']) && $response['valid'] === true) {
						$id = $_POST['input_kode_row_icd10'][$i];
						if (intval($_POST['input_kode_status_ubah_icd10'][$id]) === 1 && intval($_POST['input_is_rm_icd10'][$id]) !== 1 &&
								intval($_POST['input_is_klaim_icd10'][$id]) !== 1) {
							if (!empty($_POST['input_tanggal_icd10'][$id]) && !empty($_POST['input_jam_icd10'][$id])) {
								if (!empty($_POST['slct_kode_jenis_diagnosa_icd10'][$id])) {
									if ($_POST['input_ket_icd10'][$id]) {
										$kode_status_ubah = NULL;
										if (!empty($_POST['input_transaksi_diagnosa_icd10'][$i])) {
											if (isset($_POST['cbx_status_batal_icd10'][$id])) {
												$kode_status_ubah = '2'; //kode jika dibatalkan
											} else {
												$kode_status_ubah = '1'; //kode jika diubah
											}
										}
										$data[] = array(
											'DTDAKHIR_ID' => !empty($_POST['input_transaksi_diagnosa_icd10'][$i]) ? ($_POST['input_transaksi_diagnosa_icd10'][$i]) : '',
											'DTDAKHIR_LASTUPDATE' => $_POST['input_tanggal_icd10'][$id] . ' ' . $_POST['input_jam_icd10'][$id],
											'DTDAKHIR_USERUPDATE' => $this->global_user_id,
											'MST_ICD10CD_MICD10_KD' => $_POST['input_kode_icd10'][$id],
											'REF_JNS_DGNS_RJDG_KD' => $_POST['slct_kode_jenis_diagnosa_icd10'][$id],
											// 'DTDAKHIR_NOMR' => $_POST['input_general_norm'],
											'DTDAKHIR_NOMR' => str_pad(str_replace(".", "", $_POST['input_general_norm']), 8, "0", STR_PAD_LEFT),
											'DTDAKHIR_NOREG' => $_POST['input_general_noreg'],
											'TR_KUNJ_PAS_TKPAS_ID' => $_POST['input_general_kode_kunjungan'],
											'DTDAKHIR_JENIS_KASUS' => $_POST['slct_kode_jenis_kasus_icd10'][$id],
											'DTDAKHIR_KET_DIAG' => $_POST['input_ket_icd10'][$id],
											'DTDAKHIR_ISKLAIM' => isset($_POST['input_is_klaim_icd10'][$id]) ? ($_POST['input_is_klaim_icd10'][$id]) : '0',
											'DTDAKHIR_IS_INPUT_IRM' => isset($_POST['input_is_rm_icd10'][$id]) ? ($_POST['input_is_rm_icd10'][$id]) : '0',
											'REF_ALASAN_RALS_KODE' => isset($_POST['slct_kode_alasan_batal_icd10'][$id]) ? ($_POST['slct_kode_alasan_batal_icd10'][$id]) : '',
											'TUMSDIAG_KETERANGAN' => isset($_POST['input_keterangan_batal_icd10'][$id]) ? ($_POST['input_keterangan_batal_icd10'][$id]) : '',
											'TUMSDIAG_STATUS_UBAH' => $kode_status_ubah,
											'TUSKPAS_USERSYS' => $this->global_user_id
										);
									} else {
										$response['valid'] = false;
										$response['msg'] = 'Data tidak valid, silahkan melengkapi keterangan diagnosa';
									}
								} else {
									$response['valid'] = false;
									$response['msg'] = 'Data tidak valid, silahkan melengkapi jenis diagnosa';
								}
							} else {
								$response['valid'] = false;
								$response['msg'] = 'Data tidak valid, silahkan melengkapi tanggal diagnosa';
							}
						}
						$i++;
					}
				}
				$data_result = $this->global_pelayanan_model->save_coding_diagnosa_icd10($data);
				if ($data_result) {
					$response['sukses'] = $data_result['sukses'];
					$response['msg'] = $data_result['msg'];
					$response['error'] = $data_result['error'];
				}
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function saveStopHariRawat() {
		$response = array(
			'sukses' => false,
			'tgl_stop' => '',
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$data = $this->global_pelayanan_model->validasiSimpanStopRawat(array('kode_kunjungan' => $post['kode_kunjungan']))->row();
			$min_date = array();
			$tgl_stop = $post['mstop_ipt_tgl'] . ' ' . $post['mstop_ipt_jam'];
			$tgl_meninggal = !empty($post['is_meninggal']) ? ($post['mstop_ipt_tgl_meninggal'] . ' ' . $post['mstop_ipt_jam_meninggal']) : '';

			if (empty($data->KODE_TRANS_DPJP)) {
				$response['msg'] = 'Data tidak valid, silahkan melengkapi data dokter penanggung jawab.';
			} else {
				if (!empty($data->TGL_REG_KELUAR) && date('Ymd', strtotime($data->TGL_REG_KELUAR)) != date('Ymd', strtotime($tgl_stop))) {
					$response['msg'] = 'Tanggal stop rawat harus sama dengan tanggal registrasi keluar ' . date('d-m-Y', strtotime($data->TGL_REG_KELUAR)) . '.';
					$response['tgl_stop'] = $data->TGL_REG_KELUAR;
				} else if (!empty($data->TGL_REG_KELUAR) && date('YmdHis', strtotime($tgl_stop)) > date('YmdHis', strtotime($data->TGL_REG_KELUAR))) {
					$response['msg'] = 'Tanggal stop rawat tidak boleh lebih besar dari tanggal registrasi keluar ' . $data->TGL_REG_KELUAR . '.';
					$response['tgl_stop'] = $data->TGL_REG_KELUAR;
				} else {
					if (!empty($data->TGL_REG)) {
						array_push($min_date, array('date' => $data->TGL_REG, 'msg' => 'Tanggal stop rawat harus lebih besar atau sama dengan tanggal registrasi ' . $data->TGL_REG . '.'));
					}
					if (!empty($data->TGL_MASUK_RUANG)) {
						array_push($min_date, array('date' => $data->TGL_MASUK_RUANG, 'msg' => 'Tanggal stop rawat harus lebih besar atau sama dengan tanggal mutasi ruang ' . $data->TGL_MASUK_RUANG . '.'));
					}
					if (!empty($data->TGL_PENJUALAN_BRG_MEDIS)) {
						array_push($min_date, array('date' => $data->TGL_PENJUALAN_BRG_MEDIS, 'msg' => 'Tanggal stop rawat harus lebih besar atau sama dengan tanggal penjualan barang medis ' . $data->TGL_PENJUALAN_BRG_MEDIS . '.'));
					}
					if (!empty($data->TGL_PELAYANAN)) {
						array_push($min_date, array('date' => $data->TGL_PELAYANAN, 'msg' => 'Tanggal stop rawat harus lebih besar atau sama dengan tanggal tindakan ' . $data->TGL_PELAYANAN . '.'));
					}
					if (!empty($tgl_meninggal)) {
						array_push($min_date, array('date' => $tgl_meninggal, 'msg' => 'Tanggal stop rawat harus lebih besar atau sama dengan tanggal meninggal ' . $tgl_meninggal . '.'));
					}
					if (!empty($data->TGL_PLY_MENINGGAL) && empty($tgl_meninggal)) {
						array_push($min_date, array('date' => $data->TGL_PLY_MENINGGAL, 'msg' => 'Tanggal stop rawat harus lebih besar atau sama dengan tanggal tindakan ' . $data->TGL_PLY_MENINGGAL . '.'));
					}

					$this_date = date('YmdHis', strtotime($tgl_stop));
					foreach ($min_date as $value) {
						if ($this_date < date('YmdHis', strtotime($value['date']))) {
							$this_date = date('YmdHis', strtotime($value['date']));
							$response['msg'] = $value['msg'];
							$response['tgl_stop'] = $value['date'];
						}
					}
				}

				if (empty($response['msg'])) {
					$db_save = $this->global_pelayanan_model->saveStopHariRawat($post);
					if ($db_save) {
						$response['sukses'] = $db_save['sukses'];
						$response['msg'] = $db_save['msg'];
					}
				}
			}

		}
		echo json_encode($response);
	}

	public function deleteStopHariRawat() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);

		if (!empty($_POST['kode_kunjungan']) && !empty($_POST['noreg']) && !empty($_POST['kode_trans_stop'])) {
			$data_result_ruang = $this->global_pelayanan_model->checkKodeTransRuangRawat(array('idKunjungan' => $_POST['kode_kunjungan']));
			if ($data_result_ruang) {
				$response['valid'] = true;
				$data = array(
					'TSHRWT_ID' => $_POST['kode_trans_stop'],
					'TKPAS_ID' => $_POST['kode_kunjungan'],
					'TMB_NOREG' => $_POST['noreg'],
					'TRRWT_ID' => $data_result_ruang->TRRWT_ID,
					'MST_BED_RWT_MBRWT_KODE' => $data_result_ruang->KODE_BED,
					'IS_GABUNG' => $data_result_ruang->IS_GABUNG
				);
				if ($response['valid']) {
					$data_result = $this->global_pelayanan_model->deleteStopHariRawat($data);
					if ($data_result) {
						$response['sukses'] = $data_result['sukses'];
						$response['msg'] = $data_result['msg'];
					}
				}
			} else {
				$response['msg'] = 'Data ruang rawat tidak ditemukan, silahkan menghubungi administrator IT';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_data_spv() {
		$response = array(
			'valid' => false,
			'is_akses' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['input_user_spv']) && !empty($_POST['input_password_spv'])) {
			$response['valid'] = true;
			$param = array(
				'user' => $this->security->xss_clean($this->input->post('input_user_spv')),
				'password' => $this->security->xss_clean($this->input->post('input_password_spv'))
			);
			$data_result = $this->global_pelayanan_model->loadDataSpv($param);
			if ($data_result) {
				$response['is_akses'] = $data_result['is_akses'];
				$response['data'] = !empty($data_result['data']) ? $data_result['data']->result_array() : array();
				$response['msg'] = $data_result['msg'];
			} else {
				$response['msg'] = 'User tidak mempunyai hak akses';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan mengisikan username & password';
		}
		echo json_encode($response);
	}

	/*
	 * mengambil data default isian pengantar kultur
	 */

	public function load_data_default_kultur() {
		$response = array(
			'data' => NULL,
			'msg' => ''
		);
		if (!empty($_POST['idKunj'])) {
			$idKunjungan = $_POST['idKunj'];
			$data_result = $this->global_pelayanan_model->dataDefaultPengantarKultur($idKunjungan);
			if ($data_result) {
				$response['data'] = $data_result;
			} else {
				$response['msg'] = 'data kunjungan tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, id kunjungan kosong';
		}
		echo json_encode($response);
	}

	/*
	 * mengambil data icd10
	 */

	public function get_data_icd10_by_kode() {
		$response = array(
			'data' => NULL,
			'msg' => ''
		);
		if (!empty($_POST['kode'])) {
			$kode = $_POST['kode'];
			$data_result = $this->global_pelayanan_model->dataIcd10ByKode($kode);
			if ($data_result) {
				$response['data'] = $data_result;
			} else {
				$response['msg'] = 'tidak ditemukan data icd10';
			}
		} else {
			$response['msg'] = 'kode icd10 kosong';
		}
		echo json_encode($response);
	}

	/*
	 * cetak form pengantar kultur
	 */

	public function cetak_form_pengantar_kultur($idKunj) {
		$this->load->library('Pdf');
		echo 'cetak form kultur ' . $idKunj;
	}

	/*
	 * load data jenis sample
	 */

	public function load_options_jenis_sample() {
		$response = array(
			'data' => NULL,
			'msg' => ''
		);
		$dataSample = $this->global_pelayanan_model->dataJenisSample();
		$options = '';
		if ($dataSample !== NULL) {
			if (count($dataSample) > 1) {
				$options .= '<option value="">...</option>';
			}
			foreach ($dataSample as $row) {
				$options .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		} else {
			$options = '<option value="">...</option>';
		}
		$response['data'] = $options;
		echo json_encode($response);
	}

	/*
	 * load data detail jenis sample
	 */

	public function load_options_jenis_detail_sample() {
		$response = array(
			'data' => NULL,
			'msg' => ''
		);
		$options = '';
		if (!empty($_POST['kode'])) {
			$dataSample = $this->global_pelayanan_model->dataDetailJenisSample($_POST['kode']);
			if ($dataSample !== NULL) {
				if (count($dataSample) > 1) {
					$options .= '<option value="">...</option>';
				}
				foreach ($dataSample as $row) {
					$options .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
				}
			} else {
				$options = '<option value="">...</option>';
			}
		} else {
			$options = '<option value="">...</option>';
		}
		$response['data'] = $options;
		echo json_encode($response);
	}

	/*
	 * load data master barang medis
	 */

	public function get_master_barang_medis() {
		$data = array();
		if (!empty($_GET['q'])) {
			$key = $_GET['q'];
			$result = $this->global_pelayanan_model->dataDataBarangMedis($key);
			if ($result != NULL) {
				foreach ($result as $row) {
					$data[] = array(
						"id" => $row->KODE,
						"nama" => $row->NAMA,
						"text" => $row->KODE . ' - ' . $row->NAMA
					);
				}
			} else {
				$data[] = array("id" => '', "nama" => '', "text" => 'tidak mengunakan');
			}
		} else {
			$data[] = array("id" => '', "nama" => '', "text" => 'tidak mengunakan');
		}
		echo json_encode($data);
	}

	/*
	 * data barang medis
	 */

	public function get_data_barang_medis_by_kode() {
		$response = array(
			'data' => NULL,
			'msg' => ''
		);
		if (!empty($_POST['kode'])) {
			$kode = $_POST['kode'];
			$data_result = $this->global_pelayanan_model->dataBarangMedisByKode($kode);
			if ($data_result) {
				$response['data'] = $data_result;
			} else {
				$response['msg'] = 'tidak ditemukan data barang medis';
			}
		} else {
			$response['msg'] = 'kode barang kosong';
		}
		echo json_encode($response);
	}

	/*
	 * load data jenis sample
	 */

	public function load_options_jenis_pemeriksaan_kultur() {
		$response = array(
			'data' => NULL,
			'msg' => ''
		);
		$dataSample = $this->global_pelayanan_model->dataJenisPemeriksaanKultur();
		$options = '';
		if ($dataSample !== NULL) {
			if (count($dataSample) > 1) {
				$options .= '<option value="">...</option>';
			}
			foreach ($dataSample as $row) {
				$options .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
			}
		} else {
			$options = '<option value="">...</option>';
		}
		$response['data'] = $options;
		echo json_encode($response);
	}

	/*
	 * ***************************************************************************        
	 * * BEGIN PART SOURCE CODE WORK ORDER LABU DARAH                           **
	 * * @author restiaka                                                       ** 
	 * ***************************************************************************
	 */

	public function load_sub_instalasi_by_keyword() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_GET['keyword_sub_instalasi'])) {
			$param = array(
				'keyword_sub_instalasi' => $_GET['keyword_sub_instalasi'],
				'kode_parent_instalasi' => $_GET['kode_parent_instalasi']
			);
			$data_result = $this->global_pelayanan_model->load_sub_instalasi_by_keyword($param);
			if ($data_result) {
				foreach ($data_result->result() as $row) {
					$response['data'][] = array(
						"id" => $row->KODE,
						"text" => $row->NAMA
					);
				}
			} else {
				$response['data'] = array('id' => '', 'text' => 'tidak ada data yang cocok');
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response['data']);
	}

	public function load_jenis_darah_by_keyword() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$param = array(
			'keyword' => !empty($_GET['keyword']) ? $_GET['keyword'] : ''
		);
		$data_result = $this->global_pelayanan_model->load_jenis_darah_by_keyword($param);
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$response['data'][] = array(
					"id" => $row->KODE,
					"text" => $row->NAMA
				);
			}
		} else {
			$response['data'] = array('id' => '', 'text' => 'tidak ada data yang cocok');
		}
		echo json_encode($response['data']);
	}

	public function load_master_dokter_unit_instalasi_by_keyword() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_GET['keyword_nama_pegawai'])) {

			$isResiden = !empty($_GET['is_residen']) && (json_decode($_GET['is_residen']) == TRUE) ? TRUE : FALSE;
			if ($isResiden) {
				$param = array(
					'nama_pegawai' => !empty($_GET['keyword_nama_pegawai']) ? ($_GET['keyword_nama_pegawai']) : '',
				);
				$data_result = $this->global_pelayanan_model->loadMstPegResiden($param);
				if ($data_result) {
					foreach ($data_result->result() as $row) {
						$response['data'][] = array(
							"id" => $row->KODE,
							"text" => $row->NAMA
						);
					}
				} else {
					$response['data'][] = array('id' => '', 'text' => $_GET['keyword_nama_pegawai']);
				}
			} else {
				$param = array(
					'keyword_nama_pegawai' => !empty($_GET['keyword_nama_pegawai']) ? ($_GET['keyword_nama_pegawai']) : '',
					'kode_unit_instalasi' => !empty($_GET['kode_unit_instalasi']) ? ($_GET['kode_unit_instalasi']) : '',
					'tanggal_registrasi' => !empty($_GET['tanggal_registrasi']) ? ($_GET['tanggal_registrasi']) : '',
					'kode_kunjungan' => !empty($_GET['kode_kunjungan']) ? ($_GET['kode_kunjungan']) : ''
				);
				$data_result = $this->global_pelayanan_model->load_general_mapping_pelaksana_dokter($param);
				if ($data_result) {
					foreach ($data_result->result() as $row) {
						$response['data'][] = array(
							"id" => $row->KODE_PEGAWAI,
							"text" => $row->NAMA_PEGAWAI_LENGKAP
						);
					}
				} else {
					$response['data'][] = array('id' => '', 'text' => $_GET['keyword_nama_pegawai']);
				}
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response['data']);
	}

	/*
	 * mengambil data order penunjang
	 */

	public function load_data_wo_penunjang() {
		$response = array(
			'data' => null,
			'msg' => ''
		);
		if (!empty($_POST['idKunj'])) {
			$idKunj = $_POST['idKunj'];
			$param = array(
				'ID_KUNJ_PERUJUK' => $idKunj
			);
			$dataWo = $this->global_pelayanan_model->dataWoPenunjangByPerujuk($param);
			if (!empty($dataWo)) {
				$response['data'] = $dataWo;
			} else {
				$response['msg'] = 'Tidak ada data order penunjang';
			}
		} else {
			$response['msg'] = 'Identitas kunjungan kosong';
		}
		echo json_encode($response);
	}

	/*
	 * mengambil data order penunjang
	 */

	public function load_data_wo_penunjang_by_id() {
		$response = array(
			'data' => null,
			'data_detail' => null,
			'options_instalasi' => null,
			'msg' => ''
		);
		if (!empty($_POST['idWo'])) {
			$idWo = $_POST['idWo'];
			$param = array(
				'ID_WO' => $idWo
			);
			$dataWo = $this->global_pelayanan_model->dataWoPenunjangByPerujuk($param);
			if (!empty($dataWo)) {
				$dataOrder = $dataWo[0];
				$response['data'] = $dataOrder;
				$response['data_detail'] = $this->global_pelayanan_model->dataDetWoPenunjangById($idWo);

				$dataDetailInstalasi = $this->global_pelayanan_model->dataDetailInstalasiWoPenunjang($dataOrder->KODE_INSTALASI);
				$optionsInstalasi = '';
				if (!empty($dataDetailInstalasi)) {
					if (count($dataDetailInstalasi) > 1) {
						$optionsInstalasi .= '<option value="">...</option>';
					}
					foreach ($dataDetailInstalasi as $row) {
						$optionsInstalasi .= '<option value="' . $row->KODE . '">' . $row->NAMA . '</option>';
					}
				} else {
					$optionsInstalasi .= '<option value="">...</option>';
				}
				$response['options_instalasi'] = $optionsInstalasi;
			} else {
				$response['msg'] = 'Tidak ditemukan data order penunjang';
			}
		} else {
			$response['msg'] = 'Identitas order kosong';
		}
		echo json_encode($response);
	}

	/*
	 * proses simpan data wo penunjang
	 */

	public function proses_simpan_wo_penunjang() {
		$response = array(
			'idTransWo' => null,
			'status' => FALSE,
			'msg' => ''
		);

		$wo = !empty($_POST['wo']) ? $_POST['wo'] : NULL;
		$this->form_validation->set_rules('wo[idKunjAsalWoPenunjang]', 'Kunjungan Asal', 'required');
		if (empty($wo['idTransWoPenunjang'])) {
			$this->form_validation->set_rules('wo[instalasiWoPenunjang]', 'Instalasi tujuan', 'required');
			$this->form_validation->set_rules('wo[detailInstalasiWoPenunjang]', 'Detail instalasi tujuan', 'required');
		}
		$this->form_validation->set_rules('wo[tanggalOrderWoPenunjang]', 'Tanggal Order', 'required');
		$this->form_validation->set_rules('wo[jamOrderWoPenunjang]', 'Jam Order', 'required');
		if ($this->form_validation->run() == TRUE) {
			$userId = $this->session->userdata('userid');
			$idTransWo = !empty($wo['idTransWoPenunjang']) ? $wo['idTransWoPenunjang'] : NULL;
			$idKunjAsal = !empty($wo['idKunjAsalWoPenunjang']) ? $wo['idKunjAsalWoPenunjang'] : NULL;
			$detailInstalasi = !empty($wo['detailInstalasiWoPenunjang']) ? $wo['detailInstalasiWoPenunjang'] : NULL;
			$tglOrder = !empty($wo['tanggalOrderWoPenunjang']) ? $wo['tanggalOrderWoPenunjang'] : NULL;
			$jamOrder = !empty($wo['jamOrderWoPenunjang']) ? $wo['jamOrderWoPenunjang'] : NULL;
			$waktuOrder = $tglOrder . ' ' . $jamOrder;

			$dataOrder['wo'] = array(
				'TWPEN_ID' => $idTransWo,
				'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunjAsal,
				'MST_UNIT_INSTALASI_MINS_KODE' => $detailInstalasi,
				'TWPEN_USERUPDATE' => $userId,
				'TWPEN_TGL_ORDER' => $waktuOrder
			);
			$dataOrder['detail'] = array();
			if (!empty($_POST['detail'])) {
				$detailWo = $_POST['detail'];
				for ($i = 0; $i < count($detailWo); $i++) {
					$dataOrder['detail'][] = array(
						'TDWPEN_ID' => !empty($detailWo[$i]['ID_DET_WO']) ? $detailWo[$i]['ID_DET_WO'] : NULL,
						'MST_PRODUK_MPRO_KODE' => !empty($detailWo[$i]['KODE_PRODUK']) ? $detailWo[$i]['KODE_PRODUK'] : NULL,
						'TDWPEN_ISCITO' => !empty($detailWo[$i]['IS_CITO']) ? $detailWo[$i]['IS_CITO'] : '0',
						'TDWPEN_QTY' => !empty($detailWo[$i]['QTY']) ? $detailWo[$i]['QTY'] : '1',
						'TDWPEN_HARGA' => !empty($detailWo[$i]['TARIF']) ? $detailWo[$i]['TARIF'] : 0,
						'REF_GRUP_TIND_PEN_RGTPEN_KODE' => !empty($detailWo[$i]['KODE_GROUP']) ? $detailWo[$i]['KODE_GROUP'] : NULL
					);
				}
			}
			if (!empty($dataOrder['detail'])) {
				$this->load->model('registrasi/reg_rawat_jalan_model');
				$dataXml = $this->reg_rawat_jalan_model->arrayToXML($dataOrder);
				$response['xml'] = $dataXml;
				$save = $this->reg_rawat_jalan_model->execProcedureXml('PACK_WO_PENUNJANG.P_SIMPAN', $dataXml, array('idTransWo', 'status', 'report'));
				if ($save['status'] == 1) {
					$response['status'] = TRUE;
					$response['idTransWo'] = $save['idTransWo'];
					$response['msg'] = 'Proses simpan berhasil';
				} else {
					$response['status'] = FALSE;
					$response['msg'] = 'Proses simpan gagal';
				}
				$response['report'] = $save;
			} else {
				$response['msg'] = 'Mohon isikan detail tindakan';
			}
		} else {
			$response['msg'] = validation_errors();
		}
		echo json_encode($response);
	}

	/*
	 * proses batal wo penunjang
	 */

	public function proses_batal_wo_penunjang() {
		$response = array(
			'status' => FALSE,
			'idKunjAsal' => NULL,
			'msg' => ''
		);
		$this->form_validation->set_rules('idTransBatalWoPenunjang', 'Id Wo', 'required');
		$this->form_validation->set_rules('idKunjAsalBatalWoPenunjang', 'Kunjungan Asal', 'required');
		$this->form_validation->set_rules('alasanBatalWoPenunjang', 'Alasan Batal', 'required');
		$this->form_validation->set_rules('keteranganBatalWoPenunjang', 'Keterangan Batal', 'required');
		if ($this->form_validation->run() == TRUE) {
			$idKunjAsal = $_POST['idKunjAsalBatalWoPenunjang'];
			$dataBatal = array(
				'TWPEN_ID' => $_POST['idTransBatalWoPenunjang'],
				'TRANS_KUNJ_PASIEN_TKPAS_ID' => $idKunjAsal,
				'REF_ALASAN_RALS_KODE' => $_POST['alasanBatalWoPenunjang'],
				'TWPEN_KET_BATAL' => !empty($_POST['keteranganBatalWoPenunjang']) ? $_POST['keteranganBatalWoPenunjang'] : NULL
			);
			$proses = $this->global_pelayanan_model->batalWoPenunjang($dataBatal);
			$response['report'] = $proses;
			if ($proses['status'] == TRUE) {
				$response['status'] = TRUE;
				$response['idKunjAsal'] = $idKunjAsal;
				$response['msg'] = 'Proses batal wo berhasil';
			} else {
				$response['status'] = FALSE;
				$response['idKunjAsal'] = $idKunjAsal;
				$response['msg'] = $proses['message'];
			}
		} else {
			$response['msg'] = validation_errors();
		}
		echo json_encode($response);
	}

	/*
	 * cetak label wo
	 */

	public function proses_cetak_label_wo_penunjang() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Proses cetak gagal.',
			'report' => ''
		);
		$this->form_validation->set_rules('idTrans', 'Id Wo', 'required');
		$this->form_validation->set_rules('idKunjAsal', 'Id kunjungan asal', 'required');
		$this->form_validation->set_rules('qty', 'qty', 'required');
		if ($this->form_validation->run() == TRUE) {
			$this->load->model('pelayanan_penunjang/reg_penunjang_model');
			$this->load->helper('penunjang_helper');

			$idWo = $_POST['idTrans'];
			$idKunjAsal = $_POST['idKunjAsal'];
			$qty = $_POST['qty'];
			$kodeCetak = '7'; //kode cetak label
			$IP = $_SERVER["REMOTE_ADDR"];
			$dataSample = NULL;
			if (!empty($_POST['isAuto']) && $_POST['isAuto'] == '1') {
				$dataSample = $this->global_pelayanan_model->dataCetakBarcodeSampleTabung($idWo);
			}

			$isiCetak = '';
			$printer = $this->getKodePrinterByKodeCetakDok($IP, $kodeCetak, true);
			if ($printer != 0) {
				$kodePrinter = $printer['kode_printer'];
				$kodeJenisPrinter = !empty($printer['jenis_printer']) ? $printer['jenis_printer'] : '0';
				if (!empty($kodePrinter)) {
					$dataCetak = $this->global_pelayanan_model->dataCetakLabelWoPenunjang($idWo, $idKunjAsal);
					if (!empty($dataCetak)) {
						$isUnit = $dataCetak->IS_UNIT;
						$sampleID = !empty($dataCetak->NO_SAMPLE) ? $dataCetak->NO_SAMPLE : '-';
						$sampleIDNonA = $sampleID;
						if (substr($sampleID, strlen($sampleID) - 1, 1) == 'A') {
							$sampleIDNonA = substr($sampleID, 0, strlen($sampleID) - 1); //tidak ada A lagi
						}
						$sampleIDRS = !empty($dataCetak->NO_SAMPLE_RS) ? substr($dataCetak->NO_SAMPLE_RS, 0, 11) : '-';
						$noRm = !empty($dataCetak->NO_RM) ? $dataCetak->NO_RM : '-';
						$strNama = !empty($dataCetak->NAMA_PASIEN) ? str_replace('`', "'", $dataCetak->NAMA_PASIEN) : '-';
						$nama = substr($strNama, 0, 20);
						$strTglReg = !empty($dataCetak->TGL_ORDER) ? $dataCetak->TGL_ORDER : '-';
						$tglReg = substr($strTglReg, 0, 16);
						$strTglLahir = 'Lahir:' . $dataCetak->TGL_LAHIR . '';
						$tglLahir = substr($strTglLahir, 0, 21);
						$labelNama = 'SOD';
						if(substr($dataCetak->KODE_INSTALASI, 0, 4) == '0407'){
							$labelNama = 'RAD';
						}
						if (strtolower(substr($noRm, 0, 1)) != 'x') {
							if ($isUnit == '1') {
								$isiCetak = "" . $sampleIDNonA . "#".$labelNama.":" . substr($sampleIDNonA, 0, 5) . "." . substr($sampleIDNonA, 5, 1) . "." . substr($sampleIDNonA, 6) . "#RS:" . $sampleIDRS . "#RM:" . setRmSeparator($noRm) . "#" . $tglReg . "#" . $nama . "#" . $tglLahir;
							} else {
								$isiCetak = "" . $sampleIDNonA . "#".$labelNama.":" . substr($sampleIDNonA, 0, 5) . "." . substr($sampleIDNonA, 5, 1) . "" . substr($sampleIDNonA, 6) . "#RS:" . $sampleIDRS . "#RM:" . setRmSeparator($noRm) . "#" . $tglReg . "#" . $nama . "#" . $tglLahir;
							}
							$isiCetakSimpan = str_replace("'", "''", $isiCetak);
							$newCetak = array(
								'TCDOK_RCDOK_KODE' => $kodeCetak,
								'TCDOK_TKPAS_ID' => $dataCetak->ID_KUNJ_ASAL,
								'TCDOK_NOREG' => $dataCetak->NO_REG_ASAL,
								'TCDOK_MR' => $dataCetak->NO_RM,
								'TCDOK_USERUPDATE' => $this->session->userdata('userid'),
								'TCDOK_NORESEP' => NULL,
								'TCDOK_NOFAKTUR' => NULL,
								'TCDOK_IS_SUKSES' => '0',
								'TCDOK_IP_COMP_PEMINTA' => $IP,
								'TCDOK_ISI_CETAK' => $isiCetakSimpan,
								'REF_PRINTER_RPRINT_KODE' => $kodePrinter,
								'TCDOK_JML_CETAK' => $qty
							);
							if ($this->reg_penunjang_model->addTransCetakDokLabel($newCetak) == TRUE) {
								$ret = '';
								if ($printer == '0') {
									$response['status'] = FALSE;
									$response['msg'] = 'Proses cetak gagal';
								} else {
									$isCetakLabelA = $this->global_pelayanan_model->cekSampleWoPenunjangA($idWo);
									//pilih jenis printer
									//$jenisPrinter = $dataCetak->JENIS_PRINTER;
									if(empty($dataSample)){
										$isiCetak = '';
										if ($isUnit == '1') {
											$isiCetak = '' . $sampleIDNonA . '#'.$labelNama.':' . substr($sampleIDNonA, 0, 5) . '.' . substr($sampleIDNonA, 5, 1) . '.' . substr($sampleIDNonA, 6) . '#RS:' . $sampleIDRS . '#RM:' . setRmSeparator($noRm) . '#' . $tglReg . '#' . $nama . '#' . $tglLahir;
										} else {
											$isiCetak = '' . $sampleIDNonA . '#'.$labelNama.':' . substr($sampleIDNonA, 0, 5) . '.' . substr($sampleIDNonA, 5, 1) . '' . substr($sampleIDNonA, 6) . '#RS:' . $sampleIDRS . '#RM:' . setRmSeparator($noRm) . '#' . $tglReg . '#' . $nama . '#' . $tglLahir;
										}
										if ($kodeJenisPrinter == '1') {
											for ($i = 0; $i < intval($qty); $i++) {
												if ($sudahCetakLabelA == FALSE && $isCetakLabelA == TRUE) {
													$strContentCetak .= LabelSIDTSC($isiCetak, 'A');
													$sudahCetakLabelA = TRUE;
												}
												$strContentCetak .= LabelSIDTSC($isiCetak, '');
											}
										}else if ($kodeJenisPrinter == '3') {
											for ($i = 0; $i < (intval($qty)/2); $i++) {
												if ($sudahCetakLabelA == FALSE && $isCetakLabelA == TRUE) {
													$strContentCetak .= LabelSIDTSCDouble($isiCetak,'A');
													$sudahCetakLabelA = TRUE;
												}
												$strContentCetak .= LabelSIDTSCDouble($isiCetak, '');
											}
										}else{
											for ($i = 0; $i < (intval($qty)/2); $i++) {
												if ($sudahCetakLabelA == FALSE && $isCetakLabelA == TRUE) {
													$strContentCetak .= LabelSID($isiCetak, 'A');
													$sudahCetakLabelA = TRUE;
												}
												$strContentCetak .= LabelSID($isiCetak, '');
											}
										}
										$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $strContentCetak);
										$response['report'] = $ret . '#ip:' . $printer['ip_printer'] . '#nama:' . $printer['nama_printer'] . '##';
										$response['status'] = TRUE;
										$response['msg'] = 'Proses cetak berhasil';
									}else{
										$strContentCetak = '';
										$sudahCetakLabelA = FALSE;
										foreach ($dataSample as $item) {
											$isiCetak = '';
											if ($isUnit == '1') {
												$isiCetak = '' . $sampleIDNonA . '#'.$labelNama.':' . substr($sampleIDNonA, 0, 5) . '.' . substr($sampleIDNonA, 5, 1) . '.' . substr($sampleIDNonA, 6) . '#RS:' . $sampleIDRS . '#RM:' . setRmSeparator($noRm) . '#' . $tglReg . '#' . $nama . '#' . $tglLahir;
											} else {
												$isiCetak = '' . $sampleIDNonA . '#'.$labelNama.':' . substr($sampleIDNonA, 0, 5) . '.' . substr($sampleIDNonA, 5, 1) . '' . substr($sampleIDNonA, 6) . '#RS:' . $sampleIDRS . '#RM:' . setRmSeparator($noRm) . '#' . $tglReg . '#' . $nama . '#' . $tglLahir;
											}

											if ($kodeJenisPrinter == '1') {
												for ($i = 0; $i < intval($qty); $i++) {
													if ($sudahCetakLabelA == FALSE && $isCetakLabelA == TRUE) {
														//$strContentCetak .= $this->LabelSIDTSC($isiCetak, 'A');
														$sudahCetakLabelA = TRUE;
													}
													$strContentCetak .= LabelSIDTSC($isiCetak, '', $item->LABEL_TS, $item->LABEL_TINDAKAN, $item->KODE_ADD, $item->IS_CITO);
												}
											}else if ($kodeJenisPrinter == '3') {
												for ($i = 0; $i < (intval($qty)/2); $i++) {
													if ($sudahCetakLabelA == FALSE && $isCetakLabelA == TRUE) {
														//$strContentCetak .= LabelSIDTSCDouble($isiCetak,'A');
														$sudahCetakLabelA = TRUE;
													}
													$strContentCetak .= LabelSIDTSCDouble($isiCetak, '', $item->LABEL_TS, $item->LABEL_TINDAKAN, $item->KODE_ADD, $item->IS_CITO);
												}
											}else{
												for ($i = 0; $i < (intval($qty)/2); $i++) {
													if ($sudahCetakLabelA == FALSE && $isCetakLabelA == TRUE) {
														//$strContentCetak .= LabelSID($isiCetak, 'A');
														$sudahCetakLabelA = TRUE;
													}
													$strContentCetak .= LabelSID($isiCetak, '', $item->LABEL_TS, $item->LABEL_TINDAKAN, $item->KODE_ADD, $item->IS_CITO);
												}
											}
										}
										$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $strContentCetak);
										$response['report'] = $ret . '#ip:' . $printer['ip_printer'] . '#nama:' . $printer['nama_printer'] . '##';

										$response['status'] = TRUE;
										$response['msg'] = 'Proses cetak berhasil';
									}
								}
							} else {
								$response['status'] = FALSE;
								$response['msg'] = "Proses cetak label gagal";
							}
						} else {
							$response['status'] = FALSE;
							$response['msg'] = "Pasien Luar (langsung) tidak cetak Label";
						}
					} else {
						$response['msg'] = "Detail tindakan ditemukan";
					}
				} else {
					$response['msg'] = 'Printer tidak di temukan, Hubungi Adminstrator';
				}
			} else {
				$response['msg'] = 'Belum ada Seting Printer';
			}
		} else {
			$response['msg'] = validation_errors();
		}
		echo json_encode($response);
	}

	public function load_options_poli_wo_penunjang() {
		$response = array(
			'data' => NULL,
			'msg' => ''
		);
		$kode = $_POST['kode'];
		$instalasi = !empty($_POST['params']) && !empty($_POST['params']['mins_kode']) ? $_POST['params']['mins_kode'] : NULL;
		$data = $this->global_pelayanan_model->dataInstalasiWoPenunjang($kode, $instalasi);
		if (!empty($data)) {
			$response['data'] = $data;
		} else {
			$response['msg'] = 'Tidak ditemukan mapping tujuan work order, silahkan hubungi Administrator';
		}
		echo json_encode($response);
	}

	public function load_options_detailpoli_wo_penunjang() {
		$response = array(
			'data' => NULL,
			'msg' => ''
		);
		if (!empty($_POST['kode'])) {
			$kode = $_POST['kode'];
			$instalasi = !empty($_POST['params']) && !empty($_POST['params']['mins_kode']) ? $_POST['params']['mins_kode'] : NULL;
			$data = $this->global_pelayanan_model->dataDetailInstalasiWoPenunjang($kode);
			if (!empty($data)) {
				$response['data'] = $data;
				$response['data_default'] = $this->global_pelayanan_model->mapDefaultInstalasiWop($instalasi);
			} else {
				$response['msg'] = 'Tidak ditemukan data detail instalasi';
			}
		} else {
			$response['msg'] = 'kode instalasi kosong';
		}
		echo json_encode($response);
	}

	public function load_ref_keadaan_keluar() {
		$response = array(
			'valid' => true,
			'data' => array(),
			'msg' => ''
		);
		$data_result = $this->global_pelayanan_model->loadRefKeadaanKeluar($this->input->post());
		if ($data_result) {
			$response['data'] = $data_result->result_array();
		} else {
			$response['msg'] = 'Data tidak ditemukan';
		}

		echo json_encode($response);
	}

	public function load_mst_peg_residen() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);
		$start = 0;
		if ($_GET['page'] !== '1') {
			$start = intval($_GET['page']) * intval($_GET['jml']);
		} else {
			$start = intval($_GET['page']);
		}
		$data_result = $this->global_pelayanan_model->loadMstPegResiden($this->input->get());
		if ($data_result) {
			$data_residen = $data_result->result_array();
			$response['total_count'] = count($data_residen);
			$residen = array_slice($data_residen, ($start - 1), $_GET['jml']);
			foreach ($residen as $value) {
				$response['items'][] = array(
					"id" => $value['KODE'],
					"text" => $value['NAMA'] . ' - ' . $value['NAMA_SMF'],
					"kode_smf" => !empty($value['KODE_SMF']) ? $value['KODE_SMF'] : '',
					"nama_smf" => !empty($value['NAMA_SMF']) ? $value['NAMA_SMF'] : '',
				);
			}
		}
		echo json_encode($response);
	}

	public function default_tgl_tindakan_operasi() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;
			$data_result = $this->global_pelayanan_model->defaultTglTindakanOperasi($this->input->post());
			if ($data_result) {
				$response['data'] = $data_result->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_trans_divisi() {
		$response = array(
			'valid' => true,
			'transaksi' => array(),
			'master' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;
			$transaksi = $this->global_pelayanan_model->loadTransDivisiPasien(array('kode_kunjungan' => $_POST['kode_kunjungan']));
			if ($transaksi) {
				$response['transaksi'] = $transaksi->result_array();
			}

			if (!empty($_POST['kode_unit'])) {
				$master = $this->global_pelayanan_model->loadMstDivisi(array('kode_unit' => $_POST['kode_unit']));
				if ($master) {
					$response['master'] = $master->result_array();
				}
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_mst_divisi() {
		$response = array(
			'valid' => true,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$data = $this->global_pelayanan_model->loadMstDivisi($post);
		if ($data) {
			$response['data'] = $data->result_array();
		} else {
			$response['msg'] = 'Data tidak ditemukan';
		}
		echo json_encode($response);
	}

	public function getMstDivisiSelect(){
		$get = $this->input->get();
		if(empty($get['kode_unit'])){
			$response[] = array("id" => '', "text" => 'Data tidak valid.');
		}else{
			$db = $this->global_pelayanan_model->loadMstDivisi($this->input->get());
			if($db){
				foreach ($db->result() as $key => $value) {
					$response[] = array("id" => $value->KODE, "text" => $value->NAMA);
				}
			}else{
				$response[] = array("id" => '', "text" => 'Tidak ada data yang cocok.');
			}
		}
		echo json_encode($response);
	}

	public function save_trans_divisi() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		if (!empty($_POST['data']) || !empty($_POST['hapus_divisi'])) {
			$response['valid'] = true;
			$data_result = $this->global_pelayanan_model->saveTransDivisi($this->input->post());
			if ($data_result) {
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil disimpan/diubah';
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid, tidak ada data yang disimpan/diubah';
		}
		echo json_encode($response);
	}

	public function validasi_tgl_kondisi_akhir() {
		$response = array(
			'data' => array(
				'tgl' => ''
			),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_kunjungan'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->global_pelayanan_model->validasiSaveKondisiAkhir($post);
			if($db){
				$db = $db->row();
				$exp_tgl_reg = explode(" ", $db->TGL_REG);
				$exp_tgl_keluar = explode(" ", $post['tgl_keluar']);
				$response['data']['tgl'] = $post['tgl_keluar'];

				$jml_hari = abs(round((strtotime($exp_tgl_keluar[0]) - strtotime($exp_tgl_reg[0])) / 86400)); 
				$tgl_reg = DateTime::createFromFormat('d-m-Y H:i:s', $db->TGL_REG);
				$tgl_keluar = DateTime::createFromFormat('d-m-Y H:i:s', $post['tgl_keluar']);

				if($db->KODE_PELAYANAN == JNS_PLY_JALAN && $exp_tgl_reg[0] != $exp_tgl_keluar[0]){
					$response['msg'] .= 'Tanggal kondisi akhir harus sesuai dengan tanggal registrasi.';
					$response['data']['tgl'] = $db->TGL_REG;
				}else if($db->KODE_PELAYANAN == JNS_PLY_DARURAT && $jml_hari > 2){
					$response['msg'] .= 'Tanggal kondisi akhir maksimal 2 hari setelah tanggal registrasi.';
					$response['data']['tgl'] = $db->TGL_REG;
					//$response['data']['tgl'] = date('d-m-Y H:i:s', strtotime((dateReverse($exp_tgl_reg[0]).' '.$exp_tgl_reg[1]) . ' +2 day'));
				}else if(!empty($db->TGL_TINDAKAN_MAX)){
					$tgl_max = DateTime::createFromFormat('d-m-Y H:i:s', $db->TGL_TINDAKAN_MAX);
					if ($tgl_keluar->format('YmdHi') < $tgl_max->format('YmdHi')) {
						$response['data']['tgl'] = $db->TGL_TINDAKAN_MAX;
						$response['msg'] .= 'Tanggal kondisi akhir harus lebih besar dari tanggal tindakan terakhir ('.$db->TGL_TINDAKAN_MAX.').' ;
					}
				}
			}
		}
		echo json_encode($response);
	}

	public function load_mst_idi() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);

		$start = 0;
		$start = intval($_GET['page']);

		if ($_GET['page'] !== '1') {
			$start = intval($_GET['page']) * intval($_GET['jml']);
		}
		$data_result = $this->global_pelayanan_model->loadMstIdi(array(
			'kode_nama' => isset($_GET['kode_nama']) ? $_GET['kode_nama'] : '',
			'tgl_tindakan' => isset($_GET['tgl_tindakan']) ? $_GET['tgl_tindakan'] : '',
			'kode_produk' => isset($_GET['kode_produk']) ? $_GET['kode_produk'] : ''
		));
		if ($data_result) {
			$data = $data_result->result_array();
			$data_paging = array_slice($data, ($start - 1), $_GET['jml']);
			$response['total_count'] = count($data);
			foreach ($data_paging as $value) {
				$response['items'][] = array(
					"id" => $value['KODE'],
					"text" => $value['KODE_APP'] . ' - ' . $value['NAMA']
				);
			}
		} else {
			$response['items'] = array('id' => '', 'text' => 'tidak ada data yang cocok');
		}
		echo json_encode($response);
	}

	public function load_mst_unit_select2() {
		$response = array(
			'valid' => true,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_GET['kode_pelayanan'])) {
			$param = array(
				'kode_pelayanan' => $_GET['kode_pelayanan'],
				'kode_level' => $_GET['kode_level'],
				'kode_unit' => '',
				'nama_unit' => $_GET['nama_unit']
			);
			if ($_GET['kode_pelayanan'] == JNS_PLY_PENUNJANG) {
				$param['kode_unit'] = explode(',', getKonstantaString('combo_penunjang'));
			}
			$data_result = $this->global_pelayanan_model->mst_unit_inst_without_session($param);
			if ($data_result) {
				foreach ($data_result->result() as $value) {
					$response['data'][] = array('id' => $value->KODE_UNIT_INSTALASI, 'text' => $value->NAMA_UNIT_INSTALASI);
				}
			}
		} else {
			$response['data'] = array('id' => '', 'text' => '');
		}
		echo json_encode($response['data']);
	}

	public function load_mst_residen_select2() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);

		$get = $this->input->get();
		$start = 0;

		if ($get['page'] !== '1') {
			$start = intval($get['page']) * intval($get['jml']);
		} else {
			$start = intval($get['page']);
		}

		$result = $this->global_pelayanan_model->loadMstPegResiden($this->input->get());
		if ($result) {
			$data = $result->result_array();
			$response['total_count'] = count($data);

			$data = array_slice($data, ($start - 1), $get['jml']);
			foreach ($data as $value) {
				$response['items'][] = array(
					"id" => $value['KODE'],
					"text" => $value['NAMA']
				);
			}
		}

		echo json_encode($response);
	}

	public function header_mnt_penunjang() {
		$response = array(
			'valid' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$response['valid'] = TRUE;
			$data = $this->global_pelayanan_model->headerMntPenunjang($post);
			if ($data) {
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function load_mnt_penunjang() {
		$response = array(
			'valid' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$response['valid'] = TRUE;
			$header = $this->global_pelayanan_model->headerMntPenunjang($post);
			$resume_produk = $this->global_pelayanan_model->loadResumeGroupByProdukMntPenunjang($post);
			$resume_produk_tgl = $this->global_pelayanan_model->loadResumeGroupByProdukTglMntPenunjang($post);
			if ($resume_produk) {
				foreach ($resume_produk->result() as $row => $value) {
					$response['data'][$value->KODE_PRODUK] = $value;
					foreach ($header->result() as $vh) {
						$response['data'][$value->KODE_PRODUK]->TANGGAL[$vh->TANGGAL_LENGKAP] = 0;
					}
				}
				if ($resume_produk_tgl) {
					foreach ($resume_produk_tgl->result() as $row => $value) {
						$response['data'][$value->KODE_PRODUK]->TANGGAL[$value->TANGGAL] = $value->JML;
					}
				}
			}
			$response['data'] = array_values($response['data']);
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function load_wo_mnt_penunjang() {
		$response = array(
			'valid' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$response['valid'] = TRUE;
			$data = $this->global_pelayanan_model->loadWoMntPenunjang($post);
			if ($data) {
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function load_detail_wo_mnt_penunjang() {
		$response = array(
			'valid' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['kode_transaksi'])) {
			$response['valid'] = TRUE;
			$data = $this->global_pelayanan_model->loadDetailWoMntPenunjang($post);
			if ($data) {
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function load_instalasi_operasi() {
		$response = array(
			'valid' => TRUE,
			'data' => array(),
			'msg' => ''
		);
		$data = $this->global_pelayanan_model->loadInstalasiOperasi($this->input->post());
		if ($data) {
			$response['data'] = $data->result_array();
		} else {
			$response['msg'] = 'Data tidak ditemukan.';
		}
		echo json_encode($response);
	}

	public function get_map_pelaksana_dokter_select2() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);

		$post = $this->input->get();
		$post['jml'] = isset($post['jml']) ? $post['jml'] : 30;
		$post['page'] = isset($post['page']) ? $post['page'] : 1;
		$post['is_presensi'] = isset($post['is_presensi']) ? $post['is_presensi'] : '1';

		$start = intval($post['page']);
		if ($post['page'] != '1') {
			$start = intval($post['page']) * intval($post['jml']);
		}

		$db = $this->global_pelayanan_model->getMapPelaksanaDokter($post);
		if ($db) {
			$response['total_count'] = $db->num_rows;
			$db = array_slice($db->result(), ($start - 1), $post['jml']);
			foreach ($db as $value) {
				if (empty($post['is_presensi'])) {
					$value->MSG = '';
					$value->COLOR = '';
					$value->IS_ABSEN = '1';
				}
				$response['items'][] = array(
					"id" => $value->KODE_PEGAWAI,
					"text" => $value->NAMA_PEGAWAI_LENGKAP,
					"nama_pegawai" => $value->NAMA_PEGAWAI,
					"is_sip" => $value->IS_SIP,
					"is_aktif_sip" => $value->IS_AKTIF_SIP,
					"kode_unit_dokter" => !empty($value->KODE_UNIT_DOKTER) ? $value->KODE_UNIT_DOKTER : '',
					"is_absen" => $value->IS_ABSEN,
					"color" => $value->COLOR,
					"msg" => !empty($value->MSG) ? $value->MSG : '',
					"kode_smf" => $value->KODE_SMF,
					"kode_smf_lain" => $value->KODE_SMF_LAIN
				);
			}
		}

		echo json_encode($response);
	}

	public function get_map_pelaksana_dokter() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		$post['is_presensi'] = isset($post['is_presensi']) ? $post['is_presensi'] : '1';

		if (empty($post['kode_formasi'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$data = $this->global_pelayanan_model->getMapPelaksanaDokter($post);
			if ($data) {
				foreach ($data->result() as $value) {
					$value->MSG = !empty($value->MSG) ? $value->MSG : '';
					$value->KODE_SMF = !empty($value->KODE_SMF) ? $value->KODE_SMF : '';
					$value->KODE_SMF_LAIN = !empty($value->KODE_SMF_LAIN) ? $value->KODE_SMF_LAIN : '';
					if (empty($post['is_presensi'])) {
						$value->MSG = '';
						$value->COLOR = '';
						$value->IS_ABSEN = '1';
					}
					$response['data'][] = $value;
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}

		echo json_encode($response);
	}

	public function get_map_pelaksana_divisi() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->global_pelayanan_model->loadTransDivisiPasien($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}

		echo json_encode($response);
	}

	public function get_map_pelaksana_formasi() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		$post['kode_formasi'] = '';
		$post['kode_map_tenaga_kerja'] = '';

		if (empty($post['kode_produk'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db_produk = $this->global_pelayanan_model->load_general_mapping_by_produk($post);
			if ($db_produk) {
				$post['kode_formasi'] = $db_produk->KODE_MAP_FORMASI;
				$post['kode_map_tenaga_kerja'] = $db_produk->KODE_MAP_TENAGA_KERJA;
			}
			$db_formasi = $this->global_pelayanan_model->load_general_mapping_formasi($post);
			if ($db_formasi) {
				$response['data'] = $db_formasi->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}

		echo json_encode($response);
	}

	public function get_map_jenis_supervisi() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		$db = $this->global_pelayanan_model->loadRefJenisSupervisi($post);
		if ($db) {
			$response['data'] = $db->result_array();
		} else {
			$response['msg'] = 'Data tidak ditemukan.';
		}

		echo json_encode($response);
	}

	public function get_status_transaksi_pasien() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->global_pelayanan_model->getStatusTransaksiPasien($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function get_kabupaten(){
		$response = array(
			'data' =>array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_propinsi'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->global_pelayanan_model->getKabupaten($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function get_kecamatan(){
		$response = array(
			'data' =>array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_kabupaten'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->global_pelayanan_model->getKecamatan($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function get_kelurahan(){
		$response = array(
			'data' =>array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_kecamatan'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->global_pelayanan_model->getKelurahan($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function access_hasil_hidden(){
		$status = 0;
		$data = NULL;
		$msg = '';		
		$this->form_validation->set_rules('username', 'username', 'required');
		$this->form_validation->set_rules('password', 'password', 'required');
		if ($this->form_validation->run() == TRUE) {
			$kodeProduk = $this->input->post('kodeProduk');
			$username = $this->security->xss_clean($this->input->post('username'));
			$password1 = $this->security->xss_clean($this->input->post('password'));
			$password = $this->encrypt->sha1($password1);

			$this->load->model('main/main_model');
			$string = $this->main_model->login($username, $password);
			// index 0: true/false | index 1: userid | index 2: username | index 3: usergroup 
			$login = explode(',', $string);
			if ($login[0] == 'false') {
				$msg = 'Username atau Password salah';
			} else {				
				$userId = $login[1];
				$dataCheck = $this->global_pelayanan_model->checkAccessHiddenHasil($userId, $kodeProduk);
				if(!empty($dataCheck)){
					$produk = $dataCheck->KODE_PRODUK;
					$strKey = 'BACA'.$userId;
					if(!empty($produk)){
						$data = base64_encode($produk);
						$status = 1;
						$msg = 'Akses diterima';
					}else{
						$msg = 'Maaf Anda tidak memiliki hak akses untuk melihat hasil tindakan ini';
					}
				}else{
					$msg = 'Maaf Anda tidak memiliki hak akses untuk melihat hasil ini';
				}
			}
		} else {
			$msg = validation_errors();
		}
		$response = array(
			'status' => $status,
			'data' => $data,
			'msg' => $msg
		);
		echo json_encode($response);
	}

	public function get_genose(){
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_transaksi']) && empty($post['kode_kunjungan'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->global_pelayanan_model->getGenose($post);
			if($db){
				$response['data'] = $db->result_array();
			}else{
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function get_tindakan_genose(){
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$get = $this->input->get();
		if(empty($get['kode_kunjungan'])){
			$response['msg'] =  'Data tidak valid, silahkan refresh halaman';
		}else{
			$db = $this->global_pelayanan_model->getTindakanGenose($get);
			if($db){
				foreach ($db->result() as $key => $value) {
					$response['data'][] = array(
						'id' => $value->KODE_TRANSAKSI,
						'text' => 'Tgl: '.$value->TGL_PLY.' | Tindakan: '.$value->NAMA_PRODUK
					);
				}
			}else{
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		if(!empty($response['msg'])){
			$response['data'][] = array('id' => '','text' => $response['msg']);
		}
		echo json_encode($response['data']);	
	}

	public function save_genose(){
		$response = array(
			'success' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_kunjungan'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->global_pelayanan_model->saveGenose($post);
			if($db){
				$response['success'] = TRUE;
				$response['msg'] = 'Data berhasil disimpan/diubah.';
			}else{
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function delete_genose(){
		$response = array(
			'success' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_transaksi'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->global_pelayanan_model->deleteGenose($post);
			if($db){
				$response['success'] = TRUE;
				$response['msg'] = 'Data berhasil dihapus.';
			}else{
				$response['msg'] = 'Data gagal dihapus.';
			}
		}
		echo json_encode($response);
	}

	public function cetak_pdf_genose(){
		$response = array(
			'header' => FALSE,
			'rs' => array(),
			'data' => array(),
			'msg' => ''
		);

		$get = $this->input->get();
		$this->load->library(array('Pdf'));
		if(empty($get['kode_transaksi'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db_rs = $this->global_pelayanan_model->load_data_rs();
			if ($db_rs) {
				$response['rs'] = $db_rs->row();
			}
			$db_genose = $this->global_pelayanan_model->getGenose($get);
			if ($db_genose) {
				$response['data'] = $db_genose->row();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		if (empty($response['msg'])) {
			$this->load->view('pelayanan/view_cetak_pdf_genose', $response);
		} else {
			echo $response['msg'];
		}
	}

	public function get_mst_pasien() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);
		$get = $this->input->get();
		$response['items'][] = array(
			"id" => $get['nama_pasien'],
			"text" => $get['nama_pasien'],
			"norm" => '',
			"nama" => $get['nama_pasien']
		);
		if (!empty($get['nama_pasien'])) {
			$db = $this->global_pelayanan_model->getMstPasien($get);
			if ($db) {
				foreach ($db->result() as $value) {
					$response['items'][] = array(
						"id" => $value->NAMA,
						"text" => '<b>RM</b>: ' . $value->NORM . ' <>  <b>Tgl. Lahir:</b> ' . $value->TGL_LHR . ' <>  <b>Nama:</b> ' . $value->NAMA . ' <> <b>Alamat:</b> ' . $value->ALAMAT,
						"norm" => $value->NORM,
						"nama" => $value->NAMA
					);
				}
			}
		}
		echo json_encode($response);
	}

	public function get_mst_unit_instalasi() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_unit_parent'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->global_pelayanan_model->getMstUnitInstalasi($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		}
		echo json_encode($response);
	}

	public function get_kunjungan_pasien() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if ((!empty($post['input_tgl_reg_awal_cp']) && !empty($post['input_tgl_reg_akhir_cp'])) ||
				!empty($post['input_norm_cp']) || !empty($post['input_noreg_cp']) ||
				!empty($post['input_nama_cp'])) {
			$db = $this->global_pelayanan_model->getKunjunganPasien($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function get_rencana_wo_penunjang() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['noreg'])) {
			$noreg = $post['noreg'];
			$wo = $this->global_pelayanan_model->dataRencanaWoPenunjang($noreg);
			if ($wo) {
				$response['data'] = $wo->row();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		} else {
			$response['msg'] = 'Noreg kosong';
		}
		echo json_encode($response);
	}

	public function get_map_cara_keluar() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$db = $this->global_pelayanan_model->getMapCaraKeluar($post);
		if ($db) {
			$response['data'] = $db->result_array();
		} else {
			$response['msg'] = 'Data tidak ditemukan.';
		}
		echo json_encode($response);
	}

	public function get_map_cara_keluar_select2() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$get = $this->input->get();
		$db = $this->global_pelayanan_model->getMapCaraKeluar($get);
		if($db){
			foreach($db->result() as $value){
				$response['data'][] = array(
					'id' => $value->KODE_CARA_KELUAR,
					'text' => $value->NAMA_CARA_KELUAR,
					'is_rujukan' => $value->IS_RUJUKAN,
					'status_rujukan' => $value->STATUS_RUJUKAN,
					'is_meninggal' => $value->IS_MENINGGAL,
					'urutan' => $value->URUTAN,
				);
			}
		}else{
			$response['data'] = array("id" => '', "text" => 'tidak ada data yang cocok', 'is_meninggal' => '');
		}
		echo json_encode($response['data']);
	}

	public function get_map_keadaan_keluar() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_cara_keluar'])){
			$response['msg'] = 'Data tidak valid, silahkan melengkapi Cara Keluar terlebih dahulu.';
		}else{
			$db = $this->global_pelayanan_model->getMapKeadaanKeluar($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

}



