<?php
/**
 * @var \App\View\AppView $this
 * @var string|null $token
 */

// Ensure $token is always defined
$token = $token ?? '';

$this->assign('title', 'Reset Password');
?>
<div class="container login">
    <div class="row">
        <div class="column column-50 column-offset-25">
            <div class="users form content">

                <?= $this->Form->create() ?>

                <fieldset>
                    <legend>Reset Your Password</legend>
                    <?= $this->Flash->render() ?>

                    <?= $this->Form->control('new_password', [
                        'type' => 'password',
                        'label' => 'New Password',
                        'required' => true,
                        'autofocus' => true,
                    ]) ?>

                    <?= $this->Form->control('confirm_password', [
                        'type' => 'password',
                        'label' => 'Confirm New Password',
                        'required' => true,
                    ]) ?>
                </fieldset>

                <?= $this->Form->button('Reset Password') ?>
                <?= $this->Form->end() ?>

                <hr class="hr-between-buttons">

                <?= $this->Html->link('Back to Login', [
                    'controller' => 'Auth',
                    'action' => 'login'
                ], ['class' => 'button button-outline']) ?>
            </div>
        </div>
    </div>
</div>


