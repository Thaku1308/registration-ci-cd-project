<?php

$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$course = $_POST['course'];
$password = $_POST['password'];

echo "<h2>Registration Successful</h2>";

echo "Name: " . $name . "<br>";
echo "Email: " . $email . "<br>";
echo "Mobile: " . $mobile . "<br>";
echo "Course: " . $course . "<br>";

?>