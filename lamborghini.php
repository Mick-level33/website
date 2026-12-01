<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
include "includes/nav.php";
?>

    <section class="brand-intro">
        <img src="html.index/images/lamborghini-logo.png" alt="Lamborghini logo">
        <h1>LAMBORGHINI</h1>
        <p>Experience the extraordinary world of Lamborghini. Discover our exclusive collection of Italian supercars,
            where breathtaking performance meets iconic design.</p>
    </section>

    <section class="lamborghini-collection">
        <h2>OUR LAMBORGHINI COLLECTION</h2>

        <div class="lamborghini-grid">
            <div class="lamborghini-card">
                <img src="html.index/images/revuelto.webp" alt="Lamborghini Revuelto">
                <h3>Lamborghini Revuelto</h3>
                <p>€650.000</p>
                <a href="details/lamborghini-details/revuelto.html">View Details</a>
            </div>
            <div class="lamborghini-card">
                <img src="html.index/images/huracan.webp" alt="Lamborghini Huracán STO">
                <h3>Lamborghini Huracán STO</h3>
                <p>€350.000</p>
                <a href="details/lamborghini-details/huracan.html">View Details</a>
            </div>
        </div>

        <div class="lamborghini-grid">
            <div class="lamborghini-card">
                <img src="html.index/images/urus.webp" Lamborghini Urus Performante">
                <h3>Lamborghini Urus Performante</h3>
                <p>€300.000</p>
                <a href="details/lamborghini-details/urus.html">View Details</a>
            </div>
            <div class="lamborghini-card">
                <img src="html.index/images/aventador.webp" alt="Aventador SVJ">
                <h3>Lamborghini Aventador SVJ</h3>
                <p>€750.000</p>
                <a href="details/lamborghini-details/aventador.html">View Details</a>
            </div>
        </div>

        <div class="lamborghini-grid">
            <div class="lamborghini-card">
                <img src="html.index/images/centenario.webp" alt="Centenario">
                <h3>Lamborghini Centenario</h3>
                <p>€2.500.000</p>
                <a href="details/lamborghini-details/centenario.html">View Details</a>
            </div>
            <div class="lamborghini-card">
                <img src="html.index/images/sian.webp" alt="Lamborghini Sián FKP 37">
                <h3>Lamborghini Sián FKP 37</h3>
                <p>€3.000.000</p>
                <a href="details/lamborghini-details/sian.html">View Details</a>
            </div>
        </div>
    </section>
    <section class="lamborghini-about">
        <h2>ABOUT LAMBORGHINI</h2>

        <p>
            Founded in 1963 by Ferruccio Lamborghini,
            Automobili Lamborghini has become one of the
            world's most iconic supercar manufacturers.
            Known for its bold designs, powerful engines
            and Italian craftsmanship, Lamborghini continues
            to push the boundaries of automotive performance.
        </p>
    </section>
    
    <?php
    include "includes/footer.php";
    ?>