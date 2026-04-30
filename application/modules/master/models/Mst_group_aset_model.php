<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_group_aset_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_mst_group_aset_by_id($id)
    {
        $this->db->select('M1.MGA_KODE, M1.MGA_NAMA, M1.MGA_ISAKTIF, M1.MGA_PARENT, M1.MGA_JENIS, M1.MGA_URUTAN_TAMPIL, M1.REF_CETAK_DOK_RCDOK_KODE, RCD.RCDOK_NAMA, MGA1.MGA_NAMA as NAMAPARENT');
        $this->db->from('MST_GROUP_ASET M1');
        $this->db->join('REF_CETAK_DOK RCD', 'RCD.RCDOK_KODE = M1.REF_CETAK_DOK_RCDOK_KODE', 'LEFT');
        $this->db->join('MST_GROUP_ASET MGA1', 'MGA1.MGA_KODE = M1.MGA_PARENT', 'LEFT');
        $this->db->where('M1.MGA_KODE', $id);
        $this->db->order_by('M1.MGA_KODE', 'asc');
        return $this->db->get();
    }

    function insert($data) {
        try {
            $this->db->set('MGA_LASTUPDATE', 'SYSDATE', FALSE);
            $qry = $this->db->insert('MST_GROUP_ASET', $data);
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
            $this->db->set('MGA_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->where('MGA_KODE', $id);
            $qry = $this->db->update('MST_GROUP_ASET', $data);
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
        return $this->db->delete('MST_GROUP_ASET', array('MGA_KODE' => $id));
    }

    var $table = 'MST_GROUP_ASET';
    var $column_order = array('MGA_KODE, MGA_NAMA, MGA_ISAKTIF, MGA_PARENT, MGA_JENIS, MGA_URUTAN_TAMPIL, REF_CETAK_DOK_RCDOK_KODE, RCDOK_NAMA');
    var $column_search = array('MGA_KODE, MGA_NAMA, MGA_PARENT, MGA_JENIS, MGA_URUTAN_TAMPIL, RCDOK_NAMA');
    
    private function _get_datatables_query()
	{
        $this->db->select('M1.MGA_KODE, M1.MGA_NAMA, M1.MGA_ISAKTIF, M1.MGA_PARENT, M1.MGA_JENIS, M1.MGA_URUTAN_TAMPIL, M1.REF_CETAK_DOK_RCDOK_KODE, RCD.RCDOK_NAMA, MGA1.MGA_NAMA as NAMAPARENT');
        $this->db->from('MST_GROUP_ASET M1');
        $this->db->join('REF_CETAK_DOK RCD', 'RCD.RCDOK_KODE = M1.REF_CETAK_DOK_RCDOK_KODE', 'LEFT');
        $this->db->join('MST_GROUP_ASET MGA1', 'MGA1.MGA_KODE = M1.MGA_PARENT', 'LEFT');
        $this->db->order_by('M1.MGA_KODE', 'asc');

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
        $sql = "SELECT MGA_KODE FROM MST_GROUP_ASET WHERE MGA_KODE = '$kode'";
        $data = $this->db->query($sql)->result();
        if(empty($data)){
            return true;
        } else {
            return false;
        }
    }

}
