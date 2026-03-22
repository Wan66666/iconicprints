<?php

$name  = $this->ContentBlock->text('footer-name');
$addr  = $this->ContentBlock->text('footer-address') ;
$phone = $this->ContentBlock->text('footer-phone') ;
$email = $this->ContentBlock->text('footer-email') ;

$phoneHref = preg_replace('/\D+/', '', $phone);
?>

<footer class="site-footer"
        style="text-align:center; padding:16px 0; margin-top:32px;
               border-top:1px solid #e6e6e6; font-size:14px;">
    <div>
        <strong><?= h($name) ?></strong> · <?= h($addr) ?> ·
        <a href="tel:<?= h($phoneHref) ?>"><?= h($phone) ?></a> ·
        <a href="mailto:<?= h($email) ?>"><?= h($email) ?></a>
    </div>
    <div style="font-size:12px; opacity:.75; margin-top:6px;">
        &copy; <?= date('Y') ?> <?= h($name) ?>. All rights reserved.
    </div>
</footer>
