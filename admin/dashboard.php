<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../config/db.php';
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM blogs WHERE id = $id");
    header("Location: dashboard.php");
    exit();
}
$result = $conn->query("SELECT * FROM blogs ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | StoryHive</title>

    <style>
        * {
            box-sizing: border-box;
        }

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

        .navbar .brand {
            font-size: 18px;
            font-weight: bold;
            color: #0d6efd;
        }

        .navbar a {
            text-decoration: none;
            color: #333;
            font-size: 14px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }
        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #0d6efd;
            color: #fff;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn:hover {
            background: #0b5ed7;
        }

        .btn-warning {
            background: #ffc107;
            color: #000;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #bb2d3b;
        }

        .btn-sm {
            padding: 6px 10px;
            font-size: 13px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        thead {
            background: #f1f3f5;
        }

        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        th {
            font-weight: 600;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .actions a {
            margin-right: 6px;
        }
        .empty {
            text-align: center;
            padding: 20px;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                background: #fff;
                margin-bottom: 12px;
                border-radius: 6px;
                box-shadow: 0 2px 6px rgba(0,0,0,0.05);
                padding: 10px;
            }

            td {
                border: none;
                padding: 6px 0;
            }

            td::before {
                content: attr(data-label);
                font-weight: bold;
                display: block;
                margin-bottom: 2px;
                color: #555;
            }
        }
    </style>
</head>
<body>
<div class="navbar">
    <div class="brand">StoryHive Admin</div>
    <a href="logout.php">Logout</a>
</div>
<div class="container">
    <div class="header">
        <h2>Admin Dashboard</h2>
        <a href="add_blog.php" class="btn">Add New Blog</a>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td data-label="ID"><?php echo $row['id']; ?></td>
                    <td data-label="Title"><?php echo htmlspecialchars($row['title']); ?></td>
                    <td data-label="Category"><?php echo htmlspecialchars($row['category']); ?></td>
                    <td data-label="Date"><?php echo $row['date']; ?></td>
                    <td data-label="Actions" class="actions">
                        <a href="edit_blog.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Are you sure you want to delete this blog?')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty">No blogs found.</div>
    <?php endif; ?>
</div>
</body>
</html>
