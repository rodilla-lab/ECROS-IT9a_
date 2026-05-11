@extends('layouts.app')

@section('title', 'Search Results | ECROS')

@section('content')
<div style="display: grid; gap: 32px;">
    <header>
        <span class="eyebrow">Search Intelligence</span>
        <h2>Results for "{{ $q }}"</h2>
    </header>

    @if($vehicles->isEmpty() && $customers->isEmpty() && $bookings->isEmpty())
        <div class="panel" style="padding: 60px; text-align: center;">
            <p style="color: var(--muted);">No matching records found for your search.</p>
            <a href="{{ route('dashboard') }}" class="text-link">Return to Dashboard</a>
        </div>
    @else
        <div style="display: grid; gap: 24px;">
            @if($vehicles->count() > 0)
                <section class="panel">
                    <h3 style="margin-bottom: 16px; font-size: 1rem;">Vehicles ({{ $vehicles->count() }})</h3>
                    @foreach($vehicles as $vehicle)
                        <a href="{{ route('fleet.show', $vehicle) }}" class="list-card" style="text-decoration: none; display: flex; justify-content: space-between; padding: 16px; border-bottom: 1px solid var(--line);">
                            <strong>{{ $vehicle->name }}</strong>
                            <span style="color: var(--muted);">{{ $vehicle->plate_number }}</span>
                        </a>
                    @endforeach
                </section>
            @endif

            @if($customers->count() > 0)
                <section class="panel">
                    <h3 style="margin-bottom: 16px; font-size: 1rem;">Customers ({{ $customers->count() }})</h3>
                    @foreach($customers as $customer)
                        <div class="list-card" style="display: flex; justify-content: space-between; padding: 16px; border-bottom: 1px solid var(--line);">
                            <strong>{{ $customer->name }}</strong>
                            <span style="color: var(--muted);">{{ $customer->email }}</span>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>
    @endif
</div>
@endsection