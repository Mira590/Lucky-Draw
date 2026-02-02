@extends('layouts.app')

@section('content')
<div class="card p-4 mb-4">
    <h4>Create Month</h4>
    <form method="POST" action="/months">
        @csrf
        <div class="row">
            <div class="col">
                <input type="number" name="month" class="form-control" placeholder="Month (1-12)">
            </div>
            <div class="col">
                <input type="number" name="year" class="form-control" placeholder="Year">
            </div>
            <div class="col">
                <button class="btn btn-primary">Create</button>
            </div>
        </div>
    </form>
</div>

<div class="card p-4">
    <h4>Months</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Month</th>
                <th>Manage</th>
                <th>Export Reports</th>
            </tr>
        </thead>
        <tbody>
        @foreach($months as $month)
        <tr>
            <td>{{ $month->name }}</td>
            <td>
                <a href="/months/{{ $month->id }}" class="btn btn-sm btn-success">Manage</a>
            </td>
            <td>
                <a href="{{ route('participants.export', $month->id) }}" class="btn btn-sm btn-primary">Participants Excel</a>
                <a href="{{ route('winners.export', $month->id) }}" class="btn btn-sm btn-success">Winners Excel</a>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
