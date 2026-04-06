<button data-drawer-target="separator-sidebar" data-drawer-toggle="separator-sidebar" aria-controls="separator-sidebar"
    type="button"
    class="text-heading bg-transparent box-border border border-transparent hover:bg-gray-700 focus:ring-4 focus:ring-gray-600 font-medium leading-5 rounded-base ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
    <span class="sr-only">Open sidebar</span>
    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
        viewBox="0 0 24 24">
        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h10" />
    </svg>
</button>

<aside id="separator-sidebar"
    class="fixed top-16 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0"
    aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto bg-gray-800 border-e border-gray-700">
        <ul class="space-y-2 font-medium">
            <li>
                <a onclick="openModal()" href="#"
                    class="flex items-center px-2 py-1.5 text-sm rounded-full bg-gray-900 text-white hover:bg-gray-700 group cursor-pointer">
                    <svg class="w-5 h-5 transition duration-75 group-hover:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span class="ms-3">Tambah Transaksi</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
