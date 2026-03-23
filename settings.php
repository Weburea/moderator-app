<?php
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$is_admin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;

// Analytics Queries
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
$stmt->execute();
$total_users_res = $stmt->get_result();
$total_users = ($total_users_res) ? $total_users_res->fetch_assoc()['count'] : 0;

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM game");
$stmt->execute();
$total_games_res = $stmt->get_result();
$total_games = ($total_games_res) ? $total_games_res->fetch_assoc()['count'] : 0;

$stmt = $conn->prepare("SELECT * FROM game WHERE status = ? ORDER BY id DESC LIMIT 1");
$active_status = 'active';
$stmt->bind_param("s", $active_status);
$stmt->execute();
$active_game_res = $stmt->get_result();
$active_game = ($active_game_res) ? $active_game_res->fetch_assoc() : null;

$page_title = "Settings";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    $page_title_seo = "Settings";
    $page_desc_seo = "System settings and administrative controls for Weburea Agency.";
    include 'includes/seo.php';
    ?>
    <style>
        .setting-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .setting-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        .orange-glow {
            box-shadow: 0 0 20px rgba(249, 115, 22, 0.15);
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased">

    <div class="flex min-h-screen">
        <?php
        $current_page = 'settings';
        include 'includes/sidebar.php';
        ?>

        <div class="flex-1 lg:ml-72 flex flex-col min-h-screen">
            <?php include 'includes/header.php'; ?>

            <main class="p-4 md:p-8 max-w-7xl mx-auto w-full flex-1 overflow-hidden">
                <header class="mb-8 md:mb-10">
                    <h2 class="text-3xl md:text-5xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">System
                        Settings</h2>
                    <p class="text-slate-500 font-medium mt-2 italic text-sm md:text-base">Configure and monitor the Weburea Agency moderator
                        tool.</p>
                </header>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Game Settings Section -->
                    <div
                        class="setting-card bg-white dark:bg-slate-900 rounded-[2rem] p-8 border border-slate-100 dark:border-slate-800 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-bl-[100px] -mr-10 -mt-10">
                        </div>

                        <div class="flex items-center gap-4 mb-8">
                            <div
                                class="h-12 w-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-3xl">sports_esports</span>
                            </div>
                            <h3 class="text-2xl font-black text-slate-900 dark:text-white">Weekly Game</h3>
                        </div>

                        <div class="space-y-6 relative z-10">
                            <div
                                class="flex justify-between items-center py-4 border-b border-slate-50 dark:border-slate-800">
                                <span class="text-slate-500 font-bold uppercase tracking-wider text-xs">Status</span>
                                <?php if ($active_game): ?>
                                    <span
                                        class="px-4 py-1.5 rounded-full bg-emerald-500/10 text-emerald-500 text-xs font-black uppercase tracking-widest italic border border-emerald-500/20">Active</span>
                                <?php else: ?>
                                    <span
                                        class="px-4 py-1.5 rounded-full bg-red-500/10 text-red-500 text-xs font-black uppercase tracking-widest italic border border-red-500/20">Inactive</span>
                                <?php endif; ?>
                            </div>

                            <div
                                class="flex justify-between items-center py-4 border-b border-slate-50 dark:border-slate-800">
                                <span
                                    class="text-slate-500 font-bold uppercase tracking-wider text-xs">Expiration</span>
                                <span class="text-sm font-black text-slate-700 dark:text-slate-200">
                                    <?php echo ($active_game) ? date('M j, Y H:i', strtotime($active_game['expires_at'])) : 'N/A'; ?>
                                </span>
                            </div>

                            <div
                                class="flex justify-between items-center py-4 border-b border-slate-50 dark:border-slate-800">
                                <span class="text-slate-500 font-bold uppercase tracking-wider text-xs">Winning
                                    Number</span>
                                <span
                                    class="h-8 w-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center font-black text-primary">
                                    <?php echo ($is_admin && $active_game) ? $active_game['winning_number'] : '??'; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Admin Controls Section -->
                    <div
                        class="setting-card bg-white dark:bg-slate-900 rounded-[2rem] p-8 border border-slate-100 dark:border-slate-800 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-orange-500/5 rounded-bl-[100px] -mr-10 -mt-10">
                        </div>

                        <div class="flex items-center gap-4 mb-8">
                            <div
                                class="h-12 w-12 rounded-2xl bg-orange-500/10 flex items-center justify-center text-orange-500">
                                <span class="material-symbols-outlined text-3xl">admin_panel_settings</span>
                            </div>
                            <h3 class="text-2xl font-black text-slate-900 dark:text-white">Admin Controls</h3>
                        </div>

                        <div class="space-y-8 relative z-10">
                            <p class="text-slate-500 text-sm font-medium leading-relaxed">
                                Perform sensitive system actions. These operations are irreversible and restricted to
                                administrator accounts.
                            </p>

                            <?php if ($is_admin): ?>
                                <button onclick="confirmReset()"
                                    class="w-full py-5 rounded-2xl orange-yellow-gradient text-white font-black uppercase tracking-widest text-sm shadow-xl shadow-orange-500/20 active:scale-[0.98] transition-all flex items-center justify-center gap-3 group">
                                    <span
                                        class="material-symbols-outlined group-hover:rotate-180 transition-transform duration-500">refresh</span>
                                    Reset Weekly Game
                                </button>
                            <?php else: ?>
                                <div
                                    class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-dashed border-slate-200 dark:border-slate-700 text-center">
                                    <span
                                        class="material-symbols-outlined text-slate-300 dark:text-slate-600 text-4xl mb-2">lock</span>
                                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Admin Only
                                        Access</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- System Info (Stats) -->
                    <div
                        class="md:col-span-2 setting-card bg-slate-900 rounded-[2.5rem] p-10 text-white relative overflow-hidden orange-glow">
                        <div class="absolute inset-0 opacity-10 pointer-events-none"
                            style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;">
                        </div>

                        <div class="flex flex-col md:flex-row items-center justify-between gap-8 relative z-10">
                            <div class="text-center md:text-left">
                                <h3 class="text-3xl font-black mb-2">System Analytics</h3>
                                <p class="text-slate-400 font-medium italic">High-level growth metrics for Weburea
                                    Agency.</p>
                            </div>

                            <div class="flex flex-wrap md:flex-nowrap justify-center md:justify-start gap-8 md:gap-12">
                                <div class="text-center">
                                    <p class="text-4xl md:text-5xl font-black text-primary mb-1"><?php echo $total_users; ?></p>
                                    <p class="text-[9px] md:text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Total
                                        Users</p>
                                </div>
                                <div class="h-12 md:h-16 w-px bg-slate-800 self-center hidden sm:block"></div>
                                <div class="text-center">
                                    <p class="text-4xl md:text-5xl font-black text-white mb-1"><?php echo $total_games; ?></p>
                                    <p class="text-[9px] md:text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Games
                                        Played</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Reset Confirmation Modal (Phase 24 Style) -->
    <div id="resetModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-md transition-opacity duration-300"></div>
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] w-full max-w-md p-8 relative z-10 shadow-2xl border border-slate-100 dark:border-slate-800 scale-95 opacity-0 transition-all duration-300 transform"
            id="modalContent">
            <div
                class="h-20 w-20 rounded-3xl bg-orange-500/10 flex items-center justify-center text-orange-500 mx-auto mb-6">
                <span class="material-symbols-outlined text-5xl">warning</span>
            </div>
            <h3 class="text-3xl font-black text-center text-slate-900 dark:text-white mb-4">Reset System?</h3>
            <p class="text-slate-500 text-center font-medium leading-relaxed mb-10 italic">
                This will delete all current picks and start a new 7-day game cycle. This action cannot be undone.
            </p>
            <div class="grid grid-cols-2 gap-4">
                <button onclick="hideModal()"
                    class="py-4 rounded-xl border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-all">Cancel</button>
                <button onclick="executeReset()"
                    class="py-4 rounded-xl bg-orange-600 text-white font-bold shadow-lg shadow-orange-600/20 active:scale-95 transition-all">Yes,
                    Reset</button>
            </div>
        </div>
    </div>

    <script>
        function confirmReset() {
            const modal = document.getElementById('resetModal');
            const content = document.getElementById('modalContent');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function hideModal() {
            const modal = document.getElementById('resetModal');
            const content = document.getElementById('modalContent');
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 300);
        }

        function executeReset() {
            const csrfToken = '<?php echo generateCsrfToken(); ?>';
            fetch('api/reset_game.php?csrf_token=' + csrfToken)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert('Error: ' + data.message);
                        hideModal();
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('System error occurred.');
                    hideModal();
                });
        }
    </script>
    <?php include 'includes/footer.php'; ?>
</body>

</html>