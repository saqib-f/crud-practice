<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  
</head>
<body>
  
<?php
require __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first = $_POST['first_name'];
    $last  = $_POST['last_name'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];
    $conf  = $_POST['confirm_password'];

    if ($pass !== $conf) {
        die("Passwords do not match");
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users (first_name, last_name, email, password)
        VALUES ('$first', '$last', '$email', '$hash')");

    header("Location: users.php");
}
?>


 <div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <h3 class="text-center mb-4">Register</h3>

          <form method="POST">
  <div class="mb-3">
    <label class="form-label">First Name</label>
    <input type="text" name="first_name" class="form-control" placeholder="Enter first name" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Last Name</label>
    <input type="text" name="last_name" class="form-control" placeholder="Enter last name" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" placeholder="Enter email" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
  </div>

  <div class="d-grid">
    <button type="submit" class="btn btn-primary">Submit</button>
  </div>
</form>

        </div>
      </div>
    </div>
  </div>
</div>



</body>
</html>

