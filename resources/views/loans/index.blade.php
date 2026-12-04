<x-layouts.app title="Loans">
    <div class="loans-page">
        <div class="loans-heading">
            <div>
                <h1>Loans</h1>
                <p>{{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}</p>
            </div>

            <form class="filter" method="GET">
                <label for="type">Filter Type:</label>
                <select id="type" name="type" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Debtor Name</th>
                        <th>Type</th>
                        <th>Terms</th>
                        <th>Principal</th>
                        <th>Balance</th>
                        <th><span class="sr-only">Action</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr>
                            <td>{{ $loan->id }}</td>
                            <td>
                                @if ($loan->debtor)
                                    {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $loan->type }}</td>
                            <td>{{ $loan->terms }}</td>
                            <td>₱{{ number_format((float) $loan->principal, 2) }}</td>
                            <td>₱{{ number_format((float) $loan->principal, 2) }}</td>
                            <td class="action">
                                @if ($loan->debtor)
                                    <a href="{{ route('debtors.show', $loan->debtor) }}" aria-label="View loan {{ $loan->id }}">#</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">No loans to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>
