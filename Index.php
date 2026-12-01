<?php

// Website Information

$siteName = "php";

// Menu Associative Array

$menu = [
    "home" => "صفحه اصلی",
    "lessons" => "جلسات آموزشی",
    "topics" => "مباحث PHP"
    
];

// Topics Indexed Array

$topics = [
    "متغیرها",
    "آرایه ها",
    "آرایه های انجمنی",
    "آرایه های چندبعدی",
    "حلقه for",
    "حلقه foreach"
];

// Lessons Multidimensional Array

$lessons = [

    [
        "number" => 1,
        "title" => "آشنایی با PHP",
        "description" => "معرفی زبان PHP و نحوه قرار دادن کد PHP در HTML",
        "source" => "https://www.w3schools.com/php/"
    ],

    [
        "number" => 2,
        "title" => "متغیرها در PHP",
        "description" => "آشنایی با متغیرها و نحوه ذخیره اطلاعات در PHP",
        "source" => "https://www.w3schools.com/php/php_variables.asp"
    ],

    [
        "number" => 3,
        "title" => "آرایه های PHP",
        "description" => "یادگیری آرایه های اندیس دار و نحوه استفاده از آنها",
        "source" => "https://www.w3schools.com/php/php_arrays.asp"
    ],

    [
        "number" => 4,
        "title" => "آرایه های انجمنی",
        "description" => "ذخیره اطلاعات با استفاده از کلید و مقدار",
        "source" => "https://www.w3schools.com/php/php_arrays_associative.asp"
    ],

    [
        "number" => 5,
        "title" => "آرایه های چندبعدی",
        "description" => "قرار دادن چند آرایه درون یک آرایه اصلی",
        "source" => "https://www.w3schools.com/php/php_arrays_multidimensional.asp"
    ],

    [
        "number" => 6,
        "title" => "حلقه های for و foreach",
        "description" => "تکرار دستورات و نمایش اطلاعات آرایه ها",
        "source" => "https://www.w3schools.com/php/php_looping_foreach.asp"
    ]

];

// Number of Lessons

$lessonCount = 6;

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $siteName; ?></title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <!-- Header -->

    <header class="header" id="home">

        <div class="logo">

            <h1><?php echo $siteName; ?></h1>

        </div>

        <nav class="navbar">

            <?php foreach ($menu as $link => $title) { ?>

                <a href="#<?php echo $link; ?>">

                    <?php echo $title; ?>

                </a>

            <?php } ?>

        </nav>

    </header>


    <!-- Main Banner -->

   


    <!-- Main Content -->

    <main class="main-container">

        <!-- Sidebar -->

        <aside class="sidebar" id="topics">

            <h3>فهرست مباحث</h3>

            <div class="sidebar-links">

                <?php foreach ($topics as $topic) { ?>

                    <a href="#lessons">

                        <?php echo $topic; ?>

                    </a>

                <?php } ?>

            </div>

            <div class="sidebar-source">

                <h4>منبع آموزشی</h4>

                <a href="https://www.w3schools.com/php/" target="_blank">

                    W3Schools

                </a>

            </div>

        </aside>


        <!-- Lessons -->

        <section class="lessons" id="lessons">

            <div class="section-title">

                <span>START LEARNING</span>

                <h2>جلسات آموزشی</h2>

                <p>مباحث پایه برنامه نویسی PHP</p>

            </div>

            <div class="lesson-container">

                <?php

                for ($i = 0; $i < $lessonCount; $i++) {

                ?>

                    <div class="lesson-card">

                        <div class="lesson-number">

                            <?php echo $lessons[$i]["number"]; ?>

                        </div>

                        <div class="lesson-info">

                            <h3>

                                <?php echo $lessons[$i]["title"]; ?>

                            </h3>

                            <p>

                                <?php echo $lessons[$i]["description"]; ?>

                            </p>

                        </div>

                        <a
                            href="<?php echo $lessons[$i]["source"]; ?>"
                            target="_blank"
                            class="lesson-button"
                        >

                            مطالعه درس

                        </a>

                    </div>

                <?php } ?>

            </div>

        </section>

    </main>


    



    <!-- Footer -->

    <footer class="footer">

        <h2><?php echo $siteName; ?></h2>

        <p>یادگیری امروز، ساختن آینده</p>


    </footer>

</body>

</html>
