<?php
include 'config/db.php';
include 'includes/props.php';

/* ---------- Helpers ---------- */

// "uploads/a.png, uploads/b.png" ya JSON array -> sab images ki list
function detail_images($img) {
    $img = trim((string)$img);
    $list = [];
    if ($img !== '' && $img[0] === '[') {
        $arr = json_decode($img, true);
        if (is_array($arr)) $list = $arr;
    } elseif ($img !== '') {
        $list = explode(',', $img);
    }
    $out = [];
    foreach ($list as $i) {
        $i = trim((string)$i);
        if ($i !== '') $out[] = prop_image($i);
    }
    return $out ?: [prop_image('')];
}

function amenity_icon($name) {
    $n = strtolower($name);
    $map = [
        'parking' => ['fa-car', 'text-amber-500'],
        'pool'    => ['fa-water-ladder', 'text-blue-500'],
        'gym'     => ['fa-dumbbell', 'text-purple-500'],
        'secur'   => ['fa-shield-halved', 'text-emerald-500'],
        'cctv'    => ['fa-video', 'text-emerald-500'],
        'park'    => ['fa-tree', 'text-emerald-600'],
        'garden'  => ['fa-tree', 'text-emerald-600'],
        'green'   => ['fa-tree', 'text-emerald-600'],
        'power'   => ['fa-bolt', 'text-yellow-500'],
        'backup'  => ['fa-bolt', 'text-yellow-500'],
        'kid'     => ['fa-child', 'text-pink-500'],
        'play'    => ['fa-child', 'text-pink-500'],
        'road'    => ['fa-road', 'text-indigo-500'],
        'shop'    => ['fa-store', 'text-red-500'],
        'market'  => ['fa-store', 'text-red-500'],
        'wifi'    => ['fa-wifi', 'text-blue-600'],
        'internet'=> ['fa-wifi', 'text-blue-600'],
        'water'   => ['fa-faucet-drip', 'text-sky-500'],
        'lift'    => ['fa-elevator', 'text-gray-500'],
        'elevator'=> ['fa-elevator', 'text-gray-500'],
    ];
    foreach ($map as $key => $v) {
        if (strpos($n, $key) !== false) return $v;
    }
    return ['fa-circle-check', 'text-emerald-600'];
}

/* ---------- Property fetch (listings ya properties) ---------- */

$id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$src = $_GET['src'] ?? '';

$detail_errors = [];
function fetch_detail($conn, $table, $id) {
    global $detail_errors;
    $owner = ($table === 'listings') ? 'user_id' : 'client_id';
    $sql = "SELECT p.*, p.$owner AS owner_id,
                   u.name AS broker_name, u.phone AS broker_phone, u.email AS broker_email
            FROM `$table` p
            LEFT JOIN users u ON p.$owner = u.id
            WHERE p.id = " . (int)$id . " AND p.status IN ('approved','active')
            LIMIT 1";
    try {
        $res = mysqli_query($conn, $sql);
        if (!$res) {
            $detail_errors[] = "$table: " . mysqli_error($conn);
            return null;
        }
        if (mysqli_num_rows($res) > 0) {
            return normalize_prop(mysqli_fetch_assoc($res), $table);
        }
    } catch (Throwable $e) {
        $detail_errors[] = "$table: " . $e->getMessage();
    }
    return null;
}

$property = null;
if ($id > 0) {
    if ($src === 'properties') {
        $property = fetch_detail($conn, 'properties', $id);
    } elseif ($src === 'listings') {
        $property = fetch_detail($conn, 'listings', $id);
    } else {
        // src nahi mila toh pehle listings, fir properties
        $property = fetch_detail($conn, 'listings', $id) ?: fetch_detail($conn, 'properties', $id);
    }
}

if (!$property) {
    ?>
    <!DOCTYPE html>
    <html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property not found - Click Brick</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style></head>
    <body class="bg-white text-gray-800">
    <?php include 'includes/header.php'; ?>
    <main class="max-w-3xl mx-auto py-24 px-4 text-center">
        <h1 class="text-2xl font-black text-gray-900 mb-2">Property nahi mili</h1>
        <p class="text-sm text-gray-500 mb-6">Ye listing hat gayi hai ya abhi live nahi hai.</p>
        <?php if (!empty($detail_errors)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs p-4 rounded-lg mb-6 text-left">
                <b>DB Error (debug):</b><br><?= htmlspecialchars(implode(' | ', $detail_errors)); ?>
            </div>
        <?php endif; ?>
        <a href="search.php" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg text-sm">Saari properties dekhein</a>
    </main>
    <?php include 'includes/footer.php'; ?>
    </body></html>
    <?php
    exit;
}

$src = $property['source'];

/* ---------- Enquiry form ---------- */

$enquiry_error = '';
$enquiry_success = isset($_GET['sent']) ? 'Enquiry submitted successfully! Our expert will contact you soon.' : '';

$lead_debug = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_enquiry'])) {
    $name    = substr(trim($_POST['name'] ?? ''), 0, 100);
    $phone   = substr(trim($_POST['phone'] ?? ''), 0, 20);
    $message = substr(trim($_POST['message'] ?? ''), 0, 1000);
    $owner   = (int)($property['owner_id'] ?? 0);
    $owner   = $owner > 0 ? $owner : null;   // 0 ki jagah NULL (foreign key error se bachne ke liye)
    $sent_url = "property-detail.php?id=$id&src=" . urlencode($src) . "&sent=1#enquiry";

    if (!empty($_POST['website'])) {
        // honeypot: bot ne hidden field bhar diya, chupchaap ignore karo
        header("Location: $sent_url");
        exit;
    }

    if ($name === '' || strlen(preg_replace('/\D/', '', $phone)) < 10) {
        $enquiry_error = 'Please enter a valid name and 10 digit phone number.';
    } else {
        try {
            // leads table ke asli columns padho, sirf wahi bharo jo maujood hain
            $cols = [];
            $cr = mysqli_query($conn, "SHOW COLUMNS FROM `leads`");
            if ($cr) {
                while ($c = mysqli_fetch_assoc($cr)) $cols[] = $c['Field'];
            }
            if (!$cols) {
                throw new Exception('leads table nahi mili: ' . mysqli_error($conn));
            }

            $data = [
                'name'        => [$name,    's'],
                'phone'       => [$phone,   's'],
                'message'     => [$message, 's'],
                'property_id' => [$id,      'i'],
                'client_id'   => [$owner,   'i'],
                'source'      => [$src,     's'],
            ];

            $col_sql = [];
            $types   = '';
            $vals    = [];
            foreach ($data as $col => $pair) {
                if (in_array($col, $cols, true)) {
                    $col_sql[] = "`$col`";
                    $types    .= $pair[1];
                    $vals[]    = $pair[0];
                }
            }
            if (!in_array('name', $cols, true) || !in_array('phone', $cols, true)) {
                throw new Exception('leads table mein name/phone column nahi hai. Columns: ' . implode(', ', $cols));
            }

            $sql  = "INSERT INTO `leads` (" . implode(', ', $col_sql) . ") VALUES (" . implode(', ', array_fill(0, count($col_sql), '?')) . ")";
            $stmt = mysqli_prepare($conn, $sql);
            if (!$stmt) {
                throw new Exception('prepare failed: ' . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt, $types, ...$vals);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: $sent_url");
                exit;
            }
            $lead_debug = mysqli_stmt_error($stmt);
        } catch (Throwable $e) {
            $lead_debug = $e->getMessage();
        }
        $enquiry_error = 'Error submitting enquiry. Please try again.';
    }
}

/* ---------- Page data ---------- */

$images   = detail_images($property['image'] ?? '');
$price    = prop_num($property['price'] ?? 0);
$category = str_replace('-', ' ', $property['category'] ?: 'Plot');
$beds     = (int)($property['bedrooms'] ?? 0);
$baths    = (int)($property['bathrooms'] ?? 0);
$is_rent  = strtolower($property['listing_type']) === 'rent';

// Amenities (comma / new line / JSON)
$amenities = [];
$raw = trim((string)($property['amenities'] ?? ''));
if ($raw !== '') {
    $j = json_decode($raw, true);
    $amenities = is_array($j) ? array_filter($j, 'is_scalar') : preg_split('/[,\n|]+/', $raw);
    $amenities = array_values(array_filter(array_map('trim', array_map('strval', $amenities))));
}

// Map
$map_raw = trim((string)($property['map_location'] ?? ''));
$map_src = '';
if (stripos($map_raw, '<iframe') !== false && preg_match('/src=["\']([^"\']+)["\']/i', $map_raw, $m)) {
    $map_src = $m[1];
} elseif (preg_match('#^https?://#i', $map_raw) && stripos($map_raw, '/embed') !== false) {
    $map_src = $map_raw;
}
// Sirf Google Maps embed allow karo
if ($map_src !== '' && !preg_match('#^https://(www\.)?google\.[a-z.]+/maps#i', $map_src)) $map_src = '';
$is_url  = (bool)preg_match('#^https?://#i', $map_raw);
$map_q   = ($map_raw !== '' && !$is_url && stripos($map_raw, '<iframe') === false) ? $map_raw : $property['location'];
if ($map_src === '') $map_src = 'https://www.google.com/maps?q=' . urlencode($map_q) . '&output=embed';
$map_link = $is_url ? $map_raw : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($map_q);

// Recommended: baaki live properties (same location wali pehle)
$all_live = get_public_properties($conn, $ignore_errors);
$others = array_values(array_filter($all_live, function ($p) use ($id, $src) {
    return !($p['id'] == $id && $p['source'] === $src);
}));
usort($others, function ($a, $b) use ($property) {
    $sa = (strcasecmp($a['location'] ?? '', $property['location'] ?? '') === 0) ? 0 : 1;
    $sb = (strcasecmp($b['location'] ?? '', $property['location'] ?? '') === 0) ? 0 : 1;
    return $sa <=> $sb;
});
$recommended = array_slice($others, 0, 4);

$share_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($property['title']); ?> - Click Brick</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-800">

<?php include 'includes/header.php'; ?>

<main class="max-w-7xl mx-auto py-8 px-4 lg:px-8">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-12">

        <!-- LEFT: Images & Content -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Image Gallery -->
            <?php $img_count = count($images); ?>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="<?= $img_count > 1 ? 'md:col-span-8' : 'md:col-span-12'; ?> h-[360px] sm:h-[420px] rounded-xl bg-cover bg-center shadow-sm relative overflow-hidden"
                     style="background-image: url('<?= htmlspecialchars($images[0]); ?>');">
                    <span class="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-bold px-3 py-1 rounded-md shadow"><?= $is_rent ? 'For Rent' : 'For Sale'; ?></span>
                </div>
                <?php if ($img_count > 1): ?>
                    <div class="md:col-span-4 flex flex-col gap-4">
                        <?php foreach (array_slice($images, 1, 2) as $side_img): ?>
                            <div class="<?= $img_count > 2 ? 'h-[172px] sm:h-[202px]' : 'h-[360px] sm:h-[420px]'; ?> rounded-xl bg-cover bg-center shadow-sm"
                                 style="background-image: url('<?= htmlspecialchars($side_img); ?>');"></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Title, Location, Share & Save -->
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 border-b border-gray-100 pb-5 pt-2">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black text-gray-900"><?= htmlspecialchars($property['title']); ?></h1>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1 font-medium flex flex-wrap items-center gap-1.5">
                        <i class="fa-solid fa-location-dot text-emerald-600"></i>
                        <?= htmlspecialchars($property['location']); ?>
                        <?php if (!empty($property['size'])): ?>
                            | <span class="font-bold text-emerald-600"><?= htmlspecialchars($property['size']); ?> Sq.Ft.</span>
                        <?php endif; ?>
                    </p>
                    <p class="text-xl font-black text-blue-600 mt-2">
                        <?= $price > 0 ? '₹' . number_format($price) . ($is_rent ? ' / month' : '') : 'Price on request'; ?>
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="shareProperty()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-4 py-2 rounded-lg text-xs transition flex items-center gap-1.5 shadow-sm">
                        <i class="fa-solid fa-share-nodes"></i> <span id="share-text">Share</span>
                    </button>
                    <button type="button" id="save-btn" onclick="toggleSave()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-4 py-2 rounded-lg text-xs transition flex items-center gap-1.5 shadow-sm">
                        <i id="save-icon" class="fa-regular fa-heart text-red-500"></i> <span id="save-text">Save</span>
                    </button>
                </div>
            </div>

            <!-- Specs Badges -->
            <div class="flex flex-wrap gap-3">
                <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider">Type: <?= htmlspecialchars($category); ?></span>
                <?php if (!empty($property['size'])): ?>
                    <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider">Size: <?= htmlspecialchars($property['size']); ?> Sq.Ft.</span>
                <?php endif; ?>
                <?php if ($beds > 0): ?>
                    <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider"><i class="fa-solid fa-bed mr-1"></i><?= $beds; ?> Beds</span>
                <?php endif; ?>
                <?php if ($baths > 0): ?>
                    <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider"><i class="fa-solid fa-bath mr-1"></i><?= $baths; ?> Baths</span>
                <?php endif; ?>
                <span class="bg-emerald-50 text-emerald-700 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider">Status: Verified</span>
            </div>

            <!-- About -->
            <?php if (!empty(trim((string)($property['description'] ?? '')))): ?>
                <div class="bg-[#f1f3f5] p-6 rounded-xl shadow-sm">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3">About Site</h3>
                    <div class="text-xs text-gray-600 leading-relaxed space-y-2">
                        <?= nl2br(htmlspecialchars($property['description'])); ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Amenities (DB se) -->
            <?php if ($amenities): ?>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Amenities or Perks</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                        <?php foreach ($amenities as $am): [$icon, $color] = amenity_icon($am); ?>
                            <div class="bg-[#f1f3f5] min-h-20 p-2 rounded-lg flex flex-col items-center justify-center text-gray-600 text-xs font-semibold gap-1 text-center">
                                <i class="fa-solid <?= $icon; ?> text-base <?= $color; ?>"></i> <?= htmlspecialchars($am); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Location -->
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Location</h3>
                    <a href="<?= htmlspecialchars($map_link); ?>" target="_blank" rel="noopener" class="text-xs font-bold text-blue-600 hover:underline">Open in Google Maps <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i></a>
                </div>
                <div class="w-full h-64 rounded-xl bg-[#f1f3f5] border border-gray-200 overflow-hidden shadow-sm">
                    <iframe class="w-full h-full border-0" src="<?= htmlspecialchars($map_src); ?>" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

        </div>

        <!-- RIGHT: Enquiry Form -->
        <div id="enquiry" class="lg:col-span-4 lg:sticky lg:top-28 z-10">
            <div class="bg-[#f1f3f5] rounded-xl p-6 shadow-sm border border-gray-200/85">
                <h3 class="text-lg font-black text-gray-900 text-center mb-5">Fill The Form</h3>

                <?php if ($enquiry_success): ?>
                    <div class="bg-emerald-50 text-emerald-700 text-xs p-3 rounded-lg mb-4 font-semibold border border-emerald-200"><?= htmlspecialchars($enquiry_success); ?></div>
                <?php endif; ?>
                <?php if ($enquiry_error): ?>
                    <div class="bg-red-50 text-red-600 text-xs p-3 rounded-lg mb-4 font-semibold border border-red-200"><?= htmlspecialchars($enquiry_error); ?><?php if ($lead_debug && isset($_GET['debug'])): ?><br><span class="font-normal">DB: <?= htmlspecialchars($lead_debug); ?></span><?php endif; ?></div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-3.5">
                    <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-700 uppercase mb-1">Full Name</label>
                        <input type="text" name="name" required placeholder="Enter your name" value="<?= htmlspecialchars($_POST['name'] ?? ''); ?>" class="w-full bg-white border border-gray-200 rounded-lg p-2.5 text-xs font-semibold outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-700 uppercase mb-1">Phone Number</label>
                        <input type="tel" name="phone" required placeholder="9876543210" value="<?= htmlspecialchars($_POST['phone'] ?? ''); ?>" class="w-full bg-white border border-gray-200 rounded-lg p-2.5 text-xs font-semibold outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-700 uppercase mb-1">Message / Requirement</label>
                        <textarea name="message" rows="3" required class="w-full bg-white border border-gray-200 rounded-lg p-2.5 text-xs font-semibold outline-none focus:ring-2 focus:ring-blue-500 shadow-sm"><?= htmlspecialchars($_POST['message'] ?? 'I am interested in ' . $property['title'] . '. Please connect with me.'); ?></textarea>
                    </div>
                    <button type="submit" name="send_enquiry" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition shadow-md text-xs flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane text-xs"></i>
                        <span>Send Enquiry</span>
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- Properties You May Like (DB se) -->
    <?php if ($recommended): ?>
    <section class="mt-12 pt-8 border-t border-gray-200">
        <h3 class="text-xl font-black text-gray-900 mb-6">Properties You May Like</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($recommended as $rec): ?>
                <a href="property-detail.php?id=<?= (int)$rec['id']; ?>&src=<?= urlencode($rec['source']); ?>" class="bg-[#f1f3f5] border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group flex flex-col justify-between">
                    <div>
                        <div class="relative h-48 bg-cover bg-center" style="background-image: url('<?= htmlspecialchars($rec['img']); ?>');">
                            <span class="absolute top-3 left-3 bg-blue-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-md">Featured</span>
                        </div>
                        <div class="p-4 space-y-1.5">
                            <h4 class="text-sm font-extrabold text-gray-900 group-hover:text-blue-600 transition truncate"><?= htmlspecialchars($rec['title']); ?></h4>
                            <p class="text-xs text-gray-500 font-medium capitalize"><?= htmlspecialchars(str_replace('-', ' ', $rec['category'] ?: 'Plot')); ?></p>
                            <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i> <?= htmlspecialchars($rec['location']); ?></p>
                            <div class="flex justify-between items-center pt-3 border-t border-gray-200 mt-3 text-xs">
                                <span class="text-gray-500 font-semibold">Size: <?= htmlspecialchars($rec['size'] ?: '-'); ?> Sq.Ft.</span>
                                <?php if (prop_num($rec['price'] ?? 0) > 0): ?>
                                    <span class="font-bold text-emerald-600">₹<?= number_format(prop_num($rec['price'])); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 pt-0">
                        <span class="w-full bg-blue-600 group-hover:bg-blue-700 text-white font-bold py-2 px-3 rounded-lg transition text-center block text-xs">View Details</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

