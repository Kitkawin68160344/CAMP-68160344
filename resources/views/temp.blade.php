<!Doctype html>
<html>

<head>
    <link rel="stylesheet" href="assets/mystyle.css">
    <title>workshop#HTML-FORM</title>
</head>

<body
    style="display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 100vh; margin: 0;">
    <h1>workshop#HTML-FORM</h1>

    <form><!--ฟอร์ม ถ้าไม่มี ฟอร์มจะส่งข้อมูลที่กรอกไปback end ไม่ได้-->
        <table><!--ตาราง-->
            <tr><!--แถว-->
                <td><label for="fname">ชื่อ:</label></td><!--column1-->
                <td><input type="text" id="fname" name="fname"></td>
            </tr>
            <tr>
                <td><label for="lname">นามสกุล:</label></td>
                <td><input type="text" id="lname" name="lname"></td>
            </tr>

            <tr>
                <td><label for="brd">วัน/เดือน/ปีเกิด</label></td>
                <td><input type="date" id = "brd" name="brithday"></td>
            </tr>

            <tr>
                <td><label for="old">อายุ:</label></td>
                <td><input type="number" id="old" name="age"></td>
            </tr>

            <tr>
                <td><label>เพศ:</label></td>
                <td><input type="radio" id="man" name="gender" value="ชาย">
                    <label for="man">ชาย</label>

                    <input type="radio" id="woman" name="gender" value="หญิง">
                    <label for="woman">หญิง</label>
                </td>
            </tr>

            <tr>
                <td><label>รูป</label></td>
                <td><input type="file"></td>
            </tr>

            <tr>
                <td><label>ที่อยู่</label></td>
                <td>
                    <textarea rows="4" cols="40" name = "address"></textarea>
                </td>
            </tr>

            <tr>
                <td><label>สีที่ชอบ</label></td>

                <td><select name="fav_color" size="1">

                        <option value="สีแดง">สีแดง</option>

                        <option value="สีน้ำเงิน">สีน้ำเงิน</option>

                        <option value="สีเขียว">สีเขียว</option>

                        <option value="สีเหลือง">สีเหลือง</option>
                    </select></td>
            </tr>

            <tr>
                <td><label>แนวเพลงที่ชอบ</label>
                <td><input type = "radio" id="เพื่อชีวิต" name="fav_Tmusic" value = "เพื่อชีวิต">
                    <label for = "เพื่อชีวิต">เพื่อชีวิต</label>
                    <input type = "radio" id="ลูกทุ่ง" name="fav_Tmusic" value = "ลูกทุ่ง">
                    <label for = "ลูกทุ่ง">ลูกทุ่ง</label>
                    <input type = "radio" id="อื่นๆ" name="fav_Tmusic" value = "อื่นๆ">
                    <label for = "อื่นๆ">อื่นๆ</label>
                </td>
            </tr>

            <tr>

                <td colspan="2" style="padding-top: 32px;"><input type ="checkbox" id = "accept" name="accept"
                        value = "ยินยอม">
                    <label for = "accept">ยินยอมให้เก็บข้อมูล</label>
                </td>
            </tr>

            <tr>
                <td colspan="2" style="padding-top: 24px;"><button type="reset">reset</button></td>
                <td><button type="submit">submit</button></td>
            </tr>

        </table>
    </form>
</body>

</html>
