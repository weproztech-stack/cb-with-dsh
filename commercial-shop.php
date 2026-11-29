<?php
include 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commercial Shops for Sale & Rent in Lucknow - NH Group Properties</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

<?php
include 'includes/header.php';
?>

    <!-- Page Header Banner -->
    <section class="bg-[#0b4f42] py-12 px-4 text-white relative overflow-hidden">
        <div class="max-w-6xl mx-auto relative z-10 text-center">
            <span class="bg-[#83c5be] text-[#0b4f42] text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-widest mb-3 inline-block">HIGH FOOTFALL RETAIL</span>
            <h1 class="text-3xl md:text-4xl font-black mb-3">Commercial Shops for Sale & Rent in Lucknow</h1>
            <p class="text-xs md:text-sm text-gray-200 max-w-xl mx-auto opacity-90">Explore high-visibility retail shops, showrooms, and commercial spaces on Kursi Road and prime business centers.</p>
        </div>
        <!-- Decorative Glow -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-600 rounded-full opacity-20 blur-3xl"></div>
    </section>

    <!-- Filter & Quick Bar -->
    <section class="max-w-6xl mx-auto w-full px-4 -mt-6 relative z-20 mb-8">
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-4 flex flex-col md:flex-row justify-between items-center gap-4">
            
            <div class="text-xs font-bold text-gray-700 flex items-center gap-2">
                <i class="fa-solid fa-store text-emerald-600"></i>
                <span>Showing Commercial Retail Spaces</span>
            </div>

            <!-- Location Quick Filter -->
            <div class="flex items-center gap-2 text-xs font-semibold w-full md:w-auto justify-end">
                <span class="text-gray-400 uppercase tracking-wider text-[10px]">Filter Zone:</span>
                <select id="commercial-shop-location-filter" onchange="filterCommercialShops()" class="bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs font-bold text-gray-700 outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="all">All Locations</option>
                    <option value="kursi-road">Main Kursi Road</option>
                    <option value="behta">Behta Market</option>
                    <option value="integral">Near Integral University</option>
                    <option value="barabanki">Barabanki Road</option>
                </select>
            </div>

        </div>
    </section>

    <!-- Commercial Shop Listings Grid Section -->
    <main class="max-w-6xl mx-auto px-4 pb-16 flex-grow w-full">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="commercial-shops-grid">
            
            <!-- Shop Card 1 -->
            <div class="shop-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between" data-location="kursi-road">
                <div>
                    <div class="relative h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&q=80&w=800');">
                        <span class="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-md">Main Street</span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h4 class="text-base font-bold text-gray-900 truncate">Kursi Road Retail Shop</h4>
                        <p class="text-xs text-gray-500 font-medium">Showroom / Retail Space</p>
                        <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i> Kursi Road, Lucknow</p>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Shop Size</span>
                                <span class="font-bold text-gray-800">450 Sq.Ft.</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Status</span>
                                <span class="font-bold text-emerald-600">Ready to Move</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="search?property=kursi-road-shop" class="w-full bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-bold py-2.5 px-3 rounded-md transition text-center block text-xs flex items-center justify-center space-x-1.5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Enquire on WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Shop Card 2 -->
            <div class="shop-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between" data-location="integral">
                <div>
                    <div class="relative h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&q=80&w=800');">
                        <span class="absolute top-3 left-3 bg-blue-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-md">High Student Footfall</span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h4 class="text-base font-bold text-gray-900 truncate">University Plaza Shop</h4>
                        <p class="text-xs text-gray-500 font-medium">Commercial Shop</p>
                        <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i> Near Integral University</p>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Shop Size</span>
                                <span class="font-bold text-gray-800">300 Sq.Ft.</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Rental Yield</span>
                                <span class="font-bold text-blue-600">High Returns</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="search?property=university-plaza-shop" class="w-full bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white font-bold py-2.5 px-3 rounded-md transition text-center block text-xs flex items-center justify-center space-x-1.5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Enquire on WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Shop Card 3 -->
            <div class="shop-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between" data-location="behta">
                <div>
                    <div class="relative h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&q=80&w=800');">
                        <span class="absolute top-3 left-3 bg-amber-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-md">Corner Unit</span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h4 class="text-base font-bold text-gray-900 truncate">Behta Market Commercial Shop</h4>
                        <p class="text-xs text-gray-500 font-medium">Retail / Grocery / Clinic Space</p>
                        <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i> Behind SBI Bank, Behta</p>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Shop Size</span>
                                <span class="font-bold text-gray-800">600 Sq.Ft.</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Facing</span>
                                <span class="font-bold text-amber-600">Main Road</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="search?property=behta-market-shop" class="w-full bg-amber-50 hover:bg-amber-600 text-amber-700 hover:text-white font-bold py-2.5 px-3 rounded-md transition text-center block text-xs flex items-center justify-center space-x-1.5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Enquire on WhatsApp</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Empty State -->
        <div id="no-shop-results" class="hidden text-center py-16">
            <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 text-xl">
                <i class="fa-solid fa-store-slash"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">No commercial shops found for this zone</h3>
            <p class="text-xs text-gray-500">Please choose another location or speak directly with our property expert.</p>
        </div>
    </main>

    <!-- JavaScript Filter Handler -->
    <script>
        function filterCommercialShops() {
            const selectedLocation = document.getElementById('commercial-shop-location-filter').value;
            const cards = document.querySelectorAll('.shop-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const cardLoc = card.getAttribute('data-location');
                if (selectedLocation === 'all' || cardLoc === selectedLocation) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const noResults = document.getElementById('no-shop-results');
            if (visibleCount === 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }
    </script>

<?php
include 'includes/footer.php';
?>

</body>
</html>