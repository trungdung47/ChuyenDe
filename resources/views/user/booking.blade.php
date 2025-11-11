<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Đặt lịch khám - HNUE Clinic</title>
  
  {{-- 
    LƯU Ý: Bạn cần đảm bảo file trangchu.css này 
    nằm trong thư mục public/ và được gọi đúng đường dẫn.
    Ví dụ: <link rel="stylesheet" href="{{ asset('trangchu.css') }}">
  --}}
  <link rel="stylesheet" href="{{ asset('trangchu.css') }}">

  <style>
    body { background:#f9fbfd; margin:0; font-family: Arial, sans-serif; }
    header .hotline { display:flex; justify-content:space-between; padding:12px 20px; background:#fff; box-shadow:0 1px 4px rgba(0,0,0,0.05); }
    main { max-width:1000px; margin:36px auto; padding:20px; }
    .box { background:#fff; padding:18px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.06); }
    form { display:grid; grid-template-columns:1fr 1fr; gap:12px; align-items:center; }
    
    /* Đảm bảo các input/select chiếm đủ chiều rộng */
    form input, form select, form textarea { 
        padding:10px; 
        border-radius:6px; 
        border:1px solid #ccc; 
        width:100%; 
        box-sizing: border-box; /* Thêm dòng này để padding không làm vỡ layout */
    }
    
    /* CSS cho trường readonly */
    form input[readonly] {
        background-color: #eee;
        cursor: not-allowed;
    }

    form button { grid-column: 1 / -1; padding:12px; background:#0d6efd; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:700; }
    .tbl { margin-top:18px; width:100%; border-collapse:collapse; }
    .tbl th, .tbl td { border:1px solid #eee; padding:10px; text-align:left; }
    .small { font-size:13px; color:#666; }
    .menulienhe { text-decoration: none; color: #333; margin-left: 15px; }
    .menulienhe:hover { color: #0d6efd; }
  </style>
</head>
<body>

<header>
  <div class="hotline">
    <div><strong>Phòng Khám HNUE</strong></div>
    <div>
      <a href="{{ route('index') }}" class="menulienhe">Trang chủ</a>
      
      {{-- Link này cho người dùng đã đăng nhập --}}
      @auth
        <a href="{{ route('profile.edit') }}" class="menulienhe">
          {{ Auth::user()->name }}
        </a>
        
        {{-- Thêm form đăng xuất --}}
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <a href="{{ route('logout') }}" 
               class="menulienhe"
               onclick="event.preventDefault(); this.closest('form').submit();">
                Đăng xuất
            </a>
        </form>
      @else
      {{-- Nếu người dùng chưa đăng nhập --}}
        <a href="{{ route('login') }}" class="menulienhe">Đăng nhập</a>
        <a href="{{ route('register') }}" class="menulienhe">Đăng ký</a>
      @endauth

    </div>
  </div>
</header>

<main>
  <div class="box">
    <h2 style="color:#0d6efd; margin-top:0;">Đặt lịch khám</h2>
    
    {{-- Chào mừng người dùng đã đăng nhập --}}
    <p class="small">
        Chào mừng <strong>{{ Auth::user()->name }}</strong>. 
        Vui lòng điền thông tin bên dưới để đặt lịch hẹn.
    </p>

    {{-- 
      FORM ĐÃ CHUYỂN SANG DÙNG BLADE VÀ LARAVEL
    --}}
    <form action="{{ route('booking.store') }}" method="POST">
      @csrf
      
      {{-- Thông tin người dùng (tự động điền) --}}
      <input type="text" name="hoten" value="{{ Auth::user()->name }}" readonly />
      <input type="tel" name="sdt" value="{{ Auth::user()->phone ?? '' }}" placeholder="Nhập số điện thoại của bạn" required />
      
      {{-- Danh sách bác sĩ (tải từ Controller) --}}
      <select name="doctor_id" required>
        <option value="">-- Chọn bác sĩ --</option>
        @foreach($doctors as $doctor)
          <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
        @endforeach
      </select>

      {{-- Ngày hẹn --}}
      <input type="date" name="date" required />
      
      {{-- Giờ hẹn --}}
      <select name="time" required>
        <option value="">-- Chọn giờ --</option>
        <option>08:00</option>
        <option>09:00</option>
        <option>10:00</option>
        <option>14:00</option>
        <option>15:00</option>
      </select>

      {{-- Ghi chú --}}
      <textarea name="note" placeholder="Ghi chú (nếu có)"></textarea>
      
      <button type="submit">Xác nhận đặt lịch</button>
    </form>

    {{-- 
      BẢNG LỊCH SỬ HẸN (TẢI TỪ CONTROLLER)
    --}}
    <h3 style="margin-top:20px;">Lịch đã đặt</h3>
    <table class="tbl">
      <thead>
        <tr>
            <th>Bác sĩ</th>
            <th>Ngày</th>
            <th>Giờ</th>
            <th>Trạng thái</th>
            {{-- Thêm cột Ghi chú nếu muốn --}}
            {{-- <th>Ghi chú</th> --}} 
        </tr>
      </thead>
      <tbody>
        @forelse($appointments as $a)
          <tr>
            <td>{{ $a->doctor->name }}</td>
            <td>{{ \Carbon\Carbon::parse($a->date)->format('d/m/Y') }}</td>
            <td>{{ $a->time }}</td>
            <td>
                {{-- Hiển thị trạng thái cho đẹp hơn --}}
                @if($a->status == 'pending')
                    Chờ xác nhận
                @elseif($a->status == 'confirmed')
                    Đã xác nhận
                @elseif($a->status == 'cancelled')
                    Đã hủy
                @else
                    {{ ucfirst($a->status) }}
                @endif
            </td>
            {{-- <td>{{ $a->note }}</td> --}}
          </tr>
        @empty
          <tr>
            <td colspan="4" style="text-align: center;">Bạn chưa có lịch hẹn nào.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</main>

{{-- 
  KHÔNG CẦN SCRIPT NỮA
--}}

</body>
</html>