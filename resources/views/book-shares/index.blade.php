<x-app-layout>
    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <section class="kid-card fair-card p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="kid-section-title">Shared Books</h1>
                        <p class="kid-subtitle">Invite a reader, accept a share, and start the discussion.</p>
                    </div>
                    <a class="kid-button kid-button-secondary" href="{{ route('books.index') }}">Browse My Books</a>
                </div>
            </section>

            @if (session('status'))
                <div class="kid-card-soft fair-soft p-4 text-sm font-semibold text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <section class="grid gap-6 lg:grid-cols-2">
                <div class="kid-card fair-card p-6">
                    <h2 class="text-lg font-semibold text-gray-800">Invites to you</h2>
                    <div class="mt-4 space-y-4">
                        @forelse ($incoming as $share)
                            <div class="kid-card-soft fair-soft p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        @if ($share->book?->cover_path)
                                            <img class="h-14 w-10 object-cover rounded-xl border-2 border-amber-200" src="{{ asset('storage/' . $share->book->cover_path) }}" alt="Cover for {{ $share->book?->title }}">
                                        @endif
                                        <div>
                                        <p class="font-semibold text-gray-800">{{ $share->book?->title }}</p>
                                        <p class="text-sm text-gray-500">Shared by {{ $share->owner?->name }}</p>
                                        <p class="text-xs text-gray-400 mt-1">Status: {{ ucfirst($share->status) }}</p>
                                        </div>
                                    </div>
                                    <a class="text-sm font-semibold fair-link" href="{{ route('shares.show', $share) }}">Open</a>
                                </div>
                                @if ($share->status === 'pending')
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('shares.accept', $share) }}">
                                            @csrf
                                            <button class="kid-button" type="submit">Accept</button>
                                        </form>
                                        <form method="POST" action="{{ route('shares.decline', $share) }}">
                                            @csrf
                                            <button class="kid-button kid-button-secondary" type="submit">Decline</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No invites yet.</p>
                        @endforelse
                    </div>
                </div>

                <div class="kid-card fair-card p-6">
                    <h2 class="text-lg font-semibold text-gray-800">Shares you sent</h2>
                    <div class="mt-4 space-y-4">
                        @forelse ($sent as $share)
                            <div class="kid-card-soft fair-soft p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        @if ($share->book?->cover_path)
                                            <img class="h-14 w-10 object-cover rounded-xl border-2 border-amber-200" src="{{ asset('storage/' . $share->book->cover_path) }}" alt="Cover for {{ $share->book?->title }}">
                                        @endif
                                        <div>
                                        <p class="font-semibold text-gray-800">{{ $share->book?->title }}</p>
                                        <p class="text-sm text-gray-500">To {{ $share->recipient?->name }}</p>
                                        <p class="text-xs text-gray-400 mt-1">Status: {{ ucfirst($share->status) }}</p>
                                        </div>
                                    </div>
                                    <a class="text-sm font-semibold fair-link" href="{{ route('shares.show', $share) }}">Open</a>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No shares sent yet.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
