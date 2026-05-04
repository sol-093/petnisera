<?php
session_start();
require 'pets/db.php';

$message = '';
$error = '';
$editing = false;
$editProduct = [
    'product_id' => '',
    'product_name' => '',
    'price' => '',
    'stock' => '',
    'description' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $deleteId = trim($_POST['delete_id'] ?? '');

        if ($deleteId !== '') {
            try {
                $stmt = $pdo->prepare('DELETE FROM products WHERE product_id = :product_id');
                $stmt->execute([':product_id' => $deleteId]);
                $_SESSION['status'] = 'Product deleted successfully!';
                $_SESSION['status_code'] = 'success';
            } catch (PDOException $exception) {
                $_SESSION['status'] = 'Delete error: ' . $exception->getMessage();
                $_SESSION['status_code'] = 'error';
            }
        }

        header('Location: index.php');
        exit();
    }

    $productName = trim($_POST['product_name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($productName === '' || $price === '' || $stock === '') {
        $_SESSION['status'] = 'Product Name, Price, and Stock are required.';
        $_SESSION['status_code'] = 'error';
    } else {
        try {
            if ($action === 'create') {
                $stmt = $pdo->prepare('INSERT INTO products (product_name, price, stock, description) VALUES (:name, :price, :stock, :description)');
                $stmt->execute([
                    ':name' => $productName,
                    ':price' => $price,
                    ':stock' => $stock,
                    ':description' => $description
                ]);
                $_SESSION['status'] = 'Product added successfully!';
                $_SESSION['status_code'] = 'success';
            } elseif ($action === 'update') {
                $originalId = trim($_POST['original_product_id'] ?? '');

                if ($originalId !== '') {
                    $stmt = $pdo->prepare('UPDATE products SET product_name = :name, price = :price, stock = :stock, description = :description WHERE product_id = :original');
                    $stmt->execute([
                        ':name' => $productName,
                        ':price' => $price,
                        ':stock' => $stock,
                        ':description' => $description,
                        ':original' => $originalId
                    ]);
                    $_SESSION['status'] = 'Product updated successfully!';
                    $_SESSION['status_code'] = 'success';
                }
            }
        } catch (PDOException $exception) {
            $_SESSION['status'] = 'Database error: ' . $exception->getMessage();
            $_SESSION['status_code'] = 'error';
        }
    }

    header('Location: index.php');
    exit();
}

