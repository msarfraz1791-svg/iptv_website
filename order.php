
<?php include 'includes/header.php'; ?>

<section class="page-section">
    <h1>Subscription Order Form</h1>

    <p>Complete the form below to submit your subscription request.</p>

    <form action="submit_order.php" method="POST" class="order-form">

        <label>Customer Name</label>
        <input type="text" name="customer_name" placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>WhatsApp Number</label>
        <input type="tel" name="whatsapp" placeholder="Enter your WhatsApp number" required>

        <label>Subscription Plan</label>
        <select name="plan" required>
           <option value="1 Month - $25">1 Month - $25</option>
<option value="3 Months - $35">3 Months - $35</option>
<option value="6 Months - $65">6 Months - $65</option>
<option value="12 Months - $110">12 Months - $110</option>
        </select>

        <label>Select Device</label>
        <select name="device" required>
            <option value="">Select Device</option>
            <option value="Amazon Firestick">Amazon Firestick</option>
            <option value="Android TV">Android TV</option>
            <option value="Android TV Box">Android TV Box</option>
            <option value="NVIDIA Shield">NVIDIA Shield</option>
            <option value="ONN TV">ONN TV</option>
            <option value="Roku TV">Roku TV</option>
            <option value="Android Smartphone">Android Smartphone</option>
            <option value="iPhone">iPhone</option>
        </select>

        <label>Payment Method</label>
        <select name="payment_method" required>
            <option value="">Select Payment Method</option>
            <option value="Western Union">Western Union</option>
            <option value="WhatsApp Assistance">WhatsApp Assistance</option>
        </select>

        <button type="submit" class="order-btn">Submit Order</button>

    </form>
</section>

<?php include 'includes/footer.php'; ?>
