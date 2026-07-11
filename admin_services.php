<?php
require_once "admin_header.php";
$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "add_service") {
        $category = $_POST["category"] ?? "";
        $name = trim($_POST["name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $price = (float)($_POST["price"] ?? 0);
        $icon = trim($_POST["icon"] ?? "✨");
        $imageUrl = trim($_POST["image_url"] ?? "");

        if ($name !== "" && in_array($category, ["Tailoring", "Makeup", "Jewellery"], true) && $price > 0) {
            $st = $conn->prepare(
                "INSERT INTO services (category, name, description, price, icon, image_url) VALUES (?, ?, ?, ?, ?, ?)"
            );
            $st->bind_param("sssdss", $category, $name, $description, $price, $icon, $imageUrl);
            if ($st->execute()) {
                $msg = "Service added.";
                $msgClass = "success";
            } else {
                $msg = "Could not add service. Name may already exist in this category.";
                $msgClass = "error";
            }
            $st->close();
        } else {
            $msg = "Please fill valid service data.";
            $msgClass = "error";
        }
    } elseif ($action === "edit_service") {
        $sid = (int)($_POST["service_id"] ?? 0);
        $category = $_POST["category"] ?? "";
        $name = trim($_POST["name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $price = (float)($_POST["price"] ?? 0);
        $icon = trim($_POST["icon"] ?? "✨");
        $imageUrl = trim($_POST["image_url"] ?? "");

        if ($sid > 0 && $name !== "" && in_array($category, ["Tailoring", "Makeup", "Jewellery"], true) && $price > 0) {
            $st = $conn->prepare(
                "UPDATE services SET category=?, name=?, description=?, price=?, icon=?, image_url=? WHERE id=?"
            );
            $st->bind_param("sssdssi", $category, $name, $description, $price, $icon, $imageUrl, $sid);
            if ($st->execute()) {
                $msg = "Service updated.";
                $msgClass = "success";
            } else {
                $msg = "Could not update service.";
                $msgClass = "error";
            }
            $st->close();
        }
    } elseif ($action === "delete_service") {
        $sid = (int)($_POST["service_id"] ?? 0);
        if ($sid > 0) {
            $st = $conn->prepare("DELETE FROM services WHERE id=?");
            $st->bind_param("i", $sid);
            $st->execute();
            $st->close();
            $msg = "Service deleted.";
            $msgClass = "success";
        }
    }
}

$editS = null;
if (isset($_GET["edit_id"])) {
    $eid = (int)$_GET["edit_id"];
    $est = $conn->prepare("SELECT * FROM services WHERE id = ?");
    $est->bind_param("i", $eid);
    $est->execute();
    $editS = $est->get_result()->fetch_assoc();
    $est->close();
}

$services = $conn->query("SELECT id, category, name, description, price, icon, image_url FROM services ORDER BY category, id DESC");
?>

<h2>Manage Services</h2>
<?php if ($msg !== ""): ?><div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

<section class="form-card admin-form-card">
    <?php if ($editS): ?>
        <h3>Edit Service: <?php echo htmlspecialchars($editS["name"]); ?></h3>
        <form method="POST" action="admin_services.php">
            <input type="hidden" name="action" value="edit_service">
            <input type="hidden" name="service_id" value="<?php echo (int)$editS["id"]; ?>">
            <div class="row">
                <div>
                    <label>Category</label>
                    <select name="category">
                        <option <?php echo $editS["category"] === "Tailoring" ? "selected" : ""; ?>>Tailoring</option>
                        <option <?php echo $editS["category"] === "Makeup" ? "selected" : ""; ?>>Makeup</option>
                        <option <?php echo $editS["category"] === "Jewellery" ? "selected" : ""; ?>>Jewellery</option>
                    </select>
                </div>
                <div>
                    <label>Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($editS["name"]); ?>" required>
                </div>
            </div>
            <label>Description</label>
            <textarea name="description" rows="3"><?php echo htmlspecialchars($editS["description"]); ?></textarea>
            <div class="row">
                <div>
                    <label>Price</label>
                    <input type="number" name="price" min="1" value="<?php echo (float)$editS["price"]; ?>" required>
                </div>
                <div>
                    <label>Icon</label>
                    <input type="text" name="icon" value="<?php echo htmlspecialchars($editS["icon"]); ?>">
                </div>
            </div>
            <label>Image (URL or relative path)</label>
            <input type="text" name="image_url" value="<?php echo htmlspecialchars($editS["image_url"]); ?>" placeholder="https://... OR services/tailoring-01.svg">
            <button type="submit">Update Service</button>
            <a href="admin_services.php" class="btn btn-secondary">Cancel</a>
        </form>
    <?php else: ?>
        <h3>Add New Service</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add_service">
            <div class="row">
                <div>
                    <label>Category</label>
                    <select name="category">
                        <option>Tailoring</option>
                        <option>Makeup</option>
                        <option>Jewellery</option>
                    </select>
                </div>
                <div>
                    <label>Name</label>
                    <input type="text" name="name" required>
                </div>
            </div>
            <label>Description</label>
            <textarea name="description" rows="3"></textarea>
            <div class="row">
                <div>
                    <label>Price</label>
                    <input type="number" name="price" min="1" required>
                </div>
                <div>
                    <label>Icon</label>
                    <input type="text" name="icon" value="✨">
                </div>
            </div>
            <label>Image (URL or relative path)</label>
            <input type="text" name="image_url" placeholder="https://... OR services/tailoring-01.svg">
            <button type="submit">Add Service</button>
        </form>
    <?php endif; ?>
</section>

<table class="table">
    <thead>
    <tr><th>Category</th><th>Preview</th><th>Name</th><th>Description</th><th>Price</th><th>Icon</th><th>Image Path</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php while ($s = $services->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($s["category"]); ?></td>
            <td>
                <img src="<?php echo htmlspecialchars(tmj_image_url($s["image_url"] ?? "")); ?>" 
                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;"
                     onerror="this.src='https://via.placeholder.com/50x50?text=Err';">
            </td>
            <td><?php echo htmlspecialchars($s["name"]); ?></td>
            <td><?php echo htmlspecialchars($s["description"]); ?></td>
            <td>₹<?php echo number_format((float)$s["price"], 0); ?></td>
            <td><?php echo htmlspecialchars($s["icon"]); ?></td>
            <td style="font-size: 0.8em; color: #666;"><?php echo htmlspecialchars($s["image_url"] ?? "-"); ?></td>
            <td>
                <a href="admin_services.php?edit_id=<?php echo (int)$s["id"]; ?>" class="btn btn-secondary">Edit</a>
                <form method="POST" class="inline-form">
                    <input type="hidden" name="action" value="delete_service">
                    <input type="hidden" name="service_id" value="<?php echo (int)$s["id"]; ?>">
                    <button type="submit" class="btn" data-confirm="Delete this service?">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php require_once "admin_footer.php"; ?>
