<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="<?php echo asset('css/Camp.css')?>">
    </head>
    <body>
        <h1 style="text-align:center;font-size: 30px;">CAMP FORM</h1>

        <div class="flex-container">

            <div class="flex-child magenta">
                <label class="l1-a" for="uname"><b>Camp name</b></label>
                <input type="text" placeholder="Enter camp name" name="cname" id="cname" required style="margin-left:2.5em"><br><br>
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

            <div class="flex-child green">
                <label class="l1-a"><b>SD/SW</b></label>
                <select id="SDW" name="SDW" style="margin-left:2.5em">
                  <option value="Select">Select</option>
                  <option value="SD">SD</option>
                  <option value="SW">SW</option>
                  <option value="all">all</option>
                </select><br><br>
            </div>


        </div>

    </body>
</html>


