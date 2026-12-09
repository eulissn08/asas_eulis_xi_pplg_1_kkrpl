

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .hero {
        flex: 1;
        background: linear-gradient(120deg, var(--teal-900), var(--teal-700));
        color: #fff; border-radius: 14px;
        padding: clamp(20px, 4vw, 64px);
        display: flex; align-items: center; justify-content: space-between; gap: 32px; flex-wrap: wrap;
    }
    .hero h1 { font-size: clamp(2rem, 4vw, 3.2rem); }
    .hero h2 { font-size: clamp(1.1rem, 2vw, 1.6rem); margin-top: 10px; max-width: 24ch; }
    .hero p  { margin-top: 10px; color: #cdeeea; max-width: 46ch; }
    .waktu { margin-top: 24px; }
    .waktu #jam { display: block; font-size: 2rem; font-weight: 800; }
    .waktu #tanggal { color: #cdeeea; }

    .logo-p { display: flex; align-items: flex-end; gap: 10px; padding-right: 6vw; }
    .logo-p .batang {
        width: 50px; height: 180px; border-radius: 14px; transform: rotate(-8deg);
        background: linear-gradient(180deg, #0a9f7f, #1f78a8);
    }
    .logo-p .bulat {
        width: 100px; height: 100px; border-radius: 50%; margin-bottom: 80px;
        background: linear-gradient(135deg, #1fa68b, #2a6fb0);
    }

    .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; }
    .stat { background: var(--teal-200); border-radius: 12px; padding: 18px 22px; display: flex; align-items: baseline; gap: 12px; }
    .stat b { font-size: 2.2rem; line-height: 1; }
    .stat span { font-weight: 600; color: var(--teal-900); }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="halaman">

    <div class="hero">
        <div>
            <h1>Dashboard</h1>
            <h2>Selamat datang di website Jurusan PPLG!</h2>
            <p>Pengembangan Perangkat Lunak dan Gim, untuk masa depan yang lebih digital.</p>

            <div class="waktu">
                <span id="jam">--:--:--</span>
                <span id="tanggal"></span>
            </div>
        </div>

        <div class="logo-p">
            <span class="batang"></span>
            <span class="bulat"></span>
        </div>
    </div>

    <div class="stats">
        <div class="stat"><b><?php echo e($jumlahGuru); ?></b><span>Guru</span></div>
        <div class="stat"><b><?php echo e($jumlahMapel); ?></b><span>Mata Pelajaran</span></div>
        <div class="stat"><b><?php echo e($jumlahSiswa); ?></b><span>Siswa</span></div>
    </div>

</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function perbaruiWaktu() {
        const sekarang = new Date();
        document.getElementById('jam').textContent =
            sekarang.toLocaleTimeString('id-ID', { hour12: false }).replace(/\./g, ':');
        document.getElementById('tanggal').textContent =
            sekarang.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    }
    perbaruiWaktu();
    setInterval(perbaruiWaktu, 1000);
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-ujianeulis-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>