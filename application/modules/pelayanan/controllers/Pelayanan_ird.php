<?php

/**
 * @author Esa Dwi Suryanta
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Pelayanan_ird extends MY_Controller {

	private $global_kode_mapping = array();

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('pelayanan_irj_helper', 'all_registrasi_helper', 'askep_helper', 'emr_helper'));
		$model = array('menu_model',
			'pelayanan/pelayanan_ird_model',
			'pelayanan/pelayanan_irna_model',
			'registrasi/reg_rawat_jalan_model',
			'registrasi/reg_rawat_inap_model',
			'registrasi/reg_ugd_model',
			'pelayanan/ambulan_model',
			'pelayanan/global_pelayanan_model');
		$this->load->model($model);
		$this->load->library('form_validation');
		$this->global_kode_mapping = array(
			'irj' => JNS_PLY_JALAN,
			'ird' => JNS_PLY_DARURAT,
			'irna' => JNS_PLY_INAP,
			'kode_jenis_diagnosa_masuk' => KODE_DIAGNOSA_MASUK,
			'modul_id' => '854',
			'previlages' => privilages(array('modul_id' => '854'))
		);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['JNS_PLY'] = JNS_PLY_DARURAT;
		$data['kode_mapping'] = $this->global_kode_mapping;
		$data['jenisPelayanan'] = JNS_PLY_DARURAT;
		$data['jenisInfeksi'] = $this->loadJenisInfeksi();
		$data['statusPasienInos'] = $this->loadStatusPasienInos();
		$data['sebabInfeksi'] = $this->loadSebabInfeksi();
		$this->render('view_pelayanan_ird', $data, $this->menu, FALSE);
	}

	public function load_data_list_kunjungan() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_sub_poliklinik']) || !empty($_POST['norm']) || !empty($_POST['nama']) || !empty($_POST['id_kunjungan'])) {
			$param = array(
				'kode_jenis_pelayanan' => $this->global_kode_mapping['ird'],
				'kode_sub_poliklinik' => isset($_POST['kode_sub_poliklinik']) ? ($_POST['kode_sub_poliklinik']) : NULL,
				'norm' => isset($_POST['norm']) ? ($_POST['norm']) : NULL,
				'nama' => isset($_POST['nama']) ? ($_POST['nama']) : NULL,
				'id_kunjungan' => isset($_POST['id_kunjungan']) ? ($_POST['id_kunjungan']) : NULL
			);
			$data_result = $this->pelayanan_ird_model->load_data_list_kunjungan($param);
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

	public function load_data_unit_instalasi() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		if (!empty($_POST['kode_parent'])) {
			$response['valid'] = true;
			$param = array(
				'kode_parent' => !empty($_POST['kode_parent']) ? ($_POST['kode_parent']) : NULL
			);
			$data_result = $this->pelayanan_ird_model->load_data_unit_instalasi($param);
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

	public function loadJenisInfeksi() {
		$response = '';
		$data_result = $this->pelayanan_irna_model->getJenisInfeksi();
		if ($data_result) {
			foreach ($data_result->result() as $value) {
				$response .= '<option value="' . $value->RJINFEK_KODE . '">' . $value->RJINFEK_NAMA . '</option>';
			}
		}
		return $response;
	}

	public function loadStatusPasienInos() {
		$response = '';
		$data_result = $this->pelayanan_irna_model->getStatusPasienInos();
		if ($data_result) {
			foreach ($data_result->result() as $value) {
				$response .= '<option value="' . $value->RSPI_KODE . '">' . $value->RSPI_NAMA . '</option>';
			}
		}
		return $response;
	}

	public function loadSebabInfeksi() {
		$response = '';
		$data_result = $this->pelayanan_irna_model->getSebabInfeksi();
		if ($data_result) {
			foreach ($data_result->result() as $value) {
				$response .= '<option value="' . $value->RPI_KODE . '">' . str_replace("/", "", $value->RPI_NAMA) . '</option>';
			}
		}
		return $response;
	}

	public function loadJenisGasMedis() {
		$response = '';
		$data_result = $this->pelayanan_irna_model->getGasMedis();
		if ($data_result) {
			foreach ($data_result->result() as $value) {
				$response .= '<option value="' . $value->MPRO_KODE . '">' . $value->MPRO_NAMA . '</option>';
			}
		}
		return $response;
	}

	public function loadSubPoliklinik() {
		if (!empty($_POST['key'])) {
			$key = $_POST['key'];
			$data = $this->pelayanan_ird_model->getSubPoliklinik($key);
			echo '<option value="" >...</option>';
			foreach ($data->result() as $row) {
				if (!empty($row->MINS_NAMA)) {
					echo '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
				}
			}
		}
	}

	public function setPenolongPersalinan() {
		$key = $_POST['key'];
		$data = $this->pelayanan_ird_model->getPenolongPersalinan($key);
		echo '<option value="">...</option>';
		while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
			if (!empty($row['MPG_NAMA'])) {
				echo '<option value="' . $row['MPG_KODE'] . '">' . $row['MPG_NAMA'] . '</option>';
			}
		}
		echo '</select>';
	}

	public function loadInfoTindakanOP() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->pelayanan_ird_model->loadInfoTindakanOP($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function dokterUnitInstalasi() {
		if (!empty($_POST['kodeSubPoliklinik'])) {
			$kodePelayanan = substr($_POST['kodeSubPoliklinik'], 0, 2);
			$kodePoliklinik = substr($_POST['kodeSubPoliklinik'], 0, 4);
			$kodeSubPoliklinik = $_POST['kodeSubPoliklinik'];
			$data = $this->pelayanan_ird_model->dokterUnitInstalasi($kodePelayanan, $kodePoliklinik, $kodeSubPoliklinik);
			echo '<option value="">...</option>';
			foreach ($data->result() as $row) {
				if ($row->MPG_NAMA != '') {
					echo '<option value=' . $row->MPG_KODE . '>' . $row->MPG_NAMA . ' ' . $row->MPG_GELAR_DEPAN . ' ' . $row->MPG_GELAR_BELAKANG . '</option>';
				}
			}
		}
	}

	public function pencarianIcd() {
		$response = array();
		if (!empty($_GET['q'])) {
			$kode_jenis_diagnosa = !empty($_GET['kode_jenis_diagnosa']) ? $_GET['kode_jenis_diagnosa'] : '';
			$data_result = $this->pelayanan_ird_model->pencarianIcd($_GET['q'], $kode_jenis_diagnosa);
			if ($data_result) {
				foreach ($data_result->result() as $row) {
					$response[] = array(
						"id" => $row->MICD10_KODE,
						"namaDiagnosa" => $row->MICD10_PENYAKIT,
						"text" => $row->MICD10_KODE . ' - ' . $row->MICD10_PENYAKIT);
				}
			} else {
				$response[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
			}
		}
		echo json_encode($response);
	}

	public function loadKecamatan() {
		if (!empty($_POST['key'])) {
			$key = strtolower($_POST['key']);
			$type = strtolower($_POST['type']);
			$data = $this->reg_rawat_jalan_model->getKecamatanByKabupaten($key);
			echo '<select name="kecamatan' . $type . '" id="inputKecamatan' . $type . '">';
			echo '<option value="">...</option>';
			while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
				if (!empty($row['RKC_NAMA'])) {
					echo '<option value="' . $row['RKC_KODE'] . '">' . $row['RKC_NAMA'] . '</option>';
				}
			}
			echo '</select>';
		}
	}

	public function loadKelurahan() {
		if (!empty($_POST['key'])) {
			$key = strtolower($_POST['key']);
			$type = strtolower($_POST['type']);
			$data = $this->reg_rawat_jalan_model->getKelurahanByKecamatan($key);
			echo '<select name="kelurahan' . $type . '" id="inputKelurahan' . $type . '">';
			echo '<option value="">...</option>';
			while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
				if (!empty($row['RKL_NAMA'])) {
					echo '<option value="' . $row['RKL_KODE'] . '">' . $row['RKL_NAMA'] . '</option>';
				}
			}
			echo '</select>';
		}
	}

	public function saveRegBayi() {
		$response = array(
			'valid' => false,
			'kode_kunjungan' => '',
			'sukses' => false,
			'msg' => ''
		);
		$post = $this->input->post();

		# n_n
		# 09/01/2025
		# case gagal simpan reg bayi karena data Nama Penanggung jawab not nullable

		$this->form_validation->set_rules("namaPenJwb","Nama Penanggung Jawab","trim|required",array('required' => 'Nama Penanggung Jawab wajib diisi'));
		if($this->form_validation->run() == false){
			$response['sukses'] = false;
			$response['msg'] = validation_errors();
			echo json_encode($response);
			exit;
		}
		# n_n

		if (!empty($post['normIbu']) && !empty($post['noKunjSB'])) {
			$data_result = $this->global_pelayanan_model->loadDataMelahirkan($post['noKunjSB']);
			if ($data_result) {
				$response['valid'] = true;
				$response['kode_kunjungan'] = $post['inputKodeKunjunganBayi'];

				$type = !empty($post['inputKodeKunjunganBayi']) ? 'update' : 'create';
				$noreg = $post['nr1'] . $post['nr2'] . $post['nr3'] . $post['nr4'] . $post['nr5'];
				$tgl_reg = $post['tanggalregistrasi'] . ' ' . $post['tanggalregistrasi2'];
				$is_bayi = getStatusSettingGeneral('input_mr_bayi');
				$is_irna = 0;
				$is_manual = 0;
				$is_pasien_baru = getStatusSettingGeneral('input_mr_pasien_baru');
				$no_urut_cara_bayar = 1;

				$is_askes = FALSE;
				$nokep_askes = '';
				$no_sjp_askes = '';
				$status_pst_askes = '';

				$kode_unit_instalasi = $post['inputSubInstalasi'];	
				if ($post['nr1'] == JNS_PLY_INAP) {
					$is_irna = 1;
					$db_mst_ruang = $this->pelayanan_ird_model->getMstRuang(array('kode_ruang' => $post['ruangRawat']));
					if($db_mst_ruang){
						$kode_unit_instalasi = $db_mst_ruang->row()->KODE_UNIT_INSTALASI;
					}
				}
				if (!empty($post['normBayi']) && ($is_pasien_baru === 'ya' || $is_bayi === 'ya')) {
					$is_manual = 1;
				}
				if (!empty($post['normBayi'])) {
					$post['normBayi'] = preg_replace("/[^0-9]+/", "", $post['normBayi']);
				}
				$data = array(
					'registrasi' => array(
						'pNoMr' => isset($post['normBayi']) ? str_replace('.', '', $post['normBayi']) : '',
						'pTglDaftar' => $_POST['tanggalregistrasi'] . ' ' . $_POST['tanggalregistrasi2'],
						'pNama' => strtoupper($post['nama']),
						'pTmpLahir' => $post['tempatlahir'],
						'pTglLahir' => $post['tanggalLahirBayi'] . ' ' . $post['jamLahirBayi'],
						'pGender' => $post['inputGender'],
						'pTelp' => $post['noTelp'],
						'pNoIdent' => $post['noident'],
						'pNoIdent2' => $post['noident_2'],
						'pStatusWni' => $post['inputWarga'],
						'pAlamat' => $post['alamat_ktp'],
						'pRt' => $post['rt_ktp'],
						'pRw' => $post['rw_ktp'],
						'pKodePos' => $post['kodepos_ktp'],
						'pAlamatKtp' => $post['alamat'],
						'pRtKtp' => $post['rt'],
						'pRwKtp' => $post['rw'],
						'pKodePosKtp' => $post['kodepos'],
						'pNamaSutri' => !empty($post['namaPasangan']) ? $post['namaPasangan'] : '',
						'pNamaAyah' => $post['namaayah'],
						'pNamaIbu' => $post['namaibu'],
						'pFoto' => '',
						'pUserUpdate' => $this->session->userdata('userid'),
						'pSuku' => $post['suku'],
						'pBahasa' => $post['bahasa'],
						'pTitle' => $post['title'],
						'pMarital' => !empty($post['statusperkawinan']) ? $post['statusperkawinan'] : '',
						'pAgama' => $post['agama'],
						'pGoldar' => $post['golongandarah'],
						'pNegara' => $post['negara'],
						'pPropinsiKtp' => $post['propinsi'],
						'pKotaKabKtp' => $post['kabupaten'],
						'pKecamatanKtp' => $post['kecamatan'],
						'pKelurahanKtp' => $post['kelurahan'],
						'pPropinsi' => $post['propinsi_ktp'],
						'pKotaKab' => $post['kabupaten_ktp'],
						'pKecamatan' => $post['kecamatan_ktp'],
						'pKelurahan' => $post['kelurahan_ktp'],
						'pPekerjaan' => !empty($post['pekerjaanPasien']) ? $post['pekerjaanPasien'] : '',
						'pPendidikan' => !empty($post['pendidikanPasien']) ? $post['pendidikanPasien'] : '',
						'pPekerjaanSutri' => !empty($post['pekerjaanSutri']) ? $post['pekerjaanSutri'] : '',
						'pPendidikanSutri' => !empty($post['pendidikanSutri']) ? $post['pendidikanSutri'] : '',
						'pPekerjaanAyah' => $post['pekerjaanAyah'],
						'pPendidikanAyah' => $post['pendidikanAyah'],
						'pPekerjaanIbu' => $post['pekerjaanIbu'],
						'pPendidikanIbu' => $post['pendidikanIbu'],
						'pKodeBayi' => '',
						'pNoMrIbu' => $post['normIbu'],
						'pUmurPerkiraan' => '',
						'pUmurPerkiraan' => 0,
						'pIsManual' => !empty($is_manual) ? $is_manual : 0,
						'pIsRs' => $data_result->TKLAHIR_IS_RS,
						'retval' => ''
					),
					'kunjungan' => array(
						'pType' => $type,
						'pTKPAS_ID' => $post['inputKodeKunjunganBayi'],
						'pNoMr' => $post['normBayi'],
						'pNoReg' => $kode_unit_instalasi,
						'pTglReg' => $tgl_reg,
						'pNoUrutInst' => '',
						'pRujukStatus' => '0',
						'pUserUpdate' => $this->session->userdata('userid'),
						'pJenisPly' => $post['nr1'],
						'pProsMasuk' => $post['prosedurmasuk'],
						'pCaraMasuk' => $post['caramasuk'],
						'pPpkrs' => NULL,
						'pInstalasi' => $kode_unit_instalasi,
						'pTglRujuk' => NULL,
						'pSmfPerujuk' => NULL,
						'pNoRegAsal' => NULL,
						'pNoSurat' => '',
						'pIsDatang' => '1',
						'pIsBatal' => '0',
						'pIsMelahirkan' => '',
						'pInstPerujuk' => NULL,
						'pPenyebPenykt' => !empty($is_irna) ? '' : $post['penyebabsakit'],
						'pIcd10Kode' => '',
						'pMapPemeriksa' => '',
						'pKelas' => !empty($is_irna) ? $post['kelasRawat'] : $post['kelasTarif'],
						'pPicIrnaId' => '',
						'pDokterKode' => $post['namaDokter'],
						'pSmfKode' => $post['smfDataKunjungan'],
						'pNamaDokter' => NULL,
						'pDokterKodeIntPerujuk' => NULL,
						'pIcd10Perujuk' => NULL,
						'pStatusProOpname' => !empty($post['status_proopname']) ? 1 : 0,
						'pIsFastTrack' => '0',
						'pIsAnjungan' => '0',
						'pPrivileges' => $data_result->IS_PRIVILEGES,
						'pSesi' => isset($post['sesi']) ? $post['sesi'] : '1',
						'pDivisi' => !empty($post['divisi']) ? $post['divisi'] : '',
						'retval' => ''
					),
					'ruangRawat' => array(
						'pType' => $type,
						'pNoRegLengkap' => $post['inputNoregBayi'],
						'pNoTransKunjId' => $post['inputKodeKunjunganBayi'],
						'pNoMr' => $post['normBayi'],
						'pTglMasuk' => date('d-m-Y H:i:s', time()),
						'pUserUpdate' => $this->session->userdata('userid'),
						'pRuangKode' => !empty($post['ruangRawat']) ? $post['ruangRawat'] : '',
						'pSmfKode' => !empty($post['smfDataKunjungan']) ? $post['smfDataKunjungan'] : '',
						'pPgwKode' => !empty($post['namaDokter']) ? $post['namaDokter'] : '',
						'pKmrRwt' => !empty($post['kamarRawat']) ? $post['kamarRawat'] : '',
						'pBedRwt' => !empty($post['tempatTidur']) ? $post['tempatTidur'] : '',
						'pKelasKodeTitip' => isset($post['isTitipan']) ? $post['kelasRegBayiTitip'] : '',
						'pAlasanKode' => '',
						'pIsTitip' => isset($post['isTitipan']) ? '1' : '0',
						'pNoMrGabung' => (!empty($post['normIbu']) && isset($post['isRawatGabung'])) ? $post['normIbu'] : '',
						'pKelasKode' => !empty($post['kelasRawat']) ? $post['kelasRawat'] : '',
					),
					'pembayaran' => array(),
					'pic' => array(
						'pType' => $type,
						'pTPIR_ID' => $post['inputTransPicBayi'],
						'pNoRegLengkap' => $post['inputNoregBayi'],
						'pNoMr' => $post['normBayi'],
						'pAlamat' => $post['alamatPenJwb'],
						'pRt' => $post['rtPenJwb'],
						'pRw' => $post['rwPenJwb'],
						'pTelp' => $post['noTlpPenJwb'],
						'pUserUpdate' => $this->session->userdata('userid'),
						'pKunjId' => $post['inputKodeKunjunganBayi'],
						'pHubKelKode' => $post['hubKeluarga'],
						'pPropKode' => $post['propinsiPenJwb'],
						'pKotaKab' => $post['kabupatenPenJwb'],
						'pKec' => $post['kecamatanPenJwb'],
						'pKel' => $post['kelurahanPenJwb'],
						'pNama' => $post['namaPenJwb'],
						'pCatatan' => !empty($post['catatan']) ? strtoupper($post['catatan']) : '-',
						'pTglLahir' => !empty($post['tglLahirPIC']) ? strtoupper($post['tglLahirPIC']) : '',
						'pNIK' => !empty($post['NIKPIC']) ? strtoupper($post['NIKPIC']) : '-',
						'pNoKartuBPJS' => !empty($post['BPJSPIC']) ? strtoupper($post['BPJSPIC']) : '',
						'pGender' => !empty($post['genderPIC']) ? strtoupper($post['genderPIC']) : '',
						'pPekerjaan' => !empty($post['pekerjaanPIC']) ? strtoupper($post['pekerjaanPIC']) : '',
						'pAgama' => !empty($post['agamaPIC']) ? strtoupper($post['agamaPIC']) : '',
					),
					'diagnosaMasuk' => array(
						'keteranganDiagnosa' => isset($post['inputKetDiagnosaMasuk']) ? $post['inputKetDiagnosaMasuk'] : '',
						'diagnosaICD10' => isset($post['inputDiagnosaMasuk']) ? $post['inputDiagnosaMasuk'] : '',
						'userUpdate' => $this->session->userdata('userid')
					),
					'extra' => array(
						'pNoTriaseIGD' => !empty($post['nomor_triase']) ? strtoupper($post['nomor_triase']) : '',
					)
				);
				if (isset($post['umum'])) {
					$jenisbayardigit3 = getKonstantaString('kode_cara_bayar_umum');
					$jenisbayardigit1 = explode('.', $jenisbayardigit3);
					$jenisbayardigit1 = !empty($jenisbayardigit1[0]) ? $jenisbayardigit1[0] : '';
					$data['pembayaran'][] = array(
						'pType' => 'create',
						'pTCBYR_ID' => '',
						'pNoRegLengkap' => !empty($post['inputNoregBayi']) ? $post['inputNoregBayi'] : '',
						'pNoMr' => $post['normBayi'],
						'pKunjId' => $post['inputKodeKunjunganBayi'],
						'pTglAwal' => '',
						'pTglAkhir' => '',
						'pJnsBayar' => $jenisbayardigit1,
						'pSjp' => '',
						'pPeserta' => '',
						'pMaxJam' => '',
						'pUserUpdate' => $this->session->userdata('userid'),
						'pCaraBayar' => getKonstantaString('kode_cara_bayar_umum'),
						'pNoPgw' => '',
						'pHubPsrt' => '',
						'pGolPsrt' => '',
						'pKelas' => !empty($is_irna) ? $post['kelasRawat'] : $post['kelasTarif'],
						'pJnsPgw' => '',
						'pJnsJabFung' => '',
						'pJnsJabStr' => '',
						'pGolPgw' => '',
						'pNamaPeg' => '',
						'pNoUrut' => $no_urut_cara_bayar
					);
				} else {
					if (isset($post['jaminan'])) {
						foreach ($post['jeniscarabayar'] as $row => $value) {
							$data['pembayaran'][] = array(
								'pType' => 'create',
								'pTCBYR_ID' => '',
								'pNoRegLengkap' => !empty($post['inputNoregBayi']) ? $post['inputNoregBayi'] : '',
								'pNoMr' => $post['normBayi'],
								'pKunjId' => $post['inputKodeKunjunganBayi'],
								'pTglAwal' => '',
								'pTglAkhir' => '',
								'pJnsBayar' => $post['jeniscarabayarjaminan'][$row],
								'pSjp' => $post['sjp'][$row],
								'pPeserta' => $post['nokep'][$row],
								'pMaxJam' => !empty($post['maksimaljaminan'][$row]) ? $post['maksimaljaminan'][$row] : '',
								'pUserUpdate' => $this->session->userdata('userid'),
								'pCaraBayar' => $post['paketjaminan'][$row],
								'pNoPgw' => '',
								'pHubPsrt' => $post['statuspeserta'][$row],
								'pGolPsrt' => $post['golonganpesertaText'][$row],
								'pKelas' => $post['kelrawat'][$row],
								'pJnsPgw' => '',
								'pJnsJabFung' => '',
								'pJnsJabStr' => '',
								'pGolPgw' => '',
								'pNamaPeg' => '',
								'pNoUrut' => $no_urut_cara_bayar,
								'pTglJaminan' => !empty($post['tglJaminan'][$row]) ? preg_replace("/[^0-9]+/", '', $post['tglJaminan'][$row]) : '',
								'pGenderPst' => !empty($post['genderBPJS'][$row]) ? $post['genderBPJS'][$row] : '',
								'pNamaPst' => !empty($post['namaPesertaBPJS'][$row]) ? $post['namaPesertaBPJS'][$row] : '',
								'pTglLahir' => !empty($post['tglLahirBPJS'][$row]) ? $post['tglLahirBPJS'][$row] : '',
								'pCatatan' => isset($post['normBayi']) ? str_replace('.', '', $post['normBayi']) : 0,
								'pJenisPesertaBPJS' => !empty($post['jenisPesertaBPJS'][$row]) ? $post['jenisPesertaBPJS'][$row] : '',
								'pFaskes' => !empty($post['asalFaskesBPJS'][$row]) ? $post['asalFaskesBPJS'][$row] : '',
								'pKodeFaskes' => !empty($post['kodeAsalFaskesBPJS'][$row]) ? $post['kodeAsalFaskesBPJS'][$row] : ''
							);
							if ($post['paketjaminan'][$row] == CARA_BAYAR_ASKES_WAJIB) {
								$is_askes = TRUE;
								$nokep_askes = $post['nokep'][$row];
								$no_sjp_askes = $post['sjp'][$row];
								$status_pst_askes = $post['statuspeserta'][$row];
							}
							$no_urut_cara_bayar++;
						}
					}
					if (isset($post['fasilitas'])) {
						$data['pembayaran'][] = array(
							'pType' => 'create',
							'pTCBYR_ID' => '',
							'pNoRegLengkap' => !empty($post['inputNoregBayi']) ? $post['inputNoregBayi'] : '',
							'pNoMr' => $post['normBayi'],
							'pKunjId' => $post['inputKodeKunjunganBayi'],
							'pTglAwal' => '',
							'pTglAkhir' => '',
							'pJnsBayar' => $post['jeniscarabayarfasilitas'],
							'pSjp' => '',
							'pPeserta' => '',
							'pMaxJam' => '',
							'pUserUpdate' => $this->session->userdata('userid'),
							'pCaraBayar' => getKonstantaString('kode_cara_bayar_fasilitas'),
							'pNoPgw' => !empty($post['nopegawai']) ? $post['nopegawai'] : '',
							'pHubPsrt' => $post['hubpesertafasilitas'],
							'pGolPsrt' => '',
							'pKelas' => !empty($post['kelasrawatfasilitas']) ? $post['kelasrawatfasilitas'] : '',
							'pJnsPgw' => $post['jenispegawai'],
							'pJnsJabFung' => '',
							'pJnsJabStr' => '',
							'pGolPgw' => !empty($post['golonganpegawaifasilitas']) ? $post['golonganpegawaifasilitas'] : '',
							'pNamaPeg' => !empty($post['namapegawai']) ? $post['namapegawai'] : '',
							'pNoUrut' => $no_urut_cara_bayar,
						);
					}
				}
				$data_xml = $this->reg_rawat_jalan_model->arrayToXML($data);
				if (!empty($_POST['inputKodeKunjunganBayi'])) {
					$save = $this->reg_rawat_jalan_model->execProcedureXml('PACK_REGISTRASI_XML.P_UBAH', $data_xml, array('updateSuccess', 'retval2'));
					$this->log_activity('ubah registrasi bayi', '', $this->session->userdata('username'), 'ubah registrasi irna', 'registrasi', $_SERVER['REMOTE_ADDR'], $save['updateSuccess']);
					if ($save['updateSuccess']) {
						$response['sukses'] = true;
					}
				} else {
					$save = $this->reg_rawat_jalan_model->execProcedureXml('PACK_REGISTRASI_XML.P_SIMPAN', $data_xml, array('noRmBaru', 'noRegPas', 'noUrutKlinik', 'kunjId', 'isBaru', 'sukses'));
					$this->log_activity('simpan registrasi bayi', '', $this->session->userdata('username'), 'ubah registrasi irna', 'registrasi', $_SERVER['REMOTE_ADDR'], $save['sukses']);
					if ($save['sukses']) {
						$response['sukses'] = true;
						$response['kode_kunjungan'] = $save['kunjId'];

						//tambahan cetak label besar
						$ipUser = $this->getIpKomputerUser('6');
						$rmDotted = substr($save['noRmBaru'], 0, 2) . '.' . substr($save['noRmBaru'], 2, 2) . '.' . substr($save['noRmBaru'], 4, 2) . '.' . substr($save['noRmBaru'], 6, 2);
						$noRegTrim = substr($save['noRegPas'], 6, 12);

						$isiCetakLabelSID[] = $noRegTrim;
						$isiCetakLabelSID[] = 'SID:' . substr($save['noRegPas'], 0, 6) . substr($save['noRegPas'], 6, 6);
						$isiCetakLabelSID[] = 'RS:-';
						$isiCetakLabelSID[] = 'RM:' . $rmDotted;
						$isiCetakLabelSID[] = $_POST['tanggalregistrasi'] . ' ' . $_POST['tanggalregistrasi2'] . '; 0';
						$isiCetakLabelSID[] = strtoupper($_POST['nama']);

						$isiCetakLabelSID = implode('#', $isiCetakLabelSID);

						$printer = $this->reg_rawat_jalan_model->getExcludePoli('6', $this->kodePelayanan);

						if ($printer !== 0) {
							/**
							 * SIMPAN DATA CETAK LABEL SID
							 * */
							$exclude = !empty($printer['exclude']) ? $printer['exclude'] : '';
							$exclude = explode('|', $exclude);
							if (in_array($instalasi, $exclude)) {
								$isSuksesLabelSID = 1;
							} else {
								$isSuksesLabelSID = 0;
							}

							$dataCetak = array(
								':pTCDOK_RCDOK_KODE' => '6', // kode cetak dokumen
								':pTCDOK_TKPAS_ID' => $save['kunjId'],
								':pTCDOK_NOREG' => $save['noRegPas'],
								':pTCDOK_MR' => $save['noRmBaru'],
								':pTCDOK_CETAK_KE' => '1',
								':pTCDOK_USERUPDATE' => $this->session->userdata('userid'),
								':pTCDOK_NORESEP' => '',
								':pTCDOK_NOFAKTUR' => '',
								':pTCDOK_IS_SUKSES' => $isSuksesLabelSID,
								':pTCDOK_IP_COMP_PEMINTA' => $ipUser,
								':pTCDOK_ISI_CETAK' => $isiCetakLabelSID,
								':pREF_PRINTER_RPRINT_KODE' => $printer['printer'],
								':retval' => ''
							);

							$this->reg_ugd_model->pTransCetakDok($dataCetak);
						}
						//end tambahan cetak label besar
					}
				}
				if ($response['sukses']) {
					$insert = $this->pelayanan_irna_model->insertTransMrBayiLahir(array(
						'norm' => !empty($post['normBayi']) ? $post['normBayi'] : $save['noRmBaru'],
						'noreg' => !empty($post['inputNoregBayi']) ? $post['inputNoregBayi'] : $save['noRegPas'],
						'jenis_kelamin' => $post['inputGender'],
						'kode_kunjungan' => $response['kode_kunjungan'],
						'kode_trans_mr_bayi' => !empty($post['idStatusBayi']) ? $post['idStatusBayi'] : '',
						'kode_kelahiran' => !empty($post['idKelahiran']) ? $post['idKelahiran'] : '',
						'tgl_lahir' => $post['tanggalLahirBayi'] . ' ' . $post['jamLahirBayi'],
					));
					if ($insert) {
						$response['sukses'] = true;
						$response['msg'] = 'Data berhasil disimpan/diubah.';
					} else {
						$response['sukses'] = false;
						$response['msg'] = 'Data gagal disimpan/diubah.';
					}
				}
			} else {
				$response['msg'] = 'Data tidak valid, data melahirkan tidak ditemukan';
			}
		}
		echo json_encode($response);
	}

	public function cariPasienRujukanOperasiIrna() {
		$data = array(
			'data' => NULL,
			'message' => NULL
		);
		if (!empty($_POST['cariJenisPelOPIrna'])) {
			$inputCariTanggalAwal = $_POST['cariTanggalAwalRegOPIrna'];
			$inputCariTanggalAkhir = $_POST['cariTanggalAkhirRegOPIrna'];
			$inputNoreg = $_POST['cariNoregOPIrna'];
			$inputNama = $_POST['cariJenisPelOPIrna'];
			$norm = $_POST['cariNormOPIrna'];

			//cek value pencarian
			$kodePelayanan = '';
			if (!empty($_POST['cariJenisPelOPIrna'])) {
				$kodePelayanan = $_POST['cariJenisPelOPIrna'];
			}
			$kodePoliklinik = '';
			if (!empty($_POST['cariPoliOPIrna'])) {
				$kodePoliklinik = $_POST['cariPoliOPIrna'];
			}
			$kodeSubPoliklinik = '';
			if (!empty($_POST['cariSubPoliOPIrna'])) {
				$kodeSubPoliklinik = $_POST['cariSubPoliOPIrna'];
			}
			$kodeStatusPelayanan = '';
			if (!empty($_POST['cariStatusPelOPIrna'])) {
				$kodeStatusPelayanan = $_POST['cariStatusPelOPIrna'];
			}
			$kodeStatusBayar = '';
			if (!empty($_POST['cariStatusBayarOPIrna'])) {
				$kodeStatusBayar = $_POST['cariStatusBayarOPIrna'];
			}
			//cek filter pencarian
			$cekTglReg = '0';
			if (isset($_POST['cekTanggalRegOPIrna'])) {
				$cekTglReg = '1';
			}
			$cekNorm = '0';
			if (isset($_POST['cekNormOPIrna'])) {
				$cekNorm = '1';
			}
			$cekNoreg = '0';
			if (isset($_POST['cekNoregOPIrna'])) {
				$cekNoreg = '1';
			}
			$cekNama = '0';
			if (isset($_POST['cekNamaOPIrna'])) {
				$cekNama = '1';
			}
			$cekPelayanan = '1';
			$cekPoli = '0';
			if (isset($_POST['cariPoliOPIrna'])) {
				$cekPoli = '1';
			}
			$cekSubPoli = '0';
			if (isset($_POST['cekSubPoliOPIrna'])) {
				$cekSubPoli = '1';
			}
			$cekStatusBayar = '1';
			$cekStatusPelayanan = '1';

			$dataCari = array(
				'cek_tgl_reg' => $cekTglReg, /*				 * ceklis tanggal registrasi* */
				'tgl_awal' => $inputCariTanggalAwal, /*				 * tanggal registrasi awal* */
				'tgl_akhir' => $inputCariTanggalAkhir, /*				 * tanggal registrasi akhir* */
				'cek_no_reg' => $cekNoreg, /*				 * ceklis nomer registrasi* */
				'no_reg' => $inputNoreg, /*				 * input nomer registrasi* */
				'cek_no_rm' => $cekNorm, /*				 * ceklis nomer RM* */
				'no_rm' => $norm, /*				 * input nomer RM* */
				'cek_nama' => $cekNama, /*				 * ceklis nama* */
				'cari_nama' => $inputNama, /*				 * input nama* */
				'cek_pasien_luar' => '', /*				 * ceklis pasien luar */
				'pasien_luar_nama' => '', /*				 * input nama pasien luar* */
				'cek_ruang_rawat' => '', /*				 * ceklis ruang rawat* */
				'kode_ruang_rawat' => '', /*				 * kode ruang rawat* */
				'cek_jenis_pelayanan' => $cekPelayanan, /*				 * ceklis jenis pelayanan(unit instalasi)* */
				'kode_pelayanan' => $kodePelayanan, /*				 * kode pelayanan* */
				'cek_poliklinik' => $cekPoli, /*				 * ceklis poliklinik* */
				'kode_poli' => $kodePoliklinik, /*				 * kode poli* */
				'cek_sub_poliklinik' => $cekSubPoli, /*				 * ceklis sup poli* */
				'kode_sub_poli' => $kodeSubPoliklinik, /*				 * kode sup poliklinik* */
				'cek_status_bayar' => $cekStatusBayar, /** checklis status bayar* */
				'kode_status_bayar' => $kodeStatusBayar, /*				 * kode status bayar* */
				'cek_status_pelayanan' => $cekStatusPelayanan, /** checklis status pelayanan * */
				'kode_status_pelayanan' => $kodeStatusPelayanan /*					 * kode status pelayanan * */
			);


			$dataResult = $this->ambulan_model->cariPasien($dataCari);
			if ($dataResult != NULL) {
				$i = 1;
				$stringRow = '';
				foreach ($dataResult as $row) {
					$stringRow .= '<tr id="' . $row->TKPAS_ID . '" norm="' . $row->MPAS_NORM . '" noReg="' . $row->TKPAS_NOREG . '" poliklinik="' . $row->MST_UNIT_INSTALASI_MINS_KODE . '" class="inputClassCariRujukanOPIrna">';
					$stringRow .= '<td>' . $i . '</td>';
					$stringRow .= '<td>' . $row->TKPAS_TGL_REG . '</td>';
					$stringRow .= '<td>' . $row->TKPAS_NOREG . '</td>';
					if (substr($row->MPAS_NORM, 0, 1) == 'x' || substr($row->MPAS_NORM, 0, 1) == 'X') {
						$stringRow .= '<td>&nbsp;</td>';
					} else {
						$stringRow .= '<td>' . $row->MPAS_NORM . '</td>';
					}
					$stringRow .= '<td nowrap>' . $row->MPAS_NAMA . '</td>';
					$stringRow .= '<td>' . $row->JENIS_PELAYANAN . '</td>';
					$stringRow .= '<td>' . $row->RUANG_POLI . '</td>';
					$stringRow .= '<td>' . $row->PELAYANAN . '</td>';
					$stringRow .= '<td>' . $row->BAYAR . '</td>';
					$stringRow .= '</tr>';
					$i++;
				}
				$data['data'] = $stringRow;
			} else {
				$data['message'] = 'Tidak ada data ditemukan';
			}
		} else {
			$data['message'] = 'Pilih Jenis Jelayanan';
		}
		echo json_encode($data);
	}

	public function loadDataRujukanOperasiIrna() {
		if (!empty($_POST['key'])) {
			$idKunjungan = $_POST['key'];
			$data = $this->pelayanan_ird_model->loadDataRujukanOperasiIrna($idKunjungan);
			$re_data = array();
			foreach ($data->result() as $row) {
				$re_data = array(
					//data pribadi
					'noKunjungan' => $row->TKPAS_ID,
					'noRegistrasi' => $row->TKPAS_NOREG,
					'tanggalRegistrasi' => $row->TGL_REG,
					'jamRegistrasi' => $row->JAM_REG,
					'noRm' => $row->TKPAS_NOMR,
					'nama' => $row->MPAS_NAMA,
					'tanggalLahir' => $row->TGL_LHR,
					'jenisKelamin' => strtolower($row->MPAS_GENDER),
					'golonganDarah' => $row->RGD_NAMA,
					'kodeInstalasi' => $row->MINS_KODE,
					'namaInstalasi' => $row->MINS_NAMA,
					'kodeRuangRawat' => !empty($row->MSR_KODE) ? ( $row->MSR_KODE) : '',
					'namaRuangRawat' => !empty($row->MSR_NAMA) ? ( $row->MSR_NAMA) : '',
					'jenisCaraBayar' => !empty($row->DAFTAR) ? ( $row->DAFTAR) : '',
					'isMelahirkan' => !empty($row->TKPAS_ISMELAHIRKAN) ? ( $row->TKPAS_ISMELAHIRKAN) : '',
					'alergi' => !empty($row->TPAWAL_ALERGI) ? ( $row->TPAWAL_ALERGI) : '',
					'alergiObat' => !empty($row->TPAWAL_ALERGI_OBAT) ? ( $row->TPAWAL_ALERGI_OBAT) : '',
					'catatanKhusus' => !empty($row->TPAWAL_CT) ? ( $row->TPAWAL_CT) : '',
				);
			}
			echo json_encode($re_data);
		}
	}

	public function prosesCetakKartuRegBayi() {
		$this->load->model('pelayanan_penunjang/reg_penunjang_model');
		$data = array(
			'status' => FALSE,
			'message' => NULL
		);
		if (!empty($_POST['noReg'])) {
			$noReg = $_POST['noReg'];
			$labelDok = 'cetak_kartu_pasien';
			$arrKode = getKonstanta($labelDok); //kata kunci cetak job list
			$kodeCetak = $arrKode[0];
			$IP = $_SERVER["REMOTE_ADDR"];
			if ($kodeCetak != NULL OR $kodeCetak != '') {// validasi kode document
				$kodePrinter = getPrinterKodeByIPAndKodeCetak($IP, $labelDok);
				if ($kodePrinter != NULL) {
					$dataPasien = $this->pelayanan_ird_model->dataPrintKartuPasien($noReg);
					if ($dataPasien != NULL) {
						$nama = !empty($dataPasien->NAMA_PASIEN) ? $dataPasien->NAMA_PASIEN : '-';
						$alamat = !empty($dataPasien->ALAMAT) ? $dataPasien->ALAMAT : '-';
						$noRm = formatRmDelapanDigit($dataPasien->NORM);
						$rmStripped = substr($noRm, 0, 2) . '-' . substr($noRm, 2, 2) . '-' . substr($noRm, 4, 2) . '-' . substr($noRm, 6, 2);
						$rt = !empty($dataPasien->RT) ? $dataPasien->RT : '-';
						$rw = !empty($dataPasien->RW) ? $dataPasien->RW : '-';
						$kelurahan = !empty($dataPasien->KELURAHAN) ? $dataPasien->KELURAHAN : '-';
						$kecamatan = !empty($dataPasien->KECAMATAN) ? $dataPasien->KECAMATAN : '-';
						$kabupaten = !empty($dataPasien->KABUPATEN) ? $dataPasien->KABUPATEN : '-';

						$isiCetak[] = $nama;
						$isiCetak[] = $alamat . ' RT.' . $rt . ' RW.' . $rw . ' \r\n' . $kelurahan . ', ' . $kecamatan . ', ' . $kabupaten;
						$isiCetak[] = $rmStripped;
						$isiCetak[] = $noRm;

						$isiCetakStr = implode('#', $isiCetak);
						$jumlah = $this->reg_penunjang_model->getJumlahPrintByKodeCetak($kodeCetak);
						$newCetak = array(
							//'TCDOK_ID' => NULL, // next val
							'TCDOK_RCDOK_KODE' => $kodeCetak,
							'TCDOK_TKPAS_ID' => $dataPasien->TKPAS_ID,
							'TCDOK_NOREG' => $dataPasien->NOREG,
							'TCDOK_MR' => $dataPasien->NORM,
							//'TCDOK_TGL_CETAK' => DATE_7, //sysdate
							//'TCDOK_CETAK_KE' => NUMBER_22, //set in model
							//'TCDOK_LASTUPDATE' => DATE_7, //sysdate
							'TCDOK_USERUPDATE' => $this->session->userdata('userid'),
							'TCDOK_NORESEP' => NULL,
							'TCDOK_NOFAKTUR' => NULL,
							'TCDOK_IS_SUKSES' => '0',
							'TCDOK_IP_COMP_PEMINTA' => $IP,
							'TCDOK_ISI_CETAK' => $isiCetakStr,
							'REF_PRINTER_RPRINT_KODE' => $kodePrinter,
							'TCDOK_JML_CETAK' => $jumlah
						);
						if ($this->reg_penunjang_model->addTransCetakDokLabel($newCetak) == TRUE) {
							$data['status'] = TRUE;
							$data['message'] = "Cetak Label Berhasil";
						} else {
							$data['status'] = FALSE;
							$data['message'] = "Proses cetak label gagal";
						}
					} else {
						$data['message'] = "Data dengan No Registrasi $noReg tidak ditemukan";
					}
				} else {
					$data['message'] = 'Printer tidak di temukan, Hubungi Adminstrator';
				}
			} else {
				$data['message'] = 'Identitas document tidak terdaftar. Hubungi Administrator';
			}
		} else {
			$data['validation'] = "No Registrasi harus dikirim";
		}
		echo json_encode($data);
	}

	public function prosesCetakRmkRegBayi() {
		$this->load->model('pelayanan_penunjang/reg_penunjang_model');
		$data = array(
			'status' => FALSE,
			'message' => NULL
		);
		if (!empty($_POST['noReg'])) {
			$noReg = $_POST['noReg'];
			$labelDok = 'cetak_rmk_inap';
			$arrKode = getKonstanta($labelDok); //kata kunci cetak job list
			$kodeCetak = $arrKode[0];
			$IP = $_SERVER["REMOTE_ADDR"];
			$isiCetak = '';
			if ($kodeCetak != NULL OR $kodeCetak != '') {// validasi kode document
				$kodePrinter = getPrinterKodeByIPAndKodeCetak($IP, $labelDok);
				if ($kodePrinter != NULL) {
					$dataPasien = $this->pelayanan_ird_model->dataPrintRmk($noReg);
					if ($dataPasien != NULL) {
						$alamat = !empty($dataPasien->ALAMAT) ? $dataPasien->ALAMAT : '-';
						$noTelp = !empty($dataPasien->NOTELP) ? $dataPasien->NOTELP : '-';
						$isiCetak = array(
							'noRm' => setRmSeparator($dataPasien->NORM),
							'namaPasien' => !empty($dataPasien->NAMA_PASIEN) ? $dataPasien->NAMA_PASIEN : '-',
							'statusPerkawinan' => !empty($dataPasien->STATUS_KAWIN) ? $dataPasien->STATUS_KAWIN : '-',
							'namaAyah' => !empty($dataPasien->NAMA_AYAH) ? $dataPasien->NAMA_AYAH : '-',
							'umurPasien' => !empty($dataPasien->UMUR) ? $dataPasien->UMUR . 'Thn' . '' : '-',
							'namaIbu' => !empty($dataPasien->NAMA_IBU) ? $dataPasien->NAMA_IBU : '-',
							'agama' => !empty($dataPasien->AGAMA) ? $dataPasien->AGAMA : '-',
							'namaSuami' => !empty($dataPasien->NAMA_SUTRI) ? $dataPasien->NAMA_SUTRI : '-',
							'golonganDarah' => !empty($dataPasien->GOLDAR) ? $dataPasien->GOLDAR : '-',
							'alamatNoTelp' => $alamat . ' ' . $noTelp,
							'kasusPolisi' => '-', // ditulis manual oleh user
							'caraBayar' => !empty($dataPasien->CARA_BAYAR) ? $dataPasien->CARA_BAYAR : '-',
							'tanggalLahir' => !empty($dataPasien->TGL_LAHIR) ? $dataPasien->TGL_LAHIR : '-',
							'tempatLahir' => !empty($dataPasien->TEMPAT_LAHIR) ? $dataPasien->TEMPAT_LAHIR : '-',
							'noAsuransiUtama' => '-', //
							'noAsuransiLain' => '-', //
							'pekerjaanPasien' => !empty($dataPasien->PEKERJAAN_PASIEN) ? $dataPasien->PEKERJAAN_PASIEN : '-',
							'namaPic' => !empty($dataPasien->NAMA_PENANGGUNG_JAWAB) ? $dataPasien->NAMA_PENANGGUNG_JAWAB : '-',
							'pendidikanPasien' => !empty($dataPasien->PENDIDIKAN_PASIEN) ? $dataPasien->PENDIDIKAN_PASIEN : '-',
							'pendidikanAyah' => !empty($dataPasien->PENDIDIKAN_AYAH) ? $dataPasien->PENDIDIKAN_AYAH : '-',
							'pekerjaanAyah' => !empty($dataPasien->PEKERJAAN_AYAH) ? $dataPasien->PEKERJAAN_AYAH : '-',
							'pendidikanIbu' => !empty($dataPasien->PENDIDIKAN_IBU) ? $dataPasien->PENDIDIKAN_IBU : '-',
							'pekerjaanIbu' => !empty($dataPasien->PEKERJAAN_IBU) ? $dataPasien->PEKERJAAN_IBU : '-',
							'pendidikanPasangan' => !empty($dataPasien->PENDIDIKAN_SUTRI) ? $dataPasien->PENDIDIKAN_SUTRI : '-',
							'pekerjaanPasangan' => !empty($dataPasien->PEKERJAAN_SUTRI) ? $dataPasien->PEKERJAAN_SUTRI : '-',
							'prosMasuk' => !empty($dataPasien->PROSEDUR_MASUK) ? $dataPasien->PROSEDUR_MASUK : '-',
							'kunjunganKe' => !empty($dataPasien->NO_KE) ? $dataPasien->NO_KE : '1', //kunjunga ke
							'tglMasuk' => !empty($dataPasien->TGL_REG) ? $dataPasien->TGL_REG : '-',
							'jamMasuk' => !empty($dataPasien->JAM_REG) ? $dataPasien->JAM_REG : '-',
							'ruangRawat' => !empty($dataPasien->RUANG_RAWAT) ? $dataPasien->RUANG_RAWAT : '-',
							'kelasRawat' => !empty($dataPasien->KELAS_RAWAT) ? $dataPasien->KELAS_RAWAT : '-',
							'smf' => !empty($dataPasien->SMF) ? $dataPasien->SMF : '-',
							'diagnosisMasuk' => !empty($dataPasien->DIAGNOSA) ? $dataPasien->DIAGNOSA : '-',
							'namaPerawat' => '-', // ditulis manual oleh user
							'petugasRegistrasi' => $this->session->userdata('username'),
							'namaDokter' => !empty($dataPasien->DOKTER) ? $dataPasien->DOKTER : '-',
							'tglKeluar' => '-', // ditulis manual oleh user
							'keadaanKeluar' => '-', // ditulis manual oleh user
							'caraKeluar' => '-', // ditulis manual oleh user
							'diagnosisUtama' => '-', // ditulis manual oleh user
							'kodeDiagnosisUtama' => '-', // ditulis manual oleh user
							'diagnosisLain1' => '-', // ditulis manual oleh user
							'kodeDiagnosisLain1' => '-', // ditulis manual oleh user
							'komplikasiLain1' => '-', // ditulis manual oleh user
							'kodeKomplikasiLain1' => '-', // ditulis manual oleh user
							'diagnosisLain2' => '-', // ditulis manual oleh user
							'kodeDiagnosisLain2' => '-', // ditulis manual oleh user
							'komplikasiLain2' => '-', // ditulis manual oleh user
							'kodeKomplikasiLain2' => '-', // ditulis manual oleh user
							'diagnosisLain3' => '-', // ditulis manual oleh user
							'kodeDiagnosisLain3' => '-', // ditulis manual oleh user
							'komplikasiLain3' => '-', // ditulis manual oleh user
							'kodeKomplikasiLain3' => '-', // ditulis manual oleh user
							'penyebabLuarCedera' => '-', // ditulis manual oleh user
							'namaOperasiTindakan1' => '-', // ditulis manual oleh user
							'tglOperasiTindakan1' => '-', // ditulis manual oleh user
							'kodeIcdOperasiTindakan1' => '-', // ditulis manual oleh user
							'namaOperasiTindakan5' => '-', // ditulis manual oleh user
							'tglOperasiTindakan5' => '-', // ditulis manual oleh user
							'kodeIcdOperasiTindakan5' => '-', // ditulis manual oleh user
							'namaOperasiTindakan2' => '-', // ditulis manual oleh user
							'tglOperasiTindakan2' => '-', // ditulis manual oleh user
							'kodeIcdOperasiTindakan2' => '-', // ditulis manual oleh user
							'namaOperasiTindakan6' => '-', // ditulis manual oleh user
							'tglOperasiTindakan6' => '-', // ditulis manual oleh user
							'kodeIcdOperasiTindakan6' => '-', // ditulis manual oleh user
							'namaOperasiTindakan3' => '-', // ditulis manual oleh user
							'tglOperasiTindakan3' => '-', // ditulis manual oleh user
							'kodeIcdOperasiTindakan3' => '-', // ditulis manual oleh user
							'namaOperasiTindakan7' => '-', // ditulis manual oleh user
							'tglOperasiTindakan7' => '-', // ditulis manual oleh user
							'kodeIcdOperasiTindakan7' => '-', // ditulis manual oleh user
							'namaOperasiTindakan4' => '-', // ditulis manual oleh user
							'tglOperasiTindakan4' => '-', // ditulis manual oleh user
							'kodeIcdOperasiTindakan4' => '-', // ditulis manual oleh user
							'namaOperasiTindakan8' => '-', // ditulis manual oleh user
							'tglOperasiTindakan8' => '-', // ditulis manual oleh user
							'kodeIcdOperasiTindakan8' => '-', // ditulis manual oleh user
							'infeksiNosokomial' => '-', // ditulis manual oleh user
							'penyebabNosokomial' => '-', // ditulis manual oleh user
							'imunisasiCek' => '-', // ditulis manual oleh user
							'namaImunisasi' => '-', // ditulis manual oleh user
							'pengobatanRadTerapi' => '-', // ditulis manual oleh user
							'transfusiDarah' => '-', // ditulis manual oleh user
							'akibatKematian' => '-', // ditulis manual oleh user
							'dokterPemulang' => '-', // ditulis manual oleh user
						);
						$isiCetakStr = implode('#', $isiCetak);
						$jumlah = $this->reg_penunjang_model->getJumlahPrintByKodeCetak($kodeCetak);
						$newCetak = array(
							//'TCDOK_ID' => NULL, // next val
							'TCDOK_RCDOK_KODE' => $kodeCetak,
							'TCDOK_TKPAS_ID' => $dataPasien->TKPAS_ID,
							'TCDOK_NOREG' => $dataPasien->NOREG,
							'TCDOK_MR' => $dataPasien->NORM,
							//'TCDOK_TGL_CETAK' => DATE_7, //sysdate
							//'TCDOK_CETAK_KE' => NUMBER_22, //set in model
							//'TCDOK_LASTUPDATE' => DATE_7, //sysdate
							'TCDOK_USERUPDATE' => $this->session->userdata('userid'),
							'TCDOK_NORESEP' => NULL,
							'TCDOK_NOFAKTUR' => NULL,
							'TCDOK_IS_SUKSES' => '0',
							'TCDOK_IP_COMP_PEMINTA' => $IP,
							'TCDOK_ISI_CETAK' => $isiCetakStr,
							'REF_PRINTER_RPRINT_KODE' => $kodePrinter,
							'TCDOK_JML_CETAK' => $jumlah
						);
						if ($this->reg_penunjang_model->addTransCetakDokLabel($newCetak) == TRUE) {
							$data['status'] = TRUE;
							$data['message'] = "Cetak Label Berhasil";
						} else {
							$data['status'] = FALSE;
							$data['message'] = "Proses cetak label gagal";
						}
					} else {
						$data['message'] = "Data dengan No Registrasi $noReg tidak ditemukan";
					}
				} else {
					$data['message'] = 'Printer tidak di temukan, Hubungi Adminstrator';
				}
			} else {
				$data['message'] = 'Identitas document tidak terdaftar. Hubungi Administrator';
			}
		} else {
			$data['validation'] = "No Registrasi harus dikirim";
		}
		echo json_encode($data);
	}

	public function loadKunjunganBayi() {
		$response = array(
			'kunjungan' => array(),
			'cara_bayar' => array(),
			'diagnosa_masuk' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db_kunjungan = $this->pelayanan_ird_model->loadKunjunganBayi($post);
			if ($db_kunjungan) {
				$response['kunjungan'] = $db_kunjungan->result_array();
				$db_cara_bayar = $this->pelayanan_ird_model->loadTransCaraBayar($post);
				if ($db_cara_bayar) {
					$response['cara_bayar'] = $db_cara_bayar->result_array();
				}
				$db_diagnosa = $this->pelayanan_ird_model->loadDiagnosaMasuk($post);
				if ($db_diagnosa) {
					$response['diagnosa_masuk'] = $db_diagnosa->result_array();
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function form_jaminan() {
		$response = array(
			'valid' => false,
			'data' => '',
			'msg' => ''
		);
		if (!empty($_POST['counter'])) {
			$response['valid'] = true;
			$response['data'] = $this->load->view('pelayanan/view_form_jaminan', $this->input->post(), TRUE);
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

}
