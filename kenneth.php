<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Creator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: darkgrey; }
        .form-container {
            max-width: 600px; 
            margin: 50px auto;
            background: blanchedalmond;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h2 class="text-center mb-4">Create Your Profile</h2>
        <form action="profile.php" method="POST" enctype="multipart/form-data" id="profileForm">
            
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" required>
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Course / Program</label>
                    <input type="text" name="course" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Gender</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Male" required>
                    <label class="form-check-label">Male</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Female">
                    <label class="form-check-label">Female</label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Hobbies (Select at least 5)</label>
                <div class="row">
                    <?php 
                    $list = ["Reading", "Coding", "Gaming", "Cooking", "Photography", "Traveling", "Music", "Sports"];
                    foreach($list as $h) {
                        echo "<div class='col-6'><input type='checkbox' name='hobbies[]' value='$h' class='hobby-check'> $h</div>";
                    }
                    ?>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Short Biography</label>
                <textarea name="bio" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Profile Image</label>
                <input type="file" name="profile_pic" class="form-control" accept="image/*" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">Generate Profile</button>
        </form>
    </div>
</div>

<script>
    
    document.getElementById('profileForm').onsubmit = function() {
        const checked = document.querySelectorAll('.hobby-check:checked').length;
        if (checked < 5) {
            alert("Please select at least 5 hobbies.");
            return false;
        }
        return true;
    };
</script>
</body>
</html>