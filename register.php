<?php
// Connect to MySQL
$host = "localhost";
$user = "root";
$pass = ""; // For XAMPP default
$dbname = "citylight";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$full_name = $_POST['full_name'] ?? '';
$email_address = $_POST['email_address'] ?? '';
$phone_number = $_POST['phone_number'] ?? '';
$date_of_birth = $_POST['date_of_birth'] ?? '';
$gender = $_POST['gender'] ?? '';
$course_applying_for = $_POST['course_applying_for'] ?? '';
$postal_address = $_POST['postal_address'] ?? '';

// Insert into database
$sql = "INSERT INTO registrations (full_name, email_address, phone_number, date_of_birth, gender, course_applying_for, postal_address) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $full_name, $email_address, $phone_number, $date_of_birth, $gender, $course_applying_for, $postal_address);

if ($stmt->execute()) {
  echo "Registration successful!";
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
