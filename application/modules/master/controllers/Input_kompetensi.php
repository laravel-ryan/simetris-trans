<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Created 23/10/2023
 * Rivai Ashari
 * http://mantis.simetris.net/bt/view.php?id=4916
 * 
 */

class Input_kompetensi extends MY_Controller
{
    public function __construct(){
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'MASTER - Input Kompetensi';
        //$this->menu['bootstrap3'] = TRUE;
        //$this->menu['bootstrap3_simplex'] = TRUE;
        $this->load->library(array('Pdf'));
        $this->load->helper(array('sdm_helper', 'application_helper'));
        $this->load->model(array('master/input_kompetensi_model'));
    }

    public function index() {
        $data['title'] = $this->menu['title'];

        $tab = $this->input->get("tab");
        switch ( $tab ) {
            case 'template_jenis':
                $tab = "inputJenisKompetensi";
                $current_tab = 'template_jenis';
                $view_file = "master/kompetensi_template/view_mst_kompetensi";
                $title = 'Input Kompetensi';
                $sub_title = 'Jenis Kompetensi';
            break;

            case 'template_kewenangan':
                $tab = "inputKewenanganKompetensi";
                $current_tab = 'template_kewenangan';
                $view_file = "master/kompetensi_template/view_mst_kewenangan";
                $title = 'Input Kompetensi';
                $sub_title = 'Kewenagan Kompetensi';
            break;

            case 'template_mapping':
                $tab = "";
                $current_tab = 'template_mapping';
                $view_file = "master/kompetensi_template/view_map_kewenangan_kompetensi_pegawai";
                $title = 'Input Kompetensi';
                $sub_title = 'MAP Kewenagan Kompetensi';
            break;
            
            default:
                $tab = "inputJenisKompetensi";
                $current_tab = 'template_jenis';
                $view_file = "master/kompetensi_template/view_mst_kompetensi";
                $title = 'Input Kompetensi';
                $sub_title = 'Jenis Kompetensi';
            break;
        }

        $data['title'] = $title;
        $data['title_sub'] = $sub_title;

        $data['lv_parent'] = $this->input_kompetensi_model->m_parent_ketenagakerjaan();
        $data['lv_type'] = array(
            array('KODE' => 'A', 'NAMA' => 'All',),
            array('KODE' => '1', 'NAMA' => 'Medis/Paramedis'),
            array('KODE' => '2', 'NAMA' => 'Non Medis')
        );
        $data['lv_sub_type'] = array(
            array('KODE' => 'A', 'NAMA' => 'All',),
            array('KODE' => '1.1', 'NAMA' => 'Dokter'),
            array('KODE' => '1.2', 'NAMA' => 'Perawat/Bidan'),
            array('KODE' => '1.3', 'NAMA' => 'Nakes Lain'),
            array('KODE' => '1.4', 'NAMA' => 'Penunjang Medis'),
            array('KODE' => '2.1', 'NAMA' => 'Non Medis')
        );
        $data['lv_sub_type_medis'] = array(
            array('KODE' => '1.1', 'NAMA' => 'Dokter'),
            array('KODE' => '1.2', 'NAMA' => 'Perawat/Bidan'),
            array('KODE' => '1.3', 'NAMA' => 'Nakes Lain'),
            array('KODE' => '1.4', 'NAMA' => 'Penunjang Medis')
        );
        $data['lv_sub_type_non_medis'] = array(
            array('KODE' => '2.1', 'NAMA' => 'Non Medis')
        );
        $arrayJenisKetenagakerjaan = array();
        $data['jenisKetenagakerjaan'] = '';
        $data['optionsJenisKetenagakerjaan'] = '';
        $jenisKetenagakerjaan = $this->input_kompetensi_model->getJenisKetenagakerjaan()->result();
        if (!empty($jenisKetenagakerjaan)) {
            foreach ($jenisKetenagakerjaan as $row) {
                array_push($arrayJenisKetenagakerjaan, $row->NAMA);
            }
        }


        $data['ketenagakerjaan'] = $this->input_kompetensi_model->m_jenis_ketenagakerjaan();
        $data['jenis'] = $this->input_kompetensi_model->m_jenis();
        $data['kewenangan'] = $this->input_kompetensi_model->m_parent_ketenagakerjaan();
        $data['smf'] = $this->input_kompetensi_model->m_smf();

        $getDataKfk = $this->input_kompetensi_model->getMasterKFK();
        $data['kfk'] = $getDataKfk->result_array();
        $data['perawat'] = $this->input_kompetensi_model->m_perawat();
        $data['jenjang'] = $this->input_kompetensi_model->m_jenjang();
        $data['areaKlinis'] = $this->input_kompetensi_model->getAreaKlinis();

        $getAreaKlinis =  $this->input_kompetensi_model->getAreaKlinis();
        $dataAreaKlinis = [];
        foreach($getAreaKlinis->result() as $row){
            $exp = explode('|',$row->KODE_TENAGA_KERJA);
            foreach($exp as $kd){
                $dataAreaKlinis[$kd][] = array("id" => trim($row->KODE), "text" => $row->NAMA);
            }
        }

        $dataKfk = [];
        foreach($getDataKfk->result() as $kfk){
            $is_disabled = ($kfk->TAMPIL == 1)?0:1;
            $dataKfk[$kfk->KODE_AREA_KLINIS][] = array("id" => trim($kfk->KODE), "text" => $kfk->NAMA, "is_disabled" => $is_disabled);
        }

        $data['dataAreaKlinis'] = $dataAreaKlinis;
        $data['dataKfk'] = $dataKfk;
        $data['jenisKetenagakerjaan'] = json_encode($jenisKetenagakerjaan);
        $data['optionsJenisKetenagakerjaan'] = json_encode($arrayJenisKetenagakerjaan);
        $data['ketenagakerjaan'] = $this->input_kompetensi_model->m_jenis_ketenagakerjaan();


         # n_n
        # 02/09/2024
        # add popup set default entry form isian jenis kompetensi
        if( !empty($tab) )
        {

            $isShowPopup = true;
            if( $this->session->userdata( $tab ) ){
                $isShowPopup = false;
            }

            // /pr( $this->session->userdata );

            $data['defaultTipePegawai'] = '';
            $data['defaultSubTipePegawai'] = '';
            $data['defaultJenisKetenagaKerjaan'] = '';

            if( !$isShowPopup ){   
                $data[$tab] = $this->session->userdata[$tab] ;

                foreach( $data['lv_type']  as $tipe ){
                    if( $data[$tab]['tipePegawai'] == $tipe['KODE'] ){
                        $data['defaultTipePegawai'] = $tipe['NAMA'];
                        break;
                    }
                }

                foreach( $data['lv_sub_type']  as $sub_tipe ){
                    if( $data[$tab]['subTipePegawai'] == $sub_tipe['KODE'] ){
                        $data['defaultSubTipePegawai'] = $sub_tipe['NAMA'];
                        break;
                    }
                }

                foreach( $data['ketenagakerjaan']  as $jns_tenaga_kerja ){
                    if( $data[$tab]['jenisKetenagaKerjaan'] == $jns_tenaga_kerja['id'] ){
                        $data['defaultJenisKetenagaKerjaan'] = $jns_tenaga_kerja['nama'];
                        break;
                    }
                }

            }else{
                $data[$tab] = array();
            }

            $data['showPopupDefaultEntri'] = $isShowPopup;
        }
        # n_n

        //pr($this->session->userdata);

        $data['current_tab'] = $current_tab;
        $data['tab_content'] = $this->load->view($view_file, $data, true);

        $this->render('master/view_input_kompetensi.php', $data, $this->menu, false);
    }




