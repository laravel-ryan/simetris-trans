<?php

/**
 * Controller Set Nomor Surat Unit
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 14-01-2021  Devita S         Initial
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Set_nomor_surat_unit extends MY_Controller {

    public function __construct() {
        parent::__construct();
		//$this->load->helper('mst_bed_rawat_helper');
        $model = array('menu_model', 'master/set_nomor_surat_unit_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
        $this->menu['active'] = 3;      
        $data['list_unitinstalasi'] = $this->set_nomor_surat_unit_model->getAllUnitInstalasi();
        $data['list_satuankerja'] = $this->set_nomor_surat_unit_model->getAllSatuanKerja();
        $data['list_modul'] = $this->set_nomor_surat_unit_model->getAllModul();
        $data['list_kategorisurat'] = $this->set_nomor_surat_unit_model->getAllKategoriSurat();
        $data['list_reftransaksiemr'] = $this->set_nomor_surat_unit_model->getRefTransaksiEMR();
        $data['nomorsuratunit'] = $this->set_nomor_surat_unit_model->get_nomorsuratunit();
        $this->render('master/set_nomor_surat_unit', $data, $this->menu);
    }
	
	public function save() {
		$issukses = '0';

		if(!empty($_POST['isAktif'])){
			$status = 1;
		}		
		else{
			$status = 0;
		}

        if(!empty($_POST['isViaEmr'])){
            $isViaEmr = 1;
        }       
        else{
            $isViaEmr = 0;
        }

        if(!empty($_POST['isPelayananPasien'])){
            $isPelayananPasien = 1;
        }       
        else{
            $isPelayananPasien = 0;
        }
        
	   $maxid = $this->set_nomor_surat_unit_model->get_max_id();
       foreach ($maxid->result() as $row) {
                    $snsu_id=$row->ID+1;
        }


        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $data = array(
                'SNSU_ID' => $snsu_id,
                'SNSU_IS_PELAYANAN_PASIEN' => $isPelayananPasien,
                'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['inputUnitInstalasi'],
                'MST_UNIT_MSU_KODE' => $_POST['inputSatuanKerja'],
                'MST_MODUL_MM_ID' => $_POST['inputModul'],    
                'SNSU_TGL_AWAL' =>   $_POST['tanggalAwal'],
                'SNSU_TGL_AKHIR' =>   $_POST['tanggalAkhir'],
                'SNSU_ISAKTIF' =>   $status,
				'SNSU_USERUPDATE' => $this->session->userdata('userid'),
                'MST_KAT_NMR_SURAT_MKNS_KODE' => $_POST['inputKategoriSurat'],
                'SNSU_LABEL' =>   $_POST['inputLabel'],
                'SNSU_RESETNO' =>   $_POST['resetNoKunjungan'],
                'SNSU_IS_VIA_EMR' =>   $isViaEmr,
                'REF_TRANS_EMR_RTE_KODE' => $_POST['inputRteKode'],
                'SNSU_ID_PARENT' => $_POST['inputIdParent']
            );
			
            $insert = $this->set_nomor_surat_unit_model->insert($data);

            if ($insert == '1') {
                $this->session->set_flashdata('success', 'Data nomor surat unit berhasil disimpan');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('tambah nomor surat unit', serialize($date), $this->session->userdata('username'), 
				'set nomor surat unit', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        } 
		
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
		
			if(!empty($_POST['isAktif'])){
            $status = 1;
            }       
            else{
                $status = 0;
            }

            if(!empty($_POST['isViaEmr'])){
                $isViaEmr = 1;
            }       
            else{
                $isViaEmr = 0;
            }

            if(!empty($_POST['isPelayananPasien'])){
                $isPelayananPasien = 1;
            }       
            else{
                $isPelayananPasien = 0;
            }

            

            $data = array(
                'SNSU_IS_PELAYANAN_PASIEN' => $isPelayananPasien,
                'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['inputUnitInstalasi'],
                'MST_UNIT_MSU_KODE' => $_POST['inputSatuanKerja'],
                'MST_MODUL_MM_ID' => $_POST['inputModul'],    
                'SNSU_TGL_AWAL' =>   $_POST['tanggalAwal'],
                'SNSU_TGL_AKHIR' =>   $_POST['tanggalAkhir'],
                'SNSU_ISAKTIF' =>   $status,
                'SNSU_USERUPDATE' => $this->session->userdata('userid'),
                'MST_KAT_NMR_SURAT_MKNS_KODE' => $_POST['inputKategoriSurat'],
                'SNSU_LABEL' =>   $_POST['inputLabel'],
                'SNSU_RESETNO' =>   $_POST['resetNoKunjungan'],
                'SNSU_IS_VIA_EMR' =>   $isViaEmr,
                'REF_TRANS_EMR_RTE_KODE' => $_POST['inputRteKode'],
                'SNSU_ID_PARENT' => $_POST['inputIdParent']
            );
			$id = $_POST['kode'];     
				
            $update = $this->set_nomor_surat_unit_model->update($data, $id);
			
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data nomor surat unit berhasil diubah');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit nomor surat unit', $_POST, $this->session->userdata('username'), 
				'nomor surat unit', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/set_nomor_surat_unit');
        
    }
	
	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $nomorsuratunit = $this->set_nomor_surat_unit_model->get_nomorsuratunit_by_id($id);			
            foreach ($nomorsuratunit->result() as $row) {
                $re_data = array(	
				'unitInstalasi' => $row->MST_UNIT_INSTALASI_MINS_KODE,
                'satker' => $row->MST_UNIT_MSU_KODE,
                'modul'=> $row->MST_MODUL_MM_ID,
                'tanggalAwal' => $row->SNSU_TGL_AWAL,
                'tanggalAkhir' => $row->SNSU_TGL_AKHIR,
                'isaktif' => $row->SNSU_ISAKTIF,
                'inputKategoriSurat' => $row->MST_KAT_NMR_SURAT_MKNS_KODE,
                'inputLabel' => $row->SNSU_LABEL,
                'resetNoKunjungan'  => $row->SNSU_RESETNO,
                'isViaEmr' => $row->SNSU_IS_VIA_EMR,
                'RteKode' => $row->REF_TRANS_EMR_RTE_KODE,
                'IdParent' => $row->SNSU_ID_PARENT,
                'isPelayananPasien' => $row->SNSU_IS_PELAYANAN_PASIEN

				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/set_nomor_surat_unit');
        }
    }
	
	public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $del_sopir = $this->set_nomor_surat_unit_model->delete($id);
            if ($del_sopir == true) {
                $this->session->set_flashdata('success', 'Data nomor surat unit berhasil dihapus');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus nomor surat unit', $_POST, $this->session->userdata('username'), 
				'nomor surat unit', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    public function load_filter_surat()
    {   
        $list = $this->set_nomor_surat_unit_model->get_datatables($this->input->post());
        $data = array();
        $no = $_POST['start'];
        
        foreach ($list->result() as $person) {


            $no++;
            $row = array();
            $row[] = $person->SNSU_ID;
            $row[] = $person->MST_UNIT_INSTALASI_MINS_KODE;
            $row[] = $person->MINS_NAMA;
            $row[] = $person->MST_UNIT_MSU_KODE;
            $row[] = $person->MSU_NAMA;
            $row[] = $person->MM_NAMA;
            $row[] = $person->SNSU_TGL_AWAL;
            $row[] = $person->SNSU_TGL_AKHIR;
            if($person->SNSU_ISAKTIF == 0){
                $row[] = '<span class="label label-important">Nonaktif</span>';
            }else{
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $person->MST_KAT_NMR_SURAT_MKNS_KODE;
            $row[] = $person->MKNS_NAMA;
            $row[] = $person->SNSU_LABEL;
            $row[] = $person->SNSU_RESETNO;
            if ($person->REF_TRANS_EMR_RTE_KODE == ''){
                $row[] = $person->REF_TRANS_EMR_RTE_KODE;
            }else{
                $row[] = $person->REF_TRANS_EMR_RTE_KODE.' ~ '.$person->RTE_NAMA;  
            }
            $row[] = $person->SNSU_ID_PARENT;

            $data[] = $row;
        }

        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->set_nomor_surat_unit_model->count_all(),
                        "recordsFiltered" => $this->set_nomor_surat_unit_model->count_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
    }

    public function load_data()
    {   

        $list = $this->set_nomor_surat_unit_model->get_nomorsuratunit();
        $data = array();
        $no = $_POST['start'];
        foreach ($list->result() as $person) {
            $no++;
            $row = array();
            $row[] = $person->SNSU_ID;
            $row[] = $person->MST_UNIT_INSTALASI_MINS_KODE;
            $row[] = $person->MINS_NAMA;
            $row[] = $person->MST_UNIT_MSU_KODE;
            $row[] = $person->MSU_NAMA;
            $row[] = $person->MM_NAMA;
            $row[] = $person->SNSU_TGL_AWAL;
            $row[] = $person->SNSU_TGL_AKHIR;
            if($person->SNSU_ISAKTIF == 0){
                $row[] = '<span class="label label-important">Nonaktif</span>';
            }else{
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $person->MST_KAT_NMR_SURAT_MKNS_KODE;
            $row[] = $person->MKNS_NAMA;
            $row[] = $person->SNSU_LABEL;
            $row[] = $person->SNSU_RESETNO;
            if ($person->REF_TRANS_EMR_RTE_KODE == ''){
                $row[] = $person->REF_TRANS_EMR_RTE_KODE;
            }else{
                $row[] = $person->REF_TRANS_EMR_RTE_KODE.' ~ '.$person->RTE_NAMA;  
            }
            
            $row[] = $person->SNSU_ID_PARENT;
            $data[] = $row;
        }

        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->set_nomor_surat_unit_model->count_all(),
                        "recordsFiltered" => $this->set_nomor_surat_unit_model->count_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
    }
	
		
}