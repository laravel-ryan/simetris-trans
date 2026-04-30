<?php
 
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

	class Informasi_masa_berlaku_spk_spkk extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper(array('sdm_helper'));
        $model = array('menu_model', 'sdm/laporan_info_masa_berlaku_spk_spkk_model', 'sdm/trans_penugasan_pegawai_model', 'sdm/laporan_ringkas_kehadiran_model', 'sdm/trans_status_shift_absensi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
	    $params = $this->input->post();
	    $data = array();

        $this->render('sdm/view_informasi_masa_berlaku_spk_spkk', $data, $this->menu, FALSE);
    }

    function loadDataMasaAktifSpk() {
	    $response = array(
		'status' => FALSE,
		'data' => array(),
		'numRows' => 0,
		'msg' => 'Parameter yang dikirim tidak valid.'
	    );
	    
		$params = $this->input->post();
		$data = $this->laporan_info_masa_berlaku_spk_spkk_model->dbGetDataMasaAktifSpk($params);
	    if($data->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['data'] = $data->result_array();
			$response['numRows'] = $data->num_rows();
			$response['msg'] = '';
	    } else {
			$response['msg'] = 'Tidak ditemukan data untuk ditampilkan.';
	    }
	    echo json_encode($response);
    }

	public function load_header(){
        $header = array(
            'NO.',
            'NIP',
            'NAMA',
            'PROFESI',
            'SATKER',
            'KSM',
            'TGL. AWAL',
            'TGL. AKHIR',
            'STATUS DATA',
			'STATUS',
			'SISA MASA AKTIF (HARI)',
			'NO. REKOMENDASI',
			'TGL. REKOMENDASI',
            );
        return $header;
    }

	public function downloadExcel(){
		$inputs = $this->input->post();
		$data ='';
		$nmaLaporan='';

        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );

		$data = $this->laporan_info_masa_berlaku_spk_spkk_model->dbGetDataMasaAktifSpk($inputs);

        if($data->num_rows() > 0){
            $result = $data->result();
            foreach ($result as $key => $row) {
                $response['data'][] = array(
                    ($key+1),
					' '.$row->nip.' ',
                    $row->nama,
                    $row->spesialis,
                    $row->namaSatker,
                    $row->smf,
                    $row->tglAwal,
                    $row->tglAkhir,
                    $row->statusAktifData,
                    $row->statusAktif,
                    $row->sisaMasaAktif,
                    $row->noRekomendasi,
                    $row->tglRekomendasi,
                );
            }
        }
        else {
            $response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
        }

        $addition_tittle = $inputs['pilihanIjinSSK'];
        if($inputs['periodeFilter'] == 'beluminput'){
        	$addition_tittle = 'BELUM_INPUT_DATA';
        }

        $response['header'] = $this->load_header();
		$response['header0'] =  array('');
        $response['header1'] =  array('','Tanggal Download: '.Date("d-m-Y h:m:s"));
		$response['header2'] =  array('','Petugas: '.$this->session->userdata('fullname'));

        array_unshift($response['data'], $response['header']);
		array_push($response['data'], $response['header0']);
		array_push($response['data'], $response['header1']);
		array_push($response['data'], $response['header2']);

        $fileName = "Laporan_info_masa_berlaku_SPK_SPKK_".$addition_tittle;
        $this->load->library('xlsx');

        $objWriter = new XLSXWriter();
        $objWriter->writeSheet($response['data'], "Sheet1", array());
        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
        header('Content-Disposition: attachment;filename="' . $fileName . '.xlsx"');
        header('Cache-Control: max-age=0'); //no cache
        echo $objWriter->writeToString();
        return TRUE;

    }

	public function getKfkByParams() {
		$post = $this->input->post();
		$response = array(
			'data' => array()
		);

		if(isset($post['jenisKfk'])) {
			$data = $this->laporan_info_masa_berlaku_spk_spkk_model->dbGetMstKfk($post);

			if($data->num_rows() > 0) {
				$response['data'] = $data->result_array();
			}
		}

		echo json_encode($response);
	}

}

/*
 * End of file informasi_masa_berlaku_spk_spkk.php
 * Location: /application/modules/sdm/controllers
 */