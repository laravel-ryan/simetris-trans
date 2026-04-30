<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Map_rek_unit extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/map_rek_unit_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['map'] = $this->map_rek_unit_model->get_map_rek_unit();
        $this->render('master/map_rek_unit', $data, $this->menu);
    }

    public function save() {
        
        $issukses = '0';
        if (!empty($_POST['aksi'])) {
            
            if (!empty($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            
            if ($_POST['aksi'] == 'create') { //insert

                $id = $this->map_rek_unit_model->ora_get_sequence('SC_MAP_REK_UNIT');
                $this->db->set('MRUNIT_OPSI', $_POST['opsi']);
                $this->db->set('MRUNIT_NOURUT', (!empty($_POST['noUrut'])?$_POST['noUrut']:'1'));
                $this->db->set('MST_UNIT_INSTALASI_MINS_KODE', $_POST['instalasi']);
                $this->db->set('MST_RUANG_MSR_KODE', $_POST['ruang']);
                $this->db->set('MST_REKENING_MREK_KODE', $_POST['rekening']);
                $this->db->set('MRUNIT_TGL_AWAL_VA', "TO_DATE('" .$_POST['inputTglAwal']. "','DD-MM-YYYY')", FALSE);
                $this->db->set('MRUNIT_TGL_AKHIR_VA', "TO_DATE('" .$_POST['inputTglAkhir']. "','DD-MM-YYYY')", FALSE);
                $this->db->set('MRUNIT_ISAKTIF', $status);
                $this->db->set('MRUNIT_USERUPDATE', $this->session->userdata('userid'));
                $this->db->set('MRUNIT_LASTUPDATE', "SYSDATE", FALSE);
                $this->db->set('MRUNIT_ID', $id);
                $insert = $this->db->insert('MAP_REKENING_UNIT');

                if ($insert == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data mapping rekening unit berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('tambah mapping rekening unit', $id, $this->session->userdata('username'), 'master mapping rekening unit', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

            } else if ($_POST['aksi'] == 'update') { //update

                $id = $_POST['kode'];
                $this->db->set('MRUNIT_OPSI', $_POST['opsi']);
                $this->db->set('MRUNIT_NOURUT', (!empty($_POST['noUrut'])?$_POST['noUrut']:'1'));
                $this->db->set('MST_UNIT_INSTALASI_MINS_KODE', $_POST['instalasi']);
                $this->db->set('MST_RUANG_MSR_KODE', $_POST['ruang']);
                $this->db->set('MST_REKENING_MREK_KODE', $_POST['rekening']);
                $this->db->set('MRUNIT_TGL_AWAL_VA', "TO_DATE('" .$_POST['inputTglAwal']. "','DD-MM-YYYY')", FALSE);
                $this->db->set('MRUNIT_TGL_AKHIR_VA', "TO_DATE('" .$_POST['inputTglAkhir']. "','DD-MM-YYYY')", FALSE);
                $this->db->set('MRUNIT_ISAKTIF', $status);
                $this->db->set('MRUNIT_USERUPDATE', $this->session->userdata('userid'));
                $this->db->set('MRUNIT_LASTUPDATE', "SYSDATE", FALSE);
                $this->db->where('MRUNIT_ID', $id);
                $update = $this->db->update('MAP_REKENING_UNIT');

                if ($update == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data mapping rekening unit berhasil diubah');
                } else {
                    $error = getOraError($update);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('ubah mapping rekening unit', $id, $this->session->userdata('username'), 'master mapping rekening unit', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
           
            }
        }
        redirect('master/map_rek_unit');
        
    }

    
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $delete = $this->map_rek_unit_model->delete($id);
            if ($delete == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data mapping rekening unit berhasil dihapus');
            } else {
                $error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus mapping rekening unit', $_POST['kode'], $this->session->userdata('username'), 'master mapping rekening unit', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $map = $this->map_rek_unit_model->get_map_rek_unit_by_id($id);
            foreach ($map->result() as $row) {
                $re_data = array(
                    'kode' => $row->MRUNIT_ID,
                    'instalasi' => !empty($row->MST_UNIT_INSTALASI_MINS_KODE) ? $row->MST_UNIT_INSTALASI_MINS_KODE : '',
                    'ruang' => !empty($row->MST_RUANG_MSR_KODE) ? $row->MST_RUANG_MSR_KODE : '',
                    'rekening' => $row->MST_REKENING_MREK_KODE,
                    'opsi' => !empty($row->MRUNIT_OPSI) ? $row->MRUNIT_OPSI : '1',
                    'noUrut' => !empty($row->MRUNIT_NOURUT) ? $row->MRUNIT_NOURUT : 1,
                    'tglAwal' => $row->TGL_AWAL,
                    'tglAkhir' => $row->TGL_AKHIR,
                    'isAktif' => $row->MRUNIT_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/map_rek_unit');
        }
    }

    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $map = $this->map_rek_unit_model->get_map_rek_unit_by_name($key);
            foreach ($map->result() as $row) {
                if ($row->MRUNIT_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                if ($row->MRUNIT_OPSI == 1) {
                    $opsi = 'INSTALASI';
                } else {
                    $opsi = 'RUANG RAWAT';
                }
                echo '<tr id="' . $row->MRUNIT_ID . '" class="value">';
                echo '<td>' . $row->MRUNIT_ID . '</td>';
                echo '<td>' . $row->MINS_NAMA . '</td>';
                echo '<td>' . $row->MSR_NAMA . '</td>';
                echo '<td>' . $row->MREK_NOREK . ' - ' . $row->MBA_NAMA . '</td>';
                echo '<td>' . $opsi . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        } else {
            redirect('master/map_rek_unit');
        }
    }

}
