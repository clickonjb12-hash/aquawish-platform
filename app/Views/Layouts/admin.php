<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>AquaWish Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="<?php echo assetUrl('css/admin.css'); ?>">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-900 text-white">
            <div class="p-6 border-b border-gray-800">
                <h1 class="text-2xl font-bold">AquaWish</h1>
                <p class="text-sm text-gray-400">Admin Panel</p>
            </div>

            <nav class="mt-6">
                <a href="<?php echo baseUrl('/admin/dashboard'); ?>" class="block px-6 py-3 hover:bg-gray-800">Dashboard</a>
                <a href="<?php echo baseUrl('/admin/orders'); ?>" class="block px-6 py-3 hover:bg-gray-800">Orders</a>
                <a href="<?php echo baseUrl('/admin/templates'); ?>" class="block px-6 py-3 hover:bg-gray-800">Templates</a>
                <a href="<?php echo baseUrl('/admin/pages'); ?>" class="block px-6 py-3 hover:bg-gray-800">Pages</a>
                <a href="<?php echo baseUrl('/admin/settings'); ?>" class="block px-6 py-3 hover:bg-gray-800">Settings</a>
            </nav>

            <div class="absolute bottom-0 left-0 right-0 p-6 w-64 border-t border-gray-800">
                <p class="text-sm mb-2"><?php echo htmlspecialchars(Auth::user()['name']); ?></p>
                <a href="<?php echo baseUrl('/admin/logout'); ?>" class="text-red-400 hover:text-red-300">Logout</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <div class="bg-white shadow-md h-16 flex items-center px-8">
                <h2 class="text-2xl font-bold"><?php echo $pageTitle ?? 'Dashboard'; ?></h2>
            </div>

            <!-- Flash Messages -->
            <?php if (hasFlash('message')): ?>
                <div class="mx-8 mt-4 p-4 rounded <?php
                    $type = getFlash('type');
                    echo $type === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700';
                ?>">
                    <?php echo htmlspecialchars(getFlash('message')); ?>
                </div>
            <?php endif; ?>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-8">
                <?php echo $content; ?>
            </main>
        </div>
    </div>

    <script src="<?php echo assetUrl('js/admin.js'); ?>"></script>
</body>
</html>
