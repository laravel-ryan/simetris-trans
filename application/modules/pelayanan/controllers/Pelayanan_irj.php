<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Pelayanan_irj extends MY_Controller {

	private $global_kode_mapping = array();

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('application_helper', 'all_registrasi_helper', 'askep_helper', 'emr_helper'));
		$this->load->helper('pelayanan_irj_helper');
		$this->load->library(array('form_validation'));
		$model = array(
			'menu_model',
			'pelayanan/pelayanan_irj_model',
			'pelayanan/pelayanan_irna_model',
			'pelayanan/pelayanan_jadwal_operasi_model',
			'pelayanan/global_pelayanan_model',
			'registrasi/reg_rawat_jalan_model',
			'registrasi/reg_ugd_model'
		);
		$this->load->model($model);
		$this->global_kode_mapping = array(
			'irj' => JNS_PLY_JALAN,
			'ird' => JNS_PLY_DARURAT,
			'irna' => JNS_PLY_INAP,
			'kode_unit_gcu' => '010901',
			'previlages' => privilages(array('modul_id' => '852'))
		);
		$this->menu['top_menu'] = TRUE;
	}

	public function index() {
		$this->menu['active'] = 3;
		$data['JNS_PLY'] = JNS_PLY_JALAN;
		$data['kode_mapping'] = $this->global_kode_mapping;
		$data['jenisPelayanan'] = JNS_PLY_JALAN;
                $data['kelas'] = show_referensi_kelas();
		$this->render('pelayanan/view_pelayanan_irj', $data, $this->menu, FALSE);
	}

	public function get_list_kunjungan(){
		$response = array(
			'valid' => false,
			'data' => '',
			'resume' => array('semua' => 0, 'datang' => 0, 'belum_datang' => 0),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['kode_sub_instalasi']) || !empty($post['kode_kunjungan']) ||
			!empty($post['norm']) || !empty($post['nama'])) {
			$db = $this->pelayanan_irj_model->load_data_list_kunjungan($post);
			if($db){
				$response['data'] = $db->result_array();
				foreach ($response['data'] as $key => $value) {
					$response['resume']['semua']++;
					if (!empty($value['IS_DATANG'])) {
						$response['resume']['datang']++;
					} else{
						$response['resume']['belum_datang']++;
					}
				}
			}else{
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}else{
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function load_data_list_kunjungan() {
		$response = array(
			'valid' => false,
			'data' => '',
			'resume' => array('semua' => 0, 'datang' => 0, 'belum_datang' => 0),
			'msg' => ''
		);

		$post = $this->input->post();
		if (!empty($post['kode_sub_instalasi']) || !empty($post['kode_kunjungan']) ||
				!empty($post['norm']) || !empty($post['nama'])) {
			$response['valid'] = true;
			$data_result = $this->pelayanan_irj_model->load_data_list_kunjungan($post);
			if ($data_result) {
				$data = "";
				foreach ($data_result->result() as $key => $value) {
					if (intval($value->KODE_STATUS_BAYAR) === 0) {
						$color = '#ff0000';
					} else {
						if (intval($value->KODE_STATUS_REG_KELUAR) === 1) {
							$color = '#0000cc';
						} else {
							$color = '#000000';
						}
					}
					$data .= '<tr id="' . $value->KODE_KUNJUNGAN . '" class="list_kunjungan" data-kode-kunjungan="' . $value->KODE_KUNJUNGAN . '" data-is-datang="' . $value->IS_DATANG . '" ';
					$data .= ' data-is-sampai="' . $value->IS_SAMPAI . '" data-is-ambil="' . $value->IS_AMBIL . '" ';
					$data .= ' data-norm="' . $value->NORM . '" data-nama-pasien="' . $value->NAMA_PASIEN . '" data-kode-divisi="' . $value->KODE_DIVISI . '"';
					$data .= ' data-noreg="' . $value->NOREG . '" data-kode-status-bayar="' . $value->KODE_STATUS_BAYAR . '" style="color:' . $color . '">';
					$data .= '<td>' . ($key + 1) . '</td>';
					$data .= '<td class="col_cbx_is_datang" style="text-align: center;"><input type="checkbox" class="cbx_is_datang" ' . $value->IS_CHECKED_DATANG . ' ' . $value->DISABLE_IS_DATANG . '/></td>';
					$data .= '<td class="col_cbx_is_sampai" style="text-align: center;"><input type="checkbox" class="cbx_is_sampai" ' . $value->IS_CHECKED_SAMPAI . ' disabled/></td>';
					$data .= '<td class="col_cbx_is_kembali" style="text-align: center;"><input type="checkbox" class="cbx_is_kembali" ' . $value->IS_CHECKED_AMBIL . ' disabled/></td>';
					$data .= '<td>' . $value->NORM . '</td>';
					$data .= '<td>' . $value->NAMA_PASIEN . '</td>';
					$data .= '<td>' . $value->NOREG . '</td>';
					$data .= '<td>' . $value->NAMA_STATUS_BAYAR . '</td>';
					$data .= '</tr>';

					$response['resume']['semua'] = $response['resume']['semua'] + 1;
					if (intval($value->IS_DATANG) === 1) {
						$response['resume']['datang'] = $response['resume']['datang'] + 1;
					} else if (intval($value->IS_DATANG) === 0) {
						$response['resume']['belum_datang'] = $response['resume']['belum_datang'] + 1;
					}
				}
				$response['data'] = $data;
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid.';
		}
		echo json_encode($response);
	}

	public function save_status_datang() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => '',
			'error' => ''
		);
		$post = $this->input->post();
		if (empty($post['noreg'])) {
			$response['msg'] = 'Data tidak valid.';
		} else {
			$response['valid'] = true;
			$db = $this->pelayanan_irj_model->save_status_datang($post);
			if ($db) {
				$response['msg'] = $db['msg'];
				$response['error'] = $db['error'];
				$response['sukses'] = $db['sukses'];
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function save_status_sampai_berkas() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => '',
			'error' => ''
		);
		$post = $this->input->post();
		if (empty($post['noreg'])) {
			$response['msg'] = 'Data tidak valid.';
		} else {
			$response['valid'] = true;
			$db = $this->pelayanan_irj_model->save_status_sampai_berkas($post);
			if ($db) {
				$response['sukses'] = $db['sukses'];
				$response['msg'] = $db['msg'];
				$response['error'] = $db['error'];
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function save_status_kembali_berkas() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => '',
			'error' => ''
		);
		$post = $this->input->post();
		if (empty($post['noreg'])) {
			$response['msg'] = 'Data tidak valid.';
		} else {
			$response['valid'] = true;
			$db = $this->pelayanan_irj_model->save_status_kembali_berkas($post);
			if ($db) {
				$response['sukses'] = $db['sukses'];
				$response['msg'] = $db['msg'];
				$response['error'] = $db['error'];
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function load_check_status_ubah_poliklinik() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid.';
		} else {
			$response['valid'] = true;
			$db = $this->pelayanan_irj_model->load_check_status_ubah_poliklinik($post);
			if ($db) {
				$response['data'] = $db;
			} else {
				$response['msg'] = 'Data kunjungan tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function load_data_divisi_list_kunjungan() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid.';
		} else {
			$response['valid'] = true;
			$data_result = $this->pelayanan_irj_model->load_data_divisi_list_kunjungan($post);
			if ($data_result) {
				$response['data'] = $data_result->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		}
		echo json_encode($response);
	}

	public function save_divisi_list_kunjungan() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan']) || empty($post['kode_divisi'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$response['valid'] = true;
			$data_result = $this->pelayanan_irj_model->save_divisi_list_kunjungan($post);
			if ($data_result) {
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil disimpan/diubah.';
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function load_data_general_checkup() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'data_rs' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$response['valid'] = true;
			$db_rs = $this->global_pelayanan_model->load_data_rs(array());
			if ($db_rs) {
				foreach ($db_rs->result() as $row) {
					$response['data_rs'][] = array(
						'kode_rs' => !empty($row->KODE_RS) ? ($row->KODE_RS) : '',
						'nama_rs' => !empty($row->NAMA_RS) ? ($row->NAMA_RS) : '',
						'alamat_rs' => !empty($row->ALAMAT_RS) ? ($row->ALAMAT_RS) : '',
						'kode_kelurahan_rs' => !empty($row->KODE_KELURAHAN_RS) ? ($row->KODE_KELURAHAN_RS) : '',
						'nama_kelurahan_rs' => !empty($row->NAMA_KELURAHAN_RS) ? ($row->NAMA_KELURAHAN_RS) : '',
						'no_telp_1_rs' => !empty($row->NO_TELP_1_RS) ? ($row->NO_TELP_1_RS) : '',
						'no_telp_2_rs' => !empty($row->MO_TELP_2_RS) ? ($row->MO_TELP_2_RS) : '',
						'no_fax_1_rs' => !empty($row->NO_FAX_1_RS) ? ($row->NO_FAX_1_RS) : '',
						'no_fax_2_rs' => !empty($row->NO_FAX_2_RS) ? ($row->NO_FAX_2_RS) : '',
						'email_rs' => !empty($row->EMAIL_RS) ? ($row->EMAIL_RS) : '',
						'website_rs' => !empty($row->WEBSITE_RS) ? ($row->WEBSITE_RS) : '',
						'kode_jenis_rs' => !empty($row->KODE_JENIS_RS) ? ($row->KODE_JENIS_RS) : '',
						'nama_jenis_rs' => !empty($row->NAMA_JENIS_RS) ? ($row->NAMA_JENIS_RS) : '',
						'kode_kelas_rs' => !empty($row->KODE_KELAS_RS) ? ($row->KODE_KELAS_RS) : '',
						'nama_kota' => !empty($row->NAMA_KOTA) ? ($row->NAMA_KOTA) : '',
						'tanggal_cetak' => dateIndonesiaLable(date("d-m-Y"))
					);
				}
			}
			$db_checkup = $this->pelayanan_irj_model->load_data_general_checkup($post);
			if ($db_checkup) {
				foreach ($db_checkup->result() as $row) {
					$response['data'][] = array(
						'kode_kunjungan' => !empty($row->KODE_KUNJUNGAN) ? ($row->KODE_KUNJUNGAN) : '',
						'noreg' => !empty($row->NOREG) ? ($row->NOREG) : '',
						'norm' => !empty($row->NORM) ? ($row->NORM) : '',
						'nama_pasien' => !empty($row->NAMA_PASIEN) ? ($row->NAMA_PASIEN) : '',
						'jenis_kelamin' => !empty($row->JENIS_KELAMIN) ? ($row->JENIS_KELAMIN) : '',
						'umur' => !empty($row->UMUR) ? ($row->UMUR) : '',
						'kode_pekerjaan' => !empty($row->KODE_PEKERJAAN) ? ($row->KODE_PEKERJAAN) : '',
						'nama_pekerjaan' => !empty($row->NAMA_PEKERJAAN) ? ($row->NAMA_PEKERJAAN) : '',
						'berat_badan' => !empty($row->BERAT_BADAN) ? ($row->BERAT_BADAN) : '',
						'tinggi_badan' => !empty($row->TINGGI_BADAN) ? ($row->TINGGI_BADAN) : '',
						'kode_trans_surat' => !empty($row->KODE_TRANS_SURAT) ? ($row->KODE_TRANS_SURAT) : '',
						'tgl_surat' => !empty($row->TGL_SURAT) ? ($row->TGL_SURAT) : '',
						'jam_surat' => !empty($row->JAM_SURAT) ? ($row->JAM_SURAT) : '',
						'kode_jenis_surat' => !empty($row->KODE_JENIS_SURAT) ? ($row->KODE_JENIS_SURAT) : '',
						'nama_jenis_surat' => !empty($row->NAMA_JENIS_SURAT) ? ($row->NAMA_JENIS_SURAT) : '',
						'ket_surat' => !empty($row->KET_SURAT) ? ($row->KET_SURAT) : '',
						'kode_dokter' => !empty($row->KODE_DOKTER) ? ($row->KODE_DOKTER) : '',
						'nip_dokter' => !empty($row->NIP_DOKTER) ? ($row->NIP_DOKTER) : '',
						'nama_dokter' => !empty($row->NAMA_DOKTER) ? ($row->NAMA_DOKTER) : '',
						'tgl_update' => !empty($row->TGL_UPDATE) ? ($row->TGL_UPDATE) : '',
						'jam_update' => !empty($row->JAM_UPDATE) ? ($row->JAM_UPDATE) : '',
						'user_update' => !empty($row->USER_UPDATE) ? ($row->USER_UPDATE) : '',
						'kode_trans_pelayanan' => !empty($row->KODE_TRANS_PELAYANAN) ? ($row->KODE_TRANS_PELAYANAN) : '',
						'kode_produk' => !empty($row->KODE_PRODUK) ? ($row->KODE_PRODUK) : '',
						'nama_produk' => !empty($row->NAMA_PRODUK) ? ($row->NAMA_PRODUK) : '',
						'no_surat' => !empty($row->NO_SURAT) ? ($row->NO_SURAT) : '',
						'nama_surat' => !empty($row->NAMA_SURAT) ? ($row->NAMA_SURAT) : '',
						'hasil_surat' => !empty($row->HASIL_SURAT) ? ($row->HASIL_SURAT) : '',
						'alamat_surat' => !empty($row->ALAMAT_SURAT) ? ($row->ALAMAT_SURAT) : '',
						'kode_unit' => !empty($row->KODE_UNIT) ? ($row->KODE_UNIT) : '',
						'nama_unit' => !empty($row->NAMA_UNIT) ? ($row->NAMA_UNIT) : ''
					);
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		}
		echo json_encode($response);
	}

	public function load_tindakan_general_checkup() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$response['valid'] = true;
			$db = $this->pelayanan_irj_model->load_tindakan_general_checkup($post);
			if ($db) {
				$response['data'] = $db->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		}
		echo json_encode($response);
	}

	public function cetak_surat_pdf_gcu() {
		$response = array(
			'rs' => array(),
			'data' => array(),
			'msg' => '',
			'file' => array(
				'id_data' => '',
				'id_data_detail' => '',
				'id_button_cetak' => '',
				'path_file' => 'tmp_mount/unsigned/',
				'path_file_rss' => 'tmp_mount/unsigned/',
				'kode_kategori_dokumen' => '',
				'nama_kategori_dokumen' => '',
				'jenis_dokumen' => '1',
				'kode_unit' => '',
				'token_qrcode' => '',
				'status_dokumen' => '1',
				'url_preview' => '',
				'sertifikat' => 'rss',
				'url_qrcode' => '',
				'digital_sign' => '0',
			)
		);

		$get = $this->input->get();
		$response['file']['digital_sign'] = isset($get['digital_sign']) ? $get['digital_sign']:'0';

		$db_rs = $this->global_pelayanan_model->load_data_rs();
		if ($db_rs) {
			$response['rs'] = $db_rs->row();
			$response['rs']->IS_KOP_SURAT = isset($get['is_kop_surat']) ? $get['is_kop_surat']:IS_KOP_SURAT;
		}	
		if (empty($get['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$db = $this->pelayanan_irj_model->load_data_general_checkup($get);
			if ($db) {
				$response['data'] = $db->row();
				$kodeSurat = !empty($get['kode_trans_surat']) ? ('&kode_trans_surat='.$get['kode_trans_surat']) : '';
				if($response['file']['digital_sign'] == '1'){
					$db_ketegori_dok = getRefKategortiDokumenDigital(array('kode' => RKDD_KODE_SURAT_KET_SEHAT));
					if($db_ketegori_dok){
						define('K_TCPDF_CALLS_IN_HTML', true);
						$token = generateTokenDigitalSign(RKDD_KODE_SURAT_KET_SEHAT, $response['data']->NOREG.'_'.$response['data']->KODE_TRANS_SURAT);
						$response['file']['id_data'] = $response['data']->NOREG;
						$response['file']['id_data_detail'] = $response['data']->KODE_TRANS_SURAT;
						$response['file']['id_button_cetak'] = isset($get['id_button_cetak']) ? $get['id_button_cetak']:'';
						$response['file']['path_file'] .= 'bsre_'.$db_ketegori_dok->KODE.'_'.$response['data']->NOREG.'_'.$response['data']->KODE_TRANS_SURAT.'_'.time().'.pdf';
						$response['file']['path_file_rss'] .= 'rss_'.$db_ketegori_dok->KODE.'_'.$response['data']->NOREG.'_'.$response['data']->KODE_TRANS_SURAT.'_'.time().'.pdf';
						$response['file']['kode_kategori_dokumen'] = $db_ketegori_dok->KODE;
						$response['file']['nama_kategori_dokumen'] = $db_ketegori_dok->NAMA;
						$response['file']['kode_unit'] = $response['data']->KODE_MSU;
						$response['file']['token_qrcode'] = $token;
						$response['file']['url_preview'] = site_url('pelayanan/pelayanan_irj/cetak_surat_pdf_gcu?kode_kunjungan='.$get['kode_kunjungan'].$kodeSurat);
						$response['file']['url_qrcode'] = urlQrcodeDigitalSign($token, 'private');
					}	
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}

		$this->load->library(array('Pdf'));
		$this->load->view('pelayanan/view_pdf_surat_kesehatan', $response);
		if($response['file']['digital_sign'] == '1'){
			$response['file']['sertifikat'] = 'bsre';
			$this->load->view('pelayanan/view_pdf_surat_kesehatan', $response);
			echo json_encode($response['file']);
		}
	}

	public function print_general_checkup() {
		$response = array(
			'valid' => false,
			'sukses' => false
		);
		if (!empty($_POST['kode_kunjungan'])) {
			$response['valid'] = true;
			$param = array(
				'kode_kunjungan' => $_POST['kode_kunjungan'],
				'kode_trans_surat' => $_POST['kode_trans_surat']
			);

			$data_result_rs = $this->global_pelayanan_model->load_data_rs(array());
			$data_result_checkup = $this->pelayanan_irj_model->load_data_general_checkup($param);
			$data_rs = $data_result_rs->row();
			$data_checkup = $data_result_checkup->row();

			$data = '';
			$today = date("d-m-Y");
			$data .= chr(27) . chr(108) . chr(5); //set margin left
			$data .= $this->_formatPrinter['cpi15'];
			$data .= "\n";
			$data .= "\n";
			$data .= "\n\n\n\n";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad(RS_NAMA_CAPS, 112, ' ', STR_PAD_BOTH) . "\n";
			$data .= str_pad("POLIKLINIK " . strtoupper($data_checkup->NAMA_UNIT), 112, ' ', STR_PAD_BOTH) . "\n";
			$data .= str_pad($data_rs->ALAMAT_RS, 112, ' ', STR_PAD_BOTH) . "\n";
			$contact = "Telp." . $data_rs->NO_TELP_1_RS . ", Faks" . $data_rs->NO_FAX_1_RS;
			$data .= str_pad($contact, 112, ' ', STR_PAD_BOTH) . "\n";
			$data .= "\n\n\n";
			$data .= $this->_formatPrinter['nobold'];
			$addr = !empty($data_checkup->ALAMAT_SURAT) ? ($data_checkup->ALAMAT_SURAT) : '-';
			if (strlen($addr) <= 72) {
				$alamat[0] = $addr;
				$alamat[1] = '';
			} else {
				$alamat[0] = substr($addr, 0, 72 - 1);
				$idx = strrpos($alamat[0], ' ');
				$alamat[0] = substr($addr, 0, $idx);
				$alamat[1] = substr($addr, $idx + 1);
			}
			$data .= $this->_formatPrinter['bold'];
			$data .= $this->_formatPrinter['nobold'];
			$data .= "\n\n";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad("SURAT KETERANGAN KESEHATAN", 112, ' ', STR_PAD_BOTH) . "\n";
			$data .= $this->_formatPrinter['italic'];
			$data .= str_pad("HEALTH CLARIFICATION LETTER", 112, ' ', STR_PAD_BOTH) . "\n";
			$data .= $this->_formatPrinter['noitalic'];
			$data .= $this->_formatPrinter['nobold'];
			$no_surat = "No." . $data_checkup->NO_SURAT;
			$data .= str_pad($no_surat, 112, ' ', STR_PAD_BOTH) . "";
			$data .= "\n\n\n\n";
			$data .= str_pad("Yang bertanda tangan dibawah ini Tim Medis " . RS_NAMA . " pada poliklinik " . $data_checkup->NAMA_UNIT . ',', 112, ' ', STR_PAD_RIGHT) . "\n";
			$data .= str_pad("menerangkan bahwa:", 112, ' ', STR_PAD_RIGHT) . "\n";
			$data .= $this->_formatPrinter['italic'];
			$data .= str_pad("The undersigned below, " . RS_NAMA . " Medical Team at poliklinik " . $data_checkup->NAMA_UNIT . ', clarify that:', 112, ' ', STR_PAD_RIGHT) . "\n";
			$data .= $this->_formatPrinter['noitalic'];
			$data .= "\n\n";
			$data .= str_pad("Nama" . $this->_formatPrinter['italic'] . " / Name" . $this->_formatPrinter['noitalic'], 35, ' ', STR_PAD_RIGHT) . "";
			// $data .= $this->_formatPrinter['italic'];
			// $data .= " / Name" . "";
			// $data .= $this->_formatPrinter['noitalic'];
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($data_checkup->NAMA_PASIEN, 72, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['nobold'];
			$data .= "\n";
			$data .= str_pad("No. RM" . $this->_formatPrinter['italic'] . " / Medical Record Number" . $this->_formatPrinter['noitalic'], 35, ' ', STR_PAD_RIGHT) . "";
			// $data .= $this->_formatPrinter['italic'];
			// $data .= " / Medical Record Number" . "";
			// $data .= $this->_formatPrinter['noitalic'];
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($data_checkup->NORM, 72, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['nobold'];
			$data .= "\n";
			$data .= str_pad("Jenis Kelamin" . $this->_formatPrinter['italic'] . " / Sex" . $this->_formatPrinter['noitalic'], 35, ' ', STR_PAD_RIGHT) . "";
			// $data .= $this->_formatPrinter['italic'];
			// $data .= " / Sex" . "";
			// $data .= $this->_formatPrinter['noitalic'];
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($data_checkup->JENIS_KELAMIN, 25, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['nobold'];
			// $data .= str_pad(" ", 5, ' ', STR_PAD_BOTH) . "";
			// $data .= str_pad("Umur", 5, ' ', STR_PAD_RIGHT) . "";
			// $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			// $data .= $this->_formatPrinter['bold'];
			// $data .= str_pad($data_checkup->UMUR, 3, ' ', STR_PAD_RIGHT) . "";
			// $data .= $this->_formatPrinter['nobold'];
			// $data .= str_pad("Tahun", 5, ' ', STR_PAD_BOTH) . "";
			$data .= "\n";
			$data .= str_pad("Pekerjaan" . $this->_formatPrinter['italic'] . " / Occupation" . $this->_formatPrinter['noitalic'], 35, ' ', STR_PAD_RIGHT) . "";
			// $data .= $this->_formatPrinter['italic'];
			// $data .= " / Occupation" . "";
			// $data .= $this->_formatPrinter['noitalic'];
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($data_checkup->NAMA_PEKERJAAN, 72, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['nobold'];
			$data .= "\n";
			$data .= str_pad("Alamat" . $this->_formatPrinter['italic'] . " / Address" . $this->_formatPrinter['noitalic'], 35, ' ', STR_PAD_RIGHT) . "";
			// $data .= $this->_formatPrinter['italic'];
			// $data .= " / Address" . "";
			// $data .= $this->_formatPrinter['noitalic'];
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$addr2 = !empty($data_checkup->ALAMAT_SURAT) ? ($data_checkup->ALAMAT_SURAT) : '-';
			if (strlen($addr2) <= 72) {
				$alamat[0] = $addr2;
				$alamat[1] = '';
			} else {
				$alamat[0] = substr($addr2, 0, 72 - 1);
				$idx = strrpos($alamat[0], ' ');
				$alamat[0] = substr($addr2, 0, $idx);
				$alamat[1] = substr($addr2, $idx + 1);
			}
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($alamat[0], 72, ' ', STR_PAD_RIGHT) . "";
			if (!empty($alamat[1])) {
				$data .= "\n";
				$data .= str_pad("", 33, ' ', STR_PAD_RIGHT) . "";
				$data .= str_pad($alamat[1], 72, ' ', STR_PAD_RIGHT) . "";
			}
			$data .= $this->_formatPrinter['nobold'];
			$data .= "\n";
			$data .= "\n";
			$data .= str_pad("Telah kami periksa kesehatannya dengan hasil:", 50, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= $this->_formatPrinter['italic'];
			$data .= str_pad("Has been examined the health with result state:", 50, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['noitalic'];
			$data .= "\n";
			$data .= "\n";
			$data .= $this->_formatPrinter['bold'];
			$infoKetHasil = !empty($data_checkup->HASIL_SURAT) ? ($data_checkup->HASIL_SURAT) : '-';
			if (strlen($infoKetHasil) <= 90) {
				$ketHasil[0] = $infoKetHasil;
				$ketHasil[1] = '';
			} else {
				$ketHasil[0] = substr($infoKetHasil, 0, 90 - 1);
				$idHasil = strrpos($ketHasil[0], ' ');
				$ketHasil[0] = substr($infoKetHasil, 0, $idHasil);
				$ketHasil[1] = substr($infoKetHasil, $idHasil + 1);
			}
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($ketHasil[0], 112, ' ', STR_PAD_BOTH) . "";
			if (!empty($ketHasil[1])) {
				$data .= "\n";
				$data .= str_pad($ketHasil[1], 112, ' ', STR_PAD_BOTH) . "";
				$data .= "\n\n";
			} else {
				$data .= "\n\n";
			}
			$data .= $this->_formatPrinter['nobold'];
			$data .= str_pad("Pada tanggal" . $this->_formatPrinter['italic'] . " / At the date of" . $this->_formatPrinter['noitalic'], 35, ' ', STR_PAD_RIGHT) . "";
			// $data .= $this->_formatPrinter['italic'];
			// $data .= " / At the date of" . "";
			// $data .= $this->_formatPrinter['noitalic'];
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($data_checkup->TGL_SURAT, 72, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['nobold'];
			$data .= "\n\n";
			$data .= str_pad("Surat keterangan ini dibuat untuk:", 50, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= $this->_formatPrinter['italic'];
			$data .= str_pad("This Health Clarification Letter is used for:", 50, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['noitalic'];
			$data .= "\n";
			$data .= "\n";
			$data .= $this->_formatPrinter['bold'];
			$infoNamaSurat = !empty($data_checkup->NAMA_SURAT) ? ($data_checkup->NAMA_SURAT) : '-';
			if (strlen($infoNamaSurat) <= 90) {
				$namaSurat[0] = $infoNamaSurat;
				$namaSurat[1] = '';
			} else {
				$namaSurat[0] = substr($infoNamaSurat, 0, 90 - 1);
				$idNama = strrpos($namaSurat[0], ' ');
				$namaSurat[0] = substr($infoNamaSurat, 0, $idNama);
				$namaSurat[1] = substr($infoNamaSurat, $idNama + 1);
			}
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($namaSurat[0], 112, ' ', STR_PAD_BOTH) . "";
			if (!empty($namaSurat[1])) {
				$data .= "\n";
				$data .= str_pad($namaSurat[1], 112, ' ', STR_PAD_BOTH) . "";
				$data .= "\n\n";
			} else {
				$data .= "\n\n";
			}
			$data .= $this->_formatPrinter['nobold'];
			$data .= "\n";
			$data .= str_pad("Berat Badan (BB)" . $this->_formatPrinter['italic'] . " / Weight" . $this->_formatPrinter['noitalic'], 35, ' ', STR_PAD_RIGHT) . "";
			// $data .= $this->_formatPrinter['italic'];
			// $data .= " / Weight" . "";
			// $data .= $this->_formatPrinter['noitalic'];
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($data_checkup->BERAT_BADAN, 3, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['nobold'];
			$data .= str_pad("", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad("Kg", 2, ' ', STR_PAD_BOTH) . "";
			$data .= "\n";
			$data .= str_pad("Tinggi Badan (TB)" . $this->_formatPrinter['italic'] . " / Height" . $this->_formatPrinter['noitalic'], 35, ' ', STR_PAD_RIGHT) . "";
			// $data .= $this->_formatPrinter['italic'];
			// $data .= " / Height" . "";
			// $data .= $this->_formatPrinter['noitalic'];
			$data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			$data .= $this->_formatPrinter['bold'];
			$data .= str_pad($data_checkup->TINGGI_BADAN, 3, ' ', STR_PAD_RIGHT) . "";
			$data .= $this->_formatPrinter['nobold'];
			$data .= str_pad("", 2, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad("cm", 3, ' ', STR_PAD_BOTH) . "";
			// $data .= "\n";
			// $data .= str_pad("Keterangan", 33, ' ', STR_PAD_RIGHT) . "";
			// $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
			// $data .= str_pad('-', 3, ' ', STR_PAD_RIGHT) . "";
			$data .= "\n";
			$data .= "\n";
			$data .= "\n";
			$data .= "\n";
			$data .= str_pad("", 47, ' ', STR_PAD_BOTH) . "";
			$data.= str_pad($data_rs->NAMA_KOTA . ", " . dateIndonesiaLable($today), 65, ' ', STR_PAD_BOTH) . '';
			$data .= "\n";
			$data .= str_pad("", 47, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad("A.n. Tim Medis", 65, ' ', STR_PAD_BOTH) . "";
			$data .= "\n";
			$data .= str_pad("", 47, ' ', STR_PAD_BOTH) . "";
			$data .= $this->_formatPrinter['italic'];
			$data .= str_pad("The Medical Team", 65, ' ', STR_PAD_BOTH) . "";
			$data .= $this->_formatPrinter['noitalic'];
			$data .= "\n\n\n\n";
			$data .= str_pad("", 47, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad($data_checkup->NAMA_DOKTER, 65, ' ', STR_PAD_BOTH) . "";
			$data .= "\n";
			$data .= str_pad("", 47, ' ', STR_PAD_BOTH) . "";
			$data .= str_pad('NIP/SIP : ' . $data_checkup->NIP_DOKTER, 65, ' ', STR_PAD_BOTH) . "";
			$data .= "\n";
			$data .= "\n";
			$data .= "\n";
			$data .= "\n";
			$data .= str_pad("Tembusan" . $this->_formatPrinter['italic'] . " / Filled copies" . $this->_formatPrinter['noitalic'], 112, ' ', STR_PAD_RIGHT) . "\n";
			// $data .= $this->_formatPrinter['italic'];
			// $data .= " / Filled copies" . "";
			// $data .= $this->_formatPrinter['noitalic'];
			$data .= str_pad("1. Instalasi Catatan Medis" . $this->_formatPrinter['italic'] . " / Medical Record Division" . $this->_formatPrinter['noitalic'], 112, ' ', STR_PAD_RIGHT) . "\n";
			// $data .= $this->_formatPrinter['italic'];
			// $data .= "Medical Record Division" . "";
			// $data .= $this->_formatPrinter['noitalic'];
			$data .= str_pad("", 2, ' ', STR_PAD_BOTH) . "";

			$data .= str_pad(" (Ditempel dalam berkas Catatan Medis)", 112, ' ', STR_PAD_RIGHT) . "\n";
			$ip = $_SERVER['REMOTE_ADDR'];
			$printer = $this->getKodePrinterByKodeCetakDok($ip, 'CETAK_GCU', true);
			if ($printer == '0') {
				$response['msg'] = 'Data gagal dicetak';
			} else {
				$ret = $this->sendToPrinterEpsonLX($printer['ip_printer'], $printer['nama_printer'], $data);
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil dicetak';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function saveGCU() {
		$response = array(
			'sukses' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['normGCU']) && empty($post['noregGCU']) && empty($post['idKunjunganGCU'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db= $this->pelayanan_irj_model->save_general_checkup($post);
			if($db){
				$response['msg'] = 'Data berhasil disimpan/diubah.';
				$response['sukses'] = TRUE;
			}else{
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function load_kunj_ulang() {
		$response = array(
			'valid' => false,
			'reminder' => array(),
			'kunjungan' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['norm']) && !empty($post['kode_kunjungan'])) {
			$response['valid'] = true;
			$reminder = $this->pelayanan_irj_model->loadDataReminder(array('kode_kunjungan' => $post['kode_kunjungan']));
			if ($reminder) {
				$response['reminder'] = $reminder->result_array();
			}
			$kunjungan = $this->pelayanan_irj_model->loadDataKunjUlang(array('norm' => $post['norm']));
			if ($kunjungan) {
				$response['kunjungan'] = $kunjungan->result_array();
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function load_server_gateway() {
		$response = array(
			'valid' => false,
			'connection' => false,
			'msg' => ''
		);
		$data_result = $this->pelayanan_irj_model->loadServerGateway();
		if ($data_result) {
			$response['valid'] = true;
			$data_connection = @mysqli_connect($data_result->SSMSGW_IP, $data_result->SSMSGW_USERNAME, $data_result->SSMSGW_PASS);
			if ($data_connection) {
				$response['connection'] = true;
				$response['msg'] = 'Terhubung dengan server sms gateway.';
			} else {
				$response['msg'] = 'Tidak terhubung dengan server sms gateway.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, server gateway belum disetting.';
		}
		echo json_encode($response);
	}

	public function save_kunjungan_ulang() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'connection' => false,
			'msg' => array()
		);

		$post = $this->input->post();
		$detail = array();
		$db_server = $this->pelayanan_irj_model->loadServerGateway();
		
		foreach ($post['data_detail'] as $value) {
			if (!empty($value['IS_UBAH'])) {
				if (empty($value['TGL_RENCANA_KUNJUNGAN']) || empty($value['JAM_RENCANA_KUNJUNGAN'])) {
					$response['msg'][] = 'Tanggal & Jam belum diisi, silahkan lengkapi isian untuk dapat melanjutkan proses simpan.';
				} else if (empty($value['KODE_REF_KUNJ_ULANG'])) {
					$response['msg'][] = 'Jenis Kunjungan belum diisi, silahkan lengkapi isian untuk dapat melanjutkan proses simpan.';
				} else if (empty($value['RENCANA_TINDAKAN'])) {
					$response['msg'][] = 'Rencana Tindakan belum diisi, silahkan lengkapi isian untuk dapat melanjutkan proses simpan.';
				} else {
					$date_time = new DateTime();
					$curr_time = $date_time->getTimestamp();
					$renc_time = $date_time::createFromFormat('d-m-Y H:i', $value['TGL_RENCANA_KUNJUNGAN'] . ' ' . $value['JAM_RENCANA_KUNJUNGAN'])->getTimestamp();
					$db_kunjungan = $this->pelayanan_irj_model->loadDataKunjUlang(array('norm' => $value['NORM'], 'tgl_rencana' => $value['TGL_RENCANA_KUNJUNGAN'], 'is_batal' => '0'));
					$db_set_quota = $this->pelayanan_irj_model->dbGetQuotaJenisKunjungan($value['KODE_REF_KUNJ_ULANG']);
					$db_set_group = $this->pelayanan_irj_model->loadRefKunjunganUlang(array('kode' => $value['KODE_REF_KUNJ_ULANG']));
					
					if ($renc_time < $curr_time && $value['IS_BATAL_DATABASE'] == $value['IS_BATAL']) {
						$response['msg'][] = 'Tanggal rencana kunjungan tidak boleh kurang dari waktu saat ini.';
					} else if (empty($value['KODE_TRANS_KUNJ_ULANG']) && $db_kunjungan !== FALSE) {
						$data_kunjungan =  $db_kunjungan->result();
						if($value['KODE_REF_KUNJ_ULANG'] === $data_kunjungan[0]->KODE_REF_KUNJ_ULANG){
							$response['msg'][] = 'Ditemukan data jenis rencana kunjungan ulang yang sama pada tanggal ' . $value['TGL_RENCANA_KUNJUNGAN'] . '.';
						}
						
					} else if (!empty($value['KODE_TRANS_KUNJ_ULANG']) && $db_kunjungan !== FALSE ) {
						$data_kunjungan =  $db_kunjungan->result();
						if($value['KODE_REF_KUNJ_ULANG'] === $data_kunjungan[0]->KODE_REF_KUNJ_ULANG){
							if($value['IS_BATAL'] !== '1'){
								$response['msg'][] = 'Ditemukan data jenis rencana kunjungan ulang yang sama pada tanggal ' . $value['TGL_RENCANA_KUNJUNGAN'] . '.';
							}
						}
					} else if (empty($value['KODE_TRANS_KUNJ_ULANG']) && $db_set_quota > 0) {
						if ($db_set_group->num_rows() > 0 && !empty($db_set_group->row()->KODE_GROUP)) {
							$kuota_terisi = $this->pelayanan_irj_model->getKuotaKunjunganUlangByRefGroup(array('kode_group' => $db_set_group->row()->KODE_GROUP, 'tanggal' => $value['TGL_RENCANA_KUNJUNGAN']));
						} else {
							$kuota_terisi = $this->pelayanan_irj_model->getKuotaKunjunganUlangByRef(array('kode_ref' => $value['KODE_REF_KUNJ_ULANG'], 'tanggal' => $value['TGL_RENCANA_KUNJUNGAN']));
						}
						if ($kuota_terisi >= $db_set_quota) {
							$response['msg'][] = 'Kuota sudah penuh untuk tanggal ' . $value['TGL_RENCANA_KUNJUNGAN'] . '. Silakan pilih kunjungan pada tanggal yang lain.';
						}
					}
				}
				if (empty($response['msg'])) {
					$detail[] = $value;
				}
			}
		}

		if (empty($response['msg']) && !empty($detail)) {
			$response['valid'] = TRUE;
			$post['data_detail'] = $detail;
			try {
				$data_result = $this->pelayanan_irj_model->saveKunjunganUlang($post);
				if ($data_result) {
					$response['sukses'] = $data_result['sukses'];
					$response['connection'] = $data_result['connection'];
					array_push($response['msg'], $data_result['msg']);
				} else {
					array_push($response['msg'], 'Data gagal disimpan/diubah');
				}
			} catch (Exception $e) {
				array_push($response['msg'], $e->getTraceAsString());
			}
		} else {
			$response['msg'][] = '</br> Tidak ada data tersimpan.';
		}

		echo json_encode($response);
	}

	public function load_jadwal_dokter() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$this->load->model('emr/emr_model');
		if (!empty($post['tgl']) && (!empty($post['kode_pegawai']) || !empty($post['nama_pegawai_lengkap']))) {
			$data = $this->emr_model->loadJadwalDokter($post);
			if ($data) {
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = 'Dokter tidak mempunyai jadwal.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}

		echo json_encode($response);
	}

	public function load_nama_jadwal_dokter() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$this->load->model('emr/emr_model');
		if (empty($post['tgl'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$data = $this->emr_model->loadJadwalDokter($post);
			if ($data) {
				foreach ($data->result() as $value) {
					$response['data'][] = $value->NAMA_PEGAWAI;
				}
			} else {
				$response['msg'] = 'Dokter tidak mempunyai jadwal.';
			}
		}
		echo json_encode($response);
	}

	public function cek_hari_aktif_pelayanan() {
		$valid = 0;
		$msg = '';
		$post = $this->input->post();
		if (!empty($_POST['tgl'])) {
			$tgl = $_POST['tgl'];
			/* sabtu ahad = 6,7 */
			$arrLibur = array(6, 7);
			$date = date_create($tgl);
			$hari = date_format($date, "N");
			if (!in_array($hari, $arrLibur)) {
				$libur = $this->pelayanan_irj_model->dataHariLibur($tgl);
				if (empty($libur)) {
					$valid = 1;
					$msg = 'Hari Valid';
				} else {
					$msg = 'Hari Libur Nasional';
				}
			} else {
				$msg = 'Hari Libur (' . $hari . ')';
			}
		} else {
			$msg = 'Data tidak valid, silahkan refresh halaman.';
		}
		$response = array(
			'valid' => $valid,
			'msg' => $msg
		);
		echo json_encode($response);
	}

	public function simpanRiwayatCatKhusus() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		if (!empty($_POST['input_norm_rck'])) {
			$response['valid'] = true;
			$param = array(
				'MST_PASIEN_MPAS_NORM' => $_POST['input_norm_rck'],
				'TCKPAS_ALERGI' => $_POST['txt_alergi_rck'],
				'TCKPAS_ALERGI_OBT' => $_POST['txt_alergi_obat_rck'],
				'TCKPAS_CAT_KHUSUS' => $_POST['txt_catatan_rck'],
				'TCKPAS_LASTUPDATE' => 'SYSDATE',
				'TCKPAS_USERUPDATE' => $this->session->userdata('userid')
			);
			$data_result = $this->pelayanan_irj_model->simpanRiwayatCatKhusus($param);
			if ($data_result) {
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil disimpan/diubah';
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman';
		}
		echo json_encode($response);
	}

	public function hapusRCK() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['norm'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$response['valid'] = true;
			$data_result = $this->pelayanan_irj_model->hapusRCK($post);
			if ($data_result) {
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil disimpan/diubah';
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah';
			}
		}
		echo json_encode($response);
	}

	public function loadRCK() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['norm'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$response['valid'] = true;
			$data_result = $this->pelayanan_irj_model->loadRCK($post);
			if ($data_result) {
				$response['data'] = $data_result->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function cetak_barcode_aerocom() {
		$response = array(
			'valid' => false,
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$response['valid'] = true;
			$db_save = $this->pelayanan_irj_model->saveTransKirimSampleLabUnit($post);
			if ($db_save === FALSE) {
				$response['msg'] = 'Data gagal disimpan.';
			} else {
				$db_sample = $this->pelayanan_irj_model->loadTransKirimSampleLabUnit($post);
				if ($db_sample) {
					foreach ($db_sample->result() as $value) {
						$content = '';
						$content .= 'SIZE 52 mm,25 mm' . "\n"; //ukuran kertas
						$content .= 'DIRECTION 1' . "\n";
						$content .= 'CLS' . "\n";
						$content .= 'BARCODE 15,35,"128",70,0,0,2,2,"' . $value->NORM . '"' . "\n";

						$content .= 'TEXT 20,120,"0",0,9,9,"' . $value->NORM . ' - ' . $value->TGL_KIRIM . '"' . "\n";
						$content .= 'TEXT 20,150,"0",0,9,9,"' . getPersonName(20, $value->NAMA_PASIEN) . '"' . "\n";
						$content .= 'TEXT 20,175,"0",0,8,8,"' . $value->NAMA_UNIT_ASAL . '"' . "\n";
						$content .= 'PRINT ' . $post['jml_cetak'] . ',1' . "\n";
						$printer = $this->getKodePrinterByKodeCetakDok($_SERVER['REMOTE_ADDR'], 'CETAK_AEROCOM', true);
						$send_printer = $this->sendToNetworkPrinter($printer['ip_printer'], $printer['nama_printer'], $content);
						if ($send_printer) {
							$response['msg'] = 'Data berhasil dicetak.';
						} else {
							$response['msg'] = 'Data gagal dicetak.';
						}
					}
				}
			}
		}
		echo json_encode($response);
	}

	public function load_mst_ppkrs() {
		$response = array(
			'valid' => false,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$response['valid'] = true;
			$data_result = $this->pelayanan_irj_model->loadMstPpkrs($post);
			if ($data_result) {
				$response['data'] = $data_result->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		}
		echo json_encode($response);
	}

	public function dataAllTindakan($param) {
		$data = array();
		$data_result = $this->global_pelayanan_model->loadAllProduk($param);
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data[] = array(
					'kodeProduk' => $row->MPRO_KODE,
					'namaProduk' => str_replace("'", "", $row->MPRO_NAMA)
				);
			}
		}
		return json_encode($data);
	}

	public function loadAllPelayananIrj() {
		$response = array(
			'valid' => false,
			'data_kunjungan' => array(),
			'global_kode_pelayanan' => $this->global_kode_mapping,
			'data_inacbg' => array(),
			'msg' => array(
				'mesin' => ''
			)
		);
		$post = $this->input->post();
		if (empty($post['idKunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$response['valid'] = true;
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
					'KODE_DOKTER_KUNJUNGAN_UTAMA' => !empty($db_kunjungan->KODE_DOKTER_KUNJUNGAN_UTAMA) ? ($db_kunjungan->KODE_DOKTER_KUNJUNGAN_UTAMA) : '',
					'IS_MELAHIRKAN' => $db_kunjungan->IS_MELAHIRKAN,
					'IS_MELAHIRKAN_UTAMA' => $db_kunjungan->IS_MELAHIRKAN_UTAMA,
					'KODE_SMF' => !empty($db_kunjungan->KODE_SMF) ? ($db_kunjungan->KODE_SMF) : '',
					'KODE_SMF_UTAMA' => !empty($db_kunjungan->KODE_SMF_UTAMA) ? ($db_kunjungan->KODE_SMF_UTAMA) : '',
					'NAMA_SMF' => !empty($db_kunjungan->NAMA_SMF) ? ($db_kunjungan->NAMA_SMF) : '',
					'NAMA_SMF_UTAMA' => !empty($db_kunjungan->NAMA_SMF_UTAMA) ? ($db_kunjungan->NAMA_SMF_UTAMA) : '',
					'IS_PELAYANAN_IRJ' => $db_kunjungan->IS_PELAYANAN_IRJ,
					'KODE_STATUS_RUJUK' => $db_kunjungan->KODE_STATUS_RUJUK,
					'NAMA_UNIT_ASAL_RUJUK' => $db_kunjungan->NAMA_UNIT_ASAL_RUJUK,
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
					'ALAMAT_LENGKAP' => !empty($db_kunjungan->ALAMAT_LENGKAP) ? ($db_kunjungan->ALAMAT_LENGKAP) : '',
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
					'KODE_MAP_STATUS_BAYAR' => !empty($db_kunjungan->KODE_MAP_STATUS_BAYAR) ? ($db_kunjungan->KODE_MAP_STATUS_BAYAR) : '',
					'KODE_MAP_BACKDATE_PLY' => $db_kunjungan->KODE_MAP_BACKDATE_PLY,
					'KODE_MAP_TANGGAL_BAYAR' => !empty($db_kunjungan->KODE_MAP_TANGGAL_BAYAR) ? ($db_kunjungan->KODE_MAP_TANGGAL_BAYAR) : '',
					'KODE_MAP_KUNJ_BAYAR' => !empty($db_kunjungan->KODE_MAP_KUNJ_BAYAR) ? ($db_kunjungan->KODE_MAP_KUNJ_BAYAR) : '',
					'KODE_STATUS_STOP_HR' => !empty($db_kunjungan->KODE_STATUS_STOP_HR) ? ($db_kunjungan->KODE_STATUS_STOP_HR) : '',
					'TANGGAL_STOP_RAWAT' => !empty($db_kunjungan->TANGGAL_STOP_RAWAT) ? ($db_kunjungan->TANGGAL_STOP_RAWAT) : '',
					'TANGGAL_REG_KELUAR' => !empty($db_kunjungan->TANGGAL_REG_KELUAR) ? ($db_kunjungan->TANGGAL_REG_KELUAR) : '',
					'IS_DATANG' => $db_kunjungan->IS_DATANG,
					'TGL_REG_RUJUK_TUJUAN' => !empty($db_kunjungan->TGL_REG_RUJUK_TUJUAN) ? ($db_kunjungan->TGL_REG_RUJUK_TUJUAN) : '',
					'TGL_SAMPAI' => !empty($db_kunjungan->TGL_SAMPAI) ? ($db_kunjungan->TGL_SAMPAI) : '',
					'JAM_SAMPAI' => !empty($db_kunjungan->JAM_SAMPAI) ? ($db_kunjungan->JAM_SAMPAI) : '',
					'SISA_MASA_BERLAKU_SEP' => !empty($db_kunjungan->SISA_MASA_BERLAKU_SEP) ? $db_kunjungan->SISA_MASA_BERLAKU_SEP : '',
					'IS_FAST_TRACK' => $db_kunjungan->IS_FAST_TRACK,
					'IS_EMR' => $db_kunjungan->IS_EMR,
					'IS_PAKET_TIND' => $db_kunjungan->IS_PAKET_TIND,
					'KODE_PAKET_TIND' => !empty($db_kunjungan->KODE_PAKET_TIND) ? ($db_kunjungan->KODE_PAKET_TIND) : '',
					'KELAS_PAKET_TIND' => !empty($db_kunjungan->KELAS_PAKET_TIND) ? ($db_kunjungan->KELAS_PAKET_TIND) : '',
					'STAT_KUNJ_LUNAS' => $db_kunjungan->STAT_KUNJ_LUNAS,
					'NAMA_STATUS_KUNJ_BAYAR' => !empty($db_kunjungan->NAMA_STATUS_KUNJ_BAYAR) ? $db_kunjungan->NAMA_STATUS_KUNJ_BAYAR : '',
					'TANGGAL_REG_YMD' => !empty($db_kunjungan->TANGGAL_REG_YMD) ? $db_kunjungan->TANGGAL_REG_YMD : '',
					'NO_PESERTA_BPJS' => !empty($db_kunjungan->NO_PESERTA_BPJS) ? $db_kunjungan->NO_PESERTA_BPJS : '',
					'NO_SEP_BPJS' => !empty($db_kunjungan->NO_SEP_BPJS) ? $db_kunjungan->NO_SEP_BPJS : '',
					'ID_CARA_BAYAR' => !empty($db_kunjungan->ID_CARA_BAYAR) ? $db_kunjungan->ID_CARA_BAYAR : '',
					'DIVISI_AGG' => !empty($db_kunjungan->DIVISI_AGG) ? $db_kunjungan->DIVISI_AGG : ''

				);

				$db_inacbg = $this->global_pelayanan_model->load_tarif_inacbg(array('kode_kunjungan' => $db_kunjungan->KODE_KUNJUNGAN));
				if ($db_inacbg) {
					$response['data_inacbg'] = $db_inacbg;
				}
			}
		}
		echo json_encode($response);
	}

	public function loadJenisGasMedis() {
		$option = '<option value="">...</option>';
		$data_result = $this->pelayanan_irna_model->getGasMedis();
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$option .= '<option value="' . $row->MPRO_KODE . '">' . $row->MPRO_NAMA . '</option>';
			}
		}
		return $option;
	}

	public function loadPoliklinik() {
		if (!empty($_POST['key'])) {
			$data_result = $this->pelayanan_irj_model->getPoliklinikByJenisPelayanan($_POST['key']);
			echo '<option value="">...</option>';
			while ($row = oci_fetch_array($data_result, OCI_RETURN_LOBS)) {
				if (!empty($row['MINS_NAMA'])) {
					echo '<option value="' . $row['MINS_KODE'] . '">' . $row['MINS_NAMA'] . '</option>';
				}
			}
		}
	}

	public function loadSubPoliklinik() {
		if (!empty($_POST['key'])) {
			$data_result = $this->pelayanan_irj_model->getSubPoliklinikByPoliklinik(strtolower($_POST['key']));
			if ($data_result) {
				if (count($data_result) > 1) {
					echo '<option value="">...</option>';
				}
				foreach ($data_result->result() as $row) {
					if (!empty($row->MINS_NAMA)) {
						echo '<option value="' . $row->MINS_KODE . '">' . $row->MINS_NAMA . '</option>';
					}
				}
			} else {
				echo '<option value="">...</option>';
			}
		}
	}

	public function alasanBatalTindakan() {
		$data = array();
		$data_result = $this->pelayanan_irna_model->getAlasanBatalTindakan();
		if ($data_result) {
			foreach ($data_result->result() as $row) {
				$data[] = array(
					'kodeAlasanBatalTindakan' => !empty($row->RALS_KODE) ? ($row->RALS_KODE) : '',
					'namaAlasanBatalTindakan' => !empty($row->RALS_NAMA) ? ($row->RALS_NAMA) : ''
				);
			}
		}
		return $data;
	}

	public function getTarif() {
		if (!empty($_POST['kode'])) {
			echo getTarifTindakan($_POST['kode'], $_POST['statusWarga'], '0', $_POST['kelas'], $_POST['waktu']);
		}
	}

	public function get_icd_info() {
		if (!empty($_POST['icd'])) {
			$icd = $_POST['icd'];
			$data = $this->pelayanan_irj_model->get_icd_info($icd);
			if ($data != NULL) {
				echo $data->MICD10_PENYAKIT;
			} else {
				echo NULL;
			}
		} else {
			echo NULL;
		}
	}

	public function savePelayananAwal() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg'
		);
		$post = $this->input->post();
		if (empty($post['noKunjPemeriksaanAwal']) || empty($post['noRegPemeriksaanAwal']) || empty($post['noMrPemeriksaanAwal'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$response['valid'] = true;
			$data = array(
				'TPAWAL_NOREG' => !empty($post['noRegPemeriksaanAwal']) ? ($post['noRegPemeriksaanAwal']) : '',
				'TPAWAL_NOMR' => !empty($post['noMrPemeriksaanAwal']) ? ($post['noMrPemeriksaanAwal']) : '',
				'TPAWAL_BB' => !empty($post['beratBadan']) ? ($post['beratBadan']) : '',
				'TPAWAL_TB' => !empty($post['tinggiBadan']) ? ($post['tinggiBadan']) : '',
				'TPAWAL_TD' => !empty($post['tekananDarah']) ? ($post['tekananDarah']) : '',
				'TPAWAL_IMT' => !empty($post['mit']) ? ($post['mit']) : '',
				'TPAWAL_NADI' => !empty($post['frekuensiNadi']) ? ($post['frekuensiNadi']) : '',
				'TPAWAL_RESPIRASI' => !empty($post['inputFrekuensiNafas']) ? ($post['inputFrekuensiNafas']) : '',
				'TPAWAL_KESADARAN' => !empty($post['inputKesadaran']) ? ($post['inputKesadaran']) : '',
				'TPAWAL_USERUPDATE' => $this->session->userdata('userid'),
				'TRANS_KUNJ_PASIEN_TKPAS_ID' => !empty($post['noKunjPemeriksaanAwal']) ? ($post['noKunjPemeriksaanAwal']) : '',
				'TPAWAL_ANAMNESA' => !empty($post['ketAnamnesa']) ? ($post['ketAnamnesa']) : '',
				'TPAWAL_SUHU' => !empty($post['suhu']) ? str_replace(',', '.', $post['suhu']) : ''
			);
			$data_result = $this->pelayanan_irj_model->crudPemeriksaanAwal($_POST['pelayananAwal'], $data);
			if ($data_result) {
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil disimpan/diubah.';
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function hapusKondisiAkhir() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['idKondisiAkhir'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$response['valid'] = true;
			$data_result = $this->pelayanan_irj_model->hapusKondisiAKhir($post['idKondisiAkhir']);
			if ($data_result) {
				$response['sukses'] = true;
				$response['msg'] = 'Data berhasil dihapus.';
			} else {
				$response['msg'] = 'Data gagal dihapus.';
			}
		}
		echo json_encode($response);
	}

	public function get_tambah_wo_poli() {
		$response = array(
			'valid' => true,
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$db = $this->pelayanan_irj_model->cariTambahRujukan($post);
		if ($db) {
			$response['data'] = $db->result_array();
		} else {
			$response['msg'] = 'Data tidak ditemukan.';
		}
		echo json_encode($response);
	}

	public function get_wo_poli() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		$db = $this->pelayanan_irj_model->getWoPoli($post);
		if ($db) {
			$response['data'] = $db->result_array();
		} else {
			$response['msg'] = 'Data tidak ditemukan.';
		}		
		echo json_encode($response);
	}

	public function saveRujukanIrna() {
		$response = array(
			'status' => FALSE,
			'kode_kunjungan' => '',
		);
		$post = $this->input->post();
		if(empty($post['kode_trans_wo'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db_wo = $this->pelayanan_irj_model->loadDataWoPoli($post['kode_trans_wo']);
			if($db_wo){
				$db_wo = $db_wo->row();
				$db_reg = $this->pelayanan_jadwal_operasi_model->kunjungan(array(
					':pType' => 'create',
					':pTKPAS_ID' => '',
					':pNoMr' => $db_wo->TWPOLI_NOMR,
					':pNoReg' => $db_wo->MST_UNIT_INST_MINS_KODE,
					':pTglReg' => $_POST['dateServer'],
					':pNoUrutInst' => '',
					':pRujukStatus' => '1',
					':pUserUpdate' => $this->session->userdata('userid'),
					':pJenisPly' => substr($db_wo->MST_UNIT_INST_MINS_KODE, 0, 2),
					':pProsMasuk' => substr($db_wo->MST_UNIT_INS_MNS_KD_AWL, 0, 2),
					':pCaraMasuk' => '12', 
					':pPpkrs' => '',
					':pInstalasi' => $db_wo->MST_UNIT_INST_MINS_KODE,
					':pTglRujuk' => '',
					':pSmfPerujuk' => '',
					':pNoRegAsal' => $db_wo->TWPOLI_NOREG,
					':pNoSurat' => '',
					':pIsDatang' => '0',
					':pIsBatal' => '0',
					':pIsMelahirkan' => '',
					':pInstPerujuk' => $db_wo->MST_UNIT_INS_MNS_KD_AWL,
					':pPenyebPenykt' => '',
					':pIcd10Kode' => '',
					':pMapPemeriksa' => '',
					':pKelas' => $db_wo->REF_KELAS_RKLS_KODE,
					':pPicIrnaId' => '',
					':pDokterKode' => '',
					':pSmfKode' => '',
					':pNamaDokter' => '',
					':pDokterKodeIntPerujuk' => '',
					':pIcd10Perujuk' => '',
					':retval' => ''
				));
				$db_reg = explode('#', $db_reg);
				if ($db_reg[0] != '0' && $db_reg[1] != '0') {
					$db_update = $this->pelayanan_irj_model->updateWoPoli(array(
						'TWPOLI_ID' => $post['kode_trans_wo'],
						'TWPOLI_NOREG_TUJUAN' => $db_reg[0],
						'TRANS_KUNJ_TKPAS_ID_POLI' => $db_reg[1],
						'TWPOLI_IS_VERIF' => '1',
						'TWPOLI_USERUPDATE' => $this->session->userdata('userid'),
					));
					if($db_update){
						$response['status'] = TRUE;
						$response['kode_kunjungan'] = $db_reg[1];
						$response['msg'] = 'Data berhasil disimpan.';
					}else{
						$response['msg'] = 'Data gagal disimpan.';
					}
				} else {
					$response['msg'] = 'Tidak boleh melakukan rujukan poli yang sama dalam 1 hari.';
				}
			}else{
				$response['msg'] = 'Data work order tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function batalRujukanIrna() {
		$response = array(
			'valid' => false,
			'sukses' => false,
			'msg' => ''
		);
		if (!empty($_POST['idWoPoli'])) {
			$response['valid'] = true;
			$param = array(
				'kode_trans_wo' => $_POST['idWoPoli'],
				'user_id' => $this->session->userdata('userid')
			);
			$data_result = $this->pelayanan_irj_model->getDataBatalRujukan($param['kode_trans_wo']);
			if ($data_result) {
				$data_result_batal = $this->pelayanan_irj_model->batalRujukanIrna($param['kode_trans_wo'], $param['user_id'], $data_result->TWPOLI_NOREG_TUJUAN, $data_result->TRANS_KUNJ_TKPAS_ID_POLI);
				if ($data_result_batal) {
					$response['sukses'] = true;
					$response['msg'] = 'Data berhasil dibatalkan';
				} else {
					$response['msg'] = 'Data gagal dibatalkan';
				}
			} else {
				$response['msg'] = 'Data tidak ditemukan';
			}
		} else {
			$response['msg'] = 'Data tidak valid';
		}
		echo json_encode($response);
	}

	public function simpan_rujukan_poli() {
		$response = array(
			'status' => FALSE,
			'msg' => '',
		);
		$post = $this->input->post();
		if(empty($post['KODE_TRANS_KUNJUNGAN'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->pelayanan_irj_model->simpanRujukanPoli($post);
			if($db){
				$response['status'] = TRUE;
				$response['msg'] = 'Data berhasil disimpan.';
			}else{
				$response['msg'] = 'Data gagal disimpan.';
			}
		}	
		echo json_encode($response);
	}

	public function load_data_rencana_tindakan() {
		$response = array(
			'status' => FALSE,
			'msg' => 'Silakan pilih jenis kunjungan dahulu',
			'data' => array()
		);

		$post = $this->input->post();

		if (!empty($post['id'])) {

			$arrParams = array(
				'kode_kunjungan_ulang' => $post['id'],
				'kode_unit_instalasi' => $post['kode_unit_instalasi'],
			);
			$data = $this->pelayanan_irj_model->dbGetRefTindakanKunjunganUlang($arrParams);

			if ($data->num_rows() > 0) {
				$arrNamaTindakan = array();
				foreach ($data->result_array() as $row) {
					$arrNamaTindakan[] = $row['NAMA'];
				}

				$response['data'] = $arrNamaTindakan;
				$response['status'] = TRUE;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Tidak ditemukan rencana tindakan pada jenis kunjungan yang dipilih.';
			}
		}

		echo json_encode($response);
	}

	public function load_jadwal_fast_track() {
		$response = array(
			'valid' => FALSE,
			'jadwal' => array(),
			'dokumen' => array(),
			'order' => array(),
			'msg' => ''
		);

		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$response['valid'] = TRUE;
			$response['jadwal'] = $this->pelayanan_irj_model->loadJadwalFastTrack($post)->row();
			$dokumen = $this->pelayanan_irj_model->loadTransDokFastTrack($post);
			if ($dokumen) {
				$response['dokumen'] = $dokumen->result_array();
			}
			if (!empty($response['jadwal']->KODE_TRANSAKSI)) {
				$order = $this->pelayanan_irj_model->loadOrderJadwalFastTrack(array('kode_trans_jadwal' => $response['jadwal']->KODE_TRANSAKSI));
				if ($order) {
					$response['order'] = $order->result_array();
				}
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function save_jadwal_fast_track() {
		$response = array(
			'valid' => FALSE,
			'sukses' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		$this->load->model('pelayanan/pelayanan_irna_model');
		$is_op_not_exist = $is_dokter_beririsan = 0;
		$html_msg = $html_msg_dok = '';

		if (!empty($post['input_kode_row_jft'])) {
			$array_rencana_operasi = array(
				'kamar_operasi'=>$post['slct_kode_kamar_jft'],
				'tgl_awal'=>$post['input_tgl_operasi_jft'].' '.$post['input_jam_operasi_jft'],
				'tgl_akhir'=>$post['input_tanggal_rencana_selesai_jft'].' '.$post['input_jam_rencana_selesai_jft'],
				'kode_jadwal'=>''
			);
			$temp_jft = $kode_dokter = array();

			foreach ($post['input_kode_row_jft'] as $k => $v) {
				if (!in_array(RFTIND_KODE_OPERATOR, $post['slct_kode_formasi_jft'][$v])) {
					$temp_jft[] = $post['input_nama_tindakan_jft'][$v];
				}

				foreach ($post['input_kode_pegawai_jft'][$v] as $kunci => $nilai) {
					if ($post['slct_kode_formasi_jft'][$v][$kunci] === RFTIND_KODE_OPERATOR && !in_array($nilai, $kode_dokter)) {
						$kode_dokter[] = $nilai;
					}
				}
			}
			if (!empty($temp_jft)) {
				$is_op_not_exist = 1;
				$html_msg = '<b>' . implode(', ', $temp_jft). '</b>';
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

		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else if (!isset($post['input_kode_row_jft'])) {
			$response['msg'] = 'Data tidak valid, silahkan mengisikan order tindakan.';
		} else if ($is_op_not_exist) {
			$response['msg'] = 'Tindakan ' . $html_msg . ' tidak memiliki dokter operator.<br>Silahkan melengkapi data order tindakan.';
		} else if ($is_dokter_beririsan) {
			$response['msg'] = $html_msg_dok . '<br>silahkan mengisi order operasi di jam yang berbeda.';
		} else {
			$response['valid'] = TRUE;
			$save = $this->pelayanan_irj_model->saveJadwalFastTrack($post);
			if ($save) {
				$response['sukses'] = $save['sukses'];
				$response['msg'] = $save['msg'];
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function batal_jadwal_fast_track() {
		$response = array(
			'valid' => FALSE,
			'sukses' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['kode_kunjungan'])) {
			$response['valid'] = TRUE;
			$save = $this->pelayanan_irj_model->batalJadwalFastTrack($post);
			if ($save) {
				$response['sukses'] = $save['sukses'];
				$response['msg'] = $save['msg'];
			} else {
				$response['msg'] = 'Data gagal dibatalkan.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function validasi_tgl_fast_track() {
		$response = array(
			'valid' => false,
			'data' => array(
				'tgl' => '',
				'jam' => ''
			),
			'msg' => ''
		);
		$post = $this->input->post();
		if (!empty($post['tgl_rencana_operasi'])) {
			$response['valid'] = true;
			$tgl_map = DateTime::createFromFormat('H:i:s', getStatusSettingGeneral('min_time_wo_fasttrack'));
			$tgl_masuk_irna = DateTime::createFromFormat('d-m-Y H:i:s', $post['tgl_masuk_irna']);
			$tgl_rencana_operasi = DateTime::createFromFormat('d-m-Y H:i:s', $post['tgl_rencana_operasi']);
			$tgl_rencana_operasi_max = new DateTime('+30 day');

			if ($tgl_rencana_operasi->format('YmdHis') < $tgl_masuk_irna->format('YmdHis')) {
				$tgl_rencana_operasi = DateTime::createFromFormat('d-m-Y H:i:s', $tgl_masuk_irna->format('d-m-Y H:i:s'));
			}
			$data = $this->pelayanan_irj_model->validasiTglFastTrack(array('tgl' => $tgl_rencana_operasi->format('d-m-Y H:i:s')));
			if ($data) {
				$data = $data->row();
				$tgl_rencana_operasi = DateTime::createFromFormat('d-m-Y H:i:s', $data->TGL);
				$response['data']['tgl'] = $tgl_rencana_operasi->format('d-m-Y');
				$response['data']['jam'] = $tgl_rencana_operasi->format('H:i:s');
				if (empty($data->IS_SATURDAY) && $tgl_rencana_operasi->format('His') < $tgl_map->format('His')) {
					$response['msg'] = 'Jam rencana operasi harus lebih dari atau sama dengan jam ' . $tgl_map->format('H:i:s') . '.';
					$response['data']['jam'] = $tgl_map->format('H:i:s');
				} 
				else if ($tgl_rencana_operasi->format('YmdHis') > $tgl_rencana_operasi_max->format('YmdHis')) {
					$response['msg'] = 'Data tidak valid, tanggal rencana tidak boleh melebihi tanggal ' . $tgl_rencana_operasi_max->format('d-m-Y');
					$response['data']['tgl'] = $tgl_rencana_operasi_max->format('d-m-Y');
					$response['data']['jam'] = $tgl_rencana_operasi->format('H:i:s');
				}
				$response['tgl_max'] = $tgl_rencana_operasi_max->format('d-m-Y H:i:s');
			} else {
				$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
			}
		} else {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}
		echo json_encode($response);
	}

	public function load_data_ref_kunjungan_ulang() {
		$response = array(
			'msg' => '',
			'data' => array()
		);
		$post = $this->input->post();
		$db = $this->pelayanan_irj_model->loadRefKunjunganUlang($post);
		if($db){
			foreach ($db->result() as $row) {
				$response['data'][] = $row->NAMA;
			}
		}else{
			$response['msg'] = 'Data tidak ditemukan.';
		}
		echo json_encode($response);
	}

	public function load_rujukan_antar_poli() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['input_tgl_awal_arp']) && empty($post['input_tgl_akhir_arp']) &&
				empty($post['input_noreg_arp']) && empty($post['input_norm_arp']) &&
				empty($post['input_nama_arp']) && empty($post['slct_kode_instalasi_arp']) &&
				empty($post['slct_kode_sub_instalasi_arp']) && empty($post['kode_transaksi'])) {
			$response['msg'] = 'Data tidak valid, silahkan masukkan kriteria pencarian.';
		} else {
			$data = $this->pelayanan_irj_model->loadRujukanAntarPoli($post);
			if ($data) {
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function load_map_pemeriksaan_instalasi() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_unit'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$data = $this->pelayanan_irj_model->loadMapPemeriksaanInstalasi($post);
			if ($data) {
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}

	public function load_dokter_pemeriksa() {
		$post = $this->input->get();
		$response = array();

		if (!empty($post['tanggal_registrasi']) && !empty($post['kode_unit_instalasi'])) {
			$data = $this->global_pelayanan_model->load_general_mapping_pelaksana_dokter($post);
			if ($data) {
				foreach ($data->result() as $value) {
					$text = !empty($value->NAMA_DOKTER) ? $value->NAMA_DOKTER : $value->NAMA_PEGAWAI_LENGKAP;
					if (!empty($value->SHIFT)) {
						$text .= ' Sesi '.$value->SHIFT.' ('.$value->JAM_AWAL.'-'.$value->JAM_AKHIR.')';
					}
					$response[] = array(
						"id" => $value->KODE_PEGAWAI,
						"text" => $text,
						"nama_pegawai" => $value->NAMA_PEGAWAI,
						"nama_dokter" => $value->NAMA_PEGAWAI_LENGKAP,
						"is_sip" => $value->IS_SIP,
						"is_aktif_sip" => $value->IS_AKTIF_SIP,
						"kode_unit_dokter" => !empty($value->KODE_UNIT_DOKTER) ? $value->KODE_UNIT_DOKTER : '',
						"is_absen" => $value->IS_ABSEN,
						"color" => $value->COLOR,
						"msg" => !empty($value->MSG) ? $value->MSG : '',
						"sesi" => !empty($value->SHIFT) ? $value->SHIFT : '',
						"kode_smf" => $value->KODE_SMF
					);
				}
			}
		}
		if (empty($response)) {
			$response = array(
				"id" => '',
				"text" => '',
				"nama_pegawai" => '',
				"nama_dokter" => '',
				"is_sip" => '',
				"is_aktif_sip" => '',
				"kode_unit_dokter" => '',
				"is_absen" => '',
				"color" => '',
				"msg" => '',
				"sesi" => '',
				"kode_smf" => ''
			);
		}

		echo json_encode($response);
	}

	public function save_rujukan_antar_poli() {
		$response = array(
			'sukses' => FALSE,
			'data' => array(
				'kode_kunjungan' => '',
				'norm' => '',
				'is_grouping' => '0'
			),
			'msg' => ''
		);

		$post = $this->input->post();
		if (empty($post['input_norm_ambil_arp']) && empty($post['input_noreg_ambil_arp']) && empty($post['input_kode_trans_arp'])) {
			$response['msg'] .= 'Data tidak valid, silahkan refresh halaman.<br>';
		} else {
			$db_rujukan = $this->pelayanan_irj_model->loadRujukanAntarPoli(array('kode_transaksi' => $post['input_kode_trans_arp']));
			$db_registrasi = $this->pelayanan_irj_model->duplicatePasienRujukanAntarPoli(array('norm' => $post['input_norm_ambil_arp']));
			$db_pembayaran = $this->pelayanan_irj_model->duplicateCaraBayarRujukanAntarPoli(array('noreg' => $post['input_noreg_ambil_arp']));
			$db_cara_masuk = $this->pelayanan_irj_model->loadRefCaraMasuk(array('kode_cara_masuk' => RCM_KODE_KEPENTINGAN_MEDIS));
			if ($db_rujukan === FALSE || $db_registrasi === FALSE || $db_pembayaran === FALSE || $db_cara_masuk === FALSE) {
				$response['msg'] = 'Data tidak valid, silahkan hubungi Administrator IT.';
			}else {
				$db_rujukan = $db_rujukan->row();
				$db_registrasi = $db_registrasi->row();
				$db_cara_masuk = $db_cara_masuk->row();
				$tgl_registrasi = explode(' ', $post['input_tgl_reg_ambil_arp']);
				$tgl_registrasi_perujuk = explode(' ', $db_rujukan->TGL_REG);
				$db_validasi = $this->pelayanan_irj_model->getRegCurrentDate(array('norm' => $db_rujukan->NORM, 'kode_unit' => $db_rujukan->KODE_UNIT_TUJUAN));

				if (!empty($db_rujukan->IS_GROUPING)) {
					$response['msg'] = 'Data tidak valid, kunjungan sudah dilakukan grouping INACBG.';
				}else if($post['is_rujukan'] == '1' && empty($db_rujukan->IS_AMBIL)){
					$response['msg'] = 'Data tidak valid, data rujukan sudah diambil.';
				}else if($post['is_rujukan'] == '0' && empty($db_rujukan->IS_AMBIL_REG)){
					$response['msg'] = 'Data tidak valid, data rujukan sudah diambil.';
				}else{
					$is_update = empty($db_rujukan->KODE_KUNJUNGAN_TUJUAN) ? TRUE:FALSE;
					if($db_validasi === FALSE){
						$registrasi = array(
							'registrasi' => array(
								'pType' => 'create',
								'pNoMr' => $db_registrasi->MPAS_NORM,
								'pTglDaftar' => $tgl_registrasi[0],
								'pNama' => $db_registrasi->MPAS_NAMA,
								'pTmpLahir' => $db_registrasi->MPAS_TMP_LHR,
								'pTglLahir' => $db_registrasi->TGL_LAHIR,
								'pGender' => $db_registrasi->MPAS_GENDER,
								'pTelp' => $db_registrasi->MPAS_NOTELP,
								'pNoIdent' => $db_registrasi->MPAS_NOIDENT,
								'pStatusWni' => $db_registrasi->MPAS_STATUS_WNI,
								'pAlamat' => $db_registrasi->MPAS_ALAMAT,
								'pRt' => $db_registrasi->MPAS_RT,
								'pRw' => $db_registrasi->MPAS_RW,
								'pKodePos' => $db_registrasi->MPAS_KODEPOS,
								'pNamaSutri' => $db_registrasi->MPAS_NAMA_SUTRI,
								'pNamaAyah' => $db_registrasi->MPAS_NAMA_AYAH,
								'pNamaIbu' => $db_registrasi->MPAS_NAMA_IBU,
								'pFoto' => '',
								'pUserUpdate' => $this->session->userdata('userid'),
								'pSuku' => $db_registrasi->REF_SUKU_RSUKU_KODE,
								'pBahasa' => $db_registrasi->REF_BAHASA_RBHS_KODE,
								'pTitle' => $db_registrasi->REF_TITLE_RTTL_KODE,
								'pMarital' => $db_registrasi->REF_MARITAL_RMA_KODE,
								'pAgama' => $db_registrasi->REF_AGAMA_RAG_KODE,
								'pGoldar' => $db_registrasi->REF_GOLDAR_RGD_KODE,
								'pNegara' => $db_registrasi->REF_NEGARA_RNE_KODE,
								'pPropinsi' => $db_registrasi->REF_PROPINSI_RPR_KODE,
								'pKotaKab' => $db_registrasi->REF_KOTAKAB_RKO_KODE,
								'pKecamatan' => $db_registrasi->REF_KECAMATAN_RKC_KODE,
								'pKelurahan' => $db_registrasi->REF_KELURAHAN_RKL_KODE,
								'pPekerjaan' => $db_registrasi->REF_PEKERJAAN_RPK_KODE,
								'pPendidikan' => $db_registrasi->REF_PENDIDIKAN_RPE_KODE,
								'pPekerjaanSutri' => $db_registrasi->REF_PEKERJAAN_RPK_KODE_SUTRI,
								'pPendidikanSutri' => $db_registrasi->REF_PENDIDIKAN_RPE_KODE_SUTRI,
								'pPekerjaanAyah' => $db_registrasi->REF_PEKERJAAN_RPK_KODE_AYAH,
								'pPendidikanAyah' => $db_registrasi->REF_PENDIDIKAN_RPE_KODE_AYAH,
								'pPekerjaanIbu' => $db_registrasi->REF_PEKERJAAN_RPK_KODE_IBU,
								'pPendidikanIbu' => $db_registrasi->REF_PENDIDIKAN_RPE_KODE_IBU,
								'pEmail' => '',
								'pKodeBayi' => '',
								'pNoMrIbu' => $db_registrasi->MPAS_NORM_IBU,
								'pUmurPerkiraan' => 0,
								'pIsManual' => 0,
								'retval' => ''
							),
							'kunjungan' => array(
								'pType' => 'create',
								'pTKPAS_ID' => '',
								'pNoMr' => $db_registrasi->MPAS_NORM,
								'pNoReg' => $db_rujukan->KODE_UNIT_TUJUAN,
								'pTglReg' => $post['input_tgl_reg_ambil_arp'],
								'pNoUrutInst' => '',
								'pRujukStatus' => 1,
								'pUserUpdate' => $this->session->userdata('userid'),
								'pJenisPly' => substr($db_rujukan->KODE_UNIT_TUJUAN, 0, 2),
								'pProsMasuk' => RPM_KODE_MELALUI_IRJ,
								'pCaraMasuk' => RCM_KODE_KEPENTINGAN_MEDIS,
								'pPpkrs' => '',
								'pInstalasi' => $db_rujukan->KODE_UNIT_TUJUAN,
								'pTglRujuk' => $tgl_registrasi_perujuk[0],
								'pSmfPerujuk' => $db_rujukan->KODE_SMF_ASAL,
								'pNoRegAsal' => $db_rujukan->NOREG,
								'pNoSurat' => '',
								'pNoSuratInternal' => '',
								'pIpAddress' => $_SERVER['REMOTE_ADDR'],
								'pIsDatang' => 0,
								'pIsBatal' => 0,
								'pIsMelahirkan' => '',
								'pInstPerujuk' => $db_rujukan->KODE_UNIT_ASAL,
								'pPenyebPenykt' => '',
								'pIcd10Kode' => '',
								'pMapPemeriksa' => $post['slct_pemeriksaan_ambil_rp'],
								'pKelas' => $db_rujukan->KODE_KELAS_ASAL,
								'pPicIrnaId' => '',
								'pDokterKode' => isset($post['input_pemeriksa_ambil_arp']) ? $post['input_pemeriksa_ambil_arp'] : '',
								'pSmfKode' => $db_rujukan->KODE_SMF_TUJUAN,
								'pNamaDokter' => isset($post['input_nama_pemeriksa_ambil_arp']) ? $post['input_nama_pemeriksa_ambil_arp'] : '',
								'pDokterKodeIntPerujuk' => $db_rujukan->KODE_PEGAWAI_ASAL,
								'pIcd10Perujuk' => '',
								'TKPAS_CATATAN' => $post['txt_catatan_ambil_arp'],
								'pNamaPpk' => '',
								'pKodeReservasi' => '',
								'pStatusProOpname' => 0,
								'pIsFastTrack' => 0,
								'pIsAnjungan' => 0,
								'pKodeReservasiBatal' => 0,
								'pPrivileges' => $db_rujukan->IS_PRIVILEGES,
								'pSesi' => isset($post['sesi']) ? $post['sesi'] : '1',
								'pDivisi' => !empty($post['divisi']) ? $post['divisi'] : '',
								'retval' => ''
							),
							'pembayaran' => array(),
							'diagnosaMasuk' => array(
								'keteranganDiagnosa' => '',
								'diagnosaICD10' => '',
								'userUpdate' => $this->session->userdata('userid')
							),
							'server' => $_SERVER['SERVER_ADDR'],
						);
						$registrasi['extra'] = array(
		                    'pNoTriaseIGD' => !empty($_POST['nomor_triase']) ? strtoupper($_POST['nomor_triase']) : '',
		                );
						if(substr($db_rujukan->KODE_UNIT_TUJUAN, 0, 2) == JNS_PLY_DARURAT){
							$registrasi['pic'] = array(
								'pType' => 'create',
								'pTPIR_ID' => '',
								'pNoRegLengkap' => $db_rujukan->KODE_UNIT_TUJUAN,
								'pNoMr' => $db_registrasi->MPAS_NORM,
								'pAlamat' => $post['text_alamat_pj_arp'],
								'pRt' => $post['input_rt_pj_arp'],
								'pRw' => $post['input_rw_pj_arp'],
								'pTelp' => $post['input_telp_pj_arp'],
								'pUserUpdate' => $this->session->userdata('userid'),
								'pKunjId' => '',
								'pHubKelKode' => $post['slct_hub_keluarga_pj_arp'],
								'pPropKode' => $post['slct_propinsi_pj_arp'],
								'pKotaKab' => $post['slct_kabupaten_pj_arp'],
								'pKec' => $post['slct_kecamatan_pj_arp'],
								'pKel' => $post['slct_kelurahan_pj_arp'],
								'pNama' => $post['input_nama_pj_arp'],
								'pCatatan' => $post['input_catatan_pj_arp'],
								'pTglLahir' => !empty($post['tglLahirPIC']) ? strtoupper($post['tglLahirPIC']) : '',
								'pNIK' => !empty($post['NIKPIC']) ? strtoupper($post['NIKPIC']) : '-',
								'pNoKartuBPJS' => !empty($post['BPJSPIC']) ? strtoupper($post['BPJSPIC']) : '',
								'pGender' => !empty($post['genderPIC']) ? strtoupper($post['genderPIC']) : '',
								'pPekerjaan' => !empty($post['pekerjaanPIC']) ? strtoupper($post['pekerjaanPIC']) : '',
								'pAgama' => !empty($post['agamaPIC']) ? strtoupper($post['agamaPIC']) : '',
								'pIdKeluarga' => !empty($post['idKeluarga']) ? strtoupper($post['idKeluarga']) : '',
							);
						}
						foreach ($db_pembayaran->result() as $value) {
							if ($value->TCBYR_NO_URUT == 1) {
								$kode_cara_bayar = explode('.', $value->REF_CR_BYR_RCB_KODE);
								$db_standar_tarif = $this->pelayanan_irj_model->loadMapStandarTarif(array('kode_unit' => $db_rujukan->KODE_UNIT_TUJUAN, 'kode_cara_bayar' => $kode_cara_bayar[0]));
								if ($db_standar_tarif) {
									$db_standar_tarif = $db_standar_tarif->row();
									$registrasi['kunjungan']['pKelas'] = $db_standar_tarif->KODE_KELAS;
								} else {
									$response['msg'] = 'Mapping standar tarif belum disetting, silahkan hubungi Administrator IT.';
								}
							}
							$registrasi['pembayaran'][] = array(
								'pType' => 'create',
								'pTCBYR_ID' => '',
								'pNoRegLengkap' => '',
								'pNoMr' => $db_registrasi->MPAS_NORM,
								'pKunjId' => '',
								'pTglAwal' => '',
								'pTglAkhir' => '',
								'pJnsBayar' => $value->TCBYR_JNS_BAYAR,
								'pSjp' => $value->TCBYR_NOSJP,
								'pPeserta' => $value->TCBYR_NOPST,
								'pMaxJam' => $value->TCBYR_MAKS_JAM,
								'pUserUpdate' => $this->session->userdata('userid'),
								'pCaraBayar' => $value->REF_CR_BYR_RCB_KODE,
								'pNoPgw' => $value->MST_PEG_MPG_KODE,
								'pHubPsrt' => $value->REF_HUB_PESERTA_RHPST_KODE,
								'pGolPsrt' => $value->REF_GOL_PESERTA_RGP_KODE,
								'pKelas' => $value->REF_KELAS_RKLS_KODE,
								'pJnsPgw' => $value->REF_JNS_PEG_RJPG_KODE,
								'pJnsJabFung' => $value->REF_JNS_JAB_FUNG_RJJABF_KODE,
								'pJnsJabStr' => $value->REF_JNS_JAB_STR_RJJABS_KODE,
								'pGolPgw' => $value->REF_GOL_PEG_RGPG_KODE,
								'pNamaPeg' => $value->TCBYR_NAMA_PEG,
								'pNoUrut' => $value->TCBYR_NO_URUT,
								'pTglJaminan' => $value->TGL_JAMINAN,
								'pGenderPst' => $value->TCBYR_GENDERPST,
								'pNamaPst' => $value->TCBYR_NAMAPST,
								'pTglLahir' => $value->TGL_LAHIR_PST,
								'pCatatan' => $value->TCBYR_CATATAN,
								'pJenisPesertaBPJS' => $value->TCBYR_NAMA_JNS_PESERTA,
								'pFaskes' => $value->TCBYR_NAMA_PPK_I,
								'pKodeFaskes' => $value->TCBYR_KODE_PPK_I
							);
						}
						$xml = $this->reg_rawat_jalan_model->arrayToXML($registrasi);
						$save = $this->reg_rawat_jalan_model->execProcedureXml('PACK_REGISTRASI_XML.P_SIMPAN', $xml, array('norm', 'noreg', 'no_urut_instalasi', 'kode_kunjungan', 'is_baru', 'sukses'));
						$this->log_activity('REG. RUJUKAN POLI', '', $this->session->userdata('username'), 'insert registrasi rujukan antar poli', 'registrasi', $_SERVER['REMOTE_ADDR'], $save['sukses']);
						if ($save['sukses']) {
							$db_rujukan->TGL_RUJUKAN = $registrasi['kunjungan']['pTglReg'];
							$db_rujukan->NOREG_TUJUAN = $save['noreg'];	
							$db_rujukan->JENIS_RUJUKAN = $post['rad_jenis_rujukan_ubah_arp'];
							$db_rujukan->KODE_KUNJUNGAN_TUJUAN = $save['kode_kunjungan'];
							$db_rujukan->KONDISI_KLINIS = ($db_rujukan->JENIS_RUJUKAN == '1') ? '':$db_rujukan->KONDISI_KLINIS;

							if($is_update){
								$dbsave = $this->pelayanan_irj_model->ubahKunjunganRujukanAntarPoli($db_rujukan);
							}else{
								$dbsave = $this->pelayanan_irj_model->simpanKunjunganRujukanAntarPoli($db_rujukan);
							}
							if($dbsave){
								$response['msg'] = 'Data berhasil disimpan.';
								$response['sukses'] = TRUE;
								$response['data']['norm'] = $save['norm'];
								$response['data']['is_grouping'] = $save['norm'];
								$response['data']['kode_kunjungan'] = $save['kode_kunjungan'];
								$printer = $this->reg_rawat_jalan_model->getExcludePoli('3', substr($db_rujukan->KODE_UNIT_TUJUAN, 0, 2));
								if ($printer !== 0) {
									$cetak = $this->reg_ugd_model->pTransCetakDok(array(
										':pTCDOK_RCDOK_KODE' => '3',
										':pTCDOK_TKPAS_ID' => $db_rujukan->KODE_KUNJUNGAN_TUJUAN,
										':pTCDOK_NOREG' => $db_rujukan->NOREG_TUJUAN,
										':pTCDOK_MR' => $db_registrasi->MPAS_NORM,
										':pTCDOK_CETAK_KE' => '1',
										':pTCDOK_USERUPDATE' => $this->session->userdata('userid'),
										':pTCDOK_NORESEP' => '',
										':pTCDOK_NOFAKTUR' => '',
										':pTCDOK_IS_SUKSES' => '0',
										':pTCDOK_IP_COMP_PEMINTA' => $_SERVER['REMOTE_ADDR'],
										':pTCDOK_ISI_CETAK' => $db_registrasi->MPAS_NORM . '#' . strtoupper($db_registrasi->MPAS_NAMA) . '#' . $save['noreg'] . '#' . $post['input_tgl_reg_ambil_arp'] . '#' . $db_rujukan->NAMA_UNIT_ASAL . '#' . $db_rujukan->NAMA_UNIT_TUJUAN . '#' . $tgl_registrasi_perujuk[0] . '#' . $db_cara_masuk->NAMA . '#0',
										':pREF_PRINTER_RPRINT_KODE' => $printer['printer'],
										':retval' => ''
									));
								}
							}else{
								$response['msg'] = 'Data gagal disimpan.';
							}
						}else{
							$response['msg'] = 'Data gagal disimpan.';	
							$response['data'] = $save;	
						}
					}else{
						$db_validasi = $db_validasi->row();
						$db_rujukan->TGL_RUJUKAN = $db_validasi->TGL_REG;
						$db_rujukan->NOREG_TUJUAN =$db_validasi->NOREG;
						$db_rujukan->JENIS_RUJUKAN = $post['rad_jenis_rujukan_ubah_arp'];
						$db_rujukan->KODE_KUNJUNGAN_TUJUAN = $db_validasi->KODE_KUNJUNGAN;
						$db_rujukan->KONDISI_KLINIS = ($db_rujukan->JENIS_RUJUKAN == '1') ? '':$db_rujukan->KONDISI_KLINIS;

						if($is_update){
							$dbsave = $this->pelayanan_irj_model->ubahKunjunganRujukanAntarPoli($db_rujukan);
						}else{
							$dbsave = $this->pelayanan_irj_model->simpanKunjunganRujukanAntarPoli($db_rujukan);
						}
						if($dbsave){
							$response['sukses'] = TRUE;
							$response['msg'] = 'Data berhasil disimpan.';
						}else{
							$response['msg'] = 'Data gagal disimpan.';
						}
					}
				}
			}
		}

		echo json_encode($response);
	}

	public function ubah_rujukan_antar_poli(){
		$response = array(
			'sukses' => FALSE,
			'msg' => ''
		);

		$post = $this->input->post();
		if(empty($post['input_kode_trans_ubah_arp'])){
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		}else{
			$db = $this->pelayanan_irj_model->ubahRujukanAntarPoli($post);
			if($db){
				$response['msg'] = 'Data berhasil disimpan/diubah';
				$response['sukses'] = TRUE;
			}else{
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function save_status_finger() {
		$response = array(
			'status' => FALSE,
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['kode_kunjungan'])) {
			$response['msg'] = 'Data tidak valid.';
		} else {
			$db = $this->pelayanan_irj_model->save_status_finger($post);
			if ($db) {
				$response['status'] = TRUE;
			} else {
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}
		echo json_encode($response);
	}

	public function validate_wo_rujukan() {
		$response = array(
			'status' => FALSE,
			'msg' => '',
		);
		$post = $this->input->post();
		$tgl_wo = explode(' ', $post['TGL_WO']);
		if (!$this->pelayanan_irna_model->checkValidationWoRujukan($post['NOREG'], $post['KODE_UNIT_INSTALASI_TUJUAN'], $tgl_wo[0])) {
			$response['msg'] = 'Pasien yang Anda pilih sudah memiliki WO Rujukan IRNA dengan tujuan poli yang sama.';
		} else {
			$response['status'] = TRUE;
		}
		echo json_encode($response);
	}

	public function get_rencana_tindakan() {
		$response = array(
			'data' => array(),
			'msg' => ''
		);
		$post = $this->input->post();
		if (empty($post['norm'])) {
			$response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
		} else {
			$data = $this->pelayanan_irj_model->getRencanaTindakan($post);
			if ($data) {
				$response['data'] = $data->result_array();
			} else {
				$response['msg'] = 'Data tidak ditemukan.';
			}
		}
		echo json_encode($response);
	}
}
