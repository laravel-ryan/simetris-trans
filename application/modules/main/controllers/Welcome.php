<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class welcome extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('askep_helper');
        $this->load->model(array('main_model'));
        $this->menu['top_menu'] = TRUE;
    }

    public function index($news_id='') {
        $this->menu['hide_ads'] = TRUE;
        $data['news_id'] = "1";
        $data['page'] = 'home';
        //$this->render('main/view_info_rs', $data, $this->menu);
        $data['loket'] = "";
        $data['loket_name'] = "";
        $data['tgl_cat'] = array("1");
        $data['judul'] =  RS_NAMA_CAPS; 
        $data['tgl_sekarang'] = getDayIndonesian(date('d-m-Y')).', '.dateIndonesiaLable(date('d-m-Y'));

        $data['user_id'] = $this->session->userdata('userid') ;
        $data['fullname'] = $this->session->userdata('fullname') ;

        $this->load->view('main/view_dashboard_header', $data);
        $this->load->view('main/view_welcome', $data);
        $this->load->view('main/view_dashboard_footer', $data);
    }
}