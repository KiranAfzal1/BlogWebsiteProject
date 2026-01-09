<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../config/db.php';

$id = (int) $_GET['id'];
$result = $conn->query("SELECT * FROM blogs WHERE id = $id");
$blog = $result->fetch_assoc();

if (!$blog) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $date = $_POST['date'];
    $image = $_POST['image'];

    $stmt = $conn->prepare(
        "UPDATE blogs
         SET title = ?, content = ?, category = ?, date = ?, image = ?
         WHERE id = ?"
    );
    $stmt->bind_param("sssssi", $title, $content, $category, $date, $image, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog | StoryHive</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #333;
        }
        .navbar {
            background: #ffffff;
            padding: 15px 25px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 18px;
            font-weight: bold;
            color: #0d6efd;
        }

        .navbar a {
            text-decoration: none;
            color: #333;
            margin-left: 15px;
            font-size: 14px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        h2 {
            margin-bottom: 20px;
        }
        .form-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"],
        input[type="date"],
        input[type="url"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        textarea {
            min-height: 180px;
            resize: vertical;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #0d6efd;
        }
        .actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 18px;
            background: #0d6efd;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #0b5ed7;
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #5c636a;
        }
    </style>
</head>
<body>
<div class="navbar">
    <div class="brand">StoryHive Admin</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<div class="container">
    <h2>Edit Blog</h2>

    <div class="form-card">
        <form method="post">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title"
                       value="<?php echo htmlspecialchars($blog['title']); ?>" required>
            </div>

            <div class="form-group">
                <label>Content</label>
                <textarea name="content" required><?php
                    echo htmlspecialchars($blog['content']);
                ?></textarea>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <option value="Food"   <?php if ($blog['category'] === 'Food')   echo 'selected'; ?>>Food</option>
                    <option value="Tech"   <?php if ($blog['category'] === 'Tech')   echo 'selected'; ?>>Tech</option>
                    <option value="Travel" <?php if ($blog['category'] === 'Travel') echo 'selected'; ?>>Travel</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date</label>
                <input type="date" name="date"
                       value="<?php echo htmlspecialchars($blog['date']); ?>" required>
            </div>

            <div class="form-group">
                <label>Image URL</label>
                <input type="url" name="image"
                       value="<?php echo htmlspecialchars($blog['image']); ?>">
            </div>

            <div class="actions">
                <button type="submit" class="btn">Update Blog</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>