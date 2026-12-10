<?php
include "includes/db.php";

$id = (int) ($_GET['id'] ?? 0);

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
    <title>VELOR | Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "includes/nav.php"; ?>

<section class="checkout-title">
    <h1>COMPLETE YOUR ORDER</h1>
    <p>One step closer to your dream car.</p>
</section>

<form action="bevestiging.php" method="POST" class="checkout">

    <div class="customer-details">

        <h2>Personal Information</h2>

        <div class="input-row">
            <div class="input-group">
                <label>First name</label>
                <input type="text" name="firstname" required>
            </div>

            <div class="input-group">
                <label>Last name</label>
                <input type="text" name="lastname" required>
            </div>
        </div>

        <label>Email address</label>
        <input type="email" name="email" required>

        <label>Phone number</label>
        <input type="tel" name="phone" required>

        <h2>Delivery Information</h2>

        <label>Street and house number</label>
        <input type="text" name="address" required>

        <div class="input-row">
            <div class="input-group">
                <label>Postal code</label>
                <input type="text" name="postalcode" required>
            </div>

            <div class="input-group">
                <label>City</label>
                <input type="text" name="city" required>
            </div>
        </div>

        <label>Country</label>

        <select name="country" required>
            <option value="">Select your country</option>
            <option>Netherlands</option>
            <option>Belgium</option>
            <option>Germany</option>
            <option>France</option>
            <option>United Kingdom</option>
            <option>Other</option>
        </select>

        <label>Additional information (optional)</label>
        <textarea name="message" rows="4"></textarea>

    </div>

    <div class="order-summary">

        <h2>Order Summary</h2>

        <img src="/html.index/images/<?php echo htmlspecialchars($product['afbeelding']); ?>" 
             alt="Selected vehicle">

        <h3><?php echo htmlspecialchars($product['naam']); ?></h3>

        <div class="price-row">
            <span>Vehicle price</span>
            <span>
                €<?php echo number_format($product['prijs'], 0, ',', '.'); ?>
            </span>
        </div>

        <div class="price-row">
            <span>Delivery</span>
            <span>Included</span>
        </div>

        <div class="total">
            <span>Total amount</span>
            <h2>€<?php echo number_format($product['prijs'], 0, ',', '.'); ?></h2>
        </div>

        <h2>Payment Method</h2>

        <select name="payment" required>
            <option value="">Select payment method</option>
            <option>Bank transfer</option>
            <option>Credit card</option>
            <option>Pay at dealership</option>
        </select>

        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <label class="terms">
            <input type="checkbox" required>
            I understand this is a demonstration order.
        </label>

        <button type="submit">PLACE ORDER</button>

        <p class="secure">Demo checkout — No actual payment</p>

    </div>

</form>

<?php include "includes/footer.php"; ?>


</body>
</html>