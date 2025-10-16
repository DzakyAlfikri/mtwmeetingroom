<!-- Sidebar -->
<div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-100">
    <!-- Mobile sidebar overlay -->
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" 
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
         class="fixed inset-0 flex z-40 lg:hidden" style="display: none;">
        <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" 
             x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" 
             x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" 
             x-transition:leave-end="-translate-x-full" class="relative flex-1 flex flex-col max-w-xs w-full bg-gradient-to-b from-blue-600 via-blue-700 to-blue-800">
            <div class="absolute top-0 right-0 -mr-12 pt-2">
                <button @click="sidebarOpen = false" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                    <span class="sr-only">Close sidebar</span>
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="flex-1 h-0 pt-5 pb-4 overflow-y-auto">
                <!-- Mobile sidebar content -->
                <div class="flex-shrink-0 flex items-center px-4">
                    <div class="flex items-center space-x-3">
                        <h1 class="text-white text-lg font-bold">MTW Meeting Room</h1>
                    </div>
                </div>
                <nav class="mt-10 px-2 space-y-2">
                    <!-- Mobile navigation menu items will be inserted here -->
                    @include('layouts.sidebar-menu')
                </nav>
            </div>
            <div class="flex-shrink-0 flex border-t border-blue-600/30 p-4 backdrop-blur-sm bg-white/5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="h-8 w-8 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center">
                            <span class="text-sm font-medium text-white">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-blue-100">{{ ucfirst(Auth::user()->usertype) }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex-shrink-0 w-14"></div>
    </div>

    <!-- Desktop sidebar -->
    <div class="hidden lg:flex lg:flex-shrink-0">
        <div class="flex flex-col w-64">
            <div class="flex flex-col h-0 flex-1 bg-gradient-to-b from-blue-600 via-blue-700 to-blue-800">
                <div class="flex-1 flex flex-col pt-5 pb-4 overflow-y-auto">
                    <div class="flex items-center flex-shrink-0 px-4">
                        <div class="flex items-center space-x-3">
                            <h1 class="text-white text-xl font-bold">MTW Meeting Room</h1>
                        </div>
                    </div>
                    <nav class="mt-10 flex-1 px-2 space-y-2">
                        @include('layouts.sidebar-menu')
                    </nav>
                </div>
                <div class="flex-shrink-0 flex border-t border-blue-600/30 p-4 backdrop-blur-sm bg-white/5">
                    <div class="flex items-center w-full group">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center">
                                <span class="text-sm font-medium text-white">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-blue-100">{{ ucfirst(Auth::user()->usertype) }}</p>
                        </div>
                        <div class="ml-3">
                            <!-- Dropdown toggle -->
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="text-blue-100 hover:text-white focus:outline-none focus:text-white p-1 rounded-lg hover:bg-white/10 transition-all duration-200">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" 
                                     x-transition:enter="transition ease-out duration-100" 
                                     x-transition:enter-start="transform opacity-0 scale-95" 
                                     x-transition:enter-end="transform opacity-100 scale-100" 
                                     x-transition:leave="transition ease-in duration-75" 
                                     x-transition:leave-start="transform opacity-100 scale-100" 
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="origin-bottom-right absolute bottom-full right-0 mb-2 w-48 rounded-xl shadow-xl bg-white/95 backdrop-blur-md ring-1 ring-white/20 border border-white/20" style="display: none;">
                                    <div class="py-2">
                                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 rounded-lg mx-2 transition-colors duration-200">
                                            <svg class="mr-3 h-4 w-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                            </svg>
                                            Profile
                                        </a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="flex items-center w-full text-left px-4 py-3 text-sm text-gray-700 hover:bg-red-50 rounded-lg mx-2 transition-colors duration-200">
                                                <svg class="mr-3 h-4 w-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                                                </svg>
                                                Log Out
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="flex flex-col flex-1 overflow-hidden">
        <!-- Mobile header -->
        <header class="lg:hidden bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-between px-4 py-2">
                <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-600 focus:outline-none focus:text-gray-600">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-gray-900">MTW Meeting Room</h1>
                <div class="w-6"></div>
            </div>
        </header>

        <!-- Page content -->
        <main class="flex-1 relative overflow-y-auto focus:outline-none">
            {{ $slot }}
        </main>
    </div>
</div>
