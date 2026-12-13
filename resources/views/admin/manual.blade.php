@extends('admin.layouts.app')

@section('panel')
<div class="manual-toolbar card mb-4">
    <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h5 class="mb-1"><i class="las la-book-open text--primary"></i> Vista Hotel Management User Manual</h5>
            <p class="text-muted mb-0">Operational guidance for administrators and authorized staff.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline--primary" id="manualExpandAll">
                <i class="las la-list"></i> Contents
            </button>
            <button type="button" class="btn btn--primary" onclick="window.print()">
                <i class="las la-print"></i> Print Manual
            </button>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-3 d-print-none">
        <div class="card manual-nav-card">
            <div class="card-header">
                <h6 class="mb-0">On this page</h6>
            </div>
            <div class="card-body">
                <input type="search" id="manualSearch" class="form-control mb-3" placeholder="Search the manual...">
                <nav id="manualToc" class="manual-toc"></nav>
            </div>
        </div>
    </div>

    <div class="col-xl-9">
        <article class="card manual-document">
            <div class="card-body p-4 p-lg-5" id="manualContent">
                {!! $manual !!}
            </div>
        </article>
    </div>
</div>
@endsection

@push('style')
<style>
    .manual-nav-card { position: sticky; top: 90px; max-height: calc(100vh - 110px); overflow: auto; }
    .manual-toc a { display: block; padding: 7px 10px; color: #52606d; border-left: 2px solid #e5e7eb; font-size: 13px; }
    .manual-toc a:hover, .manual-toc a.active { color: var(--primary); border-left-color: var(--primary); background: #f8fafc; }
    .manual-toc .toc-h3 { padding-left: 22px; font-size: 12px; }
    .manual-document { border: 0; box-shadow: 0 4px 24px rgba(15, 23, 42, .06); }
    .manual-document h1 { color: #1e293b; font-size: 30px; margin-bottom: 8px; }
    .manual-document h2 { color: #1e3a5f; font-size: 23px; margin-top: 42px; padding-bottom: 10px; border-bottom: 1px solid #e5e7eb; }
    .manual-document h3 { color: #334155; font-size: 18px; margin-top: 28px; }
    .manual-document h4 { color: #475569; font-size: 15px; margin-top: 22px; }
    .manual-document p, .manual-document li { line-height: 1.75; color: #475569; }
    .manual-document table { width: 100%; margin: 18px 0 26px; border-collapse: collapse; }
    .manual-document th, .manual-document td { border: 1px solid #dbe2ea; padding: 10px 12px; vertical-align: top; }
    .manual-document th { background: #f1f5f9; color: #1e293b; }
    .manual-document blockquote { margin: 18px 0; padding: 12px 18px; border-left: 4px solid #3b82f6; background: #eff6ff; color: #334155; }
    .manual-document code { color: #9f1239; background: #fff1f2; padding: 2px 5px; border-radius: 4px; }
    .manual-highlight { background: #fff7cc; border-radius: 3px; }
    @media print {
        .sidebar, .top-nav-bg, .breadcrumb-plugins, .manual-toolbar, .page-title, .navbar-wrapper { display: none !important; }
        .page-wrapper, .body-wrapper, .container-fluid { margin: 0 !important; padding: 0 !important; }
        .manual-document { box-shadow: none; }
        .manual-document h2 { page-break-before: auto; }
        .manual-document table, .manual-document blockquote { page-break-inside: avoid; }
    }
</style>
@endpush

@push('script')
<script>
    (function () {
        const content = document.getElementById('manualContent');
        const toc = document.getElementById('manualToc');
        const search = document.getElementById('manualSearch');
        const headings = content.querySelectorAll('h2, h3');

        headings.forEach((heading, index) => {
            const id = heading.id || `manual-section-${index + 1}`;
            heading.id = id;
            const link = document.createElement('a');
            link.href = `#${id}`;
            link.textContent = heading.textContent;
            link.className = heading.tagName === 'H3' ? 'toc-h3' : 'toc-h2';
            toc.appendChild(link);
        });

        search.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();
            content.querySelectorAll('.manual-highlight').forEach(node => node.classList.remove('manual-highlight'));
            if (!query) return;

            const match = Array.from(content.querySelectorAll('h2, h3, h4, p, li, td'))
                .find(node => node.textContent.toLowerCase().includes(query));

            if (match) {
                match.classList.add('manual-highlight');
                match.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        document.getElementById('manualExpandAll').addEventListener('click', function () {
            document.getElementById('manualToc').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    })();
</script>
@endpush
