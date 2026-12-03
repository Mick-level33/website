<?php
include "includes/db.php";
// Het id uit de link: detail.php?id=2 geeft 2
$id = $_GET['id'] ?? 0;
echo "Je hebt product " . $id . " gekozen.";
// Haal het product met dit id uit de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="style.css">
    </head>
    
    <body>
        <?php include "includes/nav.php"; ?>

     <section class="details">
        <div class="details-grid">
            <div class="detail-card">
                <?php echo '<img src= "/html.index/images/' . $product['afbeelding'] . '"alt="Lamborghini Huracán STO">'; ?>
                <h3><?php echo $product['naam']; ?></h3>
                <p>&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                <a href="#">buy</a>
            </div>
            <div class="details-text">
                <h2><?php echo $product['naam']; ?></h2>
                <p><?php echo $product['omschrijving']; ?></p>
            </div>
        </div>
    </section>

    <a href="index.php">&larr; Terug naar alle sneakers</a>
</body>

</html>