<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class trans_sinkronisasi_presensi extends MY_Controller {

        private $_hLine = ''; // horizontal line
        private $_vLine = ""; // vertical line
        private $_topLeftCorner = "";
        private $_topRigthCorner = "";
        private $_bottomLeftCorner = "";
        private $_bottomRightCorner = "";
        private $_tDown = "";
        private $_tUp = "";
        private $_tLeft = "";
        private $_tRight = "";
        private $_tPlus = "";
        private $requsetedTab = '';

        public function __construct() {
                parent::__construct();
                $this->load->helper(array('sdm_helper'));
                $model = array('menu_model', 'sdm/trans_sinkronisasi_presensi_model', 'sdm/trans_status_shift_absensi_model');
                $this->load->model($model);
                $this->menu['top_menu'] = TRUE;

                $this->_hLine = chr(196); // horizontal line
                $this->_vLine = chr(179); // vertical line
                $this->_topLeftCorner = chr(218);
                $this->_topRigthCorner = chr(191);
                $this->_bottomLeftCorner = chr(192);
                $this->_bottomRightCorner = chr(217);
                $this->_tDown = chr(194);
                $this->_tUp = chr(193);
                $this->_tLeft = chr(195);
                $this->_tRight = chr(180);
                $this->_tPlus = chr(197);

                if (!empty($_GET['tab'])) {
                        $this->requsetedTab = $_GET['tab'];
                }
        }

        public function index() {
                $dataPegawai = $this->trans_status_shift_absensi_model->getAllPegawai();
                $optionPegawai = $this->getArrOptionPegawai($dataPegawai);

                $data['dataDropdownPegawai'] = json_encode($optionPegawai);

                $currentYear = date("Y");
                $optionTahun = '';
                for ($i = $currentYear; $i >= 2014; $i--) {
                        $optionTahun .= '<option value="' . $i . '">' . $i . '</option>';
                }
                $data['optionTahun'] = $optionTahun;

                $dataAlasan = $this->dataDropdownAlasan();
                $data['dataDropdownAlasan'] = json_encode($dataAlasan['arrData']);
                $data['textDropdownAlasan'] = json_encode($dataAlasan['arrText']);

                $dataStatusPresensi = $this->dataDropdownStatusPresensi();
                $data['dataDropdownStatusPresensi'] = json_encode($dataStatusPresensi['arrData']);
                $data['textDropdownStatusPresensi'] = json_encode($dataStatusPresensi['arrText']);
                $data['requestedTab'] = $this->requsetedTab;
                $data['setDefaultSatkerOpt'] = $this->session->userdata('isadmin') ? FALSE : TRUE;
                $checkPegawaiOutsource = $this->trans_sinkronisasi_presensi_model->dbCheckIsPegawaiOutsource();
                $data['isPegawaiOutsource'] = $checkPegawaiOutsource['status'];

                $this->render('sdm/view_trans_sinkronisasi_presensi', $data, $this->menu, FALSE);
        }

        public function getArrOptionPegawai($data) {
                $optionPegawai = array();
                if ($data->num_rows() > 0) {
                        foreach ($data->result() as $row) {
                                $gelarDepan = '';
                                if (!empty($row->MPG_GELAR_DEPAN)) {
                                        $gelarDepan = $row->MPG_GELAR_DEPAN . '&nbsp';
                                }
                                $gelarBelakang = '';
                                if (!empty($row->MPG_GELAR_BELAKANG)) {
                                        $gelarBelakang = ', ' . $row->MPG_GELAR_BELAKANG;
                                }
                                $optionPegawai[] = array(
                                        'pegawaiKode' => $row->MPG_KODE,
                                        'pegawaiText' => $gelarDepan . str_replace("'", "", $row->MPG_NAMA) . $gelarBelakang . ' - ' . $row->MPG_NIP,
                                        'unitKode' => $row->MST_UNIT_MSU_KODE
                                );
                        }
                }
                return $optionPegawai;
        }

        function checkIsVerified() {
			$post = $this->input->post();
                if (!empty($post['idUnit']) || !empty($post['statusPegawai'])) {
                        $bulan = $post['bulan'];
                        $tahun = $post['tahun'];

                        // JIKA BUKAN ALL PEGAWAI
                        if (!empty($post['kodePegawai'])) {
                                $kodePegawai = $post['kodePegawai'];
                                $verified = $this->trans_sinkronisasi_presensi_model->isVerified($kodePegawai, $bulan, $tahun);
                        } else {
                                $verified = FALSE;
                                $post = array_merge($post, array('setFilterPegawaiAktif' => TRUE));
                                $pegawaiByUnit = $this->trans_status_shift_absensi_model->getPegawaiByUnit($post); // array is allowed

                                if ($pegawaiByUnit->num_rows() > 0) {

                                        $verified = TRUE;
                                        foreach ($pegawaiByUnit->result() as $row) {
                                                $verified = $this->trans_sinkronisasi_presensi_model->isVerified($row->MPG_KODE, $bulan, $tahun);
                                                if ($verified == FALSE) {
                                                        break;
                                                }
                                        }
                                }
                        }
                        $retval = array(
                                'isVerified' => $verified
                        );
                        echo json_encode($retval);
                }
        }

        function runVerify() {
                $post = $this->input->post();
                if (!empty($post['idUnit']) || !empty($post['statusPegawai'])) {
                        $idUnit = $post['idUnit'];
                        $bulan = $post['bulan'];
                        $tahun = $post['tahun'];
                        $success = FALSE;
                        
                        $unsyncPeg = array(
                                'namaPegawai' => NULL
                        );
                        $incomplete = array(
                                'namaPegawai' => NULL,
                                'tanggalBelumLengkap' => NULL
                        );                        
                        // verifikasi hanya boleh dilakukan pada data yang bulannya kurang dari bulan sekarang (server)
                        $msg = '';
                        if ($tahun . $bulan < date('Ym')) {

                                if (empty($post['kodePegawai'])) {
                                        $dataUnsyncPeg = $this->trans_sinkronisasi_presensi_model->dbBeforeRunVerifyByUnit($post);
                                        if ($dataUnsyncPeg->num_rows() > 0) {
                                                $i = 1;
                                                $resultDataUnsyncPeg = $dataUnsyncPeg->result_array();
                                                $countResult = count($resultDataUnsyncPeg);
                                                $namaPegawai = '';

                                                foreach ($resultDataUnsyncPeg as $row) {
                                                        $namaPegawai .= $row['MPG_NAMA'];

                                                        if ($i < $countResult) {
                                                                $namaPegawai .= ', ';
                                                        }
                                                        $i++;
                                                }

                                                $unsyncPeg = array(
                                                        'namaPegawai' => $namaPegawai
                                                );
                                        } else {

                                                /**
                                                 * IS COMPLETE IN/OUT VALIDATION - DEACTIVATED ON 04-05-2015
                                                 * */
                                                /* $pegawaiByUnit = $this->trans_status_shift_absensi_model->getPegawaiByUnit($msuKode);

                                                  $pegawaiBelumLengkap = NULL;
                                                  $tanggalBelumLengkap = NULL;
                                                  if ($pegawaiByUnit->num_rows() > 0) {
                                                  foreach ($pegawaiByUnit->result() as $row) {
                                                  $dataInOutBelumLengkap = $this->trans_sinkronisasi_presensi_model->chkInOutSinkron($row->MPG_KODE, $bulan, $tahun);
                                                  if ($dataInOutBelumLengkap) {
                                                  $pegawaiBelumLengkap = $dataInOutBelumLengkap->row()->NAMA_PEGAWAI;
                                                  $tanggalBelumLengkap = $dataInOutBelumLengkap->row()->TANGGAL_BELUM_LENGKAP;
                                                  break;
                                                  }
                                                  }
                                                  }

                                                  if($pegawaiBelumLengkap) {
                                                  $incomplete['namaPegawai'] = $pegawaiBelumLengkap;
                                                  $incomplete['tanggalBelumLengkap'] = $tanggalBelumLengkap;
                                                  } else {
                                                  $success = $this->trans_sinkronisasi_presensi_model->dbRunVerifyByUnit($post, $bulan, $tahun);
                                                  }
                                                 */
                                                $success = $this->trans_sinkronisasi_presensi_model->dbRunVerifyByUnit($post, $bulan, $tahun);
                                        }
                                } else {
                                        $kodePegawai = $post['kodePegawai'];
                                        $dataUnsyncPeg = $this->trans_sinkronisasi_presensi_model->dbBeforeRunVerifyByPegawaiKode($kodePegawai, $bulan, $tahun);

                                        if ($dataUnsyncPeg->num_rows() > 0) {
                                                $resultDataUnsyncPeg = $dataUnsyncPeg->row();

                                                // sudah ada data di trans_personal_kehadiran (sudah disinkron)
                                                if ($resultDataUnsyncPeg->TPK_ID) {

                                                        /**
                                                         * IS COMPLETE IN/OUT VALIDATION - DEACTIVATED ON 04-05-2015
                                                         * */ /*
                                                          $pegawaiBelumLengkap = NULL;
                                                          $tanggalBelumLengkap = NULL;

                                                          $dataInOutBelumLengkap = $this->trans_sinkronisasi_presensi_model->chkInOutSinkron($kodePegawai, $bulan, $tahun);
                                                          if ($dataInOutBelumLengkap) {
                                                          $pegawaiBelumLengkap = $dataInOutBelumLengkap->row()->NAMA_PEGAWAI;
                                                          $tanggalBelumLengkap = $dataInOutBelumLengkap->row()->TANGGAL_BELUM_LENGKAP;
                                                          }


                                                          if($pegawaiBelumLengkap) {
                                                          $incomplete['namaPegawai'] = $pegawaiBelumLengkap;
                                                          $incomplete['tanggalBelumLengkap'] = $tanggalBelumLengkap;
                                                          } else {
                                                          $success = $this->trans_sinkronisasi_presensi_model->dbRunVerifyByPegawai($kodePegawai, $bulan, $tahun);
                                                          }
                                                         */
                                                        $success = $this->trans_sinkronisasi_presensi_model->dbRunVerifyByPegawai($kodePegawai, $bulan, $tahun);
                                                } else {
                                                        // belum disinkron
                                                        $unsyncPeg = array(
                                                                'namaPegawai' => $resultDataUnsyncPeg->MPG_NAMA
                                                        );
                                                }
                                        }
                                }
                        } else {
                                
                                $currentMonth = bulanIndonesia($bulan);
                                $nextMonth = bulanIndonesia($bulan+1);
                                
                                $msg = "Verifikasi bulan <b>$currentMonth hanya dapat dilakukan</b> pada bulan <b>$nextMonth</b> dan setelahnya.";
                        }

                        $retval = array(
                                'verifySuccess' => $success,
                                'unsyncPeg' => $unsyncPeg,
                                'incomplete' => $incomplete,
                                'msg' => $msg
                        );

                        echo json_encode($retval);
                }
        }

        function runBatalVerify() {
                $post = $this->input->post();
                if (!empty($post['idUnit']) || !empty($post['statusPegawai'])) {
                        $idUnit = $post['idUnit'];
                        $bulan = $post['bulan'];
                        $tahun = $post['tahun'];
                        $success = FALSE;
                        $alasanBatal = $post['alasanBatalVerif'];
                        
                        $data = array();
                        if (empty($post['kodePegawai'])) {
                                $success = $this->trans_sinkronisasi_presensi_model->dbRunVerifyByUnit($post, $bulan, $tahun, TRUE, $alasanBatal); // 4th params => action batal
                        } else {
                                $kodePegawai = $post['kodePegawai'];
                                $success = $this->trans_sinkronisasi_presensi_model->dbRunVerifyByPegawai($kodePegawai, $bulan, $tahun, TRUE, $alasanBatal); // 4th params => action batal
                        }
                        
                        if($success) {
                                
                        }

                        $retval = array(
                                'batalVerifySuccess' => $success
                        );

                        echo json_encode($retval);
                }
        }

        function runSync() {
                $post = $this->input->post();
                $msg = "Parameter yang dikirim tidak valid.";

                if ((!empty($post['idUnit']) || !empty($post['statusPegawai'])) && !empty($post['bulan']) && !empty($post['tahun'])) {
                        $msg = "";

                        $idUnit = $post['idUnit'];
                        $statusPegawai = $post['statusPegawai'];
                        $kodePegawai = $post['kodePegawai'];
                        $tanggalAwal = '01-' . $post['bulan'] . '-' . $post['tahun'];
                        $revTglAwal = dateReverse($tanggalAwal);
                        $revTglAkhir = date('Y-m-t', strtotime($revTglAwal));

                        $idUnit = $this->trans_sinkronisasi_presensi_model->msuKodeArrayToStrForPackage($idUnit);

                        // cek shift terdapat hari yang belum diisi?
                        $arrSyncData = array();
                        $isKosong = 0;
                        $namaPegawai = '';
                        $tglShiftKosong = '';

                        if ($idUnit == '00' && empty($kodePegawai)) {
                                $isAllPegawaiInRoot = TRUE;
                        } else {
                                $isAllPegawaiInRoot = FALSE;

                                if(empty($statusPegawai) && empty($kodePegawai)) {
                                        $allowSyncAll = $this->allowSyncAll();
                                        if(!$allowSyncAll['status']) {
                                        $syncTimeLimit = $allowSyncAll['timeLimit'];
                                        
                                        $retval = array(
                                                'syncData' => $arrSyncData,
                                                'isKosong' => $isKosong,
                                                'namaPegawai' => $namaPegawai,
                                                'tglShiftKosong' => $tglShiftKosong,
                                                'isAllPegawaiInRoot' => $isAllPegawaiInRoot,
                                                'allowSync' => FALSE,
                                                'msg' => "Sinkronisasi <i>All</i> Pegawai hanya dapat dilakukan setelah jam $syncTimeLimit. <br>Silakan pilih per pegawai untuk dapat melakukan sinkron."
                                        );

                                        echo json_encode($retval);
                                        return FALSE;				
                                        }
                                }
                                
                                
                                $paramsCekShift = array(
                                        ':pKodeUnit' => $idUnit,
                                        ':pStatusPegawai' => $this->trans_sinkronisasi_presensi_model->msuKodeArrayToStrForPackage($statusPegawai),
                                        ':pKodePegawai' => $kodePegawai,
                                        ':tglAwal' => $revTglAwal,
                                        ':tglAkhir' => $revTglAkhir,
                                        ':pOut' => ''
                                );

                                // pr($paramsCekShift);

                                // CEK_SHIFT_KOSONG MENGEMBALIKAN NILAI DALAM BENTUK STRING : {STATUS_KOSONG}#{NAMA_PEGAWAI}#{TANGGAL_SHIFT_KOSONG}
                                $shiftKosong = $this->trans_sinkronisasi_presensi_model->ora_call_procedure('PACK_SDM.CEK_SHIFT_KOSONG', $paramsCekShift);

                                $arrShiftKosong = explode('#', $shiftKosong);
                                $isKosong = !empty($arrShiftKosong[0])? $arrShiftKosong[0]: '0';
                                $namaPegawai = !empty($arrShiftKosong[1])? $arrShiftKosong[1] : '';
                                $tglShiftKosong = !empty($arrShiftKosong[2])? $arrShiftKosong[2]: '';

                                if ($isKosong == '0') {
                                        try {

                                                $namaPegawai = '';
                                                $tglShiftKosong = '';

                                                $paramsSync = array(
                                                        ':userSession' => $this->session->userdata('userid'),
                                                        ':inputUnit' => $idUnit,
                                                        ':statusPegawai' => $this->trans_sinkronisasi_presensi_model->msuKodeArrayToStrForPackage($statusPegawai),
                                                        ':pegawaiKode' => $kodePegawai,
                                                        ':tglAwal' => $revTglAwal,
                                                        ':tglAkhir' => $revTglAkhir,
                                                        ':pCursor' => ''
                                                );
                                                $data = $this->trans_sinkronisasi_presensi_model->spRunSync($paramsSync);
                                                while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
                                                $arrSyncData[] = $this->buildArr($row);
                                                }

                                                $msg = "'Sinkronisasi data kehadiran berhasil dilakukan.'";
                                        } catch(Exception $e) {
                                                $msg = $e->getMessage();
                                        }
                                }
                        } // END OF ELSE isAllPegawaiInRoot


                        $retval = array(
                                'syncData' => $arrSyncData,
                                'isKosong' => $isKosong,
                                'namaPegawai' => $namaPegawai,
                                'tglShiftKosong' => $tglShiftKosong,
                                'isAllPegawaiInRoot' => $isAllPegawaiInRoot,
                                'allowSync' => TRUE,
                                'msg' => $msg
                        );

                        echo json_encode($retval);
                }
        }

        function buildArr($row) {
                return array(
                        'detId' => $row['DTPK_ID'],
                        'kodePegawai' => $row['MST_PEGAWAI_MPG_KODE'],
                        'namaPegawai' => $row['MPG_NAMA_GELAR'],
                        'tanggal' => $row['DTPK_TANGGAL'],
                        'tanggalFlag' => $row['TANGGAL_FLAG'],
                        'statusKerjaKode' => $row['RSA_KODE'],
                        'statusKerjaText' => $row['RSA_NAMA'],
                        'jamShiftMasuk' => !empty($row['MSHARI_JAM_MULAI'])?$row['MSHARI_JAM_MULAI']:'00:00:00',
                        'jamShiftKeluar' => !empty($row['MSHARI_JAM_SELESAI'])?$row['MSHARI_JAM_SELESAI'] : '00:00:00',
                        'jamHadirMasuk' => !empty($row['DTPK_JAM_MASUK'])?$row['DTPK_JAM_MASUK']:'00:00:00',
                        'jamHadirKeluar' => !empty($row['DTPK_JAM_KELUAR'])?$row['DTPK_JAM_KELUAR']:'00:00:00',
                        'jamLemburMulai' => !empty($row['DTPK_JAM_MULAI_LEMBUR'])?$row['DTPK_JAM_MULAI_LEMBUR']:'00:00:00',
                        'jamLemburSelesai' => !empty($row['DTPK_JAM_AKHIR_LEMBUR'])?$row['DTPK_JAM_AKHIR_LEMBUR']:'00:00:00',
                        'jamTerlambatMulai' => !empty($row['DTPK_JAM_MULAI_TERLAMBAT'])?$row['DTPK_JAM_MULAI_TERLAMBAT']:'00:00:00',
                        'jamTerlambatSelesai' => !empty($row['DTPK_JAM_AKHIR_TERLAMBAT'])?$row['DTPK_JAM_AKHIR_TERLAMBAT']:'00:00:00',
                        'jamPulgCptMulai' => !empty($row['DTPK_JAM_MULAI_PC'])?$row['DTPK_JAM_MULAI_PC']:'00:00:00',
                        'jamPulgCptSelesai' => !empty($row['DTPK_JAM_AKHIR_PC'])?$row['DTPK_JAM_AKHIR_PC']:'00:00:00',
                        'jmlAbsenSakit' => $row['S'],
                        'jmlAbsenIjin' => $row['I'],
                        'jmlAbsenAlpa' => $row['A'],
                        'jmlAbsenLibur' => $row['L'],
                        'jmlAbsenCuti' => $row['C'],
                        'jmlAbsenLain' => $row['LAIN'],
                        'keterangan' => $row['DTPK_ALASAN'],
                        'statusVerifPerHari' => $row['DTPK_IS_VERIF'],
                        'tglVerifPerHari' => $row['DTPK_TGL_VERIF'],
                        'readOnlyStatusKerja' => $row['READONLY_STATUS_KERJA']
                );
        }

        public function validateUserVerif() {
                $this->load->model('main/main_model');
                $response = array(
                        'valid' => FALSE,
                        'isSdmGroupSpv' => FALSE
                );
                if (!empty($_POST['username']) && !empty($_POST['password'])) {
                        $username = $_POST['username'];
                        $password = $_POST['password'];

                        $username = $this->security->xss_clean($username);
                        $password = $this->security->xss_clean($password);
                        $password = $this->encrypt->sha1($password);

                        $string = $this->main_model->login($username, $password);
                        $data = explode(',', $string);
                        if ($data[0] == 'true') {
                                /*
                                  'true'
                                  || ','
                                  || userId
                                  || ','
                                  || userName
                                  || ','
                                  || userGroup
                                  || ','
                                  || namaLengkap
                                  || ','
                                  || isResiden;
                                 */
                                $response['valid'] = TRUE;
                                if ($data[3] == GROUP_ADMIN_SDM) {
                                        $response['isSdmGroupSpv'] = TRUE;
                                } else {
                                        $response['isSdmGroupSpv'] = FALSE;
                                }
                        }
                }

                echo json_encode($response);
        }

        function dataDropdownAlasan() {
                $this->load->model('sdm/transfer_kehadiran_model');
                $data = $this->transfer_kehadiran_model->getDataAlasanPresensi();

                $arrDataDropdownAlasan = array();
                $arrTextDropdownAlasan = array();
                if ($data->num_rows() > 0) {
                        foreach ($data->result() as $row) {
                                $arrDataDropdownAlasan[] = array(
                                        'KODE' => $row->RAPR_KODE,
                                        'NAMA' => str_replace(array('"', "'"), "", $row->RAPR_NAMA)
                                );

                                array_push($arrTextDropdownAlasan, str_replace(array('"', "'"), "", $row->RAPR_NAMA));
                        }
                }

                return array(
                        'arrData' => $arrDataDropdownAlasan,
                        'arrText' => $arrTextDropdownAlasan
                );
        }

        function dataDropdownStatusPresensi() {
                $data = $this->trans_sinkronisasi_presensi_model->getDataStatusPresensi();

                $arrDataDropdown = array();
                $arrTextDropdown = array();
                if ($data->num_rows() > 0) {
                        foreach ($data->result() as $row) {
                                // HANYA on call dan cuti on call: atas permintaan mbak indri tgl 18 oktober 2017 (mantis: 2280)
                                // RSA_KODE		RSA_NAMA
                                // 22			On Call
                                // 28			Cuti On Call
                                if($row->RSA_KODE == 22 || $row->RSA_KODE == 28) {
                                        $arrDataDropdown[] = array(
                                                        'id' => $row->RSA_KODE,
                                                        'text' => str_replace(array('"', "'"), "", $row->RSA_NAMA)
                                        );
                                        array_push($arrTextDropdown, str_replace(array('"', "'"), "", $row->RSA_NAMA));
                                }
                        }
                }

                return array(
                        'arrData' => $arrDataDropdown,
                        'arrText' => $arrTextDropdown
                );
        }

        function loadDataSinkron() {
                $arrData = array();
                $post = $this->input->post();

                if ((!empty($post['idUnit']) || !empty($post['statusPegawai'])) && !empty($post['bulan']) && !empty($post['tahun'])) {
                        $idUnit = $post['idUnit'];
                        $statusPegawai = $post['statusPegawai'];
                        $kodePegawai = $post['kodePegawai'];
                        $tanggal = '01-' . $post['bulan'] . '-' . $post['tahun'];
                        $revTglAwal = dateReverse($tanggal);
                        $revTglAkhir = date('Y-m-t', strtotime($revTglAwal));



                        $dataSinkron = $this->trans_sinkronisasi_presensi_model->getDataSinkron($post);

                        if ($dataSinkron->num_rows() > 0) {
                                foreach ($dataSinkron->result_array() as $row) {
                                        $arrData[] = $this->buildArr($row);
                                }
                        }
                }

                $response = array(
                        'data' => $arrData
                );

                echo json_encode($response);
        }

        function editStatusKerja() {
                $status = FALSE;
                $msg = "Parameter kosong!";

                if (!empty($_POST['detId']) && !empty($_POST['statusKerjaKode'])) {
                        $detId = $_POST['detId'];
                        $statusKerjaKode = $_POST['statusKerjaKode'];

                        $params = array(
                                'detId' => $detId,
                                'statusKerjaKode' => $statusKerjaKode
                        );
                        $doUpdate = $this->trans_sinkronisasi_presensi_model->doUpdateStatusKerja($params);

                        if ($doUpdate) {
                                $status = TRUE;
                                $msg = "Data status kerja berhasil diperbaharui";
                        } else {
                                $msg = "Data status kerja gagal diubah. Untuk bantuan, harap hubungi administrator.";
                        }
                }

                $response = array(
                        'status' => $status,
                        'msg' => $msg,
                );

                echo json_encode($response);
        }

        function doToggleVerifPerHari() {
                $response = array(
                        'status' => FALSE,
                        'tglVerif' => '-',
                        'msg' => ''
                );

                if (!empty($_POST['detId'])) {
                        $detId = $_POST['detId'];
                        $statusVerif = $_POST['statusVerif'];
                        $tglVerif = '-';

                        $cmd = $this->trans_sinkronisasi_presensi_model->dbToggleVerifPerHari($detId, $statusVerif);
                        if ($statusVerif) {
                                if ($cmd) {
                                        $data = $this->trans_sinkronisasi_presensi_model->getDetTransPersonalKehadiranById($detId);
                                        if ($data->num_rows() > 0) {
                                                $tglVerif = $data->row()->DTPK_TGL_VERIF;
                                        }
                                } else {
                                        $response['msg'] = "Proses verifikasi belum berhasil..";
                                }
                        } else {
                                if ($cmd) {
                                        
                                } else {
                                        $response['msg'] = "Proses pembatalan verifikasi belum berhasil..";
                                }
                        }

                        $response['status'] = $cmd;
                        $response['tglVerif'] = $tglVerif;
                }

                echo json_encode($response);
        }

        function doToggleVerifPerHariArray() {
                $response = array(
                        'status' => FALSE,
                        'data' => array(),
                        'msg' => 'parameter kosong!'
                );
                $post = $this->input->post();

                if ((!empty($post['idUnit']) || !empty($post['statusPegawai'])) && !empty($post['bulan']) && !empty($post['tahun'])) {
                        $idUnit = $post['idUnit'];
                        $kodePegawai = $post['kodePegawai'];
                        $tglAwal = '01-' . $post['bulan'] . '-' . $post['tahun'];
                        $revTglAwal = dateReverse($tglAwal);
                        $revTglAkhir = date('Y-m-t', strtotime($revTglAwal));
                        $currentDate = date("Ymd");
                        $tipeVerif = $post['tipeVerif'];

                        $arrToggleVerif = !empty($post['arrToggleVerif']) ? $post['arrToggleVerif'] : array(); // can be empty

                        $cmd = TRUE;

                        if ($tipeVerif == 'true') {

                                for ($i = 0; $i < count($arrToggleVerif); $i++) {

                                        $detId = $arrToggleVerif[$i]['detId'];

                                        $incompleteInOut = $this->trans_sinkronisasi_presensi_model->chkInOutSinkronByDetId($detId);
                                        if ($incompleteInOut == FALSE) {
                                                $cmd = $this->trans_sinkronisasi_presensi_model->dbToggleVerifPerHari($detId, 'true');

                                                if (!$cmd) {
                                                        break;
                                                }
                                        }
                                }
                        } else {
                                for ($i = 0; $i < count($arrToggleVerif); $i++) {

                                        $detId = $arrToggleVerif[$i]['detId'];

                                        $cmd = $this->trans_sinkronisasi_presensi_model->dbToggleVerifPerHari($detId, 'false');
                                        if (!$cmd) {
                                                break;
                                        }
                                }
                        }

                        $arrData = array();
                        if ($cmd) {
                                $dataSinkron = $this->trans_sinkronisasi_presensi_model->getDataSinkron($post);
                                if ($dataSinkron->num_rows() > 0) {
                                        foreach ($dataSinkron->result_array() as $row) {
                                                $arrData[] = $this->buildArr($row);
                                        }
                                }

                                if ($tipeVerif == 'true') {
                                        $response['msg'] = "Verifikasi harian kolektif berhasil dilakukan.";
                                } else {
                                        $response['msg'] = "Batal verifikasi harian kolektif berhasil dilakukan.";
                                }
                        } else {
                                if ($tipeVerif == 'true') {
                                        $response['msg'] = "Proses verifikasi belum berhasil.";
                                } else {
                                        $response['msg'] = "Proses batal verifikasi belum berhasil.";
                                }
                        }

                        $response['status'] = $cmd;
                        $response['data'] = $arrData;
                }
                echo json_encode($response);
        }

        function incompleteInOut() {
                $response = array(
                        'status' => FALSE,
                        'data' => array()
                );
                $post = $this->input->post();

                if ((!empty($post['idUnit']) || !empty($post['statusPegawai'])) && !empty($post['bulan']) && !empty($post['tahun'])) {
                        $bulan = $post['bulan'];
                        $tahun = $post['tahun'];
                        $pegawaiBelumLengkap = array();


                        if (empty($post['kodePegawai'])) {
                                $post = array_merge($post, array('setFilterPegawaiAktif' => TRUE));
                                $pegawaiByUnit = $this->trans_status_shift_absensi_model->getPegawaiByUnit($post); // array is allowed

                                if ($pegawaiByUnit->num_rows() > 0) {
                                        foreach ($pegawaiByUnit->result() as $row) {
                                                $dataInOutBelumLengkap = $this->trans_sinkronisasi_presensi_model->chkInOutSinkron($row->MPG_KODE, $bulan, $tahun);
                                                if ($dataInOutBelumLengkap) {
                                                        foreach ($dataInOutBelumLengkap->result() as $rowInOut) {
                                                                $pegawaiBelumLengkap[] = array(
                                                                        'nama' => $rowInOut->NAMA_PEGAWAI,
                                                                        'tanggal' => $rowInOut->TANGGAL_BELUM_LENGKAP,
                                                                        'jamDatang' => $rowInOut->JAM_DATANG,
                                                                        'jamPulang' => $rowInOut->JAM_PULANG
                                                                );
                                                        }

                                                        $response['status'] = TRUE;
                                                }
                                        }
                                }
                        } else {
                                $kodePegawai = $post['kodePegawai'];

                                $dataInOutBelumLengkap = $this->trans_sinkronisasi_presensi_model->chkInOutSinkron($kodePegawai, $bulan, $tahun);
                                if ($dataInOutBelumLengkap) {
                                        foreach ($dataInOutBelumLengkap->result() as $rowInOut) {
                                                $pegawaiBelumLengkap[] = array(
                                                        'nama' => $rowInOut->NAMA_PEGAWAI,
                                                        'tanggal' => $rowInOut->TANGGAL_BELUM_LENGKAP,
                                                        'jamDatang' => $rowInOut->JAM_DATANG,
                                                        'jamPulang' => $rowInOut->JAM_PULANG
                                                );
                                        }

                                        $response['status'] = TRUE;
                                }
                        }

                        $response['data'] = $pegawaiBelumLengkap;
                }

                echo json_encode($response);
        }

        function allowSyncAll() {
                $hourLimit = 14;
                $minuteLimit = 0;
                
                $timeLimit = str_pad($hourLimit, 2, "0") . ":" . str_pad($minuteLimit, 2, "0");
                $response = array(
                'status' => FALSE,
                'timeLimit' => $timeLimit
                );
                
                $dateTime = new DateTime();
                $dtNow = $dateTime->format('Y-m-d H:i:s');
                
                // modify the time
                $dateTime->setTime($hourLimit, $minuteLimit); // set jam 15:00
                $dtLimit = $dateTime->format('Y-m-d H:i:s');
                
                //echo $dtNow;
                //echo '<br>';
                //echo $dtLimit;
                $userId = $this->session->userdata('userid');
                $userByPassSinkron = array('748', '750', '823');
                if(in_array($userId, $userByPassSinkron)) {
                $response['status'] = TRUE;

                return $response;
                }

                if(strtotime($dtNow) >= strtotime($dtLimit)) {
                $response['status'] = TRUE;
                }
                
                return $response;
        }

        public function cekVerifLap() {
                $response = array(
                        'status' => FALSE,
                        'msg' => "Parameter yang dikirim tidak valid"
                );
                $post = $this->input->post();
                if(!empty($post['bulan']) && !empty($post['tahun']) && !empty($post['idUnit']) || !empty($post['statusPegawai'])) {
                        $response = $this->trans_sinkronisasi_presensi_model->dbCekVerifLap($post);
                }

                echo json_encode($response);
        }

        public function getRefStatusPegawai() {
                $post = $this->input->post();
                $response = array(
                        'status' => FALSE,
                        'data' => array(),
                );

                $this->load->model('sdm/laporan_ringkas_kehadiran_model');
                $data = $this->laporan_ringkas_kehadiran_model->dbGetRefStatusPegawai($post);

                $optionsData = array();
                if($data->num_rows() > 0) {
                        foreach ($data->result() as $row) {
                                $optionsData[] = array(
                                        "label" => $row->RJPG_NAMA,
                                        "value" => $row->RJPG_KODE,
                                        "attributes" => array(
                                                "is-outsource" => $row->RSPG_IS_OUTSOURCHING
                                        )
                                );
                        }
                        $response['data'] = $optionsData;
                        $response['status'] = TRUE;
                }

                echo json_encode($response);
        }

}

/*
 * End of file trans_sinkronisasi_presensi.php
 * Location: /application/modules/sdm/controllers
 */ 
