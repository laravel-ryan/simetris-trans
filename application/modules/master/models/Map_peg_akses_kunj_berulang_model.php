<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_peg_akses_kunj_berulang_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    function get_map_peg_akses_kunj_berulang_by_id($key)
    {
        $this->db->select('MPAKB_ID, REF_KD_KUNJ_ULANG_RKKBER_KODE, MST_PEGAWAI_MPG_KODE, MPAKB_ISAKTIF, MPAKB_USERUPDATE, RKKBER_NAMA, MPG_NAMA');
        $this->db->from('MAP_PEG_AKSES_KUNJ_BERULANG');
        $this->db->join('MST_PEGAWAI', 'MST_PEGAWAI_MPG_KODE = MPG_KODE', 'LEFT');
        $this->db->join('REF_KODE_KUNJ_BERULANG', 'REF_KD_KUNJ_ULANG_RKKBER_KODE = RKKBER_KODE', 'LEFT');
        $this->db->where("MPAKB_ID", $key);
        $qry = $this->db->get();
        return $qry;
    }

    function insert($data)
    {
        try {
            $this->db->set('MPAKB_LASTUPDATE', 'SYSDATE', FALSE);
            $qry = $this->db->insert('MAP_PEG_AKSES_KUNJ_BERULANG', $data);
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
            $this->db->set('MPAKB_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->where('MPAKB_ID', $id);
            $qry = $this->db->update('MAP_PEG_AKSES_KUNJ_BERULANG', $data);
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
        return $this->db->delete('MAP_PEG_AKSES_KUNJ_BERULANG', array('MPAKB_ID' => $id));
    }

    var $table = 'MAP_PEG_AKSES_KUNJ_BERULANG';
    var $column_order = array('MPAKB_ID, RKKBER_NAMA, MPG_NAMA');
    var $column_search = array('RKKBER_NAMA, MPG_NAMA');

    private function _get_datatables_query()
    {
        $this->db->select('MPAKB_ID, REF_KD_KUNJ_ULANG_RKKBER_KODE, MST_PEGAWAI_MPG_KODE, MPAKB_ISAKTIF, MPAKB_USERUPDATE, RKKBER_NAMA, MPG_NAMA');
        $this->db->from('MAP_PEG_AKSES_KUNJ_BERULANG');
        $this->db->join('MST_PEGAWAI', 'MST_PEGAWAI_MPG_KODE = MPG_KODE', 'LEFT');
        $this->db->join('REF_KODE_KUNJ_BERULANG', 'REF_KD_KUNJ_ULANG_RKKBER_KODE = RKKBER_KODE', 'LEFT');
        $this->db->order_by('MPAKB_ID', 'asc');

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

    public function getListPegawai($key)
    {
        $this->db->select('MP.MPG_KODE AS "id"');
        $this->db->select('TRIM(MP.MPG_GELAR_DEPAN || UPPER(MP.MPG_NAMA) || MP.MPG_GELAR_BELAKANG || \' - \' || MP.MPG_NIP || \' - \' || MU.MSU_NAMA) AS "text"', FALSE);
        $this->db->from('MST_PEGAWAI MP');
        $this->db->join('TRANS_UNIT_PEGAWAI TUP', 'TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE', 'left');
        $this->db->join('MST_UNIT MU', 'TUP.MST_UNIT_MSU_KODE = MU.MSU_KODE', 'left');
        $this->db->where("MP.MPG_ISAKTIF", '1');
        $this->db->where("TUP.TUP_ISAKTIF", '1');
        $this->db->group_start(); // Memulai klausa WHERE tambahan
        $this->db->where('TUP.TUP_TGL_SKAKHIR >=', 'SYSDATE', FALSE); // Menggunakan FALSE untuk menghindari pemasangan kutipan oleh Active Record
        $this->db->or_where('TUP.TUP_TGL_SKAKHIR IS NULL');
        $this->db->group_end();
        $this->db->group_start(); // Memulai klausa WHERE tambahan
        $this->db->like('LOWER(MP.MPG_NAMA)', $key, 'both');
        $this->db->or_like('MP.MPG_NIP', $key, 'after');
        $this->db->group_end();
        $data = $this->db->get()->result_array();
        return $data;
    }

    public function getListRefKunjungan($key)
    {
        $this->db->like('LOWER(RKKBER_NAMA)', $key, 'both');
        $this->db->select('RKKBER_KODE AS "id"');
        $this->db->select('RKKBER_NAMA AS "text"', FALSE);
        $this->db->from('REF_KODE_KUNJ_BERULANG');
        $this->db->where('RKKBER_ISAKTIF', '1');
        $data = $this->db->get()->result_array();
        return $data;
    }

    function isValidKode($kode)
    {
        $sql = "SELECT MPAKB_ID FROM MAP_PEG_AKSES_KUNJ_BERULANG WHERE MPAKB_ID = '$kode'";
        $data = $this->db->query($sql)->result();
        if (empty($data)) {
            return true;
        } else {
            return false;
        }
    }

    function isValidPegawaiKunjungan($post, $update = '')
    {
        $data = $this->db->select('*')
            ->from('MAP_PEG_AKSES_KUNJ_BERULANG')
            ->where('REF_KD_KUNJ_ULANG_RKKBER_KODE', $post['kunjungan'])
            ->where('MST_PEGAWAI_MPG_KODE', $post['pegawai'])
            ->get()->result_array();
        if (empty($data)) {
            return true;
        } else {
            if (!empty($update)) {
                if($data[0]['MPAKB_ID'] == $update){
                    return true;
                }
            }
            return false;
        }
    }
}
