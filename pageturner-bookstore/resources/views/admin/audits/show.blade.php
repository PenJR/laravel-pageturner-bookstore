@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('admin.audits.index') }}" class="text-blue-600 hover:text-blue-800">&larr; Back to Audit Logs</a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-3xl font-bold mb-6">Audit Log Details</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h2 class="text-lg font-semibold mb-2">Basic Information</h2>
                <dl class="space-y-2">
                    <div>
                        <dt class="font-medium text-gray-700">ID:</dt>
                        <dd>{{ $audit->id }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-700">Model:</dt>
                        <dd>{{ $audit->auditable_type }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-700">Event:</dt>
                        <dd>{{ $audit->event }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-700">User:</dt>
                        <dd>{{ $audit->user_id ? 'User ' . $audit->user_id : 'System' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-700">IP Address:</dt>
                        <dd>{{ $audit->ip_address }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-700">User Agent:</dt>
                        <dd>{{ $audit->user_agent }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-700">Created At:</dt>
                        <dd>{{ $audit->created_at->format('Y-m-d H:i:s') }}</dd>
                    </div>
                </dl>
            </div>

            <div>
                <h2 class="text-lg font-semibold mb-2">Changes</h2>
                @if($audit->old_values || $audit->new_values)
                    <div class="space-y-4">
                        @if($audit->old_values)
                            <div>
                                <h3 class="font-medium text-red-700">Old Values:</h3>
                                <pre class="bg-red-50 p-3 rounded text-sm overflow-x-auto">{{ json_encode($audit->old_values, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        @endif
                        @if($audit->new_values)
                            <div>
                                <h3 class="font-medium text-green-700">New Values:</h3>
                                <pre class="bg-green-50 p-3 rounded text-sm overflow-x-auto">{{ json_encode($audit->new_values, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-gray-500">No changes recorded.</p>
                @endif
            </div>
        </div>

        <!-- Diff View -->
        @if($audit->old_values && $audit->new_values)
            <div>
                <h2 class="text-lg font-semibold mb-4">Diff View</h2>
                <div class="bg-gray-50 p-4 rounded">
                    @php
                        $diff = [];
                        foreach ($audit->new_values as $key => $newValue) {
                            $oldValue = $audit->old_values[$key] ?? null;
                            if ($oldValue !== $newValue) {
                                $diff[$key] = ['old' => $oldValue, 'new' => $newValue];
                            }
                        }
                    @endphp

                    @if(count($diff) > 0)
                        <div class="space-y-2">
                            @foreach($diff as $field => $values)
                                <div class="flex items-start space-x-4">
                                    <span class="font-medium text-gray-700 min-w-0 flex-shrink-0">{{ $field }}:</span>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-red-600 line-through">{{ is_array($values['old']) ? json_encode($values['old']) : $values['old'] }}</div>
                                        <div class="text-green-600">{{ is_array($values['new']) ? json_encode($values['new']) : $values['new'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No differences found.</p>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection