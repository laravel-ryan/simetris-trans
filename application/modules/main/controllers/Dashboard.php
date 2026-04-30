<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');


/*
  by nanda widyatama
  on 2014/02/25
 */

class Dashboard extends CI_Controller {

	private $hari_ini;

	public function __construct() {
		parent::__construct();
		$this->load->model(array('dashboard_model'));
		$this->load->helper('application_helper');
		$this->hari_ini = date('Y/m/d');
		// $this->hari_ini = '2014/01/21';
	}

	public function index() {
		redirect('main/dashboard/pelayanan');
	}

	public function pelayanan() {
		$data = array();

		$tglArray = array();
		$cnt_hari = 5;
		$hari_ini = $this->hari_ini;
		$tgl_akhir = strtotime($hari_ini);
		$tgl_awal = strtotime("-$cnt_hari day", $tgl_akhir) + 86400;
		for ($i = $tgl_awal; $i <= $tgl_akhir; $i = $i + 86400) {
			$tglArray[] = date('d', $i);
		}
		$data['tgl_cat'] = $tglArray;
		// $this->render('main/view_dashboard_pelayanan', $data, $this->menu, FALSE);
		$data['judul'] = 'DASHBOARD INFORMASI ' . RS_NAMA_CAPS;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_pelayanan', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_chart_kunjungan() {
		$tglArray = array();
		$cnt_hari = 5;
		$hari_ini = $this->hari_ini;
		$tgl_akhir = strtotime($hari_ini);
		$tgl_awal = strtotime("-$cnt_hari day", $tgl_akhir) + 86400;
		$kemarin = date('Y/m/d', $tgl_akhir - 86400);
		$kemarin_lusa = date('Y/m/d', $tgl_akhir - (2 * 86400));
		for ($i = $tgl_awal; $i <= $tgl_akhir; $i = $i + 86400) {
			$tglArray[] = date('Y/m/d', $i);
		}

		$data = $this->dashboard_model->getDataJmlKunjungan($hari_ini, count($tglArray));
		$res = array();

		$jenis_pelayanan = array('IRJ', 'IGD', 'IRNA', 'PNJ');
		$cara_bayar = array('Umum', 'JKN PBI', 'JKN Non PBI', 'Lainnya');
		$total = array();
		foreach ($jenis_pelayanan as $vjp) {
			$value = array();
			foreach ($cara_bayar as $vcb) {
				foreach ($tglArray as $kt => $vt) {
					$h = count($tglArray) - $kt - 1;
					if (!isset($total['h_min_' . $h])) {
						$total['h_min_' . $h]['total'] = 0;
						$total['h_min_' . $h]['tgl'] = date('d/n', strtotime($vt));
					}

					if (!empty($data[$vjp][$vcb][$vt])) {
						settype($data[$vjp][$vcb][$vt], 'integer');
						$value[] = $data[$vjp][$vcb][$vt];

						$total['h_min_' . $h]['total'] += $data[$vjp][$vcb][$vt];
					} else {
						$value[] = 0;
					}
				}
			}

			$res[] = array(
				'name' => $vjp,
				'data' => $value,
			);
		}
		if ($res) {
			echo json_encode(array('series' => $res, 'total' => $total));
		} else {
			echo json_encode(null);
		}
	}

