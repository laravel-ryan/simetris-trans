<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Controller master Pelayanan perawatan fasilitas
 * Modified date: 08 Sept 2014
 * Modified by : Nanank
 */
class Mst_plyrwt_fasilitas extends MY_Controller
{
	/**
	 * The constructor
	 */
	public function __construct()
	{
		parent::__construct();
		$model = array('menu_model', 'master/mst_plyrwt_fasilitas_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
	}

	/**
	 * Index halaman
	 * @return (html)
	 */
	public function index()
	{
		$this->menu['active'] = 3;

		$m_caraBayar 			= $this->mst_plyrwt_fasilitas_model->get_kode_cara_bayar();
		$m_kategoriPelayanan 	= $this->mst_plyrwt_fasilitas_model->get_kode_kategori_pelayanan();
		$m_unitInstalasi 		= $this->mst_plyrwt_fasilitas_model->get_kode_unit_instalasi();
		$m_jenisPegawai 		= $this->mst_plyrwt_fasilitas_model->get_kode_jenis_pegawai();
		$m_golonganPegawai 		= $this->mst_plyrwt_fasilitas_model->get_kode_golongan_pegawai();
		$m_hubunganPeserta 		= $this->mst_plyrwt_fasilitas_model->get_kode_hubungan_peserta();
		$m_refKelas 			= $this->mst_plyrwt_fasilitas_model->get_kode_kelas();

		# Mapping data cara bayar
		foreach($m_caraBayar->result() as $caraBayar){
			$o_caraBayar[$caraBayar->RCB_NAMA] = $caraBayar->RCB_KODE;
			$r_caraBayar[] = $caraBayar->RCB_NAMA.' | '.$caraBayar->RCB_KODE;
		}

		# Mapping data Kategori pelayanan
		foreach($m_kategoriPelayanan->result() as $kategoriPelayanan){
			$o_kategoriPelayanan[$kategoriPelayanan->RKPL_NAMA] = $kategoriPelayanan->RKPL_KODE;
			$r_kategoriPelayanan[] = $kategoriPelayanan->RKPL_NAMA;
		}

		# Mapping data unit instalasi
		foreach($m_unitInstalasi->result() as $unitInstalasi){
			$o_unitInstalasi[$unitInstalasi->MINS_NAMA] = $unitInstalasi->MINS_KODE;
			$r_unitInstalasi[] = $unitInstalasi->MINS_NAMA;
		}

		# Mapping data Jenis Pegawai
		foreach($m_jenisPegawai->result() as $jenisPegawai){
			$o_jenisPegawai[$jenisPegawai->RJPG_NAMA] = $jenisPegawai->RJPG_KODE;
			$r_jenisPegawai[] = $jenisPegawai->RJPG_NAMA;
		}

		# Mapping data Golongan pegawai
		foreach($m_golonganPegawai->result() as $golonganPegawai){
			if( $golonganPegawai->RGPG_KODE != '00' ){
				$golonganPegawai->RGPG_NAMA = 'Golongan '.$golonganPegawai->RGPG_NAMA;
			}
			$o_golonganPegawai[$golonganPegawai->RGPG_NAMA] = $golonganPegawai->RGPG_KODE;
			$r_golonganPegawai[] = $golonganPegawai->RGPG_NAMA;
		}

		# Mapping data Golongan Peserta
		foreach($m_hubunganPeserta->result() as $hubunganPeserta){
			$o_hubunganPeserta[$hubunganPeserta->RHPST_NAMA] = $hubunganPeserta->RHPST_KODE;
			$r_hubunganPeserta[] = $hubunganPeserta->RHPST_NAMA;
		}

		# Mapping data referensi kelas
		foreach ($m_refKelas->result() as $kelas) {
			$o_kelas[$kelas->RKLS_NAMA] = $kelas->RKLS_KODE;
			$r_kelas[] = $kelas->RKLS_NAMA;
		}

		$data['var']['o_caraBayar'] 			= json_encode($o_caraBayar);
		$data['var']['r_caraBayar'] 			= json_encode($r_caraBayar);
		$data['var']['o_kategoriPelayanan'] 	= json_encode($o_kategoriPelayanan);
		$data['var']['r_kategoriPelayanan'] 	= json_encode($r_kategoriPelayanan);
		$data['var']['o_unitInstalasi'] 		= json_encode($o_unitInstalasi);
		$data['var']['r_unitInstalasi'] 		= json_encode($r_unitInstalasi);
		$data['var']['o_jenisPegawai'] 			= json_encode($o_jenisPegawai);
		$data['var']['r_jenisPegawai'] 			= json_encode($r_jenisPegawai);
		$data['var']['o_golonganPegawai'] 		= json_encode($o_golonganPegawai);
		$data['var']['r_golonganPegawai'] 		= json_encode($r_golonganPegawai);
		$data['var']['o_hubunganPeserta'] 		= json_encode($o_hubunganPeserta);
		$data['var']['r_hubunganPeserta'] 		= json_encode($r_hubunganPeserta);
		$data['var']['o_kelas'] 				= json_encode($o_kelas);
		$data['var']['r_kelas'] 				= json_encode($r_kelas);

		$this->render('master/mst_plyrwt_fasilitas', $data, $this->menu);
	}

	/**
	 * Load data perawatan fasilitas
	 * @return Json
	 */
	public function loadDataPerawatanFasilitas()
	{
		$response['data'] = array();
		$response['valid'] = false;

		$keyword = "";
		if( isset($_POST['keyword']) && !empty($_POST['keyword']) ){
			$keyword = trim($_POST['keyword']);
		}

		$data = array();
		$run = $this->mst_plyrwt_fasilitas_model->get_mst_plyrwt_fasilitas( $keyword );

		if( $run )
		{
			foreach($run->result() as $row)
			{
				$row->MODE = 'grid';
				if( $row->RGPG_KODE != '00' ){
					$row->RGPG_NAMA = 'Golongan '.$row->RGPG_NAMA;
				}

				if( isset($_POST['mode']) && $_POST['mode'] == 'edit' && $row->MPLYF_KODE !== '' ){
					$row->MODE = 'edit';
				}

				$row->RCB_NAMA = $row->RCB_NAMA.' | '.$row->RCB_KODE;
				#$row->MINS_NAMA = $row->MINS_NAMA.' | '.$row->MINS_KODE;

				$data[] = $row;
			}	
			$response['data'] = $data;
			$response['valid'] = true;
		}

		$json = json_encode($response);
		$this->output->set_content_type('application/json')->set_output( $json );
	}

	/**
	 * Aksi penyimpan data saat proses ubah atau tambah data baru 
	 * @return Json
	 */
	public function savePerawatanFasilitas()
	{		
		header('Content-Type: application/json');
		$response = array('status' => 0,'msg' => 'Operasi gagal','refresh' => 1);

		if( isset($_POST) )
		{
			foreach( (array)$_POST['post'] as $row )
			{
				/**
				 * Mode tambah data baru
				 */
				if( $row['MODE'] === 'new' )
				{
					
					/**
					 * Validate Dropdown
					 */
					if( empty($row['RCB_KODE']) || 
						empty($row['MINS_KODE']) || 
						empty($row['RJPG_KODE']) || 
						empty($row['RGPG_KODE']) ||
						empty($row['RHPST_KODE']) || 
						empty($row['RKLS_KODE']) || 
						empty($row['RKPL_KODE'])
					  )
					{
						$response = array(
											'status' => 0,
											'msg' => 'Cara Bayar, Unit Instalasi, Jenis Pegawai, Golongan Pegawai, Hubungan Peserta, Kelas Fasilitas, Jenis pelayanan tidak boleh kosong',
											'refresh' => 0
										);
						echo json_encode($response);
						exit();
					}

					/**
					 * Validate date
					 */
					if( !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYF_TGL_AWAL']) or 
						!preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYF_TGL_AKHIR']) ) 
    				{
    					$response = array('status' => 0,'msg' => 'Format Tanggal Awal atau Tanggal Akhir tidak benar','refresh' => 0);
    					echo json_encode($response);
						exit();
    				}


    				$tglAwal = str_replace("-","/",$row['MPLYF_TGL_AWAL'])." 23:59:59";
					$tglAkhir = str_replace("-","/",$row['MPLYF_TGL_AKHIR'])." 23:59:59";

					$data['REF_CARA_BAYAR_RCB_KODE'] 		= $row['RCB_KODE'];
					$data['MST_UNIT_INSTALASI_MINS_KODE'] 	= $row['MINS_KODE'];
					$data['REF_KATEGORI_PLY_RKPL_KODE'] 	= $row['RKPL_KODE'];
					$data['REF_JENIS_PEGAWAI_RJPG_KODE'] 	= $row['RJPG_KODE'];
					$data['REF_HUB_PST_RHPST_KODE'] 		= $row['RHPST_KODE'];
					$data['REF_GOLONGAN_PEGAWAI_RGPG_KODE'] = $row['RGPG_KODE'];
					$data['REF_KELAS_RKLS_KODE'] 			= $row['RKLS_KODE'];
					$data['MPLYF_TGL_AWAL'] 				= "TO_DATE('$tglAwal','dd/mm/yyyy hh24:mi:ss')";
					$data['MPLYF_TGL_AKHIR'] 				= "TO_DATE('$tglAkhir','dd/mm/yyyy hh24:mi:ss')";
					$data['MPLYF_PERSEN_JSRS']				= $row['MPLYF_PERSEN_JSRS'];
					$data['MPLYF_PERSEN_JSBHP']				= $row['MPLYF_PERSEN_JSBHP'];
					$data['MPLYF_PERSEN_JSALAT']			= $row['MPLYF_PERSEN_JSALAT'];
					$data['MPLYF_PERSEN_JPPARAMEDIK']		= $row['MPLYF_PERSEN_JPPARAMEDIK'];
					$data['MPLYF_PERSEN_JPOPERATOR']		= $row['MPLYF_PERSEN_JPOPERATOR'];
					$data['MPLYF_PERSEN_JPANESTHESI']		= $row['MPLYF_PERSEN_JPANESTHESI'];

					$create = $this->mst_plyrwt_fasilitas_model->create_mst_plyrwt_fasilitas( $data );
					if( $create )
					{
						$response = array(
							'status' => 1,
							'msg' => 'Berhasil tambah data baru',
							'refresh' => 1
							);
					}
					else
					{
						$response = array(
							'status' => 0,
							'msg' => 'Gagal tambah data baru',
							'refresh' => 0
							);
					}
				}
				elseif( $row['MODE'] === 'edit' && (isset($row['EDITED']) && $row['EDITED'] == 1) )
				{
					$tglAwal = str_replace("-","/",$row['MPLYF_TGL_AWAL'])." 23:59:59";
					$tglAkhir = str_replace("-","/",$row['MPLYF_TGL_AKHIR'])." 23:59:59";

					/**
					 * Validate date
					 */
					if( !preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYF_TGL_AWAL']) or 
						!preg_match("/(\d{2})\-(\d{2})\-(\d{4})$/is", $row['MPLYF_TGL_AKHIR']) ) 
    				{
    					$response = array(
    							'status' => 0,
    							'msg' => 'Format Tanggal Awal atau Tanggal Akhir tidak benar',
    							'refresh' => 0
    						);
    					echo json_encode($response);
						exit();
    				}

    				$data['MPLYF_TGL_AWAL'] 				= "TO_DATE('$tglAwal','dd/mm/yyyy hh24:mi:ss')";
					$data['MPLYF_TGL_AKHIR'] 				= "TO_DATE('$tglAkhir','dd/mm/yyyy hh24:mi:ss')";
					$data['MPLYF_PERSEN_JSRS']				= $row['MPLYF_PERSEN_JSRS'];
					$data['MPLYF_PERSEN_JSBHP']				= $row['MPLYF_PERSEN_JSBHP'];
					$data['MPLYF_PERSEN_JSALAT']			= $row['MPLYF_PERSEN_JSALAT'];
					$data['MPLYF_PERSEN_JPPARAMEDIK']		= $row['MPLYF_PERSEN_JPPARAMEDIK'];
					$data['MPLYF_PERSEN_JPOPERATOR']		= $row['MPLYF_PERSEN_JPOPERATOR'];
					$data['MPLYF_PERSEN_JPANESTHESI']		= $row['MPLYF_PERSEN_JPANESTHESI'];

					$kode = $row['MPLYF_KODE'];
					$update = $this->mst_plyrwt_fasilitas_model->update_mst_plyrwt_fasilitas($data,$kode);
					if( $update )
					{
						$response = array(
							'status' => 1,
							'msg' => 'Berhasil ubah data',
							'refresh' => 1
							);
					}
					else
					{
						$response = array(
							'status' => 0,
							'msg' => 'Gagal ubah data',
							'refresh' => 0
							);
					}
				}
			}
		}


		$json = json_encode($response);
		echo $json;
		exit();
	}
}