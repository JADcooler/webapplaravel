@extends('layouts.app')

@section('content')


<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    <a href='elimination'><button>Record deletion</button></a>
                </div>
                <div class="card-body">
                    <a href='campselection'><button>Camp selection</button></a>
                </div>
                <div class="card-body">
                    <a href='attendance'><button>Attendance</button></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection