
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Transfers">

    <title>Transfers | FinTrack</title>

    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
</head>

<body data-page="transfers">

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

                <a class="nav-item active" href="transfers.php" aria-current="page">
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
                        Workspace &nbsp;/&nbsp; <b>Transfers</b>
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
                        <h1>Transfers</h1>
                        <p>Preview secure internal transfers between simulated accounts.</p>
                    </div>

                    <div class="page-actions"></div>

                </div>

                <div class="grid asym">

                    <div class="stack">

                        <section class="card pad ">

                            <header class="card-head">
                                <div>
                                    <h2>Internal transfer</h2>
                                    <p>Move money between your simulated financial accounts</p>
                                </div>
                            </header>

                            <form id="transfer-form" class="stack" style="gap:17px">

                                <div class="field">

                                    <label for="transfer-from">From account</label>

                                    <select class="form-control" id="transfer-from" required>
                                        <option value="">Select a source account</option>
                                        <option value="Everyday Checking">Everyday Checking · $8,420.55</option>
                                        <option value="High-Yield Savings">High-Yield Savings · $16,850.00</option>
                                    </select>

                                </div>

                                <div style="display:flex;justify-content:center">
                                    <svg class="icon lg" aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-transfer"></use>
                                    </svg>
                                </div>

                                <div class="field">

                                    <label for="transfer-to">To account</label>

                                    <select class="form-control" id="transfer-to" required>
                                        <option value="">Select a destination account</option>
                                        <option value="High-Yield Savings">High-Yield Savings · $16,850.00</option>
                                        <option value="Everyday Checking">Everyday Checking · $8,420.55</option>
                                    </select>

                                </div>

                                <div class="field">

                                    <label for="transfer-amount">Amount (CAD)</label>

                                    <input
                                        class="form-control"
                                        id="transfer-amount"
                                        required
                                        type="number"
                                        min="0.01"
                                        max="9999999.99"
                                        step="0.01"
                                        placeholder="0.00"
                                        inputmode="decimal"
                                    >

                                </div>

                                <div class="field">

                                    <label for="transfer-memo">Memo (optional)</label>

                                    <input
                                        id="transfer-memo"
                                        class="form-control"
                                        maxlength="100"
                                        placeholder="e.g. Monthly savings"
                                        type="text"
                                    >

                                </div>

                                <button class="btn btn-primary btn-lg" type="submit">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-eye"></use>
                                    </svg>
                                    Preview simulated transfer
                                </button>

                            </form>

                        </section>

                        <section class="card pad ">

                            <header class="card-head">
                                <div>
                                    <h2>What happens in Part 3?</h2>
                                </div>
                            </header>

                            <div class="notice">

                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-shield"></use>
                                </svg>

                                <span>
                                    Real transfer logic will use a balanced double-entry ledger, MySQL transactions with COMMIT/ROLLBACK, and authorization checks. This screen performs no transfer.
                                </span>

                            </div>

                        </section>

                    </div>

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Your demo accounts</h2>
                                <p>Available for preview</p>
                            </div>
                        </header>

                        <a href="account-details.php" class="account-tile">

                            <span class="account-icon mint">
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-wallet"></use>
                                </svg>
                            </span>

                            <span class="account-meta">
                                <h3>Everyday Checking</h3>
                                <p>Checking · ···· 2048</p>
                            </span>

                            <span class="account-total">
                                $8,420.55
                                <span>View account →</span>
                            </span>

                        </a>

                        <div style="height:11px"></div>

                        <a href="account-details.php" class="account-tile">

                            <span class="account-icon blue">
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-building"></use>
                                </svg>
                            </span>

                            <span class="account-meta">
                                <h3>High-Yield Savings</h3>
                                <p>Savings · ···· 7781</p>
                            </span>

                            <span class="account-total">
                                $16,850.00
                                <span>View account →</span>
                            </span>

                        </a>

                        <div class="horizontal-rule"></div>

                        <h3>Transfer checklist</h3>

                        <div class="stack section-gap" style="gap:12px">

                            <div class="align-center small">
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-check"></use>
                                </svg>
                                Select different accounts
                            </div>

                            <div class="align-center small">
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-check"></use>
                                </svg>
                                Enter a valid amount
                            </div>

                            <div class="align-center small">
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-check"></use>
                                </svg>
                                Preview before processing
                            </div>

                        </div>

                    </section>

                </div>

                <div class="section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Recent transfers</h2>
                                <p>Example activity only</p>
                            </div>
                        </header>

                        <div class="between" style="padding:10px 0">

                            <div class="align-center">

                                <span class="table-icon blue">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-transfer"></use>
                                    </svg>
                                </span>

                                <div>
                                    <div class="item-title">Checking → Savings</div>
                                    <div class="item-sub">Nov 08, 2026 · Completed</div>
                                </div>

                            </div>

                            <strong class="nowrap">−$500.00</strong>

                        </div>

                        <div class="between" style="padding:10px 0">

                            <div class="align-center">

                                <span class="table-icon mint">
                                    <svg class="icon " aria-hidden="true">
                                        <use href="../assets/icons/sprite.svg#i-transfer"></use>
                                    </svg>
                                </span>

                                <div>
                                    <div class="item-title">Savings → Checking</div>
                                    <div class="item-sub">Oct 18, 2026 · Completed</div>
                                </div>

                            </div>

                            <strong class="nowrap">+$200.00</strong>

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
