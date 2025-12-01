<!-- Footer -->
<footer class="bg-indigo-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Company Info -->
            <div class="space-y-4">
                <h3 class="text-xl font-bold text-white">Asset System</h3>
                <p class="text-sm text-gray-400">
                    Streamlining asset management with modern technology and intuitive design.
                </p>
            </div>

            <!-- Navigation Links -->
            <div class="space-y-4">
                <h4 class="text-lg font-semibold text-white">Quick Links</h4>
                <div class="space-y-2">
                    <button @click="$wire.goToAbout()" class="block text-sm hover:text-white transition-colors duration-200 hover:translate-x-1 transform">
                        About
                    </button>
                    <button @click="$wire.goToContact()" class="block text-sm hover:text-white transition-colors duration-200 hover:translate-x-1 transform">
                        Contact Us
                    </button>
                </div>
            </div>

            <!-- Social Media -->
            <div class="space-y-4">
                <h4 class="text-lg font-semibold text-white">Follow Us</h4>
                <div class="flex space-x-4">
                    <!-- Facebook -->
                    <button @click="$wire.goToSocial('facebook')"
                            class="p-2 rounded-full bg-indigo-800 hover:bg-blue-600 transition-all duration-200 hover:scale-110 transform"
                            title="Facebook">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </button>

                    <!-- Instagram -->
                    <button @click="$wire.goToSocial('instagram')"
                            class="p-2 rounded-full bg-indigo-800 hover:bg-pink-600 transition-all duration-200 hover:scale-110 transform"
                            title="Instagram">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12.017 0C8.396 0 7.966.021 6.675.049c-1.272.028-2.14.136-2.897.289a4.943 4.943 0 00-1.777.9 4.943 4.943 0 00-.9 1.777c-.153.757-.261 1.625-.289 2.897C1.99 7.966 1.969 8.396 1.969 12.017s.021 4.051.049 5.342c.028 1.272.136 2.14.289 2.897a4.943 4.943 0 00.9 1.777 4.943 4.943 0 001.777.9c.757.153 1.625.261 2.897.289 1.291.028 1.721.049 5.342.049s4.051-.021 5.342-.049c1.272-.028 2.14-.136 2.897-.289a4.943 4.943 0 001.777-.9 4.943 4.943 0 00.9-1.777c.153-.757.261-1.625.289-2.897.028-1.291.049-1.721.049-5.342s-.021-4.051-.049-5.342c-.028-1.272-.136-2.14-.289-2.897a4.943 4.943 0 00-.9-1.777 4.943 4.943 0 00-1.777-.9c-.757-.153-1.625-.261-2.897-.289C16.068.021 15.638 0 12.017 0zm0 1.969c3.567 0 3.985.014 5.39.039 1.234.025 1.895.13 2.342.218.558.112.958.245 1.376.563.419.318.752.74.97 1.159.218.419.331 1.079.443 1.637.088.447.193 1.108.218 2.342.025 1.405.039 1.823.039 5.39s-.014 3.985-.039 5.39c-.025 1.234-.13 1.895-.218 2.342-.112.558-.245.958-.563 1.376-.318.419-.74.752-1.159.97-.419.218-1.079.331-1.637.443-.447.088-1.108.193-2.342.218-1.405.025-1.823.039-5.39.039s-3.985-.014-5.39-.039c-1.234-.025-1.895-.13-2.342-.218-.558-.112-.958-.245-1.376-.563-.419-.318-.752-.74-.97-1.159-.218-.419-.331-1.079-.443-1.637-.088-.447-.193-1.108-.218-2.342C2.982 8.002 2.968 7.584 2.968 4.017s.014-3.985.039-5.39c.025-1.234.13-1.895.218-2.342.112-.558.245-.958.563-1.376.318-.419.74-.752 1.159-.97.419-.218 1.079-.331 1.637-.443.447-.088 1.108-.193 2.342-.218 1.405-.025 1.823-.039 5.39-.039zM12.017 6.267a5.75 5.75 0 100 11.5 5.75 5.75 0 000-11.5zm0 9.483a3.733 3.733 0 110-7.466 3.733 3.733 0 010 7.466zm5.884-9.683a1.345 1.345 0 11-2.69 0 1.345 1.345 0 012.69 0z"/>
                        </svg>
                    </button>

                    <!-- Twitter/X -->
                    <button @click="$wire.goToSocial('twitter')"
                            class="p-2 rounded-full bg-indigo-800 hover:bg-black transition-all duration-200 hover:scale-110 transform"
                            title="X (Twitter)">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </button>

                    <!-- GitHub -->
                    <button @click="$wire.goToSocial('github')"
                            class="p-2 rounded-full bg-indigo-800 hover:bg-gray-700 transition-all duration-200 hover:scale-110 transform"
                            title="GitHub">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                    </button>

                    <!-- YouTube -->
                    <button @click="$wire.goToSocial('youtube')"
                            class="p-2 rounded-full bg-indigo-800 hover:bg-red-600 transition-all duration-200 hover:scale-110 transform"
                            title="YouTube">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-gray-800 mt-8 pt-8 text-center">
            <p class="text-sm text-gray-400">
                © 2025 Your Company, Inc. All rights reserved.
            </p>
        </div>
    </div>
</footer>
