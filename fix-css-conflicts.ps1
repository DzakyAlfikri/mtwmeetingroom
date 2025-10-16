# Script untuk memperbaiki CSS conflicts
$files = @(
    "resources\views\superadmin\ruang\create.blade.php",
    "resources\views\superadmin\ruang\edit.blade.php"
)

foreach ($file in $files) {
    if (Test-Path $file) {
        Write-Host "Memperbaiki: $file"
        
        # Baca content file
        $content = Get-Content $file -Raw
        
        # Ganti pattern CSS conflict
        $content = $content -replace 'border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error\(''(\w+)''\) border-red-500 @enderror', 'rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 border {{ $errors->has(''$1'') ? ''border-red-500'' : ''border-gray-300''}}'
        
        # Tulis kembali ke file
        $content | Set-Content $file -NoNewline
        
        Write-Host "✓ Selesai: $file"
    } else {
        Write-Host "✗ File tidak ditemukan: $file"
    }
}

Write-Host "Script selesai!"
