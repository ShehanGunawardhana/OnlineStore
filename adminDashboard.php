<?php

session_start();

if (isset($_SESSION["a"])) {

?>

    <!DOCTYPE html>
    <html lang="en" data-bs-theme="dark">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="bootstrap.css">
        <title>Online Store - Admin Dashboard</title>
    </head>

    <body class="adminBody" onload="loadUser();">
        <!-- nav Bar -->
        <?php
        include "adminNavBar.php";
        ?>
        <!-- nav Bar -->
        <div class="col-10">
            <h2 class="text-center">User Management</h2>

            <div class="row d-flex justify-content-end mt-4">
                <div class="d-none" id="msgDiv" onclick="reload();">
                    <div class="alert alert-warning alert-dismissible fade show" id="msg" role="alert">
                         <span id="msgText"></span>
                         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                <div class="col-2">
                    <input type="text" class="form-control" placeholder="User Id" id="uid">
                </div>
                <button class="btn btn-outline-light col-2" onclick="updateUserStatus();">change Status</button>
            </div>


            <div class="mt-3">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">User ID</th>
                            <th scope="col">First Name</th>
                            <th scope="col">Last Name</th>
                            <th scope="col">Emai</th>
                            <th scope="col">Mobile</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody id="tb">
                        <!-- Table Row -->



                        <!-- Table Row -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="fixed-bottom col-12">
            <p class="text-center">&copy; 2024 Online Store.lk || All Right Reserved</p>
        </div>
        <!-- Footer -->

        <script src="script.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>

<?php

} else {
    echo ("You are not a Valid admin"); //rederect to login
}

?>