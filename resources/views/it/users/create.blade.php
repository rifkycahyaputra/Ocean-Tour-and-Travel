@extends('layout.it')

@section('title', __('it.create_account'))
@section('page-title', __('it.create_account'))

@section('content')
<div class="mx-auto flex max-w-3xl flex-col gap-5">
    <div><h2 class="text-xl font-semibold">{{ __('it.create_account') }}</h2></div>
    @include('it.users._form', ['action' => route('it.users.store'), 'method' => 'POST', 'user' => null, 'currentITId' => 0, 'totalITAccounts' => 0])
</div>
@endsection
