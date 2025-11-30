<?php 

Class Image_class
{

function resize_image_crop($original_image_path,$cropped_image_path,$width,$height,$where="mid") {

	$extension = explode(".",$original_image_path);
	$extension = end($extension);
										
		if (strtolower($extension) == "jpg") {
	 
			@$image = imagecreatefromjpeg($original_image_path);

 		}elseif (strtolower($extension) == "jpeg") {
	
			@$image = imagecreatefromjpeg($original_image_path);
			
		}elseif (strtolower($extension) == "png") {
		
			@$image = imagecreatefrompng($original_image_path);
			
		}elseif (strtolower($extension) == "gif") {
			
			@$image = imagecreatefromgif($original_image_path);
		
		}else{
		
			$extension = "jpg";
			$image = imagecreatefromjpeg($original_image_path);
		}
		
		$orientation = 0;
		 
			if ((strtolower($extension) == "jpg") || (strtolower($extension) == "jpeg")) { 
				//check image orientation
				@$exif = exif_read_data($original_image_path);
				 
				if (isset($exif['Orientation'])) {
					$a = $exif['Orientation'];
					
					
					if ($a == 3) {
						
						$orientation = 180;
					 
					}elseif ($a == 5) {
						
						$orientation = -90;
						
					}elseif ($a == 6) {
						
						$orientation = -90;
					 
					}elseif ($a == 7) {
						
						$orientation = -90;
						 
					}elseif ($a == 8) {
						
						$orientation = 90;
					 
					}
				
				}
				
			}

 	 		 				
	//start the actual cropping
    $w = @imagesx($image); 
    $h = @imagesy($image); 
    if ((!$w) || (!$h)) { $GLOBALS['errors'][] = 'Image couldn\'t be resized because it wasn\'t a valid image.'; return false; }
    if (($w == $width) && ($h == $height)) {
	
		$new_w = $w;
		$new_h = $h;
		
	    
	}else{
		
	    
	    $ratio = $width / $w;
	    $new_w = $width;
	    $new_h = $h * $ratio;
	    
	    
	    if ($new_h < $height) {
	        $ratio = $height / $h;
	        $new_h = $height;
	        $new_w = $w * $ratio;
	    }

    }
    
    $image2 = imagecreatetruecolor ($new_w, $new_h);
    imagecopyresampled($image2,$image, 0, 0, 0, 0, $new_w, $new_h, $w, $h);

   
    if (($new_h != $height) || ($new_w != $width)) {
        $image3 = imagecreatetruecolor ($width, $height);
        if ($new_h > $height) { 
            $extra = $new_h - $height;
            $x = 0; 
          
			
			
			if ($where == "top") {
			
				$y = 0;
				
			}elseif($where == "mid") {
			
				 $y = round($extra / 2);
				 
			}elseif($where == "bottom") {
			
				 $y = round($extra);
			}
			
			 
            imagecopyresampled($image3,$image2, 0, 0, $x, $y, $width, $height, $width, $height);
        } else {
            $extra = $new_w - $width;
            $x = round($extra / 2); 
            $y = 0; 
             
            imagecopyresampled($image3,$image2, 0, 0, $x, $y, $width, $height, $width, $height);
        }


        imagedestroy($image2);
		
		
		if($orientation != 0){
		
			
			$image3 = imagerotate($image3, $orientation, 0);
					 
		}
	
		
		imagejpeg($image3,$cropped_image_path,100);
		imagedestroy($image3);
		return true;
		
    } else {
        
		
		if($orientation != 0){
		
			
			$image2 = imagerotate($image2, $orientation, 0);
					 
		}
	
		
		imagejpeg($image2,$cropped_image_path,100);
		imagedestroy($image2);
		return true;
		
    }
	
 
}
										

function resize_image_max($original_image_path,$resized_image_path,$max_width,$max_height) {
	
	
	$extension = explode(".",$original_image_path);
	$extension = end($extension);
										
		if (strtolower($extension) == "jpg") {
	
			@$image = imagecreatefromjpeg($original_image_path);
			
		}elseif (strtolower($extension) == "jpeg") {
	
			@$image = imagecreatefromjpeg($original_image_path);
			
		}elseif (strtolower($extension) == "png") {
		
			@$image = imagecreatefrompng($original_image_path);
			
		}elseif (strtolower($extension) == "gif") {
			
			@$image = imagecreatefromgif($original_image_path);
		
		}else{
		
			
			$extension = "jpg";
			@$image = imagecreatefromjpeg($original_image_path);
		}
	
		$orientation = 0;
		 
			if ((strtolower($extension) == "jpg") || (strtolower($extension) == "jpeg")) { 
				
				if(@$exif = exif_read_data($original_image_path)){
				 
				if (isset($exif['Orientation'])) {
					$a = $exif['Orientation'];
					
					if ($a == 3) {
						
						$orientation = 180;
					 
					}elseif ($a == 5) 
						
						$orientation = -90;
						
					}elseif ($a == 6) 
						
						$orientation = -90;
					 
					}elseif ($a == 7) 
						
						$orientation = -90;
						 
					}elseif ($a == 8) {
						
						$orientation = 90;
					 
					}
				
				}
				
				}
				 
				
			}

	
    $w = imagesx($image);\
    $h = imagesy($image); 
    if ((!$w) || (!$h)) { $GLOBALS['errors'][] = 'Image couldn\'t be resized because it wasn\'t a valid image.'; return false; }

    if (($w <= $max_width) && ($h <= $max_height)) {
	
	$new_w = $w;
	$new_h = $h;
		 
	}else{
	
	
		$ratio = $max_width / $w;
		$new_w = $max_width;
		$new_h = $h * $ratio;
		
		if ($new_h > $max_height) {
			$ratio = $max_height / $h;
			$new_h = $max_height;
			$new_w = $w * $ratio;
		}
    
	}
	
	
    $new_image = imagecreatetruecolor ($new_w, $new_h);
    imagecopyresampled($new_image,$image, 0, 0, 0, 0, $new_w, $new_h, $w, $h);
 
	if($orientation != 0){

		$new_image = imagerotate($new_image, $orientation, 0);

	}
	
 	imagejpeg($new_image,$resized_image_path,100);
	imagedestroy($new_image);
 
	return true;
		
}

function get_thumbnail($file,$width = 300,$height = 300){
 
		if(file_exists($file)){
		
			$file_extention = explode(".",$file);
			$file_extention = end($file_extention);
			
			if(strtolower($file_extention) == "jpg" || strtolower($file_extention) == "jpeg"){
			
				$thumb = str_replace("." . $file_extention,"_thumb." . $file_extention,$file);
		 
		  
				if(file_exists($thumb)){
		  
					return $thumb;
				 
				}else{
				
					make_new:
				 
						$this->resize_image_crop($file,$thumb,$width,$height);
				 
					
					if(file_exists($thumb)){
					
						return $thumb;
					
					}else{
					
						return($file);
						
					}
					
				}
				
			}else{
			
				return $file;
			
			}

		}else{
		
			return $file;
		
		}

	}

}

?>