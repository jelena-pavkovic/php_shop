# 🛒 Kancelarijski materijal — Online prodavnica (php_shop)

Studentski projekat: online prodavnica kancelarijskog materijala, rađena u čistom PHP-u (bez frameworka), sa MySQL/MariaDB bazom i Bootstrap 5 interfejsom. Aplikacija ima korisnički deo (prijava, katalog, korpa) i admin panel za upravljanje ponudom.

## ✨ Funkcionalnosti

**Korisnik**

- Registracija i prijava (PHP sesije)
- Pregled proizvoda po kategorijama: _Pisaći pribor_, _Pribor za sto_, _Registratori i arhiviranje_
- Dodavanje proizvoda u korpu, izmena količine, uklanjanje stavki
- Provera raspoložive količine na stanju pri dodavanju u korpu

**Administrator**

- CRUD nad proizvodima i kategorijama
- Upravljanje proizvođačima
- Upravljanje akcijama/popustima (procenat popusta, period važenja)
- Pregled i upravljanje korisnicima

## 🛠️ Tehnologije

- PHP (PDO, pripremljeni upiti / prepared statements)
- MySQL / MariaDB
- Bootstrap 5 + Bootstrap Icons
- HTML / CSS / vanilla JS

## 🗄️ Struktura baze

Baza (`shop_2023201325`) sadrži tabele: `korisnici`, `kategorije`, `proizvodi`, `proizvodjaci`, `akcije`, `narudzbine`, `stavke_narudzbine`.

> ⚠️ Napomena: `cart.php` očekuje i tabelu `korpa` koje **nema** u trenutnom `shop_2023201325.sql` dump-u — pri uvozu baze je treba dodati ručno da bi korpa radila (pogledaj sekciju ispod).

## 🚀 Pokretanje lokalno

1. Instaliraj Apache + PHP + MySQL (npr. preko XAMPP-a/Laragon-a) i postavi projekat u `htdocs`/`www`.
2. Kreiraj bazu i uvezi `shop_2023201325.sql`.
3. Kopiraj `conn.example.php` u `conn.php` i upiši svoje pristupne podatke:
   ```php
   $server = "localhost";
   $dbname = "shop_2023201325";
   $username = "shop_user";
   $password = "tvoja_lozinka";
   ```
4. Otvori `index.php` kroz lokalni server (npr. `http://localhost/php_shop/index.php`).

`conn.php` je namerno u `.gitignore` — svako ko klonira projekat pravi svoj lokalni fajl sa svojim kredencijalima.

```

## 📁 Struktura projekta

```

php*shop/
├── admin\*.php # Admin panel (proizvodi, kategorije, akcije, korisnici)
├── ins*_.php # Insert operacije
├── upd\__.php # Update operacije
├── delete\_\*.php # Delete operacije
├── shop.php # Katalog proizvoda
├── cart.php # Korpa
├── user.php # Korisnički profil
├── nav.php # Zajednička navigacija
├── style/ # CSS fajlovi
├── images/ # Slike sajta i proizvoda
├── conn.example.php # Šablon za konekciju na bazu
└── shop_2023201325.sql # SQL dump baze

```
## Autor

Jelena Pavković

## Status

Projekat je u razvoju / školski projekat.
