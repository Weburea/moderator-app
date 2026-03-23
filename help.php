<?php
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$page_title = "Help Center";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    $page_title_seo = "Help Guide";
    $page_desc_seo = "Learn how the Weburea Agency moderator selection system works.";
    include 'includes/seo.php';
    ?>
    <style>
        .help-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .help-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        .step-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-text-stroke: 1px rgba(249, 115, 22, 0.3);
            color: transparent;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased">

    <div class="flex min-h-screen">
        <?php
        $current_page = 'help';
        include 'includes/sidebar.php';
        ?>

        <div class="flex-1 lg:ml-72 flex flex-col min-h-screen">
            <?php include 'includes/header.php'; ?>

            <main class="p-4 md:p-8 max-w-5xl mx-auto w-full flex-1">
                <!-- Header Section -->
                <header class="mb-16 text-center md:text-left">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary text-[10px] font-black uppercase tracking-[0.3em] mb-4 border border-primary/20">
                        <span class="material-symbols-outlined text-sm">help</span>
                        Support Center
                    </div>
                    <h2
                        class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white tracking-tight leading-none mb-6">
                        How It Works</h2>
                    <p class="text-slate-500 font-medium text-lg md:text-xl max-w-2xl italic leading-relaxed">
                        Our system ensures fair and equitable leadership by using a random, card-based selection method
                        for our weekly sessions.
                    </p>
                </header>

                <!-- Step-by-Step Guide -->
                <section class="mb-20">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Step 1 -->
                        <div
                            class="help-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
                            <div class="flex justify-between items-start mb-6">
                                <div
                                    class="h-14 w-14 rounded-2xl bg-orange-500/10 flex items-center justify-center text-orange-500">
                                    <span class="material-symbols-outlined text-3xl">login</span>
                                </div>
                                <span class="text-5xl font-black step-number">01</span>
                            </div>
                            <h4 class="text-xl font-black mb-3">Login</h4>
                            <p class="text-slate-500 text-sm font-medium leading-relaxed">Users register and log in to
                                access the selection portal.</p>
                        </div>

                        <!-- Step 2 -->
                        <div
                            class="help-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
                            <div class="flex justify-between items-start mb-6">
                                <div
                                    class="h-14 w-14 rounded-2xl bg-orange-500/10 flex items-center justify-center text-orange-500">
                                    <span class="material-symbols-outlined text-3xl">update</span>
                                </div>
                                <span class="text-5xl font-black step-number">02</span>
                            </div>
                            <h4 class="text-xl font-black mb-3">Weekly Game</h4>
                            <p class="text-slate-500 text-sm font-medium leading-relaxed">A new game is created every 7
                                days with a fresh winning number.</p>
                        </div>

                        <!-- Step 3 -->
                        <div
                            class="help-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
                            <div class="flex justify-between items-start mb-6">
                                <div
                                    class="h-14 w-14 rounded-2xl bg-orange-500/10 flex items-center justify-center text-orange-500">
                                    <span class="material-symbols-outlined text-3xl">style</span>
                                </div>
                                <span class="text-5xl font-black step-number">03</span>
                            </div>
                            <h4 class="text-xl font-black mb-3">Card Pick</h4>
                            <p class="text-slate-500 text-sm font-medium leading-relaxed">Each user selects exactly one
                                card from the grid.</p>
                        </div>

                        <!-- Step 4 -->
                        <div
                            class="help-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
                            <div class="flex justify-between items-start mb-6">
                                <div
                                    class="h-14 w-14 rounded-2xl bg-orange-500/10 flex items-center justify-center text-orange-500">
                                    <span class="material-symbols-outlined text-3xl">visibility_off</span>
                                </div>
                                <span class="text-5xl font-black step-number">04</span>
                            </div>
                            <h4 class="text-xl font-black mb-3">Hidden ID</h4>
                            <p class="text-slate-500 text-sm font-medium leading-relaxed">Each card masks a unique
                                number randomized by the system.</p>
                        </div>

                        <!-- Step 5 -->
                        <div
                            class="help-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
                            <div class="flex justify-between items-start mb-6">
                                <div
                                    class="h-14 w-14 rounded-2xl bg-orange-500/10 flex items-center justify-center text-orange-500">
                                    <span class="material-symbols-outlined text-3xl">verified</span>
                                </div>
                                <span class="text-5xl font-black step-number">05</span>
                            </div>
                            <h4 class="text-xl font-black mb-3">Target Match</h4>
                            <p class="text-slate-500 text-sm font-medium leading-relaxed">If your pick matches the
                                winning ID, you are the moderator.</p>
                        </div>

                        <!-- Step 6 -->
                        <div
                            class="help-card bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
                            <div class="flex justify-between items-start mb-6">
                                <div
                                    class="h-14 w-14 rounded-2xl bg-orange-500/10 flex items-center justify-center text-orange-500">
                                    <span class="material-symbols-outlined text-3xl">group_add</span>
                                </div>
                                <span class="text-5xl font-black step-number">06</span>
                            </div>
                            <h4 class="text-xl font-black mb-3">Final Backstop</h4>
                            <p class="text-slate-500 text-sm font-medium leading-relaxed">If no winner appears, the last
                                remaining user takes the role.</p>
                        </div>
                    </div>
                </section>

                <!-- Rules & Visual Section -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
                    <!-- Rules -->
                    <div
                        class="md:col-span-2 bg-slate-900 rounded-[3rem] p-10 text-white shadow-2xl relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10 pointer-events-none"
                            style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;">
                        </div>

                        <h3 class="text-3xl font-black mb-8 relative z-10 flex items-center gap-4">
                            <span class="material-symbols-outlined text-primary">gavel</span>
                            Selection Rules
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-12 gap-y-6 relative z-10">
                            <div class="flex gap-4">
                                <span class="material-symbols-outlined text-emerald-500">check_circle</span>
                                <div>
                                    <p class="font-black text-sm uppercase tracking-widest text-slate-400 mb-1">Single
                                        Entry</p>
                                    <p class="text-sm font-medium">Each user can only pick one card per week.</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <span class="material-symbols-outlined text-emerald-500">check_circle</span>
                                <div>
                                    <p class="font-black text-sm uppercase tracking-widest text-slate-400 mb-1">Locked
                                        Picks</p>
                                    <p class="text-sm font-medium">Cards cannot be re-picked once claimed.</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <span class="material-symbols-outlined text-emerald-500">check_circle</span>
                                <div>
                                    <p class="font-black text-sm uppercase tracking-widest text-slate-400 mb-1">
                                        Auto-Reset</p>
                                    <p class="text-sm font-medium">The game expires and resets every 7 days.</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <span class="material-symbols-outlined text-emerald-500">check_circle</span>
                                <div>
                                    <p class="font-black text-sm uppercase tracking-widest text-slate-400 mb-1">Admin
                                        Override</p>
                                    <p class="text-sm font-medium">Reset can be triggered manually by admins.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Cards UI -->
                    <div
                        class="bg-white dark:bg-slate-900 rounded-[3rem] p-8 border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col items-center justify-center text-center">
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 mb-6">Card Visuals
                        </p>
                        <div class="relative w-32 h-44 mb-6">
                            <div class="absolute inset-0 bg-primary/20 rounded-2xl rotate-6 blur-md"></div>
                            <div
                                class="relative w-full h-full bg-slate-900 rounded-2xl border-4 border-Weburea-400 flex flex-col items-center justify-center">
                                <span class="text-4xl font-black text-white">07</span>
                                <span
                                    class="text-[8px] font-bold text-slate-500 uppercase tracking-widest mt-2">Locked</span>
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-500 font-bold italic">Standard Selection Card</p>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>

</html>