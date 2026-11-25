
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Dashboard">

    <title>Dashboard | FinTrack</title>

    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
</head>

<body data-page="dashboard">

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

                <a class="nav-item active" href="dashboard.php" aria-current="page">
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
                        Workspace &nbsp;/&nbsp; <b>Dashboard</b>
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
                        <h1>Dashboard</h1>
                        <p>Good evening, Alex. Here’s your financial snapshot for November 2026.</p>
                    </div>

                    <div class="page-actions">
                        <button class="btn btn-primary" type="button" data-modal-open="add-account-modal">
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-plus"></use>
                            </svg>
                            Add account
                        </button>
                    </div>

                </div>

                <div class="grid four">

                    <div class="card stat-card">
                        <div class="stat-label">
                            Net worth
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-trending"></use>
                            </svg>
                        </div>
                        <div class="stat-value">$46,452.15</div>
                        <div class="stat-sub">
                            <span class="delta">↑ 8.4%</span> vs. last month
                        </div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-label">
                            Total assets
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-wallet"></use>
                            </svg>
                        </div>
                        <div class="stat-value">$47,700.95</div>
                        <div class="stat-sub"> Across 3 asset accounts</div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-label">
                            Monthly income
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-arrow-down"></use>
                            </svg>
                        </div>
                        <div class="stat-value">$5,480.00</div>
                        <div class="stat-sub">
                            <span class="delta">↑ 4.2%</span> November 2026
                        </div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-label">
                            Monthly spending
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-arrow-up"></use>
                            </svg>
                        </div>
                        <div class="stat-value">$3,175.00</div>
                        <div class="stat-sub">
                            <span class="delta negative">↑ 2.1%</span> November 2026
                        </div>
                    </div>

                </div>

                <div class="grid asym section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Net worth over time</h2>
                                <p>Total assets minus liabilities</p>
                            </div>
                            <span class="pill purple">Last 6 months</span>
                        </header>

                        <div class="between" style="margin-bottom:5px">
                            <div>
                                <div class="stat-value" style="font-size:28px;margin:0">$46,452.15</div>
                                <span class="small text-positive fw-700">+$3,590.32 this period</span>
                            </div>
                        </div>

                        <svg
                            role="img"
                            aria-label="Illustrative financial trend from June to November"
                            viewBox="0 0 720 185"
                            class="chart-area"
                            preserveAspectRatio="xMidYMid meet"
                        >
                            <defs>
                                <linearGradient id="areaFill" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0" stop-color="#6858de" stop-opacity=".17"/>
                                    <stop offset="1" stop-color="#6858de" stop-opacity="0"/>
                                </linearGradient>
                            </defs>

                            <path d="M28 20 H690" stroke="#edf0f6" stroke-width="1" stroke-dasharray="4 6"/>
                            <path d="M28 64.33333333333334 H690" stroke="#edf0f6" stroke-width="1" stroke-dasharray="4 6"/>
                            <path d="M28 108.66666666666667 H690" stroke="#edf0f6" stroke-width="1" stroke-dasharray="4 6"/>
                            <path d="M28 153 H690" stroke="#edf0f6" stroke-width="1" stroke-dasharray="4 6"/>

                            <path
                                d="M28.0,103.8 L88.2,95.8 L148.4,99.8 L208.5,77.2 L268.7,82.5 L328.9,67.9 L389.1,70.5 L449.3,58.6 L509.5,63.9 L569.6,49.3 L629.8,54.6 L690.0,36.0 L690,153 L28,153 Z"
                                fill="url(#areaFill)"
                            />

                            <path
                                d="M28.0,103.8 L88.2,95.8 L148.4,99.8 L208.5,77.2 L268.7,82.5 L328.9,67.9 L389.1,70.5 L449.3,58.6 L509.5,63.9 L569.6,49.3 L629.8,54.6 L690.0,36.0"
                                fill="none"
                                stroke="#6858de"
                                stroke-width="3.4"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                            <circle cx="690.0" cy="36.0" r="5" fill="#6858de" stroke="white" stroke-width="3"/>

                            <text x="28.0" y="180" fill="#9ca5b5" font-size="11" text-anchor="middle">Jun</text>
                            <text x="160.4" y="180" fill="#9ca5b5" font-size="11" text-anchor="middle">Jul</text>
                            <text x="292.8" y="180" fill="#9ca5b5" font-size="11" text-anchor="middle">Aug</text>
                            <text x="425.2" y="180" fill="#9ca5b5" font-size="11" text-anchor="middle">Sep</text>
                            <text x="557.6" y="180" fill="#9ca5b5" font-size="11" text-anchor="middle">Oct</text>
                            <text x="690.0" y="180" fill="#9ca5b5" font-size="11" text-anchor="middle">Nov</text>

                        </svg>

                    </section>

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Spending snapshot</h2>
                                <p>November spending by category</p>
                            </div>
                        </header>

                        <div class="donut">
                            <div class="donut-center">
                                <b>$3,175</b>
                                <small>Total spent</small>
                            </div>
                        </div>

                        <div style="margin-top:22px" class="asset-list">

                            <div class="between small">
                                <span><i class="legend-dot"></i>Housing</span>
                                <b>$1,450</b>
                            </div>

                            <div class="between small">
                                <span><i class="legend-dot mint"></i>Groceries</span>
                                <b>$610</b>
                            </div>

                            <div class="between small">
                                <span><i class="legend-dot blue"></i>Transport & dining</span>
                                <b>$472</b>
                            </div>

                            <div class="between small">
                                <span><i class="legend-dot amber"></i>Other</span>
                                <b>$643</b>
                            </div>

                        </div>

                    </section>

                </div>

                <div class="grid asym section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Your accounts</h2>
                                <p>All balances are simulated</p>
                            </div>
                            <a href="accounts.php" class="text-link">
                                View all
                                <svg class="icon sm" aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-arrow-right"></use>
                                </svg>
                            </a>
                        </header>

                        <div class="stack" style="gap:10px">

                            <a href="account-details.php" class="account-tile">
                                <span class="account-icon mint">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-wallet"></use>
                                    </svg>
                                </span>
                                <span class="account-meta">
                                    <h3>Everyday Checking</h3>
                                    <p>Bank account ···· 2048</p>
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
                                    <p>Savings ···· 7781</p>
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
                                    <p>Portfolio ···· 9001</p>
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
                                    <p>Credit card ···· 4192</p>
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
                                <h2>Spending plan</h2>
                                <p>Estimated availability this month</p>
                            </div>
                            <a href="income-expenses.php" class="text-link">View plan</a>
                        </header>

                        <div class="small muted">Available to spend</div>

                        <div class="stat-value" style="font-size:34px;margin:5px 0">
                            $2,305.00
                        </div>

                        <div class="progress" style="height:12px;margin:20px 0 10px">
                            <div class="progress-fill mint" style="width:58%"></div>
                        </div>

                        <div class="between small muted">
                            <span>$3,175 spent</span>
                            <span>$5,480 income</span>
                        </div>

                        <div class="horizontal-rule"></div>

                        <div class="between" style="padding:10px 0">
                            <div class="align-center">
                                <span class="table-icon mint">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-dollar"></use>
                                    </svg>
                                </span>
                                <div>
                                    <div class="item-title">Payday</div>
                                    <div class="item-sub">Upcoming · Nov 27</div>
                                </div>
                            </div>
                            <strong class="nowrap">+$2,740.00</strong>
                        </div>

                        <div class="between" style="padding:10px 0">
                            <div class="align-center">
                                <span class="table-icon blue">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-receipt"></use>
                                    </svg>
                                </span>
                                <div>
                                    <div class="item-title">Internet bill</div>
                                    <div class="item-sub">Upcoming · Nov 20</div>
                                </div>
                            </div>
                            <strong class="nowrap">−$69.99</strong>
                        </div>

                        <div style="margin-top:10px">
                            <a class="btn btn-secondary" href="income-expenses.php">
                                Manage spending
                            </a>
                        </div>

                    </section>

                </div>

                <div class="section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Recent transactions</h2>
                                <p>Your latest financial activity</p>
                            </div>
                            <a class="text-link" href="transactions.php">
                                View all transactions →
                            </a>
                        </header>

                        <div class="table-wrap">

                            <table class="table">

                                <thead>
                                    <tr>
                                        <th>Transaction</th>
                                        <th>Date</th>
                                        <th>Account</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr
                                        data-filter-row
                                        data-search="fresh market groceries everyday checking nov 14, 2026"
                                        data-category="groceries"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon mint">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-wallet"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">Fresh Market</div>
                                                    <div class="item-sub">Groceries</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Nov 14, 2026</td>
                                        <td>Everyday Checking</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount ">−$86.47</td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="acme payroll salary everyday checking nov 13, 2026"
                                        data-category="salary"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon mint">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-arrow-down"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">Acme Payroll</div>
                                                    <div class="item-sub">Salary</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Nov 13, 2026</td>
                                        <td>Everyday Checking</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount text-positive">+$2,740.00</td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="monthly rent housing everyday checking nov 12, 2026"
                                        data-category="housing"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon blue">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-building"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">Monthly Rent</div>
                                                    <div class="item-sub">Housing</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Nov 12, 2026</td>
                                        <td>Everyday Checking</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount ">−$1,450.00</td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="streamflix subscriptions rewards visa nov 10, 2026"
                                        data-category="subscriptions"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon amber">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-receipt"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">StreamFlix</div>
                                                    <div class="item-sub">Subscriptions</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Nov 10, 2026</td>
                                        <td>Rewards Visa</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount ">−$16.99</td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="savings transfer transfer everyday checking nov 08, 2026"
                                        data-category="transfer"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon blue">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-transfer"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">Savings Transfer</div>
                                                    <div class="item-sub">Transfer</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Nov 08, 2026</td>
                                        <td>Everyday Checking</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount ">−$500.00</td>
                                    </tr>

                                </tbody>

                            </table>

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
