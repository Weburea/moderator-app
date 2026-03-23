<!-- includes/header.php -->
<header
    class="h-16 border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 md:px-8 flex items-center justify-between sticky top-0 z-40">
    <div class="flex items-center gap-2 md:gap-4 flex-1">
        <!-- Mobile Hamburger Button -->
        <button id="sidebar-toggle"
            class="lg:hidden h-11 w-11 rounded-full orange-yellow-gradient flex items-center justify-center shadow-lg shadow-orange-500/20 active:scale-95 transition-all border border-white/20">
            <span class="material-symbols-outlined text-white text-2xl"
                style="font-variation-settings: 'FILL' 0, 'wght' 600, 'GRAD' 0, 'opsz' 24;">menu</span>
        </button>


        <!-- Search Bar (Desktop Only) -->
        <div class="relative w-96 hidden lg:block">
            <span
                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
            <input
                class="w-full pl-10 pr-4 py-2 bg-slate-100 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-primary transition-all text-sm"
                placeholder="Search team or logs..." type="text" />
        </div>

        <!-- Context Title for Mobile -->
        <h2
            class="text-[10px] md:text-sm font-black truncate block lg:hidden uppercase tracking-[0.2em] text-primary ml-2 font-display">
            <?php echo isset($page_title) ? htmlspecialchars($page_title) : "Weburea Agency"; ?>
        </h2>
    </div>


    <div class="flex items-center gap-2 md:gap-4">
        <div class="relative">
            <button id="notification-btn"
                class="h-10 w-10 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 relative hover:bg-slate-100 transition-colors">
                <span class="material-symbols-outlined"
                    style="font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 20;">notifications</span>
                <?php
                // Check if there's an active game to show the dot
                $stmt = $conn->prepare("SELECT id FROM game WHERE status = ? LIMIT 1");
                $active_status = 'active';
                $stmt->bind_param("s", $active_status);
                $stmt->execute();
                $notif_res = $stmt->get_result();
                if ($notif_res && $notif_res->num_rows > 0):
                    ?>
                    <span
                        class="absolute top-2.5 right-2.5 w-2 h-2 bg-brand-orange rounded-full border-2 border-white dark:border-slate-900"></span>
                <?php endif; ?>
            </button>

            <!-- Notification Dropdown -->
            <div id="notification-dropdown"
                class="absolute right-0 mt-4 w-80 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-2xl hidden z-50 overflow-hidden fade-in">
                <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-400">Moderator Updates</h4>
                    <span
                        class="px-2 py-0.5 rounded-full bg-primary/10 text-primary text-[9px] font-black uppercase">Live</span>
                </div>
                <div class="max-h-96 overflow-y-auto">
                    <?php
                    // Fetch Current Moderator (Latest entry in moderator table)
                    $stmt = $conn->prepare("SELECT u.name FROM moderator m JOIN users u ON m.user_id = u.id ORDER BY m.created_at DESC LIMIT 1");
                    $stmt->execute();
                    $curr_mod_res = $stmt->get_result();
                    $curr_mod = ($curr_mod_res) ? $curr_mod_res->fetch_assoc() : null;

                    if ($curr_mod):
                        ?>
                        <div
                            class="p-5 bg-orange-50/50 dark:bg-orange-500/5 border-b border-slate-100 dark:border-slate-800">
                            <div class="flex items-center gap-4">
                                <div
                                    class="h-10 w-10 rounded-xl bg-primary flex items-center justify-center text-white shadow-lg shadow-orange-500/20">
                                    <span class="material-symbols-outlined text-xl">verified_user</span>
                                </div>
                                <div class="flex-1">
                                    <p
                                        class="text-[10px] font-black text-primary uppercase tracking-widest leading-none mb-1">
                                        Weekly Moderator</p>
                                    <p class="text-sm font-bold text-slate-900 dark:text-white">
                                        <?php echo htmlspecialchars($curr_mod['name']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Recent History -->
                    <div class="p-2">
                        <p class="px-3 py-2 text-[9px] font-black text-slate-400 uppercase tracking-widest">Recent
                            History</p>
                        <?php
                        // Fetch previous 3 moderators (OFFSET 1 to skip the current one already shown)
                        $stmt = $conn->prepare("SELECT u.name, m.created_at FROM moderator m JOIN users u ON m.user_id = u.id ORDER BY m.created_at DESC LIMIT 3 OFFSET 1");
                        $stmt->execute();
                        $hist_res = $stmt->get_result();
                        if ($hist_res && $hist_res->num_rows > 0):
                            while ($h = $hist_res->fetch_assoc()):
                                ?>
                                <div
                                    class="flex items-center gap-3 p-3 rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                    <div
                                        class="h-8 w-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-[10px] font-black text-slate-500">
                                        <?php echo substr($h['name'], 0, 1); ?>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-bold text-slate-700 dark:text-slate-300">
                                            <?php echo htmlspecialchars($h['name']); ?>
                                        </p>
                                        <p class="text-[9px] text-slate-400 font-medium">
                                            <?php echo date('M d, Y', strtotime($h['created_at'])); ?>
                                        </p>
                                    </div>
                                </div>
                                <?php
                            endwhile;
                        else:
                            echo '<p class="px-3 py-4 text-[10px] font-bold text-slate-400 text-center italic">No previous history found</p>';
                        endif;
                        ?>
                    </div>
                </div>
                <a href="history.php"
                    class="block p-4 bg-slate-50 dark:bg-slate-800/50 text-center text-[10px] font-black text-primary uppercase tracking-widest hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors border-t border-slate-100 dark:border-slate-800">
                    View All Archives
                </a>
            </div>
        </div>

        <div class="h-8 w-px bg-slate-200 dark:bg-slate-800 mx-1 hidden md:block"></div>

        <a href="profile.php" class="flex items-center gap-2 md:gap-3 cursor-pointer group">
            <?php
            $display_name = 'User';
            if (isset($_SESSION['user_name'])) {
                $display_name = $_SESSION['user_name'];
            } elseif (isset($_SESSION['user']) && is_array($_SESSION['user']) && isset($_SESSION['user']['name'])) {
                $display_name = $_SESSION['user']['name'];
            } elseif (isset($_SESSION['user']) && is_string($_SESSION['user'])) {
                $display_name = $_SESSION['user'];
            } elseif (isset($user_name)) {
                $display_name = $user_name;
            }
            ?>
            <div class="text-right hidden sm:block">
                <p class="text-[10px] md:text-xs font-bold leading-none group-hover:text-primary transition-colors">
                    <?php echo htmlspecialchars((string) $display_name); ?>
                </p>
                <p class="text-[9px] text-slate-500 font-medium">Moderator Lead</p>
            </div>
            <div
                class="h-9 w-9 rounded-full border-2 border-slate-100 dark:border-slate-800 overflow-hidden ring-2 ring-transparent group-hover:ring-primary transition-all">
                <img alt="User" class="w-full h-full object-cover"
                    src="https://ui-avatars.com/api/?name=<?php echo urlencode($display_name); ?>&background=00235c&color=fff" />
            </div>
        </a>
    </div>

    <script>
        // Notification Dropdown Toggle
        const notifBtn = document.getElementById('notification-btn');
        const notifDropdown = document.getElementById('notification-dropdown');

        if (notifBtn && notifDropdown) {
            notifBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                notifDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!notifDropdown.contains(e.target) && e.target !== notifBtn) {
                    notifDropdown.classList.add('hidden');
                }
            });
        }
    </script>
</header>