<?php
    require_once __DIR__ . '/../core/Session.php';
    Session::requireLogin();
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Dashboard">

    <title>Dashboard | FinTrack</title>

    <link rel="stylesheet" href="/Fintrack/public/assets/css/reset.css">
    <link rel="stylesheet" href="/Fintrack/public/assets/css/global.css">
    <link rel="stylesheet" href="/Fintrack/public/assets/css/common_css_layout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />


</head>
<body>
    <main>
        <div class="side_panel">

            <div class="view_list">
                <div class="intro_name">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                    <div>FinTrack.</div>
                </div>
                <br><br>

                <div class="active"><a href="/Fintrack/app/view/dashboard.php"><i class="fa-solid fa-house"></i> Home</a></div>
                <div><a href="/Fintrack/app/view/my_bank.php"><i class="fa-solid fa-building-columns"></i> My banks</a></div>
                <div><a href="/Fintrack/app/view/transaction_history.php"><i class="fa-solid fa-receipt"></i>Transaction History</a></div>
                <div><a href="/Fintrack/app/view/payment_history.php"><i class="fa-solid fa-arrow-up-from-bracket"></i> Payment Transfer</a></div>
                <div><a href="/Fintrack/app/view/connect_bank.php"> <i class="fa-solid fa-credit-card"></i> Connect Bank</a></div>
                <div><a href="/Fintrack/app/view/report.php"> <i class="fa-solid fa-file-invoice-dollar"></i> Report</a></div>
            </div>
            <div class="user_profile">
                <div><i class="fa-solid fa-user"></i></div>
                <a href="/Fintrack/app/view/user_profile.php">User profile</a>
                <form action="/Fintrack/public/logout.php" method="post">
                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ??= bin2hex(random_bytes(32)), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" aria-label="Log out">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="main_content">
        </div>


    </main>

</body>
</html>
