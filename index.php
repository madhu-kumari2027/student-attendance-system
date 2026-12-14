<?php
// Database Connection
$conn = mysqli_connect("localhost", "root", "", "attendance_db");
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Agar table nahi bana hai toh automatically ban jayega
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20) NOT NULL,
    name VARCHAR(100) NOT NULL,
    class_branch VARCHAR(50) NOT NULL,
    status VARCHAR(20) DEFAULT 'Not Marked'
)");

$msg = "";
// 1. Naya Student Add Karne Ka Code
if (isset($_POST['add_student'])) {
    $roll = $_POST['roll_no'];
    $name = $_POST['name'];
    $branch = $_POST['class_branch'];
    mysqli_query($conn, "INSERT INTO students (roll_no, name, class_branch) VALUES ('$roll', '$name', '$branch')");
    $msg = "Student '$name' add ho gaya!";
}

// 2. Attendance Mark Karne Ka Code
if (isset($_POST['save'])) {
    $id = $_POST['student_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE students SET status='$status' WHERE id='$id'");
    $msg = "Attendance update ho gayi!";
}

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Attendance System</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; background: #f4f4f4; padding: 30px; }
        .box { background: white; padding: 25px; border-radius: 10px; max-width: 700px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, button { padding: 10px; margin: 5px; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #28a745; color: white; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #218838; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #667eea; color: white; }
    </style>
</head>
<body>

<div class="box">
    <h2>Student Attendance Management System</h2>
    <?php if ($msg != "") echo "<h4 style='color:green;'>$msg</h4>"; ?>

    <!-- Form 1: Add New Student -->
    <form method="POST" style="background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <h3>1. Add Student</h3>
        <input type="text" name="roll_no" placeholder="Roll No (e.g. 101)" required>
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="text" name="class_branch" placeholder="Branch (e.g. CSE)" required>
        <button type="submit" name="add_student">Add Student</button>
    </form>

    <!-- Form 2: Mark Attendance -->
    <form method="POST">
        <h3>2. Mark Attendance</h3>
        <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php
            $students_list = mysqli_query($conn, "SELECT * FROM students");
            while ($s = mysqli_fetch_assoc($students_list)) {
                echo "<option value='" . $s['id'] . "'>" . $s['roll_no'] . " - " . $s['name'] . "</option>";
            }
            ?>
        </select>
        <select name="status">
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>
        <button type="submit" name="save">Mark Attendance</button>
    </form>

    <!-- Table: Show All Students & Status -->
    <table>
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Branch</th>
            <th>Attendance Status</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>" . $row['roll_no'] . "</td>
                <td>" . $row['name'] . "</td>
                <td>" . $row['class_branch'] . "</td>
                <td><b>" . $row['status'] . "</b></td>
            </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>