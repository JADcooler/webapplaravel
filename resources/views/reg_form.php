<html>

    <head>
    <title>REGISTRATION FORM</title>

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
    .page-break {
        page-break-after: always;
    }.page_break { page-break-before: always; }

        </style>

    <body>

    <div style="position:absolute;top:17px;left:253px;white-space:nowrap" class="ft07"><b>FORM&#160;I</B></div>
    <div style="position:absolute;top:30px;left:196px;white-space:nowrap" class="ft07"><b>NATIONAL&#160;CADET&#160;CORPS</b></div>
    <div style="position:absolute;top:72px;left:59px;white-space:nowrap" class="ft02"><b>SENIOR&#160;DIVISION/WING&#160;ENROLMENT&#160;FORM&#160;(See&#160;Rules&#160;7&#160;and&#160;11of&#160;NCC&#160;Act,&#160;1948)</b></div>

    <div style="position:absolute;top:120px;left:83px;white-space:nowrap" class="ft07">1.&#160;</div>
    <div style="position:absolute;top:121px;left:126px;white-space:nowrap" class="ft015">Name&#160;<br/>&#160;(IN&#160;BLOCK&#160;LETTERS)&#160;</div>
    <div style="position:absolute;top:121px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['name'];?></div>

    <div class="ft016">&#160;<br/>&#160;<br/>&#160;</div>
    <div style="position:absolute;top:207px;left:83px;white-space:nowrap" class="ft07">2.&#160;</div>
    <div style="position:absolute;top:208px;left:126px;white-space:nowrap" class="ft015">Nationality&#160;&amp;&#160;Date&#160;<br/>of&#160;Birth&#160;<br/>(DD/MM/YYYY)&#160;</div>
    <div style="position:absolute;top:208px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['nationality']; ?></div>
    <div style="position:absolute;top:208px;left:500px;white-space:nowrap" class="ft015"><?php echo $per['dob'];?></div>

    <div style="position:absolute;top:277px;left:83px;white-space:nowrap" class="ft07">3.&#160;</div>
    <div style="position:absolute;top:278px;left:126px;white-space:nowrap" class="ft015">Father's/Guardian's&#160;</div>
    <div style="position:absolute;top:280px;left:124px;white-space:nowrap" class="ft015"><br/>&#160;name</div>
    <div style="position:absolute;top:280px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['fathersname']?></div>

    <div style="position:absolute;top:338px;left:83px;white-space:nowrap" class="ft07">4.&#160;</div>
    <div style="position:absolute;top:339px;left:126px;white-space:nowrap" class="ft015">Mother’s name.</div>
    <div style="position:absolute;top:339px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['mothersname']?></div>

    <div style="position:absolute;top:373px;left:83px;white-space:nowrap" class="ft07">5.&#160;</div>
    <div style="position:absolute;top:374px;left:126px;white-space:nowrap" class="ft015">Residential&#160;<br/>Address&#160;<br/>(Landmark,&#160;State,&#160;<br/>Distt&#160;<br/>Taluka,City/Vill,&#160;<br/>Pin&#160;Code)&#160;</div>
    <div style="position:absolute;top:374px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['address']?></div>

    <div style="position:absolute;top:495px;left:83px;white-space:nowrap" class="ft07">6.&#160;</div>
    <div style="position:absolute;top:496px;left:126px;white-space:nowrap" class="ft01">Mobile&#160;No.&#160;</div>
    <div style="position:absolute;top:496px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['contact_no']; ?></div>

    <div style="position:absolute;top:530px;left:83px;white-space:nowrap" class="ft07">7.&#160;</div>
    <div style="position:absolute;top:531px;left:126px;white-space:nowrap" class="ft01">e-mail&#160;id&#160;</div>
    <div style="position:absolute;top:531px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['email']?></div>

    <div style="position:absolute;top:577px;left:83px;white-space:nowrap" class="ft07">8.&#160;</div>
    <div style="position:absolute;top:578px;left:126px;white-space:nowrap" class="ft01">Blood&#160;Group&#160;</div>
    <div style="position:absolute;top:578px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['bloodgroup']?></div>

    <div style="position:absolute;top:612px;left:83px;white-space:nowrap" class="ft07">9.&#160;</div>
    <div style="position:absolute;top:613px;left:126px;white-space:nowrap" class="ft01">Sex&#160;</div>
    <div style="position:absolute;top:610px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['gender']?></div>

    <div style="position:absolute;top:657px;left:83px;white-space:nowrap" class="ft07">10.</div>
    <div style="position:absolute;top:657px;left:126px;white-space:nowrap" class="ft01">Nearest Railway Station</div>
    <div style="position:absolute;top:657px;left:300px;white-space:nowrap" class="ft01"><?php echo $lef['railway'];?></div>



     <div class="page_break"></div>


    <div style="position:absolute;top:61px;left:83px;white-space:nowrap" class="ft07">11.</div>
    <div style="position:absolute;top:62px;left:126px;white-space:nowrap" class="ft01">Nearest Police Station</div>
    <div style="position:absolute;top:62px;left:300px;white-space:nowrap" class="ft01"><?php echo $lef['police'] ?></div>

    <div style="position:absolute;top:126px;left:83px;white-space:nowrap" class="ft07">12.</div>
    <div style="position:absolute;top:127px;left:126px;white-space:nowrap" class="ft015">Educational<br/>qualifications &<br/>Marks in (%)</div>
    <div style="position:absolute;top:127px;left:300px;white-space:nowrap" class="ft015"><?php echo $aca['Course']?></div>
    <div style="position:absolute;top:127px;left:500px;white-space:nowrap" class="ft015"><?php echo $aca['marks_or_cgpa']?></div>

    <div style="position:absolute;top:196px;left:83px;white-space:nowrap" class="ft07">13.</div>
    <div style="position:absolute;top:196px;left:126px;white-space:nowrap" class="ft01">Identification Marks</div>
    <div style="position:absolute;top:214px;left:126px;white-space:nowrap" class="ft01">(<b>at least two</b>)</div>
    <div style="position:absolute;top:196px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['identification']?></div>

    <div style="position:absolute;top:248px;left:83px;white-space:nowrap" class="ft07">14.</div>
    <div style="position:absolute;top:248px;left:126px;white-space:nowrap" class="ft015">Have you ever been<br/>convicted by a<br/>criminal court & if so<br/>in What circumstances<br/>and what Was the<br/>sentence'? Attach<br/>relevant documents.</div>
    <div style="position:absolute;top:248px;left:300px;white-space:nowrap" class="ft015"><?php echo $lef['crimerecord']?></div>

    <div style="position:absolute;top:380px;left:83px;white-space:nowrap" class="ft07">15.</div>
    <div style="position:absolute;top:380px;left:126px;white-space:nowrap" class="ft015">Name of<br/>School/College and<br/>Stream<br/>(Arts/Science/<br/>Commerce)</div>
    <div style="position:absolute;top:380px;left:300px;white-space:nowrap" class="ft015"><?php echo $per['education']?></div>

    <div style="position:absolute;top:480px;left:83px;white-space:nowrap">16.</div>
    <div style="position:absolute;top:480px;left:126px;white-space:nowrap">Willing to been rolled<br/>and under go training<br/>under the National<br/>Cadet Corps Act,1948</div>
    <div style="position:absolute;top:480px;left:300px;white-space:nowrap" class="ft015"><?php echo $lef['willing']?></div>

    <div style="position:absolute;top:570px;left:83px;white-space:nowrap" class="ft01">17.</div>
    <div style="position:absolute;top:570px;left:126px;white-space:nowrap" class="ft015">NCC Unit to be<br>enrolled in</div>
    <div style="position:absolute;top:570px;left:300px;white-space:nowrap" class="ft015"><?php echo $lef['nccunit']; ?></div>

    <div style="position:absolute;top:630px;left:83px;white-space:nowrap">18.</div>
    <div style="position:absolute;top:630px;left:126px;white-space:nowrap">Have you been<br/>enrolled in NCC<br/>earlier.If yes,Your<br/>Enrolment No.</div>
    <div style="position:absolute;top:630px;left:300px;white-space:nowrap" class="ft015"><?php echo $lef['enrollmentno']?></div>

    <div style="position:absolute;top:720px;left:83px;white-space:nowrap">19.</div>
    <div style="position:absolute;top:720px;left:126px;white-space:nowrap">Have you been<br/>dismissed from<br/>NCC/theTerritorial<br/>Army/theIndian<br/>Armed Forces; Please<br/>Provide details:-</div>
    <div style="position:absolute;top:720px;left:300px;white-space:nowrap" class="ft015"><?php echo $lef['dismissed']?></div>


    <div class="page_break"></div>


    <div style="position:absolute;top:18px;left:83px;white-space:nowrap">20.</div>
    <div style="position:absolute;top:18px;left:126px;white-space:nowrap">Next of Kin with<br/>address (with<br/>relationship)<br/>Telephone No.<br/>(O)/(R)(as<br/>applicable)</div>
    <div style="position:absolute;top:18px;left:300px;white-space:nowrap" class="ft015"><?php echo $nex['relationship']; ?></div>
    <div style="position:absolute;top:58px;left:300px;white-space:nowrap" class="ft015"><?php echo $nex['address']; ?></div>
    <div style="position:absolute;top:98px;left:300px;white-space:nowrap" class="ft015"><?php echo $nex['telephone_no'];?></div>

    <div style="position:absolute;top:160px;left:83px;white-space:nowrap">21.</div>
    <div style="position:absolute;top:160px;left:126px;white-space:nowrap">Banker’s detail/</div>
    <div style="position:absolute;top:160px;left:126px;white-space:nowrap"><br>IFSC code:</div>
    <div style="position:absolute;top:160px;left:300px;white-space:nowrap" class="ft015"><?php echo $ban['IFSC_code'];?></div>

    <div style="position:absolute;top:220px;left:83px;white-space:nowrap">22.</div>
    <div style="position:absolute;top:220px;left:126px;white-space:nowrap">Bank Acct No<br/>of Cadet/Parent</div>
    <div style="position:absolute;top:220px;left:300px;white-space:nowrap" class="ft015"><?php echo $ban['account_no'];?></div>

    <div style="position:absolute;top:280px;left:83px;white-space:nowrap">23.</div>
    <div style="position:absolute;top:280px;left:126px;white-space:nowrap">Aadhaar/UID No.<br/>(If allotted)</div>
    <div style="position:absolute;top:280px;left:300px;white-space:nowrap" class="ft015"><?php echo $ban['aadhar_no'];?></div>

    <div style="position:absolute;top:340px;left:83px;white-space:nowrap">24.</div>
    <div style="position:absolute;top:340px;left:126px;white-space:nowrap">PAN Card No.<br>(If allotted)</div>
    <div style="position:absolute;top:340px;left:300px;white-space:nowrap" class="ft015"><?php echo $ban['PAN_no']?></div>

    <div style="position:absolute;top:470px;left:83px;white-space:nowrap">Place:</div>
    <div style="position:absolute;top:470px;left:125px;white-space:nowrap" class="ft015"><u><?php echo $ack['place']?></u></div>

    <div style="position:absolute;top:500px;left:83px;white-space:nowrap">Date:</div>
    <div style="position:absolute;top:500px;left:125px;white-space:nowrap" class="ft015"><u><?php echo $ack['date'];?></u></div>


    <div style="position:absolute;top:485px;left:415px;white-space:nowrap">(Signature of the applicant)</div>
    <div class="page_break"></div>

    <div style="position:absolute;top:17px;left:130px;white-space:nowrap" class="ft03"><b>DECLARATION ON ACCEPTANCE OF ENROLMENT</b></div>
    <div style="position:absolute;top:17px;left:53px;white-space:nowrap" class="ft03"><br/>
    1.   I solemnly declare that the answers I have given to the question in this form are true and that <br/>
    no part of them is false and that I am willing to fulfill the engagement made. <br/><br/>

    2.  I promise that I will honestly and faithfully serve my country and abide <br/>
    by the Rules & Regulations of the National Cadet Corps that I will, to the best my ability, attend all <br/>
    parades and camps as may be required by the Commanding Officer from time to time <br/><br/>

    3.   I further promise that after enrolment, I will have no claim on authorities for any compensation in the <br/>
    event of injury or death due to accident during training camps, courses, traveling and while on YEP or any <br/>
    other such NCC events like RDC and IDC. I understand I have no service liability.

    </div>

    <div style="position:absolute;top:290px;left:53px;white-space:nowrap" class="ft01">Place:</div>
    <div style="position:absolute;top:290px;left:410px;white-space:nowrap" class="ft01">Signature of the applicant</div>
    <div style="position:absolute;top:320px;left:53px;white-space:nowrap" class="ft02">Date:</div>
    <div style="position:absolute;top:320px;left:410px;white-space:nowrap" class="ft01">Name:</div>


    <div style="position:absolute;top:450px;left:180px;white-space:nowrap" class="ft03"><b>DECLARATION BY PARENT/GUARDIAN</b></div>
    <div style="position:absolute;top:460px;left:53px;white-space:nowrap" class="ft02"><br/>
    1.   I solemnly declare that the answers I have given to the question in this form are true and that <br/>
    no part of them is false and that my son/daughter/ward is willing to fulfill the engagement made. <br/><br/>

    2.   I    further  promise  that  after  the  enrolment  my  son/daughter/ward,  I  will  have  no  claim  on  authorities  for <br/>
    any compensation in the event of injury or death due to accident during training camps, courses, traveling<br/>
    and while on YEP or any other such NCC events like RDC and IDC.
    </div>


    <div style="position:absolute;top:620px;left:53px;white-space:nowrap" class="ft01">Place:</div>
    <div style="position:absolute;top:620px;left:410px;white-space:nowrap" class="ft01">Signature parent/Guardian</div>
    <div style="position:absolute;top:650px;left:53px;white-space:nowrap" class="ft02">Date:</div>
    <div style="position:absolute;top:650px;left:410px;white-space:nowrap" class="ft01">Name:</div>


     <div class="page_break"></div>


     <div style="position:absolute;top:17px;left:250px;white-space:nowrap" class="ft03"><b>CERTIFICATE</b></div>
     <div style="position:absolute;top:30px;left:20px;white-space:nowrap" class="ft02"><br>Certified that the applicant and his parent/guardian understand and agree to the conditions of enrolment.</div>
     <div style="position:absolute;top:80px;left:20px;white-space:nowrap" class="ft01">Place</div>

     <div style="position:absolute;top:100px;left:400px;white-space:nowrap" class="ft01">Signature of Enrolling Officer</div>
     <div style="position:absolute;top:100px;left:20px;white-space:nowrap" class="ft03">Date of Enrolment:<br/>(Unit Seal)<br/><br/></div>
     <div style="position:absolute;top:160px;left:80px;white-space:nowrap" class="ft00"><b>TO BE COMPLETED BY MEDICAL OFFICER BEFORE ENROLMENT</b></div>
     <div style="position:absolute;top:200px;left:20px;white-space:nowrap" class="ft02">I have examined (Name)_______________________on (date)______________________and consider<br/>
         him/her fit/unfit for enrolment as a cadet in the national Cadet Corps.<br/><br/>Place:<br/>Date:</div>

     <div style="position:absolute;top:280px;left:400px;white-space:nowrap" class="ft02">Signature_______<br/>Designation (Medical Officer)<br/>Stamp<br/><br/></div>

     <div style="position:absolute;top:360px;left:120px;white-space:nowrap" class="ft00"><b>TO BE USED FOR EXTENSION OF ENROLMENT</b></div>
     <div style="position:absolute;top:380px;left:260px;white-space:nowrap" class="ft01">(See Rule 13)</div>

     <div style="position:absolute;top:410px;left:70px;white-space:nowrap" class="ft01">I agree to extend my enrolment for one year and am willing to fulfill the engagement made</div>
     <div style="position:absolute;top:410px;left:20px;white-space:nowrap" class="ft03"><br/><br/>
         Place<br/>
         Date<br/><br/>
         Confirmed<br/><br/>
         Place<br/>
         Date<br/><br/>
         B. I agree to extend the enrolment of my son/daughter/ward for one year and am willing to fulfill<br/>the engagement made.<br/><br/>
         Place<br/>
         Date<br/><br/>
         Confirmed<br/><br/>
         Place<br/>
         Date from which extension starts<br/><br/>NOTE:This form will be retained in the College/school in which the unit is located.</div>

     <div style="position:absolute;top:460px;left:400px;white-space:nowrap" class="ft01">Signature of applicant</div>

     <div style="position:absolute;top:520px;left:400px;white-space:nowrap" class="ft01">Signature of Commanding Officer</div>

     <div style="position:absolute;top:620px;left:400px;white-space:nowrap" class="ft01">Signature of Parent/Guardian</div>

     <div style="position:absolute;top:680px;left:400px;white-space:nowrap" class="ft01">Signature of Head master</div>


    <div class="page_break"></div>


    <div style="position:absolute;top:25px;right:10px;white-space:nowrap"><u>APPENDIX ‘B’</u></div>
    <div style="position:absolute;top:60px;right:10px;white-space:nowrap">Annexure to Form I</div>
    <div style="position:absolute;top:75px;right:-5px;white-space:nowrap">(Application for Enrolment)</div>
    <div style="position:absolute;top:100px;left:225px;white-space:nowrap" class="ft01"><b><u>INDENMITY BOND</u></b></div>
<div style="position:absolute;top:120px;left:20px;white-space:nowrap" class="ft02"><br/>To,<br/><br/>The President of India<br/></div>
<div style="position:absolute;top:200px;left:60px;white-space:nowrap" class="ft02">In consideration of my ward No.
&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;
      &#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;Name</div>
<div style="position:absolute;top:220px;left:20px;white-space:nowrap" class="ft02">
being nominated either by the NCC authorities or at my own request as a participant in any NCC camp (which<br/>includes Republic Day Camp and Independence Day Camp in Delhi),
Course, Adventure Training (including<br/>Army, Navy and AirForce Wing activities, as the case may be) and while travelling (in domestic/international<br/>surface, air and water transport)
and attending Youth Exchange Programme (YEP) abroad, I undertake and<br/>agree that neither I, not my executors or administrators or legal representatives will make any claim against the<br/>
Government or against NCC authorities including officers, JCO’s/NCO’s or their equivalents from Navy and<br/>AirForce, civilians, MT drivers or against any other such person in the service of the Government,
in respect<br/>of any lossor injury-to the property or person, including injury resulting in death, due to any reasons what so <br/> ever which I may suffer, while or inconsequence of my participation in the above activities and I understand <br/>
that no compensation will be paid by the Government or NCC authorities including officers, JCO’s/NCO’s <br/>or their equivalents from Navy and AirForce or Civilian MT drivers in respect of any such loss or injury<br/> and
I agree as to bind myself, my executors and administrators and other legal representatives to indemnify<br/> the Governmentor NCC authorities including officers, JCOs/NCOs or their equivalent from Navy and AirForce,<br/>
civilian MT drivers or any person in the service of Government against any claim which may be from any third<br/>party against them or any of them arising out of any act of default on my part during or in connection with <br/>
the said camps, courses, adventure training, travelling and while on Youth Exchange Programme or any other<br/> such NCC activities as may be organized from time to time within or outside the Union of India.</div>

