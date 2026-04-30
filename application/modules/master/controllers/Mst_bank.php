<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_bank extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_bank_model',
            'anggaran/global_anggaran_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
        $this->load->library('upload');
    }

    public function index() {
        $this->menu['active'] = 3;

        $bank = $this->mst_bank_model->get_mst_bank();
        $data['bank'] = json_encode($bank);
        $this->render('master/mst_bank', $data, $this->menu);
    }

    public function save() {
        // insert section
        if (!empty($_POST['isAktif'])) {
            $status = 1;
        } else {
            $status = 0;
        }

        if (!empty($_POST['bridgingVa'])) {
            $bridgingva = 1;
        } else {
            $bridgingva = 0;
        }

        $fileName = $_POST['logohidden'];

        if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
            //config upload foto
            $fileName='';
            $fileExt='';

            if(!empty($_FILES['logo']['tmp_name'])) {
                $file = $_FILES['logo'];
                $tmpFile = $file['tmp_name'];
                $name = explode(".", $file['name']);
                $fileExt = $name[1];

                $dataServer = getSettingFileSharingServer('upload_logo_bank');

                if($dataServer) {

                    if ($_POST['singkatan']!=null ||$_POST['singkatan']!='') {
                        $fileName = str_replace(" ", "_", $_POST['singkatan']);
                    } elseif ($_POST['labelBank']!=null ||$_POST['labelBank']!=''){
                        $fileName = str_replace(" ", "_", $_POST['labelBank']);
                    } else{
                        $fileName = str_replace(" ", "_", $_POST['kode']);
                    }

                    $fileName = "logo_" . strtolower($fileName) . "." . $fileExt;

                    $putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'],
                                         $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'],
                                         $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile,
                             FALSE, FALSE, FALSE);

                    if ($putFile['status']) {
                        $response['msg'] = 'Data dan file berhasil disimpan.';
                    }else {
                        $response['msg'] = $putFile['message'];

                        echo json_encode($response);
                        return FALSE;
                    }
                } else {
                    $response['msg'] = 'Pengaturan FTP tidak ditemukan. Data dokumen belum disimpan!';

                    echo json_encode($response);
                    return FALSE;
                }
            }

            $data = array(
                'MBA_KODE' => $_POST['kode'],
                'MBA_NAMA' => $_POST['nama'],
                'MBA_SINGKATAN' => $_POST['singkatan'],
                'MBA_ALAMAT' => $_POST['alamat'],
                'MBA_KOTA' => $_POST['kota'],
                'MBA_KODEPOS' => $_POST['kodePos'],
                'MBA_TELP' => $_POST['telp'],
                'MBA_FAX' => $_POST['fax'],
                'MBA_ISAKTIF' => $status,
				'MBA_USERUPDATE' => $this->session->userdata('userid'),
                'MBA_LOGO' => $fileName,
                'MBA_IS_BRIDGING_VA' => $bridgingva,
                'MBA_KODE_BRIDGING' => $_POST['kodeBridging'],
                'MBA_KODE_KLIRING' => $_POST['kodeKliring'],
                'MBA_KODE_RTGS' => $_POST['kodeRtgs'],
                'MBA_KODE_BIOS' => $_POST['kodeBios'],
                'MBA_LABEL' => $_POST['labelBank']
            );
			
            $insert = $this->mst_bank_model->insert($data);
			if ($insert == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data bank berhasil disimpan');
            } else {
				$error = getOraError($insert);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('tambah bank', serialize($date), $this->session->userdata('username'),
                'master bank', 'master', $_SERVER['REMOTE_ADDR'], $issukses);


            // update section
        }
        else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {

            if (!empty($_FILES['logo']['tmp_name'])) {
                //config upload foto

                $file = $_FILES['logo'];
                $tmpFile = $file['tmp_name'];
                $name = explode(".", $file['name']);
                $fileExt = $name[1];

                $dataServer = getSettingFileSharingServer('upload_logo_bank');

                if($dataServer) {

                    if ($_POST['singkatan']!=null ||$_POST['singkatan']!='') {
                        $fileName = str_replace(" ", "_", $_POST['singkatan']);
                    } elseif ($_POST['labelBank']!=null ||$_POST['labelBank']!=''){
                        $fileName = str_replace(" ", "_", $_POST['labelBank']);
                    } else{
                        $fileName = str_replace(" ", "_", $_POST['kode']);
                    }

                    $fileName = "logo_" . strtolower($fileName) . "." . $fileExt;

                    $putFile = sendToFTP($dataServer['SFSSERV_LOKASI_SERVER'], $dataServer['SFSSERV_USERNAME'],
                        $dataServer['SFSSERV_PASSWORD'], $dataServer['SFSSERV_PORT'],
                        $dataServer['SFSSERV_FOLDER'], $fileName, $tmpFile,
                        FALSE, FALSE, FALSE);

                    if ($putFile['status']) {
                        $response['msg'] = 'Data dan file berhasil disimpan.';
                    } else {
                        $response['msg'] = $putFile['message'];

                        echo json_encode($response);
                        return false;
                    }
                } else {
                    $response['msg'] = 'Pengaturan FTP tidak ditemukan. Data logo belum disimpan.';

                    echo json_encode($response);
                    return false;
                }
            }

            $data = array(
                'MBA_KODE' => $_POST['kode'],
                'MBA_NAMA' => $_POST['nama'],
                'MBA_SINGKATAN' => $_POST['singkatan'],
                'MBA_ALAMAT' => $_POST['alamat'],
                'MBA_KOTA' => $_POST['kota'],
                'MBA_KODEPOS' => $_POST['kodePos'],
                'MBA_TELP' => $_POST['telp'],
                'MBA_FAX' => $_POST['fax'],
                'MBA_ISAKTIF' => $status,
                'MBA_USERUPDATE' => $this->session->userdata('userid'),
                'MBA_LOGO' => $fileName,
                'MBA_IS_BRIDGING_VA' => $bridgingva,
                'MBA_KODE_BRIDGING' => $_POST['kodeBridging'],
                'MBA_KODE_KLIRING' => $_POST['kodeKliring'],
                'MBA_KODE_RTGS' => $_POST['kodeRtgs'],
                'MBA_KODE_BIOS' => $_POST['kodeBios'],
                'MBA_LABEL' => $_POST['labelBank']
            );

			$id = $_POST['kode'];

            $update = $this->mst_bank_model->update($data, $id);
            if ($update == '1') {
				$issukses = '1';
                $this->session->set_flashdata('success', 'Data bank berhasil diubah');
            } else {
				$error = getOraError($update);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('ubah bank', $_POST['kode'], $this->session->userdata('username'),
                'master bank', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
        }
        redirect('master/mst_bank');
    }

    // delete section
    public function delete() {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $delete = $this->mst_bank_model->delete($id);
            if ($delete == '1') {
				$issukses = '1';
                unlink($_POST['linkFile']);
                $this->session->set_flashdata('success', 'Data bank berhasil dihapus');
            } else {
				$error = getOraError($delete);
                $this->session->set_flashdata('error', $error);
            }
            $this->log_activity('hapus bank', $_POST['kode'], $this->session->userdata('username'),
                'master bank', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
        }
    }


    function get_form_values() {
        if (!empty($_POST['id'])) {

            $id = $_POST['id'];
            $bank = $this->mst_bank_model->get_mst_bank_by_id($id);

			foreach ($bank->result() as $row) {
                $re_data = array(
					'kode' => $row->MBA_KODE,
					'nama' => $row->MBA_NAMA,
					'singkatan' => $row->MBA_SINGKATAN,
					'alamat' => $row->MBA_ALAMAT,
					'kota' => $row->MBA_KOTA,
					'kodePos' => $row->MBA_KODEPOS,
					'telp' => $row->MBA_TELP,
					'fax' => $row->MBA_FAX,
					'isAktif' => $row->MBA_ISAKTIF,
                    'bridgingVa' => $row->MBA_IS_BRIDGING_VA,
                    'kodeBridging' => $row->MBA_KODE_BRIDGING,
                    'kodeKliring' => $row->MBA_KODE_KLIRING,
                    'kodeRtgs' => $row->MBA_KODE_RTGS,
                    'logohidden' => $row->MBA_LOGO,
                    'logo' => $row->MBA_LOGO,
                    'labelBank' => $row->MBA_LABEL,
                    'kodeBios' => $row->MBA_KODE_BIOS
                );
            }
            echo json_encode($re_data);
        } else {
            redirect('master/mst_bank');
        }
    }

    // search section
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $bank = $this->mst_bank_model->get_mst_bank_by_name($key);
			foreach ($bank->result() as $row) {
				if ($row->MBA_ISAKTIF == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				echo '<tr id="' . $row->MBA_KODE . '" class="value">';
				echo '<td>' . $row->MBA_KODE . '</td>';
				echo '<td>' . $row->MBA_NAMA . '</td>';
				echo '<td>' . $row->MBA_SINGKATAN . '</td>';
				echo '<td>' . $row->MBA_ALAMAT . '</td>';
				echo '<td>' . $row->MBA_KOTA . '</td>';
				echo '<td>' . $row->MBA_KODEPOS . '</td>';
				echo '<td>' . $row->MBA_TELP . '</td>';
				echo '<td>' . $row->MBA_FAX . '</td>';
				echo '<td>' . $isaktif . '</td>';
				echo '</tr>';
            }
        } else {
            redirect('master/mst_bank');
        }
    }

    public function preview_logo()
    {
        $response = array(
            'status' => FALSE,
            'msg' => 'Parameter yang dikirim tidak valid.',
            'mediaType' => '',
            'src' => '',
        );
        $post = $this->input->get();

        if (!empty($post['MBA_KODE'])) {
            $data = $this->mst_bank_model->get_file_name($post);

            if ($data) {
                $row = $data;
                $namaFile = $row['MBA_LOGO'];

                if ($namaFile) {
                    $mediaType = $this->getMediaType($namaFile);
                    $response['mediaType'] = $mediaType;
                    $content = @getContentFileServer('upload_logo_bank', $namaFile, 'Content-Type: '. $mediaType);

                    $response['status'] = TRUE;
                    $response['msg'] = '';
                    if(!$content) {
                        $response['msg'] = 'File tidak ditemukan.';
                        echo $response['msg'];
                    }
                } else {
                    $response['msg'] = 'Belum ada file yang di<i>upload.<i>';
                    echo $response['msg'];
                }
            } else {
                $response['msg'] = 'Data bank tidak ditemukan berdasarkan parameter yang dikirimkan.';
                echo $response['msg'];
            }
        }
    }


    public function getMediaType($namaFile) {
        $fileType = $this->getFileType($namaFile);
        if ($fileType == 'gif' || $fileType == 'png' || $fileType == 'jpg' || $fileType == 'jpeg') {
            $mediaType = "image/$fileType";
        } else {
            $mediaType = "application/$fileType";
        }

        return $mediaType;
    }


    public function getFileType($namaFile) {
        $fileType = strtolower(substr(strrchr($namaFile, "."), 1));

        return $fileType;
    }

}
