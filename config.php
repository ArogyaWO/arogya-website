<?php
session_start();

define('DATA_DIR', __DIR__ . '/data');
define('DATA_FILE', DATA_DIR . '/site_data.json');
define('SUBMISSIONS_FILE', DATA_DIR . '/submissions.json');
define('VOLUNTEERS_FILE', DATA_DIR . '/volunteers.json');
define('UPLOADS_DIR', __DIR__ . '/uploads');

if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0777, true);
}
if (!is_dir(UPLOADS_DIR . '/projects')) {
    mkdir(UPLOADS_DIR . '/projects', 0777, true);
}
if (!is_dir(UPLOADS_DIR . '/gallery')) {
    mkdir(UPLOADS_DIR . '/gallery', 0777, true);
}
if (!is_dir(UPLOADS_DIR . '/brand')) {
    mkdir(UPLOADS_DIR . '/brand', 0777, true);
}

function get_default_site_data() {
    return [
        'admin_password_hash' => password_hash('arogya123', PASSWORD_DEFAULT),
        'organization' => [
            'name' => 'Arogya World Organization',
            'short_name' => 'AWO',
            'tagline' => 'Peaceful Mind, Healthy Planet',
            'motto_en' => 'A Virtuous Citizen – A Healed & Prosperous Nation',
            'hero_title' => 'Healing Minds, Protecting Nature & Uplifting Lives.',
            'address' => 'Sri Seevali Buddhist Center, Nagahakotuwa, Wadakada, Sri Lanka',
            'phone_1' => '071 139 33 99',
            'phone_2' => '071 142 44 86',
            'email' => 'arogyaworldorganization@gmail.com',
            'logo' => 'uploads/logo.png',
            'watermark_logo' => 'uploads/watermark_logo.png',
            'hero_banner' => 'uploads/projects/aswenna_2.jpg',
            'vision_en' => 'To protect Mother Nature while nurturing virtuous citizens fulfilled with spirituality, discipline, good health, and a resilient economy.',
            'mission_en' => 'To foster social healing and holistic well-being by cultivating environmental, spiritual, moral, health, economic, and humanitarian values across society.',
            'about_story' => 'Founded at the Sri Seevali Buddhist Center in Nagahakotuwa, Wadakada, Arogya World Organization (AWO) is a holistic humanitarian, environmental, and community empowerment movement. Through seven dedicated operational units—Prana, Pannaraya, Aswenna, Sarana, Diriya, Suwaya, and Ran Dahadiya—we work grassroots-up to heal ecosystems, uplift vulnerable families, educate youth, revive traditional wisdom, and build self-reliant ethical entrepreneurs.',
            'stats' => [
                ['label' => 'Core Initiatives & Units', 'value' => '7'],
                ['label' => 'Action Pillars', 'value' => '45+'],
                ['label' => 'Community Lives Touched', 'value' => '5,000+'],
                ['label' => 'Dedicated Volunteers', 'value' => '250+']
            ],
            'charter_notes' => [
                [
                    'title' => 'Organizational Fund Stewardship',
                    'description' => 'Arogya World Organization takes full responsibility and stewardship for all financial funds provided to develop and empower grassroots small businesses under our Diriya initiative.'
                ],
                [
                    'title' => 'Continuous Mentorship & Advisory',
                    'description' => 'Dedicated representatives of the organization provide ongoing mentorship, practical business guidance, and operational supervision to ensure every supported enterprise thrives.'
                ],
                [
                    'title' => 'Ethical Gratitude Agreements',
                    'description' => 'With the organization’s authorization, a transparent private mutual agreement may be established between the funding party and the beneficiary to provide an ethical token of gratitude until the principal support is returned.'
                ],
                [
                    'title' => 'Sustainable Social Enterprise & Job Creation',
                    'description' => 'Small and medium business members who grow spiritually and economically through Arogya Membership are invited to make voluntary monthly contributions—helping empower new ethical entrepreneurs, establish community production centers, and generate large-scale employment opportunities.'
                ]
            ]
        ],
        'projects' => [
            [
                'id' => 'prana',
                'number' => '01',
                'name_en' => 'Prana',
                'subtitle_en' => 'Meaning to Humanity, Life to Life',
                'category' => 'Environment & Public Health',
                'icon' => 'leaf',
                'color' => 'emerald',
                'summary' => 'Dedicated to environmental conservation, clean drinking water, medicinal plant cultivation, biodiversity protection, and safeguarding youth from harmful substances and unhealthy diets.',
                'objectives' => [
                    'Organizing environmental cleanliness and stewardship programs to instill eco-friendly habits from young children to adults.',
                    'Implementing clean drinking water projects for communities in need.',
                    'Educating society on the dangers of harmful and ultra-processed foods.',
                    'Conducting practical, impactful programs to rescue school children from tobacco, alcohol, and narcotics while building a society that rejects substance abuse.',
                    'Cultivating medicinal plants for traditional remedies and native flora that strengthen ecosystem resilience, alongside public awareness campaigns.',
                    'Educating the public about invasive, ecologically harmful plant species and organizing community action to remove them.',
                    'Launching conservation and breeding initiatives for vital ecosystem species such as honeybees and earthworms.',
                    'Intervening to resolve distressing issues affecting street animals and wildlife.'
                ],
                'images' => [
                    ['id' => 'prana_img_1', 'url' => 'uploads/projects/prana_1.jpg', 'caption' => 'Prana Awareness & Educational Presentation'],
                    ['id' => 'prana_img_2', 'url' => 'uploads/projects/prana_2.jpg', 'caption' => 'Tree Planting & Environmental Nurturing with Youth']
                ]
            ],
            [
                'id' => 'pannaraya',
                'number' => '02',
                'name_en' => 'Pannaraya',
                'subtitle_en' => 'Path to a Successful Life Filled with Inner Strength',
                'category' => 'Character, Culture & Civic Responsibility',
                'icon' => 'shield',
                'color' => 'teal',
                'summary' => 'Building resilient personalities, reviving indigenous cultural heritage, promoting road ethics and civic courage, and fostering mindful media consumption.',
                'objectives' => [
                    'Organizing personality and positive attitude development programs for both school children and adults.',
                    'Mainstreaming traditional customs, indigenous dance, native sports, wholesome local cuisine, traditional medicine, and indigenous mental wellness practices.',
                    'Sensitizing society on road rules, ethical behavior, compassion, and patience in daily life.',
                    'Empowering citizens to peacefully and constructively stand up against anti-social activities in public spaces.',
                    'Educating the public to critically evaluate television and radio broadcasts that erode humanitarian values.',
                    'Cultivating civic responsibility to prevent environmental destruction in public spaces.'
                ],
                'images' => [
                    ['id' => 'pannaraya_img_1', 'url' => 'uploads/projects/pannaraya_1.jpg', 'caption' => 'Community Leadership & Attitude Development Seminar'],
                    ['id' => 'pannaraya_img_2', 'url' => 'uploads/projects/pannaraya_2.jpg', 'caption' => 'Public Environmental Clean-up & Civic Action'],
                    ['id' => 'pannaraya_img_3', 'url' => 'uploads/projects/pannaraya_3.jpg', 'caption' => 'Youth Character & Discipline Guidance'],
                    ['id' => 'pannaraya_img_4', 'url' => 'uploads/projects/pannaraya_4.jpg', 'caption' => 'Restoring Public Spaces from Waste & Pollution']
                ]
            ],
            [
                'id' => 'aswenna',
                'number' => '03',
                'name_en' => 'Aswenna',
                'subtitle_en' => 'Paving the Way for a Noble Nation of Virtue and Wisdom',
                'category' => 'Education, Youth & Mindfulness',
                'icon' => 'book-open',
                'color' => 'amber',
                'summary' => 'Nurturing the next generation through teacher spirituality, student mindfulness, free academic seminars, career guidance, and honoring parents, teachers, and elders.',
                'objectives' => [
                    'Launching spiritual development and mindfulness training programs for preschool and primary grade teachers.',
                    'Educating and training students—from early childhood to Advanced Level—on living with mindfulness and wisdom.',
                    'Raising awareness among children about the destructive health impacts of harmful modern foods and beverages.',
                    'Organizing appreciation programs that highlight the priceless value of parents, teachers, and elders.',
                    'Instilling practical knowledge of agriculture, traditional medicine, and moral ethics from early childhood.',
                    'Conducting free educational seminars to uplift school education across underserved communities.',
                    'Guiding school students on selecting academic subjects suited to their talents and planning their future careers.',
                    'Organizing specialized programs dedicated to child mental health and emotional well-being.'
                ],
                'images' => [
                    ['id' => 'aswenna_img_1', 'url' => 'uploads/projects/aswenna_1.jpg', 'caption' => 'Interactive Student Teamwork & Mindfulness Workshop'],
                    ['id' => 'aswenna_img_2', 'url' => 'uploads/projects/aswenna_2.jpg', 'caption' => 'Outdoor Community & Parent-Teacher Awareness Gathering']
                ]
            ],
            [
                'id' => 'sarana',
                'number' => '04',
                'name_en' => 'Sarana',
                'subtitle_en' => 'Bringing Comfort to All Seeking Relief',
                'category' => 'Humanitarian Relief & Social Welfare',
                'icon' => 'heart-handshake',
                'color' => 'rose',
                'summary' => 'Extending compassionate relief to individuals with special needs, Thalassemia patients, elders’ homes, orphanages, rural schools, hospitals, and families in severe distress.',
                'objectives' => [
                    'Launching empowerment and welfare programs to uplift individuals with special needs and various physical disabilities.',
                    'Providing medical and welfare relief for Thalassemia patients while campaigning for Thalassemia prevention.',
                    'Delivering essential aid and support to elders’ homes, children’s homes, and schools and hospitals in remote, underprivileged areas.',
                    'Providing relief and counseling support to impoverished families suffering from severe mental and emotional distress.',
                    'Offering compassionate rehabilitation and relief to destitute individuals living on the streets.'
                ],
                'images' => [
                    ['id' => 'sarana_img_1', 'url' => 'uploads/projects/sarana_1.jpg', 'caption' => 'Community Welfare & Relief Gathering'],
                    ['id' => 'sarana_img_2', 'url' => 'uploads/projects/sarana_2.jpg', 'caption' => 'Blood Donation & Medical Support Camp'],
                    ['id' => 'sarana_img_3', 'url' => 'uploads/projects/sarana_3.jpg', 'caption' => 'Distributing Dry Rations & Essential Aid to Families'],
                    ['id' => 'sarana_img_4', 'url' => 'uploads/projects/sarana_4.jpg', 'caption' => 'Compassionate Outreach for Vulnerable Citizens']
                ]
            ],
            [
                'id' => 'diriya',
                'number' => '05',
                'name_en' => 'Diriya',
                'subtitle_en' => 'Rising Up from Life’s Challenges',
                'category' => 'Economic Empowerment & Livelihoods',
                'icon' => 'trending-up',
                'color' => 'blue',
                'summary' => 'Empowering livelihoods through home gardening, organic compost enterprises, fair-trade farming, micro-finance & business mentorship, vocational/language skills, and financial literacy.',
                'objectives' => [
                    'Educating households and communities on sustainable home gardening.',
                    'Training individuals in organic compost production and establishing market linkages for their products.',
                    'Educating farmers on modern agricultural technology and creating fair-price market environments for their harvests.',
                    'Providing financial capital and continuous advisory support for self-employment and small business growth.',
                    'Delivering vocational training and foreign language education to prepare youth and adults for local and international employment.',
                    'Educating society on financial management, disciplined savings, and wise investment.',
                    'Raising public awareness on online financial scams and other fraudulent schemes.',
                    'Training citizens in managing personal assets, time, and human resources while discovering ethical secondary income streams.'
                ],
                'images' => [
                    ['id' => 'diriya_img_1', 'url' => 'uploads/projects/diriya_1.jpg', 'caption' => 'Practical Vocational & Culinary Skills Training'],
                    ['id' => 'diriya_img_2', 'url' => 'uploads/projects/diriya_2.jpg', 'caption' => 'Entrepreneurship & Financial Literacy Workshop'],
                    ['id' => 'diriya_img_3', 'url' => 'uploads/projects/diriya_3.jpg', 'caption' => 'Village Home Gardening & Agricultural Empowerment'],
                    ['id' => 'diriya_img_4', 'url' => 'uploads/projects/diriya_4.jpg', 'caption' => 'Community Micro-Enterprise Mentorship Session']
                ]
            ],
            [
                'id' => 'suwaya',
                'number' => '06',
                'name_en' => 'Suwaya',
                'subtitle_en' => 'Spiritual Steps to Soothe Burning Minds',
                'category' => 'Spiritual Healing & Inner Peace',
                'icon' => 'sparkles',
                'color' => 'purple',
                'summary' => 'Promoting mindfulness, authentic spiritual teachings, interfaith harmony, digital spiritual outreach, and true generosity that heals both giver and society.',
                'objectives' => [
                    'Training children, youth, and adults alike in mindful and wise daily living.',
                    'Sharing pathways to inner peace and mental cultivation found across authentic spiritual teachings.',
                    'Educating society about anti-social actions committed in the name of religion that contradict core spiritual teachings.',
                    'Raising awareness on how religious teachings are sometimes misused or commercialized within certain programs.',
                    'Helping communities recognize and correct unintentional misapplications of spiritual teachings caused by lack of awareness.',
                    'Producing and broadcasting authentic spiritual and mindfulness video messages through social media platforms.',
                    'Educating the public on how genuine generosity brings spiritual peace and drives meaningful social transformation.'
                ],
                'images' => [
                    ['id' => 'suwaya_img_1', 'url' => 'uploads/projects/suwaya_1.jpg', 'caption' => 'Mindfulness & Spiritual Healing Session at the Center'],
                    ['id' => 'suwaya_img_2', 'url' => 'uploads/projects/suwaya_2.jpg', 'caption' => 'Youth Mindfulness & Inner Peace Discussion']
                ]
            ],
            [
                'id' => 'randahadiya',
                'number' => '07',
                'name_en' => 'Ran Dahadiya',
                'subtitle_en' => 'A Tribute to True Sacrifice & Dedication',
                'category' => 'Community Recognition & Honors',
                'icon' => 'award',
                'color' => 'yellow',
                'summary' => 'Honoring unsung heroes of society—selfless social workers, resilient parents, compassionate guardians of orphaned children, self-made scholars, and ethical entrepreneurs.',
                'objectives' => [
                    'Honoring individuals who have rendered sincere, priceless service to the betterment of society.',
                    'Recognizing resilient parents who raised their children to achieve noble lives despite severe economic hardships.',
                    'Appreciating compassionate guardians who cared for, nourished, and built bright futures for children who lost their parents.',
                    'Celebrating determined individuals who overcame extreme poverty—with or without parental support—to excel in education and life.',
                    'Honoring ethical entrepreneurs who started from humble beginnings and built successful businesses through honesty and fairness.'
                ],
                'images' => [
                    ['id' => 'randahadiya_img_1', 'url' => 'uploads/projects/randahadiya_1.jpg', 'caption' => 'Presenting Support & Appreciation to Dedicated Citizens'],
                    ['id' => 'randahadiya_img_2', 'url' => 'uploads/projects/randahadiya_2.jpg', 'caption' => 'Ran Dahadiya Community Recognition Ceremony'],
                    ['id' => 'randahadiya_img_3', 'url' => 'uploads/projects/randahadiya_3.jpg', 'caption' => 'Honoring Parents & Elders for Lifelong Sacrifice'],
                    ['id' => 'randahadiya_img_4', 'url' => 'uploads/projects/randahadiya_4.jpg', 'caption' => 'Joyful Youth Unity & Community Celebration']
                ]
            ]
        ],
        'custom_gallery' => []
    ];
}

