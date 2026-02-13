<?php
include 'db.php'; 

if (!isset($_GET['employee_id']) || !isset($_GET['month']) || !isset($_GET['year'])) {
    die("Invalid Access!");
}

$emp_id = $_GET['employee_id'];
$month = $_GET['month'];
$year = $_GET['year'];

$sql = "SELECT s.*, u.name, u.email FROM salary_details s 
        JOIN users u ON s.employee_id = u.id 
        WHERE s.employee_id = ? AND s.month = ? AND s.year = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isi", $emp_id, $month, $year);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) { die("Data not found!"); }

$net_salary = ($data['basic_salary'] + $data['bonus']) - $data['deduction'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip - <?php echo $data['name']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none; } }
        .payslip-box { border: 2px solid #eee; padding: 30px; border-radius: 10px; max-width: 800px; margin: 50px auto; }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="payslip-box bg-white shadow-sm">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">COMPANY NAME</h2>
                <p class="text-muted">Salary Statement for <?php echo $month.", ".$year; ?></p>
            </div>
            <hr>
            <div class="row mb-4">
                <div class="col-6">
                    <p class="mb-1"><strong>Employee Name:</strong> <?php echo $data['name']; ?></p>
                    <p class="mb-1"><strong>Employee ID:</strong> #<?php echo $emp_id; ?></p>
                </div>
                <div class="col-6 text-end">
                    <p class="mb-1"><strong>Date:</strong> <?php echo date('d-M-Y'); ?></p>
                    <p class="mb-1"><strong>Email:</strong> <?php echo $data['email']; ?></p>
                </div>
            </div>
            <table class="table table-bordered">
                <thead class="bg-light">
                    <tr><th>Description</th><th class="text-end">Amount (৳)</th></tr>
                </thead>
                <tbody>
                    <tr><td>Basic Salary</td><td class="text-end"><?php echo number_format($data['basic_salary'], 2); ?></td></tr>
                    <tr><td>Bonus</td><td class="text-end text-success">+ <?php echo number_format($data['bonus'], 2); ?></td></tr>
                    <tr><td>Deductions</td><td class="text-end text-danger">- <?php echo number_format($data['deduction'], 2); ?></td></tr>
                    <tr class="fw-bold fs-5 bg-light">
                        <td>Net Payable Salary</td>
                        <td class="text-end text-primary">৳ <?php echo number_format($net_salary, 2); ?></td>
                    </tr>
                </tbody>
            </table>
            <div class="text-center mt-5 no-print">
                <button onclick="window.print()" class="btn btn-dark px-5 shadow"><i class="fas fa-print"></i> PRINT PAYSLIP</button>
            </div>
        </div>
    </div>
</body>
</html>