<?php
session_start();
require_once "csrf.php";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in</title>
<style>
  :root { --bg:#fff; --ink:#17233b; --muted:#5d677a; --line:#cfd5e0; --accent:#2747d9; --error:#b3261e; --page:#f1f3f8; color-scheme: light; }
  @media (prefers-color-scheme: dark) {
    :root { --bg:#121826; --ink:#eef1f8; --muted:#a7b0c2; --line:#38415a; --accent:#8fa5ff; --error:#ffaaa3; --page:#0b101b; color-scheme: dark; }
  }
  * { box-sizing: border-box; }
  body { margin:0; min-height:100vh; display:grid; place-items:center; padding:64px 28px;
         background:var(--page); color:var(--ink); font:16px/1.6 system-ui, sans-serif; }
  main { width:100%; max-width:480px; padding:56px; background:var(--bg); border:1px solid var(--line); border-radius:8px; }
  @media (max-width:520px) { body { padding:24px 12px; } main { padding:32px 24px; } }
  .error {
    color: #dc2626;
    background: #fee2e2;
    padding: 10px;
    border-radius: 8px;
}

.success {
    color: #15803d;
    background: #dcfce7;
    padding: 10px;
    border-radius: 8px;
}
  .row { display:flex; justify-content:space-between; align-items:end; }
  .link { width:auto; height:auto; padding:0; margin-bottom:8px; background:none; border:0; color:var(--accent); }
  .check { display:flex; align-items:center; gap:12px; }
  .check input { width:20px; height:20px; }
  h1 { font-size:2.25rem; line-height:1.2; letter-spacing:-.02em; margin:0 0 12px; }
  p { margin:0; color:var(--muted); }
  #google { margin:32px 0 24px; }
  button, input { font:inherit; width:100%; height:52px; border-radius:8px; }
  button { cursor:pointer; font-weight:600; }
  .outline { background:transparent; color:var(--ink); border:1px solid var(--line); }
  .primary { background:var(--accent); color:var(--bg); border:0; margin-top:32px; width:auto; padding:0 32px; border-radius:99px; }
  .or { text-align:center; margin-bottom:0; }
  label { display:block; margin:24px 0 8px; font-weight:600; }
  input { padding:0 14px; background:transparent; color:var(--ink); border:1px solid var(--line); }
  :focus-visible { outline:3px solid var(--accent); outline-offset:2px; }
  #message { min-height:1.6em; margin-top:24px; }
  #message.error { color:var(--error); }
  footer { margin-top:16px; color:var(--muted); }
  a { color:var(--accent); }
</style>
</head>
<body>
<main>
  <h1>Log in</h1>
  <p>Need an account? <a href="register_form.php">Create an account</a></p>

  <div id="google"></div>
<p class="or">or</p>

  <?php
if (isset($_SESSION["success"])) {
    echo '<p class="success">' .
        htmlspecialchars($_SESSION["success"]) .
        '</p>';
    unset($_SESSION["success"]);
}
?>

<?php
if (isset($_SESSION["error"])) {
    echo '<p class="error">' .
        htmlspecialchars($_SESSION["error"]) .
        '</p>';
    unset($_SESSION["error"]);
}
?>



<!-- Connecting page with PHP -->

  <form id="form" action="login.php" method="POST" novalidate>

    <input
    type="hidden"
    name="csrf_token"
    value="<?php echo htmlspecialchars(generateCsrfToken()); ?>"
>

    <label for="email">Username or email</label>
    <input
        id="email"
        name="username"
        type="text"
        autocomplete="username"
        required
    >

    <div class="row">
        <label for="password">Password</label>
        <button type="button" class="link" id="toggle"
                aria-controls="password">Show</button>
    </div>

    <input
        id="password"
        name="password"
        type="password"
        autocomplete="current-password"
        required
    >

    <label class="check">
        <input type="checkbox" name="remember">
        Keep me logged in
    </label>

    <button class="primary" type="submit">Log in</button>

</form>
  <p id="message" role="status"></p>

  <footer>
    <p><a href="#">Forgot username?</a> &nbsp; <a href="forgot_password.php">Forgot password?</a></p>
    <p><a href="#">Can’t log in?</a></p>
  </footer>
</main>

<script>
  // Paste your OAuth client ID from Google Cloud Console here
  const GOOGLE_CLIENT_ID = "1077166039217-vi79v8c8fflbedn8cmc56gf58rsih7k7.apps.googleusercontent.com";

  const $ = id => document.getElementById(id);

  function show(text, isError) {
    $("message").textContent = text;
    $("message").className = isError ? "error" : "";
  }


function onGoogleSignIn(response) {
    const form = document.createElement("form");

    form.method = "POST";
    form.action = "google_login.php";

    const input = document.createElement("input");

    input.type = "hidden";
    input.name = "credential";
    input.value = response.credential;

    form.appendChild(input);
    document.body.appendChild(form);

    form.submit();
}


  if (GOOGLE_CLIENT_ID) {
    const s = document.createElement("script");
    s.src = "https://accounts.google.com/gsi/client";
    s.onload = () => {
      google.accounts.id.initialize({ client_id: GOOGLE_CLIENT_ID, callback: onGoogleSignIn });
      $("google").innerHTML = "";
      google.accounts.id.renderButton($("google"),
        { theme: "outline", size: "large", width: $("google").offsetWidth, text: "signin_with" });
    };
    s.onerror = () => show("Couldn’t load Google sign-in. Check your connection.", true);
    document.head.appendChild(s);
  }


  $("toggle").addEventListener("click", () => {
    const hidden = $("password").type === "password";
    $("password").type = hidden ? "text" : "password";
    $("toggle").textContent = hidden ? "Hide" : "Show";
  });

  $("form").addEventListener("submit", e => {

    if (!$("email").value.trim()) {
        e.preventDefault();
        show("Enter your username or email.", true);
        return;
    }

    if (!$("password").value) {
        e.preventDefault();
        show("Enter your password.", true);
        return;
    }

});

</script>
</body>
</html>