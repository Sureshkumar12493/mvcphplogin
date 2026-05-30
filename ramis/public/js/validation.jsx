// public/js/validation.js
document.addEventListener("DOMContentLoaded", function () {
const form = document.querySelector("form");
if (form) {
    form.addEventListener("submit", function (e) {
    let isValid = true;
    const name = document.getElementById("name");
    const email = document.getElementById("email");
    const password = document.getElementById("password");
    // Name validation (if field exists)
    if (name && name.value.trim() === "") {
    alert("Name is required");
    isValid = false;
    }
    // Email validation
    if (email) {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email.value.trim())) {
    alert("Please enter a valid email address");
    isValid = false;
    }
    }
// Password validation (only require length on
login/register, not edit)
if (password && password.value.length < 6) {
alert("Password must be at least 6 characters long");
isValid = false;
}
if (!isValid) {
e.preventDefault(); // Stop form submission
}
});
}
});    