<?php
include 'db.php';
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en">

<head>
    <?php
    $page_title_seo = "Welcome";
    $page_desc_seo = "Automated moderator selection for Weburea Agency co-founders. Streamline your team sessions with ease.";
    include 'includes/seo.php';
    ?>
    <style>
        body {
            font-family: 'Inter', sans-serif;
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

        .animate-grid-flow {
            background-image: linear-gradient(rgba(255, 255, 255, 0.15) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.15) 1px, transparent 1px);
            background-size: 40px 40px;
            animation: gridFlow 15s linear infinite;
        }

        .premium-blur {
            backdrop-filter: blur(12px) saturate(180%);
            -webkit-backdrop-filter: blur(12px) saturate(180%);
        }

        /* Cycling Reveal Keyframes */
        @keyframes cycleFade {

            0%,
            28% {
                opacity: 1;
                filter: blur(0);
                transform: translateY(0);
            }

            33%,
            95% {
                opacity: 0;
                filter: blur(4px);
                transform: translateY(10px);
            }

            100% {
                opacity: 1;
                filter: blur(0);
                transform: translateY(0);
            }
        }

        @keyframes cycleFadeReverse {

            0%,
            28% {
                opacity: 0;
                filter: blur(4px);
                transform: translateY(10px);
            }

            33%,
            95% {
                opacity: 1;
                filter: blur(0);
                transform: translateY(0);
            }

            100% {
                opacity: 0;
                filter: blur(4px);
                transform: translateY(10px);
            }
        }

        .cycle-stage-1 {
            animation: cycleFade 12s infinite;
            --base-delay: 0s;
        }

        .cycle-stage-2 {
            animation: cycleFade 12s infinite;
            animation-delay: 4s;
            opacity: 0;
            --base-delay: 4s;
        }

        .cycle-stage-3 {
            animation: cycleFade 12s infinite;
            animation-delay: 8s;
            opacity: 0;
            --base-delay: 8s;
        }

        .cycle-skeleton-1 {
            animation: cycleFadeReverse 12s infinite;
            --base-delay: 0s;
        }

        .cycle-skeleton-2 {
            animation: cycleFadeReverse 12s infinite;
            animation-delay: 4s;
            opacity: 1;
            --base-delay: 4s;
        }

        .cycle-skeleton-3 {
            animation: cycleFadeReverse 12s infinite;
            animation-delay: 8s;
            opacity: 1;
            --base-delay: 8s;
        }

        .stagger-1 {
            animation-delay: calc(var(--base-delay) + 0.15s) !important;
        }

        .stagger-2 {
            animation-delay: calc(var(--base-delay) + 0.3s) !important;
        }

        .stagger-3 {
            animation-delay: calc(var(--base-delay) + 0.45s) !important;
        }

        .stagger-4 {
            animation-delay: calc(var(--base-delay) + 0.6s) !important;
        }

        .skeleton {
            background: linear-gradient(90deg, #f1f5f9 25%, #f8fafc 50%, #f1f5f9 75%);
            background-size: 200% 100%;
            animation: skeleton-loading 1.5s infinite;
            border-radius: 4px;
        }

        @keyframes skeleton-loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }
    </style>
</head>

