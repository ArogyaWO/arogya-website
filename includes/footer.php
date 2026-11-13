    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-12 gap-8 pb-10 border-b border-slate-800">
                <div class="md:col-span-4 space-y-3">
                    <div class="flex items-center gap-3">
                        <img src="<?= htmlspecialchars($org['logo']) ?>?v=<?= time() ?>" alt="Logo" class="w-12 h-12 rounded-full bg-white p-1 object-contain shrink-0">
                        <div>
                            <div class="font-display font-bold text-white text-lg"><?= htmlspecialchars($org['name']) ?></div>
                            <div class="text-xs text-emerald-400"><?= htmlspecialchars($org['tagline']) ?></div>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 max-w-sm leading-relaxed">
                        <?= htmlspecialchars($org['vision_en']) ?>
                    </p>
                </div>

                <div class="md:col-span-2 space-y-2 text-sm">
                    <div class="font-bold text-white uppercase text-xs tracking-wider mb-2">Quick Navigation</div>
                    <ul class="space-y-1.5">
                        <li><a href="index.php" class="hover:text-amber-400 transition">Home</a></li>
                        <li><a href="about.php" class="hover:text-amber-400 transition">Vision & Mission</a></li>
                        <li><a href="initiatives.php" class="hover:text-amber-400 transition">7 Core Initiatives</a></li>
                        <li><a href="charter.php" class="hover:text-amber-400 transition">Enterprise Charter</a></li>
                        <li><a href="gallery.php" class="hover:text-amber-400 transition">Media Gallery</a></li>
                        <li><a href="volunteer.php" class="hover:text-amber-400 transition">Volunteer Registration</a></li>
                        <li><a href="contact.php" class="hover:text-amber-400 transition">Contact Us</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3 space-y-2 text-sm">
                    <div class="font-bold text-white uppercase text-xs tracking-wider mb-2">7 Operational Units</div>
                    <div class="grid grid-cols-1 gap-1.5">
                        <?php foreach ($projects as $p): ?>
                            <a href="initiatives.php#project-<?= htmlspecialchars($p['id']) ?>" class="hover:text-amber-400 transition">
                                <?= htmlspecialchars($p['number']) ?>. <?= htmlspecialchars($p['name_en']) ?> — <span class="text-xs text-slate-500"><?= htmlspecialchars($p['category']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="md:col-span-3 space-y-2 text-sm">
                    <div class="font-bold text-white uppercase text-xs tracking-wider mb-2">Headquarters & Portal</div>
                    <p><?= htmlspecialchars($org['address']) ?></p>
                    <p class="text-white font-medium"><?= htmlspecialchars($org['phone_1']) ?> / <?= htmlspecialchars($org['phone_2']) ?></p>
                    <p class="text-xs break-all"><?= htmlspecialchars($org['email']) ?></p>
                    <div class="pt-3">
                        <a href="admin.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-400 hover:text-amber-300">
                            <i data-lucide="shield" class="w-3.5 h-3.5"></i> Admin CMS & Media Portal
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-3 text-center sm:text-left">
                <p>© <?= date('Y') ?> <?= htmlspecialchars($org['name']) ?> (<?= htmlspecialchars($org['short_name']) ?>). All rights reserved.</p>
                <p>“<?= htmlspecialchars($org['motto_en']) ?>” • <?= htmlspecialchars($org['tagline']) ?></p>
            </div>
        </div>
    </footer>

    <!-- GLOBAL LIGHTBOX MODAL -->
    <div id="lightboxModal" onclick="closeLightbox()" class="fixed inset-0 z-50 hidden bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4">
        <div class="max-w-4xl w-full relative" onclick="event.stopPropagation()">
            <button onclick="closeLightbox()" class="absolute -top-10 right-0 text-white hover:text-amber-400 flex items-center gap-1 text-sm font-bold">
                <span>Close</span> <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <img id="lightboxImg" src="" alt="" class="w-full max-h-[78vh] object-contain rounded-2xl bg-slate-900 border border-white/10">
            <div class="mt-3 flex items-center justify-between text-white">
                <div>
                    <span id="lightboxProject" class="text-xs font-bold uppercase text-amber-400"></span>
                    <p id="lightboxCaption" class="text-sm sm:text-base font-medium"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        }

        function openLightbox(url, caption, project) {
            document.getElementById('lightboxImg').src = url + '?v=' + Date.now();
            document.getElementById('lightboxCaption').textContent = caption;
            document.getElementById('lightboxProject').textContent = project;
            document.getElementById('lightboxModal').classList.remove('hidden');
        }

        function closeLightbox() {
            document.getElementById('lightboxModal').classList.add('hidden');
        }
    </script>
</body>
</html>

