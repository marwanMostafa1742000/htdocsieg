<?php
require_once 'inc/db.php';
require_once 'inc/functions.php';

echo "<h2>تشخيص مشكلة المنتجات</h2>";

// 1. عرض جميع المنتجات في قاعدة البيانات
$all = $pdo->query("SELECT id, name, lang, category FROM products")->fetchAll();
echo "<h3>جميع المنتجات في قاعدة البيانات:</h3>";
echo "<pre>";
print_r($all);
echo "</pre>";

// 2. المنتجات حسب اللغة الإنجليزية
$en = $pdo->prepare("SELECT * FROM products WHERE lang = ?");
$en->execute(['en']);
$enProducts = $en->fetchAll();
echo "<h3>المنتجات باللغة الإنجليزية (" . count($enProducts) . "):</h3>";
echo "<pre>";
print_r($enProducts);
echo "</pre>";

// 3. المنتجات حسب اللغة العربية
$ar = $pdo->prepare("SELECT * FROM products WHERE lang = ?");
$ar->execute(['ar']);
$arProducts = $ar->fetchAll();
echo "<h3>المنتجات باللغة العربية (" . count($arProducts) . "):</h3>";
echo "<pre>";
print_r($arProducts);
echo "</pre>";

// 4. التحقق من وجود عمود lang في جدول products
$columns = $pdo->query("SHOW COLUMNS FROM products")->fetchAll(PDO::FETCH_COLUMN);
echo "<h3>أعمدة جدول products:</h3>";
echo "<pre>";
print_r($columns);
echo "</pre>";

// 5. اللغة الحالية من الجلسة
session_start();
echo "<h3>اللغة الحالية في الجلسة: " . (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'غير مضبوطة') . "</h3>";
?>