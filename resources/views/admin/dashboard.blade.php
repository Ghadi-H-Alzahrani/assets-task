@extends('layouts.admin')

@section('content')
<div class="px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-semibold text-gray-900 mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-500">Total Assets</p>
                        <p class="text-3xl font-semibold text-gray-900">{{ \App\Models\Asset::sum('total_quantity') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-500">Available Assets</p>
                        <p class="text-3xl font-semibold text-gray-900">{{ \App\Models\Asset::sum('available_quantity') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-500">Active Assignments</p>
                        <p class="text-3xl font-semibold text-gray-900">{{ \App\Models\Assignment::where('status', 'assigned')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection