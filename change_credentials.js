function validateForm() {
            const email = document.forms["changeForm"]["new_email"].value;
            const password = document.forms["changeForm"]["new_password"].value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailRegex.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }

            if (password.length < 4) {
                alert("Password must be at least 4 characters long.");
                return false;
            }

            return true;
        }