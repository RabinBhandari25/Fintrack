
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Reset your password">

    <title>Reset your password | FinTrack</title>

    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body data-page="reset-your-password">

    <main class="auth-page">

        <div class="auth-hero">

            <div class="auth-brand">
                <span class="brand-mark">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-trending"></use>
                    </svg>
                </span>
                fintrack.
            </div>

            <div class="hero-copy">

                <div class="eyebrow" style="color:#dcd5ff;margin-bottom:12px">
                    YOUR MONEY, MADE SIMPLE
                </div>

                <h2>A clearer picture of your money, all in one place.</h2>

                <p>
                    Track everyday spending, organize financial accounts, and explore investments in one beautifully simple space.
                </p>

                <div class="auth-mock">

                    <div class="between">
                        <span class="mini-label">Your net worth</span>
                        <span class="pill success">↑ 8.4%</span>
                    </div>

                    <div class="mini-number">$46,452.15</div>

                    <div class="mock-bars">
                        <b style="--h:39%"></b>
                        <b style="--h:52%"></b>
                        <b style="--h:46%"></b>
                        <b style="--h:61%"></b>
                        <b style="--h:55%"></b>
                        <b style="--h:72%"></b>
                        <b style="--h:65%"></b>
                        <b style="--h:79%"></b>
                        <b style="--h:76%"></b>
                        <b style="--h:90%"></b>
                    </div>

                    <p class="small" style="color:var(--muted);margin-top:10px">
                        Illustrative overview · Not live financial data
                    </p>

                </div>

            </div>

            <div class="hero-foot">
                Built for financial clarity · COMP 3540 UI prototype
            </div>

        </div>

        <section class="auth-content">

            <div class="auth-topnote">
                Part 2 · Frontend preview
            </div>

            <div class="auth-content-inner">

                <h1>Reset your password</h1>

                <p class="intro">
                    Choose a new password to preview the reset experience.
                </p>

                <form class="auth-form" data-demo-form="reset">

                    <div class="field">

                        <label for="new-password">New password</label>

                        <div class="input-icon">

                            <span style="position:absolute;left:12px;top:12px;color:#99a1b3">
                                <svg class="icon sm" aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-lock"></use>
                                </svg>
                            </span>

                            <input
                                class="form-control"
                                id="new-password"
                                type="password"
                                name="new_password"
                                placeholder="Enter your password"
                                autocomplete="new-password"
                                required
                                minlength="8"
                                style="padding-right:45px"
                            >

                            <button
                                type="button"
                                class="icon-button"
                                data-toggle-password="new-password"
                                aria-label="Show password"
                            >
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-eye"></use>
                                </svg>
                            </button>

                        </div>

                    </div>

                    <div class="field">

                        <label for="confirm-password">Confirm new password</label>

                        <div class="input-icon">

                            <span style="position:absolute;left:12px;top:12px;color:#99a1b3">
                                <svg class="icon sm" aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-lock"></use>
                                </svg>
                            </span>

                            <input
                                class="form-control"
                                id="confirm-password"
                                type="password"
                                name="confirm_password"
                                placeholder="Enter your password"
                                autocomplete="new-password"
                                required
                                minlength="8"
                                style="padding-right:45px"
                            >

                            <button
                                type="button"
                                class="icon-button"
                                data-toggle-password="confirm-password"
                                aria-label="Show password"
                            >
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-eye"></use>
                                </svg>
                            </button>

                        </div>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary btn-lg btn-full"
                    >
                        <svg class="icon " aria-hidden="true">
                            <use href="../assets/icons/sprite.svg#i-check"></use>
                        </svg>
                        Reset password (demo)
                    </button>

                </form>

                <div class="auth-success" id="auth-success">
                    <strong>Password form validated</strong>
                    No password was changed. Real resets require a single-use, expiring token validated by PHP.
                </div>

                <a class="auth-back" href="login.php">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-arrow-right"></use>
                    </svg>
                    Back to sign in
                </a>

                <div class="auth-note">
                    <svg class="icon sm" aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-info"></use>
                    </svg>
                    This is a static academic demo. No password is sent, stored, or verified.
                </div>

            </div>

        </section>

    </main>

    <div class="toast hide" id="toast" role="status" aria-live="polite"></div>

    <script src="../assets/js/app.js" defer></script>

</body>
</html>
