<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Controller Master Rekening Pegawai
 * Created : 10 Sep 2014
 * Author : Nanank
 */
class Mst_rekening_pegawai extends MY_Controller
{
	/**
	 * The Constructor
	 */
	public function __construct()
	{
		parent::__construct();
		$model = array('master/mst_rekening_pegawai_model');
		$this->load->model( $model );
		$this->menu['top_menu'] = TRUE;
	}

	/**
	 * Index halaman master rekening pegawai
	 * @return Html
	 */
	public function index()
	{
		$m_bank = $this->mst_rekening_pegawai_model->get_data_bank();
		$m_pegawai = $this->mst_rekening_pegawai_model->get_data_pegawai();


		$data = array();
		$data['bank'] = $m_bank;
		$data['pegawai'] = $m_pegawai;
		$this->render('master/mst_rekening_pegawai', $data, $this->menu);
	}

	/**
	 * Get data rekening pegawai
	 * @return Json 	Output berupa Json
	 */
	public function get_rekening_pegawai()
	{
		$response = array('valid'=>false,'data'=>array(),'msg' => 'Data tidak ditemukan');

		if( isset($_POST['keyword']) && trim($_POST['keyword']) != '' )
		{
			$search = true;
			$keyword = trim($_POST['keyword']);
			$rekening = $this->mst_rekening_pegawai_model->get_data_master_rekening( $keyword );	
		}
		else
		{
			$search = false;
			$rekening = $this->mst_rekening_pegawai_model->get_data_master_rekening();
		}		

		$arr = array();
		if( $rekening->num_rows() > 0 )
		{
			foreach($rekening->result() as $row)
			{
				$row->MODE = 'grid';
				if( isset($_POST['mode']) && $_POST['mode'] == 'edit' ){
					$row->MODE = 'edit';
				}
				// if( $row->GELAR_DEPAN && $row->GELAR_BELAKANG ){
				// 	$name = ucwords(strtolower($row->NAMA_PEGAWAI))." ".$row->GELAR_DEPAN." ".$row->GELAR_BELAKANG;
				// }else{
				// 	$name = ucwords(strtolower($row->NAMA_PEGAWAI));
				// }
				//$row->NAMA_PEGAWAI = $name." ~ ".$row->PEGAWAI_ID;
				//$row->NAMA_PEGAWAI = $name;
				$arr[] = $row;
			}

			$response = array('valid'=>true,'data'=>$arr,'search'=>$search,'msg'=>"");
		}
		else
		{
			$msg = ($search)?"Pencarian data dengan nama pegawai <b>\"$keyword\"</b> tidak ditemukan":"Data tidak ditemukan";
			$response = array('valid'=>false,'data'=>array(),'search'=>$search,'msg' => $msg);
		}		

		$json = json_encode($response);
		$this->output->set_content_type('application/json')->set_output( $json );
	}

