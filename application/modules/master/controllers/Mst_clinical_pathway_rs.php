<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_clinical_pathway_rs extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->model(array('master/mst_clinical_pathway_rs_model'));
		$this->menu['top_menu'] = TRUE;
	}
	public function index() {
		$data['title'] = 'MASTER - MASTER CLINICAL PATHWAY RS';
		$this->render('master/view_mst_clinical_pathway_rs', $data, $this->menu, FALSE);
	}
	public function get_mst_clinical_pathway_rs() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		$data = $this->mst_clinical_pathway_rs_model->get_mst_clinical_pathway_rs($post);
		if (!empty($data)) {
			$response['status'] = TRUE;
			$response['data'] = $data;
			if (!empty($post['mcprs_kode'])) {
				$response['data']['list_icd10_inklusi'] = $this->mst_clinical_pathway_rs_model->get_icd10_inklusi($post['mcprs_kode']);
				$response['data']['list_icd9cm_inklusi'] = $this->mst_clinical_pathway_rs_model->get_icd9cm_inklusi($post['mcprs_kode']);
			}
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan data Master Clinical Pathway RS.';
		}
		echo json_encode($response);
	}
	public function detail_mst_clinical_pathway_rs() {
		$response = array(
			'status' => FALSE,
			'data_detail' => array(),
			'data_icd10_inklusi' => array(),
			'data_icd9cm_inklusi' => array(),
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['mcprs_kode'])) {
			echo json_encode($response);
			return FALSE;
		}
		$data_detail = $this->mst_clinical_pathway_rs_model->get_mst_clinical_pathway_rs($post);
		if (!empty($data_detail)) {
			$response['status'] = TRUE;
			$response['data_detail'] = $data_detail;
			$response['msg'] = '';
			$response['data_icd10_inklusi'] = $this->mst_clinical_pathway_rs_model->get_icd10_inklusi($post['mcprs_kode']);
			$response['data_icd9cm_inklusi'] = $this->mst_clinical_pathway_rs_model->get_icd9cm_inklusi($post['mcprs_kode']);
		} else {
			$response['msg'] = 'Tidak ditemukan data Master Clinical Pathway RS.';
		}
		echo json_encode($response);
	}
	public function simpan_mst_clinical_pathway_rs() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Parameter tidak valid.'
		);
		$post = $this->input->post();
		if (empty($post['nama_cp'])) {
			$response['msg'] = 'Nama CP tidak boleh kosong.';
			echo json_encode($response);
			return FALSE;
		}
		$simpan = $this->mst_clinical_pathway_rs_model->simpan_mst_clinical_pathway_rs($post);
		if ($simpan['status']) {
			$file = $_FILES['file_sop'];
			$tmp_file = $file['tmp_name'];
			if (!empty($simpan['mcprs_kode']) AND !empty($tmp_file)) {
				$data_server = $this->mst_clinical_pathway_rs_model->get_setting_ftp(array('nama_fungsi' => 'upload_sop_clinical_pathway'));
				if (!empty($data_server)) {
					$file_type = strtolower(substr(strrchr($file['name'], '.'), 1));
					$no_time = round(microtime(TRUE));
					$file_name = $simpan['mcprs_kode'] . '_' . $no_time . '.' . $file_type;
					$putFile = sendToFTP($data_server['SFSSERV_LOKASI_SERVER'], $data_server['SFSSERV_USERNAME'], $data_server['SFSSERV_PASSWORD'], $data_server['SFSSERV_PORT'], $data_server['SFSSERV_FOLDER'], $file_name, $tmp_file, FALSE, FALSE, FALSE);
					if ($putFile['status']) {
						$update_sop = $this->mst_clinical_pathway_rs_model->update_sop(array('mcprs_kode' => $simpan['mcprs_kode'], 'file_name' => $file_name));
					}
				}
			}
			$response['status'] = TRUE;
			$response['msg'] = 'Berhasil simpan data.';
		} else {
			$response['msg'] = 'Gagal simpan database.';
		}
		echo json_encode($response);
	}
	public function get_icd10() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Paramter tidak valid.'
		);
		$kode = $this->input->get('kode');
		if (empty($kode)) {
			echo json_encode($response['data']);
			return FALSE;
		}
		$data_icd10 = $this->mst_clinical_pathway_rs_model->get_icd10($kode);
		if (!empty($data_icd10)) {
			$response['status'] = TRUE;
			$response['data'] = $data_icd10;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan ICD10.';
		}
		echo json_encode($response['data']);
	}
	public function get_icd9cm() {
		$response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Paramter tidak valid.'
		);
		$kode = $this->input->get('kode');
		if (empty($kode)) {
			echo json_encode($response['data']);
			return FALSE;
		}
		$data_icd9cm = $this->mst_clinical_pathway_rs_model->get_icd9cm($kode);
		if (!empty($data_icd9cm)) {
			$response['status'] = TRUE;
			$response['data'] = $data_icd9cm;
			$response['msg'] = '';
		} else {
			$response['msg'] = 'Tidak ditemukan ICD9CM.';
		}
		echo json_encode($response['data']);
	}
	public function view_sop() {
		$mcprs_kode = $this->input->get('id');
		if (empty($mcprs_kode)) {
			echo 'Parameter tidak valid.';
		}
		$data_detail = $this->mst_clinical_pathway_rs_model->get_mst_clinical_pathway_rs(array('mcprs_kode' => $mcprs_kode));
		if (!empty($data_detail)) {
			if (!empty($data_detail['file_sop'])) {
				$data_server = $this->mst_clinical_pathway_rs_model->get_setting_ftp(array('nama_fungsi' => 'upload_sop_clinical_pathway'));
				if (!empty($data_server)) {
					$nama_file = $data_detail['file_sop'];
					$file_type = strtolower(substr(strrchr($nama_file, '.'), 1));
					$data_server['SFSSERV_PASSWORD'] = str_replace('?', '%3F', $data_server['SFSSERV_PASSWORD']);
					$data_server['SFSSERV_PASSWORD'] = str_replace('$', '%24', $data_server['SFSSERV_PASSWORD']);
					$url = "ftp://" . $data_server['SFSSERV_USERNAME'] . ":" . $data_server['SFSSERV_PASSWORD'] . "@" . $data_server['SFSSERV_LOKASI_SERVER'] . "/" . $data_server['SFSSERV_FOLDER'] . "/";
					$url .= $nama_file;
					$content = file_get_contents($url);
					if ($content) {
						if ($file_type == 'pdf') {
							header('Content-Type: application/pdf');
						} else if ($file_type == 'png') {
							header('Content-Type: image/png');
						} else if ($file_type == 'jpg' OR $file_type == 'jpeg') {
							header('Content-Type: image/jpeg');
						} else if ($file_type == 'gif' ) {
							header('Content-Type: image/gif');
						} else if ($file_type == 'docx') {
							header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
						}
						header('Content-Length: ' . strlen($content));
						header('Content-Disposition: inline; filename="' . $data_detail['mcprs_kode'] . '_sop.' . $fileType . '"');
						header('Cache-Control: private, max-age=0, must-revalidate');
						header('Pragma: public');
						ini_set('zlib.output_compression','0');
						die($content);
					} else {
						echo 'File tidak ditemukan.';
					}
				} else {
					'FTP tidak ditemukan. Mohon hubungi INSTI.';
				}
			} else {
				echo 'File SOP tidak ditemukan.';
			}
		} else {
			echo 'Data master tidak ditemukan.';
		}
	}
	public function generate_dokumen_sop() {
		$kode = $this->input->post('cp_kode');
		$id_kunj = $this->input->post('id_kunj');
		$response = '';
		if (empty($kode)) {
			echo $response;
			return FALSE;
		}
		$info_umum = $this->mst_clinical_pathway_rs_model->generate_info_umum_dokumen_sop($kode);
		$info_umum['kueri_info_umum'] = str_replace('$tkpas_id', $id_kunj, $info_umum['kueri_info_umum']);
		$arr_row = $this->mst_clinical_pathway_rs_model->generate_row_dokumen_sop($kode);
		$arr_col = $this->mst_clinical_pathway_rs_model->generate_col_dokumen_sop($kode);
		$arr_map = $this->mst_clinical_pathway_rs_model->generate_map_dokumen_sop($kode);
		if (empty($arr_row) OR empty($arr_col)) {
			echo $response;
			return FALSE;
		}

		// bagian info umum
		$response .= '<button type="button" class="btn btn-danger pull-right btn-stop-cp" style="display: none;">Selesai CP</button>';
		$response .= '<button type="button" class="btn btn-warning pull-right btn-cancel-cp" style="margin-right: 5px; display: none;">Batal Inklusi</button>';
		$response .= '<table class="tabel-info-umum" cellpadding="10" cellspacing="1">';
		$response .= $this->mst_clinical_pathway_rs_model->generate_lookup_data($info_umum['kueri_info_umum'], 'info_umum');
		$response .= '</table>';

		// bagian tabel
		$response .= '<div class="table-container">';
		$response .= '<table border="1" cellpadding="5" cellspacing="0" class="table table-striped table-bordered dataTable no-footer" style="table-layout: fixed;width: 100%;">';

		// bagian header
		$response .= '<thead><tr>';
		foreach ($arr_col as $key_col => $col) {
			if ($key_col == 0) {
				$response .= '<th style="width: 30%;min-width: 340px;">' . $col['col_nama'] . '</th>';
			} else {
				$response .= '<th style="width: ' . 70 / (count($arr_col) - 1) . '%;">' . $col['col_nama'] . '</th>';
			}
		}
		$response .= '</tr></thead>';

		// bagian body
		$response .= '<tbody>';
		foreach ($arr_row as $key_row => $row) {
			$is_edit = '0';
			$disabled = 'disabled';
			if ($row['is_edit']) {
				$disabled = '';
				$is_edit = '1';
			}
			$result_lookup_kueri = '';
			if (!empty($row['kueri_lookup_data']) AND !empty($row['jenis_input'])) {
				$row['kueri_lookup_data'] = str_replace('$tkpas_id', $id_kunj, $row['kueri_lookup_data']);
				$result_lookup_kueri = $this->mst_clinical_pathway_rs_model->generate_lookup_data($row['kueri_lookup_data'], $row['jenis_input']);
			}
			$response .= '<tr>';
			if ($row['is_header'] == '1') {
				if (empty($row['parent'])) {
					$response .= '<td colspan="' . count($arr_col) . '" class="tab' . $row['level'] . '"><b>' . $row['row_nama'] . '</b></td>';
				} else {
					$response .= '<td colspan="' . count($arr_col) . '" class="tab' . $row['level'] . '">' . $row['row_nama'] . '</td>';
				}
			} else if ($row['jenis_input'] == '2' OR $row['jenis_input'] == '3') {
				if (empty($row['parent'])) {
					$response .= '<td class="tab' . $row['level'] . '"><b>' . $row['row_nama'] . '</b></td>';
				} else {
					$response .= '<td class="tab' . $row['level'] . '">' . $row['row_nama'] . '</td>';
				}
				// penentuan jenis isian td
				if ($row['jenis_input'] == '2') {
					$response .= '<td colspan="' . (count($arr_col) - 1) . '">';
					$response .= '<input type="hidden" name="row_col[' . $row['row_kode'] . '_' . $arr_col[1]['col_kode'] . '][is_edit]" value="' . $is_edit . '" readonly>';
					$response .= '<input type="hidden" name="row_col[' . $row['row_kode'] . '_' . $arr_col[1]['col_kode'] . '][id]" readonly>';
					$response .= '<select class="form-control" name="row_col[' . $row['row_kode'] . '_' . $arr_col[1]['col_kode'] . '][val]" ' . $disabled . '>';
					$response .= $result_lookup_kueri;
					$response .= '</select>';
					$response .= '</td>';
				} else if ($row['jenis_input'] == '3') {
					$response .= '<td colspan="' . (count($arr_col) - 1) . '">';
					$response .= '<input type="hidden" name="row_col[' . $row['row_kode'] . '_' . $arr_col[1]['col_kode'] . '][is_edit]" value="' . $is_edit . '" readonly>';
					$response .= '<input type="hidden" name="row_col[' . $row['row_kode'] . '_' . $arr_col[1]['col_kode'] . '][id]" readonly>';
					$response .= '<select class="form-control" multiple="multiple" name="row_col[' . $row['row_kode'] . '_' . $arr_col[1]['col_kode'] . '][val][]" ' . $disabled . '>';
					$response .= $result_lookup_kueri;
					$response .= '</select>';
					$response .= '</td>';
				} else {
					$response .= '<td colspan="' . (count($arr_col) - 1) . '"></td>';
				}
			} else {
				foreach ($arr_col as $key_col => $col) {
					if ($key_col == 0) {
						if (empty($row['parent'])) {
							$response .= '<td class="tab' . $row['level'] . '"><b>' . $row['row_nama'] . '</b></td>';
						} else {
							$response .= '<td class="tab' . $row['level'] . '">' . $row['row_nama'] . '</td>';
						}
					} else {
						$isi_td = '';
						if (isset($arr_map[$row['row_kode']][$col['col_kode']])) {
							// penentuan jenis isian td
							if ($row['jenis_input'] == '1') {
								$isi_td .= '<input type="hidden" name="row_col[' . $row['row_kode'] . '_' . $col['col_kode'] . '][is_edit]" value="' . $is_edit . '" readonly>';
								$isi_td .= '<input type="hidden" name="row_col[' . $row['row_kode'] . '_' . $col['col_kode'] . '][id]" readonly>';
								$isi_td .= '<input type="checkbox" name="row_col[' . $row['row_kode'] . '_' . $col['col_kode'] . '][val]" ' . $disabled . '>';
							}
						}
						$response .= '<td class="col-center">' . $isi_td . '</td>';
					}
				}
			}
			$response .= '</tr>';
		}
		$response .= '</tbody></table></div>';
		echo $response;
	}
}