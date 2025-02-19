@extends('website.layouts.master2')
@section('title', 'الصفحة الرئيسية')

@section('css')



@endsection

@section('content')

    @include('website.sections.hero')
    @include('website.sections.services')
    @include('website.sections.fact')
    @include('website.sections.about')

    @include('website.sections.media')



    @include('website.sections.testimonial')
    @include('website.sections.experince')
    @include('website.sections.team')
    @include('website.sections.contact')


@endsection

@section('js')
@endsection
