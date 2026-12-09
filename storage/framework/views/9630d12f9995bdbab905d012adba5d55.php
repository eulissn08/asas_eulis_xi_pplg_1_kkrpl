
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">

        <div class="card shadow p-4 border-0 rounded-4" style="width: 25rem;">

            <div class="card-body">

                <h3 class="text-center mb-2">LOGIN</h3>

                <p class="text-center text-muted mb-4">
                    Silakan masuk ke akun Anda
                </p>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('proses_login')); ?>">

                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email"
                            value="<?php echo e(old('email')); ?>"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Masuk
                    </button>

                </form>

                <p class="text-center text-muted mt-4 mb-0 small">
                    Silakan gunakan akun yang sudah terdaftar.
                </p>

            </div>
        </div>

    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\project-ujianeulis-laravel13\resources\views/login.blade.php ENDPATH**/ ?>