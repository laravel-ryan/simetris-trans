<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');
/* ardhitya was here */
class Mst_farmasi extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('pelayanan_irj_helper','all_registrasi_helper'));
		$model = array('referensi/ref_aturan_pakai_model','referensi/set_gudang_barang_medis','referensi/ref_jenis_barang_medis_model','master/mst_farmasi_model','menu_model', 'referensi/ref_sub_farmakologi_model','referensi/ref_kel_barang_medis_model', 'referensi/ref_penyedia_barang_model','referensi/ref_golongan_obat_model','referensi/ref_satuan_barang_model','referensi/ref_kelas_obat_model',
			'referensi/ref_cara_pakai_model','referensi/ref_sediaan_barang_model','master/mst_margin_barang_model','master/mst_pabrik_model','referensi/ref_jenis_terapi_antibiotik');
		$this->load->model($model);
		$this->load->library('form_validation');
		$this->menu['top_menu'] = TRUE;

	}

	public function index() {
		$this->menu['active'] = 3;
		$data['data_barang_medis']='';
		$data['supplier_master'] = '';
		$data['harga_barang']='';
		$userid = $this->session->userdata('userid');
		$usergroups = $this->session->userdata('usergrouplist');
		$is_admin = $this->session->userdata('isadmin');
		if (!$is_admin && in_array(GROUP_ADMIN_FARMASI,$usergroups)) {
			$is_admin = 1;
		}
		$gudang_instalasi = $this->set_gudang_barang_medis->get_gudang_barang_medis_by_userid($userid);
		$data['default_penyedia'] = $gudang_instalasi[0]->REF_PENYEDIA_BARANG_RPBRG_KODE;
		if($gudang_instalasi){
			$gudang_instalasi= (array) $gudang_instalasi[0];
			$data['gudang_instalasi'] = $gudang_instalasi;
		}

		$data['tab_nama_generik'] ='0';

		if($this->uri->segment(4)){
			$kode_barang =$this->uri->segment(4);
			$data_barang_medis = $this->mst_farmasi_model->cariMasterBarangByKode($kode_barang);
			$data['data_barang_medis'] = $data_barang_medis[0];
			$data['supplier_master'] = $this->mst_farmasi_model->get_supplier_masterbykode($kode_barang);
			$data['seting_stok_gudang'] = $this->mst_farmasi_model->get_stok_gudang_seting_by_kode($kode_barang);
			$data['formularium_stok_gudang'] = $this->mst_farmasi_model->get_formularium_seting_by_kode($kode_barang);
			$data['fornas_stok_gudang'] = $this->mst_farmasi_model->get_fornas_seting_by_kode($kode_barang);
			$data['ekatalog_barang'] = $this->mst_farmasi_model->get_ekatalog_seting_by_kode($kode_barang);
			$data['nonregister_barang'] = $this->mst_farmasi_model->get_nonregister_seting_by_kode($kode_barang);
			$data['tab_harga_barang'] = $this->mst_farmasi_model->get_harga_barang_by_kode($kode_barang);
			$data['tab_harga_barang_hot'] = $this->mst_farmasi_model->get_harga_barang_hot_by_kode($kode_barang);
			$data['tab_nama_generik'] = $this->mst_farmasi_model->getNamaGenerikObatByKodeBarang($kode_barang);
			$data['tab_nama_dpho'] = $this->mst_farmasi_model->getNamaDphoObatByKodeBarang($kode_barang);
			$data['tab_isi_obat'] = json_encode($this->mst_farmasi_model->getIsiObat($kode_barang));

			if($data['tab_nama_generik']){
				$data['tab_interaksi_obat'] = json_encode($this->mst_farmasi_model->getDataInteraksiObat($data['tab_nama_generik']));
			}

		}

		$data['penyedia_barang'] = $this->ref_penyedia_barang_model->get_penyedia_barang_by_id($data['default_penyedia'] )->result_array();
		$data['golongan_obat'] = $this->ref_golongan_obat_model->get_golongan_obat()->result_array();
		$data['satuan_barang'] = $this->ref_satuan_barang_model->get_satuan_barang()->result_array();
		$data['sediaan_barang'] = $this->ref_sediaan_barang_model->get_data_sediaan_barang()->result_array();
		$data['satuan_kekuatan'] = $this->ref_satuan_barang_model->get_satuan_kekuatan()->result_array();
		$data['satuan_volume'] = $this->ref_satuan_barang_model->get_satuan_volume()->result_array();

		$data['kelas_obat'] = $this->ref_kelas_obat_model->get_kelas_obat()->result_array();
		$data['sub_farmakologi'] = $this->ref_sub_farmakologi_model->get_sub_farmakologi()->result_array();
		$data['kpl_barang'] = $this->ref_kel_barang_medis_model->get_kel_barang_medis()->result_array();
		$data['jenis_barang'] = $this->ref_jenis_barang_medis_model->get_jenis_barang_medis()->result_array();
		$data['cara_pakai'] = $this->ref_cara_pakai_model->get_cara_pakai()->result_array();
		$data['aturan_pakai'] = $this->ref_aturan_pakai_model->get_aturan_pakai()->result_array();
		$data['data_pabrik'] = $this->mst_pabrik_model->get_pabrik_data()->result_array();
		$data['ref_kelas_terapi'] = $this->mst_farmasi_model->get_ref_terapi();
		$data['ref_asal_pengadaan'] = $this->mst_farmasi_model->get_ref_asal_pengadaan();
		$data['barang_terakhir'] = $this->get_barang_terakhir();
		if (FARMASI_PPN_JUAL_BRG_MEDIS === TRUE) {
			$data['persen_ppn'] = $this->mst_farmasi_model->get_ppn_barang();
		} else {
			$data['persen_ppn'] = 0;
		}
		
		$data['user_id'] = $this->session->userdata('userid') ;
		$data['is_admin'] = $is_admin ;
		$data['fullname'] = $this->session->userdata('fullname') ;
		$this->render('mst_farmasi_view', $data, $this->menu, FALSE);

	}

	function reload_tab_harga_barang($kode_barang){
		echo $this->mst_farmasi_model->get_harga_barang_by_kode($kode_barang);
	}

	function reload_tab_harga_barang_hot($kode_barang){
		echo $this->mst_farmasi_model->get_harga_barang_hot_by_kode($kode_barang);
	}

	function reload_tab_fornas($kode_barang){
		echo  $this->mst_farmasi_model->get_fornas_seting_by_kode($kode_barang);
	}

	function reload_tab_ekatalog($kode_barang){
		echo  $this->mst_farmasi_model->get_ekatalog_seting_by_kode($kode_barang);
	}

	function reload_formularium($kode_barang){
		echo $this->mst_farmasi_model->get_formularium_seting_by_kode($kode_barang);
	}

	public function get_barang_terakhir(){
		$json = $this->uri->segment(4);

		$result = $this->mst_farmasi_model->get_last_product()->result_array();
		if($result){
			if($json=='json'){
				echo json_encode($result[0]);
			}else{
				return $result[0];
			}
		}
	}

	public function search_barang_medis() {
		$inputs = $this->input->post();
		$inputs['q'] = strtolower($inputs['q']);
		$data = $this->mst_farmasi_model->cariMasterBarang($inputs);
		echo json_encode($data);
	}

	public function saveMasterData(){

		/*this fuction DEPRECATED */
		$data_post = $_POST;

		/*generate kode barang */
		$kombinasi_kode = $data_post['penyedia']."-".$data_post['golonganobat']."-".$data_post['kelompokbarang']."-";
		$next_kode_barang = $this->mst_farmasi_model->checkingkodebarang($kombinasi_kode);
		$kombinasi_kode.=$next_kode_barang;
		/* end generate kode barang */

		/*checking next id */
		$next_id = $this->mst_farmasi_model->checkingnextid();
		/*end checking next id */

		/* handling when $kombinasi_kode is empty */
		if(!$kombinasi_kode) return false;
		/*end handling*/


		/* user login id */
		$userid = $this->session->userdata('userid');

		$fields = array(
			':MBMDS_KODE' => $kombinasi_kode,
			':MBMDS_BARCODE' => $kombinasi_kode,
			':REF_PENYD_BRNG_RPBRG_KODE' => $data_post['penyedia'],
			':MBMDS_NAMA_DAGANG' => $data_post['NamaBarang'],
			':MBMDS_IS_KONSINYASI' => $data_post['konsinyasi'],
			':MBMDS_BRG_JADI' => isset($data_post['checkoption']['barangjadi'])?$data_post['checkoption']['barangjadi']:'', 
			':REF_SATUAN_BARANG_RSBRG_KODE' => $data_post['satuanbarang'],
			':REF_SEDIAAN_BR_RBSBRG_KODE' =>isset($data_post['sediaanbarang'])?$data_post['sediaanbarang']:'',
			':MBMDS_NAMA_FORNAS' =>isset($data_post['NamaObatFornas'])?$data_post['NamaObatFornas']:'',
			':MBMDS_NAMA_EKATALOG' => isset($data_post['NamaEkatalog'])?$data_post['NamaEkatalog']:'',
			':MBMDS_NAMA_OBAT' => isset($data_post['NamaObat'])?$data_post['NamaObat']:'' ,
			':MBMDS_KEKUATAN' => isset($data_post['kekuatanObat'])?$data_post['kekuatanObat']:'' ,
			':MBMDS_VOLUME' => isset($data_post['volumeBarang'])?$data_post['volumeBarang']:'' ,
			':REF_SAT_BRG_RSBRG_KODE_VOLUME' => isset($data_post['satuanVolume'])?$data_post['satuanVolume']:'' ,
			':REF_KELAS_OBAT_RKOBT_KODE' => $data_post['kelasobat'],
			':REF_KEL_BRNG_MDS_RKBRGM_KODE' => $data_post['kelompokbarang'],
			':REF_GOLONGAN_OBAT_RGOBT_KODE' => $data_post['golonganobat'],
		 //':REF_JENIS_AMHP_RJAMHP_KODE' => 'NULL',
			':MBMDS_ISGENERIK' => isset($data_post['checkoption']['generik'])?$data_post['checkoption']['generik']:'',
			':MBMDS_IS_SITOSTATIKA' => isset($data_post['checkoption']['sitostatika'])?$data_post['checkoption']['sitostatika']:'',
		 // ':MBMDS_IS_TUNGGAL' => 'NULL',
			':MBMDS_IS_LAWAN' => $data_post['stslawan'],
			':MBMDS_IS_NARKOTIKA' => $data_post['stsnarkotika'],
			':MBMDS_IS_ANTIBIOTIK' => isset($data_post['checkoption']['antibiotik'])?$data_post['checkoption']['antibiotik']:'',
			':MBMDS_IS_HERBAL' => isset($data_post['checkoption']['herbal'])?$data_post['checkoption']['herbal']:'',
			':RF_SUB_FRMKLG_RSFAR_KODE' => $data_post['subfarmakologi'],
		 //':MBMDS_IS_DPHO' => 'NULL',
			':MBMDS_ISAKTIF' => isset($data_post['checkoption']['aktif'])?$data_post['checkoption']['aktif']:'0',
		 // ':MBMDS_LASTUPDATE' => 0,
			':MBMDS_USERUPDATE' => $userid,
		 //':REF_DPHO_ASKES_KDOBAT' => "NULL",
			':MBMDS_ALOKASI_DANA' => $data_post['alokasi'],
			':REF_JNS_BM_RJBRGM_KODE' => $data_post['JnsBarang'],
			':MBMDS_IS_AMHP' => isset($data_post['checkoption']['stsamhp'])?$data_post['checkoption']['stsamhp']:'',
			':MBMDS_IS_SIGNA' => $data_post['statussigna'],
			':MBMDS_ID' => $next_id
		);

		echo "<pre>";print_r($fields);  echo "<pre>";die;

		/*Fields data insert to MST_ATURAN_PAKAI_BRG_MEDIS*/
		$fields_mst_aturan_pakai = array(
			':MAPBRGM_ID' => 'SC_MST_ATURAN_PAKAI_BRG_MEDIS.NEXTVAL',
			':MAPBRGM_MBMDS_KODE' => $kombinasi_kode,
			':REF_ATURAN_PAKAI_RAP_KODE' => $data_post['aturanpakai'],
			':MAPBRGM_ISDEFAULT'=>"1",
			':MAPBRGM_ISAKTIF' => "1",
		// ':MAPBRGM_LASTUPDATE'=>"SYSDATE"
			':MAPBRGM_USERUPDATE' => $userid
		);

		/* Fields data insert to mst_cara_pakai_barang_medis*/
		$fields_mst_cara_pakai = array(
			':MCPBRGM_ID' => 'SC_MST_CARA_PAKAI_BARANG_MEDIS.NEXTVAL',
			':MST_BR_MDS_MBMDS_KODE' => $kombinasi_kode,
			':REF_CR_PKAI_RCP_KODE' => $data_post['carapakai'],
			':MCPBRGM_ISDEFAULT' => 1,
			':MCPBRGM_ISAKTIF' => 1,
		 // ':MCPBRGM_LASTUPDATE'=>"SYSDATE",
			':MCPBRGM_USERUPDATE' => $userid
		);


		$input_master_data_farmasi_pabrik = $this->session->userdata('input_master_data_farmasi_pabrik');
		//echo "<pre>"; print_r($input_master_data_farmasi_pabrik); echo "</pre>";die;
		if($input_master_data_farmasi_pabrik){
			$fields_mst_pabrik = array(
			 //':MBMP_ID' => "SC_MST_BARANG_MEDIS_PABRIK.NEXTVAL",
				':MST_BARANG_MEDIS_MBMDS_KODE' => $kombinasi_kode,
				':MST_PABRIK_MPBRK_KODE' => $input_master_data_farmasi_pabrik['pilihankodepabrik'],
				':MBMP_MERK' => $input_master_data_farmasi_pabrik['merkbarang'],
				':MBMP_DATA' => $input_master_data_farmasi_pabrik['datateknis'],
			 // ':MBMP_LASTUPDATE' => "SYSDATE",
				':MBMP_USERUPDATE' => $userid
			);
		}else{
			$fields_mst_pabrik = array(
			 //':MBMP_ID' => "",
				':MST_BARANG_MEDIS_MBMDS_KODE' => '',
				':MST_PABRIK_MPBRK_KODE' => '',
				':MBMP_MERK' => '',
				':MBMP_DATA' => '',
			 // ':MBMP_LASTUPDATE' => "SYSDATE",
				':MBMP_USERUPDATE' => ''
			);
		}


		$input_master_data_farmasi_supplier = $this->session->userdata('input_master_farmasi_supplier');
		$input_barang_supplier = array(
			':INPUT_BARANG_SUPPLIER'=>'',
			':JUMLAH_INPUT_BARANG_SUPPLIER'=>0

		);
		if($input_master_data_farmasi_supplier){
			/* supplier */
			$string_input_supplier = "";
			$jumlahsupplier = 0;

			foreach ($input_master_data_farmasi_supplier as $key => $value) {

				$string_input_supplier .= " SC_MST_BARANG_PBF|";
				$string_input_supplier .= $kombinasi_kode."|";
				$string_input_supplier .= $value['supplierselect']."|";
				$string_input_supplier .= $value['nomersupplier']."|";
				$string_input_supplier .= "SYSDATE|";
				$string_input_supplier .= $userid."|";
				$string_input_supplier .= (isset($value['supplieraktif']) ? $value['supplieraktif'] :0)."#";
				$jumlahsupplier ++;
			}


			$input_barang_supplier = array(
				':INPUT_BARANG_SUPPLIER'=>$string_input_supplier,
				':JUMLAH_INPUT_BARANG_SUPPLIER'=>$jumlahsupplier

			);

			/* 
			noted: fields pada table mst_barang_pbf

			$fields_mst_barang_pbf = array(
				 'MBPBF_ID' => " SC_MST_BARANG_PBF",
				 'MST_BRNG_MDIS_MBMDS_KODE' => "VARCHAR2_20",
				 'MST_PBF_MPBF_KODE' => "VARCHAR2_15",
				 'MBPBF_NOURUT_PBF' => "NUMBER_22",
				 'MBPBF_LASTUPDATE' => DATE_7,
				 'MBPBF_USERUPDATE' => "NUMBER_22",
				 'MBPBF_IS_AKTIF' => "CHAR_1"
				);*/
			}


			$input_master_farmasi_stok_barang = $this->session->userdata('input_master_farmasi_stok_barang');
			$input_stok_barang= array(
				':INPUT_BARANG_STOK_BARANG'=>'',
				':JUMLAH_INPUT_STOK_BARANG'=>0
			);
			if($input_master_farmasi_stok_barang){
				/* stok barang */
				$string_input_stok_barang = "";
				$jumlahstokbarang = 0;
				foreach ($input_master_farmasi_stok_barang as $key => $value) {
					$string_input_stok_barang .= " SC_MST_STOK_BRG_MEDIS|";
					$string_input_stok_barang .= (isset($value['gudangunit']) ? $value['gudangunit'] : '')."|";
					$string_input_stok_barang .= $kombinasi_kode."|";
					$string_input_stok_barang .= (isset($value['min_stok_barang']) ? $value['min_stok_barang'] : '')."|";
					$string_input_stok_barang .= (isset($value['sisa_stok']) ? $value['sisa_stok'] : '')."|";
					$string_input_stok_barang .= (isset($value['max_stok_barang']) ? $value['max_stok_barang'] : '') ."|";
					$string_input_stok_barang .= "|";
					$string_input_stok_barang .= "|";
					$string_input_stok_barang .= "SYSDATE|";
					$string_input_stok_barang .= $userid."|";
					$string_input_stok_barang .= "0#"; 
					$jumlahstokbarang ++;
				}


				$input_stok_barang= array(
					':INPUT_BARANG_STOK_BARANG'=>$string_input_stok_barang,
					':JUMLAH_INPUT_STOK_BARANG'=>$jumlahstokbarang

				);
/*
		$fields = array(
			 'MSTOKBM_ID' => SC_MST_STOK_BRG_MEDIS,
			 'MST_UNIT_INST_MINS_KODE' => VARCHAR2_6,
			 'MST_BR_MEDIS_MBMDS_KODE' => VARCHAR2_20,
			 'MSTOKGM_MINSTOK' => NUMBER_22,
			 'MSTOKBM_JUMLAH' => NUMBER_22, <- sisa stok, Amir Rosyid
			 'MSTOKGM_MAXSTOK' => NUMBER_22,
			 'MST_PR_STCK_OPN_MPSTOK_KD' => VARCHAR2_25,
			 'MSTOKBM_JML_STOCK' => VARCHAR2_25,
			 'MSTOKBM_LASTUPDATE' => DATE_7,
			 'MSTOKBM_USERUPDATE' => NUMBER_22
		);
*/
	}


	$input_master_farmasi_cara_bayar = $this->session->userdata('input_master_farmasi_cara_bayar');
	$input_akses_cara_bayar= array(
		':INPUT_AKSES_CARA_BAYAR'=>'',
		':JUMLAH_INPUT_AKSES_CARA_BAYAR'=>0
	);

	if($input_master_farmasi_cara_bayar){
		/* cara bayar barang */

		$string_input_cara_bayar = "";
		$jumlahcarabayar = 0;
		foreach ($input_master_farmasi_cara_bayar as $key => $value) {
			if($value['cara_bayar']!='semua' && $value['jenis_cara_bayar']!='semua' && $value['paket_jaminan']=='semua'){
				$REF_CARA_BAYAR_RCB_KODE = $value['jenis_cara_bayar'];
			}else if ($value['cara_bayar']!='semua' && $value['jenis_cara_bayar']=='semua' && $value['paket_jaminan']=='semua'){
				$REF_CARA_BAYAR_RCB_KODE = $value['cara_bayar'];
			}else if ($value['cara_bayar']!='semua' && $value['jenis_cara_bayar']!='semua' && $value['paket_jaminan']!='semua'){
				$REF_CARA_BAYAR_RCB_KODE = $value['paket_jaminan'];
			}

			$string_input_cara_bayar .= " SC_MAP_BRG_MEDIS_CARA_BAYAR.NEXTVAL|";
			$string_input_cara_bayar .= "SYSDATE|";
			$string_input_cara_bayar .= $userid."|";
			$string_input_cara_bayar .= $kombinasi_kode."|";
			$string_input_cara_bayar .= $REF_CARA_BAYAR_RCB_KODE."|";
			$string_input_cara_bayar .=  (isset($value['status_aktif'])?$value['status_aktif']:'')."#"; 
			$jumlahcarabayar ++;
		}


		$input_akses_cara_bayar= array(
			':INPUT_AKSES_CARA_BAYAR'=>$string_input_cara_bayar,
			':JUMLAH_INPUT_AKSES_CARA_BAYAR'=>$jumlahcarabayar
		);

			/*
			 SC_MAP_BRG_MEDIS_CARA_BAYAR.NEXTVAL|SYSDATE|42|01-C-002-00001|1|1# SC_MAP_BRG_MEDIS_CARA_BAYAR.NEXTVAL|SYSDATE|42|01-C-002-00001|8.2|1# SC_MAP_BRG_MEDIS_CARA_BAYAR.NEXTVAL|SYSDATE|42|01-C-002-00001|9.1.1|1#

			MAP_BRG_MEDIS_CARA_BAYAR

			$fields = array(
			 'MBMCB_ID' => SC_MAP_BRG_MEDIS_CARA_BAYAR.NEXTVAL,
			 'MBMCB_LASTUPDATE' => DATE_7,
			 'MBMCB_USERUPDATE' => NUMBER_22,
			 'MST_BARANG_MEDIS_MBMDS_KODE' => VARCHAR2_20,
			 'REF_CARA_BAYAR_RCB_KODE' => VARCHAR2_5,
			 'MBMCB_ISAKTIF' => CHAR_1
			);
			*/
		}
		

		/* SIMPAN HARGA BARANG MEDIS */
		$input_master_farmasi_harga_barang = $this->session->userdata('harga_barang');
		$input_harga_barang= array(
			':INPUT_HARGA_BARANG'=>'',
			':JUMLAH_HARGA_BARANG'=>0
		);
		if($input_master_farmasi_harga_barang){

			$string_harga_barang = "";
			$jumlahhargabarang = 0;
			foreach ($input_master_farmasi_harga_barang as $key => $value) {
				if($value['hargaJual'] && $kombinasi_kode && $data_post['penyedia']){
					$string_harga_barang .= " SC_MST_TARIF_BARANG_MEDIS.NEXTVAL|";
					$string_harga_barang .= $data_post['penyedia']."|";
					$string_harga_barang .= $kombinasi_kode."|";
					$string_harga_barang .= number_format($value['tarif'],2,',','.')."|";
					$string_harga_barang .= number_format($value['ppn'],2,',','.')."|";
					$string_harga_barang .= number_format($value['nominal_ppn'],2,',','.')."|";
					$string_harga_barang .= number_format($value['persen'],2,',','.')."|";
					$string_harga_barang .= number_format($value['besaran_margin'],2,',','.')."|";
					$string_harga_barang .= number_format($value['hargaJual'],2,',','.')."|";
					$string_harga_barang .= $value['transaksi']."|";
					$string_harga_barang .= $value['tglAwal']."|";
					$string_harga_barang .= $value['tglAkhir']."|";
					$string_harga_barang .= "1|";
					$string_harga_barang .= "SYSDATE|";
					$string_harga_barang .= $userid."|";
					$string_harga_barang .= number_format($value['netto'],2,',','.')."|";
					$string_harga_barang .= number_format($value['hargaDasar'],2,',','.')."#";
					$jumlahhargabarang ++;
				}
			}


			$input_harga_barang= array(
				':INPUT_HARGA_BARANG'=>$string_harga_barang,
				':JUMLAH_HARGA_BARANG'=>$jumlahhargabarang
			);
			/*
			MST_TARIF_BARANG_MEDIS
			$fields_harga_barang = array(
			 'MTRFBM_KODE' => VARCHAR2_20,
			 'REF_PENYEDIA_BARANG_RPBRG_KODE' => VARCHAR2_20,
			 'MST_BARANG_MEDIS_MBMDS_KODE' => VARCHAR2_20,
			 'MTRFBM_HPP' => NUMBER_22,
			 'MTRFBM_PERSEN_PPN' => NUMBER_22,
			 'MTRFBM_NOMINAL_PPN' => NUMBER_22,
			 'MTRFBM_DISKON' => NUMBER_22,
			 'MTRFBM_MARGIN' => NUMBER_22,
			 'MTRFBM_HARGA_JUAL' => NUMBER_22,
			 'MTRFBM_NO_TRANS_AKHIR' => VARCHAR2_60,
			 'MTRFBM_TGL_AWAL' => DATE_7,
			 'MTRFBM_TGL_AKHIR' => DATE_7,
			 'MTRFBM_ISAKTIF' => CHAR_1,
			 'MTRFBM_LASTUPDATE' => DATE_7,
			 'MTRFBM_USERUPDATE' => NUMBER_22,
			 'MTRFBM_NETTO' => NUMBER_22,
			 'MTRFBM_HDASAR' => NUMBER_22
			);*/

		}

		
		$params = array_merge($fields,$fields_mst_aturan_pakai,$fields_mst_cara_pakai,$fields_mst_pabrik,$input_barang_supplier,$input_stok_barang,$input_akses_cara_bayar,$input_harga_barang);

		//echo "<pre>"; print_r($params); echo "</pre>";die;
		
		//$hasil = $this->mst_farmasi_model->insert_master_form($params);
		
		/* clear session */
		$this->session->unset_userdata('input_master_farmasi_supplier');
		$this->session->unset_userdata('input_master_data_farmasi_pabrik');
		$this->session->unset_userdata('input_master_farmasi_stok_barang');
		$this->session->unset_userdata('input_master_farmasi_cara_bayar');
		$this->session->unset_userdata('harga_barang');
		/* end clear session */

		$this->log_activity('tambah_master_barang', serialize($params), $this->session->userdata('username'), 'Master Barang Medis', 'Master', $_SERVER['REMOTE_ADDR'], $hasil);
		echo $hasil;

	}


	public function validasiSimpanBarang(){
		/* fungsi validasi sebelum proses simpanMasterBarang*/
		$data_master = $_POST['data_master'];

		if(!empty($data_master['JnsBarang']) && $data_master['JnsBarang']=='OB'){
			
		}
		

		/* */
	}

	public function generateKodeBarang(){
		$data_master = $_POST['data_master'];
		if($data_master['penyedia'] && $data_master['JnsBarang'] && $data_master['kelompokbarang']){
			$SUFIX_KODE = $data_master['penyedia'].$data_master['JnsBarang'].$data_master['kelompokbarang'];
			$result['kode_barang'] = $this->mst_farmasi_model->generateKodeBarang($SUFIX_KODE);
			echo json_encode($result);
		}
	}



	public function simpanMasterBarang(){

		/*this fuction used by "simpan" button | For saving all farmasi data master*/
		try {
			

			$data_post = $_POST;

			$data_master = $data_post['data_master'];
			$data_pabrik = isset($data_post['data_pabrik']['input_master_data_farmasi_pabrik'])? $data_post['data_pabrik']['input_master_data_farmasi_pabrik']:'';
			$kode_barang= $data_master['kodebarang'] ?$data_master['kodebarang']:'';
			$id_barang = $data_master['idbarang'] ?$data_master['idbarang']:'';
			$userid = $this->session->userdata('userid');

			$REF_SEDIAAN_BR_RBSBRG_KODE = '';
			$REF_SEDIAAN_BR_RBSBRG_KODE_NAME  = '';
			if($data_master['sediaanbarang']){
				$REF_SEDIAAN_BR_RBSBRG_KODE_TEMP = isset($data_master['sediaanbarang'])?explode("|",$data_master['sediaanbarang']):'';
				$REF_SEDIAAN_BR_RBSBRG_KODE = $REF_SEDIAAN_BR_RBSBRG_KODE_TEMP[0];
				$REF_SEDIAAN_BR_RBSBRG_KODE_NAME  = $REF_SEDIAAN_BR_RBSBRG_KODE_TEMP[1];
			}

			$REF_SATUAN_BARANG_RSBRG_KODE = '';
			$REF_SATUAN_BARANG_RSBRG_KODE_NAME = '';
			if($data_master['satuanbarang']){
				$REF_SATUAN_BARANG_RSBRG_KODE_TEMP = isset($data_master['satuanbarang'])?explode("|",$data_master['satuanbarang']):''; 
				$REF_SATUAN_BARANG_RSBRG_KODE = $REF_SATUAN_BARANG_RSBRG_KODE_TEMP[0];
				$REF_SATUAN_BARANG_RSBRG_KODE_NAME = $REF_SATUAN_BARANG_RSBRG_KODE_TEMP[1];
			}
			$REF_SATUAN_KEKUATAN_BARANG_RSBRG_KODE = '';
			$REF_SATUAN_KEKUATAN_BARANG_RSBRG_KODE_NAME = '';
			if($data_master['satuankekuatan']){
				$REF_SATUAN_KEKUATAN_BARANG_RSBRG_KODE_TEMP = isset($data_master['satuankekuatan'])?explode("|",$data_master['satuankekuatan']):''; 
				$REF_SATUAN_KEKUATAN_BARANG_RSBRG_KODE = $REF_SATUAN_KEKUATAN_BARANG_RSBRG_KODE_TEMP[0];
				$REF_SATUAN_KEKUATAN_BARANG_RSBRG_KODE_NAME = $REF_SATUAN_KEKUATAN_BARANG_RSBRG_KODE_TEMP[1];
			}

			$kekuatanObatName = '';
			$kekuatanObat=0;
			if($data_master['kekuatanObat']){
				$kekuatanObat = number_format($data_master['kekuatanObat'],2,',','');
				$kekuatanObatName =$data_master['kekuatanObat'];
			}

			$volumeBarangName='';
			if($data_master['volumeBarang']){
				$volumeBarang = number_format($data_master['volumeBarang'],2,',','');
				$volumeBarangName=", ".$data_master['volumeBarang'];
			}

			$REF_SAT_BRG_RSBRG_KODE_VOLUME = '';
			$REF_SAT_BRG_RSBRG_KODE_VOLUME_NAME = '';
			if($data_master['satuanVolume']){
				$REF_SAT_BRG_RSBRG_KODE_VOLUME_TEMP = isset($data_master['satuanVolume'])?explode("|",$data_master['satuanVolume']):''; 
				$REF_SAT_BRG_RSBRG_KODE_VOLUME = $REF_SAT_BRG_RSBRG_KODE_VOLUME_TEMP[0];
				$REF_SAT_BRG_RSBRG_KODE_VOLUME_NAME = $REF_SAT_BRG_RSBRG_KODE_VOLUME_TEMP[1];
			}

			if(!defined('FARMASI_AUTO_NAMA_DAGANG') || FARMASI_AUTO_NAMA_DAGANG === true) {
				$NAMADAGANG = trim($data_master['NamaObat'])." ".$REF_SEDIAAN_BR_RBSBRG_KODE_NAME." ".$kekuatanObatName." ".$REF_SATUAN_KEKUATAN_BARANG_RSBRG_KODE_NAME."".$volumeBarangName." ".$REF_SAT_BRG_RSBRG_KODE_VOLUME_NAME;
			} else {
				$NAMADAGANG = trim($data_master['NamaBarang']);
			}

			$params['MST_BARANG_MEDIS'] = array(
				'SUFFIX_KODE' => $data_master['penyedia'].$data_master['JnsBarang'].$data_master['kelompokbarang'],
				'MBMDS_KODE' => $kode_barang,
				'MBMDS_BARCODE' => $kode_barang,
				'REF_PENYD_BRNG_RPBRG_KODE' => $data_master['penyedia'],
				'MBMDS_NAMA_DAGANG' => isset($NAMADAGANG)?trim($NAMADAGANG):'',
				'MBMDS_IS_KONSINYASI' => isset($data_master['konsinyasi'])?$data_master['konsinyasi']:'',
				'MBMDS_BRG_JADI' => isset($data_master['checkoption']['barangjadi'])?$data_master['checkoption']['barangjadi']:'', 
				'REF_SATUAN_BARANG_RSBRG_KODE' => $data_master['satuanbarang']?$REF_SATUAN_BARANG_RSBRG_KODE:'',
				'REF_SEDIAAN_BR_RBSBRG_KODE' =>$data_master['sediaanbarang']?$REF_SEDIAAN_BR_RBSBRG_KODE:'',
				'REF_KELAS_OBAT_RKOBT_KODE' => $data_master['kelasobat'],
				'REF_KEL_BRNG_MDS_RKBRGM_KODE' => $data_master['kelompokbarang'],
				'REF_GOLONGAN_OBAT_RGOBT_KODE' => $data_master['golonganobat'],
				'REF_JENIS_AMHP_RJAMHP_KODE' => '',
				'MBMDS_ISGENERIK' => isset($data_master['checkoption']['generik'])?$data_master['checkoption']['generik']:'',
				'MBMDS_IS_SITOSTATIKA' => isset($data_master['checkoption']['sitostatika'])?$data_master['checkoption']['sitostatika']:'',
				'MBMDS_IS_TUNGGAL' => '',
				'MBMDS_IS_LAWAN' => isset($data_master['stslawan'])?$data_master['stslawan']:'',
				'MBMDS_IS_NARKOTIKA' => $data_master['stsnarkotika'],
				'MBMDS_IS_ANTIBIOTIK' => isset($data_master['checkoption']['antibiotik'])?$data_master['checkoption']['antibiotik']:'',
				'MBMDS_IS_HERBAL' => isset($data_master['checkoption']['herbal'])?$data_master['checkoption']['herbal']:'',
				'RF_SUB_FRMKLG_RSFAR_KODE' => isset($data_master['subfarmakologi']) ? $data_master['subfarmakologi']:'',
				'REF_KELAS_TERAPI_RKT_KODE' => isset($data_master['subKelasTerapi']) ? $data_master['subKelasTerapi']:'',
				'MBMDS_IS_DPHO' => '',
				'MBMDS_ISAKTIF' => isset($data_master['checkoption']['aktif'])?$data_master['checkoption']['aktif']:'0',
				'MBMDS_LASTUPDATE' => 0,
				'MBMDS_USERUPDATE' => $userid,
				'REF_DPHO_ASKES_KDOBAT' => "",
				'MBMDS_ALOKASI_DANA' => $data_master['alokasi'],
				'REF_JNS_BM_RJBRGM_KODE' => $data_master['JnsBarang'],
				'MBMDS_IS_AMHP' => isset($data_master['checkoption']['stsamhp'])?$data_master['checkoption']['stsamhp']:'',
				'MBMDS_IS_SIGNA' => $data_master['statussigna'],
				'MBMDS_ID' =>$id_barang,
				'MBMDS_IS_HIGH_ALERT' => isset($data_master['checkoption']['highalert'])?$data_master['checkoption']['highalert']:'0',
				'MBMDS_IS_HOT' =>$data_master['MBMDS_IS_HOT'],
				'MBMDS_JENIS_BRG_MEDIS_SIMAK' =>$data_master['golonganobatsimak'],
				'MBMDS_NAMA_FORNAS' =>isset($data_master['NamaObatFornas'])?$data_master['NamaObatFornas']:'',
				'MBMDS_NAMA_EKATALOG' => isset($data_master['NamaEkatalog'])?$data_master['NamaEkatalog']:'',
				'MBMDS_NAMA_OBAT' => isset($data_master['NamaObat'])?$data_master['NamaObat']:'' ,
				'MBMDS_NAMA_LABEL' => isset($data_master['NamaLabel'])?$data_master['NamaLabel']:'' ,
		 // 'MBMDS_KEKUATAN' => isset($data_master['kekuatanObat'])?number_format($data_master['kekuatanObat'],2,'.',''):0,
				'MBMDS_KEKUATAN' => isset($data_master['kekuatanObat'])?$data_master['kekuatanObat']:0,
				'MBMDS_VOLUME' => !empty($data_master['volumeBarang'])?number_format($data_master['volumeBarang'],2,',',''):0, 
				'REF_SAT_BRG_RSBRG_KODE_VOLUME' => isset($data_master['satuanVolume'])?$REF_SAT_BRG_RSBRG_KODE_VOLUME:'',
				'REF_SAT_BRG_RSBRG_KODE_KUAT' => isset($data_master['satuankekuatan'])?$REF_SATUAN_KEKUATAN_BARANG_RSBRG_KODE:'',
				'MBMDS_IS_ALLOW_STOK_MINUS' => isset($data_master['checkoption']['allow_minus'])?$data_master['checkoption']['allow_minus']:0,
				'MBMDS_IS_OBAT_PENELITIAN' => isset($data_master['checkoption']['obat_penelitian'])?$data_master['checkoption']['obat_penelitian']:0,
				'MBMDS_IS_RISK_SHARING' => isset($data_master['checkoption']['mbmds_is_risk_sharing'])?$data_master['checkoption']['mbmds_is_risk_sharing']:0,
				'MBMDS_IS_CITO' => isset($data_master['checkoption']['mbmds_is_cito'])?$data_master['checkoption']['mbmds_is_cito']:0,
				'MBMDS_IS_PRIVILEDGES' => isset($data_master['checkoption']['mbmds_is_priviledges'])?$data_master['checkoption']['mbmds_is_priviledges']:0,
				'MBMDS_IS_PRB' => isset($data_master['checkoption']['mbmds_is_prb'])?$data_master['checkoption']['mbmds_is_prb']:0,
				'MBMDS_IS_ALLOW_KIRIM' => isset($data_master['checkoption']['mbmds_is_allow_kirim'])?$data_master['checkoption']['mbmds_is_allow_kirim']:0,
				'MBMDS_IS_OBAT_KRONIS' => isset($data_master['checkoption']['mbmds_is_obat_kronis'])?$data_master['checkoption']['mbmds_is_obat_kronis']:0,
				'MBMDS_KEL_HITUNG_BIAYA_ABC' => isset($data_master['MBMDS_KEL_HITUNG_BIAYA_ABC'])?$data_master['MBMDS_KEL_HITUNG_BIAYA_ABC']:null,
				'MBMDS_KEL_DAMPAK_OBAT_VEN' => isset($data_master['MBMDS_KEL_DAMPAK_OBAT_VEN'])?$data_master['MBMDS_KEL_DAMPAK_OBAT_VEN']:null,
				'MBMDS_KEL_PERSEDIAAN_OBAT' => isset($data_master['MBMDS_KEL_PERSEDIAAN_OBAT'])?$data_master['MBMDS_KEL_PERSEDIAAN_OBAT']:null,
				'MST_ASAL_PENG_BRG_FAR_MAPB_KD' => isset($data_master['MST_ASAL_PENG_BRG_FAR_MAPB_KD'])?$data_master['MST_ASAL_PENG_BRG_FAR_MAPB_KD']:null,
			);

/*echo "<pre>";print_r($params['MST_BARANG_MEDIS'] );  echo "<pre>";die;*/

$params['MST_ATURAN_PAKAI_BRG_MEDIS'] = array(
	'MAPBRGM_ID' => 'SC_MST_ATURAN_PAKAI_BRG_MEDIS.NEXTVAL',
	'MAPBRGM_MBMDS_KODE' => $kode_barang,
	'REF_ATURAN_PAKAI_RAP_KODE' => $data_master['aturanpakai'],
	'MAPBRGM_ISDEFAULT' => 1,
	'MAPBRGM_ISAKTIF' => 1,
	'MAPBRGM_LASTUPDATE' => 'SYSDATE',
	'MAPBRGM_USERUPDATE' => $userid
);

$params['MST_CARA_PAKAI_BARANG_MEDIS'] = array(
	'MCPBRGM_ID' => 'SC_MST_CARA_PAKAI_BARANG_MEDIS',
	'MST_BR_MDS_MBMDS_KODE' => $kode_barang,
	'REF_CR_PKAI_RCP_KODE' => $data_master['carapakai'],
	'MCPBRGM_ISDEFAULT' => 1,
	'MCPBRGM_ISAKTIF' => 1,
	'MCPBRGM_LASTUPDATE' => 'SYSDATE',
	'MCPBRGM_USERUPDATE' => $userid
);

$params['MST_BARANG_MEDIS_PABRIK'] = array(
	'MBMP_ID' => 'SC_MST_BARANG_MEDIS_PABRIK.NEXTVAL',
	'MST_BARANG_MEDIS_MBMDS_KODE' => $kode_barang,
	'MST_PABRIK_MPBRK_KODE' => $data_pabrik['pilihankodepabrik'],
	'MBMP_MERK' => $data_pabrik['merkbarang'],
	'MBMP_DATA' => $data_pabrik['datateknis'],
	'MBMP_LASTUPDATE' => 'SYSDATE',
	'MBMP_USERUPDATE' => $userid
);

		//echo "<pre>"; print_r($params); echo "</pre>";die;
$hasil = $this->mst_farmasi_model->simpanMasterBarang($params);
echo json_encode($hasil);

		//$this->log_activity('tambah_master_barang', serialize($params), $this->session->userdata('username'), 'Master Barang Medis', 'Master', $_SERVER['REMOTE_ADDR'], json_encode($hasil));

} catch (Exception $e) {

}

}



