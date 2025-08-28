<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Employee Payslip</h4>
        </div>
        <div class="card-body">
           <?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $fullname = htmlspecialchars($_POST['fullname']);
    $totalDays =  htmlspecialchars($_POST['totalDays']);
    $dailyRate =  htmlspecialchars($_POST['dailyRate']);
    $cash =  htmlspecialchars($_POST['cash']);


    $grossPay = $totalDays * $dailyRate;
    $tax = $grossPay * 0.02;         
    $SSS = $grossPay * 0.015;       
    $pagibig = 50;                   
    $cash_advance = 200;

    
    $total_deduction = $tax + $SSS + $pagibig + $cash_advance;
    
    $netPay = $grossPay - $total_deduction;
} else {
    echo "<div class='alert alert-danger'>No data received.</div>";
    exit();
}
?>





            <p class="lead">Here are the details you submitted:</p>
           
          <ul class="list-group">
    <li class="list-group-item"><strong>Employee Name:</strong> <?php echo $fullname; ?> </li>
    <li class="list-group-item"><strong>Total Days Worked:</strong> <?php echo "P$totalDays";?> </li>
    <li class="list-group-item"><strong>Daily Rate:</strong> <?=$dailyRate;?> </li>
    <li class="list-group-item"><strong>Gross Pay:</strong> <?=$grossPay;?> </li>
    <li class="list-group-item"><strong>Tax (2%):</strong> <?=$tax;?> </li>
    <li class="list-group-item"><strong>SSS (1.5%):</strong> <?=$SSS;?> </li>
    <li class="list-group-item"><strong>Pag-IBIG:</strong> <?=$pagibig;?> </li>
    <li class="list-group-item"><strong>Cash Advance:</strong> <?=$cash_advance;?> </li>
    <li class="list-group-item list-group-item-danger"><strong>Total Deductions:</strong> <?=$total_deduction;?> </li>
    <li class="list-group-item list-group-item-success"><strong>Total Net Pay:</strong> <?=$netPay;?> </li>
</ul>


            <div class="mt-4">
                <a href="index.php" class="btn btn-primary">Register Another Student</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>