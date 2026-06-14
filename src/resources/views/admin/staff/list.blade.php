@extends('layouts.admin')

@section('css')
<link rel="stylesheet" href="{{ asset('css/staff-list.css') }}">
@endsection

@section('content')
<div class="container">
<h1 class="page-title">スタッフ一覧</h1>
<div class="table-wrapper">
  <table>
    <thead>
      <tr>
        <th>名前</th>
        <th>メールアドレス</th>
        <th>月次勤怠</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="name">西 伶奈</td>
        <td class="email">reina.n@coachtech.com</td>
        <td><button class="btn-detail">詳細</button></td>
      </tr>
    </tbody>
  </table>
</div>
</div>
@endsection