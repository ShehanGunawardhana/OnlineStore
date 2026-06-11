<?php

    include "connection.php";

    $fname = $_POST["f"];
    $lname = $_POST["l"];
    $email = $_POST["e"];
    $mobile = $_POST["m"];
    $un = $_POST["u"];
    $pw = $_POST["p"];


    if(empty($fname)){
        echo("Please enter Your First Name");
    }else if(strlen($fname) > 20){
        echo("Your First Name should be less than 20 characters");
    }else if(empty($lname)){
        echo("Please enter Your Last Name");
    }else if(strlen($lname) > 20){
        echo("Your Last Name should be less than 20 characters");
    }else if(empty($email)){
        echo("Please enter Your Email");
    }else if(strlen($email) > 100){
        echo("Your Email Address should be less than 100 characters");
    }else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        echo("Your Email Address is Invalid");
    }else if(empty($mobile)){
        echo("Please enter Your Mobile Number");
    }else if(strlen($mobile) != 10){
        echo("Your Mobile Number must contain 10 characters");
    }else if(!preg_match("/^07[01245678]{1}[0-9]{7}$/",$mobile)){
        echo("Your Mobile Number is Invalid");
    }else if(empty($un)){
        echo("Please enter Your User Name");
    }else if(strlen($un) > 20){
        echo("Your User Name should be less than 20 characters");
    }else if(empty($pw)){
        echo("Please enter Your Password");
    }else if(strlen($pw) > 45 || strlen($pw) < 6){
        echo("Your Password must be between 6 - 45 characters");
    }else{
        $rs = Database::search("SELECT * FROM user WHERE email = '".$email."' OR mobile = '".$mobile."' OR username = '".$un."'");
        $num = $rs->num_rows;

        if($num > 0){
            echo("Email OR UserName OR Moblie Already Exist");
        }else{
            Database::iud("INSERT INTO user (fname,lname,email,mobile,username,password,user_type_id)
            VALUES ('".$fname."','".$lname."','".$email."','".$mobile."','".$un."','".$pw."','2')");

            echo("Success");
        }
    }
    
?>