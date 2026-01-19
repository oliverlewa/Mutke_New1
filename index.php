<?php
// Get content file from URL parameter
$contentFile = isset($_GET['page']) ? $_GET['page'] : 'welcome';
$contentPath = "content/{$contentFile}.html";

// Default to welcome page if file doesn't exist
if (!file_exists($contentPath)) {
    $contentPath = "content/welcome.html";
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Physiotherapie Praxis</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <?php include $contentPath; ?>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="js/script.js"></script>
</body>
</html>
