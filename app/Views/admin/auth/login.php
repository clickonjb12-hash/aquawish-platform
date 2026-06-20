<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - AquaWish</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-600 to-blue-800">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 bg-white rounded-lg shadow-xl p-8">
            <div>
                <h2 class="text-center text-3xl font-extrabold text-gray-900">Admin Panel</h2>
                <p class="mt-2 text-center text-sm text-gray-600">Sign in to your administrator account</p>
            </div>

            <form class="mt-8 space-y-6" method="POST" action="<?php echo baseUrl('/admin/login'); ?>">
                <!-- CSRF Token -->
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo csrfToken(); ?>">

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input id="email" name="email" type="email" required
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="admin@aquawish.com"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    <?php if (isset($errors['email'])): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo $errors['email'][0]; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="••••••••">
                    <?php if (isset($errors['password'])): ?>
                        <p class="text-red-600 text-sm mt-1"><?php echo $errors['password'][0]; ?></p>
                    <?php endif; ?>
                </div>

                <?php if (isset($errors['login'])): ?>
                    <div class="rounded-md bg-red-50 p-4">
                        <p class="text-sm font-medium text-red-800">
                            <?php echo $errors['login'][0]; ?>
                        </p>
                    </div>
                <?php endif; ?>

                <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Sign in
                </button>
            </form>

            <div class="border-t pt-4">
                <p class="text-center text-sm text-gray-600">
                    <strong>Demo Credentials:</strong><br>
                    Email: admin@aquawish.com<br>
                    Password: Admin@12345<br>
                    <span class="text-red-600">⚠️ Change password on first login</span>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
