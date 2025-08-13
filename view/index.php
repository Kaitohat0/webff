<?php
	if($kun->is_mobile()) {
		if($kun->hienthi_web('napthe_mobile') == 1) {
			require $root.'/view/Widget/Top_Widget.php';			
		}
	}else {		
		if($kun->hienthi_web('napthe_pc') == 1) {
			require $root.'/view/Widget/Top_Widget.php';			
		}
	}
?>



<div class="c-content-box c-size-md c-bg-white">
<div class="container">

<div class="c-content-client-logos-slider-1  c-bordered" data-slider="owl">

<div class="c-content-title-1">
<h3 class="c-center c-font-uppercase c-font-bold">Vòng Quay Free FIRE</h3>
<div class="c-line-center c-theme-bg"></div>
</div>

<div class="row row-flex-safari game-list">



<?php 
	$res = mysqli_query($kun->connect_db(), "SELECT * FROM `vongquay_kimcuong` ORDER BY `id` DESC");
	while ($row = mysqli_fetch_array($res)) {
		if($row['status'] == 'true') {
	 ?>

<div class="col-sm-3 col-xs-6 p-5">
	<div class="classWithPad">
		<div class="news_image">
			<a href="/vongquaykimcuong/<?php echo $kun->rewrite($row['name'])?>-<?php echo $row['id'];?>.html" class="">
				<img src="<?php echo $kun->vongquaykimcuong_image($row['id'], 'thumb');?>"></a>
				</div>
					<div class="news_title"><a href="/vongquaykimcuong/<?php echo $kun->rewrite($row['name'])?>-<?php echo $row['id'];?>.html"><?php echo $row['name'];?></a></div>
						<div class="news_description">
						<p>Đã quay: <?php echo number_format($row['sudung'])?></p>
						</div>
					<div class="a-more">
					<div class="row">
					<div class="col-xs-12">
					<div class="view">
						<a href="/vongquaykimcuong/<?php echo $kun->rewrite($row['name'])?>-<?php echo $row['id'];?>.html">Quay Ngay</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

	<?php } } ?>

	</div>

</div>

</div>

</div>

	<div class="c-content-box c-size-md c-bg-white">
<div class="container">

<div class="c-content-client-logos-slider-1  c-bordered" data-slider="owl">

<div class="c-content-title-1">
<h3 class="c-center c-font-uppercase c-font-bold">Danh Mục Dịch Vụ </h3>
<div class="c-line-center c-theme-bg"></div>
</div>

<div class="row row-flex-safari game-list">

	<?php if($kun->hienthi_game('sieucapff') == 1) { ?>
<?php 
$ros = mysqli_fetch_assoc(mysqli_query($kun->connect_db(), "SELECT * FROM `setting_sieucap`"));
?>
<div class="col-sm-3 col-xs-6 p-5">
	<div class="classWithPad">
		<div class="news_image">
			<a href="/sieucap" class="">
				<img src="<?php echo $kun->hinhanh_game('sieucapff');?>"></a>
				</div>
					<div class="news_title"><a href="/sieucap">Vòng Quay Giải Cứu Thế Giới <?php echo $kun->compact_number($ros['giatien']);?></a></div>
						<div class="news_description">
						<p>Tỷ Lệ Trúng: 100%</p>
						</div>
					<div class="a-more">
					<div class="row">
					<div class="col-xs-12">
					<div class="view">
						<a href="/sieucap">Quay Ngay</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
 <?php } ?>






<?php if($kun->hienthi_game('lattheff') == 1) { ?>
<div class="col-sm-3 col-xs-6 p-5">
	<div class="classWithPad">
		<div class="news_image">
			<a href="/latthe" class="">
				<img src="<?php echo $kun->hinhanh_game('lattheff');?>"></a>
				</div>
					<div class="news_title"><a href="/latthe">Lật Hình May Mắn</a></div>
						<div class="news_description">
						<p>Tỷ Lệ Trúng: 100%</p>
						</div>
					<div class="a-more">
					<div class="row">
					<div class="col-xs-12">
					<div class="view">
						<a href="/latthe">Lật Ngay</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
 <?php } ?>

	<?php if($kun->hienthi_game('homthinhff') == 1) {
 ?>
<div class="col-sm-3 col-xs-6 p-5">
	<div class="classWithPad">
		<div class="news_image">
			<a href="/homthinhbian" class="">
				<img src="<?php echo $kun->hinhanh_game('homthinhff');?>"></a>
				</div>
				<?php

				?>
					<div class="news_title"><a href="/homthinhbian">Hòm Thính Kim Cương</a></div>
						<div class="news_description">
						<p>Đang Bán: <?php echo $kun->demhomthinhbian('conlai');?></p>
						</div>
					<div class="a-more">
					<div class="row">
					<div class="col-xs-12">
					<div class="view">
						<a href="/homthinhbian">Nhặt Ngay</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
 <?php } ?>

