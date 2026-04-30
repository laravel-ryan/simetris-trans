<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_penilaian_akhlak_peg extends MY_Controller
{
    public function __construct(){
        parent::__construct();
        $this->menu['top_menu'] = TRUE;
        $this->menu['title'] = 'SDM - PENILAIAN AKHLAK PEGAWAI';
        $this->menu['bootstrap3'] = TRUE;
        $this->menu['bootstrap3_simplex'] = TRUE;
        $this->load->model(array('sdm/trans_penilaian_akhlak_peg_model','sdm/trans_penugasan_pegawai_model'));
        $this->user = $this->session->userdata('userid');
        // $this->user = '768';
        $this->mpg_kode = $this->trans_penugasan_pegawai_model->getMPGFromMU($this->user);
        // mpg_kode = '15494','3379'
        $this->mpg_kode_bypass_kepala = array('3381','15494','3379');
        $jabatan_penilai = $this->trans_penilaian_akhlak_peg_model->getJabatanUserPenilaianAkhlak();
        $this->kode_jabfung_pj_adlog = array();
        if($jabatan_penilai){
            $this->kode_jabfung_pj_adlog = explode('|', $jabatan_penilai);
        }
        // $this->kode_jabfung_pj_adlog = array(2214,2044,2189,942,398,2187,1803,2154,2181,2118);
    }
    public function index()
    {
    	$data['title'] = $this->menu['title'];

        $data['arr_bulan'] = array(
            "01"=>"Januari",
            "02"=>"Februari",
            "03"=>"Maret",
            "04"=>"April",
            "05"=>"Mei",
            "06"=>"Juni",
            "07"=>"Juli",
            "08"=>"Agustus",
            "09"=>"September",
            "10"=>"Oktober",
            "11"=>"November",
            "12"=>"Desember"
        );
        
        $bulan = date('n');
        $tahun = date('Y');
        if($bulan == 1){
            $bulan = 12;
            $tahun = $tahun - 1;
        }
        else{
            $bulan = $bulan - 1;
        }

        if(strlen($bulan) == '1'){
            $bulan = '0'.$bulan;
        }

        $data['bulan_active'] = $bulan;
        $data['tahun_active'] = $tahun;

        $data['is_rtl_sdm'] = $this->trans_penilaian_akhlak_peg_model->isUserPembinaan($this->user);

        $this->render('sdm/view_trans_penilaian_akhlak_peg', $data, $this->menu, false);
    }

    function getTablePenilaian(){
        $bulan = $this->input->post("bulan");
        $tahun = $this->input->post("tahun");

        $mu_id = $this->user;
        $data_penilaian = $this->setTablePenilaian($bulan, $tahun, $mu_id);
        echo json_encode($data_penilaian);
    }

    function isUserInputPenilaianAkhlak($mpg_kode = FALSE){
        $return = array('status'=>FALSE);
        if($this->input->post('requestFromSimetrisNet')) {
            $mpg_kode = $this->input->post("MPG_KODE");
        }
        if($mpg_kode){
            $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiByMpgKode($mpg_kode);
    
            $is_kode_pegawai_bypass_kepala = (in_array($data_pegawai['MPG_KODE'],$this->mpg_kode_bypass_kepala))?TRUE:FALSE;
            
            if(($data_pegawai['MPG_KODE'] != $data_pegawai['MPG_KODE_KEPALA']) && !$is_kode_pegawai_bypass_kepala){
                $return['status'] = FALSE;
            }
            else{
                $return['status'] = TRUE;
            }

        }
        
        if($this->input->post('requestFromSimetrisNet')) {
            echo json_encode($return);
        }
        else{
            return $return;
        }
    }

    function getTablePenilaianPenyakitKerjaByPegawai($mpg_kode = FALSE){
        $return = array(
            'status'=>FALSE,
            'msg'=>'',
            'table'=>''
        );
        if($this->input->post('requestFromSimetrisNet')) {
            $bulan = $this->input->post("bulan");
            $tahun = $this->input->post("tahun");
            $mpg_kode = $this->input->post("kode_pegawai");
        }
        if($mpg_kode){
            $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiByMpgKode($mpg_kode);
    
            $kode_jenis_penilaian_penyakit_kerja = '01';

            //TAB PENYAKIT KERJA
            $penyakit_kerja = $this->trans_penilaian_akhlak_peg_model->getPenilaian($bulan, $tahun, $data_pegawai['MST_UNIT_MSU_KODE'], $kode_jenis_penilaian_penyakit_kerja, $mpg_kode, $status_verif = '1');

            $penyakit_kerja_formatted = array();
            foreach ($penyakit_kerja as $key => $value) {
                $kode_pegawai = $value['KODE_PEGAWAI'];
                // $bulan_penilaian = $value['BULAN_PENILAIAN'];
                $jenis_penilaian = $value['JENIS_PENILAIAN'];

                if(!isset($penyakit_kerja_formatted[$kode_pegawai][$jenis_penilaian])){
                    $penyakit_kerja_formatted[$kode_pegawai][$jenis_penilaian] = $value['STATUS_PENILAIAN'];
                }
            }

            $jenis_penilaian_penyakit_kerja = $this->trans_penilaian_akhlak_peg_model->getJenisPenilaian($kode_jenis_penilaian_penyakit_kerja);

            $table_penyakit_kerja = '<div style="height: 300px; overflow-y: scroll;" class="table-responsive">
                <form id="frmPenilaianPenyakitKerja">
                <table id="tblPenyakitKerja" class="table table-bordered table-condensed">
                <thead>
                    <tr>
                        <th class="text-center">Nama Penilaian</th>
                        <th class="text-center">Penilaian</th>
                    </tr>
                </thead>
                <tbody>';
                foreach ($jenis_penilaian_penyakit_kerja as $key => $value) {
                    $table_penyakit_kerja .= '<tr><td>'.$value['NAMA'].' ('.$value['KETERANGAN'].')</td>';
                    $status_penilaian = '-';
                    if(isset($penyakit_kerja_formatted[$mpg_kode][$value['ID']])){
                        $status_penilaian = $penyakit_kerja_formatted[$mpg_kode][$value['ID']];
                    }
                    if($status_penilaian == '1'){
                        $status_penilaian = 'Ya';
                    }
                    elseif($status_penilaian == '2'){
                        $status_penilaian = 'Tidak';
                    }
                    elseif($status_penilaian == '0'){
                        $status_penilaian = 'Tidak Dinilai';
                    }

                    $table_penyakit_kerja .= '<td>'.$status_penilaian.'</td></tr>';
                }
            $table_penyakit_kerja .= '</tbody></table>';

            $return = array(
                'status'=>TRUE,
                'msg'=>'',
                'table'=> $table_penyakit_kerja
            );
        }
        
        if($this->input->post('requestFromSimetrisNet')) {
            echo json_encode($return);
        }
        else{
            return $return;
        }
    }

    function getTablePenilaianPersonalGroomingByPegawai($mpg_kode = FALSE){
        $return = array(
            'status'=>FALSE,
            'msg'=>'',
            'table'=>''
        );
        if($this->input->post('requestFromSimetrisNet')) {
            $bulan = $this->input->post("bulan");
            $tahun = $this->input->post("tahun");
            $mpg_kode = $this->input->post("kode_pegawai");
        }
        if($mpg_kode){
            $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiByMpgKode($mpg_kode);
    
            $kode_jenis_penilaian_penyakit_kerja = '02';

            //TAB PENYAKIT KERJA
            $penyakit_kerja = $this->trans_penilaian_akhlak_peg_model->getPenilaian($bulan, $tahun, $data_pegawai['MST_UNIT_MSU_KODE'], $kode_jenis_penilaian_penyakit_kerja, $mpg_kode, $status_verif = '1');

            $penyakit_kerja_formatted = array();
            foreach ($penyakit_kerja as $key => $value) {
                $kode_pegawai = $value['KODE_PEGAWAI'];
                // $bulan_penilaian = $value['BULAN_PENILAIAN'];
                $jenis_penilaian = $value['JENIS_PENILAIAN'];

                if(!isset($penyakit_kerja_formatted[$kode_pegawai][$jenis_penilaian])){
                    $penyakit_kerja_formatted[$kode_pegawai][$jenis_penilaian] = $value['STATUS_PENILAIAN'];
                }
            }

            $jenis_penilaian_penyakit_kerja = $this->trans_penilaian_akhlak_peg_model->getJenisPenilaian($kode_jenis_penilaian_penyakit_kerja);

            $table_penyakit_kerja = '<div style="height: 300px; overflow-y: scroll;" class="table-responsive">
                <form id="frmPenilaianPenyakitKerja">
                <table id="tblPenyakitKerja" class="table table-bordered table-condensed">
                <thead>
                    <tr>
                        <th class="text-center">Nama Penilaian</th>
                        <th class="text-center">Penilaian</th>
                    </tr>
                </thead>
                <tbody>';
                foreach ($jenis_penilaian_penyakit_kerja as $key => $value) {
                    $table_penyakit_kerja .= '<tr><td>'.$value['NAMA'].' ('.$value['KETERANGAN'].')</td>';
                    $status_penilaian = '-';
                    if(isset($penyakit_kerja_formatted[$mpg_kode][$value['ID']])){
                        $status_penilaian = $penyakit_kerja_formatted[$mpg_kode][$value['ID']];
                    }
                    if($status_penilaian == '1'){
                        $status_penilaian = 'Ya';
                    }
                    elseif($status_penilaian == '2'){
                        $status_penilaian = 'Tidak';
                    }
                    elseif($status_penilaian == '0'){
                        $status_penilaian = 'Tidak Dinilai';
                    }

                    $table_penyakit_kerja .= '<td>'.$status_penilaian.'</td></tr>';
                }
            $table_penyakit_kerja .= '</tbody></table>';

            $return = array(
                'status'=>TRUE,
                'msg'=>'',
                'table'=> $table_penyakit_kerja
            );
        }
        
        if($this->input->post('requestFromSimetrisNet')) {
            echo json_encode($return);
        }
        else{
            return $return;
        }
    }

    function getDataPegawai(){
        $mu_id = $this->user;
        $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawai($mu_id);
        
        echo json_encode($data_pegawai);
    }

    function getTablePenilaianPenyakitKerja(){
        $bulan = $this->input->post("bulan");
        $tahun = $this->input->post("tahun");

        $mu_id = $this->user;
        $data_penilaian = $this->setTablePenilaianPenyakitKerja($bulan, $tahun, $mu_id);
        echo json_encode(array('table_penyakit_kerja'=>$data_penilaian));
    }

    private function setTablePenilaianPenyakitKerja($bulan, $tahun, $mu_id){
        $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawai($mu_id);
        $data['pegawai'] = $data_pegawai;

        $is_kode_pegawai_bypass_kepala = (in_array($data['pegawai']['MPG_KODE'],$this->mpg_kode_bypass_kepala))?TRUE:FALSE;

        $is_pj_adlog = FALSE;
        if(isset($data['pegawai']['JABATAN_KODE'])){
            $exp_jabatan_kode = explode(',',$data['pegawai']['JABATAN_KODE']);
            $is_pj_adlog = (!empty(array_intersect($this->kode_jabfung_pj_adlog, $exp_jabatan_kode)))?TRUE:FALSE;
        }

        $unit_ternilai = $data['pegawai']['MST_UNIT_MSU_KODE'];
        $is_karu = FALSE;
        $unit_by_karu = $this->trans_penilaian_akhlak_peg_model->getArrUnitByKaru($data['pegawai']['MPG_KODE']);
        if($unit_by_karu){
            $is_karu = TRUE;
        }
        
        if(($data['pegawai']['MPG_KODE'] != $data['pegawai']['MPG_KODE_KEPALA']) && !$is_kode_pegawai_bypass_kepala && !$is_pj_adlog && !$is_karu){
            $param_mpg_kode = $data['pegawai']['MPG_KODE'];

            $list_pegawai_tampil = array(
                array(
                    'MPG_KODE'=>$param_mpg_kode,
                    'NAMA'=>$data['pegawai']['NAMA']
                )
            ); 
        }
        elseif($is_karu){
            $arr_unit_by_karu = array();
            foreach ($unit_by_karu as $key => $value) {
                $arr_unit_by_karu[] = $value['MST_UNIT_MSU_KODE'];
            }
            $unit_ternilai = $arr_unit_by_karu;

            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai);
        }
        elseif($is_pj_adlog){
            $unit_ternilai = "";

            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai, $is_pj_adlog);
        }
        else{
            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai);
        }    
    

        $kode_jenis_penilaian_penyakit_kerja = '01';

        //TAB PENYAKIT KERJA
        $penyakit_kerja = $this->trans_penilaian_akhlak_peg_model->getPenilaian($bulan, $tahun, $unit_ternilai, $kode_jenis_penilaian_penyakit_kerja, $param_mpg_kode, $status_verif = '', $is_pj_adlog);

        $penyakit_kerja_formatted = array();
        foreach ($penyakit_kerja as $key => $value) {
            $kode_pegawai = $value['KODE_PEGAWAI'];
            // $bulan_penilaian = $value['BULAN_PENILAIAN'];
            $jenis_penilaian = $value['JENIS_PENILAIAN'];

            if(!isset($penyakit_kerja_formatted[$kode_pegawai][$jenis_penilaian])){
                $penyakit_kerja_formatted[$kode_pegawai][$jenis_penilaian] = $value['STATUS_PENILAIAN'];
            }
        }

        $jenis_penilaian_penyakit_kerja = $this->trans_penilaian_akhlak_peg_model->getJenisPenilaian($kode_jenis_penilaian_penyakit_kerja);
