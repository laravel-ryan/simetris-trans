<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Pelayanan_irna extends MY_Controller {

	private $kode_mapping = array();

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('pelayanan_irj_helper', 'all_registrasi_helper', 'askep_helper'));
		$model = array('menu_model',
			'pelayanan/pelayanan_irna_model',
			'pelayanan/pelayanan_ird_model',
			'pelayanan/pelayanan_irj_model',
			'pelayanan/pelayanan_jadwal_operasi_model',
			'pelayanan/global_pelayanan_model'
		);
		$this->load->model($model);
		$this->load->library('form_validation');
		$this->menu['top_menu'] = TRUE;
		$this->kode_mapping = array(
			'irj' => JNS_PLY_JALAN,
			'ird' => JNS_PLY_DARURAT,
			'irna' => JNS_PLY_INAP,
			'previlages' => privilages(array('modul_id' => '853'))
		);
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['JNS_PLY'] = JNS_PLY_INAP;
		$data['kode_mapping'] = $this->kode_mapping;
		$data['jenisPelayanan'] = JNS_PLY_INAP;
		$data['poliklinik'] = $this->loadPoliklinikIrna();
		$data['jenisInfeksi'] = $this->loadJenisInfeksi();
		$data['statusPasienInos'] = $this->loadStatusPasienInos();
		$data['sebabInfeksi'] = $this->loadSebabInfeksi();
		$data['jenisDarah'] = $this->global_pelayanan_model->load_jenis_darah_by_keyword()->result();
		$data['alasanBatalTindakan'] = json_encode($this->alasanBatalTindakan());
		$listDokter = $this->listDokterOperator();
		$data['dokterOperatorArr'] = json_encode($listDokter['dokterArr']);
		$data['dokterOperatorObj'] = json_encode($listDokter['dokterObj']);
                $data['kelas'] = show_referensi_kelas();
		$this->render('view_pelayanan_irna', $data, $this->menu, FALSE);
	}
        
	public function load_list_kunjungan_irna() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		$post['kode_akses_pacu'] = $this->aksesPoliklinikPacu();
		if (!empty($post['kode_kunjungan']) || !empty($post['kode_sub_poliklinik']) || !empty($post['norm']) || !empty($post['nama'])) {
			$response['valid'] = true;
			$data_result = $this->pelayanan_irna_model->load_list_kunjungan_irna($post);
			if ($data_result) {
				$response['data'] = $data_result->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Silahkan memasukkan kriteria pencarian';
		}
		echo json_encode($response);
	}

	public function load_data_team_operasi() {
		$response = array(
			'valid' => false,
			'data' => '',
			'msg' => ''
		);
		if (!empty($_POST['kode_posisi'])) {
			$response['valid'] = true;
			$param = array(
				'kode_posisi' => $_POST['kode_posisi']
			);
			$data_result = $this->pelayanan_irna_model->load_data_team_operasi($param);
			if ($data_result) {
				$data = $data_result->result_array();
				if (count($data) > 1) {
					$response['data'] .= '<option value="">...</option>';
				}
				foreach ($data as $row) {
					$response['data'] .= '<option value="' . $row['KODE_PEGAWAI'] . '">' . $row['NAMA_PEGAWAI'] . '</option>';
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
				$response['data'] .= '<option value="">...</option>';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function load_data_tanggal_rencana() {
		$response = array(
			'valid' => false,
			'data' => array('tanggal_rencana' => '', 'jam_rencana' => ''),
			'msg' => ''
		);
		if (!empty($_POST['tanggal'])) {
			$response['valid'] = true;
			$max_time_wo_operasi = getStatusSettingGeneral('max_time_wo_operasi');
			if (isset($_POST['kode_mapping_maxtime'])) {
				$max_time_wo_operasi = getStatusSettingGeneral($_POST['kode_mapping_maxtime']);
			}
			$tgl_map = DateTime::createFromFormat('H:i:s', $max_time_wo_operasi);
			$tgl_daftar = DateTime::createFromFormat('d-m-Y H:i:s', $_POST['tanggal']);
			$jadwal = $this->pelayanan_irna_model->load_data_tanggal_rencana(array(
				'tanggal' => $tgl_daftar->format('d-m-Y H:i:s'),
				'max_time' => ($tgl_map->format('H') + (intval($tgl_map->format('i')) / 60)),
				'is_fast_track' => '0'
			));
			if ($jadwal) {
				if (!empty($_POST['tanggal_rencana'])) {
					$tgl_rencana = DateTime::createFromFormat('d-m-Y H:i:s', $_POST['tanggal_rencana']);
					$tgl_rencana_min = DateTime::createFromFormat('d-m-Y H:i:s', $jadwal->TANGGAL_RENCANA . ' ' . $jadwal->JAM_RENCANA);
					$tgl_rencana_max = DateTime::createFromFormat('d-m-Y H:i:s', date("d-m-Y H:i:s", strtotime("+1 month", strtotime($tgl_daftar->format('d-m-Y H:i:s')))));
					if ($tgl_rencana->format('Ymd') < $tgl_rencana_min->format('Ymd')) {
						$jadwal->TANGGAL_RENCANA = $tgl_rencana_min->format('d-m-Y');
						$jadwal->JAM_RENCANA = $tgl_rencana_min->format('H:i:s');
						$response['msg'] = 'Data tidak valid, tanggal rencana harus lebih besar dari tanggal ' . $tgl_rencana_min->format('d-m-Y');
					} else if ($tgl_rencana->format('Ymd') > $tgl_rencana_max->format('Ymd')) {
						$jadwal->TANGGAL_RENCANA = $tgl_rencana_max->format('d-m-Y');
						$jadwal->JAM_RENCANA = $tgl_rencana_max->format('H:i:s');
						$response['msg'] = 'Data tidak valid, tanggal rencana tidak boleh melebihi tanggal ' . $tgl_rencana_max->format('d-m-Y');
					} else {
						$jadwal->TANGGAL_RENCANA = $tgl_rencana->format('d-m-Y');
						$jadwal->JAM_RENCANA = $tgl_rencana->format('H:i:s');
					}
				}
				$response['data']['tanggal_rencana'] = $jadwal->TANGGAL_RENCANA;
				$response['data']['jam_rencana'] = $jadwal->JAM_RENCANA;
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan tanggal';
		}
		echo json_encode($response);
	}

	public function validate_tgl_rencana() {
		$response = array(
			'data' => array(
				'tanggal_rencana' => '',
				'jam_rencana' => ''
			),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['tanggal'])) {
			$response['msg'] = 'Data tidak valid, silahkan memasukkan tanggal.';
		} else {
			$db_jadwal = $this->pelayanan_irna_model->validateTglRencana($post);
			if ($db_jadwal === FALSE) {
				$response['msg'] = 'Data tidak ditemukan.';
			} else if (!empty($post['tanggal_rencana'])) {
				$tgl_rencana = DateTime::createFromFormat('d-m-Y H:i:s', $post['tanggal_rencana']);
				$tgl_rencana_min = DateTime::createFromFormat('d-m-Y H:i:s', $db_jadwal->TANGGAL_RENCANA . ' ' . $db_jadwal->JAM_RENCANA);
				$tgl_rencana_max = DateTime::createFromFormat('d-m-Y H:i:s', date("d-m-Y H:i:s", strtotime("+1 month", strtotime($post['tanggal']))));
				$tgl_rencana_validasi = DateTime::createFromFormat('d-m-Y H:i:s', date("d-m-Y H:i:s", strtotime("-1 day", strtotime($db_jadwal->TANGGAL_RENCANA))));

				if ($tgl_rencana->format('Ymd') < $tgl_rencana_min->format('Ymd')) {
					$response['msg'] .= 'Data tidak valid, tanggal rencana harus lebih besar dari tanggal ' . $tgl_rencana_validasi->format('d-m-Y');
					if (!empty($post['is_fast_track'])) {
						$response['msg'] .= '<br><b>Pasien merupakan pasien fast track</b>.';
//						if (!empty($post['jenis_wo']) && $post['jenis_wo'] == JENIS_WO_OPERASI && !empty($post['jenis_op']) && $post['jenis_op'] != JENIS_OP_ELEKTIF) {
//							$response['msg'] .= '<br>Silahkan melepas status fast track untuk membuat WO Operasi.';
//						}
					}
					$db_jadwal->TANGGAL = $tgl_rencana_min->format('d-m-Y H:i:s');
					$db_jadwal->JAM_RENCANA = $tgl_rencana_min->format('H:i:s');
					$db_jadwal->TANGGAL_RENCANA = $tgl_rencana_min->format('d-m-Y');
				}
				else if ($tgl_rencana->format('Ymd') > $tgl_rencana_max->format('Ymd')) {
					$response['msg'] = 'Data tidak valid, tanggal rencana tidak boleh melebihi tanggal ' . $tgl_rencana_max->format('d-m-Y');
					$db_jadwal->TANGGAL = $tgl_rencana_max->format('d-m-Y H:i:s');
					$db_jadwal->JAM_RENCANA = $tgl_rencana_max->format('H:i:s');
					$db_jadwal->TANGGAL_RENCANA = $tgl_rencana_max->format('d-m-Y');
				}
				else if ($post['jenis_wo'] == JENIS_WO_OPERASI AND $post['jenis_op'] != JENIS_OP_ELEKTIF && $tgl_rencana < $tgl_rencana_min) {
					$response['msg'] = 'Data tidak valid, tanggal rencana tidak boleh lebih kecil dari tanggal ' . $tgl_rencana_min->format('d-m-Y H:i:s');
					$db_jadwal->TANGGAL = $tgl_rencana_min->format('d-m-Y H:i:s');
					$db_jadwal->JAM_RENCANA = $tgl_rencana_min->format('H:i:s');
					$db_jadwal->TANGGAL_RENCANA = $tgl_rencana_min->format('d-m-Y');
				}
				else {
					$db_jadwal->TANGGAL = $tgl_rencana->format('d-m-Y H:i:s');
					$db_jadwal->JAM_RENCANA = $tgl_rencana->format('H:i:s');
					$db_jadwal->TANGGAL_RENCANA = $tgl_rencana->format('d-m-Y');
				}
			}
			$response['data']['tanggal_rencana'] = $db_jadwal->TANGGAL_RENCANA;
			$response['data']['jam_rencana'] = $db_jadwal->JAM_RENCANA;
		}

		echo json_encode($response);
	}

	public function load_data_kepala_ruang() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['kode_unit_instalasi'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$data_result = $this->pelayanan_irna_model->load_data_kepala_ruang($post);
			if ($data_result) {
				$response['data'] = $data_result->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}

		echo json_encode($response);
	}

	public function check_wo_operasi() {
		$response = array(
			'sts_akses' => FALSE,
			'msg' => ''
		);

		$post = $this->input->post();
		$is_admin = $this->session->userdata('isadmin');
		$kode_pelayanan = substr($post['kode_unit_instalasi'], 0, 2);

		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else if ($kode_pelayanan == JNS_PLY_JALAN) {
			$db = $this->pelayanan_irna_model->validitasWoOperasiRajal($post);
			if ($db) {
				$response['msg'] = 'Pasien rujukan rawat inap, work order dilakukan di PELAYANAN RAWAT INAP.';
			} else {
				$response['sts_akses'] = TRUE;
			}
		} else if ($kode_pelayanan == JNS_PLY_INAP && $is_admin == '0') {
			$db_user = $this->global_pelayanan_model->global_user_id(array('user_id' => $this->session->userdata('userid')));
			$db_ruang = $this->pelayanan_irna_model->load_data_kepala_ruang($post);
			if ($db_user === FALSE && !isset($post['is_emr'])) {
				$response['msg'] = 'Data user belum disetting, silahkan menghubungi administrator IT.';
			} else if ($db_ruang === FALSE) {
				$response['msg'] = 'Data mapping ruang tidak valid, silahkan menghubungi administrator IT.';
			} else if ($db_ruang->row()->KODE_PEGAWAI != $db_user->MPG_KODE && !isset($post['is_emr'])) {
				$response['msg'] = 'Order operasi harus menggunakan <b>login dan diverifikasi oleh kepala ruang ' . $db_ruang->row()->NAMA_RUANG . '</b>.';
			} else {
				$response['sts_akses'] = TRUE;
			}
		} else {
			$response['sts_akses'] = TRUE;
		}
		echo json_encode($response);
	}

	public function validitas_wo_operasi() {
		$response = array(
			'valid' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['norm']) && !empty($post['tanggal_rencana'])) {
			$response['valid'] = TRUE;
			$data = $this->pelayanan_irna_model->validitasWoOperasi($post);
			if ($data) {
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = 'Data ditemukan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function save_work_order_operasi() {
		$response = array(
			'valid' => FALSE,
			'sukses' => FALSE,
			'msg' => '',
			'kode_wo' => ''
		);

		$post = $this->input->post();
		$is_jadwal_beririsan = $is_dokter_op_not_exist = $is_dokter_beririsan = 0;
		$html_msg = $html_msg_op = $html_msg_dok = '';

		if (!empty($post['input_tanggal_rencana_selesai_op'])) {
			$array_rencana_operasi = array(
				'kamar_operasi'=>$post['slct_kode_kamar_op'],
				'tgl_awal'=>$post['input_tanggal_rencana_op'].' '.$post['input_jam_rencana_op'],
				'tgl_akhir'=>$post['input_tanggal_rencana_selesai_op'].' '.$post['input_jam_rencana_selesai_op'],
				'kode_jadwal'=>$post['input_kode_jadwal_op']
			);

			$data_jadwal_operasi = $this->pelayanan_irna_model->checkJadwalOperasi($array_rencana_operasi);
			if (!empty($data_jadwal_operasi)) {
				foreach ($data_jadwal_operasi as $djokey => $djoval) {
					$html_msg .= '<br>'.$djoval->TGL_RENCANA_MULAI.' - '.$djoval->TGL_RENCANA_SELESAI.' '.$djoval->DOKTER_OPERATOR;
				}
				$response['jadwal'] = $data_jadwal_operasi;
				$is_jadwal_beririsan = 1;
			}

			$data_jadwal_fasttrack = $this->pelayanan_irna_model->checkJadwalOperasiFastTrack($array_rencana_operasi);
			if (!empty($data_jadwal_fasttrack)) {
				foreach($data_jadwal_fasttrack as $djfkey => $djfval) {
					$html_msg .= '<br>(WO FAST TRACK) '.$djfval->TGL_RENCANA_MULAI. ' - '. $djfval->TGL_RENCANA_SELESAI.' '.$djfval->DOKTER_OPERATOR;
					$response['jadwal_fasttrack'] = $data_jadwal_fasttrack;
					$is_jadwal_beririsan = 1;
				}
			}
		}

		if (!empty($post['kode_row_op'])) {
			$temp_op = $kode_dokter = array();
			foreach ($post['kode_row_op'] as $k => $v) {
				if (empty($post['input_kode_status_batal_op'][$v]) && !in_array(RFTIND_KODE_OPERATOR, $post['slct_kode_posisi_op'][$v])) {
					$temp_op[] = $post['input_nama_tindakan_op'][$v];
				}

				foreach ($post['slct_kode_dokter_op'][$v] as $kunci => $nilai) {
					if ($post['slct_kode_posisi_op'][$v][$kunci] === RFTIND_KODE_OPERATOR && !in_array($nilai, $kode_dokter)) {
						$kode_dokter[] = $nilai;
					}
				}
			}
			if (!empty($temp_op)) {
				$is_dokter_op_not_exist = 1;
				$html_msg_op = '<b>' . implode(', ', $temp_op). '</b>';
			}

			if (!empty($kode_dokter) && !empty($array_rencana_operasi)) {
				$array_rencana_operasi['kode_dokter'] = $kode_dokter;
				$data_jadwal_op_dokter = $this->pelayanan_irna_model->checkJadwalOperasiDokter($array_rencana_operasi);
				if (!empty($data_jadwal_op_dokter)) {
					foreach ($data_jadwal_op_dokter as $opdk => $opdv) {
						$html_msg_dok .= '<br>Dokter <b>' . $opdv->DOKTER_OPERATOR . '</b> memiliki jadwal operasi <br>tanggal <b>'
							. $opdv->TGL_RENCANA_MULAI .'</b> jam <b>'. $opdv->JAM_RENCANA_MULAI .' - '. $opdv->JAM_RENCANA_SELESAI
							. '</b> di ruang <b>'. $opdv->KAMAR_OPERASI .'</b>,<br>';
					}
					$response['jadwal_dokter'] = $data_jadwal_op_dokter;
					$is_dokter_beririsan = 1;
				}
			}
		}

		if (empty($post['input_noreg_asal_op']) || empty($post['input_norm_asal_op']) || empty($post['input_kode_kunjungan_asal_op']) || empty($post['input_kode_ruang_asal_op'])) {
			$response['msg'] = 'Data tidak valid (kunjungan tidak ditemukan), silahkan refresh halaman.';
		} else if (substr($post['input_noreg_asal_op'], 0, 2) == JNS_PLY_INAP && empty($post['input_kode_trans_ruang_asal_op'])) {
			$response['msg'] = 'Data tidak valid (ruang rawat tidak ditemukan), silahkan refresh halaman.';
		} else if (empty($post['input_kode_trans_wo_op']) && !isset($post['kode_row_op'])) {
			$response['msg'] = 'Data tidak valid (order tindakan tidak ditemukan), silahkan melengkapi data order tindakan.';
		} else if ($is_jadwal_beririsan) {
			$response['msg'] = 'Rencana Operasi beririsan dengan jadwal yang sudah ada.'.$html_msg.'<br><br>Silahkan ubah jam rencana operasi diluar jadwal yang sudah terdaftar.';
		} else if ($is_dokter_op_not_exist) {
			$response['msg'] = 'Tindakan ' . $html_msg_op . ' tidak memiliki dokter operator.<br>Silahkan melengkapi data order tindakan.';
		} else if ($is_dokter_beririsan) {
			$response['msg'] = $html_msg_dok . '<br>silahkan mengisi order operasi di jam yang berbeda.';
		} else {
			$work_order = $this->pelayanan_irna_model->load_data_check_work_order_operasi(
				array('kode_kunjungan' => $post['input_kode_kunjungan_asal_op'],
					'tanggal_daftar' => $post['input_tanggal_daftar_op'],
					'jenis_wo' => $post['rad_jenis_ruang'],
					'kode_wo' => $post['input_kode_trans_wo_op']
				));
			if ($work_order) {
				$work_order = $work_order->row();
				$response['kode_wo'] = $work_order->KODE_WO;
				if (!empty($work_order->KODE_WO) && $work_order->KODE_STATUS_WO == 0) {
					$response['msg'] = 'Data tidak dapat dirubah, pasien sudah ' . $work_order->NAMA_STATUS_WO . ' WO. Operasi.';
//				} else if (empty($post['input_kode_trans_wo_op'])) {
				} else if (empty($post['input_kode_trans_wo_op']) || !empty($work_order->KODE_WO)) {
					$response['msg'] = 'Tidak boleh melakukan lebih dari satu WO. Operasi dalam satu hari.';
				}
			}
			if (empty($response['msg'])) {
				$response['valid'] = TRUE;
				$save_work_order = $this->pelayanan_irna_model->save_work_order_operasi($post);
				if ($save_work_order) {
					$response['msg'] = $save_work_order['msg'];
					$response['sukses'] = $save_work_order['sukses'];
					$response['kode_wo'] = $save_work_order['kode_wo'];
				}
			}
		}
		echo json_encode($response);
	}

	public function load_data_work_order_operasi() {
		$this->load->model('pelayanan/pelayanan_jadwal_operasi_model');
		$response = array(
			'valid' => false,
			'data' => array(
				'wo' => array(),
				'order' => array(),
				'dokter' => array(),
			),
			'msg' => ''
		);

		$post = $this->input->post();
		if (!empty($post['kode_wo'])) {
			$response['valid'] = true;
			$param = array(
				'kode_wo' => $post['kode_wo'],
			);

			$data_wo = $this->pelayanan_irna_model->load_data_work_order_operasi($param);
			$data_detail_wo = $this->pelayanan_irna_model->load_data_tindakan_work_order_operasi($param);
			$data_lap_op = $this->pelayanan_jadwal_operasi_model->checkLaporanOperasi($param);

			if ($data_wo) {
				$response['data']['wo'] = $data_wo->row();
				if ($data_lap_op) {
					$response['data']['wo']->IS_LAPORAN_OP = '1';
				} else {
					$response['data']['wo']->IS_LAPORAN_OP = '0';
				}
			}
			if ($data_detail_wo) {
				$response['data']['order'] = $data_detail_wo->result_array();
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function batalWoOperasi() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);

		$post = $this->input->post();

		if (!empty($post['kode_trans_wo']) && !empty($post['kode_ruang_asal'])) {
			$response['valid'] = true;
			$data_result = $this->pelayanan_irna_model->batalWoOperasi($post);
			if ($data_result) {
				$response['sukses'] = $data_result['sukses'];
				$response['msg'] = $data_result['msg'];
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman/hubungi administrator';
		}
		echo json_encode($response);
	}

	public function alasanBatalTindakan() {
		$data = $this->pelayanan_irna_model->getAlasanBatalTindakan();
		$alasanBatalTindakan = array();
		foreach ($data->result() as $row) {
			$alasanBatalTindakan[] = array(
				'kodeAlasanBatalTindakan' => !empty($row->RALS_KODE) ? ($row->RALS_KODE) : '',
				'namaAlasanBatalTindakan' => !empty($row->RALS_NAMA) ? ($row->RALS_NAMA) : ''
			);
		}
		return $alasanBatalTindakan;
	}

	function aksesPoliklinikPacu() {
		$akses = true;
		$isAdmin = $this->session->userdata('isadmin');
		if ($isAdmin == '0') {
			$groupUnitIn = $this->session->userdata('group_unit');
			$explode = explode('#', $groupUnitIn);
			$data = in_array(getKonstantaString('kode_poliklinik_pacu'), $explode);
			if ($data == 1) {
				$akses = true;
			} else {
				$akses = false;
			}
		}
		return $akses;
	}

	public function loadJenisPelayanan() {
		$data = $this->db->query("
		SELECT SKTBL_VALUE FROM SET_KONSTANTA_TABEL WHERE SKTBL_NAMA_VAR = 'pelayanan_irna'
	");
		$row = $data->row();
		$kodePelayanan = $row->SKTBL_VALUE;
		return $kodePelayanan;
	}

	function loadSetDataKunjungan() {
		if (!empty($_POST['key'])) {
			$idKunjungan = $_POST['key'];
			$akses = $this->aksesPoliklinikPacu();
			$data = $this->pelayanan_irna_model->getDataKunjungan($idKunjungan, $akses);
			$row = $data->row();
			$dataKunjungan = array(
				'noKunjungan' => $row->TKPAS_ID,
				'noRegistrasi' => $row->TKPAS_NOREG,
				'tanggalRegistrasiAsal' => $row->TGL_REG_U,
				'jamRegistrasiAsal' => $row->JAM_REG_U,
				'tanggalRegistrasi' => $row->TGL_REG,
				'jamRegistrasi' => $row->JAM_REG,
				'noRm' => $row->TKPAS_NOMR,
				'nama' => $row->MPAS_NAMA,
				'namaSutri' => !empty($row->MPAS_NAMA_SUTRI) ? $row->MPAS_NAMA_SUTRI : '',
				'statusWarga' => $row->MPAS_STATUS_WNI,
				'tanggalLahir' => $row->TGL_LHR,
				'umur' => !empty($row->MPAS_UMUR_PERKIRAAN) ? ( $row->MPAS_UMUR_PERKIRAAN) : '',
				'jenisKelamin' => strtolower($row->MPAS_GENDER),
				'namaIbu' => $row->MPAS_NAMA_IBU,
				'namaAyah' => $row->MPAS_NAMA_AYAH,
				'golonganDarah' => $row->RGD_NAMA,
				'idInstalasiPoli' => $row->MINS_KODE,
				'instalasiPoli' => $row->MINS_NAMA,
				'kodeTransRuangRawat' => !empty($row->TRRWT_ID) ? ( $row->TRRWT_ID) : '',
				'kodeRuangRawat' => !empty($row->MSR_KODE) ? ( $row->MSR_KODE) : '',
				'namaRuangRawat' => !empty($row->MSR_NAMA) ? ( $row->MSR_NAMA) : '',
				'namaKamar' => !empty($row->MKRWT_NAMA) ? ( $row->MKRWT_NAMA) : '',
				'noBed' => !empty($row->MBRWT_NO) ? ( $row->MBRWT_NO) : '',
				'kodeKelas' => !empty($row->RKLS_KODE) ? ( $row->RKLS_KODE) : '',
				'namaKelas' => !empty($row->RKLS_NAMA) ? ( $row->RKLS_NAMA) : '',
				'namaKelasTitipan' => !empty($row->RKLS_NAMA_TITIPAN) ? ( $row->RKLS_NAMA_TITIPAN) : '',
				'isTitipan' => $row->TRRWT_ISTITIP,
				'jenisCaraBayar' => !empty($row->DAFTAR) ? ( $row->DAFTAR) : '',
				'umurBulan' => !empty($row->BULAN) ? ( $row->BULAN) : '0',
				'statusMelahirkan' => !empty($row->TKPAS_ISMELAHIRKAN) ? ( $row->TKPAS_ISMELAHIRKAN) : '',
				'kodeDokterTindakan' => !empty($row->PEGAWAI_TINDAKAN) ? ($row->PEGAWAI_TINDAKAN) : '',
				'kelas' => !empty($row->RKLS_KODE) ? ( $row->RKLS_KODE) : '',
				'kodeSmf' => !empty($row->MSMF_KODE) ? ( $row->MSMF_KODE) : '',
				'namaSmf' => !empty($row->MSMF_NAMA) ? ( $row->MSMF_NAMA) : '',
				'inActiveBayar' => $row->MINS_STATUS_BYR,
				'idRCK' => $row->KODE_TCKP,
				'alergiRCK' => $row->TCKPAS_ALERGI,
				'alergiObatRCK' => $row->TCKPAS_ALERGI_OBT,
				'catKhususRCK' => $row->TCKPAS_CAT_KHUSUS,
				'fungsiRuang' => $row->REF_FUNGSI_RUANG
			);
			echo json_encode($dataKunjungan);
		}
	}

	function appendListKunjunganPopUp() {
		$response = array(
			'valid' => false,
			'dataKunjungan' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$idKunjungan = $_POST['idKunjungan'];
			$akses = $this->aksesPoliklinikPacu();
			$data = $this->pelayanan_irna_model->appendListKunjunganPopUp($idKunjungan, $akses);
			$row = $data->row();
			$dataKunjungan = array(
				'idStopHariRawatPasien' => !empty($row->TSHRWT_ID) ? ( $row->TSHRWT_ID) : '',
				'idKunjunganPasien' => !empty($row->TKPAS_ID) ? ( $row->TKPAS_ID) : '',
				'noregPasien' => !empty($row->TKPAS_NOREG) ? ( $row->TKPAS_NOREG) : '',
				'namaPasien' => !empty($row->MPAS_NAMA) ? ( $row->MPAS_NAMA) : '',
				'ruangPasien' => !empty($row->MSR_NAMA) ? ( $row->MSR_NAMA) : '',
				'kamarPasien' => !empty($row->MKRWT_NAMA) ? ( $row->MKRWT_NAMA) : '',
				'tanggalLahirPasien' => !empty($row->MPAS_TGL_LHR) ? ( $row->MPAS_TGL_LHR) : '',
				'statusKunjunganPasien' => !empty($row->RSKPAS_NAMA) ? ( $row->RSKPAS_NAMA) : '',
				'normPasien' => !empty($row->MPAS_NORM) ? ( $row->MPAS_NORM) : '',
				'tanggalRegistrasi' => !empty($row->TKPAS_TGL_REG) ? ( $row->TKPAS_TGL_REG) : '',
				'kelas' => !empty($row->NAMA_KELAS) ? ( $row->NAMA_KELAS) : '',
				'kelasTitipan' => !empty($row->NAMA_KELAS_TITIP) ? ( $row->NAMA_KELAS_TITIP) : '',
				'isTitipan' => !empty($row->TRRWT_ISTITIP) ? ( $row->TRRWT_ISTITIP) : '',
				'los' => !empty($row->LOS) ? $row->LOS : '0',
				'hp' => !empty($row->HP) ? $row->HP : '0',
				'lastKetLos' => !empty($row->LAST_KET_LOS) ? $row->LAST_KET_LOS : '0',
				'tanggalRencanaPulang' => !empty($row->TANGGAL_RENCANA_PULANG) ? ( $row->TANGGAL_RENCANA_PULANG) : '',
				'isVerifRencanaPulang' => !empty($row->IS_VERIF_RENCANA_PULANG) ? '1' : '0',
			);
			$response = array(
				'valid' => true,
				'dataKunjungan' => $dataKunjungan
			);
		}
		echo json_encode($response);
	}

	public function pencarianPasien() {
		$response = array(
			'valid' => false,
			'error' => null,
			'data' => null
		);
		$params = array(
			'kodeSubPoliklinik' => isset($_POST['kodeSubPoliklinik']) ? ($_POST['kodeSubPoliklinik']) : '',
			'norm' => isset($_POST['norm']) ? ($_POST['norm']) : '',
			'nama' => isset($_POST['nama']) ? ($_POST['nama']) : '',
			'akses' => $this->aksesPoliklinikPacu()
		);
		if (!empty($params['kodeSubPoliklinik']) || !empty($params['norm']) || !empty($params['nama'])) {
			$response['valid'] = true;
			$data = array();
			$dataResult = $this->pelayanan_irna_model->loadPencarianListKunjungan($params);
			if ($dataResult != FALSE) {
				foreach ($dataResult->result() as $row) {
					$data[] = array(
						'idStopHariRawatPasien' => !empty($row->TSHRWT_ID) ? ( $row->TSHRWT_ID) : '',
						'idKunjunganPasien' => !empty($row->TKPAS_ID) ? ( $row->TKPAS_ID) : '',
						'noregPasien' => !empty($row->TKPAS_NOREG) ? ( $row->TKPAS_NOREG) : '',
						'namaPasien' => !empty($row->MPAS_NAMA) ? ( $row->MPAS_NAMA) : '',
						'ruangPasien' => !empty($row->MSR_NAMA) ? ( $row->MSR_NAMA) : '',
						'kamarPasien' => !empty($row->MKRWT_NAMA) ? ( $row->MKRWT_NAMA) : '',
						'tanggalLahirPasien' => !empty($row->MPAS_TGL_LHR) ? ( $row->MPAS_TGL_LHR) : '',
						'statusKunjunganPasien' => !empty($row->RSKPAS_NAMA) ? ( $row->RSKPAS_NAMA) : '',
						'normPasien' => !empty($row->MPAS_NORM) ? ( $row->MPAS_NORM) : '',
						'tanggalRegistrasi' => !empty($row->TANGGAL_REGISTRASI) ? ( $row->TANGGAL_REGISTRASI) : '',
						'kelas' => !empty($row->NAMA_KELAS) ? ( $row->NAMA_KELAS) : '',
						'kelasTitipan' => !empty($row->NAMA_KELAS_TITIP) ? ( $row->NAMA_KELAS_TITIP) : '',
						'isTitipan' => !empty($row->TRRWT_ISTITIP) ? ( $row->TRRWT_ISTITIP) : ''
					);
				}
				$response['data'] = $data;
			} else {
				$response['error'] = 'Data pencarian tidak ditemukan';
			}
		} else {
			$response['error'] = 'Silahkan memasukkan kriteria pencarian';
		}
		echo json_encode($response);
	}

	function loadPemeriksaanAwal() {
		if (!empty($_POST['key'])) {
			$key = $_POST['key'];
			$data = $this->pelayanan_irna_model->loadPemeriksaanAwal($key);
			if ($data != FALSE) {
				foreach ($data->result() as $row) {
					$re_data = array(
						'idAwal' => !empty($row->TPAWAL_ID) ? ( $row->TPAWAL_ID) : '',
						'noRegPw' => !empty($row->TPAWAL_NOREG) ? ( $row->TPAWAL_NOREG) : '',
						'dokterPw' => !empty($row->MST_PEGAWAI_MPG_KODE) ? ( $row->MST_PEGAWAI_MPG_KODE) : '',
						'namaDokterPw' => !empty($row->MPG_NAMA) ? ( $row->MPG_NAMA) : '',
						'bbPw' => !empty($row->TPAWAL_BB) ? ( $row->TPAWAL_BB) : '',
						'tbPw' => !empty($row->TPAWAL_TB) ? ( $row->TPAWAL_TB) : '',
						'imtPw' => !empty($row->TPAWAL_IMT) ? ( $row->TPAWAL_IMT) : '',
						'tekananDarahPw' => !empty($row->TPAWAL_TD) ? ( $row->TPAWAL_TD) : '',
						'suhuPw' => !empty($row->TPAWAL_SUHU) ? ( $row->TPAWAL_SUHU) : '',
						'nadiPw' => !empty($row->TPAWAL_NADI) ? ( $row->TPAWAL_NADI) : '',
						'nafasPw' => !empty($row->TPAWAL_RESPIRASI) ? ( $row->TPAWAL_RESPIRASI) : '',
						'penyebabSakitPw' => !empty($row->REF_PENYEBAB_SAKIT_RPS_KODE) ? ( $row->REF_PENYEBAB_SAKIT_RPS_KODE) : '',
						'tingkatGawatPw' => !empty($row->REF_TINGKAT_GAWAT_RTGWT_KODE) ? ( $row->REF_TINGKAT_GAWAT_RTGWT_KODE) : '',
						'kondisiUmumPw' => !empty($row->TPAWAL_KONDISI_UMUM) ? ( $row->TPAWAL_KONDISI_UMUM) : '',
						'kesadaranPw' => !empty($row->TPAWAL_KESADARAN) ? ( $row->TPAWAL_KESADARAN) : '',
						'catatanKhususPw' => !empty($row->TPAWAL_CT) ? ( $row->TPAWAL_CT) : '',
						'kepalaPw' => !empty($row->TPAWAL_KEPALA) ? ( $row->TPAWAL_KEPALA) : '',
						'leherPw' => !empty($row->TPAWAL_LEHER) ? ( $row->TPAWAL_LEHER) : '',
						'thoraxPw' => !empty($row->TPAWAL_THORAX) ? ( $row->TPAWAL_THORAX) : '',
						'abdomenPw' => !empty($row->TPAWAL_ABDOMEN) ? ( $row->TPAWAL_ABDOMEN) : '',
						'ekstrimitasPw' => !empty($row->TPAWAL_EXTREMITAS) ? ( $row->TPAWAL_EXTREMITAS) : '',
						'statusLocalisPw' => !empty($row->TPAWAL_STATUS_LOCALIS) ? ( $row->TPAWAL_STATUS_LOCALIS) : '',
						'alergiPw' => !empty($row->TPAWAL_ALERGI) ? ( $row->TPAWAL_ALERGI) : '',
						'alergiObat' => !empty($row->TPAWAL_ALERGI_OBAT) ? ( $row->TPAWAL_ALERGI_OBAT) : '',
						'jenisdiagnosaPw' => !empty($row->REF_JENIS_DIAGNOSA_RJDIAG_KODE) ? ( $row->REF_JENIS_DIAGNOSA_RJDIAG_KODE) : '',
						'jenisKasusPw' => $row->REF_JENIS_KASUS_RJKS_KODE,
						'icdPw' => !empty($row->MST_ICD10CODE_MICD10_KODE) ? ( $row->MST_ICD10CODE_MICD10_KODE) : '',
						'namaDiagnosa' => !empty($row->MICD10_PENYAKIT) ? ( $row->MICD10_PENYAKIT) : '',
						'ketDiagnosa' => !empty($row->TPAWAL_KET_DIAG) ? ($row->TPAWAL_KET_DIAG) : '',
						'anamnesa' => !empty($row->TPAWAL_ANAMNESA) ? ($row->TPAWAL_ANAMNESA) : ''
					);
				}
			} else {
				$re_data = NULL;
			}
			echo json_encode($re_data);
		}
	}

	public function hapusIcdPemeriksaanAwal() {
		$valid = false;
		$sukses = false;
		$idDiagnosa = '';
		if (!empty($_POST['idKunjungan'])) {
			$valid = true;
			$idKunjungan = $_POST['idKunjungan'];
			$cekDiagnosaMasuk = $this->pelayanan_irna_model->cekDiagnosaMasuk($idKunjungan);
			if ($cekDiagnosaMasuk != FALSE) {
				$row = $cekDiagnosaMasuk->row();
				$idDiagnosa = $row->DTDAKHIR_ID;
			}
			$data = $this->pelayanan_irna_model->hapusIcdPemeriksaanAwal($idKunjungan, $idDiagnosa);
			if ($data == TRUE) {
				$sukses = true;
			}
		}
		$response = array(
			'valid' => $valid,
			'sukses' => $sukses
		);
		echo json_encode($response);
	}

	public function savePemeriksaanAwal() {
		if (!empty($_POST['noKunjPemeriksaanAwal'])) {
			$valid = true;
			if ($_POST['aksiPw'] === 'pwIrna') {
				$keadaanUmum = NULL;
				$kepala = NULL;
				$leher = NULL;
				$thorax = NULL;
				$abdomen = NULL;
				$extrimitas = NULL;
				$statusLocalis = NULL;
				$penyebabSakit = NULL;
				$tingkatGawat = NULL;
			} elseif ($_POST['aksiPw'] === 'pwIrd') {
				$keadaanUmum = $_POST['keadaanUmum'];
				$kepala = $_POST['kepala'];
				$leher = $_POST['leher'];
				$thorax = $_POST['thorax'];
				$abdomen = $_POST['abdomen'];
				$extrimitas = $_POST['extrimitas'];
				$statusLocalis = $_POST['statusLocalis'];
				$penyebabSakit = $_POST['sebabSakitPw'];
				$tingkatGawat = $_POST['tingkatGawat'];
			}
			$idPw = $_POST['idAwal'];
			$pw['TPAWAL_NOREG'] = $this->input->post('noRegPemeriksaanAwal');
			$pw['TPAWAL_NOMR'] = $this->input->post('noMrPemeriksaanAwal');
			$pw['TPAWAL_BB'] = $this->input->post('bB');
			$pw['TPAWAL_TB'] = $this->input->post('tB');
			$pw['TPAWAL_TD'] = $this->input->post('tekananDarah');
			$pw['TPAWAL_IMT'] = $this->input->post('mit');
			$pw['TPAWAL_SUHU'] = $this->input->post('suhu');
			$pw['TPAWAL_NADI'] = $this->input->post('frekuensiNadi');
			$pw['TPAWAL_RESPIRASI'] = $this->input->post('inputFrekuensiNafas');
			$pw['TPAWAL_KONDISI_UMUM'] = $keadaanUmum;
			$pw['TPAWAL_KESADARAN'] = $this->input->post('kesadaran');
			$pw['TPAWAL_KEPALA'] = $kepala;
			$pw['TPAWAL_LEHER'] = $leher;
			$pw['TPAWAL_THORAX'] = $thorax;
			$pw['TPAWAL_ABDOMEN'] = $abdomen;
			$pw['TPAWAL_EXTREMITAS'] = $extrimitas;
			$pw['TPAWAL_STATUS_LOCALIS'] = $statusLocalis;
			$pw['TRANS_KUNJ_PASIEN_TKPAS_ID'] = $this->input->post('noKunjPemeriksaanAwal');
			$pw['REF_PENYEBAB_SAKIT_RPS_KODE'] = $penyebabSakit;
			$pw['REF_TINGKAT_GAWAT_RTGWT_KODE'] = $tingkatGawat;
			$pw['TPAWAL_STATUS_LOCALIS'] = $statusLocalis;
			$pw['MST_PEGAWAI_MPG_KODE'] = $this->input->post('dokterPemeriksaAwal');
			$pw['TPAWAL_ANAMNESA'] = $this->input->post('ketAnamnesa');
			$insert = $this->pelayanan_irna_model->crudPemeriksaanAwal($idPw, $pw);
			if ($insert == TRUE) {
				$sukses = true;
			} else {
				$sukses = false;
			}
		} else {
			$valid = false;
			$sukses = false;
		}
		$response = array(
			'valid' => $valid,
			'sukses' => $sukses
		);
		echo json_encode($response);
	}

	public function loadDataInos() {
		$response = array(
			'valid' => false,
			'dataInos' => array(),
			'alasanBatalTindakan' => $this->alasanBatalTindakan(),
			'msg' => ''
		);
		if (!empty($_POST['idKunjungan'])) {
			$response['valid'] = true;
			$data_result = $this->global_pelayanan_model->loadDataInos($_POST['idKunjungan']);
			if ($data_result) {
				foreach ($data_result->result() as $row) {
					$response['dataInos'][] = array(
						'isInfeksi' => !empty($row->TINOS_IS_INFEKSI) ? ($row->TINOS_IS_INFEKSI) : '',
						'kodeAlasanInos' => !empty($row->REF_ALASAN_RALS_KODE) ? ($row->REF_ALASAN_RALS_KODE) : '',
						'tanggalInos' => !empty($row->TGL_JAM) ? ($row->TGL_JAM) : '',
						'namaRuangInos' => !empty($row->RUANG_INOS) ? ($row->RUANG_INOS) : '',
						'statusBatalInos' => !empty($row->TINOS_STATUS_BATAL) ? ($row->TINOS_STATUS_BATAL) : '',
						'namaAlasanInos' => !empty($row->RALS_NAMA) ? ($row->RALS_NAMA) : '',
						'ketBatalInos' => !empty($row->TINOS_KET_BATAL) ? ($row->TINOS_KET_BATAL) : '',
						'idInos' => !empty($row->TINOS_ID) ? ($row->TINOS_ID) : '',
						'jenisInfeksiInos' => !empty($row->RJINFEK_NAMA) ? ($row->RJINFEK_NAMA) : '',
						'statusPasienInos' => !empty($row->RSPI_NAMA) ? ($row->RSPI_NAMA) : '',
						'penyebabInfeksiInos' => !empty($row->RPI_NAMA) ? ($row->RPI_NAMA) : '',
						'userId' => !empty($row->USER_ID) ? ($row->USER_ID) : '',
						'statusInfeksi' => !empty($row->STATUS_INFEKSI) ? ($row->STATUS_INFEKSI) : '',
						'color' => !empty($row->COLOR) ? ($row->COLOR) : ''
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function insertInos() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		if (!empty($_POST['inos_aksi'])) {
			if (!empty($_POST['inos_no_reg'])) {
				if (!empty($_POST['inos_no_rm'])) {
					if (!empty($_POST['inos_kunj_id'])) {

						//part case insert
						if ($_POST['inos_aksi'] === 'simpan') {
							$response['valid'] = true;
							$jml_data = count($_POST['jenisInfeksi']);
							$no_reg = $_POST['inos_no_reg'];
							$no_rm = $_POST['inos_no_rm'];
							$id_kunj = $_POST['inos_kunj_id'];
							$kode_pelayanan = substr($no_reg, 0, 2);
							for ($i = 0; $i < $jml_data; $i++) {
								if ($response['valid'] === true) {

									//part case rawat inap
									if ($kode_pelayanan == $this->kode_mapping['irna'] && empty($_POST['kodeTransRuangInos'][$i])) {
										$response['valid'] = false;
										$response['msg'] = 'Data tidak valid, ruang rawat tidak ditemukan';
									}

									//part case insert
									if ($response['valid'] === true) {
										$tanggalInos = $_POST['tglInfeksi'][$i] . ' ' . $_POST['waktuInfeksi'][$i];
										$new_data = array(
											':pNoReg' => $no_reg,
											':pNoMr' => $no_rm,
											':pIsInfeksi' => '1',
											':pStatusBatal' => '0',
											':pUserUpdate' => $this->session->userdata('userid'),
											':pRefJnsInfKode' => $_POST['jenisInfeksi'][$i],
											':pRefStPasienInos' => $_POST['statusPasienInos'][$i],
											':pRefAlasanKode' => NULL,
											':pRefPenyebabInf' => $_POST['sebabInfeksi'][$i],
											':pTransRuangRwt' => $_POST['kodeTransRuangInos'][$i],
											':pTransKunjId' => $id_kunj,
											':pTglInos' => $tanggalInos,
											':retval' => ''
										);
										$kode = $this->pelayanan_irna_model->insertInos($new_data);
										if ($kode == '1') {
											$response['sukses'] = true;
											$response['msg'] = 'Data berhasil disimpan/diubah';
										} else {
											$response['sukses'] = false;
											$response['valid'] = false;
											$response['msg'] = 'Data gagal disimpan/diubah';
										}
										$this->log_activity('tambah infeksi nosokomial', $no_reg, $this->session->userdata('username'), 'trans mr infeksi nosokomial', 'transaksi', $_SERVER['REMOTE_ADDR'], $response['sukses']);
									}
								}
							}
						} else if ($_POST['inos_aksi'] === 'ubah') {
							if (!empty($_POST['inosID'])) {
								$response['valid'] = true;
								$jml_data = count($_POST['inosID']);
								for ($i = 0; $i < $jml_data; $i++) {
									$id = $_POST['inosID'][$i];
									$alasan = !empty($_POST['alasanBatal'][$i]) ? $_POST['alasanBatal'][$i] : NULL;
									if ($_POST['statusBatal'][$i] === '1') {
										if ($_POST['ketBatal'][$i] == '') {
											$keterangan = '-';
										} else {
											$keterangan = $_POST['ketBatal'][$i];
										}
									} else {
										$keterangan = NULL;
									}
									$arr = array(
										':pKode' => $id,
										':pStatusBatal' => $_POST['statusBatal'][$i],
										':pAlasan' => $alasan,
										':pKetBatal' => $keterangan,
										':pUserUpdate' => $this->session->userdata('userid'),
										':retval' => ''
									);
									$kode = $this->pelayanan_irna_model->updateInos($arr);
									if ($kode == '1') {
										$response['sukses'] = true;
										$response['msg'] = 'Data berhasil disimpan/diubah';
									} else {
										$response['sukses'] = false;
										$response['msg'] = 'Data gagal disimpan/diubah';
									}
									$this->log_activity('update infeksi nosokomial', $id, $this->session->userdata('username'), 'trans mr infeksi nosokomial', 'transaksi', $_SERVER['REMOTE_ADDR'], $response['sukses']);
								}
							} else {
								$response['valid'] = false;
							}
						}
					} else {
						$response['msg'] = 'Data tidak valid, kode kunjungan kosong';
					}
				} else {
					$response['msg'] = 'Data tidak valid, no. rekam medik kosong';
				}
			} else {
				$response['msg'] = 'Data tidak valid, no. registrasi kosong';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	function loadStatusPasienInos() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getStatusPasienInos();
		$html = '';
		foreach ($data->result() as $row) {
			$html .= '<option value="' . $row->RSPI_KODE . '">' . $row->RSPI_NAMA . '</option>';
		}
		return $html;
	}

	function loadJenisInfeksi() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getJenisInfeksi();
		$html = '';

		foreach ($data->result() as $row) {
			$html .= '<option value="' . $row->RJINFEK_KODE . '">' . $row->RJINFEK_NAMA . '</option>';
		}
		return $html;
	}

	function loadSebabInfeksi() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getSebabInfeksi();
		$html = '';
		foreach ($data->result() as $row) {
			$html .= '<option value="' . $row->RPI_KODE . '">' . str_replace("/", "", $row->RPI_NAMA) . '</option>';
		}
		return $html;
	}

	function loadDataGasMedis() {
		$response = array(
			'valid' => false,
			'dataGasMedisIRD' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$idKunjungan = $_POST['idKunjungan'];
			$dataGasMedis = $this->pelayanan_irna_model->getDataGasMedis($idKunjungan);
			$dataGasMedisIRD = array();
			foreach ($dataGasMedis->result() as $row) {
				$dataGasMedisIRD[] = array(
					'kodeAlasanBatal' => !empty($row->REF_ALASAN_RALS_KODE) ? ($row->REF_ALASAN_RALS_KODE) : '',
					'statusBatal' => !empty($row->TPPAS_STATUS_BATAL) ? ($row->TPPAS_STATUS_BATAL) : '',
					'alasanBatal' => !empty($row->RALS_NAMA) ? ($row->RALS_NAMA) : '',
					'ketBatal' => !empty($row->TPPAS_KET_BATAL) ? ($row->TPPAS_KET_BATAL) : '',
					'tanggalTindakan' => !empty($row->TGL_TINDAKAN) ? ($row->TGL_TINDAKAN) : '',
					'jamTindakan' => !empty($row->JAM_TINDAKAN) ? ($row->JAM_TINDAKAN) : '',
					'kodeAlasanBatal' => !empty($row->USER_ID) ? ($row->USER_ID) : '',
					'idPelayanan' => !empty($row->TPPAS_ID) ? ($row->TPPAS_ID) : '',
					'idGasMedis' => !empty($row->TMRGM_ID) ? ($row->TMRGM_ID) : '',
					'namaProduk' => !empty($row->MPRO_NAMA) ? ($row->MPRO_NAMA) : '',
					'qty' => !empty($row->TMRGM_QTY) ? ($row->TMRGM_QTY) : '',
					'harga' => !empty($row->TMRGM_HARGA) ? ($row->TMRGM_HARGA) : '',
					'namaRuang' => !empty($row->MINS_NAMA) ? ($row->MINS_NAMA) : '',
					'userId' => !empty($row->USER_ID) ? ($row->USER_ID) : '',
					'tanggalGasMedis' => !empty($row->TANGGAL_GAS_MEDIS) ? ($row->TANGGAL_GAS_MEDIS) : ''
				);
			}
			$response = array(
				'valid' => true,
				'dataGasMedisIRD' => $dataGasMedisIRD,
				'alasanBatalTindakan' => $this->alasanBatalTindakan(),
			);
		}
		echo json_encode($response);
	}

	public function insertGasMedis() {
		$valid = false;
		$sukses = false;
		if (!empty($_POST['aksiGasMedis'])) {
			if ($_POST['aksiGasMedis'] === 'simpan') {
				$valid = true;
				if (isset($_POST['tglAwalGas'])) {
					$jml_data = count($_POST['tglAwalGas']);
					$no_reg = $_POST['noRegGasMedis'];
					$no_rm = $_POST['noRMGasMedis'];
					$id_kunj = $_POST['kunjIdGasMedis'];
					$wna = $_POST['statusWargaGasMedis'];
					for ($i = 0; $i < $jml_data; $i++) {
						$tglAwal = dateInternational($_POST['tglAwalGas'][$i]) . ' ' . $_POST['waktuAwalGas'][$i];
						$tarif = $_POST['tarifGas'][$i];
						$tarifGas = str_replace(array('.', ','), '', $tarif);
						$newPly = array(
							':pNoReg' => $no_reg,
							':pNoMr' => $no_rm,
							':pQty' => $_POST['totalGas'][$i],
							':pTglPly' => $tglAwal,
							':pStatus' => '0',
							':pKunjId' => $id_kunj,
							':pProdukKode' => $_POST['jenisGas'][$i],
							':pUserId' => $this->session->userdata('userid'),
							':pAlasanKode' => NULL,
							':pInstalasiKode' => $_POST['poliGasMedis'][$i],
							':pTransRuangRawatId' => $_POST['kodeTransRuangGasMedis'][$i],
							':pIsCito' => '0',
							':pKetBatal' => '',
							':pWNA' => $wna,
							':pTarif' => $tarifGas,
							':retval' => ''
						);

						$kode = $this->pelayanan_irna_model->insert_tindakan($newPly);
						if (!empty($kode)) {
							$newTransGas = array(
								':pTipe' => 'input',
								':pNoReg' => $no_reg,
								':pNoMr' => $no_rm,
								':pProdukKode' => $_POST['jenisGas'][$i],
								':pQty' => $_POST['totalGas'][$i],
								':pTglAwal' => $tglAwal,
								':pTglAkhir' => NULL,
								':pInstalasiKode' => $_POST['poliGasMedis'][$i],
								':pTransRuangRawatId' => $_POST['kodeTransRuangGasMedis'][$i],
								':pKunjId' => $id_kunj,
								':pStatus' => '0',
								':pAlasanKode' => NULL,
								':pKodeGas' => '',
								':pKetBatal' => '',
								':pUserId' => $this->session->userdata('userid'),
								':pWna' => $wna,
								':pKelas' => $_POST['kodeKelasGasMedis'][$i],
								':pTarif' => $tarifGas,
								':pIdPelayanan' => $kode,
								':retval' => ''
							);

							$kode = $this->pelayanan_irna_model->insertDataGasMedis($newTransGas);
							if ($kode == '1') {
								$sukses = true;
							} else {
								$sukses = false;
							}
						}
						$this->log_activity('tambah tindakan gas medis', $no_reg, $this->session->userdata('username'), 'trans mr gas medis', 'transaksi', $_SERVER['REMOTE_ADDR'], $sukses);
					}
				}
			} else if ($_POST['aksiGasMedis'] === 'ubah') {
				$valid = true;
				if (!empty($_POST['gasID'])) {
					$valid = true;
					$jml_data = count($_POST['gasID']);
					for ($i = 0; $i < $jml_data; $i++) {
						$idPelayanan = $_POST['idPelayanan'][$i];
						$idGas = $_POST['gasID'][$i];
						$statusBatal = $_POST['statusBatalGas'][$i];
						$tglAwal = dateInternational($_POST['tglAwalGas'][$i]) . ' ' . $_POST['waktuAwalGas'][$i];
						$alasan = !empty($_POST['alasanBatalGas'][$i]) ? $_POST['alasanBatalGas'][$i] : NULL;
						$wna = $_POST['statusWargaGasMedis'];
						if ($_POST['statusBatalGas'][$i] == '1') {
							$ketBatalGas = $_POST['ketBatalGas'][$i];
						} else {
							$ketBatalGas = NULL;
						}
						$arr = array(
							':pKode' => $idPelayanan,
							':pTgl' => $tglAwal,
							':pStatusBatal' => $statusBatal,
							':pAlasan' => $alasan,
							':pKetBatal' => $ketBatalGas,
							':pUserUpdate' => $this->session->userdata('userid'),
							':retval' => ''
						);
						$kode = $this->pelayanan_irna_model->ubahTindakan($arr);
						if ($kode === '1') {
							$arr = array(
								':pTipe' => 'edit',
								':pNoReg' => '',
								':pNoMr' => '',
								':pProdukKode' => '',
								':pQty' => '',
								':pTglAwal' => NULL,
								':pTglAkhir' => NULL,
								':pInstalasiKode' => '',
								':pTransRuangRawatId' => '',
								':pKunjId' => NULL,
								':pStatus' => $statusBatal,
								':pAlasanKode' => $alasan,
								':pKetBatal' => $ketBatalGas,
								':pKodeGas' => $idGas,
								':pUserId' => $this->session->userdata('userid'),
								':pWna' => $wna,
								':pKelas' => $_POST['kelasGasMedis'],
								':pTarif' => '',
								':pIdPelayanan' => '',
								':retval' => ''
							);
							$kode = $this->pelayanan_irna_model->insertDataGasMedis($arr);
							if ($kode == '1') {
								$sukses = true;
							} else {
								$sukses = false;
							}
						} else {
							$sukses = false;
						}
						$this->log_activity('update gas medis', $idPelayanan, $this->session->userdata('username'), 'trans mr gas medis', 'transaksi', $_SERVER['REMOTE_ADDR'], $sukses);
					}
				}
			}
		}
		$response = array(
			'valid' => $valid,
			'sukses' => $sukses
		);
		echo json_encode($response);
	}

	function loadJenisGasMedis() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getGasMedis();
		$html = '<option value="">...</option>';

		foreach ($data->result() as $row) {
			$html .= '<option value="' . $row->MPRO_KODE . '">' . $row->MPRO_NAMA . '</option>';
		}
		return $html;
	}

	public function get_trans_stop_rawat() {
		$response = array(
			'data' => array(
				'rsm_medis' => array(),
				'reg_keluar' => array(),
			),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_kunjungan'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db_rsm_medis = $this->global_pelayanan_model->getKeadaanKeluarRsmMedis($post);
			if($db_rsm_medis){
				$response['data']['rsm_medis'] = $db_rsm_medis->result_array();
			}
			$db_reg_keluar = $this->pelayanan_irna_model->getTransStopRawat($post);
			if($db_reg_keluar){
				$response['data']['reg_keluar'] = $db_reg_keluar->result_array();
			}else{
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	function checkLastTanggalTindakan() {
		$response = array(
			'valid' => false,
			'tanggalTindakan' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$idKunjungan = $_POST['idKunjungan'];
			$data = $this->pelayanan_irna_model->checkLastTanggalTindakan($idKunjungan);
			if ($data != FALSE) {
				$row = $data->row();
				$tanggalTindakan = $row->LAST_TANGGAL;
				$response = array(
					'valid' => true,
					'tanggalTindakan' => $tanggalTindakan
				);
			}
		}
		echo json_encode($response);
	}

	function crudKelahiranKehamilan() {
		if (!empty($_POST['noKunjDM'])) {
			$valid = true;
			$idKelahiran = '';
			$idKehamilan = '';
			$aksi = 'insert';
			$tglMl = $_POST['tanggalMelahirkan'] . ' ' . $_POST['jamMelahirkan'];
			if (!empty($_POST['idKondisiKelahiran'])) {
				$idKelahiran = $_POST['idKondisiKelahiran'];
				$idKehamilan = $_POST['idDataKehamilan'];
				$aksi = 'update';
			}
			if (!empty($_POST['tanggalMelahirkanSebelum'])) {
				$tglMlSblm = $_POST['tanggalMelahirkanSebelum'] . ' ' . $_POST['jamMelahirkanSebelum'];
			} else {
				$tglMlSblm = NULL;
			}
			$data = array(
				':pType' => $aksi,
				':pTKLAHIR_ID' => $idKelahiran,
				':pTHML_ID' => $idKehamilan,
				':pTBAYI_ID' => $_POST['idStatusBayiIbu'],
				':pNoreg' => $_POST['noRegDM'],
				':pNoMr' => $_POST['noMrDM'],
				':pNoMrIbu' => $_POST['noMrDM'],
				':pNamaIbu' => $_POST['namaIbu'],
				':pNamaAyah' => $_POST['namaAyah'],
				':pTglLahir' => $tglMl,
				':pIsDokter' => $_POST['penolongPaserta'],
				':pLahirIsRs' => $_POST['tempatLahir'],
				':pMasaGestasi' => $_POST['masaGestasi'],
				':pIsTransfusi' => $_POST['transfusiDarah'],
				':pCcTransfusi' => $_POST['cc'],
				':pUserUpdate' => $this->session->userdata('userid'),
				':pKunjPasienId' => $_POST['noKunjDM'],
				':pRefKompMelahirkanKode' => $_POST['kompMelahirkan'],
				':pRefCaraMelahirkan' => $_POST['caraMelahirkan'],
				':pMstPgwKode' => $_POST['namaPenolongML'],
				':pHamilKe' => $_POST['kehamilan'],
				':pLahirKe' => $_POST['melahirkan'],
				':pAntenatal' => $_POST['pemeriksaanAntenatal'],
				':pTglLahirSblm' => $tglMlSblm,
				':pAborsi' => $_POST['aborsi'],
				':pAlasanAborsi' => $_POST['alasanAborsi'],
				':pJmlLahirHidup' => $_POST['lahirHidup'],
				':pIsGemeli' => $_POST['gemeli'],
				':pJmlBayi' => $_POST['jumlahBayi'],
				':pKeadaanLahir' => $_POST['keadaanLahirBayi'],
				':retval' => ''
			);
			$query = $this->pelayanan_irna_model->crudKelahiranKehamilan($data);
			if ($query == '1') {
				$sukses = true;
			} else {
				$sukses = false;
			}
		} else {
			$valid = false;
			$sukses = true;
		}
		$response = array(
			'valid' => $valid,
			'sukses' => $sukses
		);
		echo json_encode($response);
	}

	function setDataKondisiKelahiran() {
		if (isset($_POST['key'])) {
			$key = $_POST['key'];
			$data = $this->pelayanan_ird_model->getLoadSetDataKondisiKelahiran($key);
			$re_data = '';
			foreach ($data->result() as $row) {
				$re_data = array(
					'namaIbu' => !empty($row->MPAS_NAMA_IBU) ? ($row->MPAS_NAMA_IBU) : '',
					'namaAyah' => !empty($row->MPAS_NAMA_AYAH) ? ($row->MPAS_NAMA_AYAH) : '',
					'idKondisiKelahiran' => !empty($row->TKLAHIR_ID) ? ($row->TKLAHIR_ID) : 'null',
					'tanggalMelahirkan' => !empty($row->TGL_LAHIR) ? ($row->TGL_LAHIR) : '',
					'jamMelahirkan' => !empty($row->JAM_LAHIR) ? ($row->JAM_LAHIR) : '',
					'tempatMelahirkan' => !empty($row->TKLAHIR_IS_RS) ? ($row->TKLAHIR_IS_RS) : '',
					'penolongPeserta' => !empty($row->TKLAHIR_IS_DOKTER) ? ($row->TKLAHIR_IS_DOKTER) : '',
					'masaGestasi' => !empty($row->TKLAHIR_MGTS) ? ($row->TKLAHIR_MGTS) : '',
					'caraMelahirkan' => !empty($row->RF_CR_MLHRKN_RCMLHR_KD) ? ($row->RF_CR_MLHRKN_RCMLHR_KD) : '',
					'komplikasiMelahirkan' => !empty($row->RF_KMP_MLHRKN_RKMLHR_KD) ? ($row->RF_KMP_MLHRKN_RKMLHR_KD) : '',
					'statusTransfusi' => !empty($row->TKLAHIR_IS_TRANSFUSI) ? ($row->TKLAHIR_IS_TRANSFUSI) : '',
					'cc' => !empty($row->TKLAHIR_CC_TRANSFUSI) ? ($row->TKLAHIR_CC_TRANSFUSI) : '',
					'idKunjungan' => !empty($row->TRNS_KNJ_PSIEN_TKPS_ID) ? ($row->TRNS_KNJ_PSIEN_TKPS_ID) : '',
					'kodePegawai' => !empty($row->MST_PEGAWAI_MPG_KODE) ? ($row->MST_PEGAWAI_MPG_KODE) : '',
				);
			}
			echo json_encode($re_data);
		}
	}

	function setDataKehamilan() {
		if (isset($_POST['key'])) {
			$key = $_POST['key'];
			$data = $this->pelayanan_ird_model->getLoadSetDataKehamilan($key);
			$re_data = '';
			foreach ($data->result() as $row) {
				$re_data = array(
					'idKehamilan' => !empty($row->THML_ID) ? ($row->THML_ID) : '',
					'kehamilanKe' => !empty($row->THML_HAMIL_KE) ? ($row->THML_HAMIL_KE) : '',
					'melahirkanKe' => !empty($row->THML_LAHIR_KE) ? ($row->THML_LAHIR_KE) : '',
					'pemeriksaanAntenatal' => !empty($row->THML_ANTENATAL) ? ($row->THML_ANTENATAL) : '',
					'tanggalHamil' => !empty($row->TGL_HAMIL) ? ($row->TGL_HAMIL) : '',
					'jamHamil' => !empty($row->JAM_HAMIL) ? ($row->JAM_HAMIL) : '',
					'aborsi' => !empty($row->THML_ABORSI) ? ($row->THML_ABORSI) : '',
					'alasanAborsi' => !empty($row->THML_ALASAN_ABORSI) ? ($row->THML_ALASAN_ABORSI) : '',
					'jumlahLahirHidup' => !empty($row->THML_JML_LAHIR_HIDUP) ? ($row->THML_JML_LAHIR_HIDUP) : '',
					//set trans_mr_bayi
					'idStatusBayi' => !empty($row->TBAYI_ID) ? ($row->TBAYI_ID) : '',
					'isGemeli' => !empty($row->TBAYI_IS_GEMELI) ? ($row->TBAYI_IS_GEMELI) : '',
					'jumlahBayi' => !empty($row->TBAYI_JML_BAYI) ? ($row->TBAYI_JML_BAYI) : '',
					'keadaanLahir' => !empty($row->TRANS_KEAD_LAHIR_RKL_KODE) ? ($row->TRANS_KEAD_LAHIR_RKL_KODE) : '',
				);
			}
			echo json_encode($re_data);
		}
	}

	public function loadLabuDarah() {
		$response = array(
			'valid' => FALSE,
			'data' => array()
		);
		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$response['valid'] = TRUE;
			$data = $this->pelayanan_irna_model->getDataLabuDarah($post['kode_kunjungan']);
			if ($data) {
				foreach ($data->result() as $row) {
					$response['data'][] = array(
						'idLabuDarah' => !empty($row->TLABUDRH_ID) ? $row->TLABUDRH_ID : '',
						'namaProduk' => !empty($row->MPRO_NAMA) ? $row->MPRO_NAMA : '',
						'namaRuang' => !empty($row->MSR_NAMA) ? $row->MSR_NAMA : '',
						'namaKelas' => !empty($row->RKLS_NAMA) ? $row->RKLS_NAMA : '',
						'tanggalReg' => !empty($row->TGL_REQ) ? $row->TGL_REQ : '',
						'noLabuDarah' => !empty($row->TLABUDRH_NO) ? $row->TLABUDRH_NO : '',
						'rhesus' => !empty($row->TLABUDRH_RHESUS) ? $row->TLABUDRH_RHESUS : '',
						'rhesusKonf' => !empty($row->TLABUDRH_RHESUS_KONF) ? $row->TLABUDRH_RHESUS_KONF : '',
						'namaPegawai' => !empty($row->MPG_NAMA) ? $row->MPG_NAMA : '',
						'pengambil' => !empty($row->TLABUDRH_PENGAMBIL) ? $row->TLABUDRH_PENGAMBIL : '',
						'namaInstalasi' => !empty($row->MINS_NAMA) ? $row->MINS_NAMA : '',
						'namaGoldar' => !empty($row->RGD_NAMA) ? $row->RGD_NAMA : '',
						'namaGoldarKonf' => !empty($row->RGD_NAMA_KONF) ? $row->RGD_NAMA_KONF : '',
						'gelarDepan' => !empty($row->MPG_GELAR_DEPAN) ? $row->MPG_GELAR_DEPAN : '',
						'gelarBelakang' => !empty($row->MPG_GELAR_BELAKANG) ? $row->MPG_GELAR_BELAKANG : ''
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function loadDetailLabuDarah() {
		$response = array(
			'valid' => FALSE,
			'data' => array()
		);
		$post = $this->input->post();
		if (!empty($post['kode_labu'])) {
			$response['valid'] = TRUE;
			$data = $this->pelayanan_irna_model->getDetailLabuDarah($post['kode_labu']);
			if ($data) {
				foreach ($data->result() as $row) {
					$response['data'][] = array(
						'isRetur' => !empty($row->DTLABUDRH_IS_RETUR) ? $row->DTLABUDRH_IS_RETUR : '',
						'namaProduk' => !empty($row->MPRO_NAMA) ? $row->MPRO_NAMA : '',
						'noKantong' => !empty($row->DTLABUDRH_NO_KANTONG) ? $row->DTLABUDRH_NO_KANTONG : ''
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	/*
	 * fungsi load combo poliklinik Irna
	 */
	function loadPoliklinikIrna() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getPoliklinikIrna();
		$html = '';

		foreach ($data->result() as $row) {
			$html .= '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
		}
		return $html;
	}

	/**
	 * fungsi append list kunjungan pasien berdasarkan idKunj
	 */
	function appendListByIdKunj() {
		if (!empty($_POST['params'])) {
			$data = $this->pelayanan_irna_model->appendListByIdKunj($_POST['params']);
			$no = 1;
			foreach ($data->result() as $row) {
				echo '<tr id="' . $row->TKPAS_ID . '" noreg="' . $row->TKPAS_NOREG . '" class="pencarianlist" style="cursor: pointer;">';
				echo '<td>' . $no . '</td>';
				echo '<td>' . $row->TKPAS_NOREG . '</td>';
				echo '<td>' . $row->MPAS_NAMA . '</td>';
				echo '</tr>';
				$no++;
			}
		}
	}

	/*
	 * pencarian data pasien lewat popup
	 */

	function loadDataPasien() {
		if (!(empty($_POST['key1'])) || !(empty($_POST['key2'])) || !(empty($_POST['key3'])) || !(empty($_POST['key4'])) ||
				!(empty($_POST['key5'])) || !(empty($_POST['key6'])) || !(empty($_POST['key7']))) {

			$tglReg1 = !empty($_POST['key1']) ? dateInternational($_POST['key1']) : '';
			$tglReg2 = !empty($_POST['key2']) ? dateInternational($_POST['key2']) : '';
			$noreg = !empty($_POST['key3']) ? $_POST['key3'] : '';
			$norm = !empty($_POST['key4']) ? $_POST['key4'] : '';
			$nama = !empty($_POST['key5']) ? $_POST['key5'] : '';
			$pelayanan = !empty($_POST['key6']) ? $_POST['key6'] : '';
			$poli = !empty($_POST['key7']) ? $_POST['key7'] : '';

			$sql = "";

			if (!empty($tglReg1) && !empty($tglReg2)) {
				$sql .= " substr(TKPAS_TGL_REG,0,9) between '" . $tglReg1 . "' AND '" . $tglReg2 . "' ";
			}
			if (!empty($noreg)) {
				if (!empty($sql))
					$sql .= " AND";
				$sql .= " TKPAS_NOREG = " . $noreg . "";
			}
			if (!empty($norm)) {
				if (!empty($sql))
					$sql .= " AND";
				$sql .= " TKPAS_NOMR = " . $norm . "";
			}
			if (!empty($nama)) {
				if (!empty($sql))
					$sql .= " AND";
				$sql .= " lower(MPAS_NAMA) like lower('%" . $nama . "%') ";
			}
			if (!empty($pelayanan)) {
				if (!empty($sql))
					$sql .= " AND";
				$sql .= " REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $pelayanan . "'";
			}
			if (!empty($poli)) {
				if (!empty($sql))
					$sql .= " AND";
				$sql .= " MST_UNIT_INSTALASI_MINS_KODE = '" . $poli . "'";
			}

			$data = $this->db->query("SELECT 
					DISTINCT TKPAS_NOREG, TKPAS_ID,
					TO_CHAR(TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG,
					MPAS_NORM, MPAS_NAMA, MPAS_GENDER, MPAS_TGL_LHR, MPAS_ALAMAT,
					REF_JENIS_PELAYANAN_RJPLY_KODE, RJPLY_KODE, RJPLY_NAMA,
					MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA,
					SKP.REF_STATUS_KUNJ_KODE_PLY,RSPLY.RSKPAS_NAMA AS STAT_PLY
					SKP.REF_STATUS_KUNJ_KODE_BYR,RSBYR.RSKPAS_NAMA AS STAT_BYR
					FROM   TRANS_KUNJ_PASIEN KP
					LEFT JOIN MST_PASIEN P ON P.MPAS_NORM = KP.TKPAS_NOMR
					LEFT JOIN MST_UNIT_INSTALASI UI ON UI.MINS_KODE = KP.MST_UNIT_INSTALASI_MINS_KODE
					LEFT JOIN REF_JENIS_PELAYANAN JP ON JP.RJPLY_KODE = KP.REF_JENIS_PELAYANAN_RJPLY_KODE
					LEFT JOIN TRANS_STATUS_KUNJ_PASIEN SKP ON SKP.TSKPAS_NOREG = KP.TKPAS_NOREG
					LEFT JOIN REF_STATUS_KUNJ_PASIEN RSPLY ON RSPLY.RSKPAS_KODE = SKP.REF_STATUS_KUNJ_KODE_PLY
					LEFT JOIN REF_STATUS_KUNJ_PASIEN RSBYR ON RSBYR.RSKPAS_KODE = SKP.REF_STATUS_KUNJ_KODE_BYR
					WHERE " . $sql .
					"ORDER BY TKPAS_NOREG,MPAS_NORM,MPAS_NAMA,MINS_NAMA");

			$no = 1;
			foreach ($data->result() as $row) {
				echo '<tr id="' . $row->MPAS_NORM . '" pasId="' . $row->TKPAS_ID . '" class="dataPasien">';
				echo '<td>' . $no . '</td>';
				echo '<td>' . $row->TGL_REG . '</td>';
				echo '<td>' . $row->TKPAS_NOREG . '</td>';
				echo '<td>' . $row->MPAS_NORM . '</td>';
				echo '<td>' . $row->MPAS_NAMA . '</td>';
				echo '<td>' . $row->RJPLY_NAMA . '</td>';
				echo '<td>' . $row->MINS_NAMA . '</td>';
				echo '<td>' . $row->STAT_PLY . '</td>';
				echo '<td>' . $row->STAT_BYR . '</td>';
				echo '</tr>';
				$no++;
			}
		}
	}

	/*
	 * fungsi load combo alasan batal
	 */
	function loadAlasanBatal($val) {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getAlasanBatal();
		$html = '';
		$html .= '<option value="">...</option>';
		foreach ($data->result() as $row) {
			if ($val !== $row->RALS_KODE) {
				$html .= '<option value="' . $row->RALS_KODE . '">' . $row->RALS_NAMA . '</option>';
			} else {
				$html .= '<option value="' . $row->RALS_KODE . '" selected>' . $row->RALS_NAMA . '</option>';
			}
		}
		return $html;
	}

	/*
	 * load list nama tindakan 
	 */
	function cariNamaTindakan() {
		if (!empty($_GET['q'])) {
			$key = $_GET['q'];
			$query = $this->pelayanan_irna_model->getNamaTindakan($key);
			if ($query->num_rows() > 0) {
				foreach ($query->result() as $row) {
					$data[] = array("id" => $row->MPRO_KODE, "text" => $row->MPRO_NAMA);
				}
			} else {
				$data[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
			}
			echo json_encode($data);
		}
	}

	public function loadDataOperasi() {
		$response = array(
			'valid' => FALSE,
			'data' => array()
		);

		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$response['valid'] = TRUE;
			$data = $this->pelayanan_irna_model->getDataOperasi($post);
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

	public function saveTeamDokterOperasi() {
		$response = array(
			'valid' => false,
			'sukses' => false
		);
		if (!empty($_POST['idWoTeamDokterOperasi']) && !empty($_POST['aksiTeamDokterOperasi'])) {
			$aksi = $_POST['aksiTeamDokterOperasi'];
			$count = count($_POST['kodePerangkatTeamDokter']);
			$idWoOperasi = $_POST['idWoTeamDokterOperasi'];
			if ($aksi === 'simpan') {
				for ($i = 0; $i < $count; $i++) {
					$data[] = array(
						'TRANS_WO_OPERASI_TWOPR_ID' => $_POST['idWoTeamDokterOperasi'],
						'TPOPR_JNS_PERANGKAT' => '1', // 1 untuk perangkat dokter
						'REF_FRM_TIND_RFTIND_KODE' => $_POST['posisiTeamDokter'][$i],
						'MST_PEG_MPG_KODE' => $_POST['kodeTeamDokter'][$i],
						'TPOPR_STATUS_BATAL' => $_POST['statusBatalTeamDokter'][$i],
						'TPOPR_USERINSERT' => $this->session->userdata('userid')
					);
				}
				$data = $this->pelayanan_irna_model->insertTeamOperasi($data);
				if ($data == TRUE) {
					$sukses = true;
					$exsistDokterOperator = $this->pelayanan_irna_model->existDokterOperatorOP($idWoOperasi);
					if ($exsistDokterOperator == TRUE) {
						$updateWo = array(
							'TWOPR_ID' => $_POST['idWoTeamDokterOperasi'],
							'TWOPR_STATUS' => '2',
							'TWOPR_USERUPDATE' => $this->session->userdata('userid')
						);
						$update = $this->pelayanan_irna_model->updateStatusWo($updateWo);
					}
				}
			} else if ($aksi === 'ubah') {
				$count = count($_POST['kodePerangkatTeamDokter']);
				for ($i = 0; $i < $count; $i++) {
					if ($_POST['statusBatalTeamDokter'][$i] == '1') {
						$userBatal = $this->session->userdata('userid');
					} else {
						$userBatal = NULL;
					}
					$data[] = array(
						'TPOPR_ID' => $_POST['kodePerangkatTeamDokter'][$i],
						'TPOPR_STATUS_BATAL' => $_POST['statusBatalTeamDokter'][$i],
						'TPOPR_USERUPDATE' => $this->session->userdata('userid'),
						'TPOPR_USERBATAL' => $userBatal
					);
				}
				$data = $this->pelayanan_irna_model->updateTeamOperasi($data);
				if ($data == TRUE) {
					$sukses = true;
				}
			}
			$response = array(
				'valid' => true,
				'sukses' => $sukses
			);
		}
		echo json_encode($response);
	}

	//fungsi load dokter operasi
	public function loadDokterOperasi() {
		$response = array(
			'valid' => false,
			'dokterOperasi' => NULL
		);
		$dokterOperasi = array();
		if (!empty($_POST['kodePosisiDokter'])) {
			$kodePosisiDokter = $_POST['kodePosisiDokter'];
			$kodePoliklinik = $_POST['kodePoliklinik'];
			$data = $this->pelayanan_irj_model->getNamaPelaksana($kodePosisiDokter, $kodePoliklinik);
			foreach ($data->result() as $row) {
				$dokterOperasi[] = array(
					'kodePegawai' => !empty($row->MPG_KODE) ? ($row->MPG_KODE) : '',
					'gelarDepan' => !empty($row->MPG_GELAR_DEPAN) ? ($row->MPG_GELAR_DEPAN) : '',
					'namaPegawai' => !empty($row->MPG_NAMA) ? ($row->MPG_NAMA) : '',
					'gelarBelakang' => !empty($row->MPG_GELAR_BELAKANG) ? ($row->MPG_GELAR_BELAKANG) : '',
				);
			}
			$response = array(
				'valid' => true,
				'dokterOperasi' => $dokterOperasi
			);
		}
		echo json_encode($response);
	}

	//fungsi save team dokter operasi
	public function saveTeamPerawatOperasi() {
		$response = array(
			'valid' => false,
			'sukses' => false
		);
		if (!empty($_POST['idWoTeamPerawatOperasi']) && !empty($_POST['aksiTeamPerawatOperasi'])) {
			$aksi = $_POST['aksiTeamPerawatOperasi'];
			$count = count($_POST['kodePerangkatTeamPerawat']);
			if ($aksi === 'simpan') {
				for ($i = 0; $i < $count; $i++) {
					$data[] = array(
						'TRANS_WO_OPERASI_TWOPR_ID' => $_POST['idWoTeamPerawatOperasi'],
						'TPOPR_JNS_PERANGKAT' => '2', // 1 untuk perangkat perawat
						'REF_FRM_TIND_RFTIND_KODE' => $_POST['posisiTeamPerawat'][$i],
						'MST_PEG_MPG_KODE' => $_POST['kodeTeamPerawat'][$i],
						'TPOPR_STATUS_BATAL' => $_POST['statusBatalTeamPerawat'][$i],
						'TPOPR_USERINSERT' => $this->session->userdata('userid')
					);
				}
				$data = $this->pelayanan_irna_model->insertTeamOperasi($data);
				if ($data == TRUE) {
					$sukses = true;
				}
			} else if ($aksi === 'ubah') {
				$count = count($_POST['kodePerangkatTeamPerawat']);
				for ($i = 0; $i < $count; $i++) {
					if ($_POST['statusBatalTeamPerawat'][$i] == '1') {
						$userBatal = $this->session->userdata('userid');
					} else {
						$userBatal = NULL;
					}
					$data[] = array(
						'TPOPR_ID' => $_POST['kodePerangkatTeamPerawat'][$i],
						'TPOPR_STATUS_BATAL' => $_POST['statusBatalTeamPerawat'][$i],
						'TPOPR_USERUPDATE' => $this->session->userdata('userid'),
						'TPOPR_USERBATAL' => $userBatal
					);
				}
				$data = $this->pelayanan_irna_model->updateTeamOperasi($data);
				if ($data == TRUE) {
					$sukses = true;
				}
			}
			$response = array(
				'valid' => true,
				'sukses' => $sukses
			);
		}
		echo json_encode($response);
	}

	/*
	 * load semua data order operasi by no reg 
	 */
	function loadDataOrderOperasi() {
		if (!empty($_POST['key'])) {
			$idWo = $_POST['key'];
			$idPelayanan = $_POST['idPelayanan'];
			$data = $this->pelayanan_irna_model->getDataOrderOperasi($idWo);
			$no = 1;
			$html = '';
			$arr = '';
			foreach ($data->result() as $row) {
				if ($no == 1) {
					if ($row->TWOPR_STATUS === '2' || $row->TWOPR_STATUS === '3') {
						$statusOp = '1';
					} else {
						$statusOp = '0';
					}
					$arr = array(
						'tanggalOrderOperasi' => !empty($row->TGL_DAFTAR) ? $row->TGL_DAFTAR : '',
						'jamOrderOperasi' => !empty($row->JAM_DAFTAR) ? $row->JAM_DAFTAR : '',
						'tanggalRencanaOperasi' => !empty($row->TGL_RENCANA) ? $row->TGL_RENCANA : '',
						'jamRencanaOperasi' => !empty($row->JAM_RENCANA) ? $row->JAM_RENCANA : '',
						'namaDiag' => $row->TJOPR_DIAGNOSA,
						'icd9Kode' => !empty($row->MST_ICD9CM_ICD9CM_KODE) ? $row->MST_ICD9CM_ICD9CM_KODE : '',
						'icd9Nama' => !empty($row->ICD9CM_KETERANGAN) ? $row->ICD9CM_KETERANGAN : '',
						'kodeRuang' => !empty($row->MST_RUANG_MSR_KODE) ? $row->MST_RUANG_MSR_KODE : '',
						'kodeKamar' => !empty($row->MST_KAMAR_RAWAT_MKRWT_KODE) ? $row->MST_KAMAR_RAWAT_MKRWT_KODE : '',
						'kodeKelasWoOP' => !empty($row->REF_KELAS_RKLS_KODE) ? $row->REF_KELAS_RKLS_KODE : '',
						'gaLaOP' => !empty($row->TWOPR_STATUS_ANESTESI) ? $row->TWOPR_STATUS_ANESTESI : '',
						'statusOp' => $statusOp,
						'kodeWo' => !empty($row->TWOPR_ID) ? $row->TWOPR_ID : '',
						'kodeJadwalOp' => !empty($row->TJOPR_ID) ? $row->TJOPR_ID : '',
						'statusVerifikasi' => !empty($row->TWOPR_IS_VERIF) ? $row->TWOPR_IS_VERIF : '',
						'dataOrder' => ''
					);
				}
				if ($row->TWOPR_STATUS == '2') {
					$statusSelesai = 'Belum';
					$statusJadwal = '<input class="statusJadwal" type="checkbox" checked disabled>';
				} else if ($row->TWOPR_STATUS == '3') {
					$statusSelesai = 'Selesai';
					$statusJadwal = '<input class="statusJadwal" type="checkbox" checked disabled>';
				} else {
					$statusSelesai = 'Belum';
					$statusJadwal = '<input class="statusJadwal" type="checkbox" disabled>';
				}


				if ($row->TTOPR_STATUS_BATAL == '1') {
					$color = '#cc0000';
					$inputHidden = '';
					if ($row->TTOPR_IS_CITO == '1') {
						$statusCito = 'Ya';
					} else {
						$statusCito = 'Tidak';
					}
					$statusBatal = 'Ya';
					$alasanBatal = $row->RALS_NAMA;
					if ($row->TTOPR_KET_BATAL == '') {
						$keteranganBatal = '-';
					} else {
						$keteranganBatal = $row->TTOPR_KET_BATAL;
					}
				} else {
					$color = '#000000';
					$inputHidden = '<input type="hidden" name="idOrderTindakanOp[]" id=inputIdOrderTindakanOp  value="' . $row->TTOPR_ID . '"/>';
					if ($row->TTOPR_IS_CITO == '1') {
						$statusCito = '<input type="checkbox" id="inputStatusCitoOP' . $row->TTOPR_ID . '" name="statusCitoOp[' . $row->TTOPR_ID . ']" checked disabled>';
					} else {
						$statusCito = '<input type="checkbox" id="inputStatusCitoOP' . $row->TTOPR_ID . '" name="statusCitoOp[' . $row->TTOPR_ID . ']"  disabled>';
					}
					$statusBatal = '<select class="input-mini statusBatalOrder" name="statusBatalOrder[' . $row->TTOPR_ID . ']" id="statusBatalOrder' . $row->TTOPR_ID . '" disabled><option value="0" selected>Tidak</option><option value="1">Ya</option></select>';
					$dropAlasanBatal = $this->loadAlasanBatal($row->REF_ALASAN_RALS_KODE);
					$alasanBatal = '<select class="input-medium alasanOrder" id="alasanOrderId' . $row->TTOPR_ID . '" name="alasanBatalOrder[]" disabled>' . $dropAlasanBatal . '</select>';
					$keteranganBatal = '<input style="height:20px;"  type="text" class="input-medium" name="ketBatalOrder[]" id="ketBatalOrder' . $row->TTOPR_ID . '" value="' . $row->TTOPR_KET_BATAL . '" readonly>';
				}


				$html .= '<tr id="' . $row->TTOPR_ID . '" class="listOrderOperasi"  style="color:' . $color . '" >';
				$html .= '<td class="nomor">' . $no . $inputHidden . '</td>';
				$html .= '<td class="nomor">' . $row->MPRO_NAMA . '</td>';
				$html .= '<td class="nomor">' . $statusJadwal . '</td>';
				$html .= '<td class="nomor">' . $statusSelesai . '</td>';
				$html .= '<td class="nomor">' . $statusCito . '</td>';
				$html .= '<td class="nomor">' . $statusBatal . '</td>';
				$html .= '<td class="nomor">' . $alasanBatal . '</td>';
				$html .= '<td class="nomor">' . $keteranganBatal . '</td>';
				$html .= '<td class="nomor">' . $row->USERID . '</td>';
				$html .= '<td></td>';
				$html .= '</tr>';
				$no++;
			}
			$arr['dataOrder'] = $html;
			echo json_encode($arr);
		}
	}

	/*
	 * fungsi view all diagnosa ICD9
	 */
	function pencarianIcd9() {
		if (!empty($_GET['key'])) {
			$key = $_GET['key'];
			$this->db->like('lower(ICD9CM_KETERANGAN)', strtolower($key));
			$this->db->or_like('lower(ICD9CM_KODE)', strtolower($key));
			$query = $this->db->get('MST_ICD9CM');
			if ($query->num_rows() > 0) {
				foreach ($query->result() as $row) {
					$data[] = array("id" => $row->ICD9CM_KODE, "text" => $row->ICD9CM_KETERANGAN);
				}
			} else {
				$data[] = array("id" => 0, "text" => 'tidak ada data yang cocok');
			}
			echo json_encode($data);
		}
	}

	/*
	 * load list nama tindakan operasi 
	 */
	function cariNamaTindakanOp() {
		if (!empty($_GET['key'])) {
			$key = $_GET['key'];
			$query = $this->pelayanan_irna_model->getNamaTindakanOp($key);
			if ($query->num_rows() > 0) {
				foreach ($query->result() as $row) {
					$data[] = array(
						'id' => $row->MPRO_KODE,
						'text' => $row->MPRO_NAMA,
						'kodeEstimasi' => !empty($row->MOTOPR_KODE) ? ($row->MOTOPR_KODE) : '',
						'namaEstimasi' => !empty($row->MOTOPR_NAMA) ? ($row->MOTOPR_NAMA) : '',
						'ketEstimasi' => !empty($row->MOTOPR_KETERANGAN) ? ($row->MOTOPR_KETERANGAN) : '',
						'waktuEstimasi' => !empty($row->MOTOPR_ESTIMASI_WAKTU) ? ($row->MOTOPR_ESTIMASI_WAKTU) : ''
					);
				}
			} else {
				$data[] = array("id" => 0, "text" => 'tidak ada data yang cocok',
					'kodeEstimasi' => '',
					'namaEstimasi' => '',
					'ketEstimasi' => '',
					'waktuEstimasi' => ''
				);
			}
			echo json_encode($data);
		}
	}

	/*
	 * fungsi load combo ruang operasi di bawah instalasi IBS (IBS = 0401)
	 */
	function loadRuangOperasi() {
		$ci = & get_instance();
		$ci->load->model('pelayanan/pelayanan_irna_model');
		$data = $ci->pelayanan_irna_model->getAllRuangOp();
		$html = '<option value="">...</option>';
		foreach ($data->result() as $row) {
			$html .= '<option value="' . $row->MSR_KODE . '" unitInst="' . $row->MST_UNIT_INSTALASI_MINS_KODE . '">' . $row->MSR_NAMA . '</option>';
		}
		echo $html;
	}

	/*
	 * fungsi load combo kamar operasi di bawah ruang tertentu
	 */
	function loadKamarOperasi() {
		if (!empty($_POST['key'])) {
			$key = $_POST['key'];
			$ci = & get_instance();
			$ci->load->model('pelayanan/pelayanan_irna_model');
			$data = $ci->pelayanan_irna_model->getKamarOp($key);
			$html = '';
			foreach ($data->result() as $row) {
				$html .= '<option value="' . $row->MKRWT_KODE . '|' . $row->REF_KELAS_RLKS_KODE . '">' . $row->MKRWT_NAMA . '</option>';
			}
			echo $html;
		}
	}

	/**
	 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
	 * @global global_pelayanan
	 * @internal load data order operasi
	 * @since 7/10/2014
	 * @return type
	 */
	public function loadDataOrderWoOperasi() {
		$response = array(
			'valid' => false,
			'dataWoJadwal' => array(),
			'dataOrderTindakan' => array(),
			'checkInActive' => false,
			'dataKepala' => array(),
			'msg' => ''
		);
		if (!empty($_POST['idWoOperasi'])) {
			$response['valid'] = true;
			$param = array(
				'idWoOperasi' => !empty($_POST['idWoOperasi']) ? ($_POST['idWoOperasi']) : '',
				'kodeRuang' => isset($_POST['kodeRuang']) ? ($_POST['kodeRuang']) : ''
			);

			//part data work order
			$dataWo = $this->pelayanan_irna_model->loadDataOrderJadwalOperasi($param);
			if ($dataWo) {
				$response['dataWoJadwal'] = array(
					'noregAsal' => !empty($dataWo->TWOPR_NOREG) ? ( $dataWo->TWOPR_NOREG) : '',
					'normAsal' => !empty($dataWo->TWOPR_NOMR) ? ( $dataWo->TWOPR_NOMR) : '',
					'idKunjunganAsal' => !empty($dataWo->TRANS_KUNJ_PASIEN_TKPAS_ID) ? ( $dataWo->TRANS_KUNJ_PASIEN_TKPAS_ID) : '',
					'idRuangRawatAsal' => !empty($dataWo->TRANS_RUANG_RAWAT_TRRWT_ID) ? ( $dataWo->TRANS_RUANG_RAWAT_TRRWT_ID) : '',
					'kodeRuangAsal' => !empty($dataWo->KODE_RUANG_ASAL) ? ( $dataWo->KODE_RUANG_ASAL) : '',
					'idWo' => !empty($dataWo->TWOPR_ID) ? ( $dataWo->TWOPR_ID) : '',
					'idJadwal' => !empty($dataWo->TJOPR_ID) ? ( $dataWo->TJOPR_ID) : '',
					'tanggalDaftar' => !empty($dataWo->TANGGAL_DAFTAR) ? ( $dataWo->TANGGAL_DAFTAR) : '',
					'jamDaftar' => !empty($dataWo->JAM_DAFTAR) ? ( $dataWo->JAM_DAFTAR) : '',
					'tanggalRencana' => !empty($dataWo->TANGGAL_RENCANA) ? ( $dataWo->TANGGAL_RENCANA) : '',
					'jamRencana' => !empty($dataWo->JAM_RENCANA) ? ( $dataWo->JAM_RENCANA) : '',
					'namaDiagnosa' => !empty($dataWo->TJOPR_DIAGNOSA) ? ( $dataWo->TJOPR_DIAGNOSA) : '',
					'kodeIcd9' => !empty($dataWo->MST_ICD9CM_ICD9CM_KODE) ? ( $dataWo->MST_ICD9CM_ICD9CM_KODE) : '',
					'keteranganIcd9' => !empty($dataWo->ICD9CM_KETERANGAN) ? ( $dataWo->ICD9CM_KETERANGAN) : '',
					'gala' => !empty($dataWo->TWOPR_STATUS_ANESTESI) ? ( $dataWo->TWOPR_STATUS_ANESTESI) : '',
					'kodeRuangOperasi' => !empty($dataWo->KODE_RUANG_OPERASI) ? ( $dataWo->KODE_RUANG_OPERASI) : '',
					'kodeKamarOperasi' => !empty($dataWo->MST_KAMAR_RAWAT_MKRWT_KODE) ? ( $dataWo->MST_KAMAR_RAWAT_MKRWT_KODE) : '',
					'kodeKelasOperasi' => !empty($dataWo->REF_KELAS_RKLS_KODE) ? ( $dataWo->REF_KELAS_RKLS_KODE) : '',
					'idRegKeluar' => !empty($dataWo->TREGKEL_ID) ? ( $dataWo->TREGKEL_ID) : '',
					'idStopRawat' => !empty($dataWo->TSHRWT_ID) ? ( $dataWo->TSHRWT_ID) : '',
					'isVerifOperator' => $dataWo->TWOPR_IS_SETUJU_DKT_OPR,
					'isVerifAnestesi' => $dataWo->TWOPR_IS_SETUJU_DKT_ANES,
					'isVerifKepalaRuang' => $dataWo->TWOPR_IS_SETUJU_DKT_KEPRU,
					'kodeVerifOperator' => !empty($dataWo->MST_MPG_PEG_MPG_KD_OPR) ? ( $dataWo->MST_MPG_PEG_MPG_KD_OPR) : '',
					'kodeVerifAnestesi' => !empty($dataWo->MST_MPG_PEG_MPG_KD_ANES) ? ( $dataWo->MST_MPG_PEG_MPG_KD_ANES) : '',
					'kodeVerifKepalaRuang' => !empty($dataWo->MST_MPG_PEG_MPG_KD_KEPRU) ? ( $dataWo->MST_MPG_PEG_MPG_KD_KEPRU) : '',
					'userVerif' => !empty($dataWo->MST_USER_MU_ID) ? ( $dataWo->MST_USER_MU_ID) : '',
					'kodeStatusOperasi' => $dataWo->TWOPR_STATUS
				);

				//part data kepala ruang
				$param['kodeRuang'] = $dataWo->KODE_RUANG_ASAL;
				$dataResultKepala = $this->global_pelayanan_model->loadKepalaRuangWithConfiguration($param);
				if ($dataResultKepala) {
					foreach ($dataResultKepala->result() as $row) {
						$response['dataKepala'][] = array(
							'kodePegawai' => !empty($row->MPG_KODE) ? ($row->MPG_KODE) : '',
							'namaPegawai' => !empty($row->MPG_NAMA) ? ($row->MPG_NAMA) : ''
						);
					}
				}

				//part data pembayaran
				if (($dataWo->REF_STATUS_KUNJ_KODE_BYR == '10') || ($dataWo->REF_STATUS_KUNJ_KODE_RGN == '12') || ($dataWo->REF_STATUS_KUNJ_KODE_PIUT == '14')) {
					$response['checkInActive'] = true;
				}

				//part data work order tindakan 
				$dataOrder = $this->pelayanan_irna_model->dataOrderTindakanWo($param['idWoOperasi']);
				if ($dataOrder) {
					foreach ($dataOrder->result() as $row) {
						$response['dataOrderTindakan'][] = array(
							'idPerangkatOperasi' => !empty($row->TPOPR_ID) ? ( $row->TPOPR_ID) : '',
							'idTindakanOperasi' => !empty($row->TTOPR_ID) ? ( $row->TTOPR_ID) : '',
							'namaTindakanOperasi' => !empty($row->TTOPR_TINDAKAN_OPERASI) ? ( $row->TTOPR_TINDAKAN_OPERASI) : '',
							'kodeProduk' => !empty($row->MST_PRODUK_MPRO_KODE) ? ( $row->MST_PRODUK_MPRO_KODE) : '',
							'namaProduk' => !empty($row->MPRO_NAMA) ? ( $row->MPRO_NAMA) : '',
							'statusCito' => !empty($row->TTOPR_IS_CITO) ? ( $row->TTOPR_IS_CITO) : '0',
							'kodePegawai' => !empty($row->MST_PEG_MPG_KODE) ? ( $row->MST_PEG_MPG_KODE) : '',
							'statusBatal' => !empty($row->TTOPR_STATUS_BATAL) ? ( $row->TTOPR_STATUS_BATAL) : '0',
							'kodeAlasanBatal' => !empty($row->REF_ALASAN_RALS_KODE) ? ( $row->REF_ALASAN_RALS_KODE) : '',
							'keteranganaBatal' => !empty($row->TTOPR_KET_BATAL) ? ( $row->TTOPR_KET_BATAL) : '',
							'gelarDepan' => !empty($row->MPG_GELAR_DEPAN) ? ($row->MPG_GELAR_DEPAN) : '',
							'gelarBelakang' => !empty($row->MPG_GELAR_BELAKANG) ? ($row->MPG_GELAR_BELAKANG) : '',
							'namaPegawai' => !empty($row->MPG_NAMA) ? ($row->MPG_NAMA) : '',
							'namaAlasanBatal' => !empty($row->RALS_NAMA) ? ($row->RALS_NAMA) : '',
							'userId' => !empty($row->USER_ID) ? ( $row->USER_ID) : '',
							'idEstimasi' => !empty($row->MST_ORDER_OPR_MOTOPR_KODE) ? ( $row->MST_ORDER_OPR_MOTOPR_KODE) : '',
							'waktuEstimasi' => !empty($row->TTOPR_ESTIMASI_WAKTU) ? ( $row->TTOPR_ESTIMASI_WAKTU) : ''
						);
					}
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	function getNamaTindakanBySubPoli() {

		if (!empty($_POST['subpoli'])) {
			$dataTindakan = $this->pelayanan_irna_model->getNamaTindakanBySubPoli($_POST['subpoli']);
			echo $dataTindakan;
		} else {
			echo '';
		}
	}

	/**
	 * crud wo rujukan
	 */
	function crudWoRujukan() {
		$response = array(
			'valid' => false,
			'exsist' => false,
			'sukses' => false,
			'idWoPoli' => NULL
		);
		if ((!empty($_POST['noregWoRujukan'])) && (!empty($_POST['normWoRujukan'])) &&
				(!empty($_POST['idKunjunganWoRujukan'])) && (!empty($_POST['poliklinikWoRujukan'])) && (!empty($_POST['idTransWoRujukan']))) {
			$response['valid'] = true;
			$tanggalRujukan = $_POST['tanggalWoRujukan'] . ' ' . $_POST['jamWoRujukan'];
			if (empty($_POST['idWoRujukan'])) {
				if ($this->pelayanan_irna_model->checkValidationWoRujukan($_POST['noregWoRujukan'], $_POST['detailSubPelayananWoRujukan'], substr($tanggalRujukan, 0, 10)) == FALSE) {
					$response['exsist'] = true;
				}
			}
			if ($response['exsist'] == false) {
				$dataWoRujukan = array(
					'TWPOLI_ID' => $_POST['idWoRujukan'],
					'TRANS_KUNJ_PASIEN_TKPAS_ID' => $_POST['idKunjunganWoRujukan'],
					'TWPOLI_NOREG' => $_POST['noregWoRujukan'],
					'TWPOLI_NOMR' => $_POST['normWoRujukan'],
					'MST_UNIT_INS_MNS_KD_AWL' => $_POST['poliklinikWoRujukan'],
					'TRN_RUANG_RWT_TRRWT_ID' => $_POST['idTransWoRujukan'],
					'MST_UNIT_INST_MINS_KODE' => $_POST['detailSubPelayananWoRujukan'],
					'TWPOLI_TGL_WO' => $_POST['tanggalWoRujukan'] . ' ' . $_POST['jamWoRujukan'],
					'TWPOLI_IS_VERIF' => '3',
					'TWPOLI_ISBATAL' => $_POST['statusBatalWoRujukan'],
					'REF_ALASAN_RALS_KODE' => $_POST['alasanBatalWoRujukan'],
					'TWPOLI_KET_BATAL' => $_POST['ketBatalWoRujukan'],
					'TWPOLI_USERUPDATE' => $this->session->userdata('userid'),
					'TWPOLI_USERINSERT' => $this->session->userdata('userid'),
					'TWPOLI_USERBATAL' => $this->session->userdata('userid')
				);
				$data = $this->pelayanan_irna_model->crudWoRujukan($dataWoRujukan);
				if ($data['sukses'] == TRUE) {
					$response['sukses'] = true;
					$response['idWoPoli'] = $data['nextval'];
				}
			}
		}
		echo json_encode($response);
	}

	/**
	 * fungsi crud/get wo
	 */
	public function aksiWo() {
		$aksi = $_POST['wo_aksi'];
		if ($aksi == 'insert') {
			$this->form_validation->set_rules('wo_no_reg', 'No Reg', 'required');
			$this->form_validation->set_rules('wo_no_rm', 'No RM', 'required');
			$this->form_validation->set_rules('wo_id_kunj', 'Id Kunjuangan', 'required');
			$this->form_validation->set_rules('wo_instalasi_penunjang_tujuan', 'Tujuan', 'required');
			$this->form_validation->set_rules('wo_waktu_tindakan', 'Tanggal', 'required');
			$this->form_validation->set_rules('wo_dokter_pengirim', 'Dokter', 'required');
			$this->form_validation->set_rules('wo_id_ruang_rawat', 'Id Ruang', 'required');
			$this->form_validation->set_rules('wo_poli_asal', 'Poli asal', 'required');
			if ($this->form_validation->run() == TRUE) {
				$new_detail_trans = array();
				/** perulangan tab yang ada* */
				$jumlah_input_tindakan = count($_POST['wo_nama_tindakan']);
				$total_harga = 0;
				for ($i = 0; $i < $jumlah_input_tindakan; $i++) {
					$kode_tab = $_POST['wo_tab'][$i];
					$jumlah_tindakan_per_tab = count($_POST['wo_nama_tindakan'][$kode_tab]);
					/** perulangan input tindakan* */
					for ($j = 0; $j < $jumlah_tindakan_per_tab; $j++) {
						$produk_tindakan = $_POST['wo_nama_tindakan'][$kode_tab][$j];
						$cito = $_POST['wo_status_cito'][$kode_tab][$j];
						$harga = $_POST['wo_harga'][$kode_tab][$j];
						$total_harga += intval($harga);
						$qty = $_POST['wo_qty'][$kode_tab][$j];
						$new_detail = array(
							'MST_PRODUK_MPRO_KODE' => $produk_tindakan,
							'TDWPEN_ISCITO' => $cito,
							'TDWPEN_SAMPLEID' => NULL,
							'TDWPEN_QTY' => $qty,
							'TDWPEN_HARGA' => $harga,
							'TDWPEN_IS_WO' => '1',
							'TDWPEN_IS_VERIF' => '3',
							'TDWPEN_LASTUPDATE' => dateInternational(date('d-m-Y')),
							'TDWPEN_USERUPDATE' => $this->session->userdata('userid'),
							'REF_GRUP_TIND_PEN_RGTPEN_KODE' => $kode_tab
						);
						array_push($new_detail_trans, $new_detail);
					}
					/** end perulangan input tindakan* */
				}
				$tanggal = $this->input->post('wo_waktu_tindakan');
				$new_data_trans = array(
					'TRANS_KUNJ_PASIEN_TKPAS_ID' => $this->input->post('wo_id_kunj'),
					'TWPEN_NOREG' => $this->input->post('wo_no_reg'),
					'TWPEN_NOMR' => $this->input->post('wo_no_rm'),
					'MST_UNIT_INSTALASI_MINS_KD_AWL' => $this->input->post('wo_poli_asal'),
					'TRANS_RUANG_RAWAT_TRRWT_ID' => $this->input->post('wo_id_ruang_rawat'),
					'MST_UNIT_INSTALASI_MINS_KODE' => $this->input->post('wo_instalasi_penunjang_tujuan'),
					'TWPEN_NOREG_TUJUAN' => NULL,
					'TWPEN_HARGA' => $total_harga, /** jumlah total harga* */
					'TWPEN_ISBATAL' => '0',
					'REF_ALASAN_RALS_KODE' => NULL,
					'TWPEN_KET_BATAL' => NULL,
					'TWPEN_LASTUPDATE' => dateInternational(date('d-m-Y')),
					'TWPEN_USERUPDATE' => $this->session->userdata('userid'),
					'MST_PEG_MPG_KODE' => $this->input->post('wo_dokter_pengirim')
				);
				/** end perulangan tab yang ada* */
				if ($this->pelayanan_irna_model->insertWoPenunjang($new_data_trans, $new_detail_trans, $tanggal) == TRUE) {
					echo '1';
				} else {
					echo '0';
				}
			} else {
				echo '2';
			}
		} else if ($aksi == 'get') {
			if (!empty($_POST['idKunjungan'])) {
				$data = $this->pelayanan_irna_model->getDataWoAllByNoReg($_POST['idKunjungan']);
				if ($data != NULL) {
					echo json_encode($data);
				} else {
					echo '';
				}
			} else {
				echo '2';
			}
		}
	}

	/**
	 * fungsi get tab wo penujang
	 */
	public function getTabWoPenunjangByInstalasiPenunjangTujuan() {
		if (!empty($_POST['kode_instalasi'])) {
			$data = $this->pelayanan_irna_model->getTabWoPenunjangByInstalasiPenunjangTujuan($_POST['kode_instalasi']);
			if ($data != NULL) {
				echo json_encode($data);
			} else {
				echo '';
			}
		} else {
			echo '2';
		}
	}

	/**
	 * get list tindakan
	 */
	public function getListTindakanByProdukGrupTindPenunjang() {
		if (!empty($_POST['produk'])) {
			$data = $this->pelayanan_irna_model->getListTindakanByProdukGrupTindPenunjang($_POST['produk']);
			if ($data != NULL) {
				echo json_encode($data);
			} else {
				echo '';
			}
		} else {
			echo '2';
		}
	}

	/**
	 * tab wo
	 */
	public function cek() {
		$data = $this->pelayanan_irna_model->getDataWoAllByNoReg('020801201300000001001');
		//echo "<pre>";
		print_r($data);
	}

	/**
	 * fungsi load idd pemeriksaan awal
	 */
	public function loadIcdPemeriksaanAwal() {
		if (!empty($_POST['key'])) {
			$params = $_POST['key'];
			$re_data = '';
			$data = $this->pelayanan_irna_model->loadIcdPemeriksaanAwal($params);

			foreach ($data->result() as $row) {
				$re_data = array(
					'jenisDiagnosa' => $row->REF_JENIS_DIAGNOSA_RJDIAG_KODE,
					'kodeDiagnosa' => $row->MICD10_KODE,
					'namaDiagnosa' => $row->MICD10_PENYAKIT,
				);
			}
			echo json_encode($re_data);
		}
	}

	/**
	 * fungsi load data penanggung jawab
	 */
	function loadDataPenanggungJawab() {
		if (!empty($_POST['key'])) {
			$params = $_POST['key'];
			$data = $this->pelayanan_irna_model->loadDataPenanggungJawab($params);
			$re_data = '';
			foreach ($data->result() as $row) {
				$re_data = array(
					'idPicIrna' => $row->TPIR_ID,
					'idKunjungan' => $row->TRANS_KUNJ_PASIEN_TKPAS_ID,
					'namaPw' => $row->MPAS_NAMA_SUTRI,
					'hubunganPw' => $row->REF_HUBUNGAN_KELUARGA_RHK_KODE,
					'alamatPw' => $row->TPIR_ALAMAT,
					'rtPw' => $row->TPIR_RT,
					'rwPw' => $row->TPIR_RW,
					'propinsiPw' => $row->REF_PROPINSI_RPR_KODE,
					'kabupatenPw' => $row->REF_KOTAKAB_RKO_KODE,
					'kecamatanPw' => $row->REF_KECAMATAN_RKC_KODE,
					'kelurahanPw' => $row->REF_KELURAHAN_RKL_KODE,
					'noTelpPw' => $row->TPIR_TELP,
				);
			}
			echo json_encode($re_data);
		}
	}

	function cekPasienIsMutasi($tkpasId = '') {
		$this->db->from("trans_ruang_rawat");
		$this->db->where("trans_kunj_pasien_tkpas_id", $tkpasId);
		$this->db->order_by("trrwt_id", "DESC");
		$qry = $this->db->get();

		if ($qry->num_rows() > 0) {
			$ruangAsal = $qry->row()->TRANS_RRWT_ASAL;
			$batalMutasi = $qry->row()->TRRWT_ISBATAL;

			if ($ruangAsal == NULL) { // BELUM PERNAH DIMUTASI
				return '0';
			} else { // PASIEN PERNAH DIMUTASI
				// JIKA BATAL MUTASI -> SAMA DG BELUM PERNAH DIMUTASI
				if ($batalMutasi == '1') {
					return '0';
				} else {
					return '1';
				}
			}
		}
	}

	/**
	 * fungsi load data ruang rawat
	 */
	function loadDataRuangRawat() {
		if (!empty($_POST['key'])) {
			$params = $_POST['key'];
			$data = $this->pelayanan_irna_model->loadDataRuangRawat($params);
			$re_data = '';
			foreach ($data->result() as $row) {
				$re_data = array(
					'idTransRwt' => $row->TRRWT_ID,
					'idRuang' => $row->MST_RUANG_MSR_KODE,
					'idMsf' => $row->MST_SMF_MSMF_KODE,
					'idPegawai' => $row->MST_PEGAWAI_MPG_KODE,
					'subPelayanan' => $row->MST_UNIT_INSTALASI_MINS_KODE,
					'idKamarRwt' => $row->MST_KMR_RWT_MKRWT_KODE,
					'idBedRwat' => $row->MST_BED_RWT_MBRWT_KODE,
					'noMrGabung' => $row->TRRWT_NOMR_GABUNG,
					'isTitip' => $row->TRRWT_ISTITIP,
					'kelasTitip' => $row->REF_KLS_RLKS_KODE_TITIP,
					'kodeKelas' => $row->REF_KELAS_RKLS_KODE,
					'tkpasId' => $row->TRANS_KUNJ_PASIEN_TKPAS_ID,
					'isMutasi' => $this->cekPasienIsMutasi($row->TRANS_KUNJ_PASIEN_TKPAS_ID)
				);
			}
			echo json_encode($re_data);
		}
	}

	/**
	 * fungsi load data kelahiran bayi
	 */
	function loadDataKelahiranBayi() {
		$response = array(
			'valid' => true,
			'dataKL' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$response['valid'] = true;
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
		}
		echo json_encode($response);
	}

	/**
	 * fungsi load penolong peserta
	 */
	function loadPenolongPersalinan() {
		$idGroup = $_POST['idGroup'];
		if ($idGroup === '1') {
			$tipePegawai = '01';
		} else {
			$tipePegawai = 'B1';
		}
		$data = $this->pelayanan_irna_model->loadPenolongPersalinan($tipePegawai);
		echo '<option value="" >...</option>';
		foreach ($data->result() as $row) {
			echo '<option value="' . $row->MPG_KODE . '" selected >' . $row->MPG_NAMA . ' ' . $row->MPG_GELAR_BELAKANG . '</option>';
		}
	}

	/**
	 * fungsi data kelahiran bayi----------------------------------------------------------------------------------------------------------------
	 */
	function crudDataKelahiran() {
		if (!empty($_POST['idKunjDL'])) {
			$valid = true;
			if (!empty($_POST['idKelahiran'])) {
				$type = 'update';
				$idKelahiran = $_POST['idKelahiran'];
			} else {
				$type = 'create';
				$idKelahiran = NULL;
			}


			$query = array(
				':pType' => $type,
				':pTMRBL_ID' => $idKelahiran,
				':pNoMrBayi' => $_POST['noMrDL'],
				':pNoRegBayi' => $_POST['noregDL'],
				':pKeadaanBayi' => $_POST['keadaanKel'],
				':pGender' => $_POST['genderDL'],
				':pApgar' => '',
				':pBb' => $_POST['beratKelahiranDL'],
				':pPj' => $_POST['panjangKelahiranDL'],
				':pLk' => $_POST['lingkarKepalaDL'],
				':pAnakKe' => $_POST['kelahiranKeDL'],
				':pStatusInfeksi' => $_POST['infeksiDL'],
				':pStatusTuna' => $_POST['ketunaanLahirDL'],
				':pUserUpdate' => $this->session->userdata('userid'),
				':pKunjPasId' => $_POST['idKunjDL'],
				':pTransMrBayiId' => '',
				':pIcd10Kd' => $_POST['icdDL'],
				':pPnybabInfKode' => $_POST['penyebabInfeksiDL'],
				':pRefSebabTuna' => $_POST['penyababKetunaanDL'],
				':pRefJnsTuna' => $_POST['jenisKetunaanDL'],
				':pRefSbbMenggal' => $_POST['sebabMeninggalDL'],
				':pRefKmtanParinatal' => $_POST['kematianPerinatalDL'],
				':pNoSurat' => $_POST['suratLahirDL'],
				':retval' => ''
			);
			$data = $this->pelayanan_irna_model->crudDataKelahiran($query);
			if ($data == '1') {
				$sukses = true;
			} else {
				$sukses = false;
			}
		} else {
			$valid = false;
			$sukses = false;
		}
		$response = array(
			'valid' => $valid,
			'sukses' => $sukses
		);
		echo json_encode($response);
	}

	/**
	 * fungsi load dokter by poliklinik (map_dokter_unit_instalasi)
	 */
	function getDokterBySubPoliklinik() {
		if (!empty($_POST['subPoliklinik'])) {
			$subPoliklinik = $_POST['subPoliklinik'];
			$data = $this->pelayanan_irna_model->showDropDownSmfByPoli($subPoliklinik);
			echo '<option value="">...</option>';
			foreach ($data->result() as $row) {
				echo '<option value="' . $row->MPG_KODE . '" selected > ' . $row->MPG_NAMA . ' ' . $row->MPG_GELAR_BELAKANG . ',' . $row->MPG_GELAR_DEPAN . '</option>';
			}
		}
	}

	/**
	 * fungsi set cara masuk
	 */
	public function setCaraMasuk() {
		if ((!empty($_POST['prosMasuk'])) && (!empty($_POST['jenisPly']))) {
			$idProsedurMasuk = $_POST['prosMasuk'];
			$idPelayanan = $_POST['jenisPly'];
			$data = $this->pelayanan_irna_model->setCaraMasuk($idProsedurMasuk, $idPelayanan);
			echo '<option value="">...</option>';
			foreach ($data->result() as $row) {
				echo '<option value="' . $row->RCM_KODE . '">' . $row->RCM_NAMA . '</option>';
			}
		} else {
			echo '0';
		}
	}

	/**
	 * fungsi cek map kedatangan pasien
	 */
	public function cekMapKedatanganPasien() {
		if (!empty($_POST['caraBayar'])) {
			$idPelayanan = $_POST['idPelayanan'];
			$idCaraBayar = $_POST['caraBayar'];
			$idProsedurMasuk = $_POST['prosedurMasuk'];
			$idCaraMasuk = $_POST['caraMasuk'];
			$data = $this->pelayanan_irna_model->cekMapKedatanganPasien($idPelayanan, $idCaraBayar, $idProsedurMasuk, $idCaraMasuk);
			if ($data === null) {
				$reData = '0';
			} else {
				$reData = '1';
			}
			echo $reData;
		}
	}

	/**
	 * fungsi load riwayat pasien
	 */
	public function loadRiwayatPasien() {
		$response = array(
			'valid' => false,
			'dataRiwayat' => NULL
		);
		if (!empty($_POST['norm'])) {
			$response['valid'] = true;
			$data = $this->pelayanan_irna_model->loadRiwayatPasien($_POST['norm']);
			if ($data != FALSE) {
				foreach ($data->result() as $row) {
					$dataRiwayat[] = array(
						'idKunjungan' => !empty($row->TKPAS_ID) ? ( $row->TKPAS_ID) : '',
						'noreg' => !empty($row->TKPAS_NOREG) ? ( $row->TKPAS_NOREG) : '',
						'norm' => !empty($row->TKPAS_NOMR) ? ( $row->TKPAS_NOMR) : '',
						'tanggalRegistrasi' => !empty($row->TGL_REG) ? ( $row->TGL_REG) : '',
						'namaPasien' => !empty($row->MPAS_NAMA) ? ( $row->MPAS_NAMA) : '',
						'namaPelayanan' => !empty($row->RJPLY_NAMA) ? ( $row->RJPLY_NAMA) : '',
						'namaSubPelayanan' => !empty($row->SUB_PELAYANAN) ? ( $row->SUB_PELAYANAN) : '',
						'tanggalKeluar' => !empty($row->TGL_KELUAR) ? ( $row->TGL_KELUAR) : '',
						'statusKunjungan' => !empty($row->RSKPAS_NAMA) ? ( $row->RSKPAS_NAMA) : '',
						'namaDiagnosa' => !empty($row->RJDIAG_NAMA) ? ( $row->RJDIAG_NAMA) : '',
						'namaRuang' => !empty($row->MSR_NAMA) ? ( $row->MSR_NAMA) : '',
						'kodeDiagnosa' => !empty($row->RJDIAG_KODE) ? ( $row->RJDIAG_KODE) : '',
					);
				}
				$response['dataRiwayat'] = $dataRiwayat;
			}
		}
		echo json_encode($response);
	}

	/**
	 * fungsi load data melahirkan & kelahiran riwayat pasien
	 */
	public function loadDataMelahirkanRP() {
		if (!empty($_POST['idKunjungan'])) {
			$idKunjungan = $_POST['idKunjungan'];
			$no = 1;
			$html = '';
			$data = $this->pelayanan_irna_model->loadDataMelahirkanRP($idKunjungan);
			$appendStatusBayi = $this->pelayanan_ird_model->getPasienBayi($idKunjungan);
			//part data kelahiran & kehamilan
			foreach ($data->result() as $row) {
				$re_data = array(
					'tanggalMelahirkan' => $row->TGL_LAHIR,
					'jamMelahirkan' => $row->JAM_LAHIR,
					'tempatMelahirkan' => $row->TKLAHIR_IS_RS,
					'penolongPeserta' => $row->TKLAHIR_IS_DOKTER,
					'penolongPersalinan' => $row->MPG_NAMA,
					'gelarDepan' => $row->MPG_GELAR_DEPAN,
					'gelarBelakang' => $row->MPG_GELAR_BELAKANG,
					'masaGestasi' => $row->TKLAHIR_MGTS,
					'caraMelahirkan' => $row->RCMLAHIR_NAMA,
					'komplikasiMelahirkan' => $row->RKMLAHIR_NAMA,
					'statusTransfusi' => $row->TKLAHIR_IS_TRANSFUSI,
					'cc' => $row->TKLAHIR_CC_TRANSFUSI,
					'kehamilanKe' => $row->THML_HAMIL_KE,
					'melahirkanKe' => $row->THML_LAHIR_KE,
					'pemeriksaanAntenatal' => $row->THML_ANTENATAL,
					'tanggalMelahirkanSebelum' => $row->TGL_HAMIL,
					'jamMelahirkanSebelum' => $row->JAM_HAMIL,
					'isGemeli' => $row->TBAYI_IS_GEMELI,
					'jumlahBayi' => $row->TBAYI_JML_BAYI,
					'keadaanLahir' => $row->RKL_NAMA,
					'aborsi' => $row->THML_ABORSI,
					'alasanAborsi' => $row->THML_ALASAN_ABORSI,
					'jumlahHidup' => $row->THML_JML_LAHIR_HIDUP,
				);
			}
			//part data anak 
			foreach ($appendStatusBayi->result() as $row) {
				if (($row->MPAS_GENDER === 'L') OR ( $row->MPAS_GENDER === 'l')) {
					$gender = 'Laki-Laki';
				} else if (($row->MPAS_GENDER === 'P') OR ( $row->MPAS_GENDER === 'p')) {
					$gender = 'Perempuan';
				}
				$html .= '<tr style="cursor: pointer;">';
				$html .= '<td class="noRP">' . $no . '</td>';
				$html .= '<td class="normRP">' . $row->MPAS_NORM . '</td>';
				$html .= '<td class="namaPasienRP">' . $row->MPAS_NAMA . '</td>';
				$html .= '<td class="jenisKelaminRP">' . $gender . '</td>';
				$html .= '</tr>';
				$no++;
			}
			$response = array(
				'kelahiran' => $re_data,
				'bayi' => $html
			);

			echo json_encode($response);
		}
	}

	/**
	 * fungsi get ruang rawat and kelas backdate
	 */
	public function backdateTanggalTindakan() {
		$response = array(
			'valid' => false,
			'msg' => '',
		);
		if (!empty($_POST['idKunjungan']) && !empty($_POST['tglTindakan'])) {
			$data_result = $this->pelayanan_irna_model->backdateTanggalTindakan($_POST['tglTindakan'], $_POST['idKunjungan']);
			if ($data_result) {
				$response['valid'] = true;
				foreach ($data_result->result() as $row) {
					$response['idTransRuang'] = !empty($row->TRRWT_ID) ? ($row->TRRWT_ID) : '';
					$response['kodeRuang'] = !empty($row->MST_RUANG_MSR_KODE) ? ($row->MST_RUANG_MSR_KODE) : '';
					$response['namaRuang'] = !empty($row->MSR_NAMA) ? ($row->MSR_NAMA) : '';
					$response['kodeKelas'] = !empty($row->KODE_KELAS) ? ($row->KODE_KELAS) : '';
					$response['kodeInstalasi'] = !empty($row->MST_UNIT_INSTALASI_MINS_KODE) ? ($row->MST_UNIT_INSTALASI_MINS_KODE) : '';
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan, silahkan refresh halaman';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function getStatusManualProduk() {
		$kode = $this->input->post('kode');
		$res = $this->pelayanan_irna_model->get_by('MST_PRODUK', "MPRO_KODE = '$kode'", true);
		if (!empty($res) && $res->MPRO_INPUT_MANUAL == '1') {
			echo json_encode(array('state' => true));
		} else {
			echo json_encode(array('state' => false));
		}
	}

	function loadDataPribadiIbu() {
		$response = array(
			'settingGeneral' => getStatusSettingGeneral('input_mr_bayi'),
			'kunjungan' => array(),
			'cara_bayar' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['idKunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$kunjungan = $this->pelayanan_irna_model->loadDataPribadiIbu($post['idKunjungan']);
			if ($kunjungan) {
				$response['kunjungan'] = $kunjungan->result_array();
			}
			$cara_bayar = $this->pelayanan_ird_model->loadTransCaraBayar(array('kode_kunjungan' => $post['idKunjungan']));
			if ($cara_bayar) {
				$response['cara_bayar'] = $cara_bayar->result_array();
			}
		}

		echo json_encode($response);
	}

	public function validationRegBayi() {
		$response = array(
			'exsist' => FALSE,
			'isGemeli' => '',
			'jumlahGemeli' => '',
			'normBayi' => '',
			'namaBayi' => '',
			'rowBayi' => '',
			'msg' => '',
		);
		$post = $this->input->post();
		if(empty($post['namaBayi']) || empty($post['tanggalLahirBayi']) ||
			empty($post['normIbu']) || empty($post['idKunjunganIbu'])
		){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db_gemeli = $this->pelayanan_irna_model->checkGemeli($post['idKunjunganIbu']);
			if($db_gemeli){
				$response['isGemeli'] = $db_gemeli->TBAYI_IS_GEMELI;
				$response['jumlahGemeli'] = $db_gemeli->TBAYI_JML_BAYI;
			}
			$db_reg = $this->pelayanan_irna_model->validationRegBayi($post['namaBayi'], $post['tanggalLahirBayi'], $post['normIbu']);
			if($db_reg){
				$response['exsist'] = TRUE;
				$response['normBayi'] = $db_reg->TKPAS_NOMR;
				$response['namaBayi'] = $db_reg->MPAS_NAMA;
			}
			$db_jml = $this->pelayanan_irna_model->countBayiIbu($post['idKunjunganIbu']);
			if ($db_jml) {
				$response['rowBayi'] = $db_jml->ROW_BAYI;
			}
		}
		echo json_encode($response);
	}
	
	public function loadKamarOrderOP() {
		$post = $this->input->post();

		$datakamar = array();
		if (!empty($post['idRuangOP'])) {
			$data = $this->pelayanan_jadwal_operasi_model->getAllKamarOperasi($post);
			foreach ($data->result() as $row) {
				$datakamar[] = array(
					'kodeKamar' => $row->MKRWT_KODE,
					'namaKamar' => $row->MKRWT_NAMA
				);
			}
		}
		echo json_encode($datakamar);
	}

	public function loadAllPelayanan() {
		$response = array(
			'valid' => false,
			'data_kunjungan' => array(),
			'global_kode_pelayanan' => $this->kode_mapping,
			'data_inacbg' => array(),
			'msg' => array(
				'mesin' => ''
			)
		);

		$post = $this->input->post();
		if (!empty($post['idKunjungan'])) {
			$response['valid'] = true;
//			$db_kunjungan = $this->global_pelayanan_model->load_general_data_kunjungan_pasien(array('kode_kunjungan' => $post['idKunjungan'], 'kode_unit_pacu' => getKonstantaString('kode_poliklinik_pacu')));
			$db_kunjungan = $this->pelayanan_irj_model->load_data_item_kunjungan(array('kode_kunjungan' => $post['idKunjungan'], 'kode_unit_pacu' => getKonstantaString('kode_poliklinik_pacu')));
			if ($db_kunjungan) {
				$db_kunjungan = $db_kunjungan->row();
				$response['data_kunjungan'][] = array(
					'KODE_KUNJUNGAN' => !empty($db_kunjungan->KODE_KUNJUNGAN) ? ($db_kunjungan->KODE_KUNJUNGAN) : '',
					'KODE_KUNJUNGAN_UTAMA' => !empty($db_kunjungan->KODE_KUNJUNGAN_UTAMA) ? ($db_kunjungan->KODE_KUNJUNGAN_UTAMA) : '',
					'TANGGAL_REGISTRASI' => !empty($db_kunjungan->TANGGAL_REGISTRASI) ? ($db_kunjungan->TANGGAL_REGISTRASI) : '',
					'TANGGAL_REGISTRASI_UTAMA' => !empty($db_kunjungan->TANGGAL_REGISTRASI_UTAMA) ? ($db_kunjungan->TANGGAL_REGISTRASI_UTAMA) : '',
					'NOREG' => !empty($db_kunjungan->NOREG) ? ($db_kunjungan->NOREG) : '',
					'NOREG_UTAMA' => !empty($db_kunjungan->NOREG_UTAMA) ? ($db_kunjungan->NOREG_UTAMA) : '',
					'NORM' => !empty($db_kunjungan->NORM) ? ($db_kunjungan->NORM) : '',
					'KODE_DOKTER_KUNJUNGAN' => !empty($db_kunjungan->KODE_DOKTER_KUNJUNGAN) ? ($db_kunjungan->KODE_DOKTER_KUNJUNGAN) : '',
					'NAMA_DOKTER_KUNJUNGAN' => !empty($db_kunjungan->NAMA_DOKTER_KUNJUNGAN) ? ($db_kunjungan->NAMA_DOKTER_KUNJUNGAN) : '',
					'IS_DEFAULT_DPJP_KUNJUNGAN' => $db_kunjungan->IS_DEFAULT_DPJP_KUNJUNGAN,
					'KODE_DOKTER_KUNJUNGAN_UTAMA' => !empty($db_kunjungan->KODE_DOKTER_KUNJUNGAN_UTAMA) ? ($db_kunjungan->KODE_DOKTER_KUNJUNGAN_UTAMA) : '',
					'IS_MELAHIRKAN' => $db_kunjungan->IS_MELAHIRKAN,
					'IS_MELAHIRKAN_UTAMA' => $db_kunjungan->IS_MELAHIRKAN_UTAMA,
					'KODE_SMF' => !empty($db_kunjungan->KODE_SMF) ? ($db_kunjungan->KODE_SMF) : '',
					'KODE_SMF_UTAMA' => !empty($db_kunjungan->KODE_SMF_UTAMA) ? ($db_kunjungan->KODE_SMF_UTAMA) : '',
					'NAMA_SMF' => !empty($db_kunjungan->NAMA_SMF) ? ($db_kunjungan->NAMA_SMF) : '',
					'NAMA_SMF_UTAMA' => !empty($db_kunjungan->NAMA_SMF_UTAMA) ? ($db_kunjungan->NAMA_SMF_UTAMA) : '',
					'IS_PELAYANAN_IRJ' => $db_kunjungan->IS_PELAYANAN_IRJ,
					'KODE_MIN_MAX_BACKDATE' => $db_kunjungan->KODE_MIN_MAX_BACKDATE,
					'TGL_MIN_BACKDATE' => !empty($db_kunjungan->TGL_MIN_BACKDATE) ? ($db_kunjungan->TGL_MIN_BACKDATE) : '',
					'TGL_MAX_BACKDATE' => !empty($db_kunjungan->TGL_MAX_BACKDATE) ? ($db_kunjungan->TGL_MAX_BACKDATE) : '',
					'NAMA_PASIEN' => !empty($db_kunjungan->NAMA_PASIEN) ? ($db_kunjungan->NAMA_PASIEN) : '',
					'NAMA_SUTRI' => !empty($db_kunjungan->NAMA_SUTRI) ? ($db_kunjungan->NAMA_SUTRI) : '',
					'UMUR_PERKIRAAN' => !empty($db_kunjungan->UMUR_PERKIRAAN) ? ($db_kunjungan->UMUR_PERKIRAAN) : '',
					'UMUR_BULAN' => !empty($db_kunjungan->UMUR_BULAN) ? ($db_kunjungan->UMUR_BULAN) : '',
					'UMUR_DETAIL' => !empty($db_kunjungan->UMUR_DETAIL) ? ($db_kunjungan->UMUR_DETAIL) : '',
					'GENDER' => !empty($db_kunjungan->GENDER) ? ($db_kunjungan->GENDER) : '',
					'JENIS_KELAMIN' => !empty($db_kunjungan->JENIS_KELAMIN) ? ($db_kunjungan->JENIS_KELAMIN) : '',
					'NO_TELP' => !empty($db_kunjungan->NO_TELP) ? ($db_kunjungan->NO_TELP) : '',
					'KODE_STATUS_WNI' => $db_kunjungan->KODE_STATUS_WNI,
					'ALAMAT' => !empty($db_kunjungan->ALAMAT) ? ($db_kunjungan->ALAMAT) : '',
					'RT' => !empty($db_kunjungan->RT) ? ($db_kunjungan->RT) : '',
					'RW' => !empty($db_kunjungan->RW) ? ($db_kunjungan->RW) : '',
					'KODE_POS' => !empty($db_kunjungan->KODE_POS) ? ($db_kunjungan->KODE_POS) : '',
					'NAMA_IBU' => !empty($db_kunjungan->NAMA_IBU) ? ($db_kunjungan->NAMA_IBU) : '',
					'NAMA_AYAH' => !empty($db_kunjungan->NAMA_AYAH) ? ($db_kunjungan->NAMA_AYAH) : '',
					'TANGGAL_LAHIR' => !empty($db_kunjungan->TANGGAL_LAHIR) ? ($db_kunjungan->TANGGAL_LAHIR) : '',
					'KODE_GOLDAR' => !empty($db_kunjungan->KODE_GOLDAR) ? ($db_kunjungan->KODE_GOLDAR) : '',
					'NAMA_GOLDAR' => !empty($db_kunjungan->NAMA_GOLDAR) ? ($db_kunjungan->NAMA_GOLDAR) : '',
					'KODE_CARA_BAYAR' => !empty($db_kunjungan->KODE_CARA_BAYAR) ? ($db_kunjungan->KODE_CARA_BAYAR) : '',
					'NAMA_CARA_BAYAR' => !empty($db_kunjungan->NAMA_CARA_BAYAR) ? ($db_kunjungan->NAMA_CARA_BAYAR) : '',
					'NO_SEP' => !empty($db_kunjungan->LABEL_NO_SEP) ? ($db_kunjungan->LABEL_NO_SEP) : '',
					'IS_JKN' => $db_kunjungan->IS_JKN,
					'KODE_CATATAN_KHUSUS' => !empty($db_kunjungan->KODE_CATATAN_KHUSUS) ? ($db_kunjungan->KODE_CATATAN_KHUSUS) : '',
					'ALERGI' => !empty($db_kunjungan->ALERGI) ? ($db_kunjungan->ALERGI) : '',
					'ALERGI_OBAT' => !empty($db_kunjungan->ALERGI_OBAT) ? ($db_kunjungan->ALERGI_OBAT) : '',
					'CATATAN_KHUSUS' => !empty($db_kunjungan->CATATAN_KHUSUS) ? ($db_kunjungan->CATATAN_KHUSUS) : '',
					'KODE_RUANG_RAWAT' => !empty($db_kunjungan->KODE_RUANG_RAWAT) ? ($db_kunjungan->KODE_RUANG_RAWAT) : '',
					'KODE_RUANG' => !empty($db_kunjungan->KODE_RUANG) ? ($db_kunjungan->KODE_RUANG) : '',
					'NAMA_RUANG' => !empty($db_kunjungan->NAMA_RUANG) ? ($db_kunjungan->NAMA_RUANG) : '',
					'KODE_KAMAR' => !empty($db_kunjungan->KODE_KAMAR) ? ($db_kunjungan->KODE_KAMAR) : '',
					'NAMA_KAMAR' => !empty($db_kunjungan->NAMA_KAMAR) ? ($db_kunjungan->NAMA_KAMAR) : '',
					'KODE_BED' => !empty($db_kunjungan->KODE_BED) ? ($db_kunjungan->KODE_BED) : '',
					'NO_BED' => !empty($db_kunjungan->NO_BED) ? ($db_kunjungan->NO_BED) : '',
					'IS_TITIP' => $db_kunjungan->IS_TITIP,
					'KODE_KELAS' => !empty($db_kunjungan->KODE_KELAS) ? ($db_kunjungan->KODE_KELAS) : '',
					'NAMA_KELAS' => !empty($db_kunjungan->NAMA_KELAS) ? ($db_kunjungan->NAMA_KELAS) : '',
					'KODE_KELAS_TITIP' => !empty($db_kunjungan->KODE_KELAS_TITIP) ? ($db_kunjungan->KODE_KELAS_TITIP) : '',
					'NAMA_KELAS_TITIP' => !empty($db_kunjungan->NAMA_KELAS_TITIP) ? ($db_kunjungan->NAMA_KELAS_TITIP) : '',
					'KODE_MAP_KELAS' => !empty($db_kunjungan->KODE_MAP_KELAS) ? ($db_kunjungan->KODE_MAP_KELAS) : '',
					'NAMA_MAP_KELAS' => !empty($db_kunjungan->NAMA_MAP_KELAS) ? ($db_kunjungan->NAMA_MAP_KELAS) : '',
					'KODE_MAP_UNIT_INSTALASI' => !empty($db_kunjungan->KODE_MAP_UNIT_INSTALASI) ? ($db_kunjungan->KODE_MAP_UNIT_INSTALASI) : '',
					'NAMA_MAP_UNIT_INSTALASI' => !empty($db_kunjungan->NAMA_MAP_UNIT_INSTALASI) ? ($db_kunjungan->NAMA_MAP_UNIT_INSTALASI) : '',
					'KODE_MAP_BACKDATE_PLY' => $db_kunjungan->KODE_MAP_BACKDATE_PLY,
					'KODE_MAP_STATUS_BAYAR' => !empty($db_kunjungan->KODE_MAP_STATUS_BAYAR) ? ($db_kunjungan->KODE_MAP_STATUS_BAYAR) : '',
					'KODE_MAP_TANGGAL_BAYAR' => !empty($db_kunjungan->KODE_MAP_TANGGAL_BAYAR) ? ($db_kunjungan->KODE_MAP_TANGGAL_BAYAR) : '',
					'KODE_MAP_KUNJ_BAYAR' => !empty($db_kunjungan->KODE_MAP_KUNJ_BAYAR) ? ($db_kunjungan->KODE_MAP_KUNJ_BAYAR) : '',
					'KODE_STATUS_STOP_HR' => !empty($db_kunjungan->KODE_STATUS_STOP_HR) ? ($db_kunjungan->KODE_STATUS_STOP_HR) : '',
					'TANGGAL_STOP_RAWAT' => !empty($db_kunjungan->TANGGAL_STOP_RAWAT) ? ($db_kunjungan->TANGGAL_STOP_RAWAT) : '',
					'KODE_TRANS_REG_KELUAR' => !empty($db_kunjungan->KODE_TRANS_REG_KELUAR) ? ($db_kunjungan->KODE_TRANS_REG_KELUAR) : '',
					'TANGGAL_REG_KELUAR' => !empty($db_kunjungan->TANGGAL_REG_KELUAR) ? ($db_kunjungan->TANGGAL_REG_KELUAR) : '',
					'TGL_REG_RUJUK_TUJUAN' => !empty($db_kunjungan->TGL_REG_RUJUK_TUJUAN) ? ($db_kunjungan->TGL_REG_RUJUK_TUJUAN) : '',
					'NAMA_STATUS_KUNJ_BAYAR' => !empty($db_kunjungan->NAMA_STATUS_KUNJ_BAYAR) ? ($db_kunjungan->NAMA_STATUS_KUNJ_BAYAR) : '',
					'MPAS_RHESUS' => !empty($db_kunjungan->MPAS_RHESUS) ? ($db_kunjungan->MPAS_RHESUS) : '',
					'IS_DPJP' => $db_kunjungan->IS_DPJP,
					'IS_FAST_TRACK' => $db_kunjungan->IS_FAST_TRACK,
					'STAT_KUNJ_LUNAS' => $db_kunjungan->STAT_KUNJ_LUNAS,
					'KODE_STATUS_KUNJ_BAYAR' => $db_kunjungan->KODE_STATUS_KUNJ_BAYAR,
					'IS_PAKET_TIND' => $db_kunjungan->IS_PAKET_TIND,
					'KODE_PAKET_TIND' => !empty($db_kunjungan->KODE_PAKET_TIND) ? ($db_kunjungan->KODE_PAKET_TIND) : '',
					'KELAS_PAKET_TIND' => !empty($db_kunjungan->KELAS_PAKET_TIND) ? ($db_kunjungan->KELAS_PAKET_TIND) : '',
					'SISA_MASA_BERLAKU_SEP' => !empty($db_kunjungan->SISA_MASA_BERLAKU_SEP) ? $db_kunjungan->SISA_MASA_BERLAKU_SEP : ''
				);

				$db_inacbg = $this->global_pelayanan_model->load_tarif_inacbg(array('kode_kunjungan' => $db_kunjungan->KODE_KUNJUNGAN));
				if ($db_inacbg) {
					$response['data_inacbg'] = $db_inacbg;
				}
			}
		}
		echo json_encode($response);
	}

	public function load_general_mapping_pelaksana_dokter() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['tanggal_registrasi']) && empty($post['kode_unit_instalasi'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->global_pelayanan_model->load_general_mapping_pelaksana_dokter($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function get_data_cathlab() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->pelayanan_irna_model->getDataCathLab($post['kode_kunjungan']);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function load_trans_ambulan() {
		$response = array(
			'valid' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$response['valid'] = TRUE;
			$data = $this->pelayanan_irna_model->getDataAmbulance($post['kode_kunjungan']);
			if ($data) {
				foreach ($data->result() as $row) {
					$response['data'][] = array(
						'isAirport' => !empty($row->TAMBUL_IS_AIRPORT) ? ($row->TAMBUL_IS_AIRPORT) : '',
						'isDalamKota' => !empty($row->TAMBUL_IS_DLM_KOTA) ? ($row->TAMBUL_IS_DLM_KOTA) : '',
						'isJenazah' => !empty($row->TAMBUL_IS_JENAZAH) ? ($row->TAMBUL_IS_JENAZAH) : '',
						'isDarurat' => !empty($row->TAMBUL_IS_DARURAT) ? ($row->TAMBUL_IS_DARURAT) : '',
						'pemakaian' => !empty($row->TAMBUL_PEMAKAIAN) ? ($row->TAMBUL_PEMAKAIAN) : '',
						'km' => !empty($row->MKTAMBUL_JML_KM) ? ($row->MKTAMBUL_JML_KM) : '',
						'kmTambahan' => !empty($row->TAMBUL_KM) ? ($row->TAMBUL_KM) : '',
						'idAmbulance' => !empty($row->TAMBUL_ID) ? ($row->TAMBUL_ID) : '',
						'waktuBerangkat' => !empty($row->WAKTU_BERANGKAT) ? ($row->WAKTU_BERANGKAT) : '',
						'waktuKembali' => !empty($row->WAKTU_KEMBALI) ? ($row->WAKTU_KEMBALI) : '',
						'noPolisi' => !empty($row->MAMBUL_NOPOL) ? ($row->MAMBUL_NOPOL) : '',
						'namaTujuan' => !empty($row->NAMA_TUJUAN) ? ($row->NAMA_TUJUAN) : '',
						'namaKeadaan' => !empty($row->NAMA_KEADAAN) ? ($row->NAMA_KEADAAN) : '',
						'namaFungsi' => !empty($row->NAMA_FUNGSI) ? ($row->NAMA_FUNGSI) : '',
						'totalJarak' => !empty($row->TOTAL_JARAK) ? ($row->TOTAL_JARAK) : ''
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	/**
	 * fungsi load tambah WO Operasi
	 */
	public function loadDataTambahWoOperasi() {
		$response = array(
			'valid' => false,
			'dataWoOperasi' => NULL
		);
		if (!empty($_POST['idKunjungan'])) {
			$idKunjungan = $_POST['idKunjungan'];
			$akses = $this->aksesPoliklinikPacu();
			$data = $this->pelayanan_irna_model->loadDataKunjungan($idKunjungan, $akses);
			$dataWoOperasi = array();
			if ($data != FALSE) {
				foreach ($data->result() as $row) {
					$dataWoOperasi = array(
						'noreg' => !empty($row->TKPAS_NOREG) ? ( $row->TKPAS_NOREG) : '',
						'norm' => !empty($row->TKPAS_NOMR) ? ( $row->TKPAS_NOMR) : '',
						'idKunjungan' => !empty($row->TKPAS_ID) ? ( $row->TKPAS_ID) : '',
						'idTransRuang' => !empty($row->TRRWT_ID) ? ( $row->TRRWT_ID) : '',
						'idRuang' => !empty($row->MSR_KODE) ? ( $row->MSR_KODE) : ''
					);
				}
			}
			$response = array(
				'valid' => true,
				'dataWoOperasi' => $dataWoOperasi
			);
		}
		echo json_encode($response);
	}

	public function loadAllDokterPJ() {
		$response = array(
			'valid' => false,
			'dataDokter' => false,
			'dataHistory' => false
		);
		if (!empty($_POST['idKunjungan'])) {
			//part dokter pj
			$idKunjungan = $_POST['idKunjungan'];
			$dataDokterPJ = array();
			$dataHistoryPJ = array();
			$dataDokter = $this->pelayanan_irna_model->loadDokterPJ($idKunjungan);
			if ($dataDokter != FALSE) {
				$dataDokterPJ = array(
					'idDokterPJ' => !empty($dataDokter->TMRPJPLY_ID) ? ($dataDokter->TMRPJPLY_ID) : '',
					'kodeDokter' => !empty($dataDokter->MST_PEG_MPG_KODE) ? ($dataDokter->MST_PEG_MPG_KODE) : '',
					'namaDokter' => !empty($dataDokter->NAMA_DOKTER) ? ($dataDokter->NAMA_DOKTER) : '',
					'namaDokterResident' => !empty($dataDokter->TMRPJPLY_NAMA) ? ($dataDokter->TMRPJPLY_NAMA) : '',
					'idKunjungan' => !empty($dataDokter->TRANS_KUNJ_TKPAS_ID) ? ($dataDokter->TRANS_KUNJ_TKPAS_ID) : '',
					'noreg' => !empty($dataDokter->TMRPJPLY_NOREG) ? ($dataDokter->TMRPJPLY_NOREG) : '',
					'norm' => !empty($dataDokter->TMRPJPLY_NOMR) ? ($dataDokter->TMRPJPLY_NOMR) : ''
				);
			}
			//part data histori dokter pj
			$dataHistory = $this->pelayanan_irna_model->loadHistoryDokterPJ($idKunjungan);
			if ($dataHistory != FALSE) {
				foreach ($dataHistory->result() as $row) {
					$dataHistoryPJ[] = array(
						'idUbahDokterPJ' => !empty($row->TUPJPLY_ID) ? ($row->TUPJPLY_ID) : '',
						'tanggalUbah' => !empty($row->TUPJPLY_TANGGAL) ? ($row->TUPJPLY_TANGGAL) : '',
						'idDokterPJ' => !empty($row->TR_MR_PJ_TMRPJPLY_ID_AWAL) ? ($row->TR_MR_PJ_TMRPJPLY_ID_AWAL) : '',
						'kodeDokter' => !empty($row->MST_PEGAWAI_MPG_KODE_AWAL) ? ($row->MST_PEGAWAI_MPG_KODE_AWAL) : '',
						'namaDokter' => $row->MPG_GELAR_DEPAN . ' ' . $row->NAMA_DOKTER . ' ' . $row->MPG_GELAR_BELAKANG,
						'alasanUbah' => !empty($row->RALS_NAMA) ? ($row->RALS_NAMA) : '',
						'keteranganUbah' => !empty($row->TUPJPLY_KET_UBAH) ? ($row->TUPJPLY_KET_UBAH) : '',
					);
				}
			}
			$response = array(
				'valid' => true,
				'dataDokter' => $dataDokterPJ,
				'dataHistory' => $dataHistoryPJ
			);
		}
		echo json_encode($response);
	}

	/**
	 * fungsi save dokter penanggung jawab
	 */
	public function saveDokterPJ() {
		$response = array(
			'valid' => false,
			'sukses' => false
		);
		if ((!empty($_POST['idKunjunganDokterPJ'])) && (!empty($_POST['noregDokterPJ'])) && (!empty($_POST['normDokterPJ']))) {
			$dokterPJAsal = $this->pelayanan_irna_model->loadDokterPJ($_POST['idKunjunganDokterPJ']);
			$idDokterPj = NULL;
			$kodeDokterAsal = NULL;
			$namaDokterAsal = NULL;
			if ($dokterPJAsal != FALSE) {
				$idDokterPj = $dokterPJAsal->TMRPJPLY_ID;
				$kodeDokterAsal = $dokterPJAsal->MST_PEG_MPG_KODE;
				$namaDokterAsal = $dokterPJAsal->TMRPJPLY_NAMA;
			}
			$dataDokterPJ = array(
				'idKunjungan' => $_POST['idKunjunganDokterPJ'],
				'noreg' => $_POST['noregDokterPJ'],
				'norm' => $_POST['normDokterPJ'],
				'idDokterPJ' => $idDokterPj,
				'kodeDokter' => isset($_POST['masterDokterPJ']) ? ($_POST['masterDokterPJ']) : '',
				'namaDokter' => isset($_POST['namaDokterPJ']) ? ($_POST['namaDokterPJ']) : '',
				'alasanUbah' => isset($_POST['alasanUbahPJ']) ? ($_POST['alasanUbahPJ']) : '',
				'keteranganUbah' => isset($_POST['keteranganUbahPJ']) ? ($_POST['keteranganUbahPJ']) : '',
				'userId' => $this->session->userdata('userid'),
				'kodeDokterAsal' => $kodeDokterAsal,
				'namaDokterAsal' => $namaDokterAsal
			);

			$data = $this->pelayanan_irna_model->saveDokterPJ($dataDokterPJ);
			if ($data == TRUE) {
				$sukses = true;
			} else {
				$sukses = false;
			}
			$response = array(
				'valid' => true,
				'sukses' => $sukses
			);
		}
		echo json_encode($response);
	}

	/**
	 * fungsi load data wo rujukan
	 */
	public function loadDataWoRujukan() {
		$response = array(
			'valid' => false,
			'dataWoRujukan' => null
		);
		if (!empty($_POST['idKunjungan'])) {
			$data = $this->pelayanan_irna_model->loadDataWoRujukan($_POST['idKunjungan']);
			$dataWoRujukan = array();
			if ($data != FALSE) {
				foreach ($data->result() as $row) {
					$dataWoRujukan[] = array(
						'idWoPoli' => !empty($row->TWPOLI_ID) ? ($row->TWPOLI_ID) : '',
						'tanggalLengkap' => !empty($row->TANGGAL_LENGKAP) ? ($row->TANGGAL_LENGKAP) : '',
						'tanggal' => !empty($row->TANGGAL_WO_POLI) ? ($row->TANGGAL_WO_POLI) : '',
						'jam' => !empty($row->JAM_WO_POLI) ? ($row->JAM_WO_POLI) : '',
						'namaInstalasi' => !empty($row->MINS_NAMA) ? ($row->MINS_NAMA) : '',
						'statusBatal' => !empty($row->STATUS_BATAL) ? ($row->STATUS_BATAL) : '',
						'alasanBatal' => !empty($row->RALS_NAMA) ? ($row->RALS_NAMA) : '',
						'keteranganBatal' => !empty($row->TWPOLI_KET_BATAL) ? ($row->TWPOLI_KET_BATAL) : '',
						'userId' => !empty($row->USER_ID) ? ($row->USER_ID) : '',
						'kodePelayanan' => !empty($row->RJPLY_KODE) ? ($row->RJPLY_KODE) : '',
						'kodePoliklinik' => !empty($row->MINS_KODE) ? ($row->MINS_KODE) : '',
						'kodeSubPoliklinik' => !empty($row->MST_UNIT_INST_MINS_KODE) ? ($row->MST_UNIT_INST_MINS_KODE) : '',
						'isBatal' => !empty($row->TWPOLI_ISBATAL) ? ($row->TWPOLI_ISBATAL) : '',
						'kodeAlasanBatal' => !empty($row->REF_ALASAN_RALS_KODE) ? ($row->REF_ALASAN_RALS_KODE) : ''
					);
				}
			}
			$response = array(
				'valid' => true,
				'dataWoRujukan' => $dataWoRujukan
			);
		}
		echo json_encode($response);
	}

	/**
	 * fungsi load data wo poli
	 */
	public function loadDataWoPoli() {
		$response = array(
			'valid' => false,
			'dataWoPoli' => NULL
		);
		if (!empty($_POST['idWoPoli'])) {
			$dataWoPoli = array();
			$data = $this->pelayanan_irna_model->loadDataWoPoli($_POST['idWoPoli']);
			if ($data != FALSE) {
				$dataWoPoli = array(
					'idWo' => !empty($data->TWPOLI_ID) ? ($data->TWPOLI_ID) : '',
					'tanggal' => !empty($data->TANGGAL_WO_POLI) ? ($data->TANGGAL_WO_POLI) : '',
					'jam' => !empty($data->JAM_WO_POLI) ? ($data->JAM_WO_POLI) : '',
					'kodePelayanan' => !empty($data->RJPLY_KODE) ? ($data->RJPLY_KODE) : '',
					'kodePoliklinik' => !empty($data->MINS_KODE) ? ($data->MINS_KODE) : '',
					'kodeSubPoliklinik' => !empty($data->MST_UNIT_INST_MINS_KODE) ? ($data->MST_UNIT_INST_MINS_KODE) : '',
					'isBatal' => !empty($data->TWPOLI_ISBATAL) ? ($data->TWPOLI_ISBATAL) : '',
					'kodeAlasanBatal' => !empty($data->REF_ALASAN_RALS_KODE) ? ($data->REF_ALASAN_RALS_KODE) : '',
					'ketBatal' => !empty($data->TWPOLI_KET_BATAL) ? ($data->TWPOLI_KET_BATAL) : '',
					'statusVerifikasi' => !empty($data->TWPOLI_IS_VERIF) ? ($data->TWPOLI_IS_VERIF) : ''
				);
			}
			$response = array(
				'valid' => true,
				'dataWoPoli' => $dataWoPoli
			);
		}
		echo json_encode($response);
	}

	/**
	 * fungsi load data kamar cathlab
	 */
	public function loadKamarOrderCathLab() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['idRuang'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->pelayanan_irna_model->getAllKamarCathLab($post);
			if($db){
				$response['data'] = $db->result_array();
			}
		}
		echo json_encode($response);
	}

	public function listDokterOperator() {
		$data = $this->pelayanan_irna_model->getDokterOperator();

		$dokter = array();
		$dokterKeyVal = array();
		if ($data->num_rows() > 0) {
			foreach ($data->result() as $row) {
				$nama = str_replace("'", "", $row->MPG_NAMA) . ' ' . $row->MPG_GELAR_DEPAN . ' ' . $row->MPG_GELAR_BELAKANG;
				array_push($dokter, $nama);

				$dokterKeyVal[] = array(
					'kodeDokter' => $row->MPG_KODE,
					'namaDokter' => $nama
				);
			}
		}

		return array(
			'dokterArr' => $dokter,
			'dokterObj' => $dokterKeyVal
		);
	}

	public function insertOrderWoCathLab() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'exsist' => false,
			'idLastWo' => NULL,
			'dataCathLab' => array(),
			'msg' => 'Data WO Cath Lab tidak valid.'
		);
		$fieldsGroup = $_POST['fieldsGroup'];

		if (empty($fieldsGroup['idWoCathLab'])) {
			if ((!empty($fieldsGroup['noregAsalWoCathLab'])) && (!empty($fieldsGroup['normAsalWoCathLab'])) && (!empty($fieldsGroup['idKunjunganAsalWoCathLab'])) && (!empty($fieldsGroup['idTransRuangAsalWoCathLab'])) && (!empty($fieldsGroup['idRuangAsalWoCathLab']))) {

				$constJenisWoCathlab = '2';
				$checkExistWoCathLab = $this->pelayanan_irna_model->checkExsistWoOperasiThisDay($fieldsGroup['idKunjunganAsalWoCathLab'], $fieldsGroup['tanggalWoCathLab'], $constJenisWoCathlab);
				if ($checkExistWoCathLab == TRUE) {
					$response['exsist'] = true;
					$response['msg'] = 'Tidak boleh melakukan lebih dari satu Order Wo Cath Lab dalam satu hari.';
				}
				if ($response['exsist'] === false) {

					$isVerifOperator = 0;
					$isVerifAnestesi = 0;
					$isVerifKepalaRuang = 0;
					$tanggalOrderCathLab = $fieldsGroup['tanggalWoCathLab'] . ' ' . $fieldsGroup['jamWoCathLab'];
					$tanggalRencana = $fieldsGroup['tanggalRencanaWoCathLab'] . ' ' . $fieldsGroup['jamRencanaWoCathLab'];
					if (!empty($fieldsGroup['verifDokterOperatorWoCathLab'])) {
						$isVerifOperator = 1;
					}
					if (!empty($fieldsGroup['verifDokterAnestesiWoCathLab'])) {
						$isVerifAnestesi = 1;
					}
					if (!empty($fieldsGroup['verifKepalaRuangWoCathLab'])) {
						$isVerifKepalaRuang = 1;
					}

					/* fieldsGroup post data */
					$dataWoCathLab = array(
						'TWOPR_NOMR' => $fieldsGroup['normAsalWoCathLab'],
						'TRANS_KUNJ_PASIEN_TKPAS_ID' => $fieldsGroup['idKunjunganAsalWoCathLab'],
						'TWOPR_NOREG' => $fieldsGroup['noregAsalWoCathLab'],
						'TWOPR_IS_VERIF' => '3',
						'TWOPR_STATUS' => '1',
						'MST_UNIT_INSTALASI_MINS_KODE' => $fieldsGroup['idRuangAsalWoCathLab'],
						'TRANS_RUANG_RAWAT_TRRWT_ID' => $fieldsGroup['idTransRuangAsalWoCathLab'],
						'MST_UNIT_INSTALASI_MINS_KODE1' => $fieldsGroup['ruangWoCathLab'],
						'MST_RUANG_MSR_KODE' => $fieldsGroup['ruangWoCathLab'],
						'MST_KAMAR_RAWAT_MKRWT_KODE' => $fieldsGroup['kamarWoCathLab'],
						'REF_KELAS_RKLS_KODE' => $fieldsGroup['tambahKelasWoCathLab'],
						'TWOPR_IS_BATAL' => '0',
						'TWOPR_USERINSERT' => $this->session->userdata('userid'),
						'TWOPR_ISCITO' => '0',
						'TWOPR_STATUS_ANESTESI' => $fieldsGroup['galaWoCathLab'],
						'TWOPR_IS_SETUJU_DKT_OPR' => $isVerifOperator,
						'TWOPR_IS_SETUJU_DKT_ANES' => $isVerifAnestesi,
						'TWOPR_IS_SETUJU_DKT_KEPRU' => $isVerifKepalaRuang,
						'MST_MPG_PEG_MPG_KD_OPR' => $fieldsGroup['selectVerifDokterOperatorWoCathLab'],
						'MST_MPG_PEG_MPG_KD_ANES' => $fieldsGroup['selectVerifDokterAnestesiWoCathLab'],
						//'MST_MPG_PEG_MPG_KD_KEPRU' => $fieldsGroup['selectVerifKepalaRuangWoCathLab'],
						'MST_USER_MU_ID' => $this->session->userdata('userid'),
						'TWOPR_JENIS_WO' => '2'
					);

					$dataJadwalCathLab = array(
						'MST_UNIT_INST_MINS_KODE' => $fieldsGroup['ruangWoCathLab'],
						'MST_RUANG_MSR_KODE' => $fieldsGroup['ruangWoCathLab'],
						'MST_KMR_RWT_MKRWT_KODE' => $fieldsGroup['kamarWoCathLab'],
						'REF_KELAS_RKLS_KODE' => $fieldsGroup['tambahKelasWoCathLab'],
						'TJOPR_DIAGNOSA' => $fieldsGroup['namaDiagnosaWoCathLab'],
						'MST_ICD9CM_ICD9CM_KODE' => $fieldsGroup['orderIcd9WoCathLab'],
						'TJOPR_USERUPDATE' => $this->session->userdata('userid'),
					);

					/* hotGroup post data */
					$hotGroup = !empty($_POST['hotGroup']) ? $_POST['hotGroup'] : array();
					$countHotGroup = count($hotGroup);


					$dataOrderTindakan = array();
					$response['msg'] = 'Order tindakan tidak boleh kosong. Mohon diisi dahulu.';
					if ($countHotGroup > 0) {

						$response['valid'] = TRUE;
						$totalDurasiOrder = 0;

						for ($i = 0; $i < $countHotGroup; $i++) {

							if (empty($hotGroup[$i]['TINDAKAN_CATHLAB_KODE']) || empty($hotGroup[$i]['STANDAR_DURASI_TEXT'])) {

								if (empty($hotGroup[$i]['TINDAKAN_CATHLAB_KODE']) && empty($hotGroup[$i]['STANDAR_DURASI_TEXT'])) {

									$response['msg'] = 'Kolom tindakan Cath Lab tidak boleh kosong.';
								} else {
									$response['msg'] = 'Proses penyimpanan tidak dapat dilanjutkan, terdapat standard durasi tindakan yang belum ditetapkan .<b>Harap hubungi administrator</b>.';
								}

								$response['valid'] = FALSE;
								break;
							} else {
								if ($hotGroup[$i]['IS_PARENT'] == '1') {
									if ($hotGroup[$i]['STATUS_CITO'] == 'true') {
										$cito = '1';
									} else {
										$cito = '0';
									}

									$dataOrderTindakan[$hotGroup[$i]['PARENT_ID']] = array(
										'MST_PRODUK_MPRO_KODE' => $hotGroup[$i]['TINDAKAN_CATHLAB_KODE'],
										'TTOPR_IS_CITO' => $cito,
										'TTOPR_STATUS_BATAL' => '0',
										'TTOPR_USERINSERT' => $this->session->userdata('userid'),
										'TTOPR_IS_VERIF' => '3',
										'TTOPR_IS_WO' => '1',
										'TTOPR_TINDAKAN_OPERASI' => $hotGroup[$i]['NAMA_TINDAKAN'],
										'MST_ORDER_OPR_MOTOPR_KODE' => $hotGroup[$i]['STANDAR_DURASI_KODE'],
										'TTOPR_ESTIMASI_WAKTU' => $hotGroup[$i]['STANDAR_DURASI_TEXT'],
										'DETAIL_PERANGKAT' => array(
											0 => array(
												'TPOPR_JNS_PERANGKAT' => '1', //kode perangkat dokter
												'REF_FRM_TIND_RFTIND_KODE' => '01', //kode dokter operator 
												'MST_PEG_MPG_KODE' => $hotGroup[$i]['TIM_DOKTER_KODE'],
												'TPOPR_STATUS_BATAL' => '0',
												'TPOPR_USERINSERT' => $this->session->userdata('userid')
											)
										)
									);
								} else {

									$dataOrderTindakan[$hotGroup[$i]['MY_PARENT_ID']]['DETAIL_PERANGKAT'][] = array(
										'TPOPR_JNS_PERANGKAT' => '1', //kode perangkat dokter
										'REF_FRM_TIND_RFTIND_KODE' => '01', //kode dokter operator 
										'MST_PEG_MPG_KODE' => $hotGroup[$i]['TIM_DOKTER_KODE'],
										'TPOPR_STATUS_BATAL' => '0',
										'TPOPR_USERINSERT' => $this->session->userdata('userid')
									);
								}


								$totalDurasiOrder += intval($hotGroup[$i]['STANDAR_DURASI_TEXT']);
							}
						} // end for 


						$params = array(
							'kodeKamar' => $fieldsGroup['kamarWoCathLab'],
							'tanggal' => $fieldsGroup['tanggalRencanaWoCathLab'],
							'tipeVerif' => 0
						);
						/* sisa quota dari data order */
						$settingQuota = $this->pelayanan_irna_model->dbGetSettingMaxPas($params);
						$rowSettingQuota = $settingQuota->row();
						$settingMaxQuota = $rowSettingQuota->SETTING_MAX_QUOTA;
						$sisaQuota = $rowSettingQuota->SISA_QUOTA;

						if ($settingMaxQuota > 0) {
							if ($sisaQuota <= 0) {
								$response['valid'] = FALSE;
								$response['msg'] = 'Proses penyimpanan tidak dapat dilanjutkan, jumlah pasien yang terdaftar melebihi setting maksimal kuota yang tersedia.';
							}
						}

						/* sisa durasi dari data order yang BELUM diverifikasi */
						$estimasiSisaDurasiOrder = $this->pelayanan_irna_model->getInfoEstimasiSisaWaktuKamarCathLab($params);

						if (($estimasiSisaDurasiOrder - $totalDurasiOrder) < 0) {
							$response['valid'] = FALSE;
							$response['msg'] = 'Proses penyimpanan tidak dapat dilanjutkan, durasi yang dipesan melebihi sisa durasi yang tersedia.';
						}
					}

					if ($response['valid']) {
						$dataOrderTindakan = replaceArrKeys($dataOrderTindakan);

						$save = $this->pelayanan_irna_model->insertOrderWoCathLab($dataWoCathLab, $dataJadwalCathLab, $tanggalOrderCathLab, $tanggalRencana, $dataOrderTindakan);

						$response['msg'] = 'Terjadi kesalahan saat memproses penyimpanan. Untuk bantuan, harap hubungi administrator.';
						if ($save == TRUE) {
							$response['sukses'] = true;
							$response['msg'] = 'Data order tindakan Cath. Lab berhasil disimpan.';
							$dataResultLastWo = $this->pelayanan_irna_model->lastIdWoThisDay($fieldsGroup['idKunjunganAsalWoCathLab'], $fieldsGroup['tanggalWoCathLab']);

							$response['idLastWo'] = '';
							if ($dataResultLastWo != FALSE) {
								$response['idLastWo'] = $dataResultLastWo->TWOPR_ID;
							}
						}
					}
				}
			}
		} else {
			if ((!empty($fieldsGroup['idJadwalWoCathLab'])) && (!empty($fieldsGroup['idWoCathLab']))) {

				$response['valid'] = true;
				$response['idLastWo'] = $fieldsGroup['idWoCathLab'];
				$idWoCathLab = $fieldsGroup['idWoCathLab'];
				$updateOrderTindakan = array();
				//$insertOrderTindakan = array();
				$deleteTeamDokter = array();
				$isVerifOperator = 0;
				$isVerifAnestesi = 0;
				$isVerifKepalaRuang = 0;
				if (!empty($fieldsGroup['verifDokterOperatorWoCathLab'])) {
					$isVerifOperator = 1;
				}
				if (!empty($fieldsGroup['verifDokterAnestesiWoCathLab'])) {
					$isVerifAnestesi = 1;
				}
				if (!empty($fieldsGroup['verifKepalaRuangWoCathLab'])) {
					$isVerifKepalaRuang = 1;
				}
				//update trans_wo_operasi
				$updateDataWoCathLab = array(
					'MST_UNIT_INSTALASI_MINS_KODE' => $fieldsGroup['idRuangAsalWoCathLab'],
					'MST_UNIT_INSTALASI_MINS_KODE1' => $fieldsGroup['ruangWoCathLab'],
					'MST_RUANG_MSR_KODE' => $fieldsGroup['ruangWoCathLab'],
					'MST_KAMAR_RAWAT_MKRWT_KODE' => $fieldsGroup['kamarWoCathLab'],
					'REF_KELAS_RKLS_KODE' => $fieldsGroup['tambahKelasWoCathLab'],
					'TWOPR_USERUPDATE' => $this->session->userdata('userid'),
					'TWOPR_STATUS_ANESTESI' => $fieldsGroup['galaWoCathLab'],
					'TWOPR_IS_SETUJU_DKT_OPR' => $isVerifOperator,
					'TWOPR_IS_SETUJU_DKT_ANES' => $isVerifAnestesi,
					'TWOPR_IS_SETUJU_DKT_KEPRU' => $isVerifKepalaRuang,
					'MST_MPG_PEG_MPG_KD_OPR' => $fieldsGroup['selectVerifDokterOperatorWoCathLab'],
					'MST_MPG_PEG_MPG_KD_ANES' => $fieldsGroup['selectVerifDokterAnestesiWoCathLab'],
						//'MST_MPG_PEG_MPG_KD_KEPRU' => $fieldsGroup['selectVerifKepalaRuangWoCathLab'],
				);
				//update trans_jadwal_operasi
				$updateDataJadwalCathLab = array(
					'MST_UNIT_INST_MINS_KODE' => $fieldsGroup['ruangWoCathLab'],
					'MST_RUANG_MSR_KODE' => $fieldsGroup['ruangWoCathLab'],
					'MST_KMR_RWT_MKRWT_KODE' => $fieldsGroup['kamarWoCathLab'],
					'REF_KELAS_RKLS_KODE' => $fieldsGroup['tambahKelasWoCathLab'],
					'TJOPR_DIAGNOSA' => $fieldsGroup['namaDiagnosaWoCathLab'],
					'MST_ICD9CM_ICD9CM_KODE' => $fieldsGroup['orderIcd9WoCathLab'],
					'TJOPR_USERUPDATE' => $this->session->userdata('userid'),
					'TJOPR_TGL_RENCANA' => $fieldsGroup['tanggalRencanaWoCathLab'] . ' ' . $fieldsGroup['jamRencanaWoCathLab'],
				);

				/* hotGroup post data */
				$hotGroup = !empty($_POST['hotGroup']) ? $_POST['hotGroup'] : array();
				$countHotGroup = count($hotGroup);

				if ($countHotGroup > 0) {
					$totalDurasiOrder = 0;
					for ($i = 0; $i < $countHotGroup; $i++) {
						if ($hotGroup[$i]['IS_PARENT'] == '1') {

							if ($hotGroup[$i]['STATUS_CITO'] == 'true') {
								$cito = '1';
							} else {
								$cito = '0';
							}

							if ($hotGroup[$i]['STATUS_BATAL'] == 'true') {
								$batal = '1';
								$userBatal = $this->session->userdata('userid');
							} else {
								$batal = '0';
								$userBatal = NULL;
							}

							$updateOrderTindakan[$hotGroup[$i]['PARENT_ID']] = array(
								'TTOPR_ID' => $hotGroup[$i]['ID_TRANS_TINDAKAN_CATHLAB'],
								'MST_PRODUK_MPRO_KODE' => $hotGroup[$i]['TINDAKAN_CATHLAB_KODE'],
								'TTOPR_IS_CITO' => $cito,
								'TTOPR_STATUS_BATAL' => $batal,
								'REF_ALASAN_RALS_KODE' => $hotGroup[$i]['ALASAN_BATAL_KODE'],
								'TTOPR_KET_BATAL' => $hotGroup[$i]['KETERANGAN_BATAL'],
								'TTOPR_USERUPDATE' => $this->session->userdata('userid'),
								'TTOPR_USERBATAL' => $userBatal,
								'TTOPR_TINDAKAN_OPERASI' => $hotGroup[$i]['NAMA_TINDAKAN'],
								'MST_ORDER_OPR_MOTOPR_KODE' => $hotGroup[$i]['STANDAR_DURASI_KODE'],
								'TTOPR_ESTIMASI_WAKTU' => $hotGroup[$i]['STANDAR_DURASI_TEXT'],
								'DETAIL_PERANGKAT' => array(
									0 => array(
										'TPOPR_ID' => $hotGroup[$i]['ID_TRANS_PERANGKAT_CATHLAB'],
										'MST_PEG_MPG_KODE' => $hotGroup[$i]['TIM_DOKTER_KODE'],
										'USER_ID' => $this->session->userdata('userid'),
										/* data tindakan */
										'TTOPR_ID' => $hotGroup[$i]['ID_TRANS_TINDAKAN_CATHLAB'],
										'MST_PRODUK_MPRO_KODE' => $hotGroup[$i]['TINDAKAN_CATHLAB_KODE'],
										'TTOPR_IS_CITO' => $cito,
										'TTOPR_STATUS_BATAL' => $batal,
										'REF_ALASAN_RALS_KODE' => $hotGroup[$i]['ALASAN_BATAL_KODE'],
										'TTOPR_KET_BATAL' => $hotGroup[$i]['KETERANGAN_BATAL'],
										'TTOPR_USERUPDATE' => $this->session->userdata('userid'),
										'TTOPR_USERBATAL' => $userBatal,
										'TTOPR_TINDAKAN_OPERASI' => $hotGroup[$i]['NAMA_TINDAKAN'],
										'MST_ORDER_OPR_MOTOPR_KODE' => $hotGroup[$i]['STANDAR_DURASI_KODE'],
										'TTOPR_ESTIMASI_WAKTU' => $hotGroup[$i]['STANDAR_DURASI_TEXT'],
									)
								)
							);
						} else {
							$updateOrderTindakan[$hotGroup[$i]['MY_PARENT_ID']]['DETAIL_PERANGKAT'][] = array(
								'TPOPR_ID' => $hotGroup[$i]['ID_TRANS_PERANGKAT_CATHLAB'],
								'MST_PEG_MPG_KODE' => $hotGroup[$i]['TIM_DOKTER_KODE'],
								'USER_ID' => $this->session->userdata('userid'),
								/* data tindakan */
								'TTOPR_ID' => $hotGroup[$i]['ID_TRANS_TINDAKAN_CATHLAB'],
								'MST_PRODUK_MPRO_KODE' => $hotGroup[$i]['TINDAKAN_CATHLAB_KODE'],
								'TTOPR_IS_CITO' => $cito,
								'TTOPR_STATUS_BATAL' => $batal,
								'REF_ALASAN_RALS_KODE' => $hotGroup[$i]['ALASAN_BATAL_KODE'],
								'TTOPR_KET_BATAL' => $hotGroup[$i]['KETERANGAN_BATAL'],
								'TTOPR_USERUPDATE' => $this->session->userdata('userid'),
								'TTOPR_USERBATAL' => $userBatal,
								'TTOPR_TINDAKAN_OPERASI' => $hotGroup[$i]['NAMA_TINDAKAN'],
								'MST_ORDER_OPR_MOTOPR_KODE' => $hotGroup[$i]['STANDAR_DURASI_KODE'],
								'TTOPR_ESTIMASI_WAKTU' => $hotGroup[$i]['STANDAR_DURASI_TEXT'],
							);
						}

						$totalDurasiOrder += intval($hotGroup[$i]['STANDAR_DURASI_TEXT']);
					} // end for


					$params = array(
						'kodeKamar' => $fieldsGroup['kamarWoCathLab'],
						'tanggal' => $fieldsGroup['tanggalRencanaWoCathLab'],
						'tipeVerif' => 0,
						'notInIdWoCathLab' => $idWoCathLab
					);

					/* sisa durasi dari data order yang BELUM diverifikasi */
					$estimasiSisaDurasiOrder = $this->pelayanan_irna_model->getInfoEstimasiSisaWaktuKamarCathLab($params);

					if (($estimasiSisaDurasiOrder - $totalDurasiOrder) < 0) {
						$response['valid'] = FALSE;
						$response['msg'] = 'Proses penyimpanan tidak dapat dilanjutkan, durasi yang dipesan melebihi sisa durasi yang tersedia.';

						echo json_encode($response);
						return FALSE;
					}

					$updateOrderTindakan = replaceArrKeys($updateOrderTindakan);
				}

				//part delete team dokter
				if (!empty($_POST['hapusKodeDokterOrder'])) {

					for ($i = 0; $i < count($_POST['hapusKodeDokterOrder']); $i++) {

						$deleteTeamDokter[] = array(
							'TPOPR_ID' => $_POST['hapusKodeDokterOrder'][$i]
						);
					}
				}

				$save = $this->pelayanan_irna_model->updateOrderWoCathLab($idWoCathLab, $updateDataWoCathLab, $updateDataJadwalCathLab, $updateOrderTindakan, $deleteTeamDokter);

				$response['msg'] = 'Terjadi kesalahan saat memproses penyimpanan. Untuk bantuan, harap hubungi administrator.';
				if ($save == TRUE) {
					$response['sukses'] = true;
					$response['msg'] = 'Data order tindakan Cath. Lab berhasil disimpan.';
				}
			}
		}
		/* data cath lab */
		if (!empty($fieldsGroup['idKunjunganAsalWoCathLab'])) {
			$cathLab = $this->pelayanan_irna_model->getDataCathLab($fieldsGroup['idKunjunganAsalWoCathLab']);
			if ($cathLab) {
				$response['dataCathLab'] = $cathLab->result_array();
			}
		}
		echo json_encode($response);
	}

	public function loadDataOrderWoCathLab() {
		$response = array(
			'valid' => false,
			'dataWoJadwal' => NULL,
			'dataOrderTindakan' => array(),
			'checkInActive' => false,
			'dataKepala' => NULL
		);
		if (!empty($_POST['idWoOperasi'])) {
			$response['valid'] = true;
			$idWoOperasi = $_POST['idWoOperasi'];
			$param = array(
				'idWoOperasi' => !empty($_POST['idWoOperasi']) ? ($_POST['idWoOperasi']) : '',
				'kodeRuang' => isset($_POST['kodeRuang']) ? ($_POST['kodeRuang']) : ''
			);
			$dataWo = $this->pelayanan_irna_model->loadDataOrderJadwalCathLab($param);
			if ($dataWo != FALSE) {
				$dataWoJadwal = array(
					'noregAsal' => !empty($dataWo->TWOPR_NOREG) ? ( $dataWo->TWOPR_NOREG) : '',
					'normAsal' => !empty($dataWo->TWOPR_NOMR) ? ( $dataWo->TWOPR_NOMR) : '',
					'idKunjunganAsal' => !empty($dataWo->TRANS_KUNJ_PASIEN_TKPAS_ID) ? ( $dataWo->TRANS_KUNJ_PASIEN_TKPAS_ID) : '',
					'idRuangRawatAsal' => !empty($dataWo->TRANS_RUANG_RAWAT_TRRWT_ID) ? ( $dataWo->TRANS_RUANG_RAWAT_TRRWT_ID) : '',
					'kodeRuangAsal' => !empty($dataWo->KODE_RUANG_ASAL) ? ( $dataWo->KODE_RUANG_ASAL) : '',
					'idWo' => !empty($dataWo->TWOPR_ID) ? ( $dataWo->TWOPR_ID) : '',
					'idJadwal' => !empty($dataWo->TJOPR_ID) ? ( $dataWo->TJOPR_ID) : '',
					'tanggalDaftar' => !empty($dataWo->TANGGAL_DAFTAR) ? ( $dataWo->TANGGAL_DAFTAR) : '',
					'jamDaftar' => !empty($dataWo->JAM_DAFTAR) ? ( $dataWo->JAM_DAFTAR) : '',
					'tanggalRencana' => !empty($dataWo->TANGGAL_RENCANA) ? ( $dataWo->TANGGAL_RENCANA) : '',
					'jamRencana' => !empty($dataWo->JAM_RENCANA) ? ( $dataWo->JAM_RENCANA) : '',
					'namaDiagnosa' => !empty($dataWo->TJOPR_DIAGNOSA) ? ( $dataWo->TJOPR_DIAGNOSA) : '',
					'kodeIcd9' => !empty($dataWo->MST_ICD9CM_ICD9CM_KODE) ? ( $dataWo->MST_ICD9CM_ICD9CM_KODE) : '',
					'keteranganIcd9' => !empty($dataWo->ICD9CM_KETERANGAN) ? ( $dataWo->ICD9CM_KETERANGAN) : '',
					'gala' => !empty($dataWo->TWOPR_STATUS_ANESTESI) ? ( $dataWo->TWOPR_STATUS_ANESTESI) : '',
					'kodeRuangOperasi' => !empty($dataWo->KODE_RUANG_OPERASI) ? ( $dataWo->KODE_RUANG_OPERASI) : '',
					'kodeKamarOperasi' => !empty($dataWo->MST_KAMAR_RAWAT_MKRWT_KODE) ? ( $dataWo->MST_KAMAR_RAWAT_MKRWT_KODE) : '',
					'kodeKelasOperasi' => !empty($dataWo->REF_KELAS_RKLS_KODE) ? ( $dataWo->REF_KELAS_RKLS_KODE) : '',
					'idRegKeluar' => !empty($dataWo->TREGKEL_ID) ? ( $dataWo->TREGKEL_ID) : '',
					'idStopRawat' => !empty($dataWo->TSHRWT_ID) ? ( $dataWo->TSHRWT_ID) : '',
					'isVerifOperator' => $dataWo->TWOPR_IS_SETUJU_DKT_OPR,
					'isVerifAnestesi' => $dataWo->TWOPR_IS_SETUJU_DKT_ANES,
					'isVerifKepalaRuang' => $dataWo->TWOPR_IS_SETUJU_DKT_KEPRU,
					'kodeVerifOperator' => !empty($dataWo->MST_MPG_PEG_MPG_KD_OPR) ? ( $dataWo->MST_MPG_PEG_MPG_KD_OPR) : '',
					'kodeVerifAnestesi' => !empty($dataWo->MST_MPG_PEG_MPG_KD_ANES) ? ( $dataWo->MST_MPG_PEG_MPG_KD_ANES) : '',
					'kodeVerifKepalaRuang' => !empty($dataWo->MST_MPG_PEG_MPG_KD_KEPRU) ? ( $dataWo->MST_MPG_PEG_MPG_KD_KEPRU) : '',
					'userVerif' => !empty($dataWo->MST_USER_MU_ID) ? ( $dataWo->MST_USER_MU_ID) : '',
					'kodeStatusOperasi' => !empty($dataWo->TWOPR_STATUS) ? ( $dataWo->TWOPR_STATUS) : '',
					'kodeStatusLunas' => !empty($dataWo->STATUS_LUNAS) ? ( $dataWo->STATUS_LUNAS) : ''
				);
				$param['kodeRuang'] = $dataWo->KODE_RUANG_ASAL;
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

				$response['dataWoJadwal'] = $dataWoJadwal;
				if (($dataWo->REF_STATUS_KUNJ_KODE_BYR == '10') || ($dataWo->REF_STATUS_KUNJ_KODE_RGN == '12') || ($dataWo->REF_STATUS_KUNJ_KODE_PIUT == '14')) {
					$response['checkInActive'] = true;
				}
				$dataOrder = $this->pelayanan_irna_model->dataOrderTindakanWoCathLab($idWoOperasi);
				if ($dataOrder != FALSE) {
					$response['dataOrderTindakan'] = $dataOrder->result_array();
				}
			}
		}
		echo json_encode($response);
	}

	/**
	 * fungsi batal work order operasi
	 */
	function batalWoCathLab() {
		$valid = false;
		$sukses = false;
		$dataCathLab = array();

		if (!empty($_POST['idWo']) && !empty($_POST['idKunjungan'])) {
			$valid = true;
			$idKunjungan = $_POST['idKunjungan'];
			$idWo = $_POST['idWo'];
			$ralsKode = $_POST['ralsKode'];
			$keteranganBatal = $_POST['keteranganBatal'];

			$data = $this->pelayanan_irna_model->batalWoCathLab(array('idWo' => $idWo, 'ralsKode' => $ralsKode, 'keteranganBatal' => $keteranganBatal));
			if ($data == TRUE) {
				$sukses = true;
			}

			/* data cath lab */
			$cathLab = $this->pelayanan_irna_model->getDataCathLab($idKunjungan);
			if ($cathLab) {
				$response['dataCathLab'] = $cathLab->result_array();
			}
		}
		$response = array(
			'valid' => $valid,
			'sukses' => $sukses,
			'dataCathLab' => $dataCathLab
		);
		echo json_encode($response);
	}

	function cariNamaTindakanCathLab() {
		if (!empty($_GET['key'])) {
			$key = $_GET['key'];
			$query = $this->pelayanan_irna_model->getNamaTindakanCathLab($key);
			if ($query->num_rows() > 0) {
				foreach ($query->result() as $row) {
					$data[] = array(
						'id' => $row->MPRO_KODE,
						'text' => $row->MPRO_NAMA,
						'kodeEstimasi' => !empty($row->MOTOPR_KODE) ? ($row->MOTOPR_KODE) : '',
						'namaEstimasi' => !empty($row->MOTOPR_NAMA) ? ($row->MOTOPR_NAMA) : '',
						'ketEstimasi' => !empty($row->MOTOPR_KETERANGAN) ? ($row->MOTOPR_KETERANGAN) : '',
						'waktuEstimasi' => !empty($row->MOTOPR_ESTIMASI_WAKTU) ? ($row->MOTOPR_ESTIMASI_WAKTU) : ''
					);
				}
			} else {
				$data[] = array("id" => 0, "text" => 'tidak ada data yang cocok',
					'kodeEstimasi' => '',
					'namaEstimasi' => '',
					'ketEstimasi' => '',
					'waktuEstimasi' => ''
				);
			}
			echo json_encode($data);
		}
	}

	function loadSisaDurasiKamarCathLab() {
		$response = array(
			'estimasiSisaDurasiOrder' => 0,
			'estimasiSisaDurasiVerif' => 0,
		);

		if (!empty($_POST['kodeKamar']) && !empty($_POST['tanggal'])) {
			$kodeKamar = $_POST['kodeKamar'];
			$tanggalRencana = $_POST['tanggal'];

			$explodeTglWaktu = explode(' ', $tanggalRencana);

			$params = array(
				'kodeKamar' => $kodeKamar,
				'tanggal' => $explodeTglWaktu[0],
				'tipeVerif' => 0
			);
			/* sisa durasi dari data order yang BELUM diverifikasi */
			$response['estimasiSisaDurasiOrder'] = $this->pelayanan_irna_model->getInfoEstimasiSisaWaktuKamarCathLab($params);

			/* sisa durasi dari data order yang SUDAH diverifikasi */
			$params['tipeVerif'] = 1;
			$response['estimasiSisaDurasiVerif'] = $this->pelayanan_irna_model->getInfoEstimasiSisaWaktuKamarCathLab($params);
		}

		echo json_encode($response);
	}

	/**
	 * FUNGSI SAVE WO LABU DARAH
	 */
	public function save_wo_labu_darah() {
		$data = $_POST;

		pr($data);

		$idKunj = $this->input->post('kunjId');
		$jenisPelayanan = $this->pelayanan_irna_model->getJenisPelayanan($idKunj);
		if ($jenisPelayanan == JNS_PLY_JALAN) {
			$idKunjNoregAsal = $this->pelayanan_irna_model->getIdKunjNoregAsal($idKunj);
			if ($idKunjNoregAsal) {
				$response = array(
					'status' => FALSE,
					'msg' => 'Bukan merupakan kunjungan utama, tidak dapat menambahkan WO Labu Darah.<br>WO Labu Darah agar diinput ke kunjungan dengan noreg <b>' . $idKunjNoregAsal['TKPAS_NOREG'] . '</b>.'
				);
				echo json_encode($response);
			} else {
				$jumlahLabu = 0;
				if (!empty($data['input_wo_labu_darah_tgl_wo'])) {
					$lastArray = array_slice($data['input_wo_labu_darah_tgl_wo'], -1, 1, TRUE);
					$lastKey = key($lastArray);
					for ($i = 1; $i <= $lastKey; $i++) {
						if (!empty($data['input_wo_labu_darah_jenis_darah'][$i])) {
							foreach ($data['input_wo_labu_darah_jenis_darah'][$i] as $jdkey => $jdval) {
								if ($data['kunjId'] == $this->pelayanan_irna_model->getIdKunjLabuDarah($data['input_wo_labu_darah_id'][$i][$jdkey]) OR empty($this->pelayanan_irna_model->getIdKunjLabuDarah($data['input_wo_labu_darah_id'][$i][$jdkey]))) {
									$isBatal = !empty($data['input_wo_labu_darah_status_batal'][$i][0]) ? $data['input_wo_labu_darah_status_batal'][$i][0] : '0';
									if ($isBatal == '0') {
										$jumlahLabu += (int)$data['input_wo_labu_darah_jumlah_permintaan'][$i][$jdkey];
									}
								}
							}
						}
					}
				}
				$isJaminan = $this->pelayanan_irna_model->getCaraBayarJaminan($idKunj);
				if ($jumlahLabu > 2 AND !empty($isJaminan)) {
					$response = array(
						'jmlLabu' => $jumlahLabu,
						'status' => FALSE,
						'msg' => 'Permintaan darah untuk pasien Rawat Jalan dengan status bayar Jaminan <strong>maksimal 2 kantong</strong>.'
					);
					echo json_encode($response);
				} else {
					$res = $this->pelayanan_irna_model->saveWoLabuDarah($data);
					echo json_encode($res);
				}					
			}
		} else {
			$res = $this->pelayanan_irna_model->saveWoLabuDarah($data);
			echo json_encode($res);
		}
	}

	public function save_sample_wo_labu_darah() {
		$res = $this->pelayanan_irna_model->saveSampleWoLabuDarah($_POST);
		echo json_encode($res);
	}

	public function load_list_wo_labu_darah() {
		$response = array(
			'from' => 'pelayanan_irna',
			'dataWOLabuDarah' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if(empty($post['kode_kunjungan'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->pelayanan_irna_model->getDataWOLabuDarah(array('kode_kunjungan' => $post['kode_kunjungan'], 'id_rencana' => $post['id_rencana']));
			if($db){
				foreach ($db->result() as $row) {
					$response['dataWOLabuDarah'][] = array(
						// 'from' => 'pelayanan_irna',
						'idLabuDarah' => !empty($row->TLABUDRH_ID) ? ($row->TLABUDRH_ID) : '',
						'tanggalReg' => !empty($row->TGL_REQ) ? ($row->TGL_REQ) : '',
						'tanggalPakai' => !empty($row->TGL_PAKAI) ? ($row->TGL_PAKAI) : '',
						'rhesus' => !empty($row->TLABUDRH_RHESUS) ? ($row->TLABUDRH_RHESUS) : '',
						'kodeGoldar' => !empty($row->REF_GOLDAR_RGD_KODE) ? ($row->REF_GOLDAR_RGD_KODE) : '',
						'rhesusKonf' => !empty($row->TLABUDRH_RHESUS_KONF) ? ($row->TLABUDRH_RHESUS_KONF) : '',
						'kodeGoldarKonf' => !empty($row->REF_GOLDAR_RGD_KODE_KONF) ? ($row->REF_GOLDAR_RGD_KODE_KONF) : '',
						'kodeJenisDarah' => $row->KODE_JENIS_DARAH,
						'namaJenisDarah' => !empty($row->NAMA_JENIS_DARAH) ? $row->NAMA_JENIS_DARAH : '',
						'kodeRuang' => !empty($row->KODE_RUANG) ? $row->KODE_RUANG : '',
						'namaRuang' => !empty($row->NAMA_RUANG) ? ($row->NAMA_RUANG) : '',
						'kodePegawai' => !empty($row->MST_PEGAWAI_MPG_KODE) ? $row->MST_PEGAWAI_MPG_KODE : '',
						'namaPegawai' => !empty($row->NAMA_PEGAWAI) ? $row->NAMA_PEGAWAI : '',
						'isResiden' => $row->IS_RESIDEN,
						'kodePegawaiResiden' => !empty($row->MST_PEG_RES_MPRES_KODE) ? $row->MST_PEG_RES_MPRES_KODE : '',
						'namaPegawaiResiden' => !empty($row->NAMA_RESIDEN) ? $row->NAMA_RESIDEN : '',
						'namaResidenManual' => $row->NAMA_RESIDEN_MANUAL,
						'jumlahLabu' => !empty($row->JUMLAH_LABU) ? $row->JUMLAH_LABU : '',
						'jumlahPermintaan' => !empty($row->TLABUDRH_JUMLAH_PERMINTAAN) ? $row->TLABUDRH_JUMLAH_PERMINTAAN : '',
						'keteranganReaktif' => !empty($row->TLABUDRH_KETERANGAN) ? $row->TLABUDRH_KETERANGAN : '',
						'keteranganDiagnosa' => !empty($row->TLABUDRH_KET_DIAG) ? $row->TLABUDRH_KET_DIAG : '',
						'statusVerif' => !empty($row->STATUS_VERIF) ? $row->STATUS_VERIF : '',
						'kodeStatusVerif' => $row->KODE_STATUS_VERIF,
						'noLabuDarah' => !empty($row->TLABUDRH_NO) ? $row->TLABUDRH_NO : '',
						'noWoLabu' => !empty($row->NO_WO_LABU) ? $row->NO_WO_LABU : '',
						'statusBatal' => $row->TLABUDRH_ISBATAL,
						'alasanBatal' => !empty($row->REF_ALASAN_RALS_KODE) ? $row->REF_ALASAN_RALS_KODE : '',
						'alasanBatalText' => !empty($row->RALS_NAMA) ? $row->RALS_NAMA : '',
						'keteranganBatal' => !empty($row->TLABUDRH_KET_BATAL) ? $row->TLABUDRH_KET_BATAL : '',
						'tanggalBatal' => !empty($row->TLABUDRH_BATALDATE) ? $row->TLABUDRH_BATALDATE : '',
						'userBatal' => !empty($row->TLABUDRH_USERBATAL) ? $row->TLABUDRH_USERBATAL : '',
						'keteranganPermintaan' => $row->TLABUDRH_KETERANGAN,
						'keteranganUptd' => $row->TLABUDRH_KETERANGAN_UPTD,
						'isWash' => !empty($row->TLABUDRH_IS_WASH) ? $row->TLABUDRH_IS_WASH : '',
						'kodeWash' => !empty($row->RJDRH_KODE_WASH) ? $row->RJDRH_KODE_WASH : '',
						'kodeIndikasiTransfusi' => !empty($row->REF_JNS_INDIK_TRANSF_RJIT_KODE) ? ($row->REF_JNS_INDIK_TRANSF_RJIT_KODE) : '',
						'namaIndikasiTransfusi' => !empty($row->RJIT_NAMA) ? ($row->RJIT_NAMA) : '',
						'satuan' => !empty($row->TLABUDRH_JNS_SATUAN_KANTONG) ? ($row->TLABUDRH_JNS_SATUAN_KANTONG) : '',
						'volume' => !empty($row->TLABUDRH_VOLUME_KANTONG) ? ($row->TLABUDRH_VOLUME_KANTONG) : '',
						'isCito' => !empty($row->TLABUDRH_IS_CITO) ? ($row->TLABUDRH_IS_CITO) : '',
						'jenisPemeriksaan' => !empty($row->TLABUDRH_JENIS_PEMERIKSAAN_DRH) ? ($row->TLABUDRH_JENIS_PEMERIKSAAN_DRH) : ''
					);
				}
				$idKunjAsal = $this->pelayanan_irna_model->getIdKunjNoregAsal($post['kode_kunjungan']);
				if ($idKunjAsal) {
					$db2 = $this->pelayanan_irna_model->getDataWOLabuDarah(array('kode_kunjungan' => $idKunjAsal['TKPAS_ID']));
					foreach ($db2->result() as $row2) {
						$response['dataWOLabuDarah'][] = array(
							// 'from' => 'pelayanan_irna',
							'idLabuDarah' => !empty($row2->TLABUDRH_ID) ? ($row2->TLABUDRH_ID) : '',
							'tanggalReg' => !empty($row2->TGL_REQ) ? ($row2->TGL_REQ) : '',
							'tanggalPakai' => !empty($row2->TGL_PAKAI) ? ($row2->TGL_PAKAI) : '',
							'rhesus' => !empty($row2->TLABUDRH_RHESUS) ? ($row2->TLABUDRH_RHESUS) : '',
							'kodeGoldar' => !empty($row2->REF_GOLDAR_RGD_KODE) ? ($row2->REF_GOLDAR_RGD_KODE) : '',
							'rhesusKonf' => !empty($row2->TLABUDRH_RHESUS_KONF) ? ($row2->TLABUDRH_RHESUS_KONF) : '',
							'kodeGoldarKonf' => !empty($row2->REF_GOLDAR_RGD_KODE_KONF) ? ($row2->REF_GOLDAR_RGD_KODE_KONF) : '',
							'kodeJenisDarah' => $row2->KODE_JENIS_DARAH,
							'namaJenisDarah' => !empty($row2->NAMA_JENIS_DARAH) ? $row2->NAMA_JENIS_DARAH : '',
							'kodeRuang' => !empty($row2->KODE_RUANG) ? $row2->KODE_RUANG : '',
							'namaRuang' => !empty($row2->NAMA_RUANG) ? ($row2->NAMA_RUANG) : '',
							'kodePegawai' => !empty($row2->MST_PEGAWAI_MPG_KODE) ? $row2->MST_PEGAWAI_MPG_KODE : '',
							'namaPegawai' => !empty($row2->NAMA_PEGAWAI) ? $row2->NAMA_PEGAWAI : '',
							'isResiden' => $row2->IS_RESIDEN,
							'kodePegawaiResiden' => !empty($row2->MST_PEG_RES_MPRES_KODE) ? $row2->MST_PEG_RES_MPRES_KODE : '',
							'namaPegawaiResiden' => !empty($row2->NAMA_RESIDEN) ? $row2->NAMA_RESIDEN : '',
							'namaResidenManual' => $row2->NAMA_RESIDEN_MANUAL,
							'jumlahLabu' => !empty($row2->JUMLAH_LABU) ? $row2->JUMLAH_LABU : '',
							'jumlahPermintaan' => !empty($row2->TLABUDRH_JUMLAH_PERMINTAAN) ? $row2->TLABUDRH_JUMLAH_PERMINTAAN : '',
							'keteranganReaktif' => !empty($row2->TLABUDRH_KETERANGAN) ? $row2->TLABUDRH_KETERANGAN : '',
							'keteranganDiagnosa' => !empty($row2->TLABUDRH_KET_DIAG) ? $row2->TLABUDRH_KET_DIAG : '',
							'statusVerif' => !empty($row2->STATUS_VERIF) ? $row2->STATUS_VERIF : '',
							'kodeStatusVerif' => 'z', //z: sebagai pembeda jika WO dari noreg asal
							'noLabuDarah' => !empty($row2->TLABUDRH_NO) ? $row2->TLABUDRH_NO : '',
							'noWoLabu' => !empty($row2->NO_WO_LABU) ? $row2->NO_WO_LABU : '',
							'statusBatal' => $row2->TLABUDRH_ISBATAL,
							'alasanBatal' => !empty($row2->REF_ALASAN_RALS_KODE) ? $row2->REF_ALASAN_RALS_KODE : '',
							'keteranganBatal' => !empty($row2->TLABUDRH_KET_BATAL) ? $row2->TLABUDRH_KET_BATAL : '',
							'tanggalBatal' => !empty($row2->TLABUDRH_BATALDATE) ? $row2->TLABUDRH_BATALDATE : '',
							'userBatal' => !empty($row2->TLABUDRH_USERBATAL) ? $row2->TLABUDRH_USERBATAL : '',
							'keteranganPermintaan' => $row2->TLABUDRH_KETERANGAN,
							'keteranganUptd' => $row2->TLABUDRH_KETERANGAN_UPTD,
							'isWash' => !empty($row2->TLABUDRH_IS_WASH) ? $row2->TLABUDRH_IS_WASH : '',
							'kodeWash' => !empty($row2->RJDRH_KODE_WASH) ? $row2->RJDRH_KODE_WASH : '',
							'kodeIndikasiTransfusi' => !empty($row2->REF_JNS_INDIK_TRANSF_RJIT_KODE) ? ($row2->REF_JNS_INDIK_TRANSF_RJIT_KODE) : '',
							'namaIndikasiTransfusi' => !empty($row2->RJIT_NAMA) ? ($row2->RJIT_NAMA) : '',
							'satuan' => !empty($row2->TLABUDRH_JNS_SATUAN_KANTONG) ? ($row2->TLABUDRH_JNS_SATUAN_KANTONG) : '',
							'volume' => !empty($row2->TLABUDRH_VOLUME_KANTONG) ? ($row2->TLABUDRH_VOLUME_KANTONG) : '',
							'isCito' => !empty($row2->TLABUDRH_IS_CITO) ? ($row2->TLABUDRH_IS_CITO) : '',
							'jenisPemeriksaan' => !empty($row2->TLABUDRH_JENIS_PEMERIKSAAN_DRH) ? ($row2->TLABUDRH_JENIS_PEMERIKSAAN_DRH) : ''
						);
					}
				}
			}else{
				$response['msg'] = 'Data tidak ditemukan.';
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
			$db = $this->pelayanan_irna_model->getDataSampleWOLabuDarah($post['kode_labu_darah']);
			if($db){
				foreach ($db->result() as $row) {
					$response['dataSampleWOLabuDarah'][] = array(
						'idLabuDarah' => !empty($row->TRANS_LABU_DRH_TLABUDRH_ID) ? ($row->TRANS_LABU_DRH_TLABUDRH_ID) : '',
						'idSample' => !empty($row->TSPLD_ID) ? $row->TSPLD_ID : '',
						'noSample' => !empty($row->TSPLD_NO_SAMPLE) ? $row->TSPLD_NO_SAMPLE : '',
						'tglAmbil' => !empty($row->TGL_AMBIL) ? $row->TGL_AMBIL : '',
						'statusVerif' => !empty($row->STATUS_VERIF) ? $row->STATUS_VERIF : '',
					);
				}
			}else{
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function cetak_surat_permintaan_komponen_darah($idLabuDarah = "") {
		if (empty($idLabuDarah)) {
			$idLabuDarah = !empty($_POST['kode_labu_darah']) ? $_POST['kode_labu_darah'] : '';
		}
		$resdata = $this->pelayanan_irna_model->getDataCetakRequestKomponenDarah($idLabuDarah);

		$kode_cetak = 'REQUEST_KOMPONEN_DARAH';
		$ipKomputerUser = $this->getIpKomputerUser($kode_cetak);
		$printer = $this->getKodePrinterByKodeCetakDok($ipKomputerUser, $kode_cetak, true);

		$boldOn = chr(27) . chr(69);
		$boldOff = chr(27) . chr(70);
		$line48 = chr(27) . chr(48); //Select 8 lines per inch
		$line50 = chr(27) . chr(50); //Select 6 lines per inch
		$line49 = chr(27) . chr(49); //Select 7/72 inch line spacing
		$line12 = chr(27) . chr(65) . chr(12); //Select n/72 inch line spacing (n=0..85)

		if (!empty($resdata)) {
			$nama_dokter = !empty($resdata->DOKTER) ? $resdata->DOKTER : '';
			$nama_ruang = !empty($resdata->RUANG) ? $resdata->RUANG : '';
			$nama_pasien = !empty($resdata->MPAS_NAMA) ? $resdata->MPAS_NAMA : '';
			$norm = !empty($resdata->TKPAS_NOMR) ? substr($resdata->TKPAS_NOMR, 0, 2) . '   ' . substr($resdata->TKPAS_NOMR, 2, 2) . '   ' . substr($resdata->TKPAS_NOMR, 4, 2) . '   ' . substr($resdata->TKPAS_NOMR, 6, 2) : '';
			$alamat_1 = !empty($resdata->MPAS_ALAMAT) ? $resdata->MPAS_ALAMAT : '';
			$alamat2[] = !empty($resdata->RKL_NAMA) ? $resdata->RKL_NAMA : '';
			$alamat2[] = !empty($resdata->RKC_NAMA) ? $resdata->RKC_NAMA : '';
			$alamat2[] = !empty($resdata->RKO_NAMA) ? $resdata->RKO_NAMA : '';
			$alamat_2 = implode(', ', $alamat2);
			$diagnosa = !empty($resdata->KODE_DIAGNOSA_UTAMA) ? $resdata->KODE_DIAGNOSA_UTAMA . '-' . $resdata->DIAGNOSA_UTAMA : $resdata->KODE_DIAGNOSA_MASUK . '-' . $resdata->DIAGNOSA_MASUK;
			$diagnosa_wrapped = wordwrap($diagnosa, 47, "\n     ");
			$tgl_lahir = !empty($resdata->TGL_LAHIR) ? $resdata->TGL_LAHIR : '';
			$birthDate = $resdata->TGL_LAHIR_REVERSE;
			$today = date("Y-m-d");

			$dateA = new DateTime($today);
			$dateB = new DateTime($birthDate);

			$dateDiff = $dateA->diff($dateB);
			$age = "{$dateDiff->y}th {$dateDiff->m}bl {$dateDiff->d}hr";

			if (!empty($printer['ip_printer'])) {
				$content = $this->_formatPrinter['clearBuffer'];
				$content .= $this->_formatPrinter['initialize'];
				$content .= chr(27) . chr(67) . chr(64); //Select page length in lines (n=1..127)

				$content .= $line50;
				$content .= str_repeat("\n", 12);
				$content .= str_repeat(" ", 12) . str_pad($nama_dokter, 24, ' ', STR_PAD_RIGHT) . str_repeat(" ", 11) . $nama_ruang;
				$content .= str_repeat("\n", 5);
				$content .= $boldOn;
				$content .= str_repeat(" ", 18) . $norm;
				$content .= $boldOff;
				$content .= str_repeat("\n", 2);
				$content .= str_repeat(" ", 17) . $nama_pasien;
				$content .= str_repeat("\n", 2);
				$content .= str_repeat(" ", 17) . $tgl_lahir . ", " . $age;
				$content .= str_repeat("\n", 2);
				$content .= str_repeat(" ", 17) . $alamat_1;
				$content .= "\n";
				$content .= str_repeat(" ", 17) . $alamat_2;
				$content .= str_repeat("\n", 3);
				$content .= str_repeat(" ", 5) . $diagnosa_wrapped;
				$content .= "\n";

				$content .= $this->_formatPrinter['formfeed'];

				$ret = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $content);
				$this->log_activity('cetak surat permintaan komponen darah', serialize($ret), $this->session->userdata('username'), 'Request Komponen Darah', 'Request Komponen Darah', $_SERVER['REMOTE_ADDR'], $ret);
				if ($ret) {
					$res = array('status' => 1, 'message' => 'Data berhasil dikirim ke printer. Tunggu printer mencetak.', 'queue' => '', 'content' => $content, 'ret' => $printer);
				} else {
					$res = array('status' => 0, 'message' => 'Data gagal dikirim ke printer! Harap hubungi administrator IT.', 'queue' => '');
				}
			} else {
				$res = array('status' => 0, 'message' => 'Konfigurasi printer salah! Harap hubungi administrator IT.', 'queue' => '');
			}
		} else {
			$res = array('status' => 0, 'message' => 'Data tidak ditemukan.', 'queue' => '');
		}
		echo json_encode($res);
	}

	public function load_list_distribusi_wo_labu_darah() {
		$response = array(
			'data' => array()
		);
		$post = $this->input->post();

		if (!empty($post['no_wo_labu_darah'])) {
			$data = $this->pelayanan_irna_model->dbGetDataDistribusiWOLabuDarah($post);
			if ($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
			}
		}
		echo json_encode($response);
	}

	public function load_mst_dokter_select2() {
		$response = array(
			'incomplete_result' => FALSE,
			'total_count' => 0,
			'items' => array(),
		);
		$get = $this->input->get();
		if (!empty($get['kode_posisi'])) {
			$start = 0;
			$start = intval($get['page']);
			if ($get['page'] !== '1') {
				$start = intval($get['page']) * intval($get['jml']);
			}
			$data_result = $this->pelayanan_irna_model->load_data_team_operasi($this->input->get());
			if ($data_result) {
				$data = $data_result->result_array();
				$data_page = array_slice($data, ($start - 1), $get['jml']);
				$response['total_count'] = count($data);
				foreach ($data_page as $value) {
					$response['items'][] = array(
						"id" => $value['KODE_PEGAWAI'],
						"text" => $value['NAMA_PEGAWAI'],
						"is_jadwal" => '0',//$value['IS_JADWAL'],
						"is_aktif_sip" => $value['IS_AKTIF_SIP'],
						"color" => '#00000'//$value['COLOR']
					);
				}
			} else {
				$response['items'] = array('id' => '', 'text' => 'tidak ada data yang cocok');
			}
		}
		echo json_encode($response);
	}

	public function load_jadwal_dokter() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['kode_pegawai']) && !empty($post['tgl'])) {
			$response['valid'] = false;
			$data_result = $this->pelayanan_irna_model->loadJadwalDokter($post);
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

	public function check_jadwal_team_operasi() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['tgl']) && (!empty($post['nama_pegawai_lengkap']) || !empty($post['kode_pegawai']))) {
			$response['valid'] = true;
			$dokter = $this->pelayanan_irna_model->load_data_team_operasi($post);
			if ($dokter) {
				$response['data'] = $dokter->result_array();
			} else {
				$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function cetak_label_sample_darah($idLabuDarah = "") {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$ip = $_SERVER['REMOTE_ADDR'];
		$kodeCetak = 'CETAK_SAMPEL_PERMINTAAN_DARAH';
		$printer = $this->getKodePrinterByKodeCetakDok($ip, $kodeCetak, true);
		if ($printer) {
			if (empty($idLabuDarah)) {
				$idLabuDarah = !empty($_POST['kode_labu_darah']) ? $_POST['kode_labu_darah'] : '';
			}
			$labuDarah = $this->pelayanan_irna_model->getDataCetakRequestKomponenDarah($idLabuDarah);
			$sampleWoLabuDarahs = $this->pelayanan_irna_model->getDataSampleWOLabuDarah($idLabuDarah)->result();
			if (!empty($sampleWoLabuDarahs)) {
				foreach ($sampleWoLabuDarahs as $sampleWoLabuDarah) {
					$content = '';
					$content .= 'SIZE 52 mm,25 mm' . "\n"; //ukuran kertas
					$content .= 'DIRECTION 1' . "\n";

					$content .= 'CLS' . "\n";
					$content .= 'TEXT 20,28,"0",0,10,10,"SOD:' . strval($sampleWoLabuDarah->TSPLD_NO_SAMPLE) . '"' . "\n";
					$content .= 'BARCODE 20,56,"128",70,0,0,2,2,"' . strval($sampleWoLabuDarah->TSPLD_NO_SAMPLE) . '"' . "\n";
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
			$response['msg'] = "Komputer yang digunakan (IP: $ip) belum terdaftar untuk melakukan cetak label.";
		}

		echo json_encode($response);
	}

	public function cetak_label_sample_darah_single($idLabuDarah = "", $noSampel = "") {
		$response = array(
			'status' => FALSE,
			'msg' => 'No. labu darah tidak ditemukan.'
		);

		$ip = $_SERVER['REMOTE_ADDR'];
		$kodeCetak = 'CETAK_SAMPEL_PERMINTAAN_DARAH';
		$printer = $this->getKodePrinterByKodeCetakDok($ip, $kodeCetak, true);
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

	public function cetak_spkd($idLabuDarah = "") {
		if ($idLabuDarah) {
			$this->load->library('pdf');
			$dataWoLabuDarah = $this->pelayanan_irna_model->getDataWoLabuDarahCetakSpkd($idLabuDarah);
			if($dataWoLabuDarah->num_rows() > 0) {
				$detailWo = $dataWoLabuDarah->row();
				$detailLabu = array();
				foreach($dataWoLabuDarah->result() as $i=>$rowLabu) {
					$rowLabu->NO = ($i + 1);
					$detailLabu[] = $rowLabu;
				}
				$rs = $this->pelayanan_irna_model->loadMstRs();
				$response = array(
					'detailWo' => $detailWo,
					'detailLabu' => $detailLabu,
					'rs' => $rs->row()
				);
				$this->load->view('pelayanan/view_cetak_pdf_spkd', $response);
			} else {
				echo 'Permintaan tidak ditemukan.';
			}
		} else {
			echo 'Parameter tidak valid. No. SPKD tidak boleh kosong.';
		}
	}

	public function load_goldar_rhesus() {
		$response = array(
			'data' => array()
		);
		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$data = $this->pelayanan_irna_model->getGoldarRhesus($post['kode_kunjungan']);
			if ($data->num_rows() > 0) {
				$response['data'] = $data->row_array();
			}
		}
		echo json_encode($response);
	}
	
	public function loadUnitTindakan($param = array()) {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		
		$post = $this->input->post();
		$data = $this->pelayanan_irna_model->getUnitTindakan($post);
		
		if ($data) {
			foreach ($data->result() as $row) {
				$response['data'][] = array(
					"id" => $row->MINS_KODE,
					"text" => $row->MINS_NAMA
				);
			}
		} else {
			$response['msg'] = 'Data tidak ditemukan';
		}
		
		echo json_encode($response);
	}

	public function get_diagnosa_utama() {
		$response = array(
			'data' => ''
		);

		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$data = $this->pelayanan_irna_model->getDiagnosaUtama($post);
			if($data) {
				$response['data'] = $data;
			}
		}

		echo json_encode($response);
	}

	public function checkDataOperasiAktif() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);

		$post = $this->input->post();

		if (!empty($post['norm']) && !empty($post['kode_kunjungan']) && !empty($post['data_operasi_kunjungan_lain'])) {
			$response['valid'] = true;
			$db = $this->pelayanan_irna_model->getDataOperasi($post);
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

	public function get_info_kamar_op() {
		$response = array(
			'valid' => TRUE,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$next_30_day = date('d-m-Y', strtotime($post['input_tanggal_awal']. ' + 30 days'));
		$response['search_date_awal'] = dateReverse($post['input_tanggal_awal']);
		$response['search_date_akhir'] = dateReverse($post['input_tanggal_akhir']);
		$response['next_30_day'] = dateReverse($next_30_day);
		$post['input_tanggal_akhir'] = $next_30_day;
		$data = $this->pelayanan_irna_model->getInfoKamarOp($post);

		if (isset($post['fast_track'])) {
			$data_ft = $this->pelayanan_irna_model->getInfoKamarOpFastTrack($post);
			if ($data_ft) {
				$response['data'] = array_merge($response['data'], $data_ft->result_array());
			}
		}

		if ($data) {
			$response['data'] = array_merge($response['data'], $data->result_array());
		}

		if (!empty($response['data'])) {
			$response['msg'] = 'Data ditemukan';
		} else {
			$response['valid'] = FALSE;
			$response['msg'] = 'Data tidak ditemukan';
		}

		echo json_encode($response);
	}

	public function validate_tgl_rencana_fast_track() {
		$response = array(
			'status' => FALSE,
			'is_beririsan_wo' => FALSE,
			'is_beririsan_ft' => FALSE,
			'is_lebih_quota' => FALSE,
			'msg' => ''
		);

		$post = $this->input->post();
		$html_msg = '';
		$totalOpFastTrack = 0;

		if (!empty($post['input_waktu_rencana_selesai_jft'])) {
			$array_rencana_operasi = array(
				'kamar_operasi' => $post['slct_kode_kamar_jft'],
				'tgl_awal' => $post['input_tgl_operasi_jft'] . ' ' . $post['input_jam_operasi_jft'],
				'tgl_akhir' => $post['input_tanggal_rencana_selesai_jft'] . ' ' . $post['input_jam_rencana_selesai_jft']
			);

			if (!empty($post['input_kode_transaksi_jft'])) {
				$array_rencana_operasi['kode_fast_track'] = $post['input_kode_transaksi_jft'];
			}

			$jadwalKamarOp = $this->pelayanan_irna_model->getJadwalKamarOperasi(Array('kamar_operasi' => $post['slct_kode_kamar_jft'], 'tanggal' => $post['input_tgl_operasi_jft']));

			if ($jadwalKamarOp) {
				$jadwalKamarOp = $jadwalKamarOp->row();
				$response['jadwal_kamar_op'] = $jadwalKamarOp;

				$maxWoOperasi = $jadwalKamarOp->MJKOPR_MAX_PASIEN;
				$jadwalOpFastTrack = $this->pelayanan_irna_model->get_by("TRANS_JADWAL_FAST_TRACK TJFT",
					"TJFT.TJFT_ISBATAL = '0' AND TJFT.MST_KAMAR_RAWAT_MKRWT_KODE = '" . $post['slct_kode_kamar_jft'] .
					"' AND TO_CHAR(TJFT.TJFT_TGL_RENCANA_OPR, 'DD-MM-YYYY') = '" . $post['input_tgl_operasi_jft'] . "' ", FALSE);
				if ($jadwalOpFastTrack) {
					$totalOpFastTrack = count($jadwalOpFastTrack);
				}
				$response['jadwal_op_fast_track'] = $jadwalKamarOp;
				if ((int)$maxWoOperasi < $totalOpFastTrack) {
					$response['is_lebih_quota'] = TRUE;
					$response['msg'] = 'Melebihi kuota hari ini.';
				} else {
					$woFt = $this->pelayanan_irna_model->checkJadwalOperasiFastTrack($array_rencana_operasi);

					if (!empty($woFt)) {
						foreach ($woFt as $ftKey => $ftVal) {
							$html_msg .= '<br>' . $ftVal->TGL_RENCANA_MULAI . ' - ' . $ftVal->TGL_RENCANA_SELESAI . ' ' . $ftVal->DOKTER_OPERATOR;
						}

						$response['jadwal'] = $woFt;
						$response['is_beririsan_ft'] = TRUE;
						$response['msg'] = 'Rencana Operasi Fast Track beririsan dengan jadwal yg sudah ada.' . $html_msg .
							'<br><br> Silahkan ubah jam rencana operasi diluar jadwal yang sudah terdaftar.';
					} else {
						$woOp = $this->pelayanan_irna_model->checkJadwalOperasi($array_rencana_operasi);
						if (!empty($woOp)) {
							foreach ($woOp as $opKey => $woVal) {
								$html_msg .= '<br>' . $woVal->TGL_RENCANA_MULAI . ' - ' . $woVal->TGL_RENCANA_SELESAI . ' ' . $woVal->DOKTER_OPERATOR;
							}
							$response['jadwal'] = $woFt;
							$response['is_beririsan_wo'] = TRUE;
							$response['msg'] = 'Rencana Operasi Fast Track beririsan dengan jadwal yg sudah ada.' . $html_msg .
								'<br><br> Apakah anda ingin tetap menyimpan jadwal operasi ?';
						} else {
							$response['status'] = TRUE;
						}
					}
				}
			} else {
				if (!empty($post['input_kode_transaksi_jft'])) {
					$response['status'] = TRUE;
				} else {
					$response['msg'] = 'Jadwal Kamar Operasi tidak ditemukan.';
				}
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan ulangi lagi.';
		}

		echo json_encode($response);
	}

	public function simpanTindakanFromKendali() {
		$response = array(
			'status' => FALSE,
			'msg' => '',
			'detailSimpan' => array()
		);
		$post = $this->input->post();
		if ($post['param']) {
			$statusLunas = $this->pelayanan_irna_model->cekStatusBayarLunas($post['kodeKunjungan']);
			if (!$statusLunas) {
				$simpan = $this->pelayanan_irna_model->saveTindakanKendali($post);
				if ($simpan) {
					$response['detailSimpan'] = $simpan;
					$flagError = TRUE;
					$msgs = '';
					foreach ($simpan as $value) {
						if (!$value['status']) {
							$flagError = FALSE;
							$msgs .= 'Kartu kendali ' . $value['idKendali'] . ' gagal disimpan.<br>' . $value['msg'] . '<br>';
						}
					}
					if ($flagError) {
						$response['status'] = TRUE;
						$response['msg'] = 'Kartu kendali berhasil disimpan.';
					} else {
						$response['status'] = FALSE;
						$response['msg'] = $msgs;
					}
				} else {
					$response['msg'] = 'Tidak ada tindakan yang disimpan';
				}
			} else {
				$response['msg'] = 'Ambil kartu kendali tidak tersimpan karena status pembayaran pasien sudah lunas. Silahkan konfirmasi kasa jika ada revisi. Terimakasih';
			}
		} else {
			$response['msg'] = 'Paramater yang dikirim tidak valid.';
		}
		echo json_encode($response);
	}
	public function loadKartuKendaliIrna() {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirimkan tidak valid. Tidak dapat memproses data kartu kendali",
			'data' => array()
		);
		$post = $this->input->post();
		if(!empty($post['kodeKunjungan'])) {
			$response = $this->pelayanan_irna_model->getKartuKendaliIrna($post);
		}
		echo json_encode($response);
	}

	public function cek_kartu_kendali_irna() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirimkan tidak valid. Tidak dapat memproses data kartu kendali'
		);
		$idKunjungan = $this->input->post('idKunjungan');
		if($idKunjungan) {
			$cek = $this->pelayanan_irna_model->cekKartuKendaliIrna($idKunjungan);
			if ($cek) {
				$response['status'] = FALSE;
				$response['msg'] = 'Terdapat tindakan pada Kartu Kendali Askep yang belum diambil.';
			} else {
				$response['status'] = TRUE;
				$response['msg'] = '';
			}
		}
		echo json_encode($response);
	}

	public function get_pelaksana_kendali_irna() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirimkan tidak valid.',
			'kartuKendali' => array(),
			'pelaksana' => array(),
			'formasi' => array(),
			'jenisSupervisi' => array()
		);
		$tkkdId = $this->input->post('tkkdId');
		$mproKode = $this->input->post('mproKode');
		if ($tkkdId) {
			$result = $this->pelayanan_irna_model->getPelaksanaKendaliIrna($tkkdId, $mproKode);
			if ($result) {
				$response['kartuKendali'] = $result['kartuKendali'];
				$response['pelaksana'] = $result['pelaksana'];
				$response['formasi'] = $result['formasi'];
			}
			if ($result['kartuKendali']['MPRO_KODE'] AND $result['kartuKendali']['MINS_KODE']) {
				$jenisSupervisi = $this->global_pelayanan_model->loadRefJenisSupervisi(array('kode_produk' => $result['kartuKendali']['MPRO_KODE'], 'kode_unit_instalasi' => $result['kartuKendali']['MINS_KODE']));
				if ($jenisSupervisi) {
					$response['jenisSupervisi'] = $jenisSupervisi->result_array();
				}				
			}
			if ($response['kartuKendali'] OR $response['pelaksana'] OR $response['formasi'] OR $response['jenisSupervisi']) {
				$response['status'] = TRUE;
				$response['msg'] = '';
			}
		}
		echo json_encode($response);
	}

	public function view_foto_visite_kendali() {
		$get = $this->input->get();
		$id = $get['id'];
		$kode_kunjungan = $get['kode_kunjungan'];
		$type = $get['type'];
		if ($kode_kunjungan != '' AND $id != '') {
			$dataKKD =  $this->pelayanan_irna_model->getKartuKendaliIrna(array('kodeKunjungan' => $kode_kunjungan, 'id' => $id));
			$namaFile =$dataKKD['data'][0]['FOTO_LOG'];
			if($type){
				if($type == 'wide'){
					$namaFile =$dataKKD['data'][0]['FOTO_LOG_2'];
				}
			}
			
			$tipeTindakan =$dataKKD['data'][0]['TIPE_TIND'];
			$fileType = strtolower(substr(strrchr($namaFile, "."), 1));
			if ($namaFile) {
				$dataServer = $this->pelayanan_irna_model->getSettingFtp('upload_log_foto_visite');
				if(strtoupper(ENVIRONMENT) != 'PRODUCTION'){
					$dataServer = $this->pelayanan_irna_model->getSettingFtp('upload_log_foto_visite_tes');
				}
				if($tipeTindakan !== '3'){
					$dataServer = $this->pelayanan_irna_model->getSettingFtp( 'upload_foto_kartu_kendali_dokter');
					if(strtoupper(ENVIRONMENT) != 'PRODUCTION'){
						$dataServer = $this->pelayanan_irna_model->getSettingFtp('upload_foto_kartu_kendali_dokter_test');
					}
				}
			
				$dataServer['SFSSERV_PASSWORD'] = str_replace('?', '%3F', $dataServer['SFSSERV_PASSWORD']);
				$dataServer['SFSSERV_PASSWORD'] = str_replace('#', '%23', $dataServer['SFSSERV_PASSWORD']);
				$url = "ftp://" . $dataServer['SFSSERV_USERNAME'] . ":" . $dataServer['SFSSERV_PASSWORD'] . "@" . $dataServer['SFSSERV_LOKASI_SERVER'] . "/" . $dataServer['SFSSERV_FOLDER'] . "/";
				$url .= $namaFile;
			    $content = file_get_contents($url);
			    if ($content) {
			    	if ($fileType == 'pdf') {
					    header('Content-Type: application/pdf');
			    	} else if ($fileType == 'png') {
					    header('Content-Type: image/png');
			    	} else if ($fileType == 'jpg' OR $fileType == 'jpeg') {
					    header('Content-Type: image/jpeg');
			    	} else if ($fileType == 'gif' ) {
					    header('Content-Type: image/gif');
			    	}
				    header('Content-Length: ' . strlen($content));
			    	header('Content-Disposition: inline; filename=""');
				    header('Cache-Control: private, max-age=0, must-revalidate');
				    header('Pragma: public');
				    ini_set('zlib.output_compression','0');
				    die($content);
			    } else {
					echo 'File tidak ditemukan.';
			    }
			} else {
				echo 'File tidak ditemukan.';
			}
		} else {
			echo 'Parameter tidak valid.';
		}
	}

	public function cek_formasi_pelaksana_tindakan_irna() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter yang dikirimkan tidak valid.'
		);
		$tkkdId = $this->input->post('tkkdId');
		$mproKode = $this->input->post('mproKode');
		if ($tkkdId AND $mproKode) {
			$cekFormasi = $this->pelayanan_irna_model->cekFormasiPelaksanaTindakanIrna($tkkdId, $mproKode);
			if ($cekFormasi['status']) {
				$response['status'] = TRUE;
				$response['msg'] = '';
			} else {
				$response['msg'] = $cekFormasi['msg'];
			}
		}
		// echo json_encode($response);
		echo json_encode($cekFormasi);
	}

        /**
         * <p>DAFTAR PAKET TINDAKAN</p>
         */
        function loadDataPaketTindakan() {
            
            $html = $this->pelayanan_irna_model->loadOptPaketTindakan($_POST);
            
            echo $html;
        }

        /**
         * <p>DATA DETAIL PAKET TINDAKAN</p>
         */
        function loadDetailPaket() {
            $response = array(
                'status' => TRUE,
                'data' => array(),
                'kodePaket' => '',
                'message' => ''
            );
            
            $cntAdj = 0;
            if ($_POST['cekAdj'] == '1') {
                $cntAdj = $this->pelayanan_irna_model->loadDataAdjustPaket($_POST['idKunj']);
            }
            $response['cntAdj'] = $cntAdj;
            
            if ($cntAdj == 0) {
                $data_result = $this->pelayanan_irna_model->loadDataDetailPaket($_POST);
                if ($data_result) {
                    $response['data'] = $data_result;
                    $response['namaPaket'] = $data_result[0]->NAMA_PAKET;
                } else {
                    $response['status'] = FALSE;
                    $response['message'] = 'Detail paket tidak ditemukan. Harap menghubungi ' . APP_AUTHOR . '.';
                }
            } else {
                $response['status'] = FALSE;
                $response['message'] = 'Paket tindakan tidak bisa diganti karena sudah dilakukan <b>adjust tagihan</b>. <br>Harap membatalkan adjust tagihan terlebih dahulu.';
                $response['kodePaket'] = $_POST['kodePaket'];
            }
            
            header('Content-Type: application/json');
            echo json_encode($response);
        }

        /**
         * <p>SIMPAN PAKET TINDAKAN</p>
         */
        function ubahPaketTindakan() {
            $response = array(
                'status' => FALSE,
                'message' => 'Harap melengkapi data paket terlebih dahulu.'
            );

            if (!empty($_POST['idKunj']) && !empty($_POST['kodePaket'])) {

                $cntAdj = $this->pelayanan_irna_model->loadDataAdjustPaket($_POST['idKunj']);
                if ($cntAdj > 0) {
                    $response['status'] = FALSE;
                    $response['message'] = 'Paket tindakan tidak bisa dihapus karena sudah dilakukan <b>adjust tagihan</b>. <br>Harap membatalkan adjust tagihan terlebih dahulu.';
                    $response['kodePaket'] = $_POST['kodePaket'];
                    echo json_encode($response); die();
                }
                
                $_POST['tambahTind'] = '0';
                $data_result = $this->pelayanan_irna_model->loadDataDetProdukPaket($_POST);
                if (count($data_result) > 0) {
                    $response['status'] = FALSE;
                    $response['message'] = 'Tindakan paket <b>sudah pernah diinputkan</b>. Harap membatalkan input tindakan paket terlebih dahulu.';
                    echo json_encode($response); die();
                }
                
                $idCek = ''; //cek mapping tindakan
                $this->db->select('MPTRCB_ID AS ID_MAP', FALSE);
                $this->db->from('map_paket_tind_rs_cb');
                $this->db->where('mst_paket_tind_rs_mptrs_kode', $_POST['kodePaket']);
                $this->db->where('ref_cara_bayar_rcb_kode', $_POST['caraBayar']);
                if ($_POST['kelasPaket'] != KELAS_PLY_SEMUA) {
                    $this->db->where("DECODE(REF_KELAS_RKLS_KODE,'" . KELAS_PLY_SEMUA . "',1,'" . $_POST['kelasPaket'] . "',1,0) = 1", NULL, FALSE);
                }
                $this->db->where('mptrcb_isaktif', '1');
                $this->db->where("MPTRCB_TANGGAL_AWAL <= TO_DATE('" . $_POST['tglReg'] . "','DD-MM-YYYY')");
                $this->db->where("MPTRCB_TANGGAL_AKHIR > TO_DATE('" . $_POST['tglReg'] . "','DD-MM-YYYY')");
                $query = $this->db->get()->result_array();
                foreach ($query as $val) {
                    $idCek = trim($val['ID_MAP']);
                }
                if (empty($idCek)) {
                    $response['message'] = 'Tidak ditemukan paket yang sesuai dengan kelas rawat. Harap menghubungi ' . APP_AUTHOR . '.';
                    echo json_encode($response); die();
                }
                
                $userid = $this->session->userdata('userid');
                if (!empty($_POST['kodePaketAsli'])) { //ada perubahan paket
                    $this->db->set('mst_pkt_tind_rs_mptrs_kd_ubah', $_POST['kodePaket']);
                    $this->db->set('map_pkt_tind_rs_mptrcb_id_ubah', $idCek);
                    $this->db->set('tkpas_user_ubah_paket', $userid, FALSE);
                    $this->db->set('tkpas_tgl_ubah_paket', "SYSDATE", FALSE);
                    $this->db->where('tkpas_id', $_POST['idKunj']);
                    $this->db->update('trans_kunj_pasien');
                    if ($this->db->affected_rows() == 0) {
                        $response['message'] = 'Data paket gagal disimpan. Harap menghubungi ' . APP_AUTHOR . '.';
                        echo json_encode($response); die();
                    } else {
                        $response['status'] = TRUE;
                        $response['message'] = 'Data paket berhasil disimpan.';
                    }
                } else { //paket dari reservasi
                    $this->db->set('mst_paket_tind_rs_mptrs_kode', $_POST['kodePaket']);
                    $this->db->set('map_pkt_tind_rs_mptrcb_id', $idCek);
                    $this->db->set('tkpas_is_pasien_paket_tind', '1');
                    $this->db->set('tkpas_userupdate', $userid, FALSE);
                    $this->db->set('tkpas_lastupdate', "SYSDATE", FALSE);
                    $this->db->where('tkpas_id', $_POST['idKunj']);
                    $this->db->update('trans_kunj_pasien');
                    
                    $response['status'] = TRUE;
                    $response['message'] = 'Data paket berhasil disimpan.';
                }
            }

            header('Content-Type: application/json');
            echo json_encode($response);
        }

        /**
         * <p>DAFTAR DETAIL PRODUK PAKET TINDAKAN</p>
         */
        function loadDetProdukPaket() {
            $response = array(
                'status' => TRUE,
                'data' => array(),
                'message' => ''
            );
            
            if (empty($_POST['idKunj'])) {
                $response['status'] = FALSE;
                $response['message'] = 'Silahkan melengkapi data kunjungan terlebih dahulu.';
                echo json_encode($response); die();
            }
            
            $_POST['tambahTind'] = '1';
            $data_result = $this->pelayanan_irna_model->loadDataDetProdukPaket($_POST);
            if ($data_result) {
                $response['data'] = $data_result;
            } else {
                $response['status'] = FALSE;
                
                $ply = '';
                $this->db->select('REF_JENIS_PELAYANAN_RJPLY_KODE AS PLY', FALSE);
                $this->db->from('trans_kunj_pasien');
                $this->db->where('tkpas_id', $_POST['idKunj'], FALSE);
                $query = $this->db->get()->result_array();
                foreach ($query as $val) {
                    $ply = $val['PLY'];
                }
                
                if ($ply == JNS_PLY_INAP) {
                    $response['message'] = 'Detail paket tidak ditemukan. Harap menambahkan tindakan secara manual.';
                } else {
                    $response['message'] = 'Detail paket tidak ditemukan. Harap menghubungi ' . APP_AUTHOR . '.';
                }
                
            }
            
            header('Content-Type: application/json');
            echo json_encode($response);
        }

	public function getTarifProduk() {
            $data = array(
                    'tarif' => NULL,
                    'klasifikasi' => NULL,
                    'kodeMapForm' => NULL,
                    'kodeMapNaker' => NULL,
                    'valid' => TRUE
            );
            $this->form_validation->set_rules('produk', 'Kode Produk', 'required');
            $this->form_validation->set_rules('isWna', 'Status WNA', 'required');
            $this->form_validation->set_rules('isCito', 'Cito', 'required');
            $this->form_validation->set_rules('kelas', 'Kelas', 'required');
            $this->form_validation->set_rules('waktu', 'Waktu mengambil tindakan', 'required');
            if ($this->form_validation->run() == TRUE) {
                $tarif = $this->pelayanan_irna_model->getTarifTindakan($_POST['produk'], $_POST['isWna'], $_POST['isCito'], $_POST['kelas'], $_POST['waktu']);
                if ($tarif != NULL) {
                    $data['tarif'] = intval($tarif);
                } else {
                    $data['tarif'] = NULL;
                }
                
                $data_produk = $this->global_pelayanan_model->load_general_mapping_by_produk(array('kode_produk' => $_POST['produk']));
                if ($data_produk) {
                    $data['klasifikasi'] = empty($data_produk->NAMA_KLASIFIKASI) ? '' : $data_produk->NAMA_KLASIFIKASI;
                    $data['kodeMapForm'] = empty($data_produk->KODE_MAP_FORMASI) ? '' : $data_produk->KODE_MAP_FORMASI;
                    $data['kodeMapNaker'] = empty($data_produk->KODE_MAP_TENAGA_KERJA) ? '' : $data_produk->KODE_MAP_TENAGA_KERJA;
                }
            } else {
                $data['valid'] = validation_errors();
            }
            
            echo json_encode($data);
	}

        /**
         * <p>HAPUS PAKET TINDAKAN</p>
         */
        function hapusPaketTindakan() {
            $response = array(
                'status' => FALSE,
                'message' => 'Harap melengkapi data paket terlebih dahulu.'
            );

            if (!empty($_POST['idKunj'])) {
                
                $cntAdj = $this->pelayanan_irna_model->loadDataAdjustPaket($_POST['idKunj']);
                if ($cntAdj > 0) {
                    $response['status'] = FALSE;
                    $response['message'] = 'Paket tindakan tidak bisa dihapus karena sudah dilakukan <b>adjust tagihan</b>. <br>Harap membatalkan adjust tagihan terlebih dahulu.';
                    $response['kodePaket'] = $_POST['kodePaket'];
                    echo json_encode($response); die();
                }
                
                $_POST['tambahTind'] = '0';
                $data_result = $this->pelayanan_irna_model->loadDataDetProdukPaket($_POST);
                if (count($data_result) > 0) {
                    $response['status'] = FALSE;
                    $response['message'] = 'Tindakan paket sudah pernah diinputkan. Harap membatalkan input tindakan paket terlebih dahulu.';
                    echo json_encode($response); die();
                }
                
                $userid = $this->session->userdata('userid');
                $this->db->set('mst_pkt_tind_rs_mptrs_kd_ubah', "NULL", FALSE);
                $this->db->set('map_pkt_tind_rs_mptrcb_id_ubah', "NULL", FALSE);
                $this->db->set('tkpas_user_ubah_paket', "NULL", FALSE);
                $this->db->set('tkpas_tgl_ubah_paket', "NULL", FALSE);
                $this->db->set('mst_paket_tind_rs_mptrs_kode', "NULL", FALSE);
                $this->db->set('map_pkt_tind_rs_mptrcb_id', "NULL", FALSE);
                $this->db->set('tkpas_is_pasien_paket_tind', '0');
                $this->db->set('tkpas_userupdate', $userid, FALSE);
                $this->db->set('tkpas_lastupdate', "SYSDATE", FALSE);
                $this->db->where('tkpas_id', $_POST['idKunj']);
                $this->db->update('trans_kunj_pasien');
                if ($this->db->affected_rows() == 0) {
                    $response['message'] = 'Data paket gagal dihapus. Harap menghubungi ' . APP_AUTHOR . '.';
                    echo json_encode($response); die();
                } else {
                    $response['status'] = TRUE;
                    $response['message'] = 'Data paket berhasil dihapus.';
                }
                
            }

            header('Content-Type: application/json');
            echo json_encode($response);
        }

    function insertAmbilWoLabuDarah(){
    	$new_data_trans = array(
			'TRANS_LABU_DARAH_TLABUDRH_ID' => $this->input->post('tlabudrh_id'),
			'TAWLD_JML_RENCANA_AMBIL' => $this->input->post('jml_rencana_ambil')
		);
		$tlabudrh_id = $this->input->post('tlabudrh_id');
		$tgl_ambil = $this->input->post('tgl_rencana_ambil');
		$jml_ambil = $this->input->post('jml_rencana_ambil');
		if ($this->pelayanan_irna_model->insertAmbilWoLabuDarah($new_data_trans, $tgl_ambil, $tlabudrh_id, $jml_ambil)) {
			echo '1';
		} else {
			echo '0';
		}
    }

    function getJmlRencanaAmbil($tlabudrh_id){
    	$result = $this->pelayanan_irna_model->getJmlRencanaAmbil($tlabudrh_id);
    	$response['history'] = $result;
    	if ($result['TAWLD_JML_RENCANA_AMBIL']) {
    		$response['jumlah'] = $result['TAWLD_JML_RENCANA_AMBIL'];
    	} else {
    		$response['jumlah'] = 0;
    	}
    	header('Content-Type: application/json');
        echo json_encode($response);
    }

	function loadRuangOrderOP() {
		$post = $this->input->post();
		$dataRuang = array();

		$data = $this->pelayanan_irna_model->getAllRuangOperasi($post);
		foreach ($data->result() as $row) {
			$dataRuang[] = array(
				'kodeRuang' => $row->MSR_KODE,
				'namaRuang' => $row->MSR_NAMA
			);
		}

		echo json_encode($dataRuang);
	}
}
