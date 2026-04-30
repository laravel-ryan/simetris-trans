<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_barang_medis_sitostatika extends MY_Controller {

    public function __construct() 
    {
        parent::__construct();
        $model = array('menu_model', 'master/mst_barang_medis_sitostatika_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }


    public function index() 
    {
        $this->menu['active'] = 3;

        $data['brg_medis'] = $this->mst_barang_medis_sitostatika_model->get_barang_medis();
        $data['brg_gen_medis'] = $this->mst_barang_medis_sitostatika_model->get_barang_medis_generik();
        $data['sitostatika'] = $this->mst_barang_medis_sitostatika_model->get_mst_brg_sitostatika();

        $this->render('master/mst_barang_medis_sitostatika', $data, $this->menu);
    }


    public function save() 
    {
        $id = $_POST['kode'];
        $cekBarang = $this->mst_barang_medis_sitostatika_model->get_mst_sito_by_barang_medis($_POST['barangmedis'], $id);

        if (!empty($cekBarang)) {
            $this->session->set_flashdata('error', 'Barang sudah tersetting');
        } else {
            /* INSERT SECTION */
            if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {

                if (!empty($_POST['isAktif'])) {
                    $status = 1;
                } else {
                    $status = 0;
                }

                $id = $this->mst_barang_medis_sitostatika_model->ora_get_sequence('SC_MST_BRG_MEDIS_SITOSTATIKA');
                $data = array(
                    'MBMSITO_KODE' => $id,
                    'MBMSITO_NAMA' => $_POST['nama'],
                    'MBMSITO_KETERANGAN' => $_POST['keterangan'],
                    'MBMSITO_ISAKTIF' => $status,
                    'REF_GNRK_BR_MEDIS_RGBRGM_KOD' => $_POST['baranggenerik'],
                    'MST_BRG_MDS_MBMDS_KODE' => $_POST['barangmedis'],
                    'MBMSITO_USERUPDATE' => $this->session->userdata('userid')
                );

                $insert = $this->mst_barang_medis_sitostatika_model->insert($data);
                if ($insert == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data barang sitostatika berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('tambah barang sitostatika', serialize($date), $this->session->userdata('username'),
                    'master barang sitostatika', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

                /*  UPDATE SECTION */
            } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
                if (!empty($_POST['isAktif'])) {
                    $status = 1;
                } else {
                    $status = 0;
                }
                $data = array(
                    'MBMSITO_KODE' => $_POST['kode'],
                    'MBMSITO_NAMA' => $_POST['nama'],
                    'MBMSITO_KETERANGAN' => $_POST['keterangan'],
                    'MBMSITO_ISAKTIF' => $status,
                    'REF_GNRK_BR_MEDIS_RGBRGM_KOD' => $_POST['baranggenerik'],
                    'MST_BRG_MDS_MBMDS_KODE' => $_POST['barangmedis'],
                    'MBMSITO_USERUPDATE' => $this->session->userdata('userid')
                );
                $id = $_POST['kode'];

                $update = $this->mst_barang_medis_sitostatika_model->update($data, $id);

                if ($update == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data barang sitostatika berhasil diubah');
                } else {
                    $error = getOraError($update);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('ubah barang sitostatika', $_POST['kode'], $this->session->userdata('username'), 'master barang sitostatika', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
            }

        }

        redirect('master/mst_barang_medis_sitostatika');
    }


    public function delete() 
    {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_barang_medis_sitostatika_model->delete($id);
            if ($delete == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data barang sitostatika berhasil dihapus');
            } else {
                $error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus barang sitostatika', $_POST['kode'], $this->session->userdata('username'), 'master barang sitostatika', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }


    function get_form_values() 
    {
        if (!empty($_POST['id'])) {

            $id = $_POST['id'];
            
            $sitostatika = $this->mst_barang_medis_sitostatika_model->get_mst_brg_sitostatika_by_id($id);
            
            foreach ($sitostatika->result() as $row) {
                $re_data = array(
                    'kode' => $row->MBMSITO_KODE,
                    'nama' => $row->MBMSITO_NAMA,
                    'keterangan' => $row->MBMSITO_KETERANGAN,
                    'barangmedis' => $row->MST_BRG_MDS_MBMDS_KODE,
                    'baranggenerik' => $row->REF_GNRK_BR_MEDIS_RGBRGM_KOD,
                    'isAktif' => $row->MBMSITO_ISAKTIF
                );
            }

            echo json_encode($re_data);
        } else {
            redirect('master/mst_barang_medis_sitostatika');
        }
    }


    function search() 
    {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bms = $this->mst_barang_medis_sitostatika_model->get_mst_brg_sitostatika_by_name($key);

            foreach ($bms->result() as $row) {
                if ($row->MBMSITO_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->MBMSITO_KODE . '" class="value">';
                    echo '<td>' . $row->MBMDS_NAMA_DAGANG . '</td>';
                    echo '<td>' . $row->MBMSITO_NAMA . '</td>';
                    echo '<td>' . $row->MBMSITO_KETERANGAN . '</td>';
                    echo '<td>' . $row->RGBRGM_NAMA . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/mst_barang_medis_sitostatika');
        }
    }

    public function getShowDropdownBarangGenerik(){
        $list_brggen = $this->mst_barang_medis_sitostatika_model->get_barang_medis_generik()->result();
        echo json_encode($list_brggen);
    }


    public function getShowDropdownBarangSito() {
        $list_sito = $this->mst_barang_medis_sitostatika_model->get_barang_medis_sito()->result();
        echo json_encode($list_sito);
    }

}
