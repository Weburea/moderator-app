<?php
include 'db.php';

// Phase 21: Auto-reset check
checkAndResetGame($conn);

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user']['name'];

// 1. Get current active game
$stmt = $conn->prepare("SELECT id, expires_at FROM game WHERE status = ? ORDER BY id DESC LIMIT 1");
$active_status = 'active';
$stmt->bind_param("s", $active_status);
$stmt->execute();
$game_res = $stmt->get_result();
$active_game = ($game_res && $game_res->num_rows > 0) ? $game_res->fetch_assoc() : null;
$expires_at = $active_game ? $active_game['expires_at'] : null;

// 2. Check if a winner exists for this active session (to decide Current vs Last display)
$stmt = $conn->prepare("SELECT u.name, p.created_at FROM picks p JOIN users u ON p.user_id = u.id WHERE p.is_correct = 1 LIMIT 1");
$stmt->execute();
$winner_res = $stmt->get_result();
$current_winner = ($winner_res && $winner_res->num_rows > 0) ? $winner_res->fetch_assoc() : null;

$email_filter1 = '%weburea%';
$email_filter2 = '%webagency%';

if ($current_winner) {
    // A moderator has been picked for this session
    $current_mod = $current_winner['name'];
    
    // Last week is the next record in history
    $stmt = $conn->prepare("SELECT u.name, m.created_at FROM moderator m JOIN users u ON m.user_id = u.id WHERE (u.email LIKE ? OR u.email LIKE ?) ORDER BY m.id DESC LIMIT 1 OFFSET 1");
    $stmt->bind_param("ss", $email_filter1, $email_filter2);
    $stmt->execute();
    $last_mod_result = $stmt->get_result();
} else {
    // Still waiting for a pick
    $current_mod = "Waiting for reveal...";
    
    // Last week is actually the most recent moderator from history
    $stmt = $conn->prepare("SELECT u.name, m.created_at FROM moderator m JOIN users u ON m.user_id = u.id WHERE (u.email LIKE ? OR u.email LIKE ?) ORDER BY m.id DESC LIMIT 1");
    $stmt->bind_param("ss", $email_filter1, $email_filter2);
    $stmt->execute();
    $last_mod_result = $stmt->get_result();
}

$last_mod_row = ($last_mod_result) ? $last_mod_result->fetch_assoc() : null;
$last_mod = ($last_mod_row) ? $last_mod_row : null;

// 3. Fetch all team members for the list (filtered by official email)
$stmt = $conn->prepare("SELECT name, email FROM users WHERE (email LIKE ? OR email LIKE ?) ORDER BY name ASC");
$stmt->bind_param("ss", $email_filter1, $email_filter2);
$stmt->execute();
$team_result = $stmt->get_result();

// 4. Fetch full moderator history (filtered by official email)
$stmt = $conn->prepare("SELECT u.name, m.created_at FROM moderator m JOIN users u ON m.user_id = u.id WHERE (u.email LIKE ? OR u.email LIKE ?) ORDER BY m.created_at DESC");
$stmt->bind_param("ss", $email_filter1, $email_filter2);
$stmt->execute();
$history_result = $stmt->get_result();

// 5. Stats (filtered by official email)
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE (email LIKE ? OR email LIKE ?)");
$stmt->bind_param("ss", $email_filter1, $email_filter2);
$stmt->execute();
$team_res = $stmt->get_result();
$team_count = $team_res->fetch_assoc()['count'];

