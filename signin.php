<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="bootstrap.css">
    <title>Online Store</title>
</head>

<body class="signIn_Body">

    <!-- signIn box -->

    <div class="signIn_Box" id="signInBox">
        <h2 class="text-center">Sign In</h2>

        <?php

        $username = "";
        $password = "";

        if (isset($_COOKIE["username"])) {
            $username = $_COOKIE["username"];
        }
        if (isset($_COOKIE["password"])) {
            $password = $_COOKIE["password"];
        }

        ?>

        <div class="mt-2">
            <label for="form-label">Username:</label>
            <input type="text" id="un" class="form-control" placeholder="Enter user name" value="<?php echo $username?>">
        </div>

        <div class="mt-2">
            <label for="form-label">Password:</label>
            <input type="password" id="pw" class="form-control" placeholder="Enter password" value="<?php echo $password?>">
        </div>

        <div class="mt-2 mb-2">
            <input type="checkbox" id="rm" class="form-check-input">
            <label for="form-label">Remember Me:</label>
        </div>

        <div class="d-none" id="msgDiv2">
            <div class="alert alert-danger" id="msg2"></div>
        </div>


        <div class="mt-2">
            <button class="btn btn-secondary col-12" onclick="signIn()">Sign In</button>
        </div>
        <div class="mt-2">
            <button class="btn btn-outline-secondary col-12" onclick="changeView();">New to Online Store? please Sign Up</button>
        </div>
    </div>

    <!-- End signIn box -->

    <!-- signUp box -->
    <div class="signUp_Box d-none" id="signUpBox">
        <h2 class="text-center">sign Up</h2>

        <div class="row">

            <div class="mt-2 col-6">
                <label for="form-label">First name:</label>
                <input type="text" id="fname" class="form-control" placeholder="Enter user name">
            </div>

            <div class="mt-2 col-6">
                <label for="form-label">Last Name:</label>
                <input type="text" id="lname" class="form-control" placeholder="Enter Last Name">
            </div>
        </div>

        <div class="mt-2">
            <label for="form-label">Email:</label>
            <input type="email" id="email" class="form-control" placeholder="Enter Email">
        </div>
        <div class="mt-2">
            <label for="form-label">Mobile:</label>
            <input type="text" id="mobile" class="form-control" placeholder="Enter Mobile">
        </div>
        <div class="mt-2">
            <label for="form-label">Username:</label>
            <input type="text" id="un2" class="form-control" placeholder="Enter user name">
        </div>

        <div class="mt-2 mb-2">
            <label for="form-label">Password:</label>
            <input type="password" id="pw2" class="form-control" placeholder="Enter password">
        </div>
        <div class="d-none" id="msgDiv1">
            <div class="alert alert-danger" id="msg1"></div>
        </div>

        <div class="mt-2">
            <button class="btn btn-secondary col-12" onclick="signUp();">Sign Up</button>
        </div>
        <div class="mt-2">
            <button class="btn btn-outline-secondary col-12" onclick="changeView()">Already have an Account? Please Sign In</button>
        </div>
    </div>

    <!-- End signUp box -->

    <script src="script.js"></script>
</body>

</html>