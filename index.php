<?php
require 'Parsedown.php';
$Parsedown = new Parsedown();

$page = isset($_GET['page']) ? $_GET['page'] : 'index';

$page = str_replace(['../', '..\\'], '', $page); 

$file = 'docs/' . $page . '.md';

if (file_exists($file)) {
    $markdown = file_get_contents($file);
    $html = $Parsedown->text($markdown);
    $html = preg_replace('/<img src="(?!(http|https|\/))/', '<img src="docs/', $html);
} else {
    $html = "<h1>404 - Page Not Found</h1><p>The file <code>$file</code> does not exist.</p>";
}

function generateNav($dir) {
    $nav = "<ul>";
    $files = scandir($dir);
    
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $path = $dir . '/' . $file;
        
        if (is_dir($path)) {
            $folderName = ucwords(str_replace(['-', '_'], ' ', $file));
            $nav .= "<li class='folder'><strong>$folderName</strong>";
            $nav .= generateNav($path); 
            $nav .= "</li>";
        } elseif (pathinfo($path, PATHINFO_EXTENSION) === 'md') {
            $relativePath = substr($path, strlen('docs/'));
            $pageParam = substr($relativePath, 0, -3); 
            
            $title = ucwords(str_replace(['-', '_'], ' ', basename($file, '.md')));
            
            $nav .= "<li><a href='?page=$pageParam'>$title</a></li>";
        }
    }
    $nav .= "</ul>";
    return $nav;
}

$sidebarHtml = generateNav('docs');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>supersite</title>
    <link rel="stylesheet" href="styles.css">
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
