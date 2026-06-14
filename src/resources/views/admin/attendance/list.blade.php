@extends('layouts.admin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance-list.css') }}">
@endsection

@section('content')
<div class="container">
  <h1 class="page-title">2023年6月1日の勤怠</h1>

  <div class="month-nav">
    <button><span class="arrow">←</span> 前月</button>
    <div class="month-display">
      <img class="icon" src="{{ asset('img/calender.png') }}"></img>
      <span>2023/06/01</span>
    </div>
    <button>翌月 <span class="arrow">→</span></button>
  </div>

  <div class="table-card">
      <table>
        <thead>
          <tr>
            <th>日付</th>
            <th>出勤</th>
            <th>退勤</th>
            <th>休憩</th>
            <th>合計</th>
            <th>詳細</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>06/01(木)</td>
            <td>09:00</td><td>18:00</td><td>1:00</td><td>8:00</td>
            <td><button class="btn-detail">詳細</button></td>
          </tr>
          <tr>
            <td>06/02(金)</td>
            <td>09:00</td><td>18:00</td><td>1:00</td><td>8:00</td>
            <td><button class="btn-detail">詳細</button></td>
          </tr>
        </tbody>
      </table>
  </div>
</div>
@endsection