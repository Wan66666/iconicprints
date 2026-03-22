<?php
$this->disableAutoLayout();
$this->assign('title', 'Order #'.$order->id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?= $this->Html->charset() ?>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $this->fetch('title') ?> | IconicPrints</title>
  <style>
    body { font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif; margin:0; background:#f5f5f5; color:#111; }
    main { max-width:1000px; margin:20px auto; background:#fff; border:1px solid #ddd; border-radius:12px; padding:20px; }
    h1 { margin-top:0; }
    table { width:100%; border-collapse:collapse; margin-top:12px; }
    th, td { padding:10px; border-bottom:1px solid #eee; text-align:left; }
    th { background:#111; color:#fff; }
    .row { display:flex; gap:24px; flex-wrap:wrap; }
    .box { flex:1; min-width:280px; border:1px solid #eee; border-radius:8px; padding:12px; }
    .btn { display:inline-block; padding:8px 12px; border-radius:8px; background:#000; color:#fff; text-decoration:none; font-weight:600; }
  </style>
</head>
<body>
<main>
  <div style="margin-bottom:12px;">
    <?= $this->Html->link('←', ['action'=>'index'], ['class'=>'btn']) ?>
  </div>

  <h1>Order #<?= h($order->id) ?></h1>

  <div class="row">
    <div class="box">
      <h3>Customer</h3>
      <div><strong><?= h($order->name ?: '—') ?></strong></div>
      <div><?= h($order->email) ?></div>
    </div>
    <div class="box">
      <h3>Shipping</h3>
      <div><?= nl2br(h($order->shipping_address ?: '—')) ?></div>
    </div>
    <div class="box">
      <h3>Summary</h3>
      <div>Total: <strong>$<?= number_format(($order->total_cents ?? 0)/100, 2) ?></strong></div>
      <div>Payment: <?= h(ucfirst($order->payment_status ?? 'n/a')) ?></div>
      <div>Fulfilment: <?= h(ucfirst($order->fulfilment_status ?? 'n/a')) ?></div>

    </div>
  </div>

  <h3 style="margin-top:24px;">Items</h3>
  <table>
    <thead>
      <tr><th>#</th><th>Product</th><th>Unit Price</th><th>Qty</th><th>Line Total</th></tr>
    </thead>
    <tbody>
      <?php $n=1; foreach ($items as $it): ?>
        <tr>
          <td><?= $n++ ?></td>
          <td><?= h($it->product_name) ?></td>
          <td>$<?= number_format(($it->unit_price_cents ?? 0)/100, 2) ?></td>
          <td><?= h($it->qty) ?></td>
          <td>$<?= number_format((($it->unit_price_cents ?? 0) * (int)$it->qty)/100, 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<?= $this->element('footer'); ?>
</body>
</html>
