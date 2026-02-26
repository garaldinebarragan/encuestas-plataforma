@extends('layout.app')

@section('title', 'Inicio')

@section('content')
    @include('sections.dashboard')
    @include('sections.encuestas')
    @include('sections.examenes')
    @include('sections.usuarios')
    @include('sections.reportes')
    @include('sections.configuracion')
    @include('sections.permisos')
@endsection
