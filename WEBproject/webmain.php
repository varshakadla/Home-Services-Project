<?php
// Step 1: Establish a connection to MySQL database
$servername = "localhost"; // MySQL server hostname
$username = "root"; // MySQL username (default for XAMPP)
$password = ""; // MySQL password (default for XAMPP)
$database = "servitech_db"; // Name of your database
$conn = new mysqli($servername, $username, $password, $database);

// Check if the connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 2: Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate user input
    $customer_name = htmlspecialchars($_POST["customer-name"]);
    $service_type = htmlspecialchars($_POST["service-type"]);
    $contact_number = htmlspecialchars($_POST["contact-number"]);

    // Step 3: Prepare and execute SQL statement to insert data into the 'bookings' table
    $sql = "INSERT INTO bookings (customer_name, service_type, contact_number) VALUES (?, ?, ?)";
    
    // Prepare the SQL statement
    $stmt = $conn->prepare($sql);
    
    // Bind parameters
    $stmt->bind_param("sss", $customer_name, $service_type, $contact_number);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Booking successful!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Step 4: Close MySQL connection
$conn->close();
?>
