<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    $page_title_seo = "Terms & Conditions";
    $page_desc_seo = "Usage terms and guidelines for the Weburea Agency Moderator System.";
    include 'includes/seo.php';
    ?>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased">

<div class="flex min-h-screen">
    <?php if (isset($_SESSION['user'])): ?>
        <?php include 'includes/sidebar.php'; ?>
    <?php endif; ?>

    <div class="flex-1 <?php echo isset($_SESSION['user']) ? 'lg:ml-72' : ''; ?> flex flex-col min-h-screen">
        <?php if (isset($_SESSION['user'])) include 'includes/header.php'; ?>

        <main class="p-8 max-w-4xl mx-auto w-full flex-1 pt-16">
            <header class="mb-12">
                <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight mb-4">Terms & Conditions</h2>
                <p class="text-slate-500 font-medium italic">Last updated: March 20, 2026</p>
            </header>

            <div class="space-y-10 text-slate-600 dark:text-slate-400 leading-relaxed">
                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">1. System Purpose</h3>
                    <p>The Weburea Agency Moderator System is designed to facilitate fair and random selection of team moderators for weekly sessions. Any misuse of the system to manipulate results is strictly prohibited.</p>
                </section>

                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">2. User Participation</h3>
                    <ul class="list-disc pl-5 space-y-2">
                        <li>Each registered user is permitted only **one pick** per weekly game.</li>
                        <li>Automated scripts or multiple accounts to influence selection are not allowed.</li>
                        <li>Participation is restricted to authorized Weburea Agency team members.</li>
                    </ul>
                </section>

                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">3. Game Mechanics</h3>
                    <p>A new selection game is automatically initialized every 7 days. Once a card is picked, it is locked and cannot be chosen by another user. The system's winning number is generated randomly and is not accessible to non-admin users before reveal.</p>
                </section>

                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">4. Administrative Rights</h3>
                    <p>Administrators reserve the right to reset active games, clear pick history, or remove users who violate these terms. Administrative decisions regarding system resets are final.</p>
                </section>

                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">5. Limitation of Liability</h3>
                    <p>Weburea Agency provides this tool "as is" for internal organizational purposes. We are not liable for any session scheduling conflicts or technical downtime.</p>
                </section>
                
                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">6. Contact Support</h3>
                    <p>If you have any questions regarding these terms, please reach out to our team at <span class="text-primary font-bold">webureaagency@gmail.com</span>.</p>
                </section>

                <?php if (!isset($_SESSION['user'])): ?>
                <div class="pt-12 border-t border-slate-100 dark:border-slate-800">
                    <a href="login.php" class="text-primary font-black uppercase tracking-widest text-xs flex items-center gap-2">
                        <span class="material-symbols-outlined">arrow_back</span>
                        Back to Login
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </main>
        
        <?php include 'includes/footer.php'; ?>
    </div>
</div>

</body>
</html>
