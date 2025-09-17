@extends('Layouts.master')
@section('pagetitle', 'Homepage')

@section('content')
<div class="container mt-4">
    <div class="row">
        @foreach($trains as $train)
        <div class="col-md-4 mb-4">
            <x-train-card :train="$train" />
        </div>
        @endforeach
    </div>
</div>
@endsection