<?php
session_start();
include '../config/db.php';
mysqli_report(MYSQLI_REPORT_OFF);

// Check if logged in as client
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'client') {
    header("Location: ../login");
    exit();
}

$client_id = intval($_SESSION['user_id']);
$username = $_SESSION['user_name'] ?? 'Client';

/* =====================================================================
   GOOGLE SHEET  ->  leads table SYNC
   ===================================================================== */
function normalize_sheet_url($url) {
    $url = trim($url);
    // Published (/d/e/...) link: pubhtml ko csv me badlo
    if (strpos($url, '/d/e/') !== false) {
        if (strpos($url, 'output=csv') === false) {
            $url = preg_replace('#/pubhtml.*$#', '/pub?output=csv', $url);
        }
        return $url;
    }
    // Normal sheet link (.../d/ID/edit#gid=0) -> export csv link
    if (preg_match('#docs\.google\.com/spreadsheets/d/([a-zA-Z0-9_-]+)#', $url, $m)
        && strpos($url, 'output=csv') === false && strpos($url, 'format=csv') === false) {
        $gid = '0';
        if (preg_match('/[#&?]gid=(\d+)/', $url, $g)) $gid = $g[1];
        return "https://docs.google.com/spreadsheets/d/{$m[1]}/export?format=csv&gid=$gid";
    }
    return $url;
}

function fetch_csv($url, &$err) {
    $data = false;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,   // Google redirect karta hai
            CURLOPT_MAXREDIRS      => 5,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_USERAGENT      => 'Mozilla/5.0',
        ]);
        $data = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($data === false) { $err = 'cURL error: ' . curl_error($ch); curl_close($ch); return false; }
        curl_close($ch);
        if ($code != 200) { $err = "Sheet ne HTTP $code diya (link public/published hona chahiye)."; return false; }
    } else {
        $ctx = stream_context_create(['http' => ['timeout' => 20, 'follow_location' => 1, 'user_agent' => 'Mozilla/5.0']]);
        $data = @file_get_contents($url, false, $ctx);
        if ($data === false) { $err = 'Sheet download nahi hui (server par cURL / allow_url_fopen enable karein).'; return false; }
    }
    // Agar login page / html aa gaya to sheet public nahi hai
    if (stripos(ltrim($data), '<!doctype') === 0 || stripos(ltrim($data), '<html') === 0) {
        $err = 'Sheet public nahi hai. Share -> "Anyone with the link" ya File -> Publish to web (CSV) karein.';
        return false;
    }
    return $data;
}

function clean_header($h) {
    $h = preg_replace('/^\xEF\xBB\xBF/', '', $h);          // BOM hatao
    $h = strtolower(trim($h));
    return trim(preg_replace('/[^a-z0-9]+/', '_', $h), '_');
}

