<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Product Form') ?></title>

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

        .current-image {
            display: block;
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
            margin-top: 10px;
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
        $product = $product ?? null;
        $isEdit = !empty($product);
        $errors = session()->getFlashdata('errors') ?? [];

        $action = $isEdit
            ? site_url('products/update/' . $product['id'])
            : site_url('products/create');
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
            <h1><?= esc($title ?? 'Product Form') ?></h1>
            <p class="subtitle">
                <?= $isEdit
                    ? 'Update the product information below.'
                    : 'Enter the details to add a new product.' ?>
            </p>
        </div>

        <section class="card">

            <div class="card-header">
                <h2><?= $isEdit ? 'Edit Product Details' : 'New Product Details' ?></h2>
            </div>

            <div class="card-body">

                <?php if (!empty($errors)): ?>
                    <ul class="error-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form action="<?= $action ?>" method="post" enctype="multipart/form-data">

                    <?= csrf_field() ?>

                    <label>Product Name:</label>
                    <input
                        type="text"
                        name="name"
                        value="<?= esc(old('name', $product['name'] ?? '')) ?>"
                        required
                    >

                    <label>Price:</label>
                    <input
                        type="number"
                        name="price"
                        step="0.01"
                        min="0"
                        value="<?= esc(old('price', $product['price'] ?? '')) ?>"
                        required
                    >

                    <label>Stock Quantity:</label>
                    <input
                        type="number"
                        name="stock_quantity"
                        min="0"
                        value="<?= esc(old('stock_quantity', $product['stock_quantity'] ?? '0')) ?>"
                        required
                    >

                    <label>Product Image:</label>
                    <input
                        type="file"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <?php if ($isEdit && !empty($product['image'])): ?>
                        <p><strong>Current Image:</strong></p>

                        <img
                            class="current-image"
                            src="<?= base_url('uploads/products/' . esc($product['image'])) ?>"
                            alt="Current Product Image"
                        >
                    <?php endif; ?>

                    <div class="form-actions">
                        <button class="save-button" type="submit">
                            <?= $isEdit ? 'Update Product' : 'Save Product' ?>
                        </button>

                        <a class="cancel-link" href="<?= site_url('products') ?>">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </section>

    </main>

</body>
</html>
