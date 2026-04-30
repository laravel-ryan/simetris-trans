<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Sys extends MY_Controller {

	public function __construct() {
		parent::__construct();
	}

	public function index() {
		die('<h1>Jika anda tidak mengerti apa yang anda lakukan harap segera meninggalkan halaman ini daripada anda pusing.</h1>');
	}

	public function test_tmp_mount() {
		try {
			$file = FCPATH.'tmp_mount/zzztestwrite.txt';
			$tp = fopen($file, 'a');
			fwrite($tp, 'line'.rand()."\n");
			fclose($tp);
		} catch (Exception $e) {
			print_r($e);
		}
		print_r($file."\n");
		die('testing write to mount');
	}

	public function test_curl_ws() {
		
		$this->load->library('websocket_client');
		$client = new Websocket_client(WEBSOCKET_SERVER, array(
			'headers' => array(
				'Sec-WebSocket-Protocol' => 'push-info'
			),
		));
		$data = array(
			'judul' => 'Hello',
			'isi' => "Good Morning Guys",
			'warna' => '66,66,66',
			'groupid' => 0,
		);
		$client->send(json_encode($data));
		echo $client->receive() . "\n";
	}

	public function test_print()
	{
		$kode_cetak = 'TESTING_CETAK_OK';
		if( isset($_POST['print']) )
		{
			if( !empty($_POST['ip']) && !empty($_POST['text']) )
			{
				$ipKomputerUser = $this->getIpKomputerUser($kode_cetak);
				$printer = $this->getKodePrinterByKodeCetakDok($ipKomputerUser, $kode_cetak, true);

				if (!empty($printer['ip_printer'])) 
				{	
					$isi = $_POST['text'];
					$ret = $this->sendToPrinterEpsonLX($printer['ip_printer'],$printer['nama_printer'],$isi);
					$data['message'] = $ret;
				}
				else
				{
					$data['message'] = "IP Printer tidak ditemukan";
				}
			}
		}
		$this->render('sys/view_print', $data, $this->menu, FALSE);
	}

}

/* End of file sys.php */
/* Location: ./controllers/sys.php */