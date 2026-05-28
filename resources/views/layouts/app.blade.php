<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-stone-900">
        @php
            $menuItems = [
                [
                    'label' => 'Dashboard',
                    'route' => 'dashboard',
                    'pattern' => 'dashboard',
                    'icon' => 'dashboard',
                ],
                [
                    'label' => 'Form Monitoring',
                    'route' => 'form.index',
                    'pattern' => 'form.*',
                    'icon' => 'form',
                ],
                [
                    'label' => 'Analisa',
                    'route' => 'analisa.index',
                    'pattern' => 'analisa.*',
                    'icon' => 'analysis',
                ],
                [
                    'label' => 'Analisa Kehadiran',
                    'route' => 'analisa-kehadiran.index',
                    'pattern' => 'analisa-kehadiran.*',
                    'icon' => 'attendance',
                ],
                [
                    'label' => 'Pengaturan',
                    'route' => 'pengaturan.index',
                    'pattern' => 'pengaturan.*',
                    'icon' => 'settings',
                    'children' => [
                        [
                            'label' => 'Pengguna',
                            'route' => 'pengaturan.pengguna',
                            'pattern' => 'pengaturan.pengguna',
                        ],
                        [
                            'label' => 'Negara',
                            'route' => 'pengaturan.negara',
                            'pattern' => 'pengaturan.negara',
                        ],
                        [
                            'label' => 'Kawasan',
                            'route' => 'pengaturan.kawasan',
                            'pattern' => 'pengaturan.kawasan',
                        ],
                        [
                            'label' => 'Target Bulanan',
                            'route' => 'pengaturan.target',
                            'pattern' => 'pengaturan.target',
                        ],
                        [
                            'label' => 'Target Triwulan',
                            'route' => 'pengaturan.target-triwulan',
                            'pattern' => 'pengaturan.target-triwulan',
                        ],
                        [
                            'label' => 'Target Tahunan',
                            'route' => 'pengaturan.target-tahunan',
                            'pattern' => 'pengaturan.target-tahunan',
                        ],
                    ],
                ],
            ];
        @endphp

        <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-amber-50">
            <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-stone-950/35 lg:hidden" @click="sidebarOpen = false"></div>

            <aside
                class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-amber-200 bg-white shadow-xl shadow-amber-950/5 transition-transform duration-200 lg:translate-x-0"
                :class="{ 'translate-x-0': sidebarOpen }"
            >
                <div class="flex h-20 items-center gap-3 border-b border-amber-100 px-6">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-amber-900 text-white shadow-sm">
                        <span class="text-lg font-bold">M</span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-amber-800">Monitoring PES</p>
                        <p class="text-xs text-stone-500">Aplikasi Internal</p>
                    </div>
                </div>

                <nav class="flex-1 space-y-2 px-4 py-6">
                    @foreach ($menuItems as $item)
                        @php
                            $isActive = request()->routeIs($item['pattern']);
                        @endphp

                        <div>
                            <a
                                href="{{ route($item['route']) }}"
                                class="group flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-semibold transition {{ $isActive ? 'bg-amber-900 text-white shadow-sm shadow-amber-900/20' : 'text-stone-600 hover:bg-amber-100 hover:text-amber-950' }}"
                            >
                                @if ($item['icon'] === 'dashboard')
                                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="7" height="8" rx="1.5"></rect>
                                        <rect x="14" y="3" width="7" height="5" rx="1.5"></rect>
                                        <rect x="14" y="12" width="7" height="9" rx="1.5"></rect>
                                        <rect x="3" y="15" width="7" height="6" rx="1.5"></rect>
                                    </svg>
                                @elseif ($item['icon'] === 'form')
                                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M7 4h7l3 3v13H7z"></path>
                                        <path d="M14 4v4h4"></path>
                                        <path d="M9.5 12h5"></path>
                                        <path d="M9.5 16h5"></path>
                                    </svg>
                                @elseif ($item['icon'] === 'analysis')
                                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 19V5"></path>
                                        <path d="M4 19h16"></path>
                                        <path d="M8 16V9"></path>
                                        <path d="M12 16V6"></path>
                                        <path d="M16 16v-4"></path>
                                    </svg>
                                @elseif ($item['icon'] === 'attendance')
                                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M8 2v4"></path>
                                        <path d="M16 2v4"></path>
                                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                        <path d="M3 10h18"></path>
                                        <path d="m9 16 2 2 4-5"></path>
                                    </svg>
                                @else
                                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"></path>
                                        <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06A1.7 1.7 0 0 0 15 19.4a1.7 1.7 0 0 0-1 1.55V21a2 2 0 0 1-4 0v-.05a1.7 1.7 0 0 0-1-1.55 1.7 1.7 0 0 0-1.88.34l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.55-1H3a2 2 0 0 1 0-4h.05A1.7 1.7 0 0 0 4.6 9a1.7 1.7 0 0 0-.34-1.88l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1-1.55V3a2 2 0 0 1 4 0v.05a1.7 1.7 0 0 0 1 1.55 1.7 1.7 0 0 0 1.88-.34l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.7 1.7 0 0 0 19.4 9a1.7 1.7 0 0 0 1.55 1H21a2 2 0 0 1 0 4h-.05A1.7 1.7 0 0 0 19.4 15z"></path>
                                    </svg>
                                @endif

                                <span class="flex-1">{{ $item['label'] }}</span>

                                @if (isset($item['children']))
                                    <svg class="h-4 w-4 shrink-0 transition {{ $isActive ? 'rotate-90' : '' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.17 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02z" clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </a>

                            @if (isset($item['children']))
                                <div class="mt-2 space-y-1 border-l border-amber-200 pl-5">
                                    @foreach ($item['children'] as $child)
                                        @php
                                            $childActive = request()->routeIs($child['pattern']);
                                        @endphp

                                        <a
                                            href="{{ route($child['route']) }}"
                                            class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold transition {{ $childActive ? 'bg-amber-100 text-amber-950' : 'text-stone-500 hover:bg-amber-50 hover:text-amber-950' }}"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full {{ $childActive ? 'bg-amber-900' : 'bg-amber-300' }}"></span>
                                            <span>{{ $child['label'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </nav>

                <div class="border-t border-amber-100 p-4">
                    <div class="rounded-lg bg-amber-50 p-4">
                        <p class="text-sm font-semibold text-stone-900">{{ Auth::user()->name }}</p>
                        <p class="mt-1 truncate text-xs text-stone-500">{{ Auth::user()->email }}</p>

                        <div class="mt-4 flex items-center gap-2">
                            <a href="{{ route('profile.edit') }}" class="inline-flex flex-1 items-center justify-center rounded-lg border border-amber-200 bg-white px-3 py-2 text-xs font-semibold text-amber-900 transition hover:bg-amber-100">
                                Profil
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                                @csrf
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-amber-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-amber-950">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="lg:pl-72">
                <header class="sticky top-0 z-20 border-b border-amber-100 bg-amber-50/90 backdrop-blur">
                    <div class="flex h-20 items-center justify-between px-4 sm:px-6 lg:px-8">
                        <div class="flex items-center gap-3">
                            <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-amber-200 bg-white text-amber-900 shadow-sm lg:hidden" @click="sidebarOpen = true" aria-label="Buka menu">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                    <path d="M4 7h16"></path>
                                    <path d="M4 12h16"></path>
                                    <path d="M4 17h16"></path>
                                </svg>
                            </button>

                            <div>
                                @isset($header)
                                    {{ $header }}
                                @else
                                    <h1 class="text-2xl font-bold text-stone-950">Dashboard</h1>
                                @endisset
                            </div>
                        </div>
                    </div>
                </header>

                <main class="min-h-[calc(100vh-5rem)] px-4 py-6 sm:px-6 lg:px-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
