<?php include '../includes/header.php'; include '../connect.php'; ?>

<h3><i class="fas fa-users me-2"></i>Data Siswa</h3>
<hr>

<?php
$result = mysqli_query($conn, "SELECT id, nama, email FROM users");
?>
<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
