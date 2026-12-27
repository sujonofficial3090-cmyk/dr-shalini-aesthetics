<?php
/**
 * Authentic content sourced from Dr. Shalini Salim's existing website (drshaliniaesthetics.com)
 * Mapped cleanly for WordPress Custom Post Types & native fields.
 */

$site = [
    'name'        => 'Dr. Shalini Salim',
    'brand'       => 'Dr. Shalini Aesthetics',
    'tagline'     => 'MBBS, MS, M.Ch. (Plastic & Reconstructive Surgery) · Specialist Plastic Surgeon',
    'domain'      => 'drshaliniaesthetics.com',
    'phone'       => '+971 52 117 7409',
    'phone_alt'   => '800 888882 · +971 4 5864074',
    'whatsapp'    => '971521177409',
    'whatsapp_msg'=> 'Hello Dr. Shalini Salim’s team, I would like to book a private consultation at Quttainah Specialized Hospital.',
    'email'       => 'info@drshaliniaesthetics.com',
    'address'     => 'Quttainah Specialized Hospital - Al Wasl Rd - Umm Suqeim 3, Dubai, UAE',
    'hours'       => 'Monday – Saturday · 9:00 AM – 6:30 PM',
    'license'     => 'DHA-Licensed Specialist Plastic & Reconstructive Surgeon · ISAPS · IAAPS · EMA',
    'google_maps' => 'https://www.google.com/maps/search/?api=1&query=Dr.+Shalini+Salim+Quttainah+Specialized+Hospital+Dubai',
    'socials'     => [
        'instagram' => 'https://www.instagram.com/drshalinisalimaestheticsurgeon/',
        'tiktok'    => 'https://www.tiktok.com/@dr.shalini_salim',
        'youtube'   => 'https://www.youtube.com/channel/UCh8EuuPnwwPVLkL0sYZb5NA',
        'facebook'  => 'https://www.facebook.com/profile.php?id=61560577274463',
    ],
];

function wa_link(string $custom_text = ''): string {
    global $site;
    $msg = $custom_text ?: $site['whatsapp_msg'];
    return 'https://wa.me/' . $site['whatsapp'] . '?text=' . rawurlencode($msg);
}

$procedures = [
    'breast-augmentation' => [
        'slug'        => 'breast-augmentation',
        'category'    => 'Breast Surgery',
        'image'       => '/assets/real/Breast_Surgery-1024x582.png',
        'title'       => 'Breast Augmentation',
        'subtitle'    => 'Balanced, natural-feeling volume and feminine upper-pole contour using Sientra® implants or autologous fat grafting.',
        'duration'    => '1.5 – 2.5 Hours',
        'anesthesia'  => 'General Anesthesia',
        'downtime'    => '5 – 7 Days',
        'setting'     => 'Quttainah Specialized Hospital',
        'overview'    => 'Dr. Shalini Salim tailors every breast augmentation to your chest wall anatomy, tissue elasticity, and aesthetic goals—using premier Sientra® implants designed to hold their shape while maintaining a remarkably soft, natural feel.',
        'candidacy'   => [
            'Post-pregnancy or weight-loss upper-pole volume loss',
            'Natural breast asymmetry or underdeveloped contour',
            'Patients seeking proportionate enhancement rather than an artificial profile'
        ],
        'approach'    => [
            'Meticulous pocket selection tailored to your frame and lifestyle',
            'Minimal-scar inframammary or periareolar placement',
            'Comprehensive post-operative care and follow-up at Quttainah Specialized Hospital'
        ],
        'recovery'    => [
            ['Days 1–3', 'Supportive surgical bra worn; gentle walking encouraged from day one.'],
            ['Days 5–7', 'Return to desk work and light daily activities.'],
            ['Weeks 4–6', 'Gradual return to full exercise as implants settle naturally.']
        ],
        'faqs'        => [
            ['Which implants does Dr. Shalini use?', 'Dr. Shalini offers leading FDA-cleared cohesive gel implants including Sientra®, selected for softness, durability, and natural contour.'],
            ['Is my consultation and care private?', 'Yes. Dr. Shalini Salim provides personalized, compassionate care with full confidentiality throughout your journey.']
        ]
    ],
    'breast-lift-or-mastopexy' => [
        'slug'        => 'breast-lift-or-mastopexy',
        'category'    => 'Breast Surgery',
        'image'       => '/assets/real/Breast_Surgery-1024x582.png',
        'title'       => 'Breast Lift (Mastopexy) & Reduction',
        'subtitle'    => 'Elevate, reshape, or lighten the breasts for youthful symmetry, comfort, and refined proportion.',
        'duration'    => '2 – 3 Hours',
        'anesthesia'  => 'General Anesthesia',
        'downtime'    => '7 – 10 Days',
        'setting'     => 'Quttainah Specialized Hospital',
        'overview'    => 'Whether restoring youthful elevation after nursing (mastopexy) or relieving physical shoulder and back strain (breast reduction), Dr. Shalini reshapes breast tissue into a supportive, lifted contour with carefully concealed incisions.',
        'candidacy'   => [
            'Breast ptosis (sagging) or downward-pointing nipples',
            'Physical discomfort from overly heavy breasts',
            'Option to combine lift with subtle implant volume (augmentation mastopexy)'
        ],
        'approach'    => [
            'Internal parenchymal shaping for long-lasting upper-pole support',
            'Precision layered closure for refined scar maturation',
            'Bespoke sizing aligned with your torso proportions'
        ],
        'recovery'    => [
            ['Week 1', 'Rest at home with supportive compression bra and scheduled clinic check-up.'],
            ['Week 2', 'Return to office routines; incision care protocol begins.'],
            ['Week 6', 'Resume full upper-body workouts and fitted swimwear.']
        ],
        'faqs'        => [
            ['Can a breast lift be done without implants?', 'Yes. A mastopexy reshapes your own natural breast tissue without implants, or can be paired with fat transfer or an implant if extra fullness is desired.']
        ]
    ],
    'abdominoplasty-tummy-tuck' => [
        'slug'        => 'abdominoplasty-tummy-tuck',
        'category'    => 'Body Surgery',
        'image'       => '/assets/real/Body_Surgery-762x1024.png',
        'title'       => 'Abdominoplasty (Tummy Tuck)',
        'subtitle'    => 'Restore a flat, toned abdominal core with muscle repair, excess skin removal, and low-bikini scar placement.',
        'duration'    => '2.5 – 4 Hours',
        'anesthesia'  => 'General Anesthesia',
        'downtime'    => '10 – 14 Days',
        'setting'     => 'Quttainah Specialized Hospital',
        'overview'    => 'Abdominoplasty repairs stretched abdominal muscles (diastasis recti) and removes lax lower-abdominal skin that diet and exercise cannot tighten—frequently paired with liposuction or Renuvion® J-Plasma for complete waistline sculpting.',
        'candidacy'   => [
            'Post-pregnancy abdominal laxity or separated rectus muscles',
            'Excess lower abdominal skin following significant weight loss',
            'Patients at a stable weight seeking a sculpted, confident midsection'
        ],
        'approach'    => [
            'Internal abdominal wall plication for a firmer, narrower waist',
            'Low-placed incision concealed beneath undergarments and swimwear',
            'Natural-looking umbilicoplasty and structured scar management'
        ],
        'recovery'    => [
            ['Days 1–3', 'Hospital recovery and gentle assisted walking; compression garment fitted.'],
            ['Weeks 1–2', 'Gradual upright posture and return to light desk work.'],
            ['Week 6', 'Clearance for core exercise and full physical activity.']
        ],
        'faqs'        => [
            ['What is the difference between liposuction and a tummy tuck?', 'Liposuction removes stubborn fat pockets when skin elasticity is good, whereas a tummy tuck also removes loose skin and tightens separated abdominal muscles.']
        ]
    ],
    'liposuction-body-contouring' => [
        'slug'        => 'liposuction-body-contouring',
        'category'    => 'Body Surgery',
        'image'       => '/assets/real/Body_Surgery-762x1024.png',
        'title'       => 'VASER Liposuction & Body Contouring',
        'subtitle'    => 'High-definition 360° sculpting using VASER® Ultrasonic, MicroAire® PAL, and Renuvion® J-Plasma skin tightening.',
        'duration'    => '2 – 3.5 Hours',
        'anesthesia'  => 'General or Sedation',
        'downtime'    => '5 – 7 Days',
        'setting'     => 'Quttainah Specialized Hospital',
        'overview'    => 'Combining VASER® ultrasound-assisted liposuction, MicroAire® power-assisted sculpting, and FDA-cleared Renuvion® J-Plasma tissue contraction, Dr. Shalini refines stubborn fat around the abdomen, flanks, back, arms, and submental chin while promoting smooth skin retraction.',
        'candidacy'   => [
            'Localized fat deposits resistant to nutrition and exercise',
            'Desire for refined waist, back, arm, or double-chin definition',
            'Option for autologous fat transfer to the face, breasts, or hips'
        ],
        'approach'    => [
            'Micro-entry points concealed in natural body creases',
            'Selective ultrasonic emulsification for smoother contours and less bruising',
            'Structured compression and lymphatic recovery guidance'
        ],
        'recovery'    => [
            ['Days 1–4', 'Compression garment worn continuously; light walking encouraged.'],
            ['Week 1', 'Return to work and routine daily errands.'],
            ['Weeks 6–12', 'Final sculpted definition settles as swelling resolves.']
        ],
        'faqs'        => [
            ['Why combine VASER with Renuvion J-Plasma?', 'VASER gently liquefies stubborn fat, while Renuvion J-Plasma contracts subcutaneous tissue to enhance skin firmness after fat removal.']
        ]
    ],
    'blepharoplasty' => [
        'slug'        => 'blepharoplasty',
        'category'    => 'Facial Surgery',
        'image'       => '/assets/real/Facial_Surgery-1024x582.png',
        'title'       => 'Blepharoplasty (Eyelid Surgery)',
        'subtitle'    => 'Refresh tired, hooded eyelids and under-eye fullness with delicate precision and hidden crease incisions.',
        'duration'    => '1 – 1.5 Hours',
        'anesthesia'  => 'Local + Sedation or General',
        'downtime'    => '5 – 7 Days',
        'setting'     => 'Quttainah Specialized Hospital',
        'overview'    => 'Upper and lower blepharoplasty removes excess eyelid skin and repositions under-eye fat pads to restore an alert, rested expression while preserving your natural eye shape.',
        'candidacy'   => [
            'Hooded upper eyelids creating a heavy or fatigued look',
            'Under-eye puffiness or bags',
            'Patients seeking impactful facial rejuvenation with minimal downtime'
        ],
        'approach'    => [
            'Upper incision hidden within the natural eyelid crease',
            'Conservative fat sculpting to avoid a hollowed appearance',
            'Fine suture removal at day 5–7'
        ],
        'recovery'    => [
            ['Days 1–3', 'Cool compresses and elevated rest keep swelling mild.'],
            ['Day 5–7', 'Sutures removed; resume social routines comfortably.']
        ],
        'faqs'        => [
            ['Will my natural eye shape stay the same?', 'Yes. Dr. Shalini preserves your natural eye anatomy while removing excess heaviness.']
        ]
    ],
    'facial-rejuvenation' => [
        'slug'        => 'facial-rejuvenation',
        'category'    => 'Non-Surgical',
        'image'       => '/assets/real/Facial_Surgery-1024x582.png',
        'title'       => 'Facial Rejuvenation & Non-Surgical Aesthetics',
        'subtitle'    => 'Dermal fillers, neurotoxin injections, thread lifts, Endolift, and body fillers tailored for subtle harmony.',
        'duration'    => '30 – 60 Minutes',
        'anesthesia'  => 'Topical Numbing',
        'downtime'    => '0 – 2 Days',
        'setting'     => 'Quttainah Specialized Hospital Clinic',
        'overview'    => 'For patients seeking non-surgical refinement, Dr. Shalini performs customized facial rejuvenation including dermal fillers, neurotoxins, thread lifts, Endolift laser contouring, and body fillers—always guided by anatomical balance.',
        'candidacy'   => [
            'Early skin laxity, fine lines, or subtle volume loss',
            'Patients wishing to refresh contours with zero surgical downtime',
            'Maintenance following facial or body surgery'
        ],
        'approach'    => [
            'Doctor-administered treatments using premium FDA-approved products',
            'Conservative, layered dosing for natural facial movement',
            'Holistic long-term skin and aging plan'
        ],
        'recovery'    => [
            ['Same Day', 'Return immediately to normal daily activities; mild redness settles within hours.'],
            ['Week 1–2', 'Optimal integration and refreshed contour visible.']
        ],
        'faqs'        => [
            ['Are all injectables performed by Dr. Shalini?', 'Yes. Every injectable, thread lift, and Endolift session is personally performed by Dr. Shalini Salim.']
        ]
    ]
];

$testimonials = [
    [
        'name' => 'Johanna Andersson',
        'time' => '6 months ago',
        'text' => 'Dr Shalini is an incredible skilled surgeon. Her calm energy makes you feel so safe and seen. Not once was I ever nervous before or after my procedure. Her after - care is great, always respond and available if needed. My results are beyond expectations, and I\'m very happy I chose her as my surgeon. You\'re definitely in safe hands with her.'
    ],
    [
        'name' => 'Hassa Alali',
        'time' => '6 months ago',
        'text' => 'Dr Shalini is so supportive and friendly and her surgeries are really good . I did breast augmentation and 360 liposuction recovery was very smooth and easy no pain after surgery very supportive staff and Dr .'
    ],
    [
        'name' => 'youssra karam',
        'time' => '6 months ago',
        'text' => 'Dr Shalini is an amazing plastic surgeon I love the results of my procedure so far and feel very satisfied with her incredible work Thank you Doctor'
    ],
    [
        'name' => 'Niran A',
        'time' => '2 years ago',
        'text' => 'An exceptional physician, an exceptional human being, and an exceptional friend. The results of my tummy tuck attest to the excellence of her expertise. Dear, I am grateful for what you\'ve done.'
    ],
    [
        'name' => 'Majd',
        'time' => '2 years ago',
        'text' => 'I would like to express my deepest gratitude for the outstanding professional service provided by Dr. Shalini, utilization of top-notch materials, and exceptional care that you provided during my recent medical treatment. Dr. Shalini\'s expertise in plastic surgeon field is nothing short of remarkable.'
    ],
    [
        'name' => 'Komal Raja',
        'time' => '3 years ago',
        'text' => 'Highly skilled surgeon doctor for tummy tuck procedure. She has excellent results and provides a great after care too which is very important. Highly recommend her for all your aesthetic surgeries.'
    ]
];

$team = [
    [
        'name'  => 'Dr. Shalini Salim',
        'role'  => 'MBBS, MS, M.Ch. (Plastic & Reconstructive Surgery)',
        'creds' => 'DHA-Licensed Specialist Plastic Surgeon · University Gold Medalist · ISAPS, IAAPS, EMA',
        'bio'   => 'Trained at Stanley Medical College (University Gold Medalist) with advanced aesthetic fellowships in India and Dubai, Dr. Shalini is known for her meticulous surgical technique, natural-looking outcomes, and warm, patient-first care at Quttainah Specialized Hospital.',
        'image' => '/assets/real/About-Us.png'
    ],
    [
        'name'  => 'Dedicated Female Anesthesia & OR Team',
        'role'  => 'All-Female Surgical & Perioperative Support',
        'creds' => 'Quttainah Specialized Hospital · Al Wasl Rd, Dubai',
        'bio'   => 'Supported by an attentive female clinical team, Dr. Shalini ensures utmost privacy, confidentiality, and calm reassurance from pre-operative preparation through your operating suite experience.',
        'image' => '/assets/images/female-care-team.jpg'
    ],
    [
        'name'  => 'Post-Operative Nursing & Recovery Care',
        'role'  => 'Guided Healing & Scar Management',
        'creds' => 'Direct Aftercare & WhatsApp Follow-Up',
        'bio'   => 'Our nursing and recovery specialists guide you through dressing changes, lymphatic recovery, and structured scar care so you feel supported at every milestone.',
        'image' => '/assets/images/editorial-ritual.jpg'
    ],
    [
        'name'  => 'Patient Concierge & Consultation Desk',
        'role'  => 'Private Scheduling & Hospital Coordination',
        'creds' => '+971 52 117 7409 · info@drshaliniaesthetics.com',
        'bio'   => 'Coordinates discreet appointments, pre-operative assessments, and direct WhatsApp communication for both Dubai residents and international patients.',
        'image' => '/assets/images/hero-sanctuary.jpg'
    ]
];

$gallery_cases = [
    [
        'id'        => 'case-01',
        'category'  => 'Facial Aesthetics',
        'procedure' => 'Double Chin Liposuction',
        'slug'      => 'liposuction-body-contouring',
        'patient'   => 'Actual Patient Case · Dr. Shalini Salim',
        'notes'     => 'Submental liposuction refining the jawline and neck profile with natural skin retraction.',
        'before_img'=> '/assets/real/14-DoubleChinLipo-Before.jpg',
        'after_img' => '/assets/real/14-DoubleChinLipo-After.jpg'
    ],
    [
        'id'        => 'case-02',
        'category'  => 'Facial Aesthetics',
        'procedure' => 'Bilateral Upper Blepharoplasty',
        'slug'      => 'blepharoplasty',
        'patient'   => 'Actual Patient Case · Dr. Shalini Salim',
        'notes'     => 'Upper eyelid hooding correction restoring a bright, rested look with hidden crease incisions.',
        'before_img'=> '/assets/real/49-BilateralUpperBlepharoplasty-Before.jpg',
        'after_img' => '/assets/real/49-BilateralUpperBlepharoplasty-After.jpg'
    ],
    [
        'id'        => 'case-03',
        'category'  => 'Breast Surgery',
        'procedure' => 'Breast Augmentation',
        'slug'      => 'breast-augmentation',
        'patient'   => 'Actual Patient Case · Dr. Shalini Salim',
        'notes'     => 'Natural upper-pole fullness and balanced symmetry tailored to the patient’s frame.',
        'before_img'=> '/assets/real/5-Breast-Augmentation-Before.jpg',
        'after_img' => '/assets/real/5-Breast-Augmentation-After.jpg'
    ],
    [
        'id'        => 'case-04',
        'category'  => 'Breast Surgery',
        'procedure' => 'Augmentation Mastopexy (Lift)',
        'slug'      => 'breast-lift-or-mastopexy',
        'patient'   => 'Actual Patient Case · Dr. Shalini Salim',
        'notes'     => 'Combined breast lift and volume restoration for elevated, youthful contour.',
        'before_img'=> '/assets/real/47-AugmentationMastopexy-Before.jpg',
        'after_img' => '/assets/real/47-AugmentationMastopexy-After.jpg'
    ],
    [
        'id'        => 'case-05',
        'category'  => 'Body Contouring',
        'procedure' => 'Abdominoplasty (Tummy Tuck)',
        'slug'      => 'abdominoplasty-tummy-tuck',
        'patient'   => 'Actual Patient Case · Dr. Shalini Salim',
        'notes'     => 'Abdominal muscle repair and lower skin removal with low-placed concealed incision.',
        'before_img'=> '/assets/real/12-TummyTuck-Before.jpg',
        'after_img' => '/assets/real/12-TummyTuck-After.jpg'
    ],
    [
        'id'        => 'case-06',
        'category'  => 'Body Contouring',
        'procedure' => '360° Body Contouring',
        'slug'      => 'liposuction-body-contouring',
        'patient'   => 'Actual Patient Case · Dr. Shalini Salim',
        'notes'     => 'VASER liposculpture sculpting smooth waistline and back proportions.',
        'before_img'=> '/assets/real/2-Body-Contouring-Before.jpg',
        'after_img' => '/assets/real/2-Body-Contouring-After.jpg'
    ]
];

