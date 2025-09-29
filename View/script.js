document.addEventListener("DOMContentLoaded", function() {
    
    let loginForm = document.getElementById("loginform");
    if (loginForm) {
        loginForm.addEventListener("submit", function(event) {
            let username = document.getElementById("username").value.trim();
            let password = document.getElementById("password").value.trim();
            let isValid = true;

            if (username === "") {
                alert("Username is required!");
                isValid = false;
                return;
            }

            if (password === "") {
                alert("Password is required!");
                isValid = false;
                return;
            } else if (password.length < 6) {
                alert("Password must be at least 6 characters long!");
                isValid = false;
                return;
            }

            if (!isValid) {
                event.preventDefault();
                return;
            }
        });
    }

    let resetForm = document.getElementById("resetForm");
    if (resetForm) {
        resetForm.addEventListener("submit", function(event) {
            let email = document.getElementById("email").value.trim();
            let newPassword = document.getElementById("new-password").value;
            let confirmPass = document.getElementById("confirm-pass").value;
            let isValid = true;

            if (email === "") {
                alert("Email is required!");
                isValid = false;
                return;
            }
            if (newPassword.length < 6) {
                alert("New password must be at least 6 characters long!");
                isValid = false;
                return;
            }
            if (newPassword !== confirmPass) {
                alert("Passwords do not match!");
                isValid = false;
                return;
            }

            if (!isValid) {
                event.preventDefault();
                return;
            }
        });
    }

    let registerForm = document.getElementById("registerForm");
    if (registerForm) {
        registerForm.addEventListener("submit", function(event) {
            let fname = document.getElementById("fname").value.trim();
            let lname = document.getElementById("lname").value.trim();
            let email = document.getElementById("email").value.trim();
            let username = document.getElementById("username").value.trim();
            let password = document.getElementById("password").value;
            let confirmPass = document.getElementById("confirm-pass").value;
            let gender = document.querySelector('input[name="gender"]:checked');
            let city = document.getElementById("city").value;
            let isValid = true;

            if (fname === "") {
                alert("First name is required!");
                isValid = false;
                return;
            }
            if (lname === "") {
                alert("Last name is required!");
                isValid = false;
                return;
            }
            if (email === "") {
                alert("Email is required!");
                isValid = false;
                return;
            }
            if (username === "") {
                alert("Username is required!");
                isValid = false;
                return;
            }
            if (password.length < 6) {
                alert("Password must be at least 6 characters long!");
                isValid = false;
                return;
            }
            if (password !== confirmPass) {
                alert("Passwords do not match!");
                isValid = false;
                return;
            }
            if (!gender) {
                alert("Please select your gender!");
                isValid = false;
                return;
            }
            if (city === "") {
                alert("Please select your city!");
                isValid = false;
                return;
            }

            if (!isValid) {
                event.preventDefault();
                return;
            }
        });
    }

    let operatorForm = document.getElementById("operatorForm");
    if (operatorForm) {
    operatorForm.addEventListener("submit", function(event) {
        event.preventDefault();

        let name = operatorForm.querySelector('input[placeholder="Operator Name"]').value.trim();
        let contact = operatorForm.querySelector('input[placeholder="Contact Person"]').value.trim();
        let email = operatorForm.querySelector('input[placeholder="Email"]').value.trim();
        let phone = operatorForm.querySelector('input[placeholder="Phone Number"]').value.trim();

        if (name === "" || contact === "" || email === "" || phone === "") {
            alert("All fields are required!");
            return;
        }

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "../Controller/adminAction.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        xhr.onload = function() {
            if (xhr.status === 200) {
                if (xhr.responseText.trim() === "success") {
                    alert("Operator added successfully!");
                    operatorForm.reset();
                    loadOperators(); 
                } else {
                    alert("Error: " + xhr.responseText);
                }
            } else {
                alert("Error: Server responded with status " + xhr.status + " " + xhr.statusText);
            }
        };

        let params = "form_type=operator" +
            "&operator_name=" + encodeURIComponent(name) +
            "&contact_person=" + encodeURIComponent(contact) +
            "&email=" + encodeURIComponent(email) +
            "&phone=" + encodeURIComponent(phone);

        xhr.send(params);
    });
        loadOperators();
    }

    function loadOperators() {
        let xhr = new XMLHttpRequest();
        xhr.open("GET", "../Controller/fetchOperators.php", true);
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.querySelector("#operatorTable tbody").innerHTML = xhr.responseText;
            } else {
                console.error("Failed to load operators:", xhr.status, xhr.statusText);
            }
        };
        xhr.send();
    }

    let routeForm = document.getElementById("routeForm");
    if (routeForm) {
        routeForm.addEventListener("submit", function(event) {
            let start = routeForm.querySelector('input[placeholder="Start City"]').value.trim();
            let dest = routeForm.querySelector('input[placeholder="Destination City"]').value.trim();
            let distance = routeForm.querySelector('input[placeholder^="Distance"]').value.trim();
            let isValid = true;

            if (start === "" || dest === "" || distance === "") {
                alert("All route fields are required!");
                isValid = false;
                return;
            }

            if (distance !== "" && parseFloat(distance) <= 0) {
                alert("Distance must be a positive number!");
                isValid = false;
                return;
            }

            if (!isValid) {
                event.preventDefault();
                return;
            }
        });
    }

    let notificationForm = document.getElementById("notificationForm");
    if (notificationForm) {
        notificationForm.addEventListener("submit", function(event) {
            let message = notificationForm.querySelector('textarea').value.trim();
            let isValid = true;

            if (message === "") {
                alert("Notification message cannot be empty!");
                isValid = false;
                return;
            }
            
            if (!isValid) {
                event.preventDefault();
                return;
            }
        });
    }
});