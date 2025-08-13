<?php

require_once __DIR__."/../config/database.php";
    if(isset($_POST['submit'])){
        $loaithe = $_POST['loaithe'];
        $menhgia = $_POST['menhgia'];
        $serial = $_POST['serial'];
        $mathe = $_POST['mathe'];
        $idgame = $_POST['idgame'];

         if( !empty($loaithe) && !empty($menhgia) && !empty($serial) && !empty($mathe) && !empty($idgame) ){
            require __DIR__."/../config/napthe.php";
            require __DIR__."/../core/app.php";
            $app = new app;
            $napthe = $app->sent_tsr($loaithe, $menhgia, $serial, $mathe, $partner_id, $partner_key);
            $json = json_decode($napthe);
            $message = $json->{'message'};

          mysqli_query($connect, "INSERT INTO `napthe` SET
          `uid` = '$id',
          `idgame` = '$idgame',
          `serial` = '$serial',
          `mathe` = '$mathe',
          `loaithe` = '$loaithe',
          `menhgia` = '$menhgia',
          `trangthai` = '0',
          `time` = '$time'
          ");

      } else {
            $message = 'Vui lòng nhập đầy đủ thông tin';

        }
    }
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<!-- Primary Meta Tags -->
<title>Napthe.ph | Nạp Kim Cương Garena Free Fire Bằng Thẻ Cào</title>
<meta name="title" content="Nạp Kim Cương Free Fire Bằng Thẻ Cào">
<meta name="description" content="Nạp kim cương free fire giá rẻ bằng thẻ cào">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="https://napthe.ph/">
<meta property="og:title" content="Nạp Kim Cương Free Fire Bằng Thẻ Cào">
<meta property="og:description" content="Nạp kim cương free fire giá rẻ bằng thẻ cào">
<meta property="og:image" content="https://napthe.ph/logo@2x.c05a558a.png">

<!-- Twitter -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="https://napthe.ph/">
<meta property="twitter:title" content="Nạp Kim Cương Free Fire Bằng Thẻ Cào">
<meta property="twitter:description" content="Nạp Kim Cương Free Fire Bằng Thẻ Cào!">
<meta property="twitter:image" content="https://napthe.ph/logo@2x.c05a558a.png">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- boot CSS -->
    <link rel="stylesheet" href="//naptienrobux.com/Public/home/css/bootstrap.min.css">
    <!-- global -->
    <link rel="stylesheet" href="//naptienrobux.com/Public/home/css/custz.css">
    <!-- color -->
    <link rel="stylesheet" href="Public/home/css/skin.css">
    <script src="//naptienrobux.com/Public/home/js/jquery.min.js"></script>
    <script src="//naptienrobux.com/Public/home/js/jquery.form.js"></script>
    <script src="//naptienrobux.com/Public/home/js/bootstrap.min.js"></script>
    <script src="//naptienrobux.com/Public/home/layui/layui.js"></script>
    <script src="//naptienrobux.com/Public/home/js/bootstrapValidator.min.js"></script>
	<script type='text/javascript'>
//<![CDATA[
function loadCSS(e, t, n) { "use strict"; var i = window.document.createElement("link"); var o = t || window.document.getElementsByTagName("script")[0]; i.rel = "stylesheet"; i.href = e; i.media = "only x"; o.parentNode.insertBefore(i, o); setTimeout(function () { i.media = n || "all" }) }
loadCSS("https://use.fontawesome.com/releases/v5.6.3/css/all.css");loadCSS("https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700|Roboto+Condensed:300,400,700");
//]]>
</script>
<style>
    .table-responsive {
    display: block;
    width: 100%;
    overflow-x: auto;
}
</style>
        <style>
        /* .hd{display: none;} */
        .noti-danger {
    color: #c12622;
    background-color: rgba(242, 222, 222, 0.08);
    border-color: rgba(232, 71, 97, 0.09);
}
.noti-success {
    color: #5cd45e;
    background-color: rgba(223, 240, 216, 0.1);
    border-color: rgba(214, 233, 198, 0.34);
}
.noti {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid #f7040424;
    border-radius: 4px;
}
.videoWrapper {
    position: relative;
    padding-bottom: 56.25%; /* 16:9 */
    padding-top: 25px;
    height: 0;
}
.videoWrapper iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
    font-size: 15px;
}
.alert:empty {
    display: none;
}
    </style>
        <script>
                    function loading(show) {
    if(show == true)
        $('.loading').show();
    else
        $('.loading').hide();
}
        </script>
        </head>