if (isset($_GET['edit'])) {
    $editId = trim($_GET['edit']);
    $stmt = $pdo->prepare('SELECT * FROM products WHERE product_id = :id');
    $stmt->execute([':id' => $editId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $editing = true;
        $editProduct = $row;
    }
}

$stmt = $pdo->query('SELECT * FROM products ORDER BY product_id DESC');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product CRUD System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f6f7fb;
            --surface: #ffffff;
            --surface-soft: #fbfcfe;
            --text: #111827;
            --muted: #6b7280;
            --line: #d7dde7;
            --blue: #2563eb;
            --blue-dark: #1d4ed8;
            --green: #16a34a;
            --red: #dc2626;
            --shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.10), transparent 30%),
                radial-gradient(circle at top right, rgba(22, 163, 74, 0.08), transparent 26%),
                var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        .page-wrap {
            max-width: 1320px;
            margin: 0 auto;
            padding: 32px 24px 40px;
        }

        .hero {
            background: linear-gradient(135deg, #ffffff, #f8fbff);
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: var(--shadow);
            padding: 28px 30px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.08);
            right: -90px;
            top: -90px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(37, 99, 235, 0.10);
            color: var(--blue-dark);
            font-weight: 700;
            font-size: 0.95rem;
        }

        .hero h1 {
            font-size: clamp(2rem, 3vw, 3rem);
            line-height: 1.05;
            margin: 14px 0 10px;
            letter-spacing: -0.04em;
            font-weight: 800;
        }

        .hero p {
            max-width: 760px;
            color: var(--muted);
            margin-bottom: 0;
            font-size: 1.02rem;
        }

        .card {
            border: 1px solid var(--line);
            border-radius: 22px;
            background: var(--surface);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-head {
            padding: 18px 22px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .card-body {
            padding: 22px;
        }

        .form-label {
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.45rem;
        }

        .form-control {
            border-radius: 14px;
            border: 1px solid var(--line);
            padding: 0.88rem 1rem;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: rgba(37, 99, 235, 0.5);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.10) !important;
        }

        .btn {
            border-radius: 14px;
            font-weight: 700;
            padding: 0.78rem 1.15rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--blue), #3b82f6);
            border: none;
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.18);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: linear-gradient(135deg, var(--blue-dark), var(--blue));
        }

        .btn-success {
            background: linear-gradient(135deg, var(--green), #22c55e);
            border: none;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--red), #ef4444);
            border: none;
        }

        .btn-outline-secondary {
            border-radius: 14px;
        }

        .table-wrap {
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid var(--line);
            background: var(--surface);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #111827;
            color: #fff;
            border-color: rgba(255,255,255,0.08);
            padding: 1rem;
            white-space: nowrap;
        }

        .table td {
            padding: 0.95rem 1rem;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: rgba(37, 99, 235, 0.03);
        }

        .empty-state {
            color: var(--muted);
            padding: 1.5rem 1rem;
        }

        @media (max-width: 768px) {
            .page-wrap { padding: 16px 12px 24px; }
            .hero { padding: 22px 18px; }
            .card-body { padding: 18px; }
        }
    </style>
</head>
<body>
<div class="page-wrap">

    <div class="card mb-4">
        <div class="card-head d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><?= $editing ? 'Edit Product' : 'Add Product' ?></span>
            <?php if ($editing): ?>
                <a href="index.php" class="btn btn-outline-secondary btn-sm text-white border-white">Cancel Edit</a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <form method="post" action="index.php">
                <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
                <?php if ($editing): ?>
                    <input type="hidden" name="original_product_id" value="<?= htmlspecialchars($editProduct['product_id']) ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <?php if ($editing): ?>
                        <div class="col-md-3">
                            <label class="form-label">Product ID</label>
                            <input type="text" class="form-control bg-light text-muted" disabled value="<?= htmlspecialchars($editProduct['product_id']) ?>">
                        </div>
                    <?php endif; ?>

                    <div class="col-md-<?= $editing ? '9' : '6' ?>">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="product_name" required value="<?= htmlspecialchars($editProduct['product_name']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Price (₱)</label>
                        <input type="number" step="0.01" class="form-control" name="price" required value="<?= htmlspecialchars($editProduct['price']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stock</label>
                        <input type="number" class="form-control" name="stock" required value="<?= htmlspecialchars($editProduct['stock']) ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($editProduct['description']) ?></textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-primary px-4"><?= $editing ? 'Update Product' : 'Add Product' ?></button>
                    <?php if ($editing): ?>
                        <a href="index.php" class="btn btn-outline-secondary px-4">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-head">Products List</div>
        <div class="card-body p-0">
            <div class="table-wrap m-0 border-0 rounded-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Description</th>
                                <th style="white-space: nowrap;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($products) === 0): ?>
                                <tr>
                                    <td colspan="6" class="empty-state">No products found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($product['product_id']) ?></td>
                                        <td><?= htmlspecialchars($product['product_name']) ?></td>
                                        <td>₱<?= htmlspecialchars($product['price']) ?></td>
                                        <td><?= htmlspecialchars($product['stock']) ?></td>
                                        <td><?= htmlspecialchars($product['description']) ?></td>
                                        <td style="white-space: nowrap;">
                                            <a href="?edit=<?= urlencode((string) $product['product_id']) ?>" class="btn btn-success btn-sm me-1">Edit</a>
                                            <form method="post" action="index.php" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="delete_id" value="<?= htmlspecialchars($product['product_id']) ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>