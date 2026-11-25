
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Transactions">

    <title>Transactions | FinTrack</title>

    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
</head>

<body data-page="transactions">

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

                <a class="nav-item active" href="transactions.php" aria-current="page">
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
                        Workspace &nbsp;/&nbsp; <b>Transactions</b>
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
                        <h1>Transactions</h1>
                        <p>Review your financial activity across accounts.</p>
                    </div>

                    <div class="page-actions">
                        <button
                            class="btn btn-primary"
                            type="button"
                            data-toast="Transaction creation will be implemented with PHP and MySQL in Part 3."
                        >
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-plus"></use>
                            </svg>
                            Add transaction
                        </button>
                    </div>

                </div>

                <div class="grid three">

                    <div class="card stat-card">

                        <div class="stat-label">
                            Transactions
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-receipt"></use>
                            </svg>
                        </div>

                        <div class="stat-value">12</div>
                        <div class="stat-sub"> Recent sample entries</div>

                    </div>

                    <div class="card stat-card">

                        <div class="stat-label">
                            Deposits
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-arrow-down"></use>
                            </svg>
                        </div>

                        <div class="stat-value">+$3,772.00</div>
                        <div class="stat-sub"> Selected sample period</div>

                    </div>

                    <div class="card stat-card">

                        <div class="stat-label">
                            Withdrawals
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-arrow-up"></use>
                            </svg>
                        </div>

                        <div class="stat-value">−$2,773.87</div>
                        <div class="stat-sub"> Selected sample period</div>

                    </div>

                </div>

                <div class="section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Transaction activity</h2>
                                <p>Search and filter fictional activity</p>
                            </div>
                        </header>

                        <div class="control-row">

                            <div class="filter-row">

                                <label>
                                    <span class="sr-only">Search transactions</span>
                                    <input
                                        class="form-control"
                                        style="width:235px"
                                        type="search"
                                        id="transactions-search"
                                        data-table-search
                                        placeholder="Search transactions..."
                                    >
                                </label>

                                <select
                                    class="form-control"
                                    id="transactions-category"
                                    data-category-filter
                                    aria-label="Filter transaction category"
                                >
                                    <option value="">All categories</option>
                                    <option value="groceries">Groceries</option>
                                    <option value="salary">Salary</option>
                                    <option value="housing">Housing</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="dining">Dining</option>
                                    <option value="subscriptions">Subscriptions</option>
                                    <option value="transport">Transport</option>
                                    <option value="investments">Investments</option>
                                </select>

                            </div>

                            <button
                                class="btn btn-outline"
                                type="button"
                                id="export-transactions"
                            >
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-download"></use>
                                </svg>
                                Export sample CSV
                            </button>

                        </div>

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

                                    <tr
                                        data-filter-row
                                        data-search="savings transfer transfer high-yield savings nov 08, 2026"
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
                                        <td>High-Yield Savings</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount text-positive">+$500.00</td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="coffee corner dining rewards visa nov 06, 2026"
                                        data-category="dining"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon amber">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-wallet"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">Coffee Corner</div>
                                                    <div class="item-sub">Dining</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Nov 06, 2026</td>
                                        <td>Rewards Visa</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount ">−$8.70</td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="etf dividend investments investment account nov 05, 2026"
                                        data-category="investments"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon mint">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-trending"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">ETF Dividend</div>
                                                    <div class="item-sub">Investments</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Nov 05, 2026</td>
                                        <td>Investment Account</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount text-positive">+$32.00</td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="shell station transport rewards visa nov 04, 2026"
                                        data-category="transport"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="table-icon blue">
                                                    <svg class="icon " aria-hidden="true">
                                                        <use href="../assets/icons/sprite.svg#i-wallet"></use>
                                                    </svg>
                                                </span>
                                                <div>
                                                    <div class="item-title">Shell Station</div>
                                                    <div class="item-sub">Transport</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Nov 04, 2026</td>
                                        <td>Rewards Visa</td>
                                        <td><span class="pill success">Completed</span></td>
                                        <td class="amount ">−$72.35</td>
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

                        <p
                            class="small muted hide"
                            id="filter-empty"
                            style="padding:22px;text-align:center"
                        >
                            No transactions match those filters.
                        </p>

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
