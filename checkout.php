<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Add your custom styles here */
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="home.php">
            <img src="images/PETPRO-Recovered.png" alt="Logo" style="height: 50px; width: auto;">
            Checkout
        </a>
    </div>
</nav>

<div class="container">
    <div class="checkout-container">
        <h2 class="checkout-heading">Order Summary</h2>
        
        <div class="product-list">
            <?php
            // Check if products are passed from home.php
            if(isset($_GET['products'])) {
                $selectedProductsJSON = urldecode($_GET['products']);
                $selectedProducts = json_decode($selectedProductsJSON, true);

                if($selectedProducts) {
                    foreach($selectedProducts as $product) {
                        ?>
                        <div class="product-item">
                            <div class="product-details">
                                <div class="product-info">
                                    <div class="product-name"><?php echo $product['name']; ?></div>
                                    <div class="product-price"><?php echo $product['price']; ?></div>
                                    <div class="product-quantity">Quantity: <?php echo $product['quantity']; ?></div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                }
            }

            // Check if products are passed from cart.php
            if(isset($_GET['cart_products'])) {
                $cartProducts = $_GET['cart_products'];
                // Render cart products as needed
            }
            ?>
        </div>
        
        <!-- Display total price here -->
        <!-- You can calculate the total price dynamically using JavaScript or PHP -->

        <button class="checkout-btn">Place Order</button>
    </div>
</div>

</body>
</html>
