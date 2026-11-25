
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Create an account">

    <title>Create an account | FinTrack</title>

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

        <!-- right side registration -->
        <div class="login_auth">

        <div id="registration_dialog">
            <?php if ($success): ?>
                <p class="success_registration" role="status">
                    Account created successfully!
                </p>
            <?php endif; ?>

            <?php if ($errors !== []): ?>
                <div role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p class="error_registration">
                            <?= htmlspecialchars(
                                $error,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
            <div class="input_field_area">
            <form action="register.php" method="POST"> 
                <h1><b>Create Account</b></h1>
                <p>Get started with clear view of your financial world.</p>

                <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(
                    $_SESSION['csrf_token'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>">

                <br> <br>
                <div class="input_same_line">
                    <div>
                        <p>First name</p>
                        <br>
                        <input
                        id="first_name"
                        name="first_name"
                        type="text"
                        placeholder="Jensen"
                        value="<?= htmlspecialchars(
                        $old['first_name'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                        ) ?>"
                        required
                        >
                    </div>
                    <div>
                        <p>Last name</p>
                        <br>
                        <input
                        id="last_name"
                        type="text"
                        name="last_name"
                        placeholder="Huang"
                        value="<?= htmlspecialchars(
                        $old['last_name'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                         ) ?>"
                        required
                        >
                    </div>
                </div>
                
                <br>
                <p>Email address</p>
                <br>
                <input
                id="email"
                name="email"
                type="email"
                placeholder="your@mail.com"
                required
                autocomplete="email"
                value="<?= htmlspecialchars(
                $old['email'] ?? '',
                ENT_QUOTES,
                'UTF-8'
                 ) ?>"
                >
                <br>
                <div class="login-divider"></div> 
                <br>

                <p>Create password</p>
                <br>
                <input
                id="password"
                type="password"
                name="password"
                placeholder="********"

                required
                >
                <br>
                <br>
                <p>Confirm password</p>
                <br>
                <input
                id="confirm_password"
                type="password"
                name="confirm_password"
                placeholder="********"

                required
                >
                <br>
                <br>
                <button>
                    <i class="fa-regular fa-circle-user"></i>
                    Create account
                </button>
                <br>

                <div>Already have an account ? <a href="/Fintrack/app/view/login.php">Sign In</a></div>
                </form>
            </div>
        </div>
</main>

</body>
</html>
