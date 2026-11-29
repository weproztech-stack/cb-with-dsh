<?php
session_start();
include '../config/db.php';

// Check if logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login");
    exit();
}

// Handle Property Approval / Rejection Action across both listings/properties tables
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action']; 
    $status = ($action == 'approve') ? 'approved' : 'rejected';
    
    // Update status in both tables to be safe
    mysqli_query($conn, "UPDATE properties SET status = '$status' WHERE id = $id");
    mysqli_query($conn, "UPDATE listings SET status = '$status' WHERE id = $id");
    
    header("Location: dashboard");
    exit();
}

// Fetch live counts from database tables
$total_leads = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM leads"))['count'] ?? 0;

$prop_count_1 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM properties"))['count'] ?? 0;
$prop_count_2 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM listings"))['count'] ?? 0;
$total_properties = $prop_count_1 + $prop_count_2;

$total_clients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'client'"))['count'] ?? 0;

// Fetch pending properties awaiting approval from both tables with client/broker names
$pending_properties = mysqli_query($conn, "
    SELECT p.id, p.title, p.location, p.status, p.user_id as client_id, u.name as client_name, 'listings' as source_table 
    FROM listings p LEFT JOIN users u ON p.user_id = u.id WHERE p.status = 'pending' OR p.status = '' OR p.status IS NULL
    UNION
    SELECT pr.id, pr.title, pr.location, pr.status, pr.client_id, u.name as client_name, 'properties' as source_table 
    FROM properties pr LEFT JOIN users u ON pr.client_id = u.id WHERE pr.status = 'pending'
    ORDER BY id DESC
");

// Fetch recent enquiries and leads dynamically
$all_leads = mysqli_query($conn, "SELECT l.*, COALESCE(p.title, 'General Lead') as property_title FROM leads l LEFT JOIN listings p ON l.property_id = p.id ORDER BY l.created_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard - Click Brick</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts Inter -->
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

    <!-- Advanced Light Glassmorphism Sidebar -->
    <aside class="w-72 glass-sidebar p-6 flex flex-col justify-between hidden lg:flex sticky top-0 h-screen shadow-xl">
        <div class="space-y-8">
            <!-- Brand Logo Area -->
            <div class="flex items-center gap-3 px-2">
                <img src="../uploads/logo.png" alt="Click Brick" class="h-10 w-auto object-contain" onerror="this.style.display='none'; document.getElementById('sidebar-fallback').style.display='flex';">
                <div id="sidebar-fallback" style="display:none;" class="items-center gap-2">
                    <div class="bg-emerald-600 text-white p-2 rounded-lg font-bold"><i class="fa-solid fa-house"></i></div>
                    <span class="text-lg font-black tracking-wider text-gray-900">CLICK BRICK</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1.5 text-xs font-semibold">
                <a href="dashboard" class="flex items-center gap-3 py-3 px-4 bg-emerald-600 text-white rounded-xl shadow-lg shadow-emerald-600/20 transition-all font-bold">
                    <i class="fa-solid fa-chart-pie text-sm"></i> Dashboard
                </a>
                <a href="listings" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-emerald-600 hover:bg-emerald-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-building text-sm"></i> Manage Listings
                </a>
                <a href="leads" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-emerald-600 hover:bg-emerald-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-address-book text-sm"></i> All Leads
                </a>
                <a href="clients" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-emerald-600 hover:bg-emerald-50/60 rounded-xl transition-all">
                    <i class="fa-solid fa-users text-sm"></i> Manage Clients
                </a>
                <a href="cms" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-emerald-600 hover:bg-emerald-50/60 rounded-xl transition-all">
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
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 border border-emerald-200 flex items-center justify-center text-emerald-700 font-black">
                    <?= isset($_SESSION['user_name']) ? substr($_SESSION['user_name'], 0, 1) : 'A'; ?>
                </div>
                <div>
                    <h1 class="text-base lg:text-lg font-black text-gray-900">Welcome back, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?> ⚡</h1>
                    <p class="text-[11px] text-gray-500">Here is what's happening on Click Brick today.</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 px-3.5 py-1.5 rounded-full flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span> Super Admin
                </span>
            </div>
        </header>

        <!-- Stats Overview Grid (Fetched Live from DB) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <!-- Stat 1 -->
            <div class="glass-card p-6 rounded-2xl shadow-sm flex items-center justify-between transition hover:shadow-md">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Website Leads</p>
                    <h3 class="text-3xl font-black text-gray-900 mt-1"><?= $total_leads; ?></h3>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-100 border border-emerald-200 text-emerald-600 flex items-center justify-center text-2xl shadow-sm">
                    <i class="fa-solid fa-headset"></i>
                </div>
            </div>
            <!-- Stat 2 -->
            <div class="glass-card p-6 rounded-2xl shadow-sm flex items-center justify-between transition hover:shadow-md">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Properties</p>
                    <h3 class="text-3xl font-black text-gray-900 mt-1"><?= $total_properties; ?></h3>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-blue-100 border border-blue-200 text-blue-600 flex items-center justify-center text-2xl shadow-sm">
                    <i class="fa-solid fa-building"></i>
                </div>
            </div>
            <!-- Stat 3 -->
            <div class="glass-card p-6 rounded-2xl shadow-sm flex items-center justify-between transition hover:shadow-md">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Active Clients / Brokers</p>
                    <h3 class="text-3xl font-black text-gray-900 mt-1"><?= $total_clients; ?></h3>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-purple-100 border border-purple-200 text-purple-600 flex items-center justify-center text-2xl shadow-sm">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <!-- Pending Property Approvals Section -->
        <div class="glass-card rounded-2xl p-6 shadow-sm mb-10">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Pending Listings Approval</h3>
                    <p class="text-xs text-gray-500">Review and approve new properties submitted by all clients and brokers.</p>
                </div>
                <a href="listings" class="text-xs font-bold text-emerald-600 hover:underline">View All →</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-gray-100/80 text-gray-500 uppercase font-bold border-b border-gray-200">
                            <th class="p-3.5">Property Title</th>
                            <th class="p-3.5">Location</th>
                            <th class="p-3.5">Client / Broker</th>
                            <th class="p-3.5 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if($pending_properties && mysqli_num_rows($pending_properties) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($pending_properties)): ?>
                                <tr class="hover:bg-gray-50/80 transition-all">
                                    <td class="p-3.5 font-bold text-gray-900"><?= htmlspecialchars($row['title']); ?></td>
                                    <td class="p-3.5 text-gray-600"><?= htmlspecialchars($row['location']); ?></td>
                                    <td class="p-3.5 font-semibold text-emerald-600"><?= !empty($row['client_name']) ? htmlspecialchars($row['client_name']) : 'Admin Portal'; ?></td>
                                    <td class="p-3.5 text-center space-x-2">
                                        <a href="dashboard?action=approve&id=<?= $row['id']; ?>" class="bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1.5 rounded-lg font-bold shadow-sm transition-all inline-block">Approve</a>
                                        <a href="dashboard?action=reject&id=<?= $row['id']; ?>" class="bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 px-3 py-1.5 rounded-lg font-bold transition-all inline-block">Reject</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="p-8 text-center text-gray-400 italic">No pending listings awaiting approval.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Enquiries / Leads Section -->
        <div class="glass-card rounded-2xl p-6 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Recent Enquiries & Leads</h3>
                    <p class="text-xs text-gray-500">Latest leads captured from website forms and client listings.</p>
                </div>
                <a href="leads" class="text-xs font-bold text-emerald-600 hover:underline">View All Leads →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-gray-100/80 text-gray-500 uppercase font-bold border-b border-gray-200">
                            <th class="p-3.5">Customer Name</th>
                            <th class="p-3.5">Phone Number</th>
                            <th class="p-3.5">Project / Listing</th>
                            <th class="p-3.5">Message</th>
                            <th class="p-3.5">Date & Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if($all_leads && mysqli_num_rows($all_leads) > 0): ?>
                            <?php while($lead = mysqli_fetch_assoc($all_leads)): ?>
                                <tr class="hover:bg-gray-50/80 transition-all">
                                    <td class="p-3.5 font-bold text-gray-900"><?= htmlspecialchars($lead['name']); ?></td>
                                    <td class="p-3.5">
                                        <a href="tel:<?= $lead['phone']; ?>" class="text-emerald-600 hover:underline font-semibold flex items-center gap-1.5">
                                            <i class="fa-solid fa-phone text-[10px]"></i> <?= htmlspecialchars($lead['phone']); ?>
                                        </a>
                                    </td>
                                    <td class="p-3.5 font-medium text-gray-700"><?= htmlspecialchars($lead['property_title']); ?></td>
                                    <td class="p-3.5 text-gray-600"><?= htmlspecialchars($lead['message'] ?? 'N/A'); ?></td>
                                    <td class="p-3.5 text-gray-400"><?= $lead['created_at']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="p-8 text-center text-gray-400 italic">No recent leads found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</body>
</html>