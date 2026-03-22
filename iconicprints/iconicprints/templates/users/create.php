<?php
$this->assign('title', 'Add New User');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->fetch('title') ?> | IconicPrints</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f5f5;
            color: #111;
        }

        header {
            background: #fff;
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .header-logo {
            max-height: 70px;
            height: auto;
        }

        header h1 {
            font-size: 2rem;
            margin: 0;
        }

        nav {
            background: #fff;
            display: flex;
            justify-content: center;
            gap: 2rem;
            padding: 1rem 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        nav a {
            color: #111;
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
        }

        nav a:hover {
            background: #000;
            color: #fff;
        }

        main {
            max-width: 600px;
            margin: 0 auto;
            padding: 2rem;
        }

        .form-card {
            background: #fff;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            animation: fadeInUp 0.8s ease;
        }

        .form-card h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            font-weight: 700;
        }

        .form-card label {
            font-weight: 600;
            display: block;
            margin-top: 1rem;
        }

        .form-card input {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.8rem;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 1rem;
            transition: border 0.3s, box-shadow 0.3s;
        }

        .form-card input:focus {
            outline: none;
            border-color: #007aff;
            box-shadow: 0 0 0 3px rgba(0,122,255,0.2);
        }

        .form-card button {
            margin-top: 2rem;
            width: 100%;
            padding: 1rem;
            background: #000;
            color: #fff;
            border: none;
            font-size: 1.2rem;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
        }

        .form-card button:hover {
            background: #333;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.3);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-left">
            <?= $this->Html->image('IconicPrints_logo.png', ['alt'=>'IconicPrints Logo','class'=>'header-logo']) ?>
            <h1>Add New User</h1>
        </div>
    </header>

    <nav>
        <a href="<?= $this->Url->build(['controller'=>'Dashboard','action'=>'index']) ?>">Dashboard</a>
        <a href="<?= $this->Url->build(['controller'=>'AdminUsers','action'=>'create']) ?>">Add User</a>
        <a href="<?= $this->Url->build(['controller'=>'Users','action'=>'logout']) ?>">Logout</a>
    </nav>

    <main>
        <?= $this->Flash->render() ?>

        <div class="form-card">
            <?= $this->Form->create($user, ['templates' => [
                'inputContainer' => '{{content}}',
                'inputContainerError' => '{{content}}',
                'error' => '<span class="error">{{content}}</span>',
                'formGroup' => '{{label}}{{input}}',
                'label' => '<label{{attrs}}>{{text}}</label>'
            ]]) ?>
                <h2>Create a New User</h2>
                <?= $this->Form->control('name', ['label' => 'Full Name']) ?>
                <?= $this->Form->control('email', ['label' => 'Email Address']) ?>
                <?= $this->Form->control('password', ['label' => 'Password', 'type' => 'password']) ?>

                <?= $this->Form->button('Create User') ?>
            <?= $this->Form->end() ?>
        </div>
    </main>
</body>
</html>



