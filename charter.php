<?php
$current_page = 'charter';
$page_title = 'Enterprise Charter & Membership Governance';
require_once __DIR__ . '/includes/header.php';
?>

<!-- PAGE BANNER -->
<section class="hero-pattern text-white py-12 sm:py-20 relative overflow-hidden">
    <img src="<?= htmlspecialchars($org['watermark_logo']) ?>" alt="" class="pointer-events-none select-none absolute -right-20 -bottom-20 w-96 h-96 opacity-10 object-contain">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/30 text-xs font-bold uppercase tracking-wider">
            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Official Charter Governance & Livelihood Guidelines
        </span>
        <h1 class="font-display font-extrabold text-3xl sm:text-5xl mt-3 tracking-tight">
            Ethical Business Support & Membership Covenant
        </h1>
        <p class="text-emerald-100/90 text-sm sm:text-lg max-w-2xl mt-3 leading-relaxed">
            Our transparent framework for empowering grassroots entrepreneurs, managing community funds, and creating sustainable employment across Sri Lanka.
        </p>
    </div>
</section>

<!-- 4 CHARTER PRINCIPLES -->
<section class="py-14 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10 sm:mb-14">
            <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Special Charter Provisions</span>
            <h2 class="font-display font-extrabold text-2xl sm:text-4xl text-slate-900 mt-1">
                How Arogya Supports Small & Medium Enterprises
            </h2>
            <p class="text-slate-600 mt-3 text-sm sm:text-lg leading-relaxed">
                Under our <strong>05. Diriya</strong> initiative and organizational membership framework, Arogya World Organization provides financial stewardship, continuous business mentorship, and ethical partnership structures governed by four core principles:
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-6 sm:gap-8">
            <?php foreach ($org['charter_notes'] as $idx => $note): ?>
                <div class="rounded-3xl bg-gradient-to-br from-emerald-950 via-emerald-900 to-slate-950 text-white p-6 sm:p-9 border border-emerald-800 shadow-lg flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3.5 mb-4">
                            <span class="w-10 h-10 rounded-xl bg-amber-400 text-slate-950 font-display font-extrabold text-base flex items-center justify-center shrink-0 shadow">
                                0<?= $idx + 1 ?>
                            </span>
                            <h3 class="font-display font-bold text-lg sm:text-2xl text-white">
                                <?= htmlspecialchars($note['title']) ?>
                            </h3>
                        </div>
                        <p class="text-emerald-100/90 text-sm sm:text-base leading-relaxed">
                            <?= htmlspecialchars($note['description']) ?>
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-emerald-800/80 flex items-center justify-between text-xs text-amber-300 font-semibold">
                        <span>Arogya World Organization Charter</span>
                        <i data-lucide="verified" class="w-4 h-4"></i>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Step-by-Step How It Works -->
        <div class="mt-16 rounded-3xl bg-slate-50 border border-slate-200 p-6 sm:p-10">
            <h3 class="font-display font-bold text-xl sm:text-2xl text-slate-900 mb-6 text-center">
                The Cycle of Community Economic Empowerment
            </h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-sm flex items-center justify-center mb-3">1</div>
                    <h4 class="font-bold text-slate-900 text-sm sm:text-base">Capital & Stewardship</h4>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">The organization assumes responsibility for seed capital provided to vetted grassroots entrepreneurs.</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-sm flex items-center justify-center mb-3">2</div>
                    <h4 class="font-bold text-slate-900 text-sm sm:text-base">Active Field Mentorship</h4>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Organization representatives provide ongoing business advisory, financial literacy, and market linkage support.</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-sm flex items-center justify-center mb-3">3</div>
                    <h4 class="font-bold text-slate-900 text-sm sm:text-base">Ethical Gratitude</h4>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Authorized mutual agreements allow beneficiaries to honor funding partners ethically until principal support is returned.</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-sm flex items-center justify-center mb-3">4</div>
                    <h4 class="font-bold text-slate-900 text-sm sm:text-base">Pay-It-Forward Growth</h4>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Thriving members contribute monthly to uplift new entrepreneurs and build community production hubs.</p>
                </div>
            </div>

            <div class="mt-8 text-center flex flex-wrap justify-center gap-3">
                <a href="volunteer.php" class="px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition shadow">
                    Register as a Diriya Entrepreneur Member
                </a>
                <a href="contact.php" class="px-6 py-3 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 font-semibold text-sm transition">
                    Inquire About Business Support
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

