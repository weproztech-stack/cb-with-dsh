<?php
include 'config/db.php';
include 'includes/props.php';

$db_errors = [];
$all_props = get_public_properties($conn, $db_errors);
$trending = array_slice($all_props, 0, 4);

$locations = [];
foreach ($all_props as $p) {
    $loc = trim($p['location'] ?? '');
    if ($loc !== '' && !in_array($loc, $locations)) $locations[] = $loc;
}
$locations = array_slice($locations, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Click Brick - Real Estate & Plots Portal</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts Urbanist -->
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Urbanist', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<?php
include 'includes/header.php';
?>

    <!-- Hero Section with Advanced Dynamic Search (Hero Image from uploads/hero.png) -->
    <section class="relative bg-cover bg-center py-20 px-4" style="background-image: url('uploads/hero.png');">
        <div class="absolute inset-0 bg-black/45"></div>

        <div class="relative max-w-5xl mx-auto text-center text-white mb-10 z-10">
            <h2 class="text-4xl md:text-5xl font-black mb-3">Turning Clicks into keys</h2>
            <p class="text-lg md:text-xl font-medium opacity-90">List | Lead | Lock.</p>
        </div>

        <div class="relative max-w-4xl mx-auto bg-white rounded-lg shadow-2xl p-6 text-gray-800 z-10">

            <form action="search.php" method="GET" class="space-y-4">

                <input type="hidden" name="status_type" id="status-type-input" value="buy">

                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">

                    <!-- Buy / Rent Switcher -->
                    <div class="md:col-span-4 flex bg-gray-100 p-1 rounded-lg">
                        <button type="button" id="btn-buy" onclick="switchStatusType('buy')" class="flex-1 py-2.5 text-xs font-bold bg-white shadow-sm rounded-md text-[#1967d2] transition">Buy</button>
                        <button type="button" id="btn-rent" onclick="switchStatusType('rent')" class="flex-1 py-2.5 text-xs font-bold text-gray-600 hover:text-[#1967d2] transition">Rent</button>
                    </div>

                    <!-- Location Input -->
                    <div class="md:col-span-5 relative flex items-center">
                        <span class="absolute left-4 text-[#1967d2]"><i class="fa-solid fa-location-dot"></i></span>
                        <input type="text" name="location" placeholder="Enter location (e.g. Kursi Road, Lucknow)" class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1967d2]">
                    </div>

                    <!-- Search Button -->
                    <div class="md:col-span-3">
                        <button type="submit" class="w-full h-full bg-[#1967d2] hover:bg-blue-700 text-white font-bold py-3.5 px-6 rounded-lg transition shadow-md flex items-center justify-center space-x-2">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Search</span>
                        </button>
                    </div>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1 relative">

                    <!-- Category Selector -->
                    <div class="relative">
                        <input type="hidden" name="category" id="selected-category-input" value="">
                        <div onclick="toggleCategoryDropdown()" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3.5 text-sm font-medium flex justify-between items-center cursor-pointer hover:border-[#1967d2] transition">
                            <span id="dropdown-selected-text" class="text-gray-700 font-semibold">All Categories</span>
                            <i class="fa-solid fa-chevron-down text-xs text-gray-500"></i>
                        </div>

                        <div id="category-modal" class="absolute top-full left-0 mt-2 w-full sm:w-[420px] bg-white rounded-xl shadow-2xl border border-gray-100 p-5 z-50 hidden">
                            <div class="grid grid-cols-2 gap-2 bg-gray-100 p-1.5 rounded-lg mb-4">
                                <button type="button" id="tab-res" onclick="switchModalTab('residential')" class="py-2 text-xs font-bold bg-white rounded-lg text-[#1967d2] shadow-sm transition">Residential</button>
                                <button type="button" id="tab-com" onclick="switchModalTab('commercial')" class="py-2 text-xs font-bold text-gray-600 hover:text-[#1967d2] transition">Commercial</button>
                            </div>

                            <div id="modal-options-grid" class="grid grid-cols-2 gap-2.5 max-h-56 overflow-y-auto pr-1"></div>

                            <div class="flex gap-2 mt-4 pt-3 border-t border-gray-100">
                                <button type="button" onclick="resetCategorySelection()" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-lg transition">Reset</button>
                                <button type="button" onclick="toggleCategoryDropdown()" class="flex-1 py-2.5 bg-[#1967d2] hover:bg-blue-700 text-white font-bold text-xs rounded-lg transition shadow-md">Done</button>
                            </div>
                        </div>
                    </div>

                    <!-- Size Filter -->
                    <select name="size" class="bg-gray-50 border border-gray-200 rounded-lg p-3.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#1967d2]">
                        <option value="">Plot Size</option>
                        <option value="13000">13,000+ Sq.Ft.</option>
                        <option value="20000">20,000+ Sq.Ft.</option>
                        <option value="40000">40,000+ Sq.Ft.</option>
                    </select>

                    <!-- Price Filter -->
                    <div class="relative">
                        <div onclick="togglePriceDropdown()" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3.5 text-sm font-medium flex justify-between items-center cursor-pointer hover:border-[#1967d2] transition">
                            <span id="price-dropdown-text" class="text-gray-700 font-semibold">Price (₹)</span>
                            <i class="fa-solid fa-chevron-down text-xs text-gray-500"></i>
                        </div>

                        <div id="price-modal" class="absolute top-full left-0 sm:left-auto sm:right-0 mt-2 w-full sm:w-[320px] bg-white rounded-xl shadow-2xl border border-gray-100 p-5 z-50 hidden">
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Minimum</label>
                                    <input type="number" name="min_price" id="min-price-input" placeholder="0" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-2.5 text-sm font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#1967d2]">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Maximum</label>
                                    <input type="number" name="max_price" id="max-price-input" placeholder="Any" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-2.5 text-sm font-semibold text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#1967d2]">
                                </div>
                            </div>

                            <div class="flex gap-2 pt-3 border-t border-gray-100">
                                <button type="button" onclick="resetPriceSelection()" class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-lg transition">Reset</button>
                                <button type="button" onclick="applyPriceSelection()" class="flex-1 py-2.5 bg-[#1967d2] hover:bg-blue-700 text-white font-bold text-xs rounded-lg transition shadow-md">Done</button>
                            </div>
                        </div>
                    </div>

                </div>

            </form>

        </div>
    </section>

    <!-- Dropdown Script Handlers -->
    <script>
        function switchStatusType(type) {
            document.getElementById('status-type-input').value = type;
            const btnBuy = document.getElementById('btn-buy');
            const btnRent = document.getElementById('btn-rent');
            if (type === 'buy') {
                btnBuy.className = "flex-1 py-2.5 text-xs font-bold bg-white shadow-sm rounded-md text-[#1967d2] transition";
                btnRent.className = "flex-1 py-2.5 text-xs font-bold text-gray-600 hover:text-[#1967d2] transition";
            } else {
                btnRent.className = "flex-1 py-2.5 text-xs font-bold bg-white shadow-sm rounded-md text-[#1967d2] transition";
                btnBuy.className = "flex-1 py-2.5 text-xs font-bold text-gray-600 hover:text-[#1967d2] transition";
            }
        }

        let currentTab = 'residential';
        let selectedValue = '';
        let selectedLabel = '';

        const residentialOptions = [
            { id: 'plots', label: 'Plots' },
            { id: 'villas', label: 'Villas' },
            { id: 'apartments', label: 'Apartments' },
            { id: 'land', label: 'Land' },
            { id: 'building', label: 'Building' }
        ];

        const commercialOptions = [
            { id: 'plots', label: 'Commercial Plots' },
            { id: 'shops', label: 'Shops' },
            { id: 'offices', label: 'Offices' },
            { id: 'warehouse', label: 'Warehouse' }
        ];

        function toggleCategoryDropdown() {
            document.getElementById('category-modal').classList.toggle('hidden');
            document.getElementById('price-modal').classList.add('hidden');
        }

        function togglePriceDropdown() {
            document.getElementById('price-modal').classList.toggle('hidden');
            document.getElementById('category-modal').classList.add('hidden');
        }

        function switchModalTab(tab) {
            currentTab = tab;
            const tabRes = document.getElementById('tab-res');
            const tabCom = document.getElementById('tab-com');

            if (tab === 'residential') {
                tabRes.className = "py-2 text-xs font-bold bg-white rounded-lg text-[#1967d2] shadow-sm transition";
                tabCom.className = "py-2 text-xs font-bold text-gray-600 hover:text-[#1967d2] transition";
            } else {
                tabCom.className = "py-2 text-xs font-bold bg-white rounded-lg text-[#1967d2] shadow-sm transition";
                tabRes.className = "py-2 text-xs font-bold text-gray-600 hover:text-[#1967d2] transition";
            }
            renderOptions();
        }

        function renderOptions() {
            const grid = document.getElementById('modal-options-grid');
            const options = currentTab === 'residential' ? residentialOptions : commercialOptions;
            const activeKey = selectedValue ? `${currentTab}-${selectedValue}` : '';

            grid.innerHTML = '';
            options.forEach(opt => {
                const isActive = activeKey === `${currentTab}-${opt.id}`;
                const btn = document.createElement('div');
                btn.className = `p-2.5 rounded-lg border text-xs font-bold flex items-center justify-between cursor-pointer transition ${isActive ? 'border-[#1967d2] bg-blue-50 text-[#1967d2]' : 'border-gray-200 hover:bg-gray-50 text-gray-700'}`;
                btn.innerHTML = `
                    <span>${opt.label}</span>
                    <div class="w-3.5 h-3.5 rounded-sm border flex items-center justify-center ${isActive ? 'border-[#1967d2] bg-[#1967d2] text-white' : 'border-gray-300'}">
                        ${isActive ? '<i class="fa-solid fa-check text-[7px]"></i>' : ''}
                    </div>
                `;
                btn.onclick = () => selectOption(opt.id, opt.label);
                grid.appendChild(btn);
            });
        }

        function selectOption(id, label) {
            selectedValue = id;
            selectedLabel = label;
            document.getElementById('selected-category-input').value = `${currentTab}-${id}`;
            document.getElementById('dropdown-selected-text').innerText = `${currentTab.charAt(0).toUpperCase() + currentTab.slice(1)}: ${label}`;
            renderOptions();
        }

        function resetCategorySelection() {
            selectedValue = '';
            selectedLabel = '';
            document.getElementById('selected-category-input').value = '';
            document.getElementById('dropdown-selected-text').innerText = 'All Categories';
            switchModalTab('residential');
        }

        function applyPriceSelection() {
            const min = document.getElementById('min-price-input').value;
            const max = document.getElementById('max-price-input').value;
            const textElem = document.getElementById('price-dropdown-text');

            if (min && max) {
                textElem.innerText = `₹${min} - ₹${max}`;
            } else if (min) {
                textElem.innerText = `Min: ₹${min}`;
            } else if (max) {
                textElem.innerText = `Max: ₹${max}`;
            } else {
                textElem.innerText = `Price (₹)`;
            }
            togglePriceDropdown();
        }

        function resetPriceSelection() {
            document.getElementById('min-price-input').value = '';
            document.getElementById('max-price-input').value = '';
            document.getElementById('price-dropdown-text').innerText = `Price (₹)`;
        }

        window.addEventListener('click', function(e) {
            const catModal = document.getElementById('category-modal');
            const priceModal = document.getElementById('price-modal');
            const catTrigger = document.getElementById('dropdown-selected-text').parentElement.parentElement;
            const priceTrigger = document.getElementById('price-dropdown-text').parentElement.parentElement;

            if (!catTrigger.contains(e.target)) catModal.classList.add('hidden');
            if (!priceTrigger.contains(e.target)) priceModal.classList.add('hidden');
        });

        window.addEventListener('DOMContentLoaded', () => {
            renderOptions();
        });
    </script>
 <section class="max-w-6xl mx-auto pt-8 pb-12 px-4">
        <div class="bg-[#1967d2] rounded-lg p-6 md:p-8 flex flex-col md:flex-row items-center justify-between text-white shadow-lg relative overflow-hidden">
            <div class="flex items-center space-x-6 mb-6 md:mb-0">
                <div>
                    <span class="inline-block bg-white/20 text-white text-[10px] font-extrabold px-2.5 py-0.5 rounded uppercase tracking-wider mb-1">SALE & RENT</span>
                    <h3 class="text-xl md:text-2xl font-black text-white">Sell or Rent Your Property with Confidence</h3>
                    <p class="text-xs text-blue-100 mt-1 opacity-95">Connect with a trusted agent to secure the best deal, faster.</p>
                </div>
            </div>
            <div>
                <a href="search.php" class="bg-white hover:bg-gray-100 text-[#1967d2] font-bold py-2.5 px-5 rounded-lg shadow transition flex items-center space-x-2 text-xs">
                    <span>Get Started</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Browse Trending Properties Section -->
    <section class="max-w-6xl mx-auto py-10 px-4">
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
            <h2 class="text-2xl md:text-3xl font-black text-gray-900">Browse Trending Properties in Lucknow</h2>
            
            <div class="flex flex-wrap gap-2 mt-3 md:mt-0 text-xs font-bold">
                <a href="search.php" class="px-3.5 py-1.5 bg-[#1967d2] text-white rounded-md shadow-sm">All Locations</a>
                <?php if($locations_result && mysqli_num_rows($locations_result) > 0): ?>
                    <?php while($loc = mysqli_fetch_assoc($locations_result)): ?>
                        <?php if(!empty($loc['location'])): ?>
                            <a href="search.php?location=<?= urlencode($loc['location']); ?>" class="px-3.5 py-1.5 bg-white text-gray-600 border border-gray-200 rounded-md hover:bg-blue-50 hover:text-[#1967d2] transition"><?= htmlspecialchars($loc['location']); ?></a>
                        <?php endif; ?>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <?php if (count($trending) > 0): ?>
                <?php foreach ($trending as $prop): ?>
                    <div onclick="window.location.href='property-detail.php?id=<?= (int)$prop['id']; ?>&src=<?= urlencode($prop['source']); ?>'" class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col justify-between cursor-pointer group">
                        <div>
                            <div class="relative h-48 bg-cover bg-center" style="background-image: url('<?= htmlspecialchars($prop['img']); ?>');">
                                <span class="absolute top-3 left-3 bg-[#1967d2] text-white text-[10px] font-bold px-2.5 py-1 rounded-md">Featured</span>
                            </div>
                            <div class="p-4 space-y-1.5">
                                <h4 class="text-base font-bold text-gray-900 group-hover:text-[#1967d2] transition truncate"><?= htmlspecialchars($prop['title'] ?? 'Property'); ?></h4>
                                <p class="text-xs text-gray-500 font-medium capitalize"><?= str_replace('-', ' ', htmlspecialchars($prop['category'] ?: 'Plot')); ?></p>
                                <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-[#1967d2] mr-1.5"></i> <?= htmlspecialchars($prop['location'] ?? ''); ?></p>
                                <p class="text-xs font-extrabold text-[#1967d2] pt-1">
                                    <?php if (!empty($prop['price'])): ?>
                                        ₹<?= htmlspecialchars($prop['price']); ?>
                                    <?php else: ?>
                                        Request on Quote
                                    <?php endif; ?>
                                </p>
                                <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                                    <div>
                                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Plot Size</span>
                                        <span class="font-bold text-gray-800"><?= htmlspecialchars($prop['size'] ?: '-'); ?> Sq.Ft.</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Status</span>
                                        <span class="font-bold text-[#1967d2]">Ready</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 pt-0">
                            <span class="w-full bg-blue-50 hover:bg-[#1967d2] text-[#1967d2] hover:text-white font-bold py-2.5 px-3 rounded-md transition text-center block text-xs">Register Interest</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-4 text-center py-12 bg-white rounded-xl border border-gray-200 shadow-sm">
                    <p class="text-sm font-bold text-gray-500 mb-1">No properties found in database right now.</p>
                    <p class="text-xs text-gray-400">Please add listings from the admin portal.</p>
                </div>
            <?php endif; ?>

        </div>

        <div class="text-center mt-8">
            <a href="search.php" class="inline-block bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold py-3 px-8 rounded-lg text-sm shadow-sm transition">
                View all projects in Lucknow <i class="fa-solid fa-chevron-right ml-1 text-xs"></i>
            </a>
        </div>
    </section>

    <!-- Popular Real Estate Searches Section -->
    <section class="max-w-6xl mx-auto py-12 px-4 border-t border-gray-200 mt-8">
        <div class="text-center mb-8">
            <h2 class="text-2xl md:text-3xl font-black text-gray-900 mb-4">Popular Real Estate Searches</h2>
            <div class="flex justify-center items-center gap-6 text-sm font-bold border-b border-gray-200 pb-3 max-w-xs mx-auto">
                <span class="text-[#1967d2] border-b-2 border-[#1967d2] pb-3 -mb-3 cursor-pointer">Sale</span>
                <span class="text-gray-500 hover:text-gray-800 cursor-pointer">Rent</span>
            </div>
            <div class="flex justify-center gap-4 mt-6 text-xs font-semibold">
                <span class="px-4 py-1.5 bg-blue-50 text-[#1967d2] border border-blue-200 rounded-md cursor-pointer">Kursi Road</span>
                <span class="px-4 py-1.5 bg-white text-gray-600 border border-gray-200 rounded-md cursor-pointer hover:bg-gray-50">Lucknow Outer</span>
                <span class="px-4 py-1.5 bg-white text-gray-600 border border-gray-200 rounded-md cursor-pointer hover:bg-gray-50">Barabanki</span>
            </div>
        </div>

        <div class="space-y-10">
            <div>
                <h3 class="text-center text-sm font-extrabold text-gray-700 uppercase tracking-wider mb-6">All Sale</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">APARTMENTS</h4>
                        <ul class="space-y-2 text-gray-600 font-medium">
                            <li><a href="search.php?category=residential-apartments" class="hover:text-[#1967d2] transition">Apartments for sale on Kursi Road</a></li>
                            <li><a href="search.php?category=residential-apartments" class="hover:text-[#1967d2] transition">Apartments for sale in Behta</a></li>
                            <li><a href="search.php?category=residential-apartments" class="hover:text-[#1967d2] transition">Apartments for sale near Integral University</a></li>
                            <li><a href="search.php?category=residential-apartments" class="hover:text-[#1967d2] transition">Apartments for sale in Lucknow Outer</a></li>
                            <li><a href="search.php?category=residential-apartments" class="hover:text-[#1967d2] transition">Apartments for sale in Barabanki</a></li>
                        </ul>
                    </div>
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">VILLAS</h4>
                        <ul class="space-y-2 text-gray-600 font-medium">
                            <li><a href="search.php?category=residential-villas" class="hover:text-[#1967d2] transition">Villas for sale on Kursi Road</a></li>
                            <li><a href="search.php?category=residential-villas" class="hover:text-[#1967d2] transition">Villas for sale in Saihara Village</a></li>
                            <li><a href="search.php?category=residential-villas" class="hover:text-[#1967d2] transition">Villas for sale in Click Brick City</a></li>
                            <li><a href="search.php?category=residential-villas" class="hover:text-[#1967d2] transition">Villas for sale in Shagun City</a></li>
                            <li><a href="search.php?category=residential-villas" class="hover:text-[#1967d2] transition">Villas for sale in Barabanki</a></li>
                        </ul>
                    </div>
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">OTHER PROPERTIES</h4>
                        <ul class="space-y-2 text-gray-600 font-medium">
                            <li><a href="search.php?category=residential-plots" class="hover:text-[#1967d2] transition">Properties for sale on Kursi Road</a></li>
                            <li><a href="search.php?category=residential-plots" class="hover:text-[#1967d2] transition">Townhouses for sale in Lucknow</a></li>
                            <li><a href="search.php?category=commercial-plots" class="hover:text-[#1967d2] transition">Commercial plots for sale in Lucknow</a></li>
                            <li><a href="search.php?category=residential-apartments" class="hover:text-[#1967d2] transition">Hotel apartments for sale in Lucknow</a></li>
                            <li><a href="search.php?category=residential-plots" class="hover:text-[#1967d2] transition">Residential plots for sale on Kursi Road</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sell or Rent Your Property Banner Section -->
    <section class="max-w-6xl mx-auto pt-8 pb-12 px-4">
        <div class="bg-[#1967d2] rounded-lg p-6 md:p-8 flex flex-col md:flex-row items-center justify-between text-white shadow-lg relative overflow-hidden">
            <div class="flex items-center space-x-6 mb-6 md:mb-0">
                <div>
                    <span class="inline-block bg-white/20 text-white text-[10px] font-extrabold px-2.5 py-0.5 rounded uppercase tracking-wider mb-1">SALE & RENT</span>
                    <h3 class="text-xl md:text-2xl font-black text-white">Sell or Rent Your Property with Confidence</h3>
                    <p class="text-xs text-blue-100 mt-1 opacity-95">Connect with a trusted agent to secure the best deal, faster.</p>
                </div>
            </div>
            <div>
                <a href="search.php" class="bg-white hover:bg-gray-100 text-[#1967d2] font-bold py-2.5 px-5 rounded-lg shadow transition flex items-center space-x-2 text-xs">
                    <span>Get Started</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </section>

<?php
include 'includes/footer.php';
?>

</body>
</html>