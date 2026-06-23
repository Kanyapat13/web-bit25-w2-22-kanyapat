<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรแกรมคำนวณพื้นที่สี่เหลี่ยมขนมเปียกปูน</title>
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
            max-width: 400px;
        }
        h1 {
            font-size: 1.4rem;
            color: #333333;
            margin-bottom: 24px;
            text-align: center;
            border-bottom: 2px solid #eeeeee;
            padding-bottom: 12px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-size: 0.95rem;
            color: #555555;
            margin-bottom: 6px;
            font-weight: 600;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cccccc;
            border-radius: 6px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s;
        }
        input[type="number"]:focus {
            border-color: #4caf50;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #4caf50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 10px;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>งานที่ 2 กัญญาภัทร BIT2/5 เลขที่ 22</h1>
        
        <!-- กำหนด action ให้ส่งค่าไปยังไฟล์ result.php -->
        <form action="result.php" method="post">
            <div class="form-group">
                <label for="diagonal1">...เส้นทแยงมุม 1</label>
                <input type="number" id="diagonal1" name="diagonal1" step="any" required placeholder="กรอกความยาวเส้นทแยงมุม 1">
            </div>
            <div class="form-group">
                <label for="diagonal2">เส้นทแยงมุม 2</label>
                <input type="number" id="diagonal2" name="diagonal2" step="any" required placeholder="กรอกความยาวเส้นทแยงมุม 2">
            </div>
            <button type="submit" name="submit">คำนวณพื้นที่</button>
        </form>
    </div>
</body>
</html>
