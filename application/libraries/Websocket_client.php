<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once APPPATH."third_party/Websocket/Client.php"; 

class Websocket_client extends WebSocket\Client{ 
    public function __construct($uri = '', $options = array()) { 
        parent::__construct($uri, $options); 
    } 
}