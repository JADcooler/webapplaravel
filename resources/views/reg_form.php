
<html>

<head>
<title>REGISTRATION FORM</title>
<link rel="stylesheet" href="<?php echo asset('css/reg_form.css')?>">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>

</head>
<style>
      .btn{
        position:absolute;top:2040px;left:500px;white-space:nowrap;
    width: 4rem;
    border-radius: 15px;
    background: none;
    margin-right: 4%;
    background-color:black;
    color: blanchedalmond;
    outline:none;
    font-family: 'Baloo Bhai 2', cursive;
    cursor: pointer;
  }
.btn:hover{
    background-color: blue;
    color:white;
}
    </style>

<body>

    <form action="registration-form1.php" method="post">

<div id="page1-div">
<p class="ft02"><b>FORM&#160;I&#160;</b></p>
<p class="ft04"><b>NATIONAL&#160;CADET&#160;CORPS&#160;</b></p>
<p style="position:absolute;top:122px;left:159px;white-space:nowrap" class="ft02"><b>SENIOR&#160;DIVISION/WING&#160;ENROLMENT&#160;FORM&#160;(See&#160;Rules&#160;7&#160;and&#160;11of&#160;NCC&#160;Act,&#160;1948)</b></p>

<p class="ft07">1.&#160;</p>
<p class="ft015">Name&#160;<br/>&#160;(IN&#160;BLOCK&#160;LETTERS)&#160;</p>
<p style="position:absolute;top:190px;left:400px;white-space:nowrap" class="ft015"><?php echo $per['name']; ?>
</style>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script>
var text= $(".ft015").html();
 $(".ft015").html(' ');
 var sp="";
for(i=0;i<=text.length-1; i++)
{
var html = text.substr(i,1);
if(html===" ")
{
sp="<span style='font-size:15px; font-weight:bold;' class='pwn'>&nbsp;" + html
sp+="&nbsp;&nbsp;</span>";
}
else
{
sp="<span style='font-size:15px;' class='pwn'>" + html
sp+=" </span> ";
}
$(".ft015").append(sp+"");
}
</script>

</p>

<p class="ft016">&#160;<br/>&#160;<br/>&#160;</p>
<p style="position:absolute;top:277px;left:183px;white-space:nowrap" class="ft07">2.&#160;</p>
<p style="position:absolute;top:278px;left:226px;white-space:nowrap" class="ft015">Nationality&#160;&amp;&#160;Date&#160;<br/>of&#160;Birth&#160;<br/>(DD/MM/YYYY)&#160;</p>
<p style="position:absolute;top:280px;left:400px;white-space:nowrap" class="ft015"><?php echo $per['nationality']; ?></p>
<p style="position:absolute;top:280px;left:600px;white-space:nowrap" class="ft015"><?php echo $per['dob']; ?></p>

<p style="position:absolute;top:347px;left:183px;white-space:nowrap" class="ft01">3.&#160; &#160; &#160; &#160;&#160;Father’s/Guardian’s&#160;</p>
<p style="position:absolute;top:364px;left:183px;white-space:nowrap" class="ft03">&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;</p>
<p style="position:absolute;top:365px;left:224px;white-space:nowrap" class="ft01">name</p>
<p style="position:absolute;top:360px;left:400px;white-space:nowrap" class="ft015"><?php echo $per['fathersname']; ?></p>

<p style="position:absolute;top:398px;left:183px;white-space:nowrap" class="ft01">4.&#160; &#160; &#160; &#160;&#160;Mother’s&#160;name.&#160;</p>
<p style="position:absolute;top:410px;left:400px;white-space:nowrap" class="ft015"><?php echo $per['mothersname']; ?></p>

<p style="position:absolute;top:443px;left:183px;white-space:nowrap" class="ft07">5.&#160;</p>
<p style="position:absolute;top:444px;left:226px;white-space:nowrap" class="ft015">Residential&#160;<br/>Address&#160;<br/>(Landmark,&#160;State,&#160;<br/>Distt&#160;<br/>Taluka,City/Vill,&#160;<br/>Pin&#160;Code)&#160;</p>
<p style="position:absolute;top:450px;left:400px;white-space:nowrap" class="ft015"><?php echo $per['address']; ?></p>

<p style="position:absolute;top:565px;left:183px;white-space:nowrap" class="ft07">6.&#160;</p>
<p style="position:absolute;top:566px;left:226px;white-space:nowrap" class="ft01">Mobile&#160;No.&#160;</p>
<p style="position:absolute;top:560px;left:400px;white-space:nowrap" class="ft015"><?php echo $per['contact_no']; ?></p>

<p style="position:absolute;top:600px;left:183px;white-space:nowrap" class="ft07">7.&#160;</p>
<p style="position:absolute;top:601px;left:226px;white-space:nowrap" class="ft01">e-mail&#160;id&#160;</p>
<p style="position:absolute;top:600px;left:400px;white-space:nowrap" class="ft015"><?php echo $per['email']; ?></p>

