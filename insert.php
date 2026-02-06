<?php
require './db.php';

if($_SERVER["REQUEST_METHOD"] == "POST")
{
  $name = test_input($_POST["name"]);
  $email = test_input($_POST["email"]);
  $city = test_input($_POST["city"]);

  try 
  {
    $sql = "INSERT INTO students (name, email, city)
    VALUES ('$name', '$email', '$city')";

    $conn->exec($sql);

    $success = "Student Inserted Successfully.";
  } 
  catch(PDOException $e) 
  {
    echo $sql . "<br>" . $e->getMessage();
  }
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Insert Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1 class="py-3 text-center display-1 bg-primary text-white">Insert Student</h1>
    <?php 
      if(isset($success))
      {
        echo "<div class='alert alert-success my-3 mx-3'>" . $success . "</div>";
        unset($success);
      }
    ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" class="border m-4 p-3 shadow-lg rounded bg-secondary">
        <label class="form-label">Name</label>
        <input type="text" class="form-control mb-3 " placeholder="Enter Name" name="name" required>
        <label class="form-label">Email</label>
        <input type="text" class="form-control mb-3 " placeholder="Enter Email" name="email" required>
        <label class="form-label">City</label>
        <input type="text" class="form-control mb-3 " placeholder="Enter City" name="city" required>
        <button type="submit" class="btn btn-primary  w-100 shadow">Insert</button>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>