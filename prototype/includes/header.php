<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $page_description ?? 'Metropolitan College Athens - Excellence in Higher Education'; ?>">
    <title><?php echo $page_title ?? 'Metropolitan College Athens'; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">    
    <?php if (isset($include_leaflet) && $include_leaflet): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin="">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo $base_url ?? '../'; ?>css/style.css">
</head>
<body>

<button class="theme-toggle" aria-label="Toggle dark mode">
    <span class="icon-moon">🌙</span>
    <span class="icon-sun">☀️</span>
</button>