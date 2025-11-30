<?php
defined('BASEPATH') or exit('No direct script access allowed');
class ControllerPOS extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("If-Modified-Since: Mon, 22 Jan 2008 00:00:00 GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Cache-Control: private");
        header("Pragma: no-cache");
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Max-Age: 1000');
        header('Access-Control-Allow-Headers: Content-Type');
        $this->load->model('MApp');
        $this->load->model('ModelHr');
        $this->load->model('ModelCompany');
        $this->load->library('Utility');
        $this->load->library('Datatables');
        date_default_timezone_set('Asia/Jakarta');
    }

    function print_invoiceSummary($type, $id)
    {
        error_reporting(0);
        ini_set('display_errors', 0);
        $this->load->library('Ltcpdf');
        $db_oriskin = $this->load->database('oriskin', true);

        $dataHeaderDetail = $db_oriskin->query("Exec spPrintOfficalReciept ?, ?", [$type, $id])->result_array();

        $dataPayment = $db_oriskin->query("Exec spPrintOfficalRecieptPayment ?, ?", [$type, $id])->result_array();

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->AddPage();

        $bgImage = FCPATH . 'assets/img/ttepng.png';
        $pdf->Image($bgImage, 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);

        $pdf->SetFont('helvetica', '', 6);

        $pdf->SetXY(57, 22.5);
        $pdf->MultiCell(80, 5, $dataHeaderDetail[0]['ADDRESS'], 0, 'L');


        $pdf->SetFont('helvetica', '', 6);
        $pdf->SetXY(159.5, 15);
        $pdf->Cell(0, 10, $dataHeaderDetail[0]['INVOICENO'], 0, 1);

        $pdf->SetXY(159.5, 9);
        $pdf->Cell(0, 10, $dataHeaderDetail[0]['INVOICEDATE'], 0, 1);

        $pdf->SetXY(159.5, 20);
        $pdf->Cell(0, 10, $dataHeaderDetail[0]['LOCATIONNAME'], 0, 1);


        $pdf->SetFont('helvetica', '', 6);
        $yPos1 = 62.5;
        $yPos2 = 196;

        foreach ($dataHeaderDetail as $dataHeader) {
            $pdf->SetXY(12, $yPos1);
            $pdf->Cell(0, 8, $dataHeader['MEMBERSHIPNAME'], 0, 1);

            $pdf->SetXY(14, $yPos2);
            $pdf->Cell(0, 8, $dataHeader['MEMBERSHIPNAME'], 0, 1);

            $pdf->SetXY(100, $yPos1);
            $pdf->Cell(0, 8, $dataHeader['QTY'], 0, 1);

            $pdf->SetXY(102, $yPos2);
            $pdf->Cell(0, 8, $dataHeader['QTY'], 0, 1);

            $pdf->SetXY(170, $yPos1);
            $pdf->Cell(0, 8, 'Rp ' . number_format($dataHeader['AMOUNT'], 0, ',', '.'), 0, 0);

            $pdf->SetXY(172, $yPos2);
            $pdf->Cell(0, 8, 'Rp ' . number_format($dataHeader['AMOUNT'], 0, ',', '.'), 0, 0);

            // Pindahkan posisi ke bawah agar tidak menumpuk
            $yPos1 += 3;
            $yPos2 += 3;
        }

        $pdf->SetXY(50, 31.5);
        $pdf->Cell(0, 8, $dataHeaderDetail[0]['LCNAME'], 0, 1);

        $pdf->SetXY(52, 164);
        $pdf->Cell(0, 8, $dataHeaderDetail[0]['LCNAME'], 0, 1);

        $pdf->SetXY(50, 38.5);
        $pdf->Cell(0, 8, $dataHeaderDetail[0]['ADDRESSNAME'] == NULL ? '-' : $dataHeaderDetail[0]['ADDRESSNAME'], 0, 1);

        $pdf->SetXY(52, 171);
        $pdf->Cell(0, 8, $dataHeaderDetail[0]['ADDRESSNAME'] == NULL ? '-' : $dataHeaderDetail[0]['ADDRESSNAME'], 0, 1);

        $pdf->SetXY(50, 45);
        $pdf->Cell(0, 8, $dataHeaderDetail[0]['CELLPHONE'], 0, 1);

        $pdf->SetXY(52, 178);
        $pdf->Cell(0, 8, $dataHeaderDetail[0]['CELLPHONE'], 0, 1);

        $pdf->SetXY(142, 49);
        $pdf->Cell(0, 8, $dataHeaderDetail[0]['SALESNAME'], 0, 1);

        $pdf->SetXY(144, 181.5);
        $pdf->Cell(0, 8, $dataHeaderDetail[0]['SALESNAME'], 0, 1);

        $pdf->SetXY(73, 149.5);
        $pdf->Cell(0, 8, $dataHeaderDetail[0]['FRONTDESKNAME'], 0, 1);

        $pdf->SetXY(75, 283);
        $pdf->Cell(0, 8, $dataHeaderDetail[0]['FRONTDESKNAME'], 0, 1);

        $pdf->SetFont('helvetica', '', 6);
        $y = 108;
        $total_bayar = 0;

        foreach ($dataPayment as $item) {
            $total = $item['AMOUNT'];
            $total_bayar += $total;

            $pdf->SetXY(13, $y);
            $pdf->Cell(157, 10, $item['PAYMENTTYPE'], 0, 0);

            $pdf->Cell(30, 10, 'Rp ' . number_format($item['AMOUNT'], 0, ',', '.'), 0, 0);
            $y += 3;
        }

        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetXY(122, 124);
        $pdf->Cell(67, 0, 'Rp ' . number_format($total_bayar, 0, ',', '.'), 0, 1, 'R');


        $pdf->SetFont('helvetica', '', 6);
        $y = 242;
        $total_bayar = 0;

        foreach ($dataPayment as $item) {
            $total = $item['AMOUNT'];
            $total_bayar += $total;

            $pdf->SetXY(15, $y);
            $pdf->Cell(157, 10, $item['PAYMENTTYPE'], 0, 0);

            $pdf->Cell(30, 10, 'Rp ' . number_format($item['AMOUNT'], 0, ',', '.'), 0, 0);
            $y += 3;
        }

        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetXY(122, 257);
        $pdf->Cell(67, 0, 'Rp ' . number_format($total_bayar, 0, ',', '.'), 0, 1, 'R');

        $pdf->Output('receipt_.pdf', 'I');
    }

}


