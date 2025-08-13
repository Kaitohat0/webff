<?php
function datlight_format($var){
	$dulieu = trim(addslashes(htmlspecialchars($var)));
	return $dulieu;    
}

function check_trangthai($trangthai){
	if($trangthai == 0){
		return 'Chờ duyệt';
	}
	if($trangthai == 1){
		return 'Thẻ sai không Nhận Được Robux';
	}
	if($trangthai == 2){
		return 'Thành công Nhận Được Robux';
	}
}


function convert_time($timestamp)
{
  $time_ago        = strtotime($timestamp);
  $current_time    = time();
  $time_difference = $current_time - $time_ago;
  $seconds         = $time_difference;
  $minutes         = round($seconds / 60); // value 60 is seconds  
  $hours           = round($seconds / 3600); //value 3600 is 60 minutes * 60 sec  
  $days            = round($seconds / 86400); //86400 = 24 * 60 * 60;  
  $weeks           = round($seconds / 604800); // 7*24*60*60;  
  $months          = round($seconds / 2629440); //((365+365+365+365+366)/5/12)*24*60*60  
  $years           = round($seconds / 31553280); //(365+365+365+365+366)/5 * 24 * 60 * 60  
  if ($seconds <= 60) {
    return "Vừa xong";
  } else if ($minutes <= 60) {
    if ($minutes == 1) {
      return "Một phút trước";
    } else {
      return "$minutes phút trước";
    }
  } else if ($hours <= 24) {
    if ($hours == 1) {
      return "Một giờ trước";
    } else {
      return "$hours giờ trước";
    }
  } else if ($days <= 7) {
    if ($days == 1) {
      return "Hôm qua";
    } else {
      return "$days ngày trước";
    }
  } else if ($weeks <= 4.3) //4.3 == 52/12  
    {
    if ($weeks == 1) {
      return "Một tuần trước";
    } else {
      return "$weeks tuần trước";
    }
  } else if ($months <= 12) {
    if ($months == 1) {
      return "Một tháng trước";
    } else {
      return "$months tháng trước";
    }
  } else {
    if ($years == 1) {
      return "Một năm trước";
    } else {
      return "$years năm trước";
    }
  }
}

function time_stamp($time){
    $periods = array("giây", "phút", "giờ", "ngày", "tuần", "tháng", "năm", "thập kỉ");
    $lengths = array("60","60","24","7","4.35","12","10");
    $now = time();
    $difference = $now - $time;
    $tense = "trước";
    for($j = 0; $difference >= $lengths[$j] && $j < count($lengths)-1; $j++) {
       $difference /= $lengths[$j];
    }
   $difference = round($difference);
   return "cách đây $difference $periods[$j]";
}

?>