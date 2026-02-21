<?php
// index.php
// This page retrieves the navbar CSS and navbar HTML from the database and displays them.

require_once "secret.php";

// Helper function: fetch a setting by its key.
function getSettingValue(mysqli $conn, string $key): ?string
{
    $sql = "SELECT setting_value FROM site_settings WHERE setting_key = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, "s", $key);

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return null;
    }

    $result = mysqli_stmt_get_result($stmt);
    $value = null;

    if ($result && ($row = mysqli_fetch_assoc($result))) {
        $value = $row["setting_value"];
    }

    mysqli_stmt_close($stmt);
    return $value;
}

// Fetch the CSS and HTML from the database.
$navbarCss = getSettingValue($conn, "navbar_css");
$navbarHtml = getSettingValue($conn, "navbar_html");

// Beginner-friendly fallbacks if something is missing.
if ($navbarCss === null) {
    $navbarCss = "/* Failed to load navbar_css from the database. */";
}

if ($navbarHtml === null) {
    $navbarHtml = "<p>Failed to load navbar_html from the database. Please import tago.sql and check the site_settings table.</p>";
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Database-Driven Navbar Demo</title>

    <style>
        /* Navbar CSS fetched from the database */
        <?php echo $navbarCss; ?>

        /* Ensure navbar is blue (override if DB has old value) */
        .navbar {
            background: #0066cc !important;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .container {
            padding: 16px;
            text-align: center;
        }

        .container h1 {
            color: #0066cc;
        }
    </style>
</head>
<body>

<?php
// Output the navbar HTML loaded from the database
echo $navbarHtml;
?>

<div class="container">
    <h1>Welcome baby baste</h1>
</div>

<?php
// Always close the DB connection when you're done.
mysqli_close($conn);
?>

<!-- Security: Disable developer tools and right-click -->
<script>
// Disable right-click context menu
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
    alert('Inspect is disabled on this page.');
});

// Disable keyboard shortcuts for developer tools
document.addEventListener('keydown', function(e) {
    // F12 key
    if (e.key === 'F12') {
        e.preventDefault();
        alert('Inspect is disabled on this page.');
        return false;
    }
    
    // Ctrl+Shift+I (Chrome/Edge DevTools)
    if (e.ctrlKey && e.shiftKey && e.key === 'I') {
        e.preventDefault();
        alert('Inspect is disabled on this page.');
        return false;
    }
    
    // Ctrl+Shift+J (Chrome/Edge Console)
    if (e.ctrlKey && e.shiftKey && e.key === 'J') {
        e.preventDefault();
        alert('Inspect is disabled on this page.');
        return false;
    }
    
    // Ctrl+U (View Source)
    if (e.ctrlKey && e.key === 'u') {
        e.preventDefault();
        alert('Inspect is disabled on this page.');
        return false;
    }
});
</script>

</body>
</html>
