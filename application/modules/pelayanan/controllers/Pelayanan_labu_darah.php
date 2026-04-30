<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Pelayanan_labu_darah extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('pelayanan/pelayanan_labu_darah_model','pld_model');
        $this->load->helper(array('mst_bed_rawat_helper','mst_kamar_rawat_helper','reg_rawat_inap_helper','pelayanan_labu_darah_helper','all_registrasi_helper','pelayanan_irj_helper'));
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        $this->render('pelayanan/view_pelayanan_labu_darah', '', $this->menu, FALSE);
    }

    public function save() {
        if (!empty($_POST['tanggal'])) {
            $TLABUDRH_TGL_REQ = $_POST['tanggal'];
        }else{
            $TLABUDRH_TGL_REQ = date('d-m-Y',time());
        }
        $userid = $this->session->userdata('userid');

        if( $_POST['action'] == 'save' && empty($_POST['poliklinik']) ) {
            echo json_encode(array('success'=>'0','message'=>'Instalasi tujuan harus diisi.'));
            die();
        }

        $data = array(
                'MST_PRODUK_MPRO_KODE' => (!empty($_POST['jenis_pelayanan']))?$_POST['jenis_pelayanan']:'', 
                'TRANS_KUNJ_PASIEN_TKPAS_ID' => (!empty($_POST['id_kunjungan']))?$_POST['id_kunjungan']:0,
                'TLABUDRH_NOREG' => (!empty($_POST['no_reg']))?$_POST['no_reg']:'',
                'TLABUDRH_NOMR' => (!empty($_POST['no_rm']))?$_POST['no_rm']:'',
                'TRANS_RUANG_RAWAT_TRRWT_ID' => (!empty($_POST['trans_ruang_rawat']))?$_POST['trans_ruang_rawat']:'',
                'REF_GOLDAR_RGD_KODE' => (!empty($_POST['gol_darah']))?$_POST['gol_darah']:'',
                'TLABUDRH_NO' => (!empty($_POST['no_permintaan']))?$_POST['no_permintaan']:'',
                'TLABUDRH_RHESUS' => (!empty($_POST['rhesus']))?$_POST['rhesus']:'',
                'MST_PEGAWAI_MPG_KODE' => (!empty($_POST['dokter']))?$_POST['dokter']:'',
                'TLABUDRH_PENGAMBIL' => (!empty($_POST['pengambil']))?$_POST['pengambil']:'',
                'MST_UNIT_INSTALASI_MINS_KODE' => (!empty($_POST['poliklinik']))?$_POST['poliklinik']:'',
                'TLABUDRH_ISBATAL' => (!empty($_POST['batal']))?$_POST['batal']:'',
                'REF_ALASAN_RALS_KODE' => (!empty($_POST['alasan_batal']))?$_POST['alasan_batal']:'',
                'TLABUDRH_KET_BATAL' => (!empty($_POST['alasan_batal_deskripsi']))?$_POST['alasan_batal_deskripsi']:'',
                'TLABUDRH_USERUPDATE' => $userid,
            );

        $tanggalpakai = (!empty($_POST['tanggal_pakai']))?$_POST['tanggal_pakai']:'';
        $detil = $detil_tanggal = array();
        $jenis_darah = (!empty($_POST['jenis_darah']))?$_POST['jenis_darah']:array();
        $jumlah = (!empty($_POST['jumlah']))?$_POST['jumlah']:array();
        $no_kantong = (!empty($_POST['no_kantong']))?$_POST['no_kantong']:array();
        $tanggal_detail = (!empty($_POST['tanggal_detail']))?$_POST['tanggal_detail']:array();
        $retur = (!empty($_POST['retur']))?$_POST['retur']:array();
        $postIdDetail = (!empty($_POST['iddetail']))?$_POST['iddetail']:array();
        $kelas_kunjungan = (!empty($_POST['kelas_kunjungan']))?$_POST['kelas_kunjungan']:'';
        
        if (!empty($no_kantong)) {
            $count = count($no_kantong);
            for ($i=0; $i < $count; $i++) {
                    $detil[] = array(
                        'DTLABUDRH_NO_KANTONG' => (!empty($no_kantong[$i]))? "'".$no_kantong[$i]."'" : '0', 
                        'DTLABUDRH_IS_RETUR' => (!empty($retur[$i]))? 1 : 0,
                        'DTLABUDRH_USERUPDATE' => $userid,
                    );
                    $detil_tanggal[] = array('DTLABUDRH_TGL_PAKAI' => $tanggalpakai);
            }
        }
        
        if ($_POST['action'] === 'save') {
            /*cek jika pasien sudah stop hari rawat, tidak bisa input labu darah*/
            $isStop = $this->pld_model->isStop($_POST['no_reg']);

            if ($isStop == '1') {
                echo json_encode(array('success'=>'0','message'=>'Data tidak bisa disimpan karena pasien sudah stop hari rawat.'));
            }else{
                $insert_id = $this->pld_model->insertLabuDarah($data,$TLABUDRH_TGL_REQ,$tanggalpakai,$detil,$kelas_kunjungan);
                if ($insert_id) {
                    echo json_encode(array('success'=>'1','message'=>'Data berhasil disimpan'));
                }
            }
        }elseif ($_POST['action'] === 'update') {
            $ret = '';
            //cek jika pasien sudah melakukan pembayaran, tidak boleh dibatalkan
            $cekStatusBayar = $this->pld_model->cekStatusBayar($_POST['idlabu']);
            //bentuk array update data[] <-> id[]
            if(!empty($_POST['batal']) && $_POST['batal'] == 1){
                $dataLabu['data'] = array(
                        'TLABUDRH_ISBATAL' => (!empty($_POST['batal']))?$_POST['batal']:'',
                        'REF_ALASAN_RALS_KODE' => (!empty($_POST['alasan_batal']))?$_POST['alasan_batal']:'',
                        'TLABUDRH_KET_BATAL' => (!empty($_POST['alasan_batal_deskripsi']))?$_POST['alasan_batal_deskripsi']:'',
                        'TLABUDRH_USERBATAL' => $userid,
                    );
                $dataLabu['id'] = $_POST['idlabu'];


                if (!empty($cekStatusBayar)) {
                    if ($cekStatusBayar['proceed']) {
                        $update = $this->pld_model->updateLabuDarah($dataLabu);
                        $ret = json_encode(array('success'=>'1','message'=>'Ubah data berhasil disimpan'));
                    } else {
                        $message = 'Pembatalan tidak dapat dilakukan karena status kunjungan pasien saat ini '.strtolower($cekStatusBayar['status']);
                        if ($cekStatusBayar['kode_status'] == '08') { //belum bayar
                            $message = 'Pembatalan tidak dapat dilakukan karena status kunjungan pasien saat ini '.strtolower($cekStatusBayar['status']).'.<br>Mohon hitung ulang terlebih dahulu di aplikasi pembayaran';
                        }
                        $ret = json_encode(array('success'=>'0','message'=>$message));
                    }
                }
            }

            if (!empty($cekStatusBayar)) {
                if ($cekStatusBayar['proceed']) {
                    if (!empty($postIdDetail)) {
                        $count = count($postIdDetail);
                        for ($j=0; $j < $count; $j++) { 
                            $detilLabu['data'][] = array(
                                'DTLABUDRH_IS_RETUR' => (!empty($retur[$j+1]))? 1 : 0,
                                'DTLABUDRH_USERUPDATE' => $userid,
                            );
                            $detilLabu['id'][] = $postIdDetail[$j];
                        }
                    }
                    if (!empty($no_kantong)) {
                        $count = count($no_kantong);
                        for ($j=0; $j < $count; $j++) { 
                            $detilLabu['add'][] = array(
                                'DTLABUDRH_NO_KANTONG' => (!empty($no_kantong[$j]))? $no_kantong[$j] : '-', 
                                'DTLABUDRH_IS_RETUR' => 0,
                                'DTLABUDRH_USERUPDATE' => $userid,
                                'TRANS_LABU_DARAH_TLABUDRH_ID' => (!empty($_POST['idlabu']))?$_POST['idlabu']:'',
                            );
                        }
                        $detilLabu['tlabudrh_id'] = $_POST['idlabu'];
                    }   
                    if (!empty($detilLabu['id'])) {
                        $updateDetail = $this->pld_model->updateLabuDarahDetail($detilLabu);
                    }
                    $ret = json_encode(array('success'=>'1','message'=>'Ubah data berhasil disimpan'));
                } else {
                    $message = 'Ubah data tidak dapat dilakukan karena status kunjungan pasien saat ini '.strtolower($cekStatusBayar['status']);
                    if ($cekStatusBayar['kode_status'] == '08') { //belum bayar
                        $message = 'Ubah data tidak dapat dilakukan karena status kunjungan pasien saat ini '.strtolower($cekStatusBayar['status']).'.<br>Mohon hitung ulang terlebih dahulu di aplikasi pembayaran';
                    }
                    $ret = json_encode(array('success'=>'0','message'=>$message));
                }
            }

            echo $ret;
            $updatePelayanan = $this->pld_model->updatePelayanan($_POST['idlabu'],$kelas_kunjungan);
        }
    }

    public function isdetail() {
        if (!empty($_POST['id'])) {
            $query = $this->pld_model->isDetail($_POST['id']);
            echo $query;
        }
    }

    public function tagihan() {
        if (!empty($_POST['noreg'])) {
            $query = $this->pld_model->getTagihan($_POST['noreg']);
            if (!empty($query)) {
                foreach ($query as $q) {
                    $data[] = array(
                            "tglpakai" => $q->TANGGALPAKAI,
                            "tglpelayanan" => $q->TANGGALPELAYANAN,
                            "jenispelayanan" => $q->MPRO_NAMA,
                            "instalasi" => $q->MINS_LABEL,
                            "qty" => $q->TPPAS_QTY,
                            "harga" => $q->TPPAS_HARGA,
                        );
                }
                echo json_encode($data);
            }
        }
    }

    public function data_pribadi() {
        /*
         * ambil data probadi pasien berdasarkan id transaksi kunjungan pasien
         */
        if (!empty($_POST['kode'])) {
            $data = $datalabudarah = array();
            $kode = $_POST['kode'];
            $query = $this->pld_model->getDataPribadi($kode);
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    if (!empty($row->PARENT_KELAS) && $row->PARENT_KELAS !== 0) {
                        $parent = $row->PARENT_KELAS;
                        $kelas = $row->REF_KELAS_RKLS_KODE;
                    }else{
                        $parent = $row->REF_KELAS_RKLS_KODE;
                        $kelas = NULL;
                    }
                    if (empty($parent) && empty($kelas)) {
                        if (!empty($row->PARENT_KELAS_KUNJUNGAN) && !empty($row->KELAS_KUNJUNGAN)) {
                            $parent = $row->PARENT_KELAS_KUNJUNGAN;
                            $kelas = $row->KELAS_KUNJUNGAN;
                        }else{
                            $parent = $row->KELAS_KUNJUNGAN;
                            $kelas = NULL;
                        }
                    }
                    $nama = ucwords(strtolower($row->MPAS_NAMA));
                    $data = array(
                        "TKPAS_ID" => $row->TKPAS_ID,
                        "nomer_reg" => $row->TKPAS_NOREG,
                        "tanggal_reg" => $row->TANGGAL_REG,
                        "norm" => $row->MPAS_NORM,
                        "nama" => $nama,
                        'tanggal_lahir' => $row->MPAS_TGL_LHR,
                        'umur' => $row->MPAS_UMUR_PERKIRAAN,
                        'jenis_kelamin' => $row->MPAS_GENDER,
                        'gol_darah' => $row->RGD_NAMA,
                        'kode_poli' => $row->MINS_KODE,
                        'poli' => $row->MINS_NAMA,
                        'jenis_cara_bayar' => $row->RCB_NAMA,
                        'ruang' => $row->MST_RUANG_MSR_KODE,
                        'kamar' => $row->MST_KMR_RWT_MKRWT_KODE,
                        'bed' => $row->MST_BED_RWT_MBRWT_KODE,
                        'parentkelas' => $parent,
                        'kelas' => $kelas,
                        'gol_darah' => $row->REF_GOLDAR_RGD_KODE,
                        'trans_ruang_rawat' => $row->TRRWT_ID,
                        'kelas_kunjungan' => $parent,
                        'status_bayar' => $row->STATUS_BAYAR,
                        'kode_status_bayar' => $row->REF_STATUS_KUNJ_KODE_BYR
                    );
                    $query = $this->pld_model->getDataLabuDarah($row->TKPAS_ID);
                        $count = count($query);
                        for ($i=0; $i < $count; $i++) { 
                            if ($query[$i]->TLABUDRH_ISBATAL == 1) {
                                $isbatal = 'Batal';
                            }else{
                                $isbatal = 'Tidak';
                            }
                            $datalabudarah[$i] = array(
                                    "tld_id" => $query[$i]->TLABUDRH_ID,
                                    "tld_noreg" => $query[$i]->TLABUDRH_NOREG,
                                    "tld_jumlah" => (!empty($query[$i]->JUMLAH))?$query[$i]->JUMLAH:'-',
                                    "tld_nomr" => $query[$i]->TLABUDRH_NOMR,
                                    "tld_instalasi" => $query[$i]->MINS_LABEL,
                                    "tld_ruangrwt" => (!empty($query[$i]->MSR_NAMA))?$query[$i]->MSR_NAMA:'-',
                                    "tld_kelasrwt" => (!empty($query[$i]->RKLS_NAMA))?$query[$i]->RKLS_NAMA:'-',
                                    "tld_tglrequest" => $query[$i]->TANGGALREQUEST,
                                    "tld_tglpakai" => (!empty($query[$i]->TANGGALPAKAI))?$query[$i]->TANGGALPAKAI:'-',
                                    "tld_no" => $query[$i]->TLABUDRH_NO,
                                    "tld_goldar" => (!empty($query[$i]->RGD_NAMA))?$query[$i]->RGD_NAMA:'-',
                                    "tld_rhesus" => (!empty($query[$i]->TLABUDRH_RHESUS_NAMA))?$query[$i]->TLABUDRH_RHESUS_NAMA:'-',
                                    "tld_pegawai" => $query[$i]->MPG_GELAR_DEPAN.'&nbsp;'.$query[$i]->MPG_NAMA.'&nbsp;'.$query[$i]->MPG_GELAR_BELAKANG,
                                    "tld_pengambil" => !empty($query[$i]->TLABUDRH_PENGAMBIL)? $query[$i]->TLABUDRH_PENGAMBIL : '-',
                                    "tld_isbatal" => $isbatal,
                                    "tld_alasan" => (!empty($query[$i]->RALS_NAMA))?$query[$i]->RALS_NAMA:'-',
                                    "tld_ketbatal" => $query[$i]->TLABUDRH_KET_BATAL,
                                    "tld_produk" => $query[$i]->MPRO_NAMA,
                                    "id_distribusi" => $query[$i]->TDLD_ID
                                );
                        }
                }
            } else {
                $data = array("nomer_reg" => 0, "text" => 'tidak ada data yang cocok');
            }
            echo json_encode(array("pribadi"=>$data,"labu"=>$datalabudarah));
        }
    }

    public function detailLabuDarah(){
        if (!empty($_POST['id'])) {
            $data = array();
            $detail = $this->pld_model->getDetailLabuDarah($_POST['id'], $_POST['id_distribusi']);
            $labu = $this->pld_model->getLabuDarah($_POST['id'], $_POST['id_distribusi']);
            
            if ($labu->num_rows() > 0) {
                foreach ($labu->result() as $lb) {
                    if (empty($lb->TLABUDRH_ISBATAL)) {
                        $isbatal = 0;
                    }else{
                        $isbatal = $lb->TLABUDRH_ISBATAL;
                    }
                    $data['labu'] = array(
                        "idlabu" => $lb->TLABUDRH_ID,
                        "isbatal" => $isbatal,
                        "tanggal" => $lb->TANGGALREQUEST,
                        "tanggalpakai" => $lb->TANGGALPAKAI,
                        "goldar" => $lb->REF_GOLDAR_RGD_KODE,
                        "rhesus" => $lb->TLABUDRH_RHESUS_NAMA,
                        "pegawai" => $lb->MST_PEGAWAI_MPG_KODE,
                        "pengambil" => $lb->TLABUDRH_PENGAMBIL,
                        "pelayanan" => $lb->MST_PRODUK_MPRO_KODE,
                        "permintaan" => $lb->TLABUDRH_NO,
                        "poliklinik" => $lb->MST_UNIT_INSTALASI_MINS_KODE,
                        "alasanbatal" => $lb->REF_ALASAN_RALS_KODE,
                        "deskripsialasan" => $lb->TLABUDRH_KET_BATAL,
                        "jumlah" => $lb->JUMLAH
                    );
                }
            }

            if ($detail->num_rows() > 0) {
                foreach ($detail->result() as $dtl) {
                        $data['group'][] = array(
                                "detld_id" => $dtl->DTLABUDRH_ID,
                                "detld_nokantong" => $dtl->DTLABUDRH_NO_KANTONG,
                                "detld_isretur" => $dtl->DTLABUDRH_IS_RETUR
                            );
                }
            }

            echo json_encode($data);
        }
    }

    public function cariPasien() {
        /*
         * proses pencarian pasien kunjungan
         */
        if (!(empty($_POST['cek_tgl_reg'])) || !(empty($_POST['cek_no_reg'])) || !(empty($_POST['cek_no_rm'])) ||
                !(empty($_POST['cek_nama'])) || !(empty($_POST['cek_jenis_pelayanan'])) || !(empty($_POST['cek_poliklinik'])) || !(empty($_POST['cek_sub_poliklinik']))) {
            $cari_tgl_reg_awal = !empty($_POST['cari_tgl_reg_awal']) ? dateInternational($_POST['cari_tgl_reg_awal']) : '';
            $cari_tgl_reg_akhir = !empty($_POST['cari_tgl_reg_akhir']) ? dateInternational($_POST['cari_tgl_reg_akhir']) : '';
            $cari_no_reg = strtolower($_POST['cari_no_reg']);
            $cari_no_rm = strtolower($_POST['cari_no_rm']);
            $cari_no_rm = str_replace(".", "", $cari_no_rm);
            $cari_nama = strtolower($_POST['cari_nama']);
            $pelayanan = strtolower($_POST['cari_kode_jenis_pelayanan']);
            $poliklinik = strtolower($_POST['cari_kode_poliklinik']);
            $sub_poliklinik = strtolower($_POST['cari_kode_sub_poliklinik']);

            $data_cari = array(
                'cek_tgl_reg' => $_POST['cek_tgl_reg'], /**ceklis tanggal registrasi**/
                'tgl_awal' => $cari_tgl_reg_awal,/**tanggal registrasi awal**/
                'tgl_akhir' => $cari_tgl_reg_akhir, /**tanggal registrasi akhir**/
                'cek_no_reg' => $_POST['cek_no_reg'], /**ceklis nomer registrasi**/
                'no_reg' => $cari_no_reg, /**input nomer registrasi**/
                'cek_no_rm' => $_POST['cek_no_rm'], /**ceklis nomer RM**/
                'no_rm' => $cari_no_rm, /**input nomer RM**/
                'cek_nama' => $_POST['cek_nama'], /**ceklis nama**/
                'cari_nama' => $cari_nama, /**input nama**/
                'cek_pasien_luar' => '', /**ceklis pasien luar*/
                'pasien_luar_nama' => '', /**input nama pasien luar**/
                'cek_ruang_rawat' => '', /**ceklis ruang rawat**/
                'kode_ruang_rawat' => '', /**kode ruang rawat**/
                'cek_jenis_pelayanan' => $_POST['cek_jenis_pelayanan'], /**ceklis jenis pelayanan(unit instalasi)**/
                'kode_pelayanan' => $pelayanan, /**kode pelayanan**/
                'cek_poliklinik' => $_POST['cek_poliklinik'], /**ceklis poliklinik**/
                'kode_poli' => $poliklinik, /**kode poli**/
                'cek_sub_poliklinik' => $_POST['cek_sub_poliklinik'], /**seklis sup poli**/
                'kode_sub_poli' => $sub_poliklinik /**kode sup poliklinik**/
            );
            $data = $this->pld_model->cariPasien($data_cari);
            if ($data != NULL) {
                $i = 1;
                foreach ($data as $row) {
                    echo '<tr id="' . $row->TKPAS_ID . '" class="cari">';
                    echo '<td>' . $i . '</td>';
                    echo '<td>' . $row->TKPAS_TGL_REG . '</td>';
                    echo '<td>' . $row->TKPAS_NOREG . '</td>';
                    echo '<td>' . $row->MPAS_NORM . '</td>';
                    echo '<td>' . $row->MPAS_NAMA . '</td>';
                    echo '<td>' . $row->JENIS_PELAYANAN . '</td>';
                    echo '<td>' . $row->MSR_NAMA . ' / ' . $row->SUB_POLI . '</td>';
                    echo '<td>' . $row->PELAYANAN . '</td>';
                    echo '<td>' . $row->BAYAR . '</td>';
                    echo '</tr>';
                    $i++;
                }
            } else {
                echo '';
            }
        }
    }

    function printRincianTagihanLabuDarah($idKunjungan='',$page=1) {
        $maxBarisTindakan = 16;
        $this->load->model('pelayanan/pelayanan_irj_model');
        if (!empty($idKunjungan)) {
            $valid = true;
            $idKunjungan = $idKunjungan;
            $infoRS = $this->pelayanan_irj_model->infoRs();
            $data = '';
            $today = date("d-m-Y");
            $data .= chr(27).chr(67).chr(48).chr(8);
            $data .= chr(27) . chr(108) . chr(1); //set margin left
            $data .= chr(27) . chr(50); //6 lines per inch = 48 line 8 inch
            $data .= $this->_formatPrinter['cpi15'];
            $data .= $this->_formatPrinter['bold'];
            //part header
            $data .= $infoRS->MRS_NAMA . "\n";
            $data .= $infoRS->MRS_ALAMAT . "\n";
            $data .= "Telp. " . $infoRS->MRS_TELP1 . "\n";
            $data .= "Faks. " . $infoRS->MRS_FAX1 . "\n";
            //part info part header 2
            $tanggalCetak = 'Tanggal Cetak,' . dateIndonesiaLable($today);
            $data .= str_pad($tanggalCetak, 90, ' ', STR_PAD_LEFT) . "\n";
            $data .= $this->_formatPrinter['underline'];
            $data .= str_pad("BUKTI PELAYANAN TINDAKAN MEDIS ", 90, ' ', STR_PAD_BOTH) . "\n\n";
            $data .= $this->_formatPrinter['nounderline'];
            //part info pribadi pasien
            $dataPribadi = $this->pld_model->getDataPribadiCetakTindakanMedis($idKunjungan);
            $pribadi = $dataPribadi->row();
            $umur = $pribadi->UMUR;

            $data .= str_pad("No. RM", 15, ' ', STR_PAD_RIGHT) . "";
            $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
            $data .= str_pad($pribadi->TKPAS_NOMR, 30, " ") . ' ';
            $data .= str_pad("No. Registrasi", 15, ' ', STR_PAD_RIGHT) . "";
            $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
            $data .= str_pad($pribadi->TKPAS_NOREG, 30, " ") . ' ';
            $data .= "\n";

            $data .= str_pad("Nama", 15, ' ', STR_PAD_RIGHT) . "";
            $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
            $data .= str_pad($pribadi->MPAS_NAMA, 30, " ") . ' ';
            $data .= str_pad("Tgl. Registrasi", 15, ' ', STR_PAD_RIGHT) . "";
            $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
            $data .= str_pad($pribadi->TKPAS_TGL_REG, 30, " ") . ' ';
            $data .= "\n";

            $data .= str_pad("Tgl Lahir", 15, ' ', STR_PAD_RIGHT) . "";
            $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
            $data .= str_pad($pribadi->MPAS_TGL_LHR, 30, " ") . ' ';
            $data .= str_pad("Cara Bayar", 15, ' ', STR_PAD_RIGHT) . "";
            $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
            $data .= str_pad($pribadi->RCB_NAMA, 30, " ") . ' ';
            $data .= "\n";

            $data .= str_pad("Umur", 15, ' ', STR_PAD_RIGHT) . "";
            $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
            $data .= str_pad($umur, 3, " ", STR_PAD_RIGHT) . ' ';
            $data .= str_pad("Tahun", 5, ' ', STR_PAD_RIGHT) . "";
            $data .= "\n";

            $data .= str_pad("Poliklinik", 15, ' ', STR_PAD_RIGHT) . "";
            $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
            $data .= str_pad($pribadi->MINS_NAMA, 30, " ") . ' ';
            $data .= "\n";

            $data .= str_pad("Alamat", 15, ' ', STR_PAD_RIGHT) . "";
            $data .= str_pad(":", 2, ' ', STR_PAD_BOTH) . "";
            $addr = !empty($pribadi->MPAS_ALAMAT) ? $pribadi->MPAS_ALAMAT : '-';
            if (strlen($addr) <= 30) {
                $alamat[0] = $addr;
                $alamat[1] = '';
            } else {
                $alamat[0] = substr($addr, 0, 30 - 1);
                $idx = strrpos($alamat[0], ' ');
                $alamat[0] = substr($addr, 0, $idx);
                $alamat[1] = substr($addr, $idx + 1);
            }
            $data .= str_pad($alamat[0], 30, ' ', STR_PAD_RIGHT) . "";
            if (!empty($alamat[1])) {
                $data .= "\n";
                $data .= str_pad("", 17, ' ', STR_PAD_RIGHT) . "";
                $data .= str_pad($alamat[1], 30, ' ', STR_PAD_RIGHT) . "";
                $data .= "\n";
            }
            $data .= "\n";
            //part head table tindakan medis
            $data .= $this->_formatPrinter['left'];
            $data .= $this->_formatPrinter['underline'];
            $header = str_pad('No', 5, ' ', STR_PAD_BOTH);
            $header .= str_pad('Uraian', 30, ' ', STR_PAD_RIGHT);
            $header .= str_pad('Qty', 5, ' ', STR_PAD_BOTH);
            $header .= str_pad('Tgl.Pakai', 40, ' ', STR_PAD_RIGHT);
            $header .= str_pad('Tarif', 10, ' ', STR_PAD_LEFT);
            $data .= str_pad($header, 90, " ", STR_PAD_RIGHT);
            $data .= "\n";
            $data .= $this->_formatPrinter['nounderline'];
            $data .= "\n";
            //part body input tindakan medis
            $no = ($page !== 1) ? ((($page-1) * $maxBarisTindakan) + 1) : 1;
            $barisTindakan = 1;
            $namaProduk = '';
            $splitnama = array();
            $infoTindakan = $this->pld_model->getTagihan($pribadi->TKPAS_NOREG,$page,$maxBarisTindakan);
            $totalDB = $this->pld_model->getTotalBarisTagihan($pribadi->TKPAS_NOREG);
            $totalBarisTindakan = $totalDB->TOTALDATA;
            foreach ($infoTindakan as $tindakan) {
                $data .= str_pad($no, 5, " ", STR_PAD_BOTH);
                if (strlen($tindakan->MPRO_NAMA) > 30) {
                    $namaProduk = substr($tindakan->MPRO_NAMA, 0, 26);
                    $data .= str_pad($namaProduk, 26, " ", STR_PAD_RIGHT);
                    $data .= str_pad("....", 4, " ", STR_PAD_BOTH);
                } else {
                    $data .= str_pad($tindakan->MPRO_NAMA, 30, " ", STR_PAD_RIGHT);
                }
                $data .= str_pad($tindakan->TPPAS_QTY, 5, " ", STR_PAD_BOTH);

                if ($tindakan->TANGGALPAKAI == NULL) {
                    $data .= str_pad("", 40, " ", STR_PAD_RIGHT) . "";
                    $data .= str_pad(number_format($tindakan->TPPAS_HARGA), 10, " ", STR_PAD_LEFT) . "\n";
                } else {
                    $splitnama = explode('|', $tindakan->TANGGALPAKAI);
                    if (!empty($splitnama[0])) {
                        $data .= str_pad($splitnama[0], 40, " ", STR_PAD_RIGHT) . "";
                        $data .= str_pad(number_format($tindakan->TPPAS_HARGA), 10, " ", STR_PAD_LEFT) . "\n";
                    }
                    if (!empty($splitnama[1])) {
                        $data .= str_pad("", 40, ' ', STR_PAD_BOTH) . "";
                        $data .= str_pad($splitnama[1], 40, " ", STR_PAD_RIGHT) . "";
                        $data .= str_pad("", 10, ' ', STR_PAD_BOTH) . "\n";
                    }
                    if (!empty($splitnama[2])) {
                        $data .= str_pad("", 40, ' ', STR_PAD_BOTH) . "";
                        $data .= str_pad($splitnama[2], 40, " ", STR_PAD_RIGHT) . "";
                        $data .= str_pad("", 10, ' ', STR_PAD_BOTH) . "\n";
                    }
                    if (!empty($splitnama[4])) {
                        $data .= str_pad("", 40, ' ', STR_PAD_BOTH) . "";
                        $data .= str_pad($splitnama[4], 40, " ", STR_PAD_RIGHT) . "";
                        $data .= str_pad("", 10, ' ', STR_PAD_BOTH) . "\n";
                    }
                    if (!empty($splitnama[5])) {
                        $data .= str_pad("", 40, ' ', STR_PAD_BOTH) . "";
                        $data .= str_pad($splitnama[5], 40, " ", STR_PAD_RIGHT) . "";
                        $data .= str_pad("", 10, ' ', STR_PAD_BOTH) . "\n";
                    }
                    if (!empty($splitnama[6])) {
                        $data .= str_pad("", 40, ' ', STR_PAD_BOTH) . "";
                        $data .= str_pad($splitnama[6], 40, " ", STR_PAD_RIGHT) . "";
                        $data .= str_pad("", 10, ' ', STR_PAD_BOTH) . "\n";
                    }
                }
                $no++;
                $barisTindakan++;
                if($barisTindakan > $maxBarisTindakan){
                    break;
                }
            }

            $TOTAL_LINE_TOTAL = $totalDB->TOTALHARGA;

            $total = ucwords(terbilang($TOTAL_LINE_TOTAL));
            $data .= $this->_formatPrinter['underline'];
            $data .= str_pad(' ', 90, " ");

            $jumlahBarisTindakan = $totalBarisTindakan - ($page * $maxBarisTindakan);
            if ($jumlahBarisTindakan/$maxBarisTindakan > 0) { 
                $printNextPage = TRUE;
            }else{
                $printNextPage = FALSE;

                $data .= $this->_formatPrinter['nounderline'];
                $data .="\n\n";
                $data .= str_pad('', 55, " ", STR_PAD_LEFT);
                $data .= str_pad('Total Biaya Labu Darah', 25, " ", STR_PAD_RIGHT);
                $data .= str_pad(number_format($TOTAL_LINE_TOTAL), 10, " ", STR_PAD_LEFT) . ' ';
                $data .="\n\n";
                //PART TERBILANG
                $data .= str_pad('Terbilang :', 11, " ", STR_PAD_RIGHT);
                if (strlen($total) <= 50) {
                    $terbilang[0] = $total;
                    $terbilang[1] = '';
                } else {
                    $terbilang[0] = substr($total, 0, 50 - 1);
                    $idx = strrpos($terbilang[0], ' ');
                    $terbilang[0] = substr($total, 0, $idx);
                    $terbilang[1] = substr($total, $idx + 1);
                }
                if ($terbilang[1] === '') {
                    $data .= str_pad("", 11, " ", STR_PAD_RIGHT);
                    $data .= str_pad($terbilang[0], 50, " ", STR_PAD_RIGHT);
                    $data .="\n\n";
                } else {
                    $data .= str_pad($terbilang[0], 50, " ", STR_PAD_RIGHT);
                    $data .="\n\n";
                }
                $data .= str_pad('Keterangan', 30, " ") . ' ';

                $data .= str_pad('', 25, " ", STR_PAD_LEFT);
                $data .= str_pad($infoRS->MRS_KOTA . ", " . dateIndonesiaLable($today), 40, ' ', STR_PAD_BOTH) . ' ';
                $data .="\n";
                $data .= str_pad('1. Putih Untuk Pasien', 30, " ") . ' ';
                $data .="\n";
                $data .= str_pad('2. Merah Untuk Poli / Unit', 30, " ") . ' ';
                $data .="\n";
                $data .= str_pad('3. Biru Untuk Mobilisasi Dana Bag. Keuangan', 30, " ") . ' ';
                $data .="\n";
                $data .= str_pad('4. Kuning Untuk Verifikasi Bag. Akuntasi', 30, " ") . ' ';
                $data .="\n";
                $data .= str_pad('5. Hijau Untuk Bank', 30, " ") . ' ';

                $data.= str_pad('', 25, " ", STR_PAD_LEFT);
                $data.= str_pad("( " . $this->session->userdata('fullname') . " )", 40, ' ', STR_PAD_BOTH) . ' ';
            }
            $data.="\n";
            $ip = $_SERVER['REMOTE_ADDR'];
            $printer = $this->getKodePrinterByKodeCetakDok($ip, 'LABU_DARAH', true); 
            if ($printer == '0') {
                $sukses = false;
            } else {
                $ret = $this->sendToPrinterEpsonLX($printer['ip_printer'], $printer['nama_printer'], $data);
                $sukses = true;
                if ($printNextPage) { 
                    $this->printRincianTagihanLabuDarah($idKunjungan,$page+1);
                }
            }
        } else {
            $valid = 'false';
            $sukses = 'false';
        }
        $response = array(
            'valid' => $valid,
            'sukses' => $sukses
        );
        echo json_encode($response);
        // echo '<pre>';
        // echo '<br><br>'.$page.'<br><br>';
        // print_r($data);
        // echo '</pre>';
    }

    public function laporan_bulanan($year='',$month='') {
        if (empty($month)) {
            $month = date('m');
        }
        if (empty($year)) {
            $year = date('Y');
        }
        $sql = "SELECT PRODUK,
                       HARI,
                       SUM(QTY) AS TOTAL
                FROM
                    ( SELECT MPRO.MPRO_NAMA AS PRODUK,
                             TO_CHAR(TLD.TLABUDRH_TGL_PAKAI,'DD') AS HARI,

                         (SELECT COUNT(*)
                          FROM DET_TRANS_LABU_DARAH DTLD
                          WHERE DTLD.TRANS_LABU_DARAH_TLABUDRH_ID = TLD.TLABUDRH_ID
                              AND DTLD.DTLABUDRH_IS_RETUR = 0) AS QTY
                     FROM TRANS_LABU_DARAH TLD
                     JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TLD.MST_PRODUK_MPRO_KODE
                     WHERE NVL(TLD.TLABUDRH_ISBATAL,0) = 0
                         AND TO_CHAR(TLD.TLABUDRH_TGL_PAKAI,'MMYYYY') = '".$month.$year."'
                     ORDER BY HARI )
                GROUP BY PRODUK,
                         HARI
                ORDER BY HARI,
                         PRODUK";

        $sql2 = "SELECT PRODUK AS NAMA
                FROM
                    ( SELECT MPRO.MPRO_NAMA AS PRODUK,
                             SUM(
                                     (SELECT COUNT(*)
                                      FROM DET_TRANS_LABU_DARAH
                                      WHERE TRANS_LABU_DARAH_TLABUDRH_ID = TLD.TLABUDRH_ID
                                          AND DTLABUDRH_IS_RETUR = 0)) AS TOTAL
                     FROM TRANS_LABU_DARAH TLD
                     JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TLD.MST_PRODUK_MPRO_KODE
                     WHERE NVL(TLD.TLABUDRH_ISBATAL,0) = 0
                         AND TO_CHAR(TLD.TLABUDRH_TGL_PAKAI,'MMYYYY') = '".$month.$year."'
                     GROUP BY MPRO.MPRO_NAMA
                     ORDER BY PRODUK )
                WHERE TOTAL > 0";

        $data = $this->db->query($sql)->result();

        $array = array();
        foreach ($data as $dkey => $dval) {
            $array[$dval->PRODUK][$dval->HARI] = $dval->TOTAL;
        }

        $monthname = array(
                '01' => 'Januari',
                '02' => 'Februari',
                '03' => 'Maret',
                '04' => 'April',
                '05' => 'Mei',
                '06' => 'Juni',
                '07' => 'Juli',
                '08' => 'Agustus',
                '09' => 'September',
                '10' => 'Oktober',
                '11' => 'November',
                '12' => 'Desember',
            );

        $return['month'] = $month;
        $return['month_name'] = $monthname[$month];
        $return['year'] = $year;
        $return['data'] = $array;
        $return['produk'] = $this->db->query($sql2)->result();

        $this->menu['active'] = 3;
        $this->render_file('pelayanan/view_laporan_bulanan_labu_darah', $return, $this->menu, FALSE);
    }
}
?>
