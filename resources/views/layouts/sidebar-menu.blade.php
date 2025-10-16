@php
    $usertype = Auth::user()->usertype;
    $currentRoute = request()->route()->getName();
@endphp

<!-- Dashboard -->
<a href="{{ 
    $usertype === 'superadmin' ? route('superadmin.dashboard') : 
    ($usertype === 'admin' ? route('admin.dashboard') : route('dashboard')) 
}}" class="group flex items-center px-3 py-3 text-base font-medium rounded-lg {{ 
    str_contains($currentRoute, 'dashboard') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' 
}} transition-colors duration-200">
    <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
    </svg>
    Dashboard
</a>

@if($usertype === 'superadmin')
    @php
        // Fallback jika view composer belum loaded
        $totalUsers = $superadminSidebarData['totalUsers'] ?? App\Models\User::count();
        $totalGedung = $superadminSidebarData['totalGedung'] ?? App\Models\Gedung::count();
        $totalRuangan = $superadminSidebarData['totalRuangan'] ?? App\Models\Ruang::count();
        $bookingPending = $superadminSidebarData['bookingPending'] ?? App\Models\Booking::where('status', 'pending')->count();
        $bookingHariIni = $superadminSidebarData['bookingHariIni'] ?? App\Models\Booking::whereDate('tanggal', today())->count();
        $weeklyBookings = $superadminSidebarData['weeklyBookings'] ?? 0;
        $recentActivitiesCount = $superadminSidebarData['recentActivitiesCount'] ?? 0;
    @endphp
    
    <!-- SuperAdmin Menu -->
    <div class="mt-8">
        <h3 class="px-3 text-sm font-semibold text-blue-300 uppercase tracking-wide">Management</h3>
        <div class="mt-4 space-y-2">
            <!-- Kelola Users -->
            <a href="{{ route('superadmin.users.index') }}" class="group flex items-center px-3 py-3 text-base font-medium text-blue-100 rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                </svg>
                Kelola Users
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800">{{ $totalUsers }}</span>
            </a>

            <!-- Kelola Gedung -->
            <a href="{{ route('superadmin.gedung.index') }}" class="group flex items-center px-3 py-3 text-base font-medium {{ 
                str_contains($currentRoute, 'gedung') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' 
            }} rounded-lg transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                    <path fill-rule="evenodd" d="M3 8a2 2 0 012-2v9a2 2 0 104 0V8a2 2 0 012-2h2a2 2 0 012 2v9a2 2 0 104 0V8a2 2 0 012-2 2 2 0 100-4H5a2 2 0 00-2 2z" clip-rule="evenodd"/>
                </svg>
                Kelola Gedung
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-blue-100 text-blue-800">{{ $totalGedung }}</span>
            </a>

            <!-- Kelola Ruangan -->
            <a href="{{ route('superadmin.ruang.index') }}" class="group flex items-center px-3 py-3 text-base font-medium {{ 
                str_contains($currentRoute, 'ruang') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' 
            }} rounded-lg transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Kelola Ruangan
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-indigo-100 text-indigo-800">{{ $totalRuangan }}</span>
            </a>
        </div>
    </div>

    <div class="mt-8">
        <h3 class="px-3 text-sm font-semibold text-blue-300 uppercase tracking-wide">Monitoring</h3>
        <div class="mt-4 space-y-2">
            <!-- Log Aktivitas -->
            <a href="{{ route('superadmin.activity-logs') }}" class="group flex items-center px-3 py-3 text-base font-medium text-blue-100 rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('superadmin.activity-logs') ? 'bg-blue-700 text-white' : '' }}">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                </svg>
                Log Aktivitas
                @if($recentActivitiesCount > 0)
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-purple-100 text-purple-800">{{ $recentActivitiesCount }}</span>
                @endif
            </a>

            <!-- Laporan Sistem -->
            <a href="{{ route('superadmin.laporan.index') }}" class="group flex items-center px-3 py-3 text-base font-medium text-blue-100 rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('superadmin.laporan.*') ? 'bg-blue-700 text-white' : '' }}">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                </svg>
                Laporan Sistem
                @if($weeklyBookings > 0)
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-amber-100 text-amber-800">{{ $weeklyBookings }}</span>
                @endif
            </a>

            <!-- Quick Status Bookings -->
            <a href="{{ route('superadmin.bookings.index') }}" class="group flex items-center px-3 py-3 text-base font-medium text-blue-100 rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-200 {{ request()->routeIs('superadmin.bookings.*') ? 'bg-blue-700 text-white' : '' }}">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                </svg>
                Monitor Booking
                @if($bookingPending > 0)
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-red-100 text-red-800">{{ $bookingPending }}</span>
                @endif
            </a>
        </div>
    </div>

