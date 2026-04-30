<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class laporan_jadwal_dinas extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('menu_model', 'sdm/laporan_jadwal_dinas_model', 'sdm/trans_status_shift_absensi_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$header = "";
		$header .= "<tr></tr>";
		$header .= '<tr>';
		$header .= '<th rowspan="2"></th>';
		$header .= '<th rowspan="2"><b>Nama</b></th>';
		$header .= '<th colspan="2"><b>Tanggal</b></th>';
		$header .= '</tr>';

		$header .= '<tr>';
		$header .= '<th><b>Kerja</b></th>';
		$header .= '<th><b>Libur</b></th>';
		$header .= '</tr>';

		$data['colHeaders'] = $header;

		$dataSchema = array(
			'namaPegawai' => NULL,
			'1' => NULL,
			'2' => NULL,
		);

		$data['dataSchema'] = json_encode($dataSchema);

		$columns[] = array(
			'data' => 'namaPegawai',
		);
		$columns[] = array(
			'data' => '1',
		);
		$columns[] = array(
			'data' => '2',
		);

		$data['columns'] = json_encode($columns);
		$currentYear = date("Y");
		$optionTahun = '';
		for ($i = $currentYear+1; $i >= 2014; $i--) {
			$optionTahun .= '<option value="' . $i . '">' . $i . '</option>';
		}
		$data['optionTahun'] = $optionTahun;
		$data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;

		$this->render('sdm/view_laporan_jadwal_dinas', $data, $this->menu, FALSE);
	}

	function previewLaporan() {
		$post = $this->input->post();
		if (!empty($post['idUnit'])) {
			$idUnit = $post['idUnit'];
			$arrPegawai = $post['arrPegawai'];
			$tglAwal = '01-' . $post['bulan'] . '-' . $post['tahun'];
			$revTglAwal = dateReverse($tglAwal);
			$revTglAkhir = date('Y-m-t', strtotime($revTglAwal));

			$colHeaders = array();
			$columns = array();

			$arrData = array();
			if (count($arrPegawai) > 0) {
				foreach ($arrPegawai as $kodePegawai) {
					$data = $this->laporan_jadwal_dinas_model->getDataLaporan($kodePegawai, $revTglAwal, $revTglAkhir);
					$arrData[] = $this->arrDataPerPegawai($data);
				}
				$colHeaders[] = 'Nama Pegawai';
				$columns[] = array(
					'data' => 'namaPegawai'
				);
				$displayCol = 1;
				for ($j = 0; $j < count($arrData[0]['singkatanWaktu']); $j++) {
					$colHeaders[] = $displayCol++;
					$columns[] = array(
						'data' => 'singkatanWaktu.' . $j
					);
				}
			}


			$retval = array(
				'data' => $arrData,
				'colHeaders' => $colHeaders,
				'columns' => $columns
			);
			echo json_encode($retval);
		}
	}

	function arrDataPerPegawai($data) {
		$reData = array();
		$arrJadwal = array();
		$singkatanWaktu = '-';
		if ($data->num_rows() > 0) {
			foreach ($data->result() as $row) {
				if (!empty($row->STATUS_LIBUR)) {
					$singkatanWaktu = $row->STATUS_LIBUR;
				} else {
					$singkatanWaktu = $row->SINGKATAN_WAKTU;
				}
				$arrJadwal[] = $singkatanWaktu;
			}
			$reData = array(
				'namaPegawai' => $data->row()->MPG_GELAR_DEPAN . $data->row()->MPG_NAMA . $data->row()->MPG_GELAR_BELAKANG,
				'singkatanWaktu' => $arrJadwal
			);
		}
		return $reData;
	}

	function printLaporanPdf() {
		$this->load->library('Pdf');
		$get = $this->input->get();
		if (!empty($get['idUnit']) && !empty($get['bulan']) && !empty($get['tahun'])) {
			$idUnit = $get['idUnit'];
			$bulan = $get['bulan'];
			$tahun = $get['tahun'];

			$tglAwal = '01-' . $bulan . '-' . $tahun;
			$revTglAwal = dateReverse($tglAwal);
			$revTglAkhir = date('Y-m-t', strtotime($revTglAwal));

			$arrData = array();
			// SELECT DATA
			$pegawai = $this->trans_status_shift_absensi_model->getPegawaiByUnit($get);
			if ($pegawai->num_rows() > 0) {
				foreach ($pegawai->result() as $row) {
					$kodePegawai = $row->MPG_KODE;
					$laporan = $this->laporan_jadwal_dinas_model->getDataLaporan($kodePegawai, $revTglAwal, $revTglAkhir);
					$arrData[] = $this->arrDataPerPegawai($laporan);
				}
				$this->load->model('sdm/laporan_ringkas_kehadiran_model');
				$labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $idUnit));
				$kodeUnitParent = $labelTtd['KODE_SATKER'];
				$namaUnitParent = $labelTtd['NAMA_SATKER'];
				$jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

				$strKaUnit = $this->laporan_ringkas_kehadiran_model->getKaUnitByKodeUnit($kodeUnitParent);
				$strPelaksanaPresensi = $this->laporan_ringkas_kehadiran_model->getDataPegawaiLogin();

				if (!empty($arrData[0]['singkatanWaktu'])) {
					$columnCount = count($arrData[0]['singkatanWaktu']);
				} else {
					$columnCount = 0;
				}

				$arrBulan = array(
					'01' => 'Januari',
					'02' => 'Februari',
					'03' => 'Maret',
					'04' => 'April',
					'05' => 'Mei',
					'06' => 'Juni',
					'07' => 'Juli',
					'08' => 'Agustus',
					'09' => 'September',
					'10' => 'Oktober',
					'11' => 'November',
					'12' => 'Desember'
				);
				$bulanText = '-';
				if (array_key_exists($bulan, $arrBulan)) {
					$bulanText = $arrBulan[$bulan];
				}

				$data['namaUnit'] = $namaUnitParent;
				$data['jabatanUnit'] = $jabatanUnitParent;
				$data['bulan'] = $bulanText;
				$data['tahun'] = $tahun;
				$data['dataLaporan'] = $arrData;
				$data['dataColumnCount'] = $columnCount;
				$data['namaKaUnit'] = $strKaUnit['namaKaUnit'];
				$data['nipKaUnit'] = $strKaUnit['nipKaUnit'];
				$data['namaPelaksanaPresensi'] = $strPelaksanaPresensi['namaPelaksanaPresensi'];
				$data['nipPelaksanaPresensi'] = $strPelaksanaPresensi['nipPelaksanaPresensi'];
				$this->load->view('sdm/view_pdf_jadwal_dinas', $data);
			} else {
				echo 'Data Kosong';
			}
		}
	}

	function arrDataPerPegawai2($data, $kode) {
		$reData = array();
		$arrJadwal = array();
		$singkatanWaktu = '-';
		if (!empty($data)) {
			$namaPegawai = "";
			foreach ($data as $row) {
				if ($row->MPG_KODE == $kode) {
					$namaPegawai = $row->MPG_GELAR_DEPAN . $row->MPG_NAMA . $row->MPG_GELAR_BELAKANG;
					if (!empty($row->STATUS_LIBUR)) {
						$singkatanWaktu = $row->STATUS_LIBUR;
					} else {
						$singkatanWaktu = $row->SINGKATAN_WAKTU;
					}
					$arrJadwal[] = $singkatanWaktu;
				}
			}
			$reData = array(
				'namaPegawai' => $namaPegawai,
				'singkatanWaktu' => $arrJadwal
			);
		}
		return $reData;
	}

	function previewLaporanJadwal() {
		$post = $this->input->post();
		if (!empty($post['idUnit']) && !empty($post['bulan']) && !empty($post['tahun'])) {
			$idUnit = $post['idUnit'];
			$tglAwal = '01-' . $post['bulan'] . '-' . $post['tahun'];
			$revTglAwal = dateReverse($tglAwal);
			$revTglAkhir = date('Y-m-t', strtotime($revTglAwal));

			$params = array(
				'tglAwal' => $revTglAwal,
				'tglAkhir' => $revTglAkhir,
				'idUnit' => $idUnit
			);
			$dataLaporan = $this->laporan_jadwal_dinas_model->dataLaporan($params);
			if (!empty($dataLaporan)) {
				$arrDataPegawai = array();
				foreach ($dataLaporan as $row) {
					if (!in_array($row->MPG_KODE, $arrDataPegawai)) {
						$arrDataPegawai[] = $row->MPG_KODE;
					}
				}
				$colHeaders = array();
				$columns = array();
				$arrData = array();
				if (!empty($arrDataPegawai)) {
					for ($i = 0; $i < count($arrDataPegawai); $i++) {
						$arrData[] = $this->arrDataPerPegawai2($dataLaporan, $arrDataPegawai[$i]);
					}
					$colHeaders[] = 'Nama Pegawai';
					$columns[] = array(
						'data' => 'namaPegawai'
					);
					$displayCol = 1;
					for ($j = 0; $j < count($arrData[0]['singkatanWaktu']); $j++) {
						$colHeaders[] = $displayCol++;
						$columns[] = array(
							'data' => 'singkatanWaktu.' . $j
						);
					}
				}
				$retval = array(
					'data' => $arrData,
					'colHeaders' => $colHeaders,
					'columns' => $columns
				);
			} else {
				$retval = array(
					'data' => NULL,
					'colHeaders' => NULL,
					'columns' => NULL,
					'msg' => 'Tidak ada data ditemukan'
				);
			}
		} else {
			$retval = array(
				'data' => NULL,
				'colHeaders' => NULL,
				'columns' => NULL,
				'msg' => 'Harus memilih unit instalasi dan bulan'
			);
		}
		echo json_encode($retval);
	}

	function printLaporanJadwalPdf() {
		$this->load->library('Pdf');
		$get = $this->input->get();
		if (!empty($get['idUnit']) && !empty($get['bulan']) && !empty($get['tahun'])) {
			$idUnit = $get['idUnit'];
			$bulan = $get['bulan'];
			$tahun = $get['tahun'];

			$tglAwal = '01-' . $bulan . '-' . $tahun;
			$revTglAwal = dateReverse($tglAwal);
			$revTglAkhir = date('Y-m-t', strtotime($revTglAwal));

			$params = array(
				'tglAwal' => $revTglAwal,
				'tglAkhir' => $revTglAkhir,
				'idUnit' => $idUnit
			);
			$dataLaporan = $this->laporan_jadwal_dinas_model->dataLaporan($params);
			if (!empty($dataLaporan)) {
				$arrDataPegawai = array();
				foreach ($dataLaporan as $row) {
					if (!in_array($row->MPG_KODE, $arrDataPegawai)) {
						$arrDataPegawai[] = $row->MPG_KODE;
					}
				}
				$colHeaders = array();
				$columns = array();
				$arrData = array();
				if (!empty($arrDataPegawai)) {
					for ($i = 0; $i < count($arrDataPegawai); $i++) {
						$arrData[] = $this->arrDataPerPegawai2($dataLaporan, $arrDataPegawai[$i]);
					}
					$colHeaders[] = 'Nama Pegawai';
					$columns[] = array(
						'data' => 'namaPegawai'
					);
					$displayCol = 1;
					for ($j = 0; $j < count($arrData[0]['singkatanWaktu']); $j++) {
						$colHeaders[] = $displayCol++;
						$columns[] = array(
							'data' => 'singkatanWaktu.' . $j
						);
					}
				}

				$this->load->model('sdm/laporan_ringkas_kehadiran_model');
				$labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $idUnit));
				$kodeUnitParent = $labelTtd['KODE_SATKER'];
				$namaUnitParent = $labelTtd['NAMA_SATKER'];
				$jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

				$strKaUnit = $this->laporan_ringkas_kehadiran_model->getKaUnitByKodeUnit($kodeUnitParent);
				$strPelaksanaPresensi = $this->laporan_ringkas_kehadiran_model->getDataPegawaiLogin();

				if (!empty($arrData[0]['singkatanWaktu'])) {
					$columnCount = count($arrData[0]['singkatanWaktu']);
				} else {
					$columnCount = 0;
				}

				$arrBulan = array(
					'01' => 'Januari',
					'02' => 'Februari',
					'03' => 'Maret',
					'04' => 'April',
					'05' => 'Mei',
					'06' => 'Juni',
					'07' => 'Juli',
					'08' => 'Agustus',
					'09' => 'September',
					'10' => 'Oktober',
					'11' => 'November',
					'12' => 'Desember'
				);
				$bulanText = '-';
				if (array_key_exists($bulan, $arrBulan)) {
					$bulanText = $arrBulan[$bulan];
				}

				$data['namaUnit'] = $namaUnitParent;
				$data['jabatanUnit'] = $jabatanUnitParent;
				$data['bulan'] = $bulanText;
				$data['tahun'] = $tahun;
				$data['dataLaporan'] = $arrData;
				$data['dataColumnCount'] = $columnCount;
				$data['namaKaUnit'] = $strKaUnit['namaKaUnit'];
				$data['nipKaUnit'] = $strKaUnit['nipKaUnit'];
				$data['namaPelaksanaPresensi'] = $strPelaksanaPresensi['namaPelaksanaPresensi'];
				$data['nipPelaksanaPresensi'] = $strPelaksanaPresensi['nipPelaksanaPresensi'];
				$this->load->view('sdm/view_pdf_jadwal_dinas', $data);
			} else {
				echo 'Tidak ada data ditemukan';
			}
		} else {
			echo 'Harus memilih unit instalasi dan bulan';
		}
	}

}

/*
 * End of file laporan_jadwal_dinas.php
 * Location: /application/modules/sdm/controllers
 */ 