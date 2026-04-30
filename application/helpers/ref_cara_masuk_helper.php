<?php

if(! function_exists('showDropdownStatusRekamMedis')){
	function showDropdownStatusRekamMedis(){
		$ci = & get_instance();
        $ci->load->model('referensi/ref_cara_masuk_model');
        $list_statusrekammedis = $ci->ref_cara_masuk_model->getAllStatusRekamMedis();

		echo '<select name="statusrekammedis" id="inputStatusRekamMedis" disabled required>';
        echo '<option value="">...</option>';
		foreach ($list_statusrekammedis->result() as $row) {
		//while ($row = oci_fetch_array($list_statusrekammedis, OCI_RETURN_LOBS)) {
			echo '<option value="'.$row->RSR_KODE.'">'.$row->RSR_NAMA.'</option>';
        }
		echo '</select>';
	}
}

if(! function_exists('showDropdownKodeStatusMedis')){
	function showDropdownKodeStatusMedis(){
		$ci = & get_instance();
        $ci->load->model('referensi/ref_cara_masuk_model');
        $list_kodestatusmedis = $ci->ref_cara_masuk_model->getAllKodeStatusMedis();

		echo '<select name="kodestatusmedis" id="inputKodeStatusMedis" disabled required>';
        echo '<option value="">...</option>';
		foreach ($list_kodestatusmedis->result() as $row) {
		//while ($row = oci_fetch_array($list_kodestatusmedis, OCI_RETURN_LOBS)) {
			echo '<option value="'.$row->RSMDS_KODE.'">'.$row->RSMDS_NAMA.'</option>';
        }
		echo '</select>';
	}
}