// Check if current user has picked this week (if game is active)
// For now, we'll assume a game exists if no moderator for the current date range, 
// but we'll stick to the mockup's simple current/last display.
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    $page_title_seo = "Dashboard";
    $page_desc_seo = "Overview of current moderator, team analytics, and recent history for Weburea Agency.";
    include 'includes/seo.php';
    ?>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased overflow-x-hidden">
    <div class="flex min-h-screen overflow-x-hidden">
        <?php
        $current_page = 'dashboard';
        include 'includes/sidebar.php';
        ?>

        <!-- Main Content Area -->
        <div class="flex-1 lg:ml-72 flex flex-col min-h-screen min-w-0">

            <?php
            $page_title = 'Dashboard';
            include 'includes/header.php';
            ?>


            <!-- Dashboard Content -->
            <div class="p-4 md:p-8 max-w-7xl mx-auto space-y-8 w-full overflow-hidden">
                <!-- Welcome Header -->
                <div class="px-2 md:px-0">
                    <h2
                        class="text-2xl md:text-4xl font-black tracking-tight text-slate-900 dark:text-white leading-tight">
                        Moderator Dashboard</h2>
                    <p class="text-xs md:text-base text-slate-500 mt-1 font-medium italic">Welcome back to Weburea
                        Agency,
                        <?php echo explode(' ', htmlspecialchars($user_name))[0]; ?>.
                    </p>
                </div>

                <!-- Main Section Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 md:gap-6 w-full">
                    <!-- This Week's Moderator (Large Card) -->
                    <div
                        class="lg:col-span-3 bg-white dark:bg-slate-900 rounded-[1.5rem] md:rounded-[2rem] p-6 md:p-10 shadow-2xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 flex flex-col justify-between min-h-[350px] md:min-h-[400px] relative overflow-hidden min-w-0">
                        <!-- Decorative Gradient -->
                        <div class="absolute -top-20 -right-20 w-80 h-80 bg-primary/10 rounded-full blur-[100px]"></div>

                        <div class="relative z-10">
                            <div class="flex items-center gap-3 mb-6">
                                <span
                                    class="h-3 w-3 rounded-full bg-primary animate-pulse shadow-[0_0_15px_rgba(249,115,22,0.5)]"></span>
                                <p class="text-xs font-black text-primary uppercase tracking-[0.3em]">Current Session
                                    Status</p>
                            </div>
                            <h3
                                class="text-2xl md:text-5xl font-black text-slate-900 dark:text-white leading-[1.1] mb-8">
                                This Week’s Moderator</h3>

                            <div
                                class="flex flex-col sm:flex-row items-center gap-4 md:gap-6 bg-slate-50 dark:bg-slate-800/50 p-5 md:p-6 rounded-2xl md:rounded-[2rem] border border-slate-100 dark:border-slate-800 shadow-inner w-full min-w-0">
                                <?php if ($current_mod && $current_mod !== "No moderator selected"): ?>
                                    <div
                                        class="h-16 w-16 md:h-20 md:w-20 shrink-0 rounded-full bg-primary/10 flex items-center justify-center text-primary border border-primary/20 shadow-lg shadow-primary/5">
                                        <span class="material-symbols-outlined text-3xl md:text-5xl font-bold"
                                            style="font-variation-settings: 'FILL' 1;">stars</span>
                                    </div>
                                    <div class="text-center sm:text-left overflow-hidden w-full">
                                        <h3
                                            class="text-xl md:text-3xl font-black text-slate-900 dark:text-white mb-2 md:mb-4 truncate">
                                            <?php echo htmlspecialchars($current_mod); ?>
                                        </h3>
                                        <div
                                            class="flex flex-wrap items-center justify-center sm:justify-start gap-3 md:gap-4 text-slate-500 dark:text-slate-400 font-medium">
                                            <div class="flex items-center gap-1.5 text-[10px] md:text-xs">
                                                <span class="material-symbols-outlined text-sm">calendar_today</span>
                                                <span>Current Week</span>
                                            </div>
                                            <div
                                                class="hidden sm:block h-1 w-1 rounded-full bg-slate-300 dark:bg-slate-700">
                                            </div>
                                            <div class="flex items-center gap-1.5 text-primary text-[10px] md:text-xs">
                                                <span class="material-symbols-outlined text-sm">timer</span>
                                                <span id="countdown"
                                                    data-expires="<?php echo $expires_at; ?>">Calculating...</span>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div
                                        class="h-20 w-20 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 border border-slate-200 dark:border-slate-700">
                                        <span class="material-symbols-outlined text-5xl">event_busy</span>
                                    </div>
                                    <div>
                                        <h3 class="text-3xl md:text-4xl font-black text-slate-400 mb-2">No Selection Yet
                                        </h3>
                                        <p class="text-sm font-medium text-slate-500">The game is currently active and
                                            waiting for a winner.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="relative z-10 mt-12 flex flex-col sm:flex-row items-center gap-6">
                            <a href="pick_moderator.php"
                                class="w-full sm:w-auto px-8 py-4 rounded-xl bg-primary text-white font-black text-lg shadow-2xl shadow-primary/40 hover:shadow-primary/60 hover:-translate-y-1 active:scale-95 transition-all flex items-center justify-center gap-4">
                                <span class="material-symbols-outlined text-2xl font-bold">auto_fix_high</span>
                                Pick Moderator
                            </a>
                        </div>
                    </div>

                    <!-- Last Week's Moderator (Snapshot) -->
                    <div
                        class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-[2rem] p-8 shadow-xl border border-slate-100 dark:border-slate-800 flex flex-col items-center text-center min-w-0">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-10">Last Week’s
                            Moderator</span>

                        <div class="relative mb-6">
                            <div
                                class="w-24 h-24 md:w-32 md:h-32 rounded-full border-4 border-slate-50 dark:border-slate-800 shadow-xl overflow-hidden ring-4 ring-slate-100 dark:ring-slate-800 flex items-center justify-center bg-slate-50 dark:bg-slate-800">
                                <?php if ($last_mod): ?>
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($last_mod['name']); ?>&background=00235c&color=fff&size=200"
                                        class="w-full h-full object-cover">
                                <?php else: ?>
                                    <span
                                        class="material-symbols-outlined text-4xl md:text-5xl text-slate-300">person</span>
                                <?php endif; ?>
                            </div>
                            <div
                                class="absolute -bottom-1 -right-1 h-10 w-10 bg-white dark:bg-slate-800 rounded-full shadow-lg flex items-center justify-center text-slate-400 border border-slate-100 dark:border-slate-700">
                                <span class="material-symbols-outlined text-xl">history</span>
                            </div>
                        </div>

                        <h4 class="text-xl md:text-2xl font-black text-slate-900 dark:text-white mb-1">
                            <?php echo $last_mod ? htmlspecialchars($last_mod['name']) : "N/A"; ?>
                        </h4>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">Senior Moderator</p>

                        <div
                            class="inline-flex items-center gap-2 bg-orange-50 dark:bg-orange-900/20 px-4 py-2 rounded-full border border-orange-100 dark:border-orange-800 mb-8">
                            <span class="material-symbols-outlined text-sm text-brand-orange"
                                style="font-variation-settings: 'FILL' 1;">stars</span>
                            <span class="text-[10px] font-black text-brand-orange uppercase tracking-widest">Last
                                Moderator</span>
                        </div>

                        <a href="history.php"
                            class="w-full mt-auto py-4 rounded-xl border-2 border-slate-100 dark:border-slate-800 text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800 font-black text-[10px] uppercase tracking-[0.2em] transition-all">
                            View Report
                        </a>
                    </div>
                </div>

                <!-- Main Sections -->
                <div class="space-y-16 mt-12">
                    <!-- 1. Eligible Team Members -->
                    <section class="space-y-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl md:text-2xl font-bold tracking-tight">Eligible Team Members</h3>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 md:gap-6">
                            <?php
                            if ($team_result) {
                                $team_result->data_seek(0);
                                while ($member = $team_result->fetch_assoc()):
                                    ?>
                                    <div
                                        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 md:p-6 rounded-3xl text-center group hover:border-primary/50 transition-all shadow-sm hover:shadow-xl hover:-translate-y-1 w-full min-w-0">
                                        <div
                                            class="w-12 h-12 md:w-16 md:h-16 mx-auto mb-4 rounded-2xl overflow-hidden shadow-lg border-2 border-slate-100 dark:border-slate-800">
                                            <img alt="<?php echo htmlspecialchars($member['name']); ?>"
                                                class="w-full h-full object-cover"
                                                src="https://ui-avatars.com/api/?name=<?php echo urlencode($member['name']); ?>&background=random" />
                                        </div>
                                        <h4 class="font-black text-sm text-slate-900 dark:text-white truncate">
                                            <?php echo htmlspecialchars($member['name']); ?>
                                        </h4>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1">Ready</p>
                                    </div>
                                    <?php
                                endwhile;
                            }
                            ?>
                        </div>
                    </section>

                    <!-- 2. Recent Moderator History -->
                    <section class="space-y-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl md:text-2xl font-bold tracking-tight">Recent Moderator History</h3>
                            <a href="history.php"
                                class="text-primary font-black text-[10px] uppercase tracking-widest hover:underline flex items-center gap-2 bg-primary/5 px-4 py-2 rounded-full border border-primary/10">
                                Full Archives
                                <span class="material-symbols-outlined text-sm">arrow_outward</span>
                            </a>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-sm w-full overflow-hidden">
                            <div class="overflow-x-auto w-full">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr
                                            class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                                            <th
                                                class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                                Moderator Name</th>
                                            <th
                                                class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                                Selected Date</th>
                                            <th
                                                class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">
                                                Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($history_result && $history_result->num_rows > 0):
                                            $history_result->data_seek(0);
                                            $count = 0;
                                            while ($row = $history_result->fetch_assoc()):
                                                if ($count >= 5)
                                                    break;
                                                $count++;
                                                ?>
                                                <tr
                                                    class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/20 transition-all">
                                                    <td class="px-8 py-6">
                                                        <div class="flex items-center gap-4">
                                                            <div
                                                                class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center border border-primary/20">
                                                                <span
                                                                    class="text-xs font-black text-primary"><?php echo substr($row['name'], 0, 1); ?></span>
                                                            </div>
                                                            <span
                                                                class="font-bold text-slate-700 dark:text-slate-300"><?php echo htmlspecialchars($row['name']); ?></span>
                                                        </div>
                                                    </td>
                                                    <td class="px-8 py-6 text-sm font-medium text-slate-500">
                                                        <?php echo date('F d, Y', strtotime($row['created_at'])); ?>
                                                    </td>
                                                    <td class="px-8 py-6 text-right">
                                                        <span
                                                            class="px-4 py-1.5 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-[10px] font-black uppercase tracking-widest">Completed</span>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="3" class="px-8 py-24 text-center">
                                                    <div
                                                        class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200">
                                                        <span class="material-symbols-outlined text-4xl">history</span>
                                                    </div>
                                                    <p class="text-slate-400 font-bold italic">No moderator history yet</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Footer Stats -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-12">
                    <div
                        class="p-8 rounded-[1.5rem] bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Total
                            Efficiency</p>
                        <p class="text-4xl font-black text-slate-900 dark:text-white leading-none">98.4%</p>
                    </div>
                    <div
                        class="p-8 rounded-[1.5rem] bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Eligible
                            Members</p>
                        <p class="text-4xl font-black text-slate-900 dark:text-white leading-none">
                            <?php echo $team_count; ?>
                        </p>
                    </div>
                    <div
                        class="p-8 rounded-[1.5rem] bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">System Health
                        </p>
                        <p class="text-4xl font-black text-emerald-500 leading-none">Optimal</p>
                    </div>
                    <div
                        class="p-8 rounded-[1.5rem] bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Server Latency
                        </p>
                        <p class="text-4xl font-black text-slate-900 dark:text-white leading-none">24ms</p>
                    </div>
                </div>
            </div>

            <?php include 'includes/footer.php'; ?>
        </div>
    </div>
    <script>
        function updateCountdown() {
            const countdownEl = document.getElementById('countdown');
            const expires = countdownEl.getAttribute('data-expires');
            if (!expires) return;

            const target = new Date(expires).getTime();
            const now = new Date().getTime();
            const diff = target - now;

            if (diff <= 0) {
                countdownEl.innerText = "Game Resetting...";
                setTimeout(() => location.reload(), 2000);
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            let timeStr = "";
            if (days > 0) timeStr += days + "d ";
            if (hours > 0 || days > 0) timeStr += hours + "h ";
            timeStr += minutes + "m " + seconds + "s";

            countdownEl.innerText = timeStr + " remaining";
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>
</body>

</html>