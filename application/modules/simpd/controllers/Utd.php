<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Utd extends CI_Controller {
    private $start_uuid;

	public function __construct() {
		parent::__construct();
		$this->load->library('rest');
        $this->load->model(array('simpd/utd_model'));
        $this->load->helper(array('webservice_helper'));
        $this->menu['top_menu'] = TRUE;
	}

    public function index() {
        $data = array();
        $data['judul'] = "RSUP Dr. Sardjito";
        $data['subjudul'] = "SIMPD - UTD";
        $data['judul_alt'] = "";
        $data['subjudul_alt'] = "";
        $this->load->view('main/view_dashboard_header_bs3', $data);
        $this->load->view('simpd/view_utd_bundle');
        $this->load->view('main/view_dashboard_footer');
    }
    
    private function process_donor_data($donor_data) {
        $grouped_data = [];

        foreach ($donor_data as $row) {
            $tmcp_id = $row['TMCP_ID'];
            
            if (!isset($grouped_data[$tmcp_id])) {
                $grouped_data[$tmcp_id] = [
                    'TMCP_ID' => $tmcp_id,
                    'NO_KUNJUNGAN' => $row['NO_KUNJUNGAN'],
                    'KODE_CEKAL' => $row['KODE_CEKAL'],
                    'DATA_SKRINING' => [],
                    'DATA_KOMPONEN_DARAH' => null, // You'll need to implement this based on your requirements
                    'NOMOR' => $row['NOMOR'],
                    'NAMA' => $row['NAMA'],
                    'TIPE_NOMOR' => $row['TIPE_NOMOR'],
                    'KODE_JENIS_KELAMIN' => $row['KODE_JENIS_KELAMIN'],
                    'TGL_LAHIR' => $row['TGL_LAHIR'],
                    'TGL_AFTAP' => $row['TGL_AFTAP'],
                    'KODE_RHESUS' => $row['KODE_RHESUS'],
                    'KODE_GOLONGAN_DARAH' => $row['KODE_GOLONGAN_DARAH'],
                    'DONASI_KE' => $row['DONASI_KE'],
                    'KODE_JENIS_DONOR' => $row['KODE_JENIS_DONOR']
                ];
            }

            if ($row['TMCP_STATUS_DITERIMA'] == '1' && $row['TPLD_KODE_FISIK'] !== null && $row['TSLD_TANGGAL'] !== null) {
                $grouped_data[$tmcp_id]['DATA_SKRINING'][] = [
                    'hasil_skrining' => $row['TSLD_HASIL'] ?? '0',
                    'tgl_skrining' => $row['TSLD_TANGGAL'],
                    'kode_metode_skrining' => $this->get_kode_metode_skrining($row['REF_SKRIN_TES_DRH_RSTD_KODE'])
                ];
            }
        }

        // Fetch and process data_komponen_darah
        $tmcp_ids = array_keys($grouped_data);
        $komponen_darah_data = $this->utd_model->get_komponen_darah_data($tmcp_ids);
        
        foreach ($komponen_darah_data as $row) {
            $tmcp_id = $row['TMCP_ID'];
            if (!isset($grouped_data[$tmcp_id]['DATA_KOMPONEN_DARAH'])) {
                $grouped_data[$tmcp_id]['DATA_KOMPONEN_DARAH'] = [];
            }
            
            $grouped_data[$tmcp_id]['DATA_KOMPONEN_DARAH'][] = [
                'barcode' => $row['NO_KUNJ_BARCODE'] . $this->get_jenis_darah_code($row['REF_JENIS_DARAH_RJDRH_KODE']) . substr($row['TPLD_KODE_LABU'], -1),
                'kode_komponen_darah' => $row['REF_JENIS_DARAH_RJDRH_KODE'],
                'no_selang' => $row['TPLD_KODE_FISIK'],
                'tgl_pengolahan' => $row['REF_JENIS_DARAH_RJDRH_KODE'] == '0' 
                    ? date('d-m-Y H:i:s', strtotime($row['TPLD_TGL_PENERIMAAN'] . ' -7 hours'))
                    : date('d-m-Y H:i:s', strtotime($row['TPLD_TGL_OLAH'] . ' -7 hours')),
                'volume' => $this->get_volume($row)
            ];
        }

        // Convert data_skrining and data_komponen_darah to JSON strings
        foreach ($grouped_data as &$data) {
            $data['DATA_SKRINING'] = empty($data['DATA_SKRINING']) ? null : json_encode($data['DATA_SKRINING']);
            $data['DATA_KOMPONEN_DARAH'] = empty($data['DATA_KOMPONEN_DARAH']) ? null : json_encode($data['DATA_KOMPONEN_DARAH']);
        }

        return array_values($grouped_data);
    }
     private function get_kode_metode_skrining($code) {
        $mapping = [
            '01' => '0102', '02' => '0101', '03' => '0103', '04' => '0104',
            '05' => '0201', '06' => '0204', '07' => '0202', '08' => '0203'
        ];
        return $mapping[$code] ?? null;
    }
     private function get_jenis_darah_code($code) {
        $mapping = [
            '0' => 'WB', '1' => 'RC', '2' => 'TC', '3' => 'PF',
            '4' => 'CR', '5' => 'RW', '6' => 'TA', '7' => 'PL', '9' => 'RL'
        ];
        return $mapping[$code] ?? '';
    }
    private function get_volume($row) {
        if ($row['TPLD_STATUS_APHERESIS'] != '1' && $row['RVLB_NAMA'] !== null) {
            return $row['RVLB_NAMA'];
        } elseif ($row['DTKLDU_VOLUME_VERIF'] !== null) {
            return $row['DTKLDU_VOLUME_VERIF'] . ' ml';
        } else {
            return $row['TPLD_VOLUME_LAIN'];
        }
    }

    public function load_list_kunjungan() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter tidak valid.'
        );
        $post = $this->input->post();
        if (!empty($post['tgl_keluar_awal']) AND !empty($post['tgl_keluar_akhir'])) {
            // $data_kunjungan = $this->utd_model->getListKunjunganAll($post);
            $donor_data = $this->utd_model->get_donor_kunjungan_data($post);
            $processed_data = $this->process_donor_data($donor_data);
            if (!empty($processed_data)) {               

                $response['status'] = TRUE;
                // $response['data'] = $data_kunjungan;
                $response['data'] = $processed_data;
                $response['msg'] = '';
            } else {
                $response['msg'] = 'Tidak ditemukan data.';
            }
        }
        echo json_encode($response);
    }

    public function send_bundle($tmcp_id = '', $ret = 'json') {
        $return = array(
            'param' => array(),
            'balikan' => array(),
            'msg' => ''
        );
        $payload = $this->input->post();
        if ($payload) {
            $response = $this->utd_model->get_donor_data($payload['donor']);
            $return['response'] = $response;
            if($response['status']=='fail'){
                $response_donor = $this->utd_model->send_donor_data($payload['donor']);
                $return['response_donor'] = $response_donor;
                if($response_donor['status']=='success'){
                    $response3 = $this->utd_model->send_skrining_data($payload['skrinning']);
                    $return['response3'] = $response3;
                }
            }else{
                $response2 = $this->utd_model->send_skrining_data($payload['skrinning']);
                $return['response2'] = $response2;
            }
            $return['payload'] = $payload['donor'];
            $return['skrinning'] = $payload['skrinning'];
        }

        if ($ret == 'json') {
            echo json_encode($return);
        } else {
            return $return;
        }
    }

}