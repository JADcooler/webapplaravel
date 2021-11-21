<html>
    <head>
        <title>NCC</title>

        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    </head>
    <link rel="icon" href="https://upload.wikimedia.org/wikipedia/en/thumb/4/41/Flag_of_India.svg/1200px-Flag_of_India.svg.png">
    <link rel="stylesheet" href="<?php echo asset('css/welcome.css') ?>">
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
          <li><a class="active" href="">HOME</a></li>
          <li><a class="active" href="login">LOGIN</a></li>
          <li><a class="active" href="register">REGISTER</a></li>
        </ul>
        <center><ul id="slider">
            <li>
                <img class="main" src="https://www.indianbureaucracy.com/wp-content/uploads/2018/11/NCC-Celebrating-70th-Anniversary.jpg">

            </li>
            <li>
                <img class="main" src="https://static.dw.com/image/47246146_303.jpg">
            </li>
            <li>
                <img class="main" src="https://asiasociety.org/sites/default/files/styles/1200w/public/2018-01/180126_indiarepublicdayblogpost.jpg">
            </li>
          </ul>

        <div class="para-align">
          <p><h2>AIM OF NCC</h2>
            <h3>The ‘Aims’ of the NCC laid out in 1988 have stood the test of time and continue to meet the requirements expected of it in the current socio–economic scenario of the country. The NCC aims at developing character, comradeship, discipline, a secular outlook, the spirit.
            </h3>
            </p>
            <p><h2>PLEDGE</h2>
                <h3>We the cadets of the National Cadet Corps,<br>
                    do solemnly pledge that we shall always uphold the unity of India.<br>
                    We resolve to be disciplined and responsible citizens of our nation.<br>
                    We shall undertake positive community service in the spirit of selflessness<br>
                    and concern for our fellow beings.
                </h3>
                </p>
            </div>
        </center>
        <div class="footer">
            <div class="contain">
                <div class="row">
                    <div class="footer-col-1">
                        <h3>Download NCC App Now !!</h3>
                        <p>Find NCC app below to check the quic updates</p>
                        <div class="app-logo">
                            <img src="https://specifications-pro.com/wp-content/uploads/2019/12/%D9%85%D8%AA%D8%AC%D8%B1.jpg">
                        </div>
                    </div>
                    <div class="footer-col-2">
                        <img src ="https://qph.fs.quoracdn.net/main-qimg-cf0dec27537b8e131619d02c6458033e.webp">
                    </div>
                    <div class="footer-col-3">
                        <h3>LINKS</h3>
                        <ol>
                            <li><a href="https://www.tn.gov.in/">TN Government</a></li>
                            <li><a href="https://www.india.gov.in/">INDIAN Government</a></li>
                            <li><a href="https://indiancc.nic.in/">NCC WEBSITE</a></li>
                        </ol>
                    </div>
                </div>
                <hr>
                <p class="Content Owned by NCC"></p>
            </div>
        </div>
          <script>
            // Slide every slideDelay seconds
            const slideDelay = 3000;

            const dynamicSlider = document.getElementById("slider");

            var curSlide = 0;
            window.setInterval(()=>{
              curSlide++;
              if (curSlide === dynamicSlider.childElementCount) {
                curSlide = 0;
              }

              // Actual slide
              dynamicSlider.firstElementChild.style.setProperty("margin-left", "-" + curSlide + "00%");
            }, slideDelay);

          </script>
    </body>
    </html>