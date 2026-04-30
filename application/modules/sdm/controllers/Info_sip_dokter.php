<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Info_sip_dokter extends MY_Controller {
        public function __construct() {
                parent::__construct();
                $this->load->helper(array('sdm_helper'));
                $model = array('menu_model', 'sdm/info_sip_dokter_model');
                $this->load->model($model);
                $this->menu['top_menu'] = TRUE;

        }

        public function index() {

                $data['isAdmin'] = $this->session->userdata('isadmin')? FALSE:TRUE;

                $this->render('sdm/view_info_sip_dokter', $data, $this->menu, FALSE);
        }

        function previewLaporan() {
                $postData = $this->input->post();
                if (!empty($postData)) {

                        // SELECT DATA
                        $data = $this->info_sip_dokter_model->getDataLaporan($postData);

                        $arrData = array();
                        $jumlahData = $data->num_rows();
                        if($jumlahData >0) {
                                $arrData = $data->result_array();
                        }

                        $retval = array(
                                'data' => $arrData,
                                'jumlahData' => $jumlahData,
                        );
                        echo json_encode($retval);
                }
        }

}

/*
 * End of file info_sip_dokter.php
 * Location: /application/modules/sdm/controllers
 */