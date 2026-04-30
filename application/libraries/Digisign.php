<?php

/**
 * Description of Digisign
 *
 * @author arbudt
 */
class Digisign {

    var $app_code = "";
    var $ws_sign_url = "";
    var $ws_sign_user = "";
    var $ws_sign_pass = "";
    var $userId = "";

    /**
     * 
     * NOTE : jika fungsi di akses dengan menyertakan parameter $paramsData, maka data post akan diabaikan atau akan diprioritas menggunakan data yg ada pada parameter
     * 
     * contoh penggunaan pemanggilan dalam class codeigniter
     * $this->load->library('Digisign');
     * $configSign = array('app_code'=> 'isikan app code'); //{1=simetris; 2=efs; 3=digisign;}
     * $sign = new Digisign($configSign);
     * $dataPost = array();
     * $terus = $sign->teruskan_tanda_tangan($dataPost);
     * 
     * */

    function __construct($config = array()) {
        // ini_set('display_errors', '1');
        // ini_set('display_startup_errors', '1');
        // error_reporting(E_ALL);
        if(!empty($config)){
            $this->setConfig($config);
        }
    }

    public function setConfig($config){        
        $this->setAppCode(!empty($config['app-code'])?$config['app-code']:$config['app_code']);
        $this->setWs();
    }

