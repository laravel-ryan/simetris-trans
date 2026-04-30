<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
use setasign\Fpdi;

require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';
require_once dirname(__FILE__) . '/tcpdf/tcpdi.php';
// require_once dirname(__FILE__) . '/fpdi2/autoload.php';
// class Import_pdf extends Fpdi\Tcpdf\Fpdi
class Import_pdf extends TCPDI
{

    function __construct()
    {
        parent::__construct();
    }

    //Page header
    public function Header() {
            
    }
}
 
/* End of file Import_pdf.php */
/* Location: ./application/libraries/Import_pdf.php */