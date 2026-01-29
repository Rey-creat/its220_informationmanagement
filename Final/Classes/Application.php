<?php

class Application {
    private $con;

    public function __construct($db) {
        $this->con = $db;
    }

    // Add a new job application
    function addApplication($req) {
        // Check if all required fields are set and not empty
        if(isset($req['job_id'], $req['resume_id'], $req['salary_expectation'])) {
            $job_id = $req['job_id'];
            $resume_id = $req['resume_id'];
            $salary_expectation = $req['salary_expectation'];
            $additional_notes = isset($req['additional_notes']) ? $req['additional_notes'] : '';

            try {  
                $sql = "INSERT INTO `applications` 
                        (job_id, resume_id, salary_expectation, additional_notes)
                        VALUES 
                        (:job_id, :resume_id, :salary_expectation, :additional_notes)";
                $stmt = $this->con->prepare($sql);
                $stmt->bindParam(':job_id', $job_id);
                $stmt->bindParam(':resume_id', $resume_id);
                $stmt->bindParam(':salary_expectation', $salary_expectation);
                $stmt->bindParam(':additional_notes', $additional_notes);
                $stmt->execute();
                return true; // Return true on successful insertion
            } catch(PDOException $e) {
                echo "Error: " . $e->getMessage();
                return false; // Return false on error
            }
        } else {
            echo 'Required fields are not set or empty.';
            return false; // Return false if required fields are missing
        }
    }

    // Retrieve all job applications
    function getAllApplications() {
        try {
            $sql = "SELECT * FROM `applications` ORDER BY id";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all applications as associative array
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return array(); // Return empty array on error
        }
    }

    // Retrieve a single job application by ID
    function getApplicationById($id) {
        try {
            $sql = "SELECT * FROM `applications` WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC); // Fetch single application as associative array
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return null; // Return null on error
        }
    }

    // Update a job application
    function updateApplication($id, $job_id, $resume_id, $salary_expectation, $additional_notes) {
        try {
            $sql = "UPDATE `applications` SET 
                    job_id = :job_id, 
                    resume_id = :resume_id, 
                    salary_expectation = :salary_expectation, 
                    additional_notes = :additional_notes 
                    WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':job_id', $job_id);
            $stmt->bindParam(':resume_id', $resume_id);
            $stmt->bindParam(':salary_expectation', $salary_expectation);
            $stmt->bindParam(':additional_notes', $additional_notes);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return true; // Return true on successful update
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false; // Return false on error
        }
    }

    // Delete a job application by ID
    function deleteApplication($id) {
        try {
            $sql = "DELETE FROM `applications` WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return true; // Return true on successful deletion
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false; // Return false on error
        }
    }

    // Additional methods can be added here as needed
    // For example, methods to filter applications, count applications, etc.
}

?>
