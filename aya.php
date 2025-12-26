<?php
// إنشاء مصفوفات مختلفة
$numbers = [1, 2, 3, 4, 5];
$fruits = ['تفاح', 'موز', 'برتقال'];
$student = ['اسم' => 'أحمد', 'عمر' => 20, 'تخصص' => 'برمجة'];

// 1️⃣ array() - إنشاء مصفوفة
$newArray = array(10, 20, 30);

// 2️⃣ count() - عدد العناصر
echo count($numbers); // 5

// 3️⃣ in_array() - البحث عن قيمة
if (in_array('موز', $fruits)) {
    echo "الموز موجود في المصفوفة";
}

// 4️⃣ array_push() - إضافة عنصر في النهاية
array_push($fruits, 'فراولة');
print_r($fruits); // ['تفاح', 'موز', 'برتقال', 'فراولة']

// 5️⃣ array_pop() - إزالة آخر عنصر
$lastFruit = array_pop($fruits);
echo $lastFruit; // فراولة

// 6️⃣ array_unshift() - إضافة عنصر في البداية
array_unshift($numbers, 0);
print_r($numbers); // [0, 1, 2, 3, 4, 5]

// 7️⃣ array_shift() - إزالة أول عنصر
$firstNumber = array_shift($numbers);
echo $firstNumber; // 0

// 8️⃣ array_merge() - دمج مصفوفات
$merged = array_merge($numbers, $fruits);
print_r($merged);

// 9️⃣ array_slice() - استخراج جزء من المصفوفة
$slice = array_slice($numbers, 1, 3);
print_r($slice); // [1, 2, 3]

// 🔟 array_splice() - إزالة واستبدال عناصر
array_splice($numbers, 2, 1, [99]);
print_r($numbers); // [1, 2, 99, 4, 5]

// 1️⃣1️⃣ array_key_exists() - التحقق من وجود مفتاح
if (array_key_exists('اسم', $student)) {
    echo "المفتاح 'اسم' موجود";
}

// 1️⃣2️⃣ array_keys() - الحصول على جميع المفاتيح
$keys = array_keys($student);
print_r($keys); // ['اسم', 'عمر', 'تخصص']

// 1️⃣3️⃣ array_values() - الحصول على جميع القيم
$values = array_values($student);
print_r($values); // ['أحمد', 20, 'برمجة']

// 1️⃣4️⃣ array_map() - تطبيق دالة على جميع العناصر
$squared = array_map(function($n) {
    return $n * $n;
}, $numbers);
print_r($squared); // [1, 4, 9, 16, 25]

// 1️⃣5️⃣ array_filter() - تصفية المصفوفة
$even = array_filter($numbers, function($n) {
    return $n % 2 == 0;
});
print_r($even); // [2, 4]

// 1️⃣6️⃣ array_reduce() - اختزال المصفوفة لقيمة واحدة
$sum = array_reduce($numbers, function($carry, $item) {
    return $carry + $item;
}, 0);
echo $sum; // 15

// 1️⃣7️⃣ sort() - ترتيب تصاعدي
sort($numbers);
print_r($numbers);

// 1️⃣8️⃣ rsort() - ترتيب تنازلي
rsort($numbers);
print_r($numbers);

// 1️⃣9️⃣ asort() - ترتيب تصاعدي مع الحفاظ على المفاتيح
asort($student);
print_r($student);

// 2️⃣0️⃣ ksort() - ترتيب حسب المفاتيح
ksort($student);
print_r($student);
?>