<?php if($kun->hienthi_game('codesungff') == 1) { ?>
<div class="col-sm-3 col-xs-6 p-5">
	<div class="classWithPad">
		<div class="news_image">
			<a href="/vongquaycodesung.html" class="">
				<img src="https://shopsykeo.com/public/images/cdss.jpg"></a>
				</div>
					<div class="news_title"><a href="/vongquaycodesung.html">Vòng Quay Code Súng</a></div>
						<div class="news_description">
						<p>Đã quay: 102</p>
						</div>
					<div class="a-more">
					<div class="row">
					<div class="col-xs-12">
					<div class="view">
						<a href="/vongquaycodesung.html">Quay Ngay</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

 <?php } ?>

<?php if($kun->hienthi_game('vanmayff') == 1) {
$ross = mysqli_fetch_assoc(mysqli_query($kun->connect_db(), "SELECT * FROM `setting_bingo`"));
 ?>
<div class="col-sm-3 col-xs-6 p-5">
	<div class="classWithPad">
		<div class="news_image">
			<a href="vanmaybingo" class="">
				<img src="<?php echo $kun->hinhanh_game('vanmayff');?>"></a>
				</div>
					<div class="news_title"><a href="/vanmaybingo">Vận May Bingo</a></div>
						<div class="news_description">
							<p>Tỷ Lệ Trúng: 100%</p>
						</div>
					<div class="a-more">
					<div class="row">
					<div class="col-xs-12">
					<div class="view">
						<a href="/vanmaybingo">Chơi Ngay</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>


<?php if($kun->hienthi_game('banaccff') == 1) { ?>
<div class="col-sm-3 col-xs-6 p-5">
	<div class="classWithPad">
		<div class="news_image">
			<a href="/nickfreefire" class="">
				<img src="<?php echo $kun->hinhanh_game('banaccff');?>"></a>
				</div>
					<div class="news_title"><a href="/nickfreefire">BÁN TÀI KHOẢN FREEFIRE</a></div>
						<div class="news_description">
						<p>Đang Bán: <?php echo $kun->count_acc_ff('conlai');?> Acc</p>
						</div>
					<div class="a-more">
					<div class="row">
					<div class="col-xs-12">
					<div class="view">
						<a href="/nickfreefire">Mua Ngay</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>











</div>

</div>

</div>

</div>

<div class="c-content-box c-size-md c-bg-white">
<div class="container">

<div class="c-content-client-logos-slider-1  c-bordered" data-slider="owl">

<div class="c-content-title-1">
<h3 class="c-center c-font-uppercase c-font-bold">Random Free Fire</h3>
<div class="c-line-center c-theme-bg"></div>
</div>

<div class="row row-flex-safari game-list">
	<?php 
	$res = mysqli_query($kun->connect_db(), "SELECT * FROM `random_freefire` ORDER BY `id` DESC");
	while ($row = mysqli_fetch_array($res)) {
		if($row['status'] == 'true') {
			$count = mysqli_num_rows(mysqli_query($kun->connect_db(), "SELECT * FROM `random_freefire_nick` WHERE `status`='true' AND `cname`='".$row['cname']."'"));
	 ?>


	<div class="col-sm-3 col-xs-6 p-5">
	<div class="classWithPad">
		<div class="news_image">
			<a href="/random-freefire/<?php echo $row['cname'];?>">
			<img src="<?php echo $row['thumb'];?>">
			<span class="ms">Giá: <?php echo number_format($row['giatien'])?>đ</span>

			</a>
			</div>

			<div class="attribute_info">
					<div class="news_title"><a href="/random-freefire/<?php echo $row['cname'];?>"><?php echo $row['name'];?></a></div>
					<div class="news_title"><a href="/random-freefire/<?php echo $row['cname'];?>"><?php echo $row['mota'];?></a></div>
						<div class="news_description">
						<p>Còn Lại: <?php echo number_format($count)?></p>
						</div>
			<div class="a-more">
			<div class="row">
			<div class="col-xs-12">
					<div class="view">
						<a href="/random-freefire/<?php echo $row['cname'];?>">Mua Ngay</a>
					</div>
			</div>


			</div>
			</div>


			</div>
			</div>
		</div>

	<?php } } ?>

</div>

</div>

</div>

</div>



