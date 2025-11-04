<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-4xl font-bold mb-8 text-center">Tournament Divisions</h1>

        @foreach ($data as $division)
            <div class="mb-12 border-b border-gray-300 pb-6">
                <h2 class="text-3xl font-semibold mb-4 capitalize text-indigo-700">
                    {{ ucfirst($division['division']) }} Division
                </h2>

                @foreach ($division['genders'] as $genderGroup)
                    <div class="ml-4 mb-8">
                        <h3 class="text-2xl font-semibold mb-2 capitalize text-gray-800">
                            {{ ucfirst($genderGroup['gender']) }}
                        </h3>

                        @foreach ($genderGroup['weight_classes'] as $class)
                            <div class="ml-6 mt-3 bg-white p-5 rounded-2xl shadow-md border">
                                <h4 class="text-xl font-bold text-gray-900 mb-2">
                                    {{ $class['weight_class_name'] }}
                                    <span class="text-sm text-gray-500">
                                        ({{ $class['weight_range']['min'] }} – {{ $class['weight_range']['max'] }} lbs)
                                    </span>
                                </h4>

                                @foreach ($class['belt_groups'] as $beltGroup)
                                    <div class="ml-4 mt-3">
                                        <h5 class="text-lg font-semibold text-blue-600 mb-1">
                                            {{ $beltGroup['group_name'] }}
                                        </h5>
                                        <ul class="list-disc list-inside text-gray-700 space-y-1">
                                            @forelse ($beltGroup['competitors'] as $person)
                                                <li>
                                                    {{ $person->name }}
                                                    <span class="text-sm text-gray-500">
                                                        ({{ $person->belt->name ?? 'No Belt' }})
                                                    </span>
                                                </li>
                                            @empty
                                                <li class="text-gray-500 italic">No competitors</li>
                                            @endforelse
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</x-app-layout>
