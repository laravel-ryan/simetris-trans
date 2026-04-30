<?php
class Snap_aspi {
    protected $CI;
    protected $timestamp;
    protected $signature;
    protected $partner_service_id;
    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->model(array('keuangan/snap_aspi_model'));
        $this->partner_service_id = SNAP_BTN_PARTNER_SERVICE_ID;
    }
    public function signatureAuth(){ 
        $this->timestamp = date('Y-m-d H:i:s'.'+07:00');
        $this->timestamp = str_replace(' ','T', $this->timestamp);
        $string_to_sign = SNAP_BTN_CLIENT_ID.'|'.$this->timestamp;
        $this->signature = $this->signatureTokenAspiBtn($string_to_sign);
        
        // echo '<pre>';var_dump($string_to_sign);echo '<pre>';die();

        $header = array();
        $header[] = 'X-TIMESTAMP:'.$this->timestamp;
        $header[] = 'X-CLIENT-KEY:'.SNAP_BTN_CLIENT_ID;
        $header[] = 'X-SIGNATURE:'.$this->signature;
        $header[] = 'Content-Type:application/json';

        // echo '<pre>';var_dump($header);echo '<pre>';die();


        
        // $header = array();
        // $header[] = 'Authorization Bearer '.SNAP_OAUTH_BEARER;
        // $header[] = 'Content-Type:application/json';
        // $header[] = 'X-TIMESTAMP:'.$this->timestamp;
        // $header[] = 'X-SIGNATURE:'.SNAP_BTN_CLIENT_ID;
        // $header[] = 'X-PARTNER-ID:'.SNAP_APIKEY_ID;
        
        // $header[] = 'Content-Length:0';

        // X-TIMESTAMP String M 25 Format : ISO 8601
        // X-CLIENT-KEY String M - OAuth ID
        // X-SIGNATURE Base64 M -
        // Autentikasi Signature untuk 
        // Retrieve Token (A.2.2.1)
        // Origin String M - Nama Domain Anda

        $postfields = json_encode(array(
            'grantType'=>'client_credentials',
            'additionalInfo'=>array()
        ));

        // echo '<pre>';var_dump($postfields);echo '<pre>';die();
        // https://apidevportal.aspi-indonesia.or.id:44310/
        $url = SNAP_BTN_URL.'/access-token/b2b';

        // echo '<pre>';var_dump(SNAP_BTN_CLIENT_ID);echo '<pre>';
        // echo '<pre>';var_dump(SNAP_BTN_PARTNER_SERVICE_ID);echo '<pre>';
        // echo '<pre>';var_dump(SNAP_BTN_URL);echo '<pre>';
        // die();
        // echo '<pre>';var_dump($url);echo '<pre>';die();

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

        // echo '<pre>';var_dump($response);echo '</pre>';
        // echo '<pre>';var_dump($httpcode);echo '</pre>';
        // echo '<pre>';var_dump($header_size);echo '</pre>';
        // echo '<pre>';var_dump($responseHeader);echo '</pre>';
        // echo '<pre>';var_dump($responseBody);echo '</pre>';
        // die();
        // curl_close ($ch);
        
        $response = json_decode($responseBody, 1);
        //echo '<pre>';var_dump($response);echo '</pre>';die();
        if($httpcode != 200){
            $msg = !empty($response['responseMessage'])?$response['responseMessage']:'';
            $responseCode = !empty($response['responseCode'])?$response['responseCode']:'';

            $return = array(
                'status'=>FALSE,
                'msg'=>'Terjadi kesalahan. '.$msg.' ('.$responseCode.')',
                'data'=>array()
            );
        }
        else{
            $msg = !empty($response['responseMessage'])?$response['responseMessage']:'';
            $return = array(
                'status'=>TRUE,
                'msg'=>$msg,
                'data'=>array(
                    'accessToken'=>$response['accessToken']
                )
            );
        }

        return $return;        
    }

    private function signatureTokenAspiBtn($data){

        $private_key = $this->getPrivateKeyBTN();

        // $binary_signature = "";

        $algo = OPENSSL_ALGO_SHA256;
        openssl_sign($data, $binary_signature, $private_key, $algo);
        $signature = base64_encode($binary_signature);
        
        return $signature;
        // echo $timestamp = time();// I need here PHP curent date and timestamp
        // echo "<br>";
        // print_r($signature);
    }

    function signatureLayananApiAspiBtn($params){
        $private_key = $this->getPrivateKeyBTN();

        $HTTPMethod = $params['HTTPMethod'];
        $EndpointUrl = '/snap/v1'.$params['EndpointUrl'];
        $AccessToken = $params['AccessToken'];
        $RequestBody = $params['RequestBody'];
        $XTIMESTAMP = $params['XTIMESTAMP'];
        
        $hashed_RequestBody = hash('sha256', $RequestBody);//SHA-256($RequestBody)
        // $hex_RequestBody = bin2hex($hashed_RequestBody);//HexEncode()
        // $hex_RequestBody = strtolower($hex_RequestBody);
        $processed_request_body = $hashed_RequestBody;
        // $processed_request_body = $hashed_RequestBody;
        // $processed_request_body ='0757f8e0cc375d16b34c2e42010bdf6797942978805ee4b005491984e87c7d97';

        $string_to_sign = $HTTPMethod.":".$EndpointUrl.":".$AccessToken.":".$processed_request_body.":".$XTIMESTAMP;

        

        // $signature = hash_hmac('sha512', $string_to_sign, SNAP_BTN_APIKEY_ID);
        $signature = hash_hmac('sha512', $string_to_sign, SNAP_BTN_API_KEY_SECRET, TRUE);
        $signature = base64_encode($signature);
        // echo '<pre>';var_dump($string_to_sign);echo '</pre>';die();
        // $signature = hash_hmac('sha512', $string_to_sign, $private_key);
        // $signature= base64_encode($signature);
        // $signature = strtolower($signature);
        $return = array();
        $return['signature'] = $signature;
        $return['string_to_sign'] = $string_to_sign;
        
        return $return;
    }

    function prosesLayananApiBTN($params){
        $get_signature = $this->signatureAuth();
        // echo '<pre>';var_dump($get_signature);echo '<pre>';die();
        if (!empty($get_signature['status'])) {
            $rand1= rand(0,9);
            $rand2= rand(0,9);
            $time = date("YmdHis");
            $external_id = $time.$rand1.$rand2;
    
            $timestamp_header_layanan_api = date('Y-m-d H:i:s'.'+07:00');
            $timestamp_header_layanan_api = str_replace(' ','T', $timestamp_header_layanan_api);
            //$timestamp_header_layanan_api = $this->timestamp;//coba kalau pakai timestamp yg sama dg gettoken
            $end_point_url = $params['end_point_url'];
            $postfields = $params['postfields'];
            // $timestamp_header_layanan_api ='2023-12-19T11:38:51+07:00';
    
            $params_signature_layanan_api['HTTPMethod']= 'POST';
            $params_signature_layanan_api['EndpointUrl']= $end_point_url;
            $params_signature_layanan_api['AccessToken']= $get_signature['data']['accessToken'];
            $params_signature_layanan_api['RequestBody']= $postfields;
            $params_signature_layanan_api['XTIMESTAMP']= $timestamp_header_layanan_api;
    // echo '<pre>';var_dump($params_signature_layanan_api);echo '<pre>';die();
            $signature = $this->signatureLayananApiAspiBtn($params_signature_layanan_api);
    // echo '<pre>';var_dump($signature);echo '<pre>';die();
            // $timestamp_header_layanan_api = date('Y-m-d H:i:s'.'+07:00');
            // $timestamp_header_layanan_api = str_replace(' ','T', $timestamp_header_layanan_api);
            $header = array();
            $header[] = 'Authorization: Bearer '.$get_signature['data']['accessToken'];
            $header[] = 'Content-Type:application/json';
            $header[] = 'X-TIMESTAMP:' . $timestamp_header_layanan_api;
            $header[] = 'X-SIGNATURE:' . $signature['signature'];
            $header[] = 'X-PARTNER-ID:' . SNAP_BTN_APIKEY_ID;
            $header[] = 'X-EXTERNAL-ID:'.$external_id;
            $header[] = 'CHANNEL-ID:12345';
            $header[] = 'Origin:10.100.254.153';
            
            $url = SNAP_BTN_URL . $end_point_url;
    
            // $header = json_encode($header);
            // echo '<pre>';var_dump($url);echo '</pre>';
            // echo '<pre>';var_dump($header);echo '</pre>';
            // echo '<pre>';var_dump($signature);echo '</pre>';
            // echo '<pre>';var_dump($postfields);echo '</pre>';
            // echo 'string to sign = <pre>';var_dump($signature['string_to_sign']);echo '</pre>';
            // die();
    
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HEADER, TRUE);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postfields);
            
            //debug keluarin header request
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_VERBOSE, true);
    
            // $streamVerboseHandle = fopen('php://temp', 'w+');
            // curl_setopt($ch, CURLOPT_STDERR, $streamVerboseHandle);
    
            $response = curl_exec($ch);
            
            // lanjutan debug keluarin header request
            // mengakses variabel yg berisi keterangan curl 
            // rewind($streamVerboseHandle);
            // $verboseLog = stream_get_contents($streamVerboseHandle);
            
            // echo "cUrl verbose information:\n", 
            //      "<pre>", htmlspecialchars($verboseLog), "</pre>\n"; die();
    
            $data_return['httpcode'] = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $data_return['header_size'] = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            $data_return['responseHeader'] = substr($response, 0, $header_size);
            $responseBody = substr($response, $data_return['header_size']);
    
            curl_close($ch);
    
            $data_return['responseBody'] = json_decode($responseBody, 1);

            if($data_return['httpcode'] == 200){
                if(empty($data_return['responseBody'])){
                    $return = array(
                        'status'=>FALSE,
                        'msg'=>'Request gagal dengan pesan : Response dari BTN tidak terbaca.',
                        'data'=>array()
                    );
                    return $return;
                }
                $kode_respon = substr($data_return['responseBody']['responseCode'],0,3);
                if($kode_respon != 200){
                    $return = array(
                        'status'=>FALSE,
                        'msg'=>'Request gagal dengan pesan : '.$hasil_proses_layanan_api['data']['responseMessage'],
                        'data'=>array()
                    );
                    return $return;
                }
                $return = array(
                    'status'=>TRUE,
                    'msg'=>'Proses Berhasil',
                    'data'=>$data_return['responseBody']
                );
                return $return;
            }
            else{
                $msg = 'Respon Body dari BTN Tidak Terbaca';
                if($data_return['responseBody']){
                    $msg = $data_return['responseBody']['responseMessage'];
                }
                $return = array(
                    'status'=>FALSE,
                    'msg'=>$msg,
                    'data'=>array()
                );
                return $return;
            }
        } else {
            $get_signature['data'] = array();
            $return = $get_signature;
            return $return;
        }
    }

    /** 
    * parameter yang digunakan
    *   > (mandatory) userid = userinsert from session
    *   > (optional) nama_tabel = nama tabel terkait proses
    *   > (optional) id_tabel = id dari parameter nama_tabel terkait proses
    *   > (mandatory) kode_jenis_va = REF_JENIS_VIRTUAL_ACCOUNT (2digit)
    *   > (mandatory) nama_va = isikan nama bebas
    *   > (mandatory) jumlah_tagihan = integer nilai tagihan
    *   > (mandatory) tipe = F =full (sesuai tagihan), P =partial (bisa dicicil)
    *   > (optional) deskripsi = keterangan bebas, boleh kosong
    *   > (optional) peruntukan = keterangan bebas, boleh kosong
    *   > (optional) tgl_open = tgl awal va bisa dibayar, jika kosong maka sysdate
    *   > (optional) tgl_close = tgl akhir va bisa dibayar, jika kosong maka sysdate+60
    */
    /**
     * response
     * array(
     *      'status' => TRUE/FALSE
     *      'msg'=>pesan kesalahan
     *      'data'=>if FALSE return empty array, else return array(
     *           no_va => xxx
     *           nama_va => xxx
     *           jumlah_tagihan => xxx
     *           tipe => xxx
     *           tgl_expired => xxx
     *           deskripsi => xxx
     *           peruntukan => xxx
     *      )
     * )
     */
    /**
    *   Keterangan Teknis
    *      customer_number = 11 digit (2 digit kode REF_JENIS_VIRTUAL_ACCOUNT, 9 bebas
    *      YYYYYYYYY = sesuai kebutuhan, bisa berisi : 
    *          - YYMMDD+ counter
    *          - id dari table transaksi 
    *          - dll)
    *       no_va = 
     */
    function createVABTN($params){
        $kode_jenis_va = $params['kode_jenis_va'];

        $return = array(
            'status'=>FALSE,
            'msg'=>'GAGAL CREATE VA. Terjadi kesalahan pada sistem.',
            'data'=>array()
        );

        if(empty($params['userid'])){
            $return['msg'] = 'GAGAL CREATE VA. Terjadi kesalahan : User id pembuat VA tidak ditemukan.';
            return $return;
        }
        if(empty($params['kode_jenis_va'])){
            $return['msg'] = 'GAGAL CREATE VA. Terjadi kesalahan : Parameter kode jenis va tidak ditemukan.';
            return $return;
        }
        if(empty($params['nama_va'])){
            $return['msg'] = 'GAGAL CREATE VA. Terjadi kesalahan : Parameter nama va tidak ditemukan.';
            return $return;
        }
        if(empty($params['jumlah_tagihan'])){
            $return['msg'] = 'GAGAL CREATE VA. Terjadi kesalahan : Parameter jumlah tagihan tidak ditemukan.';
            return $return;
        }
        if(empty($params['tipe'])){
            $return['msg'] = 'GAGAL CREATE VA. Terjadi kesalahan : Parameter tipe tidak ditemukan.';
            return $return;
        }  
        if(empty($params['deskripsi'])){
            $return['msg'] = 'GAGAL CREATE VA. Terjadi kesalahan : Parameter tipe tidak ditemukan.';
            return $return;
        }
        else{
            if(strlen($params['deskripsi']) > 60){
                $return['msg'] = 'GAGAL CREATE VA. Terjadi kesalahan : Deskripsi lebih dari 60.';
                return $return;
            }
        }
        if(empty($params['peruntukan'])){
            $return['msg'] = 'GAGAL CREATE VA. Terjadi kesalahan : Parameter tipe tidak ditemukan.';
            return $return;
        }
        else{
            if(strlen($params['peruntukan']) > 40){
                $return['msg'] = 'GAGAL CREATE VA. Terjadi kesalahan : Deskripsi lebih dari 40.';
                return $return;
            }
        }        

        //buat no va, ambil dari yg terakhir
        $ym = date('ym');
        $prefix_va = $this->partner_service_id.$kode_jenis_va.$ym;
        $last_va = $this->CI->snap_aspi_model->getLastVaBTN($prefix_va);
        if($last_va){
            $counter_va = substr($last_va, 11);
            $counter_va = (int)$counter_va+1;
            $counter_va = str_pad($counter_va, 6, 0,STR_PAD_LEFT);
            $num_length = strlen((string)$counter_va);
            if($num_length> 6){
                $return = array(
                    'status'=>FALSE,
                    'msg'=>'Kuota nomer VA sudah penuh dalam bulan ini.',
                    'data'=>array()
                );
                return $return;
            }
            $no_va = $prefix_va.$counter_va;
            
        }
        else{
            $counter_va = str_pad(1, 6, 0,STR_PAD_LEFT);
            $no_va = $prefix_va.$counter_va;
        }
        
        $userid = $params['userid'];

        $nama_tabel = !empty($params['nama_tabel'])?$params['nama_tabel']:'';
        $id_tabel = !empty($params['id_tabel'])?$params['id_tabel']:'';            

        $partner_service_id = $this->partner_service_id;
        $customer_number = $kode_jenis_va.$ym.$counter_va;
        $nama_va = $params['nama_va'];
        $jumlah_tagihan = str_replace(array('.',','),'',$params['jumlah_tagihan']).'.00';
        $tipe = $params['tipe'];
        $deskripsi = !empty($params['deskripsi'])?$params['deskripsi']:'Tidak Ada Keterangan';
        $peruntukan = !empty($params['peruntukan'])?$params['peruntukan']:'Tidak Ada Keterangan';
        $keterangan_account = $tipe.'~'.$deskripsi.'~'.$peruntukan;
        $tgl_open = !empty($params['tgl_open'])?$params['tgl_open']:date('d-m-Y');
        $tgl_close = !empty($params['tgl_close'])?$params['tgl_close']:date('d-m-Y', strtotime("+60 days"));
        $tgl_expired_exp = explode('-', $tgl_close);
        $tgl_expired = $tgl_expired_exp[2].'-'.$tgl_expired_exp[1].'-'.$tgl_expired_exp[0];

        $postfields = json_encode(array(
            'partnerServiceId'=>$partner_service_id,
            'customerNo'=>$customer_number,
            'virtualAccountNo'=>$no_va,
            'virtualAccountName'=>$nama_va,
            'trxId'=>$customer_number,
            'totalAmount'=>array(
                'value'=>$jumlah_tagihan, 
                'currency'=>"IDR"),
            'virtualAccountTrxType'=>$tipe, //F = FULL, P = PARTIAL
            'expiredDate'=>$tgl_expired.'T00:01:00+07:00',
            'additionalInfo'=>array(
                'description'=>$deskripsi,
                'payment'=>$peruntukan,
                'paymentCode'=>'',
                'currentAccountNo'=>''
            )
        ));

        $params_layanan_api = array(
            'end_point_url'=>'/transfer-va/create-va',
            'postfields'=>$postfields
        );
        // echo '<pre>';var_dump($params_layanan_api);echo '<pre>';die();
        $hasil_proses_layanan_api = $this->prosesLayananApiBTN($params_layanan_api);
        // echo '<pre>';var_dump($hasil_proses_layanan_api);echo '</pre>';die();
        if(!empty($hasil_proses_layanan_api['status'])){
            $param_simpan['no_va'] = $no_va;
            $param_simpan['nama_account'] = $nama_va;
            $param_simpan['keterangan_account'] = $keterangan_account;
            $param_simpan['nama_tabel'] = $nama_tabel;
            $param_simpan['id_tabel'] = $id_tabel;
            $param_simpan['jumlah_tagihan'] = $jumlah_tagihan;
            $param_simpan['sisa_tagihan'] = $jumlah_tagihan;
            $param_simpan['kode_jenis_va'] = $kode_jenis_va;
            $param_simpan['tgl_open'] = $tgl_open;
            $param_simpan['tgl_close'] = $tgl_close;
            $param_simpan['userid'] = $userid;
            
            $simpan = $this->CI->snap_aspi_model->simpanVaBTN($param_simpan);
            if($simpan){
                $return = array(
                    'status'=>TRUE,
                    'msg'=>'Berhasil Create VA BTN.',
                    'data'=>array(
                        'no_va' => $no_va,
                        'nama_va' => $nama_va,
                        'jumlah_tagihan' => $jumlah_tagihan,
                        'tipe' => $tipe,
                        'tgl_expired' => $tgl_expired,
                        'deskripsi' => $deskripsi,
                        'peruntukan' => $peruntukan
                    )
                );
            }else{
                $return = array(
                    'status'=>FALSE,
                    'msg'=>'Gagal simpan ke database virtual account. Terjadi kesalahan saat menyimpan data.',
                    'data'=>array()
                );
            }
            return $return;
        }
        else{
            $msg = $hasil_proses_layanan_api['msg'];

            $return = array(
                'status'=>FALSE,
                'msg'=>'Gagal Create VA. Terjadi kesalahan dengan pesan : '.$msg,
                'data'=>array()
            );
            return $return;
        }
    }

    /**
     * parameter yang digunakan
     * $params = array parameter
     *   > (mandatory) no_va
     */

    /**
     * return array(
     *  'status'=>TRUE/FALSE,
     *  'msg'=>'',
     *   data=> 
     *          
     * )
     */
    function inquiryVaBTN($params){
        //cust no and trx id = no_va tanpa partner_service_id
        
        $partner_service_id = $this->partner_service_id;
        $no_va = $params['no_va'];
        $customer_number = substr($no_va,5);

        $return = array(
            'status'=>FALSE,
            'msg'=>'GAGAL MEMPROSES INQUIRY.',
            'data'=>array()
        );

        $get_no_va = $this->CI->snap_aspi_model->getDataVA($no_va);
        // if(TRUE){
        if($get_no_va){
            $postfields = json_encode(array(
                'partnerServiceId'=>$partner_service_id,
                'customerNo'=>$customer_number,
                'virtualAccountNo'=>$no_va,
                'trxId'=>$customer_number
            ));

            $params_layanan_api = array(
                'end_point_url'=>'/transfer-va/inquiry-va',
                'postfields'=>$postfields
            );
            $hasil_proses_layanan_api = $this->prosesLayananApiBTN($params_layanan_api);

            return $hasil_proses_layanan_api;
        }
        else{
            $return['msg'] = 'NO VA tidak ditemukan di sistem simetris.';
            return $return;
        }
    }

    /**
     * Ketentuan Fungsi Update VA
     * jika !isset() maka nilai awal tidak akan diubah
     * jika empty() maka nilai awal akan dihapus dan jadi kosong
     */
    /**
     * parameter yang digunakan
     * $params = array parameter
     *   > (mandatory) no_va
     */

    /**
     * return array(
     *  'status'=>TRUE/FALSE,
     *  'msg'=>'',
     *   data=> 
     *          
     * )
     */
    function updateVaBTN($params){
        $return = array(
            'status'=>FALSE,
            'msg'=>'GAGAL MEMPROSES UPDATE VA.',
            'data'=>array()
        );
        if(empty($params['no_va'])){
            $return['msg'] = 'GAGAL MEMPROSES UPDATE VA. NO VA TIDAK TERBACA.';
            return $return;
        }

        if(empty($params['userid'])){
            $return['msg'] = 'GAGAL MEMPROSES UPDATE VA. SESSION TIDAK TERBACA.';
            return $return;
        }

        $get_no_va = $this->CI->snap_aspi_model->getDataVA($params['no_va']);
        if(empty($get_no_va)){
            $return['msg'] = 'GAGAL MEMPROSES UPDATE VA. NO VA TIDAK TERBACA.';
            return $return;
        }

        //proses mapping get_no_va dg params
        $data_va = $get_no_va[0];

        $exp_ket = explode('~',$data_va['MVA_KETERANGAN_ACCOUNT']);
        $data_va_db['tipe'] = '';
        $data_va_db['deskripsi'] = '';
        $data_va_db['peruntukan'] = '';
        if($exp_ket){
            $data_va_db['tipe'] = $exp_ket[0];
            $data_va_db['deskripsi'] = $exp_ket[1];
            $data_va_db['peruntukan'] = $exp_ket[2];
        }

        $data_va_db['nama_tabel'] = $data_va['MVA_NAMA_TABEL'];
        $data_va_db['id_tabel'] = $data_va['MVA_ID_TABEL'];
        $data_va_db['no_va'] = $data_va['MVA_NO'];
        $data_va_db['nama_va'] = $data_va['MVA_NAMA_ACCOUNT'];
        $data_va_db['jumlah_tagihan'] = $data_va['MVA_TAGIHAN'];
        $data_va_db['tgl_open'] = $data_va['MVA_DATEOPEN_TEXT'];
        $data_va_db['tgl_close'] = $data_va['MVA_DATECLOSED_TEXT'];


        $params['userid'] = isset($params['userid'])?$params['userid']:FALSE;
        $params['nama_account'] = isset($params['nama_account'])?$params['nama_account']:FALSE;
        $params['nama_tabel'] = isset($params['nama_tabel'])?$params['nama_tabel']:FALSE;
        $params['id_tabel'] = isset($params['id_tabel'])?$params['id_tabel']:FALSE;
        $params['no_va'] = isset($params['no_va'])?$params['no_va']:FALSE;
        $params['nama_va'] = isset($params['nama_va'])?$params['nama_va']:FALSE;
        $params['jumlah_tagihan'] = isset($params['jumlah_tagihan'])?$params['jumlah_tagihan']:FALSE;
        $params['tipe'] = isset($params['tipe'])?$params['tipe']:FALSE;
        $params['deskripsi'] = isset($params['deskripsi'])?$params['deskripsi']:FALSE;
        $params['peruntukan'] = isset($params['peruntukan'])?$params['peruntukan']:FALSE;
        $params['tgl_open'] = isset($params['tgl_open'])?$params['tgl_open']:FALSE;
        $params['tgl_close'] = isset($params['tgl_close'])?$params['tgl_close']:FALSE;

        $data_update = array();
        foreach ($params as $key => $value) {
            if($value !== FALSE){
                if($key == 'jumlah_tagihan'){
                    $value = str_replace(array('.',','),'',$value).'.00';
                }
                $data_update[$key] = $value; 
            }else{
                $data_update[$key] = $data_va_db[$key];
            }
        }

        $tgl_expired_exp = explode('-', $data_update['tgl_close']);
        $tgl_expired = $tgl_expired_exp[2].'-'.$tgl_expired_exp[1].'-'.$tgl_expired_exp[0];

        $postfields = json_encode(array(
            'partnerServiceId'=>$partner_service_id,
            'customerNo'=>$customer_number,
            'virtualAccountNo'=>$no_va,
            'virtualAccountName'=>$nama_va,
            'trxId'=>$customer_number,
            'totalAmount'=>array(
                'value'=>$jumlah_tagihan, 
                'currency'=>"IDR"),
            'virtualAccountTrxType'=>$tipe, //F = FULL, P = PARTIAL
            'expiredDate'=>$tgl_expired.'T00:01:00+07:00',
            'additionalInfo'=>array(
                'description'=>$deskripsi,
                'payment'=>$peruntukan,
                'paymentCode'=>'',
                'currentAccountNo'=>''
            )
        ));

        $params_layanan_api = array(
            'end_point_url'=>'/transfer-va/update-va',
            'postfields'=>$postfields
        );
        // echo '<pre>';var_dump($params_layanan_api);echo '<pre>';die();
        $hasil_proses_layanan_api = $this->prosesLayananApiBTN($params_layanan_api);

        if(!empty($hasil_proses_layanan_api['status'])){
            $keterangan_account = $data_update['tipe'].'~'.$data_update['deskripsi'].'~'.$data_update['peruntukan'];

            $param_simpan['no_va'] = $no_va;
            $param_simpan['nama_account'] = $nama_va;
            $param_simpan['keterangan_account'] = $keterangan_account;
            $param_simpan['nama_tabel'] = $nama_tabel;
            $param_simpan['id_tabel'] = $id_tabel;
            $param_simpan['jumlah_tagihan'] = $jumlah_tagihan;
            $param_simpan['sisa_tagihan'] = $jumlah_tagihan;
            $param_simpan['kode_jenis_va'] = $kode_jenis_va;
            $param_simpan['tgl_open'] = $tgl_open;
            $param_simpan['tgl_close'] = $tgl_close;
            $param_simpan['userid'] = $userid;
            
            $simpan = $this->CI->snap_aspi_model->simpanVaBTN($param_simpan);
            if($simpan){
                $return = array(
                    'status'=>TRUE,
                    'msg'=>'Berhasil Create VA BTN.',
                    'data'=>array(
                        'no_va' => $no_va,
                        'nama_va' => $nama_va,
                        'jumlah_tagihan' => $jumlah_tagihan,
                        'tipe' => $tipe,
                        'tgl_expired' => $tgl_expired,
                        'deskripsi' => $deskripsi,
                        'peruntukan' => $peruntukan
                    )
                );
            }else{
                $return = array(
                    'status'=>FALSE,
                    'msg'=>'Gagal simpan ke database virtual account. Terjadi kesalahan saat menyimpan data.',
                    'data'=>array()
                );
            }
            return $return;
        }
        else{
            $msg = $hasil_proses_layanan_api['msg'];

            $return = array(
                'status'=>FALSE,
                'msg'=>'Gagal Update VA. Terjadi kesalahan dengan pesan : '.$msg,
                'data'=>array()
            );
            return $return;
        }

    }
    

    function getPrivateKeyBTN(){
        $private_key = <<<EOD
-----BEGIN RSA PRIVATE KEY-----
MIIEoQIBAAKCAQBo55/qzgmtMBpajU4p60PrmZs9VL7yXFDr4Z2JElvcDBK7d/wM
E9uCj5mRo7WAUVhByEGJ7ZQ5PY7qLgpDkGGlaBhVmGTGOvHvffjhUjmbkK1sJzck
LHhL3bDkPuJyGJJwSetg9kO0pJLL9aolWkf2pX+CC8JHOBu6sHD+BTYOn1XubBon
hees2BuL9V4lE+WFuBLdjBZe8dbiaYtZUMR3OlSnANEF+YjxvsHdnY7khHXuJ8GJ
VG9apVB7YyxBfeTt4gbR9h/+mAiD3smUq51mBIiSnF3YHiQzWjMKDGkmKaxHtFrZ
RBp9I04tKX7pEn/+QxjaDbA4wDqujqG4lpJDAgMBAAECggEAHmymzZOJ7OeZjQ+U
TsYDwc2f3063vlSVx4N8i+d+Krh5qlMnD12m+RuqnzmKhzeQUCvDDjyQE3XOAA7w
PR4fo7gn7pMvDurDhgDT8I1HVd3E3iwVavFWxjH6fofaZtrHhbd6g3mIs1hTlsGd
4g1n95mR/GZqpvsX17IaYyGhxuWBTUQkx5BkBxY++sqniI+MXxvUJiNK8glNjiKt
tLc/9z991gPmY3tXGoF58fiX5gdpFyE4IM2SfyGs3KELi+ICMK0lbhD2exKpEXCL
J0OtnXGGBXPPzSAXJZVZGQ342wPF19wV4a8IIGCtZzzllwHcx+xH7pcnDyYLykfO
K5/d6QKBgQC6gasIdsLJqvNT7wcmz1Tfms8Pz90UIWpbYr4/gYWdJzrTWxB+3aFy
QcHe+WQRpM5bk7fPbD9jyV1RWtzx6NZ6aOurmQ68aJc9WP68kBfJmSM3k0Rf1556
9RJhZUpFOvoMPySJsqezmVoWm6ZW+u9dKyGhGVbjPg2m9dz3kR0jxQKBgQCP/jJo
ZH/+nmxoq+YyqI0ATkec3eCPHmZQgCoQ5gRi7ouzKhvfkvPjDOoJmDab0/UYNFf0
WV9LUacV+rgIazFjgaT9h+7bVfv/MiBo7lfFnblqcK9tfzNNoihteKW49rhjcU8a
b++S5mpAhrhHaG1Z/tlwYxr1dlNXLNcaBQVWZwKBgBLm5WCcOK2bp8GP7hee16k5
1VZy6KMLp+3PGhzxkYsV2L5m8ksJRz1/MJjaiavIGinp1K0u+VWxqMWAAfh6cpJB
Y/EmN/ocV4eeJ2MQ73g9Dvao9DsKbUNk5xH75AUULxdipt9Vve1T02+LItaZ4/x7
TJM5MDcjqNqM/HISwPNJAoGAFd40B5iju6aRrj/VAQKKD27T/2XO8c1bGoSsXs6g
AepaewY9H3Iw6d2POY/NU1MYWOmyJeDg0Q6Agp0GD/k/ke4hgYOAaf0f/Ty+oVD5
MYDnpNuiOM3lm7exzhZRjMqjbC7MJaa0SqoFnvEW0XlxigZjPWc/s+GZfJbJwCDd
E6cCgYAxY03LFhFk8JuIP77mHIMdol+AwR/BFXR/oKoDkWdTMH3qdlJPLnwMPP9g
GXnKytNllgyOh5fE+FemMC97nPAU1J2j/QvGXl5UkJMZtNUTtntpkhbDU64Eu9/g
ydhj0t3YdUmbPNbVvuohQGIeaW0XRRw+lz5bdekFNZuiwMWM3Q==
-----END RSA PRIVATE KEY-----
EOD;

return $private_key;
    }
}
?>