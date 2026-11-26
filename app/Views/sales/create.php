<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Sale - POS System</title>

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

        .page-heading {
            max-width: 650px;
            margin: 0 auto 20px;
        }

        .page-heading h1 {
            margin: 0 0 7px;
            font-size: 27px;
        }

        .page-heading p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .card {
            max-width: 650px;
            margin: auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
        }

        .card-header h2 {
            margin: 0;
            font-size: 18px;
        }

        .card-body {
            padding: 25px;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        label:first-child {
            margin-top: 0;
        }

        select, input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13,110,253,0.12);
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .save-button, .back-button {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .save-button {
            background: #0d6efd;
            color: white;
        }

        .save-button:hover {
            background: #0b5ed7;
        }

        .back-button {
            background: #6c757d;
            color: white;
        }

        .back-button:hover {
            background: #5c636a;
        }

        .form-note {
            color: #6b7280;
            font-size: 12px;
            margin-top: 7px;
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

            .card-body {
                padding: 20px;
            }

            .page-heading h1 {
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

    <div class="page-heading">
        <h1>Record Sale</h1>
        <p>Create a new sales transaction and update product stock.</p>
    </div>

    <section class="card">

        <div class="card-header">
            <h2>Transaction Information</h2>
        </div>

        <div class="card-body">

            <?php if (session()->getFlashdata('error')): ?>
                <div class="error">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('sales/store') ?>" method="post">

                <?= csrf_field() ?>

                <label for="product_id">Select Product:</label>
                <select name="product_id" id="product_id" required>
                    <option value="">-- Choose Product --</option>

                    <?php foreach ($products as $product): ?>
                        <option
                            value="<?= esc($product['id']) ?>"
                            <?= old('product_id') == $product['id'] ? 'selected' : '' ?>
                        >
                            <?= esc($product['name']) ?>
                            - ₱<?= number_format($product['price'], 2) ?>
                            (Stock: <?= esc($product['stock_quantity']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>

                <p class="form-note">Only products with available stock are displayed.</p>

                <label for="customer_id">Select Customer (Optional):</label>
                <select name="customer_id" id="customer_id">
                    <option value="">Walk-in Customer</option>

                    <?php foreach ($customers as $customer): ?>
                        <option
                            value="<?= esc($customer['id']) ?>"
                            <?= old('customer_id') == $customer['id'] ? 'selected' : '' ?>
                        >
                            <?= esc($customer['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="quantity">Quantity:</label>
                <input
                    type="number"
                    name="quantity"
                    id="quantity"
                    min="1"
                    step="1"
                    value="<?= esc(old('quantity', 1)) ?>"
                    required
                >

                <p class="form-note">
                    The quantity must not exceed the available product stock.
                </p>

                <div class="form-actions">
                    <button class="save-button" type="submit">
                        Record Sale
                    </button>

                    <a href="<?= site_url('sales') ?>" class="back-button">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </section>

</main>

</body>
</html>
