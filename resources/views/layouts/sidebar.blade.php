<!-- Sidebar -->
<aside id="sidebar"
  class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full sm:translate-x-0 bg-white border-r border-gray-200">
   <div class="h-full px-3 pb-4 overflow-y-auto">
        <ul class="space-y-2 font-medium">
            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center p-2 rounded-lg text-gray-700 hover:bg-gray-200">
                    📊 <span class="ml-2">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('balita.index') }}" class="flex items-center p-2 rounded-lg text-gray-700 hover:bg-gray-200">
                    👶 <span class="ml-2">Balita</span>
                </a>
            </li>
            <li>
                <a href="{{ route('kunjungan.index') }}" class="flex items-center p-2 rounded-lg text-gray-700 hover:bg-gray-200">
                    📅 <span class="ml-2">Kunjungan</span>
                </a>
            </li>
        </ul>
    </div>
</aside>