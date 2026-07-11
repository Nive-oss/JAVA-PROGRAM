<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "tmj_management";

// Dynamic App URL detection
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$dir = str_replace('\\', '/', dirname($scriptName));
$dirParts = explode('/', ltrim($dir, '/'));
$encodedDir = implode('/', array_map('rawurlencode', $dirParts));
$appUrl = $protocol . "://" . $host . ($encodedDir ? '/' . $encodedDir : '');

// Fallback for CLI or if detection fails
if (php_sapi_name() === 'cli' || !$host) {
    $appUrl = "http://localhost/project/project%20code/tailoring_makeup_jewellery";
}

$mailFrom = "no-reply@tmj.local";
$mailFromName = "TMJ Support";

// Base URL for images
$imageBaseUrl = $appUrl . "/assets/images";

function tmj_is_absolute_url(string $value): bool
{
    return (bool)preg_match("~^https?://~i", $value);
}

function tmj_join_url(string $base, string $path): string
{
    $parts = explode("/", ltrim($path, "/"));
    $encodedParts = array_map("rawurlencode", $parts);
    return rtrim($base, "/") . "/" . implode("/", $encodedParts);
}

// Accepts either absolute URL or a relative path like "services/tailoring.jpg".
function tmj_image_url(string $pathOrUrl): string
{
    global $imageBaseUrl, $appUrl;
    $pathOrUrl = trim($pathOrUrl);
    if ($pathOrUrl === "") {
        return "https://via.placeholder.com/600x400?text=No+Image+Available";
    }
    if (tmj_is_absolute_url($pathOrUrl)) {
        return $pathOrUrl;
    }
    // If path starts with assets/images, don't prepend imageBaseUrl
    if (strpos($pathOrUrl, "assets/images") === 0) {
        return $appUrl . "/" . ltrim($pathOrUrl, "/");
    }
    return tmj_join_url($imageBaseUrl, $pathOrUrl);
}

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);

if ($conn->connect_error) {
    $conn = @new mysqli("127.0.0.1", $dbUser, $dbPass, $dbName);
    if ($conn->connect_error) {
        die("<div style='padding:20px; font-family:sans-serif; background:#fff5f5; color:#c53030; border:1px solid #feb2b2; border-radius:8px; margin:20px; text-align:center;'>
                <h3 style='margin-top:0;'>Database Connection Failed</h3>
                <p>Please ensure <strong>MySQL</strong> is started in your <strong>XAMPP Control Panel</strong>.</p>
                <p style='font-size:0.85em; color:#777;'>Error: " . $conn->connect_error . "</p>
                <button onclick='location.reload()' style='background:#c53030; color:white; border:none; padding:10px 20px; border-radius:4px; cursor:pointer; font-weight:bold;'>Retry Connection</button>
             </div>");
    }
}

$conn->set_charset("utf8mb4");

// Clean up invalid or ghost rows that might cause blank cards
$conn->query("DELETE FROM services WHERE name IS NULL OR TRIM(name) = '' OR LENGTH(TRIM(name)) < 2");

// Auto-migration
$conn->query(
    "CREATE TABLE IF NOT EXISTS services (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category ENUM('Tailoring', 'Makeup', 'Jewellery') NOT NULL,
        name VARCHAR(150) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        icon VARCHAR(50) DEFAULT '✨',
        image_url VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_category_name (category, name)
    )"
);

$roleCol = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if ($roleCol && $roleCol->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN role ENUM('admin','user') NOT NULL DEFAULT 'user' AFTER password_hash");
}

$profileCol = $conn->query("SHOW COLUMNS FROM users LIKE 'profile_image'");
if ($profileCol && $profileCol->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) DEFAULT NULL AFTER role");
}

$serviceImageCol = $conn->query("SHOW COLUMNS FROM services LIKE 'image_url'");
if ($serviceImageCol && $serviceImageCol->num_rows === 0) {
    $conn->query("ALTER TABLE services ADD COLUMN image_url VARCHAR(255) DEFAULT NULL AFTER icon");
}

$serviceUniqueIdx = $conn->query("SHOW INDEX FROM services WHERE Key_name = 'uniq_category_name'");
if ($serviceUniqueIdx && $serviceUniqueIdx->num_rows === 0) {
    $conn->query("ALTER TABLE services ADD UNIQUE KEY uniq_category_name (category, name)");
}

