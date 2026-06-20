<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">Create Account</h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Already have an account?
                <a href="<?php echo baseUrl('/login'); ?>" class="font-medium text-blue-600 hover:text-blue-500">Login</a>
            </p>
        </div>

        <form class="mt-8 space-y-6" method="POST" action="<?php echo baseUrl('/register'); ?>">
            <div class="rounded-md shadow-sm -space-y-px">
                <!-- CSRF Token -->
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo csrfToken(); ?>">

                <!-- Full Name -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input id="name" name="name" type="text" required
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="John Doe"
                        value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    <?php if (isset($errors['name'])): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo $errors['name'][0]; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input id="email" name="email" type="email" required
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="john@example.com"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    <?php if (isset($errors['email'])): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo $errors['email'][0]; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Phone -->
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <input id="phone" name="phone" type="tel"
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="+8801700000000"
                        value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>

                <!-- WhatsApp Number -->
                <div class="mb-4">
                    <label for="whatsapp_number" class="block text-sm font-medium text-gray-700">WhatsApp Number (Required)</label>
                    <input id="whatsapp_number" name="whatsapp_number" type="tel" required
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="+8801700000000"
                        value="<?php echo isset($_POST['whatsapp_number']) ? htmlspecialchars($_POST['whatsapp_number']) : ''; ?>">
                    <?php if (isset($errors['whatsapp_number'])): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo $errors['whatsapp_number'][0]; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="••••••••">
                    <p class="text-xs text-gray-500 mt-1">Min 8 characters</p>
                    <?php if (isset($errors['password'])): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo $errors['password'][0]; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="••••••••">
                    <?php if (isset($errors['password_confirmation'])): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo $errors['password_confirmation'][0]; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Terms -->
                <div class="mb-4 flex items-center">
                    <input id="terms" name="terms" type="checkbox" required
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="terms" class="ml-2 block text-sm text-gray-900">
                        I agree to the terms and conditions
                    </label>
                </div>
            </div>

            <div>
                <button type="submit"
                    class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Create Account
                </button>
            </div>
        </form>
    </div>
</div>
