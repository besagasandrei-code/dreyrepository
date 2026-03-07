<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Profile Generator</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f2f2f2;
}

.container-box{
    max-width:500px;
    margin:auto;
    margin-top:50px;
    background:skyblue;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 10px rgba(0,0,0,0.1);
}

.title{
    text-align:center;
    margin-bottom:20px;
}

</style>

</head>

<body>

<div class="container">

<div class="container-box">

<h3 class="title">Personal Profile Generator</h3>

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
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
</div>

<div class="mb-3">
<label class="form-label">Hobbies</label><br>
<input type="checkbox" name="hobbies[]" value="Gaming"> Gaming<br>
<input type="checkbox" name="hobbies[]" value="Music"> Music<br>
<input type="checkbox" name="hobbies[]" value="Sports"> Sports<br>
<input type="checkbox" name="hobbies[]" value="Reading"> Reading<br>
<input type="checkbox" name="hobbies[]" value="Travel"> Travel
</div>

<div class="mb-3">
<label class="form-label">Short Biography</label>
<textarea name="bio" class="form-control" rows="3"></textarea>
</div>

<div class="mb-3">
<label class="form-label">Upload Profile Image</label>
<input type="file" name="profile_image" class="form-control" required>
</div>

<button class="btn btn-primary w-100">Create Profile</button>

</form>

</div>
</div>

</body>
</html>