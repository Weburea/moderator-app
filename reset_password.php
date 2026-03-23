<?php
include 'db.php';

$error = "";
$message = "";
$email = isset($_GET['email']) ? $_GET['email'] : '';
$code = isset($_GET['code']) ? $_GET['code'] : '';

// Final check before showing the form with Prepared Statement
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND reset_code = ? AND reset_expires > NOW()");
$stmt->bind_param("ss", $email, $code);
$stmt->execute();
$check = $stmt->get_result();

if ($check->num_rows == 0) {
    header("Location: forgot_password.php?error=invalid_session");
    exit();
}

if (isset($_POST['reset_pwd'])) {
    // CSRF Validation
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        $error = "Session expired or invalid request. Please try again.";
    } else {
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        if ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ?, reset_code = NULL, reset_expires = NULL WHERE email = ?");
            $stmt->bind_param("ss", $hashed, $email);
            $update = $stmt->execute();
            
            if ($update) {
                header("Location: login.php?success=password_updated");
                exit();
            } else {
                $error = "Failed to update password. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <?php
    $page_title_seo = "Reset Password";
    include 'includes/seo.php';
    ?>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: { "primary": "#f97316" },
                    fontFamily: { "display": ["'Plus Jakarta Sans'", "sans-serif"] },
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 font-display min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-[480px] bg-white rounded-[2.5rem] p-10 md:p-16 shadow-2xl shadow-slate-200 border border-slate-100">
        <div class="text-center mb-10">
            <div class="h-16 w-16 mx-auto rounded-2xl bg-orange-50 border border-orange-100 flex items-center justify-center text-primary mb-6">
                <span class="material-symbols-outlined text-4xl">lock_reset</span>
            </div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-3">Set New Password</h1>
            <p class="text-slate-500 font-medium">Create a strong, secure password for your account.</p>
        </div>

        <?php if ($error): ?>
            <div class="w-full p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 font-bold text-sm mb-8 flex items-center gap-3">
                <span class="material-symbols-outlined text-xl">error</span>
                <p><?php echo $error; ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-8">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div class="space-y-6">
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700 ml-1" for="password">New Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]">lock_open</span>
                        </div>
                        <input class="block w-full rounded-xl border-slate-200 bg-slate-50/50 py-4.5 pl-12 pr-4 text-slate-900 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" 
                               id="password" name="password" placeholder="••••••••" type="password" required />
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700 ml-1" for="confirm_password">Confirm New Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]">verified_user</span>
                        </div>
                        <input class="block w-full rounded-xl border-slate-200 bg-slate-50/50 py-4.5 pl-12 pr-4 text-slate-900 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" 
                               id="confirm_password" name="confirm_password" placeholder="••••••••" type="password" required />
                    </div>
                </div>
            </div>
            
            <button class="w-full flex justify-center items-center py-5 border border-transparent rounded-2xl shadow-xl shadow-orange-500/20 text-base font-black text-white bg-primary hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-primary/20 transition-all active:scale-[0.98]" name="reset_pwd" type="submit">
                Update Password
            </button>
        </form>
    </div>
</body>
</html>
