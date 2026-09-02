<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="style/formStyle.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="main-container">
            <h2 class="text-center mb-4">Sign in</h2>
            <?php
            if (isset($_GET['error'])) {
                if ($_GET['error'] == 'email') {
                    echo '<div class="alert alert-danger text-center">Neispravan format email adrese.</div>';
                }
            }
            ?>
            <form action="ins_register.php" method="POST">
                <div class="row mb-3">
                    <div class="col">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" id="username"
                            placeholder="Enter your username" required>
                    </div>
                    <div class="col">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password"
                            placeholder="Enter your password" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control" id="email"
                        pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" placeholder="name@example.com" required>
                </div>
                <div class="mb-3">
                    <label for="telefon" class="form-label">Phone</label>
                    <input type="text" name="telefon" class="form-control" id="telefon">
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary w-25">Sign in</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
</body>

</html>