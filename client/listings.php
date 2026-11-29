<?php
session_start();
include '../config/db.php';

// Check if logged in as client
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'client') {
    header("Location: ../login");
    exit();
}

$client_id = $_SESSION['user_id'];
$username = $_SESSION['user_name'] ?? 'Client';
$success = $error = '';

// Handle Delete Listing
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $del_id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM listings WHERE id = $del_id AND user_id = $client_id");
    header("Location: listings");
    exit();
}

// Handle Create New Listing Form Submission with Multiple Images
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_listing'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $property_type = mysqli_real_escape_string($conn, $_POST['property_type']);
    $bedrooms = isset($_POST['bedrooms']) ? intval($_POST['bedrooms']) : 0;
    $bathrooms = isset($_POST['bathrooms']) ? intval($_POST['bathrooms']) : 0;
    $area_sqft = mysqli_real_escape_string($conn, $_POST['area_sqft']);
    $map_location = mysqli_real_escape_string($conn, $_POST['map_location']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Amenities Checkboxes
    $amenities_arr = isset($_POST['amenities']) ? $_POST['amenities'] : [];
    $amenities = mysqli_real_escape_string($conn, implode(',', $amenities_arr));
    
    $status = 'active';

    // Multiple Images Upload Handling
    $uploaded_images = [];
    if (isset($_FILES['property_images'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $total_files = count($_FILES['property_images']['name']);
        for ($i = 0; $i < $total_files; $i++) {
            if ($_FILES['property_images']['error'][$i] == 0) {
                $file_extension = pathinfo($_FILES["property_images"]["name"][$i], PATHINFO_EXTENSION);
                $file_name = "listing_" . time() . "_" . rand(1000, 9999) . "_" . $i . "." . $file_extension;
                $target_file = $target_dir . $file_name;

                if (move_uploaded_file($_FILES["property_images"]["tmp_name"][$i], $target_file)) {
                    $uploaded_images[] = "uploads/" . $file_name;
                }
            }
        }
    }
    
    // First image acts as primary banner, or store all as comma-separated
    $image_path = !empty($uploaded_images) ? $uploaded_images[0] : '';
    $images_json = mysqli_real_escape_string($conn, json_encode($uploaded_images));

    $query = "INSERT INTO listings (user_id, title, price, location, property_type, bedrooms, bathrooms, area_sqft, amenities, map_location, description, image, status) VALUES ($client_id, '$title', '$price', '$location', '$property_type', $bedrooms, $bathrooms, '$area_sqft', '$amenities', '$map_location', '$description', '$image_path', '$status')";
    
    if (mysqli_query($conn, $query)) {
        $success = "Property listing with multiple images created successfully!";
    } else {
        $error = "Error creating listing: " . mysqli_error($conn);
    }
}

// Fetch listings created by this specific client
$listings = mysqli_query($conn, "SELECT * FROM listings WHERE user_id = $client_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Listings - Click Brick Client Portal</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; }
    </style>
</head>
<body class="bg-white text-gray-800 flex min-h-screen selection:bg-blue-600 selection:text-white">

    <!-- Included Sidebar Component -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-grow p-5 lg:p-8 overflow-y-auto">
        
        <!-- Top Bar -->
        <header class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">All Listings</h1>
                <p class="text-xs font-medium text-gray-600 mt-0.5">
                    <span class="text-[#e91e63] font-semibold">@<?= htmlspecialchars($username); ?></span> hoping you are doing great :)
                </p>
            </div>
            
            <div class="flex items-center gap-2.5">
                <button class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-700 transition">
                    <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                </button>
                <div class="flex items-center gap-2 bg-gray-900 text-white px-3 py-1.5 rounded-full shadow-sm text-[11px] font-bold">
                    <div class="w-5 h-5 rounded-full bg-blue-600 flex items-center justify-center text-[8px]">CB</div>
                    <span>@Company</span>
                    <i class="fa-solid fa-chevron-down text-[8px] ml-0.5"></i>
                </div>
            </div>
        </header>

        <!-- Alerts -->
        <?php if($success): ?>
            <div class="bg-blue-50 text-blue-700 text-xs p-3.5 rounded-xl mb-5 font-semibold border border-blue-200 shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-sm"></i> <?= $success; ?>
            </div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 text-xs p-3.5 rounded-xl mb-5 font-semibold border border-red-200 shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-sm"></i> <?= $error; ?>
            </div>
        <?php endif; ?>

        <!-- Add New Listing Action Button Bar -->
        <div class="mb-5">
            <button onclick="toggleModal()" class="bg-[#f1f3f5] hover:bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-xl transition text-xs shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-plus text-[10px]"></i> + Add New Listing
            </button>
        </div>

        <!-- Create New Detailed Listing Modal -->
        <div id="listing-modal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden overflow-y-auto">
            <div class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-2xl my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-3">
                    <h3 class="text-sm font-black text-gray-900"><i class="fa-solid fa-building text-blue-600 mr-2"></i> Create Complete Property Listing</h3>
                    <button onclick="toggleModal()" class="w-7 h-7 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-gray-200"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form action="" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Property Title</label>
                        <input type="text" name="title" required placeholder="e.g. Main Kursi Road Plot & Commercial Land" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-gray-700 uppercase mb-1">Price (₹)</label>
                            <input type="text" name="price" required placeholder="e.g. 25,00,000" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 uppercase mb-1">Location / Address</label>
                            <input type="text" name="location" required placeholder="e.g. Saihara Village, Kursi Road" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 uppercase mb-1">Property Type</label>
                            <select name="property_type" id="property_type" onchange="handlePropertyTypeChange()" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                                <option value="Apartment">Apartment / 3 BHK</option>
                                <option value="Villa">Villa / House</option>
                                <option value="Plot">Plot / Land</option>
                                <option value="Commercial Land">Commercial Land</option>
                                <option value="Shop">Shop / Office</option>
                            </select>
                        </div>
                    </div>

                    <!-- Area (Sq. Ft.) - Always Visible -->
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Area (Sq. Ft.)</label>
                        <input type="text" name="area_sqft" required placeholder="e.g. 13,000 Sq.Ft." class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                    </div>

                    <!-- Conditional Rooms Fields (Hidden for Plots/Land) -->
                    <div id="room-specs-container" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-gray-700 uppercase mb-1">Bedrooms</label>
                            <input type="number" name="bedrooms" id="bedrooms_input" placeholder="e.g. 3" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 uppercase mb-1">Bathrooms</label>
                            <input type="number" name="bathrooms" id="bathrooms_input" placeholder="e.g. 2" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Google Maps Embed Link / Location URL</label>
                        <input type="url" name="map_location" placeholder="https://maps.google.com/..." class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                    </div>

                    <!-- Amenities Checkboxes -->
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-2">Amenities & Perks (Select applicable)</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 bg-gray-50 p-3 rounded-xl border border-gray-200">
                            <label class="flex items-center gap-2 font-medium text-gray-700"><input type="checkbox" name="amenities[]" value="Swimming Pool"> Swimming Pool</label>
                            <label class="flex items-center gap-2 font-medium text-gray-700"><input type="checkbox" name="amenities[]" value="Modern Gym"> Modern Gym</label>
                            <label class="flex items-center gap-2 font-medium text-gray-700"><input type="checkbox" name="amenities[]" value="24/7 Security"> 24/7 Security</label>
                            <label class="flex items-center gap-2 font-medium text-gray-700"><input type="checkbox" name="amenities[]" value="Car Parking"> Car Parking</label>
                            <label class="flex items-center gap-2 font-medium text-gray-700"><input type="checkbox" name="amenities[]" value="Green Park"> Green Park</label>
                            <label class="flex items-center gap-2 font-medium text-gray-700"><input type="checkbox" name="amenities[]" value="Power Backup"> Power Backup</label>
                            <label class="flex items-center gap-2 font-medium text-gray-700"><input type="checkbox" name="amenities[]" value="Kids Play Area"> Kids Play Area</label>
                            <label class="flex items-center gap-2 font-medium text-gray-700"><input type="checkbox" name="amenities[]" value="Wide Roads"> Wide Roads</label>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Property Image Banners (Select Multiple)</label>
                        <input type="file" name="property_images[]" accept="image/*" multiple class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                        <p class="text-[10px] text-gray-400 mt-1">You can select multiple images at once.</p>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">About Site / Detailed Description</label>
                        <textarea name="description" rows="3" required placeholder="Write clear titles, infrastructure development, registry availability..." class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
                        <button type="button" onclick="toggleModal()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition">Cancel</button>
                        <button type="submit" name="add_listing" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-md">Publish Listing</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Listings Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php if($listings && mysqli_num_rows($listings) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($listings)): ?>
                    <div class="bg-[#f1f3f5] rounded-xl p-3.5 flex flex-col justify-between space-y-3">
                        <div>
                            <?php if(!empty($row['image'])): ?>
                                <img src="../<?= htmlspecialchars($row['image']); ?>" alt="Property" class="w-full h-24 object-cover rounded-lg mb-2">
                            <?php endif; ?>
                            <h4 class="text-xs font-extrabold text-gray-900 truncate"><?= htmlspecialchars($row['title']); ?></h4>
                            <div class="flex justify-between items-center mt-2 text-[11px] text-gray-500">
                                <span>Total Leads</span>
                                <span class="font-bold text-gray-900">1268</span>
                            </div>
                            <div class="text-[9px] text-gray-400 mt-0.5 truncate"><?= htmlspecialchars($row['location']); ?></div>
                        </div>

                        <div class="space-y-1.5 pt-1">
                            <a href="leads?listing_id=<?= $row['id']; ?>" class="w-full bg-[#ffcc00] hover:bg-[#e6b800] text-gray-900 font-bold py-1.5 px-3 rounded-lg transition text-center block text-[11px] shadow-sm flex items-center justify-between">
                                <span>View Leads</span>
                                <i class="fa-solid fa-chevron-right text-[8px]"></i>
                            </a>
                            <div class="flex gap-1.5">
                                <a href="edit-listing?id=<?= $row['id']; ?>" class="flex-grow bg-blue-600 hover:bg-blue-700 text-white font-bold py-1.5 px-2 rounded-lg transition text-center text-[11px] shadow-sm">
                                    Manage Listing
                                </a>
                                <a href="listings?action=delete&id=<?= $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this listing?');" class="bg-red-100 hover:bg-red-600 text-red-600 hover:text-white px-2.5 py-1.5 rounded-lg transition text-[11px] font-bold border border-red-200">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full bg-[#f1f3f5] rounded-xl p-8 text-center text-gray-500 text-xs">
                    No listings found. Click on <button onclick="toggleModal()" class="text-blue-600 font-bold underline">+ Add New Listing</button> to create your first property card.
                </div>
            <?php endif; ?>
        </div>

    </main>

    <!-- Modal Script & Dynamic Fields -->
    <script>
        function toggleModal() {
            const modal = document.getElementById('listing-modal');
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
            } else {
                modal.classList.add('hidden');
            }
        }

        function handlePropertyTypeChange() {
            const propType = document.getElementById('property_type').value;
            const roomContainer = document.getElementById('room-specs-container');
            const bedInput = document.getElementById('bedrooms_input');
            const bathInput = document.getElementById('bathrooms_input');

            if (propType === 'Plot' || propType === 'Commercial Land') {
                bedInput.value = '0';
                bathInput.value = '0';
                roomContainer.style.display = 'none';
            } else {
                roomContainer.style.display = 'grid';
            }
        }
    </script>
</body>
</html>