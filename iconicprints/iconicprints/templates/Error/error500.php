<?php $this->assign('title', 'Server Error'); ?>

<h1 class="error-title">500</h1>
<h2 class="error-subtitle">Something Went Wrong</h2>
<p class="error-message">
    We're having trouble processing your request. Our team has been notified.
    Please try again later or contact us for assistance.
</p>
<div class="error-buttons">
    <?= $this->Html->link('Go to Homepage', '/', ['class' => 'error-btn']) ?>
    <?= $this->Html->link('Contact Us', ['controller' => 'Enquiries', 'action' => 'add'], ['class' => 'error-btn']) ?>
</div>
