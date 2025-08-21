<!DOCTYPE html>
<html lang="ar" dir="rtl" xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>طلب تبرع بالدم</title>

  <!-- خط عربي -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

  <style>
    body {
      margin: 0;
      padding: 0;
      background: #f5f5f5;
      font-family: 'Tajawal', sans-serif;
      direction: rtl;
    }

    .email-container {
      max-width: 600px;
      margin: auto;
      background: #ffffff;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      overflow: hidden;
    }

    .header {
      background: #f9f9f9;
      padding: 20px;
      text-align: center;
    }

    .header img {
      width: 90px;
      display: block;
      margin: auto;
    }

    .hero-img {
      text-align: center;
      padding: 30px 20px 0;
    }

    .hero-img img {
      width: 200px;
      max-width: 100%;
      height: auto;
      display: block;
      margin: auto;
    }

    .content {
      padding: 30px 20px;
      direction: rtl;
      text-align: center;
    }

    .content h2 {
      color: #E74C3C;
      font-size: 28px;
      margin: 0 0 15px;
      text-align: center;
    }

    .content h3 {
      font-weight: normal;
      margin: 10px 0;
      text-align: center;
    }

    .btn {
      display: inline-block;
      background-color: #E74C3C;
      color: #fff;
      padding: 12px 24px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      margin: 20px auto;
      text-align: center;
    }

    .content p {
      margin: 10px 0;
      font-size: 16px;
      color: #333;
      text-align: center;
    }

    .footer {
      text-align: center;
      font-size: 14px;
      color: #888;
      padding: 20px;
      border-top: 1px solid #eee;
    }
  </style>
</head>

<body>
  <div class="email-container">
    <div class="header">
      <img src="https://i.ibb.co/Hp2CJQQS/Group-4.png" alt="شعار قطرة أمل">
    </div>

    <div class="hero-img">
      <img src="https://i.ibb.co/Wv7vhMGr/email.png" alt="تبرع بالدم">
    </div>

    <div class="content">
      <h2>طلب تبرع بالدم</h2>
      <h3>السلام عليكم ورحمة الله وبركاته،</h3>
      <h3>نحن بحاجة إلى متبرعين بالدم في <strong>{{ $hospitalName }}</strong>.</h3>
      <a href="{{ route('Notifications_user',  $donationRequestId) }}" class="btn">عرض الطلب</a>

      <p>نشكر لك تعاونك وحرصك على إنقاذ الأرواح.</p>
      <p>جزاك الله خيرًا ❤️</p>
    </div>

    <div class="footer">
      فريق <strong>قطرة أمل</strong> © {{ date('Y') }}
    </div>
  </div>
</body>

</html>
