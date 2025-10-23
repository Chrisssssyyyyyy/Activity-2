<!DOCTYPE html>
<html>
<body>
    <?php
  echo "Server name: " . $_SERVER['SERVER_NAME'] . "<br>";
  echo "Your browser: " . $_SERVER['HTTP_USER_AGENT'] . "<br><br>";
  ?>

  <form method="get">
    Name: <input type="text" name="name">
    <input type="submit" value="Send with GET">
  </form>

  <?php
  if (isset($_GET['name'])) {
    echo "Hello, " . htmlspecialchars($_GET['name']) . "! (from GET)";
  }
  ?>

  <br><br>

  <form method="post">
    City: <input type="text" name="city">
    <input type="submit" value="Send with POST">
  </form>

  <?php
  if (isset($_POST['city'])) {
    echo "You live in " . htmlspecialchars($_POST['city']) . "! (from POST)";
  }
  ?>
</body>
</html>