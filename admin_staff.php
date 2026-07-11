<?php
require_once "admin_header.php";

$msg = "";
$msgClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "add_staff") {
        $name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $department = $_POST["department"] ?? "Other";
        $password = $_POST["password"] ?? "";

        $allowedDept = ["Tailoring", "Makeup", "Jewellery", "Reception", "Other"];

        if ($name !== "" && $email !== "" && $password !== "" && in_array($department, $allowedDept, true)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $st = $conn->prepare(
                "INSERT INTO staff (full_name, email, phone, department, password_hash) VALUES (?, ?, ?, ?, ?)"
            );
            $st->bind_param("sssss", $name, $email, $phone, $department, $hash);
            if ($st->execute()) {
                $msg = "Staff account created.";
                $msgClass = "success";
            } else {
                $msg = "Could not create staff. Email might already exist.";
                $msgClass = "error";
            }
            $st->close();
        } else {
            $msg = "Please fill valid staff details.";
            $msgClass = "error";
        }
    } elseif ($action === "toggle_active") {
        $sid = (int)($_POST["staff_id"] ?? 0);
        if ($sid > 0) {
            $st = $conn->prepare("UPDATE staff SET is_active = IF(is_active=1,0,1) WHERE id = ?");
            $st->bind_param("i", $sid);
            $st->execute();
            $st->close();
            $msg = "Staff status updated.";
            $msgClass = "success";
        }
    } elseif ($action === "reset_password") {
        $sid = (int)($_POST["staff_id"] ?? 0);
        $newPassword = $_POST["new_password"] ?? "";
        if ($sid > 0 && $newPassword !== "") {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $st = $conn->prepare("UPDATE staff SET password_hash = ? WHERE id = ?");
            $st->bind_param("si", $hash, $sid);
            $st->execute();
            $st->close();
            $msg = "Staff password reset.";
            $msgClass = "success";
        } else {
            $msg = "Enter a new password to reset.";
            $msgClass = "error";
        }
    } elseif ($action === "edit_staff") {
        $sid = (int)($_POST["staff_id"] ?? 0);
        $name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $department = $_POST["department"] ?? "Other";

        if ($sid > 0 && $name !== "" && $email !== "") {
            $st = $conn->prepare("UPDATE staff SET full_name=?, email=?, phone=?, department=? WHERE id=?");
            $st->bind_param("ssssi", $name, $email, $phone, $department, $sid);
            if ($st->execute()) {
                $msg = "Staff details updated.";
                $msgClass = "success";
            } else {
                $msg = "Could not update staff. Email might already be taken.";
                $msgClass = "error";
            }
            $st->close();
        }
    }
}

$editStaff = null;
if (isset($_GET["edit_id"])) {
    $eid = (int)$_GET["edit_id"];
    $est = $conn->prepare("SELECT id, full_name, email, phone, department FROM staff WHERE id = ?");
    $est->bind_param("i", $eid);
    $est->execute();
    $editStaff = $est->get_result()->fetch_assoc();
    $est->close();
}

$staffRows = $conn->query("SELECT id, full_name, email, phone, department, is_active, created_at FROM staff WHERE is_active = 1 ORDER BY id DESC");
$pendingRows = $conn->query("SELECT id, full_name, email, phone, department, created_at FROM staff WHERE is_active = 0 ORDER BY id DESC");
?>

<section class="hero admin-hero">
    <h1>Manage Staff</h1>
    <p>Create staff accounts for Tailoring, Makeup, Jewellery and more. Assign bookings from the Bookings screen.</p>
</section>

