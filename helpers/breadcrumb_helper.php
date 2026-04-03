<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

defined('BASEPATH') OR exit('No direct script access allowed');

// Helper: application/helpers/breadcrumb_helper.php
function render_breadcrumbs($breadcrumbs) {
    /* $output = '';// '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
    foreach ($breadcrumbs as $breadcrumb) {
        if (!empty($breadcrumb['url'])) {
            // Render as a clickable link
            $output .= '<li class="breadcrumb-item"><a href="' . $breadcrumb['url'] . '">' . $breadcrumb['label'] . '</a></li>';
        } else {
            // Render as plain text
          //  $output .= '<li class="breadcrumb-item active" aria-current="page">' . $breadcrumb['label'] . '</li>';
            $output .= '' . $breadcrumb['label'] . '';
        }
    }
    $output .=  '';//'</ol></nav>'; */
	
	$output = '';
    $totalBreadcrumbs = count($breadcrumbs); // Get the total number of breadcrumbs
    $counter = 0;

    foreach ($breadcrumbs as $breadcrumb) {
        $counter++; // Increment counter for each breadcrumb

        if (!empty($breadcrumb['url'])) {
            // Render as a clickable link
            $output .= '<a href="' . $breadcrumb['url'] . '">' . $breadcrumb['label'] . '</a>';
        } else {
            // Render as plain text
            $output .= $breadcrumb['label'];
        }

        // Add ">" separator if not the last breadcrumb
        if ($counter < $totalBreadcrumbs) {
            $output .= ' > ';
        }
    }


    return $output;
}
