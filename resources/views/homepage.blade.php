@extends('Layouts.master')
@section('pagetitle', 'Homepage')

@section('content')
<div class="container mt-4">
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 ">
        @foreach($trains as $train)
        <div class="col mb-4">
            <x-train-card :train="$train" />
        </div>
        @endforeach
    </div>
</div>
@endsection