<?php
header('Cache-Control: no-store');
header("Content-Security-Policy: script-src 'none'; object-src 'none'; base-uri 'none'; frame-ancestors 'self'");
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');

$theme = isset($_GET['theme']) && is_string($_GET['theme']) ? trim($_GET['theme']) : 'default';
$file = isset($_GET['file']) && is_string($_GET['file']) ? trim($_GET['file']) : 'owner.html';
$allowedFiles = ['owner.html', 'guest.html', 'notice.html'];
$templateRoot = realpath(__DIR__);
$themeDir = preg_match('/\A[A-Za-z0-9_-]+\z/D', $theme)
    ? realpath(__DIR__ . DIRECTORY_SEPARATOR . $theme)
    : false;
$filePath = $themeDir && in_array($file, $allowedFiles, true)
    ? realpath($themeDir . DIRECTORY_SEPARATOR . $file)
    : false;

if (
    false === $templateRoot
    || false === $themeDir
    || dirname($themeDir) !== $templateRoot
    || false === $filePath
    || dirname($filePath) !== $themeDir
    || !is_file($filePath)
) {
    http_response_code(404);
    exit('预览的主题文件夹或主题文件不存在');
}

function renderCommentNotifierPreviewTemplate(string $filePath, string $templateDir): string
{
    $content = file_get_contents($filePath);
    if (false === $content) {
        return '预览文件读取失败';
    }

    $content = preg_replace('#<\?php#', '<!--', $content);
    $content = preg_replace('#\?>#', '-->', $content);
    $demoUsers = [
        ['name' => '月宅', 'md5' => 'bf413cdf4570464b971cb6e0f0a0437a'],
        ['name' => '念', 'md5' => '138be792998aef019362d52276290752'],
        ['name' => 'Jochen', 'md5' => '076176b67617855818a00f3e5f963262'],
        ['name' => '吃猫的鱼', 'md5' => 'e2909ce0b9d612c601733aea588c0097'],
        ['name' => '清酒', 'md5' => '60dfa69a58fae040fb0feb753bef1535'],
        ['name' => '凡涛', 'md5' => 'b8f7b5a08bcba93c2c3eff7b1c5a7c32'],
    ];

    $index1 = rand(0, count($demoUsers) - 1);
    $index2 = array_rand(array_diff_key($demoUsers, [$index1 => '']));
    $search = [
        '{title}',
        '{PostAuthor}',
        '{time}',
        '{commentText}',
        '{author}',
        '{mail}',
        '{md5}',
        '{ip}',
        '{permalink}',
        '{siteUrl}',
        '{siteTitle}',
        '{Pname}',
        '{Ptext}',
        '{Pmail}',
        '{Ptime}',
        '{Pmd5}',
        '{url}',
        '{manageurl}',
        '{status}',
    ];
    $replace = [
        'CommentNotifier邮件提醒插件',
        '泽泽社长',
        date('Y-m-d H:i:s'),
        '这个插件真好用！',
        $demoUsers[$index1]['name'],
        '10000@qq.com',
        $demoUsers[$index1]['md5'],
        '172.0.0.1',
        'https://github.com/jrotty/CommentNotifier',
        'https://typecho.fans',
        '泽泽社',
        $demoUsers[$index2]['name'],
        '这个插件真好用!',
        'zezeshe@foxmail.com',
        date('Y-m-d H:i:s'),
        $demoUsers[$index2]['md5'],
        './' . $templateDir . '/',
        'https://typecho.fans',
        '通过',
    ];
    return str_replace($search, $replace, $content);
}

$previewContent = renderCommentNotifierPreviewTemplate($filePath, $theme);
?>
<html lang="zh-CN">
<head> 
<meta charset="UTF-8">
<meta name="renderer" content="webkit">
<meta name="viewport" content="width=device-width,user-scalable=no,viewport-fit=cover,initial-scale=1, maximum-scale=1">
<title>预览<?php echo htmlspecialchars($file, ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars($theme, ENT_QUOTES, 'UTF-8'); ?>主题</title>
</head>
<body>
<?php echo $previewContent; ?>
</body>
</html>
