<!-- Premium Footer Section -->
    <footer class="bg-gray-900 text-gray-300 pt-16 pb-8 border-t border-gray-800" style="font-family: 'Urbanist', sans-serif;">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
            
            <!-- Company Info & Address -->
            <div class="space-y-4 md:col-span-1">
                <div class="flex items-center space-x-2">
                    <span class="text-white text-lg font-black tracking-wider">CLICK BRICK</span>
                </div>
                <p class="text-xs text-gray-400 leading-relaxed">
                    Your trusted partner for premium residential, commercial, and industrial properties in Lucknow.
                </p>
                <div class="text-xs text-gray-400 space-y-1.5 pt-2">
                    <p class="font-bold text-gray-200">Office Address:</p>
                    <p><i class="fa-solid fa-location-dot text-[#1967d2] mr-1.5"></i>Click Brick Offices, Palka Chauraha, Near Indian Petrol Pump, Kursi Road, Lucknow</p>
                    <p class="pt-1"><i class="fa-solid fa-phone text-[#1967d2] mr-1.5"></i>0522-3193843</p>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white text-sm font-bold uppercase tracking-wider mb-4 border-l-2 border-[#1967d2] pl-3">Quick Links</h4>
                <ul class="space-y-2.5 text-xs font-medium">
                    <li><a href="index" class="hover:text-blue-400 transition flex items-center"><i class="fa-solid fa-angle-right text-[#1967d2] mr-2 text-[10px]"></i>Home Properties</a></li>
                    <li><a href="trending" class="hover:text-blue-400 transition flex items-center"><i class="fa-solid fa-angle-right text-[#1967d2] mr-2 text-[10px]"></i>Trending Deals</a></li>
                    <li><a href="upcomings" class="hover:text-blue-400 transition flex items-center"><i class="fa-solid fa-angle-right text-[#1967d2] mr-2 text-[10px]"></i>Upcoming Projects</a></li>
                    <li><a href="partnerships" class="hover:text-blue-400 transition flex items-center"><i class="fa-solid fa-angle-right text-[#1967d2] mr-2 text-[10px]"></i>Channel Partners</a></li>
                </ul>
            </div>

            <!-- Legal & Support -->
            <div>
                <h4 class="text-white text-sm font-bold uppercase tracking-wider mb-4 border-l-2 border-[#1967d2] pl-3">Support & Legal</h4>
                <ul class="space-y-2.5 text-xs font-medium">
                    <li><a href="commercial-plot" class="hover:text-blue-400 transition flex items-center"><i class="fa-solid fa-angle-right text-[#1967d2] mr-2 text-[10px]"></i>Commercial Plots</a></li>
                    <li><a href="residential-plot" class="hover:text-blue-400 transition flex items-center"><i class="fa-solid fa-angle-right text-[#1967d2] mr-2 text-[10px]"></i>Residential Plots</a></li>
                    <li><a href="privacy-policy" class="hover:text-blue-400 transition flex items-center"><i class="fa-solid fa-angle-right text-[#1967d2] mr-2 text-[10px]"></i>Privacy Policy</a></li>
                    <li><a href="terms-conditions" class="hover:text-blue-400 transition flex items-center"><i class="fa-solid fa-angle-right text-[#1967d2] mr-2 text-[10px]"></i>Terms & Conditions</a></li>
                </ul>
            </div>

            <!-- Connect & Socials -->
            <div class="space-y-4">
                <h4 class="text-white text-sm font-bold uppercase tracking-wider mb-4 border-l-2 border-[#1967d2] pl-3">Connect With Us</h4>
                <p class="text-xs text-gray-400 leading-relaxed">
                    Follow us on our official social media channels to stay updated with the latest property launches and real estate insights.
                </p>
                <div class="flex space-x-3 text-sm pt-2">
                    <a href="#" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-[#1967d2] flex items-center justify-center text-white transition"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-[#1967d2] flex items-center justify-center text-white transition"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-[#1967d2] flex items-center justify-center text-white transition"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-[#1967d2] flex items-center justify-center text-white transition"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-[#1967d2] flex items-center justify-center text-white transition"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

        </div>

        <!-- Bottom Copyright & Back to Top Bar -->
        <div class="max-w-7xl mx-auto px-4 pt-6 border-t border-gray-800 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-500 gap-4">
            <p>&copy; <?= date('Y'); ?> Click Brick Real Estate. All rights reserved.</p>
            
            <div class="flex items-center space-x-6">
                <span>Country: <strong class="text-gray-300">India 🇮🇳</strong></span>
                <button onclick="window.scrollTo({top: 0, behavior: 'smooth'});" class="flex items-center space-x-1.5 bg-gray-800 hover:bg-[#1967d2] text-white px-3 py-1.5 rounded-xl transition text-xs font-bold cursor-pointer">
                    <span>TOP</span>
                    <i class="fa-solid fa-arrow-up text-[10px]"></i>
                </button>
            </div>
        </div>
    </footer>

</body>
</html>