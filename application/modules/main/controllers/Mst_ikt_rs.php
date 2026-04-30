<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Created 06/08/2022
 * mulia
 * http://mantis.simetris.net/bt/view.php?id=5855
 */

class Mst_ikt_rs extends MY_Controller
{
    public function __construct(){
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'DASHBOARD - MST IKT RS';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->load->model(array('main/mst_ikt_rs_model'));
        $this->user = $this->session->userdata('userid');
    }
    public function index()
    {
    	$data['title'] = $this->menu['title'];
        $data['user_id'] = $this->user;
        //$data['nav_tahun'] = $this->input_ikt_rs_model->getNavTahun();
        $this->render('main/view_mst_ikt_rs.php', $data, $this->menu, false);
    }
    public function optParentMstIkt($value='')
    {
        $kategori = $this->input->post('kategori');
        $id_mst_ikt = $this->input->post('id_mst_ikt');
        $parent_mst_ikt = $this->mst_ikt_rs_model->getDropdownParentMstIkt($kategori, $id_mst_ikt);
        echo json_encode($parent_mst_ikt);
    }
    public function loadDTMstIkt($format = 'json')
    {
    	$data = $this->mst_ikt_rs_model->getDTMstIktRs();
    	$return['data'] = $data;

		if($format == 'json'){
			echo json_encode($return);
		}
		elseif($format == 'array'){
			return $return['data'];
		}
		else{
			return FALSE;
		}
    }
    public function simpanMstIktRs()
    {
        $post['id_mst_ikt'] = $this->input->post('id_mst_ikt');
        $post['nama'] = $this->input->post('nama');
        $post['tgl_awal'] = $this->input->post('tgl_awal');
        $post['tgl_akhir'] = $this->input->post('tgl_akhir');
        $post['status_aktif'] = $this->input->post('status_aktif');
        $post['waktu_pelaporan'] = $this->input->post('waktu_pelaporan');
        $post['periode_analisa'] = $this->input->post('periode_analisa');
        $post['metode_analisa'] = $this->input->post('metode_analisa');
        $post['kategori'] = $this->input->post('kategori');
        $post['parent_mst_ikt'] = $this->input->post('parent_mst_ikt');
        $post['user'] = $this->user;
        $post['status_ambil_data'] = $this->input->post('status_ambil_data');
        $post['query_ambil_data'] = $this->input->post('query_ambil_data');
        $post['standart_lain_ambil_data'] = $this->input->post('standart_lain_ambil_data');
        $post['selectCariSatuanKerja'] = $this->input->post('selectCariSatuanKerja');
        $post['file_kamus_indikator'] = '';

        $post['satuan_kerja'] = '';
        if($post['selectCariSatuanKerja']){
            foreach ($post['selectCariSatuanKerja'] as $key => $value) {
                if($post['satuan_kerja'] == ''){
                    $post['satuan_kerja'] .= $value;
                }else{
                    $post['satuan_kerja'] .= '|'.$value;
                } 
            }
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('nama', 'Nama Kategori', 'trim|required');
        $this->form_validation->set_rules('status_aktif', 'Status Aktif', 'trim|required');
        if($post['parent_mst_ikt']){
            $this->form_validation->set_rules('waktu_pelaporan', 'Waktu Pelaporan', 'trim|required');
            $this->form_validation->set_rules('periode_analisa', 'Periode Analisa', 'trim|required|callback_is_waktu_lebih_besar');
            $this->form_validation->set_rules('tgl_awal', 'Tgl Awal', 'trim|required|callback_is_waktu_in_range_parent');
            $this->form_validation->set_rules('metode_analisa', 'Metode Analisa', 'trim|required');
        }
        else{
            $this->form_validation->set_rules('tgl_awal', 'Tgl Awal', 'trim|required');
            $this->form_validation->set_rules('tgl_akhir', 'Tgl Akhir', 'trim|required');
        }
        $this->form_validation->set_rules('kategori', 'Kategori', 'trim|required');
        if($post['status_ambil_data']== '1'){
            $this->form_validation->set_rules('query_ambil_data', 'Query', 'trim|required');
        }
        if($post['status_ambil_data']== '2'){
            $this->form_validation->set_rules('standart_lain_ambil_data', 'Standart Lain', 'trim|required');
        }

        $this->form_validation->set_message('required', '{field} Harus Diisi');

        $return = array(
            'status'=>FALSE,
            'msg'=>'',
            'data'=>array()
        );

        if ($this->form_validation->run() == FALSE)
        {
            $return['msg'] = validation_errors();

        }
        else
        {
            if (!empty($_FILES['file_kamus_indikator']['tmp_name'])) {
				$data['isAnyFile'] = TRUE;

				$dataServer = getSettingFileSharingServer('upload_kamus_indikator');

				if ($dataServer) {
					$file = $_FILES['file_kamus_indikator'];
					$tmpFile = $file['tmp_name'];
					$fileName = strtotime('now').'_'.rand(1,9);

					$file_extension = pathinfo($_FILES["file_kamus_indikator"]["name"], PATHINFO_EXTENSION);
					$fileName = $fileName.'.'.$file_extension;				

					$allowed_extension = array('gif', 'png', 'jpg', 'jpeg', 'GIF', 'PNG', 'JPG', 'JPEG', 'pdf', 'PDF');

					if(in_array($file_extension, $allowed_extension)){
						// put file to FTP server
						$putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'], $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'], $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile, FALSE, FALSE, FALSE);

						if ($putFile['status']) {
							$post['file_kamus_indikator'] = $fileName;
						} else {
							$return['msg'] = $putFile['message'];
							echo json_encode($return);
							return FALSE;
						}
					}
					else{
						$return['msg'] = 'Gagal Simpan. Tipe file tidak diijinkan.';

						echo json_encode($return);
						return FALSE;
					}
				} else {
					$return['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

					echo json_encode($return);
					return FALSE;
				}
			}
            $periode_analisa = $this->mst_ikt_rs_model->getPeriodeAnalisaId($post['id_mst_ikt']);
            if( $post['id_mst_ikt'] AND ($post['periode_analisa'] != $periode_analisa) ){
                $hapus_setting = $this->mst_ikt_rs_model->hapusSetMstIktByIdMstIkt($post['id_mst_ikt']);
            }
            $simpan = $this->mst_ikt_rs_model->simpanMstIktRs($post);
            if($simpan){
                $data = $this->loadDTMstIkt('array');
                $return = array(
                    'status'=>TRUE,
                    'msg'=>'Berhasil Simpan',
                    'data'=>$data
                );
            }
            else{
                $return = array(
                    'status'=>FALSE,
                    'msg'=>'Terjadi kesalahan saat simpan.',
                    'data'=>array()
                );
            }
        }
        echo json_encode($return);
    }
    public function is_waktu_lebih_besar($str)
    {
        $waktu_pelaporan = $this->input->post('waktu_pelaporan');
        $periode_analisa = $this->input->post('periode_analisa');

        if($waktu_pelaporan AND $periode_analisa){
            $waktu_pelaporan = (int)$waktu_pelaporan;
            $periode_analisa = (int)$periode_analisa;
            if($waktu_pelaporan < $periode_analisa){
                $this->form_validation->set_message('is_waktu_lebih_besar', 'waktu pelaporan tidak boleh lebih kecil dari periode analisa');
                return FALSE;
            }else{
                return TRUE;
            }
        }
        else{
            return TRUE;
        }
    }

