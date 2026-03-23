<?php
include 'db.php';

$error = "";
$success = "";

if (isset($_POST['register'])) {
    // CSRF Validation
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        $error = "Session expired or invalid request. Please try again.";
    } else {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (empty($name) || empty($email) || empty($password)) {
            $error = "Please fill in all fields.";
        } elseif (strlen($password) < 8) {
            $error = "Password must be at least 8 characters.";
        } else {
            // Restriction check
            $allowed = false;
            if (stripos($email, 'weburea') !== false || stripos($email, 'webagency') !== false) {
                $allowed = true;
            }

            if (!$allowed) {
                $error = "Registration failed. Please contact the administrator for access.";
            } else {
                // Check if email exists with Prepared Statement
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                if ($stmt->get_result()->num_rows > 0) {
                    $error = "Email already registered.";
                } else {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $name, $email, $hashed);
                    if ($stmt->execute()) {
                        $success = "Account created successfully! Redirecting to login...";
                        header("refresh:2;url=login.php");
                    } else {
                        $error = "Registration failed. Please try again.";
                    }
                }
            }
        }
    }
}

$pageTitle = "Create Account";
?>

<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Register | Weburea Agency</title>
    <?php
    $page_title_seo = "Register";
    $page_desc_seo = "Join the Weburea Agency moderator rotation.";
    include 'includes/seo.php';
    ?>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#f97316",
                        "background-light": "#f8fafc",
                    },
                    fontFamily: {
                        "display": ["'Plus Jakarta Sans'", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.75rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                    },
                },
            },
        }
    </script>
    <style>
        body {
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

<body class="bg-background-light font-display antialiased overflow-x-hidden">

    <div class="flex min-h-screen">
        <!-- Left Side: Branding / Marketing (Same as Login) -->
        <section
            class="hidden lg:flex lg:w-1/2 relative flex-col justify-between p-16 overflow-hidden bg-gradient-to-br from-orange-400 to-orange-600 text-white">
            <div class="absolute inset-0 z-0 opacity-100 pointer-events-none animate-pattern"></div>
            <div
                class="absolute inset-0 opacity-40 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-white via-transparent to-transparent">
            </div>

            <div class="relative z-10">
                <a href="index.php" class="flex items-center gap-4 group">
                    <div
                        class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/20 backdrop-blur-xl border border-white/30 shadow-2xl animate-logo-pulse group-hover:bg-white/30 transition-all">
                        <img src="images/logo.svg" alt="Logo" class="h-10 w-10 brightness-0 invert">
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="text-3xl font-extrabold tracking-tighter text-white">Weburea</span>
                        <span class="text-xs font-bold tracking-[0.2em] uppercase text-white/60 -mt-1">Agency</span>
                    </div>
                </a>
            </div>

            <div class="relative z-10 max-w-lg fade-in">
                <div
                    class="mb-8 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-sm font-medium">
                    <span class="material-symbols-outlined text-sm">stars</span>
                    Team Efficiency Redefined
                </div>
                <h2 class="text-5xl font-black leading-[1.1] tracking-tight mb-6">
                    Join the Moderator Rotation System
                </h2>
                <p class="text-xl text-white/90 leading-relaxed mb-10 font-medium">
                    Create your account to participate in weekly moderator selection. Ensure every voice is heard and
                    every meeting stays on track.
                </p>

                <div class="space-y-6">
                    <div
                        class="flex items-start gap-4 p-4 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10">
                        <div class="p-2.5 rounded-xl bg-white/20 text-white">
                            <span class="material-symbols-outlined">event_repeat</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">Fair Rotation</h4>
                            <p class="text-sm text-white/70">Automated scheduling ensures an equitable distribution of
                                roles.</p>
                        </div>
                    </div>
                    <div
                        class="flex items-start gap-4 p-4 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/10">
                        <div class="p-2.5 rounded-xl bg-white/20 text-white">
                            <span class="material-symbols-outlined">notifications_active</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">Smart Alerts</h4>
                            <p class="text-sm text-white/70">Get notified when it's your turn to lead the discussion.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex flex-col gap-3 text-sm text-white/70">
                <p class="font-medium text-left">Trusted by co-founders for efficient sync management.</p>
                <div class="flex items-center gap-4">
                    <span
                        class="hover:text-white cursor-pointer transition-colors font-semibold uppercase tracking-wider text-[10px]">©
                        2024 Weburea Agency</span>
                </div>
            </div>
        </section>

        <!-- Right Side: Registration Form -->
        <section class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-20 bg-white overflow-y-auto">
            <div class="w-full max-w-[440px] space-y-10">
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

                <div class="space-y-2">
                    <h3 class="text-4xl font-extrabold tracking-tight text-slate-900">Create Account</h3>
                    <p class="text-slate-500 font-medium text-lg">Join us and start managing your team effectively.</p>
                </div>

                <?php if ($error): ?>
                    <div class="p-4 rounded-xl bg-red-50 border border-red-100 flex items-center gap-3">
                        <span class="material-symbols-outlined text-red-500">error</span>
                        <p class="text-sm font-bold text-red-600"><?php echo $error; ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="p-4 rounded-xl bg-green-50 border border-green-100 flex items-center gap-3">
                        <span class="material-symbols-outlined text-green-500">check_circle</span>
                        <p class="text-sm font-bold text-green-700"><?php echo $success; ?></p>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <div class="space-y-5">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700 ml-1" for="name">Full Name</label>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">person</span>
                                </div>
                                <input
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50/50 py-4 pl-12 pr-4 text-slate-900 placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none"
                                    id="name" name="name" placeholder="John Doe" type="text" required />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700 ml-1" for="email">Email Address</label>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">mail</span>
                                </div>
                                <input
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50/50 py-4 pl-12 pr-4 text-slate-900 placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none"
                                    id="email" name="email" placeholder="name@weburea.com" type="email" required />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700 ml-1" for="password">Password</label>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">lock</span>
                                </div>
                                <input
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50/50 py-4 pl-12 pr-12 text-slate-900 placeholder:text-slate-400 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none"
                                    id="password" name="password" placeholder="••••••••" type="password" required />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 py-1 ml-1">
                        <input
                            class="h-5 w-5 rounded border-slate-300 text-primary focus:ring-primary/20 cursor-pointer"
                            id="terms" type="checkbox" required />
                        <label class="text-sm font-medium text-slate-600 select-none cursor-pointer" for="terms">
                            I agree to the <a class="text-primary font-bold hover:underline" href="terms.php"
                                target="_blank">Terms</a> and <a class="text-primary font-bold hover:underline"
                                href="privacy.php" target="_blank">Privacy</a>.
                        </label>
                    </div>

                    <button
                        class="w-full flex justify-center items-center py-4 border border-transparent rounded-xl shadow-xl shadow-orange-500/20 text-base font-black text-white bg-primary hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-primary/20 transition-all active:scale-[0.98]"
                        name="register" type="submit">
                        Join Weburea Agency
                    </button>
                </form>

                <div class="text-center">
                    <p class="text-slate-500 font-medium">
                        Already part of the team?
                        <a class="text-primary font-bold hover:text-orange-600 transition-colors ml-1"
                            href="login.php">Log in</a>
                    </p>
                </div>
            </div>
        </section>
    </div>

</body>

</html>