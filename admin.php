<?php
session_start();
require_once 'database/init.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$db = getDB();

// Handle actions
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_admin') {
        $newUser = trim($_POST['new_username'] ?? '');
        $newPass = $_POST['new_password'] ?? '';
        if ($newUser && $newPass) {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT OR IGNORE INTO admins (username, password) VALUES (:u, :p)");
            $stmt->bindValue(':u', $newUser, SQLITE3_TEXT);
            $stmt->bindValue(':p', $hash, SQLITE3_TEXT);
            if ($stmt->execute()) {
                $message = "Admin '$newUser' berhasil ditambahkan!";
            }
        }
    }
    
    if ($action === 'delete_admin') {
        $delId = intval($_POST['del_id'] ?? 0);
        if ($delId && $delId != $_SESSION['admin_id']) {
            $stmt = $db->prepare("DELETE FROM admins WHERE id = :id");
            $stmt->bindValue(':id', $delId, SQLITE3_INTEGER);
            $stmt->execute();
            $message = "Admin berhasil dihapus!";
        }
    }
    
    if ($action === 'change_password') {
        $newPass = $_POST['change_password'] ?? '';
        if ($newPass) {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE admins SET password = :p WHERE id = :id");
            $stmt->bindValue(':p', $hash, SQLITE3_TEXT);
            $stmt->bindValue(':id', $_SESSION['admin_id'], SQLITE3_INTEGER);
            $stmt->execute();
            $message = "Password berhasil diubah!";
        }
    }
}

// Get all admins
$admins = [];
$result = $db->query("SELECT id, username, created_at FROM admins ORDER BY id");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $admins[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LSPD Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="main-content" style="margin-left:0;">
    <div class="admin-header">
        <div>
            <h2 class="page-title"><i class="fa-solid fa-shield-halved" style="color:#f59e0b"></i> Admin Panel</h2>
            <p class="page-subtitle">Selamat datang, <strong style="color:#f59e0b"><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></p>
        </div>
        <div style="display:flex;gap:10px;">
            <a href="index.php" class="btn-copy" style="text-decoration:none;">← Kembali</a>
            <a href="logout.php" class="btn-logout" style="text-decoration:none;">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </div>

    <?php if ($message): ?>
    <div style="background:rgba(16,185,129,0.15);border:1px solid #10b981;color:#a7f3d0;padding:12px;border-radius:6px;margin-bottom:20px;font-size:14px;">
        <?= htmlspecialchars($message) ?>
    </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stat-cards">
        <div class="stat-card">
            <i class="fa-solid fa-users stat-icon"></i>
            <div class="stat-label">Total Admin</div>
            <div class="stat-value"><?= count($admins) ?></div>
        </div>
        <div class="stat-card">
            <i class="fa-solid fa-file-lines stat-icon"></i>
            <div class="stat-label">Total Halaman</div>
            <div class="stat-value">14</div>
        </div>
        <div class="stat-card">
            <i class="fa-solid fa-shield-halved stat-icon"></i>
            <div class="stat-label">Status</div>
            <div class="stat-value" style="color:#10b981;font-size:18px;">Online</div>
        </div>
    </div>

    <div class="row">
        <!-- Admin List -->
        <div class="col-7">
            <div class="content-card">
                <h3><i class="fa-solid fa-users" style="color:#f59e0b"></i> Daftar Admin</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td><?= $admin['id'] ?></td>
                            <td style="color:#f8fafc;font-weight:600;"><?= htmlspecialchars($admin['username']) ?></td>
                            <td><?= $admin['created_at'] ?></td>
                            <td>
                                <?php if ($admin['id'] != $_SESSION['admin_id']): ?>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus admin ini?')">
                                    <input type="hidden" name="action" value="delete_admin">
                                    <input type="hidden" name="del_id" value="<?= $admin['id'] ?>">
                                    <button type="submit" style="background:#dc3545;color:#fff;border:none;padding:5px 12px;border-radius:4px;cursor:pointer;font-size:12px;">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                                <?php else: ?>
                                <span style="color:#94a3b8;font-size:12px;">(Anda)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Admin & Change Password -->
        <div class="col-5">
            <div class="content-card">
                <h3><i class="fa-solid fa-user-plus" style="color:#f59e0b"></i> Tambah Admin</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_admin">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="new_username" class="report-input" placeholder="Username baru" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="new_password" class="report-input" placeholder="Password baru" required>
                    </div>
                    <button type="submit" class="btn-generate"><i class="fa-solid fa-plus"></i> Tambah Admin</button>
                </form>
            </div>

            <div class="content-card">
                <h3><i class="fa-solid fa-key" style="color:#f59e0b"></i> Ganti Password</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="change_password">
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="change_password" class="report-input" placeholder="Password baru Anda" required>
                    </div>
                    <button type="submit" class="btn-generate"><i class="fa-solid fa-save"></i> Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
