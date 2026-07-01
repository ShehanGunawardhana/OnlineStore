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
        <title>Document</title>
    </head>

    <body class="adminBody">
        <!-- nav Bar -->
         <?php
            include "adminNavBar.php"
         ?>
         <!-- nav Bar -->
        <div class="col-10">
            <h2 class="text-center">Product Management</h2>
            <div class="row">

            <!-- Brand Registration -->
                <div class="col-md-4 offset-1 mt-4">
                    <label for="form-label" class="mb-2">Brand Name:</label>
                    <input type="text" class="form-control mb-2">
                    <div class="alert alert-danger d-none" id="brandAlert" role="alert">
                        Please Enter a valid Brand Name
                    </div>
                    <div>
                        <button class="btn btn-outline-light col-12">Brand Register</button>
                    </div>
                    
                </div>

                <!-- Category Registration -->
                <div class="col-md-4 offset-2 mt-4">
                    <label for="form-label" class="mb-2">Category:</label>
                    <input type="text" class="form-control mb-2">
                    <div class="alert alert-danger d-none" id="brandAlert" role="alert">
                        Please Enter a valid Brand Name
                    </div>
                    <div>
                        <button class="btn btn-outline-light col-12">Category Register</button>
                    </div>
                    
                </div>
                <div class="col-md-4 offset-1 mt-4">
                    <label for="form-label" class="mb-2">Color:</label>
                    <input type="text" class="form-control mb-2">
                    <div class="alert alert-danger d-none" id="brandAlert" role="alert">
                        Please Enter a valid Brand Name
                    </div>
                    <div>
                        <button class="btn btn-outline-light col-12">Color Register</button>
                    </div>
                    
                </div>
                <div class="col-md-4 offset-2 mt-4">
                    <label for="form-label" class="mb-2">Size:</label>
                    <input type="text" class="form-control mb-2">
                    <div class="alert alert-danger d-none" id="brandAlert" role="alert">
                        Please Enter a valid Brand Name
                    </div>
                    <div>
                        <button class="btn btn-outline-light col-12">Size Register</button>
                    </div>
                    
                </div>
            </div>
        </div>

        <script src="script.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html> 

<?php

} else {
    echo ("You are not a Valid admin");
}

?>