<?php
$conn = new mysqli("localhost", "root", "", "product_crud");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO pets (petName, petType, description, color) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['petName'], $_POST['petType'], $_POST['description'], $_POST['color']);
    $stmt->execute();

    echo "<script>alert('Pet added successfully!');</script>";
}

if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE pets SET petName=?, petType=?, description=?, color=? WHERE petID=?");
    $stmt->bind_param("ssssi", $_POST['petName'], $_POST['petType'], $_POST['description'], $_POST['color'], $_POST['petID']);
    $stmt->execute();

    echo "<script>alert('Pet updated successfully!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pets System</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
            margin: 0;
        }

        .container {
            width: 88%;
            margin: auto;
            margin-top: 40px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        .form-box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            text-align: center;
        }

        input {
            padding: 10px;
            margin: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }

        button {
            padding: 10px 18px;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .add-btn {
            background: linear-gradient(135deg, #56ab2f, #a8e063);
        }

        .update-btn {
            background: linear-gradient(135deg, #2193b0, #6dd5ed);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        th {
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: white;
            padding: 14px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f7f9fc;
        }

        tr:hover {
            background: #e8f0fe;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>🐾 Pets System</h2>

    <div class="form-box">
        <form method="POST">
            <input type="text" name="petName" placeholder="Pet Name" required>
            <input type="text" name="petType" placeholder="Pet Type" required>
            <input type="text" name="description" placeholder="Description" required>
            <input type="text" name="color" placeholder="Color" required>
            <br><br>
            <button class="add-btn" name="add">Add Pet</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Type</th>
            <th>Description</th>
            <th>Color</th>
            <th>Action</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM pets");

        while ($row = $result->fetch_assoc()) {
        ?>
        <tr>
            <form method="POST">
                <td><?= $row['petID'] ?></td>

                <td><input type="text" name="petName" value="<?= $row['petName'] ?>"></td>
                <td><input type="text" name="petType" value="<?= $row['petType'] ?>"></td>
                <td><input type="text" name="description" value="<?= $row['description'] ?>"></td>
                <td><input type="text" name="color" value="<?= $row['color'] ?>"></td>

                <td>
                    <input type="hidden" name="petID" value="<?= $row['petID'] ?>">
                    <button class="update-btn" name="update">Update</button>
                </td>
            </form>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>