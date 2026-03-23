<?php
include 'db.php';

$error = "";
$email = isset($_GET['email']) ? $_GET['email'] : '';

if (isset($_POST['verify'])) {
    // CSRF Validation
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        $error = "Session expired or invalid request. Please try again.";
    } else {
        $code = $_POST['code'];
        
        // Check code in DB with Prepared Statement
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND reset_code = ? AND reset_expires > NOW()");
        $stmt->bind_param("ss", $email, $code);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            header("Location: reset_password.php?email=" . urlencode($email) . "&code=" . urlencode($code));
            exit();
        } else {
            $error = "Invalid or expired verification code.";
        }
    }
}
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <?php
    $page_title_seo = "Verify Code";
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
        .code-input { letter-spacing: 1em; text-align: center; font-size: 2rem; }
    </style>
</head>
<body class="bg-slate-50 font-display min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-[480px] bg-white rounded-[2.5rem] p-10 md:p-16 shadow-2xl shadow-slate-200 border border-slate-100 flex flex-col items-center">
        <div class="h-16 w-16 rounded-2xl bg-orange-50 border border-orange-100 flex items-center justify-center text-primary mb-8 animate-bounce">
            <span class="material-symbols-outlined text-4xl">mark_email_unread</span>
        </div>
        
        <h1 class="text-3xl font-black text-slate-900 text-center mb-4 tracking-tight">Check Your Email</h1>
        <p class="text-slate-500 font-medium text-center mb-2 leading-relaxed px-4">We've sent a 6-digit verification code to <span class="text-slate-900 font-bold"><?php echo htmlspecialchars($email); ?></span></p>
        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest text-center mb-10 italic">Don't forget to check your <span class="text-primary">spam folder</span> if you don't see it!</p>

        <?php if ($error): ?>
            <div class="w-full p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 font-bold text-sm mb-8 flex items-center gap-3">
                <span class="material-symbols-outlined text-xl">error</span>
                <p><?php echo $error; ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" class="w-full space-y-8">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div class="space-y-3">
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest text-center" for="code">Enter Verification Code</label>
                <input class="block w-full rounded-2xl border-2 border-slate-100 bg-slate-50 py-5 text-4xl font-black text-primary tracking-[0.5em] text-center focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" 
                       id="code" name="code" maxlength="6" placeholder="000000" type="text" pattern="\d{6}" required />
            </div>
            
            <button class="w-full flex justify-center items-center py-5 border border-transparent rounded-2xl shadow-xl shadow-orange-500/20 text-base font-black text-white bg-primary hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-primary/20 transition-all active:scale-[0.98]" name="verify" type="submit">
                Verify Code
            </button>
        </form>

        <p class="mt-10 text-sm font-bold text-slate-400">Didn't receive the email? <a href="forgot_password.php" class="text-primary hover:underline">Resend Code</a></p>
    </div>
</body>
</html>
