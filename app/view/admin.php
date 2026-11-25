
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6858de">
    <meta name="description" content="FinTrack academic financial management UI prototype - Admin Dashboard">
    <title>Admin Dashboard | FinTrack</title>

    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/components.css">
    <link rel="stylesheet" href="../assets/css/layout.css">
</head>

<body data-page="admin">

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

                <a class="nav-item active" href="admin.php" aria-current="page">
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
                        Workspace &nbsp;/&nbsp; <b>Admin Dashboard</b>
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
                        <h1>Admin Dashboard</h1>
                        <p>Administrative interface preview · Restricted access will be enforced in PHP.</p>
                    </div>

                    <div class="page-actions"></div>

                </div>

                <div class="notice">
                    <svg class="icon " aria-hidden="true">
                        <use href="../assets/icons/sprite.svg#i-shield"></use>
                    </svg>
                    <span>
                        This page is a visual prototype. In Part 3, every admin route and action
                        must require server-side authorization, plus audit logging for sensitive
                        operations. Hiding the sidebar link is not security.
                    </span>
                </div>

                <div class="section-gap">

                    <div class="grid four">

                        <div class="card stat-card">
                            <div class="stat-label">
                                Demo users
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-user"></use>
                                </svg>
                            </div>
                            <div class="stat-value">128</div>
                            <div class="stat-sub"> Illustrative total</div>
                        </div>

                        <div class="card stat-card">
                            <div class="stat-label">
                                Active accounts
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-wallet"></use>
                                </svg>
                            </div>
                            <div class="stat-value">362</div>
                            <div class="stat-sub"> Illustrative total</div>
                        </div>

                        <div class="card stat-card">
                            <div class="stat-label">
                                Ledger entries
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-receipt"></use>
                                </svg>
                            </div>
                            <div class="stat-value">4,892</div>
                            <div class="stat-sub"> Illustrative immutable records</div>
                        </div>

                        <div class="card stat-card">
                            <div class="stat-label">
                                System status
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-shield"></use>
                                </svg>
                            </div>
                            <div class="stat-value">Healthy</div>
                            <div class="stat-sub"> Design placeholder only</div>
                        </div>

                    </div>

                </div>

                <div class="grid asym section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>User management</h2>
                                <p>Example people and roles</p>
                            </div>
                        </header>

                        <div class="control-row">

                            <input
                                class="form-control"
                                style="max-width:270px"
                                type="search"
                                placeholder="Search demo users..."
                                data-table-search
                                aria-label="Search users"
                            >

                            <button
                                class="btn btn-secondary"
                                type="button"
                                data-toast="User invitations are not available in Part 2."
                            >
                                <svg class="icon " aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-plus"></use>
                                </svg>
                                Invite user
                            </button>

                        </div>

                        <div class="table-wrap">

                            <table class="table">

                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr
                                        data-filter-row
                                        data-search="alex morgan alex@example.com user"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="avatar mint">AM</span>
                                                <div class="item-title">Alex Morgan</div>
                                            </div>
                                        </td>
                                        <td>alex@example.com</td>
                                        <td><span class="pill ">User</span></td>
                                        <td><span class="pill success">Active</span></td>
                                        <td class="amount">
                                            <button
                                                class="btn btn-outline btn-sm"
                                                data-toast="User actions are disabled in the static UI preview."
                                            >Manage</button>
                                        </td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="sam jordan sam@example.com user"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="avatar mint">SJ</span>
                                                <div class="item-title">Sam Jordan</div>
                                            </div>
                                        </td>
                                        <td>sam@example.com</td>
                                        <td><span class="pill ">User</span></td>
                                        <td><span class="pill success">Active</span></td>
                                        <td class="amount">
                                            <button
                                                class="btn btn-outline btn-sm"
                                                data-toast="User actions are disabled in the static UI preview."
                                            >Manage</button>
                                        </td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="taylor chen taylor@example.com admin"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="avatar blue">TC</span>
                                                <div class="item-title">Taylor Chen</div>
                                            </div>
                                        </td>
                                        <td>taylor@example.com</td>
                                        <td><span class="pill purple">Admin</span></td>
                                        <td><span class="pill success">Active</span></td>
                                        <td class="amount">
                                            <button
                                                class="btn btn-outline btn-sm"
                                                data-toast="User actions are disabled in the static UI preview."
                                            >Manage</button>
                                        </td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="riley parker riley@example.com user"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="avatar mint">RP</span>
                                                <div class="item-title">Riley Parker</div>
                                            </div>
                                        </td>
                                        <td>riley@example.com</td>
                                        <td><span class="pill ">User</span></td>
                                        <td><span class="pill warning">Pending</span></td>
                                        <td class="amount">
                                            <button
                                                class="btn btn-outline btn-sm"
                                                data-toast="User actions are disabled in the static UI preview."
                                            >Manage</button>
                                        </td>
                                    </tr>

                                    <tr
                                        data-filter-row
                                        data-search="jamie brooks jamie@example.com user"
                                    >
                                        <td>
                                            <div class="table-account">
                                                <span class="avatar mint">JB</span>
                                                <div class="item-title">Jamie Brooks</div>
                                            </div>
                                        </td>
                                        <td>jamie@example.com</td>
                                        <td><span class="pill ">User</span></td>
                                        <td><span class="pill success">Active</span></td>
                                        <td class="amount">
                                            <button
                                                class="btn btn-outline btn-sm"
                                                data-toast="User actions are disabled in the static UI preview."
                                            >Manage</button>
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </section>

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>Recent activity</h2>
                                <p>Illustrative audit log preview</p>
                            </div>
                        </header>

                        <div class="stack" style="gap:0">

                            <div class="activity-row">
                                <span class="dot mint"></span>
                                <div>
                                    <p><strong>User signed in</strong> — Alex Morgan</p>
                                    <small>Nov 15, 2026 · 10:45 AM</small>
                                </div>
                            </div>

                            <div class="activity-row">
                                <span class="dot "></span>
                                <div>
                                    <p><strong>Account edited</strong> — Demo account ending 2048</p>
                                    <small>Nov 14, 2026 · 4:18 PM</small>
                                </div>
                            </div>

                            <div class="activity-row">
                                <span class="dot amber"></span>
                                <div>
                                    <p><strong>Transfer previewed</strong> — Internal transfer (demo)</p>
                                    <small>Nov 13, 2026 · 9:32 AM</small>
                                </div>
                            </div>

                            <div class="activity-row">
                                <span class="dot mint"></span>
                                <div>
                                    <p><strong>Portfolio viewed</strong> — Sample investment dashboard</p>
                                    <small>Nov 12, 2026 · 2:19 PM</small>
                                </div>
                            </div>

                        </div>

                    </section>

                </div>

                <div class="section-gap">

                    <section class="card pad ">

                        <header class="card-head">
                            <div>
                                <h2>System administration</h2>
                                <p>What the secure backend will control</p>
                            </div>
                        </header>

                        <div class="grid three">

                            <div class="feature-tile">
                                <svg class="icon lg" aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-shield"></use>
                                </svg>
                                <h3>Roles & permissions</h3>
                                <p>Authorize user and administrator functions in PHP.</p>
                            </div>

                            <div class="feature-tile">
                                <svg class="icon lg" aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-receipt"></use>
                                </svg>
                                <h3>Ledger audit trails</h3>
                                <p>Inspect append-only financial events and balanced entries.</p>
                            </div>

                            <div class="feature-tile">
                                <svg class="icon lg" aria-hidden="true">
                                    <use href="../assets/icons/sprite.svg#i-lock"></use>
                                </svg>
                                <h3>Secure configuration</h3>
                                <p>Verify authenticated sessions and MySQL TLS client certificates.</p>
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
