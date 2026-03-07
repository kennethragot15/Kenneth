<?php

$fullname = $_POST['fullname'];
$age = $_POST['age'];
$course = $_POST['course'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$bio = $_POST['bio'];
$hobbies = "";
if(isset($_POST['hobbies'])){
    $hobbies = implode(", ", $_POST['hobbies']);
}
$imageName = $_FILES['profile_image']['name'];
$tempName = $_FILES['profile_image']['tmp_name'];
$uploadFolder = "uploads/";
$targetFile = $uploadFolder . $imageName;
move_uploaded_file($tempName, $targetFile);

?>

<!DOCTYPE html>
<html>
<head>
<title>User Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.profile-card{
max-width:600px;
margin:50px auto;
padding:30px;
background:white;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.profile-img{
width:150px;
height:150px;
object-fit:cover;
border-radius:50%;
}

</style>

</head>
<body>

<div class="profile-card text-center">

<h2 class="mb-4">User Profile</h2>

<img src="<?php echo $targetFile; ?>" class="profile-img mb-3">

<h4><?php echo $fullname; ?></h4>
<p><strong>Age:</strong> <?php echo $age; ?></p>
<p><strong>Course:</strong> <?php echo $course; ?></p>
<p><strong>Email:</strong> <?php echo $email; ?></p>
<p><strong>Gender:</strong> <?php echo $gender; ?></p>
<p><strong>Hobbies:</strong> <?php echo $hobbies; ?></p>
<p><strong>Biography:</strong><br><?php echo $bio; ?></p>
<a href="index.php" class="btn btn-secondary mt-3">Create Another Profile</a>

</div>

</body>
</html>
