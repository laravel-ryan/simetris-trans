<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Jadwal_rencana_tindakan extends MY_Controller
{
  function __construct()
  {
    parent::__construct();
    $model = array('jadwal_rencana_tindakan_model');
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
      $this->form_validation->set_rules('rkkb_aksi', 'rkkb_aksi', 'required');
      $this->form_validation->set_rules('rkkb_nama', 'rkkb_nama', 'required');

      if (!$this->form_validation->run()) {
        $error = $this->form_validation->error_array();
      }

      if (!empty($error)) {
        respon_api(400, null, null, $error);
      }

      empty($_POST['rkkb_aktif'])
        ? $rkkb_aktif = 0
        : $rkkb_aktif = 1;

      empty($_POST['rkkb_default'])
        ? $rkkb_default = 0
        : $rkkb_default = 1;

      empty($_POST['rkkb_tracer'])
        ? $rkkb_tracer = 0
        : $rkkb_tracer = 1;

      empty($_POST['rkkb_is_kunj_berulang'])
        ? $rkkb_is_kunj_berulang = 0
        : $rkkb_is_kunj_berulang = 1;

      empty($_POST['rkkb_is_ren_tind'])
        ? $rkkb_is_ren_tind = 0
        : $rkkb_is_ren_tind = 1;

      empty($_POST['rkkb_is_akses_tertentu'])
        ? $rkkb_is_akses_tertentu = 0
        : $rkkb_is_akses_tertentu = 1;

      empty($_POST['rkkb_is_jenis_regio'])
        ? $rkkb_is_jenis_regio = 0
        : $rkkb_is_jenis_regio = 1;

      $rkkb_jenis_tind_rs = implode("|", explode(',', $post['rkkb_jenis_tind_rs']));
      $rkkb_ref_formasi_tindakan = implode("|", explode(',', str_replace(' ', '', $post['rkkb_ref_formasi_tindakan'])));

      $data = array(
        'RKKBER_NAMA' => $post['rkkb_nama'],
        'MST_INSTALASI_MINS_KODE' => $post['rkkb_instalasi'],
        'RKKBER_KUOTA' => $post['rkkb_kuota'],
        'RKKBER_GRUP' => $post['rkkb_grup'],
        'RKKBER_KAT_KODE_KUNJ_ULANG' => $post['rkkb_kat_kode_kunj_ulang'],
        'REF_JNS_TIND_RS_JDW_RJTRST_KOD' => $rkkb_jenis_tind_rs,
        'RKKBER_KODE_TIND_LAIN' => $post['rkkb_kd_tind_lain'],
        'REF_JENIS_DETAIL_INST_RJDI_KOD' => $post['rkkb_ref_jenis_detail_instruksi'],
        'REF_FRM_TND_RFTIND_KD_PLKS' => $rkkb_ref_formasi_tindakan,
        'RKKBER_ISI_PESAN' => $post['rkkb_pesan'],
        // 'MDKEP_TGL_AKHIR' => 'TO_DATE(\'' . date('Y-m-d', strtotime($post['mdkep_akhir'])) . ' 00:00:00\'' . ', \'YYYY-MM-DD HH24:MI:SS\')',
        'RKKBER_ISAKTIF' => $rkkb_aktif,
        'RKKBER_IS_DEFAULT' => $rkkb_default,
        'RKKBER_IS_TRACER' => $rkkb_tracer,
        'RKKBER_IS_INPUT_KUNJ_BERULANG' => $rkkb_is_kunj_berulang,
        'RKKBER_IS_RENCANA_TINDAKAN' => $rkkb_is_ren_tind,
        'RKKBER_IS_AKSES_TERTENTU' => $rkkb_is_akses_tertentu,
        'RKKBER_IS_JENIS_REGIO' => $rkkb_is_jenis_regio,
        'RKKBER_USERUPDATE' => $this->session->userdata('userid'),
      );

      empty($_POST['rkkb_jenis_tind_rs_is_new'])
        ? $rkkb_jenis_tind_rs_is_new = 0
        : $rkkb_jenis_tind_rs_is_new = 1;

      if ($rkkb_jenis_tind_rs_is_new) {
        $jenis_tind_rs_new_arr = explode(',', $post['rkkb_jenis_tind_rs']);
        foreach ($jenis_tind_rs_new_arr as $key => $value) {
          $this->db->where("RJTRST_KODE", $value);
          $is_data_new = $this->db->get("REF_JENIS_TIND_RS_TERJADWAL")->row();
          if (empty($is_data_new)) {
            // CREATE SEQUENCE SIMRS20250407.SC_REF_JENIS_TIND_RS_TERJADWAL START WITH 76 INCREMENT BY 1 MINVALUE 1 MAXVALUE 9999999999999999999999999999 NOCYCLE NOCACHE NOORDER
            $KODE_ID = $this->jadwal_rencana_tindakan_model->ora_get_sequence('SC_REF_JENIS_TIND_RS_TERJADWAL');
            $this->db->set('RJTRST_KODE', $KODE_ID, FALSE);
            $this->db->set("RJTRST_NAMA", $value);
            $this->db->set("RJTRST_USERUPDATE", $this->session->userdata('userid'), FALSE);
            $this->db->insert("REF_JENIS_TIND_RS_TERJADWAL");

            $parts = explode('|', $rkkb_jenis_tind_rs);

            foreach ($parts as &$part) {
              if ($part === $value) {
                $part = $KODE_ID;
              }
            }

            $rkkb_jenis_tind_rs = implode("|", $parts);
          }
        }
        $data['REF_JNS_TIND_RS_JDW_RJTRST_KOD'] = $rkkb_jenis_tind_rs;
      }

      if ($post['rkkb_aksi'] == 'create') {
        $insert = $this->jadwal_rencana_tindakan_model->insert($data);
        if ($insert) {
          respon_api(200, null, 'Data berhasil disimpan');
        } else {
          $error = getOraError($insert);
          respon_api(400, null, $error);
        }
      } else if ($post['rkkb_aksi'] == 'update') {
        $id = $post['rkkb_kode'];
        $update = $this->jadwal_rencana_tindakan_model->update($data, $id);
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
      $delete = $this->jadwal_rencana_tindakan_model->delete($id);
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
      $map = $this->jadwal_rencana_tindakan_model->get_ref_kode_kunj_berulang_by_id($id);
      foreach ($map->result() as $row) {

        $jenis_tind_rs_jadwal_arr = explode('|', $row->REF_JNS_TIND_RS_JDW_RJTRST_KOD);
        $this->db->where_in('RJTRST_KODE', $jenis_tind_rs_jadwal_arr);
        $query = $this->db->get('REF_JENIS_TIND_RS_TERJADWAL');
        $result = $query->result_array();
        $jenis_tind_rs_jadwal_arr_final = [];
        foreach ($result as $item) {
          $jenis_tind_rs_jadwal_arr_final[] = [
            'id' => $item['RJTRST_KODE'],
            'text' => $item['RJTRST_NAMA']
          ];
        }

        $ref_formasi_tindakan_arr = explode('|', $row->REF_FRM_TND_RFTIND_KD_PLKS);
        $this->db->where_in('RFTIND_KODE', $ref_formasi_tindakan_arr);
        $query = $this->db->get('REF_FORMASI_TINDAKAN');
        $result = $query->result_array();
        $ref_formasi_tindakan_arr_final = [];
        foreach ($result as $item) {
          $ref_formasi_tindakan_arr_final[] = [
            'id' => $item['RFTIND_KODE'],
            'text' => $item['RFTIND_NAMA']
          ];
        }

        $re_data = array(
          'rkkb_kode' => $row->RKKBER_KODE,
          'rkkb_nama' => $row->RKKBER_NAMA,
          'rkkb_instalasi' => $row->MINS_KODE,
          'rkkb_instalasi_teks' => $row->MINS_NAMA ?? '',
          'rkkb_kuota' => $row->RKKBER_KUOTA,
          'rkkb_grup' => $row->RKKBER_GRUP,
          'rkkb_kat_kode_kunj_ulang' => $row->RKKBER_KAT_KODE_KUNJ_ULANG,
          'rkkb_jenis_tind_rs' => $jenis_tind_rs_jadwal_arr_final,
          'rkkb_kd_tind_lain' => $row->RJTRST_KODE,
          'rkkb_kd_tind_lain_teks' => $row->RJTRST_NAMA ?? '',
          'rkkb_ref_jenis_detail_instruksi' => $row->RJDI_KODE,
          'rkkb_ref_jenis_detail_instruksi_teks' => $row->RJDI_NAMA ?? '',
          'rkkb_ref_formasi_tindakan' => $ref_formasi_tindakan_arr_final,
          'rkkb_pesan' => $row->RKKBER_ISI_PESAN,
          'rkkb_aktif' => $row->RKKBER_ISAKTIF,
          'rkkb_default' => $row->RKKBER_IS_DEFAULT,
          'rkkb_tracer' => $row->RKKBER_IS_TRACER,
          'rkkb_is_kunj_berulang' => $row->RKKBER_IS_INPUT_KUNJ_BERULANG,
          'rkkb_is_ren_tind' => $row->RKKBER_IS_RENCANA_TINDAKAN,
          'rkkb_is_akses_tertentu' => $row->RKKBER_IS_AKSES_TERTENTU,
          'rkkb_is_jenis_regio' => $row->RKKBER_IS_JENIS_REGIO,
        );
      }
      respon_api(200, $re_data);
    }
  }

  function ajax_list()
  {
    $list = $this->jadwal_rencana_tindakan_model->get_datatables();
    $data = array();
    $no = $_POST['start'];
    foreach ($list as $key) {
      $no++;
      $row = array();

      $key->RKKBER_ISAKTIF == 0
        ? $aktif = '<span class="label label-important">Nonaktif</span>'
        : $aktif = '<span class="label label-success">Aktif</span>';

      $key->RKKBER_IS_DEFAULT == 0
        ? $default = '<span class="label label-important">Nonaktif</span>'
        : $default = '<span class="label label-success">Aktif</span>';

      $key->RKKBER_IS_TRACER == 0
        ? $tracer = '<span class="label label-important">Nonaktif</span>'
        : $tracer = '<span class="label label-success">Aktif</span>';

      $key->RKKBER_IS_INPUT_KUNJ_BERULANG == 0
        ? $input_kunj_berulang = '<span class="label label-important">Nonaktif</span>'
        : $input_kunj_berulang = '<span class="label label-success">Aktif</span>';

      $key->RKKBER_IS_RENCANA_TINDAKAN == 0
        ? $rencana_tind = '<span class="label label-important">Nonaktif</span>'
        : $rencana_tind = '<span class="label label-success">Aktif</span>';

      $key->RKKBER_IS_AKSES_TERTENTU == 0
        ? $akses_tertentu = '<span class="label label-important">Nonaktif</span>'
        : $akses_tertentu = '<span class="label label-success">Aktif</span>';

      $key->RKKBER_IS_JENIS_REGIO == 0
        ? $jenis_regio = '<span class="label label-important">Nonaktif</span>'
        : $jenis_regio = '<span class="label label-success">Aktif</span>';

      $query = $this->db->query("SELECT LISTAGG(rj.RJTRST_NAMA, ', ') WITHIN GROUP (ORDER BY rj.RJTRST_KODE) AS NAMA_JENIS
      FROM (
        SELECT TRIM(REGEXP_SUBSTR('" . $key->REF_JNS_TIND_RS_JDW_RJTRST_KOD . "', '[^|]+', 1, LEVEL)) AS kode
        FROM dual
        CONNECT BY REGEXP_SUBSTR('" . $key->REF_JNS_TIND_RS_JDW_RJTRST_KOD . "', '[^|]+', 1, LEVEL) IS NOT NULL
      ) kode_list
      JOIN REF_JENIS_TIND_RS_TERJADWAL rj ON rj.RJTRST_KODE = kode_list.kode");
      $result_jenis = $query->row();

      $row[] = $key->RKKBER_KODE;
      $row[] = $key->RKKBER_NAMA;
      $row[] = $key->MINS_NAMA;
      $row[] = $key->RKKBER_KUOTA;
      $row[] = $key->RKKBER_GRUP;
      $row[] = $this->view_select_kategori($key->RKKBER_KAT_KODE_KUNJ_ULANG);
      $row[] = $result_jenis->NAMA_JENIS;
      $row[] = $key->RJTRST_NAMA;
      $row[] = $key->RJDI_NAMA;
      $row[] = $key->REF_FRM_TND_RFTIND_KD_PLKS;
      $row[] = $key->RKKBER_ISI_PESAN;
      $row[] = $aktif;
      // $row[] = $default;
      // $row[] = $tracer;
      // $row[] = $input_kunj_berulang;
      // $row[] = $rencana_tind;
      // $row[] = $akses_tertentu;
      // $row[] = $jenis_regio;

      $row[] = $key->RKKBER_KODE;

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
    $data = $this->jadwal_rencana_tindakan_model->get_list_mst_instalasi($key);
    respon_api(200, $data);
  }

  function get_list_ref_jenis_tind_rs_terjadwal()
  {
    $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
    $data = $this->jadwal_rencana_tindakan_model->get_list_ref_jenis_tind_rs_terjadwal($key);
    respon_api(200, $data);
  }

  function get_list_ref_jenis_detail_instruksi()
  {
    $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
    $data = $this->jadwal_rencana_tindakan_model->get_list_ref_jenis_detail_instruksi($key);
    respon_api(200, $data);
  }

  function get_list_ref_formasi_tindakan()
  {
    $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
    $data = $this->jadwal_rencana_tindakan_model->get_list_ref_formasi_tindakan($key);
    respon_api(200, $data);
  }

  function view_select_kategori($key)
  {
    switch ($key) {
      case '1':
        return "WO Operasi";
        break;
      case '2':
        return "WO Cathlab";
        break;
      case '3':
        return "WO Penunjang";
        break;
      case '4':
        return "Tindakan/Kontrol";
        break;
      case '5':
        return "Pelayanan Khusus";
        break;
    }
  }
}
