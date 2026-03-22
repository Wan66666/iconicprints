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

$cakeDescription = 'CakePHP: the rapid development php framework';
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

    table, th, td {
        color: #000;
    }
</style>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= h('Admin Dashboard') ?>


    </title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>

<nav class="top-nav" style="padding:12px;">
    <div style="display:flex;gap:12px;align-items:center;">
        <?= $this->Html->link('←', '/admin', ['class'=>'black-btn']) ?>


    </div>
</nav>


<header style="text-align:center;margin:16px 0;">
    <h1><?= h($this->fetch('title') ?? 'Admin Dashboard') ?></h1>

</header>

<main class="main">
    <div class="container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>
</main>

<?= $this->element('footer'); ?>


</body>
</html>
