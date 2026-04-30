<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Set_tindakan_rs_terjadwal extends MY_Controller
{
  function __construct()
  {
    parent::__construct();
    $model = array('set_tindakan_rs_terjadwal_model');
    $this->load->helper(['mst_produk_helper']);
    $this->load->library('form_validation');
    $this->load->model($model);
    $this->menu['top_menu'] = TRUE;
    $this->menu['active'] = 3;
    $this->menu['title'] = "Jadwal Rencana Tindakan";
  }

  function index()
  {
    // hafidz permintaan nonaktif untuk pindah ke master tindakan
    redirect('master/mst_tind_terjadwal/'); 
    // $this->render('view_jadwal_rencana_tindakan', $this->data, $this->menu);
  }

  function save()
  {
    $error = [];
    $post = $this->input->post(null, true);
    if ($this->input->is_ajax_request()) {
      $this->form_validation->set_rules('strt_aksi', 'strt_aksi', 'required');
      $this->form_validation->set_rules('strt_nama', 'strt_nama', 'required');
      $this->form_validation->set_rules('strt_instalasi', 'strt_instalasi', 'required');
      $this->form_validation->set_rules('strt_default_jumlah_tindakan', 'strt_default_jumlah_tindakan', 'required');
      $this->form_validation->set_rules('strs_jenis_penjadwalan', 'strs_jenis_penjadwalan', 'required');
      $this->form_validation->set_rules('strt_status_dokter', 'strt_status_dokter', 'required');
      $this->form_validation->set_rules('strt_tglawal', 'strt_tglawal', 'required');
      $this->form_validation->set_rules('strt_akhir', 'strt_akhir', 'required');

      if (!$this->form_validation->run()) {
        $error = $this->form_validation->error_array();
      }

      if (!empty($error)) {
        respon_api(400, null, null, $error);
      }

      empty($_POST['strt_aktif'])
        ? $strt_aktif = 0
        : $strt_aktif = 1;

      empty($_POST['strt_is_semua_tind_unit'])
        ? $strt_is_semua_tind_unit = 0
        : $strt_is_semua_tind_unit = 1;

      empty($_POST['strt_is_allow_cito'])
        ? $strt_is_allow_cito = 0
        : $strt_is_allow_cito = 1;

      empty($_POST['strt_is_menggunakan_alat'])
        ? $strt_is_menggunakan_alat = 0
        : $strt_is_menggunakan_alat = 1;

      empty($_POST['strt_is_kontrol_dokter'])
        ? $strt_is_kontrol_dokter = 0
        : $strt_is_kontrol_dokter = 1;

      empty($_POST['strt_is_kirim_notifikasi'])
        ? $strt_is_kirim_notifikasi = 0
        : $strt_is_kirim_notifikasi = 1;

      empty($_POST['strt_is_ada_jadwal'])
        ? $strt_is_ada_jadwal = 0
        : $strt_is_ada_jadwal = 1;

      empty($_POST['strt_is_masa_transisi'])
        ? $strt_is_masa_transisi = 0
        : $strt_is_masa_transisi = 1;

      $strt_instalasi = implode("|", explode(',', str_replace(' ', '', $post['strt_instalasi'])));

      $data = array(
        'STRST_NAMA_TINDAKAN' => $post['strt_nama'],
        'MST_UNIT_INSTALASI_MINS_KODE' => $strt_instalasi,
        'MST_PRODUK_MPRO_KODE' => $post['strt_produk'],
        'STRST_MIN_HARI_PEMESANAN' => $post['strt_min_hari_pemesanan'],
        'STRST_HARI_KE_DEFAULT' => $post['strt_hari_ke_default'],
        'STRST_HARI_KIRIM_NOTIFIKASI' => $post['strt_hari_kirim_notifikasi'],
        'STRST_DEFAULT_JML_TINDAKAN' => $post['strt_default_jumlah_tindakan'],
        'STRST_KUOTA' => $post['strt_kuota'],
        'STRST_BUFFER' => $post['strt_buffer'],
        'MST_UNIT_INST_MINS_KD_KONTROL' => $post['strt_mins_kd_kontrol'],
        'STRST_MIN_SEMI_CITO' => $post['strt_min_semi_cito'],
        'STRST_MIN_REGULER' => $post['strt_min_reguler'],
        'REF_PROG_UNGG_RS_RPURS_KODE' => $post['strt_ref_prog_ungg_rs'],
        'REF_JNS_TIND_RS_JDW_RJTRST_KOD' => $post['strt_ref_jns_tind_rs_jdw'],
        'STRST_GROUP_TINDAKAN' => $post['strt_grup_tindakan'],
        'STRST_SEQ_TINDAKAN' => $post['strt_seq_tindakan'],
        'STRST_INTERVAL' => $post['strt_interval'],
        'STRST_JENIS_PENJADWALAN' => $post['strs_jenis_penjadwalan'],
        'STRST_STATUS_DOKTER' => $post['strt_status_dokter'],
        'STRST_JENIS_ANTRIAN' => $post['strt_jenis_antrian'],
        'MST_UNIT_INST_MINS_KODE_DEFAU' => $post['strt_mins_kd_default'],
        'STRST_NO_URUT_AWAL' => $post['strt_no_urut_awal'],
        'STRST_JML_TIND_PERJAM' => $post['strt_jml_tind_perjam'],
        'STRST_TGL_AWAL' => 'TO_DATE(\'' . date('Y-m-d', strtotime($post['strt_tglawal'])) . ' 00:00:00\'' . ', \'YYYY-MM-DD HH24:MI:SS\')',
        'STRST_TGL_AKHIR' => 'TO_DATE(\'' . date('Y-m-d', strtotime($post['strt_akhir'])) . ' 00:00:00\'' . ', \'YYYY-MM-DD HH24:MI:SS\')',
        'STRST_IS_AKTIF' => $strt_aktif,
        'STRST_IS_SEMUA_TIND_UNIT' => $strt_is_semua_tind_unit,
        'STRST_IS_ALLOW_CITO' => $strt_is_allow_cito,
        'STRST_IS_MENGGUNAKAN_ALAT' => $strt_is_menggunakan_alat,
        'STRST_IS_KONTROL_DOKTER' => $strt_is_kontrol_dokter,
        'STRST_IS_KIRIM_NOTIFIKASI' => $strt_is_kirim_notifikasi,
        'STRST_IS_ADA_JADWAL' => $strt_is_ada_jadwal,
        'STRST_IS_MASA_TRANSISI' => $strt_is_masa_transisi,
      );

      empty($_POST['strt_ref_prog_ungg_rs_is_new'])
        ? $strt_ref_prog_ungg_rs_is_new = 0
        : $strt_ref_prog_ungg_rs_is_new = 1;

      if($strt_ref_prog_ungg_rs_is_new){
        $KODE_ID = $this->set_tindakan_rs_terjadwal_model->ora_get_sequence('SC_REF_PROGRAM_UNGGULAN_RS');
        $this->db->set('RPURS_KODE', $KODE_ID, FALSE);
        $this->db->set("RPURS_NAMA", $post['strt_ref_prog_ungg_rs']);
        $this->db->set("RPURS_IS_PENJADWALAN", '1');
        $this->db->set("RPURS_ISAKTIF", '1');
        $this->db->set("RPURS_LASTUPDATE", "SYSDATE", FALSE);
        $this->db->set("RPURS_USERUPDATE", $this->session->userdata('userid'), FALSE);
        $this->db->insert("REF_PROGRAM_UNGGULAN_RS");
        $data['REF_PROG_UNGG_RS_RPURS_KODE'] = $KODE_ID;
      }

      if ($post['strt_aksi'] == 'create') {
        $insert = $this->set_tindakan_rs_terjadwal_model->insert($data);
        if ($insert) {
          respon_api(200, null, 'Data berhasil disimpan');
        } else {
          $error = getOraError($insert);
          respon_api(400, null, $error);
        }
      } else if ($post['strt_aksi'] == 'update') {
        $id = $post['strt_kode'];
        $update = $this->set_tindakan_rs_terjadwal_model->update($data, $id);
        if ($update) {
          respon_api(200, null, 'Data berhasil diubah');
        } else {
          $error = getOraError($update);
          respon_api(400, null, $error);
        }
      } else {
        respon_api(400, null, null, "Request tidak valid, refersh halaman atau hubungi IT");
      }
    }
  }

  function del()
  {
    if (!empty($_POST['id'])) {
      $id = $_POST['id'];
      $delete = $this->set_tindakan_rs_terjadwal_model->delete($id);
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
      $map = $this->set_tindakan_rs_terjadwal_model->get_set_tindakan_rs_terjadwal_by_id($id);
      foreach ($map->result() as $row) {

        $mst_unit_instalasi_arr = explode('|', $row->MST_UNIT_INSTALASI_MINS_KODE);
        $this->db->where_in('MINS_KODE', $mst_unit_instalasi_arr);
        $query = $this->db->get('MST_UNIT_INSTALASI');
        $result = $query->result_array();
        $jenis_tind_rs_jadwal_arr_final = [];
        foreach ($result as $item) {
          $jenis_tind_rs_jadwal_arr_final[] = [
            'id' => $item['MINS_KODE'],
            'text' => $item['MINS_NAMA']
          ];
        }

        $re_data = array(
          'strt_kode' => $row->STRST_KODE,
          'strt_nama' => $row->STRST_NAMA_TINDAKAN,
          'strt_instalasi' => $jenis_tind_rs_jadwal_arr_final,
          'strt_produk' => array("id" => $row->MPRO_KODE, 'text' => $row->MPRO_NAMA ?? ''),
          'strt_min_hari_pemesanan' => $row->STRST_MIN_HARI_PEMESANAN,
          'strt_hari_ke_default' => $row->STRST_HARI_KE_DEFAULT,
          'strt_hari_kirim_notifikasi' => $row->STRST_HARI_KIRIM_NOTIFIKASI,
          'strt_default_jumlah_tindakan' => $row->STRST_DEFAULT_JML_TINDAKAN,
          'strt_kuota' => $row->STRST_KUOTA,
          'strt_buffer' => $row->STRST_BUFFER,
          'strt_aktif' => $row->STRST_IS_AKTIF,
          'strt_is_semua_tind_unit' => $row->STRST_IS_SEMUA_TIND_UNIT,
          'strt_is_allow_cito' => $row->STRST_IS_ALLOW_CITO,
          'strt_is_menggunakan_alat' => $row->STRST_IS_MENGGUNAKAN_ALAT,
          'strt_is_kontrol_dokter' => $row->STRST_IS_KONTROL_DOKTER,
          'strt_is_kirim_notifikasi' => $row->STRST_IS_KIRIM_NOTIFIKASI,
          'strt_is_ada_jadwal' => $row->STRST_IS_ADA_JADWAL,
          'strt_is_masa_transisi' => $row->STRST_IS_MASA_TRANSISI,
          'strt_tglawal' => $row->STRST_TGL_AWAL,
          'strt_akhir' => $row->STRST_TGL_AKHIR,
          'strt_mins_kd_kontrol' =>  array("id" => $row->MINS_KD_KONTROL_KODE, 'text' => $row->MINS_KD_KONTROL_NAMA ?? ''),
          'strt_min_semi_cito' => $row->STRST_MIN_SEMI_CITO,
          'strt_min_reguler' => $row->STRST_MIN_REGULER,
          'strt_ref_prog_ungg_rs' =>  array("id" => $row->RPURS_KODE, 'text' => $row->RPURS_NAMA ?? ''),
          'strt_ref_jns_tind_rs_jdw' =>  array("id" => $row->RJTRST_KODE, 'text' => $row->RJTRST_NAMA ?? ''),
          'strt_grup_tindakan' => $row->STRST_GROUP_TINDAKAN,
          'strt_seq_tindakan' => $row->STRST_SEQ_TINDAKAN,
          'strs_jenis_penjadwalan' => $row->STRST_JENIS_PENJADWALAN,
          'strt_status_dokter' => $row->STRST_STATUS_DOKTER,
          'strt_jenis_antrian' => $row->STRST_JENIS_ANTRIAN,
          'strt_mins_kd_default' =>  array("id" => $row->MINS_KD_DEFAU_KODE, 'text' => $row->MINS_KD_DEFAU_NAMA ?? ''),
          'strt_no_urut_awal' => $row->STRST_NO_URUT_AWAL,
          'strt_jml_tind_perjam' => $row->STRST_JML_TIND_PERJAM,
          'strt_interval' => $row->STRST_INTERVAL,
        );
      }
      respon_api(200, $re_data);
    }
  }

  function ajax_list()
  {
    $list = $this->set_tindakan_rs_terjadwal_model->get_datatables();
    $data = array();
    $no = $_POST['start'];
    foreach ($list as $key) {
      $no++;
      $row = array();

      $key->STRST_IS_AKTIF == 0
        ? $aktif = '<span class="label label-important">Nonaktif</span>'
        : $aktif = '<span class="label label-success">Aktif</span>';

      $query = $this->db->query("SELECT LISTAGG(rj.MINS_NAMA, ', ') WITHIN GROUP (ORDER BY rj.MINS_KODE) AS NAMA_INSTALASI
        FROM (
          SELECT TRIM(REGEXP_SUBSTR('".$key->MST_UNIT_INSTALASI_MINS_KODE."', '[^|]+', 1, LEVEL)) AS kode
          FROM dual
          CONNECT BY REGEXP_SUBSTR('".$key->MST_UNIT_INSTALASI_MINS_KODE."', '[^|]+', 1, LEVEL) IS NOT NULL
        ) kode_list
        JOIN MST_UNIT_INSTALASI rj ON rj.MINS_KODE = kode_list.kode");
      $result_instalasi = $query->row();

      $row[] = $key->STRST_KODE;
      $row[] = $key->STRST_NAMA_TINDAKAN;
      $row[] = $result_instalasi->NAMA_INSTALASI;
      $row[] = $key->STRST_TGL_AWAL;
      $row[] = $key->STRST_TGL_AKHIR;
      $row[] = $key->STRST_DEFAULT_JML_TINDAKAN;
      $row[] = $this->view_select_jenis_penjadwalan($key->STRST_JENIS_PENJADWALAN);
      $row[] = $this->view_select_status_dokter($key->STRST_STATUS_DOKTER);
      $row[] = $aktif;

      $row[] = $key->STRST_KODE;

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

  function get_list_mst_instalasi()
  {
    $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
    $data = $this->set_tindakan_rs_terjadwal_model->get_list_mst_instalasi($key);
    respon_api(200, $data);
  }

  function get_list_mst_produk()
  {
    $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
    $data = $this->set_tindakan_rs_terjadwal_model->get_list_mst_produk($key);
    respon_api(200, $data);
  }

  function get_list_ref_jenis_tind_rs_terjadwal()
  {
    $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
    $data = $this->set_tindakan_rs_terjadwal_model->get_list_ref_jenis_tind_rs_terjadwal($key);
    respon_api(200, $data);
  }

  function get_list_ref_program_unggulan_rs()
  {
    $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
    $data = $this->set_tindakan_rs_terjadwal_model->get_list_ref_program_unggulan_rs($key);
    respon_api(200, $data);
  }

  function view_select_jenis_penjadwalan($key)
  {
    switch ($key) {
      case '1':
        return "Tindakan";
        break;

      case '2':
        return "Operasi";
        break;

      case '3':
        return "Kontrol";
        break;
    }
  }

  function view_select_status_dokter($key)
  {
    switch ($key) {
      case '1':
        return "Tidak Melihat Dokter";
        break;

      case '2':
        return "Melihat Dokter Tanpa Jadwal";
        break;

      case '3':
        return "Melihat Jadwal Dokter";
        break;
    }
  }
}
