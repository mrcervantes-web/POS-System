<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System - Home</title>
</head>

<body>

    <div class="nav-links">
    <a href="<?= site_url('/') ?>">Dashboard</a>
    <a href="<?= site_url('customers') ?>">Customers</a>
    <a href="<?= site_url('products') ?>">Products</a>
    <a href="<?= site_url('users') ?>">Users</a>
    <a href="<?= site_url('sales') ?>">Sales</a>
    <a href="<?= site_url('logout') ?>" class="logout">Logout</a>
</div>

    <h1>Point-of-Sale System</h1>

    <p>Welcome to our Point-of-Sale system.</p>

    <p>
        This system provides basic management of customer
        and user accounts.
    </p>

</body>
</html>