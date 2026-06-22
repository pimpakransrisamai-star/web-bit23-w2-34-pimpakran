<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>งานที่ 2 พิมพกานต์</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* ตั้งค่าพื้นฐาน */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Kanit', sans-serif;
        }

        /* พื้นหลังโทนเข้มลึกลับ ช่วยให้แสงสะท้อนเด่นชัด */
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f172a, #1e1b4b, #2e1065);
            color: #f8fafc;
            overflow: hidden;
        }

        /* การ์ดสไตล์กระจกใส (Glassmorphism) */
        .card-container {
            position: relative;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
            width: 100%;
            max-width: 420px;
            text-align: center;
            overflow: hidden; /* ซ่อนแสงที่วิ่งทะลุออกนอกการ์ด */
        }

        /* เอฟเฟกต์เงาสะท้อนแสงวิ่งไป-มา (Shine Effect) */
        .card-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -150%;
            width: 60%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.05),
                rgba(255, 255, 255, 0.25),
                rgba(255, 255, 255, 0.05),
                transparent
            );
            transform: skewX(-25deg); /* เอียงแสงให้ดูมีมิติ */
            animation: shineMove 4s ease-in-out infinite alternate; /* วิ่งไป-กลับตลอดเวลา */
        }

        @keyframes shineMove {
            0% { left: -150%; }
            100% { left: 150%; }
        }

        /* หัวข้อพิมพ์ชื่อ ไล่เฉดสีนีออน */
        h1 {
            font-size: 1.4rem;
            margin-bottom: 30px;
            background: linear-gradient(to right, #38bdf8, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* จัดระเบียบฟอร์ม */
        .form-group {
            text-align: left;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #94a3b8;
            font-size: 0.95rem;
            font-weight: 300;
        }

        /* ช่องกรอกข้อมูลตัวเลข */
        input[type="number"] {
            width: 100%;
            padding: 14px 16px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            color: #fff;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        /* เอฟเฟกต์ตอนคลิกช่องกรอก (Focus) */
        input[type="number"]:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.3);
            background: rgba(15, 23, 42, 0.8);
        }

        /* ปุ่มคำนวณสุดล้ำ */
        input[type="submit"] {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 400;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }

        /* เอฟเฟกต์ตอนเอาเมาส์วางบนปุ่ม */
        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.6);
            background: linear-gradient(135deg, #60a5fa, #2563eb);
        }

        /* ตอนกดปุ่ม */
        input[type="submit"]:active {
            transform: translateY(1px);
        }
    </style>
</head>
<body>

<div class="card-container">
    <h1>งานที่ 2 พิมพกานต์ BIT.2/3 เลขที่ 34</h1>

    <form action="result.php" method="post">
        <div class="form-group">
            <label for="meter-input">จำนวน (เมตร)</label>
            <input type="number" id="meter-input" name="p_name" required placeholder="กรุณากรอกตัวเลข...">
        </div>
        
        <input type="submit" value="คำนวณ">
    </form>
</div>

</body>
</html>