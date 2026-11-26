<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management - POS System</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 8px;
        }

        .subtitle {
            color: #6c757d;
            margin: 0;
        }

        .add-button {
            display: inline-block;
            background: #0d6efd;
            color: white;
            padding: 11px 16px;
            text-decoration: none;
            border-radius: 5px;
        }

        .add-button:hover {
            background: #0b5ed7;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .success {
            color: #15803d;
            background: #dcfce7;
        }

        .error {
            color: #dc2626;
            background: #fee2e2;
        }

        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #eee;
        }

        .card-header h2 {
            margin: 0;
            font-size: 18px;
        }

        .card-body {
            padding: 20px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
            color: #495057;
            font-size: 13px;
            text-transform: uppercase;
        }

        tr:hover {
            background: #f9fafb;
        }

        .product-image {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #eee;
        }

        .no-image {
            color: #999;
            font-size: 13px;
        }

        .price {
            color: #15803d;
            font-weight: bold;
        }

        .stock {
            font-weight: bold;
        }

        .edit-button {
            display: inline-block;
            color: #0d6efd;
            text-decoration: none;
            margin-right: 10px;
            font-weight: bold;
        }

        .edit-button:hover {
            text-decoration: underline;
        }

        .delete-button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 7px 11px;
            border-radius: 4px;
            cursor: pointer;
        }

        .delete-button:hover {
            background: #bb2d3b;
        }

        .empty-state {
            text-align: center;
            color: #777;
            padding: 30px;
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

            .card-body {
                padding: 12px;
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
                <h1>Product Management</h1>
                <p class="subtitle">Manage your products, prices, and available stock.</p>
            </div>

            <a class="add-button" href="<?= site_url('products/add') ?>">
                + Add New Product
            </a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <section class="card">

            <div class="card-header">
                <h2>Product List</h2>
            </div>

            <div class="card-body">
                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Stock Quantity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?= esc($product['id']) ?></td>

                                        <td>
                                            <?php if (!empty($product['image'])): ?>
                                                <img
                                                    class="product-image"
                                                    src="<?= base_url('uploads/products/' . esc($product['image'])) ?>"
                                                    alt="<?= esc($product['name']) ?>"
                                                >
                                            <?php else: ?>
                                                <span class="no-image">No Image</span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <strong><?= esc($product['name']) ?></strong>
                                        </td>

                                        <td class="price">
                                            ₱<?= number_format((float) $product['price'], 2) ?>
                                        </td>

                                        <td class="stock">
                                            <?= esc($product['stock_quantity']) ?>
                                        </td>

                                        <td>
                                            <a
                                                class="edit-button"
                                                href="<?= site_url('products/edit/' . $product['id']) ?>"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="<?= site_url('products/delete/' . $product['id']) ?>"
                                                method="post"
                                                style="display:inline;"
                                                onsubmit="return confirm('Delete this product?');"
                                            >
                                                <?= csrf_field() ?>

                                                <button class="delete-button" type="submit">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        No products found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>
            </div>

        </section>

    </main>

</body>
</html>
