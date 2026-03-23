<?php
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Fetch all users
// Fetch only authorized users (containing 'weburea' or 'webagency')
$users_result = $conn->query("SELECT * FROM users WHERE email LIKE '%weburea%' OR email LIKE '%webagency%' ORDER BY name ASC");

// Handle Moderator Removal (Admin Only)
$admin_email = 'webureaagency@gmail.com';
$current_user_email = $_SESSION['user']['email'] ?? '';
$is_admin = ($current_user_email === $admin_email);

if ($is_admin && isset($_GET['remove_id'])) {
    // CSRF Validation for GET (since it's a link)
    if (!isset($_GET['csrf_token']) || !validateCsrfToken($_GET['csrf_token'])) {
        header("Location: moderators.php?error=csrf");
        exit();
    }

    $remove_id = (int) $_GET['remove_id'];

    // Safety check: Cannot remove yourself
    $stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
    $stmt->bind_param("i", $remove_id);
    $stmt->execute();
    $check_self = $stmt->get_result()->fetch_assoc();

    if ($check_self && $check_self['email'] !== $admin_email) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $remove_id);
        $stmt->execute();

        // Also remove from moderator history to keep data clean
        $stmt = $conn->prepare("DELETE FROM moderator WHERE user_id = ?");
        $stmt->bind_param("i", $remove_id);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM picks WHERE user_id = ?");
        $stmt->bind_param("i", $remove_id);
        $stmt->execute();

        header("Location: moderators.php?removed=success");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Team Members | Weburea Agency</title>
    <?php
    $page_title_seo = "Team Members";
    $page_desc_seo = "Behold the dedicated members of Weburea Agency who lead our sessions.";
    include 'includes/seo.php';
    ?>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased overflow-x-hidden">
    <div class="flex min-h-screen overflow-x-hidden">
        <?php
        $current_page = 'moderators';
        include 'includes/sidebar.php';
        ?>

        <div class="flex-1 lg:ml-72 flex flex-col min-h-screen min-w-0">
            <?php
            $page_title = 'Team Members';
            include 'includes/header.php';
            ?>

            <main class="p-4 md:p-8 max-w-7xl mx-auto w-full overflow-hidden">
                <header class="mb-8 md:mb-12">
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white tracking-tight mb-2">Team Collective
                    </h2>
                    <p class="text-slate-500 font-medium tracking-tight italic text-sm md:text-base">Behold the dedicated members of Weburea
                        Agency who lead our sessions.</p>
                </header>

                <?php if (isset($_GET['error']) && $_GET['error'] === 'csrf'): ?>
                    <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-100 flex items-center gap-3 animate-shake">
                        <span class="material-symbols-outlined text-red-500">error</span>
                        <p class="text-sm font-bold text-red-600">Session expired or invalid request. Please try again.</p>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['removed']) && $_GET['removed'] === 'success'): ?>
                    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center gap-3 animate-fade-in">
                        <span class="material-symbols-outlined text-emerald-500">check_circle</span>
                        <p class="text-sm font-bold text-emerald-700">Team member removed successfully.</p>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 md:gap-8">
                    <?php if ($users_result && $users_result->num_rows > 0): ?>
                        <?php while ($user = $users_result->fetch_assoc()): ?>
                            <div
                                class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-[2.5rem] p-8 flex flex-col items-center text-center group hover:shadow-2xl hover:shadow-primary/5 hover:-translate-y-2 transition-all duration-500">
                                <div class="relative mb-6">
                                    <div
                                        class="w-20 h-20 md:w-24 md:h-24 rounded-full border-4 border-slate-50 dark:border-slate-800 shadow-xl overflow-hidden ring-4 ring-slate-100 dark:ring-slate-800 flex items-center justify-center bg-slate-50 dark:bg-slate-800">
                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=random&size=200"
                                            class="w-full h-full object-cover">
                                    </div>
                                    <div
                                        class="absolute bottom-0 right-0 h-6 w-6 md:h-8 md:w-8 bg-emerald-500 rounded-full border-4 border-white dark:border-slate-900 shadow-lg">
                                    </div>
                                </div>

                                <h3 class="text-xl font-black text-slate-900 dark:text-white mb-1 leading-tight">
                                    <?php echo htmlspecialchars($user['name']); ?>
                                </h3>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-6 italic">Weburea
                                    Team
                                    Member</p>

                                <div
                                    class="flex items-center gap-2 bg-slate-50 dark:bg-slate-800/50 px-3 md:px-4 py-2 rounded-full border border-slate-100 dark:border-slate-800 mb-8 w-full max-w-[200px]">
                                    <span class="material-symbols-outlined text-xs text-slate-400">mail</span>
                                    <span
                                        class="text-[9px] md:text-[10px] font-black text-slate-500 lowercase truncate flex-1 text-left"><?php echo htmlspecialchars($user['email']); ?></span>
                                </div>

                                <div
                                    class="w-full pt-6 border-t border-slate-50 dark:border-slate-800 flex justify-between items-center text-[10px] font-black uppercase tracking-widest text-slate-400">
                                    <span>Status</span>
                                    <span class="text-emerald-500 italic">Active</span>
                                </div>

                                <?php if ($is_admin && $user['email'] !== $admin_email): ?>
                                    <div class="w-full mt-6 pt-6 border-t border-slate-50 dark:border-slate-800">
                                        <a href="moderators.php?remove_id=<?php echo $user['id']; ?>&csrf_token=<?php echo generateCsrfToken(); ?>"
                                            onclick="return confirm('Are you sure you want to remove this team member? This action cannot be undone.')"
                                            class="inline-flex items-center gap-2 text-red-500 hover:text-red-600 transition-colors font-bold uppercase tracking-widest text-[10px]">
                                            <span class="material-symbols-outlined text-[16px]">person_remove</span>
                                            Remove Member
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div
                            class="col-span-full py-32 text-center bg-white dark:bg-slate-900 rounded-[3rem] border-2 border-dashed border-slate-200 dark:border-slate-800">
                            <span class="material-symbols-outlined text-6xl text-slate-200 mb-4">group_off</span>
                            <p class="text-slate-400 font-bold italic">No team members found in the collective.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>

</html>