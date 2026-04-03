<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class EFB extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('PilotModel');
        $this->load->model('DirectoryModel');
        $this->load->model('GeneralModel');
        $this->load->model('FileModel');
        $this->load->model('DirectoryAssignment');
		  $this->load->model('MessageModel');
		  $this->load->model('EmailModel');
		  $this->load->model('Activity_log_model');

        //EncryptionModel
    }
    
    public function Index()
    {
        redirect('EFB/Directory');
    }
    
		    public function Flow()
    {
      
		$data['title'] = 'myFLIGHTDATA Flow';
		$this->CheckAccess();
		$this->load->view('MyAccount/header', $data);
		$this->load->view('EFB/flow', '');
		$this->load->view('MyAccount/footer', $data);
    }

	public function GetMessage($id)
	{
			$response['result']=$this->MessageModel->update(array("ifread"=>1),$id);
			$data['messages']=$this->MessageModel->getByClause(array("id"=>$id));
			//var_dump($data['messages']);
			$this->load->view('EFB/show_message',$data);
	}
	
	
    public function Directory()
    {
        $data['EFB'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 

        //First check if the operator directory exists
        if (!is_dir('./assets/EFB/'.$sobj['custid'])) {
            mkdir('./assets/EFB/'.$sobj['custid'], 0777, TRUE);
        }


		 $data['title'] = 'myFLIGHTDATA EFB';
		 	 $data['breadcrumbs'] = [
            ['label' => 'EFB', 'url' => ''] // Link for Scheduling
          
        ];
		
        $this->load->view('MyAccount/header', $data);
        $this->load->view('EFB/directory', $data);
        $this->load->view('MyAccount/footer');
    }
	  public function Directories()//pilot to view assigned
    {
        $data['EFB'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 

        //First check if the operator directory exists
        if (!is_dir('./assets/EFB/'.$sobj['custid'])) {
            mkdir('./assets/EFB/'.$sobj['custid'], 0777, TRUE);
        }

	$opId   = $sobj['custid'];
	
	$cmdtext1="SELECT companyname FROM `clientinfo` where custid=".$opId;
		$dirname1=$this->db->query($cmdtext1)->result(); 
		
$data['operator_name'] = $dirname1[0]->companyname; // if not already


		 $data['title'] = 'myFLIGHTDATA EFB';
        $this->load->view('MyAccount/header', $data);
		 $data['title'] = 'myFLIGHTDATA EFB';
		 	 $data['breadcrumbs'] = [
            ['label' => 'EFB', 'url' => ''] // Link for Scheduling
          
        ];
		
        $this->load->view('EFB/directory_pilot', $data);
        $this->load->view('MyAccount/footer');
    }
     public function GetPilotDirectoryList_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');   

		$pilot=$sobj['pilotid'];
		
        $directory= $this->DirectoryModel->get_pilotDir($pilot);
        echo json_encode(array("aaData"=>$directory));
        //echo json_encode(array("aaData"=>array()));
    }
	
    public function GetDirectoryList_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        //$directory= $this->DirectoryModel->getByClause(array('operatorid'=>$sobj['custid'], "active"=>"1"));
        $directory= $this->DirectoryModel->get_unassigned_directories($sobj['custid']);
        echo json_encode(array("aaData"=>$directory));
    }
	
        public function GetDirectoryCustomList_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        //$directory= $this->DirectoryModel->getByClause(array('operatorid'=>$sobj['custid'], "active"=>"1"));
        $directory= $this->DirectoryModel->get_custom_directories($sobj['custid']);
        echo json_encode(array("aaData"=>$directory));
    }
    
    public function SaveAddDirectory()
    {
        $this->CheckAccess();
        $date = date('Y-m-d H:i:s');
        $sobj = $this->session->userdata('AccountObject');    
        if($sobj['accounttype'] != '1')
        {
            echo 'Only View Operation is Allowed For FAA and Maintenance User.';
        }
        else if($this->input->post('txDirectoryName') != '')
        {

            $dname = $this->input->post('txDirectoryName');
            $desc = $this->input->post('txDescription');
            
            $data = array("operatorid"=>$sobj['custid'], "directoryname"=>$dname, "description"=>$desc, 
            "datecreated"=>$date, "active"=>1);
            $id = $this->DirectoryModel->insert($data);

            //Create Physical Directory 

            $dr = './assets/EFB/'.$sobj['custid'].'/'.$id;
            $this->GeneralModel->makedirs($dr);

            echo 'Success';
        }
        else 
        {
            echo 'No Data passed';
        }
    }
    
    public function GetDirectoryEdit($id)
    {
        $this->CheckAccess();
        $dir = $this->DirectoryModel->getByClause(array("id"=>$id));
        $data['Dir'] = $dir[0];        
        $resp =  $this->load->view('EFB/EditDirectory',$data , TRUE);
        echo $resp; 
    }

     
    public function SaveEDitDirectory()
    {
        $this->CheckAccess();
        $date = date('Y-m-d H:i:s');
        $sobj = $this->session->userdata('AccountObject');    
        if($sobj['accounttype'] != '1')
        {
            echo 'Only View Operation is Allowed For FAA and Maintenance User.';
        }
        else if($this->input->post('edtDName') != '')
        {
            $dname = $this->input->post('edtDName');
            $desc = $this->input->post('edtDesc');
            $id = $this->input->post('edtID');
            
            $data = array("directoryname"=>$dname, "description"=>$desc);
            $this->DirectoryModel->update($data, $id);
            echo 'Success';
        }
        else 
        {
            echo 'No Data passed';
        }
    }

    public function DeleteDirectory($id)
    {
        
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');    
        //Delete physical directory 
        $this->GeneralModel->rrmdir( './assets/EFB/'.$sobj['custid'].'/'.$id );
        //Delete DB Record
        $this->DirectoryModel->delete($id);
        //Perform cleanup 
        $this->DirectoryModel->directoryDeleted($id, $sobj['custid']);
        echo 'Success'; 
    
	
	}

     public function pilot_download($folder)
    {
		$this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
		
		$data=array("directoryid"=>$folder);
		$pilot=$sobj['pilotid'];
		$file=$_GET['file'];
		
		/* $cmdtext="SELECT * FROM `fl_directories` where id=".$folder;
		$dirname=$this->db->query($cmdtext)->result(); */
		

			$fileName = basename($file);
			// var_dump($sobj['username']) ; die;
			$this->Activity_log_model->add([
			'directory_id' => $folder ,
			
			
			'user_id'      => $sobj['pilotid'],
			'user'    => $sobj['username'],
			'action'       => 'download',
			'access_type'       => 'EFB (browser)',
		//	'description'  => $file .' Downloaded in '.$dirname[0]->directoryname
			'description'  => 'File Viewed '.$fileName 
			]);
			
	    //update download time
		$cmdtext="UPDATE `fl_directoryassignment` SET `datedownload` = '".DATE('Y-m-d')."' WHERE directoryid = ".$folder." and pilotid=".$pilot."  ";
	
		$this->db->query($cmdtext);

	}
    public function pilot()
    {
        $data['EFB'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 

        //First check if the operator directory exists
        if (!is_dir('./assets/EFB/'.$sobj['custid'])) {
            mkdir('./assets/EFB/'.$sobj['custid'], 0777, TRUE);
        }
		
        //Get directorys
		$dirs = $this->DirectoryAssignment->getByClause(array('pilotid'=>$sobj['pilotid'], 'operatorid'=>$sobj['custid']));
        $Files = array();
        foreach($dirs as $dir)
        {
            $fls = $this->FileModel->getByClause(array('directoryid'=>$dir->directoryid, 'operatorid'=>$sobj['custid']));
            $Files[] =  array( 'DirectoryName'=>$dir->directoryname, 'Files'=>$fls) ; 
        }
        $data['Dirs'] = $dirs; 
		$data['title'] = 'myFLIGHTDATA EFB';
        $this->load->view('MyAccount/header', $data);
        $this->load->view('EFB/pilotfiles', $data);
        $this->load->view('MyAccount/footer');
    
	}

	public function GetFiles_pilot()
    {
		$this->CheckAccess();
		$sobj = $this->session->userdata('AccountObject'); 

		$dirs = $this->DirectoryAssignment->getByClause(array('pilotid'=>$sobj['pilotid'], 'operatorid'=>$sobj['custid']));
		$AllLimits=$files = array();
		//var_dump($dirs);
		$id = $this->input->get('id');
        if($id == "")
        {
            $files = $this->FileModel->GetByClause(array("operatorid"=>$sobj['custid']));
			
			foreach($dirs as $dir)
			{
				$fls = $this->FileModel->getByClause(array('directoryid'=>$dir->directoryid, 'operatorid'=>$sobj['custid']));
				$files[] = $fls;// array( 'DirectoryName'=>$dir->directoryname, 'Files'=>$fls) ; 

			  foreach($fls as $l)
				{
					$AllLimits[] = $l;  
				} 
			}

			echo json_encode($AllLimits); die;

        }

		else 
        {
			$fls = $this->FileModel->getByClause(array('directoryid'=>$id, 'operatorid'=>$sobj['custid']));
			
			foreach($fls as $l)
            {
                $AllLimits[] = $l;  
            } 
	
			echo json_encode($AllLimits);
		}
		
    }

    
    public function Files()
    {
        $data['EFB'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 

        //First check if the operator directory exists
        if (!is_dir('./assets/EFB/'.$sobj['custid'])) {
            mkdir('./assets/EFB/'.$sobj['custid'], 0777, TRUE);
        }
        $id = $this->input->get('id');
		$cmdtext="SELECT * FROM `fl_directories` where id=".$id;
		$data['dirname']=$this->db->query($cmdtext)->result();
        //Get directorys dropdown 

        $dirs = $this->DirectoryModel->getDirectory_Drp( array("operatorid"=>$sobj['custid']), 'drpDirectory',
                '','DirectoryChanged()');
        $data['Dirs'] = $dirs; 
			 $data['title'] = 'myFLIGHTDATA EFB';
        $this->load->view('MyAccount/header', $data);
		      if($sobj['accounttype']== 2)
       { 
		    
			$this->Activity_log_model->add([
			'directory_id' => $id ,
			'user_id'      => $sobj['pilotid'],
			'user'    => $sobj['username'],
			'access_type'       => 'EFB (browser)',
			'action'       => 'browser_access',
			'description'  => 'Folder Viewed '.$data['dirname'][0]->directoryname
			]);
      $this->load->view('EFB/pilot_files', $data);
	   }
   else
			$this->load->view('EFB/files', $data);
		
		$this->load->view('MyAccount/footer');
    }

    public function GetFiles_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 

        $id = $this->input->get('id');
        if($id == "")
        {
            $files = $this->FileModel->GetByClause(array("operatorid"=>$sobj['custid']));
        }
        else 
        {

            $files = $this->FileModel->GetByClause(array("operatorid"=>$sobj['custid'], 'directoryid'=>$id));
        }
        
        // $files = array();
        
     //   echo json_encode($files);
	 echo json_encode(array("aaData"=>$files));
    }

    public function UploadFile()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 

        $did = $this->input->post('did');
        $dname = $this->input->post('dname');

        $url = $sobj['custid'];
        
         
        if($did != "")
        {
            
            //Check if directory exists
            $dr = './assets/EFB/'.$sobj['custid'].'/'.$did;
            $this->GeneralModel->makedirs($dr);
            $url = $sobj['custid'].'/'.$did; 
        }
        else 
        {
            $did = null; 
            $dname = null;
        }
        
        
        //Try uploading file 
        $config['upload_path']   = './assets/EFB/'.$url; 
        //$config['allowed_types'] = 'pdf'; 
		$config['allowed_types'] = 'pdf|jpeg|jpg|png|cs|xlx|xlxs|doc|docx';
        $this->load->library('upload', $config);
        
        if ($this->upload->do_upload('flFile')) {
            $fname = $this->upload->data()["file_name"];
            $url = $url.'/'.$fname;
        }
        $date = date('Y-m-d H:i:s');
        if($url != '')
        {
            //Save to database 
            $data = array("operatorid"=>$sobj['custid'], "directoryid"=>$did, "directoryname"=>$dname, 
                    "datecreated"=>$date, "display_name"=>$fname,"filename"=>$fname, "url"=>$url);
            $this->FileModel->insert($data);
			$this->sendEmailsToPilots($did,$fname,$sobj['companyname']);
            echo 'Success';
        }
        else 
        {
            echo $this->upload->display_errors();
        }
        
     
    }
	
	public function sendEmailsToPilots($directoryId,$filename,$cname)
	{
		$this->load->database();
		
		// Fetch pilot IDs associated with the given directory ID
		$this->db->select('pilotid');
		$this->db->from('fl_directoryassignment');
		$this->db->where('directoryid', $directoryId);
		$query = $this->db->get();
		
		if ($query->num_rows() > 0) {
			$pilotIds = array_column($query->result_array(), 'pilotid');

			// Fetch emails of pilots
			$this->db->select('email,firstname');
			$this->db->from('clientinfo');
			$this->db->where_in('pilotid', $pilotIds);
			$emailQuery = $this->db->get();

			if ($emailQuery->num_rows() > 0) {
				/* $emails = array_column($emailQuery->result_array(), 'email');

				foreach ($emails as $email) {
					$this->sendEmail($email,$filename,$cname);
				} */
				$clients = $emailQuery->result_array();

				foreach ($clients as $client) {
				$this->sendEmail($client['email'], $filename, $cname, $client['firstname']);
				}
			}
		}
	}

		private function sendEmail($to,$filename,$cname,$pilot)
		{
		$message="Hi $pilot,<br><br><p>A new document has been added to the $cname EFB!<br><br>
		$filename
		</p>
			
		";
		///<p style='font-size:12px; color:grey;'>Flight Operations Software provided by <a href='https://www.myFLIGHTDATA.com' target='_blank'>© myFLIGHTDATA.com</a></p>
		$this->EmailModel->SendEmailInfo("", $to, "", "", "New document has been uploaded to EFB", $message, "HTMl", "Normal");
		}

	 public function UploadPilotFile()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 

        $did =$this->input->post('did');
        $dname = '';//$this->input->post('dname');

        $url = $sobj['custid'];
        
         //var_dump($_FILES);
		 
		 $dr = './assets/pilots/'.$sobj['custid'].'/';
         $this->GeneralModel->makedirs($dr);
		 
		 
        /* if($did != "")
        {
            
            //Check if directory exists
           // $dr = './assets/pilots/'.$sobj['custid'].'/'.$did;
          //  $this->GeneralModel->makedirs($dr);
            //$url = $sobj['custid'].'/'.$did; 
			
        }
        else 
        {
           // $did = null; 
           // $dname = null;
			 
        } */
        
        
        //Try uploading file 
        $config['upload_path']   = './assets/pilots/'.$url; 
        $config['allowed_types'] = 'pdf'; 
        $this->load->library('upload', $config);
        
        if ($this->upload->do_upload('flFile')) {
            $fname = $this->upload->data()["file_name"];
            $url = $url.'/'.$fname;
        }
        $date = date('Y-m-d H:i:s');
        if($url != '')
        {
            //Save to database 
            $data = array("operatorid"=>$sobj['custid'], "directoryid"=>$did, 
                    "datecreated"=>$date, "filename"=>$fname, "url"=>$url);
          $this->FileModel->insert($data);
            echo 'Success';
        }
        else 
        {
            echo $this->upload->display_errors();
        }
        
     
    }

    public function DeleteFile($id)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        $file = $this->FileModel->GetByClause(array("id"=>$id, "operatorid"=>$sobj['custid']));
        if(sizeof($file) != 0)
        {
            $file = $file[0];
            //Delete from file 
            unlink("./assets/EFB/".$file->url);
            $this->FileModel->Delete($file->id);
            //Perform cleanup 
            $this->FileModel->fileDeleted($id, $sobj['custid']);
            echo 'Success';
        }
        else 
        {
            echo 'No record found';
        }
    }



        
    public function DirectoryAssigment($id='')
    {
        $data['EFB'] = '';
			 $data['title'] = 'myFLIGHTDATA EFB';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        //$this->load->view('MyAccount/header', $data);
			$data["dirID"]=$id;
        $dirs = $this->DirectoryModel->getDirectory_Drp( array("operatorid"=>$sobj['custid']), 'drpDirectory','','');
        $data['dirs'] = $dirs; 
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
        $this->load->view('EFB/directoryassignment', $data);
      //  $this->load->view('MyAccount/footer');
    }

      
 public function GetDirectoryAss_req($id = '')
{
    $this->CheckAccess();

    $sobj = $this->session->userdata('AccountObject');
    $operatorId = $sobj['custid'];

    // ---------- PILOT ASSIGNMENTS ----------
    $pilotWhere = ['operatorid' => $operatorId];
    if ($id != '') {
        $pilotWhere['directoryid'] = $id;
    }

    $pilots = $this->DirectoryAssignment->getByClause($pilotWhere);

    $pilotData = [];
    foreach ($pilots as $p) {
        $pilotData[] = [
            'id'            => $p->id,
            'pilotname'     => $p->pilotname,
            'pilotid'     => $p->pilotid,
            'dateassigned'  => $p->dateassigned,
            'datedownload'  => $p->datedownload,
            '_type'          => 'pilot'
        ];
    }

    // ---------- INVITED USERS ----------
  
$invites=$this->DirectoryModel->getInvitedUsersForDirectory($operatorId,$id);

    $inviteData = [];
    foreach ($invites as $i) {
        $inviteData[] = [
            'id'            => $i->id,
            'pilotname'     => $i->pilotname,
            'dateassigned'  => $i->dateassigned,
            'datedownload'  => $i->datedownload,
            'directoryid'  => $id,
            '_type'          => 'invite'
        ];
    }

    // ---------- MERGE + RETURN ----------
    $data = array_merge($pilotData, $inviteData);

    echo json_encode(['aaData' => $data]);
}

	
	///get files by directory id
	 public function GetFilesByDirectory_req($directoryID)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        $directory= $this->DirectoryAssignment->getByClause(array('operatorid'=>$sobj['custid'],"directoryid"=>$directoryID));
        echo json_encode($directory);
    }


