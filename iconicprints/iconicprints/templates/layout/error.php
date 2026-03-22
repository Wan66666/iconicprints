<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->fetch('title') ?> - Your Site Name</title>
    <?= $this->Html->meta('icon') ?>
    <!-- 引入全局样式（与其他页面共享） -->
    <?= $this->Html->css('global.css') ?>
    <style>
        /* 错误页面专用样式（继承全局风格） */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        nav {
            background: #fff;
            padding: 1rem 5%;
            display: flex;
            gap: 2rem;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        nav a {
            color: #000;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        nav a:hover {
            color: #007aff;
        }
        .button-outline {
            padding: 0.5rem 1.5rem;
            border: 2px solid #000;
            border-radius: 60px;
            text-decoration: none;
            color: #000;
            font-weight: 600;
            transition: all 0.3s;
        }
        .button-outline:hover {
            background: #000;
            color: #fff;
        }
        .error-container {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
            background: url('/img/back.jpg') center/cover no-repeat;
        }
        .error-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.35); /* 与首页hero区域遮罩一致 */
            z-index: 0;
        }
        .error-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
        }
        .error-title {
            font-size: 5rem;
            margin: 0 0 1rem;
            color: #fff;
        }
        .error-subtitle {
            font-size: 2rem;
            margin: 0 0 2rem;
        }
        .error-message {
            font-size: 1.2rem;
            margin: 0 0 2rem;
            line-height: 1.6;
        }
        .error-btn {
            padding: 1rem 2.5rem;
            background: #fff;
            color: #000 !important;
            border-radius: 60px; /* 与首页按钮圆角一致 */
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            margin: 0.5rem;
            display: inline-block;
        }
        .error-btn:hover {
            background: #000;
            color: #fff !important;
            transform: translateY(-2px);
        }
        footer {
            background: #000;
            color: #fff;
            padding: 3rem 5%;
            text-align: center;
        }
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <!-- 导航栏（与首页完全一致） -->
    <nav>
        <a href="<?= $this->Url->build('/') ?>">Home</a>
        <a href="<?= $this->Url->build(['controller'=>'Products','action'=>'catalogue']) ?>">Products</a>
        <a href="<?= $this->Url->build(['controller'=>'Enquiries','action'=>'add']) ?>">Contact Us</a>
        <a href="<?= $this->Url->build(['controller'=>'Cart','action'=>'index']) ?>">Cart</a>
        <?php if (!$this->Identity->isLoggedIn()): ?>
            <a href="<?= $this->Url->build(['controller'=>'Customers','action'=>'login']) ?>">Login</a>
            <?= $this->Html->link('Sign Up', ['controller' => 'Customers', 'action' => 'signup'], ['class' => 'button-outline']) ?>
        <?php else: ?>
            <?= $this->Html->link('My Account', ['controller' => 'Customers', 'action' => 'profile'], ['class' => 'button-outline']) ?>
            <?= $this->Html->link('Logout', ['controller' => 'Auth', 'action' => 'logout'], ['class' => 'button-outline']) ?>
        <?php endif; ?>
    </nav>

    <!-- 错误内容区域 -->
    <div class="error-container">
        <div class="error-content">
            <?= $this->fetch('content') ?>
        </div>
    </div>

    <!-- 页脚（与其他页面一致） -->

</body>
</html>
