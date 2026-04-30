<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class mst_ruang_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }
    
    function get_mst_ruang() {
		$this->db->select('MSR_KODE, MSR_NAMA, MSR_LANTAI, MSR_STAT_RWTGAB, MSR_ISAKTIF, MST_PLY_GEDUNG_MPGE_KODE, MPGE_NAMA, REF_FUNGSI_RUANG_RFR_KODE, RFR_NAMA, MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA, MST_PEGAWAI_MPG_KODE, MPG_NAMA, MST_RUANG.MST_SMF_MSMF_KODE, MSMF_NAMA');
		$this->db->from('MST_RUANG');
		$this->db->join('MST_PLY_GEDUNG', 'MST_RUANG.MST_PLY_GEDUNG_MPGE_KODE = MST_PLY_GEDUNG.MPGE_KODE', 'left');
		$this->db->join('REF_FUNGSI_RUANG', 'MST_RUANG.REF_FUNGSI_RUANG_RFR_KODE = REF_FUNGSI_RUANG.RFR_KODE', 'left');
		$this->db->join('MST_UNIT_INSTALASI', 'MST_RUANG.MST_UNIT_INSTALASI_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE', 'left');
		$this->db->join('MST_PEGAWAI', 'MST_RUANG.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE', 'left');
		$this->db->join('MST_SMF', 'MST_RUANG.MST_SMF_MSMF_KODE = MST_SMF.MSMF_KODE', 'left');
		$qry = $this->db->get();
        return $qry;
    }

    function get_mst_ruang_by_id($id) {
		$this->db->select('MSR_KODE, MSR_NAMA, MSR_LANTAI, MSR_STAT_RWTGAB, MSR_ISAKTIF, MST_PLY_GEDUNG_MPGE_KODE, MPGE_NAMA, REF_FUNGSI_RUANG_RFR_KODE
		, RFR_NAMA, MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA, MST_PEGAWAI_MPG_KODE, MPG_NAMA, MST_RUANG.MST_SMF_MSMF_KODE, MSMF_NAMA, MSR_NOTELP, MSR_IS_VIA_RESERVASI
		, MST_RUANG.MST_UNIT_MSU_KODE,MSR_LABEL, MST_UNIT_INST_MINS_KD_REF,MSR_IS_ALLOW_FAST_TRACK,MSR_IS_INFEKSIUS,MSR_IS_ALLOW_TITIP,MSR_IS_AIRBONE,MSR_JML_BED_SK,MSR_NO_SK
		,REF_JNS_KMR_KEMK_RJKK_KODE');
		$this->db->from('MST_RUANG');
		$this->db->join('MST_PLY_GEDUNG', 'MST_RUANG.MST_PLY_GEDUNG_MPGE_KODE = MST_PLY_GEDUNG.MPGE_KODE', 'left');
		$this->db->join('REF_FUNGSI_RUANG', 'MST_RUANG.REF_FUNGSI_RUANG_RFR_KODE = REF_FUNGSI_RUANG.RFR_KODE', 'left');
		$this->db->join('MST_UNIT_INSTALASI', 'MST_RUANG.MST_UNIT_INSTALASI_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE', 'left');
		$this->db->join('MST_PEGAWAI', 'MST_RUANG.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE', 'left');
		$this->db->join('MST_SMF', 'MST_RUANG.MST_SMF_MSMF_KODE = MST_SMF.MSMF_KODE', 'left');
		$this->db->where('MST_RUANG.MSR_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }

    function get_mst_ruang_by_name($name) {
		$this->db->select('MSR_KODE, MSR_NAMA, MSR_LANTAI, MSR_STAT_RWTGAB, MSR_ISAKTIF, MST_PLY_GEDUNG_MPGE_KODE, MPGE_NAMA, REF_FUNGSI_RUANG_RFR_KODE, RFR_NAMA, MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA, MST_PEGAWAI_MPG_KODE, MPG_NAMA, MST_RUANG.MST_SMF_MSMF_KODE, MSMF_NAMA');
		$this->db->from('MST_RUANG');
		$this->db->join('MST_PLY_GEDUNG', 'MST_RUANG.MST_PLY_GEDUNG_MPGE_KODE = MST_PLY_GEDUNG.MPGE_KODE', 'left');
		$this->db->join('REF_FUNGSI_RUANG', 'MST_RUANG.REF_FUNGSI_RUANG_RFR_KODE = REF_FUNGSI_RUANG.RFR_KODE', 'left');
		$this->db->join('MST_UNIT_INSTALASI', 'MST_RUANG.MST_UNIT_INSTALASI_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE', 'left');
		$this->db->join('MST_PEGAWAI', 'MST_RUANG.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE', 'left');
		$this->db->join('MST_SMF', 'MST_RUANG.MST_SMF_MSMF_KODE = MST_SMF.MSMF_KODE', 'left');
		$this->db->like('lower(MST_RUANG.MSR_NAMA)', strtolower($name)); 
		$qry = $this->db->get();
        return $qry;
    }

	public function update_ruangan($id, $data)
	{
		$this->db->where('MSR_KODE', $id);
		$this->db->update('MST_RUANG', $data); 
		return $this->db->affected_rows();
	}

	public function save_ruangan($data)
	{
		$data_result = $this->db->query("SELECT * FROM MST_RUANG WHERE MSR_KODE ='" . $data['MSR_KODE'] . "' ");
        if ($data_result->num_rows() > 0) {
			return "3";
			// return $data_result;
		}else{
			$this->db->set('MSR_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->insert('MST_RUANG', $data);
			return "2";
		}
	}
    
    function delete($id) {
		$this->db->where('MSR_KODE', $id);
		$this->db->delete('MST_RUANG');
    }
    
    function getFungsiRuang() {
		$this->db->select('RFR_KODE, RFR_NAMA');
		$this->db->from('REF_FUNGSI_RUANG');
		$qry = $this->db->get();
        return $qry;
    }
    
    function getSmf() {
		$this->db->select('MSMF_KODE, MSMF_NAMA');
		$this->db->from('MST_SMF');
		$this->db->where('MSMF_ISAKTIF', '1');
		$this->db->order_by("MSMF_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
    }
    
    function getPegawai() {
		$this->db->select('MPG_KODE, MPG_NAMA');
		$this->db->from('MST_PEGAWAI');
		$this->db->where('MPG_ISAKTIF', '1');
		$this->db->where('MPG_TIPE_PEGAWAI', '1');
		$this->db->order_by("MPG_NAMA", "asc"); 
		$qry = $this->db->get();
        return $qry;
	}
	
	function getAllUnitInstalasi() {
        $this->db->select('MINS_KODE, MINS_NAMA');
        $this->db->from('MST_UNIT_INSTALASI');
		$this->db->where('MINS_ISAKTIF', '1');
		$this->db->order_by('MINS_NAMA', 'ASC');
		// $this->db->where('MINS_PARENT', '02'||'04'||'05');
        $qry = $this->db->get();
        return $qry;
	}

	public function getPlyGedung(){
		$this->db->select('MPGE_KODE, MPGE_NAMA');
		$this->db->from('MST_PLY_GEDUNG');
		$this->db->where('MPGE_ISAKTIF', '1'); 
		$qry = $this->db->get();
        return $qry;
	}

	public function getRefJnsKamar(){
		$this->db->select('RJKK_KODE, RJKK_NAMA');
		$this->db->from('REF_JENIS_KAMAR_KEMKES');
		$this->db->where('RJKK_ISAKTIF', '1'); 
		$qry = $this->db->get();
        return $qry;
	}

	public function loadRuangRawatModel($key = '') {
		$this->db->select('MINS_KODE, MINS_NAMA, MINS_LABEL, MINS_DESKRIPSI, MINS_RESETNO, MINS_RESETKWI, MINS_PARENT, MINS_LEVEL');
		$this->db->from('MST_UNIT_INSTALASI');
		$this->db->order_by("MINS_NAMA", "asc");
		$this->db->where('MINS_PARENT', $key);
		$this->db->where('MINS_LEVEL', '3');
		$data = $this->db->get();
		return $data;
	}
	

	//data tabels ruangan
	var $table = 'MST_RUANG';
	var $column_order = array('MSR_KODE','MSR_NAMA','MPGE_NAMA','MSR_LANTAI','RFR_NAMA','MSR_STAT_RWTGAB','MINS_NAMA','MSMF_NAMA','MPG_NAMA','MSR_ISAKTIF',null); //set column field database for datatable orderable
	var $column_search = array('MSR_KODE','MSR_NAMA','MPGE_NAMA','RFR_NAMA','MINS_NAMA','MSMF_NAMA','MPG_NAMA'); //set column field database for datatable searchable just firstname , lastname , address are searchable
    var $order = array('MSR_KODE' => 'asc'); // default order 
	
	function dbsFunctionDataTabelRuangan(){
		$this->db->select('MSR_KODE, MSR_NAMA, MSR_LANTAI, MSR_STAT_RWTGAB, MSR_ISAKTIF, MST_PLY_GEDUNG_MPGE_KODE, MPGE_NAMA, REF_FUNGSI_RUANG_RFR_KODE, RFR_NAMA, MST_UNIT_INSTALASI_MINS_KODE, MINS_NAMA, MST_PEGAWAI_MPG_KODE, MPG_NAMA, MST_RUANG.MST_SMF_MSMF_KODE, MSMF_NAMA, REF_JNS_KMR_KEMK_RJKK_KODE, REF_JENIS_KAMAR_KEMKES.RJKK_NAMA as RJKK_NAMA');
		$this->db->from('MST_RUANG');
		$this->db->join('MST_PLY_GEDUNG', 'MST_RUANG.MST_PLY_GEDUNG_MPGE_KODE = MST_PLY_GEDUNG.MPGE_KODE', 'left');
		$this->db->join('REF_FUNGSI_RUANG', 'MST_RUANG.REF_FUNGSI_RUANG_RFR_KODE = REF_FUNGSI_RUANG.RFR_KODE', 'left');
		$this->db->join('MST_UNIT_INSTALASI', 'MST_RUANG.MST_UNIT_INSTALASI_MINS_KODE = MST_UNIT_INSTALASI.MINS_KODE', 'left');
		$this->db->join('MST_PEGAWAI', 'MST_RUANG.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE', 'left');
		$this->db->join('MST_SMF', 'MST_RUANG.MST_SMF_MSMF_KODE = MST_SMF.MSMF_KODE', 'left');
		$this->db->join('REF_JENIS_KAMAR_KEMKES', 'MST_RUANG.REF_JNS_KMR_KEMK_RJKK_KODE = REF_JENIS_KAMAR_KEMKES.RJKK_KODE', 'left');
		$this->db->group_start();
		$this->db->where('MST_RUANG.REF_FUNGSI_RUANG_RFR_KODE', '1');
		$this->db->or_where('MST_RUANG.REF_FUNGSI_RUANG_RFR_KODE', '2');
		$this->db->group_end();
		if ($GLOBALS['ruangRawatAktifSrc']!==''){
			$this->db->where('MST_RUANG.MSR_ISAKTIF', $GLOBALS['ruangRawatAktifSrc']);
		}
		if (!empty($GLOBALS['subJenisPelayananSrc'])){
			$this->db->where('MST_RUANG.MST_UNIT_INSTALASI_MINS_KODE', $GLOBALS['subJenisPelayananSrc']);
		}
		if (!empty($GLOBALS['ruangRawatSrc'])){
			$this->db->where('MST_RUANG.MST_UNIT_INST_MINS_KD_REF', $GLOBALS['ruangRawatSrc']);
		}

	}

    private function _get_datatables_query()
	{
        // $this->db->from($this->table);
        $this->dbsFunctionDataTabelRuangan();
		$i = 0;
		
		foreach ($this->column_search as $item) // loop column 
		{
			if($_POST['search']['value']) // if datatable send POST for search
			{
				if($i===0) // first loop
				{
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				}
				else
				{
					$this->db->or_like($item, $_POST['search']['value']);
				}

				if(count($this->column_search) - 1 == $i) //last loop
					$this->db->group_end(); //close bracket
			}
			$i++;
		}
		
		if(isset($_POST['order'])) // here order processing
		{
			$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function get_datatables($inputs)
	{
		$GLOBALS['subJenisPelayananSrc'] = $inputs['subJenisPelayanan'];
		$GLOBALS['ruangRawatSrc'] = $inputs['ruangRawat'];
		$GLOBALS['ruangRawatAktifSrc'] =$inputs['ruangRawatAktif'];
		
		$this->_get_datatables_query();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered()
	{
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all()
	{
		// $this->db->from($this->table);
        $this->dbsFunctionDataTabelRuangan();

		return $this->db->count_all_results();
	}


	public function getAllFungsiRuang() {
        $this->db->select('RFR_KODE, RFR_NAMA');
        $this->db->from('REF_FUNGSI_RUANG');
        $this->db->order_by("RFR_NAMA", "asc");
        $qry = $this->db->get();
        return $qry;
	}
	

// =============================================================
////////////////////////////////////////////////////////////////////
// model from kamar rawat======================================
// =============================================================
	var $table2 = 'MST_KAMAR_RAWAT';
	var $column_order2 = array('MKRWT_KODE','MKRWT_NAMA','MKRWT_ISAKTIF','RKLS_NAMA','MSR_NAMA','RCB_NAMA','RSIN_NAMA','MKRWT_GENDER',null); //set column field database for datatable orderable
	var $column_search2 = array('MKRWT_KODE','MKRWT_NAMA','RKLS_NAMA','MSR_NAMA',); //set column field database for datatable searchable just firstname , lastname , address are searchable
	var $order2 = array('MKRWT_KODE' => 'asc'); // default order 
	var $id_pKamar;
	
	function get_datatables_kamar($id)
	{
		$GLOBALS['id_pKamar'] = $id;
		$this->_get_datatables_query_kamar();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
	}

	function dbsFunctionDataTabelKamar(){
		$this->db->select('MKRWT_KODE, MKRWT_NAMA, MKRWT_ISAKTIF, REF_KELAS_RLKS_KODE, RKLS_NAMA, MST_RUANG_MSR_KODE, MSR_NAMA, REF_STATUS_INAKTIF_RSIN_KODE, RSIN_NAMA, MKRWT_GENDER, RCB_NAMA, MST_KAMAR_RAWAT.REF_JNS_KMR_KEMK_RJKK_KODE, REF_JENIS_KAMAR_KEMKES.RJKK_NAMA as RJKK_NAMA');
		$this->db->from('MST_KAMAR_RAWAT');
		$this->db->where('MST_RUANG_MSR_KODE', $GLOBALS['id_pKamar'] );
        $this->db->join('REF_KELAS', 'MST_KAMAR_RAWAT.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE', 'left');
        $this->db->join('MST_RUANG', 'MST_KAMAR_RAWAT.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE', 'left');
        $this->db->join('REF_STATUS_INAKTIF', 'MST_KAMAR_RAWAT.REF_STATUS_INAKTIF_RSIN_KODE = REF_STATUS_INAKTIF.RSIN_KODE', 'left');
		$this->db->join('REF_CARA_BAYAR', 'MST_KAMAR_RAWAT.REF_CR_BYR_RCB_KODE_KLS_LAIN = REF_CARA_BAYAR.RCB_KODE', 'left');
		$this->db->join('REF_JENIS_KAMAR_KEMKES', 'MST_KAMAR_RAWAT.REF_JNS_KMR_KEMK_RJKK_KODE = REF_JENIS_KAMAR_KEMKES.RJKK_KODE', 'left');

	}

	private function _get_datatables_query_kamar()
	{
        // $this->db->from($this->table);
        $this->dbsFunctionDataTabelKamar();
		$i = 0;
	
		foreach ($this->column_search2 as $item) // loop column 
		{
			if($_POST['search']['value']) // if datatable send POST for search
			{
				
				if($i===0) // first loop
				{
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				}
				else
				{
					$this->db->or_like($item, $_POST['search']['value']);
				}

				if(count($this->column_search2) - 1 == $i) //last loop
					$this->db->group_end(); //close bracket
			}
			$i++;
		}
		
		if(isset($_POST['order'])) // here order processing
		{
			$this->db->order_by($this->column_order2[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order2))
		{
			$order = $this->order2;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function count_filtered_kamar()
	{
		$this->_get_datatables_query_kamar();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_kamar()
	{
        $this->dbsFunctionDataTabelKamar();
		return $this->db->count_all_results();
	}
	//end query data tabel kamar

	public function getAllRefKelas() {
		$this->db->select('RKLS_KODE, RKLS_NAMA');
		$this->db->from('REF_KELAS');
		$this->db->order_by("RKLS_NAMA", "asc");
		$this->db->where("RKLS_ISAKTIF", "1");
		$qry = $this->db->get();
		return $qry;
	}

	public function getAllRefRuang() {
		$this->db->select('MSR_KODE, MSR_NAMA');
		$this->db->from('MST_RUANG');
		$this->db->order_by("MSR_NAMA", "asc");
		$this->db->where("MSR_ISAKTIF", "1");
		$qry = $this->db->get();
		return $qry;
	}

	public function getAllRefStatusInAktif() {
		$this->db->select('RSIN_KODE, RSIN_NAMA');
		$this->db->from('REF_STATUS_INAKTIF');
		$this->db->order_by("RSIN_NAMA", "asc");
		$qry = $this->db->get();
		return $qry;
	}

	public function loadDataRefCaraBayar($param = array()) {
		$where = "";

		if (!empty($param['kode_parent'])) {
			$where .= " AND RCB.RCB_PARENT = '" . $param['kode_parent'] . "' ";
		}

		if (!empty($param['kode_level'])) {
			$where .= " AND RCB.RCB_LEVEL = '" . $param['kode_level'] . "' ";
		}

		$query = $this->db->query("
			SELECT RCB.RCB_KODE AS KODE_CARA_BAYAR
					,RCB.RCB_NAMA AS NAMA_CARA_BAYAR
					,RCB.RCB_PARENT AS KODE_PARENT_CARA_BAYAR
					,RCB.RCB_LEVEL AS KODE_LEVEL_CARA_BAYAR
			FROM REF_CARA_BAYAR RCB
			WHERE NVL(RCB.RCB_ISAKTIF, 0) = 1 " . $where . "
			ORDER BY RCB.RCB_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getAllMultiSMF() {
		$this->db->select('MSMF_KODE, MSMF_NAMA');
		$this->db->from('MST_SMF');
		$this->db->order_by("MSMF_NAMA", "asc");
		$this->db->where("MSMF_ISAKTIF", "1");
		$qry = $this->db->get();
		return $qry;
	}

	function delete_kamar($id) {
		$this->db->where('MKRWT_KODE', $id);
		$this->db->delete('MST_KAMAR_RAWAT');
	}

	function get_kamarrawat_by_id($id) {
		$this->db->select('MKRWT_KODE, MKRWT_NAMA, MKRWT_ISAKTIF, REF_KELAS_RLKS_KODE, RKLS_NAMA, MST_RUANG_MSR_KODE, MSR_NAMA, 
							REF_STATUS_INAKTIF_RSIN_KODE, RSIN_NAMA, MKRWT_GENDER, REF_CR_BYR_RCB_KODE_KLS_LAIN, RCB_NAMA,
							MKRWT_JML_BED,REF_KELAS_RLKS_KODE_LAIN, MKRWT_USIA, MKRWT_KET_KAMAR,
							MST_KAMAR_RAWAT.MST_SMF_MSMF_KODE AS MST_SMF_MSMF_KODE, MST_KAMAR_RAWAT.REF_FUNGSI_RUANG_RFR_KODE AS REF_FUNGSI_RUANG_RFR_KODE,
							MKRWT_IS_AIRBONE, MKRWT_IS_INFEKSIUS, MKRWT_IS_TEKANAN_NEGATIF, MKRWT_IS_ADA_VENTILATOR, MKRWT_FASILITAS_KAMAR, MKRWT_FILE_PHOTO,
							MST_KAMAR_RAWAT.REF_JNS_KMR_KEMK_RJKK_KODE
							');
		$this->db->from('MST_KAMAR_RAWAT');
		$this->db->join('REF_KELAS', 'MST_KAMAR_RAWAT.REF_KELAS_RLKS_KODE = REF_KELAS.RKLS_KODE', 'left');
		$this->db->join('MST_RUANG', 'MST_KAMAR_RAWAT.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE', 'left');
		$this->db->join('REF_STATUS_INAKTIF', 'MST_KAMAR_RAWAT.REF_STATUS_INAKTIF_RSIN_KODE = REF_STATUS_INAKTIF.RSIN_KODE', 'left');
		$this->db->join('REF_CARA_BAYAR', 'MST_KAMAR_RAWAT.REF_CR_BYR_RCB_KODE_KLS_LAIN = REF_CARA_BAYAR.RCB_KODE', 'left');
		$this->db->where('MST_KAMAR_RAWAT.MKRWT_KODE', $id);
		$qry = $this->db->get();
		return $qry;
	}

	public function save_data_kamar($data = array()) {
        $data_result = $this->db->query("SELECT * FROM MST_KAMAR_RAWAT WHERE MKRWT_KODE = '" . $data['MKRWT_KODE'] . "' ");
        if ($data_result->num_rows() > 0) {
            $this->db->where('MKRWT_KODE', $data['MKRWT_KODE']);
            $this->db->update('MST_KAMAR_RAWAT', $data);
        } else {
            $this->db->insert('MST_KAMAR_RAWAT', $data);
        }
        if ($this->db->affected_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
	}
	
	public function save_kamar($data)
	{
		$data_result = $this->db->query("SELECT * FROM MST_KAMAR_RAWAT WHERE MKRWT_KODE ='".$data['MKRWT_KODE']."'");
        if ($data_result->num_rows() > 0) {
			return "3";
		}else{
			$this->db->set('MKRWT_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->insert('MST_KAMAR_RAWAT', $data);
			return "2";
		}
	}

	public function update_kamar($id, $data)
	{
		$this->db->set('MKRWT_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->where('MKRWT_KODE', $id);
		$this->db->update('MST_KAMAR_RAWAT', $data);
		return $this->db->affected_rows();
		// return "1";
	}

	public function getCekDataImg($id) {
		$query = $this->db->query("SELECT
			MKRWT_FILE_PHOTO AS FOTO_NAME
		FROM MST_KAMAR_RAWAT WHERE MKRWT_KODE ='$id'");
		return $query->row();
	}




	// =============================================================
	////////////////////////////////////////////////////////////////////
	// model from bed rawat======================================
	// =============================================================
	var $table3 = 'MST_BED_RWT';
	var $column_order3 = array('MBRWT_KODE','MBRWT_NO','MKRWT_NAMA','RKLS_NAMA','MSR_NAMA','RSIN_NAMA',null); //set column field database for datatable orderable
	var $column_search3 = array('MBRWT_KODE','MBRWT_NO','MKRWT_NAMA','RKLS_NAMA','MSR_NAMA','RSIN_NAMA'); //set column field database for datatable searchable just firstname , lastname , address are searchable
	var $order3= array('MBRWT_KODE' => 'asc'); // default order 
	var $id_pBed;

	function get_datatables_bed($id)
	{
		$GLOBALS['id_pBed'] = $id;
		$this->_get_datatables_query_bed();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
	}

	function dbsFunctionDataTabelBed(){
		$this->db->select('MBRWT_KODE, MBRWT_NO, MBRWT_ISAKTIF, MST_KAMAR_RAWAT_MKRWT_KODE, MKRWT_NAMA, MST_BED_RWT.REF_STATUS_INAKTIF_RSIN_KODE AS REF_STATUS_INAKTIF_RSIN_KODE, RSIN_NAMA,MSR_NAMA, RKLS_NAMA,  REF_JENIS_KAMAR_KEMKES.RJKK_NAMA as RJKK_NAMA');
		$this->db->from('MST_BED_RWT');
		$this->db->where('MST_KAMAR_RAWAT_MKRWT_KODE', $GLOBALS['id_pBed'] );
		$this->db->join('MST_KAMAR_RAWAT', 'MST_BED_RWT.MST_KAMAR_RAWAT_MKRWT_KODE = MST_KAMAR_RAWAT.MKRWT_KODE', 'left');
		$this->db->join('REF_KELAS', 'REF_KELAS.RKLS_KODE = MST_KAMAR_RAWAT.REF_KELAS_RLKS_KODE', 'left');
		$this->db->join('REF_STATUS_INAKTIF', 'MST_BED_RWT.REF_STATUS_INAKTIF_RSIN_KODE = REF_STATUS_INAKTIF.RSIN_KODE', 'left');
		$this->db->join('MST_RUANG', 'MST_RUANG.MSR_KODE = MST_KAMAR_RAWAT.MST_RUANG_MSR_KODE', 'left');
		$this->db->join('REF_JENIS_KAMAR_KEMKES', 'MST_BED_RWT.REF_JNS_KMR_KEMK_RJKK_KODE = REF_JENIS_KAMAR_KEMKES.RJKK_KODE', 'left');

	}

	private function _get_datatables_query_bed()
	{
		// $this->db->from($this->table);
		$this->dbsFunctionDataTabelbed();
		$i = 0;

		foreach ($this->column_search3 as $item) // loop column 
		{
			if($_POST['search']['value']) // if datatable send POST for search
			{
				
				if($i===0) // first loop
				{
					$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
					$this->db->like($item, $_POST['search']['value']);
				}
				else
				{
					$this->db->or_like($item, $_POST['search']['value']);
				}

				if(count($this->column_search3) - 1 == $i) //last loop
					$this->db->group_end(); //close bracket
			}
			$i++;
		}
		
		if(isset($_POST['order'])) // here order processing
		{
			$this->db->order_by($this->column_order3[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order3))
		{
			$order = $this->order3;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function count_filtered_bed()
	{
		$this->_get_datatables_query_bed();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_bed()
	{
		$this->dbsFunctionDataTabelbed();
		return $this->db->count_all_results();
	}
	//end query data tabel kamar


	function delete_bed($id) {
        // $this->db->delete('MST_BED_RWT', array('MBRWT_KODE' => $id)); 
		// return "1";
		$this->db->where('MBRWT_KODE', $id);
		$this->db->delete('MST_BED_RWT');
	}
	
	function get_bedrawat_by_id($id) {
		$this->db->select('MBRWT_KODE, MBRWT_NO, MBRWT_ISAKTIF, MST_KAMAR_RAWAT_MKRWT_KODE, MKRWT_NAMA, MST_BED_RWT.REF_STATUS_INAKTIF_RSIN_KODE, RSIN_NAMA,REF_KELAS_RLKS_KODE, MST_BED_RWT.REF_JNS_KMR_KEMK_RJKK_KODE');
		$this->db->from('MST_BED_RWT');
		$this->db->join('MST_KAMAR_RAWAT', 'MST_BED_RWT.MST_KAMAR_RAWAT_MKRWT_KODE = MST_KAMAR_RAWAT.MKRWT_KODE', 'left');
		$this->db->join('REF_STATUS_INAKTIF', 'MST_BED_RWT.REF_STATUS_INAKTIF_RSIN_KODE = REF_STATUS_INAKTIF.RSIN_KODE', 'left');
		$this->db->where('MST_BED_RWT.MBRWT_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
	}
	
	public function getAllKamarRawat(){
		$this->db->select('MKRWT_KODE, MSR_NAMA || \' - \' || RKLS_NAMA || \' - \' || MKRWT_NAMA AS NAMA');
		$this->db->from('MST_KAMAR_RAWAT');
		$this->db->join('MST_RUANG', 'MST_RUANG.MSR_KODE = MST_KAMAR_RAWAT.MST_RUANG_MSR_KODE', 'left');
		$this->db->join('REF_KELAS', 'REF_KELAS.RKLS_KODE = MST_KAMAR_RAWAT.REF_KELAS_RLKS_KODE', 'left');
		$this->db->where('MKRWT_ISAKTIF', '1');
		$this->db->order_by("NAMA", "asc");  
		$qry = $this->db->get();
        return $qry;
	}

	public function save_bed($data)
	{
		$data_result = $this->db->query("SELECT * FROM MST_BED_RWT WHERE MBRWT_KODE ='" . $data['MBRWT_KODE'] . "' ");
        if ($data_result->num_rows() > 0) {
			return "3";
		}else{
			$this->db->set('MBRWT_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->insert('MST_BED_RWT', $data);

			$cek_trans_update_bed = $this->db->query("SELECT count(*) AS TOTAL FROM TRANS_UPDATE_BED WHERE MST_BED_RWT_MBRWT_KODE = '".$data['MBRWT_KODE']."'")->row();
			if ($cek_trans_update_bed->TOTAL < 1) {
				$this->db->set('TMB_LASTUPDATE', 'SYSDATE', FALSE);
				$this->db->set('TMB_STATUS_PAKAI', '0');
				$this->db->set('MST_BED_RWT_MBRWT_KODE', $data['MBRWT_KODE']);
				$this->db->set('TMB_USERUPDATE', $data['MBRWT_USERUPDATE']);
				$this->db->insert('TRANS_UPDATE_BED');
			}
			return "2";

		}
	}

	public function update_bed($id, $data)
	{
		$this->db->set('MBRWT_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->where('MBRWT_KODE', $id);
		$this->db->update('MST_BED_RWT', $data); 
		return $this->db->affected_rows();
	}




	public function getSettingFileSharingServer($settingName) {
		$query = $this->db->query("SELECT
			SFSSERV_NAMA_FUNGSI AS SETTING_NAME,
			SFSSERV_LOKASI_SERVER AS IP,
			SFSSERV_LOKASI_LOKAL AS LOCAL_FOLDER,
			SFSSERV_FOLDER AS FOLDER,
			SFSSERV_USERNAME AS USERNAME,
			SFSSERV_PASSWORD AS PASSWORD,
			SFSSERV_PORT AS PORT
		FROM SET_FILE_SHARING_SERVER WHERE SFSSERV_NAMA_FUNGSI ='$settingName' AND NVL(SFSSERV_ISAKTIF,0) = 1");
		return $query->row();
	}

	public function loadServerFileSharing($param = array()) {
		$where = "";

		if (!empty($param['nama_fungsi'])) {
			$where .= " AND SFHS.SFSSERV_NAMA_FUNGSI = '" . $param['nama_fungsi'] . "' ";
		}

		$query = $this->db->query("
            SELECT SFHS.SFSSERV_KODE AS KODE_TRANS
                    ,SFHS.SFSSERV_NAMA_FUNGSI AS NAMA_FUNGSI
                    ,SFHS.SFSSERV_LOKASI_SERVER AS LOKASI_SERVER
                    ,SFHS.SFSSERV_LOKASI_LOKAL AS LOKASI_LOKAL
                    ,SFHS.SFSSERV_USERNAME AS USERNAME
                    ,SFHS.SFSSERV_PASSWORD AS PASSWORD
                    ,NVL(SFHS.SFSSERV_ISAKTIF, '0') AS IS_AKTIF
                    ,TO_CHAR(SFHS.SFSSERV_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE
                    ,SFHS.SFSSERV_USERUPDATE AS USER_UPDATE
                    ,SFHS.SFSSERV_FOLDER AS FOLDER
                    ,SFHS.SFSSERV_PORT AS PORT
                    ,SFHS.MST_VENDOR_APP_MVA_KODE AS KODE_VENDOR
            FROM SET_FILE_SHARING_SERVER SFHS
            WHERE NVL(SFHS.SFSSERV_ISAKTIF, '0') = '1'
            " . $where . "
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function deleteFileFunc($filePath, $nama_fungsi) {        
        $serverSetting = $this->loadServerFileSharing(
            array(
                'nama_fungsi' => $nama_fungsi
            )
        );
        
        if ($serverSetting == NULL) {
            $res['status'] = 0;
            $res['msg'] = 'Gagal menyimpan data! Silahkan hubungi administrator.1';
            $res['exc'] = 'Setting server tidak ada';
            return $res;
        } else {
			$dataServer = $serverSetting->row();
            $ip = $dataServer->LOKASI_SERVER;
            $user = $dataServer->USERNAME;
            $pass = $dataServer->PASSWORD;
            $port = $dataServer->PORT;
        }

		$connection = @ftp_connect($ip, $port);
		
        if (!$connection) {
            $res['status'] = 0;
            $res['msg'] = 'Gagal menghapus data! Silahkan hubungi administrator.2';
            $res['exc'] = "Connection attempt failed!";
        } else {
            $login = @ftp_login($connection, $user, $pass);
            if (!$login) {
                $res['status'] = 0;
                $res['msg'] = 'Gagal menghapus data! Silahkan hubungi administrator.3';
                $res['exc'] = "Login attempt failed!";
            } else {
                if (@ftp_delete($connection, $dataServer->FOLDER.'/'.$filePath)) {
                    $res['status'] = 1;
                    $res['msg'] = 'Berhasil menghapus data.';
                } else {
                    $res['status'] = 0;
                    $res['msg'] = 'Gagal menghapus data! Silahkan hubungi administrator.4';
                    $res['exc'] = "Delete attempt failed!";
				}
            }
        }
        
        return $res;
    }

}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */
