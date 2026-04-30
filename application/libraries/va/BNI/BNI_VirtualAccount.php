<?php defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . "libraries/InterfaceVirtualAccount.php";
require_once APPPATH . "libraries/va/BNI/BniEnc.php";
require_once APPPATH . "libraries/va/const_code.php";
require_once APPPATH . "libraries/rest.php";

class BNI_VirtualAccount implements InterfaceVirtualAccount
{
	private $config = array();
	private $header = array(
		"Content-Type" => "application/json",
		"Accept-Encoding" => "gzip, deflate",
		"Cache-Control" => "max-age=0",
		"Connection" => "keep-alive",
		"Accept-Language" => "en-US,en;q=0.8,id;q=0.6"
	);
	private $paramsSend = array();

	public function __construct(){
		Requests::register_autoloader();
		require_once APPPATH . "libraries/va/BNI/BNIConfig.php";
		$this->config = $config;
	}

	public function setupVariable( $params ){
		$var['client_id'] 			= !empty($params['CLIENT_ID']) 				? $params['CLIENT_ID'] : $this->config['BNI_CLIENT_ID'];
		$var['trx_amount' ] 		= !empty($params['AMMOUNT']) 				? $params['AMMOUNT'] : '0';
		$var['billing_type' ] 		= !empty($params['BILLING_TYPE']) 			? $params['BILLING_TYPE'] : 'x';
		$var['customer_name' ] 		= !empty($params['CUSTOMER_NAME']) 			? $params['CUSTOMER_NAME'] : '';
		$var['customer_email' ] 	= !empty($params['CUSTOMER_EMAIL']) 		? $params['CUSTOMER_EMAIL'] : '';
		$var['customer_phone' ] 	= !empty($params['CUSTOMER_PHONE']) 		? $params['CUSTOMER_PHONE'] : '';
		$var['virtual_account' ] 	= !empty($params['CODE_VIRTUAL_ACCOUNT']) 	? $params['CODE_VIRTUAL_ACCOUNT'] : '';
		$var['trx_id' ] 			= !empty($params['TRANSACTION_ID']) 		? $params['TRANSACTION_ID'] : '0';
		$var['datetime_expired' ] 	= !empty($params['EXPIRED']) 				? $params['EXPIRED'] : date('Y-m-d', strtotime('+5 years')).'T23:59:59+07:00';
		$var['description' ] 		= !empty($params['DESCRIPTION']) 			? $params['DESCRIPTION'] : '';
		$var['type' ] 				= !empty($params['TYPE']) 					? $params['TYPE'] : 'createBilling';
		return $var;
	}

	public function getVirtualAccount( $params ){
		$setupVariable = $this->setupVariable($params);
		$data = array(
			"trx_id" => $setupVariable['trx_id'],
			"client_id" => $setupVariable['client_id'],
			"type" => "inquirybilling"
		);
		$this->paramsSend = $data;
		return $this->sendRequest( $data );
	}

	public function createVirtualAccount( $params ){
		$setupVariable = $this->setupVariable($params);
		$this->paramsSend = $setupVariable;
		return $this->sendRequest( $setupVariable );
	}

	public function updateVirtualAccount( $params ){
		$setupVariable = $this->setupVariable($params);
		$data = array(
			"trx_id" => $setupVariable['trx_id'],
			"client_id" => $setupVariable['client_id'],
			"trx_amount" => $setupVariable['trx_amount' ],
			"type" => "updatebilling",
			"customer_name" => $setupVariable['customer_name'],
			"customer_email" => $setupVariable['customer_email'],
			"customer_phone" => $setupVariable['customer_phone'],
			"datetime_expired" => $setupVariable['datetime_expired'],
			"description" => $setupVariable['description'],
		);
		$this->paramsSend = $data;
		return $this->sendRequest( $data );
	}

	public function sendRequest( $params )
	{
		$requestStatus 		= FALSE;
		$requestMessage 	= '';
		$requestResponse 	= array();

		$postdata['client_id'] 	= $this->config['BNI_CLIENT_ID'];
		$postdata['data'] 		= BniEnc::encrypt($params, $this->config['BNI_CLIENT_ID'], $this->config['BNI_SECRET_KEY']);

		$request = Requests::post($this->config['BNI_URL_REQUEST']['dev'], $this->header, json_encode($postdata));

		if ($request->success) {
			if (!empty($request->body)) {
				$response 			= json_decode($request->body, TRUE);
				if($response['status'] === '000'){
					$requestResponse['status'] 	= $this->code( $response['status'] );
					$requestResponse['data'] 	= $this->parseData( $response['data'] );
					$requestResponse['message'] = "success request data with result";
				}else{
					$requestResponse['status'] 	= $this->code( $response['status'] );
					$requestResponse['data'] 	= null;
					$requestResponse['message'] = $response['message'];
				}
			} else {
				$requestResponse['status'] 	= _VA_EMPTY_RESULT;
				$requestResponse['message'] = "result is empty";
			}
		}else{
			$requestResponse['status'] = _VA_FAILED_REQUEST;
			$requestResponse['message'] = "failed request data";
		}

		return $requestResponse;		
	}

	protected function parseData( $result ){
		return BniEnc::decrypt($result,$this->config['BNI_CLIENT_ID'], $this->config['BNI_SECRET_KEY']);
	}

	public function getParams(){
		return $this->paramsSend;
	}

	public function code( $status ){
		switch( $status ){
			case '000';
				return _VA_SUCCESS_CODE;
			break;
			case '101':
				return _VA_BILLING_NOT_FOUND;
			break;
			case '102':
				return _VA_VIRTUAL_ACCOUNT_IN_USE;
			break;
			case '103':
				return _VA_DUPLICATE_BILLING_ID;
			break;
			default:
				return $status;
			break;
		}
	}

}