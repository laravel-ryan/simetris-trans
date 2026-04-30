<?php


if (!function_exists('showDropdownParentPengadaan')) {
    function showDropdownParentPengadaan() {
        $ci = & get_instance();
        $ci->load->model('referensi/ref_jenis_pengadaan_brg_jasa_model');
        $list_pengadaan = $ci->ref_jenis_pengadaan_brg_jasa_model->get_jenis_pengadaan_brg_jasa();

        echo '<select name="parent" id="inputParent">';
        echo '<option value="0">...</option>';
        //while ($row = oci_fetch_array($list_kelas, OCI_RETURN_LOBS)) {
		foreach ($list_pengadaan->result() as $row) {
            echo '<option value="' . $row->RJPBJ_KODE . '">' . $row->RJPBJ_NAMA . '</option>';
        }
        echo '</select>';
    }
}

if (!function_exists('writeArrayTree2')) {
    function writeArrayTree2($arrInput, $lvl) {
		for($i=0; $i<sizeof($arrInput); $i++){
			if($arrInput[$i]['level'] == $lvl){
				$tab='';
				for($j=1; $j<$lvl; $j++){
					$tab = $tab.'&nbsp;&nbsp;';
				}
				
				if ($arrInput[$i]['aktif'] == 0) {
					$isaktif = '<span class="label label-important">Nonaktif</span>';
				} else {
					$isaktif = '<span class="label label-success">Aktif</span>';
				}
				
				echo '<tr id="' . $arrInput[$i]['kode'] . '" class="value">';
				echo '<td>' . $tab . $arrInput[$i]['kode'] . '</td>';
				echo '<td>' . $tab . $arrInput[$i]['nama'] . '</td>';
				echo '<td>' . $tab . $arrInput[$i]['deskripsi'] . '</td>';
				echo '<td>' . $tab . $arrInput[$i]['parent'] . '</td>';
				echo '<td>' . $tab . $arrInput[$i]['level'] . '</td>';
				echo '<td>' . $tab . $isaktif . '</td>';
				echo '</tr>';
				
				$childArr = getChildArray($arrInput,$arrInput[$i]['kode']);
				if(sizeof($childArr) > 0){
					writeArrayTree($childArr, $lvl+1);
				}
			}
		}
    }
}
