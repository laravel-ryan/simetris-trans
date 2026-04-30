<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Set_tind_rs_terjadwal_hari_model extends MY_Model
{

  public function __construct()
  {
    parent::__construct();
  }

  function get_set_tind_rs_terjadwal_hari_by_id($key = '')
  {
    $this->db->select("STRSTH.STRSTH_KODE, STRSTH.STRSTH_NAMA_HARI, STRSTH.STRSTH_NO_URUT_AWAL, STRSTH.REF_HARI_RHARI_KODE,
        STRSTH.STRSTH_KUOTA, STRSTH.STRSTH_ISAKTIF, STRSTH.STRSTH_STATUS_SETTING, STRSTH.STRSTH_JML_TIND_PERJAM, 
        STRST.STRST_KODE, STRST.STRST_NAMA_TINDAKAN,
        RHARI.RHARI_KODE, RHARI.RHARI_NAMA", false);
    $this->db->from($this->table);
    $this->db->join('SET_TINDAKAN_RS_TERJADWAL STRST', 'SET_TIND_RS_TERJDW_STRST_KODE = STRST.STRST_KODE', 'LEFT');
    $this->db->join('REF_HARI RHARI', 'REF_HARI_RHARI_KODE = RHARI.RHARI_KODE', 'LEFT');
    if (isset($key)) $this->db->where("STRSTH_KODE", $key);
    $qry = $this->db->get();
    return $qry;
  }

  function insert($data)
  {
    // CREATE SEQUENCE SIMRS20250218.SC_SET_TIND_RS_TERJ_HR START WITH 19 INCREMENT BY 1 MINVALUE 1 MAXVALUE 9999999999999999999999999999 NOCYCLE NOCACHE NOORDER;
    $KODE_ID = $this->ora_get_sequence('SC_SET_TIND_RS_TERJ_HR');
    try {
      $this->db->set('STRSTH_KODE', $KODE_ID, FALSE);
      $this->db->set('STRSTH_USERINSERT', $this->session->userdata('userid'), FALSE);
      $this->db->set('STRSTH_INSERTDATE', 'SYSDATE', FALSE);
      $this->db->set('STRSTH_USERUPDATE', $this->session->userdata('userid'), FALSE);
      $this->db->set('STRSTH_LASTUPDATE', 'SYSDATE', FALSE);
      // $this->db->set('STRST_TGL_AKHIR', $data['STRST_TGL_AKHIR'], FALSE);
      // unset($data['STRST_TGL_AKHIR']);
      $qry = $this->db->insert('SET_TIND_RS_TERJADWAL_HARI', $data);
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
      $this->db->set('STRSTH_USERUPDATE', $this->session->userdata('userid'), FALSE);
      $this->db->set('STRSTH_LASTUPDATE', 'SYSDATE', FALSE);
      // $this->db->set('STRST_TGL_AWAL', $data['STRST_TGL_AWAL'], FALSE);
      // unset($data['STRST_TGL_AKHIR']);
      $this->db->where('STRSTH_KODE', $id);
      $qry = $this->db->update('SET_TIND_RS_TERJADWAL_HARI', $data);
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
    return $this->db->delete('SET_TIND_RS_TERJADWAL_HARI', array('STRSTH_KODE' => $id));
  }

  var $table = 'SET_TIND_RS_TERJADWAL_HARI STRSTH';
  var $column_order = array('STRSTH_KODE');
  var $column_search = array();

  private function _get_datatables_query()
  {
    // SELECT STRSTH_KODE, SET_TIND_RS_TERJDW_STRST_KODE, STRSTH_NAMA_HARI, STRSTH_KUOTA, STRSTH_ISAKTIF, STRSTH_INSERTDATE, STRSTH_USERINSERT, STRSTH_LASTUPDATE, STRSTH_USERUPDATE, STRSTH_STATUS_SETTING, STRSTH_NO_URUT_AWAL, STRSTH_JML_TIND_PERJAM, REF_HARI_RHARI_KODE
    $this->db->select("STRSTH.STRSTH_KODE, STRSTH.STRSTH_NAMA_HARI, STRSTH.STRSTH_NO_URUT_AWAL, 
        STRSTH.STRSTH_KUOTA, STRSTH.STRSTH_ISAKTIF, STRSTH.STRSTH_STATUS_SETTING, STRSTH.STRSTH_JML_TIND_PERJAM, 
        STRST.STRST_KODE, STRST.STRST_NAMA_TINDAKAN,
        RHARI.RHARI_KODE, RHARI.RHARI_NAMA", false);
    $this->db->from($this->table);
    $this->db->join('SET_TINDAKAN_RS_TERJADWAL STRST', 'SET_TIND_RS_TERJDW_STRST_KODE = STRST.STRST_KODE', 'LEFT');
    $this->db->join('REF_HARI RHARI', 'REF_HARI_RHARI_KODE = RHARI.RHARI_KODE', 'LEFT');
    $this->db->order_by('STRSTH_KODE', 'asc');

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

  public function get_list_set_tindakan_rs_terjadwal($key)
  {
    $this->db->like('LOWER(STRST_NAMA_TINDAKAN)', $key, 'both');
    $this->db->select('STRST_KODE AS "id"');
    $this->db->select('STRST_NAMA_TINDAKAN AS "text"', FALSE);
    $this->db->from('SET_TINDAKAN_RS_TERJADWAL');
    $this->db->where('STRST_IS_AKTIF', '1');
    $this->db->order_by('STRST_KODE', 'asc');
    $data = $this->db->get()->result_array();
    return $data;
  }

  public function get_list_reff_hari($key)
  {
    $this->db->like('LOWER(RHARI_NAMA)', $key, 'both');
    $this->db->select('RHARI_KODE AS "id"');
    $this->db->select('RHARI_NAMA AS "text"', FALSE);
    $this->db->from('REF_HARI');
    $this->db->order_by('RHARI_KODE', 'asc');
    $data = $this->db->get()->result_array();
    return $data;
  }
}
