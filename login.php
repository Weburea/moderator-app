<?php
include 'db.php';

if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
if (isset($_POST['login'])) {
    // CSRF Validation
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        $error = "Session expired or invalid request. Please try again.";
    } else {
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (empty($email) || empty($password)) {
            $error = "Please fill in all fields.";
        } else {
            // Use Prepared Statement
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                // Regenerate session ID to prevent fixation
                session_regenerate_id(true);
                
                $_SESSION['user'] = $user;

                // Phase 21: Check for admin user
                if ($email === 'webureaagency@gmail.com') {
                    $_SESSION['admin'] = true;
                } else {
                    $_SESSION['admin'] = false;
                }

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <?php
    $page_title_seo = "Login";
    $page_desc_seo = "Sign in to the Weburea Agency moderator portal.";
    include 'includes/seo.php';
    ?>
    <style>
        borderRadius: {
            "DEFAULT": "0.75rem",
                "lg": "1rem",
                "xl": "1.5rem",
                "full": "9999px"
        }

        ,
        }

        ,
        }

        ,
        }

        </script><style>body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @keyframes logoPulse {
            0% {
                transform: rotate(0deg);
                filter: drop-shadow(0 0 0px rgba(249, 115, 22, 0));
            }

            50% {
                transform: rotate(-12deg);
                filter: drop-shadow(0 0 15px rgba(249, 115, 22, 0.6));
            }

            100% {
                transform: rotate(0deg);
                filter: drop-shadow(0 0 0px rgba(249, 115, 22, 0));
            }
        }

        .animate-logo-pulse {
            animation: logoPulse 3s ease-in-out infinite;
        }

        @keyframes gridFlow {
            from {
                background-position: 0 0;
            }

            to {
                background-position: 0 40px;
            }
        }

        .animate-pattern {
            background-image: linear-gradient(rgba(255, 255, 255, 0.15) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.15) 1px, transparent 1px);
            background-size: 40px 40px;
            animation: gridFlow 15s linear infinite;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display antialiased overflow-x-hidden">

    <div class="flex min-h-screen">
        <!-- Left Side: Branding & Visuals -->
        <div
            class="hidden lg:flex w-1/2 relative flex-col justify-between p-16 overflow-hidden bg-gradient-to-br from-orange-400 to-orange-600">
            <!-- Animated Pattern Overlay -->
            <div class="absolute inset-0 z-0 opacity-100 pointer-events-none animate-pattern"></div>

            <!-- Premium Gradient Overlays -->
            <div
                class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-white via-transparent to-transparent">
            </div>
            <div
                class="absolute inset-0 opacity-20 bg-[conic-gradient(from_0deg_at_50%_50%,_rgba(0,0,0,0.2)_0deg,_transparent_360deg)]">
            </div>

            <div class="relative z-10">
                <a href="index.php" class="flex items-center gap-4 group">
                    <div
                        class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-xl border border-white/30 shadow-2xl animate-logo-pulse group-hover:bg-white/30 transition-all">
                        <img src="images/logo.svg" alt="Logo" class="h-10 w-10 brightness-0 invert">
                    </div>
                    <div class="flex flex-col">
                        <span class="text-3xl font-extrabold tracking-tighter text-white">Weburea</span>
                        <span class="text-xs font-bold tracking-[0.2em] uppercase text-white/60 -mt-1">Agency</span>
                    </div>
                </a>
            </div>

            <div class="relative z-10 max-w-lg fade-in">
                <h2 class="text-5xl font-black text-white leading-[1.1] tracking-tight">
                    Run Your Weekly Meetings Smoothly
                </h2>
                <p class="mt-8 text-xl text-white/90 leading-relaxed font-medium">
                    Our moderator rotation system ensures fair and efficient leadership transitions for every session.
                </p>
            </div>

            <div class="relative z-10 flex flex-col gap-3 text-sm text-white/70">
                <p class="font-medium">Used by co-founders to assign moderators for Sunday & Wednesday syncs.</p>
                <div class="flex items-center gap-4">
                    <span class="hover:text-white cursor-pointer transition-colors font-semibold">© 2024 Weburea
                        Agency</span>
                    <span class="h-1 w-1 rounded-full bg-white/30"></span>
                    <span class="hover:text-white cursor-pointer transition-colors font-semibold">Privacy Policy</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 md:p-20 bg-white">
            <div class="w-full max-w-[440px] space-y-12">
                <!-- Mobile Logo -->
                <div class="lg:hidden flex justify-center mb-10">
                    <a href="index.php" class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 border border-orange-100 shadow-sm animate-logo-pulse">
                            <img src="images/logo.svg" alt="Logo" class="h-8 w-8 text-primary">
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="text-2xl font-black text-slate-900 leading-none">Weburea</span>
                            <span
                                class="text-[0.6rem] font-bold tracking-[0.3em] uppercase text-slate-400 mt-0.5">Agency</span>
                        </div>
                    </a>
                </div>

                <div class="space-y-3">
                    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900">Welcome Back</h1>
                    <p class="text-slate-500 font-medium text-lg">Sign in to your account to continue.</p>
                </div>

                <?php if ($error): ?>
                    <div class="p-4 rounded-xl bg-red-50 border border-red-100 flex items-center gap-3 animate-pulse">
                        <span class="material-symbols-outlined text-red-500 text-[20px]">error</span>
                        <p class="text-sm font-bold text-red-600"><?php echo $error; ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-8">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <div class="space-y-5">
                        <div class="space-y-2.5">
                            <label class="text-sm font-bold text-slate-700 ml-1" for="email">Email Address</label>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">mail</span>
                                </div>
                                <input
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50/50 py-4 pl-12 pr-4 text-slate-900 placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none"
                                    id="email" name="email" placeholder="name@weburea.com" type="email" required />
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between ml-1">
                                <label class="text-sm font-bold text-slate-700" for="password">Password</label>
                                <div class="text-right">
                                    <a class="text-xs font-bold text-primary hover:underline transition-all"
                                        href="forgot_password.php">Forgot password?</a>
                                </div>
                            </div>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">lock</span>
                                </div>
                                <input
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50/50 py-4 pl-12 pr-12 text-slate-900 placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none"
                                    id="password" name="password" placeholder="••••••••" type="password" required />
                                <button
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-slate-600 transition-colors"
                                    type="button"
                                    onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password'; this.children[0].textContent = p.type === 'password' ? 'visibility' : 'visibility_off'">
                                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center ml-1">
                        <input
                            class="h-5 w-5 rounded-lg border-slate-300 text-primary focus:ring-primary/20 cursor-pointer"
                            id="remember-me" name="remember-me" type="checkbox" />
                        <label class="ml-3 block text-sm font-semibold text-slate-600 cursor-pointer select-none"
                            for="remember-me">Keep me logged in</label>
                    </div>

                    <button
                        class="w-full flex justify-center items-center py-4 border border-transparent rounded-xl shadow-xl shadow-orange-500/20 text-base font-black text-white bg-primary hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-primary/20 transition-all active:scale-[0.98]"
                        name="login" type="submit">
                        Sign In to Weburea Agency
                    </button>
                </form>

                <div class="text-center pt-4">
                    <p class="text-slate-500 font-medium">
                        Don't have an account?
                        <a class="font-bold text-primary hover:text-orange-600 transition-colors inline-flex items-center gap-1"
                            href="register.php">
                            Create Account
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>