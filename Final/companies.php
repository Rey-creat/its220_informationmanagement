<?php
session_start();

// Check if the user is not logged in
if (!isset($_SESSION['loggedin'])) {
    // Redirect to the login page
    header('Location: login.php');
    exit();
}
include('partial/header.php');
include('Classes/Company.php');

try {
    $sql = "CREATE TABLE IF NOT EXISTS `companies` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `company_name` VARCHAR(255) NOT NULL,
        `industry` VARCHAR(255),
        `website` VARCHAR(255),
        `location` VARCHAR(255),
        `contact_person` VARCHAR(255),
        `contact_email` VARCHAR(255),
        `contact_phone` VARCHAR(20),
        `notes` TEXT
    )"; 

    $con->exec($sql);
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}

$company = new Company($con); 

if(isset($_POST['add_company'])){
    $company->addCompany($_POST);   
}
?>
<div class="top-buttons">
    <button class="back-button" onclick="history.back();">Back</button>
</div>

<center><h1>Company Form</h1></center>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/companies.css">
    <form method="post">
    <label for="company_name">Company Name:</label><br>
    <input type="text" id="company_name" name="company_name" required><br>

    <label for="industry">Industry:</label><br>
    <input type="text" id="industry" name="industry"><br>

    <label for="website">Website:</label><br>
    <input type="text" id="website" name="website"><br>

    <label for="location">Location:</label><br>
    <input type="text" id="location" name="location"><br>

    <label for="contact_person">Contact Person:</label><br>
    <input type="text" id="contact_person" name="contact_person"><br>

    <label for="contact_email">Contact Email:</label><br>
    <input type="text" id="contact_email" name="contact_email"><br>

    <label for="contact_phone">Contact Phone:</label><br>
    <input type="text" id="contact_phone" name="contact_phone"><br>

    <label for="notes">Notes:</label><br>
    <textarea id="notes" name="notes"></textarea><br>

    <button type="submit" name="add_company">Submit</button>  
</form>

<h3>View Companies</h3>
<table border="2">
    <tr>
        <th>ID</th>
        <th>Company Name</th>
        <th>Industry</th>
        <th>Website</th>
        <th>Location</th>
        <th>Contact Person</th>
        <th>Contact Email</th>
        <th>Contact Phone</th>
        <th>Notes</th>
        <th>Action</th>
    </tr>
    <?php
    // Display companies
    $companies = $company->displayCompanies();
    foreach($companies as $comp){ ?>
        <tr>
            <td><?php echo $comp['id']; ?></td>
            <td><?php echo $comp['company_name']; ?></td>
            <td><?php echo $comp['industry']; ?></td>
            <td><?php echo $comp['website']; ?></td>
            <td><?php echo $comp['location']; ?></td>
            <td><?php echo $comp['contact_person']; ?></td>
            <td><?php echo $comp['contact_email']; ?></td>
            <td><?php echo $comp['contact_phone']; ?></td>
            <td><?php echo $comp['notes']; ?> </td>
            <td>
    <div class="action-buttons">
        <!-- Update button -->
        <form action="update_company.php" method="post"style="display: inline;"onsubmit="return confirm('Are you sure you want to update this application?');">
            <input type="hidden" name="id" value="<?php echo $comp['id']; ?>">
            <button type="submit" name="update">Update</button>
        </form>
        <!-- Delete button -->
        <form action="delete_company.php" method="post"style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this application?');">
            <input type="hidden" name="id" value="<?php echo $comp['id']; ?>">
            <button type="submit" name="delete">Delete</button>
        </form>
    </div>
</td>
        </tr>
    <?php } ?>
</table>
<?php include('partial/footer.php'); ?>
</body>
</html>
