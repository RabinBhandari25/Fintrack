
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Welcome back">

    <title>Welcome back | FinTrack</title>

    <link rel="stylesheet" href="/Fintrack/public/assets/css/reset.css">
    <link rel="stylesheet" href="/Fintrack/public/assets/css/login.css">
    <link rel="stylesheet" href="/Fintrack/public/assets/css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
    <main>

        <!-- left side of login page -->
        <div class="login_intro">
            <div class="intro_name">
                <i class="fa-solid fa-hand-holding-dollar"></i>
                <div>FinTrack.</div>
            </div>

            <div class="intro_detail">
                <p>YOUR MONEY, MADE SIMPLE</p>
                <h1>A clearer picture of your money.</h1>
                <p>Track everyday spending, organize financial accounts, and explore investment in one beautifully simple place.</p>
                <div class="credit_card">
                    <div class="card_info">
                        Your net worth
                        <div><i class="fa-solid fa-arrow-up"></i> 4.5%</div>
                    </div>
                    <br>
                    <div class="card_amount">$61,169.15</div>
                    <br>
                    <div class="mock-bars">
                        <b style="--h:39%"></b>
                        <b style="--h:52%"></b>
                        <b style="--h:61%"></b>
                        <b style="--h:55%"></b>
                        <b style="--h:72%"></b>
                        <b style="--h:65%"></b>
                        <b style="--h:79%"></b>
                        <b style="--h:76%"></b>
                        <b style="--h:90%"></b>
                    </div>
                    <br>
                    <div></div>
                </div>
            </div>
            <div>
                Built for financial clarity.
            </div>

        </div>
        <!-- opt verify panel -->
        <div class="login_auth">
            <div class="input_field_area">
                <div id="registration_dialog">
                    <?php if (!empty($_SESSION['otp_error_message'])): ?>                    <div role="alert">
                        <p class="error_registration">
                            <?= htmlspecialchars(
                            $_SESSION['otp_error_message'],
                            ENT_QUOTES,
                            'UTF-8'
                            ) ?>
                    <?php endif; ?>
                </div>
                <form action="/Fintrack/public/otp_verify.php" method="POST">
                    <h1><b>Verify your email </b></h1>
                    <br>
                    <p>A 6 digit opt has been sent to your email address.</p>
                    <br>
                    <input 
                    type="text"
                    id="entered_otp"
                    name="entered_otp"
                    placeholder="Enter the OTP"
                    >
                    <br>
                    <br>
                    <button type="submit">Submit</button>
                    <br>
                </form>
            </div>
            <a href="/Fintrack/public/otp_verify.php">Resend the opt.</a>
        </div>

    </main>
    
</body>
</html>