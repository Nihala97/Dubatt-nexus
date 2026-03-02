@extends('admin.layouts.app')

@section('title', $page_title)

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" style="color:var(--text-muted);text-decoration:none;">Dashboard</a>
    <span style="margin:0 8px;color:var(--border);">/</span>
    <a href="{{ route('admin.suppliers.index') }}" style="color:var(--text-muted);text-decoration:none;">Suppliers</a>
    <span style="margin:0 8px;color:var(--border);">/</span>
    <strong>{{ $page_title }}</strong>
@endsection

@push('styles')
<style>
    .form-page-header { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px; }
    .form-page-header h2 { font-size:clamp(18px,2.5vw,24px); font-weight:700; color:var(--text); margin-bottom:3px; }
    .form-page-header p { font-size:13px; color:var(--text-muted); }

    .btn { display:inline-flex; align-items:center; gap:7px; padding:10px 18px; border-radius:9px;
           font-family:'Outfit',sans-serif; font-size:13.5px; font-weight:600; cursor:pointer;
           text-decoration:none; border:none; transition:all 0.2s; white-space:nowrap; }
    .btn svg { width:15px; height:15px; stroke:currentColor; flex-shrink:0; }
    .btn-primary { background:var(--green); color:#fff; }
    .btn-primary:hover { background:var(--green-dark); box-shadow:0 4px 12px rgba(26,122,58,0.25); transform:translateY(-1px); }
    .btn-outline { background:var(--white); color:var(--text-mid); border:1.5px solid var(--border); }
    .btn-outline:hover { border-color:var(--green); color:var(--green); background:var(--green-xlight); }
    .btn-sm { padding:8px 16px; font-size:13px; }

    .form-card { background:var(--white); border:1px solid var(--border); border-radius:14px; overflow:hidden; box-shadow:var(--shadow-sm); margin-bottom:20px; }
    .form-section-head { padding:14px 24px; background:var(--green-light); border-bottom:1px solid var(--border); display:flex; align-items:center; gap:10px; }
    .form-section-head svg { width:16px; height:16px; stroke:var(--green); flex-shrink:0; }
    .form-section-head span { font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--green); }
    .form-section-body { padding:28px 24px 32px; }

    .form-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(240px,1fr)); gap:20px 28px; }
    .form-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px 28px; }
    .form-grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:20px 28px; }
    .field { display:flex; flex-direction:column; }
    .field.full { grid-column:1/-1; }

    .field label { font-size:11px; font-weight:700; letter-spacing:0.8px; text-transform:uppercase; color:var(--text-mid); margin-bottom:8px; }
    .field label .req { color:var(--error); }
    .field label .opt { color:var(--text-muted); font-weight:400; text-transform:none; letter-spacing:0; font-size:11px; }

    .input-wrap { position:relative; }
    .input-wrap .ico { position:absolute; left:13px; top:50%; transform:translateY(-50%); width:15px; height:15px; stroke:var(--text-muted); pointer-events:none; }

    input[type="text"], input[type="email"], input[type="tel"], select {
        width:100%; padding:11px 14px 11px 40px; border:1.5px solid var(--border); border-radius:9px;
        background:var(--green-xlight); font-family:'Outfit',sans-serif; font-size:14px; color:var(--text);
        outline:none; appearance:none; transition:border-color 0.2s,box-shadow 0.2s,background 0.2s;
    }
    input.no-icon, select.no-icon { padding-left:14px; }
    input:focus, select:focus { border-color:var(--green); background:var(--white); box-shadow:0 0 0 4px rgba(26,122,58,0.08); }
    input.is-invalid, select.is-invalid { border-color:var(--error); }
    input::placeholder { color:var(--text-muted); }
    .select-wrap::after { content:''; position:absolute; right:13px; top:50%; transform:translateY(-50%);
                          border-left:5px solid transparent; border-right:5px solid transparent; border-top:5px solid var(--text-muted); pointer-events:none; }
    .error-msg { margin-top:5px; font-size:12px; color:var(--error); }

    .form-actions { position:sticky; bottom:0; background:var(--white); border-top:1px solid var(--border);
                    padding:16px 24px; display:flex; align-items:center; justify-content:space-between;
                    flex-wrap:wrap; gap:12px; z-index:10; box-shadow:0 -4px 16px rgba(0,0,0,0.06); }

    .optional-tag { display:inline-block; background:var(--green-light); color:var(--text-muted);
                    font-size:10px; font-weight:600; padding:2px 8px; border-radius:10px;
                    text-transform:uppercase; letter-spacing:1px; margin-left:6px; vertical-align:middle; }

    @media (max-width:768px) {
        .form-grid-2, .form-grid-3 { grid-template-columns:1fr 1fr; }
        .form-section-body { padding:20px 16px 24px; }
    }
    @media (max-width:520px) {
        .form-grid, .form-grid-2, .form-grid-3 { grid-template-columns:1fr; }
        .field.full { grid-column:auto; }
        .form-actions { flex-direction:column; align-items:stretch; }
        .form-actions .btn { justify-content:center; }
    }
</style>
@endpush

@section('content')

@php $isEdit = isset($item); @endphp

<div class="form-page-header">
    <div>
        <h2>{{ $page_title }}</h2>
        <p>{{ $isEdit ? 'Update supplier information' : 'Fill in the details to add a new supplier' }}</p>
    </div>
    <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline btn-sm">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Back to List
    </a>
</div>

