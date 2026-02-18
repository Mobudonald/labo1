<?php
$methodUsed = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$input = $methodUsed === 'POST' ? $_POST : $_GET;

$name = trim($input['consumer_name'] ?? '');
$previousReading = $input['previous_reading'] ?? '';
$currentReading = $input['current_reading'] ?? '';
$customerType = $input['customer_type'] ?? 'Residential';

$error = '';
$result = null;

$hasSubmission = isset($input['consumer_name'])
    || isset($input['previous_reading'])
    || isset($input['current_reading'])
    || isset($input['customer_type']);

if ($hasSubmission) {
    if ($name === '' || $previousReading === '' || $currentReading === '' || $customerType === '') {
        $error = 'Please complete all form fields.';
    } elseif (!is_numeric($previousReading) || !is_numeric($currentReading)) {
        $error = 'Readings must be valid numbers.';
    } else {
        $previousReading = (float) $previousReading;
        $currentReading = (float) $currentReading;

        if ($currentReading < $previousReading) {
            $error = 'Invalid Reading: Current reading cannot be lower than previous.';
        } else {
            $usage = $currentReading - $previousReading;
            $ratePerKwh = $usage <= 200 ? 10.00 : 15.00;
            $baseCharge = $usage * $ratePerKwh;
            $surcharge = $customerType === 'Commercial' ? 500.00 : 0.00;
            $totalBill = $baseCharge + $surcharge;

            $result = [
                'name' => $name,
                'customer_type' => $customerType,
                'usage' => $usage,
                'rate' => $ratePerKwh,
                'total' => $totalBill,
            ];
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Eco-Friendly Electric Bill App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="eco.css" />
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h4 mb-3">Eco-Friendly Electric Bill App</h1>
                        <p class="text-muted mb-4">Enter meter readings to calculate the electricity bill.</p>

                        <form method="post" action="lab.php" class="row g-3">
                            <div class="col-12">
                                <label for="consumer_name" class="form-label">Consumer Name</label>
                                <input type="text" class="form-control" id="consumer_name" name="consumer_name"
                                    value="<?php echo htmlspecialchars($name); ?>" required>
                            </div>

                            <div class="col-12">
                                <label for="previous_reading" class="form-label">Previous Reading (kWh)</label>
                                <input type="number" class="form-control" id="previous_reading" name="previous_reading"
                                    step="0.01" min="0" value="<?php echo htmlspecialchars((string) $previousReading); ?>" required>
                            </div>

                            <div class="col-12">
                                <label for="current_reading" class="form-label">Current Reading (kWh)</label>
                                <input type="number" class="form-control" id="current_reading" name="current_reading"
                                    step="0.01" min="0" value="<?php echo htmlspecialchars((string) $currentReading); ?>" required>
                            </div>

                            <div class="col-12">
                                <label for="customer_type" class="form-label">Customer Type</label>
                                <select id="customer_type" name="customer_type" class="form-select" required>
                                    <option value="Residential" <?php echo $customerType === 'Residential' ? 'selected' : ''; ?>>Residential</option>
                                    <option value="Commercial" <?php echo $customerType === 'Commercial' ? 'selected' : ''; ?>>Commercial</option>
                                </select>
                            </div>

                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Calculate via POST</button>
                                <button type="submit" formmethod="get" class="btn btn-outline-secondary">Calculate via GET</button>
                            </div>
                        </form>

                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger mt-4 mb-0" role="alert">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($result !== null): ?>
                            <div class="mt-4">
                                <h2 class="h5">Billing Result</h2>
                                <ul class="list-group">
                                    <li class="list-group-item"><strong>Consumer Name:</strong> <?php echo htmlspecialchars($result['name']); ?></li>
                                    <li class="list-group-item"><strong>Customer Type:</strong> <?php echo htmlspecialchars($result['customer_type']); ?></li>
                                    <li class="list-group-item"><strong>Usage (kWh):</strong> <?php echo number_format($result['usage'], 2); ?></li>
                                    <li class="list-group-item"><strong>Rate per kWh:</strong> ₱<?php echo number_format($result['rate'], 2); ?></li>
                                    <li class="list-group-item"><strong>Total Bill:</strong> ₱<?php echo number_format($result['total'], 2); ?></li>
                                </ul>
                                <p class="text-muted small mt-2 mb-0">Submitted using <?php echo htmlspecialchars($methodUsed); ?> method.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
