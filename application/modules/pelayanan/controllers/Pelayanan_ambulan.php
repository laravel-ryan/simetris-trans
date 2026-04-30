<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Pelayanan_ambulan extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('application_helper');
		$this->load->helper('pelayanan_irj_helper');
		$this->load->library('form_validation');
		$model = array('menu_model', 'pelayanan/ambulan_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$this->menu['active'] = 3;
		$arrKode = getKonstanta('lain_lain_sopir_ambulan'); //kata kunci option lain lain di mst sopri ambulan
		$data['kodeLainLainSopirAmbulan'] = $arrKode[0];
		$this->render('pelayanan/view_ambulan', $data, $this->menu, FALSE);
	}

	/*
	 * AKSI GET Poliklinik
	 */

	public function loadPoliklinik() {
		if (!empty($_POST['key'])) {
			$key = strtolower($_POST['key']);
			$varKonstantaTabelSubPoli = '';
			if (!empty($_POST['varKonstantaTabelSubPoli'])) {
				$varKonstantaTabelSubPoli = $_POST['varKonstantaTabelSubPoli'];
			}
			$data = $this->ambulan_model->getPoliklinikByJenisPelayanan($key, $varKonstantaTabelSubPoli);
			$respon = '';
			if ($data != NULL) {
				$i = 0;
				foreach ($data as $row) {
					$i++;
					$respon .= '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
				}
				if ($i > 1) {
					$respon = '<option value="">...</option>' . $respon;
				}
				echo $respon;
			} else {
				echo '<option value="">...</option>';
			}
		}
	}

	/*
	 * get data poliklinik tanpa batasan session user
	 */

	public function loadPoliklinikAllUser() {

		if (!empty($_POST['key'])) {
			$key = strtolower($_POST['key']);
			$varKonstantaTabelSubPoli = '';
			if (!empty($_POST['varKonstantaTabelSubPoli'])) {
				$varKonstantaTabelSubPoli = $_POST['varKonstantaTabelSubPoli'];
			}
			$data = $this->ambulan_model->getPoliklinikByJenisPelayananAllUser($key, $varKonstantaTabelSubPoli);
			$respon = '';
			if ($data != NULL) {
				$i = 0;
				foreach ($data as $row) {
					$i++;
					$respon .= '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
				}
				if ($i > 1) {
					$respon = '<option value="">...</option>' . $respon;
				}
				echo $respon;
			} else {
				echo '<option value="">...</option>';
			}
		}
	}

	/*
	 * AKSI GET sub Poliklinik
	 */

	public function loadSubPoliklinik() {
		if (!empty($_POST['key'])) {
			$key = strtolower($_POST['key']);
			$varKonstantaTabelSubPoli = '';
			if (!empty($_POST['varKonstantaTabelSubPoli'])) {
				$varKonstantaTabelSubPoli = $_POST['varKonstantaTabelSubPoli'];
			}
			$data = $this->ambulan_model->getSubPoliklinikByPoliklinik($key, $varKonstantaTabelSubPoli);
			$respon = '';
			if ($data != NULL) {
				$i = 0;
				foreach ($data as $row) {
					$i++;
					$respon .= '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
				}
				if ($i > 1) {
					$respon = '<option value="">...</option>' . $respon;
				}
				echo $respon;
			} else {
				echo '<option value="">...</option>';
			}
		}
	}

	/*
	 * get data sub poliklinik tanpa batasan session user
	 */

	public function loadSubPoliklinikAllUser() {
		if (!empty($_POST['key'])) {
			$key = strtolower($_POST['key']);
			$varKonstantaTabelSubPoli = '';
			if (!empty($_POST['varKonstantaTabelSubPoli'])) {
				$varKonstantaTabelSubPoli = $_POST['varKonstantaTabelSubPoli'];
			}
			$data = $this->ambulan_model->getSubPoliklinikByPoliklinikAllUser($key, $varKonstantaTabelSubPoli);
			$respon = '';
			if ($data != NULL) {
				$i = 0;
				foreach ($data as $row) {
					$i++;
					$respon .= '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
				}
				if ($i > 1) {
					$respon = '<option value="">...</option>' . $respon;
				}
				echo $respon;
			} else {
				echo '<option value="">...</option>';
			}
		}
	}

	/*
	 * proses pencarian pasien kunjungan all instalasi
	 */

	function aksesPoliklinikPacu() {
		$kodePoliPacu = '021401';
		$akses = true;
		$isAdmin = $this->session->userdata('isadmin');
		if ($isAdmin == '0') {
			$groupUnitIn = $this->session->userdata('group_unit');
			$explode = explode('#', $groupUnitIn);
			$data = in_array($kodePoliPacu, $explode);
			if ($data == 1) {
				$akses = true;
			} else {
				$akses = false;
			}
		}
		return $akses;
	}

	public function cariPasien() {
		$data = array(
			'data' => NULL,
			'message' => NULL
		);
		$isValid = FALSE;
		if (
				(
				(
				!empty($_POST['cari_no_rm']) ||
				!empty($_POST['cari_no_reg']) ||
				!empty($_POST['cari_no_order']) ||
				!empty($_POST['cari_nama'])
				) ||
				(
				!empty($_POST['cari_tgl_reg_awal']) &&
				!empty($_POST['cari_tgl_reg_akhir'])
				)
				) &&
				(
				!empty($_POST['cari_kode_jenis_pelayanan']) ||
				!empty($_POST['cari_kode_poliklinik'])
				)
		) {
			$cari_tgl_reg_awal = date('Y-m-d', strtotime($_POST['cari_tgl_reg_awal']));
			$cari_tgl_reg_akhir = date('Y-m-d', strtotime($_POST['cari_tgl_reg_akhir']));
			$selisih_hari = (strtotime($cari_tgl_reg_akhir) - strtotime($cari_tgl_reg_awal)) / (60 * 60 * 24);
			if ($selisih_hari > 31) {
				$data['message'] = "Selisih pencarian tanggal Registrasi maksimal 31 hari";
			} else {
				$isValid = TRUE;
			}
		}
		if ($isValid == FALSE) {
			if (empty($data['message'])) {
				$data['message'] = "Masukkan tanggal registrasi dan jenis pelayanan";
			}
		} else {
			if (!(empty($_POST['cek_jenis_pelayanan'])) || !(empty($_POST['cari_kode_jenis_pelayanan']))) {
				$cari_tgl_reg_awal = $_POST['cari_tgl_reg_awal'];
				$cari_tgl_reg_akhir = $_POST['cari_tgl_reg_akhir'];
				$cari_no_reg = strtolower($_POST['cari_no_reg']);
				$cari_no_rm = str_replace('.', '', $_POST['cari_no_rm']);
				$cari_nama = strtolower($_POST['cari_nama']);
				$cari_no_order = !empty($_POST['cari_no_order']) ? trim($_POST['cari_no_order']) : '';
				$pelayanan = '';
				if (!empty($_POST['cari_kode_jenis_pelayanan'])) {
					$pelayanan = $_POST['cari_kode_jenis_pelayanan'];
				}
				$poliklinik = '';
				if (!empty($_POST['cari_kode_poliklinik'])) {
					$poliklinik = $_POST['cari_kode_poliklinik'];
				}
				$sub_poliklinik = '';
				if (!empty($_POST['cari_kode_sub_poliklinik'])) {
					$sub_poliklinik = $_POST['cari_kode_sub_poliklinik'];
				}
				$status_bayar = '';
				if (!empty($_POST['cari_kode_status_bayar'])) {
					$status_bayar = $_POST['cari_kode_status_bayar'];
				}
				$status_pelayanan = '';
				if (!empty($_POST['cari_kode_status_pelayanan'])) {
					$status_pelayanan = $_POST['cari_kode_status_pelayanan'];
				}

				$cekTglReg = '0';
				if (!empty($_POST['cek_tgl_reg'])) {
					$cekTglReg = '1';
				}
				$cekNoReg = '0';
				if (!empty($_POST['cek_no_reg'])) {
					$cekNoReg = '1';
				}
				$cekNoRm = '0';
				if (!empty($_POST['cek_no_rm'])) {
					$cekNoRm = '1';
				}
				$cekNama = '0';
				if (!empty($_POST['cek_nama'])) {
					$cekNama = '1';
				}
				$cekNoOrder = '0';
				if (!empty($_POST['cek_no_order'])) {
					$cekNoOrder = '1';
				}
				$cekPelayanan = '0';
				if (!empty($_POST['cek_jenis_pelayanan'])) {
					$cekPelayanan = '1';
				}
				$cekPoli = '0';
				if (!empty($_POST['cek_poliklinik'])) {
					$cekPoli = '1';
				}
				$cekSubPoli = '0';
				if (!empty($_POST['cek_sub_poliklinik'])) {
					$cekSubPoli = '1';
				}
				$cekStatusBayar = '0';
				if (!empty($_POST['cek_status_bayar'])) {
					$cekStatusBayar = '1';
				}
				$cekStatusPelayanan = '0';
				if (!empty($_POST['cek_status_pelayanan'])) {
					$cekStatusPelayanan = '1';
				}
				$varKonstantaTabelSubPoli = '';
				if (!empty($_POST['varKonstantaTabelSubPoli'])) {
					$varKonstantaTabelSubPoli = $_POST['varKonstantaTabelSubPoli'];
				}
				$akses = $this->aksesPoliklinikPacu();
				$dataCari = array(
					'cek_tgl_reg' => $cekTglReg, /*					 * ceklis tanggal registrasi* */
					'tgl_awal' => $cari_tgl_reg_awal, /*					 * tanggal registrasi awal* */
					'tgl_akhir' => $cari_tgl_reg_akhir, /*					 * tanggal registrasi akhir* */
					'cek_no_reg' => $cekNoReg, /*					 * ceklis nomer registrasi* */
					'no_reg' => $cari_no_reg, /*					 * input nomer registrasi* */
					'cek_no_rm' => $cekNoRm, /*					 * ceklis nomer RM* */
					'no_rm' => $cari_no_rm, /*					 * input nomer RM* */
					'cek_nama' => $cekNama, /*					 * ceklis nama* */
					'cari_nama' => $cari_nama, /*					 * input nama* */
					'cek_no_order' => $cekNoOrder, /*					 * ceklis nomer order* */
					'no_order' => $cari_no_order, /*					 * input nomer order* */
					'cek_pasien_luar' => '', /*					 * ceklis pasien luar */
					'pasien_luar_nama' => '', /*					 * input nama pasien luar* */
					'cek_ruang_rawat' => '', /*					 * ceklis ruang rawat* */
					'kode_ruang_rawat' => '', /*					 * kode ruang rawat* */
					'cek_jenis_pelayanan' => $cekPelayanan, /*					 * ceklis jenis pelayanan(unit instalasi)* */
					'kode_pelayanan' => $pelayanan, /*					 * kode pelayanan* */
					'cek_poliklinik' => $cekPoli, /*					 * ceklis poliklinik* */
					'kode_poli' => $poliklinik, /*					 * kode poli* */
					'cek_sub_poliklinik' => $cekSubPoli, /*					 * ceklis sup poli* */
					'kode_sub_poli' => $sub_poliklinik, /*					 * kode sup poliklinik* */
					'cek_status_bayar' => $cekStatusBayar, /** checklis status bayar* */
					'kode_status_bayar' => $status_bayar, /*					 * kode status bayar* */
					'cek_status_pelayanan' => $cekStatusPelayanan, /** checklis status pelayanan * */
					'kode_status_pelayanan' => $status_pelayanan, /*					 * kode status pelayanan * */
					'varKonstantaTabelSubPoli' => $varKonstantaTabelSubPoli,
					'varShowStopHariRawat' => !empty($_POST['varShowStopHariRawat']) ? $_POST['varShowStopHariRawat'] : '',
					'is_produk_hasil_manual' => !empty($_POST['cari_produk_hasil_manual']) ? TRUE : FALSE,
					'akses' => $akses
				);
				$dataResult = $this->ambulan_model->cariPasien($dataCari);
				//print_r($dataResult);exit;
				if ($dataResult != NULL) {
					$i = 1;
					$stringRow = '';
					foreach ($dataResult as $row) {
						$stopharirawat = '';
						$stringRow .= '<tr id="' . $row->TKPAS_ID . '" norm="' . $row->MPAS_NORM . '" noReg="' . $row->TKPAS_NOREG . '" poliklinik="' . $row->MST_UNIT_INSTALASI_MINS_KODE . '" ruangterakhir="' . $row->MSR_KODE . '" class="cari">';
						$stringRow .= '<td>' . $i . '</td>';
						$stringRow .= '<td>' . $row->TKPAS_TGL_REG . '</td>';
						$stringRow .= '<td>' . $row->TKPAS_NOREG . '</td>';
						if (substr($row->MPAS_NORM, 0, 1) == 'x' || substr($row->MPAS_NORM, 0, 1) == 'X') {
							$stringRow .= '<td>&nbsp;</td>';
						} else {
							$stringRow .= '<td>' . $row->MPAS_NORM . '</td>';
						}
						if (!empty($_POST['varShowSod'])) {
							if (!empty($row->SOD_PA)) {
								$stringRow .= '<td>' . $row->SOD_PA . '</td>';
							} else {
								$stringRow .= '<td></td>';
							}
						}
						$stringRow .= '<td nowrap>' . $row->MPAS_NAMA . '</td>';
						$stringRow .= '<td>' . $row->JENIS_PELAYANAN . '</td>';
						$stringRow .= '<td>' . $row->RUANG_POLI . '</td>';
						if (!empty($_POST['varShowProsedurMasuk'])) {
							if (!empty($row->PROSEDUR_MASUK)) {
								$stringRow .= '<td>' . $row->PROSEDUR_MASUK . '</td>';
							} else {
								$stringRow .= '<td></td>';
							}
						}
						if (!empty($_POST['varShowJenisHC'])) {
							if (!empty($row->JENIS_KUNJ_HC)) {
								$stringRow .= '<td>' . $row->JENIS_KUNJ_HC . '</td>';
							} else {
								$stringRow .= '<td></td>';
							}
						}
						$stringRow .= '<td>' . $row->PELAYANAN . '</td>';
						$stringRow .= '<td>' . $row->BAYAR . '</td>';
						if (!empty($_POST['varShowStopHariRawat'])) {
							$stopharirawat = (!empty($row->STOP) && $row->STOP > 0) ? '<td>Sudah Stop</td>' : '<td>-</td>';
						}
						$stringRow .= $stopharirawat;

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
		}
		echo json_encode($data);
	}

	function pencarianKotaKec() {
		if (!empty($_GET['q'])) {
			$isKota = intval($_GET['isKota']);
			$key = strtolower($_GET['q']);
			$query = $this->ambulan_model->getKotaKec($key, $isKota);
			if ($query != NULL) {
				foreach ($query as $row) {
					$data[] = array("id" => $row->MKTAMBUL_KODE, "text" => $row->MKTAMBUL_NAMA_TUJUAN);
				}
			} else {
				$data[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
			}
			echo json_encode($data);
		}
	}

	public function getKmKotaTujuanAmbulan() {
		if (!empty($_POST['kode'])) {
			$data = $this->ambulan_model->getKmKotaTujuanAmbulan($_POST['kode']);
			if ($data != NULL) {
				echo $data->MKTAMBUL_JML_KM;
			} else {
				echo NULL;
			}
		} else {
			echo NULL;
		}
	}

	/*
	 * fungsi untuk menghitung harga pelayanan ambulan
	 */

	public function hitungHargaAmbulan($dataInput) {
		//deklarasi hasil
		$stringProses = ''; //hanya untuk tres proses yang dilakukan
		$data['unit_instalsai'] = '';
		$data['kode_produk'] = '';
		$data['tarif_total'] = 0;
		$data['tarif_jarak'] = 0;
		$data['tarif_km_tambahan'] = 0;
		$data['tarif_perawat'] = 0;
		$data['tarif_dokter'] = 0;
		$data['tarif_dokter_sp'] = 0;
		$data['persen_pp'] = 0;
		$data['status'] = FALSE;
		$data['message'] = '';
		$data['proses'] = '';
		//deklarasi input
		$id_kunj = $dataInput['id_kunj'];
		$no_pol = $dataInput['no_pol'];
		$is_jenazah = $dataInput['is_jenazah'];
		$is_darurat = $dataInput['is_darurat'];
		$is_dalam_kota = $dataInput['is_dalam_kota'];
		$jumlah_km_tambahan = $dataInput['jumlah_km_tambahan'];
		$is_airport = $dataInput['is_airport'];
		$tujuan = $dataInput['tujuan'];
		$jumlah_km_dasar = $dataInput['jumlah_km_dasar'];
		$jumlah_perawat = $dataInput['jumlah_perawat'];
		$jumlah_dokter = $dataInput['jumlah_dokter'];
		$jumlah_dokter_sp = $dataInput['jumlah_dokter_sp'];
		$jenis_pemakaian = $dataInput['jenis_pemakaian'];
		$jumlah_hari = $dataInput['jumlah_hari'];
		$isRujukan = $dataInput['isRujukan'];

		/*
		 * ambil unit instalasi
		 */
		$unit_instalsai = $this->ambulan_model->getUnitInstalasiByIdKunj($id_kunj);
		if ($unit_instalsai != NULL) {
			/*
			 * ambil AC tidak Ambulan 
			 */
			$is_ac = $this->ambulan_model->getIsAcAmbulan($no_pol);
			if ($is_ac != NULL) {
				/*
				 * cek MAP_AUTOTARIF, Ambil KODE_PRODUK
				 */
				$stringProses .='#is Jenazah ' . $is_jenazah;
				$stringProses .='#is daruart ' . $is_darurat;
				$stringProses .='#is ac ' . $is_ac;
				$kode_produk = $this->ambulan_model->getKodeProdukMapAutoTarif($is_jenazah, $is_darurat, $is_ac, $isRujukan);
				$stringProses .='#produk ' . $kode_produk;
				if ($kode_produk != NULL) {
					/*
					 * ambil tarif berdasarkan produk
					 */
					$data_tarif = $this->ambulan_model->getTarifAmbulanByProduk($kode_produk, $id_kunj);
					if ($data_tarif != NULL) {
						/*
						 * HITUNG TARIF
						 */
						$tarif_jarak = 0;
						$tarif_km_tambahan = 0;
						$tarif_perawat = 0;
						$tarif_dokter = 0;
						$tarif_dokter_sp = 0;
						$tarif_total = 0; /*						 * tarif akhir* */
						$persen_pp = 0;
						if ($is_dalam_kota == '1') {
							/*
							 * jika dalam kota
							 */
							$tarif_jarak = intval($data_tarif->MTRFAMB_DLMKOTA);
							$tarif_km_tambahan = (intval($jumlah_km_tambahan) * intval($data_tarif->MTRFAMB_KMDLMKOTA));
							//proses
							$stringProses .= '#tarif kota: (MTRFAMB_DLMKOTA) =' . $tarif_jarak;
							$stringProses .= '#tarif kota km tambahan : (' . $jumlah_km_tambahan . '*' . $data_tarif->MTRFAMB_KMDLMKOTA . ') = ' . $tarif_km_tambahan;
						} else if ($is_airport == '1') {
							/*
							 * jika tujuan adalah bandara
							 */
							$tarif_jarak = intval($data_tarif->MTRFAMB_AIRPORT);
							$tarif_km_tambahan = 0;
							$stringProses .= '#tarif bandara: ' . $tarif_jarak;
							$stringProses .= '#tarif bandara km tambahan : (tidak ada) = ' . $tarif_km_tambahan;
						} else if ($tujuan == '3') {
							/*
							 * jika tujuan adalah luar kota
							 */
							$tarif_jarak = intval($data_tarif->MTRFAMB_LUARKOTA) + (floatval($jumlah_km_dasar) * intval($data_tarif->MTRFAMB_KMLUARKOTA));
							$tarif_km_tambahan = (intval($jumlah_km_tambahan) * intval($data_tarif->MTRFAMB_KMLUARKOTA));
							$stringProses .= '#tarif luar kota : (' . $data_tarif->MTRFAMB_LUARKOTA . '+(' . $jumlah_km_dasar . '*' . $data_tarif->MTRFAMB_KMLUARKOTA . ')) = ' . $tarif_jarak;
							$stringProses .= '#tarif bandara km tambahan : (' . $jumlah_km_tambahan . '*' . $data_tarif->MTRFAMB_KMLUARKOTA . ') = ' . $tarif_km_tambahan;
						}

						//tarif pendamping
						if ($is_airport == '1') {
							/*
							 * jika tujuan adalah bandara 
							 */
							if (intval($jumlah_perawat) > 0) {
								$tarif_perawat = intval($jumlah_perawat) * intval($data_tarif->MTRFAMB_TRF_PERAWAT);
								$stringProses .= '#pendamping bandara perawat: ' . $jumlah_perawat . '*' . $data_tarif->MTRFAMB_TRF_PERAWAT . '=' . $tarif_perawat;
							}
							if (intval($jumlah_dokter) > 0) {
								$tarif_dokter = intval($jumlah_dokter) * intval($data_tarif->MTRFAMB_TRF_DOKTER);
								$stringProses .= '#pendamping bandara dokter: ' . $jumlah_dokter . '*' . $data_tarif->MTRFAMB_TRF_DOKTER . '=' . $tarif_dokter;
							}
							if (intval($jumlah_dokter_sp) > 0) {
								$tarif_dokter_sp = intval($jumlah_dokter_sp) * intval($data_tarif->MTRFAMB_TRF_DOKTERSP);
								$stringProses .= '#pendamping bandara dokter sp: ' . $jumlah_dokter_sp . '*' . $data_tarif->MTRFAMB_TRF_DOKTERSP . '=' . $tarif_dokter_sp;
							}
							$stringProses .= '#total pendamping bandara: ' . $tarif_perawat . '+' . $tarif_dokter . '+' . $tarif_dokter_sp . '=' . ($tarif_perawat + $tarif_dokter + $tarif_dokter_sp);
						} else if ($is_dalam_kota == '1') {
							/*
							 * jiak dapam kota
							 */
							if (intval($jumlah_perawat) > 0) {
								$tarif_perawat = intval($jumlah_perawat) * intval($data_tarif->MTRFAMB_TRF_PERAWAT);
								$stringProses .= '#pendamping kota perawat: ' . $jumlah_perawat . '*' . $data_tarif->MTRFAMB_TRF_PERAWAT . '=' . $tarif_perawat;
							}
							if (intval($jumlah_dokter) > 0) {
								$tarif_dokter = intval($jumlah_dokter) * intval($data_tarif->MTRFAMB_TRF_DOKTER);
								$stringProses .= '#pendamping kota dokter: ' . $jumlah_dokter . '*' . $data_tarif->MTRFAMB_TRF_DOKTER . '=' . $tarif_dokter;
							}
							if (intval($jumlah_dokter_sp) > 0) {
								$tarif_dokter_sp = intval($jumlah_dokter_sp) * intval($data_tarif->MTRFAMB_TRF_DOKTERSP);
								$stringProses .= '#pendamping kota dokter sp: ' . $jumlah_dokter_sp . '*' . $data_tarif->MTRFAMB_TRF_DOKTERSP . '=' . $tarif_dokter_sp;
							}
							$stringProses .= '#total pendamping kota: ' . $tarif_perawat . '+' . $tarif_dokter . '+' . $tarif_dokter_sp . '=' . ($tarif_perawat + $tarif_dokter + $tarif_dokter_sp);
						} else if ($tujuan == '3') {
							/*
							 * jika tujuan adalah luar kota
							 */
							if (intval($jumlah_perawat) > 0) {
								$tarif_perawat = intval($jumlah_perawat) * intval($data_tarif->MTRFAMB_TRF_PERAWAT_LUAR) * intval($jumlah_hari);
								$stringProses .= '#pendamping luar kota perawat: ' . $jumlah_perawat . '*' . $data_tarif->MTRFAMB_TRF_PERAWAT_LUAR . '*' . $jumlah_hari . '=' . $tarif_perawat;
							}
							if (intval($jumlah_dokter) > 0) {
								$tarif_dokter = intval($jumlah_dokter) * intval($data_tarif->MTRFAMB_TRF_DOKTER_LUAR) * intval($jumlah_hari);
								$stringProses .= '#pendamping luar kota dokter: ' . $jumlah_dokter . '*' . $data_tarif->MTRFAMB_TRF_DOKTER_LUAR . '*' . $jumlah_hari . '=' . $tarif_dokter;
							}
							if (intval($jumlah_dokter_sp) > 0) {
								$tarif_dokter_sp = intval($jumlah_dokter_sp) * intval($data_tarif->MTRFAMB_TRF_DOKTERSP_LUAR) * intval($jumlah_hari);
								$stringProses .= '#pendamping kota dokter sp: ' . $jumlah_dokter_sp . '*' . $data_tarif->MTRFAMB_TRF_DOKTERSP_LUAR . '*' . $jumlah_hari . '=' . $tarif_dokter_sp;
							}
							$stringProses .= '#total pendamping luar kota: ' . $tarif_perawat . '+' . $tarif_dokter . '+' . $tarif_dokter_sp . '=' . ($tarif_perawat + $tarif_dokter + $tarif_dokter_sp);
						}

						/*
						 * hitung total tarif
						 */
						if ($jenis_pemakaian == '3') {
							/*
							 * jika PP
							 */
							$persen_pp = $data_tarif->MTRFAMB_PERSEN_PP; //persen pengurang pp
							$tarif_pp_jarak = ($tarif_jarak * intval($data_tarif->MTRFAMB_PENGALI_PP));
							$tarif_pp_km_tambahan = ($tarif_km_tambahan * intval($data_tarif->MTRFAMB_PENGALI_PP));
							$tarif_total_pp = $tarif_pp_jarak + $tarif_pp_km_tambahan;
							$tarif_pp = $tarif_total_pp - ($tarif_total_pp * intval($data_tarif->MTRFAMB_PERSEN_PP) / 100);
							$tarif_total = $tarif_pp + $tarif_perawat + $tarif_dokter + $tarif_dokter_sp;
							$stringProses .= '#tarif pp dasar : (tarif dasar * ' . $data_tarif->MTRFAMB_PENGALI_PP . ') = ' . $tarif_jarak . '*' . $data_tarif->MTRFAMB_PENGALI_PP . ' = ' . $tarif_pp_jarak;
							$stringProses .= '#tarif pp km tambahan  : (tarif km tamb * ' . $data_tarif->MTRFAMB_PENGALI_PP . ') = ' . $tarif_km_tambahan . '*' . $data_tarif->MTRFAMB_PENGALI_PP . ' = ' . $tarif_pp_km_tambahan;
							$stringProses .= '#tarif pp awal : ' . $tarif_pp_jarak . '+' . $tarif_pp_km_tambahan . ' = ' . $tarif_total_pp;
							$stringProses .= '#tarif PP : ' . $tarif_total_pp . '-(' . $tarif_total_pp . '* ' . $data_tarif->MTRFAMB_PERSEN_PP . '/100) = ' . $tarif_pp;
							$stringProses .= '#Total: tarif pp + tarif pendamping = ' . $tarif_pp . '+' . $tarif_perawat . '+' . $tarif_dokter . ' +' . $tarif_dokter_sp . '=' . $tarif_total;
							$tarif_jarak = $tarif_pp_jarak;
							$tarif_km_tambahan = $tarif_pp_km_tambahan;
						} else {
							$tarif_total = $tarif_jarak + $tarif_km_tambahan + $tarif_perawat + $tarif_dokter + $tarif_dokter_sp;
							$stringProses .= '#Total: tarif jarak + tarif km tambahan + tarif pendamping = ' . $tarif_jarak . '+' . $tarif_km_tambahan . '+' . $tarif_perawat . '+' . $tarif_dokter . '+' . $tarif_dokter_sp . '=' . $tarif_total;
						}
						$data['unit_instalsai'] = $unit_instalsai;
						$data['kode_produk'] = $kode_produk;
						$data['tarif_total'] = $tarif_total;
						$data['tarif_jarak'] = $tarif_jarak;
						$data['tarif_km_tambahan'] = $tarif_km_tambahan;
						$data['tarif_perawat'] = $tarif_perawat;
						$data['tarif_dokter'] = $tarif_dokter;
						$data['tarif_dokter_sp'] = $tarif_dokter_sp;
						$data['persen_pp'] = $persen_pp;
						$data['proses'] = $stringProses;
						$data['status'] = TRUE;
					} else {
						/*
						 * tarif ambulan tidak diketahui
						 */
						$data['status'] = FALSE;
						$data['message'] = 'Proses Gagal, tarif ambulan tidak diketahui.';
					}
				} else {
					/*
					 * produk tidak ditemukan
					 */
					$data['status'] = FALSE;
					$data['message'] = 'Proses Gagal, Produk tidak diketahui.';
				}
			} else {
				/*
				 * error mobil tidak didapatkan
				 */
				$data['status'] = FALSE;
				$data['message'] = 'Proses Gagal, Mobil tidak diketahui.';
			}
		} else {
			$data['status'] = FALSE;
			$data['message'] = 'Proses Gagal, Pasien tidak memiliki unit instalasi.';
		}
		return $data;
	}

	/*
	 * proses aksi untuk ambulan
	 */

	public function aksiAmbulan() {
		$this->load->helper('application_helper');
		$data = array(
			'data' => NULL,
			'status' => FALSE,
			'message' => NULL,
			'proses' => NULL
		);
		$aksi = $_POST['ip_aksi'];
		if ($aksi == 'insert') {//simpan data
			if (!empty($_POST['ip_id'])) {
				/*
				 * proses update
				 */
				$idPly = '';
				//START HITUNG ULANG HARGA
				$row = $this->ambulan_model->getDataUdateAmbulan($_POST['ip_id']);
				if ($row != NULL) {
					//deklarasi input
					$idPly = $row->ID_PLY;
					$id_kunj = $row->ID_KUNJ;
					$no_pol = $row->KODE_AMBULAN;
					$is_jenazah = $row->IS_JENAZAH;
					$is_darurat = $row->IS_DARURAT;
					$is_dalam_kota = $row->IS_DLM_KOTA;
					$is_airport = $row->IS_AIRPORT;
					$isRujukan = $row->IS_RUJUKAN;
					$tujuan = '0';
					if ($is_airport == '1') {
						$tujuan = '1';
					} else if ($is_dalam_kota) {
						$tujuan = '2';
					} else {
						$tujuan = '3';
					}
					$jumlah_km_dasar = $row->KM_DASAR;
					$jumlah_km_tambahan = '0';
					if (!empty($_POST['ip_jumlah_km_tambahan'])) {
						$jumlah_km_tambahan = $_POST['ip_jumlah_km_tambahan'];
					}
					$jumlah_perawat = $this->input->post('ip_jumlah_perawat');
					$jumlah_dokter = $this->input->post('ip_jumlah_dokter_umum');
					$jumlah_dokter_sp = $this->input->post('ip_jumlah_dokter_spesialis');
					$jenis_pemakaian = $this->input->post('ip_status_pemakaian');
					$tanggal_berangkat = $row->TGL_BERANGKAT;
					$tanggal_kembali = $row->TGL_KEMBALI;
					$selisih_tgl = selisihTanggal(substr($tanggal_berangkat, 0, 10), substr($tanggal_kembali, 0, 10));
					$jumlah_hari = $selisih_tgl + 1;
					$dataInput = array(
						'id_kunj' => $id_kunj,
						'no_pol' => $no_pol,
						'is_jenazah' => $is_jenazah,
						'is_darurat' => $is_darurat,
						'is_dalam_kota' => $is_dalam_kota,
						'jumlah_km_tambahan' => $jumlah_km_tambahan,
						'is_airport' => $is_airport,
						'tujuan' => $tujuan,
						'jumlah_km_dasar' => $jumlah_km_dasar,
						'jumlah_perawat' => $jumlah_perawat,
						'jumlah_dokter' => $jumlah_dokter,
						'jumlah_dokter_sp' => $jumlah_dokter_sp,
						'jenis_pemakaian' => $jenis_pemakaian,
						'jumlah_hari' => $jumlah_hari,
						'isRujukan' => $isRujukan
					);
					$dataHarga = $this->hitungHargaAmbulan($dataInput);
					if ($dataHarga['status'] == TRUE) {
						$id = $_POST['ip_id'];
						$is_batal = '0';
						$alasan = NULL;
						$ket_batal = NULL;
						if (!empty($_POST['ip_status_batal'])) {
							$is_batal = '1';
							$alasan = $_POST['ip_alasan_batal'];
							if ($alasan == '99') {
								$ket_batal = $_POST['ip_ket_batal'];
							}
						}
						$data['proses'] = $dataHarga['proses'];

						if ($is_batal == '1') {
							$new_update_ambulan = array(
								'TAMBUL_KM' => $jumlah_km_tambahan,
								'TAMBUL_JML_PERAWAT' => $jumlah_perawat,
								'TAMBUL_JML_DOKTER' => $jumlah_dokter,
								'TAMBUL_JML_DOKTERSP' => $jumlah_dokter_sp,
								'TAMBUL_PEMAKAIAN' => $jenis_pemakaian,
								'TAMBUL_NOMINAL_JARAK' => $dataHarga['tarif_jarak'],
								'TAMBUL_NOMINAL_KMTAMB' => $dataHarga['tarif_km_tambahan'],
								'TAMBUL_NOMINAL_PERAWAT' => $dataHarga['tarif_perawat'],
								'TAMBUL_NOMINAL_DOKTER' => $dataHarga['tarif_dokter'],
								'TAMBUL_NOMINAL_DOKTERSP' => $dataHarga['tarif_dokter_sp'],
								'TAMBUL_NOMINAL_PERSENPP' => $dataHarga['persen_pp'],
								'TAMBUL_ISBATAL' => $is_batal,
								'REF_ALASAN_RALS_KODE' => $alasan,
								'TAMBUL_USERBATAL' => $this->session->userdata('userid'),
								'TAMBUL_KET_BATAL' => $ket_batal
							);
						} else {
							$new_update_ambulan = array(
								'TAMBUL_KM' => $jumlah_km_tambahan,
								'TAMBUL_JML_PERAWAT' => $jumlah_perawat,
								'TAMBUL_JML_DOKTER' => $jumlah_dokter,
								'TAMBUL_JML_DOKTERSP' => $jumlah_dokter_sp,
								'TAMBUL_PEMAKAIAN' => $jenis_pemakaian,
								'TAMBUL_NOMINAL_JARAK' => $dataHarga['tarif_jarak'],
								'TAMBUL_NOMINAL_KMTAMB' => $dataHarga['tarif_km_tambahan'],
								'TAMBUL_NOMINAL_PERAWAT' => $dataHarga['tarif_perawat'],
								'TAMBUL_NOMINAL_DOKTER' => $dataHarga['tarif_dokter'],
								'TAMBUL_NOMINAL_DOKTERSP' => $dataHarga['tarif_dokter_sp'],
								'TAMBUL_NOMINAL_PERSENPP' => $dataHarga['persen_pp'],
								'TAMBUL_USERUPDATE' => $this->session->userdata('userid')
							);
						}


						if ($is_batal == '1') {
							$new_update_pelayanan = array(
								'TPPAS_HARGA' => $dataHarga['tarif_total'],
								'TPPAS_STATUS_BATAL' => $is_batal,
								'REF_ALASAN_RALS_KODE' => $alasan,
								'TPPAS_USERBATAL' => $this->session->userdata('userid'),
								'TPPAS_KET_BATAL' => $ket_batal
							);
						} else {
							$new_update_pelayanan = array(
								'TPPAS_HARGA' => $dataHarga['tarif_total'],
								'TPPAS_USERUPDATE' => $this->session->userdata('userid')
							);
						}
						if ($this->ambulan_model->updateAmbulan($id, $new_update_ambulan, $idPly, $new_update_pelayanan) == TRUE) {
							$data['status'] = TRUE;
							$data['message'] = 'Proses berhasil';
						} else {
							$data['status'] = FALSE;
							$data['message'] = 'Proses Gagal';
						}
					} else {
						$data['status'] = FALSE;
						$data['message'] = $dataHarga['message'];
					}
				} else {
					$data['message'] = 'Data Ambulan sebelumnya tidak ditemukan, Hubungi Administrator';
				}
				//END HITUNG ULANG HARGA
			} else {
				/*
				 * proses insert
				 */
				$is_airport = '0';
				$is_dalam_kota = '0';
				$is_jenazah = '0';
				$is_darurat = '0';
				/*
				 * Tujuan = 1 Bandara, 2 Kota, 3 Luar Kota
				 */
				$kode_tujuan = NULL;
				$alamat = NULL;

				$tujuan = $this->input->post('ip_tujuan');
				if ($tujuan == '1') {
					$is_airport = '1';
					$kode_tujuan = $_POST['ip_kota_tujuan'];
				} else {
					if (!empty($_POST['ip_kota_tujuan'])) {
						$kode_tujuan = $_POST['ip_kota_tujuan'];
					}
					if (!empty($_POST['ip_alamat_tujuan'])) {
						$alamat = $_POST['ip_alamat_tujuan'];
					}
				}
				if ($tujuan == '2') {
					$is_dalam_kota = '1';
				}
				/*
				 * pasien = 0, jenazah = 1
				 */
				$jenis_ambulan = $this->input->post('ip_jenis_ambulan');
				if ($jenis_ambulan == '1') {
					$is_jenazah = '1';
					$is_darurat = '0';
				} else {
					/* pemakaian
					 * 1 Antar, 2 Jemput, 3 Antar-Jemput
					 * Transportasi = 0
					 * Emergency = 1
					 */
					if (!empty($_POST['ip_jenis_pelayanan'])) {
						$jenis_pelayanan = $_POST['ip_jenis_pelayanan'];
						if ($jenis_pelayanan == '2') {
							$is_darurat = '1';
						}
					}
				}
				/*
				 * jumlah KM
				 */
				$jumlah_km_dasar = '0';
				$jumlah_km_tambahan = '0';
				if (!empty($_POST['ip_jumlah_km'])) {
					$jumlah_km_dasar = $_POST['ip_jumlah_km'];
				}
				if (!empty($_POST['ip_jumlah_km_tambahan'])) {
					$jumlah_km_tambahan = $_POST['ip_jumlah_km_tambahan'];
				}
				$no_pol = $this->input->post('ip_no_polisi');
				$no_reg = $this->input->post('ip_no_reg');
				/*
				 * jenis pemakaian
				 */
				$jenis_pemakaian = $this->input->post('ip_status_pemakaian');
				/*
				 * jumlah perawat / dokter /dokter sp
				 */
				$jumlah_perawat = $this->input->post('ip_jumlah_perawat');
				$jumlah_dokter = $this->input->post('ip_jumlah_dokter_umum');
				$jumlah_dokter_sp = $this->input->post('ip_jumlah_dokter_spesialis');
				/*
				 * jumlah hari
				 */
				$tanggal_transaksi = $this->input->post('ip_tgl_transaksi') . ' ' . $this->input->post('ip_jam_transaksi');
				$tanggal_berangkat = $this->input->post('ip_tgl_berangkat') . ' ' . $this->input->post('ip_jam_berangkat');
				$tanggal_kembali = $this->input->post('ip_tgl_kembali') . ' ' . $this->input->post('ip_jam_kembali');
				$selisih_tgl = selisihTanggal(substr($tanggal_berangkat, 0, 10), substr($tanggal_kembali, 0, 10));
				$jumlah_hari = $selisih_tgl + 1;

				$isRujukan = '0';
				$rujukan = '0';
				if (!empty($_POST['ip_rujukan'])) {
					$rujukan = $_POST['ip_rujukan'];
					$isRujukan = '1';
				}
				$kodePpkRs = '';
				if (!empty($_POST['ip_kode_ppk'])) {
					$kodePpkRs = $_POST['ip_kode_ppk'];
				}
				$namaPpkRs = '';
				if (!empty($_POST['ip_nama_ppk'])) {
					$namaPpkRs = $_POST['ip_nama_ppk'];
				}
				/*
				 * ###### PROSES HITUNG ########
				 */
				$id_kunj = $this->input->post('ip_kunj_id');
				$dataInput = array(
					'id_kunj' => $id_kunj,
					'no_pol' => $no_pol,
					'is_jenazah' => $is_jenazah,
					'is_darurat' => $is_darurat,
					'is_dalam_kota' => $is_dalam_kota,
					'jumlah_km_tambahan' => $jumlah_km_tambahan,
					'is_airport' => $is_airport,
					'tujuan' => $tujuan,
					'jumlah_km_dasar' => $jumlah_km_dasar,
					'jumlah_perawat' => $jumlah_perawat,
					'jumlah_dokter' => $jumlah_dokter,
					'jumlah_dokter_sp' => $jumlah_dokter_sp,
					'jenis_pemakaian' => $jenis_pemakaian,
					'jumlah_hari' => $jumlah_hari,
					'isRujukan' => $isRujukan
				);
				$dataHarga = $this->hitungHargaAmbulan($dataInput);
				if ($dataHarga['status'] == TRUE) {
					/*
					 * proses simpan pelayanan
					 */
					$waktuRawat = dateReverse($_POST['ip_tgl_transaksi']) . ' ' . $_POST['ip_jam_transaksi'];
					$id_rawat = $this->ambulan_model->getIdRawatByIdKunj($id_kunj, $waktuRawat);
					$data_pelayanan = array(
						'TPPAS_NOREG' => $no_reg,
						'TPPAS_NOMR' => $this->input->post('ip_no_rm'),
						'TPPAS_QTY' => '1',
						'TPPAS_HARGA' => $dataHarga['tarif_total'],
						'TPPAS_STATUS_BATAL' => '0',
						'TRANS_KUNJ_PASIEN_TKPAS_ID' => $id_kunj,
						'MST_PRODUK_MPRO_KODE' => $dataHarga['kode_produk'],
						'TPPAS_USERUPDATE' => $this->session->userdata('userid'),
						'TPPAS_USERINSERT' => $this->session->userdata('userid'),
						'REF_ALASAN_RALS_KODE' => NULL,
						'MST_UNIT_INSTALASI_MINS_KODE' => $dataHarga['unit_instalsai'], // ambil kunj
						'TRANS_RUANG_RAWAT_TRRWT_ID' => $id_rawat, // kalo rawat inap ambil di tran ruag rawat
						'MST_PAKET_TARIF_MPT_KODE' => NULL,
						'TPPAS_IS_CITO' => NULL
					);
					$new_data = array(
						'TRANS_KUNJ_PASIEN_TKPAS_ID' => $id_kunj,
						'TAMBUL_NOREG' => $no_reg,
						'TAMBUL_NOMR' => $this->input->post('ip_no_rm'),
						'MST_AMBULANCE_MAMBUL_KODE' => $no_pol,
						'MST_KT_TJN_AMB_MKTAMBUL_KODE' => $kode_tujuan,
						'TAMBUL_ALAMAT' => $alamat,
						'TAMBUL_NAMA_DRIVER' => strtoupper($this->input->post('ip_nama_driver')),
						'TAMBUL_IS_JENAZAH' => $is_jenazah,
						'TAMBUL_PEMAKAIAN' => $jenis_pemakaian,
						'TAMBUL_IS_DARURAT' => $is_darurat,
						'TAMBUL_IS_DLM_KOTA' => $is_dalam_kota,
						'TAMBUL_IS_AIRPORT' => $is_airport,
						'TAMBUL_KM' => $jumlah_km_tambahan,
						'TAMBUL_JML_PERAWAT' => $this->input->post('ip_jumlah_perawat'),
						'TAMBUL_JML_DOKTER' => $this->input->post('ip_jumlah_dokter_umum'),
						'TAMBUL_JML_DOKTERSP' => $this->input->post('ip_jumlah_dokter_spesialis'),
						'TAMBUL_ISBATAL' => '0',
						'REF_ALASAN_RALS_KODE' => NULL,
						'TAMBUL_USERUPDATE' => $this->session->userdata('userid'),
						'TAMBUL_USERINSERT' => $this->session->userdata('userid'),
						'MST_SPR_AMBUL_MSAMBUL_KODE' => $this->input->post('ip_kode_dirver'),
						'TAMBUL_NOMINAL_JARAK' => $dataHarga['tarif_jarak'],
						'TAMBUL_NOMINAL_KMTAMB' => $dataHarga['tarif_km_tambahan'],
						'TAMBUL_NOMINAL_PERAWAT' => $dataHarga['tarif_perawat'],
						'TAMBUL_NOMINAL_DOKTER' => $dataHarga['tarif_dokter'],
						'TAMBUL_NOMINAL_DOKTERSP' => $dataHarga['tarif_dokter_sp'],
						'TAMBUL_NOMINAL_PERSENPP' => $dataHarga['persen_pp'],
						'TAMBUL_STATUS_RUJUKAN' => $rujukan,
						'MST_PPKRS_MPPKRS_KODE' => $kodePpkRs,
						'TAMBUL_NAMA_RS' => $namaPpkRs
					);
					if ($this->ambulan_model->insertAmbulan($data_pelayanan, $new_data, $tanggal_berangkat, $tanggal_kembali, $tanggal_transaksi) == TRUE) {
						$data['status'] = TRUE;
						$data['message'] = 'Proses berhasil';
					} else {
						$data['status'] = FALSE;
						$data['message'] = 'Proses Gagal';
					}
					$data['proses'] = $dataHarga['proses'];
				} else {
					$data['status'] = FALSE;
					$data['message'] = $dataHarga['message'];
				}
				/*
				 * ########## END PROSES ###########
				 */
			}
		} else if ($aksi == "get") {
			if (!empty($_POST['no_reg'])) {
				$data = $this->ambulan_model->getAmbulanByNoReg($_POST['no_reg']);
				if ($data != NULL) {
					$i = 1;
					$totalTarif = 0;
					$stringListAmbulan = '';
					foreach ($data as $row) {
						$jenis_show = 'Transportasi';
						if ($row->TAMBUL_IS_JENAZAH == '1') {
							$jenis_show = 'Jenazah';
						}
						$tujuan_show = 'Luar Kota';
						if ($row->TAMBUL_IS_AIRPORT == '1') {
							$tujuan_show = 'Bandara';
						}
						if ($row->TAMBUL_IS_DLM_KOTA == '1') {
							$tujuan_show = 'Kota';
						}
						$arr_pemakaian = array(
							'0' => '',
							'1' => 'Antar',
							'2' => 'Jemput',
							'3' => 'Antar-Jemput'
						);

						$trStyle = '';
						if ($row->TAMBUL_ISBATAL == NULL || $row->TAMBUL_ISBATAL == '0') {
							$trStyle = ' style=""';
						} else {
							$trStyle = ' style="color: red"';
						}
						$stringListAmbulan .= '<tr class="row_data_ambulan" id="' . $row->TAMBUL_ID . '" ' . $trStyle . ' >';
						$stringListAmbulan .= '<td>' . $i . '</td>';
						$stringListAmbulan .= '<td>' . $row->TAMBUL_WAKTU_BERANGKAT . '</td>';
						$stringListAmbulan .= '<td>' . $row->TAMBUL_WAKTU_KEMBALI . '</td>';
						$stringListAmbulan .= '<td>' . $jenis_show . '</td>';
						$stringListAmbulan .= '<td>' . $row->MAMBUL_NOPOL . '</td>';
						$stringListAmbulan .= '<td>' . $tujuan_show . '</td>';
						$stringListAmbulan .= '<td style="text-align: center">' . $arr_pemakaian[$row->TAMBUL_PEMAKAIAN] . '</td>';
						$stringListAmbulan .= '<td style="text-align:center">' . $row->KM . '</td>';
						$stringListAmbulan .= '<td style="text-align: right">' . $this->addSeparatorTitik($row->TARIF) . '</td>';
						if ($row->TAMBUL_ISBATAL == '1') {
							$stringListAmbulan .= '<td style="text-align:center"><input type="checkbox" checked disabled=""/></td>';
							$stringListAmbulan .= '<td style="text-align:left">' . $row->RALS_NAMA . '</td>';
							if ($row->REF_ALASAN_RALS_KODE == '99') {
								$stringListAmbulan .= '<td style="text-align:left">' . $row->TAMBUL_KET_BATAL . '</td>';
							} else {
								$stringListAmbulan .= '<td style="text-align:left"></td>';
							}
						} else {
							$totalTarif = $totalTarif + intval($row->TARIF); //hitung tarif total jika tidak dibatalkan
							$stringListAmbulan .= '<td style="text-align:center"><input type="checkbox" disabled=""/></td>';
							$stringListAmbulan .= '<td style="text-align:left"></td>';
							$stringListAmbulan .= '<td style="text-align:left"></td>';
						}
						$stringListAmbulan .= '<td style="text-align: center">' . $row->TAMBUL_USERUPDATE . '</td>';
						$stringListAmbulan .= '</tr>';
						$i++;
					}
					$stringListAmbulan .= '<tr class="">';
					$stringListAmbulan .='<td>&nbsp;</td>';
					$stringListAmbulan .= '<td colspan="7" style="text-align:right"><b>Total Tarif</b></td>';
					$stringListAmbulan .= '<td style="text-align: right"><b>' . $this->addSeparatorTitik($totalTarif) . '</b></td>';
					$stringListAmbulan .= '<td colspan="4"></td>';
					$stringListAmbulan .= '</tr>';

					$data['data'] = $stringListAmbulan;
				} else {
					$data['data'] = NULL;
					$data['message'] = 'Tidak ada data ambulan';
				}
			} else {
				$data['message'] = 'No Registrasi harus ada';
			}
		} else if ($aksi == 'getById') {
			if (!empty($_POST['id'])) {
				$row = $this->ambulan_model->getAmbulanById($_POST['id']);
				if ($row != NULL) {
					$data_ip = array(
						"id" => $row->TAMBUL_ID,
						"waktu_transaksi" => !empty($row->WAKTU_TRANSAKSI) ? $row->WAKTU_TRANSAKSI : '',
						"waktu_berangkat" => !empty($row->WAKTU_BERANGKAT) ? $row->WAKTU_BERANGKAT : '',
						"waktu_kembali" => $row->WAKTU_KEMBALI,
						"no_pol" => $row->MST_AMBULANCE_MAMBUL_KODE,
						"is_jenazah" => $row->TAMBUL_IS_JENAZAH,
						"is_darurat" => $row->TAMBUL_IS_DARURAT,
						"nama_driver" => !empty($row->TAMBUL_NAMA_DRIVER) ? $row->TAMBUL_NAMA_DRIVER : '',
						"is_bandara" => $row->TAMBUL_IS_AIRPORT,
						"is_kota" => $row->TAMBUL_IS_DLM_KOTA,
						"kota_kec" => $row->MST_KT_TJN_AMB_MKTAMBUL_KODE,
						"text_kota" => $row->MKTAMBUL_NAMA_TUJUAN,
						"alamat" => $row->TAMBUL_ALAMAT,
						"status_pemakaian" => $row->TAMBUL_PEMAKAIAN,
						"km_tambahan" => $row->TAMBUL_KM,
						"km_dasar" => $row->MKTAMBUL_JML_KM,
						"jumlah_perawat" => $row->TAMBUL_JML_PERAWAT,
						"jumlah_dokter" => $row->TAMBUL_JML_DOKTER,
						"jumlah_dokter_sp" => $row->TAMBUL_JML_DOKTERSP,
						"is_batal" => $row->TAMBUL_ISBATAL,
						"alasan_batal" => $row->REF_ALASAN_RALS_KODE,
						"ket_batal" => !empty($row->TAMBUL_KET_BATAL) ? $row->TAMBUL_KET_BATAL : '',
						'kode_diver' => $row->MST_SPR_AMBUL_MSAMBUL_KODE,
						'rujukan' => !empty($row->TAMBUL_STATUS_RUJUKAN) ? $row->TAMBUL_STATUS_RUJUKAN : '0',
						'kodePpkRs' => !empty($row->MST_PPKRS_MPPKRS_KODE) ? $row->MST_PPKRS_MPPKRS_KODE : '',
						'namaPpkRs' => !empty($row->TAMBUL_NAMA_RS) ? $row->TAMBUL_NAMA_RS : '',
					);
					//echo json_encode($data_ip);
					$data['data'] = $data_ip;
				} else {
					//echo NULL;
					$data['message'] = 'Data tidak ditemukan';
				}
			} else {
				//echo NULL;
				$data['message'] = 'No Registrasi harus ada';
			}
		}

		echo json_encode($data);
	}

	/*
	 * mengambil data status kunjungan
	 */

	function statusKunjunganBolehUbahByNoReg() {
		$data = array(
			'status' => FALSE,
			'dataMeninggal' => NULL,
			'message' => ''
		);
		if (!empty($_POST['no_reg'])) {
			$noReg = $_POST['no_reg'];
			$data['dataMeninggal'] = $this->ambulan_model->statusMeninggalByNoReg($noReg);
			$status = TRUE;
			$message = '';
			$pelayanan = substr($noReg, 0, 2); //cek irna / IGD
			if ($pelayanan == '02' || $pelayanan == '03' || $pelayanan == '05' || $pelayanan == '01' || $pelayanan == '04') {/* penambahan IRJ tgl 2017-08-07 14:22 wib mantis 2158 */
				$dataStatus = $this->ambulan_model->dataStatusKunjunganByNoReg($noReg);
				if ($dataStatus != NULL) {
					if ($pelayanan == '01') {
//						if($dataStatus->IS_KONDISI_AKHIR == 1){
//							$message .= 'Pasien sudah Input Kondisi Akhir<br/>';
//							$status = FALSE;
//						}
					} else {
						$kodeStatusReg = $dataStatus->KODE_STATUS_REGISTRASI;
						$kodeStatusBayar = $dataStatus->KODE_STATUS_BAYAR;
						$kodeStatusKeringanan = $dataStatus->KODE_STATUS_KERINGANAN;
						$kodeStatusPiutang = $dataStatus->KOSE_STATUS_PIUTANG;
//						if ($kodeStatusReg == '04' || $kodeStatusReg == '03') {
//							$message .= $dataStatus->NAMA_STATUS_REGISTRASI . '<br/>';
//							$status = FALSE;
//						}
						if ($kodeStatusBayar == '10' || $kodeStatusBayar == '18') {
							$message .= $dataStatus->NAMA_STATUS_BAYAR . '<br/>';
							$status = FALSE;
						}
						if ($kodeStatusKeringanan == '12') {
							$message .= $dataStatus->NAMA_STATUS_KERINGANAN . '<br/>';
							$status = FALSE;
						}
						if ($kodeStatusPiutang == '14' || $kodeStatusPiutang == '15' || $kodeStatusPiutang == '16') {
							$message .= $dataStatus->NAMA_STATUS_PIUTANG . '<br/>';
							$status = FALSE;
						}
						if ($dataStatus->STATUS_VERIF_INACBG == '1') {
							$message .= 'Kunjungan sudah dilakukan verifikasi inacbg dengan No Reg ' . $dataStatus->NOREG_VERIF . '<br/>';
							$status = FALSE;
						}
						if ($dataStatus->IS_MENINGGAL == 1) {
							//pasein meninggal tetap bisa ubah data dengan tgl pelayanan < tgl meninggal
						} else if ($dataStatus->STOP_HR_RAWAT == 1) {
							$message .= 'Pasien sudah stop hari rawat<br/>';
							$status = FALSE;
						}
					}
					if ($pelayanan == '04' && substr(strtoupper($dataStatus->NO_RM), 0, 1) != 'X') {
						$message .= 'Pasien Penunjang hanya boleh terhadap Pasien X<br/>';
						$status = FALSE;
					}
					if ($status == FALSE) {
						$message = 'Tidak bisa melakukan perubahan, status pasien<br/>' . $message;
					}
				} else {
					$message = 'Tidak ditemukan status kunjungan';
					$status = FALSE;
				}
			} else {
				$message = 'Pasien bukan Pelayanan IRNA atau IGD atau Homecare atau IRJ';
				$status = FALSE;
			}
			$data['status'] = $status;
			$data['message'] = $message;
		} else {
			$data['message'] = 'no registrasi kosong';
		}
		echo json_encode($data);
	}

	/*
	 * membuat titik format uang
	 * @param {type} $uang = string uang
	 * @returns {addSeparatorTitik.uang|String}
	 */

	public function addSeparatorTitik($uang) {
		if (strlen($uang) > 3) {
			return $this->addSeparatorTitik(substr($uang, 0, strlen($uang) - 3)) . '.' . substr($uang, strlen($uang) - 3, 3);
		} else {
			return $uang;
		}
	}

	/*
	 * mengambil data kode dan nama kota tujuan ambulan
	 * berdasarkan kode tujuan (bandara/kota/luar kota)
	 */

	public function getOneKotaTujuan() {
		$data = array(
			'data' => NULL,
			'message' => NULL
		);
		if (!empty($_POST['kodeTujuan'])) {
			$dataKota = $this->ambulan_model->dataOneKotaByStatusKota($_POST['kodeTujuan']);
			if ($dataKota != NULL) {
				$data['data']['kode'] = $dataKota->MKTAMBUL_KODE;
				$data['data']['nama'] = $dataKota->MKTAMBUL_NAMA_TUJUAN;
			} else {
				$data['message'] = 'Kota tidak ada. Hubungi Administrator';
			}
		} else {
			$data['message'] = 'Tujuan harus diisi';
		}

		echo json_encode($data);
	}

	public function getDataKunjunganPasien() {
		$data = array(
			'data' => NULL,
			'message' => NULL
		);
		if (!empty($_POST['idKunj'])) {
			$dataKunj = $this->ambulan_model->dataPasienKunjungaByTKPAS($_POST['idKunj']);
			if ($dataKunj != NULL) {
				$data = array(
					"ID_KUNJ" => $dataKunj->TKPAS_ID,
					"NO_REG" => $dataKunj->TKPAS_NOREG,
					"TGL_REG" => !empty($dataKunj->TGL_REG) ? $dataKunj->TGL_REG : '',
					"JAM_REG" => !empty($dataKunj->JAM_REG) ? $dataKunj->JAM_REG : '',
					"NORM" => !empty($dataKunj->MPAS_NORM) ? $dataKunj->MPAS_NORM : '',
					"NAMA" => !empty($dataKunj->MPAS_NAMA) ? $dataKunj->MPAS_NAMA : '-',
					'TGL_LAHIR' => !empty($dataKunj->TGL_LAHIR) ? $dataKunj->TGL_LAHIR : '',
					'UMUR' => !empty($dataKunj->UMUR) ? $dataKunj->UMUR : '0',
					'JK' => !empty($dataKunj->MPAS_GENDER) ? $dataKunj->MPAS_GENDER : '',
					'GOLDAR' => !empty($dataKunj->GOLDAR) ? $dataKunj->GOLDAR : '-',
					'CARA_BAYAR' => !empty($dataKunj->CARA_BAYAR) ? $dataKunj->CARA_BAYAR : '-',
					'KAMAR' => !empty($dataKunj->MKRWT_NAMA) ? $dataKunj->MKRWT_NAMA : '-',
					'NO_BED' => !empty($dataKunj->MBRWT_NO) ? $dataKunj->MBRWT_NO : '-',
					'POLI' => !empty($dataKunj->POLI) ? $dataKunj->POLI : '-',
					'KELAS' => !empty($dataKunj->KELAS) ? $dataKunj->KELAS : '-',
					'ALAMAT' => !empty($dataKunj->ALAMAT_LENGKAP) ? $dataKunj->ALAMAT_LENGKAP : '-'
				);
			} else {
				$data['message'] = 'Data Tidak ditemukan';
			}
		} else {
			$data['message'] = 'Identitas harus dikirim';
		}
		echo json_encode($data);
	}

	/*
	 * pencarian ppk rs perujuk
	 */

	function pencarianPkkRs() {
		if (!empty($_GET['q'])) {
			$key = strtolower($_GET['q']);
			$query = $this->ambulan_model->dataPkkRs($key);
			if ($query != NULL) {
				$data[] = array("id" => '', "text" => '...');
				foreach ($query as $row) {
					$data[] = array("id" => $row->KODE, "text" => $row->NAMA . '-' . $row->ALAMAT);
				}
			} else {
				$data[] = array("id" => '', "text" => 'tidak ada data yang cocok');
			}
			echo json_encode($data);
		}
	}

}
