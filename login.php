<?php
if(isset($_POST['submit'])){
    $nm = $_POST['username'];
    $pas = $_POST['pass'];
    if(empty($nm)){
        echo "Please enter your name!"."<br>";
    }else{
        echo "Your name is: ".$nm."<br>";
    }
    if(empty($pas)){
        echo "Please enter a password!"."<br>";

    }else{
        echo "Your password is: ".$pas."<br>";
    }
}
?>