<body>
<!-- header -->
<header>
    <nav class="navbar navbar-expand-xl navbar-dark fixed-top header-bgc">
        <div class="container position-relative">
            <a class="navbar-brand sitelogo" href="/"><img src="https://www.upsieutoc.com/images/2020/07/12/logo-muarobux_1.png" title="NapTienRobux.Com Logo"></a>

            <button class="navbar-toggler nav-icon" type="button" data-toggle="collapse" data-target="#navbarCollapse"
                    aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <!-- menu -->
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/"><i class="iconfont icon-home_surface"></i> Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="iconfont icon-bqxiao"></i> Hướng dẫn</a>
                    </li>
                </ul>
                <!-- end menu -->
            </div>


            <!-- nav right -->
            <div class="n-right">
                <!-- currency  -->
                <div class="dropdown float-right margin-left5">
                   
                    <div class="dropdown-menu curr-wrap" aria-labelledby="navbarDropdown">
                        <div class="row">
                            <a class="col-md col-2" onclick="coin(1)" href="javascript:void(0);">VNĐ</a></div>
                    </div>
                </div>
            </div>
            <!-- end nav right -->


        </div>
    </nav>
</header>
<main role="main">

    <div class="container-fluid bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb margin-bottom-no text-xs brcru-text-color">
                            <li class="breadcrumb-item"><a href="/"><i class="iconfont icon-home"></i> Trang chủ</a></li>
                            <li class="breadcrumb-item"><a href="/">Robux</a></li>
                            <li class="breadcrumb-item active brcru-text-color" aria-current="page">
                                Nạp thẻ                             </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
        <script data-ad-client="ca-pub-7249960023112989" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
</head>
<body>
     <div class="loading"><div class="lds-hourglass"></div></div>

    <!-- Just an image -->

 <div class="container">
        <div class="row margin-bottom-lg margin-top20 text-md">
            <div class="col-lg-12 col-md-12 col-12">
                <div class="bgc-white2">
                    <h4><i class="iconfont icon-contract"></i> Nạp Robux bằng thẻ cào Viettel, Mobi, Vinaphone</h4>
                    <ul class="list-unstyled margin-top30">
                        <li class="media">
                             <font color=#17a2b8>Khuyến mãi <b>Khủng</b> cho lần nạp đầu tiên tại <b>NapTienRobux.Com</b></font>
                        </li>
                    </ul>
                    <p class="noti">Chú ý:<br>
              + Hiện có rất nhiều trang web giả mạo <b>NapTienRobux.Com</b>, các bạn chú ý nhé!<br>
            + Chương trình KM Robux chỉ áp dụng cho thẻ cào có mệnh giá từ 50,000đ trở lên và áp dụng cho thẻ cào đầu tiên. Các thẻ cào sau đó khi nạp sẽ nhận được giá trị gốc.<br>
              + Bạn phải điền thông tin đăng nhập để được nạp tiền trong game<br>
              + Chọn sai mệnh giá hoặc điền sai số Seri của thẻ sẽ bị mất thẻ<br>
            + Cố tình nạp sai nhiều lần hoặc dùng thẻ đã sử dụng để nạp sẽ bị khóa tài khoản<br>
          </p>
          <p class="noti" style="font-size: 13px">
            <font>
              <marquee direction="left" style="background:white">
                <?php
            $stt = 0;

            $result = mysqli_query($connect, "SELECT * FROM napthe ");
            while($row = mysqli_fetch_assoc($result)){
              $stt++;
              ?>
                                                              <b><span class="text-success"><?php echo $row['idgame']; ?>
</span></b> vừa nạp thành công <b>12000 Robux</b> vào lúc <?php echo ($row['time']); ?> <span style="margin-right: 40px"></span></b>
<?php
            }
            ?>
                                                              
                                    </marquee>
            </font>
          </p>
          <form method="POST" action="">
                        <div class="row margin-top30">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-lg-12 col-md-6 col-sm-12 col-12">
                                        <div class="user-info-wrap">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label><span class="text-danger">*</span>
                                                            Tên đăng nhập:</label>
                                                        <div>
                                                            <input name="idgame" type="text" class="form-control bg-light" style="width: 100%;display: inline;" placeholder="Nhập tên đăng nhập cần nạp..." id="idgame" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-md-6 col-sm-12 col-12 margin-top30">
                                        <div class="user-info-wrap">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <h4 class="text-lg2 float-left cart-title">Chọn thẻ và nhập thông tin</h4>
                                                </div>
                                                   
                                                </div>

 
