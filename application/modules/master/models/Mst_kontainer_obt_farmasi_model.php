<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_kontainer_obt_farmasi_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function get_unit_kontainer_by_id($id) {
        $this->db->select('fk.RKOF_KODE, fk.SET_GUDANG_SGBRGM_KODE, fk.RKOF_NAMA, fk.RKOF_MAX_ISI,
        fk.RKOF_ISAKTIF, fk.RKOF_LABEL, fk.RKOF_NO_URUT, gm.SGBRGM_NAMA');
        $this->db->join('SET_GUDANG_BARANG_MEDIS gm', 'fk.SET_GUDANG_SGBRGM_KODE = gm.SGBRGM_KODE', 'left');
        $this->db->order_by('fk.RKOF_KODE', 'asc');
        $qry = $this->db->get_where('REF_KONTAINER_OBAT_FARMASI fk', array('fk.RKOF_KODE' => $id));
        return $qry->result();
    }

    function getAllParentGudangFar() {
        $this->db->select('SGBRGM_KODE, SGBRGM_NAMA');
        $this->db->from('SET_GUDANG_BARANG_MEDIS');
        $this->db->where('SGBRGM_ISAKTIF', '1');
        $this->db->order_by('SGBRGM_KODE', 'asc');
        $qry = $this->db->get();
        return $qry;
    }

    function delete($id) {
        return $this->db->delete('REF_KONTAINER_OBAT_FARMASI', array('RKOF_KODE' => $id));
    }

    function update($data, $id) {
        $this->db->where('RKOF_KODE', $id);
        $this->db->set('RKOF_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->update('REF_KONTAINER_OBAT_FARMASI', $data);
        return $qry;
    }

    function insert($data) {
        $this->db->set('RKOF_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->insert('REF_KONTAINER_OBAT_FARMASI', $data);
        return $qry;
    }

    function cekKontainer($id) {
        return $this->db->query("SELECT * FROM REF_KONTAINER_OBAT_FARMASI WHERE RKOF_KODE = '.$id.'")->result();
    }
    

    //data tabels
    private function _get_datatables_query()
    {
        // $this->db->from($this->table);
        $this->db->select('fk.RKOF_KODE, fk.SET_GUDANG_SGBRGM_KODE, fk.RKOF_NAMA, fk.RKOF_MAX_ISI,
        fk.RKOF_ISAKTIF, fk.RKOF_LABEL, fk.RKOF_NO_URUT, gm.SGBRGM_NAMA');
        $this->db->from('REF_KONTAINER_OBAT_FARMASI fk');
        $this->db->join('SET_GUDANG_BARANG_MEDIS gm', 'fk.SET_GUDANG_SGBRGM_KODE = gm.SGBRGM_KODE', 'left');
        $this->db->order_by('fk.RKOF_KODE', 'asc');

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


}

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */