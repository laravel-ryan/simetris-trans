<?php

class MY_Model extends CI_Model {

	public $_rals_kode_hapus = '98';
	protected $db_laporan;
	protected $db_sms;
	protected $db_config;
	
	function __construct() {
		parent::__construct();
	}

	function ora_config($with_password=false) {
		// edited by nanda to get parameters from databse config file
		$ci =& get_instance();
		$hostname = $ci->db->hostname;
		$username = $ci->db->username;
		$password = $ci->db->password;
		$schema   = !empty($ci->db->schema) ? $ci->db->schema : '';
		preg_match('/HOST=(.*)\)/U', $hostname, $host);
		preg_match('/PORT=(.*)\)/U', $hostname, $port);
		preg_match('/service_name=(.*)\)/U', $hostname, $service_name);
		return $db = array(
			'hostname' => $hostname,
			'username' => $username,
			'password' => $with_password ? $password : '*PROTECTED*',
			'schema' => $schema,
			'host' => $host[1] ?? '',
			'port' => $port[1] ?? '',
			'service_name' => $service_name[1] ?? ''
		);
	}

	function ora_connect() {
		// edited by nanda to get parameters from databse config file
		if (!empty($this->db)) {
			$this->db_config = $this->db;
		} else {
			$ci =& get_instance();
			$this->db_config = $ci->db;
		}
		$hostname = $this->db->hostname;
		$username = $this->db->username;
		$password = $this->db->password;
		$schema = !empty($this->db->schema) ? $this->db->schema : '';
		preg_match('/HOST=(.*)\)/U', $hostname, $host);
		preg_match('/service_name=(.*)\)/U', $hostname, $service_name);
		$conn = oci_connect($username, $password, $host[1].'/'.$service_name[1]) or die;
		if ($conn && $schema) {
			$stmt = oci_parse($conn, "ALTER SESSION SET CURRENT_SCHEMA = $schema");
			oci_execute($stmt);
		}
		return $conn;
	}

	function ora_call_procedure($spName, $dataArray, $is_return_array = false) {
		$conn = $this->ora_connect();
		$sql = "BEGIN ";
		$sql .= $spName . "(";

		$jmlArr = count($dataArray);

		$i = 1;
		foreach($dataArray as $key => $val) {
			$sql .= $key;
			if ($jmlArr != $i) {
				$sql .= ", ";
			}
			$i++;
		}
		$sql .= "); ";
		$sql .= " END;";
		$stmt = oci_parse($conn, $sql);
		$v = 1;
		$dataArray2 = $dataArray;
		//if ($spName == 'SP_SESSION')
			//echo '123';
			//print_r($dataArray2);die;
			foreach($dataArray2 as $key => $val) {
			if ($key == ':pUserData') {
				$clob = oci_new_descriptor($conn, OCI_DTYPE_LOB);
				oci_bind_by_name($stmt, $key, $clob, -1, OCI_B_CLOB);
				$pUserData = $val;
			} else {
				oci_bind_by_name($stmt, '' . $key . '', $p[$v], 100000);
			}
			$p[$v] = $val;
			$v++;
			}
	
		if (!empty($pUserData)) 
			$clob->WriteTemporary($pUserData);

		oci_execute($stmt);
		if (!empty($pUserData)) 
			$clob->free();
		if ($is_return_array) {
			return $p;
		} else {
			return $p[$jmlArr];
		}
	}


	/**
	*
	* --------------------------
	* $funcName = nama function
	* $dataArray = parameter yang akan dikirim ke procedure key harus diawali string ':'
	* @ret = return dari function
	* 
	* by nanda
	*/
	function ora_call_function($funcName, $dataArray) {
		$conn = $this->ora_connect();
		$sql = "BEGIN :returnval := ";
		$sql .= $funcName . "(";

		$jmlArr = count($dataArray);

		$i = 1;

		foreach($dataArray as $key => $val) { 
			$sql .= $key;
			if ($jmlArr != $i) {
				$sql .= ", ";
			}
			$i++;
		}
		$sql .= "); ";
		$sql .= " END;";

		$stmt = oci_parse($conn, $sql);
		$v = 1;
		$dataArray2 = $dataArray;
		oci_bind_by_name($stmt, ':returnval', $ret, 10000);
		foreach($dataArray2 as $key => $val) { 
			oci_bind_by_name($stmt, '' . $key . '', $p[$v], 100000);
			$p[$v] = $val;
			$v++;
		}

		oci_execute($stmt);
		return $ret;
	}

	/**
	*
	* --------------------------
	* $seqName = nama sequence
	* @ret = return dari function
	* 
	* by nanda
	*/
	function ora_get_sequence($seqName) {
		$query = $this->db->query("SELECT nextval('".strtolower($seqName)."') AS nextval;");
		$row = $query->row()->nextval;
		return $row;
	}

	/**
	 * PostgreSQL equivalent to ora_get_sequence
	 * $seqName can be 'schema.seq_name' or just 'seq_name'
	 * Returns integer next value or null on failure
	 */
	function pg_get_sequence($seqName) {
		// Use active CodeIgniter DB connection (assumed configured for PostgreSQL)
		// Use query binding to avoid injection; nextval expects a text argument
		$sql = "SELECT nextval(?) AS val";
		$query = $this->db->query($sql, array($seqName));
		if ($query && $query->num_rows() > 0) {
			$row = $query->row();
			if (isset($row->val)) {
				return (int) $row->val;
			}
		}
		return null;
	}

	/**
	*
	* --------------------------
	* $is_char = if true will return 32 CHAR, if false will return as RAW
	* @ret = return dari function
	* 
	* by nanda
	*/
	function ora_get_guid($is_char = true) {
		$conn = $this->ora_connect();
		if ($is_char) {
			$sql = "SELECT RAWTOHEX(SYS_GUID()) FROM DUAL";
		} else {
			$sql = "SELECT SYS_GUID() FROM DUAL";
		}

		$stmt = oci_parse($conn, $sql);

		$ret = '';
		oci_execute($stmt, OCI_DEFAULT);
		while ($row = oci_fetch_row($stmt)) {
			if (!empty($row[0])) {
				$ret = $row[0];
			}
		}
		return $ret;
	}

	/**
	 * PostgreSQL equivalent to ora_get_guid
	 * $hyphen = if true return 36 char (32 + 4 hyphen), if false return 32 char (without hyphen)
	 */
	function pg_get_uuid($hyphen = false) {
		// Use active CodeIgniter DB connection (assumed configured for PostgreSQL)
		if ($hyphen) {
			$sql = "select gen_random_uuid() val";
		} else {
			$sql = "select replace(gen_random_uuid()::text, '-', '') val";
		}
		$query = $this->db->query($sql);
		if ($query && $query->num_rows() > 0) {
			$row = $query->row();
			if (isset($row->val)) {
				return $row->val;
			}
		}
		return null;
	}

	/**
	*
	* --------------------------
	* $fullstring = if true will return full version number as string, if false, will only return major version
	* @ret = return dari function
	* 
	* by nanda
	*/
	function ora_get_server_version($fullstring = false) {
		$conn = $this->ora_connect();
		$server_info = oci_server_version($conn);
		if ($fullstring) {
			// Oracle Database 19c Enterprise Edition Release 19.0.0.0.0 - Production
			$ret = $server_info;
		} else {
			// will return major version only
			$ret = preg_replace('~^.* (\d+)\.\d+\.\d+\.\d+\.\d+.*~s', '\1', $server_info);
		}
		
		return $ret;
	}

	/**
	*
	* --------------------------
	* @ret = array of schemas list
	* 
	* by nanda
	*/
	function ora_get_simrs_schemas() {
		$conn = $this->ora_connect();
		$sql = "SELECT USERNAME FROM SYS.ALL_USERS WHERE USERNAME LIKE 'SIMRS%' ORDER BY USERNAME";

		$stmt = oci_parse($conn, $sql);

		oci_execute($stmt, OCI_DEFAULT);
		$ret = array();
		while ($row = oci_fetch_row($stmt)) {
			foreach($row as $item) {
				$ret[] = $item;
			}
		}
		return $ret;
	}

	/**
	*
	* --------------------------
	* $spName = nama procedure
	* $xmlData = parameter yang akan dikirim ke procedure (dalam bentuk valid XML) harus dalam tipe CLOB
	* $returnArray = array of strings mereturn hasil dari procedure
	*   array('var1','var2','dst');
	* 
	* by nanda
	*/
	function ora_call_procedure_xml($spName, $xmlData, $returnArray = array()) {
		$conn = $this->ora_connect();
		$sql = "BEGIN ";
		$sql .= $spName . "(:xml";
		if(count($returnArray) > 0) {
			foreach ($returnArray as $value) {
				$sql .= ", :".$value." ";
			}
		}
		$sql .= "); ";
		$sql .= " END;";

		$stmt = oci_parse($conn, $sql);
		$clob = oci_new_descriptor($conn, OCI_DTYPE_LOB);
		oci_bind_by_name($stmt, ':xml', $clob, -1, OCI_B_CLOB);
		if(count($returnArray) > 0) {
			$retval = array();
			foreach ($returnArray as $value) {
				oci_bind_by_name($stmt, '' . $value . '', $retval[$value], 40000);
			}
		}
		$clob->WriteTemporary($xmlData);
		$res = oci_execute($stmt);
		$clob->free();
		if(count($returnArray) > 0) {
			return $retval;
		}
		else {
			return $res;
		}
		
	}

	function ora_call_procedure_cursor($spName, $dataArray) {
		$conn = $this->ora_connect();
		$sql = "BEGIN ";
		$sql .= $spName . "(";

		$jmlArr = count($dataArray);

		$i = 1;
		foreach($dataArray as $key=>$val)
		{
			$sql .= $key;
			if ($jmlArr != $i) {
				$sql .= ", ";
			}
			$i++;
		}


		$sql .= "); ";
		$sql .= " END;";

		$stmt = oci_parse($conn, $sql);

		$v = 1;
		$dataArray2 = $dataArray;
		

		foreach($dataArray2 as $key=>$val)
		{
			if ($v < $jmlArr) {
				oci_bind_by_name($stmt, '' . $key . '', $p[$v], 255);
				$p[$v] = $val;
			}
			$v++;
		}

		$cursornya = oci_new_cursor($conn);

		$v = 1;
		$dataArray3 = $dataArray;
		foreach($dataArray2 as $key=>$val)
		{
			if ($v == $jmlArr) {
				oci_bind_by_name($stmt, '' . $key . '', $cursornya, -1, OCI_B_CURSOR);
			}
			$v++;
		}

		oci_execute($stmt);
		oci_execute($cursornya);
		return $cursornya;
		/* while($entry=oci_fetch_array($cursornya, OCI_RETURN_LOBS)){
		print "<pre>";
		print_r($entry['MG_ID']);
		print "</pre>";
		} */
	}


	/* 
	  fungsi untuk mengubah array ke xml
	  by nanda on 2013/09/19

	  @params: array()
	  @return: XML
	  */
	public function arrayToXML($params = array(),$root = 'root') {
		if(is_array($params) && count($params) > 0) {
			// creating object of SimpleXMLElement
			$paramsXML = new SimpleXMLElement("<?xml version=\"1.0\"?><".$root."></".$root.">");

			// function call to convert array to xml
			$this->array_to_xml($params,$paramsXML);

			//saving generated xml file
			$outputXML = $paramsXML->asXML();
			return $outputXML;
		}
		else {
			return false;
		}
		
	}
	public function array_to_xml($params, &$paramsXML) {
		foreach($params as $key => $value) {
			if(is_array($value)) {
				if(!is_numeric($key)){
					$subnode = $paramsXML->addChild("$key");
					$this->array_to_xml($value, $subnode);
				}
				else{
					$subnode = $paramsXML->addChild("item");
					$this->array_to_xml($value, $subnode);
				}
			}
			else {
				$paramsXML->addChild("$key",htmlspecialchars("$value"));
			}
		}
	} // end of arrayToXML function

	/**
	*
	* $options: Values
	* --------------
	* limit                limits the number of returned records
	* offset               how many records to bypass before returning a record (limit required)
	* sortBy               determines which column the sort takes place
	*  array('field' => $direction)   $direction = 'asc'(default) | 'desc'
	*
	* Returns (array of objects)
	* --------------------------
	* @param array $options
	* @return array result()
	* 
	* by nanda
	*/
	public function get_all($table_name, $single = false, $options = array(), $is_or =false, $return_as_array=false) {
		// pagination
		if(!empty($options['limit']) && isset($options['offset']))
			$this->db->limit($options['limit'], $options['offset']);
		else if(!empty($options['limit']))
			$this->db->limit($options['limit']);
		
		// sort
		if(isset($options['sortBy'])) {
			// php7 disabled by nanda php7
			// $this->db->_protect_identifiers = false;
			foreach ($options['sortBy'] as $key => $value) {
				if(is_numeric($key)) {
					$this->db->order_by($value, 'asc', FALSE);
				}
				else {
					$this->db->order_by($key, $value, FALSE);
				}
			}
		}
		$old_identifier = $this->db->_protect_identifiers;
		if(isset($options['identifier'])) {
			$this->db->_protect_identifiers = $options['identifier'];
		}
		
		$method = ($single) ? 'row' : 'result' ;
		$query = $this->db->get($table_name);

		$this->db->_protect_identifiers = $old_identifier;
		if($query->num_rows() == 0)
			return false;
		
		if($single) {
			// return as singular object
			if ($return_as_array) {
				$ret = $query->result_array();
				return $ret[0];
			} else {
				return $query->row(0);
			}
			
		}
		else if($return_as_array){
			// return as array of array
			return $query->result_array();
		}
		else {
			// return as array of object
			return $query->result();
		}
	}
	
	/**
	*
	* $where: Values
	* --------------
	* array('field' => 'condition')
	*  or
	* string
	*
	* $options: Values
	* --------------
	* limit                limits the number of returned records
	* offset               how many records to bypass before returning a record (limit required)
	* sortBy               determines which column the sort takes place
	*  array('field' => $direction)   $direction = 'asc'(default) | 'desc'
	*
	* Returns (array of objects)
	* --------------------------
	* @param array $options
	* @return array result()
	* 
	* by nanda
	*/
	public function get_by($table_name, $where, $single = false, $options = array(), $is_or = false, $return_as_array=false) {
		if(is_array($where)) {
			foreach ($where as $key => $value) {
				if($is_or) {
					$this->db->or_where($key, $value, TRUE);
				}
				else {
					$this->db->where($key, $value, TRUE);
				}
			}
		}
		else {
			$this->db->where($where, NULL, FALSE);
		}
		return $this->get_all($table_name, $single, $options,$is_or,$return_as_array);
	}
	
	public function save($table_name, $record, $where = array()) {
		// insert data
		try {
			if(!$where) {
				$this->db->set($record);
				$this->db->insert($table_name);
				// $primary_key = $this->db->insert_id();
			}
			// update data
			else {
				$this->db->set($record);
				if(is_array($where)) {
					foreach ($where as $key => $value) {
						$this->db->where($key, $value);
					}
				}
				else {
					$this->db->where($where);
				}
				$this->db->update($table_name);
			}
			$res = 1;
		}
		catch(Exception $e) {
			$res = 0;
		}
		
		return $res;
	}
	
	public function delete_item($table_name, $where = array()) {
		if(is_array($where)) {
			foreach ($where as $key => $value) {
				$this->db->where($key, $value);
			}
		}
		else {
			$this->db->where($where);
		}
		
		$this->db->delete($table_name);
	}
	
	public function getIpKomputerUser($ipKomputerUser, $kodeCetakDok) {
		$this->db->from('SET_PRINTER_KOMP');
		$this->db->where('SPRINTA_IPUSER', $ipKomputerUser, TRUE);//PHP7 Nanank 29/04/2020- Tambah parameter escape = TRUE
		$this->db->where('REF_CETAK_DOK_RCDOK_KODE', $kodeCetakDok, TRUE);//PHP7 Nanank 29/04/2020- Tambah parameter escape = TRUE
		$this->db->where('SPRINTA_ISAKTIF', '1');
		$qry = $this->db->get();
		
		if($qry->num_rows() > 0) {
			return $ipKomputerUser;
		} else {
			return '0';
		}
	}

	public function getPrinterName($ipKomputerUser, $kodeCetakDok,$withIpPrinter = false) {
		$sql = "SELECT b.RPRINT_NAMA  FROM SET_PRINTER_KOMP a 
				INNER JOIN REF_PRINTER b ON b.RPRINT_KODE = a.REF_PRINTER_RPRINT_KODE
				WHERE SPRINTA_IPUSER='".$ipKomputerUser."' AND REF_CETAK_DOK_RCDOK_KODE = '".$kodeCetakDok."'";
		$qry = $this->db->query($sql)->row();
		
		if (!empty($qry)) {
			if ($withIpPrinter) {
				return array(
					'ip_printer' => $qry->RPRINT_IPADDR,
					'nama_printer' => $qry->RPRINT_NAMA,
					'kode_printer' => $qry->RPRINT_KODE
					);
			} else {
				return $qry->RPRINT_NAMA;
			}
		}else{
			return '0';
		}
	}

	public function updateLastActivity($userid='') {
        if (!empty($userid)) {
            $this->db->set('MU_LASTACTIVITY', 'SYSDATE', FALSE);
            $this->db->set('MU_IP_LOGIN', $_SERVER['REMOTE_ADDR']);
            $this->db->where('MU_USERID', $userid);
            $this->db->update('MST_USER');
        }
    }
	
	public function getKodePrinterByKodeCetakDok($ipKomputerUser,$kodeCetak,$withIpPrinter = false,$jenis_kelamin = null,$usia = null) {
		$this->db->from('set_printer_komp');
		$this->db->join('ref_cetak_dok', 'set_printer_komp.ref_cetak_dok_rcdok_kode=ref_cetak_dok.rcdok_kode','inner');
		$this->db->join('ref_printer', 'set_printer_komp.ref_printer_rprint_kode=ref_printer.rprint_kode and ref_printer.rprint_isaktif = 1','inner');
		$this->db->where('sprinta_ipuser', $ipKomputerUser, TRUE);//PHP7 Nanank 29/04/2020- Tambah parameter escape = TRUE
		$this->db->where('ref_cetak_dok_rcdok_kode', $kodeCetak, TRUE);//PHP7 Nanank 29/04/2020- Tambah parameter escape = TRUE
                $this->db->where('sprinta_isaktif', '1');
		if ($jenis_kelamin && in_array($jenis_kelamin,array('L','P','A'))) {
			$this->db->where('sprinta_gender', $jenis_kelamin);
		}
		if ($usia && in_array($usia,array('B','D','A'))) {
			$this->db->where('sprinta_usia', $usia);
		}
		$qry = $this->db->get();

		if ($qry->num_rows() > 0) {
			if ($withIpPrinter) {
				return array(
					'ip_printer' => $qry->row(0)->rprint_ipaddr,
					'nama_printer' => $qry->row(0)->rprint_nama,
					'kode_printer' => $qry->row(0)->ref_printer_rprint_kode,
					'instalasi_exclude' => $qry->row(0)->sprinta_mins_kode_ex,
					'jenis_printer' => $qry->row(0)->rprint_peruntukan,
					'tipe_printer' => $qry->row(0)->rprint_jns
					);
			} else {
				return $qry->row(0)->ref_printer_rprint_kode;
			}
			
		} else {
			return '0';
		}
	}

	// Get config db laporan
	// usage for active record: 
	// $this->getDBLaporan();
	// $this->db_laporan->query($sql)
	// @author Nanda Widyatama
	protected function getDBLaporan($namaKoneksi = 'server_laporan') {
		if (defined('SETTING_DB_LAPORAN') && SETTING_DB_LAPORAN == 'config') {
			$this->db_laporan = $this->load->database('db_laporan', TRUE); 
			$this->db_laporan->_protect_identifiers = true;
		} else {
			$dataKoneksi = $this->get_by("SET_OTHER_DB_SERVER","SODBSERV_NAMA_KONEKSI = '".$namaKoneksi."' AND SODBSERV_ISAKTIF = '1'",true);
			if ($dataKoneksi) {
				$hostname = "(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST=$dataKoneksi->SODBSERV_ALAMAT_SERVER)(PORT=$dataKoneksi->SODBSERV_PORT_SERVER))(CONNECT_DATA=(service_name=$dataKoneksi->SODBSERV_NAMA_SERVICE)))";
				$username = $dataKoneksi->SODBSERV_USERNAME;
				$password = $dataKoneksi->SODBSERV_PASSWORD;
				$dbname = $dataKoneksi->SODBSERV_NAMA_DB;
				$dbdriver = $dataKoneksi->SODBSERV_ODBC_KONEKSI;

				$dbLaporan['hostname'] = $hostname;
				$dbLaporan['username'] = $username;
				$dbLaporan['password'] = $password;
				$dbLaporan['database'] = $dbname;
				$dbLaporan['schema'] = $dbname;
				$dbLaporan['dbdriver'] = $dbdriver;
				$dbLaporan['dbprefix'] = "";
				$dbLaporan['pconnect'] = FALSE;
				$dbLaporan['db_debug'] = TRUE;
				$dbLaporan['cache_on'] = FALSE;
				$dbLaporan['cachedir'] = "";
				$dbLaporan['char_set'] = "utf8";
				$dbLaporan['dbcollat'] = "utf8_general_ci";
				$this->db_laporan = $this->load->database($dbLaporan, TRUE); 
				$this->db_laporan->_protect_identifiers = true;
			}
			else {
				// $this->db_laporan = $this->load->database('default', TRUE); 
				echo 'Setting koneksi di database tidak ditemukan';
			}
		}
	}
	// Get config db laporan
	// usage for active record: 
	// $this->getDBLaporan();
	// $this->db_laporan->query($sql)
	// @author Nanda Widyatama
	protected function getDBSMSGateway() {
		$dataKoneksi = $this->get_by("SET_SMS_GATEWAY","SSMSGW_ISAKTIF = '1'",true);
		if ($dataKoneksi) {
			$hostname = $dataKoneksi->SSMSGW_IP;
			$username = $dataKoneksi->SSMSGW_USERNAME;
			$password = $dataKoneksi->SSMSGW_PASS;
			$dbname = $dataKoneksi->SSMSGW_DBNAME;

			$cfg['hostname'] = $hostname;
			$cfg['username'] = $username;
			$cfg['password'] = $password;
			$cfg['database'] = $dbname;
			$cfg['dbdriver'] = 'mysql';
			$cfg['dbprefix'] = "";
			$cfg['pconnect'] = FALSE;
			$cfg['db_debug'] = FALSE;
			$cfg['cache_on'] = FALSE;
			$cfg['cachedir'] = "";
			$cfg['char_set'] = "utf8";
			$cfg['dbcollat'] = "utf8_general_ci";
			$this->db_sms = $this->load->database($cfg, TRUE); 
			$this->db_sms->_protect_identifiers = true;
			return $this->db_sms;
		}
		else {
			echo 'Setting koneksi di database tidak ditemukan';
		}
	}

	public function log_activity($aksi = '', $data = '', $user = '', $modul = '', $aplikasi = '', $ip = '', $issukses = '', $return_id = '', $return_table = '') {
		if (defined('ACTIVITY_LOG_DB') && ACTIVITY_LOG_DB === TRUE || in_array(strtolower($aksi), ACTIVITY_LOG_DB_ACTIONS_FORCED)) {
			$params = array(
			  ':paksi' => $aksi,
			  ':pmodul' => $modul,
			  ':paplikasi' => $aplikasi,
			  ':puser' => $user,
			  ':pipaddress' => $ip,
			  ':pissukses' => $issukses,
			  ':pretid' => $return_id,
			  ':prettable' => $return_table,
			  ':pdata' => $data,
			);
			// $this->activity_model->add_activity($params);
			log_message_custom('log', array($params), false, 'csv', 'activity', 'act');
		}
   }

}

?>