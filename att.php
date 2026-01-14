<?php
if (isset($_POST['submit'])) {
    $date = $_POST['date'];
    $students = ["Ajay", "Vijay", "Kamal", "Ram", "Shyam"];

    echo "<h2>Attendance Report for $date</h2>";

    foreach ($students as $student) {
        if (isset($_POST['present']) && in_array($student, $_POST['present'])) {
            echo "$student : Present <br>";
        } else {
            echo "$student : Absent <br>";
        }
    }
}
?>
