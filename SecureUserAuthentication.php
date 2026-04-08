// Example: Secure user authentication in PHP
// Context: Used in migration from legacy PHP systems to ASP.NET MVC, ensuring secure authentication workflows.
function authenticateUser($username, $password) {
    // Hash password using bcrypt
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Verify credentials against database
    if (verifyCredentials($username, $hashedPassword)) {
        return true; // Valid user
    }
    return false; // Invalid credentials
}

