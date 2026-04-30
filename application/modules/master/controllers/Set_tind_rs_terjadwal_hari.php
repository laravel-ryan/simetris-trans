<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Set_tind_rs_terjadwal_hari extends MY_Controller
{
  function __construct()
  {
    parent::__construct();
    $model = array('set_tind_rs_terjadwal_hari_model');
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
      $this->form_validation->set_rules('qwer_aksi', 'qwer_aksi', 'required');
      $this->form_validation->set_rules('qwer_tind_rs', 'qwer_tind_rs', 'required');
      $this->form_validation->set_rules('qwer_nama_hari', 'qwer_nama_hari', 'required');
      $this->form_validation->set_rules('qwer_kuota', 'qwer_kuota', 'required');

      if (!$this->form_validation->run()) {
        $error = $this->form_validation->error_array();
      }

      if (!empty($error)) {
        respon_api(400, null, null, $error);
      }

      empty($_POST['qwer_aktif'])
        ? $qwer_aktif = 0
        : $qwer_aktif = 1;

      $this->db->where('RHARI_KODE', $post['qwer_nama_hari']);
      $nama_hari = $this->db->get('REF_HARI')->row()->RHARI_NAMA;

      $data = array(
        'SET_TIND_RS_TERJDW_STRST_KODE' => $post['qwer_tind_rs'],
        'REF_HARI_RHARI_KODE' => $post['qwer_nama_hari'],
        'STRSTH_NAMA_HARI' => ucfirst($nama_hari),
        'STRSTH_KUOTA' => $post['qwer_kuota'],
        'STRSTH_STATUS_SETTING' => $post['qwer_status_setting'],
        'STRSTH_NO_URUT_AWAL' => $post['qwer_no_urut'],
        'STRSTH_JML_TIND_PERJAM' => $post['qwer_jum_tind_perjam'],
        // 'STRST_TGL_AKHIR' => 'TO_DATE(\'' . date('Y-m-d', strtotime($post['strt_akhir'])) . ' 00:00:00\'' . ', \'YYYY-MM-DD HH24:MI:SS\')',
        'STRSTH_ISAKTIF' => $qwer_aktif,
      );

      if ($post['qwer_aksi'] == 'create') {
        $insert = $this->set_tind_rs_terjadwal_hari_model->insert($data);
        if ($insert) {
          respon_api(200, null, 'Data berhasil disimpan');
        } else {
          $error = getOraError($insert);
          respon_api(400, null, $error);
        }
      } else if ($post['qwer_aksi'] == 'update') {
        $id = $post['qwer_kode'];
        $update = $this->set_tind_rs_terjadwal_hari_model->update($data, $id);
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
      $delete = $this->set_tind_rs_terjadwal_hari_model->delete($id);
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
      $map = $this->set_tind_rs_terjadwal_hari_model->get_set_tind_rs_terjadwal_hari_by_id($id);
      foreach ($map->result() as $row) {
        $re_data = array(
          'qwer_kode' => $row->STRSTH_KODE,
          'qwer_nama_hari' => array("id" => $row->RHARI_KODE, 'text' => $row->RHARI_NAMA ?? ''),
          'qwer_tind_rs' => array("id" => $row->STRST_KODE, 'text' => $row->STRST_NAMA_TINDAKAN ?? ''),
          'qwer_aktif' => $row->STRSTH_ISAKTIF,
          'qwer_kuota' => $row->STRSTH_KUOTA,
          'qwer_status_setting' => $row->STRSTH_STATUS_SETTING,
          'qwer_no_urut' => $row->STRSTH_NO_URUT_AWAL,
          'qwer_jum_tind_perjam' => $row->STRSTH_JML_TIND_PERJAM,
        );
      }
      respon_api(200, $re_data);
    }
  }

  function ajax_list()
  {
    $list = $this->set_tind_rs_terjadwal_hari_model->get_datatables();
    $data = array();
    $no = $_POST['start'];
    foreach ($list as $key) {
      $no++;
      $row = array();

      $key->STRSTH_ISAKTIF == 0
        ? $aktif = '<span class="label label-important">Nonaktif</span>'
        : $aktif = '<span class="label label-success">Aktif</span>';

      $row[] = $key->STRSTH_KODE;
      $row[] = $key->STRST_NAMA_TINDAKAN;
      $row[] = $key->RHARI_NAMA;
      $row[] = $key->STRSTH_KUOTA;
      $row[] = $this->view_select_status_setting($key->STRSTH_STATUS_SETTING);
      $row[] = $key->STRSTH_NO_URUT_AWAL;
      $row[] = $key->STRSTH_JML_TIND_PERJAM;
      $row[] = $aktif;

      $row[] = $key->STRSTH_KODE;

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
    $data = $this->set_tind_rs_terjadwal_hari_model->get_list_set_tindakan_rs_terjadwal($key);
    respon_api(200, $data);
  }

  function get_list_reff_hari()
  {
    $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
    $data = $this->set_tind_rs_terjadwal_hari_model->get_list_reff_hari($key);
    respon_api(200, $data);
  }

  function view_select_status_setting($key)
  {
    switch ($key) {
      case '1':
        return "Hanya Berlaku Hari Tersebut";
        break;

      case '2':
        return "Perubahan/Penambahan hari atau kuota";
        break;
    }
  }
}
