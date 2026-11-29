<?php
session_start();
include '../config/db.php';

// Check if logged in as client
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'client') {
    header("Location: ../login");
    exit();
}

$client_id = $_SESSION['user_id'];
$username = $_SESSION['user_name'] ?? 'Client';
$listing_id = isset($_GET['listing_id']) ? intval($_GET['listing_id']) : 0;

// Filter leads by specific listing if provided
$listing_filter = ($listing_id > 0) ? "AND l.property_id = $listing_id" : "";

// Fetch leads from database for this client and specific listing
$query = "SELECT l.*, COALESCE(p.title, 'General Lead') as property_title FROM leads l LEFT JOIN listings p ON l.property_id = p.id WHERE l.client_id = $client_id $listing_filter ORDER BY l.created_at DESC";
$leads_result = mysqli_query($conn, $query);
$total_leads_count = ($leads_result) ? mysqli_num_rows($leads_result) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listing Leads - Click Brick</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; }
    </style>
</head>
<body class="bg-white text-gray-800 flex min-h-screen selection:bg-blue-600 selection:text-white">

    <!-- Included Sidebar Component -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-grow p-5 lg:p-8 overflow-y-auto">
        
        <!-- Top Bar / Welcome Header -->
        <header class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Listing Leads</h1>
                <p class="text-xs font-medium text-gray-600 mt-0.5">
                    <span class="text-[#e91e63] font-semibold">@<?= htmlspecialchars($username); ?></span> displaying leads for selected property.
                </p>
            </div>
            <a href="listings" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold transition">← Back to Listings</a>
        </header>

        <!-- Top Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3.5 mb-6">
            <div class="bg-[#f1f3f5] p-3.5 rounded-xl flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-xs flex-shrink-0">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-gray-900"><?= $total_leads_count; ?> Lead's</h3>
                        <p class="text-[10px] text-gray-500">Total Leads For This Listing</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leads Table Box -->
        <div class="bg-[#f1f3f5] rounded-xl p-3 shadow-sm mb-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[11px]">
                    <thead>
                        <tr class="text-gray-500 uppercase border-b border-gray-200 font-bold">
                            <th class="p-2.5">Name</th>
                            <th class="p-2.5">Project / Listing</th>
                            <th class="p-2.5">Status</th>
                            <th class="p-2.5">Contact Phone</th>
                            <th class="p-2.5 text-center">Stage</th>
                            <th class="p-2.5 text-center">Interest Rate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200/60">
                        <?php if($leads_result && mysqli_num_rows($leads_result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($leads_result)): ?>
                                <tr class="hover:bg-gray-200/50 transition">
                                    <td class="p-2.5 flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center text-[10px] font-bold">
                                            <?= strtoupper(substr($row['name'], 0, 1)); ?>
                                        </div>
                                        <span class="font-bold text-gray-900"><?= htmlspecialchars($row['name']); ?></span>
                                    </td>
                                    <td class="p-2.5 text-gray-600 font-medium">
                                        <?= htmlspecialchars($row['property_title']); ?>
                                    </td>
                                    <td class="p-2.5">
                                        <span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full text-[10px] font-bold">Active</span>
                                    </td>
                                    <td class="p-2.5">
                                        <span class="bg-blue-100 text-blue-700 px-2.5 py-1 rounded-lg text-[10px] font-semibold"><?= htmlspecialchars($row['phone']); ?></span>
                                    </td>
                                    <td class="p-2.5 text-center text-gray-500">
                                        <i class="fa-solid fa-flag text-blue-500 mr-1"></i> Round 2
                                    </td>
                                    <td class="p-2.5 text-center">
                                        <span class="bg-emerald-500 text-white px-2.5 py-1 rounded-lg font-bold text-[10px]">
                                            <i class="fa-solid fa-phone mr-1"></i> Connected
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-500 italic">
                                    No leads available for this listing yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</body>
</html>