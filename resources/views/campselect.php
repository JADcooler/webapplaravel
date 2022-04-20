<html>
    <head>
        <title>
            admin-elimination
        </title>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="icon" href="https://upload.wikimedia.org/wikipedia/en/thumb/4/41/Flag_of_India.svg/1200px-Flag_of_India.svg.png">
        <link rel="stylesheet" href="<?php echo asset('css/elimination.css')?>" type="text/css">
    </head>

    <body>
        <br><br>
        <a href="welcome.html" title="Go to home" class="site_logo" rel="home">
                <img class="logo" src="http://news.vellorecity.com/wp-content/uploads/2013/07/NCC-Logo.jpg">
            <div class="logo_text">
                 <h1 class="h1-logo">National Cadet Corps</h1>
                 <strong lang="hi">राष्ट्रीय कैडेट कोर</strong>
            </div>
        </a>
        <ul id="taskbar">
          <li><a class="active" href="welcome.html">HOME</a></li>
          <li><a class="active" href="login.html">LOGIN</a></li>
          <li><a class="active" href="register.html">REGISTER</a></li>
          <div class="dropdown">
            <button class="dropbtn">ACTIVITY</button>
            <div class="dropdown-content">
                <a class="active" href="activity.html">ADD ACTIVITY</a>
            <a href="#">REMOVE ACTIVITY</a>
            <a href="#">Link 3</a>
            </div>
            </div>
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
            <option value="SD">Senior Division</option>
            <option value="SW">Senior Wing</option>
          </select>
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
        </tr>
        <?php


foreach($records as $data)
{
?>
  <tr>
  <td> <input type="checkbox" id="<?php echo htmlspecialchars($data['regno'])?>" name="selections[]" value="<?php echo htmlspecialchars($data['regno'])?>"></td>
  <td><?php echo $data['name']; ?></td>
    <td><?php echo $data['regno']; ?></td>
    <td><?php echo $data['regimentalno']; ?></td>
    <td><?php echo $data['name']; ?></td>
    <td><?php echo $data['gender']; ?></td>
    <td><?php echo $data['year']; ?></td>
    <td><?php echo $data['rank']; ?></td>
    <td><?php echo $data['department']; ?></td>
    <td><?php echo $data['fathersname']; ?></td>
    <td><?php echo $data['dateofenrollment']; ?></td>
    <td><?php echo $data['dateofbirth']; ?></td>
    <td><?php echo $data['mobileno']; ?></td>
    <td><?php echo $data['address']; ?></td>
  </tr>
<?php
}
?>
</table>



<br><br>

     <input name="buttontype"type="submit" value="detailed" class ="btn">

     <input name="buttontype" type='submit' value='select' class="btn">
</center>
      </form>

    </body>
</html>

