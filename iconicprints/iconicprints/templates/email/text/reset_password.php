<?php
/**
 * Reset Password text email template
 */
?>
Reset your account password
===========================

Hi <?= h($first_name) ?>,

Thank you for your request to reset the password of your IconicPrints account.

To reset your password, visit this link:
<?= $this->Url->build(
    ['controller' => 'Auth', 'action' => 'resetPassword', '?' => ['nonce' => $nonce]],
    ['fullBase' => true]
) ?>


If you did not request this, please ignore this message.

© <?= date("Y"); ?> IconicPrints

