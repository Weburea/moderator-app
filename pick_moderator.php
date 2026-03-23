<?php
include 'db.php';

// Phase 21: Auto-reset check
checkAndResetGame($conn);

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$user_name = $_SESSION['user']['name'];
$is_admin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;

// Phase 34: Check if user is on cooldown (was the most recent moderator)
$last_mod_res = $conn->query("SELECT user_id FROM moderator ORDER BY id DESC LIMIT 1");
$last_mod_id = ($last_mod_res && $last_mod_res->num_rows > 0) ? $last_mod_res->fetch_assoc()['user_id'] : null;
$is_on_cooldown = ($user_id == $last_mod_id);

// 1. Get current game
$game_query = "SELECT * FROM game WHERE status = 'active' ORDER BY id DESC LIMIT 1";
$game_result = $conn->query($game_query);
$game = ($game_result) ? $game_result->fetch_assoc() : null;

if (!$game) {
    // Last ditch effort: ensure a game exists
    checkAndResetGame($conn);
    $game_result = $conn->query($game_query);
    $game = ($game_result) ? $game_result->fetch_assoc() : null;
}

// Redirect or show error if still no game
if (!$game) {
    die("Error: No active game could be initialized. Please contact the administrator.");
}

$game_id = $game['id'];
$winning_number = $game['winning_number'] ?? 1;
$expires_at = $game['expires_at'] ?? date('Y-m-d H:i:s', strtotime('+7 days'));

// Fetch total authorized users for card count, EXCLUDING the one on cooldown
$exclude_clause = ($last_mod_id) ? " AND id != $last_mod_id" : "";
$users_query = "SELECT id, name FROM users WHERE (email LIKE '%weburea%' OR email LIKE '%webagency%') $exclude_clause ORDER BY id ASC";
$users_result = $conn->query($users_query);
$all_users = [];
while ($u = $users_result->fetch_assoc()) {
    $all_users[] = $u;
}
$user_count = count($all_users);

// 2. Fetch existing picks for this game (filtered by authorized users)
// IMPORTANT: We join with users to ensure we only show/count picks from official company accounts.
$picks_query = "SELECT p.* FROM picks p JOIN users u ON p.user_id = u.id WHERE (u.email LIKE '%weburea%' OR u.email LIKE '%webagency%')";
$picks_result = $conn->query($picks_query);
$picks = [];
$user_has_picked = false;
$winner_found = false;

while ($p = $picks_result->fetch_assoc()) {
    $picks[$p['picked_number']] = $p;
    if ($p['user_id'] == $user_id)
        $user_has_picked = true;
    if ($p['is_correct'])
        $winner_found = true;
}

$pick_count = count($picks);

