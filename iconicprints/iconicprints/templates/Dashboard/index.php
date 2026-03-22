<?php
$this->disableAutoLayout();
$this->assign('title', 'Admin Dashboard');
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
            justify-content: flex-start;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        .header-logo {
            max-height: 70px;
            height: auto;
        }
        header h1 {
            font-size: 2.5rem;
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
        .table-container {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        th, td {
            padding: 1rem;
            text-align: left;
        }
        th {
            background: #000;
            color: #fff;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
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
    <div class="header-left">
        <?= $this->Html->image('IconicPrints_logo.png', ['alt'=>'IconicPrints Logo','class'=>'header-logo']) ?>
        <h1>Admin Dashboard</h1>
    </div>
</header>

<nav>
    <a href="<?= $this->Url->build(['controller'=>'Dashboard','action'=>'index']) ?>">Dashboard</a>

    <a href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Products','action'=>'index']) ?>">Manage Products</a>
    <a href="<?= $this->Url->build(['prefix' => false, 'plugin' => 'ContentBlocks',
        'controller' => 'ContentBlocks', 'action' => 'index']) ?>">Manage Pages</a>


    <a href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Orders','action'=>'index']) ?>">Manage Orders</a>

    <a href="<?= $this->Url->build(['controller'=>'Auth','action'=>'logout']) ?>">Logout</a>
</nav>

<main>
    <a class="btn" href="<?= $this->Url->build(['controller'=>'Enquiries','action'=>'index']) ?>">View Customer Messages</a>

    <h2>All Users</h2>
    <?php if (!empty($users)): ?>
        <div class="table-container">
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Created</th>
                    <th>Modified</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= h($user->id) ?></td>
                        <td><?= h($user->email) ?></td>
                        <td><?= h($user->created) ?></td>
                        <td><?= h($user->modified) ?></td>
                        <td>
                            <a class="btn" href="<?= $this->Url->build(['controller'=>'Users','action'=>'edit', $user->id]) ?>">Edit</a>
                            <a class="btn" href="<?= $this->Url->build(['controller'=>'Users','action'=>'delete', $user->id]) ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>No users found.</p>
    <?php endif; ?>

    <?php if (isset($recentProducts) && count($recentProducts)): ?>
        <h2>Recent Products</h2>
        <div class="table-container">
            <table>
                <thead>
                <tr>
                    <th>Name</th>
                    <th style="width:130px;">Price</th>
                    <th style="width:110px;">Active</th>
                    <th style="width:200px;">Modified</th>
                    <th style="width:220px;">Quick Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recentProducts as $rp): ?>
                    <tr>
                        <td><?= h($rp->name) ?></td>
                        <td>$<?= number_format(((int)$rp->price_cents)/100, 2) ?></td>
                        <td><?= $rp->is_active ? 'Yes' : 'No' ?></td>
                        <td><?= h($rp->modified) ?></td>
                        <td>
                            <?= $this->Form->postLink('Delete', ['prefix'=>'Admin','controller'=>'Products','action'=>'delete',$rp->id], [
                                'class'=>'btn', 'confirm'=>'Delete this product?']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

<?= $this->element('footer'); ?>

</body>
</html>

