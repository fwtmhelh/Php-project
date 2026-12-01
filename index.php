```php
<?php

// انتخاب بخش مورد نظر کاربر
$section = $_GET['section'] ?? 'main';

// دسته بندی کتاب ها
$categories = [
    "رمان",
    "شعر",
    "تاریخ",
    "علمی",
    "روانشناسی"
];

// اطلاعات نویسندگان
$authors = [
    "بوف کور" => "صادق هدایت",
    "کلیدر" => "محمود دولت آبادی",
    "سووشون" => "سیمین دانشور",
    "شازده کوچولو" => "آنتوان دو سنت اگزوپری"
];

// اطلاعات کتاب ها
$books = [
    [
        "title" => "بوف کور",
        "year" => 1315,
        "pages" => 120,
        "status" => "موجود"
    ],
    [
        "title" => "سووشون",
        "year" => 1348,
        "pages" => 380,
        "status" => "امانت داده شده"
    ],
    [
        "title" => "کلیدر",
        "year" => 1363,
        "pages" => 2800,
        "status" => "موجود"
    ],
    [
        "title" => "شازده کوچولو",
        "year" => 1322,
        "pages" => 96,
        "status" => "موجود"
    ]
];

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>کتابخانه دانشکده</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Tahoma, sans-serif;
    background-color: #F3EBDD;
    color: #3F5138;
}

/* سربرگ */

.top {
    background: linear-gradient(135deg, #35462F, #657653);
    color: #FFFCF5;
    padding: 40px 8%;
    text-align: right;
}

.top h1 {
    margin: 0;
    font-size: 30px;
}

.top p {
    margin-top: 12px;
    color: #E5E3D5;
    font-size: 14px;
}

/* منوی اصلی */

.navbar {
    background-color: #FFFCF5;
    padding: 0 8%;
    box-shadow: 0 3px 12px rgba(63,81,56,0.08);
}

.navbar a {
    display: inline-block;
    padding: 18px 22px;
    color: #3F5138;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.navbar a:hover {
    background-color: #87966A;
    color: white;
}

/* محتوای اصلی */

.wrapper {
    width: 80%;
    margin: 45px auto;
    min-height: 300px;
}

.card {
    background-color: #FFFCF5;
    border-radius: 14px;
    padding: 35px;
    box-shadow: 0 5px 20px rgba(63,81,56,0.08);
    border-top: 5px solid #87966A;
}

.card h2 {
    margin-top: 0;
    margin-bottom: 25px;
    color: #3F5138;
    font-size: 23px;
}

/* جدول */

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 8px;
    overflow: hidden;
}

th {
    background-color: #3F5138;
    color: #FFFCF5;
    padding: 16px;
}

td {
    padding: 15px;
    border-bottom: 1px solid #E5DDCE;
    text-align: center;
}

tr:nth-child(even) {
    background-color: #F3EBDD;
}

tr:hover {
    background-color: #E8E8D8;
}

/* لیست دسته بندی */

ul.list {
    line-height: 3;
    padding-right: 25px;
}

ul.list li::marker {
    color: #87966A;
}

/* بخش پایینی */

.bottom {
    background-color: #35462F;
    color: #E5E3D5;
    text-align: center;
    padding: 22px;
    font-size: 14px;
    margin-top: 50px;
}

/* نمایش در موبایل */

@media (max-width: 700px) {

    .top {
        padding: 30px 20px;
    }

    .top h1 {
        font-size: 23px;
    }

    .navbar {
        padding: 0 10px;
    }

    .navbar a {
        padding: 14px 10px;
        font-size: 13px;
    }

    .wrapper {
        width: 92%;
        margin: 25px auto;
    }

    .card {
        padding: 20px 12px;
        overflow-x: auto;
    }

    th, td {
        padding: 10px 7px;
        font-size: 12px;
    }

}

</style>
</head>

<body>

<!-- سربرگ سایت -->

<div class="top">
    <h1>کتابخانه دانشکده</h1>
    <p>دنیایی از دانش، داستان و اندیشه</p>
</div>

<!-- منوی سایت -->

<div class="navbar">

    <a href="?section=main">خانه</a>

    <a href="?section=categories">دسته بندی ها</a>

    <a href="?section=authors">نویسندگان</a>

    <a href="?section=books">کتاب ها</a>

</div>

<!-- محتوای سایت -->

<div class="wrapper">

    <div class="card">

<?php

// بخش دسته بندی ها

if ($section == 'categories') {

    echo "<h2>دسته بندی کتاب ها</h2>";

    echo "<ul class='list'>";

    for ($i = 0; $i < count($categories); $i++) {

        echo "<li>" . $categories[$i] . "</li>";

    }

    echo "</ul>";

// بخش نویسندگان

} elseif ($section == 'authors') {

    echo "<h2>نویسندگان کتاب ها</h2>";

    echo "<table>";

    echo "<tr>
    <th>نام کتاب</th>
    <th>نام نویسنده</th>
    </tr>";

    foreach ($authors as $title => $writer) {

        echo "<tr>";

        echo "<td>$title</td>";

        echo "<td>$writer</td>";

        echo "</tr>";

    }

    echo "</table>";

// بخش کتاب ها

} elseif ($section == 'books') {

    echo "<h2>مشخصات کتاب ها</h2>";

    echo "<table>";

    echo "<tr>
    <th>نام کتاب</th>
    <th>سال انتشار</th>
    <th>تعداد صفحات</th>
    <th>وضعیت</th>
    </tr>";

    foreach ($books as $book) {

        echo "<tr>";

        echo "<td>" . $book['title'] . "</td>";

        echo "<td>" . $book['year'] . "</td>";

        echo "<td>" . $book['pages'] . "</td>";

        echo "<td>" . $book['status'] . "</td>";

        echo "</tr>";

    }

    echo "</table>";

// صفحه اصلی

} else {

    echo "<h2>خوش آمدید</h2>";

    echo "<p>به سامانه کتابخانه دانشکده خوش آمدید.</p>";

    echo "<p>از منوی بالای صفحه بخش مورد نظر خود را انتخاب کنید.</p>";

}

?>

    </div>

</div>

<!-- پابرگ -->

<div class="bottom">

    ساخته شده توسط: فاطمه الهایی | درس مباحث ویژه ۱

</div>

</body>
</html>
```