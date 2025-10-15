<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Reservation</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <h1>Pet Reservation</h1>
    <?php
    // Check if GET parameters are set
    if (isset($_GET['Petid'])) {
        // Retrieve GET parameters
        $Petid = $_GET['Petid'];
        $PetName = $_GET['PetName'];
        $Breed = $_GET['Breed'];
        $Gender = $_GET['Gender'];
        $Birthday = $_GET['Birthday'];
        $Age = $_GET['Age'];
        $Weight = $_GET['Weight'];
        $Coat = $_GET['Coat'];
        $AntiVirus = $_GET['AntiVirus'];
        $PetPrice = $_GET['PetPrice'];
        
        // Display pet information
        echo "<p><strong>Pet ID:</strong> $Petid</p>";
        echo "<p><strong>Pet Name:</strong> $PetName</p>";
        echo "<p><strong>Breed:</strong> $Breed</p>";
        echo "<p><strong>Gender:</strong> $Gender</p>";
        echo "<p><strong>Birthday:</strong> $Birthday</p>";
        echo "<p><strong>Age:</strong> $Age</p>";
        echo "<p><strong>Weight:</strong> $Weight</p>";
        echo "<p><strong>Coat:</strong> $Coat</p>";
        echo "<p><strong>AntiVirus:</strong> $AntiVirus</p>";
        echo "<p><strong>Pet Price:</strong> $PetPrice</p>";
    } else {
        // If GET parameters are not set, display a message
        echo "<p>No pet information available.</p>";
    }
    ?>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
