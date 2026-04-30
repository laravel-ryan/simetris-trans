<?php

/**
 * Controller for Master Rekening
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 27-03-2014  -                Initial
 * 19-05-2016   Tri Adi         Penambahan kolom jenis rekening
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_rekening extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_rekening_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        
        //status rekening
        $this->optStatRek[STATUS_REK_PENAMPUNGAN] = 'Rekening Penampungan';
        $this->optStatRek[STATUS_REK_UANGMUKA] = 'Rekening Uang Muka';
        $this->optStatRek[STATUS_REK_PENERIMAAN] = 'Rekening Penerimaan RS';
        $this->optStatRek[STATUS_REK_PENGELUARAN] = 'Rekening Pengeluaran';
        $this->optStatRek[STATUS_REK_ALL] = 'All';
        
        //jenis rekening
        $this->optJnsRek[JENIS_REK_TUNAI] = 'Rekening Tunai';
        $this->optJnsRek[JENIS_REK_NONTUNAI] = 'Rekening Non Tunai';
        $this->optJnsRek[JENIS_REK_ALL] = 'All';
    }

    public function index() {
        $this->menu['active'] = 3;
        
        $data['bank'] = $this->mst_rekening_model->get_kode_bank();
        $dataRek = $this->mst_rekening_model->get_mst_rekening();
        $strRek = '';
        if (!empty($dataRek)) {
            foreach ($dataRek as $row) {
                if ($row->MREK_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                $strRek .= '<tr id="' . $row->MREK_KODE . '" class="value">';
                $strRek .= '<td>' . $row->MREK_KODE . '</td>';
                $strRek .= '<td>' . $row->MREK_NOREK . '</td>';
                $strRek .= '<td>' . $row->MREK_NAMA_PEMILIK . '</td>';
                $strRek .= '<td>' . $row->MREK_ALAMAT . '</td>';
                $strRek .= '<td>' . $row->MBA_NAMA . '</td>';
                $strRek .= '<td>' . $this->optStatRek[$row->MREK_STATUS_REK] . '</td>';
                $strRek .= '<td>' . $this->optJnsRek[$row->MREK_JENIS_REK] . '</td>';
                $strRek .= '<td>' . $isaktif . '</td>';
                $strRek .= '</tr>';
            }
        }
        $data['rekening'] = $strRek;
        
        //status rekening
        $opt = '';
        foreach ($this->optStatRek as $row => $val) {
            $opt .= '<option value="' . $row . '">' . $val . '</option>';
        }
        $data['optStatRek'] = $opt;

        //jenis rekening
        $optJns = '';
        foreach ($this->optJnsRek as $row => $val) {
            $optJns .= '<option value="' . $row . '">' . $val . '</option>';
        }
        $data['optJnsRek'] = $optJns;

        $this->render('master/mst_rekening', $data, $this->menu);
    }

    // save section
    public function save() {
        // insert section
        $issukses = '0';
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            if (!empty($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $data = array(
                'MREK_KODE' => $_POST['kode'],
                'MREK_NOREK' => $_POST['nomor'],
                'MREK_NAMA_PEMILIK' => $_POST['nama'],
                'MREK_ALAMAT' => $_POST['alamat'],
                'MREK_ISAKTIF' => $status,
                'MST_BANK_MBA_KODE' => $_POST['bank'],
                'MREK_STATUS_REK' => $_POST['inputStatus'],
                'MREK_JENIS_REK' => $_POST['inputJenis'],
                'MREK_USERUPDATE' => $this->session->userdata('userid')
            );

            $insert = $this->mst_rekening_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data bank berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah rekening', serialize($data), $this->session->userdata('username'), 'master rekening', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
            // end of insert section

            // update section
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            if (!empty($_POST['isAktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $data = array(
                'MREK_KODE' => $_POST['kode'],
                'MREK_NOREK' => $_POST['nomor'],
                'MREK_NAMA_PEMILIK' => $_POST['nama'],
                'MREK_ALAMAT' => $_POST['alamat'],
                'MREK_ISAKTIF' => $status,
                'MST_BANK_MBA_KODE' => $_POST['bank'],
                'MREK_STATUS_REK' => $_POST['inputStatus'],
                'MREK_JENIS_REK' => $_POST['inputJenis'],
                'MREK_USERUPDATE' => $this->session->userdata('userid')
            );
            $id = $_POST['kode'];

            $update = $this->mst_rekening_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data bank berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah rekening', $_POST['kode'], $this->session->userdata('username'), 'master rekening', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_rekening');
        // end of update section

    }
    // end of save section

    // delete section
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_rekening_model->delete($id);
            if ($delete == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data rekening berhasil dihapus');
            } else {
                $error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus rekening', $_POST['kode'], $this->session->userdata('username'), 'master rekening', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }
    // end of delete section

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $rekening = $this->mst_rekening_model->get_mst_rekening_by_id($id);
            foreach ($rekening as $row) {
                $re_data = array(
                    'kode' => $row->MREK_KODE,
                    'nomor' => $row->MREK_NOREK,
                    'nama' => $row->MREK_NAMA_PEMILIK,
                    'alamat' => $row->MREK_ALAMAT,
                    'isAktif' => $row->MREK_ISAKTIF,
                    'status' => $row->MREK_STATUS_REK,
                    'jenis' => $row->MREK_JENIS_REK,
                    'bank' => $row->MST_BANK_MBA_KODE
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_rekening');
        }
    }

    // search section
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $rekening = $this->mst_rekening_model->get_mst_rekening_by_name($key);
            foreach ($rekening as $row) {
                if ($row->MREK_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->MREK_KODE . '" class="value">';
                echo '<td>' . $row->MREK_KODE . '</td>';
                echo '<td>' . $row->MREK_NOREK . '</td>';
                echo '<td>' . $row->MREK_NAMA_PEMILIK . '</td>';
                echo '<td>' . $row->MREK_ALAMAT . '</td>';
                echo '<td>' . $row->MBA_NAMA . '</td>';
                echo '<td>' . $this->optStatRek[$row->MREK_STATUS_REK] . '</td>';
                echo '<td>' . $this->optJnsRek[$row->MREK_JENIS_REK] . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        } else {
            redirect('master/mst_rekening');
        }
    }
    // end of search section
    
}
