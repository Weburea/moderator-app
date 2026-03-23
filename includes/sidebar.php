<?php
if (!isset($current_page)) {
    $current_page = '';
}
?>

<!-- Sidebar Overlay (Mobile) -->

<div id="sidebar-overlay"
    class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity duration-300 opacity-0">
</div>

<!-- Sidebar -->
<aside id="main-sidebar"
    class="w-72 border-r border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 flex flex-col fixed h-full z-50 shadow-sm transition-transform duration-300 -translate-x-full lg:translate-x-0">
    <div class="p-6 flex items-center justify-between">
        <a href="dashboard.php" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
            <div
                class="h-10 w-10 overflow-hidden rounded-xl bg-primary/10 flex items-center justify-center border border-primary/20 p-1.5">
                <img src="images/logo.svg" alt="Weburea Agency Logo" class="w-full h-full object-contain">
            </div>
            <div>
                <h1 class="font-black text-sm tracking-tight leading-none text-slate-900 dark:text-white">Weburea Agency
                </h1>
                <p class="text-[9px] text-slate-500 font-bold uppercase tracking-[0.15em] mt-1">Moderator Tool</p>
            </div>
        </a>



        <button id="sidebar-close" class="lg:hidden p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
            <span class="material-symbols-outlined text-slate-400">close</span>
        </button>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3 px-5">Main Menu</p>

        <a href="dashboard.php"
            class="flex items-center gap-3 px-5 py-3.5 rounded-xl transition-all <?php echo $current_page === 'dashboard' ? 'text-white shadow-lg shadow-orange-500/30 orange-yellow-gradient font-bold' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white font-medium'; ?>">
            <span class="material-symbols-outlined text-[22px]">grid_view</span>
            <span>Dashboard</span>
        </a>

        <a href="pick_moderator.php"
            class="flex items-center gap-3 px-5 py-3.5 rounded-xl transition-all <?php echo $current_page === 'select_moderator' ? 'text-white shadow-lg shadow-orange-500/30 orange-yellow-gradient font-bold' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white font-medium'; ?>">
            <span class="material-symbols-outlined text-[22px]">auto_fix_high</span>
            <span>Pick Moderator</span>
        </a>


        <a href="moderators.php"
            class="flex items-center gap-3 px-5 py-3.5 rounded-xl transition-all <?php echo $current_page === 'moderators' ? 'text-white shadow-lg shadow-orange-500/30 orange-yellow-gradient font-bold' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white font-medium'; ?>">
            <span class="material-symbols-outlined text-[22px]">group</span>
            <span>List of Moderators</span>
        </a>

        <a href="history.php"
            class="flex items-center gap-3 px-5 py-3.5 rounded-xl transition-all <?php echo $current_page === 'history' ? 'text-white shadow-lg shadow-orange-500/30 orange-yellow-gradient font-bold' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white font-medium'; ?>">
            <span class="material-symbols-outlined text-[22px]">history</span>
            <span>History</span>
        </a>

        <div class="pt-6">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3 px-5">System</p>
            <a href="settings.php"
                class="flex items-center gap-3 px-5 py-3.5 rounded-xl transition-all <?php echo $current_page === 'settings' ? 'text-white shadow-lg shadow-orange-500/30 orange-yellow-gradient font-bold' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white font-medium'; ?>">
                <span class="material-symbols-outlined text-[22px]">settings</span>
                <span>Settings</span>
            </a>
        </div>
    </nav>

    <div class="p-6 border-t border-slate-100 dark:border-slate-800">
        <div class="space-y-1">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3 px-2">Support</p>
            <a class="text-sm text-slate-600 dark:text-slate-400 flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors"
                href="help.php">
                <span class="material-symbols-outlined text-xl">help</span>
                <span class="font-medium">Help Center</span>
            </a>
            <a class="text-sm text-red-500 flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors"
                href="logout.php">
                <span class="material-symbols-outlined text-xl">logout</span>
                <span class="font-medium">Logout</span>
            </a>
        </div>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('sidebar-toggle');
        const close = document.getElementById('sidebar-close');
        const sidebar = document.getElementById('main-sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            setTimeout(() => {
                overlay.classList.add('opacity-100');
            }, 10);
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.remove('opacity-100');
            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300);
        }

        if (toggle) toggle.addEventListener('click', openSidebar);
        if (close) close.addEventListener('click', closeSidebar);
        if (overlay) overlay.addEventListener('click', closeSidebar);
    });
</script>