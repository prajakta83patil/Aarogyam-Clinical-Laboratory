window.onload = function () {
    const params = new URLSearchParams(window.location.search);
    const error = params.get("error");
    const registered = params.get("registered");
    const errorBox = document.getElementById("errorBox");

    if (error === "invalid") {
        errorBox.style.display = "block";
        errorBox.innerText = "Invalid username or password";
    }
    if (registered === "1") {
        errorBox.style.display = "block";
        errorBox.style.background = "#e8f5e9";
        errorBox.style.color = "#2e7d32";
        errorBox.style.borderLeft = "5px solid #2e7d32";
        errorBox.innerText = "Registration successful. Please login.";
    }
};

function showRegister() {
    document.getElementById("loginForm").classList.remove("active");
    document.getElementById("registerForm").classList.add("active");
}

function showLogin() {
    document.getElementById("registerForm").classList.remove("active");
    document.getElementById("loginForm").classList.add("active");
}

// function registerSuccess() {
//     document.getElementById("registerForm").classList.remove("active");
//     document.getElementById("loginForm").classList.add("active");
//     alert("Registered successfully! Please login.");
// }

function togglePassword(id, icon) {
    let field = document.getElementById(id);
    field.type = field.type === "password" ? "text" : "password";
}

// function loginValidate() {
//     let u = loginUser.value;
//     let p = loginPass.value;
//     if (u === "" || p === "") { loginError.innerText = "All fields are required"; return false; }
//     return true;
// }

// function registerValidate() {
//     let u = regUser.value, p = regPass.value, c = regConfirm.value;
//     if (u === "" || p === "" || c === "") { regError.innerText = "All fields are required"; return false; }
//     if (p !== c) { regError.innerText = "Passwords do not match"; return false; }
//     return true;
// }


function registerUser() {

    const username = document.getElementById("username").value.trim();
    const qualification = document.getElementById("qualification").value;
    const userId = document.getElementById("userId").value.trim();
    const pass = document.getElementById("regPass").value;
    const confirm = document.getElementById("regConfirm").value;
    const msg = document.getElementById("msg");

    if (!username || !qualification || !userId || !pass || !confirm) {
        msg.innerText = "All fields required";
        msg.style.color = "red";
        return false;
    }

    if (pass !== confirm) {
        msg.innerText = "Password mismatch";
        msg.style.color = "red";
        return false;
    }

    const now = new Date().toLocaleString();

    let users = JSON.parse(localStorage.getItem("users")) || [];

    if (users.some(u => u.userId === userId)) {
        msg.innerText = "User ID already exists";
        msg.style.color = "red";
        return false;
    }

    users.push({
        username,
        qualification,
        userId,
        password: pass,
        registerTime: now
    });

    localStorage.setItem("users", JSON.stringify(users));

    msg.innerText = "Registered successfully";
    msg.style.color = "green";

    setTimeout(() => {
        showLogin();
    }, 800);

    return false;
}
