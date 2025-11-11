<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Bác sĩ - Dashboard</title>
  <link rel="stylesheet" href="trangchu.css">
  <style>
    body{background:#f6f8fb; margin:0; font-family: Arial, sans-serif;}
    .top{display:flex; justify-content:space-between; padding:12px 20px; background:#fff; box-shadow:0 1px 6px rgba(0,0,0,0.04);}
    .container{max-width:1000px; margin:20px auto;}
    .card{background:#fff; padding:16px; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.04);}
    table{width:100%; border-collapse:collapse;}
    th,td{padding:8px; border-bottom:1px solid #eee; text-align:left;}
    button{padding:6px 10px; border-radius:6px; border:none; cursor:pointer;}
  </style>
</head>
<body>
  <div class="top">
    <div style="font-weight:700; color:#0d6efd;">Bác sĩ - HNUE Clinic</div>
    <div>
      <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <a href="{{ route('logout') }}" 
               class="menulienhe"
               onclick="event.preventDefault(); this.closest('form').submit();">
                Đăng xuất
            </a>
        </form>
</div>
  </div>

  <div class="container">
    <div class="card">
      <h3>Lịch khám của bạn</h3>
      <table id="tblMyAp">
        <thead><tr><th>Người bệnh</th><th>Ngày</th><th>Giờ</th><th>Ghi chú</th><th>Trạng thái</th></tr></thead>
        <tbody></tbody>
      </table>
    </div>
  </div>

