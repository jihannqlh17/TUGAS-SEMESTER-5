@extends('layout.main')

@section('title', 'Our Team')

@section('content')
    <h2>Meet Our Team</h2>
    <div class="row mt-4">
        <div class="col-md-3 text-center">
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-2" alt="Team 1">
            <h5>Jihan Aqilah</h5>
            <p>Project Leader</p>
        </div>
        <div class="col-md-3 text-center">
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-2" alt="Team 2">
            <h5>Dalila Tazkia</h5>
            <p>Backend Developer</p>
        </div>
        <div class="col-md-3 text-center">
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-2" alt="Team 3">
            <h5>Asri Sabilla Putri</h5>
            <p>Frontend Developer</p>
        </div>
        <div class="col-md-3 text-center">
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-2" alt="Team 4">
            <h5>Muhammad Aqil Salim</h5>
            <p>UI/UX Designer</p>
        </div>
    </div>
@endsection
