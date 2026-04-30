<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ref_wilayah extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'referensi/ref_wilayah_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $data['propinsi'] = $this->ref_wilayah_model->get_propinsi();
        $this->log_activity('view wilayah', '', $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('referensi/ref_wilayah', $data, $this->menu);
    }

    public function get_kotakab($id) {
        $kotakab = $this->ref_wilayah_model->get_kotakab($id);
        echo '<thead>';
        echo '<th>Kode</th>';
        echo '<th>Nama</th>';
        echo '<th>Kode Kemendagri</th>';
        echo '<th>Kode BPS</th>';
        echo '<th>Aktif?</th>';
        echo '</thead>';
        if ($kotakab->num_rows() > 0) {
            foreach ($kotakab->result() as $row) {
                if ($row->RKO_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RKO_KODE . '" class="kota">';
                echo '<td>' . $row->RKO_KODE . '</td>';
                echo '<td>' . $row->RKO_NAMA . '</a></td>';
                echo '<td>' . $row->RKO_KODE_BPS . '</td>';
                echo '<td>' . $row->RKO_KODE_KEMENDAGRI . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr>';
            echo '<td colspan=3 align="center">maaf data kosong</td>';
            echo '</tr>';
        }
    }

    public function get_kecamatan($id) {
        $kecamatan = $this->ref_wilayah_model->get_kecamatan($id);
        echo '<thead>';
        echo '<th>Kode</th>';
        echo '<th>Nama</td>';
        echo '<th>kode BPS</td>';
        echo '<th>kode Kemendagri</td>';
        echo '<th>Aktif?</th>';
        echo '</thead>';
        if ($kecamatan->num_rows() > 0) {
            foreach ($kecamatan->result() as $row) {
                if ($row->RKC_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RKC_KODE . '" class="kecamatan">';
                echo '<td>' . $row->RKC_KODE . '</td>';
                echo '<td>' . $row->RKC_NAMA . '</td>';
                echo '<td>' . $row->RKC_KODE_BPS . '</td>';
                echo '<td>' . $row->RKC_KODE_KEMENDAGRI . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr>';
            echo '<td colspan=3 align="center">maaf data kosong</td>';
            echo '</tr>';
        }
    }

    public function get_kelurahan($id) {
        $kelurahan = $this->ref_wilayah_model->get_kelurahan($id);
        if ($kelurahan->num_rows() > 0) {
            echo '<thead>';
            echo '<th>Kode</th>';
            echo '<th>Nama</th>';
            echo '<th>Aktif?</th>';
            echo '<th>Kodepos</th>';
            echo '<th>Kode BPS</th>';
			echo '<th>Kode Kemendagri</th>';
            echo '</thead>';
            foreach ($kelurahan->result() as $row) {
                if ($row->RKL_ISAKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->RKL_KODE . '" class="kelurahan">';
                echo '<td>' . $row->RKL_KODE . '</td>';
                echo '<td>' . $row->RKL_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '<td>' . $row->RKL_KODEPOS . '</td>';
                echo '<td>' . $row->RKL_KODE_BPS . '</td>';
				echo '<td>' . $row->RKL_KODE_KEMENDAGRI . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr>';
            echo '<td colspan=4 align="center">maaf data kosong</td>';
            echo '</tr>';
        }
    }

    public function get_propinsi_json($id) {
        $propinsi = $this->ref_wilayah_model->get_propinsiByPk($id);
        $data = array(
            'KODE' => $propinsi->RPR_KODE,
            'RKODE' => $propinsi->REF_NEGARA_RNE_KODE,
            'NAMA' => $propinsi->RPR_NAMA,
            'KODEBPS' => $propinsi->RPR_KODE_BPS,
            'KODEKEMENDAGRI' => $propinsi->RPR_KODE_KEMENDAGRI,
            'ISAKTIF' => $propinsi->RPR_ISAKTIF,
        );
        echo json_encode($data);
    }

    public function get_kotakab_json($id) {
        $propinsi = $this->ref_wilayah_model->get_kotakabByPk($id);
        $data = array(
            'KODE' => $propinsi->RKO_KODE,
            'RKODE' => $propinsi->REF_PROPINSI_RPR_KODE,
            'NAMA' => $propinsi->RKO_NAMA,
            'KODEBPS' => $propinsi->RKO_KODE_BPS,
            'KODEKEMENDAGRI' => $propinsi->RKO_KODE_KEMENDAGRI,
            'ISAKTIF' => $propinsi->RKO_ISAKTIF,
        );
        echo json_encode($data);
    }

    public function get_kecamatan_json($id) {
        $propinsi = $this->ref_wilayah_model->get_kecamatanByPk($id);
        $data = array(
            'KODE' => $propinsi->RKC_KODE,
            'RKODE' => $propinsi->REF_KOTAKAB_RKO_KODE,
            'NAMA' => $propinsi->RKC_NAMA,
            'KODEBPS' => $propinsi->RKC_KODE_BPS,
            'KODEKEMENDAGRI' => $propinsi->RKC_KODE_KEMENDAGRI,
            'ISAKTIF' => $propinsi->RKC_ISAKTIF,
        );
        echo json_encode($data);
    }

    public function get_kelurahan_json($id) {
        $propinsi = $this->ref_wilayah_model->get_kelurahanByPk($id);
        $data = array(
            'KODE' => $propinsi->RKL_KODE,
            'RKODE' => $propinsi->REF_KECAMATAN_RKC_KODE,
            'NAMA' => $propinsi->RKL_NAMA,
            'ISAKTIF' => $propinsi->RKL_ISAKTIF,
            'KODEPOS' => $propinsi->RKL_KODEPOS,
            'KODEBPS' => $propinsi->RKL_KODE_KEMENDAGRI,
			'KODEKEMENDAGRI' => $propinsi->RKL_KODE_KEMENDAGRI,
        );
        echo json_encode($data);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            if (!empty($_POST['aktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            // propinsi
            if ($_POST['tw'] == 'pr') {
                $data = array(
                    'RPR_KODE' => $_POST['kode'],
                    'RPR_NAMA' => $_POST['nama'],
                    'RPR_KODE_BPS' => $_POST['KodeBPS'],
                    'RPR_KODE_KEMENDAGRI' => $_POST['kodeKemendagri'],
                    'REF_NEGARA_RNE_KODE' => '62',
                    'RPR_ISAKTIF' => $status,
                    'RPR_USERUPDATE' => $this->session->userdata('userid'));

                $insert = $this->ref_wilayah_model->add_propinsi($data);

                if ($insert == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data propinsi berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('tambah propinsi', serialize($data), $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            }
            // kota
            else if ($_POST['tw'] == 'ko') {
                $issukses = '0';
                $data = array(
                    'RKO_KODE' => $_POST['kode'],
                    'RKO_NAMA' => $_POST['nama'],
                    'RKO_KODE_BPS' => $_POST['KodeBPS'],
                    'RKO_KODE_KEMENDAGRI' => $_POST['kodeKemendagri'],
                    'REF_PROPINSI_RPR_KODE' => $_POST['cw'],
                    'RKO_ISAKTIF' => $status,
                    'RKO_USERUPDATE' => $this->session->userdata('userid'));
                $insert = $this->ref_wilayah_model->add_kotakab($data);
                if ($insert == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data kota berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('tambah kota/kabupaten', serialize($data), $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            }
            // kecamatan
            else if ($_POST['tw'] == 'kc') {
                $issukses = '0';
                $data = array(
                    'RKC_KODE' => $_POST['kode'],
                    'RKC_NAMA' => $_POST['nama'],
                    'REF_KOTAKAB_RKO_KODE' => $_POST['cw'],
                    'RKC_KODE_BPS' => $_POST['KodeBPS'],
                    'RKC_KODE_KEMENDAGRI' => $_POST['kodeKemendagri'],
                    'RKC_ISAKTIF' => $status,
                    'RKC_USERUPDATE' => $this->session->userdata('userid'));
                $insert = $this->ref_wilayah_model->add_kecamatan($data);
                if ($insert == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data kecamatan berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('tambah kecamatan', serialize($data), $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            }
            // kelurahan
            else {
                $issukses = '0';
                $data = array(
                    'RKL_KODE' => $_POST['kode'],
                    'RKL_NAMA' => $_POST['nama'],
                    'REF_KECAMATAN_RKC_KODE' => $_POST['cw'],
					'RKL_KODEPOS' => $_POST['kodepos'],
                    'RKL_KODE_BPS' => $_POST['KodeBPS'],
                    'RKL_KODE_KEMENDAGRI' => $_POST['kodeKemendagri'],
                    'RKL_ISAKTIF' => $status,
                    'RKL_USERUPDATE' => $this->session->userdata('userid'));
                $insert = $this->ref_wilayah_model->add_kelurahan($data);
                if ($insert == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data kelurahan berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('tambah kelurahan', serialize($data), $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            }

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            if (!empty($_POST['aktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            // propinsi
            if ($_POST['tw'] == 'pr') {
                $data = array(
                    'RPR_KODE' => $_POST['cw'],
                    'RPR_NAMA' => $_POST['nama'],
                    'RPR_KODE_BPS' => $_POST['KodeBPS'],
                    'RPR_KODE_KEMENDAGRI' => $_POST['kodeKemendagri'],
                    'REF_NEGARA_RNE_KODE' => '62',
                    'RPR_ISAKTIF' => $status,
                    'RPR_USERUPDATE' => $this->session->userdata('userid'));
                $update = $this->ref_wilayah_model->update_propinsi($data,$_POST['cw']);
		
                if ($update == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data propinsi berhasil diubah');
                } else {
                    $error = getOraError($update);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('update propinsi', $_POST['nama'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            }
            // kota
            else if ($_POST['tw'] == 'ko') {
                $data = array(
                    'RKO_KODE' => $_POST['cw'],
                    'RKO_NAMA' => $_POST['nama'],
                    'RKO_KODE_BPS' => $_POST['KodeBPS'],
                    'RKO_KODE_KEMENDAGRI' => $_POST['kodeKemendagri'],
                    'REF_PROPINSI_RPR_KODE' => $_POST['rkey'],
                    'RKO_ISAKTIF' => $status,
                    'RKO_USERUPDATE' => $this->session->userdata('userid'));
                $update = $this->ref_wilayah_model->update_kotakab($data,$_POST['cw']);
                if ($update == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data kota berhasil diubah');
                } else {
                    $error = getOraError($update);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('update kota/kabupaten', $_POST['nama'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            }
            // kecamatan
            else if ($_POST['tw'] == 'kc') {
                $issukses = '0';
                $data = array(
                    'RKC_KODE' => $_POST['cw'],
                    'RKC_NAMA' => $_POST['nama'],
                    'REF_KOTAKAB_RKO_KODE' => $_POST['rkey'],
                    'RKC_KODE_BPS' => $_POST['KodeBPS'],
                    'RKC_KODE_KEMENDAGRI' => $_POST['kodeKemendagri'],
                    'RKC_ISAKTIF' => $status,
                    'RKC_USERUPDATE' => $this->session->userdata('userid'));
                $update = $this->ref_wilayah_model->update_kecamatan($data,$_POST['cw']);

                if ($update == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data kecamatan berhasil diubah');
                } else {
                    $error = getOraError($update);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('update kecamatan', $_POST['nama'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            }
            // kelurahan
            else {
                $issukses = '0';
                $data = array(
                    'RKL_KODE' => $_POST['cw'],
                    'RKL_NAMA' => $_POST['nama'],
                    'REF_KECAMATAN_RKC_KODE' => $_POST['rkey'],
					'RKL_KODEPOS' => $_POST['kodepos'],
                    'RKL_KODE_BPS' => $_POST['KodeBPS'],
                    'RKL_KODE_KEMENDAGRI' => $_POST['kodeKemendagri'],
                    'RKL_ISAKTIF' => $status,
                    'RKL_USERUPDATE' => $this->session->userdata('userid'));
                $update = $this->ref_wilayah_model->update_kelurahan($data,$_POST['cw']);

                if ($update == '1') {
                    $issukses = '1';
                    $this->session->set_flashdata('success', 'Data kelurahan berhasil diubah');
                } else {
                    $error = getOraError($update);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('update kelurahan', $_POST['nama'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
            }
        }
        redirect('referensi/ref_wilayah');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del($tipeWilayah, $kode) {
        $issukses = '0';
        if ($tipeWilayah == 'pr') {
            $del = $this->ref_wilayah_model->del_propinsi($kode);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data propinsi berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete propinsi', $kode, $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        } else if ($tipeWilayah == 'ko') {
            $del = $this->ref_wilayah_model->del_kotakab($kode);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data kota/kabupaten berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete kota/kabupaten', $kode, $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        } else if ($tipeWilayah == 'kc') {
            $del = $this->ref_wilayah_model->del_kecamatan($kode);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data kecamatan berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete kecamatan', $kode, $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        } else {
            $del = $this->ref_wilayah_model->del_kelurahan($kode);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data kelurahan berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete kelurahan', $kode, $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    public function search() {
        if (!(empty($_POST['wilayah']))) {
            $wilayah = $_POST['wilayah'];
            $key = strtolower($_POST['key']);

            if ($wilayah == 1) {
                $data = $this->ref_wilayah_model->search_propinsi($key);

                if ($data->num_rows() > 0) {
                    echo '<thead>';
                    echo '<th>Kode</th>';
                    echo '<th>Nama</th>';
                    echo '<th>Aktif?</th>';
                    echo '</thead>';
                    foreach ($data->result() as $row) {
                        if ($row->RPR_ISAKTIF == 0) {
                            $isaktif = '<span class="label label-important">Nonaktif</span>';
                        } else {
                            $isaktif = '<span class="label label-success">Aktif</span>';
                        }
                        echo '<tr id="' . $row->RPR_KODE . '" class="propinsi">';
                        echo '<td>' . $row->RPR_KODE . '</td>';
                        echo '<td>' . $row->RPR_NAMA . '</td>';
                        echo '<td>' . $isaktif . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr>';
                    echo '<td colspan=4 align="center">maaf tidak ada data yang cocok dengan kata kunci pencarian</td>';
                    echo '</tr>';
                }
            } else if ($wilayah == 2) {
                $data = $this->ref_wilayah_model->search_kotakab($key);

                if ($data->num_rows() > 0) {
                    echo '<thead>';
                    echo '<th>Kode</th>';
                    echo '<th>Nama</th>';
                    echo '<th>Aktif?</th>';
                    echo '</thead>';
                    foreach ($data->result() as $row) {
                        if ($row->RKO_ISAKTIF == 0) {
                            $isaktif = '<span class="label label-important">Nonaktif</span>';
                        } else {
                            $isaktif = '<span class="label label-success">Aktif</span>';
                        }
                        echo '<tr id="' . $row->RKO_KODE . '" class="kota">';
                        echo '<td>' . $row->RKO_KODE . '</td>';
                        echo '<td>' . $row->RKO_NAMA . '</td>';
                        echo '<td>' . $isaktif . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr>';
                    echo '<td colspan=4 align="center">maaf tidak ada data yang cocok dengan kata kunci pencarian</td>';
                    echo '</tr>';
                }
            } else if ($wilayah == 3) {
                $data = $this->ref_wilayah_model->search_kecamatan($key);

                if ($data->num_rows() > 0) {
                    echo '<thead>';
                    echo '<th>Kode</th>';
                    echo '<th>Nama</th>';
                    echo '<th>Aktif?</th>';
                    echo '</thead>';
                    foreach ($data->result() as $row) {
                        if ($row->RKC_ISAKTIF == 0) {
                            $isaktif = '<span class="label label-important">Nonaktif</span>';
                        } else {
                            $isaktif = '<span class="label label-success">Aktif</span>';
                        }
                        echo '<tr id="' . $row->RKC_KODE . '" class="kecamatan">';
                        echo '<td>' . $row->RKC_KODE . '</td>';
                        echo '<td>' . $row->RKC_NAMA . '</td>';
                        echo '<td>' . $isaktif . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr>';
                    echo '<td colspan=4 align="center">maaf tidak ada data yang cocok dengan kata kunci pencarian</td>';
                    echo '</tr>';
                }
            } else {
                $data = $this->ref_wilayah_model->search_kelurahan($key);

                if ($data->num_rows() > 0) {
                    echo '<thead>';
                    echo '<th>Kode</th>';
                    echo '<th>Nama</th>';
                    echo '<th>Aktif?</th>';
                    echo '</thead>';
                    foreach ($data->result() as $row) {
                        if ($row->RKL_ISAKTIF == 0) {
                            $isaktif = '<span class="label label-important">Nonaktif</span>';
                        } else {
                            $isaktif = '<span class="label label-success">Aktif</span>';
                        }
                        echo '<tr id="' . $row->RKL_KODE . '" class="kelurahan">';
                        echo '<td>' . $row->RKL_KODE . '</td>';
                        echo '<td>' . $row->RKL_NAMA . '</td>';
                        echo '<td>' . $isaktif . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr>';
                    echo '<td colspan=4 align="center">maaf tidak ada data yang cocok dengan kata kunci pencarian</td>';
                    echo '</tr>';
                }
            }
            $this->log_activity('search wilayah', $_POST['key'], $this->session->userdata('username'), 'referensi wilayah', 'referensi', $_SERVER['REMOTE_ADDR'], '1');
        } else {
            redirect('referensi/ref_wilayah');
        }
    }

    // end of update section
    /*     * ************************************************************************ */

    public function testx() {
//        $this->load->library('oracle');
//        $row = ora_call_procedure_cursor("PRCTESTING", array(":pname" => "oyexx", ":pcursor" => ""));
//        $this->load->model('referensi/ref_wilayah_model');
        $row = $this->ref_wilayah_model->get_propinsi();
        while ($entry = oci_fetch_array($row, OCI_RETURN_LOBS)) {
            print "<pre>xx";
            print_r($entry['RPR_NAMA']);
            print "</pre>";
        }
        //print_r($row);
    }

}

/*
 * file: ref_wilayah.php
 * location: application/controllers/referensi/
 */