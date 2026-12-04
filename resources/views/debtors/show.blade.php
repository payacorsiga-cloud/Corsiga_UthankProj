<x-layouts.app title="View Debtor">
    <div class="details-page">
        <a class="back-link" href="{{ route('debtors.index') }}">← Back to Debtors</a>

        <h1>Debtor Details</h1>

        <div class="details-grid">
            <section class="details-card">
                <h2>Debtor Info</h2>
                <dl class="details-list">
                    <div>
                        <dt>Name</dt>
                        <dd>{{ $debtor->fname }} {{ $debtor->lname }}</dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd>{{ $debtor->email }}</dd>
                    </div>
                    <div>
                        <dt>Cell Number</dt>
                        <dd>{{ $debtor->cell_n }}</dd>
                    </div>
                    <div>
                        <dt>Occupation</dt>
                        <dd>{{ $debtor->occupation }}</dd>
                    </div>
                    <div>
                        <dt>Address</dt>
                        <dd>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                    </div>
                    <div>
                        <dt>Reference</dt>
                        <dd>{{ $debtor->reference }} — {{ $debtor->reference_no }}</dd>
                    </div>
                    <div>
                        <dt>Credit Limit</dt>
                        <dd>₱{{ number_format((float) $debtor->credit_limit, 2) }}</dd>
                    </div>
                </dl>
            </section>

            <section class="details-card">
                <h2>Loans</h2>
                <div class="table-wrap loans-detail-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Type</th>
                                <th>Principal</th>
                                <th>Terms</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($debtor->loans as $loan)
                                <tr>
                                    <td>{{ $loan->id }}</td>
                                    <td>{{ ucfirst($loan->type) }}</td>
                                    <td>₱{{ number_format((float) $loan->principal, 2) }}</td>
                                    <td>{{ $loan->terms }}</td>
                                    <td>
                                        <span class="loan-status {{ $loan->status === 'completed' ? 'completed' : 'active' }}">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty">No loans found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>