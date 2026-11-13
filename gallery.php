<?php
$current_page = 'gallery';
$page_title = 'Media Gallery & Community Visual Archive';
require_once __DIR__ . '/includes/header.php';

$all_gallery_images = [];
foreach ($projects as $p) {
    foreach ($p['images'] as $img) {
        $all_gallery_images[] = [
            'id' => $img['id'],
            'url' => $img['url'],
            'caption' => $img['caption'],
            'project_id' => $p['id'],
            'project_name' => $p['name_en'],
            'number' => $p['number']
        ];
    }
}
foreach ($custom_gallery as $cg) {
    $all_gallery_images[] = [
        'id' => $cg['id'],
        'url' => $cg['url'],
        'caption' => $cg['caption'],
        'project_id' => 'general',
        'project_name' => 'General Highlights',
        'number' => '★'
    ];
}
?>

<!-- PAGE BANNER -->
<section class="hero-pattern text-white py-12 sm:py-20 relative overflow-hidden">
    <img src="<?= htmlspecialchars($org['watermark_logo']) ?>" alt="" class="pointer-events-none select-none absolute -right-20 -bottom-20 w-96 h-96 opacity-10 object-contain">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/30 text-xs font-bold uppercase tracking-wider">
            <i data-lucide="images" class="w-3.5 h-3.5"></i> Visual Archive
        </span>
        <h1 class="font-display font-extrabold text-3xl sm:text-5xl mt-3 tracking-tight">
            Community Action Media Gallery
        </h1>
        <p class="text-emerald-100/90 text-sm sm:text-lg max-w-2xl mt-3 leading-relaxed">
            Explore moments of impact across all 7 operational units of Arogya World Organization. Filter by initiative or tap any photo to view full screen.
        </p>
    </div>
</section>

<!-- GALLERY SECTION -->
<section class="py-12 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Horizontal Scrollable Filter Tabs on Mobile -->
        <div class="flex overflow-x-auto no-scrollbar sm:flex-wrap gap-2 mb-8 pb-1 -mx-4 px-4 sm:mx-0 sm:px-0">
            <button onclick="filterGallery('all')" data-filter="all" class="gallery-tab shrink-0 bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition">
                All Photos (<?= count($all_gallery_images) ?>)
            </button>
            <?php foreach ($projects as $p): ?>
                <button onclick="filterGallery('<?= htmlspecialchars($p['id']) ?>')" data-filter="<?= htmlspecialchars($p['id']) ?>" class="gallery-tab shrink-0 bg-slate-100 hover:bg-slate-200 text-slate-700 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition">
                    <?= htmlspecialchars($p['number']) ?>. <?= htmlspecialchars($p['name_en']) ?> (<?= count($p['images']) ?>)
                </button>
            <?php endforeach; ?>
            <?php if (!empty($custom_gallery)): ?>
                <button onclick="filterGallery('general')" data-filter="general" class="gallery-tab shrink-0 bg-slate-100 hover:bg-slate-200 text-slate-700 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition">
                    General Highlights (<?= count($custom_gallery) ?>)
                </button>
            <?php endif; ?>
        </div>

        <!-- Gallery Grid -->
        <div id="galleryGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
            <?php foreach ($all_gallery_images as $gimg): ?>
                <div data-category="<?= htmlspecialchars($gimg['project_id']) ?>"
                     onclick="openLightbox('<?= htmlspecialchars($gimg['url']) ?>', '<?= htmlspecialchars(addslashes($gimg['caption'])) ?>', '<?= htmlspecialchars($gimg['project_name']) ?>')"
                     class="gallery-card group relative rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 shadow-sm aspect-[4/3] cursor-pointer">
                    <img src="<?= htmlspecialchars($gimg['url']) ?>?v=<?= time() ?>"
                         alt="<?= htmlspecialchars($gimg['caption']) ?>"
                         loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                    <div class="absolute top-2.5 left-2.5">
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-950/85 text-amber-300 text-[11px] font-bold backdrop-blur-md">
                            <?= htmlspecialchars($gimg['number']) ?> • <?= htmlspecialchars($gimg['project_name']) ?>
                        </span>
                    </div>

                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/90 via-slate-950/50 to-transparent p-3.5 pt-8 pointer-events-none">
                        <p class="text-white text-xs font-medium leading-snug">
                            <?= htmlspecialchars($gimg['caption']) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
function filterGallery(category) {
    document.querySelectorAll('.gallery-tab').forEach(btn => {
        if (btn.dataset.filter === category) {
            btn.className = 'gallery-tab shrink-0 bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition';
        } else {
            btn.className = 'gallery-tab shrink-0 bg-slate-100 hover:bg-slate-200 text-slate-700 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition';
        }
    });
    document.querySelectorAll('.gallery-card').forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

