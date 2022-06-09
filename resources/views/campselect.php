<html>
    <head>
        <title>
          campselect
        </title>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="icon" href="https://upload.wikimedia.org/wikipedia/en/thumb/4/41/Flag_of_India.svg/1200px-Flag_of_India.svg.png">
        <link rel="stylesheet" href="<?php echo asset('css/elimination.css')?>" type="text/css">
    </head>

    <body>
        <br><br>
        <a href="home" title="Go to home" class="site_logo" rel="home">
                <img class="logo" src="http://news.vellorecity.com/wp-content/uploads/2013/07/NCC-Logo.jpg">
            <div class="logo_text">
                 <h1 class="h1-logo">National Cadet Corps</h1>
                 <strong lang="hi">राष्ट्रीय कैडेट कोर</strong>
            </div>
        </a>
        <ul id="taskbar">
          <li><a class="active" href="home">HOME</a></li>
          <li><a class="active" href="login">LOGIN</a></li>
          <li><a class="active" href="register">REGISTER</a></li>
          <!--<div class="dropdown">
            <button class="dropbtn">ACTIVITY</button>
            <div class="dropdown-content">
                <a class="active" href="activity.html">ADD ACTIVITY</a>
            <a href="#">REMOVE ACTIVITY</a>
            <a href="#">Link 3</a>
            </div>
          </div>-->
        </ul>
<center>
        <h2>NCC CAMP SELECTION</h2>

                <form action="camperquery" method='get'>
          <label for="year">Choose year:</label>
          <select name="year" id="cars">
            <option value="ALL">ALL</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
          </select>
          &nbsp;
          <label for="sdsw">Choose SD/SW :</label>
          <select name="sdsw" id="sdsw">
            <option value="ALL">ALL</option>
            <option value="MALE">Senior Division</option>
            <option value="FEMALE">Senior Wing</option>
          </select>
          <label for="insti">Choose Institution :</label>
          <select name="insti" id="insti" class="form-control form-control-sm">
              <option value="ALL">ALL</option>
              <optgroup label="List of schools">
                  <!--<option value="B.Tech Information Technology">Information Technology</option> -->
              </optgroup>
              <optgroup label="List of colleges">
                <option value="Thiagarajar college of Engineering">TCE - Thiagarajar college of Engineering</option>
                  <option value="Annai Fathima College of Arts and Science">AFC - Annai Fathima College of Arts and Science</option>
                  <option value="Pandian Saraswathi Yadav Engineering College">PSY - Pandian Saraswathi Yadav Engineering College</option>
                  <option value="Kalasalingam Academy of Research and Education">KLU - Kalasalingam Academy of Research and Education</option>
              </optgroup>
          </select>
          <br>

          <br><br>
          <input type="submit" value="Filter">
        </form>

    <form action="campgenerator" method="post" target='_blank'>

    <table id="database" cellpadding="0" cellspacing="0">
      <tr>
          <th></th>
          <th>name</th>
          <th>regno</th>
          <th>regimentalno</th>
          <th>name</th>
          <th>gender</th>
          <th>year</th>
          <th>rank</th>
          <th>department</th>
          <th>fathersname</th>
          <th>dateofenrollment</th>
          <th>dateofbirth</th>
          <th>mobileno</th>
          <th>address</th>
          <th>Institution</th>
        </tr>
        <?php


foreach($records as $data)
{
?>
  <tr>
  <td> <input type="checkbox" id="<?php echo $data->regno?>" name="selections[]" value="<?php echo $data->regno?>"></td>
  <td><?php echo $data->name; ?></td>
    <td><?php echo $data->regno; ?></td>
    <td><?php echo $data->regimentalno; ?></td>
    <td><?php echo $data->name; ?></td>
    <td><?php echo $data->gender; ?></td>
    <td><?php echo $data->year; ?></td>
    <td><?php echo $data->rank; ?></td>
    <td><?php echo $data->department ?></td>
    <td><?php echo $data->fathersname; ?></td>
    <td><?php echo $data->dateofenrollment; ?></td>
    <td><?php echo $data->dateofbirth; ?></td>
    <td><?php echo $data->mobileno; ?></td>
    <td><?php echo $data->address; ?></td>
    <td><?php echo $data->insti; ?></td>
  </tr>
<?php
}
?>
</table>



<br><br>
<br>
<label for="date">from:</label>
<input type='date' id='from' name='from' required>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label for="date">to:</label>
<input type='date' id='to' name='to' required>
<br>
<br>

     <input name="buttontype"type="submit" value="detailed" class ="btn">

     <input name="buttontype" type='submit' value='select' class="btn">

</center>
      </form>

    </body>
</html>

