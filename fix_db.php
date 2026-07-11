<?php
require_once "config.php";
require_once "admin_header.php";

echo "<div class='page-wrap'>";
echo "<h2>Database & Image Fix Tool</h2>";

if (isset($_GET['run'])) {
    // Aggressive cleanup: delete everything first to ensure a fresh start
    $conn->query("TRUNCATE TABLE cart_items"); // Clear cart first due to FK
    $conn->query("DELETE FROM services");
    $conn->query("ALTER TABLE services AUTO_INCREMENT = 1");

    $services = [
        ['Tailoring', 'Anarkali Suit Stitching', 'Elegant anarkali with premium lining and styling', 2499, '👗', 'tailor14.jpg'],
        ['Tailoring', 'Bridal Dress Alteration', 'Refined bridal outfit alteration for a flawless final fit', 3499, '✂️', 'tailor1.jpg'],
        ['Tailoring', 'Bridal Lehenga Stitching', 'Custom fit lehenga stitching with handwork finishing', 4999, '✂️', 'tailor5.jpg'],
        ['Tailoring', 'Custom Tuxedo Fitting', 'Perfectly fitted tuxedo for weddings and high-end galas', 4599, '🤵', 'tailor13.jpg'],
        ['Tailoring', 'Designer Anarkali Suit', 'Graceful Anarkali stitching with heavy border and flair', 3299, '👗', 'tailor.jpg'],
        ['Tailoring', 'Designer Blouse', 'Designer blouse stitching for festive and bridal events', 1899, '🧵', 'tailor4.jpg'],
        ['Tailoring', 'Men\'s Ethnic Kurta', 'Custom stitched ethnic kurta for men with premium fabric', 1899, '👔', 'tailor7.jpg'],
        ['Tailoring', 'Traditional Sherwani Stitching', 'Premium sherwani stitching with intricate detailing', 5999, '👔', 'tailor11.jpg'],
        ['Tailoring', 'Ethnic Waistcoat Set', 'Designer waistcoat with matching kurta for a formal ethnic look', 2299, '👔', 'tailor12.jpg'],
        ['Tailoring', 'Suit & Blazer Tailoring', 'Resize and refine suit/blazer fit for a sharp look', 1999, '🧵', 'tailor10.jpg'],
        ['Tailoring', 'Party Gown Alteration', 'Perfect fitting alteration with custom drape finish', 1499, '🪡', 'tailor8.jpg'],
        ['Tailoring', 'Kurta Pajama Set', 'Traditional kurta stitching with premium fabric finish', 1599, '👔', 'tailor6.jpg'],
        ['Tailoring', 'Shirt Stitching & Sleeve Adjustment', 'Custom shirt stitching with sleeve alignment and finishing', 899, '✂️', 'tailor9.jpg'],
        ['Tailoring', 'Dupatta Draping & Styling', 'Elegant dupatta drape styling for events and functions', 799, '🧣', 'tailor2.jpg'],
        ['Tailoring', 'Embroidery & Zari Finishing', 'Premium embroidery and zari border finishing for traditional looks', 2599, '✨', 'tailor3.jpg'],
        ['Makeup', 'Bridal Makeup Package', 'Full bridal look with long-lasting finish and glow', 8999, '💄', 'makeup3.jpg'],
        ['Makeup', 'Engagement Makeup', 'Flawless engagement look with premium products', 4999, '💋', 'makeup1.jpg'],
        ['Makeup', 'Photoshoot Makeup', 'Camera-ready makeup for professional shoots', 3499, '📸', 'makeup2.jpg'],
        ['Makeup', 'Party Glam Makeup', 'Bold party glam with clean base and perfect highlights', 5999, '✨', 'makeup4.jpg'],
        ['Makeup', 'HD / Airbrush Makeup', 'HD coverage with airbrush style for studio-ready skin', 7499, '🫧', 'makeup5.jpg'],
        ['Makeup', 'Bridal Trial Session', 'Trial run for bridal makeup with customized shades', 1999, '🧡', 'makeup6.jpg'],
        ['Makeup', 'Mehendi Glow Setup', 'Mehendi-day makeup with fresh glow and stain-safe finish', 2499, '🌿', 'makeup7.jpg'],
        ['Makeup', 'Eye Glam & Lashes', 'Defined eyes with lashes and long-wear kajal/liner look', 1799, '👁️', 'makeup 8.jpg'],
        ['Makeup', 'Lip + Base Perfection', 'Premium base and lip shade perfection for everyday to events', 1299, '💄', 'makeup 9.jpg'],
        ['Makeup', 'Luxury Airbrush Session', 'Premium airbrush application for a weightless, flawless finish', 8499, '💨', 'makeup10.jpg'],
        ['Makeup', 'Sider / Bridesmaid Look', 'Elegant and subtle look for bridesmaids and family members', 2999, '👭', 'makeup11.jpg'],
        ['Makeup', 'Evening Event Glow', 'Sophisticated evening look with luminous skin and defined features', 3999, '🌙', 'makeup12.jpg'],
        ['Makeup', 'Matte Finish Makeup', 'Full matte coverage for long duration events and outdoor shoots', 4499, '✨', 'makeup13.jpg'],
        ['Makeup', 'Traditional Festive Look', 'Graceful traditional makeup tailored for festivals and family rituals', 2599, '🪔', 'makeup14.jpg'],
        ['Makeup', 'Editorial Fashion Makeup', 'Bold, high-fashion editorial makeup for portfolio and runway', 6999, '👠', 'makeup15.jpg'],
        ['Jewellery', 'Kundan Bridal Set', 'Complete kundan set with necklace, earrings and maang tikka', 12999, '💎', 'jewel3.jpg'],
        ['Jewellery', 'Polki Necklace', 'Handcrafted polki necklace for festive occasions', 8999, '👑', 'jewel1.webp'],
        ['Jewellery', 'Bangles Set', 'Classic and gold-plated bangles set of 12', 1299, '✨', 'bangle1.webp'],
        ['Jewellery', 'Jhumka Earrings Set', 'Traditional jhumka earrings to complete your festive outfit', 1599, '🧿', 'jewel2.webp'],
        ['Jewellery', 'Pearl & Stone Bracelet', 'Refined pearl and stone bracelet for weddings and parties', 2499, '🌟', 'jewel4.jpg'],
        ['Jewellery', 'Stone Ring Set', 'Elegant stone ring set for daily and festive styling', 1999, '💍', 'jewel 5.jpg'],
        ['Jewellery', 'Maang Tikka Set', 'Traditional maang tikka with matching detailing for bridal charm', 4499, '👑', 'jewel 6.jpg'],
        ['Jewellery', 'Temple Jewellery Earrings', 'Temple-style earrings that match ethnic outfits perfectly', 2199, '🌼', 'jewel 7.jpg'],
        ['Jewellery', 'Pendant Necklace Set', 'Elegant pendant necklace for everyday and festive styling', 3299, '🔶', 'jewel 8.jpg'],
        ['Jewellery', 'Diamond Bridal Set', 'Exquisite diamond-studded bridal set for a royal wedding look', 24999, '💍', 'jewel 9.jpg'],
        ['Jewellery', 'Gold Plated Necklace', 'Finely crafted gold-plated necklace for traditional events', 5499, '🟡', 'jewel 10.jpg'],
        ['Jewellery', 'Traditional Anklets', 'Beautifully designed silver-finish anklets for ethnic charm', 1499, '👣', 'jewel 11.jpg'],
        ['Jewellery', 'Diamond Ring', 'Elegant diamond ring for engagement and special moments', 15999, '💍', 'jewel2.webp'],
        ['Jewellery', 'Luxury Pearl Set', 'Handpicked pearls with silver clasp for a royal look', 7999, '📿', 'jewel3.jpg'],
        ['Jewellery', 'Gold Plated Bangles', 'Premium gold plated bangles for festive wear', 2499, '✨', 'jewel1.webp']
    ];

    $count = 0;
    foreach ($services as $s) {
        $st = $conn->prepare("INSERT INTO services (category, name, description, price, icon, image_url) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE description=VALUES(description), price=VALUES(price), icon=VALUES(icon), image_url=VALUES(image_url)");
        $st->bind_param("sssdss", $s[0], $s[1], $s[2], $s[3], $s[4], $s[5]);
        if ($st->execute()) $count++;
        $st->close();
    }
    
    echo "<div class='msg success'>Successfully refreshed $count services with correct image paths.</div>";
}

echo "<p>This tool will ensure all services in your database are mapped to the correct local images in <code>assets/images</code>.</p>";
echo "<a href='fix_db.php?run=1' class='btn'>Run Fix Now</a>";
echo "</div>";

require_once "admin_footer.php";
?>
