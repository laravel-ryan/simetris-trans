<?php
/**
 * Controller Master Device POCT
 *
 * Date        Author           Description
 * ----------  ---------------  ------------------------------------
 * 20-01-2021  Devita S         Initial
 */
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_device_poct extends MY_Controller {

    public function __construct() {
         parent::__construct();
        $model = array('menu_model', 'master/mst_device_poct_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }
	
	public function index() {
        $this->menu['active'] = 3;      
        $data['devicetpoct'] = $this->mst_device_poct_model->get_devicepoct();
        $data['listdevice'] = $this->mst_device_poct_model->get_device();
        $data['listvendor'] = $this->mst_device_poct_model->get_vendorapp();
        $data['listunitinstalasi'] = $this->mst_device_poct_model->get_unitinstalasi();
        $data['listunitinstalasipenunjang'] = $this->mst_device_poct_model->get_unitinstalasipenunjang();
        $this->render('master/mst_device_poct', $data, $this->menu);
    }
	
	public function save() {
		$issukses = '0';

		if(!empty($_POST['isAktif'])){
			$status = 1;
		}		
		else{
			$status = 0;
		}

	      
        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            $cek = $this->mst_device_poct_model->get_count_iddevice($_POST['inputKode']);
            foreach ($cek->result() as $row) {
               
                $countDevice=$row->JUMLAH;   
            }

            if ($countDevice>0){

                $this->session->set_flashdata('error', 'Kode Device POCT sudah ada!');
            }else{

                $data = array(
                'MDP_KODE' => $_POST['inputKode'],
                'MDP_NAMA' => $_POST['inputNama'],
                'MDP_ISAKTIF' => $status,
                'MST_VENDOR_APP_MVA_KODE' => $_POST['inputVendorAplikasi'],
                'MST_UNIT_INST_MINS_KODE' => $_POST['inputUnitInstalasi'],    
                'MDP_SW_VERSION' => $_POST['inputVersi'],     
                'MST_UNIT_INST_MINS_KODE_ASAL' => $_POST['inputUnitInstalasiAsal'], 
                'MDP_KODE_ALAT' => $_POST['inputKodeAlat'], 
                'MDP_USERUPDATE' => $this->session->userdata('userid')
                );
            
                 $insert = $this->mst_device_poct_model->insert($data);

                if ($insert == '1') {
                    $this->session->set_flashdata('success', 'Data master device poct berhasil disimpan');
                } else {
                    $error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
                }
                $this->log_activity('tambah device poct', serialize($date), $this->session->userdata('username'), 
                'master device poct', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);

            }

            
        } 
		
		else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
		
			if(!empty($_POST['isAktif'])){
				$status = 1;
			}		
			else{
				$status = 0;
			}

            $data = array(
                'MDP_KODE' => $_POST['inputKode'],
                'MDP_NAMA' => $_POST['inputNama'],
                'MDP_ISAKTIF' => $status,
                'MST_VENDOR_APP_MVA_KODE' => $_POST['inputVendorAplikasi'],
                'MST_UNIT_INST_MINS_KODE' => $_POST['inputUnitInstalasi'],    
                'MDP_SW_VERSION' => $_POST['inputVersi'],     
                'MST_UNIT_INST_MINS_KODE_ASAL' => $_POST['inputUnitInstalasiAsal'], 
                'MDP_KODE_ALAT' => $_POST['inputKodeAlat'], 
                'MDP_USERUPDATE' => $this->session->userdata('userid')
            );
			$id = $_POST['inputKode'];     
				
            $update = $this->mst_device_poct_model->update($data, $id);
			
            if ($update == '1') {
                $this->session->set_flashdata('success', 'Data master device poct berhasil diubah');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('edit device poct', $_POST, $this->session->userdata('username'), 
				'master device poct', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_device_poct');
        // end of update section
        /*         * ************************************************************************ */
    }
	
	function get_form_values() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $devicepoct = $this->mst_device_poct_model->get_devicepoct_by_id($id);			
            foreach ($devicepoct->result() as $row) {
                $re_data = array(	
				'devKode' => $row->MDP_KODE,
                'devNama' => $row->MDP_NAMA,
                'venKode'=> $row->MST_VENDOR_APP_MVA_KODE,
                'instKode' => $row->MST_UNIT_INST_MINS_KODE,
                'devVersi' => $row->MDP_SW_VERSION,
                'isAktif' => $row->MDP_ISAKTIF,
                'instAsalKode' => $row->MST_UNIT_INST_MINS_KODE_ASAL,
                'devKodeAlat' => $row->MDP_KODE_ALAT
				);
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_device_poct');
        }
    }

    function get_new_code() {
            $devicepoctcode = $this->mst_device_poct_model->get_devicepoct_new_code();          
            foreach ($devicepoctcode->result() as $row) {
                $re_data = array(   
                'devKode' => $row->MAXKODE+1
                );
            }
            echo json_encode($re_data);
        
    }
	
	public function del() {
        if (!empty($_POST['id'])) {
			$issukses = '0';
            $id = $_POST['id'];
            $del_device = $this->mst_device_poct_model->delete($id);
            if ($del_device == true) {
                $this->session->set_flashdata('success', 'Data device poct berhasil dihapus');
            } else {
                	$error = getOraError($insert);
                    $this->session->set_flashdata('error', $error);
            }
			$this->log_activity('hapus device poct', $_POST, $this->session->userdata('username'), 
				'master device poct', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
    }

    public function load_filterdevice()
    {   
  
        $list = $this->mst_device_poct_model->get_datatables($this->input->post());
        $data = array();
        $no = $_POST['start'];
        foreach ($list->result() as $person) {


            $no++;
            $row = array();
            $row[] = $person->MDP_KODE;
            $row[] = $person->MDP_NAMA;
            $row[] = $person->MST_VENDOR_APP_MVA_KODE;
            $row[] = $person->MVA_NAMA;
            $row[] = $person->MST_UNIT_INST_MINS_KODE;
            $row[] = $person->NAMA_INSTALASI;
            $row[] = $person->MDP_SW_VERSION;
            if($person->MDP_ISAKTIF == 0){
                $row[] = '<span class="label label-important">Nonaktif</span>';
            }else{
                $row[] = '<span class="label label-success">Aktif</span>';
            }
            $row[] = $person->MST_UNIT_INST_MINS_KODE_ASAL;
            $row[] = $person->NAMA_INSTALASI_ASAL;
            $row[] = $person->MDP_KODE_ALAT;

            $data[] = $row;
        }

        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->mst_device_poct_model->count_all(),
                        "recordsFiltered" => $this->mst_device_poct_model->count_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
    }

    

   }