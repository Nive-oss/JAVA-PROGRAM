<?php
require_once "auth_check.php";
require_once "includes_header.php";
?>

<section class="hero">
    <p class="hero-badge">India's Premier Style Destination</p>
    <h1>Style. Grace. Elegance.</h1>
    <p>Discover bespoke tailoring, transformative makeup, and exquisite jewellery - all under one roof.</p>
    <div class="hero-actions">
        <a class="btn" href="services.php?category=Tailoring">Explore Collection</a>
        <a class="btn btn-secondary" href="booking.php">Book a Service</a>
    </div>
</section>

<section class="admin-stats">
    <article class="stat-card"><p>Happy Clients</p><h3>10K+</h3></article>
    <article class="stat-card"><p>Services Offered</p><h3>500+</h3></article>
    <article class="stat-card"><p>Average Rating</p><h3>4.9 ★</h3></article>
    <article class="stat-card"><p>Years Experience</p><h3>12+</h3></article>
</section>

<h2 class="section-title">What We Offer</h2>
<div class="form-card" style="padding:14px;margin:0 0 14px;">
    <label style="margin-bottom:6px;">Quick search</label>
    <input data-card-search type="text" placeholder="Search tailoring / makeup / jewellery..." style="margin-bottom:0;">
</div>
<section class="card-grid">
    <article class="card">
        <img src="<?php echo htmlspecialchars(tmj_image_url('tailor.jpg')); ?>" alt="Tailoring" class="service-thumb">
        <div class="service-icon">✂️</div>
        <h3>Tailoring Studio</h3>
        <p class="service-meta">Custom stitching, alteration and designer blouse.</p>
        <a class="btn" href="services.php?category=Tailoring">Explore</a>
    </article>
    <article class="card">
        <img src="<?php echo htmlspecialchars(tmj_image_url('makeup1.jpg')); ?>" alt="Makeup" class="service-thumb">
        <div class="service-icon">💄</div>
        <h3>Makeup Lounge</h3>
        <p class="service-meta">Party makeup, bridal, photoshoot and mehendi services.</p>
        <a class="btn" href="services.php?category=Makeup">Explore</a>
    </article>
    <article class="card">
        <img src="<?php echo htmlspecialchars(tmj_image_url('jewel1.webp')); ?>" alt="Jewellery" class="service-thumb">
        <div class="service-icon">💎</div>
        <h3>Jewellery Corner</h3>
        <p class="service-meta">Premium jewellery set for bridal and festive collection.</p>
        <a class="btn" href="services.php?category=Jewellery">Explore</a>
    </article>
</section>

<h2 class="section-title">Featured Collection</h2>
<section class="card-grid">
    <?php
    $featuredNames = ['Bridal Lehenga Stitching', 'Bridal Makeup Package', 'Kundan Bridal Set'];
    foreach ($featuredNames as $fname) {
        $fst = $conn->prepare("SELECT id, name, description, price, icon, image_url, category FROM services WHERE name = ? LIMIT 1");
        $fst->bind_param("s", $fname);
        $fst->execute();
        $fres = $fst->get_result();
        if ($f = $fres->fetch_assoc()) {
            $fThumb = tmj_image_url($f["image_url"] ?: "");
            ?>
            <article class="card">
                <img src="<?php echo htmlspecialchars($fThumb); ?>" 
                     alt="<?php echo htmlspecialchars($f["name"]); ?>" 
                     class="service-thumb"
                     onerror="this.src='assets/images/placeholder.jpg';">
                <div class="service-icon"><?php echo htmlspecialchars($f["icon"]); ?></div>
                <h3><?php echo htmlspecialchars($f["name"]); ?></h3>
                <p class="service-meta"><?php echo htmlspecialchars($f["description"]); ?></p>
                <p class="price">₹<?php echo number_format((float)$f["price"], 0); ?></p>
                <a class="btn" href="add_to_cart.php?service_id=<?php echo (int)$f["id"]; ?>">Add to Cart</a>
             </article>
            <?php
        }
        $fst->close();
    }
    ?>
</section>

<section class="testimonials">
    <h2 class="section-title">What Our Clients Say</h2>
    <div class="card-grid">
        <article class="card">
            <p>"TMJ made my wedding look absolutely divine. Tailoring and makeup were perfect."</p>
            <p class="service-meta">- Priya Sharma</p>
        </article>
        <article class="card">
            <p>"From jewellery to styling, everything looked premium and elegant."</p>
            <p class="service-meta">- Ananya Kapoor</p>
        </article>
        <article class="card">
            <p>"Beautiful experience and smooth booking process. Highly recommended."</p>
            <p class="service-meta">- Meera Reddy</p>
        </article>
    </div>
</section>

<section class="cta-band">
    <h2>Ready for Your Transformation?</h2>
    <p>Book a consultation today and let our experts craft your perfect look.</p>
    <a class="btn" href="booking.php">Book Appointment</a>
</section>

<?php require_once "includes_footer.php"; ?>
