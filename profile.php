<?php
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'] ?? null;
if (!$user_id && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
}

$error = "";
$success = "";

// Handle Profile Info Update
if (isset($_POST['update_info'])) {
    // CSRF Validation
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        $error = "Session expired or invalid request. Please try again.";
    } else {
        $name = $_POST['name'];
        $email = $_POST['email'];

        if (empty($name) || empty($email)) {
            $error = "Name and email are required.";
        } else {
            // Check if email is already taken with Prepared Statement
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $user_id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $error = "Email is already in use by another account.";
            } else {
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                $stmt->bind_param("ssi", $name, $email, $user_id);
                if ($stmt->execute()) {
                    $_SESSION['user_name'] = $name;
                    if (isset($_SESSION['user']['name']))
                        $_SESSION['user']['name'] = $name;
                    $success = "Profile information updated successfully!";
                } else {
                    $error = "Failed to update profile. Please try again.";
                }
            }
        }
    }
}

// Handle Password Change
if (isset($_POST['change_password'])) {
    // CSRF Validation
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        $error = "Session expired or invalid request. Please try again.";
    } else {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = "All password fields are required.";
        } elseif ($new_password !== $confirm_password) {
            $error = "New passwords do not match.";
        } elseif (strlen($new_password) < 8) {
            $error = "New password must be at least 8 characters.";
        } else {
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();

            if (password_verify($current_password, $user['password'])) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->bind_param("si", $hashed, $user_id);
                if ($stmt->execute()) {
                    $success = "Password changed successfully!";
                } else {
                    $error = "Failed to change password. Please try again.";
                }
            } else {
                $error = "Current password is incorrect.";
            }
        }
    }
}

// Fetch current user data with Prepared Statement
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$current_user = $stmt->get_result()->fetch_assoc();

$page_title = "My Profile";
?>
<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    $page_title_seo = "My Profile";
    $page_desc_seo = "Manage your Weburea Agency account settings and security.";
    include 'includes/seo.php';
    ?>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased">

    <div class="flex min-h-screen">
        <?php include 'includes/sidebar.php'; ?>

        <div class="flex-1 lg:ml-72 flex flex-col min-h-screen">
            <?php include 'includes/header.php'; ?>

            <main class="p-4 md:p-8 flex-1 flex items-center justify-center">
                <div class="w-full max-w-2xl">
                    <header class="mb-8 text-center">
                        <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">My Profile</h2>
                        <p class="text-slate-500 font-medium">Manage your personal information and security</p>
                    </header>

                    <?php if ($error): ?>
                        <div
                            class="mb-6 p-4 rounded-2xl bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800/30 flex items-center gap-3 animate-shake">
                            <span class="material-symbols-outlined text-red-500">error</span>
                            <p class="text-sm font-bold text-red-600 dark:text-red-400"><?php echo $error; ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div
                            class="mb-6 p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800/30 flex items-center gap-3 animate-fade-in">
                            <span class="material-symbols-outlined text-emerald-500">check_circle</span>
                            <p class="text-sm font-bold text-emerald-700 dark:text-emerald-400"><?php echo $success; ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="grid grid-cols-1 gap-8">
                        <!-- Profile Info Card -->
                        <div
                            class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] p-8 md:p-10 shadow-sm hover:shadow-xl transition-all group">
                            <div class="flex items-center gap-4 mb-8">
                                <div
                                    class="h-12 w-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined">person</span>
                                </div>
                                <h3 class="text-xl font-black tracking-tight">Personal Information</h3>
                            </div>

                            <form method="POST" class="space-y-6">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label
                                            class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Full
                                            Name</label>
                                        <input type="text" name="name"
                                            value="<?php echo htmlspecialchars($current_user['name']); ?>"
                                            class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-primary transition-all font-bold text-slate-700 dark:text-slate-200"
                                            required>
                                    </div>
                                    <div class="space-y-2">
                                        <label
                                            class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Email
                                            Address</label>
                                        <input type="email" name="email"
                                            value="<?php echo htmlspecialchars($current_user['email']); ?>"
                                            class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-primary transition-all font-bold text-slate-700 dark:text-slate-200"
                                            required>
                                    </div>
                                </div>
                                <button type="submit" name="update_info"
                                    class="w-full md:w-auto px-8 py-4 bg-primary hover:bg-orange-600 text-white font-black rounded-2xl shadow-lg shadow-orange-500/20 active:scale-95 transition-all uppercase tracking-widest text-xs">
                                    Update Profile
                                </button>
                            </form>
                        </div>

                        <!-- Change Password Card -->
                        <div
                            class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] p-8 md:p-10 shadow-sm hover:shadow-xl transition-all group">
                            <div class="flex items-center gap-4 mb-8">
                                <div
                                    class="h-12 w-12 rounded-2xl bg-Weburea-500/10 flex items-center justify-center text-Weburea-500 group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined">lock</span>
                                </div>
                                <h3 class="text-xl font-black tracking-tight">Security & Password</h3>
                            </div>

                            <form method="POST" class="space-y-6">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <div class="space-y-2">
                                    <label
                                        class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Current
                                        Password</label>
                                    <input type="password" name="current_password"
                                        class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-primary transition-all font-bold text-slate-700 dark:text-slate-200"
                                        required>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label
                                            class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">New
                                            Password</label>
                                        <input type="password" name="new_password"
                                            class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-primary transition-all font-bold text-slate-700 dark:text-slate-200"
                                            required>
                                    </div>
                                    <div class="space-y-2">
                                        <label
                                            class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Confirm
                                            New Password</label>
                                        <input type="password" name="confirm_password"
                                            class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-primary transition-all font-bold text-slate-700 dark:text-slate-200"
                                            required>
                                    </div>
                                </div>
                                <button type="submit" name="change_password"
                                    class="w-full md:w-auto px-8 py-4 bg-primary hover:bg-orange-600 text-white font-black rounded-2xl shadow-lg shadow-orange-500/20 active:scale-95 transition-all uppercase tracking-widest text-xs">
                                    Change Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </main>

            <?php include 'includes/footer.php'; ?>
        </div>
    </div>

</body>

</html>
