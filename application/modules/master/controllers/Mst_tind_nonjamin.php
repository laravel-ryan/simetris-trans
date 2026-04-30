<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_tind_nonjamin extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $model = array('menu_model', 'master/Mst_tind_nonjamin_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index()
    {
        $this->menu['active'] = 3;
        $data['list_product'] = $this->Mst_tind_nonjamin_model->getAllProduct();
        $data['list_carabayar'] = $this->Mst_tind_nonjamin_model->getAllCaraBayar();
        $data['list_tindnonjamin'] = $this->Mst_tind_nonjamin_model->get_tindnonjamin();

        $data['lastcode'] = $this->Mst_tind_nonjamin_model->getLastCode();


        $this->render('master/mst_tind_nonjamin', $data, $this->menu);
    }

    public function save()
    {
        $issukses = '0';
        if (!empty($_POST['aktif'])) {
            $status = 1;
        } else {
            $status = 0;
        }

        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $data = array(
                'MTNJMN_KODE' => $this->Mst_tind_nonjamin_model->getLastCode(), //$_POST['kode'],
                'MTNJMN_TGL_AWAL' => $_POST['tglAwal'],
                'MTNJMN_TGL_AKHIR' => $_POST['tglAkhir'],
                'MST_PRODUK_MPRO_KODE' => $_POST['mProKode'],
                'REF_CARA_BAYAR_RCB_KODE' => $_POST['rcbKode'],
                'MTNJMN_PERSEN_SUBSIDI' => $_POST['persenSubsidi'],
                'MTNJMN_NOMINAL_SUBSIDI' => $_POST['subsidi'],
                'MTNJMN_KETERANGAN' => $_POST['keterangan'],
                'MTNJMN_USERUPDATE' => $this->session->userdata('userid'),

            );

            $insert = $this->Mst_tind_nonjamin_model->insert($data);

            if ($insert == '1') {
                $this->session->set_flashdata('success', 'Data master tindakan tidak-dijamin berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity(
                'tambah tindakan tidak-dijamin',
                serialize($date),
                $this->session->userdata('username'),
                'master tindakan tidak-dijamin',
                'master',
                $_SERVER['REMOTE_ADDR'],
                $this->issukses
            );
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {

            if (!empty($_POST['aktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $data = array(
                'MTNJMN_TGL_AWAL' => $_POST['tglAwal'],
                'MTNJMN_TGL_AKHIR' => $_POST['tglAkhir'],
                'MST_PRODUK_MPRO_KODE' => $_POST['mProKode'],
                'REF_CARA_BAYAR_RCB_KODE' => $_POST['rcbKode'],
                'MTNJMN_PERSEN_SUBSIDI' => $_POST['persenSubsidi'],
                'MTNJMN_NOMINAL_SUBSIDI' => $_POST['subsidi'],
                'MTNJMN_KETERANGAN' => $_POST['keterangan'],
                'MTNJMN_USERUPDATE' => $this->session->userdata('userid'),
            );
            $id = $_POST['kode'];

            $update = $this->Mst_tind_nonjamin_model->update($data, $id);

            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data kamar rawat berhasil diubah');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity(
                'edit tindakan tidak-dijamin',
                $_POST,
                $this->session->userdata('username'),
                'master tindakan tidak-dijamin',
                'master',
                $_SERVER['REMOTE_ADDR'],
                $issukses
            );
        }
        redirect('master/mst_tind_nonjamin');
        // end of update section
        /*         * ************************************************************************ */
    }

    function getAllProductByNama()
    {
        if (!empty($_POST['key'])) {
            $nama = $_POST['key'];
            $product = $this->Mst_tind_nonjamin_model->getAllProductByNama($key);
            foreach ($product->result() as $row) {
                $re_data = array(
                    'kode' => $row->MPRO_KODE,
                    'nama' => $row->MPRO_NAMA
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_tind_nonjamin');
        }
    }

    function get_form_values()
    {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $tindnonjamin = $this->Mst_tind_nonjamin_model->get_tindnonjamin_by_id($id);
            foreach ($tindnonjamin->result() as $row) {
                $re_data = array(
                    'kode' => $row->MTNJMN_KODE,
                    'tglAwal' => $row->MTNJMN_TGL_AWAL,
                    'tglAkhir' => $row->MTNJMN_TGL_AKHIR,
                    'mProKode' => $row->MST_PRODUK_MPRO_KODE,
                    'rcbKode' => $row->REF_CARA_BAYAR_RCB_KODE,
                    'persenSubsidi' => $row->MTNJMN_PERSEN_SUBSIDI,
                    'subsidi' => $row->MTNJMN_NOMINAL_SUBSIDI,
                    'keterangan' => $row->MTNJMN_KETERANGAN
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_tind_nonjamin');
        }
    }



    public function del()
    {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del_tindnonjamin = $this->Mst_tind_nonjamin_model->delete($id);
            if ($del_tindnonjamin == true) {
                $this->session->set_flashdata('success', 'Data master tindakan tidak-dijamin berhasil dihapus');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity(
                'hapus tindakan tidak-dijamin',
                $_POST,
                $this->session->userdata('username'),
                'master tindakan tidak-dijamin',
                'master',
                $_SERVER['REMOTE_ADDR'],
                $issukses
            );
        }
    }


    function search()
    {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->Mst_tind_nonjamin_model->get_tindnonjamin_by_name($key);
            foreach ($tindnonjamin->result() as $row) {
                if ($row->REF_CARA_BAYAR_RCB_KODE == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->MTNJMN_KODE . '" class="value">';
                echo '<td>' . $row->MTNJMN_TGL_AWAL . '</td>';
                echo '<td>' . $row->MTNJMN_TGL_AKHIR . '</td>';
                echo '<td>' . $row->MPRO_NAMA . '</td>';
                echo '<td>' . $row->RCB_NAMA . '</td>';
                echo '<td>' . $row->MTNJMN_PERSEN_SUBSIDI . '</td>';
                echo '<td>' . $row->MTNJMN_NOMINAL_SUBSIDI . '</td>';
                echo '<td>' . $row->MTNJMN_KETERANGAN . '</td>';
                echo '</tr>';
            }
        } else {
            redirect('master/mst_tind_nonjamin');
        }
    }
}
