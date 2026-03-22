<?php
$this->disableAutoLayout();
$this->assign('title', 'Flags');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IconicPrints | Flags</title>
    <?= $this->Html->css(['normalize.min', 'milligram.min']) ?>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: url('<?= $this->Html->Url->image('back.jpg') ?>') center center / cover no-repeat;
            scroll-behavior: smooth;
            color: #111;
        }

        /* Navigation */
        nav {
            display: flex;
            justify-content: center;
            gap: 2rem;
            padding: 1rem 2rem;
            background: rgba(255,255,255,0.95);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        nav a {
            text-decoration: none;
            color: #111;
            font-weight: 600;
            transition: color 0.3s;
        }
        nav a:hover { color: #007aff; }

        /* Main content */
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 4rem 2rem 5rem;
            gap: 3rem;
            width: 100%;
            box-sizing: border-box;
        }

        /* Page title */
        h1.page-title {
            font-size: 6rem;
            font-weight: 900;
            color: #fff;
            text-align: center;
            letter-spacing: -2px;
            margin-bottom: 2rem;
            font-family: -apple-system, "Helvetica Neue", "San Francisco", Arial, sans-serif;
            text-transform: uppercase;
            text-shadow: 0 2px 6px rgba(0,0,0,0.15);
            animation: fadeInUp 1s ease;
        }

        /* Flags grid */
        .flags-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2.5rem;
            width: 100%;
            max-width: 1200px;
        }

        /* Flag cards */
        .flag-card {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 1.5rem;
        }

        .flag-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.18);
        }

        .flag-card img {
            width: 100%;
            height: 260px; /* fixed height for uniformity */
            object-fit: cover; /* ensures image fills the space */
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .flag-card h2 {
            font-size: 1.5rem;
            color: #000;
            margin-bottom: 0.5rem;
        }

        .flag-card p {
            font-size: 1rem;
            color: #555;
            margin-bottom: 1.2rem;
        }

        .flag-card a {
            padding: 0.8rem 1.5rem;
            background: #000;
            color: #fff;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .flag-card a:hover {
            background: #333;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.3);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem;
            color: #fff;
            background: rgba(0,0,0,0.65);
        }
        footer .footer-info {
            max-width: 800px;
            margin: 0 auto;
            font-size: 14px;
            line-height: 1.6;
        }
        footer .footer-info a {
            color: #fff;
            text-decoration: underline;
        }
        footer .footer-info a:hover {
            color: #007aff;
        }
        footer .footer-info .copyright {
            font-size: 12px;
            opacity: 0.7;
            margin-top: 6px;
        }

        /* Fade in animation */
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
    <a href="<?= $this->Url->build(['controller'=>'Customers','action'=>'login']) ?>">Customer Login</a>
    <a href="<?= $this->Url->build(['controller'=>'Users','action'=>'login']) ?>">Admin Login</a>
</nav>

<main>
    <h1 class="page-title">Choose Your Flags</h1>

    <div class="flags-grid">
        <?php if (!empty($flags)): ?>
            <?php foreach ($flags as $flag): ?>
                <div class="flag-card">
                    <?= $this->Html->image($flag['image'], ['alt' => $flag['title']]) ?>
                    <h2><?= h($flag['title']) ?></h2>
                    <p><?= h($flag['description']) ?></p>
                    <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'catalogue', '?' => ['category' => 'flags']]) ?>">
                        Buy Now
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; width:100%;">No flags available at the moment.</p>
        <?php endif; ?>
    </div>
</main>
<?= $this->element('footer'); ?>

</body>
</html>



