<?php defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . "libraries/va/const_code.php";

class VirtualAccount 
{
	private $ci;
	private $headers = array('Accept' => 'application/json');

	public function __construct(){
		$this->ci =& get_instance();
		$this->ci->load->library('rest');
		Requests::register_autoloader();
	}

	public function createVirtualAccount( $params )
	{
		$resultData = array();
		if( !empty($params) ){
			$url = URL_API_VIRTUAL_ACCOUNT . "virtual_account/create"; 
			$resultData = Requests::post($url, $this->headers, $params)->body;
		}

		return $resultData;
	}

	public function updateVirtualAccount( $params )
	{
		$resultData = array();
		if( !empty($params) ){
			$url = URL_API_VIRTUAL_ACCOUNT . "virtual_account/update"; 
			$resultData = Requests::post($url, $this->headers, $params)->body;
		}

		return $resultData;
	}

	public function getVirtualAccount( $params )
	{
		$resultData = array();
		if( !empty($params) ){
			$url = URL_API_VIRTUAL_ACCOUNT . "virtual_account/inquiry"; 
			$resultData = Requests::post($url, $this->headers, $params)->body;
		}

		return $resultData;
	}
}