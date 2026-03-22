<?php
$this->assign('title', 'My Wishlist');
?>
<style>
  .black-btn {
    background-color: #000;
    color: #fff !important;
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    font-size: 1.2rem;
    transition: background-color 0.2s ease;
    cursor: pointer;
  }

  .black-btn:hover {
    background-color: #333;
  }
</style>

<div style="margin-bottom:16px;">
    <?= $this->Html->link(
        '←',
        ['controller' => 'Customers', 'action' => 'dashboard'],
        ['class' => 'ip-btn ip-btn-outline ip-btn-sm']
    ) ?>
</div>

<h1 style="color:#000; font-weight:700;">My Wishlist</h1>

<?php if ($wishlistItems->isEmpty()): ?>
    <p style="color:#000;">
        Your wishlist is empty.
        <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'catalogue']) ?>" style="color:#000; font-weight:600;">
            Browse products
        </a>
    </p>
<?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:24px;">
        <?php foreach ($wishlistItems as $item):
            $product = $item->product;

            // Determine image path like view.php
            $rel = $product->image_url;
            if (!$rel) {
                $pattern = WWW_ROOT . 'img' . DS . 'products' . DS . '*' . DS .
                    $product->slug . '.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}';
                $found = glob($pattern, GLOB_BRACE);
                if ($found) {
                    $rel = 'products/' . basename(dirname($found[0])) . '/' . basename($found[0]);
                }
            }
            $rel = $rel ?: 'placeholder-product.jpg';
            $fallbackUrl = $this->Url->image('placeholder-product.jpg');
        ?>
        <div class="ip-product-card" style="border:1px solid #ddd;border-radius:12px;overflow:hidden;padding:12px;box-shadow:0 4px 8px rgba(0,0,0,0.05);">
            <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view', $product->slug]) ?>">
                <?= $this->Html->image($rel, [
                    'alt' => $product->name,
                    'style' => 'width:100%;height:220px;object-fit:cover;',
                    'onerror' => "this.onerror=null;this.src='{$fallbackUrl}'"
                ]) ?>
            </a>
            <h4 style="margin:8px 0 4px 0;color:#000;"><?= h($product->name) ?></h4>
            <div style="color:#000;font-weight:700;margin-bottom:8px;">
                $<?= number_format($product->price_cents / 100, 2) ?>
            </div>
            <?= $this->Form->postLink(
                'Remove',
                ['controller' => 'Wishlists', 'action' => 'delete', $item->id],
                ['class' => 'black-btn', 'confirm' => 'Remove from wishlist?']
            ) ?>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
