<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Trans_surat_tugas extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('Pdf');
        $this->load->helper(
                array('diklat_diklit_helper', 'application_helper', 'sdm_helper', 'anggaran_helper', 'url_helper', 'all_registrasi_helper')
        );

        $model = array('sdm/trans_surat_tugas_model');
        $this->load->model($model);
        // $this->menu['top_menu'] = TRUE;
        $this->data['forbiddenChar'] = array("(", ")", ",", ".", "/", " ");
    }

    public function index() {
        $data['username'] = $this->session->userdata('username');
        $data['dataDropdownMstBidangPelatihan'] = getMstBidangPelatihanTreeHelper();
        // $this->menu['active'] = 3;
        $this->render('sdm/view_trans_surat_tugas', $data, $this->menu, FALSE);
    }

    public function listPegawaiPelatihanAktif() {
        $response = array(
            'data' => array(),
            'msg' => 'Kriteria pencarian harap diisi.'
        );

        if (!empty($_POST['namaCariDataPegawai'])) {
            $data = $this->trans_surat_tugas_model->getDataPegawaiPelatihanAktifByParams($_POST);

            if ($data->num_rows() > 0) {
                $response['msg'] = '';
                $response['data'] = $data->result_array();
            }
        } else {
            $response['msg'] = 'Tidak ada data ditemukan. Silakan coba dengan kriteria pencarian yang lain.';
        }

        echo json_encode($response);
    }

    /*
     * trans surat tugas
     */

    public function loadDataListSuratTugas() {
        $response = array(
            'data' => array(),
            'msg' => 'Parameter yang dikirimkan tidak valid.'
        );

        $postData = $this->input->post();

        if (!empty($postData)) {
            $response['msg'] = 'Tidak ada data untuk ditampilkan.';

            $data = $this->trans_surat_tugas_model->dbGetDataSuratTugasByParams($postData);

            if ($data) {
                $response['data'] = $data->result_array();
                $response['msg'] = '';
            }
        }

        echo json_encode($response);
    }

    public function saveSuratTugas() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Tidak ada data untuk disimpan'
        );

        $postData = $this->input->post();

        if (!empty($postData) && !empty($postData['suratTugas']['noSuratTugas'])) {
            $arrParamSuratTugas = $postData['suratTugas'];
            $save = $this->trans_surat_tugas_model->dbSaveSuratTugas($postData);
            $response = $save;
        } else {
            $response = array(
                'status' => FALSE,
                'msg' => 'Isi dulu nomor surat tugas'
            );
        }
        echo json_encode($response);
    }

    public function saveUploadIJazah() {
        $response = array('status' => FALSE, 'msg' => 'Tidak ada data untuk disimpan');

        $postData = $this->input->post();

        foreach ($_FILES as $key => $value) {
            $postData[$key]['idSuratTugas'] = $postData['hiddenTrIdSuratTugasPegawaii'];
            if (!empty($_FILES[$key]['tmp_name']['filePelatihan'])) {
                $dataServer = getSettingFileSharingServer('upload_ijazah_pelatihan');
                if ($dataServer) {
                    $file = $_FILES[$key];
                    $tmpFile = $file['tmp_name']['filePelatihan'];
                    $milliseconds = round(microtime(TRUE) * 1000);
                    $fileType = $this->getFileType($file['name']['filePelatihan']);
                    $namaBaru = str_replace($this->data['forbiddenChar'], "", strtolower($file['name']['filePelatihan']));
                    $fileName = $milliseconds . '_' . str_replace(" ", "_", $namaBaru) . '.' . $fileType;

                    $putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);
                    if ($putFile['status']) {
                        $statusSimpanFile = TRUE;
                        $response['msg'] = 'Data dokumen dan file berhasil disimpan.';
                        $postData[$key]['namaFile'] = $fileName;
                    } else {
                        $response['msg'] = $putFile['message'];

                        echo json_encode($response);
                        return FALSE;
                    }
                } else {
                    $response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

                    echo json_encode($response);
                    return FALSE;
                }
            }
        }

        unset($postData['hiddenTrIdSuratTugasPegawaii']);

        if (!empty($postData)) {
            $save = $this->trans_surat_tugas_model->dbUploadIjazah($postData);
            $response = $save;
        }
        echo json_encode($response);
    }

    public function lihatSertifikat() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid.',
            'mediaType' => '',
            'src' => '',
        );
        $post = $this->input->get();
        foreach ($post as $key => $value) {
            $explodeIdx = explode('_', $key);
        }
        $postData['idSuratTugas'] = $explodeIdx[1];
        $postData['idPegawai'] = $explodeIdx[3];
        if (!empty($postData)) {
            $data = $this->trans_surat_tugas_model->getFilex($postData);
            if ($data) {
                $namaFile = $data['FILEX'];
                if ($namaFile) {
                    $mediaType = $this->getMediaType($namaFile);
                    $response['mediaType'] = $mediaType;
                    $content = @getContentFileServer('upload_ijazah_pelatihan', $namaFile, 'Content-Type: ' . $mediaType);
                    $response['status'] = TRUE;
                    $response['msg'] = '';
                    if (!$content) {
                        $response['msg'] = 'File tidak ditemukan.';
                        echo $response['msg'];
                    }
                } else {
                    $response['msg'] = 'Belum ada file yang di<i>upload.<i>';
                    echo $response['msg'];
                }
            } else {
                $response['msg'] = 'Data transaksi tidak ditemukan berdasarkan parameter yang dikirimkan.';
                echo $response['msg'];
            }
        }
    }

    public function saveSelesai() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Tidak ada data untuk disimpan'
        );

        $postData = $this->input->post('trId');
        // print_r($postData); die();

        if (!empty($postData)) {

            $save = $this->trans_surat_tugas_model->dbSaveSelesai($postData);

            if ($save) {
                $response['status'] = TRUE;
                $response['msg'] = 'Data berhasil disimpan';
            } else {
                $response['msg'] = 'Terjadi kesalahan saat memproses transaksi. Data belum disimpan!';
            }
        }

        echo json_encode($response);
    }

    public function loadDataPelatihan() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid',
            'data' => array()
        );

        $postData = $this->input->post();

        if (!empty($postData['pelatihan'])) {

            $arrParamPelatihan = $postData['pelatihan'];
            $jenisPelatihan = $postData['suratTugas']['jenisSuratTugas'];

            $data = $this->trans_surat_tugas_model->dbGetDataPelatihan($arrParamPelatihan, $jenisPelatihan);

            if ($data->num_rows() > 0) {
                $response['status'] = TRUE;
                $response['msg'] = "";
                $response['data'] = $data->result_array();
            } else {
                $response['msg'] = "Tidak ada data yang sesuai dengan kriteria pencarian.";
            }
        }

        echo json_encode($response);
    }

    public function loadDataSuratTugasByTransId() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid',
            'data' => array()
        );
        $postData = $this->input->post();

        if (!empty($postData['trIdSuratTugas'])) {
            $trIdSuratTugas = $postData['trIdSuratTugas'];
            $data = $this->trans_surat_tugas_model->dbGetDataDetailSuratTugasByTransId($trIdSuratTugas);

            if ($data) {
                $response['status'] = TRUE;
                $response['msg'] = '';
                $response['data'] = $data->row_array();
            } else {
                $response['msg'] = 'Data transaksi tidak dapat ditemukan!';
            }
        }

        echo json_encode($response);
    }

    public function loadDataPegawaiSuratTugas() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $tipe = '2';

        $postData = $this->input->post();

        // print_r($postData); die;

        if (!empty($postData['hiddenTrIdSuratTugasPegawai'])) {
            $trIdSuratTugas = $postData['hiddenTrIdSuratTugasPegawai'];

            // $data = $this->trans_surat_tugas_model->dbGetDataPegawaiSuratTugas($trIdSuratTugas, $tipe);
            $data = $this->trans_surat_tugas_model->dbGetDataPegawaiSuratTugasAllStatusPeg($trIdSuratTugas, $tipe);

            if ($data) {
                $response['status'] = TRUE;
                $response['msg'] = '';
                $response['data'] = $data->result_array();
            } else {
                $response['msg'] = 'Tidak ada data pegawai untuk ditampilkan';
            }
        }

        echo json_encode($response);
    }


    public function loadDataPegawaiSuratTugasChange() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $tipe = '1';

        $postData = $this->input->post();

        // print_r($postData); die;

        if (!empty($postData['hiddenTrIdSuratTugasPegawai'])) {
            $trIdSuratTugas = $postData['hiddenTrIdSuratTugasPegawai'];

            $data = $this->trans_surat_tugas_model->dbGetDataPegawaiSuratTugas($trIdSuratTugas, $tipe);

            if ($data) {
                $response['status'] = TRUE;
                $response['msg'] = '';
                $response['data'] = $data->result_array();
            } else {
                $response['msg'] = 'Tidak ada data pegawai untuk ditampilkan';
            }
        }

        echo json_encode($response);
    }

    public function listPegawai() {
        $response = array(
            'data' => array(),
            'msg' => 'Kriteria pencarian harap diisi.'
        );

        $postData = $this->input->post();
        if (!empty($postData['hiddenTrIdSuratTugas'])) {
            $data = $this->trans_surat_tugas_model->getDataPegawaiAktifBySPJ($postData);
            if ($data->num_rows() > 0) {
                $response['msg'] = '';
                $response['data'] = $data->result_array();
            }
        } else {
            $response['msg'] = 'Tidak ada data ditemukan. Silakan coba dengan kriteria pencarian yang lain.';
        }

        echo json_encode($response);
    }

    public function listPegawaiAktif() {
        $response = array(
            'data' => array(),
            'msg' => 'Kriteria pencarian harap diisi.'
        );

        $postData = $this->input->post();

        if (!empty($postData['namaCariDataPegawai']) || !empty($postData['nipCariDataPegawai']) || !empty($postData['satkerCariDataPegawai'])) {

            $data = $this->trans_surat_tugas_model->getDataPegawaiAktifByParams($postData);

            if ($data->num_rows() > 0) {
                $response['msg'] = '';
                $response['data'] = $data->result_array();
            }
        } else {
            $response['msg'] = 'Tidak ada data ditemukan. Silakan coba dengan kriteria pencarian yang lain.';
        }

        echo json_encode($response);
    }

    public function savePegawaiSuratTugas() {
        $response = array(
            'status' => TRUE,
            'msg' => 'Parameter yang dikirimkan tidak valid!',
            'data' => array()
        );
        $postData = $this->input->post();
        $isStatus = '1';
        if (isset($postData['participan'])) {
            $isStatus = '0';
            foreach ($postData['dataPegawai'] as $key => $value) {
                if (isset($value['IS_EDIT1']) && $value['IS_EDIT1'] == '1') {
                    $isStatus = '1';
                } else if (isset($value['IS_EDIT2']) && $value['IS_EDIT2'] == '1') {
                    $isStatus = '1';
                } else {
                    $isStatus = '0';
                    break;
                }
            }
        }

        if ($isStatus == '1') {
            if (!empty($postData['trIdSuratTugasPegawai']) && !empty($postData['dataPegawai'])) {
                $trIdSuratTugasPegawai = $postData['trIdSuratTugasPegawai'];
                $dataPegawai = $postData['dataPegawai'];
                $save = $this->trans_surat_tugas_model->dbSavePegawaiSuratTugas($trIdSuratTugasPegawai, $dataPegawai);
                if ($save) {
                    $response['status'] = TRUE;
                    $response['msg'] = '';
                } else {
                    $response['msg'] = 'Terjadi kesalahan saat proses transaksi. Data belum disimpan!';
                }
            }
        } else {
            $response['status'] = FALSE;
            $response['msg'] = 'harap isi status kepesertaan!';
        }

        echo json_encode($response);
    }

    public function hapusPegawaiSuratTugas() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid!'
        );

        $postData = $this->input->post();

        if (!empty($postData['idPegawai'])) {
            //ojo dihapus ndak tambah edan
            $dataPembayaran = $this->trans_surat_tugas_model->dbGetDataPembayaran($postData);
            if(empty($dataPembayaran)){
                $hapus = $this->trans_surat_tugas_model->dbDeletePegawaiSuratTugas($postData);
                if ($hapus) {
                    $response['status'] = TRUE;
                    $response['msg'] = "Data berhasil dihapus";
                } else {
                    $response['msg'] = "Terjadi kesalahan saat proses transaksi. Data belum dihapus!";
                }
            }
            else{
                $response['msg'] = "Peserta Sudah Ada RAB, Tidak Bisa Dihapus!";
            }
        }

        echo json_encode($response);
    }

    public function hapusSuratTugas() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid!'
        );

        $postData = $this->input->post();

        if (!empty($postData['hiddenIdHapus'])) {

            $hapus = $this->trans_surat_tugas_model->dbDeleteSuratTugas($postData);
            if ($hapus) {
                $response['status'] = TRUE;
                $response['msg'] = "Data berhasil dihapus";
            } else {
                $response['msg'] = "Terjadi kesalahan saat proses transaksi. Data belum dihapus!";
            }
        }

        echo json_encode($response);
    }

    function cetakSuratTugasPdf() {
        if (!empty($_GET['trId'])) {
            $explode = explode('_', $_GET['trId']);
            $trIdSuratTugas = $explode[0];
            $tipe = '1';

            // SELECT DATA
            $surat = $this->trans_surat_tugas_model->dbGetDataDetailSuratTugasByTransId($trIdSuratTugas);
            $pelatihan = $this->trans_surat_tugas_model->dbGetPelatihanCetak($trIdSuratTugas);
            // $pegawai = $this->trans_surat_tugas_model->dbGetDataPegawaiSuratTugas($trIdSuratTugas, $tipe);
            $pegawai = $this->trans_surat_tugas_model->dbGetDataPegawaiSuratTugasAllStatusPeg($trIdSuratTugas, $tipe);

            if ($surat->num_rows() > 0 && $pegawai->num_rows() > 0) {

                $variable = $surat->row_array();

                $data['dataSuratTugas'] = $surat->row_array();
                $data['dataPegawai'] = $pegawai;
                $data['isDarwito'] = $variable['tanda_tangan_instalasi'];

                $data['dataTandaTanganUnit'] = $this->trans_surat_tugas_model->dbGetUnitKa($surat->row()->tanda_tangan_instalasi);
                $data['dataTembusanSuratTugas'] = $this->trans_surat_tugas_model->dbGetTembusanSuratTugas($trIdSuratTugas);
                $data['rekamKehadiran'] = $surat->row()->rekamKehadiran;
                $data['revisiTanggal'] = $explode[1];

                $isPelatihan = $this->trans_surat_tugas_model->isPelatihanRefJenisSuratTugas($surat->row()->jenis_surat_tugas_kode);
                $isSuratIjin = $surat->row_array();
                $isSuratIjinX = $isSuratIjin['jenisSuratTugas'];
                $alokasi = $isSuratIjin['alokasiBiaya'];
                if ($alokasi == '4') {
                    $template['templateContent'] = $this->load->view('view_template_cetak_surat_tugas_undangan', $data, TRUE);
                } else {
                    if ($isPelatihan) {
                        $data['dataPelatihan'] = $pelatihan->row_array();
                        $template['templateContent'] = $this->load->view('view_template_cetak_surat_tugas_pelatihan', $data, TRUE);
                    } else {
                        if ($isSuratIjinX == 1) {
                            $template['templateContent'] = $this->load->view('view_template_cetak_surat_ijin_undangan', $data, TRUE);
                        } else {
                            $template['templateContent'] = $this->load->view('view_template_cetak_surat_tugas_undangan', $data, TRUE);
                        }
                    }
                }
                $this->load->view('sdm/view_pdf_surat_tugas', $template);
            } else {
                echo 'Data Kosong';
            }
        }
    }

    function existTembusanSuratTugas() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid!'
        );

        $postData = $this->input->post();

        if (!empty($postData['trIdSuratTugas'])) {
            $trIdSuratTugas = $postData['trIdSuratTugas'];
            $dataTembusanSuratTugas = $this->trans_surat_tugas_model->dbGetTembusanSuratTugas($trIdSuratTugas);

            if ($dataTembusanSuratTugas->num_rows() > 0) {
                $response['status'] = TRUE;
                $response['msg'] = 'Ok';
            } else {
                $response['msg'] = 'Mohon isi tembusan surat.';
            }
        }

        echo json_encode($response);
    }

    function simpanTembusanSuratTugas() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid!'
        );

        $postData = $this->input->post();

        if (!empty($postData['trIdSuratTugas'])) {
            $trIdSuratTugas = $postData['trIdSuratTugas'];

            if (!empty($postData['arrSatker'])) {
                $arrSatker = $postData['arrSatker'];

                $simpan = $this->trans_surat_tugas_model->dbSimpanTembusanSuratTugas($trIdSuratTugas, $arrSatker);

                if ($simpan) {
                    $response['status'] = TRUE;
                    $response['msg'] = 'Data tembusan berhasil disimpan';
                } else {
                    $response['msg'] = 'Terjadi kesalahan saat proses penyimpanan. Data belum disimpan!';
                }
            } else {
                $response['msg'] = 'Tidak ada data untuk disimpan.';
            }
        }
        echo json_encode($response);
    }

    public function cetak_data_excel() {
        if (isset($_GET)) {
            $params = array();
            if (!empty($_GET['chkNoSuratFilterCetakSurat'])) {
                $params['chkNoSuratFilterCetakSurat'] = $_GET['chkNoSuratFilterCetakSurat'];
                $params['noSuratFilterCetakSurat'] = $_GET['noSuratFilterCetakSurat'];
            }

            if (!empty($_GET['chkPerihalFilterCetakSurat'])) {
                $params['chkPerihalFilterCetakSurat'] = $_GET['chkPerihalFilterCetakSurat'];
                $params['perihalFilterCetakSurat'] = $_GET['perihalFilterCetakSurat'];
            }


            if (!empty($_GET['chkJenisSuratTugas'])) {
                $params['chkJenisSuratTugas'] = $_GET['chkJenisSuratTugas'];
                $params['filterJenisSuratTugas'] = $_GET['filterJenisSuratTugas'];
            }

            if (!empty($_GET['chkNamaPegawaiFilterCetakSurat'])) {
                $params['chkNamaPegawaiFilterCetakSurat'] = $_GET['chkNamaPegawaiFilterCetakSurat'];
                $params['namaPegawaiFilterCetakSurat'] = $_GET['namaPegawaiFilterCetakSurat'];
            }

            if (!empty($_GET['chkAlokasiBiaya'])) {
                $params['chkAlokasiBiaya'] = $_GET['chkAlokasiBiaya'];
                $params['filterAlokasiBIaya'] = $_GET['filterAlokasiBIaya'];
            }


            if (!empty($_GET['chkTanggalFilterCetakSurat'])) {
                $params['chkTanggalFilterCetakSurat'] = $_GET['chkTanggalFilterCetakSurat'];
                $params['tanggalAwalFilterCetakSurat'] = $_GET['tanggalAwalFilterCetakSurat'];
                $params['tanggalAkhirFilterCetakSurat'] = $_GET['tanggalAkhirFilterCetakSurat'];
            }

            if (!empty($_GET['chkTanggalFilterPelaksanaanSurat'])) {
                $params['chkTanggalFilterPelaksanaanSurat'] = $_GET['chkTanggalFilterPelaksanaanSurat'];
                $params['tanggalAwalFilterPelaksanaanSurat'] = $_GET['tanggalAwalFilterPelaksanaanSurat'];
                $params['tanggalAkhirFilterPelaksanaanSurat'] = $_GET['tanggalAkhirFilterPelaksanaanSurat'];
            }

            $params['hiddenTipe'] = $_GET['hiddenTipe'];

            $filename = "SURAT_TUGAS.xls";

            $arr = array();
            $dataLaporan = array();
            $count = 0;

            $data = $this->trans_surat_tugas_model->dbGetDataSuratTugasByParams($params);

            if ($data) {
                if ($params['hiddenTipe'] == '2') {
                    $i = 0;
                    foreach ($data->result() as $row) {
                        $i++;
                        $arr[] = array(
                            'no_surat_tugas' => $row->no_surat_tugas,
                            'jenis_surat_tugas' => $row->jenis_surat_tugas,
                            'perihal_surat_tugas' => $row->perihal_surat_tugas,
                            'tanggal_surat_tugas' => $row->tanggal_surat_tugas,
                            'tanggal_order' => $row->tanggal_order,
                            'tanggal_selesai' => $row->tanggal_selesai,
                            'waktuTempuh' => $row->waktuTempuh,
                            'zenis' => $row->zenis,
                            'alokasi' => $row->alokasi,
                            'peserta' => $row->peserta_nama
                        );
                    }
                } else {
                    $i = 0;
                    foreach ($data->result() as $row) {
                        $i++;
                        $arr[] = array(
                            'no_surat_tugas' => $row->no_surat_tugas,
                            'jenis_surat_tugas' => $row->jenis_surat_tugas,
                            'perihal_surat_tugas' => $row->perihal_surat_tugas,
                            'tanggal_surat_tugas' => $row->tanggal_surat_tugas,
                            'tanggal_order' => $row->tanggal_order2,
                            'tanggal_selesai' => $row->tanggal_selesai,
                            'waktuTempuh' => $row->waktuTempuh,
                            'zenis' => $row->zenis,
                            'alokasi' => $row->alokasi
                        );
                    }
                }
            }

            $count = ($data->num_rows() + 6);
            if ($params['hiddenTipe'] == '2') {
                $r = 'J';
                $s = 'A1:J1';
                $header = array(
                    'No Surat Tugas',
                    'Jenis Surat Tugas',
                    'Perihal Surat Tugas',
                    'Tanggal Surat Tugas',
                    'Tanggal Order',
                    'Tanggal Selesai',
                    'Durasi',
                    'Jenis Surat Tugas',
                    'Alokasi',
                    'Peserta'
                );
            } else {
                $r = 'K';
                $s = 'A1:I1';
                $header = array(
                    'No Surat Tugas',
                    'Jenis Surat Tugas',
                    'Perihal Surat Tugas',
                    'Tanggal Surat Tugas',
                    'Tanggal Order',
                    'Tanggal Selesai',
                    'Durasi',
                    'Jenis Surat Tugas',
                    'Alokasi'
                );
            }

            $alphas = range('A', 'Z');
            $this->load->library('excel');

            $rangeBorder = 'A6:' . $r . ($count);
            $styleArray = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => PHPExcel_Style_Border::BORDER_THIN
                    )
                )
            );
            for ($i = 0; $i <= 6; $i++) {
                $koordinatAbjad = $alphas[$i];
                $this->excel->getActiveSheet()->getColumnDimension($koordinatAbjad)->setAutoSize(true);
            }
            $title = 'SURAT TUGAS ';
            $this->excel->getActiveSheet()->setCellValue('A1', $title);
            $this->excel->getActiveSheet()->getStyle($s)->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);
            $this->excel->getActiveSheet()->setTitle('LAPORAN SURAT TUGAS');
            $this->excel->getActiveSheet()->fromArray($header, NULL, 'A6');
            $this->excel->getActiveSheet()->fromArray($arr, NULL, 'A7');
            header('Set-Cookie: fileDownload=true; path=/');
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
            $objWriter->save('php://output');
            die;
        }
    }

    function loadTembusanSuratTugas() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid!',
            'data' => array()
        );

        $postData = $this->input->post();

        if (!empty($postData['trIdSuratTugas'])) {
            $trIdSuratTugas = $postData['trIdSuratTugas'];

            $dataTembusanSuratTugas = $this->trans_surat_tugas_model->dbGetTembusanSuratTugas($trIdSuratTugas);

            if ($dataTembusanSuratTugas->num_rows() > 0) {
                $response['status'] = TRUE;
                $response['msg'] = 'Ok';
                $response['data'] = $dataTembusanSuratTugas->result_array();
            } else {
                $response['msg'] = 'Data tembusan tidak ditemukan.';
            }
        }

        echo json_encode($response);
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

    public function getFileType($namaFile) {
        $fileType = strtolower(substr(strrchr($namaFile, "."), 1));

        return $fileType;
    }

    public function changePeserta() {

        $params = $this->input->post();
        $tipe = '1';

        $insertDetTransSuratTugas = $this->trans_surat_tugas_model->insertDetTransSuratTugas($params);
        $pesertaMauDiganti = $this->trans_surat_tugas_model->dbGetPesertaMauDiganti($params);
        $params['diganti_dttp_id'] = $pesertaMauDiganti['ID'];
        $params['pengganti_dttp_id'] = $insertDetTransSuratTugas['dttp_id'];
        $params['idDetailSuratTugas'] = $insertDetTransSuratTugas['dttp_id'];

        $dataPembayaran = $this->trans_surat_tugas_model->dbGetDataPembayaran2($params);
        foreach ($dataPembayaran as $key => $value) {
            $params['tbpp_id_lama'] = $value['TBPP_ID'];
            $insertTransBiayaPelatihan = $this->trans_surat_tugas_model->insertTransBiayaPelatihan($params);
        }
        $response = $this->trans_surat_tugas_model->changePeserta($params);

        $data = $this->trans_surat_tugas_model->dbGetDataPegawaiSuratTugas($response['hiddenTrIdSuratTugasPegawai'], $tipe);

        if ($data) {
            $respone['status'] = TRUE;
            $respone['msg'] = 'Data Berhasil Dirubah';
            $respone['data'] = $data->result_array();
        } else {
            $respone['msg'] = 'Tidak ada data pegawai untuk ditampilkan';
        }

        echo json_encode($respone);
    }

}