<div style="position:absolute;top:590px;left:400px;white-space:nowrap" class="ft02">Signature of Parent/Guardian</div>

<div style="position:absolute;top:610px;left:375px;white-space:nowrap" class="ft02">Name:</div>
<div style="position:absolute;top:630px;left:375px;white-space:nowrap" class="ft02">Unit/Group:</div>

<div style="position:absolute;top:560px;left:20px;white-space:nowrap" class="ft03"><u>Witness</u><br/>1.Signature<br>Name<br>Address</div>


<div style="position:absolute;top:610px;left:20px;white-space:nowrap" class="ft03"><br/><br/>2.Signature<br/>Name<br/>Address<br/><br/>Place:<br/>Date:<br/>(NOTE:Incase of SD applicant being a minor,Indemnity Bond applicable to Minor will be used)<br/><br/><br/><br/><br/><br/><br/><br/></div>


<div class="page_break"></div>


<div style="position:absolute;top:20px;left:150px;white-space:nowrap" class="ft01"><b>NOMINATION FORM OF MEMBERS OF</b></div>

<div style="position:absolute;top:40px;left:170px;white-space:nowrap" class="ft00"><u>THE NCC CADETS WELFARE SOCIETY</u></div>
<div style="position:absolute;top:60px;left:180px;white-space:nowrap" class="ft00">(To be retained at NCC group HQ)</div>