<div class="tab-content" id="pills-tabContent">
  <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
      <form method="POST" action="">
					<div class="form-group">
						<label>Loại thẻ:</label>
						<select class="form-control" name="loaithe">
                        <option value="">Chọn loại thẻ</option>
                        <option value="VIETTEL">Viettel</option>
                        <option value="VIETTELAUTO">Viettel</option>
                        <option value="MOBIFONE">Mobifone</option>
                        <option value="MOBIFONEAUTO">Mobifone Auto</option>
                        <option value="VINAPHONE">Vinaphone</option>
                        <option value="VINAPHONEAUTO">Vinaphone Auto</option>
                        <option value="GATE">Gate</option>
                        <option value="ZING">Zing</option>
                        <option value="MEGACARD">Megacard</option>
                        <option value="BIT">BIT</option>
                        <option value="GARENA">Garena</option>
						</select>
					</div>
					<div class="form-group">
						<label>Mệnh giá:</label>
						<select class="form-control" name="menhgia">
                        <option value="">Chọn mệnh giá</option>
                        <option value="10000">10.000</option>
                        <option value="20000">20.000</option>
                        <option value="30000">30.000</option>
                        <option value="50000">50.000</option>
                        <option value="100000">100.000</option>
                        <option value="200000">200.000</option>
                        <option value="300000">300.000</option>
                        <option value="500000">500.000</option>
                        <option value="1000000">1.000.000</option>
						</select>
					</div>
					
					<div class="form-group">
						<label>Số seri:</label>
						<input type="text" class="form-control" name="serial" />
					</div>
					<div class="form-group">
						<label>Mã thẻ:</label>
						<input type="text" class="form-control" name="mathe" />
					</div>
							
					<div class="form-group">
																	</div>
					<div class="form-group">
						<button type="submit" class="btn btn-danger btn-block" name="submit">NẠP ROBUX</button>
					</div>
					<p>
    					<?php
    					    if ($message !== ''){ echo $message; };
    					?>
					</p>
				</form>
  </div>
  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
      	<div class="form-group">
						<label>ID Game:</label>
						<input type="text" class="form-control" name="idgames" />
					</div>
      <div class="form-group">
						<label>Mệnh giá cần nạp:</label>
						<select class="form-control" onchange="SMS()" id="laysms">
							<option value="">Chọn mệnh giá</option>
							<option value="3">50.000 (3200 kim cương)</option>
							<option value="4">100.000 (9400 kim cương)</option>
							<option value="5">200.000 (15200 kim cương)</option>
							<option value="6">500.000 (49100 kim cương)</option>
						</select>
					</div>
					
        <div class="form-group">
            <div style="
    text-align: center;
