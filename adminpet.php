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
    <title>Admin Pet</title>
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
        $sql = "SELECT * FROM tablepets";
        $result = $conn->query($sql);

        // Check if there are rows in the result
        if ($result->num_rows > 0) {
            // Output data of each row
            while($row = $result->fetch_assoc()) {
                // Output each row within a container with a specific size
        ?>

                <div class="product-container">
                    <div class="Productimage">
                        <img src="" alt="Product Image">
                        </div>
                    <div class="details product-details">
                    <h3><?php echo $row["PetName"]; ?></h3>
                    <p>Price: <?php echo $row["PetPrice"]; ?></p>
                    <p>Breed: <?php echo $row["Breed"]; ?></p>
                    <p>Gender: <?php echo $row["Gender"]; ?></p>
                    <p>Age: <?php echo $row["Age"]; ?></p>
                    <p>Birthday: <?php echo $row["Birthday"]; ?></p>
                    <p>Weight: <?php echo $row["Weight"]; ?></p>
                    <p>Coat: <?php echo $row["Coat"]; ?></p>
                    <p>AntiVirus: <?php echo $row["AntiVirus"]; ?></p>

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
            <a type="button" class="add-product-btn" id="add_product">Add Pet</a>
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
                        <label for="PetName">Pet Name:</label>
                        <input type="text" class="form-control" id="PetName" name="PetName">
                    </div>
                    <div class="form-group">
                        <label for="Price">Price:</label>
                        <input type="number" class="form-control" id="PetPrice" name="PetPrice" step="0.01">
                    </div>
                    <div class="form-group">
                        <label for="NumberOfStock">Breed:</label>
                        <input type="text" class="form-control" id="Breed" name="Breed">
                    </div>
                    <div class="form-group">
                                        <label for="Gender">Gender</label>
                                        <select id="Gender" class="form-control" name="Gender">
                                            <option value="" selected hidden>Select Gender</option>
                                            <option value="Female">Female</option>
                                            <option value="Male">Male</option>
                                        </select>   
                                    </div>
                    <div class="form-group">
                        <label for="Age">Age:</label>
                        <input type="number"class="form-control" id="Age" name="Age"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="Birthday">Birthday:</label>
                        <input type="date" class="form-control" id="Birthday" name="Birthday">
                    </div>
                    <div class="form-group">
                        <label for="Weight">Weight:</label>
                        <input type="number" class="form-control" id="Weight" name="Weight">
                    </div>
                    <div class="form-group">
                        <label for="Coat">Coat:</label>
                        <input type="text" class="form-control" id="Coat" name="Coat">
                    </div>
                    <div class="form-group">
                        <label for="AntiVirus">AntiVirus:</label>
                        <input type="text" class="form-control" id="AntiVirus" name="AntiVirus">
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