<?php

// Test script to check room status logic
require 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Ruang;

echo "=== Room Status Test ===\n\n";

// Test different times
$testTimes = [
    '12:30', // Before the booking (12:45-15:00)
    '12:45', // Exactly at start
    '13:00', // During booking
    '14:59', // Just before end
    '15:00', // Exactly at end
    '15:30'  // After booking
];

$testDate = '2024-10-13';

foreach ($testTimes as $testTime) {
    echo "Testing time: {$testTime}\n";
    echo "-------------------\n";
    
    // Get all rooms with bookings for test date
    $rooms = Ruang::with(['gedung', 'bookings' => function($query) use ($testDate) {
        $query->where('tanggal', $testDate)
              ->where('status', 'approved')
              ->orderBy('jam_mulai');
    }])->get();
    
    // Process each room
    foreach ($rooms as $room) {
        $room->current_status = 'available';
        $room->current_booking = null;
        
        if ($room->bookings->count() > 0) {
            foreach ($room->bookings as $booking) {
                $jamMulai = is_object($booking->jam_mulai) 
                    ? $booking->jam_mulai->format('H:i') 
                    : $booking->jam_mulai;
                $jamSelesai = is_object($booking->jam_selesai) 
                    ? $booking->jam_selesai->format('H:i') 
                    : $booking->jam_selesai;
                
                try {
                    $bookingStart = Carbon::createFromFormat('H:i', $jamMulai);
                    $bookingEnd = Carbon::createFromFormat('H:i', $jamSelesai);
                    $currentTimeCarbon = Carbon::createFromFormat('H:i', $testTime);
                    
                    echo "  Room: {$room->nama_ruangan}\n";
                    echo "  Booking: {$jamMulai} - {$jamSelesai}\n";
                    echo "  Current >= Start: " . ($currentTimeCarbon->greaterThanOrEqualTo($bookingStart) ? 'Yes' : 'No') . "\n";
                    echo "  Current < End: " . ($currentTimeCarbon->lessThan($bookingEnd) ? 'Yes' : 'No') . "\n";
                    
                    if ($currentTimeCarbon->greaterThanOrEqualTo($bookingStart) && 
                        $currentTimeCarbon->lessThan($bookingEnd)) {
                        $room->current_status = 'in_use';
                        $room->current_booking = $booking;
                        echo "  STATUS: IN USE ✓\n";
                    } else {
                        echo "  STATUS: Available\n";
                    }
                } catch (\Exception $e) {
                    echo "  ERROR: " . $e->getMessage() . "\n";
                }
                echo "\n";
            }
        }
    }
    echo "\n";
}

echo "=== Test Complete ===\n";