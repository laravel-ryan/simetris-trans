<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Manual_modul_simetris extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('master/manual_modul_simetris_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->data = array();
    }

    public function index() {
        $this->data['listApplicationModul'] = $this->manual_modul_simetris_model->loadApplicationModul();
        $this->data['listApplication'] = $this->manual_modul_simetris_model->listApplication();
        $this->render('master/view_manual_modul_simetris', $this->data, $this->menu);
    }

    public function upload() {
        if (!empty($_POST['manual_name'])) {
            // $_ds          = "/";  //windows '\' linux '/'
            $_ds          = DIRECTORY_SEPARATOR;
            $_storeFolder = 'uploads' . $_ds . 'manual';
            $res = array();
            $allowedExt = array("pdf", "doc", "docx","xls","xlsx","zip","rar","jpg", "png", "mp4");

            $tempFile = $_FILES['file']['tmp_name'];
            $targetPath = FCPATH . $_storeFolder . $_ds;
            $name = pathinfo($_FILES['file']['name'], PATHINFO_FILENAME);
            $extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);

            $increment = ''; //start with no suffix
            while(file_exists($targetPath . $name . $increment . '.' . $extension)) {
                $increment++;
            }
            $basename = $name . $increment . '.' . $extension;
            $basename = str_replace(' ', '_', $basename);
            $targetFile =  $targetPath. $basename;

            if(($_FILES['file']['size'] < 100000000) && in_array($extension, $allowedExt)){
                if (move_uploaded_file($tempFile,$targetFile)) {

                    $param['modul_name'] = !empty($_POST['manual_name']) ? $_POST['manual_name'] : '';
                    $param['file_name'] = $basename;
                    $param['application_id'] = !empty($_POST['manual_application']) ? $_POST['manual_application'] : '';

                    $id = $this->manual_modul_simetris_model->saveUploadModul($param);

                    $res = array('status'=>1,'message'=>'Upload file berhasil','attachment_id'=>$id);
                } else {
                    $res = array('status'=>0,'message'=>'Terjadi kesalahan saat upload file','attachment_id'=>'');
                }
            } else {
                $res = array('status'=>0,'message'=>'File yang diperbolehkan berukuran dibawah 10MB dan berekstensi pdf,doc,docx,xls,xlsx,zip,rar,jpg,png.','attachment_id'=>'');
            }
        } else {
            $res = array('status'=>0,'message'=>'Nama modul harap dilengkapi','attachment_id'=>'');
        }

        echo json_encode($res);
    }

    public function remove() {
        if (!empty($_POST['id'])) {
            $this->manual_modul_simetris_model->deleteManualMocul($_POST['id']);
        }
    }

    public function load_manual() {
        $res = $this->manual_modul_simetris_model->loadManual($_POST);
        echo json_encode($res);
    }

    public function save_manual() {
        $res = $this->manual_modul_simetris_model->updateManual($_POST);
        echo json_encode($res);
    }
}