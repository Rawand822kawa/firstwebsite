@extends('layout.default')
  

  <h1>Welcome to my first Laravel website!</h1>
@section('header')
  <h2>this is the header</h2>

@endsection

@section('content')
<form action="{{ route('submit') }}" method="post">
  @csrf
  <input type="text" name="name" placeholder="Enter your name" required>
  <input type="email" name="email" placeholder="Enter your email" required>
  <button type="submit">Submit</button>
@endsection

@section('footer')
  <footer>this is the footer</footer>
@endsection


