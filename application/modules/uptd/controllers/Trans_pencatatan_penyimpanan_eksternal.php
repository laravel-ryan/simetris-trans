<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_pencatatan_penyimpanan_eksternal extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model(array('uptd/trans_pencatatan_penyimpanan_eksternal_model'));
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$data['title'] = 'UPTD - PENYIMPANAN DISTRIBUSI EKSTERNAL';
		$data['option_petugas'] = $this->get_option_petugas();
		$data['option_master_penyimpanan_aktif'] = $this->get_option_master_penyimpanan(FALSE);
		$data['option_master_penyimpanan_all'] = $this->get_option_master_penyimpanan(TRUE);
		$data['option_jenis_darah'] = $this->get_option_jenis_darah();
		$this->render('uptd/view_trans_pencatatan_penyimpanan_eksternal', $data, $this->menu, FALSE);
	}
	function get_option_petugas() {
		$petugas = $this->trans_pencatatan_penyimpanan_eksternal_model->get_petugas();
		$string_petugas = '<option value="">...</option>';
		foreach ($petugas as $row) {
			$string_petugas .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_petugas;
	}
	function get_option_master_penyimpanan($all = TRUE) {
		$master_penyimpanan = $this->trans_pencatatan_penyimpanan_eksternal_model->get_master_penyimpanan();
		$string_master_penyimpanan = '<option value="">...</option>';
		foreach ($master_penyimpanan as $row) {
			if ($all OR $row['status_kode'] == '1') {
				$string_master_penyimpanan .= '<option value="' . $row['alat_kode'] . '">' . $row['alat'] . '</option>';
			}
		}
		return $string_master_penyimpanan;
	}
	function get_option_jenis_darah() {
		$jenis_darah = $this->trans_pencatatan_penyimpanan_eksternal_model->get_jenis_darah();
		$string_jenis_darah = '<option value="">...</option>';
		foreach ($jenis_darah as $row) {
			$string_jenis_darah .= '<option value="' . $row['kode'] . '">' . $row['nama'] . '</option>';
		}
		return $string_jenis_darah;
	}
	public function simpan_pencatatan() {
		$response = array(
			'status' => FALSE,
			'id' => '',
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['pencatatan']['petugas'])) {
			$response['msg'] = 'Petugas tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		if (empty($post['pencatatan']['tempat_penyimpanan'])) {
			$response['msg'] = 'Tempat penyimpanan tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$simpan = $this->trans_pencatatan_penyimpanan_eksternal_model->simpan_pencatatan($post);
		if ($simpan['status']) {
			$response['status'] = TRUE;
			$response['id'] = $simpan['id'];
			$response['msg'] = 'Berhasil simpan pencatatan.';
		} else {
			$response['msg'] = 'Gagal simpan database.';
		}
		echo json_encode($response);
	}
	public function get_pencatatan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['noreg_pencatatan']) AND empty($post['no_barcode']) AND empty($post['no_kantong']) AND (empty($post['waktu_pencatatan_awal']) OR empty($post['waktu_pencatatan_akhir']))) {
			$response['msg'] = 'Pencarian tanpa noreg pencatatan / barcode / no. kantong harus memasukkan tanggal pencatatan.';
			echo json_encode($response);
			return FALSE;
		}
		$data_pencatatan = $this->trans_pencatatan_penyimpanan_eksternal_model->get_pencatatan($post);
		if (!empty($data_pencatatan)) {
			$response['status'] = TRUE;
			$response['data'] = $data_pencatatan;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data.';
		}
		echo json_encode($response);
	}
	public function get_detail_pencatatan() {
		$response = array(
			'status_pencatatan' => FALSE,
			'data_pencatatan' => array(),
			'status_kantong' => FALSE,
			'data_kantong' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$id = $this->input->post('id');
		if (empty($id)) {
			echo json_encode($response);
			return FALSE;
		}
		$data_pencatatan = $this->trans_pencatatan_penyimpanan_eksternal_model->get_pencatatan_detail($id);
		if (!empty($data_pencatatan)) {
			$response['status_pencatatan'] = TRUE;
			$response['data_pencatatan'] = $data_pencatatan;
			$response['msg'] = '';

			$data_kantong = $this->trans_pencatatan_penyimpanan_eksternal_model->get_pencatatan_list_kantong($id);
			if (!empty($data_kantong)) {
				foreach ($data_kantong as $key => $kantong) {
					$data_kantong[$key]['volume'] = filter_var($kantong['volume'], FILTER_SANITIZE_NUMBER_INT);
					$data_kantong[$key]['sifilis_sco'] = $kantong['sifilis_sco'] ? (float) $kantong['sifilis_sco'] : '-';
					$data_kantong[$key]['hbsag_sco'] = $kantong['hbsag_sco'] ? (float) $kantong['hbsag_sco'] : '-';
					$data_kantong[$key]['hcv_sco'] = $kantong['hcv_sco'] ? (float) $kantong['hcv_sco'] : '-';
					$data_kantong[$key]['hiv_sco'] = $kantong['hiv_sco'] ? (float) $kantong['hiv_sco'] : '-';
					$data_kantong[$key]['nat_sco'] = $kantong['nat_sco'] ? (float) $kantong['nat_sco'] : '-';
				}
				$response['data_kantong'] = $data_kantong;
				$response['status_kantong'] = TRUE;
			}
		} else {
			$response['msg'] = 'Tidak ditemukan data.';
		}
		echo json_encode($response);
	}
	public function get_detail_labu_pencatatan() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$no_barcode = $this->input->post('no_barcode');
		if (!empty($no_barcode)) {
			$data_pengecekan = $this->trans_pencatatan_penyimpanan_eksternal_model->cek_barcode_all($no_barcode);
			if (empty($data_pengecekan)) {
				$response['msg'] = 'Kantong tidak ditemukan.';
				echo json_encode($response);
				return FALSE;
			}
			if (empty($data_pengecekan['is_release'])) {
				$response['msg'] = 'Kantong belum memiliki status <b>Release</b>.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_crossmatch_goldar'])) {
				$response['msg'] = 'Kantong sudah dilakukan crossmatch';
				if (!empty($data_pengecekan['lembar_cross_goldar']) OR !empty($data_pengecekan['wo_cross_goldar'])) {
					$response['msg'] .= ' dengan';
				}
				$arr_alasan = array();
				if (!empty($data_pengecekan['lembar_cross_goldar'])) {
					$arr_alasan[] = ' Lembar Kerja <b>' . $data_pengecekan['lembar_cross_goldar'] . '</b>';
				}
				if (!empty($data_pengecekan['wo_cross_goldar'])) {
					$arr_alasan[] = ' No. Permintaan <b>' . $data_pengecekan['wo_cross_goldar'] . '</b>';
				}
				if (!empty($arr_alasan)) {
					$response['msg'] .= implode(' dan', $arr_alasan);
				}
				$response['msg'] .= '.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_crossmatch_serasi'])) {
				$response['msg'] = 'Kantong sudah dilakukan crossmatch';
				if (!empty($data_pengecekan['lembar_cross_serasi']) OR !empty($data_pengecekan['wo_cross_serasi'])) {
					$response['msg'] .= ' dengan';
				}
				$arr_alasan = array();
				if (!empty($data_pengecekan['lembar_cross_serasi'])) {
					$arr_alasan[] = ' Lembar Kerja <b>' . $data_pengecekan['lembar_cross_serasi'] . '</b>';
				}
				if (!empty($data_pengecekan['wo_cross_serasi'])) {
					$arr_alasan[] = ' No. Permintaan <b>' . $data_pengecekan['wo_cross_serasi'] . '</b>';
				}
				if (!empty($arr_alasan)) {
					$response['msg'] .= implode(' dan', $arr_alasan);
				}
				$response['msg'] .= '.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_distribusi'])) {
				$response['msg'] = 'Kantong sudah dilakukan distribusi';
				if (!empty($data_pengecekan['no_distribusi']) OR !empty($data_pengecekan['wo_distribusi'])) {
					$response['msg'] .= ' dengan';
				}
				$arr_alasan = array();
				if (!empty($data_pengecekan['no_distribusi'])) {
					$arr_alasan[] = ' No. Distribusi <b>' . $data_pengecekan['no_distribusi'] . '</b>';
				}
				if (!empty($data_pengecekan['wo_distribusi'])) {
					$arr_alasan[] = ' No. Permintaan <b>' . $data_pengecekan['wo_distribusi'] . '</b>';
				}
				if (!empty($arr_alasan)) {
					$response['msg'] .= implode(' dan', $arr_alasan);
				}
				$response['msg'] .= '.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_kirim_eksternal'])) {
				$response['msg'] = 'Kantong telah dikirim eksternal';
				if (!empty($data_pengecekan['no_bol'])) {
					$response['msg'] .= ' dengan No. BOL <b>' . $data_pengecekan['no_bol'] . '</b>';
				}
				$response['msg'] .= '.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_distribusi_eksternal'])) {
				$response['msg'] = 'Kantong telah didistribusikan eksternal';
				if (!empty($data_pengecekan['box_barcode'])) {
					$response['msg'] .= ' dengan No. Box Barcode <b>' . $data_pengecekan['box_barcode'] . '</b>';
				}
				$response['msg'] .= '.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_pencatatan_eksternal'])) {
				$response['msg'] = 'Kantong telah disimpan';
				if (!empty($data_pengecekan['noreg_pencatatan'])) {
					$response['msg'] .= ' dengan Noreg Pencatatan <b>' . $data_pengecekan['noreg_pencatatan'] . '</b>';
				}
				$response['msg'] .= '.';
				echo json_encode($response);
				return FALSE;
			}
			$data_cut_off = $this->trans_pencatatan_penyimpanan_eksternal_model->get_cut_off();
			if (!empty($data_pengecekan['is_cut_off_tanggal'])) {
				$response['msg'] = 'Tanggal aftap (<b>' . $data_pengecekan['tgl_aftap'] . '</b>) lebih dari tanggal cut off (<b>' . $data_cut_off['cut_off_tanggal'] . '</b>).';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_cut_off_jenis_darah'])) {
				$response['msg'] = 'Kantong darah berjenis <b>' . $data_pengecekan['jenis_darah'] . '</b>.';
				$response['msg'] .= '<br>Jenis darah yang diperbolehkan hanya <b>'. $data_cut_off['cut_off_jenis_darah_nama'] . '</b>.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_cut_off_volume'])) {
				$string_keterangan_volume = '';
				if (!empty($data_cut_off['cut_off_volume_min']) AND !empty($data_cut_off['cut_off_volume_max'])) {
					$string_keterangan_volume = 'antara ' . $data_cut_off['cut_off_volume_min'] . ' dan ' . $data_cut_off['cut_off_volume_max'];
				} else if (!empty($data_cut_off['cut_off_volume_min'])) {
					$string_keterangan_volume = 'lebih dari ' . $data_cut_off['cut_off_volume_min'];
				} else if (!empty($data_cut_off['cut_off_volume_max'])) {
					$string_keterangan_volume = 'kurang dari ' . $data_cut_off['cut_off_volume_max'];
				}
				$response['msg'] = 'Kantong darah memiliki volume <b>' . $data_pengecekan['volume'] . '</b>.<br>Volume yang diperbolehkan <b>' . $string_keterangan_volume . '</b>.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_cut_off_is_nat'])) {
				$response['msg'] = 'Kantong darah <b>tidak memiliki hasil</b> pada pemeriksaan NAT atau memiliki <b>hasil Reaktif</b>.';
				echo json_encode($response);
				return FALSE;
			}
			if (!empty($data_pengecekan['is_cut_off_is_not_expired'])) {
				$response['msg'] = 'Kantong telah expired';
				if (!empty($data_pengecekan['tgl_expired'])) {
					$response['msg'] .= ' pada <b>' . $data_pengecekan['tgl_expired'] . '</b>';
				}
				$response['msg'] .= '.';
				echo json_encode($response);
				return FALSE;
			}
			$data_detail = $this->trans_pencatatan_penyimpanan_eksternal_model->get_detail_barcode($no_barcode);
			if (!empty($data_detail)) {
				$data_detail['volume'] = filter_var($data_detail['volume'], FILTER_SANITIZE_NUMBER_INT);
				$data_detail['sifilis_sco'] = $data_detail['sifilis_sco'] ? (float) $data_detail['sifilis_sco'] : '-';
				$data_detail['hbsag_sco'] = $data_detail['hbsag_sco'] ? (float) $data_detail['hbsag_sco'] : '-';
				$data_detail['hcv_sco'] = $data_detail['hcv_sco'] ? (float) $data_detail['hcv_sco'] : '-';
				$data_detail['hiv_sco'] = $data_detail['hiv_sco'] ? (float) $data_detail['hiv_sco'] : '-';
				$data_detail['nat_sco'] = $data_detail['nat_sco'] ? (float) $data_detail['nat_sco'] : '-';
				$response['status'] = TRUE;
				$response['data'] = $data_detail;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Tidak ditemukan data.';
			}
		}
		echo json_encode($response);
	}
	public function download_pencatatan() {
		$id = $this->input->post('id');
		$data_pencatatan = $this->trans_pencatatan_penyimpanan_eksternal_model->get_pencatatan_detail($id);
		if (!empty($data_pencatatan)) {
			$this->load->library('excel');
			$filename = 'data_pencatatan.xls';
			$styleArrayBorder = array(
				'borders' => array(
					'allborders' => array(
						'style' => PHPExcel_Style_Border::BORDER_THIN
					)
				)
			);
			$styleArrayAlignment = array(
				'alignment' => array(
					'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
				)
			);
			$this->excel->getActiveSheet()->setCellValue('B1', 'DATA PENCATATAN');
			$this->excel->getActiveSheet()->getStyle('B1')->getFont()->setBold(true);

			$this->excel->getActiveSheet()->setCellValue('B3', 'Waktu Pencatatan');
			$this->excel->getActiveSheet()->setCellValue('C3', $data_pencatatan['waktu_pencatatan']);
			$this->excel->getActiveSheet()->setCellValue('B4', 'Noreg Pencatatan');
			$this->excel->getActiveSheet()->setCellValue('C4', $data_pencatatan['noreg_pencatatan']);
			$this->excel->getActiveSheet()->setCellValue('B5', 'Petugas');
			$this->excel->getActiveSheet()->setCellValue('C5', $data_pencatatan['petugas']);
			$this->excel->getActiveSheet()->setCellValue('B6', 'Penyimpanan');
			$this->excel->getActiveSheet()->setCellValue('C6', $data_pencatatan['tempat_penyimpanan']);
			$this->excel->getActiveSheet()->setCellValue('B7', 'No. Rak');
			$this->excel->getActiveSheet()->setCellValue('C7', $data_pencatatan['no_rak']);
			$this->excel->getActiveSheet()->setCellValue('B8', 'No. Baris');
			$this->excel->getActiveSheet()->setCellValue('C8', $data_pencatatan['no_baris']);

			$this->excel->getActiveSheet()->setCellValue('A10', 'NO.');
			$this->excel->setActiveSheetIndex(0)->mergeCells('A10:A11');
			$this->excel->getActiveSheet()->setCellValue('B10', 'NO. BARCODE');
			$this->excel->setActiveSheetIndex(0)->mergeCells('B10:B11');
			$this->excel->getActiveSheet()->setCellValue('C10', 'NO. KANTONG');
			$this->excel->setActiveSheetIndex(0)->mergeCells('C10:C11');
			$this->excel->getActiveSheet()->setCellValue('D10', 'GOLDAR');
			$this->excel->setActiveSheetIndex(0)->mergeCells('D10:D11');
			$this->excel->getActiveSheet()->setCellValue('E10', 'TANGGAL AFTAP');
			$this->excel->setActiveSheetIndex(0)->mergeCells('E10:F10');
			$this->excel->getActiveSheet()->setCellValue('E11', 'DD-MM-YYYY');
			$this->excel->getActiveSheet()->setCellValue('F11', 'YYYY-MM-DD');
			$this->excel->getActiveSheet()->setCellValue('G10', 'TANGGAL EXPIRED');
			$this->excel->setActiveSheetIndex(0)->mergeCells('G10:H10');
			$this->excel->getActiveSheet()->setCellValue('G11', 'DD-MM-YYYY');
			$this->excel->getActiveSheet()->setCellValue('H11', 'YYYY-MM-DD');
			$this->excel->getActiveSheet()->setCellValue('I10', 'JENIS');
			$this->excel->setActiveSheetIndex(0)->mergeCells('I10:I11');
			$this->excel->getActiveSheet()->setCellValue('J10', 'VOLUME');
			$this->excel->setActiveSheetIndex(0)->mergeCells('J10:J11');
			$this->excel->getActiveSheet()->setCellValue('K10', 'SIFILIS');
			$this->excel->setActiveSheetIndex(0)->mergeCells('K10:L10');
			$this->excel->getActiveSheet()->setCellValue('K11', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('L11', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('M10', 'HBSAG');
			$this->excel->setActiveSheetIndex(0)->mergeCells('M10:N10');
			$this->excel->getActiveSheet()->setCellValue('M11', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('N11', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('O10', 'HCV');
			$this->excel->setActiveSheetIndex(0)->mergeCells('O10:P10');
			$this->excel->getActiveSheet()->setCellValue('O11', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('P11', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('Q10', 'HIV');
			$this->excel->setActiveSheetIndex(0)->mergeCells('Q10:R10');
			$this->excel->getActiveSheet()->setCellValue('Q11', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('R11', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('S10', 'NAT');
			$this->excel->setActiveSheetIndex(0)->mergeCells('S10:T10');
			$this->excel->getActiveSheet()->setCellValue('S11', 'S/CO');
			$this->excel->getActiveSheet()->setCellValue('T11', 'HASIL');
			$this->excel->getActiveSheet()->setCellValue('U10', 'DISTRIBUSI');
			$this->excel->setActiveSheetIndex(0)->mergeCells('U10:U11');
			$this->excel->getActiveSheet()->setCellValue('V10', 'BOX BARCODE');
			$this->excel->setActiveSheetIndex(0)->mergeCells('V10:V11');
			$this->excel->getActiveSheet()->setCellValue('W10', 'PENGIRIMAN');
			$this->excel->setActiveSheetIndex(0)->mergeCells('W10:W11');
			$this->excel->getActiveSheet()->setCellValue('X10', 'NO. BOL');
			$this->excel->setActiveSheetIndex(0)->mergeCells('X10:X11');

			$this->excel->getActiveSheet()
					->getStyle('A10:X11')
					->getAlignment()
					->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$this->excel->getActiveSheet()
					->getStyle('A10:X11')
					->getAlignment()
					->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			$this->excel->getActiveSheet()->getStyle('A10:X11')->getFont()->setBold(true);

			$data_kantong = $this->trans_pencatatan_penyimpanan_eksternal_model->get_pencatatan_list_kantong($id);
			$baris = 11;
			if (!empty($data_kantong)) {
				foreach ($data_kantong as $key => $kantong) {
					$baris++;
					$this->excel->getActiveSheet()->setCellValueExplicit('A' . $baris, (float) ($key + 1));
					$this->excel->getActiveSheet()->setCellValueExplicit('B' . $baris, $kantong['no_barcode'], PHPExcel_Cell_DataType::TYPE_STRING);
					$this->excel->getActiveSheet()->setCellValueExplicit('C' . $baris, $kantong['no_kantong'], PHPExcel_Cell_DataType::TYPE_STRING);
					$this->excel->getActiveSheet()->setCellValueExplicit('D' . $baris, $kantong['goldar']);
					$this->excel->getActiveSheet()->setCellValueExplicit('E' . $baris, $kantong['tgl_aftap']);
					$this->excel->getActiveSheet()->setCellValueExplicit('F' . $baris, $kantong['tgl_aftap_sort']);
					$this->excel->getActiveSheet()->setCellValueExplicit('G' . $baris, $kantong['tgl_expired']);
					$this->excel->getActiveSheet()->setCellValueExplicit('H' . $baris, $kantong['tgl_expired_sort']);
					$this->excel->getActiveSheet()->setCellValueExplicit('I' . $baris, $kantong['jenis_lengkap']);
					$this->excel->getActiveSheet()->setCellValueExplicit('J' . $baris, (float) (filter_var($kantong['volume'], FILTER_SANITIZE_NUMBER_INT)));
					$this->excel->getActiveSheet()->setCellValueExplicit('K' . $baris, $kantong['sifilis_sco'] ? number_format((float)$kantong['sifilis_sco'], 2, '.', '') : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('L' . $baris, $kantong['sifilis_hasil'] ? $kantong['sifilis_hasil'] : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('M' . $baris, $kantong['hbsag_sco'] ? number_format((float)$kantong['hbsag_sco'], 2, '.', '') : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('N' . $baris, $kantong['hbsag_hasil'] ? $kantong['hbsag_hasil'] : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('O' . $baris, $kantong['hcv_sco'] ? number_format((float)$kantong['hcv_sco'], 2, '.', '') : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('P' . $baris, $kantong['hcv_hasil'] ? $kantong['hcv_hasil'] : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('Q' . $baris, $kantong['hiv_sco'] ? number_format((float)$kantong['hiv_sco'], 2, '.', '') : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('R' . $baris, $kantong['hiv_hasil'] ? $kantong['hiv_hasil'] : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('S' . $baris, $kantong['nat_sco'] ? number_format((float)$kantong['nat_sco'], 2, '.', '') : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('T' . $baris, $kantong['nat_hasil'] ? $kantong['nat_hasil'] : '-');
					$this->excel->getActiveSheet()->setCellValueExplicit('U' . $baris, $kantong['status_distribusi']);
					$this->excel->getActiveSheet()->setCellValueExplicit('V' . $baris, $kantong['box_barcode']);
					$this->excel->getActiveSheet()->setCellValueExplicit('W' . $baris, $kantong['status_pengiriman']);
					$this->excel->getActiveSheet()->setCellValueExplicit('X' . $baris, $kantong['no_bol']);
				}
			}

			$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('V')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('W')->setAutoSize(true);
			$this->excel->getActiveSheet()->getColumnDimension('X')->setAutoSize(true);

			$this->excel->getActiveSheet()->setCellValueExplicit('B' . ($baris + 2), 'Tanggal Download: ' . Date('d-m-Y h:m:s'));
			$this->excel->getActiveSheet()->setCellValueExplicit('B' . ($baris + 3), 'Petugas: ' . $this->session->userdata('fullname'));

			header('Set-Cookie: fileDownload=true; path=/');
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment;filename="' . $filename . '"');
			header('Cache-Control: max-age=0');
			$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
			$objWriter->save('php://output');
			exit;
		}
	}
	public function validasi_password() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid'
		);
		$password = $this->input->post('password');
		if (empty($password)) {
			$response['msg'] = 'Password tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$cek_password = $this->trans_pencatatan_penyimpanan_eksternal_model->cek_password($password);
		if ($cek_password) {
			$response['status'] = TRUE;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Password salah.';
		}
		echo json_encode($response);
	}
	public function simpan_cut_off() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		$simpan = $this->trans_pencatatan_penyimpanan_eksternal_model->simpan_cut_off($post);
		if ($simpan) {
			$response['status'] = TRUE;
			$response['data'] = $this->trans_pencatatan_penyimpanan_eksternal_model->get_cut_off();
			$response['msg'] = 'Cut off berhasil disimpan.';
		} else {
			$response['msg'] = 'Gagal simpan pada database.';
		}
		echo json_encode($response);
	}
	public function get_cut_off() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$data = $this->trans_pencatatan_penyimpanan_eksternal_model->get_cut_off();
		if (!empty($data)) {
			$response['status'] = TRUE;
			$response['data'] = $data;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data cut off.';
		}
		echo json_encode($response);
	}
}