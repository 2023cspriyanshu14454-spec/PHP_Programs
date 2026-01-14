<?php
if(isset($_POST['submit'])){
    $date = $_POST['date'];
    $students = $_POST['present'];
    echo "<h2>"."Attendance for date : ".$date."<br>"."</h2>";
    foreach($students as $student){
        if(!empty($student)){
            echo $student." : Present "."<br>";
        }
        else{
            echo $student." : Absent "."<br>";
        }
    }
}
?>