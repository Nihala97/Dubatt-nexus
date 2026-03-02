@extends('admin.layouts.app')

@section('title', 'Suppliers')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" style="color:var(--text-muted);text-decoration:none;">Dashboard</a>
    <span style="margin:0 8px;color:var(--border);">/</span>
    <strong>Suppliers</strong>
@endsection

@push('styles')
<style>
    .page-header {
        display: flex; align-items: center;
        justify-content: space-between;
        margin-bottom: 20px; flex-wrap: wrap; gap: 12px;
    }
    .page-header h2 { font-size: clamp(18px,2.5vw,24px); font-weight:700; color:var(--text); margin-bottom:3px; }
    .page-header p  { font-size:13px; color:var(--text-muted); }

    .btn { display:inline-flex; align-items:center; gap:7px; padding:10px 18px; border-radius:9px;
           font-family:'Outfit',sans-serif; font-size:13.5px; font-weight:600; cursor:pointer;
           text-decoration:none; border:none; transition:all 0.2s; white-space:nowrap; }
    .btn svg { width:15px; height:15px; stroke:currentColor; flex-shrink:0; }
    .btn-primary { background:var(--green); color:#fff; }
    .btn-primary:hover { background:var(--green-dark); box-shadow:0 4px 12px rgba(26,122,58,0.25); transform:translateY(-1px); }
    .btn-outline { background:var(--white); color:var(--text-mid); border:1.5px solid var(--border); }
    .btn-outline:hover { border-color:var(--green); color:var(--green); background:var(--green-xlight); }
    .btn-sm { padding:7px 14px; font-size:12.5px; }

    .search-row { display:flex; align-items:center; gap:12px; margin-bottom:16px; flex-wrap:wrap; }
    .search-wrap { position:relative; flex:1; min-width:200px; }
    .search-wrap svg { position:absolute; left:12px; top:50%; transform:translateY(-50%); width:16px; height:16px; stroke:var(--text-muted); pointer-events:none; }
    .search-wrap input { width:100%; padding:10px 12px 10px 40px; border:1.5px solid var(--border); border-radius:9px;
                         background:var(--white); font-family:'Outfit',sans-serif; font-size:13.5px; color:var(--text); outline:none; transition:border-color 0.2s; }
    .search-wrap input:focus { border-color:var(--green); }
    .search-wrap input::placeholder { color:var(--text-muted); }

    .table-card { background:var(--white); border:1px solid var(--border); border-radius:14px; overflow:hidden; box-shadow:var(--shadow-sm); }
    .table-card-header { padding:14px 20px; display:flex; align-items:center; justify-content:space-between;
                         border-bottom:1px solid var(--border); background:var(--green-xlight); flex-wrap:wrap; gap:8px; }
    .table-count { font-size:13px; color:var(--text-muted); }
    .table-count strong { color:var(--text); }
    .table-responsive { overflow-x:auto; }

    table { width:100%; border-collapse:collapse; font-size:13.5px; }
    thead th { padding:12px 16px; text-align:left; font-size:11px; font-weight:700; letter-spacing:0.8px;
               text-transform:uppercase; color:var(--text-muted); border-bottom:1px solid var(--border); white-space:nowrap; }
    tbody tr { border-bottom:1px solid var(--green-xlight); transition:background 0.15s; }
    tbody tr:last-child { border-bottom:none; }
    tbody tr:hover { background:var(--green-xlight); }
    tbody td { padding:13px 16px; color:var(--text); vertical-align:middle; }
    td.muted { color:var(--text-muted); font-size:13px; }

    .badge { display:inline-flex; align-items:center; gap:5px; padding:4px 10px; border-radius:20px;
             font-size:11px; font-weight:700; letter-spacing:0.4px; white-space:nowrap; }
    .badge::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; flex-shrink:0; }
    .badge-active   { background:#d1fae5; color:#065f46; }
    .badge-inactive { background:#fee2e2; color:#991b1b; }

    .action-wrap { position:relative; display:inline-block; }
    .btn-dots { background:none; border:1.5px solid var(--border); border-radius:7px; width:32px; height:32px;
                display:flex; align-items:center; justify-content:center; cursor:pointer; color:var(--text-muted); transition:all 0.15s; }
    .btn-dots:hover { border-color:var(--green); color:var(--green); background:var(--green-xlight); }
    .btn-dots svg { width:16px; height:16px; stroke:currentColor; }
    .dropdown-menu { display:none; position:absolute; right:0; top:calc(100% + 6px); background:var(--white);
                     border:1px solid var(--border); border-radius:10px; box-shadow:0 8px 24px rgba(0,0,0,0.10);
                     min-width:150px; z-index:50; overflow:hidden; animation:dropIn 0.15s ease; }
    @keyframes dropIn { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
    .dropdown-menu.show { display:block; }
    .dropdown-item { display:flex; align-items:center; gap:9px; padding:10px 16px; font-size:13.5px; color:var(--text);
                     text-decoration:none; transition:background 0.15s; cursor:pointer; border:none; background:none;
                     width:100%; font-family:'Outfit',sans-serif; }
    .dropdown-item:hover { background:var(--green-xlight); color:var(--green); }
    .dropdown-item svg { width:15px; height:15px; stroke:currentColor; flex-shrink:0; }
    .dropdown-item.danger { color:var(--error); }
    .dropdown-item.danger:hover { background:#fff1f2; }
    .dropdown-divider { height:1px; background:var(--border); margin:4px 0; }

    .address-line { font-size:12px; color:var(--text-muted); margin-top:2px; }

    .pagination-wrap { padding:14px 20px; border-top:1px solid var(--border); display:flex; align-items:center;
                       justify-content:space-between; flex-wrap:wrap; gap:12px; background:var(--green-xlight); }
    .pagination-info { font-size:13px; color:var(--text-muted); }
    .pagination { display:flex; gap:4px; }
    .pagination a, .pagination span { display:inline-flex; align-items:center; justify-content:center;
                                       width:34px; height:34px; border-radius:8px; font-size:13px; font-weight:500;
                                       text-decoration:none; border:1px solid var(--border); color:var(--text-mid); transition:all 0.15s; }
    .pagination a:hover { border-color:var(--green); color:var(--green); background:var(--green-xlight); }
    .pagination .active { background:var(--green); color:#fff; border-color:var(--green); }
    .pagination .disabled { opacity:0.4; pointer-events:none; }

    .empty-state { text-align:center; padding:60px 20px; }
    .empty-state svg { width:56px; height:56px; stroke:var(--green-mid); margin:0 auto 16px; display:block; }
    .empty-state h3 { font-size:16px; font-weight:600; color:var(--text); margin-bottom:6px; }
    .empty-state p { font-size:13px; color:var(--text-muted); margin-bottom:20px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h2>Suppliers</h2>
        <p>Manage all supplier records and contact details</p>
    </div>
    <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        New Supplier
    </a>
</div>

<div class="search-row">
    <form method="GET" action="{{ route('admin.suppliers.index') }}" class="search-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, code, city, email...">
    </form>
    <form method="GET" action="{{ route('admin.suppliers.index') }}">
        @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
        <select name="status" onchange="this.form.submit()"
            style="padding:10px 14px;border:1.5px solid var(--border);border-radius:9px;font-family:'Outfit',sans-serif;font-size:13.5px;background:var(--white);color:var(--text);outline:none;cursor:pointer;">
            <option value="">All Status</option>
            <option value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </form>
</div>

<div class="table-card">
    <div class="table-card-header">
        <span class="table-count">
            Showing <strong>{{ $suppliers->count() }}</strong> of <strong>{{ $suppliers->total() }}</strong> suppliers
        </span>
    </div>
    <div class="table-responsive">
        @if($suppliers->isEmpty())
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <h3>No suppliers found</h3>
            <p>Start by adding your first supplier.</p>
            <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary btn-sm">Add Supplier</a>
        </div>
        @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Code</th>
                    <th>Supplier Name</th>
                    <th>Address</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th style="width:48px;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($suppliers as $i => $supplier)
                <tr>
                    <td class="muted">{{ $suppliers->firstItem() + $i }}</td>
                    <td><strong>{{ $supplier->supplier_code }}</strong></td>
                    <td>
                        {{ $supplier->supplier_name }}
                        @if($supplier->facts_supplier_code)
                            <div class="address-line">FACTS: {{ $supplier->facts_supplier_code }}</div>
                        @endif
                    </td>
                    <td>
                        {{ $supplier->address_1 }}
                        @if($supplier->address_2)
                            <div class="address-line">{{ $supplier->address_2 }}</div>
                        @endif
                        <div class="address-line">{{ collect([$supplier->city, $supplier->country])->filter()->implode(', ') }}</div>
                    </td>
                    <td class="muted">{{ $supplier->contact_number ?? '—' }}</td>
                    <td class="muted">{{ $supplier->supplier_email ?? '—' }}</td>
                    <td>
                        @if($supplier->status === 'active')
                            <span class="badge badge-active">Active</span>
                        @else
                            <span class="badge badge-inactive">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-wrap">
                            <button class="btn-dots" onclick="toggleDropdown({{ $supplier->id }}, event)">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/>
                                </svg>
                            </button>
                            <div class="dropdown-menu" id="dropdown-{{ $supplier->id }}">
                                <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" class="dropdown-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    Edit
                                </a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier->id) }}"
                                    onsubmit="return confirm('Remove this supplier?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="dropdown-item danger">
                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                            <path d="M10 11v6M14 11v6"/>
                                        </svg>
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    @if($suppliers->hasPages())
    <div class="pagination-wrap">
        <div class="pagination-info">Page {{ $suppliers->currentPage() }} of {{ $suppliers->lastPage() }}</div>
        <div class="pagination">
            @if($suppliers->onFirstPage())
                <span class="disabled">&laquo;</span>
            @else
                <a href="{{ $suppliers->previousPageUrl() }}">&laquo;</a>
            @endif
            @foreach($suppliers->getUrlRange(max(1,$suppliers->currentPage()-2), min($suppliers->lastPage(),$suppliers->currentPage()+2)) as $page => $url)
                @if($page == $suppliers->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach
            @if($suppliers->hasMorePages())
                <a href="{{ $suppliers->nextPageUrl() }}">&raquo;</a>
            @else
                <span class="disabled">&raquo;</span>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function toggleDropdown(id, e) {
        e.stopPropagation();
        const menu = document.getElementById('dropdown-' + id);
        const isOpen = menu.classList.contains('show');
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
        if (!isOpen) menu.classList.add('show');
    }
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
    });
    let t;
    const si = document.querySelector('.search-wrap input');
    if (si) si.addEventListener('input', () => { clearTimeout(t); t = setTimeout(() => si.closest('form').submit(), 600); });
</script>
@endpush