<?php
// All public PHP pages are in the site root. Derive the mount path from
// SCRIPT_NAME, which may be extensionless under some PHP handlers.
$scriptUrl = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$base = rtrim(str_ends_with($scriptUrl, '/') ? $scriptUrl : dirname($scriptUrl), '/');
if (preg_match('~^(.*)/rvff(?:/2026/[a-z0-9-]+|/2027/poster-contest|/index)?(?:\.php)?/?$~D', $scriptUrl, $mount)) $base = $mount[1];
function url($path='') {
    global $base;
    $path = ltrim($path, '/');
    // Only public top-level PHP page names become clean URLs.
    $path = preg_replace_callback('~^([a-zA-Z0-9_-]+)\.php(?=[?#]|$)~', function($m) {
        return $m[1] === 'index' ? '' : $m[1];
    }, $path);
    $routes = ['river-valley-film-festival'=>'rvff/','rvff-2026-art-of-film-publicity-panel'=>'rvff/2026/art-of-film-publicity-panel','rvff-2026-baby-love'=>'rvff/2026/baby-love','rvff-2026-batter-up-queen'=>'rvff/2026/batter-up-queen','rvff-2026-brotherly-hypocrisy'=>'rvff/2026/brotherly-hypocrisy','rvff-2026-crime-and-parody'=>'rvff/2026/crime-and-parody','rvff-2026-delco-the-movie'=>'rvff/2026/delco-the-movie','rvff-2026-digital-program'=>'rvff/2026/digital-program','rvff-2026-do-evil-thoughts-make-an-evil-man'=>'rvff/2026/do-evil-thoughts-make-an-evil-man','rvff-2026-dobrina'=>'rvff/2026/dobrina','rvff-2026-friends-of-duke-lake'=>'rvff/2026/friends-of-duke-lake','rvff-2026-grand-jury'=>'rvff/2026/grand-jury','rvff-2026-grizzly-peak'=>'rvff/2026/grizzly-peak','rvff-2026-high-stakes'=>'rvff/2026/high-stakes','rvff-2026-hometown-filmmaking-panel'=>'rvff/2026/hometown-filmmaking-panel','rvff-2026-il-mio-posto-a-tavola'=>'rvff/2026/il-mio-posto-a-tavola','rvff-2026-immolation'=>'rvff/2026/immolation','rvff-2026-in-the-middle-of-something'=>'rvff/2026/in-the-middle-of-something','rvff-2026-job-51'=>'rvff/2026/job-51','rvff-2026-on-borrowed-time'=>'rvff/2026/on-borrowed-time','rvff-2026-on-the-flip-side'=>'rvff/2026/on-the-flip-side','rvff-2026-pest'=>'rvff/2026/pest','rvff-2026-plush-monkey'=>'rvff/2026/plush-monkey','rvff-2026-raging-midlife'=>'rvff/2026/raging-midlife','rvff-2026-rotten-apple'=>'rvff/2026/rotten-apple','rvff-2026-saari'=>'rvff/2026/saari','rvff-2026-saba'=>'rvff/2026/saba','rvff-2026-schedule'=>'rvff/2026/schedule','rvff-2026-selections'=>'rvff/2026/selections','rvff-2026-shucking-tradition'=>'rvff/2026/shucking-tradition','rvff-2026-something-else-tonight'=>'rvff/2026/something-else-tonight','rvff-2026-sunset-smudge'=>'rvff/2026/sunset-smudge','rvff-2026-take-from-me'=>'rvff/2026/take-from-me','rvff-2026-tapes'=>'rvff/2026/tapes','rvff-2026-tetrarch'=>'rvff/2026/tetrarch','rvff-2026-the-dying-business'=>'rvff/2026/the-dying-business','rvff-2026-the-hunt-for-the-sarayetti'=>'rvff/2026/the-hunt-for-the-sarayetti','rvff-2026-the-witchdoctor-and-the-windmill'=>'rvff/2026/the-witchdoctor-and-the-windmill','rvff-2026-transforming-the-beautiful-game'=>'rvff/2026/transforming-the-beautiful-game','rvff-2026-tuna-tartare'=>'rvff/2026/tuna-tartare','rvff-2026-wheres-my-ghost'=>'rvff/2026/wheres-my-ghost','rvff-2026-yer-smackin'=>'rvff/2026/yer-smackin','rvff-2027-poster-contest'=>'rvff/2027/poster-contest'];
    $parts = preg_split('/(?=[?#])/', $path, 2);
    if (isset($routes[$parts[0]])) $path = $routes[$parts[0]].($parts[1] ?? '');
    elseif (str_starts_with($path, 'RVFF2026/')) $path = 'rvff/2026/'.substr($path,9);
    return $base.'/'.$path;
}
// Content-based version changes whenever an asset changes, even if upload preserves timestamps.
function asset_url($path) {
    $file = dirname(__DIR__).'/'.ltrim($path,'/');
    return url($path).'?v='.(is_file($file) ? substr(hash_file('sha256',$file),0,12) : '5');
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
$embeds = [
 'events'=>['type'=>'elfsight','id'=>'3e54e582-dc13-49d9-8e38-8fb2a76daafa'],
 'committee'=>['type'=>'elfsight','id'=>'3e54e582-dc13-49d9-8e38-8fb2a76daafa'],
 'donate'=>['type'=>'zeffy','url'=>''],
 'contact'=>['type'=>'cognito','url'=>'https://www.cognitoforms.com/f/1zmgNzcw5E6m8dk1DznF7Q/20','height'=>950],
 'art-submissions'=>['type'=>'cognito','url'=>'https://www.cognitoforms.com/f/1zmgNzcw5E6m8dk1DznF7Q/19','height'=>670],
 'artisan'=>['type'=>'cognito','url'=>''], // use provider's iframe URL
];