<p style="position:absolute;top:647px;left:183px;white-space:nowrap" class="ft07">8.&#160;</p>
<p style="position:absolute;top:648px;left:226px;white-space:nowrap" class="ft01">Blood&#160;Group&#160;</p>
<p style="position:absolute;top:640px;left:400px;white-space:nowrap" class="ft015"><?php echo $per['bloodgroup']; ?></p>

<p style="position:absolute;top:682px;left:183px;white-space:nowrap" class="ft07">9.&#160;</p>
<p style="position:absolute;top:683px;left:226px;white-space:nowrap" class="ft01">Sex&#160;</p>
<p style="position:absolute;top:680px;left:400px;white-space:nowrap" class="ft015"><?php echo $per['gender']; ?></p>

<p style="position:absolute;top:717px;left:183px;white-space:nowrap" class="ft07">10.&#160;</p>
<p style="position:absolute;top:717px;left:226px;white-space:nowrap" class="ft01">Nearest&#160;Railway&#160;Station&#160;</p>
<p style="position:absolute;top:717px;left:400px;white-space:nowrap" class="ft015"><?php echo $lef['railway']; ?></p>

<p style="position:absolute;top:751px;left:183px;white-space:nowrap" class="ft07">11.&#160;</p>
<p style="position:absolute;top:752px;left:226px;white-space:nowrap" class="ft01">Nearest&#160;Police&#160;Station&#160;</p>
<p style="position:absolute;top:752px;left:400px;white-space:nowrap" class="ft015"><?php echo $lef['police']; ?></p>

<p style="position:absolute;top:786px;left:183px;white-space:nowrap" class="ft07">12.&#160;</p>
<p style="position:absolute;top:787px;left:226px;white-space:nowrap" class="ft015">Educational&#160;<br/>qualifications&#160;&amp;&#160;<br/>Marks&#160;in&#160;(%)&#160;</p>
<p style="position:absolute;top:810px;left:400px;white-space:nowrap" class="ft015"><?php echo $aca['Course']; ?></p>
<p style="position:absolute;top:810px;left:590px;white-space:nowrap" class="ft015"><?php echo $aca['marks']; ?></p>

<p style="position:absolute;top:856px;left:183px;white-space:nowrap" class="ft07">13.&#160;</p>
<p style="position:absolute;top:856px;left:226px;white-space:nowrap" class="ft01">Identification&#160;Marks</p>
<p style="position:absolute;top:874px;left:226px;white-space:nowrap" class="ft01">&#160;(</p>
<p style="position:absolute;top:875px;left:235px;white-space:nowrap" class="ft09"><b>at&#160;least&#160;two)&#160;</b></p>
<p style="position:absolute;top:892px;left:129px;white-space:nowrap" class="ft017"><b>&#160;<br/>&#160;</b></p>
<p style="position:absolute;top:850px;left:400px;white-space:nowrap" class="ft015"><?php echo $per['identification']; ?></p>

<p style="position:absolute;top:938px;left:183px;white-space:nowrap" class="ft07">14.&#160;</p>
<p style="position:absolute;top:938px;left:226px;white-space:nowrap" class="ft015">Have&#160;you&#160;ever&#160;been&#160;<br/>convicted&#160;by&#160;a&#160;<br/>criminal&#160;court&#160;&amp;&#160;if&#160;so&#160;<br/>in&#160;What&#160;circumstances&#160;<br/>and&#160;what&#160;Was&#160;the&#160;<br/>sentence?&#160;Attach&#160;<br/>relevant&#160;documents.&#160;</p>
<p style="position:absolute;top:938px;left:400px;white-space:nowrap" class="ft015"><?php echo $lef['criminal']; ?></p>

<p style="position:absolute;top:1077px;left:183px;white-space:nowrap" class="ft07">15.&#160;</p>
<p style="position:absolute;top:1077px;left:226px;white-space:nowrap" class="ft015">Name&#160;of&#160;<br/>School/College&#160;and&#160;<br/>Stream&#160;<br/>(Arts/Science/&#160;<br/>Commerce)&#160;</p>
<p style="position:absolute;top:1077px;left:400px;white-space:nowrap" class="ft015"><?php echo $aca['institution_name']; ?></p>

<p style="position:absolute;top:1200px;left:183px;white-space:nowrap">16.&#160;</p>
<p style="position:absolute;top:1200px;left:226px;white-space:nowrap">Willing&#160;to&#160;be&#160;enrolled&#160;<br/>and&#160;undergo&#160;training&#160;<br/>under&#160;the&#160;National&#160;<br/>Cadet&#160;Corps&#160;Act,&#160;1948&#160;</p>
<p style="position:absolute;top:1200px;left:400px;white-space:nowrap" class="ft015"><?php echo $lef['willing']; ?></p>

