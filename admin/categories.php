<?php
require_once __DIR__ . '/../middleware/auth.php';
requireAuthPage();
$active = 'category';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Category | ETEC Center</title>
<link rel="stylesheet" href="../css/style.css">
<script src="../jquery/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="app">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>Category</h1>
                <p class="page-subtitle">Simple category CRUD</p>
            </div>
            <button class="btn btn-primary" id="btnAdd">+ Add Category</button>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="categoryTable"></tbody>
            </table>
        </div>
    </main>
</div>

<div class="modal-overlay" id="modal">
    <div class="modal-box">
        <h3 id="modalTitle">Add Category</h3>
        <form id="categoryForm">
            <input type="hidden" id="categoryId" name="id">
            <div class="form-group">
                <label>Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea id="description" name="description" rows="3"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" id="btnCancel">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/category.js"></script>
</body>
</html>
