<?php
// Configure trusted provider URLs in config.php, never from visitor input.
function embed($key, $label, $fallback='') { global $embeds; $item=$embeds[$key]??[]; $type=$item['type']??'';
if($type==='elfsight' && preg_match('/^[a-f0-9-]{36}$/i',$item['id']??'')) { static $loaded=false; if(!$loaded){echo '<script src="https://elfsightcdn.com/platform.js" async></script>'; $loaded=true;} echo '<div class="elfsight-app-'.e($item['id']).'" data-elfsight-app-lazy></div>'; }
elseif(in_array($type,['zeffy','google','cognito'],true) && filter_var($item['url']??'',FILTER_VALIDATE_URL) && parse_url($item['url'],PHP_URL_SCHEME)==='https') { echo '<iframe class="form-frame" title="'.e($label).'" src="'.e($item['url']).'" height="'.(int)($item['height']??780).'" loading="lazy" allow="payment"></iframe>'; if($type==='cognito'){static $cognitoLoaded=false; if(!$cognitoLoaded){echo '<script src="https://www.cognitoforms.com/f/iframe.js"></script>'; $cognitoLoaded=true;}} echo '<p><a href="'.e($item['url']).'" target="_blank" rel="noopener">Open form in a new window</a></p>'; }
else { echo '<div class="embed-placeholder"><strong>'.e($label).'</strong><p>This integration has not yet been configured.</p>'; if($fallback) echo '<a href="'.e($fallback).'">Visit the current website ↗</a>'; echo '</div>'; }
}
