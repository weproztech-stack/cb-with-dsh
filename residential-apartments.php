<?php
include 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartments & Flats for Sale in Lucknow - NH Group Properties</title>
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
            <span class="bg-[#83c5be] text-[#0b4f42] text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-widest mb-3 inline-block">MODERN HIGH-RISE LIVING</span>
            <h1 class="text-3xl md:text-4xl font-black mb-3">Apartments & Flats in Lucknow</h1>
            <p class="text-xs md:text-sm text-gray-200 max-w-xl mx-auto opacity-90">Discover premium apartments, 2/3 BHK flats, and residential complexes on Kursi Road and prime city locations.</p>
        </div>
        <!-- Decorative Glow -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-600 rounded-full opacity-20 blur-3xl"></div>
    </section>

    <!-- Filter & Quick Bar -->
    <section class="max-w-6xl mx-auto w-full px-4 -mt-6 relative z-20 mb-8">
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-4 flex flex-col md:flex-row justify-between items-center gap-4">
            
            <div class="text-xs font-bold text-gray-700 flex items-center gap-2">
                <i class="fa-solid fa-building-user text-emerald-600"></i>
                <span>Showing Apartments & Residential Flats</span>
            </div>

            <!-- Location Quick Filter -->
            <div class="flex items-center gap-2 text-xs font-semibold w-full md:w-auto justify-end">
                <span class="text-gray-400 uppercase tracking-wider text-[10px]">Filter Zone:</span>
                <select id="apartment-location-filter" onchange="filterApartments()" class="bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-xs font-bold text-gray-700 outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="all">All Locations</option>
                    <option value="kursi-road">Main Kursi Road</option>
                    <option value="behta">Behta Area</option>
                    <option value="integral">Near Integral University</option>
                    <option value="lucknow-outer">Lucknow Outer / Bypass</option>
                </select>
            </div>

        </div>
    </section>

    <!-- Apartment Listings Grid Section -->
    <main class="max-w-6xl mx-auto px-4 pb-16 flex-grow w-full">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="apartments-grid">
            
            <!-- Apartment Card 1 -->
            <div class="apartment-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between" data-location="kursi-road">
                <div>
                    <div class="relative h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&q=80&w=800');">
                        <span class="absolute top-3 left-3 bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-md">Ready Possession</span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h4 class="text-base font-bold text-gray-900 truncate">Kursi Road Heights 3BHK</h4>
                        <p class="text-xs text-gray-500 font-medium">3 BHK Luxury Apartment</p>
                        <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i> Kursi Road, Lucknow</p>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Super Area</span>
                                <span class="font-bold text-gray-800">1,450 Sq.Ft.</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Status</span>
                                <span class="font-bold text-emerald-600">Ready to Move</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="search?property=kursi-road-apartment" class="w-full bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-bold py-2.5 px-3 rounded-md transition text-center block text-xs flex items-center justify-center space-x-1.5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Enquire on WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Apartment Card 2 -->
            <div class="apartment-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between" data-location="integral">
                <div>
                    <div class="relative h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1574362848149-11496d93a7c7?auto=format&fit=crop&q=80&w=800');">
                        <span class="absolute top-3 left-3 bg-blue-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-md">Student / Family Choice</span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h4 class="text-base font-bold text-gray-900 truncate">University Vista 2BHK</h4>
                        <p class="text-xs text-gray-500 font-medium">2 BHK Apartment</p>
                        <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i> Near Integral University</p>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Super Area</span>
                                <span class="font-bold text-gray-800">1,100 Sq.Ft.</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Rental Demand</span>
                                <span class="font-bold text-blue-600">Very High</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="search?property=university-vista-apartment" class="w-full bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white font-bold py-2.5 px-3 rounded-md transition text-center block text-xs flex items-center justify-center space-x-1.5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Enquire on WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Apartment Card 3 -->
            <div class="apartment-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between" data-location="behta">
                <div>
                    <div class="relative h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&q=80&w=800');">
                        <span class="absolute top-3 left-3 bg-amber-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-md">Upcoming Launch</span>
                    </div>
                    <div class="p-4 space-y-1.5">
                        <h4 class="text-base font-bold text-gray-900 truncate">NH Greens Residency</h4>
                        <p class="text-xs text-gray-500 font-medium">2 & 3 BHK Apartments</p>
                        <p class="text-xs text-gray-400 flex items-center"><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i> Behind SBI Bank, Behta</p>
                        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-gray-100 mt-3 text-center text-xs">
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Sizes</span>
                                <span class="font-bold text-gray-800">950 - 1,350 Sq.Ft.</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-[10px] uppercase font-semibold">Possession</span>
                                <span class="font-bold text-amber-600">2027</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="search?property=nh-greens-residency" class="w-full bg-amber-50 hover:bg-amber-600 text-amber-700 hover:text-white font-bold py-2.5 px-3 rounded-md transition text-center block text-xs flex items-center justify-center space-x-1.5">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Enquire on WhatsApp</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Empty State -->
        <div id="no-apartment-results" class="hidden text-center py-16">
            <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 text-xl">
                <i class="fa-solid fa-building-circle-exclamation"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">No apartments found for this location</h3>
            <p class="text-xs text-gray-500">Please choose another zone or contact our apartment sales desk.</p>
        </div>
    </main>

    <!-- JavaScript Filter Handler -->
    <script>
        function filterApartments() {
            const selectedLocation = document.getElementById('apartment-location-filter').value;
            const cards = document.querySelectorAll('.apartment-card');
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

            const noResults = document.getElementById('no-apartment-results');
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