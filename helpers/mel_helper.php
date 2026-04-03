<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('mel_due_date')) {
    function mel_due_date($category, $start_date, $catA_days=null) {
        $start = new DateTime($start_date);
        switch ($category) {
            case 'A': $days = (int)$catA_days; break;
            case 'B': $days = 3; break;
            case 'C': $days = 10; break;
            case 'D': $days = 120; break;
            default: $days = 0;
        }
        $start->modify("+{$days} days");
        return $start->format('Y-m-d');
    }
}