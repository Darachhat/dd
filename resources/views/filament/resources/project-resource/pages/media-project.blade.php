<x-filament-panels::page>
    {{-- Project Information Card --}}
    <div class="mb-6">
        <x-filament::section>
            <x-slot name="heading">
                Project Information
            </x-slot>

            <x-slot name="description">
                {{ $this->record->description }}
            </x-slot>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Category</div>
                    <div class="text-lg font-semibold">{{ $this->record->category->value }}</div>
                </div>

                @if($this->record->subcategory)
                    <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Subcategory</div>
                        <div class="text-lg font-semibold">{{ $this->record->subcategory->value }}</div>
                    </div>
                @endif

                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Featured</div>
                    <div class="text-lg font-semibold">
                        @if($this->record->is_featured)
                            <span class="text-green-600">Yes</span>
                        @else
                            <span class="text-gray-600">No</span>
                        @endif
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Created</div>
                    <div class="text-lg font-semibold">{{ $this->record->created_at->format('M j, Y') }}</div>
                </div>
            </div>
        </x-filament::section>
    </div>

    {{-- Media Statistics --}}
    <div class="mb-6">
        <x-filament::section>
            <x-slot name="heading">
                Media Statistics
            </x-slot>

            @php
                $stats = $this->getProjectStats();
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                    <div class="flex items-center">
                        <x-heroicon-o-photo class="w-6 h-6 text-blue-600 mr-2"/>
                        <div>
                            <div class="text-sm font-medium text-blue-600 dark:text-blue-400">Images</div>
                            <div class="text-2xl font-bold text-blue-900 dark:text-blue-100">{{ $stats['total_images'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg">
                    <div class="flex items-center">
                        <x-heroicon-o-video-camera class="w-6 h-6 text-purple-600 mr-2"/>
                        <div>
                            <div class="text-sm font-medium text-purple-600 dark:text-purple-400">Videos</div>
                            <div class="text-2xl font-bold text-purple-900 dark:text-purple-100">{{ $stats['total_videos'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                    <div class="flex items-center">
                        <x-heroicon-o-archive-box class="w-6 h-6 text-green-600 mr-2"/>
                        <div>
                            <div class="text-sm font-medium text-green-600 dark:text-green-400">Total Size</div>
                            <div class="text-2xl font-bold text-green-900 dark:text-green-100">{{ $stats['total_size'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="bg-orange-50 dark:bg-orange-900/20 p-4 rounded-lg">
                    <div class="flex items-center">
                        <x-heroicon-o-clock class="w-6 h-6 text-orange-600 mr-2"/>
                        <div>
                            <div class="text-sm font-medium text-orange-600 dark:text-orange-400">Latest Upload</div>
                            <div class="text-sm font-bold text-orange-900 dark:text-orange-100">
                                {{ $stats['latest_upload'] ?? 'No uploads yet' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </x-filament::section>
    </div>

    {{-- Upload Form --}}
    <div class="mb-6">
        <form wire:submit="create">


            <div class="mt-6">
                <x-filament::button type="submit" size="lg">
                    <x-heroicon-o-cloud-arrow-up class="w-5 h-5 mr-2"/>
                    Upload Files
                </x-filament::button>
            </div>
        </form>
    </div>

    {{-- Media Files Table --}}
    <div>
        <x-filament::section>
            <x-slot name="heading">
                Uploaded Media Files
            </x-slot>

            <x-slot name="description">
                Manage all media files associated with this project
            </x-slot>

            {{ $this->table }}
        </x-filament::section>
    </div>
</x-filament-panels::page>
