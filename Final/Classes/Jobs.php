<?php

class Job {
    private $con;

    public function __construct($db) {
        $this->con = $db;
    }

    // Define addJob method
    function addJob($req){
        // Check if all required fields are set and not empty
        if(isset($req['company_id'], $req['job_title'], $req['job_description'], $req['application_date'], $req['application_status'])) {
            $company_id = $req['company_id'];
            $job_title = $req['job_title'];
            $job_description = $req['job_description'];
            $application_date = $req['application_date'];
            $application_status = $req['application_status'];
            
            try {  
                $sql = "INSERT INTO `job` 
                        (company_id, job_title, job_description, application_date, application_status)
                        VALUES 
                        (:company_id, :job_title, :job_description, :application_date, :application_status)";
                $stmt = $this->con->prepare($sql);
                $stmt->bindParam(':company_id', $company_id);
                $stmt->bindParam(':job_title', $job_title);
                $stmt->bindParam(':job_description', $job_description);
                $stmt->bindParam(':application_date', $application_date);
                $stmt->bindParam(':application_status', $application_status);
                $stmt->execute();
            } catch(PDOException $e) {
                echo $sql . "<br>" . $e->getMessage();
            }
        } else {
            echo 'Ang kinakailangang mga field ay hindi nakatakda o walang laman.';
        }
    }

    // Define displayJobs method
    function displayJobs(){
        try {
            $sql = "SELECT * FROM `job` ORDER BY id";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Use FETCH_ASSOC to fetch associative array
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return array(); // Return empty array on error
        }
    }

    // Define viewJob method
    function viewJob($id){
        try {
            $sql = "SELECT * FROM `job` WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return null;
        }
    }

    // Define updateJob method
    function updateJob($id, $company_id, $job_title, $job_description, $application_date, $application_status) {
        try {
            $sql = "UPDATE `job` SET company_id = :company_id, job_title = :job_title, job_description = :job_description, application_date = :application_date, application_status = :application_status WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':company_id', $company_id);
            $stmt->bindParam(':job_title', $job_title);
            $stmt->bindParam(':job_description', $job_description);
            $stmt->bindParam(':application_date', $application_date);
            $stmt->bindParam(':application_status', $application_status);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // Define deleteJob method
    function deleteJob($id) {
        try {
            $sql = "DELETE FROM `job` WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

?>
