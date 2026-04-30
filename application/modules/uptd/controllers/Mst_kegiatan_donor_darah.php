<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mst_kegiatan_donor_darah extends MY_Controller {

    public function __construct() {
        parent::__construct();
        //$this->load->helper('akuntansi_helper');
        $this->load->model(array('mst_kegiatan_donor_darah_model', 'mst_kelompok_donor_darah_model'));
        $this->menu['top_menu'] = TRUE;
    }

    public function index() { 
        $this->menu['title'] = 'MASTER KEGIATAN DONOR DARAH';
        $data = array();
        $data['kelompok'] = $this->mst_kelompok_donor_darah_model->get_kelompok(array());
        $data['pegawai'] = $this->mst_kegiatan_donor_darah_model->get_data_pegawai(array());
        $this->render('view_mst_kegiatan_donor_darah', $data, $this->menu, FALSE);
    }

 
    public function get_obj_kegiatan(){
        
        $params = $this->input->post();

        $object = array('status' => FALSE);
        $no_kegiatan = isset($params['NO_KEGIATAN']) ? $params['NO_KEGIATAN'] : (isset($params['no_kegiatan']) ? $params['no_kegiatan'] : NULL);
        $list = $this->mst_kegiatan_donor_darah_model->get_kegiatan(array('NO_KEGIATAN' => $no_kegiatan)); 
        if (!empty($list['data'][0])) {
            $object = $list['data'][0];
            $object['status'] = TRUE;
        }
    
        echo json_encode($object);
    }
 
    public function add_kegiatan(){
        $response = array(
            'status' => true,
            'result' => '',
            'data' => NULL,
            'msg' => ''
        );

        $params = $this->input->post();
        $response = $this->mst_kegiatan_donor_darah_model->add_kegiatan($params); 
        echo json_encode($response);
    }
 
    public function update_kegiatan(){
        $response = array(
            'status' => true,
            'result' => '',
            'data' => NULL,
            'msg' => ''
        );

        $params = $this->input->post();
        $response = $this->mst_kegiatan_donor_darah_model->update_kegiatan($params); 
        echo json_encode($response);
    }
 
    public function get_kegiatan(){        
        $params = $this->input->post(); 
        $response = $this->mst_kegiatan_donor_darah_model->get_kegiatan($params); 
        echo json_encode($response);
    }
 
   

}
?>
