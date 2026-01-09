<?php
include 'config/db.php';
$cat = isset($_GET['cat']) ? $_GET['cat'] : 'All';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($cat); ?> Blog | StoryHive</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'DM Sans', sans-serif;
        margin:0; padding:0;
        background:#f8f9fa;
        color:#333;
    }
    
    nav {
        background:#fff;
        border-bottom:1px solid #ccc;
        padding:10px 0;
        position:sticky;
        top:0;
        z-index:100;
    }
    nav .container {
        max-width:1200px;
        margin:0 auto;
        display:flex;
        align-items:center;
        justify-content:space-between;
        padding:0 15px;
    }
    nav .brand {
        font-weight:700;
        color:#007bff;
        font-size:20px;
        text-decoration:none;
    }
    nav ul {
        list-style:none;
        display:flex;
        gap:30px;
        margin:0; padding:0;
    }
    nav ul li a {
        text-decoration:none;
        color:#333;
        font-weight:500;
    }
    nav form input {
        padding:5px 12px;
        border-radius:20px;
        border:1px solid #ccc;
    }
    
    .dropdown { position:relative; }
    .dropdown-content { display:none; position:absolute; top:100%; left:0; background:#fff; border:1px solid #ddd; border-radius:6px; overflow:hidden; min-width:140px; box-shadow:0 2px 6px rgba(0,0,0,0.1); z-index:200; }
    .dropdown-content a { display:block; padding:8px 12px; text-decoration:none; color:#000; font-size:14px; }
    .dropdown-content a:hover { background:#f1f1f1; color:#007bff; }

    
    .page-title {
        max-width:1200px;
        margin:30px auto 20px auto;
        padding:0 15px;
        font-size:28px;
        font-weight:700;
    }

    
    .blog-container {
        display:flex;
        flex-wrap:wrap;
        gap:20px;
        justify-content:flex-start;
        max-width:1200px;
        margin:0 auto;
        padding:0 15px 50px 15px;
    }
    .blog-card {
        background:#fff;
        width:calc(33.333% - 13.33px);
        border-radius:8px;
        box-shadow:0 2px 8px rgba(0,0,0,0.1);
        overflow:hidden;
        display:flex;
        flex-direction:column;
        text-decoration:none;
        color:inherit;
    }
    .blog-card img {
        width:100%;
        height:180px;
        object-fit:cover;
    }
    .blog-card .card-body {
        padding:15px;
        flex:1;
        display:flex;
        flex-direction:column;
    }
    .blog-card .card-body small {
        color:#666;
        font-size:12px;
    }
    .blog-card .card-body h5 {
        margin:10px 0 10px 0;
        font-size:18px;
    }
    .blog-card .card-body p {
        font-size:14px;
        color:#555;
        flex:1;
    }
    .blog-card .card-body a {
        text-decoration:none;
        color:#007bff;
        font-weight:600;
        margin-top:10px;
    }

    
    @media screen and (max-width:992px) {
        .blog-card { width:calc(50% - 10px); }
    }
    @media screen and (max-width:600px) {
        .blog-card { width:100%; }
    }
</style>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>


<?php include 'navbar.php'; ?>


<h1 class="page-title"><?php echo $_GET['cat']; ?> Blog</h1>

<div class="blog-container">
    <?php
    $stmt = $conn->prepare("SELECT * FROM blogs WHERE category = ? ORDER BY date DESC");
    $stmt->bind_param("s", $cat);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo '<a class="blog-card" href="blog.php?id='.urlencode($row['id']).'">
                    <div style="position:relative;">
                        <img src="'.$row['image'].'" alt="'.htmlspecialchars($row['title']).'">
                        <span class="badge '.strtolower($row['category']).'">'.htmlspecialchars($row['category']).'</span>
                    </div>
                    <div class="card-body">
                        <small>'.htmlspecialchars($row['date']).'</small>
                        <h5>'.htmlspecialchars($row['title']).'</h5>
                        <p>'.htmlspecialchars(substr($row['content'],0,100)).'...</p>
                    </div>
                  </a>';
        }
    } else {
        echo '<p style="font-size:16px; color:#555; margin-left:15px;">No Blog Found</p>';
    }
    $stmt->close();
    ?>
</div>

<footer>
  <div class="footer-container">
    <div class="footer-col">
      <h5>StoryHive</h5>
      <p>Stories that inspire modern creators.</p>
    </div>
    <div class="footer-col">
      <h5>Company</h5>
      <ul><li>Terms & Conditions</li><li>Privacy Policy</li><li>FAQs</li></ul>
    </div>
    <div class="footer-col">
      <h5>Help</h5>
      <ul><li>Getting Started</li><li>Feedback</li><li>Support</li></ul>
    </div>
    <div class="footer-col">
      <h5>Contact</h5>
      <p>StoryHive@gmail.com<br>+92-000-000000</p>
    </div>
  </div>
  <div class="footer-bottom">
    © 2026 StoryHive Blog
 </div>
</footer>

</body>
</html>