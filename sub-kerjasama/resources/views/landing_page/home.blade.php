  @extends('landing_page.welcome')

  @section('title')
      Dashboard
  @endsection

  @section('content')
      <main>
          {{-- Carousel --}}
          <div data-carousel="slide" class="relative w-full -mt-14">
              <div class="relative h-56 sm:h-80 md:h-96 lg:h[500px] xl:h-[700px] 2xl:h-[800px] my-0 overflow-hidden">
                  @foreach ($slider as $s => $isi_slider)
                      <div class="hidden duration-300 ease-in-out" data-carousel-item>
                          <img src="{{ asset('/') }}gambar/slider/{{ $isi_slider->thumbnail }}"
                              class="absolute block -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 object-fit bg-fit">
                      </div>
                  @endforeach
              </div>
              <div class="absolute z-30 flex space-x-3 -translate-x-1/2 bottom-5 left-1/2">
                  @foreach ($slider as $s => $isi_slider)
                      <button type="button" class="w-3 h-3 rounded-full" aria-current="true" aria-label="Slide 1"
                          data-carousel-slide-to="{{ $s }}"></button>
                  @endforeach
              </div>
              <button type="button"
                  class="absolute top-0 left-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                  data-carousel-prev>
                  <span
                      class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                      <svg class="w-4 h-4 text-white dark:text-gray-800" aria-hidden="true"
                          xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 1 1 5l4 4" />
                      </svg>
                      <span class="sr-only">Previous</span>
                  </span>
              </button>
              <button type="button"
                  class="absolute top-0 right-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                  data-carousel-next>
                  <span
                      class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                      <svg class="w-4 h-4 text-white dark:text-gray-800" aria-hidden="true"
                          xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m1 9 4-4-4-4" />
                      </svg>
                      <span class="sr-only">Next</span>
                  </span>
              </button>
          </div>
          <div>
              <div class="relative h-56 sm:h-80 md:h-96 lg:h[500px] xl:h-[700px] 2xl:h-[800px] my-0 overflow-hidden">
                  <div class="my-8 sm:my-12 xl:my-24 container flex flex-col gap-8 md:gap-16 px-10">
                      <div class="text-4xl text-green-600 font-semibold">Our Partners</div>
                      <div class="flex flex-col lg:flex-row gap-4 w-full lg:items-center">
                          <map id="partner_population" class="w-full lg:w-2/3 block"></map>
                          <div class="lg:w-1/3">
                              <div class="mb-4 text-2xl text-green-600 font-semibold">
                                  Top {{ $partners->count() }} Country
                              </div>
                              <div>
                                  @foreach ($partners as $c => $item)
                                      <div class="mt-2">
                                          <div class="font-semibold text-md">
                                              {{ $c + 1 }}. {{ $item->negara }}
                                          </div>
                                          <div class="text-gray text-lg pl-4">
                                              {{ number_format($item->total, 0, ',', '.') }} partners
                                          </div>
                                      </div>
                                  @endforeach
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <section class="container px-4 mx-auto my-8 md:my-16">
              <div class="flex flex-col items-center gap-2 md:gap-4 w-full mb-8">
                  <h1 class="text-hijau-unand text-center text-xl md:text-4xl font-semibold">Badan Kerja Sama dan Manajemen
                      Pengembangan
                      UNAND</h1>
                  <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6" fill="none">
                      <path d="M3 3H83H163" class="stroke-yellow" stroke-width="6" stroke-linecap="round" />
                  </svg>
              </div>
              <div class="grid grid-cols-1 md:flex justify-between gap-8">
                  <img src="{{ asset('/') }}images/unand2.png" class="w-full md:w-1/2 rounded-xl">
                  <div class="w-full md:w-1/2 flex flex-col gap-4">
                      <p class="text-base md:text-xl">{{ $aboutus->bksdm }}</p>
                      <a href="{{ route('aboutus') }}"
                          class="px-4 py-3 bg-hijau-unand text-white rounded-lg font-medium w-fit">Lihat
                          Selengkapnya</a>
                  </div>
              </div>
          </section>
          {{-- Unand Statistics --}}
          <section class="bg-hijau-unand py-16">
              <div class="container mx-auto">
                  <div class="flex flex-col items-center pb-8">
                      <h5 class="text-white font-medium text-xl">Statistik</h5>
                      <h1 class="text-3xl lg:text-4xl font-semibold text-yellow">Statistik Saat Ini
                      </h1>
                  </div>
                  <div class="grid grid-cols-1 md:flex justify-center items-center gap-8">
                      <div class="flex flex-col gap-4 rounded-xl p-4">
                          <div class="flex flex-col gap-3">
                              <h1 class="text-white text-center text-lg md:text-2xl font-semibold">Kerja Sama Dalam Negeri
                                  UNAND</h1>
                              <hr class="w-full h-1 md:h-2 text-yellow bg-yellow rounded-full" />
                          </div>
                          <div class="flex justify-center">
                              <div class="flex flex-col items-center gap-3">
                                  <h2 class="text-white font-semibold text-5xl">{{ $mitra_dn }}</h2>
                                  <span class="text-yellow font-semibold text-2xl">Mitra</span>
                              </div>
                          </div>
                      </div>
                      <div class="flex flex-col gap-4 rounded-xl p-4">
                          <div class="flex flex-col gap-3">
                              <h1 class="text-white text-center text-lg md:text-2xl font-semibold">Kerja Sama Luar Negeri
                                  UNAND
                              </h1>
                              <hr class="w-full h-1 md:h-2 text-yellow bg-yellow rounded-full" />
                          </div>
                          <div class="flex justify-center">
                              <div class="flex flex-col items-center gap-3">
                                  <h2 class="text-white font-semibold text-5xl">{{ $mitra_ln }}</h2>
                                  <span class="text-yellow font-semibold text-2xl">Mitra</span>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </section>
          {{-- Mitra Unggulan --}}
          <section class="container mx-auto my-8 md:my-16 space-y-16">
              <div class="flex flex-col gap-3 w-fit mx-auto justify-center">
                  <h1 class="text-2xl lg:text-3xl font-semibold text-hijau-unand text-center">Mitra Kerja Sama UNAND
                  </h1>
                  <hr class="w-full h-2 text-yellow bg-yellow rounded-full" />
              </div>
              <div
                  class="grid grid-cols-1 place-items-center place-content-center md:flex items-center justify-evenly w-full gap-8">
                  <div class="w-[350px] md:w-[500px]">
                      <canvas id="mitra-pie-chart"></canvas>
                  </div>
                  <div class="flex flex-col px-4">
                      <div class="flex flex-col gap-1 w-fit mb-4">
                          <h1 class="text-base md:text-xl font-semibold text-center text-hijau-unand">Klasifikasi Mitra
                          </h1>
                          <hr class="w-full h-2 text-yellow bg-yellow rounded-full" />
                      </div>
                      <div class="flex flex-col gap-4">
                          @foreach ($kriteria as $k)
                              <div class="flex flex-wrap gap-2 items-center">
                                  <span class="size-8 md:size-12 rounded-lg bg-[{{ $k->chart_color }}]"></span>
                                  <p class="text-sm md:text-lg">{{ $k->klasifikasimitra }}</p>
                              </div>
                          @endforeach
                      </div>
                  </div>
              </div>
          </section>
          {{-- Mitra Terbaru
          <section class="container mx-auto py-16">
              <h1 class="text-2xl lg:text-3xl font-semibold text-center pb-8">Mitra Terbaru</h1>
              <div class="swiper">
                  <div class="swiper-wrapper mb-8">
                      <div class="swiper-slide">
                          <div class="grid grid-cols-1 sm:grid-cols-2 lg:flex flex-wrap justify-center items-center gap-6">
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/0.png" class="drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/1.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/2.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/3.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/4.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/5.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/6.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/7.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/1.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/2.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/3.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/4.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/5.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/6.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/7.png" class=" drop-shadow-md w-36">
                              </div>
                          </div>
                      </div>
                      <div class="swiper-slide">
                          <div class="grid grid-cols-1 sm:grid-cols-2 lg:flex flex-wrap justify-center items-center gap-6">
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/0.png" class="drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/1.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/2.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/3.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/4.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/5.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/6.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/7.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/1.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/2.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/3.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/4.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/5.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/6.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/7.png" class=" drop-shadow-md w-36">
                              </div>
                          </div>
                      </div>
                      <div class="swiper-slide">
                          <div class="grid grid-cols-1 sm:grid-cols-2 lg:flex flex-wrap justify-center items-center gap-6">
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/0.png" class="drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/1.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/2.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/3.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/4.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/5.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/6.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/7.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/1.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/2.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/3.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/4.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/5.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/6.png" class=" drop-shadow-md w-36">
                              </div>
                              <div class="flex flex-col gap-4">
                                  <img src="public/assets/img/logo/7.png" class=" drop-shadow-md w-36">
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="swiper-pagination"></div>
              </div>
          </section> --}}
          {{-- News --}}
          <section class="container mx-auto px-4">
              <div class="flex flex-col md:flex-row justify-between gap-4 my-8">
                  <div class="flex flex-col gap-4 w-full md:w-3/5">
                      <div class="flex flex-col gap-2">
                          <h2 class="uppercase text-yellow text-3xl font-semibold">Berita Terkini</h2>
                          <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                              fill="none">
                              <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                          </svg>
                      </div>
                      <div class="w-full">
                          <div class="grid grid-cols-1 grid-rows-1 md:grid-cols-2 md:grid-rows-2 gap-8">
                              @foreach ($news as $berita)
                                  <div>
                                      <a href="{{ '/berita/' . $berita->slug }}">
                                          <img src="{{ '/thumbnail/' . $berita->thumbnail }}" alt=""
                                              class="pb-2 aspect-video object-cover bg-cover bg-center h-64">
                                          <div class="h-20 overflow-hidden mb-2">
                                              <h5
                                                  class="font-semibold text-base md:text-lg pb-1 overflow-hidden line-clamp-2 overflow-ellipsis">
                                                  {{ $berita->title }}</h5>
                                              <p class="text-xs md:text-sm text-[#008b4b] font-bold">
                                                  {{ TglJam($berita->tanggal) }}</p>
                                          </div>
                                          <p class="text-sm">
                                              {{ $berita->kontent }}</p>
                                      </a>
                                  </div>
                              @endforeach
                          </div>
                      </div>
                      <div class="w-full text-base h-10">
                          {{-- {{ $news->links() }} --}}
                      </div>
                  </div>
                  <div class="flex flex-col gap-4 w-full md:w-2/5">
                      <div class="flex flex-col gap-2">
                          <h2 class="uppercase text-yellow text-3xl font-semibold">Berita Populer</h2>
                          <svg xmlns="http://www.w3.org/2000/svg" width="166" height="6" viewBox="0 0 166 6"
                              fill="none">
                              <path d="M3 3H83H163" stroke="#37C6AB" stroke-width="6" stroke-linecap="round" />
                          </svg>
                      </div>
                      <div class="flex flex-col gap-4">
                          @foreach ($news_populer as $n => $isi_news)
                              <div class="flex flex-col md:flex-row gap-4">
                                  <img src="{{ '/thumbnail/' . $isi_news->thumbnail }}"
                                      class="aspect-video rounded w-full md:w-40 h-24 object-cover bg-cover bg-center">
                                  <a href="{{ '/berita/' . $isi_news->slug }}">
                                      <div class="flex flex-col gap-1 sm:gap-2">
                                          <h5 class="font-semibold text-base">{{ $isi_news->title }}</h5>
                                          <p class="font-normal text-sm">{{ TglJam($isi_news->tanggal) }}</p>
                                      </div>
                                  </a>
                              </div>
                          @endforeach
                      </div>
                  </div>
              </div>
          </section>
          {{-- List Mitra --}}
          <section class="container mx-auto my-8 md:my-16">
              <h1 class="text-2xl lg:text-3xl font-semibold text-hijau-unand text-center pb-8">Mitra Kami</h1>
              <div class="swiper">
                  <div class="swiper-wrapper mb-8 h-fit">
                      @foreach ($mitra as $kriteria => $mitras)
                          <div class="swiper-slide">
                              <div class="flex flex-wrap justify-center items-center gap-6">
                                  @foreach ($mitras as $m)
                                      <div class="flex flex-col gap-4">
                                          <img src="{{ asset('/') }}gambar/mitra/logo/{{ $m->logo }}"
                                              class="drop-shadow-md w-20 md:w-36">
                                      </div>
                                  @endforeach
                              </div>
                          </div>
                      @endforeach
                  </div>
                  <div class="swiper-pagination"></div>
              </div>
          </section>
      </main>
      <script src="https://code.jquery.com/jquery-3.7.1.min.js"
          integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
      <script src="https://d3js.org/d3.v4.js"></script>
      <script src="https://d3js.org/d3-scale-chromatic.v1.min.js"></script>
      <script src="https://d3js.org/d3-geo-projection.v2.min.js"></script>
      <script>
          // Student Population
          document.addEventListener('DOMContentLoaded', () => {
              function calculateHeight(width) {
                  const aspectRatio = 9 / 16;
                  const height = width * aspectRatio;
                  return height;
              }

              var width = $("#partner_population").width(),
                  height = calculateHeight(width);

              // The svg
              var svg = d3.select("#partner_population").insert("svg")
                  .attr("width", width)
                  .attr("height", height * 0.8)

              // Map and projection
              var path = d3.geoPath();
              var projection = d3.geoMercator()
                  .scale(width * 0.12)
                  .center([0, 20])
                  .translate([width / 2, height / 2]);

              var path = d3.geoPath().projection(projection);

              // Data and color scale
            //   var maxPopulation = {{ $partners[0]->total }}
            //   var populationDomain = d3.range(0, maxPopulation + 1, Math.ceil(maxPopulation / 7));
            //   populationDomain.shift(0);

              var data = d3.map();
              var colorScale = d3.scaleThreshold()
                //   .domain([1, ...populationDomain])
                  .domain([1, 1, 1, 1, 1, 1, 1])
                  .range(d3.schemeGreens[7]);

              // Load external data and boot
              d3.queue()
                  .defer(d3.json,
                      "{{ env('ASSET_URL') }}/data/world.geojson.txt")
                  .defer(d3.csv,
                      "{{ env('ASSET_URL') }}/data/partner_population.csv",
                      function(d) {
                          data.set(d.code, +d.pop);
                      })
                  .await(ready);

              function ready(error, topo) {
                  // Draw the map
                  svg.append("g")
                      .selectAll("path")
                      .data(topo.features)
                      .enter()
                      .append("path")
                      // draw each country
                      .attr("d", d3.geoPath()
                          .projection(projection)
                      )
                      // set the color of each country
                      .attr("fill", function(d) {
                          d.total = data.get(d.id) || 0;
                          return colorScale(d.total);
                      });

                  d3.select("#partner_population svg")
                      .attr("class", "w-full h-full")
              }

              d3.select(window).on("resize", resize);

              function resize() {
                  width = $("#partner_population").width();
                  height = calculateHeight(width);

                  $("#partner_population").height(height * 0.8)

                  projection.scale(width * 0.12)
                      .translate([width / 2, height / 2]);

                  d3.selectAll("#partner_population path")
                      .attr("d", path);
              }

          });
      </script>
  @endsection
