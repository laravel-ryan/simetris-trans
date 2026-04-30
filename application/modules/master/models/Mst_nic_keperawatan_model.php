<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_nic_keperawatan_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    function get_mst_nic_kep_by_id($key)
    {
        $this->db->select("MNICKEP_KODE, MNICKEP_MDKEP_KODE, MNICKEP_NAMA, MNICKEP_TERMINAL, MNICKEP_ISAKTIF, MNICKEP_PARENT, MNICKEP_JENIS_TINDAKAN");
        $this->db->from('MST_NIC_KEPRWT');
        // $this->db->join('MST_DOMAIN_DIAG_KEPRWT', 'MDKEP_MDDKEP_KODE = MDDKEP_KODE', 'LEFT');
        $this->db->where("MNICKEP_KODE", $key);
        $qry = $this->db->get();
        return $qry;
    }

    public function get_list_parent($key)
    {
        $this->db->like('LOWER(MNICKEP_NAMA)', $key, 'both');
        $this->db->select('MNICKEP_KODE AS "id"');
        $this->db->select('MNICKEP_NAMA AS "text"', FALSE);
        $this->db->from('MST_NIC_KEPRWT');
        $this->db->where('MNICKEP_ISAKTIF', '1');
        $this->db->where('MNICKEP_TERMINAL', 'T');
        $this->db->order_by('MNICKEP_NAMA', 'asc');
        $data = $this->db->get()->result_array();
        return $data;
    }

    function insert($data)
    {
        try {
            $this->db->set('MNICKEP_LASTUPDATE', 'SYSDATE', FALSE);
            $qry = $this->db->insert('MST_NIC_KEPRWT', $data);
            if (!$qry) {
                throw new Exception('error in query');
                return false;
            }
            return $qry;
        } catch (Exception $e) {
            return;
        }
    }

    function update($data, $id)
    {
        try {
            $this->db->set('MNICKEP_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->where('MNICKEP_KODE', $id);
            $qry = $this->db->update('MST_NIC_KEPRWT', $data);
            if (!$qry) {
                throw new Exception('error in query');
                return false;
            }
            return $qry;
        } catch (Exception $e) {
            return;
        }
    }

    function delete($id)
    {
        return $this->db->delete('MST_NIC_KEPRWT', array('MNICKEP_KODE' => $id));
    }

    var $table = 'MST_NIC_KEPRWT';
    var $column_order = array('MNICKEP_KODE, MNICKEP_NAMA');
    var $column_search = array('MNICKEP_NAMA');

    private function _get_datatables_query()
    {
        $this->db->select("MNICKEP_KODE, MNICKEP_MDKEP_KODE, MNICKEP_NAMA, MNICKEP_TERMINAL, MNICKEP_ISAKTIF, MNICKEP_PARENT, MNICKEP_JENIS_TINDAKAN");
        $this->db->from('MST_NIC_KEPRWT');
        // $this->db->join('MST_DOMAIN_DIAG_KEPRWT', 'MDKEP_MDDKEP_KODE = MDDKEP_KODE', 'LEFT');
        $this->db->order_by("MNICKEP_KODE", 'asc');

        $i = 0;

        foreach ($this->column_search as $item) // loop column 
        {
            if ($_POST['search']['value']) // if datatable send POST for search
            {

                if ($i === 0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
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

    public function get_list_mst_domain_diag_kep($key)
    {
        $this->db->like('LOWER(MDDKEP_NAMA)', $key, 'both');
        $this->db->select('MDDKEP_KODE AS "id"');
        $this->db->select('MDDKEP_NAMA AS "text"', FALSE);
        $this->db->from('MST_DOMAIN_DIAG_KEPRWT');
        $this->db->where('MDDKEP_ISAKTIF', '1');
        $this->db->order_by('MDDKEP_NAMA', 'asc');
        $data = $this->db->get()->result_array();
        return $data;
    }

}
