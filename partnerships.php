<?php
include 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Channel Partner Program & Real Estate Partnerships - NH Group Properties</title>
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
    <section class="bg-[#0b4f42] py-14 px-4 text-white relative overflow-hidden">
        <div class="max-w-6xl mx-auto relative z-10 text-center">
            <span class="bg-[#83c5be] text-[#0b4f42] text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-widest mb-3 inline-block">GROW WITH NH GROUP</span>
            <h1 class="text-3xl md:text-5xl font-black mb-4">Channel Partner & Investor Program</h1>
            <p class="text-xs md:text-sm text-gray-200 max-w-2xl mx-auto opacity-90">Partner with Lucknow’s fastest-growing real estate developer. Earn high brokerage payouts, transparent commissions, and exclusive marketing support.</p>
        </div>
        <!-- Decorative Glow -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-600 rounded-full opacity-20 blur-3xl"></div>
    </section>

    <!-- Why Partner With Us Section -->
    <section class="max-w-6xl mx-auto py-12 px-4 w-full">
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl font-black text-gray-900 mb-2">Why Partner with NH Group Properties?</h2>
            <p class="text-xs md:text-sm text-gray-500">We believe in mutual growth, timely payouts, and absolute transparency.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Benefit 1 -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm text-center hover:shadow-md transition">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl mx-auto flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-handshake-angle"></i>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Highest Payouts</h3>
                <p class="text-xs text-gray-600 leading-relaxed">Enjoy industry-leading brokerage commission rates with guaranteed on-time disbursement upon booking confirmation.</p>
            </div>

            <!-- Benefit 2 -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm text-center hover:shadow-md transition">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl mx-auto flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Marketing Support</h3>
                <p class="text-xs text-gray-600 leading-relaxed">Get professional brochures, site visit cab services, digital creatives, and dedicated relationship managers for your clients.</p>
            </div>

            <!-- Benefit 3 -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm text-center hover:shadow-md transition">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl mx-auto flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-2">100% Clear Titles</h3>
                <p class="text-xs text-gray-600 leading-relaxed">Sell with absolute confidence. All our projects (Kursi Road, Behta, Saihara) come with verified clear titles and instant registry support.</p>
            </div>

        </div>
    </section>

    <!-- Partner Registration Form Section -->
    <section class="max-w-4xl mx-auto pb-16 px-4 w-full">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-xl p-6 md:p-10 relative overflow-hidden">
            
            <div class="text-center mb-8">
                <span class="text-emerald-600 font-bold text-xs uppercase tracking-wider">JOIN OUR NETWORK</span>
                <h3 class="text-2xl font-black text-gray-900 mt-1">Channel Partner Registration</h3>
                <p class="text-xs text-gray-500 mt-1">Fill out the quick form below and our Channel Partner Head will get in touch with you within 24 hours.</p>
            </div>

            <form action="submit_partner.php" method="POST" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Full Name / Agency Name</label>
                        <input type="text" name="partner_name" required placeholder="Enter your name or agency title" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Mobile Number (WhatsApp)</label>
                        <input type="text" name="partner_phone" required placeholder="Enter your active mobile number" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Email Address</label>
                        <input type="email" name="partner_email" placeholder="Enter your email address" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">RERA Registration Number (Optional)</label>
                        <input type="text" name="rera_no" placeholder="Enter RERA ID if registered" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Operating Location / Expertise Zone in Lucknow</label>
                    <input type="text" name="location" required placeholder="e.g. Kursi Road, Aliganj, Jankipuram, etc." class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Message / Previous Experience</label>
                    <textarea name="message" rows="3" placeholder="Tell us briefly about your team or brokerage volume..." class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500 resize-none"></textarea>
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3.5 px-6 rounded-lg transition shadow-md flex items-center justify-center space-x-2 text-sm">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Submit Partner Application</span>
                </button>
            </form>

        </div>
    </section>

<?php
include 'includes/footer.php';
?>

</body>
</html>