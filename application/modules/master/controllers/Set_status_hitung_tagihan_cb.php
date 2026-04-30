<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Set_status_hitung_tagihan_cb extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/set_status_hitung_tagihan_cb_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['status'] = $this->set_status_hitung_tagihan_cb_model->get_status_hitung_tagihan_cb();
		$data['carabayar'] = $this->set_status_hitung_tagihan_cb_model->get_kode_cara_bayar();
		$data['pelayanan'] = $this->set_status_hitung_tagihan_cb_model->get_kode_kategori_pelayanan();
        $this->render('master/set_status_hitung_tagihan_cb', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->set_status_hitung_tagihan_cb_model->get_status_hitung_tagihan_cb_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->STHTAGCB_ID,
                    'KatPelayanan' => $row->STHTAGCB_PLYNN_RKPL_KODE,
					'CaraBayar' => $row->STHTAGCB_PLYNN_RCB_KODE,
					'kelas' => $row->STHTAGCB_STAT_KELAS,
					'tglAwal' => $row->STHTAGCB_TGL_AWAL,
					'tglAkhir' => $row->STHTAGCB_TGL_AKHIR,
					'stsjamin' => $row->STHTAGCB_STAT_JAMINAN,
					'polajmn' => $row->STHTAGCB_POLA_JAMINAN,
					'isAktif' => $row->STHTAGCB_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/set_status_hitung_tagihan_cb');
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
                'STHTAGCB_ID' => $_POST['kode'],
				'STHTAGCB_PLYNN_RCB_KODE' => $_POST['CaraBayar'],
				'STHTAGCB_PLYNN_RKPL_KODE' => $_POST['KatPelayanan'],
				'STHTAGCB_STAT_KELAS' => $_POST['kelas'],
				'STHTAGCB_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'STHTAGCB_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'STHTAGCB_STAT_JAMINAN' => $_POST['stsjamin'],
				'STHTAGCB_POLA_JAMINAN' => $_POST['polajmn'],
                'STHTAGCB_ISAKTIF' => $status,
				'STHTAGCB_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->set_status_hitung_tagihan_cb_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data setting status hitung tagihan berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah setting status hitung tagihan', serialize($data), $this->session->userdata('username'), 'Setting Status Hitung Tagihan', 'maping', $_SERVER['REMOTE_ADDR'], '1');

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
                'STHTAGCB_ID' => $_POST['kode'],
				'STHTAGCB_PLYNN_RCB_KODE' => $_POST['CaraBayar'],
				'STHTAGCB_PLYNN_RKPL_KODE' => $_POST['KatPelayanan'],
				'STHTAGCB_STAT_KELAS' => $_POST['kelas'],
				'STHTAGCB_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'STHTAGCB_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'STHTAGCB_STAT_JAMINAN' => $_POST['stsjamin'],
				'STHTAGCB_POLA_JAMINAN' => $_POST['polajmn'],
                'STHTAGCB_ISAKTIF' => $status,
				'STHTAGCB_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->set_status_hitung_tagihan_cb_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data status hitung tagihan berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah status hitung tagihan', $_POST['kode'], $this->session->userdata('username'), 'Setting Status Hitung Tagihan', 'maping', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/set_status_hitung_tagihan_cb');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->set_status_hitung_tagihan_cb_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Setting Status Hitung Tagihan berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Setting Status Hitung Tagihan', $_POST['id'], $this->session->userdata('username'), 'Setting Status Hitung Tagihan', 'Maping', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $standar = $this->set_status_hitung_tagihan_cb_model->get_status_hitung_tagihan_cb_by_name($key);
			foreach ($standar->result() as $row) {
                    if ($row->STHTAGCB_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
					if($row->STHTAGCB_STAT_KELAS == '1'){
						$kelas = 'Naik Kelas';
					}
					elseif($row->STHTAGCB_STAT_KELAS == '2'){
						$kelas = 'Sesuai Hak';
					}
					elseif($row->STHTAGCB_STAT_KELAS == '3'){
						$kelas = 'Turun Kelas';
					}
					if($row->STHTAGCB_STAT_JAMINAN == '1'){
						$stsjamin = 'Diberikan Jaminan';
					}
					elseif($row->STHTAGCB_STAT_JAMINAN == '2'){
						$stsjamin = 'Tidak Diberikan';
					}
					if($row->STHTAGCB_POLA_JAMINAN == '1'){
						$polajmn = 'Dijamin Sesuai Kelas Rawat';
					}
					elseif($row->STHTAGCB_POLA_JAMINAN == '2'){
						$polajmn = 'Dijamin Sesuai Penjaminan';
					}
                    echo '<tr id="' . $row->STHTAGCB_ID . '" class="value">';
                    echo '<td>' . $row->STHTAGCB_ID . '</td>';
					echo '<td>' . $row->RCB_NAMA . '</td>';
					echo '<td>' . $row->RKPL_NAMA . '</td>';
                    echo '<td>' . $row->STHTAGCB_TGL_AWAL . '</td>';
					echo '<td>' . $row->STHTAGCB_TGL_AKHIR . '</td>';
					echo '<td>' . $kelas . '</td>';
					echo '<td>' . $stsjamin . '</td>';
					echo '<td>' . $polajmn . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/set_status_hitung_tagihan_cb');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}