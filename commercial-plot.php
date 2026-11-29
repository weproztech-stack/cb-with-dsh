<?php
include 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commercial Plots for Sale in Lucknow - NH Group Properties</title>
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
            <span class="bg-[#83c5be] text-[#0b4f42] text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-widest mb-3 inline-block">HIGH ROI INVESTMENT</span>
            <h1 class="text-3xl md:text-4xl font-black mb-3">Commercial Plots for Sale in Lucknow</h1>
            <p class="text-xs md:text-sm text-gray-200 max-w-xl mx-auto opacity-90">Secure prime commercial land and highway-touch plots on Kursi Road and major business hubs with clear titles.</p>
        </div>
        <!-- Decorative Glow -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-600 rounded-full opacity-20 blur-3xl"></div>
    </section>

    <!-- Filter & Quick Bar -->
    <section class="max-w-6xl mx-auto w-full px-4 -mt-6 relative z-20 mb-8">
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-4 flex flex-col md:flex-row justify-between items-center gap-4">
            
            <div class="text-xs font-bold text-gray-700 flex items-center gap-2">
                <i class="fa-solid fa-filter text-emerald-600"></i>
                <span>Showing Commercial Land & Plots</span>
            </div>

            <!-- Location Quick Filter -->
            <div class="flex items-center gap-2 text-xs font-semibold w-full md:w-auto justify-end">
                <span class="text-gray-400 uppercase tracking-wider text-[10px]">Filter Zone:</span>
                <select id="commercial-location-filter" onchange="filterCommercialPlots()" class="bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs font-bold text-gray-700 outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="all">All Locations</option>
                    <option value="kursi-road">Main Kursi Road</option>
                    <option value="saihara">Saihara Village</option>
                    <option value="integral">Near Integral University</option>
                    <option value="barabanki">Barabanki Border</option>
                </select>
            </div>

        </div>
    </section>

    <!-- Commercial Listings Grid Section -->
    <main class="max-w-6xl mx-auto px-4 pb-16 flex-grow w-full">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="commercial-plots-grid">
            
            <!-- Commercial Card 1 -->
            <div class="commercial-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between" data-location="kursi-road">
                <div>
                    <div class="relative h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&q=80&w=800');">
                        <span class="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-md">Highway Touch</span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h4 class="text-base font-bold text-gray-900 truncate">Main Kursi Road Commercial Plot</h4>
                        <p class="text-xs text-gray-500 font-medium">Commercial Land</p>
                        <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i> Saihara Village, Lucknow</p>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Plot Size</span>
                                <span class="font-bold text-gray-800">13,000 Sq.Ft.</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Registry</span>
                                <span class="font-bold text-emerald-600">Immediate</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="search.php?property=kursi-road-commercial" class="w-full bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-bold py-2.5 px-3 rounded-md transition text-center block text-xs flex items-center justify-center space-x-1.5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Enquire on WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Commercial Card 2 -->
            <div class="commercial-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between" data-location="integral">
                <div>
                    <div class="relative h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&q=80&w=800');">
                        <span class="absolute top-3 left-3 bg-purple-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-md">Warehouse Hub</span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h4 class="text-base font-bold text-gray-900 truncate">Bulk Industrial & Commercial Land</h4>
                        <p class="text-xs text-gray-500 font-medium">Commercial / Warehouse</p>
                        <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i> Near Integral University</p>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Min Size</span>
                                <span class="font-bold text-gray-800">20,000 Sq.Ft.</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Status</span>
                                <span class="font-bold text-purple-600">Clear Title</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="search.php?property=bulk-industrial" class="w-full bg-purple-50 hover:bg-purple-600 text-purple-700 hover:text-white font-bold py-2.5 px-3 rounded-md transition text-center block text-xs flex items-center justify-center space-x-1.5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Enquire on WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Commercial Card 3 -->
            <div class="commercial-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between" data-location="barabanki">
                <div>
                    <div class="relative h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1592595896616-c37162298647?auto=format&fit=crop&q=80&w=800');">
                        <span class="absolute top-3 left-3 bg-amber-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-md">Corner Plot</span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h4 class="text-base font-bold text-gray-900 truncate">NH Commercial Corner Strip</h4>
                        <p class="text-xs text-gray-500 font-medium">Retail / Showroom Plot</p>
                        <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i> Barabanki Vicinity</p>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Plot Size</span>
                                <span class="font-bold text-gray-800">5,000 Sq.Ft.</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Facing</span>
                                <span class="font-bold text-amber-600">East Highway</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="search.php?property=corner-strip" class="w-full bg-amber-50 hover:bg-amber-600 text-amber-700 hover:text-white font-bold py-2.5 px-3 rounded-md transition text-center block text-xs flex items-center justify-center space-x-1.5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Enquire on WhatsApp</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Empty State -->
        <div id="no-commercial-results" class="hidden text-center py-16">
            <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 text-xl">
                <i class="fa-solid fa-store-slash"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">No commercial plots found for this zone</h3>
            <p class="text-xs text-gray-500">Please select another location or contact our property expert directly.</p>
        </div>
    </main>

    <!-- JavaScript Filter Handler -->
    <script>
        function filterCommercialPlots() {
            const selectedLocation = document.getElementById('commercial-location-filter').value;
            const cards = document.querySelectorAll('.commercial-card');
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

            const noResults = document.getElementById('no-commercial-results');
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