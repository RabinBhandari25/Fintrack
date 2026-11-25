
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - My Accounts">

    <title>My Accounts | FinTrack</title>

    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
</head>

<body data-page="accounts">

    <div class="app-shell">

        <div class="sidebar-overlay" id="sidebar-overlay"></div>

        <aside class="sidebar" id="app-sidebar">

            <a href="dashboard.php" class="brand">
                <span class="brand-mark">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-trending"></use>
                    </svg>
                </span>
                fintrack<span style="color:var(--primary)">.</span>
            </a>

            <nav class="sidebar-nav" aria-label="Main navigation">

                <div class="nav-heading">OVERVIEW</div>

                <a class="nav-item " href="dashboard.php">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-grid"></use>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <div class="nav-heading">BANKING</div>

                <a class="nav-item active" href="accounts.php" aria-current="page">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-wallet"></use>
                    </svg>
                    <span>My Accounts</span>
                </a>

                <a class="nav-item " href="transactions.php">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-receipt"></use>
                    </svg>
                    <span>Transactions</span>
                </a>

                <a class="nav-item " href="transfers.php">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-transfer"></use>
                    </svg>
                    <span>Transfers</span>
                </a>

                <a class="nav-item " href="income-expenses.php">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-pie"></use>
                    </svg>
                    <span>Income & Expenses</span>
                </a>

                <div class="nav-heading">INVESTMENTS</div>

                <a class="nav-item " href="portfolio.php">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-trending"></use>
                    </svg>
                    <span>Portfolio</span>
                </a>

                <a class="nav-item " href="trading.php">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-candles"></use>
                    </svg>
                    <span>Paper Trading</span>
                </a>

                <div class="nav-heading">INSIGHTS</div>

                <a class="nav-item " href="reports.php">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-chart"></use>
                    </svg>
                    <span>Reports</span>
                </a>

                <div class="nav-heading">ACCOUNT</div>

                <a class="nav-item " href="profile.php">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-user"></use>
                    </svg>
                    <span>Profile</span>
                </a>

                <a class="nav-item " href="admin.php">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-shield"></use>
                    </svg>
                    <span>Admin (demo)</span>
                </a>

            </nav>

            <div class="sidebar-footer">

                <a href="login.php" class="nav-item">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-logout"></use>
                    </svg>
                    <span>Back to login</span>
                </a>

                <a href="profile.php" class="sidebar-user">
                    <span class="avatar">AM</span>
                    <span>
                        <span class="username">Alex Morgan</span>
                        <br>
                        <span class="userrole">Demo account</span>
                    </span>
                </a>

            </div>

        </aside>

        <div class="app-main">

            <header class="topbar">

                <div class="topbar-left">

                    <button
                        class="icon-button mobile-menu"
                        id="mobile-menu"
                        aria-label="Open navigation"
                        aria-expanded="false"
                    >
                        <svg class="icon " aria-hidden="true">
                            <use href="../assets/icons/sprite.svg#i-menu"></use>
                        </svg>
                    </button>

                    <div class="breadcrumb">
                        Workspace &nbsp;/&nbsp; <b>My Accounts</b>
                    </div>

                </div>

                <div class="topbar-right">

                    <label class="top-search">
                        <svg class="icon sm" aria-hidden="true">
                            <use href="../assets/icons/sprite.svg#i-search"></use>
                        </svg>

                        <input
                            type="search"
                            placeholder="Search FinTrack..."
                            data-global-search
                            aria-label="Search pages"
                        >
                    </label>

                    <button
                        class="icon-button"
                        aria-label="Notifications"
                        data-toast="Notifications are a visual demo for Part 2."
                    >
                        <svg class="icon " aria-hidden="true">
                            <use href="../assets/icons/sprite.svg#i-bell"></use>
                        </svg>
                    </button>

                    <a
                        href="profile.php"
                        aria-label="Open profile"
                        class="avatar top-avatar"
                    >AM</a>

                </div>

            </header>

            <main class="content">

                <div class="demo-banner">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-info"></use>
                    </svg>
                    UI prototype · Sample financial data only · No real funds, authentication, or live trades
                </div>

                <div class="page-head">

                    <div>
                        <h1>My Accounts</h1>
                        <p>All of your financial accounts in one organized view.</p>
                    </div>

                    <div class="page-actions">

                        <button
                            class="btn btn-primary"
                            type="button"
                            data-modal-open="add-account-modal"
                        >
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-plus"></use>
                            </svg>
                            Add account
                        </button>

                    </div>

                </div>

                <!-- Account Summary Cards -->
                <div class="grid four">

                    <div class="card stat-card">

                        <div class="stat-label">
                            Banking & cash
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-wallet"></use>
                            </svg>
                        </div>

                        <div class="stat-value">JUST changed this
                        </div>
                        <div class="stat-sub"> 2 accounts</div>

                    </div>

                    <div class="card stat-card">

                        <div class="stat-label">
                            Investments
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-trending"></use>
                            </svg>
                        </div>

                        <div class="stat-value">$22,430.40</div>
                        <div class="stat-sub"> 1 portfolio</div>

                    </div>

                    <div class="card stat-card">

                        <div class="stat-label">
                            Credit card debt
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-credit"></use>
                            </svg>
                        </div>

                        <div class="stat-value">−$1,248.80</div>
                        <div class="stat-sub"> 1 liability</div>

                    </div>

                    <div class="card stat-card">

                        <div class="stat-label">
                            Total net worth
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-pie"></use>
                            </svg>
                        </div>

                        <div class="stat-value">$46,452.15</div>
                        <div class="stat-sub"> Assets less liabilities</div>

                    </div>

                </div>

                <!-- Financial Accounts and Account Mix -->
                <div class="grid asym section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>All financial accounts</h2>
                                <p>Choose an account to see its activity</p>
                            </div>
                        </header>

                        <div class="stack" style="gap:12px">

                            <a href="account-details.php" class="account-tile">

                                <span class="account-icon mint">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-wallet"></use>
                                    </svg>
                                </span>

                                <span class="account-meta">
                                    <h3>Everyday Checking</h3>
                                    <p>Personal checking · Demo Bank ···· 2048</p>
                                </span>

                                <span class="account-total">
                                    $8,420.55
                                    <span>View account →</span>
                                </span>

                            </a>

                            <a href="account-details.php" class="account-tile">

                                <span class="account-icon blue">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-building"></use>
                                    </svg>
                                </span>

                                <span class="account-meta">
                                    <h3>High-Yield Savings</h3>
                                    <p>Savings · Demo Bank ···· 7781</p>
                                </span>

                                <span class="account-total">
                                    $16,850.00
                                    <span>View account →</span>
                                </span>

                            </a>
                            <a href="account-details.php" class="account-tile">

                                <span class="account-icon ">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-trending"></use>
                                    </svg>
                                </span>

                                <span class="account-meta">
                                    <h3>Investment Account</h3>
                                    <p>Brokerage · Paper portfolio ···· 9001</p>
                                </span>

                                <span class="account-total">
                                    $22,430.40
                                    <span>View account →</span>
                                </span>

                            </a>

                            <a href="account-details.php" class="account-tile">

                                <span class="account-icon red">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-credit"></use>
                                    </svg>
                                </span>

                                <span class="account-meta">
                                    <h3>Rewards Visa</h3>
                                    <p>Credit card · Demo Card ···· 4192</p>
                                </span>

                                <span class="account-total">
                                    −$1,248.80
                                    <span>View account →</span>
                                </span>

                            </a>

                        </div>

                    </section>

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Account mix</h2>
                                <p>Illustrative balances</p>
                            </div>
                        </header>

                        <div
                            class="donut"
                            style="background:conic-gradient(var(--primary) 0 47%,var(--teal) 47% 82%,var(--blue) 82% 97%,var(--danger) 97% 100%)"
                        >
                            <div class="donut-center">
                                <b>4</b>
                                <small>Accounts</small>
                            </div>
                        </div>

                        <div style="margin-top:23px">

                            <div class="info-row">
                                <span class="label">Checking</span>
                                <strong>$8,420.55</strong>
                            </div>

                            <div class="info-row">
                                <span class="label">Savings</span>
                                <strong>$16,850.00</strong>
                            </div>

                            <div class="info-row">
                                <span class="label">Investments</span>
                                <strong>$22,430.40</strong>
                            </div>

                            <div class="info-row">
                                <span class="label">Credit card</span>
                                <strong>−$1,248.80</strong>
                            </div>

                        </div>

                    </section>

                </div>

                <!-- Manage Accounts Section -->
                <div class="section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Manage your accounts</h2>
                                <p>Part 3 will store each account and its ledger relationship</p>
                            </div>
                        </header>

                        <div class="grid three">

                            <div class="feature-tile">

                                <svg class="icon lg" aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-plus"></use>
                                </svg>

                                <h3 style="margin-top:10px">
                                    Add a simulated account
                                </h3>

                                <p>
                                    Create a checking, savings, credit, or investment
                                    account in a future PHP version.
                                </p>

                                <div style="margin-top:12px">
                                    <button
                                        class="btn btn-secondary"
                                        type="button"
                                        data-modal-open="add-account-modal"
                                    >
                                        Preview form
                                    </button>
                                </div>

                            </div>

                            <div class="feature-tile">

                                <svg class="icon lg" aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-transfer"></use>
                                </svg>

                                <h3 style="margin-top:10px">Move funds</h3>

                                <p>
                                    Explore the transfer form; no balances are changed
                                    in this UI prototype.
                                </p>

                                <div style="margin-top:12px">
                                    <a class="btn btn-outline" href="transfers.php">
                                        Open transfers
                                    </a>
                                </div>

                            </div>

                            <div class="feature-tile">

                                <svg class="icon lg" aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-chart"></use>
                                </svg>

                                <h3 style="margin-top:10px">Financial insights</h3>

                                <p>
                                    See how account balances contribute to your
                                    overall financial picture.
                                </p>

                                <div style="margin-top:12px">
                                    <a class="btn btn-outline" href="reports.php">
                                        Explore reports
                                    </a>
                                </div>

                            </div>

                        </div>

                    </section>

                </div>

                <footer class="mini-footer">
                    © 2026 FinTrack · Academic UI prototype for COMP 3540 · All figures and names are sample data
                </footer>

            </main>

        </div>

    </div>

    <div
        class="toast hide"
        id="toast"
        role="status"
        aria-live="polite"
    ></div>

    <script src="../assets/js/app.js" defer></script>

</body>
</html>
