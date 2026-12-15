<?php
// Public navigation and branding settings. Edit site-settings.json to change shared links and labels.
function site_settings(): array {static $data; return $data ??= json_decode(file_get_contents(__DIR__.'/site-settings.json'),true,512,JSON_THROW_ON_ERROR);}
function site_menus(): array {return site_settings()['menus'];}
function site_slug(): string {return $GLOBALS['page_slug'] ?? 'index';}
function site_visible(array $rows): array {$out=[];foreach($rows as $r){if(empty($r['visible'])|| (empty($r['external'])&&in_array($r['target'],['ag3','art-guide-2'],true)))continue;$r['children']=site_visible($r['children']??[]);$out[]=$r;}return $out;}
function site_href(array $r): string {return $r['external']?$r['target']:url($r['target']==='index'?'':$r['target']);}
function site_link(array $r,string $class=''): void {echo '<a href="'.e(site_href($r)).'"'.($class?' class="'.e($class).'"':'').(!$r['external']&&site_slug()===$r['target']?' aria-current="page"':'').'>'.e($r['label']).'</a>';}
function site_subnav(array $rows): void {foreach($rows as $r){site_link($r);if($r['children']){echo '<div class="ff-subnav">';site_subnav($r['children']);echo '</div>';}}}
function chrome_value(string $key): string {return site_settings()['chrome'][$key]??'';}
function chrome_url(string $key): string {$v=chrome_value($key);return str_starts_with($v,'@site/')?url(substr($v,6)):(str_starts_with($v,'assets/')?url($v):$v);}
