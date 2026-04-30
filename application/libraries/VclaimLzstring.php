<?php defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . "libraries/lzstring/vendor/autoload.php";

class VclaimLzstring 
{
    public function __construct(){

    }

    function string_decrypt_lzstring($string,$header,$param=array())
    {   
        $id = !empty($param['id']) ? $param['id'] : VCLAIM_BPJS_CUST_ID;
        $key = !empty($param['key']) ? $param['key'] : VCLAIM_BPJS_CUST_KEY;
        $output         = false;
        $encrypt_method = 'AES-256-CBC';
        $consid         = $id;
        $conspwd        = $key;
        $timestamp      = !empty($header['X-Timestamp']) ? $header['X-Timestamp'] : $header['x-timestamp'];
        $signature      = $consid . $conspwd . $timestamp;
        $key            = hex2bin(hash('sha256', $signature));
        $iv             = substr(hex2bin(hash('sha256', $signature)), 0, 16);
        $output         = openssl_decrypt(base64_decode($string), $encrypt_method, $key, OPENSSL_RAW_DATA, $iv);
        return $output;
    }

    // function lzstring decompress https://github.com/nullpunkt/lz-string-php
    function decompress_lzstring($string)
    {
        return \LZCompressor\LZString::decompressFromEncodedURIComponent($string);
    }
}