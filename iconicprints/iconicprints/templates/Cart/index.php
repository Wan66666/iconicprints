<h1 style="
  text-align: center;
  font-weight: 800;
  font-size: 3.5rem;
  margin-bottom: 40px;
  color: #000;
  letter-spacing: -1px;
">
  🛒 Your Cart
</h1>

<style>
  :root {
    --black: #000;
    --white: #fff;
    --gray: #777;
    --light: #f6f6f6;
  }

  body, h1, h2, h3, h4, h5, h6, p, label, input, textarea, select,
  table, th, td, a, small, strong, div, span {
    color: #000 !important;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
  }

  .cart-table {
    width: 100%;
    border-collapse: collapse;
    background: var(--white);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 0 25px rgba(0,0,0,0.05);
  }

  .cart-table th, .cart-table td {
    padding: 18px 14px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
  }

  .cart-table th {
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.9rem;
    letter-spacing: 0.5px;
    color: var(--gray) !important;
  }

  .cart-table tr:last-child td {
    border-bottom: none;
  }

  .black-btn {
    background-color: var(--black);
    color: var(--white) !important;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    font-size: 1rem;
    transition: all 0.25s ease;
  }

  .black-btn:hover {
    background-color: #333;
    transform: translateY(-1px);
  }

  .white-btn {
    background-color: var(--white);
    color: var(--black) !important;
    border: 1px solid var(--black);
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    font-size: 1rem;
    transition: all 0.25s ease;
  }

  .white-btn:hover {
    background-color: var(--light);
    transform: translateY(-1px);
  }

  .qtybtn {
    border: none;
    background: var(--black);
    color: var(--white);
    font-size: 1rem;
    font-weight: 600;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .qtybtn:hover {
    background: #333;
  }

  .cart-footer {
    margin-top: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
  }

  .cart-footer strong {
    font-size: 1.2rem;
  }

  .cart-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  footer {
    text-align: center;
    padding: 25px 0;
    margin-top: 50px;
    border-top: 1px solid #ddd;
    font-size: 14px;
    color: #444;
  }

  footer div {
    margin-top: 6px;
  }

  @media (max-width: 600px) {
    .cart-footer {
      flex-direction: column;
      align-items: flex-start;
    }
    .cart-actions {
      width: 100%;
      justify-content: flex-start;
    }
  }
</style>


<?php if (empty($lines)): ?>
  <p style="text-align:center; font-size:1.2rem; color:#555;">Your cart is empty.</p>
  <div style="text-align:center; margin-top:20px;">
    <?= $this->Html->link('← Back to Shop', ['controller'=>'Products','action'=>'catalogue'], ['class'=>'white-btn']) ?>
  </div>

<?php else: ?>

  <table class="cart-table">
    <thead>
      <tr>
        <th>Item</th>
        <th style="width:140px;text-align:center;">Qty</th>
        <th style="width:140px;text-align:right;">Price</th>
        <th style="width:110px;"></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($lines as $line): $p = $line['p']; ?>
        <tr>
          <td>
            <strong style="font-size:1.1rem;"><?= h($p->name) ?></strong><br>
            <small style="color:#555;">
              <?= h($p->size ?: '—') ?><?= ($p->size && $p->material) ? ' · ' : '' ?><?= h($p->material ?: '—') ?>
            </small><br>
            <div style="margin-top:10px;">
              <?= $this->Html->link('View details', ['controller'=>'Products','action'=>'view',$p->slug], ['class'=>'white-btn']) ?>
            </div>
          </td>

          <td style="text-align:center;">
            <?= $this->Form->postLink('–', ['action'=>'dec', $p->id], ['class'=>'qtybtn']) ?>
            <span style="display:inline-block;width:30px;text-align:center;font-weight:600;"><?= (int)$line['qty'] ?></span>
            <?= $this->Form->postLink('+', ['action'=>'inc', $p->id], ['class'=>'qtybtn']) ?>
          </td>

          <td style="text-align:right;">
            $<?= number_format($line['line_cents'] / 100, 2) ?>
          </td>

          <td style="text-align:right;">
            <?= $this->Form->postLink('Remove', ['action'=>'remove', $p->id], ['class'=>'white-btn']) ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>

    <tfoot>
      <tr>
        <td colspan="2" style="text-align:right;"><strong>Subtotal:</strong></td>
        <td style="text-align:right;"><strong>$<?= number_format($total / 100, 2) ?></strong></td>
        <td></td>
      </tr>
    </tfoot>
  </table>

  <div class="cart-footer">
    <div><strong>Total:</strong> $<?= number_format($total / 100, 2) ?></div>
    <div class="cart-actions">
      <?= $this->Html->link('Checkout', ['action' => 'checkout'], ['class' => 'black-btn']) ?>
      <?= $this->Html->link('Continue Shopping', ['controller'=>'Products','action'=>'catalogue'], ['class' => 'white-btn']) ?>
      <?= $this->Form->postLink('Clear Cart', ['action'=>'clear'], ['class'=>'white-btn']) ?>
    </div>
  </div>


<?php endif; ?>



