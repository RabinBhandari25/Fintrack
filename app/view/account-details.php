
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Account Details">

    <title>Account Details | FinTrack</title>

    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
</head>

<body data-page="account-details">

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

                <a class="nav-item active" href="accounts.php">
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
                        Workspace &nbsp;/&nbsp; <b>Account Details</b>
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
                        <h1>Account Details</h1>
                        <p>Everyday Checking · Demo Bank · Account ending in 2048.</p>
                    </div>

                    <div class="page-actions">
                        <a class="btn btn-outline" href="accounts.php">
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-arrow-right"></use>
                            </svg>
                            Back to accounts
                        </a>
                    </div>

                </div>

                <!-- Account Statistics -->
                <div class="grid three">

                    <div class="card stat-card">
                        <div class="stat-label">
                            Current balance
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-wallet"></use>
                            </svg>
                        </div>
                        <div class="stat-value">$8,420.55</div>
                        <div class="stat-sub"> Everyday Checking · 2048</div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-label">
                            Money in this month
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-arrow-down"></use>
                            </svg>
                        </div>
                        <div class="stat-value">+$3,240.00</div>
                        <div class="stat-sub"> Payroll and freelance</div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-label">
                            Money out this month
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-arrow-up"></use>
                            </svg>
                        </div>
                        <div class="stat-value">−$2,151.03</div>
                        <div class="stat-sub"> Expenses and transfers</div>
                    </div>

                </div>

                <!-- Balance History and Account Information -->
                <div class="grid asym section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Balance history</h2>
                                <p>Everyday Checking · Past six months</p>
                            </div>
                        </header>

                        <svg
                            role="img"
                            aria-label="Illustrative financial trend from June to November"
                            viewBox="0 0 720 185"
                            class="chart-area"
                            preserveAspectRatio="xMidYMid meet"
                        >
                            <defs>
                                <linearGradient
                                    id="areaFill"
                                    x1="0"
                                    y1="0"
                                    x2="0"
                                    y2="1"
                                >
                                    <stop
                                        offset="0"
                                        stop-color="#6858de"
                                        stop-opacity=".17"
                                    />
                                    <stop
                                        offset="1"
                                        stop-color="#6858de"
                                        stop-opacity="0"
                                    />
                                </linearGradient>
                            </defs>

                            <path d="M28 20 H690" stroke="#edf0f6" stroke-width="1" stroke-dasharray="4 6"/>
                            <path d="M28 64.33333333333334 H690" stroke="#edf0f6" stroke-width="1" stroke-dasharray="4 6"/>
                            <path d="M28 108.66666666666667 H690" stroke="#edf0f6" stroke-width="1" stroke-dasharray="4 6"/>
                            <path d="M28 153 H690" stroke="#edf0f6" stroke-width="1" stroke-dasharray="4 6"/>

                            <path
                                d="M28.0,99.8 L88.2,89.2 L148.4,82.5 L208.5,90.5 L268.7,75.9 L328.9,79.8 L389.1,70.5 L449.3,63.9 L509.5,71.9 L569.6,55.9 L629.8,61.2 L690.0,51.9 L690,153 L28,153 Z"
                                fill="url(#areaFill)"
                            />

                            <path
                                d="M28.0,99.8 L88.2,89.2 L148.4,82.5 L208.5,90.5 L268.7,75.9 L328.9,79.8 L389.1,70.5 L449.3,63.9 L509.5,71.9 L569.6,55.9 L629.8,61.2 L690.0,51.9"
                                fill="none"
                                stroke="#6858de"
                                stroke-width="3.4"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                            <circle
                                cx="690.0"
                                cy="51.9"
                                r="5"
                                fill="#6858de"
                                stroke="white"
                                stroke-width="3"
                            />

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
                                <h2>Account information</h2>
                                <p>Demo account · Not connected to any bank</p>
                            </div>
                        </header>

                        <div class="info-row">
                            <span class="label">Account type</span>
                            <strong>Checking</strong>
                        </div>

                        <div class="info-row">
                            <span class="label">Nickname</span>
                            <strong>Everyday Checking</strong>
                        </div>

                        <div class="info-row">
                            <span class="label">Account number</span>
                            <strong>•••• 2048</strong>
                        </div>

                        <div class="info-row">
                            <span class="label">Currency</span>
                            <strong>CAD</strong>
                        </div>

                        <div class="info-row">
                            <span class="label">Connection</span>
                            <strong>Demo / Manual</strong>
                        </div>

                        <div class="section-gap">
                            <a class="btn btn-primary" href="transfers.php">
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-transfer"></use>
                                </svg>
                                Preview transfer
                            </a>
                        </div>

                    </section>

                </div>

                <!-- Account Transactions -->
                <div class="section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Account transactions</h2>
                                <p>Payments and deposits for this account</p>
                            </div>
                            <a class="text-link" href="transactions.php">
                                View transaction history →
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

                                    <tr
                                        data-filter-row
                                        data-search="design freelance freelance everyday checking nov 03, 2026"
                                        data-category="freelance"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon mint">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-arrow-down"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">Design Freelance</div>
                                                    <div class="item-sub">Freelance</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Nov 03, 2026</td>
                                        <td>Everyday Checking</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount text-positive">+$500.00</td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="city utilities utilities everyday checking nov 02, 2026"
                                        data-category="utilities"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon red">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-receipt"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">City Utilities</div>
                                                    <div class="item-sub">Utilities</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Nov 02, 2026</td>
                                        <td>Everyday Checking</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount ">−$114.56</td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="pharmacy plus healthcare everyday checking oct 30, 2026"
                                        data-category="healthcare"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon mint">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-shield"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">Pharmacy Plus</div>
                                                    <div class="item-sub">Healthcare</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Oct 30, 2026</td>
                                        <td>Everyday Checking</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount ">−$24.80</td>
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

    <div
        class="toast hide"
        id="toast"
        role="status"
        aria-live="polite"
    ></div>

    <script src="../assets/js/app.js" defer></script>

</body>
</html>