/* -------- Hapus master barang ----------- */
public function hapusMasterBarang(){
	try {
		$data_post = $_POST;

		$data_master = $data_post['data_master'];
		$kode_barang = $data_master['kodebarang'] ?$data_master['kodebarang']:'';
		$id_barang = $data_master['idbarang'] ?$data_master['idbarang']:'';

		if($kode_barang && $id_barang){
			$hasil = $this->mst_farmasi_model->hapusMasterBarang($kode_barang);
			if($hasil==1){
				$respone="Data Master berhasil di non aktifkan.";
			}else{
				$respone="Gagal memproses data";
			}

		}else{
			$respone='Gagal memproses data';
		}
		echo $respone;
	} catch (Exception $e) {
		echo $e;
	}

}

	/*
	===============================================================================
	Start tab pabrik*/

	public function tab_pabrik(){
		$this->load->model('master/mst_pabrik_model');
		$data['temp_session_pabrik'] = $this->session->userdata('input_master_data_farmasi_pabrik');
		$data['data_pabrik'] = $this->mst_pabrik_model->get_pabrik_data()->result_array;
		$this->load->view('master/mst_farmasi_tab_pabrik',$data);
	}

	public function save_pabrik(){
		$input_master_data_farmasi =  $_POST;
		$this->session->unset_userdata('input_master_data_farmasi_pabrik');
		$this->session->set_userdata($input_master_data_farmasi);
		$this->session->unset_userdata('datapabrik');
	}
	/* End tab pabrik*/



	/*===============================================================================
	Start tab jenis antibiotik 
	*/
	public function load_ref_jenis_antibiotik(){
		$name=$_POST['query'];
		if($name){
			$this->load->model('referensi/ref_jenis_terapi_antibiotik');
			$data_query = $this->ref_jenis_terapi_antibiotik->get_data_ref_jenis_terapi_antibiotik($name)->result_array();
			$data_select=array();
			foreach ($data_query as $key => $value) {  	
				$data_select[]=$value['RJTA_NAMA']." | ".$value['RJTA_KODE'];
			} 
			echo json_encode($data_select);
		}
	}

	function loadJenisTerapiAntibiotikByKode(){
		$data_post = $_POST;
		$data_master_barang = $data_post['data_master'];
		$kode_barang =$data_master_barang['kodebarang'];
		$data = $this->ref_jenis_terapi_antibiotik->get_mst_terapi_antibiotik_by_kode($kode_barang);
		echo json_encode($data);
	}

	public function simpan_ref_jenis_antibiotik(){
		$data_post = $_POST;
		$data_master_barang = $data_post['data_master'];
		$data_simpan = isset($data_post['data_jenis_terapi_antibiotik'])?$data_post['data_jenis_terapi_antibiotik']:'';
		$params['MST_BARANG_MEDIS'] = array(
			'KODE_BARANG'=>$data_master_barang['kodebarang']
		);
		//echo "<pre>"; print_r($data_simpan); echo "</pre>"; die;
		if($data_simpan){
			foreach ($data_simpan as $key => $value) {
				$kode = explode("|", $value['REF_JNS_TRP_ANTBTK_RJTA_KODE']);
				$kode = !empty($kode[1])?$kode[1]:'';
				if(count($value)>3 && $kode){
					$params['dataJenisTerapiAntibiotik'][] = array(
						'MTBM_ID' => !empty($value['MTBM_ID'])?$value['MTBM_ID']:'',
						'MST_BARANG_MEDIS_MBMDS_KODE' => $data_master_barang['kodebarang'],
						'REF_JNS_TRP_ANTBTK_RJTA_KODE' =>trim($kode),
						'MTBM_LASTUPDATE' => 'SYSDATE',
						'MTBM_USERUPDATE' => $this->session->userdata('userid'),
						'MTBM_TGL_AWAL' => $value['MTBM_TGL_AWAL'],
						'MTBM_TGL_AKHIR' => $value['MTBM_TGL_AKHIR'],
						'MTBM_ISAKTIF' => $value['MTBM_ISAKTIF']
					);
				}
			}

			$hasil = $this->mst_farmasi_model->simpanJenisTerapiAntibiotik($params);
			echo json_encode($hasil);
		}

	}

	/* End tab jenis antibiotik */



	/*
	===============================================================================
	Start tab supplier */
	public function load_supplier_like(){
		$name=$_POST['query'];
		if($name){
			$this->load->model('referensi/ref_mst_pbf_model');

			$data_supplier = $this->ref_mst_pbf_model->get_data_supplier($name)->result_array();
			$select_supplier=array();
			foreach ($data_supplier as $key => $nilai) {  	
				$select_supplier[]=$nilai['MSUPP_NAMA']." | ".$nilai['MSUPP_KODE'];
			} 
			echo json_encode($select_supplier);
		}
	}

	public function simpanSupplier(){
		$data_post = $_POST;
		$data_master_barang = $data_post['data_master'];
		$data_supplier = isset($data_post['data_supplier'])?$data_post['data_supplier']:'';

		$params['MST_BARANG_MEDIS'] = array(
			'KODE_BARANG'=>$data_master_barang['kodebarang']
		);

		if($data_supplier){
			foreach ($data_supplier as $key => $value) {
				$kode_supplier = explode("|", $value['SUPPLIER']);
				$kode_supplier = $kode_supplier[1];
				if($kode_supplier){
					$params['dataSupplier'][] = array(
						'MBPBF_ID' => 'SC_MST_BARANG_PBF.NEXTVAL',
						'MST_BRNG_MDIS_MBMDS_KODE' => $data_master_barang['kodebarang'],
						'MST_PBF_MPBF_KODE' =>trim($kode_supplier),
						'MBPBF_NOURUT_PBF' => $value['NO_URUT_SUPPLIER'],
						'MBPBF_LASTUPDATE' => 'SYSDATE',
						'MBPBF_USERUPDATE' => $this->session->userdata('userid'),
						'MBPBF_IS_AKTIF' => $value['STATUS']
					);
				}
			}
		}

		$hasil = $this->mst_farmasi_model->simpanSupplier($params);
		echo json_encode($hasil);
		return false;

	}
	/* end Tab Supplier */

	/* 
	===============================================================================
	Start Tab akses cara bayar */
	public function load_stok_barang_like(){
		$name=$_POST['query'];
		if($name){
			$this->load->model('referensi/set_gudang_barang_medis');
			$gudang_barang = $this->set_gudang_barang_medis->get_gudang_barang_medis_like($name)->result_array();
			$select_gudang=array();
			foreach ($gudang_barang as $key => $nilai) {  	
				$select_gudang[]=$nilai['SGBRGM_NAMA']." | ".$nilai['MST_UNIT_INSTALASI_MINS_KODE'];
			} 
			echo json_encode($select_gudang);
		}
	}

	public function simpanStok(){
		$data_post = $_POST;
		$data_master_barang = $data_post['data_master'];
		$data_stok_barang = isset($data_post['data_stok_barang'])?$data_post['data_stok_barang']:'';

		$params['MST_BARANG_MEDIS'] = array(
			'KODE_BARANG'=>$data_master_barang['kodebarang']
		);

		if($data_stok_barang){
			foreach ($data_stok_barang as $key => $value) {
				$gudang = explode("|", $value['GUDANG']);
				$mins_gudang = trim($gudang[1]);
				if($mins_gudang){
					$params['MST_STOK_BRG_MEDIS'][] = array(
						'MSTOKBM_ID' => 'SC_MST_STOK_BRG_MEDIS.NEXTVAL',
						'MST_UNIT_INST_MINS_KODE' => $mins_gudang,
						'MST_BR_MEDIS_MBMDS_KODE' => $data_master_barang['kodebarang'],
						'MSTOKGM_MINSTOK' => $value['MIN_STOK'],
						'MSTOKBM_JUMLAH' => '',
						'MSTOKGM_MAXSTOK' => $value['MAX_STOK'],
						'MST_PR_STCK_OPN_MPSTOK_KD' => '',
						'MSTOKBM_JML_STOCK' => '',
						'MSTOKBM_LASTUPDATE' => 'SYSDATE',
						'MSTOKBM_USERUPDATE' => $this->session->userdata('userid'),
						'MSTOKBM_JUMLAH_PESAN' => ''
					);

				}
			}
		}

		$hasil = $this->mst_farmasi_model->simpanStokBarang($params);
		echo json_encode($hasil);
		return false;
	}

	/* end Tab stok barang */

	/*
	===============================================================================
	Start Tab akses cara bayar */

	public function tab_akses_cara_bayar(){

		$this->load->model('referensi/ref_cara_bayar_model');
		
		$akses_cara_bayar = $this->ref_cara_bayar_model->getAllCaraBayarByLvl(1);
		$ik = 0 ; 
		while ($row = oci_fetch_array($akses_cara_bayar, OCI_RETURN_LOBS)) {
			$data_cara_bayar[$ik]['RCB_KODE'] = $row['RCB_KODE'];
			$data_cara_bayar[$ik]['RCB_NAMA']  = $row['RCB_NAMA'];
			$ik++;
		} 
		$data['akses_cara_bayar'] = $data_cara_bayar; 
		$data['temp_session_akses_cara_bayar'] = $this->session->userdata('input_master_farmasi_cara_bayar');

		$this->load->view('master/mst_farmasi_tab_akses_cara_bayar',$data);
	}

	
	public function loadJenisCaraBayarByParent(){
		$level = $this->uri->segment(4);
		$index = $this->uri->segment(5);
		$this->load->model('referensi/ref_cara_bayar_model');
		$akses = $this->ref_cara_bayar_model->get_carabayar_by_parent($level);
		$ik = 0 ; 
		$selet_jenis_cara_bayar =  '<select name="input_master_data_farmasi_akses_cara_bayar_'.$index.'[jenis_cara_bayar]" onchange="loadJenisJaminan(this,'.$index.');" class="select_jenis_cara_bayar">';
		$selet_jenis_cara_bayar .='<option value="semua">Semua</option>';
		while ($row = oci_fetch_array($akses, OCI_RETURN_LOBS)) {
			$selet_jenis_cara_bayar .= '<option value="'.$row['RCB_KODE'].'" >'.$row['RCB_NAMA'].'</option>';
		} 
		$selet_jenis_cara_bayar .=  '</select>';
		echo  $selet_jenis_cara_bayar ;
	}
	
	public function loadJenisJaminan(){
		$level = $this->uri->segment(4);
		$index = $this->uri->segment(5);
		$this->load->model('referensi/ref_cara_bayar_model');
		$akses = $this->ref_cara_bayar_model->get_carabayar_by_parent($level);
		$ik = 0 ; 
		$selet_paket_jaminan =  '<select onchange="sethiddenpaket(this,'.$index.')" name="input_master_data_farmasi_akses_cara_bayar_'.$index.'[paket_jaminan]"  class="select_paket_jaminan">';
		$selet_paket_jaminan .='<option value="semua">Semua</option>';
		while ($row = oci_fetch_array($akses, OCI_RETURN_LOBS)) {
			$selet_paket_jaminan .= '<option value="'.$row['RCB_KODE'].'" >'.$row['RCB_NAMA'].'</option>';
		} 
		$selet_paket_jaminan .=  '</select>';
		echo  $selet_paket_jaminan ;
	}

	public function save_akses_cara_bayar(){
		$input_master_farmasi_farmasi_cara_bayar['input_master_farmasi_cara_bayar'] =  $_POST;
		$this->session->unset_userdata('input_master_farmasi_cara_bayar');
		$this->session->set_userdata($input_master_farmasi_farmasi_cara_bayar);
	}
	/* end Tab akses cara bayar */
	
	


	/*
	===============================================================================
	Start Tab harga barang */
	public function tab_harga_barang(){
		$input_master_farmasi_harga_barang = $this->session->userdata('harga_barang');
		if($input_master_farmasi_harga_barang){
			$data['temp_harga_barang'] = json_encode($input_master_farmasi_harga_barang);
		}else{
			$data['temp_harga_barang'] = '[{id:"1", penyedia:select_penyedia, tglAwal:"", tglAkhir:"",tarif:"0", hargaJual:"0",hargaDasar:"0", persen:"0",ppn:"10",lineTotal:"0",transaksi:"", petugas:nama_petugas,besaran_margin:"",nominal_ppn:""}]';
		}
		$this->load->view('master/mst_farmasi_tab_harga_barang',$data);
	}

	public function test_insert_harga() {
		// $params = array(
		// 	'HATPB00039' => 4950
		// );
		// $res = $this->mst_farmasi_model->insertHargaBarang($params);
	}

	public function simpanHargaBarang(){
		$data_post = $_POST;
		$data_master_barang = $data_post['data_master'];
		$data_harga_barang = isset($data_post['data_harga_barang'])?$data_post['data_harga_barang']:'';

		$params['MST_BARANG_MEDIS'] = array(
			'KODE_BARANG'=>$data_master_barang['kodebarang']
		);

		if($data_harga_barang){

			/*perulangan untuk data fix perpotongan tanggal */
			$tgl_akhir_row_data_sebelumnya = '';
			foreach ($data_harga_barang as $key => $value) {
				$tmp_tgl_awal_indo = explode("/",$value['MTRFBM_TGL_AWAL']);
				$tgl_awal_row_data =  $tmp_tgl_awal_indo[2]."/".$tmp_tgl_awal_indo[1]."/".$tmp_tgl_awal_indo[0];

				if($key>0 && $tgl_awal_row_data<$tgl_akhir_row_data_sebelumnya){
					/* block ini digunakan untuk data fix tanggal akhir sebelumnya harus kecil dari tanggal awal tarif terbaru */
					$data_harga_barang[$key-1]['MTRFBM_TGL_AKHIR'] = date('d/m/Y',strtotime('-1 day',strtotime($tgl_awal_row_data)));
				}

				$tmp_tgl_akhir_indo = explode("/",$value['MTRFBM_TGL_AKHIR']);
				$tgl_akhir_row_data_sebelumnya = $tmp_tgl_akhir_indo[2]."/".$tmp_tgl_akhir_indo[1]."/".$tmp_tgl_akhir_indo[0];
			}
			/*end data fix perpotongan tanggal */
			foreach ($data_harga_barang as $key => $value) {

				$harga_margin = 0;
				$harga_pokok = number_format($value['MTRFBM_HPP'],2,',','');
				$margin = $this->mst_margin_barang_model->check_margin_barang($harga_pokok);
				if($margin[0]){
					$persen_margin = $margin[0]['SMARB_PERSEN_MARGIN'];
					$harga_margin = $harga_pokok * ($persen_margin/100);
				}
				// HARGA_JUAL = (HARGA_DASAR * (1+(MARGIN/100))) * (1+(PERSEN_PPN/100))
				$params['MST_TARIF_BARANG_MEDIS'][] = array(
					'MTRFBM_KODE' => isset($value['MTRFBM_KODE'])?$value['MTRFBM_KODE']:0,
					'REF_PENYEDIA_BARANG_RPBRG_KODE' => 'H',
					'MST_BARANG_MEDIS_MBMDS_KODE' => $data_master_barang['kodebarang'],
					'MTRFBM_HPP' => isset($value['MTRFBM_HPP'])?number_format($value['MTRFBM_HPP'],2,',',''):0,
					'MTRFBM_PERSEN_PPN' => isset($value['MTRFBM_PERSEN_PPN'])?number_format($value['MTRFBM_PERSEN_PPN'],2,',',''):0,
					'MTRFBM_NOMINAL_PPN' =>isset($value['MTRFBM_NOMINAL_PPN'])?number_format($value['MTRFBM_NOMINAL_PPN'],2,',',''):0,
					'MTRFBM_DISKON' => isset($value['MTRFBM_DISKON'])?number_format($value['MTRFBM_DISKON'],2,',',''):0,
					'MTRFBM_MARGIN' => isset($value['MTRFBM_MARGIN'])?number_format($value['MTRFBM_MARGIN'],2,',',''):0,
					'MTRFBM_HARGA_JUAL' => isset($value['MTRFBM_HARGA_JUAL'])?number_format($value['MTRFBM_HARGA_JUAL'],2,',',''):0,
					'MTRFBM_HARGA_ASET' => isset($value['MTRFBM_HARGA_ASET'])?number_format($value['MTRFBM_HARGA_ASET'],2,',',''):0,
					'MTRFBM_NO_TRANS_AKHIR' => isset($value['MTRFBM_NO_TRANS_AKHIR'])?$value['MTRFBM_NO_TRANS_AKHIR']:0,
					'MTRFBM_TGL_AWAL' => isset($value['MTRFBM_TGL_AWAL'])?$value['MTRFBM_TGL_AWAL']:0,
					'MTRFBM_TGL_AKHIR' => isset($value['MTRFBM_TGL_AKHIR'])?$value['MTRFBM_TGL_AKHIR']:0,
					'MTRFBM_ISAKTIF' =>isset($value['MTRFBM_ISAKTIF'])?$value['MTRFBM_ISAKTIF']:0,
					'MTRFBM_LASTUPDATE' => 'SYSDATE',
					'MTRFBM_USERUPDATE' => $this->session->userdata('userid'),
					'MTRFBM_NETTO' => isset($value['MTRFBM_NETTO'])? number_format($value['MTRFBM_NETTO'],2,',',''):0,
					'MTRFBM_HDASAR' => isset($value['MTRFBM_HDASAR'])?number_format($value['MTRFBM_HDASAR'],2,',',''):0,
				);

			}
		}
		/*echo "<pre>"; print_r($params); echo "</pre>";die;*/
		$hasil = $this->mst_farmasi_model->simpanHargaBarang($params);
		echo json_encode($hasil);
		return false;
	}


	public function simpanHargaBarangHot(){
		$data_post = $_POST;
		$data_master_barang = $data_post['data_master'];
		$data_harga_barang = isset($data_post['data_harga_barang'])?$data_post['data_harga_barang']:'';

		$params['MST_BARANG_MEDIS'] = array(
			'KODE_BARANG'=>$data_master_barang['kodebarang']
		);

		if($data_harga_barang){
			foreach ($data_harga_barang as $key => $value) {

				$params['MST_TARIF_BARANG_MEDIS'][] = array(
					'MTBMH_KODE' => isset($value['MTBMH_KODE'])?$value['MTBMH_KODE']:0,
					'REF_PENYEDIA_BARANG_RPBRG_KODE' => 'H',
					'MST_BARANG_MEDIS_MBMDS_KODE' => $data_master_barang['kodebarang'],
					'MTBMH_HARGA' => isset($value['MTBMH_HARGA'])?number_format($value['MTBMH_HARGA'],2,',',''):0,
					'MTBMH_TGL_AWAL' => isset($value['MTBMH_TGL_AWAL'])?$value['MTBMH_TGL_AWAL']:0,
					'MTBMH_TGL_AKHIR' => isset($value['MTBMH_TGL_AKHIR'])?$value['MTBMH_TGL_AKHIR']:0,
					'MTBMH_ISAKTIF' =>isset($value['MTBMH_ISAKTIF'])?$value['MTBMH_ISAKTIF']:0,
					'MTBMH_LASTUPDATE' => 'SYSDATE',
					'MTBMH_USERUPDATE' => $this->session->userdata('userid')
				);

			}
		}

		$hasil = $this->mst_farmasi_model->simpanHargaBarangHot($params);
		echo json_encode($hasil);
		return false;
	}

	public function loadHargaBarang(){

		$input_master_farmasi_harga_barang = $this->session->userdata('harga_barang');
		$result = json_encode($input_master_farmasi_harga_barang);
		echo $result ;
	}

	public function checkMarginUmum(){
		$harga_margin = 0;
		$harga_pokok = number_format($this->input->post('harga_pokok', true),2,',','');
		$jenis_barang = $this->input->post('jenis_barang', TRUE);
		$margin = $this->mst_margin_barang_model->check_margin_barang($harga_pokok, $jenis_barang);
		if($margin[0]){
			$persen_margin = $margin[0]['SMARB_PERSEN_MARGIN'];
			$harga_margin = $harga_pokok * ($persen_margin/100);

		}
		header('Content-Type: application/json');
		echo json_encode(array(
			'persen_margin' => $persen_margin,
			'harga_margin' => $harga_margin,
			'master_margin' => $margin,
		));

	}
	/*  End Start Tab harga barang */

	/* SIMPAN FORMULARIUM */
	public function simpanFormularium(){
		$data_post = $_POST;
		$data_master_barang = $data_post['data_master'];
		$data_formularium = isset($data_post['data_formularium'])?$data_post['data_formularium']:'';


		$params['MST_BARANG_MEDIS'] = array(
			'KODE_BARANG'=>$data_master_barang['kodebarang']
		);

		if($data_formularium){
			foreach ($data_formularium as $key => $value) {
				if($value['DATA_AWAL_FORMULARIUM'] && $value['DATA_AKHIR_FORMULARIUM']){ 
					$params['MST_FORMULARIUM'][] = array(
						'MFORM_KODE' => isset($value['MFORM_KODE'])?$value['MFORM_KODE']:'',
						'MFORM_TGL_AWAL' => $value['DATA_AWAL_FORMULARIUM'],
						'MFORM_TGL_AKHIR' => $value['DATA_AKHIR_FORMULARIUM'],
						'MFORM_ISAKTIF' => $value['STATUSFORMULARIUM'],
						'MFORM_LASTUPDATE' => "SYSDATE",
						'MFORM_USERUPDATE' => $this->session->userdata('userid'),
						'MST_BARANG_MEDIS_MBMDS_KODE' => $data_master_barang['kodebarang']
					);
				}
			}
		}

		$hasil = $this->mst_farmasi_model->simpanFormularium($params);
		echo json_encode($hasil);
		return false;
	}
	/* END SIMPAN FORMULARIUM */

	/* SIMPAN FORNAS */
	public function simpanFornas(){
		$data_post = $_POST;
		$data_master_barang = $data_post['data_master'];
		$data_fornas = isset($data_post['data_fornas'])?$data_post['data_fornas']:'';

		$params['MST_BARANG_MEDIS'] = array(
			'KODE_BARANG'=>$data_master_barang['kodebarang']
		);

		if($data_fornas){
			foreach ($data_fornas as $key => $value) {
				if($value['DATA_AWAL_FORNAS'] && $value['DATA_AKHIR_FORNAS']){ 
					if($value['NAMA_FORNAS_KEMKES']){
						$nama_fornas_kemkes = explode("~",$value['NAMA_FORNAS_KEMKES']);
						$MST_FORNAS_KEM_MFKEMKES_KODE = trim($nama_fornas_kemkes[0]);
					}
					$params['MST_FORNAS'][] = array(
						'MFORBM_KODE' => isset($value['MFORBM_KODE'])?$value['MFORBM_KODE']:'',
						'MST_FORNAS_KEM_MFKEMKES_KODE' => !empty($MST_FORNAS_KEM_MFKEMKES_KODE)?$MST_FORNAS_KEM_MFKEMKES_KODE:'',
						'MST_BARANG_MEDIS_MBMDS_KODE' =>  $data_master_barang['kodebarang'],
						'MFORBM_TGL_AWAL' =>isset($value['DATA_AWAL_FORNAS'])?$value['DATA_AWAL_FORNAS']:'',
						'MFORBM_TGL_AKHIR' => isset($value['DATA_AKHIR_FORNAS'])?$value['DATA_AKHIR_FORNAS']:'',
						'MFORBM_ISAKTIF' => isset($value['STATUSFORNAS'])?$value['STATUSFORNAS']:0,
						'MFORBM_LASTUPDATE' => 'sysdate',
						'MFORBM_USERUPDATE' =>  $this->session->userdata('userid')
					);
				}
			}
		}


		$hasil = $this->mst_farmasi_model->simpanFornas($params);
		echo json_encode($hasil);
		return false;
	}
	/* END SIMPAN FORNAS */



	/* SIMPAN EKATALOG */
	public function simpanEkatalog(){
		$data_post = $_POST;
		$data_master_barang = $data_post['data_master'];
		$data_ekatalog = isset($data_post['data_ekatalog'])?$data_post['data_ekatalog']:'';

		$params['MST_BARANG_MEDIS'] = array(
			'KODE_BARANG'=>$data_master_barang['kodebarang']
		);

		if($data_ekatalog){
			foreach ($data_ekatalog as $key => $value) {
				if($value['MEKABM_TGL_AWAL'] && $value['MEKABM_TGL_AKHIR']){ 
					$params['MST_EKATALOG'][] = array(
						'MEKABM_KODE' => isset($value['MEKABM_KODE'])?$value['MEKABM_KODE']:'',
						'MST_BARANG_MEDIS_MBMDS_KODE' => isset($data_master_barang['kodebarang'])?$data_master_barang['kodebarang']:'',
						'MEKABM_TGL_AWAL' => isset($value['MEKABM_TGL_AWAL'])?$value['MEKABM_TGL_AWAL']:'',
						'MEKABM_TGL_AKHIR' => isset($value['MEKABM_TGL_AKHIR'])?$value['MEKABM_TGL_AKHIR']:'',
						'MEKABM_ISAKTIF' => isset($value['MEKABM_ISAKTIF'])?$value['MEKABM_ISAKTIF']:'',
						'MEKABM_LASTUPDATE' => 'SYSDATE',
						'MEKABM_USERUPDATE' => $this->session->userdata('userid')
					);
				}
			}
		}

		$hasil = $this->mst_farmasi_model->simpanEkatalog($params);
		echo json_encode($hasil);
		return false;
	}
	/* END SIMPAN EKATALOG */

	/* SIMPAN NON REGISTER */
	public function simpanNonRegister(){
		$data_post = $_POST;
		$data_master_barang = $data_post['data_master'];
		$data_nonregister = isset($data_post['data_nonregister'])?$data_post['data_nonregister']:'';

		$params['MST_BARANG_MEDIS'] = array(
			'KODE_BARANG'=>$data_master_barang['kodebarang']
		);

		if($data_nonregister){
			foreach ($data_nonregister as $key => $value) {
				if($value['MNRBM_TGL_AWAL'] && $value['MNRBM_TGL_AKHIR']){ 
					$params['MST_NON_REGISTER_BRG_MEDIS'][] = array(
						'MNRBM_KODE' => isset($value['MNRBM_KODE'])?$value['MNRBM_KODE']:'',
						'MST_BARANG_MEDIS_MBMDS_KODE' => isset($data_master_barang['kodebarang'])?$data_master_barang['kodebarang']:'',
						'MNRBM_TGL_AWAL' => isset($value['MNRBM_TGL_AWAL'])?$value['MNRBM_TGL_AWAL']:'',
						'MNRBM_TGL_AKHIR' => isset($value['MNRBM_TGL_AKHIR'])?$value['MNRBM_TGL_AKHIR']:'',
						'MNRBM_ISAKTIF' => isset($value['MNRBM_ISAKTIF'])?$value['MNRBM_ISAKTIF']:'',
						'MNRBM_LASTUPDATE' => 'SYSDATE',
						'MNRBM_USERUPDATE' => $this->session->userdata('userid')
					);
				}
			}
		}

		$hasil = $this->mst_farmasi_model->simpanNonRegister($params);
		echo json_encode($hasil);
		return false;
	}
	/* END SIMPAN NON REGISTER */

	public function tab_not_yet(){
		echo "belum dikerjakan, di skip dahulu sesuai perintah pak bos";
	}
	public function tab_barang_setara(){
		$this->load->view('master/mst_farmasi_tab_barang_setara');
	}

	public function tab_formularium(){
		$this->load->view('master/mst_farmasi_tab_formularium');
	}

	public function master_tarif_barang_medis(){

	}

	public function fields_table(){
		/* 
		function ini dibuat oleh ardhitya
		Digunakan untuk mempermudah membaca fields pada table.
		Cara penggunaannya adalah dengan menyertakan nama table pada uri params 4.
		Nilai kembalian dari fungsi ini adalah format array dari fields table.

		tambahan oleh nanda untuk menampilkan data dalam format untuk parserxml PL/SQL
		*/
		echo "***<br/>";
		echo "<b>Jika kamu tak mengerti dengan sungguh sungguh penggunaan halaman ini, sebaiknya kamu pergi saja dari pada kamu pusing lho!</b>";
		echo "<br/>";
		echo "***<br/>";
		echo "<br/>";
		echo "<br/>";

		$tables_ = strtoupper($this->uri->segment(4));
		if(!$tables_) echo "Insert table name"; 

		$data = $this->db->query("SELECT COLUMN_NAME,DATA_TYPE,DATA_LENGTH,COLUMN_ID FROM ALL_TAB_COLUMNS WHERE TABLE_NAME='$tables_' ORDER BY COLUMN_ID")->result_array();
		$a = array_map("unserialize", array_unique(array_map("serialize", $data)));
		$a = array_values($a);
		
		$string_ = '$fields = array(<br/>';
		$string_ = '$fields = array(<br/>';
		$string_ = '$fields = array(<br/>';
		$string_ = '$fields = array(<br/>';
		foreach ($a as $key => $value) {
			$string_ .= "   '".$value['COLUMN_NAME']."' => ".$value['DATA_TYPE']."_".$value['DATA_LENGTH'].",<br/>"; 
		}
		$string_ = substr($string_, 0, -6);
		$string_ .="<br/>);";
		echo "<b>VARIABLE ARRAY:</b> <br/>";
		echo "<pre>"; print_r($string_); echo "</pre>";

		$string_p = '';
		foreach ($a as $key => $value) {
			$string_p .= "  L_".$value['COLUMN_NAME']." in ".$value['DATA_TYPE'].",<br/>"; 
		}
		$string_p = substr($string_p, 0, -6);
		$string_p .="<br/>";

		echo "<b>VARIABLE PARAMETERS PROCEDURE: </b><br/>";
		echo "<pre>"; print_r($string_p); echo "</pre>";
		//tambahan oleh nanda
		$string_p = '';
		foreach ($a as $key => $value) {
			$string_p .= $value['COLUMN_NAME'].' '.$value['DATA_TYPE']."(".$value['DATA_LENGTH'].") PATH '".$value['COLUMN_NAME']."',<br/>"; 
		}
		$string_p = substr($string_p, 0, -6);
		$string_p .="<br/>";
		echo "XMLTABLE('/root/$tables_'<br>PASSING xmltype(pXML)<br>COLUMN";
		echo "<pre>"; print_r($string_p); echo "</pre>";

		$string_p = '';
		foreach ($a as $key => $value) {
			$string_p .= $value['COLUMN_NAME'].",<br/>"; 
		}
		$string_p = substr($string_p, 0, -6);
		$string_p .="<br/>";
		echo "<hr/>";
		echo "<br/>";

		echo "<b>COLUMN ONLY:</b>";
		echo "<pre>"; print_r($string_p); echo "</pre>";

		$string_p = '';
		foreach ($a as $key => $value) {
			$string_p .= $value['COLUMN_NAME']." = ".$value['COLUMN_NAME'].",<br/>"; 
		}
		$string_p = substr($string_p, 0, -6);
		$string_p .="<br/>";
		echo "<hr/>";
		echo "<br/>";

		echo "<b>COLUMN UPDATE:</b>";
		echo "<pre>"; print_r($string_p); echo "</pre>";
		echo "<hr/>";
		$string_p = '';
		foreach ($a as $key => $value) {
			$string_p .= $tables_.".".$value['COLUMN_NAME'].",<br/>"; 
		}
		$string_p = substr($string_p, 0, -6);
		$string_p .="<br/>";
		echo "<br/>";
		echo "<b>COLUMN ONLY with TABLE NAME</b>";
		echo "<pre>"; print_r($string_p); echo "</pre>";

		$string_p = '';
		foreach ($a as $key => $value) {
			$string_p .= $tables_.".".$value['COLUMN_NAME']." = TABLE_TEMP.".$value['COLUMN_NAME'].",<br/>"; 
		}
		$string_p = substr($string_p, 0, -6);
		$string_p .="<br/>";
		echo "<hr/>";
		echo "<br/>";
		echo "<b>COLUMN UPDATE with TABLE NAME:</b><br/>";
		echo "<br/>";
		echo "UPDATE SET";
		echo "<pre>"; print_r($string_p); echo "</pre>";
		
		echo "<hr/>";
		echo "<br/>";
		echo "<b>ACTIVE RECORD:</b>";
		$string_p = '';
		foreach ($a as $key => $value) {
			$string_p .= "$"."this->db->set('".$value['COLUMN_NAME']."', $".$value['COLUMN_NAME'].", TRUE); <br/>";
		}
		echo "<pre>"; print_r($string_p); echo "</pre>";
		echo "<br/>";
		echo "<pre>";
		echo "$","this->db->insert('".$tables_."');";
		echo "<br/>***";
		echo "<br/>";
		echo "$","this->db->update('".$tables_."');";
		echo "</pre>";
		echo "<br/>";
		echo "<br/>";

		# Nanank Nambahi
		echo "<hr/>";
		echo "<br/>";
		echo "<b>SELECT DATA:</b>";
		$string_p = '';
		foreach ($a as $key => $value) {
			$string_p .= "$"."this->db->select('".$value['COLUMN_NAME']." AS ".$value['COLUMN_NAME']."'); <br/>";
		}
		echo "<pre>"; print_r($string_p); echo "</pre>";
		echo "<pre>";
		echo "$","this->db->get('".$tables_."');";
		echo "</pre>";
		echo "<br/>";
		echo "<br/>";

		echo "<hr/>";

		
		echo "<br/>";
		echo "<b>GENERATE INSERT:</b>";
		echo "<pre>";
		echo "INSERT INTO " . $tables_ . " \n(";
			$f = array();
			$l = array();
			foreach($a as $k => $v){
				$f[] = "\n\t" . $v['COLUMN_NAME'];
				$l[] = "\n\t'" .$v['COLUMN_NAME']. "'";
			}
			echo implode(", ", $f) . "\n) \nVALUES \n(";
			echo implode(", ", $l) . "\n);";
			echo "</pre>";
			echo "<br/>";
			echo "<br/>";
			echo "<hr/>";

		}



		public function delete_data($id){


		/*
		TRUNCATE TABLE MST_TARIF_BARANG_MEDIS;
		TRUNCATE TABLE MAP_BRG_MEDIS_CARA_BAYAR;
		TRUNCATE TABLE MST_STOK_BRG_MEDIS;
		TRUNCATE TABLE MST_BARANG_PBF ;
		TRUNCATE TABLE MST_BARANG_MEDIS_PABRIK;
		TRUNCATE TABLE MST_ATURAN_PAKAI_BRG_MEDIS ;
		TRUNCATE TABLE MST_CARA_PAKAI_BARANG_MEDIS;
		DELETE  MST_BARANG_MEDIS ;

		*/
	}

	public function sys_log(){
		$filter = $this->uri->segment(4);
		$result = $this->db->query("SELECT * FROM SYS_LOG s WHERE s.LGS_AKSI like '%$filter%' ORDER BY s.LGS_TIME desc")->result_array();
		echo "<pre>"; print_r($result); echo "</pre>";
	} 

	public function sys_log_db(){
		$filter = $this->uri->segment(4);

		$result = $this->db->query("SELECT d.*,DBMS_LOB.substr(SLDB_ERROR, 3000) error FROM SYS_LOG_DB d WHERE d.SLDB_SPNAME LIKE '%$filter%' ORDER BY d.SLDB_TIME desc")->result_array();
		echo "<pre>"; print_r($result); echo "</pre>";
	}

	public function load_kelompok_barang(){
		$jenis_barang = $_POST['jenis_barang'];
		$kelompokbarang  = $this->mst_farmasi_model->get_by('REF_KEL_BARANG_MEDIS',array('RKBRGM_RJBRGM_KODE' =>$jenis_barang ), false, array('sortBy' => array('RKBRGM_NAMA' => 'asc')),0,1);
		echo json_encode($kelompokbarang);
	}

	public function set_gudang_default() {
		$inputs = $this->input->post('input');
		$clear = $this->mst_farmasi_model->save('MAP_UNIT_INS_GUDANG_USER', array('MUINSGU_ISDEFAULT' => '0'), array('MST_USER_MU_ID' => $inputs['set']['userid']));
		$update = $this->mst_farmasi_model->save('MAP_UNIT_INS_GUDANG_USER', array('MUINSGU_ISDEFAULT' => '1'), array('MST_USER_MU_ID' => $inputs['set']['userid'], 'MST_UNIT_INS_MINS_KODE' => $inputs['set']['kode_gudang']));
	}

	public function cariGenerik(){
		$data = $this->mst_farmasi_model->getNamaGenerikObat($_POST);
		$dataResult=array();
		foreach ($data as $key => $value) {
			$dataResult[] = array("id"=>$value['RGBRGM_KODE'], "text"=>$value['RGBRGM_NAMA']);
		}
		echo json_encode($dataResult);
	}

	public function cariDPHO(){
		$data = $this->mst_farmasi_model->getNamaObatDPHO($_POST);
		$dataResult=array();
		foreach ($data as $key => $value) {
			$dataResult[] = array("id"=>$value['MDPHO_KODE'], "text"=>$value['MDPHO_NAMA']);
		}
		echo json_encode($dataResult);
	}

	public function cariFornasKemkes(){
		$data = $this->mst_farmasi_model->getNamaFornasKemkes($_POST);

		$dataResult=array();
		foreach ($data as $key => $value) {
			$stringName = $value['MFKEMKES_KODE']." ~ ".$value['MFKEMKES_NAMA']." ".$value['MFKEMKES_SEDIAAN']." ".$value['MFKEMKES_KEKUATAN']." ".$value['MFKEMKES_SATUAN'];
			$dataResult[] = $stringName;
		}
		echo json_encode($dataResult);

	}

	public function simpanGenerikBarang(){
		$data = $this->mst_farmasi_model->simpanGenerikBarang($_POST);
		echo json_encode($data);
	}

	public function simpanDPHO(){
		$data = $this->mst_farmasi_model->simpanDPHO($_POST);
		echo json_encode($data);
	}

	public function simpanInteraksiObat(){
		$data = $this->mst_farmasi_model->simpanInteraksiObat($_POST);
		echo json_encode($data);
	}
	public function getDataInteraksiObat(){
		$data = $this->mst_farmasi_model->getDataInteraksiObat($_POST['kodeBarangGenerik']);
		echo json_encode($data);
	}
	public function hapusInteraksiObat(){
		$data = $this->db->delete('MST_INTERAKSI_BRG_MEDIS', array('REF_GNRK_BRG_KODE_A' => $_POST['REF_GNRK_BRG_KODE_A'],'REF_GNRK_BRG_KODE_B' => $_POST['REF_GNRK_BRG_KODE_B'])); 
		$data = $this->db->delete('MST_INTERAKSI_BRG_MEDIS', array('REF_GNRK_BRG_KODE_B' => $_POST['REF_GNRK_BRG_KODE_A'],'REF_GNRK_BRG_KODE_A' => $_POST['REF_GNRK_BRG_KODE_B'])); 
		echo json_encode($data);
	}
	public function getIsiObat(){
		$kodeObat = $_POST['kodeobat'];
		$data = $this->mst_farmasi_model->getIsiObat($kodeObat);
		echo json_encode($data);
	}

	public function syncLog(){

		$content = $_POST?$_POST:"TIDAK ADA";
		$fp = fopen($_SERVER['DOCUMENT_ROOT'] . "/myText.txt","wb");
		fwrite($fp,$content);
		fclose($fp);
	}

	public function get_nama_barang() {
		$nama_barang = $this->input->post('nama_barang');
		$q = $this->input->get('q');
		$q = strtolower($q);
		$q = preg_replace("/[^a-z0-9[:space:]]\-\.\,/","",$q);
		$res = $this->mst_farmasi_model->get_by('MST_BARANG_MEDIS', "lower(MBMDS_NAMA_DAGANG) like '%".strtolower($q)."%'".($nama_barang ? " AND MBMDS_NAMA_DAGANG = '".$nama_barang."'" : ""), false, array('sortBy' => array("INSTR(lower(MBMDS_NAMA_DAGANG),'$q')" => 'asc',"lower(MBMDS_NAMA_DAGANG)" => 'asc')));
		$data = array();
		if($res && count($res) > 0) {
			foreach ($res as $row) {
				$data[] = array(
					"id" => $row->MBMDS_NAMA_DAGANG,
					"value" => $row->MBMDS_NAMA_DAGANG,
					"text" => $row->MBMDS_NAMA_DAGANG,
					"disabled" => $nama_barang ? false : true
				);
			}
		}
		else {
			$data[] = array("value" => '', "text" => 'Tidak ditemukan duplikat nama barang.');
		}

		echo json_encode($data);
	}

	public function get_nama_obat() {
		$q = strtolower($this->input->get('q'));
		$nama_barang = $this->input->post('nama_barang');
		$res = $this->mst_farmasi_model->get_by('MST_BARANG_MEDIS', "lower(MBMDS_NAMA_OBAT) like '%".strtolower($q)."%'".($nama_barang ? " AND MBMDS_NAMA_OBAT = '".$nama_barang."'" : ""), false, array('sortBy' => array("INSTR(lower(MBMDS_NAMA_OBAT),'$q')" => 'asc',"lower(MBMDS_NAMA_OBAT)" => 'asc')));
		//echo "<pre>";print_r($res);  echo "<pre>";die;
		$sql="SELECT 
		MBMDS_NAMA_OBAT
		FROM MST_BARANG_MEDIS WHERE lower(MBMDS_NAMA_OBAT) like '%$q%'
		GROUP BY MBMDS_NAMA_OBAT
		ORDER BY INSTR(lower(MBMDS_NAMA_OBAT), '$q') asc, lower(MBMDS_NAMA_OBAT) ASC";
		//echo $sql;die;
		$res=$this->db->query($sql)->result();

		$data = array();
		if($res && count($res) > 0) {
			foreach ($res as $row) {
				$data[] = array(
					"id" => $row->MBMDS_NAMA_OBAT,
					"value" => $row->MBMDS_NAMA_OBAT,
					"text" => $row->MBMDS_NAMA_OBAT
				);
			}
		}
		else {
			$data[] = array("value" => '', "text" => 'Tidak ditemukan duplikat nama barang.');
		}

		echo json_encode($data);
	}

	// function downloadExcel(){                  
 //        $this->load->library('excel');                
 //        $filename = "Master_Barang_Medis.xls";
 //        $inputpost = $_POST;
 //        $data = $this->mst_farmasi_model->UnduhMaster($inputpost);


 //        $styleArray = array(
 //            'borders' => array(
 //                'allborders' => array(
 //                    'style' => PHPExcel_Style_Border::BORDER_THIN
 //                )
 //            )
 //        );

 //        $centerAlign = array(
 //            'alignment' => array(
 //                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
 //            )
 //        );

 //        $headerStyle = array(
 //            'font'  => array(
 //                'bold'  => true,                
 //                'size'  => 11                
 //            )
 //        );
 //        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);   //NO          
 //        $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(14);   //KODE BARANG
 //        $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(55);  //NAMA DAGANG
 //        $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(55);  //NAMA BARANG
 //        $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(17);  //SEDIAAN BARANG
 //        $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(19);  //KEKUATAN BARANG
 //        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(18);  //SATUAN KEKUATAN
 //        $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(17);   //VOLUME BARANG
 //        $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(16);  //SATUAN VOLUME
 //        $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(16);  //SATUAN BARANG
 //        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(36);  //NAMA PABRIK
 //        $this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);  //PENYEDIA
 //        $this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(14);   //JENIS BARANG
 //        $this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(26);  //KELOMPOK BARANG
 //        $this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(17);  //GOLONGAN OBAT
 //        $this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(14);  //STATUS SIMAK
 //        $this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(18);  //CARA PAKAI
 //        $this->excel->getActiveSheet()->getColumnDimension('R')->setWidth(18);  //STATUS NARKOTIKA
 //        $this->excel->getActiveSheet()->getColumnDimension('S')->setWidth(13);   //BARANG JADI
 //        $this->excel->getActiveSheet()->getColumnDimension('T')->setWidth(11);  //ANTIBIOTIK
 //        $this->excel->getActiveSheet()->getColumnDimension('U')->setWidth(8);  //IS AMHP
 //        $this->excel->getActiveSheet()->getColumnDimension('V')->setWidth(8);  //GENERIK
 //        $this->excel->getActiveSheet()->getColumnDimension('W')->setWidth(12);  //SITOSTATIKA
 //        $this->excel->getActiveSheet()->getColumnDimension('X')->setWidth(7);  //HERBAL
 //        $this->excel->getActiveSheet()->getColumnDimension('Y')->setWidth(8);   //IS SIGNA
 //        $this->excel->getActiveSheet()->getColumnDimension('Z')->setWidth(11);  //HOT
 //        $this->excel->getActiveSheet()->getColumnDimension('AA')->setWidth(15);  //FORMULARIUM
 //        $this->excel->getActiveSheet()->getColumnDimension('AB')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AC')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AD')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AE')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AF')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AG')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AH')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AI')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AJ')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AK')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AL')->setWidth(8);  //FORNAS   
 //        $this->excel->getActiveSheet()->getColumnDimension('AM')->setWidth(8);  //FORNAS   

 //        $this->excel->getActiveSheet()->setCellValueExplicit("A1", 'NO');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("B1", 'KODE BARANG');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("C1", 'NAMA DAGANG');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("D1", 'NAMA BARANG');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("E1", 'SEDIAAN BARANG');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("F1", 'KEKUATAN BARANG');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("G1", 'SATUAN KEKUATAN');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("H1", 'VOLUME BARANG');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("I1", 'SATUAN VOLUME');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("J1", 'SATUAN BARANG');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("K1", 'NAMA PABRIK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("L1", 'PENYEDIA');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("M1", 'JENIS BARANG');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("N1", 'KELOMPOK BARANG');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("O1", 'GOLONGAN OBAT');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("P1", 'STATUS SIMAK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("Q1", 'CARA PAKAI');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("R1", 'STATUS NARKOTIKA');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("S1", 'BARANG JADI');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("T1", 'ANTIBIOTIK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("U1", 'IS AMHP');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("V1", 'GENERIK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("W1", 'SITOSTATIKA');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("X1", 'HERBAL');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("Y1", 'IS SIGNA');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("Z1", 'HOT');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AA1",'FORMULARIUM');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AB1",'FORNAS');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AC1",'KODE_OBAT');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AD1",'KODE_SIMAK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AE1",'NAMA_BARANG_SIMAK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AF1",'GOLONGAN_SIMAK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AG1",'NAMA_BIDANG_SIMAK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AH1",'KELOMPOK_SIMAK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AI1",'SUB_KELOMPOK_SIMAK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AJ1",'SUB_SUB_KELOMPOK_SIMAK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AK1",'SATUAN_BARANG_SIMAK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AL1",'GROUP_PERSEDIAAN_SIMAK');
 //        $this->excel->getActiveSheet()->setCellValueExplicit("AM1",'NAMA_GENERIK');

 //        $this->excel->getActiveSheet()->getStyle('A1:AM1')->applyFromArray($styleArray);
 //        $this->excel->getActiveSheet()->getStyle('A1:AM1')->applyFromArray($centerAlign);
 //        $this->excel->getActiveSheet()->getStyle('A1:AM1')->applyFromArray($headerStyle);

 //        $row = 1;
 //        if($data->num_rows() > 0){
 //            $count_data = count($data->result_array());            
 //            foreach ($data->result_array() as $val => $key) {
 //                $row++;
 //                $rowBorder = $row+1;                
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(0,$row,$val+1);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(1,$row,$key['KODE_BARANG']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(2,$row,$key['NAMA_DAGANG']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(3,$row,$key['NAMA_BARANG']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(4,$row,$key['SEDIAAN_BARANG']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(5,$row,$key['KEKUATAN_BARANG']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(6,$row,$key['SATUAN_KEKUATAN']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(7,$row,$key['VOLUME_BARANG']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(8,$row,$key['SATUAN_VOLUME']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(9,$row,$key['SATUAN_BARANG']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(10,$row,$key['NAMA_PABRIK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(11,$row,$key['PENYEDIA']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(12,$row,$key['JENIS_BARANG']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(13,$row,$key['KELOMPOK_BARANG']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(14,$row,$key['GOLONGAN_OBAT']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(15,$row,$key['STATUS_SIMAK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(16,$row,$key['CARA_PAKAI']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(17,$row,$key['STATUS_NARKOTIKA']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(18,$row,$key['BARANG_JADI']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(19,$row,$key['ANTIBIOTIK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(20,$row,$key['IS_AMHP']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(21,$row,$key['GENERIK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(22,$row,$key['SITOSTATIKA']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(23,$row,$key['HERBAL']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(24,$row,$key['IS_SIGNA']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(25,$row,$key['HOT']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(26,$row,$key['FORMULARIUM']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(27,$row,$key['FORNAS']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(28,$row,$key['KODE_OBAT']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(29,$row,$key['KODE_SIMAK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(30,$row,$key['NAMA_BARANG_SIMAK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(31,$row,$key['GOLONGAN_SIMAK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(32,$row,$key['NAMA_BIDANG_SIMAK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(33,$row,$key['KELOMPOK_SIMAK']); 
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(34,$row,$key['SUB_KELOMPOK_SIMAK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(35,$row,$key['SUB_SUB_KELOMPOK_SIMAK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(36,$row,$key['SATUAN_BARANG_SIMAK']);
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(37,$row,$key['GROUP_PERSEDIAAN_SIMAK']); 
 //                $this->excel->getActiveSheet()->setCellValueByColumnAndRow(38,$row,$key['NAMA_GENERIK']);
 //                $this->excel->getActiveSheet()->getStyle('A'.$row.':AM1'.$row)->applyFromArray($styleArray);
 //            }
 //            $addOnRow1 = $rowBorder+1;
 //            $addOnRow2 = $rowBorder+2;
 //            $this->excel->getActiveSheet()->setCellValueExplicit('A'.$addOnRow1, 'Tanggal Download: '.Date("d-m-Y h:m:s"));  
 //            $this->excel->getActiveSheet()->setCellValueExplicit('A'.$addOnRow2, 'Petugas: '.$this->session->userdata('fullname'));  

 //        }        

 //        header('Set-Cookie: fileDownload=true; path=/');
 //        header('Content-Type:   application/vnd.ms-excel; charset=utf-8'); //mime type
 //        header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
 //        header('Cache-Control: max-age=0'); //no cache
 //        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
 //        $objWriter->save('php://output');  

 //    }

	public function downloadExcel() {
		$this->load->library('xlsx');
		$filename = "Master_Barang_Medis.xls";
		$inputpost = $_POST;
		$data = $this->mst_farmasi_model->UnduhMaster($inputpost);
		$array_print= array();
		foreach ($data as $key => $value) {
			$array_print[$key] = array(
				$value['KODE_BARANG'],
				$value['NAMA_DAGANG'],
				$value['NAMA_BARANG'],
				$value['SEDIAAN_BARANG'],
				$value['KEKUATAN_BARANG'],
				$value['SATUAN_KEKUATAN'],
				$value['VOLUME_BARANG'],
				$value['SATUAN_VOLUME'],
				$value['SATUAN_BARANG'],
				$value['HARGA_BARANG'],
				$value['NAMA_PABRIK'],
				$value['PENYEDIA'],
				$value['JENIS_BARANG'],
				$value['KELOMPOK_BARANG'],
				$value['GOLONGAN_OBAT'],
				$value['STATUS_SIMAK'],
				$value['CARA_PAKAI'],
				$value['STATUS_NARKOTIKA'],
				$value['BARANG_JADI'],
				$value['ANTIBIOTIK'],
				$value['IS_AMHP'],
				$value['GENERIK'],
				$value['SITOSTATIKA'],
				$value['HERBAL'],
				$value['IS_SIGNA'],
				$value['HOT'],
				$value['FORMULARIUM'],
				$value['FORNAS'],
				$value['KODE_OBAT'],
				"'".$value['KODE_SIMAK'],
				$value['NAMA_BARANG_SIMAK'],
				$value['GOLONGAN_SIMAK'],
				$value['NAMA_BIDANG_SIMAK'],
				$value['KELOMPOK_SIMAK'],
				$value['SUB_KELOMPOK_SIMAK'],
				$value['SUB_SUB_KELOMPOK_SIMAK'],
				$value['SATUAN_BARANG_SIMAK'],
				$value['GROUP_PERSEDIAAN_SIMAK'],
				$value['NAMA_GENERIK'],
				$value['BARANG_AKTIF'],
				$value['TERMAPPING_ASET'],
				$value['TERAPI_ANTIBIOTIK'],
				$value['CARA_BAYAR'],
				$value['RKT_NAMA'],
				$value['ASAL_PENGADAAN'],
			);
		}
		$header = array();
		$tableheader = array(
			"KODE BARANG",
			"NAMA DAGANG",
			"NAMA BARANG",
			"SEDIAAN BARANG",
			"KEKUATAN BARANG",
			"SATUAN KEKUATAN",
			"VOLUME BARANG",
			"SATUAN VOLUME",
			"SATUAN BARANG",
			"HARGA BARANG",
			"NAMA PABRIK",
			"PENYEDIA",
			"JENIS BARANG",
			"KELOMPOK BARANG",
			"GOLONGAN OBAT",
			"STATUS SIMAK",
			"CARA PAKAI",
			"STATUS NARKOTIKA",
			"BARANG JADI",
			"ANTIBIOTIK",
			"IS AMHP",
			"GENERIK",
			"SITOSTATIKA",
			"HERBAL",
			"IS SIGNA",
			"HOT",
			"FORMULARIUM",
			"FORNAS",
			"KODE_OBAT",
			"KODE_SIMAK",
			"NAMA_BARANG_SIMAK",
			"GOLONGAN_SIMAK",
			"NAMA_BIDANG_SIMAK",
			"KELOMPOK_SIMAK",
			"SUB_KELOMPOK_SIMAK",
			"SUB_SUB_KELOMPOK_SIMAK",
			"SATUAN_BARANG_SIMAK",
			"GROUP_PERSEDIAAN_SIMAK",
			"NAMA_GENERIK",
			"BARANG AKTIF",
			"SUDAH MAPPING ASET",
			"TERAPI ANTIBIOTIK",
			"CARA BAYAR",
			"SUB KELAS TERAPI",
			"ASAL UNIT",
		);
		array_unshift($array_print, $tableheader);
		$objWriter = new XLSXWriter();
		$objWriter->writeSheet($array_print, 'Master Barang', $header);
		header('Set-Cookie: fileDownload=true; path=/');
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8'); //mime type
		header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
		header('Cache-Control: max-age=0'); //no cache
		echo $objWriter->writeToString();
	}

	public function batch_fix_tanggal_tarif($kode_barang='') {
		@ini_set('zlib.output_compression', 0);
		@ini_set('implicit_flush', 1);
		@ob_end_clean();
		ob_implicit_flush(true);
		ob_start();
		echo "<pre>";
		echo "Starting batch fix tanggal tarif barang medis ...\n";
		ob_end_flush();
		if (!empty($kode_barang)) {
			echo "Load tarif barang medis untuk kode {$kode_barang} ...\n";
		} else {
			echo "Load semua tarif barang medis ...\n";
		}
		
		$tarif = $this->mst_farmasi_model->get_harga_barang($kode_barang);

		echo "Menghitung perpotongan tanggal tarif barang medis ...\n";
		$tarifArray = array();
		$updateArray = array('MST_TARIF_BARANG_MEDIS'=>array());
		if ($tarif) {
			foreach ($tarif as $key => $value) {
				if (empty($updateTarif[$value->MST_BARANG_MEDIS_MBMDS_KODE])) {
					$tempKode = $value->MST_BARANG_MEDIS_MBMDS_KODE;
				}
				$tarifArray[$value->MST_BARANG_MEDIS_MBMDS_KODE][] = $value;
			}
		}
		if ($tarifArray) {
			foreach ($tarifArray as $kode_brg => $row) {

				echo "Processing {$kode_brg}: ";
				foreach ($row as $key => &$value) {
					if ($key > 0) {
						$curTglAwal = dateReverse($value->MTRFBM_TGL_AWAL,'/');
						$curTglAkhir = dateReverse($value->MTRFBM_TGL_AKHIR,'/');
						$nextTglAwal = dateReverse($row[$key-1]->MTRFBM_TGL_AWAL,'/');
						$newTglAkhir = date('Y/m/d', strtotime('-1 day', strtotime($nextTglAwal)));
						$value->MTRFBM_TGL_AKHIR_NEW = date('d/m/Y', strtotime('-1 day', strtotime($nextTglAwal)));
						if ($curTglAwal >= $newTglAkhir) {
							$value->MTRFBM_TGL_AKHIR_UPD = date('d/m/Y', strtotime($curTglAwal));
						} else if ($value->MTRFBM_TGL_AKHIR_NEW != $value->MTRFBM_TGL_AKHIR) {
							$value->MTRFBM_TGL_AKHIR_UPD = $value->MTRFBM_TGL_AKHIR_NEW;
						}
						if (!empty($value->MTRFBM_TGL_AKHIR_UPD) && $value->MTRFBM_TGL_AKHIR_UPD != $value->MTRFBM_TGL_AKHIR) {
							echo "*";
							$updateArray['MST_TARIF_BARANG_MEDIS'][] = array(
								'MTRFBM_KODE' => $value->MTRFBM_KODE,
								'REF_PENYEDIA_BARANG_RPBRG_KODE' => $value->REF_PENYEDIA_BARANG_RPBRG_KODE,
								'MST_BARANG_MEDIS_MBMDS_KODE' => $value->MST_BARANG_MEDIS_MBMDS_KODE,
								'MTRFBM_HPP' => number_format($value->MTRFBM_HPP,2,',',''),
								'MTRFBM_PERSEN_PPN' => number_format($value->MTRFBM_PERSEN_PPN,2,',',''),
								'MTRFBM_NOMINAL_PPN' => number_format($value->MTRFBM_NOMINAL_PPN,2,',',''),
								'MTRFBM_DISKON' => number_format($value->MTRFBM_DISKON,2,',',''),
								'MTRFBM_MARGIN' => number_format($value->MTRFBM_MARGIN,2,',',''),
								'MTRFBM_HARGA_JUAL' => number_format($value->MTRFBM_HARGA_JUAL,2,',',''),
								'MTRFBM_HARGA_ASET' => number_format($value->MTRFBM_HARGA_ASET,2,',',''),
								'MTRFBM_NO_TRANS_AKHIR' => $value->MTRFBM_NO_TRANS_AKHIR,
								'MTRFBM_TGL_AWAL' => $value->MTRFBM_TGL_AWAL,
								'MTRFBM_TGL_AKHIR' => $value->MTRFBM_TGL_AKHIR_UPD,
								'MTRFBM_ISAKTIF' => $value->MTRFBM_ISAKTIF,
								'MTRFBM_LASTUPDATE' => 'SYSDATE',
								'MTRFBM_USERUPDATE' => $this->session->userdata('userid'),
								'MTRFBM_NETTO' => number_format($value->MTRFBM_NETTO,2,',',''),
								'MTRFBM_HDASAR' => number_format($value->MTRFBM_HDASAR,2,',',''),
							);
						}
					}
				}
				echo "\n";
			}
		}

		if (!empty($updateArray['MST_TARIF_BARANG_MEDIS'])) {
			echo "Mengupdate tanggal akhir baru tarif barang medis ...\n";
			$update = $this->mst_farmasi_model->simpanHargaBarang($updateArray);
			echo 'Berhasil mengupdate '.count($updateArray['MST_TARIF_BARANG_MEDIS']).' data.';
		} else {
			echo 'Tidak ada tanggal yang perlu diupdate.';
		}
	}

	public function hapus_tarif_barang_medis()
	{
		$params = array(
			'idTarif' =>$this->input->post('MTRFBM_KODE'),
			'kodeBarang' =>$this->input->post('MST_BARANG_MEDIS_MBMDS_KODE'),
			'tglAwal' => $this->input->post('MTRFBM_TGL_AWAL'),
			'tglAkhir' =>$this->input->post('MTRFBM_TGL_AKHIR'),
		);
		$result_proses= $this->mst_farmasi_model->hapus_master_tarif_barang_medis($params);
		echo json_encode($result_proses);
	}

	public function check_no_batch()
	{
		$params['MST_BARANG_MEDIS_MBMDS_KODE'] = trim($this->input->post('kodeBarang'));
		$params['MNBB_NO_BATCH'] = $this->input->post('noBatch');
		$data= $this->mst_farmasi_model->check_no_batch_per_barang($params);

		if($this->input->post('autoComplete')){
			foreach ($data->result_array() as $key => $value) {
				$result[]=trim($value['MNBB_NO_BATCH']); 
			}
			echo json_encode($result);
		}else{
			echo json_encode($data->row());
		}

		
	}

	public function get_petugas_pramu_farmasi(){
		$filters['nama'] = $this->input->post("nama");
		$data = $this->mst_farmasi_model->getPetugasPramuFarmasi($filters);

		if($data){
			foreach ($data as $key => $value) {
				$dataResult[] = array("id"=>$value['MPG_KODE'], "text"=>$value['MPG_NAMA']." - ".$value['MPG_NIP']);
			}
		}else{
			$dataResult[]=array();
		}
		echo json_encode($dataResult);
	}
}