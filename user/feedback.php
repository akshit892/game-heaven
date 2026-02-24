<?php 
include 'includes/config.php';
include 'includes/header.php';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nm = $_POST['name'];
    $em = $_POST['email'];
    $me = $_POST['message'];

    $ins = "INSERT INTO feedback (name, email, message) VALUES ('$nm', '$em', '$me')";
    $q = mysqli_query($con, $ins);

    if ($q) {
        echo "<script>alert('Successfully submitted'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
    }
}
?>

<main>
    <section class="feedback-section">
        <div class="feedback-container">
            <h2>Feedback</h2>
            <form method="post" class="feedback-form">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
                
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
                
                <label for="message">Your Feedback</label>
                <textarea id="message" name="message" rows="5" required></textarea>
                
                <button type="submit" name="submit" class="btn">Submit Feedback</button>
            </form>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
