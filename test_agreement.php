<?php


// Check if form was submitted or if data is available
if (isset($_GET['id'])) {

    $data['id'] = $_GET['id'];
    $data['action'] = "get_lead";
$api_url = 'http://localhost/suitecrm7/index.php?entryPoint=CustomEntryPoint';
$curl = curl_init($api_url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
$response = curl_exec($curl);
curl_close($curl);
// print_r($response);
$lead =  json_decode($response, true);
// print_r($lead);
    

   
}

// Helper functions

?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Agreement - Black Pearl Limousine</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .agreement-header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }

        .agreement-header h1 {
            color: #2c3e50;
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .agreement-header .subtitle {
            color: #7f8c8d;
            font-size: 1.1em;
            margin-bottom: 20px;
        }

        .agreement-header .logo {
            font-family: 'Herr Von Muellerhoff', cursive;
            font-size: 3em;
            color: #ec268f;
            margin-bottom: 15px;
        }

        .info-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 4px solid #3498db;
        }

        .info-card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.3em;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 10px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .info-label {
            font-weight: 600;
            color: #34495e;
        }

        .info-value {
            color: #7f8c8d;
        }

        .service-summary {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 4px solid #27ae60;
        }

        .service-summary h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.5em;
            text-align: center;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .summary-item {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .summary-label {
            font-size: 0.9em;
            color: #7f8c8d;
            margin-bottom: 5px;
        }

        .summary-value {
            font-size: 1.2em;
            font-weight: 600;
            color: #2c3e50;
        }

        .payment-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 4px solid #e74c3c;
        }

        .payment-section h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.5em;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #34495e;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }

        .card-input {
            font-family: monospace;
        }

        .signature-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 4px solid #9b59b6;
        }

        .signature-section h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.5em;
            text-align: center;
        }

        .signature-pad {
            border: 2px dashed #bdc3c7;
            border-radius: 8px;
            width: 100%;
            height: 200px;
            background: #f8f9fa;
            cursor: crosshair;
            margin-bottom: 15px;
        }

        .signature-controls {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 15px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-success:hover {
            background: #229954;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .terms-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .terms-section h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.3em;
        }

        .terms-text {
            font-size: 0.9em;
            color: #7f8c8d;
            line-height: 1.6;
            max-height: 200px;
            overflow-y: auto;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 20px 0;
        }

        .checkbox-group input[type="checkbox"] {
            margin-top: 5px;
        }

        .checkbox-group label {
            font-weight: 600;
            color: #34495e;
        }

        .action-buttons {
            text-align: center;
            padding: 30px 0;
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .agreement-header {
                padding: 20px;
            }

            .agreement-header h1 {
                font-size: 2em;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .info-section {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="agreement-header">
            <div class="logo">Black Pearl</div>
            <h1>Service Agreement</h1>
            <p class="subtitle">Transportation Service Agreement & Payment Authorization</p>
        </div>

        <!-- Customer Information -->
        <div class="info-section">
            <div class="info-card">
                <h3><i class="fas fa-user"></i> Customer Information</h3>
                <div class="info-item">
                    <span class="info-label">Name:</span>
                    <span class="info-value"><?php echo htmlspecialchars($lead['first_name'] . ' ' . $lead['last_name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($lead['email']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Phone:</span>
                    <span class="info-value"><?php echo htmlspecialchars($lead['phone']); ?></span>
                </div>
            </div>

            <div class="info-card">
                <h3><i class="fas fa-map-marker-alt"></i> Trip Details</h3>
                <div class="info-item">
                    <span class="info-label">Pickup:</span>
                    <span class="info-value"><?php echo htmlspecialchars($lead['pickup']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Destination:</span>
                    <span class="info-value"><?php echo htmlspecialchars($lead['destination']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Date:</span>
                    <span class="info-value"><?php echo htmlspecialchars($lead['pickup_date']); ?></span>
                </div>
            </div>

            <div class="info-card">
                <h3><i class="fas fa-car"></i> Service Details</h3>
                <div class="info-item">
                    <span class="info-label">Service Type:</span>
                    <span class="info-value"><?php echo htmlspecialchars($lead['service_type']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Passengers:</span>
                    <span class="info-value"><?php echo htmlspecialchars($lead['passengers']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Duration:</span>
                    <span class="info-value"><?php echo htmlspecialchars($lead['service_length']); ?> hours</span>
                </div>
            </div>
        </div>

        <!-- Service Summary -->
        <div class="service-summary">
            <h3><i class="fas fa-calculator"></i> Service Summary</h3>
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-label">Distance</div>
                    <div class="summary-value"><?php echo htmlspecialchars($lead['distance']); ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Travel Time</div>
                    <div class="summary-value"><?php echo htmlspecialchars($lead['duration']); ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Base Rate</div>
                    <div class="summary-value"><?php echo htmlspecialchars($lead['rate']); ?>/hour</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Total Amount</div>
                    <div class="summary-value" style="color: #e74c3c; font-size: 1.5em;"><?php echo htmlspecialchars($lead['total_price']); ?></div>
                </div>
            </div>
        </div>

        <!-- Payment Information -->
        <div class="payment-section">
            <h3><i class="fas fa-credit-card"></i> Payment Information</h3>
            <form id="payment-form" method="POST" action="">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($_GET['id']); ?>">
                

                <div class="form-row">
                    <div class="form-group">
                        <label for="card_name">Cardholder Name</label>
                        <input type="text" id="card_name" name="card_name" required placeholder="John Doe">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="card_number">Card Number</label>
                        <input type="text" id="card_number" name="card_number" required placeholder="1234 5678 9012 3456" maxlength="19" class="card-input">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="expiry">Expiration Date</label>
                        <input type="text" id="expiry" name="expiry" required placeholder="MM/YY" maxlength="5">
                    </div>
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" id="cvv" name="cvv" required placeholder="123" maxlength="4">
                    </div>
                </div>
            </form>
        </div>

        <!-- Digital Signature -->
        <div class="signature-section">
            <h3><i class="fas fa-signature"></i> Digital Signature</h3>
            <canvas id="signature-pad" class="signature-pad" width="800" height="200"></canvas>
            <div class="signature-controls">
                <button type="button" class="btn btn-secondary" id="clear-signature">Clear</button>
                <button type="button" class="btn btn-primary" id="save-signature">Save Signature</button>
            </div>
            <input type="hidden" id="signature-data" name="signature_data">
        </div>

        <!-- Terms and Conditions -->
        <div class="terms-section">
            <h3><i class="fas fa-file-contract"></i> Terms and Conditions</h3>
            <div class="terms-text">
                <p><strong>1. Service Agreement:</strong> By signing this agreement, you acknowledge and accept all terms and conditions for transportation services provided by Black Pearl Limousine.</p>

                <p><strong>2. Payment Terms:</strong> Full payment is due at the time of booking. All charges are final and non-refundable unless cancelled 24 hours in advance.</p>

                <p><strong>3. Liability:</strong> Black Pearl Limousine is not responsible for lost or damaged items, delays due to traffic, weather, or other unforeseen circumstances.</p>

                <p><strong>4. Conduct:</strong> Passengers are expected to conduct themselves appropriately. Any damage to the vehicle or excessive cleaning required will result in additional charges.</p>

                <p><strong>5. Cancellation Policy:</strong> Cancellations must be made at least 24 hours in advance. Late cancellations will incur a 50% cancellation fee.</p>

                <p><strong>6. Agreement:</strong> This agreement constitutes the entire understanding between the parties and supersedes all prior agreements.</p>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="accept-terms" name="accept_terms" required>
                <label for="accept-terms">I have read, understood, and agree to the terms and conditions above.</label>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <div class="button-group">
                <button type="button" class="btn btn-secondary" onclick="window.history.back()">Back</button>
                <button type="submit" form="payment-form" name="submit_agreement" class="btn btn-success">Complete Agreement</button>
                <button type="button" class="btn btn-primary" onclick="window.print()">Print Agreement</button>
            </div>
        </div>
    </div>

    <script>
        // Card number formatting
        document.getElementById('card_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formatted = value.replace(/(\d{4})(?=\d)/g, '$1 ');
            e.target.value = formatted;
        });

        // Expiry date formatting
        document.getElementById('expiry').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // CVV formatting
        document.getElementById('cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        });

        // Signature pad functionality
        const canvas = document.getElementById('signature-pad');
        const ctx = canvas.getContext('2d');
        let drawing = false;

        // Set canvas size
        function resizeCanvas() {
            const rect = canvas.getBoundingClientRect();
            canvas.width = rect.width;
            canvas.height = rect.height;
            ctx.strokeStyle = '#000';
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
        }

        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        // Drawing functions
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);

        canvas.addEventListener('touchstart', handleTouch);
        canvas.addEventListener('touchmove', handleTouch);
        canvas.addEventListener('touchend', stopDrawing);

        function startDrawing(e) {
            drawing = true;
            draw(e);
        }

        function draw(e) {
            if (!drawing) return;

            e.preventDefault();
            const rect = canvas.getBoundingClientRect();
            const x = (e.clientX || e.touches[0].clientX) - rect.left;
            const y = (e.clientY || e.touches[0].clientY) - rect.top;

            ctx.lineTo(x, y);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(x, y);
        }

        function stopDrawing() {
            drawing = false;
            ctx.beginPath();
        }

        function handleTouch(e) {
            e.preventDefault();
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent('mousemove', {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(mouseEvent);
        }

        // Clear signature
        document.getElementById('clear-signature').addEventListener('click', function() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        });

        // Save signature
        document.getElementById('save-signature').addEventListener('click', function() {
            const signatureData = canvas.toDataURL();
            document.getElementById('signature-data').value = signatureData;
            alert('Signature saved successfully!');
        });

        // Form validation
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            const requiredFields = ['card_name', 'card_number', 'expiry', 'cvv'];
            let isValid = true;

            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    input.style.borderColor = '#e74c3c';
                    isValid = false;
                } else {
                    input.style.borderColor = '#27ae60';
                }
            });

            // Check signature
            const signatureData = document.getElementById('signature-data').value;
            if (!signatureData) {
                alert('Please provide your signature.');
                isValid = false;
            }

            // Check terms acceptance
            const acceptTerms = document.getElementById('accept-terms');
            if (!acceptTerms.checked) {
                alert('Please accept the terms and conditions.');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>