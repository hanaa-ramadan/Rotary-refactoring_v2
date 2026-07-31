<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    @php
        $charts = $getToothMaps();
        $defaultD = $getDefaultDentition();
        $statusColors = [
            'present'   => ['root' => 'fill-slate-50 dark:fill-slate-900 stroke-slate-300 dark:stroke-slate-700', 'crown' => 'fill-slate-100 dark:fill-slate-800 stroke-slate-400 dark:stroke-slate-600 [stroke-width:1.2px]'],
            'caries'    => ['root' => 'fill-red-50 dark:fill-red-950/20 stroke-red-400 dark:stroke-red-600', 'crown' => 'fill-red-100 dark:fill-red-900/40 stroke-red-500 dark:stroke-red-400 [stroke-width:2px]'],
            'restored'  => ['root' => 'fill-emerald-50 dark:fill-emerald-950/20 stroke-emerald-400 dark:stroke-emerald-600', 'crown' => 'fill-emerald-100 dark:fill-emerald-900/40 stroke-emerald-500 dark:stroke-emerald-400 [stroke-width:2px]'],
            'missing'   => null,
            'extracted' => null,
        ];

        $getMorphology = function(int $code): string {
            $molars    = [1,2,3,14,15,16,17,18,19,30,31,32];
            $premolars = [4,5,12,13,20,21,28,29];
            $canines   = [6,11,22,27];
            if (in_array($code, $molars))    return 'molar';
            if (in_array($code, $premolars)) return 'premolar';
            if (in_array($code, $canines))   return 'canine';
            return 'incisor';
        };

        $rootPaths = [
            'maxilla' => [
                'molar'    => 'M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z',
                'premolar' => 'M 13,45 C 11,30 14,18 16,14 C 18,14 21,25 21,30 C 22,22 25,18 26,18 C 27,18 29,32 27,45 Z',
                'canine'   => 'M 14,45 C 13,32 17,12 20,6 C 23,12 27,32 26,45 Z',
                'incisor'  => 'M 14,45 C 14,35 17,20 20,12 C 23,20 26,35 26,45 Z',
            ],
            'mandible' => [
                'molar'    => 'M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z',
                'premolar' => 'M 13,35 C 12,45 15,62 20,68 C 25,62 28,45 27,35 Z',
                'canine'   => 'M 14,35 C 13,48 17,68 20,76 C 23,68 27,48 26,35 Z',
                'incisor'  => 'M 15,35 C 14,45 17,58 20,66 C 23,58 26,45 25,35 Z',
            ],
        ];

        $crownPaths = [
            'maxilla' => [
                'molar'    => 'M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z',
                'premolar' => 'M 12,44 C 12,46 11,50 11,53 C 11,57 14,65 17,66 C 18,66 19,64 20,64 C 21,64 22,66 23,66 C 26,65 29,57 29,53 C 29,50 28,46 28,44 Z',
                'canine'   => 'M 13,44 C 13,47 12,52 14,58 C 15,61 17,65 20,67 C 23,65 25,61 26,58 C 28,52 27,47 27,44 Z',
                'incisor'  => 'M 13,44 C 13,47 12,52 13,58 C 14,62 17,64 20,64 C 23,64 26,62 27,58 C 28,52 27,47 27,44 Z',
            ],
            'mandible' => [
                'molar'    => 'M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z',
                'premolar' => 'M 12,36 C 12,34 11,30 11,27 C 11,23 14,15 17,14 C 18,14 19,16 20,16 C 21,16 22,14 23,14 C 26,15 29,23 29,27 C 29,30 28,34 28,36 Z',
                'canine'   => 'M 13,36 C 13,33 12,28 14,22 C 15,19 17,15 20,13 C 23,15 25,19 26,22 C 28,28 27,33 27,36 Z',
                'incisor'  => 'M 13,36 C 13,33 12,28 13,22 C 14,18 17,16 20,16 C 23,16 26,18 27,22 C 28,28 27,33 27,36 Z',
            ],
        ];
    @endphp

    <div
        x-data="{
            state: $wire.$entangle(@js($getStatePath())),
            dentition: @js($defaultD),
        }"
        class="space-y-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4"
        {{ $getExtraAttributeBag() }}
    >
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="inline-flex items-center rounded-full bg-slate-100 dark:bg-slate-800 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                {{ $getDisplaySystem() }}
            </span>
            <div class="flex flex-wrap gap-2">
                @foreach ($charts as $dentition => $chart)
                    <button
                        type="button"
                        x-on:click="dentition = '{{ $dentition }}'"
                        x-bind:class="dentition === '{{ $dentition }}'
                            ? 'bg-amber-500 text-white'
                            : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
                        class="rounded-full px-3 py-1 text-sm font-medium transition"
                    >
                        {{ $dentition === 'permanent' ? __('dental.permanent') : __('dental.primary_dentition') }}
                    </button>
                @endforeach
            </div>
        </div>

        @foreach ($charts as $dentition => $chart)
            <div x-show="dentition === '{{ $dentition }}'" x-cloak>
                <div class="flex items-end justify-center gap-0.5 overflow-x-auto pb-1">
                    @foreach ($chart['maxilla'] as $tooth)
                        @php
                            $code      = $tooth['internal_code'];
                            $morph     = $getMorphology($code);
                            $jaw       = 'maxilla';
                            $rootPath  = $rootPaths[$jaw][$morph];
                            $crownPath = $crownPaths[$jaw][$morph];
                            $disabled  = $tooth['disabled'];
                            $status    = $tooth['status'];
                            $isSelected = state === $tooth['id'];
                            $colors    = $disabled ? null : ($statusColors[$status] ?? $statusColors['present']);
                        @endphp

                        <div
                            x-on:click="{{ $disabled ? '' : 'state = ' . $tooth['id'] . '; $dispatch(\\'tooth-clicked\\', ' . $tooth['id'] . ')' }}"
                            x-bind:class="state === {{ $tooth['id'] }}
                                ? 'bg-blue-50 dark:bg-blue-950/30 ring-1 ring-blue-400 dark:ring-blue-800'
                                : '{{ $disabled ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-50 dark:hover:bg-slate-800 cursor-pointer' }}'"
                            class="group flex flex-col items-center rounded-lg p-0.5 transition-all"
                            title="{{ $tooth['primary'] }}{{ $tooth['secondary'] ? ' | '.$tooth['secondary'] : '' }}"
                        >
                            <span
                                x-bind:class="state === {{ $tooth['id'] }} ? 'text-blue-600 dark:text-blue-400 font-semibold' : 'text-slate-400 dark:text-slate-500'"
                                class="mb-0.5 select-none text-[9px] font-medium leading-none"
                            >{{ $tooth['primary'] }}</span>

                            <svg viewBox="0 0 40 85" class="h-14 w-7 transition-transform group-hover:scale-105">
                                @if ($disabled)
                                    <path d="{{ $rootPath }}" fill="none" class="stroke-slate-300 dark:stroke-slate-700" stroke-width="1" stroke-dasharray="2,2" opacity="0.4"/>
                                    <path d="{{ $crownPath }}" fill="none" class="stroke-slate-300 dark:stroke-slate-700" stroke-width="1" stroke-dasharray="2,2" opacity="0.4"/>
                                    <line x1="13" y1="46" x2="27" y2="66" class="stroke-slate-400 dark:stroke-slate-600" stroke-width="1.5" opacity="0.5"/>
                                    <line x1="27" y1="46" x2="13" y2="66" class="stroke-slate-400 dark:stroke-slate-600" stroke-width="1.5" opacity="0.5"/>
                                @elseif ($isSelected)
                                    <path
                                        d="{{ $rootPath }}"
                                        class="fill-blue-50 dark:fill-blue-950/20 stroke-blue-500 dark:stroke-blue-400"
                                        stroke-width="1"
                                        opacity="0.75"
                                    />
                                    <path
                                        d="{{ $crownPath }}"
                                        class="fill-blue-100 dark:fill-blue-900/40 stroke-blue-500 dark:stroke-blue-400 [stroke-width:2px]"
                                    />
                                @elseif ($colors)
                                    <path
                                        d="{{ $rootPath }}"
                                        class="{{ $colors['root'] }}"
                                        stroke-width="1"
                                        opacity="0.75"
                                    />
                                    <path
                                        d="{{ $crownPath }}"
                                        class="{{ $colors['crown'] }}"
                                    />
                                    <path d="M 15,48 C 15,58 25,58 25,48" fill="none" class="stroke-slate-200 dark:stroke-slate-700" stroke-width="0.8"/>
                                @else
                                    <path
                                        d="{{ $rootPath }}"
                                        class="fill-slate-50 dark:fill-slate-900 stroke-slate-300 dark:stroke-slate-700"
                                        stroke-width="1"
                                        opacity="0.75"
                                    />
                                    <path
                                        d="{{ $crownPath }}"
                                        class="fill-slate-100 dark:fill-slate-800 stroke-slate-400 dark:stroke-slate-600 [stroke-width:1.2px]"
                                    />
                                    <path d="M 15,48 C 15,58 25,58 25,48" fill="none" class="stroke-slate-200 dark:stroke-slate-700" stroke-width="0.8"/>
                                @endif
                            </svg>
                        </div>
                    @endforeach
                </div>

                <div class="relative my-1 border-t border-dashed border-slate-200 dark:border-slate-800">
                    <span class="absolute left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white dark:bg-slate-900 px-2 text-[8px] text-slate-300 dark:text-slate-700">
                        {{ __('dental.occlusal_line') }}
                    </span>
                </div>

                <div class="flex items-start justify-center gap-0.5 overflow-x-auto pt-1">
                    @foreach ($chart['mandible'] as $tooth)
                        @php
                            $code      = $tooth['internal_code'];
                            $morph     = $getMorphology($code);
                            $jaw       = 'mandible';
                            $rootPath  = $rootPaths[$jaw][$morph];
                            $crownPath = $crownPaths[$jaw][$morph];
                            $disabled  = $tooth['disabled'];
                            $status    = $tooth['status'];
                            $isSelected = state === $tooth['id'];
                            $colors    = $disabled ? null : ($statusColors[$status] ?? $statusColors['present']);
                        @endphp

                        <div
                            x-on:click="{{ $disabled ? '' : 'state = ' . $tooth['id'] . '; $dispatch(\\'tooth-clicked\\', ' . $tooth['id'] . ')' }}"
                            x-bind:class="state === {{ $tooth['id'] }}
                                ? 'bg-blue-50 dark:bg-blue-950/30 ring-1 ring-blue-400 dark:ring-blue-800'
                                : '{{ $disabled ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-50 dark:hover:bg-slate-800 cursor-pointer' }}'"
                            class="group flex flex-col items-center rounded-lg p-0.5 transition-all"
                            title="{{ $tooth['primary'] }}{{ $tooth['secondary'] ? ' | '.$tooth['secondary'] : '' }}"
                        >
                            <svg viewBox="0 0 40 85" class="h-14 w-7 transition-transform group-hover:scale-105">
                                @if ($disabled)
                                    <path d="{{ $crownPath }}" fill="none" class="stroke-slate-300 dark:stroke-slate-700" stroke-width="1" stroke-dasharray="2,2" opacity="0.4"/>
                                    <line x1="13" y1="14" x2="27" y2="34" class="stroke-slate-400 dark:stroke-slate-600" stroke-width="1.5" opacity="0.5"/>
                                    <line x1="27" y1="14" x2="13" y2="34" class="stroke-slate-400 dark:stroke-slate-600" stroke-width="1.5" opacity="0.5"/>
                                    <path d="{{ $rootPath }}" fill="none" class="stroke-slate-300 dark:stroke-slate-700" stroke-width="1" stroke-dasharray="2,2" opacity="0.4"/>
                                @elseif ($isSelected)
                                    <path
                                        d="{{ $crownPath }}"
                                        class="fill-blue-100 dark:fill-blue-900/40 stroke-blue-500 dark:stroke-blue-400 [stroke-width:2px]"
                                    />
                                    <path
                                        d="{{ $rootPath }}"
                                        class="fill-blue-50 dark:fill-blue-950/20 stroke-blue-500 dark:stroke-blue-400"
                                        stroke-width="1"
                                        opacity="0.75"
                                    />
                                @elseif ($colors)
                                    <path
                                        d="{{ $crownPath }}"
                                        class="{{ $colors['crown'] }}"
                                    />
                                    <path d="M 15,32 C 15,22 25,22 25,32" fill="none" class="stroke-slate-200 dark:stroke-slate-700" stroke-width="0.8"/>
                                    <path
                                        d="{{ $rootPath }}"
                                        class="{{ $colors['root'] }}"
                                        stroke-width="1"
                                        opacity="0.75"
                                    />
                                @else
                                    <path
                                        d="{{ $crownPath }}"
                                        class="fill-slate-100 dark:fill-slate-800 stroke-slate-400 dark:stroke-slate-600 [stroke-width:1.2px]"
                                    />
                                    <path d="M 15,32 C 15,22 25,22 25,32" fill="none" class="stroke-slate-200 dark:stroke-slate-700" stroke-width="0.8"/>
                                    <path
                                        d="{{ $rootPath }}"
                                        class="fill-slate-50 dark:fill-slate-900 stroke-slate-300 dark:stroke-slate-700"
                                        stroke-width="1"
                                        opacity="0.75"
                                    />
                                @endif
                            </svg>

                            <span
                                x-bind:class="state === {{ $tooth['id'] }} ? 'text-blue-600 dark:text-blue-400 font-semibold' : 'text-slate-400 dark:text-slate-500'"
                                class="mt-0.5 select-none text-[9px] font-medium leading-none"
                            >{{ $tooth['primary'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 dark:border-slate-800 pt-2">
            <span class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                <span class="h-2.5 w-2.5 rounded-full bg-slate-300 dark:bg-slate-700"></span> {{ __('dental.healthy') }}
            </span>
            <span class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                <span class="h-2.5 w-2.5 rounded-full bg-blue-400 dark:bg-blue-600"></span> {{ __('dental.selected') }}
            </span>
            <span class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                <span class="h-2.5 w-2.5 rounded-full bg-red-400 dark:bg-red-600"></span> {{ __('dental.caries') }}
            </span>
            <span class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400 dark:bg-emerald-600"></span> {{ __('dental.restored') }}
            </span>
            <span class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                <span class="h-2.5 w-2.5 rounded-full bg-slate-300 dark:bg-slate-700 opacity-40"></span> {{ __('dental.removal') }}
            </span>
            <span class="ms-auto text-[10px] text-slate-400 dark:text-slate-500">
                {{ __('dental.click_to_select') }}
            </span>
        </div>
    </div>
</x-dynamic-component>
