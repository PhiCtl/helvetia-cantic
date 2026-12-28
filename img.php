<?php
	$filename="https://www.helvetia-cantic.ch/album/2021/DSC03974.JPG";
	$newwidth=150;
	$newheight=150;
	
	list($width, $height) = getimagesize($filename);
	if($width > $height && $newheight < $height){
		$newheight = $height / ($width / $newwidth);
	} else if ($width < $height && $newwidth < $width) {
		$newwidth = $width / ($height / $newheight);   
	} else {
		$newwidth = $width;
		$newheight = $height;
	}

	$thumb = imagecreatetruecolor($newwidth, $newheight);
	$source = imagecreatefromjpeg($filename);
	imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
	
	ob_start ();
	
	imagejpeg($thumb);
	imagedestroy($thumb);

    $data = ob_get_contents ();

    ob_end_clean ();

    $image = "<img src='data:image/jpeg;base64,".base64_encode ($data)."'>";
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0   Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Img</title>
</head>
<body>

<?php 
	echo "=>".$width."=>".$height."=>".$newwidth."=>".$newheight;
	echo $image;
?> 

</body>
</html>