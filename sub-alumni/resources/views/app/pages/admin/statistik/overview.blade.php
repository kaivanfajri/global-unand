@extends('app.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('assets') }}/plugins/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets') }}/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
    <!-- Admin Statistik Custom Styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/admin-statistik.css') }}?v={{ time() }}">
@endsection
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Statistik</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">University</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Statistik</li>
                        </ol>
                    </div>
                    <form action="{{ route('app.admin.statistik.analyze') }}" method="post" id="reAnalyzeForm">
                        @csrf
                        <button type="submit" class="btn btn-primary" id="reAnalyzeBtn">
                            <span class="btn-text">Re-Analyze</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <!-- Hero Statistics Section -->
                <div class="section-header">
                    <h4><i class="fa fa-chart-line mr-2"></i>Key Metrics</h4>
                </div>
                
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
                        <a href="{{ route('app.admin.mahasiswa.filtered', ['verified']) }}" class="text-decoration-none">
                            <div class="card stat-card-modern stat-card-success">
                                <div class="card-body">
                                    <i class="fa fa-check-circle stat-card-icon"></i>
                                    <div class="stat-card-label">Verified Alumni</div>
                                    <div class="stat-card-number">{{ number_format($verified_student) }}</div>
                                    <div class="stat-card-footer">
                                        <i class="fa fa-users mr-1"></i> {{ number_format(($verified_student / $total_student) * 100, 1) }}% of total
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
                        <a href="{{ route('app.admin.mahasiswa.filtered', ['unverified']) }}" class="text-decoration-none">
                            <div class="card stat-card-modern stat-card-warning">
                                <div class="card-body">
                                    <i class="fa fa-clock-o stat-card-icon"></i>
                                    <div class="stat-card-label">Pending Verification</div>
                                    <div class="stat-card-number">{{ number_format($unverified_student) }}</div>
                                    <div class="stat-card-footer">
                                        <i class="fa fa-hourglass-half mr-1"></i> {{ number_format(($unverified_student / $total_student) * 100, 1) }}% awaiting
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
                        <a href="{{ route('app.admin.mahasiswa.filtered', ['hired']) }}" class="text-decoration-none">
                            <div class="card stat-card-modern stat-card-info">
                                <div class="card-body">
                                    <i class="fa fa-briefcase stat-card-icon"></i>
                                    <div class="stat-card-label">Currently Employed</div>
                                    <div class="stat-card-number">{{ number_format($hired_student) }}</div>
                                    <div class="stat-card-footer">
                                        <i class="fa fa-line-chart mr-1"></i> {{ number_format(($hired_student / $verified_student) * 100, 1) }}% employment rate
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
                        <a href="{{ route('app.admin.mahasiswa.filtered', ['not_completed']) }}" class="text-decoration-none">
                            <div class="card stat-card-modern stat-card-danger">
                                <div class="card-body">
                                    <i class="fa fa-exclamation-triangle stat-card-icon"></i>
                                    <div class="stat-card-label">Incomplete Profiles</div>
                                    <div class="stat-card-number">{{ number_format($not_completed) }}</div>
                                    <div class="stat-card-footer">
                                        <i class="fa fa-edit mr-1"></i> {{ number_format(($not_completed / $verified_student) * 100, 1) }}% need update
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Geographic Distribution Section -->
                <div class="section-header mt-5">
                    <h4><i class="fa fa-map-marker mr-2"></i>Geographic Distribution</h4>
                </div>
                
                <div class="row mb-4">
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fa fa-map mr-2 text-primary"></i>Indonesia - Alumni Distribution</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="map-container">
                                    <div class="skeleton-loader map-skeleton" id="indoMapSkeleton">
                                        <div class="map-skeleton-text">
                                            <i class="fa fa-spinner fa-spin mr-2"></i>Loading Indonesia Map...
                                        </div>
                                    </div>
                                    <map class="w-100 d-block" style="display: none;"></map>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fa fa-list-ol mr-2 text-primary"></i>Top 5 Alumni by City</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    @foreach ($top_5 as $key => $value)
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom">
                                            <div class="d-flex align-items-center">
                                                <span class="badge badge-primary badge-pill mr-3" style="font-size: 1rem; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                                    {{ $key + 1 }}
                                                </span>
                                                <div>
                                                    <a href="{{ route('app.admin.mahasiswa.filtered', ['city-' . $value['id'] . '-' . $value['city'] . '-' . $value['province']]) }}"
                                                        class="font-weight-bold text-dark" style="font-size: 0.95rem;">{{ $value['city'] }}</a>
                                                    <div class="text-muted small">{{ $value['province'] }}</div>
                                                </div>
                                            </div>
                                            <span class="font-weight-bold" style="font-size: 1.1rem;">{{ number_format($value['population']) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="card-footer bg-light text-center">
                                <a href="{{ route('app.admin.statistik.allcity') }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-th-list mr-1"></i> View All Cities
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fa fa-globe mr-2 text-success"></i>World - International Alumni</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="map-container">
                                    <div class="skeleton-loader map-skeleton" id="worldMapSkeleton">
                                        <div class="map-skeleton-text">
                                            <i class="fa fa-spinner fa-spin mr-2"></i>Loading World Map...
                                        </div>
                                    </div>
                                    <div class="w-100 d-block" id="intl_population" style="display: none;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fa fa-flag mr-2 text-success"></i>Top {{ $top_5_country->count() }} Countries</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    @foreach ($top_5_country as $key => $value)
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom">
                                            <div class="d-flex align-items-center">
                                                <span class="badge badge-success badge-pill mr-3" style="font-size: 1rem; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                                    {{ $key + 1 }}
                                                </span>
                                                <div>
                                                    <a href="{{ route('app.admin.mahasiswa.filtered', ['country-' . $value->id . '-' . $value->name]) }}"
                                                        class="font-weight-bold text-dark" style="font-size: 0.95rem;">{{ $value->name }}</a>
                                                </div>
                                            </div>
                                            <span class="font-weight-bold" style="font-size: 1.1rem;">{{ number_format($value->pop) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            @if ($top_5_country->count() > 5)
                                <div class="card-footer bg-light text-center">
                                    <a href="{{ route('app.admin.statistik.allcountry') }}" class="btn btn-sm btn-outline-success">
                                        <i class="fa fa-globe mr-1"></i> View All Countries
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Content & Engagement Section -->
                <div class="section-header mt-4">
                    <h4><i class="fa fa-newspaper-o mr-2"></i>Content & Engagement</h4>
                </div>
                
                <div class="row mb-4">

                    <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                        <a href="{{ route('app.admin.event.index') }}" class="text-decoration-none">
                            <div class="card content-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="content-stat-label mb-2">Events Hosted</div>
                                            <div class="content-stat-number">{{ number_format($event_hosted) }}</div>
                                        </div>
                                        <i class="fa fa-calendar-check-o" style="font-size: 1.5rem; color: #6c757d; opacity: 0.3;"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                        <a href="{{ route('app.admin.storysuccess.index') }}" class="text-decoration-none">
                            <div class="card content-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="content-stat-label mb-2">Success Stories</div>
                                            <div class="content-stat-number">{{ number_format($success_story) }}</div>
                                        </div>
                                        <i class="fa fa-star" style="font-size: 1.5rem; color: #6c757d; opacity: 0.3;"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                        <a href="{{ route('app.admin.loker.index') }}" class="text-decoration-none">
                            <div class="card content-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="content-stat-label mb-2">Career Opportunities</div>
                                            <div class="content-stat-number">{{ number_format($open_career) }}</div>
                                        </div>
                                        <i class="fa fa-briefcase" style="font-size: 1.5rem; color: #6c757d; opacity: 0.3;"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Faculty Distribution Section -->
                <div class="section-header mt-4">
                    <h4><i class="fa fa-university mr-2"></i>Faculty Distribution</h4>
                </div>
                
                <div class="row mb-4">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Alumni Count by Faculty</h5>
                                <small class="text-muted">Click on bars to view detailed alumni list for each faculty</small>
                                        <div class="card-options">
                                            <a href="#" class="card-options-collapse"
                                                data-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                            <a href="#" class="card-options-fullscreen"
                                                data-toggle="card-fullscreen"><i class="fe fe-maximize"></i></a>
                                            <a href="#" class="card-options-remove" data-toggle="card-remove"><i
                                                    class="fe fe-x"></i></a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div id="apex-chart-line-column"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets') }}/bundles/dataTables.bundle.js"></script>
    <script src="https://d3js.org/d3.v4.min.js" charset="utf-8"></script>
    <script src="https://d3js.org/topojson.v3.min.js"></script>
    <script src="https://d3js.org/d3-scale-chromatic.v1.min.js"></script>
    <script src="https://d3js.org/d3-geo-projection.v2.min.js"></script>
    <script src="{{ asset('assets') }}/bundles/counterup.bundle.js"></script>
    <script src="{{ asset('assets') }}/bundles/apexcharts.bundle.js"></script>
    <script>
        // Re-Analyze Button Loading State
        $('#reAnalyzeForm').on('submit', function() {
            var btn = $('#reAnalyzeBtn');
            btn.addClass('btn-loading');
            btn.find('.btn-text').text('Analyzing...');
        });
        
        $(function() {
            function calculateHeight(width) {
                const aspectRatio = 9 / 16;
                const height = width * aspectRatio;
                return height;
            }

            var width = $("map").width(),
                height = calculateHeight(width),
                populationDomain;

            var colorRange = ["#1a9850", "#66bd63", "#a6d96a", "#d9ef8b", "#ffffbf", "#fee08b", "#fdae61",
                "#f46d43", "#d73027"
            ];

            var maxPopulation = {{ $top_5[0]['population'] }}

            var populationDomain = d3.range(0, maxPopulation + 1, Math.ceil(maxPopulation / 10));

            // Create SVG element
            var svg = d3.select("map").insert("svg")
                .attr("width", width)
                .attr("height", height * 0.8)

            // Projection and path
            var projection = d3.geoMercator()
                .center([118.25, -5])
                .scale(width * 1.2)
                .translate([width / 2, height / 2]);

            var path = d3.geoPath().projection(projection);

            // Asynchronous tasks, load topojson map and data
            d3.queue()
                .defer(d3.json, "{{ asset('data/IDN.json') }}")
                .defer(d3.csv, "{{ asset('data/IDN.csv') }}")
                .await(ready);

            // Callback function
            function ready(error, data, population) {
                if (error) {
                    console.error('Map loading error:', error);
                    $('#indoMapSkeleton').html('<div class="map-skeleton-text text-danger"><i class="fa fa-exclamation-triangle mr-2"></i>Failed to load map</div>');
                    return;
                }
                
                // Hide skeleton, show map
                $('#indoMapSkeleton').fadeOut(300, function() {
                    $('map').fadeIn(300);
                });

                // Population data
                var populationData = {};

                population.forEach(function(d) {
                    populationData[d.id] = +d.population;
                });

                // Color
                var populationColor = d3.scaleThreshold()
                    .domain(populationDomain)
                    .range(colorRange);

                var g = svg.append("g");

                // Draw the map
                g.selectAll("path")
                    .attr("class", "city")
                    .data(topojson.feature(data, data.objects.IDN).features)
                    .enter()
                    .append("path")
                    .attr("d", path)
                    .attr("stroke", "black")
                    .attr("stroke-width", "0.2")
                    .attr("fill", "white")
                    .transition().duration(2000)
                    .delay(function(d, i) {
                        return i * 5;
                    })
                    .ease(d3.easeLinear)
                    .attr("fill", function(d) {
                        if (!d.properties.HASC_2) {
                            return "lightblue";
                        } else {
                            if (populationData[d.properties.ID_2] == 0) {
                                return "#ededed";
                            }
                            return populationColor(populationData[d.properties.ID_2]);
                        }
                    });

                g.selectAll("path")
                    .append("title")
                    .text(function(d) {
                        return d.properties.NAME_2 + " : " + populationData[d.properties.ID_2];
                    });
            }

            d3.select(window).on("resize", resize);

            function resize() {
                width = $("map").width();
                height = calculateHeight(width);

                projection.scale(width * 1.2)
                    .translate([width / 2, height / 2]);

                d3.select("map svg")
                    .attr("width", width)
                    .attr("height", height * 0.8);

                d3.selectAll("map path")
                    .attr("d", path);
            }
        });
    </script>
    <script>
        // Student Population
        document.addEventListener('DOMContentLoaded', () => {
            function calculateHeight(width) {
                const aspectRatio = 9 / 16;
                const height = width * aspectRatio;
                return height;
            }

            var width = $("#intl_population").width(),
                height = calculateHeight(width);




            // The svg
            var svg = d3.select("#intl_population").insert("svg")
                .attr("width", width)
                .attr("height", height * 0.8)

            // Map and projection
            var path = d3.geoPath();
            var projection2 = d3.geoMercator()
                .scale(width * 0.12)
                .center([0, 20])
                .translate([width / 2, height / 2]);

            var path = d3.geoPath().projection(projection2);

            // Data and color scale
            var maxPopulation = {{ $top_5_country[0]->pop ?? 0 }}
            var populationDomain = d3.range(0, maxPopulation + 1, Math.ceil(maxPopulation / 7));
            populationDomain.shift(0);

            var data = d3.map();
            var colorScale = d3.scaleThreshold()
                .domain([1, ...populationDomain])
                .range(d3.schemeGreens[7]);

            // Load external data and boot
            d3.queue()
                .defer(d3.json, "{{ asset('data/world.geojson.txt') }}")
                .defer(d3.csv, "{{ asset('data/WORLD.csv') }}", function(d) {
                    data.set(d.code, +d.pop);
                })
                .await(ready);

            function ready(error, topo) {
                if (error) {
                    console.error('World map loading error:', error);
                    $('#worldMapSkeleton').html('<div class="map-skeleton-text text-danger"><i class="fa fa-exclamation-triangle mr-2"></i>Failed to load map</div>');
                    return;
                }
                
                // Hide skeleton, show map
                $('#worldMapSkeleton').fadeOut(300, function() {
                    $('#intl_population').fadeIn(300);
                });

                // Draw the map
                svg.append("g")
                    .selectAll("path")
                    .data(topo.features)
                    .enter()
                    .append("path")
                    // draw each country
                    .attr("d", d3.geoPath()
                        .projection(projection2)
                    )
                    // set the color of each country
                    .attr("fill", function(d) {
                        d.total = data.get(d.id) || 0;
                        return colorScale(d.total);
                    });

                d3.select("#intl_population svg")
                    .attr("class", "w-full h-full")
            }

            d3.select(window).on("resize", resize2);

            function resize2() {
                width = $("#intl_population").width();
                height = calculateHeight(width);

                $("#intl_population").height(height * 0.8)

                projection2.scale(width * 0.12)
                    .translate([width / 2, height / 2]);

                d3.selectAll("#intl_population path")
                    .attr("d", path);
            }

        });
    </script>
    <script>
        $(document).ready(function() {
            var facultyData = {!! json_encode($department->pluck('count')) !!};
            var facultyLabels = {!! json_encode($department->pluck('fakultas')) !!};
            
            // Calculate dynamic height based on number of faculties
            var chartHeight = facultyLabels.length > 20 ? 500 : (facultyLabels.length * 25 + 100);
            
            var options = {
                chart: {
                    height: chartHeight,
                    type: 'bar',
                    toolbar: {
                        show: false,
                    },
                    events: {
                        dataPointSelection: function(event, chartContext, config) {
                            var faculty = config.w.config.labels[config.dataPointIndex];
                            window.location.href = `{{ route('app.admin.mahasiswa.filtered') }}/departement-${faculty}`;
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        borderRadius: 6,
                        distributed: true,
                        dataLabels: {
                            position: 'top'
                        }
                    }
                },
                colors: ['#28a745', '#34ce57', '#5cd86a', '#7ee07e', '#a0e892', '#c2f0a6'],
                series: [{
                    name: 'Alumni Count',
                    data: facultyData
                }],
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val.toLocaleString();
                    },
                    offsetX: 30,
                    style: {
                        fontSize: '12px',
                        fontWeight: 600,
                        colors: ['#304758']
                    }
                },
                stroke: {
                    width: 0
                },
                xaxis: {
                    categories: facultyLabels,
                    labels: {
                        style: {
                            fontSize: '11px',
                            fontWeight: 500
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            fontSize: '12px',
                            fontWeight: 500
                        },
                        maxWidth: 200
                    }
                },
                legend: {
                    show: false
                },
                tooltip: {
                    y: {
                        formatter: function(val, opts) {
                            var total = facultyData.reduce((a, b) => a + b, 0);
                            var percentage = ((val / total) * 100).toFixed(1);
                            return val.toLocaleString() + ' alumni (' + percentage + '% of total)';
                        }
                    }
                },
                grid: {
                    borderColor: '#f1f1f1',
                    padding: {
                        left: 10,
                        right: 30
                    }
                }
            }
            var chart = new ApexCharts(
                document.querySelector("#apex-chart-line-column"),
                options
            );

            chart.render();
        });
    </script>
    <script>
        $(function() {
            'use strict';
            $('.js-basic-example').DataTable();
        });
    </script>
@endsection
