<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-4xl font-bold"><?php echo htmlspecialchars($page['title']); ?></h1>
            <p class="text-blue-100 mt-2">Learn more about our services</p>
        </div>
    </div>

    <!-- Page Content -->
    <div class="max-w-4xl mx-auto px-4 py-16">
        <div class="bg-white rounded-lg shadow p-8">
            <div class="prose prose-lg max-w-none">
                <?php echo $page['content']; ?>
            </div>

            <!-- Page Sections -->
            <?php if (!empty($page['sections'])): ?>
                <?php
                $sections = json_decode($page['sections'], true);
                if ($sections):
                ?>
                    <div class="mt-12 border-t pt-12">
                        <?php foreach ($sections as $index => $section): ?>
                            <div class="mb-12">
                                <?php if (!empty($section['title'])): ?>
                                    <h2 class="text-2xl font-bold mb-4"><?php echo htmlspecialchars($section['title']); ?></h2>
                                <?php endif; ?>
                                <?php if (!empty($section['content'])): ?>
                                    <div class="text-gray-700 leading-relaxed">
                                        <?php echo $section['content']; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- CTA Section -->
        <div class="bg-blue-100 rounded-lg p-8 mt-12 text-center">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Ready to Get Started?</h3>
            <p class="text-gray-700 mb-6">Create your custom water bottle labels today</p>
            <?php if (auth()): ?>
                <a href="<?php echo baseUrl('/designer'); ?>" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition inline-block">Start Designing</a>
            <?php else: ?>
                <a href="<?php echo baseUrl('/register'); ?>" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition inline-block">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
</div>
