<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Logs extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

	public function index() {
		die('<h1>Jika anda tidak mengerti apa yang anda lakukan harap segera meninggalkan halaman ini daripada anda pusing.</h1>');
	}

	public function web($tanggal=null,$n=100) {
		if (!$tanggal) {
			$tanggal = $this->input->get('tanggal', TRUE);
		}
		if (!$tanggal) {
			$tanggal = date('Y-m-d');
		}
		$n = $this->input->get('n', TRUE);
		if (!$n) {
			$n = 100;
		}
		$q = $this->input->get('q', TRUE);
		$q = strtolower(trim($q));
		$lines='';

		$isadmin = $this->session->userdata('isadmin');
		if (!$isadmin) {
			$lines = 'Hanya login admin atau super saiya yang bisa menggunakan fitur ini!';
		} else {
			$log_path = FCPATH.$this->config->item('log_path');
			$logfilename = $log_path.'web'.date('Ymd',strtotime($tanggal)).'.log';
			$fp = @fopen($logfilename, "rb");
			if ($fp) {
				$i = 0;
				fseek($fp, -1, SEEK_END);
				if (fread($fp, 1) != "\n") $n -= 1;

				$chunk = '';
				while (ftell($fp) > 0 && $n >= 0) {
					// Figure out how far back we should jump
					$seek = min(ftell($fp), 4096);

					// Do the jump (backwards, relative to where we are)
					fseek($fp, -$seek, SEEK_CUR);

					// Read a chunk and prepend it to our output
					$lines = ($chunk = fread($fp, $seek)) . $lines;

					// Jump back to where we started reading
					fseek($fp, -mb_strlen($chunk, '8bit'), SEEK_CUR);

					// Decrease our line counter
					$n -= substr_count($chunk, "\n");
				}
				while ($n++ < 0) {
					// Find first newline and remove all text before that
					$lines = substr($lines, strpos($lines, "\n") + 1);
				}

			} else {
				$lines = 'Error opening log file!';
			}
			fclose($fp);
		}

		$data['logs'] = $lines;
		$data['tanggal'] = $tanggal;
		$data['start'] = $start;
		$data['n'] = $this->input->get('n', TRUE) ?: 100;
		$data['q'] = $this->input->get('q', TRUE);
		$this->render('view_logs_web', $data, $this->menu, false);
	}

}

/* End of file logs.php */
/* Location: ./controllers/logs.php */