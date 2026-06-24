<?php
header("Content-Type: application/xml; charset=utf-8");
require_once 'inc/db.php';
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
$urls = ['', 'about.php', 'products.php', 'industries.php', 'blog.php', 'contact.php', 'testimonials.php', 'faq.php'];
foreach($urls as $url) echo "<url><loc>https://www.iegco.com/$url</loc><priority>0.8</priority></url>";
$products = $pdo->query("SELECT slug FROM products");
while($p = $products->fetch()) echo "<url><loc>https://www.iegco.com/product/{$p['slug']}</loc><priority>0.9</priority></url>";
echo '</urlset>';
?>