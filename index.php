<?php
// Menu bar - loads navbar from site_settings. Uses only index.php, secret.php, menu_db.sql

require_once __DIR__ . '/secret.php';

function getSettingValue($conn, $key) {
    $sql = "SELECT setting_value FROM site_settings WHERE setting_key = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) return null;
    mysqli_stmt_bind_param($stmt, "s", $key);
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return null;
    }
    $result = mysqli_stmt_get_result($stmt);
    $value = $result && ($row = mysqli_fetch_assoc($result)) ? $row["setting_value"] : null;
    mysqli_stmt_close($stmt);
    return $value;
}

$navbarCss = getSettingValue($conn, "navbar_css") ?? "/* navbar_css not found */";
$navbarHtml = getSettingValue($conn, "navbar_html") ?? "<p>Import menu_db.sql and add navbar_html to site_settings.</p>";

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Bar Demo</title>
    <style>
        <?php echo $navbarCss; ?>
        .navbar { background: #0066cc !important; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f5f5f5; }
        main { max-width: 960px; margin: 20px auto; padding: 20px; background: #fff; }
    </style>
</head>
<body>
    <header><?php echo $navbarHtml;?</header>
    <main>
        <h1>Welcome baby baste</h1>
        <p>Menu items are loaded from the <code>site_settings</code> table in the database.</p>
    </main>
</body>
</html>
