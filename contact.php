<?php
$current_page = 'contact';
$page_title = 'Contact Us & Inquiries';
require_once __DIR__ . '/includes/header.php';
$preselected_interest = trim($_GET['interest'] ?? '');
?>

<!-- PAGE BANNER -->
<section class="hero-pattern text-white py-12 sm:py-20 relative overflow-hidden">
    <img src="<?= htmlspecialchars($org['watermark_logo']) ?>" alt="" class="pointer-events-none select-none absolute -right-20 -bottom-20 w-96 h-96 opacity-10 object-contain">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-900/90 border border-emerald-700 text-amber-300 text-xs font-bold uppercase tracking-wider">
            <i data-lucide="phone-call" class="w-3.5 h-3.5"></i> Get In Touch
        </span>
        <h1 class="font-display font-extrabold text-3xl sm:text-5xl mt-3 tracking-tight">
            Connect With Arogya World Organization
        </h1>
        <p class="text-emerald-100/90 text-sm sm:text-lg max-w-2xl mt-3 leading-relaxed">
            Have a question about our 7 initiatives, wish to sponsor a community project, or need humanitarian support? Reach out to our team at Sri Seevali Buddhist Center.
        </p>
    </div>
</section>

<!-- CONTACT INFO & FORM -->
<section class="py-12 sm:py-20 bg-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-8 sm:gap-12">
            <!-- Left Column: Direct Contact Cards -->
            <div class="lg:col-span-5 space-y-5">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Direct Channels</span>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-slate-900 mt-1">
                        Headquarters & Coordination Center
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base mt-2 leading-relaxed">
                        We welcome visitors, donors, and community partners at our headquarters in Wadakada or via phone and email.
                    </p>
                </div>

                <div class="space-y-3.5">
                    <div class="flex items-start gap-4 p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase text-slate-400">Headquarters Address</div>
                            <div class="font-bold text-slate-900 text-sm sm:text-base mt-0.5"><?= htmlspecialchars($org['address']) ?></div>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <i data-lucide="phone" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase text-slate-400">Direct Hotlines</div>
                            <div class="font-bold text-slate-900 text-sm sm:text-base mt-0.5">
                                <a href="tel:<?= htmlspecialchars(str_replace(' ', '', $org['phone_1'])) ?>" class="hover:text-emerald-700"><?= htmlspecialchars($org['phone_1']) ?></a>
                                <span class="text-slate-300 mx-1.5">|</span>
                                <a href="tel:<?= htmlspecialchars(str_replace(' ', '', $org['phone_2'])) ?>" class="hover:text-emerald-700"><?= htmlspecialchars($org['phone_2']) ?></a>
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5">Available for project inquiries & welfare coordination</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <i data-lucide="mail" class="w-6 h-6"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold uppercase text-slate-400">Official Email</div>
                            <a href="mailto:<?= htmlspecialchars($org['email']) ?>" class="font-bold text-slate-900 hover:text-emerald-700 text-sm sm:text-base mt-0.5 block break-all">
                                <?= htmlspecialchars($org['email']) ?>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Want to Volunteer Callout -->
                <div class="p-5 rounded-2xl bg-emerald-950 text-white flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold uppercase text-amber-400">Looking to Volunteer?</div>
                        <p class="text-xs sm:text-sm text-emerald-100 mt-0.5">Use our dedicated Volunteer Registration page to join field units.</p>
                    </div>
                    <a href="volunteer.php" class="px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold shrink-0 transition">
                        Register Now
                    </a>
                </div>
            </div>

            <!-- Right Column: Inquiry Form -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-sm">
                    <h2 class="font-display font-bold text-xl sm:text-2xl text-slate-900 mb-2">Send Us an Inquiry or Message</h2>
                    <p class="text-slate-500 text-xs sm:text-sm mb-6">Fill out the form below and our team will respond to you promptly.</p>

                    <form id="contactForm" onsubmit="submitContactForm(event)" class="space-y-4">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Your Full Name *</label>
                                <input type="text" name="name" required placeholder="e.g., Kasun Perera" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Phone Number *</label>
                                <input type="text" name="phone" required placeholder="e.g., 071 234 5678" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm">
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Email Address</label>
                                <input type="email" name="email" placeholder="you@example.com" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Subject / Area of Interest</label>
                                <select name="interest" id="interestSelect" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm bg-white">
                                    <option value="General Inquiry">General Organization Inquiry</option>
                                    <?php foreach ($projects as $p):
                                        $val = $p['number'] . '. ' . $p['name_en'];
                                        $sel = ($preselected_interest === $val) ? 'selected' : '';
                                    ?>
                                        <option value="<?= htmlspecialchars($val) ?>" <?= $sel ?>>
                                            <?= htmlspecialchars($val) ?> – <?= htmlspecialchars($p['category']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="Monthly Contribution / Donation">Monthly Contribution / Sponsorship</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Your Message *</label>
                            <textarea name="message" required rows="5" placeholder="Write your message, question, or sponsorship details here..." class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm"></textarea>
                        </div>

                        <div id="contactAlert" class="hidden p-3.5 rounded-xl text-sm font-medium"></div>

                        <button type="submit" id="contactSubmitBtn" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition shadow-md">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Send Message</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
async function submitContactForm(e) {
    e.preventDefault();
    const btn = document.getElementById('contactSubmitBtn');
    const alertBox = document.getElementById('contactAlert');
    btn.disabled = true;

    const fd = new FormData(e.target);
    fd.append('action', 'submit_contact');

    try {
        const res = await fetch('api.php', { method: 'POST', body: fd });
        const json = await res.json();
        alertBox.classList.remove('hidden');
        if (json.success) {
            alertBox.className = 'p-3.5 rounded-xl text-sm font-medium bg-emerald-100 text-emerald-900 border border-emerald-200';
            alertBox.textContent = json.message;
            e.target.reset();
        } else {
            alertBox.className = 'p-3.5 rounded-xl text-sm font-medium bg-rose-100 text-rose-800 border border-rose-200';
            alertBox.textContent = json.message;
        }
    } catch (err) {
        alertBox.classList.remove('hidden');
        alertBox.className = 'p-3.5 rounded-xl text-sm font-medium bg-rose-100 text-rose-800';
        alertBox.textContent = 'Could not submit form. Please try again.';
    } finally {
        btn.disabled = false;
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

