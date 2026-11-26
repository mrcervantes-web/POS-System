<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales History - POS System</title>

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
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0 0 7px;
            font-size: 27px;
        }

        .subtitle {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .add-button {
            display: inline-block;
            background: #0d6efd;
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
        }

        .add-button:hover {
            background: #0b5ed7;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid #eee;
        }

        .card-header h2 {
            margin: 0;
            font-size: 18px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #f8f9fa;
            color: #555;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .sale-id {
            font-weight: bold;
            color: #0d6efd;
        }

        .total-price {
            font-weight: bold;
            color: #198754;
            white-space: nowrap;
        }

        .quantity {
            text-align: center;
        }

        .empty-state {
            text-align: center;
            padding: 35px;
            color: #777;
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

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-header h1 {
                font-size: 23px;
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

    <div class="page-header">
        <div>
            <h1>Sales History</h1>
            <p class="subtitle">
                View and monitor all recorded sales transactions.
            </p>
        </div>

        <a href="<?= site_url('sales/create') ?>" class="add-button">
            + Record New Sale
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <section class="card">

        <div class="card-header">
            <h2>Transaction Records</h2>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Sale ID</th>
                        <th>Product</th>
                        <th>Customer</th>
                        <th>Staff</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($sales)): ?>
                        <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td class="sale-id">
                                    #<?= esc($sale['id']) ?>
                                </td>

                                <td>
                                    <?= esc($sale['product_name']) ?>
                                </td>

                                <td>
                                    <?= esc($sale['customer_name'] ?? 'Walk-in Customer') ?>
                                </td>

                                <td>
                                    <?= esc($sale['staff_name']) ?>
                                </td>

                                <td class="quantity">
                                    <?= esc($sale['quantity']) ?>
                                </td>

                                <td class="total-price">
                                    ₱<?= number_format($sale['total_price'], 2) ?>
                                </td>

                                <td>
                                    <?= esc($sale['created_at']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                No sales recorded yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

</main>

</body>
</html>