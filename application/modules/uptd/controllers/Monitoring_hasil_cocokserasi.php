<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Monitoring_hasil_cocokserasi extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array(
            'menu_model',
            'uptd/monitoring_hasil_cocokserasi_model'
        );
        $this->load->helper(array('uptd_helper'));
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;
        $data = array();
        $this->render('view_monitoring_hasil_cocokserasi', $data, $this->menu, FALSE);
    }

    public function loadTempat()
    {
        $input = $this->input->post();
        $data = $this->monitoring_hasil_cocokserasi_model->loadTempat($input);
        $data = $data->row_array();
        $nomer = $data['kode'];
        $k = array();

        for ($i = 0; $i < 6; $i++) {
            if ($nomer == $i) {
                $k[$i] = 'selected';
            } else {
                $k[$i] = '';
            }
        }

        echo '<option value="1"' . $k[1] . '>Ruang Karantina</option>';
        echo '<option value="2"' . $k[2] . '>Pengolahan</option>';
        echo '<option value="3"' . $k[3] . '>Ruang Penyimpanan</option>';
        echo '<option value="4"' . $k[4] . '>Cross Match</option>';
        echo '<option value="5"' . $k[5] . '>Distribusi</option>';
    }

    public function loadData()
    {
        $post = $this->input->post();
        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );
        if (!empty($post['fisik']) || !empty($post['barcode']) || !empty($post['goldar']) || !empty($post['awal']) || !empty($post['akhir'])) {
            $response['valid'] = true;
            $dataResult = $this->monitoring_hasil_cocokserasi_model->loadData($this->input->post());
            if ($dataResult) {
                foreach ($dataResult->result() as $value) {
                    $response['data'][] = array(
                        'barcode' => $value->barcode,
                        'fisik' => $value->fisik,
                        'tanggal' => $value->tanggal,
                        'nomr' => $value->nomr,
                        'nama' => $value->nama,
                        'ed' => $value->tanggal_ed,
                        'petugas' => $value->petugas,
                        'goldar' => $value->goldar,
                        'rhesus' => $value->rhesus,
                        'produk' => $value->produk,
                        'hasil' => $value->hasil,
                        'alasan' => $value->alasan,
                        'uji' => $value->uji,
                        'aksi' => ''
                    );
                }
            } else {
                $response['msg'] = 'Data tidak ditemukan';
            }
        } else {
            $response['msg'] = 'Data tidak valid, silahkan memasukkan kriteria pencarian';
        }
        echo json_encode($response);
    }

    public function simpan()
    {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => "Parameter yang dikirim tidak valid!",
            );
        
        $post = $this->input->post();

        $username = $this->session->userdata('username');
        $password = $this->security->xss_clean($this->input->post('password'));
        $password2 = $this->encrypt->sha1($password);

        $data = $this->main_model->login($username, $password);
        $data = explode(',', $data);
        if($data[0] == 'true'){
            $response['data'] = $this->monitoring_hasil_cocokserasi_model->dbUpdateLokasi($post);
            $response['status'] = TRUE;
            $response['msg'] = 'Berhasil';
        }
        else{
            $response['status'] = FALSE;
            $response['msg'] = 'Password Salah';
        }
        echo json_encode($response);
    }

}