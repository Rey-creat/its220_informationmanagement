<?php
include('partial/header.php');
include('Classes/Company.php');

$company = new Company($con);

if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $company_data = $company->viewCompany($id); // Fetch company details

    if($company_data) { // If company exists
        // Display update form with pre-filled values
        echo '<center><h1>Update Company</h1></center>';
        echo '<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">';
        echo '<link rel="stylesheet" href="css/companies.css">';
        echo '<h2>Update Company Information</h2>';
        echo '<form method="post">';
        echo '<input type="hidden" name="id" value="'.$id.'">';
        echo '<label for="company_name">Company Name:</label><br>';
        echo '<input type="text" id="company_name" name="company_name" value="'.$company_data['company_name'].'" required><br>';
        echo '<label for="industry">Industry:</label><br>';
        echo '<input type="text" id="industry" name="industry" value="'.$company_data['industry'].'"><br>';
        echo '<label for="website">Website:</label><br>';
        echo '<input type="text" id="website" name="website" value="'.$company_data['website'].'"><br>';
        echo '<label for="location">Location:</label><br>';
        echo '<input type="text" id="location" name="location" value="'.$company_data['location'].'"><br>';
        echo '<label for="contact_person">Contact Person:</label><br>';
        echo '<input type="text" id="contact_person" name="contact_person" value="'.$company_data['contact_person'].'"><br>';
        echo '<label for="contact_email">Contact Email:</label><br>';
        echo '<input type="text" id="contact_email" name="contact_email" value="'.$company_data['contact_email'].'"><br>';
        echo '<label for="contact_phone">Contact Phone:</label><br>';
        echo '<input type="text" id="contact_phone" name="contact_phone" value="'.$company_data['contact_phone'].'"><br>';
        echo '<label for="notes">Notes:</label><br>';
        echo '<textarea id="notes" name="notes">'.$company_data['notes'].'</textarea><br>';
        echo '<button type="submit" name="update_company">Update Company</button>';
        echo '</form>';
    } else {
        echo 'Company not found.';
    }
} elseif(isset($_POST['update_company'])) { // If form submitted for update
    $id = $_POST['id'];
    $company_name = $_POST['company_name'];
    $industry = $_POST['industry'];
    $website = $_POST['website'];
    $location = $_POST['location'];
    $contact_person = $_POST['contact_person'];
    $contact_email = $_POST['contact_email'];
    $contact_phone = $_POST['contact_phone'];
    $notes = $_POST['notes'];

    // Update company
    $company->updateCompany($id, $company_name, $industry, $website, $location, $contact_person, $contact_email, $contact_phone, $notes);
    echo 'Company updated successfully.';
    
    // Redirect back to companies.php after update
    header('Location: companies.php');
    exit();
}
echo '<button onclick="window.history.back();" class="back-button" style="position: absolute; top: 1px; left: 1px;">Back</button>';
include('partial/footer.php');
?>
