<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="style/formStyle.css" rel="stylesheet">
</head>

<body>
    <?php
    $poruka = "";
    if (isset($_GET['register'])) {
        if ($_GET['register'] == 1) {
            $poruka = "Vas nalog je registrovan.";
        }
    }

    $greska = "";
    if (isset($_GET['error'])) {
        if ($_GET['error'] == 1) {
            $greska = "Niste uneli parametre";
        }
        if ($_GET['error'] == 2) {
            $greska = "Pogresna sifra ili nepostojeci korisnik";
        }
    }
    ?>

    <div class="container">
        <div class="main-container">
            <h2 class="text-center mb-4">Log in</h2>
            <form action="check_user.php" method="post">
                <div class="row mb-3">
                    <div class="col">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control"
                            placeholder="Enter your username" required>
                    </div>
                    <div class="col">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Enter your password" required>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <?php if (!empty($poruka)): ?>
                        <div class="alert alert-success"><?php echo $poruka; ?></div>
                    <?php endif; ?>

                    <?php if (!empty($greska)): ?>
                        <div class="alert alert-danger"><?php echo $greska; ?></div>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary w-25 mb-3">Log in</button><br>
                    <a href="register.php">Don't have an account? Register here</a>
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