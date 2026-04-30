<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Controller Master fasilitas pegawai
 * nanank
 */
class Mst_fasilitas_pegawai extends MY_Controller
{
	/**
	 * Konstruktor
	 */
	public function __construct(){
		parent::__construct();
		$this->menu['top_menu'] = TRUE;
		$this->load->model('master/mst_fasilitas_pegawai_model');
	}

	/**
	 * Halaman index
	 * @return html
	 */
	public function index()
	{
		$m_caraBayar = $this->mst_fasilitas_pegawai_model->getCaraBayar();
		$m_jenisPegawai = $this->mst_fasilitas_pegawai_model->getJenisPegawai();
		$m_hubunganPeserta = $this->mst_fasilitas_pegawai_model->getHubunganPeserta();
		$m_golonganPegawai = $this->mst_fasilitas_pegawai_model->getGolonganPegawai();
		$m_refKelas = $this->mst_fasilitas_pegawai_model->getKelas();

		#Mapping cara bayar object to array
		foreach($m_caraBayar->result() as $row){
			$o_caraBayar[$row->RCB_NAMA] = $row->RCB_KODE;
			$r_caraBayar[] = $row->RCB_NAMA;
		}

		#Mapping jenis pegawai object to array
		foreach($m_jenisPegawai->result() as $row){
			$o_jenisPegawai[$row->RJPG_NAMA] = $row->RJPG_KODE;
			$r_jenisPegawai[] = $row->RJPG_NAMA;
		}

		#Mapping hubungan peserta object to array
		foreach ($m_hubunganPeserta->result() as $row) {
			$o_hubunganPeserta[$row->RHPST_NAMA] = $row->RHPST_KODE;
			$r_hubunganPeserta[] = $row->RHPST_NAMA;
		}

		#Mapping data golongan pegawai object to array
		foreach($m_golonganPegawai->result() as $row)
		{
			if( $row->RGPG_KODE != '00' ){
				$row->RGPG_NAMA = 'Golongan '.$row->RGPG_NAMA;
			}
			$o_golonganPegawai[$row->RGPG_NAMA] = $row->RGPG_KODE;
			$r_golonganPegawai[] = $row->RGPG_NAMA;
		}

		#Mapping data kelas
		foreach($m_refKelas->result() as $row)
		{
			$o_refKelas[$row->RKLS_NAMA] = $row->RKLS_KODE;
			$r_refKelas[] = $row->RKLS_NAMA;
		}

		$data = array();
		$data['o_caraBayar'] = json_encode($o_caraBayar);
		$data['r_caraBayar'] = json_encode($r_caraBayar);
		$data['o_jenisPegawai'] = json_encode($o_jenisPegawai);
		$data['r_jenisPegawai'] = json_encode($r_jenisPegawai);
		$data['o_hubunganPeserta'] = json_encode($o_hubunganPeserta);
		$data['r_hubunganPeserta'] = json_encode($r_hubunganPeserta);
		$data['o_golonganPegawai'] = json_encode($o_golonganPegawai);
		$data['r_golonganPegawai'] = json_encode($r_golonganPegawai);
		$data['o_refKelas'] = json_encode($o_refKelas);
		$data['r_refKelas'] = json_encode($r_refKelas);
		$this->render('master/mst_fasilitas_pegawai', $data, $this->menu);
	}

	/**
	 * Load data json fasilitas pegawai
	 * @return (json)
	 */
	public function getMasterFasilitasPegawai()
	{

		$response['data'] = array();
		$response['valid'] = false;

		$keyword = "";
		if( isset($_POST['keyword']) && !empty($_POST['keyword']) ){
			$keyword = trim($_POST['keyword']);
		}

		$data = array();
		$run = $this->mst_fasilitas_pegawai_model->getDataDispensasiFasilitasPegawai( $keyword );

		if( isset($_POST['mode']) && $_POST['mode'] == 'new' ){
			$data[] = $this->addNewRow();
		}

		if( $run )
		{
			foreach($run->result() as $row)
			{
				$row->MODE = 'grid';
				if( $row->RGPG_KODE != '00' ){
					$row->RGPG_NAMA = 'Golongan '.$row->RGPG_NAMA;
				}

				if( isset($_POST['mode']) && $_POST['mode'] == 'edit' ){
					$row->MODE = trim($_POST['mode']);
				}

				$data[] = $row;
			}	
			$response['data'] = $data;
			$response['valid'] = true;
		}


		$json = json_encode($response);
		$this->output->set_content_type('application/json')->set_output( $json );		
	}

	/**
	 * Method add row object
	 */
	public function addNewRow()
	{
		$row = new stdClass();
		$row->RCB_NAMA = null;
		$row->RJPG_NAMA = null;
		$row->RHPST_NAMA = null;
		$row->RGPG_NAMA = null;
		$row->RKLS_NAMA = null;
		$row->MDFAS_TGL_AWAL = 0;
		$row->MDFAS_TGL_AKHIR = 0;
		$row->MDFAS_PROSENTASE = 0;
		$row->MODE = 'new';
		return $row;
	}

