<!-- Dark Sidebar Component -->
<aside class="w-60 bg-[#121619] text-gray-300 p-5 flex flex-col justify-between hidden lg:flex sticky top-0 h-screen shadow-2xl flex-shrink-0">
    <div class="space-y-6">
        <!-- Brand Logo Area -->
        <div class="flex items-center gap-2.5 px-1 py-2">
            <img src="../uploads/Blue.png" alt="Click Brick" class="h-9 w-auto object-contain" onerror="this.style.display='none'; document.getElementById('sidebar-logo-fallback').style.display='flex';">
            <div id="sidebar-logo-fallback" style="display:none;" class="items-center gap-2">
                <div class="bg-blue-600 text-white p-1.5 rounded-lg font-black text-xs tracking-wider">CB</div>
                <span class="text-xs font-black tracking-widest text-white">CLICK BRICK</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="space-y-1.5 text-[11px] font-semibold">
            <a href="dashboard" class="flex items-center gap-2.5 py-2.5 px-3 <?= (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-md shadow-blue-600/30 font-bold rounded-xl' : 'text-gray-400 hover:text-white hover:bg-white/5 rounded-xl'; ?> transition-all">
                <i class="fa-solid fa-house text-xs"></i> Dashboard
            </a>
            <a href="lead-pool" class="flex items-center gap-2.5 py-2.5 px-3 <?= (basename($_SERVER['PHP_SELF']) == 'lead-pool.php') ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-md shadow-blue-600/30 font-bold rounded-xl' : 'text-gray-400 hover:text-white hover:bg-white/5 rounded-xl'; ?> transition-all">
                <i class="fa-solid fa-layer-group text-xs"></i> Lead Pool
            </a>

            <div class="pt-3 pb-1 px-3 text-[9px] font-extrabold uppercase tracking-wider text-gray-500">CB LISTING</div>
            <a href="listings" class="flex items-center gap-2.5 py-2 px-3 text-gray-400 hover:text-white hover:bg-white/5 rounded-xl transition-all pl-6 <?= (basename($_SERVER['PHP_SELF']) == 'listings.php') ? 'text-white font-bold bg-white/5' : ''; ?>">
                <i class="fa-solid fa-list text-[10px]"></i> All Listings
            </a>
            <!-- Trigger Modal for New Listing -->
            <a href="#" onclick="toggleModal(); return false;" class="flex items-center gap-2.5 py-2 px-3 text-gray-400 hover:text-white hover:bg-white/5 rounded-xl transition-all pl-6">
                <i class="fa-solid fa-plus text-[10px]"></i> Create a New Listing
            </a>

            <div class="pt-3 pb-1 px-3 text-[9px] font-extrabold uppercase tracking-wider text-gray-500">FINANCE & OPS</div>
            <a href="billing" class="flex items-center gap-2.5 py-2.5 px-3 text-gray-400 hover:text-white hover:bg-white/5 rounded-xl transition-all">
                <i class="fa-solid fa-file-invoice-dollar text-xs"></i> CB Billing
            </a>
            <a href="incoming" class="flex items-center gap-2.5 py-2.5 px-3 text-gray-400 hover:text-white hover:bg-white/5 rounded-xl transition-all">
                <i class="fa-solid fa-arrow-down-right text-xs"></i> CB Incoming
            </a>
        </nav>
    </div>

    <div>
        <a href="../logout" class="flex items-center justify-center gap-2 py-2.5 px-3 bg-red-500/10 hover:bg-red-600 text-red-400 hover:text-white rounded-xl font-bold text-[11px] transition-all border border-red-500/20">
            <i class="fa-solid fa-right-from-bracket"></i> Logout Portal
        </a>
    </div>
</aside>