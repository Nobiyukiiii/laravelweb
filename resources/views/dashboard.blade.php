@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Main Content -->
    <div class="col-lg-12">
        <!-- Balance Card -->
        <div class="balance-card mb-4 animate__animated animate__fadeInDown">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-1 opacity-75">Total Balance</p>
                    <h1 class="display-4 fw-bold mb-0">Rp {{ number_format($balance, 0, ',', '.') }}</h1>
                </div>
                <div class="col-md-6">
                    <div class="row mt-3 mt-md-0">
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-arrow-up me-2"></i>
                                    <small>Income</small>
                                </div>
                                <h5 class="mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-arrow-down me-2"></i>
                                    <small>Expense</small>
                                </div>
                                <h5 class="mb-0">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-md-3 col-6 mb-3">
                <button class="btn btn-success w-100 py-3" data-bs-toggle="modal" data-bs-target="#addIncomeModal">
                    <i class="fas fa-plus-circle fa-2x mb-2"></i>
                    <div>Add Income</div>
                </button>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <button class="btn btn-danger w-100 py-3" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                    <i class="fas fa-minus-circle fa-2x mb-2"></i>
                    <div>Add Expense</div>
                </button>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <a href="{{ route('savings.index') }}" class="btn btn-info w-100 py-3 text-white">
                    <i class="fas fa-piggy-bank fa-2x mb-2"></i>
                    <div>Savings Goal</div>
                </a>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <a href="{{ route('transactions.index') }}" class="btn btn-primary w-100 py-3">
                    <i class="fas fa-list fa-2x mb-2"></i>
                    <div>All Transactions</div>
                </a>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-4">
                <div class="card animate__animated animate__fadeInUp">
                    <div class="card-header">
                        <h5 class="card-title">
                            <i class="fas fa-chart-line me-2 text-primary"></i>Income vs Expense (Last 6 Months)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <div class="card-header">
                        <h5 class="card-title">
                            <i class="fas fa-chart-pie me-2 text-primary"></i>Expense by Category
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions & Savings Goals -->
        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="card animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title">
                            <i class="fas fa-history me-2 text-primary"></i>Recent Transactions
                        </h5>
                        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        @forelse($recentTransactions as $transaction)
                            <div class="transaction-item d-flex align-items-center">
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
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ $transaction->category }}</h6>
                                    <small class="text-muted">{{ $transaction->date->format('M d, Y') }}</small>
                                </div>
                                <div class="text-end">
                                    <h6 class="mb-0 {{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                                        {{ $transaction->type == 'income' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </h6>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                <p>No transactions yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            
            <div class="col-lg-5 mb-4">
                <div class="card animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title">
                            <i class="fas fa-bullseye me-2 text-primary"></i>Savings Goals
                        </h5>
                        <a href="{{ route('savings.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        @forelse($savingsGoals->take(3) as $goal)
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <div>
                                        <span class="fs-4">{{ $goal->icon }}</span>
                                        <strong class="ms-2">{{ $goal->name }}</strong>
                                    </div>
                                    <span class="badge bg-primary">{{ number_format($goal->progress_percentage, 0) }}%</span>
                                </div>
                                <div class="progress mb-1">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: {{ $goal->progress_percentage }}%"></div>
                                </div>
                                <small class="text-muted">
                                    Rp {{ number_format($goal->current_amount, 0, ',', '.') }} / 
                                    Rp {{ number_format($goal->target_amount, 0, ',', '.') }}
                                </small>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-piggy-bank fa-3x mb-3 opacity-50"></i>
                                <p>No savings goals yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Income Modal -->
<div class="modal fade" id="addIncomeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle text-success me-2"></i>Add Income</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="income">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="Salary">💼 Salary</option>
                            <option value="Business">💰 Business</option>
                            <option value="Investment">📈 Investment</option>
                            <option value="Gift">🎁 Gift</option>
                            <option value="Other">📦 Other</option>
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
                    <button type="submit" class="btn btn-success">Add Income</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Expense Modal -->
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-minus-circle text-danger me-2"></i>Add Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="expense">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="Food">🍕 Food</option>
                            <option value="Transport">🚗 Transport</option>
                            <option value="Shopping">🛍️ Shopping</option>
                            <option value="Bills">💡 Bills</option>
                            <option value="Entertainment">🎮 Entertainment</option>
                            <option value="Health">🏥 Health</option>
                            <option value="Education">📚 Education</option>
                            <option value="Other">📦 Other</option>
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
                    <button type="submit" class="btn btn-danger">Add Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Monthly Income vs Expense Chart
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
const monthlyData = @json($monthlyData);

new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: monthlyData.map(d => d.month),
        datasets: [{
            label: 'Income',
            data: monthlyData.map(d => d.income),
            borderColor: '#00D09E',
            backgroundColor: 'rgba(0, 208, 158, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Expense',
            data: monthlyData.map(d => d.expense),
            borderColor: '#FF6B6B',
            backgroundColor: 'rgba(255, 107, 107, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Expense by Category Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
const categoryData = @json($expenseByCategory);

new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: categoryData.map(d => d.category),
        datasets: [{
            data: categoryData.map(d => d.total),
            backgroundColor: [
                '#FF6B6B',
                '#4ECDC4',
                '#45B7D1',
                '#FFA07A',
                '#98D8C8',
                '#F7DC6F',
                '#BB8FCE',
                '#85C1E2'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
            }
        }
    }
});
</script>
@endpush
@endsection
