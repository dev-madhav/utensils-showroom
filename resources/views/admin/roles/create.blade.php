@extends('layouts.admin')
@section('title', ucfirst(basename(str_replace('/', ' ', '__VIEW__'))))
@section('page-title', ucfirst(basename(str_replace('/', ' ', '__VIEW__'))))
@section('content')
@include('partials._alerts')
<div class="card border-0 shadow-sm">
    <div class="card-body text-center py-5">
        <i class="bi bi-tools fs-1 text-muted d-block mb-3"></i>
        <h5 class="text-muted">This view is ready for implementation.</h5>
        <p class="text-muted">Extend this template following the same patterns used in sales/purchases views.</p>
        <a href="javascript:history.back()" class="btn btn-outline-secondary mt-2">Go Back</a>
    </div>
</div>
@endsection
