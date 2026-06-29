 <div class="post-list mb-4 mb-lg-0">
     @foreach ($blog as $b)
         <article class="wow fadeIn animated">
             <div class="d-md-flex d-block">
                 <div class="post-thumb d-flex mr-15">
                     <a class="color-white" href="{!! url('blog-details/' . $b->id . '/' . $b->slug) !!}">
                         <img src="{{ URL::to('/') }}/images/blog/{{ $b->image }}" alt=""
                             style="height:130px;width:388px;">
                     </a>
                 </div>
                 <div class="post-content">
                     <div class="entry-meta mb-10 mt-10">
                         <a class="entry-meta meta-2" href="{!! url('blog-details/' . $b->id . '/' . $b->slug) !!}">
                             <h4 class="post-in font-x-small">
                                 {{ $b->title }}
                             </h4>
                         </a>
                     </div>
                     <div class="entry-meta meta-1 font-xs color-grey mt-10 pb-10">
                         <a href="{!! url('blog-details/' . $b->id . '/' . $b->slug) !!}">Read More</a>
                     </div>
                 </div>
             </div>
         </article>
     @endforeach
 </div>
