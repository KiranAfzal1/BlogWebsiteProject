<div class="navbar">
  <div class="container">
    <div class="navbar-brand"><a href="index.php">StoryHive</a></div>

    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <div class="dropdown">
        <a href="#">Categories</a>
        <div class="dropdown-content">
          <a href="category.php?cat=Food">Food</a>
          <a href="category.php?cat=Tech">Tech</a>
          <a href="category.php?cat=Travel">Travel</a>
        </div>
      </div>
    </div>

    
  </div>
</div>

<script>
  document.querySelectorAll('.dropdown').forEach(drop=>{
    drop.addEventListener('mouseenter', ()=>{ drop.querySelector('.dropdown-content').style.display='block'; });
    drop.addEventListener('mouseleave', ()=>{ drop.querySelector('.dropdown-content').style.display='none'; });
  });
</script>