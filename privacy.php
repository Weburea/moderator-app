<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
    $page_title_seo = "Privacy Policy";
    $page_desc_seo = "Data protection and privacy guidelines for Weburea Agency.";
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
                <h2 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight mb-4">Privacy Policy</h2>
                <p class="text-slate-500 font-medium italic">Commitment to Data Transparency</p>
            </header>

            <div class="space-y-10 text-slate-600 dark:text-slate-400 leading-relaxed">
                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">1. Introduction</h3>
                    <p>At Weburea Agency, we value your privacy. This policy explains how we collect and protect the minimal data required to run the Moderator Selection System.</p>
                </section>

                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">2. Data We Collect</h3>
                    <p>We only collect data that is essential for authentication and system functionality:</p>
                    <ul class="list-disc pl-5 mt-4 space-y-2">
                        <li>**Name**: Used to identify you in the moderator leaderboard and history.</li>
                        <li>**Email**: Used as your unique identifier for login and account recovery.</li>
                        <li>**Password**: Stored exclusively in a securely encrypted format using modern hashing algorithms.</li>
                    </ul>
                </section>

                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">3. How We Use Data</h3>
                    <p>Your data is used solely for the following purposes:</p>
                    <ul class="list-disc pl-5 mt-4 space-y-2">
                        <li>Authenticating your identity to prevent unauthorized access.</li>
                        <li>Tracking your weekly card picks to ensure fairness.</li>
                        <li>Displaying your name as the selected moderator for recognized sessions.</li>
                    </ul>
                </section>

                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">4. Data Protection</h3>
                    <p>We implement strict security measures to safeguard your information. Your password is never stored in plain text. We do not sell, trade, or share your data with any third-party services or external entities.</p>
                </section>

                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">5. Your Rights</h3>
                    <p>As a user, you have the right to:</p>
                    <ul class="list-disc pl-5 mt-4 space-y-2">
                        <li>Update your profile information at any time.</li>
                        <li>Request the complete deletion of your account and associated data by contacting the administrator.</li>
                    </ul>
                </section>

                <section>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mb-4 uppercase tracking-wider text-sm">6. Contact Support</h3>
                    <p>If you have any questions regarding this policy or your data, please reach out to our team at <span class="text-primary font-bold">webureaagency@gmail.com</span>.</p>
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
