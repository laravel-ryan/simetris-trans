<?php

if (!function_exists('dropdownPKPT')) {

    function dropdownPKPT($attributes = 'id="select_pkpt" name="select_pkpt" class="form-control"', $selected = '') {
        echo '<select '.$attributes.'>';
        echo '<option value="">...</option>';
        echo '<option value="1">BPK</option>';
        echo '<option value="2">BPKP</option>';
        echo '<option value="3">KAP</option>';
        echo '<option value="4">ITJEN</option>';
        echo '<option value="5">SPI</option>';
        echo '</select>';
    }
}

if (!function_exists('dropdownMediaPengaduan')) {

    function dropdownMediaPengaduan($attributes = 'id="select_media_pengaduan" name="media_pengaduan" class="form-control"', $selected = '') {
        $ci = & get_instance();
        $ci->load->model('main/input_dashboard_model');
        $data = $ci->input_dashboard_model->getDropdownMediaPengaduan();

        $arrOption = buildTreeDropdownMdx($data);
        $lain_lain = array(
            'ID' => 'lain',
            'NAMA' => 'LAINNYA',
            'PARENT' => '0',
            'PARENT_TEXT' => NULL,
            'CHILDREN' => array()
        );
        foreach ($arrOption as $key => $value) {
            if($value['PARENT'] == '0' && empty($value['CHILDREN'])){
                $lain_lain['CHILDREN'][]=
                array(
                    'ID' => $value['ID'],
                    'NAMA' => $value['NAMA'],
                    'PARENT' => 'lain',
                    'PARENT_TEXT' => 'Lain-lain',
                    'CHILDREN' => array()
                );
                unset($arrOption[$key]);
            }
        }

        $arrOption = array_values($arrOption); //reindex array
        if(!empty($lain_lain['CHILDREN'])){
            array_push($arrOption,$lain_lain);
        }
        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($arrOption as $key => $value) {
            echo '<optgroup label="'.$value['NAMA'].'">';
            if(!empty($value['CHILDREN'])){
                foreach ($value['CHILDREN'] AS $key_children => $value_children) {
                    if (!empty($selected) && $value_children['ID'] == $selected) {
                        $selected_value = " selected";
                    } else {
                        $selected_value = "";
                    }
                    echo '<option value="'.$value_children['ID'].'"'.$selected_value.'>'.$value_children['NAMA'].'</option>';
                }
            }
        }
        echo '</select>';
    }

}

if (!function_exists('dropdownJenisPengaduan')) {

    function dropdownJenisPengaduan($attributes = 'id="select_jenis_pengaduan" name="jenis_pengaduan" class="form-control"', $selected = '') {
        $ci = & get_instance();
        $ci->load->model('main/input_dashboard_model');
        $data = $ci->input_dashboard_model->getDropdownJenisPengaduan();

        $arrOption = buildTreeDropdownMdx($data);
        $lain_lain = array(
            'ID' => 'lain',
            'NAMA' => 'LAINNYA',
            'PARENT' => '0',
            'PARENT_TEXT' => NULL,
            'CHILDREN' => array()
        );
        foreach ($arrOption as $key => $value) {
            if($value['PARENT'] == '0' && empty($value['CHILDREN'])){
                $lain_lain['CHILDREN'][]=
                array(
                    'ID' => $value['ID'],
                    'NAMA' => $value['NAMA'],
                    'PARENT' => 'lain',
                    'PARENT_TEXT' => 'Lain-lain',
                    'CHILDREN' => array()
                );
                unset($arrOption[$key]);
            }
        }

        $arrOption = array_values($arrOption); //reindex array
        if(!empty($lain_lain['CHILDREN'])){
            array_push($arrOption,$lain_lain);
        }
        echo '<select ' . $attributes . '>';
        echo '<option value="">...</option>';
        foreach ($arrOption as $key => $value) {
            echo '<optgroup label="'.$value['NAMA'].'">';
            if(!empty($value['CHILDREN'])){
                foreach ($value['CHILDREN'] AS $key_children => $value_children) {
                    if (!empty($selected) && $value_children['ID'] == $selected) {
                        $selected_value = " selected";
                    } else {
                        $selected_value = "";
                    }
                    echo '<option value="'.$value_children['ID'].'"'.$selected_value.'>'.$value_children['NAMA'].'</option>';
                }
            }
        }
        echo '</select>';
    }

}

function buildTreeDropdownMdx(array $elements, $parentId = '0') {
    $branch = array();

    foreach ($elements as $element) {
        if ($element['PARENT'] == $parentId) {
            $children = buildTreeDropdownMdx($elements, $element['ID']);
            if ($children) {
                $element['CHILDREN'] = $children;
            }
            $branch[] = $element;
        }
    }

    return $branch;
}

if (!function_exists('loginApiLimbah')) {

    function loginApiLimbah() {
        $ci = & get_instance();
        $end_point_url_login = '/auth/login';
        $url = BASE_URL_API_LIMBAH.$end_point_url_login;

        $postfields = json_encode(
            array(
                'username'=>'rsupsardjito@demo.com',
                'password'=>'Password123*'
            )
        );

        // $header = json_encode($header);
        // echo '<pre>';var_dump($url);echo '</pre>';
        // echo '<pre>';var_dump($header);echo '</pre>';
        // echo '<pre>';var_dump($signature);echo '</pre>';
        // echo '<pre>';var_dump($postfields);echo '</pre>';
        // echo 'string to sign = <pre>';var_dump($signature['string_to_sign']);echo '</pre>';
        // die();

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HEADER, TRUE);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postfields);
        
        //debug keluarin header request
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_VERBOSE, true);

        // $streamVerboseHandle = fopen('php://temp', 'w+');
        // curl_setopt($ch, CURLOPT_STDERR, $streamVerboseHandle);

        $response = curl_exec($ch);
        
        // lanjutan debug keluarin header request
        // mengakses variabel yg berisi keterangan curl 
        // rewind($streamVerboseHandle);
        // $verboseLog = stream_get_contents($streamVerboseHandle);
        
        // echo "cUrl verbose information:\n", 
        //      "<pre>", htmlspecialchars($verboseLog), "</pre>\n"; die();

        $data_return['httpcode'] = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $data_return['header_size'] = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $data_return['responseHeader'] = substr($response, 0, $data_return['header_size']);
        $responseBody = substr($response, $data_return['header_size']);
        $arr_response = json_decode($responseBody, 1);
        curl_close($ch);   

        return $arr_response;
    }
}


if (!function_exists('dataTimbulanLimbah')) {

    function dataTimbulanLimbah($token, $tgl_awal, $tgl_akhir) {
        $ci = & get_instance();

        $tgl_awal = implode('-', array_reverse(explode('-',$tgl_awal)));
        $tgl_akhir = implode('-', array_reverse(explode('-',$tgl_akhir)));

        $end_point_url_login = '/daily_transactions/'.ID_RS_YANKES.'?start_date='.$tgl_awal.'&end_date='.$tgl_akhir;
        $url = BASE_URL_API_LIMBAH.$end_point_url_login;

        $header = array();
        $header[] = 'Authorization: Bearer '.$token;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HEADER, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        // Set the return transfer option to true
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Execute the request
        $response = curl_exec($ch);

        $data_return['httpcode'] = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $data_return['header_size'] = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $data_return['responseHeader'] = substr($response, 0, $data_return['header_size']);
        $responseBody = substr($response, $data_return['header_size']);
        $arr_response = json_decode($responseBody, 1);
        
        curl_close($ch);   

        return $arr_response;
    }
}