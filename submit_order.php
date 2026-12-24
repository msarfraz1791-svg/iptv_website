
<?php

include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $whatsapp = trim($_POST['whatsapp']);
    $plan = $_POST['plan'];
    $device = $_POST['device'];
    $payment_method = $_POST['payment_method'];

    $stmt = $conn->prepare(
        "INSERT INTO orders 
        (customer_name, email, whatsapp, plan, device, payment_method)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssss",
        $customer_name,
        $email,
        $whatsapp,
        $plan,
        $device,
        $payment_method
    );

    if ($stmt->execute()) {
        echo "<h2>Order Submitted Successfully!</h2>";
        echo "<p>Thank you for your order. We will contact you soon.</p>";
        echo '<a href="index.php">Back to Home</a>';
    } else {
        echo "Error submitting order: " . $stmt->error;
    }

    $stmt->close();

} else {
    header("Location: order.php");
    exit();
}

$conn->close();

?>