/** style="position:sticky; left:0px;" KOLOM HEADER NAMA TITIP SINI */
        $colspan = count($jenis_penilaian_penyakit_kerja);
        //CREATE TABLE HEADER
        $table_penyakit_kerja = '<div style="height: 500px; overflow-y: scroll;" class="table-responsive">
        <form id="frmPenilaianPenyakitKerja">
        <table id="tblPenyakitKerja" class="table table-bordered table-condensed">
          <thead>
            <tr>
              <th><input type="checkbox" name="headerChkPenyakitKerja" id="headerChkPenyakitKerja" disabled> Verif</th>
              <th>NAMA</th>';
        foreach ($jenis_penilaian_penyakit_kerja as $key => $value) {
            $table_penyakit_kerja .= '<th data-toggle="tooltip" data-container="body" title="'.$value['KETERANGAN'].'" data-placement="top" style="white-space:normal;">'.$value['NAMA'].'<br /><span style="font-weight:normal;">'.$value['KETERANGAN'].'</span></th>';
        }
        $table_penyakit_kerja .='</tr></thead>';
        $table_penyakit_kerja .= '<tbody>';

        foreach ($list_pegawai_tampil as $key => $value) {
            $kode_pegawai = $value['MPG_KODE'];
            $checked = '';
            if($value['IS_VERIF'] == '1'){
                $checked = 'checked';
            }
            $table_penyakit_kerja .='<tr>
            <th><input type="checkbox" class="chkPenyakitKerja" name="list_verif_penyakit_kerja-'.$kode_pegawai.'" value="1" '.$checked.' disabled></th>
            <th class="nowrap">'.$value['NAMA'].'</th>';
            foreach ($jenis_penilaian_penyakit_kerja as $key => $value) {
                $status_penilaian = '';
                if(isset($penyakit_kerja_formatted[$kode_pegawai][$value['ID']])){
                    $status_penilaian = $penyakit_kerja_formatted[$kode_pegawai][$value['ID']];
                }

                $status_ya = '';
                $status_tidak = '';
                $status_tidak_dinilai = '';

                if($status_penilaian == '1'){
                    $status_ya = 'checked';
                }
                elseif($status_penilaian == '2'){
                    $status_tidak = 'checked';
                }
                elseif($status_penilaian == '0'){
                    $status_tidak_dinilai = 'checked';
                }


                $table_penyakit_kerja .='<td class="nowrap">
                    <label class="radio-inline">
                        <input type="radio" name="penilaian_penyakit_kerja-'.$kode_pegawai.'_'.$value['ID'].'"  value="1" '.$status_ya.'> Ya
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="penilaian_penyakit_kerja-'.$kode_pegawai.'_'.$value['ID'].'"  value="2" '.$status_tidak.'> Tidak
                    </label>
                </td>';
            }
            $table_penyakit_kerja .= '</tr>';
        }
        $table_penyakit_kerja .= '</tbody></table>
        </form>';

        return $table_penyakit_kerja;
    }

    function getTablePenilaianPersonalGrooming(){
        $bulan = $this->input->post("bulan");
        $tahun = $this->input->post("tahun");

        $mu_id = $this->user;
        $data_penilaian = $this->setTablePenilaianPersonalGrooming($bulan, $tahun, $mu_id);
        echo json_encode(array('table_personal_grooming'=>$data_penilaian));
    }

    function setTablePenilaianPersonalGrooming($bulan, $tahun, $mu_id){
        $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawai($mu_id);
        $data['pegawai'] = $data_pegawai;

        $is_kode_pegawai_bypass_kepala = (in_array($data['pegawai']['MPG_KODE'],$this->mpg_kode_bypass_kepala))?TRUE:FALSE;

        $is_pj_adlog = FALSE;
        if(isset($data['pegawai']['JABATAN_KODE'])){
            $exp_jabatan_kode = explode(',',$data['pegawai']['JABATAN_KODE']);
            $is_pj_adlog = (!empty(array_intersect($this->kode_jabfung_pj_adlog, $exp_jabatan_kode)))?TRUE:FALSE;
        }

        $unit_ternilai = $data['pegawai']['MST_UNIT_MSU_KODE'];
        $is_karu = FALSE;
        $unit_by_karu = $this->trans_penilaian_akhlak_peg_model->getArrUnitByKaru($data['pegawai']['MPG_KODE']);
        if($unit_by_karu){
            $arr_unit_by_karu = array();
            foreach ($unit_by_karu as $key => $value) {
                $arr_unit_by_karu[] = $value['MST_UNIT_MSU_KODE'];
            }
            $unit_ternilai = $arr_unit_by_karu;
            $is_karu = TRUE;
        }
        
        if(($data['pegawai']['MPG_KODE'] != $data['pegawai']['MPG_KODE_KEPALA']) && !$is_kode_pegawai_bypass_kepala && !$is_pj_adlog && !$is_karu){
            $param_mpg_kode = $data['pegawai']['MPG_KODE'];

            $list_pegawai_tampil = array(
                array(
                    'MPG_KODE'=>$param_mpg_kode,
                    'NAMA'=>$data['pegawai']['NAMA']
                )
            ); 
        }
        elseif($is_karu){
            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai);
        }
        elseif($is_pj_adlog){
            $unit_ternilai = "";

            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai, $is_pj_adlog);
        }
        else{
            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai);
        }    
    
        $kode_jenis_penilaian_personal_grooming = '02';

        //TAB PERSONAL GROOMING
        $personal_grooming = $this->trans_penilaian_akhlak_peg_model->getPenilaian($bulan, $tahun, $unit_ternilai, $kode_jenis_penilaian_personal_grooming, $param_mpg_kode, $status_verif = '', $is_pj_adlog);

        $personal_grooming_formatted = array();
        foreach ($personal_grooming as $key => $value) {
            $kode_pegawai = $value['KODE_PEGAWAI'];
            // $bulan_penilaian = $value['BULAN_PENILAIAN'];
            $jenis_penilaian = $value['JENIS_PENILAIAN'];

            if(!isset($personal_grooming_formatted[$kode_pegawai][$jenis_penilaian])){
                $personal_grooming_formatted[$kode_pegawai][$jenis_penilaian] = $value['STATUS_PENILAIAN'];
            }
        }

        $jenis_penilaian_personal_grooming = $this->trans_penilaian_akhlak_peg_model->getJenisPenilaian($kode_jenis_penilaian_personal_grooming);

        $colspan = count($jenis_penilaian_personal_grooming);
        //CREATE TABLE HEADER
        $table_personal_grooming = '<div style="height: 500px; overflow-y: scroll;" class="table-responsive">
        <form id="frmPenilaianPersonalGrooming">
        <table id="tblPersonalGrooming" class="table table-bordered table-condensed">
          <thead>
            <tr>
              <th><input type="checkbox" name="headerChkPersonalGrooming" id="headerChkPersonalGrooming" disabled> Verif</th>
              <th>NAMA</th>';
        foreach ($jenis_penilaian_personal_grooming as $key => $value) {
            $table_personal_grooming .= '<th data-toggle="tooltip" data-container="body" title="'.$value['KETERANGAN'].'" data-placement="top" style="white-space:normal;">'.$value['NAMA'].'<br /><span style="font-weight:normal;">'.$value['KETERANGAN'].'</span></th>';
        }
        $table_personal_grooming .='</tr></thead>';
        $table_personal_grooming .= '<tbody>';

        foreach ($list_pegawai_tampil as $key => $value) {
            $kode_pegawai = $value['MPG_KODE'];
            $checked = '';
            if($value['IS_VERIF'] == '1'){
                $checked = 'checked';
            }
            $table_personal_grooming .='<tr>
            <th><input type="checkbox" class="chkPersonalGrooming" name="list_verif_personal_grooming-'.$kode_pegawai.'" value="1" '.$checked.' disabled></th>
            <th class="nowrap">'.$value['NAMA'].'</th>';
            foreach ($jenis_penilaian_personal_grooming as $key => $value) {
                $status_penilaian = '';
                if(isset($personal_grooming_formatted[$kode_pegawai][$value['ID']])){
                    $status_penilaian = $personal_grooming_formatted[$kode_pegawai][$value['ID']];
                }

                $status_ya = '';
                $status_tidak = '';
                $status_tidak_dinilai = '';

                if($status_penilaian == '1'){
                    $status_ya = 'checked';
                }
                elseif($status_penilaian == '2'){
                    $status_tidak = 'checked';
                }
                elseif($status_penilaian == '0'){
                    $status_tidak_dinilai = 'checked';
                }
                $table_personal_grooming .='<td class="nowrap">
                    <label class="radio-inline">
                        <input type="radio" name="penilaian_personal_grooming-'.$kode_pegawai.'_'.$value['ID'].'" value="1" '.$status_ya.'> Ya
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="penilaian_personal_grooming-'.$kode_pegawai.'_'.$value['ID'].'" value="2" '.$status_tidak.'> Tidak
                    </label>
                </td>';
            }
            $table_personal_grooming .= '</tr>';
        }
        $table_personal_grooming .= '</tbody></table>
        </form>';

        return $table_personal_grooming;
    }

    // function simpanPenilaian(){
    //     $data = $this->input->post();

    //     $bulan = $this->input->post('bulan');
    //     $tahun = $this->input->post('tahun'); 
    //     $kategori = $this->input->post('kategori');      
        
    //     $mu_id = $this->user;
    //     $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawai($mu_id);
    //     $is_kode_pegawai_bypass_kepala = (in_array($data_pegawai['MPG_KODE'],$this->mpg_kode_bypass_kepala))?TRUE:FALSE;

    //     $is_pj_adlog = FALSE;
    //     if(isset($data_pegawai['JABATAN_KODE'])){
    //         $exp_jabatan_kode = explode(',',$data_pegawai['JABATAN_KODE']);
    //         $is_pj_adlog = (!empty(array_intersect($this->kode_jabfung_pj_adlog, $exp_jabatan_kode)))?TRUE:FALSE;
    //     }

    //     if(($data_pegawai['MPG_KODE'] != $data_pegawai['MPG_KODE_KEPALA']) && !$is_kode_pegawai_bypass_kepala && !$is_pj_adlog){
    //         $response = array(
    //             'status'=>FALSE,
    //             'msg'=>'GAGAL SIMPAN ! ANDA TIDAK PUNYA HAK AKSES UNTUK MENGUBAH DATA PENILAIAN. 3'
    //         );
    //         echo json_encode($response);
    //         return FALSE;
    //     }
    //     $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $data_pegawai['MST_UNIT_MSU_KODE']);
    //     $arr_kode_pegawai = array();
    //     foreach ($list_pegawai_tampil as $key => $value) {
    //         $arr_kode_pegawai[] =   $value['MPG_KODE'];
    //     }
    //     $arr_id_trans_penilaian = array();
    //     $delete = TRUE;
    //     if(!empty($arr_kode_pegawai)){
    //         $arr_id_trans_penilaian = $this->trans_penilaian_akhlak_peg_model->getIdPenilaian($bulan, $tahun, $arr_kode_pegawai);

    //         if($arr_id_trans_penilaian){
    //             $delete = $this->trans_penilaian_akhlak_peg_model->deletePenilaians($kode_kategori = '01', $arr_id_trans_penilaian);
    //         }
    //     }

    //     if($delete){
    //         //bagian simpan penilaian
    //         foreach ($data as $key => $value) {
    //             if($key != 'bulan' && $key != 'tahun'){
    //                 $exp_key_radio_name = explode('-', $key);
    //                 $nama_field_input = $exp_key_radio_name[0];
    //                 if($nama_field_input == 'penilaian_penyakit_kerja'){
    //                     $param_penilaian = $exp_key_radio_name[1];
    //                     $exp_param_penilaian = explode('_',$param_penilaian);
    
    //                     $mpg_kode = $exp_param_penilaian['0'];
    //                     $jenis_penilaian = $exp_param_penilaian[1];
    //                     $simpan = $this->trans_penilaian_akhlak_peg_model->simpan($bulan, $tahun, $mpg_kode, $penilai = $this->mpg_kode, $jenis_penilaian, $status_penilaian = $value);
    //                     unset($data[$key]);
    //                 }
    //             }
    //         }

    //         //bagian simpan verif penilaian
    //         foreach ($data as $key => $value) {
    //             if($key != 'bulan' && $key != 'tahun'){
    //                 $exp_key_radio_name = explode('-', $key);
    //                 $nama_field_input = $exp_key_radio_name[0];
    //                 $mpg_kode = $exp_key_radio_name[1];
    //                 if($nama_field_input == 'list_verif_penyakit_kerja'){
    //                     $simpan = $this->trans_penilaian_akhlak_peg_model->simpanVerif($bulan, $tahun, $mpg_kode, $penilai = $this->mpg_kode);
    //                 }
    //             }
    //         }
    //         $response = array(
    //             'status'=>TRUE,
    //             'msg'=>'Berhasil simpan. Proses simpan sudah selesai. Cek kembali untuk memastikan data telah sesuai.'
    //         );
    //     }else{
    //         $response = array(
    //             'status'=>FALSE,
    //             'msg'=>'GAGAL SIMPAN ! Terjadi kesalahan MOHON ulangi proses.'
    //         );
    //     }
    //     echo json_encode($response);
    // }

    function simpanPenilaianPenyakitKerja(){
        $data = $this->input->post();
        // echo '<pre>';var_dump($data);echo '</pre>';
        // unset($data['penilaian_penyakit_kerja-1917_18']);
        // echo '<pre>';var_dump($data);echo '</pre>';
        // die();
        $bulan = $this->input->post('bulan');
        $tahun = $this->input->post('tahun');      
        
        $mu_id = $this->user;
        $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawai($mu_id);
        $unit_ternilai = $data_pegawai['MST_UNIT_MSU_KODE'];

        $is_kode_pegawai_bypass_kepala = (in_array($data_pegawai['MPG_KODE'],$this->mpg_kode_bypass_kepala))?TRUE:FALSE;
        $is_pj_adlog = FALSE;
        if(isset($data_pegawai['JABATAN_KODE'])){
            $exp_jabatan_kode = explode(',',$data_pegawai['JABATAN_KODE']);
            $is_pj_adlog = (!empty(array_intersect($this->kode_jabfung_pj_adlog, $exp_jabatan_kode)))?TRUE:FALSE;
            if($is_pj_adlog){
                $unit_ternilai = ''; //null karena akan membaca fungsi F_CEK_HAK_AKSES_UNIT di model
            }
        }

        $is_karu = FALSE;
        $unit_by_karu = $this->trans_penilaian_akhlak_peg_model->getArrUnitByKaru($data_pegawai['MPG_KODE']);
        if($unit_by_karu){
            $arr_unit_by_karu = array();
            foreach ($unit_by_karu as $key => $value) {
                $arr_unit_by_karu[] = $value['MST_UNIT_MSU_KODE'];
            }
            $unit_ternilai = $arr_unit_by_karu;
            $is_karu = TRUE;
        }
        
        if(($data_pegawai['MPG_KODE'] != $data_pegawai['MPG_KODE_KEPALA']) && !$is_kode_pegawai_bypass_kepala && !$is_pj_adlog && !$is_karu){
            $response = array(
                'status'=>FALSE,
                'msg'=>'GAGAL SIMPAN ! ANDA TIDAK PUNYA HAK AKSES UNTUK MENGUBAH DATA PENILAIAN. 1'
            );
            echo json_encode($response);
            return FALSE;
        }
        $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai, $is_pj_adlog);
        $arr_kode_pegawai = array();
        foreach ($list_pegawai_tampil as $key => $value) {
            $arr_kode_pegawai[] =   $value['MPG_KODE'];
        }
        $arr_id_trans_penilaian = array();
        $delete = TRUE;
        if(!empty($arr_kode_pegawai)){
            $arr_id_trans_penilaian = $this->trans_penilaian_akhlak_peg_model->getIdPenilaian($bulan, $tahun, $arr_kode_pegawai);

            if($arr_id_trans_penilaian){
                $delete = $this->trans_penilaian_akhlak_peg_model->deletePenilaians($kode_kategori = '01', $arr_id_trans_penilaian);
                // $unverif = $this->trans_penilaian_akhlak_peg_model->unverifPenilaians($arr_id_trans_penilaian, $penilai = $this->mpg_kode);
            }
        }

        if($delete){
            //bagian simpan penilaian
            foreach ($data as $key => $value) {
                if($key != 'bulan' && $key != 'tahun'){
                    $exp_key_radio_name = explode('-', $key);
                    $nama_field_input = $exp_key_radio_name[0];
                    if($nama_field_input == 'penilaian_penyakit_kerja'){
                        $param_penilaian = $exp_key_radio_name[1];
                        $exp_param_penilaian = explode('_',$param_penilaian);
    
                        $mpg_kode = $exp_param_penilaian['0'];
                        $jenis_penilaian = $exp_param_penilaian[1];
                        $simpan = $this->trans_penilaian_akhlak_peg_model->simpan($bulan, $tahun, $mpg_kode, $penilai = $this->mpg_kode, $jenis_penilaian, $status_penilaian = $value);
                        unset($data[$key]);
                    }
                }
            }

            //bagian simpan verif penilaian
            foreach ($data as $key => $value) {
                if($key != 'bulan' && $key != 'tahun'){
                    $exp_key_radio_name = explode('-', $key);
                    $nama_field_input = $exp_key_radio_name[0];
                    $mpg_kode = $exp_key_radio_name[1];
                    if($nama_field_input == 'list_verif_penyakit_kerja'){
                        $simpan = $this->trans_penilaian_akhlak_peg_model->simpanVerif($bulan, $tahun, $mpg_kode, $penilai = $this->mpg_kode);
                    }
                }
            }
            $response = array(
                'status'=>TRUE,
                'msg'=>'Berhasil simpan. Proses simpan sudah selesai. Cek kembali untuk memastikan data telah sesuai.'
            );
        }else{
            $response = array(
                'status'=>FALSE,
                'msg'=>'GAGAL SIMPAN ! Terjadi kesalahan MOHON ulangi proses.'
            );
        }
        echo json_encode($response);
    }
    function simpanPenilaianPersonalGrooming(){
        $data = $this->input->post();
        $bulan = $this->input->post('bulan');
        $tahun = $this->input->post('tahun');      
        
        $mu_id = $this->user;
        $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawai($mu_id);
        $unit_ternilai = $data_pegawai['MST_UNIT_MSU_KODE'];

        $is_kode_pegawai_bypass_kepala = (in_array($data_pegawai['MPG_KODE'],$this->mpg_kode_bypass_kepala))?TRUE:FALSE;
        $is_pj_adlog = FALSE;
        if(isset($data_pegawai['JABATAN_KODE'])){
            $exp_jabatan_kode = explode(',',$data_pegawai['JABATAN_KODE']);
            $is_pj_adlog = (!empty(array_intersect($this->kode_jabfung_pj_adlog, $exp_jabatan_kode)))?TRUE:FALSE;
            if($is_pj_adlog){
                $unit_ternilai = ''; //null karena akan membaca fungsi F_CEK_HAK_AKSES_UNIT di model
            }
        }

        $is_karu = FALSE;
        $unit_by_karu = $this->trans_penilaian_akhlak_peg_model->getArrUnitByKaru($data_pegawai['MPG_KODE']);
        if($unit_by_karu){
            $arr_unit_by_karu = array();
            foreach ($unit_by_karu as $key => $value) {
                $arr_unit_by_karu[] = $value['MST_UNIT_MSU_KODE'];
            }
            $unit_ternilai = $arr_unit_by_karu;
            $is_karu = TRUE;
        }

        if(($data_pegawai['MPG_KODE'] != $data_pegawai['MPG_KODE_KEPALA']) && !$is_kode_pegawai_bypass_kepala && !$is_pj_adlog && !$is_karu){
            $response = array(
                'status'=>FALSE,
                'msg'=>'GAGAL SIMPAN ! ANDA TIDAK PUNYA HAK AKSES UNTUK MENGUBAH DATA PENILAIAN. 2'
            );
            echo json_encode($response);
            return FALSE;
        }
        $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai, $is_pj_adlog);
        $arr_kode_pegawai = array();
        foreach ($list_pegawai_tampil as $key => $value) {
            $arr_kode_pegawai[] =   $value['MPG_KODE'];
        }
        $arr_id_trans_penilaian = array();
        $delete = TRUE;
        if(!empty($arr_kode_pegawai)){
            $arr_id_trans_penilaian = $this->trans_penilaian_akhlak_peg_model->getIdPenilaian($bulan, $tahun, $arr_kode_pegawai);

            if($arr_id_trans_penilaian){
                $delete = $this->trans_penilaian_akhlak_peg_model->deletePenilaians($kode_kategori = '02', $arr_id_trans_penilaian);
            }
        }

        if($delete){
            foreach ($data as $key => $value) {
                if($key != 'bulan' && $key != 'tahun'){
                    $exp_key_radio_name = explode('-', $key);
                    $param_penilaian = $exp_key_radio_name[1];

                    $nama_field_input = $exp_key_radio_name[0];
                    if($nama_field_input == 'penilaian_personal_grooming'){
                        $exp_param_penilaian = explode('_',$param_penilaian);

                        $mpg_kode = $exp_param_penilaian['0'];
                        $jenis_penilaian = $exp_param_penilaian[1];
                        $simpan = $this->trans_penilaian_akhlak_peg_model->simpan($bulan, $tahun, $mpg_kode, $penilai = $this->mpg_kode, $jenis_penilaian, $status_penilaian = $value);

                        unset($data[$key]);
                    }
                }
            }

            //bagian simpan verif penilaian
            foreach ($data as $key => $value) {
                if($key != 'bulan' && $key != 'tahun'){
                    $exp_key_radio_name = explode('-', $key);
                    $nama_field_input = $exp_key_radio_name[0];
                    $mpg_kode = $exp_key_radio_name[1];
                    if($nama_field_input == 'list_verif_personal_grooming'){
                        $simpan = $this->trans_penilaian_akhlak_peg_model->simpanVerif($bulan, $tahun, $mpg_kode, $penilai = $this->mpg_kode);
                    }
                }
            }

            $response = array(
                'status'=>TRUE,
                'msg'=>'Berhasil simpan. Proses simpan sudah selesai. Cek kembali untuk memastikan data telah sesuai.'
            );
        }else{
            $response = array(
                'status'=>FALSE,
                'msg'=>'GAGAL SIMPAN ! Terjadi kesalahan MOHON ulangi proses.'
            );
        }

        echo json_encode($response);
    }

    public function export_pdf(){
        $this->load->library('Pdf');
        $this->load->helper(
            array('application_helper', 'sys_helper')
        );
        $tab = $this->input->get("tab");
        $bulan = $this->input->get("bulan");
        $tahun = $this->input->get("tahun");

        $data_pdf['title'] = 'Laporan Penilaian Akhlak Pegawai';
        $data_pdf['bulan'] = $bulan;
        $data_pdf['tahun'] = $tahun;

        $data_pdf['rs'] = $this->trans_penilaian_akhlak_peg_model->get_all('MST_RS',true);
        
        $mu_id = $this->user;
        $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawai($mu_id);
        $data['pegawai'] = $data_pegawai;

        $is_kode_pegawai_bypass_kepala = (in_array($data['pegawai']['MPG_KODE'],$this->mpg_kode_bypass_kepala))?TRUE:FALSE;
        
        $is_pj_adlog = FALSE;
        if(isset($data['pegawai']['JABATAN_KODE'])){
            $exp_jabatan_kode = explode(',',$data['pegawai']['JABATAN_KODE']);
            $is_pj_adlog = (!empty(array_intersect($this->kode_jabfung_pj_adlog, $exp_jabatan_kode)))?TRUE:FALSE;
        }

        $is_karu = FALSE;
        $unit_by_karu = $this->trans_penilaian_akhlak_peg_model->getArrUnitByKaru($data['pegawai']['MPG_KODE']);
        if($unit_by_karu){
            $is_karu = TRUE;
        }

        if(($data['pegawai']['MPG_KODE'] != $data['pegawai']['MPG_KODE_KEPALA']) && !$is_kode_pegawai_bypass_kepala && !$is_pj_adlog && !$is_karu){
            $param_mpg_kode = $data['pegawai']['MPG_KODE'];

            $list_pegawai_tampil = array(
                array(
                    'MPG_KODE'=>$param_mpg_kode,
                    'NAMA'=>$data['pegawai']['NAMA']
                )
            ); 
        }
        elseif($is_karu){
            $arr_unit_by_karu = array();
            foreach ($unit_by_karu as $key => $value) {
                $arr_unit_by_karu[] = $value['MST_UNIT_MSU_KODE'];
            }
            $unit_ternilai = $arr_unit_by_karu;

            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai);
        }
        elseif($is_pj_adlog){
            $unit_ternilai = "";

            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai, $is_pj_adlog);
        }
        else{
            $unit_ternilai = $data['pegawai']['MST_UNIT_MSU_KODE'];

            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai);
        }    
    
        if($tab == 'tab_penyakit_kerja'){
            $kode_jenis_penilaian = '01';
        }
        elseif($tab == 'tab_personal_grooming'){
            $kode_jenis_penilaian = '02';
        }

        $data_penilaian = $this->trans_penilaian_akhlak_peg_model->getPenilaian($bulan, $tahun, $unit_ternilai, $kode_jenis_penilaian, $param_mpg_kode, $status_verif = '', $is_pj_adlog);

        $data_formatted = array();
        foreach ($data_penilaian as $key => $value) {
            $kode_pegawai = $value['KODE_PEGAWAI'];
            // $bulan_penilaian = $value['BULAN_PENILAIAN'];
            $jenis_penilaian = $value['JENIS_PENILAIAN'];

            if(!isset($data_formatted[$kode_pegawai][$jenis_penilaian])){
                $data_formatted[$kode_pegawai][$jenis_penilaian] = $value['STATUS_PENILAIAN'];
            }
        }

        $jenis_penilaian = $this->trans_penilaian_akhlak_peg_model->getJenisPenilaian($kode_jenis_penilaian);

        $table_penilaian = '<table>
          <thead>
            <tr class="bordered">
              <td class="tx-center"><div style="font-size:18pt">&nbsp;</div><b>NAMA</b></td>';
        foreach ($jenis_penilaian as $key => $value) {
            $table_penilaian .= '<td class="tx-center"><div style="font-size:6pt">&nbsp;</div><b>'.$value['NAMA'].'</b><br />('.$value['KETERANGAN'].')</td>';
        }
        $table_penilaian .='</tr>';
        $table_penilaian .='</thead>';
        $table_penilaian .= '<tbody>';

        foreach ($list_pegawai_tampil as $key => $value) {
            $kode_pegawai = $value['MPG_KODE'];
            $table_penilaian .='<tr class="bordered"><td class="tx-center">'.$value['NAMA'].'</td>';
            foreach ($jenis_penilaian as $key => $value) {
                $status_penilaian = '';
                if(isset($data_formatted[$kode_pegawai][$value['ID']])){
                    $status_penilaian = $data_formatted[$kode_pegawai][$value['ID']];
                }

                $status = '-';

                if($status_penilaian == '1'){
                    $status = 'Ya';
                }
                elseif($status_penilaian == '2'){
                    $status = 'Tidak';
                }
                elseif($status_penilaian == '0'){
                    $status = 'Tidak Dinilai';
                }


                $table_penilaian .='<td class="tx-center">
                    '.$status.'
                </td>';
            }
            $table_penilaian .= '</tr>';
        }
        $table_penilaian .= '</tbody></table>';

        $data_pdf['table_penilaian'] = $table_penilaian;

        $arr_bulan = array(
            "01"=>"Januari",
            "02"=>"Februari",
            "03"=>"Maret",
            "04"=>"April",
            "05"=>"Mei",
            "06"=>"Juni",
            "07"=>"Juli",
            "08"=>"Agustus",
            "09"=>"September",
            "10"=>"Oktober",
            "11"=>"November",
            "12"=>"Desember"
        );

        $data_pdf['bulan_text'] = strtoupper($arr_bulan[$bulan]);

        $this->load->view('sdm/pdf/view_laporan_penilaian_akhlak_peg.php', $data_pdf);
    }

    public function export_pdf_all(){
        $this->load->library('Pdf');
        $this->load->helper(
            array('application_helper', 'sys_helper')
        );
        $bulan = $this->input->get("bulan");
        $tahun = $this->input->get("tahun");

        $data_pdf['title'] = 'Laporan Akhlak Personal Grooming';
        $data_pdf['bulan'] = $bulan;
        $data_pdf['tahun'] = $tahun;

        $data_pdf['rs'] = $this->trans_penilaian_akhlak_peg_model->get_all('MST_RS',true);
        
        $mu_id = $this->user;
        $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawai($mu_id);
        $data['pegawai'] = $data_pegawai;

        $is_kode_pegawai_bypass_kepala = (in_array($data['pegawai']['MPG_KODE'],$this->mpg_kode_bypass_kepala))?TRUE:FALSE;
        
        $is_pj_adlog = FALSE;
        if(isset($data['pegawai']['JABATAN_KODE'])){
            $exp_jabatan_kode = explode(',',$data['pegawai']['JABATAN_KODE']);
            $is_pj_adlog = (!empty(array_intersect($this->kode_jabfung_pj_adlog, $exp_jabatan_kode)))?TRUE:FALSE;
        }

        $is_karu = FALSE;
        $unit_by_karu = $this->trans_penilaian_akhlak_peg_model->getArrUnitByKaru($data['pegawai']['MPG_KODE']);
        if($unit_by_karu){
            $is_karu = TRUE;
        }

        if(($data['pegawai']['MPG_KODE'] != $data['pegawai']['MPG_KODE_KEPALA']) && !$is_kode_pegawai_bypass_kepala && !$is_pj_adlog && !$is_karu){
            $param_mpg_kode = $data['pegawai']['MPG_KODE'];

            $list_pegawai_tampil = array(
                array(
                    'MPG_KODE'=>$param_mpg_kode,
                    'NAMA'=>$data['pegawai']['NAMA']
                )
            ); 
        }
        elseif($is_karu){
            $arr_unit_by_karu = array();
            foreach ($unit_by_karu as $key => $value) {
                $arr_unit_by_karu[] = $value['MST_UNIT_MSU_KODE'];
            }
            $unit_ternilai = $arr_unit_by_karu;

            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai);
        }
        elseif($is_pj_adlog){
            $unit_ternilai = "";

            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai, $is_pj_adlog);
        }
        else{
            $unit_ternilai = $data['pegawai']['MST_UNIT_MSU_KODE'];

            $param_mpg_kode = '';

            $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $unit_ternilai);
        }    
    
        $kode_jenis_penilaian = '01';

        $data_penilaian = $this->trans_penilaian_akhlak_peg_model->getPenilaian($bulan, $tahun, $unit_ternilai, $kode_jenis_penilaian, $param_mpg_kode, $status_verif = '', $is_pj_adlog);

        $data_formatted = array();
        foreach ($data_penilaian as $key => $value) {
            $kode_pegawai = $value['KODE_PEGAWAI'];
            // $bulan_penilaian = $value['BULAN_PENILAIAN'];
            $jenis_penilaian = $value['JENIS_PENILAIAN'];

            if(!isset($data_formatted[$kode_pegawai][$jenis_penilaian])){
                $data_formatted[$kode_pegawai][$jenis_penilaian] = $value['STATUS_PENILAIAN'];
            }
        }

        $jenis_penilaian = $this->trans_penilaian_akhlak_peg_model->getJenisPenilaian($kode_jenis_penilaian);

        $table_penilaian = '<table>
          <thead>
            <tr class="bordered">
              <td class="tx-center"><div style="font-size:18pt">&nbsp;</div><b>NAMA</b></td>';
        foreach ($jenis_penilaian as $key => $value) {
            $table_penilaian .= '<td class="tx-center"><div style="font-size:6pt">&nbsp;</div><b>'.$value['NAMA'].'</b><br />('.$value['KETERANGAN'].')</td>';
        }
        $table_penilaian .='</tr>';
        $table_penilaian .='</thead>';
        $table_penilaian .= '<tbody>';

        foreach ($list_pegawai_tampil as $key => $value) {
            $kode_pegawai = $value['MPG_KODE'];
            $table_penilaian .='<tr class="bordered"><td class="tx-center">'.$value['NAMA'].'</td>';
            foreach ($jenis_penilaian as $key => $value) {
                $status_penilaian = '';
                if(isset($data_formatted[$kode_pegawai][$value['ID']])){
                    $status_penilaian = $data_formatted[$kode_pegawai][$value['ID']];
                }

                $status = '-';

                if($status_penilaian == '1'){
                    $status = 'Ya';
                }
                elseif($status_penilaian == '2'){
                    $status = 'Tidak';
                }
                elseif($status_penilaian == '0'){
                    $status = 'Tidak Dinilai';
                }


                $table_penilaian .='<td class="tx-center">
                    '.$status.'
                </td>';
            }
            $table_penilaian .= '</tr>';
        }
        $table_penilaian .= '</tbody></table>';

        $data_pdf['table_penilaian'] = $table_penilaian;






        $kode_jenis_penilaian = '02';

        $data_penilaian = $this->trans_penilaian_akhlak_peg_model->getPenilaian($bulan, $tahun, $unit_ternilai, $kode_jenis_penilaian, $param_mpg_kode, $status_verif = '', $is_pj_adlog);

        $data_formatted = array();
        foreach ($data_penilaian as $key => $value) {
            $kode_pegawai = $value['KODE_PEGAWAI'];
            // $bulan_penilaian = $value['BULAN_PENILAIAN'];
            $jenis_penilaian = $value['JENIS_PENILAIAN'];

            if(!isset($data_formatted[$kode_pegawai][$jenis_penilaian])){
                $data_formatted[$kode_pegawai][$jenis_penilaian] = $value['STATUS_PENILAIAN'];
            }
        }

        $jenis_penilaian = $this->trans_penilaian_akhlak_peg_model->getJenisPenilaian($kode_jenis_penilaian);

        $table_penilaian = '<table>
          <thead>
            <tr class="bordered">
              <td class="tx-center"><div style="font-size:18pt">&nbsp;</div><b>NAMA</b></td>';
        foreach ($jenis_penilaian as $key => $value) {
            $table_penilaian .= '<td class="tx-center"><div style="font-size:6pt">&nbsp;</div><b>'.$value['NAMA'].'</b><br />('.$value['KETERANGAN'].')</td>';
        }
        $table_penilaian .='</tr>';
        $table_penilaian .='</thead>';
        $table_penilaian .= '<tbody>';

        foreach ($list_pegawai_tampil as $key => $value) {
            $kode_pegawai = $value['MPG_KODE'];
            $table_penilaian .='<tr class="bordered"><td class="tx-center">'.$value['NAMA'].'</td>';
            foreach ($jenis_penilaian as $key => $value) {
                $status_penilaian = '';
                if(isset($data_formatted[$kode_pegawai][$value['ID']])){
                    $status_penilaian = $data_formatted[$kode_pegawai][$value['ID']];
                }

                $status = '-';

                if($status_penilaian == '1'){
                    $status = 'Ya';
                }
                elseif($status_penilaian == '2'){
                    $status = 'Tidak';
                }
                elseif($status_penilaian == '0'){
                    $status = 'Tidak Dinilai';
                }


                $table_penilaian .='<td class="tx-center">
                    '.$status.'
                </td>';
            }
            $table_penilaian .= '</tr>';
        }
        $table_penilaian .= '</tbody></table>';

        $data_pdf['table_penilaian_grooming'] = $table_penilaian;

        $arr_bulan = array(
            "01"=>"Januari",
            "02"=>"Februari",
            "03"=>"Maret",
            "04"=>"April",
            "05"=>"Mei",
            "06"=>"Juni",
            "07"=>"Juli",
            "08"=>"Agustus",
            "09"=>"September",
            "10"=>"Oktober",
            "11"=>"November",
            "12"=>"Desember"
        );

        $data_pdf['bulan_text'] = strtoupper($arr_bulan[$bulan]);

        $this->load->view('sdm/pdf/view_laporan_penilaian_akhlak_peg_all.php', $data_pdf);
    }

    function getRtlKasatker(){
        $mu_id = $this->user;
        $data_pegawai = $this->trans_penilaian_akhlak_peg_model->getDataPegawai($mu_id);
        $list_pegawai_tampil = $this->trans_penilaian_akhlak_peg_model->getDataPegawaiUnit($bulan, $tahun, $data_pegawai['MST_UNIT_MSU_KODE']);
        $unit_ternilai = $data_pegawai['MST_UNIT_MSU_KODE'];

        $is_kode_pegawai_bypass_kepala = (in_array($data_pegawai['MPG_KODE'],$this->mpg_kode_bypass_kepala))?TRUE:FALSE;
        $is_pj_adlog = FALSE;
        if(isset($data_pegawai['JABATAN_KODE'])){
            $exp_jabatan_kode = explode(',',$data_pegawai['JABATAN_KODE']);
            $is_pj_adlog = (!empty(array_intersect($this->kode_jabfung_pj_adlog, $exp_jabatan_kode)))?TRUE:FALSE;
            if($is_pj_adlog){
                $unit_ternilai = ''; //null karena akan membaca fungsi F_CEK_HAK_AKSES_UNIT di model
            }
            
        }
        $is_karu = FALSE;
        $unit_by_karu = $this->trans_penilaian_akhlak_peg_model->getArrUnitByKaru($data_pegawai['MPG_KODE']);
        if($unit_by_karu){
            $arr_unit_by_karu = array();
            foreach ($unit_by_karu as $key => $value) {
                $arr_unit_by_karu[] = $value['MST_UNIT_MSU_KODE'];
            }
            $unit_ternilai = $arr_unit_by_karu;
            $is_karu = TRUE;
        }

        $response = array(
            'msg'=>'',
            'status'=>FALSE,
            'data'=>array()
        );
        if(($data_pegawai['MPG_KODE'] != $data_pegawai['MPG_KODE_KEPALA']) && !$is_kode_pegawai_bypass_kepala && !$is_pj_adlog &&!$is_karu){
            $response['msg'] = 'Anda tidak punya hak akses bagian Rencana Tindak Lanjut';
            echo json_encode($response);
            return FALSE;
        }

        $bulan = $this->input->post("bulan");
        $tahun = $this->input->post("tahun");
        $status_rtl_kasatker = $this->input->post("status_rtl_kasatker"); 
        $status_rtl_sdm = $this->input->post("status_rtl_sdm");

        if($is_pj_adlog){
            $param_get_rtl = array(
                "bulan" => $bulan,
                "tahun" => $tahun,
                "status_rtl_kasatker" => $status_rtl_kasatker,
                "status_rtl_sdm" => $status_rtl_sdm,
                "msu_kode" => '',
                "is_pj_adlog"=>$is_pj_adlog,
                "arr_satker"=>''
            );
        }elseif($is_karu){
            $param_get_rtl = array(
                "bulan" => $bulan,
                "tahun" => $tahun,
                "status_rtl_kasatker" => $status_rtl_kasatker,
                "status_rtl_sdm" => $status_rtl_sdm,
                "msu_kode" => $unit_ternilai,
                "is_pj_adlog"=>$is_pj_adlog,
                "arr_satker"=>''
            );
        }else{
            $param_get_rtl = array(
                "bulan" => $bulan,
                "tahun" => $tahun,
                "status_rtl_kasatker" => $status_rtl_kasatker,
                "status_rtl_sdm" => $status_rtl_sdm,
                "msu_kode" => $unit_ternilai,
                "is_pj_adlog"=>$is_pj_adlog,
                "arr_satker"=>''
            );
        }

        $data_rtl = $this->trans_penilaian_akhlak_peg_model->getRtl($param_get_rtl);

        if(empty($data_rtl)){
            $response['msg'] = 'Belum ada data penilaian yang memerlukan RTL pada bulan dan satker yang diinginkan.';
        }
        else{
            $response = array(
                'msg'=>'',
                'status'=>TRUE,
                'data'=>$data_rtl
            );
        }
        echo json_encode($response);
    }
    
    function simpanRtlKasatker(){
        echo '<pre>';var_dump($_POST);echo '</pre>';die();

        $data_rtl = $this->input->post("data_rtl");
        $data_rtl_sdm = $this->input->post("data_rtl_sdm");

        if($data_rtl_sdm){
            $is_rtl_sdm = $this->trans_penilaian_akhlak_peg_model->isUserPembinaan($this->user);
            if(!$is_rtl_sdm){
                $return = array(
                    'status'=>FALSE,
                    'msg'=>'GAGAL ! Proses dihentikan karena terdeteksi mengubah RTL SDM dengan user tanpa hak akses RTL SDM',
                    'data'=>array()
                );
                echo json_encode($return);
                return FALSE;
            }
        }

        $return = array(
            'status'=>FALSE,
            'msg'=>'Belum ada data inputan RTL',
            'data'=>array()
        );

        if($data_rtl){
            foreach ($data_rtl['id'] as $key => $value) {
                $is_null_rtl_sdm = $this->trans_penilaian_akhlak_peg_model->isNullRtlSdm($value);
                if($is_null_rtl_sdm){
                    $simpan = $this->trans_penilaian_akhlak_peg_model->simpanRtlKasatker($value, $data_rtl['rtl'][$key]);
                }
            }
            $return = array(
                'status'=>TRUE,
                'msg'=>'',
                'data'=>array()
            );
        }
        if($data_rtl_sdm){
            foreach ($data_rtl_sdm['id'] as $key => $value) {
                $simpan = $this->trans_penilaian_akhlak_peg_model->simpanRtlSdmPenilaianAkhlakPegawaiById($value, $data_rtl_sdm['rtl'][$key]);
            }
            $return = array(
                'status'=>TRUE,
                'msg'=>'',
                'data'=>array()
            );
        }

        echo json_encode($return);
    }

    function infoIndikatorPenilaianAkhlak(){
        $img_kkp = '1719512447_5.pdf';
        $mediaType = $this->getMediaType($img_kkp);
        $content = @getContentFileServer('upload_kkp_ikt', $img_kkp, 'Content-Type: '. $mediaType);

        if(!$content) {
            echo 'File tidak ditemukan.';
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