" id="KETQUASMS">Vui lòng chọn mệnh giá.</div>
            </div>
            
            <small id="emailHelp" class="form-text text-muted">Chỉ cần chọn mệnh giá, hệ thống sẽ trả về lời nhắn kèm nội dung tin nhắn, chỉ cần soạn tin như hướng dẫn và gửi đi thì bạn sẽ nạp thành công kim cương (chỉ áp dụng sim Viettel).</small>
            <script>
            function SMS() {
  var id_sms = document.getElementById("laysms").value;
  loading(true);
  $('#KETQUASMS').load('ajax.php?PT=SMS&IDNAP=' + id_sms, function(){
            loading(false);
        });
  
}
</script>
  </div>

    <div class="table-responsive">
              <table class="table table-bordered table-hover">
                  <thead class="table-dark" style="text-align:center;">
                      <tr>
                        <th colspan="5">LỊCH SỬ GIAO DỊCH</th>
                      </tr>
                  </thead>
                  <thead class="thead-light" style="text-align:center;">
                      <tr>
                        <th style="text-align:center;">Tài Khoản</th>
                        <th style="text-align:center;">Loại thẻ</th>
                        
                    <th style="text-align:center;">Serial</th>
                    <th style="text-align:center;">Trang thái Thẻ - Robux</th>
                     <th style="text-align:center;">Thời Gian</th>
                   

                    </tr>
                  </thead>
                  <tbody>

   
            <?php
            $stt = 0;

            $result = mysqli_query($connect, "SELECT * FROM napthe ");
            while($row = mysqli_fetch_assoc($result)){
              $stt++;
              ?>
              <tr>
                <td><?php echo $row['idgame']; ?></td>                      
                <td class="text-uppercase">
                  <?php echo $row['loaithe']; ?>
                </td>
                      
                <td><?php echo $row['serial']; ?></td>      
                
                <td><?php echo check_trangthai($row['trangthai']); ?></td>  
                <td><font><?php echo ($row['time']); ?></font></td>
                                      
              </tr>
              <?php
            }
            ?>





          </tbody>
        </table>
        <table class="table table-bordered table-hover">
                  <thead class="table-dark" style="text-align:center;">
                      <tr>
                        <th colspan="3">BẢNG GIÁ</th>
                      </tr>
                  </thead>
                  <thead class="thead-light" style="text-align:center;">
                      <tr>
                        <th style="text-align:center;">Mệnh giá thẻ</th>
                        <th style="text-align:center;">Giá gốc</th>
                        <th style="text-align:center;">Khuyến Mãi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                        <td><b>50,000</b> đ</td>
                        <td><b>200</b> Robux</td>
                        <td><b>400</b> Robux</td>
                    </tr>
                    <tr>
                        <td><b>100,000</b> đ</td>
                        <td><b>450</b> Robux</td>
                        <td><b>2,200</b> Robux</td>
                    </tr>
                    <tr>
                        <td><b>200,000</b> đ</td>
                        <td><b>900</b> Robux</td>
                        <td><b>4,500</b> Robux</td>
                    </tr>
                    <tr>
                        <td><b>300,000</b> đ</td>
                        <td><b>1,400</b> Robux</td>
                        <td><b>6,800</b> Robux</td>
                    </tr>
                    <tr>
                        <td><b>500.000</b> đ</td>
                        <td><b>2,500</b> Robux</td>
                        <td><b>11,500</b> Robux</td>
                    </tr>
                  </tbody>
              </table>
              <article class="chu-thich">
                <p><a href="/" style="color: black"><strong>NapTienRobux.Com</strong></a> là đơn vị uy tín hỗ trợ nạp <strong>Robux</strong> vào tài khoản game <strong>Roblox Mobile</strong> tại Việt Nam, hỗ trợ thanh toán qua thẻ cào điện thoại.</p>
                <h4>Ưu đãi và tiện lợi:</h4>
                <ul>
                <li>Không cần phải tham gia group vẫn có thể nạp được Robux như các bên khác.</li>
                  <li>Không lo sợ bị đánh cắp tài khoản hay khoá tài khoản như các trang web khác. Khi nạp với NapTienRobux.Com, tài khoản game sẽ hoàn toàn được bảo mật.</li>
                  <li>Trang nạp Game Roblox bằng thẻ cào điện thoại giá rẻ, nhanh chóng, uy tín và an toàn bảo mật tài khoản</li>
                </ul>
                <hr>
            </article>
            <article class="huong-dan">
                  <h4><strong>HƯỚNG DẪN</strong></h4>
                  <p><strong>Bước 1:</strong> Chuẩn bị chưa sử dụng, các loại thẻ được hệ thống chấp nhận là Viettel (Nên dùng), Mobifone, Vinaphone (<b>Lưu ý:</b> Chương trình khuyến mãi khủng chỉ áp dụng cho thẻ cào từ <b>100k</b> trở lên và khuyến mãi duy nhất 1ần cho 1 tài khoản khi nạp ở <b>NapTienRobux.Com</b>)</p>
                  <p><strong>Bước 2:</strong> Nhập thông tin đăng nhập của tài khoản cần nạp</p>
                  <p><strong>Bước 3:</strong> Cào thẻ để biết được mã số nạp tiền dưới lớp tráng bạc, nhập đầy đủ và chính xác thông tin như số Seri, mã thẻ và mệnh giá trên thẻ cào của bạn.</p>
                  <p><strong>Bước 4:</strong> Cuối cùng, nhấn <strong>THANH TOÁN</strong>. Hệ thống sẽ tiến hành kiểm tra và tự động nạp tiền vào tài khoản của bạn. Sau khi nạp thành công vui lòng đăng nhập vào game để kiểm tra.</p>
                  <p>* Tất cả mọi thắc mắc hay cần hỗ trợ về thanh toán, vui lòng liên hệ: <b>hotro@NapTienRobux.Com</b></p>
              </article>
             
                            </div>
                        </div>
                        <!-- <article><center>-->
                        <!--  <h4>Video Hướng Dẫn</h4>-->
                        <!--  <div class="videoWrapper">-->
                        <!--      <iframe width="560" height="315" src="https://www.youtube.com/embed/yrkWIXQpu9s" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>-->
                        <!--  </div>-->
                        <!--</center></article>-->
                    </form>
                </div>
            </div>
        </div>
    </div>

