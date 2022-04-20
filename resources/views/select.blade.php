@extends('layouts.app')

@section('content')


<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    <a href='filldetails'><button>Fill basic details</button></a>
                    <br><br><br>
                    <a href='registers/'><button>Enrollment</button></a>
                    <br><br><br>
                    <a href='parade'><button>Parade</button></a>
                    <br><br><br>
                    <a href='activities'><button>Activites</button></a>
                    <br><br><br>
                    <a href='camp'><button>Camp</button></a>
                    <br><br><br>
                    <a href='scholarship'><button>Scholarship</button></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection