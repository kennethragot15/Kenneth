<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = htmlspecialchars($_POST['fullname']);
    $age      = htmlspecialchars($_POST['age']);
    $course   = htmlspecialchars($_POST['course']);
    $email    = htmlspecialchars($_POST['email']);
    $gender   = $_POST['gender'];
    $bio      = htmlspecialchars($_POST['bio']);
 
    $hobbies = isset($_POST['hobbies']) ? $_POST['hobbies'] : [];

    $target_dir = "uploads/";
    $file_name = basename($_FILES["profile_img"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name; 

    if (move_uploaded_file($_FILES["profile_img"]["tmp_name"], $target_file)) {
        $image_path = $target_file;
    } else {
        $image_path = "default.png"; 
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $fullname; ?>'s Profile</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
             background: #eef2f3; display: flex;
              justify-content: center; padding: 50px; }
        .profile-card { background: white; 
            width: 500px; border-radius: 15px;
             overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
              text-align: center;
             }
        .header { background: #5c67f2;
             height: 100px;
             }
        .profile-img { width: 150px;
             height: 150px; border-radius: 50%;
              border: 5px solid white;
               margin-top: -75px; 
               object-fit: cover;
             }
        .content { padding: 20px; }
        .hobbies-list { list-style: none; 
            padding: 0; 
            display: flex;
             flex-wrap: wrap; 
             justify-content: center;
              gap: 10px;
             }
        .hobby-tag { background: #e0e0e0;
             padding: 5px 12px;
              border-radius: 20px;
               font-size: 0.8em;
             }
        .bio { font-style: italic; 
            color: #666;
             margin: 20px 0;
             }
    </style>
</head>
<body>

<div class="profile-card">
    <div class="header"></div>
    <img src="<?php echo $image_path; ?>" class="profile-img" alt="Profile Picture">
    
    <div class="content">
        <h1><?php echo $fullname; ?></h1>
        <p><strong><?php echo $course; ?></strong> | <?php echo $age; ?> Years Old</p>
        <p>Email: <?php echo $email; ?> | Gender: <?php echo $gender; ?></p>
        
        <div class="bio">
            "<?php echo nl2br($bio); ?>"
        </div>

        <h3>My Hobbies</h3>
        <div class="hobbies-list">
            <?php 
            foreach($hobbies as $hobby) {
                echo "<span class='hobby-tag'>" . htmlspecialchars($hobby) . "</span>";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>