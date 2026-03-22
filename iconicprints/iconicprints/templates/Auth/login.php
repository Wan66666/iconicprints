<?php
$this->disableAutoLayout();
$this->assign('title', 'Login');

use Cake\Core\Configure;
$debug = Configure::read('debug');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IconicPrints | Login</title>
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
        .login-container {
            background: rgba(255,255,255,0.97);
            padding: 2.5rem 3rem;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.25);
            max-width: 450px;
            width: 100%;
            text-align: center;
            animation: fadeInUp 1s ease;
        }
        .login-container h1 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #000;
            margin-bottom: 0.5rem;
        }
        .login-container p {
            color: #444;
            font-size: 1rem;
            margin-bottom: 2rem;
        }
        .login-container label {
            font-weight: 600;
            display: block;
            text-align: left;
            margin-top: 1rem;
        }
        .login-container input {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.8rem;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 1rem;
            transition: border 0.3s, box-shadow 0.3s;
        }
        .login-container input:focus {
            outline: none;
            border-color: #007aff;
            box-shadow: 0 0 0 3px rgba(0,122,255,0.2);
        }

        /* Primary button (same as contact form "Send Message") */
        .btn-main {
            margin-top: 2rem;
            width: 100%;
            background: #000;
            color: #fff;
            border: none;
            padding: 1rem;
            font-size: 1.2rem;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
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
        }
        .btn-outline:hover {
            background: #000;
            color: #fff;
        }

        /* Flash messages */
        .message {
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            animation: fadeIn 0.5s ease;
        }
        .message-success {
            background: #e6f9ec;
            color: #0a7a2f;
            border-left: 6px solid #2ecc71;
        }
        .message-error {
            background: #fde8e8;
            color: #c0392b;
            border-left: 6px solid #e74c3c;
        }
        .message-info {
            background: #e8f3fd;
            color: #065894;
            border-left: 6px solid #3498db;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-logo {
            display: block;
            margin: 0 auto 1rem auto;
            max-width: 130px;
            height: auto;
        }
        .links {
            margin-top: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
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
</nav>

<main>
    <div class="login-container">
        <?= $this->Html->image('IconicPrints_logo.png', ['alt'=>'IconicPrints Logo', 'class'=>'hero-logo']) ?>
        <h1>Login</h1>
        <p>Sign in to continue to your account</p>

        <?= $this->Flash->render() ?>

        <?= $this->Form->create() ?>
            <label for="email">Email</label>
            <?= $this->Form->control('email', [
                'type' => 'email',
                'label' => false,
                'required' => true,
                'autofocus' => true,
                'placeholder' => 'Enter your email',
                'value' => $debug ? "test@example.com" : "",
            ]) ?>

            <label for="password">Password</label>
            <?= $this->Form->control('password', [
                'type' => 'password',
                'label' => false,
                'required' => true,
                'placeholder' => 'Enter your password',
                'value' => $debug ? '' : '',
            ]) ?>

            <?= $this->Form->button('LOGIN', ['class' => 'btn-main']) ?>
        <?= $this->Form->end() ?>

        <div class="links">
            <?= $this->Html->link('Forgot password?', ['controller'=>'Auth','action'=>'forgetPassword'], ['class'=>'btn-outline']) ?>
            <?= $this->Html->link('Register new user', ['controller'=>'Auth','action'=>'register'], ['class'=>'btn-outline']) ?>
        </div>
    </div>
</main>
<?= $this->element('footer'); ?>


</body>
</html>






