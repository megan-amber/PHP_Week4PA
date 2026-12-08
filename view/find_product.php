<?php
    require_once('../controller/productinfo_controller.php');

    //set a product number that doesn't exist 
    $productNo = -1;
    $productName = "";

    if (isset($_POST['product_no'])) {
        $productNo = $_POST['product_no'];
        $productName = get_product_name($productNo);
    }
?>
<html>
    <head>
        <title>Find Product</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
    </head>
    <body>
        <h2>Find a Product by Product Number</h2>
        <form method="POST">
            <h3>Product Number: <input type="text" name="product_no"/></h3>
            <input type="submit" value="Find Product"/>
        </form>
        <h3>Product Found: <?php echo $productName; ?></h3>
        <br>
        <a href="display_products.php">Show All Products</a>
    </body>
</html>