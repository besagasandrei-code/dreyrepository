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

$image = $_FILES['image']['name'];
$temp = $_FILES['image']['tmp_name'];

$upload_folder  = "uploads/" . $image;

move_uploaded_file($temp, $folder);

?>

<!DOCTYPE html>
<html>
<head>
<title>Generated Profile</title>
</head>

<body>

<h2>Generated Profile</h2>

<img src="<?php echo $folder; ?>" width="150"><br><br>

<b>Full Name:</b> <?php echo $fullname; ?><br><br>

<b>Age:</b> <?php echo $age; ?><br><br>

<b>Course:</b> <?php echo $course; ?><br><br>

<b>Email:</b> <?php echo $email; ?><br><br>

<b>Gender:</b> <?php echo $gender; ?><br><br>

<b>Hobbies:</b> <?php echo $hobbies; ?><br><br>

<b>Biography:</b> <?php echo $bio; ?><br><br>

<a href="index.php">Create Another Profile</a>

</body>
</html>