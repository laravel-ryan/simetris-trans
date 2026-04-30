<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Mandiri_VirtualAccount 
{
	protected $response;

	public function __construct(){
		require_once APPPATH . "libraries/va/Mandiri/MandiriConfig.php";
	}

	public function setHeader( $header = array() ){
		
	}

	public function setType( $type = 'createbilling' ){

	}

	public function setBillingType( $billingType = "c" ){

	}

	public function setModeDevelopment( $mode = 'dev' ){

	}

	public function setData( $postData ){

	}

	public function getBilling(){
		
	}

	public function createVirtualAccount(){
		$this->post();
	}

	public function updateVirtualAccount(){
		$this->post();
	}

	protected function post(){
		$this->response = array("status" => 0, "data" => "Script belum tersedia");
	}

	public function getResponse(){
		return $this->response;
	}

	public function getInfoBilling(){

	}
}