<?php
$current_page = 'about';
$page_title = 'Vision, Mission & Identity';
require_once __DIR__ . '/includes/header.php';
?>

<!-- PAGE BANNER -->
<section class="hero-pattern text-white py-12 sm:py-20 relative overflow-hidden">
    <img src="<?= htmlspecialchars($org['watermark_logo']) ?>" alt="" class="pointer-events-none select-none absolute -right-20 -bottom-20 w-96 h-96 opacity-10 object-contain">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-900/90 border border-emerald-700 text-amber-300 text-xs font-bold uppercase tracking-wider">
            <i data-lucide="compass" class="w-3.5 h-3.5"></i> Official Charter • Section 01 – 03
        </span>
        <h1 class="font-display font-extrabold text-3xl sm:text-5xl mt-3 tracking-tight">
            Our Identity, Vision & Mission
        </h1>
        <p class="text-emerald-100/90 text-sm sm:text-lg max-w-2xl mt-3 leading-relaxed">
            Discover the founding philosophy, spiritual roots, and six core values that guide Arogya World Organization (AWO).
        </p>
    </div>
</section>

<!-- 01. IDENTITY & ABOUT STORY -->
<section class="py-14 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-center mb-16">
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-emerald-700">
                    <span class="w-6 h-0.5 bg-emerald-600"></span> 01. Official Name & Identity
                </div>
                <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-slate-900">
                    Known Officially as “<?= htmlspecialchars($org['name']) ?>” (<?= htmlspecialchars($org['short_name']) ?>)
                </h2>
                <p class="text-slate-600 text-sm sm:text-lg leading-relaxed">
                    <?= htmlspecialchars($org['about_story']) ?>
                </p>
                <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200/80 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-700 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="quote" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase text-emerald-800">Guiding Motto</div>
                        <div class="font-display font-bold text-base sm:text-lg text-slate-900 mt-0.5">
                            “<?= htmlspecialchars($org['motto_en']) ?>” — <?= htmlspecialchars($org['tagline']) ?>
                        </div>
                        <div class="text-xs text-slate-600 mt-1">Headquartered at <?= htmlspecialchars($org['address']) ?></div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-3xl bg-slate-50 border border-slate-200 p-6 sm:p-8 text-center shadow-sm">
                    <img src="<?= htmlspecialchars($org['watermark_logo']) ?>?v=<?= time() ?>" alt="Arogya Emblem" class="w-48 h-48 sm:w-56 sm:h-56 mx-auto object-contain mb-5">
                    <h3 class="font-display font-extrabold text-xl text-slate-900"><?= htmlspecialchars($org['name']) ?></h3>
                    <p class="text-xs font-semibold text-emerald-700 uppercase tracking-wider mt-1"><?= htmlspecialchars($org['tagline']) ?></p>
                    <div class="mt-6 pt-5 border-t border-slate-200 grid grid-cols-2 gap-3 text-left text-xs">
                        <div class="p-3 rounded-xl bg-white border border-slate-200/80">
                            <span class="text-slate-400 font-bold uppercase block text-[10px]">Direct Hotlines</span>
                            <span class="font-bold text-slate-800"><?= htmlspecialchars($org['phone_1']) ?></span>
                        </div>
                        <div class="p-3 rounded-xl bg-white border border-slate-200/80">
                            <span class="text-slate-400 font-bold uppercase block text-[10px]">Action Units</span>
                            <span class="font-bold text-emerald-700">7 Core Initiatives</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 02. VISION & 03. MISSION CARDS -->
        <div class="grid md:grid-cols-2 gap-6 sm:gap-8">
            <div class="relative rounded-3xl bg-gradient-to-br from-emerald-50 via-white to-teal-50 p-6 sm:p-10 border border-emerald-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-700 text-white flex items-center justify-center shadow-lg shadow-emerald-700/20 mb-5">
                        <i data-lucide="eye" class="w-7 h-7"></i>
                    </div>
                    <div class="text-xs font-bold uppercase tracking-widest text-emerald-700">02. Our Vision</div>
                    <h3 class="font-display font-bold text-xl sm:text-2xl text-slate-900 mt-1 mb-4">
                        Nurturing Virtuous Citizens & Protecting Mother Nature
                    </h3>
                    <p class="text-slate-700 text-base sm:text-lg leading-relaxed font-medium">
                        “<?= htmlspecialchars($org['vision_en']) ?>”
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-emerald-200/60 flex items-center gap-2 text-xs font-semibold text-emerald-800">
                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>Spirituality • Discipline • Good Health • Resilient Economy</span>
                </div>
            </div>

            <div class="relative rounded-3xl bg-gradient-to-br from-amber-50/70 via-white to-emerald-50/40 p-6 sm:p-10 border border-amber-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-amber-500 text-slate-950 flex items-center justify-center shadow-lg shadow-amber-500/20 mb-5">
                        <i data-lucide="target" class="w-7 h-7"></i>
                    </div>
                    <div class="text-xs font-bold uppercase tracking-widest text-amber-700">03. Our Mission</div>
                    <h3 class="font-display font-bold text-xl sm:text-2xl text-slate-900 mt-1 mb-4">
                        Holistic Social Healing Across Six Core Values
                    </h3>
                    <p class="text-slate-700 text-base sm:text-lg leading-relaxed font-medium">
                        “<?= htmlspecialchars($org['mission_en']) ?>”
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-amber-200/60 flex items-center gap-2 text-xs font-semibold text-amber-900">
                    <i data-lucide="sparkles" class="w-4 h-4 text-amber-600 shrink-0"></i>
                    <span>Empowering Individuals, Families & Communities Nationwide</span>
                </div>
            </div>
        </div>

        <!-- SIX CORE VALUE PILLARS -->
        <div class="mt-14">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <h3 class="font-display font-bold text-xl sm:text-2xl text-slate-900">The Six Pillars of Social Healing</h3>
                <p class="text-slate-500 text-sm mt-1">Our mission integrates six interconnected dimensions of human and planetary flourishing.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php
                $values = [
                    ['icon' => 'trees', 'label' => 'Environmental Values', 'desc' => 'Protecting Mother Nature, conserving biodiversity, planting medicinal flora, and ensuring clean water.'],
                    ['icon' => 'flame', 'label' => 'Spiritual Values', 'desc' => 'Cultivating mindfulness, inner peace, authentic spiritual understanding, and mental resilience.'],
                    ['icon' => 'scale', 'label' => 'Moral & Ethical Values', 'desc' => 'Fostering civic discipline, road ethics, respect for parents and elders, and peaceful social responsibility.'],
                    ['icon' => 'heart-pulse', 'label' => 'Health & Wellness Values', 'desc' => 'Promoting wholesome nutrition, substance-free youth, child mental health, and traditional wellness.'],
                    ['icon' => 'coins', 'label' => 'Economic Values', 'desc' => 'Empowering self-employment, organic farming, vocational skills, financial literacy, and ethical enterprise.'],
                    ['icon' => 'hand-heart', 'label' => 'Humanitarian Values', 'desc' => 'Supporting people with special needs, Thalassemia patients, elders, orphanages, and families in distress.'],
                ];
                foreach ($values as $v):
                ?>
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-emerald-300 transition flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <i data-lucide="<?= $v['icon'] ?>" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h4 class="font-display font-bold text-base text-slate-900"><?= $v['label'] ?></h4>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed"><?= $v['desc'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mt-12 text-center">
            <a href="initiatives.php" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition shadow-md">
                <span>Explore Our 7 Initiatives in Detail</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

