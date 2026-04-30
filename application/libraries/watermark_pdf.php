<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';

class watermark_pdf extends TCPDF {

    function __construct() {
        parent::__construct();
        $this->setHeaderFont(Array('helvetica', 'I', 8));
        $this->SetHeaderMargin(2);
        $this->SetMargins(3, 15, 3);

        // set default monospaced font
        $this->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
    }

    //Page header
    public function Header() {
        $dataInfoRs = dataInfoRs();

        $namaRs = '';
        $kota = '';
        $alamat = '';
        $kontak = '';

        if ($dataInfoRs) {
            /*
             * POSSIBLE VALUE FROM MODEL:
             * MRS_NAMA,
             * MRS_ALAMAT,
             * MRS_TELP1,
             * MRS_FAX1,
             * MRS_KOTA
             */
            $namaRs = $dataInfoRs->MRS_NAMA;
            $alamat = $dataInfoRs->MRS_ALAMAT;
            if ($dataInfoRs->MRS_KOTA) {
                $alamat .= ' ' . $dataInfoRs->MRS_KOTA;
            }
            if ($dataInfoRs->MRS_TELP1) {
                $kontak .= 'Telp. ' . $dataInfoRs->MRS_TELP1;
            }

            if ($dataInfoRs->MRS_FAX1) {
                $kontak .= ', Fax. ' . $dataInfoRs->MRS_FAX1;
            }

            $kota = $dataInfoRs->MRS_KOTA;
        }

        // set default header data
        $this->MultiCell(120, 0, $namaRs . " \n" . $alamat . " \n" . $kontak, 0, '', 0, 1, '', '', true, 0, false, true, 0, 'B', false);
        //function MultiCell($w, $h, $txt, $border=0, $align='J', $fill=false, $ln=1, $x='', $y='', $reseth=true, $stretch=0, $ishtml=false, $autopadding=true, $maxh=0, $valign='T', $fitcell=false)
        $this->MultiCell(0, 0, '', 0, 'L', true, 0, '', '', true, 0, false, false, 1, 'T', false);

        // get the current page break margin
        $bMargin = $this->getBreakMargin();
        // get current auto-page-break mode
        $auto_page_break = $this->AutoPageBreak;
        // disable auto-page-break
        $this->SetAutoPageBreak(false, 0);
        // set bacground image
        $img_file = base_url('assets/img/watermark_simrs.png');
//              $this->setAlpha(0.4);
//              $this->Image($img_file, 50, 60, 110, 97, '', '', '', false, 300, '', false, false, 0);
//              $this->setAlpha(1);
        // restore auto-page-break status
        $this->SetAutoPageBreak($auto_page_break, $bMargin);
        // set the starting point for the page content
        $this->setPageMark();

        $this->setFooterFont(Array('helvetica', 'I', 8));

        $this->SetFooterMargin(PDF_MARGIN_FOOTER);
    }

}

/* End of file watermarkPDF.php */
/* Location: ./application/libraries/watermarkPDF.php */