	public function save_rekening_pegawai()
	{
		header('Content-Type:application/json');
		$response = array();
		if( $this->input->post() )
		{
			$postdata = $this->input->post();
			$this->load->library('form_validation');

			$this->form_validation->set_rules('inputKodePegawai','Nama pegawai','trim|required');
			$this->form_validation->set_rules('inputKodeBank','Nama Bank','trim|required');
			$this->form_validation->set_rules('inputNomorRekening','Nomor Rekening','trim|required');
			$this->form_validation->set_rules('inputNamaPemilikRekening','Nama Pemilik Rekening','trim|required');
			//$this->form_validation->set_rules('inputTglAwal','Tanggal Awal','trim|required');
			//$this->form_validation->set_rules('inputTglAkhir','Tanggal Akhir','trim|required');
			$this->form_validation->set_message('check_tanggal','Tanggal awal tidak boleh lebih besar dari tanggal akhir.');
			$this->form_validation->set_message('required','%s harus diisi.');
			
			$this->form_validation->set_error_delimiters('<div>', '</div>');

			if($this->form_validation->run() === FALSE)
			{
				$response = array("status" => 0, "msg" => validation_errors());
			}else{
				if( !$this->input->post('inputJenisRekGaji') && !$this->input->post('inputJenisRekRemun') && !$this->input->post('inputJenisRekLP') && !$this->input->post('inputJenisRekTaspen') ){
					$response = array("status" => 0, "msg" => "Silahkan pilih jenis rekening");
				}else{
					$checkRekening = $this->mst_rekening_pegawai_model->checkDuplikatRekening($postdata['inputKodePegawai'],$postdata['inputNomorRekening'],$postdata['inputRekeningId'],TRUE);

					if($checkRekening == TRUE){
						$response = array("status" => 0, "msg" => "Data gagal disimpan. Terjadi duplikasi nomor rekening. Nomor rekening <strong>".$postdata['inputNomorRekening']."</strong> sudah digunakan");
						echo json_encode( $response );
						exit;
					}else{

						if( isset($postdata['inputJenisRekGaji']) ){
							$chekGaji 	= $this->mst_rekening_pegawai_model->checkJenisRekening( array("kode_pegawai" => $postdata['inputKodePegawai'], "jenis_rekening" => "gaji", "id" => $postdata['inputRekeningId']) ) -> num_rows();
							if($chekGaji > 0){
								$duplikat[] = '<b style="color:red;">Gaji</b>';
							}
						}
						if( isset($postdata['inputJenisRekRemun']) ){
							$chekRemun  = $this->mst_rekening_pegawai_model->checkJenisRekening( array("kode_pegawai" => $postdata['inputKodePegawai'], "jenis_rekening" => "remun", "id" => $postdata['inputRekeningId']) ) -> num_rows();
							if($chekRemun > 0){
								$duplikat[] = '<b style="color:red;">Remun</b>';
							}
						}
						if( isset($postdata['inputJenisRekLP']) ){
							$chekLp 	= $this->mst_rekening_pegawai_model->checkJenisRekening( array("kode_pegawai" => $postdata['inputKodePegawai'], "jenis_rekening" => "lp", "id" => $postdata['inputRekeningId']) ) -> num_rows();
							if($chekLp > 0){
								$duplikat[] = '<b style="color:red;">Lp</b>';
							}
						}

						if( isset($postdata['inputJenisRekTaspen']) ){
							$chekLp 	= $this->mst_rekening_pegawai_model->checkJenisRekening( array("kode_pegawai" => $postdata['inputKodePegawai'], "jenis_rekening" => "taspen", "id" => $postdata['inputRekeningId']) ) -> num_rows();
							if($chekLp > 0){
								$duplikat[] = '<b style="color:red;">Taspen</b>';
							}
						}

						if( isset($duplikat) ){
							$errorDuplikat = implode(", ", $duplikat);
							$response = array("status" => 0, "msg" => "Data gagal disimpan. Sudah ada jenis rekening " . $errorDuplikat ." untuk pegawai ini. Silahkan non aktifkan data rekening terlebih dahulu jika ingin tetap simpan data");
							echo json_encode( $response );
							exit;
						}

					}

					$result = $this->mst_rekening_pegawai_model->saveRekeningPegawai( $postdata );
					if(@$result){
						$response = array("status" => 1, "msg" => "Data berhasil disimpan");
					}else{
						$response = array("status" => 0, "msg" => "Data gagal disimpan");
					}
				}
			}
		}

		
		echo json_encode( $response );
		exit;
	}

	public function check_jenis_rekening()
	{
		if( !$this->input->post('inputJenisRekGaji') && !$this->input->post('inputJenisRekRemun') && !$this->input->post('inputJenisRekLP')  && !$this->input->post('inputJenisRekTaspen') ){
			$this->form_validation->set_message('check_jenis_rekening','Silahkan Pilih Jenis Rekening');
			return FALSE;
		}
		return TRUE;
	}

	public function check_tanggal_awal()
	{
		$postdata = $this->input->post();
		if( !empty($postdata['inputRekeningId']) ){
			return TRUE;
		}
		$getTanggalAwal = $this->mst_rekening_pegawai_model->getLastTangalAwal( $postdata['inputKodePegawai'] );

		if( FALSE != $getTanggalAwal )
		{
			$strTglAwal = strtotime( $getTanggalAwal );
			$strInputTglAwal = strtotime( dateReverse($postdata['inputTglAwal']) );

			if( $strInputTglAwal < $strTglAwal ){
				list($thn,$bln,$tgl) = explode("-", $getTanggalAwal);
				$this->form_validation->set_message('check_tanggal_awal','Tanggal awal harus lebih besar dari tanggal ' . $tgl."/".$bln."/".$thn);
				return FALSE;
			}
			return TRUE;
		}
	}

