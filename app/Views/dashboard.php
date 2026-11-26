<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .navbar {
            background: #212529;
            padding: 16px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            color: white;
            font-size: 21px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .nav-links a {
            color: #ddd;
            text-decoration: none;
            font-size: 15px;
        }

        .nav-links a:hover {
            color: white;
        }

        .logout {
            background: #dc3545;
            color: white !important;
            padding: 9px 15px;
            border-radius: 5px;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            margin-bottom: 8px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin-top: 0;
        }

        .card a {
            display: inline-block;
            margin-top: 10px;
            color: #0d6efd;
            text-decoration: none;
            font-weight: bold;
        }

        .card a:hover {
            text-decoration: underline;
        }

        @media (max-width: 650px) {
            .navbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                gap: 15px;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="<?= site_url('/') ?>" class="brand">POS System</a>

        <div class="nav-links">
            <a href="<?= site_url('/') ?>">Dashboard</a>
            <a href="<?= site_url('customers') ?>">Customers</a>
            <a href="<?= site_url('products') ?>">Products</a>
            <a href="<?= site_url('users') ?>">Users</a>
            <a href="<?= site_url('sales') ?>">Sales</a>
            <a href="<?= site_url('logout') ?>" class="logout">Logout</a>
        </div>
    </nav>

    <main class="container">

        <section class="welcome">
            <h1>Dashboard</h1>

            <p>
                Welcome, <strong><?= esc(session()->get('full_name')) ?></strong>!
                You are logged in as <?= esc(session()->get('role')) ?>.
            </p>
        </section>

        <section class="cards">

            <div class="card">
                <h3>Customers</h3>
                <p>Manage your customer records.</p>
                <a href="<?= site_url('customers') ?>">View Customers</a>
            </div>

            <div class="card">
                <h3>Products</h3>
                <p>Manage products, prices, and stock.</p>
                <a href="<?= site_url('products') ?>">View Products</a>
            </div>

            <div class="card">
                <h3>Staff Accounts</h3>
                <p>Manage your POS staff accounts.</p>
                <a href="<?= site_url('users') ?>">View Staff</a>
            </div>

            <div class="card">
                <h3>Sales Management</h3>
                <p>Record sales and monitor transaction history.</p>
                <a href="<?= site_url('sales') ?>">View Sales History</a>
            </div>

        </section>

    </main>

</body>
</html>
