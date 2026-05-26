@props(['title' => 'Dashboard'])

@extends('layouts.app', ['title' => $title])

@section('content')
    {{ $slot }}
@endsection
