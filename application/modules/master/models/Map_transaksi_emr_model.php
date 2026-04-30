<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_transaksi_emr_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    function get_map_transaksi_emr($key)
    {
        $this->db->select('MTE_KODE, REF_JENIS_PELAYANAN_RJPLY_KODE, MST_UNIT_INSTALASI_MINS_KODE, REF_TRANS_EMR_RTE_KODE, MST_KAT_EMR_MKEMR_KODE, MTE_JENIS, MTE_FILE_NAME, MST_DIV_PLY_MDPLY_KODE, MTE_FILE_NAME_VIEW, MTE_IS_REQUIRED, MST_MODUL_MM_ID, MAP_TRANSAKSI_EMR.MST_SMF_MSMF_KODE, MTE_ISAKTIF, MTE_IS_REQUIRED, MTE_USERUPDATE, RTE_NAMA, MKEMR_LABEL, MM_NAMA, MSMF_NAMA, MDPLY_NAMA');
        $this->db->from('MAP_TRANSAKSI_EMR');
        $this->db->join('REF_TRANSAKSI_EMR', 'REF_TRANS_EMR_RTE_KODE = RTE_KODE', 'left');
        $this->db->join('MST_KATEGORI_EMR', 'MST_KAT_EMR_MKEMR_KODE = MKEMR_KODE', 'left');
        $this->db->join('MST_MODUL', 'MST_MODUL_MM_ID = MM_MODULID', 'left');
        $this->db->join('MST_SMF', 'MAP_TRANSAKSI_EMR.MST_SMF_MSMF_KODE = MSMF_KODE', 'left');
        $this->db->join('MST_DIVISI_PELAYANAN', 'MST_DIV_PLY_MDPLY_KODE = MDPLY_KODE', 'left');
        $this->db->where("MTE_KODE", $key);
        $qry = $this->db->get();
        return $qry;
    }

    function insert($data)
    {
        try {
            $this->db->set('MTE_LASTUPDATE', 'SYSDATE', FALSE);
            $qry = $this->db->insert('MAP_TRANSAKSI_EMR', $data);
            if (!$qry) {
                throw new Exception('error in query');
                return false;
            }
            return $qry;
        } catch (Exception $e) {
            pr($e);
            return;
        }
    }

    function update($data, $id)
    {
        try {
            $this->db->set('MTE_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->where('MTE_KODE', $id);
            $qry = $this->db->update('MAP_TRANSAKSI_EMR', $data);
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
        return $this->db->delete('MAP_TRANSAKSI_EMR', array('MTE_KODE' => $id));
    }

    var $table = 'MAP_TRANSAKSI_EMR';
    var $column_order = array('MTE_KODE');
    var $column_search = array('MTE_KODE');

    private function _get_datatables_query()
    {
        $this->db->select('MTE_KODE, REF_JENIS_PELAYANAN_RJPLY_KODE, MST_UNIT_INSTALASI_MINS_KODE, REF_TRANS_EMR_RTE_KODE, MST_KAT_EMR_MKEMR_KODE, MTE_JENIS, MTE_FILE_NAME, MST_DIV_PLY_MDPLY_KODE, MTE_FILE_NAME_VIEW, MTE_IS_REQUIRED, MST_MODUL_MM_ID, MAP_TRANSAKSI_EMR.MST_SMF_MSMF_KODE, MTE_ISAKTIF, MTE_IS_REQUIRED, MTE_USERUPDATE, RTE_NAMA, MKEMR_LABEL, MM_NAMA, MSMF_NAMA, MST_DIVISI_PELAYANAN.MDPLY_NAMA, MUI2.MINS_NAMA as MUI2_NAMA');
        $this->db->from('MAP_TRANSAKSI_EMR');
        $this->db->join('REF_TRANSAKSI_EMR', 'REF_TRANS_EMR_RTE_KODE = RTE_KODE', 'left');
        $this->db->join('MST_KATEGORI_EMR', 'MST_KAT_EMR_MKEMR_KODE = MKEMR_KODE', 'left');
        $this->db->join('MST_MODUL', 'MST_MODUL_MM_ID = MM_MODULID', 'left');
        $this->db->join('MST_SMF', 'MAP_TRANSAKSI_EMR.MST_SMF_MSMF_KODE = MSMF_KODE', 'left');
        $this->db->join('MST_DIVISI_PELAYANAN', 'MST_DIV_PLY_MDPLY_KODE = MDPLY_KODE', 'left');
        $this->db->join('MST_UNIT_INSTALASI MUI2', 'MST_DIVISI_PELAYANAN.MST_UNIT_INS_MINS_KODE = MUI2.MINS_KODE', 'left');
        $this->db->order_by('MTE_KODE', 'asc');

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

    public function getListJenisPelayanan()
    {
        $this->db->select('RJPLY_KODE AS "id"');
        $this->db->select('RJPLY_NAMA AS "text"', FALSE);
        $this->db->from('REF_JENIS_PELAYANAN');
        $this->db->where('RJPLY_ISAKTIF', '1');
        $data = $this->db->get()->result_array();
        return $data;
    }

    public function getListMasterUnitInstalasi()
    {
        $this->db->select('MINS_KODE AS "id"');
        $this->db->select('MINS_KODE || \' - \' || MINS_NAMA AS "text"', FALSE);
        $this->db->from('MST_UNIT_INSTALASI');
        $this->db->where('MINS_ISAKTIF', '1');
        $this->db->order_by('MINS_KODE', 'ASC');
        $data = $this->db->get()->result_array();
        return $data;
    }

    public function getListRefTransaksiEmr($key)
    {
        $this->db->like('lower(RTE_NAMA)', $key);
        $this->db->select('RTE_KODE AS "id"');
        $this->db->select('RTE_NAMA AS "text"', FALSE);
        $this->db->from('REF_TRANSAKSI_EMR');
        $this->db->where('RTE_ISAKTIF', '1');
        $this->db->order_by('RTE_URUTAN', 'ASC');
        $data = $this->db->get()->result_array();
        return $data;
    }

    public function getListMasterKategoriEmr($key)
    {
        $this->db->like('lower(MKEMR_LABEL)', $key);
        $this->db->select('MKEMR_KODE AS "id"');
        $this->db->select('MKEMR_LABEL AS "text"', FALSE);
        $this->db->from('MST_KATEGORI_EMR');
        $this->db->where('MKEMR_ISAKTIF', '1');
        $this->db->order_by('MKEMR_NOURUT', 'ASC');
        $data = $this->db->get()->result_array();
        return $data;
    }

    public function getListMasterModel($key)
    {
        $this->db->like('lower(MM_NAMA)', $key);
        $this->db->select('MM_MODULID AS "id"');
        $this->db->select('MM_NAMA AS "text"', FALSE);
        $this->db->from('MST_MODUL');
        $this->db->where('MM_ISAKTIF', '1');
        $this->db->order_by('MM_URUTAN', 'ASC');
        $data = $this->db->get()->result_array();
        return $data;
    }

    public function getListDivisiPelayanan($key)
    {
        $this->db->like('lower(MDPLY_NAMA)', $key);
        $this->db->select('MDPLY_KODE AS "id"');
        $this->db->select('MDPLY_NAMA || \' - \' || MINS_NAMA AS "text"', FALSE);
        $this->db->from('MST_DIVISI_PELAYANAN');
        $this->db->join('MST_UNIT_INSTALASI', 'MST_UNIT_INS_MINS_KODE = MINS_KODE');
        $this->db->where('MDPLY_ISAKTIF', '1');
        $this->db->order_by('MDPLY_NAMA', 'ASC');
        $data = $this->db->get()->result_array();
        return $data;
    }

    public function getListMasterSmf($key)
    {
        $this->db->like('lower(MSMF_NAMA)', $key);
        $this->db->select('MSMF_KODE AS "id"');
        $this->db->select('MSMF_NAMA AS "text"', FALSE);
        $this->db->from('MST_SMF');
        $this->db->where('MSMF_ISAKTIF', '1');
        $this->db->order_by('MSMF_NAMA', 'ASC');
        $data = $this->db->get()->result_array();
        return $data;
    }
}
