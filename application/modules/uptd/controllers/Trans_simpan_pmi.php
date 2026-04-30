<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class trans_simpan_pmi extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('all_registrasi', 'pelayanan_irj', 'uptd'));
        $model = array('uptd/trans_reg_donor_model', 'uptd/trans_aftap_model', 'uptd/trans_simpan_pmi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->kode_mapping = array(
            'title_menu' => 'UPTD - PENERIMAAN DARAH DROPPING'
        );
    }

    public function index()
    {
        $data['username'] = $this->session->userdata('username');
        $data['loginAsSuperAdmin'] = $this->session->userdata('isadmin') ? '1' : '0';
        $data['kodeMapping'] = $this->kode_mapping;
        $this->render('uptd/view_trans_simpan_pmi', $data, $this->menu);
    }

    public function simpan()
    {
    	//pr($_POST);
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Data yang dikirim tidak valid!',
            'TPDLRS_ID' => '',
            'no_penerimaan' => '',
        );

        $post = $this->input->post();
        if(!empty($post['formUtama']['idPenerima'])){
            $pegawai = $this->trans_simpan_pmi_model->getPegawai($post['formUtama']['idPenerima'])->row();
            $post['formUtama']['pegawaiPenerimaNama'] = $pegawai->pegawainama;
        }
        // $post = array_merge(array('frmData' => $post['frmSimpanOlahDarah']), array('dataUtama' => $post['frmUtama']));
        //if(!isset($post['deletedDftKtgDrhIds'])){$post['deletedDftKtgDrhIds']=array();}
        //$post = array_merge(array('frmData' => array('field' =>$post['dataKtgDrh'])), array('dataUtama' => $post['formUtama']));
        //$data = $this->trans_simpan_pmi_model->dbInsertData($post);

        $data = $this->trans_simpan_pmi_model->dbInsertDataPenerimanDarah( $post );

        if ($data) {
            $response['status'] = $data['status'];
            $response['msg'] = $data['message'];
            $response['TPDLRS_ID'] = $data['id_transaksi'];
            $response['aksi'] = $data['aksi'];
            $response['no_penerimaan'] = $data['no_penerimaan'];
        } else {
            $response['msg'] = 'Terjadi Kesalahan Saat Proses Simpan. Data Belum Disimpan.';
        }

        echo json_encode($response);
    }

    function loadData()
    {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => ""
        );

            $data = $this->trans_simpan_pmi_model->dbGetData();
            if (!empty($data)) {
                $response['status'] = TRUE;
                $response['data'] = $data->result_array();
                foreach ($response['data'] as $key => $value) {
                    if ($response['data'][$key]['TGLED'] == null) {
                        $response['data'][$key]['TGLED'] = '';
                    } else {
                        $response['data'][$key]['TGLED'] = $value['TGLED'];
                    }
                    $response['data'][$key]['JENISKANTONGDARAH'] = dropdownJenisKantongDarah('id="JENISKANTONGDARAHKODE" name="field[][JENISKANTONGDARAH]" style="width: 100px;"', $value['JENISKANTONGDARAHKODE'], '', true);
                    $response['data'][$key]['GOLONGANDARAH'] = dropdownGolonganDarah('id="GOLONGANDARAHKODE" name="field[][GOLONGANDARAHKODE]" style="width: 50px;"', $value['GOLONGANDARAHKODE'], '', true);
                    $response['data'][$key]['JENISDARAH'] = showDropdownJenisDarah('id="JENISDARAHKODE" name="field[][JENISDARAHKODE]" style="width: 100px;"', $value['JENISDARAHKODE'], '', true);
                    $response['data'][$key]['TANGGAL'] = '<input type="date" class="input-medium" name="field[][TGLTERIMADARAH]" data-format="dd-MM-yyyy" style="width: 100px;" value="03-30-2018">';
                }
            } else {
                $response['status'] = FALSE;
                $response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
            }
        echo json_encode($response);
    }

    function cariSimpanan()
    {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => ""
        );

        $post = $this->input->post();
            $data = $this->trans_simpan_pmi_model->dbGetSimpanan($post);
            if (!empty($data)) {
                $response['status'] = TRUE;
                $response['data'] = $data->result_array();
                foreach ($response['data'] as $key => $value) {
                    if ($response['data'][$key]['TGLED'] == null) {
                        $response['data'][$key]['TGLED'] = '';
                    } else {
                        $response['data'][$key]['TGLED'] = $value['TGLED'];
                    }
                    $response['data'][$key]['JENISKANTONGDARAH'] = dropdownJenisKantongDarah('id="JENISKANTONGDARAHKODE" name="field[][JENISKANTONGDARAH]" style="width: 100px;"', $value['JENISKANTONGDARAHKODE'], '', true);
                    $response['data'][$key]['GOLONGANDARAH'] = dropdownGolonganDarah('id="GOLONGANDARAHKODE" name="field[][GOLONGANDARAHKODE]" style="width: 50px;"', $value['GOLONGANDARAHKODE'], '', true);
                    $response['data'][$key]['JENISDARAH'] = showDropdownJenisDarah('id="JENISDARAHKODE" name="field[][JENISDARAHKODE]" style="width: 100px;"', $value['JENISDARAHKODE'], '', true);
                    $response['data'][$key]['TANGGAL'] = '<input type="date" class="input-medium" name="field[][TGLTERIMADARAH]" data-format="dd-MM-yyyy" style="width: 100px;" value="03-30-2018">';
                }
            } else {
                $response['status'] = FALSE;
                $response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
            }
        echo json_encode($response);
    }

    function tambahKantongDarah()
    {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => "Parameter yang dikirim tidak valid!"
        );

        $post = $this->input->post();

        if (empty($post)) {
            $response['status'] = TRUE;
            $response['data'] = array(
                'BARCODEKANTONGDARAH' => '',
                'KODEFISIK' => '',
                'GOLONGANDARAHKODE' => '',
                'GOLONGANDARAHNAMA' => '',
                'RHESUS' => '',
                'JENISDARAHKODE' => '',
                'JENISDARAHNAMA' => '',
                'TGLTERIMADARAH' => '',
                'JENISKANTONGDARAHKODE' => '',
                'JENISKANTONGDARAHNAMA' => '',
                'NOKANTONGDARAH' => '',
                'RUANGSIMPANDARAHKODE' => '',
                'ISLUARRS' => '',
                'NORAKSIMPANDARAH' => '',
                'VOLUMELABUDARAH' => '',
                'STATUSDITERIMAKODE' => '',
                'STATUSLABUDARAH' => '',
                'ALASANDITOLAK' => '',
                'ALASANDITOLAKLABU' => '',
                'KETERANGANDITOLAKLABU' => '',
                'ISBATALPENERIMAAN' => '',
                'TGLED' => ' ',
                'TGLPERIKSA' => ' ',
                'TGLAFTAP' => ' ',
                'JENISKANTONGDARAH' => dropdownJenisKantongDarah('id="JENISKANTONGDARAH" name="field[][JENISKANTONGDARAH]" style="width: 100px;"', '', '', true),
                'GOLONGANDARAH' => dropdownGolonganDarah('id="GOLONGANDARAHKODE" name="field[][GOLONGANDARAHKODE]" style="width: 50px;"', '', '', true),
                'RHESUS' => radioRhesus('name="field[][RHESUS]" style="width: 30px;"', '', true),
                'JENISDARAH' => showDropdownJenisDarah('id="JENISDARAHKODE" name="field[][JENISDARAHKODE]" style="width: 100px;"', '', '', true),
            );
            $response['msg'] = '';

        } else {
            $response['msg'] = "Input Data Terlalu Banyak";
        }
        echo json_encode($response);
    }

    public function loadDataByBarcode()
    {
        $data = '';
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => "Parameter yang dikirim tidak valid!",
        );
        $post = $this->input->post();

        if (!empty($post['barcode'])) {
            $p = $this->trans_simpan_pmi_model->dbGetDataLabuDarah($post['barcode']);
            if (!empty($p)) {
                $response['status'] = TRUE;
                $response['data'] = $p->row_array();
                $response['msg'] = '';
            } else {
                $response['status'] = TRUE;
                $response['msg'] = "Data pendonor tidak ditemukan. Apakah akan meregistrasikan data baru?";
            }
        }
        echo json_encode($response);
    }

    function cetakLabelKecil_old() {
        $response = array(
            'status' => FALSE,
            'msg' => 'No. labu darah tidak ditemukan.'
        );

        $arrBarcodeKantongDarah = $this->input->post('arrBarcodeKantongDarah');
        $ip = $_SERVER['REMOTE_ADDR'];
        $kodeCetak = 'CETAK_ULANG_BARCODE_KOMPONEN';

        $printer = $this->get_kode_printer_by_kode_cetak_dok($ip, $kodeCetak, true);

        if ($printer) {
            $dataPrint = '';
            foreach ($arrBarcodeKantongDarah as $row) {

                $data = $this->trans_simpan_pmi_model->dbGetDataKantongDarah($row);
                if ($data->num_rows() > 0) {
                    // $dataPrint .= $this->labelKecilLabuDarah($data->row_array());
                    $dataPrint .= $this->labelBesarOlahDarahTsc($data->row_array());
                }
            }
            if (strlen($dataPrint) > 0) {
                    $ret = $this->send_to_network_printer($printer['ip_printer'], $printer['nama_printer'], $dataPrint);
                    if ($ret) {
                        $response['status'] = TRUE;
                        $response['msg'] = "Label labu darah berhasil dicetak";
                    } else {
                        $response['msg'] = "Terjadi kesalahan saat mengirim perintah cetak ke printer.";
                    }
                } else {
                    $response['msg'] = "Tidak ada data ditemukan untuk dicetak.";
            }
        } else {
            //$response['msg'] = "Komputer yang digunakan (IP: $ip) belum terdaftar untuk melakukan cetak label.";
        }

        echo json_encode($response);
    }

    public function cetakLabelKecil()
    {
    	if( $this->input->post('arrBarcodeKantongDarah') )
    	{	
    		$ip = $_SERVER['REMOTE_ADDR'];
       		$kodeCetak = 'CETAK_BARCODE_DROPPING_DARAH';

    		$printer = $this->get_kode_printer_by_kode_cetak_dok($ip, $kodeCetak, true);
    		if( !$printer )
    		{
    			$response['status'] = 0;
    			$response['msg'] = "Komputer yang digunakan (IP: $ip) belum terdaftar untuk melakukan cetak label.";
    		}
    		else
    		{
    			$params['kode_barcode'] = $this->input->post('arrBarcodeKantongDarah');
	    		$getDataKantong = $this->trans_simpan_pmi_model->getDataKantongDarah( $params );

	    		$cetakbarcode = "";
	    		if( $getDataKantong->num_rows() > 0 ){
	    			foreach($getDataKantong->result() as $data)
	    			{
	    				$dataCetak = array(
						'noKantongDarah' => $data->nomor_kantong,
						'barcodeKantongDarah' => $data->nomor_barcode,
						'golonganDarahRhesusNama' => $data->rhesus,
						'jenisDarahNama' => $data->nama_jenis_darah,
						'tanggalJamTerima' => $data->tanggal_terima,
						'tanggalJamAftap' => $data->tanggal_aftap,
						'tanggalJamOlahDarah' => $data->tanggal_olah_darah,
						'tanggalKadaluarsa' => $data->tanggal_kadaluarsa,
						'volumeLabuDarahManual' => !empty($data->volume_darah_lain) ? $data->volume_darah_lain . ' ml' : $data->nama_volume_darah,
	    				);

	    				$cetakbarcode .= $this->labelBesarOlahDarahTsc( $dataCetak );
	    			}


	    			if( $cetakbarcode )
	    			{
	    				$ret = $this->send_to_network_printer($printer['ip_printer'], $printer['nama_printer'], $cetakbarcode);
	                    if ($ret) {
	                        $response['status'] = 1;
	                        $response['msg'] = "Label labu darah berhasil dicetak";
	                    } else {
	                    	$response['status'] = 0;
	                        $response['msg'] = "Terjadi kesalahan saat mengirim perintah cetak ke printer.";
	                    }
	    			}
	    			else
	    			{
	    				$response['status'] = 0;
	    				$response['msg'] = "Tidak ada data ditemukan untuk dicetak.";
	    			}
	    		}
	    		else
	    		{
	    			$response['status'] = 0;
    				$response['msg'] = "No. labu darah tidak ditemukan.";
	    		}
    		}
    	}
    	else
    	{
    		$response['status'] = 0;
    		$response['msg'] = "Invalid post data";
    	}
    	echo json_encode($response);
    	exit;
    }

    function labelKecilLabuDarah($params = array(), $qty = 1) {
        $content = '';

        $noKantongDarah = $params['KODEFISIK'];
        $barcodeKantongDarah = $params['BARCODEKANTONGDARAH'];
        $golonganDarahNama = $params['GOLONGANDARAHNAMA'];
        $rhesus = $params['RHESUSKODE'];
        $jenisDarahExplode= explode(' ', $params['JENISDARAHNAMA'], 2);
        $jenisDarahInisial = $jenisDarahExplode[0];
        $jenisDarahNama =$jenisDarahExplode[1];
        $tglPeriksa = $params['TGLPERIKSA'];

        if ($rhesus == '1') {
            $rhesusSimbol = '(+)';
        } else {
            $rhesusSimbol = '(-)';
        }

        $content .= 'SIZE 52 mm,25 mm' . "\n"; //ukuran kertas
        $content .= 'DIRECTION 1' . "\n";

        $content .= 'CLS' . "\n";
        $content .= 'TEXT 20,30,"0",0,10,10,"' . 'NO. KANTONG: ' . $noKantongDarah . ' | '.$jenisDarahInisial.'"' . "\n";
        $content .= 'BARCODE 20,58,"128",70,1,0,2,2,"' . $barcodeKantongDarah . '"' . "\n";
        $content .= 'TEXT 220,58,"0",0,8,8,"Gol, Rh. D:"' . "\n";
        $content .= 'TEXT 220,85,"0",0,20,20,"' . $golonganDarahNama .''.$rhesusSimbol. '"' . "\n";
        $content .= 'TEXT 20,165,"0",0,8,8,"' . 'TGL. PERIKSA : ' . $tglPeriksa . '"' . "\n";
        // $content .= 'TEXT 20,173,"0",0,7,7,"'. $jenisDarahNama . '"' . "\n";
        $content .= 'PRINT 1,' . $qty . "\n";

        return $content;
    }

    function labelBesarOlahDarahTsc($params = array(), $qty = 1) {
        $content = '';

        $noKantongDarah = $params['noKantongDarah'];
        $barcodeKantongDarah = $params['barcodeKantongDarah'];
        $golonganDarahNama = $params['golonganDarahRhesusNama'];
        $jenisDarahNama = $params['jenisDarahNama'];
        $tglJamTerima = $params['tanggalJamTerima'];
        $tglJamAftap = $params['tanggalJamAftap'];
        $tglJamOlah = $params['tanggalJamOlahDarah'];
        $tglKadaluarsa = $params['tanggalKadaluarsa'];
        $volumeLabuDarah = $params['volumeLabuDarahManual'];
        $namaPetugasAftap = isset($params['namaPetugasAftap']) ? $params['namaPetugasAftap'] : '';

        $content .= 'SIZE 75 mm,55 mm' . "\n"; //ukuran kertas
        $content .= 'DIRECTION 1' . "\n";
        $content .= 'CLS' . "\n";

        $content .= 'TEXT 20,30,"0",0,8,8,"' . 'No. Kantong:"' . "\n";
        $content .= 'TEXT 140,30,"0",0,12,12,"' . $noKantongDarah . '"' . "\n";
        $content .= 'BARCODE 20,60,"128",90,1,0,3,3,"' . $barcodeKantongDarah . '"' . "\n";
        $content .= 'TEXT 320,100,"0",0,8,8,"' . 'Gol, Rh. D: ' . '"' . "\n";
        $content .= 'TEXT 430,80,"0",0,20,20,"' . $golonganDarahNama . '"' . "\n";
        $content .= 'TEXT 320,150,"0",0,8,8,"' . 'Volume: ' . $volumeLabuDarah . '"' . "\n";
        $content .= 'TEXT 20,185,"0",0,8,8,"' . 'Tanggal Aftap"' . "\n";
        $content .= 'TEXT 170,185,"0",0,8,8,"' . ': ' . $tglJamAftap . '"' . "\n";
        $content .= 'TEXT 20,210,"0",0,8,8,"' . 'Tanggal Olah"' . "\n";
        $content .= 'TEXT 170,210,"0",0,8,8,"' . ': ' . $tglJamOlah . '"' . "\n";
        $content .= 'TEXT 20,235,"0",0,8,8,"' . 'Tanggal Exp."' . "\n";
        $content .= 'TEXT 170,235,"0",0,8,8,"' . ': ' . $tglKadaluarsa . '"' . "\n";
        $content .= 'TEXT 20,270,"0",0,8,8,"' . 'Jenis Darah"' . "\n";
        $content .= 'TEXT 170,270,"0",0,8,8,"' . ':"' . "\n";
        $content .= 'TEXT 185,270,"0",0,12,12,"' . $jenisDarahNama . '"' . "\n";
        $content .= 'TEXT 20,320,"0",0,8,8,"Darah non-reaktif terhadap:"' . "\n";

        $refSkrining = $this->trans_simpan_pmi_model->dbGetRefSkrining();

        if ($refSkrining->num_rows() > 0) {

            $yPosInitJenisDarah = 325;
            $no = 1;
            foreach ($refSkrining->result() as $row) {
                // ganjil
                if ($no % 2 != 0) {
                    $yPosInitJenisDarah += 20;
                    $xPositionJenisDarah = 20;
                } else {
                    $xPositionJenisDarah = 170;
                }
                $jenisDarahNama = $row->jenisDarahNama;
                $content .= 'TEXT ' . $xPositionJenisDarah . ',' . $yPosInitJenisDarah . ',"0",0,8,8,"' . $no . '. ' . $jenisDarahNama . '"' . "\n";

                $no++;
            }
        }

        $yPosInitJenisDarah += 40;

        //$content .= 'TEXT 20,' . $yPosInitJenisDarah . ',"0",0,8,8,"Petugas Aftap"' . "\n";
        $content .= 'TEXT 20,' . $yPosInitJenisDarah . ',"0",0,8,8,""' . "\n";
        //$content .= 'TEXT 170,' . $yPosInitJenisDarah . ',"0",0,8,8,"' . ':"' . "\n";
        //$content .= 'TEXT 175,' . $yPosInitJenisDarah . ',"0",0,8,8," ' . $namaPetugasAftap . '"' . "\n";
        $content .= 'TEXT 175,' . $yPosInitJenisDarah . ',"0",0,8,8," "' . "\n";

        $content .= 'PRINT 1,' . $qty . "\n";

        return $content;
    }

    /*
     * function By.RWB
     */
    function loadDataTerimaDarah()
    {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => ""
        );

        $post = $this->input->post();
        $idTransaksi = "";
        $data = $this->trans_simpan_pmi_model->dbGetDataTerimaDarah($post);
        // pr($data->result());
        if ($data->num_rows() > 0) {
            $resp = array();
            $isSelesai = 0;
            foreach ($data->result() as $row) {
                $row->rhesusnama = $row->rhesus == 1 ? '+' : '-';
                $resp[] = array(
                    'IDLABUDARAH' => !empty($row->idLAbuDarah) ? ($row->idLAbuDarah) : '',
                    'IDPENERIMAANDARAHLUARRS' => !empty($row->IdPenerimaanDarahLuarRs) ? ($row->IdPenerimaanDarahLuarRs) : '',
                    'BARCODEKANTONGDARAH' => !empty($row->barcodeKantongDarah) ? ($row->barcodeKantongDarah) : '',
                    'KODEFISIK' => !empty($row->kodeFisik) ? ($row->kodeFisik) : '',
                    'GOLONGANDARAHNAMA' => !empty($row->golonganDarahNama) ? ($row->golonganDarahNama) : '',
                    'GOLONGANDARAHKODE' => !empty($row->golonganDarahKode) ? ($row->golonganDarahKode) : '',
                    'RHESUS' => !empty($row->rhesus) ? ($row->rhesus) : '',
                    'RHESUSNAMA' => $row->rhesusnama,
                    'GOLONGANDARAHRHESUS' => $row->golonganDarahNama." (".$row->rhesusnama.")",
                    'JENISDARAHNAMA' => !empty($row->jenisDarahNama) ? ($row->jenisDarahNama) : '',
                    'JENISDARAHKODE' => isset($row->jenisDarahKode) ? ($row->jenisDarahKode) : '',
                    'JENISKANTONGDARAHNAMA' => !empty($row->jenisKantongDarahNama) ? ($row->jenisKantongDarahNama) : '',
                    'JENISKANTONGDARAHKODE' => !empty($row->jenisKantongDarahKode) ? ($row->jenisKantongDarahKode) : '',
                    'NOKANTONGDARAH' => !empty($row->noKantongDarah) ? ($row->noKantongDarah) : '',
                    'NOPENERIMAAN' => !empty($row->noPenerimaan) ? ($row->noPenerimaan) : '',
                    'TGLPENERIMAAN' => !empty($row->tglPenerimaan) ? ($row->tglPenerimaan) : '',
                    'TGLPERIKSA' => !empty($row->tglPeriksa) ? ($row->tglPeriksa) : '',
                    'JAMPERIKSA' => !empty($row->jamPeriksa) ? ($row->jamPeriksa) : '',
                    'TGLAFTAP' => !empty($row->tglAftap) ? ($row->tglAftap) : '',
                    'JAMAFTAP' => !empty($row->jamAftap) ? ($row->jamAftap) : '',
                    'TGLED' => !empty($row->tglEd) ? ($row->tglEd) : '',
                    'JENISWAKTU' => !empty($row->jenisWaktu) ? ($row->jenisWaktu) : '',
                    'MASAED' => !empty($row->masaED) ? ($row->masaED) : '',
                    'ISBATALPENERIMAAN' => !empty($row->isBatalPenerimaan) ? ($row->isBatalPenerimaan) : '',
                    'NOPERMINTAAN' => !empty($row->noPermintaan) ? ($row->noPermintaan) : '',
                    'TGLPERMINTAAN' => !empty($row->tglPermintaan) ? ($row->tglPermintaan) : '',
                    'TGLJAMPERMINTAAN' => !empty($row->tglJamPermintaan) ? ($row->tglJamPermintaan) : '',
                    'TGLJAMPENERIMAAN' => !empty($row->tglJamPenerimaan) ? ($row->tglJamPenerimaan) : '',
                    'NAMAINSTANSI' => !empty($row->namaInstansi) ? ($row->namaInstansi) : '',
                    'NORM' => !empty($row->noRm) ? ($row->noRm) : '',
                    'NAMAPENYERAH' => !empty($row->namaPenyerah) ? ($row->namaPenyerah) : '',
                    'NAMAPENERIMA' => !empty($row->NamaPegawaiPenerima) ? ($row->NamaPegawaiPenerima) : '',
                    'PEGAWAIPENERIMAKODE' => !empty($row->PegawaiPenerimaKode) ? ($row->PegawaiPenerimaKode) : '',
                    'NAMAPEGAWAIPENERIMA' => !empty($row->NamaPegawaiPenerima) ? ($row->NamaPegawaiPenerima) : '',
                    'ISSELESAI' => !empty($row->isSelesai) ? ($row->isSelesai) : '',
                    'TRANSMEDCHECKUPID' => !empty($row->transMedCheckupId) ? ($row->transMedCheckupId) : '',
                    'VOLUME' => !empty($row->volume) ? ($row->volume) : '',
                    'KODEMERKKANTONG' => !empty($row->kodeMerkKantong) ? ($row->kodeMerkKantong) : '',
                    'KODEDETAILKANTONG' => !empty($row->kodeDetailKantong) ? ($row->kodeDetailKantong) : '',

                    'BARCODE' => !empty($row->barcodeKantongDarah) ? ($row->barcodeKantongDarah) : '',
                    'JENISKANTONGDARAHOPT' => (!empty($row->jenisKantongDarahNama) && !empty($row->jenisKantongDarahKode)) ? 
                        $row->jenisKantongDarahNama." - ".$row->jenisKantongDarahKode : '',
                    'JENISDARAHKODEOPT' => (!empty($row->jenisDarahNama) && isset($row->jenisDarahKode)) ? 
                        $row->jenisDarahNama." - ".$row->jenisDarahKode : '',
                    'GOLONGANDARAHKODEOPT' => (!empty($row->golonganDarahNama)) ? 
                        $row->golonganDarahNama." (".$row->rhesusnama.")" : '',
                    'RHESUSOPT' => $row->rhesus == 1 ? 'Positif - 1' : 'Negatif - 0',
                    'JENISKANTONGDARAH' => !empty($row->jenisKantongDarahKode) ? ($row->jenisKantongDarahKode) : '',
                    'is_cetak' => false,
                    'this_id' => !empty($row->idLAbuDarah) ? ($row->idLAbuDarah) : '',
                );
                $isSelesai = !empty($row->isSelesai) ? ($row->isSelesai) : 0;
            }
            $response['data'] = $resp;
            $response['status'] = TRUE;
            $response['msg'] = '';
            $response['is_selesai'] = $isSelesai;
            $response['idTransaksi'] = $resp[0]['IDPENERIMAANDARAHLUARRS'];
        } else {
            $response['status'] = FALSE;
            $response['msg'] = 'Tidak ditemukan data kunjungan yang cocok dengan kriteria pencarian.';
        }
        echo json_encode($response);
    }

    public function simpanSelesai()
    {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Data yang dikirim tidak valid!',
        );

        $post = $this->input->post();
        if(empty($post['TPDLRS_ID'])){
            echo json_encode($response);
            return;
        }

        $data = array('TPDLRS_IS_SELESAI' => 1);
        $update = $this->db->where('tpdlrs_id',$post['TPDLRS_ID'])->update('TRANS_PENERIMAAN_DARAH_LUAR_RS', $data);

        if ($update) {
            $response['status'] = TRUE;
            $response['msg'] = 'Data Berhasil Disimpan.';
        } else {
            $response['msg'] = 'Terjadi Kesalahan Saat Proses Simpan. Data Belum Disimpan.';
        }

        echo json_encode($response);
    }

    public function batal()
    {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Data yang dikirim tidak valid!',
        );

        $post = $this->input->post();
        if(!empty($post['TPDLRS_ID'])){
            $batal = $this->trans_simpan_pmi_model->dbBatalTransPenerimaanDarahLuarRs($_POST['TPDLRS_ID'],$_POST['alasanBatalTransPmi'],$_POST['ketBatalTransPmi']);
            $response = $batal;
        }

        echo json_encode($response);
    }

    public function get_list_pegawai(){
        if (!empty($_POST['status'])) {
            $key = !empty($_POST['q']) ? strtolower($_POST['q']) : '';
            $data = $this->trans_simpan_pmi_model->getListPegawai($_POST['status'],$key);
            echo json_encode($data);
        }
    }

    public function delete_labu()
    {
    	if( $this->input->post('barcode') )
    	{
    		$barcode = $this->input->post('barcode');
    		$response = $this->trans_simpan_pmi_model->deleteLabu( $barcode );
    		echo json_encode( $response );
    		exit;
    	}
    }
}