function load_site_data() {
    if (!file_exists(DATA_FILE)) {
        $default = get_default_site_data();
        save_site_data($default);
        return $default;
    }
    $content = file_get_contents(DATA_FILE);
    $data = json_decode($content, true);
    if (!$data) {
        $default = get_default_site_data();
        save_site_data($default);
        return $default;
    }
    if (!isset($data['organization']['hero_title'])) {
        $data['organization']['hero_title'] = 'Healing Minds, Protecting Nature & Uplifting Lives.';
    }
    return $data;
}

function save_site_data($data) {
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function load_submissions() {
    if (!file_exists(SUBMISSIONS_FILE)) {
        file_put_contents(SUBMISSIONS_FILE, json_encode([], JSON_PRETTY_PRINT));
        return [];
    }
    $data = json_decode(file_get_contents(SUBMISSIONS_FILE), true);
    return is_array($data) ? $data : [];
}

function save_submission($entry) {
    $submissions = load_submissions();
    array_unshift($submissions, $entry);
    file_put_contents(SUBMISSIONS_FILE, json_encode($submissions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function load_volunteers() {
    if (!file_exists(VOLUNTEERS_FILE)) {
        file_put_contents(VOLUNTEERS_FILE, json_encode([], JSON_PRETTY_PRINT));
        return [];
    }
    $data = json_decode(file_get_contents(VOLUNTEERS_FILE), true);
    return is_array($data) ? $data : [];
}

function save_volunteer($entry) {
    $volunteers = load_volunteers();
    array_unshift($volunteers, $entry);
    file_put_contents(VOLUNTEERS_FILE, json_encode($volunteers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function is_admin() {
    return isset($_SESSION['arogya_admin']) && $_SESSION['arogya_admin'] === true;
}
