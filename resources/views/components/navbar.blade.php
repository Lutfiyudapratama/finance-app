<?php
// navbar.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Finance</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        function toggleMenu() {
            document.getElementById("mobile-menu").classList.toggle("hidden");
        }

        function toggleProfile() {
            document.getElementById("profile-menu").classList.toggle("hidden");
        }
    </script>

</head>

<body class="bg-gray-900">

    <nav class="fixed top-0 left-0 right-0 z-50 bg-gray-800">
        <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">

            <div class="relative flex h-16 items-center justify-between">

                <!-- Mobile button -->
                <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">

                    <button onclick="toggleMenu()"
                        class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/5 hover:text-white">

                        <span class="sr-only">Open main menu</span>

                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>

                    </button>

                </div>

                <!-- Logo -->
                <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">

                    <div class="flex shrink-0 items-center">
                        <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
                            class="h-8 w-auto">
                    </div>

                    <!-- Desktop menu -->
                    <div class="hidden sm:ml-6 sm:block">

                        <div class="flex space-x-4">

                            <a href="/home"
                                class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">
                                Home
                            </a>

                            <a href="/dashboard"
                                class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">
                                Dashboard
                            </a>

                            <a href="#"
                                class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">
                                Projects
                            </a>

                            <a href="#"
                                class="rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">
                                Calendar
                            </a>

                        </div>

                    </div>

                </div>

                <!-- Right menu -->
                <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:static sm:ml-6 sm:pr-0">

                    <!-- Notification -->
                    <button class="relative rounded-full p-1 text-gray-400">

                        <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor">
                            <path
                                d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022" />
                        </svg>

                    </button>

                    <!-- Profile -->
                    <div class="relative ml-3">

                        <button onclick="toggleProfile()" class="flex rounded-full">

                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e"
                                class="size-8 rounded-full bg-gray-800">

                        </button>

                        <!-- Dropdown -->
                        <div id="profile-menu"
                            class="hidden absolute right-0 mt-2 w-48 rounded-md bg-white py-1 shadow-lg">

                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Your profile
                            </a>

                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Settings
                            </a>

                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Sign out
                            </a>

                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden sm:hidden">

            <div class="space-y-1 px-2 pt-2 pb-3">

                <a href="#" class="block rounded-md bg-gray-900 px-3 py-2 text-base font-medium text-white">
                    Dashboard
                </a>

                <a href="#"
                    class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">
                    Team
                </a>

                <a href="#"
                    class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">
                    Projects
                </a>

                <a href="#"
                    class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">
                    Calendar
                </a>

            </div>

        </div>

    </nav>

</body>

</html>