	public function topTen() {
		$data = array();
		$data['judul'] = 'DASHBOARD INFORMASI ' . RS_NAMA_CAPS;
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_penyakit', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}




	public function load_chart_topTen() {
		// $iterasi = date('n');
		$xx = '';
		$res_series = '';
		
		$bulan = array('JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC');
		$arrBulan = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
		for ($i=0; $i <= 3 ; $i++) {
			$param = date("Y/m",strtotime("-".$i." Months"));
			$v = date("n",strtotime("-".$i." Months"));
			$taon = date("Y",strtotime("-".$i." Months"));
			$arrBln = $arrBulan[$v-1];
			$data = $this->dashboard_model->getDataJmlPenyakit($param);
			$jumlah = $penyakit = $res = array();
			if (is_array($data) || is_object($data))
			{
				foreach ($data as $row => $value)
				{
					$penyakit = $value['PENYAKIT'];
					if(strlen($penyakit)>1){
						$xx = str_replace(' ', '<br>', $penyakit);
//						$xx = substr($penyakit, 0, 29).'<br/>'.substr($penyakit, 29, -1);
					}
					else{
						$xx = $penyakit;
					}
					settype($value['JUMLAH'], 'integer');
					$jumlah = $value['JUMLAH'];
					$res_series[$row] = array($xx, $jumlah);
				}
			}
			$x[$param] = array('hasil' => $res_series, 'penyakit' => $xx, 'title' => '10 Diagnosa Penyakit Terbanyak ' . $arrBln .' ' .$taon);
		}
		echo json_encode($x);
	}

	public function load_chart_pendapatan() {
		$tglArray = array();
		$cnt_hari = 5;
		$hari_ini = $this->hari_ini;
		$tgl_akhir = strtotime($hari_ini);
		$tgl_awal = strtotime("-$cnt_hari day", $tgl_akhir) + 86400;
		$kemarin = date('Y/m/d', $tgl_akhir - 86400);
		$kemarin_lusa = date('Y/m/d', $tgl_akhir - (2 * 86400));
		for ($i = $tgl_awal; $i <= $tgl_akhir; $i = $i + 86400) {
			$tglArray[] = date('Y/m/d', $i);
		}

		$data = $this->dashboard_model->getDataJmlPendapatan($hari_ini, count($tglArray));
		$res = array();

		$jenis_pelayanan = array('IRJ', 'IGD', 'IRNA', 'PNJ');
		$cara_bayar = array('Umum', 'JKN PBI', 'JKN Non PBI', 'Lainnya');
		$total = array();
		foreach ($jenis_pelayanan as $vjp) {
			$value = array();
			foreach ($cara_bayar as $vcb) {
				foreach ($tglArray as $kt => $vt) {
					$h = count($tglArray) - $kt - 1;
					if (!isset($total['h_min_' . $h])) {
						$total['h_min_' . $h]['total'] = 0;
						$total['h_min_' . $h]['tgl'] = date('d/n', strtotime($vt));
					}

					if (!empty($data[$vjp][$vcb][$vt])) {
						settype($data[$vjp][$vcb][$vt], 'integer');
						$value[] = $data[$vjp][$vcb][$vt];

						$total['h_min_' . $h]['total'] += $data[$vjp][$vcb][$vt];
					} else {
						$value[] = 0;
					}
				}
			}

			$res[] = array(
				'name' => $vjp,
				'data' => $value,
					// 'dataLabels' => array(
					// 	'enabled' => true,
					// 	'rotation' => '-90',
					// 	'color' => '#FFFFFF',
					// 	'x' => 2,
					// 	'y' => 0,
					// 	'style' => array(
					// 		'fontSize' => '7px',
					// 		'fontFamily' => 'Verdana, sans-serif',
					// 		'textShadow' => '0 0 3px black'
					// 	)
					// ),
			);
		}

		if ($res) {
			echo json_encode(array('series' => $res, 'total' => $total));
		} else {
			echo json_encode(null);
		}
	}

	public function load_chart_pasien_baru_lama() {
		$tglArray = array();
		$cnt_hari = 5;
		$hari_ini = $this->hari_ini;
		$tgl_akhir = strtotime($hari_ini);
		$tgl_awal = strtotime("-$cnt_hari day", $tgl_akhir) + 86400;
		for ($i = $tgl_awal; $i <= $tgl_akhir; $i = $i + 86400) {
			$tglArray[] = date('Y/m/d', $i);
		}

		$data = $this->dashboard_model->getDataJmlPasienBaruLama($hari_ini, count($tglArray));
		$res = array();

		$jenis_pasien = array('Pasien Lama', 'Pasien Baru');
		foreach ($jenis_pasien as $vjp) {
			$value = array();
			foreach ($tglArray as $vt) {
				if (!empty($data[$vjp][$vt])) {
					settype($data[$vjp][$vt], 'integer');
					$value[] = $data[$vjp][$vt];
				} else {
					$value[] = 0;
				}
			}

			$res[] = array(
				'name' => $vjp,
				'data' => $value,
					// 'dataLabels' => array(
					// 	'enabled' => true,
					// 	'rotation' => '-90',
					// 	'color' => '#FFFFFF',
					// 	'x' => 2,
					// 	'y' => 0,
					// 	'style' => array(
					// 		'fontSize' => '7px',
					// 		'fontFamily' => 'Verdana, sans-serif',
					// 		'textShadow' => '0 0 3px black'
					// 	)
					// ),
			);
		}

		if ($res) {
			echo json_encode($res);
		} else {
			echo json_encode(null);
		}
	}

	public function load_table_ruang_n_operasi() {
		$tglArray = array();
		$hari_ini = $this->hari_ini;

		$data1 = $this->dashboard_model->getDataBedKosong();
		$data2 = $this->dashboard_model->getDataJmlOperasi($hari_ini);
		$operasiShow = array('Non Klasifikasi', 'Kecil', 'Sedang', 'Besar', 'Khusus', 'Canggih', 'Lainnya');
		$res = array();

		if ($data2) {
			$data2[1000] = array(
				'KODE_TINDAKAN' => -1,
				'NAMA_TINDAKAN' => 'Lainnya',
				'JML' => 0
			);
			foreach ($data2 as $key => $row) {
				if (!in_array($row['NAMA_TINDAKAN'], $operasiShow)) {
					$data2[1000]['JML'] += $row['JML'];
					unset($data2[$key]);
				}
			}
			$data2 = array_values($data2);
		}

		if ($data1 || $data2) {
			echo json_encode(array('bed' => $data1, 'operasi' => $data2));
		} else {
			echo json_encode(null);
		}
	}

	public function inforuang() {
		$data = array();

		$data['judul'] = 'DASHBOARD INFORMASI KETERSEDIAAN TEMPAT TIDUR ' . RS_NAMA_CAPS;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_inforuang', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function antrian_radiotherapy() {
		$data = array();
		$data['judul'] = 'ANTRIAN RADIOTERAPI';
		$data['jam_on_header'] = true;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_monitoring_antrian_radiotherapi', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_info_ruang_rawat() {
		$tglArray = array();

		$data1 = $this->dashboard_model->getInfoRuangRawat();
		$res = array();
		$res = array_chunk($data1, 15);
		if ($res) {
			echo json_encode($res);
		} else {
			echo json_encode(null);
		}
	} 

	public function load_antrian_radiotherapy() {
		$data = $this->dashboard_model->getAntrianRadiotherapy($_POST);
        if ($data !== NULL) { 
            echo json_encode($data);
        } else {
            echo json_encode(NULL);
        } 
	}

	public function getAlat() {		
		$data = $this->dashboard_model->getAlat($_POST);
		// // // pr($this->db->last_query()); 
        if ($data !== NULL) { 
            echo json_encode($data);
        } else {
            echo json_encode(NULL);
        } 
	}

	public function all() {
		$data = array();

		$this->load->view('main/view_dashboard_all', $data);
	}

	public function resep() {
		$data = array();
		$data['judul'] = 'INFORMASI PELAYANAN RESEP';
		$data['jam_on_header'] = true;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_resep_scrollup', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function push_status_resep() {
		$hari_ini = $this->hari_ini;
		while (true) {
			clearstatcache();
			$lasttime = $this->input->get('lasttime');
			$last_ajax_call = $lasttime ? $lasttime : null;

			$dataUpdates = $this->dashboard_model->getUpdatedStatusResep($last_ajax_call);

			if ($last_ajax_call == null || $dataUpdates) {
				$dataResep = $this->dashboard_model->getStatusResep($last_ajax_call);
				$lastrow = end($dataUpdates);

				$res = array(
					'hapus' => $dataUpdates,
					'tambah' => $dataResep,
					'lasttime' => $lastrow['STS_TIMESTAMP']
				);

				echo json_encode($res);
				break;
			} else {
				sleep(1);
				continue;
			}
		}
	}

	public function load_status_resep($tipe = 'chunked') {
		switch ($tipe) {
			case 'chunked':
				$maxrows = 18;
				$dataResep = $this->dashboard_model->getStatusResep();
				if ($dataResep) {
					$res = array();
					$res = array_chunk($dataResep, $maxrows * 2);
					$hasil = array();
					array_walk($res, function (&$res, $i) use ($maxrows) {
						$res = array_chunk($res, $maxrows);
					});
					if ($res) {
						echo json_encode($res);
					} else {
						echo json_encode(null);
					}
				} else {
					echo json_encode(null);
				}
				break;

			case 'all':
				$kodeGudang = $this->input->post('kodeGudang')?strtoupper($this->input->post('kodeGudang')):'';
				$dataResep = $this->dashboard_model->getStatusResep('',$kodeGudang);
				if ($dataResep) {
					echo json_encode($dataResep);
				} else {
					echo json_encode(null);
				}
				break;

			default:
				echo json_encode(null);
				break;
		}
	}

	public function pasien_keluar() {
		$data = array();

		$tglArray = array();
		$cnt_hari = 5;
		$hari_ini = $this->hari_ini;
		$tgl_akhir = strtotime($hari_ini);
		$tgl_awal = strtotime("-$cnt_hari day", $tgl_akhir) + 86400;
		for ($i = $tgl_awal; $i <= $tgl_akhir; $i = $i + 86400) {
			$tglArray[] = date('d', $i);
		}
		$data['tgl_cat'] = $tglArray;
		// $this->render('main/view_dashboard_pelayanan', $data, $this->menu, FALSE);
		$data['judul'] = 'INFORMASI PASIEN KELUAR ' . RS_NAMA_CAPS;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_pasien_keluar', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_chart_pasien_keluar() {
		$tglArray = array();
		$cnt_hari = 1;
		$hari_ini = $this->hari_ini;
		$tgl_akhir = strtotime($hari_ini);
		$tgl_awal = strtotime("-$cnt_hari day", $tgl_akhir) + 86400;
		$kemarin = date('Y/m/d', $tgl_akhir - 86400);
		$kemarin_lusa = date('Y/m/d', $tgl_akhir - (2 * 86400));
		for ($i = $tgl_akhir; $i >= $tgl_awal; $i = $i - 86400) {
			$tglArray[] = date('Y/m/d', $i);
		}
		$res = array(
			'series' => array(),
			'data' => array(),
		);
		$data = $this->dashboard_model->getJmlPasienKeluar($hari_ini, count($tglArray));
		if ($data) {
			$res['data'] = $data;
		}
		echo json_encode($res);
	}

	public function demografi_registrasi() {
		$data = array();
		$data['judul'] = 'INFORMASI KUNJUNGAN PASIEN PER WILAYAH ' . RS_NAMA_CAPS;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_demografi_registrasi', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_chart_demografi_registrasi() {
		$tglArray = array();
		$tgl = $this->hari_ini;
		$res = array(
			'data' => array(
				'indonesia' => array(),
				'yogyakarta' => array()
			),
			'total' => array(
				'indonesia' => 0,
				'yogyakarta' => 0
			),
		);
		$data_indonesia = $this->dashboard_model->getDemografiRegistrasi($tgl);
		if ($data_indonesia) {
			foreach ($data_indonesia as $row) {
				settype($row['JML'], 'integer');
				$res['data']['indonesia'][] = array($row['DAERAH'], $row['JML']);
				$res['total']['indonesia'] += $row['JML'];
			}
		}
		$data_yogyakarta = $this->dashboard_model->getDemografiRegistrasi($tgl, 'kab_jogja');
		if ($data_yogyakarta) {
			foreach ($data_yogyakarta as $row) {
				settype($row['JML'], 'integer');
				$res['data']['yogyakarta'][] = array($row['DAERAH'], $row['JML']);
				$res['total']['yogyakarta'] += $row['JML'];
			}
		}
		echo json_encode($res);
	}

	public function jadwal_dokter($poli = '') {
		$this->load->model('registrasi/jadwal_praktek_dokter_model');
 
		$data = array();
		$data['judul'] = 'INFORMASI JADWAL DOKTER ' . RS_NAMA_CAPS;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));

		$data['bussiness_day'] = get_nearest_bussiness_day(5);
		$dokter_default = $this->jadwal_praktek_dokter_model->getDokter(array('search_sub_instalasi' => $poli));
		$jadwal_harian = $this->jadwal_praktek_dokter_model->getJadwalHarian(date('mY'), $poli);
 
		foreach ($data['bussiness_day'] as $bdkey => $bdval) {
			$hari[] = getDayIndonesian($bdval);
		}

		$i = $j = 0;
		$instalasi = $dokter_default[0]->INSTALASI;
		$kode_instalasi = $dokter_default[0]->KODE_INSTALASI;
 
		foreach ($dokter_default as $ddkey => $ddval) {
			if ($instalasi !== $ddval->INSTALASI) {
				$i++;
				$j = 0;
				$instalasi = $ddval->INSTALASI;
				$kode_instalasi = $ddval->KODE_INSTALASI;
			}

			$json[$i][$j] = array(
				'kode_instalasi' => $kode_instalasi,
				'instalasi' => $instalasi,
				'nama' => $ddval->NAMA,
				'is_hadir' => '',
			);

			$hari_jaga = !empty($ddval->JAGA) ? explode('|', $ddval->JAGA) : array();
			$jam_awal = !empty($ddval->JAM_AWAL) ? explode('|', $ddval->JAM_AWAL) : array();
			$jam_akhir = !empty($ddval->JAM_AKHIR) ? explode('|', $ddval->JAM_AKHIR) : array();

			$index_hari = 1;
			foreach ($hari as $hkey => $hval) {
				$index_found = array_search($hval, $hari_jaga);

				$json[$i][$j]['day' . $index_hari] = ($index_found > -1) ? $jam_awal[$index_found] . ' - ' . $jam_akhir[$index_found] : '';

				foreach ($jadwal_harian as $jhkey => $jhval) {
					if ($data['bussiness_day'][$hkey] == $jhval->TANGGAL_LENGKAP && $ddval->KODE == $jhval->DOKTER) {
						if ($jhval->STATUS == 2) { //2 = libur
							$json[$i][$j]['day' . $index_hari] = '';
						} else {
							$json[$i][$j]['day' . $index_hari] = $jhval->JAM_AWAL . ' - ' . $jhval->JAM_AKHIR;
						}
					}
				}

				$index_hari++;
				$index_found = '';
			}

			$j++;
		}
  
		$data['json_array'] = json_encode($json); 
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_jadwal_dokter', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function jadwal_jaga_igd($poli = '') {
		$this->load->model('registrasi/jadwal_praktek_dokter_model'); 
		$data['judul'] = 'INFORMASI JADWAL DOKTER IGD ' . RS_NAMA_CAPS; 
		
