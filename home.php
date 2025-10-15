<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "petpro";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['search'])) {
    $search_term = $_POST['search_term'];
    
    $product = "SELECT `ProductID`, `ProductName`, `Price`, `NumberOfStock`, `Description`, `Picture`, `PhotoUrl`
            FROM `tblproduct` 
            WHERE ProductName LIKE '%$search_term%' OR Price LIKE '%$search_term%'";
    $productresult = mysqli_query($conn, $product);

    $pet = "SELECT `Petid`, `PetName`, `Breed`, `Gender`, `Birthday`, `Age`, `Weight`, `Coat`, `AntiVirus`, `PetPrice`, `Status`, `Image`, `PhotoUrl` 
            FROM `tablepets` 
            WHERE PetName LIKE '%$search_term%' OR Breed LIKE '%$search_term%' OR PetPrice LIKE '%$search_term%' OR Gender LIKE '%$search_term%'";
    $petresult = mysqli_query($conn, $pet);

    // Fetch and combine results based on the search
    $combinedResults = [];
    while ($row = $productresult->fetch_assoc()) {
        $combinedResults[] = $row;
    }
    while ($row = $petresult->fetch_assoc()) {
        $combinedResults[] = $row;
    }

    // Shuffle the combined array to randomize the order
    shuffle($combinedResults);
} else {
    // If search term is not set, fetch all products and pets
    $product = "SELECT `ProductID`, `ProductName`, `Price`, `NumberOfStock`, `Description`, `Picture`, `PhotoUrl`
    FROM `tblproduct` ";
    $productresult = mysqli_query($conn, $product);

    $pet = "SELECT `Petid`, `PetName`, `Breed`, `Gender`, `Birthday`, `Age`, `Weight`, `Coat`, `AntiVirus`, `PetPrice`, `Status`, `Image`, `PhotoUrl` FROM `tablepets`";
    $petresult = mysqli_query($conn, $pet);

    // Combine results from both queries into one array
    $combinedResults = [];
    while ($row = $productresult->fetch_assoc()) {
        $combinedResults[] = $row;
    }
    while ($row = $petresult->fetch_assoc()) {
        $combinedResults[] = $row;
    }

    // Shuffle the combined array to randomize the order
    shuffle($combinedResults);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="int.css">
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand" href="#">
            <img src="images/PETPRO-Recovered.png" alt="Logo" style="height: 80px; width: auto;">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item form-search">
                    <form method="POST">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search_term" placeholder="Search">
                            <button type="submit" class="btn btn-primary" name="search">Search</button>
                        </div>
                    </form>
                </li>
            </ul>
        </div>
        <div class="text-center">
        <button class="btn btn-primary" id="showProducts">Show Products</button>
        <button class="btn btn-primary" id="showPets">Show Pets</button>
    </div>
        <div class="nav-item">
            <a class="nav-link" href="cart.php">
                <img src="images/cart.png" alt="Cart" style="height: 80px; width: auto;" class="cart-image">
            </a>
        </div>
        <div class="nav-item dropdown">
            <div class="profile-picture-container" id="dropdownMenuButton" aria-haspopup="true" aria-expanded="false">
                <img src="images/default-profile-picture.jpg" alt="Profile Picture" class="profile-picture">
            </div>
            <div class="dropdown-menu" id="profileMenu" aria-labelledby="dropdownMenuButton">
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

    <div class="product-container-wrapper">
        <?php
        foreach ($combinedResults as $row) {
            // Check if the row is from tblproduct
            if (isset($row['ProductName'])) {
                ?>
                <div class="product-container" id="PRODUCT">
                    <div class="Productimage">
                        <img src="" alt="Product Image">
                    </div>
                    <div class="details product-details">
                        <h3><?php echo $row['ProductName']; ?></h3>
                        <p>Price: <?php echo $row['Price']; ?></p>
                        <p>Stock: <?php echo $row['NumberOfStock']; ?></p>
                        <p>Description: <?php echo $row['Description']; ?></p>
                        <input type="number" name="amount" placeholder="1">
                        <button type="button" class="btn btn-primary">Add to Cart</button>
                        <a href="checkout.php" class="btn btn-primary">Check Out</a>
                    </div>
                </div>
                <?php
            } elseif (isset($row['PetName'])) { // Check if the row is from tablepets
                ?>
                <div class="product-container" id="PET">
                    <div class="Productimage">
                        <img src="" alt="Pet Image">
                    </div>
                    <div class="details product-details">
                        <h3><?php echo $row['PetName']; ?></h3>
                        <p>Price: <?php echo $row['PetPrice']; ?></p>
                        <p>Breed: <?php echo $row['Breed']; ?></p>
                        <p>Gender: <?php echo $row['Gender']; ?></p>
                        <p>Age: <?php echo $row['Age']; ?></p>
                        <p>Birthday: <?php echo $row['Birthday']; ?></p>
                        <p>Weight: <?php echo $row['Weight']; ?></p>
                        <p>Coat: <?php echo $row['Coat']; ?></p>
                        <p>AntiVirus: <?php echo $row['AntiVirus']; ?></p>
                        <a href="petreservation.php?Petid=<?php echo $row['Petid']; ?>&PetName=<?php echo $row['PetName']; ?>&Breed=<?php echo $row['Breed']; ?>&Gender=<?php echo $row['Gender']; ?>&Birthday=<?php echo $row['Birthday']; ?>&Age=<?php echo $row['Age']; ?>&Weight=<?php echo $row['Weight']; ?>&Coat=<?php echo $row['Coat']; ?>&AntiVirus=<?php echo $row['AntiVirus']; ?>&PetPrice=<?php echo $row['PetPrice']; ?>" class="btn btn-primary">Reserve</a>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </div>
</div>

<script>

    function showDropdown() {
        document.getElementById('profileMenu').classList.add('show');
    }

    // Function to hide the dropdown menu
    function hideDropdown() {
        document.getElementById('profileMenu').classList.remove('show');
    }

    // Event listener for when the cursor enters the profile picture or the dropdown menu
    document.querySelector('.profile-picture-container').addEventListener('mouseenter', function() {
        showDropdown();
    });

    // Event listener for when the cursor leaves the profile picture or the dropdown menu
    document.querySelector('.profile-picture-container').addEventListener('mouseleave', function() {
        // Hide the dropdown menu after a short delay to allow hovering
        setTimeout(function() {
            if (!document.querySelector('.profile-picture-container:hover') && !document.querySelector('#profileMenu:hover')) {
                hideDropdown();
            }
        }, 200); // Adjust the delay as needed
    });

    // Event listener for when the cursor leaves the navbar
    document.querySelector('.navbar').addEventListener('mouseleave', function() {
        hideDropdown();
    });

    let currentState = 0;

    // Function to show all products
    function showAllProducts() {
        document.querySelectorAll('#PRODUCT').forEach(function(element) {
            element.classList.remove('hidden');
        });
    }

    // Function to show all pets
    function showAllPets() {
        document.querySelectorAll('#PET').forEach(function(element) {
            element.classList.remove('hidden');
        });
    }

    document.getElementById('showProducts').addEventListener('click', function() {
        if (currentState !== 1) {
            showAllProducts();
            document.querySelectorAll('#PET').forEach(function(element) {
            element.classList.add('hidden');
        });
            currentState = 1;
        } else {
            currentState = 0;
            // Show all products and pets if currentState is 0
            showAllProducts();
            showAllPets();
        }
    });

    // Event listener for when the show pets button is clicked
    document.getElementById('showPets').addEventListener('click', function() {
        if (currentState !== 2) {
            showAllPets();
            document.querySelectorAll('#PRODUCT').forEach(function(element) {
            element.classList.add('hidden');
        });
            currentState = 2;
        } else {
            currentState = 0;
            // Show all products and pets if currentState is 0
            showAllProducts();
            showAllPets();
        }
    });

    // Function to hide all products
    function hideAllProducts() {
        document.querySelectorAll('.product-container').forEach(function(element) {
            if (!element.classList.contains('PET')) {
                element.classList.add('hidden');
            }
        });
    }

    // Function to hide all pets
    function hideAllPets() {
        document.querySelectorAll('.product-container').forEach(function(element) {
            if (!element.classList.contains('PRODUCT')) {
                element.classList.add('hidden');
            }
        });
    }

    // JavaScript function to handle the click event on the product container
    document.querySelectorAll('.product-container').forEach(item => {
        item.addEventListener('click', event => {
            // Check if the click target is not a button or input inside the details section
            if (!event.target.closest('.product-details button') && !event.target.closest('.product-details')) {
                // Close previously expanded container
                document.querySelectorAll('.product-container.expanded').forEach(expandedItem => {
                    if (expandedItem !== item) {
                        expandedItem.classList.remove('expanded');
                    }
                });
                // Toggle the 'expanded' class on the clicked product container
                item.classList.toggle('expanded');
            }
        });
    });

    document.querySelector('.profile-picture-container').addEventListener('click', function() {
        // Redirect to profile page
        window.location.href = 'profile.php';
    });
</script>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
