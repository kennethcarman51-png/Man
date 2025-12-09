<?php
// Start PHP — check if form submitted
$receipt_html = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Prices
    $priceCheeseburger = 120;
    $priceBaconBurger  = 150;
    $priceVeggieBurger = 110;

    // get quantities
    $qty_cb = isset($_POST["qty_cheeseburger"])   ? (int)$_POST["qty_cheeseburger"]   : 0;
    $qty_bb = isset($_POST["qty_baconburger"])   ? (int)$_POST["qty_baconburger"]   : 0;
    $qty_vb = isset($_POST["qty_veggieburger"])  ? (int)$_POST["qty_veggieburger"]  : 0;

    $items = [];
    $total = 0;

    if (isset($_POST["type"]) && in_array("cheeseburger", $_POST["type"]) && $qty_cb > 0) {
        $items[] = "Cheeseburger × $qty_cb = ₱" . ($qty_cb * $priceCheeseburger);
        $total += $qty_cb * $priceCheeseburger;
    }
    if (isset($_POST["type"]) && in_array("baconburger", $_POST["type"]) && $qty_bb > 0) {
        $items[] = "Bacon Burger × $qty_bb = ₱" . ($qty_bb * $priceBaconBurger);
        $total += $qty_bb * $priceBaconBurger;
    }
    if (isset($_POST["type"]) && in_array("veggieburger", $_POST["type"]) && $qty_vb > 0) {
        $items[] = "Veggie Burger × $qty_vb = ₱" . ($qty_vb * $priceVeggieBurger);
        $total += $qty_vb * $priceVeggieBurger;
    }

    if (empty($items)) {
        $receipt_html = "<p><strong>Please select at least one burger and quantity.</strong></p>";
    } else {
        // Build receipt HTML
        $receipt_html  = "<h2>Order Receipt</h2>";
        $receipt_html .= "<p><strong>Customer:</strong> " . htmlspecialchars($_POST["firstName"] . " " . $_POST["lastName"]) . "</p>";
        $receipt_html .= "<p><strong>Email:</strong> " . htmlspecialchars($_POST["email"]) . "</p>";
        $receipt_html .= "<p><strong>Contact:</strong> " . htmlspecialchars($_POST["contact"]) . "</p>";
        $receipt_html .= "<p><strong>Burger Size:</strong> " . htmlspecialchars($_POST["size"] ?? "") . "</p>";
        $receipt_html .= "<p><strong>Ordered Items:</strong></p><ul>";
        foreach ($items as $it) {
            $receipt_html .= "<li>$it</li>";
        }
        $receipt_html .= "</ul>";
        $receipt_html .= "<p><strong>Total: ₱$total</strong></p>";
        $receipt_html .= "<p><strong>Additional Note:</strong> " . nl2br(htmlspecialchars($_POST["notes"] ?? "")) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Burger Order Form (PHP)</title>
    <style>
        html, body { margin:0; padding:0; min-height:100%; }
        body {
            font-family: Arial, sans-serif;
            font-size: 20px;
            font-style: italic;
            background: url('ihh.jpg') no-repeat center center fixed;
            background-size: cover;
            padding: 20px;
            color: #333;
        }
        form {
            background-color: rgba(255,255,255,0.95);
            border: 2px solid #000;
            padding: 30px;
            width: 700px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            border-radius: 10px;
            margin: auto;
        }
        label, input, select, textarea {
            display: block;
            width: 100%;
            margin-bottom: 20px;
            font-size: 20px;
        }
        input[type="radio"], input[type="checkbox"] {
            display: inline-block;
            width: auto;
            margin-right: 10px;
        }
        .flavor-qty {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .flavor-qty input[type="number"] {
            width: 100px;
            margin-left: 20px;
        }
        button {
            font-size: 20px;
            padding: 10px 20px;
            background-color: #e03e00;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #b73200;
        }
        #receipt {
            max-width: 700px;
            margin: 20px auto;
            background: rgba(255,255,255,0.95);
            padding: 20px;
            border: 2px solid #000;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<?php if (empty($receipt_html)): ?>
  <form method="post" action="">
    <h1>Burger Order Form</h1>

    <label for="firstName">First Name:</label>
    <input type="text" id="firstName" name="firstName" required>

    <label for="lastName">Last Name:</label>
    <input type="text" id="lastName" name="lastName" required>

    <label for="email">Email Address:</label>
    <input type="email" id="email" name="email" required>

    <label for="contact">Contact Number:</label>
    <input type="tel" id="contact" name="contact" required>

    <label>Burger Size:</label>
    <label><input type="radio" name="size" value="Small" required> Small</label>
    <label><input type="radio" name="size" value="Medium"> Medium</label>
    <label><input type="radio" name="size" value="Large"> Large</label>

    <label>Type of Burger and Quantity:</label>
    <div class="flavor-qty">
      <input type="checkbox" name="type[]" value="cheeseburger">
      Cheeseburger (₱120)
      <input type="number" name="qty_cheeseburger" min="0" value="0">
    </div>
    <div class="flavor-qty">
      <input type="checkbox" name="type[]" value="baconburger">
      Bacon Burger (₱150)
      <input type="number" name="qty_baconburger" min="0" value="0">
    </div>
    <div class="flavor-qty">
      <input type="checkbox" name="type[]" value="veggieburger">
      Veggie Burger (₱110)
      <input type="number" name="qty_veggieburger" min="0" value="0">
    </div>

    <label for="notes">Additional Note:</label>
    <textarea id="notes" name="notes"></textarea>

    <button type="submit">Submit Order</button>
  </form>
<?php else: ?>
  <div id="receipt">
    <?php echo $receipt_html; ?>
  </div>
<?php endif; ?>

</body>
</html>
