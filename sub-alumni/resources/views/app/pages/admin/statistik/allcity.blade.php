@extends('app.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
@endsection
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">All City Statistik</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">University</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('app.admin.statistik.index') }}">Statistik</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">All City</li>
                        </ol>
                    </div>
                    <div>
                        Search: <input type="text" name="search" id="search" oninput="search(this)">
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">

                <div class="mt-4 row" id="list">
                    @foreach ($top_5 as $key => $value)
                        <div class="col-4 item" data-city="{{ $value['city'] }}" data-province="{{ $value['province'] }}">
                            <div class="d-flex justify-content-start align-items-center py-2">
                                <span
                                    class="text-primary font-weight-bold pr-4">{{ str_pad($key + 1, 3, '0', STR_PAD_LEFT) }}</span>
                                <span class="d-block">
                                    <a href="{{ route('app.admin.mahasiswa.filtered', ['city-'.$value['id'] . '-' . $value['city'] . '-' . $value['province']]) }}"
                                        class="text-muted">{{ $value['city'] }}, {{ $value['province'] }}</a>
                                    <br>
                                    <span class="font-weight-bold">{{ number_format($value['population']) }}</span>
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
@endsection
<script>
    function search(element) {
        const keyword = element.value

        $('#list .item').each(function(index, element) {
            if ($(this).data('city').toLowerCase().includes(keyword.toLowerCase()) || $(this).data('province').toLowerCase().includes(keyword.toLowerCase())) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }
</script>