///DELETE the invitiation 
public function DeleteInviteAssignment($inviteID, $directoryID)
{
    $this->CheckAccess();
    $sobj = $this->session->userdata('AccountObject');

    if($sobj['accounttype'] != 1){
        echo "Permission denied";
        return;
    }

   

    $this->DirectoryModel
         ->deleteInviteDirectoryAccess($inviteID, $directoryID);

    echo "Success";
}




    public function SaveDirectoryAssignment()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');    
        $did = $this->input->post('drpDirectory');
        $pid = $this->input->post('drpPilot');
        $dname = $this->input->post('dname');
        $date = date('Y-m-d H:i:s');
        
        if($sobj['accounttype'] != '1')
        {
            echo 'Only View Operation is Allowed For FAA and Maintenance User.';
        }
        else if($did != '' && $pid != '-1')
        {
            $check = $this->DirectoryAssignment->getByClause(array('pilotid'=>$pid, 'directoryid'=>$did));
           
		   if(sizeof($check) == 0)
            {
                $data = array('directoryid'=>$did, 'directoryname'=>$dname, 'pilotid'=>$pid, 'operatorid'=>$sobj['custid'],
                        'syncned'=>0, 'dateassigned'=>$date);
                $this->DirectoryAssignment->insert($data);

                //ASsign all the files within that directory
                //we don't need this. AFter assignment, what if new files were uploaded to the directory?  

                // $cmdtext = "insert into fl_fileassignment (pilotid, operatorid, fileid, filename, url, directoryname, syncned, dateassigned)".
                //             "select ".$pid.", ".$sobj['custid'].", id, filename, url, '".$dname."', 0, '".$date."' from fl_files where ".
                //             " operatorid = ".$sobj['custid']." and directoryid = ".$did." and id not in ".
                //             " (select fileid from fl_fileassignment where pilotid = ".$pid.")";
                //             echo $cmdtext; 
                // $this->db->query($cmdtext);
                echo 'Success';
            }
            else 
            {
                echo 'Folder already assigned to user.';
            }
        }
        else 
        {
            echo 'No data passed';
        }
    }

    public function DeleteDirAssignment($id)
    {
        
        $this->CheckAccess();
        $this->DirectoryAssignment->delete($id);
        echo 'Success'; 
    }
        


    public function CheckAccess()
    {
        
        $this->load->library('session');
        $access = $this->session->userdata("AccountAccess");
        if(!isset($access))
        {
            redirect('MyAccount/Login');
        }
    }
    public  function Logout()
    {
        $this->load->library('session');
        $this->session->unset_userdata('AccountAccess');
        $this->session->unset_userdata('AccountObject');
        redirect('MyAccount/Login');
    }
	
	 public function Archive()
    {
        $data['EFB'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 

	 $data['breadcrumbs'] = [
            ['label' => 'Message Center', 'url' => ''], // Link for Scheduling
            ['label' => 'Message History', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		$data['title'] = 'myFLIGHTDATA EFB';
        $this->load->view('MyAccount/header', $data);
        $this->load->view('EFB/archive', $data);
        $this->load->view('MyAccount/footer');
    }
	
	public function Message()
    {
        $data['EFB'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 


		$data['Pilots'] = $this->PilotModel->getCaptains($sobj['custid'], 'drpPilot', '', '');
			 $data['breadcrumbs'] = [
            ['label' => 'Message Center', 'url' => ''], // Link for Scheduling
            ['label' => 'New Message', 'url' => ''], // No URL for Add Trip (just a title)
        ];
         if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptains($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
			 $data['title'] = 'myFLIGHTDATA EFB';
			 
       // $this->load->view('MyAccount/header', $data);
       // $this->load->view('EFB/pilot_message', $data);
      //  $this->load->view('MyAccount/footer');
		
		
		 $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/EFB/pilot_message', $data);
        $this->load->view('NewUI/layout/footer', $data);
        }
		
		else { 

		 $data['title'] = 'myFLIGHTDATA EFB';
        //$this->load->view('MyAccount/header', $data);
       // $this->load->view('EFB/message', $data);
       // $this->load->view('MyAccount/footer');
	   	$this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/EFB/message', $data);
        $this->load->view('NewUI/layout/footer', $data);
		}
    }
	
	public function saveMessage()
	{	
		   $this->load->library('upload');
		//var_dump($_POST);
		$this->CheckAccess();
		 $sobj = $this->session->userdata('AccountObject'); 
		 $pilot_id = $this->session->userdata('AccountObject'); 
		 $pid = explode(",",$_POST['pid']); 
		 
		 //var_dump($_POST['pid']);
	
		// var_dump($_FILES['messageFile']['name']);
		 $uploadPath = './uploads/messages/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true); // Create directory if not exists
    }

    $config['upload_path']   = $uploadPath;
    $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|docx|txt';
    $config['max_size']      = 2048; // 2MB limit
    $this->upload->initialize($config);

    $fileData = null;
    if (!empty($_FILES['messageFile']['name'])) {
        if ($this->upload->do_upload('messageFile')) {
            $fileData = $this->upload->data();
        } else {
            echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
            return;
        }
    }


		/// /foreach($pid as $i => $item)
			//{
				$str=$_POST['pid'];//implode(',',$pid);
       $cmdText="select  CONCAT(firstname, ' ', lastname)   as _name from pilot_info p where pilotid in (".$str.")";
	  // echo $cmdText;
	$records=$this->db->query($cmdText)->result();
	$pilotName='';
	foreach($records as $r)
	{
	$pilotName .=	$r->_name.',';
	}
			//}
	$data = array("operatorid"=>$sobj['custid'],"_file"=>$fileData ? 'uploads/messages/' . $fileData['file_name'] : null, "pilotid"=>rtrim($pilotName,',') 
			);
			//$this->FileModel->insert($data);
			$id=$this->db->insert('message_centerop',$data);
			$id= $this->db->insert_id() ;
			foreach($pid as $i => $item)
			{

			//Save to database 
			$data = array("operatorid"=>$sobj['custid'], "pilotid"=>$pid[$i], 
			"message"=>$_POST['message'],"subject"=>$_POST['subject'],"msgid"=>$id);
			//$this->FileModel->insert($data);
			$this->db->insert('message_center',$data);
			echo 'Success';
			}
			
		
	}
	
	public function listMessages()
	{
		
		
		  $this->CheckAccess();
		 $sobj = $this->session->userdata('AccountObject'); 
		 if($sobj['accounttype']== 2)
        {
			$messages=$this->MessageModel->getByClause(array("pilotid"=>$sobj['pilotid']));
		}
		else 
		$messages=$this->MessageModel->getByClauseOp(array("operatorid"=>$sobj['custid']));
		
		 echo json_encode(array("aaData"=>$messages));
		
	}
	
	  public function DeleteMessage($id)
    {
        
		//  $this->load->model('MessageModel');
        $this->CheckAccess();
        $this->MessageModel->delete($id);
        echo 'Success'; 
    }
        /**************
		INVITE FUNCTIONALITY 2026
		
		************/

public function ViewFolder($token)
{
  

    $invite = $this->DirectoryModel->getInviteByToken($token);
	$directories = $this->DirectoryModel->getDirectoriesByInviteToken($token);

    if(!$invite)
    {
        show_error('Invalid or expired access link.', 403);
        return;
    }

    // Expiry check
    if($invite->expires_at && strtotime($invite->expires_at) < time())
    {
        show_error('This access link has expired.', 403);
        return;
    }

    if($invite->is_revoked == 1)
    {
        show_error('Access has been revoked.', 403);
        return;
    }

    // Mark viewed
    $this->DirectoryModel->markInviteViewed($invite->id);
	$files = [];
foreach($directories as $d)
{
    $files[$d->id] = $this->DirectoryModel->getFilesByDirectory($d->id);
}

$data['directories'] = $directories;
$data['files'] = $files;


    // IMPORTANT: View-only flag
    $data['view_only']   = true;
    $data['directory']   = $invite->directory_id;
    $data['account_id']  = $invite->operator_id;
    $data['invite_email']= $invite->email;
$data['token'] = $token;
    // Load SAME folder view but readonly
    $this->load->view('EFB/view_folder_readonly', $data);
}
public function InviteDirectoryAccess()
{
    $this->CheckAccess();
    $sobj = $this->session->userdata('AccountObject');

    $email = $this->input->post('invite_email');
    $dirID = $this->input->post('directory_id');

    $invite = $this->DirectoryModel->getOrCreateInvite($sobj['custid'],$email);

    $this->DirectoryModel->attachDirectoryToInvite($invite->id,$dirID);

    $link = base_url("EFB/ViewReadonly/".$invite->invite_token);

    $subject = $sobj['companyname']." has invited you to view their EFB";

    $body = "
        Follow the link below to view shared folders. 

        <br><br>
        <a href='{$link}'>{$link}</a>
    ";

    $this->EmailModel->SendEmailInfo("",$email,"","",$subject,$body,"HTML","Normal");
	while (ob_get_level()) ob_end_clean();
    $this->output
     ->set_content_type('application/json')
     ->set_output(json_encode([
         "Check" => true,
         "Message" => "Success"
     ]));
return;

}
public function ResendInvite()
{
	$this->CheckAccess();
    $inviteID = $this->input->post('invite_id');

    if (!$inviteID) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                "Check" => false,
                "Message" => "Invalid invite"
            ]));
        return;
    }

    // 🔹 Fetch invite record
    $invite = $this->db
        ->where('id', $inviteID)
        ->where('is_revoked', 0)
        ->get('efb_invites')
        ->row();

    if (!$invite) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                "Check" => false,
                "Message" => "Invite not found"
            ]));
        return;
    }

    $email       = $invite->email;
    $directoryID = $invite->directory_id;

    /* --------------------------------------------------
       OPTIONAL BUT STRONGLY RECOMMENDED:
       regenerate token for security
    -------------------------------------------------- */

    $newToken = bin2hex(random_bytes(16));

    $this->db->where('id', $inviteID)->update('efb_invites', [
        'invite_token' => $newToken,
        'expires_at'   => date('Y-m-d H:i:s', strtotime('+7 days'))
    ]);

    // 🔹 Build link
    $link = base_url("EFB/ViewReadonly/{$newToken}/");

    $subject = "Document Access Invitation";
	  // Get operator/company name
  
	$sobj = $this->session->userdata('AccountObject'); 
	$companyName   =$sobj['companyname']; ;// $_SESSION['AccountObject']['accountid'];
  
   

    $subject = $companyName . ' has invited you to view their EFB';

    $body = "
       Follow the link below to view shared folders. 

        <br><br>
        <a href='{$link}'>{$link}</a>
    ";

    // 🔹 Send Email
    $this->EmailModel->SendEmailInfo(
        "",
        $email,
        "",
        "",
        $subject,
        $body,
        "HTML",
        "Normal"
    );

    // 🔹 Clean buffers (you already use this)
    while (ob_get_level()) ob_end_clean();

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            "Check" => true,
            "Message" => "Success"
        ]));
}

