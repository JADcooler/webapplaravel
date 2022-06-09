
<link rel="stylesheet" href="<?php echo asset('css/css.css')?>" type="text/css">



<form action='fdetails' method='post' enctype='multipart/form-data'>
        <div w3-include-html="header.html"></div>
        <include src="./header.html"></include>
        <div class="container">
            <div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header alert-danger">
                            <div class="row">
                                <div class="col-sm-1">
                                    <i class="fa fa-warning fa-2x"></i>
                                </div>
                                <div class="col">
                                    <h4>&emsp;Missing</h4>
                                </div>
                            </div>

                        </div>
                        <div class="modal-body" id="errorInfo">
                            Content
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-danger" data-dismiss="modal">Close &times;</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="progressModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header alert-danger">
                            Uploading
                        </div>
                        <div class="modal-body" id="errorInfo">
                            <div>
                                <div class="row">
                                    <div class="col-lg-10">
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" id="profileProgress" role="progressbar" style="width: 10%;">Waiting...</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 text-center">
                                        <div class="text-danger" style="display: none;" id="imageFail">
                                            <i class="fa fa-times"></i>
                                        </div>
                                        <div class="text-success" style="display: none;" id="imageOk">
                                            <i class="fa fa-check"></i>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-lg-10">
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" id="signatureProgress" role="progressbar" style="width: 10%;">Waiting...</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 text-center">
                                        <div class="text-danger" style="display: none;" id="signatureFail">
                                            <i class="fa fa-times"></i>
                                        </div>
                                        <div class="text-success" style="display: none;" id="signatureOk">
                                            <i class="fa fa-check"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="container text-center">
                                <div class="card shadow text-danger alert-danger" style="display: none; padding: 10px;" id="failed">
                                    <i class="fa fa-times-circle fa-3x"></i>
                                    <br>
                                    <b>Failed to Create </b>
                                </div>
                                <div class="card shadow text-success alert-success" style="display: none; padding: 10px;" id="ok">
                                    <i class="fa fa-check-circle fa-3x"></i>
                                    <br>
                                    <b> Created Successfully</b>
                                </div>
                                <div class="card shadow text-warning alert-warning" style="display: none; padding: 10px;" id="error">
                                    <i class="fa fa-exclamation-circle fa-3x"></i>
                                    <br>
                                    <b>Error Occured while Creating </b>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer" style="display: none;" id="exit">
                            <button class="btn btn-danger" data-dismiss="modal">Close &times;</button>
                        </div>
                    </div>
                </div>
            </div>

            <br>
            <div class="card shadow">
                <div class="card-header green-bg">
                    Name
                </div>
                <div class="card-body">
                    <input type="text"  name="name" id="name" class="form-control form-control-sm" placeholder="Enter your Name">
                </div>
            </div>
            <br>

            <div class="card shadow">
                <div class="card-header green-bg">
                    Institution name
                </div>
                <div class="card-body">
                  <select name="insti" id="insti" class="form-control form-control-sm">
                      <option value="" disabled selected>Select Name of Institution</option>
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
                </div>
            </div>

            <br>
            <div class="card shadow">
                <div class="card-header green-bg">
                    Regimental number
                </div>
                <div class="card-body">
                    <input type="text"  name="regimentalno" id="regimentalno" class="form-control form-control-sm" placeholder="Enter your Regimental number">
                </div>
            </div>


            <!--gender-->

            <br>
            <div class="card shadow">
                <div class="card-header green-bg">
                    Gender
                </div>
                <div class="card-body">
                    <input type="text"  name="gender" id="gender" class="form-control form-control-sm" placeholder="MALE OR FEMALE">
                </div>
            </div>

            <!--year-->

            <br>
            <div class="card shadow">
                <div class="card-header green-bg">
                    Year
                </div>
                <div class="card-body">
                    <input type="text"  name="year" id="year" class="form-control form-control-sm" placeholder="Enter your current college year">
                </div>
            </div>


            <!--rank-->

            <br>
            <div class="card shadow">
                <div class="card-header green-bg">
                    Rank
                </div>
                <div class="card-body">
                    <input type="text"  name="rank" id="rank" class="form-control form-control-sm" placeholder="Enter your rank">
                </div>
            </div>


            <!--fathersname-->

            <br>
            <div class="card shadow">
                <div class="card-header green-bg">
                    Father's name
                </div>
                <div class="card-body">
                    <input type="text"  name="fathersname" id="fathersname" class="form-control form-control-sm" placeholder="Enter your Father's name">
                </div>
            </div>


            <!--Mobile number-->

            <br>
            <div class="card shadow">
                <div class="card-header green-bg">
                    Mobile number
                </div>
                <div class="card-body">
                    <input type="text"  name="mobileno" id="mobileno" class="form-control form-control-sm" placeholder="Enter your mobile number">
                </div>
            </div>


            <!--Addressr-->

            <br>
            <div class="card shadow">
                <div class="card-header green-bg">
                    Address
                </div>
                <div class="card-body">
                    <input type="textare"  name="address" id="address" class="form-control form-control-sm" placeholder="Enter your address">
                </div>
            </div>

            <!--Date of enrollment-->

            <br>
            <div class="card shadow">
                <div class="card-header green-bg">
                    Date of Enrollment
                </div>
                <div class="card-body">
                    <input type="date"  name="dateofenrollment" id="dateofenrollment" class="form-control form-control-sm" placeholder="Enter your date of enrollment">
                </div>
            </div>

            <!--Date of birth-->

            <br>
            <div class="card shadow">
                <div class="card-header green-bg">
                    Date of Birth
                </div>
                <div class="card-body">
                    <input type="date"  name="dateofbirth" id="dateofbirth" class="form-control form-control-sm" placeholder="Enter your date of birth">
                </div>
            </div>
            <br>


            <div class="card shadow">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 box">
                            <div class="card">
                                <div class="card-header green-bg">
                                    Registration No
                                </div>
                                <div class="card-body">
                                    <input name="regno" id="regno" type="text" class="form-control form-control-sm" placeholder="Reg No. here">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 box">
                            <div class="card">
                                <div class="card-header green-bg">
                                    Degree & Department
                                </div>
                                <div class="card-body">
                                    <select name="department" id="department" class="form-control form-control-sm">
                                        <option value="" disabled selected>-- SELECT DEPT --</option>
                                        <optgroup label="Bachelor of Technology (B.Tech)">
                                            <option value="B.Tech Information Technology">Information Technology</option>
                                        </optgroup>
                                        <optgroup label="Bachelor of Engineering (B.E)">
                                            <option value="B.E Computer Science and Engineering">Computer Science and Engineering</option>
                                            <option value="B.E Electrical and Elecronics Engineering">Electrical and Electronics Engineering</option>
                                            <option value="B.E Civil Engineering">Civil Engineering</option>
                                            <option value="B.E Mechatronics">Mechatronics</option>
                                            <option value="B.E Mechanical Engineering">Mechanical Engineering</option>
                                            <option value="B.E Electronics and Communication Engineering">Electronics and Communication Engineering</option>
                                        </optgroup>
                                        <optgroup labeL="Science and Business">
                                            <option value="Msc Data Science">Msc Data Science</option>
                                            <option value="CSBS">CSBS</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>

            <div id ="progress" style="float: left;">

            </div>
            <button name ="action" type="submit" value="index" class="btn btn-secondary" style="float: right;" >Submit Credentials</button>
            <button name ="action" type="submit" value="printpdf" class="btn btn-secondary" style="float: left;" >print PDF</button>
        </div>
        <br><br>
    </form>
    </body>