<?php if ($msg !== ""): ?>
    <div class="msg <?php echo $msgClass; ?>"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<section class="form-card admin-form-card">
    <?php if ($editStaff): ?>
        <h3>Edit Staff: <?php echo htmlspecialchars($editStaff["full_name"]); ?></h3>
        <form method="POST" action="admin_staff.php">
            <input type="hidden" name="action" value="edit_staff">
            <input type="hidden" name="staff_id" value="<?php echo (int)$editStaff["id"]; ?>">
            <div class="row">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($editStaff["full_name"]); ?>" required>
                </div>
                <div>
                    <label>Department</label>
                    <select name="department">
                        <option <?php echo $editStaff["department"] === "Tailoring" ? "selected" : ""; ?>>Tailoring</option>
                        <option <?php echo $editStaff["department"] === "Makeup" ? "selected" : ""; ?>>Makeup</option>
                        <option <?php echo $editStaff["department"] === "Jewellery" ? "selected" : ""; ?>>Jewellery</option>
                        <option <?php echo $editStaff["department"] === "Reception" ? "selected" : ""; ?>>Reception</option>
                        <option <?php echo $editStaff["department"] === "Other" ? "selected" : ""; ?>>Other</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($editStaff["email"]); ?>" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($editStaff["phone"]); ?>">
                </div>
            </div>
            <button type="submit">Update Staff Details</button>
            <a href="admin_staff.php" class="btn btn-secondary">Cancel</a>
        </form>
    <?php else: ?>
        <h3>Add New Staff</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add_staff">
            <div class="row">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>
                <div>
                    <label>Department</label>
                    <select name="department">
                        <option>Tailoring</option>
                        <option>Makeup</option>
                        <option>Jewellery</option>
                        <option>Reception</option>
                        <option>Other</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div>
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input type="text" name="phone">
                </div>
            </div>
            <label>Temporary Password</label>
            <input type="text" name="password" required>
            <button type="submit">Create Staff</button>
        </form>
    <?php endif; ?>
</section>

<?php if ($pendingRows && $pendingRows->num_rows > 0): ?>
    <h3 style="color: var(--secondary); margin-top: 24px;"><i class="fa-solid fa-user-clock"></i> Pending Staff Approvals</h3>
    <table class="table" style="border: 2px solid var(--secondary);">
        <thead>
        <tr style="background: rgba(106, 45, 216, 0.05);"><th>Name</th><th>Email</th><th>Phone</th><th>Department</th><th>Requested</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php while ($p = $pendingRows->fetch_assoc()): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($p["full_name"]); ?></strong></td>
                <td><?php echo htmlspecialchars($p["email"]); ?></td>
                <td><?php echo htmlspecialchars($p["phone"] ?? "-"); ?></td>
                <td><?php echo htmlspecialchars($p["department"]); ?></td>
                <td><?php echo htmlspecialchars($p["created_at"]); ?></td>
                <td>
                    <form method="POST" class="inline-form">
                        <input type="hidden" name="action" value="toggle_active">
                        <input type="hidden" name="staff_id" value="<?php echo (int)$p["id"]; ?>">
                        <button type="submit" class="btn" style="background: var(--secondary);">Approve Staff</button>
                    </form>
                    <a href="admin_staff.php?edit_id=<?php echo (int)$p["id"]; ?>" class="btn btn-secondary">Edit</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

<h3>Staff List</h3>
<table class="table">
    <thead>
    <tr><th>Name</th><th>Email</th><th>Phone</th><th>Department</th><th>Active</th><th>Created</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php while ($s = $staffRows->fetch_assoc()): ?>
        <tr>
                <td><?php echo htmlspecialchars($s["full_name"]); ?></td>
                <td><?php echo htmlspecialchars($s["email"]); ?></td>
                <td><?php echo htmlspecialchars($s["phone"] ?? "-"); ?></td>
                <td><?php echo htmlspecialchars($s["department"]); ?></td>
                <td><?php echo (int)$s["is_active"] === 1 ? "Yes" : "No"; ?></td>
                <td><?php echo htmlspecialchars($s["created_at"]); ?></td>
                <td>
                    <a href="admin_staff.php?edit_id=<?php echo (int)$s["id"]; ?>" class="btn btn-secondary">Edit</a>
                    <form method="POST" class="inline-form">
                        <input type="hidden" name="action" value="toggle_active">
                        <input type="hidden" name="staff_id" value="<?php echo (int)$s["id"]; ?>">
                        <button type="submit" class="btn btn-secondary" data-confirm="Change staff active status?">Toggle Active</button>
                    </form>
                    <form method="POST" class="inline-form">
                        <input type="hidden" name="action" value="reset_password">
                        <input type="hidden" name="staff_id" value="<?php echo (int)$s["id"]; ?>">
                        <input type="text" name="new_password" placeholder="New password" style="width:160px;display:inline-block;margin:0 6px 0 0;">
                        <button type="submit" class="btn" data-confirm="Reset password for this staff?">Reset Password</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once "admin_footer.php"; ?>

