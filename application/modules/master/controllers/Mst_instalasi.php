<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_instalasi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('master_helper');
        $model = array('menu_model', 'master/mst_instalasi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->load->library('upload');
    }

    public function index() {
        $this->menu['active'] = 5;
        $data['unit_instalasi'] = $this->mst_instalasi_model->get_unit_instalasi();
        $this->log_activity('view master instalasi', '', $this->session->userdata('username'), 'master instalasi', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/mst_instalasi', $data, $this->menu);
    }

   
    public function save() {
        // insert section
        /*         * ************************************************************************ */
        // create
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $strCaraBayar = '';
            if (!empty($_POST['caraBayarRCBKode'])) {
                $strCaraBayar = implode('|', $_POST['caraBayarRCBKode']);
            }

            //images upload
            $new_name=''; 
            $strNameUP='';
            //config upload foto
            $urlup='assets/img/poliklinik';

            if($_POST['nama']!=null ||$_POST['nama']!='' ){
                $strNameUP = str_replace(" ", "_", $_POST['nama']);
                $strNameUP = strtolower($strNameUP);
            } elseif ($_POST['labelInstalasi']!=null ||$_POST['labelInstalasi']!=''){
                $strNameUP = str_replace(" ", "_", $_POST['labelInstalasi']);
                $strNameUP = strtolower($strNameUP);
            } else{
                $strNameUP = str_replace(" ", "_", $_POST['kode']);
                $strNameUP = strtolower($strNameUP);
            }

            $config = array(
                'upload_path' => "./".$urlup,
                'allowed_types' => "gif|jpg|png|jpeg|JPEG|JPG|PNG|GIF",
                'overwrite' => TRUE,
                'max_size' => "99999999999",
                'max_height' => "800",
                'max_width' => "1500",
                'file_name' => $strNameUP
                );
            // $this->upload->initialize($config);
             /*  Load the upload library  */   
            $this->load->library('upload', $config); 
            $this->upload->initialize($config);
            // $this->upload->do_upload('minsGambar');
            if (!$this->upload->do_upload('minsGambar')){
                var_dump("error");
                var_dump($this->upload->display_errors('', ''));
                
            }else{
                $upload_data = $this->upload->data();
				$file_name = $upload_data['file_name'];
                $file_ext = $upload_data['file_ext'];
                $new_name=$urlup.'/'.$strNameUP.''.$file_ext;
            }
           
            $data = array(
                'MINS_KODE' => $_POST['kode'],
                'MINS_NAMA' => $_POST['nama'],
                'MINS_LABEL' => $_POST['labelInstalasi'],
                'MINS_DESKRIPSI' => !empty($_POST['deskripsiInstalasi']) ? $_POST['deskripsiInstalasi'] : '-',
                'MINS_RESETNO' => $_POST['resetNoKunjungan'],
                'MINS_RESETKWI' => $_POST['resetNoKwitansi'],
                'MINS_ISAKTIF' => $_POST['isAktif'],
                'MINS_USERUPDATE' => $this->session->userdata('userid'),
                'MINS_PARENT' => $_POST['instalasi'],
                'MINS_LEVEL' => $_POST['levelInstalasi'],
                'MINS_MSMF_KODE' => $_POST['smf'],
                'MINS_BACKDATE_REG' => $_POST['backdateReg'],
                'MINS_BACKDATE_PLY' => $_POST['backdatePly'],
                'MINS_BACKDATE_BYR' => $_POST['backdateByr'],
                'MINS_VALIDATE_BYR' => $_POST['validateByr'],
                'MINS_STATUS_BYR' => $_POST['statusByr'],
                'MINS_STATUS_BRIDGING' => $_POST['statusBridging'],
                'MINS_BACKDATE_RUJUKAN' => $_POST['backDateRujukan'],
                // ========++++++
                'SET_GD_SGBRGM_KD_DEFAULT'=> $_POST['gudangBarangMedis'],
                //cara bayar
                'REF_CARA_BAYAR_RCB_KODE_EXC'=>  $strCaraBayar,
                'MINS_IS_RESERVASI_NON_UMUM'=> $_POST['reservasiNonUmum'],
                'MINS_STATUS_BYR_OTOMATIS'=> $_POST['statusByrOto'],
                //IMAGE
                'MINS_IMAGE'=> $new_name,
                // 'MINS_IMAGE'=> $_POST['minsGambar'],
                'MINS_NOTELP_PIC_PELAYANAN'=> $_POST['noTelpPelayanan'],
                'MINS_KODE_AHS'=> $_POST['kodeAHS'],
                'MINS_STATUS_CETAK_SKDP'=> $_POST['statusCetakSKDP'],
                'MINS_STATUS_NO_URUT_TAMPIL'=> !empty($_POST['statusNoUrutTampil']) ? $_POST['statusNoUrutTampil'] : '1',
                'MINS_IS_TUJUAN_SISRUTE'=> $_POST['isTujuanSisrute'],
                'MINS_IP_ANTRIAN'=> $_POST['ipAntrian'],
                'MINS_MAX_BACKDATE_PLY'=> $_POST['maxBackdatePly'],
                'MINS_NO_URUT_TAMPIL'=> $_POST['noUrutTampil'],
                'MINS_IS_PILIH_DOKTER'=> !empty($_POST['pilihDokter']) ? $_POST['pilihDokter'] : '0',
                'MINS_JENIS_SHIFT'=> $_POST['jenisShift'],
                'MINS_LOC_KODE'=> $_POST['locKode'],
                'MINS_IS_LIHAT_JADWAL'=> !empty($_POST['islihatJadwal']) ? $_POST['islihatJadwal'] : '0', 
                'MINS_IS_DOKTER_TAMPIL'=> $_POST['isDokterTampil'],
                'MINS_MAX_REGIRJ_WITH_RESERVASI'=> !empty($_POST['maxRegIRJwithRes']) ? $_POST['maxRegIRJwithRes'] : '1',
                'MINS_IS_TAMPIL_NO_URUT_RSV'=> !empty($_POST['isTampilNoUrutRSV']) ? $_POST['isTampilNoUrutRSV'] : '0',
                'MINS_IS_TRANSFER_TAG_RUJUKAN'=>!empty($_POST['isTransTgRujuk']) ? $_POST['isTransTgRujuk'] : '0',
                'MINS_STATUS_GANTI_DOKTER_RSV'=> $_POST['statusGantiDokterRSV'],
                'MINS_NAMA_EN'=> $_POST['namaEn'],
                'MINS_IS_EMR'=> !empty($_POST['isEMR']) ? $_POST['isEMR'] : '0',
                'MST_PEGAWAI_MPG_KODE_PJ'=> $_POST['pegawaiMPGkodePJ'],
                'MINS_LOC_KODE_DEFAULT'=> $_POST['locKodeDef']
                
            );
            $insert = $this->mst_instalasi_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master instalasi berhasil disimpan');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah master instalasi', serialize($date), $this->session->userdata('username'), 'master instalasi', 'master', $_SERVER['REMOTE_ADDR'], $issukses);

            // end of insert section
            /*             * ************************************************************************ */

            // update section
            /*             * ************************************************************************ */
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $issukses = '0';
            $strCaraBayar = $_POST['minsGambarHidden'];
            if (!empty($_POST['caraBayarRCBKode'])) {
                $strCaraBayar = implode('|', $_POST['caraBayarRCBKode']);
            }
            //images upload
            $new_name=''; 
            $strNameUP='';
            //config upload foto
            $urlup='assets/img/poliklinik';

            if($_POST['nama']!=null ||$_POST['nama']!='' ){
                $strNameUP = str_replace(" ", "_", $_POST['nama']);
                $strNameUP = strtolower($strNameUP);
            } elseif ($_POST['labelInstalasi']!=null ||$_POST['labelInstalasi']!=''){
                $strNameUP = str_replace(" ", "_", $_POST['labelInstalasi']);
                $strNameUP = strtolower($strNameUP);
            } else{
                $strNameUP = str_replace(" ", "_", $_POST['kode']);
                $strNameUP = strtolower($strNameUP);
            }

            $config = array(
                'upload_path' => "./".$urlup,
                'allowed_types' => "gif|jpg|png|jpeg|JPEG|JPG|PNG|GIF",
                'overwrite' => TRUE,
                'max_size' => "99999999999",
                'max_height' => "800",
                'max_width' => "1500",
                'file_name' => $strNameUP
                );
            // $this->upload->initialize($config);
             /*  Load the upload library  */   
            $this->load->library('upload', $config); 
            $this->upload->initialize($config);
            // $this->upload->do_upload('minsGambar');
            if (!$this->upload->do_upload('minsGambar')){
                var_dump("error");
                var_dump($this->upload->display_errors('', ''));
                
            }else{
                $upload_data = $this->upload->data();
				$file_name = $upload_data['file_name'];
                $file_ext = $upload_data['file_ext'];
                $new_name=$urlup.'/'.$strNameUP.''.$file_ext;
            }
            
            $data = array(
                'MINS_KODE' => $_POST['kode'],
                'MINS_NAMA' => $_POST['nama'],
                'MINS_LABEL' => $_POST['labelInstalasi'],
                'MINS_DESKRIPSI' => !empty($_POST['deskripsiInstalasi']) ? $_POST['deskripsiInstalasi'] : '-',
                'MINS_RESETNO' => $_POST['resetNoKunjungan'],
                'MINS_RESETKWI' => $_POST['resetNoKwitansi'],
                'MINS_ISAKTIF' => $_POST['isAktif'],
                'MINS_USERUPDATE' => $this->session->userdata('userid'),
                'MINS_PARENT' => $_POST['instalasi'],
                'MINS_LEVEL' => $_POST['levelInstalasi'],
                'MINS_MSMF_KODE' => $_POST['smf'],
                'MINS_BACKDATE_REG' => $_POST['backdateReg'],
                'MINS_BACKDATE_PLY' => $_POST['backdatePly'],
                'MINS_BACKDATE_BYR' => $_POST['backdateByr'],
                'MINS_VALIDATE_BYR' => $_POST['validateByr'],
                'MINS_STATUS_BYR' => $_POST['statusByr'],
                'MINS_STATUS_BRIDGING' => $_POST['statusBridging'],
                'MINS_BACKDATE_RUJUKAN' => $_POST['backDateRujukan'],
                // ========++++++
                'SET_GD_SGBRGM_KD_DEFAULT'=> $_POST['gudangBarangMedis'],
                //cara bayar
                'REF_CARA_BAYAR_RCB_KODE_EXC'=>  $strCaraBayar,
                'MINS_IS_RESERVASI_NON_UMUM'=> $_POST['reservasiNonUmum'],
                'MINS_STATUS_BYR_OTOMATIS'=> $_POST['statusByrOto'],
                //IMAGE
                'MINS_IMAGE'=> $new_name,
                // 'MINS_IMAGE'=> $_POST['minsGambar'],
                'MINS_NOTELP_PIC_PELAYANAN'=> $_POST['noTelpPelayanan'],
                'MINS_KODE_AHS'=> $_POST['kodeAHS'],
                'MINS_STATUS_CETAK_SKDP'=> $_POST['statusCetakSKDP'],
                'MINS_STATUS_NO_URUT_TAMPIL'=> !empty($_POST['statusNoUrutTampil']) ? $_POST['statusNoUrutTampil'] : '1',
                'MINS_IS_TUJUAN_SISRUTE'=> $_POST['isTujuanSisrute'],
                'MINS_IP_ANTRIAN'=> $_POST['ipAntrian'],
                'MINS_MAX_BACKDATE_PLY'=> $_POST['maxBackdatePly'],
                'MINS_NO_URUT_TAMPIL'=> $_POST['noUrutTampil'],
                'MINS_IS_PILIH_DOKTER'=> !empty($_POST['pilihDokter']) ? $_POST['pilihDokter'] : '0',
                'MINS_JENIS_SHIFT'=> $_POST['jenisShift'],
                'MINS_LOC_KODE'=> $_POST['locKode'],
                'MINS_IS_LIHAT_JADWAL'=> !empty($_POST['islihatJadwal']) ? $_POST['islihatJadwal'] : '0', 
                'MINS_IS_DOKTER_TAMPIL'=> $_POST['isDokterTampil'],
                'MINS_MAX_REGIRJ_WITH_RESERVASI'=> !empty($_POST['maxRegIRJwithRes']) ? $_POST['maxRegIRJwithRes'] : '1',
                'MINS_IS_TAMPIL_NO_URUT_RSV'=> !empty($_POST['isTampilNoUrutRSV']) ? $_POST['isTampilNoUrutRSV'] : '0',
                'MINS_IS_TRANSFER_TAG_RUJUKAN'=>!empty($_POST['isTransTgRujuk']) ? $_POST['isTransTgRujuk'] : '0',
                'MINS_STATUS_GANTI_DOKTER_RSV'=> $_POST['statusGantiDokterRSV'],
                'MINS_NAMA_EN'=> $_POST['namaEn'],
                'MINS_IS_EMR'=> !empty($_POST['isEMR']) ? $_POST['isEMR'] : '0',
                'MST_PEGAWAI_MPG_KODE_PJ'=> $_POST['pegawaiMPGkodePJ'],
                'MINS_LOC_KODE_DEFAULT'=> $_POST['locKodeDef']
                
            );
            $id = $_POST['kode'];

            $update = $this->mst_instalasi_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master instalasi berhasil diubah');
            } else {
                $error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit master instalasi', $_POST['nama'], $this->session->userdata('username'), 'master instalasi', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_instalasi');
        // end of update section
        /*         * ************************************************************************ */
    }

    // delete section
    /*     * ************************************************************************ */
    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            unlink($_POST['linkFile']);
            $del = $this->mst_instalasi_model->delete($id);
            if ($del == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data master instalasi berhasil dihapus');
            } else {
                $error = getOraError($del);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('delete master instalasi', $_POST['id'], $this->session->userdata('username'), 'master instalasi', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    // end of delete section
    /*     * ************************************************************************ */

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $unit_instalasi = $this->mst_instalasi_model->get_unit_instalasi_by_id($id);
            $deskripsi = ' ';
            foreach ($unit_instalasi->result() as $row) {
                if (!empty($row->MINS_DESKRIPSI)) {
                    $deskripsi = $row->MINS_DESKRIPSI;
                }
                $arr_CaraBayar = explode ("|",$row->REF_CARA_BAYAR_RCB_KODE_EXC);
                $re_data = array(
                    'kode' => $row->MINS_KODE,
                    'nama' => $row->MINS_NAMA,
                    'labelInstalasi' => $row->MINS_LABEL,
                    'deskripsiInstalasi' => $deskripsi,
                    'resetNoKunjungan' => $row->MINS_RESETNO,
                    'resetNoKwitansi' => $row->MINS_RESETKWI,
                    'instalasi' => $row->MINS_PARENT,
                    'levelInstalasi' => $row->MINS_LEVEL,
                    'smfInstalasi' => $row->MINS_MSMF_KODE,
                    'backdateReg' => $row->MINS_BACKDATE_REG,
                    'backdatePly' => $row->MINS_BACKDATE_PLY,
                    'backdateByr' => $row->MINS_BACKDATE_BYR,
                    'validateByr' => $row->MINS_VALIDATE_BYR,
                    'statusByr' => $row->MINS_STATUS_BYR,
                    'statusBridging' => $row->MINS_STATUS_BRIDGING,
                    'isaktif' => $row->MINS_ISAKTIF,
                    'backDateRujukan' => $row->MINS_BACKDATE_RUJUKAN,

                    //TAMBAHAN
                    'gudangBarangMedis' => $row->SET_GD_SGBRGM_KD_DEFAULT,
                    //cara bayar
                    'caraBayarRCBKode'=>  $arr_CaraBayar,
                    'reservasiNonUmum'=> $row->MINS_IS_RESERVASI_NON_UMUM,
                    'statusByrOto'=> $row->MINS_STATUS_BYR_OTOMATIS,
                    'minsGambar'=> $row->MINS_IMAGE,
                    'noTelpPelayanan'=> $row->MINS_NOTELP_PIC_PELAYANAN,
                    'kodeAHS'=> $row->MINS_KODE_AHS,
                    'statusCetakSKDP'=> $row->MINS_STATUS_CETAK_SKDP,
                    'statusNoUrutTampil'=> $row->MINS_STATUS_NO_URUT_TAMPIL,
                    'isTujuanSisrute'=> $row->MINS_IS_TUJUAN_SISRUTE,
                    'ipAntrian'=> $row->MINS_IP_ANTRIAN,
                    'maxBackdatePly'=> $row->MINS_MAX_BACKDATE_PLY,
                    'noUrutTampil'=> $row->MINS_NO_URUT_TAMPIL,
                    'pilihDokter'=> $row->MINS_IS_PILIH_DOKTER,
                    'jenisShift'=> $row->MINS_JENIS_SHIFT,
                    'locKode'=> $row->MINS_LOC_KODE,
                    'islihatJadwal'=> $row->MINS_IS_LIHAT_JADWAL,
                    'isDokterTampil'=> $row->MINS_IS_DOKTER_TAMPIL,
                    'maxRegIRJwithRes'=> $row->MINS_MAX_REGIRJ_WITH_RESERVASI,
                    'isTampilNoUrutRSV'=> $row->MINS_IS_TAMPIL_NO_URUT_RSV,
                    'isTransTgRujuk'=> $row->MINS_IS_TRANSFER_TAG_RUJUKAN,
                    'statusGantiDokterRSV'=> $row->MINS_STATUS_GANTI_DOKTER_RSV,
                    'namaEn'=> $row->MINS_NAMA_EN,
                    'isEMR'=> $row->MINS_IS_EMR,
                    'pegawaiMPGkodePJ'=> $row->MST_PEGAWAI_MPG_KODE_PJ,
                    'locKodeDef'=> $row->MINS_LOC_KODE_DEFAULT

                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_instalasi');
        }
    }

    //get level
    function getLevel() {
        if ($_POST['key']) {
            $data = $this->mst_instalasi_model->get_unit_instalasi_by_id($_POST['key']);
            $level = $data->row()->MINS_LEVEL;
            echo $level;
        } else {
            echo '0';
        }
    }

    //Generate Unit Instalasi
    function getKodeUnitInstalasi() {

        $data = $this->mst_instalasi_model->get_last_id($_POST['key']);
        $last_id = $data->row()->MINS_KODE;

        if ($_POST['level'] == 1) {
            $last_id = $last_id + 1;
            if (strlen($last_id) == 1) {
                $last_id = '0' . $last_id;
            }
            echo $last_id;
        }

        if ($_POST['level'] == 2) {
            $current_id = substr($last_id, 2, 2);
            $parent_id = substr($last_id, 0, 2);
            $last_id = $current_id + 1;
            if (strlen($last_id) == 1) {
                $last_id = $parent_id . '0' . $last_id;
            } else {
                $last_id = $parent_id . $last_id;
            }
            echo $last_id;
        }

        if ($_POST['level'] == 3) {
            $current_id = substr($last_id, 4, 2);
            $parent_id = substr($last_id, 0, 4);
            $last_id = $current_id + 1;
            if (strlen($last_id) == 1) {
                $last_id = $parent_id . '0' . $last_id;
            } else {
                $last_id = $parent_id . $last_id;
            }
            echo $last_id;
        }
    }


    ///data tabel
    var $table = 'MST_UNIT_INSTALASI';
	var $column_order = array('MINS_KODE','MINS_NAMA','MINS_LABEL','MINS_DESKRIPSI','MINS_LEVEL','MINS_RESETNO','MINS_RESETKWI','MSMF_NAMA','MINS_BACKDATE_RUJUKAN','MINS_BACKDATE_REG','MINS_BACKDATE_PLY','MINS_BACKDATE_BYR','MINS_VALIDATE_BYR','MINS_STATUS_BYR','MINS_STATUS_BRIDGING','MINS_ISAKTIF',null); //set column field database for datatable orderable
	var $column_search = array('MINS_KODE','MINS_NAMA','MINS_LABEL','MINS_DESKRIPSI','MSMF_NAMA'); //set column field database for datatable searchable just firstname , lastname , address are searchable
    var $order = array('MINS_KODE' => 'desc'); // default order 
    
    public function ajax_list()
	{   
        $list = $this->mst_instalasi_model->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $person) {
			$no++;
			$row = array();
			$row[] = $person->MINS_KODE;
            $row[] = $person->MINS_NAMA;
            $row[] = $person->MINS_LABEL;
            $row[] = $person->MINS_DESKRIPSI;
            $row[] = $person->MINS_LEVEL;
            $row[] = $person->MINS_RESETNO;
            $row[] = $person->MINS_RESETKWI;
            $row[] = $person->MSMF_NAMA;
            $row[] = $person->MINS_BACKDATE_RUJUKAN;

            if($person->MINS_BACKDATE_REG == 1){
                $backdateReg= 'Ya';
            }elseif($person->MINS_BACKDATE_REG == 0){
                $backdateReg= 'Tidak';
            }else{
                $backdateReg= '-';
            }
            if ($person->MINS_BACKDATE_PLY == '1') {
                $backdatePly = 'Ya';
            } elseif ($person->MINS_BACKDATE_PLY == '0') {
                $backdatePly = 'Tidak';
            } else {
                $backdatePly = '-';
            }
            if ($person->MINS_BACKDATE_BYR == '1') {
                $backdateByr = 'Menyesuaikan Tanggal Pelayanan';
            } elseif ($person->MINS_BACKDATE_BYR == '2') {
                $backdateByr = 'Tidak Menyesuaikan';
            } else {
                $backdateByr = '-';
            }
            if ($person->MINS_VALIDATE_BYR == '1') {
                $validateByr = 'Ya';
            } elseif ($person->MINS_VALIDATE_BYR == '0') {
                $validateByr = 'Tidak';
            } else {
                $validateByr = '-';
            }
            if ($person->MINS_STATUS_BYR == '1') {
                $statusByr = 'Sekali';
            } elseif ($person->MINS_STATUS_BYR == '2') {
                $statusByr = 'Berulang';
            } else {
                $statusByr = '-';
            }
            if ($person->MINS_STATUS_BRIDGING == '1') {
                $statusBridging = 'Ya';
            } elseif ($person->MINS_STATUS_BRIDGING == '0') {
                $statusBridging = 'Tidak';
            } else {
                $statusBridging = '-';
            }
            if ($person->MINS_ISAKTIF == 0) {
                $isaktif = '<span class="label label-important">Nonaktif</span>';
            } else {
                $isaktif = '<span class="label label-success">Aktif</span>';
            }

            $row[] =  $backdateReg;
            $row[] =  $backdatePly;
            $row[] =  $backdateByr;
            $row[] =  $validateByr;
            $row[] =  $statusByr;
            $row[] =  $statusBridging;
            $row[] =  $isaktif;
			$data[] = $row;
		}

		$output = array(
						"draw" => $_POST['draw'],
						"recordsTotal" => $this->mst_instalasi_model->count_all(),
						"recordsFiltered" => $this->mst_instalasi_model->count_filtered(),
						"data" => $data,
				);
		//output to json format
		echo json_encode($output);
    }

}
/*
     * file: mst_instalasi.php
     * location: application/controllers/master/
     */