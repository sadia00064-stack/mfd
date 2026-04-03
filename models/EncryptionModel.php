<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Cars
 *
 * @author CLASSIC
 */
class EncryptionModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    
    public function encDec($string, $seed)
    {
//        srand(-$seed);
        $this->Rnd(-$seed);
        $sLen = strlen($string);
        $conv = "";
        for($i=0; $i<$sLen; $i++)
        {
            $num3 = 0;
            $cCode =  ord(substr($string, $i, 1));
            do 
            {
                $num3 = (int) (($this->Rnd(1) * 127)); //intval(rand(1,127));
            }while($num3<30 || $num3>100);
            $cCode ^= $num3;
            $conv = $conv.chr($cCode);
        }
        return $conv; 
    }
    var $rseed = 0x50000; 
    public function Rnd($Number)
    {
         $rndSeed= $this->rseed; 
        if ($Number != 0.0)
        {
            if ($Number < 0.0)
            {
                $bt = unpack("C*", pack("L", $Number));
//                $bt = $this->GetBytes($Number);
                $num1 = $this->intval_32bits($bt) & 0xffffffff;
                $rndSeed = (int) (($num1 + ($num1 >> 0x18)) & ( 0xffffff));
            }
            $rndSeed = (int) ((($rndSeed * 0x43fd43fd) + 0xc39ec3) & 0xffffff);
        }
        $this->rseed = $rndSeed;
        return (((float) $rndSeed) / (float)1.677722E+07);
    }

    function to_int32($value1) {
        $value = &$value1[0];
         return ((($value[0] | ($value[1] << 8)) | ($value[2] << 0x10)) | ($value[3] << 0x18));
    }
    
    function intval_32bits($value)
    {
        $value = ($value & 0xFFFFFFFF);
        if ($value & 0x80000000) $value = -((~$value & 0xFFFFFFFF) + 1);
        return $value;
    }

    
    
}