    public function load_data()
    {
        $param = $this->input->get();
        $data = array();
        $db_data = $this->input_kompetensi_model->get_data($param);
        if($db_data->num_rows() > 0){
            $data = $db_data->result();
            if($param["segment"] == 'jenis'){
                $r_jenis = array();
                foreach($data as $x => $val) {
                    $data[$x]->RJKPRS_JENIS_KETENAGAKERJAAN_TEXT = '';
                    if(!empty($val->RJKPRS_JENIS_KETENAGAKERJAAN)){
                        $parm_ket = explode('|',$val->RJKPRS_JENIS_KETENAGAKERJAAN);
                        $db_data_ket = $this->input_kompetensi_model->m_ketenagakerjaan_in($parm_ket);
                        if(count($db_data_ket)>0){
                            $data[$x]->RJKPRS_JENIS_KETENAGAKERJAAN_TEXT = $db_data_ket;
                        }
                    }
                }
            }
        }
        echo json_encode( $data );
    }

    public function search_data($param_local = array(), $return_format = 'json')
    {
        $param = $this->input->get();
        if($param_local){
            $param = $param_local;
        }
        $data = array();
        $db_data = $this->input_kompetensi_model->search_data($param);
        if($db_data->num_rows() > 0){
            $data = $db_data->result();
        }

        if($return_format == 'json'){
            echo json_encode( $data );
        }
        if($return_format = 'array'){
            return $data;
        }

    }

    public function save()
    {
        $response = array();
        if( $this->input->post() )
        {
            $segment = $this->input->post('segment');
            switch ($segment) {
                case 'jenis':
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_type','Type Pegawai','required');
                    $this->form_validation->set_rules('input_sub_type','Sub Type Pegawai','required');
                    $this->form_validation->set_rules('input_nama','Nama','required');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');
                    $data_checker = $this->input_kompetensi_model->check_data($param);
                    if($data_checker->num_rows() > 0 ){
                        $compare_data = $data_checker->row_array();
                        if($compare_data['RJKPRS_KODE'] == $param['id_check']){
                            $pass = true;
                        }else{
                            $pass = false;
                        }
                    }else{
                        $pass = true;
                    }

                    if( $this->form_validation->run() == FALSE ){
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">'.validation_errors().'</div>');
                    }else{
                        $post_data = $this->input->post();
                        $save_data = $this->input_kompetensi_model->save_data( $post_data );
                        if( $save_data ){
                            $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                        }else{
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                        }
                    }
                    echo json_encode( $response );
                    break;

                case 'kewenangan':
                        // var_dump($this->input->post());die();
                    $this->load->library("form_validation");
                    $this->form_validation->set_rules('input_type','Type Pegawai','required');
                    $this->form_validation->set_rules('input_sub_type','Sub Type Pegawai','required');
                    $this->form_validation->set_rules('input_nama','Nama','required');
                    $this->form_validation->set_rules('input_parent','Parent','max_length[5]');
                    $this->form_validation->set_error_delimiters('<div>', '</div>');

                    $param['id_check'] = $this->input->post('input_id');
                    $param['segment'] = $this->input->post('segment');
                    if( $this->form_validation->run() == FALSE ){
                        $response = array("status" => 0, "msg" => '<div class="alert alert-danger">'.validation_errors().'</div>');
                    }else{
                        $post_data = $this->input->post();
                        $save_data = $this->input_kompetensi_model->save_data( $post_data );
                        if( $save_data ){
                            $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil disimpan</div>');
                        }else{
                            $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal disimpan. Silahkan hubungi Administrator</div>');
                        }
                    }
                    echo json_encode( $response );
                    break;
                
                default:
                    $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Segment Tidak Diketahui. Silahkan hubungi Administrator</div>');
                    echo json_encode( $response );
            }
        }
    }

    public function delete()
    {
        if( $this->input->post('id') )
        {
            $id = $this->input->post('id');
            $segment = $this->input->post('segment');
            $delete = $this->input_kompetensi_model->delete_data($id, $segment);
            echo (int)$delete;
        }
    }

    public function get_new_id(){
        $segment = $this->input->post('segment');
        $new_id = $this->input_kompetensi_model->get_id($segment);

        $re_data = array(
            'newCode' => $new_id,
        );
        echo json_encode($re_data);
    }

    //load template
    public function template_jenis(){
        $data['title'] = 'Input Data Jenis Kompetensi';
        $data['title_sub'] = 'Jenis Kompetensi';
        $data['lv_type'] = array(
            array('KODE' => 'A', 'NAMA' => 'All',),
            array('KODE' => '1', 'NAMA' => 'Medis/Paramedis'),
            array('KODE' => '2', 'NAMA' => 'Non Medis')
        );
        $data['lv_sub_type'] = array(
            array('KODE' => 'A', 'NAMA' => 'All',),
            array('KODE' => '1.1', 'NAMA' => 'Dokter'),
            array('KODE' => '1.2', 'NAMA' => 'Perawat/Bidan'),
            array('KODE' => '1.3', 'NAMA' => 'Nakes Lain'),
            array('KODE' => '1.4', 'NAMA' => 'Penunjang Medis'),
            array('KODE' => '2.1', 'NAMA' => 'Non Medis')
        );
        $data['lv_sub_type_medis'] = array(
            array('KODE' => '1.1', 'NAMA' => 'Dokter'),
            array('KODE' => '1.2', 'NAMA' => 'Perawat/Bidan'),
            array('KODE' => '1.3', 'NAMA' => 'Nakes Lain'),
            array('KODE' => '1.4', 'NAMA' => 'Penunjang Medis')
        );
        $data['lv_sub_type_non_medis'] = array(
            array('KODE' => '2.1', 'NAMA' => 'Non Medis')
        );
        $arrayJenisKetenagakerjaan = array();
        $data['jenisKetenagakerjaan'] = '';
        $data['optionsJenisKetenagakerjaan'] = '';
        $jenisKetenagakerjaan = $this->input_kompetensi_model->getJenisKetenagakerjaan()->result();
        if (!empty($jenisKetenagakerjaan)) {
            foreach ($jenisKetenagakerjaan as $row) {
                array_push($arrayJenisKetenagakerjaan, $row->NAMA);
            }
        }
        $data['jenisKetenagakerjaan'] = json_encode($jenisKetenagakerjaan);
        $data['optionsJenisKetenagakerjaan'] = json_encode($arrayJenisKetenagakerjaan);
        $data['ketenagakerjaan'] = $this->input_kompetensi_model->m_jenis_ketenagakerjaan();
        # n_n
        # 02/09/2024
        # add popup set default entry form isian jenis kompetensi
        $isShowPopup = true;
        if( $this->session->userdata('inputJenisKompetensi') ){
            $isShowPopup = false;
        }

        $data['defaultTipePegawai'] = '';
        $data['defaultSubTipePegawai'] = '';
        $data['defaultJenisKetenagaKerjaan'] = '';

        if( !$isShowPopup ){   
            $data['sessionInputKompetensiSaved'] = $this->session->userdata['inputJenisKompetensi'] ;

            foreach( $data['lv_type']  as $tipe ){
                if( $data['sessionInputKompetensiSaved']['tipePegawai'] == $tipe['KODE'] ){
                    $data['defaultTipePegawai'] = $tipe['NAMA'];
                    break;
                }
            }

            foreach( $data['lv_sub_type']  as $sub_tipe ){
                if( $data['sessionInputKompetensiSaved']['subTipePegawai'] == $sub_tipe['KODE'] ){
                    $data['defaultSubTipePegawai'] = $sub_tipe['NAMA'];
                    break;
                }
            }

            foreach( $data['ketenagakerjaan']  as $jns_tenaga_kerja ){
                if( $data['sessionInputKompetensiSaved']['jenisKetenagaKerjaan'] == $jns_tenaga_kerja['id'] ){
                    $data['defaultJenisKetenagaKerjaan'] = $jns_tenaga_kerja['nama'];
                    break;
                }
            }

        }else{
            $data['sessionInputKompetensiSaved'] = array();
        }

        $data['showPopupDefaultEntri'] = $isShowPopup;
        # n_n

        //$this->load->view('master/kompetensi_template/view_mst_kompetensi.php', $data);
        $this->render('master/kompetensi_template/view_mst_kompetensi.php', $data);
    }

    public function template_kewenangan(){
        $data['title'] = 'Input Data Kewenagan Kompetensi';
        $data['title_sub'] = 'Kewenagan Kompetensi';
        $data['lv_parent'] = $this->input_kompetensi_model->m_parent_ketenagakerjaan();
        $data['lv_type'] = array(
            array('KODE' => 'A', 'NAMA' => 'All',),
            array('KODE' => '1', 'NAMA' => 'Medis/Paramedis'),
            array('KODE' => '2', 'NAMA' => 'Non Medis')
        );
        $data['lv_sub_type'] = array(
            array('KODE' => 'A', 'NAMA' => 'All',),
            array('KODE' => '1.1', 'NAMA' => 'Dokter'),
            array('KODE' => '1.2', 'NAMA' => 'Perawat/Bidan'),
            array('KODE' => '1.3', 'NAMA' => 'Nakes Lain'),
            array('KODE' => '1.4', 'NAMA' => 'Penunjang Medis'),
            array('KODE' => '2.1', 'NAMA' => 'Non Medis')
        );
        $data['lv_sub_type_medis'] = array(
            array('KODE' => '1.1', 'NAMA' => 'Dokter'),
            array('KODE' => '1.2', 'NAMA' => 'Perawat/Bidan'),
            array('KODE' => '1.3', 'NAMA' => 'Nakes Lain'),
            array('KODE' => '1.4', 'NAMA' => 'Penunjang Medis')
        );
        $data['lv_sub_type_non_medis'] = array(
            array('KODE' => '2.1', 'NAMA' => 'Non Medis')
        );
        $arrayJenisKetenagakerjaan = array();
        $data['jenisKetenagakerjaan'] = '';
        $data['optionsJenisKetenagakerjaan'] = '';
        $jenisKetenagakerjaan = $this->input_kompetensi_model->getJenisKetenagakerjaan()->result();
        if (!empty($jenisKetenagakerjaan)) {
            foreach ($jenisKetenagakerjaan as $row) {
                array_push($arrayJenisKetenagakerjaan, $row->NAMA);
            }
        }
        $data['jenisKetenagakerjaan'] = json_encode($jenisKetenagakerjaan);
        $data['optionsJenisKetenagakerjaan'] = json_encode($arrayJenisKetenagakerjaan);
        $data['ketenagakerjaan'] = $this->input_kompetensi_model->m_jenis_ketenagakerjaan();
        //$this->load->view('master/kompetensi_template/view_mst_kewenangan.php', $data);
        $this->render('master/kompetensi_template/view_mst_kewenangan.php', $data);
    }

    public function template_mapping(){
        $data['title'] = 'Input Data MAP Kewenagan Kompetensi';
        $data['title_sub'] = 'MAP Kewenagan Kompetensi';
        $data['ketenagakerjaan'] = $this->input_kompetensi_model->m_jenis_ketenagakerjaan();
        $data['jenis'] = $this->input_kompetensi_model->m_jenis();
        $data['kewenangan'] = $this->input_kompetensi_model->m_parent_ketenagakerjaan();
        $data['smf'] = $this->input_kompetensi_model->m_smf();
        $data['kfk'] = $this->input_kompetensi_model->getMasterKFK()->result_array();
        $data['perawat'] = $this->input_kompetensi_model->m_perawat();
        $data['jenjang'] = $this->input_kompetensi_model->m_jenjang();
        $data['lv_type'] = array(
            'A'=>'All',
            '1'=>'Medis/paramedis',
            '2'=>'Non Medis',
        );
        $data['lv_sub_type'] = array(
            'A'=>'All',
            '1.1'=>'Dokter',
            '1.2'=>'Perawat/Bidan',
            '1.3'=>'Nakes Lain',
            '1.4'=>'Penunjang Medis',
            '2.1'=>'Non Medis',
        );
        // echo "<pre>"; print_r($data); echo "</pre>"; die;
        $arrayJenisKetenagakerjaan = array();
        $data['jenisKetenagakerjaan'] = '';
        $data['optionsJenisKetenagakerjaan'] = '';
        $jenisKetenagakerjaan = $this->input_kompetensi_model->getJenisKetenagakerjaan()->result();
        if (!empty($jenisKetenagakerjaan)) {
            foreach ($jenisKetenagakerjaan as $row) {
                array_push($arrayJenisKetenagakerjaan, $row->NAMA);
            }
        }

        $data['areaKlinis'] = $this->input_kompetensi_model->getAreaKlinis();
        $data['jenisKetenagakerjaan'] = json_encode($jenisKetenagakerjaan);
        $data['optionsJenisKetenagakerjaan'] = json_encode($arrayJenisKetenagakerjaan);
        $this->load->view('master/kompetensi_template/view_map_kewenangan_kompetensi_pegawai.php', $data);
        $this->render('master/kompetensi_template/view_map_kewenangan_kompetensi_pegawai.php', $data);
    }

    // ==============================================================================
    // START JENIS KOMPETENSI
    public function load_jenis_ketenagakerjaan(){
        $response = array(
            'status'=> false,
            'msg'=> '',
        );

        $jenis = !empty( $this->input->post('jenis')) ?  $this->input->post('jenis'): '';
        $p_inpur = array(
            'RJKTK_TIPE'=> $jenis
        );
        $res = $this->input_kompetensi_model->m_jenis_ketenagakerjaan($p_inpur);
        if($res){
            $response = array(
                'status'=> true,
                'data'=> $res,
            );
        }
        echo json_encode( $response );
    }

    public function load_map_kewenangan()
    {
        $response = array(
            'data' => array()
        );

        $post = $this->input->post();
        $data = $this->input_kompetensi_model->dbGetDataMappingKewenangan($post);

        if ($data->num_rows() > 0) {
            $response['data'] = $data->result_array();
        }

        echo json_encode($response);
    }

    public function load_detail_mapping_kewenangan()
    {
        $response = array(
            'data' => array()
        );

        $post = $this->input->post();
        $data = $this->input_kompetensi_model->dbGetDetailMappingKewenangan($post);


        if( empty($post['id_mapping_kewenangan']) ){
            if ($data->num_rows() > 0) {
                $response['data'] = $data->result_array();
            }
        }else{
            $row = $data->row();

            $select2_smf = $select2_kfk = $select2_area_klinis = $select2_level = $select2_jenjang = [];
            if( !empty($row->KODE_SMF) ){
                $explode_smf_kode = explode(",",$row->KODE_SMF);
                $explode_smf_nama = explode(",",$row->KODE_NAMA);
                for($i=0; $i<count($explode_smf_kode); $i++){
                    $select2_smf[] = array("id" => (int)$explode_smf_kode[$i],"text" => $explode_smf_nama[$i]);
                }
            }

            if( !empty($row->KODE_AREA_KLINIS) ){
                $explode_kode_arklin = explode(",",$row->KODE_AREA_KLINIS);
                $explode_nama_arklin = explode(",",$row->NAMA_AREA_KLINIS);
                for($j=0; $j<count($explode_kode_arklin); $j++){
                    $select2_area_klinis[] = array("id" => (int)$explode_kode_arklin[$j],"text" => $explode_nama_arklin[$j]);
                }
            }

            if( !empty($row->KODE_KFK) ){
                $explode_kode_kfk = explode(",",$row->KODE_KFK);
                $explode_nama_kfk = explode(",",$row->NAMA_KFK);
                for($k=0; $k<count($explode_kode_kfk); $k++){
                    $select2_kfk[] = array("id" => (int)$explode_kode_kfk[$k],"text" => $explode_nama_kfk[$k]);
                }
            }

            if( !empty($row->KODE_LEVEL_PK_PERAWAT) ){
                $explode_kode_level_prwt = explode(",",$row->KODE_LEVEL_PK_PERAWAT);
                $explode_nama_level_prwt = explode(",",$row->NAMA_LEVEL_PK_PERAWAT);
                for($m=0; $m<count($explode_kode_level_prwt); $m++){
                    $select2_level[] = array("id" => (int)$explode_kode_level_prwt[$m],"text" => $explode_nama_level_prwt[$m]);
                }
            }

            if( !empty($row->KODE_JENJANG) ){
                $explode_kode_jenjang= explode(",",$row->KODE_JENJANG);
                $explode_nama_jenjang = explode(",",$row->NAMA_JENJANG);
                for($n=0; $n<count($explode_kode_jenjang); $n++){
                    $select2_jenjang[] = array("id" => (int)$explode_kode_jenjang[$n],"text" => $explode_nama_jenjang[$n]);
                }
            }



            $row->SELECTED_SMF = $select2_smf;
            $row->SELECTED_KFK = $select2_kfk;
            $row->SELECTED_AREA_KLINIS = $select2_area_klinis;
            $row->SELECTED_LEVEL_PERAWAT = $select2_level;
            $row->SELECTED_JENJANG = $select2_jenjang;

            $row->EXP_SMF = !empty($row->KODE_SMF) ? explode(",", $row->KODE_SMF) : null;
            $row->EXP_AREA_KLINIS = !empty($row->KODE_AREA_KLINIS) ? explode(",", $row->KODE_AREA_KLINIS) : null;
            $row->EXP_KFK = !empty($row->KODE_KFK) ? explode(",", $row->KODE_KFK) : null;
            $row->EXP_LEVEL_PERAWAT = !empty($row->KODE_LEVEL_PK_PERAWAT) ? explode(",", $row->KODE_LEVEL_PK_PERAWAT) : null;
            $row->EXP_KODE_JENJANG = !empty($row->KODE_JENJANG) ? explode(",", $row->KODE_JENJANG) : null;
            $row->master = $this->load_select2_data(null, true);

            $response = $row;
        }

        echo json_encode($response);
    }


