<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Modern Header with Blue Gradient -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-blue-800 rounded-2xl p-6 shadow-xl border border-blue-500/20">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                        Dashboard Pegawai
                                    </h1>
                                    <p class="text-blue-100 text-sm">Selamat datang kembali, {{ Auth::user()->name }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="hidden sm:flex items-center space-x-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 border border-white/30">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm font-medium text-white">{{ now()->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern Quick Actions with Glass Morphism -->
            <div class="mb-8">
                <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                            Quick Actions
                        </h3>
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Booking Ruangan -->
                        <a href="{{ route('pegawai.booking.buildings') }}" class="group relative overflow-hidden bg-gradient-to-br from-blue-50 to-cyan-50 hover:from-blue-100 hover:to-cyan-100 rounded-2xl p-6 border border-blue-100 hover:border-blue-200 transition-all duration-300 transform hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/5 to-cyan-600/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <div class="relative text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-gray-900 mb-1 text-base">Booking Ruangan</h4>
                                <p class="text-sm text-gray-500">Buat booking baru untuk rapat</p>
                            </div>
                        </a>

                        <!-- Jadwal Saya -->
                        <a href="{{ route('pegawai.bookings.index') }}" class="group relative overflow-hidden bg-gradient-to-br from-amber-50 to-orange-50 hover:from-amber-100 hover:to-orange-100 rounded-2xl p-6 border border-amber-100 hover:border-amber-200 transition-all duration-300 transform hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-r from-amber-600/5 to-orange-600/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <div class="relative text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-gray-900 mb-1 text-base">Jadwal Saya</h4>
                                <p class="text-sm text-gray-500">Lihat semua booking Anda</p>
                            </div>
                        </a>

                        <!-- Cek Ketersediaan -->
                        <a href="{{ route('pegawai.availability') }}" class="group relative overflow-hidden bg-gradient-to-br from-emerald-50 to-teal-50 hover:from-emerald-100 hover:to-teal-100 rounded-2xl p-6 border border-emerald-100 hover:border-emerald-200 transition-all duration-300 transform hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/5 to-teal-600/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <div class="relative text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"/>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-gray-900 mb-1 text-base">Cek Ketersediaan</h4>
                                <p class="text-sm text-gray-500">Lihat booking yang disetujui</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Modern Stats Grid with Animated Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Booking -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-600 to-cyan-600 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Total Booking</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent">{{ $totalBookings }}</p>
                                <p class="text-xs text-gray-500 mt-1">Booking saya</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Approval -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Menunggu Persetujuan</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-amber-500 to-orange-500 bg-clip-text text-transparent">{{ $pendingBookings }}</p>
                                <p class="text-xs text-gray-500 mt-1">Perlu review</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Approved Bookings -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Disetujui</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-emerald-500 to-teal-500 bg-clip-text text-transparent">{{ $approvedBookings }}</p>
                                <p class="text-xs text-gray-500 mt-1">Booking aktif</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rejected Bookings -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-red-500 to-rose-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Ditolak</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-red-500 to-rose-500 bg-clip-text text-transparent">{{ $rejectedBookings }}</p>
                                <p class="text-xs text-gray-500 mt-1">Perlu tindak lanjut</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-red-500 to-rose-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern Content Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
                <!-- My Recent Bookings -->
                <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                            Booking Terbaru Saya
                        </h3>
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            <a href="{{ route('pegawai.bookings.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 px-3 py-1 rounded-lg hover:bg-blue-50 transition-colors">Lihat Semua</a>
                        </div>
                    </div>
                    <div class="space-y-4">
                        @forelse($recentBookings as $booking)
                            @php
                                $statusClasses = [
                                    'approved' => [
                                        'bg' => 'from-emerald-50 to-teal-50 border-emerald-100 hover:from-emerald-100 hover:to-teal-100',
                                        'icon' => 'from-emerald-500 to-teal-500',
                                        'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                    ],
                                    'pending' => [
                                        'bg' => 'from-amber-50 to-orange-50 border-amber-100 hover:from-amber-100 hover:to-orange-100',
                                        'icon' => 'from-amber-500 to-orange-500',
                                        'badge' => 'bg-amber-50 text-amber-700 border-amber-200'
                                    ],
                                    'rejected' => [
                                        'bg' => 'from-red-50 to-rose-50 border-red-100 hover:from-red-100 hover:to-rose-100',
                                        'icon' => 'from-red-500 to-rose-500',
                                        'badge' => 'bg-red-50 text-red-700 border-red-200'
                                    ],
                                    'default' => [
                                        'bg' => 'from-blue-50 to-cyan-50 border-blue-100 hover:from-blue-100 hover:to-cyan-100',
                                        'icon' => 'from-blue-500 to-cyan-500',
                                        'badge' => 'bg-blue-50 text-blue-700 border-blue-200'
                                    ]
                                ];
                                $currentStatus = $statusClasses[$booking->status] ?? $statusClasses['default'];
                            @endphp
                            <div class="group p-4 bg-gradient-to-r {{ $currentStatus['bg'] }} rounded-xl border transition-all duration-300">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-start space-x-4 flex-1">
                                        <div class="w-10 h-10 bg-gradient-to-r {{ $currentStatus['icon'] }} rounded-xl flex items-center justify-center flex-shrink-0">
                                            @if($booking->status == 'approved')
                                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            @elseif($booking->status == 'pending')
                                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                                </svg>
                                            @elseif($booking->status == 'rejected')
                                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <!-- Nama Ruangan . Nama Gedung -->
                                            <h5 class="font-bold text-gray-900 text-base mb-1">
                                                {{ $booking->ruang->nama_ruangan }} . {{ $booking->ruang->gedung->nama_gedung }}
                                            </h5>
                                            
                                            <!-- Hari, Tanggal -->
                                            <p class="text-gray-600 text-sm mb-1">
                                                {{ \Carbon\Carbon::parse($booking->tanggal)->format('l, d F Y') }}
                                            </p>
                                            
                                            <!-- Jam -->
                                            <p class="text-gray-600 text-sm">
                                                {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H.i') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right flex-shrink-0 ml-4">
                                        <!-- Status -->
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border {{ $currentStatus['badge'] }}">
                                            @if($booking->status == 'approved') 
                                                ✓ DISETUJUI
                                            @elseif($booking->status == 'pending') 
                                                ⏳ MENUNGGU
                                            @elseif($booking->status == 'rejected') 
                                                ✗ DITOLAK
                                            @else 
                                                {{ strtoupper($booking->status) }}
                                            @endif
                                        </span>
                                        
                                        @if($booking->status == 'rejected' && $booking->catatan_penolakan)
                                            <p class="text-xs text-red-600 mt-2 max-w-32" title="{{ $booking->catatan_penolakan }}">
                                                <strong>Alasan:</strong> {{ Str::limit($booking->catatan_penolakan, 25) }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-gray-500 text-sm">Belum ada booking</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                
                <!-- Live Room Status -->
                <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                            Status Ruangan Saat Ini
                        </h3>
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                            <span class="text-sm text-gray-600" id="live-time-display"></span>
                        </div>
                    </div>
                    
                    <div id="liveRoomStatus" class="space-y-4">
                        <div class="text-center py-6">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                            <p class="mt-2 text-gray-600">Memuat status ruangan...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
        // Live Room Status Functions

        // Live Room Status Functions
        function updateLiveRoomStatus() {
            const statusContainer = document.getElementById('liveRoomStatus');
            const currentTime = new Date();
            const timeStr = currentTime.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            document.getElementById('live-time-display').textContent = `Update ${timeStr}`;
            
            // Format date for API
            const dateStr = currentTime.getFullYear() + '-' + 
                String(currentTime.getMonth() + 1).padStart(2, '0') + '-' + 
                String(currentTime.getDate()).padStart(2, '0');
            
            // Fetch current room status
            fetch(`/api/room-availability?date=${dateStr}&live=true`)
                .then(response => response.json())
                .then(data => {
                    if (!data.rooms || data.rooms.length === 0) {
                        statusContainer.innerHTML = `
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-6m-2-6h6m-6 0v6"></path>
                                </svg>
                                <p class="text-gray-500">Tidak ada data ruangan tersedia</p>
                            </div>
                        `;
                        return;
                    }

                    // Get current hour and minute
                    const hour = currentTime.getHours();
                    const minute = currentTime.getMinutes();
                    const currentTimeString = `${String(hour).padStart(2, '0')}:${String(minute).padStart(2, '0')}`;
                    
                    // Check if current time is within operating hours (07:30 - 16:00)
                    const isOperatingHours = (hour > 7 || (hour === 7 && minute >= 30)) && hour < 16;
                    
                    if (!isOperatingHours) {
                        statusContainer.innerHTML = `
                            <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 text-center">
                                <div class="text-gray-500 mb-1">Di luar jam operasional</div>
                                <div class="font-medium text-gray-700">Jam operasional: 07:30 - 16:00</div>
                            </div>
                        `;
                        return;
                    }
                    
                    // Process all rooms directly without grouping
                    const rooms = data.rooms.map(room => {
                        // Check if room is currently in use
                        let isInUse = false;
                        let currentBooking = null;
                        
                        if (room.bookings && room.bookings.length > 0) {
                            for (const booking of room.bookings) {
                                // Convert time strings to minutes for proper comparison
                                const currentMinutes = hour * 60 + minute;
                                const startTime = booking.jam_mulai.split(':');
                                const endTime = booking.jam_selesai.split(':');
                                const startMinutes = parseInt(startTime[0]) * 60 + parseInt(startTime[1]);
                                const endMinutes = parseInt(endTime[0]) * 60 + parseInt(endTime[1]);
                                
                                if (currentMinutes >= startMinutes && currentMinutes < endMinutes) {
                                    isInUse = true;
                                    currentBooking = booking;
                                    break;
                                }
                            }
                        }
                        
                        return {
                            ...room,
                            isInUse,
                            currentBooking
                        };
                    });
                    
                    // Sort rooms by availability first (available first), then alphabetically by name
                    rooms.sort((a, b) => {
                        // First sort by availability status
                        if (a.isInUse !== b.isInUse) {
                            return a.isInUse ? 1 : -1; // Available rooms (not in use) come first
                        }
                        // Then sort alphabetically by name
                        return a.nama_ruangan.localeCompare(b.nama_ruangan);
                    });
                    
                    // Render all rooms in a grid without grouping by building
                    statusContainer.innerHTML = `
                        <div class="flex mb-3 items-center justify-between">
                            <div class="text-sm font-medium text-gray-600">
                                <span class="mr-2">Total Ruangan:</span>
                                <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full">${rooms.length}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-800">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span> Tersedia
                                </span>
                                <span class="inline-flex items-center px-2 py-0.5 text-xs rounded-full bg-red-100 text-red-800">
                                    <span class="w-2 h-2 bg-red-500 rounded-full mr-1"></span> Digunakan
                                </span>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                            ${rooms.map(room => {
                                        const statusClass = room.isInUse 
                                            ? 'bg-red-50 border-red-200' 
                                            : 'bg-green-50 border-green-200';
                                        
                                        const statusText = room.isInUse 
                                            ? '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800"><span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1 animate-pulse"></span>Digunakan</span>' 
                                            : '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1"></span>Tersedia</span>';
                                        
                                        const bookingInfo = room.isInUse && room.currentBooking 
                                            ? `
                                                <div class="mt-2.5 pt-2 border-t border-gray-100">
                                                    <div class="text-xs text-gray-500 flex items-center">
                                                        <svg class="w-3 h-3 mr-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Digunakan sampai: <span class="font-medium ml-1">${room.currentBooking.jam_selesai}</span>
                                                    </div>
                                                    <div class="text-xs text-gray-500 flex items-center mt-1">
                                                        <svg class="w-3 h-3 mr-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M18 10c0 4.418-3.582 8-8 8s-8-3.582-8-8 3.582-8 8-8 8 3.582 8 8zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Acara: <span class="font-medium ml-1">${room.currentBooking.judul_kegiatan || 'Rapat'}</span>
                                                    </div>
                                                </div>
                                              `
                                            : '';
                                        
                                return `
                                    <div class="p-3 rounded-xl border ${statusClass} shadow-sm hover:shadow-md transition-all duration-300">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <div class="text-xs font-medium text-gray-600 bg-gray-100/80 px-2 py-0.5 rounded">
                                                ${room.gedung.nama_gedung}
                                            </div>
                                            <div>
                                                ${statusText}
                                            </div>
                                        </div>
                                        <h5 class="font-medium text-gray-900 text-base mb-1">${room.nama_ruangan}</h5>
                                        <p class="text-xs text-gray-500">
                                            Kapasitas: ${room.kapasitas} orang
                                        </p>
                                        ${bookingInfo}
                                    </div>
                                `;
                            }).join('')}
                        </div>
                    `;
                })
                .catch(error => {
                    console.error('Error fetching live room status:', error);
                    statusContainer.innerHTML = `
                        <div class="bg-red-50 text-red-700 p-4 rounded-lg border border-red-200 text-center">
                            <p>Terjadi kesalahan saat memuat status ruangan.</p>
                            <button onclick="updateLiveRoomStatus()" class="mt-2 text-sm bg-white px-3 py-1 rounded border border-red-300 hover:bg-red-50">
                                Coba lagi
                            </button>
                        </div>
                    `;
                });
        }
        
        // Update live room status on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateLiveRoomStatus();
            // Update every 5 minutes
            setInterval(updateLiveRoomStatus, 300000);
            
            // Add manual refresh button for live status
            const liveStatusHeader = document.querySelector('#liveRoomStatus').previousElementSibling;
            const refreshButton = document.createElement('button');
            refreshButton.className = 'text-sm text-blue-600 hover:text-blue-800 px-2 py-1 rounded-lg hover:bg-blue-50 transition-colors flex items-center ml-2';
            refreshButton.innerHTML = `
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Refresh
            `;
            refreshButton.onclick = updateLiveRoomStatus;
            liveStatusHeader.querySelector('div').appendChild(refreshButton);
        });
    </script>
</x-app-layout>
