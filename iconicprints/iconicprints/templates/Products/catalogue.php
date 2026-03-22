<?= $this->Html->css('catalogue', ['block' => true]) ?>
<style>
  /* Dual-handle slider that looks like one bar */
  .ip-range {
    position: relative;
    height: 40px;
    margin-top: 8px;
  }
  .ip-range input[type="range"] {
    position: absolute;
    left: 0; right: 0;
    top: 10px;
    width: 100%;
    background: none;
    pointer-events: none;     /* let thumbs receive events only */
    -webkit-appearance: none;
    appearance: none;
    margin: 0;
  }
  .ip-range input[type="range"]::-webkit-slider-runnable-track {
    height: 6px;
    background: transparent;
  }
  .ip-range input[type="range"]::-moz-range-track {
    height: 6px;
    background: transparent;
  }
  .ip-range input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    pointer-events: auto;     /* thumbs are draggable */
    width: 18px; height: 18px;
    border-radius: 50%;
    border: 2px solid #111;
    background: #fff;
    box-shadow: 0 0 0 2px rgba(0,0,0,.1);
    margin-top: -6px;         /* center on the track */
  }
  .ip-range input[type="range"]::-moz-range-thumb {
    pointer-events: auto;
    width: 18px; height: 18px;
    border-radius: 50%;
    border: 2px solid #111;
    background: #fff;
  }
  /* Static grey track + colored selection fill */
  .ip-range .ip-track,
  .ip-range .ip-fill {
    position: absolute;
    left: 0; right: 0;
    top: 17px;
    height: 6px;
    border-radius: 999px;
  }
  .ip-range .ip-track { background: #e4e4e4; }
  .ip-range .ip-fill  { background: #222; }  /* selection color */
</style>

<?php
$this->assign('title', 'Browse Products');
$cats = $cats ?? [];
?>
<div class="ip-wrap">
    <h1 class="ip-page-title" style="text-align:center; font-weight:700; margin-bottom:30px; font-size:6rem;">
    Product Catalogue
</h1>


    <!-- Back to Dashboard button for logged-in customers -->
    <?php if ($this->request->getSession()->check('Customer.email')): ?>
        <div style="margin-bottom:16px;">
            <?= $this->Html->link(
                '�� Back to Dashboard',
                ['controller' => 'Customers', 'action' => 'dashboard'],
                ['class' => 'ip-btn ip-btn-outline ip-btn-sm']
            ) ?>
        </div>
    <?php endif; ?>

    <div class="ip-catalogue" style="display:grid;gap:24px;grid-template-columns:320px 1fr;">
        <!-- Sidebar: wrap ONLY filters in a GET form -->
        <aside class="ip-side">
            <?= $this->Form->create(null, ['type' => 'get', 'url' => ['action' => 'catalogue']]) ?>

            <h4 style="font-size:1.2rem;">Filter by</h4>

            <div class="ip-filter-group" style="margin-top:12px;">
                <label style="font-weight:600;font-size:1rem;">Category</label>
                <?php foreach ($categories as $slug => $name): ?>
                    <div class="ip-check">
                        <input id="cat-<?= h($slug) ?>" type="checkbox" name="categories[]" value="<?= h($slug) ?>"
                            <?= in_array($slug, $cats, true) ? 'checked' : '' ?>>
                        <label for="cat-<?= h($slug) ?>" style="font-weight:600;font-size:1rem;"><?= h($name) ?></label>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="ip-filter-group" style="margin-top:12px;">
                <label stlye="font-weight:600;font-size:1rem;">Price</label>
                <div class="ip-range">
                    <div class="ip-track"></div>
                    <div class="ip-fill" id="rangeFill"></div>

                    <input id="r-min" type="range"
                        min="<?= $priceMinAll ?>" max="<?= $priceMaxAll ?>"
                        value="<?= h($min ?? $priceMinAll) ?>">

                    <input id="r-max" type="range"
                        min="<?= $priceMinAll ?>" max="<?= $priceMaxAll ?>"
                        value="<?= h($max ?? $priceMaxAll) ?>">
                </div>

                <div class="row" style="display:flex;gap:8px;margin-top:8px;">
                    <input type="number" name="min_price" step="1"
                        value="<?= h($min ?? $priceMinAll) ?>"
                        min="<?= $priceMinAll ?>" max="<?= $priceMaxAll ?>" style="font-size:1rem;flex:1;">
                    <input type="number" name="max_price" step="1"
                        value="<?= h($max ?? $priceMaxAll) ?>"
                        min="<?= $priceMinAll ?>" max="<?= $priceMaxAll ?>" style="font-size:1rem;flex:1;">
                </div>
            </div>

            <div class="ip-filter-group" style="margin-top:12px;">
                <label style="font-weight:600;font-size:1rem;">Size</label>
                <select name="size" style="font-size:1rem;">
                    <option value="">Any</option>
                    <?php foreach ($sizes as $s): ?>
                        <option value="<?= h($s) ?>" <?= $s === $size ? 'selected' : '' ?>><?= h($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="ip-filter-group" style="margin-top:12px;">
                <label style="font-weight:600;font-size:1rem;">Material</label>
                <select name="material" style="font-size:1rem;">
                    <option value="">Any</option>
                    <?php foreach ($materials as $m): ?>
                        <option value="<?= h($m) ?>" <?= $m === $material ? 'selected' : '' ?>><?= h($m) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="ip-actions" style="margin-top:10px;">
                <button type="submit" class="ip-btn ip-btn-primary">Apply Filters</button>
                <?= $this->Html->link('Reset', ['action' => 'catalogue'], ['class' => 'ip-btn ip-btn-outline ip-btn-sm']) ?>
            </div>

            <?= $this->Form->end() ?>
        </aside>

        <!-- Main listing: NOT inside the filters form -->
        <section class="ip-list">

            <!-- separate little GET form for search -->
            <?= $this->Form->create(null, ['type' => 'get', 'url' => ['action' => 'catalogue'], 'templates' => ['inputContainer' => '{{content}}']]) ?>
            <input type="search" name="q" value="<?= h($q) ?>" placeholder="Search products..." style="width:100%;font-size:1rem;">
            <?= $this->Form->end() ?>

            <?php if (empty($products)): ?>
                <div class="message warning" style="margin-top:24px;">No products found with the current filters.</div>
            <?php else: ?>
                <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:24px;margin-top:24px;">
                    <?php foreach ($products as $p): ?>
                        <article class="ip-product-card" style="display:flex;flex-direction:column;border:1px solid #ddd;border-radius:12px;overflow:hidden;padding-bottom:12px;box-shadow:0 4px 8px rgba(0,0,0,0.05);">
                            <?php
                            $imgRel   = $p->image_url ?: 'placeholder-product.jpg';
                            $imgFinal = $this->Url->image($imgRel);
                            ?>
                            <a href="<?= $this->Url->build('/products/'.$p->slug) ?>" style="flex-grow:1;">
                                <img src="<?= $imgFinal ?>" alt="<?= h($p->name) ?>" style="width:100%;height:220px;object-fit:cover;display:block;">
                            </a>

                            <div style="padding:0 12px;margin-top:12px;">
                                <h4 style="margin:0 0 6px 0;"><?= h($p->name) ?></h4>
                                <div style="color:#111;font-weight:700;">$<?= number_format($p->price_cents/100, 2) ?></div>
                            </div>

                            <div style="display:flex;flex-direction:column;gap:8px;margin-top:12px;padding:0 12px;">
                                <?= $this->Html->link(
                                    'View details',
                                    ['controller' => 'Products', 'action' => 'view', $p->slug],
                                    ['class' => 'ip-btn ip-btn-outline ip-btn-sm']
                                ) ?>

                                <?= $this->Form->postLink(
                                    '&#128722; Add to Cart',
                                    ['controller' => 'Cart', 'action' => 'add', (int)$p->id],
                                    [
                                        'class' => 'ip-btn ip-btn-primary ip-btn-sm',
                                        'escapeTitle' => false, // allows the HTML icon markup
                                        'aria-label' => 'Add ' . $p->name . ' to cart'
                                    ]
                                ) ?>

                                <!-- Add to Wishlist button -->
                                <?php if ($this->Identity->isLoggedIn() && $this->Identity->get('role') === 'customer'): ?>
                                    <?= $this->Form->postLink(
                                        'Add to Wishlist',
                                        ['controller' => 'Customers', 'action' => 'addToWishlist', $p->id],
                                        ['class' => 'ip-btn ip-btn-outline ip-btn-sm', 'confirm' => 'Add this product to your wishlist?']
                                    ) ?>
                                <?php endif; ?>

                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>


</div>

<script>
(function(){
    const rMin = document.getElementById('r-min');
    const rMax = document.getElementById('r-max');
    const nMin = document.querySelector('input[name="min_price"]');
    const nMax = document.querySelector('input[name="max_price"]');

    if(!rMin || !rMax) return;

    const minAttr = +rMin.min;
    const maxAttr = +rMin.max;

    const clamp = () => {
        if(+rMin.value > +rMax.value) {
            const mid = Math.round((+rMin.value + rMax.value)/2);
            rMin.value = mid; rMax.value = mid;
        }

        if (+nMin.value > +nMax.value) {
            const mid = Math.round((+nMin.value + +nMax.value)/2);
            nMin.value = mid; nMax.value = mid;
        }
    };

    const updateFill = () => {
        const fill = document.getElementById('rangeFill');
        const a = ( (+rMin.value - minAttr) / (maxAttr - minAttr) ) * 100;
        const b = ( (+rMax.value - minAttr) / (maxAttr - minAttr) ) * 100;
        fill.style.left = a + '%';
        fill.style.right = (100 - b) + '%';
    };

    const syncFromRange = () => {
        nMin.value = rMin.value;
        nMax.value = rMax.value;
        clamp();
        updateFill();
    };

    const syncFromNumber = () => {
        const clampTo = (v) => Math.min(maxAttr, Math.max(minAttr, +v || minAttr));
        rMin.value = clampTo(nMin.value);
        rMax.value = clampTo(nMax.value);
        clamp();
        updateFill();
    };

    const bumpZ = () => {
        if (+rMin.value >= +rMax.value - 1) {
            rMin.style.zIndex = 5; rMax.style.zIndex = 4;
        } else {
            rMin.style.zIndex = 4; rMax.style.zIndex = 5;
        }
    };

    ['input','change'].forEach(evt=>{
        rMin.addEventListener(evt, ()=>{ syncFromRange(); bumpZ(); });
        rMax.addEventListener(evt, ()=>{ syncFromRange(); bumpZ(); });
        nMin.addEventListener(evt, syncFromNumber);
        nMax.addEventListener(evt, syncFromNumber);
    });

    clamp(); updateFill(); bumpZ();
})();
</script>
