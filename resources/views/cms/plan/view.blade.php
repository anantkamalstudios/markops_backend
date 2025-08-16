@extends('layouts.app')

@section('content')
    <div class="container">
        {{-- Plans List --}}
        {{-- <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Plans</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($items->count())
                    <div class="row">
                        @foreach ($items as $item)
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $item->plan_name }}</h5>
                                        <h6 class="card-subtitle mb-2 text-muted">
                                            Payment Option: {{ ucfirst($item->payment_option) }}
                                        </h6>
                                        @if ($item->payment_option === 'paid')
                                            <p>
                                                @if ($item->monthly_price)
                                                    <strong>Monthly:</strong> ${{ $item->monthly_price }}<br>
                                                @endif
                                                @if ($item->yearly_price)
                                                    <strong>Yearly:</strong> ${{ $item->yearly_price }}
                                                @endif
                                            </p>
                                        @else
                                            <p><strong>Free Plan</strong></p>
                                        @endif

                                        <p>{{ $item->description }}</p>
                                        <div>{!! $item->features !!}</div>
                                    </div>
                                    <div class="card-footer">
                                        <a href="{{ route('cms.plan.view', ['edit' => $item->id]) }}" title="Edit"
                                            style="color: #0d6efd; font-size: 1.2rem; text-decoration: none;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('cms.plan.delete') }}" method="POST"
                                            style="display:inline-block; margin-left: 10px;"
                                            onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <button type="submit" title="Delete"
                                                style="border:none; background:none; padding:0; color: #dc3545; font-size: 1.2rem; cursor: pointer;">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>No plans found.</p>
                @endif
            </div>
        </div> --}}


        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Plans</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($items->count())
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Plan Name</th>
                                    <th>Payment Option</th>
                                    <th>Monthly Price ($)
                                    <th>Yearly Price ($)</th>
                                    <th>Description</th>
                                    <th style="width: 100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td>{{ $item->plan_name }}</td>
                                        <td>{{ ucfirst($item->payment_option) }}</td>
                                        <td>
                                            @if ($item->payment_option === 'paid' && $item->monthly_price)
                                                ${{ $item->monthly_price }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->payment_option === 'paid' && $item->yearly_price)
                                                ${{ $item->yearly_price }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>{{ $item->description }}</td>
                                        {{-- <td>{!! $item->features !!}</td> --}}
                                        <td>
                                            <a href="{{ route('cms.plan.view', ['edit' => $item->id]) }}" title="Edit"
                                                class="text-primary me-2" style="font-size: 1.2rem;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('cms.plan.delete') }}" method="POST"
                                                style="display:inline-block;" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="id" value="{{ $item->id }}">
                                                <button type="submit" title="Delete"
                                                    style="border:none; background:none; padding:0; color: #dc3545; font-size: 1.2rem; cursor: pointer;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>No plans found.</p>
                @endif
            </div>
        </div>


        {{-- Add/Edit Plan Form --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $editItem ? 'Edit Plan' : 'Add Plan' }}</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('cms.plan.storeOrUpdate') }}" method="POST">
                    @csrf
                    @if ($editItem)
                        <input type="hidden" name="id" value="{{ $editItem->id }}">
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Plan Name</label>
                        <input type="text" name="plan_name" class="form-control"
                            value="{{ old('plan_name', $editItem->plan_name ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Payment Option</label>
                        <select name="payment_option" id="payment_option" class="form-select" required>
                            <option value="paid"
                                {{ old('payment_option', $editItem->payment_option ?? '') == 'paid' ? 'selected' : '' }}>
                                Paid</option>
                            <option value="free"
                                {{ old('payment_option', $editItem->payment_option ?? '') == 'free' ? 'selected' : '' }}>
                                Free</option>
                        </select>
                    </div>

                    <div class="mb-3" id="monthly_price_container">
                        <label class="form-label">Monthly Price ($)</label>
                        <input type="number" step="0.01" name="monthly_price" id="monthly_price" class="form-control"
                            value="{{ old('monthly_price', $editItem->monthly_price ?? '') }}">
                    </div>

                    <div class="mb-3" id="yearly_price_container">
                        <label class="form-label">Yearly Price ($)</label>
                        <input type="number" step="0.01" name="yearly_price" id="yearly_price" class="form-control"
                            value="{{ old('yearly_price', $editItem->yearly_price ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $editItem->description ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Features</label>
                        <textarea name="features" class="form-control summernote" rows="5">{{ old('features', $editItem->features ?? '') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ $editItem ? 'Update Plan' : 'Add Plan' }}</button>
                    @if ($editItem)
                        <a href="{{ route('cms.plan.view') }}" class="btn btn-secondary">Cancel</a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePriceFields() {
            const paymentOption = document.getElementById('payment_option').value;
            const monthlyContainer = document.getElementById('monthly_price_container');
            const yearlyContainer = document.getElementById('yearly_price_container');

            if (paymentOption === 'free') {
                monthlyContainer.style.display = 'none';
                yearlyContainer.style.display = 'none';
            } else {
                monthlyContainer.style.display = 'block';
                yearlyContainer.style.display = 'block';
            }
        }

        document.getElementById('payment_option').addEventListener('change', togglePriceFields);

        document.addEventListener('DOMContentLoaded', function() {
            togglePriceFields();
        });
    </script>
@endsection
