<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>نظر سنجی</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<div class="logo">
📰 News Center
</div>

<nav>

<a href="index.html">خانه</a>

<a href="news.html">اخبار</a>

<a href="survey.php">نظر سنجی</a>

<a href="contact.html">ارتباط با ما</a>

</nav>

</header>

<section class="page">

<h1>📋 نظر سنجی کاربران</h1>

<p>لطفاً به تمام سوالات پاسخ دهید.</p>

<form action="save_survey.php" method="POST" class="survey">

<!-- سوال 1 -->

<div class="question-card">

<h3>1- بیشتر چه نوع اخباری را دنبال می‌کنید؟</h3>

<label><input type="radio" name="q1" value="فناوری" required><span></span> فناوری</label>

<label><input type="radio" name="q1" value="ورزشی"><span></span> ورزشی</label>

<label><input type="radio" name="q1" value="علمی"><span></span> علمی</label>

<label><input type="radio" name="q1" value="اقتصادی"><span></span> اقتصادی</label>

</div>

<!-- سوال 2 -->

<div class="question-card">

<h3>2- هر روز چند بار اخبار را مشاهده می‌کنید؟</h3>

<label><input type="radio" name="q2" value="یک بار" required><span></span> یک بار</label>

<label><input type="radio" name="q2" value="دو بار"><span></span> دو بار</label>

<label><input type="radio" name="q2" value="سه بار"><span></span> سه بار</label>

<label><input type="radio" name="q2" value="به ندرت"><span></span> به ندرت</label>

</div>

<!-- سوال 3 -->

<div class="question-card">

<h3>3- طراحی سایت را چگونه ارزیابی می‌کنید؟</h3>

<label><input type="radio" name="q3" value="عالی" required><span></span> عالی</label>

<label><input type="radio" name="q3" value="خوب"><span></span> خوب</label>

<label><input type="radio" name="q3" value="متوسط"><span></span> متوسط</label>

<label><input type="radio" name="q3" value="ضعیف"><span></span> ضعیف</label>

</div>

<!-- سوال 4 -->

<div class="question-card">

<h3>4- سرعت سایت چگونه است؟</h3>

<label><input type="radio" name="q4" value="عالی" required><span></span> عالی</label>

<label><input type="radio" name="q4" value="خوب"><span></span> خوب</label>

<label><input type="radio" name="q4" value="متوسط"><span></span> متوسط</label>

<label><input type="radio" name="q4" value="ضعیف"><span></span> ضعیف</label>

</div>

<!-- سوال 5 -->

<div class="question-card">

<h3>5- بیشتر با چه دستگاهی وارد سایت می‌شوید؟</h3>

<label><input type="radio" name="q5" value="موبایل" required><span></span> موبایل</label>

<label><input type="radio" name="q5" value="کامپیوتر"><span></span> کامپیوتر</label>

<label><input type="radio" name="q5" value="لپ تاپ"><span></span> لپ تاپ</label>

<label><input type="radio" name="q5" value="تبلت"><span></span> تبلت</label>

</div>

<!-- سوال 6 -->

<div class="question-card">

<h3>6- کیفیت اخبار را چگونه می‌بینید؟</h3>

<label><input type="radio" name="q6" value="عالی" required><span></span> عالی</label>

<label><input type="radio" name="q6" value="خوب"><span></span> خوب</label>

<label><input type="radio" name="q6" value="متوسط"><span></span> متوسط</label>

<label><input type="radio" name="q6" value="ضعیف"><span></span> ضعیف</label>

</div>

<!-- سوال 7 -->

<div class="question-card">

<h3>7- آیا اخبار سایت به روز هستند؟</h3>

<label><input type="radio" name="q7" value="بله" required><span></span> بله</label>

<label><input type="radio" name="q7" value="تا حدودی"><span></span> تا حدودی</label>

<label><input type="radio" name="q7" value="خیر"><span></span> خیر</label>

<label><input type="radio" name="q7" value="نظری ندارم"><span></span> نظری ندارم</label>

</div>

<!-- سوال 8 -->

<div class="question-card">

<h3>8- کدام بخش سایت را بیشتر دوست دارید؟</h3>

<label><input type="radio" name="q8" value="خانه" required><span></span> خانه</label>

<label><input type="radio" name="q8" value="اخبار"><span></span> اخبار</label>

<label><input type="radio" name="q8" value="نظر سنجی"><span></span> نظر سنجی</label>

<label><input type="radio" name="q8" value="ارتباط با ما"><span></span> ارتباط با ما</label>

</div>

<!-- سوال 9 -->

<div class="question-card">

<h3>9- آیا سایت را به دوستان خود معرفی می‌کنید؟</h3>

<label><input type="radio" name="q9" value="حتماً" required><span></span> حتماً</label>

<label><input type="radio" name="q9" value="شاید"><span></span> شاید</label>

<label><input type="radio" name="q9" value="خیر"><span></span> خیر</label>

<label><input type="radio" name="q9" value="نمی دانم"><span></span> نمی دانم</label>

</div>

<!-- سوال 10 -->

<div class="question-card">

<h3>10- میزان رضایت کلی شما از سایت چقدر است؟</h3>

<label><input type="radio" name="q10" value="5" required><span></span> ⭐⭐⭐⭐⭐</label>

<label><input type="radio" name="q10" value="4"><span></span> ⭐⭐⭐⭐</label>

<label><input type="radio" name="q10" value="3"><span></span> ⭐⭐⭐</label>

<label><input type="radio" name="q10" value="2"><span></span> ⭐⭐</label>

</div>

<button type="submit">

ثبت نظرسنجی

</button>

</form>

</section>

<footer>

ساخته شده توسط توسعه Netlify

</footer>

</body>

</html>