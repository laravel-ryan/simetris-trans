<?php
/**
 * Model Master Kelompok Ruang
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 27-01-2021  Devita S         Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class mst_kelompok_ruang_model extends MY_Model {
    public function __construct() {
        parent::__construct();
    }

    public function loadDetKelompokRuangModel() {
		$this->db->select('DMKELRU_KODE, MST_KEL_RU_MKELRU_KODE,MKELRU_NAMA,MST_RUANG_MSR_KODE,MSR_NAMA,DMKELRU_ISAKTIF');
		$this->db->from('DET_MST_KELOMPOK_RUANG');
		$this->db->join('MST_KELOMPOK_RUANG', 'MST_KEL_RU_MKELRU_KODE = MKELRU_KODE', 'left');
		$this->db->join('MST_RUANG', 'MSR_KODE = MST_RUANG_MSR_KODE', 'left');
		$this->db->order_by("DMKELRU_KODE", "asc");
		$data = $this->db->get();
		return $data;
	}

	public function loadKelasModel() {
		$this->db->select('RKLS_KODE, RKLS_NAMA,RKLS_ISAKTIF');
		$this->db->from('REF_KELAS');
		$this->db->order_by("RKLS_KODE", "asc");
		$data = $this->db->get();
		return $data;
	}
    
    public function loadKelompokRuangModel() {
		$this->db->select('MKELRU_KODE, MKELRU_NAMA, MKELRU_ISAKTIF');
		$this->db->from('MST_KELOMPOK_RUANG'); 
		$this->db->order_by("MKELRU_KODE", "asc");
		$data = $this->db->get();
		return $data;
	}



	public function loadRuangRawat() {
		$this->db->select('MSR_KODE, MSR_NAMA, MSR_ISAKTIF');
		$this->db->from('MST_RUANG'); 
		$this->db->order_by("MSR_KODE", "asc");
		$data = $this->db->get();
		return $data;
	}

	public function loadRuangRawatbyKelRuangModel($id) {
		$this->db->select('DET_MST_KELOMPOK_RUANG.MST_RUANG_MSR_KODE, MST_RUANG.MSR_NAMA');
		$this->db->from('DET_MST_KELOMPOK_RUANG');
		$this->db->join('MST_RUANG', 'MST_RUANG.MSR_KODE = DET_MST_KELOMPOK_RUANG.MST_RUANG_MSR_KODE', 'left');
		$this->db->where('DET_MST_KELOMPOK_RUANG.MST_KEL_RU_MKELRU_KODE', $id); 
		$this->db->order_by("MST_RUANG_MSR_KODE", "asc");
		$data = $this->db->get();
		return $data;
	}

    function get_mst_kelompok_ruang_by_id($id) {
		$this->db->select('MKELRU_KODE, MKELRU_NAMA, MKELRU_ISAKTIF');
		$this->db->from('MST_KELOMPOK_RUANG');
		$this->db->where('MKELRU_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
    }


	public function update_kelRuang($id, $data)
	{
		$this->db->where('MKELRU_KODE', $id);
		$this->db->update('MST_KELOMPOK_RUANG', $data); 
		return $this->db->affected_rows();
	}

	public function save_kelRuang($data)
	{
		$data_result = $this->db->query("SELECT * FROM MST_KELOMPOK_RUANG WHERE MKELRU_KODE ='" . $data['MKELRU_KODE'] . "' ");
        if ($data_result->num_rows() > 0) {
			return "3";
			// return $data_result;
		}else{
			$this->db->set('MKELRU_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->insert('MST_KELOMPOK_RUANG', $data);
			return "2";
		}
	}
    
    function delete($id) {
		$this->db->where('MKELRU_KODE', $id);
		$this->db->delete('MST_KELOMPOK_RUANG');
    }
    

	//data tabels kelompok ruang
	var $table = 'MST_KELOMPOK_RUANG';
	var $column_order = array('MKELRU_KODE','MKELRU_NAMA','MKELRU_ISAKTIF',null); //set column field database for datatable orderable
	var $column_search = array('MKELRU_KODE','MKELRU_NAMA','MKELRU_ISAKTIF'); //set column field database for datatable searchable just firstname , lastname , address are searchable
    var $order = array('MKELRU_KODE' => 'asc'); // default order 
	
	function dbsFunctionDataTabelKelRuang(){
		$this->db->select('MKELRU_KODE, MKELRU_NAMA, MKELRU_ISAKTIF');
		$this->db->from('MST_KELOMPOK_RUANG');

		if ($GLOBALS['ruangRawatAktifSrc']!==''){
			$this->db->where('MKELRU_ISAKTIF', $GLOBALS['ruangRawatAktifSrc']);
		}
		if (!empty($GLOBALS['KelompokRuangSrc'])){
			$this->db->where('MKELRU_KODE', $GLOBALS['KelompokRuangSrc']);
		}
		/*if (!empty($GLOBALS['ruangRawatSrc'])){
			$this->db->where('MST_UNIT_INST_MINS_KD_REF', $GLOBALS['ruangRawatSrc']);
		}*/

	}

    private function _get_datatables_query()
	{
        // $this->db->from($this->table);
        $this->dbsFunctionDataTabelKelRuang();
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
		$GLOBALS['KelompokRuangSrc'] = $inputs['KelompokRuang'];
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
		 //$this->db->from($this->table);
        $this->dbsFunctionDataTabelKelRuang();

		return $this->db->count_all_results();
	}

	

// =============================================================
////////////////////////////////////////////////////////////////////
// model from detail kelompok ruang ======================================
// =============================================================
	var $table2 = 'DET_MST_KELOMPOK_RUANG';
	 
	var $column_order2 = array('DMKELRU_KODE,MST_KEL_RU_MKELRU_KODE,MKELRU_NAMA,MST_RUANG_MSR_KODE,MSR_NAMA,DMKELRU_IS_LAYAN_ASING,DMKELRU_IS_LAYAN_LOKAL,DMKELRU_IS_LAYAN_ANAK,DMKELRU_ISAKTIF',null);//set column field database for datatable orderable
	
	var $column_search2 = array('DMKELRU_KODE,MST_KEL_RU_MKELRU_KODE,MKELRU_NAMA,MST_RUANG_MSR_KODE,MSR_NAMA,DMKELRU_IS_LAYAN_ASING,DMKELRU_IS_LAYAN_LOKAL,DMKELRU_IS_LAYAN_ANAK,DMKELRU_ISAKTIF');//set column field database for datatable searchable just firstname , lastname , address are searchable

	var $order2 = array('DMKELRU_KODE' => 'asc'); // default order 

	
	function get_datatables_detkelruang($inputs)
	{
		$GLOBALS['KelompokRuangSrc'] = $inputs['KelompokRuang'];
		$GLOBALS['ruangRawatSrc'] = $inputs['ruangRawat'];
		$GLOBALS['ruangRawatAktifSrc'] =$inputs['ruangRawatAktif'];

		$this->_get_datatables_query_kamar();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
	}

	function dbsFunctionDataTabelDetKelRuang(){
		$this->db->select('DMKELRU_KODE,MST_KEL_RU_MKELRU_KODE,MKELRU_NAMA,MST_RUANG_MSR_KODE,MSR_NAMA,DMKELRU_IS_LAYAN_ASING,DMKELRU_IS_LAYAN_LOKAL,DMKELRU_IS_LAYAN_ANAK,DMKELRU_ISAKTIF');
		$this->db->from('DET_MST_KELOMPOK_RUANG');
        $this->db->join('MST_KELOMPOK_RUANG', 'DET_MST_KELOMPOK_RUANG.MST_KEL_RU_MKELRU_KODE = MST_KELOMPOK_RUANG.MKELRU_KODE', 'left');
        $this->db->join('MST_RUANG', 'DET_MST_KELOMPOK_RUANG.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE', 'left');

        if (($GLOBALS['ruangRawatAktifSrc']!=='') && (!empty($GLOBALS['ruangRawatAktifSrc'])) && (!is_null($GLOBALS['ruangRawatAktifSrc'])) ){
			$this->db->where('DMKELRU_ISAKTIF', $GLOBALS['ruangRawatAktifSrc']);
		}
		if (!empty($GLOBALS['KelompokRuangSrc'])){
			$this->db->where('MST_KEL_RU_MKELRU_KODE', $GLOBALS['KelompokRuangSrc']);
		}
		if (!empty($GLOBALS['ruangRawatSrc'])){
			$this->db->where('MST_RUANG_MSR_KODE', $GLOBALS['ruangRawatSrc']);
		}

	}

	private function _get_datatables_query_kamar()
	{
        // $this->db->from($this->table);
        $this->dbsFunctionDataTabelDetKelRuang();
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

	function count_filtered_detKelRuang()
	{
		$this->_get_datatables_query_kamar();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_detKelRuang()
	{
        $this->dbsFunctionDataTabelDetKelRuang();
		return $this->db->count_all_results();
	}

	function get_newCode_kelRuang_model()
	{
		
		$this->db->select("to_char(mod(max(to_number(MKELRU_KODE,'999'))+1, 1000),'FM000') AS NEW_CODE_KELRUANG");
		$this->db->from("MST_KELOMPOK_RUANG");
		$qry = $this->db->get();
        return $qry;
	}
	//end query data tabel kamar


	// =============================================================
////////////////////////////////////////////////////////////////////
// model from kelompok ruang by click======================================
// =============================================================
	var $table4 = 'DET_MST_KELOMPOK_RUANG';
	var $column_order4 = array('DMKELRU_KODE,MST_KEL_RU_MKELRU_KODE,MKELRU_NAMA,MST_RUANG_MSR_KODE,MSR_NAMA,DMKELRU_IS_LAYAN_ASING,DMKELRU_IS_LAYAN_LOKAL,DMKELRU_IS_LAYAN_ANAK,DMKELRU_ISAKTIF',null); //set column field database for datatable orderable
	var $column_search4 = array('DMKELRU_KODE,MST_KEL_RU_MKELRU_KODE,MKELRU_NAMA,MST_RUANG_MSR_KODE,MSR_NAMA,DMKELRU_IS_LAYAN_ASING,DMKELRU_IS_LAYAN_LOKAL,DMKELRU_IS_LAYAN_ANAK,DMKELRU_ISAKTIF'); //set column field database for datatable searchable just firstname , lastname , address are searchable
	var $order4 = array('DMKELRU_KODE' => 'asc'); // default order 
	var $id_pKamar;
	
	function get_datatables_detkelruang_click($id)
	{
		$GLOBALS['id_pKamar'] = $id;
		$this->_get_datatables_query_kamar_click();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
	}

	function dbsFunctionDataTabelDetKelRuangClick(){
		$this->db->select('DMKELRU_KODE,MST_KEL_RU_MKELRU_KODE,MKELRU_NAMA,MST_RUANG_MSR_KODE,MSR_NAMA,DMKELRU_IS_LAYAN_ASING,DMKELRU_IS_LAYAN_LOKAL,DMKELRU_IS_LAYAN_ANAK,DMKELRU_ISAKTIF');
		$this->db->from('DET_MST_KELOMPOK_RUANG');
        $this->db->join('MST_KELOMPOK_RUANG', 'DET_MST_KELOMPOK_RUANG.MST_KEL_RU_MKELRU_KODE = MST_KELOMPOK_RUANG.MKELRU_KODE', 'left');
        $this->db->join('MST_RUANG', 'DET_MST_KELOMPOK_RUANG.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE', 'left');
		$this->db->where('MST_KEL_RU_MKELRU_KODE', $GLOBALS['id_pKamar'] );
	}

	private function _get_datatables_query_kamar_click()
	{
        // $this->db->from($this->table);
        $this->dbsFunctionDataTabelDetKelRuangClick();
		$i = 0;
	
		foreach ($this->column_search4 as $item) // loop column 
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

				if(count($this->column_search4) - 1 == $i) //last loop
					$this->db->group_end(); //close bracket
			}
			$i++;
		}
		
		if(isset($_POST['order'])) // here order processing
		{
			$this->db->order_by($this->column_order4[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order4))
		{
			$order = $this->order4;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function count_filtered_detKelRuang_click()
	{
		$this->_get_datatables_query_kamar_click();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_detKelRuang_click()
	{
        $this->dbsFunctionDataTabelDetKelRuangClick();
		return $this->db->count_all_results();
	}

	function get_newCode_detKelRuang_model()
	{
		
		$this->db->select("to_char(mod(max(to_number(DMKELRU_KODE,'999'))+1, 1000),'FM000') AS NEW_CODE_KELRUANG");
		$this->db->from("DET_MST_KELOMPOK_RUANG");
		$qry = $this->db->get();
        return $qry;
	}
	//end query data tabel det kelompok ruang by click

	

	function delete_detKelRuang($id) {
		$this->db->where('DMKELRU_KODE', $id);
		$this->db->delete('DET_MST_KELOMPOK_RUANG');
	}

	function get_detKelRuang_by_id($id) {
		$this->db->select('DMKELRU_KODE,MST_KEL_RU_MKELRU_KODE,MST_RUANG_MSR_KODE,DMKELRU_IS_LAYAN_ASING,DMKELRU_IS_LAYAN_LOKAL,DMKELRU_IS_LAYAN_ANAK,DMKELRU_ISAKTIF');	
		$this->db->from('DET_MST_KELOMPOK_RUANG');
		$this->db->where('DMKELRU_KODE', $id);
		$qry = $this->db->get();
		return $qry;
	}

	
	public function save_detKelRuang($data)
	{
		$data_result = $this->db->query("SELECT * FROM DET_MST_KELOMPOK_RUANG WHERE DMKELRU_KODE ='".$data['DMKELRU_KODE']."'");
        if ($data_result->num_rows() > 0) {
			return "3";
		}else{
			$this->db->set('DMKELRU_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->insert('DET_MST_KELOMPOK_RUANG', $data);
			return "2";
		}
	}

	public function update_detKelRuang($id, $data)
	{
		$this->db->set('DMKELRU_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->where('DMKELRU_KODE', $id);
		$this->db->update('DET_MST_KELOMPOK_RUANG', $data);
		return $this->db->affected_rows();
		// return "1";
	}





	// =============================================================
	////////////////////////////////////////////////////////////////////
	// model from bed rawat======================================
	// =============================================================
	var $table3 = 'DET_MST_KELOMPOK_RUANG_KLS';
	var $column_order3 = array('DMKELRUK_KODE,DET_MST_KEL_RU_DMKELRU_KODE,REF_KLS_RKLS_KODE,RKLS_NAMA,DMKELRUK_ISAKTIF',null); //set column field database for datatable orderable
	var $column_search3 = array('DMKELRUK_KODE'); //set column field database for datatable searchable just firstname , lastname , address are searchable
	var $order3= array('DMKELRUK_KODE' => 'asc'); // default order 
	var $id_pBed;

	function get_datatables_kelas($id)
	{
		$GLOBALS['id_pBed'] = $id;
		$this->_get_datatables_query_kelas();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
	}

	function dbsFunctionDataTabelKelas(){
		$this->db->select('DMKELRUK_KODE,DET_MST_KEL_RU_DMKELRU_KODE,REF_KLS_RKLS_KODE,RKLS_NAMA,DMKELRUK_ISAKTIF');
		$this->db->from('DET_MST_KELOMPOK_RUANG_KLS');
		
		$this->db->join('REF_KELAS', 'REF_KLS_RKLS_KODE = RKLS_KODE', 'left');

		$this->db->where('DET_MST_KEL_RU_DMKELRU_KODE', $GLOBALS['id_pBed'] );
	}

	private function _get_datatables_query_kelas()
	{
		// $this->db->from($this->table);
		$this->dbsFunctionDataTabelKelas();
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

	function count_filtered_kelas()
	{
		$this->_get_datatables_query_kelas();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_kelas()
	{
		$this->dbsFunctionDataTabelKelas();
		return $this->db->count_all_results();
	}
	//end query data tabel kamar

	function get_newCode_kelas_model()
	{
		
		$this->db->select("to_char(mod(max(to_number(DMKELRUK_KODE,'999'))+1, 1000),'FM000') AS NEW_CODE_KELRUANG");
		$this->db->from("DET_MST_KELOMPOK_RUANG_KLS");
		$qry = $this->db->get();
        return $qry;
	}

	function delete_kelas($id) {
		$this->db->where('DMKELRUK_KODE', $id);
		$this->db->delete('DET_MST_KELOMPOK_RUANG_KLS');
	}
	
	function get_kelas_by_id($id) {
		$this->db->select('DMKELRUK_KODE,DET_MST_KEL_RU_DMKELRU_KODE,REF_KLS_RKLS_KODE,DMKELRUK_ISAKTIF');
		$this->db->from('DET_MST_KELOMPOK_RUANG_KLS');
		$this->db->where('DMKELRUK_KODE', $id); 
		$qry = $this->db->get();
        return $qry;
	}
	
	

	public function save_kelas($data)
	{
		$data_result = $this->db->query("SELECT * FROM DET_MST_KELOMPOK_RUANG_KLS WHERE DMKELRUK_KODE ='" . $data['DMKELRUK_KODE'] . "' ");
        if ($data_result->num_rows() > 0) {
			return "3";
		}else{
			$this->db->set('DMKELRUK_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->insert('DET_MST_KELOMPOK_RUANG_KLS', $data);
			return "2";

		}
	}

	public function update_kelas($id, $data)
	{
		$this->db->set('DMKELRUK_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->where('DMKELRUK_KODE', $id);
		$this->db->update('DET_MST_KELOMPOK_RUANG_KLS', $data); 
		return $this->db->affected_rows();
	}


}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */
