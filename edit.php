<?php 
include 'db.php'; 
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $conn->query("UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id");

    
    header("location: index.php");
}
?>
<form method="POST">
    <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>"><br>
    <input type="text" name="course" value="<?php echo $row['course']; ?>"><br>
    <button type="submit" name="update">Update Student</button>
</form>

