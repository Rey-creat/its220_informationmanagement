<?php

class Resume {
    private $con;

    public function __construct($db) {
        $this->con = $db;
    }

    // Define addResume method
    function addResume($req){
        // Check if all required fields are set and not empty
        if(isset($req['name'])) {
            $name = $req['name'];
            $address = isset($req['address'])? $req['address'] : '';
            $city = isset($req['city'])? $req['city'] : '';
            $zip = isset($req['zip'])? $req['zip'] : '';
            $phone = isset($req['phone'])? $req['phone'] : '';
            $email = isset($req['email'])? $req['email'] : '';
            $education = isset($req['education'])? $req['education'] : '';
            $experience = isset($req['experience'])? $req['experience'] : '';
            $skills = isset($req['skills'])? $req['skills'] : '';
            $projects = isset($req['projects'])? $req['projects'] : '';
            $awards = isset($req['awards'])? $req['awards'] : '';
            
            try {  
                $sql = "INSERT INTO `resume` 
                        (name, address, city, zip, phone, email, education, experience, skills, projects, awards)
                        VALUES 
                        (:name, :address, :city, :zip, :phone, :email, :education, :experience, :skills, :projects, :awards)";
                $stmt = $this->con->prepare($sql);
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':address', $address);
                $stmt->bindParam(':city', $city);
                $stmt->bindParam(':zip', $zip);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':education', $education);
                $stmt->bindParam(':experience', $experience);
                $stmt->bindParam(':skills', $skills);
                $stmt->bindParam(':projects', $projects);
                $stmt->bindParam(':awards', $awards);
                $stmt->execute();
            } catch(PDOException $e) {
                echo $sql. "<br>". $e->getMessage();
            }
        } else {
            echo 'Ang kinakailangang mga field ay hindi nakatakda o walang laman.';
        }
    }

    // Define displayResumes method
    function displayResumes(){
        try {
            $sql = "SELECT * FROM `resume` ORDER BY id";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Use FETCH_ASSOC to fetch associative array
        } catch(PDOException $e) {
            echo "Error: ". $e->getMessage();
            return array(); // Return empty array on error
        }
    }
    function viewResume($id){
        try {
            $sql = "SELECT * FROM `resume` WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "Error: ". $e->getMessage();
            return null;
        }
    }

    // Define updateResume method
    function updateResume($id, $name, $address, $city, $zip, $phone, $email, $education, $experience, $skills, $projects, $awards) {
        try {
            $sql = "UPDATE `resume` SET name = :name, address = :address, city = :city, zip = :zip, phone = :phone, email = :email, education = :education, experience = :experience, skills = :skills, projects = :projects, awards = :awards WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':city', $city);
            $stmt->bindParam(':zip', $zip);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':education', $education);
            $stmt->bindParam(':experience', $experience);
            $stmt->bindParam(':skills', $skills);
            $stmt->bindParam(':projects', $projects);
            $stmt->bindParam(':awards', $awards);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        } catch(PDOException $e) {  
            echo "Error: ". $e->getMessage();
        }
    }
    function deleteResume($id) {
        try {
            $sql = "DELETE FROM `resume` WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        } catch(PDOException $e) {
            echo "Error: ". $e->getMessage();
        }
    }

    // Define other methods...
}

?>