private function sendInviteEmail($toEmail, $link, $directoryID)
{
    // Get operator/company name
	$this->CheckAccess();
    $companyName = $_SESSION['AccountObject']['companyname'] ?? 'Your Operator';
	$sobj = $this->session->userdata('AccountObject'); 
	$companyName   =$sobj['companyname']; ;// $_SESSION['AccountObject']['accountid'];
  
    // Get folder name
    $dir = $this->db->select('directoryname')
                    ->where('id', $directoryID)
                    ->get('fl_directories')
                    ->row();

    $folderName = $dir ? $dir->directoryname : 'a folder';

    $subject = $companyName . ' has invited you to view their EFB';

    $message = "Follow the link below to view {$folderName} in {$companyName}'s EFB.<br>";
    $message .= $link . "<br>";
    $message .= "This link provides view-only access and does not require login.";

   echo $message;
	//$this->EmailModel->SendEmailInfo("", $toEmail, "", "", $subject, $message, "HTMl", "Normal");
		
    return true;
}

public function ViewReadonly($token)
{
    $invite = $this->DirectoryModel->validateInviteToken($token);

    if(!$invite){
        show_error("Link expired or invalid");
        return;
    }
		$opId   =  $invite->operatorid;
	
	$cmdtext1="SELECT companyname FROM `clientinfo` where custid=".$opId;
		$dirname1=$this->db->query($cmdtext1)->result(); 
		
$data['operator_name'] = $dirname1[0]->companyname; // if not already
	
    $data['token'] = $token;
    $this->load->view('EFB/view_folder_readonly',$data);
}

