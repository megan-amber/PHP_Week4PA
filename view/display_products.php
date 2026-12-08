<?php
    require_once('../controller/productinfo_controller.php');
    $product_arr = get_products();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Week4 PA - Megan Gerth</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
    </head>

    <body>
        <h2>Current Products:</h2>
        <table>
            <tr style="font-size:large;">
                <th>Product No</th>
                <th>Name</th>
                <th>Type</th>
            </tr>
            <?php foreach ($product_arr as $product):;?>
                <tr>
                    <td><?php echo $product["ProductNo"]; ?></td>
                    <td><?php echo $product["Name"]; ?></td>
                    <td><?php echo $product["Type"]; ?></td>
                </tr>
            <?php endforeach;?>
        </table>
        <a href="find_product.php">Find a Product</a> 
    </body>
</html>