<?php
    // Start the PHP script to connect to the database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "petpro";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff; 
            color: #000; 
        }
        .navbar {
            background-color: #592C2C; 
            color: #fff; 
        }
        .navbar-brand {
            font-size: 1.5rem; 
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); 
        }
        .navbar-nav .nav-link {
            color: #fff; 
        }

        .container-wrap{
            margin-top: 120px;
            margin-bottom: 100px;
        }

        /* Styling for product-container */
        .product-container {
            border: 1px solid #ccc;
            margin-bottom: 20px;
            padding: 10px;
            height: 100px;
            border-radius: 30px;   
            background: #E6BB9D;    
        }

        .profile-picture-container {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #ffffff; /* Adjust border color and thickness as needed */
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3); /* Add shadow effect */
            margin: auto; /* Center the container horizontally */
        }

        .profile-picture {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    top: 100%;
    z-index: 1000;
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.dropdown-item {
    padding: 10px 20px;
    color: #333;
    text-decoration: none;
    display: block;
    transition: background-color 0.3s;
}

.dropdown-item:hover {
    background-color: #f5f5f5;
}

.show {
    display: block;
}

.hidden {
    display: none;
}

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background-color: #592C2C;
            color: #fff;
            padding: 20px 0;
            text-align: right;
            background: white;
            color: #82452B;
        }

        .footer button {
            margin-right: 10px;
        }
        .check-out{
            background-color: #592C2C;
            padding: 10px;
            border-radius: 10px;
            color: white;
        }

    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="home.php">
            <img src="images/PETPRO-Recovered.png" alt="Logo" style="height: 80px; width: auto;">
            Shopping Cart
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Replace the existing dropdown menu code in cart.php -->
<div class="nav-item dropdown">
    <div class="profile-picture-container" id="dropdownMenuButtonCart" aria-haspopup="true" aria-expanded="false">
        <img src="images/default-profile-picture.jpg" alt="Profile Picture" class="profile-picture">
    </div>
    <div class="dropdown-menu" id="cartMenu" aria-labelledby="dropdownMenuButtonCart">
        <a class="dropdown-item" href="profile.php#profile">Profile</a>
        <a class="dropdown-item" href="profile.php#orders">My Orders</a>
        <a class="dropdown-item" href="profile.php#reservation">My Reservation</a>
        <a class="dropdown-item" href="profile.php#about">About PetPro</a>
        <a class="dropdown-item" href="index.html">Log Out</a>
    </div>
</div>

    </div>
</nav>

<div class="container">
    <div class="container-wrap">
    <div class="row">
    <div class="col-12">
            <div class="product-container row align-items-center">
                <div class="col-1 ml-5">
                    
                </div>
                
                <div class="col-6">
                    <h5><strong>Product</strong></h5>
                </div>
                <!-- Price -->
                <div class="col-1">
                <h5><strong>Unit Price </strong></h5>
                </div>
                <!-- Amount -->
                <div class="col-1">
                <h5><strong>Quantity</strong></h5>
                </div>
                <div class="col-1">
                <h5><strong>Total Price</strong></h5>
                </div>

            </div>
        </div>
        <?php

        $sql = "SELECT * FROM tblproduct";
        $result = $conn->query($sql);

        // Initialize total amount variable
        $totalAmount = 0;

        // Check if there are rows in the result
        if ($result->num_rows > 0) {
            // Output data of each row
            while($row = $result->fetch_assoc()) {
        ?>
        <div class="col-12">
            <div class="product-container row align-items-center">
                <!-- Checkbox -->
                <div class="col-1 ml-5">
                    <input type="checkbox" class="form-check-input" name="product[]" value="<?php echo $row["Price"]; ?>">
                </div>
                <!-- Product Image -->
                <div class="col-1">
                    <img src="" alt="Product Image">
                </div>
                <!-- Product Details -->
                <div class="col-5">
                    <h3><?php echo $row["ProductName"]; ?></h3>
                </div>
                <!-- Price -->
                <div class="col-1">
                    <p> <?php echo $row["Price"]; ?></p>
                </div>
                <!-- Amount -->
                <div class="col-1">
                    <input type="number" name="amount" class="form-control" placeholder="1">
                </div>
                <div class="col-1">
                    <p class="total-price">Total Price: 0</p>
                </div>
                <!-- Delete Button -->
                <div class="col-1">
                    <button type="button" class="btn btn-danger btn-delete">Delete</button>
                </div>
            </div>
        </div>
        <?php
            }
        }
        $conn->close();
        ?>
    </div>
    </div>
