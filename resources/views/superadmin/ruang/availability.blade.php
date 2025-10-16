<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-emerald-600 via-emerald-700 to-emerald-800 rounded-2xl p-6 shadow-xl border border-emerald-500/20">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <div class="flex items-center space-x-3 mb-2">
                                <a href="{{ route('superadmin.ruang.index') }}" class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30 hover:bg-white/30 transition-colors">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                        Ketersediaan Ruangan
                                    </h1>
                                    <p class="text-emerald-100 text-sm">Cek jadwal dan ketersediaan ruangan</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-white/80 text-sm">
                                <span class="font-medium">{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Date Filter -->
            <div class="mb-6 backdrop-blur-md bg-white/70 border border-white/50 rounded-2xl shadow-xl p-4">
                <form method="GET" action="{{ route('superadmin.ruang.availability') }}" class="flex items-center space-x-4">
                    <label for="date" class="text-sm font-medium text-gray-700">Pilih Tanggal:</label>
                    <input type="date" 
                           id="date" 
                           name="date" 
                           value="{{ $date }}" 
                           class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                           onchange="this.form.submit()">
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <div class="w-3 h-3 bg-green-400 rounded"></div>
                        <span>Tersedia</span>
                        <div class="w-3 h-3 bg-red-400 rounded ml-4"></div>
                        <span>Terpakai</span>
                    </div>
                </form>
            </div>

            <!-- Ruangan Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @forelse($ruangs as $ruang)
                <div class="backdrop-blur-md bg-white/80 border border-white/50 rounded-2xl shadow-xl overflow-hidden">
                    <!-- Header -->
                    <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-gray-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $ruang->nama_ruangan }}</h3>
                                <p class="text-sm text-gray-600">{{ $ruang->gedung->nama_gedung }} • {{ $ruang->kapasitas }} orang</p>
                            </div>
                            <div class="text-right">
                                @if($ruang->bookings->where('status', 'approved')->isEmpty())
                                <span class="inline-block px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                    Tersedia
                                </span>
                                @else
                                <span class="inline-block px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                                    {{ $ruang->bookings->where('status', 'approved')->count() }} Booking
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="p-4">
                        @if($ruang->bookings->where('status', 'approved')->isNotEmpty())
                        <div class="space-y-2">
                            @foreach($ruang->bookings->where('status', 'approved')->sortBy('jam_mulai') as $booking)
                            <div class="flex items-center p-3 bg-red-50 border border-red-200 rounded-lg">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="font-medium text-gray-900">{{ $booking->user->name }}</p>
                                        <span class="text-sm font-medium text-red-600">
                                            {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $booking->keperluan }}</p>
                                    @if($booking->user->divisi)
                                    <p class="text-xs text-gray-500">{{ $booking->user->divisi }}</p>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-green-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-lg font-medium text-green-600">Ruangan Tersedia</p>
                            <p class="text-sm text-gray-500">Tidak ada booking untuk tanggal ini</p>
                        </div>
                        @endif

                        <!-- Pending bookings if any -->
                        @if($ruang->bookings->where('status', 'pending')->isNotEmpty())
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-sm font-medium text-gray-700 mb-2">Booking Pending:</p>
                            @foreach($ruang->bookings->where('status', 'pending') as $booking)
                            <div class="flex items-center p-2 bg-yellow-50 border border-yellow-200 rounded-lg mb-2">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium text-gray-900">{{ $booking->user->name }}</p>
                                        <span class="text-xs text-yellow-600">
                                            {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($booking->jam_selesai)->format('H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-600">{{ \Illuminate\Support\Str::limit($booking->keperluan, 40) }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="p-4 bg-gray-50 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('superadmin.ruang.show', $ruang) }}" class="text-emerald-600 hover:text-emerald-800 text-sm font-medium">
                                Detail Ruangan
                            </a>
                            <div class="text-xs text-gray-500">
                                Kapasitas: {{ $ruang->kapasitas }} orang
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
                        <p class="text-lg font-medium">Tidak ada ruangan aktif</p>
                        <p class="text-sm text-gray-400 mt-1">Semua ruangan sedang non-aktif</p>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Quick Stats -->
            @if($ruangs->isNotEmpty())
            <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-gray-900">{{ $ruangs->count() }}</p>
                    <p class="text-sm text-gray-600">Total Ruangan</p>
                </div>
                <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-green-600">{{ $ruangs->filter(fn($r) => $r->bookings->where('status', 'approved')->isEmpty())->count() }}</p>
                    <p class="text-sm text-gray-600">Tersedia</p>
                </div>
                <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-red-600">{{ $ruangs->filter(fn($r) => $r->bookings->where('status', 'approved')->isNotEmpty())->count() }}</p>
                    <p class="text-sm text-gray-600">Terpakai</p>
                </div>
                <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-yellow-600">{{ $ruangs->sum(fn($r) => $r->bookings->where('status', 'pending')->count()) }}</p>
                    <p class="text-sm text-gray-600">Pending</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>