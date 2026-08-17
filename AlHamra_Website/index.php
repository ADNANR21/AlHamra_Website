<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>استراحة الحمراء - الفويلق</title>
</head>
<body>
    <nav>
        <h2>استراحة الحمراء</h2>
        <div class="menu"><a href="#booking">الحجز</a></div>
    </nav>

    <header class="hero">
        <h1>أهلاً بك في استراحة الحمراء</h1>
    </header>

    <section id="reviews" style="padding: 20px; text-align: center;">
        <h3>آراء الزوار</h3>
        <?php
        $query = mysqli_query($conn, "SELECT * FROM reviews ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($query)) {
            echo "<div class='card'>
                    <strong>{$row['name']}</strong>
                    <p>{$row['comment']}</p>
                  </div>";
        }
        ?>
    </section>
</body>
</html>