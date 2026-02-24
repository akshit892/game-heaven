<?php include 'includes/config.php'; ?>
<?php
if(isset($_POST['submit'])) {
    $nm = $_POST['name'];
    $em = $_POST['email'];
    $me = $_POST['message'];

    $ins = "INSERT INTO contact (name, email, message) VALUES ('$nm', '$em', '$me')";
    $q = mysqli_query($con, $ins);

    if ($q) {
        echo "<script>alert('Successfully submitted')</script>";
    } else {
        echo "<script>alert('Error in submit: " . mysqli_error($con) . "')</script>";
    }

    echo "<script>window.location.href='index.php';</script>";
}
?>

<?php include 'includes/header.php'; ?>
<main>
    <section class="contact-section">
        <div class="contact-container">
            <h2>Contact Us</h2>
            <form action="#" method="post" class="contact-form">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required></textarea>
                <button type="submit" class="btn" name="submit">Send Message</button>
            </form>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?> 
