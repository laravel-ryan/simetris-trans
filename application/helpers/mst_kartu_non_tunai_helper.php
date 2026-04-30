<?php

if(! function_exists('showDropdownRefJenisKartu')){
	function showDropdownRefJenisKartu(){
		$ci = & get_instance();
        $ci->load->model('master/mst_kartu_non_tunai_model');
        $list_refjeniskartu = $ci->mst_kartu_non_tunai_model->getAllRefJenisKartu();

		echo '<select name="refjeniskartu" id="inputRefJenisKartu" class="">'; 
        echo '<option value="">...</option>';
		while ($row = oci_fetch_array($list_refjeniskartu, OCI_RETURN_LOBS)) {
			echo '<option value="'.$row['RJK_KODE'].'">'.$row['RJK_NAMA'].'</option>';
        }
		echo '</select>';
	}
}

if(! function_exists('showDropdownBank')){
	function showDropdownBank(){
		$ci = & get_instance();
        $ci->load->model('master/mst_kartu_non_tunai_model');
        $list_bank = $ci->mst_kartu_non_tunai_model->getAllBank();

		echo '<select name="bank" id="inputBank" class="">'; 
        echo '<option value="">...</option>';
		while ($row = oci_fetch_array($list_bank, OCI_RETURN_LOBS)) {
			echo '<option value="'.$row['MBA_KODE'].'">'.$row['MBA_NAMA'].'</option>';
        }
		echo '</select>';
	}
}