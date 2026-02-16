<!DOCTYPE html>
<html>
<head>
    <title>Image Debug - Gym Naim</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .image-test { margin: 20px 0; border: 2px solid #ccc; padding: 10px; }
        .image-test img { max-width: 300px; height: 200px; object-fit: cover; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Image Path Debugging</h1>
    
    <div class="image-test">
        <h3>Hero Image 1 - Asset Helper:</h3>
        <img src="<?php echo asset('img/hero/hero-1.jpg'); ?>" alt="Hero 1" onerror="this.nextElementSibling.innerHTML='FAILED: Image not found'; this.style.border='2px solid red'">
        <div class="error"></div>
    </div>
    
    <div class="image-test">
        <h3>Hero Image 1 - Direct Path:</h3>
        <img src="/img/hero/hero-1.jpg" alt="Hero 1 Direct" onerror="this.nextElementSibling.innerHTML='FAILED: Direct path not found'; this.style.border='2px solid red'">
        <div class="error"></div>
    </div>
    
    <div class="image-test">
        <h3>Service Image 1:</h3>
        <img src="<?php echo asset('img/services/services-1.jpg'); ?>" alt="Service 1" onerror="this.nextElementSibling.innerHTML='FAILED: Service image not found'; this.style.border='2px solid red'">
        <div class="error"></div>
    </div>
    
    <div class="image-test">
        <h3>Gallery Image 1:</h3>
        <img src="<?php echo asset('img/gallery/gallery-1.jpg'); ?>" alt="Gallery 1" onerror="this.nextElementSibling.innerHTML='FAILED: Gallery image not found'; this.style.border='2px solid red'">
        <div class="error"></div>
    </div>
    
    <h2>File System Check:</h2>
    <pre>
<?php
$paths = [
    'public/img/hero/hero-1.jpg',
    'public/img/services/services-1.jpg', 
    'public/img/gallery/gallery-1.jpg'
];

foreach ($paths as $path) {
    if (file_exists($path)) {
        echo "✓ FOUND: $path (" . filesize($path) . " bytes)\n";
    } else {
        echo "✗ MISSING: $path\n";
    }
}
?>
    </pre>
</body>
</html>
