<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Master Template Queri Perhitungan iki Pegawai
 * Created 27/04/2021
 * rivai
 */

class Mst_template_kueri_ikipeg extends MY_Controller
{
    public function __construct(){
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'SDM - Master Template Queri Perhitungan IKI Pegawai';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->load->model(array('sdm/mst_template_kueri_ikipeg_model'));
    }

    public function index()
    {
        // $data['jns_bku'] = $this->mst_jenis_bku_model->loadJnsBKU();
        // $data['mstmodul'] = $this->mst_jenis_bku_model->loadModul();
        // $data['dataRefKategoriBKU'] = $this->mst_jenis_bku_model->loadJnsBKU();
        $data['title'] = $this->menu['title'];
        $this->render('sdm/view_mst_template_kueri_ikipeg.php', $data, $this->menu, false);
    }

    function read_clob($field){
        return $field->read($field->size());
    }

    public function load_data_tmp(){
            $list = $this->mst_template_kueri_ikipeg_model->getDataBKU($id);
            $data = array();
            $no = $_POST['start'];
           
            foreach ($list as $person) {

                if ($person->MTKIP_IS_AKTIF == 1) {      
                    $isaktif = '<span class="label label-success">Aktif</span>';
                } else {
                    $isaktif = '<span class="label label-primary">Nonaktif</span>';
                }

                // $actionButton = '
                // <button class="btn-danger btn-xs btn_edit" type="button" id="btn-ubah" onclick="editBtnBku('."'".$person->MTKIP_KODE."'".')" ><i class="fa fa-pencil"></i> EDIT</button>
                // <button class="btn-primary btn-xs btn_delete" type="button" id="btn-hapus" onclick="hapusBtnBku('."'".$person->MTKIP_KODE."'".')" ><i class="fa fa-times"></i> HAPUS</button>
                // ';  

                $no++;
                $row = array();
                $row[] = $person->MTKIP_KODE;
                $row[] = $person->MTKIP_NAMA;
                $row[] = $person->MTKIP_NAMA_FUNGSI;
                $row[] = substr($this->read_clob($person->MTKIP_QUERY), 0, 120) . '...';;
                $row[] = $isaktif;

                $data[] = $row;
            }
            $output = array(
                            "draw" => $_POST['draw'],
                            "recordsTotal" => $this->mst_template_kueri_ikipeg_model->count_all_bku,
                            "recordsFiltered" => $this->mst_template_kueri_ikipeg_model->count_all_bku,
                            "data" => $data,
                    );
            //output to json format
            echo json_encode($output);
        

    }

    public function getNewId(){
        $newID = $this->mst_jenis_bku_model->getID();
        
        $re_data = array(
            'newCode' => $newID,
        );
        echo json_encode($re_data);
    }

    public function save(){
        $idk= !empty(strtoupper($_POST['kdtemp'])) ? $_POST['kdtemp']:'';
        $idkup= !empty(strtoupper($_POST['inputId'])) ? $_POST['inputId']: $idk;
        $isAktif = !empty($_POST['isAktif'])? $_POST['isAktif']:'0';

        $data = [
            // 'MTKIP_KODE' => $_POST['kdtemp'],
            'MTKIP_NAMA' => $_POST['nmaTemp'],
            'MTKIP_NAMA_FUNGSI' => $_POST['nmaFuncQuery'],
            'MTKIP_QUERY' => $_POST['queryTemp'],
            'MTKIP_USERUPDATE' => $this->session->userdata('userid'),
            'MTKIP_IS_AKTIF' => $isAktif,
        ];
        if(!empty($_POST['aksi']) && $_POST['aksi'] == 'update'){
            $insert =$this->mst_template_kueri_ikipeg_model->update($data, $idkup);
            $sts = '2';
        }else{
            $cek=$this->mst_template_kueri_ikipeg_model->cekdata($idk);
            if(count($cek) <= 0){
            
                $data += [ 'MTKIP_KODE' => $idk ];
                $data += [ 'MTKIP_USERINSERT' => $this->session->userdata('userid') ];
                $insert = $this->mst_template_kueri_ikipeg_model->insert($data);
                $sts = '1';
            }else{
                $sts = '0';
            }
        }
        echo json_encode(array("status" => TRUE, "data"=>$insert, "stsIns" => $sts));
    }

    public function del() {
        if (!empty($_POST['id'])) {
            $issukses = '0';
            $id = $_POST['id'];
            $del = $this->mst_template_kueri_ikipeg_model->delete($id);
            if( $del ){
                $response = array("status" => 1, "msg" => '<div class="alert alert-success">Data berhasil dihapus</div>');
            }else{
                $response = array("status" => 0, "msg" => '<div class="alert alert-danger">Data gagal dihapus. Silahkan ulangi</div>');
            }
            echo json_encode( $response );
            exit;
            /*echo json_encode(array("status" => 'TRUE'));
            $this->log_activity('delete master jenis bku', $_POST['id'], $this->session->userdata('username'), 'master jenis bku', 'master', $_SERVER['REMOTE_ADDR'], $issukses);*/
        }
        else {
            redirect('sdm/mst_template_kueri_ikipeg');
        }
    }

    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $bku = $this->mst_template_kueri_ikipeg_model->getDataBKUById($id);
            foreach ($bku->result() as $row) {
                $re_data = array(
                    'kode' => $row->MTKIP_KODE,
                    'nama' => $row->MTKIP_NAMA,
                    'namaFungsi' => $row->MTKIP_NAMA_FUNGSI,
                    'queryTemp' => $this->read_clob($row->MTKIP_QUERY),
                    'isAktif' => $row->MTKIP_IS_AKTIF          
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('sdm/mst_template_kueri_ikipeg');
        }
    }

}