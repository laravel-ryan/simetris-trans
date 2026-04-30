<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_ppkrs_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    function get_ref_jenis_ppk()
    {
        $this->db->select('RJPPK_KODE, RJPPK_NAMA');
        $this->db->from('REF_JENIS_PPK');
        $this->db->where('RJPPK_ISAKTIF', '1');
        $qry = $this->db->get();
        return $qry;
    }

    function get_mst_ppkrs()
    {
        $query = $this->db->query("SELECT MST_PPKRS.*, REF_PROPINSI.RPR_NAMA, REF_KOTAKAB.RKO_NAMA, REF_JENIS_PPK.RJPPK_NAMA 
                                    FROM MST_PPKRS
                                    LEFT JOIN REF_JENIS_PPK ON REF_JENIS_PPK.RJPPK_KODE = REF_JENIS_PPK_RJPPK_KODE
                                    LEFT JOIN REF_PROPINSI ON REF_PROPINSI.RPR_KODE = MST_PPKRS.REF_PROPINSI_RPR_KODE
                                    LEFT JOIN REF_KOTAKAB ON REF_KOTAKAB.RKO_KODE = MST_PPKRS.REF_KOTAKAB_RKO_KODE
                                    WHERE ROWNUM <=1000 AND upper(MPPKRS_NAMA) NOT LIKE '%SARDJITO%'");

        return ($query->num_rows() > 0) ? $query : false;
    }

    function get_mst_ppkrs_by_id($id)
    {
        $this->db->select('MPPKRS_KODE, MPPKRS_IS_BPJS AS BPJS, MPPKRS_NAMA, MPPKRS_ALAMAT, MPPKRS_NOTELP, 
        MPPKRS_CP, MPPKRS_ISAKTIF, REF_JENIS_PPK_RJPPK_KODE, RJPPK_NAMA, MPPKRS_KODE_KEMENKES, MPPKRS_KODE_AHS,
        REF_PROPINSI_RPR_KODE, REF_KOTAKAB_RKO_KODE, MPPKRS_EMAIL');
        $this->db->from('MST_PPKRS');
        $this->db->join('REF_JENIS_PPK', 'MST_PPKRS.REF_JENIS_PPK_RJPPK_KODE = REF_JENIS_PPK.RJPPK_KODE', 'left');
        $this->db->where('MPPKRS_KODE', $id);
        $qry = $this->db->get();
        return $qry;
    }

    function get_mst_ppkrs_by_name($name)
    {
        $this->db->select('MPPKRS_KODE, MPPKRS_IS_BPJS, MPPKRS_NAMA, MPPKRS_ALAMAT, MPPKRS_NOTELP, 
        MPPKRS_CP, MPPKRS_ISAKTIF, REF_JENIS_PPK_RJPPK_KODE, RJPPK_NAMA, MPPKRS_KODE_KEMENKES, MPPKRS_KODE_AHS,
        MPPKRS_EMAIL, RKO_NAMA, RPR_NAMA');
        $this->db->from('MST_PPKRS');
        $this->db->join('REF_JENIS_PPK', 'MST_PPKRS.REF_JENIS_PPK_RJPPK_KODE = REF_JENIS_PPK.RJPPK_KODE', 'left');
        $this->db->join('REF_PROPINSI', 'MST_PPKRS.REF_PROPINSI_RPR_KODE = REF_PROPINSI.RPR_KODE', 'left');
        $this->db->join('REF_KOTAKAB', 'MST_PPKRS.REF_KOTAKAB_RKO_KODE = REF_KOTAKAB.RKO_KODE', 'left');
        $this->db->like('lower(MPPKRS_NAMA)', strtolower($name));
        $this->db->or_like('upper(MPPKRS_KODE)', strtoupper($name));
        $qry = $this->db->get();
        return $qry;
    }

    function insert($data)
    {
        $qry = $this->db->insert('MST_PPKRS', $data);
        return "1";
    }

    function cek($data)
    {
        $query = $this->db->query("
            SELECT * FROM MST_PPKRS
            WHERE MPPKRS_KODE = '$data'");
        return ($query->num_rows() > 0) ? $query : false;
    }

    function update($data, $id)
    {
        $this->db->where('MPPKRS_KODE', $id);
        $this->db->set('MPPKRS_LASTUPDATE', 'SYSDATE', FALSE);
        $qry = $this->db->update('MST_PPKRS', $data);
        return "1";
    }

    function delete($id)
    {
        $this->db->delete('MST_PPKRS', array('MPPKRS_KODE' => $id));
        return "1";
    }
}