</main>

<script>
    const SHARE_URL = <?= json_encode($share_url); ?>;
    const SAVE_KEY  = <?= json_encode('saved_' . $src . '_' . $id); ?>;

    function shareProperty() {
        const label = document.getElementById('share-text');
        const done = () => { label.innerText = 'Link copied!'; setTimeout(() => label.innerText = 'Share', 2000); };
        if (navigator.share) {
            navigator.share({ title: document.title, url: SHARE_URL }).catch(() => {});
        } else if (navigator.clipboard) {
            navigator.clipboard.writeText(SHARE_URL).then(done);
        } else {
            prompt('Copy this link:', SHARE_URL);
        }
    }

    function paintSave(saved) {
        document.getElementById('save-icon').className = (saved ? 'fa-solid' : 'fa-regular') + ' fa-heart text-red-500';
        document.getElementById('save-text').innerText = saved ? 'Saved' : 'Save';
    }
    function toggleSave() {
        const saved = localStorage.getItem(SAVE_KEY) === '1';
        saved ? localStorage.removeItem(SAVE_KEY) : localStorage.setItem(SAVE_KEY, '1');
        paintSave(!saved);
    }
    paintSave(localStorage.getItem(SAVE_KEY) === '1');

    // Form ko fixed/sticky header ke theek neeche rakho
    (function () {
        const form = document.getElementById('enquiry');
        const hdr  = document.querySelector('header') || document.querySelector('nav');
        if (!form || !hdr) return;
        const pos = getComputedStyle(hdr).position;
        if (pos === 'fixed' || pos === 'sticky') {
            form.style.top = (hdr.getBoundingClientRect().height + 16) + 'px';
        }
    })();
</script>

<?php include 'includes/footer.php'; ?>

</body>
</html>