<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_kepegawaian_rss extends MY_Controller {

    public function __construct() {
        parent::__construct();
        // $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_kepegawaian_rss_model', 'sdm/laporan_info_masa_berlaku_spk_spkk_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
		$this->arrbulan = array('01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember');
		$this->arrjenis = array('1'=>'Jenis Golongan','2'=>'Jenis Esellon','3'=>'Jenis Map Jabatan','4'=>'Jenis Map Pendidikan','5'=>'Jenis Map JK','6'=>'Usia');

    }
    public function index()
    {
        $data = array();
		$data['arrbulan'] = $this->arrbulan;
		$data['current_bulan'] = date('m');
		$data['arrjenis'] = $this->arrjenis;
		$this->render('view_laporan_kepegawaian_rss', $data, $this->menu, FALSE);
    }


    //data 
    public function loadtabel_golongan(){
		$inputs = $this->input->post();
        $response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Tidak ditemukan data untuk ditampilkan.'
		);

		$data = $this->laporan_kepegawaian_rss_model->dbGetData_golongan($inputs);
		if ($data->num_rows() > 0) {
            $data_tb = $data->result_array();
			$response['status'] = TRUE;
			$response['data'] = $data_tb;
			$response['msg'] = "";
		}

		echo json_encode($response);
    }

	public function loadtabel_jk(){
		$inputs = $this->input->post();
        $response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Tidak ditemukan data untuk ditampilkan.'
		);
		$data = $this->laporan_kepegawaian_rss_model->dbGetData_jk($inputs);
		if ($data->num_rows() > 0) {
            $data_tb = $data->result_array();
			$response['status'] = TRUE;
			$response['data'] = $data_tb;
			$response['msg'] = "";
		}
		echo json_encode($response);
    }

	public function loadtabel_pendidikan(){
		$inputs = $this->input->post();
        $response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Tidak ditemukan data untuk ditampilkan.'
		);
		$data = $this->laporan_kepegawaian_rss_model->dbGetData_pendidikan($inputs);
		if ($data->num_rows() > 0) {
            $data_tb = $data->result_array();
			$response['status'] = TRUE;
			$response['data'] = $data_tb;
			$response['msg'] = "";
		}

		echo json_encode($response);
    }

	public function loadtabel_umur(){
		$inputs = $this->input->post();
        $response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Tidak ditemukan data untuk ditampilkan.'
		);
		$data = $this->laporan_kepegawaian_rss_model->dbGetData_umur($inputs);
		if ($data->num_rows() > 0) {
            $data_tb = $data->result_array();
			$response['status'] = TRUE;
			$response['data'] = $data_tb;
			$response['msg'] = "";
		}
		echo json_encode($response);
    }

	public function loadtabel_jabatan(){
		$inputs = $this->input->post();
        $response = array(
			'status' => FALSE,
			'data' => array(),
			'msg' => 'Tidak ditemukan data untuk ditampilkan.'
		);
		$data_jabatab = $this->fload_jabatan($inputs);
		// $kd_unit = array("01", "03", "04", "417", "414");
		$kd_unit = $this->fjabatan_list();

		// var_dump($kd_unit_medis);die();
		$data = array();

		$bold_1 = array(
			'NO_URUT' => '<b>1</b>',
			'LABEL_NAMA' => '<b>DIREKSI dan PIMPINAN</b>'
		);
		$data[] = $this->fjabatan_bold($bold_1);
		if(!empty($kd_unit['kd_unit_direktur'])){
			foreach ($kd_unit['kd_unit_direktur'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}
		
		$bold_2 = array(
			'NO_URUT' => '<b>2</b>',
			'LABEL_NAMA' => '<b>TENAGA MEDIS</b>'
		);
		$data[] = $this->fjabatan_bold($bold_2);
		if(!empty($kd_unit['kd_unit_medis'])){
			foreach ($kd_unit['kd_unit_medis'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_3 = array(
			'NO_URUT' => '<b>3</b>',
			'LABEL_NAMA' => '<b>TENAGA KEPERAWATAN</b>'
		);
		$data[] = $this->fjabatan_bold($bold_3);
		if(!empty($kd_unit['kd_unit_perawat'])){
			foreach ($kd_unit['kd_unit_perawat'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_4 = array(
			'NO_URUT' => '<b>4</b>',
			'LABEL_NAMA' => '<b>TENAGA KEFARMASIAN</b>'
		);
		$data[] = $this->fjabatan_bold($bold_4);
		if(!empty($kd_unit['kd_unit_farmasi'])){
			foreach ($kd_unit['kd_unit_farmasi'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_5 = array(
			'NO_URUT' => '<b>5</b>',
			'LABEL_NAMA' => '<b>TENAGA KESEHATAN MASYARAKAT</b>'
		);
		$data[] = $this->fjabatan_bold($bold_5);
		if(!empty($kd_unit['kd_unit_kesehatan'])){
			foreach ($kd_unit['kd_unit_kesehatan'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_6 = array(
			'NO_URUT' => '<b>5</b>',
			'LABEL_NAMA' => '<b>TENAGA GIZI</b>'
		);
		$data[] = $this->fjabatan_bold($bold_6);
		if(!empty($kd_unit['kd_unit_gizi'])){
			foreach ($kd_unit['kd_unit_gizi'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_7 = array(
			'NO_URUT' => '<b>7</b>',
            'LABEL_NAMA' => '<b>TENAGA KETERAPIAN FISIK</b>'
		);
		$data[] = $this->fjabatan_bold($bold_7);
		$bold_8 = array(
			'NO_URUT' => '<b>8</b>',
            'LABEL_NAMA' => '<b>TENAGA KETEKNISAN MEDIS</b>'
		);
		$data[] = $this->fjabatan_bold($bold_8);

		$bold_9 = array(
			'NO_URUT' => '<b>9</b>',
            'LABEL_NAMA' => '<b>TENAGA NON KESEHATAN</b>'
		);
		$data[] = $this->fjabatan_bold($bold_9);
		if(!empty($kd_unit['kd_unit_nonmedis'])){
			foreach ($kd_unit['kd_unit_nonmedis'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		if (count($data) > 0) {
			$response['status'] = TRUE;
			$response['data'] = $data;
			$response['msg'] = "";
		}
		echo json_encode($response);
    }

	function fjabatan_list(){
		$kd_unit_direktur = [
			[
				'kode' => '01',
				'label' => '1.1'
			],
			[
				'kode' => '03',
				'label' => '1.2'
			],
			[
				'kode' => '04',
				'label' => '1.3'
			],
			[
				'kode' => '417',
				'label' => '1.4'
			],
			[
				'kode' => '414',
				'label' => '1.5'
			],
		];
		$kd_unit_medis = [
			//UMUM
			[
				'smf' => '24',
				'smf_sub' => '053',
				'label' => '2.1|',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '01',
				'add_query' => '',
			],
			//Dokter Gigi
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '2.2',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '03',
				'add_query' => '',
			],
			//Bedah
			[
				'smf' => '4',
				'smf_sub' => '',
				'label' => '2.3',
				'parent' => 'true',
				'kd_spesialisasi' => '02',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '4',
				'smf_sub' => '',
				'label' => '2.3|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//PD
			[
				'smf' => '2',
				'smf_sub' => '',
				'label' => '2.4',
				'parent' => 'true',
				'kd_spesialisasi' => '01',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '2',
				'smf_sub' => '',
				'label' => '2.4|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//GERIARTRI
			[
				'smf' => '21',
				'smf_sub' => '',
				'label' => '2.5',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '02',
				'add_query' => '',
			],
			//KES ANAK
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '2.6',
				'parent' => 'true',
				'kd_spesialisasi' => '12',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '2.6|',
				'parent' => 'false',
				'kd_spesialisasi' => '12',
				'jenis' => '23',
				'add_query' => '',
			],
			//OBSGYN
			[
				'smf' => '3',
				'smf_sub' => '',
				'label' => '2.7',
				'parent' => 'true',
				'kd_spesialisasi' => '11',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '3',
				'smf_sub' => '',
				'label' => '2.7|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//RADIOLOGI
			[
				'smf' => '9',
				'smf_sub' => '',
				'label' => '2.8',
				'parent' => 'true',
				'kd_spesialisasi' => '27',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '9',
				'smf_sub' => '',
				'label' => '2.8|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//anestesi
			[
				'smf' => '12',
				'smf_sub' => '',
				'label' => '2.9',
				'parent' => 'true',
				'kd_spesialisasi' => '23',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '12',
				'smf_sub' => '',
				'label' => '2.9|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//pk
			[
				'smf' => '11',
				'smf_sub' => '',
				'label' => '2.10',
				'parent' => 'true',
				'kd_spesialisasi' => '16',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '11',
				'smf_sub' => '',
				'label' => '2.10|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//jiwa
			[
				'smf' => '8',
				'smf_sub' => '',
				'label' => '2.11',
				'parent' => 'true',
				'kd_spesialisasi' => '15',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '8',
				'smf_sub' => '',
				'label' => '2.11|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//mata
			[
				'smf' => '18',
				'smf_sub' => '',
				'label' => '2.12',
				'parent' => 'true',
				'kd_spesialisasi' => '05',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '18',
				'smf_sub' => '',
				'label' => '2.12|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//THT
			[
				'smf' => '19',
				'smf_sub' => '',
				'label' => '2.13',
				'parent' => 'true',
				'kd_spesialisasi' => '08',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '19',
				'smf_sub' => '',
				'label' => '2.13|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//KK
			[
				'smf' => '23',
				'smf_sub' => '',
				'label' => '2.14',
				'parent' => 'true',
				'kd_spesialisasi' => '07',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '23',
				'smf_sub' => '',
				'label' => '2.14',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//Jantung
			[
				'smf' => '13',
				'smf_sub' => '',
				'label' => '2.15',
				'parent' => 'true',
				'kd_spesialisasi' => '14',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '13',
				'smf_sub' => '',
				'label' => '2.15|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//Paru
			[
				'smf' => '25',
				'smf_sub' => '',
				'label' => '2.16',
				'parent' => 'true',
				'kd_spesialisasi' => '13',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '25',
				'smf_sub' => '',
				'label' => '2.16',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//saraf
			[
				'smf' => '22',
				'smf_sub' => '',
				'label' => '2.17',
				'parent' => 'true',
				'kd_spesialisasi' => '06',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '22',
				'smf_sub' => '',
				'label' => '2.17|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//bedah saraf
			[
				'smf' => '5',
				'smf_sub' => '',
				'label' => '2.18',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '5',
				'smf_sub' => '',
				'label' => '2.18|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//orthopedi
			[
				'smf' => '6',
				'smf_sub' => '',
				'label' => '2.19',
				'parent' => 'true',
				'kd_spesialisasi' => '04',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '6',
				'smf_sub' => '',
				'label' => '2.19|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//urologi
			[
				'smf' => '7',
				'smf_sub' => '',
				'label' => '2.20',
				'parent' => 'true',
				'kd_spesialisasi' => '17',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '7',
				'smf_sub' => '',
				'label' => '2.20|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//pa
			[
				'smf' => '26',
				'smf_sub' => '',
				'label' => '2.20|',
				'parent' => 'true',
				'kd_spesialisasi' => '10',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '26',
				'smf_sub' => '',
				'label' => '2.20|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//forensik
			[
				'smf' => '15',
				'smf_sub' => '',
				'label' => '2.21',
				'parent' => 'true',
				'kd_spesialisasi' => '24',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '15',
				'smf_sub' => '',
				'label' => '2.21|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//rehab medik
			[
				'smf' => '20',
				'smf_sub' => '',
				'label' => '2.22',
				'parent' => 'true',
				'kd_spesialisasi' => '28',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '20',
				'smf_sub' => '',
				'label' => '2.22|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//gulit
			[
				'smf' => '16',
				'smf_sub' => '',
				'label' => '2.23',
				'parent' => 'true',
				'kd_spesialisasi' => '09',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '16',
				'smf_sub' => '',
				'label' => '2.23|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//bedah mulut
			[
				'smf' => '17',
				'smf_sub' => '',
				'label' => '2.24',
				'parent' => 'true',
				'kd_spesialisasi' => '10',
				'jenis' => '02',
				'add_query' => '',
			],
			[
				'smf' => '17',
				'smf_sub' => '',
				'label' => '2.24|',
				'parent' => 'false',
				'kd_spesialisasi' => '',
				'jenis' => '23',
				'add_query' => '',
			],
			//andrologi
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '2.25',
				'parent' => 'true',
				'kd_spesialisasi' => '30',
				'jenis' => '02',
				'add_query' => '',
			],
			//gizi klinik
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '2.26',
				'parent' => 'true',
				'kd_spesialisasi' => '29',
				'jenis' => '02',
				'add_query' => '',
			],
		];

		$kd_unit_perawat = [
			// ======================
			//Perawat
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '3|',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '',
				// 'jenis' => '31',
				'add_query' => "AND RJKTK_TIPE = '3'",
			],
		];
		$kd_unit_farmasi = [
			// ======================
			//Apoteker
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '4.1',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '05',
				'add_query' => '',
			],
			// Asisten Apoteker
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '4.2',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '08',
				'add_query' => '',
			],
		];
		$kd_unit_kesehatan = [
			// ======================
			// 17 kesehatan lain
			//Penyuluhan kesehatan
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '5|',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '114',
				'add_query' => ''
			],
			//sanitarian
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '5.6',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '13',
				'add_query' => '',
			],
		];
		$kd_unit_gizi = [
			// ======================
			//Nutrisionis
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '6.1',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '09',
				'add_query' => '',
			],
		];

		$kd_unit_nonmedis = [
			// ======================
			//Non Medis
			[
				'smf' => '',
				'smf_sub' => '',
				'label' => '9|',
				'parent' => 'true',
				'kd_spesialisasi' => '',
				'jenis' => '',
				'add_query' => "AND RJKTK_TIPE = '2'",
			],
		];

		$data =  array(
			'kd_unit_direktur'=>$kd_unit_direktur,
			'kd_unit_medis'=>$kd_unit_medis,
			'kd_unit_perawat'=>$kd_unit_perawat,
			'kd_unit_farmasi'=>$kd_unit_farmasi,
			'kd_unit_kesehatan'=>$kd_unit_kesehatan,
			'kd_unit_gizi'=>$kd_unit_gizi,
			'kd_unit_nonmedis'=>$kd_unit_nonmedis,
		);

		return $data;
	}

	function fjabatan_nourut($inputs, $x){
		$ar_data = explode("|",$inputs);
		$inputs = str_replace("|","",$inputs);
		if(count($ar_data) > 1){
			$inputs = $inputs.".".($x+1);
		}
		return $inputs;
	}

	function fjabatan_bold($inputs){
		$bold = array(
			'NO_URUT' => $inputs['NO_URUT'],
            'LABEL_NAMA' => $inputs['LABEL_NAMA'],
            'PNS' => '0',
            'PPPK' => '0',
            'FKUGM' => '0',
            'FKG' => '0',
            'BKO' => '0',
            'BLUT' => '0',
            'BLUTT' => '0',
            'DMITRA' => '0',
            'PKWT' => '0',
            'OS' => '0',
            'SUM_TOTAL' => '0',
			'PARENT' => TRUE
		);
		return $bold;
	}

	function fload_jabatan($input) {
		return $input["bulan"];
	}


    function downloadExcel() {
		// $inputs = $this->input->post();
		// $inputs = $this->input->get();
		$inputs = array(
			'bulan'=>$this->input->get('inputBulan'),
			'tahun'=>$this->input->get('inputTahun'),
			'jenis'=>$this->input->get('inputJenis'),
		);
    
		$data ='';
		$nmaLaporan='';

		$this->load->library('excel');
		$filename = "Laporan_Kepegawaian_RSS".$inputs['TGL'].".xls";

		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$centerAlign = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$headerStyle = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		//0
		$this->excel_golongan($inputs, 0);
		//1
		$this->excel_jk($inputs, 1);
		//2
		// $this->excel_eselon($inputs);

		$this->excel_umur($inputs, 2);
		$this->excel_pendidikan($inputs, 3);

		$this->excel_jabatan($inputs, 4);


		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
	}

    function excel_golongan($inputs, $page){
        $data = $this->laporan_kepegawaian_rss_model->dbGetData_golongan($inputs);

        $styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$centerAlign = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$headerStyle = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$this->excel->setActiveSheetIndex($page)->setTitle("Golongan");
		$this->excel->getActiveSheet()
				->getStyle('A4:J4')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet()
				->getStyle('A4:J4')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);   //NO
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);  //NIP
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);  //NAMA
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);  //PROFESI
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);  //KSM
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);  //TGL. AWAL
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);  //TGL. AKHIR
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);  //STATUS  AKTIF DATA
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);  //STATUS
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);  //SISA MASA<BR>AKTIF (HARI)


		$this->excel->setActiveSheetIndex($page)->mergeCells('A1:J1'); // mergeCell
		$this->excel->setActiveSheetIndex($page)->mergeCells('A2:J2'); // mergeCell
		$this->excel->setActiveSheetIndex($page)->mergeCells('A3:J3'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:J4')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN KEPEGAWAIAN RSS GOLONGAN PEGAWAI');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', 'Data '.$this->arrjenis[$inputs['bulan']].' '.$inputs['tahun']);
		$this->excel->getActiveSheet()->setCellValueExplicit('A4', 'Golongan  Pegawai');
		$this->excel->getActiveSheet()->setCellValueExplicit('B4', 'PNS');
		$this->excel->getActiveSheet()->setCellValueExplicit('C4', 'PPPK');
		$this->excel->getActiveSheet()->setCellValueExplicit('D4', 'BKO');
		$this->excel->getActiveSheet()->setCellValueExplicit('E4', 'Non PNS Tetap');
		$this->excel->getActiveSheet()->setCellValueExplicit('F4', 'Non PNS Kontrak', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('G4', 'Dokter Mitra');
		$this->excel->getActiveSheet()->setCellValueExplicit('H4', 'PKWT');
		$this->excel->getActiveSheet()->setCellValueExplicit('I4', 'OS');
		$this->excel->getActiveSheet()->setCellValueExplicit('J4', 'Grand Total');
		$this->excel->getActiveSheet()->getStyle('A4:J4')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A4:J4')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A4:J4')->applyFromArray($headerStyle);
		$this->excel->getActiveSheet()->getStyle('A1:J3')->applyFromArray($headerStyle);

		$row = 4;
      
		if ($data->num_rows()) {
			$key = 0;
			$no=0;
            $t_pns= 0; $t_pppk= 0; $t_bko= 0; $t_blut= 0; $t_blutt= 0; $t_dmitra= 0; $t_pkwt= 0; $t_os= 0; $t_total = 0;
			foreach ($data->result_array() as $val){
				// $this->excel->getActiveSheet()->getStyle('B' . $row)->getNumberFormat()->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_TEXT );
				// $this->excel->getActiveSheet()->getStyle('B' . $row)->getAlignment()->setWrapText(true);
				
				$row++;
				$no++;
				$rowBorder = $row + 1;
                $t_pns += $val['PNS']; 
                $t_pppk+= $val['PPPK']; 
                $t_bko+= $val['BKO']; 
                $t_blut+= $val['BLUT']; 
                $t_blutt+= $val['BLUTT']; 
                $t_dmitra+= $val['DMITRA']; 
                $t_pkwt+= $val['PKWT']; 
                $t_os+= $val['OS']; 
                $t_total += $val['SUM_TOTAL']; 
				// $nip= str_pad($val['nip'], 20, ' ', STR_PAD_BOTH);
				 
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $val['RGPG_PARENT']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['PNS'].' ');
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['PPPK']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['BKO']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['BLUT']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['BLUTT']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['DMITRA']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['PKWT']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['OS']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, $val['SUM_TOTAL'],PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':J' . $row)->applyFromArray($styleArray);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':J' . $row)->applyFromArray($centerAlign);

				$key++;
			}
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $rowBorder, 'Grand Total');
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $rowBorder, $t_pns);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $rowBorder, $t_pppk);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $rowBorder, $t_bko);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $rowBorder, $t_blut);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $rowBorder, $t_blutt);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $rowBorder, $t_dmitra);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $rowBorder, $t_pkwt);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $rowBorder, $t_os);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $rowBorder, $t_total);
            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':J' . $rowBorder)->applyFromArray($headerStyle);
            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':J' . $rowBorder)->applyFromArray($styleArray);
            
			$addOnRow1 = $rowBorder + 2;
			$addOnRow2 = $rowBorder + 3;
			// // $this->excel->setActiveSheetIndex(0)->mergeCells('A' . $rowBorder . ':I' . $rowBorder); // mergeCell 
			// // $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':I' . $rowBorder)->applyFromArray($styleArray);
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':J' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':J' . $rowBorder)->applyFromArray($centerAlign);
		}
    }

    function excel_jk($inputs, $page){
        $data = $this->laporan_kepegawaian_rss_model->dbGetData_jk($inputs);

        $styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$centerAlign = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$headerStyle = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$objWorkSheet = $this->excel->createSheet();
		$this->excel->setActiveSheetIndex($page)->setTitle("MAP JK");
		$this->excel->getActiveSheet($page)
				->getStyle('A4:L4')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet($page)
				->getStyle('A4:L4')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20); 
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);


		$this->excel->setActiveSheetIndex($page)->mergeCells('A1:L1'); // mergeCell
		$this->excel->setActiveSheetIndex($page)->mergeCells('A2:L2'); // mergeCell
		$this->excel->setActiveSheetIndex($page)->mergeCells('A3:L3'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:L4')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN KEPEGAWAIAN RSS JENIS KELAMIN PEGAWAI');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', 'Data '.$this->arrjenis[$inputs['bulan']].' '.$inputs['tahun']);

		$this->excel->setActiveSheetIndex($page)->mergeCells('A4:A5');
		$this->excel->setActiveSheetIndex($page)->mergeCells('B4:B5');
		$this->excel->setActiveSheetIndex($page)->mergeCells('C4:C5');
		$this->excel->setActiveSheetIndex($page)->mergeCells('D4:E4');
		$this->excel->setActiveSheetIndex($page)->mergeCells('H4:L4');

		$this->excel->getActiveSheet()->setCellValueExplicit('D4', 'KEMENKES');
		$this->excel->getActiveSheet()->setCellValueExplicit('H4', 'NON PNS');

		$this->excel->getActiveSheet()->setCellValueExplicit('A4', 'No');
		$this->excel->getActiveSheet()->setCellValueExplicit('B4', 'Keterangan');
		$this->excel->getActiveSheet()->setCellValueExplicit('C4', 'Jumlah');
		$this->excel->getActiveSheet()->setCellValueExplicit('D5', 'PNS');
		$this->excel->getActiveSheet()->setCellValueExplicit('E5', 'PPPK');
		$this->excel->getActiveSheet()->setCellValueExplicit('F5', 'FK UGM', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('G5', 'FKG');
		$this->excel->getActiveSheet()->setCellValueExplicit('H5', 'TETAP');
		$this->excel->getActiveSheet()->setCellValueExplicit('I5', 'KONTRAK');
		$this->excel->getActiveSheet()->setCellValueExplicit('J5', 'MITRA');
		$this->excel->getActiveSheet()->setCellValueExplicit('K5', 'PKWT');
		$this->excel->getActiveSheet()->setCellValueExplicit('L5', 'OS');
		$this->excel->getActiveSheet()->getStyle('A4:L4')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A4:L4')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A4:L4')->applyFromArray($headerStyle);

		$this->excel->getActiveSheet()->getStyle('A5:L5')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A5:L5')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A5:L5')->applyFromArray($headerStyle);

		$row = 5;
		if ($data->num_rows()) {
			$key = 0;
			$no=0;
			$t_1 = 0; $t_2 = 0; $t_3 = 0; $t_4 = 0; $t_5 = 0; $t_6 = 0; $t_7 = 0; $t_8 = 0; $t_9 = 0; $t_10 = 0;
			foreach ($data->result_array() as $val){
				$row++; $no++;
				$rowBorder = $row + 1;
                $t_1 += $val['SUM_TOTAL']; 
                $t_2 += $val['PNS']; 
                $t_3 += $val['PPPK']; 
                $t_4 += $val['FKUGM']; 
                $t_5 += $val['FKG']; 
                $t_6 += $val['TETAP']; 
                $t_7 += $val['KONTRAK']; 
                $t_8 += $val['DMITRA']; 
                $t_9 += $val['PKWT']; 
                $t_10 += $val['OS']; 
               
				// $nip= str_pad($val['nip'], 20, ' ', STR_PAD_BOTH);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $no);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['JK'].' ');
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['SUM_TOTAL']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['PNS']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['PPPK']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['FKUGM']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['FKG']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['TETAP']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['KONTRAK']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, $val['DMITRA'],PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row, $val['PKWT'],PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row, $val['OS'],PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':L' . $row)->applyFromArray($styleArray);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':L' . $row)->applyFromArray($centerAlign);

				$key++;
			}
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $rowBorder, '');
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $rowBorder, 'Grand Total');
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $rowBorder, $t_1);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $rowBorder, $t_2);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $rowBorder, $t_3);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $rowBorder, $t_4);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $rowBorder, $t_5);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $rowBorder, $t_6);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $rowBorder, $t_7);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $rowBorder, $t_8);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $rowBorder, $t_9);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $rowBorder, $t_10);
            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':L' . $rowBorder)->applyFromArray($headerStyle);
            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':L' . $rowBorder)->applyFromArray($styleArray);
            
			$addOnRow1 = $rowBorder + 2;
			$addOnRow2 = $rowBorder + 3;

			// $this->excel->fromArray(
			// 	array(
			// 	  array('', 2010, 2011, 2012),
			// 	  array('Q1', 12, 15, 21),
			// 	  array('Q2', 56, 73, 86),
			// 	  array('Q3', 52, 61, 69),
			// 	  array('Q4', 30, 32, 0),
			// 	)
			// );
		
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':L' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':L' . $rowBorder)->applyFromArray($centerAlign);
		}
    }

	function excel_umur($inputs,$page){
        $data = $this->laporan_kepegawaian_rss_model->dbGetData_umur($inputs);

        $styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$centerAlign = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$headerStyle = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$objWorkSheet = $this->excel->createSheet();
		$this->excel->setActiveSheetIndex($page)->setTitle("MAP USIA");
		$this->excel->getActiveSheet()
				->getStyle('A4:M4')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet($page)
				->getStyle('A4:M4')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(7); 
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25); 
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(20);

		$this->excel->setActiveSheetIndex($page)->mergeCells('A1:M1'); // mergeCell
		$this->excel->setActiveSheetIndex($page)->mergeCells('A2:M2'); // mergeCell
		$this->excel->setActiveSheetIndex($page)->mergeCells('A3:M3'); // mergeCell
		$this->excel->getActiveSheet()->getStyle('A1:M4')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN KEPEGAWAIAN RSS USIA PEGAWAI');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', 'Data '.$this->arrjenis[$inputs['bulan']].' '.$inputs['tahun']);
		$this->excel->getActiveSheet()->setCellValueExplicit('A4', 'No');
		$this->excel->getActiveSheet()->setCellValueExplicit('B4', 'Jenis Tenaga');
		$this->excel->getActiveSheet()->setCellValueExplicit('C4', '<20');
		$this->excel->getActiveSheet()->setCellValueExplicit('D4', '21-25');
		$this->excel->getActiveSheet()->setCellValueExplicit('E4', '26-30');
		$this->excel->getActiveSheet()->setCellValueExplicit('F4', '31-35', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('G4', '36-40');
		$this->excel->getActiveSheet()->setCellValueExplicit('H4', '41-45');
		$this->excel->getActiveSheet()->setCellValueExplicit('I4', '46-50');
		$this->excel->getActiveSheet()->setCellValueExplicit('J4', '51-55');
		$this->excel->getActiveSheet()->setCellValueExplicit('K4', '56-60');
		$this->excel->getActiveSheet()->setCellValueExplicit('L4', '>60');
		$this->excel->getActiveSheet()->setCellValueExplicit('M4', 'JUMLAH');
		$this->excel->getActiveSheet()->getStyle('A4:M4')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('C4:M4')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A4:M4')->applyFromArray($headerStyle);

		$this->excel->getActiveSheet()->getStyle('A5:M5')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A5:M5')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A5:M5')->applyFromArray($headerStyle);

		$row = 4;
		if ($data->num_rows()) {
			$key = 0;
			$no=0;
			$t_1 = ''; $t_2 = 0; $t_3 = 0; $t_4 = 0; $t_5 = 0; $t_6 = 0; $t_7 = 0; $t_8 = 0; $t_9 = 0; $t_10 = 0; $t_11 = 0; $t_12 = 0;
			foreach ($data->result_array() as $val){
				$row++; $no++;
				$rowBorder = $row + 1;
                $t_2 += intval($val['A']); 
                $t_3 += intval($val['B']); 
                $t_4 += intval($val['C']); 
                $t_5 += intval($val['D']); 
                $t_6 += intval($val['E']); 
                $t_7 += intval($val['F']); 
                $t_8 += intval($val['G']); 
                $t_9 += intval($val['H']); 
                $t_10 += intval($val['I']); 
                $t_11 += intval($val['J']); 
                $t_12 += intval($val['TOTAL']); 
               
				// $nip= str_pad($val['nip'], 20, ' ', STR_PAD_BOTH);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $no);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['JENIS_KETENAGAKERJAAN']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['A']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['B']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['C']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['D']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['E']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['F']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['G']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, $val['H']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row, $val['I']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row, $val['J']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $row, $val['TOTAL']);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':M' . $row)->applyFromArray($styleArray);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':M' . $row)->applyFromArray($centerAlign);
				$key++;
			}
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $rowBorder, '');
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $rowBorder, '');
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $rowBorder, $t_2);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $rowBorder, $t_3);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $rowBorder, $t_4);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $rowBorder, $t_5);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $rowBorder, $t_6);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $rowBorder, $t_7);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $rowBorder, $t_8);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $rowBorder, $t_9);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $rowBorder, $t_10);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $rowBorder, $t_11);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $rowBorder, $t_12);
            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':M' . $rowBorder)->applyFromArray($headerStyle);
            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':M' . $rowBorder)->applyFromArray($styleArray);
            
			$addOnRow1 = $rowBorder + 2;
			$addOnRow2 = $rowBorder + 3;

			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':M' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':M' . $rowBorder)->applyFromArray($centerAlign);
		}
    }

	function excel_pendidikan($inputs, $page){
        $data = $this->laporan_kepegawaian_rss_model->dbGetData_pendidikan($inputs);
        $styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$centerAlign = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$headerStyle = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$objWorkSheet = $this->excel->createSheet();
		$this->excel->setActiveSheetIndex($page)->setTitle("MAP PENDIDIKAN");
		$this->excel->getActiveSheet($page)
				->getStyle('A4:L4')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet($page)
				->getStyle('A4:L4')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(8); 
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25); 
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);


		$this->excel->setActiveSheetIndex($page)->mergeCells('A1:L1'); // mergeCell
		$this->excel->setActiveSheetIndex($page)->mergeCells('A2:L2'); // mergeCell
		$this->excel->setActiveSheetIndex($page)->mergeCells('A3:L3'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:L4')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN KEPEGAWAIAN RSS PENDIDIKAN PEGAWAI');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', 'Data '.$this->arrjenis[$inputs['bulan']].' '.$inputs['tahun']);

		$this->excel->setActiveSheetIndex($page)->mergeCells('A4:A5');
		$this->excel->setActiveSheetIndex($page)->mergeCells('B4:B5');
		$this->excel->setActiveSheetIndex($page)->mergeCells('C4:C5');
		$this->excel->setActiveSheetIndex($page)->mergeCells('D4:E4');
		$this->excel->setActiveSheetIndex($page)->mergeCells('H4:L4');

		$this->excel->getActiveSheet()->setCellValueExplicit('D4', 'KEMENKES');
		$this->excel->getActiveSheet()->setCellValueExplicit('H4', 'NON PNS');

		$this->excel->getActiveSheet()->setCellValueExplicit('A4', 'No');
		$this->excel->getActiveSheet()->setCellValueExplicit('B4', 'Keterangan');
		$this->excel->getActiveSheet()->setCellValueExplicit('C4', 'Jumlah');
		$this->excel->getActiveSheet()->setCellValueExplicit('D5', 'PNS');
		$this->excel->getActiveSheet()->setCellValueExplicit('E5', 'PPPK');
		$this->excel->getActiveSheet()->setCellValueExplicit('F5', 'FK UGM', PHPExcel_Cell_DataType::TYPE_STRING);
		$this->excel->getActiveSheet()->setCellValueExplicit('G5', 'FKG');
		$this->excel->getActiveSheet()->setCellValueExplicit('H5', 'TETAP');
		$this->excel->getActiveSheet()->setCellValueExplicit('I5', 'KONTRAK');
		$this->excel->getActiveSheet()->setCellValueExplicit('J5', 'MITRA');
		$this->excel->getActiveSheet()->setCellValueExplicit('K5', 'PKWT');
		$this->excel->getActiveSheet()->setCellValueExplicit('L5', 'OS');
		$this->excel->getActiveSheet()->getStyle('A4:L4')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A4:L4')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A4:L4')->applyFromArray($headerStyle);

		$this->excel->getActiveSheet()->getStyle('A5:L5')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A5:L5')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A5:L5')->applyFromArray($headerStyle);

		$row = 5;
		if ($data->num_rows()) {
			$key = 0;
			$no=0;
			$t_1 = 0; $t_2 = 0; $t_3 = 0; $t_4 = 0; $t_5 = 0; $t_6 = 0; $t_7 = 0; $t_8 = 0; $t_9 = 0; $t_10 = 0;
			foreach ($data->result_array() as $val){
				$row++; $no++;
				$rowBorder = $row + 1;
                $t_1 += $val['SUM_TOTAL']; 
                $t_2 += $val['PNS']; 
                $t_3 += $val['PPPK']; 
                $t_4 += $val['FKUGM']; 
                $t_5 += $val['FKG']; 
                $t_6 += $val['TETAP']; 
                $t_7 += $val['KONTRAK']; 
                $t_8 += $val['DMITRA']; 
                $t_9 += $val['PKWT']; 
                $t_10 += $val['OS']; 
               
				// $nip= str_pad($val['nip'], 20, ' ', STR_PAD_BOTH);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $no);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['KETERANGAN'].' ');
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['SUM_TOTAL']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['PNS']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['PPPK']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['FKUGM']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['FKG']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['BLUT']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['BLUTT']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, $val['DMITRA'],PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row, $val['PKWT'],PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row, $val['OS'],PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':L' . $row)->applyFromArray($styleArray);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':L' . $row)->applyFromArray($centerAlign);

				$key++;
			}
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $rowBorder, '');
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $rowBorder, 'Grand Total');
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $rowBorder, $t_1);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $rowBorder, $t_2);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $rowBorder, $t_3);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $rowBorder, $t_4);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $rowBorder, $t_5);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $rowBorder, $t_6);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $rowBorder, $t_7);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $rowBorder, $t_8);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $rowBorder, $t_9);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $rowBorder, $t_10);
            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':L' . $rowBorder)->applyFromArray($headerStyle);
            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':L' . $rowBorder)->applyFromArray($styleArray);
            
			$addOnRow1 = $rowBorder + 2;
			$addOnRow2 = $rowBorder + 3;
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':L' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':L' . $rowBorder)->applyFromArray($centerAlign);
		}
    }

	function excel_jabatan($inputs, $page){
		$kd_unit = $this->fjabatan_list();
        // $data = $this->laporan_kepegawaian_rss_model->dbGetData_pendidikan($inputs);
        $styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$centerAlign = array(
			'alignment' => array(
				'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
			)
		);

		$headerStyle = array(
			'font' => array(
				'bold' => true,
				'size' => 11
			)
		);

		$objWorkSheet = $this->excel->createSheet();
		$this->excel->setActiveSheetIndex($page)->setTitle("MAP JABATAN");
		$this->excel->getActiveSheet($page)
				->getStyle('A4:M4')
				->getAlignment()
				->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$this->excel->getActiveSheet($page)
				->getStyle('A4:M4')
				->getAlignment()
				->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(8); 
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(8); 
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(40); 
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);


		$this->excel->setActiveSheetIndex($page)->mergeCells('A1:M1'); // mergeCell
		$this->excel->setActiveSheetIndex($page)->mergeCells('A2:M2'); // mergeCell
		$this->excel->setActiveSheetIndex($page)->mergeCells('A3:M3'); // mergeCell

		$this->excel->getActiveSheet()->getStyle('A1:M4')->applyFromArray($centerAlign);

		$this->excel->getActiveSheet()->setCellValueExplicit('A1', 'LAPORAN JABATAN KEPEGAWAIAN RSS');
		$this->excel->getActiveSheet()->setCellValueExplicit('A2', 'Data '.$this->arrjenis[$inputs['bulan']].' '.$inputs['tahun']);

		$this->excel->setActiveSheetIndex($page)->mergeCells('A4:A5');
		$this->excel->setActiveSheetIndex($page)->mergeCells('B4:B5');
		$this->excel->setActiveSheetIndex($page)->mergeCells('C4:C5');
		$this->excel->setActiveSheetIndex($page)->mergeCells('D4:E4');
		$this->excel->setActiveSheetIndex($page)->mergeCells('H4:M4');

		// $this->excel->getActiveSheet()->setCellValueExplicit('D4', 'KEMENKES');
		// $this->excel->getActiveSheet()->setCellValueExplicit('H4', 'NON PNS');

		$this->excel->getActiveSheet()->setCellValueExplicit('A4', 'No');
		$this->excel->getActiveSheet()->setCellValueExplicit('B4', 'Kode');
		$this->excel->getActiveSheet()->setCellValueExplicit('C4', 'Kelompok dan Nama Pendaftaran');
		$this->excel->getActiveSheet()->setCellValueExplicit('D5', 'PNS');
		$this->excel->getActiveSheet()->setCellValueExplicit('E5', 'PPPK');
		$this->excel->getActiveSheet()->setCellValueExplicit('F5', 'NON PNS TETAP');
		$this->excel->getActiveSheet()->setCellValueExplicit('G5', 'NON PNS KONTRAK');
		$this->excel->getActiveSheet()->setCellValueExplicit('H5', 'MITRA');
		$this->excel->getActiveSheet()->setCellValueExplicit('I5', 'BKO FK');
		$this->excel->getActiveSheet()->setCellValueExplicit('J5', 'BKO FKG');
		$this->excel->getActiveSheet()->setCellValueExplicit('K5', 'PKWT');
		$this->excel->getActiveSheet()->setCellValueExplicit('L5', 'OS');
		$this->excel->getActiveSheet()->setCellValueExplicit('M5', 'JUMLAH');
		$this->excel->getActiveSheet()->getStyle('A4:M4')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A4:M4')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A4:M4')->applyFromArray($headerStyle);

		$this->excel->getActiveSheet()->getStyle('A5:M5')->applyFromArray($styleArray);
		$this->excel->getActiveSheet()->getStyle('A5:M5')->applyFromArray($centerAlign);
		$this->excel->getActiveSheet()->getStyle('A5:M5')->applyFromArray($headerStyle);

		$data = array();

		$bold_1 = array(
			'NO_URUT' => '1',
			'LABEL_NAMA' => 'DIREKSI dan PIMPINAN'
		);
		$data[] = $this->fjabatan_bold($bold_1);
		if(!empty($kd_unit['kd_unit_direktur'])){
			foreach ($kd_unit['kd_unit_direktur'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_2 = array(
			'NO_URUT' => '2',
			'LABEL_NAMA' => 'TENAGA MEDIS'
		);
		$data[] = $this->fjabatan_bold($bold_2);
		if(!empty($kd_unit['kd_unit_medis'])){
			foreach ($kd_unit['kd_unit_medis'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_3 = array(
			'NO_URUT' => '3',
			'LABEL_NAMA' => 'TENAGA KEPERAWATAN'
		);
		$data[] = $this->fjabatan_bold($bold_3);
		if(!empty($kd_unit['kd_unit_perawat'])){
			foreach ($kd_unit['kd_unit_perawat'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_4 = array(
			'NO_URUT' => '4',
			'LABEL_NAMA' => 'TENAGA KEFARMASIAN'
		);
		$data[] = $this->fjabatan_bold($bold_4);
		if(!empty($kd_unit['kd_unit_farmasi'])){
			foreach ($kd_unit['kd_unit_farmasi'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_5 = array(
			'NO_URUT' => '5',
			'LABEL_NAMA' => 'TENAGA KESEHATAN MASYARAKAT'
		);
		$data[] = $this->fjabatan_bold($bold_5);
		if(!empty($kd_unit['kd_unit_kesehatan'])){
			foreach ($kd_unit['kd_unit_kesehatan'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_6 = array(
			'NO_URUT' => '5',
			'LABEL_NAMA' => 'TENAGA GIZI'
		);
		$data[] = $this->fjabatan_bold($bold_6);
		if(!empty($kd_unit['kd_unit_gizi'])){
			foreach ($kd_unit['kd_unit_gizi'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$bold_7 = array(
			'NO_URUT' => '7',
            'LABEL_NAMA' => 'TENAGA KETERAPIAN FISIK'
		);
		$data[] = $this->fjabatan_bold($bold_7);
		$bold_8 = array(
			'NO_URUT' => '8',
            'LABEL_NAMA' => 'TENAGA KETEKNISAN MEDIS'
		);
		$data[] = $this->fjabatan_bold($bold_8);

		$bold_9 = array(
			'NO_URUT' => '9',
            'LABEL_NAMA' => 'TENAGA NON KESEHATAN'
		);
		$data[] = $this->fjabatan_bold($bold_9);
		if(!empty($kd_unit['kd_unit_nonmedis'])){
			foreach ($kd_unit['kd_unit_nonmedis'] as $value) {
				$data_ = $this->laporan_kepegawaian_rss_model->dbGetData_jabatan_medis($inputs, $value);
				if ($data_->num_rows() > 0) {
					foreach ( $data_->result_array() as $x => $v_detail) {
						$v_detail['NO_URUT'] = $this->fjabatan_nourut($v_detail['NO_URUT'], $x);
						$data[] = $v_detail;
					}
				}
			}
		}

		$row = 5;
		if (count($data)>0) {
			$key = 0;
			$no=0;
			$t_1 = 0; $t_2 = 0; $t_3 = 0; $t_4 = 0; $t_5 = 0; $t_6 = 0; $t_7 = 0; $t_8 = 0; $t_9 = 0; $t_10 = 0;  $t_11 = 0;  $t_12 = 0;
			foreach ($data as $x => $val){
				$row++; $no++;
				$rowBorder = $row + 1;
              
                $t_3 += $val['PNS']; 
                $t_4 += $val['PPPK']; 
                $t_5 += $val['BLUT']; 
                $t_6 += $val['BLUTT']; 
                $t_7 += $val['DMITRA']; 
                $t_8 += $val['BKO']; 
                $t_9 += $val['FKUGM']; 
                $t_10 += $val['PKWT']; 
                $t_11 += $val['OS']; 
                $t_12 += $val['SUM_TOTAL']; 
               
				// $nip= str_pad($val['nip'], 20, ' ', STR_PAD_BOTH);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $no);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $val['NO_URUT'].' ',PHPExcel_Cell_DataType::TYPE_STRING);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $val['LABEL_NAMA']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $val['PNS']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $val['PPPK']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $val['BLUT']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $val['BLUTT']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $val['DMITRA']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $val['BKO']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, $val['FKUGM']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $row, $val['PKWT']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $row, $val['OS']);
				$this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $row, $val['SUM_TOTAL']);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':M' . $row)->applyFromArray($styleArray);
				$this->excel->getActiveSheet()->getStyle('A' . $row . ':B' . $row)->applyFromArray($centerAlign);
				$this->excel->getActiveSheet()->getStyle('D' . $row . ':M' . $row)->applyFromArray($centerAlign);

				$key++;
			}
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0, $rowBorder, '');
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1, $rowBorder, '');
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2, $rowBorder, 'Grand Total');
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(3, $rowBorder, $t_3);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(4, $rowBorder, $t_4);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(5, $rowBorder, $t_5);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(6, $rowBorder, $t_6);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(7, $rowBorder, $t_7);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(8, $rowBorder, $t_8);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(9, $rowBorder, $t_9);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(10, $rowBorder, $t_10);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(11, $rowBorder, $t_11);
            $this->excel->getActiveSheet()->setCellValueByColumnAndRow(12, $rowBorder, $t_12);
            $this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':M' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('A' . $row . ':B' . $row)->applyFromArray($centerAlign);
			$this->excel->getActiveSheet()->getStyle('D' . $row . ':M' . $row)->applyFromArray($centerAlign);

            
			$addOnRow1 = $rowBorder + 2;
			$addOnRow2 = $rowBorder + 3;
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow1, 'Tanggal Download: ' . Date("d-m-Y h:m:s"));
			$this->excel->getActiveSheet()->setCellValueExplicit('A' . $addOnRow2, 'Petugas: ' . $this->session->userdata('fullname'));
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':M' . $rowBorder)->applyFromArray($headerStyle);
			$this->excel->getActiveSheet()->getStyle('A' . $rowBorder . ':M' . $rowBorder)->applyFromArray($centerAlign);
		}
    }


	public function dbGetData_circle() {
		$objPHPExcel = $this->load->library('excel');
		$objWorksheet = $this->excel->getActiveSheet();

		$objWorksheet->fromArray(
			array(
			  array('', 2010, 2011, 2012),
			  array('Q1', 12, 15, 21),
			  array('Q2', 56, 73, 86),
			  array('Q3', 52, 61, 69),
			  array('Q4', 30, 32, 0),
			)
		);

		$dataSeriesLabels1 = array(
			new PHPExcel_Chart_DataSeriesValues(
				'String',
				'Worksheet!$D$7',
				NULL,
				1),
		);

		$xAxisTickValues1 = array(
			new PHPExcel_Chart_DataSeriesValues(
				'String',
				'Worksheet!$C$8:$C$10',
				NULL,
				3)
		);

		$dataSeriesValues1 = array(
			new PHPExcel_Chart_DataSeriesValues(
				'Number',
				'Worksheet!$D$8:$D$10',
				NULL,
				3),
		);

		$series1 = new PHPExcel_Chart_DataSeries(
			PHPExcel_Chart_DataSeries::TYPE_PIECHART, // Tipe Chart
			NULL, // Grouping (Pie charts tidak ada grouping)
			range(0, count($dataSeriesValues1)-1), // Urutan Chart
			$dataSeriesLabels1, // Data Label
			$xAxisTickValues1,  // Data Sumbu X
			$dataSeriesValues1  // Nilai Data
		);

		// Pengaturan tampilan objek (layout) untuk diagram Pie.
		$layout1 = new PHPExcel_Chart_Layout();
		$layout1->setShowVal(TRUE);
		$layout1->setShowPercent(TRUE);
		
		// Masukkan seri data dalam area plot.
		// Area plot akan mengambil data layout dan di gabung dengan data seri
		// yang sebelumnya sudah di tentukan.
		$plotArea1 = new PHPExcel_Chart_PlotArea(
			$layout1,
			array($series1)
		);
		
		// Tentukan legend chart
		$legend1 = new PHPExcel_Chart_Legend(
			PHPExcel_Chart_Legend::POSITION_RIGHT,
			NULL,
			false
		);
		
		// Tentukan judul chart
		$title1 = new PHPExcel_Chart_Title('Statistik Penyelesaian Tiket Per User');
		
		// Pembuatan chart
		$chart1 = new PHPExcel_Chart(
			'nama-chartnya', // Nama chart
			$title1,    // Judul chart
			$legend1,   // Legend chart
			$plotArea1, // Area plot
			true, // plotVisibleOnly
			0,    // displayBlanksAs
			NULL, // Label sumbu X
			NULL  // Label sumbu Y - Diagram pie tidak ada sumbu Y
		);
		
		// Set posisi titik kiri atas dan kanan bawah chart
		// Fungsinya untuk menentukan lokasi dibuatnya chart
		$chart1->setTopLeftPosition('F4');
		$chart1->setBottomRightPosition('M20');
		
		// Tambahkan chart ke dalam Worksheet
		$objWorksheet->addChart($chart1);


		// Tentukan index sheet aktif ke sheet paling awal
		// supaya ketika file di buka, maka sheet ini yang
		// akan di tampilkan pertama kali. (opsional)
		$this->excel->setActiveSheetIndex(0);
		
		// Bersihkan kode dari output buffer untuk menghindari
		// pesan error yang dapat mencegah proses download.
		ob_clean();
		
		// Redirect output to a client’s web browser (Excel2007)
		// Redirect hasil output ke web browser (Excel 2007)
		// Anda dapat mengubah nama file yang akan di download
		// pada bagian filename:
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="Laporan '.date('d/m/Y').'.xlsx"');
		header('Cache-Control: max-age=0');
		// If you're serving to IE 9, then the following may be needed
		header('Cache-Control: max-age=1');
		
		// If you're serving to IE over SSL, then the following may be needed
		header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
		header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
		header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
		header ('Pragma: public'); // HTTP/1.0
		
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		// $objWriter->setIncludeCharts(TRUE);
		$objWriter->save('php://output');
		// exit;
	}


    
}