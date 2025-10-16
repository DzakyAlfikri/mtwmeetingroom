<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-purple-600 via-purple-700 to-purple-800 rounded-2xl p-6 shadow-xl border border-purple-500/20">
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('superadmin.gedung.index') }}" class="p-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm rounded-xl text-white shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 border border-white/30">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                                <path fill-rule="evenodd" d="M3 8a2 2 0 012-2v9a2 2 0 104 0V8a2 2 0 012-2h2a2 2 0 012 2v9a2 2 0 104 0V8a2 2 0 012-2 2 2 0 100-4H5a2 2 0 00-2 2z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                Tambah Gedung Baru
                            </h1>
                            <p class="text-purple-100 text-sm">Lengkapi form untuk menambahkan gedung</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl">
                <form action="{{ route('superadmin.gedung.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="nama_gedung" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Gedung <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="nama_gedung" 
                               id="nama_gedung"
                               value="{{ old('nama_gedung') }}"
                               class="w-full px-4 py-3 border {{ $errors->has('nama_gedung') ? 'border-red-500' : 'border-gray-300' }} rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                               placeholder="Masukkan nama gedung"
                               required>
                        @error('nama_gedung')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                        <a href="{{ route('superadmin.gedung.index') }}" 
                           class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 border border-transparent rounded-xl font-medium text-white hover:from-purple-700 hover:to-purple-800 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                            </svg>
                            Simpan Gedung
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
