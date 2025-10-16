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
                                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                        Dashboard Admin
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
                            <button class="p-3 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 border border-white/30">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern Stats Grid with Animated Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
                <!-- Total Ruangan -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-600 to-cyan-600 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Total Ruangan</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent">{{ $totalRuangan }}</p>
                                <p class="text-xs text-gray-500 mt-1">Ruangan aktif</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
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
                                <p class="text-3xl font-bold bg-gradient-to-r from-amber-500 to-orange-500 bg-clip-text text-transparent">{{ $pendingApproval }}</p>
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

                <!-- Booking Hari Ini -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Booking Hari Ini</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-emerald-500 to-teal-500 bg-clip-text text-transparent">{{ $bookingHariIni }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::today()->format('d M Y') }}</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Gedung -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Total Gedung</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-purple-500 to-pink-500 bg-clip-text text-transparent">{{ $totalGedung }}</p>
                                <p class="text-xs text-gray-500 mt-1">Semua aktif</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                                    <path fill-rule="evenodd" d="M3 8a2 2 0 012-2v9a2 2 0 104 0V8a2 2 0 012-2h2a2 2 0 012 2v9a2 2 0 104 0V8a2 2 0 012-2 2 2 0 100-4H5a2 2 0 00-2 2z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern Action Cards Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 mb-8">
                <!-- Quick Approval Section -->
                <div class="xl:col-span-2">
                    <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl h-full">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-r from-amber-500 to-orange-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                                        Pending Approvals
                                    </h3>
                                    <p class="text-sm text-gray-500">Quick approve or reject booking requests</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></div>
                                <span class="text-xs font-medium text-gray-500">{{ $pendingApproval }} pending</span>
                            </div>
                        </div>

                        <div class="space-y-4 max-h-96 overflow-y-auto">
                            @php
                                $pendingBookings = App\Models\Booking::with(['user', 'ruang.gedung'])
                                    ->where('status', 'pending')
                                    ->orderBy('created_at', 'desc')
                                    ->take(5)
                                    ->get();
                            @endphp
                            
                            @forelse($pendingBookings as $booking)
                            <div class="group bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl p-4 border border-amber-100 hover:border-amber-200 transition-all duration-200" id="booking-{{ $booking->id }}">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4 flex-1">
                                        <!-- User Avatar -->
                                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center">
                                            <span class="text-white font-bold text-sm">{{ substr($booking->user->name, 0, 2) }}</span>
                                        </div>
                                        
                                        <!-- Booking Info -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2 mb-1">
                                                <h4 class="font-bold text-gray-900 text-sm">{{ $booking->user->name }}</h4>
                                                <span class="text-xs text-gray-500">{{ $booking->user->divisi ?? 'N/A' }}</span>
                                            </div>
                                            <div class="flex items-center space-x-4 text-sm text-gray-600">
                                                <div class="flex items-center space-x-1">
                                                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                                    </svg>
                                                    <span>{{ $booking->ruang->nama_ruangan }}</span>
                                                </div>
                                                <div class="flex items-center space-x-1">
                                                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>{{ \Carbon\Carbon::parse($booking->tanggal)->format('d M Y') }}</span>
                                                </div>
                                                <div class="flex items-center space-x-1">
                                                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>{{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}</span>
                                                </div>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-1 truncate">{{ \Illuminate\Support\Str::limit($booking->keperluan, 50) }}</p>
                                        </div>
                                    </div>

                                    <!-- Quick Action Buttons -->
                                    <div class="flex items-center space-x-2 ml-4">
                                        <button onclick="quickApprove({{ $booking->id }})" 
                                                class="group flex items-center space-x-1 px-3 py-2 bg-green-500 hover:bg-green-600 text-white text-xs font-medium rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                            <span>Approve</span>
                                        </button>
                                        <button onclick="quickReject({{ $booking->id }})" 
                                                class="group flex items-center space-x-1 px-3 py-2 bg-red-500 hover:bg-red-600 text-white text-xs font-medium rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                            <span>Reject</span>
                                        </button>
                                        <a href="{{ route('admin.bookings.show', $booking) }}" 
                                           class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gradient-to-r from-green-100 to-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <p class="text-gray-500 font-medium">Semua booking sudah diproses!</p>
                                <p class="text-xs text-gray-400 mt-1">Tidak ada permintaan booking yang menunggu persetujuan</p>
                            </div>
                            @endforelse
                        </div>

                        @if($pendingBookings->count() > 0)
                        <div class="mt-6 pt-4 border-t border-gray-100">
                            <a href="{{ route('admin.bookings.index') }}" 
                               class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white text-sm font-medium rounded-xl transition-all duration-200 transform hover:scale-105">
                                <span>Lihat Semua Booking</span>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Real-time Activity Feed -->
                <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl h-full">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                            Live Activity
                        </h3>
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            <span class="text-xs font-medium text-gray-500">Real-time</span>
                        </div>
                    </div>
                    <div class="space-y-4">
                        @forelse($recentBookings as $booking)
                        <div class="group flex items-start space-x-3 p-4 rounded-xl hover:bg-white/50 transition-colors">
                            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-r 
                                @if($booking->status == 'approved') from-green-400 to-emerald-500
                                @elseif($booking->status == 'pending') from-amber-400 to-orange-500
                                @else from-red-400 to-red-500
                                @endif rounded-xl flex items-center justify-center">
                                @if($booking->status == 'approved')
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                @elseif($booking->status == 'pending')
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                                @else
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900">
                                    @if($booking->status == 'approved') Booking Approved
                                    @elseif($booking->status == 'pending') New Booking
                                    @else Booking Rejected
                                    @endif
                                </p>
                                <p class="text-sm text-gray-600">{{ $booking->ruang->nama_ruangan }} - {{ $booking->user->name }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $booking->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <p class="text-gray-500">Belum ada aktivitas terbaru</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Modern Schedule Table with Glass Effect -->
            <div class="backdrop-blur-md bg-white/80 rounded-2xl border border-white/20 shadow-xl overflow-hidden">
                <div class="p-6 border-b border-white/10">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                                    Today's Schedule
                                </h3>
                                <p class="text-sm text-gray-500">Real-time booking updates</p>
                            </div>
                        </div>
                        <button class="px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white text-sm font-medium rounded-xl transition-all duration-200 transform hover:scale-105">
                            View All
                        </button>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-gray-50/80 to-gray-100/80 backdrop-blur-sm">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Ruangan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Peminjam</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Keperluan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100/50">
                            @forelse($todayBookings as $booking)
                            <tr class="hover:bg-white/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-r from-blue-100 to-cyan-100 rounded-xl flex items-center justify-center mr-3">
                                            <span class="text-sm font-bold text-blue-600">{{ substr($booking->ruang->nama_ruangan, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900">{{ $booking->ruang->nama_ruangan }}</div>
                                            <div class="text-xs text-gray-500">{{ $booking->ruang->gedung->nama_gedung }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($booking->jam_mulai)->diffInHours(\Carbon\Carbon::parse($booking->jam_selesai)) }} hours
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-full flex items-center justify-center mr-2">
                                            <span class="text-xs font-medium text-white">{{ substr($booking->user->name, 0, 2) }}</span>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $booking->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $booking->user->divisi ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($booking->keperluan, 30) }}</td>
                                <td class="px-6 py-4">
                                    @if($booking->status == 'approved')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <div class="w-1.5 h-1.5 bg-emerald-400 rounded-full mr-1.5"></div>
                                        Approved
                                    </span>
                                    @elseif($booking->status == 'pending')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 border border-amber-200">
                                        <div class="w-1.5 h-1.5 bg-amber-400 rounded-full mr-1.5 animate-pulse"></div>
                                        Pending
                                    </span>
                                    @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                        <div class="w-1.5 h-1.5 bg-red-400 rounded-full mr-1.5"></div>
                                        Rejected
                                    </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center">
                                    <div class="text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 9l6-6m0 0l6 6M6 20l6-6"/>
                                        </svg>
                                        <p class="text-sm font-medium">Tidak ada booking hari ini</p>
                                        <p class="text-xs text-gray-400 mt-1">Semua ruangan tersedia</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Additional Statistics -->
            <div class="mt-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Booking Statistics -->
                    <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl">
                        <h3 class="text-lg font-bold text-gray-900 mb-6">Statistik Booking</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-gray-900">Disetujui</span>
                                </div>
                                <span class="text-2xl font-bold text-green-600">{{ $bookingStats['approved'] }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl border border-amber-100">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-r from-amber-500 to-orange-500 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-gray-900">Pending</span>
                                </div>
                                <span class="text-2xl font-bold text-amber-600">{{ $bookingStats['pending'] }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-red-50 to-pink-50 rounded-xl border border-red-100">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-gray-900">Ditolak</span>
                                </div>
                                <span class="text-2xl font-bold text-red-600">{{ $bookingStats['rejected'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Popular Rooms -->
                    <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl">
                        <h3 class="text-lg font-bold text-gray-900 mb-6">Ruangan Populer</h3>
                        <div class="space-y-4">
                            @forelse($popularRooms as $index => $room)
                            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-lg flex items-center justify-center mr-3">
                                        <span class="text-white font-bold text-sm">{{ $index + 1 }}</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $room->ruang->nama_ruangan }}</p>
                                        <p class="text-xs text-gray-500">{{ $room->ruang->gedung->nama_gedung }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-lg font-bold text-blue-600">{{ $room->booking_count }}</span>
                                    <p class="text-xs text-gray-500">booking</p>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-4">
                                <p class="text-gray-500 text-sm">Belum ada data booking</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action JavaScript -->
    <script>
        // CSRF Token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        // Show notification
        function showNotification(message, type = 'success') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full`;
            
            if (type === 'success') {
                notification.className += ` bg-green-500 text-white`;
            } else if (type === 'error') {
                notification.className += ` bg-red-500 text-white`;
            } else {
                notification.className += ` bg-blue-500 text-white`;
            }
            
            notification.innerHTML = `
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        ${type === 'success' ? 
                            '<path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>' :
                            '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>'
                        }
                    </svg>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Animate out and remove
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Quick Approve function
        async function quickApprove(bookingId) {
            try {
                const response = await fetch(`/admin/bookings/${bookingId}/approve`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    // Remove the booking card from the list
                    const bookingElement = document.getElementById(`booking-${bookingId}`);
                    if (bookingElement) {
                        bookingElement.style.transform = 'translateX(100%)';
                        bookingElement.style.opacity = '0';
                        setTimeout(() => {
                            bookingElement.remove();
                            
                            // Check if no more pending bookings
                            const pendingContainer = document.querySelector('.space-y-4.max-h-96.overflow-y-auto');
                            const remainingBookings = pendingContainer.querySelectorAll('[id^="booking-"]');
                            
                            if (remainingBookings.length === 0) {
                                pendingContainer.innerHTML = `
                                    <div class="text-center py-8">
                                        <div class="w-16 h-16 bg-gradient-to-r from-green-100 to-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <p class="text-gray-500 font-medium">Semua booking sudah diproses!</p>
                                        <p class="text-xs text-gray-400 mt-1">Tidak ada permintaan booking yang menunggu persetujuan</p>
                                    </div>
                                `;
                            }
                        }, 300);
                    }
                    
                    showNotification('Booking berhasil disetujui!', 'success');
                    
                    // Update pending counter if exists
                    updatePendingCounter(-1);
                    
                } else {
                    showNotification(data.message || 'Gagal menyetujui booking', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan saat menyetujui booking', 'error');
            }
        }

        // Quick Reject function
        async function quickReject(bookingId) {
            // Simple confirm dialog
            if (!confirm('Apakah Anda yakin ingin menolak booking ini?')) {
                return;
            }

            const reason = prompt('Alasan penolakan (opsional):') || 'Tidak ada alasan khusus';

            try {
                const response = await fetch(`/admin/bookings/${bookingId}/reject`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        catatan_penolakan: reason
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    // Remove the booking card from the list
                    const bookingElement = document.getElementById(`booking-${bookingId}`);
                    if (bookingElement) {
                        bookingElement.style.transform = 'translateX(-100%)';
                        bookingElement.style.opacity = '0';
                        setTimeout(() => {
                            bookingElement.remove();
                            
                            // Check if no more pending bookings
                            const pendingContainer = document.querySelector('.space-y-4.max-h-96.overflow-y-auto');
                            const remainingBookings = pendingContainer.querySelectorAll('[id^="booking-"]');
                            
                            if (remainingBookings.length === 0) {
                                pendingContainer.innerHTML = `
                                    <div class="text-center py-8">
                                        <div class="w-16 h-16 bg-gradient-to-r from-green-100 to-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <p class="text-gray-500 font-medium">Semua booking sudah diproses!</p>
                                        <p class="text-xs text-gray-400 mt-1">Tidak ada permintaan booking yang menunggu persetujuan</p>
                                    </div>
                                `;
                            }
                        }, 300);
                    }
                    
                    showNotification('Booking berhasil ditolak!', 'success');
                    
                    // Update pending counter if exists
                    updatePendingCounter(-1);
                    
                } else {
                    showNotification(data.message || 'Gagal menolak booking', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan saat menolak booking', 'error');
            }
        }

        // Update pending counter in sidebar and stats
        function updatePendingCounter(change) {
            // Update sidebar counter
            const sidebarCounter = document.querySelector('.bg-amber-100.text-amber-800');
            if (sidebarCounter) {
                const currentCount = parseInt(sidebarCounter.textContent) || 0;
                const newCount = Math.max(0, currentCount + change);
                sidebarCounter.textContent = newCount;
                
                if (newCount === 0) {
                    sidebarCounter.style.display = 'none';
                }
            }
            
            // Update stats card
            const statsCard = document.querySelector('.bg-gradient-to-r.from-amber-500.to-orange-500.bg-clip-text.text-transparent');
            if (statsCard && statsCard.textContent.match(/^\d+$/)) {
                const currentCount = parseInt(statsCard.textContent) || 0;
                const newCount = Math.max(0, currentCount + change);
                statsCard.textContent = newCount;
            }
            
            // Update pending counter in header
            const headerCounter = document.querySelector('.text-xs.font-medium.text-gray-500');
            if (headerCounter && headerCounter.textContent.includes('pending')) {
                const currentCount = parseInt(headerCounter.textContent.match(/\d+/)?.[0]) || 0;
                const newCount = Math.max(0, currentCount + change);
                headerCounter.textContent = `${newCount} pending`;
            }
        }
    </script>
</x-app-layout>
