<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Laporan_cuti extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('sdm_helper'));
		$model = array('sdm/laporan_cuti_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
		$data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';

		$this->render('sdm/view_laporan_cuti', $data, $this->menu, FALSE);
	}

	public function loadData() {
		$post = $this->input->post();

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

		if (!empty($post)) {
			$data = $this->laporan_cuti_model->dbGetDataLaporan($post);
			if ($data->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['msg'] = "";
			$response['data'] = $data->result_array();
			} else {
			$response['msg'] = "Tidak ada data untuk ditampilkan.";
			}
		}

		echo json_encode($response);
	}

	function cetakPdf() {
		$get = $this->input->get();

		if (!empty($get['periode'])) {
			$satuanKerja = $get['satuanKerja'];
			$periode = $get['periode'];
			$bulan = $get['bulan'];
			$tahun = $get['tahun'];
			$tanggalAwal = $get['tanggalAwal'];
			$tanggalAkhir = $get['tanggalAkhir'];
			$kodeJenisCuti = $get['jenisCuti'];
			$getJenisCuti = $this->db->get_where('REF_STATUS_ABSEN', array('RSA_KODE' => $kodeJenisCuti));
			$namaJenisCuti = ($getJenisCuti->num_rows() > 0)? $getJenisCuti->row()->RSA_NAMA: '';

			// get data
			$laporan = $this->laporan_cuti_model->dbGetDataLaporan($get);

			if ($laporan->num_rows()) {

			$arrBulan = arrayBulanIndonesia();
			$bulanText = '--Semua Bulan--';
			if (array_key_exists($bulan, $arrBulan)) {
				$bulanText = $arrBulan[$bulan];
			}

			$this->load->model('sdm/laporan_ringkas_kehadiran_model');
			$namaUnit = $this->laporan_ringkas_kehadiran_model->getUnitText($satuanKerja);
			$labelTtd = $this->laporan_ringkas_kehadiran_model->getLabelTtdUnit(array('kodeSatker' => $satuanKerja));
			$namaUnitParent = $labelTtd['NAMA_SATKER'];
			$jabatanUnitParent = $labelTtd['JABATAN_SATKER'];

			$data['namaUnit'] = !empty($namaUnit)? $namaUnit: '--Semua Satuan Kerja--';
			$data['namaUnitParent'] = !empty($namaUnitParent)? $namaUnitParent: '--';
			$data['jabatanUnitParent'] = $jabatanUnitParent;
			$data['periode'] = $periode;
			$data['tahun'] = $tahun;
			$data['bulan'] = $bulanText;
			$data['tanggalAwal'] = $tanggalAwal;
			$data['tanggalAkhir'] = $tanggalAkhir;
			$data['jenisCuti'] = $namaJenisCuti;
			$data['ukuranKertas'] = 'A4';
			$data['data'] = $laporan->result();

			$this->load->view('sdm/view_pdf_laporan_cuti', $data);
			} else {
				echo 'Data Kosong';
			}
		} else {
			echo 'Periode Bulan & Tahun belum dipillih..';
		}
    }

	function exportExcel() {
		$post = $this->input->post();
		if (isset($post['jenisCuti']) && !empty($post['periode'])) {

			// get data
			$data = $this->laporan_cuti_model->dbGetDataLaporan($post);

			$response['header'] = array();
			$response['data'] = array();

			if ($data->num_rows()) {
				foreach ($data->result() as $key => $row) {
					$response['data'][] = array(
						($key+1),
						$row->NAMA,
						"'".$row->NIP,
						$row->SATUAN_KERJA,
						$row->TANGGAL_PENGAJUAN,
						$row->TANGGAL_MULAI,
						$row->TANGGAL_SELESAI,
						$row->LAMA_CUTI,
						$row->NAMA_CUTI,
						$row->NAMA_STATUS_VERIF,
					);
				}

				$response['header'] = array(
					'NO.',
					'Nama',
					strtoupper(LABEL_NIP),
					'Satuan Kerja',
					'Tanggal Pengajuan',
					'Tanggal Awal',
					'Tanggal Akhir',
					'Lama Cuti (Hari)',
					'Jenis Cuti',
					'Status Persetujuan',
				);

				array_unshift($response['data'], $response['header']);

				$kodeJenisCuti = $post['jenisCuti'];
				$getJenisCuti = $this->db->get_where('REF_STATUS_ABSEN', array('RSA_KODE' => $kodeJenisCuti));
				$namaJenisCuti = ($getJenisCuti->num_rows() > 0)? $getJenisCuti->row()->RSA_NAMA: '';

				if(!$namaJenisCuti) {
					$namaJenisCuti = 'semua_jenis_cuti';
				}

				$namaPeriode = "";
				if($post['periode'] == 'periodeTanggal') {
					$tanggalAwal = $post['tanggalAwal'];
					$tanggalAkhir = $post['tanggalAkhir'];
					$namaPeriode = $tanggalAwal . " - " . $tanggalAkhir;
					
				} else {
					if(!empty($post['bulan'])) {
						$bulan = $post['bulan'];
						$namaPeriode .= "bulan_" . $bulan . '_';
					}

					$namaPeriode .= $post['tahun'];
				}

				$fileName = "laporan_cuti_{$namaJenisCuti}_{$namaPeriode}_" . rand();

				$this->load->library('xlsx');

				$objWriter = new XLSXWriter();
				$objWriter->writeSheet($response['data'], "Sheet1", array());
				header('Set-Cookie: fileDownload=true; path=/');
				header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
				header('Content-Disposition: attachment;filename="' . $fileName . '.xlsx"');
				header('Cache-Control: max-age=0'); //no cache
				echo $objWriter->writeToString();
				return TRUE;
			} else {
				echo 'Data Kosong';
			}
		} else {
			echo 'Periode waktu harus dipilih.';
		}
	}

}

/*
 * End of file laporan_cuti.php
 * Location: /application/modules/sdm/controllers
 */