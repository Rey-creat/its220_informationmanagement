<?php

class Company {
    private $con;

    public function __construct($db) {
        $this->con = $db;
    }

    // Define addCompany method
    function addCompany($req){
        // Check if all required fields are set and not empty
        if(isset($req['company_name'])) {
            $company_name = $req['company_name'];
            $industry = isset($req['industry']) ? $req['industry'] : '';
            $website = isset($req['website']) ? $req['website'] : '';
            $location = isset($req['location']) ? $req['location'] : '';
            $contact_person = isset($req['contact_person']) ? $req['contact_person'] : '';
            $contact_email = isset($req['contact_email']) ? $req['contact_email'] : '';
            $contact_phone = isset($req['contact_phone']) ? $req['contact_phone'] : '';
            $notes = isset($req['notes']) ? $req['notes'] : '';
            
            try {  
                $sql = "INSERT INTO `companies` 
                        (company_name, industry, website, location, contact_person, contact_email, contact_phone, notes)
                        VALUES 
                        (:company_name, :industry, :website, :location, :contact_person, :contact_email, :contact_phone, :notes)";
                $stmt = $this->con->prepare($sql);
                $stmt->bindParam(':company_name', $company_name);
                $stmt->bindParam(':industry', $industry);
                $stmt->bindParam(':website', $website);
                $stmt->bindParam(':location', $location);
                $stmt->bindParam(':contact_person', $contact_person);
                $stmt->bindParam(':contact_email', $contact_email);
                $stmt->bindParam(':contact_phone', $contact_phone);
                $stmt->bindParam(':notes', $notes);
                $stmt->execute();
            } catch(PDOException $e) {
                echo $sql . "<br>" . $e->getMessage();
            }
        } else {
            echo 'Ang kinakailangang mga field ay hindi nakatakda o walang laman.';
        }
    }

    // Define displayCompanies method
    function displayCompanies(){
        try {
            $sql = "SELECT * FROM `companies` ORDER BY id";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Use FETCH_ASSOC to fetch associative array
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return array(); // Return empty array on error
        }
    }
    function viewCompany($id){
        try {
            $sql = "SELECT * FROM `companies` WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return null;
        }
    }

    // Define updateCompany method
    function updateCompany($id, $company_name, $industry, $website, $location, $contact_person, $contact_email, $contact_phone, $notes) {
        try {
            $sql = "UPDATE `companies` SET company_name = :company_name, industry = :industry, website = :website, location = :location, contact_person = :contact_person, contact_email = :contact_email, contact_phone = :contact_phone, notes = :notes WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':company_name', $company_name);
            $stmt->bindParam(':industry', $industry);
            $stmt->bindParam(':website', $website);
            $stmt->bindParam(':location', $location);
            $stmt->bindParam(':contact_person', $contact_person);
            $stmt->bindParam(':contact_email', $contact_email);
            $stmt->bindParam(':contact_phone', $contact_phone);
            $stmt->bindParam(':notes', $notes);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        } catch(PDOException $e) {  
            echo "Error: " . $e->getMessage();
        }
    }
    function deleteCompany($id) {
        try {
            $sql = "DELETE FROM `companies` WHERE id = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // Define other methods...
}

?>
