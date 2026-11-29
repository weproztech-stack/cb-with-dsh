<?php
session_start();
include 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email' AND status = 'active'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        if ($password == $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard");
                exit();
            } else {
                header("Location: client/dashboard");
                exit();
            }
        } else {
            $error = "Invalid password! Please try again.";
        }
    } else {
        $error = "User not found or account is inactive!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Portal Login - Click Brick</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.9);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-emerald-50/30 to-slate-100 text-gray-800 flex items-center justify-center min-h-screen selection:bg-emerald-600 selection:text-white p-4">

    <div class="glass-card p-8 md:p-10 rounded-3xl shadow-2xl max-w-md w-full relative overflow-hidden">
        
        <!-- Decorative Glow Blur -->
        <div class="absolute -right-16 -top-16 w-48 h-48 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>

        <!-- Brand / Logo Area -->
        <div class="text-center mb-8 relative z-10">
            <div class="flex justify-center mb-4">
                <img src="uploads/Blue.png" alt="Click Brick" class="h-12 w-auto object-contain" onerror="this.style.display='none'; document.getElementById('logo-fallback').style.display='flex';">
                <div id="logo-fallback" style="display:none;" class="w-12 h-12 bg-emerald-600 text-white rounded-2xl items-center justify-center text-xl font-black shadow-lg shadow-emerald-600/30">
                    <i class="fa-solid fa-house"></i>
                </div>
            </div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Portal Access</h2>
            <p class="text-xs text-gray-500 mt-1 font-medium">Sign in to manage Click Brick admin & client dashboard</p>
        </div>

        <!-- Error Alert -->
        <?php if($error): ?>
            <div class="bg-red-50 text-red-600 text-xs p-4 rounded-xl mb-6 font-semibold border border-red-200 shadow-sm flex items-center gap-2 relative z-10">
                <i class="fa-solid fa-circle-exclamation text-sm"></i> <?= $error; ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="" method="POST" class="space-y-5 relative z-10">
            <div>
                <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-xs">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" required placeholder="admin@clickbrick.in" class="w-full bg-white/90 border border-gray-200 rounded-xl pl-10 pr-4 py-3 text-xs font-semibold text-gray-800 outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm transition-all">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-xs">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" required placeholder="••••••••" class="w-full bg-white/90 border border-gray-200 rounded-xl pl-10 pr-4 py-3 text-xs font-semibold text-gray-800 outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm transition-all">
                </div>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3.5 px-4 rounded-xl transition shadow-lg shadow-emerald-600/20 text-xs flex items-center justify-center gap-2">
                <span>Sign In to Dashboard</span>
                <i class="fa-solid fa-arrow-right-to-bracket text-[11px]"></i>
            </button>
        </form>

        <!-- Footer Back Link -->
        <div class="text-center mt-6 pt-6 border-t border-gray-200/60 relative z-10">
            <a href="index" class="text-xs font-bold text-gray-500 hover:text-emerald-600 transition flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Click Brick Website
            </a>
        </div>

    </div>

</body>
</html>