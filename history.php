<?php
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Pagination Logic
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total count for pagination (filtered by authorized users)
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM moderator m JOIN users u ON m.user_id = u.id WHERE (u.email LIKE ? OR u.email LIKE ?)");
$email_filter1 = '%weburea%';
$email_filter2 = '%webagency%';
$stmt->bind_param("ss", $email_filter1, $email_filter2);
$stmt->execute();
$count_res = $stmt->get_result();
$total_rows = $count_res->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

$stmt = $conn->prepare("SELECT u.name, m.created_at FROM moderator m JOIN users u ON m.user_id = u.id WHERE (u.email LIKE ? OR u.email LIKE ?) ORDER BY m.created_at DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ssii", $email_filter1, $email_filter2, $limit, $offset);
$stmt->execute();
$history_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    $page_title_seo = "Moderator History";
    $page_desc_seo = "View the selection leaderboard and leadership history of Weburea Agency.";
    include 'includes/seo.php';
    ?>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased overflow-x-hidden">
    <div class="flex min-h-screen overflow-x-hidden">
        <?php
        $current_page = 'history';
        include 'includes/sidebar.php';
        ?>

        <div class="flex-1 lg:ml-72 flex flex-col min-h-screen min-w-0">
            <?php
            $page_title = 'Moderator History';
            include 'includes/header.php';
            ?>

            <main class="flex-1 pt-12 pb-24 px-4 md:px-8 relative overflow-hidden w-full">
                <div class="max-w-5xl mx-auto relative z-10">
                    <header class="mb-12">
                        <h2 class="text-3xl font-black text-slate-900 tracking-tight mb-2">Full Moderator History</h2>
                        <p class="text-slate-500 font-medium tracking-tight">Chronological record of all team members
                            who served as moderators.</p>
                    </header>

                    <div
                        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2rem] shadow-sm w-full overflow-hidden">
                        <div class="overflow-x-auto w-full">
                            <table class="w-full text-left border-collapse min-w-[600px]">
                                <thead>
                                    <tr
                                        class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                                        <th
                                            class="px-4 md:px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                            Moderator Name</th>
                                        <th
                                            class="px-4 md:px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                            Selected Date</th>
                                        <th
                                            class="hidden md:table-cell px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                            Tenure Period</th>
                                        <th
                                            class="px-4 md:px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">
                                            Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($history_result && $history_result->num_rows > 0): ?>
                                        <?php while ($row = $history_result->fetch_assoc()): ?>
                                            <tr
                                                class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/20 transition-all">
                                                <td class="px-4 md:px-8 py-6">
                                                    <div class="flex items-center gap-3 md:gap-4">
                                                        <div
                                                            class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-primary/10 flex items-center justify-center border border-primary/20 shrink-0">
                                                            <span
                                                                class="text-[10px] md:text-xs font-black text-primary"><?php echo substr($row['name'], 0, 1); ?></span>
                                                        </div>
                                                        <span
                                                            class="font-bold text-slate-800 dark:text-slate-200 text-sm md:text-base truncate max-w-[100px] md:max-w-none"><?php echo htmlspecialchars($row['name']); ?></span>
                                                    </div>
                                                </td>
                                                <td class="px-4 md:px-8 py-6 text-xs md:text-sm font-medium text-slate-600 dark:text-slate-400">
                                                    <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                                </td>
                                                <td class="hidden md:table-cell px-8 py-6 text-xs text-slate-400 font-bold uppercase tracking-wider">
                                                    <?php echo date('H:i A', strtotime($row['created_at'])); ?>
                                                </td>
                                                <td class="px-4 md:px-8 py-6 text-right">
                                                    <span
                                                        class="px-3 md:px-4 py-1.5 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-[9px] md:text-[10px] font-black uppercase tracking-widest">Done</span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="px-8 py-24 text-center">
                                                <div
                                                    class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-200">
                                                    <span class="material-symbols-outlined text-4xl">history</span>
                                                </div>
                                                <p class="text-slate-400 font-bold italic">No records found in the database
                                                    yet.</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pagination UI -->
                    <?php if ($total_pages > 1): ?>
                        <div class="mt-12 flex items-center justify-center gap-2">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>"
                                    class="h-12 w-12 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-400 hover:text-primary transition-all shadow-sm">
                                    <span class="material-symbols-outlined">chevron_left</span>
                                </a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <a href="?page=<?php echo $i; ?>"
                                    class="h-12 px-5 rounded-2xl flex items-center justify-center text-sm font-black transition-all shadow-sm <?php echo ($i === $page) ? 'orange-yellow-gradient text-white shadow-orange-500/20' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-400 hover:border-primary/50 hover:text-primary'; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?>"
                                    class="h-12 w-12 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-400 hover:text-primary transition-all shadow-sm">
                                    <span class="material-symbols-outlined">chevron_right</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>

</html>