    private function getClientIp() {
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP'])){
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        }else if(isset($_SERVER['HTTP_X_FORWARDED_FOR'])){
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }else if(isset($_SERVER['HTTP_X_FORWARDED'])){
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        }else if(isset($_SERVER['HTTP_FORWARDED_FOR'])){
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        }else if(isset($_SERVER['HTTP_FORWARDED'])){
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        }else if(isset($_SERVER['REMOTE_ADDR'])){
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        }else{
            $ipaddress = 'UNKNOWN';
        }
        return $ipaddress;
    }

    function setAppCode($app_code){
        $this->app_code = $app_code;
    }

    function getAppCode(){
        return $this->app_code;
    }

    function setUserId($user_id){
        $this->userId = $user_id;
    }

    function getUserId(){
        return $this->userId;
    }

    private function setWs(){
        if($this->app_code == "1"){
            $this->ws_sign_url = WS_SIGN_KEMKES_URL_SIMETRIS;
            $this->ws_sign_user = WS_SIGN_KEMKES_USER_SIMETRIS;
            $this->ws_sign_pass = WS_SIGN_KEMKES_PASSWORD_SIMETRIS;
            if(isset($_SESSION)){
                $ci =& get_instance();
                $user_id = $ci->session->userdata('userid');
                $this->setUserId($user_id);
            }else{
                $this->setUserId('42');
            }            
        }else if($this->app_code == "2"){
            $this->ws_sign_url = WS_SIGN_KEMKES_URL_EFS;
            $this->ws_sign_user = WS_SIGN_KEMKES_USER_EFS;
            $this->ws_sign_pass = WS_SIGN_KEMKES_PASSWORD_EFS;
            $this->setUserId('1');
        }else if($this->app_code == "3"){
            $this->ws_sign_url = WS_SIGN_KEMKES_URL_DIGISIGN;
            $this->ws_sign_user = WS_SIGN_KEMKES_USER_DIGISIGN;
            $this->ws_sign_pass = WS_SIGN_KEMKES_PASSWORD_DIGISIGN;
            $this->setUserId('1');
        }
    }

    /** request tanda tangan digital **/
    private function signPdf($nik, $pass, $filePath = '', $saveFileTo = ''){
        $ci =& get_instance();
        $status = 0;
        $data = NULL;
        $message = '';
        $messageBsre = '';
        $status_code = '';
        $log = array();
        $benchmark = array();

        if(file_exists($filePath)){
            $url = $this->ws_sign_url."/sign/pdf";
            $auth = "Basic ".base64_encode($this->ws_sign_user.":".$this->ws_sign_pass);
            $log['url'] = $url;
            $log['user'] = $this->ws_sign_user;
            $log['akun'] = $nik;
            $log['server'] = $_SERVER['SERVER_ADDR'];
            $log['client'] = $this->getClientIp();

            $filename = basename($filePath);

            $ci->benchmark->mark('start');

            $header = array();
            $header[] = 'Content-type: multipart/form-data';
            $header[] = 'Authorization: '.$auth;

            $cfile = new CURLFile($filePath,'application/pdf',$filename);

            $postfields = array(
                "file" => $cfile,
                // "imageTTD" => "",
                // "nik" => "0803202100007062",
                // "passphrase" => "#1234Qwer*",
                // "nik" => "3471140510730004",
                // "passphrase" => "P1ngp0ng",
                "nik" => $nik,
                "passphrase" => $pass,
                "tampilan" => "invisible",
                // "halaman" => "",
                // "page" => "1",
                // "image" => "false",
                // "linkQR" => "https://www.google.com/",
                // "xAxis" => "200",
                // "yAxis" => "300",
                // "width" => "200", 
                // "height" => "100",
                // "tag_koordinat" => "",
                // "reason" => "",
                // "location" => "",
                // "text" => ""
            );

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postfields);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_HEADER, TRUE);

            // curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 90);
            // curl_setopt($ch, CURLOPT_TIMEOUT, 90);
            
            $response = curl_exec($ch);

            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            $responseHeader = substr($response, 0, $header_size);
            $responseBody = substr($response, $header_size);

            curl_close ($ch);

            $ci->benchmark->mark('ws');
            $benchmark['ws'] = $ci->benchmark->elapsed_time('start', 'ws');

            // Convert the $headers string to an indexed array
            $headersIndexedArr = explode("\r\n", $responseHeader);
            $headersArr = array();
            // Create an associative array containing the response headers
            if($headersIndexedArr){
                foreach ($headersIndexedArr as $value) {
                    if(false !== ($matches = explode(':', $value, 2))) {
                        $headersArr["{$matches[0]}"] = !empty($matches[1])?trim($matches[1]):'';
                    }
                }
            }
            $status_code = $httpcode;
            if($httpcode){
                if($httpcode == 200){
                    $messageBsre = $responseHeader;
                    $message .= "Berhasil Tanda Tangan, ";
                    if(isset($headersArr['id_dokumen'])){
                        $id_dokumen = $headersArr['id_dokumen'];
                        $data = $id_dokumen;
                        $status = 1;

                        @file_put_contents($saveFileTo, $response);
                        if(file_exists($saveFileTo)){                           
                            $message .= "Berhasil membuat Dokumen ".$id_dokumen;
                        }else{
                            $message .= "Gagal membuat Dokumen";
                        }
                    }else{
                        $message .= "Tidak mendaptkan id_dokumen";
                    }
                }else{
                    if(!empty($responseBody)){
                        $messageBsre = $responseBody;
                        $dataJson = json_decode($responseBody, TRUE);
                        if (json_last_error() == JSON_ERROR_NONE) {
                            if(!empty($dataJson['status'])){
                                $status_code = $dataJson['status'];
                            }
                            if(!empty($dataJson['message'])){
                                $message = $dataJson['message'];
                            }
                            if(empty($message)){
                                $message = $responseBody;
                            }
                        }else{
                            $message = $responseBody;
                            $log['case'] = "";
                        }
                    }else{
                        $message = "Error code ".$httpcode; 
                        $log['case'] = $message;
                    }
                    $log['response'] = substr($response, 0, 3000);
                }               
            }else{
                $message = "Tidak terhubung ke webservice BSrE";
                $log['case'] = $message;
                $log['response'] = substr($response, 0, 3000);
            }
            $ci->benchmark->mark('put_file');
            $benchmark['put_file'] = $ci->benchmark->elapsed_time('ws', 'put_file');
            $benchmark['ws_and_put'] = $ci->benchmark->elapsed_time('start', 'put_file');
            $log['benchmark'] = $benchmark;
        }else{
            $message = "File tidak ditemukan";
        }
        return array(
            'status' => $status,
            'data' => $data,
            'message' => $message,
            'response_bsre' => $messageBsre,
            'status_code' => $status_code,
            'log' => $log
        );
    }

    /** request download file **/
    private function signDownload($idDokumen = '', $saveFileTo = ''){
        $status = 0;
        $data = NULL;
        $message = '';
        $messageBsre = '';
        $status_code = '';
        $log = array();

        if(!empty($idDokumen)){
            $url = $this->ws_sign_url."/sign/download/".$idDokumen;
            $auth = "Basic ".base64_encode($this->ws_sign_user.":".$this->ws_sign_pass);
            $log['url'] = $url;
            $log['user'] = $this->ws_sign_user;
            $log['id_dokumen'] = $idDokumen;
            $log['server'] = $_SERVER['SERVER_ADDR'];

            $header = array();
            // $header[] = 'Content-type: multipart/form-data';
            $header[] = 'Authorization: '.$auth;

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_HEADER, TRUE);
            
            $response = curl_exec($ch);

            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            $responseHeader = substr($response, 0, $header_size);
            $responseBody = substr($response, $header_size);

            curl_close ($ch);

            // Convert the $headers string to an indexed array
            $headersIndexedArr = explode("\r\n", $responseHeader);
            $headersArr = array();
            // Create an associative array containing the response headers
            foreach ($headersIndexedArr as $value) {
                if(false !== ($matches = explode(':', $value, 2))) {
                    $headersArr["{$matches[0]}"] = trim($matches[1]);
                }
            }

            $status_code = $httpcode;
            if($httpcode){
                if($httpcode == 200){
                    $messageBsre = $responseHeader;
                    $message .= "Berhasil Download Dokumen, ";
                    @file_put_contents($saveFileTo, $response);
                    if(file_exists($saveFileTo)){
                        $status = 1;
                        $message .= "Berhasil membuat Dokumen ";
                    }else{
                        $message .= "Gagal membuat Dokumen";
                    }
                }else{
                    if(!empty($responseBody)){
                        $messageBsre = $responseBody;
                        $dataJson = json_decode($responseBody, TRUE);
                        if (json_last_error() == JSON_ERROR_NONE) {
                            if(!empty($dataJson['status'])){
                                $status_code = $dataJson['status'];
                            }
                            if(!empty($dataJson['message'])){
                                $message = $dataJson['message'];
                            }
                            if(empty($message)){
                                $message = $responseBody;
                            }
                        }else{
                            $message = $responseBody;
                        }
                    }else{
                        $message = "Error code ".$httpcode; 
                    }
                }               
            }else{
                $message = "Tidak terhubung ke webservice BSrE";
                $log['response'] = $response;
            }
        }else{
            $message = "id_dokumen kosong";
        }
        return array(
            'status' => $status,
            'data' => $data,
            'message' => $message,
            'response_bsre' => $messageBsre,
            'status_code' => $status_code,
            'log' => $log
        );
    }

    /** cek valid dokumen **/
    private function signVerif($filePath = ''){
        $status = 0;
        $data = NULL;
        $message = '';
        $messageBsre = '';
        $status_code = '';
        $log = array();

        if(file_exists($filePath)){
            $url = $this->ws_sign_url."/sign/verify";
            $auth = "Basic ".base64_encode($this->ws_sign_user.":".$this->ws_sign_pass);

            $log['url'] = $url;
            $log['user'] = $this->ws_sign_user;
            $log['server'] = $_SERVER['SERVER_ADDR'];

            $filename = basename($filePath); 

            $header = array();
            $header[] = 'Content-type: multipart/form-data';
            $header[] = 'Authorization: '.$auth ;

            $cfile = new CURLFile($filePath,'application/pdf',$filename);
            $postfields = array('signed_file' => $cfile);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postfields);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_HEADER, TRUE);
            
            $response = curl_exec($ch);

            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            $responseHeader = substr($response, 0, $header_size);
            $responseBody = substr($response, $header_size);

            curl_close ($ch);
            
            $status_code = '';
            if($httpcode){
                if($httpcode == 200){
                    $status = 1;
                    $messageBsre = $responseBody;
                    $data = json_decode($responseBody, TRUE);
                }else{
                    $messageBsre = $responseBody;
                    if(!empty($responseBody)){
                        $dataJson = json_decode($responseBody, TRUE);       
                        if (json_last_error() == JSON_ERROR_NONE) {
                            if(!empty($dataJson['status'])){
                                $status_code = $dataJson['status'];
                            }
                            if(!empty($dataJson['message'])){
                                $message = $dataJson['message'];
                            }
                            if(empty($message)){
                                $message = $responseBody;
                            }
                        }else{
                            $message = $responseBody;
                        }
                    }else{
                        $message = $responseBody;
                    }
                }               
            }else{
                $message = "Tidak terhubung ke webservice BSrE";
                $log['response'] = $response;
            }
        }else{
            $message = "File tidak ditemukan";
        }
        return array(
            'status' => $status,
            'data' => $data,
            'message' => $message,
            'response_bsre' => $messageBsre,
            'status_code' => $status_code,
            'log' => $log
        );
    }

    /** proses transaksi tanda tangan **/
    /**
     * parameter 
     * kode_pegawai (required): kode pegawai yg akan tanda tangan
     * password (required): password pengganti passphrase
     * kode_kategori_dokumen (required): kode dokumen, referensi REF_KAT_DOKUMEN_DIGITAL
     * jenis_dokumen (required): jenis dokumen "1"= Institusi, "2"= Pribadi' untuk simetris berisi 1
     * kode_unit (optional): kode_unit pasien dirawat saat ini, atau kode unit poli, refensi MST_UNIT
     * id_data (required): nomer registrasi untuk dokumen pasien
     * id_data_detail (optional) : bisa berisi "nomer surat", "id resep", "atau identitas lainnya"
     * path_file (required): lokasi path file pdf berada (kesepakatan di "tmp_mount/unsigned" diikuti folder-file atau nama file)
     * kode_seting_ftp (optional): kode seting fpt, jika ini diisi maka parameter path_file akan menjadi lokasi file di dalam server ftp
     * token_qrcode (required): berisi token qrcode yang digenerate denga format sha1(kode_kategori_dokumen+id_data+time()) 
     * status_dokumen (required) : status rahasia atau tidak dokumen tersebut "1" = rahasia, "0" = tidak rahasia, misal dokumen pasien makan rahasia = 1
     * id_trans_digisign (optional) : ini berisi id transaksi dokumen digital, digunakan untuk proses tanda tangan dimana data dokumn sudah tersimpan (untk aplikasi digsign.simetris.net)
     * 
     * keterangan kegunan token qrcode
     * url dokumen public = https://digisign.sardjito.co.id/download/$token
     * url dokumen private = https://digisign.sardjito.co.id/verif/$token
     * 
     * response
     * status : "1" = berhasil, "0" = gagal
     * valid_account : "1" = akun password berhasil, "0" = akun salah
     * message : keterangan gagal/berhasil
     * data : 
     *  id_trans : id table transaksi
     *  id_bsre : id dokumen digital sign (kembalian dari server tanda tangan)
     *  token_qrcode
     *  url_dokumen
     * 
     * */
    public function proses_sign(){
        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $valid = 1;
        $status = 0;
        $message = "";
        $data = NULL;
        $log = array();

        $kodePegawai = $ci->security->xss_clean($ci->input->post('kode_pegawai'));
        $passphrase = $ci->security->xss_clean($ci->input->post('password'));
        $userId = $this->userId;

        $ftp_kode = "";
        $ftp_ip = "";
        $ftp_user = "";
        $ftp_pass = "";
        $ftp_port = "";
        $ftp_dir = "";
        $setting = $ci->sign_model->getFileSharing('digital_sign');
        if (!empty($setting)) {
            $ftp_kode = $setting->KODE_SETTING_TFP;
            $ftp_ip = $setting->IP_FTP;
            $ftp_user = $setting->USER_FTP;
            $ftp_pass = $setting->PASS_FTP;
            $ftp_port = $setting->PORT_FTP;
            $ftp_dir = $setting->DIR_FTP;
        }else{
            $valid = 0;
            $message = "Belum ada setting FTP";
        }

        $usernameBsre = NULL;
        $idProfilDs = NULL;
        $pegawai = NULL;

        $akun = $ci->sign_model->dataAccount($kodePegawai);
        if(!empty($akun)){
            $usernameBsre = $akun->MPDS_USERNAME;
            $idProfilDs = $akun->MPDS_KODE;
        }else{
            $pegawai = $ci->sign_model->dataPegawai($kodePegawai);
            if(!empty($pegawai)){
                $usernameBsre = $pegawai->MPG_NOKTP;
            }
        }
        if(empty($usernameBsre)){
            $valid = 0;
            $message = "Data akun tidak ditemukan";
        }
        if($valid == 1){
            $ci->form_validation->set_rules('kode_kategori_dokumen', 'kode_kategori_dokumen', 'required');
            $ci->form_validation->set_rules('jenis_dokumen', 'jenis_dokumen', 'required');
            $ci->form_validation->set_rules('kode_unit', 'kode_unit', '');
            $ci->form_validation->set_rules('id_data', 'id_data', 'required');
            $ci->form_validation->set_rules('id_data_detail', 'id_data_detail', '');
            $ci->form_validation->set_rules('path_file', 'path_file', 'required');
            $ci->form_validation->set_rules('token_qrcode', 'token_qrcode', 'required');
            $ci->form_validation->set_rules('status_dokumen', 'status_dokumen', 'required');
            $ci->form_validation->set_rules('id_trans_digisign', 'id_trans_digisign', '');

            if ($ci->form_validation->run() == TRUE) {                
                $kode_kategori_dokumen = $ci->security->xss_clean($ci->input->post('kode_kategori_dokumen'));
                $jenis_dokumen = $ci->security->xss_clean($ci->input->post('jenis_dokumen'));
                $kode_unit = $ci->security->xss_clean($ci->input->post('kode_unit'));
                if(empty($kode_unit)){
                    $kode_unit = NULL;
                }
                $id_data = $ci->security->xss_clean($ci->input->post('id_data'));
                $id_data_detail = $ci->input->post('id_data_detail');
                $path_file = $ci->input->post('path_file');
                $token_qrcode = $ci->input->post('token_qrcode');
                $isRahasia = $ci->input->post('status_dokumen');
                if(!empty($isRahasia)){
                    $isRahasia = '1';
                }else{
                    $isRahasia = '0';
                }

                $log[]['path_file'] = $path_file;

                $isFileFromFtp = 0;
                $kode_seting_ftp = $ci->input->post('kode_seting_ftp');
                /**
                 * begin load file ftp
                 * 
                 * */
                if(!empty($kode_seting_ftp)){
                    $pdfData = getContentFileServer($kode_seting_ftp, $path_file, 'base64', 'kodeVar');
                    if($pdfData){
                        $pdfData = base64_decode($pdfData);
                        $filename = basename($path_file);

                        $saveFileTo = FCPATH."tmp_mount/unsigned/".$filename;
                        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                            $saveFileTo = str_replace('/', '\\', $saveFileTo);
                        } else {
                            $saveFileTo = str_replace('\\', '/', $saveFileTo);
                        }

                        @file_put_contents($saveFileTo, $pdfData);
                        if(file_exists($saveFileTo)){
                            $path_file = $saveFileTo;
                            $isFileFromFtp = 1;
                        }else{
                            $valid == 0;
                            $message = "Failed to create document";
                        }
                    }else{
                        $valid == 0;
                        $message = "Failed to load document";
                    }
                }                
                /**
                 * end load file ftp
                 * 
                 * */
                $log[]['path_file'] = $path_file;

                 /**
                 * begin load file is ulr
                 * 
                 * */
                 if (filter_var($path_file, FILTER_VALIDATE_URL) && $isFileFromFtp == 0) {
                    $log[]['url'] = $path_file;
                    $contextOptions = array(
                    	'ssl' => array(
                    		'verify_peer'   => false
                    	)
                    );
                    $sslContext = stream_context_create($contextOptions);
                    $pdfData = file_get_contents($path_file, NULL, $sslContext);
                    if($pdfData){
                        $filename = basename($path_file);

                        $saveFileTo = FCPATH."tmp_mount/unsigned/".$filename;
                        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                            $saveFileTo = str_replace('/', '\\', $saveFileTo);
                        } else {
                            $saveFileTo = str_replace('\\', '/', $saveFileTo);
                        }
                        $log[]['url_download'] = $saveFileTo;

                        @file_put_contents($saveFileTo, $pdfData);
                        if(file_exists($saveFileTo)){
                            $path_file = $saveFileTo;
                            $isFileFromFtp = 1;
                            $log[]['url_save_success'] = $path_file;
                        }else{
                            $valid == 0;
                            $message = "Failed to create document";
                            $log[]['url_filed_download'] = $message;
                        }
                    }else{
                        $valid == 0;
                        $message = "Failed to load document";
                        $log[]['url_filed_download'] = $message;
                    }
                 }

                 /**
                 * end load file is ulr
                 * 
                 * */

                $fullPath =  FCPATH.$path_file;
                $log[]['fullPath'] = $fullPath;
                if($isFileFromFtp == 1){
                    $fullPath =  $path_file;
                }

                if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                    $fullPath = str_replace('/', '\\', $fullPath);
                } else {
                    $fullPath = str_replace('\\', '/', $fullPath);
                }
                $filename = basename($fullPath);

                $saveFileTo = FCPATH."tmp_mount/signed/".$filename;
                if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                    $saveFileTo = str_replace('/', '\\', $saveFileTo);
                } else {
                    $saveFileTo = str_replace('\\', '/', $saveFileTo);
                }

                $log[]['fullPath'] = $fullPath;
                $log[]['saveFileTo'] = $saveFileTo;

                if(!file_exists($fullPath)){
                    $valid = 0;
                    $message = "File not exists";
                }
                $id_trans_digisign = $ci->security->xss_clean($ci->input->post('id_trans_digisign'));
                if(!empty($id_trans_digisign)){
                    $infoDok = $ci->sign_model->dataTransDigitalSign(array('id_trans' => $id_trans_digisign, 'id_data' => $id_data, 'kategori' => $kode_kategori_dokumen, 'is_ttd' => '0'));
                    if(empty($infoDok)){
                        $valid = 0;
                        $message = "Data dokumen tidak ditemukan";
                    }
                }
                if($valid == 1){
                    $lokasi_dokumen = date('Y')."/".$kode_kategori_dokumen;
                    if(!empty($lokasi_dokumen)){
                        $ftp_dir .= "/".$lokasi_dokumen;
                    }

                    $id_dokumen = "";
                    $sign = $this->signPdf($usernameBsre, $passphrase, $fullPath, $saveFileTo);

                    $newLogSign = array(
                        'MST_PROFIL_DS_MPDS_KODE' => $idProfilDs,
                        'TKTTDS_ID_DOKUMEN_LOKAL' => $token_qrcode,
                        'TKTTDS_STATUS_SUKSES' => $sign['status'],
                        'TRANS_DOKUMEN_DIGITAL_TDD_ID' => '',
                        'TKTTDS_KET_KIRIM' => $sign['response_bsre'],
                        'TKTTDS_USERUPDATE' => $userId,
                        'MST_PEGAWAI_MPG_KODE' => $kodePegawai,
                        'TKTTDS_APP' => $this->app_code,
                        'REF_KAT_DOK_DIGITAL_RKDD_KODE' => $kode_kategori_dokumen,
                        'TKTTDS_KET_SISTEM' => json_encode($sign['log']),
                        'TKTTDS_FOLDER' => 'bsre'
                    );
                    $idLgSave = $ci->sign_model->addLogSign($newLogSign);

                    if($sign['status'] == 1){
                        if(empty($idProfilDs)){
                            $newProfil = array(
                                'MST_PEGAWAI_MPG_KODE' => $pegawai->MPG_KODE,
                                'MPDS_NAMA_AKUN' => $pegawai->MPG_NAMA,
                                'MPDS_USERNAME' => $usernameBsre,
                                'MPDS_PASSWORD' => NULL,
                                'MPDS_EMAIL_TERDAFTAR' => $pegawai->MPG_EMAIL,
                                'MPDS_FILE_SCAN' => NULL,
                                'MPDS_TGL_TERBIT' => NULL,
                                'MPDS_TGL_ED' => NULL,
                                'MPDS_ISAKTIF' => '1',
                                'MPDS_USERINSERT' => $userId,
                                'MPDS_USERUPDATE' => $userId,
                                'MPDS_JENIS_AKUN' => '1',
                                'MST_PEG_RESIDENT_MPRES_KODE' => NULL
                            );
                            $idProfilDs = $ci->sign_model->addAccount($newProfil);
                        }
                        $id_dokumen = $sign['data'];

                        $idSave = NULL;
                        if(!empty($id_trans_digisign)){
                            $newSign = array(
                                'REF_KAT_DOK_DIGITAL_RKDD_KODE' => $kode_kategori_dokumen,
                                'TDD_NAMA_DOKUMEN' => $filename,
                                'TDD_JENIS_DOKUMEN' => $jenis_dokumen,
                                'MST_UNIT_MSU_KODE_SUMBER' => $kode_unit,
                                'MST_PROFIL_DS_MPDS_KODE' => $idProfilDs,
                                'TDD_ID_DATA' => $id_data,
                                'TDD_LOKASI_DOKUMEN' => $lokasi_dokumen,
                                'TDD_ID_DOKUMEN' => $id_dokumen,
                                // 'TDD_USERINSERT' => $userId,
                                'TDD_USERUPDATE' => $userId,
                                'TDD_ID_DATA_DETAIL' => $id_data_detail,
                                'SET_FILE_SHAR_SERV_SFSSERV_KOD' => $ftp_kode,
                                'TDD_ID_DOKUMEN_LOKAL' => $token_qrcode,
                                'TDD_IS_RAHASIA' => $isRahasia,
                                'TDD_FOLDER' => 'bsre',
                                'TDD_APP' => $this->app_code,
                                // 'MST_PEGAWAI_MPG_KODE_KIRIM' => NULL,
                                // 'TDD_IS_BATAL' => '0',
                                // 'TDD_USER_BATAL' => NULL,
                                // 'TDD_TGL_BATAL' => NULL,
                                'TDD_IS_TANDA_TANGAN' => '1',
                                // 'TDD_FOTO' => NULL,
                                // 'TDD_PARENT_ID' => NULL
                            );
                            $idSave = $ci->sign_model->updateSign($id_trans_digisign, $newSign);
                        }else{
                            $newSign = array(
                                'REF_KAT_DOK_DIGITAL_RKDD_KODE' => $kode_kategori_dokumen,
                                'TDD_NAMA_DOKUMEN' => $filename,
                                'TDD_JENIS_DOKUMEN' => $jenis_dokumen,
                                'MST_UNIT_MSU_KODE_SUMBER' => $kode_unit,
                                'MST_PROFIL_DS_MPDS_KODE' => $idProfilDs,
                                'TDD_ID_DATA' => $id_data,
                                'TDD_LOKASI_DOKUMEN' => $lokasi_dokumen,
                                'TDD_ID_DOKUMEN' => $id_dokumen,
                                'TDD_USERINSERT' => $userId,
                                'TDD_USERUPDATE' => $userId,
                                'TDD_ID_DATA_DETAIL' => $id_data_detail,
                                'SET_FILE_SHAR_SERV_SFSSERV_KOD' => $ftp_kode,
                                'TDD_ID_DOKUMEN_LOKAL' => $token_qrcode,
                                'TDD_IS_RAHASIA' => $isRahasia,
                                'TDD_FOLDER' => 'bsre',
                                'TDD_APP' => $this->app_code,
                                'MST_PEGAWAI_MPG_KODE_KIRIM' => NULL,
                                'TDD_IS_BATAL' => '0',
                                'TDD_USER_BATAL' => NULL,
                                'TDD_TGL_BATAL' => NULL,
                                'TDD_IS_TANDA_TANGAN' => '1',
                                'TDD_FOTO' => NULL,
                                'TDD_PARENT_ID' => NULL
                            );
                            $idSave = $ci->sign_model->addSign($newSign);
                        }                        
                        if(!empty($idSave)){
                            $updateLogSign = array(
                                'MST_PROFIL_DS_MPDS_KODE' => $idProfilDs,
                                'TKTTDS_STATUS_SUKSES' => '1',
                                'TRANS_DOKUMEN_DIGITAL_TDD_ID' => $idSave
                            );
                            $ci->sign_model->updateLogSign($idLgSave, $updateLogSign);

                            $data = array(
                                'id_trans' => $idSave,
                                'id_bsre' => $id_dokumen,
                                'token_qrcode'=> $token_qrcode,
                                'url_dokumen' => site_url('api/sign/load_dokumen/'.$filename.'?id_trans='.$idSave.'&id_bsre='.$id_dokumen)
                            );
                            $status = 1;

                            $sendFTP = sendToFTP($ftp_ip, $ftp_user, $ftp_pass, $ftp_port, $ftp_dir, $filename, $saveFileTo, TRUE, TRUE, FALSE);
                            if ($sendFTP['status'] == TRUE) {
                                $message = "Dokumen berhasil ditandatangani";
                                /**
                                 * hapus file tmp $fullPath
                                 * 
                                 * */
                                if(file_exists($fullPath)){
                                    @unlink($fullPath);
                                }
                            }else{
                                $message = "Kesalahan saat pindah ke FTP";
                            }

                            try {
                                $ci->load->model('sign/sign_callback_model');

                                $paramsCallback = array(
                                    'id_trans' => $idSave,
                                    'id_data' => $id_data,
                                    'id_data_detail' => $id_data_detail,
                                    'kode_kategori_dokumen' => $kode_kategori_dokumen,
                                    'id_profil_ds' => $idProfilDs,
                                    'token_qrcode' => $token_qrcode,
                                    'id_bsre' => $id_dokumen,
                                    'user_id' => $userId
                                );
                                $ci->sign_callback_model->afterSign($paramsCallback);
                            } catch (Exception $e) {
                                $log[] = $e->getMessage();
                            }
                        }else{
                            $message = "Kesalahan saat input db";
                        }
                    }else{
                        $dataJson = json_decode($sign['message'], TRUE);
                        if (json_last_error() == JSON_ERROR_NONE) {
                            if(!empty($dataJson['error'])){
                                $message = $dataJson['error'];
                            }else{
                                $message = $sign['message'];
                            }
                        }else{
                            $message = $sign['message'];
                        }
                        $log[] = $sign['log'];
                    }
                }
            }else{
                $message = validation_errors();
            }
        }
        $result = array(
            'status' => $status,
            'message' => $message,
            'valid_account' => $valid,
            'data' => $data,
            'log' => $log
        );
        return $result;
    }

    /** proses transaksi tanda tangan **/
    /**
     * parameter 
     * kode_pegawai (required): kode pegawai yg akan tanda tangan
     * tipe_pegawai (required): tipe pegawai, {pegawai, residen}
     * password (required): password pengganti passphrase
     * kode_kategori_dokumen (required): kode dokumen, referensi REF_KAT_DOKUMEN_DIGITAL
     * jenis_dokumen (required): jenis dokumen "1"= Institusi, "2"= Pribadi' untuk simetris berisi 1
     * kode_unit (optional): kode_unit pasien dirawat saat ini, atau kode unit poli, refensi MST_UNIT
     * id_data (required): nomer registrasi untuk dokumen pasien
     * id_data_detail (optional) : bisa berisi "nomer surat", "id resep", "atau identitas lainnya"
     * path_file_rss (required): lokasi path file pdf berada (kesepakatan di "tmp_mount/unsigned" diikuti folder-file atau nama file)
     * kode_seting_ftp (optional): kode seting fpt, jika ini diisi maka parameter path_file_rss akan menjadi lokasi file di dalam server ftp
     * token_qrcode (required): berisi token qrcode yang digenerate denga format sha1(kode_kategori_dokumen+id_data+time()) 
     * status_dokumen (required) : status rahasia atau tidak dokumen tersebut "1" = rahasia, "0" = tidak rahasia, misal dokumen pasien makan rahasia = 1
     * id_trans_digisign (optional) : ini berisi id transaksi dokumen digital, digunakan untuk proses tanda tangan dimana data dokumn sudah tersimpan (untk aplikasi digsign.simetris.net)
     * 
     * keterangan kegunan token qrcode
     * url dokumen public = https://digisign.sardjito.co.id/download/$token
     * url dokumen private = https://digisign.sardjito.co.id/verif/$token
     * 
     * response
     * status : "1" = berhasil, "0" = gagal
     * valid_account : "1" = akun password berhasil, "0" = akun salah
     * message : keterangan gagal/berhasil
     * data : 
     *  id_trans : id table transaksi
     *  id_bsre : id dokumen digital sign (kembalian dari server tanda tangan)
     *  token_qrcode
     *  url_dokumen
     * 
     * */
    public function proses_sign_rss($paramsData = array()){
        if(!empty($paramsData)){
            foreach ($paramsData as $key => $value) {
                $_POST[$key] = $value;
            }
        }

        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $valid = 1;
        $valid_account = 0;
        $status = 0;
        $message = "";
        $data = NULL;
        $log = array();     

        $ftp_kode = "";
        $ftp_ip = "";
        $ftp_user = "";
        $ftp_pass = "";
        $ftp_port = "";
        $ftp_dir = "";
        $setting = $ci->sign_model->getFileSharing('digital_sign_rss');
        if (!empty($setting)) {
            $ftp_kode = $setting->KODE_SETTING_TFP;
            $ftp_ip = $setting->IP_FTP;
            $ftp_user = $setting->USER_FTP;
            $ftp_pass = $setting->PASS_FTP;
            $ftp_port = $setting->PORT_FTP;
            $ftp_dir = $setting->DIR_FTP;
        }else{
            $valid = 0;
            $message = "Belum ada setting FTP";
        }

        if($valid == 1){
            $ci->form_validation->set_rules('kode_pegawai', 'kode_pegawai', 'required');
            $ci->form_validation->set_rules('tipe_pegawai', 'tipe_pegawai', 'required');

            $ci->form_validation->set_rules('kode_kategori_dokumen', 'kode_kategori_dokumen', 'required');
            $ci->form_validation->set_rules('jenis_dokumen', 'jenis_dokumen', 'required');
            $ci->form_validation->set_rules('kode_unit', 'kode_unit', '');

            $ci->form_validation->set_rules('id_data', 'id_data', 'required');
            $ci->form_validation->set_rules('id_data_detail', 'id_data_detail', '');
            $ci->form_validation->set_rules('path_file_rss', 'path_file_rss', 'required');
            $ci->form_validation->set_rules('token_qrcode', 'token_qrcode', 'required');
            $ci->form_validation->set_rules('status_dokumen', 'status_dokumen', 'required');
            $ci->form_validation->set_rules('id_trans_digisign', 'id_trans_digisign', '');
            
            if ($ci->form_validation->run() == TRUE) {
                $kodePegawai = $ci->security->xss_clean($ci->input->post('kode_pegawai'));
                $tipePegawai = $ci->security->xss_clean($ci->input->post('tipe_pegawai'));
                $inputPin = $ci->security->xss_clean($ci->input->post('password'));
                $pin = $ci->encrypt->sha1($inputPin);
                $userId = $this->userId;

                $kode_kategori_dokumen = $ci->security->xss_clean($ci->input->post('kode_kategori_dokumen'));
                $jenis_dokumen = $ci->security->xss_clean($ci->input->post('jenis_dokumen'));
                $kode_unit = $ci->security->xss_clean($ci->input->post('kode_unit'));
                if(empty($kode_unit)){
                    $kode_unit = NULL;
                }
                $id_data = $ci->security->xss_clean($ci->input->post('id_data'));
                $id_data_detail = $ci->input->post('id_data_detail');
                $path_file = $ci->input->post('path_file_rss');
                $token_qrcode = $ci->input->post('token_qrcode');
                $isRahasia = $ci->input->post('status_dokumen');
                if(!empty($isRahasia)){
                    $isRahasia = '1';
                }else{
                    $isRahasia = '0';
                }

                $isFileFromFtp = 0;
                $kode_seting_ftp = $ci->input->post('kode_seting_ftp');
                /**
                 * begin load file ftp
                 * 
                 * */
                if(!empty($kode_seting_ftp)){
                    $pdfData = getContentFileServer($kode_seting_ftp, $path_file, 'base64', 'kodeVar');
                    if($pdfData){
                        $pdfData = base64_decode($pdfData);
                        $filename = basename($path_file);

                        $saveFileTo = FCPATH."tmp_mount/unsigned/".$filename;
                        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                            $saveFileTo = str_replace('/', '\\', $saveFileTo);
                        } else {
                            $saveFileTo = str_replace('\\', '/', $saveFileTo);
                        }

                        @file_put_contents($saveFileTo, $pdfData);
                        if(file_exists($saveFileTo)){
                            $path_file = $saveFileTo;
                            $isFileFromFtp = 1;
                        }else{
                            $valid == 0;
                            $message = "Failed to create document";
                        }
                    }else{
                        $valid == 0;
                        $message = "Failed to load document";
                    }
                }                
                /**
                 * end load file ftp
                 * 
                 * */
                $log['path_file_rss'] = $path_file;

                 /**
                 * begin load file is ulr
                 * 
                 * */
                 if (filter_var($path_file, FILTER_VALIDATE_URL) && $isFileFromFtp == 0) {
                    $log['ulr'] = $path_file;
                    $contextOptions = array(
                    	'ssl' => array(
                    		'verify_peer'   => false
                    	)
                    );
                    $sslContext = stream_context_create($contextOptions);
                    $pdfData = file_get_contents($path_file, NULL, $sslContext);
                    if($pdfData){
                        $filename = basename($path_file);

                        $saveFileTo = FCPATH."tmp_mount/unsigned/".$filename;
                        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                            $saveFileTo = str_replace('/', '\\', $saveFileTo);
                        } else {
                            $saveFileTo = str_replace('\\', '/', $saveFileTo);
                        }

                        @file_put_contents($saveFileTo, $pdfData);
                        if(file_exists($saveFileTo)){
                            $path_file = $saveFileTo;
                            $isFileFromFtp = 1;
                        }else{
                            $valid == 0;
                            $message = "Failed to create document";
                        }
                    }else{
                        $valid == 0;
                        $message = "Failed to load document";
                    }
                 }

                 /**
                 * end load file is ulr
                 * 
                 * */

                $fullPath =  FCPATH.$path_file;
                $log['fullPath'] = $fullPath;
                if($isFileFromFtp == 1){
                    $fullPath =  $path_file;
                }
                if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                    $fullPath = str_replace('/', '\\', $fullPath);
                } else {
                    $fullPath = str_replace('\\', '/', $fullPath);
                }
                $filename = basename($fullPath);

                $log['sistem'] = 'rss';
                $log['akun'] = $kodePegawai;
                $log['tipe_akun'] = $tipePegawai;
                $log['server'] = $_SERVER['SERVER_ADDR'];
                $log['client'] = $this->getClientIp();

                $id_trans_digisign = $ci->security->xss_clean($ci->input->post('id_trans_digisign'));
                if(!empty($id_trans_digisign)){
                    $infoDok = $ci->sign_model->dataTransDigitalSign(array('id_trans' => $id_trans_digisign, 'id_data' => $id_data, 'kategori' => $kode_kategori_dokumen, 'is_ttd' => '0'));
                    if(empty($infoDok)){
                        $valid = 0;
                        $message = "Data dokumen tidak ditemukan";
                    }
                }

                $kodePeg = NULL;
                $kodeResiden = NULL;
                $idProfilDs = NULL;
                $akun = $ci->sign_model->dataAccountRss($kodePegawai, $tipePegawai);
                if(!empty($akun)){
                    $idProfilDs = $akun->MPDS_KODE;
                    $kodePeg = $akun->MST_PEGAWAI_MPG_KODE;
                    $kodeResiden = $akun->MST_PEG_RESIDENT_MPRES_KODE;
                    if($pin == $akun->MPDS_PASSWORD){
                        $valid_account = 1;
                    }else{
                        $message = "PIN salah"; 
                    }
                }else{
                    $message = "Data akun tidak ditemukan";
                }
                if($valid_account == 1 && $valid == 1){
                    if(file_exists($fullPath)){
                        $lokasi_dokumen = date('Y')."/".$kode_kategori_dokumen;
                        if(!empty($lokasi_dokumen)){
                            $ftp_dir .= "/".$lokasi_dokumen;
                        }

                        $sendFTP = sendToFTP($ftp_ip, $ftp_user, $ftp_pass, $ftp_port, $ftp_dir, $filename, $fullPath, TRUE, TRUE, FALSE);
                        if ($sendFTP['status'] == TRUE) {
                            $message = "Dokumen berhasil ditandatangani";

                            $idSave = NULL;
                            if(!empty($id_trans_digisign)){
                                $newSign = array(
                                    'REF_KAT_DOK_DIGITAL_RKDD_KODE' => $kode_kategori_dokumen,
                                    'TDD_NAMA_DOKUMEN' => $filename,
                                    'TDD_JENIS_DOKUMEN' => $jenis_dokumen,
                                    'MST_UNIT_MSU_KODE_SUMBER' => $kode_unit,
                                    'MST_PROFIL_DS_MPDS_KODE' => $idProfilDs,
                                    'TDD_ID_DATA' => $id_data,
                                    'TDD_LOKASI_DOKUMEN' => $lokasi_dokumen,
                                    'TDD_ID_DOKUMEN' => NULL,
                                    // 'TDD_USERINSERT' => $userId,
                                    'TDD_USERUPDATE' => $userId,
                                    'TDD_ID_DATA_DETAIL' => $id_data_detail,
                                    'SET_FILE_SHAR_SERV_SFSSERV_KOD' => $ftp_kode,
                                    'TDD_ID_DOKUMEN_LOKAL' => $token_qrcode,
                                    'TDD_IS_RAHASIA' => $isRahasia,
                                    'TDD_FOLDER' => 'rss',
                                    'TDD_APP' => $this->app_code,
                                    // 'MST_PEGAWAI_MPG_KODE_KIRIM' => NULL,
                                    // 'TDD_IS_BATAL' => '0',
                                    // 'TDD_USER_BATAL' => NULL,
                                    // 'TDD_TGL_BATAL' => NULL,
                                    'TDD_IS_TANDA_TANGAN' => '1',
                                    // 'TDD_FOTO' => NULL,
                                    // 'TDD_PARENT_ID' => NULL
                                );
                                $idSave = $ci->sign_model->updateSign($id_trans_digisign, $newSign);
                            }else{
                                $newSign = array(
                                    'REF_KAT_DOK_DIGITAL_RKDD_KODE' => $kode_kategori_dokumen,
                                    'TDD_NAMA_DOKUMEN' => $filename,
                                    'TDD_JENIS_DOKUMEN' => $jenis_dokumen,
                                    'MST_UNIT_MSU_KODE_SUMBER' => $kode_unit,
                                    'MST_PROFIL_DS_MPDS_KODE' => $idProfilDs,
                                    'TDD_ID_DATA' => $id_data,
                                    'TDD_LOKASI_DOKUMEN' => $lokasi_dokumen,
                                    'TDD_ID_DOKUMEN' => NULL,
                                    'TDD_USERINSERT' => $userId,
                                    'TDD_USERUPDATE' => $userId,
                                    'TDD_ID_DATA_DETAIL' => $id_data_detail,
                                    'SET_FILE_SHAR_SERV_SFSSERV_KOD' => $ftp_kode,
                                    'TDD_ID_DOKUMEN_LOKAL' => $token_qrcode,
                                    'TDD_IS_RAHASIA' => $isRahasia,
                                    'TDD_FOLDER' => 'rss',
                                    'TDD_APP' => $this->app_code,
                                    'MST_PEGAWAI_MPG_KODE_KIRIM' => NULL,
                                    'TDD_IS_BATAL' => '0',
                                    'TDD_USER_BATAL' => NULL,
                                    'TDD_TGL_BATAL' => NULL,
                                    'TDD_IS_TANDA_TANGAN' => '1',
                                    'TDD_FOTO' => NULL,
                                    'TDD_PARENT_ID' => NULL
                                );
                                $idSave = $ci->sign_model->addSign($newSign);
                            }
                            $data = array(
                                'id_trans' => $idSave,
                                'id_bsre' => NULL,
                                'token_qrcode'=> $token_qrcode,
                                'url_dokumen' => site_url('api/sign/load_dokumen/'.$filename.'?id_trans='.$idSave.'&token='.$token_qrcode)
                            );
                            $status = 1;
                            try {
                                $ci->load->model('sign/sign_callback_model');

                                $paramsCallback = array(
                                    'id_trans' => $idSave,
                                    'id_data' => $id_data,
                                    'id_data_detail' => $id_data_detail,
                                    'kode_kategori_dokumen' => $kode_kategori_dokumen,
                                    'id_profil_ds' => $idProfilDs,
                                    'token_qrcode' => $token_qrcode,
                                    'id_bsre' => NULL,
                                    'user_id' => $userId
                                );
                                $ci->sign_callback_model->afterSign($paramsCallback);
                            } catch (Exception $e) {
                                $log[] = $e->getMessage();
                            }
                        }else{
                            $message = "Gagal Menandatangani, Kesalahan server FTP";
                        }
                    }else{
                        $message = "File not exists";
                    }
                }
                
                $log['message'] = $message;

                $newLogSign = array(
                    'MST_PROFIL_DS_MPDS_KODE' => $idProfilDs,
                    'TKTTDS_ID_DOKUMEN_LOKAL' => $token_qrcode,
                    'TKTTDS_STATUS_SUKSES' => $status,
                    'TRANS_DOKUMEN_DIGITAL_TDD_ID' => NULL,
                    'TKTTDS_KET_KIRIM' => $message,
                    'TKTTDS_USERUPDATE' => $userId,
                    'MST_PEGAWAI_MPG_KODE' => $kodePeg ,
                    'MST_PEG_RESIDENT_MPRES_KODE' => $kodeResiden,
                    'TKTTDS_APP' => $this->app_code,
                    'REF_KAT_DOK_DIGITAL_RKDD_KODE' => $kode_kategori_dokumen,
                    'TKTTDS_KET_SISTEM' => json_encode($log),
                    'TKTTDS_FOLDER' => 'rss'
                );
                $idLgSave = $ci->sign_model->addLogSign($newLogSign);
            }else{
                $message = validation_errors();
            }
        }
        $result = array(
            'status' => $status,
            'message' => $message,
            'valid_account' => $valid_account,
            'data' => $data,
            'log' => $log
        );
        return $result;
    }

    /** load data dokumen **/
    /**
     * ulr simetris.rss/api/sign/load_dokumen
     * method get
     * parameter
     *  id_bsre dan id_trans
     *  atau token (code qrcode)
     *  atau id_data dan kode_kategori_dokumen dan id_data_detail (optional)
     * response file pdf atau pesan error
     * 
    */
    public function load_dokumen(){
        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $id_bsre = $ci->input->get('id_bsre');
        $id_trans = $ci->input->get('id_trans');
        $token = $ci->input->get('token');

        $id_data = $ci->input->get('id_data');
        $id_data_detail = $ci->input->get('id_data_detail');
        $kode_kategori_dokumen = $ci->input->get('kode_kategori_dokumen');
        if((!empty($id_trans) && !empty($id_bsre)) || !empty($token) || (!empty($kode_kategori_dokumen) && !empty($id_data))){
            $params = array(
                'id_bsre' => $id_bsre, 
                'id_trans' => $id_trans, 
                'token' => $token,
                'id_data' => $id_data, 
                'kategori' => $kode_kategori_dokumen, 
                'id_data_detail' => $id_data_detail
            );
            $infoDok = $ci->sign_model->dataTransDigitalSign($params);
            if(!empty($infoDok)){
                $dokSetting = $infoDok->SET_FILE_SHAR_SERV_SFSSERV_KOD;
                $dokPath = $infoDok->TDD_LOKASI_DOKUMEN;
                $fullPath = $infoDok->TDD_NAMA_DOKUMEN;
                if(!empty($dokPath)){
                    $fullPath = $dokPath."/".$fullPath;
                }
                return getContentFileServer($dokSetting, $fullPath, 'Content-Type: application/pdf', 'kodeVar');
            }else{
                return "Dokumen tidak ditemukan";
            }
        }else{
            return "Identitas dokumen kosong";
        }
    }

    /** load data dokumen **/
    /**
     * ulr simetris.rss/api/sign/load_dokumen_public
     * perbedaan dengan load_dokumen adalah ada pengecekan ddata rahasia, jika rahasia, tidak akan ditampilkan file
     * method get
     * parameter
     *  id_bsre dan id_trans
     *  atau token (code qrcode)
     *  atau id_data dan kode_kategori_dokumen dan id_data_detail (optional)
     * response file pdf atau pesan error
     * 
    */
    public function load_dokumen_public(){
        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $id_bsre = $ci->input->get('id_bsre');
        $id_trans = $ci->input->get('id_trans');
        $token = $ci->input->get('token');

        $id_data = $ci->input->get('id_data');
        $id_data_detail = $ci->input->get('id_data_detail');
        $kode_kategori_dokumen = $ci->input->get('kode_kategori_dokumen');
        if((!empty($id_trans) && !empty($id_bsre)) || !empty($token) || (!empty($kode_kategori_dokumen) && !empty($id_data))){
            $params = array(
                'id_bsre' => $id_bsre, 
                'id_trans' => $id_trans, 
                'token' => $token,
                'id_data' => $id_data, 
                'kategori' => $kode_kategori_dokumen, 
                'id_data_detail' => $id_data_detail
            );
            $infoDok = $ci->sign_model->dataTransDigitalSign($params);
            if(!empty($infoDok)){
                $dokSetting = $infoDok->SET_FILE_SHAR_SERV_SFSSERV_KOD;
                $dokPath = $infoDok->TDD_LOKASI_DOKUMEN;
                $fullPath = $infoDok->TDD_NAMA_DOKUMEN;
                $isRahasia = $infoDok->TDD_IS_RAHASIA;
                if($isRahasia == '0'){
                    if(!empty($dokPath)){
                        $fullPath = $dokPath."/".$fullPath;
                    }
                    return getContentFileServer($dokSetting, $fullPath, 'Content-Type: application/pdf', 'kodeVar');
                }else{
                    return "Dokumen bersifat rahasia, tidak bisa di download";
                }               
            }else{
                return "Dokumen tidak ditemukan";
            }
        }else{
            return "Identitas dokumen kosong";
        }
    }

    /** proses verifikasi dokumen by file **/
    /**
     * parameter 
     * path_file : lokasi path file pdf berada (kesepakatan di "tmp_mount/unsigned" diikuti folder-file atau nama file)
     * kode_seting_ftp (optional): kode seting fpt, jika ini diisi maka parameter path_file akan menjadi lokasi file di dalam server ftp
     * response
     * status : "1" = berhasil, "0" = gagal
     * message : keterangan gagal/berhasil
     * data : 
     * {
            "status": 1,
            "data": {
                "nama_dokumen": "040301202100238768002_101_file_dokumen_test.pdf",
                "jumlah_signature": 1,
                "notes": "Dokumen asli dan valid, tetapi dokumen tidak menggunakan waktu TSA dan sertifikat penandatangan tidak dapat diverifikasi",
                "details": [
                    {
                        "info_tsa": {
                            "name": null,
                            "tsa_cert_validity": "null to null"
                        },
                        "signature_field": "sig_1624593737508",
                        "info_signer": {
                            "issuer_dn": "CN=OSD DEMO,O=Badan Siber dan Sandi Negara,C=ID",
                            "signer_name": "User Development",
                            "signer_cert_validity": "2021-05-05 03:33:30.00 to 2022-05-05 03:33:30.00",
                            "signer_dn": "2.5.4.13=5105119MOYWLPHPT_Tanda Tangan Digital,E=hantek.bsre@bssn.go.id,CN=User Development,O=Personal,C=ID",
                            "cert_user_certified": false
                        },
                        "signature_document": {
                            "signed_using_tsa": false,
                            "reason": "Dokumen ditandatangani secara elektronik (pengujian UI)",
                            "document_integrity": true,
                            "signature_value": "314b301806092a864886f70d010903310b06092a864886f70d010701302f06092a864886f70d010904312204208eafb24d69b4775b49ad5484343c2161183d987d06b9dbd8730f64462cd3ecfd",
                            "signed_in": "2021-06-25 04:02:17.00",
                            "location": "",
                            "hash_value": "8eafb24d69b4775b49ad5484343c2161183d987d06b9dbd8730f64462cd3ecfd"
                        }
                    }
                ],
                "summary": "DOCUMENT VALID !!!"
            },
            "message": ""
        }
     * 
     **/

    public function verif_file(){
        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $status = 0;
        $data =  array();
        $message = '';
        $path_file = $ci->input->post('path_file');
        if(!empty($path_file)){
            $isFileFromFtp = 0;
            $kode_seting_ftp = $ci->input->post('kode_seting_ftp');
            /**
             * begin load file ftp
             * 
             * */
            if(!empty($kode_seting_ftp)){
                $pdfData = getContentFileServer($kode_seting_ftp, $path_file, 'base64', 'kodeVar');
                if($pdfData){
                    $pdfData = base64_decode($pdfData);
                    $filename = basename($path_file);

                    $saveFileTo = FCPATH."tmp_mount/unsigned/".$filename;
                    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                        $saveFileTo = str_replace('/', '\\', $saveFileTo);
                    } else {
                        $saveFileTo = str_replace('\\', '/', $saveFileTo);
                    }

                    @file_put_contents($saveFileTo, $pdfData);
                    if(file_exists($saveFileTo)){
                        $path_file = $saveFileTo;
                        $isFileFromFtp = 1;
                    }else{
                        $valid == 0;
                        $message = "Failed to create document";
                    }
                }else{
                    $valid == 0;
                    $message = "Failed to load document";
                }
            }                
            /**
             * end load file ftp
             * 
             * */
            $log['path_file'] = $path_file;

             /**
             * begin load file is ulr
             * 
             * */
             if (filter_var($path_file, FILTER_VALIDATE_URL) && $isFileFromFtp == 0) {
                $log['ulr'] = $path_file;
                $pdfData = file_get_contents($path_file);
                if($pdfData){
                    $filename = basename($path_file);

                    $saveFileTo = FCPATH."tmp_mount/unsigned/".$filename;
                    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                        $saveFileTo = str_replace('/', '\\', $saveFileTo);
                    } else {
                        $saveFileTo = str_replace('\\', '/', $saveFileTo);
                    }

                    @file_put_contents($saveFileTo, $pdfData);
                    if(file_exists($saveFileTo)){
                        $path_file = $saveFileTo;
                        $isFileFromFtp = 1;
                    }else{
                        $valid == 0;
                        $message = "Failed to create document";
                    }
                }else{
                    $valid == 0;
                    $message = "Failed to load document";
                }
             }

             /**
             * end load file is ulr
             * 
             * */

            if(file_exists($path_file)){
                $dataVerif = $this->signVerif($path_file);
                return $dataVerif;
            }else{
                $message = "File tidak ditemukan";
                $result = array(
                    'status' => $status,
                    'data' => $data,
                    'message'=> $message
                );
                return $result;
            }
        }else{
            $message = "File Path kosong";
            $result = array(
                'status' => $status,
                'data' => $data,
                'message'=> $message
            );
            return $result;
        }
    }

    /** proses verifikasi dokumen by token **/
    /**
     * parameter 
     * token : token dari qrcode
     * 
     * response
         {
        "status": 1,
        "data": {
            "nama_dokumen": "verif_1636092389_020109202100011655001_102_Test2.pdf",
            "jumlah_signature": 1,
            "notes": "Dokumen asli dan valid, tetapi dokumen tidak menggunakan waktu TSA dan sertifikat penandatangan tidak dapat diverifikasi",
            "details": [
                {
                    "info_tsa": {
                        "name": null,
                        "tsa_cert_validity": "null to null"
                    },
                    "signature_field": "sig_1625029414347",
                    "info_signer": {
                        "issuer_dn": "CN=OSD DEMO,O=Badan Siber dan Sandi Negara,C=ID",
                        "signer_name": "User Development",
                        "signer_cert_validity": "2021-05-05 03:33:30.00 to 2022-05-05 03:33:30.00",
                        "signer_dn": "2.5.4.13=5105119MOYWLPHPT_Tanda Tangan Digital,E=hantek.bsre@bssn.go.id,CN=User Development,O=Personal,C=ID",
                        "cert_user_certified": false
                    },
                    "signature_document": {
                        "signed_using_tsa": false,
                        "reason": "Dokumen ditandatangani secara elektronik (pengujian UI)",
                        "document_integrity": true,
                        "signature_value": "314b301806092a864886f70d010903310b06092a864886f70d010701302f06092a864886f70d01090431220420213eb15887ae53854095c59fa4145b98e3c535068ec7c7aa59b20a1e21aed9ab",
                        "signed_in": "2021-06-30 05:03:34.00",
                        "location": "",
                        "hash_value": "213eb15887ae53854095c59fa4145b98e3c535068ec7c7aa59b20a1e21aed9ab"
                    }
                }
            ],
            "summary": "DOCUMENT VALID !!!"
        },
        "message": ""
    }
     * */
    public function verif_token(){
        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $status = 0;
        $data =  array();
        $message = '';
        $token = $ci->input->post('token');
        if(!empty($token)){
            $infoDok = $ci->sign_model->dataTransDigitalSign(array('token' => $token));
            if(!empty($infoDok)){
                $dokSetting = $infoDok->SET_FILE_SHAR_SERV_SFSSERV_KOD;
                $dokPath = $infoDok->TDD_LOKASI_DOKUMEN;
                $fullPath = $infoDok->TDD_NAMA_DOKUMEN;
                if(!empty($dokPath)){
                    $fullPath = $dokPath."/".$fullPath;
                }
                if($infoDok->TDD_FOLDER == 'bsre'){
                    $pdfData = getContentFileServer($dokSetting, $fullPath, 'base64', 'kodeVar');
                    if($pdfData){
                        $pdfData = base64_decode($pdfData);
                        $filename = "verif_".time()."_".basename($infoDok->TDD_NAMA_DOKUMEN);

                        $saveFileTo = FCPATH."tmp_mount/unsigned/".$filename;
                        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                            $saveFileTo = str_replace('/', '\\', $saveFileTo);
                        } else {
                            $saveFileTo = str_replace('\\', '/', $saveFileTo);
                        }

                        @file_put_contents($saveFileTo, $pdfData);
                        if(file_exists($saveFileTo)){
                            $dataVerif = $this->signVerif($saveFileTo);
                            $result = array(
                                'status' => $dataVerif['status'],
                                'data' => $dataVerif['data'],
                                'message'=> $dataVerif['message']
                            );
                            return $result;
                        }else{
                            $message = "Failed to create document";
                            $result = array(
                                'status' => $status,
                                'data' => $data,
                                'message'=> $message
                            );
                            return $result;
                        }
                    }else{
                        $message = "Failed to load document";
                        $result = array(
                            'status' => $status,
                            'data' => $data,
                            'message'=> $message
                        );
                        return $result;
                    }
                }else{
                    $status = 1;
                    $message = "";
                    $data = array(
                        "nama_dokumen" => $infoDok->TDD_NAMA_DOKUMEN,
                        "jumlah_signature" => 1,
                        "notes" => "Tanda tangan elektronik valid",
                        "details" => array(
                            array(
                                "info_signer" => array(
                                    "signer_name" => $infoDok->MPDS_NAMA_AKUN
                                ),
                                "signature_document" => array(
                                    "signed_in" => $infoDok->TGL_TTD,
                                    "location" => 'RSS'
                                )
                            )
                        )
                    );
                    $result = array(
                        'status' => $status,
                        'data' => $data,
                        'message'=> $message
                    );
                    return $result;
                }       
            }else{
                $message = "Dokumen tidak ditemukan";
                $result = array(
                    'status' => $status,
                    'data' => $data,
                    'message'=> $message
                );
                return $result;
            }
        }else{
            $message = "Token kosong";
            $result = array(
                'status' => $status,
                'data' => $data,
                'message'=> $message
            );
            return $result;
        }   
    }

    /** load url dokumen **/
    /**
     * ulr : simetris.rss/api/sign/load_url_dokumen
     * parameter 
     * kode_kategori_dokumen (required): kode dokumen, referensi REF_KAT_DOKUMEN_DIGITAL
     * id_data (required): nomer registrasi untuk dokumen pasien
     * id_data_detail (optional) : bisa berisi "nomer surat", "id resep", "atau identitas lainnya"
     * 
     * response
     * status : "1" = berhasil, "0" = gagal
     * message : keterangan gagal/berhasil
     * data : url file pdf 
     * 
     * */
    public function load_url_dokumen(){
        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $data = "";
        $message = "";
        $status = 0;
        $id_data = $ci->input->get('id_data');
        $id_data_detail = $ci->input->get('id_data_detail');
        $kode_kategori_dokumen = $ci->input->get('kode_kategori_dokumen');
        if(!empty($id_data) && !empty($kode_kategori_dokumen)){
            $infoDok = $ci->sign_model->dataTransDigitalSign(array('id_data' => $id_data, 'id_data_detail' => $id_data_detail, 'kategori' => $kode_kategori_dokumen));
            if(!empty($infoDok)){
                $id_trans = $infoDok->TDD_ID;
                $id_bsre = $infoDok->TDD_ID_DOKUMEN;
                $filename = $infoDok->TDD_NAMA_DOKUMEN;
                $token = $infoDok->TDD_ID_DOKUMEN_LOKAL;

                $data = site_url('api/sign/load_dokumen/'.$filename.'?token='.$token);
                $status = 1;
            }else{
                $message = "Dokumen tidak ditemukan";
            }
        }else{
            $message = "Identitas dokumen kosong";
        }
        $result = array('status' => $status, 'data' => $data, 'message' => $message);
        return $result;
    }

    /**
     * ulr : simetris.rss/api/sign/load_url_muli_dokumen
     * method : post
     * parameter seperti pada fungsi load_url_dokumen_get
     * kode_kategori_dokumen (required): kode dokumen, referensi REF_KAT_DOKUMEN_DIGITAL
     * id_data (required): nomer registrasi untuk dokumen pasien
     * id_data_detail (optional) : bisa berisi "nomer surat", "id resep", "atau identitas lainnya"
     * format parameter :
     * {
            "id_data":"012801202200143586031",
            "dokumen":[
                {
                    "kode_kategori_dokumen":"105",
                    "id_data_detail":""
                },
                {
                    "kode_kategori_dokumen":"104",
                    "id_data_detail":""
                },
                {
                    "kode_kategori_dokumen":"103",
                    "id_data_detail":""
                }
            ]
        }
     * 
     * response
     * status : "1" = berhasil, "0" = gagal
     * message : keterangan gagal/berhasil
     * data : url file pdf 
     * 
     * */

    public function load_url_multi_dokumen(){
        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $data = "";
        $message = "";
        $status = 0;
        $id_data = $ci->input->post('id_data');
        $dokumen = $ci->input->post('dokumen');
        $resDoc = array();
        if(!empty($id_data) && !empty($dokumen) && is_array($dokumen)){
            foreach ($dokumen as $doc) {
                $urlDoc = '';
                $msgDoc = '';
                if(!empty($doc['kode_kategori_dokumen'])){
                    $infoDok = $ci->sign_model->dataTransDigitalSign(array('id_data' => $id_data, 'id_data_detail' => $doc['id_data_detail'], 'kategori' => $doc['kode_kategori_dokumen']));
                    if(!empty($infoDok)){
                        $id_trans = $infoDok->TDD_ID;
                        $id_bsre = $infoDok->TDD_ID_DOKUMEN;
                        $filename = $infoDok->TDD_NAMA_DOKUMEN;
                        $token = $infoDok->TDD_ID_DOKUMEN_LOKAL;
                        $urlDoc = site_url('api/sign/load_dokumen/'.$filename.'?token='.$token);
                    }else{
                        $msgDoc = "Dokumen tidak ditemukan";
                    }
                }else{
                    $msgDoc = "Kateori dokumen kosong";
                }
                $resDoc[] = array(
                    'id_data' => $id_data,
                    'kode_kategori_dokumen'=> $doc['kode_kategori_dokumen'],
                    'id_data_detail'=> $doc['id_data_detail'],
                    'url' => $urlDoc,
                    'message' => $msgDoc
                );
            }
        }else{
            $message = "Identitas dokumen kosong";
        }
        $result = array('status' => $status, 'data' => $resDoc, 'message' => $message);
        return $result;
    }

    /** cari data dokumen **/
    /**
     * parameter 
     * kode_pegawai (required): kode pegawai yg akan tanda tangan
     * kode_kategori_dokumen (optional): kode dokumen, referensi REF_KAT_DOKUMEN_DIGITAL
     * kode_unit (optional): kode_unit pasien dirawat saat ini, atau kode unit poli, refensi MST_UNIT
     * id_data (optional): nomer registrasi untuk dokumen pasien
     * id_data_detail (optional) : bisa berisi "nomer surat", "id resep", "atau identitas lainnya"
     * status_dokumen (optional) : status rahasia atau tidak dokumen tersebut "1" = rahasia, "0" = tidak rahasia, misal dokumen pasien makan rahasia = 1
     * tgl_ttd_awal (optional) : tanggal awal ttd DD-MM-YYYY
     * tgl_ttd_akhir (optional) : tanggal akhir ttd DD-MM-YYYY
     * 
     * keterangan kegunan token qrcode
     * 
     * response
     * status : "1" = berhasil, "0" = gagal
     * message : keterangan gagal/berhasil
     * data : array data
     *  
     * */
    public function cari_data_dokumen(){
        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $status = 0;
        $message = "";
        $data = NULL;

        $ci->form_validation->set_rules('kode_pegawai', 'kode_pegawai', 'required');
        $ci->form_validation->set_rules('kode_kategori_dokumen', 'kode_kategori_dokumen', '');
        $ci->form_validation->set_rules('tgl_ttd_awal', 'tgl_ttd_awal', '');
        $ci->form_validation->set_rules('tgl_ttd_akhir', 'tgl_ttd_akhir', '');
        $ci->form_validation->set_rules('kode_unit', 'kode_unit', '');
        $ci->form_validation->set_rules('id_data', 'id_data', '');
        $ci->form_validation->set_rules('id_data_detail', 'id_data_detail', '');      
        $ci->form_validation->set_rules('status_dokumen', 'status_dokumen', '');
        $ci->form_validation->set_rules('key_word', 'key_word', '');

        if ($ci->form_validation->run() == TRUE) {
            $kode_pegawai = $ci->security->xss_clean($ci->input->post('kode_pegawai'));
            $kode_kategori_dokumen = $ci->security->xss_clean($ci->input->post('kode_kategori_dokumen'));
            $tgl_ttd_awal = $ci->security->xss_clean($ci->input->post('tgl_ttd_awal'));
            $tgl_ttd_akhir = $ci->security->xss_clean($ci->input->post('tgl_ttd_akhir'));
            $kode_unit = $ci->security->xss_clean($ci->input->post('kode_unit'));
            $id_data = $ci->security->xss_clean($ci->input->post('id_data'));
            $id_data_detail = $ci->security->xss_clean($ci->input->post('id_data_detail'));
            $status_dokumen = $ci->security->xss_clean($ci->input->post('status_dokumen'));
            $key_word = $ci->security->xss_clean($ci->input->post('key_word'));

            $params = array(
                'kode_pegawai' => $kode_pegawai,
                'kode_kategori_dokumen' => $kode_kategori_dokumen,
                'tgl_ttd_awal' => !empty($tgl_ttd_awal)?dateReverse($tgl_ttd_awal):'',
                'tgl_ttd_akhir' => !empty($tgl_ttd_akhir)?dateReverse($tgl_ttd_akhir):'',
                'kode_unit' => $kode_unit,
                'id_data' => $id_data,
                'id_data_detail' => $id_data_detail,
                'status_dokumen' => $status_dokumen,
                'key_word' => $key_word
            );
            $data = $ci->sign_model->dataTransDigitalSignByParams($params);
            if(!empty($data)){
                $status = "1";
                $message = "Ditemukan data sebanyak ".count($data);
            }else{
                $message = "Tidak ditemukan data dokumen";
            }
        }else{
            $message = validation_errors();
        }
        $result = array(
            'status' => $status,
            'message' => $message,
            'data' => $data,
        );
        return $result;
    }

    /**
     * ulr : simetris.rss/api/sign/teruskan_tanda_tangan
     * method post
     * parameter 
     * kode_kategori_dokumen (required): kode dokumen, referensi REF_KAT_DOKUMEN_DIGITAL
     * id_data (required): nomer registrasi untuk dokumen pasien, no transaksi untuk data lain
     * id_data_detail (optional) : bisa berisi "nomer surat", "id resep", "atau identitas lainnya"
     * kode_pegawai_pengirim (required) : kode_pegawai pengirim
     * 
     * format parameter format object js :
     * {
            "id_data":"012801202200143586031",
            "id_data_detail":"011/123",
            "kode_kategori_dokumen":"100",
            "data_tujuan":[
                {
                    "kode_pegawai":"2010", --> kode pegawai yg akan tanda tangan
                    "tipe_pegawai":"residen", --> {pegawai, residen}
                    "aplikasi_sign":"3", --> {1=simetris; 2=efs; 3=digisign;}
                    "jenis_sign":"rss" --> {bsre=ditanda tangani oleh server bsre; rss=ditanda ngani oleh server rss;}
                },
                {
                    "kode_pegawai":"2009", --> kode pegawai yg akan tanda tangan
                    "tipe_pegawai":"pegawai", --> {pegawai, residen}
                    "aplikasi_sign":"2", --> {1=simetris; 2=efs; 3=digisign;}
                    "jenis_sign":"bsre" --> {bsre=ditanda tangani oleh server bsre; rss=ditanda ngani oleh server rss;}
                }
            ]
        }
     * 
     * atau format array php pada parameter data
     * $paramsData = array(
            "id_data" => "62352",
            "id_data_detail" => "",
            "kode_kategori_dokumen" => "120",
            "kode_pegawai_pengirim" => "2235",
            "data_tujuan" => array(
                array(
                    "kode_pegawai" => "23580",
                    "tipe_pegawai" => "pegawai",
                    "aplikasi_sign" => "3",
                    "jenis_sign" => "rss"
                ),
                array(
                    "kode_pegawai" => "15544",
                    "tipe_pegawai" => "pegawai",
                    "aplikasi_sign" => "3",
                    "jenis_sign" => "rssx"
                )
            )
        );
        $this->load->library('Digisign');
        $configSign = array('app_code'=> '');
        $sign = new Digisign($configSign);
        $terus = $sign->teruskan_tanda_tangan($paramsData);
     * 
     * NOTE : jika fungsi ini di akses dengan menyertakan parameter $paramsData, maka data post diabaikan atau akan diprioritas menggunakan data yg ada pada parameter
     * 
     * response
     * status : "1" = berhasil, "0" = gagal
     * message : keterangan gagal/berhasil
     * data : 
     * 
     * */
    public function teruskan_tanda_tangan($paramsData = array()){
        if(!empty($paramsData)){
            foreach ($paramsData as $key => $value) {
                $_POST[$key] = $value;
            }
        }

        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $data = array();
        $message = "";
        $status = 0;

        $userId = $this->userId;
        $id_data = $ci->input->post('id_data');
        $id_data_detail = $ci->input->post('id_data_detail');
        $kode_kategori_dokumen = $ci->input->post('kode_kategori_dokumen');
        $kode_pegawai_pengirim = $ci->input->post('kode_pegawai_pengirim');
        $data_tujuan = $ci->input->post('data_tujuan');

        $id_trans = NULL;
        $arrayValid = array();
        $arrayNewSign = array();
        if(!empty($id_data) && !empty($kode_kategori_dokumen)){
            $infoDok = $ci->sign_model->dataTransDigitalSign(array('id_data' => $id_data, 'id_data_detail' => $id_data_detail, 'kategori' => $kode_kategori_dokumen));
            if(!empty($infoDok)){
                $id_trans = $infoDok->TDD_ID;
                $id_bsre = $infoDok->TDD_ID_DOKUMEN;
                $filename = $infoDok->TDD_NAMA_DOKUMEN;
                $token = $infoDok->TDD_ID_DOKUMEN_LOKAL;

                $valid = 1;
                if(is_array($data_tujuan)){
                    foreach ($data_tujuan as $row) {
                        $messageLoop = '';

                        $kodePeg = NULL;
                        $kodeResiden = NULL;
                        $idProfilDs = NULL;
                        if(!empty($row['kode_pegawai']) && !empty($row['tipe_pegawai']) && !empty($row['aplikasi_sign']) && !empty($row['jenis_sign'])){
                            $kodePegawai = $row['kode_pegawai'];
                            $tipePegawai = $row['tipe_pegawai'];

                            if($row['jenis_sign'] == 'bsre'){
                                $akun = $ci->sign_model->dataAccount($kodePegawai);
                                if(!empty($akun)){
                                    $idProfilDs = $akun->MPDS_KODE;
                                    $kodePeg = $akun->MST_PEGAWAI_MPG_KODE;
                                    $kodeResiden = NULL;
                                }else{
                                    $valid = 0;
                                    $messageLoop = "Data akun tidak ditemukan";
                                }
                            }else if($row['jenis_sign'] == 'rss'){
                                $akun = $ci->sign_model->dataAccountRss($kodePegawai, $tipePegawai);
                                if(!empty($akun)){
                                    $idProfilDs = $akun->MPDS_KODE;
                                    $kodePeg = $akun->MST_PEGAWAI_MPG_KODE;
                                    $kodeResiden = $akun->MST_PEG_RESIDENT_MPRES_KODE;
                                }else{
                                    $valid = 0;
                                    $messageLoop = "Data akun tidak ditemukan";                                    
                                }
                            }else{
                                $valid = 0;
                                $messageLoop = "Jenis sign tidak valid";
                            }                            
                        }else{
                            $valid = 0;
                            $messageLoop = 'parameter item tujuan tidak lengkap';
                        }
                        if(!empty($idProfilDs)){
                            $idDokLokal = sha1($infoDok->REF_KAT_DOK_DIGITAL_RKDD_KODE.$infoDok->TDD_ID_DATA.rand().time());
                            $arrayNewSign[] = array(
                                'REF_KAT_DOK_DIGITAL_RKDD_KODE' => $infoDok->REF_KAT_DOK_DIGITAL_RKDD_KODE,
                                'TDD_NAMA_DOKUMEN' => $infoDok->TDD_NAMA_DOKUMEN,
                                'TDD_JENIS_DOKUMEN' => $infoDok->TDD_JENIS_DOKUMEN,
                                'MST_UNIT_MSU_KODE_SUMBER' => $infoDok->MST_UNIT_MSU_KODE_SUMBER,
                                'MST_PROFIL_DS_MPDS_KODE' => $idProfilDs,
                                'TDD_ID_DATA' => $infoDok->TDD_ID_DATA,
                                'TDD_LOKASI_DOKUMEN' => $infoDok->TDD_LOKASI_DOKUMEN,
                                'TDD_ID_DOKUMEN' => NULL,
                                'TDD_USERINSERT' => $userId,
                                'TDD_USERUPDATE' => $userId,
                                'TDD_ID_DATA_DETAIL' => $infoDok->TDD_ID_DATA_DETAIL,
                                'SET_FILE_SHAR_SERV_SFSSERV_KOD' => $infoDok->SET_FILE_SHAR_SERV_SFSSERV_KOD,
                                'TDD_ID_DOKUMEN_LOKAL' => $idDokLokal,
                                'TDD_IS_RAHASIA' => $infoDok->TDD_IS_RAHASIA,
                                'TDD_FOLDER' => $row['jenis_sign'],
                                'TDD_APP' => $row['aplikasi_sign'],
                                'MST_PEGAWAI_MPG_KODE_KIRIM' => $kode_pegawai_pengirim,
                                'TDD_IS_BATAL' => '0',
                                'TDD_USER_BATAL' => NULL,
                                'TDD_TGL_BATAL' => NULL,
                                'TDD_IS_TANDA_TANGAN' => '0',
                                'TDD_FOTO' => NULL,
                                'TDD_PARENT_ID' => NULL
                            );
                            $row['valid'] = "1";
                            $row['message'] = "valid";
                            $arrayValid[] = $row;
                        }else{
                            $row['valid'] = "0";
                            $row['message'] = $messageLoop;
                            $arrayValid[] = $row;
                        }
                    }
                }else{
                    $valid = 0;
                    $message = 'Data tujuan tidak valid';
                }
                if($valid == 1){
                    if(!empty($arrayNewSign)){
                        $status = $ci->sign_model->insertSignTeruskan($id_trans, $arrayNewSign);
                        $message = "Berhasil meneruskan tandatangan";
                    }
                }else{
                    $message = "Terdapat parameter data yang tidak valid";
                }
            }else{
                $message = "Dokumen tidak ditemukan";
            }
        }else{
            $message = "Identitas dokumen tidak lengkap";
        }
        if($status == 0){
            $data['data_tujuan'] = $arrayValid;
        }        
        $result = array('status' => $status, 'data' => $data, 'message' => $message);
        return $result;
    }

    /** proses simpan_draf_sign tanda tangan **/
    /**
     * url: simetris.rss/api/simpan_draf_sign
     * method : post
     * parameter 
     * jenis_sign (required): {bsre=ditanda tangani oleh server bsre; rss=ditanda ngani oleh server rss;}
     * aplikasi_sign (required): {1=simetris; 2=efs; 3=digisign;}
     * kode_pegawai_pengirim (optional) : kode_pegawai pengirim
     * kode_pegawai (required): kode pegawai yg akan tanda tangan
     * tipe_pegawai (required): tipe pegawai, {pegawai, residen}
     * kode_kategori_dokumen (required): kode dokumen, referensi REF_KAT_DOKUMEN_DIGITAL
     * jenis_dokumen (required): jenis dokumen "1"= Institusi, "2"= Pribadi' untuk simetris berisi 1
     * kode_unit (optional): kode_unit pasien dirawat saat ini, atau kode unit poli, refensi MST_UNIT
     * id_data (required): nomer registrasi untuk dokumen pasien
     * id_data_detail (optional) : bisa berisi "nomer surat", "id resep", "atau identitas lainnya"
     * path_file (required): lokasi path file pdf berada (kesepakatan di "tmp_mount/unsigned" diikuti folder-file atau nama file)
     * token_qrcode (required): berisi token qrcode yang digenerate denga format sha1(kode_kategori_dokumen+id_data+time()) 
     * status_dokumen (required) : status rahasia atau tidak dokumen tersebut "1" = rahasia, "0" = tidak rahasia, misal dokumen pasien makan rahasia = 1
     * 
     * keterangan kegunan token qrcode
     * url dokumen public = https://digisign.sardjito.co.id/download/$token
     * url dokumen private = https://digisign.sardjito.co.id/verif/$token
     * 
     * response
     * status : "1" = berhasil, "0" = gagal
     * message : keterangan gagal/berhasil
     * data : 
     *  id_trans : id table transaksi
     *  id_bsre : id dokumen digital sign (kembalian dari server tanda tangan)
     *  token_qrcode : token_qrcode
     *  url_dokumen
     * 
     * */
    public function simpan_draf_sign($paramsData = array()){
        if(!empty($paramsData)){
            foreach ($paramsData as $key => $value) {
                $_POST[$key] = $value;
            }
        }

        $ci =& get_instance();
        $model = array(
            'sign/sign_model'
        );
        $ci->load->model($model);
        $ci->load->library('form_validation');
        $ci->load->helper('application_helper');

        $valid = 1;
        $status = 0;
        $message = "";
        $data = NULL;
        $log = array();     

        $ftp_kode = "";
        $ftp_ip = "";
        $ftp_user = "";
        $ftp_pass = "";
        $ftp_port = "";
        $ftp_dir = "";
        $setting = $ci->sign_model->getFileSharing('digital_sign_upload');
        if (!empty($setting)) {
            $ftp_kode = $setting->KODE_SETTING_TFP;
            $ftp_ip = $setting->IP_FTP;
            $ftp_user = $setting->USER_FTP;
            $ftp_pass = $setting->PASS_FTP;
            $ftp_port = $setting->PORT_FTP;
            $ftp_dir = $setting->DIR_FTP;
        }else{
            $valid = 0;
            $message = "Belum ada setting FTP";
        }

        if($valid == 1){
            $ci->form_validation->set_rules('jenis_sign', 'jenis_sign', 'required');
            $ci->form_validation->set_rules('aplikasi_sign', 'aplikasi_sign', 'required');
            $ci->form_validation->set_rules('kode_pegawai_pengirim', 'kode_pegawai_pengirim', '');
            $ci->form_validation->set_rules('kode_pegawai', 'kode_pegawai', 'required');
            $ci->form_validation->set_rules('tipe_pegawai', 'tipe_pegawai', 'required');

            $ci->form_validation->set_rules('kode_kategori_dokumen', 'kode_kategori_dokumen', 'required');
            $ci->form_validation->set_rules('jenis_dokumen', 'jenis_dokumen', 'required');
            $ci->form_validation->set_rules('kode_unit', 'kode_unit', '');

            $ci->form_validation->set_rules('id_data', 'id_data', 'required');
            $ci->form_validation->set_rules('id_data_detail', 'id_data_detail', '');
            $ci->form_validation->set_rules('path_file', 'path_file', 'required');
            $ci->form_validation->set_rules('token_qrcode', 'token_qrcode', 'required');
            $ci->form_validation->set_rules('status_dokumen', 'status_dokumen', 'required');
            
            if ($ci->form_validation->run() == TRUE) {
                $jenis_sign = $ci->security->xss_clean($ci->input->post('jenis_sign'));
                $aplikasi_sign = $ci->security->xss_clean($ci->input->post('aplikasi_sign'));
                $kode_pegawai_pengirim = $ci->security->xss_clean($ci->input->post('kode_pegawai_pengirim'));
                $kodePegawai = $ci->security->xss_clean($ci->input->post('kode_pegawai'));
                $tipePegawai = $ci->security->xss_clean($ci->input->post('tipe_pegawai'));
                $userId = $this->userId;

                $kode_kategori_dokumen = $ci->security->xss_clean($ci->input->post('kode_kategori_dokumen'));
                $jenis_dokumen = $ci->security->xss_clean($ci->input->post('jenis_dokumen'));
                $kode_unit = $ci->security->xss_clean($ci->input->post('kode_unit'));
                if(empty($kode_unit)){
                    $kode_unit = NULL;
                }
                $id_data = $ci->security->xss_clean($ci->input->post('id_data'));
                $id_data_detail = $ci->input->post('id_data_detail');
                $path_file = $ci->input->post('path_file');
                $token_qrcode = $ci->input->post('token_qrcode');
                $isRahasia = $ci->input->post('status_dokumen');
                if(!empty($isRahasia)){
                    $isRahasia = '1';
                }else{
                    $isRahasia = '0';
                }

                $fullPath =  FCPATH.$path_file;
                if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                    $fullPath = str_replace('/', '\\', $fullPath);
                } else {
                    $fullPath = str_replace('\\', '/', $fullPath);
                }
                $filename = basename($fullPath);

                $kodePeg = NULL;
                $kodeResiden = NULL;
                $idProfilDs = NULL;
                if($jenis_sign == 'bsre'){
                    $akun = $ci->sign_model->dataAccount($kodePegawai);
                    if(!empty($akun)){
                        $idProfilDs = $akun->MPDS_KODE;
                        $kodePeg = $akun->MST_PEGAWAI_MPG_KODE;
                        $kodeResiden = NULL;
                    }else{
                        $valid = 0;
                        $message = "Data akun tidak ditemukan";
                    }
                }else if($jenis_sign == 'rss'){
                    $akun = $ci->sign_model->dataAccountRss($kodePegawai, $tipePegawai);
                    if(!empty($akun)){
                        $idProfilDs = $akun->MPDS_KODE;
                        $kodePeg = $akun->MST_PEGAWAI_MPG_KODE;
                        $kodeResiden = $akun->MST_PEG_RESIDENT_MPRES_KODE;
                    }else{
                        $valid = 0;
                        $message = "Data akun tidak ditemukan";                                    
                    }
                }else{
                    $valid = 0;
                    $message = "Jenis sign tidak valid";
                }                            

                if($valid == 1){
                    if(file_exists($fullPath)){
                        $lokasi_dokumen = date('Y')."/".$kode_kategori_dokumen;
                        if(!empty($lokasi_dokumen)){
                            $ftp_dir .= "/".$lokasi_dokumen;
                        }

                        $sendFTP = sendToFTP($ftp_ip, $ftp_user, $ftp_pass, $ftp_port, $ftp_dir, $filename, $fullPath, TRUE, TRUE, FALSE);
                        if ($sendFTP['status'] == TRUE) {
                            $message = "Dokumen berhasil disimpan";

                            $newSign = array(
                                'REF_KAT_DOK_DIGITAL_RKDD_KODE' => $kode_kategori_dokumen,
                                'TDD_NAMA_DOKUMEN' => $filename,
                                'TDD_JENIS_DOKUMEN' => $jenis_dokumen,
                                'MST_UNIT_MSU_KODE_SUMBER' => $kode_unit,
                                'MST_PROFIL_DS_MPDS_KODE' => $idProfilDs,
                                'TDD_ID_DATA' => $id_data,
                                'TDD_LOKASI_DOKUMEN' => $lokasi_dokumen,
                                'TDD_ID_DOKUMEN' => NULL,
                                'TDD_USERINSERT' => $userId,
                                'TDD_USERUPDATE' => $userId,
                                'TDD_ID_DATA_DETAIL' => $id_data_detail,
                                'SET_FILE_SHAR_SERV_SFSSERV_KOD' => $ftp_kode,
                                'TDD_ID_DOKUMEN_LOKAL' => $token_qrcode,
                                'TDD_IS_RAHASIA' => $isRahasia,
                                'TDD_FOLDER' => $jenis_sign,
                                'TDD_APP' => $aplikasi_sign,
                                'MST_PEGAWAI_MPG_KODE_KIRIM' => $kode_pegawai_pengirim,
                                'TDD_IS_BATAL' => '0',
                                'TDD_USER_BATAL' => NULL,
                                'TDD_TGL_BATAL' => NULL,
                                'TDD_IS_TANDA_TANGAN' => '0',
                                'TDD_FOTO' => NULL,
                                'TDD_PARENT_ID' => NULL
                            );
                            $idSave = $ci->sign_model->addSign($newSign);
                            if($idSave){
                                $message = "Dokumen berhasil disimpan";
                                $status = 1;
                                $data = array(
                                    'id_trans' => $idSave,
                                    'id_bsre' => NULL,
                                    'token_qrcode'=> $token_qrcode
                                );
                            }else{
                                $message = "Dokumen gagal disimpan";
                            }
                        }else{
                            $message = "Gagal menyimpan ke server FTP";
                        }
                    }else{
                        $message = "File not exists";
                    }
                }
            }else{
                $message = validation_errors();
            }
        }
        $result = array(
            'status' => $status,
            'message' => $message,
            'data' => $data
        );
        return $result;
    }

}