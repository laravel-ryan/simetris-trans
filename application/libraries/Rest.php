<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH."third_party/Requests.php"; 

//Taufik was here
//mengubah nama file dari rest.php menjadi Rest.php karena case sensitive
class Rest extends Requests{ 
    public function __construct() { 
        
    } 
}