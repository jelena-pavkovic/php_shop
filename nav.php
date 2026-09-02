<?php
function prikaziNav()
{
    echo '
        <nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">
            <div class="container-fluid">
                <a class="navbar-brand logo" href="user.php">Kancelarijiski materijal</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="user.php">Home</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Shop
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="shop.php#pisaci-pribor">Stationery</a></li>
                                <li><a class="dropdown-item" href="shop.php#pribor-za-sto">Office supply</a></li>
                                <li><a class="dropdown-item" href="shop.php#registratori-arhiviranje">Registrars and archiving</a></li>
                            </ul>
                        </li>';

    if (isset($_SESSION['tip']) && $_SESSION['tip'] === 'A') {
        echo '
                        <li class="nav-item">
                            <a class="nav-link" href="admin.php">Admin</a>
                        </li>';
    }

    echo '
                    </ul>
                    <a href="cart.php" class="btn btn-secondary me-2" role="button" aria-pressed="true"><i class="bi bi-bag-fill"></i></a>
                    <a href="signOut.php" role="button" class="btn btn-secondary">Sign out</a>
                </div>
            </div>
        </nav>
    ';
}
?>