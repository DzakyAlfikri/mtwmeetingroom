<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-emerald-600 via-emerald-700 to-emerald-800 rounded-2xl p-6 shadow-xl border border-emerald-500/20">
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('superadmin.ruang.index') }}" class="p-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 border border-white/30">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                Edit Ruangan
                            </h1>
                            <p class="text-emerald-100 text-sm">Perbarui informasi ruangan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl">
                <form action="{{ route('superadmin.ruang.update', $ruang->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nama_ruangan" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Ruangan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="nama_ruangan" 
                                   id="nama_ruangan"
                                   value="{{ old('nama_ruangan', $ruang->nama_ruangan) }}"
                                   class="w-full px-4 py-3 border {{ $errors->has('nama_ruangan') ? 'border-red-500' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Masukkan nama ruangan"
                                   required>
                            @error('nama_ruangan')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="gedung_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Gedung <span class="text-red-500">*</span>
                            </label>
                            <select name="gedung_id" 
                                    id="gedung_id"
                                    class="w-full px-4 py-3 border {{ $errors->has('gedung_id') ? 'border-red-500' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200"
                                    required>
                                <option value="">Pilih Gedung</option>
                                @foreach($gedungs as $gedung)
                                    <option value="{{ $gedung->id }}" {{ old('gedung_id', $ruang->gedung_id) == $gedung->id ? 'selected' : '' }}>
                                        {{ $gedung->nama_gedung }}
                                    </option>
                                @endforeach
                            </select>
                            @error('gedung_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kapasitas" class="block text-sm font-medium text-gray-700 mb-2">
                                Kapasitas <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   name="kapasitas" 
                                   id="kapasitas"
                                   value="{{ old('kapasitas', $ruang->kapasitas) }}"
                                   min="1"
                                   class="w-full px-4 py-3 border {{ $errors->has('kapasitas') ? 'border-red-500' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Jumlah orang"
                                   required>
                            @error('kapasitas')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" 
                                    id="status"
                                    class="w-full px-4 py-3 border {{ $errors->has('status') ? 'border-red-500' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200"
                                    required>
                                <option value="">Pilih Status</option>
                                <option value="aktif" {{ old('status', $ruang->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $ruang->status) == 'nonaktif' ? 'selected' : '' }}>Non-aktif</option>
                            </select>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="fasilitas" class="block text-sm font-medium text-gray-700 mb-2">
                            Fasilitas
                        </label>
                        <textarea name="fasilitas" 
                                  id="fasilitas"
                                  rows="4"
                                  class="w-full px-4 py-3 border {{ $errors->has('fasilitas') ? 'border-red-500' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200"
                                  placeholder="Deskripsi fasilitas ruangan (opsional)">{{ old('fasilitas', $ruang->fasilitas) }}</textarea>
                        @error('fasilitas')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                        <a href="{{ route('superadmin.ruang.index') }}" 
                           class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 border border-transparent rounded-xl font-medium text-white hover:from-emerald-700 hover:to-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                            </svg>
                            Perbarui Ruangan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
