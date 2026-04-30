<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Trans_jadwal_kredensial extends MY_Controller {
    private $userSupervisor;

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('all_registrasi_helper', 'sdm_helper'));
        $this->load->model(array('sdm/trans_jadwal_kredensial_model', 'sdm/approval_kredensial_model', 'sdm/info_jadwal_kredensial_model'));
		$this->menu['top_menu'] = TRUE;

        $this->userSupervisorCuti = explode("|", USER_SUPERVISOR_CUTI);
        $this->setting_upload_file = 'upload_file_ekredensial';
	}

	public function index() {
        // echo "<pre>"; print_r($this->session->all_userdata()); echo "</pre>";die();
        $data['dtitle'] = ' Jadwal Kredensial';
        $data['username'] = $this->session->userdata('username');
        $data['loginAsSdmAdmin'] = $this->session->userdata('usergroupid') == GROUP_ADMIN_SDM ? '1' : '0';
        $data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
        $data['loginAsSuperpage'] = 'jadwal';
        $this->render('sdm/view_trans_jadwal_kredensial', $data, $this->menu, FALSE);
    }

    public function loadDataRuangKredensial() {
        $response = array(
            'data' => array(),
            'msg' => ''
        );
        $param = array(
            'kode' => $_POST['kode']
        );
        $data_result = $this->trans_jadwal_kredensial_model->dataRuangKredensial($param);
        if ($data_result) {
            foreach ($data_result->result() as $row) {
                $response['data'][] = array(
                    'id' => $row->KODE,
                    'text' => $row->NAMA,
                    'name' => $row->NAMA
                );
            }
        } else {
            $response['msg'] = 'Data tidak ditemukan';
        }

        echo json_encode($response);
    }

    public function loadData() {
		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirim tidak valid.",
			'data' => array()
		);

        $post = $this->input->post();

		if (!empty($post)) {
			$data = $this->approval_kredensial_model->m_loadData_sdm($post);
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

    public function loadJadwalKredensial() {
        $response = array(
            'status' => FALSE,
            'msg' => "",
            'data' => array()
        );

        $post = $this->input->post();

        if (!empty($post)) {
            $data = $this->trans_jadwal_kredensial_model->loadJadwalKredensial($post);
            if ($data) {
                $data = $data->row();
                $response['status'] = TRUE;
                $response['data'] = $data;
                if ($data->IS_JADWAL === '0') {
                    $response['msg'] = "Jadwal belum dibuat.<br>Silahkan isi form untuk membuat jadwal.";
                }
            } else {
                $response['msg'] = "Pengajuan kredensial tidak ditemukan.";
            }
        } else {
            $response['msg'] = "Parameter yang dikirim tidak valid.";
        }
        echo json_encode($response);
    }

    public function loadTimKredensial() {
        $response = array(
            'status' => FALSE,
            'msg' => "Parameter yang dikirim tidak valid.",
            'data' => array()
        );

        $post = $this->input->post();

        if (!empty($post)) {
            $data = $this->trans_jadwal_kredensial_model->loadTimKredensial($post);
            if ($data) {
                $response['status'] = TRUE;
                $response['msg'] = "";
                $response['data'] = $data->result_array();
            } else {
                $response['msg'] = "Tidak ada data untuk ditampilkan.";
            }
        }
        echo json_encode($response);
    }

    public function loadMstAnggotaTimKredensial() {
        $response = array(
            'dataPegawai' => array(),
            'namaPegawai' => array()
        );

        $post = $this->input->post();

        if (!empty($post)) {
            $data = $this->trans_jadwal_kredensial_model->loadMstAnggotaTimKredensial($post);

            if ($data->num_rows() > 0) {
                foreach ($data->result() as $row) {
                    $response['dataPegawai'][] = array(
                        'KODE_PEGAWAI' => $row->KODE_PEGAWAI,
                        'NAMA_PEGAWAI' => $row->NAMA_PEGAWAI,
                        'KODE_JABATAN' => $row->KODE_JABATAN,
                        'JABATAN_PEGAWAI' => $row->JABATAN_PEGAWAI,
                        'KODE_TIM_KREDENSIAL' => $row->KODE_TIM_KREDENSIAL,
                        'NAMA_TIM_KREDENSIAL' => $row->NAMA_TIM_KREDENSIAL
                    );

                    $response['namaPegawai'][] = $row->NAMA_PEGAWAI;
                }
            }
        }
        echo json_encode($response);
    }

    public function simpanJadwalKredensial() {
        $response = array(
            'status' => FALSE,
            'msg' => ""
        );

        $post = $this->input->post();

        if (empty($post['kodePengajuan']) || empty($post['dataJadwalKredensial'])) {
            $response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
        } else {
            $db = $this->trans_jadwal_kredensial_model->simpanJadwalKredensial($post);
            if ($db['sukses'] === TRUE) {
                $response['status'] = TRUE;
                $response['msg'] = 'Data berhasil disimpan.';
            } else {
                if (!empty($db['msg'])) {
                    $response['msg'] = $db['msg'];
                } else {
                    $response['msg'] = 'Data gagal disimpan.';
                }
            }
        }

        echo json_encode($response);
    }

    public function simpanTimKredensial() {
        $response = array(
            'status' => FALSE,
            'msg' => ""
        );

        $post = $this->input->post();

        if (empty($post['kodeJadwalKredensial']) || empty($post['dataTimKredensial']) ) {
            $response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
        } else {
            $db = $this->trans_jadwal_kredensial_model->simpanTimKredensial($post);
            if ($db['sukses'] === TRUE) {
                $response['status'] = TRUE;
                $response['msg'] = 'Data berhasil disimpan.';
            } else {
                if (!empty($db['msg'])) {
                    $response['msg'] = $db['msg'];
                } else {
                    $response['msg'] = 'Data gagal disimpan.';
                }
            }
        }

        echo json_encode($response);
    }

    public function deleteTimKredensial() {
        $kodeTimKredensial = $this->input->post("kodeTimKredensial");
        if( !empty($kodeTimKredensial) ){
            $response = $this->trans_jadwal_kredensial_model->deleteTimKredensial($kodeTimKredensial);
        }else{
            $response = array("status" => 0, "message" => "Invalid Kode Tim Kredensial");
        }
        echo json_encode($response);
        exit;
    }

    public function cetak_pdf_undangan_kredensial(){
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid!',
            'pengajuan' => array()
        );

        $param =  $this->input->get();

        if(!empty($param['kode_jadwal_kredensial'])){
            $jadwal = $this->info_jadwal_kredensial_model->loadJadwalKredensial($param);

            if (empty($jadwal)) {
                echo 'Data jadwal kredensial tidak ditemukan.';
            } else {
                $response['jadwal'] = $jadwal->row();

                $this->load->library(array('Pdf'));
                $this->load->view('sdm/view_pdf_undangan_kredensial.php', $response);
            }
        } else {
            echo 'Parameter tidak valid. Silakan refresh halaman.';
        }
    }
}

/*
 * End of file Approval_kredensial_sdm.php
 * Location: /application/modules/sdm/controllers
 */