$blog_posts = [
    ['title' => 'How to Prepare for Plastic Surgery: A Patient’s Guide Before Surgery', 'cat' => 'Patient Guide', 'date' => 'Dec 2026', 'read' => '5 min read', 'image' => '/assets/real/Homepage-Hero-v3.jpg', 'excerpt' => 'Tests, medications, smoking, weight, home recovery and the day before surgery, in one practical guide.'],
    ['title' => 'Scars After Plastic Surgery: What Affects Healing and How Are Scars Managed?', 'cat' => 'Recovery', 'date' => 'Dec 2026', 'read' => '5 min read', 'image' => '/assets/images/editorial-ritual.jpg', 'excerpt' => 'Why do scars form after plastic surgery? Learn what affects healing, the main scar types, and how scars are managed.'],
    ['title' => 'How Long Do Plastic Surgery Results Last? What Patients Should Know', 'cat' => 'Patient Guide', 'date' => 'Dec 2026', 'read' => '5 min read', 'image' => '/assets/real/Facial_Surgery-1024x582.png', 'excerpt' => 'Learn what affects longevity, from ageing and weight to sun exposure, and how to protect your result.'],
    ['title' => 'What Should You Ask Your Plastic Surgeon Before Having Surgery?', 'cat' => 'Patient Guide', 'date' => 'Dec 2026', 'read' => '4 min read', 'image' => '/assets/images/female-care-team.jpg', 'excerpt' => 'A practical checklist of questions about your surgeon, the facility, risks, recovery and results.'],
    ['title' => 'Renuvion J-Plasma in Dubai: What Patients Should Know About Skin Tightening and Body Contouring', 'cat' => 'Body Contouring', 'date' => 'Nov 2026', 'read' => '6 min read', 'image' => '/assets/real/Body_Surgery-762x1024.png', 'excerpt' => 'Learn how Renuvion J-Plasma works, who may be suitable, and the risks and limits to discuss.'],
    ['title' => 'Blepharoplasty in Dubai: How Eyelid Surgery Works and Who Is a Suitable Candidate?', 'cat' => 'Facial Aesthetics', 'date' => 'Nov 2026', 'read' => '5 min read', 'image' => '/assets/real/Facial_Surgery-1024x582.png', 'excerpt' => 'Learn how eyelid surgery works, who may be a suitable candidate, and what recovery involves.'],
    ['title' => 'VASER Liposuction in Dubai: How It Works, Benefits, Recovery and What to Expect', 'cat' => 'Body Contouring', 'date' => 'Oct 2026', 'read' => '6 min read', 'image' => '/assets/real/Body_Surgery-762x1024.png', 'excerpt' => 'How ultrasound-assisted liposuction works, who may be suitable, and what recovery involves.'],
    ['title' => 'Breast Reduction in Dubai: Who Is It For and What Can You Expect?', 'cat' => 'Breast Surgery', 'date' => 'Oct 2026', 'read' => '5 min read', 'image' => '/assets/real/Breast_Surgery-1024x582.png', 'excerpt' => 'Learn who may be a suitable candidate, how the procedure works, and what recovery involves.'],
    ['title' => 'Breast Augmentation in Dubai: What to Know Before Surgery', 'cat' => 'Breast Surgery', 'date' => 'Oct 2026', 'read' => '5 min read', 'image' => '/assets/real/Breast_Surgery-1024x582.png', 'excerpt' => 'Essential pre-operative guidance for patients considering breast augmentation in Dubai.'],
    ['title' => 'Plastic Surgery Myths vs Facts: Common Misconceptions Explained by a Plastic Surgeon', 'cat' => 'Patient Guide', 'date' => 'Sep 2026', 'read' => '5 min read', 'image' => '/assets/images/hero-sanctuary.jpg', 'excerpt' => 'Evidence-based clarity on common misconceptions surrounding aesthetic and reconstructive surgery.'],
    ['title' => 'Plastic Surgery Recovery Timeline: What to Expect After Your Procedure', 'cat' => 'Recovery', 'date' => 'Aug 2026', 'read' => '5 min read', 'image' => '/assets/images/editorial-ritual.jpg', 'excerpt' => 'Week-by-week milestones for swelling, mobility, and returning to daily life safely.'],
    ['title' => 'Liposuction vs Tummy Tuck: Which Procedure Is Right', 'cat' => 'Body Contouring', 'date' => 'Aug 2026', 'read' => '5 min read', 'image' => '/assets/real/Body_Surgery-762x1024.png', 'excerpt' => 'Comparing fat sculpting vs skin & abdominal muscle repair to help you choose the right approach.'],
    ['title' => 'How to Choose the Right Plastic Surgeon in Dubai: A Patient’s Guide', 'cat' => 'Patient Guide', 'date' => 'Aug 2026', 'read' => '5 min read', 'image' => '/assets/real/About-Us.png', 'excerpt' => 'Key credentials, hospital standards, and consultation questions to verify before surgery.'],
    ['title' => 'Renuvion J Plasma', 'cat' => 'Body Contouring', 'date' => 'Jul 2024', 'read' => '3 min read', 'image' => '/assets/real/Body_Surgery-762x1024.png', 'excerpt' => 'The FDA-cleared technology used after liposuction for contracting subcutaneous tissue.'],
    ['title' => 'What is Vaser Ultrasonic System?', 'cat' => 'Body Contouring', 'date' => 'Jun 2024', 'read' => '3 min read', 'image' => '/assets/real/Body_Surgery-762x1024.png', 'excerpt' => 'How ultrasonic energy selectively targets fat cells while preserving surrounding tissues.'],
    ['title' => 'What is MicroAire?', 'cat' => 'Body Contouring', 'date' => 'Apr 2024', 'read' => '3 min read', 'image' => '/assets/images/hero-sanctuary.jpg', 'excerpt' => 'Power-assisted liposuction handpiece trusted for precision sculpting and gentler recovery.'],
    ['title' => 'Sientra Implants', 'cat' => 'Breast Surgery', 'date' => 'Apr 2024', 'read' => '3 min read', 'image' => '/assets/real/Breast_Surgery-1024x582.png', 'excerpt' => 'Designed to hold their shape while maintaining a remarkably soft, natural feel.'],
];