public function GetReadonlyFiles($token, $dirID)
{
    // Validate token

   $invite = $this->DirectoryModel->validateInviteToken($token);
    

    if(!$invite){
        echo '<div class="file-item" style="grid-column:1/-1; text-align:center; padding:40px; color:#dc3545;">
                <i class="fas fa-exclamation-triangle fa-2x" style="margin-bottom:15px;"></i><br>
                Invalid Link
              </div>';
        return;
    }

 $cmdtext="SELECT * FROM `fl_directories` where id=".$dirID;
		$dirname=$this->db->query($cmdtext)->result(); 
	$this->Activity_log_model->add([
			'directory_id' => $dirID ,
			
			
			'user_id'      => 0,
			'user'    => $invite->email,
			'action'       => 'download',
			'access_type'       => 'Guest',
		//	'description'  => $file .' Downloaded in '.$dirname[0]->directoryname
			'description'  =>'Folder Viewed '. $dirname[0]->directoryname
			]);
			
    $files = $this->DirectoryModel->getFilesByDirectory($dirID);
	
	$data['folder_name']   = $dirname[0]->directoryname;
	$opId   = $dirname[0]->operatorid;
	
	$cmdtext1="SELECT companyname FROM `clientinfo` where custid=".$opId;
		$dirname1=$this->db->query($cmdtext1)->result(); 
		
$data['operator_name'] = $dirname1[0]->companyname; // if not already

    if(empty($files)){
        echo '<div class="file-item" style="grid-column:1/-1; text-align:center; padding:40px; color:#666;">
                <i class="fas fa-folder-open fa-2x" style="margin-bottom:15px;"></i><br>
                No files found in this folder.
              </div>';
        return;
    }

    foreach($files as $f){
        $fileExtension = strtolower(pathinfo($f->filename, PATHINFO_EXTENSION));
        $iconClass = 'fas fa-file';
        $fileClass = 'file-item';
        $fileSize = isset($f->file_size) ? $this->formatFileSize($f->file_size) : 'Unknown size';
        
        // Determine icon based on file type
        switch($fileExtension) {
            case 'pdf':
                $iconClass = 'fas fa-file-pdf';
                $fileClass .= ' pdf-file';
                break;
            case 'xls':
            case 'xlsx':
            case 'csv':
                $iconClass = 'fas fa-file-excel';
                $fileClass .= ' excel-file';
                break;
            case 'doc':
            case 'docx':
                $iconClass = 'fas fa-file-word';
                $fileClass .= ' word-file';
                break;
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'gif':
            case 'bmp':
            case 'svg':
                $iconClass = 'fas fa-file-image';
                $fileClass .= ' image-file';
                break;
            case 'txt':
            case 'log':
            case 'rtf':
                $iconClass = 'fas fa-file-alt';
                $fileClass .= ' text-file';
                break;
            case 'zip':
            case 'rar':
            case '7z':
            case 'tar':
            case 'gz':
                $iconClass = 'fas fa-file-archive';
                $fileClass .= ' archive-file';
                break;
            case 'ppt':
            case 'pptx':
                $iconClass = 'fas fa-file-powerpoint';
                $fileClass .= ' powerpoint-file';
                break;
        }

        // Truncate filename if too long
        $displayName = htmlspecialchars($f->display_name);
        if(strlen($displayName) > 35) {
            $displayName = substr($displayName, 0, 32) . '...';
        }

        // Get file modification date if available
        $modifiedDate = '';
        if(isset($f->created_at) || isset($f->updated_at)) {
            $date = isset($f->updated_at) ? $f->updated_at : $f->created_at;
            $modifiedDate = date('M d, Y', strtotime($date));
        }

        echo '
        <div class="' . $fileClass . '">
            <div class="file-icon">
                <i class="' . $iconClass . '"></i>
            </div>
            
            <div class="file-name" title="' . htmlspecialchars($f->filename) . '">
                ' . $displayName . '
            </div>
            
           
            
            ' . ($modifiedDate ? '<div class="last-modified">' . $modifiedDate . '</div>' : '') . '
            
            <div class="file-actions">
                  <div class="file-actions">
        <button class="action-btn"
            onclick="readonlyView(
                \'' . $f->id . '\',
                \'' . $dirID . '\',
                \'' . htmlspecialchars($invite->email, ENT_QUOTES) . '\',
                \'' . htmlspecialchars($f->filename, ENT_QUOTES) . '\',
                \'' . base_url('assets/EFB/'.$f->url) . '\'
            )">
            <i class="fas fa-eye"></i> View
        </button>

        <button class="action-btn"
            onclick="readonlyDownload(
                \'' . $f->id . '\',
                \'' . $dirID . '\',
                \'' . htmlspecialchars($invite->email, ENT_QUOTES) . '\',
                \'' . htmlspecialchars($f->filename, ENT_QUOTES) . '\',
                \'' . base_url('assets/EFB/'.$f->url) . '\'
            )">
            <i class="fas fa-download"></i> Download
        </button>
            </div>
        </div></div>';
    }
}

