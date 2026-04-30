<?php

/**
 * Controller for Master Vistual Account
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class mst_virtual_account extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $model = array('menu_model', 'master/mst_virtual_account_model');
        $this->load->model($model);
        $this->menu['top_menu'] = TRUE;
    }

    public function index() {
        $this->menu['active'] = 3;
        
        $data['bank'] = $this->mst_virtual_account_model->get_kode_bank();
        $data['jenis'] = $this->mst_virtual_account_model->get_kode_jenis();
        $data['dataRek'] = $this->mst_virtual_account_model->get_mst_virtual_account();
        $this->render('master/mst_virtual_account', $data, $this->menu);
    }

    // save section
    // public function save() {
    //     // insert section
    //     $issukses = '0';
    //     if (!empty($_POST['aksi']) && $_POST['aksi'] == 'create') {
    //         if (!empty($_POST['isAktif'])) {
    //             $status = 0;
    //         } else {
    //             $status = 1;
    //         }
    //         $data = array(
    //             'MVA_KETERANGAN_ACCOUNT' => $_POST['keterangan'],
    //             'MST_BANK_MBA_KODE' => $_POST['bank'],
    //             'MVA_NO' => $_POST['nomor'],
    //             'MVA_NAMA_ACCOUNT' => $_POST['nama'],
    //             'MVA_IS_BLOKIR' => $status,
    //             'REF_JNS_VA_RJVA_KODE' => $_POST['jenis'],
    //             'MREK_USERUPDATE' => $this->session->userdata('userid')
    //         );

    //         $insert = $this->mst_virtual_account_model->insert($data);
    //         if ($insert == '1') {
    //             $issukses = '1';
    //             $this->session->set_flashdata('success', 'Data bank berhasil disimpan');
    //         } else {
    //             $error = getOraError($insert);
    //             $this->session->set_flashdata('error', $error);
    //         }
    //         $this->log_activity('tambah virtualaccount', serialize($data), $this->session->userdata('username'), 'master virtualaccount', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
    //         // end of insert section

    //         // update section
    //     } else if (isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
    //         if (!empty($_POST['isAktif'])) {
    //             $status = 0;
    //         } else {
    //             $status = 1;
    //         }
    //         $data = array(
    //             'MVA_KETERANGAN_ACCOUNT' => $_POST['keterangan'],
    //             'MST_BANK_MBA_KODE' => $_POST['bank'],
    //             'MVA_NO' => $_POST['nomor'],
    //             'MVA_NAMA_ACCOUNT' => $_POST['nama'],
    //             'MVA_IS_BLOKIR' => $status,
    //             'REF_JNS_VA_RJVA_KODE' => $_POST['jenis'],
    //             'MVA_USERUPDATE' => $this->session->userdata('userid')
    //         );
    //         $id = $_POST['nomor'];

    //         $update = $this->mst_virtual_account_model->update($data, $id);
    //         if ($update == '1') {
    //             $issukses = '1';
    //             $this->session->set_flashdata('success', 'Data bank berhasil diubah');
    //         } else {
    //             $error = getOraError($update);
    //             $this->session->set_flashdata('error', $error);
    //         }
    //         $this->log_activity('ubah virtualaccount', $_POST['nomor'], $this->session->userdata('username'), 'master virtualaccount', 'master', $_SERVER['REMOTE_ADDR'], $issukses);
    //     }
    //     redirect('master/mst_virtual_account');
    //     // end of update section

    // }
    // // end of save section

    // // delete section
    // public function del() {
    //     if (!empty($_POST['id'])) {
    //         $id = $_POST['id'];
    //         $delete = $this->mst_virtual_account_model->delete($id);
    //         if ($delete == '1') {
    //             $issukses = '1';
    //             $this->session->set_flashdata('success', 'Data rekening berhasil dihapus');
    //         } else {
    //             $error = getOraError($delete);
    //             $this->session->set_flashdata('error', $error);
    //         }
    //         $this->log_activity('hapus virtualaccount', $_POST['nomor'], $this->session->userdata('username'), 'master virtualaccount', 'master', $_SERVER['REMOTE_ADDR'], $this->issukses);
    //     }
    // }
    // end of delete section

    // function get_form_values() {
    //     if (!empty($_POST['id'])) {
    //         $id = $_POST['id'];
    //         $rekening = $this->mst_virtual_account_model->get_mst_virtual_account_by_id($id);
    //         foreach ($rekening as $row) {
    //             $re_data = array(
    //                 'keterangan' => $row->MVA_KETERANGAN_ACCOUNT,
    //                 'bank' => $row->MST_BANK_MBA_KODE,
    //                 'nomor' => $row->MVA_NO,
    //                 'nama' => $row->MVA_NAMA_ACCOUNT,
    //                 'jenis' => $row->REF_JNS_VA_RJVA_KODE,
    //                 'isAktif' => $row->MVA_IS_BLOKIR,
    //             );
    //         }
    //         echo json_encode($re_data);
    //     } else {
    //         redirect('master/mst_virtual_account');
    //     }
    // }

    // search section
    function search() {
        if (!empty($_POST['key'])) {
            $key = $_POST['key'];
            $rekening = $this->mst_virtual_account_model->get_mst_virtual_account_by_name($key);
            foreach ($rekening as $row) {
                if ($row->MREK_ISAKTIF == 1) {
                    $isaktif = '<span class="label label-important">Nonaktif</span>';
                } else {
                    $isaktif = '<span class="label label-success">Aktif</span>';
                }
                echo '<tr id="' . $row->MVA_NO. '" class="value">';
                echo '<td>' . $row->MVA_KETERANGAN_ACCOUNT . '</td>';
                echo '<td>' . $row->MBA_NAMA . '</td>';
                echo '<td>' . $row->MVA_NO . '</td>';
                echo '<td>' . $row->MVA_NAMA_ACCOUNT . '</td>';
                echo '<td>' . $row->RJVA_NAMA . '</td>';
                echo '<td>' . $isaktif . '</td>';
                echo '</tr>';
            }
        } else {
            redirect('master/mst_virtual_account');
        }
    }
    // end of search section


    //download section
    public function export_excel()
    {
        $count = 5;
        $outputArray = array();
        //$keyword = $this->input->get('keyword');
        $dataLaporan = $this->mst_virtual_account_model->get_export_master_virtual_account();

        if( $dataLaporan->num_rows() > 0 )
        {
            foreach($dataLaporan->result() as $row)
            {

                $outputArray[] = array(
                    'keterangan' => $row->MVA_KETERANGAN_ACCOUNT,
                    'bank' => $row->MBA_NAMA,
                    'nomor' => " " .$row->MVA_NO. " ",
                    'nama' => $row->MVA_NAMA_ACCOUNT,
                    'jenis' => $row->RJVA_NAMA,                    
                );
                $count++;
            }
        }

        $this->load->library('excel');
        $styleArray = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );

        $header = array(
            'KETERANGAN ACCOUNT',
            'NAMA BANK',
            'NOMOR VIRTUAL ACCOUNT',
            'NAMA ACCOUNT',
            'JENIS VIRTUAL ACCOUNT',
        );

        $filename = "DATA_VIRTUAL_ACCOUNT.xls";
        $rangeBorder = 'A5:' . 'E' . ($count);

        $this->excel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $this->excel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);

        $this->excel->getActiveSheet()->setCellValue('A2', 'DATA VIRTUAL ACCOUNT');
        $this->excel->getActiveSheet()->setCellValue('A3', 'PER TANGGAL : ' . date('d/m/Y') );

        $this->excel->getActiveSheet()->getStyle('A2:E2')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A3:E3')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle('A5:E5')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getStyle($rangeBorder)->applyFromArray($styleArray);

        $rowStartFooter = ($count + 3);
        $this->excel->getActiveSheet()->setCellValue('E'.$rowStartFooter, 'Yogyakarta, '.date('d-m-Y'));
        $this->excel->getActiveSheet()->setCellValue('E'.($rowStartFooter+1), 'Petugas');
        $this->excel->getActiveSheet()->setCellValue('E'.($rowStartFooter+5), $this->session->userdata('username'));

        $this->excel->getActiveSheet()->fromArray($header, NULL, 'A5');
        $this->excel->getActiveSheet()->fromArray($outputArray, NULL, 'A6');

        header('Set-Cookie: fileDownload=true; path=/');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
        $objWriter->save('php://output');
        exit;
    }
    //end of download section

}
