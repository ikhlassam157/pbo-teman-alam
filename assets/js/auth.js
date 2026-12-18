function password() {
    const input = document.getElementById("pass");
    const icon = document.getElementsByClassName("pass")[0];

    if (input.type === "password") {
        input.type = "text";
        icon.className = "pass bi bi-eye-fill";
    } else {
        input.type = "password";
        icon.className = "pass bi bi-eye-slash-fill";
    }
}