<?php
require("includes/common.php");
require("includes/config.php");
require("admin_auth.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = mysqli_real_escape_string($con, $_POST['order_id']);
    $action = mysqli_real_escape_string($con, $_POST['action']);
    
    // Fetch order details
    $order_query = "SELECT orders.*, users.name as user_name, users.email as user_email 
                    FROM orders 
                    JOIN users ON orders.user_id = users.id 
                    WHERE orders.id = '$order_id'";
    $order_res = mysqli_query($con, $order_query);
    $order_data = mysqli_fetch_assoc($order_res);

    if (!$order_data) {
        header("Location: admin_dashboard.php?error=order_not_found");
        exit();
    }

    $total_amount = $order_data['total_amount'];
    $user_email = $order_data['user_email'];
    $user_name = $order_data['user_name'];
    $status = "";
    $shipping_view = "N/A";
    $delivery_view = "N/A";
    $shipping_date_db = "NULL";
    $delivery_date_db = "NULL";

    if ($action == "accept") {
        if ($total_amount < 500) {
            header("Location: admin_dashboard.php?error=low_amount");
            exit();
        }
        $status = "Accepted";
        $shipping_view = $_POST['shipping_date'];
        $delivery_view = $_POST['delivery_date'];
        $shipping_date_db = "'" . mysqli_real_escape_string($con, $shipping_view) . "'";
        $delivery_date_db = "'" . mysqli_real_escape_string($con, $delivery_view) . "'";
    } elseif ($action == "reject") {
        $status = "Rejected";
    }

    // Update Order Status in Database
    $update_query = "UPDATE orders SET status = '$status', shipping_date = $shipping_date_db, delivery_date = $delivery_date_db WHERE id = '$order_id'";
    
    if (mysqli_query($con, $update_query)) {
        // Fetch Items for Email Table
        $items_q = "SELECT order_items.*, item.name, item.code 
                    FROM order_items 
                    JOIN item ON order_items.item_id = item.id 
                    WHERE order_id = '$order_id'";
        $items_res = mysqli_query($con, $items_q);
        
        $items_html = "";
        while($item = mysqli_fetch_assoc($items_res)) {
            $items_html .= "
            <tr>
                <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$item['code']} - {$item['name']}</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: center;'>{$item['quantity']}</td>
                <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: right;'>₹ " . number_format($item['price'] * $item['quantity']) . "</td>
            </tr>";
        }

        // Email Configuration
        $to = $user_email;
        $subject = "Order #{$order_data['invoice_no']} Status: {$status} | " . STORE_NAME;
        
        // HTML Email Template
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: " . STORE_NAME . " <" . STORE_EMAIL . ">" . "\r\n";

        $status_color = ($status == 'Accepted') ? '#28a745' : '#d32f2f';
        
        $message = "
        <html>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 10px; overflow: hidden;'>
                <div style='background: #1a0b00; color: #ff9800; padding: 20px; text-align: center;'>
                    <h1 style='margin: 0; font-size: 24px;'>" . STORE_NAME . "</h1>
                    <p style='margin: 5px 0 0;'>Official Order Notification</p>
                </div>
                
                <div style='padding: 20px;'>
                    <p>Dear <strong>$user_name</strong>,</p>
                    <p>Your order status has been updated to: <span style='color: $status_color; font-weight: bold; font-size: 18px;'>$status</span></p>
                    
                    " . ($status == 'Rejected' ? "<p style='color: #d32f2f;'>We regret to inform you that your order could not be processed at this time. This usually happens if the total order value is below our minimum threshold of ₹500 or due to stock unavailability.</p>" : "<p style='color: #28a745;'>Great news! Your order has been accepted and is being prepared for shipment.</p>") . "

                    <div style='background: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                        <h3 style='margin-top: 0; color: #1a0b00;'>Order Summary</h3>
                        <table style='width: 100%; font-size: 14px;'>
                            <tr><td><strong>Invoice No:</strong></td><td>{$order_data['invoice_no']}</td></tr>
                            <tr><td><strong>Order Date:</strong></td><td>" . date('d M Y', strtotime($order_data['order_date'])) . "</td></tr>
                            <tr><td><strong>Payment Mode:</strong></td><td>{$order_data['payment_mode']}</td></tr>
                            " . ($status == 'Accepted' ? "
                            <tr><td><strong>Shipping Date:</strong></td><td>$shipping_view</td></tr>
                            <tr><td><strong>Delivery Date:</strong></td><td>$delivery_view</td></tr>" : "") . "
                        </table>
                    </div>

                    <h3 style='color: #1a0b00;'>Items Ordered</h3>
                    <table style='width: 100%; border-collapse: collapse; font-size: 14px;'>
                        <thead>
                            <tr style='background: #eee;'>
                                <th style='padding: 10px; text-align: left;'>Cracker Name</th>
                                <th style='padding: 10px; text-align: center;'>Qty</th>
                                <th style='padding: 10px; text-align: right;'>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            $items_html
                            <tr>
                                <td colspan='2' style='padding: 15px 10px; font-weight: bold; text-align: right;'>Grand Total:</td>
                                <td style='padding: 15px 10px; font-weight: bold; text-align: right; color: #d32f2f; font-size: 18px;'>₹ " . number_format($total_amount) . "</td>
                            </tr>
                        </tbody>
                    </table>

                    <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #777;'>
                        <p><strong>Shop Details:</strong><br>
                        " . STORE_NAME . "<br>
                        " . STORE_ADDRESS . "<br>
                        Phone: " . STORE_PHONE . "<br>
                        Email: " . STORE_EMAIL . "</p>
                        <p>This is an automated message. Please do not reply directly to this email.</p>
                    </div>
                </div>
            </div>
        </body>
        </html>";

        // Send Email
        @mail($to, $subject, $message, $headers);

        header("Location: admin_dashboard.php?success=order_" . strtolower($status));
    } else {
        header("Location: admin_dashboard.php?error=update_failed");
    }
}
?>
