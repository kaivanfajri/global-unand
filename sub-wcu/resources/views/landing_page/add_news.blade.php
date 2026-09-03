@extends('landing_page.welcome')

@section('title')
Submit a News
@endsection

@section('content')
    <main>
        <div class="w-full py-16 sm:py-24 lg:py-32 bg-opacity-50 bg-[url({{asset('/')}}images/unand7.png)] object-cover bg-cover bg-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-semibold flex items-center justify-center text-hijau-unand">Submit a News</h1>
        </div>
        <div>
            <div class="rounded-3xl mx-4 xl:mx-auto p-4 lg:p-10 my-10 xl:container bg-white shadow-md">
            <form action="{{ route('simpan_news')}}" method="post" enctype='multipart/form-data'>
            @csrf
              <div class="px-3 pt-0 pb-2">
                <label class="text-2xl">Title</label>
                <input type="text" name="title" id="title" placeholder="Title" class="bg-gray-50 border border-gray-300 text-gray-900   text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
              </div>
              <div class="px-3 pt-0 pb-2">
                <label class="text-2xl">Content</label>
                <textarea name="content" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300  focus:ring-blue-500 focus:border-blue-500" id="summernote" cols="4" rows="4"></textarea>
              </div>
              <div class="px-3 pt-0 pb-2">
                <label class="text-2xl">Thumbnail</label>
                <input type="file" name="thumbnail" placeholder="Thumbnail" class="block w-full text-sm text-gray-900 border  border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" aria-describedby="user_avatar_help"   id="user_avatar">
              </div>
              <div class=" px-3 pt-0 pb-2">
                <labe class="text-2xl"l>Date</labe>
                <input type="datetime-local" name="date" id="date" placeholder="Date" class="block w-full">
              </div>
              <div class="px-4 pt-4 pb-2">
                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium  rounded-lg text-sm px-5 py-2.5 me-2 mb-2 focus:outline-none">Simpan</button>
                <a href="{{route('news')}}" class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4   focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2">Cancel</a>
              </div>
            </form>
            </div>
        </div>
        
    </main>
@endsection
    