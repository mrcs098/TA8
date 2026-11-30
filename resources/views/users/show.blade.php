@extends('layouts.app')
@section('title', 'User Details')
@section('content')
    <div class="page-heading directory-heading">
        <div><a class="back-link" href="{{ route('users.index') }}">&larr; User accounts</a><p class="eyebrow">TEAM PROFILE</p><h1>{{ $user->name }}</h1><p class="lead">A single view of this staff account and its access role.</p></div>
        <div class="heading-actions"><a class="button" href="{{ route('users.edit', $user) }}">Edit user</a></div>
    </div>
    <section class="detail-grid" aria-label="User details">
        <div class="detail-card"><img class="detail-avatar" src="{{ $user->avatar_url }}" alt="Profile picture for {{ $user->name }}" width="80" height="80"><span class="card-index">ACCOUNT ID</span><strong>{{ $user->account_code }}</strong></div>
        <div class="detail-card"><span class="card-index">LOGIN</span><strong>{{ $user->email }}</strong><span>{{ '@'.$user->username }}</span></div>
        <div class="detail-card"><span class="card-index">ACCESS</span><strong>{{ $user->role }}</strong><span class="badge {{ $user->status === 'Active' ? 'badge-active' : 'badge-inactive' }}"><span aria-hidden="true">&bull;</span> {{ $user->status }}</span></div>
    </section>
@endsection
