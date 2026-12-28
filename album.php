<?php

	$margin=100;
	include 'header.php';
	
	/*function resizeImage($filename, $newwidth, $newheight){
		list($width, $height) = getimagesize($filename);
		if($width > $height && $newheight < $height){
			$newheight = $height / ($width / $newwidth);
		} else if ($width < $height && $newwidth < $width) {
			$newwidth = $width / ($height / $newheight);   
		} else {
			$newwidth = $width;
			$newheight = $height;
		}
		$exif=exif_read_data($filename,'IFD0');
		
		$thumb = imagecreatetruecolor($newwidth, $newheight);
		$source = imagecreatefromjpeg($filename);
		imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
		
		if($exif['Orientation']==6){
			$thumb=imagerotate($thumb,-90,0);
		}
		
		ob_start ();
		
		imagejpeg($thumb);
		imagedestroy($thumb);

		$data = ob_get_contents ();

		ob_end_clean ();

		return "data:image/jpeg;base64,".base64_encode ($data);
	}
	
	$dir="/album/".$_GET["a"];
	
	$root = array_filter(scandir(".".$dir), function($item) {
		return !is_dir($item);
	});
		
	$iteration_photos = 12;
	$curr_photo=$_GET["p"];
	
	function disp_photos($root,$dir,$ini,$step){
		foreach(array_slice($root,$ini,$step) as $value)
			{
				if(!($value === '.' || $value === '..')){						
					echo "<div class='col-4 col-sm-4 col-md-3'><a class='lightbox' href='".$dir."/".$value."'><img src='".resizeImage("https://www.helvetia-cantic.ch/".$dir."/".$value, '500', '500')."' alt='".$value."' loading='lazy'></a></div>";
					continue;
				}
				
			}
	}*/
?>

<!--
<script src="https://cdn.jsdelivr.net/npm/masonry-layout@4.2.2/dist/masonry.pkgd.min.js" integrity="sha384-GNFwBvfVxBkLMJpYMOABq3c+d3KnQxudP/mGPkzpZSTYykLBNsZEnG2D9G/X/+7D" crossorigin="anonymous" async></script>

<div class="container gallery-container">

    <h2 id="don" class="featurette-heading fw-normal lh-1">Album photo</h2>	
	<p class="lead">Retrouvez ici les photos de l'<span class="text-primary">édition <?php /*echo $_GET["a"];*/ ?> d'Helvetia Cantic</span>.</p>
  
	<center>
	<?php
		/*foreach(array_slice(scandir("./album/"),2) as $v){
			if ($_GET["a"]==$v){
				echo ' <span class="btn btn-secondary">Helvetia Cantic '.$v.'</span> ';
			}else{
				echo ' <a class="btn btn-primary" href="/album-'.$v.'/">Helvetia Cantic '.$v.'</a> ';
			}
		}
		*/
	?>
	</center>
	
	<link rel="stylesheet" href="/css/baguetteBox.css">
	
    
    <div class="tz-gallery">

        <div  id="myScroll" class="row" data-masonry='{"percentPosition": true }'>

			<?php			
				//disp_photos($root,$dir,$curr_photo,$iteration_photos);
			?>
			


        </div>
		

    </div>
	
	

</div>

<center>
	<?php
	/*if(($curr_photo-$iteration_photos)>0){
		echo '<a class="btn btn-primary" href="/album-'.$_GET["a"].'/'.($curr_photo-$iteration_photos).'/">&laquo;</a>';
	}else if(($curr_photo-$iteration_photos)==0){
		echo '<a class="btn btn-primary" href="/album-'.$_GET["a"].'/">&laquo;</a>';
	}else if($curr_photo==0){
		echo '<span class="btn btn-secondary">&laquo;</span>';
	}else{
		echo '<a class="btn btn-primary" href="/album-'.$_GET["a"].'/">&laquo;</a>';
	}
	 
	echo ' <span class="btn btn-secondary">'.(intdiv($curr_photo,$iteration_photos)+1).' / '.(intdiv(count($root),$iteration_photos)).'</span> ';
	
	if(($curr_photo+$iteration_photos)<=count($root)){
		echo '<a class="btn btn-primary" href="/album-'.$_GET["a"].'/'.($curr_photo+$iteration_photos).'/">&raquo;</a>';
	}else{
		echo '<span class="btn btn-secondary">&raquo;</span>';
	}*/
	?>
</center>

<script src="/js/baguetteBox.js"></script>
<script>
    baguetteBox.run('.tz-gallery');
</script>-->


<div class="container">
<h2 id="photos2022" class="featurette-heading fw-normal lh-1">Photos de l'édition 2022</h2>	  
<?php
include("./album/album-2022.txt");
?>
<h2 id="photos2022" class="featurette-heading fw-normal lh-1">Photos de l'édition 2021</h2>	  
<?php
include("./album/album-2021.txt");
?>
<h2 id="photos2022" class="featurette-heading fw-normal lh-1">Photos de l'édition 2020</h2>	  
<?php
include("./album/album-2020.txt");
?>
</div>

<hr class="featurette-divider">


<?php
	
	include 'footer.php';

?>