		$getShiftIgd =$this->jadwal_praktek_dokter_model->getShiftIgd($poli);  
		$data['bussiness_day'] = json_encode($getShiftIgd); ////$getShiftIgd;
		
		$jadwalIgd =$this->jadwal_praktek_dokter_model->jadwalIgd($poli); 
 
		$data['json_array'] = json_encode($jadwalIgd);
		 
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_jadwal_dokter_igd', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}
	
	public function kerusakan() {
		$data = array();
		$data['judul'] = 'INFORMASI KERUSAKAN';
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_kerusakan', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_kerusakan() {
		$data = $this->dashboard_model->getKerusakanHariIni();
		if ($data) {
			echo json_encode($data);
		} else {
			echo json_encode(null);
		}
	}

	public function status_pasien($lantai = '') {
		$data = array();
		$data['lantai'] = $lantai;
		$data['judul'] = 'INFORMASI STATUS PELAYANAN PASIEN ' . RS_NAMA_CAPS;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));

		$data_result_unit = $this->dashboard_model->getMstUnitInstalasi(array('lantai' => $data['lantai']));
		$data_result_pasien = $this->dashboard_model->getStatusPasien(array('lantai' => $data['lantai']));

		if ($data_result_unit) {
			$data['unit'] = $data_result_unit->result_array();
		}
		if ($data_result_pasien) {
			$data['pasien'] = $data_result_pasien->result_array();
		}

		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_status_pasien', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_status_pasien() {
		$response = array(
			'valid' => true,
			'data' => array(),
			'date' => date("d-m-Y"),
			'msg' => ''
		);
		$data_result = $this->dashboard_model->getStatusPasien($this->input->post());
		if ($data_result) {
			$response['data'] = $data_result->result_array();
		} else {
			$response['msg'] = 'Data tidak ditemukan';
		}
		echo json_encode($response);
	}

	public function nedocs($tipe_igd = 'biasa') {
		$data = array();

		$jamArray = array();
		$tgl_akhir = strtotime(date('Y/m/d H:i'));
		$tgl_awal = strtotime("-1 day", $tgl_akhir) + 3600;
		for ($i = $tgl_awal; $i <= $tgl_akhir; $i = $i + 3600) {
			$jamArray[] = date('H', $i).':00';
		}
		$data['daily_cat'] = $jamArray;

		$hariArray = array();
		$tgl_akhir = strtotime(date('Y/m/d H:i'));
		$tgl_awal = strtotime("-7 day", $tgl_akhir) + 3600;
		for ($i = $tgl_awal; $i <= $tgl_akhir; $i = $i + 3600) {
			if (in_array(date('H', $i), array('07','14','21'))) {
				$hariArray[] = getDayIndonesian(date('d-m-Y', $i)).' '.getMasaHari(date('G', $i));
			}
		}
		$data['weekly_cat'] = $hariArray;
		if ($tipe_igd == 'covid') {
			$data['ruang'] = 'IGD COVID';
			$data['jenis_igd'] = 2;
			$data['judul'] = 'PEMANTAUAN TINGKAT KEPADATAN IGD COVID ' . RS_NAMA_CAPS;
		} else {
			$data['ruang'] = 'IGD';
			$data['jenis_igd'] = 1;
			$data['judul'] = 'PEMANTAUAN TINGKAT KEPADATAN IGD ' . RS_NAMA_CAPS;
		}
		

		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_kepadatan_igd', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_chart_nedocs_daily() {
		$this->load->model('informasi/kepadatan_igd_model');
		$params = $this->input->post();
		$params['jenis'] = 'last_24';
		$data = $this->kepadatan_igd_model->getDataKepadatanIGD($params);
		$res = array();
		foreach ($data as $row) {
			if (!empty($row->SKOR_NEDOCS) && $row->SKOR_NEDOCS >= 0) {
				settype($row->SKOR_NEDOCS, 'integer');
				$values[] = $row->SKOR_NEDOCS;
			} else {
				$values[] = 0;
			}
		}

		$values = array_reverse($values);
		$res[] = array(
			'name' => 'Skor NEDOCS',
			'data' => $values,
				// 'dataLabels' => array(
				// 	'enabled' => true,
				// 	'rotation' => '-90',
				// 	'color' => '#FFFFFF',
				// 	'x' => 2,
				// 	'y' => 0,
				// 	'style' => array(
				// 		'fontSize' => '7px',
				// 		'fontFamily' => 'Verdana, sans-serif',
				// 		'textShadow' => '0 0 3px black'
				// 	)
				// ),
		);
		if ($res) {
			echo json_encode($res);
		} else {
			echo json_encode(null);
		}
	}

	public function load_chart_nedocs_weekly() {
		$hariArray = array();
		$tgl_akhir = strtotime(date('Y/m/d H:i'));
		$tgl_awal = strtotime("-7 day", $tgl_akhir) + 3600;
		for ($i = $tgl_awal; $i <= $tgl_akhir; $i = $i + 3600) {
			if (in_array(date('H', $i), array('07','14','21'))) {
				$hariArray[] = date('Y/m/d H', $i).':00';
			}
		}

		$this->load->model('informasi/kepadatan_igd_model');
		$params = $this->input->post();
		$params['jenis'] = 'weekly';
		$data = $this->kepadatan_igd_model->getDataKepadatanIGD($params);
		$res = array();
		foreach ($hariArray as $tgljam) {
			$values[$tgljam] = 0;
			if ($data) {
				foreach ($data as $row) {
					if (!empty($row->SKOR_NEDOCS) && $row->TGL_JAM == $tgljam && $row->SKOR_NEDOCS >= 0) {
						settype($row->SKOR_NEDOCS, 'integer');
						$values[$tgljam] = $row->SKOR_NEDOCS;
					}
				}
			}
		}

		$res[] = array(
			'name' => 'Skor NEDOCS',
			'data' => array_values($values),
				// 'dataLabels' => array(
				// 	'enabled' => true,
				// 	'rotation' => '-90',
				// 	'color' => '#FFFFFF',
				// 	'x' => 2,
				// 	'y' => 0,
				// 	'style' => array(
				// 		'fontSize' => '7px',
				// 		'fontFamily' => 'Verdana, sans-serif',
				// 		'textShadow' => '0 0 3px black'
				// 	)
				// ),
		);
		if ($res) {
			echo json_encode($res);
		} else {
			echo json_encode(null);
		}
	}

	public function load_chart_nedocs_now() {
		$this->load->model('informasi/kepadatan_igd_model');
		$params = $this->input->post();
		$params['jenis'] = 'last';
		$data = $this->kepadatan_igd_model->getDataKepadatanIGD($params);
		$res = array();
		foreach ($data as $row) {
			if (!empty($row->SKOR_NEDOCS) && $row->SKOR_NEDOCS >= 0) {
				settype($row->SKOR_NEDOCS, 'integer');
				$value[] = $row->SKOR_NEDOCS;
			} else {
				$value[] = 0;
			}
		}

		$status = '';
		if ($value[0] >= 180) {
			$status = 'Level 6<br><small>Dangerously<br>Overcrowded</small>';
		} else if ($value[0] >= 140) {
			$status = 'Level 5<br<small>>Severely<br>Overcrowded</small>';
		} else if ($value[0] >= 100) {
			$status = 'Level 4<br><small>Overcrowded</small>';
		} else if ($value[0] >= 60) {
			$status = 'Level 3<br><small>Extreme Busy</small>';
		} else if ($value[0] >= 20) {
			$status = 'Level 2<br><small>Busy</small>';
		} else {
			$status = 'Level 1<br><small>Not Busy</small>';
		}
		

		$res[] = array(
			'status' => $status,
			'name' => 'Skor NEDOCS',
			'data' => $value,
			'dataLabels' => array(
				'enabled' => true,
				// 'rotation' => '-90',
				'color' => '#000000',
				'x' => 0,
				'y' => 20,
				'style' => array(
					'fontSize' => '36px',
					'fontFamily' => 'Verdana, sans-serif',
				),
			),
		);
		if ($res) {
			echo json_encode($res);
		} else {
			echo json_encode(null);
		}
	}

	public function monitoring_pasien_ugd() {
		$data = array();
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));

		$unitInstalasi = '';
		if(!empty($this->uri->segment(4))){
			$unitInstalasi = $this->uri->segment(4);
		}
		$data['unitInstalasi'] = $unitInstalasi;
		$data_result_pasien = $this->dashboard_model->getmonitoring_pasien_ugd(array('lantai' => $data['lantai'], 'unit'=>$unitInstalasi));

		// if ($data_result_unit) {
		// 	$data['unit'] = $data_result_unit->result_array();
		// }
		if ($data_result_pasien) {
			$data['pasien'] = $data_result_pasien->result_array();
		}
		$data['judul'] = 'INFORMASI MONITORING PASIEN IGD ' . RS_NAMA_CAPS;
		if(!empty($this->uri->segment(4))){
			$label = 'IGD UMUM';
			if($this->uri->segment(4)=='0303'){
				$label = 'IGD KIAT';
			}
			$data['judul'] = 'INFORMASI MONITORING PASIEN ' . $label . ' ' .  RS_NAMA_CAPS;
		}

		$data['opsi_ruang'] = $this->dashboard_model->get_by('MST_UNIT_INSTALASI', "MINS_ISAKTIF = 1 AND MINS_LEVEL = '2' AND MINS_PARENT LIKE '03%'", false, array('sortBy' => array('LOWER(MINS_NAMA)' => 'asc ')));

		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_monitoring_pasien_ugd', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_monitoring_pasien_ugd() {
		$response = array(
			'valid' => true,
			'data' => array(),
			'date' => date("d-m-Y"),
			'msg' => ''
		);
		$unit = $this->input->post();

		$unitInstalasi = '';
		if(isset($unit)&&!empty($unit['unit'])){
			$unitInstalasi = $unit['unit'];
		}
		$data_result = $this->dashboard_model->getmonitoring_pasien_ugd(array('lantai' => $data['lantai'], 'unit'=>$unitInstalasi));
		if($data_result && $data_result->num_rows() > 0 ){
			foreach ($data_result->result_array() as $value) {
				if((!empty($value['PHONE_DOKTER']))){
					
					if(!empty($value['MPAS_GENDER'])){
						$send_jk = 'janis kelamin '.$value['MPAS_GENDER'];
					}else{
						$send_jk = '';
					}
					if(!empty($value['AGE'])){
						$send_umur = 'umur '.$value['AGE'];
					}else{
						$send_umur = '';
					}

					if($value['JML_DIVISI'] == 1){
						if(($value['JAM_SPPR2'] == 1)){
							if(($value['MENIT_SPPR2'] >=30)){
								$var_application = 'monitoring_pasien_ugd_keputusan_90m_'.$value['TKPAS_ID'];
								$data_result_send_notif = $this->dashboard_model->cek_sent_wa_dokter_monitoring_pasien_ugd($var_application);
								if($data_result_send_notif->num_rows() < 1){
									$re_send['application'] = $var_application;
									$re_send['noTelp'] = $value['PHONE_DOKTER'];
									$re_send['msg'] = "Yang terhormat *".$value['NAMA_DOKTER']."* Anda memiliki pasien *an ".$value['MPAS_NAMA']."* ".$send_jk ." ".$send_umur." di *IGD RSUP Dr Sardjito* saat ini pasien tsb *sudah berada 1 jam 30 Menit belum ada keputusan Klinis*, \nMohon disegerakan keputusan Klinis, sesuai target keputusan kurang dari 2 jam";
									// $ret = $this->dashboard_model->sent_wa_dokter_monitoring_pasien_ugd($re_send);
								}
							}
						}else if(($value['JAM_SPPR2'] == 2)){
							if(($value['MENIT_SPPR2'] >=30)){
								$var_application = 'monitoring_pasien_ugd_keputusan_150m_'.$value['TKPAS_ID'];
								$data_result_send_notif = $this->dashboard_model->cek_sent_wa_dokter_monitoring_pasien_ugd($var_application);
								if($data_result_send_notif->num_rows() < 1){
									$re_send['application'] = $var_application;
									$re_send['noTelp'] = $value['PHONE_DOKTER'];
									$re_send['msg'] = "Yang terhormat *".$value['NAMA_DOKTER']."* Anda memiliki pasien *an ".$value['MPAS_NAMA']."* ".$send_jk ." ".$send_umur." di *IGD RSUP Dr Sardjito* saat ini sudah mengalami *keterleambatan 2 jam 30 Menit belum ada keputusan Klinis*, \nMohon disegerakan keputusan Klinis";
									// $ret = $this->dashboard_model->sent_wa_dokter_monitoring_pasien_ugd($re_send);
								}
							}
						}

						if(($value['JAM_DIAGNOSA'] == 3)){
							$var_application = 'monitoring_pasien_ugd_diagnosa_'.$value['TKPAS_ID'];
							$data_result_send_notif = $this->dashboard_model->cek_sent_wa_dokter_monitoring_pasien_ugd($var_application);
							if($data_result_send_notif->num_rows() < 1){
								$re_send['application'] = $var_application;
								$re_send['noTelp'] = $value['PHONE_DOKTER'];
								//$re_send['noTelp'] = '08983904964';
								// $re_send['msg'] = 'Yang terhormat *'.$value['NAMA_DOKTER'].'* Anda memiliki pasien *an '.$value['MPAS_NAMA'].'* '.$send_jk .' '.$send_umur.' di *IGD RSUP Dr Sardjito* saat ini pasien tsb *sudah berada 3 jam belum ada Diagnosa*';
								//$ret = $this->dashboard_model->sent_wa_dokter_monitoring_pasien_ugd($re_send);
							}
						}
					}
					
				}
			}
		}
		if ($data_result) {
			$response['data'] = $data_result->result_array();
		} else {
			$response['msg'] = 'Data tidak ditemukan';
		}
		echo json_encode($response);
	}

	public function monitoring_pasien_radiotherapy() {
		$data = array();
		$data['judul'] = 'INFORMASI MONITORING PASIEN RADIOTHERAPY ' . RS_NAMA_CAPS; 
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));

		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_monitoring_pasien_radiotherapy', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}
	
	public function load_monitoring_pasien_radiotherapy() {
		 
		$response = $this->dashboard_model->getmonitoring_pasien_radiotherapy();
	  	$response["date"] = date("d-m-Y");
		echo json_encode($response);
	}

	public function antrian_dokter_divisi($kode_divisi='', $parent_cara_bayar='') {
		$data = array();
		$data['bootstrap3'] = true;
		$tgl = date('Y/m/d');
		if (ENVIRONMENT != 'production' && $this->input->get('tgl', TRUE)) {
			$tgl = $this->input->get('tgl', TRUE);
		}
		$data['tgl'] = date('d-m-Y', strtotime($tgl));
		$data['judul'] = 'ANTRIAN PASIEN ' . RS_NAMA_CAPS;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y', strtotime($tgl))) . ', ' . dateIndonesiaLable(date('d-m-Y', strtotime($tgl)));
		if ($kode_divisi) {
			$kode_divisi = explode('-',str_replace('+', '-', $kode_divisi));
		}
		$data['kode_divisi'] = $kode_divisi;
		if (count($kode_divisi) > 1) {
			$data['judul_alt'] = 'Poli Gabungan';
		} else if (empty($kode_divisi) && !empty($parent_cara_bayar)) {
			$data['judul_alt'] = 'Semua Poli';
		} else {
			if (is_array($kode_divisi)) {
				$kode_divisi = $kode_divisi[0];
			}
			if (strlen($kode_divisi) < 8) {
				$poli = $this->dashboard_model->get_by('MST_UNIT_INSTALASI',"MINS_KODE = '$kode_divisi'",true );
				$data['judul_alt'] = 'Poli '.$poli->MINS_NAMA;
			} else {
				$divisi = $this->dashboard_model->get_by('MST_DIVISI_PELAYANAN',"MDPLY_KODE = '$kode_divisi'",true );
				$data['judul_alt'] = 'Divisi '.$divisi->MDPLY_NAMA;
				$poli = $this->dashboard_model->get_by('MST_UNIT_INSTALASI',"MINS_KODE = '".substr($kode_divisi,0,6)."'",true );
				$data['subjudul_alt'] = 'Poli '.$poli->MINS_NAMA;
			}
		}
		$data['idx'] = $this->input->get('idx', TRUE);
		$data['parent_cara_bayar'] = $parent_cara_bayar;
		if (!empty($parent_cara_bayar)) {
			$caraBayar = $this->dashboard_model->get_by('REF_CARA_BAYAR',"RCB_KODE = '$parent_cara_bayar'",true );
			$data['nama_cara_bayar'] = $caraBayar->RCB_NAMA;
			$data['subjudul'] = $data['tgl_sekarang'].' ('.$data['nama_cara_bayar'].')';
		}
		
		$filter = array();

		$this->load->view('main/view_dashboard_header_bs3', $data);
		$this->load->view('main/view_dashboard_antrian_dokter_divisi', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function antrian_dokter_divisi_recap($kode_divisi='', $parent_cara_bayar='') {
		$data = array();
		$data['bootstrap3'] = true;
		$tgl = date('Y/m/d');
		if (ENVIRONMENT != 'production' && $this->input->get('tgl', TRUE)) {
			$tgl = $this->input->get('tgl', TRUE);
		}
		$data['tgl'] = date('d-m-Y', strtotime($tgl));
		$data['judul'] = 'ANTRIAN PASIEN ' . RS_NAMA_CAPS;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y', strtotime($tgl))) . ', ' . dateIndonesiaLable(date('d-m-Y', strtotime($tgl)));
		if ($kode_divisi) {
			$kode_divisi = explode('-',str_replace('+', '-', $kode_divisi));
		}
		$data['kode_divisi'] = $kode_divisi;
		$data['idx'] = $this->input->get('idx', TRUE);
		$data['parent_cara_bayar'] = $parent_cara_bayar;
		if (!empty($parent_cara_bayar)) {
			$caraBayar = $this->dashboard_model->get_by('REF_CARA_BAYAR',"RCB_KODE = '$parent_cara_bayar'",true );
			$data['nama_cara_bayar'] = $caraBayar->RCB_NAMA;
			$data['subjudul'] = $data['tgl_sekarang'].' ('.$data['nama_cara_bayar'].')';
		}
		
		$filter = array();

		$this->load->view('main/view_dashboard_header_bs3', $data);
		$this->load->view('main/view_dashboard_antrian_dokter_divisi_recap', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function antrian_dokter_divisi_flat($kode_poli = '', $kode_divisi='', $kode_ruang_periksa ='') {
		$versi='1';
		$data = array();
		$data['bootstrap3'] = true;
		$tgl = date('Y/m/d');
		if (ENVIRONMENT != 'production' && $this->input->get('tgl', TRUE)) {
			$tgl = $this->input->get('tgl', TRUE);
		}
		$data['tgl'] = date('d-m-Y', strtotime($tgl));
		$data['judul'] = 'ANTRIAN PASIEN ' . RS_NAMA_CAPS;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y', strtotime($tgl))) . ', ' . dateIndonesiaLable(date('d-m-Y', strtotime($tgl)));

		if ($kode_poli) {
			$kode_poli = explode('-',str_replace('+', '-', $kode_poli));
		}
		$data['kode_poli'] = $kode_poli;

		if ($kode_divisi) {
			$kode_divisi = explode('-',str_replace('+', '-', $kode_divisi));
		}
		$data['kode_divisi'] = $kode_divisi;
		
		if ($kode_ruang_periksa) {
			$kode_ruang_periksa = explode('-',str_replace('+', '-', $kode_ruang_periksa));
		}
		$data['kode_ruang_periksa'] = $kode_ruang_periksa;

		if (is_array($kode_poli) && count($kode_poli) > 1) {
			$data['judul_alt'] = 'Poli Gabungan';
		} else {
			$poli = $this->dashboard_model->get_by('MST_UNIT_INSTALASI',"MINS_KODE = '$kode_poli[0]'",true );
			$data['judul_alt'] = 'Poli '.$poli->MINS_NAMA;
		}
		if(!empty($kode_divisi)){
			if (is_array($kode_divisi) && count($kode_divisi) > 1) {
				$data['subjudul_alt'] = '';
			} else {
				$divisi = $this->dashboard_model->get_by('MST_DIVISI_PELAYANAN',"MDPLY_KODE = '$kode_divisi[0]'",true );
				$data['subjudul_alt'] = 'Divisi '.$divisi->MDPLY_NAMA;
			}
		}
		$data['idx'] = $this->input->get('idx', TRUE);

		$optionsPoli = $this->dashboard_model->get_by('MST_UNIT_INSTALASI', " MINS_KODE LIKE '01%' AND MINS_LEVEL = '3' AND MINS_ISAKTIF = '1'", false);
		$data['optionsPoli'] = $optionsPoli;

		$filter = array();

		$this->load->view('main/view_dashboard_header_bs3', $data);
		if($versi == '2'){
			$this->load->view('main/view_dashboard_antrian_dokter_divisi_flat2', $data);
		}else if($versi == '3'){
			$this->load->view('main/view_dashboard_antrian_dokter_divisi_flat3', $data);
		}else{
			$this->load->view('main/view_dashboard_antrian_dokter_divisi_flat', $data);	
		}
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function monitoring_rukukan_sisrute_ugd() {
		$data = array();
		$data['judul'] = 'RUJUKAN SISRUTE IGD ' . RS_NAMA_CAPS;
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));

		$data_result_pasien = $this->dashboard_model->getmonitoring_pasien_ugd(array('lantai' => $data['lantai']));
		$data['bootstrap3'] = true;
		$data['bootstrap3_simplex'] = TRUE;

		$this->load->view('main/view_dashboard_header_bs3', $data);
		$this->load->view('main/view_dashboard_monitoring_rujukan_sisrute_ugd', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_monitoring_rukukan_sisrute_ugd() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'data_valid' => false,
			'data_chart' => array(),
			'data_chart_total' => 0,
			'data_outcome_valid' => false,
			'data_outcome' => array(),
			'data_nicu' => 0,
			// 'date' => date("Y-m-d", strtotime('tomorrow')),
			'date' => date("d-m-Y"),
			'msg' => '',
			'reload_remote' => false,
		);
		$tglArray = array();
		$tgl = $this->hari_ini;

		$data_result = $this->dashboard_model->m_load_monitoring_rukukan_sisrute_ugd();
		if ($data_result) {
			$response['valid'] = true;
			$response['data'] = $data_result->result_array();
		} else {
			$response['msg'] = 'Data tabel tidak ditemukan';
		}
		$data_indonesia = $this->dashboard_model->m_chart_demografi_monitoring_rukukan_sisrute_ugd($tgl);
		if ($data_indonesia) {
			$response['data_valid'] = true;
			foreach ($data_indonesia->result_array() as $row) {
				settype($row['JML'], 'integer');
				$response['data_chart'][] = array($row['MSMF_LABEL'], $row['JML']);
				$response['data_chart_total'] += $row['JML'];
			}
		} else {
			$response['msg'] = 'Data chart tidak ditemukan';
		}
		$data_outcome = $this->dashboard_model->m_outcome_monitoring_rukukan_sisrute_ugd($tgl);
		if ($data_outcome) {
			$response['data_outcome_valid'] = true;
			$response['data_outcome'] = $data_outcome->result_array();
		} else {
			$response['msg'] = 'Data outcome tidak ditemukan';
		}
		$data_nicu = $this->dashboard_model->m_jml_nucu_monitoring_rukukan_sisrute_ugd($tgl);
		if ($data_nicu) {
			$response['data_nicu'] = $data_nicu->row();
		}
		echo json_encode($response);
	}


	public function monitoring_prosedur_stemi_igd() {
		$data = array();
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$data['judul'] = 'TIMER PROSEDUR IGD ' . RS_NAMA_CAPS;
		$data['judul_alt'] = '';

		$data_result_pasien = $this->dashboard_model->getmonitoring_pasien_ugd(array('lantai' => $data['lantai']));
		$data['bootstrap3'] = true;
		$data['bootstrap3_simplex'] = TRUE;

		$this->load->view('main/view_dashboard_header_bs3', $data);
		$this->load->view('main/view_dashboard_monitoring_prosedur_stemi_igd', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_prosedur_stemi_igd() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'date' => date("d-m-Y"),
			'msg' => '',
			'reload_remote' => false,
			'data_num' => 0,
		);
		$tglArray = array();
		$tgl = $this->hari_ini;

		$data_result = $this->dashboard_model->m_load_prosedur_stemi_igd();
		if ($data_result) {
			$response['valid'] = true;
			$response['data'] = $data_result->result_array();
			$response['data_num'] = $data_result->num_rows();

			$res_arr = array();
			foreach ($data_result->result_array() as $key => $val) {
				if($val["PROSEDUR_KODE"] == '02'){
					$res_arr[$val["TKPAS_ID"]]['rm'] = $val["PASIEN_RM"];
					$res_arr[$val["TKPAS_ID"]]['kode'] = $val["PROSEDUR_KODE"];
					$res_arr[$val["TKPAS_ID"]]['nama'] = $val["PROSEDUR_TEXT"];
					$res_arr[$val["TKPAS_ID"]]['data'] = $val;
					$res_arr[$val["TKPAS_ID"]][$val["PROSEDUR_KD"]] = $val;
					$res_arr[$val["TKPAS_ID"]]['status'] += !empty($val["STATUS_STOP"])? $val["STATUS_STOP"]:0;
				}else{
					$res_arr[$val["TKPAS_ID"]]['rm'] = $val["PASIEN_RM"];
					$res_arr[$val["TKPAS_ID"]]['kode'] = $val["PROSEDUR_KODE"];
					$res_arr[$val["TKPAS_ID"]]['nama'] = $val["PROSEDUR_TEXT"];
					$res_arr[$val["TKPAS_ID"]]['data'] = $val;
					$res_arr[$val["TKPAS_ID"]]['status'] += !empty($val["STATUS_STOP"])? $val["STATUS_STOP"]:0;
				}
			}
			$res_arr2 = array();
			$ri = 0;
			foreach ($res_arr as $key => $val) {
				if( $val['status'] <2 ){
					$res_arr2[$ri] = $val['data'];
					if($val["kode"] == '02'){
						$res_arr2[$ri]['3'] = $val['3'];
						$res_arr2[$ri]['4'] = $val['4'];
					}
				}
				$ri++;
			}
			$response['data'] = $res_arr2;
		} else {
			$response['msg'] = 'Data tabel tidak ditemukan';
		}
		echo json_encode($response);
	}

	// =============================================================================================
	// START MONITORING RUANG OPERASI
	// =============================================================================================

		public function monitoring_ruang_ok($kode_divisi='') {
			$data = array();
			$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
			$data['judul'] = 'MONITORING SURGERY ' . RS_NAMA_CAPS;
			$data['judul_alt'] = '';
			$data['time_pageInterval'] = '600000'; //5 Menit
			$data['jam_on_header'] = true;

			$data['bootstrap3'] = TRUE;
			$data['bootstrap3_simplex'] = TRUE;

			if ($kode_divisi) {
				$arr = explode("+",$kode_divisi);
				$clantai = $this->dashboard_model->m_lantai_informasi_pasien_operasi($arr, 'lantai');
				if ($clantai) {
					$res = $clantai->result_array();
					if(count($res) == 1){
						$data['judul'] .= ' LANTAI '.$res[0]["MSR_LANTAI"];
					}else if(count($res)> 1){
						$data['judul'] .= ' LANTAI GABUNGAN';
					}
				}
				$kode_divisi = str_replace('+', '-', $kode_divisi);
			}
			$data['kode_divisi'] = strval($kode_divisi);
			$this->load->view('main/view_dashboard_header', $data);
			$this->load->view('main/view_dashboard_monitoring_ruang_ok2', $data);
			$this->load->view('main/view_dashboard_footer', $data);
		}

		public function load_ruangan_ok() {
			$response = array(
				'valid' => false,
				'data' => array(),
				'date' => date("d-m-Y"),
				'msg' => '',
				'reload_remote' => false,
			);
			$tglArray = array();
			$tgl = $this->hari_ini;
			$ruangan = array();
			$r = !empty($this->input->post('r'))?$this->input->post('r'):NULL;
			if(!empty($r)){
				$ruangan = explode('-',$r);
			}
			$data_result = $this->dashboard_model->m_load_ruangan_ok($ruangan);
			if ($data_result) {
				$res = $data_result->result_array();
				$res_data =  array();
				$res_id = ''; 
				foreach ($res as $key => $v) {
					if($res_id == $v['TJOPR_ID']){
						$res_data[$key-1]['TINDAKAN'] .= '|'.$v['TINDAKAN'];
						if(!empty($v['NAME_DOKTER'])){
							$res_data[$key-1]['NAME_DOKTER'] .= '|'.$v['NAME_DOKTER'];
						}
						if(!empty($v['NAME_DOKTER_ANES'])){
							$res_data[$key-1]['NAME_DOKTER_ANES'] .= '|'.$v['NAME_DOKTER_ANES'];
						}
						if(!empty($v['NAME_PERAWAT'])){
							$res_data[$key-1]['NAME_PERAWAT'] .= '|'.$v['NAME_PERAWAT'];
						}
					}else{
						$res_id = $v['TJOPR_ID'];
						$res_data[$key] = $v;
					}
				}
				$response['valid'] = true;
				$response['data'] = $res_data;
			} else {
				$response['msg'] = 'Data tabel tidak ditemukan';
			}
			echo json_encode($response);
		}
	// =============================================================================================
	// END MONITORING RUANG OPERASI
	// =============================================================================================

	// =============================================================================================
	// START MONITORING RUANG OPERASI
	// =============================================================================================
		public function monitoring_ruang_ok_split($kode_divisi='') {
			$data = array();
			$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
			$data['judul'] = 'DASHBOARD ' . RS_NAMA_CAPS;
			$data['judul_alt'] = 'MONITORING SURGERY ';
			$data['time_pageInterval'] = '600000'; //5 Menit

			$data['bootstrap3'] = TRUE;
			$data['bootstrap3_simplex'] = TRUE;

			if ($kode_divisi) {
				$arr = explode("+",$kode_divisi);
				$clantai = $this->dashboard_model->m_lantai_informasi_pasien_operasi($arr, 'lantai');
				if ($clantai) {
					$res = $clantai->result_array();
					if(count($res) == 1){
						$data['subjudul_alt'] .= ' LANTAI '.$res[0]["MSR_LANTAI"];
					}else if(count($res)> 1){
						$data['subjudul_alt'] .= ' LANTAI GABUNGAN';
					}
				}
				$kode_divisi = str_replace('+', '-', $kode_divisi);
			}
			$data['kode_divisi'] = strval($kode_divisi);
			// $this->load->view('main/view_dashboard_header', $data);
			$this->load->view('main/view_dashboard_header_bs3', $data);
			$this->load->view('main/view_dashboard_monitoring_ruang_ok_split', $data);
			$this->load->view('main/view_dashboard_footer', $data);
		}

		public function load_ruangan_ok_split() {
			$response = array(
				'valid' => false,
				'data' => array(),
				'date' => date("d-m-Y"),
				'msg' => '',
				'reload_remote' => false,
			);
			$tglArray = array();
			$tgl = $this->hari_ini;
			$ruangan = array();
			$r = !empty($this->input->post('r'))?$this->input->post('r'):NULL;
			if(!empty($r)){
				$ruangan = explode('-',$r);
			}
			$data_result = $this->dashboard_model->m_load_ruangan_ok($ruangan);
			if ($data_result) {
				$res = $data_result->result_array();
				$res_data =  array();
				$res_id = ''; 
				foreach ($res as $key => $v) {
					if($res_id == $v['TJOPR_ID']){
						$res_data[$key-1]['TINDAKAN'] .= '|'.$v['TINDAKAN'];
						if(!empty($v['NAME_DOKTER'])){
							$res_data[$key-1]['NAME_DOKTER'] .= '|'.$v['NAME_DOKTER'];
						}
						if(!empty($v['NAME_DOKTER_ANES'])){
							$res_data[$key-1]['NAME_DOKTER_ANES'] .= '|'.$v['NAME_DOKTER_ANES'];
						}
						if(!empty($v['NAME_PERAWAT'])){
							$res_data[$key-1]['NAME_PERAWAT'] .= '|'.$v['NAME_PERAWAT'];
						}
					}else{
						$res_id = $v['TJOPR_ID'];
						$res_data[$key] = $v;
					}
				}
				foreach ($res_data as $key => $v) {
					$response['data'][] = $v;
				}
				$response['valid'] = true;
			} else {
				$response['msg'] = 'Data tabel tidak ditemukan';
			}
			echo json_encode($response);
		}
	// =============================================================================================
	// END MONITORING RUANG OPERASI
	// =============================================================================================


	// =============================================================================================
	// START MONITORING PASIEN OPERASI
	// =============================================================================================

	public function monitoring_informasi_pasien_operasi($kode_divisi='') {
		$data = array();
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$data['judul'] = 'INFORMASI PASIEN OP ' . RS_NAMA_CAPS;
		$data['time_pageInterval'] = '600000'; //5 Menit
		$data['bootstrap3'] = TRUE;
		$data['bootstrap3_simplex'] = TRUE;
		$data['judul_alt'] = 'Lantai 1';

		// $this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_header_bs3', $data);
		$this->load->view('main/view_dashboard_info_pasien_op', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_informasi_pasien_operasi() {
		$response = array(
			'status' => false,
			'data' => array(),
			'date' => date("d-m-Y"),
			'msg' => '',
			'reload_remote' => false,
		);

		$tglArray = array();
		$tgl = $this->hari_ini;
		$ruangan = array();
		$r = !empty($this->input->post('r'))?$this->input->post('r'):NULL;
		if(!empty($r)){
			$ruangan = explode('-',$r);
		}

		$dlabel = [
			array( 'y'=>16.5, 'etime'=>'', 'eid'=>1, 'name' => 'MENUJU OK'),
			array( 'y'=>16.5, 'etime'=>'', 'eid'=>2, 'name' => 'RUANG OK'),
			array( 'y'=>16.5, 'etime'=>'', 'eid'=>3, 'name' => 'SING IN'),
			array( 'y'=>16.5, 'etime'=>'', 'eid'=>4, 'name' => 'SING OUT'),
			array( 'y'=>16.5, 'etime'=>'', 'eid'=>5, 'name' => 'RECOVERY'),
			array( 'y'=>16.5, 'etime'=>'', 'eid'=>6, 'name' => 'KEBANGSAL'),
		];
		// $dlabel = ['SING OUT', 'RECOVERY', 'KEBANGSAL', '#MENUJU OK', 'RUANG OK', 'SING IN'];
		// $dlabel = ['MENUJU OK', 'RUANG OK', 'SING IN', '#SING OUT', 'RECOVERY', 'KEBANGSAL'];
		$dcolor[1] = ['rgb(255,131,78)', '#6b8abc', '#6b8abc', '#6b8abc', '#6b8abc', '#6b8abc'];
		$dcolor[2] = ['#7cb5ec', 'rgb(255,131,78)', '#6b8abc', '#6b8abc', '#6b8abc', '#6b8abc'];
		$dcolor[3] = ['#7cb5ec', '#90ed7d', 'rgb(255,131,78)', '#6b8abc', '#6b8abc', '#6b8abc'];
		$dcolor[4] = ['#7cb5ec', '#90ed7d', '#7cb5ec', 'rgb(255,131,78)', '#6b8abc', '#6b8abc'];
		$dcolor[5] = ['#7cb5ec', '#90ed7d', '#7cb5ec', '#90ed7d', 'rgb(255,131,78)', '#6b8abc'];
		$dcolor[6] = ['#7cb5ec', '#90ed7d', '#7cb5ec', '#90ed7d', '#7cb5ec', 'rgb(255,131,78)'];

		$data_result = $this->dashboard_model->m_load_informasi_pasien_operasi($ruangan);
		if ($data_result) {
			$response['status'] = true;
			$res = $data_result->result_array();
			$dres = array(); 
			foreach ($res as $key => $v) {
				$dres[$key]['label'] = $dlabel;
				$dres[$key]['color'] = $dcolor[$v["POSISI"]];
				$dres[$key]['data'] = $v;
				$posisi = intval($v["POSISI"]) -1;
				if($posisi>0){
					$dres[$key]['label'][$posisi]["sliced"] = true;
				}

				foreach ($dres[$key]['label'] as $key2 => $v2) {
					if($v2['eid'] == '1'){
						if(intval($v["RUANG_OK_JAM"]) != 0){
							$dres[$key]['label'][$key2]['etime'] .= $v["RUANG_OK_JAM"].'J ';
						}
						if($v["RUANG_OK_MENIT"]){
							$dres[$key]['label'][$key2]['etime'] .= $v["RUANG_OK_MENIT"].'m';
						}
					}
					if($v2['eid'] == '2'){
						if(intval($v["RUANG_OK_JAM"] != 0)){
							$dres[$key]['label'][$key2]['etime'] .= $v["RUANG_OK_JAM"].'J ';
						}
						if($v["RUANG_OK_MENIT"]){
							$dres[$key]['label'][$key2]['etime'] .= $v["RUANG_OK_MENIT"].'m';
						}
					}
					if($v2['eid'] == '3'){
						if(intval($v["SIGNIN_JAM"] != 0)){
							$dres[$key]['label'][$key2]['etime'] .= $v["SIGNIN_JAM"].'J ';
						}
						if($v["SIGNIN_MENIT"]){
							$dres[$key]['label'][$key2]['etime'] .= $v["SIGNIN_MENIT"].'m';
						}
					}
					if($v2['eid'] == '4'){
						if(intval($v["SIGNOUT_JAM"] != 0)){
							$dres[$key]['label'][$key2]['etime'] .= $v["SIGNOUT_JAM"].'J ';
						}
						if($v["SIGNOUT_MENIT"]){
							$dres[$key]['label'][$key2]['etime'] .= $v["SIGNOUT_MENIT"].'m';
						}
					}
					if($v2['eid'] == '5'){
						if(intval($v["RECOVER_JAM"] != 0)){
							$dres[$key]['label'][$key2]['etime'] .= $v["RECOVER_JAM"].'J ';
						}
						if($v["RECOVER_MENIT"]){
							$dres[$key]['label'][$key2]['etime'] .= $v["RECOVER_MENIT"].'m';
						}
					}
					if($v2['eid'] == '6'){
						if(intval($v["KEBANGSAL_JAM"] != 0)){
							$dres[$key]['label'][$key2]['etime'] .= $v["KEBANGSAL_JAM"].'J ';
						}
						if($v["KEBANGSAL_MENIT"]){
							$dres[$key]['label'][$key2]['etime'] .= $v["KEBANGSAL_MENIT"].'m';
						}
					}
				}
			}
			$response['data'] = $dres;
		} else {
			$response['msg'] = 'Data tabel tidak ditemukan';
		}
		echo json_encode($response);
	}

	public function jam_server() {
		$result = array();
		if (defined('WEBSERVER_IPS') && is_array(WEBSERVER_IPS)) {
			$initial_date = date('Y/m/d H:i:s');
			$webserver = WEBSERVER_IPS;
			foreach ($webserver as $ip) {
				$tipe = 'info';
				$ch = curl_init();
				if (in_array($ip, WEBSERVER_ASIMETRIS)) {
					$url = 'http://'.$ip.'/echo_jam_server.php';
				} else {
					$url = 'http://'.$ip.'/index.php/api/sys/echo_jam_server';
				}
				
				curl_setopt($ch, CURLOPT_URL, $url);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
				curl_setopt($ch, CURLOPT_TIMEOUT, 1);
				curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
				$output = curl_exec($ch);
				if (!$output) {
					$output = curl_error($ch);
					$tipe = 'warning';
				} else {
					$timeFirst  = strtotime($initial_date);
					$timeSecond = strtotime($output);
					$differenceInSeconds = $timeSecond - $timeFirst;
					if ($differenceInSeconds > 60) {
						$tipe = 'danger';
					}
				}
				$restart = 0;
				if ($tipe == 'danger' && !in_array($ip, WEBSERVER_ASIMETRIS) && in_array(substr($_SERVER['REMOTE_ADDR'], 0, 7), LIST_IP_DEV) ) {
					$restart = 1;
				}
				$result[] = array(
					'ip' => $ip,
					'value' => $output,
					'tipe' => $tipe,
					'restart' => $restart,
				);
				
				curl_close($ch);
			}
		}

		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$data['judul'] = 'MONITORING JAM WEBSERVER';
		$data['judul_alt'] = RS_NAMA_CAPS;
		$data['bootstrap3'] = TRUE;
		$data['bootstrap3_simplex'] = TRUE;
		$data['webserver'] = $result;
		$data['reload_interval_m'] = 5;

		$this->load->view('main/view_dashboard_header_bs3', $data);
		$this->load->view('main/view_dashboard_monitoring_jam_server.php', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function restart_jam_server($ip) {
		$result = array(
			'status' => 0,
			'msg' => '',
		);
		if (defined('WEBSERVER_IPS') && is_array(WEBSERVER_IPS) && in_array($ip, WEBSERVER_IPS)) {
			$ch = curl_init();
			if (in_array($ip, WEBSERVER_ASIMETRIS)) {
				$url = 'http://'.$ip.'/echo_jam_server.php';
			} else {
				$url = 'http://'.$ip.'/index.php/api/sys/restart_jam_service';
			}
			
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
			curl_setopt($ch, CURLOPT_TIMEOUT, 1);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			$output = curl_exec($ch);
			if (!$output) {
				$result['error'] = curl_error($ch);
			}
			$result['status'] = 1;
			$result['msg'] = $output;
			curl_close($ch);
		}

		header('Content-Type: application/json');
		echo json_encode($result);
	}

	public function status_server() {
		$result = array();
		if (defined('WEBSERVER_IPS') && is_array(WEBSERVER_IPS)) {
			$initial_date = date('Y/m/d H:i:s');
			$webserver = WEBSERVER_IPS;
			foreach ($webserver as $ip) {
				$tipe = 'info';
				$ch = curl_init();
				$url = 'http://'.$ip.'/index.php/api/sys/json_status_server';
				curl_setopt($ch, CURLOPT_URL, $url);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
				curl_setopt($ch, CURLOPT_TIMEOUT, 1);
				curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
				$output = curl_exec($ch);
				if (!$output) {
					$output = curl_error($ch);
					$tipe = 'warning';
				} else {
					$stats = json_decode($output);
				}
				$result[] = array(
					'ip' => $ip,
					'tipe' => $tipe,
					'stats' => $stats,
				);
				curl_close($ch);
			}
		}

		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$data['judul'] = 'KONFIGURASI WEBSERVER';
		$data['judul_alt'] = RS_NAMA_CAPS;
		$data['bootstrap3'] = TRUE;
		$data['bootstrap3_simplex'] = TRUE;
		$data['webserver'] = $result;
		$data['reload_interval_m'] = 5;

		$this->load->view('main/view_dashboard_header_bs3', $data);
		$this->load->view('main/view_dashboard_monitoring_status_server.php', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function user_db() {
		$result = array();
		$data['userdb'] = $this->dashboard_model->getExpiryDateUserOracle();
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$data['judul'] = 'USER DATABASE';
		$data['judul_alt'] = RS_NAMA_CAPS;
		$data['bootstrap3'] = TRUE;
		$data['bootstrap3_simplex'] = TRUE;
		$data['webserver'] = $result;
		$data['reload_interval_m'] = 30;

		$this->load->view('main/view_dashboard_header_bs3', $data);
		$this->load->view('main/view_dashboard_monitoring_user_database.php', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

// =============================================================================================
// END MONITORING PASIEN OPERASI
// =============================================================================================

// =============================================================================================
// START MONITORING HASIL SURVEY PELANGGAN 
// =============================================================================================
	public function hasil_survey_pelanggan($kode_divisi='') {
		$data = array();
		$data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
		$data['judul'] = 'TINGKAT KEPUASAN MASYARAKAT';
		$data['time_pageInterval'] = '600000'; //5 Menit
		$data['bootstrap3'] = TRUE;
		$data['bootstrap3_simplex'] = TRUE;

		$kode_jenis = ''; // 1= msu, 2 = mins
		$kode_ruangan = '';
		if(!empty($kode_divisi)){
			$ar = explode("_", $kode_divisi);
			if($ar[0] == 'MSU'){
				$kode_jenis = '1';
				$kode_ruangan = $ar[1];
			}else if($ar[0] == 'MINS'){
				$kode_jenis = '2';
				$kode_ruangan = $ar[1];
			}
			$result = $this->dashboard_model->m_hasil_survey_pelanggan_cruangan($kode_jenis, $kode_ruangan);
			if(!empty($result->NAMA)){
				// $data['judul_alt'] = $result->NAMA;
			}else{
				$data['judul_alt'] = '';
			}
		}
		$data['kode_jenis'] =  $kode_jenis;
		$data['kode_ruangan'] = $kode_ruangan;
		// $data['dashboard_none'] = true;

		$this->load->view('main/view_dashboard_header_bs3', $data);
		$this->load->view('main/view_hasil_survey_pelanggan', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_hasil_survey_pelanggan2() {
        $response = array(
			'status' => false,
			'data' => array(),
			'date' => date("d-m-Y"),
			'msg' => '',
			'reload_remote' => false,
		);
        $tahun = date("Y/m");
        $ruangan = $this->input->post();
	$ruangan['tahun'] = $tahun;
        $result = $this->dashboard_model->m_hasil_survey_pelanggan_bulananLine($ruangan);
        if ($result) { 
            $response['status'] = true;
            $response['data'] = $result;
        }

        $arrBulan = array('JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC');
        $arrKategori = array('IKM_KUMULATIF', 'MUTU', 'KINERJA', 'RESPONDEN', 'PERSYARATAN', 'PROSEDUR', 'KECEPATAN', 'BIAYA', 'SESUAI_PRODUK', 'KOMPETENSI_PLKS', 'PERILAKU_PLKS', 'PENANGANAN_SARAN', 'SARANA_PRASARANA');
        $title = 'DATA HASIL SURVEY PELANGGAN BELUM ADA '.$tahun;
        $mu_nama = '';
        $res = array();
        $res_data  = array();
        $res_val = array();
        if($result){
            foreach ($arrKategori as $key_ab => $ak) {
                foreach ($result[0] as $key => $val) {
                    if($key == $ak){
                        $res_data[$ak] = $val;
                    }
                }
            }
            foreach ($res_data as $key => $val) {
                $a['name']= $key.' '.$val.' point ';
                $a['data']= [floatval($val)];
                $res[] = $a;
            }
            //sampai membuat menghitung bulan dalam tahun tertentu
            if(date('Y') == $tahun){
                $iBulan = date('n');
            }else{
                $iBulan = 12;
            }
		$kode_jenis = $this->input->post('jenis_unit');
		$kode_ruangan = $this->input->post('unit');
		$res_nama = $this->dashboard_model->m_hasil_survey_pelanggan_cruangan($kode_jenis, $kode_ruangan);
		if(!empty($res_nama->NAMA)){
			$mu_nama = $res_nama->NAMA;
		}
            $title ='HASIL SURVEY PELANGGAN ('.$mu_nama.' ) '.$tahun ;
        }
        echo json_encode(  array('series'=>$res, 'total'=>'', 'totalText'=>'INSTASNI '.$tahun, 'categories'=>$arrKategori, 'title'=>$title ) );
    }

// =============================================================================================
// END MONITORING HASIL SURVEY PELANGGAN 
// =============================================================================================



	public function monitoring_ews() {
		$data = array(
			'judul' => 'INFORMASI MONITORING EWS',
			'jam_on_header' => true,
			'tgl_sekarang' => getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y')),
			'ruang' => $this->input->get('ruang', TRUE),
			'nama_ruang' => '',
			'opsi_ruang' => array()
		);

		if (!empty($data['ruang'])) {
			$dtRuang = $this->dashboard_model->get_by("MST_UNIT_INSTALASI", "MINS_KODE = '" . $data['ruang'] . "'", true);
			if ($dtRuang) {
				$data['nama_ruang'] = $dtRuang->MINS_NAMA;
				$data['judul'] .= ' - ' . $dtRuang->MINS_NAMA;
			}
		}
		$data['opsi_ruang'] = $this->dashboard_model->get_by('MST_UNIT_INSTALASI', "MINS_ISAKTIF = 1 AND MINS_LEVEL = '3' AND MINS_PARENT LIKE '02__'", false, array('sortBy' => array('LOWER(MINS_NAMA)' => 'asc ')));

		$this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_monitoring_ews', $data);
		$this->load->view('main/view_dashboard_footer', $data);
	}

	public function load_ews_pasien_bangsal() {
		$response = array(
			'status' => false,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$db = $this->dashboard_model->loadEwsPasienBangsal($post);

		if ($db) {
			$response['status'] = true;
			$response['data'] = $db->result();
		} else {
			$response['msg'] = 'Data Tidak Ditemukan';
		}

		echo json_encode($response);
	}

// =============================================================================================
// START MONITORING TODOLIST HARIAN 
// =============================================================================================

    function monitori_todolist(){
    	
    	//pj, ss, dev, hw. untuk filter menampilkan daa todolist berdasarkan divisi 
    	$view_dashboard = @$_GET['view'];

    	$data = $this->dashboard_model->get_todolist($view_dashboard)->result();
		$groupedData = [];

		foreach ($data as $item) {
		    $kodeUsers = $item->KODE_USERS;
		    $namaUsers = $item->NAMA_USERS;
		    $jkUsers = $item->JK_USERS;
		    $task_selesai = 0;
		    $task_belum = 0;

		    // Membuat entri baru jika belum ada
		    if (!isset($groupedData[$kodeUsers])) {
		        $groupedData[$kodeUsers] = [
		            'namaUsers' => $namaUsers,
		            'jkUsers' => $jkUsers,
		            'task_selesai' => 0,
		            'task_belum' => 0,
		            'records' => []
		        ];
		    }

		    // Memeriksa status task dan menambahkan jumlah task yang selesai atau belum selesai
		    if ($item->TTLH_IS_SELESAI_HARI_ITU == 1) {
		        $task_selesai++;
		    } else {
		        $task_belum++;
		    }

		    // Menambahkan detail task ke dalam array records
		    $groupedData[$kodeUsers]['records'][] = $item;

		    // Menambahkan jumlah task selesai dan belum selesai ke dalam array groupedData
		    $groupedData[$kodeUsers]['task_selesai'] += $task_selesai;
		    $groupedData[$kodeUsers]['task_belum'] += $task_belum;
		}

    	$data = [
    		'judul' => 'INFORMASI MONITORING TODOLIST HARIAN ' . RS_NAMA_CAPS,
    		'tgl_sekarang' => getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y')),
    		'record_todolist' => $groupedData,
    	];

		// $this->load->view('main/view_dashboard_header', $data);
		$this->load->view('main/view_dashboard_monitoring_todolist', $data);
		$this->load->view('main/view_dashboard_footer', $data);
    }

    public function pendapatan() {
        $data = array();

        $tglArray = array();
        $cnt_hari = 5;
        $hari_ini = $this->hari_ini;
        $tgl_akhir = strtotime($hari_ini);
        $tgl_awal = strtotime("-$cnt_hari day", $tgl_akhir) + 86400;
        for ($i = $tgl_awal; $i <= $tgl_akhir; $i = $i + 86400) {
            $tglArray[] = date('d', $i);
        }
        $data['tgl_cat'] = $tglArray;
        // $this->render('main/view_dashboard_pelayanan', $data, $this->menu, FALSE);
        $data['judul'] = 'DASHBOARD INFORMASI ' . RS_NAMA_CAPS;
        $data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')) . ', ' . dateIndonesiaLable(date('d-m-Y'));
        $data['bulan'] = substr(dateIndonesiaLable(date('d-m-Y')), 3, -5);
        $this->load->view('main/view_dashboard_header', $data);
        $this->load->view('main/view_dashboard_pendapatan', $data);
        $this->load->view('main/view_dashboard_footer', $data);
    }

    public function pendapatan_perbulan(){
        $data = $this->dashboard_model->get_data_pendapatan_perbulan();

        $canvasJSData = $this->convertToChartDataPendapatan($data);

        echo json_encode($canvasJSData);
    }

    public function pendapatan_perhari(){
        $data = $this->dashboard_model->get_data_pendapatan_3hari();
        $resp['data_3hari'] = $this->convertToChartDataPendapatan($data);

        $arr_1hari = array();
        $i = 0;
        foreach($data as $value){
            $date = date('d-m-Y');
            if($value['TANGGAL'] == $date){
                $arr_1hari[$i]['CARA_BAYAR'] = $value['CARA_BAYAR'];
                $arr_1hari[$i]['JML'] = $value['JML'];
                $i++;
            }
        }

        $allCategories = ["Umum", "Fasilitas", "Jaminan Masyarakat", "Ikatan Kerjasama", "Lain - Lain"];

        $result = array_fill_keys($allCategories, 0);

        foreach ($arr_1hari as $item) {
            $result[$item["CARA_BAYAR"]] = (int) $item["JML"];
        }

        $canvasJSData = [];
        foreach ($result as $label => $y) {
            $canvasJSData[] = ["label" => $label, "y" => $y];
        }
        $resp['data_1hari'] = $canvasJSData;

        echo json_encode($resp);
    }

    function convertToChartDataPendapatan(array $data) {
        $chartData = [];
        $allDates = []; // Untuk menyimpan semua tanggal unik

        // Kumpulkan semua tanggal unik
        foreach ($data as $item) {
            $allDates[$item["TANGGAL"]] = true;
        }
        $allDates = array_keys($allDates); // Ambil daftar tanggal unik

        // Sortir tanggal secara kronologis
        usort($allDates, function($a, $b) {
            return strtotime($a) - strtotime($b);
        });

        // Proses data menjadi format chart
        foreach ($data as $item) {
            $nama = $item["CARA_BAYAR"];
            $tanggal = $item["TANGGAL"];
            $jumlah = (int) $item["JML"];
            $warna = array(
                "Fasilitas" => "#FF5733",
                "Ikatan Kerjasama" => "#3498DB",
                "Jaminan Masyarakat" => "#2ECC71",
                "Lain - Lain" => "#9B59B6",
                "Umum" => "#F1C40F"
            );

            // Jika nama belum ada di chartData, buat entri baru
            if (!isset($chartData[$nama])) {
                $chartData[$nama] = [
                    "type" => "column",
                    "name" => $nama,
                    "color" => $warna[$nama],
                    "showInLegend" => true,
                    "indexLabel"=> "{y}",
			        "indexLabelFontSize"=> 12,
                    "yValueFormatString" => "Rp #,##0",
                    "dataPoints" => array_fill_keys($allDates, ["y" => 0]) // Buat data awal dengan 0
                ];
            }

            // Simpan data sesuai tanggal
            $chartData[$nama]["dataPoints"][$tanggal] = [
                "label" => $tanggal,
                "y" => $jumlah
            ];
        }

        // Ubah associative array menjadi indexed array & sesuaikan format dataPoints
        foreach ($chartData as &$series) {
            $series["dataPoints"] = array_map(function($key, $value) {
                return ["label" => $key, "y" => $value["y"]];
            }, array_keys($series["dataPoints"]), $series["dataPoints"]);
        }

        return array_values($chartData);
    }

// =============================================================================================
// END MONITORING TODOLIST HARIAN 
// =============================================================================================

}

/* End of file dashboard.php */
/* Location: ./application/controllers/dashboard.php */