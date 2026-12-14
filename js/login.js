// login.js - works with login.php
// Quick check in the browser. PHP checks everything again on the server (that is the real check).

document.getElementById("loginForm").addEventListener("submit", function (e) {
  var email = document.getElementById("email").value.trim();
  var password = document.getElementById("password").value;

  if (email === "" || password === "") {
    e.preventDefault();          // stop sending the form to PHP
    showMsg("Please enter your email and password", "error");
    return;
  }
  if (!/^\S+@\S+\.\S+$/.test(email)) {
    e.preventDefault();
    showMsg("Enter a valid email address", "error");
  }
});
