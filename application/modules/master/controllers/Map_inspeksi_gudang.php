<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_inspeksi_gudang extends MY_Controller {

    public function __construct() {
        parent::__construct(); 
        $model = array('menu_model', 'master/map_inspeksi_gudang_model', 'master/mst_instalasi_model', 'master/mst_bed_rawat_model');
        $this->load->model($model);
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
        $helper = array('pelayanan_irj_helper', 'reservasi_helper', 'all_registrasi_helper');
        $this->load->helper($helper);
        $this->menu['active'] = 3;     
        $this->render('master/map_inspeksi_gudang', $data, $this->menu);
      
    }
	
    public function get_map_inspeksi_gudang() {
        $result = array(
            'data' => 0,
            'status' => 0,
            'msg' => ''
        );
        $params = !empty($this->input->post()) ? $this->input->post() : NULL;
        if($params){
            $data = $this->map_inspeksi_gudang_model->get_map_inspeksi_gudang($params);
            if ($data) {
                $result['status'] = 1;
                $result['data'] = $data;
                $result['msg'] = 'Data Map Inspeksi Sukses';
            }else{
                $result['msg'] = 'Data Map Inspeksi Kosong';
            }
        }else{
             $result['msg'] = 'Parameter kosong';
        }        
        echo json_encode($result);    
    }
	public function save() {
        $result = array(
            'data' => 0,
            'status' => 0,
            'msg' => ''
        );
        $params = !empty($this->input->post()) ? $this->input->post() : NULL;
        if($params){
            $save = $this->map_inspeksi_gudang_model->saveMapInspeksiGudang($params);
            if ($save['status'] == 1) {
                $result['status'] = 1;
                $result['data'] = $save;
                $result['msg'] = 'Proses simpan Berhasil';
            }else{
                $result['msg'] = 'Proses simpan Gagal';
            }
        }else{
             $result['msg'] = 'Parameter kosong';
        }        
		echo json_encode($result);    
    }
    public function saveKatInspeksi() {
        $result = array(
            'data' => 0,
            'status' => 0,
            'msg' => ''
        );
        $params = !empty($this->input->post()) ? $this->input->post() : NULL;
        if($params){
            $save = $this->map_inspeksi_gudang_model->saveRefKatGudang($params);
            if ($save['status'] == 1) {
                $result['status'] = 1;
                $result['data'] = $save;
                $result['msg'] = 'Proses simpan Berhasil';
            }else{
                $result['msg'] = 'Proses simpan Gagal';
            }
        }else{
             $result['msg'] = 'Parameter kosong';
        }        
        echo json_encode($result);    
    }
    public function saveJenisInspeksi() {
        $result = array(
            'data' => 0,
            'status' => 0,
            'msg' => ''
        );
        $params = !empty($this->input->post()) ? $this->input->post() : NULL;
        if($params){
            $save = $this->map_inspeksi_gudang_model->saveRefJenisGudang($params);
            if ($save['status'] == 1) {
                $result['status'] = 1;
                $result['data'] = $save;
                $result['msg'] = 'Proses simpan Berhasil';
            }else{
                $result['msg'] = 'Proses simpan Gagal';
            }
        }else{
             $result['msg'] = 'Parameter kosong';
        }        
        echo json_encode($result);    
    }
    public function get_data_map_gudang() {
        $result = array(
            'data' => 0,
            'status' => 0,
            'msg' => ''
        );
        $data = $this->map_inspeksi_gudang_model->get_map_inspeksi_gudang();   
        if($data){
            $result['status'] = 1;
            $result['data'] = $data;  
        }     
          
        echo json_encode($result);    
    }
    public function get_options(){
        $response = array(
            'valid' => true,
            'data' => array(),
            'msg' => ''
        );
        // $response['data']['kategori'] =$this->Map_inspeksi_gudang_model->get_ref_kat_inspeksi_gudang();
       	$response['data']['jenis'] =$this->map_inspeksi_gudang_model->get_ref_jenis_inspeksi_gudang_basic(array('jenis' => '0'));   
        $response['data']['jenis_farmasi'] =$this->map_inspeksi_gudang_model->get_ref_jenis_inspeksi_gudang_basic(array('jenis' => '1'));   
        $response['data']['unit'] =$this->mst_instalasi_model->get_unit_instalasi()->result();   
        $response['data']['kamar'] =$this->mst_bed_rawat_model->getAllKamarRawat()->result();   
        $response['data']['gudang'] =$this->mst_instalasi_model->getAllGudangBarangMedis()->result();   
        echo json_encode($response);

    }
    public function get_data_master_inspeksi() {
        $result = array(
            'data' => null,
            'status' => 0,
            'msg' => ''
        );       
        $data = $this->map_inspeksi_gudang_model->get_ref_kat_inspeksi_gudang();
        if($data ){
            $result['status'] = 1;
            $result['data']['kat'] = $data;  
        }     
       
        echo json_encode($result);    
    }
    public function get_data_master_jenis_inspeksi() {
        $result = array(
            'data' => null,
            'status' => 0,
            'msg' => ''
        );  

        $params = array('kode'=>$this->input->post('kode'));    
        $parameter = array('jenis'=>$this->input->post('jenis'));    
        $data2 = $this->map_inspeksi_gudang_model->get_ref_jenis_inspeksi_gudang($params);
        $data = $this->map_inspeksi_gudang_model->get_ref_jenis_inspeksi_gudang_basic($parameter);
        if($data2){
            $result['status'] = 1;
            $result['data']['jenis'] = $data2; 
            $result['data']['jenis_by_farmasi'] = $data;  
        }     
       
        echo json_encode($result);    
    }
    
}