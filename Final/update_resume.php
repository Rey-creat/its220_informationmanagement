<?php
include('partial/header.php');
include('Classes/Resume.php');

$resume = new Resume($con);

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $resume_data = $resume->viewResume($id);

    if ($resume_data) {
        // Display update form with pre-filled values
        echo '<center><h1>Update Resume</h1></center>';
        echo '<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">';
        echo '<link rel="stylesheet" href="css/resume.css">';
        echo '<h2>Update Resume Information</h2>';
        echo '<form method="post">';
        echo '<input type="hidden" name="id" value="' . $id . '">';
        echo '<label for="name">Name:</label><br>';
        echo '<input type="text" id="name" name="name" value="' . $resume_data['name'] . '" required><br>';
        echo '<label for="address">Address:</label><br>';
        echo '<input type="text" id="address" name="address" value="' . $resume_data['address'] . '"><br>';
        echo '<label for="city">City:</label><br>';
        echo '<input type="text" id="city" name="city" value="' . $resume_data['city'] . '"><br>';
        echo '<label for="zip">ZIP Code:</label><br>';
        echo '<input type="text" id="zip" name="zip" value="' . $resume_data['zip'] . '"><br>';
        echo '<label for="phone">Phone Number:</label><br>';
        echo '<input type="text" id="phone" name="phone" value="' . $resume_data['phone'] . '"><br>';
        echo '<label for="email">Email Address:</label><br>';
        echo '<input type="text" id="email" name="email" value="' . $resume_data['email'] . '"><br>';
        echo '<label for="education">Education:</label><br>';
        echo '<textarea id="education" name="education">' . $resume_data['education'] . '</textarea><br>';
        echo '<label for="experience">Work Experience:</label><br>';
        echo '<textarea id="experience" name="experience">' . $resume_data['experience'] . '</textarea><br>';
        echo '<label for="skills">Skills:</label><br>';
        echo '<textarea id="skills" name="skills">' . $resume_data['skills'] . '</textarea><br>';
        echo '<label for="projects">Projects:</label><br>';
        echo '<textarea id="projects" name="projects">' . $resume_data['projects'] . '</textarea><br>';
        echo '<label for="awards">Awards and Honors:</label><br>';
        echo '<textarea id="awards" name="awards">' . $resume_data['awards'] . '</textarea><br>';
        echo '<button type="submit" name="update_resume">Update Resume</button>';
        echo '</form>';
    } else {
        echo 'Resume not found.';
    }
} elseif (isset($_POST['update_resume'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $zip = $_POST['zip'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];
    $skills = $_POST['skills'];
    $projects = $_POST['projects'];
    $awards = $_POST['awards'];

    // Update resume
    $resume->updateResume($id, $name, $address, $city, $zip, $phone, $email, $education, $experience, $skills, $projects, $awards);
    echo 'Resume updated successfully.';

    // Redirect back to resumes.php after update
    header('Location:resume.php');  
    exit();
}
echo '<button onclick="window.history.back();" class="back-button" style="position: absolute; top: 1px; left: 1px;">Back</button>';

include('partial/footer.php');
?>
