@extends('layouts.admin')

@section('title', 'Главная — Kinotower')

@section('content')
<section class="card">
    <h1>Панель управления</h1>
    <p>Вы вошли как {{ auth('admin')->user()->name }}.</p>
    <p>Выберите нужный раздел в меню выше.</p>
</section>
@endsection