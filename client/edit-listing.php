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
$listing_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$success = $error = '';

// Fetch listing details to ensure it belongs to this client
$result = mysqli_query($conn, "SELECT * FROM listings WHERE id = $listing_id AND user_id = $client_id");
if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: listings");
    exit();
}
$listing = mysqli_fetch_assoc($result);

// Handle Update Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_listing'])) {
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

    // Multiple Images Upload Handling
    $image_query_part = "";
    if (isset($_FILES['property_images']) && !empty($_FILES['property_images']['name'][0])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $total_files = count($_FILES['property_images']['name']);
        $uploaded_images = [];
        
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
        
        if (!empty($uploaded_images)) {
            $primary_image = $uploaded_images[0];
            $image_query_part = ", image = '$primary_image'";
        }
    }

    $update_query = "UPDATE listings SET title = '$title', price = '$price', location = '$location', property_type = '$property_type', bedrooms = $bedrooms, bathrooms = $bathrooms, area_sqft = '$area_sqft', amenities = '$amenities', map_location = '$map_location', description = '$description' $image_query_part WHERE id = $listing_id AND user_id = $client_id";
    
    if (mysqli_query($conn, $update_query)) {
        $success = "Listing updated successfully!";
        // Refresh listing data
        $listing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM listings WHERE id = $listing_id AND user_id = $client_id"));
    } else {
        $error = "Error updating listing: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Listing - Click Brick Client Portal</title>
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
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Edit Property Listing</h1>
                <p class="text-xs font-medium text-gray-600 mt-0.5">
                    <span class="text-[#e91e63] font-semibold">@<?= htmlspecialchars($username); ?></span> update your property details and images below.
                </p>
            </div>
            <a href="listings" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold transition">← Back to Listings</a>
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

        <!-- Edit Form Box -->
        <div class="bg-[#f1f3f5] rounded-2xl p-6 shadow-sm border border-gray-200/60 max-w-4xl">
            <form action="" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Property Title</label>
                    <input type="text" name="title" value="<?= htmlspecialchars($listing['title']); ?>" required class="w-full bg-white border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Price (₹)</label>
                        <input type="text" name="price" value="<?= htmlspecialchars($listing['price']); ?>" required class="w-full bg-white border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Location / Address</label>
                        <input type="text" name="location" value="<?= htmlspecialchars($listing['location']); ?>" required class="w-full bg-white border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Property Type</label>
                        <select name="property_type" id="property_type" onchange="handlePropertyTypeChange()" class="w-full bg-white border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="Apartment" <?= ($listing['property_type'] == 'Apartment') ? 'selected' : ''; ?>>Apartment / 3 BHK</option>
                            <option value="Villa" <?= ($listing['property_type'] == 'Villa') ? 'selected' : ''; ?>>Villa / House</option>
                            <option value="Plot" <?= ($listing['property_type'] == 'Plot') ? 'selected' : ''; ?>>Plot / Land</option>
                            <option value="Commercial Land" <?= ($listing['property_type'] == 'Commercial Land') ? 'selected' : ''; ?>>Commercial Land</option>
                            <option value="Shop" <?= ($listing['property_type'] == 'Shop') ? 'selected' : ''; ?>>Shop / Office</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Area (Sq. Ft.)</label>
                    <input type="text" name="area_sqft" value="<?= htmlspecialchars($listing['area_sqft']); ?>" required class="w-full bg-white border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div id="room-specs-container" class="grid grid-cols-1 md:grid-cols-2 gap-4" style="<?= ($listing['property_type'] == 'Plot' || $listing['property_type'] == 'Commercial Land') ? 'display:none;' : ''; ?>">
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Bedrooms</label>
                        <input type="number" name="bedrooms" id="bedrooms_input" value="<?= $listing['bedrooms']; ?>" class="w-full bg-white border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Bathrooms</label>
                        <input type="number" name="bathrooms" id="bathrooms_input" value="<?= $listing['bathrooms']; ?>" class="w-full bg-white border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Google Maps Embed Link / Location URL</label>
                    <input type="url" name="map_location" value="<?= htmlspecialchars($listing['map_location']); ?>" class="w-full bg-white border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <?php 
                $current_amenities = explode(',', $listing['amenities']); 
                $all_amenities = ["Swimming Pool", "Modern Gym", "24/7 Security", "Car Parking", "Green Park", "Power Backup", "Kids Play Area", "Wide Roads"];
                ?>
                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-2">Amenities & Perks</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 bg-white p-3 rounded-xl border border-gray-200">
                        <?php foreach($all_amenities as $amenity): ?>
                            <label class="flex items-center gap-2 font-medium text-gray-700">
                                <input type="checkbox" name="amenities[]" value="<?= $amenity; ?>" <?= in_array($amenity, $current_amenities) ? 'checked' : ''; ?>> <?= $amenity; ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Property Images (Select Multiple to Replace/Add)</label>
                    <?php if(!empty($listing['image'])): ?>
                        <div class="mb-2">
                            <span class="text-[10px] text-gray-500 font-bold block mb-1">Current Banner Image:</span>
                            <img src="../<?= htmlspecialchars($listing['image']); ?>" alt="Current Image" class="w-32 h-20 object-cover rounded-lg border">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="property_images[]" accept="image/*" multiple class="w-full bg-white border border-gray-200 rounded-xl p-2 font-semibold outline-none focus:ring-2 focus:ring-blue-600">
                    <p class="text-[10px] text-gray-400 mt-1">Uploading new images will update the property banner.</p>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">About Site / Detailed Description</label>
                    <textarea name="description" rows="4" required class="w-full bg-white border border-gray-200 rounded-xl p-3 font-semibold outline-none focus:ring-2 focus:ring-blue-600"><?= htmlspecialchars($listing['description']); ?></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-gray-200">
                    <a href="listings" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-xl transition">Cancel</a>
                    <button type="submit" name="update_listing" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-md">Update Listing</button>
                </div>
            </form>
        </div>
    </main>

    <script>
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