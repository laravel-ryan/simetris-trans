<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_produk extends MY_Controller {

    public $tipe = 'simplea';

    public function __construct() {
        parent::__construct();
        $this->load->helper('mst_produk_helper');
        $model = array('menu_model', 'master/mst_produk_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    //#INDEX
    public function index() {
        $this->menu['active'] = 3;
        //$data['kategoriPly'] = $this->mst_produk_model->getAllKategoriPelayanan();
        $data['produk'] = $this->mst_produk_model->get_produk();
        $this->log_activity('view master produk', '', $this->session->userdata('username'), 'master ruang', 'master', $_SERVER['REMOTE_ADDR'], '1');
        $this->render('master/master_produk', $data, $this->menu);
    }

    // #save & update
    public function save() {
       
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $issukses = '0';
            $strFormasiTindakan = '';

            if (!empty($_POST['formasiTindakan1'])) {
                $strFormasiTindakan = implode('|', $_POST['formasiTindakan1']);
            }
            $data = array(
                'MPRO_KODE' => $_POST['kode'],
                'MPRO_NAMA' => $_POST['nama'],
                'MPRO_NAMA_EN' => $_POST['namaIng'],
                'MPRO_PARENT' => !empty($_POST['parent']) ? $_POST['parent'] : '0',
                'MPRO_ISAKTIF' => !empty($_POST['isAktif']) ? $_POST['isAktif'] : '1',
                'MPRO_ISGENERAL' => !empty($_POST['isGeneral']) ? $_POST['isGeneral'] : '0',
                'MPRO_USERUPDATE' => $this->session->userdata('userid'),
                'REF_KATEGORI_PLY_RKPL_KODE' => $_POST['pelayanan'],
                'MPRO_ISGROUP' => !empty($_POST['isGroup']) ? $_POST['isGroup'] : '0',
                'REF_KLAS_TIND_RKTIND_KODE' => !empty($_POST['tindakan']) ? $_POST['tindakan'] : '0',
                'MPRO_TIPE_TIND' => $_POST['tipeTindakan'],
                'MPRO_INPUT_MANUAL' => !empty($_POST['isManual']) ? $_POST['isManual'] : '0',
                'REF_FRM_TND_RFTIND_KD' => $strFormasiTindakan,
                // 'REF_FRM_TND_RFTIND_KD' => $_POST['formasiTindakan1'],
                'MPRO_IS_ADJUST_JSRS' => $_POST['isAdjustJSRS'],
                'MPRO_IS_ADJUST_JSBHP' => $_POST['isAdjustJSBHP'],
                'MPRO_IS_ADJUST_JSALAT' => $_POST['isAdjustJSALAT'],
                'MPRO_IS_ADJUST_JPOPERATOR' => $_POST['isAdjustJSOperator'],
                'MPRO_IS_ADJUST_JPANESTHESI' => $_POST['isAdjustJSAnesthesi'],
                'MPRO_IS_ADJUST_JPPARAMEDIK' => !empty($_POST['isAdjustJSParamedik']) ? $_POST['isAdjustJSParamedik'] : '1',
                'REF_JNS_TENAGAKERJA_KD' => $_POST['jenisKetenagaKerjaan'],
                'REF_WAKTU_TIND_RWTIND_KODE' => !empty($_POST['waktuTindakan']) ? $_POST['waktuTindakan'] : '1',
                // 'REF_WAKTU_TIND_RWTIND_KODE' => $_POST['waktuTindakan'],
                'REF_KOMP_TRF_INA_RKTINA_KODE' => $_POST['komponenTarif']
            );
            $insert = $this->mst_produk_model->insert($data);
            if ($insert == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data produk berhasil disimpan');
            }else{
                $error = getOraError($insert);
                $this->session->set_flashdata('error', "kode data sudah di pakai");
            }
            $this->log_activity('tambah produk', serialize($data), $this->session->userdata('username'), 'master produk', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
            $strFormasiTindakan = '';
            if (!empty($_POST['formasiTindakan1'])) {
                $strFormasiTindakan = implode('|', $_POST['formasiTindakan1']);
            }
            $data = array(
                'MPRO_NAMA' => $_POST['nama'],
                'MPRO_NAMA_EN' => $_POST['namaIng'],
                'MPRO_PARENT' => !empty($_POST['parent']) ? $_POST['parent'] : '0',
                'MPRO_ISAKTIF' => !empty($_POST['isAktif']) ? $_POST['isAktif'] : '1',
                'MPRO_ISGENERAL' => !empty($_POST['isGeneral']) ? $_POST['isGeneral'] : '0',
                'MPRO_USERUPDATE' => $this->session->userdata('userid'),
                'REF_KATEGORI_PLY_RKPL_KODE' => $_POST['pelayanan'],
                'MPRO_ISGROUP' => !empty($_POST['isGroup']) ? $_POST['isGroup'] : '0',
                'REF_KLAS_TIND_RKTIND_KODE' => !empty($_POST['tindakan']) ? $_POST['tindakan'] : '0',
                'MPRO_TIPE_TIND' => $_POST['tipeTindakan'],
                'MPRO_INPUT_MANUAL' => !empty($_POST['isManual']) ? $_POST['isManual'] : '0',
                'REF_FRM_TND_RFTIND_KD' => $strFormasiTindakan,
                // 'REF_FRM_TND_RFTIND_KD' => $_POST['formasiTindakan'],
                'MPRO_IS_ADJUST_JSRS' => !empty($_POST['isAdjustJSRS']) ? $_POST['isAdjustJSRS'] : '0',
                'MPRO_IS_ADJUST_JSBHP' => !empty($_POST['isAdjustJSBHP']) ? $_POST['isAdjustJSBHP'] : '0',
                'MPRO_IS_ADJUST_JSALAT' => !empty($_POST['isAdjustJSALAT']) ? $_POST['isAdjustJSALAT'] : '0',
                'MPRO_IS_ADJUST_JPOPERATOR' => !empty($_POST['isAdjustJSOperator']) ? $_POST['isAdjustJSOperator'] : '0',
                'MPRO_IS_ADJUST_JPANESTHESI' => !empty($_POST['isAdjustJSAnesthesi']) ? $_POST['isAdjustJSAnesthesi'] : '1',
                'MPRO_IS_ADJUST_JPPARAMEDIK' => !empty($_POST['isAdjustJSParamedik']) ? $_POST['isAdjustJSParamedik'] : '1',
                'REF_JNS_TENAGAKERJA_KD' => $_POST['jenisKetenagaKerjaan'],
                'REF_WAKTU_TIND_RWTIND_KODE' => !empty($_POST['waktuTindakan']) ? $_POST['waktuTindakan'] : '0',
                'MST_KEG_LOGB_MKL_KODE' => $_POST['kegiatanLogbook'],
                'REF_KOMP_TRF_INA_RKTINA_KODE' => $_POST['komponenTarif']
            );
            $id = $_POST['kode'];
            $update = $this->mst_produk_model->update($data, $id);
            if ($update == '1') {
                $issukses = '1';
                $this->session->set_flashdata('success', 'Data produk berhasil diubah');
            } else {
                $error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('edit produk', $_POST, $this->session->userdata('username'), 'master produk', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_produk');
    }

    //get data value form
    function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = $this->mst_produk_model->get_produk_by_id($id);
            foreach ($data->result() as $row) {
                $arr_FormasiTindakan = explode ("|",$row->FORMASI_TINDAKAN);
                $re_data = array(
                    'kode' => $row->KODE,
                    'nama' => $row->NAMA,
                    'pelayanan'=>$row->KATEGORI_TINDAKAN, //kategori pelayanan #showDropdownKategori8
                    'parent' => $row->PARENT, 
                    'tindakan'=> $row->KLASIFIKASI_TINDAKAN,  //Klasifikasi Tindakan #showDropdownTindakan8
                    'tipeTindakan'=> $row->TIPE_TINDAKAN,  //showDropdownTipeTindakan8
                    'jenisKetenagaKerjaan'=> $row->JENIS_TENAGA_KERJA,  //showDropdownJenisKetenagakerjaan8
                    'isAktif'=> $row->IS_AKTIF, 
                    'isGeneral'=> $row->IS_GENERAL, 
                    'isGroup'=> $row->IS_GROUP,  
                    'formasiTindakan1' => $arr_FormasiTindakan, //showDropdownFormasiTindakan('name="formasiTindakan[]" id="formasiTindakan" 8
                    'isManual'=> $row->IS_MANUAL, 
                    'isAdjustJSRS'=> $row->JS_RS, 
                    'isAdjustJSBHP'=> $row->JS_BHP, 
                    'isAdjustJSALAT'=> $row->JS_ALAT, 
                    'isAdjustJSOperator'=> $row->JS_OPERATOR,  
                    'isAdjustJSAnesthesi'=> $row->JS_ANESTHESI, 
                    'isAdjustJSParamedik'=> $row->JS_PARAMEDIK,
                    'namaIng'=>$row->NAMA_ENG,
                    'waktuTindakan'=>$row->KODE_WAKTU_TINDAKAN,
                    'kegiatanLogbook'=>$row->KODE_KEGIATAN_LOGBOOK,
                    'komponenTarif'=>$row->KODE_KOMPONEN_TIRIF,
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_ruang');
        }
    }

    public function del() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];

            $del_produk = $this->mst_produk_model->delete($id);
            if ($del_produk == true) {
                $this->session->set_flashdata('success', 'Data produk berhasil dihapus');
            } else {
                $error = getOraError($del_produk);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus produk', $_POST, $this->session->userdata('username'), 'master produk', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }
    
    function search_ajax() {
        if (!empty($_POST['key'])) {
            $key = strtolower($_POST['key']);
            $data = $this->mst_produk_model->view_produk($key);
            while ($row = oci_fetch_array($data, OCI_RETURN_LOBS)) {
                if ($row['MPRO_ISAKTIF'] == 0) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row['MPRO_KODE'] . '">';
                echo '<td>' . $row['MPRO_KODE'] . '</td>';
                echo '<td><a href="#" name="nama" data-name="nama" data-type="text" data-pk="' . $row['MPRO_KODE'] . '" data-url="' . site_url("master/mst_produk/saveData")
                . '" data-original-title="nama produk">' . $row['MPRO_NAMA'] . '</a></td>';
                echo '<td><a href="#" name="aktif" data-name="aktif" data-type="select" data-pk="' . $row['MPRO_KODE'] . '" data-url="' . site_url("master/mst_produk/saveData")
                . '" data-value="' . $row['MPRO_ISAKTIF'] . '" data-original-title="Aktif?">' . $isaktif . '</a></td>';
                echo '<td><a href="#" name="pelayanan" data-name="pelayanan" data-type="select" data-pk="' . $row['MPRO_KODE'] . '" data-url="' . site_url("master/mst_produk/saveData")
                . '" data-value="' . $row['REF_KATEGORI_PLY_RKPL_KODE'] . '" data-original-title="pelayanan">' . $row['RKPL_NAMA'] . '</a></td>';
                echo '<td><a href="#" name="tindakan" data-name="tindakan" data-type="select" data-pk="' . $row['MPRO_KODE'] . '" data-url="' . site_url("master/mst_produk/saveData")
                . '" data-value="' . $row['MPRO_RKTIND_KODE'] . '" data-original-title="tindakan">' . $row['RKTIND_NAMA'] . '</a></td>';
                echo '</tr>';
            }
        } else {
            redirect('master/mst_produk/get_produk_by_ply');
        }
    }

    function get_produk_by_ply($key = null) {
        if (!empty($_POST['idPelayanan'])) {
            redirect('master/mst_produk/get_produk_by_ply/' . $_POST['idPelayanan']);
        } else {
            $data['produk'] = array_values(array_map('array_values', $this->mst_produk_model->get_produk_by_ply($key)->result_array()));
            $data['produkJSON'] = json_encode($data['produk']);
            $data['kategoriPly'] = $this->mst_produk_model->getAllKategoriPelayanan();
            $data['selectedKategori'] = $key;
            $this->render('master/master_produk', $data, $this->menu);
        }
    }

    function getParentProduk() {
        $re_data = array();
        if (!empty($_POST['parent'])) {
            $dataParent = $this->mst_produk_model->getProdukByParent($_POST['parent']);
            if ($dataParent != NULL) {
                foreach ($dataParent as $row) {
                    $re_data[] = array(
                        'value' => $row->MPRO_KODE,
                        'text' => $row->MPRO_NAMA
                    );
                }
            }
        }
        echo json_encode($re_data);
    }

    function saveData() {
        if ($_POST['name'] == 'nama') {
            $col = 'MPRO_NAMA';
        } else if ($_POST['name'] == 'aktif') {
            $col = 'MPRO_ISAKTIF';
        } else if ($_POST['name'] == 'pelayanan') {
            $col = 'REF_KATEGORI_PLY_RKPL_KODE';
        } else if ($_POST['name'] == 'tindakan') {
            $col = 'REF_KLAS_TIND_RKTIND_KODE';
        } else if ($_POST['name'] == 'group') {
            $col = 'MPRO_ISGROUP';
        }

        $upd_produk = $this->mst_produk_model->updateCol($col, $_POST['value'], $_POST['pk']);
    }

    function getKategoriPelayanan() {
        $data = $this->mst_produk_model->getAllKategoriPelayanan();
        foreach ($data->result() as $row) {
            $re_data[] = array(
                'value' => $row->RKPL_KODE,
                'text' => $row->RKPL_NAMA
            );
        }

        echo json_encode($re_data);
    }

    function getKlasifikasiTindakan() {
        $data = $this->mst_produk_model->getAllKlasifikasiTindakan();
        $re_data[] = array(
            'value' => '0',
            'text' => ' '
        );
        foreach ($data->result() as $row) {
            if ($row->RKTIND_KODE != 0) {
                $re_data[] = array(
                    'value' => $row->RKTIND_KODE,
                    'text' => $row->RKTIND_NAMA
                );
            }
        }

        echo json_encode($re_data);
    }

    /*
     * mengambil data produk berdasarkan kategori pelayanan dan key
     * max ditampilkan 100 diagnosa
     */

    public function getParentProdukByKeyAndKategori() {
        $data = array();
        if (!empty($_GET['q']) && $_GET['kategori']) {
            $key = $_GET['q'];
            $kategori = $_GET['kategori'];
            $result = $this->mst_produk_model->getParentProdukByKey($key, $kategori);
            if ($result != NULL) {
                foreach ($result as $row) {
                    $data[] = array(
                        "id" => $row->MPRO_KODE,
                        "text" => $row->MPRO_KODE . ' - ' . $row->MPRO_NAMA);
                }
            } else {
                $data[] = array("id" => '', "text" => 'tidak ada data yang cocok');
            }
        } else {
            $data[] = array("id" => '', "text" => 'harus memilih kategori dahuulu');
        }
        echo json_encode($data);
    }


    public function ajax_list()
	{   
        $list = $this->mst_produk_model->get_datatables();
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $person) {
			$no++;
			$row = array();
			$row[] = $person->MPRO_KODE;
            $row[] = $person->MPRO_NAMA;
            if($person->MPRO_ISAKTIF == 0){
                $row[] = '<span class="label label-important">Nonaktif</span>';
            }else{
                $row[] = '<span class="label label-success">Aktif</span>';
            }
			$row[] = $person->RKPL_NAMA;
			$row[] = $person->RKTIND_NAMA;

			$data[] = $row;
		}

		$output = array(
						"draw" => $_POST['draw'],
						"recordsTotal" => $this->mst_produk_model->count_all(),
						"recordsFiltered" => $this->mst_produk_model->count_filtered(),
						"data" => $data,
				);
		//output to json format
		echo json_encode($output);
    }
    public function ajax_list2($keys)
	{   
        $key=$_GET['key'];
        $list = $this->mst_produk_model->get_datatablesKategori($keys);
       
		$data = array();
		$no = $_POST['start'];
		foreach ($list as $person) {
			$no++;
			$row = array();
			$row[] = $person->MPRO_KODE;
            $row[] = $person->MPRO_NAMA;
            if($person->MPRO_ISAKTIF == 0){
                $row[] = '<span class="label label-important">Nonaktif</span>';
            }else{
                $row[] = '<span class="label label-success">Aktif</span>';
            }
			$row[] = $person->RKPL_NAMA;
			$row[] = $person->RKTIND_NAMA;

			$data[] = $row;
		}

		$output = array(
						"draw" => $_POST['draw'],
						"recordsTotal" => $this->mst_produk_model->count_all2(),
						"recordsFiltered" => $this->mst_produk_model->count_filtered2($keys),
						"data" => $data,
				);
		//output to json format
		echo json_encode($output);
    }
}