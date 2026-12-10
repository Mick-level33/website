<?php
include "includes/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit;
}

$firstname = htmlspecialchars($_POST['firstname'] ?? '');
$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Vehicle not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELOR | Order Confirmation</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #171717;
            color: #EEECE7;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .confirmation {
            background: #222;
            border: 1px solid #444;
            border-radius: 10px;
            padding: 50px;
            max-width: 650px;
            width: 100%;
            text-align: center;
        }

        .logo {
            font-size: 35px;
            letter-spacing: 8px;
            font-style: italic;
            font-weight: bold;
            color: #B8B8B8;
        }

        .check {
            font-size: 65px;
            color: #B8B8B8;
            margin: 25px;
        }

        h1 {
            letter-spacing: 3px;
        }

        p {
            color: #B8B8B8;
            line-height: 1.8;
        }

        img {
            width: 100%;
            border-radius: 5px;
            margin-top: 20px;
        }

        a {
            display: block;
            background: #B8B8B8;
            color: #171717;
            padding: 16px;
            text-decoration: none;
            font-weight: bold;
            letter-spacing: 2px;
            margin-top: 30px;
            border-radius: 4px;
        }

        a:hover {
            background: #EEECE7;
        }
    </style>
</head>

<body>

<div class="confirmation">

    <div class="logo">VELOR</div>

    <div class="check">✓</div>

    <h1>ORDER CONFIRMED</h1>

    <p>Thank you, <?php echo $firstname; ?>!</p>

    <p>Your demonstration order has been completed successfully.</p>

    <img src="/html.index/images/<?php echo htmlspecialchars($product['afbeelding']); ?>"
         alt="Ordered vehicle">

    <h2><?php echo htmlspecialchars($product['naam']); ?></h2>

    <h2>€<?php echo number_format($product['prijs'], 0, ',', '.'); ?></h2>

    <p>Welcome to the world of VELOR.</p>

    <a href="index.php">BACK TO HOME</a>

</div>

</body>
</html>