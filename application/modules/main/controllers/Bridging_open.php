<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bridging_open extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->library('rest');
        $this->load->model(array('main/main_model'));
        $this->load->helper(array('url', 'application'));
		Requests::register_autoloader();
		include APPPATH . "libraries/VclaimLzstring.php";
	}

    public function index()
    {
        echo "hello";
    }

    public function show_header()
    {
        $time = time();
        $data = VCLAIM_BPJS_CUST_ID . '&' . $time;
        $signature = hash_hmac('sha256', $data, VCLAIM_BPJS_CUST_KEY, true);
        $encodedSignature = base64_encode($signature);

        echo "X-cons-id: " . VCLAIM_BPJS_CUST_ID . "<br>";
        echo "X-timestamp:" . $time . "<br>";
        echo "X-signature: " . $encodedSignature;        
    }

	public function generateHeader($content_type='application/json',$method=''){
		$time = time();

        $data = VCLAIM_BPJS_CUST_ID.'&'.$time;

        $signature = hash_hmac('sha256', $data, VCLAIM_BPJS_CUST_KEY, true);
        $encodedSignature = base64_encode($signature);

        $header = '';

        if (!empty($signature)) {
        	if (!empty($method) && $method == 'delete') {
                $header = array(
                        //'X-HTTP-Method-Override: DELETE',
                        // 'Accept: application/json',
                        'X-cons-id: ' . VCLAIM_BPJS_CUST_ID,
                        'X-Timestamp: ' . $time,
                        'X-Signature: ' . $encodedSignature,
                        // 'Content-Type: ' .  $content_type . '',
                        'user_key: ' . VCLAIM_BPJS_USER_KEY
                    );
            }else{
                $header = array(
    	                'Accept' => 'application/json',
    	                'X-cons-id' => VCLAIM_BPJS_CUST_ID,
    	                'X-Timestamp' => $time,
    	                'X-Signature' => $encodedSignature,
    	                'Content-Type' => $content_type,
                        'user_key' => VCLAIM_BPJS_USER_KEY
                    );
            }
        }

        return $header;
	}

    public function list_surat_kontrol()
    {   
        $nomor = !empty($_POST['nomor']) ? $_POST['nomor'] : '';
        $bulan = !empty($_POST['bulan']) ? $_POST['bulan'] : date('d');
        $tahun = !empty($_POST['tahun']) ? $_POST['tahun'] : date('Y');
        $tipe = !empty($_POST['tipe']) ? $_POST['tipe'] : '2';
        $modul_pengirim = !empty($_POST['modul_pengirim']) ? $_POST['modul_pengirim'] : '';

        if (!empty($nomor)) {
            $urlGET = VCLAIM_BPJS_API."RencanaKontrol/ListRencanaKontrol/Bulan/$bulan/Tahun/$tahun/Nokartu/$nomor/filter/$tipe";

            $isUp = @get_headers($urlGET,1);
            if (!empty($isUp)) {
                $header_vclaim = $this->generateHeader();
                $request = Requests::get($urlGET, $header_vclaim);

                $askesDate = !empty($isUp['Date']) ? date('D, d M Y H:i:s e',strtotime($isUp['Date'])) : '';
                $serverDate = date('D, d M Y H:i:s e',time());

                if (!empty($request->body)) {
                    $response = json_decode($request->body);

                    if (VCLAIM_BPJS_VERSION == 2) {
                        $VclaimLzstring = new VclaimLzstring();
                        $decrypted = $VclaimLzstring->string_decrypt_lzstring($response->response,$header_vclaim);
                        $decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
                        $response->response = json_decode($decompressed);
                    }

                    echo json_encode(array('status' => 1, 'response' => $response, 'message' => null, 'bpjs_date' => $askesDate, 'server_date' => $serverDate));
                }else{
                    echo json_encode(array('status' => 0, 'response' => '0', 'message' => null, 'bpjs_date' => $askesDate, 'server_date' => $serverDate));
                }
            }else{
                echo json_encode(array('status' => 0, 'response' => '0', 'message' => 'Tidak terkoneksi ke service BPJS '.$urlGET));
            }
        } else {
            echo json_encode(array('status' => 0, 'response' => '0', 'message' => 'Parameter kosong'));
        }
    }

    public function hapus_surat_kontrol($no_surat_kontrol='')
    {
        $nomor = !empty($no_surat_kontrol) ? $no_surat_kontrol : '';
        $nomor = !empty($_POST['nomor']) ? $_POST['nomor'] : $nomor;

        if (!empty($nomor)) {
            $header_vclaim = $this->generateHeader('','delete');
            $url = VCLAIM_BPJS_API."/RencanaKontrol/Delete";

            $data = array("request"=> array(
                            "t_suratkontrol"=>array(
                                "noSuratKontrol"=> $nomor,
                                "user"=> "Sardjito"
                                )
                            )
                        );

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "DELETE",
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => $header_vclaim,
            ));

            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if ($err) {
                echo "cURL Error #:" . $err;
            } else {
                echo $response;
            }
        } else {
            echo json_encode(array('status' => 0, 'response' => '0', 'message' => 'Parameter kosong'));
        }
    }

    public function getNoKartu()
    {   
        $nomor = !empty($_POST['nomor']) ? $_POST['nomor'] : '';
        $jenis_identitas = !empty($_POST['jenis_identitas']) ? $_POST['jenis_identitas'] : 'nokep';
        $modul_pengirim = !empty($_POST['modul_pengirim']) ? $_POST['modul_pengirim'] : '';

        if (!empty($nomor)) {
            switch ($jenis_identitas) {
                case 'nokep':
                    $urlGET = VCLAIM_BPJS_API."Peserta/nokartu/".$nomor."/tglSEP/".date('Y-m-d');
                    break;
                case 'nik':
                    $urlGET = VCLAIM_BPJS_API."Peserta/nik/".$nomor."/tglSEP/".date('Y-m-d');
                    break;
            }

            $isUp = @get_headers($urlGET,1);
            if (!empty($isUp)) {
                $header_vclaim = $this->generateHeader();
                // $request = Requests::get($urlGET, $header_vclaim);
                $params = array(
                    'type' => 'GET',
                    'url' => $urlGET,
                    'header' => $header_vclaim,
                    'data' => '',
                    'convert_header' => true
                );

                $request = curlNative($params);
                if (!empty($request->body)) {
                    $response = json_decode($request->body);
                    $response->response = $this->decryptLzstring($response->response,$header_vclaim);
                    if (!empty($response->response->peserta)) {
                        $data = $response->response->peserta;
                        $history = $this->cek_no_rujukan($data->noKartu,'nokep',array('is_skip_check_status_peserta'=>1,'return'=>'array'));
                        $data->history = !empty($history->history) ? $history->history : array();
                    }else{
                        $data = array('noKartu' => null, 'response' => $response, 'message' => !empty($response->metaData->message) ? $response->metaData->message : $response->metaData->message);
                    }
                    echo json_encode($data);
                }else{
                    echo json_encode(array('noKartu' => null, 'response' => '0', 'message' => null, 'bpjs_date' => $askesDate, 'server_date' => $serverDate));
                }
            }else{
                echo json_encode(array('noKartu' => null, 'response' => '0', 'message' => 'Tidak terkoneksi ke service BPJS '.$urlGET));
            }
        }
    }

    public function cek_no_rujukan($no='',$type='nokep',$param=array())
    {
        $data_pcare = $this->cekNoRujukanPcare($no,$type);
        $data_faskes2 = $this->cekNoRujukanFaskes2($no,$type);
        $modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
        $modul_pengirim = (empty($param['modul_pengirim']) && !empty($post['modul_pengirim'])) ? $post['modul_pengirim'] : '';
        $data = (object) array();

        if (!empty($data_faskes2->noKunjungan)) {
            $data = $data_faskes2;
            if (!empty($data_pcare->history)) {
                $data->history = array_merge($data_faskes2->history,$data_pcare->history);
            }
        } elseif (!empty($data_pcare->noKunjungan)) {
            $data = $data_pcare;
        }


        if (!isset($param['is_skip_check_status_peserta'])) {
            $no_kartu_dari_response = !empty($data_pcare->peserta->noKartu) ? $data_pcare->peserta->noKartu : '';
            $no_kartu_dari_response = !empty($data_faskes2->peserta->noKartu) ? $data_faskes2->peserta->noKartu : $no_kartu_dari_response;
            $no_kartu_dari_response = ($type == 'nokep' && empty($no_kartu_dari_response)) ? $no : $no_kartu_dari_response;

            //cek kembali status peserta per hari ini
            $URL_WS_VCLAIM_ACTIVE = (in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) ? VCLAIM_BPJS_API_V2 : VCLAIM_BPJS_API;
            $urlGETPeserta = $URL_WS_VCLAIM_ACTIVE."Peserta/nokartu/".$no_kartu_dari_response."/tglSEP/".date('Y-m-d');

            // cek server
            $isUp = @get_headers($urlGETPeserta,1);
            if (empty($isUp)) {
                $data = array('status'=>0,'message'=>'Sedang ada gangguan koneksi ke server BPJS.');
                if ($param['return'] == 'array') {
                    return $data;
                } else {
                    echo json_encode($data);
                }
                exit;
            }
            
            $header_vclaim = $this->generateHeader();
            $requestPeserta = Requests::get($urlGETPeserta, $header_vclaim);
            if (!empty($requestPeserta->body)) {
                $res_peserta = json_decode($requestPeserta->body);
                $res_peserta->response = $this->decryptLzstring($res_peserta->response,$header_vclaim);
                if (!empty($res_peserta->response->peserta)) {
                    $data->peserta = $res_peserta->response->peserta;
                    $data->skdp = $this->main_model->getSKDPKunjunganSebelumnya(array('no_rujukan'=>$no));
                }
            }
        }

        if ($param['return'] == 'array') {
            return $data;
        } else {
            echo json_encode($data);
        }
    }

    public function cekNoRujukanFaskes2($no='',$type='nokep',$param=array())
    {
        $post = $this->input->post();
        
        $no = !empty($post['no']) ? $post['no'] : $no;
        $type = !empty($post['type']) ? $post['type'] : $type;
        $modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
        $modul_pengirim = (empty($param['modul_pengirim']) && !empty($post['modul_pengirim'])) ? $post['modul_pengirim'] : '';
        $array_data_lokal = array();
        $URL_WS_VCLAIM_ACTIVE = (in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) ? VCLAIM_BPJS_API_V2 : VCLAIM_BPJS_API;

        if ($type == 'nokep') {
            $urlGET = $URL_WS_VCLAIM_ACTIVE."Rujukan/RS/List/Peserta/".$no;
        } else {
            $urlGET = $URL_WS_VCLAIM_ACTIVE."Rujukan/RS/".$no;
        }
        
        $request = array();
        $data = array('noKartu' => $no, 'response' => '0', 'message' => 'Tidak terkoneksi ke service BPJS.');

        // cek server
        $isUp = @get_headers($urlGET,1);
        if (empty($isUp)) {
            return $data;
        }
            
        $header_vclaim = $this->generateHeader();
        try { $request = Requests::get($urlGET, $header_vclaim); } catch (Exception $e) {}

        if (!empty($request->body)) {
            $res_rujukan = json_decode($request->body);
            $res_rujukan->response = $this->decryptLzstring($res_rujukan->response,$header_vclaim);
            
            if (!empty($res_rujukan->response->rujukan)) { //jika ada rujukan
                if (is_array($res_rujukan->response->rujukan)) {
                    $data = $res_rujukan->response->rujukan[0];
                    $data->history = json_decode(json_encode($res_rujukan->response->rujukan), true);
                } else {
                    $data = $res_rujukan->response->rujukan;
                }
                $data->faskes = 2;
            } else {
                $data['message'] = !empty($res_rujukan->metaData->message) ? $res_rujukan->metaData->message : 'Tidak terkoneksi dengan server BPJS....';
            }
        }
        return $data;
    }

    public function cekNoRujukanPcare($no='',$type='nokep',$param=array())
    {
        $post = $this->input->post();

        $no = !empty($post['no']) ? $post['no'] : $no;
        $type = !empty($post['type']) ? $post['type'] : $type;
        $modul_pengirim = !empty($param['modul_pengirim']) ? $param['modul_pengirim'] : '';
        $modul_pengirim = (empty($param['modul_pengirim']) && !empty($post['modul_pengirim'])) ? $post['modul_pengirim'] : '';
        $array_data_lokal = array();

        $URL_WS_VCLAIM_ACTIVE = (in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) ? VCLAIM_BPJS_API_V2 : VCLAIM_BPJS_API;

        if ($type == 'nokep') {
            $urlGET = $URL_WS_VCLAIM_ACTIVE."Rujukan/List/Peserta/".$no;
        } else {
            $urlGET = $URL_WS_VCLAIM_ACTIVE."Rujukan/".$no;
        }

        $request = array();
        $data = array('noKartu' => $no, 'response' => '0', 'message' => 'Tidak terkoneksi ke service BPJS.');
        
        // cek server
        $isUp = @get_headers($urlGET,1);
        if (empty($isUp)) {
            return $data;
        }
        
        $header_vclaim = $this->generateHeader();
        try { $request = Requests::get($urlGET, $header_vclaim); } catch (Exception $e) {}

        if (!empty($request->body)) {
            $res_rujukan = json_decode($request->body);
            $res_rujukan->response = $this->decryptLzstring($res_rujukan->response,$header_vclaim);
            
            if (!empty($res_rujukan->response->rujukan)) { //jika ada rujukan
                if (is_array($res_rujukan->response->rujukan)) {
                    $data = $res_rujukan->response->rujukan[0];
                    $data->history = json_decode(json_encode($res_rujukan->response->rujukan), true);
                } else {
                    $data = $res_rujukan->response->rujukan;
                }
                $data->faskes = 1;
            } else {
                $data['message'] = !empty($res_rujukan->metaData->message) ? $res_rujukan->metaData->message : 'Tidak terkoneksi dengan server BPJS....';
            }
        }
        return $data;
    }

    public function create_sep() {
        $post = $this->input->post();
        $ret = createSep($post);
        echo json_encode($ret);
    }

    public function cek_status_fingerprint()
    {
        $post = $this->input->post();
        if (!empty($post['no_kartu']) && !empty($post['tgl_pelayanan'])) {
            $this->load->library('rest');
            Requests::register_autoloader();
            $urlSEP = VCLAIM_BPJS_API_V2.'SEP/FingerPrint/Peserta/'.$post['no_kartu'].'/TglPelayanan/'.$post['tgl_pelayanan'];
            $isUp = @get_headers($urlSEP);
            if (!empty($isUp)) {
                $header_vclaim = $this->generateHeader('application/x-www-form-urlencoded');
                $response = Requests::get($urlSEP, $header_vclaim);
                $ret = json_decode($response->body);

                if (VCLAIM_BPJS_VERSION == 2 || in_array($modul_pengirim, MODULE_YG_SUDAH_VCLAIM_V2)) {
                    if (!empty($ret->response)) {
                        $ret->response = $this->decryptLzstring($ret->response,$header_vclaim);
                    }
                }
            } else {
                $ret = array('metaData'=>array('code'=>201,'message'=>'Tidak terkoneksi dengan server BPJS'));
            }
        } else {
            $ret = array('metaData'=>array('code'=>201,'message'=>'parameter No Kartu dan Tgl Pelayanan harap dilengkapi'));
        }
        echo json_encode($ret);
    }

    public function logWSToDb($params = array()) {
        $this->load->model('sys/sys_model');
        $this->sys_model->saveWSLogToDb($params);
    }

    public function decryptLzstring($encrypted_string='',$header='')
    {
        include_once(APPPATH . "libraries/VclaimLzstring.php");
        $VclaimLzstring = new VclaimLzstring();
        $decrypted = $VclaimLzstring->string_decrypt_lzstring($encrypted_string,$header);
        $decompressed = $VclaimLzstring->decompress_lzstring($decrypted);
        $decompressed_array = json_decode($decompressed);
        return $decompressed_array;
    }

    public function decrypt_lzstring() {
        $ret = array('status'=>0,'data'=>array(),'message'=>'');
        $post = $this->input->post();
        if (!empty($post['timestamp'])) {
            if (!empty($post['signature'])) {
                if (!empty($post['string'])) {
                    $header = array(
                                'Accept' => 'application/json',
                                'X-cons-id' => VCLAIM_BPJS_CUST_ID,
                                'X-Timestamp' => $post['timestamp'],
                                'X-Signature' => $post['signature'],
                                'Content-Type' => 'application/x-www-form-urlencoded',
                                'user_key' => VCLAIM_BPJS_USER_KEY
                            );
                    $ret['data'] = $this->decryptLzstring($post['string'],$header);
                    $ret['status'] = 1;
                    $ret['message'] = 'Proses decrypt sudah dilakukan';
                } else {
                    $ret['message'] = 'String encrypted kosong';
                }
            } else {
                $ret['message'] = 'Signature kosong';
            }
        } else {
            $ret['message'] = 'Timestamp kosong';
        }
        echo json_encode($ret);
    }

    public function pdf_general_consent($id='',$save_to_file=0)
    {
        $this->load->model(array('registrasi/reg_rawat_inap_model'));
        if (empty($id)) {
            redirect('registrasi/reg_rawat_inap/homepage_general_consent');
        }
        $this->load->library('Pdf');
        $data = array();
        $param = array('tgc_id'=>base64_decode($id));
        $data['general_consent'] = $this->reg_rawat_inap_model->getGeneralConsentData($param);
        $data['save_to_file'] = $save_to_file;
        $data['upload_folder'] = FCPATH . 'tmp_mount' . DIRECTORY_SEPARATOR . 'gc';
        $this->load->view('registrasi/view_general_consent_pdf', $data);
    }

    public function send_pdf_general_consent($id='')
    {
        $this->load->model(array('registrasi/reg_rawat_inap_model'));
        $this->pdf_general_consent($id,1);
        $param = array('tgc_id'=>base64_decode($id));
        $gc = $this->reg_rawat_inap_model->getGeneralConsentData($param);

        $filename = !empty($gc['general_consent']->TGC_ID) ? 'general_consent_'.$gc['general_consent']->TGC_ID.'.pdf' : 'general_consent.pdf';

        $array_server_wa = array('3','4');
        $used_server_wa = $array_server_wa[array_rand($array_server_wa)];
        $noHp = !empty($gc['general_consent']->NO_TELP) ? $gc['general_consent']->NO_TELP : '081268442780';
        ////$kirim = simetris_wa($noHp, "Terlampir adalah General Consent pasien ".$gc['general_consent']->NAMA_PASIEN, base_url('tmp_mount') . '/gc/' . $filename, $used_server_wa, 'array', "general consent IRNA", 4); //matikan 20240109 karena ke ban lagi
        echo json_encode($kirim, JSON_UNESCAPED_SLASHES);
    }

    public function load_dokumen(){
        $this->load->model(array('sign/sign_model'));
        $id_bsre = $this->input->get('id_bsre');
        $id_trans = $this->input->get('id_trans');
        $token = $this->input->get('token');

        $id_data = $this->input->get('id_data');
        $id_data_detail = $this->input->get('id_data_detail');
        $kode_kategori_dokumen = $this->input->get('kode_kategori_dokumen');
        if((!empty($id_trans) && !empty($id_bsre)) || !empty($token) || (!empty($kode_kategori_dokumen) && !empty($id_data))){
            $params = array(
                'id_bsre' => $id_bsre, 
                'id_trans' => $id_trans, 
                'token' => $token,
                'id_data' => $id_data, 
                'kategori' => $kode_kategori_dokumen, 
                'id_data_detail' => $id_data_detail
            );
            $infoDok = $this->sign_model->dataTransDigitalSign($params);
            if(!empty($infoDok)){
                $dokSetting = $infoDok->SET_FILE_SHAR_SERV_SFSSERV_KOD;
                $dokPath = $infoDok->TDD_LOKASI_DOKUMEN;
                $fullPath = $infoDok->TDD_NAMA_DOKUMEN;
                if(!empty($dokPath)){
                    $fullPath = $dokPath."/".$fullPath;
                }
                getContentFileServer($dokSetting, $fullPath, 'Content-Type: application/pdf', 'kodeVar');
            }else{
                echo "Dokumen tidak ditemukan";
            }
        }else{
            echo "Identitas dokumen kosong";
        }
    }

    public function send_wa_monitoring_cetak()
    {
//      ini_set('display_errors', '1');
//      ini_set('display_startup_errors', '1');
//      error_reporting(E_ALL);
        $post = $this->input->post();
        $array_server_wa = array('3','4');
        $used_server_wa = $array_server_wa[array_rand($array_server_wa)];
        $noHp = !empty($post['no_telp']) ? $post['no_telp'] : '081268442780';
        $file_url = !empty($post['file_url']) ? $post['file_url'] : '';
        $array_file_url = explode("/load_dokumen/", $file_url);
        $change_to_bridging_open_url = !empty($array_file_url[1]) ? site_url('main/bridging_open/load_dokumen/') . $array_file_url[1] : '';
        $nama_pasien = $post['nama_pasien'];
        $jenis_dokumen = !empty($post['jenis_dokumen']) ? $post['jenis_dokumen'] : '';
        $jenis_app = !empty($post['jenis_app']) ? $post['jenis_app'] : '';
        $message = "Terlampir dokumen '". $jenis_dokumen . "' untuk pasien '" . $nama_pasien . "'.";
        $app_message = 'Dokumen '. $jenis_app;
		$kat_dokumen = !empty($post['kode_kategori_dokumen']) ? $post['kode_kategori_dokumen'] : '';

		if (!empty($kat_dokumen) && $kat_dokumen == RKDD_KODE_SKDP && !ENABLE_KIRIM_WA_SURAT_KONTROL) {
			echo json_encode(array(
				'status' => 0,
				'message' => 'Mohon maaf, dengan pertimbangan pengurangan beban sistem, maka untuk sementara pengiriman dokumen surat kontrol <b>melalui WhatsApp dihentikan</b>. 
				Sebagai penggantinya, silakan arahkan pasien untuk <b>menginstal aplikasi Klik Sardjito Aja untuk mendownload surat kontrol secara mandiri</b> melalui aplikasi tersebut.'
			), JSON_UNESCAPED_SLASHES);
		} else {
			$check_sended_wa = check_antrian_wa($noHp, $app_message);
			if ($check_sended_wa['status'] == 0) {
				$kirim = simetris_wa($noHp, $message, $change_to_bridging_open_url, $used_server_wa, 'array', $app_message, 4);
				echo json_encode($kirim, JSON_UNESCAPED_SLASHES);
			} else {
				$check_sended_wa['status'] = 0;
				echo json_encode($check_sended_wa, JSON_UNESCAPED_SLASHES);
			}
		}
    }
    public function format_pesan_monitoring_cetak($jenis_dokumen='', $nama_pasien='')
    {
        $templates = array(
            "Terlampir dokumen {jenis_dokumen} untuk pasien {nama_pasien}.",
            "Pasien {nama_pasien} yang terhormat, berikut terlampir dokumen {jenis_dokumen}.".
            "Berikut kami kirimkan dokumen {jenis_dokumen} atas nama pasien {nama_pasien}.",
            "Berikut dokumen {jenis_dokumen} untuk pasien {nama_pasien}. Harap simpan dokumen ini dengan baik.",
            "Terlampir dokumen {jenis_dokumen} atas nama pasien {nama_pasien}."
        );
        $idx = rand(0, count($templates));
        return str_replace(array('{jenis_dokumen}', '{nama_pasien}'), array($jenis_dokumen, '*'.$nama_pasien.'*'), $templates[$idx]);
    }

    public function send_antrean_bpjs($kunj_id='')
    {
        if (!empty($kunj_id)) {
            $this->load->model('registrasi/reg_rawat_jalan_model');
            $res = $this->reg_rawat_jalan_model->getParamTambahAntreanOnline(array('tkpas_id'=>$kunj_id));
            $param_antrean = array(
                "kodebooking" => !empty($res->KODEBOOKING) ? $res->KODEBOOKING : '',
                "jenispasien" => !empty($res->JENISPASIEN) ? $res->JENISPASIEN : '',
                "nomorkartu" => !empty($res->NOMORKARTU) ? $res->NOMORKARTU : '',
                "nik" => !empty($res->NIK) ? $res->NIK : '',
                "nohp" => (!empty($res->NOHP) && $res->NOHP !== '-') ? $res->NOHP : '0000000000',
                "kodepoli" => !empty($res->KODEPOLI) ? $res->KODEPOLI : '',
                "namapoli" => !empty($res->NAMAPOLI) ? $res->NAMAPOLI : '',
                "pasienbaru" => !empty($res->PASIENBARU) ? $res->PASIENBARU : 0,
                "norm" => !empty($res->NORM) ? $res->NORM : '',
                "tanggalperiksa" => !empty($res->TANGGALPERIKSA) ? $res->TANGGALPERIKSA : '',
                "kodedokter" => !empty($res->KODEDOKTER) ? $res->KODEDOKTER : '',
                "namadokter" => !empty($res->NAMADOKTER) ? $res->NAMADOKTER : '',
                "jampraktek" => !empty($res->JAMPRAKTEK) ? $res->JAMPRAKTEK : '08:00-16:00',
                "jeniskunjungan" => !empty($res->JENISKUNJUNGAN) ? $res->JENISKUNJUNGAN : '',
                "nomorreferensi" => !empty($res->NOMORREFERENSI) ? $res->NOMORREFERENSI : '',
                "nomorantrean" => !empty($res->NOMORANTREAN) ? $res->NOMORANTREAN : '',
                "angkaantrean" => !empty($res->ANGKAANTREAN) ? $res->ANGKAANTREAN : '',
                "estimasidilayani" => !empty($res->ESTIMASIDILAYANI) ? (intval($res->ESTIMASIDILAYANI) + 3600000) : '',
                "sisakuotajkn" => (!empty($res->SISAKUOTAJKN) && $res->SISAKUOTAJKN > 0) ? $res->SISAKUOTAJKN : 0,
                "kuotajkn" => !empty($res->KUOTAJKN) ? $res->KUOTAJKN : 0,
                "sisakuotanonjkn" => (!empty($res->SISAKUOTANONJKN) && $res->SISAKUOTANONJKN > 0) ? $res->SISAKUOTANONJKN : 0,
                "kuotanonjkn" => !empty($res->KUOTANONJKN) ? $res->KUOTANONJKN : 0,
                "keterangan" => "Peserta harap 30 menit lebih awal guna pencatatan administrasi.",
            );
            if (!empty($param_antrean['kodebooking'])) {
                if (empty($param_antrean['nomorreferensi'])) {
                    $sql3 = "SELECT TKPAS_NOSURAT FROM TRANS_KUNJ_PASIEN WHERE TKPAS_ID_UTAMA = (
                                SELECT TKPAS_ID_UTAMA FROM TRANS_KUNJ_PASIEN WHERE TKPAS_KODE_BOOKING = '".$res->KODEBOOKING."'
                            ) AND TKPAS_NOSURAT IS NOT NULL AND TKPAS_ISBATAL = 0";
                    $res3 = $this->db->query($sql3)->row();
                    $param_antrean['nomorreferensi'] = !empty($res3->TKPAS_NOSURAT) ? $res3->TKPAS_NOSURAT : '';
                }
                //$url = site_url('api/bpjs/tambah_antrian');
                $url = 'http://simetris.rss/api/bpjs/tambah_antrian';
                $this->load->library('rest');
                Requests::register_autoloader();
                $tambahAntrean = Requests::post($url, NULL,$param_antrean);

                $this->logWSToDb(array(
                        'tipe_request' => 'POST',
                        'url' => $url,
                        'fungsi_server' => 'reg_rawat_jalan.php line '.__LINE__,
                        'fungsi_client' => 'tambah antrean loket IRJ',
                        'parameter_kirim' => json_encode($param_antrean),
                        'response' => json_encode($tambahAntrean->body),
                        'user' => 1,
                    ));

                if (!empty($res->TANGGALJAMANTREAN) && $res->IS_PASIEN_BARU == 1) {
                    $milliseconds_anjungan_antrian = $this->date_to_miliseconds($res->TANGGALJAMANTREAN);
                    $milliseconds_registrasi = $this->date_to_miliseconds($res->TANGGALJAMPERIKSA);

                    $res_taskid_1 = $this->update_task_id($param_antrean['kodebooking'],1,$milliseconds_anjungan_antrian);
                    $res_taskid_2 = $this->update_task_id($param_antrean['kodebooking'],2,$milliseconds_registrasi);
                }
            }
            echo json_encode($tambahAntrean);
        }
    }

    public function ajax_resend_antrean_online() {
        $post = $this->input->post();
        $ret = array('param'=>array());

        if (!empty($post['kode_booking'])) {
            $sql2 = "SELECT
                    TKP.TKPAS_KODE_BOOKING AS KODEBOOKING,
                    (CASE WHEN TCB.TCBYR_JNS_BAYAR = '04.06' THEN 'JKN' ELSE 'NON JKN' END) JENISPASIEN,
                    (CASE WHEN TCB.TCBYR_JNS_BAYAR = '04.06' THEN TCB.TCBYR_NOPST ELSE '' END) AS NOMORKARTU,
                    MP.MPAS_NOIDENT AS NIK,
                    MP.MPAS_NOTELP AS NOHP,
                    MDB.MDBPJS_SPESIALISASI_BPJS AS KODEPOLI,
                    MINS.MINS_NAMA AS NAMAPOLI,
                    MINS.MINS_KODE AS KODEPOLIRS,
                    MPG.MPG_KODE AS KODEDOKTERRS,
                    TO_CHAR(TKP.TKPAS_TGL_REG,'DD-MM-YYYY') AS TANGGALPERIKSA_DMY,
                    0 AS PASIENBARU,
                    MP.MPAS_NORM AS NORM,
                    TO_CHAR(TKP.TKPAS_TGL_REG,'YYYY-MM-DD') AS TANGGALPERIKSA,
                    MDB.MDBPJS_KODE_BPJS AS KODEDOKTER,
                    TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) NAMADOKTER,
                    (SELECT TO_CHAR(MPDKR_JAM_AWAL,'HH24:MI')||'-'||TO_CHAR(MPDKR_JAM_AKHIR,'HH24:MI') JAMPRAKTEK
                        FROM MST_PRAKTEK_DOKTER
                        WHERE MST_INSTALASI_MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE AND MST_PEG_MPG_KODE = MPG.MPG_KODE
                        AND UPPER(MPDKR_HARI) =
                        (SELECT UPPER(RHARI_NAMA) FROM REF_HARI WHERE RHARI_KODE_DB = TO_CHAR(TKP.TKPAS_TGL_REG,'D'))
                        AND SYSDATE BETWEEN NVL(MPDKR_TGL_MULAI,TKP.TKPAS_TGL_REG-1) AND NVL(MPDKR_TGL_AKHIR,TKP.TKPAS_TGL_REG+1)
                        AND MPDKR_ISAKTIF = 1
                    ) AS JAMPRAKTEK,
                    1 AS JENISKUNJUNGAN,
                    (CASE WHEN TCB.TCBYR_JNS_BAYAR = '04.06' THEN TKP.TKPAS_NOSURAT ELSE '' END) NOMORREFERENSI,
                    TKP.TKPAS_NO_URUT_DOKTER AS ANGKAANTREAN,
                    TKP.TKPAS_NO_URUT_DOKTER||'-'||NVL(TKP.TKPAS_SHIFT,1) AS NOMORANTREAN,
                    ((TKP.TKPAS_TGL_REG-TO_DATE('01/01/1970','MM/DD/YYYY'))*24*60*60*1000) - (6*3600000) AS ESTIMASIDILAYANI,
                    (50-(SELECT MAX(TKPAS_NO_URUT_DOKTER) FROM TRANS_KUNJ_PASIEN TKPX WHERE TKPX.MST_UNIT_INSTALASI_MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE AND TKPX.MST_PEGAWAI_MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE)) AS SISAKUOTAJKN,
                    50 AS KUOTAJKN,
                    (50-(SELECT MAX(TKPAS_NO_URUT_DOKTER) FROM TRANS_KUNJ_PASIEN TKPX WHERE TKPX.MST_UNIT_INSTALASI_MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE AND TKPX.MST_PEGAWAI_MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE)) AS SISAKUOTANONJKN,
                    50 AS KUOTANONJKN
                FROM TRANS_KUNJ_PASIEN TKP
                INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE
                INNER JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
                INNER JOIN TRANS_CARA_BAYAR TCB ON TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TCB.TCBYR_NO_URUT = 1
                INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
                INNER JOIN MAP_DOKTER_BPJS MDB ON MDB.MST_PEGAWAI_MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE AND MDB.MDBPJS_ISAKTIF = 1 AND MDB.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
                WHERE TKP.TKPAS_KODE_BOOKING = '".$post['kode_booking']."'";

            $res = $this->db->query($sql2)->row();

            if (!empty($res)) {
                $tgl_jam_periksa = $this->reg_rawat_jalan_model->countJamPeriksa($res->TANGGALPERIKSA_DMY,$res->KODEPOLIRS,$res->ANGKAANTREAN,$res->KODEDOKTERRS);
                date_default_timezone_set("Asia/Bangkok");
                $res->ESTIMASIDILAYANI = !empty($tgl_jam_periksa['jam_periksa']) ? 1000 * strtotime($tgl_jam_periksa['jam_periksa']) : '';
                $res->TGL_JAM_DILAYANI = $tgl_jam_periksa;

                $param_antrean = array(
                    "kodebooking" => $res->KODEBOOKING,
                    "jenispasien" => !empty($res->JENISPASIEN) ? $res->JENISPASIEN : '',
                    "nomorkartu" => !empty($res->NOMORKARTU) ? $res->NOMORKARTU : '',
                    "nik" => !empty($res->NIK) ? $res->NIK : '',
                    "nohp" => (!empty($res->NOHP) && $res->NOHP !== '-') ? $res->NOHP : '0000000000',
                    "kodepoli" => !empty($res->KODEPOLI) ? $res->KODEPOLI : '',
                    "namapoli" => !empty($res->NAMAPOLI) ? $res->NAMAPOLI : '',
                    "pasienbaru" => !empty($res->PASIENBARU) ? $res->PASIENBARU : 0,
                    "norm" => !empty($res->NORM) ? $res->NORM : '',
                    "tanggalperiksa" => !empty($res->TANGGALPERIKSA) ? $res->TANGGALPERIKSA : '',
                    "kodedokter" => !empty($res->KODEDOKTER) ? $res->KODEDOKTER : '',
                    "namadokter" => !empty($res->NAMADOKTER) ? $res->NAMADOKTER : '',
                    "jampraktek" => !empty($res->JAMPRAKTEK) ? $res->JAMPRAKTEK : '08:00-16:00',
                    "jeniskunjungan" => !empty($res->JENISKUNJUNGAN) ? $res->JENISKUNJUNGAN : '',
                    "nomorreferensi" => !empty($res->NOMORREFERENSI) ? $res->NOMORREFERENSI : '',
                    "nomorantrean" => !empty($res->NOMORANTREAN) ? $res->NOMORANTREAN : '',
                    "angkaantrean" => !empty($res->ANGKAANTREAN) ? $res->ANGKAANTREAN : '',
                    "estimasidilayani" => !empty($res->ESTIMASIDILAYANI) ? ($res->ESTIMASIDILAYANI + 3600000) : '',
                    "sisakuotajkn" => (!empty($res->SISAKUOTAJKN) && $res->SISAKUOTAJKN > 0) ? $res->SISAKUOTAJKN : 0,
                    "kuotajkn" => !empty($res->KUOTAJKN) ? $res->KUOTAJKN : 0,
                    "sisakuotanonjkn" => (!empty($res->SISAKUOTANONJKN) && $res->SISAKUOTANONJKN > 0) ? $res->SISAKUOTANONJKN : 0,
                    "kuotanonjkn" => !empty($res->KUOTANONJKN) ? $res->KUOTANONJKN : 0,
                    "keterangan" => "Peserta harap 30 menit lebih awal guna pencatatan administrasi.",
                    "fungsi_client" => "add antrean IRJ",
                );
            }
            //$url = site_url('api/bpjs/tambah_antrian');
            if (!empty($param_antrean['kodebooking'])) {
                if (empty($param_antrean['nomorreferensi'])) {
                    $sql3 = "SELECT TKPAS_NOSURAT FROM TRANS_KUNJ_PASIEN WHERE TKPAS_ID_UTAMA = (
                                SELECT TKPAS_ID_UTAMA FROM TRANS_KUNJ_PASIEN WHERE TKPAS_KODE_BOOKING = '".$res->KODEBOOKING."'
                            ) AND TKPAS_NOSURAT IS NOT NULL AND TKPAS_ISBATAL = 0";
                    $res3 = $this->db->query($sql3)->row();
                    $param_antrean['nomorreferensi'] = !empty($res3->TKPAS_NOSURAT) ? $res3->TKPAS_NOSURAT : '';
                }

                $ret['param'] = $param_antrean;
            }
        }
        echo json_encode($ret);
    }

    public function batch_antrol_kontrol() {
        $this->load->helper(array('webservice'));
        $sql = "SELECT KODE_BOOKING, NO_PESERTA, TGL_KIRIM, MAX(TLWSS_ID) AS ID FROM (
                    SELECT TLWS.TLWSS_ID,
                        TO_CHAR(TLWS.TLWSS_TANGGAL,'YYYY-MM-DD') AS TGL_KIRIM,
                        SUBSTR(REGEXP_SUBSTR(TLWS.TLWSS_PARAMETER_KIRIM,'nomorkartu\\\":\\\"[0-9]+'),14) AS NO_PESERTA,
                        SUBSTR(REGEXP_SUBSTR(TLWS.TLWSS_PARAMETER_KIRIM,'kodebooking\\\":\\\"[0-9]+'),15) AS KODE_BOOKING
                    FROM NAFTALI.TRANS_LOG_WS_SISTEM TLWS
                    WHERE TLWS.TLWSS_TANGGAL > TO_DATE('20230731 00:00:00','YYYYMMDD HH24:MI:SS')
                    AND TLWS.TLWSS_FUNGSI_CLIENT = 'tambah antrean' AND TLWS.TLWSS_RESPONSE LIKE '% sudah terbit SEP\"}}' ORDER BY TLWS.TLWSS_ID DESC
                ) GROUP BY KODE_BOOKING, NO_PESERTA, TGL_KIRIM";

        $res = $this->db->query($sql)->result();
        $ret = array();
        if (!empty($res)) {
            foreach ($res as $rkey => $rval) {
                $sql2 = "SELECT TLWS.TLWSS_PARAMETER_KIRIM AS PARAM_KIRIM  FROM NAFTALI.TRANS_LOG_WS_SISTEM TLWS WHERE TLWS.TLWSS_ID = ".$rval->ID;
                $res2 = $this->db->query($sql2)->row(); 
                $param_antrean = json_decode($res2->PARAM_KIRIM,TRUE);

                if (!empty($rval->NO_PESERTA)) {
                    $getListSuratKontrol = getListSuratKontrolBPJS(array('noKartu' => $rval->NO_PESERTA));

                    if(!empty($getListSuratKontrol['response'])) {

                        $update_kontrol = 0;
                        foreach($getListSuratKontrol['response'] as $key => $row) {
                            if (!empty($row->jnsKontrol)) {
                                // ambil surat kontrol untuk rawat jalan: jnsKontrol == '2' -> RAWAT JALAN
                                if($row->jnsKontrol == '2' && $row->tglRencanaKontrol == $rval->TGL_KIRIM) {
                                    $param_antrean['nomorreferensi'] = $row->noSuratKontrol;
                                    $param_antrean['kodedokter'] = $row->kodeDokter;
                                    $param_antrean['namadokter'] = $row->namaDokter;
                                    $param_antrean['jeniskunjungan'] = '3';
                                    $param_antrean['internal']['fungsi_server'] = 'bridging_open line '.__LINE__;
                                    $param_antrean['internal']['fungsi_client'] = 'resend antrol kontrol';
                                    $ret = tambahAntrianBPJS($param_antrean);
                                    if ($ret['data']->metadata->code == '200') {
                                        $this->db->where("TLWSS_PARAMETER_KIRIM LIKE '{\"kodebooking\":\"" . $rval->KODE_BOOKING . "%'",null,FALSE);
										$this->db->where('TLWSS_FUNGSI_CLIENT','tambah antrean');
                                        $this->db->set('TLWSS_TIPE_REQUEST','REVISI');
                                        $this->db->update('NAFTALI.TRANS_LOG_WS_SISTEM');
                                    }
                                    $update_kontrol = 1;
                                    break;
                                }
                            }
                        }
                        if ($update_kontrol) {
                            print_r($param_antrean);exit;
                        }
                    }
                }
            }
        }
    }
	
	public function kodebooking_antrol($tgl='',$format=""){
        $this->load->helper(array('webservice'));
        $tgl = !empty($tgl) ? $tgl : date('Y-m-d');
        $array = listKodeBookingAntrolBPJS(array('tanggal'=>$tgl));
        $data['kodebooking'] = !empty($array['data']) ? $array['data'] : array();
        $data['tanggal'] = $tgl;
        if ($format == 'xls') {

            header("Content-type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename=namafile.xls");
            header("Cache-Control: no-cache, must-revalidate");
            header("Pragma: no-cache");
            ?>
            <table id="tabelKodeBooking" class="table">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>No. RM</th>
                        <th>No. Peserta</th>
                        <th>Poli</th>
                        <th>Sumber</th>
                        <th>Dokter</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $belum_selesai = $sedang_dilayani = $batal_komplit = $belum_selesai_komplit = $sedang_dilayani_komplit = $selesai_dilayani_komplit = array();
                        $kodebooking = $data['kodebooking'];
                        if (!empty($kodebooking)) {
                            foreach ($kodebooking as $kbkey => $kbval) {
                                echo '<tr>';
                                    echo '<td>\''.$kbval->kodebooking.'</td>';
                                    echo '<td>\''.$kbval->norekammedis.'</td>';
                                    echo '<td>\''.$kbval->nokapst.'</td>';
                                    echo '<td>\''.$kbval->kodepoli.'</td>';
                                    echo '<td>'.$kbval->sumberdata.'</td>';
                                    echo '<td>'.$kbval->kodedokter.'</td>';
                                    echo '<td>'.$kbval->tanggal.'</td>';
                                    echo '<td>'.$kbval->status.'</td>';
                                echo '</tr>';

                                if ($kbval->status == 'Belum dilayani') {
                                    $belum_selesai[] = $kbval->kodebooking;
                                    $belum_selesai_komplit[] = $kbval;
                                }
                                
                                if ($kbval->status == 'Selesai dilayani') {
                                    $selesai_dilayani_komplit[] = $kbval;
                                }
                                
                                if ($kbval->status == 'Sedang dilayani') {
                                    $sedang_dilayani[] = $kbval->kodebooking;
                                    $sedang_dilayani_komplit[] = $kbval;
                                }
                                
                                if ($kbval->status == 'Batal') {
                                    $batal_komplit[] = $kbval;
                                }
                            }
                        }
                    ?>
                </tbody>
            </table>
            <?php
            exit;
        } else {
            $this->load->view('main/view_dashboard_header_bs3', $data);
            $this->load->view('main/view_kodebooking_antrol', $data);
            $this->load->view('main/view_dashboard_footer', $data);
        }
    }

    public function antrol_rs($tgl='',$format=""){
        $this->load->helper(array('webservice'));
        $this->load->model('api/antrian_model');
        $tgl = !empty($tgl) ? $tgl : date('Y-m-d');

        $array = listKodeBookingAntrolBPJS(array('tanggal'=>$tgl));
        $data['kodebooking_bpjs'] = !empty($array['data']) ? $array['data'] : array();
        $kodebooking_rs = $this->antrian_model->listAntrolDataRS(array('tgl'=>$tgl));
        $data['kodebooking'] = !empty($kodebooking_rs) ? $kodebooking_rs : array();
        $data['tanggal'] = $tgl;

        $this->load->view('main/view_dashboard_header_bs3', $data);
        $this->load->view('main/view_kodebooking_rs', $data);
        $this->load->view('main/view_dashboard_footer', $data);
    }

    public function batch_tambah_antrol($tgl='')
    {
        $sql = "SELECT TLWSS_ID, TLWSS_KODE_BOOKING, TLWSS_TANGGAL, TLWSS_URL, TLWSS_FUNGSI_CLIENT, TLWSS_RESPONSE, TLWSS_PARAMETER_KIRIM FROM NAFTALI.TRANS_LOG_WS_SISTEM
        WHERE (TLWSS_URL = 'https://new-apijkn.bpjs-kesehatan.go.id/antreanrs/antrean/add' OR TLWSS_URL = 'https://apijkn.bpjs-kesehatan.go.id/antreanrs/antrean/add')
        AND TO_CHAR(TLWSS_TANGGAL,'YYYYMMDD') = '20241104'
        ORDER BY TLWSS_ID DESC";
        $res = $this->db->query($sql)->result();
        $param_antrean_rujukan_internal = array();
        if (!empty($res)) {
            foreach ($res as $rkey => $rval) {
                $tmp = json_decode($rval->TLWSS_PARAMETER_KIRIM, TRUE);
                $param_antrean = $tmp;
                $param_antrean['jeniskunjungan'] = '2';
                $param_antrean_rujukan_internal[] = $param_antrean;
            }
        }
        $data['kodebooking'] = $param_antrean_rujukan_internal;
        $this->load->view('main/view_dashboard_header_bs3', $data);
        $this->load->view('main/view_kodebooking_gagal_rs', $data);
        $this->load->view('main/view_dashboard_footer', $data);
    }

    public function test() {
        $this->load->helper('webservice_helper');
        $this->load->model('registrasi/reg_rawat_jalan_model');
        // $res = $this->reg_rawat_jalan_model->getParamTambahAntreanOnline(array('tkpas_id'=>12213282));

        // $this->db = $this->load->database('dblog', true);
        // $sql = "SELECT TLWSS_PARAMETER_KIRIM FROM NAFTALI.TRANS_LOG_WS_SISTEM WHERE TO_CHAR(TLWSS_TANGGAL ,'YYYYMMDD') = '20240531' AND TLWSS_RESPONSE = '{\"metadata\":{\"code\":201,\"message\":\"missing data.\"}}'";
        // $res = $this->db->query($sql)->result();

        // if (!empty($res)) {
        //     foreach ($res as $key => $val) {
        //         $param_antrean = json_decode($val->TLWSS_PARAMETER_KIRIM,TRUE);
        //         $ret = tambahAntrianBPJS($param_antrean);
        //         print_r($ret);exit;
        //     }
        // }

        // $json = '{"kodebooking":"202405211032","jenispasien":"JKN","nomorkartu":"0003092693433","nik":"3404102710020003","nohp":"081225290575","kodepoli":"153","namapoli":"Bedah Orthopedi & Traumatologi","pasienbaru":0,"norm":"02232379","tanggalperiksa":"2024-05-31","kodedokter":"286466","namadokter":"dr. YUNI ARTHA PRABOWO PUTRO Sp.OT(K)","jampraktek":"08:00-14:00","jeniskunjungan":4,"nomorreferensi":"0179R0060424B000078","nomorantrean":"50","angkaantrean":50,"estimasidilayani":1717131600000,"sisakuotajkn":0,"kuotajkn":0,"sisakuotanonjkn":0,"kuotanonjkn":0,"keterangan":"Peserta harap 30 menit lebih awal guna pencatatan administrasi.","internal":[]}';

        // $param_antrean = json_decode($json,TRUE);

        // $ret = tambahAntrianBPJS($param_antrean);

        // print_r($ret);exit;

        $text = '{"data":{"t_sep":{"noKartu":"0003556612315","tglSep":"2024-06-03","ppkPelayanan":"1202R001","jnsPelayanan":"2","klsRawat":{"klsRawatHak":"2","klsRawatNaik":"","pembiayaan":"","penanggungJawab":""},"noMR":"02222673","rujukan":{"asalRujukan":"2","tglRujukan":"2024-04-01","noRujukan":"1202R0090424B000012","ppkRujukan":"1202R009"},"catatan":"02222673","diagAwal":"D18","poli":{"tujuan":"BDA","eksekutif":"0"},"cob":{"cob":"0"},"katarak":{"katarak":"0"},"jaminan":{"lakaLantas":"0","noLP":"","penjamin":{"tglKejadian":"","keterangan":"","suplesi":{"suplesi":"0","noSepSuplesi":"","lokasiLaka":{"kdPropinsi":"","kdKabupaten":"","kdKecamatan":""}}}},"tujuanKunj":"2","flagProcedure":"","kdPenunjang":"","assesmentPel":"2","skdp":{"noSurat":"1202R0010424K031333","kodeDPJP":"35944"},"dpjpLayan":"35944","noTelp":"082136653559","user":"RSUP Dr Sardjito","dataRS":{"kodePoli":"011603","nik":""}}}}';

        $text = '{"data":{"t_sep":{"noKartu":"0003556612315","tglSep":"2024-06-03","ppkPelayanan":"1202R001","jnsPelayanan":"2","klsRawat":{"klsRawatHak":"2","klsRawatNaik":"","pembiayaan":"","penanggungJawab":""},"noMR":"02222673","rujukan":{"asalRujukan":"2","tglRujukan":"2024-04-01","noRujukan":"1202R0090424B000012","ppkRujukan":"1202R009"},"catatan":"02222673","diagAwal":"D18","poli":{"tujuan":"BDA","eksekutif":"0"},"cob":{"cob":"0"},"katarak":{"katarak":"0"},"jaminan":{"lakaLantas":"0","noLP":"","penjamin":{"tglKejadian":"","keterangan":"","suplesi":{"suplesi":"0","noSepSuplesi":"","lokasiLaka":{"kdPropinsi":"","kdKabupaten":"","kdKecamatan":""}}}},"tujuanKunj":"0","flagProcedure":"","kdPenunjang":"","assesmentPel":"","skdp":{"noSurat":"1202R0010424K031333","kodeDPJP":"35944"},"dpjpLayan":"35944","noTelp":"082136653559","user":"RSUP Dr Sardjito","dataRS":{"kodePoli":"011603","kodebooking":"asdfasdf","nik":""}}}}';

        $text = '{"data":{"t_sep":{"noKartu":"0003593797918","tglSep":"2024-06-03","ppkPelayanan":"1202R001","jnsPelayanan":"2","klsRawat":{"klsRawatHak":"2","klsRawatNaik":"","pembiayaan":"","penanggungJawab":""},"noMR":"00750355","rujukan":{"asalRujukan":"2","tglRujukan":"2024-05-25","noRujukan":"0180R0220524B000255","ppkRujukan":"0180R022"},"catatan":"00750355","diagAwal":"Q38.1","poli":{"tujuan":"038","eksekutif":"0"},"cob":{"cob":"0"},"katarak":{"katarak":"0"},"jaminan":{"lakaLantas":"0","noLP":"","penjamin":{"tglKejadian":"","keterangan":"","suplesi":{"suplesi":"0","noSepSuplesi":"","lokasiLaka":{"kdPropinsi":"","kdKabupaten":"","kdKecamatan":""}}}},"tujuanKunj":"0","flagProcedure":"","kdPenunjang":"","assesmentPel":"","skdp":{"noSurat":"1202R0010524K029541","kodeDPJP":"273810"},"dpjpLayan":"273810","noTelp":"085952826362","user":"RSUP Dr Sardjito","dataRS":{"kodePoli":"014001","nik":""}}}}';

        $text = '{"data":{"t_sep":{"noKartu":"0002087242143","tglSep":"2024-06-04","ppkPelayanan":"1202R001","jnsPelayanan":"2","klsRawat":{"klsRawatHak":"2","klsRawatNaik":"","pembiayaan":"","penanggungJawab":""},"noMR":"01810542","rujukan":{"asalRujukan":"2","tglRujukan":"2024-06-03","noRujukan":"1114R0040624B000014","ppkRujukan":"1114R004"},"catatan":"01810542","diagAwal":"Z94.0","poli":{"tujuan":"007","eksekutif":"0"},"cob":{"cob":"0"},"katarak":{"katarak":"0"},"jaminan":{"lakaLantas":"0","noLP":"","penjamin":{"tglKejadian":"","keterangan":"","suplesi":{"suplesi":"0","noSepSuplesi":"","lokasiLaka":{"kdPropinsi":"","kdKabupaten":"","kdKecamatan":""}}}},"tujuanKunj":"0","flagProcedure":"","kdPenunjang":"","assesmentPel":"","skdp":{"noSurat":"","kodeDPJP":"318119"},"dpjpLayan":"318119","noTelp":"08122966138","user":"RSUP Dr Sardjito","dataRS":{"kodePoli":"015301","nik":"","kodebooking":"202406031919","kodeDokter":"27034"}}}}';

        $arr = json_decode($text,TRUE);

        $res = $this->reg_rawat_jalan_model->getParamTambahAntreanOnlineSebelumCreateSEP($arr['data']['t_sep']);

        //$res = sendAntreanBPJSparamSEP($arr['data']['t_sep']);

        pr($res);

        // $res = $this->updateSEP(array('no_sep'=>'1202R0010322V017345','modul_pengirim'=>'IRJ_LOKET'));
        // print_r($res);
    }

    // http://simetris.rspau/index.php/main/bridging_open/batch_resend_taskid_antrol
    public function batch_resend_taskid_antrol($tgl = '')
    {
        $time_sleep = 1; // delay (second)
        $this->load->helper(array('webservice'));
        date_default_timezone_set("Asia/Bangkok");

        $tgl = !empty($tgl) ? $tgl : date('Y-m-d');
        $array = listKodeBookingAntrolBPJS(array('tanggal' => $tgl));
        $kodebooking = $array['data'];

        $kodebooking_kirim_ulang = array();

        if (!empty($kodebooking)) {
            foreach ($kodebooking as $kbkey => $kbval) {
                if ($kbval->status == 'Belum dilayani') {
                    $kodebooking_kirim_ulang[] = $kbval;
                }

                if ($kbval->status == 'Sedang dilayani') {
                    $kodebooking_kirim_ulang[] = $kbval;
                }
            }

            if (!empty($kodebooking_kirim_ulang)) {
                foreach ($kodebooking_kirim_ulang as $kbkey => $kbval) {
                    $task_id = json_decode($this->curl_get_task_id($kbval->kodebooking));
                    if($task_id->status != 1) continue;

                    $task3 = array(
                        "task_id" => 3,
                        "kode_booking" => $task_id->kode_booking,
                        "waktu" => $task_id->timestamp_3,
                        "fungsi_client" => 'batch update otomatis taskid #3 ' . date('Y-m-d H:i:s'),
                    );
                    $res = updateWaktuAntrianBPJS($task3);
                    sleep($time_sleep);

                    $task4 = array(
                        "task_id" => 4,
                        "kode_booking" => $task_id->kode_booking,
                        "waktu" => $task_id->timestamp_4,
                        "fungsi_client" => 'batch update otomatis taskid #4 ' . date('Y-m-d H:i:s'),
                    );
                    $res = updateWaktuAntrianBPJS($task4);
                    sleep($time_sleep);

                    $task5 = array(
                        "task_id" => 5,
                        "kode_booking" => $task_id->kode_booking,
                        "waktu" => $task_id->timestamp_5,
                        "fungsi_client" => 'batch update otomatis taskid #5 ' . date('Y-m-d H:i:s'),
                    );
                    $res = updateWaktuAntrianBPJS($task5);
                    sleep($time_sleep);

                    if($task_id->timestamp_6 > 0){
                        $task6 = array(
                            "task_id" => 6,
                            "kode_booking" => $task_id->kode_booking,
                            "waktu" => $task_id->timestamp_6,
                            "fungsi_client" => 'batch update otomatis taskid #6 ' . date('Y-m-d H:i:s'),
                        );
                        $res = updateWaktuAntrianBPJS($task6);
                        sleep($time_sleep);
                    }

                    if($task_id->timestamp_7 > 0){
                        $task7 = array(
                            "task_id" => 7,
                            "kode_booking" => $task_id->kode_booking,
                            "waktu" => $task_id->timestamp_7,
                            "fungsi_client" => 'batch update otomatis taskid #7 ' . date('Y-m-d H:i:s'),
                        );
                        $res = updateWaktuAntrianBPJS($task7);
                        sleep($time_sleep);
                    }

                    $task_id_bpjs = listWaktuAntrianBPJS($kbval->kodebooking);

                    if ($task_id_bpjs['data'] != null) {
                        foreach ($task_id_bpjs['data'] as $key => $val) {
                            $arr_terkirim[] = $val->taskid;
                            $last_datetime = $val->wakturs;
                        }

                        if (!in_array(99, $arr_terkirim)) { // jika tidak ada taskid 99
                            if (!in_array(3, $arr_terkirim)) {
                                $last_datetime = date('Y-m-d H:i:s', strtotime($last_datetime . ' +5 minute'));
                                $task_id = array(
                                    "task_id" => 3,
                                    "kode_booking" => $kbval->kodebooking,
                                    "waktu" => strtotime($last_datetime) * 1000,
                                    "fungsi_client" => 'batch update otomatis taskid #3 ' . date('Y-m-d H:i:s'),
                                );
                                updateWaktuAntrianBPJS($task_id);
                                sleep($time_sleep);
                            }

                            if (!in_array(4, $arr_terkirim)) {
                                $last_datetime = date('Y-m-d H:i:s', strtotime($last_datetime . ' +5 minute'));
                                $task_id = array(
                                    "task_id" => 4,
                                    "kode_booking" => $kbval->kodebooking,
                                    "waktu" => strtotime($last_datetime) * 1000,
                                    "fungsi_client" => 'batch update otomatis taskid #4 ' . date('Y-m-d H:i:s'),
                                );
                                updateWaktuAntrianBPJS($task_id);
                                sleep($time_sleep);
                            }

                            if (!in_array(5, $arr_terkirim)) {
                                $last_datetime = date('Y-m-d H:i:s', strtotime($last_datetime . ' +5 minute'));
                                $task_id = array(
                                    "task_id" => 5,
                                    "kode_booking" => $kbval->kodebooking,
                                    "waktu" => strtotime($last_datetime) * 1000,
                                    "fungsi_client" => 'batch update otomatis taskid #5 ' . date('Y-m-d H:i:s'),
                                );
                                updateWaktuAntrianBPJS($task_id);
                                sleep($time_sleep);
                            }
                        }
                    }
                }
            }
        }
    }

    /**
     * return
     * stdClass Object
     *   (
     *       [kode_booking] => 24061201250100090191
     *       [timestamp_3] => 1718146911000
     *       [timestamp_4] => 1718148351000
     *       [timestamp_5] => 1718149791000
     *       [timestamp_6] => 0
     *       [timestamp_7] => 0
     *       [timestamp_99] => 1718147931000
     *       [timestamp_awal] => 1718150400000
     *       [date_3] => 2024-06-12 06:01:51
     *       [date_4] => 2024-06-12 06:25:51
     *       [date_5] => 2024-06-12 06:49:51
     *       [date_6] =>
     *       [date_7] =>
     *       [date_99] => 2024-06-12 06:18:51
     *       [date_awal] => 2024-06-12 07:00:00
     *       [status] => 1
     *       [status_kunjungan_simrs] => Hadir
     *   )
     */
    function curl_get_task_id($kodebooking)
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'http://simetris.rspau/index.php/api/antrol/get_task_id');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "kodebooking=$kodebooking");

        $headers = array();
        $headers[] = 'Accept: application/json, text/javascript, */*; q=0.01';
        $headers[] = 'Accept-Language: en-GB,en;q=0.8';
        $headers[] = 'Connection: keep-alive';
        $headers[] = 'Content-Type: application/x-www-form-urlencoded; charset=UTF-8';
        $headers[] = 'Cookie: simrs7_demo_ci_session=qbgvsjln5792a9l06qdctdqqcoqpf2kr; simrs7_uti_ci_session=mcit5lvi6nem5u0rd8ulcde7ibs39sja';
        $headers[] = 'Origin: http://simetris.rspau';
        $headers[] = 'Referer: http://simetris.rspau/index.php/batch_antrol/2024-06-11';
        $headers[] = 'Sec-Gpc: 1';
        $headers[] = 'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36';
        $headers[] = 'X-Requested-With: XMLHttpRequest';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);

        return $result;
    }
}