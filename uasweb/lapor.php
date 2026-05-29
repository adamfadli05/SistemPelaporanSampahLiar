<?php
session_start();
require 'koneksi.php';

// Pastikan user sudah login sebelum bisa melapor
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu untuk melapor!'); window.location='login.php';</script>";
    exit;
}

$is_logged_in = true;
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Lapor - Sistem Pelaporan Sampah Liar</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body { font-family: 'Public Sans', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .step-hidden { display: none; }
    </style>
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: "#00652c", "surface": "#f8f9ff" } } } }
    </script>
</head>
<body class="bg-surface text-gray-900 min-h-screen flex flex-col">

    <header class="bg-white border-b border-gray-200 fixed top-0 left-0 w-full z-50">
        <div class="flex justify-between items-center w-full px-6 md:px-12 h-16 max-w-7xl mx-auto">
            <div class="text-xl font-bold text-primary">Sistem Pelaporan Sampah Liar</div>
            <nav class="hidden md:flex items-center gap-8">
                <a class="<?= ($page == 'index.php') ? 'text-primary border-b-2 border-primary pb-1 font-semibold' : 'text-gray-500 font-semibold hover:text-primary' ?>" href="index.php">Beranda</a>
                <a class="<?= ($page == 'lapor.php') ? 'text-primary border-b-2 border-primary pb-1 font-semibold' : 'text-gray-500 font-semibold hover:text-primary' ?>" href="lapor.php">Lapor</a>
                <a class="<?= ($page == 'riwayat.php') ? 'text-primary border-b-2 border-primary pb-1 font-semibold' : 'text-gray-500 font-semibold hover:text-primary' ?>" href="riwayat.php">Riwayat</a>
            </nav>
            <div class="flex items-center gap-4">
                <a href="logout.php" class="bg-red-600 text-white px-6 py-2 rounded-full font-semibold hover:opacity-90 transition-all">Keluar</a>
            </div>
        </div>
    </header>

    <main class="pt-28 flex-grow flex flex-col items-center px-4 pb-48">
        <div class="w-full max-w-2xl mx-auto mb-12">
            <div class="flex items-center justify-between relative">
                <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-0.5 bg-gray-200 -z-10"></div>
                <div class="absolute left-0 top-1/2 transform -translate-y-1/2 h-0.5 bg-primary transition-all duration-300 -z-10" id="progress-bar" style="width: 0%;"></div>

                <div class="flex flex-col items-center relative bg-surface px-2">
                    <div id="circle-1" class="w-10 h-10 rounded-full flex items-center justify-center font-bold bg-primary text-white ring-4 ring-surface transition-colors">1</div>
                    <span class="text-xs font-bold mt-2 text-primary" id="text-1">Foto</span>
                </div>
                <div class="flex flex-col items-center relative bg-surface px-2">
                    <div id="circle-2" class="w-10 h-10 rounded-full flex items-center justify-center font-bold bg-gray-200 text-gray-500 ring-4 ring-surface transition-colors">2</div>
                    <span class="text-xs font-bold mt-2 text-gray-500" id="text-2">Lokasi</span>
                </div>
                <div class="flex flex-col items-center relative bg-surface px-2">
                    <div id="circle-3" class="w-10 h-10 rounded-full flex items-center justify-center font-bold bg-gray-200 text-gray-500 ring-4 ring-surface transition-colors">3</div>
                    <span class="text-xs font-bold mt-2 text-gray-500" id="text-3">Detail</span>
                </div>
            </div>
        </div>

        <form id="laporForm" action="proses_lapor.php" method="POST" enctype="multipart/form-data" class="w-full max-w-2xl bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex-grow">
            
            <div id="step-1" class="text-center">
                <h2 class="text-2xl font-bold mb-2">Ambil Foto Sampah</h2>
                <p class="text-gray-500 mb-8">Pastikan tumpukan sampah terlihat jelas untuk memudahkan petugas.</p>
                
                <div class="relative w-full h-64 border-2 border-dashed border-gray-300 rounded-2xl flex flex-col items-center justify-center hover:border-primary hover:bg-gray-50 transition-colors cursor-pointer" onclick="document.getElementById('fotoUpload').click()">
                    <span class="material-symbols-outlined text-5xl text-primary mb-2">add_a_photo</span>
                    <p class="font-semibold text-gray-700">Klik untuk ambil foto atau upload</p>
                    <p class="text-xs text-gray-400 mt-1">Maksimal file 5MB (JPG, PNG)</p>
                    <input type="file" id="fotoUpload" name="foto" accept="image/*" capture="environment" class="hidden" onchange="previewImage(event)">
                    <img id="imagePreview" class="absolute inset-0 w-full h-full object-cover rounded-2xl hidden" alt="Preview Foto">
                </div>
            </div>

            <div id="step-2" class="text-center step-hidden">
                <h2 class="text-2xl font-bold mb-2">Kunci Lokasi Anda</h2>
                <p class="text-gray-500 mb-8">Sistem membutuhkan koordinat GPS untuk mendeteksi lokasi sampah.</p>
                
                <div class="bg-gray-50 p-8 rounded-2xl border border-gray-200 flex flex-col items-center">
                    <span class="material-symbols-outlined text-6xl text-blue-500 mb-4 animate-bounce">pin_drop</span>
                    <button type="button" onclick="getGPS()" class="bg-blue-600 text-white px-8 py-3 rounded-full font-bold shadow hover:bg-blue-700 transition-all mb-4">
                        Deteksi Lokasi GPS
                    </button>
                    <p id="gps-status" class="text-sm font-semibold text-gray-500">Belum ada lokasi yang terdeteksi</p>
                    
                    <div class="flex gap-4 w-full mt-6">
                       <input type="text" id="lat" name="latitude" placeholder="Latitude" class="w-1/2 bg-white border border-gray-300 rounded-lg p-3 text-center text-sm" readonly>
                       <input type="text" id="lng" name="longitude" placeholder="Longitude" class="w-1/2 bg-white border border-gray-300 rounded-lg p-3 text-center text-sm" readonly>
                    </div>

                    <div class="w-full mt-4 space-y-3 text-left">
                        <div>
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Desa / Kelurahan</label>
                            <input type="text" id="desa" name="desa" placeholder="Otomatis terisi setelah deteksi GPS" class="w-full bg-gray-100 border border-gray-300 rounded-xl p-3 text-sm focus:outline-none" readonly>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Kecamatan</label>
                            <input type="text" id="kecamatan" name="kecamatan" placeholder="Otomatis terisi setelah deteksi GPS" class="w-full bg-gray-100 border border-gray-300 rounded-xl p-3 text-sm focus:outline-none" readonly>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Kabupaten / Kota</label>
                            <input type="text" id="kabupaten" name="kabupaten" placeholder="Otomatis terisi setelah deteksi GPS" class="w-full bg-gray-100 border border-gray-300 rounded-xl p-3 text-sm focus:outline-none" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <div id="step-3" class="step-hidden">
                <h2 class="text-2xl font-bold mb-2 text-center">Tambahkan Detail</h2>
                <p class="text-gray-500 mb-8 text-center">Berikan deskripsi singkat mengenai kondisi di lapangan.</p>
                
                <div class="space-y-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Deskripsi Lengkap <span class="text-red-500">*</span></label>
                        <textarea name="deskripsi" id="desc" rows="5" class="w-full bg-gray-50 border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-primary focus:border-primary outline-none resize-none" placeholder="Contoh: Ada tumpukan sampah plastik dan limbah rumah tangga..."></textarea>
                    </div>
                </div>
            </div>
        </form>
    </main>

    <div class="fixed bottom-[60px] md:bottom-0 left-0 w-full bg-white border-t border-gray-200 p-4 z-40 shadow-lg">
        <div class="max-w-2xl mx-auto flex justify-between gap-4">
            <button type="button" id="btnKembali" onclick="prevStep()" class="hidden w-1/3 py-3 md:py-4 rounded-full font-bold text-primary bg-green-50 hover:bg-green-100 transition-colors">Kembali</button>
            <button type="button" id="btnLanjut" onclick="nextStep()" class="w-full py-3 md:py-4 rounded-full font-bold text-white bg-primary shadow-lg hover:bg-green-800 transition-all">Lanjut</button>
            <button type="button" onclick="submitLaporan()" id="btnKirim" class="hidden w-full py-3 md:py-4 rounded-full font-bold text-white bg-primary shadow-lg hover:bg-green-800 transition-all">Kirim Laporan</button>
        </div>
    </div>

    <nav class="fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-4 py-3 md:hidden bg-white shadow-[0_-4px_12px_rgba(0,0,0,0.05)] border-t border-gray-200">
        <a class="flex flex-col items-center justify-center <?= ($page == 'index.php') ? 'text-primary' : 'text-gray-500' ?>" href="index.php">
            <span class="material-symbols-outlined">home</span><span class="text-xs">Beranda</span>
        </a>
        <a class="flex flex-col items-center justify-center <?= ($page == 'lapor.php') ? 'text-primary' : 'text-gray-500' ?>" href="lapor.php">
            <span class="material-symbols-outlined">add_a_photo</span><span class="text-xs">Lapor</span>
        </a>
        <a class="flex flex-col items-center justify-center <?= ($page == 'riwayat.php') ? 'text-primary' : 'text-gray-500' ?>" href="riwayat.php">
            <span class="material-symbols-outlined">history</span><span class="text-xs">Riwayat</span>
        </a>
    </nav>

    <script>
        let currentStep = 1;
        const totalSteps = 3;

        function updateUI() {
            for (let i = 1; i <= totalSteps; i++) {
                document.getElementById(`step-${i}`).classList.add('step-hidden');
                let circle = document.getElementById(`circle-${i}`);
                let text = document.getElementById(`text-${i}`);
                
                if (i < currentStep) {
                    circle.className = "w-10 h-10 rounded-full flex items-center justify-center font-bold bg-primary text-white ring-4 ring-surface transition-colors";
                    circle.innerHTML = "<span class='material-symbols-outlined text-sm'>check</span>";
                    text.className = "text-xs font-bold mt-2 text-primary";
                } else if (i === currentStep) {
                    circle.className = "w-10 h-10 rounded-full flex items-center justify-center font-bold bg-primary text-white ring-4 ring-surface transition-colors";
                    circle.innerHTML = i;
                    text.className = "text-xs font-bold mt-2 text-primary";
                } else {
                    circle.className = "w-10 h-10 rounded-full flex items-center justify-center font-bold bg-gray-200 text-gray-500 ring-4 ring-surface transition-colors";
                    circle.innerHTML = i;
                    text.className = "text-xs font-bold mt-2 text-gray-500";
                }
            }
            document.getElementById(`step-${currentStep}`).classList.remove('step-hidden');
            const progress = ((currentStep - 1) / (totalSteps - 1)) * 100;
            document.getElementById('progress-bar').style.width = `${progress}%`;

            const btnKembali = document.getElementById('btnKembali');
            const btnLanjut = document.getElementById('btnLanjut');
            const btnKirim = document.getElementById('btnKirim');

            if (currentStep === 1) {
                btnKembali.classList.add('hidden'); btnLanjut.classList.remove('hidden'); btnLanjut.classList.add('w-full'); btnKirim.classList.add('hidden');
            } else if (currentStep === totalSteps) {
                btnKembali.classList.remove('hidden'); btnLanjut.classList.add('hidden'); btnKirim.classList.remove('hidden');
            } else {
                btnKembali.classList.remove('hidden'); btnLanjut.classList.remove('hidden'); btnLanjut.classList.remove('w-full'); btnLanjut.classList.add('w-2/3'); btnKirim.classList.add('hidden');
            }
        }

        function nextStep() {
            if (currentStep === 1) {
                if (document.getElementById('fotoUpload').files.length === 0) {
                    alert("Silakan unggah foto terlebih dahulu!"); return;
                }
            }
            if (currentStep === 2) {
                if (document.getElementById('lat').value === "" || document.getElementById('desa').value === "") {
                    alert("Harap tunggu sampai lokasi GPS dan nama wilayah berhasil dimuat!"); return;
                }
            }
            if (currentStep < totalSteps) { currentStep++; updateUI(); }
        }

        function prevStep() { if (currentStep > 1) { currentStep--; updateUI(); } }

        function submitLaporan() {
            if (document.getElementById('desc').value.trim() === "") {
                alert("Deskripsi tidak boleh kosong!"); return;
            }
            document.getElementById('laporForm').submit();
        }

        function previewImage(event) {
            const preview = document.getElementById('imagePreview');
            const file = event.target.files[0];
            const reader = new FileReader();
            reader.onload = function(e) { preview.src = e.target.result; preview.classList.remove('hidden'); }
            if(file) { reader.readAsDataURL(file); }
        }

        function getGPS() {
            const status = document.getElementById('gps-status');
            status.innerHTML = "Mencari koordinat GPS Anda...";
            status.className = "text-sm font-bold text-blue-600 mt-2";
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    document.getElementById('lat').value = lat;
                    document.getElementById('lng').value = lng;
                    
                    status.innerHTML = "📍 Koordinat terkunci. Membaca nama wilayah...";
                    
                    // REVERSE GEOCODING VIA OPENSTREETMAP API
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`)
                        .then(response => response.json())
                        .then(data => {
                            const addr = data.address;
                            
                            // Ambil nama Desa/Kelurahan
                            const desa = addr.village || addr.suburb || addr.neighbourhood || addr.municipality || addr.hamlet || "-";
                            // Ambil nama Kecamatan
                            const kecamatan = addr.district || addr.city_district || addr.subdistrict || "-";
                            // Ambil nama Kabupaten/Kota
                            const kabupaten = addr.city || addr.regency || addr.county || "-";
                            
                            document.getElementById('desa').value = desa;
                            document.getElementById('kecamatan').value = kecamatan;
                            document.getElementById('kabupaten').value = kabupaten;
                            
                            status.innerHTML = "✅ Lokasi & Nama Wilayah Berhasil Dikunci!";
                            status.className = "text-sm font-bold text-green-600 mt-2";
                        })
                        .catch(err => {
                            status.innerHTML = "⚠ Koordinat dapat, namun gagal memuat nama wilayah (Pastikan internet aktif).";
                            status.className = "text-sm font-bold text-yellow-600 mt-2";
                        });

                }, function(error) {
                    status.innerHTML = "❌ Gagal mengunci lokasi. Pastikan GPS HP Anda aktif.";
                    status.className = "text-sm font-bold text-red-600 mt-2";
                });
            } else { status.innerHTML = "Browser Anda tidak mendukung fitur ini."; }
        }
    </script>
</body>
</html>