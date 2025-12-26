<?php
$text = "مرحبا بكم في عالم البرمجة";
$name = "أحمد محمد";
$email = "test@example.com";

// 1️⃣ strlen() - طول النص (بالبايت)
echo strlen($text); // 46

// 2️⃣ mb_strlen() - طول النص (بالحروف) للمحتوى العربي
echo mb_strlen($text, 'UTF-8'); // 23

// 3️⃣ strpos() - البحث عن نص داخل نص
$position = strpos($text, "عالم");
if ($position !== false) {
    echo "كلمة 'عالم' موجودة في الموضع: " . $position;
}

// 4️⃣ str_replace() - استبدال نص
$newText = str_replace("البرمجة", "التطوير", $text);
echo $newText; // "مرحبا بكم في عالم التطوير"

// 5️⃣ substr() - استخراج جزء من النص
$part = substr($text, 7, 5);
echo $part; // "بكم"

// 6️⃣ explode() - تقسيم النص إلى مصفوفة
$words = explode(" ", $text);
print_r($words); // ['مرحبا', 'بكم', 'في', 'عالم', 'البرمجة']

// 7️⃣ implode() - جمع مصفوفة إلى نص
$sentence = implode(" - ", $words);
echo $sentence; // "مرحبا - بكم - في - عالم - البرمجة"

// 8️⃣ trim() - إزالة المسافات من الطرفين
$spacedText = "   نص به مسافات   ";
echo trim($spacedText); // "نص به مسافات"

// 9️⃣ strtolower() - تحويل إلى أحرف صغيرة
echo strtolower("Hello WORLD"); // "hello world"

// 🔟 strtoupper() - تحويل إلى أحرف كبيرة
echo strtoupper("hello world"); // "HELLO WORLD"

// 1️⃣1️⃣ ucfirst() - أول حرف كبير
echo ucfirst("hello world"); // "Hello world"

// 1️⃣2️⃣ ucwords() - أول حرف من كل كلمة كبير
echo ucwords("hello world"); // "Hello World"

// 1️⃣3️⃣ strrev() - عكس النص
echo strrev("hello"); // "olleh"

// 1️⃣4️⃣ md5() - تشفير النص
$password = "myPassword123";
$encrypted = md5($password);
echo $encrypted;

// 1️⃣5️⃣ sha1() - تشفير أقوى
$strongEncrypted = sha1($password);
echo $strongEncrypted;

// 1️⃣6️⃣ htmlspecialchars() - حماية من الثغرات
$userInput = "<script>alert('hello')</script>";
$safeInput = htmlspecialchars($userInput);
echo $safeInput; // يعرض النص بدلاً من تنفيذه

// 1️⃣7️⃣ strip_tags() - إزالة الوسوم HTML
$htmlText = "<p>هذا نص <strong>مهم</strong></p>";
$cleanText = strip_tags($htmlText);
echo $cleanText; // "هذا نص مهم"

// 1️⃣8️⃣ nl2br() - تحويل الأسطر الجديدة إلى <br>
$multiLine = "سطر أول\nسطر ثاني\nسطر ثالث";
echo nl2br($multiLine);

// 1️⃣9️⃣ str_split() - تقسيم النص إلى أحرف
$chars = str_split("hello");
print_r($chars); // ['h','e','l','l','o']

// 2️⃣0️⃣ wordwrap() - تقسيم النص إلى أسطر
$longText = "هذا نص طويل جداً يحتاج إلى تقسيم لأنه سيكون طويلاً أكثر من اللازم";
$wrapped = wordwrap($longText, 20, "<br>\n");
echo $wrapped;
?>