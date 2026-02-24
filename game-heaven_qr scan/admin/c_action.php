<?php
session_start();
include("config.php");
include 'include/header.php';

$sel = "SELECT * FROM contact";
$result = mysqli_query($con, $sel);
?>
<main>
    <section style="max-width:1200px;margin:40px auto 0 auto;">
        <h2 style="color:var(--epic-accent);text-align:center;font-size:2.5rem;margin-bottom:30px;">
            <span style="color:var(--epic-danger);">Manage</span> Contacts
        </h2>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;background:var(--epic-card);box-shadow:0 2px 16px #0002;">
                <tr style="background:var(--epic-bg-dark);color:var(--epic-accent);">
                    <th>SR. NO</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                <?php while ($row = mysqli_fetch_array($result)) { ?>
                <tr style="border-bottom:1px solid var(--epic-border);">
                    <td><?php echo $row['no']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['message']); ?></td>
                    <td>
                        <a class="btn-edit" href="c_Edit.php?no=<?php echo $row['no']; ?>">Edit</a>
                    </td>
                    <td>
                        <a class="btn-delete" href="c_Delete.php?no=<?php echo $row['no']; ?>" onclick="return confirm('Delete this contact?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </section>
</main>
<style>
    :root {
    --epic-bg: #18181c;
    --epic-bg-dark: #121212;
    --epic-card: #23232b;
    --epic-text: #fff;
    --epic-text-secondary: #b0b3c6;
    --epic-accent: #339af0;
    --epic-accent-hover: #1c7ed6;
    --epic-danger: #ff1744;
    --epic-success: #51cf66;
    --epic-border: #23232b;
}
    .btn-edit, .btn-delete {
        padding: 8px 16px;
        font-size: 1rem;
        border-radius: 4px;
        color: #fff;
        text-decoration: none;
        margin: 2px;
        display: inline-block;
        transition: background 0.2s, transform 0.2s;
        border: none;
    }
    .btn-edit {
        background: var(--epic-success);
    }
    .btn-edit:hover {
        background: #38d9a9;
        transform: scale(1.05);
    }
    .btn-delete {
        background: var(--epic-danger);
    }
    .btn-delete:hover {
        background: var(--epic-accent-hover);
        color: #fff;
        transform: scale(1.05);
    }
    table th, table td {
        padding: 14px 10px;
        text-align: center;
        font-size: 1.1rem;
        border-bottom: 1px solid var(--epic-border);
    }
    table tr:nth-child(even) {
        background: var(--epic-bg-dark);
    }
    table tr:hover {
        background: var(--epic-bg);
    }
    table {
        color: var(--epic-text);
    }
</style>
<?php include 'include/footer.php'; ?>