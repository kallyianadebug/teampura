<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Invoice' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .invoice-header {
            background: linear-gradient(135deg, #ff6b35 0%, #ff8255 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .store-name {
            font-size: 2rem;
            font-weight: bold;
            margin: 0;
        }
        .invoice-title {
            font-size: 1.2rem;
            margin-top: 10px;
            opacity: 0.9;
        }
        .invoice-body {
            padding: 30px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .table-custom {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table-custom th, .table-custom td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table-custom th {
            background: #f8f9fa;
            font-weight: bold;
        }
        .total-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
        }
        .total-box {
            width: 300px;
        }
        .total-line {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }
        .grand-total {
            font-size: 1.3rem;
            font-weight: bold;
            color: #ff6b35;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 0.85rem;
            color: #666;
        }
        .btn-print {
            background: #ff6b35;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 5px;
            margin: 20px;
            cursor: pointer;
        }
        .btn-print:hover {
            background: #e55a2b;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                background: white;
                padding: 0;
            }
            .invoice-container {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <h1 class="store-name"> MixMixStore</h1>
            <p class="invoice-title">Sales Invoice</p>
        </div>
        
        <div class="invoice-body">
            <?php if(isset($sale) && $sale): ?>
                <div class="info-row">
                    <span class="info-label">Invoice Number:</span>
                    <span class="info-value"><?= $sale['invoice_no'] ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date:</span>
                    <span class="info-value"><?= date('F d, Y h:i A', strtotime($sale['sale_date'])) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Customer:</span>
                    <span class="info-value"><?= $sale['customer_name'] ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Cashier:</span>
                    <span class="info-value"><?= session()->get('user_name') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Method:</span>
                    <span class="info-value"><?= ucfirst($sale['payment_method']) ?></span>
                </div>
                
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(isset($items) && $items): ?>
                            <?php foreach($items as $item): ?>
                            <tr>
                                <td><?= $item['name'] ?></td>
                                <td>₱<?= number_format($item['price'], 2) ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td>₱<?= number_format($item['subtotal'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <div class="total-row">
                    <div class="total-box">
                        <div class="total-line">
                            <span>Subtotal:</span>
                            <span>₱<?= number_format($sale['total_amount'], 2) ?></span>
                        </div>
                        <?php if(($sale['discount'] ?? 0) > 0): ?>
                        <div class="total-line">
                            <span>Discount:</span>
                            <span>- ₱<?= number_format($sale['discount'], 2) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="total-line grand-total">
                            <span>TOTAL:</span>
                            <span>₱<?= number_format($sale['grand_total'], 2) ?></span>
                        </div>
                        <div class="total-line">
                            <span>Amount Paid:</span>
                            <span>₱<?= number_format($sale['amount_paid'], 2) ?></span>
                        </div>
                        <div class="total-line">
                            <span>Change:</span>
                            <span>₱<?= number_format($sale['change_amount'], 2) ?></span>
                        </div>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 30px;">
                    <p>Thank you for shopping at MixMixStore!</p>
                    <p>Please come again</p>
                </div>
            <?php else: ?>
                <div class="alert alert-danger">Invoice not found</div>
            <?php endif; ?>
        </div>
        
        <div class="footer no-print">
            <button class="btn-print" onclick="window.print()">
                <i class="fas fa-print"></i> Print Invoice
            </button>
            <br>
            <a href="<?= base_url('/sales') ?>" class="btn btn-secondary mt-2">Back to Sales</a>
        </div>
    </div>
    
    <script>
        // Auto print (optional - uncomment if you want auto print)
        // window.print();
    </script>
</body>
</html>