<?php
require_once "auth.php";
?>
<?php


require "db.php";

// Check whether user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Retrieve logged-in user's information
$sql = "SELECT username, email, created_at
        FROM users
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// If user doesn't exist anymore, end the session
if (!$user) {
    $_SESSION = [];
    session_destroy();

    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>My Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f3f8;
            color: #17233b;
        }

        header {
            background: #2747d9;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        .logout {
            background: white;
            color: #2747d9;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        main {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .profile-row {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .profile-row:last-child {
            border-bottom: none;
        }

        .label {
            color: #5d677a;
            font-size: 14px;
        }

        .value {
            font-weight: bold;
            margin-top: 5px;
        }
    </style>

</head>

<body>

<header>
    <h2>My Dashboard</h2>

    <a href="logout.php" class="logout">Logout</a>
</header>

<main>

    <div class="welcome">
        <h1>
            Welcome, <?php echo htmlspecialchars($user['username']); ?>!
        </h1>

        <p>Here's an overview of your account.</p>
    </div>

    <div class="card">

        <h2>Profile Information</h2>

        <div class="profile-row">
            <div class="label">Username</div>

            <div class="value">
                <?php echo htmlspecialchars($user['username']); ?>
            </div>
        </div>

        <div class="profile-row">
            <div class="label">Email Address</div>

            <div class="value">
                <?php echo htmlspecialchars($user['email']); ?>
            </div>
        </div>

        <div class="profile-row">
            <div class="label">Account Created</div>

            <div class="value">
                <?php echo htmlspecialchars($user['created_at']); ?>
            </div>
        </div>

    </div>

    <div class="card">

        <h2>Account Settings</h2>

        <p>Manage your account and personal information.</p>

    </div>

</main>

</body>
</html>
