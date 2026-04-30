<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

/**
 * Description of Set_lokasi_eprens_model
 *
 * @author arbudt
 */
class Set_lokasi_eprens_model extends MY_Model {

	//put your code here
	function __construct() {
		parent::__construct();
	}

	function dataJenisSample() {
		$query = $this->db->query("
			SELECT 
			RJSMPL_KODE AS KODE,
			RJSMPL_NAMA AS NAMA
			FROM REF_JENIS_SAMPLE 
			WHERE RJSMPL_ISAKTIF = '1' 
			ORDER BY RJSMPL_NAMA ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	
}