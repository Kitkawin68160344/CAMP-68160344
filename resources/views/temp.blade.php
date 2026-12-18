<!Doctype html>
<html>

<head>
    <link rel="stylesheet" href="assets/mystyle.css">
    <title>workshop#HTML-FORM</title>

</head>

<body>
    <h1>workshop#HTML-FORM</h1>

    <form>

        <label for="fname">ชื่อ:</label>

        <input type="text" id="fname" name="fname"><br>
        <label for="lname">นามสกุล:</label>

        <input type="text" id="lname" name="lname"><br>

        <label for="brd">วัน/เดือน/ปีเกิด</label>
        <input type="date"><br>

        <label for="old">อายุ:</label>
        <input type="number" id="old" name="age"><br>

        <label for="gender">เพศ:</label>
        <label for="man">ชาย:</label>
        <input type="radio" id=man name="gender" value="ชาย">
        <label for="woman">หญิง</label>
        <input type="radio" id="woman" name="gender" value="หญิง"><br>


    </form>
</body>
