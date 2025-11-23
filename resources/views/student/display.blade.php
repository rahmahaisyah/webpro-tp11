<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #154157ff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 500px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        .data-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            color: white;
        }
        .data-item {
            margin-bottom: 20px;
        }
        .data-item:last-child {
            margin-bottom: 0;
        }
        .data-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .data-value {
            font-size: 20px;
            font-weight: 700;
        }
        .btn-group {
            display: flex;
            gap: 10px;
        }
        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-danger {
            background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
            color: white;
        }
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 4px;
            font-size: 14px;
            color: #0c5ba0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✅ Data Mahasiswa</h1>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="info-box">
            <strong>ℹ️ Informasi:</strong> Data di bawah ini diambil dari Session.
        </div>

        <div class="data-card">
            <div class="data-item">
                <div class="data-label">NAMA LENGKAP</div>
                <div class="data-value">{{ $nama }}</div>
            </div>
            <div class="data-item">
                <div class="data-label">NOMOR INDUK MAHASISWA</div>
                <div class="data-value">{{ $nim }}</div>
            </div>
        </div>

        <div class="btn-group">
            <a href="{{ route('student.form') }}" class="btn btn-primary">← Kembali</a>
            <a href="{{ route('student.clear') }}" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus session?')">🗑️ Hapus Session</a>
        </div>
    </div>
</body>
</html>