@extends('layouts.app')

@section('title', 'AI Assistant - PageTurner')

@section('header')
    <h1 class="text-3xl font-bold text-gray-900">AI Assistant</h1>
    <p class="mt-1 text-sm text-gray-600">Ask about books, recommendations, or your reading list. Responses are generated asynchronously.</p>
@endsection

@section('content')
<div id="ai-chat" class="mx-auto max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <p class="mb-3 text-xs text-gray-500">AI-generated content may be inaccurate. Verify important details before purchasing.</p>
    <div id="messages" class="h-80 overflow-auto rounded-lg border border-gray-100 bg-gray-50 p-4" aria-live="polite"></div>
    <form id="chat-form" class="mt-4 flex gap-2">
        <input id="content" type="text" class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200" placeholder="Ask about books, recommendations..." required />
        <button type="submit" id="send" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:opacity-50">Send</button>
    </form>
    <p id="chat-error" class="mt-2 hidden text-sm text-rose-600"></p>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('chat-form');
    const messages = document.getElementById('messages');
    const errorEl = document.getElementById('chat-error');
    const sendBtn = document.getElementById('send');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    const jsonHeaders = {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest',
    };

    function showError(msg) {
        errorEl.textContent = msg;
        errorEl.classList.remove('hidden');
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        errorEl.classList.add('hidden');
        const content = document.getElementById('content').value.trim();
        if (!content) return;

        sendBtn.disabled = true;

        const userEl = document.createElement('div');
        userEl.textContent = 'You: ' + content;
        userEl.className = 'mb-2 text-sm text-gray-800';
        messages.appendChild(userEl);
        document.getElementById('content').value = '';

        try {
            const convRes = await fetch('/api/ai/conversations', {
                method: 'POST',
                headers: jsonHeaders,
                credentials: 'same-origin',
                body: JSON.stringify({ title: content.slice(0, 80) }),
            });

            if (!convRes.ok) {
                const err = await convRes.json().catch(() => ({}));
                throw new Error(err.message || 'Could not start conversation.');
            }

            const conv = await convRes.json();

            const msgRes = await fetch('/api/ai/conversations/' + conv.id + '/messages', {
                method: 'POST',
                headers: jsonHeaders,
                credentials: 'same-origin',
                body: JSON.stringify({ content }),
            });

            if (!msgRes.ok) {
                const err = await msgRes.json().catch(() => ({}));
                const detail = err.message || err.error || ('HTTP ' + msgRes.status);
                throw new Error('Could not send message: ' + detail + (msgRes.status === 201 ? '' : '. If queued, run: php artisan queue:work database'));
            }

            const waitEl = document.createElement('div');
            waitEl.textContent = 'AI: (thinking...)';
            waitEl.className = 'mb-2 text-sm italic text-gray-500';
            messages.appendChild(waitEl);

            let attempts = 0;
            const poll = setInterval(async () => {
                attempts++;
                const r = await fetch('/api/ai/conversations/' + conv.id + '/messages', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });
                if (!r.ok) return;
                const data = await r.json();
                const assistant = data.find(m => m.role === 'assistant');
                if (assistant) {
                    waitEl.textContent = 'AI: ' + assistant.content;
                    waitEl.className = 'mb-2 text-sm text-indigo-900';
                    clearInterval(poll);
                    sendBtn.disabled = false;
                } else if (attempts > 40) {
                    waitEl.textContent = 'AI: (timed out — check queue worker and Ollama/API keys)';
                    clearInterval(poll);
                    sendBtn.disabled = false;
                }
            }, 1500);
        } catch (err) {
            showError(err.message || 'Something went wrong.');
            sendBtn.disabled = false;
        }
    });
});
</script>
@endpush
