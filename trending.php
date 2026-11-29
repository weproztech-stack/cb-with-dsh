<?php
include 'config/db.php';
mysqli_report(MYSQLI_REPORT_OFF);

// ===== SETTINGS =====
$detail_url = 'property-details.php?id=';   // apka listing detail page (id aage jud jayegi)
$per_page_limit = 48;

// ===== listings table ke columns auto-detect =====
$cols = [];
$r = mysqli_query($conn, "SHOW COLUMNS FROM listings");
while ($r && $c = mysqli_fetch_assoc($r)) $cols[strtolower($c['Field'])] = $c['Field'];

function pick($cols, $cands) { foreach ($cands as $c) if (isset($cols[$c])) return $cols[$c]; return null; }
$F = [
    'title'    => pick($cols, ['title', 'name', 'project_name']),
    'location' => pick($cols, ['location', 'address', 'locality', 'city', 'area']),
    'category' => pick($cols, ['category', 'property_type', 'type', 'listing_type']),
    'price'    => pick($cols, ['price', 'starting_price', 'budget', 'amount']),
    'size'     => pick($cols, ['size', 'plot_size', 'area_size', 'area_sqft', 'sqft']),
    'image'    => pick($cols, ['image', 'thumbnail', 'cover_image', 'featured_image', 'photo', 'banner', 'main_image']),
    'status'   => pick($cols, ['status']),
    'views'    => pick($cols, ['views', 'view_count']),
];

function esc($conn, $v) { return mysqli_real_escape_string($conn, $v); }
function inr($v) {
    if ($v === null || $v === '') return 'On Request';
    if (!is_numeric($v)) return $v;
    $n = (float)$v;
    if ($n <= 0) return 'On Request';
    if ($n >= 10000000) return '₹ ' . rtrim(rtrim(number_format($n / 10000000, 2), '0'), '.') . ' Cr';
    if ($n >= 100000)   return '₹ ' . rtrim(rtrim(number_format($n / 100000, 2), '0'), '.') . ' Lac';
    return '₹ ' . number_format($n);
}
function img_src($v) {
    $v = trim((string)$v);
    if ($v === '') return '';
    if ($v[0] == '[') { $j = json_decode($v, true); $v = $j[0] ?? ''; }
    elseif (strpos($v, ',') !== false && strpos($v, 'http') !== 0) $v = trim(explode(',', $v)[0]);
    if ($v === '') return '';
    if (preg_match('#^(https?:)?//#', $v) || strpos($v, 'uploads/') === 0) return $v;
    return 'uploads/' . ltrim($v, '/');
}

// ===== Inputs =====
$q        = trim($_GET['q'] ?? '');
$sel_cat  = trim($_GET['category'] ?? '');
$sel_loc  = trim($_GET['location'] ?? '');

// ===== Base where (inactive/draft wali listings na dikhayein) =====
$base = ['1=1'];
if ($F['status']) $base[] = "COALESCE(LOWER(`{$F['status']}`),'') NOT IN ('inactive','draft','rejected','pending','deleted','disabled')";
$base_sql = implode(' AND ', $base);

// ===== Filter lists (real DB values) =====
$categories = $locations = [];
if ($F['category']) {
    $rs = mysqli_query($conn, "SELECT DISTINCT TRIM(`{$F['category']}`) AS v FROM listings WHERE $base_sql AND `{$F['category']}` IS NOT NULL AND TRIM(`{$F['category']}`) <> '' ORDER BY v LIMIT 12");
    while ($rs && $x = mysqli_fetch_assoc($rs)) $categories[] = $x['v'];
}
if ($F['location']) {
    $rs = mysqli_query($conn, "SELECT DISTINCT TRIM(`{$F['location']}`) AS v FROM listings WHERE $base_sql AND `{$F['location']}` IS NOT NULL AND TRIM(`{$F['location']}`) <> '' ORDER BY v LIMIT 50");
    while ($rs && $x = mysqli_fetch_assoc($rs)) $locations[] = $x['v'];
}

// ===== Main query =====
$where = [$base_sql];
if ($q !== '') {
    $like = esc($conn, addcslashes($q, '%_'));
    $parts = [];
    foreach (['title', 'location', 'category'] as $k) if ($F[$k]) $parts[] = "`{$F[$k]}` LIKE '%$like%'";
    if ($parts) $where[] = '(' . implode(' OR ', $parts) . ')';
}
if ($sel_cat !== '' && $F['category'])  $where[] = "TRIM(`{$F['category']}`) = '" . esc($conn, $sel_cat) . "'";
if ($sel_loc !== '' && $F['location'])  $where[] = "TRIM(`{$F['location']}`) = '" . esc($conn, $sel_loc) . "'";

$order = $F['views'] ? "`{$F['views']}` DESC, id DESC" : "id DESC";
$sql = "SELECT * FROM listings WHERE " . implode(' AND ', $where) . " ORDER BY $order LIMIT $per_page_limit";
$res = mysqli_query($conn, $sql);
$total = $res ? mysqli_num_rows($res) : 0;
$is_filtering = ($q !== '' || $sel_cat !== '' || $sel_loc !== '');

function tab_url($cat, $q, $loc) { return 'trending.php?' . http_build_query(array_filter(['q' => $q, 'category' => $cat, 'location' => $loc], fn($v) => $v !== '')); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trending Properties & Hot Deals - Click Brick</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Urbanist', sans-serif; }
        .glass-card { background: rgba(255,255,255,0.88); backdrop-filter: blur(12px); border: 1px solid rgba(226,232,240,0.8); }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50/20 to-slate-100 text-gray-800 flex flex-col min-h-screen selection:bg-[#1967d2] selection:text-white">

<?php include 'includes/header.php'; ?>

    <!-- Hero -->
    <section class="bg-gradient-to-br from-[#1967d2] to-[#0d3c8a] py-12 px-4 text-white relative overflow-hidden">
        <div class="max-w-6xl mx-auto relative z-10 text-center">
           
            <h1 class="text-3xl md:text-4xl font-black mb-3">Trending Real Estate & Hot Deals</h1>
            <p class="text-xs md:text-sm text-blue-100 max-w-xl mx-auto">Explore the most viewed and high-demand properties right now.</p>
        </div>
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-blue-300 rounded-full opacity-20 blur-3xl"></div>
    </section>

    <!-- Search + Filters -->
    <section class="max-w-6xl mx-auto w-full px-4 -mt-6 relative z-20 mb-8">
        <div class="glass-card rounded-2xl shadow-md p-4 space-y-4">

            <form method="GET" action="trending.php" class="flex flex-col md:flex-row gap-3">
                <?php if ($sel_cat !== ''): ?><input type="hidden" name="category" value="<?= htmlspecialchars($sel_cat); ?>"><?php endif; ?>
                <div class="relative flex-grow">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" name="q" value="<?= htmlspecialchars($q); ?>" placeholder="Search by project name, location or type..."
                           class="w-full bg-white border border-gray-200 rounded-xl pl-10 pr-4 py-3 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#1967d2]">
                </div>
                <?php if ($locations): ?>
                <select name="location" onchange="this.form.submit()" class="bg-white border border-gray-200 rounded-xl px-3 py-3 text-xs font-bold text-gray-700 outline-none focus:ring-2 focus:ring-[#1967d2] md:w-56">
                    <option value="">All Locations</option>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?= htmlspecialchars($loc); ?>" <?= ($sel_loc === $loc) ? 'selected' : ''; ?>><?= htmlspecialchars($loc); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php endif; ?>
                <button type="submit" class="bg-[#1967d2] hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl text-xs shadow-md transition">Search</button>
                <?php if ($is_filtering): ?>
                    <a href="trending.php" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-4 py-3 rounded-xl text-xs text-center transition">Clear</a>
                <?php endif; ?>
            </form>

            <?php if ($categories): ?>
            <div class="flex flex-wrap gap-2 text-xs font-bold">
                <a href="<?= tab_url('', $q, $sel_loc); ?>" class="px-4 py-2 rounded-lg transition <?= $sel_cat === '' ? 'bg-[#1967d2] text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-blue-50 hover:text-[#1967d2]'; ?>">All Trending</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= tab_url($cat, $q, $sel_loc); ?>" class="px-4 py-2 rounded-lg transition <?= $sel_cat === $cat ? 'bg-[#1967d2] text-white shadow-sm' : 'bg-gray-100 text-gray-600 hover:bg-blue-50 hover:text-[#1967d2]'; ?>"><?= htmlspecialchars(ucwords($cat)); ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Listings -->
    <main class="max-w-6xl mx-auto px-4 pb-16 flex-grow w-full">
        <p class="text-[11px] text-gray-500 font-semibold mb-4"><?= $total; ?> propert<?= $total == 1 ? 'y' : 'ies'; ?> found</p>

        <?php if ($total > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $rank = 0; while ($row = mysqli_fetch_assoc($res)): $rank++;
                $title = $F['title'] ? $row[$F['title']] : 'Property #' . $row['id'];
                $loc   = $F['location'] ? trim((string)$row[$F['location']]) : '';
                $cat   = $F['category'] ? trim((string)$row[$F['category']]) : '';
                $price = $F['price'] ? $row[$F['price']] : null;
                $size  = $F['size'] ? trim((string)$row[$F['size']]) : '';
                $views = $F['views'] ? (int)$row[$F['views']] : 0;
                $img   = $F['image'] ? img_src($row[$F['image']]) : '';
                $badge = (!$is_filtering && $rank <= 3) ? "Trending #$rank" : ($cat !== '' ? ucwords($cat) : 'Featured');
            ?>
            <div class="glass-card rounded-2xl overflow-hidden shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition flex flex-col justify-between">
                <div>
                    <div class="relative h-48 bg-gradient-to-br from-blue-100 to-slate-200 flex items-center justify-center">
                        <i class="fa-solid fa-building text-4xl text-blue-300"></i>
                        <?php if ($img): ?>
                            <img src="<?= htmlspecialchars($img); ?>" alt="<?= htmlspecialchars($title); ?>" loading="lazy" onerror="this.remove()" class="absolute inset-0 w-full h-full object-cover">
                        <?php endif; ?>
                        <span class="absolute top-3 left-3 bg-[#1967d2] text-white text-[10px] font-bold px-2.5 py-1 rounded-md shadow"><?= htmlspecialchars($badge); ?></span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h4 class="text-base font-extrabold text-gray-900 truncate"><?= htmlspecialchars($title); ?></h4>
                        <?php if ($cat !== ''): ?><p class="text-xs text-gray-500 font-semibold"><?= htmlspecialchars(ucwords($cat)); ?></p><?php endif; ?>
                        <?php if ($loc !== ''): ?>
                            <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-[#1967d2] mr-1.5"></i> <span class="truncate"><?= htmlspecialchars($loc); ?></span></p>
                        <?php endif; ?>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Price</span>
                                <span class="font-bold text-gray-800"><?= htmlspecialchars(inr($price)); ?></span>
                            </div>
                            <div>
                                <?php if ($size !== ''): ?>
                                    <span class="text-gray-400 block text-[10px] uppercase font-semibold">Size</span>
                                    <span class="font-bold text-[#1967d2]"><?= htmlspecialchars($size); ?></span>
                                <?php elseif ($views > 0): ?>
                                    <span class="text-gray-400 block text-[10px] uppercase font-semibold">Views</span>
                                    <span class="font-bold text-[#1967d2]"><?= number_format($views); ?></span>
                                <?php else: ?>
                                    <span class="text-gray-400 block text-[10px] uppercase font-semibold">Listing</span>
                                    <span class="font-bold text-[#1967d2]">#<?= (int)$row['id']; ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="<?= htmlspecialchars($detail_url . (int)$row['id']); ?>" class="w-full bg-blue-50 hover:bg-[#1967d2] text-[#1967d2] hover:text-white font-bold py-2.5 px-3 rounded-xl transition text-xs flex items-center justify-center space-x-1.5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Register Interest</span>
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-16">
            <div class="w-16 h-16 bg-blue-50 text-[#1967d2] rounded-full flex items-center justify-center mx-auto mb-4 text-xl">
                <i class="fa-solid fa-house-chimney-crack"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">No matching properties found</h3>
            <p class="text-xs text-gray-500 mb-4">Search ya filter badal kar dobara try karein.</p>
            <?php if ($is_filtering): ?><a href="trending.php" class="bg-[#1967d2] text-white text-xs font-bold px-5 py-2.5 rounded-xl">View All</a><?php endif; ?>
        </div>
        <?php endif; ?>
    </main>

<?php include 'includes/footer.php'; ?>

</body>
</html>