<?php
$galleryArchiveMenu=site_menus()['main'];
$galleryArchiveExists=false;
$galleryArchiveScan=function(array $rows)use(&$galleryArchiveScan,&$galleryArchiveExists){foreach($rows as $r){if(empty($r['external'])&&($r['target']??'')==='gallery-artists')$galleryArchiveExists=true;$galleryArchiveScan($r['children']??[]);}};
$galleryArchiveScan($galleryArchiveMenu);
if(!$galleryArchiveExists){
 $galleryArchiveInsert=function(array &$rows)use(&$galleryArchiveInsert):bool{foreach($rows as $i=>&$r){if(empty($r['external'])&&($r['target']??'')==='current-exhibition-schedule'){array_splice($rows,$i+1,0,[['label'=>'Past Exhibitions','target'=>'gallery-artists','external'=>false,'visible'=>true,'children'=>[]]]);return true;}if(!empty($r['children'])&&$galleryArchiveInsert($r['children']))return true;}return false;};
 $galleryArchiveInsert($galleryArchiveMenu);
}
?>
<nav aria-label="Main navigation"><button class="menu-toggle" aria-expanded="false" aria-controls="nav-links">Menu</button><div id="nav-links" class="nav-links">
<?php foreach(site_visible($galleryArchiveMenu) as $i=>$r):$has=(bool)$r['children'];$id='submenu-'.$i;if($has):?><div class="nav-group"><?php endif;site_link($r,$r['label']==='Support Us!'?'nav-cta':'');if($has):?><button class="submenu-toggle" aria-label="<?=e($r['label'])?> submenu" aria-expanded="false" aria-controls="<?=e($id)?>">▾</button><div class="submenu" id="<?=e($id)?>" hidden><?php site_subnav($r['children']);?></div></div><?php endif;endforeach;?></div></nav>
