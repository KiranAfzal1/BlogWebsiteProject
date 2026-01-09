<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blog | StoryHive</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">

  <style>
    body { font-family: "DM Sans", sans-serif; background:#fafafa; margin:0; line-height:1.6; }
    .page-container { max-width:1100px; margin:40px auto; padding:0 15px; }
    .post { background:#fff; padding:28px; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.04); }
    .post-header { position:relative; margin-bottom:16px; }
    .post-title { font-size:28px; margin:8px 0 6px; color:#111; }
    .post-meta { color:#6c757d; font-size:14px; margin-bottom:12px; }
    .post-image { width:100%; max-height:420px; object-fit:cover; border-radius:8px; margin:16px 0; }
    .post-content { font-size:16px; line-height:1.8; color:#333; }
    .badge { position:absolute; top:10px; left:10px; padding:4px 8px; border-radius:6px; color:#fff; font-size:12px; font-weight:700; display:inline-block; box-shadow:0 2px 6px rgba(0,0,0,0.08); }
    .badge.food { background:#28a745; }
    .badge.tech { background:#6c757d; }
    .badge.travel { background:#0d6efd; }

    @media(max-width:768px){ .post { padding:18px; } .post-title{font-size:22px;} }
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
    .search-form input { padding:6px 12px; border-radius:50px; border:1px solid #ccc; font-size:14px; }

    /* FOOTER (exact index.php) */
    footer { background:#fff; padding:50px 15px; border-top:1px solid #ddd; }
    .footer-container { max-width:1100px; margin:0 auto; display:flex; flex-wrap:wrap; gap:30px; justify-content:space-between; }
    .footer-col h5 { font-weight:bold; margin-bottom:10px; }
    .footer-col p, .footer-col ul, .footer-col li { font-size:14px; color:#666; margin:0; padding:0; list-style:none; }
    .footer-col ul li { margin-bottom:6px; }
    .footer-bottom { text-align:center; color:#999; font-size:13px; margin-top:30px; position:relative; }
    .footer-bottom button { position:absolute; right:10px; bottom:5px; font-size:10px; padding:2px 6px; cursor:pointer; }

  </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="page-container">
<?php
$id = (int)($_GET['id'] ?? 0);
$result = $conn->query("SELECT * FROM blogs WHERE id = $id");
if ($result && $result->num_rows>0){
  $row = $result->fetch_assoc();
?>
  <article class="post">
    <span class="badge <?php echo strtolower($row['category']); ?>"><?php echo htmlspecialchars($row['category']); ?></span>
    <h1 class="post-title"><?php echo htmlspecialchars($row['title']); ?></h1>
    <div class="post-meta"><?php echo htmlspecialchars($row['date']); ?></div>
    <?php if(!empty($row['image'])): ?>
      <img src="<?php echo htmlspecialchars($row['image']); ?>" class="post-image">
    <?php endif; ?>
    <div class="post-content"><?php echo nl2br(htmlspecialchars($row['content'])); ?></div>
  </article>
<?php } else { echo "<p>Blog not found.</p>"; } ?>
</div>
<footer>
  <div class="footer-container">
    <div class="footer-col">
      <h5>StoryHive</h5>
      <p>Stories that inspire modern creators.</p>
    </div>
    <div class="footer-col">
      <h5>Company</h5>
      <ul>
        <li>Terms & Conditions</li>
        <li>Privacy Policy</li>
        <li>FAQs</li>
      </ul>
    </div>
    <div class="footer-col">
      <h5>Help</h5>
      <ul>
        <li>Getting Started</li>
        <li>Feedback</li>
        <li>Support</li>
      </ul>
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