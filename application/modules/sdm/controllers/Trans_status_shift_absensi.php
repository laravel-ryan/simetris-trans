<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Trans_status_shift_absensi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm'));
        $model = array('menu_model', 'sdm/trans_status_shift_absensi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $dataPegawai = $this->trans_status_shift_absensi_model->getAllPegawai();
        $dataDropdownPegawai = $this->getArrOptionPegawai($dataPegawai);
        $data['dataDropdownPegawai'] = json_encode($dataDropdownPegawai);

        $shift = $this->trans_status_shift_absensi_model->getAllShift();
        $dataShift = $this->getArrOptionShift($shift);
        $data['dataDropdownShift'] = json_encode($dataShift);

        $paramsGetStatusAbsen = array(
//            'RSA_IS_CUTI' => 0
        );
        $dataStatusAbsen = $this->trans_status_shift_absensi_model->getAllStatusAbsen($paramsGetStatusAbsen);
        
        $optionStatusAbsen = $this->getOptionStatusAbsen($dataStatusAbsen);
        $data['optionStatusAbsen'] = $optionStatusAbsen;

        $this->render('sdm/view_trans_status_shift_absensi', $data, $this->menu);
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
				$keteranganStatusAktif = '';
				if($row->MPG_ISAKTIF == '0') {
					$keteranganStatusAktif = " (Non Aktif)";
				}
				
				$namaPegawai = $gelarDepan . str_replace("'", "", $row->MPG_NAMA) . $gelarBelakang . ' - ' . $row->MPG_NIP . $keteranganStatusAktif;
                $optionPegawai[] = array(
                    'pegawaiKode' => $row->MPG_KODE,
                    'pegawaiText' => $namaPegawai,
                    'unitKode' => $row->MST_UNIT_MSU_KODE,
                    'isPegawaiOutsource' => $row->IS_PEGAWAI_OUTSOURCE,
                );
            }
        }
        return $optionPegawai;
    }

    function getArrOptionShift($data) {
        $dataShift = array();
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $dataShift[] = array(
                    'shiftKode' => $row->RSK_KODE,
                    'shiftText' => $row->RSK_NAMA,
                    'shiftTglAwal' => $row->RSK_TGL_AWAL,
                    'shiftTglAkhir' => $row->RSK_TGL_AKHIR,
                    'unitKode' => $row->MST_UNIT_MSU_KODE
                );
            }
        }

        return $dataShift;
    }

    function loadShiftByPeriod() {
        $optionShift = array();
        if (!empty($_POST['tglAwal']) && !empty($_POST['tglAkhir'])) {

            $msuKode = $_POST['msuKode'];
            $tglAwal = $_POST['tglAwal'];
            $tglAkhir = $_POST['tglAkhir'];
            $data = $this->trans_status_shift_absensi_model->getShiftByPeriod($msuKode, $tglAwal, $tglAkhir);
            $optionShift = $this->getArrOptionShift($data);
        }
        $retval = array(
            'dataDropdownShift' => $optionShift
        );
        echo json_encode($retval);
    }

    function getPegawaiByUnit() {
		$post = $this->input->post();
        if (isset($post['idUnit']) || isset($post['statusPegawai'])) {
            $data = $this->trans_status_shift_absensi_model->getPegawaiByUnit($post);
            $optionPegawai = array(
                'dataPegawai' => $this->getArrOptionPegawai($data)
            );
            echo json_encode($optionPegawai);
        }
    }

    function loadDataShiftAbsensiByParams() {
        if (!empty($_POST['idPegawai'])) {
            $idPegawai = $_POST['idPegawai'];
            $tglAwal = $_POST['tglAwal'];
            $tglAkhir = $_POST['tglAkhir'];

            $arrDataShift = $this->provideDataStatusShift($idPegawai, $tglAwal, $tglAkhir);

            $dataGantiShift = $this->trans_status_shift_absensi_model->getDataGantiShift($idPegawai, $tglAwal, $tglAkhir);
            $arrDataGantiShift = $this->arrDataGantiShift($dataGantiShift);

            $dataAbsen = $this->trans_status_shift_absensi_model->getDataAbsen($idPegawai, $tglAwal, $tglAkhir);
            $arrDataAbsen = $this->arrDataAbsen($dataAbsen);

            $retval = array(
                'dataDetailShift' => $arrDataShift,
                'dataGantiShift' => $arrDataGantiShift,
                'dataAbsen' => $arrDataAbsen,
            );
            echo json_encode($retval);
        }
    }

    function loadDataStatusShift() {
        if (!empty($_POST['idPegawai'])) {
            $idPegawai = $_POST['idPegawai'];
            $tglAwal = $_POST['tglAwal'];
            $tglAkhir = $_POST['tglAkhir'];

            $arrDataShift = $this->provideDataStatusShift($idPegawai, $tglAwal, $tglAkhir);
            $retval = array(
                'dataDetailShift' => $arrDataShift
            );
            echo json_encode($retval);
        }
    }

    function provideDataStatusShift($idPegawai, $tglAwal, $tglAkhir) {
        $dataShift = $this->trans_status_shift_absensi_model->getDataStatusShift($idPegawai, $tglAwal, $tglAkhir);
        $arrDataShift = $this->arrDataShift($dataShift);

        return $arrDataShift;
    }

    function arrDataShift($data = NULL) {
        $arrDataShift = array();
        $noTblShift = 1;
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $arrDataShift[] = array(
                    'no' => $noTblShift++,
                    'idTrans' => $row->TSP_ID,
                    'kodePegawai' => $row->MPG_KODE,
                    'namaPegawai' => str_replace("'", "", $row->MPG_NAMA),
                    'shiftKode' => $row->RSK_KODE,
                    'shiftText' => $row->RSK_NAMA,
                    'tglAwal' => $row->TSP_TGL_AWAL,
                    'tglAkhir' => $row->TSP_TGL_AKHIR,
                    'deletedRow' => FALSE,
                    'newRow' => FALSE,
                    'updatedRow' => FALSE,
                    'allowDelete' => !empty($row->ALLOW_DELETE) ? TRUE : FALSE
                );
            }
        }
        return $arrDataShift;
    }

    function arrDataGantiShift($data = NULL) {
        $arrData = array();
        $noTblShift = 1;
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $arrData[] = array(
                    'no' => $noTblShift++,
                    'idTrans' => $row->TUSHIFT_ID,
                    'shiftTextLama' => $row->SHIFTTEXTLAMA,
                    'shiftKodeBaru' => $row->SHIFTKODEBARU,
                    'shiftTextBaru' => $row->SHIFTTEXTBARU,
                    'tglAwal' => $row->TGLAWAL,
                    'tglAkhir' => $row->TGLAKHIR,
                    'keterangan' => $row->TUSHIFT_KET_UBAH,
                    'userid' => $row->TUSHIFT_USERUPDATE,
                    'deletedRow' => FALSE,
                    'newRow' => FALSE
                );
            }
        }
        return $arrData;
    }

    function getAvailableShiftGroup() {
        if (!empty($_POST['idPegawai'])) {
            $idPegawai = $_POST['idPegawai'];
            $tglAwal = $_POST['tglAwal'];
            $tglAkhir = $_POST['tglAkhir'];

            $dataShift = $this->trans_status_shift_absensi_model->getDefaultShift($idPegawai, $tglAwal, $tglAkhir);
            $arrDataShift = array(
                'defaultShiftText' => !empty($dataShift->row()->RSK_NAMA) ? $dataShift->row()->RSK_NAMA : ''
            );

            echo json_encode($arrDataShift);
        }
    }

    function getHistoryShift() {
        if (!empty($_POST['idPegawai'])) {
            $idPegawai = $_POST['idPegawai'];
            $tglAwal = $_POST['tglAwal'];
            $tglAkhir = $_POST['tglAkhir'];

            $historyShift = $this->trans_status_shift_absensi_model->getDataGantiShift($idPegawai, $tglAwal, $tglAkhir);
            $arrDataShift = array(
                'historyShift' => $this->arrDataGantiShift($historyShift)
            );

            echo json_encode($arrDataShift);
        }
    }

    function arrDataAbsen($data = NULL) {
        $arrData = array();
        $noTblShift = 1;
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $arrData[] = array(
                    'no' => $noTblShift++,
                    'idTrans' => $row->TABPEG_ID,
                    'statusAbsensiKode' => $row->RSA_KODE,
                    'statusAbsensiText' => $row->RSA_NAMA,
                    'statusAbsensiIsCuti' => $row->RSA_IS_CUTI,
                    'tglAwal' => $row->TGLAWAL,
                    'tglAkhir' => $row->TGLAKHIR,
                    'keterangan' => $row->TABPEG_ALASAN,
                    'userid' => $row->TABPEG_USERUPDATE,
                    'deletedRow' => FALSE,
                    'newRow' => FALSE,
                    'isPegawaiOutsource' => $row->RSPG_IS_OUTSOURCHING,
                    'isAbsenSuratTugas' => !empty($row->DTTP_ID)? '1': '0'
                );
            }
        }
        return $arrData;
    }

    function loadDataAbsen() {
        if (!empty($_POST['idPegawai'])) {
            $idPegawai = $_POST['idPegawai'];
            $tglAwal = $_POST['periodeTanggalAwalAbsen'];
            $tglAkhir = $_POST['periodeTanggalAkhirAbsen'];

            $data = $this->trans_status_shift_absensi_model->getDataAbsen($idPegawai, $tglAwal, $tglAkhir);
            $arrData = $this->arrDataAbsen($data);
            $retval = array(
                'dataAbsen' => $arrData
            );
            echo json_encode($retval);
        }
    }

    public function simpanDetailShift() {
        $msg = "Parameter yg dikirim tidak valid.";

        if (!empty($_POST['dataDetailShift'])) {

            $data = $_POST['dataDetailShift'];
            $idPegawai = $_POST['idPegawai'];
            $emptyShiftDate = NULL;
            $arrData = array();

            for ($i = 0; $i < count($data); $i++) {
                if (empty($data[$i]['shiftKode'])) {
                    $emptyShiftDate = $data[$i]['tglAwal'];
                    break;
                }

                if (strtotime($data[$i]['tglAwal']) > strtotime($data[$i]['tglAkhir'])) {

                    $return = array(
                        'statusSimpan' => '0',
                        'dataDetailShift' => array(),
                        'msg' => "Tanggal awal (" . $data[$i]['tglAwal'] . ") tidak boleh lebih besar dari tanggal akhir (" . $data[$i]['tglAkhir'] . ")"
                    );
                    echo json_encode($return);

                    return FALSE;
                }

                $arrData[] = array(
                    'TSP_ID' => $data[$i]['idTrans'],
                    'MST_PEGAWAI_MPG_KODE' => $idPegawai,
                    'TRANS_SHIFT_RSK_KODE' => $data[$i]['shiftKode'],
                    'TSP_TGL_AWAL' => $data[$i]['tglAwal'],
                    'TSP_TGL_AKHIR' => $data[$i]['tglAkhir'],
                    'TSP_USERUPDATE' => $this->session->userdata('userid'),
                    'DELETEDROW' => $data[$i]['deletedRow'],
                    'NEWROW' => $data[$i]['newRow'],
                    'UPDATEDROW' => $data[$i]['updatedRow'],
                );
            }

            $isSukses = '0';
            if (empty($emptyShiftDate)) {

                $tanggalDuplikat = $this->trans_status_shift_absensi_model->dbCekTanggalDuplikat($arrData);
                if($tanggalDuplikat['status'] == TRUE) {

                    $return = array(
                        'statusSimpan' => '0',
                        'dataDetailShift' => array(),
                        'msg' => $tanggalDuplikat['msg']
                    );
                    echo json_encode($return);

                    return FALSE;
                }

                $insert = $this->trans_status_shift_absensi_model->insertDetailShift($arrData);
                if ($insert) {
                    $isSukses = '1';
                    $msg = "Data shift pegawai berhasil disimpan.";
                } else {
                    $msg = "Data shift pegawai belum disimpan. Mohon ulangi kembali";
                }

            } else {
                $msg = "Tidak dapat menyimpan data. Shift group pegawai pada tanggal <b>{$emptyShiftDate}</b> masih kosong.";
            }

            $this->log_activity('simpan transaksi detail shift', '', $this->session->userdata('username'), 'modul sdm: trans detail shift', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);

            $tglAwal = $_POST['tglAwal'];
            $tglAkhir = $_POST['tglAkhir'];
            $dataShift = $this->trans_status_shift_absensi_model->getDataStatusShift($idPegawai, $tglAwal, $tglAkhir);
            $arrDataShift = $this->arrDataShift($dataShift);

            $return = array(
                'statusSimpan' => $isSukses,
                'dataDetailShift' => $arrDataShift,
                'msg' => $msg
            );
            echo json_encode($return);
        }
    }

    function simpanGantiShift() {
        if (!empty($_POST)) {
            $aksi = $_POST['aksiGantiShift'];
            $idTrans = $_POST['idTransGantiShift'];
            $idPegawai = $_POST['idPegawaiGantiShift'];
            $shiftBaru = $_POST['shiftGantiShiftBaru'];
            $keterangan = $_POST['alasanGantiShift'];
            $tglAwal = $_POST['periodeTanggalAwalGantiShift'];
            $tglAkhir = $_POST['periodeTanggalAkhirGantiShift'];

            $overlap = FALSE;
            $statusAmbilCuti = FALSE;
            $tanggalAwalCuti = '';
            $tanggalAkhirCuti = '';			
            $isSukses = '0';

            $dataUbahShift = array(
                'TUSHIFT_ID' => $idTrans,
                'MST_PEGAWAI_MPG_KODE' => $idPegawai,
                'TUSHIFT_TGL_AWAL' => $tglAwal,
                'TUSHIFT_TGL_AKHIR' => $tglAkhir,
                'TUSHIFT_KET_UBAH' => $keterangan,
                'TUSHIFT_USERUPDATE' => $this->session->userdata('userid'),
                'REF_SHIFT_RSK_KODE' => $shiftBaru,
            );



            $logAksi = '';

            $dataCekGantiShift = $this->trans_status_shift_absensi_model->getDataCekUbahShift($idPegawai, $tglAwal, $tglAkhir, $aksi, $idTrans);
            if ($dataCekGantiShift->num_rows() > 0) {
                foreach ($dataCekGantiShift->result() as $row) {
                    if ($this->datesOverlap($tglAwal, $tglAkhir, $row->TUSHIFT_TGL_AWAL, $row->TUSHIFT_TGL_AKHIR)) {
                        $overlap = TRUE;
                        break;
                    }
                }
            }

                        // validasi membaca cuti ditiadakan atas kesepakatan diskusi sistem analis dan pj sdm pada tanggal 21-12-2018
			/*
			$arrParamsGetCuti = array(
				'kodePegawai' => $idPegawai,
				'tanggalAwal' => $tglAwal,
				'tanggalAkhir' => $tglAkhir
			);
                        
                        $dataCuti = $this->trans_status_shift_absensi_model->dbGetCuti($arrParamsGetCuti);
			if($dataCuti) {
				if($dataCuti->num_rows() > 0) {
					$statusAmbilCuti = TRUE;
					$rowCuti = $dataCuti->row();
					$tanggalAwalCuti = $rowCuti->TABPEG_TGL_AWAL;
					$tanggalAkhirCuti = $rowCuti->TABPEG_TGL_AKHIR;

				}
			}
                        * */
			
            if (!$overlap && !$statusAmbilCuti) {
                if ($aksi == 'create') {
                    $insert = $this->trans_status_shift_absensi_model->insertUbahShift($dataUbahShift);
                    if ($insert) {
                        $isSukses = '1';
                    }
                    $logAksi = 'tambah';
                } else if ($aksi == 'update') {
                    $update = $this->trans_status_shift_absensi_model->updateUbahShift($dataUbahShift);
                    if ($update) {
                        $isSukses = '1';
                    }
                    $logAksi = 'ubah';
                }
            }			

            $this->log_activity($logAksi . ' transaksi ubah shift', '', $this->session->userdata('username'), 'modul sdm: trans ubah shift', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);

            $dataGantiShift = $this->trans_status_shift_absensi_model->getDataGantiShift($idPegawai, $tglAwal, $tglAkhir);
            $arrDataGantiShift = $this->arrDataGantiShift($dataGantiShift);
            $retval = array(
                'status' => $isSukses,
				'dataCuti' => array(
					'statusAmbilCuti' => $statusAmbilCuti,
					'tanggalAwalCuti' => $tanggalAwalCuti,
					'tanggalAkhirCuti' => $tanggalAkhirCuti
				),				
                'overlapState' => $overlap,
                'dataGantiShift' => $arrDataGantiShift
            );
            echo json_encode($retval);
        }
    }

    public function getOptionStatusAbsen($data) {
        $option = '<option value="">...</option>';
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $row) {
                $option .= '<option value="' . $row->RSA_KODE . '" data-is-cuti="' . $row->RSA_IS_CUTI . '">' . $row->RSA_NAMA . '</option>';
            }
        }
        return $option;
    }

    function simpanDataAbsen() {
        if (!empty($_POST)) {
            $aksi = $_POST['aksiAbsen'];
            $idTrans = $_POST['idTransAbsen'];
            $idPegawai = $_POST['idPegawaiAbsen'];
            $tglAwal = $_POST['periodeTanggalAwalAbsen'];
            $tglAkhir = $_POST['periodeTanggalAkhirAbsen'];
            $statusAbsen = $_POST['statusAbsen'];
            $keterangan = $_POST['alasanAbsen'];

            $overlap = FALSE;
            $isSukses = '0';
            $dataAbsen = array(
                'TABPEG_ID' => $idTrans,
                'MST_PEGAWAI_MPG_KODE' => $idPegawai,
                'TABPEG_TGL_AWAL' => $tglAwal,
                'TABPEG_TGL_AKHIR' => $tglAkhir,
                'REF_STATUS_ABSEN_RSA_KODE' => $statusAbsen,
                'TABPEG_NOURUT_CUTI' => NULL,
                'TABPEG_ALASAN' => $keterangan,
                'TABPEG_SISA_CUTI' => NULL,
                'TPBYR_USERINSERT' => $this->session->userdata('userid'),
                'TABPEG_ISBATAL' => NULL,
                'TABPEG_RALS_KODE' => NULL,
                'TABPEG_KET_BATAL' => NULL,
                'TABPEG_BATALDATE' => NULL,
                'TABPEG_USERBATAL' => NULL,
                'TABPEG_USERUPDATE' => $this->session->userdata('userid'),
            );

            $logAksi = '';
            $dataCekAbsen = $this->trans_status_shift_absensi_model->getDataCekAbsen($idPegawai, $tglAwal, $tglAkhir, $aksi, $idTrans);
            if ($dataCekAbsen->num_rows() > 0) {
                foreach ($dataCekAbsen->result() as $row) {
                    if ($this->datesOverlap($tglAwal, $tglAkhir, $row->TABPEG_TGL_AWAL, $row->TABPEG_TGL_AKHIR)) {
                        $overlap = TRUE;
                        break;
                    }
                }
            }

            $msg = "Data absen belum disimpan. Mohon ulangi kembali.";
            if (!$overlap) {

                $arrParamsGetCuti = array(
                    'kodePegawai' => $idPegawai,
                    'tanggalHistory' => TRUE,
                    'tanggalAwalHistory' => $tglAwal,
                    'tanggalAkhirHistory' => $tglAkhir,
                    'getDataAktif' => TRUE,
                );

                $this->load->model('sdm/trans_pengajuan_cuti_model');
                $dataCuti = $this->trans_pengajuan_cuti_model->dbGetAllDataRiwayatPengajuanCutiPerPegawai($arrParamsGetCuti);
                if($dataCuti->num_rows() > 0) {
                    $strTglCuti = "";
                    $totalRows = $dataCuti->num_rows();
                    foreach ($dataCuti->result() as $key => $row) {
                        $strTglCuti .= $row->TANGGAL_MULAI . ' s.d. ' . $row->TANGGAL_SELESAI;
                        if($key < ($totalRows-1)) {
                            $strTglCuti .= "; ";
                        }
                    }

                    $msg = "Terdapat tanggal yang beririsan dengan pengajuan cuti: ($strTglCuti) <br><b>Data absen/ketidakhadiran tidak disimpan.</b>";
                    $retval = array(
                        'status' => '0',
                        'msg' => $msg,
                        'dataAbsen' => array()
                    );
                    echo json_encode($retval);

                    return false;

                }

                if ($aksi == 'create') {
                    $insert = $this->trans_status_shift_absensi_model->insertDataAbsen($dataAbsen);
                    if ($insert) {
                        $isSukses = '1';
                        $msg = "Data absen berhasil disimpan.";
                    }
                    $logAksi = 'tambah';
                } else if ($aksi == 'update') {
                    $update = $this->trans_status_shift_absensi_model->updateDataAbsen($dataAbsen);
                    if ($update) {
                        $isSukses = '1';
                        $msg = "Data absen berhasil diubah.";
                    }
                    $logAksi = 'ubah';
                }
            } else {
                $msg = "Terdapat tanggal yang beririsan. Data absen tidak disimpan.";
            }

            $this->log_activity($logAksi . ' transaksi absensi', '', $this->session->userdata('username'), 'modul sdm: trans absensi', 'sdm', $_SERVER['REMOTE_ADDR'], $isSukses);
            $data = $this->trans_status_shift_absensi_model->getDataAbsen($idPegawai, $tglAwal, $tglAkhir);
            $arrData = $this->arrDataAbsen($data);
            $retval = array(
                'status' => $isSukses,
                'msg' => $msg,
                'dataAbsen' => $arrData
            );
            echo json_encode($retval);
        }
    }

    function removeDetailShiftRow() {
        $response = array(
            'status' => false,
            'msg' => 'Parameter yang dikirim tidak valid.'
        );

        if (!empty($_POST['idTrans'])) {
            $idTrans = $_POST['idTrans'];

            $cekCuti = $this->trans_status_shift_absensi_model->dbCekPengajuanCutiByParams($_POST);
            if($cekCuti->num_rows() > 0) {
                $rowCekCuti = $cekCuti->row();
                $jmlPengajuanCuti = $rowCekCuti->JML_PENGAJUAN_CUTI;
                $tglAwalShift = $rowCekCuti->TSP_TGL_AWAL;
                $tglAkhirShift = $rowCekCuti->TSP_TGL_AKHIR;

                if($jmlPengajuanCuti > 0) {
                    $response['msg'] = "Terdapat pengajuan cuti pada antara tanggal $tglAwalShift s.d. $tglAkhirShift. <br>Batalkan pengajuan cuti lebih dahulu untuk dapat menghapus shift.";
                    echo json_encode($response);
                    return false;
                }

            }
            $delete = $this->trans_status_shift_absensi_model->deleteDetailShiftRow($idTrans);

            $response = array(
                'status' => $delete ? '1' : '0',
                'msg' => $delete? "Shift berhasil dihapus.": "Terjadi kesalahan saat menghapus shift. Mohon ulangi kembali."
            );

            echo json_encode($response);
        }
    }

    function removeGantiShiftRow() {
        if (!empty($_POST['idTrans'])) {
            $idTrans = $_POST['idTrans'];

            $delete = $this->trans_status_shift_absensi_model->deleteHistoryGantiShift($idTrans);

            $retVal = array(
                'status' => $delete ? '1' : '0'
            );

            echo json_encode($retVal);
        }
    }

    function removeAbsenRow() {
        if (!empty($_POST['idTrans'])) {
            $idTrans = $_POST['idTrans'];

            $delete = $this->trans_status_shift_absensi_model->deleteHistoryAbsen($idTrans);

            $retVal = array(
                'status' => $delete ? '1' : '0'
            );

            echo json_encode($retVal);
        }
    }

    function lessOrEqualToDate($tgl, $tglLimit) {
        $tglArr = explode("-", $tgl);
        $tglLimitArr = explode("-", $tglLimit);
        $tglInput = $tglArr[2] + $tglArr[1] + $tglArr[0];
        $limitDate = $tglLimitArr[2] + $tglLimitArr[1] + $tglLimitArr[0];

        return($tglInput <= $limitDate);
    }

    function dateDiff($tglAwal, $tglAkhir) {
        $arrTglAwal = explode("-", $tglAwal);
        $arrTglAkhir = explode("-", $tglAkhir);

        $tgl1 = mktime(0, 0, 0, $arrTglAwal[1], $arrTglAwal[0], $arrTglAwal[2]);
        $tgl2 = mktime(0, 0, 0, $arrTglAkhir[1], $arrTglAkhir[0], $arrTglAkhir[2]);
        $interval = ($tgl2 - $tgl1) / (3600 * 24);

        // returns numberofdays
        return $interval;
    }

    function nextDayShift($tgl, $jumlahHari) {
        // $tgl format: DD-MM-YYYY
        $arrTgl = explode("-", $tgl);

        return date("d-m-Y", mktime(0, 0, 0, $arrTgl[1], $arrTgl[0] + $jumlahHari, $arrTgl[2]));
    }

    function genShiftTable() {
        $arrTableData = $_POST['dataTambahDetailShift'];
        $currentEditedRowIndex = $_POST['currentEditedRowIndex'];
        $tglAwal = $_POST['tglAwal'];
        $jumlahHari = $_POST['jumlahHari'];
        $rangeTglAkhir = $_POST['rangeTglAkhir'];

        // get all rows of data before current row
        array_splice($arrTableData, $currentEditedRowIndex);

        $tglAkhir = $this->nextDayShift($tglAwal, $jumlahHari);

        $selisihHari = $this->dateDiff($tglAkhir, $rangeTglAkhir);
        //$newDateStart = $this->nextDayShift($tglAkhir, 2);
        $tmpNextDate = $this->nextDayShift($tglAwal, $jumlahHari - 1);
        for ($i = 0; $i <= $selisihHari + 1; $i++) {
            if ($i == 0) {
                $isiHari = $jumlahHari;
                $startDate = $tglAwal;
                $endDate = $this->nextDayShift($tglAwal, $jumlahHari - 1);
            } else {
                $isiHari = 1;
                $startDate = $tmpNextDate;
                $endDate = $tmpNextDate;
            }

            $tmpNextDate = $this->nextDayShift($endDate, 1);

            $arrTableData[] = array(
                'jumlahHari' => $isiHari,
                'shiftKode' => null,
                'shiftText' => null,
                'tglAwal' => $startDate,
                'tglAkhir' => $endDate,
                'aksi' => '',
                'newRow' => false,
                'deletedRow' => false
            );
        }

        echo json_encode($arrTableData);
    }

    function saveTambahDetail() {
        $tglAwalPeriode = $_POST['tglAwal'];
        $tglAkhirPeriode = $_POST['tglAkhir'];
        $kodePegawai = $_POST['kodePegawai'];
        $namaPegawai = $_POST['namaPegawai'];
        $dataTambahDetailShift = !empty($_POST['dataTambahDetailShift']) ? $_POST['dataTambahDetailShift'] : array();
        $dataDetailShift = $this->provideDataStatusShift($kodePegawai, $tglAwalPeriode, $tglAkhirPeriode);
        $overlap = FALSE;
        $statusAmbilCuti = FALSE;
        $tanggalAwalCuti = '';
        $tanggalAkhirCuti = '';
        $rownum = 0;

        $i = 0;
        do {
            for ($j = 0; $j < count($dataTambahDetailShift); $j++) {
                $dataTambahDetailShift[$j]['idTrans'] = '';
                $dataTambahDetailShift[$j]['kodePegawai'] = $kodePegawai;
                $dataTambahDetailShift[$j]['namaPegawai'] = $namaPegawai;
                $dataTambahDetailShift[$j]['newRow'] = TRUE;
                $dataTambahDetailShift[$j]['deletedRow'] = FALSE;
                $dataTambahDetailShift[$j]['updatedRow'] = FALSE;

                if (count($dataDetailShift) > 0) {
                    $tglAwalTambah = $dataTambahDetailShift[$j]['tglAwal'];
                    $tglAkhirTambah = $dataTambahDetailShift[$j]['tglAkhir'];

                    $tglAwalDetail = $dataDetailShift[$i]['tglAwal'];
                    $tglAkhirDetail = $dataDetailShift[$i]['tglAkhir'];

                    // check dates overlap
                    if ($this->datesOverlap($tglAwalTambah, $tglAkhirTambah, $tglAwalDetail, $tglAkhirDetail)) {
                        $overlap = TRUE;
                        $rownum = $j;
                        break;

                        /*
                         * VALIDASI HANYA SAMPAI TANGGAL -> ATAS PERMINTAAN MBAK INDRI TGL 27-04-2015
                         * KARENA SATU PEGAWAI TIDAK BOLEH MEMILIKI 2 KALI SHIFT ATAU LEBIH DALAM SEHARI
                         *
                          $jamMulaiTambah = 0;
                          $jamSelesaiTambah = 0;
                          $rowTambahShift = $this->trans_status_shift_absensi_model->getJamMulaiSelesaiByShiftKode($tglAwalTambah, $tglAkhirTambah, $dataTambahDetailShift[$j]['shiftKode']);
                          if($rowTambahShift->num_rows() > 0) {
                          $getRowTambahShift = $rowTambahShift->row();
                          $jamMulaiTambah = $getRowTambahShift->JAM_MULAI;
                          $jamSelesaiTambah = $getRowTambahShift->JAM_SELESAI;
                          }

                          $jamMulaiExist = 0;
                          $jamSelesaiExist= 0;
                          $rowExistShift = $this->trans_status_shift_absensi_model->getJamMulaiSelesaiByShiftKode($tglAwalDetail, $tglAkhirDetail, $dataDetailShift[$i]['shiftKode']);
                          if($rowExistShift->num_rows() > 0) {
                          $getRowExistShift = $rowExistShift->row();
                          $jamMulaiExist = $getRowExistShift->JAM_MULAI;
                          $jamSelesaiExist = $getRowExistShift->JAM_SELESAI;
                          }

                          // added time overlap checking
                          if($this->numberOverlap($jamMulaiTambah, $jamSelesaiTambah, $jamMulaiExist, $jamSelesaiExist)) {
                          $overlap = TRUE;
                          $rownum = $j;
                          break;
                          } */
                    }
					
					$arrParamsGetCuti = array(
						'kodePegawai' => $kodePegawai,
						'tanggalAwal' => $tglAwalTambah,
						'tanggalAkhir' => $tglAkhirTambah
					);
					$dataCuti = $this->trans_status_shift_absensi_model->dbGetCuti($arrParamsGetCuti);
					if($dataCuti) {
						if($dataCuti->num_rows() > 0) {
							$statusAmbilCuti = TRUE;
							$rowCuti = $dataCuti->row();
							$tanggalAwalCuti = $rowCuti->TABPEG_TGL_AWAL;
							$tanggalAkhirCuti = $rowCuti->TABPEG_TGL_AKHIR;
							break;
							
						}
					}
                }
            }
            $i++;
        } while ($i < count($dataDetailShift));


        $retval = array(
            'overlapState' => $overlap,
            'dataCuti' => array(
				'statusAmbilCuti' => $statusAmbilCuti,
				'tanggalAwalCuti' => $tanggalAwalCuti,
				'tanggalAkhirCuti' => $tanggalAkhirCuti
			),
            'dataDetailShift' => array_merge((array) $dataDetailShift, (array) $dataTambahDetailShift)
        );

        echo json_encode($retval);
    }

    function datesOverlap($startDate1, $endDate1, $startDate2, $endDate2) {
        // date format from params DD-MM-YYYY
        $arrStartDate1 = explode("-", $startDate1);
        $arrEndDate1 = explode("-", $endDate1);
        $arrStartDate2 = explode("-", $startDate2);
        $arrEndDate2 = explode("-", $endDate2);

        $startOne = $arrStartDate1[2] . $arrStartDate1[1] . $arrStartDate1[0];
        $startTwo = $arrStartDate2[2] . $arrStartDate2[1] . $arrStartDate2[0];

        $endOne = $arrEndDate1[2] . $arrEndDate1[1] . $arrEndDate1[0];
        $endTwo = $arrEndDate2[2] . $arrEndDate2[1] . $arrEndDate2[0];

        if ($startOne <= $endTwo && $endOne >= $startTwo) { //If the dates overlap
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function numberOverlap($startOne, $endOne, $startTwo, $endTwo) {

        if ($startOne <= $endTwo && $endOne >= $startTwo) { //If the dates overlap
            return TRUE;
        } else {
            return FALSE;
        }
    }

    public function loadInfoShift() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid.',
            'data' => array()
        );
        $post = $this->input->post();

        if(!empty($post['kodeShift'])) {
            
            $data = $this->trans_status_shift_absensi_model->dbGetDataShiftHari($post);
            if($data->num_rows() > 0) {
                $response['data'] = $data->result_array();
                $response['status'] = TRUE;
                $response['msg'] = '';
            } else {
                $response['msg'] = 'Tidak ada data detail shift yang ditemukan.';
            }
        }

        echo json_encode($response);
    }

}

/*
 * End of file trans_status_shift_absensi.php
 * Location: /application/modules/sdm/controllers
 */