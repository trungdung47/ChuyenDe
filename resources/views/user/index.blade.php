<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Đặt Lịch Phòng Khám HNUE</title>

	{{-- CSS --}}
	<link rel="stylesheet" href="{{ asset('css/trangchu.css') }}">
	{{-- JS --}}
	<script src="{{ asset('js/trangchu.js') }}" defer></script>
</head>
<body>
	<!--TOPBAR-->
	<header>
		<div class="hotline">
			<div class="left">
				<p><strong>Hotline:</strong> (012) 345 6789</p>
				<p><strong>Email:</strong> info@hnue.edu.vn</p>
			</div>
			<div class="right">
				<span>Giờ làm việc: 8:00 - 17:00</span>
				<a href=""><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b9/2023_Facebook_icon.svg/600px-2023_Facebook_icon.svg.png" alt="Facebook" class="icon"></a>
        <a href=""><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a6/Tiktok_icon.svg/2048px-Tiktok_icon.svg.png" alt="Tiktok" class="icon"></a>
      	<a href=""><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/Instagram_icon.png/1200px-Instagram_icon.png" alt="Instagram" class="icon"></a>
			</div>
		</div>
	</header>

	<nav>
		<div class="menu">
			<div><strong style="color: #0d6efd; font-size: 18px;">Phòng Khám HNUE</strong></div>
			<ul>
				<li><a href="">Trang chủ</a></li>
				<li><a href="">Dịch vụ</a></li>
				<li><a href="">Bác sĩ</a></li>
				<li><a href="">Giới thiệu</a></li>
				<li><a href="">Liên hệ</a></li>
			</ul>
			<div class="auth-buttons">
      			<a href="{{ route('booking') }}" class="register">Đăng ký lịch khám</a>
      			<a href="{{ route('logout') }}" 
       				class="login"
       			onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
      			 Đăng xuất
    		</a>

    		<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
      		  @csrf
    		</form>
    		</div>
			
		</div>
	</nav>

	<section class="menu2">
		<div class="menu2_1">
			<span class="subtitle">Phòng khám uy tín hàng đầu</span>
			<h1>Chăm Sóc Sức Khoẻ Toàn Diện</h1>
			<p>Phòng khám ABC với đội ngũ y bác sĩ chuyên môn cao, trang thiết bị hiện đại, 
      cam kết mang đến dịch vụ y tế chất lượng tốt nhất cho bạn và gia đình.</p>
      <div class="mn2_2">
        <a href="" class="menudatlich">Đặt lịch khám</a>
        <a href="" class="menuxemdichvu">Xem dịch vụ</a>
      </div>
       <div class="menu2_3">
        <div>Đội ngũ bác sĩ chuyên môn cao</div>
        <div>Dịch vụ 24/7</div>
       	<div>Trang thiết bị hiện đại</div>
        <div>Chi phí hợp lý</div>
      </div>
		</div>
		<div class="menu2_img">
      <img src="https://png.pngtree.com/thumb_back/fw800/png-vector/20200530/ourmid/pngtree-doctor-image-png-image_2215359.jpg" alt="">
      <div class="badge exp">15+ Năm kinh nghiệm</div>
      <div class="badge clients">10k+ Bệnh nhân hài lòng</div>
    </div>
	</section>

	<!--About chúng tôi-->
	<section class="about">
		<div class="about-khung">
			<div class="about-img">
				<img src="https://anviethouse.vn/wp-content/uploads/2022/12/thiet-ke-phong-kham-da-khoa-2.jpg" alt="">
				<div class="about-stats">
					<div>
            <h3>15+</h3>
            <p>Năm kinh nghiệm</p>
          </div>
          <div>
            <h3>50+</h3>
            <p>Bác sĩ chuyên môn</p>
          </div>
          <div>
            <h3>10k+</h3>
            <p>Bệnh nhân hài lòng</p>
          </div>
          <div>
            <h3>24/7</h3>
           	<p>Hỗ trợ khẩn cấp</p>
         	</div>
				</div>
			</div>
			<div class="about-phai">
				<span class="tag">Về chúng tôi</span>
				<h2>Phòng Khám HNUE - Nơi Chăm Sóc Sức Khoẻ Toàn Diện</h2>
				<p>Với nhiều kinh nghiệm trong lĩnh vực y tế, chúng tôi tự hào là địa chỉ tin cậy cho việc chăm sóc sức khỏe của bạn và gia đình.</p>

				<div class="about-features">
					<div>
						<img src="https://cdn-icons-png.flaticon.com/512/3774/3774299.png" alt="Đội ngũ chuyên môn" class="icon-img">
		        <div>
		          <strong>Đội ngũ chuyên môn cao</strong>
		          <p>Đội ngũ y bác sĩ giàu kinh nghiệm, được đào tạo bài bản</p>
		        </div>
					</div>
					<div>
		        <img src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png" alt="Cơ sở vật chất" class="icon-img">
		        <div>
		          <strong>Cơ sở vật chất hiện đại</strong>
		          <p>Trang thiết bị y tế tiên tiến, phòng khám khang trang</p>
		        </div>
		      </div>
		      <div>
		        <img src="https://cdn-icons-png.flaticon.com/512/1048/1048945.png" alt="Dịch vụ tận tâm" class="icon-img">
		        <div>
		          <strong>Dịch vụ tận tâm</strong>
		          <p>Chăm sóc bệnh nhân chu đáo, tận tình</p>
		        </div>
		      </div>
		      <div>
		        <img src="https://cdn-icons-png.flaticon.com/512/888/888879.png" alt="Hỗ trợ 24/7" class="icon-img">
		        <div>
		          <strong>Phục vụ 24/7</strong>
		          <p>Luôn sẵn sàng hỗ trợ bạn mọi lúc, mọi nơi</p>
		        </div>
		      </div>
				</div>
				<div class="about-buttons">
	        <a href="#" class="menudatlich">Đặt lịch khám ngay</a>
	        <a href="#" class="menulienhe">Liên hệ với chúng tôi</a>
	      </div>
			</div>
		</div>
	</section>

		<!-- Cơ sở y tế -->
	<section class="doctors">
	  <div class="doctors-khung">
	    <span class="tag">Cơ sở y tế</span>
	    <h2>Cơ sở y tế</h2>
	    <p class="intro">
	      
	    </p>

	    <div class="slider-wrapper">
	      <button class="slide-btn prev">&#10094;</button>
	      <div class="slider">
	        <div class="doctor-card">
	          	<img src="https://bcp.cdnchinhphu.vn/Uploaded/hoangtrongdien/2020_02_18/khám-bệnh-ở-bệnh-viện-Bạch-Mai-1-1024x449.jpg" alt="">
	          	<h3>Bệnh Viện Bạch Mai</h3>
	          	<p class="chucvu">Địa chỉ: 78 Đường Giải Phóng, Quận Đống Đa, Thành phố Hà Nội</p>
	        </div>
	        <div class="doctor-card">
	          	<img src="https://cdn.nhathuoclongchau.com.vn/unsafe/800x0/https://cms-prod.s3-sgn09.fptcloud.com/gioi_thieu_tong_quan_ve_benh_vien_dai_hoc_y_ha_noi_1_4cb7f28c88.jpg" alt="">
	          	<h3>Bệnh Viện Đại Học Y Hà Nội</h3>
	          	<p class="chucvu">Địa chỉ: 1 Tôn Thất Tùng, Quận Đống Đa, Thành phố Hà Nội</p>
	        </div><div class="doctor-card">
	          	<img src="https://upload.wikimedia.org/wikipedia/commons/e/e8/Benh_vien_Trung_uong_Quan_doi_108.jpg" alt="">
	          	<h3>Bệnh Viện Trung Ương Quân Đội 108</h3>
	          	<p class="chucvu">Địa chỉ: 1 Trần Hưng Đạo, Quận Hai Bà Trưng, Thành phố Hà Nội</p>
	        </div><div class="doctor-card">
	          	<img src="https://bcp.cdnchinhphu.vn/334894974524682240/2025/4/22/1111111screenshot1745315519-17453155918521220908320.png" alt="">
	          	<h3>Bệnh Viện Việt Đức</h3>
	          	<p class="chucvu">Địa chỉ: Phủ Doãn, Hoàn Kiếm, Thành phố Hà Nội</p>
	        </div><div class="doctor-card">
	          	<img src="https://bcp.cdnchinhphu.vn/Uploaded/hoangtrongdien/2020_02_18/khám-bệnh-ở-bệnh-viện-Bạch-Mai-1-1024x449.jpg" alt="">
	          	<h3>Bệnh Viện Bạch Mai</h3>
	          	<p class="chucvu">Địa chỉ: 78 Đường Giải Phóng, Phường Kim Liên, Thành phố Hà Nội</p>
	        </div>
	      </div>
	      <button class="slide-btn next">&#10095;</button>
	    </div>

	  </div>
	</section>

	<!--Chuyên khoa-->
	<section class="special">
		<div class="special-khung">
			<span class="tag">Dịch vụ</span>
	    <h2>Đặt lịch theo Chuyên khoa</h2>
	    <p class="intro">
	      
	    </p>
	    <div class="special-danhsach" id="specialDanhSach">
	    	<div class="special-item">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Y học cổ truyền</span>
	    	</div>
	    	<div class="special-item">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Truyền nhiễm</span>
	    	</div>
	    	<div class="special-item">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Tim mạch</span>
	    	</div>
	    	<div class="special-item">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Lão khoa</span>
	    	</div>
	    	<div class="special-item">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Chấn thương chỉnh hình</span>
	    	</div>
	    	<div class="special-item">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Hồi sức - cấp cứu</span>
	    	</div>

	    	<!--Xem thêm-->
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Ngoại tổng quát</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Gây mê hồi sức</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Tai - Mũi - Họng</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Nội tiết</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Tâm lý</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Phẫu thuật tạo hình</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Tâm thần</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Hô hấp</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Sản phụ khoa</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Nhãn khoa</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Nhi khoa</span>
	    	</div>
	    	<div class="special-item hidden">
	    		<img src="https://cdn-icons-png.flaticon.com/512/2869/2869749.png">
	    		<span>Da liễu</span>
	    	</div>
	    </div>
	    <button id="toggleButton" class="nutxemthem">Xem thêm</button>
		</div>
	</section>

		<!-- Đội ngũ chuyên gia -->
	<section class="doctors">
	  <div class="doctors-khung">
	    <span class="tag">Bác sĩ</span>
	    <h2>Đội ngũ chuyên gia</h2>
	    <p class="intro">
	      Hơn 1.000 bác sĩ, đội ngũ hàng đầu cùng với hàng nghìn nhân viên y tế tận tâm, 
	      sẵn sàng phục vụ và chăm sóc sức khoẻ cho mỗi bệnh nhân.
	    </p>

	    <div class="slider-wrapper">
	      <button class="slide-btn prev">&#10094;</button>
	      <div class="slider">
	        <div class="doctor-card">
	          	<img src="https://png.pngtree.com/thumb_back/fw800/png-vector/20200530/ourmid/	pngtree-doctor-image-png-image_2215359.jpg" alt="">
	          	<p class="chucvu">Giám đốc Trung tâm Nhi Khoa</p>
	          	<h3>TS. Trần Văn A</h3>
	        </div>
	        <div class="doctor-card">
	          	<img src="https://png.pngtree.com/thumb_back/fw800/png-vector/20200530/ourmid/pngtree-doctor-image-png-image_2215359.jpg" alt="">
	          	<p class="chucvu">Trưởng khoa Phẫu thuật Thần kinh</p>
	          	<h3>PGS.TS. Trần Văn B</h3>
	        </div>
	        <div class="doctor-card">
	          	<img src="https://png.pngtree.com/thumb_back/fw800/png-vector/20200530/ourmid/pngtree-doctor-image-png-image_2215359.jpg" alt="">
	          	<p class="chucvu">Trưởng khoa Nội tiết - ĐTĐ</p>
	          	<h3>TS. BS. Trần Văn C</h3>
	        </div>
	        <div class="doctor-card">
	          	<img src="https://png.pngtree.com/thumb_back/fw800/png-vector/20200530/ourmid/pngtree-doctor-image-png-image_2215359.jpg" alt="">
	          	<p class="chucvu">Giám đốc Trung tâm Hồi sức tích cực</p>
	          	<h3>PGS.TS. Trần Văn D</h3>
	        </div>
	        <div class="doctor-card">
	          	<img src="https://png.pngtree.com/thumb_back/fw800/png-vector/20200530/ourmid/pngtree-doctor-image-png-image_2215359.jpg" alt="">
	          	<p class="chucvu">Giám đốc Bệnh viện</p>
	          	<h3>PGS.TS. Trần Văn E</h3>
	        </div>
	        <div class="doctor-card">
	          	<img src="https://png.pngtree.com/thumb_back/fw800/png-vector/20200530/ourmid/pngtree-doctor-image-png-image_2215359.jpg" alt="">
	          	<p class="chucvu">Giám đốc Bệnh viện</p>
	          	<h3>PGS.TS. Trần Văn F</h3>
	        </div>
	        <div class="doctor-card">
	          	<img src="https://png.pngtree.com/thumb_back/fw800/png-vector/20200530/ourmid/pngtree-doctor-image-png-image_2215359.jpg" alt="">
	          	<p class="chucvu">Giám đốc Bệnh viện</p>
	          	<h3>PGS.TS. Trần Văn G</h3>
	        </div>
	      </div>
	      <button class="slide-btn next">&#10095;</button>
	    </div>
	  </div>
	</section>
	


</body>
</html>