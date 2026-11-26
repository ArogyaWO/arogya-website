<?php
require_once __DIR__ . '/config.php';
$site = load_site_data();
$org = $site['organization'];
$projects = $site['projects'];
$custom_gallery = $site['custom_gallery'] ?? [];
$submissions = is_admin() ? load_submissions() : [];
$volunteers = is_admin() ? load_volunteers() : [];

$total_photos = count($custom_gallery);
foreach ($projects as $p) {
    $total_photos += count($p['images']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin CMS & Media Studio | <?= htmlspecialchars($org['name']) ?></title>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($org['logo']) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased min-h-screen">

<?php if (!is_admin()): ?>
    <!-- ADMIN LOGIN SCREEN -->
    <div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-emerald-950 via-emerald-900 to-slate-950">
        <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl border border-slate-200 p-6 sm:p-10">
            <div class="text-center mb-6">
                <img src="<?= htmlspecialchars($org['logo']) ?>?v=<?= time() ?>" alt="Arogya Logo" class="w-20 h-20 mx-auto rounded-full bg-emerald-50 p-1.5 border border-emerald-200 object-contain mb-4">
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider">Admin CMS Portal</span>
                <h1 class="font-display font-extrabold text-2xl text-slate-900 mt-2"><?= htmlspecialchars($org['name']) ?></h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Sign in to manage website content, photos, and inquiries</p>
            </div>

            <form onsubmit="handleAdminLogin(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Admin Password</label>
                    <input type="password" id="loginPassword" required value="arogya123" placeholder="Enter admin password" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm">
                    <p class="text-[11px] text-slate-400 mt-1.5">Default password: <code class="bg-slate-100 px-1.5 py-0.5 rounded font-bold text-slate-700">arogya123</code></p>
                </div>

                <div id="loginError" class="hidden p-3 rounded-xl bg-rose-100 text-rose-800 text-xs font-semibold"></div>

                <button type="submit" id="loginBtn" class="w-full py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition shadow-lg shadow-emerald-700/20 flex items-center justify-center gap-2">
                    <i data-lucide="lock-open" class="w-4 h-4"></i>
                    <span>Sign In to Admin Dashboard</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <a href="index.php" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-emerald-700">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back to Public Website
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        async function handleAdminLogin(e) {
            e.preventDefault();
            const btn = document.getElementById('loginBtn');
            const err = document.getElementById('loginError');
            btn.disabled = true;
            const fd = new FormData();
            fd.append('action', 'login');
            fd.append('password', document.getElementById('loginPassword').value);
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) {
                window.location.reload();
            } else {
                err.textContent = json.message || 'Login failed';
                err.classList.remove('hidden');
                btn.disabled = false;
            }
        }
    </script>
<?php else: ?>

    <!-- FULL ADMIN DASHBOARD -->
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Top Bar -->
        <div class="lg:hidden bg-emerald-950 text-white px-4 py-3.5 flex items-center justify-between sticky top-0 z-40">
            <div class="flex items-center gap-2.5">
                <img src="<?= htmlspecialchars($org['logo']) ?>?v=<?= time() ?>" class="w-9 h-9 rounded-full bg-white p-0.5 object-contain">
                <div>
                    <div class="font-display font-bold text-sm leading-none">AWO Admin CMS</div>
                    <div class="text-[11px] text-emerald-300">Content & Media Manager</div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="index.php" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-emerald-800 text-xs font-semibold flex items-center gap-1">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i> View Site
                </a>
                <button onclick="document.getElementById('adminSidebar').classList.toggle('hidden')" class="p-2 rounded-lg bg-white/10">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Sidebar Navigation -->
        <aside id="adminSidebar" class="hidden lg:flex flex-col w-full lg:w-72 bg-emerald-950 text-white shrink-0 lg:min-h-screen border-r border-emerald-900">
            <div class="p-6 border-b border-emerald-900 hidden lg:flex items-center gap-3">
                <img src="<?= htmlspecialchars($org['logo']) ?>?v=<?= time() ?>" class="w-12 h-12 rounded-full bg-white p-1 object-contain shrink-0">
                <div>
                    <div class="font-display font-extrabold text-base leading-tight">AWO Admin Studio</div>
                    <span class="inline-flex items-center gap-1 text-[11px] text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Full CMS Control
                    </span>
                </div>
            </div>

            <nav class="p-4 space-y-1.5 flex-1">
                <button onclick="switchTab('tab-media')" id="btn-tab-media" class="admin-nav-btn w-full flex items-center justify-between px-4 py-3 rounded-xl bg-amber-400 text-slate-950 font-bold text-sm transition">
                    <span class="flex items-center gap-3"><i data-lucide="images" class="w-4 h-4"></i> Photos & Media</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-slate-950/15"><?= $total_photos ?></span>
                </button>

                <button onclick="switchTab('tab-org')" id="btn-tab-org" class="admin-nav-btn w-full flex items-center justify-between px-4 py-3 rounded-xl text-emerald-100 hover:bg-emerald-900/70 font-semibold text-sm transition">
                    <span class="flex items-center gap-3"><i data-lucide="building-2" class="w-4 h-4"></i> Organization & Vision</span>
                </button>

                <button onclick="switchTab('tab-projects')" id="btn-tab-projects" class="admin-nav-btn w-full flex items-center justify-between px-4 py-3 rounded-xl text-emerald-100 hover:bg-emerald-900/70 font-semibold text-sm transition">
                    <span class="flex items-center gap-3"><i data-lucide="layers" class="w-4 h-4"></i> 7 Initiatives Content</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-800">7</span>
                </button>

                <button onclick="switchTab('tab-charter')" id="btn-tab-charter" class="admin-nav-btn w-full flex items-center justify-between px-4 py-3 rounded-xl text-emerald-100 hover:bg-emerald-900/70 font-semibold text-sm transition">
                    <span class="flex items-center gap-3"><i data-lucide="shield-check" class="w-4 h-4"></i> Enterprise Charter</span>
                </button>

                <button onclick="switchTab('tab-volunteers')" id="btn-tab-volunteers" class="admin-nav-btn w-full flex items-center justify-between px-4 py-3 rounded-xl text-emerald-100 hover:bg-emerald-900/70 font-semibold text-sm transition">
                    <span class="flex items-center gap-3"><i data-lucide="users" class="w-4 h-4"></i> Registered Volunteers</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-amber-400 text-slate-950 font-bold"><?= count($volunteers) ?></span>
                </button>

                <button onclick="switchTab('tab-inquiries')" id="btn-tab-inquiries" class="admin-nav-btn w-full flex items-center justify-between px-4 py-3 rounded-xl text-emerald-100 hover:bg-emerald-900/70 font-semibold text-sm transition">
                    <span class="flex items-center gap-3"><i data-lucide="inbox" class="w-4 h-4"></i> General Inquiries</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-800 text-emerald-100 font-bold"><?= count($submissions) ?></span>
                </button>

                <button onclick="switchTab('tab-security')" id="btn-tab-security" class="admin-nav-btn w-full flex items-center justify-between px-4 py-3 rounded-xl text-emerald-100 hover:bg-emerald-900/70 font-semibold text-sm transition">
                    <span class="flex items-center gap-3"><i data-lucide="key-round" class="w-4 h-4"></i> Password & Reset</span>
                </button>
            </nav>

            <div class="p-4 border-t border-emerald-900 space-y-2">
                <a href="index.php" target="_blank" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-700 text-white text-xs font-bold transition">
                    <i data-lucide="external-link" class="w-4 h-4"></i> View Live Public Website
                </a>
                <button onclick="logoutAdmin()" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-200 text-xs font-bold transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
                </button>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-4 sm:p-8 lg:p-10 max-w-6xl">
            <!-- Global Toast Notification -->
            <div id="adminToast" class="hidden fixed bottom-5 right-5 z-50 px-5 py-3.5 rounded-2xl bg-emerald-900 text-white text-sm font-bold shadow-2xl border border-emerald-700 flex items-center gap-2.5">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-amber-400"></i>
                <span id="adminToastText">Saved successfully!</span>
            </div>

            <!-- =============================================================== -->
            <!-- TAB 1: PHOTOS & MEDIA MANAGER                                   -->
            <!-- =============================================================== -->
            <div id="tab-media" class="admin-tab space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Visual Asset Management</span>
                        <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900 mt-0.5">Upload & Replace Website Images</h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Replace any existing PDF photo with a higher-quality image, or upload brand new photos to any unit.</p>
                    </div>
                    <button onclick="openAddPhotoModal('prana')" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm shadow transition shrink-0">
                        <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                        <span>+ Upload New Photo</span>
                    </button>
                </div>

                <!-- Brand Logos & Hero Banner Cards -->
                <div class="grid sm:grid-cols-3 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <img src="<?= htmlspecialchars($org['logo']) ?>?v=<?= time() ?>" class="w-16 h-16 rounded-xl object-contain border p-1.5 bg-slate-50 shrink-0">
                            <div>
                                <div class="text-sm font-bold text-slate-900">Main Organization Logo</div>
                                <p class="text-xs text-slate-500">Displayed in navigation bar & footer</p>
                            </div>
                        </div>
                        <button onclick="openBrandModal('logo', 'Main Organization Logo')" class="w-full py-2 rounded-xl bg-slate-100 hover:bg-emerald-700 hover:text-white text-slate-700 text-xs font-bold transition">
                            Replace Logo
                        </button>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <img src="<?= htmlspecialchars($org['watermark_logo']) ?>?v=<?= time() ?>" class="w-16 h-16 rounded-xl object-contain border p-1.5 bg-slate-50 shrink-0">
                            <div>
                                <div class="text-sm font-bold text-slate-900">Emblem / Watermark Logo</div>
                                <p class="text-xs text-slate-500">Used on hero card & watermark</p>
                            </div>
                        </div>
                        <button onclick="openBrandModal('watermark_logo', 'Emblem / Watermark Logo')" class="w-full py-2 rounded-xl bg-slate-100 hover:bg-emerald-700 hover:text-white text-slate-700 text-xs font-bold transition">
                            Replace Emblem
                        </button>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <img src="<?= htmlspecialchars($org['hero_banner']) ?>?v=<?= time() ?>" class="w-16 h-16 rounded-xl object-cover border shrink-0">
                            <div>
                                <div class="text-sm font-bold text-slate-900">Hero Featured Photo</div>
                                <p class="text-xs text-slate-500">Main top banner photo on homepage</p>
                            </div>
                        </div>
                        <button onclick="openBrandModal('hero_banner', 'Hero Featured Banner Photo')" class="w-full py-2 rounded-xl bg-slate-100 hover:bg-emerald-700 hover:text-white text-slate-700 text-xs font-bold transition">
                            Replace Hero Photo
                        </button>
                    </div>
                </div>

                <!-- Photos Grouped by All 7 Initiatives -->
                <div class="space-y-6">
                    <?php foreach ($projects as $proj): ?>
                        <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3 mb-5 pb-4 border-b border-slate-100">
                                <div>
                                    <span class="text-xs font-bold text-emerald-700 uppercase"><?= htmlspecialchars($proj['number']) ?>. <?= htmlspecialchars($proj['category']) ?></span>
                                    <h3 class="font-display font-bold text-lg sm:text-xl text-slate-900">
                                        <?= htmlspecialchars($proj['name_en']) ?> — <span class="text-slate-500 font-normal text-sm">“<?= htmlspecialchars($proj['subtitle_en']) ?>”</span>
                                    </h3>
                                </div>
                                <button onclick="openAddPhotoModal('<?= htmlspecialchars($proj['id']) ?>')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-700 text-emerald-800 hover:text-white text-xs font-bold transition">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add Photo to <?= htmlspecialchars($proj['name_en']) ?>
                                </button>
                            </div>

                            <?php if (empty($proj['images'])): ?>
                                <p class="text-sm text-slate-400 py-4 text-center">No photos in this unit yet.</p>
                            <?php else: ?>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                    <?php foreach ($proj['images'] as $img): ?>
                                        <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 flex flex-col justify-between">
                                            <div class="aspect-[4/3] bg-slate-200 relative">
                                                <img src="<?= htmlspecialchars($img['url']) ?>?v=<?= time() ?>" class="w-full h-full object-cover">
                                            </div>
                                            <div class="p-3.5 space-y-3">
                                                <p class="text-xs font-medium text-slate-700 line-clamp-2 min-h-[2rem]">
                                                    <?= htmlspecialchars($img['caption']) ?>
                                                </p>
                                                <div class="flex items-center gap-2">
                                                    <button onclick="openReplaceModal('<?= htmlspecialchars($proj['id']) ?>', '<?= htmlspecialchars($img['id']) ?>', '<?= htmlspecialchars($img['url']) ?>', '<?= htmlspecialchars(addslashes($img['caption'])) ?>', '<?= htmlspecialchars($proj['name_en']) ?>')"
                                                            class="flex-1 py-2 px-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold transition flex items-center justify-center gap-1">
                                                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Replace / Edit
                                                    </button>
                                                    <button onclick="deletePhoto('<?= htmlspecialchars($proj['id']) ?>', '<?= htmlspecialchars($img['id']) ?>')"
                                                            title="Delete Photo"
                                                            class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition">
                                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <!-- General Custom Gallery Photos -->
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
                            <div>
                                <h3 class="font-display font-bold text-lg text-slate-900">General Gallery Highlights</h3>
                                <p class="text-xs text-slate-500">Additional community photos displayed in the main gallery</p>
                            </div>
                            <button onclick="openAddPhotoModal('general')" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-700 text-emerald-800 hover:text-white text-xs font-bold transition">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add General Photo
                            </button>
                        </div>
                        <?php if (empty($custom_gallery)): ?>
                            <p class="text-xs text-slate-400 py-4 text-center">No extra general gallery photos uploaded yet.</p>
                        <?php else: ?>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                                <?php foreach ($custom_gallery as $cg): ?>
                                    <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 flex flex-col justify-between">
                                        <div class="aspect-[4/3] bg-slate-200">
                                            <img src="<?= htmlspecialchars($cg['url']) ?>?v=<?= time() ?>" class="w-full h-full object-cover">
                                        </div>
                                        <div class="p-3 space-y-2">
                                            <p class="text-xs font-medium text-slate-700"><?= htmlspecialchars($cg['caption']) ?></p>
                                            <div class="flex items-center gap-2">
                                                <button onclick="openReplaceModal('general', '<?= htmlspecialchars($cg['id']) ?>', '<?= htmlspecialchars($cg['url']) ?>', '<?= htmlspecialchars(addslashes($cg['caption'])) ?>', 'General Gallery')"
                                                        class="flex-1 py-1.5 rounded-lg bg-amber-400 text-slate-950 text-xs font-bold">Replace</button>
                                                <button onclick="deletePhoto('general', '<?= htmlspecialchars($cg['id']) ?>')" class="p-1.5 rounded-lg bg-rose-50 text-rose-600">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- =============================================================== -->
            <!-- TAB 2: ORGANIZATION, HERO, VISION & MISSION CONTENT             -->
            <!-- =============================================================== -->
            <div id="tab-org" class="admin-tab hidden space-y-6">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">General Website Content</span>
                    <h2 class="font-display font-extrabold text-2xl text-slate-900 mt-0.5 mb-6">Organization Identity, Vision, Mission & Contact Info</h2>

                    <form onsubmit="saveOrganizationContent(event)" class="space-y-5">
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Organization Name</label>
                                <input type="text" name="name" value="<?= htmlspecialchars($org['name']) ?>" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Short Acronym</label>
                                <input type="text" name="short_name" value="<?= htmlspecialchars($org['short_name']) ?>" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Official Tagline</label>
                                <input type="text" name="tagline" value="<?= htmlspecialchars($org['tagline']) ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Organization Motto (English)</label>
                                <input type="text" name="motto_en" value="<?= htmlspecialchars($org['motto_en']) ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Hero Main Headline</label>
                            <input type="text" name="hero_title" value="<?= htmlspecialchars($org['hero_title']) ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">About / Hero Introduction Paragraph</label>
                            <textarea name="about_story" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"><?= htmlspecialchars($org['about_story']) ?></textarea>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-emerald-800 mb-1">02. Our Vision (English)</label>
                                <textarea name="vision_en" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"><?= htmlspecialchars($org['vision_en']) ?></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-amber-800 mb-1">03. Our Mission (English)</label>
                                <textarea name="mission_en" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"><?= htmlspecialchars($org['mission_en']) ?></textarea>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Phone 1</label>
                                <input type="text" name="phone_1" value="<?= htmlspecialchars($org['phone_1']) ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Phone 2</label>
                                <input type="text" name="phone_2" value="<?= htmlspecialchars($org['phone_2']) ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Official Email</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($org['email']) ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Headquarters Address</label>
                            <input type="text" name="address" value="<?= htmlspecialchars($org['address']) ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                        </div>

                        <!-- Impact Stats Editor -->
                        <div class="pt-3 border-t border-slate-100">
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-3">Homepage Impact Counter Stats</label>
                            <div class="grid sm:grid-cols-4 gap-3">
                                <?php foreach ($org['stats'] as $s): ?>
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                        <input type="text" name="stat_value[]" value="<?= htmlspecialchars($s['value']) ?>" placeholder="Value (e.g. 7)" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-sm font-bold">
                                        <input type="text" name="stat_label[]" value="<?= htmlspecialchars($s['label']) ?>" placeholder="Label" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm shadow transition">
                                Save Organization & Vision Content
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- =============================================================== -->
            <!-- TAB 3: 7 CORE INITIATIVES CONTENT EDITOR                        -->
            <!-- =============================================================== -->
            <div id="tab-projects" class="admin-tab hidden space-y-6">
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Section 04 Content Editor</span>
                    <h2 class="font-display font-extrabold text-2xl text-slate-900 mt-0.5">Edit the 7 Core Initiatives & Action Bullet Points</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Customize titles, subtitles, summaries, and bulleted objectives for each of the 7 units.</p>
                </div>

                <?php foreach ($projects as $p): ?>
                    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                        <form onsubmit="saveProjectContent(event)" class="space-y-4">
                            <input type="hidden" name="project_id" value="<?= htmlspecialchars($p['id']) ?>">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-xl bg-emerald-700 text-white font-display font-bold text-sm flex items-center justify-center">
                                        <?= htmlspecialchars($p['number']) ?>
                                    </span>
                                    <h3 class="font-display font-bold text-xl text-slate-900"><?= htmlspecialchars($p['name_en']) ?></h3>
                                </div>
                                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition shadow">
                                    Save <?= htmlspecialchars($p['name_en']) ?> Changes
                                </button>
                            </div>

                            <div class="grid sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Initiative Name</label>
                                    <input type="text" name="name_en" value="<?= htmlspecialchars($p['name_en']) ?>" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm font-semibold">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">English Subtitle / Theme</label>
                                    <input type="text" name="subtitle_en" value="<?= htmlspecialchars($p['subtitle_en']) ?>" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Category Badge</label>
                                    <input type="text" name="category" value="<?= htmlspecialchars($p['category']) ?>" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Unit Overview Summary</label>
                                <textarea name="summary" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"><?= htmlspecialchars($p['summary']) ?></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Action Programs & Objectives (One bullet point per line)</label>
                                <textarea name="objectives_text" rows="6" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono leading-relaxed"><?= htmlspecialchars(implode("\n", $p['objectives'])) ?></textarea>
                            </div>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- =============================================================== -->
            <!-- TAB 4: ENTERPRISE CHARTER EDITOR                                -->
            <!-- =============================================================== -->
            <div id="tab-charter" class="admin-tab hidden space-y-6">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Governance & Livelihoods</span>
                    <h2 class="font-display font-extrabold text-2xl text-slate-900 mt-0.5 mb-6">Edit Enterprise & Membership Charter Principles</h2>

                    <form onsubmit="saveCharterContent(event)" class="space-y-4">
                        <?php foreach ($org['charter_notes'] as $idx => $note): ?>
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                <div class="text-xs font-bold text-emerald-800 uppercase">Principle 0<?= $idx + 1 ?></div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Title</label>
                                    <input type="text" name="note_title[]" value="<?= htmlspecialchars($note['title']) ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm font-semibold bg-white">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Description</label>
                                    <textarea name="note_desc[]" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white"><?= htmlspecialchars($note['description']) ?></textarea>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm shadow transition">
                            Save Enterprise Charter
                        </button>
                    </form>
                </div>
            </div>

            <!-- =============================================================== -->
            <!-- TAB 5: REGISTERED VOLUNTEERS & MEMBERS                          -->
            <!-- =============================================================== -->
            <div id="tab-volunteers" class="admin-tab hidden space-y-6">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Volunteer & Member Directory</span>
                            <h2 class="font-display font-extrabold text-2xl text-slate-900 mt-0.5">Registered Volunteers & Members (<?= count($volunteers) ?>)</h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1">Review, approve, or contact everyone who registered through the Volunteer Registration section.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <input type="text" id="volunteerSearchInput" oninput="filterVolunteers()" placeholder="Search name, city, skill, phone..." class="px-4 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm outline-none focus:border-emerald-600">
                            <select id="volunteerStatusFilter" onchange="filterVolunteers()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm bg-white font-medium">
                                <option value="all">All Statuses</option>
                                <option value="Pending">Pending Review</option>
                                <option value="Approved">Approved / Active</option>
                                <option value="Contacted">Contacted</option>
                            </select>
                            <a href="api.php?action=export_volunteers_csv" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition shadow-sm">
                                <i data-lucide="download" class="w-3.5 h-3.5"></i> Export CSV
                            </a>
                        </div>
                    </div>

                    <?php if (empty($volunteers)): ?>
                        <div class="text-center py-14 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto mb-3">
                                <i data-lucide="user-plus" class="w-6 h-6"></i>
                            </div>
                            <h3 class="font-bold text-slate-800 text-base">No Volunteer Registrations Yet</h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1">When visitors register in the Volunteer section on the website, their full profiles will appear here.</p>
                        </div>
                    <?php else: ?>
                        <div id="volunteersList" class="space-y-4">
                            <?php foreach ($volunteers as $vol):
                                $status = $vol['status'] ?? 'Pending';
                                $badgeClass = $status === 'Approved'
                                    ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                                    : ($status === 'Contacted' ? 'bg-blue-100 text-blue-800 border-blue-200' : 'bg-amber-100 text-amber-900 border-amber-200');
                            ?>
                                <div data-status="<?= htmlspecialchars($status) ?>"
                                     data-search="<?= htmlspecialchars(strtolower(($vol['full_name'] ?? '') . ' ' . ($vol['phone'] ?? '') . ' ' . ($vol['district'] ?? '') . ' ' . ($vol['occupation'] ?? '') . ' ' . ($vol['membership_type'] ?? '') . ' ' . implode(' ', $vol['units'] ?? []))) ?>"
                                     class="volunteer-card p-5 rounded-2xl bg-slate-50 border border-slate-200 hover:border-emerald-300 transition space-y-3">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div class="flex flex-wrap items-center gap-2.5">
                                            <span class="font-display font-bold text-base sm:text-lg text-slate-900"><?= htmlspecialchars($vol['full_name'] ?? '') ?></span>
                                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full border <?= $badgeClass ?>">
                                                <?= htmlspecialchars($status) ?>
                                            </span>
                                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-900 text-amber-300">
                                                <?= htmlspecialchars($vol['membership_type'] ?? 'Volunteer') ?>
                                            </span>
                                            <?php if (!empty($vol['age_group'])): ?>
                                                <span class="text-xs text-slate-500 bg-white px-2.5 py-0.5 rounded-full border border-slate-200">
                                                    <?= htmlspecialchars($vol['age_group']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2">
                                            <select onchange="updateVolunteerStatus('<?= htmlspecialchars($vol['id']) ?>', this.value)" class="px-3 py-1.5 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-700">
                                                <option value="Pending" <?= $status === 'Pending' ? 'selected' : '' ?>>Status: Pending</option>
                                                <option value="Approved" <?= $status === 'Approved' ? 'selected' : '' ?>>Status: Approved</option>
                                                <option value="Contacted" <?= $status === 'Contacted' ? 'selected' : '' ?>>Status: Contacted</option>
                                            </select>
                                            <button onclick="deleteVolunteer('<?= htmlspecialchars($vol['id']) ?>')" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold">
                                                Delete
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Contact & Location Details -->
                                    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-2.5 text-xs bg-white p-3.5 rounded-xl border border-slate-200/80">
                                        <div>
                                            <span class="text-slate-400 font-semibold block uppercase text-[10px]">Phone / WhatsApp</span>
                                            <a href="tel:<?= htmlspecialchars($vol['phone'] ?? '') ?>" class="font-bold text-emerald-700 hover:underline"><?= htmlspecialchars($vol['phone'] ?? '') ?></a>
                                            <?php if (!empty($vol['whatsapp']) && $vol['whatsapp'] !== $vol['phone']): ?>
                                                <span class="text-slate-500"> (WA: <?= htmlspecialchars($vol['whatsapp']) ?>)</span>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <span class="text-slate-400 font-semibold block uppercase text-[10px]">City / District</span>
                                            <span class="font-bold text-slate-800"><?= htmlspecialchars($vol['district'] ?? 'N/A') ?></span>
                                        </div>
                                        <div>
                                            <span class="text-slate-400 font-semibold block uppercase text-[10px]">Profession / Skills</span>
                                            <span class="font-semibold text-slate-700"><?= htmlspecialchars(!empty($vol['occupation']) ? $vol['occupation'] : 'Not specified') ?></span>
                                        </div>
                                        <div>
                                            <span class="text-slate-400 font-semibold block uppercase text-[10px]">Availability & Email</span>
                                            <span class="font-semibold text-slate-700"><?= htmlspecialchars($vol['availability'] ?? 'Flexible') ?></span>
                                            <?php if (!empty($vol['email'])): ?>
                                                <span class="block text-slate-500 truncate"><?= htmlspecialchars($vol['email']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Selected Initiatives -->
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="text-[11px] font-bold uppercase text-slate-400 mr-1">Selected Units:</span>
                                        <?php foreach (($vol['units'] ?? []) as $u): ?>
                                            <span class="px-2.5 py-0.5 rounded-lg bg-emerald-100/80 text-emerald-900 text-xs font-semibold">
                                                <?= htmlspecialchars($u) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>

                                    <?php if (!empty($vol['motivation'])): ?>
                                        <div class="text-xs sm:text-sm text-slate-700 bg-white/70 p-3 rounded-xl border border-slate-200/60">
                                            <span class="font-bold text-slate-500 text-xs uppercase block mb-0.5">Contribution Note:</span>
                                            <?= nl2br(htmlspecialchars($vol['motivation'])) ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="text-[11px] text-slate-400 flex items-center justify-between pt-1">
                                        <span>Registered on: <?= htmlspecialchars($vol['created_at'] ?? '') ?></span>
                                        <span>ID: <?= htmlspecialchars($vol['id'] ?? '') ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- =============================================================== -->
            <!-- TAB 6: GENERAL CONTACT INQUIRIES                                -->
            <!-- =============================================================== -->
            <div id="tab-inquiries" class="admin-tab hidden space-y-6">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Community Submissions</span>
                    <h2 class="font-display font-extrabold text-2xl text-slate-900 mt-0.5 mb-6">Volunteer & Contact Inquiries (<?= count($submissions) ?>)</h2>

                    <?php if (empty($submissions)): ?>
                        <div class="text-center py-12 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                            <p class="text-sm text-slate-500">No inquiries submitted from the website form yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach ($submissions as $sub): ?>
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($sub['name']) ?></span>
                                            <a href="tel:<?= htmlspecialchars($sub['phone']) ?>" class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2.5 py-0.5 rounded-full"><?= htmlspecialchars($sub['phone']) ?></a>
                                            <?php if (!empty($sub['email'])): ?>
                                                <span class="text-xs text-slate-500"><?= htmlspecialchars($sub['email']) ?></span>
                                            <?php endif; ?>
                                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900"><?= htmlspecialchars($sub['interest']) ?></span>
                                        </div>
                                        <p class="text-xs sm:text-sm text-slate-700 mt-1"><?= nl2br(htmlspecialchars($sub['message'])) ?></p>
                                        <div class="text-[11px] text-slate-400"><?= htmlspecialchars($sub['created_at']) ?></div>
                                    </div>
                                    <button onclick="deleteSubmission('<?= htmlspecialchars($sub['id']) ?>')" class="self-start sm:self-center px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold shrink-0">
                                        Delete
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- =============================================================== -->
            <!-- TAB 7: SECURITY, DATABASE & PASSWORD                            -->
            <!-- =============================================================== -->
            <div id="tab-security" class="admin-tab hidden space-y-6">
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Backend & Database Status</span>
                    <h2 class="font-display font-bold text-xl text-slate-900 mt-1 mb-4">Active SQL Database Engine</h2>
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-700 text-white flex items-center justify-center shrink-0">
                                <i data-lucide="database" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="font-bold text-sm text-slate-900"><?= htmlspecialchars(get_db_engine_label()) ?></div>
                                <div class="text-xs text-slate-600">Tables: <code>site_settings</code>, <code>volunteers</code>, <code>inquiries</code> (+ MySQL schema in <code>database.sql</code>)</div>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-200 text-emerald-900 text-xs font-bold">Connected</span>
                    </div>
                </div>

                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm max-w-2xl">
                    <h2 class="font-display font-bold text-xl text-slate-900 mb-4">Change Admin Password</h2>
                    <form onsubmit="changePassword(event)" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">New Admin Password</label>
                            <input type="password" name="new_password" required minlength="5" placeholder="Enter new password" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                        </div>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL: REPLACE EXISTING PHOTO -->
    <div id="replaceModal" class="fixed inset-0 z-50 hidden bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-200 relative">
            <button onclick="document.getElementById('replaceModal').classList.add('hidden')" class="absolute top-5 right-5 p-2 rounded-full text-slate-400 hover:text-slate-700">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <div id="replaceModalBadge" class="text-xs font-bold uppercase text-emerald-700 mb-1">Replace Photo</div>
            <h3 class="font-display font-bold text-xl text-slate-900 mb-4">Upload Replacement Photo or Edit Caption</h3>

            <form id="replaceForm" onsubmit="submitReplace(event)" class="space-y-4">
                <input type="hidden" name="project_id" id="replaceProjectId">
                <input type="hidden" name="image_id" id="replaceImageId">

                <div class="aspect-[16/10] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200">
                    <img id="replacePreview" src="" class="w-full h-full object-cover">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Select New Image File (Optional if only editing caption)</label>
                    <input type="file" name="image" accept="image/*" onchange="previewFile(this, 'replacePreview')" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 border border-slate-200 rounded-xl p-1.5">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Photo Caption (English)</label>
                    <input type="text" name="caption" id="replaceCaption" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('replaceModal').classList.add('hidden')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-xs font-bold">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow">Save & Update Photo</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: ADD NEW PHOTO -->
    <div id="addPhotoModal" class="fixed inset-0 z-50 hidden bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-200 relative">
            <button onclick="document.getElementById('addPhotoModal').classList.add('hidden')" class="absolute top-5 right-5 p-2 rounded-full text-slate-400 hover:text-slate-700">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <div class="text-xs font-bold uppercase text-emerald-700 mb-1">Add New Media</div>
            <h3 class="font-display font-bold text-xl text-slate-900 mb-4">Upload New Photo to Website</h3>

            <form onsubmit="submitAddPhoto(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Target Initiative / Gallery</label>
                    <select name="project_id" id="addPhotoSelect" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white font-semibold">
                        <?php foreach ($projects as $p): ?>
                            <option value="<?= htmlspecialchars($p['id']) ?>"><?= htmlspecialchars($p['number']) ?>. <?= htmlspecialchars($p['name_en']) ?></option>
                        <?php endforeach; ?>
                        <option value="general">★ General Gallery Highlights</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Choose Image File *</label>
                    <input type="file" name="image" required accept="image/*" onchange="previewFile(this, 'addPreview')" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 border border-slate-200 rounded-xl p-1.5">
                </div>

                <div id="addPreviewWrap" class="hidden aspect-[16/10] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200">
                    <img id="addPreview" src="" class="w-full h-full object-cover">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Photo Caption (English) *</label>
                    <input type="text" name="caption" required placeholder="e.g., Community Clean Water Project in Wadakada" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('addPhotoModal').classList.add('hidden')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-xs font-bold">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow">Upload Photo</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: BRAND ASSET UPLOAD -->
    <div id="brandModal" class="fixed inset-0 z-50 hidden bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200 relative">
            <button onclick="document.getElementById('brandModal').classList.add('hidden')" class="absolute top-5 right-5 p-2 rounded-full text-slate-400 hover:text-slate-700">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <h3 id="brandModalTitle" class="font-display font-bold text-xl text-slate-900 mb-4">Replace Brand Image</h3>
            <form onsubmit="submitBrand(event)" class="space-y-4">
                <input type="hidden" name="asset_type" id="brandAssetType">
                <input type="file" name="image" required accept="image/*" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 border border-slate-200 rounded-xl p-1.5">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('brandModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-xs font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-700 text-white text-xs font-bold">Upload & Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function showToast(msg) {
            const toast = document.getElementById('adminToast');
            document.getElementById('adminToastText').textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3500);
        }

        function switchTab(tabId) {
            document.querySelectorAll('.admin-tab').forEach(el => el.classList.add('hidden'));
            document.getElementById(tabId).classList.remove('hidden');

            document.querySelectorAll('.admin-nav-btn').forEach(btn => {
                btn.className = 'admin-nav-btn w-full flex items-center justify-between px-4 py-3 rounded-xl text-emerald-100 hover:bg-emerald-900/70 font-semibold text-sm transition';
            });
            const activeBtn = document.getElementById('btn-' + tabId);
            if (activeBtn) {
                activeBtn.className = 'admin-nav-btn w-full flex items-center justify-between px-4 py-3 rounded-xl bg-amber-400 text-slate-950 font-bold text-sm transition';
            }
            if (window.innerWidth < 1024) {
                document.getElementById('adminSidebar').classList.add('hidden');
            }
        }

        function previewFile(input, imgId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById(imgId).src = e.target.result;
                    const wrap = document.getElementById(imgId + 'Wrap');
                    if (wrap) wrap.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openReplaceModal(projectId, imageId, url, caption, projectName) {
            document.getElementById('replaceProjectId').value = projectId;
            document.getElementById('replaceImageId').value = imageId;
            document.getElementById('replacePreview').src = url + '?v=' + Date.now();
            document.getElementById('replaceCaption').value = caption;
            document.getElementById('replaceModalBadge').textContent = projectName + ' • Replace Photo';
            document.getElementById('replaceModal').classList.remove('hidden');
        }

        async function submitReplace(e) {
            e.preventDefault();
            const fd = new FormData(e.target);
            fd.append('action', 'replace_project_image');
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) {
                window.location.reload();
            } else {
                alert(json.message);
            }
        }

        function openAddPhotoModal(projectId) {
            document.getElementById('addPhotoSelect').value = projectId;
            document.getElementById('addPreviewWrap').classList.add('hidden');
            document.getElementById('addPhotoModal').classList.remove('hidden');
        }

        async function submitAddPhoto(e) {
            e.preventDefault();
            const fd = new FormData(e.target);
            fd.append('action', 'add_project_image');
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) {
                window.location.reload();
            } else {
                alert(json.message);
            }
        }

        async function deletePhoto(projectId, imageId) {
            if (!confirm('Delete this photo from the website?')) return;
            const fd = new FormData();
            fd.append('action', 'delete_project_image');
            fd.append('project_id', projectId);
            fd.append('image_id', imageId);
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) window.location.reload();
            else alert(json.message);
        }

        function openBrandModal(type, title) {
            document.getElementById('brandAssetType').value = type;
            document.getElementById('brandModalTitle').textContent = 'Replace ' + title;
            document.getElementById('brandModal').classList.remove('hidden');
        }

        async function submitBrand(e) {
            e.preventDefault();
            const fd = new FormData(e.target);
            fd.append('action', 'update_brand_asset');
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) window.location.reload();
            else alert(json.message);
        }

        async function saveOrganizationContent(e) {
            e.preventDefault();
            const fd = new FormData(e.target);
            fd.append('action', 'update_organization');
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) showToast(json.message);
            else alert(json.message);
        }

        async function saveProjectContent(e) {
            e.preventDefault();
            const fd = new FormData(e.target);
            fd.append('action', 'update_project_details');
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) showToast(json.message);
            else alert(json.message);
        }

        async function saveCharterContent(e) {
            e.preventDefault();
            const fd = new FormData(e.target);
            fd.append('action', 'update_charter_notes');
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) showToast(json.message);
            else alert(json.message);
        }

        async function deleteSubmission(id) {
            if (!confirm('Delete this inquiry?')) return;
            const fd = new FormData();
            fd.append('action', 'delete_submission');
            fd.append('id', id);
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) window.location.reload();
        }

        async function updateVolunteerStatus(id, status) {
            const fd = new FormData();
            fd.append('action', 'update_volunteer_status');
            fd.append('id', id);
            fd.append('status', status);
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) {
                showToast(json.message);
                setTimeout(() => window.location.reload(), 600);
            } else {
                alert(json.message);
            }
        }

        async function deleteVolunteer(id) {
            if (!confirm('Are you sure you want to delete this volunteer registration?')) return;
            const fd = new FormData();
            fd.append('action', 'delete_volunteer');
            fd.append('id', id);
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) window.location.reload();
            else alert(json.message);
        }

        function filterVolunteers() {
            const query = (document.getElementById('volunteerSearchInput')?.value || '').toLowerCase().trim();
            const status = document.getElementById('volunteerStatusFilter')?.value || 'all';

            document.querySelectorAll('.volunteer-card').forEach(card => {
                const matchStatus = status === 'all' || card.dataset.status === status;
                const matchSearch = query === '' || (card.dataset.search || '').includes(query);
                if (matchStatus && matchSearch) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        async function changePassword(e) {
            e.preventDefault();
            const fd = new FormData(e.target);
            fd.append('action', 'change_password');
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) {
                showToast(json.message);
                e.target.reset();
            } else {
                alert(json.message);
            }
        }

        async function logoutAdmin() {
            const fd = new FormData();
            fd.append('action', 'logout');
            await fetch('api.php', { method: 'POST', body: fd });
            window.location.reload();
        }
    </script>
<?php endif; ?>
</body>
</html>

