<?php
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
    <title>Admin Product</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="int.css">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="images/PETPRO-Recovered.png" alt="Logo" style="height: 50px; width: auto;">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<div class="container">
    <div class="product-container-wrapper">
        <?php

        // Select all data from the table
        $sql = "SELECT * FROM tblproduct";
        $result = $conn->query($sql);

        // Check if there are rows in the result
        if ($result->num_rows > 0) {
            // Output data of each row
            while($row = $result->fetch_assoc()) {
                // Output each row within a container with a specific size
        ?>

                <div class="product-container">
                    
                        <img src="" alt="Product Image">
                        
                    <div class="details product-details">
                    <h3><?php echo $row["ProductName"]; ?></h3>
                    <p>Price: <?php echo $row["Price"]; ?></p>
                    <p>Stock: <?php echo $row["NumberOfStock"]; ?></p>
                    <p>Description: <?php echo $row["Description"]; ?></p>
                    <button type="button" class="btn btn-primary">Delete</button>
                    <button type="button" class="btn btn-primary">Edit</button>
                    </div>
            </div>
                
                
        <?php
            }
        } 
        $conn->close();
        ?>

        <div class="addcontainer  fixed">
            <a type="button" class="add-product-btn" id="add_product">Add Product</a>
        </div>
        
    </div>
</div>
<div class="modal fade" id="addproductModal" tabindex="-1" role="dialog" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registerModalLabel">Add Product</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="ProductName">Product Name:</label>
                        <input type="text" class="form-control" id="ProductName" name="ProductName">
                    </div>
                    <div class="form-group">
                        <label for="Price">Price:</label>
                        <input type="number" class="form-control" id="Price" name="Price" step="0.01">
                    </div>
                    <div class="form-group">
                        <label for="NumberOfStock">Number of Stock:</label>
                        <input type="number" class="form-control" id="NumberOfStock" name="NumberOfStock">
                    </div>
                    <div class="form-group">
                        <label for="Description">Description:</label>
                        <textarea class="form-control" id="Description" name="Description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="Picture">Picture:</label>
                        <input type="file" class="form-control-file" id="Picture" name="Picture">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>



<footer class="footer">
    <div class="container">
        <p>&copy; 2024 PetPro. All rights reserved.</p>
    </div>
</footer>

<script>
    // JavaScript function to handle the click event on the product container
    document.querySelectorAll('.product-container').forEach(item => {
        item.addEventListener('click', event => {
            // Close previously expanded container
            document.querySelectorAll('.product-container.expanded').forEach(expandedItem => {
                if (expandedItem !== item) {
                    expandedItem.classList.remove('expanded');
                }
            });
            // Toggle the 'expanded' class on the clicked product container
            item.classList.toggle('expanded');
        });
    });

    document.getElementById('add_product').addEventListener('click', function() {
        $('#addproductModal').modal('show');
    });
</script>
</script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>