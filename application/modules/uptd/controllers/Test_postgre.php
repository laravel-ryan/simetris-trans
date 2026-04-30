<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Test_postgre extends CI_Controller {
    public function __construct() {
		parent::__construct();
        $model = array('uptd/test_postgre_model');
		$this->load->model($model);
    }
    function index(){
        // $x =$this->test_postgre_model->get();
        $x =$this->test_postgre_model->getdettrkirim();
        echo '<pre>';var_dump($x);echo '</pre>';die();
    }
}