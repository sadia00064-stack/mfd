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
        $this->load->view('MyAccount/header', $data);
        $this->load->view('EFB/directory', $data);
        $this->load->view('MyAccount/footer');
    }
    
    public function GetDirectoryList_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        $directory= $this->DirectoryModel->getByClause(array('operatorid'=>$sobj['custid'], "active"=>"1"));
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

        //Get directorys dropdown 

        $dirs = $this->DirectoryModel->getDirectory_Drp( array("operatorid"=>$sobj['custid']), 'drpDirectory',
                '','DirectoryChanged()');
        $data['Dirs'] = $dirs; 
			 $data['title'] = 'myFLIGHTDATA EFB';
        $this->load->view('MyAccount/header', $data);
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
            $data = array("operatorid"=>$sobj['custid'], "directoryid"=>$did, "directoryname"=>$dname, 
                    "datecreated"=>$date, "filename"=>$fname, "url"=>$url);
            $this->FileModel->insert($data);
            echo 'Success';
        }
        else 
        {
            echo $this->upload->display_errors();
        }
        
     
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

      
    public function GetDirectoryAss_req($id='')
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');  
		if($id=='')
        $directory= $this->DirectoryAssignment->getByClause(array('operatorid'=>$sobj['custid']));
	else
		 $directory= $this->DirectoryAssignment->getByClause(array('operatorid'=>$sobj['custid'],'directoryid'=>$id));
	 
        echo json_encode(array("aaData"=>$directory));
    }
	
	///get files by directory id
	 public function GetFilesByDirectory_req($directoryID)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        $directory= $this->DirectoryAssignment->getByClause(array('operatorid'=>$sobj['custid'],"directoryid"=>$directoryID));
        echo json_encode($directory);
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
	
	 public function Message()
    {
        $data['EFB'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 


		$data['Pilots'] = $this->PilotModel->getCaptains($sobj['custid'], 'drpPilot', '', '');
         if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptains($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
        }
      

		 $data['title'] = 'myFLIGHTDATA EFB';
        $this->load->view('MyAccount/header', $data);
        $this->load->view('EFB/message', $data);
        $this->load->view('MyAccount/footer');
    }
	
	public function saveMessage()
	{
		
		var_dump($_POST);
		$this->CheckAccess();
		 $sobj = $this->session->userdata('AccountObject'); 
		 $pilot_id = $this->session->userdata('AccountObject'); 
		 $pid = $_POST['pid']; 

			foreach($pid as $i => $item)
			{

			//Save to database 
			$data = array("cust_id"=>$sobj['custid'], "pilot_id"=>$pid[$i], 
			"message"=>$_POST['message']);
			//$this->FileModel->insert($data);
			$this->db->insert('message_center',$data);
			echo 'Success';
			}
			
		
	}
	
	public function listMessages()
	{
		
		 $sobj = $this->session->userdata('AccountObject'); 
		
		
		
	}
}
