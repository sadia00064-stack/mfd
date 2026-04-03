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
class CurrencyModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }

    public function getCurrencyType_Drp($name)
    {
        $type = '<select class="form-control" id="'.$name.'" name="'.$name.'">'.
                '<option value="90 DAYS TO/LNG">90 DAYS TO/LNG</option>'.
                '<option value="NIGHT TO/LNG">NIGHT TO/LNG</option>'.
                '<option value="NVG OPS">NVG OPS</option>'.
                '<option value="Custom">Add Custom Type</option>'.
                '</select>';
        return $type;
    }


    public function getCurrencyType2_Drp($name)
    {
        $type = '<select class="form-control" id="'.$name.'" name="'.$name.'">'.
                '<option value="90 DAYS TO/LNG">90 DAYS TO/LNG</option>'.
                //'<option value="NVG OPS">NVG OPS</option>'.
                '<option value="Custom">Add Custom Type</option>'.
                '</select>';
        return $type;
    }
    public function getCurrencyTypeEdit_Drp($name)
    {
        $type = '<select class="form-control" id="'.$name.'" name="'.$name.'">'.
                '<option value=""></option>'.
                '<option value="NIGHT TO/LNG">NIGHT TO/LNG</option>'.
                '<option value="INSTRUMENT/ 297 CHK">INSTRUMENT/ 297 CHK</option>'.
                '<option value="90 DAYS TO/LNG">90 DAYS TO/LNG</option>'.
                '<option value="NVG OPS">NVG OPS</option>'.
              //  '<option value="HNVGO">HNVGO</option>'.
               // '<option value="NVGOE 61.57(f)(1)">NVGOE 61.57(f)(1)</option>'.
                //'<option value="NVGOE 61.57(f)(2)">NVGOE 61.57(f)(2)</option>'.
               // '<option value="NVGOE Proficiency Check">NVGOE Proficiency Check</option>'.
               '<option value="Custom">Add Custom Type</option>'.
                '</select>';
        return $type;
    }

    public function getPilotCustomCurrency($id)
    {
        $cmdtext = "Select Distinct type as type From pilotreminders where pilotid = ".$id." and itemtype ="
                . " 'Pilot Currency' and type not in "
                . " ('NIGHT TO/LNG','INSTRUMENT/ 297 CHK','90 DAYS TO/LNG','NVG OPS','HNVGO','NVGOE 61.57(f)(2)', "
                . "'NVGOE Proficiency Check')";
        $query = $this->db->query($cmdtext);
        $result = $query->result();
        $currency = '<option value="-1">Select</option>';
        foreach($result as $r)
        {

            $currency .= '<option value="'.$r->type.'">'.$r->type.'</option>';

        }
        $currency .= '</select>';
        return $currency;
    }

    public function getPilotCurrency($id,$block='')
    {
        $cmdtext = "Select Distinct type as type From pilotreminders where pilotid = ".$id." and itemtype ="
                . " 'Pilot Currency' ";
        $query = $this->db->query($cmdtext);
        $result = $query->result();
        $currency = '<option value="-1">Select</option>';
        foreach($result as $r)
        {
			if(!empty($block))
            if(strpos($r->type, $block) !== false)
			{ //echo "none";
				}

		else
            $currency .= '<option value="'.$r->type.'">'.$r->type.'</option>';

        }
        $currency .= '</select>';
        return $currency;
    }



    public function getPilotCustomFrequency($id)
    {
        $cmdtext = "Select Distinct (Case when frequencytype <> 'Due Date'  "
                . "Then concat(frequency, ' (',  replace(`frequencytype`, 'Date', 'Months'),')') "
                . " Else frequencytype End) as Frequency From pilotreminders where pilotid = ".$id
                . " and  itemtype = 'Pilot Currency' and type not in  "
                . "('NIGHT TO/LNG','INSTRUMENT/ 297 CHK','90 DAYS TO/LNG','NVG OPS','HNVGO', "
                . "'NVGOE 61.57(f)(2)','NVGOE Proficiency Check')";
        $query = $this->db->query($cmdtext);
        $result = $query->result();
        $frequency = '<option value="-1">Select</option>';
        foreach($result as $r)
        {

            $frequency .= '<option value="'.$r->Frequency.'">'.$r->Frequency.'</option>';

        }
        $frequency .= '</select>';
        return $frequency;
    }

    public function getCustomCurrencyByCurrency($pilot, $type, $frequency)
    {
        $cmdtext = "Select * From pilotreminders Where pilotid = ".$pilot." And type = '".$type."' And  "
                . "  itemtype = 'Pilot Currency' And (Case when frequencytype <> "
                . " 'Due Date'  Then concat(frequency, ' (',  replace(`frequencytype`, 'Date', 'Months'),')') "
                . " Else frequencytype End) = '".$frequency."'";
         $query = $this->db->query($cmdtext);
         return $query->result();
    }

    public function getCustomCurrencyByFrequency($pilot, $type, $frequency)
    {
        $cmdtext = "Select * From pilotreminders Where pilotid = ".$pilot." And type = '".$type."' And  "
                . "  itemtype = 'Pilot Currency' And frequency = '".$frequency."'";
         $query = $this->db->query($cmdtext);
         return $query->result();
    }

    public function deleteFlightLimit($id)
    {
        $cmdtext = "Delete from pilotflighttimelimits Where id = ".$id;
        $this->db->query($cmdtext);
    }

    public function  UpdatePilotFlightLimit($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("pilotflighttimelimits",$data);
    }


    public function getPilotCurrencyId($type='90 DAYS TO/LNG',$pid)
    {

        //What's this? Session in Model?
		$sobj = $this->session->userdata('AccountObject');
		$data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
		$custId=$sobj['custid'];

        $cmdtext = "Select id From pilotreminders where pilotid = ".$pid." and itemtype ="
                . " 'Pilot Currency'  and custid=".$custId. "  and  type='".$type."' ORDER BY `pilotreminders`.`id` DESC limit 1";

        $query = $this->db->query($cmdtext);
        $result = $query->result();

		if($result)
		return	$result[0]->id;

		return 0;

    }
	   public function getCustomCurrencyForFlight($pilot, $type, $frequency)
    {
        $cmdtext = "Select * From pilotreminders Where pilotid = ".$pilot." And type = '".$type."' And  "
                . "  itemtype = 'Pilot Currency' ";

         $query = $this->db->query($cmdtext);
         return $query->result();
    }

    public function getPilotCurrencyForAPI($id)
    {
        $cmdtext = "Select Distinct type as type From pilotreminders where pilotid = ".$id." and itemtype ="
                . " 'Pilot Currency' ";
        //NVG OPS
        $query = $this->db->query($cmdtext);
        return $query->result();
    }



    public function getPilotCurrencyIdForAPI($type='90 DAYS TO/LNG',$pid, $custid)
    {

        $cmdtext = "Select id From pilotreminders where pilotid = ".$pid." and itemtype ="
                . " 'Pilot Currency'  and custid=".$custid. "  and  type='".$type."' ORDER BY `pilotreminders`.`id` DESC limit 1";

        $query = $this->db->query($cmdtext);
        $result = $query->result();

		if($result)
		    return	$result[0]->id;

		return 0;

    }

}
