<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendant Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Attendant Login</h1>
    </header>

    <main>
        <div class="container">
            <form action="login_process.php" method="post">
                <label for="attendant_id">Attendant ID:</label>
                <input type="text" id="attendant_id" name="attendant_id" required>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <button type="submit" class="btn">Login</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Fuel Subsidy Management System</p>
    </footer>
</body>
</html>
