<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bridging extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->library('rest');
        $this->load->model(array('main/main_model','registrasi/reg_rawat_jalan_model','registrasi/reg_ugd_model','keuangan/monitoring_sep_model','keuangan/feedback_klaim_jaminan_inacbg_model'));
		Requests::register_autoloader();
        include APPPATH . "libraries/VclaimLzstring.php";
	}

    public function index($noSep='',$type='2',$ip='172.166.181.66:8080')
    {

    }

    public function cetak($noreg=''){
        $this->load->library('Pdf');
        $data['peserta'] = $this->main_model->getDataSEP($noreg);
        
        if (!empty($noreg)) {
            $jp = substr($noreg, 0,2);
            $crBayar = !empty($data['peserta']->REF_CR_BYR_RCB_KODE) ? $data['peserta']->REF_CR_BYR_RCB_KODE : '';
            $gol = !empty($data['peserta']->REF_GOL_PESERTA_RGP_KODE) ? $data['peserta']->REF_GOL_PESERTA_RGP_KODE : '';
            $dataKelas = $this->reg_rawat_jalan_model->getKelasRawat($jp, $crBayar, $gol);

            $kelasRawat = explode('#', $dataKelas);
            
            $data['peserta']->kelasRawat = !empty($kelasRawat[1]) ? $kelasRawat[1] : '--';
        }

        $this->load->view('main/view_cetak_sep',$data);
    }

    public function preview_sep($noreg=''){
        $data['peserta'] = $this->main_model->getDataSEP($noreg);
        $data['username'] = $this->session->userdata('username');
        
        if (!empty($noreg)) {
            $jp = substr($noreg, 0,2);
            switch ($jp) {
                case '01':
                    $data['jenis_pelayanan'] = 'Rawat Jalan';
                    break;
                case '02':
                    $data['jenis_pelayanan'] = 'Rawat Inap';
                    break;
                case '03':
                    $data['jenis_pelayanan'] = 'Rawat Darurat';
                    break;
            }
            $crBayar = !empty($data['peserta']->REF_CR_BYR_RCB_KODE) ? $data['peserta']->REF_CR_BYR_RCB_KODE : '';
            $gol = !empty($data['peserta']->REF_GOL_PESERTA_RGP_KODE) ? $data['peserta']->REF_GOL_PESERTA_RGP_KODE : '';
            $dataKelas = $this->reg_rawat_jalan_model->getKelasRawat($jp, $crBayar, $gol);
            if (!empty($dataKelas)) {
                $kelasRawat = explode('#', $dataKelas);
                $data['peserta']->kelasRawat = !empty($kelasRawat[1]) ? $kelasRawat[1] : '--';
            }
            //cek is PRB
            $data['is_prb'] = $this->main_model->cekIsPRB($data['peserta']->TCBYR_NOMR);
        }

        $this->load->view('main/view_preview_sep',$data);
    }

    public function save_counter_sep(){
        $res = array('status'=>0);
        if (!empty($_POST['ID_KUNJUNGAN']) && !empty($_POST['NOREG'])) {
            $dataCetak = array(
                ':pTCDOK_RCDOK_KODE' => 'SEP', // kode cetak dokumen
                ':pTCDOK_TKPAS_ID' => $_POST['ID_KUNJUNGAN'],
                ':pTCDOK_NOREG' => $_POST['NOREG'],
                ':pTCDOK_MR' => $_POST['TCBYR_NOMR'],
                ':pTCDOK_CETAK_KE' => ($_POST['CETAKAN_KE'] + 1),
                ':pTCDOK_USERUPDATE' => $this->session->userdata('userid'),
                ':pTCDOK_NORESEP' => '',
                ':pTCDOK_NOFAKTUR' => '',
                ':pTCDOK_IS_SUKSES' => '1',
                ':pTCDOK_IP_COMP_PEMINTA' => $_SERVER['REMOTE_ADDR'],
                ':pTCDOK_ISI_CETAK' => '',
                ':pREF_PRINTER_RPRINT_KODE' => '',
                ':retval' => ''
            );
            
            $this->reg_ugd_model->pTransCetakDok($dataCetak);
            $res['status'] = 1;
        }
        echo json_encode($res);
    }

    public function cek_sep_terbit()
    {
        $ret = array('status'=>0,'message'=>'SEP valid belum ditemukan');
        if (!empty($_POST['no_peserta_bpjs']) && !empty($_POST['id_cara_bayar']) && !empty($_POST['tgl_kunjungan_bpjs'])) {
            $getListSEP = getListSEPBPJS(array('noKartu'=>$_POST['no_peserta_bpjs']));
            $jenis_pelayanan_simrs = !empty($_POST['poli_tujuan_bpjs']) && $_POST['poli_tujuan_bpjs'] == 'IRNA' ? 1 : 2;
            $poli_tujuan_sep_simrs = !empty($_POST['poli_tujuan_bpjs']) && $_POST['poli_tujuan_bpjs'] != 'IRNA' ? $_POST['poli_tujuan_bpjs'] : '';
            if (!empty($getListSEP['response'])) {
                foreach ($getListSEP['response'] as $key => $val) {
                    if ($val->jnsPelayanan == $jenis_pelayanan_simrs && $val->tglSep == $_POST['tgl_kunjungan_bpjs'] && $val->poliTujSep == $poli_tujuan_sep_simrs && $val->ppkPelayanan == MPPKRS_NAMA_BPJS) {
                        $ret['no_sep'] = $val->noSep;
                        $ret['status'] = 1;
                        $ret['message'] = 'SEP pasien '.$val->namaPeserta.' berhasil diambil dari VClaim BPJS';
                        $_POST['no_sep'] = $val->noSep;
                        $ret['status_update_db'] = $this->main_model->updateSEPKunjunganBPJS($_POST);
                        break;
                    }
                }
            }
        }
        echo json_encode($ret);
    }

    public function getNoKartu($instalasi='',$nomor='',$history=false)
    // {   
    //     $instalasi = !empty($_POST['instalasi']) ? $_POST['instalasi'] : $instalasi;
    //     $nomor = !empty($_POST['nomor']) ? $_POST['nomor'] : $nomor;
    //     $history = !empty($_POST['history']) ? $_POST['history'] : 0;

    //     $is_bridging = $this->main_model->checkStatusBridging($instalasi);

    //     $data_peserta_lokal = $this->main_model->getDataPesertaBPJSLokal($nomor);
    //     $array_data_lokal = array();
    //     if (!empty($data_peserta_lokal)) {
    //         $array_data_lokal = array(
    //             "cob" => array("nmAsuransi" => "",
    //                 "noAsuransi" => "",
    //                 "tglTAT" => "",
    //                 "tglTMT" => ""
    //                 ),
    //             "hakKelas" => array(
    //                 "keterangan" => "",
    //                 "kode" => ""
    //                 ),
    //             "informasi" => array("dinsos" => "",
    //                 "noSKTM" => "",
    //                 "prolanisPRB" => ""
    //                 ),
    //             "jenisPeserta" => array(
    //                 "keterangan" => $data_peserta_lokal->TCBYR_NAMA_JNS_PESERTA,
    //                 "kode" => ""
    //                 ),
    //             "mr" => array(
    //                 "noMR" => $data_peserta_lokal->MPAS_NORM,
    //                 "noTelepon" => $data_peserta_lokal->MPAS_NOTELP,
    //                 ),
    //             "nama" => $data_peserta_lokal->TCBYR_NAMAPST,
    //             "nik" => $data_peserta_lokal->MPAS_NOIDENT,
    //             "noKartu" => $data_peserta_lokal->TCBYR_NOPST,
    //             "pisa" => "",
    //             "provUmum" => array(
    //                 "kdProvider" => $data_peserta_lokal->TCBYR_KODE_PPK_I,
    //                 "nmProvider" => $data_peserta_lokal->TCBYR_NAMA_PPK_I,
    //                 ),
    //             "sex" => $data_peserta_lokal->TCBYR_GENDERPST,
    //             "statusPeserta" => array(
    //                 "keterangan" => "AKTIF",
    //                 "kode" => "0"
    //                 ),
    //             "tglCetakKartu" => "",
    //             "tglLahir" => $data_peserta_lokal->TGL_LAHIR_PST,
    //             "tglTAT" => "",
    //             "tglTMT" => "",
    //             "umur" => array(
    //                 "umurSaatPelayanan" => "",
    //                 "umurSekarang" => ""
    //             )
    //         );
    //     }

    //     if ($is_bridging == '1') {
    //         $jenis_identitas = !empty($_POST['jenis_identitas']) ? $_POST['jenis_identitas'] : 'nokep';
    //         if (!empty($nomor)) {
    //             switch ($jenis_identitas) {
    //                 case 'nokep':
    //                     $urlGET = VCLAIM_BPJS_API."Peserta/nokartu/".$nomor."/tglSEP/".date('Y-m-d');
    //                     break;
    //                 case 'nik':
    //                     $urlGET = VCLAIM_BPJS_API."Peserta/nik/".$nomor."/tglSEP/".date('Y-m-d');
    //                     break;
    //             }

    //             $isUp = @get_headers($urlGET,1);
    //             if (!empty($isUp)) {
    //                 $header_vclaim = $this->generateHeaderSEP();
    //                 $request = Requests::get($urlGET, $header_vclaim);

    //                 $askesDate = !empty($isUp['Date']) ? date('D, d M Y H:i:s e',strtotime($isUp['Date'])) : '';
    //                 $serverDate = date('D, d M Y H:i:s e',time());

    //                 if (!empty($request->body)) {
    //                     $response = json_decode($request->body);

    //                     if (VCLAIM_BPJS_VERSION == 2) {
    //                         $VclaimLzstring = new VclaimLzstring();
    //                         $decrypted = $VclaimLzstring->string_decrypt_lzstring($response->response,$header_vclaim);
    //                         $decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
    //                         $response->response = json_decode($decompressed);
    //                     }

    //                     if (!empty($response->response->peserta)) {
    //                         $data = $response->response->peserta;
                            
    //                         $data->history = '';
    //                         if (!empty($data->noKartu) && $history) {
    //                             $urlGETHistory = VCLAIM_BPJS_API."Rujukan/RS/Peserta/".$data->noKartu;
    //                             $requestHistory = Requests::get($urlGETHistory, $this->generateHeaderSEP());
    //                             if (!empty($requestHistory->body)) {
    //                                 $responseHistory = json_decode($requestHistory->body);
    //                                 $data->history = !empty($responseHistory->response) ? $responseHistory->response : array();
    //                             }
    //                         }
    //                     }else{
    //                         //jika error dari bpjs bisa dibaca (metaData selain 200), tidak perlu tambahkan 'data_peserta_lokal' => $array_data_lokal
    //                         $data = array('noKartu' => null, 'response' => $response, 'message' => !empty($response->metaData->message) ? $response->metaData->message : $response->metaData->message, 'bpjs_date' => $askesDate, 'server_date' => $serverDate);
    //                     }
    //                     echo json_encode($data);
    //                 }else{
    //                     echo json_encode(array('noKartu' => null, 'response' => '0', 'message' => 'Tidak ada respon dari server BPJS', 'bpjs_date' => $askesDate, 'server_date' => $serverDate, 'data_peserta_lokal' => $array_data_lokal));
    //                 }
    //             }else{
    //                 echo json_encode(array('noKartu' => null, 'response' => '0', 'message' => 'Tidak terkoneksi ke service BPJS', 'data_peserta_lokal' => $array_data_lokal));
    //             }
    //         }
    //     } else {
    //         echo json_encode(array('noKartu' => null, 'response' => '0', 'message' => 'Sub Poliklinik tidak terdaftar di service BPJS, tidak dapat menarik data dari server BPJS', 'data_peserta_lokal' => '0'));
    //     }
    // }
    {
        $param = $this->input->post();
        $param['modul_pengirim'] = !empty($_POST['modul_pengirim']) ? $_POST['modul_pengirim'] : '';
        $data = $this->getNoKartuBPJS($param,$nomor,$history);
        echo json_encode($data);
    }

    public function cek_no_rujukan($no='',$type='nokep')
    {
        $post = $this->input->post();
        $no = !empty($no) ? $no : '';
        $no = !empty($post['no']) ? $post['no'] : $no;
        $data = $this->cekNoRujukan($no,$type);
        echo json_encode($data);
    }

    public function perpanjang_rujukan_hemodialisa($no_rujukan='')
    {
        $data = $this->insertRujukanKhusus($no_rujukan);
        echo json_encode($data);
    }

    public function cek_no_rujukan2($no='',$type='nokep')
    {
        $no = !empty($_POST['no']) ? $_POST['no'] : $no;
        $type = !empty($_POST['type']) ? $_POST['type'] : $type;
        $array_data_lokal = array();
        if (!empty($no)) {
            $skdp = '';
            if ($type == 'nokep') {
                $urlGET = VCLAIM_BPJS_API."Rujukan/RS/Peserta/".$no;
            } else {
                $urlGET = VCLAIM_BPJS_API."Rujukan/RS/".$no;
                $skdp = $this->main_model->getSKDPKunjunganSebelumnya(array('no_rujukan'=>$no));
            }

            $data = array('noKartu' => null, 'response' => '0', 'message' => 'Tidak terkoneksi ke service BPJS', 'data_peserta_lokal' => $array_data_lokal, 'skdp' => $skdp);
            // $isUp = @get_headers($urlGET,1);
            // if (!empty($isUp)) {
                $request = array();

                //cek setting masa berlaku rujukan
                $max_masa_berlaku_surat_rujukan = $this->main_model->hirarkiCekSettingMasaBerlakuRujukan($this->input->post());
                    
                try {
                    $request = Requests::get($urlGET, $this->generateHeaderSEP());
                } catch (Exception $e) {
                    
                }

                $askesDate = !empty($isUp['Date']) ? date('D, d M Y H:i:s e',strtotime($isUp['Date'])) : '';
                $serverDate = date('D, d M Y H:i:s e',time());

                if (!empty($request->body)) {
                    $response = json_decode($request->body);
                    if (!empty($response->response->rujukan->provPerujuk)) {
                        $data = $response->response->rujukan;
                        $data->faskes = 2;

                        $urlGETPeserta = VCLAIM_BPJS_API."Peserta/nokartu/".$data->peserta->noKartu."/tglSEP/".date('Y-m-d');
                        $header_vclaim = $this->generateHeaderSEP();
                        $requestPeserta = Requests::get($urlGETPeserta, $this->generateHeaderSEP());
                        if (!empty($requestPeserta->body) && !empty($response->response->rujukan->peserta)) {
                            $responsePeserta = json_decode($requestPeserta->body);

                            if (VCLAIM_BPJS_VERSION == 2) {
                                $VclaimLzstring = new VclaimLzstring();
                                $decrypted = $VclaimLzstring->string_decrypt_lzstring($responsePeserta->response,$header_vclaim);
                                $decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
                                $responsePeserta->response = json_decode($decompressed);
                            }

                            $data->peserta = $responsePeserta->response->peserta;
                            // $data->peserta = $response->response->rujukan->peserta;
                            $data->skdp = $skdp;
                        } elseif ($type == 'nokep') {
                            $urlGETPeserta = VCLAIM_BPJS_API."Peserta/nokartu/".$no."/tglSEP/".date('Y-m-d');
                            $header_vclaim = $this->generateHeaderSEP();
                            $requestPeserta = Requests::get($urlGETPeserta, $header_vclaim);
                            if (!empty($requestPeserta->body)) {
                                $responsePeserta = json_decode($requestPeserta->body);

                                if (VCLAIM_BPJS_VERSION == 2) {
                                    $VclaimLzstring = new VclaimLzstring();
                                    $decrypted = $VclaimLzstring->string_decrypt_lzstring($responsePeserta->response,$header_vclaim);
                                    $decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
                                    $responsePeserta->response = json_decode($decompressed);
                                }

                                $data->peserta = $responsePeserta->response->peserta;
                                $data->skdp = $skdp;
                            }
                        }
                    }else{
                        if ($type == 'nokep') {
                            $urlGET = VCLAIM_BPJS_API."Rujukan/Peserta/".$no;
                        } else {
                            $urlGET = VCLAIM_BPJS_API."Rujukan/".$no;
                        }
                        
                        try {
                            $request = Requests::get($urlGET, $this->generateHeaderSEP());
                        } catch (Exception $e) {
                            
                        }

                        if (!empty($request->body)) {
                            $response = json_decode($request->body);
                            if (!empty($response->response->rujukan->provPerujuk)) {
                                $data = $response->response->rujukan;
                                $data->faskes = 1;

                                $urlGETPeserta = VCLAIM_BPJS_API."Peserta/nokartu/".$data->peserta->noKartu."/tglSEP/".date('Y-m-d');
                                $header_vclaim = $this->generateHeaderSEP();
                                $requestPeserta = Requests::get($urlGETPeserta, $header_vclaim);
                                if (!empty($requestPeserta->body) && !empty($response->response->rujukan->peserta)) {
                                    $responsePeserta = json_decode($requestPeserta->body);

                                    if (VCLAIM_BPJS_VERSION == 2) {
                                        $VclaimLzstring = new VclaimLzstring();
                                        $decrypted = $VclaimLzstring->string_decrypt_lzstring($responsePeserta->response,$header_vclaim);
                                        $decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
                                        $responsePeserta->response = json_decode($decompressed);
                                    }

                                    $data->peserta = $responsePeserta->response->peserta;
                                    $data->skdp = $skdp;
                                } elseif ($type == 'nokep') {
                                    $urlGETPeserta = VCLAIM_BPJS_API."Peserta/nokartu/".$no."/tglSEP/".date('Y-m-d');
                                    $header_vclaim = $this->generateHeaderSEP();
                                    $requestPeserta = Requests::get($urlGETPeserta, $header_vclaim);
                                    if (!empty($requestPeserta->body)) {
                                        $responsePeserta = json_decode($requestPeserta->body);

                                        if (VCLAIM_BPJS_VERSION == 2) {
                                            $VclaimLzstring = new VclaimLzstring();
                                            $decrypted = $VclaimLzstring->string_decrypt_lzstring($responsePeserta->response,$header_vclaim);
                                            $decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
                                            $responsePeserta->response = json_decode($decompressed);
                                        }

                                        $data->peserta = $responsePeserta->response->peserta;
                                        $data->skdp = $skdp;
                                    }
                                }
                            }else{
                                if ($type == 'nokep') {
                                    $urlGETPeserta = VCLAIM_BPJS_API."Peserta/nokartu/".$no."/tglSEP/".date('Y-m-d');
                                    $header_vclaim = $this->generateHeaderSEP();
                                    $requestPeserta = Requests::get($urlGETPeserta, $header_vclaim);
                                    if (!empty($requestPeserta->body)) {
                                        $responsePeserta = json_decode($requestPeserta->body);

                                        if (VCLAIM_BPJS_VERSION == 2) {
                                            $VclaimLzstring = new VclaimLzstring();
                                            $decrypted = $VclaimLzstring->string_decrypt_lzstring($responsePeserta->response,$header_vclaim);
                                            $decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
                                            $responsePeserta->response = json_decode($decompressed);
                                        }

                                        if (!empty($responsePeserta->response->peserta)) {
                                            $data = array('peserta' => $responsePeserta->response->peserta, 'noKartu' => $no, 'response' => $response, 'message' => !empty($response->metaData->message) ? $response->metaData->message : 'Tidak terkoneksi dengan server BPJS', 'bpjs_date' => $askesDate, 'server_date' => $serverDate, 'skdp' => $skdp, 'max_masa_berlaku_surat_rujukan' => $max_masa_berlaku_surat_rujukan);
                                        } else {
                                            $data = array('noKartu' => $no, 'response' => $response, 'message' => !empty($response->metaData->message) ? $response->metaData->message : 'Tidak terkoneksi dengan server BPJS', 'bpjs_date' => $askesDate, 'server_date' => $serverDate, 'skdp' => $skdp, 'max_masa_berlaku_surat_rujukan' => $max_masa_berlaku_surat_rujukan);

                                        }
                                    }
                                } else {
                                    //jika error dari bpjs bisa dibaca (metaData selain 200), tidak perlu tambahkan 'data_peserta_lokal' => $array_data_lokal
                                    $data = array('noKartu' => null, 'response' => $response, 'message' => !empty($response->metaData->message) ? $response->metaData->message : 'Tidak terkoneksi dengan server BPJS', 'bpjs_date' => $askesDate, 'server_date' => $serverDate, 'skdp' => $skdp, 'max_masa_berlaku_surat_rujukan' => $max_masa_berlaku_surat_rujukan);
                                }
                            }
                        } else {
                            echo json_encode(array('noKartu' => null, 'response' => '0', 'message' => null, 'bpjs_date' => $askesDate, 'server_date' => $serverDate, 'data_peserta_lokal' => $array_data_lokal, 'skdp' => $skdp, 'max_masa_berlaku_surat_rujukan' => $max_masa_berlaku_surat_rujukan));
                        }
                    }
                    echo json_encode($data);
                }else{
                    echo json_encode(array('noKartu' => null, 'response' => '0', 'message' => 'Tidak terkoneksi ke service BPJS', 'bpjs_date' => $askesDate, 'server_date' => $serverDate, 'data_peserta_lokal' => $array_data_lokal, 'skdp' => $skdp, 'max_masa_berlaku_surat_rujukan' => $max_masa_berlaku_surat_rujukan));
                }
            // }else{
            //     echo json_encode(array('noKartu' => null, 'response' => '0', 'message' => 'Tidak terkoneksi ke service BPJS', 'data_peserta_lokal' => $array_data_lokal, 'skdp' => $skdp, 'max_masa_berlaku_surat_rujukan' => $max_masa_berlaku_surat_rujukan));
            // }
        }
    }

    public function update_tgl_pulang()
    {
        $noSEP = !empty($_POST['sep']) ? $_POST['sep'] : '';
        $tglKeluar = !empty($_POST['tgl_pulang']) ? $_POST['tgl_pulang'] : '';
        
        $this->db->select('MRS_KODE');
        if (defined('MRS_ID')) {
            $this->db->where("MRS_ID", MRS_ID);
        } else {
            $this->db->where("MRS_ID", 1);
        }
        $kodeRS = $this->db->get('MST_RS')->row();
        $kodeRS = $kodeRS->MRS_KODE;

        $this->load->library('rest');
        Requests::register_autoloader();

        $update = $this->updateTglPulangSEP($tkpasid = '', $noSEP, $tglKeluar, $kodeRS);
        return $update;
    }

    public function check_inasis(){
        if (!empty($_POST['sep'])) {
            $urlGET = $this->main_model->getUrlBridging('monitoringVerifikasiKlaim').trim($_POST['sep']);
            $header = $this->generateHeaderSEP();
            $request = Requests::get($urlGET, $this->generateHeaderSEP());
            $respon = json_decode($request->body);
            $response = $respon->response->list;
            if (!empty($response[0]->statSep)) {
                // "statSep":{"kdStatSep":"10","ketStatSep":null,"nmStatSep":"10_Klaim_Terima_CBG"}
                $array_update = array(
                        'no_sep' => $_POST['sep'],
                        'kode_status_klaim' => $response[0]->statSep->kdStatSep,
                        'status_klaim' => $response[0]->statSep->nmStatSep,
                        'ket_klaim' => $response[0]->statSep->ketStatSep,
                        'tarifGruper' => $response[0]->byTagihan
                    );

                $update = $this->monitoring_sep_model->updateJaminanINACBG($array_update);

                $res['status'] = 1;
                $res['status_update'] = $update;
                $res['data'] = $response[0]->statSep;
                $res['sep'] = $_POST['sep'];
            } else {
                $res['status'] = 0;
                $res['status_update'] = '-2';
                $res['data'] = $respon;
                $res['sep'] = $_POST['sep'];

                $_POST['log'] = $request->body;
                $log = $this->monitoring_sep_model->logGagalKirimBatchINACBG($_POST);
            }
            echo json_encode($res);
        }
    }

    public function import_reservasi_online() {
        $this->load->library('excel');

        //  Include PHPExcel_IOFactory
        // include 'PHPExcel/IOFactory.php';

        // $inputFileName = getcwd().'\uploads\import\example.xls';
        $inputFileName = getcwd().'\uploads\import\FIX DAFTAR RESERVASI TULIP - ALL(EDIT).xlsx';

        $this->excel->getActiveSheet()->setCellValue('A1', 'LAPORAN DOKTER EXPERTISE');

        //  Read your Excel workbook
        try {
            $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
            $objReader = PHPExcel_IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($inputFileName);
        } catch(Exception $e) {
            die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
        }

        //  Get worksheet dimensions
        $sheet = $objPHPExcel->getSheet(0); 
        $highestRow = $sheet->getHighestRow(); 
        $highestColumn = $sheet->getHighestColumn();

        //  Loop through each row of the worksheet in turn
        for ($row = 2; $row <= $highestRow; $row++){ 
            //  Read a row of data into an array
            $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,
                                            NULL,
                                            TRUE,
                                            FALSE);
            $norm = $rowData[0][0];
            $tgl_kunjungan_raw = $rowData[0][4];
            $tgl_kunjungan_array = explode("/", $tgl_kunjungan_raw);

            $tgl_kunjungan = str_pad($tgl_kunjungan_array[0], 2, "0", STR_PAD_LEFT) . '/' . str_pad($tgl_kunjungan_array[1], 2, "0", STR_PAD_LEFT) . '/' . str_pad($tgl_kunjungan_array[2], 2, "0", STR_PAD_LEFT);

            $jam = rand(7, 21);
            $menit = rand(0, 59);
            $detik = rand(0, 59);
            $tgl_jam_kunjungan = $tgl_kunjungan.' '.str_pad($jam, 2, "0", STR_PAD_LEFT).':'.str_pad($menit, 2, "0", STR_PAD_LEFT).':'.str_pad($detik, 2, "0", STR_PAD_LEFT);

            //  Insert row data array into your database of choice here
            $sql_is_exist = "SELECT COUNT(*) AS TOTAL FROM TRANS_RESERVASI WHERE TRSV_NOMR = '$norm' AND TO_CHAR(TRSV_TGL_RENCANA,'DD/MM/YYYY') = '$tgl_kunjungan'";
            $is_exist = $this->db->query($sql_is_exist)->row();
            if (!empty($is_exist->TOTAL) && $is_exist->TOTAL > 0) {
                $res = 'duplicate';    
            } else {
                $sql = "INSERT INTO TRANS_RESERVASI
                        (
                            TRSV_ID,
                            TRSV_TANGGAL,
                            TRSV_IS_PASIEN_BARU,
                            TRSV_NOMR,
                            TRSV_NAMA,
                            TRSV_TEMPAT_LAHIR,
                            TRSV_TGL_LAHIR,
                            TRSV_JK,
                            TRSV_NOTELP,
                            TRANS_KUNJ_PAS_TKPAS_ID_AWAL,
                            TRSV_NOREG_AWAL,
                            REF_CR_RESERVASI_RCR_KODE,
                            REF_JENIS_PELAYANAN_RJPLY_KODE,
                            MST_SMF_MSMF_KODE,
                            MST_UNIT_INSTALASI_MINS_KODE,
                            MST_RUANG_MSR_KODE,
                            REF_KELAS_RKLS_KODE,
                            TRSV_TGL_RENCANA,
                            TRSV_TGL_BATAS_KONFIRMASI,
                            MST_PEGAWAI_MPG_KODE,
                            TRSV_URUTAN_RESERVASI,
                            TRSV_URUTAN_LVL_CITO,
                            TRSV_PIC,
                            TRSV_NOTELP_PIC,
                            TRSV_KET_RESERVASI,
                            TRANS_KUNJ_PAS_TKPAS_ID_REG,
                            TRSV_NOREG_REGISTRASI,
                            TRSV_INSERTDATE,
                            TRSV_USERINSERT,
                            TRSV_ISBATAL,
                            TRSV_USERBATAL,
                            TRSV_LASTUPDATE,
                            TRSV_USERUPDATE,
                            TRSV_ALAMAT,
                            TRSV_IS_VERIF,
                            MST_KAMAR_RWT_MKRWT_KODE,
                            MST_BED_RWT_MBRWT_KODE,
                            REF_CARA_BAYAR_RCB_KODE,
                            TRSV_NOSURAT,
                            TRSV_NOPST,
                            TRSV_GENDERPST,
                            TRSV_NAMAPST,
                            TRSV_TGL_LAHIR_PST,
                            TRANS_CETAK_DOK_TCDOK_ID
                        )
                        SELECT 
                            (SELECT TO_CHAR(TO_DATE('$tgl_kunjungan','DD/MM/YYYY'), 'YYYYMMDD')|| LPAD(NVL(MAX(TO_NUMBER(SUBSTR(TRSV_ID,9))),0)+1,4,0) AS NEXT_NUMBER FROM TRANS_RESERVASI WHERE SUBSTR(TRSV_ID,0,8) = TO_CHAR(TO_DATE('$tgl_kunjungan','DD/MM/YYYY'), 'YYYYMMDD')) AS TRSV_ID,
                            TO_DATE('$tgl_jam_kunjungan','DD/MM/YYYY HH24:MI:SS')-6 AS TRSV_TANGGAL,
                            0 AS TRSV_IS_PASIEN_BARU,
                            MP.MPAS_NORM AS TRSV_NOMR,
                            MP.MPAS_NAMA AS TRSV_NAMA,
                            MP.MPAS_TMP_LHR AS TRSV_TEMPAT_LAHIR,
                            MP.MPAS_TGL_LHR AS TRSV_TGL_LAHIR,
                            MP.MPAS_GENDER AS TRSV_JK,
                            MP.MPAS_NOTELP AS TRSV_NOTELP,
                            NULL AS TRANS_KUNJ_PAS_TKPAS_ID_AWAL,
                            NULL AS TRSV_NOREG_AWAL,
                            '04' AS REF_CR_RESERVASI_RCR_KODE,
                            '01' AS REF_JENIS_PELAYANAN_RJPLY_KODE,
                            NULL AS MST_SMF_MSMF_KODE,
                            '012801' AS MST_UNIT_INSTALASI_MINS_KODE,
                            NULL AS MST_RUANG_MSR_KODE,
                            NULL AS REF_KELAS_RKLS_KODE,
                            TO_DATE('$tgl_kunjungan','DD/MM/YYYY') AS TRSV_TGL_RENCANA,
                            TO_DATE('$tgl_kunjungan','DD/MM/YYYY') AS TRSV_TGL_BATAS_KONFIRMASI,
                            870 AS MST_PEGAWAI_MPG_KODE,
                            (SELECT NVL(MAX(TO_NUMBER(TRSV_URUTAN_RESERVASI)),0)+1 AS NEXT_NUMBER FROM TRANS_RESERVASI WHERE MST_PEGAWAI_MPG_KODE='870' AND SUBSTR(TRSV_ID,0,8) = TO_CHAR(TO_DATE('$tgl_kunjungan','DD/MM/YYYY'), 'YYYYMMDD')) AS TRSV_URUTAN_RESERVASI,
                            0 AS TRSV_URUTAN_LVL_CITO,
                            NULL AS TRSV_PIC,
                            NULL AS TRSV_NOTELP_PIC,
                            'RESERVASI ONLINE' AS TRSV_KET_RESERVASI,
                            NULL AS TRANS_KUNJ_PAS_TKPAS_ID_REG,
                            NULL AS TRSV_NOREG_REGISTRASI,
                            TO_DATE('$tgl_jam_kunjungan','DD/MM/YYYY HH24:MI:SS')-6 AS TRSV_INSERTDATE,
                            NULL AS TRSV_USERINSERT,
                            0 AS TRSV_ISBATAL,
                            NULL AS TRSV_USERBATAL,
                            SYSDATE AS TRSV_LASTUPDATE,
                            NULL AS TRSV_USERUPDATE,
                            MP.MPAS_ALAMAT AS TRSV_ALAMAT,
                            0 AS TRSV_IS_VERIF,
                            NULL AS MST_KAMAR_RWT_MKRWT_KODE,
                            NULL AS MST_BED_RWT_MBRWT_KODE,
                            (SELECT REF_CR_BYR_RCB_KD FROM (SELECT REF_CR_BYR_RCB_KD FROM MST_PASIEN_IKS WHERE MPASIKS_NOMR = '$norm' ORDER BY MPASIKS_ID DESC) A WHERE ROWNUM = 1) AS REF_CARA_BAYAR_RCB_KODE,
                            NULL AS TRSV_NOSURAT,
                            NULL AS TRSV_NOPST,
                            NULL AS TRSV_GENDERPST,
                            NULL AS TRSV_NAMAPST,
                            NULL AS TRSV_TGL_LAHIR_PST,
                            NULL AS TRANS_CETAK_DOK_TCDOK_ID
                        FROM MST_PASIEN MP
                        WHERE MP.MPAS_NORM = '$norm'";
                $res = $this->db->query($sql);
            }

            echo $row.' '.$res.'<br>';
        }
    }

    public function batch_status_baca_surat() {
        // $sql = "SELECT TLSBC.TLSBC_ID, MU.MST_PEG_MPG_KODE, TUP.MST_UNIT_MSU_KODE FROM TRANS_LOG_STATUS_BACA_SURAT TLSBC
        //         LEFT JOIN MST_USER MU ON MU.MU_USERID = TLSBC.TLSBC_USERINSERT
        //         LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON MU.MST_PEG_MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE AND TUP.TUP_ISAKTIF = 1 AND (SYSDATE BETWEEN TUP.TUP_TGL_SKMULAI AND TUP.TUP_TGL_SKAKHIR)";

        $sql = "SELECT TLSBC.TLSBC_ID, MU.MST_PEG_MPG_KODE, TUP.MST_UNIT_MSU_KODE FROM TRANS_LOG_STATUS_BACA_SURAT TLSBC
                LEFT JOIN MST_USER MU ON MU.MU_USERID = TLSBC.TLSBC_USERINSERT
                LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON MU.MST_PEG_MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE AND TUP.TUP_ISAKTIF = 1 AND (SYSDATE > TUP.TUP_TGL_SKMULAI)";
        $res = $this->db->query($sql)->result();
        if (!empty($res)) {
            foreach ($res as $rkey => $rval) {
                $this->db->set('MST_PEGAWAI_MPG_KODE', $rval->MST_PEG_MPG_KODE);
                $this->db->set('MST_UNIT_MSU_KODE', $rval->MST_UNIT_MSU_KODE);
                $this->db->where('TLSBC_ID', $rval->TLSBC_ID);
                $this->db->update('TRANS_LOG_STATUS_BACA_SURAT');
                echo $rval->TLSBC_ID . '_______' . $rval->MST_PEG_MPG_KODE . '_______' . $rval->MST_UNIT_MSU_KODE . '<br>';
            }
        }
    }

    /* Check data Peserta di Reservasi Rawat Jalan.*/
    // sepertinya tidak terpakai: dikomen pada tgl 31 desember 2021, menunggu laporan error jika ada yg memakai fungsi ini
    // public function getDataPeserta(){   

    //     $noPeserta = !empty($_POST['noPeserta']) ? $_POST['noPeserta'] : '';

    //     // $urlGET = $this->main_model->getUrlBridging('getNoPst').$noPeserta;
    //     $urlGET = VCLAIM_BPJS_API."Peserta/nokartu/".$noPeserta."/tglSEP/".date('Y-m-d');

    //     $isUp = @get_headers($urlGET,1);
    //     if (!empty($isUp)) {
    //         $header_vclaim = $this->generateHeader();
    //         $request = Requests::get($urlGET, $header_vclaim);

    //         $askesDate = !empty($isUp['Date']) ? date('D, d M Y H:i:s e',strtotime($isUp['Date'])) : '';
    //         $serverDate = date('D, d M Y H:i:s e',time());

    //         if (!empty($request->body)) {

    //             $response = json_decode($request->body);

    //             if (VCLAIM_BPJS_VERSION == 2) {
    //                 $VclaimLzstring = new VclaimLzstring();
    //                 $decrypted = $VclaimLzstring->string_decrypt_lzstring($response->response,$header_vclaim);
    //                 $decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
    //                 $response->response = json_decode($decompressed);
    //             }

    //             if (!empty($response->response->peserta)) {
    //                 $data = $response->response->peserta;
    //             }else{
    //                 $data = array('noKartu' => null, 'response' => $response, 'message' => !empty($response->metadata->message) ? $response->metadata->message.'. Gagal mendapat hasil balik dari Server BPJS.' : 'Gagal mendapat hasil balik dari Server BPJS.', 'bpjs_date' => $askesDate, 'server_date' => $serverDate);
    //             }
    //             echo json_encode($data);

    //         }else{
    //             // Null tidak mendapat balasan dari BPJS
    //             echo json_encode(array('noKartu' => null, 'response' => '0', 'message' => 'Tidak mendapatkan hasil balik dari Server BPJS.', 'bpjs_date' => $askesDate, 'server_date' => $serverDate));
    //         }
    //     }else{
    //         echo json_encode(array('noKartu' => null, 'response' => '0', 'message' => 'Tidak terkoneksi ke service BPJS'));
    //     }
    // }

    /* Untuk Batch status Klaim di Feedback Klaim Jaminan.*/
    public function batchStatusInasis(){

        $response = array(
            'status' => TRUE,
            'result' => '',
            'data' => NULL,
            'msg' => ''
        );

        $params = $this->input->post();
        
        if (!empty($params['NO_SEP'])) {
            
            // $urlGET = $this->main_model->getUrlBridging('laporanSEPPeserta').trim($params['NO_SEP']);
            $urlGET = VCLAIM_BPJS_API."sep/sep/integrated/Kunjungan/sep/".$params['NO_SEP'];
            $header = $this->generateHeader();
            $request = Requests::get($urlGET, $this->generateHeader());
            $respon = json_decode($request->body);
            $resList = $respon->response->list;

            echo $respon;

            if (!empty($resList[0]->statSep)) {
                $arrUpdate = array(
                    'NO_SEP' => $params['NO_SEP'],
                    'KODE_STATUS_KLAIM' => $resList[0]->statSep->kdStatSep,
                    'STATUS_KLAIM' => $resList[0]->statSep->nmStatSep,
                    'KETERANGAN_KLAIM' => $resList[0]->statSep->ketStatSep,
                    'TARIF_GROUPER' => $resList[0]->byTagihan
                );

                $response = $this->feedback_klaim_jaminan_inacbg_model->updateStatusKlaim($params, $arrUpdate, false);

            } else {
                $params['log'] = json_decode($request->body).'|'.$urlGET.'|';
                $response = $this->monitoring_sep_model->logGagalupdateStatusKlaim($params);

                $response['status'] = FALSE;
                $response['msg'] = 'No SEP '.$params['NO_SEP'] .' gagal dilakukan batch ke BPJS.';
            }
            echo json_encode($response);
        }
    }

    public function batchUpdateAlamatPPKRS($data_count='10'){
        if ($data_count > 0) {
            $limit = "AND ROWNUM < $data_count";
        } else {
            $limit = "";
        }
        $res = $this->db->query("SELECT (CASE WHEN RJP.RJPPK_KODE = 1 THEN 2 ELSE 1 END) AS JENIS_FASKES, MP.MPPKRS_NAMA AS NAMA_FASKES, MP.MPPKRS_KODE AS KODE_FASKES
                        FROM MST_PPKRS MP
                        JOIN REF_JENIS_PPK RJP ON RJP.RJPPK_KODE = MP.REF_JENIS_PPK_RJPPK_KODE
                        WHERE MPPKRS_ALAMAT IS NULL AND MPPKRS_ISAKTIF = 1 $limit")->result();

        if (!empty($res)) {
            foreach ($res as $rkey => $rval) {
                $urlGET = VCLAIM_BPJS_API."referensi/faskes/".$rval->KODE_FASKES."/".$rval->JENIS_FASKES;
                $header = $this->generateHeaderSEP();
                $request = Requests::get($urlGET, $this->generateHeaderSEP());
                $req = json_decode($request->body);

                if (!empty($req->metaData->code) && $req->metaData->code == '200') {
                    if (!empty($req->response->faskes[0]->nama)) {
                        $ppkrs_alamat = explode(" - ", $req->response->faskes[0]->nama);

                        if (!empty($ppkrs_alamat[1])) {
                            $this->db->set('MPPKRS_ALAMAT',$ppkrs_alamat[1]);
                            $this->db->where('MPPKRS_KODE',$rval->KODE_FASKES);
                            $update = $this->db->update('MST_PPKRS');
                        }

                        echo '<pre>';
                        echo !empty($ppkrs_alamat[1]) ? $rval->KODE_FASKES ." --- ". $ppkrs_alamat[1] . " --- " . $update : '';
                        echo '</pre>';
                    }
                }

                echo '<pre>';
                echo "<h3>".$rval->NAMA_FASKES."</h3>";
                echo "<b>$urlGET</b><br>";
                print_r($req);
                echo '</pre>';
            }
        } else {
            echo "All data have been processed";
        }
    }
}