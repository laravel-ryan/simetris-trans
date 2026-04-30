<?php

class application_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    public function getAll() {
        $data = $this->ora_call_procedure_cursor('VIEW_APPLICATION', array(
            ':ptipe' => 'all',
            ':pparam' => '',
            ':pcursor' => ''
                ));
        return $data;
    }

}

?>