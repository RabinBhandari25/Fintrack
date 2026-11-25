
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Income &amp; Expenses">

    <title>Income &amp; Expenses | FinTrack</title>

    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
</head>

<body data-page="income-expenses">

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

                <a class="nav-item " href="accounts.php">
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

                <a class="nav-item active" href="income-expenses.php" aria-current="page">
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
                        Workspace &nbsp;/&nbsp; <b>Income &amp; Expenses</b>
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

                    <a href="profile.php" aria-label="Open profile" class="avatar top-avatar">AM</a>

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
                        <h1>Income & Expenses</h1>
                        <p>Understand where your income goes and how much you can save.</p>
                    </div>

                    <div class="page-actions">
                        <button
                            class="btn btn-primary"
                            type="button"
                            data-toast="Expense recording will connect to MySQL in Part 3."
                        >
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-plus"></use>
                            </svg>
                            Add expense
                        </button>
                    </div>

                </div>

                <div class="grid four">

                    <div class="card stat-card">
                        <div class="stat-label">
                            Monthly income
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-arrow-down"></use>
                            </svg>
                        </div>
                        <div class="stat-value">$5,480.00</div>
                        <div class="stat-sub"> November 2026</div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-label">
                            Monthly expenses
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-arrow-up"></use>
                            </svg>
                        </div>
                        <div class="stat-value">$3,175.00</div>
                        <div class="stat-sub"> November 2026</div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-label">
                            Available to spend
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-wallet"></use>
                            </svg>
                        </div>
                        <div class="stat-value">$2,305.00</div>
                        <div class="stat-sub"> After expenses</div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-label">
                            Savings rate
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-target"></use>
                            </svg>
                        </div>
                        <div class="stat-value">42.1%</div>
                        <div class="stat-sub"> Illustrative this month</div>
                    </div>

                </div>

                <div class="grid asym section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Monthly cash flow</h2>
                                <p>Income compared to expenses</p>
                            </div>
                        </header>

                        <div class="chart-bars" aria-label="Illustrative income and expenses by month">

                            <div class="chart-bar-group">
                                <div class="chart-bar" style="--h:64%"></div>
                                <div class="chart-bar secondary" style="--h:40%"></div>
                                <label>Jun</label>
                            </div>

                            <div class="chart-bar-group">
                                <div class="chart-bar" style="--h:72%"></div>
                                <div class="chart-bar secondary" style="--h:54%"></div>
                                <label>Jul</label>
                            </div>

                            <div class="chart-bar-group">
                                <div class="chart-bar" style="--h:70%"></div>
                                <div class="chart-bar secondary" style="--h:45%"></div>
                                <label>Aug</label>
                            </div>

                            <div class="chart-bar-group">
                                <div class="chart-bar" style="--h:84%"></div>
                                <div class="chart-bar secondary" style="--h:63%"></div>
                                <label>Sep</label>
                            </div>

                            <div class="chart-bar-group">
                                <div class="chart-bar" style="--h:80%"></div>
                                <div class="chart-bar secondary" style="--h:51%"></div>
                                <label>Oct</label>
                            </div>

                            <div class="chart-bar-group">
                                <div class="chart-bar" style="--h:89%"></div>
                                <div class="chart-bar secondary" style="--h:56%"></div>
                                <label>Nov</label>
                            </div>

                        </div>

                        <div style="height:27px"></div>

                        <div class="chart-caption">
                            <span><i class="legend-dot"></i>Income</span>
                            <span><i class="legend-dot mint"></i>Expenses</span>
                        </div>

                    </section>

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Spending plan</h2>
                                <p>Your money at a glance</p>
                            </div>
                        </header>

                        <div
                            class="donut"
                            style="background:conic-gradient(var(--teal) 0 42%,var(--primary) 42% 75%,#f6bc6e 75% 100%)"
                        >
                            <div class="donut-center">
                                <b>$2,305</b>
                                <small>Remaining</small>
                            </div>
                        </div>

                        <div style="margin-top:20px">

                            <div class="info-row">
                                <span class="label">Income this month</span>
                                <strong>$5,480.00</strong>
                            </div>

                            <div class="info-row">
                                <span class="label">Spent so far</span>
                                <strong>$3,175.00</strong>
                            </div>

                            <div class="info-row">
                                <span class="label">Available</span>
                                <strong>$2,305.00</strong>
                            </div>

                        </div>

                    </section>

                </div>

                <div class="grid asym section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Planned spending</h2>
                                <p>Illustrative category targets</p>
                            </div>
                        </header>

                        <div class="budget-row">

                            <div class="bar-label">
                                <strong>Housing</strong>
                                <span class="muted">$1,450.00 of $1,500.00</span>
                            </div>

                            <div class="progress">
                                <div class="progress-fill " style="width:97%"></div>
                            </div>

                            <div class="small muted" style="margin-top:6px">
                                $50.00 remaining
                            </div>

                        </div>

                        <div class="budget-row">

                            <div class="bar-label">
                                <strong>Groceries</strong>
                                <span class="muted">$610.00 of $800.00</span>
                            </div>

                            <div class="progress">
                                <div class="progress-fill mint" style="width:76%"></div>
                            </div>

                            <div class="small muted" style="margin-top:6px">
                                $190.00 remaining
                            </div>

                        </div>

                        <div class="budget-row">

                            <div class="bar-label">
                                <strong>Transportation</strong>
                                <span class="muted">$282.00 of $400.00</span>
                            </div>

                            <div class="progress">
                                <div class="progress-fill blue" style="width:70%"></div>
                            </div>

                            <div class="small muted" style="margin-top:6px">
                                $118.00 remaining
                            </div>

                        </div>

                        <div class="budget-row">

                            <div class="bar-label">
                                <strong>Dining & coffee</strong>
                                <span class="muted">$190.00 of $300.00</span>
                            </div>

                            <div class="progress">
                                <div class="progress-fill amber" style="width:63%"></div>
                            </div>

                            <div class="small muted" style="margin-top:6px">
                                $110.00 remaining
                            </div>

                        </div>

                        <div class="budget-row">

                            <div class="bar-label">
                                <strong>Subscriptions</strong>
                                <span class="muted">$118.00 of $150.00</span>
                            </div>

                            <div class="progress">
                                <div class="progress-fill red" style="width:79%"></div>
                            </div>

                            <div class="small muted" style="margin-top:6px">
                                $32.00 remaining
                            </div>

                        </div>

                    </section>

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Income sources</h2>
                                <p>November earnings</p>
                            </div>
                        </header>

                        <div class="between" style="padding:10px 0">

                            <div class="align-center">

                                <span class="table-icon mint">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-dollar"></use>
                                    </svg>
                                </span>

                                <div>
                                    <div class="item-title">Acme Payroll</div>
                                    <div class="item-sub">Primary employment</div>
                                </div>

                            </div>

                            <strong class="nowrap">+$4,980.00</strong>

                        </div>

                        <div class="between" style="padding:10px 0">

                            <div class="align-center">

                                <span class="table-icon blue">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-trending"></use>
                                    </svg>
                                </span>

                                <div>
                                    <div class="item-title">Design Freelance</div>
                                    <div class="item-sub">Side project</div>
                                </div>

                            </div>

                            <strong class="nowrap">+$500.00</strong>

                        </div>

                        <div class="horizontal-rule"></div>

                        <header class="card-head">
                            <div>
                                <h2>Helpful links</h2>
                            </div>
                        </header>

                        <div class="stack" style="gap:10px">

                            <a class="btn btn-outline" href="transactions.php">
                                See all transactions
                            </a>

                            <a class="btn btn-secondary" href="reports.php">
                                Open financial reports
                            </a>

                        </div>

                    </section>

                </div>

                <footer class="mini-footer">
                    © 2026 FinTrack · Academic UI prototype for COMP 3540 · All figures and names are sample data
                </footer>

            </main>

        </div>

    </div>

    <div class="toast hide" id="toast" role="status" aria-live="polite"></div>

    <script src="../assets/js/app.js" defer></script>

</body>
</html>
