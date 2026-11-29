<?php
session_start();
include '../config/db.php';

// PHP 8.1+ me query fail hone par white screen (fatal) aati hai. Isse errors normal false return honge
// aur neeche hum unhe khud dikha denge.
mysqli_report(MYSQLI_REPORT_OFF);

// Check if logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login");
    exit();
}

$success = $error = '';

// ---------- Helper: column na ho to bana do ----------
function ensure_column($conn, $table, $column, $definition) {
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    if ($res && mysqli_num_rows($res) == 0) {
        mysqli_query($conn, "ALTER TABLE `$table` ADD COLUMN `$column` $definition");
    }
}
// Dono columns zaroori hain (pehle sirf listing_id check hota tha, sheet_link nahi -> UPDATE fail hota tha)
ensure_column($conn, 'users', 'listing_id', 'INT DEFAULT NULL');
ensure_column($conn, 'users', 'sheet_link', 'TEXT DEFAULT NULL');

// Handle Add New Client Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_client'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if ($check && mysqli_num_rows($check) > 0) {
        $error = "Email address is already registered!";
    } else {
        $query = "INSERT INTO users (name, email, phone, password, role, status) VALUES ('$name', '$email', '$phone', '$password', 'client', 'active')";
        if (mysqli_query($conn, $query)) {
            $success = "Client/Broker account created successfully!";
        } else {
            $error = "Error adding client: " . mysqli_error($conn);
        }
    }
}

// Handle Google Sheet Link & Listing Assignment Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign_sheet'])) {
    $client_id  = intval($_POST['client_id'] ?? 0);
    $listing_id = intval($_POST['listing_id'] ?? 0);
    $sheet_raw  = trim($_POST['sheet_link'] ?? '');

    if ($client_id <= 0) {
        $error = "Client select nahi hua, dobara try karein.";
    } elseif ($listing_id <= 0) {
        $error = "Please ek listing select karein.";
    } elseif (!filter_var($sheet_raw, FILTER_VALIDATE_URL)) {
        $error = "Sheet link valid URL nahi hai.";
    } else {
        $lcheck = mysqli_query($conn, "SELECT id FROM listings WHERE id = $listing_id");
        if (!$lcheck || mysqli_num_rows($lcheck) == 0) {
            $error = "Selected listing database me nahi mili.";
        } else {
            $sheet_link = mysqli_real_escape_string($conn, $sheet_raw);
            $update = mysqli_query($conn, "UPDATE users SET sheet_link = '$sheet_link', listing_id = $listing_id WHERE id = $client_id");
            if ($update) {
                $success = "Google Sheet and Listing successfully linked to client dashboard!";
            } else {
                $error = "Error updating sheet link and listing mapping: " . mysqli_error($conn);
            }
        }
    }
}

// Handle Status Toggle (Active / Inactive) or Delete
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == 'toggle') {
        $res_q = mysqli_query($conn, "SELECT status FROM users WHERE id = $id");
        if ($res_q && mysqli_num_rows($res_q) > 0) {
            $res = mysqli_fetch_assoc($res_q);
            $new_status = ($res['status'] == 'active') ? 'inactive' : 'active';
            mysqli_query($conn, "UPDATE users SET status = '$new_status' WHERE id = $id");
        }
    } elseif ($action == 'delete' && $id != intval($_SESSION['user_id'])) {
        mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    }
    header("Location: clients");
    exit();
}

// Fetch clients (columns ab hamesha exist karte hain, to simple LEFT JOIN)
$clients = mysqli_query($conn, "SELECT u.*, l.title AS listing_title FROM users u LEFT JOIN listings l ON l.id = u.listing_id ORDER BY u.id DESC");
if (!$clients) {
    $error = "Database Query Error: " . mysqli_error($conn);
}

