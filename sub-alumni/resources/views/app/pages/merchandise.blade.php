@extends('app.layout')
@section('content')
    <div class="page">
        @include('app.components.topbar')
        <!-- Start Page title and tab -->
        <div class="section-body">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center ">
                    <div class="header-action">
                        <h1 class="page-title">Merchandise</h1>
                        <ol class="breadcrumb page-breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Merchandise</li>
                        </ol>
                    </div>
                    <ul class="nav nav-tabs page-header-tab">
                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#Gallery-all">All</a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#Gallery-Social">Social Media</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#Gallery-Package">Package</a></li>
                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#Gallery-News">News</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="section-body mt-4">
            <div class="container-fluid">
                <div class="row row-cards">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="page-subtitle ml-0">1 - 12 of 1713 photos</div>
                                <div class="page-options d-flex">
                                    <select class="form-control custom-select w-auto">
                                        <option value="asc">Newest</option>
                                        <option value="desc">Oldest</option>
                                    </select>
                                    <div class="input-icon ml-2">
                                        <span class="input-icon-addon">
                                            <i class="fe fe-search"></i>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Search photo">
                                    </div>
                                    <button type="submit" class="btn btn-primary ml-2">Upload New</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-content">
                    <div class="tab-pane active" id="Gallery-all">
                        <div class="row row-cards">
                            @foreach ([1, 2, 3, 4, 5, 6, 7, 8, 9] as $item)
                                <div class="col-xl-4 col-lg-6 col-sm-6">
                                    <div class="card p-3">
                                        <a href="javascript:void(0)" class="mb-3">
                                            <img src="https://picsum.photos/seed/{{ uniqid() }}/1040/650"
                                                alt="Photo by Nathan Guerrero" class="rounded">
                                        </a>
                                        <div class="d-flex align-items-center px-2">
                                            {{-- <img class="avatar avatar-md mr-3"
                                                src="{{ asset('assets') }}/images/xs/avatar1.jpg" alt=""> --}}
                                            <div>
                                                <div>Merchandise Paket {{ $item }}</div>
                                                <small class="d-block text-muted">
                                                    Rp. {{ number_format(rand() / 10000, 2) }}
                                                </small>
                                            </div>
                                            {{-- <div class="ml-auto text-muted">
                                                <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                    112</a>
                                                <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                        class="fe fe-heart mr-1"></i> 42</a>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="tab-pane" id="Gallery-Social">
                        <div class="row row-cards">
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/4.jpg" alt="Photo by Peter Richards"
                                            class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3" src="{{ asset('assets') }}/images/xs/avatar4.jpg"
                                            alt="">
                                        <div>
                                            <div>Peter</div>
                                            <small class="d-block text-muted">18 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                76</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 6</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/5.jpg" alt="Photo by Wayne Holland"
                                            class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3" src="{{ asset('assets') }}/images/xs/avatar5.jpg"
                                            alt="">
                                        <div>
                                            <div>Wayne</div>
                                            <small class="d-block text-muted">16 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                106</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 36</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/6.jpg" alt="Photo by Michelle Ross"
                                            class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar6.jpg" alt="">
                                        <div>
                                            <div>Michelle</div>
                                            <small class="d-block text-muted">4 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                77</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 7</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/8.jpg"
                                            alt="Photo by Phillip Peters" class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar8.jpg" alt="">
                                        <div>
                                            <div>Phillip</div>
                                            <small class="d-block text-muted">17 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                153</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 83</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/9.jpg" alt="Photo by Jack Ruiz"
                                            class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar1.jpg" alt="">
                                        <div>
                                            <div>Jack</div>
                                            <small class="d-block text-muted">15 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                143</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 73</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="Gallery-Package">
                        <div class="row row-cards">
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/3.jpg" alt="Photo by Rose Bradley"
                                            class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar3.jpg" alt="">
                                        <div>
                                            <div>Bradley</div>
                                            <small class="d-block text-muted">4 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                166</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 96</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/7.jpg" alt="Photo by Debra Beck"
                                            class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar7.jpg" alt="">
                                        <div>
                                            <div>Debra</div>
                                            <small class="d-block text-muted">6 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                150</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 80</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/8.jpg"
                                            alt="Photo by Phillip Peters" class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar8.jpg" alt="">
                                        <div>
                                            <div>Phillip</div>
                                            <small class="d-block text-muted">17 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                153</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 83</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/9.jpg" alt="Photo by Jack Ruiz"
                                            class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar1.jpg" alt="">
                                        <div>
                                            <div>Jack</div>
                                            <small class="d-block text-muted">15 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                143</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 73</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/11.jpg"
                                            alt="Photo by Kathleen Harper" class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar3.jpg" alt="">
                                        <div>
                                            <div>Kathleen</div>
                                            <small class="d-block text-muted">16 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                164</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 94</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/12.jpg"
                                            alt="Photo by Bobby Knight" class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar4.jpg" alt="">
                                        <div>
                                            <div>Bobby</div>
                                            <small class="d-block text-muted">6 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                160</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 90</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="Gallery-News">
                        <div class="row row-cards">
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/4.jpg"
                                            alt="Photo by Peter Richards" class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar4.jpg" alt="">
                                        <div>
                                            <div>Peter</div>
                                            <small class="d-block text-muted">18 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                76</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 6</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/10.jpg"
                                            alt="Photo by Ronald Bradley" class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar2.jpg" alt="">
                                        <div>
                                            <div>Ronald</div>
                                            <small class="d-block text-muted">11 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                149</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 79</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/11.jpg"
                                            alt="Photo by Kathleen Harper" class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar3.jpg" alt="">
                                        <div>
                                            <div>Kathleen</div>
                                            <small class="d-block text-muted">16 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                164</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 94</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-sm-6">
                                <div class="card p-3">
                                    <a href="javascript:void(0)" class="mb-3">
                                        <img src="{{ asset('assets') }}/images/gallery/12.jpg"
                                            alt="Photo by Bobby Knight" class="rounded">
                                    </a>
                                    <div class="d-flex align-items-center px-2">
                                        <img class="avatar avatar-md mr-3"
                                            src="{{ asset('assets') }}/images/xs/avatar4.jpg" alt="">
                                        <div>
                                            <div>Bobby</div>
                                            <small class="d-block text-muted">6 days ago</small>
                                        </div>
                                        <div class="ml-auto text-muted">
                                            <a href="javascript:void(0)" class="icon"><i class="fe fe-eye mr-1"></i>
                                                160</a>
                                            <a href="javascript:void(0)" class="icon d-none d-md-inline-block ml-3"><i
                                                    class="fe fe-heart mr-1"></i> 90</a>
                                        </div>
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
