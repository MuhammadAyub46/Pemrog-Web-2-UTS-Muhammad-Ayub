<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-4">

            <div class="card">

                <div class="card-header">
                    <h3>Login</h3>
                </div>

                <div class="card-body">

                    <?php if(session('error')): ?>

                        <div class="alert alert-danger">
                            <?php echo e(session('error')); ?>

                        </div>

                    <?php endif; ?>

                    <form action="/login" method="POST">

                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label>Email</label>

                            <input type="email"
                                   name="email"
                                   class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Password</label>

                            <input type="password"
                                   name="password"
                                   class="form-control">
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
<?php /**PATH C:\Users\ACER\LaravelCiciWeb2\Latihan1\resources\views/auth/login.blade.php ENDPATH**/ ?>