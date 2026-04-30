<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mst_kelompok_donor_darah extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('uptd_helper'));
        $this->load->model(array('uptd/mst_kelompok_donor_darah_model'));
        $this->menu['top_menu'] = TRUE;
    }

    public function index() { 
        $this->menu['title'] = 'MASTER KELOMPOK DONOR DARAH';
        $data = array();
        $this->render('view_mst_kelompok_donor_darah', $data, $this->menu, FALSE);
    }

 
    public function get_obj_kelompok(){
        
        $params = $this->input->post();

        $object = array('status' => FALSE);
        $no_kelompok = isset($params['NO_KELOMPOK']) ? $params['NO_KELOMPOK'] : (isset($params['no_kelompok']) ? $params['no_kelompok'] : NULL);
        $list = $this->mst_kelompok_donor_darah_model->get_kelompok(array('NO_KELOMPOK' => $no_kelompok)); 
        if (!empty($list['data'][0])) {
            $object = $list['data'][0];
            $object['status'] = TRUE;
        }
    
        echo json_encode($object);
    }
 
    public function add_kelompok(){
        $response = array(
            'status' => true,
            'result' => '',
            'data' => NULL,
            'msg' => ''
        );

        $params = $this->input->post();
        $response = $this->mst_kelompok_donor_darah_model->add_kelompok($params); 
        echo json_encode($response);
    }
 
    public function update_kelompok(){
        $response = array(
            'status' => true,
            'result' => '',
            'data' => NULL,
            'msg' => ''
        );

        $params = $this->input->post();
        $response = $this->mst_kelompok_donor_darah_model->update_kelompok($params); 
        echo json_encode($response);
    }
 
    public function get_kelompok(){        
        $params = $this->input->post(); 
        $response = $this->mst_kelompok_donor_darah_model->get_kelompok($params); 
        echo json_encode($response);
    }
 
   

}
?>