<form method="POST"
    action="{{ $isEdit ? route('admin.suppliers.update', $item->id) : route('admin.suppliers.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif

    {{-- SECTION 1: Basic Info --}}
    <div class="form-card">
        <div class="form-section-head">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span>Basic Information</span>
        </div>
        <div class="form-section-body">
            <div class="form-grid-3">

                <div class="field">
                    <label for="supplier_code">Supplier Code <span class="req">*</span></label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                            <line x1="7" y1="7" x2="7.01" y2="7"/>
                        </svg>
                        <input type="text" id="supplier_code" name="supplier_code"
                            value="{{ old('supplier_code', $item->supplier_code ?? '') }}"
                            placeholder="e.g. SUP-001" required
                            class="@error('supplier_code') is-invalid @enderror">
                    </div>
                    @error('supplier_code') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="field full" style="grid-column:span 2;">
                    <label for="supplier_name">Supplier Name <span class="req">*</span></label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                        <input type="text" id="supplier_name" name="supplier_name"
                            value="{{ old('supplier_name', $item->supplier_name ?? '') }}"
                            placeholder="Full supplier name" required autofocus
                            class="@error('supplier_name') is-invalid @enderror">
                    </div>
                    @error('supplier_name') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="facts_supplier_code">
                        FACTS Supplier Code
                        <span class="optional-tag">Optional</span>
                    </label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 9h6M9 12h6M9 15h4"/>
                        </svg>
                        <input type="text" id="facts_supplier_code" name="facts_supplier_code"
                            value="{{ old('facts_supplier_code', $item->facts_supplier_code ?? '') }}"
                            placeholder="FACTS code if applicable"
                            class="@error('facts_supplier_code') is-invalid @enderror">
                    </div>
                    @error('facts_supplier_code') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="status">Status <span class="req">*</span></label>
                    <div class="input-wrap select-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <select id="status" name="status" class="@error('status') is-invalid @enderror">
                            <option value="active"   {{ old('status', $item->status ?? 'active') == 'active'   ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $item->status ?? '')       == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    @error('status') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

            </div>
        </div>
    </div>

    {{-- SECTION 2: Address --}}
    <div class="form-card">
        <div class="form-section-head">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>
            <span>Address</span>
        </div>
        <div class="form-section-body">
            <div class="form-grid-2">

                <div class="field">
                    <label for="country">Country <span class="req">*</span></label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="2" y1="12" x2="22" y2="12"/>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                        </svg>
                        <input type="text" id="country" name="country"
                            value="{{ old('country', $item->country ?? '') }}"
                            placeholder="e.g. United Arab Emirates" required
                            class="@error('country') is-invalid @enderror">
                    </div>
                    @error('country') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="city">City <span class="req">*</span></label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <input type="text" id="city" name="city"
                            value="{{ old('city', $item->city ?? '') }}"
                            placeholder="e.g. Dubai" required
                            class="@error('city') is-invalid @enderror">
                    </div>
                    @error('city') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <label for="address_1">Address Line 1 <span class="req">*</span></label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <input type="text" id="address_1" name="address_1"
                            value="{{ old('address_1', $item->address_1 ?? '') }}"
                            placeholder="Street, building, area..." required
                            class="@error('address_1') is-invalid @enderror">
                    </div>
                    @error('address_1') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <label for="address_2">
                        Address Line 2
                        <span class="optional-tag">Optional</span>
                    </label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <input type="text" id="address_2" name="address_2"
                            value="{{ old('address_2', $item->address_2 ?? '') }}"
                            placeholder="Apartment, suite, P.O. Box... (optional)"
                            class="@error('address_2') is-invalid @enderror">
                    </div>
                    @error('address_2') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

            </div>
        </div>
    </div>

    {{-- SECTION 3: Contact --}}
    <div class="form-card">
        <div class="form-section-head">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 8.77 19.79 19.79 0 0 1 1.49 3a2 2 0 0 1 1.94-2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.9a16 16 0 0 0 6.29 6.29l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
            </svg>
            <span>Contact Details</span>
        </div>
        <div class="form-section-body">
            <div class="form-grid-2">

                <div class="field">
                    <label for="contact_number">
                        Contact Number
                        <span class="optional-tag">Optional</span>
                    </label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 8.77 19.79 19.79 0 0 1 1.49 3a2 2 0 0 1 1.94-2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.9a16 16 0 0 0 6.29 6.29l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        <input type="tel" id="contact_number" name="contact_number"
                            value="{{ old('contact_number', $item->contact_number ?? '') }}"
                            placeholder="+971 XX XXX XXXX"
                            class="@error('contact_number') is-invalid @enderror">
                    </div>
                    @error('contact_number') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="supplier_email">
                        Email Address
                        <span class="optional-tag">Optional</span>
                    </label>
                    <div class="input-wrap">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                        <input type="email" id="supplier_email" name="supplier_email"
                            value="{{ old('supplier_email', $item->supplier_email ?? '') }}"
                            placeholder="supplier@company.com"
                            class="@error('supplier_email') is-invalid @enderror">
                    </div>
                    @error('supplier_email') <div class="error-msg">{{ $message }}</div> @enderror
                </div>

            </div>
        </div>
    </div>

    {{-- STICKY FOOTER --}}
    <div class="form-actions">
        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline btn-sm">Cancel</a>
        <button type="submit" class="btn btn-primary btn-sm">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/>
                <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
            </svg>
            {{ $isEdit ? 'Save Changes' : 'Create Supplier' }}
        </button>
    </div>

</form>
@endsection