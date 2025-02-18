@extends('website.layouts.master2')
@section('title', 'الصفحة الرئيسية')

@section('css')



@endsection

@section('content')

    @include('website.sections.hero')
    @include('website.sections.services')
    @include('website.sections.fact')
    @include('website.sections.about')

    <div class="container py-5">
        <h2 class="text-center mb-4">بعض من أعمالنا</h2>

        <div class="row g-4 justify-content-center">
            @forelse ($media as $item)
                <div class="col-6 col-md-4">
                    <div class="gallery-item">
                        @if (Str::endsWith($item->file_path, ['jpg', 'jpeg', 'png']))
                            <a href="{{ asset('storage/' . str_replace('public/', '', $item->file_path)) }}"
                                data-fancybox="gallery">
                                <img src="{{ asset('storage/' . str_replace('public/', '', $item->file_path)) }}"
                                    class="img-fluid" alt="صورة">
                            </a>
                        @elseif (Str::endsWith($item->file_path, ['mp4', 'mov', 'avi']))
                            <a href="{{ asset('storage/' . str_replace('public/', '', $item->file_path)) }}"
                                data-fancybox="gallery" data-type="video">
                                <video class="img-fluid" playsinline>
                                    <source src="{{ asset('storage/' . str_replace('public/', '', $item->file_path)) }}"
                                        type="video/mp4">
                                </video>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <h2 class="text-center">لا يوجد وسائط حتى الآن</h2>
            @endforelse
        </div>
    </div>
    @include('website.sections.testimonial')
    @include('website.sections.experince')
    @include('website.sections.team')
    @include('website.sections.contact')


@endsection

@section('js')
@endsection
