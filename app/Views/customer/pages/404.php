<div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="text-center px-4">
        <h1 class="text-6xl font-bold text-gray-900 mb-4">404</h1>
        <h2 class="text-2xl font-semibold text-gray-700 mb-4">Page Not Found</h2>
        <p class="text-gray-600 mb-8 max-w-md">The page you're looking for doesn't exist or has been moved.</p>

        <div class="flex flex-wrap justify-center gap-4">
            <a href="<?php echo baseUrl('/'); ?>" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">Go Home</a>
            <?php if (!auth()): ?>
                <a href="<?php echo baseUrl('/register'); ?>" class="bg-gray-200 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">Sign Up</a>
            <?php else: ?>
                <a href="<?php echo baseUrl('/designer'); ?>" class="bg-gray-200 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">Start Designing</a>
            <?php endif; ?>
        </div>
    </div>
</div>
