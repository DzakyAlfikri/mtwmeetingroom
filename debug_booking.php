<?php
require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Get today's approved bookings
$bookings = App\Models\Booking::with('ruang')
    ->where('tanggal', \Carbon\Carbon::today())
    ->where('status', 'approved')
    ->get();

echo "Current time: " . \Carbon\Carbon::now()->format('H:i') . "\n";
echo "Current date: " . \Carbon\Carbon::today()->format('Y-m-d') . "\n\n";

echo "Approved bookings for today:\n";
foreach ($bookings as $booking) {
    echo "Room: " . $booking->ruang->nama_ruangan . "\n";
    echo "Time: " . $booking->jam_mulai . " - " . $booking->jam_selesai . "\n";
    echo "Status: " . $booking->status . "\n";
    echo "Raw jam_mulai type: " . gettype($booking->jam_mulai) . "\n";
    echo "Raw jam_selesai type: " . gettype($booking->jam_selesai) . "\n";
    echo "---\n";
}