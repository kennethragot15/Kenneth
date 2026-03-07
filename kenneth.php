<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Personal Profile Generator</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: bisque;
}

.container{
    max-width:700px;
    margin-top:40px;
}

.card{
    background: blanchedalmond;
    padding:25px;
}
</style>

</head>
<body>

<div class="container">
<div class="card shadow">

<h3 class="text-center mb-4">My Profile</h3>

<form action="profile.php" method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Full Name</label>
<input type="text" name="fullname" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Age</label>
<input type="number" name="age" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Course / Program</label>
<input type="text" name="course" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Email Address</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Gender</label><br>

<input type="radio" name="gender" value="Male" required> Male
<input type="radio" name="gender" value="Female"> Female
<input type="radio" name="gender" value="Other"> Other

</div>

<div class="mb-3">
<label class="form-label">Hobbies</label><br>

<input type="checkbox" name="hobbies[]" value="Reading"> Online Games
<input type="checkbox" name="hobbies[]" value="Gaming"> Outdoor Activities
<input type="checkbox" name="hobbies[]" value="Sports"> Sports
<input type="checkbox" name="hobbies[]" value="Music"> Music
<input type="checkbox" name="hobbies[]" value="Traveling"> Reading
<input type="checkbox" name="hobbies[]" value="Photography"> Dancing

</div>

<div class="mb-3">
<label class="form-label">Short Biography</label>
<textarea name="bio" class="form-control" rows="4"></textarea>
</div>

<div class="mb-3">
<label class="form-label">Upload Profile Image</label>
<input type="file" name="profile_image" class="form-control" required>
</div>

<div class="text-center">
<button type="submit" class="btn btn-primary">Generate Profile</button>
</div>

</form>

</div>
</div>

</body>
</html>
