<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit();
}

require 'config.php';

$query = "SELECT orders.*, users.name AS customer_name FROM orders JOIN users ON orders.user_id = users.id ORDER BY created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Order Image</th>
                <th>Reply Image</th>
                <th>Status</th>
                <th>Bill Amount</th>
                <th>Pickup Time</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['customer_name']; ?></td>
                    <td><img src="<?php echo $row['image_path']; ?>" width="100"></td>
                    <td>
                        <?php if ($row['reply_image_path']): ?>
                            <img src="<?php echo $row['reply_image_path']; ?>" width="100">
                        <?php else: ?>
                            Not uploaded
                        <?php endif; ?>
                    </td>
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td>₹<?php echo $row['bill_amount'] ?? 'Not specified'; ?></td>
                    <td><?php echo $row['pickup_time'] ?? 'Not assigned'; ?></td>
                    <td>
                        <form action="update_status.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                            <select name="status">
                                <option value="received" <?php if ($row['status'] == 'received') echo 'selected'; ?>>Received</option>
                                <option value="billed" <?php if ($row['status'] == 'billed') echo 'selected'; ?>>Billed</option>
                                <option value="ready" <?php if ($row['status'] == 'ready') echo 'selected'; ?>>Ready</option>
                                <option value="completed" <?php if ($row['status'] == 'completed') echo 'selected'; ?>>Completed</option>
                            </select>
                            <input type="number" name="bill_amount" placeholder="Bill Amount" value="<?php echo $row['bill_amount']; ?>">
                            <input type="datetime-local" name="pickup_time" value="<?php echo $row['pickup_time']; ?>">
                            <label>Upload Reply (JPEG only):</label>
                            <input type="file" name="reply_image" accept=".jpeg, .jpg">
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
