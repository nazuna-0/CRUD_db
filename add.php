<?php 
include 'db.php'; 
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $conn->query("INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')");
    header("location: index.php");
}
?>
<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="course" placeholder="Course" required><br>
    <button type="submit" name="submit">Add Student</button>
</form>