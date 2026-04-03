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
class CrewPosition extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }

    public function GetOperatorCrewPositions($opid)
    {
        $cmdtext = "select distinct crewposition.*, (case crewposition.operatorid when 0 then 'admin' else 'operator' end) as "
                . " source, oc.isactive as opactive  from crewposition left outer join "
                . " (select * from operatorcrewposition where operatorid=".$opid.") oc"
                . " on crewposition.id = oc.crewpositionid where crewposition.isactive=1 "
                . "  and (crewposition.operatorid =0 or crewposition.operatorid=".$opid.") ";
        $query = $this->db->query($cmdtext);
        return $query->result();
    }


    public function getCrewPosition_Val($custid, $name, $value, $action)
    {
        $cpos = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control drCrewPosition" value="'.$value.'" >';


        $cmdtext = "select crewposition.type, crewposition.id from crewposition inner join operatorcrewposition "
                . " on crewposition.id = operatorcrewposition.crewpositionid and operatorcrewposition.isactive=1 "
                . " and operatorcrewposition.operatorid =".$custid." union all select type,id from crewposition "
                . "where operatorid=".$custid." and isactive=1";
        $result = $this->db->query($cmdtext)->result();
        $cpos .= '<option  value="-1">Select...</option>';
        foreach($result as $r)
        {
            if($r->id === $value )
            {
                $cpos =  $r->type ;// '<option  value="'.$r->id.'" selected="selected">'.$r->type.'</option>';
            }
            
        }
       
        return $cpos;
    }
	
    public function getCrewPosition_WithValue($custid, $name, $value, $action)
    {
        $cpos = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control drCrewPosition" value="'.$value.'" >';


        $cmdtext = "select crewposition.type, crewposition.id from crewposition inner join operatorcrewposition "
                . " on crewposition.id = operatorcrewposition.crewpositionid and operatorcrewposition.isactive=1 "
                . " and operatorcrewposition.operatorid =".$custid." union all select type,id from crewposition "
                . "where operatorid=".$custid." and isactive=1";
        $result = $this->db->query($cmdtext)->result();
        $cpos .= '<option  value="-1">Select...</option>';
        foreach($result as $r)
        {
            if($r->id === $value )
            {
                $cpos .= '<option  value="'.$r->id.'" selected="selected">'.$r->type.'</option>';
            }
            else
            {
                $cpos .= '<option value="'.$r->id.'">'.$r->type.'</option>';
            }
        }
        $cpos .= '</select>';
        return $cpos;
    }

    public function getByClause($clause)
    {
        $query = $this->db->get_where('crewposition', $clause);
        return $query->result();
    }

    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("crewposition",$data);
    }


    public function getCrewPositionForAPI($custid){
        $cmdtext = "select crewposition.type, crewposition.id from crewposition inner join operatorcrewposition "
        . " on crewposition.id = operatorcrewposition.crewpositionid and operatorcrewposition.isactive=1 "
        . " and operatorcrewposition.operatorid =".$custid." union all select type,id from crewposition "
        . "where operatorid=".$custid." and isactive=1";
        $result = $this->db->query($cmdtext)->result();
        return $result;
    }

    public function updateOperator($status, $id, $custid)
    {
        $cmdtext = "Update  operatorcrewposition set isactive = ".$status." Where crewpositionid = ".$id.
                " and operatorid = ".$custid;
        $this->db->query($cmdtext);
    }
    public function insert($data)
    {
        return $this->db->insert("crewposition",$data);
    }

    public function delete($id)
    {
    }
}
