<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Info_rs extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('main_model'));
        $this->menu['top_menu'] = true;
    }

    public function index($news_id='') {
        $this->menu['hide_ads'] = true;
        $data['news_id'] = $news_id;
        $data['page'] = 'home';
        /* load news for the first time, after login by: ard (optimalisasi)*/
        $news = $this->main_model->get_news();
        $news_data=array();
        if (!empty($news)) {
            foreach ($news as $key => $val) {
                $array_news[] = '<span class="tickdate">'.ucwords(strtolower($val->tanggal)).' | </span><a href="'.site_url('main/info_rs/index').'/'.$val->tbrs_id.'">'.$val->tbrs_judul_berita.'</a>';
            }
            $news_data['data']=implode(" - ", $array_news);
        }
        $data['news_data'] = json_encode($news_data);

        $data['right_flyer'] = FALSE;
        $this->render('main/view_info_rs', $data, $this->menu);
    }

    public function newsfeed(){
        $news = $this->main_model->get_news();
        if (!empty($news)) {
            $xml = '<?xml version="1.0" encoding="utf-8" ?>';
            $xml .= '<newslist title="latest news">';
            $category = array('blue','blue','blue','blue');
            // $category = array('red','green','blue','yellow');
            foreach ($news as $row) {
                $rand_keys = array_rand($category, 2);
                if (!empty($row->tbrs_link)) {
                    $link = $row->tbrs_link;
                }else{
                    $link = 'javascript:void(0)';
                }
                if (!empty($row->tbrs_userupdate)) {
                    $user = $this->main_model->get_user($row->tbrs_userupdate);
                    $user = ucwords(strtolower($user->mu_username));
                }else{
                    $user = 'admin';
                }
                $xml .= '<news category="'.$category[$rand_keys[0]].'" url="'.$link.'" date="'.$row->tanggalupdate.'">';
                $xml .= '<headline>'.$row->tbrs_judul_berita.'</headline>';
                $xml .= '<detail>'.$row->tbrs_ringkasan.'</detail>';
                $xml .= '<by>'.$user.'</by>';
                $xml .= '</news>';
            }
            $xml .= '</newslist>';
            print_r($xml);
        }
    }

    public function log_news_download_by_user() {
      $res = array();
      if (!empty($_post['id'])) {
        $res['status'] = $this->main_model->log_news_download_by_user($_post['id']);
    }
    echo json_encode($res);
}

function save_survey() {
    $insert = false;
    if (!empty($_post)) {
             /*
              *  posted data format: input_00001_00001_00001
              * 
              * index 1 - kode tab utama
              * index 2 - kode kategori
              * index 3 - kode isian (label)
              * index 4 (if any) - kode jawaban
              * 
              */
             $form_data = $_post['form_data']['at_fields'];

             $insert = $this->main_model->insert_survey($form_data);

             $this->log_activity('simpan survey', $this->session->userdata('username'), $this->session->userdata('username'), 'modul survey', 'survey', $_SERVER['remote_addr'], $insert);
         }
         $retval = array(
          'success' => $insert
      );
         echo json_encode($retval);
     }

     public function visimisi(){
        $data = array();
        $menu['active'] = 1;
        $menu['hide_ads'] = 1;
        $this->menu['top_menu'] = true;
        $this->menu['title'] = 'visi dan misi '.rs_nama;
        $this->menu['bootstrap3'] = true;
        $this->menu['bootstrap3_simplex'] = true;
        $this->render('main/view_visi_misi', $data, $this->menu, false);
    }
}