public function logReadonlyView()
{
    $fileId  = $this->input->post('file_id');
    $dirID   = $this->input->post('directory_id');
    $email   = $this->input->post('email');
    $file    = $this->input->post('filename');

    $dirname = $this->db
        ->where('id', $dirID)
        ->get('fl_directories')
        ->row();

    $this->Activity_log_model->add([
        'directory_id' => $dirID,
        'user_id'      => 0,
        'user'         => $email,
        'action'       => 'view',
        'access_type'  => 'Guest Link',
        'description'  => 'File Viewed ' . $file  //. ' in ' . $dirname->directoryname
    ]);

    echo json_encode(['status' => true]);
}

public function updateFileRevision()
{
    $fileId   = $this->input->post('file_id');
    $revision = $this->input->post('revision');

    if (!$fileId || $revision === null) {
        echo 'Invalid data';
        return;
    }

    $this->db
        ->where('id', $fileId)
        ->update('fl_files', [
            'revision' => $revision
        ]);

    if ($this->db->affected_rows() >= 0) {
        echo 'Success';
    } else {
        echo 'Failed';
    }
}

public function logReadonlyDownload()
{
    $fileId  = $this->input->post('file_id');
    $dirID   = $this->input->post('directory_id');
    $email   = $this->input->post('email');
    $file    = $this->input->post('filename');

    $dirname = $this->db
        ->where('id', $dirID)
        ->get('fl_directories')
        ->row();

    $this->Activity_log_model->add([
        'directory_id' => $dirID,
        'user_id'      => 0,
        'user'         => $email,
        'action'       => 'download',
        'access_type'  => 'Guest Link',
        'description'  => 'Downloaded  – ' . $file  //. ' from ' . $dirname->directoryname
    ]);

    echo json_encode(['status' => true]);
}


