<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="<?php echo asset('css/Attendance.css')?>">
    </head>
    <body>
        <h1 style="text-align:center;font-size: 30px;">ATTENDANCE FORM</h1>

        <div class="flex-container">

            <div class="flex-child magenta">
                <label class="l1-a" for="uname"><b>No. of Parade</b></label>
                <input type="text" placeholder="Enter No. of Parade" name="nop" id="nop" required style="margin-left:2.5em"><br><br>
            </div>

            <div class="flex-child green">
                <label class="l1-a"><b>Year</b></label>
                <select id="year" name="year" style="margin-left:2.5em">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="all">all</option>
                </select><br><br>
            </div>

            <div class="flex-child magenta">
                <label class="l1-a" for="uname"><b>Date of Parade</b></label>
                <input name="dop" id="dop" type="date" class="form-control form-control-sm" placeholder="Contact Number" required style="margin-left:2.5em"><br><br>
            </div>

        </div>

    </body>
</html>


