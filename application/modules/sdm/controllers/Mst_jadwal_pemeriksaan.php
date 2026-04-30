<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_jadwal_pemeriksaan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'MASTER JADWAL PEMERIKSAAN K3';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->load->model(array('sdm/mst_jadwal_pemeriksaan_model'));
        $this->load->helper(array('akuntansi_helper', 'keuangan_helper', 'logbook_helper', 'sdm_helper'));
        $this->user = $this->session->userdata('userid');
    }

    public function index() {
        $data['title'] = $this->menu['title'];
        $data['user_id'] = $this->user;
        //$data['nav_tahun'] = $this->input_ikt_rs_model->getNavTahun();
        $this->render('sdm/view_master_jadwal_pemeriksaan.php', $data, $this->menu, false);
    }

    //---------------------------------------master---------------------------------------

    public function loadMstPemeriksaan() {
        $id = $this->input->post('idMaster');
        $data = $this->mst_jadwal_pemeriksaan_model->loadMstPemeriksaan($id);
        if ($data) {
            $item = array();
            foreach ($data as $key => $row) {
                $namaJenisPemeriksaan = 'Rutin';
                if ($row['MJPK_JENIS_PEMERIKSAAN'] == '2') {
                    $namaJenisPemeriksaan = 'Insidental';
                }
                $item[] = array(
                    'idMaster' => $row['MJPK_ID'],
                    'namaPemeriksaan' => $row['MJPK_NAMA_PEMERIKSAAN'],
                    'keterangan' => $row['MJPK_KETERANGAN_PEMERIKSAAN'],
                    'jenisPemeriksaan' => $row['MJPK_JENIS_PEMERIKSAAN'],
                    'jenisPemeriksaanNama' => $namaJenisPemeriksaan,
                    'isAktif' => $row['MJPK_ISAKTIF'],
                );
            }
        }
        $response = array("status" => 1, "data" => $item);
        echo json_encode($response);
        exit();
    }

    public function hapusSetMstIkt() {
        $id_set_ikt_rs = $this->input->post('id_set_ikt_rs');
        $hapus = $this->mst_jadwal_pemeriksaan_model->hapusSetMstIkt($id_set_ikt_rs);
        $return = array(
            'status' => FALSE,
            'msg' => '<span class="text-danger">GAGAL HAPUS !!!</span> anda dapat mengulangi proses hapus jika menginginkan',
            'data' => array()
        );
        if ($hapus) {
            $data_set_mst = $this->loadSetMstIkt('array');
            $return = array(
                'status' => TRUE,
                'msg' => 'BERHASIL HAPUS',
                'data' => $data_set_mst['data'],
            );
        }
        echo json_encode($return);
    }

    public function simpanMstPemeriksaan() {
        $post['namaPemeriksaan'] = $this->input->post('namaPemeriksaan');
        $post['jenisPemeriksaan'] = $this->input->post('jenisPemeriksaan');
        $post['keterangan'] = $this->input->post('keterangan');
        $post['idMaster'] = $this->input->post('idMaster');
        $post['selectCariSatuanKerja'] = $this->input->post('selectCariSatuanKerja');
        $post['user'] = $this->user;
        $proses_simpan = $this->mst_jadwal_pemeriksaan_model->simpanMstPemeriksaan($post);
        if ($proses_simpan) {
            $res = array(
                'msg' => 'Berhasil Menyimpan Data',
                'status' => true,
                'data' => $this->loadMstPemeriksaan(),
            );
        } else {
            $res = array(
                'msg' => 'Gagal Simpan!',
                'status' => FALSE,
                'data' => $this->loadMstPemeriksaan(),
            );
        }
        echo json_encode($res);
    }

    //---------------------------------------transaksi---------------------------------------

    public function simpanTransPemeriksaan() {
        $post['namaPemeriksaanTransaksi'] = $this->input->post('namaPemeriksaanTransaksi');
        $post['pegawaiPenanggungJawab'] = $this->input->post('pegawaiPenanggungJawab');
        $post['tanggal_mulai'] = $this->input->post('tanggal_mulai');
        $post['tanggal_selesai'] = $this->input->post('tanggal_selesai');
        $post['jenis_sasaran'] = $this->input->post('jenis_sasaran');
        $post['catatan'] = $this->input->post('catatan');
        $post['ref_status_pegawai'] = $this->input->post('ref_status_pegawai');
        $post['user'] = $this->user;
        
        $post['status_pegawai'] = '';
        if ($post['ref_status_pegawai']) {
            foreach ($post['ref_status_pegawai'] as $key => $value) {
                if ($post['status_pegawai'] == '') {
                    $post['status_pegawai'] .= $value;
                } else {
                    $post['status_pegawai'] .= '|' . $value;
                }
            }
        }

        $proses_simpan = $this->mst_jadwal_pemeriksaan_model->simpanTransPemeriksaan($post);
        if ($proses_simpan) {
            $res = array(
                'msg' => 'Berhasil Menyimpan Data',
                'status' => true,
                'data' => $this->loadTransPemeriksaan(),
            );
        } else {
            $res = array(
                'msg' => 'Gagal Simpan!',
                'status' => FALSE,
                'data' => $this->loadTransPemeriksaan(),
            );
        }
        echo json_encode($res);
    }

    public function loadTransPemeriksaan() {
        $id = $this->input->post('idTransaksi');
        $data = $this->mst_jadwal_pemeriksaan_model->loadTransPemeriksaan($id);
        if ($data) {
            $item = array();
            foreach ($data as $key => $row) {
                 $item[] = array(
                    'nama_pemeriksaan' => $row['NAMA_PEMERIKSAAN'],
                    'keterangan' => $row['KETERANGAN'],
                    'jenis_pemeriksaan' => $row['JENIS_PEMERIKSAAN'],
                    'tanggal_mulai' => $row['TANGGAL_MULAI'],
                    'tanggal_selesai' => $row['TANGGAL_SELESAI'],
                    'sasaran' => $row['SASARAN'],
                    'catatan' => $row['CATATAN'],
                    'status_pegawai' => $row['STATUS_PEGAWAI'],
                    'nama_unit' => $row['NAMA_UNIT'],
                    'nama_pegawai' => $row['NAMA_PEGAWAI'],
                    'pegawai_pj' => $row['PEGAWAI_PJ'],
                    'id_pemeriksaan' => $row['ID_PEMERIKSAAN'],
                    'kode_pemeriksaan' => $row['KODE_PEMERIKSAAN'],
                    'sasaran_kode' => $row['SASARAN_KODE'],
                    'status_pegawai' => $row['STATUS_PEGAWAI'],
                    );
            }
        }
        $response = array("status" => 1, "data" => $item);
        echo json_encode($response);
        exit();
    }


    public function getFileType($namaFile) {
        $fileType = strtolower(substr(strrchr($namaFile, "."), 1));

        return $fileType;
    }

    public function getMediaType($namaFile) {
        $fileType = $this->getFileType($namaFile);
        if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg' || $fileType == 'GIF' || $fileType == 'PNG' || $fileType == 'JPG' || $fileType == 'JPEG') {
            $mediaType = "image/$fileType";
        } else {
            $mediaType = "application/$fileType";
        }

        return $mediaType;
    }

    function getNamaPemeriksaan() {
        $post = $this->input->post();
        // if (isset($post['idUnit']) || isset($post['statusPegawai'])) {
        $data = $this->mst_jadwal_pemeriksaan_model->loadMstPemeriksaan($post);
        $optionPegawai = array(
            'dataPemeriksaan' => $this->getArrOptionPemeriksaan($data)
        );
        echo json_encode($optionPegawai);
        // }
    }

    private function getArrOptionPemeriksaan($data) {
        $optionPegawai = array();
        if (count($data) > 0) {
            foreach ($data as $key => $row) {
                $namaPemeriksaan = '';
                if (!empty($row['MJPK_NAMA_PEMERIKSAAN'])) {
                    $namaPemeriksaan = $row['MJPK_NAMA_PEMERIKSAAN'];
                }
                $keteranganStatusAktif = '(AKTIF)';
                if ($row['MJPK_ISAKTIF'] == '0') {
                    $keteranganStatusAktif = " (Non Aktif)";
                }

                $namaTransaksi = $row['MJPK_NAMA_PEMERIKSAAN'] . ' - ' . $keteranganStatusAktif;
                $optionPegawai[] = array(
                    'transaksiKode' => trim($row['MJPK_ID']),
                    'transaksiText' => $namaTransaksi,
                );
            }
        }
        return $optionPegawai;
    }

}
