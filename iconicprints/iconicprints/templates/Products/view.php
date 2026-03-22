<?php
$this->assign('title', $product->name);

$rel = $product->image_url;

if (!$rel) {
    $pattern = WWW_ROOT . 'img' . DS . 'products' . DS . '*' . DS .
        $product->slug . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}';
    $found = glob($pattern, GLOB_BRACE);
    if ($found) {
        $rel = 'products/' . basename(dirname($found[0])) . '/' . basename($found[0]);
    }
}

$rel = $rel ?: 'placeholder-product.jpg';
$fallbackUrl = $this->Url->image('placeholder-product.jpg');
?>

<style>
  .black-btn {
    background-color: #000;
    color: #fff !important;
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    font-size: 1.2rem;
    transition: background-color 0.2s ease;
  }
  .black-btn:hover {
    background-color: #333;
  }

  /* Added rules */
  .product-title {
    color: #000;
    font-weight: 700;
    margin: 0 0 .25rem 0;
  }

  /* Make the Price, Size, Material labels and values black */
  dl dt, dl dd {
    color: #000;
    font-weight: 500;
  }
</style>



<div class="item-sheet" style="max-width:980px;margin:24px auto;">
  <div style="display:grid;grid-template-columns:320px 1fr;gap:24px;align-items:start">
    <?= $this->Html->image($rel, [
        'alt' => $product->name,
        'style' => 'width:100%;border-radius:12px;border:1px solid #eee;',
        'onerror' => "this.onerror=null;this.src='{$fallbackUrl}'"
    ]) ?>
    <div>
        <h1 class="product-title"><?= h($product->name) ?></h1>

      <p style="color:#000;"><?= h($product->description) ?></p>
      <dl style="display:grid;grid-template-columns:100px 1fr;gap:6px 16px;margin:16px 0;">
        <dt>Price</dt><dd>$<?= number_format($product->price_cents/100, 2) ?></dd>
        <dt>Size</dt><dd><?= h($product->size ?: '—') ?></dd>
        <dt>Material</dt><dd><?= h($product->material ?: '—') ?></dd>
      </dl>

      <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-top:16px;">
        <!-- Add to Cart -->
        <?= $this->Form->postLink(
            'Add to Cart',
            ['controller' => 'Cart', 'action' => 'add', $product->id],
            ['class' => 'black-btn']
        ) ?>

          <?php if ($this->Identity->isLoggedIn() && $this->Identity->get('role') === 'customer'): ?>
              <?= $this->Form->postLink(
                  'Add to Wishlist',
                  ['controller' => 'Customers', 'action' => 'addToWishlist', $product->id],
                  ['class' => 'black-btn', 'confirm' => 'Add this product to your wishlist?']
              ) ?>
          <?php endif; ?>


          <!-- Back to Catalogue -->
        <?= $this->Html->link(
            'Back to Catalogue',
            ['action' => 'catalogue'],
            ['class' => 'black-btn']
        ) ?>
      </div>
    </div>
  </div>


</div>
