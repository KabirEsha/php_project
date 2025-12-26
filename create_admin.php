<!DOCTYPE html>
<html>
<head>
    <title>Create New Admin</title>
</head>
<body>
    <h2>Create New Admin User</h2>
    <?php
    if ($_POST['create_admin']) {
        $username = 'newadmin';
        $email = 'newadmin@medicineshop.com';
        $password = 'admin2024';
        $full_name = 'New Administrator';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        echo "<h3>New Admin Credentials:</h3>";
        echo "<p><strong>Username:</strong> " . $username . "</p>";
        echo "<p><strong>Password:</strong> " . $password . "</p>";
        echo "<p><strong>Email:</strong> " . $email . "</p>";
        echo "<p><strong>Full Name:</strong> " . $full_name . "</p>";
        
        echo "<h3>SQL Command to run in phpMyAdmin:</h3>";
        echo "<textarea rows='3' cols='80'>";
        echo "INSERT INTO users (username, email, password, full_name, role) VALUES\n";
        echo "('" . $username . "', '" . $email . "', '" . $hashed_password . "', '" . $full_name . "', 'admin');";
        echo "</textarea>";
    } else {
        echo '<form method="post">';
        echo '<input type="submit" name="create_admin" value="Generate New Admin">';
        echo '</form>';
    }
    ?>
</body>
</html>