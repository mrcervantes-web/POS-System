<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Customer Form') ?></title>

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

        .page-header {
            max-width: 650px;
            margin: 0 auto 20px;
        }

        .page-header h1 {
            margin: 0 0 8px;
        }

        .subtitle {
            color: #6c757d;
            margin: 0;
        }

        .card {
            max-width: 650px;
            margin: auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .card-header {
            padding: 18px 25px;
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
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
            background: white;
        }

        input:focus {
            outline: none;
            border-color: #0d6efd;
        }

        .error-list {
            background: #f8d7da;
            color: #842029;
            padding: 12px 35px;
            border-radius: 5px;
            margin: 0 0 20px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .save-button,
        .cancel-link {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            font-size: 15px;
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

        .cancel-link {
            background: #6c757d;
            color: white;
        }

        .cancel-link:hover {
            background: #5c636a;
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
        }
    </style>
</head>

<body>

    <?php
        $customer = $customer ?? null;
        $isEdit = !empty($customer);

        $errors = session()->getFlashdata('errors') ?? [];

        $action = $isEdit
            ? site_url('customers/update/' . $customer['id'])
            : site_url('customers/create');
    ?>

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
            <h1><?= esc($title ?? 'Customer Form') ?></h1>

            <p class="subtitle">
                <?= $isEdit
                    ? 'Update the customer information below.'
                    : 'Enter the details to add a new customer.' ?>
            </p>
        </div>

        <section class="card">

            <div class="card-header">
                <h2><?= $isEdit ? 'Edit Customer Details' : 'New Customer Details' ?></h2>
            </div>

            <div class="card-body">

                <?php if (!empty($errors)): ?>
                    <ul class="error-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form action="<?= $action ?>" method="post">

                    <?= csrf_field() ?>

                    <label>Full Name:</label>
                    <input
                        type="text"
                        name="full_name"
                        value="<?= esc(old('full_name', $customer['full_name'] ?? '')) ?>"
                        required
                    >

                    <label>Email:</label>
                    <input
                        type="email"
                        name="email"
                        value="<?= esc(old('email', $customer['email'] ?? '')) ?>"
                        required
                    >

                    <label>Phone:</label>
                    <input
                        type="text"
                        name="phone"
                        value="<?= esc(old('phone', $customer['phone'] ?? '')) ?>"
                    >

                    <div class="form-actions">
                        <button class="save-button" type="submit">
                            <?= $isEdit ? 'Update Customer' : 'Save Customer' ?>
                        </button>

                        <a class="cancel-link" href="<?= site_url('customers') ?>">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </section>

    </main>

</body>
</html>