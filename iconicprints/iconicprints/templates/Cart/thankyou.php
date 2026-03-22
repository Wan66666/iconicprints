<h1>Thank you!</h1>

<?php if (!isset($order)): ?>
    <p>We couldn’t find a recent order.</p>
    <?= $this->Html->link('Back to catalogue', ['controller' => 'Products', 'action' => 'catalogue']) ?>
<?php else: ?>
    <p>Your order has been placed successfully.</p>

    <h3>Order #<?= h($order->id) ?></h3>
    <p>
        <strong>Name:</strong> <?= h($order->name) ?><br>
        <strong>Email:</strong> <?= h($order->email) ?><br>
        <strong>Ship to:</strong> <?= h($order->shipping_address) ?><br>
        <strong>Total:</strong> $<?= number_format($order->total_cents/100, 2) ?>
    </p>

    <table class="cart-table">
        <thead>
        <tr>
            <th>Item</th>
            <th style="width:140px;text-align:center;">Qty</th>
            <th style="width:140px;text-align:right;">Unit</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= h($it->product_name) ?></td>
                <td style="text-align:center;"><?= (int)$it->qty ?></td>
                <td style="text-align:right;">$<?= number_format($it->unit_price_cents/100, 2) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p style="margin-top:14px;">
        <?= $this->Html->link('Back to catalogue', ['controller' => 'Products', 'action' => 'catalogue']) ?>
    </p>

<?php endif; ?>
