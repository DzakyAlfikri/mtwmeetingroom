<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-yellow-600 via-yellow-700 to-yellow-800 rounded-2xl p-6 shadow-xl border border-yellow-500/20">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                Edit Booking Ruangan
                            </h1>
                            <p class="text-yellow-100 text-sm">Ubah detail booking ruangan Anda</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-2xl shadow-2xl p-8">
                <form action="{{ route('pegawai.bookings.update', $booking) }}" method="POST" class="space-y-6" id="bookingForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Ruangan -->
                    <div>
                        <label for="ruang_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Pilih Ruangan <span class="text-red-500">*</span>
                        </label>
                        <select id="ruang_id" 
                                name="ruang_id" 
                                class="w-full px-4 py-3 border {{ $errors->has('ruang_id') ? 'border-red-300' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm"
                                required>
                            <option value="">Pilih ruangan</option>
                            @foreach($gedungs as $gedung)
                                <optgroup label="{{ $gedung->nama_gedung }}">
                                    @foreach($gedung->ruangs->where('status', 'aktif') as $ruang)
                                        <option value="{{ $ruang->id }}" {{ (old('ruang_id') ?? $booking->ruang_id) == $ruang->id ? 'selected' : '' }}>
                                            {{ $ruang->nama_ruangan }} (Kapasitas: {{ $ruang->kapasitas }} orang)
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('ruang_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label for="tanggal" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="tanggal" 
                               name="tanggal" 
                               value="{{ old('tanggal') ?? $booking->tanggal->format('Y-m-d') }}"
                               min="{{ date('Y-m-d') }}"
                               max="{{ date('Y-m-d', strtotime('+10 days')) }}"
                               class="w-full px-4 py-3 border {{ $errors->has('tanggal') ? 'border-red-300' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm" 
                               required>
                        @error('tanggal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Waktu -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Jam Mulai -->
                        <div>
                            <label for="jam_mulai" class="block text-sm font-semibold text-gray-700 mb-2">
                                Jam Mulai <span class="text-red-500">*</span>
                            </label>
                            <input type="time" 
                                   id="jam_mulai" 
                                   name="jam_mulai" 
                                   value="{{ old('jam_mulai') ?? (is_string($booking->jam_mulai) ? $booking->jam_mulai : $booking->jam_mulai->format('H:i')) }}"
                                   class="w-full px-4 py-3 border {{ $errors->has('jam_mulai') ? 'border-red-300' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm" 
                                   required>
                            @error('jam_mulai')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jam Selesai -->
                        <div>
                            <label for="jam_selesai" class="block text-sm font-semibold text-gray-700 mb-2">
                                Jam Selesai <span class="text-red-500">*</span>
                            </label>
                            <input type="time" 
                                   id="jam_selesai" 
                                   name="jam_selesai" 
                                   value="{{ old('jam_selesai') ?? (is_string($booking->jam_selesai) ? $booking->jam_selesai : $booking->jam_selesai->format('H:i')) }}"
                                   class="w-full px-4 py-3 border {{ $errors->has('jam_selesai') ? 'border-red-300' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm" 
                                   required>
                            @error('jam_selesai')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Keperluan -->
                    <div>
                        <label for="keperluan" class="block text-sm font-semibold text-gray-700 mb-2">
                            Keperluan <span class="text-red-500">*</span>
                        </label>
                        <textarea id="keperluan" 
                                  name="keperluan" 
                                  rows="4"
                                  class="w-full px-4 py-3 border {{ $errors->has('keperluan') ? 'border-red-300' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm" 
                                  placeholder="Jelaskan keperluan booking ruangan ini..."
                                  maxlength="500"
                                  required>{{ old('keperluan') ?? $booking->keperluan }}</textarea>
                        <div class="flex justify-between mt-1">
                            @error('keperluan')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @else
                                <p></p>
                            @enderror
                            <p class="text-sm text-gray-500"><span id="char-count">0</span>/500 karakter</p>
                        </div>
                    </div>

                    <!-- Availability Check Result -->
                    <div id="availability-result" class="hidden"></div>

                    <!-- Buttons -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <a href="{{ route('pegawai.bookings.show', $booking) }}" 
                           class="px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                            <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0L2.586 11H17a1 1 0 110 2H2.586l3.707 3.707a1 1 0 01-1.414 1.414l-5.414-5.414a1 1 0 010-1.414l5.414-5.414a1 1 0 011.414 1.414L2.586 9H17a1 1 0 110 2H2.586l3.707 3.707z" clip-rule="evenodd"/>
                            </svg>
                            Kembali
                        </a>
                        <div class="flex space-x-3">
                            <button type="button" 
                                    id="check-availability"
                                    class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                                <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"/>
                                </svg>
                                Cek Ketersediaan
                            </button>
                            <button type="submit" 
                                    class="px-6 py-3 bg-gradient-to-r from-yellow-600 to-yellow-700 hover:from-yellow-700 hover:to-yellow-800 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                                <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                Update Booking
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Character count for keperluan textarea
        document.getElementById('keperluan').addEventListener('input', function() {
            const charCount = this.value.length;
            document.getElementById('char-count').textContent = charCount;
        });

        // Initial character count
        document.addEventListener('DOMContentLoaded', function() {
            const keperluan = document.getElementById('keperluan');
            document.getElementById('char-count').textContent = keperluan.value.length;
        });

        // Check availability
        document.getElementById('check-availability').addEventListener('click', function() {
            const ruang_id = document.getElementById('ruang_id').value;
            const tanggal = document.getElementById('tanggal').value;
            const jam_mulai = document.getElementById('jam_mulai').value;
            const jam_selesai = document.getElementById('jam_selesai').value;
            const resultDiv = document.getElementById('availability-result');

            if (!ruang_id || !tanggal || !jam_mulai || !jam_selesai) {
                resultDiv.innerHTML = `
                    <div class="bg-red-50/50 border border-red-200 rounded-xl p-4">
                        <div class="flex items-start">
                            <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-red-800 mb-1">Error</h4>
                                <p class="text-sm text-red-700">Mohon lengkapi semua field yang diperlukan.</p>
                            </div>
                        </div>
                    </div>
                `;
                resultDiv.classList.remove('hidden');
                return;
            }

            // Show loading
            resultDiv.innerHTML = `
                <div class="bg-blue-50/50 border border-blue-200 rounded-xl p-4">
                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center mr-3 mt-0.5">
                            <svg class="w-3 h-3 text-white animate-spin" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-blue-800 mb-1">Mengecek Ketersediaan</h4>
                            <p class="text-sm text-blue-700">Mohon tunggu...</p>
                        </div>
                    </div>
                </div>
            `;
            resultDiv.classList.remove('hidden');

            // Send AJAX request
            fetch('{{ route("pegawai.bookings.check-availability") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    ruang_id: ruang_id,
                    tanggal: tanggal,
                    jam_mulai: jam_mulai,
                    jam_selesai: jam_selesai,
                    booking_id: {{ $booking->id }} // Exclude current booking from check
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.available) {
                    resultDiv.innerHTML = `
                        <div class="bg-green-50/50 border border-green-200 rounded-xl p-4">
                            <div class="flex items-start">
                                <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-green-800 mb-1">Ruangan Tersedia</h4>
                                    <p class="text-sm text-green-700">${data.message}</p>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = `
                        <div class="bg-red-50/50 border border-red-200 rounded-xl p-4">
                            <div class="flex items-start">
                                <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-red-800 mb-1">Ruangan Tidak Tersedia</h4>
                                    <p class="text-sm text-red-700">${data.message}</p>
                                </div>
                            </div>
                        </div>
                    `;
                }
            })
            .catch(error => {
                resultDiv.innerHTML = `
                    <div class="bg-red-50/50 border border-red-200 rounded-xl p-4">
                        <div class="flex items-start">
                            <div class="w-6 h-6 bg-red-500 rounded-full flex items-center justify-center mr-3 mt-0.5">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-red-800 mb-1">Error</h4>
                                <p class="text-sm text-red-700">Terjadi kesalahan saat mengecek ketersediaan.</p>
                            </div>
                        </div>
                    </div>
                `;
            });
        });
    </script>
</x-app-layout>
