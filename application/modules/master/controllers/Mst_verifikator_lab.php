<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_verifikator_lab extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/Mst_verifikator_lab_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
		$this->menu['active'] = 3;
        $data['verifikatorlab'] = $this->Mst_verifikator_lab_model->get_mst_verifikator_lab();
        $data['list_instalasi'] = $this->Mst_verifikator_lab_model->get_all_instalasi();
        $data['list_jenislab'] = $this->Mst_verifikator_lab_model->get_all_jenis_lab();
        $data['list_namapegawai'] = $this->Mst_verifikator_lab_model->get_all_nama_pegawai();
        $data['list_sub_lab'] = $this->Mst_verifikator_lab_model->get_all_sub_lab();
        //$data['last_lab_add'] = $this->Mst_verifikator_lab_model->get_last_add_lab();
        $this->render('master/mst_verifikator_lab', $data, $this->menu);
    }

    public function save() {
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            if (!empty($_POST['inputisaktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $temp_nama = $_POST['namapegawai'];
            $nama = $this->Mst_verifikator_lab_model->cari_nama_pegawai_by_id($temp_nama);
            $data = array(
                'MVLAB_KODE' => $this->Mst_verifikator_lab_model->get_last_kode(),
                'MST_UNIT_INS_MINS_KODE' => $_POST['instalasi'],
                'MVLAB_STATUS' => $_POST['status'],
                'REF_JNS_LABKLIN_RJLK_KODE' => $_POST['jenislab'],
                'MST_PEGAWAI_MPG_KODE' => $_POST['namapegawai'],
                'MVLAB_TANGGAL' => $_POST['tanggal'],
                'MVLAB_IS_AKTIF' => $status,
                'MVLAB_NAMA_PEGAWAI' => $nama,
                'MVLAB_USERUPDATE' => $this->session->userdata('userid')
            );
            $cari = $_POST['kode'];
            $hasilcari = $this->Mst_verifikator_lab_model->get_mst_verifikator_lab_by_id($cari);
            foreach ($hasilcari->result() as $row) {
                if ($row->MVLAB_KODE=="") {
                    $ada = 0;
                } else {
                    $ada = 1;
                }
            }
            if ($ada==1){
                $this->session->set_flashdata('success', 'Kode verifikator lab sudah ada. Data tidak ditambahkan');
            } else{
                $insert = $this->Mst_verifikator_lab_model->insert($data);
                if ($insert == '1') {
                   $issukses = '1';
                   $this->session->set_flashdata('success', 'Data verifikator lab berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
            }
            $this->log_activity('tambah verifikator lab', serialize($date), $this->session->userdata('username'), 'master verifikator lab', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            if (!empty($_POST['inputisaktif'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $temp_nama = $_POST['namapegawai'];
            $nama = $this->Mst_verifikator_lab_model->cari_nama_pegawai_by_id($temp_nama);
            $data = array(
                'MVLAB_KODE' => $_POST['kode'],
                'MST_UNIT_INS_MINS_KODE' => $_POST['instalasi'],
                'MVLAB_STATUS' => $_POST['status'],
                'REF_JNS_LABKLIN_RJLK_KODE' => $_POST['jenislab'],
                'MST_PEGAWAI_MPG_KODE' => $_POST['namapegawai'],
                'MVLAB_TANGGAL' => $_POST['tanggal'],
                'MVLAB_IS_AKTIF' => $status,
                'MVLAB_NAMA_PEGAWAI' => $nama,
                'MVLAB_USERUPDATE' => $this->session->userdata('userid')
            );
            $id = $_POST['kode'];
            $update = $this->Mst_verifikator_lab_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data verifikator lab berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah verifikator lab', $_POST['kode'], $this->session->userdata('username'), 'master verifikator lab', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_verifikator_lab');
    }
    public function save2() {
        if (!empty($_POST['aksilab']) && $_POST['aksilab'] == 'create2') {
            if (!empty($_POST['inputisaktiflab'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $temp_nama = $_POST['namapegawailab'];
            $nama = $this->Mst_verifikator_lab_model->cari_nama_pegawai_by_id($temp_nama);
            $data = array(
                'MVLAB_KODE' => $this->Mst_verifikator_lab_model->get_last_kode(),
                'MST_UNIT_INS_MINS_KODE' => $_POST['instalasilab'],
                'MVLAB_STATUS' => $_POST['statuslab'],
                'REF_JNS_LABKLIN_RJLK_KODE' => $_POST['jenislab'],
                'MST_PEGAWAI_MPG_KODE' => $_POST['namapegawailab'],
                'MVLAB_TANGGAL' => $_POST['tanggallab'],
                'MVLAB_IS_AKTIF' => $status,
                'MVLAB_NAMA_PEGAWAI' => $nama,
                'MVLAB_USERUPDATE' => $this->session->userdata('userid')
            );
            $cari = $_POST['kodelab'];
            $hasilcari = $this->Mst_verifikator_lab_model->get_mst_verifikator_lab_by_id($cari);
            foreach ($hasilcari->result() as $row) {
                if ($row->MVLAB_KODE=="") {
                    $ada = 0;
                } else {
                    $ada = 1;
                }
            }
            if ($ada==1){
                $this->session->set_flashdata('success', 'Kode verifikator lab sudah ada. Data tidak ditambahkan');
            } else{
                $insert = $this->Mst_verifikator_lab_model->insert($data);
                if ($insert == '1') {
                   $issukses = '1';
                   $this->session->set_flashdata('success', 'Data verifikator lab berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
            }
            $this->log_activity('tambah verifikator lab', serialize($date), $this->session->userdata('username'), 'master verifikator lab', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        } else if (isset($_POST['aksilab']) && $_POST['aksilab'] == 'update2') {
            if (!empty($_POST['inputisaktiflab'])) {
                $status = 1;
            } else {
                $status = 0;
            }
            $temp_nama = $_POST['namapegawailab'];
            $nama = $this->Mst_verifikator_lab_model->cari_nama_pegawai_by_id($temp_nama);
            $data = array(
                'MVLAB_KODE' => $_POST['kodelab'],
                'MST_UNIT_INS_MINS_KODE' => $_POST['instalasilab'],
                'MVLAB_STATUS' => $_POST['statuslab'],
                'REF_JNS_LABKLIN_RJLK_KODE' => $_POST['jenislab'],
                'MST_PEGAWAI_MPG_KODE' => $_POST['namapegawailab'],
                'MVLAB_TANGGAL' => $_POST['tanggallab'],
                'MVLAB_IS_AKTIF' => $status,
                'MVLAB_NAMA_PEGAWAI' => $nama,
                'MVLAB_USERUPDATE' => $this->session->userdata('userid')
            );
            $id = $_POST['kodelab'];
            $update = $this->Mst_verifikator_lab_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data verifikator lab berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah verifikator lab', $_POST['kodelab'], $this->session->userdata('username'), 'master verifikator lab', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_verifikator_lab');
    }
    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->Mst_verifikator_lab_model->delete($id);
            if ($delete == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data verifikator lab berhasil dihapus');
            } else {
                $error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus verifikator lab', $_POST['kode'], $this->session->userdata('username'), 'master verifikator lab', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }
    public function delete_dokter() {
        $kode = $_POST['kode'];
        $tahun = $_POST['tahun'];
        $bulan = $_POST['bulan'];
        $delete = $this->Mst_verifikator_lab_model->delete_dokter_bulan($kode,$tahun,$bulan);
        if ($delete == '1') {
            $this->session->set_flashdata('success', 'Data dokter verifikator lab berhasil dihapus');
        } else {
            $error = getOraError($delete);
            $this->session->set_flashdata('error', $error);
        }
    }
    function get_last_kode() {
        $last = $this->Mst_verifikator_lab_model->get_last_kode();
        echo json_encode(array('kode'=>$last));
    }
    function get_kode() {
        $tanggal=$_GET['idtr'];
        $nama=$_GET['idtd'];
        $kode = $this->Mst_verifikator_lab_model->cari_kode_by_nama_tanggal($tanggal,$nama);
        echo json_encode(array('kode'=>$kode));
    }
    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $verifikatorlab = $this->Mst_verifikator_lab_model->get_mst_verifikator_lab_by_id($id);
            foreach ($verifikatorlab->result() as $row) {
                $re_data = array(
                    'kode' => $row->MVLAB_KODE,
                    'instalasi' => $row->MST_UNIT_INS_MINS_KODE,
                    'status' => $row->MVLAB_STATUS,
                    'jenislab' => $row->REF_JNS_LABKLIN_RJLK_KODE,
                    'namapegawai' => $row->MST_PEGAWAI_MPG_KODE,
                    'tanggal' => $row->TGL,
                    'isAktif' => $row->MVLAB_IS_AKTIF
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_verifikator_lab');
        }
    }
    function get_verifikator_lab() {
        $kodenama = $_POST['kodenama'];
        $kodelab = $_POST['kodelab'];
        $tahun = $_POST['tahun'];
        $bulan = $_POST['bulan'];
        $verifikatorlab = $this->Mst_verifikator_lab_model->get_tanggal_by_kodename_kodelab($kodenama, $kodelab, $tahun, $bulan);
        $temp = [0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0];
        $aktif = [0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0];
        $verifikator = [0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0];
        foreach ($verifikatorlab->result_array() as $row) {
            $temp2 = $row['TANGGAL'];
            $temp[$temp2] = $row['KODE'];
            $aktif[$temp2] = $row['AKTIF'];
            $verifikator[$temp2] = $row['VERIFIKATOR'];
        }
        $j=1;
        $k=1;
        for ($i=1; $i<=30; $i+=10) {
            if ($j%3==1) {
                echo '<tr id="'.$kodelab.'" class="lab">';
                $k++;
            }
            if ($temp[$i]) {
                if ($aktif[$i]) {
                    if ($verifikator[$i] == 1) {
                        echo '<td id="'.$temp[$i].'" class="labisi aktif oren" style="background-color: orange;"><center><b>'.$i.'</b></center></td>';
                    } else if ($verifikator[$i] == 2) {
                        echo '<td id="'.$temp[$i].'" class="labisi aktif kuning" style="background-color: yellow;"><center><b>'.$i.'</b></center></td>';
                    } else {
                        echo '<td id="'.$temp[$i].'" class="labisi aktif ijo" style="background-color: green;"><center><b>'.$i.'</b></center></td>';
                    }
                } else {
                    echo '<td id="'.$temp[$i].'" class="labisi nonaktif" style="background-color: red;"><center><b>'.$i.'</b></center></td>';
                }
                
            } else {
                echo '<td id="'.$i.'" class="labkosong"><center>'.$i.'</center></td>';
            }
            if ($j%3==0) {
                echo '</tr>';
            }
            if(($i+10)>30&&($i+10)<40) {
                $i=$k-10;
            }
            $j++;
        }
        echo '<tr id="'.$kodelab.'" class="lab">';
        echo '<td id="" class=""><center></center></td>';
        echo '<td id="" class=""><center></center></td>';
        if ($temp[31]) {
            if ($aktif[31]) {
                if ($verifikator[31] == 1) {
                    echo '<td id="'.$temp[31].'" class="labisi aktif oren" style="background-color: orange;"><center><b>31</b></center></td>';
                } else if ($verifikator[31] == 2) {
                    echo '<td id="'.$temp[31].'" class="labisi aktif kuning" style="background-color: yellow;"><center><b>31</b></center></td>';
                } else {
                    echo '<td id="'.$temp[31].'" class="labisi aktif ijo" style="background-color: green;"><center><b>31</b></center></td>';
                }
            } else {
                echo '<td id="'.$temp[31].'" class="labisi nonaktif" style="background-color: red;"><center><b>31</b></center></td>';
            }
        } else {
            echo '<td id="31" class="labkosong"><center>31</center></td>';
        }
        echo '</tr>';
    }
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $verifikatorlab = $this->Mst_verifikator_lab_model->get_mst_verifikator_lab_by_name($key);
            foreach ($verifikatorlab->result() as $row) {
                if ($row->MVLAB_IS_AKTIF == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                if ($row->MVLAB_STATUS == 1) {
                    $status = 'Verifikator Aplikasi';
                } else if ($row->MVLAB_STATUS == 2) {
                    $status = 'Verifikator Cetak';
                } else {
                    $status = 'semua';
                }
                echo '<tr id="" class="value">';
                echo '<td id="'. $row->MVLAB_KODE .'" class="value">' . $row->MVLAB_KODE . '</td>';
                echo '<td id="'. $row->MVLAB_KODE .'" class="value">' . $row->MINS_NAMA . '</td>';
                echo '<td id="'. $row->MVLAB_KODE .'" class="value">' . $status . '</td>';
                echo '<td id="'. $row->MVLAB_KODE .'" class="value">' . $row->MPG_NAMA . '</td>';
                echo '<td id="'. $row->MVLAB_KODE .'" class="value">' . $isaktif . '</td>';
                echo '</tr>';
            }
        } else {
            redirect('master/mst_verifikator_lab');
        }
    }
    function sekarang() {
        $today = date("d-m-Y");
        echo json_encode(array('tanggal'=>$today));
    }
    function nama_dokter() {
        $kodeinstalasi = $_POST['kodeinstalasi'];
        $tahun = $_POST['tahun'];
        $bulan = $_POST['bulan'];
        $dokter = $this->Mst_verifikator_lab_model->get_nama_dokter($kodeinstalasi, $tahun, $bulan);
        foreach ($dokter->result_array() as $row) {
            echo '<tr id="'.$row['KODE'].'" class="daftar-dokter">';
            echo '<td id="'.$row['KODE'].'" class="daftar-dokter">'.$row['NAMA'].'</td>';
            echo '<td id="'.$row['KODE'].'" class="hapus-dokter"><i class="fa fa-trash-o fa-lg"></i></td>';
            echo '</tr>';
        }
    }
    function nama_dokter_awal() {
        $kodeinstalasi = $_POST['kodeinstalasi'];
        $kodedokter = $_POST['kodedokter'];
        $tahun = $_POST['tahun'];
        $bulan = $_POST['bulan'];
        $dokter = $this->Mst_verifikator_lab_model->get_nama_dokter($kodeinstalasi, $tahun, $bulan);
        foreach ($dokter->result_array() as $row) {
            echo '<tr id="'.$row['KODE'].'" class="daftar-dokter">';
            if ($kodedokter == $row['KODE']) {
                echo '<td id="'.$row['KODE'].'" class="daftar-dokter" style="background-color:#B5E5CF">'.$row['NAMA'].'</td>';
            } else {
                echo '<td id="'.$row['KODE'].'" class="daftar-dokter">'.$row['NAMA'].'</td>';
            }
            echo '<td id="'.$row['KODE'].'" class="hapus-dokter"><i class="fa fa-trash-o fa-lg"></i></td>';
            echo '</tr>';
        }
    }
    function last_lab_add() {
        $lastlab = $this->Mst_verifikator_lab_model->get_last_add_lab();
        foreach ($lastlab->result() as $row) {
                $re_data = array(
                    'kodedokter' => $row->KODEDOKTER,
                    'tahun' => $row->TAHUN,
                    'bulan' => $row->BULAN
                );
            }
        echo json_encode($re_data);
    }
}
