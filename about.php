<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us | StoryHive</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<style>
   
    * {margin:0; padding:0; box-sizing:border-box;}
    body {font-family: 'DM Sans', sans-serif; line-height:1.6; color:#333; background:#f8f8f8;}

    .navbar { background:#fff; border-bottom:1px solid #ddd; position:sticky; top:0; z-index:999; }
    .navbar .container { max-width:1100px; margin:0 auto; display:flex; align-items:center; justify-content:space-between; padding:10px 15px; flex-wrap:wrap; }
    .navbar-brand a { font-weight:bold; font-size:22px; color:#0d6efd; text-decoration:none; }
    .nav-links { display:flex; gap:25px; justify-content:center; flex:1; }
    .nav-links a { text-decoration:none; color:#000; font-weight:500; transition:0.2s; }
    .nav-links a:hover { color:#0d6efd; }
    .dropdown { position:relative; }
    .dropdown-content { display:none; position:absolute; top:100%; left:0; background:#fff; border:1px solid #ddd; border-radius:6px; overflow:hidden; min-width:120px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
    .dropdown-content a { display:block; padding:8px 12px; text-decoration:none; color:#000; font-size:14px; }
    .dropdown-content a:hover { background:#f1f1f1; color:#0d6efd; }
    .search-form input { padding:6px 12px; border-radius:50px; border:1px solid #ccc; font-size:14px; line-height:1; }
   
    .navbar, .navbar .container, .navbar-brand a, .nav-links a { line-height:1; }

    .hero {
        background:#222;
        color:#fff;
        text-align:center;
        padding:80px 15px;
    }
    .hero h1 {font-size:32px; margin-bottom:10px;}
    .hero h1 span {color:#007bff;}
    .hero p {font-size:16px; max-width:700px; margin:0 auto;}

    .container {max-width:1100px; margin:0 auto; padding:20px 15px;}
    .about-section {
        background:#fff;
        padding:25px;
        margin-bottom:20px;
        border-radius:12px;
        box-shadow:0 2px 8px rgba(0,0,0,0.1);
    }
    .about-section h2 {margin-bottom:15px;}
    .about-section p, .about-section ul {font-size:16px; color:#555;}
    .about-section ul {list-style:disc; padding-left:20px;}
    .about-section ul li {margin-bottom:8px;}

    footer {
        background:#fff;
        border-top:1px solid #ccc;
        padding:40px 15px 20px 15px;
        color:#666;
        font-size:14px;
    }
    footer .footer-container {max-width:1200px; margin:0 auto; display:flex; flex-wrap:wrap; gap:20px;}
    footer .footer-column {flex:1; min-width:180px;}
    footer h5, footer h6 {margin-bottom:10px; font-weight:700; color:#333;}
    footer a {text-decoration:none; color:#007bff;}
    footer .copyright {text-align:center; margin-top:20px; position:relative;}
    footer .admin-btn {
        position:absolute; right:0; bottom:0;
        font-size:10px; padding:2px 6px;
        border:1px solid #666; background:#fff; cursor:pointer;
    }

    @media screen and (max-width:768px) {
        nav .container {flex-direction:column; gap:10px;}
        nav ul {flex-wrap:wrap; justify-content:center;}
        .about-section {padding:20px;}
        .hero h1 {font-size:28px;}
    }
    @media(max-width:600px){ .nav-links{order:3; width:100%; justify-content:center; margin-top:10px;} .search-form{order:2;} }
</style>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="hero">
    <h1>About <span>StoryHive</span></h1>
    <p>A digital space dedicated to thoughtful storytelling and curated insights across technology, lifestyle, and culture.</p>
</section>

<div class="container">
   
    <div class="about-section">
        <h2>Who We Are</h2>
        <p>Welcome to <strong>StoryHive</strong>, a digital space for readers who value thoughtful storytelling. We share carefully curated articles on technology, lifestyle, food, and modern culture, designed to inspire and inform.</p>
    </div>

    <div class="about-section">
        <h2>Our Mission</h2>
        <p>Founded in <strong>2024</strong>, our mission is to provide high-quality, readable content that truly matters. We aim to cut through the noise and create a platform where design and writing go hand in hand.</p>
    </div>

    <div class="about-section">
        <h2>Our Vision</h2>
        <ul>
            <li>Inspire readers to explore new ideas</li>
            <li>Offer actionable insights and tips</li>
            <li>Deliver curated content without the clutter</li>
            <li>Ensure every article adds value to your day</li>
        </ul>
    </div>

    <div class="about-section">
        <h2>Get in Touch</h2>
        <p>Have a suggestion or just want to say hello? We'd love to hear from you!</p>
        <p>Email us at: <a href="mailto:StoryHive@gmail.com">StoryHive@gmail.com</a><br>
        Call us: <strong>+92-000-000000</strong></p>
    </div>
</div>

<footer>
    <div class="footer-container">
        <div class="footer-column">
            <h5>StoryHive</h5>
            <p>Stories that inspire modern creators.</p>
        </div>
        <div class="footer-column">
            <h6>Company</h6>
            <ul>
                <li>Terms & Conditions</li>
                <li>Privacy Policy</li>
                <li>FAQs</li>
            </ul>
        </div>
        <div class="footer-column">
            <h6>Help</h6>
            <ul>
                <li>Getting Started</li>
                <li>Feedback</li>
                <li>Support</li>
            </ul>
        </div>
        <div class="footer-column">
            <h6>Contact</h6>
            <p>Email: StoryHive@gmail.com<br>Phone: +92-000-000000</p>
        </div>
    </div>
    <div class="copyright">
        © 2026 StoryHive Blog
    </div>
</footer>
</body>
</html>