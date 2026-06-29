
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
                <div class="col-lg-9">
                    <div class="loop-grid pr-30 subcat_blog">
                        <div class="row ">
                            @foreach($blog as $b)
                            <div class="col-lg-9">
                                <article class="first-post mb-30 wow fadeIn animated hover-up">
                                    <div class="img-hover-slide position-relative overflow-hidden">
                                        <span class="top-right-icon bg-dark"><i class="fi-rs-bookmark"></i></span>
                                        <div class="post-thumb img-hover-scale">
                                            <a href="{!! url('blog-details/'.$b->id. '/' . $b->slug) !!}">
                                                <img src="{{URL::to('/')}}/images/blog/{{$b->image}}" alt="">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="entry-content">
                                        <h2 class="post-title mb-20">
                                            <a href="{!! url('blog-details/'.$b->id. '/' . $b->slug) !!}">{{ substr(strip_tags($b->title), 0,40) }}</a></h2>
                                        <p class="post-exerpt font-medium text-muted mb-30">{{ substr(strip_tags($b->details), 0,200) }}</p>
                                        <div class="mb-20 entry-meta meta-2">
                                            <div class="font-xs ">


                                                <span class="time-reading">Create at:{{  $b->created_at->format('d M y') }}</span><br/>
                                                <span class="time-reading"> Update at:{{  $b->updated_at->format('d M y') }}</span>
                                            </div>
                                            <a href="{!! url('blog-details/'.$b->id. '/' . $b->slug) !!}" class="btn btn-sm">Read more<i class="fi-rs-arrow-right ml-10"></i></a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            @endforeach

                        </div>
                    </div>
                    <!--post-grid-->
                    <div class="pagination-area mt-15 mb-sm-5 mb-lg-0">
                        {{ $blog->links() }}
                    </div>
                </div>
                <div class="col-lg-3 primary-sidebar sticky-sidebar">
                    <div class="widget-area">

                        <!--Widget categories-->
                        <div class="sidebar-widget widget_categories mb-40">
                            <div class="widget-header position-relative mb-20 pb-10">
                                <h5 class="widget-title">Entrepreneurs EXPERIENCE</h5>
                            </div>
                            <div class="post-block-list post-module-1 post-module-5">
                                <ul>
                                @php
                                $blog_cat = App\Blog::where('status', '1')->where('type', 'entrepreneur')->get();
                                @endphp
                                    <li class="cat-item cat-item-2"><a class="get_subcat" href="javascript:void(0)"
                                        data-id="all" style="border-radius: 0px;margin-right: -3px;">All</a>

                                    </li>
                                    @foreach ($blog_cat->unique('category') as $b_cat)

                                    <li class="cat-item cat-item-3 widget_sub_categories">
                                        <a class="get_cat_blog" data-id="{{ $b_cat->category}} ">
                                            @php
                                            $blog_cat = DB::table('blog_category')->where('id', $b_cat->category)->first();

                                            $blog_sub_cat = DB::table('blog_sub_cat')->where('status', '1')->where('cat_id',
                                            $blog_cat->id)->get();
                                            @endphp
                                            {{ isset($blog_cat->cat_name) ? $blog_cat->cat_name : '' }}
                                            {{-- @if (count($blog_sub_cat) > 0)
                                            <span>&nbsp;&nbsp; <i class="fas fa-angle-down"></i></span>
                                            @endif --}}
                                            @if (count($blog_sub_cat) > 0)
                                            <ul class="widget_dropdown_categories" style="display: none;">
                                                @foreach ($blog_sub_cat as $blog_sub_ca)
                                                <li><a class="get_subcat"
                                                        data-id="{{ $blog_sub_ca->id }}">{{ $blog_sub_ca->sub_cat_name }}</a>
                                                </li>
                                                @endforeach
                                            </ul>
                                            @endif

                                        </a>
                                    </li>

                                    
                                    @endforeach

                                </ul>
                            </div>
                        </div>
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
