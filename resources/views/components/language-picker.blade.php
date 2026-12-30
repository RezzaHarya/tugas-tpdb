<form method="POST" action="{{ route('locale.update') }}" class="language-picker" aria-label="{{ __('ui.language') }}">
    @csrf
    <label class="sr-only" for="{{ $id ?? 'locale-picker' }}">{{ __('ui.language') }}</label>
    <select id="{{ $id ?? 'locale-picker' }}" name="locale" onchange="this.form.submit()"
            class="rounded-lg border px-3 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-violet-500"
            style="background:var(--color-surface-base, #fff); color:var(--color-text-primary, #172033); border-color:var(--color-border-strong, #d9dee8)" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'auto' }}">
        @foreach(__('ui.languages') as $code => $name)
            <option value="{{ $code }}" @selected(app()->getLocale() === $code)>{{ $name }}</option>
        @endforeach
    </select>
    <span class="language-picker-chevron" aria-hidden="true">
        <svg width="14" height="14" viewBox="0 0 20 20" fill="none"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </span>
</form>
