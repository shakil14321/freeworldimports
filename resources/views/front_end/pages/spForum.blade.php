@extends('front_end.layouts.master')
@section('title','| Blog')

@section('content')
<main class="main">
   
    <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('frontMain') }}">Main</a>
                    <span>Supplier Blog</span>
                </div>
            </div>
        </div>
    <section class="mt-50 mb-50">
        <div class="container custom">
            <div class="row">
                <div class="col-lg-12">
                    <div class="single-header mb-50 text-center">
                        <h4 class="font-xxl text-brand" style="font-size:30px">FWI PRODUCT SUPPLIER BLOG </h4>
                    </div>
                    <div class="loop-grid pr-30">
                        <div class="row">
                        @foreach($blog as $b)
                            <div class="col-lg-4">
                                <article class="wow fadeIn animated hover-up mb-30">
                                    <div class="post-thumb img-hover-scale">
                                        <a href="{!! url('blog-details/'.$b->id. '/' . $b->slug) !!}">
                                            <img src="{{URL::to('/')}}/images/blog/{{$b->image}}" style="height:300px;width:400px;" alt="">
                                        </a>
                                    </div>
                                    <div class="entry-content-2">
                                        <h4 class="post-title mb-15">
                                            <a href="{!! url('blog-details/'.$b->id. '/' . $b->slug) !!}" style="color:#133663"> {{ substr(strip_tags($b->title), 0,30) }}</a></h4>
                                        <p class="post-exerpt mb-30"></p>
                                        <div class="entry-meta meta-1 font-xs color-grey mt-10 pb-10">
                                            <div>
                                                <span class="post-on">{{  $b->created_at->format('d M y') }}</span>
                                            </div>
                                            <a href="{!! url('blog-details/'.$b->id. '/' . $b->slug) !!}" class="text-brand">Read more <i class="fi-rs-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                         @endforeach

                        </div>
                    </div>
                    <!--post-grid-->
                    <div class="pagination-area mt-15 mb-lg-0">
                        {{ $blog->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {

        $(".get_subcat").on("click", function() {
            var dataId = $(this).attr("data-id");
            $.ajax({
                type: 'POST',
                url: '/forum/supplier/cat/subcategory',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataId
                },
                success: function(data) {
                    $(".subcat_blog").html(data);
                    //console.log(data);
                }
            });
        });

        $(".get_cat_blog").on("click", function() {
            var dataId = $(this).attr("data-id");
            $.ajax({
                type: 'POST',
                url: '/forum/supplier/cat/subcategory',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "cat": dataId
                },
                success: function(data) {
                    $(".subcat_blog").html(data);
                    //console.log(data);
                }
            });
        });

    });
</script>
@endsection



