<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Computer Lab Booking')</title>
    <style>
        :root {
            --beige-lightest: #faf6ee;
            --beige-light: #f5f0e6;
            --beige: #ebe0cc;
            --beige-dark: #d4c4a8;
            --brown-light: #a87850;
            --brown: #8b5a2b;
            --brown-medium: #6b4423;
            --brown-dark: #4a2f1a;
            --brown-darkest: #3e2723;
            --cream: #fdfaf3;
            --white: #ffffff;
            --text-dark: #3e2723;
            --text-muted: #8a7560;
            --success: #5a7d4f;
            --success-bg: #e8f0e3;
            --danger: #a04030;
            --danger-bg: #f5e6e0;
            --warning: #b8860b;
            --warning-bg: #faf0d8;
            --info: #5b7a8c;
            --info-bg: #e3edf2;
            --radius: 10px;
            --shadow: 0 2px 8px rgba(74, 47, 26, 0.12);
            --shadow-lg: 0 4px 16px rgba(74, 47, 26, 0.18);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--beige-light);
            color: var(--text-dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, var(--brown-medium) 0%, var(--brown-dark) 100%);
            padding: 0;
            box-shadow: var(--shadow-lg);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            height: 64px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--beige-lightest);
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .navbar-brand .logo-icon {
            font-size: 1.5rem;
            line-height: 1;
        }

        .navbar-links {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .navbar-links a {
            color: var(--beige);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: background-color 0.2s, color 0.2s;
        }

        .navbar-links a:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: var(--white);
        }

        .navbar-links a.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: var(--white);
        }

        .navbar-links a.btn-add {
            background-color: var(--brown-light);
            color: var(--white);
            font-weight: 600;
        }

        .navbar-links a.btn-add:hover {
            background-color: var(--brown);
        }

        /* Main content */
        .main-content {
            flex: 1;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
            padding: 32px 24px;
        }

        /* Page header */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--brown-darkest);
        }

        .page-subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Cards */
        .card {
            background-color: var(--cream);
            border: 1px solid var(--beige-dark);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, var(--beige) 0%, var(--beige-dark) 100%);
            padding: 16px 20px;
            border-bottom: 1px solid var(--beige-dark);
            font-weight: 600;
            color: var(--brown-darkest);
            font-size: 1.05rem;
        }

        .card-body {
            padding: 24px 20px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border: none;
            border-radius: 7px;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            line-height: 1;
        }

        .btn-primary {
            background-color: var(--brown);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--brown-medium);
        }

        .btn-secondary {
            background-color: var(--beige-dark);
            color: var(--brown-darkest);
        }

        .btn-secondary:hover {
            background-color: var(--beige);
        }

        .btn-danger {
            background-color: var(--danger);
            color: var(--white);
        }

        .btn-danger:hover {
            background-color: #823528;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.82rem;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Tables */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        thead th {
            background-color: var(--brown-medium);
            color: var(--beige-lightest);
            text-align: left;
            padding: 12px 14px;
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        thead th:first-child {
            border-top-left-radius: 0;
        }

        tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--beige);
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background-color: var(--beige-lightest);
        }

        tbody tr:hover {
            background-color: var(--beige);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .badge-pending {
            background-color: var(--warning-bg);
            color: var(--warning);
        }

        .badge-approved {
            background-color: var(--success-bg);
            color: var(--success);
        }

        .badge-rejected {
            background-color: var(--danger-bg);
            color: var(--danger);
        }

        .badge-completed {
            background-color: var(--info-bg);
            color: var(--info);
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--brown-darkest);
        }

        .form-group label .required {
            color: var(--danger);
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--beige-dark);
            border-radius: 7px;
            font-size: 0.95rem;
            color: var(--text-dark);
            background-color: var(--white);
            transition: border-color 0.2s, box-shadow 0.2s;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--brown);
            box-shadow: 0 0 0 3px rgba(139, 90, 43, 0.15);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 90px;
        }

        select.form-control {
            cursor: pointer;
            appearance: auto;
        }

        .form-error {
            color: var(--danger);
            font-size: 0.83rem;
            margin-top: 4px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 8px;
            flex-wrap: wrap;
        }

        /* Filters bar */
        .filters-bar {
            background-color: var(--cream);
            border: 1px solid var(--beige-dark);
            border-radius: var(--radius);
            padding: 16px 18px;
            margin-bottom: 20px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: flex-end;
            box-shadow: var(--shadow);
        }

        .filters-bar .filter-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .filters-bar .filter-item label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--brown-darkest);
        }

        .filters-bar .filter-item select,
        .filters-bar .filter-item input {
            padding: 7px 12px;
            border: 1.5px solid var(--beige-dark);
            border-radius: 6px;
            font-size: 0.88rem;
            background-color: var(--white);
            color: var(--text-dark);
            min-width: 160px;
        }

        .filters-bar .filter-item input {
            min-width: 200px;
        }

        .filters-bar .filter-actions {
            display: flex;
            gap: 8px;
            align-items: flex-end;
        }

        /* Flash messages */
        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            font-size: 0.92rem;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success {
            background-color: var(--success-bg);
            color: var(--success);
            border-color: #c5d9bd;
        }

        .alert-error {
            background-color: var(--danger-bg);
            color: var(--danger);
            border-color: #e8c9bc;
        }

        /* Detail view */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        .detail-item {
            padding: 14px 0;
            border-bottom: 1px solid var(--beige);
        }

        .detail-item label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 4px;
            display: block;
        }

        .detail-item .value {
            font-size: 1rem;
            color: var(--text-dark);
            font-weight: 500;
        }

        .detail-item.full-width {
            grid-column: 1 / -1;
        }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 4px;
            justify-content: center;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 8px 13px;
            border: 1px solid var(--beige-dark);
            border-radius: 6px;
            text-decoration: none;
            color: var(--brown-medium);
            font-size: 0.88rem;
            font-weight: 500;
            background-color: var(--white);
            transition: all 0.2s;
        }

        .pagination a:hover {
            background-color: var(--beige);
            border-color: var(--brown-light);
        }

        .pagination .active span {
            background-color: var(--brown);
            color: var(--white);
            border-color: var(--brown);
        }

        .pagination .disabled span {
            color: var(--beige-dark);
            background-color: var(--beige-lightest);
            cursor: not-allowed;
        }

        .pagination-info {
            text-align: center;
            margin-top: 12px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--text-muted);
        }

        .empty-state .icon {
            font-size: 3rem;
            margin-bottom: 12px;
        }

        .empty-state p {
            font-size: 1.05rem;
            margin-bottom: 8px;
        }

        /* Action links in table */
        .table-actions {
            display: flex;
            gap: 6px;
            white-space: nowrap;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .action-link.view {
            color: var(--info);
            background-color: var(--info-bg);
        }

        .action-link.view:hover {
            background-color: #d0e0e8;
        }

        .action-link.edit {
            color: var(--brown-medium);
            background-color: var(--beige-dark);
        }

        .action-link.edit:hover {
            background-color: var(--beige);
        }

        .action-link.delete {
            color: var(--danger);
            background-color: var(--danger-bg);
        }

        .action-link.delete:hover {
            background-color: #edc9b8;
        }

        /* Footer */
        .footer {
            background-color: var(--brown-dark);
            color: var(--beige-dark);
            text-align: center;
            padding: 16px;
            font-size: 0.85rem;
        }

        .footer a {
            color: var(--beige);
            text-decoration: none;
        }

        /* Back link */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--brown-medium);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.92rem;
            margin-bottom: 16px;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--brown-dark);
        }

        /* Navbar user pill */
        .navbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 7px;
            background: rgba(255,255,255,0.12);
            color: var(--beige-lightest);
            padding: 5px 12px 5px 8px;
            border-radius: 20px;
            font-size: 0.88rem;
            font-weight: 500;
        }

        .user-pill .avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--brown-light);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--white);
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .btn-logout {
            background: rgba(255,255,255,0.15);
            color: var(--beige-lightest);
            border: 1px solid rgba(255,255,255,0.25);
            padding: 6px 13px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,0.25);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-container {
                padding: 0 14px;
            }

            .navbar-brand {
                font-size: 1.1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .detail-grid {
                grid-column: 1;
                grid-template-columns: 1fr;
            }

            .main-content {
                padding: 20px 14px;
            }

            .user-pill span.name { display: none; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('bookings.index') }}" class="navbar-brand">
                <span class="logo-icon">&#128187;</span>
                Computer Lab Booking
            </a>
            <div class="navbar-links navbar-user">
                @auth
                    <a href="{{ route('bookings.index') }}" class="{{ request()->routeIs('bookings.index') ? 'active' : '' }}">Bookings</a>
                    <a href="{{ route('bookings.create') }}" class="btn-add {{ request()->routeIs('bookings.create') ? 'active' : '' }}">+ New Booking</a>
                    <div class="user-pill">
                        <span class="avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                        <span class="name">{{ Auth::user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="btn-add">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success">&#10003; {{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">&#9888; {{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        Computer Lab Booking System &middot; {{ date('Y') }}
    </footer>

    @yield('scripts')
</body>
</html>