@elseif($usertype === 'admin')
    @php
        // Fallback jika view composer belum loaded
        $pendingBookings = $sidebarData['pendingBookings'] ?? App\Models\Booking::where('status', 'pending')->count();
        $todayBookings = $sidebarData['todayBookings'] ?? App\Models\Booking::whereDate('tanggal', today())->count();
        $totalRuangan = $sidebarData['totalRuangan'] ?? App\Models\Ruang::where('status', 'aktif')->count();
        $weeklyBookings = $sidebarData['weeklyBookings'] ?? 0;
    @endphp
    
    <!-- Admin Menu -->
    <div class="mt-8">
        <h3 class="px-3 text-sm font-semibold text-blue-300 uppercase tracking-wide">Management</h3>
        <div class="mt-4 space-y-2">
            <!-- Kelola Booking -->
            <a href="{{ route('admin.bookings.index') }}" class="group flex items-center px-3 py-3 text-base font-medium {{ 
                str_contains($currentRoute, 'admin.bookings') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' 
            }} rounded-lg transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                </svg>
                Kelola Booking
                @if($pendingBookings > 0)
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-amber-100 text-amber-800">{{ $pendingBookings }}</span>
                @endif
            </a>

            <!-- Data Ruangan -->
            <a href="{{ route('admin.ruang.index') }}" class="group flex items-center px-3 py-3 text-base font-medium {{ 
                str_contains($currentRoute, 'admin.ruang') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' 
            }} rounded-lg transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Data Ruangan
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-blue-100 text-blue-800">{{ $totalRuangan }}</span>
            </a>
        </div>
    </div>

    <div class="mt-8">
        <h3 class="px-3 text-sm font-semibold text-blue-300 uppercase tracking-wide">Monitoring</h3>
        <div class="mt-4 space-y-2">

            <!-- Laporan -->
            <a href="{{ route('admin.laporan.index') }}" class="group flex items-center px-3 py-3 text-base font-medium text-blue-100 rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                </svg>
                Laporan
            </a>

            <!-- Real-time Status -->
            <a href="{{ route('admin.statistik.index') }}" class="group flex items-center px-3 py-3 text-base font-medium text-blue-100 rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                </svg>
                Statistik
                @if($weeklyBookings > 0)
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-purple-100 text-purple-800">{{ $weeklyBookings }}</span>
                @endif
            </a>
        </div>
    </div>

@else
    @php
        // Fallback untuk pegawai jika view composer belum loaded
        $userPendingBookings = $sidebarData['userPendingBookings'] ?? App\Models\Booking::where('user_id', Auth::id())->where('status', 'pending')->count();
        $availableRooms = $sidebarData['availableRooms'] ?? App\Models\Ruang::where('status', 'aktif')->count();
    @endphp
    
    <!-- Pegawai Menu -->
    <div class="mt-8">
        <h3 class="px-3 text-sm font-semibold text-blue-300 uppercase tracking-wide">Booking</h3>
        <div class="mt-4 space-y-2">
            <!-- Booking Ruangan -->
            <a href="{{ route('pegawai.booking.buildings') }}" class="group flex items-center px-3 py-3 text-base font-medium {{ 
                str_contains($currentRoute, 'pegawai.booking.') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' 
            }} rounded-lg transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                </svg>
                Booking Ruangan
            </a>

            <!-- Jadwal Saya -->
            <a href="{{ route('pegawai.bookings.index') }}" class="group flex items-center px-3 py-3 text-base font-medium {{ 
                str_contains($currentRoute, 'pegawai.bookings.index') || (str_contains($currentRoute, 'pegawai.bookings') && !str_contains($currentRoute, 'pegawai.bookings.create')) ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' 
            }} rounded-lg transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                </svg>
                Jadwal Saya
                @if($userPendingBookings > 0)
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-amber-100 text-amber-800">{{ $userPendingBookings }}</span>
                @endif
            </a>
        </div>
    </div>

    <div class="mt-8">
        <h3 class="px-3 text-sm font-semibold text-blue-300 uppercase tracking-wide">Ruangan</h3>
        <div class="mt-4 space-y-2">
            <!-- Cek Ketersediaan -->
            <a href="{{ route('pegawai.availability') }}" class="group flex items-center px-3 py-3 text-base font-medium {{ 
                str_contains($currentRoute, 'pegawai.availability') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' 
            }} rounded-lg transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"/>
                </svg>
                Cek Ketersediaan
                <span class="ml-auto inline-block py-0.5 px-2 text-xs font-medium rounded-full bg-blue-100 text-blue-800">{{ $availableRooms }}</span>
            </a>

            <!-- Live Room Status -->
            <a href="{{ route('pegawai.room-status') }}" class="group flex items-center px-3 py-3 text-base font-medium {{ 
                str_contains($currentRoute, 'pegawai.room-status') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-700 hover:text-white' 
            }} rounded-lg transition-colors duration-200">
                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                </svg>
                Status Ruangan
                <div class="ml-auto w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
            </a>
        </div>
    </div>
@endif

<!-- Divider -->
<div class="mt-8 pt-6 border-t border-blue-700">
    <!-- Settings -->
    <a href="{{ route('profile.edit') }}" class="group flex items-center px-3 py-3 text-base font-medium text-blue-100 rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-200">
        <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
        </svg>
        Settings
    </a>
</div>
