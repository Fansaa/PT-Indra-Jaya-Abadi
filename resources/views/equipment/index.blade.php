@extends('layouts.app')
@section('title', __('messages.nav.equipment'))
@section('content')
<x-page-header title="{{ __('messages.nav.equipment') }}" subtitle="{{ __('messages.pages.equipment_subtitle') }}" />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        @if($equipment->isNotEmpty())
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($equipment as $item)
                    <div class="reveal bg-surface rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                        <div class="h-52 overflow-hidden bg-navy-dark">
                            @if($item->image)
                                <img src="{{ asset('storage/'.$item->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $item->localized('name') }}">
                            @else
                                <img src="{{ asset('images/alat-berat.jpg') }}" class="w-full h-full object-cover" alt="{{ $item->localized('name') }}">
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="text-ink font-bold text-lg mb-1">{{ $item->localized('name') }}</h3>
                            <p class="text-primary text-sm font-medium mb-2">{{ $item->type }}</p>
                            @if($item->localized('description'))
                                <p class="text-muted text-sm">{{ $item->localized('description') }}</p>
                            @endif
                            @if(!empty($item->specs))
                                <div class="mt-3 pt-3 border-t border-slate-200 grid grid-cols-2 gap-1">
                                    @foreach($item->specs as $k => $v)
                                        <div class="text-xs"><span class="text-muted">{{ $k }}:</span> <span class="text-ink font-medium">{{ $v }}</span></div>
                                    @endforeach
                                </div>
                            @endif
                            <div class="mt-3 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full {{ $item->available ? 'bg-green-500' : 'bg-red-400' }}"></span>
                                <span class="text-xs text-muted">{{ $item->available ? __('messages.pages.equipment_available') : __('messages.pages.equipment_unavailable') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted text-center py-20">{{ __('messages.pages.equipment_empty') }}</p>
        @endif
    </div>
</section>
@endsection
