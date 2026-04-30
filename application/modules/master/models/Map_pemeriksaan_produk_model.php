<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class map_pemeriksaan_produk_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    function get_map_pemeriksaan_produk()
    {
        $this->db->select("MPPR_ID, MPPR_NAMA, REF_JENIS_PELAYANAN_RJPLY_KODE, RJPLY_NAMA, RKPL_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MPPR_ISAKTIF, MPPR_USERUPDATE, MPPR_LASTUPDATE, MAP_PEMERIKSAAN_PRODUK.REF_FRM_TND_RFTIND_KD, REF_FORMASI_TINDAKAN.RFTIND_NAMA");
        $this->db->from("MAP_PEMERIKSAAN_PRODUK");
        $this->db->join('REF_JENIS_PELAYANAN', 'REF_JENIS_PELAYANAN.RJPLY_KODE = MAP_PEMERIKSAAN_PRODUK.REF_JENIS_PELAYANAN_RJPLY_KODE', 'LEFT');
        $this->db->join('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MAP_PEMERIKSAAN_PRODUK.MST_PRODUK_MPRO_KODE', 'LEFT');
        $this->db->join('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE', 'LEFT');
        $this->db->join('REF_FORMASI_TINDAKAN', 'REF_FORMASI_TINDAKAN.RFTIND_KODE = MAP_PEMERIKSAAN_PRODUK.REF_FRM_TND_RFTIND_KD', 'LEFT');
        $this->db->order_by("MPPR_ID", "asc");
        $qry = $this->db->get();
        return $qry;
    }

    function get_map_pemeriksaan_produk_by_id($id)
    {
        $this->db->select("MPPR_ID, MPPR_NAMA, REF_JENIS_PELAYANAN_RJPLY_KODE, MST_PRODUK_MPRO_KODE, MPPR_ISAKTIF, MPPR_USERUPDATE, MPPR_LASTUPDATE, MAP_PEMERIKSAAN_PRODUK.REF_FRM_TND_RFTIND_KD, MST_PEG_MPG_KODE_DEFAULT, REF_JNS_TNGKRJ_RJKTK_KODE, MPPR_JENIS_SHIFT, MPPR_JENIS, MST_PEGAWAI.MPG_NAMA AS NAMA_PEGAWAI, MST_PRODUK.MPRO_NAMA AS NAMA_PRODUK");
        $this->db->from("MAP_PEMERIKSAAN_PRODUK");
        $this->db->join('MST_PEGAWAI', 'MAP_PEMERIKSAAN_PRODUK.MST_PEG_MPG_KODE_DEFAULT = MST_PEGAWAI.MPG_KODE', 'LEFT');
        $this->db->join('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MAP_PEMERIKSAAN_PRODUK.MST_PRODUK_MPRO_KODE', 'LEFT');
        $this->db->where('MPPR_ID', $id);
        $qry = $this->db->get();
        return $qry;
    }

    function get_map_pemeriksaan_produk_by_name($name)
    {
        $this->db->select("MPPR_ID, MPPR_NAMA, REF_JENIS_PELAYANAN_RJPLY_KODE, RJPLY_NAMA, RKPL_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MPPR_ISAKTIF, MPPR_USERUPDATE, MPPR_LASTUPDATE, MAP_PEMERIKSAAN_PRODUK.REF_FRM_TND_RFTIND_KD, REF_FORMASI_TINDAKAN.RFTIND_NAMA");
        $this->db->from("MAP_PEMERIKSAAN_PRODUK");
        $this->db->join('REF_JENIS_PELAYANAN', 'REF_JENIS_PELAYANAN.RJPLY_KODE = MAP_PEMERIKSAAN_PRODUK.REF_JENIS_PELAYANAN_RJPLY_KODE', 'LEFT');
        $this->db->join('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MAP_PEMERIKSAAN_PRODUK.MST_PRODUK_MPRO_KODE', 'LEFT');
        $this->db->join('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE', 'LEFT');
        $this->db->join('REF_FORMASI_TINDAKAN', 'REF_FORMASI_TINDAKAN.RFTIND_KODE = MAP_PEMERIKSAAN_PRODUK.REF_FRM_TND_RFTIND_KD', 'LEFT');
        $this->db->like('lower(MPPR_NAMA)', strtolower($name));
        $this->db->order_by("MPPR_ID", "asc");
        $qry = $this->db->get();
        return $qry;
    }

    function insert($data)
    {
        try {
            $this->db->set('MPPR_LASTUPDATE', 'SYSDATE', FALSE);
            $qry = $this->db->insert('MAP_PEMERIKSAAN_PRODUK', $data);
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
            $this->db->set('MPPR_LASTUPDATE', 'SYSDATE', FALSE);
            $this->db->where('MPPR_ID', $id);
            $qry = $this->db->update('MAP_PEMERIKSAAN_PRODUK', $data);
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
        return $this->db->delete('MAP_PEMERIKSAAN_PRODUK', array('MPPR_ID' => $id));
    }

    public function getJenis()
    {
        $this->db->select('RJPLY_KODE, RJPLY_NAMA');
        $this->db->from('REF_JENIS_PELAYANAN');
        $qry = $this->db->get();
        return $qry;
    }

    public function getProduk()
    {
        $this->db->select('MPRO_KODE, MPRO_NAMA');
        $this->db->from('MST_PRODUK');
        $this->db->order_by("MPRO_KODE", "asc");
        $qry = $this->db->get();
        return $qry;
    }

    public function getFormasiTindakan()
    {
        $this->db->select('RFTIND_KODE AS KODE, RFTIND_NAMA NAMA');
        $this->db->from('REF_FORMASI_TINDAKAN');
        $this->db->order_by("RFTIND_NAMA", "ASC");
        $qry = $this->db->get();
        return $qry;
    }

    var $table = 'MAP_PEMERIKSAAN_PRODUK';
    var $column_order = array('MPPR_ID, MPPR_NAMA, RJPLY_NAMA, RKPL_NAMA, MPRO_NAMA');
    var $column_search = array('MPPR_ID, MPPR_NAMA, RJPLY_NAMA, RKPL_NAMA, MPRO_NAMA, REF_FORMASI_TINDAKAN.RFTIND_NAMA');

    private function _get_datatables_query()
    {
        $this->db->select('MPPR_ID, MPPR_NAMA, REF_JENIS_PELAYANAN_RJPLY_KODE, RJPLY_NAMA, RKPL_NAMA, MST_PRODUK_MPRO_KODE, MPRO_NAMA, MPPR_ISAKTIF, MPPR_USERUPDATE, MPPR_LASTUPDATE, MAP_PEMERIKSAAN_PRODUK.REF_FRM_TND_RFTIND_KD, REF_FORMASI_TINDAKAN.RFTIND_NAMA');
        $this->db->from('MAP_PEMERIKSAAN_PRODUK');
        $this->db->join('REF_JENIS_PELAYANAN', 'REF_JENIS_PELAYANAN.RJPLY_KODE = MAP_PEMERIKSAAN_PRODUK.REF_JENIS_PELAYANAN_RJPLY_KODE', 'LEFT');
        $this->db->join('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MAP_PEMERIKSAAN_PRODUK.MST_PRODUK_MPRO_KODE', 'LEFT');
        $this->db->join('REF_KATEGORI_PLY', 'REF_KATEGORI_PLY.RKPL_KODE = MST_PRODUK.REF_KATEGORI_PLY_RKPL_KODE', 'LEFT');
        $this->db->join('REF_FORMASI_TINDAKAN', 'REF_FORMASI_TINDAKAN.RFTIND_KODE = MAP_PEMERIKSAAN_PRODUK.REF_FRM_TND_RFTIND_KD', 'LEFT');
        $this->db->order_by('MPPR_ID', 'asc');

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

    public function getJenisketenagakerjaan()
    {
        return $this->db->select("RJKTK_KODE, RJKTK_NAMA")
            ->from('REF_JENIS_KETENAGAKERJAAN')
            ->where('RJKTK_ISAKTIF', 1)
            ->order_by('RJKTK_KODE', 'ASC')
            ->get()->result_object();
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

    public function getListProduk($key)
    {
        $this->db->like('LOWER(MPRO_NAMA)', $key, 'both');
        $this->db->or_like('MPRO_KODE', $key, 'after');
        $this->db->select('MPRO_KODE AS "id"');
        $this->db->select('MPRO_NAMA AS "text"', FALSE);
        $this->db->from('MST_PRODUK');
        $data = $this->db->get()->result_array();
        return $data;
    }

    function isValidKode($kode)
    {
        $sql = "SELECT MPPR_ID FROM MAP_PEMERIKSAAN_PRODUK WHERE MPPR_ID = '$kode'";
        $data = $this->db->query($sql)->result();
        if (empty($data)) {
            return true;
        } else {
            return false;
        }
    }
}
