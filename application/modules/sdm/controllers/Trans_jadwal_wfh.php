
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Trans_jadwal_wfh extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model(array('sdm/trans_jadwal_wfh_model'));
		$this->_userid = $this->session->userdata('userid');
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Trans Jadwal WFH';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

	public function index() {		
		$this->menu['active'] = 1;
		$data['menu'] = $this->menu;
		// $getPegawai =  $this->getDataPegawai(TRUE);
		// $data['pegawai'] = $getPegawai['dataPegawai'];
		$this->render('sdm/view_trans_jadwal_wfh', $data, $this->menu, FALSE);
	}

	public function getDataPegawai($fromLocal = FALSE, $kodeUnit, $kodePegawai) {
		$response = array(
			'dataPegawai'=>array(),
			'msg'=>''
		);

		// if($kodeUnit == '') {
		// 	$kodeUnit = $this->trans_jadwal_wfh_model->getUnitByUserId($this->_userid);
		// }

		// if($kodeUnit){
			$response['dataPegawai'] = $this->trans_jadwal_wfh_model->getPegawaiByMstUnitKodePegawai($kodeUnit, $kodePegawai)->result_array();
			if(!$response['dataPegawai']){
				$response['msg'] = 'Data pegawai sesuai unit pada akun login anda tidak ditemukan.';
			}
		// } else{
		// 	$response['msg'] = 'Unit anda tidak ditemukan. Mohon muat ulang halaman.';
		// }
		if($fromLocal){
			return $response;
		}
		else{
			json_encode($response);
		}
	}

	public function listPegawai() {
		$post = $this->input->post();
		$kodeUnit = $post['satuanKerja'];
		$kodePegawai = $post['hiddenKodePegawai'];
		$getPegawai =  $this->getDataPegawai(TRUE, $kodeUnit, $kodePegawai);
		$response['msg'] = '';
        $response['data'] = $getPegawai['dataPegawai'];
        echo json_encode($response);
	}

	public function listPegawaiFilter() {
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Parameter yang dikirim tidak valid'
        );
        $params = $this->input->post();

		if (!empty($params['filter']) AND (!empty($params['filterKodePegawai']) OR !empty($params['filterNip']) OR !empty($params['filterNama']) OR !empty($params['filterHandkey']))) {
			$data = $this->trans_jadwal_wfh_model->getPegawaiByfilter($params);
            $response['data'] = $data->result_array();
            if ($data->num_rows() > 0) {
                $response['msg'] = '';
            } else {
                $response['msg'] = 'Tidak ditemukan data';
            }
            $response['status'] = TRUE;
		}

        // if (!empty($post[''])) {
        //     $input = array(
        //         'tipeNakes' => $post['tipeNakes'],
        //         'count' => '0'
        //     );
        //     $data = $this->monitoring_berkas_verif_model->loadDataSipSik($input);
        //     $response['data'] = $data->result_array();
        //     if ($data->num_rows() > 0) {
        //         $response['msg'] = '';
        //     } else {
        //         $response['msg'] = 'Tidak ditemukan data';
        //     }
        // }
        // $response['data'][0]['kodePegawai']='kode';
        // $response['data'][0]['nip']='nip';
        // $response['data'][0]['namaPegawai']='nama';
        // $response['data'][0]['kodeUnit']='kodeunit';
        // $response['data'][0]['namaUnit']='namaunit';
        echo json_encode($response);
	}

	public function tabelDataPegawai($getPegawai = array()) {
		// echo "<pre>"; var_dump($_POST); die();
		if(!$getPegawai){
			$getPegawai =  $this->getDataPegawai(TRUE);
		}
		$data['pegawai'] = $getPegawai['dataPegawai'];
		$tabel = '';
		foreach ($data['pegawai'] as $key => $value) {
			$tabel .='<tr>
				<td  class="col-xs-3"><input type="checkbox" name="headerChk" id="headerChk" data-id="'.$value['KODE_PEGAWAI'].'"></td>
				<td  class="col-xs-3">'.$value['NIP'].'</td>
				<td  class="col-xs-6">'.$value['NAMA'].'</td>
			</tr>';
		}
		$isDataPegawaiEmpty = FALSE;
		if($tabel == ''){
			$isDataPegawaiEmpty = TRUE;
			$tabel ='<tr>
				<td  class="col-xs-12" colspan="3"><p class="text-center">Tidak ditemukan pegawai yang sesuai dengan unit pada login anda.</p></td>
			</tr>';
		}
		$response = array('tabel'=>$tabel,
							'msg'=>$getPegawai['msg'],
							'isDataPegawaiEmpty'=>$isDataPegawaiEmpty);
		echo json_encode($response);
	}

	public function simpanListWFH() {
		$listPegawai = $this->input->post('listPegawai');
		$tglAwal = $this->input->post('tglAwal');
		$tglAkhir = $this->input->post('tglAkhir');
		$keterangan = $this->input->post('keterangan');
		
		$errorMsg = '';
		if(!$listPegawai){
			$errorMsg = 'Lengkapi/Perbaiki : belum ada pegawai dipilih';
		}
		if($tglAwal == ''){
			if($errorMsg == ''){
				$errorMsg = 'Lengkapi/Perbaiki : tgl awal belum terisi';
			}
			else{
				$errorMsg .= ', tgl awal belum terisi';
			}
		}
		if($tglAkhir == ''){
			if($errorMsg == ''){
				$errorMsg = 'Lengkapi/Perbaiki : tgl akhir belum terisi';
			}
			else{
				$errorMsg .= ', tgl akhir belum terisi';
			}
		}
		if($keterangan == ''){
			if($errorMsg == ''){
				$errorMsg = 'Lengkapi/Perbaiki : keterangan belum terisi';
			}
			else{
				$errorMsg .= ', keterangan belum terisi';
			}
		}
		$listGagal = array();
		if($errorMsg != ''){
			$response = array(
				'status'=>FALSE,
				'msg'=>$errorMsg,
				'listGagal'=>$listGagal,
			);
		}
		else{
			$pernahBenar = FALSE;
			foreach ($listPegawai as $key => $kodePegawai) {
				$dataPegawai = $this->trans_jadwal_wfh_model->getPegawaiByMstUnitKodePegawai('', $kodePegawai)->row_array();
				if($dataPegawai){
					// if($dataPegawai['ALLOW_WFH'] == '1'){
						$jadwalWFHByMpgKodeDanTgl = $this->trans_jadwal_wfh_model->getJadwalWfhByMpgKodeDanTgl($kodePegawai, $tglAwal, $tglAkhir);
						if($jadwalWFHByMpgKodeDanTgl){
							$listGagal[] = array(
								'KODE_PEGAWAI' => $dataPegawai['KODE_PEGAWAI'],
								'NIP' => $dataPegawai['NIP'],
								'NAMA' => $dataPegawai['NAMA'],
								'ALLOW_WFH' => $dataPegawai['ALLOW_WFH'],
								'UNIT' => $dataPegawai['UNIT'],
								'KETERANGAN' => 'memiliki jadwal wfh beririsan.',
							);
						}
						else{
							$simpan = $this->trans_jadwal_wfh_model->simpan($kodePegawai, $tglAwal, $tglAkhir, $keterangan);
							$updateWfh = $this->trans_jadwal_wfh_model->updateAllowWfh($kodePegawai);
							if(!$simpan){
								$listGagal[] = array(
									'KODE_PEGAWAI' => $dataPegawai['KODE_PEGAWAI'],
									'NIP' => $dataPegawai['NIP'],
									'NAMA' => $dataPegawai['NAMA'],
									'ALLOW_WFH' => $dataPegawai['ALLOW_WFH'],
									'UNIT' => $dataPegawai['UNIT'],
									'KETERANGAN' => 'gagal saat input ke database.',
								);
							}
							else{
								$pernahBenar = TRUE;
							}
						}
					// }
					// else{
					// 	$listGagal[] = array(
					// 		'KODE_PEGAWAI' => $dataPegawai['KODE_PEGAWAI'],
					// 		'NIP' => $dataPegawai['NIP'],
					// 		'NAMA' => $dataPegawai['NAMA'],
					// 		'ALLOW_WFH' => $dataPegawai['ALLOW_WFH'],
					// 		'KETERANGAN' => 'pegawai tidak diijinkan wfh berdasarkan sistem.',
					// 	);
					// }
				}
			}
			if($listGagal){
				if($pernahBenar){
					$response = array(
						'status'=>TRUE,
						'msg'=>'Sebagian Data Gagal Diinput. Mohon periksa kembali yang gagal diinput. List gagal beserta keterangan gagal ada pada tabel didalam panel tambah data.',
						'listGagal'=>$listGagal,
					);
				}
				else{
					$response = array(
						'status'=>TRUE,
						'msg'=>'Mohon periksa kembali yang gagal diinput. List gagal beserta keterangan gagal ada pada tabel didalam panel tambah data.',
						'listGagal'=>$listGagal,
					);
				}
			}
			else{
				if($pernahBenar){
					$response = array(
						'status'=>TRUE,
						'msg'=>'Berhasil menginput semua data.',
						'listGagal'=>$listGagal,
					);
				}
				else{
					$response = array(
						'status'=>FALSE,
						'msg'=>'Terjadi error. Gagal input semua data.',
						'listGagal'=>$listGagal,
					);
				}
			}
		}
		echo json_encode($response);
	}

	public function simpanEditListWFH() {
		$idEdit = $this->input->post('idEdit');
		$kodePegawai = $this->input->post('kodePegawai');
		$tglAwal = $this->input->post('tglAwal');
		$tglAkhir = $this->input->post('tglAkhir');
		$keterangan = $this->input->post('keterangan');
		
		$errorMsg = '';
		if($idEdit == ''){
			if($errorMsg == ''){
				$errorMsg = 'Lengkapi/Perbaiki : tgl awal belum terisi';
			}
			else{
				$errorMsg .= ', tgl awal belum terisi';
			}
		}
		if($kodePegawai == ''){
			if($errorMsg == ''){
				$errorMsg = 'Lengkapi/Perbaiki : kode pegawai tidak ditemukan mohon muat ulang halaman';
			}
			else{
				$errorMsg .= ', kode pegawai tidak ditemukan mohon muat ulang halaman';
			}
		}
		if($tglAwal == ''){
			if($errorMsg == ''){
				$errorMsg = 'Lengkapi/Perbaiki : tgl awal belum terisi';
			}
			else{
				$errorMsg .= ', tgl awal belum terisi';
			}
		}
		if($tglAkhir == ''){
			if($errorMsg == ''){
				$errorMsg = 'Lengkapi/Perbaiki : tgl akhir belum terisi';
			}
			else{
				$errorMsg .= ', tgl akhir belum terisi';
			}
		}
		if($keterangan == ''){
			if($errorMsg == ''){
				$errorMsg = 'Lengkapi/Perbaiki : keterangan belum terisi';
			}
			else{
				$errorMsg .= ', keterangan belum terisi';
			}
		}
		if($errorMsg != ''){
			$response = array(
				'status'=>FALSE,
				'msg'=>$errorMsg,
			);
		}
		else{
			$dataSimpan = $this->input->post();
			$jadwalWFHByMpgKodeDanTglEdit = $this->trans_jadwal_wfh_model->getJadwalWfhByMpgKodeDanTglEdit($kodePegawai, $idEdit, $tglAwal, $tglAkhir);
			if ($jadwalWFHByMpgKodeDanTglEdit) {
				$response = array(
					'status'=>FALSE,
					'msg'=>'Pegawai tersebut memiliki jadwal WFH beririsan.',
				);
			} else {
				$simpan = $this->trans_jadwal_wfh_model->edit($dataSimpan);
				if($simpan){
					$response = array(
						'status'=>TRUE,
						'msg'=>'Berhasil ubah',
					);
				}
				else{
					$response = array(
						'status'=>FALSE,
						'msg'=>'Terjadi kesalahan pada database saat simpan.',
					);
				}
			}
		}
		echo json_encode($response);	
	}

	public function listWFH() {
		$post = $this->input->post();
		$kodeUnit = $post['listSatuanKerja'];
		if ($kodeUnit == '') {
			$kodeUnit = $this->trans_jadwal_wfh_model->getUnitByUserId($this->_userid);
		}
		$aktifSaja = $post['aktifSaja'];
		$filterTglAwal = $post['filterTglAwal'];
		$getJadwalWFHByUnit = $this->trans_jadwal_wfh_model->getJadwalWFHByUnit($kodeUnit, $aktifSaja, $filterTglAwal);
		$return = array(
			'data'=>$getJadwalWFHByUnit
		);
		echo json_encode($return);
	}

	public function simpanEditHapus() {
		$dataSimpan = $this->input->post();

		$errorMsg = '';
		if($dataSimpan['idHapus'] == ''){
			$errorMsg = 'Data WFH tidak valid.';
		}
		$response = array(
			'status'=>FALSE,
			'msg'=>$errorMsg,
		);

		if($errorMsg == '') {
			$simpan = $this->trans_jadwal_wfh_model->editHapus($dataSimpan);
			if ($simpan) {
				$response['status'] = TRUE;
				$response['msg'] = 'Data WFH telah berhasil dihapus.';

				$kodePegawaiHapus = $dataSimpan['kodePegawaiHapus'];
				$jadwalBerlaku = $this->trans_jadwal_wfh_model->getJadwalWfhBerlaku($kodePegawaiHapus)->result_array();
				if($jadwalBerlaku) {
				} else {
					$updateDisallowWfh = $this->trans_jadwal_wfh_model->updateDisallowWfh($kodePegawaiHapus);
					if($updateDisallowWfh) {
					} else {
						$response['status'] = FALSE;
						$response['msg'] .= ' Gagal mengupdate status WFH di data pegawai.';
					}
				}
			} else {
				$response['status'] = FALSE;
				$response['msg'] = 'Gagal menghapus data WFH.';
			}
		}
		echo json_encode($response);	
	}

}