// Generate CSRF Token for JS
$csrf_token = generateCsrfToken();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    $page_title_seo = "Pick Moderator";
    $page_desc_seo = "Participate in the weekly moderator selection game for Weburea Agency.";
    include 'includes/seo.php';
    ?>
    <style>
        .mystery-glow {
            box-shadow: 0 0 30px 5px rgba(249, 115, 22, 0.3);
        }

        .grid-pattern {
            background-image: radial-gradient(#cbd5e1 0.8px, transparent 0.8px);
            background-size: 32px 32px;
        }

        .card-inner {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
        }

        .flipped .card-inner {
            transform: rotateY(180deg);
        }

        .card-front,
        .card-back {
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            position: absolute;
            inset: 0;
        }

        .card-back {
            transform: rotateY(180deg);
        }

        .mystery-card-inner {
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
        }

        .flipped-mystery .mystery-card-inner {
            transform: rotateY(180deg);
        }

        .mystery-front,
        .mystery-back {
            backface-visibility: hidden;
            position: absolute;
            inset: 0;
        }

        .mystery-back {
            transform: rotateY(180deg);
            background-image: url('images/target_picked_bg.png');
            background-size: cover;
            background-position: center;
        }

        @keyframes shuffle {
            0% {
                transform: translate(0, 0);
            }

            25% {
                transform: translate(10px, -10px);
            }

            50% {
                transform: translate(-10px, 10px);
            }

            75% {
                transform: translate(10px, 10px);
            }

            100% {
                transform: translate(0, 0);
            }
        }

        .shuffling {
            animation: shuffle 0.4s ease-in-out infinite;
        }
    </style>

</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased overflow-x-hidden">
    <div class="flex min-h-screen overflow-x-hidden">
        <?php
        $current_page = 'select_moderator';
        include 'includes/sidebar.php';
        ?>

        <div class="flex-1 lg:ml-72 flex flex-col min-h-screen min-w-0">
            <?php
            $page_title = 'Pick Moderator';
            include 'includes/header.php';
            ?>

            <main class="flex-1 pt-8 md:pt-12 pb-24 px-4 md:px-6 relative overflow-hidden">
                <!-- Background Grid Decoration -->
                <div class="absolute inset-0 grid-pattern opacity-10 pointer-events-none"></div>

                <div class="max-w-5xl mx-auto relative z-10">
                    <!-- Header Section -->
                    <div class="text-center mb-16 px-4">
                        <span
                            class="inline-block py-1.5 px-4 rounded-full bg-primary/10 text-primary text-[10px] font-black uppercase tracking-[0.3em] mb-6 border border-primary/20 backdrop-blur-md">
                            Team Efficiency Redefined
                        </span>
                        <h2 class="text-3xl md:text-6xl font-black text-slate-900 tracking-tight mb-4 md:mb-6">Pick Your
                            Moderator</h2>
                        <p class="text-on-surface-variant max-w-xl mx-auto text-base md:text-xl font-medium">Select a card
                            to reveal the moderator for this week's sprint session. Good luck!</p>

                        <?php if ($is_on_cooldown): ?>
                            <div
                                class="mt-8 inline-flex items-center gap-4 px-6 py-4 bg-orange-50 border border-orange-100 rounded-2xl shadow-sm animate-fade-in-up">
                                <div
                                    class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined font-black">timer</span>
                                </div>
                                <div class="text-left">
                                    <h4 class="text-sm font-black text-slate-900 uppercase tracking-wider">You're on
                                        Cooldown</h4>
                                    <p class="text-xs text-slate-500 font-medium">You served as moderator last week. Please
                                        wait for the next session!</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Top Section: Mystery Card -->
                    <div class="flex justify-center mb-20">
                        <div id="mystery-card"
                            class="relative group w-48 h-64 md:w-56 md:h-72 perspective-1000 <?php echo $winner_found ? 'flipped-mystery' : ''; ?>">
                            <div
                                class="absolute -inset-2 bg-gradient-to-r from-primary to-inverse-primary rounded-[2rem] blur-2xl opacity-20 group-hover:opacity-40 transition duration-1000">
                            </div>

                            <div class="mystery-card-inner relative w-full h-full shadow-2xl rounded-[2rem]">
                                <!-- Mystery Front -->
                                <div
                                    class="mystery-front bg-white border-2 border-primary/30 mystery-glow rounded-[2rem] flex flex-col items-center justify-center p-6 md:p-8 text-center transform hover:scale-105 transition-all duration-500">
                                    <div
                                        class="w-20 h-20 md:w-24 md:h-24 rounded-full bg-primary/5 flex items-center justify-center mb-4 md:mb-6 border border-primary/10">
                                        <span class="text-5xl md:text-6xl font-black text-primary animate-pulse">?</span>
                                    </div>
                                    <span class="text-xs font-black text-primary uppercase tracking-[0.3em] mb-4">Target
                                        Reveal</span>
                                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="w-2/3 h-full bg-primary animate-timer"></div>
                                    </div>
                                </div>

                                <!-- Mystery Back -->
                                <div
                                    class="mystery-back rounded-[2rem] flex flex-col items-center justify-center p-6 text-center border-4 border-Weburea-400">
                                    <div class="absolute inset-0 bg-black/20 rounded-[2rem]"></div>
                                    <div class="relative z-10">
                                        <div
                                            class="bg-white/20 backdrop-blur-md p-3 rounded-full mb-4 inline-block border border-white/30">
                                            <span
                                                class="material-symbols-outlined text-white text-4xl font-bold">celebration</span>
                                        </div>
                                        <h4 class="text-white font-black text-2xl leading-none mb-1">TARGET</h4>
                                        <h4 class="text-white font-black text-3xl leading-none">PICKED!</h4>
                                        <p
                                            class="text-Weburea-200 text-[10px] font-bold uppercase tracking-widest mt-4">
                                            Session Locked</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Section: Pick Grid -->
                    <div id="card-grid"
                        class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-8 px-2">
                        <?php for ($i = 1; $i <= $user_count; $i++):
                            $is_picked = isset($picks[$i]);
                            $p_user = $is_picked ? $picks[$i] : null;
                            $p_class = $is_picked ? 'flipped' : '';
                            ?>
                            <div class="card-container h-64 md:h-80 perspective-1000 <?php echo $p_class; ?> group"
                                data-number="<?php echo $i; ?>">
                                <div
                                    class="card-inner relative w-full h-full shadow-lg rounded-[2rem] cursor-pointer group-hover:-translate-y-2 transition-transform duration-300">
                                    <!-- Card Front -->
                                    <div
                                        class="card-front bg-white rounded-[2rem] border border-slate-100 flex flex-col items-center justify-center p-8 shadow-sm group-hover:shadow-xl transition-all">
                                        <div
                                            class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-slate-50 flex items-center justify-center mb-4 md:mb-6 border border-slate-100 group-hover:bg-primary/5 group-hover:border-primary/20 transition-all">
                                            <span
                                                class="material-symbols-outlined text-slate-300 group-hover:text-primary transition-colors text-2xl md:text-3xl">style</span>
                                        </div>
                                        <span
                                            class="text-lg md:text-xl font-black text-slate-900 group-hover:text-primary transition-colors">Pick
                                            Card</span>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-2 tracking-[0.2em]">Slot
                                            #<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?></p>
                                    </div>
                                    <!-- Card Back -->
                                    <div
                                        class="card-back bg-slate-950 rounded-[2rem] flex flex-col items-center justify-center p-8 shadow-2xl overflow-hidden">
                                        <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-transparent">
                                        </div>
                                        <span
                                            class="text-5xl md:text-7xl font-black text-white mb-2 relative z-10"><?php echo $i; ?></span>
                                        <span
                                            class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] relative z-10">Assigned
                                            ID</span>

                                        <?php if ($is_picked): ?>
                                            <div
                                                class="absolute inset-0 bg-primary/90 flex flex-col items-center justify-center text-white backdrop-blur-md z-20">
                                                <span
                                                    class="material-symbols-outlined text-6xl mb-4 font-bold">check_circle</span>
                                                <span class="text-xl font-black tracking-widest italic">PICKED</span>
                                                <p class="text-[10px] font-bold mt-2 opacity-80 uppercase tracking-widest">
                                                    Locked</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <!-- Info Footer -->
                    <div
                        class="mt-20 flex flex-col md:flex-row items-center justify-between p-8 bg-white dark:bg-slate-900 shadow-xl rounded-[2.5rem] border border-slate-100 dark:border-slate-800">
                        <div class="flex items-center gap-6 mb-6 md:mb-0">
                            <div class="flex -space-x-4">
                                <div
                                    class="w-12 h-12 rounded-full border-4 border-white dark:border-slate-900 bg-slate-200">
                                </div>
                                <div
                                    class="w-12 h-12 rounded-full border-4 border-white dark:border-slate-900 bg-slate-300">
                                </div>
                                <div
                                    class="w-12 h-12 rounded-full border-4 border-white dark:border-slate-900 bg-slate-400">
                                </div>
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
                                    <?php echo $user_count; ?> Team Members
                                </p>
                                <p class="text-xs text-slate-400 font-bold italic">Waiting for the final reveal...</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 w-full md:w-auto">
                            <button id="shuffle-btn"
                                class="flex-1 md:flex-none px-8 py-4 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-black rounded-2xl hover:bg-slate-100 transition-all text-sm uppercase tracking-widest border border-slate-100 dark:border-slate-700">
                                Reshuffle Deck
                            </button>
                            <?php if ($is_admin): ?>
                                <button onclick="resetGame()"
                                    class="flex-1 md:flex-none px-8 py-4 bg-primary text-white font-black rounded-2xl shadow-xl shadow-primary/20 hover:shadow-primary/40 active:scale-95 transition-all text-sm uppercase tracking-widest">
                                    Reset Game
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Result Modal -->
    <div id="result-modal" class="fixed inset-0 z-[100] hidden">
        <div id="modal-backdrop" class="absolute inset-0 bg-slate-950/80 backdrop-blur-xl cursor-pointer"></div>
        <div class="absolute inset-0 flex items-center justify-center p-6 pointer-events-none">
            <div class="bg-white dark:bg-slate-900 w-full max-w-md rounded-[3rem] p-10 shadow-2xl transform transition-all duration-500 scale-90 opacity-0 relative overflow-hidden text-center pointer-events-auto"
                id="modal-content">

                <!-- Close Button (X) -->
                <button onclick="closeModal()"
                    class="absolute top-6 right-6 p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-400 dark:text-slate-500 transition-all group">
                    <span
                        class="material-symbols-outlined text-2xl group-hover:rotate-90 transition-transform">close</span>
                </button>

                <div
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700 mb-8">
                    <span class="material-symbols-outlined text-sm font-bold">celebration</span>
                    <span class="text-[10px] font-black uppercase tracking-[0.2em]">Moderator Selected</span>
                </div>

                <div class="relative w-40 h-40 mx-auto mb-10">
                    <div id="modal-avatar"
                        class="w-full h-full rounded-full border-8 border-white dark:border-slate-800 shadow-2xl overflow-hidden ring-4 ring-primary/20">
                        <!-- Avatar will be inserted via JS -->
                    </div>
                    <div id="modal-badge"
                        class="absolute bottom-1 right-1 h-12 w-12 bg-white dark:bg-slate-800 rounded-full shadow-xl flex items-center justify-center text-primary border border-slate-100 dark:border-slate-700">
                        <span class="material-symbols-outlined text-2xl font-bold">verified</span>
                    </div>
                </div>

                <h2 id="modal-title"
                    class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white mb-4 leading-tight"></h2>
                <p id="modal-text" class="text-slate-500 dark:text-slate-400 font-medium text-lg mb-10 leading-relaxed">
                </p>

                <div class="space-y-6">
                    <button onclick="closeModal()"
                        class="w-full inline-flex items-center justify-center px-10 py-5 rounded-2xl orange-yellow-gradient text-white font-black text-xl shadow-2xl shadow-primary/30 hover:shadow-primary/50 transition-all active:scale-95">
                        Close
                    </button>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.1em]">A notification has been
                        sent to the team</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Reset Game Modal -->
    <div id="reset-modal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-md" onclick="hideResetModal()"></div>
        <div class="absolute inset-0 flex items-center justify-center p-6 pointer-events-none">
            <div
                class="bg-white dark:bg-slate-900 w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl relative overflow-hidden text-center pointer-events-auto border border-slate-100 dark:border-slate-800">
                <div
                    class="w-20 h-20 bg-orange-100 dark:bg-orange-900/30 rounded-full flex items-center justify-center mx-auto mb-8 border border-orange-200 dark:border-orange-800">
                    <span class="material-symbols-outlined text-4xl text-primary font-bold">restart_alt</span>
                </div>

                <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-4">Reset Weekly Game?</h3>
                <p class="text-slate-500 dark:text-slate-400 font-medium mb-10 leading-relaxed">
                    This will clear all current picks and generate a new winning card. This action cannot be undone.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="hideResetModal()"
                        class="flex-1 px-8 py-4 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-black rounded-2xl hover:bg-slate-200 transition-all text-sm uppercase tracking-widest">
                        Cancel
                    </button>
                    <button id="confirm-reset-btn"
                        class="flex-1 px-8 py-4 bg-primary text-white font-black rounded-2xl shadow-xl shadow-primary/20 hover:shadow-primary/40 active:scale-95 transition-all text-sm uppercase tracking-widest">
                        Confirm Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const cards = document.querySelectorAll('.card-container');
        const shuffleBtn = document.getElementById('shuffle-btn');
        const backdrop = document.getElementById('modal-backdrop');
        const userHasPicked = <?php echo $user_has_picked ? 'true' : 'false'; ?>;
        const winnerFound = <?php echo $winner_found ? 'true' : 'false'; ?>;
        const isOnCooldown = <?php echo $is_on_cooldown ? 'true' : 'false'; ?>;
        const currentUserName = "<?php echo htmlspecialchars($user_name); ?>";
        const csrfToken = "<?php echo $csrf_token; ?>";

        // Backdrop click to close
        backdrop.addEventListener('click', closeModal);

        // 1. Shuffle Logic
        shuffleBtn.addEventListener('click', () => {
            cards.forEach(card => {
                if (!card.classList.contains('flipped')) {
                    card.classList.add('shuffling');
                    setTimeout(() => card.classList.remove('shuffling'), 800);
                }
            });
        });

        // 2. Pick Card Logic
        cards.forEach(card => {
            card.addEventListener('click', async () => {
                if (userHasPicked || winnerFound || isOnCooldown || card.classList.contains('flipped')) return;

                const pickedNumber = card.dataset.number;

                // Flip animation
                card.classList.add('flipped');

                // Send to backend
                try {
                    const response = await fetch('api/handle_pick.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ 
                            pick: pickedNumber,
                            csrf_token: csrfToken
                        })
                    });
                    const result = await response.json();

                    if (result.success) {
                        showResult(result.type, currentUserName);
                    }
                } catch (err) {
                    console.error('Pick failed', err);
                }
            });
        });

        function showResult(type, name) {
            const modal = document.getElementById('result-modal');
            const content = document.getElementById('modal-content');
            const avatar = document.getElementById('modal-avatar');
            const title = document.getElementById('modal-title');
            const text = document.getElementById('modal-text');
            const badge = document.getElementById('modal-badge');
            const mysteryCard = document.getElementById('mystery-card');

            // Set avatar
            avatar.innerHTML = `<img src="https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=f97316&color=fff&size=200" class="w-full h-full object-cover">`;

            if (type === 'winner' || type === 'default') {
                // Flip mystery card
                mysteryCard.classList.add('flipped-mystery');

                setTimeout(() => {
                    modal.classList.remove('hidden');
                    setTimeout(() => {
                        content.classList.remove('scale-90', 'opacity-0');
                    }, 50);

                    badge.className = "absolute bottom-1 right-1 h-12 w-12 bg-white dark:bg-slate-800 rounded-full shadow-xl flex items-center justify-center text-primary border border-slate-100 dark:border-slate-700 animate-bounce";
                    title.innerText = `${name} will moderate this week's meetings`;
                    text.innerHTML = `They will lead both <span class="font-bold text-slate-900 dark:text-white">Sunday</span> and <span class="font-bold text-slate-900 dark:text-white">Wednesday</span> sessions.`;
                }, 800); // Wait for mystery flip
            } else {
                modal.classList.remove('hidden');
                setTimeout(() => {
                    content.classList.remove('scale-90', 'opacity-0');
                }, 50);

                badge.querySelector('span').innerText = "close";
                badge.className = "absolute bottom-1 right-1 h-12 w-12 bg-white dark:bg-slate-800 rounded-full shadow-xl flex items-center justify-center text-slate-400 border border-slate-100 dark:border-slate-700";
                title.innerText = "That wasn't it!";
                text.innerText = "You did not select the correct card this time. Stick around for the reveal!";
            }
        }

        // Reset Modal Logic
        function resetGame() {
            document.getElementById('reset-modal').classList.remove('hidden');
        }

        function hideResetModal() {
            document.getElementById('reset-modal').classList.add('hidden');
        }

        document.getElementById('confirm-reset-btn').addEventListener('click', async () => {
            try {
                const btn = document.getElementById('confirm-reset-btn');
                btn.disabled = true;
                btn.innerText = 'Resetting...';

                const response = await fetch('api/reset_game.php', { 
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `csrf_token=${csrfToken}`
                });
                const result = await response.json();
                if (result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Reset failed');
                    btn.disabled = false;
                    btn.innerText = 'Confirm Reset';
                }
            } catch (err) {
                console.error('Reset failed', err);
                alert('A server error occurred. Please try again.');
            }
        });

        function closeModal() {
            const modal = document.getElementById('result-modal');
            const content = document.getElementById('modal-content');
            content.classList.add('scale-90', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                location.reload();
            }, 500);
        }
    </script>

    <?php include 'includes/footer.php'; ?>
</body>

</html>