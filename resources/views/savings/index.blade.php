@extends('layout')

@section('title', 'Savings Goals')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="fas fa-piggy-bank me-2"></i>Savings Goals</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createGoalModal">
        <i class="fas fa-plus me-2"></i>Create Goal
    </button>
</div>

<div class="row">
    @forelse($goals as $goal)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="fs-1">{{ $goal->icon }}</span>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <button class="dropdown-item" data-bs-toggle="modal" 
                                            data-bs-target="#addMoneyModal{{ $goal->id }}">
                                        <i class="fas fa-plus-circle text-success me-2"></i>Add Money
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('savings.destroy', $goal) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger"
                                                onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash me-2"></i>Delete
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <h5 class="card-title">{{ $goal->name }}</h5>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Progress</span>
                            <span class="badge {{ $goal->is_completed ? 'bg-success' : 'bg-primary' }}">
                                {{ number_format($goal->progress_percentage, 0) }}%
                            </span>
                        </div>
                        <div class="progress mb-2" style="height: 12px;">
                            <div class="progress-bar {{ $goal->is_completed ? 'bg-success' : '' }}" 
                                 style="width: {{ $goal->progress_percentage }}%"></div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">
                                Rp {{ number_format($goal->current_amount, 0, ',', '.') }}
                            </small>
                            <small class="text-muted">
                                Rp {{ number_format($goal->target_amount, 0, ',', '.') }}
                            </small>
                        </div>
                    </div>

                    @if($goal->target_date)
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                Target: {{ $goal->target_date->format('M d, Y') }}
                            </small>
                        </div>
                    @endif

                    @if(!$goal->is_completed)
                        <div class="alert alert-info mb-0 py-2">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                Remaining: Rp {{ number_format($goal->remaining_amount, 0, ',', '.') }}
                            </small>
                        </div>
                    @else
                        <div class="alert alert-success mb-0 py-2">
                            <small>
                                <i class="fas fa-check-circle me-1"></i>
                                Goal Completed! 🎉
                            </small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Add Money Modal for this goal -->
        <div class="modal fade" id="addMoneyModal{{ $goal->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <span class="me-2">{{ $goal->icon }}</span>
                            Add Money to {{ $goal->name }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('savings.add-money', $goal) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Amount (Rp)</label>
                                <input type="number" name="amount" class="form-control" 
                                       step="0.01" min="0" 
                                       placeholder="Enter amount to add" required>
                            </div>
                            <div class="alert alert-info">
                                <small>
                                    Current: Rp {{ number_format($goal->current_amount, 0, ',', '.') }}<br>
                                    Target: Rp {{ number_format($goal->target_amount, 0, ',', '.') }}<br>
                                    Remaining: Rp {{ number_format($goal->remaining_amount, 0, ',', '.') }}
                                </small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Add Money</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-piggy-bank fa-3x mb-3 text-muted opacity-50"></i>
                    <h5 class="text-muted">No Savings Goals Yet</h5>
                    <p class="text-muted mb-4">Start saving for your dreams by creating a savings goal!</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createGoalModal">
                        <i class="fas fa-plus me-2"></i>Create Your First Goal
                    </button>
                </div>
            </div>
        </div>
    @endforelse
</div>

<!-- Create Goal Modal -->
<div class="modal fade" id="createGoalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-bullseye me-2"></i>Create Savings Goal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('savings.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Goal Name</label>
                        <input type="text" name="name" class="form-control" 
                               placeholder="e.g., New Laptop, Vacation, Emergency Fund" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Target Amount (Rp)</label>
                        <input type="number" name="target_amount" class="form-control" 
                               step="0.01" min="0" placeholder="e.g., 10000000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Target Date (Optional)</label>
                        <input type="date" name="target_date" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon</label>
                        <div class="d-flex flex-wrap gap-2">
                            <input type="radio" class="btn-check" name="icon" id="icon1" value="🎯" checked>
                            <label class="btn btn-outline-primary" for="icon1">🎯</label>

                            <input type="radio" class="btn-check" name="icon" id="icon2" value="💰">
                            <label class="btn btn-outline-primary" for="icon2">💰</label>

                            <input type="radio" class="btn-check" name="icon" id="icon3" value="🏠">
                            <label class="btn btn-outline-primary" for="icon3">🏠</label>

                            <input type="radio" class="btn-check" name="icon" id="icon4" value="🚗">
                            <label class="btn btn-outline-primary" for="icon4">🚗</label>

                            <input type="radio" class="btn-check" name="icon" id="icon5" value="✈️">
                            <label class="btn btn-outline-primary" for="icon5">✈️</label>

                            <input type="radio" class="btn-check" name="icon" id="icon6" value="💍">
                            <label class="btn btn-outline-primary" for="icon6">💍</label>

                            <input type="radio" class="btn-check" name="icon" id="icon7" value="📱">
                            <label class="btn btn-outline-primary" for="icon7">📱</label>

                            <input type="radio" class="btn-check" name="icon" id="icon8" value="🎓">
                            <label class="btn btn-outline-primary" for="icon8">🎓</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Goal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
