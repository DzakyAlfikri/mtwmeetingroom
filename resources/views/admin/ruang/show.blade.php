<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-indigo-800 rounded-2xl p-6 shadow-xl border border-indigo-500/20">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <div class="flex items-center space-x-3 mb-2">
                                <a href="{{ route('admin.ruang.index') }}" class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30 hover:bg-white/30 transition-colors">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                        {{ $ruang->nama_ruangan }}
                                    </h1>
                                    <p class="text-indigo-100 text-sm">{{ $ruang->gedung->nama_gedung }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="px-3 py-1 text-sm font-medium rounded-full {{ 
                                $ruang->status === 'aktif' 
                                    ? 'bg-green-100 text-green-800' 
                                    : 'bg-red-100 text-red-800' 
                            }}">
                                {{ ucfirst($ruang->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Ruangan Info -->
                    <div class="backdrop-blur-md bg-white/80 border border-white/50 rounded-2xl shadow-xl p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Ruangan</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-sm font-medium text-gray-600">Nama Ruangan</label>
                                <p class="text-lg font-semibold text-gray-900">{{ $ruang->nama_ruangan }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-600">Gedung</label>
                                <p class="text-lg font-semibold text-gray-900">{{ $ruang->gedung->nama_gedung }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-600">Kapasitas</label>
                                <p class="text-lg font-semibold text-gray-900">{{ $ruang->kapasitas }} orang</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-600">Status</label>
                                <span class="inline-block px-2 py-1 text-sm font-medium rounded-full {{ 
                                    $ruang->status === 'aktif' 
                                        ? 'bg-green-100 text-green-800' 
                                        : 'bg-red-100 text-red-800' 
                                }}">
                                    {{ ucfirst($ruang->status) }}
                                </span>
                            </div>
                        </div>
                        
                        @if($ruang->fasilitas)
                        <div class="mt-6">
                            <label class="text-sm font-medium text-gray-600">Fasilitas</label>
                            <p class="mt-1 text-gray-900">{{ $ruang->fasilitas }}</p>
                        </div>
                        @endif

                        <!-- Actions -->
                        <div class="mt-6 pt-4 border-t border-gray-200">
                            <div class="flex items-center space-x-4">
                                @if($ruang->status === 'aktif')
                                <form action="{{ route('admin.ruang.update-status', $ruang) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="nonaktif">
                                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg" 
                                            onclick="return confirm('Yakin ingin menonaktifkan ruangan ini?')">
                                        Nonaktifkan Ruangan
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.ruang.update-status', $ruang) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="aktif">
                                    <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg">
                                        Aktifkan Ruangan
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Recent Bookings -->
                    <div class="backdrop-blur-md bg-white/80 border border-white/50 rounded-2xl shadow-xl p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Booking Terbaru</h2>
                        @forelse($ruang->bookings->take(5) as $booking)
                        <div class="flex items-center justify-between p-4 mb-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $booking->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $booking->keperluan }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $booking->tanggal->format('d M Y') }} • 
                                    {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}
                                </p>
                            </div>
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ 
                                $booking->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                ($booking->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') 
                            }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                        @empty
                        <p class="text-gray-500 text-center py-4">Belum ada booking untuk ruangan ini</p>
                        @endforelse
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Statistics -->
                    <div class="backdrop-blur-md bg-white/80 border border-white/50 rounded-2xl shadow-xl p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Statistik Booking</h2>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Total Booking</p>
                                    <p class="text-2xl font-bold text-blue-600">{{ $bookingStats['total'] }}</p>
                                </div>
                                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Approved</p>
                                    <p class="text-2xl font-bold text-green-600">{{ $bookingStats['approved'] }}</p>
                                </div>
                                <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Pending</p>
                                    <p class="text-2xl font-bold text-yellow-600">{{ $bookingStats['pending'] }}</p>
                                </div>
                                <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Bulan Ini</p>
                                    <p class="text-2xl font-bold text-purple-600">{{ $bookingStats['this_month'] }}</p>
                                </div>
                                <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Bookings -->
                    <div class="backdrop-blur-md bg-white/80 border border-white/50 rounded-2xl shadow-xl p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Booking Mendatang</h2>
                        @forelse($upcomingBookings as $booking)
                        <div class="p-3 mb-3 bg-gray-50 rounded-lg">
                            <p class="font-medium text-gray-900">{{ $booking->user->name }}</p>
                            <p class="text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($booking->keperluan, 30) }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $booking->tanggal->format('d M Y') }} • 
                                {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }}
                            </p>
                        </div>
                        @empty
                        <p class="text-gray-500 text-center py-4">Tidak ada booking mendatang</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>