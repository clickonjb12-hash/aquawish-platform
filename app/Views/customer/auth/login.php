<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">Sign in to your account</h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Don't have an account?
                <a href="<?php echo baseUrl('/register'); ?>" class="font-medium text-blue-600 hover:text-blue-500">Create one</a>
            </p>
        </div>

        <form class="mt-8 space-y-6" method="POST" action="<?php echo baseUrl('/login'); ?>">
            <div class="rounded-md shadow-sm -space-y-px">
                <!-- CSRF Token -->
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo csrfToken(); ?>">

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

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="••••••••">
                    <?php if (isset($errors['password'])): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo $errors['password'][0]; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Remember Me -->
                <div class="mb-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-900">
                            Remember me
                        </label>
                    </div>
                    <div class="text-sm">
                        <a href="<?php echo baseUrl('/forgot-password'); ?>" class="font-medium text-blue-600 hover:text-blue-500">
                            Forgot your password?
                        </a>
                    </div>
                </div>
            </div>

            <?php if (isset($errors['login'])): ?>
                <div class="rounded-md bg-red-50 p-4">
                    <p class="text-sm font-medium text-red-800">
                        <?php echo $errors['login'][0]; ?>
                    </p>
                </div>
            <?php endif; ?>

            <div>
                <button type="submit"
                    class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Sign in
                </button>
            </div>
        </form>
    </div>
</div>
