<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_perwakilan_dr_per_produk extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_perwakilan_dr_per_produk_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['status'] = $this->mst_perwakilan_dr_per_produk_model->get_mst_perwakilan_dr_per_produk();
		$data['produk'] = $this->mst_perwakilan_dr_per_produk_model->get_kode_produk();
		$data['pegawai'] = $this->mst_perwakilan_dr_per_produk_model->get_kode_pegawai();
		$data['pewakil'] = $this->mst_perwakilan_dr_per_produk_model->get_kode_pegawai_wakil();
		$data['bank'] = $this->mst_perwakilan_dr_per_produk_model->get_kode_bank();
        $this->render('master/mst_perwakilan_dr_per_produk', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_perwakilan_dr_per_produk_model->get_mst_perwakilan_dr_per_produk_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MPWDPP_KODE,
					'tglAwal' => $row->MPWDPP_TGL_AWAL,
					'tglAkhir' => $row->MPWDPP_TGL_AKHIR,
					'Produk' => $row->MST_PRODUK_MPRO_KODE,
					'Pegawai' => $row->MST_PEGAWAI_MPG_KODE,
					'isWakil' => $row->MPWDPP_STATUS_WAKIL,
					'Bank' => $row->MST_BANK_MBA_KODE,
					'Norek' => $row->MPWDPP_NOREK,
					'Wakil' => $row->MST_PEGAWAI_MPG_KD,
					'isAktif' => $row->MPWDPP_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_perwakilan_dr_per_produk');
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
			if (!empty($_POST['isWakil'])) {
				$wakil = 1;
			} else {
				$wakil = 0;
			}
            $data = array(
                'MPWDPP_KODE' => $_POST['kode'],
				'MPWDPP_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'MPWDPP_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'MST_PRODUK_MPRO_KODE' => $_POST['Produk'],
				'MST_PEGAWAI_MPG_KODE' => $_POST['Pegawai'],
				'MPWDPP_STATUS_WAKIL' => $wakil,
				'MST_BANK_MBA_KODE' => $_POST['Bank'],
				'MPWDPP_NOREK' => $_POST['Norek'],
				'MST_PEGAWAI_MPG_KD' => $_POST['Wakil'],
                'MPWDPP_ISAKTIF' => $status,
				'MPWDPP_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_perwakilan_dr_per_produk_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Perwakilan Dokter per Produk berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Master Perwakilan Dokter per Produk', serialize($data), $this->session->userdata('username'), 'Master Perwakilan Dokter per Produk', 'Master', $_SERVER['REMOTE_ADDR'], '1');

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
			if (!empty($_POST['isWakil'])) {
				$wakil = 1;
			} else {
				$wakil = 0;
			}
            $data = array(
                'MPWDPP_KODE' => $_POST['kode'],
				'MPWDPP_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'MPWDPP_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'MST_PRODUK_MPRO_KODE' => $_POST['Produk'],
				'MST_PEGAWAI_MPG_KODE' => $_POST['Pegawai'],
				'MPWDPP_STATUS_WAKIL' => $wakil,
				'MST_BANK_MBA_KODE' => $_POST['Bank'],
				'MPWDPP_NOREK' => $_POST['Norek'],
				'MST_PEGAWAI_MPG_KD' => $_POST['Wakil'],
                'MPWDPP_ISAKTIF' => $status,
				'MPWDPP_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_perwakilan_dr_per_produk_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Perwakilan Dokter per Produk berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Master Perwakilan Dokter per Produk', $_POST['kode'], $this->session->userdata('username'), 'Master Perwakilan Dokter per Produk', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/mst_perwakilan_dr_per_produk');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_perwakilan_dr_per_produk_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Perwakilan Dokter per Produk berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Master Perwakilan Dokter per Produk', $_POST['id'], $this->session->userdata('username'), 'Master Perwakilan Dokter per Produk', 'master', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $standar = $this->mst_perwakilan_dr_per_produk_model->get_mst_perwakilan_dr_per_produk_by_name($key);
			foreach ($standar->result() as $row) {
                    if ($row->MPWDPP_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }if ($row->MPWDPP_STATUS_WAKIL == 1) {
                        $iswakil = '<span class="label label-success">Diwakilkan</span>';
                    } else {
                        $iswakil = '<span class="label label-important">Tidak Diwakilkan</span>';
                    }
					echo '<tr id="' . $row->MPWDPP_KODE . '" class="value">';
                    echo '<td>' . $row->MPWDPP_KODE . '</td>';
					echo '<td>' . $row->MPWDPP_TGL_AWAL . '</td>';
					echo '<td>' . $row->MPWDPP_TGL_AKHIR . '</td>';
                    echo '<td>' . $row->MPRO_NAMA . '</td>';
					echo '<td>' . $row->DOKTER . '</td>';
					echo '<td>' . $iswakil . '</td>';
					echo '<td>' . $row->MBA_NAMA . '</td>';
					echo '<td>' . $row->MPWDPP_NOREK . '</td>';
					echo '<td>' . $row->WAKIL . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/mst_perwakilan_dr_per_produk');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}