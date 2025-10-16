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
                                Detail User
                            </h1>
                            <p class="text-indigo-100 text-sm">Informasi lengkap pengguna</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Info -->
            <div class="backdrop-blur-md bg-white/70 border border-white/50 rounded-2xl shadow-2xl p-8">
                <!-- Profile Section -->
                <div class="flex items-center mb-8 pb-6 border-b border-gray-200">
                    <div class="w-20 h-20 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mr-6">
                        <span class="text-white font-bold text-2xl">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-1">{{ $user->name }}</h2>
                        <p class="text-gray-600 mb-2">{{ $user->email }}</p>
                        @if($user->usertype == 'superadmin')
                            <span class="px-3 py-1 text-sm font-semibold bg-gradient-to-r from-red-100 to-red-200 text-red-800 rounded-full border border-red-300/50">Super Admin</span>
                        @elseif($user->usertype == 'admin')
                            <span class="px-3 py-1 text-sm font-semibold bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800 rounded-full border border-yellow-300/50">Admin</span>
                        @else
                            <span class="px-3 py-1 text-sm font-semibold bg-gradient-to-r from-green-100 to-green-200 text-green-800 rounded-full border border-green-300/50">Pegawai</span>
                        @endif
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- NIP -->
                    <div class="bg-gradient-to-r from-gray-50/80 to-gray-100/80 rounded-xl p-4 border border-gray-200/50">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-gray-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700">NIP</h3>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $user->nip ?? '-' }}</p>
                    </div>

                    <!-- Divisi -->
                    <div class="bg-gradient-to-r from-blue-50/80 to-blue-100/80 rounded-xl p-4 border border-blue-200/50">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                                    <path fill-rule="evenodd" d="M3 8a2 2 0 012-2v9a2 2 0 104 0V8a2 2 0 012-2h2a2 2 0 012 2v9a2 2 0 104 0V8a2 2 0 012-2 2 2 0 100-4H5a2 2 0 00-2 2z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700">Divisi</h3>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $user->divisi ?? '-' }}</p>
                    </div>

                    <!-- Email Verified -->
                    <div class="bg-gradient-to-r from-green-50/80 to-green-100/80 rounded-xl p-4 border border-green-200/50">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884zM18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700">Status Email</h3>
                        </div>
                        <p class="text-gray-900 font-medium">
                            @if($user->email_verified_at)
                                <span class="text-green-600">Terverifikasi</span>
                            @else
                                <span class="text-yellow-600">Belum Terverifikasi</span>
                            @endif
                        </p>
                    </div>

                    <!-- Created At -->
                    <div class="bg-gradient-to-r from-purple-50/80 to-purple-100/80 rounded-xl p-4 border border-purple-200/50">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700">Terdaftar Sejak</h3>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $user->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('superadmin.users.index') }}" 
                       class="px-6 py-3 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                        <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0L2.586 11H17a1 1 0 110 2H2.586l3.707 3.707a1 1 0 01-1.414 1.414l-5.414-5.414a1 1 0 010-1.414l5.414-5.414a1 1 0 011.414 1.414L2.586 9H17a1 1 0 110 2H2.586l3.707 3.707z" clip-rule="evenodd"/>
                        </svg>
                        Kembali
                    </a>
                    <div class="flex space-x-3">
                        <a href="{{ route('superadmin.users.edit', $user) }}" 
                           class="px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                            <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                            </svg>
                            Edit User
                        </a>
                        <form action="{{ route('superadmin.users.reset-password', $user) }}" method="POST" class="inline-block">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    onclick="return confirm('Yakin ingin reset password user ini ke 12345678?')"
                                    class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                                <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                </svg>
                                Reset Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
