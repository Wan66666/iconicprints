<?php
$this->disableAutoLayout();
$this->assign('title', 'Manage Orders');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?= $this->Html->charset() ?>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $this->fetch('title') ?> | IconicPrints</title>
  <style>
    body { font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif; margin:0; background:#f5f5f5; color:#111; }
    header { background:#fff; padding:1rem 2rem; display:flex; align-items:center; box-shadow:0 4px 12px rgba(0,0,0,.05); }
    .header-left { display:flex; gap:2rem; align-items:center; }
    .header-logo { max-height:70px; }
    nav { background:#fff; display:flex; justify-content:center; gap:2rem; padding:1rem 0; box-shadow:0 2px 8px rgba(0,0,0,.08); margin-bottom:2rem; }
    nav a { color:#111; text-decoration:none; font-weight:600; padding:.5rem 1rem; border-radius:8px; }
    nav a:hover { background:#000; color:#fff; }
    main { max-width:1200px; margin:0 auto; padding:2rem; }
    .row { display:flex; gap:12px; flex-wrap:wrap; align-items:center; }
    .card { background:#fff; border:1px solid #ddd; border-radius:12px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,.05); }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:12px 14px; border-bottom:1px solid #eee; text-align:left; }
    th { background:#111; color:#fff; position:sticky; top:0; }
   .btn {
        display: inline-block;
      padding: 8px 14px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      background: #000;
      color: #fff;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .btn:hover {
      background: #333;
      color: #fff;
    }

    .badge { display:inline-block; padding:3px 8px; border-radius:999px; font-size:.8rem; font-weight:700; }
    .b-paid{ background:#e8fff0; color:#0a8a40; border:1px solid #bde7ca;}
    .b-new{ background:#eef; color:#213; border:1px solid #cfe;}
    .b-preparing{ background:#fff7e6; color:#b06a00; border:1px solid #ffe1ad;}
    .b-shipped{ background:#e6f3ff; color:#005fb0; border:1px solid #bdddff;}
    .b-completed{ background:#e9ffe9; color:#1a7a1a; border:1px solid #bff0bf;}
    .b-cancelled{ background:#ffe9e9; color:#b01a1a; border:1px solid #ffc2c2;}
    .filters input, .filters select { padding:8px 10px; border:1px solid #ddd; border-radius:8px; font-size:14px; }
  </style>
</head>
<body>
<header>
  <div class="header-left">
    <?= $this->Html->image('IconicPrints_logo.png', ['alt'=>'IconicPrints Logo','class'=>'header-logo']) ?>
    <h1>Manage Orders</h1>
  </div>
</header>

<nav>
  <a href="<?= $this->Url->build(['prefix' => false, 'controller'=>'Dashboard','action'=>'index']) ?>">Dashboard</a>
  <a href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Products','action'=>'index']) ?>">Manage Products</a>
    <a href="<?= $this->Url->build(['prefix' => false, 'plugin' => 'ContentBlocks',
        'controller' => 'ContentBlocks', 'action' => 'index']) ?>">Manage Pages</a>
  <a href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Orders','action'=>'index']) ?>">Manage Orders</a>
  <a href="<?= $this->Url->build(['prefix' => false,'controller'=>'Auth','action'=>'logout']) ?>">Logout</a>
</nav>

<main>
  <?= $this->Flash->render() ?>

  <div class="card" style="padding:16px; margin-bottom:16px;">
    <?= $this->Form->create(null, ['type'=>'get', 'class'=>'filters']) ?>
      <div class="row">
        <input type="search" name="q" value="<?= h($q ?? '') ?>" placeholder="Search orders">
        <select name="payment_status">
          <option value="">Payment: Any</option>
          <?php foreach (['paid','unpaid','refunded'] as $ps): ?>
            <option value="<?= $ps ?>" <?= ($pay??'')===$ps?'selected':'' ?>><?= ucfirst($ps) ?></option>
          <?php endforeach; ?>
        </select>
        <select name="fulfilment_status">
          <option value="">Fulfilment: Any</option>
          <?php foreach (['new','shipped','completed','cancelled'] as $fs): ?>
            <option value="<?= $fs ?>" <?= ($ful??'')===$fs?'selected':'' ?>><?= ucfirst($fs) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Apply</button>
        <?= $this->Html->link('Reset', ['action'=>'index'], ['class'=>'btn']) ?>
      </div>
    <?= $this->Form->end() ?>
  </div>

  <div class="card">
    <?php if (empty($orders)): ?>
      <div style="padding:16px;">No orders found with the current filters.</div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th style="width:80px;">#</th>
            <th>Customer</th>
            <th>Shipping Address</th>
            <th style="width:140px;">Total</th>
            <th style="width:130px;">Payment</th>
            <th style="width:220px;">Fulfilment</th>

            <th style="width:130px;">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td><?= h($o->id) ?></td>
            <td>
              <div style="font-weight:700;"><?= h($o->name ?: '—') ?></div>
              <div style="font-size:.9rem;color:#666;"><?= h($o->email) ?></div>
            </td>
            <td><?= h($o->shipping_address ?: '—') ?></td>
            <td>$<?= number_format(($o->total_cents ?? 0)/100, 2) ?></td>
            <td>
              <span class="badge b-<?= $o->payment_status === 'paid' ? 'paid' : 'new' ?>">
                <?= ucfirst($o->payment_status ?? 'n/a') ?>
              </span>
            </td>
            <td>
              <?= $this->Form->create(null, [
                'url' => ['action'=>'status', $o->id],
                'style'=>'display:flex;gap:8px;align-items:center;'
              ]) ?>
                <select name="fulfilment_status">
                  <?php foreach (['new','shipped','completed','cancelled'] as $opt): ?>
                    <option value="<?= $opt ?>" <?= ($o->fulfilment_status===$opt)?'selected':'' ?>>
                      <?= ucfirst($opt) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn" style="padding:6px 10px;">Update</button>
              <?= $this->Form->end() ?>
            </td>

            <td>
              <?= $this->Html->link('View', ['action'=>'view', $o->id], ['class'=>'btn']) ?>

            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <div style="padding:12px 16px; color:#666; font-size:.9rem;">
        Showing <?= count($orders) ?> order<?= count($orders) === 1 ? '' : 's' ?>.
      </div>
    <?php endif; ?>
  </div>
</main>

<?= $this->element('footer'); ?>

</body>
</html>
