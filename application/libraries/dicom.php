<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
define('TOOLKIT_DIR', '/var/www/html/plugins/dcm4che-3.3.7/bin');

define('BIN_STORESCU', TOOLKIT_DIR . '/storescu');
define('BIN_DCMDUMP', TOOLKIT_DIR . '/dcmdump');

//define('SERVER_AET', 'DCM4CHEE');
//define('SERVER_HOST', '10.100.254.36');
//define('SERVER_PORT', '11112');

// define('SERVER_AET', 'PACSRAD');
// define('SERVER_HOST', '10.100.253.60');
// define('SERVER_PORT', '104');

define('SERVER_AET', 'DCM4CHEE');
define('SERVER_HOST', '10.100.254.44');
define('SERVER_PORT', '11112');

/**
 * Description of dicom_import
 *
 * @author arbudt
 */
class Dicom {

	private $file;
	private $cmd;
	private $cmdout;
	private $is_dcm;
	private $tags;
	private $info;

	//put your code here
	function __construct($file = '') {
		if (!empty($file)) {
			$this->set_file($file);
		}
	}

	public function get_file() {
		return $this->file;
	}

	public function get_cmd() {
		return $this->cmd;
	}

	public function get_cmdout() {
		return $this->cmdout;
	}

	function get_tag($group, $element) {
		$val = '';
		if (isset($this->tags["$group,$element"])) {
			$val = $this->tags["$group,$element"];
		}
		return $val;
	}

	public function get_tags() {
		return $this->tags;
	}

	public function get_info() {
		return array(
			'rm' => $this->get_tag("0010", "0020"),
			'name' => $this->get_tag("0010", "0010"),
			'sop_cuid' => $this->get_tag("0008", "0016"),
			'sop_iuid' => $this->get_tag("0008", "0018"),
			'study_iuid' => $this->get_tag("0020", "000D"),
			'series_iuid' => $this->get_tag("0020", "000E")
		);
	}

	public function get_report() {
		return array(
			'file' => $this->file,
			'cmd' => $this->cmd,
			'cmdout' => $this->cmdout,
			'is_dcm' => $this->is_dcm,
			'tags' => $this->tags,
			'info' => $this->get_info()
		);
	}

	public function set_file($file) {
		if (file_exists($file)) {
			if ($this->is_dicom_file($file)) {
				$this->is_dcm = 1;
				$this->file = $file;
				$this->load_tags();
			} else {
				throw new Exception("file not a dicom");
			}
		} else {
			throw new Exception("file not exists");
		}
	}

	public function import() {
		// /opt/dcm4che-3.3.7/bin/storescu -c DCM4CHEE@10.100.254.36:11112 /var/www/html/dicomfiles/SRI/IMG-0001-00002.dcm
		if (!empty($this->file)) {
			$server = SERVER_AET . '@' . SERVER_HOST . ':' . SERVER_PORT;
			$this->cmd = BIN_STORESCU . " -c " . $server . " " . $this->file;
			$this->cmdout = $this->execute($this->cmd);
		} else {
			throw new Exception("Empty dicom file");
		}
	}

	public function load_tags() {
		if (!empty($this->file)) {
			$cmd = BIN_DCMDUMP . " " . $this->file;
			$out = $this->execute($cmd);

			foreach (explode("\n", $out) as $line) {
				$index = '';
				$t = preg_match_all("/\((.*)\) [A-Z][A-Z]/", $line, $matches);
				if (isset($matches[1][0])) {
					$index = $matches[1][0];
					if (!isset($this->tags["$index"])) {
						$this->tags["$index"] = '';
						/*
						 * set value
						 */
						$t = preg_match_all("/\[(.*)\]/", $line, $matches);
						if (isset($matches[1][0])) {
							$found = 1;
							$val = $matches[1][0];
							if (empty($this->tags["$index"])) {
								$this->tags["$index"] = $val;
							}
						} else {
							$t = preg_match_all("/\[(.*)/", $line, $matches);
							if (isset($matches[1][0])) {
								$found = 1;
								$val = $matches[1][0];
								if (empty($this->tags["$index"])) {
									$this->tags["$index"] = $val;
								}
							}
						}
					}
				}
			}
		} else {
			throw new Exception("Empty dicom file");
		}
	}

	private function execute($command) {
		$command .= ' 2>&1';
		$handle = popen($command, 'r');
		$log = '';

		while (!feof($handle)) {
			$line = fread($handle, 1024);
			$log .= $line;
		}
		pclose($handle);

		return $log;
	}

	private function is_dicom_file($file) {
		$cmd = BIN_DCMDUMP . " " . $file;
		$out = $this->execute($cmd);

		if (strtolower($out) == "not a dicom stream") {
			return 0;
		} else if (strstr($out, "AccessionNumber") || strstr($out, "Modality")) {
			return 1;
		} else {
			return 0;
		}
	}

	public function dcm_dump($file) {
		$cmd = BIN_DCMDUMP . " " . $file;
		$out = $this->execute($cmd);
		return $out;
	}

}
