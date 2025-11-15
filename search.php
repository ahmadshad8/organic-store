<?php
include './config.php';
$admin = new Admin();

if (isset($_GET['query'])) {
    $search_query = trim($_GET['query']);

    $stmt = $admin->ret("SELECT p_id FROM `products` WHERE `p_name` LIKE '%$search_query%' LIMIT 1");
    
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $product_id = $row['p_id'];
        header("Location: product-details.php?p_id=" . $product_id);
        exit();
    } else {
        echo "<script>
            alert('Not Found');
            window.location.href = 'index.php';
        </script>";
        exit();
    }
}
?>
