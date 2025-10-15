<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar {
            height: 100vh; /* Set the height to 100% of the viewport height */
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1; /* Ensure the sidebar is above other content */
            overflow-y: auto; /* Allow scrolling if content exceeds viewport height */
            padding-top: 20px; 
            background-color: #592C2C !important; /* Background color */
            display: flex;
            flex-direction: column;
            transition: width 0.3s ease; /* Smooth transition effect for width change */
        }

        .sidebar-sticky {
            position: relative;
        }

        .nav-link {
            color: white !important; /* Font color */
            padding: 10px 20px;
            margin-bottom: 5px;
            transition: background-color 0.3s ease; /* Smooth transition effect for background color */
            border-radius: 10px;
        }

        .nav-link:hover {
            background-color: #8B4513 !important; /* Darker color on hover */
            text-decoration: none; /* Remove underline on hover */
        }

        /* Style for the Log Out link */
        .logout-link {
            color: white !important;
            margin-top: auto;
            padding: 10px 20px;
            text-align: center;
            width: 100%; /* Make the link full width */
            border-radius: 10px;
            border: 2px solid white; /* Add border */
        }

        /* Style for the active link */
        .active-link {
            background-color: #8B4513 !important; /* Darker color for active link */
        }

        .logo-link {
            display: block;
            margin-bottom: 20px;
            text-align: center;
        }

        .logo-link img {
            width: 150px;
            height: auto;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-md-block bg-light sidebar">
            <div class="sidebar-sticky">
                <a class="logo-link" href="home.php">
                    <img src="images/PETPRO-Recovered.png" alt="Logo">
                </a>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#profile">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#orders">My Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#reservation">My Reservation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About PetPro</a>
                    </li>
                </ul>
            </div>
            <!-- Log Out link at the bottom of the sidebar -->
            <div class="mt-auto">
                <a class="nav-link logout-link" href="#">Log Out</a>
            </div>
        </nav>

        <main role="main" class="col-md-10 ml-sm-auto col-lg-10 px-md-4">
            <!-- Profile section -->
            <section id="profile">
                <h2>Profile Section</h2>
                <p>This is the profile section.<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa</p>
            </section>

            <section id="orders">
                <h2>My Orders Section</h2>
                <p>This is the my orders section.<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa</p>
            </section>

            <section id="reservation">
                <h2>My Reservation Section</h2>
                <p>This is the my reservation section.<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa</p>
            </section>

            <section id="about">
                <h2>About PetPro Section</h2>
                <p>This is the about PetPro section.<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa<br>fa</p>
            </section>

        </main>
    </div>
</div>

<script>
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();

            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>

</body>
</html>
