<?php
$this->disableAutoLayout();
$this->assign('title', 'Customer Login');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IconicPrints | Customer Login</title>
    <?= $this->Html->css(['normalize.min', 'milligram.min']) ?>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            color: #111;
            background: url('<?= $this->Html->Url->image('back.jpg') ?>') center center / cover no-repeat;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            top:0; left:0;
            width:100%; height:100%;
            background: rgba(0,0,0,0.45);
            z-index:0;
        }
        nav {
            display: flex;
            justify-content: center;
            gap: 2rem;
            padding: 1rem;
            background: rgba(255,255,255,0.95);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: relative;
            z-index: 2;
        }
        nav a {
            text-decoration: none;
            color: #007aff;
            font-weight: 600;
            transition: color 0.3s;
        }
        nav a:hover {
            color: #0056b3;
        }
        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 4rem 2rem;
            z-index: 1;
            position: relative;
        }
        .login-form-container {
            width: 100%;
            max-width: 450px;
            background: rgba(255,255,255,0.97);
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.25);
            color: #111;
            animation: fadeInUp 1s ease;
        }
        .login-form-container h1 {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 2.5rem;
            font-weight: 700;
            color: #000;
        }
        .login-form-container label {
            font-weight: 600;
            margin-top: 1rem;
            display: block;
        }
        .login-form-container input {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.8rem;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 1rem;
            transition: border 0.3s, box-shadow 0.3s;
        }
        .login-form-container input:focus {
            outline: none;
            border-color: #007aff;
            box-shadow: 0 0 0 3px rgba(0,122,255,0.2);
        }
        .login-form-container button {
            margin-top: 2rem;
            width: 100%;
            padding: 1rem;
            background: #000;
            color: #fff;
            border: none;
            font-size: 1.2rem;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
            text-align: center;
        }
        .login-form-container button:hover {
            background: #333;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.3);
        }
        .login-form-container a {
            color: #007aff;
            text-decoration: none;
        }
        .login-form-container a:hover {
            text-decoration: underline;
        }
        .login-form-container .forgot-link {
            display:block;
            margin-top: 0.8rem;
            font-size: 0.95rem;
        }
        .login-form-container p {
            margin-top: 1rem;
        }
        .login-form-container .admin-link {
            margin-top: 1.5rem;
            font-size: 1.25rem;
            font-weight: 700;
        }
        .hero-logo {
            display: block;
            margin: 0 auto 1rem auto;
            max-width: 150px;
            height: auto;
        }
        footer {
            text-align: center;
            padding: 2rem;
            font-size: 0.9rem;
            color: #ccc;
            background: rgba(0,0,0,0.6);
            position: relative;
            z-index: 1;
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
        <a href="<?= $this->Url->build(['controller'=>'Customers','action'=>'login']) ?>">Login</a>
    </nav>

    <main>
        <div class="login-form-container">
            <?= $this->Html->image('IconicPrints_logo.png', ['alt'=>'IconicPrints Logo','class'=>'hero-logo']) ?>
            <h1>Customer Login</h1>
            <p>Access your account to manage orders and designs</p>

            <?= $this->Flash->render() ?>

            <?= $this->Form->create(null, [
                'templates' => [
                    'inputContainer' => '{{content}}',
                    'inputContainerError' => '{{content}}',
                    'error' => '<span class="error">{{content}}</span>',
                    'formGroup' => '{{label}}{{input}}',
                    'label' => '<label{{attrs}}>{{text}}</label>'
                ]
            ]) ?>
                <?= $this->Form->control('email', ['label'=>'Email','placeholder'=>'Enter your email']) ?>
                <?= $this->Form->control('password', ['label'=>'Password','placeholder'=>'Enter your password','type'=>'password']) ?>
                <div class="forgot-link">
                    <?= $this->Html->link('Forgot Password?', ['action'=>'forgot-password']) ?>
                </div>
                <?= $this->Form->button('Login') ?>
            <?= $this->Form->end() ?>

            <p>Dont have an account? <?= $this->Html->link('Sign Up', ['action'=>'signup']) ?></p>

            <div class="admin-link">
                Are you an admin? <?= $this->Html->link('Login here', ['controller'=>'Users','action'=>'login']) ?>
            </div>
        </div>
    </main>

    <?= $this->element('footer'); ?>

</body>
</html>











