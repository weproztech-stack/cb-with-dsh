<?php
include 'config/db.php';
include 'includes/props.php';

$db_errors = [];
$all = get_public_properties($conn, $db_errors);

$location_raw = trim($_GET['location'] ?? '');
$location     = strtolower($location_raw);
$category     = strtolower(trim($_GET['category'] ?? ($_GET['cat'] ?? '')));
$size         = prop_num($_GET['size'] ?? 0);
$min_price    = prop_num($_GET['min_price'] ?? 0);
$max_price    = prop_num($_GET['max_price'] ?? 0);
$status_type  = strtolower(trim($_GET['status_type'] ?? ''));

// "residential-plots" -> "plot", "apartments" -> "apartment"
if (strpos($category, '-') !== false) $category = substr($category, strrpos($category, '-') + 1);
$category = rtrim($category, 's');

// buy -> sale, rent -> rent
$want_type = ($status_type === 'rent') ? 'rent' : (($status_type === 'buy') ? 'sale' : '');

$results = array_values(array_filter($all, function ($p) use ($location, $category, $size, $min_price, $max_price, $want_type) {
    if ($location !== '') {
        $hay = strtolower(($p['location'] ?? '') . ' ' . ($p['title'] ?? ''));
        if (strpos($hay, $location) === false) return false;
    }
    if ($category !== '' && !empty($p['category'])) {
        if (strpos(strtolower($p['category']), $category) === false) return false;
    }
    if ($size > 0 && prop_num($p['size']) < $size) return false;
    if ($min_price > 0 && prop_num($p['price'] ?? 0) < $min_price) return false;
    if ($max_price > 0 && prop_num($p['price'] ?? 0) > $max_price) return false;
    if ($want_type !== '' && strtolower($p['listing_type']) !== $want_type) return false;
    return true;
}));
$total = count($results);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Properties - Click Brick</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Urbanist', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-800">
<?php include 'includes/header.php'; ?>

<section class="max-w-6xl mx-auto py-10 px-4">
    <form method="GET" action="search.php" class="bg-white rounded-lg shadow p-4 grid grid-cols-1 md:grid-cols-12 gap-3 mb-8">
        <input type="text" name="location" value="<?= htmlspecialchars($location_raw); ?>" placeholder="Location ya project name"
               class="md:col-span-9 bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#1967d2]">
        <button class="md:col-span-3 bg-[#1967d2] hover:bg-blue-700 text-white font-bold rounded-lg py-3 text-sm">Search</button>
    </form>

    <?php if ($db_errors): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 text-xs p-4 rounded-lg mb-6">
            <b>DB Error (debug):</b> <?= htmlspecialchars(implode(' | ', $db_errors)); ?>
        </div>
    <?php endif; ?>

    <h1 class="text-2xl font-black text-gray-900 mb-1">
        <?= $location_raw !== '' ? 'Properties in ' . htmlspecialchars($location_raw) : 'All Properties'; ?>
    </h1>
    <p class="text-xs text-gray-500 mb-6"><?= $total; ?> result(s) found</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <?php if ($total > 0): foreach ($results as $prop): ?>
        <a href="property-detail.php?id=<?= (int)$prop['id']; ?>&src=<?= urlencode($prop['source']); ?>"
           class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition group">
            <div class="h-44 bg-cover bg-center" style="background-image:url('<?= htmlspecialchars($prop['img']); ?>');"></div>
            <div class="p-4 space-y-1.5">
                <h4 class="font-bold text-gray-900 group-hover:text-[#1967d2] truncate"><?= htmlspecialchars($prop['title'] ?? 'Property'); ?></h4>
                <p class="text-xs text-gray-500 capitalize"><?= str_replace('-', ' ', htmlspecialchars($prop['category'] ?: 'Plot')); ?></p>
                <p class="text-xs text-gray-400"><i class="fa-solid fa-location-dot text-[#1967d2] mr-1"></i><?= htmlspecialchars($prop['location'] ?? ''); ?></p>
                <?php if (!empty($prop['price'])): ?>
                    <p class="text-sm font-extrabold text-[#1967d2]">₹<?= number_format(prop_num($prop['price'])); ?></p>
                <?php endif; ?>
                <p class="text-xs text-gray-600"><?= htmlspecialchars($prop['size'] ?: '-'); ?> Sq.Ft.</p>
            </div>
        </a>
    <?php endforeach; else: ?>
        <div class="col-span-1 sm:col-span-2 lg:col-span-4 text-center py-12 bg-white rounded-xl border border-gray-200">
            <p class="text-sm font-bold text-gray-500">Koi property nahi mili. Filters badal kar try karein.</p>
        </div>
    <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>