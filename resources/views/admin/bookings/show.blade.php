<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-indigo-800 rounded-2xl p-6 shadow-xl border border-indigo-500/20">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                Detail Booking
                            </h1>
                            <p class="text-indigo-100 text-sm">Review dan kelola booking ruangan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Info -->
            <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-2xl shadow-2xl p-8">
                <!-- Status Badge -->
                <div class="flex justify-center mb-6">
                    @if($booking->status == 'pending')
                        <span class="px-4 py-2 text-sm font-semibold bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800 rounded-full border border-yellow-300/50">Menunggu Persetujuan</span>
                    @elseif($booking->status == 'approved')
                        <span class="px-4 py-2 text-sm font-semibold bg-gradient-to-r from-green-100 to-green-200 text-green-800 rounded-full border border-green-300/50">Disetujui</span>
                    @else
                        <span class="px-4 py-2 text-sm font-semibold bg-gradient-to-r from-red-100 to-red-200 text-red-800 rounded-full border border-red-300/50">Ditolak</span>
                    @endif
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Ruangan -->
                    <div class="bg-gradient-to-r from-blue-50/80 to-blue-100/80 rounded-xl p-4 border border-blue-200/50">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700">Ruangan</h3>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $booking->ruang->nama_ruangan }}</p>
                        <p class="text-gray-600 text-sm">{{ $booking->ruang->gedung->nama_gedung }}</p>
                        <p class="text-gray-600 text-sm">Kapasitas: {{ $booking->ruang->kapasitas }} orang</p>
                    </div>

                    <!-- Tanggal -->
                    <div class="bg-gradient-to-r from-green-50/80 to-green-100/80 rounded-xl p-4 border border-green-200/50">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700">Tanggal</h3>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $booking->tanggal->format('d M Y') }}</p>
                        <p class="text-gray-600 text-sm">{{ $booking->tanggal->format('l') }}</p>
                    </div>

                    <!-- Waktu -->
                    <div class="bg-gradient-to-r from-purple-50/80 to-purple-100/80 rounded-xl p-4 border border-purple-200/50">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700">Waktu</h3>
                        </div>
                        <p class="text-gray-900 font-medium">{{ is_string($booking->jam_mulai) ? $booking->jam_mulai : $booking->jam_mulai->format('H:i') }} - {{ is_string($booking->jam_selesai) ? $booking->jam_selesai : $booking->jam_selesai->format('H:i') }}</p>
                        <p class="text-gray-600 text-sm">
                            @php
                                $jamMulai = is_string($booking->jam_mulai) ? \Carbon\Carbon::parse($booking->jam_mulai) : $booking->jam_mulai;
                                $jamSelesai = is_string($booking->jam_selesai) ? \Carbon\Carbon::parse($booking->jam_selesai) : $booking->jam_selesai;
                                $duration = $jamMulai->diff($jamSelesai);
                                echo $duration->h . ' jam ' . $duration->i . ' menit';
                            @endphp
                        </p>
                    </div>

                    <!-- Pemohon -->
                    <div class="bg-gradient-to-r from-amber-50/80 to-amber-100/80 rounded-xl p-4 border border-amber-200/50">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-amber-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700">Pemohon</h3>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $booking->user->name }}</p>
                        <p class="text-gray-600 text-sm">{{ $booking->user->email }}</p>
                        @if($booking->user->nip)
                            <p class="text-gray-600 text-sm">NIP: {{ $booking->user->nip }}</p>
                        @endif
                        @if($booking->user->divisi)
                            <p class="text-gray-600 text-sm">Divisi: {{ $booking->user->divisi }}</p>
                        @endif
                    </div>
                </div>

                <!-- Keperluan -->
                <div class="bg-gradient-to-r from-gray-50/80 to-gray-100/80 rounded-xl p-4 border border-gray-200/50 mb-8">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 bg-gray-500 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700">Keperluan</h3>
                    </div>
                    <p class="text-gray-900">{{ $booking->keperluan }}</p>
                </div>

                <!-- Catatan Penolakan (jika ada) -->
                @if($booking->status === 'rejected' && $booking->catatan_penolakan)
                    <div class="bg-gradient-to-r from-red-50/80 to-red-100/80 rounded-xl p-4 border border-red-200/50 mb-8">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-red-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700">Catatan Penolakan</h3>
                        </div>
                        <p class="text-gray-900">{{ $booking->catatan_penolakan }}</p>
                    </div>
                @endif

                <!-- Booking Info -->
                <div class="bg-gradient-to-r from-slate-50/80 to-slate-100/80 rounded-xl p-4 border border-slate-200/50 mb-8">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 bg-slate-500 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-700">Informasi Booking</h3>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600">Dibuat pada:</span>
                            <p class="text-gray-900 font-medium">{{ $booking->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-600">Terakhir diubah:</span>
                            <p class="text-gray-900 font-medium">{{ $booking->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.bookings.index') }}" 
                       class="px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                        <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0L2.586 11H17a1 1 0 110 2H2.586l3.707 3.707a1 1 0 01-1.414 1.414l-5.414-5.414a1 1 0 010-1.414l5.414-5.414a1 1 0 011.414 1.414L2.586 9H17a1 1 0 110 2H2.586l3.707 3.707z" clip-rule="evenodd"/>
                        </svg>
                        Kembali
                    </a>
                    @if($booking->status == 'pending')
                        <div class="flex space-x-3">
                            <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        onclick="return confirm('Yakin ingin menyetujui booking ini?')"
                                        class="px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    Setujui Booking
                                </button>
                            </form>
                            <button type="button" 
                                    onclick="openRejectModal({{ $booking->id }})"
                                    class="px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                                <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                                Tolak Booking
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <svg class="h-6 w-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">Tolak Booking</h3>
                <form id="rejectForm" action="{{ route('admin.bookings.reject', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mt-4">
                        <label for="catatan_penolakan" class="block text-sm font-medium text-gray-700 text-left mb-2">
                            Catatan Penolakan (Opsional)
                        </label>
                        <textarea id="catatan_penolakan" name="catatan_penolakan" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500" placeholder="Berikan alasan penolakan..."></textarea>
                    </div>
                    <div class="items-center px-4 py-3">
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
                            Tolak Booking
                        </button>
                        <button type="button" onclick="closeRejectModal()" class="mt-3 px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Reject modal functions
        function openRejectModal(bookingId) {
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('catatan_penolakan').value = '';
        }

        // Close modal when clicking outside
        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectModal();
            }
        });
    </script>
</x-app-layout>