// Helper function to format file size
private function formatFileSize($bytes)
{
    if ($bytes == 0) return '0 Bytes';
    
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    
    $i = floor(log($bytes) / log($k));
    
    return number_format($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}
public function GetReadonlyFolders($token)
{
    if(!$token){
        echo "Invalid Link";
        return;
    }

    $dirs = $this->DirectoryModel->getDirectoriesByInviteToken($token);
	
	

    foreach($dirs as $d)
    {
        echo '
        <div class="folder-item"
             onclick="openFolder('.$d->id.', \''.htmlspecialchars($d->directoryname,ENT_QUOTES).'\')">

            <div class="folder-icon-large">
                <i class="fas fa-folder"></i>
            </div>

            <div class="folder-name">'.$d->directoryname.'</div>
        </div>';
    }

}
    public function ajax_log_list()
{
    $directory_id = $this->input->post('directory_id');
    $user         = $this->input->post('user');
    $type         = $this->input->post('type');

     $this->db->select("
        DATE_FORMAT(created_at, '%m/%d/%Y') AS log_date,
        user AS user_display,
        access_type,
        description
    ", false); // <-- IMPORTANT: prevent CI escaping

    $this->db->where('directory_id', $directory_id);

    // 🔥 filter by user
    if ($user && $type =="invite") {
        $this->db->where('user', $user);
    }
	else 
		 $this->db->where('user_id', $user);

    $query = $this->db->get('directory_activity_log')->result_array();

    echo json_encode(['data' => $query]);
}
/****************/
public function updateFile()
{
    if(!$this->input->is_ajax_request()){
        show_404();
    }

    $id = $this->input->post('id');

    $data = [
        'display_name' => $this->input->post('display_name'),
        'description'  => $this->input->post('description')
    ];

    $this->FileModel->update($data,$id);

    echo json_encode(['status'=>'success']);
}



}
