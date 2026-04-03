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
class LegTypeModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }

    public function insert($data)
    {
        $this->db->insert('legtype',$data);
    }

    public function delete($id)
    {
         return $this->db->delete("legtype", "id = ".$id);
    }

    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("legtype",$data);
    }
    public function getByClause($clause)
    {
        $query = $this->db->get_where("legtype", $clause);
        return $query->result();
    }

    public function getAllOperatorLegTypes2($opid)
    {
        $cmdtext = "select legtype.*, (case legtype.operatorid when 0 then 'Admin' else 'Operator' end) "
                . " as source, (case legtype.needpilotdutytimetracking when 0 then 'No' when 1 then 'Yes' end) "
                . " as pilotdutytracking, oc.isactive as opactive from legtype left outer join "
                . " (select * from operatorlegtype where operatorid=".$opid.") oc on legtype.id = oc.legtypeid "
                . " where legtype.isactive=1 and (legtype.operatorid =0 or legtype.operatorid=".$opid.")";
        $query = $this->db->query($cmdtext);
        return $query->result();
    }
    public function getOperatorLegTypes($opid)
    {
        $cmdtext = "select legtype.legtype, legtype.id from legtype ,operatorlegtype where legtype.id = "
                . " operatorlegtype.legtypeid and operatorlegtype.isactive=1 and operatorlegtype.operatorid = "
                .$opid." union all select legtype,id from legtype where operatorid=".$opid." and isactive=1";
        $query = $this->db->query($cmdtext);
        return $query->result();
    }
	
    public function getOperatorLType_Val($custid, $name, $value, $action)
    {
        $ltypes = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control" value="'.$value.'" >';
        $result = $this->getOperatorLegTypes($custid);
        $ltypes .= '<option value="-1">Select...</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->id === $value )
            {
                $ltypes  =$r->legtype ;// '<option value="'.$r->id.'" selected="selected">'.$r->legtype.'</option>';
            }
        }
        //$ltypes .= '</select>';
        return $ltypes;
    }
	public function getOperatorLegs($operatorId)
{
    // Query database for leg types available to this operator
    $query = $this->db->query("
        SELECT id, legtype 
        FROM leg_types 
        WHERE operator_id = ? 
        OR operator_id IS NULL 
        ORDER BY legtype
    ", [$operatorId]);
    
    return $query->result();
}

    public function getOperatorLType_Drp($custid, $name, $value, $action)
    {
        $ltypes = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control" value="'.$value.'" >';
        $result = $this->getOperatorLegTypes($custid);
        $ltypes .= '<option value="-1">Select...</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->id === $value )
            {
                $ltypes .= '<option value="'.$r->id.'" selected="selected">'.$r->legtype.'</option>';
            }
            else
            {
                $ltypes .= '<option value="'.$r->id.'">'.$r->legtype.'</option>';
            }
        }
        $ltypes .= '</select>';
        return $ltypes;
    }



    public function getOperatorLType_DrpName($custid, $name, $value, $action)
    {
        $ltypes = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control" value="'.$value.'" >';
        $result = $this->getOperatorLegTypes($custid);
        $ltypes .= '<option value="">All</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->legtype === $value )
            {
                $ltypes .= '<option value="'.$r->legtype.'" selected="selected">'.$r->legtype.'</option>';
            }
            else
            {
                $ltypes .= '<option value="'.$r->legtype.'">'.$r->legtype.'</option>';
            }
        }
        $ltypes .= '</select>';
        return $ltypes;
    }


    public function getOperatorLType_List($custid, $value,$text='Select')
    {
        $result = $this->getOperatorLegTypes($custid);
        $ltypes = '<option value="-1">'.$text.'</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->id === $value )
            {
                $ltypes .= '<option value="'.$r->id.'" selected="selected">'.$r->legtype.'</option>';
            }
            else
            {
                $ltypes .= '<option value="'.$r->id.'">'.$r->legtype.'</option>';
            }
        }
        return $ltypes;
    }

    public function getOperatorLType_List2($custid, $value)
    {
        $result = $this->getOperatorLegTypes($custid);
        $ltypes = '<option value="-1"> All</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->id === $value )
            {
                $ltypes .= '<option value="'.$r->id.'" selected="selected">'.$r->legtype.'</option>';
            }
            else
            {
                $ltypes .= '<option value="'.$r->id.'">'.$r->legtype.'</option>';
            }
        }
        return $ltypes;
    }


    public function updateOperator($status, $id, $custid)
    {
        $cmdtext = "Update  operatorlegtype set isactive = ".$status." Where legtypeid = ".$id.
                " and operatorid = ".$custid;
        $this->db->query($cmdtext);
    }

    public function getMaintenanceTOption_Drp($name,$val='')
    {

        $res = '<select class="form-control" id="'.$name.'" name = "'.$name.'" >'.
                '<option value="Do not track" ' . ($val == 'Do not track' ? 'selected' : '') .'>Do not track maintenance on this aircraft</option>'.
                '<option value="HOBBS meter" '. ($val == 'HOBBS meter' ? 'selected' : '') .'>Track maintenance by meter</option>'.
               
                '</select>';
				// '<option value="Off/On time"  '. ($val == 'Off/On time' ? 'selected' : '') .'>Using Off/On times</option>'.
        return $res;
    }
	
        public function get_legs_by_flightlogno($flightlogno) {
    $this->db->select('pl.*, wb.*,lt.legtype as leg_type_name');
    $this->db->from('pilot_legs pl');
    $this->db->join('weight_balance wb', 'pl.id = wb.leg_id', 'left');
	$this->db->join('legtype lt', 'pl.legtype = lt.id', 'left');
    $this->db->where('pl.flightlogno', $flightlogno);
    $this->db->order_by('pl.id', 'ASC');
    
    return $this->db->get()->result_array();

    }
	    public function get_legs_by_legid($id) {
   
	$this->db->select('pl.*, wb.*,lt.legtype as leg_type_name');
$this->db->from('pilot_legs pl');
$this->db->join('weight_balance wb', 'pl.id = wb.leg_id', 'left');
$this->db->join('legtype lt', 'pl.legtype = lt.id', 'left');
//$this->db->where('pl.flightlogno IS NOT NULL');
//$this->db->where("pl.flightlogno != ''");
$this->db->where('pl.id', $id);  // Fixed: Changed "pilot_legs" to "id" and parameter binding
$this->db->order_by('pl.id');

return $this->db->get()->result_array();
}
}
