<?php
// التأكد من وجود رابط URL
if (!isset($_GET['url'])) {
    die("يرجى تمرير رابط الفيديو عبر ?url=");
}

$url = $_GET['url'];

// دالة لجلب محتوى الصفحة باستخدام cURL
function fetchPage($url)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "User-Agent: Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/71.0.3578.99 Safari/537.36"
    ]);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        echo "خطأ في الاتصال: " . curl_error($ch);
        curl_close($ch);
        return null;
    }

    curl_close($ch);
    return $response;
}

// دالة لاستخراج رابط الفيديو
function extractVideoUrl($html)
{
    if (strpos($html, "File was deleted") !== false) {
        return null;
    }

    // البحث عن sources:[...]
    if (preg_match('/sources:\s*\[(.*?)\]/m', $html, $matches)) {
        return trim(str_replace('"', '', $matches[1]));
    }

    return null;
}

// جلب الصفحة
$html = fetchPage($url);

if (!$html) {
    die("لم يتم جلب الصفحة.");
}

// استخراج رابط الفيديو
$videoUrl = extractVideoUrl($html);

if ($videoUrl) {
    echo $videoUrl;
} else {
    echo "لم يتم العثور على رابط الفيديو.";
}
?>