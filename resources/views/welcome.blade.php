<!DOCTYPE html>
<html>
<head>
    <title>Page Title</title>
    <meta charset="UTF-8">
    <style>
        .form-group {
            margin-bottom: 8px; /* เว้นระยะห่างระหว่างบรรทัด */
        }
        label {
            display: inline-block;
            width: 120px; /* กำหนดความกว้างของข้อความให้เท่ากัน กล่องจะได้ตรงแนว */
        }
    </style>
</head>
<body>
    <h1>Workshop #HTML-FORM</h1>
    <link rel="stylesheet" href="assets/mystyle.css"/>
    </head>
    <form>
        <div class="form-group">
            <label for="fname">ชื่อ</label>
            <input type="text" id="fname" name="fname">
        </div>
        <div class="form-group">
            <label for="lname">สกุล</label>
            <input type="text" id="lname" name="lname">
        </div>
        <div class="form-group">
            <label for="Birth">วัน/เดือน/ปีเกิด</label>
            <input type="date" id="Birth" name="Birth">
        </div>
        <div class="form-group">
            <label for="age">อายุ</label>
            <input type="number" id="age" name="age">
        </div>
        <div class="form-group">
            <label for="gender">เพศ</label>
            <input type="radio" id="male" name="gender" value="male">
            <label for="male">ชาย</label>
            <input type="radio" id="female" name="gender" value="female">
            <label for="female">หญิง</label>
        </div>
        <div class="form-group">
            <label for="Photo">รูปถ่าย</label>
            <input type="file" id="Photo" name="Photo">
        </div>
        <div class="form-group">
            <label for="address">ที่อยู่</label>
            <textarea id="address" name="address"></textarea>
        </div>
        <div class="form-group">
            <label for="Favorite color">สีที่ชอบ</label>
            <select id="Favorite color" name="Favorite color">
                <option value="red">สีแดง</option>
                <option value="blue">สีน้ำเงิน</option>
                <option value="green">สีเขียว</option>
            </select>
        </div>
        <div class="form-group">
            <label for="music">แนวเพลงที่ชอบ</label>
            <input type="radio" id="pop" name="music" value="pop">
            <label for="pop">เพื่อชีวิต</label>
            <input type="radio" id="rock" name="music" value="rock">
            <label for="rock">ลูกทุ่ง</label>
            <input type="radio" id="jazz" name="music" value="jazz">
            <label for="jazz">อื่นๆ</label>
        </div>
        <div class="form-group">
            <input type="checkbox" id="reading" name="hobby" value="reading">
            <label for="hobby" style="width: 700px;">ยินยอมให้เก็บข้อมูล</label>
        </div>
        <div class="form-group">
            <input type="Reset" value="Reset">
            <input type="Submit" value="Submit">
        </div>
    </form>
</body>
</html>