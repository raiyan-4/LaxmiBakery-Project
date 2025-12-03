<?php
// receipt.php

session_start();

// 1. Database se connect
include 'dbconnection.php';   // <-- is file me $conn hona chahiye

// 2. URL se order number lo
if (!isset($_GET['ordernumber']) || $_GET['ordernumber'] == '') {
    die("Order number missing.");
}

$orderNumber = mysqli_real_escape_string($con, $_GET['ordernumber']);

// 3. Order items + product info nikaalo
// tblorders + tblfood join
$orderItemsSql = "
    SELECT 
        o.*,
        f.ItemName,
        f.ItemPrice AS ProductPrice
    FROM tblorders AS o
    INNER JOIN tblfood AS f ON o.FoodId = f.ID
    WHERE o.OrderNumber = '$orderNumber'
      AND o.IsOrderPlaced = 1
";

$orderItemsRes = mysqli_query($con, $orderItemsSql);

if (!$orderItemsRes || mysqli_num_rows($orderItemsRes) == 0) {
    die("No items found for Order Number: " . htmlspecialchars($orderNumber));
}

// Sare rows array me daal do
$orderItems = [];
while ($row = mysqli_fetch_assoc($orderItemsRes)) {
    $orderItems[] = $row;
}

// 4. Common order details (pehli row se)
$first = $orderItems[0];

$orderDate     = $first['OrderDate'];
$paymentMethod = $first['CashonDelivery']; // Cash on Delivery / Online etc.

// Agar tum Subtotal, Tax, DeliveryCharge, GrandTotal future me fill karoge
// to unko yaha se read karenge, warna hum calculate karenge.
$dbSubtotal    = (float)$first['Subtotal'];
$dbTax         = (float)$first['Tax'];
$dbDelivery    = (float)$first['DeliveryCharge'];
$dbGrandTotal  = (float)$first['GrandTotal'];

// 5. Customer info (tbluser se) – UserId link
$customerName    = '';
$customerPhone   = '';
$customerEmail   = '';

if (!empty($first['UserId'])) {
    $userId = (int)$first['UserId'];

    $userSql = "
        SELECT FirstName, LastName, Email, MobileNumber
        FROM tbluser
        WHERE ID = $userId
        LIMIT 1
    ";
    $userRes = mysqli_query($con, $userSql);
    if ($userRes && mysqli_num_rows($userRes) > 0) {
        $u = mysqli_fetch_assoc($userRes);
        $customerName  = trim($u['FirstName'] . ' ' . $u['LastName']);
        $customerPhone = $u['MobileNumber'];
        $customerEmail = $u['Email'];
    }
}

// 6. Address (tblorderaddresses se) – Ordernumber link
$addressLine1 = $addressLine2 = $addressLine3 = $city = $landmark = '';

$addrSql = "
    SELECT *
    FROM tblorderaddresses
    WHERE Ordernumber = '$orderNumber'
    LIMIT 1
";
$addrRes = mysqli_query($con, $addrSql);
if ($addrRes && mysqli_num_rows($addrRes) > 0) {
    $a = mysqli_fetch_assoc($addrRes);
    $addressLine1 = $a['Flatnobuldngno'];
    $addressLine2 = $a['StreetName'];
    $addressLine3 = $a['Area'];
    $landmark     = $a['Landmark'];
    $city         = $a['City'];
}

// 7. Totals calculate karo (agar DB me nahi bhar rahe ho)
$calculatedSubtotal = 0;

foreach ($orderItems as $row) {
    $qty = (int)$row['Quantity'];

    // price kis se le? Agar ItemPrice column 0 hai, to tblfood ka ProductPrice use karo
    $price = (float)$row['ItemPrice'];
    if ($price <= 0) {
        $price = (float)$row['ProductPrice'];
    }

    $lineTotal = $qty * $price;
    $calculatedSubtotal += $lineTotal;
}

// Subtotal: agar DB me hai (non-zero) to use lo, warna calculated use karo
$subtotal = $dbSubtotal > 0 ? $dbSubtotal : $calculatedSubtotal;

// Tax, Delivery, Grand Total: abhi ke liye simple
$tax      = $dbTax;        // future me GST laga sakte ho
$delivery = $dbDelivery;   // future me delivery charge table se update kar sakte ho

$grandTotal = $dbGrandTotal > 0 ? $dbGrandTotal : ($subtotal + $tax + $delivery);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - <?= htmlspecialchars($orderNumber); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
        }
        .receipt-box {
            border: 1px solid #ccc;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .header h2, .header h3 {
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .no-print {
            margin-top: 20px;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body>

<div class="receipt-box">
    <div class="header">
        <div>
            <!-- Bakery details yaha apne hisaab se change karo -->
            <h2>Bikanerwala Nehrunagar</h2>
            <p>
                Nehrunagar, Ahmedabad<br>
                Phone: 9228601275<br>
                Email: bikanerwala@example.com
            </p>
        </div>
        <div class="text-right">
            <h3>Receipt</h3>
            <p>
                Order No: <?= htmlspecialchars($orderNumber); ?><br>
                Date: <?= htmlspecialchars($orderDate); ?><br>
                Payment: <?= htmlspecialchars($paymentMethod); ?>
            </p>
        </div>
    </div>

    <h4>Customer Details</h4>
    <p>
        <?php if ($customerName): ?>
            Name: <?= htmlspecialchars($customerName); ?><br>
        <?php endif; ?>
        <?php if ($customerPhone): ?>
            Phone: <?= htmlspecialchars($customerPhone); ?><br>
        <?php endif; ?>
        <?php if ($customerEmail): ?>
            Email: <?= htmlspecialchars($customerEmail); ?><br>
        <?php endif; ?>

        <?php if ($addressLine1 || $addressLine2 || $addressLine3 || $city || $landmark): ?>
            Address:<br>
            <?= htmlspecialchars($addressLine1); ?><br>
            <?= htmlspecialchars($addressLine2); ?><br>
            <?= htmlspecialchars($addressLine3); ?><br>
            <?php if ($landmark): ?>
                Landmark: <?= htmlspecialchars($landmark); ?><br>
            <?php endif; ?>
            <?= htmlspecialchars($city); ?><br>
        <?php endif; ?>
    </p>

    <h4>Order Items</h4>
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Price</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orderItems as $row): ?>
                <?php
                    $itemName = $row['ItemName'];
                    $qty      = (int)$row['Quantity'];

                    $price = (float)$row['ItemPrice'];
                    if ($price <= 0) {
                        $price = (float)$row['ProductPrice'];
                    }

                    $lineTotal = $qty * $price;
                ?>
                <tr>
                    <td><?= htmlspecialchars($itemName); ?></td>
                    <td class="text-right"><?= $qty; ?></td>
                    <td class="text-right"><?= number_format($price, 2); ?></td>
                    <td class="text-right"><?= number_format($lineTotal, 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h4 class="text-right">
        Subtotal: <?= number_format($subtotal, 2); ?><br>
        Tax: <?= number_format($tax, 2); ?><br>
        Delivery: <?= number_format($delivery, 2); ?><br>
        <strong>Total: <?= number_format($grandTotal, 2); ?></strong>
    </h4>

    <p>Thank you for your order! 🎂</p>
</div>

<div class="no-print">
    <button onclick="window.print()">🖨 Print Receipt</button>
    <p>
        Print pe click karo → <b>Save as PDF</b> select karo →  
        PDF ko WhatsApp / Email se customer ko bhej do.
    </p>
</div>

</body>
</html>
