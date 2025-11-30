<?php include 'includes/header.php'; ?>

<h2>Create an Account</h2>
<form action="signup_process.php" method="POST">
    <label for="username">Username:</label>
    <input type="text" name="username" required>

    <label for="email">Email:</label>
    <input type="email" name="email" required>

    <label for="password">Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Create Account</button>
</form>

<?php include 'includes/footer.php'; ?>
