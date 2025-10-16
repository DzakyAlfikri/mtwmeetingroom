<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-indigo-800 rounded-2xl p-6 shadow-xl border border-indigo-500/20">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                        Data Ruangan
                                    </h1>
                                    <p class="text-indigo-100 text-sm">Kelola dan monitor ruangan</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-white/80 text-sm">
                                <span class="font-medium">{{ $stats['aktif'] }}</span> aktif
                            </div>
                            <div class="text-white/80 text-sm">
                                <span class="font-medium">{{ $stats['occupied_today'] }}</span> terpakai
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="mb-8 grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-xl p-4 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Ruangan</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_ruangan'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-xl p-4 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Ruangan Aktif</p>
                            <p class="text-2xl font-bold text-green-600">{{ $stats['aktif'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-xl p-4 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Non-Aktif</p>
                            <p class="text-2xl font-bold text-red-600">{{ $stats['nonaktif'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-red-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-xl p-4 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Terpakai Hari Ini</p>
                            <p class="text-2xl font-bold text-purple-600">{{ $stats['occupied_today'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-xl p-4 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Gedung</p>
                            <p class="text-2xl font-bold text-indigo-600">{{ $stats['total_gedung'] }}</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                                <path fill-rule="evenodd" d="M3 8a2 2 0 012-2v9a2 2 0 104 0V8a2 2 0 012-2h2a2 2 0 012 2v9a2 2 0 104 0V8a2 2 0 012-2 2 2 0 100-4H5a2 2 0 00-2 2z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mb-6 backdrop-blur-md bg-white/70 border border-white/50 rounded-2xl shadow-xl p-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                    <div class="flex items-center space-x-4">
                        <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                    </div>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('admin.ruang.availability') }}" class="px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-medium rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                            Cek Ketersediaan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Ruangan Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($ruangs as $ruang)
                <div class="backdrop-blur-md bg-white/80 border border-white/50 rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    <!-- Header -->
                    <div class="p-4 border-b border-gray-100">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-lg font-bold text-gray-900">{{ $ruang->nama_ruangan }}</h3>
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ 
                                $ruang->status === 'aktif' 
                                    ? 'bg-green-100 text-green-800' 
                                    : 'bg-red-100 text-red-800' 
                            }}">
                                {{ ucfirst($ruang->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600">{{ $ruang->gedung->nama_gedung }}</p>
                    </div>

                    <!-- Info -->
                    <div class="p-4">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Kapasitas</span>
                                <span class="text-sm font-medium text-gray-900">{{ $ruang->kapasitas }} orang</span>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Total Booking</span>
                                <span class="text-sm font-medium text-blue-600">{{ $ruang->total_bookings }}</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Pending</span>
                                <span class="text-sm font-medium text-amber-600">{{ $ruang->pending_bookings }}</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Hari Ini</span>
                                <span class="text-sm font-medium text-green-600">{{ $ruang->today_bookings }}</span>
                            </div>

                            @if($ruang->fasilitas)
                            <div class="pt-2">
                                <p class="text-xs text-gray-500 mb-1">Fasilitas:</p>
                                <p class="text-xs text-gray-700">{{ \Illuminate\Support\Str::limit($ruang->fasilitas, 50) }}</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="p-4 bg-gray-50/50 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.ruang.show', $ruang) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                Detail
                            </a>
                            <div class="flex items-center space-x-2">
                                @if($ruang->status === 'aktif')
                                <form action="{{ route('admin.ruang.update-status', $ruang) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="nonaktif">
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs" 
                                            onclick="return confirm('Yakin ingin menonaktifkan ruangan ini?')">
                                        Nonaktifkan
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.ruang.update-status', $ruang) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="aktif">
                                    <button type="submit" class="text-green-600 hover:text-green-800 text-xs">
                                        Aktifkan
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <div class="text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <p class="text-lg font-medium">Belum ada ruangan</p>
                        <p class="text-sm text-gray-400 mt-1">Ruangan akan ditampilkan di sini</p>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($ruangs->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $ruangs->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>