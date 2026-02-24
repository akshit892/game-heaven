<?php
include("config.php");
include("include/header.php");

// Join with games table to get actual prices and all payment methods
$query = "SELECT up.*, g.price as actual_price, u.username 
          FROM user_purchases up 
          LEFT JOIN games g ON up.game_id = g.id 
          LEFT JOIN user u ON up.user_id = u.id 
          ORDER BY up.purchase_date DESC";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($con));
}
?>

<style>
main.admin-main {
    padding: 40px 20px;
    min-height: calc(100vh - 120px);
}

h2 {
    text-align: center;
    color: var(--epic-accent);
    margin-bottom: 30px;
    font-size: 2.2em;
    font-weight: 800;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: var(--epic-card);
    color: var(--epic-text);
    margin: 0 auto;
    border-radius: 8px;
    overflow: hidden;
}

table th {
    padding: 15px 12px;
    text-align: center;
    font-size: 1.1rem;
    font-weight: 600;
    background: var(--epic-bg-dark);
    color: var(--epic-accent);
    border-bottom: 1px solid var(--epic-border);
}

table td {
    padding: 15px 12px;
    text-align: center;
    font-size: 1rem;
    border-bottom: 1px solid var(--epic-border);
}

table tr:nth-child(even) {
    background: var(--epic-bg-dark);
}

table tr:hover {
    background: var(--epic-bg);
}
</style>

<main class="admin-main">
    <h2>All Payments</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Game Title</th>
                <th>Price</th>
                <th>Payment Mode</th>
                <th>Purchase Date</th>
                <th>Txn ID</th>
                <th>Payment Status</th>
                <th>Method Details</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { 
            $display_price = !empty($row['actual_price']) ? $row['actual_price'] : $row['price'];
        ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['game_title']) ?></td>
                <td><?= $display_price ?></td>
                <td><?= $row['payment_mode'] ?></td>
                <td><?= $row['purchase_date'] ?></td>
                <td><?= isset($row['transaction_id']) ? htmlspecialchars($row['transaction_id']) : '-' ?></td>
                <td><?= isset($row['payment_status']) ? htmlspecialchars($row['payment_status']) : 'SUCCESS' ?></td>
                <td><?= isset($row['payment_details']) ? htmlspecialchars($row['payment_details']) : '-' ?></td>
                <td>Verified</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</main>

<?php include("include/footer.php"); ?>
