<?php
class CustomerModel extends CI_Model {

public function getCustomerDirectories($custID) {
  $this->db->select('fl_files.*'); // Select all columns from fl_files
    $this->db->from('fl_customer_directories');
    $this->db->join('fl_files', 'fl_files.directoryid = fl_customer_directories.directoryID', 'inner');
    $this->db->where('fl_customer_directories.custID', $custID);
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        return $query->result_array(); // Return all matching file records
    } else {
        return []; // Return empty array if no matching files found
    }
}

public function getLogFiles($id) {
  $this->db->select('flight_documents.*'); // Select all columns from fl_files
    $this->db->where('flight_leg_id', $id);
    $this->db->from('flight_documents');
    //$this->db->join('fl_files', 'fl_files.directoryid = fl_customer_directories.directoryID', 'inner');
  //  $this->db->where('fl_customer_directories.custID', $custID);
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        return $query->result_array(); // Return all matching file records
    } else {
        return []; // Return empty array if no matching files found
    }
}

    public function getOrCreateDirectory($custID, $firstName, $lastName,$opID) {
        // Check if a directory exists for the given customer
        $this->db->where('custID', $custID);
        $query = $this->db->get('fl_customer_directories');

        if ($query->num_rows() > 0) {
            return $query->row()->directoryID;
        } else {
            // Create new directory
            $directoryName = strtolower($firstName . '_' . $lastName);
            $data = ['directoryname' => $directoryName,'operatorid'=>$opID];

            $this->db->insert('fl_directories', $data);
            $directoryID = $this->db->insert_id();

            // Insert into `fl_customer_directories`
            $this->db->insert('fl_customer_directories', [
                'custID' => $custID,
                'directoryID' => $directoryID,
                'opID' => $opID,

            ]);

            return $directoryID;
        }
    }

    public function saveFiles($directoryID, $fileNames, $files,$opID) {
		$this->load->model('FileModel');
        $uploadPath = './assets/EFB/' . $directoryID;
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

$directoryName='none';
  $this->db->where('id', $directoryID);
        $query = $this->db->get('fl_directories');

        if ($query->num_rows() > 0) {
            $directoryName= $query->row()->directoryname;
        }
		
        /* for ($i = 0; $i < count($fileNames); $i++) {
            if (!empty($_FILES['file1']['name'][$i])) {
                //$filePath = $uploadPath . '/' . $fileNames[$i] . '_' . time() . '_' . $_FILES['file1']['name'][$i];
                $filePath = $uploadPath . '/' . $fileNames[$i] ;

                move_uploaded_file($_FILES['file1']['tmp_name'][$i], $filePath);
            
			$data = array("operatorid"=>$opID, "directoryid"=>$directoryID, "directoryname"=>$directoryName, 
                    "datecreated"=>$date, "filename"=> $fileNames[$i], "url"=>$filePath);
            $this->FileModel->insert($data);
			
			
			}
        } */
		  $date = date('Y-m-d H:i:s');
		for ($i = 0; $i < count($fileNames); $i++) {
    if (!empty($_FILES['file1']['name'][$i])) {
        // Get original file extension
        $originalFileName = $_FILES['file1']['name'][$i];
        $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);

        // Use provided file name or default to original file name
        $customFileName = !empty($fileNames[$i]) ? $fileNames[$i] : pathinfo($originalFileName, PATHINFO_FILENAME);

        // Ensure the file name includes the correct extension
        $finalFileName = $customFileName . '.' . $fileExtension;

        // Define the full file path
        $filePath = $uploadPath . '/' . $finalFileName;

        // Move the uploaded file
        move_uploaded_file($_FILES['file1']['tmp_name'][$i], $filePath);

        // Insert into database
        $data = array(
            "operatorid"   => $opID,
            "directoryid"  => $directoryID,
            "directoryname" => $directoryName,
            "datecreated"  => $date,
            "filename"     => $finalFileName,
            "url"          => $directoryID.'/'.$finalFileName
        );

        $this->FileModel->insert($data);
    }
}


    }
}