</main>
<!-- our -->
<div class="container-fluid bgc-white margin-top50 ourbg">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-6">
                <div class="card">
                    <div class="ouricon1"><img src="//naptienrobux.com/Public/home/img/ouricon1.png"></div>
                    <div class="card-body text-white">
                        <div class="card-title font-weight-bold">Secure Payment</div>
                        <p class="card-text text-xs">
                            Giao dịch chuyên nghiệp của chúng tôi đảm bảo 100% sản phẩm an toàn cho tất cả các loại tiền và dịch vụ trò chơi.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6">
                <div class="card">
                    <div class="ouricon1"><img src="//naptienrobux.com/Public/home/img/ouricon2.png"></div>
                    <div class="card-body text-white">
                        <div class="card-title font-weight-bold">Fast Payment</div>
                        <p class="card-text text-xs">
                           30s - 1 phút thanh toán nhanh của chúng tôi khiến khách hàng chắc chắn nhận được giao dịch mua hàng.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6">
                <div class="card">
                    <div class="ouricon1"><img src="//naptienrobux.com/Public/home/img/ouricon3.png"></div>
                    <div class="card-body text-white">
                        <div class="card-title font-weight-bold">Refund Guaranteed</div>
                        <p class="card-text text-xs">
                           Đối với các giao dịch nạp thông tin người dùng bị trì hoãn hoặc không hợp lệ, chúng tôi sẽ hoàn trả đầy đủ ban đầu trong vòng 5 phút.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6">
                <div class="card">
                    <div class="ouricon1"><img src="//naptienrobux.com/Public/home/img/ouricon4.png"></div>
                    <div class="card-body text-white">
                        <div class="card-title font-weight-bold">24 × 7 Live Chat</div>
                        <p class="card-text text-xs">
                            Liên hệ với bộ phận Hỗ trợ Trực tuyến của chúng tôi để được giúp đỡ nếu bạn có bất kỳ câu hỏi nào về cổng nạp hoặc hệ thống thanh toán của chúng tôi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end our -->

</main>
<footer>
    <div class="container-fluid bgc-white footer-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <ul class="nav justify-content-center text-md">
                                            </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="text-md">Copyright © 2019-2020, www.NapTienRobux.Com. All rights reserved</p>
                    <a href="#" title="DMCA.com Protection Status" class="dmca-badge"> <img src ="images.dmca.com/Badges/dmca_protected_sml_120b4a8f4a8f.png?ID=1d162d68-6feb-4004-90a1-9bdf2c960308"  alt="DMCA.com Protection Status" /></a>  <script src="images.dmca.com/Badges/DMCABadgeHelper.min.js"> </script>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- jQuery -->
<script type="text/javascript" defer="defer">
  $(document).ready(function(){
    $('iframe#ytb').attr('src', 'https://www.youtube.com/embed/77Ase9HimEc');    
  });
</script>

       


    </div>
  </div>  </div>

<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.1/js/bootstrap.js"></script>
<style>

.badge {
    padding: 0.45em 0.4em;
    font-weight: 500;
}
    .badge-pill {
    padding-right: 1.2em;
    padding-left: 1.2em;
    border-radius: 10rem;
    font-size: 13px;
}
.badge-primary {
    color: #fff;
    background-color: #ffa000;
}
</style>
</body>
</html>