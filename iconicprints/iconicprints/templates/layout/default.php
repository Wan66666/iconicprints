<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php
    // Safe page title from Content Blocks with a fallback
    $siteTitle = 'IconicPrints';
    try {
        $siteTitle = h($this->ContentBlock->text('website-title'));
    } catch (\InvalidArgumentException $e) {

    }
    ?>

    <title>
        <?= $siteTitle ?>
        <?= $this->fetch('title') ? ' | ' . $this->fetch('title') : '' ?>
    </title>

    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>

<body>
<nav class="top-nav">
    <div class="top-nav-title" style="display:flex;align-items:center;gap:8px;">
        <a href="<?= $this->Url->build('/') ?>" style="display:flex;align-items:center;gap:8px;text-decoration:none;">
            <?= $this->Html->image('IconicPrints_logo.png', [
                'alt' => 'IconicPrints Logo',
                'style' => 'height:36px;width:auto;vertical-align:middle;'
            ]) ?>
            <span style="font-weight:600;color:#000;">IconicPrints</span>
        </a>
    </div>


    <?php
    // Optional cart count
    $items = (array)$this->getRequest()->getSession()->read('Cart.items');
    $cartQty = 0;
    foreach ($items as $it) {
        $cartQty += (int)($it['qty'] ?? 1);
    }
    ?>

    <div class="top-nav-links">

        <?= $this->Html->link('Dashboard', ['controller' => 'Customers', 'action' => 'dashboard', 'home'], [
            'escape' => false,
            'title' => 'Dashboard',
            'style' => 'color:#000;text-decoration:none;font-weight:600;'
        ]) ?>

        <?= $this->Html->link('Home', ['controller' => 'Pages', 'action' => 'display', 'home'], [
            'escape' => false,
            'title' => 'Home',
            'style' => 'color:#000;text-decoration:none;font-weight:600;'
        ]) ?>


        <?= $this->Html->link('🏴 Products', ['controller' => 'Products', 'action' => 'catalogue'], [
            'escape' => false,
            'title' => 'Catalogue',
            'style' => 'color:#000;text-decoration:none;font-weight:600;'
        ]) ?>

        <a href="<?= $this->Url->build(['controller' => 'Cart', 'action' => 'index']) ?>"
            class="cart-link"
        style="color:#000;text-decoration:none;font-weight:600;">
        🛒 Cart<?= $cartQty ? " ($cartQty)" : '' ?>

    </a>
</div>

</nav>

<main class="main">
    <div class="container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>
</main>

<?= $this->element('footer'); ?>

</body>
</html>
