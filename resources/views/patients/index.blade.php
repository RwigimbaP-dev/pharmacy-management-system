@extends('layouts.app')
@section('content')
<h1 class="font-display text-2xl font-semibold tracking-tight mb-6 text-[color:var(--color-ink-3)]">Patients</h1>

<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search patients by name..." class="field-input flex-1">
    <button class="capsule-btn-outline">Search</button>
</form>

<table class="w-full card overflow-hidden">
    <thead class="text-left text-sm">
        <tr>
            <th class="p-3">Name</th>
            <th class="p-3">Email</th>
            <th class="p-3">Gender</th>
            <th class="p-3">Blood Group</th>
            <th class="p-3"></th>
        </tr>
    </thead>
    <tbody>
        @forelse($patients as $patient)
        <tr class="border-t">
            <td class="p-3">{{ $patient->user->name }}</td>
            <td class="p-3">{{ $patient->user->email }}</td>
            <td class="p-3">{{ ucfirst($patient->gender ?? '-') }}</td>
            <td class="p-3">{{ $patient->blood_group ?? '-' }}</td>
            <td class="p-3"><a href="{{ route('patients.show', $patient) }}" class="font-semibold">View</a></td>
        </tr>
        @empty
        <tr><td colspan="5" class="p-3 text-[color:var(--color-muted)]">No patients found.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">{{ $patients->links() }}</div>
@endsection
