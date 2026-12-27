@extends('layouts.app')
@section('title', 'Suggest an update')

@section('content')
<div class="govuk-grid-row">
    <div class="govuk-grid-column-two-thirds">
        <h1 class="govuk-heading-l">Suggest an update</h1>
        @include('submissions._banned')

        <dl class="govuk-summary-list">
            <div class="govuk-summary-list__row">
                <dt class="govuk-summary-list__key">Camera</dt>
                <dd class="govuk-summary-list__value">#{{ $camera->id }}@if ($camera->borough), {{ ucfirst(strtolower($camera->borough)) }}@endif</dd>
            </div>
            <div class="govuk-summary-list__row">
                <dt class="govuk-summary-list__key">Our map says</dt>
                <dd class="govuk-summary-list__value">{{ $camera->status->publicLabel() }}</dd>
            </div>
            <div class="govuk-summary-list__row">
                <dt class="govuk-summary-list__key">Last reported</dt>
                <dd class="govuk-summary-list__value">{{ $camera->last_observed_at?->format('j F Y') ?? 'Not known' }}</dd>
            </div>
            <div class="govuk-summary-list__row">
                <dt class="govuk-summary-list__key">Check it</dt>
                <dd class="govuk-summary-list__value"><a class="govuk-link" href="{{ $camera->streetViewUrl() }}" target="_blank" rel="noopener noreferrer">See the street on Google (opens in a new tab)</a></dd>
            </div>
        </dl>

        <h2 class="govuk-heading-m">Has nothing changed?</h2>
        <p class="govuk-body">If the camera is still “{{ strtolower($camera->status->publicLabel()) }}”, just tell us when you last checked it.</p>
        <form method="post" action="{{ route('recheck.confirm', $camera) }}" novalidate>
            @csrf
            <div class="govuk-form-group @error('checked_on') govuk-form-group--error @enderror">
                <label class="govuk-label" for="checked_on">Date you checked it</label>
                @error('checked_on')<p class="govuk-error-message" id="checked_on-error"><span class="govuk-visually-hidden">Error:</span> {{ $message }}</p>@enderror
                <input class="govuk-input govuk-input--width-10 @error('checked_on') govuk-input--error @enderror" id="checked_on" name="checked_on" type="date" max="{{ now()->format('Y-m-d') }}" value="{{ old('checked_on', now()->format('Y-m-d')) }}" @error('checked_on') aria-describedby="checked_on-error" @enderror>
            </div>
            <button type="submit" class="govuk-button" data-module="govuk-button" data-prevent-double-click="true" @disabled(auth()->user()->isBanned())>Nothing has changed</button>
        </form>

        <hr class="govuk-section-break govuk-section-break--l govuk-section-break--visible">

        <h2 class="govuk-heading-m">Has something changed?</h2>
        <p class="govuk-body">Change what is wrong and leave the rest.</p>

        <form method="post" action="{{ route('submissions.update', $camera) }}" novalidate>
            @csrf
            @include('submissions._fields', ['camera' => $camera])
            <button type="submit" class="govuk-button" data-module="govuk-button" data-prevent-double-click="true" @disabled(auth()->user()->isBanned())>Send update</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/submissions/map-picker.js')
@endpush
