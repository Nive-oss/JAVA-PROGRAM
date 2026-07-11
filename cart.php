<?php
require_once "auth_check.php";
$userId = (int)$_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["qty"])) {
    foreach ($_POST["qty"] as $cartId => $qty) {
        $cartId = (int)$cartId;
        $qty = max(1, (int)$qty);
        $up = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ? AND user_id = ?");
        $up->bind_param("iii", $qty, $cartId, $userId);
        $up->execute();
        $up->close();
    }
}

$stmt = $conn->prepare(
    "SELECT c.id, c.quantity, s.name, s.price, s.category
     FROM cart_items c
     JOIN services s ON s.id = c.service_id
     WHERE c.user_id = ?"
);
$stmt->bind_param("i", $userId);
$stmt->execute();
$items = $stmt->get_result();
$grandTotal = 0;

require_once "includes_header.php";
?>

<section class="hero">
    <h1>My Cart</h1>
    <p>Review your selected services and continue to booking.</p>
</section>

<form method="POST">
    <table class="table">
        <thead>
        <tr>
            <th>Service</th>
            <th>Category</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($item = $items->fetch_assoc()): ?>
            <?php
                $lineTotal = (float)$item["price"] * (int)$item["quantity"];
                $grandTotal += $lineTotal;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($item["name"]); ?></td>
                    <td><?php echo htmlspecialchars($item["category"]); ?></td>
                    <td>₹<?php echo number_format((float)$item["price"], 0); ?></td>
                    <td>
                        <input type="number" min="1" name="qty[<?php echo (int)$item["id"]; ?>]" value="<?php echo (int)$item["quantity"]; ?>">
                    </td>
                    <td>₹<?php echo number_format($lineTotal, 0); ?></td>
                    <td><a class="btn" href="remove_cart_item.php?id=<?php echo (int)$item["id"]; ?>">Remove</a></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
    </table>
    <br>
    <button type="submit">Update Quantity</button>
</form>
<br>
<h3>Grand Total: ₹<?php echo number_format($grandTotal, 0); ?></h3>
<br>
<a class="btn" href="booking.php">Proceed to Booking</a>

<?php
$stmt->close();
require_once "includes_footer.php";
?>
