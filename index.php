<?php
$current_page = 'home';
require_once __DIR__ . '/includes/header.php';

// Collect 8 featured photos for homepage preview
$featured_photos = [];
foreach ($projects as $p) {
    if (!empty($p['images'][0])) {
        $featured_photos[] = [
            'url' => $p['images'][0]['url'],
            'caption' => $p['images'][0]['caption'],
            'project_name' => $p['name_en'],
            'number' => $p['number']
        ];
    }
}
?>

<!-- HERO SECTION -->
<section class="relative hero-pattern text-white overflow-hidden py-12 sm:py-20 lg:py-28">
    <img src="<?= htmlspecialchars($org['watermark_logo']) ?>" alt="" class="pointer-events-none select-none absolute -right-24 -bottom-24 w-[380px] sm:w-[550px] h-[380px] sm:h-[550px] opacity-10 object-contain">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- Left Column: Hero Copy -->
            <div class="lg:col-span-7 space-y-5 sm:space-y-6 text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-900/80 border border-emerald-700/70 text-emerald-200 text-xs sm:text-sm font-medium">
                    <span class="w-2 h-2 rounded-full bg-amber-400 shrink-0"></span>
                    <span>“<?= htmlspecialchars($org['motto_en']) ?>”</span>
                </div>

                <h1 class="font-display font-extrabold text-3xl sm:text-5xl lg:text-6xl tracking-tight leading-[1.15]">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-emerald-200 to-amber-300">
                        <?= htmlspecialchars($org['hero_title']) ?>
                    </span>
                </h1>

                <p class="text-emerald-100/90 text-sm sm:text-lg leading-relaxed max-w-2xl">
                    <?= htmlspecialchars($org['about_story']) ?>
                </p>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 pt-2">
                    <a href="initiatives.php" class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm sm:text-base transition shadow-lg shadow-amber-500/20">
                        <span>Explore Our 7 Initiatives</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="volunteer.php" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-semibold text-sm sm:text-base backdrop-blur-sm transition">
                        <i data-lucide="user-plus" class="w-4 h-4 text-emerald-300"></i>
                        <span>Register as a Volunteer</span>
                    </a>
                </div>

                <!-- Quick Stats Row -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-emerald-800/80">
                    <?php foreach ($org['stats'] as $stat): ?>
                        <div class="bg-emerald-900/30 sm:bg-transparent p-3 sm:p-0 rounded-xl border border-emerald-800/40 sm:border-0">
                            <div class="font-display font-extrabold text-2xl sm:text-3xl text-amber-400"><?= htmlspecialchars($stat['value']) ?></div>
                            <div class="text-xs sm:text-sm text-emerald-200/80 font-medium mt-0.5"><?= htmlspecialchars($stat['label']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Column: Featured Visual Card -->
            <div class="lg:col-span-5">
                <div class="relative rounded-3xl bg-gradient-to-b from-emerald-800/50 to-emerald-950/80 p-3 sm:p-4 border border-emerald-700/60 shadow-2xl">
                    <div class="relative rounded-2xl overflow-hidden aspect-[4/3] bg-emerald-900">
                        <img src="<?= htmlspecialchars($org['hero_banner']) ?>?v=<?= time() ?>" alt="Arogya Community Action" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-emerald-950/25 to-transparent"></div>

                        <div class="absolute bottom-3.5 left-3.5 right-3.5 sm:bottom-4 sm:left-4 sm:right-4 flex items-center gap-3">
                            <img src="<?= htmlspecialchars($org['watermark_logo']) ?>?v=<?= time() ?>" alt="AWO Emblem" class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-white p-1.5 shadow-md shrink-0 object-contain">
                            <div class="min-w-0">
                                <span class="text-[10px] sm:text-[11px] uppercase tracking-wider font-bold text-amber-300 block">Official Headquarters</span>
                                <h3 class="font-bold text-white text-xs sm:text-base leading-snug truncate"><?= htmlspecialchars($org['address']) ?></h3>
                                <p class="text-[11px] text-emerald-200 truncate"><?= htmlspecialchars($org['tagline']) ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Mini 7-Pillar Pills inside Hero Card -->
                    <div class="mt-3 grid grid-cols-4 sm:grid-cols-7 gap-1.5 text-center">
                        <?php foreach ($projects as $p): ?>
                            <a href="initiatives.php#project-<?= htmlspecialchars($p['id']) ?>" class="px-1.5 py-2 rounded-xl bg-emerald-900/60 hover:bg-emerald-800 border border-emerald-700/50 transition block" title="<?= htmlspecialchars($p['name_en']) ?> - <?= htmlspecialchars($p['subtitle_en']) ?>">
                                <div class="text-[10px] font-bold text-amber-300"><?= htmlspecialchars($p['number']) ?></div>
                                <div class="text-[11px] font-semibold text-white truncate"><?= htmlspecialchars($p['name_en']) ?></div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VISION & MISSION SNAPSHOT -->
<section class="py-14 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider">
                    <i data-lucide="compass" class="w-3.5 h-3.5"></i> Guiding Purpose
                </span>
                <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-slate-900 mt-2">
                    Our Vision & Mission
                </h2>
            </div>
            <a href="about.php" class="inline-flex items-center gap-2 text-sm font-bold text-emerald-700 hover:text-emerald-800">
                <span>Read Full Organization Identity & Pillars</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid md:grid-cols-2 gap-6 sm:gap-8">
            <div class="rounded-3xl bg-gradient-to-br from-emerald-50 via-white to-teal-50 p-6 sm:p-9 border border-emerald-200/80 shadow-sm">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-700 text-white flex items-center justify-center shadow">
                        <i data-lucide="eye" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-widest text-emerald-700">02. Our Vision</div>
                        <h3 class="font-display font-bold text-lg sm:text-xl text-slate-900">Virtuous Citizens & Protected Nature</h3>
                    </div>
                </div>
                <p class="text-slate-700 text-sm sm:text-base leading-relaxed font-medium">
                    “<?= htmlspecialchars($org['vision_en']) ?>”
                </p>
            </div>

            <div class="rounded-3xl bg-gradient-to-br from-amber-50/70 via-white to-emerald-50/40 p-6 sm:p-9 border border-amber-200/80 shadow-sm">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500 text-slate-950 flex items-center justify-center shadow">
                        <i data-lucide="target" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-widest text-amber-700">03. Our Mission</div>
                        <h3 class="font-display font-bold text-lg sm:text-xl text-slate-900">Holistic Social Healing & Values</h3>
                    </div>
                </div>
                <p class="text-slate-700 text-sm sm:text-base leading-relaxed font-medium">
                    “<?= htmlspecialchars($org['mission_en']) ?>”
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 7 CORE INITIATIVES OVERVIEW CARDS -->
<section class="py-14 sm:py-20 bg-slate-50 border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider">
                    <i data-lucide="layers" class="w-3.5 h-3.5"></i> 7 Operational Units
                </span>
                <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-slate-900 mt-2">
                    Explore Our 7 Core Initiatives
                </h2>
                <p class="text-slate-600 mt-1 text-sm sm:text-base">
                    Click any initiative below to explore its full action programs, objectives, and field photography.
                </p>
            </div>
            <a href="initiatives.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-bold shadow-sm transition self-start md:self-auto">
                <span>View All 7 Initiatives in Detail</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($projects as $p):
                $thumb = $p['images'][0]['url'] ?? $org['hero_banner'];
            ?>
                <div class="group rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-xl transition overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img src="<?= htmlspecialchars($thumb) ?>?v=<?= time() ?>" alt="<?= htmlspecialchars($p['name_en']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-xl bg-emerald-950/90 text-amber-300 font-display font-bold text-xs">
                                Unit <?= htmlspecialchars($p['number']) ?>
                            </span>
                            <span class="absolute bottom-3 left-3 right-3 text-white font-semibold text-xs truncate">
                                <?= htmlspecialchars($p['category']) ?>
                            </span>
                        </div>

                        <div class="p-6">
                            <h3 class="font-display font-extrabold text-xl text-slate-900 group-hover:text-emerald-700 transition">
                                <?= htmlspecialchars($p['name_en']) ?>
                            </h3>
                            <p class="text-xs font-semibold text-emerald-700 mt-0.5">
                                “<?= htmlspecialchars($p['subtitle_en']) ?>”
                            </p>
                            <p class="text-slate-600 text-sm mt-3 line-clamp-3 leading-relaxed">
                                <?= htmlspecialchars($p['summary']) ?>
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-400"><?= count($p['objectives']) ?> Action Pillars</span>
                        <a href="initiatives.php#project-<?= htmlspecialchars($p['id']) ?>" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 hover:text-emerald-900">
                            <span>Explore Unit</span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FEATURED GALLERY PREVIEW & CALL TO ACTION -->
<section class="py-14 sm:py-20 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-bold uppercase tracking-wider">
                    <i data-lucide="camera" class="w-3.5 h-3.5"></i> Field Highlights
                </span>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900 mt-2">
                    Moments of Community Impact
                </h2>
            </div>
            <a href="gallery.php" class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-700 hover:text-emerald-800">
                <span>Open Full Media Gallery</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php foreach (array_slice($featured_photos, 0, 4) as $fp): ?>
                <div onclick="openLightbox('<?= htmlspecialchars($fp['url']) ?>', '<?= htmlspecialchars(addslashes($fp['caption'])) ?>', '<?= htmlspecialchars($fp['project_name']) ?>')"
                     class="group relative rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 aspect-[4/3] cursor-pointer">
                    <img src="<?= htmlspecialchars($fp['url']) ?>?v=<?= time() ?>" alt="<?= htmlspecialchars($fp['caption']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/90 via-slate-950/40 to-transparent p-3 pt-6">
                        <span class="text-[10px] font-bold uppercase text-amber-300 block"><?= htmlspecialchars($fp['number']) ?> • <?= htmlspecialchars($fp['project_name']) ?></span>
                        <p class="text-white text-xs font-medium truncate"><?= htmlspecialchars($fp['caption']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Volunteer & Charter Banner -->
        <div class="mt-12 rounded-3xl bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-900 text-white p-6 sm:p-10 lg:p-12 shadow-xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="max-w-2xl space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Ready to Make a Difference?</span>
                <h3 class="font-display font-extrabold text-2xl sm:text-3xl">Join Arogya World Organization as a Volunteer or Member</h3>
                <p class="text-emerald-100/90 text-sm sm:text-base">
                    Whether you want to participate in environmental & humanitarian field work, mentor students, or join our Diriya entrepreneurship program, we welcome your dedication.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="volunteer.php" class="px-6 py-3.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-sm transition shadow-lg">
                    Register as Volunteer
                </a>
                <a href="contact.php" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-semibold text-sm transition">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
