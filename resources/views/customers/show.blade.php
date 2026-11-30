@extends('layouts.app')
@section('title', 'Customer Details')
@section('content')
    <div class="page-heading directory-heading">
        <div><a class="back-link" href="{{ route('customers.index') }}">&larr; Customer accounts</a><p class="eyebrow">CUSTOMER PROFILE</p><h1>{{ $customer->name }}</h1><p class="lead">A single view of this customer's account details.</p></div>
        <div class="heading-actions"><a class="button" href="{{ route('customers.edit', $customer) }}">Edit customer</a></div>
    </div>
    <section class="detail-grid" aria-label="Customer details">
        <div class="detail-card"><span class="card-index">ACCOUNT ID</span><strong>{{ $customer->account_code }}</strong><span class="badge {{ $customer->status === 'Active' ? 'badge-active' : 'badge-inactive' }}"><span aria-hidden="true">&bull;</span> {{ $customer->status }}</span></div>
        <div class="detail-card"><span class="card-index">CONTACT</span><strong>{{ $customer->email }}</strong><span>{{ $customer->phone ?: 'No phone number saved' }}</span></div>
        <div class="detail-card"><span class="card-index">ADDRESS</span><strong>{{ $customer->address ?: 'No address saved' }}</strong><span>Customer account record</span></div>
    </section>
@endsection
