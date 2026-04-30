<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_pemeriksaan_instalasi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_map_pemeriksaan_instalasi_by_id($id)
    {
        $this->db->select('MPINS_ID, MST_INSTALASI_MINS_KODE, MAP_PMRKS_PROD_MPPR_ID, MPINS_ISAKTIF, MPINS_URUTAN, MINS_NAMA, MPPR_NAMA');
        $this->db->from('MAP_PEMERIKSAAN_INSTALASI');
        $this->db->join('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MAP_PEMERIKSAAN_INSTALASI.MST_INSTALASI_MINS_KODE');
        $this->db->join('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_PRODUK.MPPR_ID = MAP_PEMERIKSAAN_INSTALASI.MAP_PMRKS_PROD_MPPR_ID');
        $this->db->where('MPINS_ID', $id);
        $this->db->order_by('MPINS_ID', 'asc');
        return $this->db->get();
    }

    function insert($data) {
        try {
            $this->db->set('MPINS_LASTUPDATE', 'SYSDATE', FALSE);
            $qry = $this->db->insert('MAP_PEMERIKSAAN_INSTALASI', $data);
            if (!$qry) {
                throw new Exception('error in query');
                return false;
            }
            return $qry;
        } catch (Exception $e) {
            return;
        }
    }

    function update($data, $id) {
        try {
            $this->db->set('MPINS_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->where('MPINS_ID', $id);
            $qry = $this->db->update('MAP_PEMERIKSAAN_INSTALASI', $data);
            if (!$qry) {
                throw new Exception('error in query');
                return false;
            }
            return $qry;
        } catch (Exception $e) {
            return;
        }
    }

    function delete($id) {
        return $this->db->delete('MAP_PEMERIKSAAN_INSTALASI', array('MPINS_ID' => $id));
    }

    var $table = 'MAP_PEMERIKSAAN_INSTALASI';
    var $column_order = array('MPINS_ID, MST_INSTALASI_MINS_KODE, MAP_PMRKS_PROD_MPPR_ID, MPINS_ISAKTIF, MPINS_URUTAN, MINS_NAMA, MPPR_NAMA');
    var $column_search = array('MPINS_ID, MST_INSTALASI_MINS_KODE, MAP_PMRKS_PROD_MPPR_ID, MPINS_ISAKTIF, MPINS_URUTAN, MINS_NAMA, MPPR_NAMA');
    
    private function _get_datatables_query()
	{
        $this->db->select('MPINS_ID, MST_INSTALASI_MINS_KODE, MAP_PMRKS_PROD_MPPR_ID, MPINS_ISAKTIF, MPINS_URUTAN, MINS_NAMA || \' - \' || MINS_LABEL as "NAMA_INSTALASI", MPPR_NAMA');
        $this->db->from('MAP_PEMERIKSAAN_INSTALASI');
        $this->db->join('MST_UNIT_INSTALASI', 'MST_UNIT_INSTALASI.MINS_KODE = MAP_PEMERIKSAAN_INSTALASI.MST_INSTALASI_MINS_KODE');
        $this->db->join('MAP_PEMERIKSAAN_PRODUK', 'MAP_PEMERIKSAAN_PRODUK.MPPR_ID = MAP_PEMERIKSAAN_INSTALASI.MAP_PMRKS_PROD_MPPR_ID');
        $this->db->order_by('MPINS_ID', 'asc');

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
    
    function get_datatables()
	{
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
		$this->db->from($this->table);
		return $this->db->count_all_results();
    }

    function isValidKode($kode){
        $sql = "SELECT MPINS_ID FROM MAP_PEMERIKSAAN_INSTALASI WHERE MPINS_ID = '$kode'";
        $data = $this->db->query($sql)->result();
        if(empty($data)){
            return true;
        } else {
            return false;
        }
    }

}