function sync_client_leads($conn, $client_id) {
    $out = ['added' => 0, 'skipped' => 0, 'error' => ''];

    $st = mysqli_prepare($conn, "SELECT sheet_link, listing_id FROM users WHERE id = ?");
    if (!$st) { $out['error'] = 'users table me sheet_link/listing_id column nahi hai: ' . mysqli_error($conn); return $out; }
    mysqli_stmt_bind_param($st, 'i', $client_id);
    mysqli_stmt_execute($st);
    $u = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
    mysqli_stmt_close($st);

    if (empty($u['sheet_link'])) { $out['error'] = 'no_sheet'; return $out; }
    $listing_id = !empty($u['listing_id']) ? intval($u['listing_id']) : null;

    $csv = fetch_csv(normalize_sheet_url($u['sheet_link']), $err);
    if ($csv === false) { $out['error'] = $err; return $out; }

    $fh = fopen('php://temp', 'r+');
    fwrite($fh, $csv);
    rewind($fh);

    $headers = fgetcsv($fh);
    if (!$headers) { $out['error'] = 'Sheet khali hai.'; fclose($fh); return $out; }
    $headers = array_map('clean_header', $headers);

    $name_keys  = ['name', 'full_name', 'fullname', 'customer_name', 'lead_name', 'client_name', 'first_name'];
    $phone_keys = ['phone', 'phone_number', 'mobile', 'mobile_number', 'mobile_no', 'contact', 'contact_number', 'contact_no', 'whatsapp', 'whatsapp_number', 'number'];
    $date_keys  = ['created_at', 'created_time', 'timestamp', 'date', 'submitted_at'];

    $name_i = $phone_i = $date_i = null;
    foreach ($headers as $i => $h) {
        if ($name_i  === null && in_array($h, $name_keys, true))  $name_i  = $i;
        if ($phone_i === null && in_array($h, $phone_keys, true)) $phone_i = $i;
        if ($date_i  === null && in_array($h, $date_keys, true))  $date_i  = $i;
    }
    if ($phone_i === null) {
        $out['error'] = 'Sheet ki header row me phone column nahi mila. Mile huye headers: ' . implode(', ', $headers) . ' (chahiye: phone / mobile / phone_number / contact)';
        fclose($fh); return $out;
    }

    $chk = mysqli_prepare($conn, "SELECT id FROM leads WHERE client_id = ? AND phone = ? AND (property_id <=> ?) LIMIT 1");
    $ins = mysqli_prepare($conn, "INSERT INTO leads (name, phone, property_id, client_id, created_at) VALUES (?, ?, ?, ?, ?)");
    if (!$chk || !$ins) { $out['error'] = 'leads table query error: ' . mysqli_error($conn); fclose($fh); return $out; }

    while (($r = fgetcsv($fh)) !== false) {
        if (!array_filter($r, fn($v) => trim((string)$v) !== '')) continue;   // blank row

        $phone = preg_replace('/\D/', '', $r[$phone_i] ?? '');                 // "p:+91 98..." -> digits
        if (strlen($phone) > 10) $phone = substr($phone, -10);
        if (strlen($phone) < 7) { $out['skipped']++; continue; }

        $name = trim($r[$name_i] ?? '');
        if ($name === '') $name = 'Lead ' . $phone;
        $name = mb_substr($name, 0, 100);

        mysqli_stmt_bind_param($chk, 'isi', $client_id, $phone, $listing_id);
        mysqli_stmt_execute($chk);
        $dup = mysqli_stmt_get_result($chk);
        if ($dup && mysqli_num_rows($dup) > 0) { $out['skipped']++; continue; }  // already imported

        $created = date('Y-m-d H:i:s');
        if ($date_i !== null && !empty($r[$date_i])) {
            $ts = strtotime($r[$date_i]);
            if ($ts) $created = date('Y-m-d H:i:s', $ts);
        }

        mysqli_stmt_bind_param($ins, 'ssiis', $name, $phone, $listing_id, $client_id, $created);
        if (mysqli_stmt_execute($ins)) {
            $out['added']++;
        } else {
            $out['error'] = 'Insert error: ' . mysqli_stmt_error($ins);
            break;
        }
    }
    fclose($fh);
    return $out;
}

// Auto-sync (har 2 minute me ek baar) + "Sync Now" button
$sync_msg = ''; $sync_type = 'ok';
$manual = isset($_GET['sync']);
$last   = $_SESSION['last_lead_sync'] ?? 0;
if ($manual || (time() - $last) > 120) {
    $_SESSION['last_lead_sync'] = time();
    $s = sync_client_leads($conn, $client_id);
    if ($s['error'] === 'no_sheet') {
        if ($manual) { $sync_msg = 'Abhi koi Google Sheet link nahi hai. Admin se link assign karwayein.'; $sync_type = 'err'; }
    } elseif ($s['error'] !== '') {
        $sync_msg = 'Sheet sync error: ' . $s['error']; $sync_type = 'err';
    } elseif ($manual || $s['added'] > 0) {
        $sync_msg = "Sync complete: {$s['added']} nayi leads aayi, {$s['skipped']} skip (duplicate/invalid).";
    }
}

// Handle Export to Excel (CSV)
if (isset($_GET['export']) && $_GET['export'] == 'true') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=leads_pool_' . date('Y-m-d') . '.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, array('Lead ID', 'Name', 'Phone', 'Project/Listing', 'Status', 'Created At'));

    $exp_query = "SELECT l.*, COALESCE(p.title, 'General') as property_title FROM leads l LEFT JOIN listings p ON l.property_id = p.id WHERE l.client_id = $client_id ORDER BY l.created_at DESC";
    $exp_res = mysqli_query($conn, $exp_query);
    if ($exp_res) {
        while ($row = mysqli_fetch_assoc($exp_res)) {
            fputcsv($output, array($row['id'], $row['name'], $row['phone'], $row['property_title'], $row['status'] ?? 'Active', $row['created_at']));
        }
    }
    fclose($output);
    exit();
}

// Assigned listing (admin ne jo map ki) - dropdown me hamesha dikhni chahiye
$assigned_listing = 0;
$ur = mysqli_query($conn, "SELECT listing_id FROM users WHERE id = $client_id");
if ($ur && ($ud = mysqli_fetch_assoc($ur))) $assigned_listing = intval($ud['listing_id'] ?? 0);

$listings_dropdown = mysqli_query($conn, "SELECT id, title FROM listings WHERE user_id = $client_id OR id = $assigned_listing ORDER BY id DESC");
if (!$listings_dropdown || mysqli_num_rows($listings_dropdown) == 0) {
    $listings_dropdown = mysqli_query($conn, "SELECT id, title FROM listings WHERE id = $assigned_listing ORDER BY id DESC");
}

$selected_listing = isset($_GET['listing_id']) ? intval($_GET['listing_id']) : 0;
$filter_sql = ($selected_listing > 0) ? "AND l.property_id = $selected_listing" : "";

$query = "SELECT l.*, COALESCE(p.title, 'General Lead') as property_title FROM leads l LEFT JOIN listings p ON l.property_id = p.id WHERE l.client_id = $client_id $filter_sql ORDER BY l.created_at DESC";
$leads_result = mysqli_query($conn, $query);
$total_leads_count = ($leads_result) ? mysqli_num_rows($leads_result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leads Pool - Click Brick</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; }
    </style>
