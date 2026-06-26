function changeView() {
    var signInBox = document.getElementById("signInBox");
    var signUpBox = document.getElementById("signUpBox");

    signInBox.classList.toggle("d-none");
    signUpBox.classList.toggle("d-none");
}

function signUp() {
    var fname = document.getElementById("fname");
    var lname = document.getElementById("lname");
    var email = document.getElementById("email");
    var mobile = document.getElementById("mobile");
    var un = document.getElementById("un2");
    var pw = document.getElementById("pw2");

    var f = new FormData();
    f.append("f", fname.value);
    f.append("l", lname.value);
    f.append("e", email.value);
    f.append("m", mobile.value);
    f.append("u", un.value);
    f.append("p", pw.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "Success") {
                document.getElementById("msg1").innerHTML = "Registration successfully";
                document.getElementById("msg1").className = "alert alert-success";
                document.getElementById("msgDiv1").className = "d-block";
                fname.value = "";
                lname.value = "";
                email.value = "";
                mobile.value = "";
                un.value = "";
                pw.value = "";
            } else {
                document.getElementById("msg1").innerHTML = response;
                document.getElementById("msgDiv1").className = "d-block";
            }
        }
    }

    request.open("POST", "signUpProcess.php", true);
    request.send(f);
}

function signIn() {
    var un = document.getElementById("un");
    var pw = document.getElementById("pw");
    var rm = document.getElementById("rm");

    var f = new FormData();
    f.append("u", un.value);
    f.append("p", pw.value);
    f.append("r", rm.checked);

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "Success") {
                window.location = "index.php";
            } else {
                document.getElementById("msg2").innerHTML = response;
                document.getElementById("msgDiv2").className = "d-block";
            }
        }
    }

    request.open("POST", "signInProcess.php", true);
    request.send(f);
}

function adminSignIn() {
    un = document.getElementById("un");
    pw = document.getElementById("pw");

    // alert(un.value);

    var f = new FormData();
    f.append("u", un.value);
    f.append("p", pw.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 & request.status == 200) {
            var response = request.responseText;
            // alert(response);
            if (response == "Success") {
                window.location = "adminDashboard.php";
            } else {
                document.getElementById("msg").innerHTML = response;
                document.getElementById("msgDiv").className = "d-block";
            }
        }
    };

    request.open("POST", "adminSignInProcess.php", true);
    request.send(f);
}

function loadUser() {
    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState == 4 & request.status == 200) {
            var response = request.responseText;
            document.getElementById("tb").innerHTML = response;
        }
    };

    request.open("POST", "loadUserProcess.php", true);
    request.send();
}

function updateUserStatus() {
    var userid = document.getElementById("uid");
    var f = new FormData();
    f.append("u", userid.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            // alert(response);
            if (response == "Deactivate") {
                document.getElementById("msgText").innerHTML = "User Deactivated successfully";
                document.getElementById("msg").className = "alert alert-warning alert-dismissible fade show";
                document.getElementById("msgDiv").className = "d-block";
                loadUser();
                userid.value = "";
            } else if (response == "Activate") {
                document.getElementById("msgText").innerHTML = "User Activated successfully";
                document.getElementById("msg").className = "alert alert-warning alert-dismissible fade show";
                document.getElementById("msgDiv").className = "d-block";
                loadUser();
                userid.value = "";
            } else {
                document.getElementById("msgText").innerHTML = response;
                document.getElementById("msg").className ="alert alert-danger alert-dismissible fade show";
                document.getElementById("msgDiv").className = "d-block";
            }
        }
    }

    request.open("POST", "updateUserStatusProcess.php");
    request.send(f);
}

function reload() {
    location.reload();
}