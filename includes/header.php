 <?php

// Current page file name detect karne ke liye taaki dynamic active link highlight ho sake

$current_page = basename($_SERVER['PHP_SELF'], ".php");

?>

<!-- Header Section -->

    <header style="background: #ffffff; border-bottom: 1px solid #e5e7eb; position: sticky; top: 0; z-index: 40; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05);">

        

        <!-- Logo Section -->

        <div>

            <a href="index" style="display: flex; align-items: center; text-decoration: none;">

                <img src="uploads/Blue.png" alt="Click Brick" style="height: 50px; width: auto; object-fit: contain;" onerror="this.style.display='none'; document.getElementById('fallback-logo').style.display='flex';">

                <div id="fallback-logo" style="display: none; align-items: center; gap: 8px; font-size: 20px; font-weight: 900; color: #1967d2;">

                    <div style="background: #1967d2; color: white; padding: 6px; border-radius: 6px;">

                        <i class="fa-solid fa-house-chimney"></i>

                    </div>

                    <span>Click Brick</span>

                </div>

            </a>

        </div>



        <!-- Desktop Navigation Links (Dynamic Active State) -->

        <nav style="display: none; gap: 24px; font-size: 14px; font-weight: 600; color: #4b5563; align-items: center;" class="desktop-nav">

            <!-- 1. Home -->

            <a href="index" style="text-decoration: none; color: <?= ($current_page == 'index' || $current_page == '') ? '#1967d2' : '#4b5563'; ?>; font-weight: <?= ($current_page == 'index' || $current_page == '') ? '700' : '600'; ?>; transition: color 0.2s;" onmouseover="this.style.color='#1967d2'" onmouseout="this.style.color='<?= ($current_page == 'index' || $current_page == '') ? '#1967d2' : '#4b5563'; ?>'">

                Home

            </a>

            

            <!-- 2. Trending -->

            <a href="trending" style="text-decoration: none; color: <?= ($current_page == 'trending') ? '#1967d2' : '#4b5563'; ?>; font-weight: <?= ($current_page == 'trending') ? '700' : '600'; ?>; transition: color 0.2s;" onmouseover="this.style.color='#1967d2'" onmouseout="this.style.color='<?= ($current_page == 'trending') ? '#1967d2' : '#4b5563'; ?>'">Trending</a>



            <!-- 3. Properties Dropdown / Mega Menu Container -->

            <div class="dropdown-container" style="position: relative; display: inline-block; padding-bottom: 15px; margin-bottom: -15px;">

                <a href="javascript:void(0);" style="text-decoration: none; color: <?= (strpos($current_page, 'commercial') !== false || strpos($current_page, 'residential') !== false) ? '#1967d2' : '#4b5563'; ?>; font-weight: <?= (strpos($current_page, 'commercial') !== false || strpos($current_page, 'residential') !== false) ? '700' : '600'; ?>; display: flex; align-items: center; gap: 6px; cursor: pointer;" onmouseover="this.style.color='#1967d2'" onmouseout="this.style.color='<?= (strpos($current_page, 'commercial') !== false || strpos($current_page, 'residential') !== false) ? '#1967d2' : '#4b5563'; ?>'">

                    Properties <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>

                </a>

                

                <!-- Mega Menu Box -->

                <div class="mega-menu" style="position: absolute; top: 100%; left: 50%; transform: translateX(-50%); padding-top: 8px; display: none; z-index: 100;">

                    <div style="background: #ffffff; border-radius: 10px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); padding: 24px; width: 500px; display: grid; grid-template-columns: 1fr 1fr; gap: 24px; border: 1px solid #e5e7eb;">

                        

                        <!-- Commercial Section -->

                        <div>

                            <h4 style="font-size: 13px; font-weight: 800; color: #1967d2; text-transform: uppercase; margin: 0 0 12px 0; letter-spacing: 0.5px; border-bottom: 2px solid #f4f8fc; padding-bottom: 6px;">Commercial</h4>

                            <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px;">

                                <li><a href="commercial-plot" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; display: block; transition: all 0.2s;" onmouseover="this.style.color='#1967d2'; this.style.transform='translateX(4px)'" onmouseout="this.style.color='#4b5563'; this.style.transform='translateX(0)'">Plots</a></li>

                                <li><a href="commercial-shop" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; display: block; transition: all 0.2s;" onmouseover="this.style.color='#1967d2'; this.style.transform='translateX(4px)'" onmouseout="this.style.color='#4b5563'; this.style.transform='translateX(0)'">Shops</a></li>

                                <li><a href="commercial-office" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; display: block; transition: all 0.2s;" onmouseover="this.style.color='#1967d2'; this.style.transform='translateX(4px)'" onmouseout="this.style.color='#4b5563'; this.style.transform='translateX(0)'">Offices</a></li>

                            </ul>

                        </div>



                        <!-- Residential Section -->

                        <div>

                            <h4 style="font-size: 13px; font-weight: 800; color: #1967d2; text-transform: uppercase; margin: 0 0 12px 0; letter-spacing: 0.5px; border-bottom: 2px solid #f4f8fc; padding-bottom: 6px;">Residential</h4>

                            <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px;">

                                <li><a href="residential-plot" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; display: block; transition: all 0.2s;" onmouseover="this.style.color='#1967d2'; this.style.transform='translateX(4px)'" onmouseout="this.style.color='#4b5563'; this.style.transform='translateX(0)'">Plots</a></li>

                                <li><a href="residential-villa" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; display: block; transition: all 0.2s;" onmouseover="this.style.color='#1967d2'; this.style.transform='translateX(4px)'" onmouseout="this.style.color='#4b5563'; this.style.transform='translateX(0)'">Villas</a></li>

                                <li><a href="residential-apartments" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; display: block; transition: all 0.2s;" onmouseover="this.style.color='#1967d2'; this.style.transform='translateX(4px)'" onmouseout="this.style.color='#4b5563'; this.style.transform='translateX(0)'">Apartments</a></li>

                            </ul>

                        </div>



                    </div>

                </div>

            </div>



            <!-- 4. Upcomings -->

            <a href="upcomings" style="text-decoration: none; color: <?= ($current_page == 'upcomings') ? '#1967d2' : '#4b5563'; ?>; font-weight: <?= ($current_page == 'upcomings') ? '700' : '600'; ?>; transition: color 0.2s;" onmouseover="this.style.color='#1967d2'" onmouseout="this.style.color='<?= ($current_page == 'upcomings') ? '#1967d2' : '#4b5563'; ?>'">Upcomings</a>

            

            <!-- 5. Partnerships -->

            <a href="partnerships" style="text-decoration: none; color: <?= ($current_page == 'partnerships') ? '#1967d2' : '#4b5563'; ?>; font-weight: <?= ($current_page == 'partnerships') ? '700' : '600'; ?>; transition: color 0.2s;" onmouseover="this.style.color='#1967d2'" onmouseout="this.style.color='<?= ($current_page == 'partnerships') ? '#1967d2' : '#4b5563'; ?>'">Partnerships</a>

        </nav>



        <!-- Right Action Area -->

        <div style="display: flex; align-items: center; gap: 12px;">

            <button onclick="openEnquiryPopup()" class="hidden sm:flex" style="background: #1967d2; color: white; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); align-items: center; gap: 8px;">

                <i class="fa-solid fa-phone" style="font-size: 11px;"></i>

                <span>Quick Enquiry</span>

            </button>



            <!-- Hamburger Toggle Button for Mobile -->

            <button onclick="toggleMobileMenu()" class="flex lg:hidden" style="background: #f3f4f6; border: none; width: 40px; height: 40px; border-radius: 8px; align-items: center; justify-content: center; cursor: pointer; color: #374151; font-size: 18px;">

                <i class="fa-solid fa-bars" id="hamburger-icon"></i>

            </button>

        </div>

    </header>



    <!-- Mobile Navigation Drawer -->

    <div id="mobile-drawer" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 9999; display: none; justify-content: flex-end;">

        <div style="background: white; width: 300px; height: 100%; padding: 24px; display: flex; flex-direction: column; gap: 20px; overflow-y: auto; box-shadow: -10px 0 25px rgba(0,0,0,0.1);">

            

            <!-- Drawer Header -->

            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e5e7eb; padding-bottom: 16px;">

                <span style="font-weight: 900; font-size: 18px; color: #1967d2;">Menu</span>

                <button onclick="toggleMobileMenu()" style="background: #f3f4f6; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #4b5563;">

                    <i class="fa-solid fa-xmark"></i>

                </button>

            </div>



            <!-- Mobile Links -->

            <div style="display: flex; flex-direction: column; gap: 14px; font-size: 15px; font-weight: 700; color: #374151;">

                <a href="index" style="text-decoration: none; color: <?= ($current_page == 'index' || $current_page == '') ? '#1967d2' : 'inherit'; ?>; padding: 8px 0;">Home</a>

                <a href="trending" onclick="toggleMobileMenu()" style="text-decoration: none; color: <?= ($current_page == 'trending') ? '#1967d2' : 'inherit'; ?>; padding: 8px 0;">Trending</a>

                

                <!-- Mobile Dropdown Accordion for Properties -->

                <div>

                    <div onclick="toggleMobileDropdown()" style="display: flex; justify-content: space-between; align-items: center; cursor: pointer; padding: 8px 0; color: <?= (strpos($current_page, 'commercial') !== false || strpos($current_page, 'residential') !== false) ? '#1967d2' : 'inherit'; ?>;">

                        <span>Properties</span>

                        <i class="fa-solid fa-chevron-down" id="mobile-dropdown-icon" style="font-size: 11px; transition: transform 0.2s;"></i>

                    </div>

                    <div id="mobile-dropdown-content" style="display: none; flex-direction: column; gap: 8px; padding-left: 16px; margin-top: 8px; border-left: 2px solid #f4f8fc;">

                        <span style="font-size: 11px; font-weight: 800; color: #1967d2; text-transform: uppercase; margin-top: 4px;">Commercial</span>

                        <a href="commercial-plot" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; padding: 4px 0;">Plots</a>

                        <a href="commercial-shop" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; padding: 4px 0;">Shops</a>

                        <a href="commercial-office" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; padding: 4px 0;">Offices</a>

                        

                        <span style="font-size: 11px; font-weight: 800; color: #1967d2; text-transform: uppercase; margin-top: 8px;">Residential</span>

                        <a href="residential-plot" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; padding: 4px 0;">Plots</a>

                        <a href="residential-villa" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; padding: 4px 0;">Villas</a>

                        <a href="residential-apartments" style="text-decoration: none; color: #4b5563; font-size: 13px; font-weight: 500; padding: 4px 0;">Apartments</a>

                    </div>

                </div>



                <a href="upcomings" onclick="toggleMobileMenu()" style="text-decoration: none; color: <?= ($current_page == 'upcomings') ? '#1967d2' : 'inherit'; ?>; padding: 8px 0;">Upcomings</a>

                <a href="partnerships" onclick="toggleMobileMenu()" style="text-decoration: none; color: <?= ($current_page == 'partnerships') ? '#1967d2' : 'inherit'; ?>; padding: 8px 0;">Partnerships</a>

            </div>



            <!-- Mobile Drawer Footer Enquiry Button -->

            <div style="margin-top: auto; padding-top: 16px; border-top: 1px solid #e5e7eb;">

                <button onclick="toggleMobileMenu(); openEnquiryPopup();" style="width: 100%; background: #1967d2; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">

                    <i class="fa-solid fa-phone" style="font-size: 12px;"></i>

                    <span>Quick Enquiry</span>

                </button>

            </div>



        </div>

    </div>



    <style>

        @media(min-width: 1024px) {

            .desktop-nav { display: flex !important; }

            .hidden.sm\:flex { display: flex !important; }

        }

        @media(max-width: 1023px) {

            .hidden.sm\:flex { display: none !important; }

        }

        /* Stable Mega menu hover effect */

        .dropdown-container:hover .mega-menu {

            display: block !important;

        }

    </style>



    <!-- JavaScript Handlers for Mobile Menu & Quick Enquiry Trigger -->

    <script>

        function toggleMobileMenu() {

            const drawer = document.getElementById('mobile-drawer');

            if (drawer.style.display === 'flex') {

                drawer.style.display = 'none';

            } else {

                drawer.style.display = 'flex';

            }

        }



        function toggleMobileDropdown() {

            const content = document.getElementById('mobile-dropdown-content');

            const icon = document.getElementById('mobile-dropdown-icon');

            if (content.style.display === 'flex') {

                content.style.display = 'none';

                icon.style.transform = 'rotate(0deg)';

            } else {

                content.style.display = 'flex';

                icon.style.transform = 'rotate(180deg)';

            }

        }



        function openEnquiryPopup() {

            alert("Please contact us via phone or WhatsApp for instant enquiry.");

        }

    </script>