<div style="position:absolute;top:100px;left:250px;white-space:nowrap" class="ft00"><u>SECTION–I</u></div>

<div style="position:absolute;top:150px;left:20px;white-space:nowrap" class="ft00">1.</div>

<div style="position:absolute;top:150px;left:45px;white-space:nowrap" class="ft04">
    I,&#160;&#160;cadet&#160;&#160;(name&#160;&#160;in&#160;&#160;block&#160;&#160;letters)__________son/daughter&#160;&#160;of&#160;&#160;Shri&#160;&#160;(name&#160;&#160;in&#160;&#160;block<br/>
    letters)______&#160;&#160;a&#160;&#160;student&#160;&#160;of&#160;&#160;class_________&#160;&#160;&#160;&#160;of&#160;&#160;&#160;&#160;(name&#160;&#160;&#160;&#160;of&#160;&#160;&#160;&#160;college&#160;&#160;&#160;&#160;/<br/>
    school)____________of my enrolment with the NCC on (date)____<br/>
    (with name of the unit)___________apply for membership of the NCC Cadets Welfare<br/>
    Society and hereby subscribe a sum of Rs.10/- (Rupees Ten Only) towards its membership fee.</div>

<div style="position:absolute;top:250px;left:20px;white-space:nowrap" class="ft00">2.</div>

<div style="position:absolute;top:250px;left:45px;white-space:nowrap" class="ft04">My Father/ Mother/ Guardian’s Occupation is______and the annual income of my family from all<br/>source is______per annum.</div>

<div style="position:absolute;top:300px;left:20px;white-space:nowrap" class="ft00">3.</div>

<div style="position:absolute;top:300px;left:45px;white-space:nowrap" class="ft04">I understand that I shall been titled to financial relief as determined by the Government Body / Managing<br/>committee of the above Society in the event of partial or
 permanent disablement sustained by me while<br/>participating in an organized NCC activity.Hereby I accept that the decision of the Government Body / <br/>
 Managing Committee with regard to the quantum of relief to be paid to me in the event of my partial / <br/>permanent disablement will be final and binding on me.</div>

<div style="position:absolute;top:400px;left:20px;white-space:nowrap" class="ft00">4.</div>

<div style="position:absolute;top:400px;left:45px;white-space:nowrap" class="ft04">I here by nominating following person/persons who will receive the financial assistance as per the share <br/>
    indicated and as determined by the Governing Body/Managing committee of the above Society,which <br/>
    will be final and binding of the following person(s) in the event of my death while participating in an <br/> organized NCC activity.</div>

<div style="position:absolute;top:700px;left:180px;white-space:nowrap" class="ft03"><br/><br/>(To be filled in by the Cadet in own handwriting)&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;P.T.O<br/><br/><br/></div>
<div style="position:absolute;top:500px;left:20px;white-space:nowrap" class="ft03">S.<br/>NO</div>
<div style="position:absolute;top:500px;left:80px;white-space:nowrap" class="ft03">Name of the Nominee/<br/>Nominees<br/>(in block letters)</div>
<div style="position:absolute;top:500px;left:220px;white-space:nowrap" class="ft03"><br/>Age</div>

