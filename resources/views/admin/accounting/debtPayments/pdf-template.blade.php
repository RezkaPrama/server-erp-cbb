<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Riwayat Pembayaran Hutang</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .debt-info { margin-bottom: 20px; }
        .debt-info table { width: 100%; border-collapse: collapse; }
        .debt-info td { padding: 5px; border: 1px solid #ddd; }
        .payment-table { width: 100%; border-collapse: collapse; }
        .payment-table th, .payment-table td { padding: 8px; border: 1px solid #ddd; text-align: center; }
        .payment-table th { background-color: #f5f5f5; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Riwayat Pembayaran Hutang</h2>
    </div>
    
    <div class="debt-info">
        <h3>Informasi Hutang</h3>
        <table>
            <tr>
                <td><strong>Referensi:</strong></td>
                <td>{{ $debt->purchase ? $debt->purchase->reference : '-' }}</td>
                <td><strong>Total Hutang:</strong></td>
                <td>Rp {{ number_format($debt->amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Supplier:</strong></td>
                <td>{{ $debt->purchase && $debt->purchase->supplier ? $debt->purchase->supplier->nama : ($debt->vendor ?? '-') }}</td>
                <td><strong>Jumlah Dibayar:</strong></td>
                <td>Rp {{ number_format($debt->paid_amount ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Nama Akun:</strong></td>
                <td>{{ $debt->coa ? $debt->coa->name : '-' }}</td>
                <td><strong>Sisa Hutang:</strong></td>
                <td>Rp {{ number_format($debt->remaining_amount ?? $debt->amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>
    
    <h3>Riwayat Pembayaran</h3>
    <table class="payment-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Kode Pembayaran</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Referensi</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $index => $payment)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $payment->payment_code ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') }}</td>
                <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                <td>{{ $payment->payment_method ?? '-' }}</td>
                <td>{{ $payment->reference_no ?? '-' }}</td>
                <td>{{ $payment->notes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>