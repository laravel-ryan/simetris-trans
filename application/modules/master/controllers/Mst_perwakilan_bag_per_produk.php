<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_perwakilan_bag_per_produk extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_perwakilan_bag_per_produk_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['status'] = $this->mst_perwakilan_bag_per_produk_model->get_mst_perwakilan_bag_per_produk();
		$data['forbagian'] = $this->mst_perwakilan_bag_per_produk_model->get_kode_formasi_tindakan();
		$data['produk'] = $this->mst_perwakilan_bag_per_produk_model->get_kode_produk();
		$data['pegawai'] = $this->mst_perwakilan_bag_per_produk_model->get_kode_pegawai();
		$data['bank'] = $this->mst_perwakilan_bag_per_produk_model->get_kode_bank();
        $this->render('master/mst_perwakilan_bag_per_produk', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_perwakilan_bag_per_produk_model->get_mst_perwakilan_bag_per_produk_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MPWBPP_KODE,
					'tglAwal' => $row->MPWBPP_TGL_AWAL,
					'tglAkhir' => $row->MPWBPP_TGL_AKHIR,
                    'ForBagian' => $row->REF_FORMASI_TIND_RFTIND_KODE,
					'Produk' => $row->MST_PRODUK_MPRO_KODE,
					'Pegawai' => $row->MST_PEGAWAI_MPG_KODE,
					'Bank' => $row->MST_BANK_MBA_KODE,
					'Norek' => $row->MPWBPP_NOREK,
					'isAktif' => $row->MPWBPP_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_perwakilan_bag_per_produk');
        }
    }

    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
            $data = array(
                'MPWBPP_KODE' => $_POST['kode'],
				'MPWBPP_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'MPWBPP_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'REF_FORMASI_TIND_RFTIND_KODE' => $_POST['ForBagian'],
				'MST_PRODUK_MPRO_KODE' => $_POST['Produk'],
				'MST_PEGAWAI_MPG_KODE' => $_POST['Pegawai'],
				'MST_BANK_MBA_KODE' => $_POST['Bank'],
				'MPWBPP_NOREK' => $_POST['Norek'],
                'MPWBPP_ISAKTIF' => $status,
				'MPWBPP_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_perwakilan_bag_per_produk_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Kedatangan Pasien berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Maping Kedatangan Pasien', serialize($data), $this->session->userdata('username'), 'Maping Kedatangan Pasien', 'maping', $_SERVER['REMOTE_ADDR'], '1');

            // end of insert section
            /*             * ************************************************************************ */


            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
			if (!empty($_POST['isAktif'])) {
				$status = 1;
			} else {
				$status = 0;
			}
            $data = array(
                'MPWBPP_KODE' => $_POST['kode'],
				'MPWBPP_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'MPWBPP_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'REF_FORMASI_TIND_RFTIND_KODE' => $_POST['ForBagian'],
				'MST_PRODUK_MPRO_KODE' => $_POST['Produk'],
				'MST_PEGAWAI_MPG_KODE' => $_POST['Pegawai'],
				'MST_BANK_MBA_KODE' => $_POST['Bank'],
				'MPWBPP_NOREK' => $_POST['Norek'],
                'MPWBPP_ISAKTIF' => $status,
				'MPWBPP_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_perwakilan_bag_per_produk_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Perwakilan Bagian berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Data Master Perwakilan Bagian', $_POST['kode'], $this->session->userdata('username'), 'Data Master Perwakilan Bagian', 'Master', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/mst_perwakilan_bag_per_produk');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_perwakilan_bag_per_produk_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Perwakilan Bagian berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Data Master Perwakilan Bagian', $_POST['id'], $this->session->userdata('username'), 'Data Master Perwakilan Bagian', 'Master', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $standar = $this->mst_perwakilan_bag_per_produk_model->get_mst_perwakilan_bag_per_produk_by_name($key);
			foreach ($standar->result() as $row) {
                    if ($row->MPWBPP_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
					echo '<tr id="' . $row->MPWBPP_KODE . '" class="value">';
                    echo '<td>' . $row->MPWBPP_KODE . '</td>';
                    echo '<td>' . $row->MPWBPP_TGL_AWAL . '</td>';
					echo '<td>' . $row->MPWBPP_TGL_AKHIR . '</td>';
					echo '<td>' . $row->RFTIND_NAMA . '</td>';
					echo '<td>' . $row->MPRO_NAMA . '</td>';
					echo '<td>' . $row->MPG_NAMA . '</td>';
					echo '<td>' . $row->MBA_NAMA . '</td>';
					echo '<td>' . $row->MPWBPP_NOREK . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/mst_perwakilan_bag_per_produk');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}