	/**
	 * Simpan tambah / ubah data
	 * @return (json)
	 */
	public function saveFasilitasPegawai()
	{
		$response['status'] = 0;
		$response['msg'] = "Operasi gagal";
		$response['refresh'] = 0;

		if( isset($_POST['post']) )
		{
			foreach((array)$_POST['post'] as $row)
			{
				if( isset($row['MODE']) )
				{

					if( $row['MODE'] == 'new' )
					{
						
						if( 
							( !isset($row['RCB_KODE']) or $row['RCB_KODE'] == '' ) or
							( !isset($row['RJPG_KODE']) or $row['RJPG_KODE'] == '' ) or 
							( !isset($row['RHPST_KODE']) or $row['RHPST_KODE'] == '' ) or 
							( !isset($row['RGPG_KODE']) or $row['RGPG_KODE'] == '' ) or 
							( !isset($row['RKLS_KODE']) or $row['RKLS_KODE'] == '')
						  )
						{
							$response['status'] = 0;
							$response['msg'] = "Cara bayar, Jenis pegawai, Hubungan peserta, Golongan peserta, Kelas perawatan tidak boleh kosong";
							$response['refresh'] = 0;

							header('Content-Type: application/json');
							echo json_encode( $response );
							exit();
						}

						if( !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MDFAS_TGL_AWAL']) or 
    						!preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MDFAS_TGL_AKHIR']) ) 
	    				{

							$response['status'] = 0;
							$response['msg'] = "Silahkan masukkan Format tanggal untuk Tanggal Awal dan Tanggal Akhir dengan benar";
							$response['refresh'] = 0;

							header('Content-Type: application/json');
							echo json_encode( $response );
							exit();

						}

						$tglAwal = str_replace("-","/",$row['MDFAS_TGL_AWAL'])." 23:59:59";
						$tglAkhir = str_replace("-","/",$row['MDFAS_TGL_AKHIR'])." 23:59:59";

						$data['REF_CARA_BAYAR_RCB_KODE'] 		= $row['RCB_KODE'];
						$data['REF_JENIS_PEGAWAI_RJPG_KODE'] 	= $row['RJPG_KODE'];
						$data['REF_HUB_PST_RHPST_KODE'] 		= $row['RHPST_KODE'];
						$data['REF_GOLONGAN_PEGAWAI_RGPG_KODE'] = $row['RGPG_KODE'];
						$data['REF_KELAS_RKLS_KODE'] 			= $row['RKLS_KODE'];
						$data['MDFAS_TGL_AWAL']					= "TO_DATE('$tglAwal','dd/mm/yyyy hh24:mi:ss')";
						$data['MDFAS_TGL_AKHIR']				= "TO_DATE('$tglAkhir','dd/mm/yyyy hh24:mi:ss')";
						$data['MDFAS_PROSENTASE']				= $row['MDFAS_PROSENTASE'];

						$create = $this->mst_fasilitas_pegawai_model->createNewData( $data );
						if( $create )
						{
							$response['status'] = 1;
							$response['msg'] 	= "Data berhasil disimpan";
							$response['refresh'] = 1;
						}
						else
						{
							$response['status'] = 0;
							$response['msg'] 	= "Data gagal disimpan";
							$response['refresh'] = 0;
						}
					}
					elseif( $row['MODE'] == 'edit' && (isset($row['DO_EDIT']) && $row['DO_EDIT'] == 1) )
					{
		
						if( !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MDFAS_TGL_AWAL']) or 
    						!preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MDFAS_TGL_AKHIR']) ) 
	    				{

							$response['status'] = 0;
							$response['msg'] = "Silahkan masukkan Format tanggal untuk Tanggal Awal dan Tanggal Akhir dengan benar";
							$response['refresh'] = 0;

							header('Content-Type: application/json');
							echo json_encode( $response );
							exit();
						}

						$tglAwal = str_replace("-","/",$row['MDFAS_TGL_AWAL'])." 23:59:59";
						$tglAkhir = str_replace("-","/",$row['MDFAS_TGL_AKHIR'])." 23:59:59";

						$data['MDFAS_TGL_AWAL']					= "TO_DATE('$tglAwal','dd/mm/yyyy hh24:mi:ss')";
						$data['MDFAS_TGL_AKHIR']				= "TO_DATE('$tglAkhir','dd/mm/yyyy hh24:mi:ss')";
						$data['MDFAS_PROSENTASE']				= empty($row['MDFAS_PROSENTASE'])?0:$row['MDFAS_PROSENTASE'];

						$update = $this->mst_fasilitas_pegawai_model->updateData($data,$row['MDFAS_KODE']);
						if( $update )
						{
							$response['status'] = 1;
							$response['msg'] 	= "Data berhasil disimpan";
							$response['refresh'] = 1;
						}
						else
						{
							$response['status'] = 0;
							$response['msg'] 	= "Data gagal disimpan";
							$response['refresh'] = 0;
						}
					}
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode( $response );
		exit();
	}
}