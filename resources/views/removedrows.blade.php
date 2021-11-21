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
                  foreach($okay as $ok)
                  {
                    echo "<li>".$ok."</li>";
                    //Personal_detail::where('regno', $ok)->delete();
                  }
                  echo "</lu>";
                  echo "Successfully deleted selected records!";
                  ?>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection