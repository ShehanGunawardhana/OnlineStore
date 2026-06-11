<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />
    <title>Online Store</title>
</head>

<body class="adminSignInBody">

    <div class="overlay"></div>

    <div class="adminSingInBox">

        <h2 class="text-center mb-4">Admin Login</h2>

        <div class="mt-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" placeholder="Enter username" id="un">
        </div>

        <div class="mt-3 mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" placeholder="Enter password" id="pw">
        </div>

        <div class="d-none" id="msgDiv">
            <div class="alert alert-danger" id="msg"></div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary col-12 login-btn" onclick="adminSignIn();">
                Sign In
            </button>
        </div>

    </div>
<script src="script.js"></script>
</body>

</html>