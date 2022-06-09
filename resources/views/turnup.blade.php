@extends('layouts.app')

@section('content')


<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Attendance</div>

                <div class="card-body">
                <script src = "<?php echo asset('js/jquery-3.6.0.js')?>"></script>
                <img id="plus" src="<?php echo asset('png/addbutton.png')?>" height=50px width=50px>

                <script>
                var count = 0;

                function setColor(id) {
                    var property = document.getElementById(id);
                    if (count == 0) {
                        property.src = "<?php echo asset('png/addbutton2.png')?>";
                        count = 1;
                    } else {
                        property.src = "<?php echo asset('png/addbutton.png')?>";
                        count=0
                    }
                }

                var count2=0;
                function setColor_eye(id) {
                    var property = document.getElementById(id);
                    if (count2 == 0) {
                        property.src = "<?php echo asset('png/viewbutton2.png')?>";
                        count2 = 1;
                    } else {
                        property.src = "<?php echo asset('png/viewbutton.png')?>";
                        count2=0
                    }
                }
                </script>
                <br><br>

                <form method="post" action="attendance" >
                <select name="group_name" style="display:none;" class="slider" onchange='if(this.value != 0) { this.form.submit(); }'>
                <option value="CGEMPTY">Choose group name:</option>
                <?php foreach($groupdata as $iter)
                {
                ?>
                <option value="<?php echo $iter->group_name?>"><?php echo $iter->group_name?></option>

                <?php
                }
                ?>
              </select>
                </form>

                <!--
                <label style="display:none;" class="slider" for="cars">Choose a car:</label>
                <select style="display:none;" class="slider">
                  <option value="volvo">Volvo</option>
                  <option value="saab">Saab</option>
                  <option value="opel">Opel</option>
                  <option value="audi">Audi</option>
                </select>
              -->
                <script>
                $(document).ready(function(){
                  $("#plus").click(function(){
                    id='plus'
                    setColor(id);
                    $(".slider"). slideToggle()("slow");
                  });
                  $("#view").click(function(){
                    id='view'
                    setColor_eye(id);
                    $(".slider2"). slideToggle()("slow");
                  });
                });

                </script>
                </div>
                <div class='card-body'>


                  <img id="view" src="<?php echo asset('png/viewbutton.png')?>" height=70px width=60px>
                  <form method="post" action="" >
                  <select name="group_name" style="display:none;" class="slider2" onchange='if(this.value != 0) { this.form.submit(); }'>
                  <option value="CGEMPTY">Choose group name:</option>
                  <?php foreach($groupdata as $iter)
                  {
                  ?>
                  <option value="<?php echo $iter->group_name?>"><?php echo $iter->group_name?></option>

                  <?php
                  }
                  ?>
                </select>
                  </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection