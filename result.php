<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณพื้นที่สี่เหลี่ยมขนมเปียกปูน</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        h1 {
            font-size: 1.4rem;
            color: #333333;
            margin-bottom: 20px;
            border-bottom: 2px solid #eeeeee;
            padding-bottom: 12px;
        }

        .result-box {
            margin-top: 20px;
            padding: 20px;
            background-color: #e8f5e9;
            border-left: 5px solid #4caf50;
            border-radius: 4px;
            color: #2e7d32;
            text-align: left;
            margin-bottom: 25px;
        }

        .result-box h3 {
            margin-bottom: 10px;
            font-size: 1.2rem;
        }

        .result-box p {
            font-size: 1.05rem;
            color: #444444;
        }

        .back-btn {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background-color: #4caf50;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: bold;
            transition: background-color 0.2s;
        }

        .back-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>งานที่ 2 กัญญาภัทร BIT2/5 เลขที่ 22</h1>

    <?php
    // 1. รับค่าจากฟอร์ม (รองรับชื่อตัวแปรทั้งแบบเก่า base/height และแบบใหม่ diagonal1/diagonal2 เพื่อป้องกันการทำงานผิดพลาด)
    if (isset($_POST['diagonal1']) && isset($_POST['diagonal2'])) {
        $d1 = floatval($_POST['diagonal1']);
        $d2 = floatval($_POST['diagonal2']);
    } else {
        $d1 = isset($_POST['base']) ? floatval($_POST['base']) : 0;
        $d2 = isset($_POST['height']) ? floatval($_POST['height']) : 0;
    }

    // 2. คำนวณพื้นที่: 1/2 × เส้นทแยงมุม 1 × เส้นทแยงมุม 2
    $area = 0.5 * $d1 * $d2;

    // ล้างค่าทศนิยมที่ไม่มีประโยชน์ออก (เช่น 5.0 เหลือ 5)
    $clean_d1 = $d1 + 0;
    $clean_d2 = $d2 + 0;
    $clean_area = $area + 0;

    // 3. แสดงผลลัพธ์ในกล่องดีไซน์สวยงาม
    echo "<div class='result-box'>";
    echo "<h3>ผลการคำนวณพื้นที่</h3>";
    echo "<p>วิธีคิด: $clean_d1 × $clean_d2 ÷ 2</p>";
    echo "<p style='margin-top: 5px;'>คำตอบ: <b>$clean_area</b> ตารางหน่วย</p>";
    echo "</div>";
    ?>

    <!-- 4. เปิดใช้งานแท็ก a สำหรับปุ่มกลับหน้าเดิมที่ออกแบบ CSS ไว้ -->
    <a href="javascript:history.back()" class="back-btn">กลับไปหน้าคำนวณ</a>
</div>

</body>
</html>
