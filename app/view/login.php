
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
        <div class="login_auth">
        <form action="/Fintrack/public/login.php" method="POST">

            <div class="input_field_area">
                <h1><b>Welcome back</b></h1>

                <br>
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
                >
                <br>

                <p>Password</p>
                <br>
                <input
                id="password"
                type="password"
                name="password"
                placeholder="********"
                autocomplete="current-password"
                required
                >
                <br>
                <input type="hidden" 
                name="csrf_token"
                value="<?= $_SESSION['csrf_token'] ?>">
                <label>
                    <input
                        type="checkbox"
                        name="remember_me"
                        value="1"
                    >
                    Remember me
                </label>
                
                <a href="forgot-password.php">Forget password?</a>
                <br>
                <button> Log in</button>
        </form>
                <br>
                <div class="login-divider">or</div>               
                <br>
                <button class="google"> 
                    <i class="fa-brands fa-google" rgb(255, 255, 255);"></i>
                    Google
                </button>
                <br>
                <br>

                <div>New to FinTrack ? <a href="/Fintrack/public/register.php">Create an account</a></div>
                

                <a href="dashboard.php">door</a>
                
            </div>
        </div>

    </main>
    
</body>
</html>