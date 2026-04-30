<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Set_status_hitung_tagihan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/set_status_hitung_tagihan_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

	public function index() {
        $this->menu['active'] = 3;
        $data['status'] = $this->set_status_hitung_tagihan_model->get_status_hitung_tagihan();
		$data['pelayanan'] = $this->set_status_hitung_tagihan_model->get_kode_kategori_pelayanan();
        $this->render('master/set_status_hitung_tagihan', $data, $this->menu);
	}

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->set_status_hitung_tagihan_model->get_status_hitung_tagihan_by_id($id);
			foreach ($data->result() as $row) {
                $re_data = array(
                    'kode' => $row->STHTAG_ID,
                    'KatPelayanan' => $row->RF_KAT_PLYNN_RKPL_KODE,
					'kelas' => $row->STHTAG_STAT_KELAS,
					'tglAwal' => $row->STHTAG_TGL_AWAL,
					'tglAkhir' => $row->STHTAG_TGL_AKHIR,
					'stsjamin' => $row->STHTAG_STAT_JAMINAN,
					'polajmn' => $row->STHTAG_POLA_JAMINAN,
					'subsidi' => $row->STHTAG_STAT_SUBSIDI,
					'subfas' => $row->STHTAG_STAT_SUBFAS,
					'costharing' => $row->STHTAG_STAT_CS,
					'seljam' => $row->STHTAG_STAT_SELISIH,
					'isAktif' => $row->STHTAG_ISAKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/set_status_hitung_tagihan');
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
                'STHTAG_ID' => $_POST['kode'],
				'RF_KAT_PLYNN_RKPL_KODE' => $_POST['KatPelayanan'],
				'STHTAG_STAT_KELAS' => $_POST['kelas'],
				'STHTAG_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'STHTAG_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'STHTAG_STAT_JAMINAN' => $_POST['stsjamin'],
				'STHTAG_POLA_JAMINAN' => $_POST['polajmn'],
				'STHTAG_STAT_SUBSIDI' => $_POST['subsidi'],
				'STHTAG_STAT_SUBFAS' => $_POST['subfas'],
				'STHTAG_STAT_CS' => $_POST['costharing'],
				'STHTAG_STAT_SELISIH' => $_POST['seljam'],
                'STHTAG_ISAKTIF' => $status,
				'STHTAG_USERUPDATE' => $this->session->userdata('userid')
            );
			
            $insert = $this->set_status_hitung_tagihan_model->insert($data);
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
                'STHTAG_ID' => $_POST['kode'],
				'RF_KAT_PLYNN_RKPL_KODE' => $_POST['KatPelayanan'],
				'STHTAG_STAT_KELAS' => $_POST['kelas'],
				'STHTAG_TGL_AWAL' => dateInternational($_POST['tglAwal']),
				'STHTAG_TGL_AKHIR' => dateInternational($_POST['tglAkhir']),
				'STHTAG_STAT_JAMINAN' => $_POST['stsjamin'],
				'STHTAG_POLA_JAMINAN' => $_POST['polajmn'],
				'STHTAG_STAT_SUBSIDI' => $_POST['subsidi'],
				'STHTAG_STAT_SUBFAS' => $_POST['subfas'],
				'STHTAG_STAT_CS' => $_POST['costharing'],
				'STHTAG_STAT_SELISIH' => $_POST['seljam'],
                'STHTAG_ISAKTIF' => $status,
				'STHTAG_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['kode'];

            $update = $this->set_status_hitung_tagihan_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Kedatangan Pasien berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah maping Kedatangan Pasien', $_POST['kode'], $this->session->userdata('username'), 'Maping Kedatangan Pasien', 'maping', $_SERVER['REMOTE_ADDR'], '1');
        }
        redirect('master/set_status_hitung_tagihan');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->set_status_hitung_tagihan_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data Maping Kedatangan Pasien berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus Kedatangan Pasien', $_POST['id'], $this->session->userdata('username'), 'Maping Kedatangan Pasien', 'Maping', $_SERVER['REMOTE_ADDR'], '1');
        }
    }

    // end of delete section
    /*     * ************************************************************************ */


    // search section
    /*     * ************************************************************************ */
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $standar = $this->set_status_hitung_tagihan_model->get_status_hitung_tagihan_by_name($key);
			foreach ($standar->result() as $row) {
                    if ($row->STHTAG_ISAKTIF == 0) {
                        $isaktif = '<span class="label label-important">Nonaktif</span>';
                    } else {
                        $isaktif = '<span class="label label-success">Aktif</span>';
                    }
					if($row->STHTAG_STAT_KELAS == '1'){
						$kelas = 'Naik Kelas';
					}
					elseif($row->STHTAG_STAT_KELAS == '2'){
						$kelas = 'Sesuai Hak';
					}
					elseif($row->STHTAG_STAT_KELAS == '3'){
						$kelas = 'Turun Kelas';
					}
					if($row->STHTAG_STAT_JAMINAN == '1'){
						$stsjamin = 'Diberikan Jaminan';
					}
					elseif($row->STHTAG_STAT_JAMINAN == '2'){
						$stsjamin = 'Tidak Diberikan Jaminan';
					}
					if($row->STHTAG_POLA_JAMINAN == '1'){
						$polajmn = 'Dijamin Sesuai Kelas Rawat';
					}
					elseif($row->STHTAG_POLA_JAMINAN == '2'){
						$polajmn = 'Dijamin Sesuai Penjaminan';
					}
					if($row->STHTAG_STAT_SUBSIDI == '1'){
						$subsidi = 'Diberikan Subsidi';
					}
					elseif($row->STHTAG_STAT_SUBSIDI == '2'){
						$subsidi = 'Tidak Diberikan Subsidi';
					}
					if($row->STHTAG_STAT_SUBFAS == '1'){
						$subfas = 'Dikenakan SubFas';
					}
					elseif($row->STHTAG_STAT_SUBFAS == '2'){
						$subfas = 'Tidak Dikenakan SubFas';
					}
					if($row->STHTAG_STAT_CS == '1'){
						$costharing = 'Dikenakan Cost Sharing';
					}
					elseif($row->STHTAG_STAT_CS == '2'){
						$costharing = 'Tidak Dikenakan';
					}
					if($row->STHTAG_STAT_SELISIH == '1'){
						$seljam = 'Selisih Dihitung';
					}
					elseif($row->STHTAG_STAT_SELISIH == '2'){
						$seljam = 'Selisih Tidak Dihitung';
					}
                    echo '<tr id="' . $row->STHTAG_ID . '" class="value">';
                    echo '<td>' . $row->STHTAG_ID . '</td>';
					echo '<td>' . $row->RKPL_NAMA . '</td>';
                    echo '<td>' . $row->STHTAG_TGL_AWAL . '</td>';
					echo '<td>' . $row->STHTAG_TGL_AKHIR . '</td>';
					echo '<td>' . $kelas . '</td>';
					echo '<td>' . $stsjamin . '</td>';
					echo '<td>' . $polajmn . '</td>';
					echo '<td>' . $subsidi . '</td>';
					echo '<td>' . $subfas . '</td>';
					echo '<td>' . $costharing . '</td>';
					echo '<td>' . $seljam . '</td>';
                    echo '<td>' . $isaktif . '</td>';
                    echo '</tr>';
            }
        } else {
            redirect('master/set_status_hitung_tagihan');
        }
    }
    // end of search section
    /*     * ************************************************************************ */

}