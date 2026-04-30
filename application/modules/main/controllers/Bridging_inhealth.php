<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bridging_inhealth extends MY_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->library('rest');
        $ENV = ENVIRONMENT;
        if(strtoupper($ENV) == 'DEVELOPMENT' || strtoupper($ENV) == 'TESTING'){
            $this->INHEALTH_API = INHEALTH_API_DEMO;
            $this->INHEALTH_TOKEN = INHEALTH_TOKEN_DEMO;
        }
        else{
            $this->INHEALTH_API = INHEALTH_API;    
            $this->INHEALTH_TOKEN = INHEALTH_TOKEN;
        }
        $this->load->model(array('main/main_model','registrasi/reg_rawat_jalan_model','keuangan/monitoring_sep_model','keuangan/feedback_klaim_jaminan_inacbg_model'));
		Requests::register_autoloader();
	}
	public function generateHeader($content_type='application/json',$method=''){
		$time = time();

        $data = $this->_custId.'&'.$time;
        $secretKey = $this->_custKey;

        $signature = hash_hmac('sha256', $data, $this->_custKey, true);
        $encodedSignature = base64_encode($signature);

        $header = '';

        if (!empty($signature)) {
        	if (!empty($method) && $method == 'delete') {
                $header = array(
                        //'X-HTTP-Method-Override: DELETE',
                        'Accept: application/json',
                        'X-cons-id: ' . $this->_custId,
                        'X-Timestamp: ' . $time,
                        'X-Signature: ' . $encodedSignature,
                        'Content-Type: ' .  $content_type . '',
                    );
            }else{
                $header = array(
    	                'Accept' => 'application/json',
    	                'X-cons-id' => $this->_custId,
    	                'X-Timestamp' => $time,
    	                'X-Signature' => $encodedSignature,
    	                'Content-Type' => $content_type,
                    );
            }
        }

        return $header;
	}
    public function preview_sep_via_bridging_CetakSJP($noreg)
    {
        $data['peserta'] = $this->main_model->getDataSEPInhealth($noreg);
        if($data['peserta']->TCBYR_NOSJP != ''){
            $nosjp = $data['peserta']->TCBYR_NOSJP;
            $post = array("token"=> $this->INHEALTH_TOKEN,
                    "kodeprovider"=> INHEALTH_KODEPROVIDER,
                    "nosjp"=> $nosjp,
                    "tkp"=> "3",
                    "tipefile"=> "pdf"
                    );
            $post = json_encode($post);
            $url = $this->INHEALTH_API.'api/CetakSJP';
            $header = array(
                'Content-Type' => 'application/json',
            );

            $request = $this->curlPost($url, $header, $post);
            $response = json_decode($request);            
            // $request = Requests::post($url, $header, $post);
            // $response = json_decode($request->body);
            if($response->ERRORCODE == '00'){
                $pdf_content = $response->BYTEDATA;
                echo '<object width="100%" height="100%" data="data:application/pdf;base64,'.$pdf_content.'" type="application/pdf" class="internal"><embed src="data:application/pdf;base64,'.$pdf_content.'" type="application/pdf"  /></object>';
            }
            else{
                echo 'Terjadi kesalahan dengan pesan error : '.$response->ERRORDESC;
            }
        }
        else{
            echo 'No SJP tidak ditemukan.';
        }
    }
    public function preview_sep_via_bridging_CetakSJP_direct_print()
    {
        $return = array('status'=>false,
                        'msg'=>'Gagal cetak SEP.');
        $noreg = $this->input->post('noreg');
        $data['peserta'] = $this->main_model->getDataSEPInhealth($noreg);
        if($data['peserta']->TCBYR_NOSJP != ''){
            $nosjp = $data['peserta']->TCBYR_NOSJP;
            $post = array("token"=> $this->INHEALTH_TOKEN,
                    "kodeprovider"=> INHEALTH_KODEPROVIDER,
                    "nosjp"=> $nosjp,
                    "tkp"=> "3",
                    "tipefile"=> "pdf"
                    );
            $post = json_encode($post);
            $url = $this->INHEALTH_API.'api/CetakSJP';
            $header = array(
                'Content-Type' => 'application/json',
            );
            
            $request = $this->curlPost($url, $header, $post);
	    $response = json_decode($request);  
            // $request = Requests::post($url, $header, $post);
            // $response = json_decode($request->body);
            if($response->ERRORCODE == '00'){
                $pdf_content = $response->BYTEDATA;
                 try {
                    $kodeUnix = generateKodeUnix(5);
                    $filename = 'inhealth-' . $kodeUnix . '.pdf';
                    $filePath = 'tmp/cetak/' . $filename;

                    //Decode pdf content
                    $pdf_decoded = base64_decode ($pdf_content, true);
                    if (strpos($bin, '%PDF') !== 0) {
                       $return = array('status'=>false,
                        'msg'=>'Terjadi kesalahan dengan pesan error : PDF tidak valid.');
                    }
                    file_put_contents($filePath, $pdf_decoded);
                    $ipServer = $_SERVER['SERVER_ADDR'];
                    //$urlprint = 'http://10.1.1.212:8080/PrintDocument/printpdf?namafile=' . $filename . '&namaprinter=' . $printername; 
                    //$urlprint = 'http://10.100.254.66:8080/PrintDocument/printpdf?namafile=' . $filename . '&namaprinter=' .'insti_cantik'.'&ipserver='.$ipServer;
                    $urlprint = 'http://10.100.254.66:8080/PrintDocument/printpdf?namafile=' . $filename . '&namaprinter=' .'hp%20laserjet%20200%20color%20m251%20pcl%206'.'&ipserver='.$ipServer;
                    //var_dump($urlprint); die();
                    $header = array(
                        'Accept: application/json',
                        'Content-Type: application/json'
                    );
                    $x='asd';
                    if(file_exists($filePath)){
                        $request = Requests::get($urlprint, $header, array('timeout' => 60));
                        $x = 'zxc';
                    }
                    var_dump($x);
                    var_dump($request);
                    var_dump($filePath);
                    var_dump($return);
                    die();
                    // $myfile = fopen($filePath, "w") or die("Unable to open file!");
                    // @fwrite($myfile, $pdf_decoded); 
                    // fclose($myfile);
                    $ip = $_SERVER['REMOTE_ADDR'];
                    $ip = '10.1.1.68';
                    $ret = '';
                    $printer = $this->getKodePrinterByKodeCetakDok($ip, '8', true);
                    if ($printer == '0') {
                        $return = array('status'=>false,
                        'msg'=>'Proses cetak gagal. Printer Tidak ditemukan.');
                    } else {
                        $ipServer = $_SERVER['SERVER_ADDR'];
                        $printername = $printer['nama_printer']; //'CAnon';
                        //$urlprint = 'http://10.1.1.212:8080/PrintDocument/printpdf?namafile=' . $filename . '&namaprinter=' . $printername;
                        $urlprint = 'http://10.100.254.66:8080/PrintDocument/printpdf?namafile=' . $filename . '&namaprinter=' .'insti_cantik'.'&ipserver='.$ipServer;
                        //var_dump($urlprint); die();
                        $header = array(
                            'Accept: application/json',
                            'Content-Type: application/json'
                        );
                        $request = Requests::get($urlprint, $header, array('timeout' => 60));
                        //var_dump($request); die();
                        if (!empty($request->status_code)) {
                            if ($request->status_code == '200') {
                                if (!empty($request->body)) {
                                    $res = json_decode($request->body);
                                    if (!empty($res->status)) {
                                        $return['status']= true;
                                        $return['msg'] = 'Proses cetak berhasil';
                                        $status = 1;
                                    } else {
                                        $return['msg'] = !empty($res->message) ? $res->message : 'Gagal proses print';
                                    }
                                } else {
                                    $return['msg'] = 'Tidak ada response dari service printer';
                                }
                            } else {
                                $return['msg'] = 'Gagal cetak hasil, silahkan ulangi';
                            }
                        } else {
                            $return['msg'] = 'Gagal proses cetak hasil, silahkan ulangi';
                        }
                    }
                } catch (Exception $e) {
                    $return = array('status'=>false,
                        'msg'=>'Terjadi kesalahan dengan pesan error : '.$e->getMessage());
                }
            }
            else{
                $return = array('status'=>false,
                        'msg'=>'Terjadi kesalahan dengan pesan error : '.$response->ERRORDESC);
            }
        }
        else{
            $return = array('status'=>false,
                        'msg'=>'No SJP tidak ditemukan.');
        }
        echo json_encode($return);
    }
    public function preview_sep($noreg=''){
        $data['peserta'] = $this->main_model->getDataSEPInhealth($noreg);
        $data['username'] = $this->session->userdata('username');
        //echo "<pre>"; print_r($data); die();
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

            // $kode_instalasi_inhealth = $this->main_model->mapInstalasiInhealth($data['peserta']->MST_UNIT_INSTALASI_MINS_KODE, $data['peserta']->MST_PEGAWAI_MPG_KODE);

            // $post = array("token"=> INHEALTH_TOKEN,
            //         "kodeprovider"=> INHEALTH_KODEPROVIDER,
            //         "nokainhealth"=> $data['peserta']->TCBYR_NOPST,
            //         "tanggalsjp"=> date('Y-m-d'),
            //         "poli"=> $kode_instalasi_inhealth,
            //         "tkp"=> "3");
            // //$post = json_encode($post);
            // $url = $this->INHEALTH_API.'/api/CekSJP';
            // $header = array(
            //     'Content-Type' => 'application/json',
            // );
            
            // $request = Requests::post($url, $header, $post);
            // $response = json_decode($request->body);
            // echo "<pre>"; print_r($data['peserta']->MST_UNIT_INSTALASI_MINS_KODE); die();
            $data['plan'] = '';
            $data['badan_usaha'] = ''; 
            if($data['peserta']->TCBYR_NOSJP != ''){
                $nosjp = $data['peserta']->TCBYR_NOSJP;
                $post = array("token"=> $this->INHEALTH_TOKEN,
                        "kodeprovider"=> INHEALTH_KODEPROVIDER,
                        "nosjp"=> $nosjp
                        );
                $post = json_encode($post);
                $url = $this->INHEALTH_API.'api/InfoSJP';
                $header = array(
                    'Content-Type' => 'application/json',
                );
                
                $request = $this->curlPost($url, $header, $post);
                $response = json_decode($request);  
                // $request = Requests::post($url, $header, $post);
                // $response = json_decode($request->body);
                if($response->ERRORCODE == '00'){
                    $data['plan'] = $response->PLANDESC;
                    $data['badan_usaha'] = $response->NMBU;
                }
            }

            $crBayar = !empty($data['peserta']->REF_CR_BYR_RCB_KODE) ? $data['peserta']->REF_CR_BYR_RCB_KODE : '';
            $gol = !empty($data['peserta']->REF_GOL_PESERTA_RGP_KODE) ? $data['peserta']->REF_GOL_PESERTA_RGP_KODE : '';
            $dataKelas = $this->reg_rawat_jalan_model->getKelasRawat($jp, $crBayar, $gol);
            if (!empty($dataKelas)) {
                $kelasRawat = explode('#', $dataKelas);
                $data['peserta']->kelasRawat = !empty($kelasRawat[1]) ? $kelasRawat[1] : '--';
            }
            
        }
        //echo "<pre>"; print_r($data); die();
        $this->load->view('main/view_preview_sep_inhealth',$data);
    }
    public function getSjpInhealth_backup()
    {
        $tglpelayanan = $this->input->post('tgl_registrasi');
        $nomr = $this->input->post('nomr');
        $nokainhealth = $this->input->post('nokainhealth');
        $select = 'TCBYR_NOSJP';
        $where = "TRUNC(TCBYR_TGL_AWAL) = TO_DATE('".$tglpelayanan."', 'DD-MM-YYYY') AND TCBYR_NOMR = '".$nomr."' AND TCBYR_NOPST = '".$nokainhealth."'";
        $table = 'TRANS_CARA_BAYAR';
        $data['sjp'] = $this->main_model->getWhere($select, $where, $table);
        
        echo json_encode($data['sjp']);
    }
    public function getSjpInhealth()
    {
        $where['tglpelayanan'] = $this->input->post('tgl_registrasi');
        $where['nomr'] = $this->input->post('nomr');
        $where['nokainhealth'] = $this->input->post('nokainhealth');

        $data['sjp'] = $this->main_model->getInfoSJP($where);
        echo json_encode($data['sjp']);
    }
    public function infoSJPInhealth()
    {
            $ret = array(
            "ERRORCODE"=> "simrs01",
            "ERRORDESC"=> "Proses Gagal",
            "NOSJP"=> "",
            "TGLSJP"=> "",
            "NOMORRUJUKAN"=> "",
            "TGLRUJUKAN"=> "",
            "KDPPKASALRUJUKAN"=> "",
            "NMPPKASALRUJUKAN"=> "",
            "KDPOLI"=> "",
            "NMPOLI"=> "",
            "KDDIAG"=> "",
            "NMDIAG"=> "",
            "NOKAPESERTA"=> "",
            "NAMAPESERTA"=> "",
            "PLAN"=> "",
            "PLANDESC"=> "",
            "KELAS"=> "",
            "KELASDESC"=> "",
            "NOMEDICALRECORD"=> "",
            "JENISKELAMIN"=> "",
            "TGLLAHIR"=> "",
            "KDBU"=> "",
            "NMBU"=> "",
            "IDAKOMODASI"=> "",
            "TIPESJP"=> "",
            "TIPECOB"=> "",
            "BYTAGSJP"=> 0,
            "BYVERSJP"=> 0,
            "NOFPK"=> "0",
            "TKP"=> "RJ",
            "LISTINFORUANGRAWAT"=> array(),
            "LISTINFOTINDAKAN"=> array());
        
        $nosjp = $this->input->post('nosjp');
        $post = array("token"=> $this->INHEALTH_TOKEN,
                "kodeprovider"=> INHEALTH_KODEPROVIDER,
                "nosjp"=> $nosjp
                );
        $post = json_encode($post);
        $url = $this->INHEALTH_API.'api/InfoSJP';
        $header = array(
            'Content-Type' => 'application/json',
        );
        
        $request = $this->curlPost($url, $header, $post);
        $response = json_decode($request);  
        // $request = Requests::post($url, $header, $post);
        // $response = json_decode($request->body);
        if(isset($response->ERRORCODE)){
            $ret = $response;
        }
        echo json_encode($response);
    }
    public function curlPost($url, $header, $post)
    {
        $header = array('Content-Type:application/json');
            $ch = curl_init( $url );
            # Setup request to send json via POST.
            curl_setopt( $ch, CURLOPT_POSTFIELDS, $post );
            curl_setopt( $ch, CURLOPT_HTTPHEADER, $header);
            # Return response instead of printing.
            curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
            # Send request.
            $result = curl_exec($ch);
            curl_close($ch);
            return $result;
    }
	public function getEligibilitasPeserta()
	{               
        $ret = array("ERRORCODE"=>"simrs01","ERRORDESC"=>"Proses Gagal","NOKAPST"=>"","NMPST"=>"","TGLLAHIR"=>"","KODEPRODUK"=>"","NAMAPRODUK"=>"","KODEKELASRAWAT"=>"","NAMAKELASRAWAT"=>"","KODEBADANUSAHA"=>"","NAMABADANUSAHA"=>"","KODEPROVIDER"=>"","NAMAPROVIDER"=>"","NOKAPSTBPJS"=>"","NMPSTBPJS"=>"","KODEPROVIDERBPJS"=>"","NAMAPROVIDERBPJS"=>"","FLAGPSTBPJS"=>"","PRODUKCOB"=>"","PRIORITAS"=>"");  
        $nokainhealth = $this->input->post('nomor');
        $tanggalpelayananpost = $this->input->post('tanggalpelayanan');
        $tglPelayananExp = explode(' ', $tanggalpelayananpost);
        $tanggalpelayanan = $this->ubah_format_tanggal($tglPelayananExp[0],'d-m-Y','Y-m-d');
        $mins_kode = $this->input->post('poli');
        $mpg_kode = $this->input->post('mpg_kode');
        $poli = $this->main_model->mapInstalasiInhealth($mins_kode ,$mpg_kode);

        if($poli == null){
            $ret['ERRORCODE']= 'simrs02';
            $ret['ERRORDESC']= 'Kode Poli Tidak Ditemukan';
            echo json_encode($ret);
        }
        else{
            $token = $this->INHEALTH_TOKEN;
            $post = array('token'=> $token,
                    'kodeprovider'=> INHEALTH_KODEPROVIDER,
                    'nokainhealth'=> $nokainhealth,
                    'tglpelayanan'=> $tanggalpelayanan,
                    'jenispelayanan'=> '3',
                    'poli' => $poli);
            $post = json_encode($post);
            $url = $this->INHEALTH_API.'api/EligibilitasPeserta';
            $header = array(
                'Content-Type' => 'application/json',
            );
            $request = $this->curlPost($url, $header, $post);
            //$request = Requests::post($url, $header, $post);
            if($request){
                //$response = json_decode($request->body, 1);
                $response = json_decode($request, 1);
                $response['sjpiscreated'] = false;
                $msgsjpiscreated = $response['ERRORDESC'];
                $response['kodepolisimetris'] = $mins_kode;
                $response['kodedoktersimetris'] = $mpg_kode;
                if($response['ERRORCODE'] == '15'){
                        $post = array("token"=> $token,
                                "kodeprovider"=> INHEALTH_KODEPROVIDER,
                                "nokainhealth"=> $nokainhealth,
                                "tanggalsjp"=> $tanggalpelayanan,
                                "poli" => $poli,
                                "tkp" => "3");

                        $post = json_encode($post);
                        $url = $this->INHEALTH_API.'api/CekSJP';
                        $header = array(
                            'Content-Type' => 'application/json',
                        );
                        $request = $this->curlPost($url, $header, $post);
                        //$request = Requests::post($url, $header, $post);
                        if($request){
                            //$response = json_decode($request->body, 1);
                            $response = json_decode($request, 1);
                            $response['msgsjpiscreated'] = $msgsjpiscreated.' Peserta tetap dapat didaftarkan menggunakan nomer SJP yang sudah tercreate pada poli '.$response['NMPOLI'].'.';
                            $response['sjpiscreated'] = true;
                        }
                }
                
                $ret = $response;
            }
            else{
                $ret['ERRORCODE'] = $request;
            }
            
             
            echo json_encode($ret); 
        }
                    
	}
    public function simpanSjpInhealth($paramPost = array())
    {
        if(false){ /*sekarang pengecekan ini dinonaktifkan karena inhealth dev/dummy sudah ada*/
        // if(ENVIRONMENT == 'production'){
            $data['ERRORCODE'] = '00';
            $unik = date('YmdHis');
            $provider = 'tes';
            $randomNumber = rand(0,9);
            $randomgNumber2 = rand(0,9);
            $data['NOSJP'] = $provider.$unik.$randomNumber.$randomgNumber2; /*FAKE SEP, DIBUAT KARENA SIMPAN SJP INHEALTH DEV SUDAH TIDAK TERSEDIA*/
            //$data['NOSJP'] = '1202R0011118X666666';
            echo json_encode($data);
        }
        else{
            if(!empty($paramPost)){
                $post = $paramPost;
            }
            else{
                $post = $this->input->post();    
            }
            $post['nomormedicalreport'] = str_replace('.', '', $post['nomormedicalreport']);
            $post ['token'] = $this->INHEALTH_TOKEN;
            $post ['kodeprovider'] = INHEALTH_KODEPROVIDER;
            $post ['jenispelayanan'] = '3';
            $post ['username'] = '';
            $post ['informasitambahan'] = '';
            $post ['kodediagnosatambahan'] = '';
            $post ['kecelakaankerja'] = '0';
            $post ['kelasrawat'] = '';
            $post ['kodejenpelruangrawat'] = '';
            if($this->input->post('tanggalpelayanan')){
                 $tanggalpelayananpost = $this->input->post('tanggalpelayanan');
                 $tglPelayananExp = explode(' ', $tanggalpelayananpost);
                 $tanggalpelayanan = $this->ubah_format_tanggal($tglPelayananExp[0],'d-m-Y','Y-m-d');
            }
            else{
                $tanggalpelayanan = '';
            }
            if($this->input->post('tanggalasalrujukan')){
                $tanggalasalrujukanpost = $this->input->post('tanggalasalrujukan');
                $tanggalasalrujukanExp = explode(' ', $tanggalasalrujukanpost);
                $tanggalasalrujukan = $this->ubah_format_tanggal($tanggalasalrujukanExp[0],'d-m-Y','Y-m-d');
            }
            else{
                    /*ketika tanggalasalrujukan null, berarti peserta datang tanpa rujukan, dan diisi sama dg tanggalpelayanan*/
                    $tanggalasalrujukan = $tanggalpelayanan;
            }
            $post['tanggalpelayanan'] = $tanggalpelayanan;
            $post['tanggalasalrujukan'] = $tanggalasalrujukan;

            $post = json_encode($post);

            $url = $this->INHEALTH_API.'api/simpanSjp';
            $header = array(
                            'Content-Type' => 'application/json',
                    );

            $request = $this->curlPost($url, $header, $post);
            //$response = json_decode($request);  

            //$request = Requests::post($url, $header, $post);

            echo $request;
        }
    }
    public function getInhealthPoliKode()
    {
            $mins_kode = $this->input->post('poli');
            $mpg_kode = $this->input->post('mpg_kode');
            $poli = $this->main_model->mapInstalasiInhealth($mins_kode ,$mpg_kode);
            $data['poli'] = $poli;
            echo json_encode($data);
    }
    public function ubah_format_tanggal($tanggal, $format_asli, $format_hasil)
    {
        $date = DateTime::createFromFormat($format_asli, $tanggal);
        $result = $date->format($format_hasil);
        return $result;
    }
}