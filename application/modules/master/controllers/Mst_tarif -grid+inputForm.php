<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_tarif extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_tarif_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
		$this->menu['active'] = 3;
        $data['tarif'] = $this->mst_tarif_model->get_tarif();
        $this->render('master/mst_tarif', $data, $this->menu);
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $data = array(
                'kode' => $_POST['kode'],
                'produk' => $_POST['produk'],
                'kelas' => $_POST['kelas'],
                'tarif' => formatUangKeDB($_POST['tarif']),
                'tgglMulai' => dateInternational($_POST['tgglMulai']),
                'tgglAkhir' => dateInternational($_POST['tgglAkhir']),
                'jsRS' => formatUangKeDB($_POST['jsRS']),
                'jsBHP' => formatUangKeDB($_POST['jsBHP']),
                'jsAlat' => formatUangKeDB($_POST['jsAlat']),
                'jsOperator' => formatUangKeDB($_POST['jsOperator']),
                'jsAnesthesi' => formatUangKeDB($_POST['jsAnesthesi']),
                'jsParamedik' => formatUangKeDB($_POST['jsParamedik']),
				'userUpdate' => $this->session->userdata('userid')
            );

            $insert = $this->mst_tarif_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data tarif berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah tarif', $_POST['kode'], $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $data = array(
                'kode' => $_POST['kode'],
                'produk' => $_POST['produk'],
                'kelas' => $_POST['kelas'],
                'tarif' => formatUangKeDB($_POST['tarif']),
                'tgglMulai' => dateInternational($_POST['tgglMulai']),
                'tgglAkhir' => dateInternational($_POST['tgglAkhir']),
                'jsRS' => formatUangKeDB($_POST['jsRS']),
                'jsBHP' => formatUangKeDB($_POST['jsBHP']),
                'jsAlat' => formatUangKeDB($_POST['jsAlat']),
                'jsOperator' => formatUangKeDB($_POST['jsOperator']),
                'jsAnesthesi' => formatUangKeDB($_POST['jsAnesthesi']),
                'jsParamedik' => formatUangKeDB($_POST['jsParamedik']),
				'userUpdate' => $this->session->userdata('userid')
            );

            $update = $this->mst_tarif_model->update($data);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data tarif berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah tarif', $_POST['kode'], $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
        redirect('master/mst_tarif');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_tarif_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data tarif berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus tarif', $_POST['kode'], $this->session->userdata('username'), 'master tarif', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_tarif_model->get_tarif_by_id($id);
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
                $re_data = array(
					'kode' => $row['MT_KODE'],
					'produk' => $row['MST_PRODUK_MPRO_KODE'],
					'kelas' => $row['REF_KELAS_RLKS_KODE'],
					'tarif' => number_format($row['MT_TARIF'], 2, ',', '.'),
					'tgglMulai' => dateIndonesia(substr($row['MT_TGL_AWAL'],0,9)),
					'tgglAkhir' => dateIndonesia(substr($row['MT_TGL_AKHIR'],0,9)),
					'jsRS' => number_format($row['MT_JSRS'], 2, ',', '.'),
					'jsBHP' => number_format($row['MT_JSBHP'], 2, ',', '.'),
					'jsAlat' => number_format($row['MT_JSALAT'], 2, ',', '.'),
					'jsOperator' => number_format($row['MT_JPOPERATOR'], 2, ',', '.'),
					'jsAnesthesi' => number_format($row['MT_JPANESTHESI'], 2, ',', '.'),
					'jsParamedik' => number_format($row['MT_JPPARAMEDIK'], 2, ',', '.')
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_tarif');
        }
    }

    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->mst_tarif_model->get_tarif_by_id($key);
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
				$tglAwal = dateIndonesia(substr($row['MT_TGL_AWAL'],0,9));
				$tglAkhir = dateIndonesia(substr($row['MT_TGL_AKHIR'],0,9));
                echo '<tr id="' . $row['MT_KODE'] . '" class="value">';
				echo '<td>' . $row['MT_KODE'] . '</td>';
				echo '<td>' . $row['MPRO_NAMA'] . '</td>';
				echo '<td>' . $row['RKLS_NAMA'] . '</td>';
				echo '<td style="text-align:right">' . number_format($row['MT_TARIF'], 2, ',', '.') . '</td>';
				echo '<td>' . $tglAwal . '</td>';
				echo '<td>' . $tglAkhir . '</td>';
				echo '<td style="text-align:right">' . number_format($row['MT_JSRS'], 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row['MT_JSBHP'], 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row['MT_JSALAT'], 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row['MT_JPOPERATOR'], 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row['MT_JPANESTHESI'], 2, ',', '.') . '</td>';
				echo '<td style="text-align:right">' . number_format($row['MT_JPPARAMEDIK'], 2, ',', '.') . '</td>';
                echo '</tr>';
            }
        } else {
            redirect('master/mst_tarif');
        }
    }
//
    // end of search section
    /*     * ************************************************************************ */

}