<p style="position:absolute;top:1300px;left:183px;white-space:nowrap" class="ft01">17.&#160;</p>
<p style="position:absolute;top:1300px;left:226px;white-space:nowrap" class="ft015">NCC&#160;Unit&#160;to&#160;be&#160;enrolled&#160;in&#160;</p>
<p style="position:absolute;top:1300px;left:400px;white-space:nowrap" class="ft015"><?php echo 'needtobefilled' ?></p>

<p style="position:absolute;top:1350px;left:183px;white-space:nowrap">18.&#160;</p>
<p style="position:absolute;top:1350px;left:226px;white-space:nowrap">Have&#160;you&#160;been&#160;<br/>enrolled&#160;in&#160;NCC&#160;<br/>earlier.If&#160;yes,&#160;Your&#160;<br/>Enrolment&#160;No.&#160;</p>
<p style="position:absolute;top:1350px;left:400px;white-space:nowrap" class="ft015"><?php echo $lef['enrollmentno']; ?></p>

<p style="position:absolute;top:1450px;left:183px;white-space:nowrap">19.&#160;</p>
<p style="position:absolute;top:1450px;left:226px;white-space:nowrap">Have&#160;you&#160;been&#160;<br/>dismissed&#160;from&#160;<br/>NCC/the&#160;Territorial&#160;<br/>Army/the&#160;Indian&#160;<br/>Armed&#160;Forces;&#160;Please&#160;<br/>Provide&#160;details:-&#160;</p>
<p style="position:absolute;top:1450px;left:400px;white-space:nowrap" class="ft015"><?php echo $lef['dismissed']; ?></p>

<p style="position:absolute;top:1600px;left:183px;white-space:nowrap">20.&#160;</p>
<p style="position:absolute;top:1600px;left:226px;white-space:nowrap">Next&#160;of&#160;Kin&#160;with&#160;<br/>address&#160;(with&#160;<br/>relationship)&#160;<br/>Telephone&#160;No.&#160;<br/>(O)/(R)&#160;(as&#160;<br/>applicable)&#160;</p>
<p style="position:absolute;top:1600px;left:400px;white-space:nowrap" class="ft015"><?php echo $nex['relationship']; ?></p>
<p style="position:absolute;top:1650px;left:400px;white-space:nowrap" class="ft015"><?php echo $nex['address']; ?></p>
<p style="position:absolute;top:1700px;left:400px;white-space:nowrap" class="ft015"><?php echo $nex['telephone_no']; ?></p>

<p style="position:absolute;top:1750px;left:183px;white-space:nowrap">21.&#160;</p>
<p style="position:absolute;top:1750px;left:226px;white-space:nowrap">Banker’s&#160;detail/&#160;</p>
<p style="position:absolute;top:1770px;left:226px;white-space:nowrap">&#160;&#160;&#160;&#160;&#160;&#160;&#160;IFSC&#160;code:&#160;</p>
<p style="position:absolute;top:1750px;left:400px;white-space:nowrap" class="ft015"><?php echo $ban['IFSC_code']; ?></p>

<p style="position:absolute;top:1800px;left:183px;white-space:nowrap">22.&#160;</p>
<p style="position:absolute;top:1800px;left:226px;white-space:nowrap">Bank&#160;Acct&#160;No&#160;<br/>&#160;of&#160;Cadet/Parent&#160;</p>
<p style="position:absolute;top:1800px;left:400px;white-space:nowrap" class="ft015"><?php echo $ban['account_no']; ?></p>

<p style="position:absolute;top:1850px;left:183px;white-space:nowrap">23.&#160;</p>
<p style="position:absolute;top:1850px;left:226px;white-space:nowrap">Aadhaar/UID&#160;No.&#160;<br/>&#160;(If&#160;allotted)&#160;</p>
<p style="position:absolute;top:1850px;left:400px;white-space:nowrap" class="ft015"><?php echo $ban['aadhar_no']; ?></p>

<p style="position:absolute;top:1900px;left:183px;white-space:nowrap">24.&#160;</p>
<p style="position:absolute;top:1900px;left:226px;white-space:nowrap">PAN&#160;Card&#160;No.&#160;<br/>&#160;(If&#160;allotted)&#160;</p>
<p style="position:absolute;top:1900px;left:400px;white-space:nowrap" class="ft015"><?php echo $ban['PAN_no']; ?></p>

<p style="position:absolute;top:1950px;left:226px;white-space:nowrap">Place:&#160;&#160;&#160;</p>
<p style="position:absolute;top:1950px;left:280px;white-space:nowrap" class="ft015"><?php echo $ack['place']; ?></p>

<p style="position:absolute;top:1980px;left:226px;white-space:nowrap">Date&#160;:&#160;&#160;</p>
<p style="position:absolute;top:1980px;left:280px;white-space:nowrap" class="ft015"><?php echo $ack['date']; ?></p>


<p style="position:absolute;top:1980px;left:800px;white-space:nowrap">(Signature&#160;of&#160;the&#160;applicant)&#160;</p>



</form>
<input type="button" id="download" value="print" onclick="exportData()" class ="btn">
<script>
    function exportData() {
      window.print();
    }
  </script>
</body>
</html>
