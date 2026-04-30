<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Map_alat_medis_tind_rs_jdwl_model extends MY_Model
{

  public function __construct()
  {
    parent::__construct();
  }

  function get_map_alat_medis_tind_rs_jdwl_by_id($key = '')
  {
    $this->db->select("MAMTRSJ_ID, MAMTRSJ_STRST_KODE,    
        MAMTRSJ_MAMTRS_KODE, MAMTRSJ_KUOTA, MAMTRSJ_BUFFER, MAMTRSJ_IS_AKTIF,
        TO_CHAR(MAMTRSJ_TGL_AWAL, 'YYYY-MM-DD') AS MAMTRSJ_TGL_AWAL,
        TO_CHAR(MAMTRSJ_TGL_AKHIR, 'YYYY-MM-DD') AS MAMTRSJ_TGL_AKHIR,
        STRST_KODE, STRST_NAMA_TINDAKAN,
        MAMTRS_KODE, MAMTRS_NAMA_ALAT", false);
    $this->db->from($this->table);
    $this->db->join('SET_TINDAKAN_RS_TERJADWAL', 'MAMTRSJ_STRST_KODE = STRST_KODE', 'LEFT');
    $this->db->join('MST_ALAT_MEDIS_TIND_RS', 'MAMTRSJ_MAMTRS_KODE = MAMTRS_KODE', 'LEFT');
    $this->db->order_by('MAMTRSJ_ID', 'asc');
    if (isset($key)) $this->db->where("MAMTRSJ_ID", $key);
    $qry = $this->db->get();
    return $qry;
  }

  function insert($data)
  {
    // CREATE SEQUENCE SIMRS20250407.SC_MAP_ALAT_MEDIS_TIND_RS_JDWL START WITH 72 INCREMENT BY 1 MINVALUE 1 MAXVALUE 9999999999999999999999999999 NOCYCLE NOCACHE NOORDER;
    $KODE_ID = $this->ora_get_sequence('SC_MAP_ALAT_MEDIS_TIND_RS_JDWL');
    try {
      $this->db->set('MAMTRSJ_ID', $KODE_ID, FALSE);
      $this->db->set('MAMTRSJ_USERINSERT', $this->session->userdata('userid'), FALSE);
      $this->db->set('MAMTRSJ_INSERTDATE', 'SYSDATE', FALSE);
      $this->db->set('MAMTRSJ_USERUPDATE', $this->session->userdata('userid'), FALSE);
      $this->db->set('MAMTRSJ_LASTUPDATE', 'SYSDATE', FALSE);
      $this->db->set('MAMTRSJ_TGL_AWAL', $data['MAMTRSJ_TGL_AWAL'], FALSE);
      $this->db->set('MAMTRSJ_TGL_AKHIR', $data['MAMTRSJ_TGL_AKHIR'], FALSE);
      unset($data['MAMTRSJ_TGL_AWAL']);
      unset($data['MAMTRSJ_TGL_AKHIR']);
      $qry = $this->db->insert('MAP_ALAT_MEDIS_TIND_RS_JDWL', $data);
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
      $this->db->set('MAMTRSJ_USERUPDATE', $this->session->userdata('userid'), FALSE);
      $this->db->set('MAMTRSJ_LASTUPDATE', 'SYSDATE', FALSE);
      $this->db->set('MAMTRSJ_TGL_AWAL', $data['MAMTRSJ_TGL_AWAL'], FALSE);
      $this->db->set('MAMTRSJ_TGL_AKHIR', $data['MAMTRSJ_TGL_AKHIR'], FALSE);
      unset($data['MAMTRSJ_TGL_AWAL']);
      unset($data['MAMTRSJ_TGL_AKHIR']);
      $this->db->where('MAMTRSJ_ID', $id);
      $qry = $this->db->update('MAP_ALAT_MEDIS_TIND_RS_JDWL', $data);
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
    return $this->db->delete('MAP_ALAT_MEDIS_TIND_RS_JDWL', array('MAMTRSJ_ID' => $id));
  }

  var $table = 'MAP_ALAT_MEDIS_TIND_RS_JDWL MAMTRSJ';
  var $column_order = array('MAMTRSJ_ID');
  var $column_search = array('STRST_NAMA_TINDAKAN', 'MAMTRS_NAMA_ALAT');

  private function _get_datatables_query()
  {
    // SELECT MAMTRSJ_ID, MAMTRSJ_TGL_AWAL, MAMTRSJ_TGL_AKHIR, MAMTRSJ_STRST_KODE, MAMTRSJ_MAMTRS_KODE, MAMTRSJ_KUOTA, MAMTRSJ_BUFFER, MAMTRSJ_IS_AKTIF, MAMTRSJ_INSERTDATE, MAMTRSJ_USERINSERT, MAMTRSJ_LASTUPDATE, MAMTRSJ_USERUPDATE
    $this->db->select("MAMTRSJ_ID, MAMTRSJ_STRST_KODE,    
        MAMTRSJ_MAMTRS_KODE, MAMTRSJ_KUOTA, MAMTRSJ_BUFFER, MAMTRSJ_IS_AKTIF,
        TO_CHAR(MAMTRSJ_TGL_AWAL, 'YYYY-MM-DD') AS MAMTRSJ_TGL_AWAL,
        TO_CHAR(MAMTRSJ_TGL_AKHIR, 'YYYY-MM-DD') AS MAMTRSJ_TGL_AKHIR,
        STRST_KODE, STRST_NAMA_TINDAKAN,
        MAMTRS_KODE, MAMTRS_NAMA_ALAT", false);
    $this->db->from($this->table);
    $this->db->join('SET_TINDAKAN_RS_TERJADWAL', 'MAMTRSJ_STRST_KODE = STRST_KODE', 'LEFT');
    $this->db->join('MST_ALAT_MEDIS_TIND_RS', 'MAMTRSJ_MAMTRS_KODE = MAMTRS_KODE', 'LEFT');
    $this->db->order_by('MAMTRSJ_ID', 'asc');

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

  public function get_list_mst_alat_medis_tind_rs($key)
  {
    $this->db->like('LOWER(MAMTRS_NAMA_ALAT)', $key, 'both');
    $this->db->select('MAMTRS_KODE AS "id"');
    $this->db->select('MAMTRS_NAMA_ALAT AS "text"', FALSE);
    $this->db->from('MST_ALAT_MEDIS_TIND_RS');
    $this->db->where('MAMTRS_IS_AKTIF', '1');
    $this->db->order_by('MAMTRS_KODE', 'asc');
    $data = $this->db->get()->result_array();
    return $data;
  }
}
