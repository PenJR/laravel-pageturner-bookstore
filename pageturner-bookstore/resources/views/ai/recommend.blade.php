@extends('layouts.app')

@section('title', 'AI Discover - PageTurner')

@section('header')
    <h1 class="text-3xl font-bold text-gray-900">Discover by Mood</h1>
    <p class="mt-1 text-sm text-gray-600">Describe what you want to read; AI will suggest books from the catalog.</p>
@endsection

@section('content')
<div class="mx-auto max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <p class="mb-3 text-xs text-gray-500">AI-generated recommendations — verify titles before checkout.</p>
    <form id="rec-form" class="flex gap-2">
        <input id="query" type="text" class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" placeholder="I want an uplifting fantasy book under $20" required />
        <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700 disabled:opacity-50">Discover</button>
    </form>
    <p id="rec-error" class="mt-2 hidden text-sm text-rose-600"></p>
    <div id="results" class="mt-4 divide-y divide-gray-100"></div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('rec-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    const q = document.getElementById('query').value.trim();
    const out = document.getElementById('results');
    const errorEl = document.getElementById('rec-error');
    const btn = this.querySelector('button[type="submit"]');
    if (!q) return;

    errorEl.classList.add('hidden');
    out.innerHTML = '<p class="text-sm text-gray-500">Searching...</p>';
    btn.disabled = true;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    try {
        const res = await fetch('/api/ai/recommend', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ query: q }),
        });

        if (!res.ok) {
            const err = await res.json().catch(() => ({}));
            throw new Error(err.message || 'Recommendation request failed.');
        }

        const data = await res.json();
        out.innerHTML = '';

        const items = (data.results || []).filter(r => r.book && r.book.title);
        if (items.length) {
            items.forEach(r => {
                const b = r.book;
                const el = document.createElement('div');
                el.className = 'py-3';
                el.innerHTML = '<div class="font-semibold text-gray-900">' + b.title + '</div>' +
                    '<div class="text-sm text-gray-600">' + (b.author || '') + ' · $' + (b.price ?? '') + '</div>';
                out.appendChild(el);
            });
        } else {
            out.innerHTML = '<p class="py-2 text-sm text-gray-600">No recommendations found. Try words like fantasy, science, or romance — run BooksRefreshSeeder if the catalog is empty.</p>';
        }
    } catch (err) {
        errorEl.textContent = err.message;
        errorEl.classList.remove('hidden');
        out.innerHTML = '';
    } finally {
        btn.disabled = false;
    }
});
</script>
@endpush
