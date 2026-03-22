<?php
$this->assign('title', 'Checkout');
?>

<?php if (empty($productRows)): ?>
    <h1>Checkout</h1>
    <p>Your cart is empty.</p>
    <?= $this->Html->link('←', ['action' => 'index']) ?>
<?php else: ?>

    <style>
    :root {
        --ink:#111;
        --muted:#666;
        --line:#e6e6e6;
        --bg:#fff;
        --brand:#111;
    }


      body, h1, h2, h3, h4, h5, h6, p, label, input, textarea, select,
      table, th, td, a, small, strong, div, span {
        color: #000 !important;
      }

      .wrap {
        max-width: 980px;
        margin: 24px auto;
        padding: 0 12px;
      }

      .box {
        background: var(--bg);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 16px;
      }

      .box h2 {
        margin: 0 0 12px;
        font-size: 1.1rem;
        color: #000 !important;
      }


      .muted { color: #000 !important; }

      .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
      }

      .f { margin-bottom: 12px; }
      .f label { display:block; font-weight:600; margin-bottom:6px; }
      .f input, .f textarea, .f select {
        width:100%;
        padding:.7rem .8rem;
        border:1px solid #ddd;
        border-radius:8px;
        font-size:1rem;
      }
      .f input:focus, .f textarea:focus, .f select:focus {
        outline: none;
        border-color: #888;
        box-shadow: 0 0 0 2px rgba(0,0,0,.08);
      }

      .table { width:100%; border-collapse: collapse; }
      .table th, .table td {
        padding: 10px 0;
        border-bottom: 1px solid var(--line);
        text-align: left;
        color: #000 !important; /* ensure black in cells & headers */
      }
      .table th:last-child, .table td:last-child { text-align: right; }

      .row { display:flex; justify-content: space-between; gap:16px; }

      .checkline {
        display:flex;
        align-items:center;
        gap:10px;
      }
      .checkline input { width:18px; height:18px; margin:0; }

      /* Buttons */
      .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        padding: .85rem 1.1rem;
        font-weight: 700;
        text-decoration: none;
        line-height: 1;
        cursor: pointer;
      }
      .btn-primary {
        background: var(--brand);
        color:#fff !important;
        border: none;
      }
      .btn-outline {
        background:#fff;
        color:#000 !important;
        border:1px solid #000;
        font-weight:600;
      }

      @media (max-width: 720px) {
        .grid-2 { grid-template-columns: 1fr; }
      }
      @media (max-width: 520px) {
        .footerbar {
          grid-template-columns: 1fr;
          gap: 10px;
        }
        .footer-actions { justify-content: flex-start; }
      }
    </style>


    <div class="wrap">
        <h1>Checkout</h1>

        <!-- Items Bought -->
        <section class="box">
            <h2>Items</h2>
            <table class="table">
                <thead>
                <tr>
                    <th>Item</th>
                    <th style="width:90px;text-align:center;">Qty</th>
                    <th style="width:120px;text-align:right;">Price</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($productRows as $line): $p = $line['p']; ?>
                    <tr>
                        <td>
                            <strong><?= h($p->name) ?></strong><br>
                            <small class="muted">
                                <?= h($p->size ?: '—') ?><?= ($p->size && $p->material) ? ' · ' : '' ?><?= h($p->material ?: '—') ?>
                            </small>
                        </td>
                        <td style="text-align:center;"><?= (int)$line['qty'] ?></td>
                        <td style="text-align:right;">$<?= number_format($line['line_cents']/100, 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="2" style="text-align:right;"><strong>Subtotal:</strong></td>
                    <td style="text-align:right;"><strong>$<?= number_format($subtotal/100, 2) ?></strong></td>
                </tr>
                </tfoot>
            </table>
        </section>

        <?= $this->Form->create(null, ['id' => 'checkout-form']) ?>

        <!-- Contact & Shipping Add -->
        <section class="box">
            <h2>Contact & Shipping</h2>
            <div class="f">
                <?= $this->Form->control('email', [
                    'label' => 'Email', 'required' => true, 'type' => 'email',
                    'templates' => ['inputContainer' => '{{content}}'], 'placeholder' => 'you@example.com'
                ]) ?>
            </div>
            <div class="f">
                <?= $this->Form->control('name', [
                    'label' => 'Full name', 'required' => true,
                    'templates' => ['inputContainer' => '{{content}}'], 'placeholder' => 'Jane Citizen'
                ]) ?>
            </div>
            <div class="f">
                <?= $this->Form->control('shipping_address', [
                    'type' => 'textarea', 'label' => 'Shipping address', 'rows' => 3, 'required' => true,
                    'templates' => ['inputContainer' => '{{content}}'], 'placeholder' => 'Unit / Street, Suburb'
                ]) ?>
            </div>
            <div class="grid-2">
                <div class="f"><?= $this->Form->control('shipping_city', ['label' => 'City', 'required' => true, 'templates' => ['inputContainer' => '{{content}}']]) ?></div>
                <div class="f"><?= $this->Form->control('shipping_state', ['label' => 'State', 'required' => true, 'templates' => ['inputContainer' => '{{content}}'], 'placeholder' => 'VIC / NSW / …']) ?></div>
            </div>
            <div class="grid-2">
                <div class="f"><?= $this->Form->control('shipping_postcode', ['label' => 'Postcode', 'required' => true, 'templates' => ['inputContainer' => '{{content}}'], 'pattern' => '\d{4}', 'placeholder' => '3000']) ?></div>
                <div class="f"><?= $this->Form->control('shipping_country', ['label' => 'Country', 'required' => true, 'type' => 'select', 'options' => ['AU'=>'Australia','NZ'=>'New Zealand','US'=>'United States','GB'=>'United Kingdom'], 'default' => 'AU', 'templates' => ['inputContainer' => '{{content}}']]) ?></div>
            </div>

            <h2 style="margin-top:24px;">Billing Address</h2>
            <div class="f">
                <?= $this->Form->control('billing_address', ['type'=>'textarea','label'=>'Billing address','rows'=>3,'required'=>true,'templates'=>['inputContainer'=>'{{content}}'],'placeholder'=>'Unit / Street, Suburb']) ?>
            </div>
            <div class="grid-2">
                <div class="f"><?= $this->Form->control('billing_city', ['label'=>'City','required'=>true,'templates'=>['inputContainer'=>'{{content}}']]) ?></div>
                <div class="f"><?= $this->Form->control('billing_state', ['label'=>'State','required'=>true,'templates'=>['inputContainer'=>'{{content}}'],'placeholder'=>'VIC / NSW / …']) ?></div>
            </div>
            <div class="grid-2">
                <div class="f"><?= $this->Form->control('billing_postcode', ['label'=>'Postcode','required'=>true,'templates'=>['inputContainer'=>'{{content}}'], 'pattern'=>'\d{4}','placeholder'=>'3000']) ?></div>
                <div class="f"><?= $this->Form->control('billing_country', ['label'=>'Country','required'=>true,'type'=>'select','options'=>['AU'=>'Australia','NZ'=>'New Zealand','US'=>'United States','GB'=>'United Kingdom'],'default'=>'AU','templates'=>['inputContainer'=>'{{content}}']]) ?></div>
            </div>
            <div class="f checkline">
                <?= $this->Form->checkbox('agree', ['required' => true]) ?>
                <?= $this->Form->label('agree', 'I agree to the Terms & Conditions and Refund Policy') ?>
            </div>
        </section>

        <!-- Place order/ Return -->
        <div class="box footerbar">
            <div class="muted"><strong>Total:</strong> $<?= number_format($subtotal/100, 2) ?></div>

            <div class="footer-actions">
                <?= $this->Form->button('Place order', ['class' => 'btn btn-primary', 'form' => 'checkout-form']) ?>
                <?= $this->Html->link('Back to cart', ['action' => 'index'], ['class' => 'btn btn-outline']) ?>
            </div>
        </div>


        <?= $this->Form->end() ?>
    </div>

    <script>
        // Get the checkbox and billing box
        const same = document.getElementById('billing-same') || document.querySelector('input[name="billing_same_as_shipping"]');
        const billingBox = document.getElementById('billing-box');

        // Get all the shipping and billing fields
        const shippingAddress = document.querySelector('textarea[name="shipping_address"]');
        const shippingCity = document.querySelector('input[name="shipping_city"]');
        const shippingState = document.querySelector('input[name="shipping_state"]');
        const shippingPostcode = document.querySelector('input[name="shipping_postcode"]');
        const shippingCountry = document.querySelector('select[name="shipping_country"]');

        const billingAddress = document.querySelector('textarea[name="billing_address"]');
        const billingCity = document.querySelector('input[name="billing_city"]');
        const billingState = document.querySelector('input[name="billing_state"]');
        const billingPostcode = document.querySelector('input[name="billing_postcode"]');
        const billingCountry = document.querySelector('select[name="billing_country"]');

        function toggleBilling() {
            if (!same || !billingBox) return;

            if (same.checked) {
                // Hide billing fields
                billingBox.style.display = 'none';

                // Copy shipping values to billing fields
                if (billingAddress && shippingAddress) billingAddress.value = shippingAddress.value;
                if (billingCity && shippingCity) billingCity.value = shippingCity.value;
                if (billingState && shippingState) billingState.value = shippingState.value;
                if (billingPostcode && shippingPostcode) billingPostcode.value = shippingPostcode.value;
                if (billingCountry && shippingCountry) billingCountry.value = shippingCountry.value;
            } else {
                // Show billing fields
                billingBox.style.display = '';
            }
        }




        // Listen for changes
        if (same) {
            same.addEventListener('change', toggleBilling);
            toggleBilling(); // Initial state
        }

        // Listen for changes in shipping fields to auto-sync
        if (shippingAddress) shippingAddress.addEventListener('input', syncShippingToBilling);
        if (shippingCity) shippingCity.addEventListener('input', syncShippingToBilling);
        if (shippingState) shippingState.addEventListener('input', syncShippingToBilling);
        if (shippingPostcode) shippingPostcode.addEventListener('input', syncShippingToBilling);
        if (shippingCountry) shippingCountry.addEventListener('change', syncShippingToBilling);
    </script>

<?php endif; ?>