</head>
<body class="bg-white text-gray-800 flex min-h-screen selection:bg-blue-600 selection:text-white">

    <?php include 'sidebar.php'; ?>

    <main class="flex-grow p-5 lg:p-8 overflow-y-auto">

        <header class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Leads Pool</h1>
                <p class="text-xs font-medium text-gray-600 mt-0.5">
                    <span class="text-[#e91e63] font-semibold">@<?= htmlspecialchars($username); ?></span> hoping you are doing great :)
                </p>
            </div>
            <div class="flex items-center gap-2.5">
                <button class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-700 transition">
                    <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                </button>
                <div class="flex items-center gap-2 bg-gray-900 text-white px-3 py-1.5 rounded-full shadow-sm text-[11px] font-bold">
                    <div class="w-5 h-5 rounded-full bg-blue-600 flex items-center justify-center text-[8px]">CB</div>
                    <span>@Company</span>
                    <i class="fa-solid fa-chevron-down text-[8px] ml-0.5"></i>
                </div>
            </div>
        </header>

        <?php if ($sync_msg): ?>
            <div class="<?= $sync_type == 'err' ? 'bg-red-50 text-red-600 border-red-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'; ?> border text-[11px] font-semibold p-3 rounded-xl mb-4">
                <?= htmlspecialchars($sync_msg); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-4 gap-3.5 mb-6">
            <div class="bg-[#f1f3f5] p-3.5 rounded-xl flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-xs flex-shrink-0"><i class="fa-solid fa-user-group"></i></div>
                    <div>
                        <h3 class="text-sm font-black text-gray-900"><?= $total_leads_count; ?> Lead's</h3>
                        <p class="text-[10px] text-gray-500">Total Leads In The Pool</p>
                    </div>
                </div>
            </div>
            <div class="bg-[#f1f3f5] p-3.5 rounded-xl flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-xs flex-shrink-0"><i class="fa-solid fa-thumbs-up"></i></div>
                    <div>
                        <h3 class="text-sm font-black text-gray-900">Interested Leads</h3>
                        <p class="text-[10px] text-gray-500">Verified Client Prospects</p>
                    </div>
                </div>
            </div>
            <div class="bg-[#f1f3f5] p-3.5 rounded-xl flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs flex-shrink-0"><i class="fa-solid fa-filter"></i></div>
                    <div>
                        <h3 class="text-sm font-black text-gray-900">Active Sync</h3>
                        <p class="text-[10px] text-gray-500">Google Sheet Integrated</p>
                    </div>
                </div>
            </div>
            <div class="bg-[#f1f3f5] p-3.5 rounded-xl flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs flex-shrink-0"><i class="fa-solid fa-calendar-check"></i></div>
                    <div>
                        <h3 class="text-sm font-black text-gray-900">Site Visits</h3>
                        <p class="text-[10px] text-gray-500">Scheduled Meetings</p>
                    </div>
                </div>
            </div>
        </div>

        <form method="GET" action="" class="bg-[#f1f3f5] p-3 rounded-xl flex flex-wrap items-center justify-between gap-2 mb-4">
            <div class="flex items-center gap-2 flex-wrap">
                <select name="listing_id" onchange="this.form.submit()" class="bg-white border border-gray-200 text-gray-700 text-[11px] rounded-lg px-3 py-1.5 outline-none font-semibold">
                    <option value="0">Project Name : All</option>
                    <?php if ($listings_dropdown): ?>
                        <?php while ($l_opt = mysqli_fetch_assoc($listings_dropdown)): ?>
                            <option value="<?= (int)$l_opt['id']; ?>" <?= ($selected_listing == $l_opt['id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($l_opt['title']); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
                <select class="bg-white border border-gray-200 text-gray-700 text-[11px] rounded-lg px-3 py-1.5 outline-none font-semibold">
                    <option>Status : All</option>
                </select>
                <input type="text" placeholder="DD/MM/YYYY" class="bg-white border border-gray-200 text-gray-700 text-[11px] rounded-lg px-3 py-1.5 outline-none font-semibold w-28">
            </div>

            <div class="flex items-center gap-2">
                <label class="flex items-center gap-1.5 text-[11px] font-bold text-gray-600 cursor-pointer">
                    <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)" class="rounded border-gray-300"> Select All
                </label>
                <a href="lead-pool?sync=1" class="bg-white border border-gray-200 text-gray-700 text-[11px] font-bold px-3 py-1.5 rounded-lg shadow-sm hover:bg-gray-50 transition">
                    <i class="fa-solid fa-rotate text-blue-600 mr-1"></i> Sync Now
                </a>
                <a href="lead-pool?export=true" class="bg-white border border-gray-200 text-gray-700 text-[11px] font-bold px-3 py-1.5 rounded-lg shadow-sm hover:bg-gray-50 transition">
                    <i class="fa-solid fa-file-excel text-emerald-600 mr-1"></i> Export Excel
                </a>
                <button type="submit" class="bg-pink-500 hover:bg-pink-600 text-white text-[11px] font-bold px-4 py-1.5 rounded-lg shadow-sm transition">Filter</button>
            </div>
        </form>

        <div class="bg-[#f1f3f5] rounded-xl p-3 shadow-sm mb-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[11px]">
                    <tbody class="divide-y divide-gray-200/60">
                        <?php if ($leads_result && mysqli_num_rows($leads_result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($leads_result)): ?>
                                <tr class="hover:bg-gray-200/50 transition">
                                    <td class="p-2.5 w-8"><input type="checkbox" name="lead_checkbox" class="lead-checkbox rounded border-gray-300"></td>
                                    <td class="p-2.5 flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center text-[10px] font-bold">
                                            <?= strtoupper(mb_substr($row['name'], 0, 1)); ?>
                                        </div>
                                        <span class="font-bold text-gray-900"><?= htmlspecialchars($row['name']); ?></span>
                                    </td>
                                    <td class="p-2.5 text-gray-600 font-medium"><?= htmlspecialchars($row['property_title']); ?></td>
                                    <td class="p-2.5"><span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full text-[10px] font-bold">Active</span></td>
                                    <td class="p-2.5 text-gray-500"><?= htmlspecialchars($row['created_at'] ?? 'N/A'); ?></td>
                                    <td class="p-2.5"><span class="bg-blue-100 text-blue-700 px-2.5 py-1 rounded-lg text-[10px] font-semibold"><?= htmlspecialchars($row['phone']); ?></span></td>
                                    <td class="p-2.5 text-center">
                                        <span class="bg-emerald-500 text-white px-2.5 py-1 rounded-lg font-bold text-[10px]"><i class="fa-solid fa-phone mr-1"></i> Verified Lead</span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="p-8 text-center text-gray-500 italic">No leads found in the pool for this selection.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function toggleSelectAll(source) {
            const checkboxes = document.getElementsByClassName('lead-checkbox');
            for (let i = 0; i < checkboxes.length; i++) checkboxes[i].checked = source.checked;
        }
    </script>
</body>
</html>