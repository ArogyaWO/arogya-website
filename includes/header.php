<?php
require_once __DIR__ . '/../config.php';
$site = load_site_data();
$org = $site['organization'];
$projects = $site['projects'];
$custom_gallery = $site['custom_gallery'] ?? [];
$current_page = $current_page ?? 'home';
$page_title = isset($page_title) ? $page_title . ' | ' . $org['name'] : $org['name'] . ' (' . $org['short_name'] . ') | ' . $org['tagline'];

$nav_items = [
    ['id' => 'home',        'label' => 'Home',               'url' => 'index.php',       'icon' => 'home'],
    ['id' => 'about',       'label' => 'Vision & Mission',   'url' => 'about.php',       'icon' => 'compass'],
    ['id' => 'initiatives', 'label' => '7 Initiatives',      'url' => 'initiatives.php', 'icon' => 'layers'],
    ['id' => 'charter',     'label' => 'Enterprise Charter', 'url' => 'charter.php',     'icon' => 'shield-check'],
    ['id' => 'gallery',     'label' => 'Media Gallery',      'url' => 'gallery.php',     'icon' => 'images'],
    ['id' => 'volunteer',   'label' => 'Volunteer',          'url' => 'volunteer.php',   'icon' => 'user-plus'],
    ['id' => 'contact',     'label' => 'Contact',            'url' => 'contact.php',     'icon' => 'phone-call'],
];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($org['vision_en']) ?>">
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($org['logo']) ?>">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        arogya: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(14px);
        }
        .hero-pattern {
            background-color: #022c22;
            background-image: radial-gradient(at 15% 15%, rgba(16, 185, 129, 0.25) 0px, transparent 50%),
                              radial-gradient(at 85% 80%, rgba(245, 158, 11, 0.18) 0px, transparent 50%);
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-emerald-600 selection:text-white overflow-x-hidden flex flex-col min-h-screen">

    <!-- Top Contact & Quick Info Bar -->
    <div class="bg-emerald-950 text-emerald-100 text-xs py-2.5 px-4 border-b border-emerald-800/60">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <div class="flex flex-wrap items-center gap-3 sm:gap-6">
                <span class="flex items-center gap-1.5">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-400 shrink-0"></i>
                    <span class="truncate max-w-[220px] sm:max-w-none"><?= htmlspecialchars($org['address']) ?></span>
                </span>
                <a href="tel:<?= htmlspecialchars(str_replace(' ', '', $org['phone_1'])) ?>" class="flex items-center gap-1.5 hover:text-amber-300 transition">
                    <i data-lucide="phone" class="w-3.5 h-3.5 text-amber-400 shrink-0"></i>
                    <span><?= htmlspecialchars($org['phone_1']) ?> / <?= htmlspecialchars($org['phone_2']) ?></span>
                </a>
                <a href="mailto:<?= htmlspecialchars($org['email']) ?>" class="hidden md:flex items-center gap-1.5 hover:text-amber-300 transition">
                    <i data-lucide="mail" class="w-3.5 h-3.5 text-amber-400 shrink-0"></i>
                    <span><?= htmlspecialchars($org['email']) ?></span>
                </a>
            </div>
            <div class="flex items-center gap-3 ml-auto">
                <a href="admin.php" class="inline-flex items-center gap-1.5 text-emerald-300 hover:text-amber-300 font-medium transition">
                    <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                    <span><?= is_admin() ? 'Admin Dashboard (Active)' : 'Admin Portal' ?></span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Sticky Multi-Page Navigation -->
    <header class="sticky top-0 z-40 glass-nav border-b border-slate-200/80 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-2">
            <!-- Brand Logo -->
            <a href="index.php" class="flex items-center gap-2.5 sm:gap-3.5 group min-w-0">
                <div class="relative w-11 h-11 sm:w-14 sm:h-14 rounded-full bg-white p-1 shadow-md border border-emerald-100 flex items-center justify-center overflow-hidden shrink-0">
                    <img src="<?= htmlspecialchars($org['logo']) ?>?v=<?= time() ?>" alt="Arogya Logo" class="w-full h-full object-contain">
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="font-display font-extrabold text-base sm:text-xl text-emerald-950 tracking-tight truncate">
                            <?= htmlspecialchars($org['name']) ?>
                        </span>
                        <span class="hidden xl:inline-block text-[11px] font-bold px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full shrink-0">
                            <?= htmlspecialchars($org['short_name']) ?>
                        </span>
                    </div>
                    <p class="text-[11px] sm:text-xs text-emerald-700 font-medium truncate">
                        <?= htmlspecialchars($org['tagline']) ?>
                    </p>
                </div>
            </a>

            <!-- Desktop Multi-Page Nav Links -->
            <nav class="hidden lg:flex items-center gap-1.5 xl:gap-2 text-sm font-semibold">
                <?php foreach ($nav_items as $item):
                    $is_active = ($current_page === $item['id']);
                    $link_classes = $is_active
                        ? 'px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-800 font-bold border border-emerald-200/80'
                        : 'px-3 py-2 rounded-xl text-slate-700 hover:text-emerald-700 hover:bg-slate-100/70 transition';
                ?>
                    <a href="<?= htmlspecialchars($item['url']) ?>" class="<?= $link_classes ?>">
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2 shrink-0">
                <a href="volunteer.php" class="inline-flex items-center gap-1.5 sm:gap-2 px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-semibold transition shadow-sm shadow-emerald-700/20">
                    <i data-lucide="user-plus" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-amber-300"></i>
                    <span>Join / Volunteer</span>
                </a>
                <!-- Mobile Menu Button -->
                <button onclick="toggleMobileMenu()" aria-label="Toggle Menu" class="lg:hidden p-2 rounded-xl text-slate-700 hover:bg-slate-100 border border-slate-200">
                    <i data-lucide="menu" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-slate-100 px-4 pt-3 pb-6 space-y-1.5 shadow-xl">
            <?php foreach ($nav_items as $item):
                $is_active = ($current_page === $item['id']);
                $mob_classes = $is_active
                    ? 'flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-bold text-sm bg-emerald-50 text-emerald-800 border border-emerald-200'
                    : 'flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-semibold text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700';
            ?>
                <a href="<?= htmlspecialchars($item['url']) ?>" class="<?= $mob_classes ?>">
                    <i data-lucide="<?= htmlspecialchars($item['icon']) ?>" class="w-4 h-4 text-emerald-600"></i>
                    <span><?= htmlspecialchars($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
            <div class="pt-2 border-t border-slate-100">
                <a href="admin.php" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl font-semibold text-xs text-slate-600 bg-slate-100 hover:bg-slate-200">
                    <i data-lucide="lock" class="w-3.5 h-3.5"></i> Admin Content & Media Portal
                </a>
            </div>
        </div>
    </header>

    <!-- Main Page Content Wrapper -->
    <main class="flex-1">

