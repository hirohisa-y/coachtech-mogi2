@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/stamp-list.css') }}">
@endsection

@section('content')
<div class="container">
  <h1 class="page-title">申請一覧</h1>
  <div class="tab-wrap">
  <nav class="tab-nav" role="tablist">
    <span class="tab active">承認待ち</span>
    <span class="tab" role="tab" aria-selected="false" tabindex="0">承認済み</span>
  </nav>
</div>
  <div class="table-card">
      <table>
        <thead>
          <tr>
            <th>状態</th>
            <th>名前</th>
            <th>対象日時</th>
            <th>申請理由</th>
            <th>申請日時</th>
            <th>詳細</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>承認待ち</td>
            <td>西玲奈</td>
            <td>2023/06/01</td>
            <td>遅延のため</td>
            <td>2023/06/02</td>
            <td><button class="btn-detail">詳細</button></td>
          </tr>
        </tbody>
      </table>
  </div>
</div>
@endsection