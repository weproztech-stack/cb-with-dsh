<?php
session_start();
include '../config/db.php';

// Check if logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login");
    exit();
}

$admin_id = $_SESSION['user_id'];
$success_msg = $error_msg = '';

// Handle Create New Listing Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_listing'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $size = mysqli_real_escape_string($conn, $_POST['size']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $amenities = isset($_POST['amenities']) ? implode(',', $_POST['amenities']) : '';
    $amenities_escaped = mysqli_real_escape_string($conn, $amenities);
    $nearby = mysqli_real_escape_string($conn, $_POST['nearby']);
    $status = 'approved';

    @mysqli_query($conn, "CREATE TABLE IF NOT EXISTS properties (
        id INT AUTO_INCREMENT PRIMARY KEY,
        client_id INT DEFAULT 0,
        title VARCHAR(255) NOT NULL,
        category VARCHAR(100) NOT NULL,
        location VARCHAR(255) NOT NULL,
        size VARCHAR(50) NOT NULL,
        price VARCHAR(100) DEFAULT NULL,
        description TEXT NOT NULL,
        amenities TEXT DEFAULT NULL,
        nearby VARCHAR(255) DEFAULT NULL,
        status VARCHAR(50) DEFAULT 'approved',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $insert_query = "INSERT INTO properties (client_id, title, category, location, size, price, description, amenities, nearby, status) 
                     VALUES ('$admin_id', '$title', '$category', '$location', '$size', '$price', '$description', '$amenities_escaped', '$nearby', '$status')";
    
    if (mysqli_query($conn, $insert_query)) {
        $success_msg = "Property listing created successfully!";
    } else {
        $error_msg = "Error creating listing: " . mysqli_error($conn);
    }
}

// Handle Actions (Approve, Reject, Delete)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    $source = isset($_GET['source']) ? $_GET['source'] : 'properties';
    
    $target_table = ($source == 'listings') ? 'listings' : 'properties';

    if ($action == 'approve') {
        mysqli_query($conn, "UPDATE $target_table SET status = 'approved' WHERE id = $id");
    } elseif ($action == 'reject') {
        mysqli_query($conn, "UPDATE $target_table SET status = 'rejected' WHERE id = $id");
    } elseif ($action == 'delete') {
        mysqli_query($conn, "DELETE FROM $target_table WHERE id = $id");
    }
    
    header("Location: listings");
    exit();
}

// Separate safe fetches to ensure properties from both tables appear without fail
$listings_array = [];

// 1. Fetch from 'properties' table
$res_props = mysqli_query($conn, "SELECT p.*, u.name as client_name, u.email as client_email, 'properties' as source_table FROM properties p LEFT JOIN users u ON p.client_id = u.id");
if($res_props) {
    while($row = mysqli_fetch_assoc($res_props)) {
        $listings_array[] = $row;
    }
}

