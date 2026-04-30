<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Jadwal_rencana_tindakan_model extends MY_Model
{

  public function __construct()
  {
    parent::__construct();
  }

  function get_ref_kode_kunj_berulang()
  {
    $this->db->select("MDKEP_KODE, MDKEP_MDDKEP_KODE, MDKEP_NAMA, MDKEP_KETERANGAN, MDKEP_ISAKTIF, TO_CHAR(TO_DATE(MDKEP_TGL_AWAL), 'YYYY-MM-DD') AS TGL_AWAL, TO_CHAR(TO_DATE(MDKEP_TGL_AKHIR), 'YYYY-MM-DD') AS TGL_AKHIR, MDDKEP_NAMA");
    $this->db->from('MST_DIAG_KEPRWT');
    $this->db->join('MST_DOMAIN_DIAG_KEPRWT', 'MDKEP_MDDKEP_KODE = MDDKEP_KODE', 'LEFT');
    $qry = $this->db->get();
    return $qry;
  }

  function get_ref_kode_kunj_berulang_by_id($key = '')
  {
    $this->db->select("RKKBER.RKKBER_KODE, RKKBER.RKKBER_NAMA, RKKBER.RKKBER_ISAKTIF, 
    RKKBER.RKKBER_IS_DEFAULT, RKKBER.RKKBER_ISI_PESAN, RKKBER.RKKBER_IS_TRACER, 
    RKKBER.RKKBER_KUOTA, RKKBER.RKKBER_GRUP, 
    RKKBER.RKKBER_IS_INPUT_KUNJ_BERULANG, RKKBER.RKKBER_IS_RENCANA_TINDAKAN, 
    RKKBER.RKKBER_KAT_KODE_KUNJ_ULANG, RKKBER.REF_JNS_TIND_RS_JDW_RJTRST_KOD, 
    RKKBER.RKKBER_IS_AKSES_TERTENTU, RKKBER.RKKBER_KODE_TIND_LAIN, 
    RKKBER.RKKBER_IS_JENIS_REGIO, RKKBER.REF_FRM_TND_RFTIND_KD_PLKS,
    TO_CHAR(TO_DATE(RKKBER.RKKBER_LASTUPDATE), 'DD-MM-YYYY') AS RKKBER_LASTUPDATE,
    MINS.MINS_KODE, MINS.MINS_NAMA,
    RJTRST.RJTRST_KODE, RJTRST.RJTRST_NAMA,
    RJDI.RJDI_KODE, RJDI.RJDI_NAMA", false);
    $this->db->from($this->table);
    $this->db->join('MST_UNIT_INSTALASI MINS', 'MST_INSTALASI_MINS_KODE = MINS.MINS_KODE', 'LEFT');
    $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRST', 'RKKBER_KODE_TIND_LAIN = RJTRST.RJTRST_KODE', 'LEFT');
    $this->db->join('REF_JENIS_DETAIL_INSTRUKSI RJDI', 'REF_JENIS_DETAIL_INST_RJDI_KOD = RJDI.RJDI_KODE', 'LEFT');
    $this->db->order_by('RKKBER_KODE', 'asc');
    if (isset($key)) $this->db->where("RKKBER_KODE", $key);
    $qry = $this->db->get();
    return $qry;
  }

  function insert($data)
  {
    // CREATE SEQUENCE SIMRS20250218.SC_REF_KODE_KUNJ_BERULANG START WITH 43 INCREMENT BY 1 MINVALUE 1 MAXVALUE 9999999999999999999999999999 NOCYCLE NOCACHE NOORDER;
    $KODE_ID = $this->ora_get_sequence('SC_REF_KODE_KUNJ_BERULANG');
    try {
      $this->db->set('RKKBER_KODE', $KODE_ID, FALSE);
      $this->db->set('RKKBER_LASTUPDATE', 'SYSDATE', FALSE);
      // $this->db->set('MDKEP_TGL_AKHIR', $data['MDKEP_TGL_AKHIR'], FALSE);
      // unset($data['MDKEP_TGL_AKHIR']);
      $qry = $this->db->insert('REF_KODE_KUNJ_BERULANG', $data);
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
      $this->db->set('RKKBER_LASTUPDATE', 'SYSDATE', FALSE);
      // $this->db->set('MDKEP_TGL_AKHIR', $data['MDKEP_TGL_AKHIR'], FALSE);
      $this->db->where('RKKBER_KODE', $id);
      // unset($data['MDKEP_TGL_AKHIR']);
      $qry = $this->db->update('REF_KODE_KUNJ_BERULANG', $data);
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
    return $this->db->delete('REF_KODE_KUNJ_BERULANG', array('RKKBER_KODE' => $id));
  }

  var $table = 'REF_KODE_KUNJ_BERULANG RKKBER';
  var $column_order = array('RKKBER_KODE');
  var $column_search = array('RKKBER_NAMA', 'MINS.MINS_NAMA', 'RJTRST.RJTRST_NAMA', 'RJDI.RJDI_NAMA');

  private function _get_datatables_query()
  {
    $this->db->select("RKKBER.RKKBER_KODE, RKKBER.RKKBER_NAMA, RKKBER.RKKBER_ISAKTIF, 
        RKKBER.RKKBER_IS_DEFAULT, RKKBER.RKKBER_ISI_PESAN, RKKBER.RKKBER_IS_TRACER, 
        RKKBER.RKKBER_KUOTA, RKKBER.RKKBER_GRUP, 
        RKKBER.RKKBER_IS_INPUT_KUNJ_BERULANG, RKKBER.RKKBER_IS_RENCANA_TINDAKAN, 
        RKKBER.RKKBER_KAT_KODE_KUNJ_ULANG, RKKBER.REF_JNS_TIND_RS_JDW_RJTRST_KOD, 
        RKKBER.RKKBER_IS_AKSES_TERTENTU, RKKBER.RKKBER_KODE_TIND_LAIN, 
        RKKBER.RKKBER_IS_JENIS_REGIO, RKKBER.REF_FRM_TND_RFTIND_KD_PLKS,
        TO_CHAR(TO_DATE(RKKBER.RKKBER_LASTUPDATE), 'DD-MM-YYYY') AS RKKBER_LASTUPDATE,
        MINS.MINS_KODE, MINS.MINS_NAMA,
        RJTRST.RJTRST_KODE, RJTRST.RJTRST_NAMA,
        RJDI.RJDI_KODE, RJDI.RJDI_NAMA", false);
    $this->db->from($this->table);
    $this->db->join('MST_UNIT_INSTALASI MINS', 'MST_INSTALASI_MINS_KODE = MINS.MINS_KODE', 'LEFT');
    $this->db->join('REF_JENIS_TIND_RS_TERJADWAL RJTRST', 'RKKBER_KODE_TIND_LAIN = RJTRST.RJTRST_KODE', 'LEFT');
    $this->db->join('REF_JENIS_DETAIL_INSTRUKSI RJDI', 'REF_JENIS_DETAIL_INST_RJDI_KOD = RJDI.RJDI_KODE', 'LEFT');
    $this->db->order_by('RKKBER_KODE', 'asc');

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

  public function get_list_ref_jenis_detail_instruksi($key)
  {
    $this->db->like('LOWER(RJDI_NAMA)', $key, 'both');
    $this->db->select('RJDI_KODE AS "id"');
    $this->db->select('RJDI_NAMA AS "text"', FALSE);
    $this->db->from('REF_JENIS_DETAIL_INSTRUKSI');
    $this->db->where('RJDI_ISAKTIF', '1');
    $this->db->order_by('RJDI_NAMA', 'asc');
    $data = $this->db->get()->result_array();
    return $data;
  }

  public function get_list_ref_formasi_tindakan($key)
  {
    $this->db->like('LOWER(RFTIND_NAMA)', $key, 'both');
    $this->db->select('RFTIND_KODE AS "id"');
    $this->db->select('RFTIND_NAMA AS "text"', FALSE);
    $this->db->from('REF_FORMASI_TINDAKAN');
    $this->db->where('RFTIND_ISAKTIF', '1');
    $this->db->order_by('RFTIND_NAMA', 'asc');
    $data = $this->db->get()->result_array();
    return $data;
  }
}
