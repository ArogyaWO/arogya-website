<?php
$current_page = 'volunteer';
$page_title = 'Volunteer & Member Registration';
require_once __DIR__ . '/includes/header.php';
$preselected_unit = trim($_GET['unit'] ?? '');
?>

<!-- PAGE BANNER -->
<section class="hero-pattern text-white py-12 sm:py-20 relative overflow-hidden">
    <img src="<?= htmlspecialchars($org['watermark_logo']) ?>" alt="" class="pointer-events-none select-none absolute -right-20 -bottom-20 w-96 h-96 opacity-10 object-contain">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-900/90 border border-emerald-700 text-amber-300 text-xs font-bold uppercase tracking-wider">
            <i data-lucide="user-plus" class="w-3.5 h-3.5"></i> Join the Movement • Volunteer & Member Registration
        </span>
        <h1 class="font-display font-extrabold text-3xl sm:text-5xl mt-3 tracking-tight">
            Become an Arogya Volunteer or Community Member
        </h1>
        <p class="text-emerald-100/90 text-sm sm:text-lg max-w-2xl mt-3 leading-relaxed">
            Be part of a compassionate network building a virtuous society and a healthier planet. Register below to join our field initiatives, share your professional skills, or grow with our community programs.
        </p>
    </div>
</section>

