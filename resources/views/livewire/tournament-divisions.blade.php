<div x-data="{ openFilters: false }" class="max-w-7xl mx-auto p-6">
    <h1 class="text-4xl font-bold text-center mb-8">Tournament Divisions</h1>

    <!-- Filters -->
    <div class="mb-6 flex flex-wrap items-center justify-center gap-4">
        <!-- Division -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Division</label>
            <select wire:model="division"
                class="border-gray-300 rounded-lg shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                @foreach ($divisions as $div)
                    <option value="{{ $div }}">{{ ucfirst($div) }}</option>
                @endforeach
            </select>
        </div>

        <!-- Gender -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Gender</label>
            <select wire:model="gender"
                class="border-gray-300 rounded-lg shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                @foreach ($genders as $g)
                    <option value="{{ $g }}">{{ ucfirst($g) }}</option>
                @endforeach
            </select>
        </div>

        <!-- Belt Group -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Belt Group</label>
            <select wire:model="beltGroup"
                class="border-gray-300 rounded-lg shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                @foreach ($beltGroups as $group)
                    <option value="{{ $group }}">{{ ucfirst($group) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Loading Indicator -->
    <div wire:loading.flex class="justify-center text-gray-600">
        <span class="animate-pulse">Loading divisions...</span>
    </div>

    <!-- Divisions Display -->
    <div wire:loading.remove>
        @foreach ($data as $class)
            <!-- AlpineJS wrapper per weight class -->
            <div x-data="{ open: true }" class="mb-6 border border-gray-200 rounded-2xl shadow-sm">
                <!-- Header -->
                <button @click="open = !open"
                    class="w-full flex justify-between items-center bg-blue-100 px-5 py-3 rounded-t-2xl hover:bg-gray-200 focus:outline-none">
                    <span class="text-xl font-bold text-gray-800">
                        {{ $class['weight_class_name'] }}
                        <span class="text-sm text-gray-600">
                            ({{ $class['weight_range']['min'] }} – {{ $class['weight_range']['max'] }} lbs)
                        </span>
                    </span>
                    <svg x-bind:class="{ 'rotate-180': open }"
                        class="w-5 h-5 text-gray-600 transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Collapsible Content -->
                <div x-show="open" x-transition class="p-5 bg-white">
                    @foreach ($class['belt_groups'] as $beltGroup)
                        <div class="ml-4 mt-2">
                            <h4 class="text-lg font-semibold text-indigo-600 mb-1">
                                {{ $beltGroup['group_name'] }}
                            </h4>
                            <ul class="list-disc list-inside text-gray-700 space-y-1">
                                @forelse ($beltGroup['competitors'] as $person)
                                    <li>
                                        {{ $person->name }}
                                        <span class="text-sm text-gray-500">
                                            ({{ $person->belt->name ?? 'No Belt' }})
                                        </span>
                                    </li>
                                @empty
                                    <li class="text-gray-500 italic">No competitors in this group</li>
                                @endforelse
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
