<?php
require __DIR__ . '/database.php';
$result = mysqli_query($conn, "SELECT * FROM users");
?>

<a href="create.php">+ Add User</a>

<table border="1">
<tr>
  <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['first_name'] ?> <?= $row['last_name'] ?></td>
  <td><?= $row['email'] ?></td>
  <td>
    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
    <a href="delete.php?id=<?= $row['id'] ?>"
       onclick="return confirm('Delete user?')">Delete</a>
  </td>
</tr>
<?php } ?>
</table>
