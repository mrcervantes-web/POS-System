<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Accounts - POS System</title>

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
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        h1 {
            margin: 0 0 7px;
            font-size: 27px;
        }

        .subtitle {
            color: #6b7280;
            margin: 0;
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

        .message {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success-message {
            background: #d1e7dd;
            color: #0f5132;
        }

        .error-message {
            background: #f8d7da;
            color: #842029;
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
            min-width: 750px;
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

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #eee;
        }

        .role-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e7f1ff;
            color: #0d6efd;
            font-size: 12px;
            font-weight: bold;
        }

        .action-link {
            color: #0d6efd;
            text-decoration: none;
            margin-right: 10px;
            font-weight: bold;
        }

        .action-link:hover {
            text-decoration: underline;
        }

        .delete-button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 7px 11px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }

        .delete-button:hover {
            background: #b02a37;
        }

        .delete-form {
            display: inline;
        }

        .not-allowed {
            color: #999;
            font-size: 12px;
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

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<?php
    $currentRole = session()->get('role');
    $currentUserId = session()->get('user_id');
    $isAdmin = $currentRole === 'Admin';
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
        <div>
            <h1>User Accounts</h1>
            <p class="subtitle">Manage staff accounts and user information.</p>
        </div>

        <?php if ($isAdmin): ?>
            <a class="add-button" href="<?= site_url('users/add') ?>">
                + Add Staff Account
            </a>
        <?php endif; ?>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="message success-message">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="message error-message">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <section class="card">

        <div class="card-header">
            <h2>Staff Account List</h2>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Role</th>
                        <th>Date Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>

                            <?php
                                $isOwnAccount =
                                    (int) $user['id'] === (int) $currentUserId;
                            ?>

                            <tr>
                                <td>
                                    <?php if (!empty($user['avatar'])): ?>
                                        <img
                                            class="avatar"
                                            src="<?= base_url('uploads/avatars/' . esc($user['avatar'])) ?>"
                                            alt="User Avatar"
                                        >
                                    <?php else: ?>
                                        <span class="not-allowed">No Image</span>
                                    <?php endif; ?>
                                </td>

                                <td><?= esc($user['id']) ?></td>
                                <td><?= esc($user['username']) ?></td>
                                <td><?= esc($user['full_name']) ?></td>

                                <td>
                                    <span class="role-badge">
                                        <?= esc($user['role']) ?>
                                    </span>
                                </td>

                                <td><?= esc($user['created_at'] ?? 'N/A') ?></td>

                                <td>
                                    <?php if ($isAdmin || $isOwnAccount): ?>
                                        <a
                                            class="action-link"
                                            href="<?= site_url('users/edit/' . $user['id']) ?>"
                                        >
                                            Edit
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($isAdmin && !$isOwnAccount): ?>
                                        <form
                                            class="delete-form"
                                            action="<?= site_url('users/delete/' . $user['id']) ?>"
                                            method="post"
                                            onsubmit="return confirm('Are you sure you want to delete this account?');"
                                        >
                                            <?= csrf_field() ?>

                                            <button class="delete-button" type="submit">
                                                Delete
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if (!$isAdmin && !$isOwnAccount): ?>
                                        <span class="not-allowed">Not allowed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                No user accounts found.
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