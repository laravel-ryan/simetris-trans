<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Created 15/07/2022
 * mulia
 * http://mantis.simetris.net/bt/view.php?id=5856
 */

class Verif_input_ikt_rs extends MY_Controller
{
    public function __construct(){
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'DASHBOARD - VERIF INPUT IKT RS';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->load->model(array('main/verif_input_ikt_rs_model', 'main/input_ikt_rs_model'));
        $this->user = $this->session->userdata('userid');
    }
    public function index()
    {
    	$data['title'] = $this->menu['title'];
        $data['user_id'] = $this->user;
        //$data['nav_tahun'] = $this->input_ikt_rs_model->getNavTahun();
        $this->render('main/view_verif_input_ikt_rs.php', $data, $this->menu, false);
    }
}