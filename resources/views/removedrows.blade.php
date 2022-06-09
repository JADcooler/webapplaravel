@extends('layouts.app')

@section('content')


<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                  <?php
                  echo "<lu>";


                  echo "<form action='eliminationreason' method='post'>";
                  foreach($okay as $ok)
                  {
                    echo "<li>".$ok."</li>";
                    echo '<input type="hidden" name="regnos[]" value="'. $ok. '">';
                    //Personal_detail::where('regno', $ok)->delete();
                  }
                  echo "</lu>";
                  echo "Successfully deleted selected records!";
                  echo "<br><br><br>";
                  echo "<br>

                  <label for='reason'>Enter reason for deletion </label>
                  <br>
                  <textarea rows=5 cols= 90 id='reason' style='resize:none;' name='reason'></textarea>
                  <br><br>
                  <label for='dis'>Discharged</label>
                  <input type='radio' id='dis' name='dropdischarge' value='discharged'>
                  &nbsp;&nbsp;&nbsp;
                  <label for='drop'>Dropped</label>
                  <input type='radio' id='drop' name='dropdischarge' value='drop'>
                  <br><br>
                  <button style='padding:10' onclick='submit'>submit</button>
                  </form>
                  ";

                  ?>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection