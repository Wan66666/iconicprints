<?php
/**
 * App override for ContentBlocks layout
 */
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
    <title><?= h($this->fetch('title') ?: 'Content Blocks') ?></title>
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

<main class="main">
    <div class="container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>
</main>
    <?= $this->element('footer'); ?>
</body>
</html>
