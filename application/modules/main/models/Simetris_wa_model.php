<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Simetris_wa_model extends MY_Model {

    function __construct() {
        parent::__construct();
        $this->db = $this->load->database('simetris_wa', TRUE);
    }

    function addNew($newData) {
        $this->db->insert('outbox', $newData);
        if ($this->db->affected_rows() > 0) {
            return 1;
        } else {
            return 0;
        }
    }

	/* params:
	 * (string) application  : Catatan/Keterangan pesan whatsapp
	 * (string) no_hp        : No HP tujuan
	 *
	 * Return:
	 * (int)    : 1: Terdapat dokumen dalam antrian
	 * (int)    : 0: Tidak terdapat dokumen dalam antrian
	 * (int)    : 2: Parameter tidak lengkap
	 */
	function checkSendedWa($params = array()): int {
		if (!empty($params)) {
			$query = $this->db->query("
				SELECT COUNT(*) AS TOTAL FROM outbox 
				WHERE STATUS=0 
					AND application = '". $params['application'] ."' 
					AND destination = '" . $params['no_hp'] . "' 
					AND DATE(outbox.insertDateTime) = CURRENT_DATE()
			");

			if ($query->num_rows() > 0 && $query->row()->TOTAL > 0) {
				return 1;
			} else {
				return 0;
			}
		} else {
			return 2;
		}
	}
}