<!-- VOLUNTEER REGISTRATION SECTION -->
<section class="py-12 sm:py-20 bg-gradient-to-b from-emerald-50/70 via-white to-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-8 sm:gap-10 items-start">
            <!-- Left Column: Why Volunteer & Roles -->
            <div class="lg:col-span-5 space-y-5">
                <div class="rounded-3xl bg-emerald-950 text-white p-6 sm:p-8 shadow-xl relative overflow-hidden">
                    <img src="<?= htmlspecialchars($org['watermark_logo']) ?>" alt="" class="pointer-events-none absolute -right-16 -bottom-16 w-56 h-56 opacity-10 object-contain">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-400">How You Can Contribute</span>
                    <h2 class="font-display font-bold text-xl sm:text-2xl mt-1 mb-4">
                        Four Ways to Serve With Arogya
                    </h2>

                    <div class="space-y-4 relative z-10">
                        <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-emerald-900/60 border border-emerald-800">
                            <div class="w-10 h-10 rounded-xl bg-amber-400 text-slate-950 flex items-center justify-center shrink-0 font-bold">
                                <i data-lucide="sprout" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm sm:text-base text-white">Active Field Volunteer</h3>
                                <p class="text-xs text-emerald-200/90 mt-0.5 leading-relaxed">Join environmental clean-ups, tree planting, medical camps, and rural welfare drives across Sri Lanka.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-emerald-900/60 border border-emerald-800">
                            <div class="w-10 h-10 rounded-xl bg-emerald-400 text-slate-950 flex items-center justify-center shrink-0 font-bold">
                                <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm sm:text-base text-white">Resource Person / Mentor</h3>
                                <p class="text-xs text-emerald-200/90 mt-0.5 leading-relaxed">Conduct free student seminars, career guidance, vocational training, or business mentorship.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-emerald-900/60 border border-emerald-800">
                            <div class="w-10 h-10 rounded-xl bg-teal-300 text-slate-950 flex items-center justify-center shrink-0 font-bold">
                                <i data-lucide="briefcase" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm sm:text-base text-white">Diriya Entrepreneur Member</h3>
                                <p class="text-xs text-emerald-200/90 mt-0.5 leading-relaxed">Join as a small or medium business member to receive ethical advisory support and empower new livelihoods.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-emerald-900/60 border border-emerald-800">
                            <div class="w-10 h-10 rounded-xl bg-rose-400 text-slate-950 flex items-center justify-center shrink-0 font-bold">
                                <i data-lucide="heart-handshake" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm sm:text-base text-white">Monthly Welfare Sponsor</h3>
                                <p class="text-xs text-emerald-200/90 mt-0.5 leading-relaxed">Support Thalassemia patients, elders' homes, rural schools, and community production centers.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Complete Volunteer Registration Form -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-lg">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                        <div>
                            <h2 class="font-display font-bold text-xl sm:text-2xl text-slate-900">Official Volunteer Registration Form</h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Complete your details below to register with Arogya World Organization.</p>
                        </div>
                        <div class="hidden sm:flex w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 items-center justify-center shrink-0">
                            <i data-lucide="clipboard-check" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <form id="volunteerForm" onsubmit="submitVolunteerForm(event)" class="space-y-5">
                        <!-- Personal Details -->
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Full Name *</label>
                                <input type="text" name="full_name" required placeholder="e.g., Nimal Perera" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Age Group *</label>
                                <select name="age_group" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm bg-white">
                                    <option value="Under 18 (Youth Wing)">Under 18 (Youth Wing)</option>
                                    <option value="18 – 25 Years" selected>18 – 25 Years</option>
                                    <option value="26 – 40 Years">26 – 40 Years</option>
                                    <option value="41 – 60 Years">41 – 60 Years</option>
                                    <option value="60+ Senior Citizen">60+ Senior Citizen</option>
                                </select>
                            </div>
                        </div>

                        <!-- Contact Details -->
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Mobile Phone *</label>
                                <input type="text" name="phone" required placeholder="071 234 5678" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">WhatsApp Number</label>
                                <input type="text" name="whatsapp" placeholder="071 234 5678" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Email Address</label>
                                <input type="email" name="email" placeholder="you@example.com" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm">
                            </div>
                        </div>

                        <!-- Location & Occupation -->
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">City / District *</label>
                                <input type="text" name="district" required placeholder="e.g., Kurunegala / Wadakada / Colombo" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Profession / Key Skills</label>
                                <input type="text" name="occupation" placeholder="e.g., Teacher, Student, Farmer, Doctor, Engineer" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm">
                            </div>
                        </div>

                        <!-- Role & Availability -->
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Registration Type *</label>
                                <select name="membership_type" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm bg-white font-medium">
                                    <option value="Active Field Volunteer">Active Field Volunteer</option>
                                    <option value="Resource Person / Educator / Trainer">Resource Person / Educator / Trainer</option>
                                    <option value="Diriya Entrepreneur Member">Diriya Entrepreneur / Business Member</option>
                                    <option value="Monthly Welfare Sponsor / Donor">Monthly Welfare Sponsor / Donor</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Preferred Availability</label>
                                <select name="availability" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm bg-white">
                                    <option value="Weekends & Public Holidays">Weekends & Public Holidays</option>
                                    <option value="Weekdays">Weekdays</option>
                                    <option value="Flexible / Anytime Needed">Flexible / Anytime Needed</option>
                                    <option value="Remote / Digital & Media Support">Remote / Digital & Media Support</option>
                                </select>
                            </div>
                        </div>

                        <!-- Multi-Select Initiatives Checkboxes -->
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-2">Select Initiatives You Wish to Join (Choose one or more)</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <?php foreach ($projects as $p):
                                    $u_val = $p['number'] . '. ' . $p['name_en'];
                                    $checked = ($preselected_unit === $u_val) ? 'checked' : '';
                                ?>
                                    <label class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/50 cursor-pointer transition text-xs sm:text-sm">
                                        <input type="checkbox" name="units[]" value="<?= htmlspecialchars($u_val) ?>" <?= $checked ?> class="vol-unit-checkbox w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500">
                                        <span class="font-semibold text-slate-800"><?= htmlspecialchars($u_val) ?></span>
                                        <span class="text-slate-400 text-xs truncate">— <?= htmlspecialchars($p['category']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Motivation / Notes -->
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">How Would You Like to Contribute? (Optional)</label>
                            <textarea name="motivation" rows="3" placeholder="Tell us about your interests, experience, or how you hope to serve with Arogya..." class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none text-sm"></textarea>
                        </div>

                        <div id="volunteerAlert" class="hidden p-4 rounded-2xl text-sm font-semibold"></div>

                        <button type="submit" id="volunteerSubmitBtn" class="w-full inline-flex items-center justify-center gap-2 px-8 py-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm sm:text-base transition shadow-lg shadow-emerald-700/20">
                            <i data-lucide="user-check" class="w-5 h-5 text-amber-300"></i>
                            <span>Complete Volunteer Registration</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
async function submitVolunteerForm(e) {
    e.preventDefault();
    const btn = document.getElementById('volunteerSubmitBtn');
    const alertBox = document.getElementById('volunteerAlert');
    btn.disabled = true;

    const fd = new FormData(e.target);
    fd.append('action', 'register_volunteer');

    try {
        const res = await fetch('api.php', { method: 'POST', body: fd });
        const json = await res.json();
        alertBox.classList.remove('hidden');
        if (json.success) {
            alertBox.className = 'p-4 rounded-2xl text-sm font-semibold bg-emerald-100 text-emerald-950 border border-emerald-300';
            alertBox.textContent = json.message;
            e.target.reset();
        } else {
            alertBox.className = 'p-4 rounded-2xl text-sm font-semibold bg-rose-100 text-rose-800 border border-rose-200';
            alertBox.textContent = json.message;
        }
    } catch (err) {
        alertBox.classList.remove('hidden');
        alertBox.className = 'p-4 rounded-2xl text-sm font-semibold bg-rose-100 text-rose-800';
        alertBox.textContent = 'Network error. Please try again.';
    } finally {
        btn.disabled = false;
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

