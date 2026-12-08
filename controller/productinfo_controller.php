<?php
require_once('../model/productinfo_db.php');

function get_products()
{
    $product_rows = get_all_products();
    $products = array();

    if ($product_rows) {
        $index = 0;
        //if query successful, fill products array 
        while ($row = mysqli_fetch_assoc($product_rows)) {
            $products[$index]["ProductNo"] = $row["ProductNo"];
            $products[$index]["Name"] = $row["Name"];
            $products[$index]["Type"] = $row["Type"];
            $index++;
        }
    } 
    return $products;
}

function get_product_name($product_no)
{
    $product = get_product($product_no);
    
    if ($product && $product->num_rows === 1) {
        $row = mysqli_fetch_assoc($product);
        return $row["Name"];
    } else {
        return "Product not found or multiple products found.";
    } 
}
?>