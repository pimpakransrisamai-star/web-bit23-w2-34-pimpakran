<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณ</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* ตั้งค่าพื้นฐาน (เหมือนหน้าแรก) */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Kanit', sans-serif;
        }

        /* พื้นหลังโทนเข้มลึกลับ */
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
            overflow: hidden;
        }

        /* เอฟเฟกต์เงาสะท้อนแสงวิ่งไป-มา (Shine Effect แบบเดียวกับหน้าแรก) */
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
            transform: skewX(-25deg);
            animation: shineMove 4s ease-in-out infinite alternate;
        }

        @keyframes shineMove {
            0% { left: -150%; }
            100% { left: 150%; }
        }

        /* หัวข้อไล่เฉดสีนีออน */
        h1 {
            font-size: 1.6rem;
            margin-bottom: 25px;
            background: linear-gradient(to right, #38bdf8, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* กล่องแสดงผลลัพธ์ */
        .result-box {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
        }

        .result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.15rem;
            color: #e2e8f0;
            padding: 8px 0;
        }

        /* เส้นคั่นระหว่างบรรทัดผลลัพธ์ */
        .divider {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin: 8px 0;
        }

        .result-value {
            font-weight: 600;
            color: #38bdf8; /* สีฟ้านีออนเน้นตัวเลข */
        }

        /* ตกแต่งลิงก์กลับหน้าแรกให้เป็นปุ่มสุดล้ำ */
        .btn-back {
            display: block;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 400;
            text-decoration: none; /* เอาเส้นใต้ลิงก์ออก */
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }

        /* เอฟเฟกต์ตอน Hover ปุ่ม */
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.6);
            background: linear-gradient(135deg, #60a5fa, #2563eb);
        }

        .btn-back:active {
            transform: translateY(1px);
        }
    </style>
</head>
<body>

<div class="card-container">
    <h1>สรุปผลการคำนวณ</h1>

    <div class="result-box">
        <?php
            // รับค่าจากหน้าฟอร์ม (ตรวจสอบความปลอดภัยเบื้องต้นด้วย isset)
            $p_name = isset($_POST["p_name"]) ? $_POST["p_name"] : 0;
            $total = $p_name / 2.54;
        ?>

        <div class="result-item">
            <span>เมตร :</span>
            <span class="result-value"><?php echo htmlspecialchars($p_name); ?></span>
        </div>
        
        <div class="divider"></div>
        
        <div class="result-item">
            <span>นิ้ว :</span>
            <span class="result-value"><?php echo number_format($total, 2); ?></span>
        </div>
    </div>

    <a href="index.php" class="btn-back">กลับหน้าแรก</a>
</div>

</body>
</html>