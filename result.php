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
            background-color: #e8f5e9;
            border-left: 5px solid #4caf50;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            text-align: left;
        }

        .result-box p {
            font-size: 1rem;
            color: #2e7d32;
            margin-bottom: 8px;
        }

        .result-box p:last-child {
            margin-bottom: 0;
        }

        .error-box {
            background-color: #ffebee;
            border-left: 5px solid #f44336;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            text-align: left;
            color: #c62828;
        }

        .highlight {
            font-size: 1.4rem;
            font-weight: bold;
            color: #1b5e20;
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
            margin-top: 10px;
        }

        .back-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>ผลการคำนวณพื้นที่</h1>

    <?php
    // ฟังก์ชันคำนวณพื้นที่จาก "ฐาน" และ "สูง"
    function calculateAreaByBaseHeight($base, $height) {
        return $base * $height;
    }

    // ฟังก์ชันคำนวณพื้นที่จาก "เส้นทแยงมุม"
    function calculateAreaByDiagonals($diagonal1, $diagonal2) {
        return 0.5 * ($diagonal1 * $diagonal2);
    }

    // รับค่าจากฟอร์ม (ตรวจสอบว่ามีการส่งค่ามาจริงเพื่อป้องกัน Error)
    $base = isset($_POST['base']) ? floatval($_POST['base']) : 0;
    $height = isset($_POST['height']) ? floatval($_POST['height']) : 0;
    $diagonal = isset($_POST['diagonal']) ? floatval($_POST['diagonal']) : 0;

    // ระบบเลือกสูตรคำนวณอัตโนมัติตามข้อมูลที่กรอกมา
    if ($base > 0 && $height > 0) {
        // กรณีที่ 1: กรอกฐานและสูง
        $area = calculateAreaByBaseHeight($base, $height);
        echo "<div class='result-box'>";
        echo "<p><strong>สูตรที่ใช้:</strong> ฐาน × สูง</p>";
        echo "<p><strong>วิธีคิด:</strong> $base × $height</p>";
        echo "<p><strong>พื้นที่ที่ได้:</strong> <span class='highlight'>" . number_format($area, 2) . "</span> ตารางหน่วย</p>";
        echo "</div>";
    } 
    elseif ($diagonal > 0) {
        // กรณีที่ 2: กรอกเส้นทแยงมุม (สมมติให้เส้นทแยงมุมสองเส้นเท่ากันตามโจทย์ หรือใช้ค่านั้นคำนวณร่วมกับตัวมันเอง)
        // หมายเหตุ: โดยทั่วไปรูปขนมเปียกปูนเส้นทแยงมุมจะยาวไม่เท่ากัน ในที่นี้กำหนดให้คิดจากค่าที่กรอกเข้ามาเป็นหลัก
        $area = calculateAreaByDiagonals($diagonal, $diagonal);
        echo "<div class='result-box'>";
        echo "<p><strong>สูตรที่ใช้:</strong> 1/2 × ผลคูณของเส้นทแยงมุม</p>";
        echo "<p><strong>วิธีคิด:</strong> 0.5 × ($diagonal × $diagonal)</p>";
        echo "<p><strong>พื้นที่ที่ได้:</strong> <span class='highlight'>" . number_format($area, 2) . "</span> ตารางหน่วย</p>";
        echo "</div>";
    } 
    else {
        // กรณีไม่ได้กรอกข้อมูล หรือกรอกเป็น 0
        echo "<div class='error-box'>";
        echo "<p><strong>เกิดข้อผิดพลาด:</strong> กรุณากรอกข้อมูลความยาวฐานและส่วนสูง หรือเส้นทแยงมุม ให้ถูกต้องเพื่อคำนวณพื้นที่</p>";
        echo "</div>";
    }
    ?>

    <a href="javascript:history.back()" class="back-btn">กลับไปหน้าคำนวณ</a>
</div>

</body>
</html>
