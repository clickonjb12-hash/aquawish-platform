<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="max-w-2xl mx-auto px-4 py-6">
            <a href="<?php echo baseUrl('/account'); ?>" class="text-blue-600 hover:text-blue-800 mb-4">← Back to Dashboard</a>
            <h1 class="text-3xl font-bold text-gray-900">Edit Profile</h1>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-2xl mx-auto px-4 py-12">
        <!-- Tabs -->
        <div class="flex gap-4 mb-8 border-b">
            <button class="px-4 py-2 border-b-2 border-blue-600 text-blue-600 font-semibold" onclick="showTab('profile')">
                Personal Information
            </button>
            <button class="px-4 py-2 border-b-2 border-transparent text-gray-600 font-semibold hover:text-gray-900" onclick="showTab('security')">
                Security
            </button>
        </div>

        <!-- Profile Tab -->
        <form id="profileForm" class="bg-white rounded-lg shadow p-8 mb-8">
            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">

            <h2 class="text-lg font-semibold mb-6">Personal Information</h2>

            <!-- Full Name -->
            <div class="form-group mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required class="form-control">
                <span class="error-message text-red-600 text-sm mt-1"></span>
            </div>

            <!-- Email -->
            <div class="form-group mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required class="form-control">
                <span class="error-message text-red-600 text-sm mt-1"></span>
            </div>

            <!-- Phone -->
            <div class="form-group mb-6">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" class="form-control">
                <span class="error-message text-red-600 text-sm mt-1"></span>
            </div>

            <!-- WhatsApp Number -->
            <div class="form-group mb-6">
                <label for="whatsappNumber" class="block text-sm font-medium text-gray-700 mb-2">WhatsApp Number *</label>
                <input type="tel" id="whatsappNumber" name="whatsapp_number" value="<?php echo htmlspecialchars($user['whatsapp_number']); ?>" required class="form-control">
                <p class="text-gray-500 text-sm mt-1">We'll use this to send order updates and notifications</p>
                <span class="error-message text-red-600 text-sm mt-1"></span>
            </div>

            <!-- Form Actions -->
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Save Changes
                </button>
                <a href="<?php echo baseUrl('/account'); ?>" class="bg-gray-200 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Cancel
                </a>
            </div>
        </form>

        <!-- Security Tab -->
        <form id="securityForm" class="bg-white rounded-lg shadow p-8 hidden">
            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">

            <h2 class="text-lg font-semibold mb-6">Change Password</h2>

            <!-- Current Password -->
            <div class="form-group mb-6">
                <label for="currentPassword" class="block text-sm font-medium text-gray-700 mb-2">Current Password *</label>
                <input type="password" id="currentPassword" name="current_password" required class="form-control">
                <span class="error-message text-red-600 text-sm mt-1"></span>
            </div>

            <!-- New Password -->
            <div class="form-group mb-6">
                <label for="newPassword" class="block text-sm font-medium text-gray-700 mb-2">New Password *</label>
                <input type="password" id="newPassword" name="new_password" required class="form-control">
                <p class="text-gray-500 text-sm mt-1">Minimum 8 characters with mixed case and numbers</p>
                <span class="error-message text-red-600 text-sm mt-1"></span>
            </div>

            <!-- Confirm Password -->
            <div class="form-group mb-6">
                <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password *</label>
                <input type="password" id="confirmPassword" name="new_password_confirmation" required class="form-control">
                <span class="error-message text-red-600 text-sm mt-1"></span>
            </div>

            <!-- Password Requirements -->
            <div class="bg-blue-50 border-l-4 border-blue-600 p-4 rounded mb-6">
                <h3 class="font-semibold text-blue-900 mb-2">Password Requirements:</h3>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li>✓ At least 8 characters long</li>
                    <li>✓ Mix of uppercase and lowercase letters</li>
                    <li>✓ At least one number</li>
                    <li>✓ Special characters recommended</li>
                </ul>
            </div>

            <!-- Form Actions -->
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Update Password
                </button>
                <a href="<?php echo baseUrl('/account'); ?>" class="bg-gray-200 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.form-control {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 1rem;
    font-family: inherit;
    transition: border-color 0.2s ease;
}

.form-control:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #374151;
    font-weight: 500;
    font-size: 0.875rem;
}

.error-message {
    display: none;
}

.form-control.is-invalid {
    border-color: #ef4444;
}

.form-control.is-invalid ~ .error-message {
    display: block;
}

.hidden {
    display: none !important;
}
</style>

<script>
function showTab(tabName) {
    // Hide all forms
    document.getElementById('profileForm').classList.add('hidden');
    document.getElementById('securityForm').classList.add('hidden');

    // Show selected form
    if (tabName === 'profile') {
        document.getElementById('profileForm').classList.remove('hidden');
    } else if (tabName === 'security') {
        document.getElementById('securityForm').classList.remove('hidden');
    }
}

// Profile Form Handler
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const data = Object.fromEntries(formData);

    AquaWish.ajax.post('/account/profile', JSON.stringify(data), function(err, response) {
        if (err || !response.success) {
            if (response.errors) {
                Object.keys(response.errors).forEach(field => {
                    const input = document.querySelector(`[name="${field}"]`);
                    if (input) {
                        input.classList.add('is-invalid');
                        input.parentElement.querySelector('.error-message').innerHTML = response.errors[field][0];
                    }
                });
            }
            AquaWish.message.error(response.message || 'Failed to update profile');
        } else {
            AquaWish.message.success('Profile updated successfully');
            setTimeout(() => location.reload(), 1500);
        }
    });
});

// Security Form Handler
document.getElementById('securityForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Clear previous errors
    document.querySelectorAll('.form-control').forEach(el => {
        el.classList.remove('is-invalid');
        el.parentElement.querySelector('.error-message').innerHTML = '';
    });

    const formData = new FormData(this);
    const data = Object.fromEntries(formData);

    AquaWish.ajax.post('/account/password', JSON.stringify(data), function(err, response) {
        if (err || !response.success) {
            if (response.errors) {
                Object.keys(response.errors).forEach(field => {
                    const input = document.querySelector(`[name="${field}"]`);
                    if (input) {
                        input.classList.add('is-invalid');
                        input.parentElement.querySelector('.error-message').innerHTML = response.errors[field][0];
                    }
                });
            }
            AquaWish.message.error(response.message || 'Failed to change password');
        } else {
            AquaWish.message.success('Password changed successfully');
            document.getElementById('securityForm').reset();
        }
    });
});
</script>
