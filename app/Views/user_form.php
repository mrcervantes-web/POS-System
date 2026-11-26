
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($user) ? 'Edit Staff Account' : 'Add Staff Account' ?></title>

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
            margin-top: 18px;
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

        input[type="file"] {
            padding: 9px;
        }

        .avatar-preview {
            display: block;
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #eee;
            margin-top: 10px;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 13px 18px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error ul {
            margin: 0;
            padding-left: 20px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .save-button, .back-link {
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

        .back-link {
            background: #6c757d;
            color: white;
        }

        .back-link:hover {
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
        <h1>
            <?= isset($user) ? 'Edit Staff Account' : 'Add Staff Account' ?>
        </h1>
        <p>Manage staff account information and profile details.</p>
    </div>

    <section class="card">

        <div class="card-header">
            <h2>Account Information</h2>
        </div>

        <div class="card-body">

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="error">
                    <ul>
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form
                action="<?= isset($user)
                    ? site_url('users/update/' . $user['id'])
                    : site_url('users/create') ?>"
                method="post"
                enctype="multipart/form-data"
            >

                <?= csrf_field() ?>

                <label>Username:</label>
                <input
                    type="text"
                    name="username"
                    value="<?= esc(old('username', $user['username'] ?? '')) ?>"
                    required
                    minlength="3"
                    maxlength="50"
                >

                <label>Full Name:</label>
                <input
                    type="text"
                    name="full_name"
                    value="<?= esc(old('full_name', $user['full_name'] ?? '')) ?>"
                    required
                    maxlength="100"
                >

                <label>Role:</label>
                <?php $selectedRole = old('role', $user['role'] ?? 'Staff'); ?>

                <select name="role" required>
                    <option value="Staff" <?= $selectedRole === 'Staff' ? 'selected' : '' ?>>
                        Staff
                    </option>
                    <option value="Admin" <?= $selectedRole === 'Admin' ? 'selected' : '' ?>>
                        Admin
                    </option>
                </select>

                <label>
                    Password:
                    <?= isset($user) ? '(Leave blank to keep current password)' : '' ?>
                </label>

                <input
                    type="password"
                    name="password"
                    <?= isset($user) ? '' : 'required' ?>
                    minlength="8"
                >

                <?php if (isset($user) && !empty($user['avatar'])): ?>
                    <label>Current Avatar:</label>
                    <img
                        class="avatar-preview"
                        src="<?= base_url('uploads/avatars/' . esc($user['avatar'])) ?>"
                        alt="Current Avatar"
                    >
                <?php endif; ?>

                <label>Avatar:</label>
                <input
                    type="file"
                    name="avatar"
                    accept="image/jpeg,image/png,image/webp"
                >

                <div class="form-actions">
                    <button class="save-button" type="submit">
                        <?= isset($user) ? 'Update Staff Account' : 'Save Staff Account' ?>
                    </button>

                    <a class="back-link" href="<?= site_url('users') ?>">
                        Back to Users
                    </a>
                </div>

            </form>

        </div>
    </section>

</main>

</body>
</html>
