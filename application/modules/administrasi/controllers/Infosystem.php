<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class infosystem extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('all_registrasi_helper'));
        $model = array('administrasi/info_system_model');
        $this->load->model($model);
        $this->load->library('form_validation');
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {

        $this->menu['active'] = 3;
        $data['user_id'] = $this->session->userdata('userid') ;
        $data['fullname'] = $this->session->userdata('fullname') ;
        $data['listPengumuman'] = $this->info_system_model->getInformasiSystem()->result_array();
        $data['groups'] = $this->info_system_model->get_all('MST_GROUP',false,array('sortBy' => array('LOWER(MG_NAMEGROUP)' => 'asc')));
        $this->render('administrasi/view_info_system', $data, $this->menu, FALSE);
    }

    public function getInfoSystem(){
        $data = $this->info_system_model->getInformasiSystem()->result_array();
        echo json_encode($data);
    }

    public function simpanPengumuman(){
        $result=$this->info_system_model->simpanPengumuman($_POST);
        echo $result;
    }

    public function hapusPengumuman(){
        $result=$this->info_system_model->hapusPengumuman($_POST);
        echo $result;   
    }



}

