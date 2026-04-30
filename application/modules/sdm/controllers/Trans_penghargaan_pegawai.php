<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_penghargaan_pegawai extends MY_Controller {

	public function __construct() {
		parent::__construct();
        $this->load->helper(array('sdm_helper'));
		$model = array('menu_model', 'sdm/trans_penghargaan_pegawai_model');
		$this->load->model($model);
		$this->menu['top_menu'] = TRUE;
		$this->user = $this->session->userdata('userid') ;
	}

	public function index() {
		$data['username'] = $this->session->userdata('username');
		$this->menu['active'] = 3;
		$this->render('sdm/view_trans_penghargaan_pegawai', $data, $this->menu, FALSE);
	}
	public function loadDataPenghargaanPegawai()
	{
		$return = $this->DTloadDataPenghargaanPegawai();
		echo json_encode($return);
	}
	public function simpanPenghargaanPegawai()
	{
		$MST_PEGAWAI_MPG_KODE = $this->input->post('pegawai');
		$REF_JNS_PENG_RJPENG_KODE = $this->input->post('penghargaan');
		$TPENGP_NO_SK = $this->input->post('noSkPenghargaan');
		$RJPENG_KETERANGAN = $this->input->post('keterangan');
		$TPENGP_TGL_SK = $this->input->post('tglSK');
		$TPENGP_USERINSERT = $this->user;
		$TPENGP_ID = $this->input->post('idPeng');

		$post = array(
			'MST_PEGAWAI_MPG_KODE' => $MST_PEGAWAI_MPG_KODE,
			'REF_JNS_PENG_RJPENG_KODE' => $REF_JNS_PENG_RJPENG_KODE,
			'TPENGP_NO_SK' => $TPENGP_NO_SK,
			'RJPENG_KETERANGAN' => $RJPENG_KETERANGAN,
			'TPENGP_TGL_SK' => $TPENGP_TGL_SK,
			'TPENGP_USERINSERT' => $TPENGP_USERINSERT,
			'TPENGP_ID' => $TPENGP_ID,
		);

		$simpan = $this->trans_penghargaan_pegawai_model->simpanPenghargaanPegawai($post);

		if($simpan['status']){
			$data = $this->DTloadDataPenghargaanPegawai();
			$return = array(
				'status'=>true,
				'msg'=>'Berhasil menyimpan.',
				'data'=>$data['data'],
			);
		}
		else{
			$return = array(
				'status'=>false,
				'msg'=> $simpan['msg'],
				'data'=>array(),
			);
		}

		echo json_encode($return);
	}
	public function DTloadDataPenghargaanPegawai()
	{
		$return = array(
            'data' => array(),
            'msg' => 'Data tidak ditemukan.'
        );

		$penghargaan = $this->trans_penghargaan_pegawai_model->getTransPenghargaan();
		foreach ($penghargaan as $key => $value) {
				$return['data'][] = array(
								'idTransPeng'=>$value['TPENGP_ID'],
								'pegawai'=>$value['MPG_GELAR_DEPAN'].' '.$value['MPG_NAMA'].' '.$value['MPG_GELAR_BELAKANG'],
								'pegawai_kode'=>$value['MST_PEGAWAI_MPG_KODE'],
								'nip'=>$value['MPG_NIP'],
								'penghargaan'=>$value['RJPENG_NAMA'],
								'penghargaan_kode'=>$value['REF_JNS_PENG_RJPENG_KODE'],
								'kategori_penghargaan'=>$value['RKPENG_NAMA'],
								'noSkPenghargaan'=>$value['TPENGP_NO_SK'],
								'tglSkPenghargaan'=>$value['TPENGP_TGL_SK'],
								'keterangan' => $value['RJPENG_KETERANGAN']
							);
		}
		if(!empty($return['data'])){
			$return['msg'] = 'Data berhasil ditemukan.';
		}
		return $return;
	}
    public function listPegawai()
    {
    	$q = $this->input->post('q');
    	$dataListPegawai = $this->trans_penghargaan_pegawai_model->listPegawai($q);
    	echo json_encode($dataListPegawai);
    }
}