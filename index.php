<?php
require 'Parsedown.php';
$Parsedown = new Parsedown();

// --- 1. HANDLE THE REQUESTED PAGE ---
$page = isset($_GET['page']) ? $_GET['page'] : 'index';

// SECURITY: Prevent "Path Traversal" (e.g., someone typing ?page=../../etc/passwd)
$page = str_replace(['../', '..\\'], '', $page); 

$file = 'docs/' . $page . '.md';

if (file_exists($file)) {
    $markdown = file_get_contents($file);
    $html = $Parsedown->text($markdown);
    $html = preg_replace('/<img src="(?!(http|https|\/))/', '<img src="docs/', $html);
} else {
    $html = "<h1>404 - Page Not Found</h1><p>The file <code>$file</code> does not exist.</p>";
}

// --- 2. GENERATE THE SITEMAP NAVIGATION ---
function generateNav($dir) {
    $nav = "<ul>";
    $files = scandir($dir);
    
    foreach ($files as $file) {
        // Skip hidden system files
        if ($file === '.' || $file === '..') continue;
        
        $path = $dir . '/' . $file;
        
        if (is_dir($path)) {
            // If it's a folder, create a bold heading and scan inside it (Recursion)
            $folderName = ucwords(str_replace(['-', '_'], ' ', $file));
            $nav .= "<li class='folder'><strong>$folderName</strong>";
            $nav .= generateNav($path); 
            $nav .= "</li>";
        } elseif (pathinfo($path, PATHINFO_EXTENSION) === 'md') {
            // If it's a Markdown file, create a clickable link
            // Remove 'docs/' from the start and '.md' from the end for the URL
            $relativePath = substr($path, strlen('docs/'));
            $pageParam = substr($relativePath, 0, -3); 
            
            // Format the filename to look nice (e.g., "my_tutorial" -> "My Tutorial")
            $title = ucwords(str_replace(['-', '_'], ' ', basename($file, '.md')));
            
            $nav .= "<li><a href='?page=$pageParam'>$title</a></li>";
        }
    }
    $nav .= "</ul>";
    return $nav;
}

// Build the sidebar HTML by scanning the 'docs' folder
$sidebarHtml = generateNav('docs');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>supersite</title>
<style>
body {
    margin: 0;
    background: green;
}

.sidebar {
    float: left;
    width: 200px;
    padding: 10px;
    border-right: 1px solid black;
}

.content {
    margin-left: 220px;
    padding: 10px;
}
</style>
    <!-- link rel="stylesheet" href="../styles.css" -->
</head>
<body>

    <div class="sidebar">
        <h3>Menu</h3>
        <?php echo $sidebarHtml; ?>
    </div>

    <div class="content">
        <div class="content-inner">
            <?php echo $html; ?>
        </div>
    </div>

</body>
</html>
