<?php
$this->disableAutoLayout();
$this->assign('title', 'Customer Messages');

/** @var string $status  (passed from controller: all|resolved|unresolved) */
/** @var string $term    (passed from controller: search term) */
$status = $status ?? ($this->getRequest()->getQuery('status') ?? 'all');
$term   = $term   ?? trim((string)$this->getRequest()->getQuery('q') ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->fetch('title') ?> | IconicPrints</title>
    <style>
        body {font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;margin:0;padding:0;background:#f5f5f5;color:#111;}
        header {background:#fff;padding:1rem 2rem;display:flex;align-items:center;gap:1.5rem;box-shadow:0 4px 12px rgba(0,0,0,0.05);}
        .header-logo {max-height:70px;height:auto;}
        header h1 {font-size:2rem;margin:0;}
        nav {background:#fff;display:flex;justify-content:center;gap:2rem;padding:1rem 0;box-shadow:0 2px 8px rgba(0,0,0,0.08);margin-bottom:2rem;}
        nav a {color:#111;text-decoration:none;font-weight:600;padding:.5rem 1rem;border-radius:8px;transition:.3s;}
        nav a:hover {background:#000;color:#fff;}
        main {padding:2rem;max-width:1200px;margin:0 auto;}
        .table-container {overflow-x:auto;margin-top:1rem;}
        table {width:100%;border-collapse:collapse;background:#fff;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,0.1);overflow:hidden;}
        th, td {padding:1rem;text-align:left;}
        th {background:#000;color:#fff;font-weight:600;}
        tr:nth-child(even){background:#f9f9f9;}
        .btn {display:inline-block;padding:.5rem 1rem;margin:.25rem .25rem 1rem 0;background:#000;color:#fff;text-decoration:none;border-radius:8px;font-weight:600;transition:.3s;border:none;cursor:pointer;}
        .btn:hover {background:#333;}
        .btn-outline {background:#fff;color:#000;border:1px solid #000;}
        .filters {display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin:0 0 10px 0;}
        .filters input, .filters select {padding:8px 10px;border:1px solid #ddd;border-radius:8px;font-size:14px;}
        .tabs {display:flex;gap:8px;align-items:center;margin:0 0 12px 0;}
        .tab {padding:8px 12px;border-radius:999px;border:1px solid #ddd;background:#fff;text-decoration:none;color:#111;font-weight:600;}
        .tab.active {background:#000;color:#fff;border-color:#000;}
        footer {text-align:center;padding:2rem;font-size:.9rem;color:#ccc;background:rgba(0,0,0,0.05);margin-top:3rem;}
    </style>
</head>
<body>
<header>
    <?= $this->Html->image('IconicPrints_logo.png', ['alt'=>'IconicPrints Logo','class'=>'header-logo']) ?>
    <h1>Customer Messages</h1>
</header>


<nav>
    <a href="<?= $this->Url->build(['controller'=>'Dashboard','action'=>'index']) ?>">Dashboard</a>
    <a href="<?= $this->Url->build(['controller'=>'Auth','action'=>'logout']) ?>">Logout</a>
</nav>


<main>

    <a class="btn btn-outline" href="<?= $this->Url->build(['controller'=>'Dashboard','action'=>'index']) ?>">←</a>


    <!-- Filter tabs -->
    <div class="tabs">
        <?php
        $base = ['action'=>'index'];
        $tab = function(string $label, string $val) use ($status, $term, $base) {
            $url = $base + ['?' => ['status'=>$val] + ($term !== '' ? ['q'=>$term] : [])];
            $cls = 'tab' . ($status === $val ? ' active' : '');
            return sprintf('<a class="%s" href="%s">%s</a>', $cls, h($this->Url->build($url)), h(ucfirst($label)));
        };
        ?>
        <?= $tab('all','all') ?>
        <?= $tab('unresolved','unresolved') ?>
        <?= $tab('resolved','resolved') ?>
    </div>

    <!-- Search + Apply/Reset -->
    <?= $this->Form->create(null, ['type'=>'get', 'class'=>'filters']) ?>
        <input type="hidden" name="status" value="<?= h($status) ?>">
        <input type="search" name="q" value="<?= h($term) ?>" placeholder="Search messages">
        <button class="btn" type="submit">Apply</button>
        <a class="btn btn-outline" href="<?= $this->Url->build(['action'=>'index']) ?>">Reset</a>
    <?= $this->Form->end() ?>

    <?php if (!empty($enquiries)): ?>
        <div class="table-container">
            <?= $this->Flash->render() ?>
            <table>
                <thead>
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Full Name / Email</th>
                        <th style="width:180px;">Phone</th>
                        <th>Message</th>
                        <th style="width:140px;">Status</th>
                        <th style="width:170px;">Received</th>
                        <th style="width:170px;">Action</th>
                    </tr>
                </thead>
                <tbody>

                    <?php foreach ($enquiries as $e): ?>
                    <tr>
                        <td><?= h($e->id) ?></td>
                        <td>
                            <div style="font-weight:700;"><?= h($e->full_name ?: '—') ?></div>
                            <div style="font-size:.9rem;color:#666;"><?= h($e->email ?: '—') ?></div>
                        </td>
                        <td><?= h($e->phone ?: '—') ?></td>
                        <td><?= h($e->body ?: '—') ?></td>

                        <td>

                            <?php if ($e->resolved): ?>
                                <span class="badge" style="background:#d4edda;color:#155724;">Resolved</span>
                            <?php else: ?>
                                <span class="badge" style="background:#f8d7da;color:#721c24;">Unresolved</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $e->created ? $e->created->i18nFormat('yyyy-MM-dd HH:mm') : '—' ?></td>
                        <td>
                          <?php if (!empty($e->resolved)) : ?>
                            <?= $this->Form->postLink(
                              'Mark Unresolved',
                              ['action' => 'unresolve', $e->id],
                              ['class' => 'btn btn-outline', 'confirm' => 'Change enquiry status?']
                            ) ?>
                          <?php else : ?>
                            <?= $this->Form->postLink(
                              'Mark Resolved',
                              ['action' => 'resolve', $e->id],
                              ['class' => 'btn', 'confirm' => 'Change enquiry status?']
                            ) ?>
                          <?php endif; ?>
                        </td>



                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>


        <div style="margin-top:12px;">

            <?= $this->Paginator->numbers(['templates' => ['number' => '<span class="btn btn-outline">{{text}}</span>']]) ?>

        </div>
    <?php else: ?>
        <p>No messages found.</p>
    <?php endif; ?>
</main>

<?= $this->element('footer'); ?>

</body>
</html>
