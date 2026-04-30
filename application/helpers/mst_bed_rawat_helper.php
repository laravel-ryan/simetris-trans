<?php

if(! function_exists('showDropdownKamarRawat')){
	function showDropdownKamarRawat($attribute='name="kamarrawat" id="inputKamarRawat"'){
		$ci = & get_instance();
        $ci->load->model('master/mst_bed_rawat_model');
        $list_kamarrawat = $ci->mst_bed_rawat_model->getAllKamarRawat();

		echo '<select '.$attribute.'>'; 
        echo '<option value="">...</option>';
		foreach ($list_kamarrawat->result() as $row) {
			echo '<option value="'.$row->MKRWT_KODE.'">'.$row->MKRWT_NAMA.'</option>';
        }
		echo '</select>';
	}
}

if(! function_exists('showDropdownStatusInaktif')){
	function showDropdownStatusInaktif(){
		$ci = & get_instance();
        $ci->load->model('master/mst_bed_rawat_model');
        $list_statusinaktif = $ci->mst_bed_rawat_model->getAllStatusInaktif();

		echo '<select name="statusinaktif" id="inputStatusInaktif">'; 
        echo '<option value="">...</option>';
		while ($row = oci_fetch_array($list_statusinaktif, OCI_RETURN_LOBS)) {
			echo '<option value="'.$row['RSIN_KODE'].'">'.$row['RSIN_NAMA'].'</option>';
        }
		echo '</select>';
	}
}