// Listings for modal dropdown. Owner column ka naam alag ho sakta hai (user_id / client_id / owner_id)
$owner_col = null;
foreach (['user_id', 'client_id', 'owner_id'] as $c) {
    $r = mysqli_query($conn, "SHOW COLUMNS FROM listings LIKE '$c'");
    if ($r && mysqli_num_rows($r) > 0) { $owner_col = $c; break; }
}
$select_sql = $owner_col
    ? "SELECT id, `$owner_col` AS owner_id, title FROM listings ORDER BY id DESC"
    : "SELECT id, 0 AS owner_id, title FROM listings ORDER BY id DESC";
$listings_data = [];
$all_l_res = mysqli_query($conn, $select_sql);
if ($all_l_res) {
    while ($l_row = mysqli_fetch_assoc($all_l_res)) {
        $listings_data[] = $l_row;
    }
} else {
    $error = $error ?: "Listings load nahi hui: " . mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Clients & Partners - Click Brick Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Urbanist', sans-serif; }
        .glass-card { background: rgba(255,255,255,0.85); backdrop-filter: blur(12px); border: 1px solid rgba(226,232,240,0.8); }
        .glass-sidebar { background: rgba(255,255,255,0.9); backdrop-filter: blur(16px); border-right: 1px solid rgba(226,232,240,0.8); }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50/20 to-slate-100 text-gray-800 flex min-h-screen selection:bg-[#1967d2] selection:text-white">

    <aside class="w-72 glass-sidebar p-6 flex flex-col justify-between hidden lg:flex sticky top-0 h-screen shadow-xl">
        <div class="space-y-8">
            <div class="flex items-center gap-3 px-2">
                <img src="../uploads/logo.png" alt="Click Brick" class="h-10 w-auto object-contain" onerror="this.style.display='none'; document.getElementById('sidebar-fallback').style.display='flex';">
                <div id="sidebar-fallback" style="display:none;" class="items-center gap-2">
                    <div class="bg-[#1967d2] text-white p-2 rounded-lg font-bold"><i class="fa-solid fa-house"></i></div>
                    <span class="text-lg font-black tracking-wider text-gray-900">CLICK BRICK</span>
                </div>
            </div>
            <nav class="space-y-1.5 text-xs font-semibold">
                <a href="dashboard" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-[#1967d2] hover:bg-blue-50/60 rounded-xl transition-all"><i class="fa-solid fa-chart-pie text-sm"></i> Dashboard</a>
                <a href="listings" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-[#1967d2] hover:bg-blue-50/60 rounded-xl transition-all"><i class="fa-solid fa-building text-sm"></i> Manage Listings</a>
                <a href="leads" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-[#1967d2] hover:bg-blue-50/60 rounded-xl transition-all"><i class="fa-solid fa-address-book text-sm"></i> All Leads</a>
                <a href="clients" class="flex items-center gap-3 py-3 px-4 bg-[#1967d2] text-white rounded-xl shadow-lg shadow-blue-600/20 transition-all font-bold"><i class="fa-solid fa-users text-sm"></i> Manage Clients</a>
                <a href="cms" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-[#1967d2] hover:bg-blue-50/60 rounded-xl transition-all"><i class="fa-solid fa-file-lines text-sm"></i> CMS (Pages)</a>
            </nav>
        </div>
        <div>
            <a href="../logout" class="flex items-center justify-center gap-2 py-3 px-4 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white rounded-xl font-bold text-xs transition-all border border-red-200"><i class="fa-solid fa-right-from-bracket"></i> Logout Portal</a>
        </div>
    </aside>

    <main class="flex-grow p-6 lg:p-10 overflow-y-auto">

        <header class="flex justify-between items-center mb-8 glass-card p-5 rounded-2xl shadow-sm">
            <div>
                <h1 class="text-base lg:text-lg font-black text-gray-900">Clients & Channel Partners 🤝</h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Manage registered brokers, client portal access, and lead sheet integrations mapped to listings.</p>
            </div>
            <a href="dashboard" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm">← Back to Dashboard</a>
        </header>

        <?php if($success): ?>
            <div class="bg-blue-50 text-[#1967d2] text-xs p-4 rounded-xl mb-6 font-semibold border border-blue-200 shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-base"></i> <?= htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 text-xs p-4 rounded-xl mb-6 font-semibold border border-red-200 shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-base"></i> <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="glass-card rounded-2xl p-6 shadow-sm mb-8">
            <h3 class="text-base font-bold text-gray-900 mb-4">Add New Client / Channel Partner Account</h3>
            <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Full Name</label>
                    <input type="text" name="name" required placeholder="Client Name" class="w-full bg-white/80 border border-gray-200 rounded-xl p-3 text-xs font-medium outline-none focus:ring-2 focus:ring-[#1967d2] shadow-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Email Address</label>
                    <input type="email" name="email" required placeholder="client@email.com" class="w-full bg-white/80 border border-gray-200 rounded-xl p-3 text-xs font-medium outline-none focus:ring-2 focus:ring-[#1967d2] shadow-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Phone Number</label>
                    <input type="text" name="phone" required placeholder="9876543210" class="w-full bg-white/80 border border-gray-200 rounded-xl p-3 text-xs font-medium outline-none focus:ring-2 focus:ring-[#1967d2] shadow-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Password</label>
                    <input type="text" name="password" required placeholder="Password" class="w-full bg-white/80 border border-gray-200 rounded-xl p-3 text-xs font-medium outline-none focus:ring-2 focus:ring-[#1967d2] shadow-sm">
                </div>
                <div class="flex items-end">
                    <button type="submit" name="add_client" class="w-full bg-[#1967d2] hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl transition shadow-md text-xs">Create Account</button>
                </div>
            </form>
        </div>

        <!-- Assign Sheet & Listing Modal -->
        <div id="sheet-modal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-3">
                    <h3 class="text-base font-black text-gray-900"><i class="fa-solid fa-file-excel text-emerald-600 mr-2"></i> Link Sheet & Listing for <span id="modal-client-name" class="text-[#1967d2]"></span></h3>
                    <button type="button" onclick="toggleSheetModal()" class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-gray-200"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form action="" method="POST" class="space-y-4 text-xs">
                    <input type="hidden" name="client_id" id="modal-client-id">
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Select Property Listing</label>
                        <select name="listing_id" id="modal-listing-select" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-[#1967d2]">
                            <option value="">-- Choose Listing --</option>
                        </select>
                        <p class="text-[10px] text-gray-400 mt-1">Is client ki listings upar dikhengi, baaki sab listings neeche "Other Listings" me.</p>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Google Sheet Public Link / CSV Endpoint</label>
                        <input type="url" name="sheet_link" id="modal-sheet-link" required placeholder="https://docs.google.com/spreadsheets/d/.../pub?output=csv" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-[#1967d2]">
                        <p class="text-[10px] text-gray-400 mt-1">Published CSV link paste karein (File → Share → Publish to web → CSV).</p>
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
                        <button type="button" onclick="toggleSheetModal()" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition">Cancel</button>
                        <button type="submit" name="assign_sheet" class="px-6 py-2.5 bg-[#1967d2] hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-md">Save & Sync Leads</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="glass-card rounded-2xl p-6 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Registered Users / Clients List</h3>
                    <p class="text-xs text-gray-500">List of all users from database with specific listings.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-gray-100/80 text-gray-500 uppercase font-bold border-b border-gray-200">
                            <th class="p-3.5">ID</th>
                            <th class="p-3.5">Name</th>
                            <th class="p-3.5">Email</th>
                            <th class="p-3.5">Phone</th>
                            <th class="p-3.5">Role</th>
                            <th class="p-3.5">Mapped Listing</th>
                            <th class="p-3.5">Lead Source / Sheet</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if($clients && mysqli_num_rows($clients) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($clients)): ?>
                                <tr class="hover:bg-gray-50/80 transition-all">
                                    <td class="p-3.5 font-bold text-gray-900">#<?= (int)$row['id']; ?></td>
                                    <td class="p-3.5 font-bold text-gray-900"><?= htmlspecialchars($row['name']); ?></td>
                                    <td class="p-3.5 text-gray-600"><?= htmlspecialchars($row['email']); ?></td>
                                    <td class="p-3.5 text-gray-600"><?= htmlspecialchars($row['phone']); ?></td>
                                    <td class="p-3.5 font-semibold text-purple-700"><?= htmlspecialchars($row['role']); ?></td>
                                    <td class="p-3.5 font-semibold text-gray-700">
                                        <?php if(!empty($row['listing_title'])): ?>
                                            <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md text-[11px] truncate max-w-[150px] inline-block align-bottom"><?= htmlspecialchars($row['listing_title']); ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400 italic">No Listing Mapped</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3.5 text-gray-500">
                                        <?php if(!empty($row['sheet_link'])): ?>
                                            <a href="<?= htmlspecialchars($row['sheet_link']); ?>" target="_blank" class="text-[#1967d2] font-bold hover:underline truncate max-w-[150px] inline-block align-bottom"><i class="fa-solid fa-link text-[10px] mr-1"></i> Connected Sheet</a>
                                        <?php else: ?>
                                            <span class="text-gray-400 italic">No Sheet Linked</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3.5 font-bold">
                                        <?php if($row['status'] == 'active'): ?>
                                            <span class="text-blue-700 bg-blue-100/80 px-2.5 py-1 rounded-full text-[11px]">Active</span>
                                        <?php else: ?>
                                            <span class="text-red-700 bg-red-100/80 px-2.5 py-1 rounded-full text-[11px]">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3.5 text-center space-x-1.5">
                                        <button type="button"
                                            onclick='openSheetModal(<?= (int)$row["id"]; ?>, <?= htmlspecialchars(json_encode($row["name"]), ENT_QUOTES); ?>, <?= (int)($row["listing_id"] ?? 0); ?>, <?= htmlspecialchars(json_encode($row["sheet_link"] ?? ""), ENT_QUOTES); ?>)'
                                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg font-bold shadow-sm transition-all inline-block">
                                            <i class="fa-solid fa-file-excel mr-1 text-[10px]"></i> Assign Listing & Sheet
                                        </button>
                                        <a href="clients?action=toggle&id=<?= (int)$row['id']; ?>" class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-lg font-bold shadow-sm transition-all inline-block">
                                            <?= ($row['status'] == 'active') ? 'Deactivate' : 'Activate'; ?>
                                        </a>
                                        <a href="clients?action=delete&id=<?= (int)$row['id']; ?>" onclick="return confirm('Are you sure you want to delete this user account?');" class="bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 px-3 py-1.5 rounded-lg font-bold transition-all inline-block">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="9" class="p-8 text-center text-gray-400 italic">No users found in database table.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const allListings = <?= json_encode($listings_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

        function addOption(parent, lst, selectedId) {
            const opt = document.createElement('option');
            opt.value = lst.id;
            opt.textContent = `${lst.title} (ID: ${lst.id})`;
            if (parseInt(lst.id) === parseInt(selectedId)) opt.selected = true;
            parent.appendChild(opt);
        }

        function openSheetModal(clientId, clientName, currentListingId, currentSheet) {
            document.getElementById('modal-client-id').value = clientId;
            document.getElementById('modal-client-name').innerText = clientName;
            document.getElementById('modal-sheet-link').value = currentSheet || '';

            const sel = document.getElementById('modal-listing-select');
            sel.innerHTML = '<option value="">-- Choose Listing --</option>';

            const own   = allListings.filter(l => parseInt(l.owner_id) === parseInt(clientId));
            const other = allListings.filter(l => parseInt(l.owner_id) !== parseInt(clientId));

            if (own.length) {
                const g = document.createElement('optgroup');
                g.label = "This Client's Listings";
                own.forEach(l => addOption(g, l, currentListingId));
                sel.appendChild(g);
            }
            if (other.length) {
                const g = document.createElement('optgroup');
                g.label = 'Other Listings';
                other.forEach(l => addOption(g, l, currentListingId));
                sel.appendChild(g);
            }

            document.getElementById('sheet-modal').classList.remove('hidden');
        }

        function toggleSheetModal() {
            document.getElementById('sheet-modal').classList.toggle('hidden');
        }
    </script>
</body>
</html>