<?php
session_start();
require("includes/common.php");
require("includes/config.php");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['total_amount'])) {
    header("location: cart.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$total = intval($_SESSION['total_amount']);

// Include Razorpay SDK
require('razorpay/Razorpay.php');
use Razorpay\Api\Api;

$api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
$razorpayOrderId = "";
$error = "";
$isSimulation = false;

try {
    // Check for MISSING or PARTIAL keys
    if (RAZORPAY_KEY_ID === 'YOUR_KEY_ID' || RAZORPAY_KEY_SECRET === 'YOUR_SECRET_KEY' || RAZORPAY_KEY_SECRET === 'xxxxxxxxxxxxxxxxxxxxxxxx') {
        // Enable Simulation Mode
        $isSimulation = true;
        // Create a dummy order ID
        $razorpayOrderId = "order_SIM_" . time();
        $_SESSION['razorpay_order_id'] = $razorpayOrderId;
        $error = null; 
    } else {
        // Real Razorpay Order Creation
        $orderData = [
            'receipt'         => 'rcpt_' . time(),
            'amount'          => $total * 100, // amount in paise
            'currency'        => 'INR',
            'payment_capture' => 1 // auto capture
        ];

        $razorpayOrder = $api->order->create($orderData);
        $razorpayOrderId = $razorpayOrder['id'];
        $_SESSION['razorpay_order_id'] = $razorpayOrderId;
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}

// Fetch user details for prefill
$user_query = "SELECT name, email, contact FROM users WHERE id = '$user_id'";
$user_res = mysqli_query($con, $user_query);
$user_data = mysqli_fetch_assoc($user_res);
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment Mode | VBM RASI Crackers</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<!-- Razorpay Library -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<style>
body{
    margin:0;
    min-height:100vh;
    background: linear-gradient(135deg, #0d0b21, #1b1836, #0d0b21);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color:#fff;
    display: flex;
    align-items: center;
    justify-content: center;
}

.payment-container{
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255,255,255,0.1);
    backdrop-filter: blur(20px);
    padding: 40px;
    border-radius: 25px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.6);
    text-align: center;
    max-width: 450px;
    width: 90%;
}

.mode-card{
    background: linear-gradient(145deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02));
    border: 1px solid rgba(255,255,255,0.1);
    padding: 25px;
    margin: 20px 0;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.mode-card:hover{
    background: rgba(255,255,255,0.12);
    transform: scale(1.05);
    border-color: #ff4d4d;
    box-shadow: 0 0 30px rgba(255, 77, 77, 0.3);
}

.mode-card h3{ margin: 0; color: #ff4d4d; font-weight: 700; letter-spacing: 1px; }
.mode-card p{ margin: 8px 0 0; font-size: 14px; opacity: 0.7; }

.amount-badge{
    font-size: 26px;
    font-weight: 800;
    background: #ff4d4d;
    padding: 10px 30px;
    border-radius: 50px;
    display: inline-block;
    margin-bottom: 25px;
    box-shadow: 0 5px 15px rgba(255, 77, 77, 0.4);
}

.back-link{
    color: #888;
    text-decoration: none;
    margin-top: 25px;
    display: block;
    font-weight: 600;
    transition: 0.3s;
}
.back-link:hover{ color: #fff; }
</style>
</head>

<body>

<div class="payment-container">
    <h2 style="font-weight: 800;">Secure Checkout</h2>










    <div class="mode-card" id="online-pay" onclick="startPayment()">
        <h3>💳 Online Payment</h3>
        <p>UPI, Cards, Netbanking (Razorpay)</p>
    </div>

    <div class="mode-card" id="cod-pay" onclick="payCOD()">
        <h3>🚚 Cash on Delivery</h3>
        <p>Order now, Pay at doorstep</p>
    </div>

    <a href="cart.php" class="back-link">← Cancel and return to cart</a>
</div>

<script>
const RAZORPAY_KEY = "<?= RAZORPAY_KEY_ID ?>"; 

function payCOD() {
    if(confirm("Confirm order with Cash on Delivery?")) {
        submitForm("COD", "cod_pay_" + Date.now(), "order_COD_" + Date.now());
    }
}

function startPayment() {
    <?php if ($error): ?>
    console.warn("Razorpay Backend Warning: Order creation failed: <?= $error ?>");
    alert("Razorpay Error: <?= $error ?>. Please check your API keys.");
    return; // Stop if order creation failed
    <?php endif; ?>






    var options = {
        "key": RAZORPAY_KEY,
        "amount": "<?= $total * 100 ?>", 
        "handler": function (response){
            submitForm("Online", response.razorpay_payment_id, response.razorpay_order_id, response.razorpay_signature);
        },
        "prefill": {
            "name": "<?= htmlspecialchars($user_data['name']) ?>",
            "email": "<?= htmlspecialchars($user_data['email']) ?>",
            "contact": "<?= htmlspecialchars($user_data['contact']) ?>",
            "method": "" 
        },
        "notes": {
            "payment_for": "Festival Crackers"
        },
        "theme": { "color": "#ff4d4d" }
    };

    // Only add order_id if it was successfully created
    var orderId = "<?= $razorpayOrderId ?>";
    if (orderId) {
        options.order_id = orderId;
    }
    
    try {
        var rzp1 = new Razorpay(options);
        rzp1.open();
    } catch (e) {
        alert("Fails to open Razorpay: " + e.message);
    }
}

function submitForm(mode, pay_id, ord_id, sig = "") {
    var form = document.createElement("form");
    form.method = "POST";
    form.action = "payment_success.php";
    
    var fields = {
        "payment_mode": mode,
        "razorpay_payment_id": pay_id,
        "razorpay_order_id": ord_id,
        "razorpay_signature": sig
    };

    for (var key in fields) {
        var input = document.createElement("input");
        input.type = "hidden";
        input.name = key;
        input.value = fields[key];
        form.appendChild(input);
    }

    document.body.appendChild(form);
    form.submit();
}
</script>

</body>
</html>
<?php exit; ?>
