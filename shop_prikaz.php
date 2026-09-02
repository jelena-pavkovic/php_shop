<?php
function prikaziProizvodePoKategoriji($pdo, $kategorijaID, $naslov, $anchorID)
{
    echo '<h4 id="' . htmlspecialchars($anchorID) . '" class="mt-5">' . htmlspecialchars($naslov) . '</h4>';
    echo '<div class="row">';

    $sql = "SELECT 
                p.proizvodID, p.naziv, p.imgURL, p.cena, p.stanje,
                a.postotak,
                CASE 
                    WHEN a.proizvodID IS NOT NULL OR a.kategorijaID = p.kategorijaID THEN 1
                    ELSE 0 
                END AS ima_akciju
            FROM proizvodi p
            LEFT JOIN akcije a 
                ON (a.proizvodID = p.proizvodID OR a.kategorijaID = p.kategorijaID)
                AND NOW() BETWEEN a.start_at AND a.end_at
            WHERE p.kategorijaID = :kategorijaID";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['kategorijaID' => $kategorijaID]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($result) > 0) {
        foreach ($result as $row) {
            $discounted = $row['ima_akciju'] && $row['postotak'];
            $cenaStara = $row['cena'];
            $cenaNova = $discounted ? $cenaStara * (1 - $row['postotak'] / 100) : $cenaStara;

            echo '<div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 shadow">
                        <img src="' . htmlspecialchars($row['imgURL']) . '" class="card-img-top" style="width: 100%; height: 250px; object-fit: cover;" alt="' . htmlspecialchars($row['naziv']) . '">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($row['naziv']);
            if ($discounted) {
                echo ' <span class="badge bg-danger">Sale</span>';
            }
            echo '</h5>';

            if ($discounted) {
                echo '<p class="card-text"><del>' . number_format($cenaStara, 2) . ' RSD</del> 
                      <strong class="text-danger">' . number_format($cenaNova, 2) . ' RSD</strong></p>';
            } else {
                echo '<p class="card-text">' . number_format($cenaStara, 2) . ' RSD</p>';
            }

            echo '<p class="card-text">Stock: ' . ($row['stanje'] > 0 ? 'In stock (' . htmlspecialchars($row['stanje']) . ')' : 'Out of stock') . '</p>';

            echo '<button type="button" class="btn btn-secondary add-to-cart-btn" 
                    data-bs-toggle="modal" 
                    data-bs-target="#addToCartModal" 
                    data-proizvod-id="' . $row['proizvodID'] . '" 
                    data-cena="' . $cenaNova . '" 
                    data-stanje="' . $row['stanje'] . '" ' . 
                    ($row['stanje'] <= 0 ? 'disabled' : '') . '>
                    ' . ($row['stanje'] <= 0 ? 'Out of stock' : 'Add to Cart') . '
                  </button>';

            echo '</div></div></div>';
        }
    } else {
        echo "<div class='col-12'><p>Trenutno nema proizvoda u ovoj kategoriji.</p></div>";
    }

    echo '</div>';
}
?>