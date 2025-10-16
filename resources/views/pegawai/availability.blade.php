<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600 rounded-2xl p-6 shadow-xl border border-emerald-500/20">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                        Cek Ketersediaan
                                    </h1>
                                    <p class="text-teal-100 text-sm">Lihat semua booking ruangan yang disetujui</p>
                                    <p class="text-teal-100/70 text-xs mt-1">Tersedia untuk hari ini hingga 10 hari ke depan</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center space-x-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 border border-white/30">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm font-medium text-white">{{ Carbon\Carbon::parse($date)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="mb-6">
                <div class="backdrop-blur-md bg-white/90 rounded-2xl p-6 border border-white/20 shadow-xl">
                    <form action="{{ route('pegawai.availability') }}" method="GET" class="flex flex-wrap items-end gap-4">
                        <!-- Date Picker -->
                        <div class="w-full md:w-auto flex-grow">
                            <div class="flex items-center justify-between">
                                <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                                <span class="text-xs text-emerald-600 font-medium mb-1">Maksimal 10 hari ke depan</span>
                            </div>
                            <input type="date" id="date" name="date" value="{{ $date }}" 
                                   min="{{ $minDate }}" max="{{ $maxDateStr }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                        </div>

                        <!-- Building Selection -->
                        <div class="w-full md:w-auto flex-grow">
                            <label for="gedung_id" class="block text-sm font-medium text-gray-700 mb-1">Gedung</label>
                            <select id="gedung_id" name="gedung_id" 
                                class="w-full rounded-lg border-gray-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50">
                                <option value="">Semua Gedung</option>
                                @foreach($gedungs as $gedung)
                                    <option value="{{ $gedung->id }}" {{ $gedungId == $gedung->id ? 'selected' : '' }}>
                                        {{ $gedung->nama_gedung }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Button -->
                        <div class="flex-shrink-0">
                            <button type="submit" class="h-10 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-lg shadow transition-colors">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                    </svg>
                                    <span>Filter</span>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Booking List -->
            <div>
                <div class="backdrop-blur-md bg-white/90 rounded-2xl p-6 border border-white/20 shadow-xl">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-2xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">Daftar Booking Disetujui</h3>
                            <p class="text-sm text-gray-600 mt-1">Tanggal: <span class="font-medium text-emerald-600">{{ \Carbon\Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM Y') }}</span></p>
                        </div>
                        <div class="px-3 py-1.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                            {{ $bookings->count() }} Booking
                        </div>
                    </div>

                    <!-- Status Legend -->
                    <div class="mb-6 flex flex-wrap gap-4 bg-gray-50/70 p-3 rounded-lg border border-gray-100">
                        <div class="flex items-center">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 mr-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                            <span class="text-sm">Semua booking dalam daftar ini telah disetujui</span>
                        </div>
                        <div class="flex items-center ml-auto">
                            <span class="text-sm text-gray-500 italic">Jam operasional: 07:30 - 16:00</span>
                        </div>
                    </div>
                    
                    @if($bookings->isEmpty())
                        <div class="text-center py-16 bg-gray-50/70 rounded-xl border border-gray-100">
                            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-gray-600 font-medium text-lg">Tidak ada booking yang disetujui untuk tanggal yang dipilih</p>
                            <p class="text-gray-500 mt-2 max-w-md mx-auto">Coba pilih tanggal lain atau ganti filter gedung untuk melihat booking yang tersedia</p>
                            <a href="{{ route('pegawai.bookings.create') }}" class="inline-block mt-6 px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-lg transition-colors">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Buat Booking Baru</span>
                                </div>
                            </a>
                        </div>
                    @else
                        <div class="overflow-hidden shadow-lg rounded-xl border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <tr>
                                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Ruangan</th>
                                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Waktu</th>
                                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Keperluan</th>
                                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Peminjam</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($bookings as $booking)
                                        <tr class="hover:bg-gray-50/70 transition-colors">
                                            <td class="px-6 py-5 whitespace-nowrap">
                                                <div class="font-medium text-gray-900">{{ $booking->ruang->nama_ruangan }}</div>
                                                <div class="text-sm text-gray-500 mt-0.5">{{ $booking->ruang->gedung->nama_gedung }}</div>
                                                <div class="text-xs text-gray-400 mt-1 flex items-center">
                                                    <svg class="w-3 h-3 text-gray-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                                                    </svg>
                                                    <span>Kapasitas: {{ $booking->ruang->kapasitas }} orang</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-5 whitespace-nowrap">
                                                <div class="font-medium text-gray-900">{{ $booking->jam_mulai }} - {{ $booking->jam_selesai }}</div>
                                                <div class="text-xs text-gray-500 mt-1.5 flex items-center">
                                                    <svg class="w-3.5 h-3.5 mr-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>Durasi: 
                                                    @php
                                                        $start = \Carbon\Carbon::parse($booking->jam_mulai);
                                                        $end = \Carbon\Carbon::parse($booking->jam_selesai);
                                                        $duration = $end->diffInMinutes($start);
                                                        $hours = floor($duration / 60);
                                                        $minutes = $duration % 60;
                                                        
                                                        if ($hours > 0) {
                                                            echo $hours . ' jam';
                                                            if ($minutes > 0) {
                                                                echo ' ' . $minutes . ' menit';
                                                            }
                                                        } else {
                                                            echo $minutes . ' menit';
                                                        }
                                                    @endphp
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-5">
                                                <div class="font-medium text-gray-900 line-clamp-2">{{ $booking->keperluan ?? 'Tidak ada judul' }}</div>
                                            </td>
                                            <td class="px-6 py-5">
                                                <div class="font-medium text-gray-900">{{ $booking->user->name }}</div>
                                                <div class="text-xs text-gray-500 mt-1.5 flex items-center">
                                                    <svg class="w-3 h-3 text-gray-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm3 1h6v7.414l-3-3-3 3V5z" clip-rule="evenodd"/>
                                                    </svg>
                                                    {{ $booking->user->divisi ?? 'Divisi tidak diketahui' }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Summary by Room -->
                        <div class="mt-8 bg-white rounded-xl p-5 border border-gray-200 shadow-sm">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan per Ruangan</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @php
                                    $roomSummary = $bookings->groupBy('ruang_id');
                                @endphp
                                
                                @foreach($roomSummary as $ruangId => $roomBookings)
                                    @php
                                        $room = $roomBookings->first()->ruang;
                                        $totalBookingHours = 0;
                                        
                                        foreach($roomBookings as $booking) {
                                            $start = \Carbon\Carbon::parse($booking->jam_mulai);
                                            $end = \Carbon\Carbon::parse($booking->jam_selesai);
                                            $totalBookingHours += $end->diffInMinutes($start) / 60;
                                        }
                                    @endphp
                                    
                                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
                                        <div class="font-medium text-gray-900">{{ $room->nama_ruangan }}</div>
                                        <div class="text-xs text-gray-500 mb-3">{{ $room->gedung->nama_gedung }}</div>
                                        
                                        <div class="flex justify-between mb-2">
                                            <div class="text-xs text-gray-600">Total Booking:</div>
                                            <div class="text-xs font-medium">{{ $roomBookings->count() }}</div>
                                        </div>
                                        <div class="flex justify-between pt-2 border-t border-gray-200 mt-2">
                                            <div class="text-xs text-gray-600">Total Jam:</div>
                                            <div class="text-xs font-medium">{{ number_format($totalBookingHours, 1) }} jam</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-submit form when date or gedung_id changes
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('date');
            const gedungSelect = document.getElementById('gedung_id');
            
            dateInput.addEventListener('change', function() {
                this.form.submit();
            });
            
            gedungSelect.addEventListener('change', function() {
                this.form.submit();
            });
        });
    </script>
</x-app-layout>
