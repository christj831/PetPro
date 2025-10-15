<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* Define CSS styles for product containers */
        .product-container {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            margin: 10px;
            width: calc(33.33% - 20px); /* Adjust the width as per your requirement */
            box-sizing: border-box;
        }

        .product-container img {
            max-width: 100%;
            height: auto;
            display: block;
            margin-top: 10px;
        }

        /* Use flexbox to display product containers in a row */
        .product-container-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between; /* Distribute space between items evenly */
            padding: 10px; /* Add padding to container wrapper */
        }
    </style>
</head>
<body>
    <div class="product-container-wrapper">
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "petpro";

        // Create connection
        $conn = new mysqli($servername, $username, $password, $database);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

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
                    <img src="" alt="Product Image"> <!-- Make sure to include the image source -->
                    <h3><?php echo $row["ProductName"]; ?></h3>
                    <p>Price: <?php echo $row["Price"]; ?></p>
                    <p>Stock: <?php echo $row["NumberOfStock"]; ?></p>
                    <p>Description: <?php echo $row["Description"]; ?></p>
                </div>
        <?php
            }
        } else {
            echo "0 results";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
