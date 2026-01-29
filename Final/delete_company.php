<?php
include('partial/header.php');
include('Classes/Company.php');

$company = new Company($con);

if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    // Delete company
    $company->deleteCompany($id);
    echo 'Company deleted successfully.';

    // Redirect back to companies.php after deletion
    header('Location: companies.php');
    exit();
}

include('partial/footer.php');
?>
