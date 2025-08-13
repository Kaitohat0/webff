<?php
    class app {
        public function curl(){
            
        }
        
        function format_string_input($string){
        	$text = trim(addslashes(htmlspecialchars($string)));
        	return $text;    
        }
        
        public function base(){
            return $this->format_string_input($_GET['url']);
        }
        
        public function view($file){
            require __DIR__."/../view/".$file.'.php';
        }
        
        public function sent_tsr($loai, $gia, $seri, $pin, $partner_id, $partner_key){
            $request_id = rand(100000000, 999999999);  //Mã đơn hàng của bạn
            $command = 'charging';  // Nap the
            $url = 'https://thesieure.com/chargingws/v2';
    
            $dataPost = array();
            $dataPost['request_id'] = $request_id;
            $dataPost['code'] = $pin;
            $dataPost['partner_id'] = $partner_id;
            $dataPost['serial'] = $seri;
            $dataPost['telco'] = $loai;
            $dataPost['command'] = $command;
            ksort($dataPost);
            $sign = $partner_key;
            foreach ($dataPost as $item) {
                $sign .= $item;
            }
            
            $mysign = md5($sign);
    
            $dataPost['amount'] = $gia;
            $dataPost['sign'] = $mysign;
    
            $data = http_build_query($dataPost);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            $actual_link = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
            curl_setopt($ch, CURLOPT_REFERER, $actual_link);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = curl_exec($ch);
            curl_close($ch);
            return $result;
        }
    }
?>