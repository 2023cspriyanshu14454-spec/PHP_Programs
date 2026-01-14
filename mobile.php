<?php 
if(isset($_POST['submit'])){
    $mob = $_POST['num'];
    $mob = trim($mob);
    $length = strlen($mob);

    if($length==10 &&  $mob[0]>=6){
            echo "Valid no."."<br>"."Your mobile no is ".$mob."<br>";
            echo "Length of mobile no is ".$length."<br>";
        }else{
            echo "Invalid mobile no ."."<br>"."Please enter a valid mobile no.";
        }
    }
?>