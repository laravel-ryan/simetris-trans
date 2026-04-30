<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH."third_party/Xlsxwriter.class.php"; 

class Xlsx extends Xlsxwriter{ 
    public function __construct() { 
        parent::__construct(); 
    } 
}