<?php
session_start();
include '../config/db.php';

// Check if logged in as admin
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') != 'admin') {
    header("Location: ../login");
    exit();
}

// CSRF token (delete ke liye)
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

// ---------- Delete (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['del_id'], $_POST['del_type'])) {
    if (hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $did   = (int)$_POST['del_id'];
        $table = ($_POST['del_type'] === 'enquiry') ? 'enquiries' : 'leads';
        try {
            $st = mysqli_prepare($conn, "DELETE FROM `$table` WHERE id = ?");
            mysqli_stmt_bind_param($st, "i", $did);
            mysqli_stmt_execute($st);
        } catch (Throwable $e) {
            // ignore, page reload par list wahi rahegi
        }
    }
    header("Location: " . strtok($_SERVER['REQUEST_URI'], '#'));
    exit();
}

// ---------- Fetch: property leads (leads table) ----------
$errors = [];
$rows   = [];

try {
    $has_source = false;
    $chk = mysqli_query($conn, "SHOW COLUMNS FROM leads LIKE 'source'");
    if ($chk && mysqli_num_rows($chk) > 0) $has_source = true;
    $se = $has_source ? "l.source" : "'listings'";

    $sql = "SELECT l.*, $se AS lead_source,
                   COALESCE(p.title, pr.title)       AS property_title,
                   COALESCE(p.location, pr.location) AS property_location,
                   u.name AS owner_name
            FROM leads l
            LEFT JOIN listings   p  ON l.property_id = p.id  AND $se = 'listings'
            LEFT JOIN properties pr ON l.property_id = pr.id AND $se = 'properties'
            LEFT JOIN users u ON l.client_id = u.id
            ORDER BY l.id DESC";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        $errors[] = 'leads: ' . mysqli_error($conn);
    } else {
        while ($r = mysqli_fetch_assoc($res)) {
            $r['type'] = 'lead';
            $rows[] = $r;
        }
    }
} catch (Throwable $e) {
    $errors[] = 'leads: ' . $e->getMessage();
}

// ---------- Fetch: general enquiries (purani enquiries table, agar hai) ----------
try {
    $res = mysqli_query($conn, "SELECT * FROM enquiries ORDER BY id DESC");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $r['type']              = 'enquiry';
            $r['property_id']       = 0;
            $r['lead_source']       = '';
            $r['property_title']    = null;
            $r['property_location'] = null;
            $r['owner_name']        = null;
            $rows[] = $r;
        }
    }
} catch (Throwable $e) {
    // enquiries table na ho toh chup raho
}

// Latest pehle
usort($rows, function ($a, $b) {
    return strcmp((string)($b['created_at'] ?? ''), (string)($a['created_at'] ?? ''));
});

// ---------- Property-wise grouping ----------
function lead_key($r) {
    if ($r['type'] === 'lead' && (int)($r['property_id'] ?? 0) > 0) {
        return $r['lead_source'] . ':' . (int)$r['property_id'];
    }
    return 'general';
}

$groups = [];
foreach ($rows as $r) {
    $k = lead_key($r);
    if (!isset($groups[$k])) {
        if ($k === 'general') {
            $title = 'General Enquiries';
        } else {
            $title = $r['property_title'] ?: ('Deleted property #' . (int)$r['property_id']);
        }
        $groups[$k] = ['title' => $title, 'count' => 0];
    }
    $groups[$k]['count']++;
}
uasort($groups, function ($a, $b) { return $b['count'] <=> $a['count']; });

$total         = count($rows);
$property_leads = 0;
foreach ($rows as $r) if (lead_key($r) !== 'general') $property_leads++;
$general_count = $total - $property_leads;

// Filter
$sel = $_GET['prop'] ?? '';
if ($sel !== '' && isset($groups[$sel])) {
    $rows = array_values(array_filter($rows, function ($r) use ($sel) { return lead_key($r) === $sel; }));
} else {
    $sel = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Enquiries - Click Brick Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .glass-sidebar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            border-right: 1px solid rgba(226, 232, 240, 0.8);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-emerald-50/20 to-slate-100 text-gray-800 flex min-h-screen selection:bg-emerald-600 selection:text-white">

    <!-- Sidebar -->
    <aside class="w-72 glass-sidebar p-6 flex flex-col justify-between hidden lg:flex sticky top-0 h-screen shadow-xl">
        <div class="space-y-8">
            <div class="flex items-center gap-3 px-2">
                <img src="../uploads/logo.png" alt="Click Brick" class="h-10 w-auto object-contain" onerror="this.style.display='none'; document.getElementById('sidebar-fallback').style.display='flex';">
                <div id="sidebar-fallback" style="display:none;" class="items-center gap-2">
                    <div class="bg-emerald-600 text-white p-2 rounded-lg font-bold"><i class="fa-solid fa-house"></i></div>
                    <span class="text-lg font-black tracking-wider text-gray-900">CLICK BRICK</span>
                </div>
            </div>

            <nav class="space-y-1.5 text-xs font-semibold">
                <a href="dashboard" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-emerald-600 hover:bg-emerald-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-chart-pie text-sm"></i> Dashboard
                </a>
                <a href="listings" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-emerald-600 hover:bg-emerald-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-building text-sm"></i> Manage Listings
                </a>
                <a href="leads" class="flex items-center gap-3 py-3 px-4 bg-emerald-600 text-white rounded-xl shadow-lg shadow-emerald-600/20 transition-all font-bold">
                    <i class="fa-solid fa-address-book text-sm"></i> All Enquiries
                </a>
                <a href="clients" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-emerald-600 hover:bg-emerald-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-users text-sm"></i> Manage Clients
                </a>
                <a href="cms" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-emerald-600 hover:bg-emerald-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-file-lines text-sm"></i> CMS (Pages)
                </a>
            </nav>
        </div>

        <div>
            <a href="../logout" class="flex items-center justify-center gap-2 py-3 px-4 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white rounded-xl font-bold text-xs transition-all border border-red-200">
                <i class="fa-solid fa-right-from-bracket"></i> Logout Portal
            </a>
        </div>
    </aside>

    <!-- Main -->
    <main class="flex-grow p-6 lg:p-10 overflow-y-auto min-w-0">

        <header class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-8 glass-card p-5 rounded-2xl shadow-sm">
            <div>
                <h1 class="text-base lg:text-lg font-black text-gray-900">Client Enquiries Portal 📞</h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Property-wise leads aur website ki general enquiries ek jagah.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="../index" target="_blank" class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-globe"></i> Go to Website
                </a>
                <a href="dashboard" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm">Dashboard</a>
            </div>
        </header>

        <?php if ($errors): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs p-4 rounded-lg mb-6">
                <b>DB Error (debug):</b> <?= htmlspecialchars(implode(' | ', $errors)); ?>
            </div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="glass-card rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Enquiries</p>
                <h3 class="text-2xl font-black text-gray-900 mt-1"><?= $total; ?></h3>
            </div>
            <div class="glass-card rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Property Leads</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1"><?= $property_leads; ?></h3>
            </div>
            <div class="glass-card rounded-2xl p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">General Enquiries</p>
                <h3 class="text-2xl font-black text-blue-600 mt-1"><?= $general_count; ?></h3>
            </div>
        </div>

        <!-- Property-wise filter chips -->
        <div class="glass-card rounded-2xl p-5 shadow-sm mb-6">
            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-3">Filter by property</p>
            <div class="flex flex-wrap gap-2 text-xs font-bold">
                <a href="?" class="px-3.5 py-1.5 rounded-lg border transition <?= $sel === '' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-emerald-50'; ?>">
                    All (<?= $total; ?>)
                </a>
                <?php foreach ($groups as $k => $g): ?>
                    <a href="?prop=<?= urlencode($k); ?>" class="px-3.5 py-1.5 rounded-lg border transition max-w-[260px] truncate <?= $sel === $k ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-600 border-gray-200 hover:bg-emerald-50'; ?>" title="<?= htmlspecialchars($g['title']); ?>">
                        <?= htmlspecialchars($g['title']); ?> (<?= $g['count']; ?>)
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Table -->
        <div class="glass-card rounded-2xl p-6 shadow-sm">
            <div class="mb-6">
                <h3 class="text-base font-bold text-gray-900">Enquiries Database</h3>
                <p class="text-xs text-gray-500">
                    <?= $sel === '' ? 'Showing all records.' : 'Filtered: ' . htmlspecialchars($groups[$sel]['title']); ?>
                    (<?= count($rows); ?>)
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-gray-100/80 text-gray-500 uppercase font-bold border-b border-gray-200">
                            <th class="p-3.5">ID</th>
                            <th class="p-3.5">Customer</th>
                            <th class="p-3.5">Phone</th>
                            <th class="p-3.5">Property</th>
                            <th class="p-3.5">Listed By</th>
                            <th class="p-3.5">Message</th>
                            <th class="p-3.5">Date & Time</th>
                            <th class="p-3.5 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (count($rows) > 0): ?>
                            <?php foreach ($rows as $row):
                                $is_lead = ($row['type'] === 'lead');
                                $pid     = (int)($row['property_id'] ?? 0);
                                $digits  = preg_replace('/\D/', '', (string)($row['phone'] ?? ''));
                                $wa      = strlen($digits) >= 10 ? '91' . substr($digits, -10) : '';
                            ?>
                                <tr class="hover:bg-gray-50/80 transition-all align-top">
                                    <td class="p-3.5 font-bold text-gray-500">#<?= $is_lead ? 'L' : 'E'; ?><?= (int)$row['id']; ?></td>
                                    <td class="p-3.5 font-bold text-gray-900"><?= htmlspecialchars($row['name'] ?? ''); ?></td>
                                    <td class="p-3.5">
                                        <a href="tel:<?= htmlspecialchars($row['phone'] ?? ''); ?>" class="text-emerald-600 hover:underline font-semibold flex items-center gap-1.5">
                                            <i class="fa-solid fa-phone text-[10px]"></i> <?= htmlspecialchars($row['phone'] ?? ''); ?>
                                        </a>
                                        <?php if ($wa): ?>
                                            <a href="https://wa.me/<?= $wa; ?>" target="_blank" rel="noopener" class="text-green-600 hover:underline font-semibold flex items-center gap-1.5 mt-1">
                                                <i class="fa-brands fa-whatsapp text-[11px]"></i> WhatsApp
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3.5">
                                        <?php if ($is_lead && $pid > 0): ?>
                                            <a href="../property-detail.php?id=<?= $pid; ?>&src=<?= urlencode($row['lead_source']); ?>" target="_blank" class="font-bold text-gray-900 hover:text-emerald-600 hover:underline block max-w-[220px] truncate">
                                                <?= htmlspecialchars($row['property_title'] ?: ('Deleted property #' . $pid)); ?>
                                            </a>
                                            <?php if (!empty($row['property_location'])): ?>
                                                <span class="text-gray-400 block"><i class="fa-solid fa-location-dot text-emerald-600 text-[10px] mr-1"></i><?= htmlspecialchars($row['property_location']); ?></span>
                                            <?php endif; ?>
                                            <a href="?prop=<?= urlencode(lead_key($row)); ?>" class="inline-block mt-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded">Is property ki sab leads</a>
                                        <?php else: ?>
                                            <span class="inline-block text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 rounded">General Enquiry</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3.5 text-gray-600"><?= !empty($row['owner_name']) ? htmlspecialchars($row['owner_name']) : '<span class="text-gray-300">-</span>'; ?></td>
                                    <td class="p-3.5 text-gray-600 max-w-[260px]"><?= nl2br(htmlspecialchars($row['message'] ?? '')); ?></td>
                                    <td class="p-3.5 text-gray-400 whitespace-nowrap"><?= htmlspecialchars($row['created_at'] ?? ''); ?></td>
                                    <td class="p-3.5 text-center">
                                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this enquiry?');">
                                            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf']; ?>">
                                            <input type="hidden" name="del_type" value="<?= $is_lead ? 'lead' : 'enquiry'; ?>">
                                            <input type="hidden" name="del_id" value="<?= (int)$row['id']; ?>">
                                            <button type="submit" class="bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 px-3 py-1.5 rounded-lg font-bold transition-all">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="p-8 text-center text-gray-400 italic">No enquiries found in database.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</body>
</html>