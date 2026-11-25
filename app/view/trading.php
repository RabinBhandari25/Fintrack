
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Paper Trading">

    <title>Paper Trading | FinTrack</title>

    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
</head>

<body data-page="trading">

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

                <a class="nav-item active" href="trading.php" aria-current="page">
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
                        Workspace &nbsp;/&nbsp; <b>Paper Trading</b>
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
                        <h1>Paper Trading</h1>
                        <p>Explore example stocks and preview simulated orders. No real trades.</p>
                    </div>

                    <div class="page-actions">
                        <a class="btn btn-outline" href="portfolio.php">
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-layers"></use>
                            </svg>
                            Your holdings
                        </a>
                    </div>

                </div>

                <div class="grid three">

                    <div class="card stat-card">

                        <div class="stat-label">
                            Portfolio value
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-wallet"></use>
                            </svg>
                        </div>

                        <div class="stat-value">$22,430.40</div>
                        <div class="stat-sub"> Simulated holdings</div>

                    </div>

                    <div class="card stat-card">

                        <div class="stat-label">
                            Cash to trade
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-dollar"></use>
                            </svg>
                        </div>

                        <div class="stat-value">$799.90</div>
                        <div class="stat-sub"> Available in demo</div>

                    </div>

                    <div class="card stat-card">

                        <div class="stat-label">
                            Open orders
                            <svg class="icon " aria-hidden="true">
                                <use href="../assets/icons/sprite.svg#i-clock"></use>
                            </svg>
                        </div>

                        <div class="stat-value">0</div>
                        <div class="stat-sub"> No real or pending orders</div>

                    </div>

                </div>

                <div class="grid asym section-gap">

                    <div class="stack">

                        <section class="card pad ">

                            <header class="card-head">
                                <div>
                                    <h2>AAPL · Apple Inc.</h2>
                                    <p>Illustrative price history · Not live market data</p>
                                </div>
                            </header>

                            <div class="between" style="margin-bottom:10px">

                                <div>
                                    <div class="stat-value" style="font-size:32px;margin:2px 0">
                                        $235.50
                                    </div>
                                    <span class="text-positive small fw-700">
                                        +3.70 (+1.60%) sample change
                                    </span>
                                </div>

                                <span class="pill purple">Demo ticker</span>

                            </div>

                            <svg
                                role="img"
                                aria-label="Illustrative financial trend from June to November"
                                viewBox="0 0 720 240"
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
                                            stop-color="#17aa91"
                                            stop-opacity=".17"
                                        />
                                        <stop
                                            offset="1"
                                            stop-color="#17aa91"
                                            stop-opacity="0"
                                        />
                                    </linearGradient>
                                </defs>

                                <path
                                    d="M28 20 H690"
                                    stroke="#edf0f6"
                                    stroke-width="1"
                                    stroke-dasharray="4 6"
                                />

                                <path
                                    d="M28 82.66666666666666 H690"
                                    stroke="#edf0f6"
                                    stroke-width="1"
                                    stroke-dasharray="4 6"
                                />

                                <path
                                    d="M28 145.33333333333331 H690"
                                    stroke="#edf0f6"
                                    stroke-width="1"
                                    stroke-dasharray="4 6"
                                />

                                <path
                                    d="M28 208 H690"
                                    stroke="#edf0f6"
                                    stroke-width="1"
                                    stroke-dasharray="4 6"
                                />

                                <path
                                    d="M28.0,129.0 L88.2,132.8 L148.4,112.1 L208.5,115.9 L268.7,102.7 L328.9,110.2 L389.1,85.8 L449.3,93.3 L509.5,87.7 L569.6,63.2 L629.8,72.6 L690.0,52.0 L690,208 L28,208 Z"
                                    fill="url(#areaFill)"
                                />

                                <path
                                    d="M28.0,129.0 L88.2,132.8 L148.4,112.1 L208.5,115.9 L268.7,102.7 L328.9,110.2 L389.1,85.8 L449.3,93.3 L509.5,87.7 L569.6,63.2 L629.8,72.6 L690.0,52.0"
                                    fill="none"
                                    stroke="#17aa91"
                                    stroke-width="3.4"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />

                                <circle
                                    cx="690.0"
                                    cy="52.0"
                                    r="5"
                                    fill="#17aa91"
                                    stroke="white"
                                    stroke-width="3"
                                />

                                <text x="28.0" y="235" fill="#9ca5b5" font-size="11" text-anchor="middle">Jun</text>
                                <text x="160.4" y="235" fill="#9ca5b5" font-size="11" text-anchor="middle">Jul</text>
                                <text x="292.8" y="235" fill="#9ca5b5" font-size="11" text-anchor="middle">Aug</text>
                                <text x="425.2" y="235" fill="#9ca5b5" font-size="11" text-anchor="middle">Sep</text>
                                <text x="557.6" y="235" fill="#9ca5b5" font-size="11" text-anchor="middle">Oct</text>
                                <text x="690.0" y="235" fill="#9ca5b5" font-size="11" text-anchor="middle">Nov</text>

                            </svg>

                        </section>

                        <section class="card pad ">

                            <header class="card-head">
                                <div>
                                    <h2>Watchlist</h2>
                                    <p>Fictional prices for layout review</p>
                                </div>
                            </header>

                            <div class="between" style="padding:10px 0">

                                <div class="align-center">

                                    <span class="table-icon mint">
                                        <svg class="icon " aria-hidden="true">
                                            <use href="../assets/icons/sprite.svg#i-trending"></use>
                                        </svg>
                                    </span>

                                    <div>
                                        <div class="item-title">AAPL · Apple</div>
                                        <div class="item-sub">Technology</div>
                                    </div>

                                </div>

                                <strong class="nowrap">$235.50</strong>

                            </div>

                            <div class="between" style="padding:10px 0">

                                <div class="align-center">

                                    <span class="table-icon blue">
                                        <svg class="icon " aria-hidden="true">
                                            <use href="../assets/icons/sprite.svg#i-trending"></use>
                                        </svg>
                                    </span>

                                    <div>
                                        <div class="item-title">MSFT · Microsoft</div>
                                        <div class="item-sub">Technology</div>
                                    </div>

                                </div>

                                <strong class="nowrap">$465.00</strong>

                            </div>

                            <div class="between" style="padding:10px 0">

                                <div class="align-center">

                                    <span class="table-icon amber">
                                        <svg class="icon " aria-hidden="true">
                                            <use href="../assets/icons/sprite.svg#i-trending"></use>
                                        </svg>
                                    </span>

                                    <div>
                                        <div class="item-title">NVDA · Nvidia</div>
                                        <div class="item-sub">Semiconductors</div>
                                    </div>

                                </div>

                                <strong class="nowrap">$145.00</strong>

                            </div>

                            <div class="between" style="padding:10px 0">

                                <div class="align-center">

                                    <span class="table-icon ">
                                        <svg class="icon " aria-hidden="true">
                                            <use href="../assets/icons/sprite.svg#i-trending"></use>
                                        </svg>
                                    </span>

                                    <div>
                                        <div class="item-title">VTI · Vanguard ETF</div>
                                        <div class="item-sub">Broad market</div>
                                    </div>

                                </div>

                                <strong class="nowrap">$310.40</strong>

                            </div>

                            <div style="margin-top:12px">
                                <a class="btn btn-outline" href="portfolio.php">
                                    View portfolio
                                </a>
                            </div>

                        </section>

                    </div>

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Paper trade ticket</h2>
                                <p>Preview buy or sell orders</p>
                            </div>
                        </header>

                        <form class="stack" id="trade-form" style="gap:14px">

                            <div class="field">

                                <label for="trade-side">Order side</label>

                                <select id="trade-side" class="form-control">
                                    <option value="Buy">Buy</option>
                                    <option value="Sell">Sell</option>
                                </select>

                            </div>

                            <div class="field">

                                <label for="trade-symbol">Symbol</label>

                                <select id="trade-symbol" class="form-control">
                                    <option value="AAPL" data-price="235.50">AAPL · Apple</option>
                                    <option value="MSFT" data-price="465.00">MSFT · Microsoft</option>
                                    <option value="NVDA" data-price="145.00">NVDA · Nvidia</option>
                                    <option value="VTI" data-price="310.40">VTI · Vanguard ETF</option>
                                </select>

                            </div>

                            <div class="form-grid">

                                <div class="field">

                                    <label for="trade-quantity">Quantity</label>

                                    <input
                                        class="form-control"
                                        type="number"
                                        min="1"
                                        step="1"
                                        value="1"
                                        required
                                        id="trade-quantity"
                                    >

                                </div>

                                <div class="field">

                                    <label for="trade-type">Order type</label>

                                    <select class="form-control" id="trade-type">
                                        <option>Market (demo)</option>
                                        <option>Limit (demo)</option>
                                    </select>

                                </div>

                            </div>

                            <div class="field hide" id="trade-limit-wrap">

                                <label for="trade-limit">Limit price (CAD)</label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="trade-limit"
                                    min="0.01"
                                    step="0.01"
                                    placeholder="0.00"
                                >

                            </div>

                            <div class="notice">

                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-info"></use>
                                </svg>

                                <span>
                                    Price displayed is fictional. No order will be placed with a brokerage.
                                </span>

                            </div>

                            <button type="submit" class="btn btn-primary btn-lg">
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-eye"></use>
                                </svg>
                                Preview paper order
                            </button>

                        </form>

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
