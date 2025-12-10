<?php
include('includes/config.php');
if (isset($_REQUEST['bkid'])) {
    $bid = intval($_GET['bkid']);
    $sql = "SELECT * FROM tblbooking b JOIN tbltourpackages p ON b.PackageId = p.PackageId JOIN tblusers u ON  b.UserEmail=u.EmailId WHERE BookingId=:bid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':bid', $bid, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetch(PDO::FETCH_OBJ);
} else {
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .main-div {
            display: flex;
            justify-content: space-evenly;
        }

        .ticket {
            border: 1px solid #ddd;
            padding: 20px;
            max-width: 600px;
            margin: 20px auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .ticket-header {
            border-bottom: 2px solid #000;
            text-align: center;
            margin-bottom: 20px;
        }

        .ticket-details {
            display: flex;
            flex-wrap: wrap;
            flex-direction: column;
            margin-bottom: 20px;
            width: 48%;
        }

        .ticket-details div {
            width: 100%;
            box-sizing: border-box;
            padding: 0 10px 10px 10px;
        }

        .ticket-image {
            text-align: center;
            margin-bottom: 20px;
            width: 48%;
        }

        .ticket-image img {
            max-width: 100%;
            height: 100%;
        }

        .ticket-footer {
            border-top: 2px solid #000;
            text-align: center;
        }

        .print-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="ticket">
        <div class="ticket-header">
            <h1>Tour & Travel Ticket</h1>
        </div>
        <div class="main-div">
            <?php if ($results) { ?>
                <div class="ticket-image">
                    <img id="package-image" src="admin/pacakgeimages/<?php echo htmlspecialchars($results->PackageImage); ?>" alt="Package Image" />
                </div>
                <div class="ticket-details">
                    <div>
                        <strong>Booking ID:</strong>
                        <span id="booking-id">#BK-<?php echo htmlspecialchars($results->BookingId); ?></span>
                    </div>
                    <div>
                        <strong>Name:</strong>
                        <span id="name"><?php echo htmlspecialchars($results->FullName); ?></span>
                    </div>
                    <div>
                        <strong>Package Name:</strong>
                        <span id="package-name"><?php echo htmlspecialchars($results->PackageName); ?></span>
                    </div>
                    <div>
                        <strong>Package Price:</strong>
                        Rs. <span id="package-price"><?php echo htmlspecialchars($results->PackagePrice); ?></span> per day
                    </div>
                    <div>
                        <strong>From Date:</strong>
                        <span id="from-date"><?php echo htmlspecialchars($results->FromDate); ?></span>
                    </div>
                    <div>
                        <strong>To Date:</strong>
                        <span id="to-date"><?php echo htmlspecialchars($results->ToDate); ?></span>
                    </div>
                    <div>
                        <strong>Total Price:</strong>
                        Rs. <span id="total-price">0</span>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="ticket-footer">
            <p>Thank you for choosing our service!</p>
        </div>
    </div>
    <button class="print-button" onclick="window.print()">Print Ticket</button>

    <script>
        function calculateTotalPrice() {
            const packagePrice = parseFloat(document.getElementById('package-price').innerText);
            const fromDate = new Date(document.getElementById('from-date').innerText);
            const toDate = new Date(document.getElementById('to-date').innerText);
            const timeDiff = toDate.getTime() - fromDate.getTime();
            const numberOfDays = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1;
            const totalPrice = numberOfDays * packagePrice;
            document.getElementById('total-price').innerText = totalPrice.toFixed(2);
        }
        window.onload = calculateTotalPrice;
    </script>
</body>

</html>