	public function check_tanggal()
	{
		$postdata = $this->input->post();
		$inputTglAwal = strtotime( $postdata['inputTglAwal'] );
		$inputTglAkhir = strtotime( $postdata['inputTglAkhir'] );

		if( $inputTglAwal > $inputTglAkhir ){
			return FALSE;
		}
		return TRUE;
	}

	public function check_rekening()
	{
		$inputKodePegawai = $this->input->post('inputKodePegawai');
		$inputKodeBank	= $this->input->post('inputKodeBank');
		$inputNomorRekening = $this->input->post('inputNomorRekening');
		$inputTglAwal = $this->input->post('inputTglAwal');
		$inputTglAkhir = $this->input->post('inputTglAkhir');
		$inputRekeningId = $this->input->post('inputRekeningId');
		$inputJenisRekGaji = $this->input->post('inputJenisRekGaji');
		$inputJenisRekRemun = $this->input->post('inputJenisRekRemun');
		$inputJenisRekLP = $this->input->post('inputJenisRekLP');

		$getJenisRekeningGaji = $this->mst_rekening_pegawai_model->getJenisRekening($inputKodePegawai,"GAJI", " = " . $inputNomorRekening);
		$getJenisRekeningRemun = $this->mst_rekening_pegawai_model->getJenisRekening($inputKodePegawai,"REMUN", " = " . $inputNomorRekening);
		$getJenisRekeningLP = $this->mst_rekening_pegawai_model->getJenisRekening($inputKodePegawai,"LP", " = " . $inputNomorRekening);



		$nomorRekening = "";
		$foundGaji = FALSE;
		if( $getJenisRekeningGaji != FALSE ){
			$foundGaji = TRUE;
			foreach($getJenisRekeningGaji as $gaji){
				if($gaji->NOREK == $inputNomorRekening){
					$nomorRekening = $gaji->NOREK;
					break;
				}
			}
		}

		$foundRemun = FALSE;
		if( $getJenisRekeningRemun != FALSE ){
			$foundRemun = TRUE;
			foreach($getJenisRekeningRemun as $remun){
				if($remun->NOREK == $inputNomorRekening){
					$nomorRekening = $remun->NOREK;
					break;
				}
			}
		}

		$foundLP = FALSE;
		if( $getJenisRekeningLP != FALSE ){
			$foundLP = TRUE;
			foreach($getJenisRekeningLP as $LP){
				if($LP->NOREK == $inputNomorRekening){
					$nomorRekening = $LP->NOREK;
					break;
				}
			}
		}

		# Belum ada rekening yang sama yang digunakan untuk GAJI, REMUN dan LP / Sudah ada rekening lain
		if( !$foundGaji && !$foundRemun && !$foundLP )
		{
			$haveRekening = $this->mst_rekening_pegawai_model->isHaveRekening( $inputKodePegawai );
			# Sudah punya data rekening
			if( $haveRekening )
			{
				
			}
			else
			{
				return TRUE;
			}
			pr( $foundGaji, FALSE);
		}
		else
		{
			if( $foundGaji )
			{

			}


			pr($getJenisRekeningGaji, FALSE);
			pr($getJenisRekeningRemun, FALSE);
			pr($getJenisRekeningLP, FALSE);
		}

		

		// echo $foundGaji . "<br>";
		// echo $foundRemun . "<br>";
		// echo $foundLP . "<br>";
		exit;

		// $checkRekening = $this->mst_rekening_pegawai_model->checkDuplikatRekening($inputKodePegawai,$inputNomorRekening, $inputKodeBank, $inputRekeningId);
		// if( !$checkRekening ){
		// 	$this->form_validation->set_message('check_rekening','Gagal simpan data. Terjadi duplikasi rekening. Nomor rekening untuk pegawai ini sudah ada.');
		// 	return FALSE;
		// }else{
		// 	if( $inputJenisRekGaji != '' ){
		// 		$cekGaji = $this->mst_rekening_pegawai_model->checkDuplikatJenisRekening($inputKodePegawai,'GAJI',$inputRekeningId) -> num_rows();
		// 		if($cekGaji > 0){
		// 			$error[] = "<strong>Gaji</strong>";
		// 		}
		// 	}
		// 	if( $inputJenisRekRemun != '' ){
		// 		$cekRemun = $this->mst_rekening_pegawai_model->checkDuplikatJenisRekening($inputKodePegawai,'REMUN',$inputRekeningId) -> num_rows();
		// 		if($cekRemun > 0){
		// 			$error[] = "<strong>Remun</strong>";
		// 		}
		// 	}
		// 	if( $inputJenisRekLP != '' ){
		// 		$cekLp = $this->mst_rekening_pegawai_model->checkDuplikatJenisRekening($inputKodePegawai,'LP',$inputRekeningId) -> num_rows();
		// 		if($cekLp > 0){
		// 			$error[] = "<strong>LP</strong>";
		// 		}
		// 	}

		// 	if( isset($error) ){
		// 		$msg = "Duplikasi jenis rekening " . implode(", ", $error). " untuk pegawai ini. Silahkan pilih rekening lain";
		// 		$this->form_validation->set_message('check_rekening',$msg);
		// 		return FALSE;
		// 	}
		// }
		return TRUE;
	}

