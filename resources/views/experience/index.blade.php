@extends('layouts.app')
@section('title', __('messages.experience.title').' — '.setting('company_name'))
@section('meta', __('messages.pages.experience_subtitle'))
@section('content')
<x-page-header title="{{ __('messages.experience.title') }}" subtitle="{{ __('messages.pages.experience_subtitle') }}" />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        @if($experiences->isNotEmpty())
            {{-- Desktop table --}}
            <div class="hidden md:block overflow-x-auto rounded-xl border border-slate-200 shadow-sm">
                <table class="w-full text-sm text-left">
                    <thead class="bg-navy-dark text-white">
                        <tr>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.no') }}</th>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.description') }}</th>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.contract_no') }}</th>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.period') }}</th>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.owner') }}</th>
                            <th class="px-4 py-3 font-bold">{{ __('messages.experience.client') }}</th>
                            <th class="px-4 py-3 font-bold text-right">{{ __('messages.experience.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($experiences as $i => $e)
                            <tr class="border-t border-slate-100 {{ $i % 2 ? 'bg-surface' : 'bg-white' }}">
                                <td class="px-4 py-3 text-muted">{{ $e->sort_order }}</td>
                                <td class="px-4 py-3 text-ink font-medium">{{ $e->localized('description') }}</td>
                                <td class="px-4 py-3 text-muted">{{ $e->contract_no ?: '-' }}</td>
                                <td class="px-4 py-3 text-muted whitespace-nowrap">{{ $e->period ?: '-' }}</td>
                                <td class="px-4 py-3 text-muted">{{ $e->owner ?: '-' }}</td>
                                <td class="px-4 py-3 text-muted">{{ $e->client ?: '-' }}</td>
                                <td class="px-4 py-3 text-ink font-semibold text-right whitespace-nowrap">
                                    {{ $e->contract_amount ? 'Rp '.number_format($e->contract_amount, 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Mobile cards --}}
            <div class="md:hidden space-y-4">
                @foreach($experiences as $e)
                    <div class="reveal rounded-xl border border-slate-200 shadow-sm p-5 bg-white">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <span class="text-primary font-black text-sm">#{{ $e->sort_order }}</span>
                            <span class="text-ink font-semibold text-sm text-right">
                                {{ $e->contract_amount ? 'Rp '.number_format($e->contract_amount, 0, ',', '.') : '-' }}
                            </span>
                        </div>
                        <h3 class="text-ink font-bold mb-3 leading-snug">{{ $e->localized('description') }}</h3>
                        <dl class="space-y-1 text-xs text-muted">
                            <div class="flex gap-2"><dt class="font-semibold w-24 shrink-0">{{ __('messages.experience.contract_no') }}</dt><dd>{{ $e->contract_no ?: '-' }}</dd></div>
                            <div class="flex gap-2"><dt class="font-semibold w-24 shrink-0">{{ __('messages.experience.period') }}</dt><dd>{{ $e->period ?: '-' }}</dd></div>
                            <div class="flex gap-2"><dt class="font-semibold w-24 shrink-0">{{ __('messages.experience.owner') }}</dt><dd>{{ $e->owner ?: '-' }}</dd></div>
                            <div class="flex gap-2"><dt class="font-semibold w-24 shrink-0">{{ __('messages.experience.client') }}</dt><dd>{{ $e->client ?: '-' }}</dd></div>
                        </dl>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted text-center py-20">{{ __('messages.pages.experience_empty') }}</p>
        @endif
    </div>
</section>
@endsection
