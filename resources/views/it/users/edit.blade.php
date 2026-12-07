@extends('layout.it')

@section('title', __('it.edit').' — '.$user->name)
@section('page-title', __('it.edit'))

@section('content')
<div class="mx-auto flex max-w-3xl flex-col gap-5">
    <div><h2 class="text-xl font-semibold">{{ __('it.edit') }}: {{ $user->name }}</h2></div>
    @include('it.users._form', ['action' => route('it.users.update', $user), 'method' => 'PUT', 'user' => $user])
</div>
@endsection