    public function load_select2_data( $index = null, $return = false )
    {
        $params = $this->input->post();
        $kd_area_klinis = !empty($params['kd_area_klinis']) ? explode(",",$params['kd_area_klinis']) : [];
        $kd_ketenagakerjaan = $params['kd_ketenagakerjaan'];

        $dbQueryAreaKlinis = $this->input_kompetensi_model->getAreaKlinis( $kd_ketenagakerjaan );
        $dbQueryKfk = $this->input_kompetensi_model->getMasterKFK( $kd_area_klinis, $kd_ketenagakerjaan );
        $dbQueryLevelPerawat = $this->input_kompetensi_model->getMasterLevelPerawat();
        $dbQueryJenjang = $this->input_kompetensi_model->getMasterJenjang();
        $dbQuerySmf = $this->input_kompetensi_model->getMasterSMF();

        $result = [];
        foreach($dbQueryAreaKlinis->result() as $rowAreaKlinis){
            $result['areaklinis'][] = array("id" => $rowAreaKlinis->KODE, "text" => $rowAreaKlinis->NAMA);
        }

        foreach($dbQueryKfk->result() as $rowKfk){
            $result['kfk'][] = array("id" => $rowKfk->KODE, "text" => $rowKfk->NAMA_KFK);
        }

        foreach($dbQueryLevelPerawat->result() as $rowLevelPerawat){
            $result['levelperawat'][] = array("id" => $rowLevelPerawat->KODE, "text" => $rowLevelPerawat->NAMA);
        }

        foreach($dbQueryJenjang->result() as $rowJenjang){
            $result['jenjang'][] = array("id" => $rowJenjang->KODE, "text" => $rowJenjang->NAMA);
        }

        foreach($dbQuerySmf->result() as $rowSmf){
            $result['smf'][] = array("id" => $rowSmf->KODE, "text" => $rowSmf->NAMA);
        }

        $response = $result;
        if( !empty($index) ){
            $response = $result[$index];
        }

        if( $return ){
            return $result;
        }

        echo json_encode( $response );
        exit;
    }



    public function loadHotData() {
        $response = array(
            'data' => array()
        );

        $post = $this->input->post();
        $data = $this->input_kompetensi_model->dbGetDataJenisKompetensi($post);

        if ($data->num_rows() > 0) {
            $response['data'] = $data->result_array();
        }

        echo json_encode($response);
    }

    public function saveJenisKompetensi() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid'
        );

        # n_n
        # 30/08/2024
        # 1. Change Validation Logic
        # 2. Bug Error "Terdapat <b>nama bidang pelatihan</b> yang kosong! Mohon lengkapi dahulu sebelum menyimpan" dan berhasil simpan
  
        $postData = $this->input->post();
        if( !empty($postData) )
        {
            # Validation
            $error = 0;
            $errorSameSentence = 0;
            foreach($postData['data'] as $row){
                if (empty($row['NAMA']) || empty($row['KODE_TIPE_PEGAWAI']) || empty($row['KODE_SUB_TIPE_PEGAWAI']) || empty($row['JENIS_KODE'])) {
                    $error++;
                }
            }



            $errorDuplikatNama = array();
            foreach($postData['data'] as $row)
            {
                if( empty($row['KODE']) )
                {
                    $string = trim( strtolower($row['NAMA']) );
                    $this->db->where("RJKPRS_JENIS_KETENAGAKERJAAN", $row['KODE_JENIS_KETENAGAKERJAAN']);
                    $this->db->where("LOWER(RJKPRS_NAMA)", $string );
                    $get = $this->db->get("REF_JENIS_KOMPETENSI_PEG_RS");

                    if($get->num_rows() > 0){
                        $row = $get->row();
                        $errorDuplikatNama[] = $row->RJKPRS_NAMA;
                    }
                }
            }


            if( count($errorDuplikatNama) > 0 )
            {
                $nama = implode(", ", $errorDuplikatNama);
                $response['status'] = 0;
                $response['msg'] = "Jenis Kompetensi <b style='color:red'>{$nama}</b> sudah ada. Silahkan input jenis kompetensi yang lain";
                echo json_encode($response);
                exit;
            }

            if( $error == 0 )
            {


                $saveData = $this->input_kompetensi_model->dbSaveJenisKompetensi($postData['data']);
                if($saveData){
                    $response['status'] = 1;
                    $response['msg'] = "Data berhasil disimpan";
                }
                else
                {
                    $response['status'] = 0;
                    $response['msg'] = "Data gagal disimpan. Silahkan ulangi";
                }
            }
            else
            {
                $response['status'] = 0;
                $response['msg'] = "Terdapat form yang masih kosong. Silahkan lengkapi form";
            }
        }

        echo json_encode($response);
        exit;
    }

    public function delete_kompetensi()
    {
        $kodeKompetensi = $this->input->post("kodeKompetensi");
        if( !empty($kodeKompetensi) ){
            $response = $this->input_kompetensi_model->deleteJenisKompetensi($kodeKompetensi);
        }else{
            $response = array("status" => 0, "message" => "Invalid Kode Kompetensi");
        }
        echo json_encode($response);
        exit;
    }

    // END JENIS KOMPETENSI
    // ==============================================================================

    // ==============================================================================
    // START KEWENANGAN KOMPETENSI

    public function loadDataKewenangan() {
        $response = array(
            'data' => array()
        );

        $post = $this->input->post();
        $data = $this->input_kompetensi_model->dbGetDataKewenanganKompetensi($post);

        if ($data->num_rows() > 0) {
            $response['data'] = $data->result_array();
        }

        echo json_encode($response);
    }

    public function loadDataKewenanganbyKetenagakerjaan() {
        $response = array(
            'data' => array()
        );

        $data = $this->input_kompetensi_model->dbGetDataKewenanganKompetensi($this->input->get());

        if ($data->num_rows() > 0) {
            foreach ($data->result() as $value) {
                $response['data'][] = array(
                    "id" => $value->KODE,
                    "value" => $value->KODE,
                    "text" => $value->NAMA,
                    "KODE" => $value->KODE,
                    "NAMA" => $value->NAMA,
                    "KETERANGAN" => $value->KETERANGAN,
                    "KODE_TIPE_PEGAWAI" => $value->KODE_TIPE_PEGAWAI,
                    "TIPE_PEGAWAI" => $value->TIPE_PEGAWAI,
                    "KODE_SUB_TIPE_PEGAWAI" => $value->KODE_SUB_TIPE_PEGAWAI,
                    "SUB_TIPE_PEGAWAI" => $value->SUB_TIPE_PEGAWAI,
                    "KODE_JENIS_KETENAGAKERJAAN" => $value->KODE_JENIS_KETENAGAKERJAAN,
                    "JENIS_KETENAGAKERJAAN" => $value->JENIS_KETENAGAKERJAAN,
                    "ISAKTIF" => $value->ISAKTIF
                );
            }
        }

        echo json_encode($response);
    }

    public function saveKewenangan() {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid'
        );

         # n_n
        # 30/08/2024
        # 1. Change Validation Logic
        # 2. Bug Error "Terdapat <b>nama bidang pelatihan</b> yang kosong! Mohon lengkapi dahulu sebelum menyimpan" dan berhasil simpan
  
        $postData = $this->input->post();
        if( !empty($postData) )
        {
            # Validation
            $error = 0;
            foreach($postData['data'] as $row){
                if (empty($row['NAMA']) || empty($row['KODE_TIPE_PEGAWAI']) || empty($row['KODE_SUB_TIPE_PEGAWAI']) ) {
                    $error++;
                }
            }

            $errorDuplikatNama = array();
            foreach($postData['data'] as $row)
            {
                if( empty($row['KODE']) )
                {
                    $string = trim( strtolower($row['NAMA']) );
                    $this->db->where("MKKPRS_JENIS_KETENAGAKERJAAN", $row['KODE_JENIS_KETENAGAKERJAAN']);
                    $this->db->where("LOWER(MKKPRS_NAMA_KOMPETENSI)", $string );
                    $get = $this->db->get("MST_KEWENANGAN_KOMPET_PEG_RS");

                    if($get->num_rows() > 0){
                        $row = $get->row();
                        $errorDuplikatNama[] = $row->MST_KEWENANGAN_KOMPET_PEG_RS;
                    }
                }
            }


            if( count($errorDuplikatNama) > 0 )
            {
                $nama = implode(", ", $errorDuplikatNama);
                $response['status'] = 0;
                $response['msg'] = "Kewenangan Kompetensi <b style='color:red'>{$nama}</b> sudah ada. Silahkan input kewenangan kompetensi yang lain";
                echo json_encode($response);
                exit;
            }

            if( $error == 0 )
            {
                $saveData = $this->input_kompetensi_model->dbSaveKewenangan($postData['data']);
                if($saveData){
                    $response['status'] = 1;
                    $response['msg'] = "Data berhasil disimpan";
                }
                else
                {
                    $response['status'] = 0;
                    $response['msg'] = "Data gagal disimpan. Silahkan ulangi";
                }
            }
            else
            {
                $response['status'] = 0;
                $response['msg'] = "Terdapat form yang masih kosong. Silahkan lengkapi form";
            }
        }

        echo json_encode($response);
        exit;
    }

    public function delete_kewenangan()
    {
        $kodeKewenangan = $this->input->post("kodeKewenangan");
        if( !empty($kodeKewenangan) ){
            $response = $this->input_kompetensi_model->deleteKewenangan($kodeKewenangan);
        }else{
            $response = array("status" => 0, "message" => "Invalid Kode Kewenangan");
        }
        echo json_encode($response);
        exit;
    }

    // END KEWENANGAN KOMPETENSI
    // ==============================================================================

    // ==============================================================================
    // START MAPPING KEWENANGAN KOMPETENSI

    public function filter_jenis(){
        $response = array(
            'status'=> false,
            'msg'=> '',
        );
        $res = $this->input_kompetensi_model->m_filter_jenis( $this->input->post() );
        if($res){
            $response = array(
                'status'=> true,
                'data'=> $res,
            );
        }
        echo json_encode( $response );
    }

    public function loadDataMappingKewenangan() {
        $response = array(
            'data' => array()
        );

        $post = $this->input->post();
        $data = $this->input_kompetensi_model->dbGetDataMappingKewenangan($post);

        if ($data->num_rows() > 0) {
            $response['data'] = $data->result_array();
        }

        echo json_encode($response);
    }

    public function saveMappingKewenanganKompetensi() {
        $response = array(
            'kodeKompetensi' => '',
            'status' => false,
            'msg' => ''
        );

        $post = $this->input->post();

        if (!$post) {
            $response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
        }
        else 
        {

            $db = $this->input_kompetensi_model->dbSaveMappingKewenanganKompetensi($post);
            if ($db) {
                $response['kodeKompetensi'] = $post['params']['inputKompetensi'];
                $response['status'] = true;
                $response['msg'] = 'Data berhasil disimpan/diubah';
            } else {
                $response['msg'] = 'Data gagal disimpan/diubah';
            }
        }
        
        echo json_encode($response);
    }

    public function previewMappingPDF() {
        $response = array(
            'header' => FALSE,
            'valid' => FALSE,
            'rs' => array(),
            'date' => array(),
            'data' => array(),
            'msg' => ''
        );
        $post = $this->input->get();
        if (empty($post['kode_jenis_ketenagakerjaan'])) {
            $response['msg'] = 'Data tidak valid, silahkan refresh halaman.';
        } else {
            $response['valid'] = true;
            $db_rs = $this->input_kompetensi_model->getMstRs($post);
            if ($db_rs) {
                $response['rs'] = $db_rs->row();
            }
            $db_date = $this->input_kompetensi_model->getDateServer($post);
            if ($db_date) {
                $response['date'] = $db_date->row();
            }

            $params['kode_jenis_ketenagakerjaan'] = $post['kode_jenis_ketenagakerjaan'];
            $params['kode_kfk'] = $post['kode_kfk'];
            $params['level_perawat'] = $post['level_perawat'];
            $params['kode_jabfung'] = $post['kode_jabfung'];

            $db_mapping = $this->input_kompetensi_model->dbGetDataMappingPDF($params);
            if ($db_mapping->num_rows() > 0) {
                $response['data'] = $db_mapping->result_array();
            } else {
                $response['msg'] = 'Data tidak ditemukan.';
            }
            $this->load->view('master/kompetensi_template/view_pdf_kewenangan_kompetensi', $response);
        }
    }

    public function save_default_entri()
    {
        $postData = $this->input->post();
        if( !empty($postData['tipePegawai']) && !empty($postData['subTipePegawai']) && !empty($postData['jenisKetenagaKerjaan']) ){
            $tab = $postData['tab'];
            $session[$tab]['tipePegawai'] = $postData['tipePegawai'];
            $session[$tab]['subTipePegawai'] = $postData['subTipePegawai'];
            $session[$tab]['jenisKetenagaKerjaan'] = $postData['jenisKetenagaKerjaan'];
            $this->session->set_userdata( $session );

            $response = array("status" => 1, "message" => "ok");
        }else{
            $response = array("status" => 0, "message" => "not ok");
        }

        echo json_encode( $response );
        exit;
    }

    public function load_data_kfk()
    {
        $dataKfk = [];
        $kdAreaKlinis = $this->input->post("kdAreaKlinis");
        $kdKetenagakerjaan = $this->input->post("ketenagakerjaan");
        if( $kdAreaKlinis ){
            $dbDataKfk = $this->input_kompetensi_model->getMasterKFK( $kdAreaKlinis, $kdKetenagakerjaan );
            if($dbDataKfk->num_rows() > 0){
                foreach($dbDataKfk->result() as $row){
                    $dataKfk[] = array("kode" => $row->KODE, "nama" => $row->NAMA, "tampil" => $row->TAMPIL);
                }
            }
        }

        $response = array("status" => 1, "data" => $dataKfk);
        echo json_encode($response);
        exit;
    }

    public function get_area_klinis()
    {
        $dataAreaKlinis = [];
        $kdKetenagakerjaan = $this->input->post("ketenagakerjaan");
        $dbDataAreaKlinis = $this->input_kompetensi_model->getAreaKlinis( $kdKetenagakerjaan );

        if($dbDataAreaKlinis->num_rows() > 0){
            foreach($dbDataAreaKlinis->result() as $row){
                $dataAreaKlinis[] = array("kode" => $row->KODE, "nama" => $row->NAMA);
            }
        }

        $response = array("status" => 1, "data" => $dataAreaKlinis);
        echo json_encode($response);
        exit;
    }

    public function delete_mapping_kewenangan()
    {
        $idMapping = $this->input->post("idMapping");
        if( !empty($idMapping) ){
            $response = $this->input_kompetensi_model->deleteMappingKewenangan($idMapping);
        }else{
            $response = array("status" => 0, "message" => "Invalid ID");
        }
        echo json_encode($response);
        exit;
    }

    public function get_jenis_ketenagakerjaan()
    {        
        $response = array(
            'data' => array(),
            'option' => array(),
        );

        $post = $this->input->get();
        $ketenagakerjaan = $this->input_kompetensi_model->getJenisKetenagakerjaan($post);

        if ($ketenagakerjaan->num_rows() > 0) {
            $optKetenagakerjaan = $ketenagakerjaan->result();
            foreach($optKetenagakerjaan as $row){
                $dataKetenagakerjaan[] = $row->NAMA;
            }
        }

        $response['data'] = $dataKetenagakerjaan;
        $response['option'] = $optKetenagakerjaan;
        echo json_encode($response);        
        exit();
    }

    // END MAPPING KEWENANGAN KOMPETENSI
    // ==============================================================================

}