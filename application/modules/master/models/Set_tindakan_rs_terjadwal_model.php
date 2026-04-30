<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Set_tindakan_rs_terjadwal_model extends MY_Model
{

  public function __construct()
  {
    parent::__construct();
  }

  function get_set_tindakan_rs_terjadwal_by_id($key = '')
  {
    $this->db->select("STRST.STRST_KODE, STRST.STRST_NAMA_TINDAKAN, STRST.STRST_IS_AKTIF, 
        STRST.MST_UNIT_INSTALASI_MINS_KODE, STRST.STRST_IS_SEMUA_TIND_UNIT, STRST.MST_PRODUK_MPRO_KODE, 
        STRST.STRST_MIN_HARI_PEMESANAN, STRST.STRST_IS_ALLOW_CITO, STRST.STRST_IS_MENGGUNAKAN_ALAT, 
        STRST.STRST_IS_KONTROL_DOKTER, STRST.STRST_HARI_KE_DEFAULT, STRST.STRST_IS_KIRIM_NOTIFIKASI, 
        STRST.STRST_HARI_KIRIM_NOTIFIKASI, STRST.STRST_IS_ADA_JADWAL, STRST.STRST_DEFAULT_JML_TINDAKAN, 
        STRST.STRST_KUOTA, STRST.STRST_BUFFER, STRST.STRST_MIN_SEMI_CITO, STRST.STRST_STATUS_DOKTER, 
        STRST.STRST_MIN_REGULER, STRST.STRST_GROUP_TINDAKAN, STRST.STRST_JENIS_ANTRIAN,
        STRST.STRST_SEQ_TINDAKAN, STRST.STRST_INTERVAL, STRST.STRST_IS_MASA_TRANSISI,
        STRST.STRST_JENIS_PENJADWALAN, STRST.STRST_NO_URUT_AWAL, STRST.STRST_JML_TIND_PERJAM,
        TO_CHAR(STRST.STRST_TGL_AWAL, 'YYYY-MM-DD') AS STRST_TGL_AWAL,
        TO_CHAR(STRST.STRST_TGL_AKHIR, 'YYYY-MM-DD') AS STRST_TGL_AKHIR,
        MINS.MINS_KODE AS MINS_KD_KONTROL_KODE, MINS.MINS_NAMA AS MINS_KD_KONTROL_NAMA,
        MINS2.MINS_KODE AS MINS_KD_DEFAU_KODE, MINS2.MINS_NAMA AS MINS_KD_DEFAU_NAMA,
        MPRO.MPRO_KODE, MPRO.MPRO_NAMA,
        RPURS.RPURS_KODE, RPURS.RPURS_NAMA,
        RJTRST.RJTRST_KODE, RJTRST.RJTRST_NAMA", false);
    $this->db->from($this->table);
    $this->db->join('MST_UNIT_INSTALASI MINS', 'MST_UNIT_INST_MINS_KD_KONTROL = MINS.MINS_KODE', 'LEFT');
    $this->db->join('MST_UNIT_INSTALASI MINS2', 'MST_UNIT_INST_MINS_KODE_DEFAU = MINS2.MINS_KODE', 'LEFT');
    $this->db->join('REF_PROGRAM_UNGGULAN_RS RPURS', 'REF_PROG_UNGG_RS_RPURS_KODE = RPURS.RPURS_KODE', 'LEFT');
    $this->db->join('MST_PRODUK MPRO', 'MST_PRODUK_MPRO_KODE = MPRO.MPRO_KODE', 'LEFT');
    $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRST', 'REF_JNS_TIND_RS_JDW_RJTRST_KOD = RJTRST.RJTRST_KODE', 'LEFT');
    if (isset($key)) $this->db->where("STRST_KODE", $key);
    $qry = $this->db->get();
    return $qry;
  }

  function insert($data)
  {
    // CREATE SEQUENCE SIMRS20250218.SC_SET_TIND_RS_TERJ START WITH 79 INCREMENT BY 1 MINVALUE 1 MAXVALUE 9999999999999999999999999999 NOCYCLE NOCACHE NOORDER;
    $KODE_ID = $this->ora_get_sequence('SC_SET_TIND_RS_TERJ');
    try {
      $this->db->set('STRST_KODE', $KODE_ID, FALSE);
      $this->db->set('STRST_USERINSERT', $this->session->userdata('userid'), FALSE);
      $this->db->set('STRST_INSERTDATE', 'SYSDATE', FALSE);
      $this->db->set('STRST_USERUPDATE', $this->session->userdata('userid'), FALSE);
      $this->db->set('STRST_LASTUPDATE', 'SYSDATE', FALSE);
      $this->db->set('STRST_TGL_AWAL', $data['STRST_TGL_AWAL'], FALSE);
      $this->db->set('STRST_TGL_AKHIR', $data['STRST_TGL_AKHIR'], FALSE);
      unset($data['STRST_TGL_AWAL']);
      unset($data['STRST_TGL_AKHIR']);
      $qry = $this->db->insert('SET_TINDAKAN_RS_TERJADWAL', $data);
      if (!$qry) {
        throw new Exception('error in query');
        return false;
      }
      return $qry;
    } catch (Exception $e) {
      print_r($e);
      return;
    }
  }

  function update($data, $id)
  {
    try {
      $this->db->set('STRST_USERUPDATE', $this->session->userdata('userid'), FALSE);
      $this->db->set('STRST_LASTUPDATE', 'SYSDATE', FALSE);
      $this->db->set('STRST_TGL_AWAL', $data['STRST_TGL_AWAL'], FALSE);
      $this->db->set('STRST_TGL_AKHIR', $data['STRST_TGL_AKHIR'], FALSE);
      unset($data['STRST_TGL_AWAL']);
      unset($data['STRST_TGL_AKHIR']);
      $this->db->where('STRST_KODE', $id);
      $qry = $this->db->update('SET_TINDAKAN_RS_TERJADWAL', $data);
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
    return $this->db->delete('SET_TINDAKAN_RS_TERJADWAL', array('STRST_KODE' => $id));
  }

  var $table = 'SET_TINDAKAN_RS_TERJADWAL STRST';
  var $column_order = array('STRST_KODE');
  var $column_search = array('STRST_NAMA_TINDAKAN');

  private function _get_datatables_query()
  {
    // SELECT STRST_KODE, MST_UNIT_INSTALASI_MINS_KODE, STRST_IS_SEMUA_TIND_UNIT, STRST_NAMA_TINDAKAN, MST_PRODUK_MPRO_KODE, STRST_MIN_HARI_PEMESANAN, STRST_IS_ALLOW_CITO, STRST_IS_MENGGUNAKAN_ALAT, STRST_IS_KONTROL_DOKTER, STRST_HARI_KE_DEFAULT, STRST_IS_KIRIM_NOTIFIKASI, STRST_HARI_KIRIM_NOTIFIKASI, STRST_IS_ADA_JADWAL, STRST_DEFAULT_JML_TINDAKAN, STRST_KUOTA, STRST_BUFFER, STRST_IS_AKTIF, STRST_TGL_AWAL, STRST_TGL_AKHIR, STRST_INSERTDATE, STRST_USERINSERT, STRST_LASTUPDATE, STRST_USERUPDATE, MST_UNIT_INST_MINS_KD_KONTROL, STRST_MIN_SEMI_CITO, STRST_MIN_REGULER, REF_PROG_UNGG_RS_RPURS_KODE, REF_JNS_TIND_RS_JDW_RJTRST_KOD, STRST_GROUP_TINDAKAN, STRST_SEQ_TINDAKAN, STRST_INTERVAL, STRST_JENIS_PENJADWALAN, STRST_STATUS_DOKTER, STRST_JENIS_ANTRIAN, STRST_IS_MASA_TRANSISI, MST_UNIT_INST_MINS_KODE_DEFAU, STRST_NO_URUT_AWAL, STRST_JML_TIND_PERJAM
    $this->db->select("STRST.STRST_KODE, STRST.STRST_NAMA_TINDAKAN, STRST.STRST_IS_AKTIF, 
        STRST.MST_UNIT_INSTALASI_MINS_KODE, STRST.STRST_IS_SEMUA_TIND_UNIT, STRST.MST_PRODUK_MPRO_KODE, 
        STRST.STRST_MIN_HARI_PEMESANAN, STRST.STRST_IS_ALLOW_CITO, STRST.STRST_IS_MENGGUNAKAN_ALAT, 
        STRST.STRST_IS_KONTROL_DOKTER, STRST.STRST_HARI_KE_DEFAULT, STRST.STRST_IS_KIRIM_NOTIFIKASI, 
        STRST.STRST_HARI_KIRIM_NOTIFIKASI, STRST.STRST_IS_ADA_JADWAL, STRST.STRST_DEFAULT_JML_TINDAKAN, 
        STRST.STRST_KUOTA, STRST.STRST_BUFFER, STRST.STRST_MIN_SEMI_CITO, STRST.STRST_STATUS_DOKTER, 
        STRST.STRST_MIN_REGULER, STRST.STRST_GROUP_TINDAKAN, STRST.STRST_JENIS_ANTRIAN,
        STRST.STRST_SEQ_TINDAKAN, STRST.STRST_INTERVAL, STRST.STRST_IS_MASA_TRANSISI,
        STRST.STRST_JENIS_PENJADWALAN, STRST.STRST_NO_URUT_AWAL, STRST.STRST_JML_TIND_PERJAM,
        TO_CHAR(STRST.STRST_TGL_AWAL, 'DD-MM-YYYY') AS STRST_TGL_AWAL,
        TO_CHAR(STRST.STRST_TGL_AKHIR, 'DD-MM-YYYY') AS STRST_TGL_AKHIR,
        MINS.MINS_KODE AS MINS_KD_KONTROL_KODE, MINS.MINS_NAMA AS MINS_KD_KONTROL_NAMA,
        MINS2.MINS_KODE AS MINS_KD_DEFAU_KODE, MINS2.MINS_NAMA AS MINS_KD_DEFAU_NAMA,
        MPRO.MPRO_KODE, MPRO.MPRO_NAMA,
        RJTRST.RJTRST_KODE, RJTRST.RJTRST_NAMA", false);
    $this->db->from($this->table);
    $this->db->join('MST_UNIT_INSTALASI MINS', 'MST_UNIT_INST_MINS_KD_KONTROL = MINS.MINS_KODE', 'LEFT');
    $this->db->join('MST_UNIT_INSTALASI MINS2', 'MST_UNIT_INST_MINS_KODE_DEFAU = MINS2.MINS_KODE', 'LEFT');
    $this->db->join('REF_PROGRAM_UNGGULAN_RS RPURS', 'REF_PROG_UNGG_RS_RPURS_KODE = RPURS.RPURS_KODE', 'LEFT');
    $this->db->join('MST_PRODUK MPRO', 'MST_PRODUK_MPRO_KODE = MPRO.MPRO_KODE', 'LEFT');
    $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRST', 'REF_JNS_TIND_RS_JDW_RJTRST_KOD = RJTRST.RJTRST_KODE', 'LEFT');
    $this->db->order_by('STRST_KODE', 'asc');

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

  public function get_list_mst_instalasi($key)
  {
    $this->db->like('LOWER(MINS_NAMA)', $key, 'both');
    $this->db->select('MINS_KODE AS "id"');
    $this->db->select('MINS_KODE || \' - \' || MINS_NAMA AS "text"', FALSE);
    $this->db->from('MST_UNIT_INSTALASI');
    $this->db->where('MINS_ISAKTIF', '1');
    $this->db->order_by('MINS_KODE', 'asc');
    $data = $this->db->get()->result_array();
    return $data;
  }

  public function get_list_mst_produk($key)
  {
    $this->db->like('LOWER(MPRO_NAMA)', $key, 'both');
    $this->db->select('MPRO_KODE AS "id"');
    $this->db->select('MPRO_KODE || \' - \' || MPRO_NAMA AS "text"', FALSE);
    $this->db->from('MST_PRODUK');
    $this->db->where('MPRO_ISAKTIF', '1');
    $this->db->order_by('MPRO_KODE', 'asc');
    $data = $this->db->get()->result_array();
    return $data;
  }

  public function get_list_ref_jenis_tind_rs_terjadwal($key)
  {
    $this->db->like('LOWER(RJTRST_NAMA)', $key, 'both');
    $this->db->select('RJTRST_KODE AS "id"');
    $this->db->select('RJTRST_NAMA AS "text"', FALSE);
    $this->db->from('REF_JENIS_TIND_RS_TERJADWAL');
    $this->db->where('RJTRST_ISAKTIF', '1');
    $this->db->order_by('RJTRST_NAMA', 'asc');
    $data = $this->db->get()->result_array();
    return $data;
  }

  public function get_list_ref_program_unggulan_rs($key)
  {
    $this->db->like('LOWER(RPURS_NAMA)', $key, 'both');
    $this->db->select('RPURS_KODE AS "id"');
    $this->db->select('RPURS_NAMA AS "text"', FALSE);
    $this->db->from('REF_PROGRAM_UNGGULAN_RS');
    $this->db->where('RPURS_ISAKTIF', '1');
    $this->db->order_by('RPURS_NAMA', 'asc');
    $data = $this->db->get()->result_array();
    return $data;
  }
}
