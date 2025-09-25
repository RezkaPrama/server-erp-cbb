<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPK Notification</title>
    <style>
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .header {
            background-color: #009EF7;
            color: white;
            padding: 20px;  
            text-align: center;
        }
        .content {
            padding: 20px;
            background-color: #f9f9f9;
        }
        .spk-details {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .value {
            color: #333;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #009EF7;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🔔 SPK Baru Dibuat</h1>
        </div>
        
        <div class="content">
            <p>Halo,</p>
            <p>SPK baru telah berhasil dibuat di sistem. Berikut adalah detail informasinya:</p>
            
            <div class="spk-details">
                <div class="detail-row">
                    <span class="label">Kode SPK:</span>
                    <span class="value"><strong>{{ $spk_code }}</strong></span>
                </div>
                <div class="detail-row">
                    <span class="label">Total Quantity:</span>
                    <span class="value">{{ $total_qty }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Tanggal Rencana:</span>
                    <span class="value">{{ $planned_date }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Jenis:</span>
                    <span class="value">{{ $type }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Warehouse:</span>
                    <span class="value">{{ $warehouse }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Dibuat oleh:</span>
                    <span class="value">{{ $created_by }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Waktu Dibuat:</span>
                    <span class="value">{{ $created_at }}</span>
                </div>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ url('/spk') }}" class="button">Lihat Detail SPK</a>
            </div>
            
            <p>Silakan login ke sistem untuk melihat detail lengkap dan melakukan tindakan yang diperlukan.</p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh sistem. Mohon jangan membalas email ini.</p>
            <p>&copy; {{ date('Y') }} Manufacturing System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>