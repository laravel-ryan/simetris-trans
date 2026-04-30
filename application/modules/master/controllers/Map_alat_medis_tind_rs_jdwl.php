<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Map_alat_medis_tind_rs_jdwl extends MY_Controller
{
  function __construct()
  {
    parent::__construct();
    $model = array('map_alat_medis_tind_rs_jdwl_model');
    $this->load->helper(['mst_produk_helper']);
    $this->load->library('form_validation');
    $this->load->model($model);
    $this->menu['top_menu'] = TRUE;
    $this->menu['active'] = 3;
    $this->menu['title'] = "Jadwal Rencana Tindakan";
  }

  function index()
  {
    $this->render('view_jadwal_rencana_tindakan', $this->data, $this->menu);
  }

  function save()
  {
    $error = [];
    $post = $this->input->post(null, true);
    if ($this->input->is_ajax_request()) {
      $this->form_validation->set_rules('mamt_aksi', 'mamt_aksi', 'required');
      $this->form_validation->set_rules('mamt_strst_kode', 'mamt_strst_kode', 'required');
      $this->form_validation->set_rules('mamt_mamtrs_kode', 'mamt_mamtrs_kode', 'required');
      $this->form_validation->set_rules('mamt_tglawal', 'mamt_tglawal', 'required');
      $this->form_validation->set_rules('mamt_tglakhir', 'mamt_tglakhir', 'required');
      $this->form_validation->set_rules('mamt_buffer', 'mamt_buffer', 'required');

      if (!$this->form_validation->run()) {
        $error = $this->form_validation->error_array();
      }

      if (!empty($error)) {
        respon_api(400, null, null, $error);
      }

      empty($_POST['mamt_aktif'])
        ? $qwer_aktif = 0
        : $qwer_aktif = 1;

      $data = array(
        'MAMTRSJ_STRST_KODE' => $post['mamt_strst_kode'],
        'MAMTRSJ_MAMTRS_KODE' => $post['mamt_mamtrs_kode'],
        'MAMTRSJ_BUFFER' => $post['mamt_buffer'],
        'MAMTRSJ_KUOTA' => $post['mamt_kuota'],
        'MAMTRSJ_TGL_AWAL' => 'TO_DATE(\'' . date('Y-m-d', strtotime($post['mamt_tglawal'])) . ' 00:00:00\'' . ', \'YYYY-MM-DD HH24:MI:SS\')',
        'MAMTRSJ_TGL_AKHIR' => 'TO_DATE(\'' . date('Y-m-d', strtotime($post['mamt_tglakhir'])) . ' 23:59:59\'' . ', \'YYYY-MM-DD HH24:MI:SS\')',
        'MAMTRSJ_IS_AKTIF' => $qwer_aktif,
      );

      if ($post['mamt_aksi'] == 'create') {
        $insert = $this->map_alat_medis_tind_rs_jdwl_model->insert($data);
        if ($insert) {
          respon_api(200, null, 'Data berhasil disimpan');
        } else {
          $error = getOraError($insert);
          respon_api(400, null, $error);
        }
      } else if ($post['mamt_aksi'] == 'update') {
        $id = $post['mamt_kode'];
        $update = $this->map_alat_medis_tind_rs_jdwl_model->update($data, $id);
        if ($update) {
          respon_api(200, null, 'Data berhasil diubah');
        } else {
          $error = getOraError($update);
          respon_api(400, null, $error);
        }
      }
    }
  }

  function del()
  {
    if (!empty($_POST['id'])) {
      $id = $_POST['id'];
      $delete = $this->map_alat_medis_tind_rs_jdwl_model->delete($id);
      if ($delete) {
        respon_api(200, null, 'Data berhasil dihapus');
      } else {
        $error = getOraError($delete);
        respon_api(400, null, $error);
      }
    }
  }

  function get_form_values()
  {
    if (!empty($_POST['id'])) {
      $id = $_POST['id'];
      $map = $this->map_alat_medis_tind_rs_jdwl_model->get_map_alat_medis_tind_rs_jdwl_by_id($id);
      foreach ($map->result() as $row) {
        $re_data = array(
          'mamt_kode' => $row->MAMTRSJ_ID,
          'mamt_strst_kode' => array("id" => $row->STRST_KODE, 'text' => $row->STRST_NAMA_TINDAKAN ?? ''),
          'mamt_mamtrs_kode' => array("id" => $row->MAMTRS_KODE, 'text' => $row->MAMTRS_NAMA_ALAT ?? ''),
          'mamt_tglawal' => $row->MAMTRSJ_TGL_AWAL,
          'mamt_tglakhir' => $row->MAMTRSJ_TGL_AKHIR,
          'mamt_buffer' => $row->MAMTRSJ_BUFFER,
          'mamt_kuota' => $row->MAMTRSJ_KUOTA,
          'mamt_aktif' => $row->MAMTRSJ_IS_AKTIF,
        );
      }
      respon_api(200, $re_data);
    }
  }

  function ajax_list()
  {
    $list = $this->map_alat_medis_tind_rs_jdwl_model->get_datatables();
    $data = array();
    $no = $_POST['start'];
    foreach ($list as $key) {
      $no++;
      $row = array();

      $key->MAMTRSJ_IS_AKTIF == 0
        ? $aktif = '<span class="label label-important">Nonaktif</span>'
        : $aktif = '<span class="label label-success">Aktif</span>';

      $row[] = $key->MAMTRSJ_ID;
      $row[] = $key->STRST_NAMA_TINDAKAN;
      $row[] = $key->MAMTRS_NAMA_ALAT;
      $row[] = $key->MAMTRSJ_TGL_AWAL;
      $row[] = $key->MAMTRSJ_TGL_AKHIR;
      $row[] = $key->MAMTRSJ_BUFFER;
      $row[] = $key->MAMTRSJ_KUOTA;
      $row[] = $aktif;

      $row[] = $key->MAMTRSJ_ID;

      $data[] = $row;
    }

    $output = array(
      "draw" => $_POST['draw'],
      "recordsTotal" => '',
      "recordsFiltered" => '',
      "data" => $data,
    );
    //output to json format
    echo json_encode($output);
  }

  function get_list_set_tindakan_rs_terjadwal()
  {
    $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
    $data = $this->map_alat_medis_tind_rs_jdwl_model->get_list_set_tindakan_rs_terjadwal($key);
    respon_api(200, $data);
  }

  function get_list_mst_alat_medis_tind_rs()
  {
    $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
    $data = $this->map_alat_medis_tind_rs_jdwl_model->get_list_mst_alat_medis_tind_rs($key);
    respon_api(200, $data);
  }
}
