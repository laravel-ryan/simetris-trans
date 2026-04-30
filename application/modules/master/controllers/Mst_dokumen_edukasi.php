<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_dokumen_edukasi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('master_helper');
        $this->load->helper('url', 'form'); 
        $this->load->library('form_validation');
        $model = array('menu_model', 'master/mst_dokumen_edukasi_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->render('master/view_mst_dokumen_edukasi', $data, $this->menu);
    }
    public function show() {
        $this->render('master/view_dokumen_edukasi', $data, $this->menu);
    }

    public function save() {
        $response = array(
            'valid' => false,
            'sukses' => false,
            'msg' => '',
            'id'=> ''
        );
        if (!empty($_POST['nama'])) { 
            $filename = NULL; 
            if(!empty($_FILES['namaFile']['name'])){
                $path = $_FILES['namaFile']['name'];
                $ext = pathinfo($path, PATHINFO_EXTENSION); 
                $cleanTxt = str_replace(' ', '', $_POST['nama']);
                $filename =  $cleanTxt.'_' . date('Ymd').'.'.$ext;
                $purename =  $cleanTxt.'_' . date('Ymd');
            }else{
                if($_POST['oldFileName']){ $filename =  $_POST['oldFileName'];}
            }   

            $params = array(
                'MDE_KODE' => !empty($_POST['idTransaksi'])? $_POST['idTransaksi']:NULL,
                'MDE_NAMA' => $_POST['nama'],
                'MDE_NAMA_FILE' =>$filename,
                'MDE_PARENT' => !empty($_POST['parent'])? $_POST['parent']:NULL,
                'MDE_ISAKTIF' => !empty($_POST['isAktif'])? $_POST['isAktif']:1,
                'MST_UNIT_MSU_KODE' => $_POST['unit'],
                'MST_UNIT_INSTALASI_MINS_KODE' => $_POST['instalasi'],
            );

            if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
                $response['valid'] = true;
                $response['params'] = $params;
                // //upload file
                $uriDoc = NULL;
                if(!empty($_FILES['namaFile']['name'])){                  
                    //upload file baru
                    $res_upload = $this->mst_dokumen_edukasi_model->uploadFileFunc($purename, 'upload_dokumen_edukasi');
                    if ($res_upload['status'] == 0) {
                        $params['upload_file']='gagal';
                    }
                }
                
                $dataResult = $this->mst_dokumen_edukasi_model->insertDokumenEdukasi($params);
                if ($dataResult) {
                    $response['sukses'] = true;
                    $response['msg'] ='Data berhasil disimpan';
                    $response['id'] = $dataResult;
                } else {
                    $response['msg'] = 'Data gagal disimpan/diubah';
                }
            } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
                $response['valid'] = true;
                $response['params'] = $params;
                 //upload file
                if(!empty($_FILES['namaFile']['name'] )){
                     //delete file lama
                    if($_POST['oldFileName']){
                        $res_del = $this->mst_dokumen_edukasi_model->deleteFileFunc($_POST['oldFileName'], 'upload_dokumen_edukasi');
                        if ($res_del['status'] == 0) {
                           $response['delete_file_lama'] = 'gagal';
                        }
                    } 
                    //upload file baru
                    $res_upload = $this->mst_dokumen_edukasi_model->uploadFileFunc($purename, 'upload_dokumen_edukasi');
                    if ($res_upload['status'] == 0) {
                        $params['upload_file']='gagal';
                    }
                }
                $dataResult = $this->mst_dokumen_edukasi_model->updateDokumenEdukasi($params);
                if ($dataResult) {
                    $response['sukses'] = true;
                    $response['msg'] ='Data berhasil disimpan';
                    $response['data']=  $params;
                } else {
                    $response['msg'] = 'Data gagal disimpan/diubah';
                }
            } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'delete') {
                $response['valid'] = true;
                $response['params'] = $params;        
                //delete file lama
                if($_POST['oldFileName']){
                    $res_del = $this->mst_dokumen_edukasi_model->deleteFileFunc($_POST['oldFileName'], 'upload_dokumen_edukasi');
                    if ($res_del['status'] == 0) {
                       $response['delete_file_lama'] = 'gagal';
                    }
                }           
                $dataResult = $this->mst_dokumen_edukasi_model->deleteDokumenEdukasi($_POST['idTransaksi']);
                if ($dataResult) {
                    $response['sukses'] = true;
                    $response['msg'] ='Data berhasil dihapus';
                    $response['data']=  $params;
                } else {
                    $response['msg'] = 'Data gagal dihapus';
                }
            }
        } else {
            $response['msg'] = 'Data tidak valid, silahkan memasukkan no. Registrasi Pemeriksaan';
        }
        echo json_encode($response);
    }
    function getFolderParent(){
        $response = array(
            'valid' => false,
            'data' => '',
            'msg' => ''
        );
        $option = '<option value="">...</option>';
        $dataResult = $this->mst_dokumen_edukasi_model->loadFolderParent();
        if ($dataResult !== FALSE){
               $option .= '<option value="0" >...</option>';
            foreach($dataResult as $key => $value){
                $option .= '<option value="' .$value->ID. '" >' .$value->NAMA. '</option>';
            }
            $response['valid'] = true;
            $response['data'] =$option;
        }        
        echo json_encode($response);
    }
    function getDokumenEdukasi(){
        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );
        $dataResult = $this->mst_dokumen_edukasi_model->loadDokumenEdukasi($this->input->post());
        if ($dataResult !== FALSE){
            $response['valid'] = true;
            $response['data'] =$dataResult;
        }
        echo json_encode($response);
    }
     function getDokumenEdukasiAll(){
        $response = array(
            'valid' => false,
            'data' => array(),
            'msg' => ''
        );
        $dataResult = $this->mst_dokumen_edukasi_model->loadDokumenEdukasiAll();
        if ($dataResult !== FALSE){
            $response['valid'] = true;
            $response['data'] =$dataResult;
        }
        echo json_encode($response);
    }

    public function show_file( $filename, $func_name = 'upload_dokumen_edukasi'  )
    {
        $arrExt = explode(".", $filename);
        $extension = end($arrExt);
        if ($extension == 'pdf') {
            header('Content-Type: application/pdf');
            getFileServer($func_name, $filename);
            exit;
        }else if($extension == 'doc') {
            getContentFileServer($func_name, $filename, 'Content-Type: application/msword');
            exit;
        } else if($extension == 'mp4') {
            getContentFileServer($func_name, $filename, 'Content-Type: video/mp4');
            exit;
        }else if($extension == 'wmv') {
            getContentFileServer($func_name, $filename, 'Content-Type: video/x-ms-wmv');
            exit;
        }else if($extension == 'avi') {
            getContentFileServer($func_name, $filename, 'Content-Type: video/x-msvideo');
            exit;
        }else if($extension == 'png') {
            getContentFileServer($func_name, $filename, 'Content-Type: image/png');
            exit;
        }else {
            getContentFileServer($func_name, $filename, 'Content-Type: image/jpg');
            exit;
        }
    }    
    

}

/*
     * file: mst_dokumen_edukasi.php
     * location: application/controllers/master/
     */