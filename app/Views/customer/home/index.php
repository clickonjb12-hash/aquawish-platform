<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Custom Water Bottle Labels</h1>
                <p class="text-xl mb-6 text-blue-100">Design beautiful personalized water bottle labels for your event. Perfect for weddings, birthdays, corporate events, and more.</p>
                <div class="flex flex-wrap gap-4">
                    <?php if (auth()): ?>
                        <a href="<?php echo baseUrl('/designer'); ?>" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">Start Designing</a>
                        <a href="<?php echo baseUrl('/orders'); ?>" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">View My Orders</a>
                    <?php else: ?>
                        <a href="<?php echo baseUrl('/register'); ?>" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">Get Started</a>
                        <a href="<?php echo baseUrl('/login'); ?>" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">Sign In</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="bg-blue-500 rounded-lg p-8 text-center">
                    <div class="bg-white rounded-full w-32 h-32 mx-auto mb-4 flex items-center justify-center">
                        <span class="text-5xl">💧</span>
                    </div>
                    <p class="text-lg">Bring Your Event to Life</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <p class="text-4xl font-bold text-blue-600 mb-2"><?php echo $stats['total_customers']; ?></p>
                <p class="text-gray-600">Happy Customers</p>
            </div>
            <div class="text-center">
                <p class="text-4xl font-bold text-blue-600 mb-2"><?php echo $stats['total_orders']; ?></p>
                <p class="text-gray-600">Orders Completed</p>
            </div>
            <div class="text-center">
                <p class="text-4xl font-bold text-blue-600 mb-2"><?php echo $stats['completed_orders']; ?></p>
                <p class="text-gray-600">Successful Deliveries</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Why Choose AquaWish?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-6 rounded-lg shadow text-center hover:shadow-lg transition">
                <div class="text-4xl mb-4">🎨</div>
                <h3 class="font-semibold mb-2">Easy Designer</h3>
                <p class="text-gray-600 text-sm">Intuitive design tool with drag-and-drop functionality</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center hover:shadow-lg transition">
                <div class="text-4xl mb-4">📦</div>
                <h3 class="font-semibold mb-2">Quality Bottles</h3>
                <p class="text-gray-600 text-sm">Premium water bottles in multiple sizes</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center hover:shadow-lg transition">
                <div class="text-4xl mb-4">⚡</div>
                <h3 class="font-semibold mb-2">Fast Delivery</h3>
                <p class="text-gray-600 text-sm">Quick turnaround time for your orders</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center hover:shadow-lg transition">
                <div class="text-4xl mb-4">💬</div>
                <h3 class="font-semibold mb-2">Support</h3>
                <p class="text-gray-600 text-sm">Responsive customer support team</p>
            </div>
        </div>
    </div>
</section>

<!-- Templates Section -->
<?php if (!empty($featuredTemplates)): ?>
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Featured Templates</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($featuredTemplates as $template): ?>
                <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                    <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                        <?php if ($template['image_url']): ?>
                            <img src="<?php echo htmlspecialchars($template['image_url']); ?>" alt="<?php echo htmlspecialchars($template['name']); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span class="text-3xl">🎨</span>
                        <?php endif; ?>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold mb-2"><?php echo htmlspecialchars($template['name']); ?></h3>
                        <p class="text-gray-600 text-sm mb-4"><?php echo htmlspecialchars($template['category']); ?></p>
                        <?php if (auth()): ?>
                            <a href="<?php echo baseUrl('/designer/template/' . $template['id']); ?>" class="text-blue-600 hover:text-blue-800 font-semibold">Use Template →</a>
                        <?php else: ?>
                            <a href="<?php echo baseUrl('/register'); ?>" class="text-blue-600 hover:text-blue-800 font-semibold">Sign Up to Use →</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Event Types Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Perfect For Any Event</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-6 border-l-4 border-blue-600">
                <h3 class="text-xl font-semibold mb-2">💍 Weddings & Walima</h3>
                <p class="text-gray-600">Custom designs for your special day with bride & groom names</p>
            </div>
            <div class="p-6 border-l-4 border-pink-600">
                <h3 class="text-xl font-semibold mb-2">🎂 Birthdays & Milestones</h3>
                <p class="text-gray-600">Celebrate with personalized water bottles for your guests</p>
            </div>
            <div class="p-6 border-l-4 border-green-600">
                <h3 class="text-xl font-semibold mb-2">🏢 Corporate Events</h3>
                <p class="text-gray-600">Branded bottles for conferences, training, and team building</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-blue-600 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Ready to Create Your Custom Labels?</h2>
        <p class="text-xl mb-8 text-blue-100">Join thousands of happy customers who have personalized their events with AquaWish</p>
        <?php if (!auth()): ?>
            <a href="<?php echo baseUrl('/register'); ?>" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition inline-block">Get Started Now</a>
        <?php endif; ?>
    </div>
</section>

<!-- Process Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">How It Works</h2>
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="text-center mb-8 md:mb-0">
                <div class="bg-blue-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">1</div>
                <h3 class="font-semibold mb-2">Design</h3>
                <p class="text-gray-600 text-sm">Use our designer to create your custom label</p>
            </div>
            <div class="hidden md:block text-blue-400 text-3xl mb-8">→</div>
            <div class="text-center mb-8 md:mb-0">
                <div class="bg-blue-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">2</div>
                <h3 class="font-semibold mb-2">Review</h3>
                <p class="text-gray-600 text-sm">Submit your design for approval</p>
            </div>
            <div class="hidden md:block text-blue-400 text-3xl mb-8">→</div>
            <div class="text-center mb-8 md:mb-0">
                <div class="bg-blue-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">3</div>
                <h3 class="font-semibold mb-2">Print</h3>
                <p class="text-gray-600 text-sm">We print your labels on quality bottles</p>
            </div>
            <div class="hidden md:block text-blue-400 text-3xl mb-8">→</div>
            <div class="text-center">
                <div class="bg-blue-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">4</div>
                <h3 class="font-semibold mb-2">Deliver</h3>
                <p class="text-gray-600 text-sm">Receive your bottles ready for your event</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Frequently Asked Questions</h2>
        <div class="space-y-4">
            <details class="bg-white p-6 rounded-lg shadow">
                <summary class="font-semibold cursor-pointer">What are the available bottle sizes?</summary>
                <p class="text-gray-600 mt-4">We offer 250ml, 500ml, and 1000ml bottles. Each size has different pricing.</p>
            </details>
            <details class="bg-white p-6 rounded-lg shadow">
                <summary class="font-semibold cursor-pointer">How long does delivery take?</summary>
                <p class="text-gray-600 mt-4">Standard delivery takes 7-10 days from approval. Express delivery available for urgent orders.</p>
            </details>
            <details class="bg-white p-6 rounded-lg shadow">
                <summary class="font-semibold cursor-pointer">Can I make changes after approval?</summary>
                <p class="text-gray-600 mt-4">Yes, you can request revisions up until printing starts. There may be additional charges for major changes.</p>
            </details>
            <details class="bg-white p-6 rounded-lg shadow">
                <summary class="font-semibold cursor-pointer">What payment methods do you accept?</summary>
                <p class="text-gray-600 mt-4">We accept bank transfers, bKash, Nagad, and card payments. Payment is due before production.</p>
            </details>
        </div>
    </div>
</section>
