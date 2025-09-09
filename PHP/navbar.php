<html>
    <head>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    
        <style>
            :root {
            /* Color Palette */
            --primary-blue: #3498db;
            --secondary-dark-blue: #2980b9;
            --accent-yellow: #f1c40f;
            --text-dark: #2c3e50;
            --text-medium: #555;
            --text-light: #888;
            --bg-light: #f4f6f8;
            --bg-gradient-start: #eef1f6;
            --bg-gradient-end: #dce4ee;
            --card-bg: #ffffff;
            --header-bg: #2c3e50;
            --border-light: #e0e6ee;
            --shadow-light: rgba(0, 0, 0, 0.08);
            --shadow-medium: rgba(0, 0, 0, 0.12);
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--bg-gradient-start), var(--bg-gradient-end));
            margin: 0;
            padding: 0;
            color: var(--text-dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
            header {
            background: var(--header-bg);
            color: var(--white);
            padding: 15px 40px; /* Adjusted padding */
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px var(--shadow-medium); /* Enhanced shadow */
            position: sticky; /* Make header sticky */
            top: 0;
            z-index: 1000; /* Ensure it stays on top */
        }

        header .logo {
            font-size: 1.8em;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        header .logo i {
            margin-right: 10px;
            color: var(--accent-yellow); /* Accent color for logo icon */
        }

        nav a {
            color:white;
            margin-left: 25px; /* Increased spacing */
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease-in-out, transform 0.2s ease-in-out; /* Smooth transitions */
            position: relative; /* For underline effect */
            padding-bottom: 5px; /* Space for underline */
        }

        nav a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background-color: var(--accent-yellow);
            transition: width 0.3s ease-in-out;
        }

        nav a:hover {
            color: var(--accent-yellow);
            transform: translateY(-2px); /* Slight lift on hover */
        }

        nav a:hover::after {
            width: 100%;
        }
        header .logo {
            font-size: 1.8em;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        header .logo i {
            margin-right: 10px;
            color: var(--accent-yellow); /* Accent color for logo icon */
        }
        nav a {
            color:white;
            margin-left: 25px; /* Increased spacing */
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease-in-out, transform 0.2s ease-in-out; /* Smooth transitions */
            position: relative; /* For underline effect */
            padding-bottom: 5px; /* Space for underline */
        }

        nav a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background-color: var(--accent-yellow);
            transition: width 0.3s ease-in-out;
        }

        nav a:hover {
            color: var(--accent-yellow);
            transform: translateY(-2px); /* Slight lift on hover */
        }

        nav a:hover::after {
            width: 100%;
        }
        </style>
    </head>
    <body>
        <header>
            <a href="customer_home.php" class="logo">
                <i class="fas fa-parking"></i><p style="color: white;margin:0;">Valet AI</p> 
            </a>
            <nav>
                <a href="notifications.php">Status</a>
                <a href="profile.php">Profile</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>
    </body>
</html>