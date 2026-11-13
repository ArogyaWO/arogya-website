<?php
$current_page = 'initiatives';
$page_title = '7 Core Initiatives & Operational Units';
require_once __DIR__ . '/includes/header.php';
?>

<!-- PAGE BANNER -->
<section class="hero-pattern text-white py-12 sm:py-20 relative overflow-hidden">
    <img src="<?= htmlspecialchars($org['watermark_logo']) ?>" alt="" class="pointer-events-none select-none absolute -right-20 -bottom-20 w-96 h-96 opacity-10 object-contain">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-900/90 border border-emerald-700 text-amber-300 text-xs font-bold uppercase tracking-wider">
            <i data-lucide="layers" class="w-3.5 h-3.5"></i> Official Charter • Section 04
        </span>
        <h1 class="font-display font-extrabold text-3xl sm:text-5xl mt-3 tracking-tight">
            Our 7 Core Initiatives & Action Units
        </h1>
        <p class="text-emerald-100/90 text-sm sm:text-lg max-w-2xl mt-3 leading-relaxed">
            Every operational unit of Arogya World Organization addresses a vital dimension of human, social, and planetary well-being.
        </p>

        <!-- Quick Jump Pills -->
        <div class="flex overflow-x-auto no-scrollbar sm:flex-wrap gap-2 pt-6 pb-1 -mx-4 px-4 sm:mx-0 sm:px-0">
            <?php foreach ($projects as $p): ?>
                <a href="#project-<?= htmlspecialchars($p['id']) ?>" class="shrink-0 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-amber-400 hover:text-slate-950 text-white border border-white/15 text-xs font-bold transition">
                    <?= htmlspecialchars($p['number']) ?>. <?= htmlspecialchars($p['name_en']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- DETAILED CARDS FOR ALL 7 INITIATIVES -->
<section class="py-12 sm:py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-14">
        <?php foreach ($projects as $index => $proj): ?>
            <div id="project-<?= htmlspecialchars($proj['id']) ?>" class="scroll-mt-24 rounded-3xl bg-white border border-slate-200/90 shadow-sm overflow-hidden">
                <!-- Project Top Banner -->
                <div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-900 text-white p-5 sm:p-8 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-start sm:items-center gap-3.5 sm:gap-4">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-amber-400 text-slate-950 font-display font-extrabold text-lg sm:text-xl flex items-center justify-center shadow-md shrink-0">
                            <?= htmlspecialchars($proj['number']) ?>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-display font-extrabold text-xl sm:text-3xl tracking-tight">
                                    <?= htmlspecialchars($proj['name_en']) ?>
                                </h2>
                                <span class="text-[11px] sm:text-xs font-semibold px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white/10 text-emerald-200 border border-white/15">
                                    <?= htmlspecialchars($proj['category']) ?>
                                </span>
                            </div>
                            <p class="text-amber-300 text-xs sm:text-base font-medium mt-1">
                                “<?= htmlspecialchars($proj['subtitle_en']) ?>”
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="volunteer.php?unit=<?= urlencode($proj['number'] . '. ' . $proj['name_en']) ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-xs transition shadow">
                            <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                            <span>Volunteer for <?= htmlspecialchars($proj['name_en']) ?></span>
                        </a>
                        <a href="contact.php?interest=<?= urlencode($proj['number'] . '. ' . $proj['name_en']) ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs transition border border-white/15">
                            <i data-lucide="hand-heart" class="w-3.5 h-3.5"></i>
                            <span>Inquire / Support</span>
                        </a>
                    </div>
                </div>

                <!-- Project Body -->
                <div class="p-5 sm:p-8 lg:p-10 grid lg:grid-cols-12 gap-6 sm:gap-8 items-start">
                    <!-- Left Column: Summary & Bullet Points -->
                    <div class="lg:col-span-7 space-y-5 sm:space-y-6">
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed bg-slate-50 p-4 rounded-2xl border border-slate-200/70">
                            <?= htmlspecialchars($proj['summary']) ?>
                        </p>

                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-800 mb-3.5 flex items-center gap-2">
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                                <span>Key Action Programs & Objectives (<?= count($proj['objectives']) ?> Pillars)</span>
                            </h3>
                            <ul class="space-y-2.5 sm:space-y-3">
                                <?php foreach ($proj['objectives'] as $obj): ?>
                                    <li class="flex items-start gap-3 text-slate-700 text-sm sm:text-base leading-relaxed">
                                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 text-xs font-bold">✓</span>
                                        <span><?= htmlspecialchars($obj) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <!-- Right Column: Project Photos -->
                    <div class="lg:col-span-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">
                                <?= htmlspecialchars($proj['name_en']) ?> Action Highlights (<?= count($proj['images']) ?>)
                            </span>
                            <span class="text-[11px] text-slate-400 flex items-center gap-1">
                                <i data-lucide="maximize-2" class="w-3 h-3"></i> Tap photo to enlarge
                            </span>
                        </div>

                        <?php if (empty($proj['images'])): ?>
                            <div class="rounded-2xl border border-dashed border-slate-200 p-8 text-center bg-slate-50">
                                <p class="text-sm text-slate-400">Field photos for this unit will be added soon.</p>
                            </div>
                        <?php else: ?>
                            <div class="grid <?= count($proj['images']) === 1 ? 'grid-cols-1' : 'grid-cols-1 sm:grid-cols-2' ?> gap-3.5 sm:gap-4">
                                <?php foreach ($proj['images'] as $img): ?>
                                    <div class="group relative rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 shadow-sm aspect-[4/3] cursor-pointer"
                                         onclick="openLightbox('<?= htmlspecialchars($img['url']) ?>', '<?= htmlspecialchars(addslashes($img['caption'])) ?>', '<?= htmlspecialchars($proj['name_en']) ?>')">
                                        <img src="<?= htmlspecialchars($img['url']) ?>?v=<?= time() ?>"
                                             alt="<?= htmlspecialchars($img['caption']) ?>"
                                             loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/90 via-slate-950/45 to-transparent p-3 pt-8 pointer-events-none">
                                            <p class="text-white text-xs font-medium leading-snug line-clamp-2">
                                                <?= htmlspecialchars($img['caption']) ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

