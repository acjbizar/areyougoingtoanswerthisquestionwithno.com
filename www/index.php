<?php

$a = get_a();
$a1 = strtolower(trim(rawurldecode($a)));
$a2 = escape_html(rawurldecode($a));
$description = 'A seemingly simple question, with at least two options provided. Inspired by L’indovinello più difficile del mondo (The Hardest Logic Puzzle Ever). Answer as many times as you want.';
$title = 'Are you going to answer this question with “no”?';
$url = 'https://areyougoingtoanswerthisquestionwithno.com/';
$image = 'https://cdn.areyougoingtoanswerthisquestionwithno.com/icon-256x256.png';
$screenshot = 'https://netplasticism.com/images/screenshot-1024x768-89.jpg';
// An answer must not depend on database availability for its display.
if ($a !== '') {
    try {
        $config = @parse_ini_file(dirname(__DIR__, is_local() ? 2 : 1) . '/config.ini');
        if (!is_array($config) || !isset($config['database_username'], $config['database_password'])) {
            throw new RuntimeException('Answer database configuration unavailable.');
        }

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $db = new mysqli('db.acjs.net', $config['database_username'], $config['database_password'], 'acjs');
        $db->set_charset('utf8mb4');
        $statement = $db->prepare('INSERT INTO `answer2` (`created`, `a`, `server`) VALUES (?, ?, ?)');
        $created = time();
        // Keep the existing schema, but do not collect request headers, IP addresses or server state.
        $metadata = serialize([]);
        $statement->bind_param('iss', $created, $a, $metadata);
        $statement->execute();
        $statement->close();
        $db->close();
    } catch (Throwable $error) {
        error_log('Answer recording unavailable.');
    }
}

$r1 = mt_rand(16, 239);
$g1 = mt_rand(16, 239);
$b1 = mt_rand(16, 239);
$r0 = $r1 - 16;
$g0 = $g1 - 16;
$b0 = $b1 - 16;
$r2 = $r1 + 16;
$g2 = $g1 + 16;
$b2 = $b1 + 16;

$r = '<!doctype html>';
$r .= '<html dir="ltr" itemscope itemtype="https://schema.org/WebPage" lang="en">';
$r .= '<head>';
$r .= '<meta charset=utf-8>';
$r .= '<meta name="apple-mobile-web-app-capable" content="yes">';
$r .= '<meta name="description" content="' . $description . '">';
$r .= '<meta name="twitter:card" content="summary">';
$r .= '<meta name="twitter:creator" content="@ACJ">';
$r .= '<meta name="viewport" content="initial-scale=1.0, width=device-width">';
$r .= '<meta itemprop="image" content="' . $image . '">';
$r .= '<meta property="fb:admins" content="509248955">';
$r .= '<meta property="og:description" content="' . $description . '">';
$r .= '<meta property="og:image" content="' . $screenshot . '">';
$r .= '<meta property="og:title" content="' . $title . '">';
$r .= '<meta property="og:type" content="website">';
$r .= '<meta property="og:url" content="' . $url . '">';
$r .= '<title>' . $title . '</title>';
$r .= '<link rel="apple-touch-icon-precomposed" href="' . $image . '">';
$r .= '<link rel="author" href="https://alexanderchristiaanjacob.com/" title="Alexander Christiaan Jacob">';
$r .= '<link rel="canonical" href="' . $url . '">';
$r .= '<link rel="icon" href="data:image/x-icon;base64,AAABAAEAEBAQAAEABAAoAQAAFgAAACgAAAAQAAAAIAAAAAEABAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAgICAAP///wAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAIiIiIiIiIiIiIREREREREiIAAAAAAAASIgEiIiIiIBIiASIiIiIgEiIBIiIiIiASIgEiIiIiIBIiASIiIiIgEiIBIiIiIiASIgEiIiIiIBIiASIiIiIgEiIBIiIiIiASIgEREREREBIiAAAAAAAAIiIiIiIiIiIiIiIiIiIiIiIAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA">';
$r .= '<style>';
$r .= ':root{';
$r .= '--c1:rgb(' . $r0 . ', ' . $g0 . ', ' . $b0 . ');';
$r .= '--c2:rgb(' . $r2 . ', ' . $g2 . ', ' . $b2 . ');';
$r .= '}';
$r .= ':root{text-rendering:optimizelegibility}*,*::after,*::before{border:0;box-sizing:border-box;list-style:none;margin:0;padding:0;text-decoration:none}a{align-items:center;color:#000;display:flex;flex:1 1 auto;height:100%;justify-content:center;padding:24px;padding:min(24px,4vw);text-shadow:.0625em .0625em 0 var(--c1)}a:hover{background:#000;color:#fff;text-shadow:.0625em .0625em var(--c2)}a:focus-visible{outline:2px solid currentColor;outline-offset:-4px}body{display:flex;flex-direction:column;min-height:100vh;min-height:100dvh}h1{display:flex;flex:1 1 auto;flex-direction:column;font-size:120px;font-size:15vmin;font-weight:normal;line-height:.8;padding:.2em;text-align:center}html{background:#fff;font:normal 16px/1.5 "Helvetica Neue",Helvetica,Arial,sans-serif}ul{display:flex;flex:1 1 auto}ul li{flex:1 1 auto;min-width:0;overflow-wrap:anywhere;font-size:144px;font-size:12vw;font-weight:bold;line-height:1;padding:.2em;text-align:center}.active{background:#000}.active a{color:#fff;text-shadow:.0625em .0625em var(--c2)}';
$r .= '</style>';
$r .= '</head>';
$r .= '<body>';
$r .= '<h1' . ($a === '' ? ' class="active"' : '') . '><a href="' . answer_href('') . '"' . ($a === '' ? ' aria-current="page"' : '') . '>' . $title . '</a></h1>';
$r .= '<ul>';
$r .= '<li' . ($a1 === 'yes' ? ' class="active"' : '') . '><a href="' . answer_href('yes') . '"' . ($a1 === 'yes' ? ' aria-current="true"' : '') . '>Yes</a></li>';
$r .= '<li' . ($a1 === 'no' ? ' class="active"' : '') . '><a href="' . answer_href('no') . '"' . ($a1 === 'no' ? ' aria-current="true"' : '') . '>No</a></li>';
if ($a !== '' && $a1 !== 'yes' && $a1 !== 'no') $r .= '<li class="active"><a href="' . answer_href($a) . '" aria-current="true">' . $a2 . '</a></li>';
$r .= '</ul>';
$r .= '</body>';
$r .= '</html>';

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');

echo $r;

function answer_base(): string
{
    $directory = trim(dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'), '/');
    return $directory === '' || $directory === '.' ? '/' : '/' . $directory . '/';
}

function get_a(): string
{
    $path = explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
    $base = answer_base();
    return str_starts_with($path, $base) ? substr($path, strlen($base)) : '';
}

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function answer_href(string $answer): string
{
    return escape_html(answer_base() . implode('/', array_map(static function ($part) {
        return rawurlencode(rawurldecode($part));
    }, explode('/', ltrim($answer, '/')))));
}

function is_local(): bool
{
    return isset($_SERVER['SERVER_ADDR']) && in_array($_SERVER['SERVER_ADDR'], ['127.0.0.1', '::1'], true);
}
