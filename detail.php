<?php
include "includes/db.php";
// Het id uit de link: detail.php?id=2 geeft 2
$id = $_GET['id'] ?? 0;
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
        <link rel="stylesheet" href="/html.index/style.css">
    </head>
    
    <body>
        <?php include "includes/nav.php"; ?>

     <section class="details">
        <div class="details-grid">
            <div class="detail-card">
                <?php echo '<img src="/html.index/images/' . htmlspecialchars($product['afbeelding']) . '" alt="' . htmlspecialchars($product['naam']) . '">'; ?>
                <p>&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                <a href="bestel.php?id=<?php echo $product['id']; ?>" class="buy-button">
    BUY NOW
</a>
            </div>
            <div class="details-text">
                <h2><?php echo $product['naam']; ?></h2>
                <p><?php echo $product['omschrijving']; ?></p>
            </div>
        </div>
    </section>

    

    <a href="index.php" class="return-link">
    &larr; return to main page
    </a>

    <?php include "includes/footer.php"; ?>
</body>

</html>