<div style="position:absolute;top:500px;left:280px;white-space:nowrap" class="ft03">Relationship<br/>With the<br/>Cadet</div>
<div style="position:absolute;top:500px;left:380px;white-space:nowrap" class="ft03">Permanent<br/>address of the<br/>nominee</div>
<div style="position:absolute;top:500px;left:490px;white-space:nowrap" class="ft03">Percentage<br/>of financial<br/>assistance<br/>payable</div>


    <div class="page_break"></div>


    <div style="position:absolute;top:20px;left:20px;white-space:nowrap" class="ft00">5.</div>

<div style="position:absolute;top:20px;left:35px;white-space:nowrap" class="ft04">My membership in the welfare Society and this nomination form will be valid only till such I</div>
<div style="position:absolute;top:40px;left:20px;white-space:nowrap" class="ft04">remain a cadet in the division or Wing of the NCC to which I have been enrolled.<br/></div>

<div style="position:absolute;top:70px;left:20px;white-space:nowrap" class="ft00">6.</div>

<div style="position:absolute;top:95px;left:20px;white-space:nowrap" class="ft04">Date:__  &#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;
&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;(Full Signature of the Cadet)<br/>Place:__<br/></div>
<div style="position:absolute;top:135px;left:240px;white-space:nowrap" class="ft03"><u>SECTION–II</u></div>
<div style="position:absolute;top:155px;left:20px;white-space:nowrap" class="ft04"><br/>Date:__ &#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;
&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;Signature of the Head of the Institution<br/>
Place:_<br/></div>
<div style="position:absolute;top:225px;left:240px;white-space:nowrap" class="ft03"><u>SECTION–III</u></div>