// 2. Fetch from 'listings' table
$res_list = mysqli_query($conn, "SELECT l.*, u.name as client_name, u.email as client_email, 'listings' as source_table FROM listings l LEFT JOIN users u ON l.user_id = u.id");
if($res_list) {
    while($row = mysqli_fetch_assoc($res_list)) {
        // Map user_id to client_id if needed
        if(!isset($row['client_id']) && isset($row['user_id'])) {
            $row['client_id'] = $row['user_id'];
        }
        $listings_array[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Listings - Click Brick Admin</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts Urbanist -->
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Urbanist', sans-serif; }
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
<body class="bg-gradient-to-br from-slate-50 via-blue-50/20 to-slate-100 text-gray-800 flex min-h-screen selection:bg-[#1967d2] selection:text-white">

    <!-- Advanced Light Glassmorphism Sidebar -->
    <aside class="w-72 glass-sidebar p-6 flex flex-col justify-between hidden lg:flex sticky top-0 h-screen shadow-xl">
        <div class="space-y-8">
            <!-- Brand Logo Area -->
            <div class="flex items-center gap-3 px-2">
                <img src="../uploads/logo.png" alt="Click Brick" class="h-10 w-auto object-contain" onerror="this.style.display='none'; document.getElementById('sidebar-fallback').style.display='flex';">
                <div id="sidebar-fallback" style="display:none;" class="items-center gap-2">
                    <div class="bg-[#1967d2] text-white p-2 rounded-lg font-bold"><i class="fa-solid fa-house"></i></div>
                    <span class="text-lg font-black tracking-wider text-gray-900">CLICK BRICK</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1.5 text-xs font-semibold">
                <a href="dashboard" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-[#1967d2] hover:bg-blue-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-chart-pie text-sm"></i> Dashboard
                </a>
                <a href="listings" class="flex items-center gap-3 py-3 px-4 bg-[#1967d2] text-white rounded-xl shadow-lg shadow-blue-600/20 transition-all font-bold">
                    <i class="fa-solid fa-building text-sm"></i> Manage Listings
                </a>
                <a href="leads" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-[#1967d2] hover:bg-blue-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-address-book text-sm"></i> All Leads
                </a>
                <a href="clients" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-[#1967d2] hover:bg-blue-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-users text-sm"></i> Manage Clients
                </a>
                <a href="cms" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-[#1967d2] hover:bg-blue-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-file-lines text-sm"></i> CMS (Pages)
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer / Logout -->
        <div>
            <a href="../logout" class="flex items-center justify-center gap-2 py-3 px-4 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white rounded-xl font-bold text-xs transition-all border border-red-200">
                <i class="fa-solid fa-right-from-bracket"></i> Logout Portal
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-grow p-6 lg:p-10 overflow-y-auto">
        
        <!-- Top Bar -->
        <header class="flex justify-between items-center mb-8 glass-card p-5 rounded-2xl shadow-sm">
            <div>
                <h1 class="text-base lg:text-lg font-black text-gray-900">Manage All Property Listings 🏢</h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Review, approve, reject, or create new property listings from database tables.</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="toggleCreateModal()" class="bg-[#1967d2] hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-plus text-[10px]"></i> Create Listing
                </button>
                <a href="dashboard" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm">← Back to Dashboard</a>
            </div>
        </header>

        <!-- Alerts -->
        <?php if($success_msg): ?>
            <div class="bg-blue-50 text-[#1967d2] text-xs p-4 rounded-xl mb-6 font-semibold border border-blue-200 shadow-sm"><?= $success_msg; ?></div>
        <?php endif; ?>
        <?php if($error_msg): ?>
            <div class="bg-red-50 text-red-600 text-xs p-4 rounded-xl mb-6 font-semibold border border-red-200 shadow-sm"><?= $error_msg; ?></div>
        <?php endif; ?>

        <!-- Create Listing Modal Container -->
        <div id="create-modal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-3">
                    <h3 class="text-base font-black text-gray-900"><i class="fa-solid fa-circle-plus text-[#1967d2] mr-2"></i> Create Detailed Property Listing</h3>
                    <button onclick="toggleCreateModal()" class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-gray-200"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form action="" method="POST" class="space-y-4 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-gray-700 uppercase mb-1">Property Title</label>
                            <input type="text" name="title" required placeholder="e.g. Main Kursi Road Commercial Plot" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-[#1967d2]">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 uppercase mb-1">Category</label>
                            <select name="category" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-[#1967d2]">
                                <option value="residential-plots">Residential Plots</option>
                                <option value="residential-villas">Residential Villas</option>
                                <option value="residential-apartments">Residential Apartments</option>
                                <option value="commercial-plots">Commercial Plots</option>
                                <option value="commercial-shops">Commercial Shops</option>
                                <option value="commercial-offices">Commercial Offices</option>
                                <option value="warehouse">Warehouse / Land</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-gray-700 uppercase mb-1">Location</label>
                            <input type="text" name="location" required placeholder="e.g. Saihara Village, Lucknow" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-[#1967d2]">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 uppercase mb-1">Size (Sq.Ft.)</label>
                            <input type="text" name="size" required placeholder="e.g. 13000" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-[#1967d2]">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 uppercase mb-1">Price (₹)</label>
                            <input type="text" name="price" placeholder="e.g. 4500000" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-[#1967d2]">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Description / About Site</label>
                        <textarea name="description" rows="3" required placeholder="Enter detailed description of the property..." class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-[#1967d2]"></textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-2">Amenities / Perks Included</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-[11px] font-semibold text-gray-600">
                            <label class="flex items-center gap-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200 cursor-pointer"><input type="checkbox" name="amenities[]" value="Swimming Pool" class="rounded"> Swimming Pool</label>
                            <label class="flex items-center gap-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200 cursor-pointer"><input type="checkbox" name="amenities[]" value="Modern Gym" class="rounded"> Modern Gym</label>
                            <label class="flex items-center gap-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200 cursor-pointer"><input type="checkbox" name="amenities[]" value="24/7 Security" class="rounded"> 24/7 Security</label>
                            <label class="flex items-center gap-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200 cursor-pointer"><input type="checkbox" name="amenities[]" value="Car Parking" class="rounded"> Car Parking</label>
                            <label class="flex items-center gap-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200 cursor-pointer"><input type="checkbox" name="amenities[]" value="Green Park" class="rounded"> Green Park</label>
                            <label class="flex items-center gap-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200 cursor-pointer"><input type="checkbox" name="amenities[]" value="Power Backup" class="rounded"> Power Backup</label>
                            <label class="flex items-center gap-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200 cursor-pointer"><input type="checkbox" name="amenities[]" value="Kids Play Area" class="rounded"> Kids Play Area</label>
                            <label class="flex items-center gap-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200 cursor-pointer"><input type="checkbox" name="amenities[]" value="Wide Roads" class="rounded"> Wide Roads</label>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Near By Locations / Highlights</label>
                        <input type="text" name="nearby" placeholder="e.g. Integral University (2.5 KM), Kursi Road Highway (0.5 KM)" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-[#1967d2]">
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
                        <button type="button" onclick="toggleCreateModal()" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition">Cancel</button>
                        <button type="submit" name="create_listing" class="px-6 py-2.5 bg-[#1967d2] hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-md">Publish Listing</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Unified Listings Table Box -->
        <div class="glass-card rounded-2xl p-6 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Property Inventory (All Database Records)</h3>
                    <p class="text-xs text-gray-500">Showing all properties posted across the platform.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-gray-100/80 text-gray-500 uppercase font-bold border-b border-gray-200">
                            <th class="p-3.5">Title</th>
                            <th class="p-3.5">Category</th>
                            <th class="p-3.5">Location</th>
                            <th class="p-3.5">Submitted By</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if(!empty($listings_array)): ?>
                            <?php foreach($listings_array as $row): 
                                $src = isset($row['source_table']) ? $row['source_table'] : 'properties';
                            ?>
                                <tr class="hover:bg-gray-50/80 transition-all">
                                    <td class="p-3.5 font-bold text-gray-900">
                                        <a href="../property-detail.php?id=<?= $row['id']; ?>" target="_blank" class="hover:text-[#1967d2] hover:underline"><?= htmlspecialchars($row['title']); ?></a>
                                    </td>
                                    <td class="p-3.5 text-gray-600 capitalize"><?= str_replace('-', ' ', $row['category'] ?? 'Plot'); ?></td>
                                    <td class="p-3.5 text-gray-600"><?= htmlspecialchars($row['location'] ?? 'Lucknow'); ?></td>
                                    <td class="p-3.5">
                                        <span class="font-semibold text-gray-800"><?= !empty($row['client_name']) ? htmlspecialchars($row['client_name']) : 'Admin Portal'; ?></span>
                                        <?php if(!empty($row['client_email'])): ?>
                                            <span class="block text-[10px] text-gray-400"><?= htmlspecialchars($row['client_email']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3.5 font-bold">
                                        <?php 
                                            $st = strtolower(trim($row['status'] ?? 'approved'));
                                            if($st == 'approved' || $st == ''): 
                                        ?>
                                            <span class="text-blue-700 bg-blue-100/80 px-2.5 py-1 rounded-full text-[11px]">Approved</span>
                                        <?php elseif($st == 'rejected'): ?>
                                            <span class="text-red-700 bg-red-100/80 px-2.5 py-1 rounded-full text-[11px]">Rejected</span>
                                        <?php else: ?>
                                            <span class="text-amber-700 bg-amber-100/80 px-2.5 py-1 rounded-full text-[11px]">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3.5 text-center space-x-1">
                                        <a href="listings?action=approve&id=<?= $row['id']; ?>&source=<?= $src; ?>" class="bg-[#1967d2] hover:bg-blue-700 text-white px-2.5 py-1 rounded-lg font-bold shadow-sm transition-all inline-block">Approve</a>
                                        <a href="listings?action=reject&id=<?= $row['id']; ?>&source=<?= $src; ?>" class="bg-amber-500 hover:bg-amber-600 text-white px-2.5 py-1 rounded-lg font-bold shadow-sm transition-all inline-block">Reject</a>
                                        <a href="listings?action=delete&id=<?= $row['id']; ?>&source=<?= $src; ?>" onclick="return confirm('Are you sure you want to delete this listing?');" class="bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 px-2.5 py-1 rounded-lg font-bold transition-all inline-block">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="p-8 text-center text-gray-400 italic">No property listings found in database.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- Modal Toggle Script -->
    <script>
        function toggleCreateModal() {
            const modal = document.getElementById('create-modal');
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
            } else {
                modal.classList.add('hidden');
            }
        }
    </script>
</body>
</html>