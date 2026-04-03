<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

defined('BASEPATH') OR exit('No direct script access allowed');

function pdf_create($html, $filename = 'example', $stream = true) 
{
    require_once('dompdf/dompdf_config.inc.php');

    $dompdf = new DOMPDF();
    $dompdf->load_html($html);

    $dompdf->render();

    if ($stream) {
        $dompdf->stream("$filename.pdf");
    } else {
        return $dompdf->output();
    }
}