</div>

<div class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-10 text-md-right">
                <h5>Total Amount: <span id="totalAmount">0</span></h5>
            </div>
            <div class="col-md-1 text-md-right">
    <button class="check-out" id="checkoutBtn" onclick="redirectToCheckout()">Checkout</button>
</div>
        </div>
    </div>
</div>
<script>
    function redirectToCheckout() {
        const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
        let selectedProducts = [];
        checkboxes.forEach(function(checkbox) {
            selectedProducts.push(checkbox.value);
        });
        const queryString = selectedProducts.join('&');
        window.location.href = `checkout.php?products=${queryString}`;
    }
</script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
function redirectToCheckout() {
    const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
    let selectedProducts = [];
    checkboxes.forEach(function(checkbox) {
        // Get the product details from the parent container of the checkbox
        const productContainer = checkbox.closest('.product-container');
        const productName = productContainer.querySelector('h3').textContent;
        const unitPrice = productContainer.querySelector('.col-1 p').textContent;
        const quantity = productContainer.querySelector('input[name="amount"]').value;
        const totalPrice = productContainer.querySelector('.col-1 p.total-price').textContent;
        
        // Construct an object with product details
        const product = {
            name: productName,
            price: unitPrice,
            quantity: quantity,
            total: totalPrice
        };
        
        // Push the product object to the selectedProducts array
        selectedProducts.push(product);
    });
    
    // Convert the array of product objects to a JSON string
    const selectedProductsJSON = JSON.stringify(selectedProducts);
    
    // Encode the JSON string to ensure it's properly passed in the URL
    const encodedSelectedProductsJSON = encodeURIComponent(selectedProductsJSON);
    
    // Redirect the user to checkout.php with the selected product information in the query string
    window.location.href = `checkout.php?products=${encodedSelectedProductsJSON}`;
}
    


     document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        const totalAmount = document.getElementById('totalAmount');
        const checkoutBtn = document.getElementById('checkoutBtn');

        checkboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                let sum = 0;
                checkboxes.forEach(function(checkbox) {
                    if (checkbox.checked) {
                        sum += parseFloat(checkbox.value);
                    }
                });
                totalAmount.textContent = sum.toFixed(2);
                checkoutBtn.disabled = sum === 0;
            });
        });
    });



    
    function showDropdownCart() {
        document.getElementById('cartMenu').classList.add('show');
    }

    // Function to hide the dropdown menu
    function hideDropdownCart() {
        document.getElementById('cartMenu').classList.remove('show');
    }

    // Event listener for when the cursor enters the profile picture or the dropdown menu
    document.querySelector('.profile-picture-container').addEventListener('mouseenter', function() {
        showDropdownCart();
    });

    // Event listener for when the cursor leaves the profile picture or the dropdown menu
    document.querySelector('.profile-picture-container').addEventListener('mouseleave', function() {
        // Hide the dropdown menu after a short delay to allow hovering
        setTimeout(function() {
            if (!document.querySelector('.profile-picture-container:hover') && !document.querySelector('#cartMenu:hover')) {
                hideDropdownCart();
            }
        }, 200); // Adjust the delay as needed
    });

    // Event listener for when the cursor leaves the navbar
    document.querySelector('.navbar').addEventListener('mouseleave', function() {
        hideDropdownCart();
    });

    // Redirect to profile page when the profile picture is clicked
    document.querySelector('.profile-picture-container').addEventListener('click', function() {
        // Redirect to profile page
        window.location.href = 'profile.php';
    });
</script>

</body>
</html>
