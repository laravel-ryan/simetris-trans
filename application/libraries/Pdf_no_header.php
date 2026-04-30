<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';

class Pdf_no_header extends TCPDF {

        function __construct() {
                parent::__construct();
                $this->setHeaderFont(Array('helvetica', 'I', 8));
                $this->SetHeaderMargin(2);
                $this->SetMargins(3, 20, 3);

                // set default monospaced font
                $this->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        }

        //Page header
        public function Header() {
                
        }

        public function Footer() {

                $this->MultiCell(205, 0, "printed by simrs | tanggal cetak: " . date("d-m-Y"), 0, 'L', false, 1, '', '', true, 0, false, true, 0, 'T', false);

                $this->setFooterFont(Array('helvetica', 'I', 8));

                $this->SetFooterMargin(PDF_MARGIN_FOOTER);
        }

}

/* End of file Pdf_no_header.php */
/* Location: ./application/libraries/Pdf_no_header.php */