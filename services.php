<?php
require_once "auth_check.php";

$category = $_GET["category"] ?? "Tailoring";
$allowed = ["Tailoring", "Makeup", "Jewellery"];
if (!in_array($category, $allowed, true)) {
    $category = "Tailoring";
}

$stmt = $conn->prepare("SELECT id, name, description, price, icon, image_url FROM services WHERE category = ?");
$stmt->bind_param("s", $category);
$stmt->execute();
$services = $stmt->get_result();

require_once "includes_header.php";
?>

<section class="hero">
    <h1><?php echo htmlspecialchars($category); ?> Services</h1>
    <p>Choose and add your favorite services to cart instantly.</p>
</section>

<section class="card-grid">
<?php if ($services && $services->num_rows > 0): ?>
    <?php while ($row = $services->fetch_assoc()): 
        $sName = trim($row["name"] ?? "");
        if (empty($sName) || strlen($sName) < 2) continue;
        $sImg = tmj_image_url($row["image_url"] ?? "");
    ?>
    <article class="card">
        <img src="<?php echo htmlspecialchars($sImg); ?>" 
             alt="<?php echo htmlspecialchars($sName); ?>" 
             class="service-thumb"
             onerror="this.src='https://via.placeholder.com/600x400?text=Image+Coming+Soon';">
        <div class="service-icon"><?php echo htmlspecialchars($row["icon"] ?? "✨"); ?></div>
        <h3><?php echo htmlspecialchars($sName); ?></h3>
        <p class="service-meta"><?php echo htmlspecialchars($row["description"] ?? ""); ?></p>
        <p class="price">₹<?php echo number_format((float)($row["price"] ?? 0), 0); ?></p>
        <a class="btn" href="add_to_cart.php?service_id=<?php echo (int)$row["id"]; ?>">Add to Cart</a>
    </article>
    <?php endwhile; ?>
<?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: white; border-radius: 12px;">
                <h3>No services found in this category.</h3>
                <p>Please check back later or contact us for custom requests.</p>
            </div>
        <?php endif; ?>
    </section>

<?php
$stmt->close();
require_once "includes_footer.php";
?>