    public function is_waktu_in_range_parent($str)
    {
        $tgl_awal = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $id_parent = $this->input->post('parent_mst_ikt');

        $data_parent = $this->mst_ikt_rs_model->getMstIktById($id_parent);

        if($tgl_awal AND $tgl_akhir AND $data_parent){
            $tgl_awal = $tgl_awal;
            $tgl_akhir = $tgl_akhir;
            if($tgl_awal < $data_parent['TAHUN_TGL_AWAL'] OR $tgl_akhir > $data_parent['TAHUN_TGL_AKHIR']){
                $this->form_validation->set_message('is_waktu_in_range_parent', 'tanggal awal tidak boleh lebih kecil dari parent atau tanggal akhir tidak boleh lebih besar dari parent.');
                return FALSE;
            }else{
                return TRUE;
            }
        }
        else{
            $this->form_validation->set_message('is_waktu_in_range_parent', 'terjadi kesalahan data mohon muat ulang halaman.');
            return FALSE;
        }
    }

    public function simpanSetMstIktRs()
    {
        $post['id_mst_ikt'] = $this->input->post('id_mst_ikt');
        $post['id_set_mst'] = $this->input->post('id_set_mst');
        $post['tahun_setting'] = $this->input->post('tahun_setting');
        $post['jenis_triwulan'] = $this->input->post('jenis_triwulan');
        $post['standart'] = $this->input->post('standart');
        $post['target'] = $this->input->post('target');
        $post['user'] = $this->user;

        $this->load->library('form_validation');

        
        // $this->form_validation->set_rules('id_set_mst',,'trim|required');
        $this->form_validation->set_rules('tahun_setting','Tahun','trim|required|callback_is_exist_set_mst');
        $this->form_validation->set_rules('jenis_triwulan','Waktu Target ','trim|required');
        $this->form_validation->set_rules('standart','Standart','trim|required');
        $this->form_validation->set_rules('target','Target','trim|required');

        if ($this->form_validation->run() == FALSE)
        {
            $res = array(
                'msg'=>validation_errors(),
                'status'=>FALSE,
                'data'=>array(),
                'opt_jenis_triwulan'=>''
            );
        }
        else
        {
            $proses_simpan = $this->mst_ikt_rs_model->simpanSetMstIktRs($post);
            if($proses_simpan){
                $loadSetMstIkt = $this->loadSetMstIkt('array');
                if($loadSetMstIkt['status']){
                    $data = $loadSetMstIkt['data'];
                    $msg = 'Berhasil Simpan.';
                    $opt_jenis_triwulan = $loadSetMstIkt['opt_jenis_triwulan'];
                    $status = TRUE;
                }
                else{
                    $data = array();
                    $msg = 'Warning !!! Berhasil simpan setting. Namun gagal memuat ulang tabel. Muat ulang halaman. Pesan : '.$loadSetMstIkt['msg'];
                    $opt_jenis_triwulan = $loadSetMstIkt['opt_jenis_triwulan'];
                    $status = FALSE;
                }
                $res = array(
                    'msg'=>$msg,
                    'status'=>$status,
                    'data'=> $data,
                    'opt_jenis_triwulan'=>$opt_jenis_triwulan
                );
            }
            else{
                $res = array(
                    'msg'=>'Gagal Simpan !!!',
                    'status'=>FALSE,
                    'data'=> array(),
                    'opt_jenis_triwulan'=>''
                );
            }
        }
        echo json_encode($res);      
    }
    public function is_exist_set_mst($str)
    {
        $post['id_mst_ikt'] = $this->input->post('id_mst_ikt');
        $post['id_set_mst'] = $this->input->post('id_set_mst');
        $post['tahun_setting'] = $this->input->post('tahun_setting');
        $post['jenis_triwulan'] = $this->input->post('jenis_triwulan');
        $post['standart'] = $this->input->post('standart');
        $post['target'] = $this->input->post('target');
        $post['user'] = $this->user;

        $isExistSetMst = $this->mst_ikt_rs_model->isExistSetMst($post);


        if ($isExistSetMst)
        {
                $this->form_validation->set_message('is_exist_set_mst', 'Gagal simpan setting !!! Setting sudah ada.');
                return FALSE;
        }
        else
        {
                return TRUE;
        }
    }
    public function loadSetMstIkt($return = 'json')
    {
        $id_mst_ikt = $this->input->post('id_mst_ikt');
        $dataSetMstIkt = $this->mst_ikt_rs_model->getSetMstIkt($id_mst_ikt);
        $dataMstIkt = $this->mst_ikt_rs_model->getMstIktById($id_mst_ikt);
        $brewedDataSetMstIkt = array();
        $opt_jenis_triwulan = '<option value="">...</option>';
        $msg = '';
        $status = TRUE;
        if($dataMstIkt){
            if($dataMstIkt['PERIODE_ANALISA_KODE'] == '1'){
                $opt_jenis_triwulan = '
                        <option value="">...</option>
                        <option value="4" selected>Tahun</option>
                    ';
            }
            elseif($dataMstIkt['PERIODE_ANALISA_KODE'] == '2'){
                $opt_jenis_triwulan = '
                        <option value="">...</option>
                        <option value="2">Semester 1</option>
                        <option value="4">Semester 2</option>
                    ';
            }
            elseif($dataMstIkt['PERIODE_ANALISA_KODE'] == '3'){
                $opt_jenis_triwulan = '
                    <option value="">...</option>
                    <option value="1">Triwulan 1</option>
                    <option value="2">Triwulan 2</option>
                    <option value="3">Triwulan 3</option>
                    <option value="4">Triwulan 4</option>
                ';
            }
            elseif($dataMstIkt['PERIODE_ANALISA_KODE'] == '4'){
                $opt_jenis_triwulan = '
                    <option value="">...</option>
                    <option value="1">JANUARI</option>
                    <option value="2">FEBRUARI</option>
                    <option value="3">MARET</option>
                    <option value="4">APRIL</option>
                    <option value="5">MEI</option>
                    <option value="6">JUNI</option>
                    <option value="7">JULI</option>
                    <option value="8">AGUSTUS</option>
                    <option value="9">SEPTEMBER</option>
                    <option value="10">OKTOBER</option>
                    <option value="11">NOVEMBER</option>
                    <option value="12">DESEMBER</option>
                ';
            }
            foreach ($dataSetMstIkt as $key => $value) {
                if($value['PERIODE_ANALISA_KODE'] == '1'){
                    if($value['JENIS_TRIWULAN'] == '4'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'TAHUN';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                }
                elseif($value['PERIODE_ANALISA_KODE'] == '2'){
                    if($value['JENIS_TRIWULAN'] == '2'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'SEMESTER 1';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '4'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'SEMESTER 2';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                }
                elseif($value['PERIODE_ANALISA_KODE'] == '3'){
                    if($value['JENIS_TRIWULAN'] == '1'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'TRIWULAN 1';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '2'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'TRIWULAN 2';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '3'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'TRIWULAN 3';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '4'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'TRIWULAN 4';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                }
                elseif($value['PERIODE_ANALISA_KODE'] == '4'){
                    if($value['JENIS_TRIWULAN'] == '1'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'JANUARI';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '2'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'FEBRUARI';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '3'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'MARET';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '4'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'APRIL';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '5'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'MEI';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '6'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'JUNI';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '7'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'JULI';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '8'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'AGUSTUS';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '9'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'SEPTEMBER';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '10'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'OKTOBER';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '11'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'NOVEMBER';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                    elseif($value['JENIS_TRIWULAN'] == '12'){
                        $dataSetMstIkt[$key]['JENIS_WAKTU_SETTING_TEXT']= 'DESEMBER';
                        $brewedDataSetMstIkt[] = $dataSetMstIkt[$key];
                    }
                }
            }
        }else{
            $msg = 'Terjadi Kesalahan !!! Kategori Tidak Ditemukan. Mohon muat ulang halaman.';
            $status = FALSE;
        }
        $res['data'] = $dataSetMstIkt;
        $res['opt_jenis_triwulan'] = $opt_jenis_triwulan;
        $res['msg'] = $msg;
        $res['status'] = $status;
        if($return == 'array'){
            return $res;
        }
        elseif($return == 'json'){
            echo json_encode($res);
        }
    }
    public function hapusSetMstIkt()
    {
        $id_set_ikt_rs = $this->input->post('id_set_ikt_rs');
        $hapus = $this->mst_ikt_rs_model->hapusSetMstIkt($id_set_ikt_rs);
        $return = array(
            'status'=>FALSE,
            'msg'=>'<span class="text-danger">GAGAL HAPUS !!!</span> anda dapat mengulangi proses hapus jika menginginkan',
            'data'=>array()
        );
        if($hapus){
            $data_set_mst = $this->loadSetMstIkt('array');
            $return = array(
                'status'=>TRUE,
                'msg'=>'BERHASIL HAPUS',
                'data'=>$data_set_mst['data'],
            );
        }
        echo json_encode($return);
    }
    public function s2_standart_lain_ambil_data()
    {
        $q = $this->input->get('q');
        $data_s2_mst_ikt_rs = $this->mst_ikt_rs_model->s2MstIktRs($q);
        $kembalian = array(
            'results'=>$data_s2_mst_ikt_rs
        );
        echo json_encode($kembalian);
    }
    public function viewKamusIndikator($id)
    {
    	// $id = $this->input->post('id');
    	$img_kamus_indikator = $this->mst_ikt_rs_model->getFileKamusIndikator($id);

    	if($img_kamus_indikator){
				$mediaType = $this->getMediaType($img_kamus_indikator);
				$content = @getContentFileServer('upload_kamus_indikator', $img_kamus_indikator, 'Content-Type: '. $mediaType);

				if(!$content) {
					echo 'File tidak ditemukan.';
				}
		}
		if(!$img_kamus_indikator){
			echo 'Belum ada file kamus indikator';
		}
    }
    public function getFileType($namaFile) {
		$fileType = strtolower(substr(strrchr($namaFile, "."), 1));

		return $fileType;
	}

	public function getMediaType($namaFile) {
		$fileType = $this->getFileType($namaFile);
		if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg' || $fileType == 'GIF' || $fileType == 'PNG' || $fileType == 'JPG' || $fileType == 'JPEG') {
			$mediaType = "image/$fileType";
		} else {
			$mediaType = "application/$fileType";
		}

		return $mediaType;
	}
}