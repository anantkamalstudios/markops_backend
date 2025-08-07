@extends('layouts.app')

@section('content')
    <div class="container">
        {{-- COMPETITORS LIST --}}
        
        <div class="card mb-4">
            
            <div class="card-header">
                <h5 class="card-title mb-0">Competitors</h5>
            </div>
            
            
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($competitors->count())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Feature / Tool</th>
                                <th>Ad Creative Library</th>
                                <th>BigSpy SocialPeta</th>
                                <th>AdSpy / PowerAdSpy</th>
                                <th>MarkOps</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($competitors as $competitor)
                                <tr>
                                    <td>{{ $competitor->featuretool }}</td>
                                    <td>{{ ucfirst($competitor->adcreativelibrary) }}</td>
                                    <td>{{ ucfirst($competitor->bigspysocialpeta) }}</td>
                                    <td>{{ ucfirst($competitor->adspypowersdspy) }}</td>
                                    <td>{{ ucfirst($competitor->markops) }}</td>
                                    <td>
                                        <a href="{{ route('cms.competitor.view', ['edit' => $competitor->id]) }}"
                                           title="Edit" style="color: #0d6efd; font-size: 1.1rem; text-decoration: none;">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('cms.competitor.delete') }}" method="POST"
                                              style="display:inline-block; margin-left: 10px;"
                                              onsubmit="return confirm('Are you sure you want to delete this competitor?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $competitor->id }}">
                                            <button type="submit" title="Delete"
                                                    style="border:none; background:none; padding:0; color: #dc3545; font-size: 1.1rem; cursor: pointer;">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>No competitors found.</p>
                @endif
            </div>
        </div>

        {{-- ADD / EDIT COMPETITOR FORM --}}
        
        
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ isset($editCompetitor) ? 'Edit Competitor' : 'Add Competitor' }}</h5>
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

                <form action="{{ route('cms.competitor.storeOrUpdate') }}" method="POST">
                    @csrf
                    @if (isset($editCompetitor))
                        <input type="hidden" name="id" value="{{ $editCompetitor->id }}">
                    @endif

                    <div class="mb-3">
                        <label for="featuretool" class="form-label">Feature / Tool</label>
                        <input type="text" name="featuretool" id="featuretool"
                               class="form-control @error('featuretool') is-invalid @enderror"
                               value="{{ old('featuretool', $editCompetitor->featuretool ?? '') }}" required>
                        @error('featuretool')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!--<div class="mb-3">-->
                    <!--    <label for="adcreativelibrary" class="form-label">Ad Creative Library</label>-->
                    <!--    <input type="text" name="adcreativelibrary" id="adcreativelibrary"-->
                    <!--           class="form-control @error('adcreativelibrary') is-invalid @enderror"-->
                    <!--           value="{{ old('adcreativelibrary', $editCompetitor->adcreativelibrary ?? '') }}" required>-->
                    <!--    @error('adcreativelibrary')-->
                    <!--        <div class="invalid-feedback">{{ $message }}</div>-->
                    <!--    @enderror-->
                    <!--</div>-->

                    <!--<div class="mb-3">-->
                    <!--    <label for="bigspysocialpeta" class="form-label">BigSpy SocialPeta</label>-->
                    <!--    <input type="text" name="bigspysocialpeta" id="bigspysocialpeta"-->
                    <!--           class="form-control @error('bigspysocialpeta') is-invalid @enderror"-->
                    <!--           value="{{ old('bigspysocialpeta', $editCompetitor->bigspysocialpeta ?? '') }}" required>-->
                    <!--    @error('bigspysocialpeta')-->
                    <!--        <div class="invalid-feedback">{{ $message }}</div>-->
                    <!--    @enderror-->
                    <!--</div>-->

                    <!--<div class="mb-3">-->
                    <!--    <label for="adspypowersdspy" class="form-label">AdSpy / PowerAdSpy</label>-->
                    <!--    <input type="text" name="adspypowersdspy" id="adspypowersdspy"-->
                    <!--           class="form-control @error('adspypowersdspy') is-invalid @enderror"-->
                    <!--           value="{{ old('adspypowersdspy', $editCompetitor->adspypowersdspy ?? '') }}" required>-->
                    <!--    @error('adspypowersdspy')-->
                    <!--        <div class="invalid-feedback">{{ $message }}</div>-->
                    <!--    @enderror-->
                    <!--</div>-->

                    <div class="mb-3">
                        <label class="form-label d-block">Ad Creative Library</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="adcreativelibrary" id="adcreativelibrary_yes" value="yes"
                                {{ old('adcreativelibrary', $editCompetitor->adcreativelibrary ?? '') == 'yes' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="adcreativelibrary_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="adcreativelibrary" id="adcreativelibrary_no" value="no"
                                {{ old('adcreativelibrary', $editCompetitor->adcreativelibrary ?? '') == 'no' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="adcreativelibrary_no">No</label>
                        </div>
                        @error('adcreativelibrary')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label d-block">BigSpy SocialPeta</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="bigspysocialpeta" id="bigspysocialpeta_yes" value="yes"
                                {{ old('bigspysocialpeta', $editCompetitor->bigspysocialpeta ?? '') == 'yes' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="bigspysocialpeta_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="bigspysocialpeta" id="bigspysocialpeta_no" value="no"
                                {{ old('bigspysocialpeta', $editCompetitor->bigspysocialpeta ?? '') == 'no' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="bigspysocialpeta_no">No</label>
                        </div>
                        @error('bigspysocialpeta')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label d-block">AdSpy / PowerAdSpy</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="adspypowersdspy" id="adspypowersdspy_yes" value="yes"
                                {{ old('adspypowersdspy', $editCompetitor->adspypowersdspy ?? '') == 'yes' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="adspypowersdspy_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="adspypowersdspy" id="adspypowersdspy_no" value="no"
                                {{ old('adspypowersdspy', $editCompetitor->adspypowersdspy ?? '') == 'no' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="adspypowersdspy_no">No</label>
                        </div>
                        @error('adspypowersdspy')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label d-block">MarkOps</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="markops" id="markops_yes" value="yes"
                                {{ old('markops', $editCompetitor->markops ?? '') == 'yes' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="markops_yes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="markops" id="markops_no" value="no"
                                {{ old('markops', $editCompetitor->markops ?? '') == 'no' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="markops_no">No</label>
                        </div>
                        @error('markops')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">{{ isset($editCompetitor) ? 'Update' : 'Add' }}</button>
                    @if (isset($editCompetitor))
                        <a href="{{ route('cms.competitor.view') }}" class="btn btn-secondary">Cancel</a>
                    @endif
                </form>
            </div>
        </div>
        
    </div>
@endsection
