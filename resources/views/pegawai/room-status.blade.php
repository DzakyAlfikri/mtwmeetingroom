<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-blue-800 rounded-2xl p-6 shadow-xl border border-blue-500/20">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                        Status Ruangan
                                    </h1>
                                    <p class="text-blue-100 text-sm">Lihat status penggunaan ruangan saat ini</p>
                                    <p class="text-blue-100/70 text-xs mt-1">Menampilkan status ruangan pada <span class="font-semibold" id="current-time"></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="hidden sm:flex items-center space-x-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 border border-white/30">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm font-medium text-white">{{ \Carbon\Carbon::parse($currentDate)->format('d M Y') }}</span>
                            </div>
                            <button id="refresh-button" class="p-3 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 border border-white/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="mb-6">
                <div class="backdrop-blur-md bg-white/90 rounded-2xl p-6 border border-white/20 shadow-xl">
                    <form action="{{ route('pegawai.room-status') }}" method="GET" class="flex flex-wrap items-end gap-4">
                        <!-- Building Filter -->
                        <div class="w-full md:w-auto flex-grow">
                            <label for="gedung_id" class="block text-sm font-medium text-gray-700 mb-1">Filter Gedung</label>
                            <select id="gedung_id" name="gedung_id" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <option value="">Semua Gedung</option>
                                @foreach($gedungs as $gedung)
                                    <option value="{{ $gedung->id }}" {{ $gedungId == $gedung->id ? 'selected' : '' }}>
                                        {{ $gedung->nama_gedung }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Apply Filter Button -->
                        <div>
                            <button type="submit" class="w-full md:w-auto px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-200 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd"/>
                                </svg>
                                Terapkan Filter
                            </button>
                        </div>

                        <!-- Reset Filter Button -->
                        <div>
                            <a href="{{ route('pegawai.room-status') }}" class="w-full md:w-auto px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-200 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                                </svg>
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Room Status Display -->
            <div id="roomStatusContainer" class="mb-8">
                @if(!$isOperatingHours)
                <div class="bg-gray-100 rounded-lg p-3 mb-4 border border-gray-200">
                    <div class="flex items-center text-gray-700">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        <span>Di luar jam operasional ({{ $startOperatingHour }} - {{ $endOperatingHour }})</span>
                    </div>
                </div>
                @endif

                <div class="backdrop-blur-md bg-white/90 rounded-2xl p-6 border border-white/20 shadow-xl">
                    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between">
                        <div class="mb-4 sm:mb-0">
                            <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                                Status Ruangan Real-time
                            </h3>
                            <div class="flex flex-col sm:flex-row sm:items-center mt-2">
                                <div class="flex items-center mb-2 sm:mb-0 sm:mr-4">
                                    <span class="text-sm text-gray-600 mr-2">Waktu saat ini:</span>
                                    <span id="current-time" class="font-mono text-lg font-bold text-blue-600">{{ $currentTime }}</span>
                                </div>
                                <div class="text-sm text-gray-500">
                                    Tanggal: {{ \Carbon\Carbon::parse($currentDate)->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center space-x-2">
                                    <span class="inline-block w-3 h-3 rounded-full bg-green-500"></span>
                                    <span class="text-sm text-gray-600">Tersedia</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="inline-block w-3 h-3 rounded-full bg-red-500"></span>
                                    <span class="text-sm text-gray-600">Sedang Digunakan</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Group rooms by building -->
                    @php
                        $roomsByBuilding = $rooms->groupBy('gedung.nama_gedung');
                    @endphp

                    @if($roomsByBuilding->count() === 0)
                        <div class="text-center py-8">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-500 mb-1">Tidak Ada Ruangan</h3>
                            <p class="text-gray-400">Tidak ada data ruangan yang tersedia</p>
                        </div>
                    @else
                        <div class="space-y-8">
                            @foreach($roomsByBuilding as $buildingName => $buildingRooms)
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                        </svg>
                                        {{ $buildingName }}
                                        <span class="ml-2 text-sm bg-blue-100 text-blue-800 py-0.5 px-2 rounded-full">
                                            {{ $buildingRooms->count() }} ruangan
                                        </span>
                                    </h4>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @foreach($buildingRooms as $room)
                                            @php
                                                $isInUse = $room->current_status === 'in_use';
                                                $currentBooking = $room->current_booking;
                                                $nextBooking = $room->next_booking;
                                                
                                                $statusClass = $isInUse 
                                                    ? 'from-red-50 to-red-100 border-red-200 hover:border-red-300' 
                                                    : 'from-green-50 to-green-100 border-green-200 hover:border-green-300';
                                                
                                                $statusTextClass = $isInUse 
                                                    ? 'text-red-700' 
                                                    : 'text-green-700';
                                                
                                                $statusDotClass = $isInUse 
                                                    ? 'bg-red-500' 
                                                    : 'bg-green-500';
                                            @endphp

                                            <div class="relative overflow-hidden bg-gradient-to-br {{ $statusClass }} rounded-xl p-4 border transition-all duration-300 transform hover:scale-[1.02]">
                                                <div class="flex items-start justify-between mb-2">
                                                    <h5 class="font-bold text-gray-900">{{ $room->nama_ruangan }}</h5>
                                                    <div class="flex items-center">
                                                        <span class="inline-block h-2 w-2 rounded-full {{ $statusDotClass }} animate-pulse"></span>
                                                    </div>
                                                </div>
                                                
                                                <div class="flex items-center text-sm text-gray-600 mb-3">
                                                    <svg class="w-4 h-4 mr-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                                                    </svg>
                                                    <span>Kapasitas: {{ $room->kapasitas }} orang</span>
                                                </div>

                                                <div class="border-t border-gray-200 pt-2 mt-2">
                                                    <div class="flex justify-between items-center">
                                                        <span class="font-medium {{ $statusTextClass }}">
                                                            {{ $isInUse ? 'Sedang Digunakan' : 'Tersedia' }}
                                                        </span>
                                                        
                                                        @if($isInUse && $currentBooking)
                                                            <span class="text-xs text-gray-500">
                                                                {{ is_object($currentBooking->jam_mulai) ? $currentBooking->jam_mulai->format('H:i') : $currentBooking->jam_mulai }} - 
                                                                {{ is_object($currentBooking->jam_selesai) ? $currentBooking->jam_selesai->format('H:i') : $currentBooking->jam_selesai }}
                                                            </span>
                                                        @endif
                                                    </div>

                                                    @if($isInUse && $currentBooking)
                                                        <div class="mt-2 text-sm text-gray-700">
                                                            <p class="font-medium">{{ $currentBooking->keperluan }}</p>
                                                            <p class="text-xs text-gray-500 mt-1">Oleh: {{ $currentBooking->user->name }}</p>
                                                        </div>
                                                    @endif

                                                    @if(!$isInUse && $nextBooking)
                                                        <div class="mt-2 text-sm text-gray-600">
                                                            <p class="text-xs">Booking berikutnya:</p>
                                                            <p class="font-medium">
                                                                {{ is_object($nextBooking->jam_mulai) ? $nextBooking->jam_mulai->format('H:i') : $nextBooking->jam_mulai }} - 
                                                                {{ is_object($nextBooking->jam_selesai) ? $nextBooking->jam_selesai->format('H:i') : $nextBooking->jam_selesai }}
                                                            </p>
                                                            <p class="text-xs text-gray-500">{{ $nextBooking->keperluan }}</p>
                                                        </div>
                                                    @endif

                                                    @if($room->bookings->count() > 0)
                                                        <div class="mt-3 text-xs text-gray-500">
                                                            <details class="cursor-pointer">
                                                                <summary class="hover:text-gray-700">Lihat semua booking hari ini ({{ $room->bookings->count() }})</summary>
                                                                <div class="mt-2 space-y-1">
                                                                    @foreach($room->bookings as $booking)
                                                                        @php
                                                                            $jamMulai = is_object($booking->jam_mulai) ? $booking->jam_mulai->format('H:i') : $booking->jam_mulai;
                                                                            $jamSelesai = is_object($booking->jam_selesai) ? $booking->jam_selesai->format('H:i') : $booking->jam_selesai;
                                                                            
                                                                            // Simple time comparison without Carbon
                                                                            $currentTimeStr = $currentTime;
                                                                            $isCurrent = ($currentTimeStr >= $jamMulai && $currentTimeStr < $jamSelesai);
                                                                            $isPast = ($currentTimeStr >= $jamSelesai);
                                                                        @endphp
                                                                        <div class="flex justify-between items-center py-1 px-2 rounded {{ $isCurrent ? 'bg-red-100' : ($isPast ? 'bg-gray-100' : 'bg-blue-50') }}">
                                                                            <span class="text-xs {{ $isCurrent ? 'font-bold text-red-700' : ($isPast ? 'text-gray-500' : 'text-blue-700') }}">
                                                                                {{ $jamMulai }} - {{ $jamSelesai }}
                                                                            </span>
                                                                            <span class="text-xs {{ $isCurrent ? 'text-red-600' : ($isPast ? 'text-gray-400' : 'text-blue-600') }}">
                                                                                {{ Str::limit($booking->keperluan, 20) }}
                                                                            </span>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </details>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Function to update current time
            function updateCurrentTime() {
                const now = new Date();
                const timeStr = now.toLocaleTimeString('id-ID', { 
                    hour: '2-digit', 
                    minute: '2-digit',
                    second: '2-digit'
                });
                document.getElementById('current-time').textContent = timeStr;
            }
            
            // Update time on page load and every second
            updateCurrentTime();
            setInterval(updateCurrentTime, 1000);
            
            // Set up refresh button
            document.getElementById('refresh-button').addEventListener('click', function() {
                window.location.reload();
            });
            
            // Auto-submit form when gedung_id changes
            document.getElementById('gedung_id').addEventListener('change', function() {
                this.form.submit();
            });
        });
    </script>
</x-app-layout>