<body class="bg-background-light text-slate-900 antialiased overflow-x-hidden">

    <!-- Top Navbar -->
    <nav class="fixed top-0 w-full z-50 bg-white/70 premium-blur border-b border-white/50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-white border border-slate-100 shadow-sm animate-logo-pulse">
                    <img src="images/logo.svg" alt="Logo" class="h-6 w-6">
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-black text-slate-900 leading-none">Weburea</span>
                    <span class="text-[0.6rem] font-bold tracking-[0.2em] uppercase text-slate-400 mt-0.5">Agency</span>
                </div>
            </div>

            <!-- Simple Login Action -->
            <div class="flex items-center">
                <a href="login.php"
                    class="bg-primary text-white text-[11px] font-black px-6 py-3 rounded-xl shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all active:scale-95 whitespace-nowrap uppercase tracking-widest">
                    Login
                </a>
            </div>
        </div>

    </nav>

    <main>
        <!-- Hero Section -->
        <section
            class="relative min-h-[90vh] flex items-center pt-20 overflow-hidden bg-gradient-to-br from-orange-400 to-orange-600">
            <!-- Animated Moving Grid -->
            <div class="absolute inset-0 z-0 animate-grid-flow"></div>
            <!-- Radial Glow -->
            <div
                class="absolute inset-0 z-0 opacity-40 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-white via-transparent to-transparent">
            </div>

            <div class="max-w-7xl mx-auto px-6 relative z-10 w-full reveal hero-reveal">
                <div class="max-w-3xl lg:text-left text-center">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white text-[0.65rem] font-bold uppercase tracking-widest mb-8 mx-auto lg:mx-0">
                        <span class="material-symbols-outlined text-xs"
                            style="font-variation-settings: 'FILL' 1;">bolt</span>
                        Internal System
                    </div>
                    <h1 class="text-5xl md:text-7xl font-black text-white tracking-tighter mb-8 leading-[1.05]">
                        Moderation,<br /><span class="text-orange-100">Automated.</span>
                    </h1>
                    <p
                        class="text-lg md:text-xl text-white/90 font-medium mb-12 max-w-xl leading-relaxed mx-auto lg:mx-0">
                        The ultimate internal tool for Weburea co-founders to manage weekly meeting rotations with
                        effortless precision and total fairness.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                        <a href="register.php"
                            class="w-full sm:w-auto px-10 py-3.5 bg-white text-primary font-black rounded-xl shadow-2xl hover:bg-slate-50 transition-all active:scale-95 flex items-center justify-center gap-2">
                            Get Started
                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                        <a href="login.php"
                            class="w-full sm:w-auto px-10 py-3.5 bg-transparent border-2 border-white/30 text-white font-black rounded-xl hover:bg-white/10 transition-all active:scale-95 flex items-center justify-center">
                            Log In
                        </a>
                    </div>
                </div>
            </div>

            <!-- Floating Preview (Mockup) -->
            <div class="hidden lg:block absolute right-[-5%] top-[55%] -translate-y-1/2 w-[48%]">
                <div class="p-4 bg-white/10 backdrop-blur-3xl rounded-[3rem] border border-white/20 shadow-2xl">
                    <div
                        class="rounded-[2.5rem] overflow-hidden border border-white/10 shadow-inner aspect-[16/11] bg-white flex min-h-[420px]">
                        <!-- Mini Sidebar -->
                        <aside class="w-52 border-r border-slate-100 flex flex-col p-8 bg-white shrink-0">
                            <div class="flex items-center gap-3 mb-12">
                                <img src="images/logo.svg" alt="Weburea Logo" class="h-8 w-auto">
                                <div class="flex flex-col">
                                    <span class="text-sm font-black text-slate-900 leading-none">Weburea</span>
                                    <span
                                        class="text-[0.5rem] font-bold text-slate-400 tracking-widest mt-0.5 uppercase">Agency</span>
                                </div>
                            </div>
                            <nav class="space-y-8">
                                <div class="relative group">
                                    <div
                                        class="cycle-stage-1 flex items-center gap-3 text-primary font-bold transition-all relative z-10">
                                        <span class="material-symbols-outlined text-xl">grid_view</span>
                                        <span class="text-xs">Dashboard</span>
                                    </div>
                                    <div class="cycle-skeleton-1 absolute inset-0 flex items-center gap-3 opacity-30">
                                        <span class="material-symbols-outlined text-xl">grid_view</span>
                                        <div class="skeleton" style="height: 10px; width: 60px;"></div>
                                    </div>
                                </div>
                                <div class="relative group">
                                    <div
                                        class="cycle-stage-2 flex items-center gap-3 text-primary font-bold transition-all relative z-10">
                                        <span class="material-symbols-outlined text-xl">group</span>
                                        <span class="text-xs">Team Members</span>
                                    </div>
                                    <div class="cycle-skeleton-2 absolute inset-0 flex items-center gap-3 opacity-30">
                                        <span class="material-symbols-outlined text-xl">group</span>
                                        <div class="skeleton" style="height: 10px; width: 70px;"></div>
                                    </div>
                                </div>
                                <div class="relative group">
                                    <div
                                        class="cycle-stage-3 flex items-center gap-3 text-primary font-bold transition-all relative z-10">
                                        <span class="material-symbols-outlined text-xl">history</span>
                                        <span class="text-xs">History Logs</span>
                                    </div>
                                    <div class="cycle-skeleton-3 absolute inset-0 flex items-center gap-3 opacity-30">
                                        <span class="material-symbols-outlined text-xl">history</span>
                                        <div class="skeleton" style="height: 10px; width: 65px;"></div>
                                    </div>
                                </div>
                            </nav>
                        </aside>

                        <!-- Mini Main -->
                        <div class="flex-1 bg-slate-50 flex flex-col pt-0 overflow-hidden relative">
                            <!-- Header layers -->
                            <header
                                class="h-16 border-b border-slate-100 bg-white px-8 flex items-center justify-between z-10">
                                <div class="w-48 h-9 bg-slate-100 rounded-xl flex items-center px-4 gap-3">
                                    <span class="material-symbols-outlined text-[16px] text-slate-400">search</span>
                                    <div class="skeleton" style="height: 10px; width: 80px;"></div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="text-right">
                                        <span class="text-[0.65rem] font-black text-slate-900 leading-none block">Admin
                                            User</span>
                                        <span class="text-[0.5rem] text-slate-400 font-bold block mt-1">Lead
                                            Admin</span>
                                    </div>
                                    <div
                                        class="h-10 w-10 rounded-full bg-slate-200 border-2 border-white shadow-sm overflow-hidden">
                                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBkvKTMjYUGGiovMavYCq5FG4lO2e8wKxDPalL2wGiJIOUlilMpx9DMif3_xTNURhhINLsOsfSPoFEoNOduEgn3GuBFxOR26kSrK4g6afiwedc6ZlHjsZo7sFSo7QddrMFzmC9J51uKQh1k2y_O_92EocfIH3ARF1X8pvh_O-p1XKqHO-jJwubIiEgfACc3VwIdKz5oUj7E6knOVndacZhXjJzltMCDcj7D545m7wpnxKVLhHUSVUxMwS58hp12wFdi4OvBjBir-kNT"
                                            alt="Admin" class="w-full h-full object-cover">
                                    </div>
                                </div>
                            </header>

                            <!-- Content Area -->
                            <div class="p-8 space-y-8 relative flex-1">
                                <!-- Stage 1: Active Dashboard Content -->
                                <div class="cycle-stage-1 space-y-6 absolute inset-x-8 top-16 z-20">
                                    <div class="flex justify-between items-center">
                                        <h5 class="text-xl font-black text-slate-900 tracking-tight">Active Rotation
                                        </h5>
                                        <div
                                            class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-[0.5rem] font-bold flex items-center gap-1 stagger-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-ping"></span>
                                            LIVE SYSTEM
                                        </div>
                                    </div>
                                    <div
                                        class="bg-white p-6 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/40 flex items-center justify-between group stagger-1 transition-transform hover:scale-[1.02]">
                                        <div class="space-y-4">
                                            <div class="flex items-center gap-2">
                                                <span class="h-2 w-2 rounded-full bg-primary animate-pulse"></span>
                                                <span
                                                    class="text-[0.6rem] font-bold text-primary uppercase tracking-widest">Active
                                                    Moderator</span>
                                            </div>
                                            <h4 class="text-2xl font-black text-slate-800">Sarah Chen</h4>
                                            <div class="flex gap-4 mt-2 stagger-2">
                                                <div class="flex flex-col">
                                                    <span
                                                        class="text-[0.5rem] font-bold text-slate-400 uppercase tracking-widest">Claims</span>
                                                    <span class="text-sm font-black text-slate-700">142</span>
                                                </div>
                                                <div class="w-px h-6 bg-slate-100"></div>
                                                <div class="flex flex-col">
                                                    <span
                                                        class="text-[0.5rem] font-bold text-slate-400 uppercase tracking-widest">Time</span>
                                                    <span class="text-sm font-black text-slate-700">4h 12m</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="w-20 h-20 rounded-full border-4 border-orange-50 p-1 shadow-inner stagger-1">
                                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBkSFwVpOrjGpVLiC5gQwtEVkUsVjY9_MAxeoJcYIE4iJ0V3vp-ptq0ez0rfmB40WtheCDo9v1XRT_boLKnXuJCfrWOyH9s135cu5VDv6PdtVj-Wi9V-a-tJTCOZd6TnNRR2Qfdx76iPH8YWd2gaXJENpotc0pHo45EnuBS0z4YsY_C_yRmH3By-F6-7NHKNIkmv1V7YAp9KJ6SMJSDJIW1c8QMbwQffA_wFwiamM5IZJvERnK3M-F6ly0i2UIKpE6oVd-ZWFEJv302"
                                                alt="Sarah" class="w-full h-full object-cover rounded-full">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 stagger-3">
                                        <div
                                            class="bg-white p-4 rounded-2xl border border-slate-50 shadow-sm space-y-2">
                                            <span
                                                class="text-[0.5rem] font-bold text-slate-400 uppercase tracking-widest">Avg
                                                Response</span>
                                            <div class="flex items-center gap-2">
                                                <span class="text-lg font-black text-slate-800">1.8m</span>
                                                <span class="text-[0.5rem] text-green-500 font-bold">↓ 12%</span>
                                            </div>
                                        </div>
                                        <div
                                            class="bg-white p-4 rounded-2xl border border-slate-50 shadow-sm space-y-2">
                                            <span
                                                class="text-[0.5rem] font-bold text-slate-400 uppercase tracking-widest">Active
                                                Tickets</span>
                                            <div class="flex items-center gap-2">
                                                <span class="text-lg font-black text-slate-800">28</span>
                                                <span class="text-[0.5rem] text-orange-500 font-bold">↑ 4</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Stage 2: Active Team Content -->
                                <div class="cycle-stage-2 space-y-6 absolute inset-x-8 top-16 z-20">
                                    <h5 class="text-xl font-black text-slate-900 tracking-tight">Team Roster</h5>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div
                                            class="p-5 bg-white rounded-3xl border border-primary/20 shadow-xl shadow-primary/5 text-center transition-all stagger-1 hover:scale-105">
                                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAykHcND44bhp44WFDbPcwPMoXJmOKXv9dW4mcuK7GLbpxpef8yAD1nPc_48qiEllzaONHn10QETUD03si1dsDVcMNeZh0laQgYBBEES1zaITHP7JPDsL0EYrGq-2bwv4r3x-hztAWhaG_cjlfF38tSd9BYCXhgkXyVnFUGl86Iiusz83AU52MYh9pBiksQlgKij6TK1CsbYi2KBfjerTNrPvKvjcLtj8mJ6vuWpdo8cftuKctQ7tHo_wz7Ac0FlarRL3oev5UE00HE"
                                                alt="Alex"
                                                class="w-14 h-14 rounded-2xl mx-auto mb-4 object-cover shadow-md">
                                            <span class="text-xs font-black text-slate-900 block">Alex Rivera</span>
                                            <span
                                                class="text-[0.5rem] text-slate-400 font-bold uppercase tracking-widest mt-1 block">Design
                                                Team</span>
                                        </div>
                                        <div
                                            class="p-5 bg-white rounded-3xl border border-slate-100 shadow-sm text-center stagger-2">
                                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuASsrf9Va4ufUaJgazOXuPQWl7kIHdVYbWEjV5faIyr4YyffsjETrNiu8eUbkz2FQkqjbTH3tp1bI2gfWHEFMuuqizRKAfWwpEEnw8J6bgIBYPwP4GTc0xJ2wTykeyMLRu5y1itjLboJVJ3zGYePY0qbcCIkyY_ZX0BL5TcH6Lsj3_upzhOquLaIPylH8GekFWUUlCTKKb6IVEHMc-zj6ljZ8n9-VbRCySlfv0b_9as8V8vOz5bspoPlfb6pVPWD58BLr0YG0g0-JiQ"
                                                alt="Jordan" class="w-14 h-14 rounded-2xl mx-auto mb-4 object-cover">
                                            <span class="text-xs font-black text-slate-900 block">Jordan Lee</span>
                                            <span
                                                class="text-[0.5rem] text-slate-400 font-bold uppercase tracking-widest mt-1 block">Engineering</span>
                                        </div>
                                        <div
                                            class="p-5 bg-white rounded-3xl border border-slate-100 shadow-sm text-center stagger-3 opacity-40">
                                            <div
                                                class="w-14 h-14 bg-slate-100 rounded-2xl mx-auto mb-4 flex items-center justify-center">
                                                <span class="material-symbols-outlined text-slate-300">person</span>
                                            </div>
                                            <div class="skeleton mx-auto mb-1" style="height: 10px; width: 40px;"></div>
                                            <div class="skeleton mx-auto" style="height: 6px; width: 30px;"></div>
                                        </div>
                                        <div
                                            class="p-5 bg-white rounded-3xl border border-slate-100 shadow-sm text-center stagger-4 opacity-40">
                                            <div
                                                class="w-14 h-14 bg-slate-100 rounded-2xl mx-auto mb-4 flex items-center justify-center">
                                                <span class="material-symbols-outlined text-slate-300">person</span>
                                            </div>
                                            <div class="skeleton mx-auto mb-1" style="height: 10px; width: 40px;"></div>
                                            <div class="skeleton mx-auto" style="height: 6px; width: 30px;"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Stage 3: Active History Content -->
                                <div class="cycle-stage-3 space-y-6 absolute inset-x-8 top-16 z-20">
                                    <h5 class="text-xl font-black text-slate-900 tracking-tight">System Logs</h5>
                                    <div class="space-y-4">
                                        <div
                                            class="bg-white p-4 rounded-2xl border border-slate-100 flex items-center gap-4 stagger-1 shadow-sm">
                                            <div
                                                class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center text-primary">
                                                <span class="material-symbols-outlined">history_edu</span>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex justify-between items-center mb-1">
                                                    <span class="text-[0.65rem] font-bold text-slate-800">New
                                                        Selection</span>
                                                    <span class="text-[0.5rem] text-slate-400">2m ago</span>
                                                </div>
                                                <div class="skeleton" style="height: 8px; width: 80%; display: block;">
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="bg-white p-4 rounded-2xl border border-slate-100 flex items-center gap-4 stagger-2 shadow-sm">
                                            <div
                                                class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-500">
                                                <span class="material-symbols-outlined text-xl">verified</span>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex justify-between items-center mb-1">
                                                    <span class="text-[0.65rem] font-bold text-slate-800">Weekly
                                                        Report</span>
                                                    <span class="text-[0.5rem] text-slate-400">1h ago</span>
                                                </div>
                                                <div class="skeleton" style="height: 8px; width: 60%; display: block;">
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="bg-white p-4 rounded-2xl border border-slate-100 flex items-center gap-4 stagger-3 opacity-40">
                                            <div
                                                class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                                                <span class="material-symbols-outlined text-xl">block</span>
                                            </div>
                                            <div class="flex-1">
                                                <div class="skeleton"
                                                    style="height: 10px; width: 40%; display: block; margin-bottom: 4px;">
                                                </div>
                                                <div class="skeleton" style="height: 6px; width: 60%; display: block;">
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="bg-white p-4 rounded-2xl border border-slate-100 flex items-center gap-4 stagger-4 opacity-40">
                                            <div
                                                class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                                                <span class="material-symbols-outlined text-xl">sync</span>
                                            </div>
                                            <div class="flex-1">
                                                <div class="skeleton"
                                                    style="height: 10px; width: 50%; display: block; margin-bottom: 4px;">
                                                </div>
                                                <div class="skeleton" style="height: 6px; width: 30%; display: block;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Permanent Skeleton Background (Layer 0) -->
                                <div class="space-y-8 opacity-[0.03] pointer-events-none mt-8">
                                    <div class="skeleton" style="height: 20px; width: 150px; display: block;"></div>
                                    <div class="skeleton"
                                        style="height: 120px; width: 100%; display: block; border-radius: 2rem;"></div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="skeleton"
                                            style="height: 150px; width: 100%; display: block; border-radius: 2rem;">
                                        </div>
                                        <div class="skeleton"
                                            style="height: 150px; width: 100%; display: block; border-radius: 2rem;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Grid -->
        <section class="py-32 bg-white relative">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-24">
                    <h2 class="text-xs font-black text-primary uppercase tracking-[0.3em] mb-4">Core Ecosystem</h2>
                    <h3 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight">Built for Unmatched
                        Fairness.</h3>
                </div>

                <div class="grid md:grid-cols-3 gap-10">
                    <div
                        class="reveal reveal-up delay-1 group p-10 rounded-[2.5rem] bg-background-light border border-slate-100 hover:border-primary/20 hover:bg-white transition-all duration-500 hover:shadow-2xl hover:shadow-primary/5">
                        <div
                            class="w-14 h-14 rounded-2xl bg-orange-50 flex items-center justify-center text-primary mb-8 group-hover:scale-110 transition-transform">
                            <span
                                class="material-symbols-outlined text-3xl font-variation-settings-'FILL'-1">calendar_today</span>
                        </div>
                        <h4 class="text-2xl font-black text-slate-900 mb-4">Fair Rotation</h4>
                        <p class="text-slate-500 leading-relaxed font-medium">Automated scheduling logic ensures every
                            co-founder gets an equal turn without the manual guesswork.</p>
                    </div>

                    <div
                        class="reveal reveal-up delay-2 group p-10 rounded-[2.5rem] bg-background-light border border-slate-100 hover:border-primary/20 hover:bg-white transition-all duration-500 hover:shadow-2xl hover:shadow-primary/5">
                        <div
                            class="w-14 h-14 rounded-2xl bg-orange-50 flex items-center justify-center text-primary mb-8 group-hover:scale-110 transition-transform">
                            <span
                                class="material-symbols-outlined text-3xl font-variation-settings-'FILL'-1">notifications_active</span>
                        </div>
                        <h4 class="text-2xl font-black text-slate-900 mb-4">Smart Alerts</h4>
                        <p class="text-slate-500 leading-relaxed font-medium">Context-aware notifications for
                            moderators. Know exactly when it's your turn to lead the session.</p>
                    </div>

                    <div
                        class="reveal reveal-up delay-3 group p-10 rounded-[2.5rem] bg-background-light border border-slate-100 hover:border-primary/20 hover:bg-white transition-all duration-500 hover:shadow-2xl hover:shadow-primary/5">
                        <div
                            class="w-14 h-14 rounded-2xl bg-orange-50 flex items-center justify-center text-primary mb-8 group-hover:scale-110 transition-transform">
                            <span
                                class="material-symbols-outlined text-3xl font-variation-settings-'FILL'-1">insights</span>
                        </div>
                        <h4 class="text-2xl font-black text-slate-900 mb-4">Team Analytics</h4>
                        <p class="text-slate-500 leading-relaxed font-medium">Track contributions and history over time.
                            Data-driven clarity on participation and team engagement.</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- The Workflow Section -->
        <section class="py-32 bg-slate-900 relative overflow-hidden">
            <div class="absolute inset-0 z-0 animate-grid-flow opacity-[0.05]"></div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="flex flex-col md:flex-row items-end justify-between mb-24 gap-10">
                    <div class="max-w-2xl">
                        <h2 class="text-xs font-black text-primary uppercase tracking-[0.3em] mb-4">Precision Workflow
                        </h2>
                        <h3 class="text-4xl md:text-5xl font-black text-white tracking-tight leading-tight">Three steps
                            to<br /><span class="text-orange-400">total coordination.</span></h3>
                    </div>
                    <div class="hidden md:block">
                        <span class="text-white/10 material-symbols-outlined text-8xl"
                            style="font-variation-settings: 'wght' 100;">published_with_changes</span>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-0 rounded-[3rem] overflow-hidden border border-white/10 shadow-3xl">
                    <!-- Step 01 -->
                    <div
                        class="reveal reveal-up delay-1 group relative p-12 bg-white/5 backdrop-blur-sm border-r border-white/10 hover:bg-white/[0.08] transition-all duration-500">
                        <div
                            class="text-8xl font-black text-white/5 absolute top-8 right-10 select-none group-hover:text-white/10 transition-colors">
                            01</div>
                        <div class="relative z-10 text-left">
                            <h4 class="text-2xl font-black text-white mb-6">Log in to Portal</h4>
                            <p class="text-slate-400 font-medium mb-12 leading-relaxed">Access your secure co-founder
                                terminal with encrypted credentials.</p>
                            <div
                                class="rounded-2xl bg-white/5 p-4 border border-white/10 group-hover:border-primary/30 transition-colors">
                                <div class="w-full h-32 rounded-xl bg-slate-800 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-slate-600 text-4xl">fingerprint</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Step 02 -->
                    <div
                        class="reveal reveal-up delay-2 group relative p-12 bg-white/5 backdrop-blur-sm border-r border-white/10 hover:bg-white/[0.08] transition-all duration-500">
                        <div
                            class="text-8xl font-black text-white/5 absolute top-8 right-10 select-none group-hover:text-white/10 transition-colors">
                            02</div>
                        <div class="relative z-10 text-left">
                            <h4 class="text-2xl font-black text-white mb-6">Reveal Card</h4>
                            <p class="text-slate-400 font-medium mb-12 leading-relaxed">Interact with the digital
                                rotation cycle to reveal the next moderator.</p>
                            <div
                                class="rounded-2xl bg-primary/20 p-4 border border-primary/30 group-hover:bg-primary/30 transition-all">
                                <div class="w-full h-32 rounded-xl bg-primary/20 flex items-center justify-center">
                                    <div
                                        class="h-16 w-12 rounded-lg border-2 border-white/40 flex items-center justify-center">
                                        <div class="h-2 w-2 rounded-full bg-white animate-ping"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Step 03 -->
                    <div
                        class="reveal reveal-up delay-3 group relative p-12 bg-white/5 backdrop-blur-sm hover:bg-white/[0.08] transition-all duration-500">
                        <div
                            class="text-8xl font-black text-white/5 absolute top-8 right-10 select-none group-hover:text-white/10 transition-colors">
                            03</div>
                        <div class="relative z-10 text-left">
                            <h4 class="text-2xl font-black text-white mb-6">Smart Sync</h4>
                            <p class="text-slate-400 font-medium mb-12 leading-relaxed">System pushes real-time updates
                                to all co-founder channels instantly.</p>
                            <div
                                class="rounded-2xl bg-white/5 p-4 border border-white/10 group-hover:border-primary/30 transition-colors">
                                <div class="w-full h-32 rounded-xl bg-slate-800 flex items-center justify-center">
                                    <span
                                        class="material-symbols-outlined text-slate-600 text-4xl animate-bounce">notifications_active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA Section -->
        <section class="py-32 bg-white flex justify-center reveal">
            <div class="max-w-5xl w-full mx-6">
                <div
                    class="relative rounded-[3rem] bg-gradient-to-br from-slate-900 to-slate-950 p-16 md:p-24 text-center overflow-hidden shadow-3xl">
                    <div class="absolute inset-0 z-0 animate-grid-flow opacity-[0.08]"></div>
                    <div class="relative z-10">
                        <h2 class="text-4xl md:text-6xl font-black text-white tracking-tighter mb-8 leading-tight">Ready
                            to sync<br /><span class="text-primary">your mission?</span></h2>
                        <p class="text-slate-400 text-lg md:text-xl font-medium mb-12 max-w-xl mx-auto">Experience the
                            most sophisticated co-founder rotation system ever built.</p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                            <a href="register.php"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-4 sm:px-10 sm:py-4 bg-primary text-white text-[13px] sm:text-base font-black rounded-xl shadow-2xl shadow-primary/40 hover:bg-primary-dark transition-all active:scale-95 group">
                                <span
                                    class="whitespace-nowrap uppercase tracking-widest sm:normal-case sm:tracking-normal">Join
                                    the Rotation Now</span>
                                <span
                                    class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-50 border-t border-gray-100 py-20 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-10">
            <div class="flex flex-col items-center md:items-start">
                <div class="flex items-center gap-3 mb-4 opacity-40">
                    <img src="images/logo.svg" alt="Weburea" class="h-6 w-6 grayscale">
                    <span class="text-lg font-black text-slate-900 leading-none">Weburea</span>
                </div>
                <p class="text-sm text-slate-400 font-medium">© 2024 Weburea Agency. Internal Use Only.</p>
            </div>

            <div class="flex gap-8">
                <a href="#" class="text-sm text-slate-400 hover:text-primary transition-colors font-bold">Privacy</a>
                <a href="#" class="text-sm text-slate-400 hover:text-primary transition-colors font-bold">Terms</a>
                <a href="#" class="text-sm text-slate-400 hover:text-primary transition-colors font-bold">Support</a>
            </div>
    </footer>
    <script>
        // No additional header scripts needed for simplified navbar
    </script>
</body>

</html>