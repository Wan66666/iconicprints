<?php
$this->disableAutoLayout();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IconicPrints</title>
    <?= $this->Html->css(['normalize.min', 'milligram.min']) ?>
    <style>
        html, body {
            margin:0; padding:0; height:100%;
            font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
            scroll-behavior:smooth;
        }
        nav {
            position:fixed; top:0; left:0; width:100%;
            background:rgba(255,255,255,0.95);
            display:flex; justify-content:center; align-items:center; gap:2rem;
            padding:1rem; z-index:100;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }
        nav a { text-decoration:none; color:#111; font-weight:600; }
        nav a:hover { color:#007aff; }

        .button-outline {
            padding: 0.5rem 1rem;
            border: 2px solid #000;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            color: #000;
            transition: background 0.3s, color 0.3s;
        }
        .button-outline:hover {
            background: #000;
            color: #fff;
        }

        #hero {
            height:100vh;
            background:url('<?= $this->Url->image('back.jpg') ?>') center/cover no-repeat;
            display:flex; flex-direction:column; justify-content:center; align-items:center;
            color:#fff; text-align:center; position:relative; padding-top:4rem;
        }
        #hero::before {
            content:''; position:absolute; inset:0;
            background:rgba(0,0,0,0.35); z-index:0;
        }
        #hero h1,#hero p,#hero button { position:relative; z-index:1; }
        #hero h1 { font-size:10rem; font-weight:900; margin:0; }
        #hero p { font-size:2.5rem; margin:1rem 0 2rem; }

        .buy-btn {
            display:flex; align-items:center; justify-content:center;
            padding:2rem 5rem; font-size:2rem; border-radius:60px;
            border:none; background:#fff; color:#000; cursor:pointer; transition:all .3s;
        }
        .buy-btn:hover { background:#333; color:#fff; transform:translateY(-2px); }

        #about {
            min-height:100vh; background:#f8f9fa;
            display:flex; flex-direction:column; justify-content:center; align-items:center;
            padding:6rem 2rem; text-align:center; overflow:hidden;
        }
        #about h2 { font-size:3.5rem; margin-bottom:2rem; color:#111; }
        #about p { max-width:800px; font-size:1.6rem; line-height:1.7; color:#444; margin-bottom:3rem; }

        .fun-fact-container { width:80%; max-width:800px; overflow:hidden; position:relative; }
        .fun-fact-track { display:flex; transition:transform .8s ease-in-out; }
        .fun-fact-card {
            flex:0 0 100%; background:linear-gradient(135deg,#fff,#e0eaff);
            padding:3rem 4rem; border-radius:25px;
            box-shadow:0 8px 15px rgba(0,0,0,0.08);
            font-size:1.8rem; color:#222; font-weight:500;
            display:flex; align-items:center; justify-content:center; min-height:160px;
        }
        .carousel-dots { margin-top:1.5rem; display:flex; gap:.8rem; justify-content:center; }
        .carousel-dots span { width:12px; height:12px; border-radius:50%; background:#ccc; transition:background .3s; }
        .carousel-dots span.active { background:#007aff; }

        #buy-options {
            min-height:100vh;
            background:url('<?= $this->Url->image('black&white_flag.gif') ?>') center/cover no-repeat;
            display:flex; flex-direction:column; justify-content:center; align-items:center;
            gap:3rem; color:#fff; text-align:center; position:relative;
        }
        #buy-options::before { content:''; position:absolute; inset:0; background:rgba(0,0,0,0.5); z-index:0; }
        #buy-options h2, #buy-options .option-btn { position:relative; z-index:1; }
        #buy-options h2 { font-size:3.5rem; margin-bottom:2rem; }

        .option-btn {
            font-size:2rem; padding:1.5rem 3rem; border-radius:12px;
            border:none; background:rgba(0,0,0,0.6); color:#fff;
            text-decoration:none; transition:all .3s;
        }
        .option-btn:hover { background:#333; }

        footer { text-align:center; padding:2rem; color:#fff; background:rgba(0,0,0,0.65); }
        footer .footer-info { max-width:800px; margin:0 auto; font-size:14px; line-height:1.6; }
        footer .footer-info a { color:#fff; text-decoration:underline; }
        footer .footer-info a:hover { color:#007aff; }
        footer .footer-info .copyright { font-size:12px; opacity:.7; margin-top:6px; }
    </style>
</head>
<body>
<nav>
    <a href="#hero">Home</a>
    <a href="#about">About Us</a>
    <a href="#buy-options">Shop</a>
    <a href="<?= $this->Url->build(['controller'=>'Enquiries','action'=>'add']) ?>">Contact Us</a>
    <a href="<?= $this->Url->build(['controller'=>'Auth','action'=>'login']) ?>" class="button-outline">Login</a>
</nav>

<section id="hero">
    <h1><?= $this->ContentBlock->text('home-title'); ?></h1>
    <p>Where Creativity Meets Premium Printing</p>
    <button class="buy-btn" onclick="document.getElementById('about').scrollIntoView({behavior:'smooth'})">About Us</button>
</section>

<section id="about">
    <?= $this->ContentBlock->html('home-about'); ?>

    <div class="fun-fact-container">
        <div class="fun-fact-track" id="funFactTrack"></div>
        <div class="carousel-dots" id="carouselDots"></div>
    </div>
</section>

<section id="buy-options">
    <h2>Choose Your Product</h2>
    <a href="<?= $this->Url->build(['controller'=>'Products','action'=>'catalogue','?' => ['category' => 'flags']]) ?>" class="option-btn">Flags</a>
    <a href="<?= $this->Url->build(['controller'=>'Products','action'=>'catalogue','?' => ['category' => 'billboards']]) ?>" class="option-btn">Billboards</a>
</section>



<script>
    const facts = [
        "Our first billboard was printed entirely on eco-friendly materials.",
        "We’ve helped over 500 Australian brands make their mark across city skylines.",
        "Every flag we print is wind-tested in real outdoor conditions.",
        "We use color calibration technology trusted by top art studios.",
        "IconicPrints began in a small Melbourne garage with just one printer!"
    ];
    const track = document.getElementById('funFactTrack');
    const dotsContainer = document.getElementById('carouselDots');
    let currentIndex = 0;

    facts.forEach((fact, index) => {
        const card = document.createElement('div');
        card.classList.add('fun-fact-card');
        card.textContent = fact;
        track.appendChild(card);

        const dot = document.createElement('span');
        if (index === 0) dot.classList.add('active');
        dotsContainer.appendChild(dot);
    });

    const dots = dotsContainer.querySelectorAll('span');
    function updateCarousel() {
        track.style.transform = `translateX(-${currentIndex * 100}%)`;
        dots.forEach((dot, i) => dot.classList.toggle('active', i === currentIndex));
        currentIndex = (currentIndex + 1) % facts.length;
    }
    setInterval(updateCarousel, 3000);
</script>
</body>
<?= $this->element('footer'); ?>

</html>




