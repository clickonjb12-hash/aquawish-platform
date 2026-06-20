<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <h1 class="text-3xl font-bold text-gray-900">Design Your Labels</h1>
            <p class="text-gray-600 mt-2">Choose a template to start designing or continue with recent drafts</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <!-- Quick Start Button -->
        <div class="mb-12">
            <a href="<?php echo baseUrl('/designer/editor'); ?>" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                ➕ Start From Scratch
            </a>
        </div>

        <!-- Recent Drafts Section -->
        <?php if (!empty($recentDrafts)): ?>
            <div class="mb-12">
                <h2 class="text-2xl font-bold mb-6">Recent Drafts</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($recentDrafts as $draft): ?>
                        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                            <div class="h-40 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                <span class="text-white text-4xl">🎨</span>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold mb-2"><?php echo htmlspecialchars($draft['name']); ?></h3>
                                <p class="text-gray-600 text-sm mb-4">Created <?php echo formatDate($draft['created_at'], 'M d, Y'); ?></p>
                                <div class="flex gap-2">
                                    <a href="<?php echo baseUrl('/designer/editor/' . $draft['id']); ?>" class="flex-1 text-center bg-blue-600 text-white px-3 py-2 rounded text-sm font-semibold hover:bg-blue-700 transition">
                                        Edit
                                    </a>
                                    <button onclick="deleteDraft(<?php echo $draft['id']; ?>)" class="flex-1 text-center bg-red-100 text-red-600 px-3 py-2 rounded text-sm font-semibold hover:bg-red-200 transition">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Templates Section -->
        <div>
            <h2 class="text-2xl font-bold mb-6">Templates</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($templates as $template): ?>
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden cursor-pointer group" onclick="loadTemplate(<?php echo $template['id']; ?>)">
                        <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden group-hover:bg-gray-300 transition">
                            <?php if ($template['image_url']): ?>
                                <img src="<?php echo htmlspecialchars($template['image_url']); ?>" alt="<?php echo htmlspecialchars($template['name']); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="text-4xl">🎨</span>
                            <?php endif; ?>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold mb-1"><?php echo htmlspecialchars($template['name']); ?></h3>
                            <p class="text-gray-600 text-sm mb-4 capitalize"><?php echo htmlspecialchars($template['category']); ?></p>
                            <div class="group-hover:block hidden text-center">
                                <span class="text-blue-600 font-semibold">Click to use →</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
function loadTemplate(templateId) {
    AquaWish.ajax.get('/api/templates/' + templateId, function(err, response) {
        if (!err && response.success) {
            // Store template in session/localStorage
            localStorage.setItem('selected_template', JSON.stringify(response.data));
            window.location.href = '/designer/editor';
        } else {
            AquaWish.message.error('Failed to load template');
        }
    });
}

function deleteDraft(draftId) {
    if (confirm('Are you sure you want to delete this draft?')) {
        AquaWish.ajax.delete('/api/drafts/' + draftId, function(err, response) {
            if (!err && response.success) {
                AquaWish.message.success('Draft deleted');
                location.reload();
            } else {
                AquaWish.message.error('Failed to delete draft');
            }
        });
    }
}
</script>
