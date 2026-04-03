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
class DirectoryModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function insert($data)
    {
        $this->db->insert('fl_directories',$data);
        return $this->db->insert_id();
    }

    public function get_pilotDir($pilot='')
	{
		$q=$this->db->query('SELECT fl_directories.* FROM `fl_directories`,fl_directoryassignment 
where 
fl_directoryassignment.directoryid=fl_directories.id
and 
fl_directoryassignment.pilotid='.$pilot.'
ORDER BY `pilotid` ASC;')->result();
		
		return $q;
	}
    public function get()
    {
        $query = $this->db->get("fl_directories");
        return $query->result();
    }


    public function getByClause($clause)
    {
        $query = $this->db->get_where("fl_directories", $clause);
        return $query->result();
    }
	
	public function get_unassigned_directories($operatorID) {

	$cmdtext="SELECT `d`.* 
	FROM `fl_directories` `d`
	LEFT JOIN `fl_customer_directories` `c` 
	ON `d`.`id` = `c`.`directoryID`
	WHERE `c`.`directoryID` IS NULL 
	AND `d`.`operatorid` = ".$operatorID;
	return $this->db->query($cmdtext)->result();

	}
	
	public function get_custom_directories($operatorID) {

	$cmdtext="SELECT `d`.* 
	FROM `fl_directories` `d`
	INNER JOIN `fl_customer_directories` `c` 
	ON `d`.`id` = `c`.`directoryID`
	WHERE `d`.`operatorid` = ".$operatorID;
	return $this->db->query($cmdtext)->result();

	}

    public function getDirectory_Drp($clause, $name, $value, $action)
    {
        $dirs = '<select onchange="'.$action.'" name = "'.$name.'" id="'.$name.'" class="form-control" value="'.$value.'" >';
        $result = $this->GetByClause($clause);
        $dirs .= '<option value="" data-drname="">Select...</option>';
        foreach($result as $r)
        {
            
            //selected="selected"
            if($r->id == $value )
            {
                $dirs .= '<option data-drname ="'.$r->directoryname.'" value="'.$r->id.'" selected="selected">'.$r->directoryname.'</option>';
            }
            else 
            {
                $dirs .= '<option data-drname ="'.$r->directoryname.'"  value="'.$r->id.'">'.$r->directoryname.'</option>';
            }
        }
        $dirs .= '</select>';
        return $dirs; 
    }


    public function  update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("fl_directories",$data);
    }

    //This function performs cleanup after directory deletion 
    //Directory assignment, file assignments and files within the directory are deleted. 
    public function directoryDeleted($did, $opid)
    {
        //Delete Directory Assignments 
        $cmdtext = " Delete From fl_directoryassignment Where operatorid = ".$opid.
                    " and directoryid = ".$did; 
        $this->db->query($cmdtext);

        //Delete file assignments
        $cmdtext = "Delete from fl_fileassignment Where fileid in (select id from fl_files where directoryid = ".$did.") " ;
        $this->db->query($cmdtext);

        //Delete all files from db 
        $cmdtext = "Delete From fl_files where operatorid = ".$opid." and directoryid = ".$did; 
        $this->db->query($cmdtext);
    }
  
    public function delete($id)
    {
         return $this->db->delete("fl_directories", "id = ".$id);
    }
    /********
	Directory model invite functionality 
	***********/
			
		public function getOrCreateInvite($operatorID, $email)
		{
			$row = $this->db
				->where('operatorid',$operatorID)
				->where('email',$email)
				->where('is_revoked',0)
				->get('efb_invites')
				->row();

			if($row){
				return $row;
			}

			$token = bin2hex(random_bytes(32));

			$data = [
				'operatorid' => $operatorID,
				'email' => $email,
				'invite_token' => $token,
				'expires_at' => date('Y-m-d H:i:s', strtotime('+7 days'))
			];

			$this->db->insert('efb_invites',$data);
			$data['id'] = $this->db->insert_id();

			return (object)$data;
		}
		public function attachDirectoryToInvite($inviteID, $dirID)
		{
			$exists = $this->db
				->where('invite_id',$inviteID)
				->where('directory_id',$dirID)
				->get('efb_invite_directories')
				->row();

			if(!$exists){
				$this->db->insert('efb_invite_directories',[
					'invite_id'=>$inviteID,
					'directory_id'=>$dirID
				]);
			}
		}
		public function getInvitedUsersForDirectory($operatorID, $directoryID)
		{
			$this->db->select('
				i.id AS id,
				i.email AS pilotname,
				i.created_at AS dateassigned
			');

			// Important line
			$this->db->select('NULL AS datedownload', false);

			return $this->db
				->from('efb_invites i')
				->join('efb_invite_directories m','m.invite_id = i.id')
				->where('i.operatorid', $operatorID)
				->where('i.is_revoked', 0)
				->where('m.directory_id', $directoryID)
				->get()
				->result();
		}

		public function getDirectoriesByInviteToken($token)
		{
			return $this->db
				->select('d.id, d.directoryname')
				->from('efb_invites i')
				->join('efb_invite_directories m','m.invite_id=i.id')
				->join('fl_directories d','d.id=m.directory_id')
				->where('i.invite_token',$token)
				->where('i.is_revoked',0)
				->where('d.active',1)
				->get()
				->result();
		}
		public function getFilesByDirectory($dirID)
		{
			return $this->db
				->where('directoryid',$dirID)
				->order_by('filename','ASC')
				->get('fl_files')
				->result();
		}


		public function validateInviteToken($token)
		{
			return $this->db
				->where('invite_token',$token)
				->where('is_revoked',0)
				->where('expires_at >=',date('Y-m-d H:i:s'))
				->get('efb_invites')
				->row();
		}

		public function getInvitedUsersByOperator($operatorID)
		{
			return $this->db
				->select('
					i.id           AS invite_id,
					i.email        AS invited_email,
					i.expires_at,
					i.is_revoked,
					d.id           AS directoryid,
					d.directoryname
				')
				->from('efb_invites i')
				->join('efb_invite_directories m','m.invite_id = i.id')
				->join('fl_directories d','d.id = m.directory_id')
				->where('i.operatorid', $operatorID)
				->where('i.is_revoked', 0)
				->order_by('i.email','ASC')
				->get()
				->result();
		}

		public function deleteInviteDirectoryAccess($inviteID, $directoryID)
		{
			// Remove folder mapping
			$this->db
				->where('invite_id', $inviteID)
				->where('directory_id', $directoryID)
				->delete('efb_invite_directories');

			// Check if invite still has folders
			$remaining = $this->db
				->where('invite_id', $inviteID)
				->get('efb_invite_directories')
				->num_rows();

			// If no folders left → revoke invite
			if($remaining == 0)
			{
				$this->db
					->where('id', $inviteID)
					->update('efb_invites', ['is_revoked' => 1]);
			}

			return true;
		}
			
}
