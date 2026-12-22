<?php
session_start();
require_once "csrf.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Account</title>

<style>
:root {
    --bg: #fff;
    --ink: #17233b;
    --muted: #5d677a;
    --line: #cfd5e0;
    --accent: #2747d9;
    --error: #b3261e;
    --page: #f1f3f8;
    color-scheme: light;
}

@media (prefers-color-scheme: dark) {
    :root {
        --bg: #121826;
        --ink: #eef1f8;
        --muted: #a7b0c2;
        --line: #38415a;
        --accent: #8fa5ff;
        --error: #ffaaa3;
        --page: #0b101b;
        color-scheme: dark;
    }
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 40px 20px;
    background: var(--page);
    color: var(--ink);
    font: 16px/1.6 system-ui, sans-serif;
}

main {
    width: 100%;
    max-width: 480px;
    padding: 48px;
    background: var(--bg);
    border: 1px solid var(--line);
    border-radius: 8px;
}

h1 {
    font-size: 2.25rem;
    line-height: 1.2;
    margin: 0 0 12px;
}

p {
    color: var(--muted);
    margin: 0;
}

label {
    display: block;
    margin: 20px 0 8px;
    font-weight: 600;
}

input {
    width: 100%;
    height: 52px;
    padding: 0 14px;
    font: inherit;
    border: 1px solid var(--line);
    border-radius: 8px;
    background: transparent;
    color: var(--ink);
}

button {
    cursor: pointer;
    font: inherit;
    font-weight: 600;
}

.primary {
    width: 100%;
    height: 52px;
    margin-top: 28px;
    background: var(--accent);
    color: var(--bg);
    border: 0;
    border-radius: 99px;
}

#message {
    margin-top: 16px;
    min-height: 1.6em;
}

.error {
    color: var(--error);
}

#message.error {
    color: var(--error);
}

a {
    color: var(--accent);
}

:focus-visible {
    outline: 3px solid var(--accent);
    outline-offset: 2px;
}

@media (max-width: 520px) {
    main {
        padding: 32px 24px;
    }
}
</style>
</head>

<body>

<main>

    <h1>Create account</h1>

    <p>Already have an account?
        <a href="index.php">Log in</a>
    </p>


    <?php
if (isset($_SESSION["error"])) {
    echo '<p class="error">' .
        htmlspecialchars($_SESSION["error"]) .
        '</p>';
    unset($_SESSION["error"]);
}
?>

    <form id="registerForm" action="register.php" method="POST">
        <input
    type="hidden"
    name="csrf_token"
    value="<?php echo htmlspecialchars(generateCsrfToken()); ?>"
>

        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            autocomplete="username"
            required
        >

        <label for="email">Email address</label>
        <input
            type="email"
            id="email"
            name="email"
            autocomplete="email"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            autocomplete="new-password"
            minlength="8"
            required
        >

        <label for="confirmPassword">Confirm password</label>
        <input
        type="password"
        id="confirmPassword"
        name="confirm_password"
        autocomplete="new-password"
        required
        >

        <button class="primary" type="submit">
            Create account
        </button>

    </form>

    <p id="message" role="status"></p>

</main>

<script>

const form = document.getElementById("registerForm");

form.addEventListener("submit", function(e) {

    const password = document.getElementById("password").value;
    const confirmPassword =
        document.getElementById("confirmPassword").value;

    if (password !== confirmPassword) {
        e.preventDefault();

        document.getElementById("message").textContent =
            "Passwords do not match.";

        document.getElementById("message").className = "error";
    }

});

</script>

</body>
</html>