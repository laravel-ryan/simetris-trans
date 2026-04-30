<?php 
/*
* History     :  
* - 2023-04-20 Class Added. (Ibnu Hermawan)
*/

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mst_eprens extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('akuntansi_helper');
        $this->load->model(array('mst_eprens_model'));
        $this->menu['top_menu'] = TRUE;
    }

    public function index() { 
        $htmlAgm = "<option value=''>...</option>";
        $listAgm = $this->mst_eprens_model->getAgama(array());
        foreach ($listAgm as $value) {
            $disabled = '';
            if (empty($value['IS_AKTIF'])) {
                $disabled = ' disabled';
            }
            $htmlAgm .= "<option value='".$value['KODE_AGAMA']."' $disabled>".$value['NAMA_AGAMA']."</option>";
        }
        $data['listAgama'] = $htmlAgm; 
        $this->menu['title'] = 'MASTER E-PRENS';
        $this->render('view_mst_eprens', $data, $this->menu, FALSE);
    }

 
    public function getObjQuote(){
        
        $params = $this->input->post();

        $object = array('status' => FALSE);
        $list = $this->mst_eprens_model->getQuote(array('KODE_QUOTE' =>$params['KODE_QUOTE'])); 
        if (!empty($list['data'][0])) {
            $object = $list['data'][0];
            $object['status'] = TRUE;
        }
    
        echo json_encode($object);
    }
 
    public function addQuote(){
        $response = array(
            'status' => true,
            'result' => '',
            'data' => NULL,
            'msg' => ''
        );

        $params = $this->input->post();
        $response = $this->mst_eprens_model->addQuote($params); 
        echo json_encode($response);
    }
 
    public function updateQuote(){
        $response = array(
            'status' => true,
            'result' => '',
            'data' => NULL,
            'msg' => ''
        );

        $params = $this->input->post();
        $response = $this->mst_eprens_model->updateQuote($params); 
        echo json_encode($response);
    }
 
    public function getQuote(){        
        $params = $this->input->post(); 
        $response = $this->mst_eprens_model->getQuote($params); 
        echo json_encode($response);
    }
 
    public function getAgama(){
        $response = array(
            'status' => TRUE,
            'result' => '',
            'data' => NULL,
            'msg' => ''
        );
        
        $params = $this->input->post(); 
        $response['data'] = $this->mst_eprens_model->getAgama($params); 
        echo json_encode($response);
    } 

}
?>