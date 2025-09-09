
<?php
// PHP login logic here (as provided previously)
// Remember to implement password hashing for security!it
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";it
$db = "valet_system";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(trim($_POST["email"]));
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // IMPORTANT: For production, you MUST use password_hash() and password_verify()
        // Never store plain text passwords in the database.
        if ($user["password"] == $password) { // This line is for demonstration purposes.
        // The secure way: if (password_verify($password, $user["password"])) {
            $_SESSION["name"] = $user["name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"]  = $user["role"];
            $_SESSION["id"] = $user["id"];
            $_SESSION["contact"] = $user["contact"];

            if ($user["role"] === "admin") {
                header("Location: admin_dashboard.php");
            } elseif ($user["role"] === "customer") {
                header("Location: customer_home.php");
            } else { // Assuming 'staff' or other roles default to staff_dashboard
                
                header("Location: staff_dashboard.php");
            }
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Email not found!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Valet AI System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Theme colors for car parking feel */
            --primary-blue: #007bff; /* A standard, professional blue */
            --secondary-dark-blue: #0056b3; /* Darker blue for hover */
            --grey-background: #f8f9fa; /* Light grey for subtle contrast */
            --dark-text: #343a40; /* Dark grey for general text */
            --light-text: #6c757d; /* Lighter grey for hints */
            --error-red: #dc3545; /* Standard error red */
            --white: #ffffff;
            --overlay-color: rgba(0, 0, 0, 0.2); /* Darker overlay for text visibility */

            /* New: Colors for transparent inputs */
            --input-bg-transparent: rgba(255, 255, 255, 0.1); /* Very light, semi-transparent white */
            --input-border-transparent: rgba(255, 255, 255, 0.4); /* Semi-transparent white border */
            --input-placeholder-color: rgba(255, 255, 255, 0.7); /* Lighter placeholder */
            --input-text-color: var(--secondary-dark-blue); /* White text inside inputs */
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url('https://static.vecteezy.com/system/resources/thumbnails/049/483/652/small_2x/row-of-cars-in-a-parking-lot-photo.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: var(--overlay-color);
            z-index: 1;
        }

        form {
            background: rgba(255, 255, 255, 0.1); /* Make the form background itself slightly transparent */
            backdrop-filter: blur(20px); /* Add a stronger blur for a 'frosted glass' effect */
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.20); /* Enhance shadow for depth */
            width: 100%;
            max-width: 400px;
            z-index: 2;
            position: relative;
            animation: fadeInScale 0.8s ease-out forwards;
            border: 1px solid rgba(255, 255, 255, 0.1); /* Subtle border for the form */
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        h2 {
            font-size: 2.2em;
            color: var(--white); /* Heading color should be white */
            margin-bottom: 25px;
            font-weight: 700;
            text-align: center;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.4); /* Add text shadow for heading */
        }

        /* --- Input Field Changes --- */
        input {
            width: calc(100% - 20px);
            padding: 12px 10px;
            margin: 10px 0;
            
            /* Transparent background */
            background-color: var(--input-bg-transparent);
            
            /* Transparent border */
            border: 1px solid var(--input-border-transparent);
            
            border-radius: 8px;
            font-size: 1em;
            color: var(--input-text-color); /* Set text color to white */
            box-sizing: border-box;
            transition: border-color 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
        }

        /* Placeholder color for transparent inputs */
        input::placeholder {
            color: var(--input-placeholder-color);
            opacity: 1; /* Firefox default is lower opacity */
        }

        input:focus {
            outline: none;
            border-color: var(--primary-blue); /* Keep blue border on focus */
            background-color: rgba(255, 255, 255, 0.15); /* Slightly less transparent on focus */
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.35); /* More prominent focus glow */
        }
        /* --- End Input Field Changes --- */

        button {
            background-color: var(--primary-blue);
            color: var(--white);
            padding: 14px;
            width: 100%;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            margin-top: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2); /* Slightly softer shadow for buttons */
        }

        button:hover {
            background-color: var(--secondary-dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .error {
            color: var(--error-red);
            font-size: 0.95em;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 500;
            background-color: rgba(255, 255, 255, 0.2); /* Transparent background for error message */
            border-radius: 5px;
            padding: 8px;
            margin-left: -8px; /* Adjust margin to align with input fields */
            margin-right: -8px; /* Adjust margin to align with input fields */
        }

        .link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.95em;
            color: rgba(255, 255, 255, 0.8); /* Lighter color for better contrast */
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2); /* Subtle text shadow */
        }

        .link a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .link a:hover {
            color: var(--dark-blue); /* Use dark-blue for consistent hover */
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            form {
                padding: 30px;
                margin: 0 20px;
            }
            h2 {
                font-size: 1.8em;
            }
            input, button {
                padding: 10px;
                font-size: 1em;
            }
        }
    </style>
</head>
<body>

<form method="post">
    <h2>Login</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
    <div class="link">Don't have an account? <a href="signup.php">Sign up</a></div>
</form>

</body>
</html>