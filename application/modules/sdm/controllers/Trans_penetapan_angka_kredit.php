<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_penetapan_angka_kredit extends MY_Controller{
	public function __construct() {
		parent::__construct();
        $this->load->helper(array('sdm_helper','application_helper'));
		$models = array(
			'sdm/trans_penetapan_angka_kredit_model',
			'sdm/trans_penilaian_angka_kredit_model'
		);
		$this->load->model($models);
		$this->menu['top_menu'] = TRUE;
		$this->menu['title'] = 'Penetapan Angka Kredit';
		$this->menu['bootstrap3'] = TRUE;
		$this->menu['bootstrap3_simplex'] = TRUE;
	}

    function index(){
        $data['menu'] = $this->menu;
        $this->render('sdm/view_trans_penetapan_angka_kredit', $data, $this->menu, FALSE);	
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
		$data = $this->trans_penetapan_angka_kredit_model->get($params);
		if($data){
			$response['status'] = TRUE;
			$response['data'] = $data;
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
			$data = $this->trans_penetapan_angka_kredit_model->getPegawaiBySatker($params_filter);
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

	function loadDataPegawai(){
        $kode_pegawai = $this->input->post("kode_pegawai");
        $response = array(
            'status'=>FALSE,
            'msg'=>'Data Pegawai Tidak Ditemukan.',
            'data'=>array()
        );
        $data_pegawai = $this->trans_penetapan_angka_kredit_model->getDataPegawai($kode_pegawai);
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

	function getRowPenetapan(){
		$opt_jenis_angka_kredit = $this->trans_penetapan_angka_kredit_model->getOptJenisAngkaKredit();		
		$id_penetapan_angka_kredit = $this->input->post("id_penetapan_angka_kredit");
		$kode_pegawai = $this->input->post("kode_pegawai");

		$tr_penetapan = '';
		$angka_kredit_lama = '';
		$angka_kredit_baru = '';
		$angka_kredit_jumlah = '';

		$jumlah_kredit_lama_dari_total = 0;
		$jumlah_kredit_baru_dari_total = 0;

		$id_golongan = ''; 
		$id_jabfung = '';

		if($id_penetapan_angka_kredit){
			//perhitungan baris jenis hitung AK Konversi
			$resume_angka_kredit = $this->trans_penetapan_angka_kredit_model->get(array('id'=>$id_penetapan_angka_kredit));
			// echo '<pre>';var_dump($resume_angka_kredit);echo '</pre>';die();
			$min_angka_kredit_kepangkatan = '';
			$min_angka_kredit_jenjang = '';

			if($resume_angka_kredit){
				$id_golongan = $resume_angka_kredit['GOLONGAN'];
				$id_jabfung = $resume_angka_kredit['JABATAN_FUNGSIONAL'];

				$sakk_pangkat = $this->trans_penetapan_angka_kredit_model->getSakkPangkatByGolonganJabfung($id_golongan, $id_jabfung);
				$min_angka_kredit_kepangkatan = 0;
				if(!empty($sakk_pangkat)){
					$min_angka_kredit_kepangkatan = $sakk_pangkat;
				}
	
				$sakk_jenjang = $this->trans_penetapan_angka_kredit_model->getSakkJenjangByJabfung($id_jabfung);

				if(!empty($sakk_jenjang)){
					$min_angka_kredit_jenjang = $sakk_jenjang;
				}
			}

			$params_get_det= array('id_penetapan_angka_kredit'=>$id_penetapan_angka_kredit);
			$det_pak = $this->trans_penetapan_angka_kredit_model->getDet($params_get_det);
			$det_pak_brewed = array();
			foreach ($det_pak as $key => $value) {
				if(!isset($det_pak_brewed[$value['JENIS_HITUNG_ANGKA_KREDIT']])){
					$det_pak_brewed[$value['JENIS_HITUNG_ANGKA_KREDIT']] = $det_pak[$key];
				}
			}
			foreach ($opt_jenis_angka_kredit as $key => $value) {
				$angka_kredit_lama = '';
				$angka_kredit_baru = '';
				$angka_kredit_jumlah = '';
				$ket_det_angka_kredit = '';

				if(isset($det_pak_brewed[$value['ID']])){
					
					$angka_kredit_lama = $det_pak_brewed[$value['ID']]['ANGKA_KREDIT_LAMA'];

					$angka_kredit_baru = $det_pak_brewed[$value['ID']]['ANGKA_KREDIT_BARU'];

					$angka_kredit_jumlah = $det_pak_brewed[$value['ID']]['ANGKA_KREDIT_TOTAL'];

					$ket_det_angka_kredit = $det_pak_brewed[$value['ID']]['KET_DET_ANGKA_KREDIT'];
				}

				$readonly_ak_konversi = '';
				if($value['ID'] == JENIS_HITUNG_PAK_KONVERSI){
					$readonly_ak_konversi = 'readonly';
				}

				if($angka_kredit_lama != ''){
					$jumlah_kredit_lama_dari_total = $jumlah_kredit_lama_dari_total + $angka_kredit_lama;
				}
				if($angka_kredit_baru != ''){
					$jumlah_kredit_baru_dari_total = $jumlah_kredit_baru_dari_total + $angka_kredit_baru;
				}

				$angka_kredit_lama = is_numeric($angka_kredit_lama)?formatToSeveralDigit($angka_kredit_lama, TRUE, FALSE):$angka_kredit_lama;

				$angka_kredit_baru = is_numeric($angka_kredit_baru)?formatToSeveralDigit($angka_kredit_baru, TRUE, FALSE):$angka_kredit_baru;

				$angka_kredit_jumlah = is_numeric($angka_kredit_jumlah)?formatToSeveralDigit($angka_kredit_jumlah, TRUE, FALSE):$angka_kredit_jumlah;

				$no = $key+1;
				$tr_penetapan .= '<tr class="tr_penetapan_angka_kredit">
					<td>'.$no.'</td>
					<td>'.$value['TEXT'].'</td>
					<td><input type="text" class="form-control input_nilai_lama" name="inputan_penetapan['.$value['ID'].'][nilai_lama]" value="'.$angka_kredit_lama.'" '.$readonly_ak_konversi.'/></td>
					<td><input type="text" class="form-control input_nilai_baru" name="inputan_penetapan['.$value['ID'].'][nilai_baru]" value="'.$angka_kredit_baru.'" '.$readonly_ak_konversi.'/></td>
					<td><input type="text" class="form-control input_jumlah" name="inputan_penetapan['.$value['ID'].'][jumlah]" value="'.$angka_kredit_jumlah.'" readonly/></td>
					<td><input type="text" class="form-control input_keterangan" name="inputan_penetapan['.$value['ID'].'][keterangan]" value="'.$ket_det_angka_kredit.'" /></td>
				</tr>';
			}
		}
		else{
			$data_penetapan = $this->trans_penetapan_angka_kredit_model->getDataPegawai($kode_pegawai);
			if($data_penetapan){
				$id_jabfung = $data_penetapan['JABATAN'];
				$id_golongan = $data_penetapan['GOLONGAN'];
			}

			//perhitungan baris jenis hitung AK Konversi
			$get_sakk_pangkat = $this->trans_penetapan_angka_kredit_model->getSakkPangkat($kode_pegawai);
			$min_angka_kredit_kepangkatan = 0;
			if(!empty($get_sakk_pangkat['SAKK_MIN_ANGK_KRED_KEPANGKATAN'])){
				$min_angka_kredit_kepangkatan = $get_sakk_pangkat['SAKK_MIN_ANGK_KRED_KEPANGKATAN'];
			}

			$get_sakk_jenjang = $this->trans_penetapan_angka_kredit_model->getSakkJenjang($kode_pegawai);
			$min_angka_kredit_jenjang = 0;
			if(!empty($get_sakk_pangkat['SAKK_MIN_ANGK_KRED_JENJANG'])){
				$min_angka_kredit_jenjang = $get_sakk_jenjang['SAKK_MIN_ANGK_KRED_JENJANG'];
			}

			$jumlah_nilai_didapat = $this->trans_penetapan_angka_kredit_model->getJumlahNilaiDidapat($kode_pegawai);
			// echo '<pre>';var_dump($jumlah_nilai_didapat);echo '</pre>';die();
			$penetapan_terakhir = $this->trans_penetapan_angka_kredit_model->getLastDataResume($kode_pegawai);
			$saldo_angka_kredit = 0;
			if(!empty($penetapan_terakhir)){
				$angka_kredit_terakhir = empty($penetapan_terakhir['0']['TRAKP_TOTAL_ANGKA_KREDIT'])?0:$penetapan_terakhir['0']['TRAKP_TOTAL_ANGKA_KREDIT'];
				$angka_kredit_lama = empty($penetapan_terakhir['0']['TRAKP_NILAI_ANGKA_KREDIT_LAMA'])?0:$penetapan_terakhir['0']['TRAKP_NILAI_ANGKA_KREDIT_LAMA'];
				$saldo_angka_kredit = $angka_kredit_terakhir-$angka_kredit_lama;
			}

			$nilai_baru = $jumlah_nilai_didapat + $saldo_angka_kredit;
			// echo '<pre>';var_dump($nilai_baru);echo '</pre>';die();
			$tipe_number_min_angka_kredit_kepangkatan = ($min_angka_kredit_kepangkatan == '')?0:$min_angka_kredit_kepangkatan;
			$jumlah_nilai_lama_nilai_baru = $nilai_baru + $tipe_number_min_angka_kredit_kepangkatan;
			//EOL perhitungan baris jenis hitung AK Konversi

			foreach ($opt_jenis_angka_kredit as $key => $value) {
				$angka_kredit_lama = '';
				$angka_kredit_baru = '';
				$angka_kredit_jumlah = '';

				$readonly_ak_konversi = '';
				if($value['ID'] == JENIS_HITUNG_PAK_KONVERSI){
					$angka_kredit_lama = $min_angka_kredit_kepangkatan;
					$angka_kredit_baru = $nilai_baru;
					$angka_kredit_jumlah = $jumlah_nilai_lama_nilai_baru;
					$readonly_ak_konversi = 'readonly';
				}

				if($angka_kredit_lama != ''){
					$jumlah_kredit_lama_dari_total = $jumlah_kredit_lama_dari_total + $angka_kredit_lama;
				}
				if($angka_kredit_baru != ''){
					$jumlah_kredit_baru_dari_total = $jumlah_kredit_baru_dari_total + $angka_kredit_baru;
				}

				$angka_kredit_lama = is_numeric($angka_kredit_lama)?formatToSeveralDigit($angka_kredit_lama, TRUE, FALSE):$angka_kredit_lama;
				$angka_kredit_baru = is_numeric($angka_kredit_baru)?formatToSeveralDigit($angka_kredit_baru, TRUE, FALSE):$angka_kredit_baru;
				$angka_kredit_jumlah = is_numeric($angka_kredit_jumlah)?formatToSeveralDigit($angka_kredit_jumlah, TRUE, FALSE):$angka_kredit_jumlah;

				$no = $key+1;
				$tr_penetapan .= '<tr class="tr_penetapan_angka_kredit">
					<td>'.$no.'</td>
					<td>'.$value['TEXT'].'</td>
					<td><input type="text" class="form-control input_nilai_lama" name="inputan_penetapan['.$value['ID'].'][nilai_lama]" value="'.$angka_kredit_lama.'" '.$readonly_ak_konversi.'/></td>
					<td><input type="text" class="form-control input_nilai_baru" name="inputan_penetapan['.$value['ID'].'][nilai_baru]" value="'.$angka_kredit_baru.'" '.$readonly_ak_konversi.'/></td>
					<td><input type="text" class="form-control input_jumlah" name="inputan_penetapan['.$value['ID'].'][jumlah]" value="'.$angka_kredit_jumlah.'" readonly/></td>
					<td><input type="text" class="form-control input_keterangan" name="inputan_penetapan['.$value['ID'].'][keterangan]" value=""/></td>
				</tr>';
			}

			// $curr_jab_fung = $this->trans_penilaian_angka_kredit_model->getCurrJabFung($kode_pegawai);
			// $next_jenjang_jab_fung = '';
			// if(!empty($curr_jab_fung)){
			// 	$curr_jenjang_jab_fung = $curr_jab_fung['JENJANG_JABATAN'];
			// 	if($curr_jenjang_jab_fung != 1 && $curr_jenjang_jab_fung != ''){
			// 		$next_jenjang_jab_fung = $curr_jenjang_jab_fung - 1; 
			// 	}
			// }
			// $sakk_min_pangkat = '';
			// $sakk_min_jabatan = '';
			// if($next_jenjang_jab_fung != ''){
			// 	$sakk = $this->trans_penetapan_angka_kredit_model->getSakk(array('id_jenjang'=>$next_jenjang_jab_fung));
			// 	if(!empty($sakk)){
			// 		$sakk_min_pangkat = $sakk['SAKK_MIN_ANGK_KRED_KEPANGKATAN'];
			// 		$sakk_min_jabatan = $sakk['SAKK_MIN_ANGK_KRED_JENJANG'];
			// 	}
			// }
		}
		$jumlah_kumulatif_total = $jumlah_kredit_lama_dari_total+$jumlah_kredit_baru_dari_total;

		$kekurangan_angka_kredit_pangkat = $jumlah_kredit_baru_dari_total - $min_angka_kredit_kepangkatan;
		$kekurangan_angka_kredit_jabatan = $jumlah_kumulatif_total - $min_angka_kredit_jenjang;

		$jumlah_kredit_lama_dari_total = formatToSeveralDigit($jumlah_kredit_lama_dari_total, TRUE, FALSE);
		$jumlah_kredit_baru_dari_total = formatToSeveralDigit($jumlah_kredit_baru_dari_total, TRUE, FALSE);
		$jumlah_kumulatif_total = formatToSeveralDigit($jumlah_kumulatif_total, TRUE, FALSE);

		$min_angka_kredit_jenjang = $min_angka_kredit_jenjang==0?'':$min_angka_kredit_jenjang;
		$jumlah_kredit_lama_dari_total = $jumlah_kredit_lama_dari_total==0?'':$jumlah_kredit_lama_dari_total;
		$jumlah_kredit_baru_dari_total = $jumlah_kredit_baru_dari_total==0?'':$jumlah_kredit_baru_dari_total;
		$tr_penetapan .= '<tr class="tr_penetapan_angka_kredit">
			<td colspan="2" style="font-weight:bold; text-align:center;">JUMLAH ANGKA KREDIT KUMULATIF</td>
			<td style="font-weight:bold; text-align:center;" id="td_jumlah_kumulatif_lama">'.$jumlah_kredit_lama_dari_total.'</td>
			<td style="font-weight:bold; text-align:center;" id="td_jumlah_kumulatif_baru">'.$jumlah_kredit_baru_dari_total.'</td>
			<td style="font-weight:bold; text-align:center;" id="td_jumlah_kumulatif_total">'.$jumlah_kumulatif_total.'</td>
			<td style="font-weight:bold; text-align:center;"></td>
		</tr>
		<tr style="background-color: #dddddd;" class="tr_penetapan_angka_kredit">
			<td colspan="6" style="height:30px;"></td>
		</tr>';

		$min_angka_kredit_kepangkatan = $min_angka_kredit_kepangkatan==0?$min_angka_kredit_kepangkatan:formatToSeveralDigit($min_angka_kredit_kepangkatan, TRUE, TRUE);
		$min_angka_kredit_jenjang = $min_angka_kredit_jenjang==0?$min_angka_kredit_jenjang:formatToSeveralDigit($min_angka_kredit_jenjang, TRUE, TRUE);
		$kekurangan_angka_kredit_pangkat = formatToSeveralDigit($kekurangan_angka_kredit_pangkat, TRUE, TRUE);
		$kekurangan_angka_kredit_jabatan = formatToSeveralDigit($kekurangan_angka_kredit_jabatan, TRUE, TRUE);

		$tr_penetapan .= '<tr class="tr_penetapan_angka_kredit">
			<td colspan="3" style="text-align:center;">Keterangan</td>
			<td style="text-align:center;">Pangkat</td>
			<td style="text-align:center;">Jenjang Jabatan</td>
			<td style="text-align:center;"></td>
		</tr>
		<tr class="tr_penetapan_angka_kredit">
			<td colspan="3">Angka Kredit yang harus dicapai untuk kenaikan pangkat/ jenjang</td>
			<td style="text-align:center;" id="min_angka_kredit_kepangkatan">'.$min_angka_kredit_kepangkatan.'</td>
			<td style="text-align:center;" id="min_angka_kredit_jenjang">'.$min_angka_kredit_jenjang.'</td>
			<td style="text-align:center;"></td>
		</tr>
		<tr class="tr_penetapan_angka_kredit">
			<td colspan="3">Kelebihan/Kekurangan Angka Kredit yang harus dicapai untuk kenaikan pangkat *)</td>
			<td style="text-align:center;" id="kekurangan_angka_kredit_pangkat">'.$kekurangan_angka_kredit_pangkat.'</td>
			<td style="text-align:center;"></td>
			<td style="text-align:center;"></td>
		</tr>
		<tr class="tr_penetapan_angka_kredit">
			<td colspan="3">Kelebihan/Kekurangan Angka Kredit yang harus dicapai untuk kenaikan jenjang *)</td>
			<td style="text-align:center;"></td>
			<td style="text-align:center;" id="kekurangan_angka_kredit_jabatan">'.$kekurangan_angka_kredit_jabatan.'</td>
			<td style="text-align:center;"></td>
		</tr>';


		//$kalimat_kenaikan = 'Dapat dipertimbangkan untuk dinaikkan dalam jabatan ';
		$nama_jabatan_selanjutnya = '';
		$nama_pangkat_selanjutnya = '';

		// if(TRUE){
		if($kekurangan_angka_kredit_pangkat >= 0 || $kekurangan_angka_kredit_jabatan >=0){
			$jenis_dan_jenjang_jabatan = $this->trans_penetapan_angka_kredit_model->getJenisDanJenjangJabatan($id_jabfung);
			
			if($jenis_dan_jenjang_jabatan){

				if($kekurangan_angka_kredit_jabatan >= 0){
					if(($jenis_dan_jenjang_jabatan['RJJF_KATEGORI'] == 1 && $jenis_dan_jenjang_jabatan['RJJF_URUTAN_LEVEL_JENJANG'] == 4) &&  ($jenis_dan_jenjang_jabatan['RJJF_KATEGORI'] == 2 && $jenis_dan_jenjang_jabatan['RJJF_URUTAN_LEVEL_JENJANG'] == 3)){
						$urutan_level_jenjang = $jenis_dan_jenjang_jabatan['RJJF_KATEGORI'];	
					}
					else{
						$urutan_level_jenjang = $jenis_dan_jenjang_jabatan['RJJF_KATEGORI']+1;
					}
					$where_next_jenjang = array(
								'RJJF_KATEGORI'=>$jenis_dan_jenjang_jabatan['RJJF_KATEGORI'],
								'RJJF_URUTAN_LEVEL_JENJANG'=>$urutan_level_jenjang
							);
					$jenjang_selanjutnya = $this->trans_penetapan_angka_kredit_model->get_by('REF_JENJANG_JAB_FUNGSIONAL',$where_next_jenjang, $single = TRUE, $options = array(), $is_or = false, $return_as_array=TRUE);
					// echo '<pre>';var_dump($jenjang_selanjutnya);echo '</pre>';die();
					if(!empty($jenis_dan_jenjang_jabatan['RJJF_NAMA']) && !empty($jenis_dan_jenjang_jabatan['RJJABF_NAMA'])){
						$nama_jabatan = trim(str_replace($jenis_dan_jenjang_jabatan['RJJF_NAMA'], '', $jenis_dan_jenjang_jabatan['RJJABF_NAMA']));
						$nama_jabatan_selanjutnya = $nama_jabatan.' '.$jenjang_selanjutnya['RJJF_NAMA'];
					}
				}
				else{
					$nama_jabatan_selanjutnya = $jenis_dan_jenjang_jabatan['RJJABF_NAMA'];
				}

			}else{
				$nama_jabatan_selanjutnya = 'Tidak Ditemukan';
			}

			
			$nama_pangkat_selanjutnya = '';
			$get_pangkat = $this->trans_penetapan_angka_kredit_model->getPangkat($id_golongan);
			if($get_pangkat){
				if($kekurangan_angka_kredit_jabatan >= 0){
					$get_pangkat_selanjutnya = $this->trans_penetapan_angka_kredit_model->getPangkatSelanjutnya($id_golongan);
					if($get_pangkat_selanjutnya){
						$nama_pangkat_selanjutnya = $get_pangkat_selanjutnya['RGPG_KEPANGKATAN'].' - '.$get_pangkat_selanjutnya['GOLONGAN_TEXT'];
					}else{
						$nama_pangkat_selanjutnya = 'Tidak Ditemukan.';
					}
					
				}else{
					$nama_pangkat_selanjutnya =  $get_pangkat['RGPG_KEPANGKATAN'].' - '.$get_pangkat['GOLONGAN_TEXT'];
				}
			}else{
				$nama_pangkat_selanjutnya = 'Tidak Ditemukan.';
			}

			$tr_penetapan .='<tr class="tr_penetapan_angka_kredit">
				<td style="font-weight:bold; text-align:center;">III</td>';
			$tr_penetapan .='<td colspan="5">Dapat dipertimbangkan untuk dinaikkan dalam jabatan '.$nama_jabatan_selanjutnya.' Pangkat '.$nama_pangkat_selanjutnya.'</td>';
			$tr_penetapan .='</tr>';

			//$nama_golongan = $this->trans_penetapan_angka_kredit_model->getNamaGolongan($id_golongan);
			//$nama_jabatan = $this->trans_penetapan_angka_kredit_model->getNamaJabatan($id_jabfung);
		}
		// $tr_penetapan .='<tr class="tr_penetapan_angka_kredit">
		// 	<td style="font-weight:bold; text-align:center;">III</td>';
		// $tr_penetapan .='<td colspan="5">Dapat dipertimbangkan untuk dinaikkan dalam jabatan Perawat Mahir Pangkat Penata Muda - III/a</td>';
		// $tr_penetapan .='</tr>';
		echo $tr_penetapan;
	}

	function getPilihPenilaian(){
		$kode_pegawai = $this->input->post("kode_pegawai");
		$response = array(
			'status'=>FALSE,
			'msg'=>'',
			'data'=>array()
		);
		$data = $this->trans_penetapan_angka_kredit_model->getPilihPenilaian($kode_pegawai);
		if($data){
			$response['status'] = TRUE;
			$response['data'] = $data;
		}
		echo json_encode($response);
	}

	function simpanPenetapanAngkaKredit(){
		$params['inputan_penetapan'] = $this->input->post("inputan_penetapan");
		// echo '<pre>';var_dump($params['inputan_penetapan']);echo '</pre>';die();
		$params['pegawai'] = $this->input->post("pegawai");
		$params['id_penetapan_angka_kredit'] = $this->input->post("id_penetapan_angka_kredit");
		$params['bulan_awal'] = $this->input->post("bulan_awal");
		$params['bulan_akhir'] = $this->input->post("bulan_akhir");

		$response = array(
			'status'=>FALSE,
			'msg'=>'',
			'data'=>array()
		);

		if(empty($params['bulan_awal'])){
			$response['msg']='Bulan awal harus diisi.';
			echo json_encode($response);
			return FALSE;
		}
		if(empty($params['bulan_akhir'])){
			$response['msg']='Bulan akhir harus diisi.';
			echo json_encode($response);
			return FALSE;
		}

		$exp_bulan_akhir = explode('-', $params['bulan_akhir']);
		$bulan_bulan_akhir = $exp_bulan_akhir['0'];
		$tahun_bulan_akhir = $exp_bulan_akhir['1'];
		$params['tahun'] = $tahun_bulan_akhir;

		//menghitung nilai lama, baru dan jumlah lama baru
		$params['total_nilai_lama'] = 0;
		$params['total_nilai_baru'] = 0;
		foreach ($params['inputan_penetapan'] as $key => $value) {
			// echo '<pre>';var_dump($value);echo '</pre>';die();
			$nilai_lama = empty($value['nilai_lama'])?0:$value['nilai_lama'];
			$nilai_baru = empty($value['nilai_baru'])?0:$value['nilai_baru'];
			
			$nilai_lama = $this->stringKeFloat($nilai_lama);
			$nilai_baru = $this->stringKeFloat($nilai_baru);
			$jumlah = $nilai_lama+$nilai_baru;

			$params['inputan_penetapan'][$key]['nilai_lama'] = $nilai_lama;
			$params['inputan_penetapan'][$key]['nilai_baru'] = $nilai_baru;
			$params['inputan_penetapan'][$key]['jumlah'] = $jumlah;

			$params['total_nilai_lama'] = $params['total_nilai_lama'] + $nilai_lama;
			$params['total_nilai_baru'] = $params['total_nilai_baru'] + $nilai_baru;
		}
		$params['total_jumlah'] = $params['total_nilai_lama'] + $params['total_nilai_baru'];
		$params['tgl_sk'] = $this->input->post("tgl_sk");
		$params['pegawai_sk'] = $this->input->post("pegawai_sk");
		$params['file_sk'] = '';

		if (!empty($_FILES['file_sk']['tmp_name'])) {
			$data_server = getSettingFileSharingServer('sk_angka_kredit');
			if ($data_server) {
				$file = $_FILES['file_sk'];
				$tmp_file = $file['tmp_name'];
				$file_type = $this->getFileType($file['name']);
				$uniq = uniqid();
				$params['file_sk'] =  $uniq. '.' . $file_type;

				$put_file = sendToFTP($data_server['SFSSERV_LOKASI_SERVER'], $data_server['SFSSERV_USERNAME'], $data_server['SFSSERV_PASSWORD'], $data_server['SFSSERV_PORT'], $data_server['SFSSERV_FOLDER'], $params['file_sk'], $tmp_file, FALSE, FALSE, FALSE);
				if (!$put_file['status']) {
					$response['msg'] = $put_file['message'];

					echo json_encode($response);
					return FALSE;
				}
			} else {
				$response['msg'] = 'Pengaturan FTP tidak ditemukan. Proses simpan BATAL DILAKUKAN!';

				echo json_encode($response);
				return FALSE;
			}
		}

		if(!empty($params['id_penetapan_angka_kredit'])){
			$param_penetapan = array('id'=>$params['id_penetapan_angka_kredit']);
			$data_penetapan = $this->trans_penetapan_angka_kredit_model->get($param_penetapan);
			if(!$data_penetapan){
				$response['msg']='Data penetapan yang akan diubah tidak ditemukan.';
				echo json_encode($response);
				return FALSE;
			}
			$params['id_jabatan'] = $data_penetapan['JABATAN_FUNGSIONAL'];
			$params['id_golongan'] = $data_penetapan['GOLONGAN'];
			$params['id_unit'] = $data_penetapan['MST_UNIT_MSU_KODE_HITUNG'];

		}
		else{
			$data_penetapan = $this->trans_penetapan_angka_kredit_model->getDataPegawai($params['pegawai']);
			if(!$data_penetapan){
				$response['msg']='Data pegawai yang anda pilih tidak ditemukan.';
				echo json_encode($response);
				return FALSE;
			}
			$params['id_jabatan'] = $data_penetapan['JABATAN'];
			$params['id_golongan'] = $data_penetapan['GOLONGAN'];
			$params['id_unit'] = $data_penetapan['UNIT'];
		}
		$data = $this->trans_penetapan_angka_kredit_model->simpanPenetapanAngkaKredit($params);
		if($data){
			$response['status'] = TRUE;
			$response['msg'] = 'Berhasil membuat penetapan.';
			$response['data'] = $data;
		}
		echo json_encode($response);
	}

	function stringKeFloat($nilai){
		$nilai = (string)$nilai;
		$nilai = str_replace(',','.',$nilai);
		$nilai = floatval($nilai);
		return $nilai;
    }

	public function loadNamaPegawai() {
		$response = array(
			'status' => FALSE,
			'results' => array(),
			'msg' => 'Parameter yang dikirim tidak valid.'
		);
		$search = $this->input->post('search');
        $isPnsP3k = $this->input->post("isPnsP3k");
		if (!empty($search)) {
            $param['search'] = $search;
            $param['isPnsP3k'] = $isPnsP3k;
			$data = $this->trans_penetapan_angka_kredit_model->loadNamaPegawai($param);
			if ($data) {
				$response['status'] = TRUE;
				$response['results'] = $data;
				$response['msg'] = '';
			} else {
				$response['msg'] = 'Pegawai tidak ditemukan.';
			}
		}
		echo json_encode($response);		
	}

	public function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
	}

	public function getMediaType($namaFile) {
		$fileType = $this->getFileType($namaFile);
		if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg') {
			$mediaType = "image/$fileType";
		} else {
			$mediaType = "application/$fileType";
		}

		return $mediaType;
	}
}