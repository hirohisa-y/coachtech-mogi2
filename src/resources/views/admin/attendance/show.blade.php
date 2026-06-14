@extends('layouts.admin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance-detail.css') }}">
@endsection

@section('content')
<div class="container">
<h1 class="section-title">勤怠詳細</h1>

    <div class="card">
      <!-- 名前 -->
      <div class="row">
        <div class="row-label">名前</div>
        <div class="row-value">西　倫奈</div>
      </div>

      <!-- 日付 -->
      <div class="row">
        <div class="row-label">日付</div>
        <div class="row-value">
          <div class="date-value">
            <span class="date-part">2023年</span>
            <span class="date-part">6月1日</span>
          </div>
        </div>
      </div>

      <!-- 出勤・退勤 -->
      <div class="row">
        <div class="row-label">出勤・退勤</div>
        <div class="row-value">
          <div class="time-range">
            <input type="text" class="time-input" value="09:00">
            <span class="tilde">〜</span>
            <input type="text" class="time-input" value="18:00">
          </div>
        </div>
      </div>

      <!-- 休憩 -->
      <div class="row">
        <div class="row-label">休憩</div>
        <div class="row-value">
          <div class="time-range">
            <input type="text" class="time-input" value="12:00">
            <span class="tilde">〜</span>
            <input type="text" class="time-input" value="13:00">
          </div>
        </div>
      </div>

      <!-- 休憩2 -->
      <div class="row">
        <div class="row-label">休憩2</div>
        <div class="row-value">
          <div class="time-range">
            <input type="text" class="time-input empty">
            <span class="tilde">〜</span>
            <input type="text" class="time-input empty">
          </div>
        </div>
      </div>

      <!-- 備考 -->
      <div class="row">
        <div class="row-label">備考</div>
        <div class="row-value">
          <textarea class="note-textarea">電車遅延のため</textarea>
        </div>
      </div>
    </div>

    <div class="footer">
      <button class="btn-modify">修正</button>
    </div>

</div>
@endsection