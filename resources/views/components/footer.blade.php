<div>
    <footer class="bg-white border-t border-gray-200">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="col-span-2 md:col-span-1">
                <span class="text-xl font-bold text-indigo-600">{{ config('app.name') }}</span>
                <p class="mt-4 text-gray-500 text-sm">
                    Making the web a better place, one line of code at a time.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Solutions</h3>
                <ul class="mt-4 space-y-2">
                    <li><a href="#" class="text-base text-gray-600 hover:text-indigo-600 transition">Marketing</a></li>
                    <li><a href="#" class="text-base text-gray-600 hover:text-indigo-600 transition">Analytics</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Support</h3>
                <ul class="mt-4 space-y-2">
                    <li><a href="#" class="text-base text-gray-600 hover:text-indigo-600 transition">Documentation</a></li>
                    <li><a href="#" class="text-base text-gray-600 hover:text-indigo-600 transition">Guides</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Legal</h3>
                <ul class="mt-4 space-y-2">
                    <li><a href="#" class="text-base text-gray-600 hover:text-indigo-600 transition">Privacy</a></li>
                    <li><a href="#" class="text-base text-gray-600 hover:text-indigo-600 transition">Terms</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-8 border-t border-gray-200 pt-8 flex items-center justify-between">
            <p class="text-base text-gray-400">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
            <div class="flex space-x-6">
                </div>
        </div>
    </div>
</footer>


</div>