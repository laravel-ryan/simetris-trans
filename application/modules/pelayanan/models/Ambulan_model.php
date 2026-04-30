<?php

class Ambulan_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('postgre', true);
	}


	public function getJenisPelayanan() {
		/*
		 * Get semua pelayanan
		 */
		$this->db->select('mins_kode AS mins_kode, mins_nama AS mins_nama');
		$this->db->from('mst_unit_instalasi');
		$this->db->where('mins_parent', '0');
		$this->db->where('mins_isaktif', '1');
		$this->db->order_by('mins_nama', 'asc');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil data instalasi berdasarkan session user
	 */

	public function getJenisPelayananSession() {
		/*
		 * Get semua pelayanan
		 */
		$isAdmin = $this->session->userdata('isadmin'); //session isAdmin
		$groupUnitIn = $this->session->userdata('group_all_unit'); //get session user include (0101#02) / (010101#02)
		$arrGroupUnitIn = explode('#', $groupUnitIn);
		$this->db->select('mins_kode AS mins_kode, mins_nama AS mins_nama');
		$this->db->from('mst_unit_instalasi');
		$this->db->where('mins_level', '1');
		$this->db->where('mins_isaktif', '1');
		if ($isAdmin == '0') {
			if(count($arrGroupUnitIn) >= 1000){
				$strGroupUnitIn = "";
				foreach ($arrGroupUnitIn as $val) {
					if(empty($strGroupUnitIn)){
						$strGroupUnitIn .= "('insta','".$val."')";
					}else{
						$strGroupUnitIn .= ", ('insta','".$val."')";
					}
				}
				$this->db->where_in("('insta', mins_kode)", $strGroupUnitIn, FALSE);
			}else{
				$this->db->where_in('mins_kode', $arrGroupUnitIn);
			}
		}
		$this->db->order_by('mins_nama', 'ASC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * TIDAK JADI DIGUNAKAN (Session user berubah)
	 * getJenisPelayananSession -> getJenisPelayananSession2
	 */

	function getJenisPelayananSession2() {
		$isAdmin = $this->session->userdata('isadmin'); //session isAdmin
		//$groupUnitIn = '010101#010102#020101#020103'; 
		$groupUnitIn = $this->session->userdata('group_all_unit'); //get session user include (0101#02) / (010101#02)
		//$groupUnitEx = '010103#020102#020104#020201#020202';
		//$groupUnitEx = $this->session->userdata('group_unit_ex'); //get session user exclude (010102#0203#0205#020102)
		if ($isAdmin == '0') {
			$query = $this->db->query("
							SELECT
							mins_kode AS mins_kode, mins_nama AS mins_nama
							FROM MST_UNIT_INSTALASI
							WHERE mins_isaktif ='1'
							AND mins_level = '1'
							AND mins_kode IN(
									SELECT
									MINS_PARENT
									FROM MST_UNIT_INSTALASI
									WHERE MINS_ISAKTIF ='1'
									AND MINS_LEVEL = '2'
									AND MINS_KODE IN(
											SELECT
											MINS_PARENT
											FROM MST_UNIT_INSTALASI
											WHERE MINS_ISAKTIF ='1'
											AND MINS_LEVEL = '3'
											AND MINS_KODE IN(" . str_replace('#', ',', $groupUnitIn) . ")
											)
							)");
		} else {
			$query = $this->db->query("
							SELECT
							MINS_KODE, MINS_NAMA
							FROM MST_UNIT_INSTALASI
							WHERE MINS_ISAKTIF ='1'
							AND MINS_LEVEL = '1'
							");
		}
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil parent dari poli instalasi
	 * TIDAK JADI DIGUNAKAN (Session user berubah)
	 */

	function getSubQueryPoliklinik($pelayanan) {
		$arrDataPeunjang = $this->getKonstantaPenunjang(); //khusus untuk pelayanan penunjang
		$arrKode = $this->getSubQuerySubPoliklinik($pelayanan);
		$this->db->select('mins_parent');
		$this->db->from('mst_unit_instalasi');
		$this->db->where('mins_parent', $pelayanan);
		$this->db->where('mins_level', '2');
		$this->db->where('mins_isaktif', '1');
		if ($pelayanan == '04') {
			$this->db->where_in('MINS_KODE', $arrDataPeunjang);
		}
		$this->db->where_in('MINS_KODE', $arrKode);
		$this->db->order_by('mins_nama', 'ASC');
		$query = $this->db->get();
		$data = array('');
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $value) {
				array_push($data, $value->MINS_PARENT);
			}
		}
		return $data;
	}

	/*
	 * mengambil konstanta untuk pelayanan penunjang
	 */

	function getKonstantaPenunjang() {
		//get konstanta lab penunjang
		$this->db->select('sktbl_value');
		$this->db->from('set_konstanta_tabel');
		$this->db->where('sktbl_nama_var', 'combo_penunjang');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$string_data = $query->row()->SKTBL_VALUE;
			$data = explode('|', $string_data);
			$arr_data = array();
			for ($i = 0; $i < count($data); $i++) {
				array_push($arr_data, substr($data[$i], 0, 4));
			}
			return $arr_data;
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil parent dari sub instalasi
	 * TIDAK JADI DIGUNAKAN (session user berubah)
	 */

	function getSubQuerySubPoliklinik($pelayanan) {
		$groupUnitIn = '010101#010102#020101#020103'; //$this->session->userdata('group_unit');//get session user include (0101#02) / (010101#02)
		$arrGroupUnitIn = explode('#', $groupUnitIn);
		$groupUnitEx = '010103#020102#020104#020201#020202'; //$this->session->userdata('group_unit_ex');//get session user exclude (010102#0203#0205#020102)
		$arrGroupUnitEx = explode('#', $groupUnitEx);
		$this->db->select('A.MINS_PARENT');
		$this->db->from('MST_UNIT_INSTALASI A');
		$this->db->join('MST_UNIT_INSTALASI B', 'B.MINS_KODE = A.MINS_PARENT');
		$this->db->where('B.MINS_PARENT', $pelayanan);
		$this->db->where('A.MINS_LEVEL', '3');
		$this->db->where('A.MINS_ISAKTIF', '1');
		$this->db->where_in('A.MINS_KODE', $arrGroupUnitIn);
		$this->db->where_not_in('A.MINS_KODE', $arrGroupUnitEx);
		$query = $this->db->get();
		$data = array('');
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $value) {
				array_push($data, $value->MINS_PARENT);
			}
		}
		return $data;
	}

	function getKonstantaPoli($varKonstantaTabelSubPoli) {
		//get konstanta lab penunjang
		$this->db->select('sktbl_value');
		$this->db->from('set_konstanta_tabel');
		$this->db->where('sktbl_nama_var', $varKonstantaTabelSubPoli);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$string_data = $query->row()->SKTBL_VALUE;
			$data = explode('|', $string_data);
			$arr_data = array();
			for ($i = 0; $i < count($data); $i++) {
				array_push($arr_data, substr($data[$i], 0, 4));
			}
			return $arr_data;
		} else {
			return NULL;
		}
	}

	function dataInstalasiWoPenunjang() {
		$query = $this->db->query("
			SELECT 
			MUI.MINS_KODE AS KODE,
			MUI.MINS_NAMA AS NAMA
			FROM MST_UNIT_INSTALASI MUI
			WHERE MUI.MINS_ISAKTIF = '1'
			AND MUI.MINS_LEVEL = '2'
			AND MUI.MINS_PARENT = '" . JNS_PLY_PENUNJANG . "'
			AND MUI.MINS_KODE IN(
				SELECT DISTINCT MUI2.MINS_PARENT 
				FROM MST_UNIT_INSTALASI MUI2
				JOIN SET_INSTALASI_PENUNJANG SIP2 ON SIP2.MST_UNIT_INS_MSIN_KODE = MUI2.MINS_KODE
				WHERE MUI2.MINS_ISAKTIF = '1'
				AND SIP2.SIPEN_IS_ALLOW_WO = '1'
			)");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function dataDetailInstalasiWoPenunjang() {
		$query = $this->db->query("
			SELECT DISTINCT MUI2.MINS_KODE AS KODE,
			MUI2.MINS_NAMA AS NAMA
			FROM MST_UNIT_INSTALASI MUI2
			JOIN SET_INSTALASI_PENUNJANG SIP2 ON SIP2.MST_UNIT_INS_MSIN_KODE = MUI2.MINS_KODE
			WHERE MUI2.MINS_ISAKTIF = '1'
			AND SIP2.SIPEN_IS_ALLOW_WO = '1'
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * Get poliklinik berdasarkan jenis pelayanan dengan session user
	 */

	public function getPoliklinikByJenisPelayanan($pelayanan, $varKonstantaTabelSubPoli) {
		if ($varKonstantaTabelSubPoli !== '') {
			if($varKonstantaTabelSubPoli == 'wo_penunjang'){
				$dataPoli = $this->dataInstalasiWoPenunjang();
				$arrDataPoli = array();
				if(!empty($dataPoli)){
					foreach ($dataPoli as $pol) {
						$arrDataPoli[] = $pol->KODE;
					}
				}
			}else{
				$arrDataPoli = $this->getKonstantaPoli($varKonstantaTabelSubPoli); //jika ada settinga khusus terhadap sub poliklinik	
			}
		}
		if ($pelayanan == '04') {
			$arrDataPenunjang = $this->getKonstantaPenunjang(); //khusus untuk penunjang
		}
		// $arrKode = $this->getSubQuerySubPoliklinik($pelayanan);
		$isAdmin = $this->session->userdata('isadmin'); //session isAdmin
		$groupUnitIn = $this->session->userdata('group_all_unit'); //get session user include (0101#02) / (010101#02)
		$arrGroupUnitIn = explode('#', $groupUnitIn);
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->from('mst_unit_instalasi');
		$this->db->where('mins_parent', $pelayanan);
		$this->db->where('mins_level', '2');
		$this->db->where('mins_isaktif', '1');
		if ($varKonstantaTabelSubPoli !== '') {
			$this->db->where_in('MINS_KODE', $arrDataPoli);
		} else {
			if ($pelayanan == '04') {
				$this->db->where_in('MINS_KODE', $arrDataPenunjang); // antisipasi karena sudah digunakan untuk penunjang yang lain
			}
		}
		if ($isAdmin == '0') {
			if(count($arrGroupUnitIn) >= 1000){
				$strGroupUnitIn = "";
				foreach ($arrGroupUnitIn as $val) {
					if(empty($strGroupUnitIn)){
						$strGroupUnitIn .= "('insta','".$val."')";
					}else{
						$strGroupUnitIn .= ", ('insta','".$val."')";
					}
				}
				$this->db->where_in("('insta', MINS_KODE)", $strGroupUnitIn, FALSE);
			}else{
				$this->db->where_in('MINS_KODE', $arrGroupUnitIn);
			}
		}
		$this->db->order_by('mins_nama', 'ASC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * Get poliklinik berdasarkan jenis pelayanan tanpa session user
	 */

	public function getPoliklinikByJenisPelayananAllUser($pelayanan, $varKonstantaTabelSubPoli) {
		if ($varKonstantaTabelSubPoli !== '') {
			$arrDataPoli = $this->getKonstantaPoli($varKonstantaTabelSubPoli); //jika ada settinga khusus terhadap sub poliklinik
		}
		if ($pelayanan == '04') {
			$arrDataPenunjang = $this->getKonstantaPenunjang(); //khusus untuk penunjang
		}
		$this->db->select('A.MINS_KODE, A.MINS_NAMA');
		$this->db->from('MST_UNIT_INSTALASI A');
		$this->db->where('A.MINS_PARENT', $pelayanan);
		$this->db->where('A.MINS_ISAKTIF', '1');
		if ($varKonstantaTabelSubPoli !== '') {
			$this->db->where_in('MINS_KODE', $arrDataPoli);
		} else {
			if ($pelayanan == '04') {
				$this->db->where_in('MINS_KODE', $arrDataPenunjang); // antisipasi karena sudah digunakan untuk penunjang yang lain
			}
		}
		$this->db->order_by('A.MINS_NAMA', 'ASC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * Get sub poliklinik berdasarkan kode poliklinik by session user
	 */

	public function getSubPoliklinikByPoliklinik($poli, $varKonstantaTabelSubPoli) {
		if ($varKonstantaTabelSubPoli !== '') {
			if($varKonstantaTabelSubPoli == 'wo_penunjang'){
				$dataPoli = $this->dataDetailInstalasiWoPenunjang();
				$arrDataSubPoli = array();
				if(!empty($dataPoli)){
					foreach ($dataPoli as $pol) {
						$arrDataSubPoli[] = $pol->KODE;
					}
				}
			}else{
				$arrDataSubPoli = getKonstanta($varKonstantaTabelSubPoli); //jika ada settinga khusus terhadap sub poliklinik	
			}
		}
		$isAdmin = $this->session->userdata('isadmin'); //session isAdmin
		$groupUnitIn = $this->session->userdata('group_all_unit'); //get session user include (0101#02) / (010101#02)
		$arrGroupUnitIn = explode('#', $groupUnitIn);
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->from('mst_unit_instalasi');
		$this->db->where('mins_parent', $poli);
		$this->db->where('mins_level', '3');
		$this->db->where('mins_isaktif', '1');
		if ($isAdmin == '0') {
			if(count($arrGroupUnitIn) >= 1000){
				$strGroupUnitIn = "";
				foreach ($arrGroupUnitIn as $val) {
					if(empty($strGroupUnitIn)){
						$strGroupUnitIn .= "('insta','".$val."')";
					}else{
						$strGroupUnitIn .= ", ('insta','".$val."')";
					}
				}
				$this->db->where_in("('insta', MINS_KODE)", $strGroupUnitIn, FALSE);
			}else{
				$this->db->where_in('MINS_KODE', $arrGroupUnitIn);
			}
		}
		if ($varKonstantaTabelSubPoli !== '') {
			$this->db->where_in('MINS_KODE', $arrDataSubPoli);
		}
		$this->db->order_by('mins_nama', 'ASC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * Get sub poliklinik berdasarkan kode poliklinik tanpa session user
	 */

	public function getSubPoliklinikByPoliklinikAllUser($key, $varKonstantaTabelSubPoli) {
		if ($varKonstantaTabelSubPoli !== '') {
			$arrDataSubPoli = getKonstanta($varKonstantaTabelSubPoli); //jika ada settinga khusus terhadap sub poliklinik
		}
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->from('mst_unit_instalasi');
		$this->db->where('mins_parent', $key);
		$this->db->where('mins_isaktif', '1');
		if ($varKonstantaTabelSubPoli !== '') {
			$this->db->where_in('MINS_KODE', $arrDataSubPoli);
		}
		$this->db->order_by('mins_nama', 'ASC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil kode status kunjungan di set konstanta tabel
	 * $key = kata kunci (nama variable)
	 */

	function getKodeStatusKunjunganInKonstantaTabel($key) {
		$this->db->select('sktbl_value');
		$this->db->from('set_konstanta_tabel');
		$this->db->where('sktbl_nama_tabel', 'REF_STATUS_KUNJ_PASIEN');
		$this->db->where('sktbl_field_tabel', 'RSKPAS_KODE');
		$this->db->where('sktbl_nama_var', $key);

		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return explode('|', $query->row()->sktbl_value);
		} else {
			return array('');
		}
	}

	/*
	 * data option status pembayaran untuk pencarian pasien
	 */

	function getOptionStatusBayarPencarian() {
		$arr = $this->getKodeStatusKunjunganInKonstantaTabel('combo_status_bayar_pencarian_pasien');
		$this->db->select('rskpas_kode, rskpas_nama');
		$this->db->from('ref_status_kunj_pasien');
		$this->db->where('rskpas_isaktif', '1');
		$this->db->where_in('rskpas_kode', $arr);
		$this->db->order_by('rskpas_nama', 'ASC');

		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function getOptionStatusPelayananPencarian() {
		$arr = $this->getKodeStatusKunjunganInKonstantaTabel('combo_status_pelayanan_pencarian_pasien');
		$this->db->select('rskpas_kode, rskpas_nama');
		$this->db->from('ref_status_kunj_pasien');
		$this->db->where('rskpas_isaktif', '1');
		$this->db->where_in('rskpas_kode', $arr);
		$this->db->order_by('rskpas_nama', 'ASC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	public function cariPasien($cari) {
		$isAdmin = $this->session->userdata('isadmin'); //session isAdmin
		$groupUnitIn = $this->session->userdata('group_all_unit'); //get session user include (0101#02) / (010101#02)
		// $stringUnitIn = str_replace('#', "', '", $groupUnitIn);
		// $stringUnitIn = "'" . $stringUnitIn . "'";
		$stringUnitIn = str_replace('#', "'), ('cari', '", $groupUnitIn);
		$stringUnitIn = "('cari', '" . $stringUnitIn . "')";

		$dateLimit = false;
		$addWhere = "";
		$addWhere2 = "";
		$tanggalreg1 = $cari['tgl_awal'];
		$tanggalreg2 = $cari['tgl_akhir'];
		$fungsiRuang = '';
		$addJoin = '';
		if ($cari['akses'] == false) {
			$fungsiRuang = " AND REF_FUNGSI_RUANG_RFR_KODE != '3' ";
		}
		if (!empty($cari['cek_tgl_reg']) && $cari['cek_tgl_reg'] == '1') {
			$dateLimit = true;
			$addWhere .= " AND (to_char(t.TKPAS_TGL_REG, 'YYYY-MM-DD') BETWEEN '" . dateReverse($tanggalreg1) . "' AND '" . dateReverse($tanggalreg2) . "') ";
		}
		if (!empty($cari['cek_no_reg']) && $cari['cek_no_reg'] == '1') {
			$addWhere .= " AND t.TKPAS_NOREG = '" . $cari['no_reg'] . "'";
			$dateLimit = true;
		}
		if (!empty($cari['cek_no_rm']) && $cari['cek_no_rm'] == '1') {
			$addWhere .= " AND p.MPAS_NORM = '" . $cari['no_rm'] . "'";
			$dateLimit = true;
		}
		if (!empty($cari['cek_no_order']) && $cari['cek_no_order'] == '1') {
			$addJoin .= " JOIN TRANS_WO_PENUNJANG two ON two.TRANS_KUNJ_TKPAS_ID_PEN = t.TKPAS_ID
					JOIN TRANS_DET_WO_PENUNJANG tdwo ON tdwo.TRANS_WO_PENUNJANG_TWPEN_ID = two.TWPEN_ID 
					AND (two.TWPEN_NOSAMPLE = '" . $cari['no_order'] . "' OR tdwo.TDWPEN_SAMPLERS = '" . $cari['no_order'] . "') 
					AND ROWNUM = 1 ";
			$dateLimit = true;
		}
		// restored by nanda, digunakan di farmasi
		if (!empty($cari['cek_tgl_reg_num']) && $cari['cek_tgl_reg_num'] == '1') {
			$dateLimit = true;
			$addWhere .= " AND to_char(t.TKPAS_TGL_REG, 'DD-MM-YYYY') BETWEEN '" . $cari['tgl_awal'] . "' AND '" . $cari['tgl_akhir'] . "' ";
		}
		if (!$dateLimit) {
			$addWhere .= " AND t.TKPAS_TGL_REG >= SYSDATE - 31 ";
			//update by arif dateLimit = true jika ada key filter rm/noreg/
		}
		if (!empty($cari['cek_nama']) && $cari['cek_nama'] == '1') {
			$addWhere .= " AND p.MPAS_NAMA like '%" . strtoupper($cari['cari_nama']) . "%'";
		}
		if (!empty($cari['cek_pasien_luar']) && $cari['cek_pasien_luar'] == '1') {
			$addWhere .= " AND t.TKPAS_NOMR like 'x%' AND p.MPAS_NAMA like '" . strtoupper($cari['pasien_luar_nama']) . "%'";
		}
		if (!empty($cari['kode_ruang_rawat']) && $cari['cek_ruang_rawat'] == '1') {
			$addWhere2 .= " AND mr.MSR_KODE = '" . $cari['kode_ruang_rawat'] . "'";
		}
		if (!empty($cari['cek_jenis_pelayanan']) && $cari['cek_jenis_pelayanan'] == '1') {
			$addWhere .= " AND t.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $cari['kode_pelayanan'] . "'";
		}
		if (!empty($cari['cek_poliklinik']) && $cari['cek_poliklinik'] == '1') {
			if (substr($cari['kode_sub_poli'], 0, 2) == JNS_PLY_INAP) {
				$addWhere2 .= " AND mr.MST_UNIT_INST_MINS_KD_REF LIKE '" . $cari['kode_poli'] . "%' ";
			} else {
				$addWhere2 .= " AND mui3.MINS_KODE = '" . $cari['kode_poli'] . "'";
			}
		}
		if (!empty($cari['cek_sub_poliklinik']) && $cari['cek_sub_poliklinik'] == '1') {
			if (substr($cari['kode_sub_poli'], 0, 2) == JNS_PLY_INAP) {
				$addWhere2 .= " AND mr.MST_UNIT_INST_MINS_KD_REF = '" . $cari['kode_sub_poli'] . "'";
			} else {
				$addWhere .= " AND t.MST_UNIT_INSTALASI_MINS_KODE = '" . $cari['kode_sub_poli'] . "'";
			}
		}
		if (!empty($cari['cek_cara_bayar']) && $cari['cek_cara_bayar'] == '1') {
			$addWhere2 .= " AND SUBSTR(rcb.RCB_PARENT,1,1) = '" . $cari['kode_cara_bayar'] . "'";
		}
		if (!empty($cari['from_resep']) && $cari['from_resep'] == 1) {
			$addWhere2 .= " AND mui2.MINS_KODE IN ('01','02','03') AND t.TKPAS_NOMR NOT LIKE 'x%' ";
		} elseif ($isAdmin == '0') {
			if (!empty($cari['kode_pelayanan'])) {
				if ($cari['kode_pelayanan'] == JNS_PLY_INAP) {
					$addWhere2 .= " AND ('cari', mr.MST_UNIT_INST_MINS_KD_REF) IN ($stringUnitIn)";
				} else {
					$addWhere .= " AND ('cari', t.MST_UNIT_INSTALASI_MINS_KODE) IN ($stringUnitIn)";
				}
			} else {
				$addWhere .= " AND ('cari', t.MST_UNIT_INSTALASI_MINS_KODE) IN ($stringUnitIn)";
			}
		}
		if (!empty($cari['cek_status_bayar']) && $cari['cek_status_bayar'] == '1') {
			$addWhere2 .= " AND TSKPU.REF_STATUS_KUNJ_KODE_BYR = '" . $cari['kode_status_bayar'] . "' ";
		}
		if (!empty($cari['cek_status_pelayanan']) && $cari['cek_status_pelayanan'] == '1') {
			$addWhere2 .= " AND TSKPU.REF_STATUS_KUNJ_KODE_PLY = '" . $cari['kode_status_pelayanan'] . "' ";
		}
		if (!empty($cari['varKonstantaTabelSubPoli'])) {//untuk instalasi penunjang (04%) karena harus kirim variable konstanta (instalasi - 6 digit)
			$stringKodeInstalasi = getKonstantaStringQuote($cari['varKonstantaTabelSubPoli']);
			$addWhere .= " AND t.MST_UNIT_INSTALASI_MINS_KODE IN ($stringKodeInstalasi) ";
		}
		if (!empty($cari['is_produk_hasil_manual'])) {
			$addWhere .= " AND t.TKPAS_ID IN(
				SELECT 
				DISTINCT
				TPP.TRANS_KUNJ_PASIEN_TKPAS_ID 
				FROM TRANS_PELAYANAN_PASIEN TPP
				JOIN MST_PRODUK_HASIL_PRIKSA_MANUAL MPROHM 
					ON MPROHM.MST_PRODUK_MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE 
					AND MPROHM.MPHPM_TGL_AWAL <= TPP.TPPAS_TGL_PLY 
					AND MPROHM.MPHPM_TGL_AKHIR >= TPP.TPPAS_TGL_PLY 
					AND MPROHM.MPHPM_ISAKTIF = '1'
				WHERE TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID 
				AND NVL(TPP.TPPAS_STATUS_BATAL, '0') = '0'
			)";
		}
		$addSelect = '';
		if (!empty($cari['varShowStopHariRawat'])) {
			$addSelect = ",(SELECT COUNT(*) FROM TRANS_STOP_HARI_RAWAT WHERE TSHRWT_NOREG = t.TKPAS_NOREG) AS STOP";
		}
		$sql = "SELECT /*+ optimizer_features_enable('11.2.0.4') */ t.*
						,initcap(mui2.MINS_NAMA) AS JENIS_PELAYANAN
						,initcap(mui2.MINS_KODE) AS KODE_JENIS_PELAYANAN
						,initcap(rstp1.RSKPAS_NAMA) AS PELAYANAN
						,CASE 
								WHEN t.REF_JENIS_PELAYANAN_RJPLY_KODE = TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE
										THEN RSKP.RSKPAS_NAMA
								ELSE RSKPU.RSKPAS_NAMA
								END BAYAR
						,(                        
							SELECT
							listagg(l.RCB_KODE ,',') WITHIN GROUP(ORDER BY l.RCB_KODE)
							FROM TRANS_CARA_BAYAR k
							INNER JOIN REF_CARA_BAYAR l ON k.REF_CR_BYR_RCB_KODE = l.RCB_KODE
							WHERE k.TRANS_KUNJ_PASIEN_TKPAS_ID =  t.TKPAS_ID_UTAMA
							GROUP BY k.TRANS_KUNJ_PASIEN_TKPAS_ID
						) AS RCB_KODE
						,(
							SELECT
							listagg(l.RCB_NAMA ,',') WITHIN GROUP(ORDER BY l.RCB_NAMA)
							FROM TRANS_CARA_BAYAR k
							INNER JOIN REF_CARA_BAYAR l ON k.REF_CR_BYR_RCB_KODE = l.RCB_KODE
							WHERE k.TRANS_KUNJ_PASIEN_TKPAS_ID =  t.TKPAS_ID_UTAMA
							GROUP BY k.TRANS_KUNJ_PASIEN_TKPAS_ID
						) AS NAMA_CARA_BAYAR
						,t.MST_PEGAWAI_MPG_KODE
						,mr.MSR_KODE
						,NVL(mr.MSR_NAMA, mui.MINS_NAMA) RUANG_POLI
						,RPM.RPM_NAMA AS PROSEDUR_MASUK
						,CASE
							WHEN tkhc.TKHC_ID IS NOT NULL AND tkhc.TKHC_JENIS_KUNJ = 'KONS' THEN tkhc.TKHC_JENIS_KUNJ
							ELSE tkhc.TKHC_JENIS_KUNJ||' '||tkhc.TKHC_NO_URUT_KUNJ
							END JENIS_KUNJ_HC
						,CASE 
								WHEN mpg.MPG_KODE IS NOT NULL
										THEN (mpg.MPG_GELAR_DEPAN || ' ' || mpg.MPG_NAMA || ' ' || mpg.MPG_GELAR_BELAKANG)
								ELSE t.TKPAS_NAMA_DR
								END AS NAMA_DOKTER
						,tcb2.REF_CR_BYR_RCB_KODE AS RCB_KODE_UTAMA " . $addSelect . "
						,(
							SELECT 
								DISTINCT 
								CASE 
									WHEN t.REF_JENIS_PELAYANAN_RJPLY_KODE = '04' 
									THEN 
										CASE 
											WHEN SUBSTR(two2.MST_UNIT_INSTALASI_MINS_KODE, 1, 4) = '0404' 
											THEN tdwo2.TDWPEN_SAMPLERS 
											ELSE two2.TWPEN_NOSAMPLE 
										END
								END SOD_PA
							FROM TRANS_WO_PENUNJANG two2 
							JOIN TRANS_DET_WO_PENUNJANG tdwo2 ON tdwo2.TRANS_WO_PENUNJANG_TWPEN_ID = two2.TWPEN_ID
							WHERE two2.TRANS_KUNJ_TKPAS_ID_PEN = t.TKPAS_ID
							AND ROWNUM <= 1                        	
						) AS SOD_PA 
				FROM (
					SELECT 
						t.TKPAS_ID
						,t.TKPAS_NOMR
						,t.TKPAS_NOREG
						,t.MST_UNIT_INSTALASI_MINS_KODE
						,t.TKPAS_TGL_REG AS TKPAS_TGL_REG_DATE
						,TO_CHAR(t.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TKPAS_TGL_REG
						,p.MPAS_NORM
						,initcap(p.MPAS_NAMA) AS MPAS_NAMA
						,p.MPAS_TGL_LHR
						,p.MPAS_GENDER
						,p.MPAS_UMUR_PERKIRAAN
						,t.REF_JENIS_PELAYANAN_RJPLY_KODE
						,t.MST_PEGAWAI_MPG_KODE
						,t.TKPAS_NAMA_DR
						,t.TKPAS_ID_UTAMA
						,t.REF_PROSEDUR_MASUK_RPM_KODE
						,d.RGD_NAMA
						,(
							SELECT MAX(TRRWT_ID)
							FROM TRANS_RUANG_RAWAT 
							JOIN MST_RUANG ON MST_RUANG.MSR_KODE = MST_RUANG_MSR_KODE
							WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID
							AND NVL(TRRWT_ISBATAL,'0') = '0'
							$fungsiRuang
						) AS TRRWT_ID
					FROM TRANS_KUNJ_PASIEN t
					$addJoin
					INNER JOIN MST_PASIEN p ON p.MPAS_NORM = t.TKPAS_NOMR 
					LEFT JOIN REF_GOLDAR d ON d.RGD_KODE = p.REF_GOLDAR_RGD_KODE
					WHERE t.TKPAS_ISBATAL = '0'
					$addWhere
				) t  
				LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = t.TKPAS_ID_UTAMA
				LEFT JOIN REF_PROSEDUR_MASUK RPM ON RPM.RPM_KODE = t.REF_PROSEDUR_MASUK_RPM_KODE
				LEFT JOIN MST_UNIT_INSTALASI mui ON mui.MINS_KODE = t.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN MST_UNIT_INSTALASI mui2 ON mui2.MINS_KODE = SUBSTR(t.MST_UNIT_INSTALASI_MINS_KODE, 1, 2)
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TKPU.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU ON RSKPU.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = t.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN REF_STATUS_KUNJ_PASIEN rstp1 ON rstp1.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_PLY
				LEFT JOIN TRANS_RUANG_RAWAT trr3 ON trr3.TRRWT_ID = t.TRRWT_ID
				LEFT JOIN MST_RUANG mr ON mr.MSR_KODE = trr3.MST_RUANG_MSR_KODE
				LEFT JOIN TRANS_CARA_BAYAR tcb2 ON t.TKPAS_ID = tcb2.TRANS_KUNJ_PASIEN_TKPAS_ID AND tcb2.TCBYR_NO_URUT = 1
				LEFT JOIN MST_PEGAWAI mpg ON mpg.MPG_KODE = t.MST_PEGAWAI_MPG_KODE
				LEFT JOIN MST_UNIT_INSTALASI mui3 ON mui3.MINS_KODE = mui.MINS_PARENT
				LEFT JOIN TRANS_KUNJ_HOMECARE tkhc ON tkhc.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID
				WHERE t.TKPAS_ID <> 0 
				$addWhere2
				ORDER BY t.TKPAS_TGL_REG_DATE DESC
			";
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function cariPasien3($cari) {
		$isAdmin = $this->session->userdata('isadmin'); //session isAdmin
		$groupUnitIn = $this->session->userdata('group_all_unit'); //get session user include (0101#02) / (010101#02)
		// $stringUnitIn = str_replace('#', "', '", $groupUnitIn);
		// $stringUnitIn = "'" . $stringUnitIn . "'";
		$stringUnitIn = str_replace('#', "'), ('cari', '", $groupUnitIn);
		$stringUnitIn = "('cari', '" . $stringUnitIn . "')";
		$addWhere = "";
		$addWhereSub = "";
		$tanggalreg1 = $cari['tgl_awal'];
		$tanggalreg2 = $cari['tgl_akhir'];
		$fungsiRuang = '';
		$addJoin = '';
		if ($cari['akses'] == false) {
			$fungsiRuang = " AND REF_FUNGSI_RUANG_RFR_KODE != '3' ";
		}
		if (!empty($cari['cek_tgl_reg']) && $cari['cek_tgl_reg'] == '1') {
			$addWhere .= " AND (to_char(t.TKPAS_TGL_REG, 'YYYY-MM-DD') BETWEEN '" . dateReverse($tanggalreg1) . "' AND '" . dateReverse($tanggalreg2) . "') ";
			$addWhereSub .= " AND (to_char(tkp.TKPAS_TGL_REG, 'YYYY-MM-DD') BETWEEN '" . dateReverse($tanggalreg1) . "' AND '" . dateReverse($tanggalreg2) . "') ";
		}
		// restored by nanda, digunakan di farmasi
		if (!empty($cari['cek_tgl_reg_num']) && $cari['cek_tgl_reg_num'] == '1') {
			$addWhere .= " AND to_char(t.TKPAS_TGL_REG, 'DD-MM-YYYY') BETWEEN '" . $cari['tgl_awal'] . "' AND '" . $cari['tgl_akhir'] . "' ";
		}
		if (!empty($cari['cek_no_reg']) && $cari['cek_no_reg'] == '1') {
			$addWhere .= " AND t.TKPAS_NOREG = '" . $cari['no_reg'] . "'";
			$addWhereSub .= " AND tkp.TKPAS_NOREG = '" . $cari['no_reg'] . "'";
		}
		if (!empty($cari['cek_no_rm']) && $cari['cek_no_rm'] == '1') {
			$addWhere .= " AND p.MPAS_NORM = '" . $cari['no_rm'] . "'";
			$addWhereSub .= " AND tkp.TKPAS_NOMR = '" . $cari['no_rm'] . "'";
		}
		if (!empty($cari['cek_nama']) && $cari['cek_nama'] == '1') {
			$addWhere .= " AND lower(p.MPAS_NAMA) like lower('%" . $cari['cari_nama'] . "%')";
		}
		if (!empty($cari['cek_no_order']) && $cari['cek_no_order'] == '1') {
			$addJoin .= " JOIN TRANS_WO_PENUNJANG two ON two.TRANS_KUNJ_TKPAS_ID_PEN = t.TKPAS_ID
					JOIN TRANS_DET_WO_PENUNJANG tdwo ON tdwo.TRANS_WO_PENUNJANG_TWPEN_ID = two.TWPEN_ID 
					AND (two.TWPEN_NOSAMPLE = '" . $cari['no_order'] . "' OR tdwo.TDWPEN_SAMPLERS = '" . $cari['no_order'] . "') 
					AND ROWNUM = 1 ";
		}
		if (!empty($cari['cek_pasien_luar']) && $cari['cek_pasien_luar'] == '1') {
			$addWhere .= " AND t.TKPAS_NOMR like 'x%' AND p.MPAS_NAMA like '" . $cari['pasien_luar_nama'] . "%'";
		}
		if (!empty($cari['kode_ruang_rawat']) && $cari['cek_ruang_rawat'] == '1') {
			$addWhere .= " AND mr.MSR_KODE = '" . $cari['kode_ruang_rawat'] . "'";
		}
		if (!empty($cari['cek_jenis_pelayanan']) && $cari['cek_jenis_pelayanan'] == '1') {
			$addWhere .= " AND t.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $cari['kode_pelayanan'] . "'";
			$addWhereSub .= " AND tkp.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $cari['kode_pelayanan'] . "'";
		}
		if (!empty($cari['cek_poliklinik']) && $cari['cek_poliklinik'] == '1') {
			if (substr($cari['kode_sub_poli'], 0, 2) == JNS_PLY_INAP) {
				$addWhere .= " AND mr.MST_UNIT_INST_MINS_KD_REF LIKE '" . $cari['kode_poli'] . "%' ";
			} else {
				$addWhere .= " AND mui3.MINS_KODE = '" . $cari['kode_poli'] . "'";
			}
		}
		if (!empty($cari['cek_sub_poliklinik']) && $cari['cek_sub_poliklinik'] == '1') {
			if (substr($cari['kode_sub_poli'], 0, 2) == JNS_PLY_INAP) {
				$addWhere .= " AND mr.MST_UNIT_INST_MINS_KD_REF = '" . $cari['kode_sub_poli'] . "'";
			} else {
				$addWhere .= " AND t.MST_UNIT_INSTALASI_MINS_KODE = '" . $cari['kode_sub_poli'] . "'";
			}
		}
		if (!empty($cari['cek_cara_bayar']) && $cari['cek_cara_bayar'] == '1') {
			$addWhere .= " AND SUBSTR(rcb.RCB_PARENT,1,1) = '" . $cari['kode_cara_bayar'] . "'";
		}
		if (!empty($cari['from_resep']) && $cari['from_resep'] == 1) {
			$addWhere .= " AND mui2.MINS_KODE IN ('01','02','03') AND t.TKPAS_NOMR NOT LIKE 'x%' ";
		} elseif ($isAdmin == '0') {
			if (!empty($cari['kode_pelayanan'])) {
				if ($cari['kode_pelayanan'] == JNS_PLY_INAP) {
					$addWhere .= " AND ('cari', mr.MST_UNIT_INST_MINS_KD_REF) IN ($stringUnitIn)";
				} else {
					$addWhere .= " AND ('cari', t.MST_UNIT_INSTALASI_MINS_KODE) IN ($stringUnitIn)";
				}
			} else {
				$addWhere .= " AND ('cari', t.MST_UNIT_INSTALASI_MINS_KODE) IN ($stringUnitIn)";
			}
		}
		if (!empty($cari['cek_status_bayar']) && $cari['cek_status_bayar'] == '1') {
			$addWhere .= " AND TSKPU.REF_STATUS_KUNJ_KODE_BYR = '" . $cari['kode_status_bayar'] . "' ";
		}
		if (!empty($cari['cek_status_pelayanan']) && $cari['cek_status_pelayanan'] == '1') {
			$addWhere .= " AND TSKPU.REF_STATUS_KUNJ_KODE_PLY = '" . $cari['kode_status_pelayanan'] . "' ";
		}
		if (!empty($cari['varKonstantaTabelSubPoli'])) {//untuk instalasi penunjang (04%) karena harus kirim variable konstanta (instalasi - 6 digit)
			$stringKodeInstalasi = getKonstantaString($cari['varKonstantaTabelSubPoli']);
			$addWhere .= " AND t.MST_UNIT_INSTALASI_MINS_KODE IN ($stringKodeInstalasi) ";
		}
		if (!empty($cari['is_produk_hasil_manual'])) {
			$addWhere .= " AND t.TKPAS_ID IN(
				SELECT 
				DISTINCT
				TPP.TRANS_KUNJ_PASIEN_TKPAS_ID 
				FROM TRANS_PELAYANAN_PASIEN TPP
				JOIN MST_PRODUK_HASIL_PRIKSA_MANUAL MPROHM 
					ON MPROHM.MST_PRODUK_MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE 
					AND MPROHM.MPHPM_TGL_AWAL <= TPP.TPPAS_TGL_PLY 
					AND MPROHM.MPHPM_TGL_AKHIR >= TPP.TPPAS_TGL_PLY 
					AND MPROHM.MPHPM_ISAKTIF = '1'
				WHERE TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID 
				AND NVL(TPP.TPPAS_STATUS_BATAL, '0') = '0'
			)";
		}
		$addSelect = '';
		if (!empty($cari['varShowStopHariRawat'])) {
			$addSelect = ",(SELECT COUNT(*) FROM TRANS_STOP_HARI_RAWAT WHERE TSHRWT_NOREG = t.TKPAS_NOREG) AS STOP";
		}
		$sql = "SELECT  t.TKPAS_ID
						,t.TKPAS_NOREG
						,t.MST_UNIT_INSTALASI_MINS_KODE
						,TO_CHAR(t.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TKPAS_TGL_REG
						,p.MPAS_NORM
						,initcap(p.MPAS_NAMA) AS MPAS_NAMA
						,p.MPAS_TGL_LHR
						,p.MPAS_GENDER
						,p.MPAS_UMUR_PERKIRAAN
						,d.RGD_NAMA
						,initcap(mui2.MINS_NAMA) AS JENIS_PELAYANAN
						,initcap(mui2.MINS_KODE) AS KODE_JENIS_PELAYANAN
						,initcap(rstp1.RSKPAS_NAMA) AS PELAYANAN
						,CASE 
								WHEN t.REF_JENIS_PELAYANAN_RJPLY_KODE = TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE
										THEN RSKP.RSKPAS_NAMA
								ELSE RSKPU.RSKPAS_NAMA
								END BAYAR
						,RCB_KODE
						,NAMA_CARA_BAYAR
						,t.MST_PEGAWAI_MPG_KODE
						,mr.MSR_KODE
						,NVL(mr.MSR_NAMA, mui.MINS_NAMA) RUANG_POLI
						,RPM.RPM_NAMA AS PROSEDUR_MASUK
						,CASE
							WHEN tkhc.TKHC_ID IS NOT NULL AND tkhc.TKHC_JENIS_KUNJ = 'KONS' THEN tkhc.TKHC_JENIS_KUNJ
							ELSE tkhc.TKHC_JENIS_KUNJ||' '||tkhc.TKHC_NO_URUT_KUNJ
							END JENIS_KUNJ_HC
						,CASE 
								WHEN mpg.MPG_KODE IS NOT NULL
										THEN (mpg.MPG_GELAR_DEPAN || ' ' || mpg.MPG_NAMA || ' ' || mpg.MPG_GELAR_BELAKANG)
								ELSE t.TKPAS_NAMA_DR
								END AS NAMA_DOKTER
						,tcb2.REF_CR_BYR_RCB_KODE AS RCB_KODE_UTAMA " . $addSelect . "
						,(
							SELECT 
								DISTINCT 
								CASE 
									WHEN t.REF_JENIS_PELAYANAN_RJPLY_KODE = '04' 
									THEN 
										CASE 
											WHEN SUBSTR(two2.MST_UNIT_INSTALASI_MINS_KODE, 1, 4) = '0404' 
											THEN tdwo2.TDWPEN_SAMPLERS 
											ELSE two2.TWPEN_NOSAMPLE 
										END
								END SOD_PA
							FROM TRANS_WO_PENUNJANG two2 
							JOIN TRANS_DET_WO_PENUNJANG tdwo2 ON tdwo2.TRANS_WO_PENUNJANG_TWPEN_ID = two2.TWPEN_ID
							WHERE two2.TRANS_KUNJ_TKPAS_ID_PEN = t.TKPAS_ID
							AND ROWNUM <= 1                        	
						) AS SOD_PA 
				FROM TRANS_KUNJ_PASIEN t
				$addJoin
				LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = t.TKPAS_ID_UTAMA
				INNER JOIN MST_PASIEN p ON p.MPAS_NORM = t.TKPAS_NOMR
				LEFT JOIN REF_PROSEDUR_MASUK RPM ON RPM.RPM_KODE = t.REF_PROSEDUR_MASUK_RPM_KODE
				LEFT JOIN REF_GOLDAR d ON d.RGD_KODE = p.REF_GOLDAR_RGD_KODE
				LEFT JOIN MST_UNIT_INSTALASI mui ON mui.MINS_KODE = t.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN MST_UNIT_INSTALASI mui2 ON mui2.MINS_KODE = SUBSTR(t.MST_UNIT_INSTALASI_MINS_KODE, 1, 2)
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TKPU.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU ON RSKPU.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = t.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN REF_STATUS_KUNJ_PASIEN rstp1 ON rstp1.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_PLY
				LEFT JOIN TRANS_RUANG_RAWAT trr3 ON trr3.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID
				LEFT JOIN MST_RUANG mr ON mr.MSR_KODE = trr3.MST_RUANG_MSR_KODE
				LEFT JOIN (
						SELECT tcb.TRANS_KUNJ_PASIEN_TKPAS_ID
								,listagg(b.RCB_NAMA, ', ') WITHIN
						GROUP (
										ORDER BY b.RCB_NAMA
										) NAMA_CARA_BAYAR
								,listagg(b.RCB_KODE, ', ') WITHIN
						GROUP (
										ORDER BY b.RCB_KODE
										) RCB_KODE
						FROM TRANS_CARA_BAYAR tcb
						INNER JOIN REF_CARA_BAYAR b ON tcb.REF_CR_BYR_RCB_KODE = b.RCB_KODE
						JOIN TRANS_KUNJ_PASIEN tkp ON tkp.TKPAS_ID = tcb.TRANS_KUNJ_PASIEN_TKPAS_ID
						WHERE tkp.TKPAS_ISBATAL = '0'
						" . $addWhereSub . "
						GROUP BY tcb.TRANS_KUNJ_PASIEN_TKPAS_ID
						) tcb ON t.TKPAS_ID_UTAMA = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
				LEFT JOIN TRANS_CARA_BAYAR tcb2 ON t.TKPAS_ID = tcb2.TRANS_KUNJ_PASIEN_TKPAS_ID
						AND tcb2.TCBYR_NO_URUT = 1
				LEFT JOIN MST_PEGAWAI mpg ON mpg.MPG_KODE = t.MST_PEGAWAI_MPG_KODE
				LEFT JOIN MST_UNIT_INSTALASI mui3 ON mui3.MINS_KODE = mui.MINS_PARENT
				LEFT JOIN TRANS_KUNJ_HOMECARE tkhc ON tkhc.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID                  
				WHERE t.TKPAS_ID <> 0 
				AND NVL(t.TKPAS_ISBATAL, '0') = '0'
				AND NVL(trr3.TRRWT_ID, 0) = (
						SELECT NVL(MAX(TRRWT_ID),0)
						FROM TRANS_RUANG_RAWAT 
						JOIN MST_RUANG ON MST_RUANG.MSR_KODE = MST_RUANG_MSR_KODE
						WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID
						AND NVL(TRRWT_ISBATAL,'0') = '0'
						$fungsiRuang
					)
				$addWhere
				ORDER BY t.TKPAS_TGL_REG DESC
			";
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil semua data nomer polisi
	 */

	public function getAmbulan() {
		$this->db->select('MAMBUL_KODE, MAMBUL_NOPOL');
		$this->db->where('mambul_isaktif', '1');
		$data = $this->db->get('MST_AMBULANCE');
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil semua data kota kecamatan tujuan ambulan
	 */

	public function getKotaKec($key, $statusKota) {
		$this->db->select('MKTAMBUL_KODE, MKTAMBUL_NAMA_TUJUAN');
		$this->db->where('mktambul_isaktif', '1');
		$this->db->where('mktambul_is_dlm_kota', $statusKota);
		$this->db->like('LOWER(MKTAMBUL_NAMA_TUJUAN)', $key);
		$data = $this->db->get('MST_KOTA_TUJUAN_AMBULANCE');
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function dataOneKotaByStatusKota($statusKota) {
		$this->db->select('MKTAMBUL_KODE, MKTAMBUL_NAMA_TUJUAN');
		$this->db->where('mktambul_isaktif', '1');
		$this->db->where('mktambul_is_dlm_kota', $statusKota);
		$data = $this->db->get('MST_KOTA_TUJUAN_AMBULANCE');
		if ($data->num_rows() > 0) {
			return $data->row();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil kota tujuan
	 */

	public function getKmKotaTujuanAmbulan($kode) {
		$this->db->select('mktambul_jml_km');
		$this->db->where('mktambul_kode', $kode);
		$data = $this->db->get('MST_KOTA_TUJUAN_AMBULANCE');
		if ($data->num_rows() > 0) {
			return $data->row();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil kota kecamatan
	 */

	public function getKecamatanByKobaKab($kode) {
		/*
		 * mengambil data kecamatan berdasrkan kode kota kab
		 */
		$this->db->select('RKC_KODE, RKC_NAMA');
		$this->db->where('rkc_isaktif', '1');
		$this->db->where('ref_kotakab_rko_kode', $kode);
		$data = $this->db->get('REF_KECAMATAN');
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	/*
	 * proses simpan data ambulan
	 */

	public function insertAmbulan($new_pelayanan, $new_ambulan, $tanggal_berangkat, $tanggal_kembali, $tanggal_transaksi) {
		$this->db->trans_begin();
		$this->db->set('tppas_id', 'SC_TRANS_PLY_PASIEN.nextval', FALSE);
		$this->db->set('tppas_insertdate', 'SYSDATE', FALSE);
		$this->db->set('tppas_lastupdate', 'SYSDATE', FALSE);
		$this->db->set('tppas_tgl_ply', "to_date('$tanggal_transaksi', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
		$this->db->insert('trans_pelayanan_pasien', $new_pelayanan);
		$id_pelayanan = NULL;
		$id_ambulan = NULL;
		if ($this->db->affected_rows() > 0) {
			$id_pelayanan = TRUE;
			$this->db->set('tambul_id', 'SC_TRANS_AMBULANCE.nextval', FALSE);
			$this->db->set('tambul_insertdate', 'SYSDATE', FALSE);
			$this->db->set('tambul_lastupdate', 'SYSDATE', FALSE);
			$this->db->set('tambul_waktu_berangkat', "to_date('$tanggal_berangkat', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
			$this->db->set('tambul_waktu_kembali', "to_date('$tanggal_kembali', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
			$this->db->set('tambul_tgl_transaksi', "to_date('$tanggal_transaksi', 'dd-mm-yyyy hh24:mi:ss')", FALSE);
			$this->db->set('trn_ply_pasien_tppas_id', 'SC_TRANS_PLY_PASIEN.currval', FALSE);
			$this->db->insert('trans_ambulance', $new_ambulan);
			if ($this->db->affected_rows() > 0) {
				$id_ambulan = TRUE;
			}
		}
		if ($this->db->trans_status() === FALSE && $id_ambulan == NULL && $id_pelayanan == NULL) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	/*
	 * ambil data ambulan berdasrkan no registrasi
	 */

	public function getAmbulanByNoReg($no_reg) {
		$this->db->select("A.TAMBUL_ID, TO_CHAR(A.TAMBUL_WAKTU_BERANGKAT, 'DD-MM-YYYY HH24:MI:SS') TAMBUL_WAKTU_BERANGKAT, TO_CHAR(A.TAMBUL_WAKTU_KEMBALI, 'DD-MM-YYYY HH24:MI:SS') TAMBUL_WAKTU_KEMBALI", FALSE);
		$this->db->select("A.TAMBUL_IS_JENAZAH, A.TAMBUL_IS_DLM_KOTA, A.TAMBUL_IS_AIRPORT, A.TAMBUL_PEMAKAIAN, A.TAMBUL_ISBATAL, A.REF_ALASAN_RALS_KODE, A.TAMBUL_USERUPDATE, A.TAMBUL_KET_BATAL", FALSE);
		$this->db->select("B.TPPAS_HARGA TARIF", FALSE);
		$this->db->select("C.MAMBUL_NOPOL", FALSE);;
		$this->db->select("D.MKTAMBUL_JML_KM + A.TAMBUL_KM KM", FALSE);
		$this->db->select("E.RALS_NAMA", FALSE);
		$this->db->from('TRANS_AMBULANCE A');
		$this->db->join('TRANS_PELAYANAN_PASIEN B', 'B.TPPAS_ID = A.TRN_PLY_PASIEN_TPPAS_ID');
		$this->db->join('MST_AMBULANCE C', 'C.MAMBUL_KODE = A.MST_AMBULANCE_MAMBUL_KODE', 'LEFT');
		$this->db->join('MST_KOTA_TUJUAN_AMBULANCE D', 'D.MKTAMBUL_KODE=A.MST_KT_TJN_AMB_MKTAMBUL_KODE', 'LEFT');
		$this->db->join('REF_ALASAN E', 'E.RALS_KODE=A.REF_ALASAN_RALS_KODE', 'LEFT');
		$this->db->where('A.TAMBUL_NOREG', $no_reg);
		$this->db->order_by('A.TAMBUL_WAKTU_BERANGKAT', 'DESC');
		$data = $this->db->get();
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	/*
	 * ambil 1 data ambulan berdasarkan ID data ambulan
	 */

	public function getAmbulanById($id) {
		$data = $this->db->query("
				SELECT 
				A.TAMBUL_ID,
				TO_CHAR(A.TAMBUL_TGL_TRANSAKSI, 'DD-MM-YYYY HH24:MI:SS') WAKTU_TRANSAKSI,
				TO_CHAR(A.TAMBUL_WAKTU_BERANGKAT, 'DD-MM-YYYY HH24:MI:SS') WAKTU_BERANGKAT,
				TO_CHAR(A.TAMBUL_WAKTU_KEMBALI, 'DD-MM-YYYY HH24:MI:SS') WAKTU_KEMBALI,
				A.MST_AMBULANCE_MAMBUL_KODE,
				A.TAMBUL_IS_JENAZAH,
				A.TAMBUL_IS_DARURAT,
				INITCAP(A.TAMBUL_NAMA_DRIVER) TAMBUL_NAMA_DRIVER,
				A.TAMBUL_IS_AIRPORT,
				A.TAMBUL_IS_DLM_KOTA,
				A.MST_KT_TJN_AMB_MKTAMBUL_KODE,
				A.TAMBUL_ALAMAT,
				A.TAMBUL_PEMAKAIAN,
				A.TAMBUL_KM,
				A.TAMBUL_JML_PERAWAT,
				A.TAMBUL_JML_DOKTER,
				A.TAMBUL_JML_DOKTERSP,
				A.TAMBUL_ISBATAL,
				A.REF_ALASAN_RALS_KODE,
				A.TAMBUL_KET_BATAL,
				A.MST_SPR_AMBUL_MSAMBUL_KODE,
				B.MKTAMBUL_NAMA_TUJUAN,
				B.MKTAMBUL_JML_KM,
				A.TAMBUL_STATUS_RUJUKAN,
				A.MST_PPKRS_MPPKRS_KODE,
				A.TAMBUL_NAMA_RS
				FROM TRANS_AMBULANCE A
				LEFT JOIN MST_KOTA_TUJUAN_AMBULANCE B ON B.MKTAMBUL_KODE = A.MST_KT_TJN_AMB_MKTAMBUL_KODE
				WHERE A.TAMBUL_ID = '$id'            
				");
		if ($data->num_rows() > 0) {
			return $data->row();
		} else {
			return NULL;
		}
	}

	/*
	 * proses update/pembatalan ambulan dan pelayanan
	 */

	public function updateAmbulan($id, $new_ambulan, $idPly, $new_pelayanan) {
		$this->db->trans_begin();
		$status = TRUE;
		if (!empty($new_ambulan['TAMBUL_ISBATAL'])) {
			$this->db->set('tambul_bataldate', 'SYSDATE', FALSE);
		} else {
			$this->db->set('tambul_lastupdate', 'SYSDATE', FALSE);
		}
		$this->db->where('tambul_id', $id);
		$this->db->update('trans_ambulance', $new_ambulan);
		if ($this->db->affected_rows() < 1) {
			$status = FALSE;
		}


		if (!empty($new_pelayanan['TPPAS_STATUS_BATAL'])) {
			$this->db->set('tppas_bataldate', 'SYSDATE', FALSE);
		} else {
			$this->db->set('tppas_lastupdate', 'SYSDATE', FALSE);
		}
		$this->db->where('tppas_id', $idPly);
		$this->db->update('trans_pelayanan_pasien', $new_pelayanan);
		if ($this->db->affected_rows() < 1) {
			$status = FALSE;
		}
		if ($this->db->trans_status() === FALSE || $status == FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	/*
	 * mengembalikan 1 jika AC / 0 jika tika AC
	 * berdasarkan kode mobil
	 */

	public function getIsAcAmbulan($kode) {
		$this->db->select('mambul_isac');
		$this->db->from('mst_ambulance');
		$this->db->where('mambul_kode', $kode);
		$data = $this->db->get();
		if ($data->num_rows() > 0) {
			if ($data->row()->MAMBUL_ISAC == '1') {
				return '1';
			} else {
				return '0';
			}
		} else {
			return NULL;
		}
	}

	/*
	 * mengembalikan kode produk berdasarkan
	 */

	public function getKodeProdukMapAutoTarif($jenis_pasien, $jenis_layanan, $jenis_ambulan, $isRujukan) {
		$this->db->select('mst_produk_mpro_kode');
		$this->db->from('map_autotarif_ambulance');
		$this->db->where('maambul_jns_pasien', $jenis_pasien);
		$this->db->where('maambul_jns_layan', $jenis_layanan);
		$this->db->where('maambul_jns_ambulance', $jenis_ambulan);
		$this->db->where('maambul_is_rujukan', $isRujukan);
		$this->db->where('maambul_isaktif', '1');
		$data = $this->db->get();
		if ($data->num_rows() > 0) {
			return $data->row()->MST_PRODUK_MPRO_KODE;
		} else {
			return NULL;
		}
	}

	/*
	 * ambil data tarif ambulan
	 */

	public function getTarifAmbulanByProduk($kode_produk, $IdKunj) {
		$query = $this->db->query("
			SELECT
			CASE WHEN A.TKPAS_NOREG_ASAL IS NULL THEN TO_CHAR(A.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') ELSE TO_CHAR(B.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') END WAKTU
			FROM TRANS_KUNJ_PASIEN A
			LEFT JOIN TRANS_KUNJ_PASIEN B ON B.TKPAS_NOREG = A.TKPAS_NOREG_ASAL
			WHERE A.TKPAS_ID = '$IdKunj'
		");
		if ($query->num_rows() > 0) {
			$waktu = $query->row()->WAKTU;
			$this->db->select('*');
			$this->db->from('mst_tarif_ambulance');
			$this->db->where('mst_produk_mpro_kode', $kode_produk);
			$this->db->where("(TO_DATE('$waktu', 'DD-MM-YYYY HH24:MI:SS') >= MTRFAMB_TGL_AWAL AND TO_DATE('$waktu', 'DD-MM-YYYY HH24:MI:SS') <= MTRFAMB_TGL_AKHIR)");
			$data = $this->db->get();
			if ($data->num_rows() > 0) {
				return $data->row();
			} else {
				return NULL;
			}
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil unit instalasi dari tabel trans kunjungan 
	 * berdasarkan id kunjungan
	 */

	public function getUnitInstalasiByIdKunj($id_kunj) {
		$this->db->select('mst_unit_instalasi_mins_kode');
		$this->db->from('trans_kunj_pasien');
		$this->db->where('tkpas_id', $id_kunj);
		$data = $this->db->get();
		if ($data->num_rows() > 0) {
			return $data->row()->MST_UNIT_INSTALASI_MINS_KODE;
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil ID TRANS RUANG RAWAT dari tabel trans ruang rawat
	 * berdasarkan id kunjungan
	 */

	public function getIdRawatByIdKunj($idKunj, $waktu) {
		$query = $this->db->query("
			SELECT 
			A.TKPAS_NOREG NOREG,
			A.MST_UNIT_INSTALASI_MINS_KODE INSTALASI,
			A.REF_JENIS_PELAYANAN_RJPLY_KODE KODE_PLY,
			B.TRRWT_ID ID_RUANG_RAWAT,
			B.REF_KELAS_RKLS_KODE KODE_KELAS
			FROM TRANS_KUNJ_PASIEN A
			LEFT JOIN TRANS_RUANG_RAWAT B ON B.TRANS_KUNJ_PASIEN_TKPAS_ID = A.TKPAS_ID
			WHERE A.TKPAS_ID = '$idKunj'
			AND (B.TRRWT_ISBATAL = '0' OR B.TRRWT_ISBATAL IS NULL)
			AND TO_CHAR(B.TRRWT_TGL_MASUK, 'YYYY-MM-DD HH24:MI:SS') <= '$waktu'
			ORDER BY B.TRRWT_ID DESC
			");
		if ($query->num_rows() > 0) {
			return $query->row()->ID_RUANG_RAWAT;
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil kode status bayar
	 */

	public function getStatusBayarByNoReg($no_reg) {
		$this->db->select('ref_status_kunj_kode_byr');
		$this->db->where('tskpas_noreg', $no_reg);
		$query = $this->db->get('TRANS_STATUS_KUNJ_PASIEN');
		if ($query->num_rows() > 0) {
			return $query->row()->REF_STATUS_KUNJ_KODE_BYR;
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil status pasien IRD dan IRNA
	 * true jika ya (ird/irna)
	 * false jika tidak
	 */

	public function getStatusIrnaIrd($no_reg) {
		$arr_instalasi = array('02', '03');
		$this->db->where('tkpas_noreg', $no_reg);
		$this->db->where_in('REF_JENIS_PELAYANAN_RJPLY_KODE', $arr_instalasi);
		$query = $this->db->get('TRANS_KUNJ_PASIEN');
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/*
	 * ambil data sopir untuk ambulan
	 */

	function dataSopirAmbulan() {
		$query = $this->db->query("
				SELECT 
				MSAMBUL_KODE, INITCAP(MSAMBUL_NAMA) MSAMBUL_NAMA
				FROM MST_SOPIR_AMBULANCE 
				WHERE MSAMBUL_ISAKTIF = '1'
				ORDER BY MSAMBUL_NAMA ASC        
				");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * ambil data kunjungan pasien
	 */

	function dataPasienKunjungaByTKPAS($tkpasID) {
		$query = $this->db->query("
						SELECT 
						A.TKPAS_ID,
						A.TKPAS_NOREG,
						TO_CHAR(A.TKPAS_TGL_REG, 'DD-MM-YYYY') TGL_REG,
						TO_CHAR(A.TKPAS_TGL_REG, 'HH24:MI:SS') JAM_REG,
						B.MPAS_NORM,
						INITCAP(B.MPAS_NAMA) MPAS_NAMA,
						TO_CHAR(B.MPAS_TGL_LHR, 'DD-MM-YYYY') TGL_LAHIR,
						TRUNC (( (TRUNC (SYSDATE) - TRUNC (B.MPAS_TGL_LHR)) / 365.25),0) UMUR,
						UPPER(B.MPAS_GENDER) MPAS_GENDER,
						INITCAP(B.MPAS_ALAMAT) MPAS_ALAMAT,
						(INITCAP(B.MPAS_ALAMAT) ||
							(CASE WHEN NVL(TRIM(B.MPAS_RT),'x') = 'x' THEN '' ELSE (' RT ' | |B.MPAS_RT || 
								(CASE WHEN NVL(TRIM(B.MPAS_RW),'y') = 'y' THEN '' ELSE ('/' || B.MPAS_RW) END)) 
							END) ||
							(CASE WHEN B.REF_KELURAHAN_RKL_KODE IS NULL THEN '' 
									ELSE (' ' || (SELECT INITCAP(RKL_NAMA) FROM REF_KELURAHAN WHERE RKL_KODE=B.REF_KELURAHAN_RKL_KODE)) 
							END) ||
							(CASE WHEN B.REF_KECAMATAN_RKC_KODE IS NULL THEN '' 
									ELSE (' ' || (SELECT INITCAP(RKC_NAMA) FROM REF_KECAMATAN WHERE RKC_KODE=B.REF_KECAMATAN_RKC_KODE)) 
							END) ||
							(CASE WHEN B.REF_KOTAKAB_RKO_KODE IS NULL THEN '' 
									ELSE (' ' || (SELECT INITCAP(RKO_NAMA) FROM REF_KOTAKAB WHERE RKO_KODE=B.REF_KOTAKAB_RKO_KODE)) 
							END) ||
							(CASE WHEN B.REF_PROPINSI_RPR_KODE  IS NULL THEN '' 
									ELSE (' ' || (SELECT INITCAP(RPR_NAMA) FROM REF_PROPINSI WHERE RPR_KODE=B.REF_PROPINSI_RPR_KODE)) 
							END) 
						) AS ALAMAT_LENGKAP,
						UPPER(C.RGD_NAMA) GOLDAR,
						D.CARA_BAYAR,
						G.MKRWT_NAMA,
						H.MBRWT_NO,
						NVL(F.MSR_NAMA, J.MINS_NAMA) POLI,
						NVL(I.RKLS_NAMA, K.RKLS_NAMA) KELAS
						FROM TRANS_KUNJ_PASIEN A
						LEFT JOIN MST_PASIEN B ON B.MPAS_NORM = A.TKPAS_NOMR
						LEFT JOIN REF_GOLDAR C ON C.RGD_KODE = B.REF_GOLDAR_RGD_KODE
						LEFT JOIN (
								SELECT 
								TRANS_KUNJ_PASIEN_TKPAS_ID,
								LISTAGG(Y.RCB_NAMA, ', ') WITHIN GROUP(ORDER BY Y.RCB_NAMA) CARA_BAYAR
								FROM TRANS_CARA_BAYAR X
								INNER JOIN REF_CARA_BAYAR Y ON Y.RCB_KODE = X.REF_CR_BYR_RCB_KODE
								GROUP BY X.TRANS_KUNJ_PASIEN_TKPAS_ID
						)D ON D.TRANS_KUNJ_PASIEN_TKPAS_ID = A.TKPAS_ID
						LEFT JOIN TRANS_RUANG_RAWAT E ON E.TRANS_KUNJ_PASIEN_TKPAS_ID = A.TKPAS_ID
						LEFT JOIN MST_RUANG F ON F.MSR_KODE = E.MST_RUANG_MSR_KODE
						LEFT JOIN MST_KAMAR_RAWAT G ON G.MKRWT_KODE = E.MST_KMR_RWT_MKRWT_KODE
						LEFT JOIN MST_BED_RWT H ON H.MBRWT_KODE = E.MST_BED_RWT_MBRWT_KODE
						LEFT JOIN REF_KELAS I ON I.RKLS_KODE = E.REF_KELAS_RKLS_KODE
						LEFT JOIN MST_UNIT_INSTALASI J ON J.MINS_KODE = A.MST_UNIT_INSTALASI_MINS_KODE 
						LEFT JOIN REF_KELAS K ON K.RKLS_KODE = A.REF_KELAS_RKLS_KODE 
						WHERE A.TKPAS_ID = '$tkpasID'
						AND NVL(E.TRRWT_ID, 0) = (
								SELECT NVL(MAX(Z.TRRWT_ID), 0) 
								FROM TRANS_RUANG_RAWAT Z 
								WHERE Z.TRANS_KUNJ_PASIEN_TKPAS_ID = A.TKPAS_ID
								AND (Z.TRRWT_ISBATAL IS NULL OR Z.TRRWT_ISBATAL = '0')
						)               
				");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil data amulan untuk proses update
	 */

	function getDataUdateAmbulan($idAmbulan) {
		$query = $this->db->query("
					SELECT 
					A.TAMBUL_ID ID_AMBULAN,
					A.TRANS_KUNJ_PASIEN_TKPAS_ID ID_KUNJ,
					TO_CHAR(A.TAMBUL_WAKTU_BERANGKAT, 'DD-MM-YYYY') TGL_BERANGKAT,
					TO_CHAR(A.TAMBUL_WAKTU_KEMBALI, 'DD-MM-YYYY') TGL_KEMBALI,
					A.MST_AMBULANCE_MAMBUL_KODE KODE_AMBULAN,
					A.TAMBUL_IS_JENAZAH IS_JENAZAH,
					A.TAMBUL_IS_DARURAT IS_DARURAT,
					A.TAMBUL_IS_AIRPORT IS_AIRPORT,
					A.TAMBUL_IS_DLM_KOTA IS_DLM_KOTA,
					A.TRN_PLY_PASIEN_TPPAS_ID ID_PLY,
					B.MKTAMBUL_JML_KM KM_DASAR,
					A.TAMBUL_STATUS_RUJUKAN,
					CASE WHEN A.TAMBUL_STATUS_RUJUKAN = '1' OR A.TAMBUL_STATUS_RUJUKAN = '2' THEN '1' ELSE '0' END IS_RUJUKAN
					FROM TRANS_AMBULANCE A
					LEFT JOIN MST_KOTA_TUJUAN_AMBULANCE B ON B.MKTAMBUL_KODE = A.MST_KT_TJN_AMB_MKTAMBUL_KODE
					WHERE A.TAMBUL_ID = '$idAmbulan'
				");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	public function cariPasienCheckout($cari) {
		$isAdmin = $this->session->userdata('isadmin'); //session isAdmin
		$groupUnitIn = $this->session->userdata('group_all_unit'); //get session user include (0101#02) / (010101#02)
		// $stringUnitIn = str_replace('#', "', '", $groupUnitIn);
		// $stringUnitIn = "'" . $stringUnitIn . "'";
		$stringUnitIn = str_replace('#', "'), ('cari', '", $groupUnitIn);
		$stringUnitIn = "('cari', '" . $stringUnitIn . "')";
		$addWhere = $checkout = "";
		$tanggalreg1 = $cari['tgl_awal'];
		$tanggalreg2 = $cari['tgl_akhir'];

		if (!empty($cari['cek_tgl_reg']) && $cari['cek_tgl_reg'] == '1') {
			$addWhere .= " AND (to_char(TKPAS_TGL_REG, 'YYYY-MM-DD') BETWEEN '" . dateReverse($tanggalreg1) . "' AND '" . dateReverse($tanggalreg2) . "') ";
		}
		// restored by nanda, digunakan di farmasi
		if (!empty($cari['cek_tgl_reg_num']) && $cari['cek_tgl_reg_num'] == '1') {
			$addWhere .= " AND to_char(TKPAS_TGL_REG, 'DD-MM-YYYY') BETWEEN '" . $cari['tgl_awal'] . "' AND '" . $cari['tgl_akhir'] . "' ";
		}
		if ($cari['cek_no_reg'] == '1') {
			$addWhere .= " AND t.TKPAS_NOREG like '%" . $cari['no_reg'] . "%'";
		}
		if ($cari['cek_no_rm'] == '1') {
			$addWhere .= " AND p.MPAS_NORM like '%" . $cari['no_rm'] . "%'";  //= '" . $cari['no_rm'] . "'";
		}
		if ($cari['cek_nama'] == '1') {
			$addWhere .= " AND lower(p.MPAS_NAMA) like lower('%" . $cari['cari_nama'] . "%')";
		}
		if (!empty($cari['cek_pasien_luar']) && $cari['cek_pasien_luar'] == '1') {
			$addWhere .= " AND t.TKPAS_NOMR like 'x%' AND p.MPAS_NAMA like '" . $cari['pasien_luar_nama'] . "%' ";
		}
		if (!empty($cari['cek_ruang_rawat']) && $cari['cek_ruang_rawat'] == '1') {
			$addWhere .= " AND mr.MSR_KODE = '" . $cari['kode_ruang_rawat'] . "'";
		}
		if (!empty($cari['cek_jenis_pelayanan']) && $cari['cek_jenis_pelayanan'] == '1') {
			$addWhere .= " AND t.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $cari['kode_pelayanan'] . "'";
		}
		if (!empty($cari['cek_poliklinik']) && $cari['cek_poliklinik'] == '1') {
			$addWhere .= " AND mr.MST_UNIT_INSTALASI_MINS_KODE = '" . $cari['kode_poli'] . "'";
		}
		if (!empty($cari['cek_sub_poliklinik']) && $cari['cek_sub_poliklinik'] == '1') {
			$addWhere .= " AND trr.MST_RUANG_MSR_KODE = '" . $cari['kode_sub_poli'] . "'";
		}
		if (!empty($cari['cek_cara_bayar']) && $cari['cek_cara_bayar'] == '1') {
			$addWhere .= " AND SUBSTR(rcb.RCB_PARENT,1,1) = '" . $cari['kode_cara_bayar'] . "'";
		}
		if (!empty($cari['from_resep']) && $cari['from_resep'] == 1) {
			$addWhere .= " AND mui2.MINS_KODE IN ('01','02','03') AND t.TKPAS_NOMR NOT LIKE 'x%' ";
		} elseif ($isAdmin == '0') {
			//$addWhere .= " AND t.REF_JENIS_PELAYANAN_RJPLY_KODE IN ($stringUnitIn)";
			$addWhere .= " AND ('cari', mr.MST_UNIT_INST_MINS_KD_REF) IN ($stringUnitIn)";
		}
		if (!empty($cari['cek_status_bayar']) && $cari['cek_status_bayar'] == '1') {
			$addWhere .= " AND tstp.REF_STATUS_KUNJ_KODE_BYR = '" . $cari['kode_status_bayar'] . "' ";
		}
		if (!empty($cari['cek_status_pelayanan']) && $cari['cek_status_pelayanan'] == '1') {
			$addWhere .= " AND tstp.REF_STATUS_KUNJ_KODE_PLY = '" . $cari['kode_status_pelayanan'] . "' ";
		}
		if (!empty($cari['varKonstantaTabelSubPoli'])) {//untuk instalasi penunjang (04%) karena harus kirim variable konstanta (instalasi - 6 digit)
			$stringKodeInstalasi = getKonstantaString($cari['varKonstantaTabelSubPoli']);
			$addWhere .= " AND t.MST_UNIT_INSTALASI_MINS_KODE IN ($stringKodeInstalasi) ";
		}
		if (!empty($cari['checkout']) && $cari['checkout'] == 1) {
			$checkout = ' JOIN TRANS_REGISTRASI_KELUAR ON TRANS_REGISTRASI_KELUAR.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID';
			$whereCheckout = " AND (to_char(TREGKEL_TGLJAM_KELUAR, 'YYYY-MM-DD') BETWEEN '" . dateReverse($cari['tglRegKeluarAwal']) . "' AND '" . dateReverse($cari['tglRegKeluarAkhir']) . "') ";
		} else {
			$checkout = ' LEFT JOIN TRANS_REGISTRASI_KELUAR ON TRANS_REGISTRASI_KELUAR.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID';
			$whereCheckout = '';
		}
		$sql = "SELECT
				t.TKPAS_ID,
				t.TKPAS_NOREG,
				t.MST_UNIT_INSTALASI_MINS_KODE,
				TO_CHAR(t.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TKPAS_TGL_REG,
				p.MPAS_NORM,
				initcap(p.MPAS_NAMA) AS MPAS_NAMA,
				p.MPAS_TGL_LHR,
				p.MPAS_GENDER,
				p.MPAS_UMUR_PERKIRAAN,
				d.RGD_NAMA,
				initcap(mui2.MINS_NAMA) AS JENIS_PELAYANAN,
				initcap(mui2.MINS_KODE) AS KODE_JENIS_PELAYANAN,
				initcap(rstp1.RSKPAS_NAMA) as PELAYANAN,
				initcap(rstp2.RSKPAS_NAMA) as BAYAR,
				RCB_KODE,
				NAMA_CARA_BAYAR,
				t.MST_PEGAWAI_MPG_KODE,
				NVL(mr.MSR_NAMA, mui.MINS_NAMA) RUANG_POLI,
				CASE 
					WHEN mpg.MPG_KODE IS NOT NULL 
					THEN (mpg.MPG_GELAR_DEPAN || ' ' || mpg.MPG_NAMA || ' ' || mpg.MPG_GELAR_BELAKANG)
					ELSE t.TKPAS_NAMA_DR
				END as NAMA_DOKTER,
				tcb2.REF_CR_BYR_RCB_KODE AS RCB_KODE_UTAMA
				FROM
				TRANS_KUNJ_PASIEN t
				INNER JOIN MST_PASIEN p ON p.MPAS_NORM = t.TKPAS_NOMR
				LEFT JOIN REF_GOLDAR d ON d.RGD_KODE = p.REF_GOLDAR_RGD_KODE
				LEFT JOIN MST_UNIT_INSTALASI mui ON mui.MINS_KODE = t.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN MST_UNIT_INSTALASI mui2 ON mui2.MINS_KODE = SUBSTR (t.MST_UNIT_INSTALASI_MINS_KODE, 1, 2)
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN tstp ON tstp.TSKPAS_NOREG = t.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN rstp1 ON rstp1.RSKPAS_KODE = tstp.REF_STATUS_KUNJ_KODE_PLY
				LEFT JOIN REF_STATUS_KUNJ_PASIEN rstp2 ON rstp2.RSKPAS_KODE = tstp.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN TRANS_RUANG_RAWAT trr ON trr.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID
				LEFT JOIN MST_RUANG mr ON mr.MSR_KODE = trr.MST_RUANG_MSR_KODE
				LEFT JOIN(
							SELECT
								tcb.TRANS_KUNJ_PASIEN_TKPAS_ID ,
								listagg(
									b.RCB_NAMA ,
									', '
								) WITHIN GROUP(
								ORDER BY
									b.RCB_NAMA
								) NAMA_CARA_BAYAR,
								listagg(
									b.RCB_KODE ,
									', '
								) WITHIN GROUP(
								ORDER BY
									b.RCB_KODE
								) RCB_KODE
							FROM
								TRANS_CARA_BAYAR tcb INNER JOIN REF_CARA_BAYAR b
									ON tcb.REF_CR_BYR_RCB_KODE = b.RCB_KODE
							GROUP BY
										tcb.TRANS_KUNJ_PASIEN_TKPAS_ID          
								) tcb ON t.TKPAS_ID = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
				LEFT JOIN TRANS_CARA_BAYAR tcb2 ON t.TKPAS_ID = tcb2.TRANS_KUNJ_PASIEN_TKPAS_ID AND tcb2.TCBYR_NO_URUT = 1
				LEFT JOIN MST_PEGAWAI mpg ON mpg.MPG_KODE = t.MST_PEGAWAI_MPG_KODE
				LEFT JOIN MST_UNIT_INSTALASI mui3 ON mui3.MINS_KODE = mui.MINS_PARENT
				" . $checkout . "
				WHERE t.TKPAS_ID <> 0 " . $addWhere . "  AND (t.TKPAS_ISBATAL IS NULL OR t. TKPAS_ISBATAL = '0')
				" . $whereCheckout . "
				AND NVL(trr.TRRWT_ID,0) = (
					 SELECT NVL(MAX(trr2.TRRWT_ID),0) FROM TRANS_RUANG_RAWAT trr2
					 WHERE trr2.TRANS_KUNJ_PASIEN_TKPAS_ID = t.TKPAS_ID AND (trr2.TRRWT_ISBATAL IS NULL OR trr2.TRRWT_ISBATAL = '0')
				)
				ORDER BY t.TKPAS_TGL_REG DESC ";
		$data = $this->db->query($sql);
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil data ppk rs by key
	 */

	public function dataPkkRs($key) {
		$data = $this->db->query("
			SELECT * FROM(
				SELECT MPPKRS_KODE KODE, MPPKRS_NAMA NAMA, MPPKRS_ALAMAT ALAMAT
				FROM MST_PPKRS 
				WHERE LOWER(MPPKRS_NAMA) LIKE '%$key%'
				AND MPPKRS_ISAKTIF = '1'
				) WHERE ROWNUM <= 100    
		");
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil data status kunjungan
	 */

	function dataStatusKunjunganByNoReg($noReg) {
		$query = $this->db->query("
			SELECT 
			A.TSKPAS_NOMR AS NO_RM,
			A.REF_STATUS_KUNJ_KODE_REG KODE_STATUS_REGISTRASI,
			B.RSKPAS_NAMA NAMA_STATUS_REGISTRASI,
			A.REF_STATUS_KUNJ_KODE_PLY KODE_STATUS_PELAYANAN,
			C.RSKPAS_NAMA NAMA_STATUS_PLY,
			A.REF_STATUS_KUNJ_KODE_BYR KODE_STATUS_BAYAR,
			D.RSKPAS_NAMA NAMA_STATUS_BAYAR,
			A.REF_STATUS_KUNJ_KODE_RGN KODE_STATUS_KERINGANAN,
			E.RSKPAS_NAMA NAMA_STATUS_KERINGANAN,
			A.REF_STATUS_KUNJ_KODE_PIUT KOSE_STATUS_PIUTANG,
			F.RSKPAS_NAMA NAMA_STATUS_PIUTANG,
			CASE 
				WHEN H.REF_JENIS_PELAYANAN_RJPLY_KODE = '02' AND G.TSHRWT_ID IS NOT NULL THEN 1 
				ELSE 0 
			END STOP_HR_RAWAT,
			CASE 
				WHEN H.REF_JENIS_PELAYANAN_RJPLY_KODE = '02' AND NVL(G.TSHRWT_IS_MENINGGAL, '0') = '1' THEN 1 
				ELSE 0 
			END IS_MENINGGAL,
			TO_CHAR(G.TSHRWT_TGLJAM_MENINGGAL, 'YYYYMMDD') AS TGL_MENINGGAL,
			TO_CHAR(G.TSHRWT_TGLJAM_MENINGGAL, 'HH24MISS') AS JAM_MENINGGAL,
			CASE WHEN TRK.TREGKEL_ID IS NOT NULL THEN 1 ELSE 0 END IS_KONDISI_AKHIR,
			CASE WHEN TVI.TVERIFINA_ID IS NOT NULL THEN 1 ELSE 0 END STATUS_VERIF_INACBG,
			TVI.TVERIFINA_NOREG AS NOREG_VERIF
			FROM TRANS_STATUS_KUNJ_PASIEN A 
			LEFT JOIN REF_STATUS_KUNJ_PASIEN B ON B.RSKPAS_KODE = A.REF_STATUS_KUNJ_KODE_REG
			LEFT JOIN REF_STATUS_KUNJ_PASIEN C ON C.RSKPAS_KODE = A.REF_STATUS_KUNJ_KODE_PLY
			LEFT JOIN REF_STATUS_KUNJ_PASIEN D ON D.RSKPAS_KODE = A.REF_STATUS_KUNJ_KODE_BYR
			LEFT JOIN REF_STATUS_KUNJ_PASIEN E ON E.RSKPAS_KODE = A.REF_STATUS_KUNJ_KODE_RGN
			LEFT JOIN REF_STATUS_KUNJ_PASIEN F ON F.RSKPAS_KODE = A.REF_STATUS_KUNJ_KODE_PIUT
			LEFT JOIN TRANS_STOP_HARI_RAWAT G ON G.TSHRWT_NOREG = A.TSKPAS_NOREG
			JOIN TRANS_KUNJ_PASIEN H ON H.TKPAS_NOREG = A.TSKPAS_NOREG
			LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = H.TKPAS_ID
			LEFT JOIN TRANS_VERIFIKASI_INACBG TVI ON (TVI.TRANS_KUNJ_PAS_TKPAS_ID = H.TKPAS_ID_UTAMA OR TVI.TRANS_KUNJ_PAS_TKPAS_ID = H.TKPAS_ID) AND NVL(TVI.TVERIFINA_ISBATAL, '0') = '0'
			WHERE A.TSKPAS_NOREG = '$noReg'
		");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil status meninggal
	 */

	function statusMeninggalByNoReg($noReg) {
		$query = $this->db->query("
		SELECT 
		TO_CHAR(B.TSHRWT_TGLJAM_STOP, 'YYYYMMDD') AS TGL_STOP_HR,
		TO_CHAR(B.TSHRWT_TGLJAM_STOP, 'HH24MISS') AS JAM_STOP_HR,
		NVL(B.TSHRWT_IS_MENINGGAL, '0') AS IS_MENINGGAL
		FROM TRANS_KUNJ_PASIEN A
		LEFT JOIN TRANS_STOP_HARI_RAWAT B ON B.TRANS_KUNJ_PASIEN_TKPAS_ID = A.TKPAS_ID_UTAMA
		WHERE A.TKPAS_NOREG = '$noReg'
		");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

}
