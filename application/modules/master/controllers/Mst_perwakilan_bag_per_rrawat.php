<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_perwakilan_bag_per_rrawat extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_perwakilan_bag_per_rrawat_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['status'] = $this->mst_perwakilan_bag_per_rrawat_model->get_mst_perwakilan_bag_per_rrawat();
		$data['forbagian'] = $this->mst_perwakilan_bag_per_rrawat_model->get_kode_formasi_tindakan();
		$data['rrawat'] = $this->mst_perwakilan_bag_per_rrawat_model->get_kode_rrawat();
		$data['pegawai'] = $this->mst_perwakilan_bag_per_rrawat_model->get_kode_pegawai();
		$data['bank'] = $this->mst_perwakilan_bag_per_rrawat_model->get_kode_bank();
        $this->render('master/mst_perwakilan_bag_per_rrawat', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_perwakilan_bag_per_rrawat_model->get_mst_perwakilan_bag_per_rrawat_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->MPWBPR_KODE,
					'tglAwal' => $row->MPWBPR_TGL_AWAL,
					'tglAkhir' => $row->MPWBPR_TGL_AKHIR,
                    'ForBagian' => $row->REF_FORMASI_TIN_RFTIND_KODE,
					'RRawat' => $row->MST_RUANG_MSR_KODE,
					'Pegawai' => $row->MST_PEGAWAI_MPG_KODE,
					'Bank' => $row->MST_BANK_MBA_KODE,
					'Norek' => $row->MPWBPR_NOREK,
					'isAktif' => $row->MPWBPR_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_perwakilan_bag_per_rrawat');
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
                'MPWBPR_KODE' => $_POST['kode'],
				'MPWBPR_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'MPWBPR_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'REF_FORMASI_TIN_RFTIND_KODE' => $_POST['ForBagian'],
				'MST_RUANG_MSR_KODE' => $_POST['RRawat'],
				'MST_PEGAWAI_MPG_KODE' => $_POST['Pegawai'],
				'MST_BANK_MBA_KODE' => $_POST['Bank'],
				'MPWBPR_NOREK' => $_POST['Norek'],
                'MPWBPR_ISAKTIF' => $status,
				'MPWBPR_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->mst_perwakilan_bag_per_rrawat_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Perwakilan Bagian Ruang Rawat berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah Master Perwakilan Bagian Ruang Rawat', serialize($data), $this->session->userdata('username'), 'Master Perwakilan Bagian Ruang Rawat', 'Master', $_SERVER['REMOTE_ADDR'], '1');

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
                'MPWBPR_KODE' => $_POST['kode'],
				'MPWBPR_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'MPWBPR_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'REF_FORMASI_TIN_RFTIND_KODE' => $_POST['ForBagian'],
				'MST_RUANG_MSR_KODE' => $_POST['RRawat'],
				'MST_PEGAWAI_MPG_KODE' => $_POST['Pegawai'],
				'MST_BANK_MBA_KODE' => $_POST['Bank'],
				'MPWBPR_NOREK' => $_POST['Norek'],
                'MPWBPR_ISAKTIF' => $status,
				'MPWBPR_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->mst_perwakilan_bag_per_rrawat_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Perwakilan Bagian Ruang Rawat diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah Master Perwakilan Bagian Ruang Rawat', $_POST['kode'], $this->session->userdata('username'), 'Data Master Perwakilan Bagian Ruang Rawat', 'Master', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/mst_perwakilan_bag_per_rrawat');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_perwakilan_bag_per_rrawat_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Master Perwakilan Bagian Ruang Rawat berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Master Perwakilan Bagian Ruang Rawat', $_POST['id'], $this->session->userdata('username'), 'Master Perwakilan Bagian Ruang Rawat', 'Master', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $standar = $this->mst_perwakilan_bag_per_rrawat_model->get_mst_perwakilan_bag_per_rrawat_by_name($key);
			foreach ($standar->result() as $row) {
                    if ($row->MPWBPR_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
					echo '<tr id="' . $row->MPWBPR_KODE . '" class="value">';
                    echo '<td>' . $row->MPWBPR_KODE . '</td>';
                    echo '<td>' . $row->MPWBPR_TGL_AWAL . '</td>';
					echo '<td>' . $row->MPWBPR_TGL_AKHIR . '</td>';
					echo '<td>' . $row->RFTIND_NAMA . '</td>';
					echo '<td>' . $row->MSR_NAMA . '</td>';
					echo '<td>' . $row->MPG_NAMA . '</td>';
					echo '<td>' . $row->MBA_NAMA . '</td>';
					echo '<td>' . $row->MPWBPR_NOREK . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/mst_perwakilan_bag_per_rrawat');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}