@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance.css') }}">
@endsection

@section('content')
<div class="container">
  <div class="content">
    <div class="status-badge">勤務外</div>
    <div class="date">2023年6月1日(木)</div>
    <div class="clock">08:00</div>
    <button class="btn-attend" >出勤</button>
  </div>
</div>
@endsection