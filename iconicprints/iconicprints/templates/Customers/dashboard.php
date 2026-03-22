<?php
$this->disableAutoLayout();
$this->assign('title', 'Customer Dashboard');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->fetch('title') ?> | IconicPrints</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
            color: #111;
        }

        header {
            background: #fff;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            gap: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .header-logo {
            max-height: 70px;
            height: auto;
        }

        header h1 {
            font-size: 2rem;
            margin: 0;
        }

        nav {
            background: #fff;
            display: flex;
            justify-content: center;
            gap: 2rem;
            padding: 1rem 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        nav a {
            color: #111;
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
        }

        nav a:hover {
            background: #000;
            color: #fff;
        }

        main {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        .dashboard-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            margin: 0.25rem 0;
            background: #000;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn:hover {
            background: #333;
        }

        footer {
            text-align: center;
            padding: 2rem;
            font-size: 0.9rem;
            color: #ccc;
            background: rgba(0,0,0,0.05);
            margin-top: 3rem;
        }
    </style>
</head>
<body>

<header>
    <?= $this->Html->image('IconicPrints_logo.png', ['alt'=>'IconicPrints Logo','class'=>'header-logo']) ?>
    <h1>Customer Dashboard</h1>
</header>

<nav>
    <a href="<?= $this->Url->build(['action'=>'dashboard']) ?>">Dashboard</a>
    <a href="<?= $this->Url->build(['controller'=>'Auth','action'=>'logout']) ?>">Logout</a>
    <?= $this->Html->link(
        'View My Wishlist',
        ['controller' => 'Customers', 'action' => 'wishlist'],
        ['class' => 'ip-btn ip-btn-outline']
    ) ?>

</nav>

<main>
    <div class="dashboard-card">
        <h2>Welcome, <?= h($customer->username ?? $customer->email ?? 'Customer') ?>!</h2>
        <p>You are logged in as <strong><?= h($customer->email ?? 'user') ?></strong>.</p>
        <p>From here, you can browse products and view your wishlist.</p>
        <a href="<?= $this->Url->build(['controller'=>'Products','action'=>'catalogue']) ?>" class="btn">Browse Products</a>
        <a href="<?= $this->Url->build(['action'=>'wishlist']) ?>" class="btn">View Wishlist</a>
    </div>
</main>

<?= $this->element('footer'); ?>


</body>
</html>



