<?php
// registration form
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h2>Register</h2>
  <form action="process_register.php" method="post">
    <label>First name: <input type="text" name="firstname" required></label><br>
    <label>Last name: <input type="text" name="lastname" required></label><br>
    <label>Gender:
      <select name="gender" required>
        <option value="">Choose</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select>
    </label><br>
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
