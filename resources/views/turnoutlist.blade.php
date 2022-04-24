@extends('layouts.app')

@section('content')


<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Attendance</div>

                <div class="card-body">
                  <input name="action" onclick="history.back()" type="submit" value="Cancel"/>
                  <br><br>
                <form method="post" action="turnoutentry">
                <input type='date' name='date' >
                <br><br>
                <table style="width:100%; border: 1px solid black; ">
                <?php

                $s=unserialize($groupstring);

                foreach($s as $w)
                {?>
                  <tr style="border: 1px solid black;" >
                    <td style="border: 1px solid black;"><?php echo $w; ?></td>

                    <td >
                      <label for="0">present</label>
                      <input type="radio" value="0" name=<?php echo $w; ?>>
                    </td>

                    <td style="border: 1px solid black;">
                      <label for="1">absent</label>
                      <input type="radio"value="1" name=<?php echo $w; ?>>
                    </td>

                  </tr>
                  <?php
                }
                ?>
                </table>
                <br>
                <input type="hidden" name="group_name" value="<?php echo $group_name?>">
                <input type="submit">
              </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection