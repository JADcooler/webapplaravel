<html>
    <head>
        <title>NCC</title>

        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    </head>
    <link rel="icon" href="https://upload.wikimedia.org/wikipedia/en/thumb/4/41/Flag_of_India.svg/1200px-Flag_of_India.svg.png">
    <link rel="stylesheet" href="<?php echo asset('css/activity.css')?>">
    <!--<link rel="stylesheet" href="app (1).css">-->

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
    <li><a class="active" href="login.php">LOGIN</a></li>
    <li><a class="active" href="register.php">REGISTER</a></li>

<div class="dropdown">
<button class="dropbtn">ACTIVITY</button>
<div class="dropdown-content">
    <a class="active" href="activity.html">ADD ACTIVITY</a>
<a href="#">Link 2</a>
<a href="#">Link 3</a>
</div>
</div>
</ul>
            <form action='activity' method='post' enctype='multipart/form-data'>
                <div class="container" >
                <div class = container1>
                   <h1 style="margin-left:1em">ACTIVITY FORM</h1><br>
                  <label for="uname"><b>Activity Title</b></label>
                  <input type="text" placeholder="Title of the activity" name="title" id="title" required style="margin-left:2.5em"><br><br>


                  <label><b>Activity Subject</b></label>
                  <select id="subject" name="subject" style="margin-left:2.5em">
                    <option value="Select">Select</option>
                    <option value="Training">Training</option>
                    <option value="Sports">Sports</option>
                    <option value="YEP">YEP</option>
                  </select><br><br>


                  <label><b>Activity Language</b></label>
                  <select id="lang" name="lang" style="margin-left:1.5em">
                    <option value="Select">Select</option>
                    <option value="Tamil">Tamil</option>
                    <option value="Hindi">Hindi</option>
                    <option value="English">English</option>
                  </select><br><br>

                  <label><b>Brief write-up about Activity</b></label><br>
                  <textarea name="brief" id="brief" rows="4" cols="50"></textarea><br><br>
                <!--</div>-->
            </div>

                <!--<div class="card shadow">
                    <div class="card-header green-bg">
                        Photo
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 box">-->
                                <div class="card">
                                    <div class="card-header green-bg">
                                        Upload Image
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <input name="profile" id="profile" type="file" class="form-control form-control-sm" accept="image/*">
                                        </div>
                                    </div>
                                </div>
                            <!--</div>
                        </div>-->
                        <br>
                        <br>
                        <button style="margin-left:49%"  class ="btn" onclick="location.href='activity.html'">Submit</button>
                    </div>
                </div>

            </form>
    </body>
    </html>