<div style="position:absolute;top:255px;left:20px;white-space:nowrap" class="ft04">I am willing to allow my son/daughter/ward name______________________to become a member of </div>
<div style="position:absolute;top:270px;left:20px;white-space:nowrap" class="ft04">the NCC cadets Welfare Society under the terms and the condition and rules into of the society. I
also <br/>approve of nomination made insection 1 (4).</div>
<div style="position:absolute;top:290px;left:20px;white-space:nowrap" class="ft04"><br/>Date:_<br/>Place:_&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;
&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;</div>
<div style="position:absolute;top:318px;left:402px;white-space:nowrap" class="ft04">(Full signature of the father/mother/Guardian<br>with complete address)</div>



<div style="position:absolute;top:370px;left:20px;white-space:nowrap" class="ft07"><b>&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;Witness&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;
&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;Witness<br/></b></div>
<div style="position:absolute;top:390px;left:20px;white-space:nowrap" class="ft04">1)_____________________&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;
&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;1)_____________________</div>
<div style="position:absolute;top:407px;left:20px;white-space:nowrap" class="ft06">&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;(Signature)&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;
&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;(Signature)<br/>
Fullname and address or office&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;
 Fullname and address of office<br/>&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;Seal of the witness&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;&#160;
  Seal of the witness<br/><br/>Note: The witness should be gazetted office Head of institution/Associate NCC office<br/>Sarpanch/Village Head<br/></div>
<div style="position:absolute;top:520px;left:240px;white-space:nowrap" class="ft03"><u>SECTION–IV</u></div>

<div style="position:absolute;top:545px;left:20px;white-space:nowrap" class="ft06">Date of despatch of the nomination from the Group HQ___<br/>Note:The nomination from will be printed on both sides of a single leaf.<br/><br/></div>
<div style="position:absolute;top:585px;left:240px;white-space:nowrap" class="ft03"><u>SECTION–V</u></div>

<div style="position:absolute;top:6050px;left:45px;white-space:nowrap" class="ft06">Received a sum of Rs.10/- (Rupees Ten only) as one time subscription and enrolment as a message</div>
<div style="position:absolute;top:625px;left:20px;white-space:nowrap" class="ft06">in the NCC Cadets Welfare Society during the cadet ship in the Junior/senior Division/Wing.</div>
<div style="position:absolute;top:645px;left:20px;white-space:nowrap" class="ft06"><br/>Date:_<br/>Place:_</div>
<div style="position:absolute;top:655px;left:335px;white-space:nowrap" class="ft00">__</div>
<div style="position:absolute;top:665px;left:335px;white-space:nowrap" class="ft06">(Signature of the OC Unit the office)<br/></div>

 <div class="page_break"></div>

<img style='object-fit: cover;width: 100%;' src="<?php echo asset(substr_replace($img['aadharimg'],'storage',0,6)) ?>" alt="not found">
<div class="page_break"></div>
<img style='object-fit: cover;width: 100%;' src="<?php echo asset(substr_replace($img['passbookimg'],'storage',0,6)) ?>" alt="not found">
<div class="page_break"></div>
<img style='object-fit: cover;width: 100%;' src="<?php echo asset(substr_replace($img['marksheet10'],'storage',0,6)) ?>" alt="not found">
<div class="page_break"></div>
<img style='object-fit: cover;width: 100%;' src="<?php echo asset(substr_replace($img['marksheet12'],'storage',0,6)) ?>" alt="not found">
<div class="page_break"></div>
<img style='object-fit: cover;width: 100%;'src="<?php echo asset(substr_replace($img['communityimg'],'storage',0,6)) ?>" alt="not found">
 <div><?php
/*

 echo $per['profilepic'].$per['regno']."<br>";

$newstring = substr_replace($per['profilepic'],'storage',0,6);

echo $newstring."<br>";

$newr = substr_replace($per['profilepic'],'storage',1,3);
echo $img['aadharimg'];
echo $newr;
<img src="<?php echo asset($newstring); ?>" alt="not found">
*/
 ?></div>


    </body>
    </html>