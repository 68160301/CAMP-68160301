<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Mali:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ตั้งค่าพื้นฐานและพื้นหลังธีมทะเลบิกินีบอททอม */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Mali', cursive;
            background: linear-gradient(180deg, #4cc9f0 0%, #0096c7 50%, #023e8a 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow: hidden;
            position: relative;
        }

        /* ลูกเล่นฟองอากาศลอยขึ้น */
        .bubble {
            position: absolute;
            bottom: -50px;
            background-color: rgba(255, 255, 255, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: floatUp linear infinite;
            z-index: 0;
        }

        @keyframes floatUp {
            0% { transform: translateY(0) translateX(0); opacity: 1; }
            100% { transform: translateY(-120vh) translateX(20px); opacity: 0; }
        }

        /* กล่องโปรไฟล์หลัก (ธีมตัวฟองน้ำสีเหลือง) */
        .profile-card {
            background-color: #FFF04D; /* สีเหลืองสปอนจ์บ็อบ */
            border: 6px solid #784F1E; /* ขอบสีน้ำตาลกางเกง */
            border-radius: 30px;
            width: 100%;
            max-width: 420px;
            padding: 35px 25px;
            text-align: center;
            box-shadow: 0 15px 0 #784F1E, 0 25px 35px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            /* ลายจุดรูพรุนของฟองน้ำ */
            background-image: 
                radial-gradient(#E5C700 15%, transparent 16%),
                radial-gradient(#E5C700 15%, transparent 16%);
            background-size: 50px 50px;
            background-position: 0 0, 25px 25px;
        }

        /* ป้ายต้อนรับด้านบน */
        .badge {
            background-color: #FF4D4D; /* สีแดงเนกไท */
            color: white;
            font-weight: 700;
            padding: 6px 18px;
            border-radius: 20px;
            border: 3px solid #784F1E;
            display: inline-block;
            position: absolute;
            top: -18px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.9rem;
            box-shadow: 0 4px 0 #784F1E;
        }

        /* กรอบรูปโปรไฟล์ */
        .avatar-container {
            width: 140px;
            height: 140px;
            margin: 15px auto 20px;
            border-radius: 50%;
            border: 6px solid #FFFFFF;
            box-shadow: 0 0 0 4px #784F1E, 0 8px 15px rgba(0,0,0,0.2);
            overflow: hidden;
            background-color: #4cc9f0;
        }

        .avatar-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ชื่อ-นามสกุล */
        .name {
            color: #784F1E;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 5px;
            text-shadow: 2px 2px 0px #FFFFFF;
        }

        .subtitle {
            color: #D90429;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        /* กล่องข้อมูลส่วนตัว (ธีมเสื้อเชิ้ตสีขาว) */
        .info-box {
            background-color: #FFFFFF;
            border: 4px solid #784F1E;
            border-radius: 20px;
            padding: 15px;
            text-align: left;
            box-shadow: inset 0 -5px 0 #E0E0E0;
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 10px 5px;
            border-bottom: 2px dashed #FFD166;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .icon {
            font-size: 1.4rem;
            margin-right: 12px;
            width: 30px;
            text-align: center;
        }

        .info-label {
            font-size: 0.8rem;
            color: #888;
            display: block;
            font-weight: 600;
        }

        .info-value {
            font-size: 1rem;
            color: #333;
            font-weight: 700;
        }

        /* ปุ่มด้านล่าง */
        .btn-ready {
            margin-top: 20px;
            background-color: #00B4D8;
            color: white;
            font-family: 'Mali', cursive;
            font-size: 1rem;
            font-weight: 700;
            padding: 10px 25px;
            border: 4px solid #784F1E;
            border-radius: 25px;
            cursor: pointer;
            box-shadow: 0 5px 0 #784F1E;
            transition: all 0.1s;
        }

        .btn-ready:hover {
            background-color: #0096C7;
        }

        .btn-ready:active {
            transform: translateY(4px);
            box-shadow: 0 1px 0 #784F1E;
        }
    </style>
</head>
<body>

    <!-- ฟองอากาศตกแต่งพื้นหลัง -->
    <div class="bubble" style="width: 40px; height: 40px; left: 10%; animation-duration: 7s;"></div>
    <div class="bubble" style="width: 20px; height: 20px; left: 25%; animation-duration: 5s; animation-delay: 1s;"></div>
    <div class="bubble" style="width: 60px; height: 60px; left: 75%; animation-duration: 9s; animation-delay: 2s;"></div>
    <div class="bubble" style="width: 30px; height: 30px; left: 85%; animation-duration: 6s; animation-delay: 0.5s;"></div>
    <div class="bubble" style="width: 50px; height: 50px; left: 50%; animation-duration: 8s; animation-delay: 3s;"></div>

    <!-- การ์ดโปรไฟล์ -->
    <div class="profile-card">
        <div class="badge">My Profile !</div>

        <div class="avatar-container">
            <img src="{{ asset('images/Profile.png') }}" alt="รูปโปรไฟล์">
        </div>

        <h1 class="name">นางสาวพฤฒินันท์ มีเชาวน์</h1>
        <p class="subtitle"></p>

        <!-- กล่องข้อมูลส่วนตัว -->
        <div class="info-box">
            <div class="info-item">
                <div class="icon">🎂</div>
                <div>
                    <span class="info-label">วันเดือนปีเกิด</span>
                    <span class="info-value">8 สิงหาคม 2549</span>
                </div>
            </div>

            <div class="info-item">
                <div class="icon">🎓</div>
                <div>
                    <span class="info-label">สาขาที่เรียน</span>
                    <span class="info-value">วิศวกรรมซอฟต์แวร์</span>
                </div>
            </div>

            <div class="info-item">
                <div class="icon">🪪</div>
                <div>
                    <span class="info-label">รหัสนิสิต</span>
                    <span class="info-value">68160301</span>
                </div>
            </div>
        </div>
</body>
</html>