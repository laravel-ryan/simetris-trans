<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Transfer_kehadiran extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/transfer_kehadiran_model', 'sdm/trans_status_shift_absensi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        redirect('sdm/trans_sinkronisasi_presensi?tab=' . strtolower(__CLASS__));
        /*
          $dataPegawai = $this->trans_status_shift_absensi_model->getAllPegawai();
          $optionPegawai = $this->getArrOptionPegawai($dataPegawai);

          $data['dataDropdownPegawai'] = json_encode($optionPegawai);
          $this->render('sdm/view_transfer_kehadiran', $data, $this->menu, FALSE);
         * 
         */
    }

    function loadTransferAbsen() {
        $params = $this->input->post();

        if (!empty($params['idUnit']) || !empty($params['statusPegawai'])) {

            // INSERT DATA TO TRANS_PRESENSI_PEGAWAI
            $transfer = $this->transfer_kehadiran_model->transferAbsen($params);

            $arrData = array();
            if($transfer['status']) {
                // SELECT DATA FROM TRANS_PRESENSI_PEGAWAI
                $data = $this->transfer_kehadiran_model->getDataAbsen($params);
                $arrData = $this->loadDataAbsen($data);
            }

            $retval = array(
                'status' => $transfer['status'],
                'msg' => $transfer['msg'],
                'dataAbsen' => $arrData
            );
            echo json_encode($retval);
        }
    }

    function loadAbsenNoTrans() {
        $params = $this->input->post();

        if (!empty($params['idUnit'])) {

            // SELECT DATA FROM TMP_PRESENSI_PEGAWAI
            $data = $this->transfer_kehadiran_model->getDataAbsen($params);
            $arrData = $this->loadDataAbsen($data);

            $retval = array(
                'dataAbsen' => $arrData
            );
            echo json_encode($retval);
        }
    }

    function loadDataAbsen($data) {
        $arrData = array();
        if ($data->num_rows() > 0) {
            $tmpTanggal = NULL;
            // $rowColour = 'black';
            $i = 0;
            foreach ($data->result() as $row) {

                if ($row->TPPEG_TGL != $tmpTanggal) {
                    $tmpTanggal = $row->TPPEG_TGL;

                    if ($i % 2 == 0) {
                        $rowColour = '#82a62d';
                    } else {
                        $rowColour = '#ffffff';
                    }
                    $i++;
                }


                $arrData[] = array(
                    'tglAbsen' => $row->TPPEG_TGL,
                    'jamAbsen' => $row->TPPEG_JAM,
                    'statusAbsenKode' => $row->TPPEG_STATUS,
                    'statusAbsenText' => $row->TPPEG_STATUSTEXT,
                    'handKey' => $row->TPPEG_HANDKEY,
                    'reader' => $row->MESIN,
                    'namaMesin' => $row->NAMA_MESIN,
                    'id' => $row->TPPEG_IDHABSEN,
                    'idTpr' => $row->TPPEG_ID,
                    'kodePegawai' => $row->MPG_KODE,
                    'namaPegawai' => str_replace("'", "", $row->MPG_NAMA_GELAR),
                    'isAktif' => $row->TPPEG_ISAKTIF,
                    'rowColour' => $rowColour,
                    'alasanPresensiKode' => $row->ALASAN_PRESENSI_KODE,
                    'alasanPresensiText' => $row->ALASAN_PRESENSI_TEXT,
                    'statusFoto' => $row->STATUS_FOTO
                );
            }
        }
        return $arrData;
    }

    public function simpanDataAbsen() {
        $params = $this->input->post();

        if (isset($params['dataAbsen'])) {

            $data = $params['dataAbsen'];

            $arrData[] = array();
            foreach ($data as $row) {
                $arrData['main'][] = array(
                    'MST_PEGAWAI_MPG_KODE' => $row['kodePegawai'],
                    'TPPEG_TGL' => $row['tglAbsen'] . ' ' . $row['jamAbsen'],
                    'TPPEG_STATUS' => $row['statusAbsenKode'],
                    'REF_MSN_PRESENSI_RMPRE_KODE' => $row['reader'],
                    'TPPEG_USERUPDATE' => $this->session->userdata('userid'),
                    'TPPEG_IDHABSEN' => $row['id'],
                    'TPPEG_ID' => $row['idTpr'],
                    'TPPEG_HANDKEY' => $row['handKey'],
                    'TPPEG_ISAKTIF' => $row['isAktif'],
                    'REF_ALASAN_PRES_RAPR_KODE' => $row['alasanPresensiKode']
                );
            }

            $dataXml = $this->transfer_kehadiran_model->arrayToXML($arrData);

            // statusTransfer index return BOOLEAN
            $insert = $this->transfer_kehadiran_model->execProcedureXml('PACK_SDM.TRANSFER_KEHADIRAN', $dataXml, array('statusTransfer'));

            if ($insert['statusTransfer']) {
                $isSukses = '1';
                $msg = 'Data transfer kehadiran berhasil disimpan';
            } else {
                $isSukses = '0';
                $msg = 'Data belum berhasil disimpan. Mohon ulangi kembali.';
            }

            $this->log_activity('transfer kehadiran', '', $this->session->userdata('username'), 'modul sdm: transfer kehadiran', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);


            $getDataAbsen = $this->transfer_kehadiran_model->getDataAbsen($params);
            $arrData = $this->loadDataAbsen($getDataAbsen);

            $return = array(
                'status' => $isSukses,
                'dataAbsen' => $arrData,
		'msg' => $msg
            );
            echo json_encode($return);
        }
    }

    public function getOptionPegawai($data) {
        $optionPegawai = '<option value="">-- All --</option>';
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
                $optionPegawai .= '<option value="' . $row->MPG_KODE . '">' . $gelarDepan . $row->MPG_NAMA . $gelarBelakang . '</option>';
            }
        }
        return $optionPegawai;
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

    public function cekShiftKosong() {
        $retval = array(
            'isKosong' => 0,
            'namaPegawai' => '',
            'tglShiftKosong' => ''
        );

        if (!empty($_POST['idUnit'])) {
            $idUnit = $_POST['idUnit'];
            $statusPegawai = $_POST['statusPegawai'];
            $kodePegawai = $_POST['kodePegawai'];
            $isPeriodeTanggal = $_POST['isPeriodeTanggal'];
            $tglAwal = $_POST['tglAwal'];
            $tglAkhir = $_POST['tglAkhir'];
            //$isPeriodeBulan = $_POST['isPeriodeBulan'];
            $bulan = $_POST['bulan'];
            $tahun = $_POST['tahun'];

            if ($isPeriodeTanggal == 'false') {
                $awalBulan = '01-' . $bulan . '-' . $tahun;
                $revTglAwal = dateReverse($awalBulan);
                $revTglAkhir = date('Y-m-t', strtotime($revTglAwal));
            } else {
                $revTglAwal = dateReverse($tglAwal);
                $revTglAkhir = dateReverse($tglAkhir);
            }

            $this->load->model('sdm/trans_sinkronisasi_presensi_model');
            $idUnit = $this->trans_sinkronisasi_presensi_model->msuKodeArrayToStrForPackage($idUnit);


            $paramsCekShift = array(
                ':pKodeUnit' => $idUnit,
                ':pStatusPegawai' => $statusPegawai,
                ':pKodePegawai' => $kodePegawai,
                ':tglAwal' => $revTglAwal,
                ':tglAkhir' => $revTglAkhir,
                ':pOut' => ''
            );

            // CEK_SHIFT_KOSONG MENGEMBALIKAN NILAI DALAM BENTUK STRING : {STATUS_KOSONG}#{NAMA_PEGAWAI}#{TANGGAL_SHIFT_KOSONG}
            $shiftKosong = $this->transfer_kehadiran_model->ora_call_procedure('PACK_SDM.CEK_SHIFT_KOSONG', $paramsCekShift);

            $arrShiftKosong = explode('#', $shiftKosong);
            $isKosong = $arrShiftKosong[0];
            $namaPegawai = $arrShiftKosong[1];
            $tglShiftKosong = $arrShiftKosong[2];

            $retval = array(
                'isKosong' => $isKosong,
                'namaPegawai' => $namaPegawai,
                'tglShiftKosong' => $tglShiftKosong
            );
        }

        return $retval;
    }

    function loadWaktuInOut() {
        $response = array(
            'jamMasuk' => '',
            'jamKeluar' => ''
        );
        if (!empty($_POST['kodePegawai']) && !empty($_POST['tanggal'])) {
            $kodePegawai = $_POST['kodePegawai'];
            $tanggal = $_POST['tanggal'];

            $dataWaktuIn = $this->transfer_kehadiran_model->getWaktuIn($kodePegawai, $tanggal);
            $dataWaktuOut = $this->transfer_kehadiran_model->getWaktuOut($kodePegawai, $tanggal);

            if ($dataWaktuIn->num_rows() > 0) {
                $response['jamMasuk'] = $dataWaktuIn->row()->TPPEG_TGL;
            }

            if ($dataWaktuOut->num_rows() > 0) {
                $response['jamKeluar'] = $dataWaktuOut->row()->TPPEG_TGL;
            }
        }
        echo json_encode($response);
    }

    public function validateUser() {
        $this->load->model('main/main_model');
        $response = array();
        if (!empty($_POST['username']) && !empty($_POST['password'])) {
            $response = $this->rtnValidateUser($_POST);
        }

        echo json_encode($response);
    }

    function simpanDataKehadiranManual() {
        $response ['success'] = FALSE;
        $response['msg'] = 'Parameter yang dikirim tidak valid';

        if (!empty($_POST['pegawaiTambahKehadiranManual']) && !empty($_POST['tanggalTambahKehadiranManual'])) {

            $satker = $_POST['satkerTambahKehadiranManual'];
            $kodePegawai = $_POST['pegawaiTambahKehadiranManual'];
            $tanggal = $_POST['tanggalTambahKehadiranManual'];
            $jamDatang = $_POST['jamDatangTambahKehadiranManual'];
            $jamPulang = $_POST['jamPulangTambahKehadiranManual'];
            $alasanDatangManual = !empty($_POST['alasanDatangTambahKehadiranManual']) ? $_POST['alasanDatangTambahKehadiranManual'] : '';
            $alasanPulangManual = !empty($_POST['alasanPulangTambahKehadiranManual']) ? $_POST['alasanPulangTambahKehadiranManual'] : '';

            $statusSettingGeneral = getStatusSettingGeneral('jml_max_input_presensi_manual');
            $settingMaxInputManual = $statusSettingGeneral ? $statusSettingGeneral : 0;
            $strPegawaiInputUnlimit = getStatusSettingGeneral('pegawai_input_manual_presensi_unlimited');
            $expPegawaInputLimit = explode('|', $strPegawaiInputUnlimit);
            $strUnitInputUnlimit = getStatusSettingGeneral('unit_open_input_presensi_manual');

            if (!empty($jamDatang) || !empty($jamPulang)) {
                $statusSimpanWaktuIn = FALSE;
                $statusSimpanWaktuOut = FALSE;
                /* data in */
                $dataIn = $this->transfer_kehadiran_model->getWaktuIn($kodePegawai, $tanggal);
                if ($dataIn->num_rows() == 0) {
                    if (!empty($jamDatang)) {

                        $statusSimpanWaktuIn = FALSE;

                        if (!in_array($kodePegawai, $expPegawaInputLimit)) {
                            // CEK APAKAH PEGAWAI ADL DOKTER SPESIALIS/KONSULEN? JIKA YA INPUT PRESENSI MANUAL MAKSIMAL 3 KALI TIDAK BERLAKU -> GO TO ELSE
                            if (!$this->isSpesialis($kodePegawai)) {
                                // cek settingMaxInputManual
                                $jmlInputManual = $this->transfer_kehadiran_model->dbCountInputManualPerMonth($kodePegawai, $tanggal);

                                if ($jmlInputManual < $settingMaxInputManual || $this->isOpenForManualInput($kodePegawai, $strUnitInputUnlimit)) {
                                    $statusSimpanWaktuIn = $this->transfer_kehadiran_model->simpanWaktuIn($kodePegawai, $tanggal, $jamDatang, $alasanDatangManual);
                                } else {
                                    $response['msg'] = "Input kehadiran manual hanya dapat dilakukan maksimal sebanyak $settingMaxInputManual kali. Input yang melebihi batas maksimal tidak diijinkan.";
                                    echo json_encode($response);

                                    return FALSE;
                                }
                            } else {
                                $statusSimpanWaktuIn = $this->transfer_kehadiran_model->simpanWaktuIn($kodePegawai, $tanggal, $jamDatang, $alasanDatangManual);
                            }
                        } else {
                            $statusSimpanWaktuIn = $this->transfer_kehadiran_model->simpanWaktuIn($kodePegawai, $tanggal, $jamDatang, $alasanDatangManual);
                        }
                    }
                }

                /* data out */
                $dataOut = $this->transfer_kehadiran_model->getWaktuOut($kodePegawai, $tanggal);
                if ($dataOut->num_rows() == 0) {
                    if (!empty($jamPulang)) {

                        $statusSimpanWaktuOut = FALSE;

                        if (!in_array($kodePegawai, $expPegawaInputLimit)) {
                            // CEK APAKAH PEGAWAI ADL DOKTER SPESIALIS/KONSULEN? JIKA YA INPUT PRESENSI MANUAL MAKSIMAL 3 KALI TIDAK BERLAKU -> GO TO ELSE
                            if (!$this->isSpesialis($kodePegawai)) {
                                // cek settingMaxInputManual
                                $jmlInputManual = $this->transfer_kehadiran_model->dbCountInputManualPerMonth($kodePegawai, $tanggal);

                                if ($jmlInputManual < $settingMaxInputManual || $this->isOpenForManualInput($kodePegawai, $strUnitInputUnlimit)) {

                                    $statusSimpanWaktuOut = $this->transfer_kehadiran_model->simpanWaktuOut($kodePegawai, $tanggal, $jamPulang, $alasanPulangManual);
                                } else {
                                    $response['msg'] = "Input kehadiran manual hanya dapat dilakukan maksimal sebanyak $settingMaxInputManual kali. Input yang melebihi batas maksimal tidak diijinkan.";
                                    echo json_encode($response);

                                    return FALSE;
                                }
                            } else {
                                $statusSimpanWaktuOut = $this->transfer_kehadiran_model->simpanWaktuOut($kodePegawai, $tanggal, $jamPulang, $alasanPulangManual);
                            }
                        } else {
                            $statusSimpanWaktuOut = $this->transfer_kehadiran_model->simpanWaktuOut($kodePegawai, $tanggal, $jamPulang, $alasanPulangManual);
                        }
                    }
                }

                if ($statusSimpanWaktuIn || $statusSimpanWaktuOut) {
                    $response['success'] = TRUE;
                    $response['msg'] = 'Data kehadiran manual berhasil disimpan';
                } else {
                    if ($dataIn->num_rows() > 0 && $dataOut->num_rows() > 0) {
                        $response['msg'] = 'Data kehadiran datang dan pulang sudah ada. Proses penyimpanan data manual tidak dapat dilanjutkan.';
                    } else {
                        $response['msg'] = 'Data kehadiran belum berhasil disimpan. Silakan hubungi administrator';
                    }
                }
            } else {
                $response['msg'] = 'Jam datang dan pulang tidak diisi. Tidak ada data yang disimpan';
            }
        }

        echo json_encode($response);
    }

    function loadDataPresensiNotOk() {
        $arrDataNotOk = array();
        $responseDataNotOk = array(
            'statusShift' => array(
                'isKosong' => 0,
                'namaPegawai' => '',
                'tglShiftKosong' => ''
            ),
            'dataAbsen' => $arrDataNotOk
        );
		
		$post = $this->input->post();
        if (!empty($post['idUnit'])) {
            $statusShift = $this->cekShiftKosong();

            if ($statusShift['isKosong'] == '0') {
                $tglAwal = $post['tglAwal'];
                $tglAkhir = $post['tglAkhir'];
                $kodePegawai = $post['kodePegawai'];
                $isPeriodeTanggal = $post['isPeriodeTanggal'];
                //$isPeriodeBulan = $post['isPeriodeBulan'];
                $bulan = $post['bulan'];
                $tahun = $post['tahun'];

                $arrKodePegawai = array();
                if (!empty($kodePegawai)) {
                    array_push($arrKodePegawai, $kodePegawai);
                } else {
					$post = array_merge($post, array('setFilterPegawaiAktif' => TRUE));
                    $pegawai = $this->trans_status_shift_absensi_model->getPegawaiByUnit($post);

                    if ($pegawai->num_rows() > 0) {
                        foreach ($pegawai->result() as $row) {
                            $arrKodePegawai[] = $row->MPG_KODE;
                        }
                    }
                }


                $tmpTanggal = NULL;
                $flag = 0;
                for ($i = 0; $i < count($arrKodePegawai); $i++) {
                    $params = array(
                        'tglAwal' => $tglAwal,
                        'tglAkhir' => $tglAkhir,
                        'kodePegawai' => $arrKodePegawai[$i],
                        'isPeriodeTanggal' => $isPeriodeTanggal,
                        'bulan' => $bulan,
                        'tahun' => $tahun
                    );

                    $dataNotOkPerPegawai = $this->transfer_kehadiran_model->getDataNotOkByParams($params);

                    if ($dataNotOkPerPegawai->num_rows() > 0) {
                        foreach ($dataNotOkPerPegawai->result() as $row) {
                            if ($row->TPPEG_TGL != $tmpTanggal) {
                                $tmpTanggal = $row->TPPEG_TGL;

                                if ($flag % 2 == 0) {
                                    $rowColour = '#82a62d';
                                } else {

                                    $rowColour = '#ffffff';
                                }
                                $flag++;
                            }




                            $arrDataNotOk[] = array(
                                'tglAbsen' => $row->TPPEG_TGL,
                                'jamAbsen' => $row->TPPEG_JAM,
                                'statusAbsenKode' => $row->TPPEG_STATUS,
                                'statusAbsenText' => $row->TPPEG_STATUSTEXT,
                                'handKey' => $row->TPPEG_HANDKEY,
                                'reader' => $row->MESIN,
                                'id' => $row->TPPEG_IDHABSEN,
                                'idTpr' => $row->TPPEG_ID,
                                'kodePegawai' => $row->MPG_KODE,
                                'namaPegawai' => str_replace("'", "", $row->MPG_NAMA_GELAR),
                                'isAktif' => $row->TPPEG_ISAKTIF,
                                'rowColour' => $rowColour,
                            );
                        }
                    }
                }
            }
            $responseDataNotOk = array(
                'statusShift' => array(
                    'isKosong' => $statusShift['isKosong'],
                    'namaPegawai' => $statusShift['namaPegawai'],
                    'tglShiftKosong' => $statusShift['tglShiftKosong']
                ),
                'dataAbsen' => $arrDataNotOk
            );
        }

        echo json_encode($responseDataNotOk);
    }

    function isSpesialis($kodePegawai) {
        $data = $this->transfer_kehadiran_model->dbIsSpesialis($kodePegawai);

        if ($data > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function isOpenForManualInput($kodePegawai, $strUnitInputUnlimit) {
        $userId = $this->session->userdata('userid');
        $userIdAllowUnlimitedInputManual = getStatusSettingGeneral('userid_allow_unlimited_input_manual');
        $arrUserIdAllowUnlimitedInputManual = explode("|", $userIdAllowUnlimitedInputManual);
        $data = $this->transfer_kehadiran_model->dbIsOpenForManualInput($kodePegawai, $strUnitInputUnlimit);

        if ($data > 0 OR  in_array($userId, $arrUserIdAllowUnlimitedInputManual)) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
    
    function rtnValidateUser($params = array()) {
        $response = array(
            'valid' => FALSE,
            'allowed' => FALSE,
            'msg' => "Data login tidak sesuai!"
        );
        $username = !empty($params['username'])? $params['username']: '';
        $password = !empty($params['password'])? $params['password']: '';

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
            $response['msg'] = "Login berhasil.";
            if ($data[3] == GROUP_INPUT_PRESENSI_MANUAL) {
                $response['allowed'] = TRUE;

            } else {
                $paramsGetUserMultiGroup = array(
                    'userId' => $data[1],
                    'groupId' => GROUP_INPUT_PRESENSI_MANUAL
                );

                // cek user multi group
                $dataUserMultiGroup = $this->transfer_kehadiran_model->dbGetUserMultiGroup($paramsGetUserMultiGroup);
                if($dataUserMultiGroup->num_rows() > 0) {
                    $response['allowed'] = TRUE;
                } else {
                    $response['msg'] = '<i>User</i> tidak berhak atas fasilitas ini. Input presensi manual hanya bisa dilakukan oleh Kepala Satker.';
                }
            }
        }

        return $response;
    }
    
    function removePresensi() {
        $response = array(
            'status' => FALSE,
            'msg' => "Data yang dikirim tidak valid"
        );
        $post = $this->input->post();
        $validateUser = $this->rtnValidateUser($post);
        
        if(!$validateUser['allowed']) {
            $response['msg'] = $validateUser['msg'];
            echo json_encode($response);
            
            return FALSE;
        }
        
        $cmd = $this->transfer_kehadiran_model->dbRemovePresensi($post);
        
        echo json_encode($cmd);
    }
		
	public function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
	}

	public function getMediaType($namaFile) {
		$fileType = $this->getFileType($namaFile);
		if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg') {
			$mediaType = "image/$fileType";
		} else {
			$mediaType = "application/$fileType";
		}

		return $mediaType;
	}

    public function getFotoPresensi() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => "Parameter yang dikirim tidak valid."
        );
        $params = $this->input->get();

        if(!empty($params['idTpr'])) {
            $data = $this->transfer_kehadiran_model->getDataAbsen($params);

            if($data->num_rows() > 0) {
                $row = $data->row();
                $idPresensi = $row->TPPEG_ID;
                
                if(isset($params['type']) && $params['type'] == 'selfie') {
                    $namaFile = $row->NAMA_FILE_FOTO_SELFIE;

                } else {
                    $namaFile = $row->NAMA_FILE_QRCODE;
                }

                $fileType = $this->getFileType($namaFile);
                $mediaType = $this->getMediaType($namaFile);

                $img = base64_decode(@getContentFileServer(FILE_SHARING_SERVER_EPRENS, $namaFile, 'base64'));
                $path = FCPATH . "tmp" . DIRECTORY_SEPARATOR;
                $output = $path . "foto_presensi_" . $idPresensi . "." . $fileType;
                file_put_contents($output, $img);

                list($imageWidth, $imageHeight) = getimagesize($output);
                $imageOrientation = $imageWidth / $imageHeight > 1 ? 'landscape' : 'portrait';

                $this->load->library('image_lib');

                $config['image_library'] = 'gd2';
                $config['source_image'] = $output;

                $rotatioAngle = 0;
                if ($imageOrientation == 'landscape') {
                    $rotatioAngle = 90;
                }
                $config['rotation_angle'] = $rotatioAngle;

                $this->image_lib->initialize($config);
                if ($this->image_lib->rotate()) {
                    header('Content-Type: '. $mediaType);
                    readfile($output);
                    unlink($output);

                } else {
                    echo $this->image_lib->display_errors();
                }
                $this->image_lib->clear();

            } else {
                echo "Data tidak ditemukan.";
            }
        } else {
            echo "Parameter yang dikirim tidak valid.";
        }
    }

}

/*
 * End of file transfer_kehadiran.php
 * Location: /application/modules/sdm/controllers
 */ 
