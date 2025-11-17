<!DOCTYPE html>
<html>
<head>
  <title>Calculator</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav>
    <ul>
      <li><a href="index.html">Home</a></li>
      <li><a href="calculator.php">Calculator</a></li>
      <li><a href="about.html">About</a></li>
    </ul>
  </nav>

  <div class="container">
    <h1>PHP Calculator</h1>
    <form method="post">
      <input type="number" name="num1" required>
      <select name="operator">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
      </select>
      <input type="number" name="num2" required>
      <button type="submit">Calculate</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $num1 = $_POST['num1'];
      $num2 = $_POST['num2'];
      $op = $_POST['operator'];
      $result = 0;

      switch ($op) {
        case "+": $result = $num1 + $num2; break;
        case "-": $result = $num1 - $num2; break;
        case "*": $result = $num1 * $num2; break;
        case "/": $result = $num2 != 0 ? $num1 / $num2 : "Error (divide by zero)"; break;
      }
      echo "<p>Result: <strong>$result</strong></p>";
    }
    ?>
  </div>
</body>
</html>