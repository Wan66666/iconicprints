<?php
$this->disableAutoLayout();
$this->assign('title', 'Billboards');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IconicPrints | Billboards</title>
    <?= $this->Html->css(['normalize.min', 'milligram.min']) ?>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            margin: 0;
            background: url('<?= $this->Html->Url->image('back.jpg') ?>') center center / cover no-repeat;
            color: #111;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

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

        nav a:hover {
            color: #007aff;
        }

        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 3rem 2rem 5rem;
            gap: 3rem;
            width: 100%;
            box-sizing: border-box;
        }

        h1.page-title {
            font-size: 2.5rem;
            color: #007aff;
            margin-bottom: 2rem;
            text-align: center;
        }

        .billboards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2.5rem;
            width: 100%;
            max-width: 1200px;
        }

        .billboard-card {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 1.5rem;
        }

        .billboard-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.18);
        }

        .billboard-card img {
            width: 100%;
            max-width: 260px;
            height: auto;
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .billboard-card h2 {
            font-size: 1.5rem;
            color: #000;
            margin-bottom: 0.5rem;
        }

        .billboard-card p {
            font-size: 1rem;
            color: #555;
            margin-bottom: 1.2rem;
        }

        .billboard-card a {
            padding: 0.8rem 1.5rem;
            background: #000;
            color: #fff;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .billboard-card a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,122,255,0.4);
        }

        footer {
            text-align: center;
            padding: 2rem;
            font-size: 0.9rem;
            color: #aaa;
            margin-top: auto;
        }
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
        <h1 class="page-title">Choose Your Billboards</h1>

        <div class="billboards-grid">
            <?php
            $billboards = [
                ['title'=>'Outdoor Advertising', 'description'=>'High visibility roadside billboards.', 'image'=>'digital.png'],
                ['title'=>'Digital LED', 'description'=>'Dynamic LED screens for modern ads.', 'image'=>'outdoor.jpg'],
                ['title'=>'Event/Promotional', 'description'=>'Temporary setups for events.', 'image'=>'event.webp'],
                ['title'=>'Storefront/Shopfront', 'description'=>'Mounted outside stores to attract customers.', 'image'=>'store.jpg'],
            ];
            foreach ($billboards as $board): ?>
                <div class="billboard-card">
                    <?= $this->Html->image($board['image'], ['alt'=>$board['title']]) ?>
                    <h2><?= h($board['title']) ?></h2>
                    <p><?= h($board['description']) ?></p>
                    <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'catalogue', '?' => ['category' => 'flags']]) ?>">
                        Buy Now
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?= $this->element('footer'); ?>

</body>
</html>
