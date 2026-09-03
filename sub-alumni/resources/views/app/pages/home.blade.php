@extends('app.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/fullcalendar/fullcalendar.min.css">
@endsection
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Event Schedule</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('app.home') }}">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Home</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="row clearfix row-deck">
                    <div class="col-lg-4 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="card-title">Event Berjalan <small>Ongoin event</small></h3>
                                <div id="event-list" class="fc event_list">
                                    @foreach ($event_berjalan as $item)
                                        <div class='fc-event bg-primary'>
                                            <div class="pb-1">
                                                {{ \Carbon\Carbon::parse($item->tanggal_dilaksanakan)->diffForHumans() }}
                                            </div>
                                            <div>
                                                {{ $item->judul }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="todo_list mt-4">
                                    <h3 class="card-title">Event Mendatang <small>Upcoming event</small></h3>
                                    <div id="event-list" class="fc event_list">
                                        @foreach ($event_ongoing as $item)
                                            <div class='fc-event bg-secondary'>
                                                <div class="pb-1">
                                                    {{ \Carbon\Carbon::parse($item->tanggal_dilaksanakan)->diffForHumans() }}
                                                </div>
                                                <div>
                                                    {{ $item->judul }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div id="calendar"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/fullcalendar.bundle.js"></script>
    <script>
        $(function() {
            var calendar = $('#calendar').fullCalendar({
                header: {
                    left: 'title',
                    center: '',
                    right: 'month, agendaWeek, agendaDay, prev, next'
                },
                editable: false,
                droppable: true,
                eventLimit: true, // allow "more" link when too many events
                selectable: true,
                events: [
                    @foreach ($event_berjalan as $item)
                        {
                            title: '{{ $item->judul }}',
                            {{-- data: JSON.parse(`{!! json_encode($item) !!}`), --}}
                            start: '{{ $item->tanggal_dilaksanakan }}',
                            className: 'bg-primary'
                        },
                    @endforeach
                    @foreach ($event_ongoing as $item)
                        {
                            title: '{{ $item->judul }}',
                            {{-- data: JSON.parse(`{!! json_encode($item) !!}`), --}}
                            start: '{{ $item->tanggal_dilaksanakan }}',
                            className: 'bg-info'
                        },
                    @endforeach
                ],
                drop: function(date, jsEvent) {
                    console.log(date, jsEvent)
                },
                select: function(start, end, allDay) {
                    console.log(start, end, allDay)
                },
                eventClick: function(calEvent, jsEvent, view) {
                    console.log(calEvent, jsEvent, view)
                }
            });
        });
    </script>
@endsection
