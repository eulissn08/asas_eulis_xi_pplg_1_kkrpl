

<?php $__env->startSection('title', 'About'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .avatar.abu { background: #e4e6e8; width: 150px; height: 150px; }
    .profil { display: flex; gap: 60px; align-items: center; flex-wrap: wrap; }
    .profil h2 { margin-bottom: 14px; }
    .profil dl { display: grid; grid-template-columns: max-content 1fr; gap: 8px 16px; font-size: 1.05rem; }
    .profil dt { font-weight: 700; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="halaman">
    <div class="kartu" style="flex: 1; display: flex; flex-direction: column; justify-content: center; gap: 32px;">

        <h1>About</h1>

        <div class="profil">
            <div class="avatar abu">
                <svg viewBox="0 0 24 24" fill="#fff"><circle cx="12" cy="8" r="4.5"/><path d="M3 21c0-5 4-8 9-8s9 3 9 8z"/></svg>
            </div>

            <div>
                <h2>Profil Pembuat Web</h2>
                <dl>
                    <dt>Nama</dt>    <dd>: <?php echo e($nama); ?></dd>
                    <dt>Kelas</dt>   <dd>: <?php echo e($kelas); ?></dd>
                    <dt>Jurusan</dt> <dd>: <?php echo e($jurusan); ?></dd>
                </dl>
            </div>
        </div>

        <div>
            <h2>Tentang website ini</h2>
            <p style="color: var(--muted); max-width: 70ch;">
                Website ini dibuat sebagai media informasi Jurusan Pengembangan Perangkat Lunak dan Gim (PPLG),
                berisi ringkasan jurusan dan data guru. Dibangun dengan Laravel, HTML, dan CSS.
            </p>
        </div>

    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-ujianeulis-laravel13\resources\views/about.blade.php ENDPATH**/ ?>