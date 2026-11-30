@extends('layouts.admin')

@section('page_title', 'Dashboard Overview')
@section('page_subtitle', 'Executive summary, active content statistics, and quick controls for Arunachal Gas CMS')

@section('content')
@if (!empty($error))
    <x-admin.error 
        title="Failed to Load Dashboard Overview" 
        :message="$error" 
        :details="$errorDetails ?? null" 
        :show-dashboard-link="false"
    />
@else
<div class="space-y-6">

    {{-- Welcome & System Status Banner --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0A1E3B] via-[#0D284F] to-[#133A70] p-6 sm:p-8 text-white shadow-xl">
        {{-- Decorative Glow Circles --}}
        <div class="absolute -right-10 -top-10 w-64 h-64 rounded-full bg-[#2E8B3D]/20 blur-3xl pointer-events-none"></div>
        <div class="absolute right-40 -bottom-10 w-48 h-48 rounded-full bg-[#48CAE4]/20 blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs text-emerald-300 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>All CMS Systems Operational</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                    Welcome back, {{ auth()->user()?->name ?? 'Administrator' }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-300">
                    {{ now()->format('l, F j, Y') }} &bull; Arunachal Gas Private Limited Content Management System
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ url('/') }}" target="_blank" 
                   class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white font-bold text-xs sm:text-sm backdrop-blur-md shadow-sm hover:shadow transition-all group">
                    <span>View Live Website</span>
                    <span class="group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform">&nearr;</span>
                </a>
            </div>
        </div>
    </div>

    {{-- 5 KPI Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        
        {{-- Hero Slides KPI --}}
        <a href="{{ route('admin.hero-slides.index') }}" 
           class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-[#2E8B3D]/50 transition-all group">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Hero Slides</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#2E8B3D] flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="flex items-baseline space-x-2">
                    <span class="text-2xl font-black text-[#0A1E3B]">{{ $stats['hero_slides']['total'] ?? 0 }}</span>
                    <span class="text-xs text-slate-400">Total</span>
                </div>
                <div class="flex items-center space-x-1.5 text-xs text-emerald-600 font-semibold mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>{{ $stats['hero_slides']['active'] ?? 0 }} Live on Homepage</span>
                </div>
            </div>
        </a>

        {{-- Our Services KPI --}}
        <a href="{{ route('admin.services.index') }}" 
           class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-[#2E8B3D]/50 transition-all group">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Our Services</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#0B5CAB] flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="flex items-baseline space-x-2">
                    <span class="text-2xl font-black text-[#0A1E3B]">{{ $stats['services']['total'] ?? 0 }}</span>
                    <span class="text-xs text-slate-400">Total</span>
                </div>
                <div class="flex items-center space-x-1.5 text-xs text-blue-600 font-semibold mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    <span>{{ $stats['services']['active'] ?? 0 }} Active Accordions</span>
                </div>
            </div>
        </a>

        {{-- News & Notices KPI --}}
        <a href="{{ route('admin.notices.index') }}" 
           class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-[#2E8B3D]/50 transition-all group">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">News &amp; Notices</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-[#F59E0B] flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0M3.124 7.5A8.969 8.969 0 015.292 3m13.416 0a8.969 8.969 0 012.168 4.5"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="flex items-baseline space-x-2">
                    <span class="text-2xl font-black text-[#0A1E3B]">{{ $stats['notices']['total'] ?? 0 }}</span>
                    <span class="text-xs text-slate-400">Total</span>
                </div>
                <div class="flex items-center space-x-1.5 text-xs text-amber-600 font-semibold mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span>{{ $stats['notices']['active'] ?? 0 }} Published</span>
                </div>
            </div>
        </a>

        {{-- Journey Cards KPI --}}
        <a href="{{ route('admin.journey-cards.index') }}" 
           class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-[#2E8B3D]/50 transition-all group">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Our Journey</span>
                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="flex items-baseline space-x-2">
                    <span class="text-2xl font-black text-[#0A1E3B]">{{ $stats['journey_cards']['total'] ?? 0 }}</span>
                    <span class="text-xs text-slate-400">Total</span>
                </div>
                <div class="flex items-center space-x-1.5 text-xs text-purple-600 font-semibold mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                    <span>{{ $stats['journey_cards']['active'] ?? 0 }} Bento Cards</span>
                </div>
            </div>
        </a>

        {{-- Key Milestones KPI --}}
        <a href="{{ route('admin.milestones.index') }}" 
           class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md hover:border-[#2E8B3D]/50 transition-all group">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Key Milestones</span>
                <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.209-.682L3 4.5M3 15V4.5" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="flex items-baseline space-x-2">
                    <span class="text-2xl font-black text-[#0A1E3B]">{{ $stats['milestones']['total'] ?? 0 }}</span>
                    <span class="text-xs text-slate-400">Total</span>
                </div>
                <div class="flex items-center space-x-1.5 text-xs text-teal-600 font-semibold mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                    <span>{{ $stats['milestones']['active'] ?? 0 }} Active ({{ $stats['milestones']['highlighted'] ?? 0 }} Amber)</span>
                </div>
            </div>
        </a>

    </div>

    {{-- Quick Action Shortcuts Bar --}}
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between mb-3.5">
            <h2 class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                Quick Content Actions
            </h2>
            <span class="text-[11px] text-slate-400">Direct shortcuts to add items</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            <a href="{{ route('admin.hero-slides.index') }}" 
               class="flex items-center justify-center space-x-2 p-2.5 rounded-xl border border-slate-200 hover:border-[#2E8B3D] hover:bg-emerald-50/50 text-slate-700 hover:text-[#2E8B3D] text-xs font-bold transition-all shadow-2xs">
                <span>+</span>
                <span>Add Hero Slide</span>
            </a>
            <a href="{{ route('admin.services.index') }}" 
               class="flex items-center justify-center space-x-2 p-2.5 rounded-xl border border-slate-200 hover:border-[#0B5CAB] hover:bg-blue-50/50 text-slate-700 hover:text-[#0B5CAB] text-xs font-bold transition-all shadow-2xs">
                <span>+</span>
                <span>Add Service</span>
            </a>
            <a href="{{ route('admin.notices.index') }}" 
               class="flex items-center justify-center space-x-2 p-2.5 rounded-xl border border-slate-200 hover:border-amber-500 hover:bg-amber-50/50 text-slate-700 hover:text-amber-600 text-xs font-bold transition-all shadow-2xs">
                <span>+</span>
                <span>Add Notice</span>
            </a>
            <a href="{{ route('admin.journey-cards.index') }}" 
               class="flex items-center justify-center space-x-2 p-2.5 rounded-xl border border-slate-200 hover:border-purple-500 hover:bg-purple-50/50 text-slate-700 hover:text-purple-600 text-xs font-bold transition-all shadow-2xs">
                <span>+</span>
                <span>Add Journey Card</span>
            </a>
            <a href="{{ route('admin.milestones.index') }}" 
               class="flex items-center justify-center space-x-2 p-2.5 rounded-xl border border-slate-200 hover:border-teal-500 hover:bg-teal-50/50 text-slate-700 hover:text-teal-600 text-xs font-bold transition-all shadow-2xs col-span-2 sm:col-span-1">
                <span>+</span>
                <span>Add Milestone</span>
            </a>
        </div>
    </div>

    {{-- 2-Column Overview Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Left: Recent News & Notices --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#0A1E3B]">Recent News &amp; Notices</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Latest announcements published to the website ticker</p>
                </div>
                <a href="{{ route('admin.notices.index') }}" class="text-xs font-bold text-[#2E8B3D] hover:underline">
                    View All &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentNotices as $notice)
                    <div class="p-4 hover:bg-slate-50/80 transition-colors flex items-center justify-between gap-4">
                        <div class="flex items-start space-x-3 min-w-0">
                            {{-- Badge --}}
                            @php
                                $badgeVal = is_object($notice->badge) ? $notice->badge->value : $notice->badge;
                            @endphp
                            @if ($badgeVal === 'NEW')
                                <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-bold shrink-0 mt-0.5">NEW</span>
                            @elseif ($badgeVal === 'URGENT')
                                <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-800 text-[10px] font-bold shrink-0 mt-0.5">URGENT</span>
                            @else
                                <span class="px-2 py-0.5 rounded-md bg-blue-100 text-blue-800 text-[10px] font-bold shrink-0 mt-0.5">UPDATE</span>
                            @endif

                            <div class="min-w-0">
                                <h3 class="text-xs sm:text-sm font-bold text-slate-800 truncate" title="{{ $notice->title }}">
                                    {{ $notice->title }}
                                </h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $notice->published_at ? \Carbon\Carbon::parse($notice->published_at)->format('M d, Y') : 'No date' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-2 shrink-0">
                            @if ($notice->is_active)
                                <span class="w-2 h-2 rounded-full bg-emerald-500" title="Active"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-slate-300" title="Inactive"></span>
                            @endif
                            <a href="{{ route('admin.notices.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#0B5CAB]">
                                Edit
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">
                        No notices published yet.
                    </div>
                @endforelse
            </div>

            <div class="p-3 bg-slate-50/50 border-t border-slate-100 text-center">
                <a href="{{ route('admin.notices.index') }}" class="text-xs font-bold text-slate-600 hover:text-[#2E8B3D]">
                    Manage All Notices ({{ $stats['notices']['total'] ?? 0 }})
                </a>
            </div>
        </div>

        {{-- Right: Key Milestones Timeline Overview --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#0A1E3B]">Journey Key Milestones</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Recent milestones along the interactive timeline track</p>
                </div>
                <a href="{{ route('admin.milestones.index') }}" class="text-xs font-bold text-[#2E8B3D] hover:underline">
                    View All &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentMilestones as $milestone)
                    <div class="p-4 hover:bg-slate-50/80 transition-colors flex items-center justify-between gap-4">
                        <div class="flex items-center space-x-3 min-w-0">
                            {{-- Dot Indicator --}}
                            @if ($milestone->is_highlighted)
                                <span class="w-3.5 h-3.5 rounded-full bg-[#F59E0B] border-2 border-white ring-2 ring-amber-300 shrink-0" title="Highlighted Amber Dot"></span>
                            @else
                                <span class="w-3 h-3 rounded-full bg-[#16A34A] border-2 border-white shadow-xs shrink-0" title="Standard Green Dot"></span>
                            @endif

                            <div class="min-w-0">
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs font-bold text-[#0A1E3B]">{{ $milestone->period }}</span>
                                    <span class="text-slate-300 text-xs">|</span>
                                    <span class="text-[11px] text-slate-400">Slot #{{ $milestone->order }}</span>
                                </div>
                                <p class="text-xs text-slate-600 truncate mt-0.5" title="{{ $milestone->title }}">
                                    {{ $milestone->title }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-2 shrink-0">
                            @if ($milestone->is_active)
                                <span class="text-[11px] font-semibold text-emerald-600">Active</span>
                            @else
                                <span class="text-[11px] font-semibold text-slate-400">Hidden</span>
                            @endif
                            <a href="{{ route('admin.milestones.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#0B5CAB]">
                                Edit
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">
                        No milestones created yet.
                    </div>
                @endforelse
            </div>

            <div class="p-3 bg-slate-50/50 border-t border-slate-100 text-center">
                <a href="{{ route('admin.milestones.index') }}" class="text-xs font-bold text-slate-600 hover:text-[#2E8B3D]">
                    Manage All Milestones ({{ $stats['milestones']['total'] ?? 0 }})
                </a>
            </div>
        </div>

    </div>

    {{-- Bottom Row: Active Public Services Preview --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <div>
                <h2 class="text-base font-bold text-[#0A1E3B]">Active Public Services</h2>
                <p class="text-xs text-slate-400 mt-0.5">Explore Our Services accordion items visible to customers</p>
            </div>
            <a href="{{ route('admin.services.index') }}" class="text-xs font-bold text-[#2E8B3D] hover:underline">
                Manage Services &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            @forelse ($recentServices as $svc)
                <div class="p-4 rounded-xl border border-slate-200/80 hover:border-slate-300 bg-slate-50/50 transition-all flex items-start space-x-3">
                    <span class="text-xs font-black text-[#2E8B3D] shrink-0 mt-0.5">
                        {{ $svc->number_label ?? '0' . $loop->iteration . '/' }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-xs sm:text-sm font-bold text-[#0A1E3B] truncate">
                            {{ $svc->title }}
                        </h3>
                        <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">
                            {{ $svc->card_heading }}
                        </p>
                        @if (!empty($svc->badges) && is_array($svc->badges))
                            <div class="flex flex-wrap gap-1 mt-2">
                                @foreach (array_slice($svc->badges, 0, 2) as $badge)
                                    <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] text-slate-600 font-medium">
                                        {{ $badge }}
                                    </span>
                                @endforeach
                                @if (count($svc->badges) > 2)
                                    <span class="px-1.5 py-0.5 text-[10px] text-slate-400 font-medium">
                                        +{{ count($svc->badges) - 2 }}
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full p-6 text-center text-xs text-slate-400">
                    No active services found.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endif
@endsection
