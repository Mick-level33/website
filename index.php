<?php
include "includes/db.php";
// Haal alle producten uit de database
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();
?>
<?php include "includes/nav.php"; ?>

<section class="hero">
    <img src="html.index/images/hero.png" alt="CARVEX Luxury Showroom">
</section>

<!-- auto collectie -->

<section id="cars" class="collection">
    <h2>OUR COLLECTION</h2>
    <p>Discover our exclusive selection of luxury and performance cars.</p>
   <h2>Onze sneakers</h2>
<div class="brand-selection">
    <div class ="car-grid">
    <?php foreach ($producten as $product) { ?>
        <div class="car-card">
    <img src="html.index/images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam']; ?>">
    <h3><?php echo $product['naam']; ?></h3>
    <p class="prijs">&euro; <?php echo $product['prijs']; ?></p>
    <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop">Bekijk</a>
</div>
    <?php } ?>
</div>
</div>
</div>
</section>
<!-- about page -->
<section id="about" class="about">
    
    <div class="about-container"> 
    <div class="about-image">
        <img src="html.index/images/about.png" alt="VELOR luxury showroom">
    </div>
    <div class="about-text">
        <h2>ABOUT VELOR</h2>
        <p>At VELOR, we believe that driving is more than transportation. We bring together an exclusive selection of luxury and performance vehicles for those who demand excellence.</p>
    </div>
    </div>
</section>

<section id="contact" class="contact">
    <h2>CONTACT US</h2>
    <p>Have a question about our exclusive vehicles? Get in touch with our team.</p>
     <form class="contact-form">
       <label for="fullname">Full Name</label>
       <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>
       <label for="email">Email Address</label>
       <input type="email" id="email" name="email" placeholder="Enter your email address" required>
       <label for="subject">Subject</label>
       <input type="text" id="subject" name="subject" placeholder="What is your inquiry about?" required>
       <label for="message">Message</label>
       <textarea id="message" name="message" placeholder="Write your message here..." rows="6" required></textarea>
       <button type="submit">Send Message</button>
     </form>
</section>

<?php
include "includes/footer.php";
?>