	/**
	 * Simpan perubahan data / penambahan data baru
	 * @return [type] [description]
	 */
	public function save_rekening_pegawai2()
	{
		header('Content-Type: application/json');
		$response = array('status'=>0,'msg'=>'Operasi gagal','refresh'=>0);
		/**
		 * If POST is available
		 */

		if( isset($_POST) )
		{
			$keyword = ( trim($_POST['keyword']) != '' )? $_POST['keyword'] : '';

			foreach((array)$_POST['post'] as $row )
			{
				if( isset($row['MODE']) )
				{
					/**
					 * Mode tambah data baru
					 */
					if( $row['MODE'] == 'new' )
					{	

						/**
						 * Cek semua cell apakah kosong atau tidak, jika kosong -> abort
						 */
						if( trim($row['PEGAWAI_ID']) == '' or trim($row['BANK_ID']) == '' or trim($row['NOMOR_REKENING']) == '' or trim($row['NAMA_PEMILIK']) == '' or trim($row['TANGGAL_AWAL']) == '' or trim($row['TANGGAL_AKHIR']) == '' )
						{
							$response = array('status'=>0,'msg'=>'Semua data harus diisi','refresh'=>0,'keyword'=>$keyword);
							echo json_encode( $response );
							exit();						
						}

						/**
						 * Cek format tanggal awal atau tanggal akhir sudah benar atau belum
						 */
						if( !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['TANGGAL_AWAL']) or 
							!preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['TANGGAL_AKHIR']) ) 
						{	
	
							$response = array(
											'status'=>0,
											'msg'=>'Format Tanggal Awal atau Tanggal Akhir tidak benar',
											'refresh'=>0,
											'keyword'=>$keyword
											);
							echo json_encode( $response );
							exit();
						}

						// $checkTglAkhir = $this->mst_rekening_pegawai_model->getLastTglAKhir( $row['PEGAWAI_ID'] );
						// if( $checkTglAkhir )
						// {
						// 	if( strtotime( $checkTglAkhir ) > strtotime( $row['TANGGAL_AWAL'] ) )
						// 	{
						// 		$response = array(
						// 					'status'=>0,
						// 					'msg'=>'Tanggal awal rekening tidak boleh lebih kecil dari tanggal akhir rekening sebelumnya.',
						// 					'refresh'=>0,
						// 					'keyword'=>$keyword
						// 		);
						// 		echo json_encode( $response );
						// 		exit();
						// 	}
						// }

						$check = $this->mst_rekening_pegawai_model->is_available_rekening($row['PEGAWAI_ID'],$row['BANK_ID'],$row['NOMOR_REKENING'],$row['TANGGAL_AWAL'],$row['TANGGAL_AKHIR']);
						if( $check )
						{
							$response = array(
											'status'=>2,
											'msg'=>'Terjadi duplikasi data. Data tidak disimpan. Silahkan cek ulang kembali data yang anda inputkan',
											'refresh'=>0,
											'keyword'=>$keyword
											);
							echo json_encode( $response );
							exit();
						}

						// $jenisRekening = array('GAJI','REMUN','LP');
						// foreach($jenisRekening as $jenisRek)
						// {
						// 	$errorDuplikatRekening = $this->mst_rekening_pegawai_model->isDuplikatJenisRekening($row['PEGAWAI_ID'], $jenisRek, $row['REKENING_ID']);
						// 	if($errorDuplikatRekening){
						// 		$msgDuplikatJenisRekening[] = "Duplikasi jenis rekening untuk rekening ".$jenisRek;
						// 	}
						// }

						// if( isset($msgDuplikatJenisRekening) ){
						// 	$msg = implode("<br>", $msgDuplikatJenisRekening);
						// 	$response = array(
						// 					'status'=>2,
						// 					'msg'=> $msg,
						// 					'refresh'=>0,
						// 					'keyword'=>$keyword
						// 					);
						// 	echo json_encode( $response );
						// 	exit();
						// }


						# Do insert
						$insert_id = $this->_create_rekening_pegawai( $row );
						if( $insert_id )
						{
							$this->mst_rekening_pegawai_model->updateLastTanggalAwal( $row['PEGAWAI_ID'], $insert_id, $row['TANGGAL_AWAL'] );
							$response = array('status' => 1,'msg' => 'Berhasil tambah data baru','refresh' => 1,'keyword'=>$keyword);
						}
						else
						{
							$response = array('status' => 0,'msg' => 'Gagal tambah data baru','refresh' => 0,'keyword'=>$keyword);
						}
					}
					elseif( $row['MODE'] == 'edit' && (isset($row['EDITED']) && $row['EDITED'] == 1) )
					{


						/**
						 * Validasi Nama pemilik rekening
						 */
						if( !$row['NAMA_PEMILIK'] )
						{
							$response = array('status' => 0,'msg' => 'Nama pemilik rekening tidak boleh kosong','refresh' => 0,'keyword'=>$keyword);
							echo json_encode( $response );
							exit();
						}

						/**
						 * Cek format tanggal
						 */
						if( !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['TANGGAL_AWAL']) or 
							!preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['TANGGAL_AKHIR']) ) 
						{
							$response = array(
											'status' => 0,
											'msg' => 'Format Tanggal Awal atau Tanggal Akhir tidak benar',
											'refresh' => 0,
											'keyword'=>$keyword
											);
							echo json_encode( $response );
							exit();
						}

						$check = $this->mst_rekening_pegawai_model->is_available_rekening($row['PEGAWAI_ID'],$row['BANK_ID'],$row['NOMOR_REKENING'],$row['TANGGAL_AWAL'],$row['TANGGAL_AKHIR'],$row['REKENING_ID']);
						if( $check )
						{
							$response = array(
											'status'=>0,
											'msg'=>'Terjadi duplikasi data rekening. Data tidak disimpan. Silahkan cek kembali',
											'refresh'=>1,
											'keyword'=>$keyword
											);
							echo json_encode( $response );
							exit();
						}

						# Do update
						$kode = $row['REKENING_ID'];
						$update = $this->_update_rekening_pegawai($row,$kode);

						if( $update )
						{
							$response = array('status' => 1,'msg' => 'Data berhasil diubah','refresh' => 1,'keyword'=>$keyword);
						}
						else
						{
							$response = array('status' => 0,'msg' => 'Data gagal diubah','refresh' => 0,'keyword'=>$keyword);
						}
					}

				}
			}
		}

		echo json_encode( $response );
		exit();
	}

	/**
	 * Ubah data rekening pegawai
	 * @param  Array $row  Array data pegawai
	 * @param  Integer $kode ID pegawai yg akan diubah
	 * @return Boolean 
	 */
	public function _update_rekening_pegawai( $row, $kode )
	{
		$tglAwal  = str_replace("-","/",$row['TANGGAL_AWAL'])." 23:59:59";
		$tglAkhir = str_replace("-","/",$row['TANGGAL_AKHIR'])." 23:59:59";
		$gaji = (!empty($row['GAJI'])) ? $row['GAJI'] : 0;
		$remun = (!empty($row['REMUN'])) ? $row['REMUN'] : 0;
		$lp = (!empty($row['LP'])) ? $row['LP'] : 0;

		$data['MREKPEG_JNS_REKENING']	= $gaji."|".$remun."|".$lp;
		$data['MREKPEG_ISAKTIF']		= (int)$row['AKTIF'];
		$data['MREKPEG_NAMA_PEMILIK'] 	= $row['NAMA_PEMILIK'];
		$data['MREKPEG_TGL_AWAL'] 		= "TO_DATE('$tglAwal','dd/mm/yyyy hh24:mi:ss')";
		$data['MREKPEG_TGL_AKHIR'] 		= "TO_DATE('$tglAkhir','dd/mm/yyyy hh24:mi:ss')";

		return $this->mst_rekening_pegawai_model->update_rekening_pegawai( $data, $kode );

	}

	/**
	 * Tambah data rekening pegawai
	 * @param  Array $row Array data pegawai
	 * @return Boolean
	 */
	public function _create_rekening_pegawai( $row )
	{
		$tglAwal  = str_replace("-","/",$row['TANGGAL_AWAL'])." 23:59:59";
		$tglAkhir = str_replace("-","/",$row['TANGGAL_AKHIR'])." 23:59:59";
		$gaji = (!empty($row['GAJI'])) ? $row['GAJI'] : 0;
		$remun = (!empty($row['REMUN'])) ? $row['REMUN'] : 0;
		$lp = (!empty($row['LP'])) ? $row['LP'] : 0;

		$data['MREKPEG_JNS_REKENING']	= $gaji."|".$remun."|".$lp;
		$data['MREKPEG_ISAKTIF']		= (int)$row['AKTIF'];
		$data['MREKPEG_NOREK'] 			= $row['NOMOR_REKENING'];
		$data['MST_BANK_MBA_KODE'] 		= $row['BANK_ID'];
		$data['MREKPEG_NAMA_PEMILIK'] 	= $row['NAMA_PEMILIK'];
		$data['MST_PEGAWAI_MPG_KODE'] 	= $row['PEGAWAI_ID'];
		$data['MREKPEG_TGL_AWAL'] 		= "TO_DATE('$tglAwal','dd/mm/yyyy hh24:mi:ss')";
		$data['MREKPEG_TGL_AKHIR'] 		= "TO_DATE('$tglAkhir','dd/mm/yyyy hh24:mi:ss')";

		return $this->mst_rekening_pegawai_model->create_rekening_pegawai( $data );
	}

	public function export_excel()
	{
		$count = 5;
		$outputArray = array();
		$keyword = $this->input->get('keyword');
		$dataLaporan = $this->mst_rekening_pegawai_model->get_export_master_rekening( $keyword );

		if( $dataLaporan->num_rows() > 0 )
		{
			foreach($dataLaporan->result() as $row)
			{

				$outputArray[] = array(
					'KODE_PEGAWAI' => $row->PEGAWAI_ID,
					'NAMA_PEGAWAI' => $row->NAMA_LENGKAP_PEGAWAI,
					'NIP_PEGAWAI' => " " .$row->NIP_PEGAWAI. " ",
					'NAMA_BANK' => $row->NAMA_BANK,
					'NOMOR_REKENING' => " " .$row->NOMOR_REKENING. " ",
					'IS_GAJI' => " " .$row->GAJI. " ",
					'IS_REMUN' => " " .$row->REMUN. " ",
					'IS_LP' => " " .$row->LP. " ",
					'NAMA_PEMILIK_REKENING' => $row->NAMA_PEMILIK,
					'TANGGAL_AWAL' => $row->TANGGAL_AWAL,
					'TANGGAL_AKHIR' => $row->TANGGAL_AKHIR
				);
				$count++;
			}
		}

		$this->load->library('excel');
		$styleArray = array(
			'borders' => array(
				'allborders' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN
				)
			)
		);

		$header = array(
			'KODE PEGAWAI',
			'NAMA PEGAWAI',
			'NIP',
			'NAMA BANK',
			'NOMOR REKENING',
			'REKENING GAJI',
			'REKENING REMUN',
			'REKENING LP',
			'NAMA PEMILIK REKENING',
			'TANGGAL AWAL',
			'TANGGAL AKHIR'
		);

		$filename = "DATA_REKENING_PEGAWAI.xls";
		$rangeBorder = 'A5:' . 'K' . ($count);

		$this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$this->excel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);

		$this->excel->getActiveSheet()->setCellValue('A2', 'DATA REKENING PEGAWAI');
		$this->excel->getActiveSheet()->setCellValue('A3', 'PER TANGGAL : ' . date('d/m/Y') );

		$this->excel->getActiveSheet()->getStyle('A2:K2')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A3:K3')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle('A5:K5')->getFont()->setBold(true);
		$this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);

		$rowStartFooter = ($count + 3);
		$this->excel->getActiveSheet()->setCellValue('K'.$rowStartFooter, 'Yogyakarta, '.date('d-m-Y'));
		$this->excel->getActiveSheet()->setCellValue('K'.($rowStartFooter+1), 'Petugas');
		$this->excel->getActiveSheet()->setCellValue('K'.($rowStartFooter+5), $this->session->userdata('username'));

		$this->excel->getActiveSheet()->fromArray($header, NULL, 'A5');
		$this->excel->getActiveSheet()->fromArray($outputArray, NULL, 'A6');

		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');
		exit;
	}

	public function validate_jenis_rekening()
	{
		$response = array("status" => 0, "msg" => "");
		$post = $this->input->post();
		if( $post['pid'] && $post['norek'] && $post['jenis'] )
		{
			$query = $this->mst_rekening_pegawai_model->checkDuplikatJenisRekening($post['pid'],$post['jenis'],$post['norek'],$post['rid']);
			if( $query->num_rows() > 0 ){	
				$response = array("status" => 1, "msg" => "Sudah ada rekening dengan jenis rekening " . $post['jenis']);
			}
		}
		echo json_encode($response);
		die;
	}

	public function check_duplikat_jenis_rekening()
	{

		header('Content-Type:application/json');
		$kodePegawai = $this->input->post('kodePegawai');
		$jenisRekening = $this->input->post('jenisRekening');
		$rekeningId = $this->input->post('rekid');
		$tglAwal = $this->input->post('tglawal');

		if( is_array($jenisRekening) )
		{
			$returnMsg = array();
			foreach($jenisRekening as $rek)
			{
				$isDuplikat = $this->mst_rekening_pegawai_model->isDuplikatJenisRekening($kodePegawai, $rek, $tglAwal, $rekeningId);
				if( $isDuplikat->num_rows() > 0 ){
					$dataPegawai = $isDuplikat->row();
					$returnMsg[] = strtoupper($rek);
				}
			}

			if( !empty($returnMsg) )
			{
				$msg = "Duplikasi jenis rekening " . implode(", ", $returnMsg) . ". Jenis rekening untuk pegawai ini sudah ada";
				$response = array(
					"status" => 0, 
					"msg" => $msg
				);
			}

		}
		else
		{
			$isDuplikat = $this->mst_rekening_pegawai_model->isDuplikatJenisRekening($kodePegawai, $jenisRekening, $tglAwal,  $rekeningId);
			if( $isDuplikat->num_rows() > 0 ){
				$dataPegawai = $isDuplikat->row();
				$response = array(
					"status" => 0, 
					"msg" => "Duplikasi jenis rekening <b>" .strtoupper($jenisRekening). "</b> untuk pegawai <b>" .$dataPegawai->NAMA_LENGKAP_PEGAWAI. "</b>. Jenis rekening " .strtoupper($jenisRekening). " sudah ada."
				);
			}else{
				$response = array("status" => 1, "msg" => "All Oke");
			}
		}

		//$this->output->set_content_type('application/json')->set_output( $response );
		echo json_encode($response);
		exit;
	}

	public function load_detail_rekening()
	{
		$result = array("status" => 0, "data" => array());
		if( $this->input->post('id') )
		{
			$id = $this->input->post('id');
			$dataRekening = $this->mst_rekening_pegawai_model->getDetailRekening( $id );
			if($dataRekening->num_rows() > 0){
				$row = $dataRekening->row();
				$result = array("status" => 1, "data" => $row);
			}
		}

		header('Content-Type:application/json');
		echo json_encode($result);
		exit;
	}

	public function import_rekening()
	{
		header('Content-Type:application/json');
		$this->load->library('form_validation');
		$this->form_validation->set_rules('inputDefaultTglAwal','Default Tanggal Awal','trim|required');
		$this->form_validation->set_rules('inputDefaultTglAkhir','Default Tanggal Akhir','trim|required');
		if($this->form_validation->run() === FALSE)
		{
			$message = validation_errors('<div>','</div>');
			$response = array(
				"status" => 0,
				"message" => $message
			);
		}
		else
		{
			$startDate 	= $this->input->post('inputDefaultTglAwal');
			$endDate 	= $this->input->post('inputDefaultTglAkhir');

			if( strtotime($startDate) > strtotime($endDate) )
			{
				$response = array(
					"status" => 0,
					"message" => "Default tanggal awal tidak boleh lebih besar dari tanggal akhir"
				);
			}
			else
			{
				
				$config['upload_path']          = FCPATH . 'uploads/';
				$config['allowed_types']        = 'xls|xlsx|csv';
				$config['encrypt_name']			= TRUE;
				$this->load->library('upload', $config);

				if( $this->upload->do_upload('inputDefaultFileExcel') )
				{
					$fileinfo = $this->upload->data();
					require_once APPPATH . "libraries/ExcelReader.php";
					$Reader = new SpreadsheetReader( $fileinfo['full_path'] );


					$excellResult = array();
					foreach( $Reader as $i => $Row )
					{
						if( $i != 0 )
						{
							$excellResult[] = array(
								"inputStatusAktif" => 1,
								"inputJenisRekGaji" => 1,
								"inputJenisRekRemun" => 1,
								"inputJenisRekLP" => 1,
								"inputNomorRekening" => $Row[3],
								"inputKodeBank" => str_pad($Row[2],2,'0',STR_PAD_LEFT),
								"inputNamaPemilikRekening" => $Row[4],
								"inputKodePegawai" => $Row[0],
								"inputTglAwal" => $startDate,
								"inputTglAkhir" => $endDate
							);
						}

					}

					//pr($excellResult);

					$success = array();
					$failed = array();
					$available_rekening = array();
					foreach($excellResult as $data)
					{
						if( !empty($data['inputKodePegawai']) )
						{
							$checking = $this->mst_rekening_pegawai_model->checkKodePegawai( $data['inputKodePegawai'] );
							if( $checking <= 0 )
							{
								$this->mst_rekening_pegawai_model->updateLastRekening( $data['inputKodePegawai'], $data['inputKodeBank'], $data['inputNomorRekening'],$data['inputTglAwal'] );
								$saveData = $this->mst_rekening_pegawai_model->saveRekeningPegawai( $data, "import" );
								if($saveData ){
									$success[] = "Sukses " . $data['inputNamaPemilikRekening'];
									
								}else{
									$failed[] = "Failed save rekening " . $data['inputNamaPemilikRekening'];
								}
							}
							else
							{
								$available_rekening[] = $data['inputKodePegawai'];
							}
						}
					}
					
					@unlink( $fileinfo['full_path'] );

					$message = "";
					if( count($failed) > 0 ){
						$message = count($failed) . " data gagal disimpan karena duplikat";
					}

					if( count($available_rekening) > 0 ){
						$message = "Terdapat <b>" . count($available_rekening) . "</b> data yang tidak tersimpan karena data rekening sudah ada";
					}

					$response = array(
						"status" => 1,
						"message" => "Rekening pegawai berhasil disimpan. " . $message,
						"success" => count($success),
						"failed" => count($failed),
						"duplicate" => $available_rekening
					);
				}
				else
				{
					$response = array(
						"status" => 0,
						"message" => $this->upload->display_errors()
					);
				}
			}
		}

		echo json_encode( $response );
		exit;
	}

	public function download_sample()
	{
		$fileName = FCPATH . "assets/files/Contoh_Format_Excel_Import_Rekening_Pegawai.xlsx";
		$this->load->helper("download");
		force_download($fileName, NULL);
		exit;
	}
}
