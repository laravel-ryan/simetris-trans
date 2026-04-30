<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_penilaian_angka_kredit extends MY_Controller{
	public function __construct() {
		parent::__construct();
        $this->load->helper(array('sdm_helper','application_helper'));
		$models = array(
			'sdm/trans_penilaian_angka_kredit_model'
		);
		$this->load->model($models);
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Penilaian Angka Kredit';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

    function index(){
        $data['menu'] = $this->menu;
        $get_ref_koef = $this->getRefKoefAngkaKredit(TRUE);
		$data['refKoefAngkaKredit'] = array();
		foreach ($get_ref_koef['data'] as $key => $value) {
			$data['refKoefAngkaKredit'][$value['KODE_KOEF']]['PROSENTASE'] = $value['PROSENTASE'];
		}
		// echo '<pre>';var_dump($data);echo '</pre>';die();
        $this->render('sdm/view_trans_penilaian_angka_kredit', $data, $this->menu, FALSE);
        // $this->render('sdm/view_trans_penilaian_angka_kredit_akumulasi', $data, $this->menu, FALSE);		
    }

	function get(){
		$params = array();
        $params['id'] = $this->input->post("id");
        $params['filter_satker'] = $this->input->post("filter_satker");
		$params['id_pegawai'] = $this->input->post("id_pegawai");
		$response = array(
			'status'=>FALSE,
			'msg'=>'',
			'data'=>array()
		);
		$data = $this->trans_penilaian_angka_kredit_model->get($params);
		if($data){
			$response['status'] = TRUE;
			$response['data'] = $data;
		}
		echo json_encode($response);
	}

    function getRefKoefAngkaKredit($is_from_local = FALSE){
        $id = $this->input->post("id_ref_koef");
		$response = array(
			'status'=>FALSE,
			'msg'=>'',
			'data'=>array()
		);
		$data = $this->trans_penilaian_angka_kredit_model->getRefKoefAngkaKredit($id);
		if($data){
			$response['data'] = $data;
		}
		if($is_from_local){
			return $response;
		}
		else{
			echo json_encode($response);
		}
    }

	function loadDataPegawai(){
        $kode_pegawai = $this->input->post("kode_pegawai");
        $response = array(
            'status'=>FALSE,
            'msg'=>'Data Pegawai Tidak Ditemukan.',
            'data'=>array()
        );
        $data_pegawai = $this->trans_penilaian_angka_kredit_model->getDataPegawai($kode_pegawai);
		// echo '<pre>';var_dump($data_pegawai);echo '</pre>';die();
        if($data_pegawai){
			$data_pegawai['TEMPAT_LAHIR'] = ucwords(strtolower($data_pegawai['TEMPAT_LAHIR']));
			$data_pegawai['TGL_LAHIR'] = ucwords(strtolower($data_pegawai['TGL_LAHIR']));
            $response['status'] = TRUE;
            $response['msg'] = '';
            $response['data'] = $data_pegawai;
        }
        echo json_encode($response);
        
    }

	function getRowPenilaian(){
		$id_penilaian_angka_kredit = $this->input->post("id_penilaian_angka_kredit");

		$prosentase = '';
		$koefisien = '';
		$angka_kredit = '';
		
		if($id_penilaian_angka_kredit){
			$params = array('id'=>$id_penilaian_angka_kredit);
			$data_penilaian = $this->trans_penilaian_angka_kredit_model->get($params);
			// echo '<pre>';var_dump($data_penilaian['REF_KOEF_PRED_KIN_PEG_RFPKP_KD']);echo '</pre>';die();
			$select_ref_koef = $this->buildSelectRefKoef($data_penilaian['REF_KOEF_PRED_KIN_PEG_RFPKP_KD']);

			$prosentase = formatToSeveralDigit($data_penilaian['PROSENTASE_KOEF_PREDIKAT'], FALSE);
			$koefisien = formatToSeveralDigit($data_penilaian['TPAK_NILAI_KOEF'], FALSE);
			$angka_kredit = formatToSeveralDigit($data_penilaian['TPAK_ANGKA_KREDIT_DIDAPAT'], FALSE);
		}
		else{
			$select_ref_koef = $this->buildSelectRefKoef();
		}
		$row_penilaian .= '
				<tr class="tr_penilaian_angka_kredit">
					<td>'.$select_ref_koef.'</td>
					<td>'.$prosentase.'</td>
					<td>'.$koefisien.'</td>
					<td>'.$angka_kredit.'</td>
				</tr>
				';
		echo $row_penilaian;
	}

	function getRowPenilaianAkumulasi(){
		$awal = $this->input->post("bulan_awal");
		$akhir = $this->input->post("bulan_akhir");
		$row_penilaian = '';
		$arr_bulan = array('01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
			'04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
			'09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember');

		$response = '<tr  class="tr_penilaian_angka_kredit"><td colspan="6">Bulan Awal dan Bulan Akhir Harus Diisi.</td></tr>';

		if($awal && $akhir){

			$format = 'd-m-Y';
			$obj_bulan_awal = DateTime::createFromFormat($format, '01-'.$awal);
			$obj_bulan_akhir = DateTime::createFromFormat($format, '01-'.$akhir);

			if(!($obj_bulan_awal < $obj_bulan_akhir)){
				$response = '<tr  class="tr_penilaian_angka_kredit"><td colspan="6">Bulan Akhir Harus Lebih Terkini daripada Bulan Awal.</td></tr>';
				echo $response;
				return FALSE;
			}

			$select_ref_koef = $this->buildSelectRefKoef();

			$exp_awal = explode('-',$awal);
			$bulan_awal = $exp_awal[0];
			$tahun_awal = $exp_awal[1];

			$exp_akhir = explode('-',$akhir);
			$bulan_akhir = $exp_akhir[0];
			$tahun_akhir = $exp_akhir[1];

			// $selisih = (int)$tahun_akhir-(int)$tahun_awal;
			
			for($i = (int)$tahun_awal; $i <= (int)$tahun_akhir; $i++){
				if($i == $tahun_awal){
					$periodik_bulan = $arr_bulan[$bulan_awal];
					if($tahun_awal != $tahun_akhir){
						$periodik_bulan .= ' s.d '.$arr_bulan['12'].' '.$i;
					}
					else{
						$bulan_periodik_bulan = $arr_bulan[$bulan_akhir];
						$periodik_bulan .= ' s.d '.$bulan_periodik_bulan.' '.$i;
					}
				}
				elseif($i != $tahun_awal && $i != $tahun_akhir) {
					$periodik_bulan = $arr_bulan['01']. ' s.d '.$arr_bulan['12'].' '.$i;
				}
				elseif($i == $tahun_akhir){
					if($tahun_awal != $tahun_akhir){
						$periodik_bulan = $arr_bulan['01'].' s.d '.$arr_bulan[$bulan_akhir].' '.$i;
					}
					else{
						$periodik_bulan = $arr_bulan[$bulan_awal].' s.d '.$arr_bulan[$bulan_akhir].' '.$i;
					}
				}

				$row_penilaian .= '
				<tr class="tr_penilaian_angka_kredit">
					<td>'.$i.'</td>
					<td>'.$periodik_bulan.'</td>
					<td>'.$select_ref_koef.'</td>
					<td></td>
					<td></td>
					<td></td>
				</tr>
				';
			}
			

			$response = $row_penilaian;
			echo $response;
			return FALSE;
		}

		echo $response;
	}

	function buildSelectRefKoef($selected='', $attr = ' class="select_ref_koef form-control input-sm" name="select_ref_koef[]"'){
		$ref_koef = $this->trans_penilaian_angka_kredit_model->getRefKoefAngkaKredit();
// echo '<pre>';var_dump($ref_koef);echo '</pre>';die();
		$select_ref_koef = '<select '.$attr.'>';
		$select_ref_koef .= '<option value="" data-prosentase="">...</option>';
		foreach ($ref_koef as $key => $value) {
			$selected_option = '';
			if($selected != ''){
				if($value['KODE_KOEF'] == $selected){
					$selected_option = ' selected';
				}
			}
			$select_ref_koef .= '<option value="'.$value['KODE_KOEF'].'" data-prosentase="'.$value['PROSENTASE'].'" '.$selected_option.'>'.$value['NAMA_KOEF'].'</option>';
		}

		$select_ref_koef .=' </select>'; 

		return $select_ref_koef;
	}

	function getDataPenilaianByKoef($is_from_local = FALSE, $params = array()){
		if($is_from_local){
			$ref_koef = $params['ref_koef'];
			$pegawai = $params['pegawai'];
			$bulan_awal = $params['bulan_awal'];
			$bulan_akhir = $params['bulan_akhir'];
		}
		else{
			$ref_koef = $this->input->post("ref_koef");
			$pegawai = $this->input->post("pegawai");
			$bulan_awal = $this->input->post("bulan_awal");
			$bulan_akhir = $this->input->post("bulan_akhir");
		}
		//get prosentase REF_KOEF_PREDIKAT_KINERJA_PEG
		$get_ref_koef = $this->trans_penilaian_angka_kredit_model->getRefKoefAngkaKredit($ref_koef);
		if(!$get_ref_koef){
			$response = array(
				'status'=>FALSE,
				'msg'=>'Setting referensi koef angka kredit yang anda pilih belum disetting.',
				'data'=>array()
			); 
			if($is_from_local){
				return $response;
			}else{
				echo json_encode($response);
				return FALSE;
			}	
		}

		$prosentase = $get_ref_koef['PROSENTASE'];
		if(empty($prosentase)){
			$response = array(
				'status'=>FALSE,
				'msg'=>'Setting referensi koef angka kredit yang anda pilih belum disetting atau null.',
				'data'=>array()
			); 
			if($is_from_local){
				return $response;
			}else{
				echo json_encode($response);
				return FALSE;
			}
		}

		//get koefisien per tahun
		$get_curr_jab_fung = $this->trans_penilaian_angka_kredit_model->getCurrJabFung($pegawai);
		// echo '<pre>';var_dump($get_curr_jab_fung);echo '</pre>';die();
		if(empty($get_curr_jab_fung)){
			$response = array(
				'status'=>FALSE,
				'msg'=>'Setting jenjang jabatan fungsional pegawai yang akan diproses belum disetting atau null.',
				'data'=>array()
			); 
			if($is_from_local){
				return $response;
			}else{
				echo json_encode($response);
				return FALSE;
			}
		}
		
		if(empty($get_curr_jab_fung['JABATAN'])){
			$response = array(
				'status'=>FALSE,
				'msg'=>'Setting referensi jenjang jabatan fungsional pegawai yang akan diproses belum disetting atau null.',
				'data'=>array()
			); 
			if($is_from_local){
				return $response;
			}else{
				echo json_encode($response);
				return FALSE;
			}
		}

		$ref_jabatan = $get_curr_jab_fung['JABATAN'];

		$ref_jenjang_jabatan = $get_curr_jab_fung['JENJANG_JABATAN'];

		$get_set_koefisien = $this->trans_penilaian_angka_kredit_model->getSetKoefisien($ref_jenjang_jabatan, $ref_koef);

		if(empty($get_set_koefisien) OR empty($get_set_koefisien['SKPKP_KOEF_KINERJA'])){
			$response = array(
				'status'=>FALSE,
				'msg'=> 'Jabatan '.$get_curr_jab_fung['JABATAN_TEXT'].' dengan jenjang '.$get_curr_jab_fung['JABATAN_TEXT'].' belum disetting untuk predikat yang dipilih.',
				'data'=>array()
			); 
			if($is_from_local){
				return $response;
			}else{
				echo json_encode($response);
				return FALSE;
			}
		}

		//hitung angka kredit
		//rumus nya $get_set_koefisien['SKPKP_KOEF_KINERJA']/(12/$jumlah_bulan)
		$obj_bulan_awal = date_create_from_format('m-Y', $bulan_awal);
		$obj_bulan_akhir = date_create_from_format('m-Y', $bulan_akhir);

		// Hitung selisih
		$selisih = date_diff($obj_bulan_awal, $obj_bulan_akhir);

		$jumlah_bulan = $selisih->m;

		$jumlah_bulan = $jumlah_bulan+1;

		$koef_kinerja = (float)$get_set_koefisien['SKPKP_KOEF_KINERJA'];
		$angka_kredit_didapat = $koef_kinerja/(12/$jumlah_bulan);
		$angka_kredit_didapat = round($angka_kredit_didapat,2);

		$data_response = array(
			'prosentase'=>$prosentase,
			'koefisien'=>$get_set_koefisien['SKPKP_KOEF_KINERJA'],
			'angka_kredit'=>$angka_kredit_didapat
		);
		$response = array(
			'status'=>TRUE,
			'msg'=>'',
			'data'=>$data_response
		); 
		if($is_from_local){
			return $response;
		}else{
			$response['data']['prosentase'] = formatToSeveralDigit($response['data']['prosentase'], FALSE);
			$response['data']['koefisien'] = formatToSeveralDigit($response['data']['koefisien'], FALSE);
			$response['data']['angka_kredit'] = formatToSeveralDigit($response['data']['angka_kredit'], FALSE);
			echo json_encode($response);
			return FALSE;
		}

	}

	function simpanPenilaianAngkaKredit(){
		$post['select_ref_koef'] = $this->input->post("select_ref_koef");
		$post['status_verif'] = $this->input->post("status_verif");
		$post['bulan_awal'] = $this->input->post("bulan_awal");
		$post['bulan_akhir'] = $this->input->post("bulan_akhir");
		$post['id_penilaian_angka_kredit'] = $this->input->post("id_penilaian_angka_kredit");
		$post['pegawai'] = $this->input->post("pegawai");

		$response = array(
			'status'=>FALSE,
			'msg'=>'',
			'data'=>array()
		);

		if(!$post['pegawai']){
			$response['msg'] = 'Gagal Simpan ! Pegawai Belum Dipilih. Mohon pilih pegawai dulu.';
			echo json_encode($response);
			return FALSE;
		}
		if(empty($post['select_ref_koef'][0])){
			$response['msg'] = 'Gagal Simpan ! Predikat belum dipilih';
			echo json_encode($response);
			return FALSE;
		}
		if(!$post['bulan_awal']){
			$response['msg'] = 'Gagal Simpan ! Bulan Awal belum diisi.';
			echo json_encode($response);
			return FALSE;
		}
		if(!$post['bulan_akhir']){
			$response['msg'] = 'Gagal Simpan ! Bulan Akhir belum diisi.';
			echo json_encode($response);
			return FALSE;
		}
		// if(!$id_penilaian_angka_kredit){
		// 	$response['msg'] = 'Gagal Simpan ! ';
		// 	echo json_encode($response);
		// 	return FALSE;
		// }

		$exp_bulan_awal = explode('-',$post['bulan_awal']);
		$bulan_awal_bulan_saja = $exp_bulan_awal[0];
		$bulan_awal_tahun_saja = $exp_bulan_awal[1];

		$exp_bulan_akhir = explode('-',$post['bulan_akhir']);
		$bulan_akhir_bulan_saja = $exp_bulan_akhir[0];
		$bulan_akhir_tahun_saja = $exp_bulan_akhir[1];

		if($bulan_awal_tahun_saja != $bulan_akhir_tahun_saja){
			$response['msg'] = 'Gagal Simpan ! Tahun bulan awal dan Tahun bulan akhir tidak boleh berbeda (hanya dalam satu tahun)';
			echo json_encode($response);
			return FALSE;
		}

		$jenis_jabatan = '';
		$golongan_pegawai = '';
		$unit = '';

		if($post['id_penilaian_angka_kredit']){
			$params = array('id'=>$post['id_penilaian_angka_kredit']);
			$data_penilaian = $this->trans_penilaian_angka_kredit_model->get($params);
			if(empty($data_penilaian)){
				$response['msg'] = 'Gagal Simpan ! Data penilaian yang akan anda ubah tidak ditemukan. Muat ulang halaman.';
				echo json_encode($response);
				return FALSE;
			}

			$jenis_jabatan = $data_penilaian['REF_JN_JB_FNG_RJJABF_KODE'];
			$golongan_pegawai = $data_penilaian['REF_GOLONGAN_PEGAWAI_RGPG_KODE'];
			$unit = $data_penilaian['MST_UNIT_MSU_KODE_PENILAIAN'];
		}else{
			$data_pegawai = $this->trans_penilaian_angka_kredit_model->getDataPegawai($post['pegawai']);
			if(empty($data_pegawai)){
				$response['msg'] = 'Gagal Simpan ! Data pegawai yang akan diberikan penilaian tidak ditemukan. Muat ulang halaman.';
				echo json_encode($response);
				return FALSE;
			}

			$jenis_jabatan = $data_pegawai['JABATAN'];
			$golongan_pegawai = $data_pegawai['GOLONGAN'];
			$unit = $data_pegawai['UNIT'];
		}

		//get koef
		$params_get_koef['ref_koef'] = $post['select_ref_koef'][0];
		$params_get_koef['pegawai'] = $post['pegawai'];
		$params_get_koef['bulan_awal'] = $post['bulan_awal'];
		$params_get_koef['bulan_akhir'] = $post['bulan_akhir'];
		$get_data_penilaian = $this->getDataPenilaianByKoef(TRUE, $params_get_koef);
		if(!$get_data_penilaian['status']){
			$response['msg'] = $get_data_penilaian['msg'];
			echo json_encode($response);
			return FALSE;
		}
		$data_penilaian = $get_data_penilaian['data'];

		$post['jenis_jabatan'] = $jenis_jabatan;
		$post['golongan_pegawai'] = $golongan_pegawai;
		$post['unit'] = $unit;
		$post['tahun'] = $bulan_akhir_tahun_saja;
		$post['bulan_awal'] = $post['bulan_awal'];
		$post['bulan_akhir'] = $post['bulan_akhir'];
		$post['koef_predikat'] = $post['select_ref_koef'][0];
		$post['nilai_koef'] = $data_penilaian['koefisien'];
		$post['angka_kredit_didapat'] = $data_penilaian['angka_kredit'];
		// $post['status_verif'] = '';
		// $post['tgl_verif'] = '';
		// $post['user_verif'] = '';
		$post['kode_resume_angka_kredit'] = '';

		$data = $this->trans_penilaian_angka_kredit_model->simpanPenilaianAngkaKredit($post);

		if($data){
			$response = array(
				'status'=>TRUE,
				'msg'=>'Berhasil Simpan',
				'data'=>array()
			);
		}
		echo json_encode($response);
	}

	function getPegawaiBySatker(){
		$filter_satker = $this->input->post("filter_satker");
		$response = array(
			'status'=>FALSE,
			'msg'=>'Filter satker harus dipilih.',
			'data'=>array()
		);
		if($filter_satker){
			$params_filter = array(
				'unit'=>$filter_satker
			);
			$data = $this->trans_penilaian_angka_kredit_model->getPegawaiBySatker($params_filter);
			if($data){
				$response['status'] = TRUE;
				$response['msg'] = '';
				$response['data'] = $data;
			}else{
				$response['msg'] = 'Tidak ada data pegawai pada satker yang dipilih.';
			}
		}	
		echo json_encode($response);
	}
}
?> 