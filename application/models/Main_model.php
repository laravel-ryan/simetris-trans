<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Main_model extends MY_Model {
    function __construct() {
        parent::__construct();
        $this->db = $this->load->database('postgre', true);
    }

    function login( $username, $password ){
        echo $username . ' - ' . $password;
        die;
    }
    
    function login2($username, $password) {
        $qry = $this->ora_call_procedure("LOGIN", array(":pusername" => $username, ":ppassword" => $password, ":retval" => ""));
        return $qry;
    
    }
    
}

/*
 * file : main_model.php
 * location: /app/models/
 * 
 */