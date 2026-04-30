<?php
if (!function_exists('generate_signature_doku')) {
    /*
    *$request_body => json from request body
    *reff:https://jokul.doku.com/docs/docs/technical-references/generate-signature
    *
    *$request_date => Timestamp request on UTC time in ISO8601 UTC+0 format. It means to proceed transaction on UTC+7 (WIB), app need to subtract time with 7. Ex: to proceed transaction on September 22th 2020 at 08:51:00 WIB, the timestamp should be 2020-09-22T01:51:00Z
    *sample: 2021-05-10T05:37:49Z
    *generate in php: $timestamp_iso8601 = gmdate('Y-m-d\TH:i:s\Z', time());
    *$payment_client_id => payment client ID doku
    *$payment_secret_key => payment secret key doku
    */
    function generate_signature_doku($request_body, $request_date, $request_id, $payment_client_id, $payment_secret_key, $target_path){
        $client_id = $payment_client_id;
        $secret_key = $payment_secret_key;

        // Generate Digest
        $digest_value = base64_encode(hash('sha256', $request_body, true));

        // Prepare Signature Component
        $component_signature = "Client-Id:".$client_id ."\n".
                            "Request-Id:".$request_id . "\n".
                            "Request-Timestamp:".$request_date ."\n".
                            "Request-Target:".$target_path ."\n".
                            "Digest:".$digest_value;

        // Calculate HMAC-SHA256 base64 from all the components above
        $signature = base64_encode(hash_hmac('sha256', $component_signature, $secret_key, true));

        // Sample of Usage
        $header_signature = "HMACSHA256=".$signature;
        return $header_signature;
    }
}
if (!function_exists('generate_request_id_doku')) {
    /*
    *$app -> aplikasi
    *$id -> id transaksi
    *$timestamp -> unix timestamp
    */
    function generate_request_id_doku($app, $id, $timestamp){
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $segment = '';
        for ($i = 0; $i < 5; $i++) {
            $segment .= $characters[rand(0, $charactersLength - 1)];
        }
        $request_id = $segment.'-'.$app.'-'.$id.'-'.$timestamp;
        //(randon string)-(aplikasi)-(id)-(timestamp)
        //req: uniq, dapat diganti jika kurang cocok *max 128 karakter
        return $request_id;
    }
}