$conn->query(
    "INSERT INTO services (category, name, description, price, icon, image_url) VALUES "
    . "('Tailoring', 'Anarkali Suit Stitching', 'Elegant anarkali with premium lining and styling', 2499, '👗', 'tailor14.jpg'), "
    . "('Tailoring', 'Bridal Dress Alteration', 'Refined bridal outfit alteration for a flawless final fit', 3499, '✂️', 'tailor1.jpg'), "
    . "('Tailoring', 'Bridal Lehenga Stitching', 'Custom fit lehenga stitching with handwork finishing', 4999, '✂️', 'tailor5.jpg'), "
    . "('Tailoring', 'Custom Tuxedo Fitting', 'Perfectly fitted tuxedo for weddings and high-end galas', 4599, '🤵', 'tailor13.jpg'), "
    . "('Tailoring', 'Designer Anarkali Suit', 'Graceful Anarkali stitching with heavy border and flair', 3299, '👗', 'tailor.jpg'), "
    . "('Tailoring', 'Designer Blouse', 'Designer blouse stitching for festive and bridal events', 1899, '🧵', 'tailor4.jpg'), "
    . "('Tailoring', 'Men\'s Ethnic Kurta', 'Custom stitched ethnic kurta for men with premium fabric', 1899, '👔', 'tailor7.jpg'), "
    . "('Tailoring', 'Traditional Sherwani Stitching', 'Premium sherwani stitching with intricate detailing', 5999, '👔', 'tailor11.jpg'), "
    . "('Tailoring', 'Ethnic Waistcoat Set', 'Designer waistcoat with matching kurta for a formal ethnic look', 2299, '👔', 'tailor12.jpg'), "
    . "('Tailoring', 'Suit & Blazer Tailoring', 'Resize and refine suit/blazer fit for a sharp look', 1999, '🧵', 'tailor10.jpg'), "
    . "('Tailoring', 'Party Gown Alteration', 'Perfect fitting alteration with custom drape finish', 1499, '🪡', 'tailor8.jpg'), "
    . "('Tailoring', 'Kurta Pajama Set', 'Traditional kurta stitching with premium fabric finish', 1599, '👔', 'tailor6.jpg'), "
    . "('Tailoring', 'Shirt Stitching & Sleeve Adjustment', 'Custom shirt stitching with sleeve alignment and finishing', 899, '✂️', 'tailor9.jpg'), "
    . "('Tailoring', 'Dupatta Draping & Styling', 'Elegant dupatta drape styling for events and functions', 799, '🧣', 'tailor2.jpg'), "
    . "('Tailoring', 'Embroidery & Zari Finishing', 'Premium embroidery and zari border finishing for traditional looks', 2599, '✨', 'tailor3.jpg'), "

    . "('Makeup', 'Bridal Makeup Package', 'Full bridal look with long-lasting finish and glow', 8999, '💄', 'makeup3.jpg'), "
    . "('Makeup', 'Engagement Makeup', 'Flawless engagement look with premium products', 4999, '💋', 'makeup1.jpg'), "
    . "('Makeup', 'Photoshoot Makeup', 'Camera-ready makeup for professional shoots', 3499, '📸', 'makeup2.jpg'), "
    . "('Makeup', 'Party Glam Makeup', 'Bold party glam with clean base and perfect highlights', 5999, '✨', 'makeup4.jpg'), "
    . "('Makeup', 'HD / Airbrush Makeup', 'HD coverage with airbrush style for studio-ready skin', 7499, '🫧', 'makeup5.jpg'), "
    . "('Makeup', 'Bridal Trial Session', 'Trial run for bridal makeup with customized shades', 1999, '🧡', 'makeup6.jpg'), "
    . "('Makeup', 'Mehendi Glow Setup', 'Mehendi-day makeup with fresh glow and stain-safe finish', 2499, '🌿', 'makeup7.jpg'), "
    . "('Makeup', 'Eye Glam & Lashes', 'Defined eyes with lashes and long-wear kajal/liner look', 1799, '👁️', 'makeup 8.jpg'), "
    . "('Makeup', 'Lip + Base Perfection', 'Premium base and lip shade perfection for everyday to events', 1299, '💄', 'makeup 9.jpg'), "
    . "('Makeup', 'Luxury Airbrush Session', 'Premium airbrush application for a weightless, flawless finish', 8499, '💨', 'makeup10.jpg'), "
    . "('Makeup', 'Sider / Bridesmaid Look', 'Elegant and subtle look for bridesmaids and family members', 2999, '👭', 'makeup11.jpg'), "
    . "('Makeup', 'Evening Event Glow', 'Sophisticated evening look with luminous skin and defined features', 3999, '🌙', 'makeup12.jpg'), "
    . "('Makeup', 'Matte Finish Makeup', 'Full matte coverage for long duration events and outdoor shoots', 4499, '✨', 'makeup13.jpg'), "
    . "('Makeup', 'Traditional Festive Look', 'Graceful traditional makeup tailored for festivals and family rituals', 2599, '🪔', 'makeup14.jpg'), "
    . "('Makeup', 'Editorial Fashion Makeup', 'Bold, high-fashion editorial makeup for portfolio and runway', 6999, '👠', 'makeup15.jpg'), "

    . "('Jewellery', 'Kundan Bridal Set', 'Complete kundan set with necklace, earrings and maang tikka', 12999, '💎', 'jewel3.jpg'), "
    . "('Jewellery', 'Polki Necklace', 'Handcrafted polki necklace for festive occasions', 8999, '👑', 'jewel1.webp'), "
    . "('Jewellery', 'Bangles Set', 'Classic and gold-plated bangles set of 12', 1299, '✨', 'bangle1.webp'), "
    . "('Jewellery', 'Jhumka Earrings Set', 'Traditional jhumka earrings to complete your festive outfit', 1599, '🧿', 'jewel2.webp'), "
    . "('Jewellery', 'Pearl & Stone Bracelet', 'Refined pearl and stone bracelet for weddings and parties', 2499, '🌟', 'jewel4.jpg'), "
    . "('Jewellery', 'Stone Ring Set', 'Elegant stone ring set for daily and festive styling', 1999, '💍', 'jewel 5.jpg'), "
    . "('Jewellery', 'Maang Tikka Set', 'Traditional maang tikka with matching detailing for bridal charm', 4499, '👑', 'jewel 6.jpg'), "
    . "('Jewellery', 'Temple Jewellery Earrings', 'Temple-style earrings that match ethnic outfits perfectly', 2199, '🌼', 'jewel 7.jpg'), "
    . "('Jewellery', 'Pendant Necklace Set', 'Elegant pendant necklace for everyday and festive styling', 3299, '🔶', 'jewel 8.jpg'), "
    . "('Jewellery', 'Diamond Bridal Set', 'Exquisite diamond-studded bridal set for a royal wedding look', 24999, '💍', 'jewel 9.jpg'), "
    . "('Jewellery', 'Gold Plated Necklace', 'Finely crafted gold-plated necklace for traditional events', 5499, '🟡', 'jewel 10.jpg'), "
    . "('Jewellery', 'Traditional Anklets', 'Beautifully designed silver-finish anklets for ethnic charm', 1499, '👣', 'jewel 11.jpg'), "
    . "('Jewellery', 'Diamond Ring', 'Elegant diamond ring for engagement and special moments', 15999, '💍', 'jewel2.webp'), "
    . "('Jewellery', 'Luxury Pearl Set', 'Handpicked pearls with silver clasp for a royal look', 7999, '📿', 'jewel3.jpg'), "
    . "('Jewellery', 'Gold Plated Bangles', 'Premium gold plated bangles for festive wear', 2499, '✨', 'jewel1.webp')"
    . " ON DUPLICATE KEY UPDATE "
    . "description = VALUES(description), "
    . "price = VALUES(price), "
    . "icon = VALUES(icon), "
    . "image_url = VALUES(image_url)"
);

$conn->query(
    "CREATE TABLE IF NOT EXISTS booking_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id INT NOT NULL,
        service_id INT NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        unit_price DECIMAL(10,2) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_bi_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
        CONSTRAINT fk_bi_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
    )"
);

$conn->query(
    "CREATE TABLE IF NOT EXISTS password_resets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        staff_id INT NULL,
        token_hash VARCHAR(255) NOT NULL,
        expires_at DATETIME NOT NULL,
        used TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_reset_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        CONSTRAINT fk_reset_staff FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
        INDEX idx_token_hash (token_hash),
        INDEX idx_user_used (user_id, used),
        INDEX idx_staff_used (staff_id, used)
    )"
);

$resColStaff = $conn->query("SHOW COLUMNS FROM password_resets LIKE 'staff_id'");
if ($resColStaff && $resColStaff->num_rows === 0) {
    $conn->query("ALTER TABLE password_resets ADD COLUMN staff_id INT NULL AFTER user_id");
    $conn->query("ALTER TABLE password_resets MODIFY COLUMN user_id INT NULL");
    $conn->query("ALTER TABLE password_resets ADD CONSTRAINT fk_reset_staff FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE");
    $conn->query("ALTER TABLE password_resets ADD INDEX idx_staff_used (staff_id, used)");
}

// Staff module (auto-migration)
$conn->query(
    "CREATE TABLE IF NOT EXISTS staff (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(120) NOT NULL,
        email VARCHAR(120) NOT NULL UNIQUE,
        phone VARCHAR(30) DEFAULT NULL,
        department ENUM('Tailoring','Makeup','Jewellery','Reception','Other') NOT NULL DEFAULT 'Other',
        password_hash VARCHAR(255) NOT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
);

$conn->query(
    "CREATE TABLE IF NOT EXISTS staff_leave_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        staff_id INT NOT NULL,
        leave_type ENUM('Casual','Sick','Emergency','Other') NOT NULL DEFAULT 'Casual',
        start_date DATE NOT NULL,
        end_date DATE NOT NULL,
        reason TEXT,
        status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
        admin_note VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_leave_staff FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
        INDEX idx_leave_staff (staff_id),
        INDEX idx_leave_status (status)
    )"
);

$staffCol = $conn->query("SHOW COLUMNS FROM bookings LIKE 'staff_id'");
if ($staffCol && $staffCol->num_rows === 0) {
    $conn->query("ALTER TABLE bookings ADD COLUMN staff_id INT NULL AFTER user_id");
    $conn->query("ALTER TABLE bookings ADD INDEX idx_bookings_staff (staff_id)");
}

$staffFk = $conn->query("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'bookings'
      AND COLUMN_NAME = 'staff_id'
      AND REFERENCED_TABLE_NAME = 'staff'
    LIMIT 1");
if ($staffFk && $staffFk->num_rows === 0) {
    // Best-effort FK (older MySQL setups may ignore based on engine/config)
    $conn->query("ALTER TABLE bookings ADD CONSTRAINT fk_bookings_staff FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE SET NULL");
}
?>
