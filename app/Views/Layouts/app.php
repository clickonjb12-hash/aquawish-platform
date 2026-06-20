<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>AquaWish</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo assetUrl('css/custom.css'); ?>">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0">
                    <a href="<?php echo baseUrl('/'); ?>" class="text-2xl font-bold text-blue-600">AquaWish</a>
                </div>

                <div class="flex items-center space-x-4">
                    <?php if (Auth::check()): ?>
                        <span class="text-gray-700">Welcome, <?php echo htmlspecialchars(Auth::user()['name']); ?></span>
                        <a href="<?php echo baseUrl('/account'); ?>" class="text-blue-600 hover:text-blue-800">Account</a>
                        <a href="<?php echo baseUrl('/logout'); ?>" class="text-red-600 hover:text-red-800">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo baseUrl('/login'); ?>" class="text-blue-600 hover:text-blue-800">Login</a>
                        <a href="<?php echo baseUrl('/register'); ?>" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if (hasFlash('message')): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="p-4 rounded <?php
                $type = getFlash('type');
                echo $type === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700';
            ?>">
                <?php echo htmlspecialchars(getFlash('message')); ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <?php echo $content; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-gray-400">
                <p>&copy; <?php echo date('Y'); ?> AquaWish. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo assetUrl('js/app.js'); ?>"></script>
</body>
</html>
