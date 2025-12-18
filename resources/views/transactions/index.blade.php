@extends('layout')

@section('title', 'Transactions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="fas fa-exchange-alt me-2"></i>All Transactions</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
        <i class="fas fa-plus me-2"></i>Add Transaction
    </button>
</div>

<div class="card">
    <div class="card-body">
        @forelse($transactions as $transaction)
            <div class="transaction-item d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center flex-grow-1">
                    <div class="category-icon {{ $transaction->type == 'income' ? 'income-bg' : 'expense-bg' }} me-3">
                        @if($transaction->type == 'income')
                            💰
                        @else
                            @switch($transaction->category)
                                @case('Food') 🍕 @break
                                @case('Transport') 🚗 @break
                                @case('Shopping') 🛍️ @break
                                @case('Bills') 💡 @break
                                @case('Entertainment') 🎮 @break
                                @case('Health') 🏥 @break
                                @case('Education') 📚 @break
                                @default 📦
                            @endswitch
                        @endif
                    </div>
                    <div>
                        <h6 class="mb-0">{{ $transaction->category }}</h6>
                        <small class="text-muted">{{ $transaction->date->format('M d, Y') }}</small>
                        @if($transaction->description)
                            <div><small class="text-muted">{{ Str::limit($transaction->description, 50) }}</small></div>
                        @endif
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <h5 class="mb-0 me-3 {{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                        {{ $transaction->type == 'income' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    </h5>
                    <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                <p>No transactions yet. Start adding your first transaction!</p>
            </div>
        @endforelse

        @if($transactions->hasPages())
            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add Transaction Modal -->
<div class="modal fade" id="addTransactionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select" id="transactionType" required>
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" id="categorySelect" required>
                            <option value="Salary">💼 Salary</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount (Rp)</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (Optional)</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Transaction</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('transactionType').addEventListener('change', function() {
    const categorySelect = document.getElementById('categorySelect');
    const type = this.value;
    
    if (type === 'income') {
        categorySelect.innerHTML = `
            <option value="Salary">💼 Salary</option>
            <option value="Business">💰 Business</option>
            <option value="Investment">📈 Investment</option>
            <option value="Gift">🎁 Gift</option>
            <option value="Other">📦 Other</option>
        `;
    } else {
        categorySelect.innerHTML = `
            <option value="Food">🍕 Food</option>
            <option value="Transport">🚗 Transport</option>
            <option value="Shopping">🛍️ Shopping</option>
            <option value="Bills">💡 Bills</option>
            <option value="Entertainment">🎮 Entertainment</option>
            <option value="Health">🏥 Health</option>
            <option value="Education">📚 Education</option>
            <option value="Other">📦 Other</option>
        `;
    }
});
</script>
@endpush
@endsection
