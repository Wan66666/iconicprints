<?php
/**
 * Reset Password HTML email template
 *
 * @var \App\View\AppView $this
 * @var string $first_name
 * @var string $last_name
 * @var string $email
 * @var string $nonce
 */
?>
<div class="content">
    <table role="presentation" class="main">
        <tr>
            <td class="wrapper">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td>
                            <h3>Reset your account password</h3>
                            <p>Hi <?= h($first_name) ?>,</p>
                            <p>Thank you for your request to reset the password for your <b>IconicPrints</b> account.</p>
                            <p>To reset your account password, click the button below:</p>
                            <table role="presentation" class="btn btn-primary">
                                <tr>
                                    <td align="center">
                                        <a href="<?= $this->Url->build(
                                            ['controller' => 'Auth', 'action' => 'resetPassword', '?' => ['nonce' => $nonce]],
                                            ['fullBase' => true]
                                        ) ?>" target="_blank">Reset Account Password</a>
                                    </td>
                                </tr>
                            </table>
                            <p>If the button doesn’t work, copy and paste the following link into your browser:</p>
                            <p style="word-break:break-all;">
                                <?= h($this->Url->build(
                                    ['controller' => 'Auth', 'action' => 'resetPassword', '?' => ['nonce' => $nonce]],
                                    ['fullBase' => true]
                                )) ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="footer" style="margin-top:20px;">
        <table role="presentation" width="100%">
            <tr>
                <td class="content-block" style="font-size:13px; color:#555; text-align:center;">
                    This email is addressed to <?= h($first_name) ?> <?= h($last_name) ?> &lt;<?= h($email) ?>&gt;<br>
                    If you did not request a password reset, please ignore this message.<br><br>
                    &copy; <?= date("Y"); ?> IconicPrints. All rights reserved.
                </td>
            </tr>
        </table>
    </div>
</div>

