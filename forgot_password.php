<?php
include 'db.php';
include 'includes/mailer.php';

$message = "";
$error = "";

if (isset($_POST['send_code'])) {
    // CSRF Validation
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        $error = "Session expired or invalid request. Please try again.";
    } else {
        $email = $_POST['email'];
        
        // Check if user exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $check = $stmt->get_result();

        if ($check->num_rows > 0) {
            $code = rand(100000, 999999);
            $expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
            
            // Update user with reset code
            $stmt = $conn->prepare("UPDATE users SET reset_code = ?, reset_expires = ? WHERE email = ?");
            $stmt->bind_param("sss", $code, $expires, $email);
            $update = $stmt->execute();
            
            $send_result = sendResetEmail($email, $code);
            if ($update && $send_result === true) {
                header("Location: verify_code.php?email=" . urlencode($email));
                exit();
            } else {
                $error = "Failed to send reset code. " . ($send_result !== true ? $send_result : "Please try again later.");
            }
        } else {
            $error = "No account found with that email address.";
        }
    }
}
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <?php
    $page_title_seo = "Forgot Password";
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
        @keyframes logoPulse { 0%, 100% { transform: rotate(0deg); filter: drop-shadow(0 0 0px rgba(249,115,22,0)); } 50% { transform: rotate(-12deg); filter: drop-shadow(0 0 15px rgba(249,115,22,0.6)); } }
        .animate-logo-pulse { animation: logoPulse 3s ease-in-out infinite; }
        @keyframes gridFlow { from { background-position: 0 0; } to { background-position: 0 40px; } }
        .animate-pattern { background-image: linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 40px 40px; animation: gridFlow 15s linear infinite; }
        .fade-in { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-slate-50 font-display antialiased overflow-x-hidden">
    <div class="flex min-h-screen">
        <!-- Sidebar Branding -->
        <section class="hidden lg:flex lg:w-1/2 relative flex-col justify-between p-16 overflow-hidden bg-gradient-to-br from-orange-400 to-orange-600 text-white">
            <div class="absolute inset-0 z-0 opacity-40 animate-pattern"></div>
            <div class="relative z-10">
                <a href="index.php" class="flex items-center gap-4 group">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 border border-white/30 shadow-2xl animate-logo-pulse group-hover:bg-white/30 transition-all">
                        <img src="images/logo.svg" alt="Logo" class="h-10 w-10 brightness-0 invert">
                    </div>
                    <div class="flex flex-col">
                        <span class="text-3xl font-extrabold tracking-tighter">Weburea</span>
                        <span class="text-xs font-bold tracking-[0.2em] uppercase text-white/60 -mt-1">Agency</span>
                    </div>
                </a>
            </div>
            <div class="relative z-10 max-w-lg fade-in">
                <h2 class="text-5xl font-black leading-[1.1] tracking-tight mb-6">Account Recovery</h2>
                <p class="text-xl text-white/90 leading-relaxed font-secondary">Enter your email and we'll send you a secure 6-digit code to reset your password. It's fast and secure.</p>
            </div>
            <div class="relative z-10 text-sm text-white/70 italic">&copy; 2024 Weburea Agency Moderator System</div>
        </section>

        <!-- Form Section -->
        <section class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-20 bg-white">
            <div class="w-full max-w-[440px] space-y-12">
                <div class="lg:hidden flex justify-center mb-10">
                    <a href="index.php" class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 border border-orange-100 shadow-sm animate-logo-pulse">
                            <img src="images/logo.svg" alt="Logo" class="h-8 w-8 text-primary">
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="text-2xl font-black text-slate-900 leading-none">Weburea</span>
                            <span class="text-[0.6rem] font-bold tracking-[0.3em] uppercase text-slate-400 mt-0.5">Agency</span>
                        </div>
                    </a>
                </div>

                <div class="space-y-4">
                    <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Forgot Password</h1>
                    <p class="text-slate-500 font-medium text-lg leading-relaxed">Enter your registered email address to receive a verification code.</p>
                </div>

                <?php if ($error): ?>
                    <div class="p-4 rounded-xl bg-red-50 border border-red-100 flex items-center gap-3 text-red-600 font-bold text-sm">
                        <span class="material-symbols-outlined">error</span>
                        <p><?php echo $error; ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-8">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700 ml-1" for="email">Email Address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-primary transition-colors">
                                <span class="material-symbols-outlined text-[20px]">mail</span>
                            </div>
                            <input class="block w-full rounded-xl border-slate-200 bg-slate-50/50 py-4.5 pl-12 pr-4 text-slate-900 placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" id="email" name="email" placeholder="name@weburea.com" type="email" required />
                        </div>
                    </div>
                    <button class="w-full flex justify-center items-center py-4 border border-transparent rounded-xl shadow-xl shadow-orange-500/20 text-base font-black text-white bg-primary hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-primary/20 transition-all active:scale-[0.98]" name="send_code" type="submit">
                        Send Reset Code
                    </button>
                </form>

                <div class="text-center pt-4">
                    <a href="login.php" class="text-sm font-black text-slate-400 hover:text-primary transition-all inline-flex items-center gap-2 group">
                        <span class="material-symbols-outlined text-lg group-hover:-translate-x-1 transition-transform">arrow_back</span>
                        Back to Login
                    </a>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
