<?php
$this->disableAutoLayout();
$this->assign('title', 'Register New User');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IconicPrints | Register</title>
    <?= $this->Html->css(['normalize.min', 'milligram.min']) ?>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #111;
            background: url('<?= $this->Url->image('back.jpg') ?>') center center / cover no-repeat;
            position: relative;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.45);
            z-index: 0;
        }
        nav {
            background: rgba(255,255,255,0.95);
            display: flex;
            justify-content: center;
            gap: 2rem;
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: relative;
            z-index: 2;
        }
        nav a {
            text-decoration: none;
            color: #111;
            font-weight: 600;
            transition: color 0.3s;
        }
        nav a:hover {
            color: #007aff;
        }
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
            padding: 3rem 1rem;
        }
        .register-container {
            background: rgba(255,255,255,0.97);
            padding: 2.5rem 3rem;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.25);
            max-width: 500px;
            width: 100%;
            text-align: center;
            animation: fadeInUp 1s ease;
        }
        .register-container h1 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #000;
            margin-bottom: 0.5rem;
        }
        .register-container p {
            color: #444;
            font-size: 1rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        .register-container label {
            font-weight: 600;
            display: block;
            text-align: left;
            margin-top: 1rem;
        }
        .register-container input,
        .register-container select {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.8rem;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 1rem;
            transition: border 0.3s, box-shadow 0.3s;
        }
        .register-container input:focus {
            outline: none;
            border-color: #007aff;
            box-shadow: 0 0 0 3px rgba(0,122,255,0.2);
        }

        /* Primary and outline button styles */
        .btn-main {
            margin-top: 2rem;
            width: 100%;
            background: #000;
            color: #fff;
            border: none;
            padding: 1rem;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
            line-height: 1.2;
        }
        .btn-main:hover {
            background: #333;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.3);
        }

        .btn-outline {
            display: inline-block;
            border: 2px solid #000;
            border-radius: 10px;
            padding: 0.9rem;
            font-weight: 600;
            text-align: center;
            width: 100%;
            background: #fff;
            color: #000;
            text-decoration: none;
            transition: all 0.3s;
            margin-top: 1rem;
        }
        .btn-outline:hover {
            background: #000;
            color: #fff;
        }

        .hero-logo {
            display: block;
            margin: 0 auto 1rem auto;
            max-width: 130px;
            height: auto;
        }
        footer {
            text-align: center;
            padding: 2rem;
            font-size: 0.9rem;
            color: #ccc;
            background: rgba(0,0,0,0.6);
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<nav>
    <a href="<?= $this->Url->build('/') ?>">Home</a>
    <a href="<?= $this->Url->build(['controller'=>'Enquiries','action'=>'add']) ?>">Contact Us</a>
    <a href="<?= $this->Url->build(['controller'=>'Auth','action'=>'login']) ?>">Login</a>
</nav>

<main>
    <div class="register-container">
        <?= $this->Html->image('IconicPrints_logo.png', ['alt'=>'IconicPrints Logo', 'class'=>'hero-logo']) ?>
        <h1>Register</h1>
        <p>Create your account to access IconicPrints features.</p>

        <?= $this->Flash->render() ?>

        <?= $this->Form->create($user, ['type' => 'file']) ?>

            <label for="email">Email</label>
            <?= $this->Form->control('email', [
                'type' => 'email',
                'label' => false,
                'required' => true,
                'placeholder' => 'Enter your email',
            ]) ?>

            <div style="display:flex; gap:1rem;">
                <div style="flex:1;">
                    <label for="first_name">First Name</label>
                    <?= $this->Form->control('first_name', [
                        'label' => false,
                        'required' => true,
                        'placeholder' => 'First name',
                    ]) ?>
                </div>
                <div style="flex:1;">
                    <label for="last_name">Last Name</label>
                    <?= $this->Form->control('last_name', [
                        'label' => false,
                        'required' => true,
                        'placeholder' => 'Last name',
                    ]) ?>
                </div>
            </div>

            <div style="display:flex; gap:1rem;">
                <div style="flex:1;">
                    <label for="password">Password</label>
                    <?= $this->Form->control('password', [
                        'label' => false,
                        'required' => true,
                        'placeholder' => 'Enter password',
                        'value' => '',
                    ]) ?>
                </div>
                <div style="flex:1;">
                    <label for="password_confirm">Retype Password</label>
                    <?= $this->Form->control('password_confirm', [
                        'type' => 'password',
                        'label' => false,
                        'required' => true,
                        'placeholder' => 'Retype password',
                        'value' => '',
                    ]) ?>
                </div>
            </div>

            <label for="avatar">Upload Avatar</label>
            <?= $this->Form->control('avatar', [
                'type' => 'file',
                'label' => false,
            ]) ?>

            <?= $this->Form->button('Register', ['class' => 'btn-main']) ?>
        <?= $this->Form->end() ?>

        <?= $this->Html->link('Back to Login', ['controller'=>'Auth','action'=>'login'], ['class'=>'btn-outline']) ?>
    </div>
</main>

<?= $this->element('footer'); ?>

</body>
</html>
