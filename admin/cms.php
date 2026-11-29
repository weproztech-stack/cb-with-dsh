<?php
session_start();
include '../config/db.php';

// Check if logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login");
    exit();
}

$success = $error = '';

// Handle Form Submission for Updating CMS Content
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_page'])) {
    $page_key = mysqli_real_escape_string($conn, $_POST['page_key']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    // Check if page already exists in cms_pages table
    $check = mysqli_query($conn, "SELECT id FROM cms_pages WHERE page_key = '$page_key'");
    
    if (mysqli_num_rows($check) > 0) {
        $query = "UPDATE cms_pages SET title = '$title', content = '$content' WHERE page_key = '$page_key'";
    } else {
        $query = "INSERT INTO cms_pages (page_key, title, content) VALUES ('$page_key', '$title', '$content')";
    }

    if (mysqli_query($conn, $query)) {
        $success = "Page content updated successfully!";
    } else {
        $error = "Error updating content: " . mysqli_error($conn);
    }
}

// Fetch selected page or default to 'privacy'
$selected_key = isset($_GET['page']) ? mysqli_real_escape_string($conn, $_GET['page']) : 'privacy';
$page_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cms_pages WHERE page_key = '$selected_key'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Management - Click Brick Admin</title>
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
                <a href="dashboard" class="flex items-center gap-3 py-3 px-4 text-gray-600 hover:text-emerald-600 hover:bg-emerald-50/60 rounded-xl transition-all">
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
                <a href="cms" class="flex items-center gap-3 py-3 px-4 bg-emerald-600 text-white rounded-xl shadow-lg shadow-emerald-600/20 transition-all font-bold">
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
                <h1 class="text-base lg:text-lg font-black text-gray-900">Website Content Management (CMS) 📝</h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Edit text, policies, and information across website pages.</p>
            </div>
            <a href="dashboard" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm">← Back to Dashboard</a>
        </header>

        <!-- Alerts -->
        <?php if($success): ?>
            <div class="bg-emerald-50 text-emerald-700 text-xs p-4 rounded-xl mb-6 font-semibold border border-emerald-200 shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-base"></i> <?= $success; ?>
            </div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 text-xs p-4 rounded-xl mb-6 font-semibold border border-red-200 shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-base"></i> <?= $error; ?>
            </div>
        <?php endif; ?>

        <!-- Page Selector Tabs -->
        <div class="flex gap-2 mb-6">
            <a href="cms?page=privacy" class="px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-sm <?= ($selected_key == 'privacy') ? 'bg-emerald-600 text-white shadow-emerald-600/20' : 'glass-card text-gray-700 hover:bg-gray-50'; ?>">Privacy Policy</a>
            <a href="cms?page=terms" class="px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-sm <?= ($selected_key == 'terms') ? 'bg-emerald-600 text-white shadow-emerald-600/20' : 'glass-card text-gray-700 hover:bg-gray-50'; ?>">Terms & Conditions</a>
            <a href="cms?page=about" class="px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-sm <?= ($selected_key == 'about') ? 'bg-emerald-600 text-white shadow-emerald-600/20' : 'glass-card text-gray-700 hover:bg-gray-50'; ?>">About Us</a>
        </div>

        <!-- CMS Edit Form Box -->
        <div class="glass-card rounded-2xl p-6 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-6 capitalize">Editing: <?= str_replace('-', ' ', $selected_key); ?> Page</h3>
            <form action="" method="POST" class="space-y-5">
                <input type="hidden" name="page_key" value="<?= $selected_key; ?>">
                
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1.5">Page Title</label>
                    <input type="text" name="title" required value="<?= isset($page_data['title']) ? htmlspecialchars($page_data['title']) : ''; ?>" placeholder="Enter page heading" class="w-full bg-white/80 border border-gray-200 rounded-xl p-3 text-xs font-medium outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1.5">Page Content (HTML / Text)</label>
                    <textarea name="content" rows="12" required placeholder="Enter content here..." class="w-full bg-white/80 border border-gray-200 rounded-xl p-3 text-xs font-medium outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm font-mono"><?= isset($page_data['content']) ? htmlspecialchars($page_data['content']) : ''; ?></textarea>
                </div>

                <button type="submit" name="update_page" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 px-6 rounded-xl transition shadow-md text-xs">
                    Save Changes
                </button>
            </form>
        </div>
    </main>
</body>
</html>