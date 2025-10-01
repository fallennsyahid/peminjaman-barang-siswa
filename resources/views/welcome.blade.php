<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Landing Page - Daftar Siswa Razza</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  /* Floating Particle Animation */
  .particle {
      position: absolute;
      border-radius: 50%;
      opacity: 0.6;
      animation: float 8s ease-in-out infinite;
  }

  @keyframes float {
      0%, 100% { transform: translateY(0px) translateX(0px); opacity:0.6; }
      50% { transform: translateY(-40px) translateX(20px); opacity:0.9; }
  }

  /* Neon Button */
  .btn-neon {
      background: linear-gradient(90deg, #f472b6, #a78bfa);
      color: white;
      font-weight: bold;
      padding: 0.8rem 2rem;
      border-radius: 1rem;
      box-shadow: 0 0 10px #f472b6, 0 0 20px #a78bfa;
      transition: all 0.3s ease;
  }
  .btn-neon:hover {
      box-shadow: 0 0 20px #f472b6, 0 0 40px #a78bfa, 0 0 60px #f472b6;
      transform: scale(1.1);
  }
</style>
</head>
<body class="relative min-h-screen bg-gradient-to-br from-pink-200 via-pink-400 to-purple-600 overflow-x-hidden font-sans">

<!-- Particles -->
<div class="particle w-24 h-24 bg-pink-400" style="top:10%; left:15%; animation-delay: 0s;"></div>
<div class="particle w-32 h-32 bg-purple-500" style="top:60%; left:70%; animation-delay: 2s;"></div>
<div class="particle w-20 h-20 bg-pink-300" style="top:30%; left:50%; animation-delay: 4s;"></div>
<div class="particle w-28 h-28 bg-purple-400" style="top:80%; left:20%; animation-delay: 1s;"></div>
<div class="particle w-16 h-16 bg-pink-500" style="top:50%; left:10%; animation-delay: 3s;"></div>

<!-- Hero Section -->
<section class="relative z-10 flex flex-col items-center justify-center text-center min-h-screen px-6">
    <h1 class="text-6xl md:text-7xl font-extrabold text-pink-700 mb-6 animate-bounce">
        Selamat Datang!
    </h1>
    <p class="text-xl md:text-2xl text-pink-50 mb-10 max-w-3xl">
        <span class="font-bold text-white">Daftar Siswa Razza</span><br>
        Tempat mengelola data siswa dengan mudah, elegan, dan menyenangkan.
    </p>
    <div class="flex flex-col md:flex-row gap-8">
        <a href="/login" class="btn-neon">Login</a>
        <a href="/register" class="btn-neon">Register</a>
    </div>
</section>

<!-- Features Section -->
<section class="relative z-10 py-24 px-6 bg-white/10 backdrop-blur-xl">
    <div class="max-w-6xl mx-auto text-center space-y-12">
        <h2 class="text-4xl font-bold text-pink-700">Fitur Unggulan</h2>
        <div class="grid md:grid-cols-3 gap-12 text-pink-50">
            <div class="bg-pink-500/40 p-8 rounded-2xl shadow-lg hover:scale-105 transform transition-all">
                <h3 class="text-2xl font-semibold mb-3">Tambah Siswa Mudah</h3>
                <p>Input data siswa cepat, dengan tampilan form yang modern dan intuitif.</p>
            </div>
            <div class="bg-purple-500/40 p-8 rounded-2xl shadow-lg hover:scale-105 transform transition-all">
                <h3 class="text-2xl font-semibold mb-3">Lihat Detail</h3>
                <p>Lihat informasi lengkap setiap siswa dengan satu klik saja.</p>
            </div>
            <div class="bg-pink-400/40 p-8 rounded-2xl shadow-lg hover:scale-105 transform transition-all">
                <h3 class="text-2xl font-semibold mb-3">Edit & Hapus</h3>
                <p>Kelola data siswa dengan mudah: edit, hapus, atau perbarui kapan saja.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="relative z-10 py-12 text-center text-pink-50">
    <p>&copy; {{ date('Y') }} Daftar Siswa RajaPriaSikma. All rights reserved.</p>
</footer>

<!-- Particle Animation Script -->
<script>
const particles = document.querySelectorAll('.particle');
particles.forEach((p, i) => {
    const delay = i * 500;
    p.animate([
        { transform: 'translateY(0) translateX(0)' },
        { transform: 'translateY(-30px) translateX(20px)' },
        { transform: 'translateY(0) translateX(0)' }
    ], {
        duration: 6000 + i*1000,
        iterations: Infinity,
        delay: delay
    });
});
</script>
</body>
</html>
