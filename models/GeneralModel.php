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
class GeneralModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    

    public function getTimeZone_Drp($name, $value)
    {
        $res = '<select class="form-control" name="'.$name.'" id="'.$name.'"> '.
                    '<option value="0"  '.(str_replace("'","",$value)==  "0" ? "selected"  :"").'> 0 England, Ireland</option>'.
                    '<option value="-1" '.(str_replace("'","",$value)==  "-1"?"selected" :"").'>+1 Europe</option>'.
                    '<option value="-2" '.(str_replace("'","",$value)==  "-2"?"selected" :"").'>+2 Central Europe</option>'.
                    '<option value="-3" '.(str_replace("'","",$value)==  "-3"?"selected" :"").'>+3 Moscow, Saudi Arabia</option>'. 
                    '<option value="-4" '.(str_replace("'","",$value)==  "-4"?"selected" :"").'>+4 Oman</option>'.
                    '<option value="-5" '.(str_replace("'","",$value)==  "-5"?"selected" :"").'>+5 Pakistan</option>'.
                    '<option value="-6" '.(str_replace("'","",$value)==  "-6"?"selected" :"").'>+6 India</option>'.
                    '<option value="-7" '.(str_replace("'","",$value)==  "-7"?"selected" :"").'>+7 Indonesia</option>'.
                    '<option value="-8" '.(str_replace("'","",$value)==  "-8"?"selected" :"").'>+8 West Australia</option>'.
                    '<option value="-9" '.(str_replace("'","",$value)==  "-9"?"selected" :"").'> +9 Japan</option>'.
                    '<option value="-10" '.(str_replace("'","",$value)==  "-10"?"selected" :"").'>+10 East Australia</option>'.
                    '<option value="-11" '.(str_replace("'","",$value)==  "-11"?"selected" :"").'>+11 Solomon islands</option>'.
                    '<option value="-12" '.(str_replace("'","",$value)==  "-12"?"selected" :"").'>+12 Marshall Islands, Fiji</option>'.
                    '<option value="11" '.(str_replace("'","",$value)==  "11"?"selected" :"").'>-11 Samoa, Midway</option>'.
                    '<option value="10" '.(str_replace("'","",$value)==  "10"?"selected" :"").'>-10 Hawaii, Cook island</option>'.
                    '<option value="9" '.(str_replace("'","",$value)==  "9"?"selected" :"").'> -9 Alaska</option>'.
                    '<option value="8" '.(str_replace("'","",$value)==  "8"?"selected" :"").'>-8 US Pacific</option>'.
                    '<option value="7" '.(str_replace("'","",$value)==  "7"?"selected" :"").'>-7 US Mountain</option>'.
                    '<option value="6" '.(str_replace("'","",$value)=="6"?"selected" :"").'>-6 US Central</option>'.
                    '<option value="5" '.(str_replace("'","",$value)=="5"?"selected" :"").'>-5 US Eastern</option>'.
                    '<option value="4" '.(str_replace("'","",$value)=="4"?"selected" :"").'>-4 Venezuela, Chile</option>'.
                    '<option value="3" '.(str_replace("'","",$value)=="3"?"selected" :"").'>-3 Brazil</option>'.
                    '<option value="2" '.(str_replace("'","",$value)=="2"?"selected" :"").'>-2 Mid-Atlantic</option>'.
                    '<option value="1" '.(str_replace("'","",$value)=="1"?"selected" :"").'>-1 Azores, Cape Verda Is.</option>'.
                '</select>';
        return $res; 
    }
    
    
    
    public function getStates_Drp($name, $state)
    {
        $res = '<select class="form-control" name="'.$name.'" id="'.$name.'"> '.
                    '<option value="AL" '.($state==="AL" ? "selected" :"").'>Alabama</option>'.
                    '<option value="AK" '.($state==="AK" ? "selected" :"").'>Alaska</option>'.
                    '<option value="AZ" '.($state==="AZ" ? "selected" :"").'>Arizona</option>'.
                    '<option value="AR" '.($state==="AR" ? "selected" :"").'>Arkansas</option>'.
                    '<option value="CA" '.($state==="CA" ? "selected" :"").'>California</option>'.
                    '<option value="CO" '.($state==="CO" ? "selected" :"").'>Colorado</option>'.
                    '<option value="CT" '.($state==="CT" ? "selected" :"").'>Connecticut</option>'.
                    '<option value="DE" '.($state==="DE" ? "selected" :"").'>Delaware</option>'.
                    '<option value="DC" '.($state==="DC" ? "selected" :"").'>District of Columbia</option>'.
                    '<option value="FL" '.($state==="FL" ? "selected" :"").'>Florida</option>'.
                    '<option value="GA" '.($state==="GA" ? "selected" :"").'>Georgia</option>'.
                    '<option value="HI" '.($state==="HI" ? "selected" :"").'>Hawaii</option>'.
                    '<option value="ID" '.($state==="ID" ? "selected" :"").'>Idaho</option>'.
                    '<option value="IL" '.($state==="IL" ? "selected" :"").'>Illinois</option>'.
                    '<option value="IN" '.($state==="IN" ? "selected" :"").'>Indiana</option>'.
                    '<option value="IA" '.($state==="IA" ? "selected" :"").'>Iowa</option>'.
                    '<option value="KS" '.($state==="KS" ? "selected" :"").'>Kansas</option>'.
                    '<option value="KY" '.($state==="KY" ? "selected" :"").'>Kentucky</option>'.
                    '<option value="LA" '.($state==="LA" ? "selected" :"").'>Louisiana</option>'.
                    '<option value="ME" '.($state==="ME" ? "selected" :"").'>Maine</option>'.
                    '<option value="MD" '.($state==="MD" ? "selected" :"").'>Maryland</option>'.
                    '<option value="MA" '.($state==="MA" ? "selected" :"").'>Massachusetts</option>'.
                    '<option value="MI" '.($state==="MI" ? "selected" :"").'>Michigan</option>'.
                    '<option value="MN" '.($state==="MN" ? "selected" :"").'>Minnesota</option>'.
                    '<option value="MS" '.($state==="MS" ? "selected" :"").'>Mississippi</option>'.
                    '<option value="MO" '.($state==="MO" ? "selected" :"").'>Missouri</option>'.
                    '<option value="MT" '.($state==="MT" ? "selected" :"").'>Montana</option>'.
                    '<option value="NE" '.($state==="NE" ? "selected" :"").'>Nebraska</option>'.
                    '<option value="NV" '.($state==="NV" ? "selected" :"").'>Nevada</option>'.
                    '<option value="NH" '.($state==="NH" ? "selected" :"").'>New Hampshire</option>'.
                    '<option value="NJ" '.($state==="NJ" ? "selected" :"").'>New Jersey</option>'.
                    '<option value="NM" '.($state==="NM" ? "selected" :"").'>New Mexico</option>'.
                    '<option value="NY" '.($state==="NY" ? "selected" :"").'>New York</option>'.
                    '<option value="NC" '.($state==="NC" ? "selected" :"").'>North Carolina</option>'.
                    '<option value="ND" '.($state==="ND" ? "selected" :"").'>North Dakota</option>'.
                    '<option value="OH" '.($state==="OH" ? "selected" :"").'>Ohio</option>'.
                    '<option value="OK" '.($state==="OK" ? "selected" :"").'>Oklahoma</option>'.
                    '<option value="OR" '.($state==="OR" ? "selected" :"").'>Oregon</option>'.
                    '<option value="PA" '.($state==="PA" ? "selected" :"").'>Pennsylvania</option>'.
                    '<option value="PR" '.($state==="PR" ? "selected" :"").'>Puerto Rico</option>'.
                    '<option value="RI" '.($state==="RI" ? "selected" :"").'>Rhode Island</option>'.
                    '<option value="SC" '.($state==="SC" ? "selected" :"").'>South Carolina</option>'.
                    '<option value="SD" '.($state==="SD" ? "selected" :"").'>South Dakota</option>'.
                    '<option value="TN" '.($state==="TN" ? "selected" :"").'>Tennessee</option>'.
                    '<option value="TX" '.($state==="TX" ? "selected" :"").'>Texas</option>'.
                    '<option value="UT" '.($state==="UT" ? "selected" :"").'>Utah</option>'.
                    '<option value="VT" '.($state==="VT" ? "selected" :"").'>Vermont</option>'.
                    '<option value="VA" '.($state==="VA" ? "selected" :"").'>Virginia</option>'.
                    '<option value="WA" '.($state==="WA" ? "selected" :"").'>Washington</option>'.
                    '<option value="WV" '.($state==="WV" ? "selected" :"").'>West Virginia</option>'.
                    '<option value="WI" '.($state==="WI" ? "selected" :"").'>Wisconsin</option>'.
                    '<option value="WY" '.($state==="WY" ? "selected" :"").'>Wyoming</option>'.	
                '</select>';
        return $res; 
    }
    
    public function getMonths()
    {
        $option = '<option value="1">January</option>'.
                    '<option  value="2">February</option>'.
                    '<option  value="3">March</option>'.
                    '<option  value="4">April</option>'.
                    '<option  value="5">May</option>'.
                    '<option  value="6">June</option>'.
                    '<option  value="7">July</option>'.
                    '<option  value="8">August</option>'.
                    '<option  value="9">September</option>'.
                    '<option  value="10">October</option>'.
                    '<option  value="11">November</option>'.
                    '<option  value="12">December</option>';
        return $option;
        
    }
    
    public function getYear($start, $end)
    {
        $option = '';
        for($i=$start; $i<= $end; $i++)
        {
            $option .= '<option value="'.$i.'">'.$i.'</option>';
        }
        return $option;
    }
    
    
    //Function accepts Date in MM/DD/YYYY HH:MM Format and convert it to YYYY/MM/DD
    //MM/DD/YYYY HH:mm
    public function FixDateTimeFormat($date)
    {
        try 
        {
            $ndate = DateTime::createFromFormat('m/d/Y H:i', $date);
            if($ndate == false)
            {
                return $date; 
            }
            return $ndate->format('Y/m/d H:i');
        } catch (Exception $ex) {
            return $date;
        }
    }
    
    public function FixDateFormat($date)
    {
        try 
        {
            $ndate = DateTime::createFromFormat('m/d/Y', $date);
            if($ndate == false)
            {
                return $date; 
            }
            return $ndate->format('Y/m/d');
        } catch (Exception $ex) {
            return $date;
        }
    }

    public function makedirs($dirpath, $mode=0777) {
        return is_dir($dirpath) || mkdir($dirpath, $mode, true);
    }
    
    public function rrmdir($dir) 
    {
        if (is_dir($dir)) 
        {
          $objects = scandir($dir);
          foreach ($objects as $object) {
            if ($object != "." && $object != "..") {
              if (filetype($dir."/".$object) == "dir") 
                 $this->rrmdir($dir."/".$object); 
              else unlink   ($dir."/".$object);
            }
          }
          reset($objects);
          rmdir($dir);
        }
    }
    
}
