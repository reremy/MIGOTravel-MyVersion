<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Payment Method</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
    body {
        font-family: sans-serif;
    }

    .payment-options {
        margin-top: 20px;
    }

    .payment-option {
        margin-bottom: 10px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        display: flex;
        align-items: center;
    }

    .payment-option-text {
        margin-left: 10px;
    }
    </style>
</head>

<body>

    <form action="payment_details.php" method="POST">
        <input type="hidden" name="package" value="<?= $_POST['package'] ?>">
        <input type="hidden" name="totalPrice" value="<?= $_POST['totalPrice'] ?>">
        <input type="hidden" name="pax" value="<?= $_POST['pax'] ?>">
        <input type="hidden" name="accommodation" value="<?= $_POST['accommodation'] ?>">



        <body>

            <h2>How do you want to pay?</h2>
            <form action="">

                <p>credit card</p>
                <p>paypal</p>
                <button type="submit">Next</button>

            </form>

    </form>
</body>

</html>