<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Modern Header with Blue Gradient -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-blue-800 rounded-2xl p-6 shadow-xl border border-blue-500/20">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-4 lg:mb-0">
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/30">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-2xl lg:text-3xl font-bold text-white">
                                        Dashboard Super Admin
                                    </h1>
                                    <p class="text-blue-100 text-sm">Selamat datang kembali, {{ Auth::user()->name }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="hidden sm:flex items-center space-x-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 border border-white/30">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm font-medium text-white">{{ now()->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern Stats Grid with Animated Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                <!-- Total Users -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-600 to-cyan-600 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Total Pegawai</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent">{{ $userStats['pegawai'] }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $userStats['pegawai'] }} Pegawai</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Gedung -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Total Gedung</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-purple-500 to-pink-500 bg-clip-text text-transparent">{{ $totalGedung }}</p>
                                <p class="text-xs text-gray-500 mt-1">Semua aktif</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                                    <path fill-rule="evenodd" d="M3 8a2 2 0 012-2v9a2 2 0 104 0V8a2 2 0 012-2h2a2 2 0 012 2v9a2 2 0 104 0V8a2 2 0 012-2 2 2 0 100-4H5a2 2 0 00-2 2z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Ruangan -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Total Ruangan</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-emerald-500 to-teal-500 bg-clip-text text-transparent">{{ $totalRuangan }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $ruanganAktif }} aktif</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Booking -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Total Booking</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-amber-500 to-orange-500 bg-clip-text text-transparent">{{ $totalBooking }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $bookingBulanIni }} bulan ini</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Admin -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-red-500 to-rose-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 hover:bg-white/90 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Total Admin</p>
                                <p class="text-3xl font-bold bg-gradient-to-r from-red-500 to-rose-500 bg-clip-text text-transparent">{{ $userStats['admin'] }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $userStats['admin'] }} Admin</p>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-r from-red-500 to-rose-500 rounded-2xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern Management System Grid -->
            <div class="mb-8">
                <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                            Quick Actions
                        </h3>
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Kelola Users -->
                        <a href="{{ route('superadmin.users.index') }}" class="group relative overflow-hidden bg-gradient-to-br from-blue-50 to-cyan-50 hover:from-blue-100 hover:to-cyan-100 rounded-2xl p-6 border border-blue-100 hover:border-blue-200 transition-all duration-300 transform hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/5 to-cyan-600/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <div class="relative text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-gray-900 mb-1 text-base">Kelola Users</h4>
                                <p class="text-sm text-gray-500">Admin & Pegawai</p>
                            </div>
                        </a>

                        <!-- Kelola Gedung -->
                        <a href="{{ route('superadmin.gedung.index') }}" class="group relative overflow-hidden bg-gradient-to-br from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 rounded-2xl p-6 border border-purple-100 hover:border-purple-200 transition-all duration-300 transform hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600/5 to-pink-600/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <div class="relative text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                                        <path fill-rule="evenodd" d="M3 8a2 2 0 012-2v9a2 2 0 104 0V8a2 2 0 012-2h2a2 2 0 012 2v9a2 2 0 104 0V8a2 2 0 012-2 2 2 0 100-4H5a2 2 0 00-2 2z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-gray-900 mb-1 text-base">Kelola Gedung</h4>
                                <p class="text-sm text-gray-500">CRUD Gedung</p>
                            </div>
                        </a>

                        <!-- Kelola Ruangan -->
                        <a href="{{ route('superadmin.ruang.index') }}" class="group relative overflow-hidden bg-gradient-to-br from-emerald-50 to-teal-50 hover:from-emerald-100 hover:to-teal-100 rounded-2xl p-6 border border-emerald-100 hover:border-emerald-200 transition-all duration-300 transform hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-r from-emerald-600/5 to-teal-600/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <div class="relative text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-gray-900 mb-1 text-base">Kelola Ruangan</h4>
                                <p class="text-sm text-gray-500">CRUD Ruangan</p>
                            </div>
                        </a>

                        <!-- Log Aktivitas -->
                        <a href="{{ route('superadmin.activity-logs') }}" class="group relative overflow-hidden bg-gradient-to-br from-amber-50 to-orange-50 hover:from-amber-100 hover:to-orange-100 rounded-2xl p-6 border border-amber-100 hover:border-amber-200 transition-all duration-300 transform hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-r from-amber-600/5 to-orange-600/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <div class="relative text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center mb-3 mx-auto group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-gray-900 mb-1 text-base">Log Aktivitas</h4>
                                <p class="text-sm text-gray-500">Semua Aktivitas</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Modern Content Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 mb-8">
                <!-- System Overview -->
                <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                            System Overview
                        </h3>
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                    </div>
                    <div class="space-y-4">
                        <div class="group p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl border border-blue-100 hover:from-blue-100 hover:to-cyan-100 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Total Pegawai</p>
                                        <p class="text-xs text-gray-500">{{ $userStats['pegawai'] }} pegawai aktif</p>
                                    </div>
                                </div>
                                <span class="text-xl font-bold bg-gradient-to-r from-blue-500 to-cyan-500 bg-clip-text text-transparent">{{ $userStats['pegawai'] }}</span>
                            </div>
                        </div>

                        <div class="group p-4 bg-gradient-to-r from-emerald-50 to-teal-50 rounded-xl border border-emerald-100 hover:from-emerald-100 hover:to-teal-100 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Ruangan Aktif</p>
                                        <p class="text-xs text-gray-500">{{ $ruanganAktif }} dari {{ $totalRuangan }} ruangan</p>
                                    </div>
                                </div>
                                <span class="text-xl font-bold bg-gradient-to-r from-emerald-500 to-teal-500 bg-clip-text text-transparent">{{ $ruanganAktif }}/{{ $totalRuangan }}</span>
                            </div>
                        </div>

                        <div class="group p-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl border border-amber-100 hover:from-amber-100 hover:to-orange-100 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Booking Bulan Ini</p>
                                        <p class="text-xs text-gray-500">{{ $bookingBulanIni }} booking baru</p>
                                    </div>
                                </div>
                                <span class="text-xl font-bold bg-gradient-to-r from-amber-500 to-orange-500 bg-clip-text text-transparent">{{ $bookingBulanIni }}</span>
                            </div>
                        </div>

                        <div class="group p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl border border-purple-100 hover:from-purple-100 hover:to-pink-100 transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Pending Approval</p>
                                        <p class="text-xs text-gray-500">{{ $bookingStats['pending'] }} menunggu persetujuan</p>
                                    </div>
                                </div>
                                <span class="text-xl font-bold bg-gradient-to-r from-purple-500 to-pink-500 bg-clip-text text-transparent">{{ $bookingStats['pending'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities with Real-time Feed -->
                <div class="xl:col-span-2">
                    <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl h-full flex flex-col">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                                Recent Booking Activities
                            </h3>
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                <span class="text-xs text-gray-500">{{ $recentBookings->count() }} activities</span>
                            </div>
                        </div>
                        <div class="space-y-4 flex-1 overflow-y-auto max-h-80">
                            @forelse($recentBookings as $booking)
                            <div class="group flex items-center space-x-4 p-3 hover:bg-gradient-to-r 
                                @if($booking->status == 'approved') hover:from-emerald-50 hover:to-teal-50
                                @elseif($booking->status == 'pending') hover:from-amber-50 hover:to-orange-50
                                @else hover:from-red-50 hover:to-rose-50
                                @endif rounded-xl transition-all duration-200">
                                <div class="w-10 h-10 bg-gradient-to-r 
                                    @if($booking->status == 'approved') from-emerald-500 to-teal-500
                                    @elseif($booking->status == 'pending') from-amber-500 to-orange-500
                                    @else from-red-500 to-rose-500
                                    @endif rounded-xl flex items-center justify-center flex-shrink-0">
                                    @if($booking->status == 'approved')
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    @elseif($booking->status == 'pending')
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    @else
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 text-sm">
                                        @if($booking->status == 'approved') Booking Approved
                                        @elseif($booking->status == 'pending') New Booking Request
                                        @else Booking Rejected
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $booking->user->name }} - {{ $booking->ruang->nama_ruangan }}</p>
                                    <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($booking->tanggal)->format('d M Y') }} | {{ \Carbon\Carbon::parse($booking->jam_mulai)->format('H:i') }}</p>
                                </div>
                                <div class="text-xs text-gray-400 whitespace-nowrap">{{ $booking->created_at->diffForHumans() }}</div>
                            </div>
                            @empty
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <p class="text-gray-500 font-medium">No recent activities</p>
                                <p class="text-xs text-gray-400 mt-1">Booking activities will appear here</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern Building Status Table -->
            <div class="backdrop-blur-md bg-white/80 rounded-2xl p-6 border border-white/20 shadow-xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                        Building Status Overview
                    </h3>
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-500">{{ $gedungPopuler->count() }} buildings total</div>
                        <a href="{{ route('superadmin.gedung.index') }}" class="px-4 py-2 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white text-sm font-medium rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                            Manage Buildings
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Gedung</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Ruangan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Booking Hari Ini</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ruangan Aktif</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Popularitas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($gedungPopuler as $index => $gedung)
                            @php
                                $ruanganAktifGedung = $gedung->ruangs->where('status', 'aktif')->count();
                                $bookingHariIniGedung = \App\Models\Booking::whereHas('ruang', function($query) use ($gedung) {
                                    $query->where('gedung_id', $gedung->id);
                                })->whereDate('tanggal', \Carbon\Carbon::today())->count();
                                $totalBookingsGedung = \App\Models\Booking::whereHas('ruang', function($query) use ($gedung) {
                                    $query->where('gedung_id', $gedung->id);
                                })->count();
                                $utilisasi = $gedung->ruangs_count > 0 ? round(($bookingHariIniGedung / $gedung->ruangs_count) * 100) : 0;
                                $gradients = [
                                    'from-blue-500 to-cyan-500',
                                    'from-emerald-500 to-teal-500', 
                                    'from-amber-500 to-orange-500',
                                    'from-purple-500 to-pink-500',
                                    'from-red-500 to-rose-500'
                                ];
                                $hoverGradients = [
                                    'hover:from-blue-50/50 hover:to-cyan-50/50',
                                    'hover:from-emerald-50/50 hover:to-teal-50/50',
                                    'hover:from-amber-50/50 hover:to-orange-50/50', 
                                    'hover:from-purple-50/50 hover:to-pink-50/50',
                                    'hover:from-red-50/50 hover:to-rose-50/50'
                                ];
                                $gradient = $gradients[$index % count($gradients)];
                                $hoverGradient = $hoverGradients[$index % count($hoverGradients)];
                            @endphp
                            <tr class="hover:bg-gradient-to-r {{ $hoverGradient }} transition-all duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-r {{ $gradient }} rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                                                <path fill-rule="evenodd" d="M3 8a2 2 0 012-2v9a2 2 0 104 0V8a2 2 0 012-2h2a2 2 0 012 2v9a2 2 0 104 0V8a2 2 0 012-2 2 2 0 100-4H5a2 2 0 00-2 2z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <span class="font-semibold text-gray-900">{{ $gedung->nama_gedung }}</span>
                                            <p class="text-xs text-gray-500">Building {{ $index + 1 }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-2xl font-bold text-gray-900">{{ $gedung->ruangs_count }}</span>
                                    <p class="text-xs text-gray-500">{{ $ruanganAktifGedung }} aktif</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                        @if($bookingHariIniGedung > 5) bg-red-100 text-red-800
                                        @elseif($bookingHariIniGedung > 2) bg-amber-100 text-amber-800
                                        @elseif($bookingHariIniGedung > 0) bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ $bookingHariIniGedung }} booking{{ $bookingHariIniGedung !== 1 ? 's' : '' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                        @if($ruanganAktifGedung == $gedung->ruangs_count) bg-green-100 text-green-800
                                        @elseif($ruanganAktifGedung > 0) bg-amber-100 text-amber-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ $ruanganAktifGedung }}/{{ $gedung->ruangs_count }} ruangan
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-full bg-gray-200 rounded-full h-2 mr-3">
                                            <div class="bg-gradient-to-r {{ $gradient }} h-2 rounded-full" style="width: {{ min($utilisasi, 100) }}%"></div>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-700">{{ $utilisasi }}%</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">{{ $totalBookingsGedung }} total bookings</p>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center">
                                    <div class="text-gray-500">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                        <p class="text-sm font-medium">No buildings found</p>
                                        <p class="text-xs text-gray-400 mt-1">Create your first building to get started</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Summary Statistics Footer -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="text-center p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl">
                            <div class="text-2xl font-bold text-blue-600">{{ $totalGedung }}</div>
                            <div class="text-sm text-gray-600">Total Buildings</div>
                        </div>
                        <div class="text-center p-4 bg-gradient-to-r from-emerald-50 to-teal-50 rounded-xl">
                            <div class="text-2xl font-bold text-emerald-600">{{ $totalRuangan }}</div>
                            <div class="text-sm text-gray-600">Total Rooms</div>
                        </div>
                        <div class="text-center p-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl">
                            <div class="text-2xl font-bold text-amber-600">{{ $ruanganAktif }}</div>
                            <div class="text-sm text-gray-600">Active Rooms</div>
                        </div>
                        <div class="text-center p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl">
                            <div class="text-2xl font-bold text-purple-600">{{ $bookingStats['pending'] }}</div>
                            <div class="text-sm text-gray-600">Pending Approvals</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
