<?php
// Function 1: Validate that a number is not negative
function validatePositiveNumber($value) {
    if (!is_numeric($value) || $value < 0) {
        return false;
    }
    return true;
}

// Function 2: Compute total (Price × Quantity)
function computeTotal($price, $qty) {
    return $price * $qty;
}

// Function 3: Redirect to a given page
function redirectTo($page) {
    header("Location: $page");
    exit();
}
?>
